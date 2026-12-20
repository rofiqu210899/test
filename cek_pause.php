<?php
require("config/config.default.php");
require("config/config.function.php");
require("config/functions.crud.php");

header('Content-Type: application/json');

$id_ujian = isset($_REQUEST['id_ujian']) ? intval($_REQUEST['id_ujian']) : (isset($_REQUEST['idu']) ? intval($_REQUEST['idu']) : 0);
$id_siswa = isset($_REQUEST['id_siswa']) ? intval($_REQUEST['id_siswa']) : (isset($_REQUEST['ids']) ? intval($_REQUEST['ids']) : 0);

if (!$id_ujian || !$id_siswa) {
    echo json_encode(['is_paused' => false, 'error' => 'invalid_params']);
    exit;
}

$nilai = fetch($koneksi, 'nilai', ['id_ujian' => $id_ujian, 'id_siswa' => $id_siswa]);
if (!$nilai) {
    echo json_encode(['is_paused' => false, 'error' => 'not_found']);
    exit;
}

if (!empty($nilai['ujian_selesai'])) {
    echo json_encode(['is_paused' => false, 'ujian_selesai' => true, 'jadwal_habis' => true, 'alasan' => 'Ujian telah diselesaikan.']);
    exit;
}

$ujian = fetch($koneksi, 'ujian', ['id_ujian' => $id_ujian]);
if (!$ujian) {
    echo json_encode(['is_paused' => false, 'jadwal_habis' => true, 'alasan' => 'Data ujian tidak ditemukan.']);
    exit;
}

// 1. Cek apakah jadwal dinonaktifkan oleh pengawas (status == 0)
if (isset($ujian['status']) && $ujian['status'] == 0) {
    finalkan_ujian_siswa($koneksi, $id_ujian, $nilai['id_mapel'], $id_siswa, $datetime, $tanggal, $waktu, $setting);
    echo json_encode([
        'is_paused' => false,
        'jadwal_habis' => true,
        'alasan' => 'Jadwal ujian telah dinonaktifkan oleh pengawas.',
        'sisa_detik' => 0,
        'jam' => 0,
        'mnt' => 0,
        'dtk' => 0
    ]);
    exit;
}

// 2. Cek apakah batas waktu jadwal ujian (tgl_selesai) telah lewat
$tgl_selesai_ts = !empty($ujian['tgl_selesai']) ? strtotime($ujian['tgl_selesai']) : 0;
if ($tgl_selesai_ts > 0 && time() > $tgl_selesai_ts) {
    finalkan_ujian_siswa($koneksi, $id_ujian, $nilai['id_mapel'], $id_siswa, $datetime, $tanggal, $waktu, $setting);
    echo json_encode([
        'is_paused' => false,
        'jadwal_habis' => true,
        'alasan' => 'Batas waktu jadwal ujian telah berakhir.',
        'sisa_detik' => 0,
        'jam' => 0,
        'mnt' => 0,
        'dtk' => 0
    ]);
    exit;
}

// 3. Batasi sisa waktu siswa agar tidak melebihi jam berakhir jadwal
$lama_ujian_detik = intval($ujian['lama_ujian'] ?? 0) * 60;
$is_paused = (isset($nilai['is_pause']) && $nilai['is_pause'] == 1);

if ($is_paused) {
    $time_pause = !empty($nilai['time_pause']) ? strtotime($nilai['time_pause']) : strtotime($nilai['ujian_berlangsung']);
    $habis = $time_pause - strtotime($nilai['ujian_mulai']);
} else {
    $habis = time() - strtotime($nilai['ujian_mulai']);
}

$sisa_personal = max(0, $lama_ujian_detik - $habis);
if ($tgl_selesai_ts > 0) {
    $sisa_jadwal = max(0, $tgl_selesai_ts - time());
    $detik = min($sisa_personal, $sisa_jadwal);
} else {
    $detik = $sisa_personal;
}

if ($detik <= 0 && !$is_paused) {
    finalkan_ujian_siswa($koneksi, $id_ujian, $nilai['id_mapel'], $id_siswa, $datetime, $tanggal, $waktu, $setting);
    echo json_encode([
        'is_paused' => false,
        'jadwal_habis' => true,
        'alasan' => 'Waktu ujian Anda telah habis.',
        'sisa_detik' => 0,
        'jam' => 0,
        'mnt' => 0,
        'dtk' => 0
    ]);
    exit;
}

$dtk = $detik % 60;
$mnt = floor(($detik % 3600) / 60);
$jam = floor(($detik % 86400) / 3600);

$pesan_ujian = null;
$stmt_pesan = @mysqli_prepare($koneksi, "SELECT id_message, message FROM exam_messages WHERE is_active=1 AND id_ujian=? AND (id_siswa=0 OR id_siswa=?) ORDER BY id_message DESC LIMIT 1");
if ($stmt_pesan) {
    mysqli_stmt_bind_param($stmt_pesan, 'ii', $id_ujian, $id_siswa);
    mysqli_stmt_execute($stmt_pesan);
    $result_pesan = mysqli_stmt_get_result($stmt_pesan);
    if ($result_pesan) {
        $pesan_ujian = mysqli_fetch_assoc($result_pesan);
    }
    mysqli_stmt_close($stmt_pesan);
}

echo json_encode([
    'is_paused'  => $is_paused,
    'jadwal_habis' => false,
    'sisa_detik' => $detik,
    'jam'        => (int)$jam,
    'mnt'        => (int)$mnt,
    'dtk'        => (int)$dtk,
    'dispensasi_kamera' => (int)($nilai['dispensasi_kamera'] ?? 0),
    'kamera_setting'    => (int)($setting['kamera'] ?? 0)
    , 'pesan_pengawas'   => $pesan_ujian
]);
exit;
