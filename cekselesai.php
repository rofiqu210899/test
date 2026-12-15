<?php
require "config/config.default.php";
require "config/config.function.php";
require "config/functions.crud.php";
cek_session_siswa();

$id_mapel = (int)($_POST['id_mapel'] ?? 0);
$id_siswa = (int)($_POST['id_siswa'] ?? 0);
$id_ujian = (int)($_POST['id_ujian'] ?? 0);

$cekpg = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_mapel='$id_mapel' AND jenis='1'"));
$cekesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_mapel='$id_mapel' AND jenis='2'"));

$qujian = mysqli_fetch_array(mysqli_query($koneksi, "SELECT tampil_pg,tampil_esai,mode_ujian,poin_benar,poin_salah,poin_kosong FROM ujian WHERE id_ujian='$id_ujian'"));
$quero = mysqli_fetch_array(mysqli_query($koneksi, "SELECT tampil_pg,tampil_esai,mode_ujian,poin_benar,poin_salah,poin_kosong FROM mapel WHERE id_mapel='$id_mapel'"));
$qsetting = mysqli_fetch_array(mysqli_query($koneksi, "SELECT poin_benar,poin_salah,poin_kosong FROM setting WHERE id_setting=1"));

$mode_ujian = 'reguler';
if (!empty($qujian['mode_ujian'])) {
    $mode_ujian = strtolower($qujian['mode_ujian']);
} elseif (!empty($quero['mode_ujian'])) {
    $mode_ujian = strtolower($quero['mode_ujian']);
}

$p_benar = (isset($qujian['poin_benar']) && $qujian['poin_benar'] !== null && $qujian['poin_benar'] !== '') 
    ? floatval($qujian['poin_benar']) 
    : ((isset($quero['poin_benar']) && $quero['poin_benar'] !== null && $quero['poin_benar'] !== '') 
        ? floatval($quero['poin_benar']) 
        : ((isset($qsetting['poin_benar']) && $qsetting['poin_benar'] !== null && $qsetting['poin_benar'] !== '') 
            ? floatval($qsetting['poin_benar']) : 4.0));

$p_salah = (isset($qujian['poin_salah']) && $qujian['poin_salah'] !== null && $qujian['poin_salah'] !== '') 
    ? floatval($qujian['poin_salah']) 
    : ((isset($quero['poin_salah']) && $quero['poin_salah'] !== null && $quero['poin_salah'] !== '') 
        ? floatval($quero['poin_salah']) 
        : ((isset($qsetting['poin_salah']) && $qsetting['poin_salah'] !== null && $qsetting['poin_salah'] !== '') 
            ? floatval($qsetting['poin_salah']) : -1.0));

$p_kosong = (isset($qujian['poin_kosong']) && $qujian['poin_kosong'] !== null && $qujian['poin_kosong'] !== '') 
    ? floatval($qujian['poin_kosong']) 
    : ((isset($quero['poin_kosong']) && $quero['poin_kosong'] !== null && $quero['poin_kosong'] !== '') 
        ? floatval($quero['poin_kosong']) 
        : ((isset($qsetting['poin_kosong']) && $qsetting['poin_kosong'] !== null && $qsetting['poin_kosong'] !== '') 
            ? floatval($qsetting['poin_kosong']) : 0.0));

$target_pg = (!empty($qujian['tampil_pg']) && $qujian['tampil_pg'] > 0) ? (int)$qujian['tampil_pg'] : ((!empty($quero['tampil_pg']) && $quero['tampil_pg'] > 0) ? (int)$quero['tampil_pg'] : $cekpg);
$target_esai = (!empty($qujian['tampil_esai']) && $qujian['tampil_esai'] > 0) ? (int)$qujian['tampil_esai'] : ((!empty($quero['tampil_esai']) && $quero['tampil_esai'] > 0) ? (int)$quero['tampil_esai'] : $cekesai);

$soalpg = min($cekpg, $target_pg);
$soalesai = min($cekesai, $target_esai);

$jumjawab = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jawaban_temp WHERE id_mapel='$id_mapel' AND id_siswa='$id_siswa' AND id_ujian='$id_ujian' AND jawaban IS NOT NULL AND jawaban != '' AND UPPER(jawaban) != 'X'"));
if ($jumjawab == 0) {
    // Check if answers were already stored in jawaban
    $jumjawab = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jawaban WHERE id_mapel='$id_mapel' AND id_siswa='$id_siswa' AND id_ujian='$id_ujian' AND jawaban IS NOT NULL AND jawaban != '' AND UPPER(jawaban) != 'X'"));
}

$cekragu = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jawaban_temp WHERE id_mapel='$id_mapel' AND id_siswa='$id_siswa' AND id_ujian='$id_ujian' AND ragu='1'"));
$jumsoal = $soalpg + $soalesai;

if ($mode_ujian === 'olimpiade') {
    // Mode Olimpiade: Boleh mengosongi jawaban, tapi tidak boleh ragu
    if ($cekragu == 0) {
        $kosong = max(0, $jumsoal - $jumjawab);
        echo json_encode([
            'status' => 'ok_olimpiade',
            'mode' => 'olimpiade',
            'terjawab' => $jumjawab,
            'kosong' => $kosong,
            'total' => $jumsoal,
            'poin_benar' => $p_benar,
            'poin_salah' => $p_salah,
            'poin_kosong' => $p_kosong
        ]);
    } else {
        echo "ragu";
    }
} else {
    // Mode Reguler: Wajib menjawab semua soal!
    if ($jumjawab >= $jumsoal) {
        if ($cekragu == 0) {
            echo "ok";
        } else {
            echo "ragu";
        }
    } else {
        echo "belum";
    }
}
