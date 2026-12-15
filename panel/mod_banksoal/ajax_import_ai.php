<?php
// =====================================================
// AJAX: Import Soal via AI
// Candy CBT - mod_banksoal/ajax_import_ai.php
// Alur: upload .docx → ekstrak teks Word → AI parsing
//       → preview / insert ke tabel soal
// Menggunakan konfigurasi AI dari menu Pengaturan
// (get_ai_setting + call_ai_service dari config.function.php)
// =====================================================
require("../../config/config.default.php");
require("../../config/config.function.php");
require("../../config/functions.crud.php");
cek_session_admin();

header('Content-Type: application/json; charset=utf-8');
@set_time_limit(300);
@ini_set('max_execution_time', 300);

$action = $_GET['action'] ?? ($_POST['action'] ?? 'import');

// ============================================================
// HELPER: Cek status AI setting
// ============================================================
if ($action === 'check_ai') {
    $ai_set = get_ai_setting($koneksi);
    echo json_encode([
        'status'      => 'success',
        'ai_active'   => ($ai_set['status'] == 1 && (!empty($ai_set['api_key']) || $ai_set['provider'] === 'custom')),
        'ai_provider' => $ai_set['provider'] ?? 'gemini',
        'ai_model'    => $ai_set['model'] ?? '-',
        'has_api_key' => !empty($ai_set['api_key'])
    ]);
    exit;
}

// ============================================================
// HELPER: Ekstrak teks dari .docx (word/document.xml)
// Kembalikan plain text bersih + list gambar rel ID
// ============================================================
function extract_docx_text($docxPath, &$imgMap = [])
{
    $upload_dir = __DIR__ . '/../../files/';
    $temp_dir   = __DIR__ . '/../../temp/word/';

    if (!is_dir($temp_dir)) {
        mkdir($temp_dir, 0777, true);
    }

    // Salin ke folder temp dengan nama unik
    $zipPath = $temp_dir . time() . '_' . mt_rand(1000, 9999) . '.Zip';
    copy($docxPath, $zipPath);

    $zip = new ZipArchive;
    if ($zip->open($zipPath) !== true) {
        return ['success' => false, 'message' => 'File bukan arsip Word yang valid.'];
    }
    $zip->extractTo($temp_dir);
    $zip->close();

    $docXml = $temp_dir . 'word/document.xml';
    if (!file_exists($docXml)) {
        return ['success' => false, 'message' => 'Struktur word/document.xml tidak ditemukan.'];
    }

    // ----- Ekstrak gambar -----
    $relsFile = $temp_dir . 'word/_rels/document.xml.rels';
    $relXml   = @simplexml_load_file($relsFile);
    if ($relXml) {
        $inc = 1;
        foreach ($relXml as $rel) {
            $ext = strtolower(pathinfo((string)$rel['Target'], PATHINFO_EXTENSION));
            if (in_array($ext, ['gif', 'jpg', 'jpeg', 'png', 'bmp'])) {
                $relId   = (string)$rel['Id'];
                $oldPath = $temp_dir . 'word/' . (string)$rel['Target'];
                $newName = time() . $inc . '.' . $ext;
                $newPath = $upload_dir . $newName;
                if (file_exists($oldPath)) {
                    copy($oldPath, $newPath);
                    $imgMap[$relId] = $newName;
                    $inc++;
                }
            }
        }
    }

    // ----- Parse XML → plain text -----
    $raw = file_get_contents($docXml);
    // Ganti elemen XML yang merepresentasikan baris baru dan tab
    $raw = str_replace(['<w:br/>', '<w:br />', '<w:br>', '<w:tab/>', '<w:tab />'], "\n", $raw);
    $raw = str_replace('</w:p>', "\n", $raw);

    // Tandai placeholder gambar sebelum strip tag
    $rawEncoded = htmlentities(strip_tags($raw, '<a:blip>'));
    foreach ($imgMap as $relId => $newName) {
        $patterns = [
            '&lt;a:blip r:embed=&quot;' . $relId . '&quot; cstate=&quot;print&quot;/&gt;',
            '&lt;a:blip r:embed=&quot;' . $relId . '&quot;&gt;&lt;/a:blip&gt;',
            '&lt;a:blip r:embed=&quot;' . $relId . '&quot;/&gt;',
        ];
        foreach ($patterns as $p) {
            $rawEncoded = str_replace($p, '[IMG:' . $relId . ']', $rawEncoded);
        }
    }

    // Hapus sisa tag HTML entities tak dikenali
    $text = html_entity_decode($rawEncoded, ENT_QUOTES, 'UTF-8');
    // Bersihkan baris kosong berlebih
    $lines  = preg_split('/\R/', $text);
    $clean  = [];
    foreach ($lines as $l) {
        $t = trim($l);
        if ($t !== '') $clean[] = $t;
    }

    return [
        'success' => true,
        'text'    => implode("\n", $clean),
        'lines'   => $clean,
    ];
}

