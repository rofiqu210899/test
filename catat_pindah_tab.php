<?php
require("config/config.default.php");
require("config/config.function.php");
require("config/functions.crud.php");

header('Content-Type: application/json');

$id_siswa = isset($_SESSION['id_siswa']) ? intval($_SESSION['id_siswa']) : intval($_POST['id_siswa'] ?? 0);
$id_mapel = intval($_POST['id_mapel'] ?? 0);
$id_ujian = intval($_POST['id_ujian'] ?? 0);
$aksi     = $_POST['aksi'] ?? 'leave';

if ($id_siswa == 0 || $id_mapel == 0 || $id_ujian == 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Parameter tidak valid'
    ]);
    exit;
}

// Ambil konfigurasi notifikasi dari tabel setting
$q_set = mysqli_query($koneksi, "SELECT notif_pindah_tab FROM setting WHERE id_setting=1 LIMIT 1");
$setting_row = mysqli_fetch_assoc($q_set);
$notif = isset($setting_row['notif_pindah_tab']) ? intval($setting_row['notif_pindah_tab']) : 1;

// Helper untuk menambahkan riwayat pelanggaran (JSON log)
function append_pelanggaran($koneksi, $id_siswa, $id_mapel, $id_ujian, $entry) {
    $q = mysqli_query($koneksi, "SELECT log_pelanggaran FROM nilai WHERE id_siswa='$id_siswa' AND id_mapel='$id_mapel' AND id_ujian='$id_ujian' LIMIT 1");
    if ($row = mysqli_fetch_assoc($q)) {
        $logs = [];
        if (!empty($row['log_pelanggaran'])) {
            $decoded = json_decode($row['log_pelanggaran'], true);
            if (is_array($decoded)) {
                $logs = $decoded;
            }
        }
        $logs[] = $entry;
        if (count($logs) > 100) {
            $logs = array_slice($logs, -100);
        }
        $json = mysqli_real_escape_string($koneksi, json_encode($logs, JSON_UNESCAPED_UNICODE));
        mysqli_query($koneksi, "UPDATE nilai SET log_pelanggaran='$json' WHERE id_siswa='$id_siswa' AND id_mapel='$id_mapel' AND id_ujian='$id_ujian'");
    }
}

if ($aksi == 'copy') {
    // Siswa menyalin (copy) teks dari layar ujian
    $teks = mb_substr(trim($_POST['teks'] ?? ''), 0, 500);
    if (!empty($teks)) {
        append_pelanggaran($koneksi, $id_siswa, $id_mapel, $id_ujian, [
            'tipe' => 'copy',
            'waktu' => date('Y-m-d H:i:s'),
            'teks' => $teks
        ]);
    }
    echo json_encode(['status' => 'ok', 'aksi' => 'copy']);
    exit;
}

if ($aksi == 'return') {
    // Siswa kembali ke halaman ujian dengan mencatat durasi meninggalkan tab
    $durasi = intval($_POST['durasi'] ?? 0);
    if ($durasi > 0) {
        append_pelanggaran($koneksi, $id_siswa, $id_mapel, $id_ujian, [
            'tipe' => 'return',
            'waktu' => date('Y-m-d H:i:s'),
            'durasi' => $durasi
        ]);
    }
    echo json_encode(['status' => 'ok', 'aksi' => 'return', 'durasi' => $durasi]);
    exit;
}

// Default: aksi 'leave' (siswa keluar / meninggalkan tab ujian)
$update = mysqli_query($koneksi, "UPDATE nilai SET pindah_tab = pindah_tab + 1 WHERE id_siswa='$id_siswa' AND id_mapel='$id_mapel' AND id_ujian='$id_ujian' AND (ujian_selesai IS NULL OR ujian_selesai = '')");

append_pelanggaran($koneksi, $id_siswa, $id_mapel, $id_ujian, [
    'tipe' => 'leave',
    'waktu' => date('Y-m-d H:i:s')
]);

// Ambil total pindah tab terkini
$q_val = mysqli_query($koneksi, "SELECT pindah_tab FROM nilai WHERE id_siswa='$id_siswa' AND id_mapel='$id_mapel' AND id_ujian='$id_ujian' LIMIT 1");
$row_val = mysqli_fetch_assoc($q_val);
$pindah_tab_count = isset($row_val['pindah_tab']) ? intval($row_val['pindah_tab']) : 0;

echo json_encode([
    'status' => 'ok',
    'pindah_tab' => $pindah_tab_count,
    'notif' => $notif
]);
