<?php
require("../../config/config.default.php");
require("../../config/config.function.php");
require("../../config/functions.crud.php");
cek_session_guru();
$idnilai = (int)($_POST['id'] ?? 0);
if ($idnilai <= 0) {
    http_response_code(400);
    exit('ID nilai tidak valid');
}
$nilai = fetch($koneksi, 'nilai', array('id_nilai' => $idnilai));
if (!$nilai) {
    http_response_code(404);
    exit('Data nilai tidak ditemukan');
}
$idu = $nilai['id_ujian'];
$idm = $nilai['id_mapel'];
$ids = $nilai['id_siswa'];
$ujian_akses = fetch($koneksi, 'ujian', array('id_ujian' => $idu));
$pengawas_level = $_SESSION['level'] ?? '';
if (!$ujian_akses || ($pengawas_level !== 'admin' && (int)($ujian_akses['id_guru'] ?? 0) !== (int)($_SESSION['id_pengawas'] ?? 0))) {
    http_response_code(403);
    exit('Tidak memiliki izin untuk mengulang ujian ini');
}
$where2 = array(
    'id_mapel' => $idm,
    'id_siswa' => $ids,
    'id_ujian' => $idu
);
delete($koneksi, 'nilai', ['id_nilai' => $idnilai]);
delete($koneksi, 'pengacak', $where2);
//delete($koneksi, 'pengacakopsi', $where2);
delete($koneksi, 'jawaban', $where2);
//delete($koneksi, 'hasil_jawaban', $where2);