// ============================================================
// HELPER: Sanitasi teks soal (sama dengan endpoint.php)
// ============================================================
function ai_clean_text($t)
{
    $t = str_replace(['"', "\u{201C}", "\u{201D}", "'", "\u{2018}", "\u{2019}"],
                     ['&quot;', '&quot;', '&quot;', '&#39;', '&#39;', '&#39;'], $t);
    $t = str_replace(["\r\n", "\r", "\n"], '<br>', $t);
    return trim($t);
}

// ============================================================
// HELPER: Insert soal ke tabel soal
// (sama persis dengan endpoint.php insert_questions)
// ============================================================
function ai_insert_questions($koneksi, $id_mapel, $questions, $imgMap = [], $start_nomor = 1)
{
    $inserted = 0;
    $counter  = $start_nomor;
    foreach ($questions as $q) {
        $replaceImg = function ($t) use ($imgMap) {
            foreach ($imgMap as $rel => $fname) {
                $t = str_replace('[IMG:' . $rel . ']', "<img src='../files/" . $fname . "'>", $t);
            }
            return $t;
        };

        $soal = $replaceImg(ai_clean_text($q['question'] ?? ''));
        $opts = $q['option'] ?? [];
        $jenis = (count($opts) > 1) ? 1 : 2;

        $pilA = isset($opts[0]) ? ai_clean_text($opts[0]) : '';
        $pilB = isset($opts[1]) ? ai_clean_text($opts[1]) : '';
        $pilC = isset($opts[2]) ? ai_clean_text($opts[2]) : '';
        $pilD = isset($opts[3]) ? ai_clean_text($opts[3]) : '';
        $pilE = isset($opts[4]) ? ai_clean_text($opts[4]) : '';

        // Normalize jawaban: bisa berupa "A" atau "0" (index)
        $jawaban = '';
        $rawCorrect = strtoupper(trim($q['correct'] ?? ''));
        if ($jenis == 1) {
            $mapIdx = ['A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D', 'E' => 'E',
                       '0' => 'A', '1' => 'B', '2' => 'C', '3' => 'D', '4' => 'E'];
            $jawaban = $mapIdx[$rawCorrect] ?? '';
        }

        $sql  = "INSERT INTO soal (id_mapel, nomor, soal, jenis, pilA, pilB, pilC, pilD, pilE, jawaban)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, 'isssssssss',
            $id_mapel, $counter, $soal, $jenis,
            $pilA, $pilB, $pilC, $pilD, $pilE, $jawaban);
        if (mysqli_stmt_execute($stmt)) {
            $inserted++;
            $counter++;
        }
        mysqli_stmt_close($stmt);
    }
    return $inserted;
}

