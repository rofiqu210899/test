<?php
require "../../config/config.default.php";
require "../../vendor/autoload.php";
require("../../config/config.function.php");
cek_session_admin();

if (isset($_FILES['file']['name']) && !empty($_FILES['file']['tmp_name'])) {
    $ext = ['xls', 'xlsx'];
    $arr_file = explode('.', $_FILES['file']['name']);
    $extension = strtolower(end($arr_file));
    if (in_array($extension, $ext)) {
        try {
            if ('xls' == $extension) {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
            } else {
                $reader = new \PhpSpreadsheet\Reader\Xlsx();
            }

            $spreadsheet = $reader->load($_FILES['file']['tmp_name']);
            $sheetData = $spreadsheet->getActiveSheet()->toArray();
            if (count($sheetData) <= 1) {
                echo "File Excel kosong atau tidak memiliki baris data siswa.";
                exit;
            }

            $sukses = $gagal = 0;
            mysqli_query($koneksi, "TRUNCATE siswa");

            for ($i = 1; $i < count($sheetData); $i++) {
                $id_siswa   = trim((string)($sheetData[$i]['0'] ?? ''));
                $nis        = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['1'] ?? '')));
                $no_peserta = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['2'] ?? '')));
                $nama_raw   = trim((string)($sheetData[$i]['3'] ?? ''));
                $nama       = mysqli_real_escape_string($koneksi, $nama_raw);
                $level      = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['4'] ?? '')));
                $kelas      = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['5'] ?? '')));
                $pk_raw     = trim((string)($sheetData[$i]['6'] ?? ''));
                $pk         = mysqli_real_escape_string($koneksi, $pk_raw === '' ? 'semua' : $pk_raw);
                $sesi       = (int)($sheetData[$i]['7'] ?? 1);
                if ($sesi <= 0) $sesi = 1;
                $ruang      = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['8'] ?? '')));
                $username   = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['9'] ?? '')));
                $password   = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['10'] ?? '')));
                $foto       = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['11'] ?? '')));
                $server     = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['12'] ?? '')));
                $agama      = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['13'] ?? '')));
                $nohp       = mysqli_real_escape_string($koneksi, trim((string)($sheetData[$i]['14'] ?? '')));

                if ($nama_raw === '') {
                    continue;
                }

                if ($kelas !== '' && mysqli_num_rows(mysqli_query($koneksi, "SELECT id_kelas FROM kelas WHERE id_kelas='$kelas'")) == 0) {
                    mysqli_query($koneksi, "INSERT INTO kelas (id_kelas,level,nama) VALUES ('$kelas','$level','$kelas')");
                }
                if ($setting['jenjang'] == 'SMK' && $pk !== '' && mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pk FROM pk WHERE id_pk='$pk'")) == 0) {
                    mysqli_query($koneksi, "INSERT INTO pk (id_pk,program_keahlian) VALUES ('$pk','$pk')");
                }
                if ($level !== '' && mysqli_num_rows(mysqli_query($koneksi, "SELECT kode_level FROM level WHERE kode_level='$level'")) == 0) {
                    mysqli_query($koneksi, "INSERT INTO level (kode_level,keterangan) VALUES ('$level','$level')");
                }
                if ($ruang !== '' && mysqli_num_rows(mysqli_query($koneksi, "SELECT kode_ruang FROM ruang WHERE kode_ruang='$ruang'")) == 0) {
                    mysqli_query($koneksi, "INSERT INTO ruang (kode_ruang,keterangan) VALUES ('$ruang','$ruang')");
                }
                if (mysqli_num_rows(mysqli_query($koneksi, "SELECT kode_sesi FROM sesi WHERE kode_sesi='$sesi'")) == 0) {
                    mysqli_query($koneksi, "INSERT INTO sesi (kode_sesi,nama_sesi) VALUES ('$sesi','$sesi')");
                }
                if ($server !== '' && mysqli_num_rows(mysqli_query($koneksi, "SELECT kode_server FROM server WHERE kode_server='$server'")) == 0) {
                    mysqli_query($koneksi, "INSERT INTO server (kode_server,nama_server,status) VALUES ('$server','$server','aktif')");
                }

                if ($id_siswa !== '' && is_numeric($id_siswa) && (int)$id_siswa > 0) {
                    $id_int = (int)$id_siswa;
                    $sql = "INSERT INTO siswa (id_siswa,id_kelas,idpk,nis,no_peserta,nama,level,sesi,ruang,username,password,foto,server,agama,hp) VALUES ('$id_int','$kelas','$pk','$nis','$no_peserta','$nama','$level','$sesi','$ruang','$username','$password','$foto','$server','$agama','$nohp')";
                } else {
                    $sql = "INSERT INTO siswa (id_kelas,idpk,nis,no_peserta,nama,level,sesi,ruang,username,password,foto,server,agama,hp) VALUES ('$kelas','$pk','$nis','$no_peserta','$nama','$level','$sesi','$ruang','$username','$password','$foto','$server','$agama','$nohp')";
                }
                $exec = mysqli_query($koneksi, $sql);
                ($exec) ? $sukses++ : $gagal++;
            }
            echo "Berhasil: $sukses | Gagal: $gagal";
        } catch (\Throwable $e) {
            echo "Gagal membaca file Excel: " . htmlspecialchars($e->getMessage());
        }
    } else {
        echo "Pilih file yang bertipe xlsx atau xls";
    }
} else {
    echo "File tidak ditemukan atau gagal diunggah ke server.";
}
