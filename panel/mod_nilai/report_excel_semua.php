<?php
require("../../config/config.default.php");
require("../../config/config.function.php");
require("../../config/functions.crud.php");
require("../../config/dis.php");

$id_pengawas = (int)($_SESSION['id_pengawas'] ?? 0);
if ($id_pengawas <= 0) {
    header('location:../login.php');
    exit;
}
// Export seluruh tingkatan berisi semua data nilai, sehingga hanya admin yang
// dapat mengunduh rekap global lintas kelas/level.
cek_session_admin();

$kodeujian = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_jenis FROM jenis WHERE status='aktif' ORDER BY id_jenis LIMIT 1"));
$kode_ujian = $kodeujian['id_jenis'] ?? '';
$kode_ujian_sql = mysqli_real_escape_string($koneksi, $kode_ujian);

$mapels = [];
$q_mapel = mysqli_query($koneksi, "SELECT a.id_mapel, a.kode, a.nama
    FROM mapel a
    INNER JOIN nilai b ON a.id_mapel=b.id_mapel
    WHERE b.kode_ujian='$kode_ujian_sql'
    GROUP BY a.id_mapel, a.kode, a.nama
    ORDER BY a.level ASC, a.nama ASC");
if ($q_mapel) {
    while ($row = mysqli_fetch_assoc($q_mapel)) {
        $mapels[] = $row;
    }
}

// Ambil seluruh nilai sekali saja. Ini menghindari query N x M ketika jumlah
// siswa dan mata pelajaran cukup besar.
$nilai_semua = [];
$q_nilai = mysqli_query($koneksi, "SELECT id_siswa, id_mapel, jml_benar, jml_salah, skor
    FROM nilai WHERE kode_ujian='$kode_ujian_sql'");
if ($q_nilai) {
    while ($row_nilai = mysqli_fetch_assoc($q_nilai)) {
        $nilai_semua[(int)$row_nilai['id_siswa']][(int)$row_nilai['id_mapel']] = $row_nilai;
    }
}

$filename = 'REKAP_NILAI_SEMUA_TINGKATAN_' . date('Ymd_His') . '.xls';
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

function excel_text($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<style>
    .str { mso-number-format:\@; }
    th, td { white-space: nowrap; }
</style>
<h3>REKAP NILAI SEMUA TINGKATAN</h3>
<p><?= excel_text($setting['sekolah'] ?? '') ?></p>
<p>Jenis Ujian: <?= excel_text($kode_ujian) ?> | Dicetak: <?= date('d-m-Y H:i:s') ?></p>
<table border="1">
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">No Peserta</th>
            <th rowspan="2">Nama Peserta</th>
            <th rowspan="2">Tingkat</th>
            <th rowspan="2">Kelas</th>
            <?php foreach ($mapels as $mapel) : ?>
                <th colspan="3"><?= excel_text($mapel['nama']) ?></th>
            <?php endforeach; ?>
        </tr>
        <tr>
            <?php foreach ($mapels as $mapel) : ?>
                <th><?= excel_text($mapel['kode']) ?> - B</th>
                <th><?= excel_text($mapel['kode']) ?> - S</th>
                <th><?= excel_text($mapel['kode']) ?> - SKOR</th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 0;
        $siswa_q = mysqli_query($koneksi, "SELECT id_siswa, no_peserta, nama, level, id_kelas
            FROM siswa ORDER BY level ASC, id_kelas ASC, nama ASC");
        while ($siswa = mysqli_fetch_assoc($siswa_q)) :
            $no++;
            $id_siswa = (int)$siswa['id_siswa'];
        ?>
            <tr>
                <td><?= $no ?></td>
                <td class="str"><?= excel_text($siswa['no_peserta']) ?></td>
                <td><?= excel_text($siswa['nama']) ?></td>
                <td><?= excel_text($siswa['level']) ?></td>
                <td class="str"><?= excel_text($siswa['id_kelas']) ?></td>
                <?php foreach ($mapels as $mapel) :
                    $id_mapel = (int)$mapel['id_mapel'];
                    $nilai = $nilai_semua[$id_siswa][$id_mapel] ?? null;
                ?>
                    <td><?= excel_text($nilai['jml_benar'] ?? '') ?></td>
                    <td><?= excel_text($nilai['jml_salah'] ?? '') ?></td>
                    <td><?= $nilai && $nilai['skor'] !== null ? number_format((float)$nilai['skor'], 2, '.', '') : '' ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