// ============================================================
// AKSI UTAMA: import
// POST: file (upload .docx), id_mapel, mode (replace|append)
// ============================================================
if ($action === 'import') {

    $id_mapel = intval($_POST['id_mapel'] ?? 0);
    $mode     = $_POST['mode'] ?? 'replace'; // replace | append

    if ($id_mapel <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ID Mapel tidak valid.']);
        exit;
    }

    // Cek mapel
    $mapel = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM mapel WHERE id_mapel='$id_mapel'"));
    if (!$mapel) {
        echo json_encode(['status' => 'error', 'message' => 'Mata pelajaran tidak ditemukan.']);
        exit;
    }

    // Cek AI setting
    $ai_set = get_ai_setting($koneksi);
    if (empty($ai_set['api_key']) && $ai_set['provider'] !== 'custom') {
        echo json_encode([
            'status'  => 'error',
            'code'    => 'NO_API_KEY',
            'message' => 'API Key AI belum diisi. Silakan atur terlebih dahulu di menu Pengaturan → Konfigurasi AI.'
        ]);
        exit;
    }
    if ($ai_set['status'] == 0) {
        echo json_encode([
            'status'  => 'error',
            'code'    => 'AI_INACTIVE',
            'message' => 'Fitur AI sedang nonaktif. Aktifkan di menu Pengaturan → Konfigurasi AI.'
        ]);
        exit;
    }

    // Validasi file upload
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $err = $_FILES['file']['error'] ?? -1;
        echo json_encode(['status' => 'error', 'message' => "Upload gagal (error $err). Coba lagi."]);
        exit;
    }
    $file = $_FILES['file'];
    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($ext !== 'docx') {
        echo json_encode(['status' => 'error', 'message' => 'Hanya file .docx yang didukung.']);
        exit;
    }

    // Ekstrak teks dari .docx
    $imgMap = [];
    $extracted = extract_docx_text($file['tmp_name'], $imgMap);
    if (!$extracted['success']) {
        echo json_encode(['status' => 'error', 'message' => $extracted['message']]);
        exit;
    }
    $docText = $extracted['text'];

    if (mb_strlen($docText) < 20) {
        echo json_encode(['status' => 'error', 'message' => 'Dokumen terlalu pendek atau kosong. Pastikan file berisi soal.']);
        exit;
    }

    // Batasi panjang teks agar tidak melebihi batas token AI
    $maxLen  = 28000;
    $trimmed = false;
    if (mb_strlen($docText) > $maxLen) {
        $docText = mb_substr($docText, 0, $maxLen);
        $trimmed = true;
    }

    // ----- Bangun Prompt AI untuk Parsing Soal -----
    $mapelName = $mapel['nama'];
    $level     = $mapel['level'];

    $sysPrompt = "Anda adalah parser dokumen soal ujian. Tugas Anda: EKSTRAK SEMUA butir soal pilihan ganda dari teks dokumen berikut.

