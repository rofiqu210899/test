<?php
require("config/config.default.php");
require("config/config.function.php");
require("config/functions.crud.php");
cek_session_siswa();

$idm = (int)($_POST['id_mapel'] ?? 0);
$ids = (int)($_POST['id_siswa'] ?? 0);
$idu = (int)($_POST['id_ujian'] ?? 0);

if (!$idm || !$ids || !$idu) {
    echo "invalid";
    exit;
}

$ujian = fetch($koneksi, 'ujian', array('id_ujian' => $idu));
$tgl_selesai_ts = !empty($ujian['tgl_selesai']) ? strtotime($ujian['tgl_selesai']) : 0;
$is_schedule_ended = ($ujian && ($ujian['status'] == 0 || ($tgl_selesai_ts > 0 && time() > $tgl_selesai_ts)));

$where = array(
    'id_mapel' => $idm,
    'id_siswa' => $ids,
    'id_ujian' => $idu
);

// Idempotency check: jika sudah pernah dinilai dan diselesaikan
$cek_nilai = fetch($koneksi, 'nilai', $where);
if ($cek_nilai && !empty($cek_nilai['ujian_selesai']) && $cek_nilai['skor'] !== null && $cek_nilai['skor'] !== '') {
    echo "ok";
    exit;
}

// Tolak penyelesaian jika ujian sedang dijeda pengawas (izin), KECUALI jika jadwal ujian telah berakhir/ditutup
if (!$is_schedule_ended && $cek_nilai && isset($cek_nilai['is_pause']) && $cek_nilai['is_pause'] == 1) {
    echo "PAUSED";
    exit;
}

// Finalkan ujian siswa (hitung skor dari jawaban yang terisi, migrasikan jawaban_temp ke jawaban permanen)
finalkan_ujian_siswa($koneksi, $idu, $idm, $ids, $datetime, $tanggal, $waktu, $setting);

echo "ok";
