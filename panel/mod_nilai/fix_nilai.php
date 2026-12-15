<?php
require("../../config/config.default.php");
require("../../config/config.function.php");
require("../../config/functions.crud.php");
cek_session_guru();

header('Content-Type: application/json; charset=utf-8');

$action = $_POST['action'] ?? '';

function perbaiki_nilai_siswa_tunggal($koneksi, $ids, $idm, $idu = null) {
    $ids = (int)$ids;
    $idm = (int)$idm;
    if (!$ids || !$idm) return false;

    // Ambil info ujian dari nilai jika idu tidak dikirim
    if (empty($idu)) {
        $qn = mysqli_query($koneksi, "SELECT id_ujian FROM nilai WHERE id_siswa='$ids' AND id_mapel='$idm' ORDER BY id_nilai DESC LIMIT 1");
        $rn = mysqli_fetch_assoc($qn);
        $idu = $rn ? (int)$rn['id_ujian'] : 0;
    }

    // 1. Cek apakah ada jawaban di jawaban_temp atau jawaban
    $c_temp = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_jawaban FROM jawaban_temp WHERE id_siswa='$ids' AND id_mapel='$idm'"));
    $c_jwb = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_jawaban FROM jawaban WHERE id_siswa='$ids' AND id_mapel='$idm'"));

    if ($c_temp == 0 && $c_jwb == 0) {
        return ['success' => false, 'message' => 'Fisik jawaban tidak ditemukan di database'];
    }

    // 2. Pindahkan dari jawaban_temp ke jawaban jika masih tersangkut
    if ($c_temp > 0) {
        mysqli_query($koneksi, "INSERT IGNORE INTO jawaban (id_jawaban, id_siswa, id_mapel, id_soal, id_ujian, jawaban, jawabx, jenis, esai, nilai_esai, ragu)
            SELECT id_jawaban, id_siswa, id_mapel, id_soal, '$idu', jawaban, jawabx, jenis, esai, nilai_esai, ragu 
            FROM jawaban_temp WHERE id_siswa='$ids' AND id_mapel='$idm'");
        mysqli_query($koneksi, "DELETE FROM jawaban_temp WHERE id_siswa='$ids' AND id_mapel='$idm'");
    }

    // 3. Pastikan id_ujian diselaraskan
    if ($idu > 0) {
        mysqli_query($koneksi, "UPDATE jawaban SET id_ujian='$idu' WHERE id_siswa='$ids' AND id_mapel='$idm'");
    }

    // 4. Hitung ulang skor dari bank soal secara akurat
    $mapel = fetch($koneksi, 'mapel', ['id_mapel' => $idm]);
    $ujian = $idu > 0 ? fetch($koneksi, 'ujian', ['id_ujian' => $idu]) : null;
    $soal_pg = select($koneksi, 'soal', ['id_mapel' => $idm, 'jenis' => 1]);
    $soal_esai = select($koneksi, 'soal', ['id_mapel' => $idm, 'jenis' => 2]);

    $tampil_pg = !empty($ujian['tampil_pg']) ? (int)$ujian['tampil_pg'] : (!empty($mapel['tampil_pg']) ? (int)$mapel['tampil_pg'] : count($soal_pg));
    $tampil_pg = max(1, $tampil_pg);
    $bobot_pg = !empty($ujian['bobot_pg']) ? (float)$ujian['bobot_pg'] : (!empty($mapel['bobot_pg']) ? (float)$mapel['bobot_pg'] : 100);

    $mode_ujian = 'reguler';
    if (!empty($ujian['mode_ujian'])) {
        $mode_ujian = strtolower($ujian['mode_ujian']);
    } elseif (!empty($mapel['mode_ujian'])) {
        $mode_ujian = strtolower($mapel['mode_ujian']);
    }

    $benar = 0;
    $salah = 0;
    $kosong = 0;
    $arr_jwb = [];
    foreach ($soal_pg as $s) {
        $id_soal = $s['id_soal'];
        $q_ans = mysqli_query($koneksi, "SELECT jawaban FROM jawaban WHERE id_siswa='$ids' AND id_mapel='$idm' AND id_soal='$id_soal' AND jenis=1 LIMIT 1");
        $r_ans = mysqli_fetch_assoc($q_ans);
        if ($r_ans && !empty($r_ans['jawaban']) && strtoupper($r_ans['jawaban']) !== 'X') {
            $jwb = strtoupper(trim($r_ans['jawaban']));
            $arr_jwb[$id_soal] = $jwb;
            if ($jwb === strtoupper(trim($s['jawaban']))) {
                $benar++;
            } else {
                $salah++;
            }
        } else {
            $arr_jwb[$id_soal] = 'X';
            $kosong++;
        }
    }

    $arr_esai = [];
    if (is_array($soal_esai)) {
        foreach ($soal_esai as $se) {
            $id_soal_e = $se['id_soal'];
            $q_e = mysqli_query($koneksi, "SELECT esai FROM jawaban WHERE id_siswa='$ids' AND id_mapel='$idm' AND id_soal='$id_soal_e' AND jenis=2 LIMIT 1");
            $r_e = mysqli_fetch_assoc($q_e);
            $arr_esai[$id_soal_e] = ($r_e && !empty($r_e['esai'])) ? $r_e['esai'] : 'Tidak Diisi';
        }
    }

    if ($mode_ujian === 'olimpiade') {
        $setting = fetch($koneksi, 'setting', ['id_setting' => 1]);
        $p_benar = (isset($ujian['poin_benar']) && $ujian['poin_benar'] !== null && $ujian['poin_benar'] !== '') 
            ? floatval($ujian['poin_benar']) 
            : ((isset($mapel['poin_benar']) && $mapel['poin_benar'] !== null && $mapel['poin_benar'] !== '') 
                ? floatval($mapel['poin_benar']) 
                : ((isset($setting['poin_benar']) && $setting['poin_benar'] !== null && $setting['poin_benar'] !== '') 
                    ? floatval($setting['poin_benar']) : 4.0));

        $p_salah = (isset($ujian['poin_salah']) && $ujian['poin_salah'] !== null && $ujian['poin_salah'] !== '') 
            ? floatval($ujian['poin_salah']) 
            : ((isset($mapel['poin_salah']) && $mapel['poin_salah'] !== null && $mapel['poin_salah'] !== '') 
                ? floatval($mapel['poin_salah']) 
                : ((isset($setting['poin_salah']) && $setting['poin_salah'] !== null && $setting['poin_salah'] !== '') 
                    ? floatval($setting['poin_salah']) : -1.0));

        $p_kosong = (isset($ujian['poin_kosong']) && $ujian['poin_kosong'] !== null && $ujian['poin_kosong'] !== '') 
            ? floatval($ujian['poin_kosong']) 
            : ((isset($mapel['poin_kosong']) && $mapel['poin_kosong'] !== null && $mapel['poin_kosong'] !== '') 
                ? floatval($mapel['poin_kosong']) 
                : ((isset($setting['poin_kosong']) && $setting['poin_kosong'] !== null && $setting['poin_kosong'] !== '') 
                    ? floatval($setting['poin_kosong']) : 0.0));

        $skor_baru = ($benar * $p_benar) + ($salah * $p_salah) + ($kosong * $p_kosong);
        $jml_salah_baru = $salah;
        $jml_kosong_baru = $kosong;
    } else {
        $skor_baru = round(($benar / $tampil_pg) * $bobot_pg, 2);
        $jml_salah_baru = max(0, $tampil_pg - $benar);
        $jml_kosong_baru = $kosong;
    }

    $data_upd = [
        'jml_benar' => $benar,
        'jml_salah' => $jml_salah_baru,
        'jml_kosong' => $jml_kosong_baru,
        'skor' => $skor_baru,
        'total' => $skor_baru,
        'jawaban' => serialize($arr_jwb),
        'jawaban_esai' => serialize($arr_esai),
        'online' => 0
    ];

    $where_nilai = ['id_siswa' => $ids, 'id_mapel' => $idm];
    if ($idu > 0) $where_nilai['id_ujian'] = $idu;
    update($koneksi, 'nilai', $data_upd, $where_nilai);

    return [
        'success' => true,
        'benar' => $benar,
        'salah' => $jml_salah_baru,
        'skor' => $skor_baru,
        'total_soal' => $tampil_pg
    ];
}

if ($action === 'fix_single') {
    $ids = (int)($_POST['id_siswa'] ?? 0);
    $idm = (int)($_POST['id_mapel'] ?? 0);
    $idu = (int)($_POST['id_ujian'] ?? 0);

    $res = perbaiki_nilai_siswa_tunggal($koneksi, $ids, $idm, $idu);
    if ($res && $res['success']) {
        echo json_encode([
            'status' => 'success',
            'message' => "Nilai berhasil dipulihkan! Benar: {$res['benar']}, Salah: {$res['salah']}, Skor Baru: {$res['skor']}",
            'data' => $res
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => $res['message'] ?? 'Gagal memulihkan nilai siswa. Jawaban fisik tidak ditemukan.'
        ]);
    }
    exit;
}

if ($action === 'fix_all') {
    $idm = (int)($_POST['id_mapel'] ?? 0);
    if (!$idm) {
        echo json_encode(['status' => 'error', 'message' => 'Parameter id_mapel tidak valid']);
        exit;
    }

    // Cari semua siswa di nilai untuk mapel ini yang skornya 0 atau jml_benar 0
    $q = mysqli_query($koneksi, "SELECT id_siswa, id_ujian, skor FROM nilai WHERE id_mapel='$idm' AND (skor=0 OR skor IS NULL OR jml_benar=0)");
    $fixed = 0;
    while ($r = mysqli_fetch_assoc($q)) {
        $res = perbaiki_nilai_siswa_tunggal($koneksi, $r['id_siswa'], $idm, $r['id_ujian']);
        if ($res && $res['success'] && $res['skor'] > 0) {
            $fixed++;
        }
    }

    echo json_encode([
        'status' => 'success',
        'fixed_count' => $fixed,
        'message' => "Proses selesai! $fixed data siswa yang bermasalah berhasil dipulihkan nilainya."
    ]);
    exit;
}

if ($action === 'recalculate_olimpiade') {
    // Cari semua peserta di nilai yang mengikuti ujian olimpiade
    $idu = (int)($_POST['id_ujian'] ?? 0);
    $where_u = ($idu > 0) ? "AND n.id_ujian='$idu'" : "";

    $q = mysqli_query($koneksi, "SELECT n.id_siswa, n.id_mapel, n.id_ujian 
        FROM nilai n 
        LEFT JOIN ujian u ON n.id_ujian=u.id_ujian 
        LEFT JOIN mapel m ON n.id_mapel=m.id_mapel 
        WHERE (u.mode_ujian='olimpiade' OR m.mode_ujian='olimpiade') $where_u");

    $count = 0;
    while ($r = mysqli_fetch_assoc($q)) {
        $res = perbaiki_nilai_siswa_tunggal($koneksi, $r['id_siswa'], $r['id_mapel'], $r['id_ujian']);
        if ($res && $res['success']) {
            $count++;
        }
    }

    echo json_encode([
        'status' => 'success',
        'fixed_count' => $count,
        'message' => "Berhasil! Skor sebanyak $count peserta ujian olimpiade telah dihitung ulang sesuai aturan poin terbaru."
    ]);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenal']);