ATURAN EKSTRAKSI:
1. Setiap butir soal WAJIB memiliki: teks pertanyaan, minimal 2 opsi pilihan (A, B, C, D, dan/atau E), dan kunci jawaban benar.
2. Jika kunci jawaban tidak ditemukan dalam dokumen, kosongkan field 'correct' (biarkan string kosong \"\").
3. Opsi pilihan dimasukkan ke array 'option' secara berurutan: [teks opsi A, teks opsi B, teks opsi C, teks opsi D] (tanpa huruf A/B/C/D di depannya).
4. Jika ada gambar dengan placeholder [IMG:rIdX], sertakan placeholder tersebut apa adanya di dalam teks soal.
5. Abaikan kalimat instruksi, judul, header, dan footer dokumen.

OUTPUT WAJIB berupa JSON array murni (tanpa teks tambahan apapun sebelum atau sesudah JSON):
[
  {\"question\": \"Teks pertanyaan soal 1\", \"option\": [\"Teks A\", \"Teks B\", \"Teks C\", \"Teks D\"], \"correct\": \"A\"},
  {\"question\": \"Teks pertanyaan soal 2\", \"option\": [\"Teks A\", \"Teks B\", \"Teks C\", \"Teks D\"], \"correct\": \"C\"}
]

Mata Pelajaran: {$mapelName} (Kelas/Level: {$level})";

    $userPrompt = "Ekstrak semua soal dari dokumen berikut:\n\n" . $docText;

    // Panggil AI
    $timeoutSec = ($ai_set['provider'] === 'custom') ? 240 : 180;
    $call = call_ai_service($ai_set, $sysPrompt, $userPrompt, [
        'temperature' => 0.1,
        'json_mode'   => false, // Kita request array JSON, bukan object
        'timeout'     => $timeoutSec
    ]);

    if (!$call['success']) {
        $errCode = $call['code'] ?? 'API_ERROR';
        echo json_encode([
            'status'  => 'error',
            'code'    => $errCode,
            'message' => $call['message']
        ]);
        exit;
    }

    // ----- Parse response AI -----
    $rawText = trim($call['content']);

    // Bersihkan jika AI membungkus dalam ```json ... ```
    $rawText = preg_replace('/^```(?:json)?\s*/i', '', $rawText);
    $rawText = preg_replace('/\s*```$/i', '', $rawText);

    $parsedSoal = json_decode($rawText, true);

    // AI kadang kembalikan object {soal: [...]} atau {questions: [...]} atau {data: [...]}
    if (is_array($parsedSoal) && !isset($parsedSoal[0])) {
        foreach (['soal', 'questions', 'data', 'hasil', 'items'] as $key) {
            if (isset($parsedSoal[$key]) && is_array($parsedSoal[$key])) {
                $parsedSoal = $parsedSoal[$key];
                break;
            }
        }
    }

    if (!is_array($parsedSoal) || count($parsedSoal) === 0) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'AI tidak berhasil mengekstrak soal dari dokumen. Pastikan format dokumen mengandung soal pilihan ganda yang jelas.',
            'raw_preview' => mb_substr($rawText, 0, 300)
        ]);
        exit;
    }

    // Validasi minimal: tiap item harus punya question
    $validSoal = [];
    foreach ($parsedSoal as $item) {
        if (!empty($item['question']) || !empty($item['pertanyaan'])) {
            // Normalize key
            if (empty($item['question']) && !empty($item['pertanyaan'])) {
                $item['question'] = $item['pertanyaan'];
            }
            if (empty($item['option']) && !empty($item['pilihan'])) {
                $item['option'] = array_values($item['pilihan']);
            }
            if (empty($item['option']) && !empty($item['options'])) {
                $item['option'] = $item['options'];
            }
            $validSoal[] = $item;
        }
    }

    if (count($validSoal) === 0) {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Tidak ada soal valid yang dapat diekstrak. Pastikan dokumen mengandung pertanyaan dan pilihan ganda.'
        ]);
        exit;
    }

    // ----- Insert ke database -----
    $startNomor = 1;
    if ($mode === 'append') {
        // Cari nomor soal tertinggi yang sudah ada
        $qMax = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT MAX(nomor) as max_nomor FROM soal WHERE id_mapel='$id_mapel'"));
        $startNomor = (int)($qMax['max_nomor'] ?? 0) + 1;
    } else {
        // Mode replace: hapus soal lama terlebih dahulu
        mysqli_query($koneksi, "DELETE FROM soal WHERE id_mapel='$id_mapel'");
    }

    $inserted = ai_insert_questions($koneksi, $id_mapel, $validSoal, $imgMap, $startNomor);

    // Update jumlah soal di tabel mapel
    $totalQ = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_soal FROM soal WHERE id_mapel='$id_mapel' AND jenis='1'"));
    mysqli_query($koneksi, "UPDATE mapel SET jml_soal='$totalQ', tampil_pg='$totalQ', bobot_pg=100 WHERE id_mapel='$id_mapel'");

    // Buat preview soal untuk ditampilkan ke user (maks 5 soal)
    $preview = [];
    $previewCount = min(5, count($validSoal));
    for ($i = 0; $i < $previewCount; $i++) {
        $q = $validSoal[$i];
        $preview[] = [
            'nomor'    => $startNomor + $i,
            'question' => mb_substr(strip_tags(html_entity_decode($q['question'], ENT_QUOTES, 'UTF-8')), 0, 120),
            'correct'  => strtoupper($q['correct'] ?? '?'),
        ];
    }

    echo json_encode([
        'status'       => 'success',
        'message'      => "Berhasil mengimport {$inserted} soal dari dokumen menggunakan AI (" . strtoupper($call['provider']) . " / {$call['model']}).",
        'mapel'        => $mapelName,
        'id_mapel'     => $id_mapel,
        'total_deteksi'=> count($validSoal),
        'total_insert' => $inserted,
        'mode'         => $mode,
        'ai_provider'  => $call['provider'],
        'ai_model'     => $call['model'],
        'text_trimmed' => $trimmed,
        'preview'      => $preview,
    ]);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Action tidak dikenali.']);
