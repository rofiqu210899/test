<?php
require("config/config.default.php");
require("config/config.function.php");
require("config/functions.crud.php");

header('Content-Type: text/html; charset=utf-8');

$username = isset($_GET['username']) ? trim($_GET['username']) : '241739';

echo "<!DOCTYPE html><html><head><title>Pemulihan Nilai CBT</title>";
echo "<style>body{font-family:sans-serif;padding:30px;background:#f4f6f9;} .card{background:#fff;border-radius:8px;padding:25px;box-shadow:0 4px 6px rgba(0,0,0,0.1);max-width:800px;margin:auto;} .success{color:#155724;background:#d4edda;border:1px solid #c3e6cb;padding:15px;border-radius:4px;margin-bottom:20px;} table{width:100%;border-collapse:collapse;margin-top:15px;} th,td{border:1px solid #ddd;padding:8px 12px;text-align:left;} th{background:#f8f9fa;}</style>";
echo "</head><body><div class='card'>";
echo "<h2>Tool Pemulihan Nilai Siswa</h2>";

// 1. Cari siswa
$q_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE username='$username' OR nis='$username'");
$siswa = mysqli_fetch_assoc($q_siswa);

if (!$siswa) {
    echo "<p style='color:red;'>Siswa dengan username/NIS <b>$username</b> tidak ditemukan.</p></div></body></html>";
    exit;
}

$ids = (int)$siswa['id_siswa'];
echo "<p><b>Nama Siswa:</b> {$siswa['nama']} (NIS/User: {$siswa['username']}, Kelas: {$siswa['id_kelas']})</p>";

// 2. Cari semua record nilai siswa ini
$q_nilai = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_siswa='$ids'");
$total_pulih = 0;

while ($row_nilai = mysqli_fetch_assoc($q_nilai)) {
    $idu = (int)$row_nilai['id_ujian'];
    $idm = (int)$row_nilai['id_mapel'];
    $id_nilai = (int)$row_nilai['id_nilai'];

    // Cek keberadaan jawaban di jawaban_temp atau jawaban
    $c_temp = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_jawaban FROM jawaban_temp WHERE id_siswa='$ids' AND id_mapel='$idm'"));
    $c_jwb = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_jawaban FROM jawaban WHERE id_siswa='$ids' AND id_mapel='$idm'"));

    echo "<hr><h4>Pemeriksaan Ujian ID: $idu | Mapel ID: $idm</h4>";
    echo "<p>Status di tabel nilai saat ini -> Benar: <b>{$row_nilai['jml_benar']}</b> | Salah: <b>{$row_nilai['jml_salah']}</b> | Skor: <b>{$row_nilai['skor']}</b></p>";
    echo "<p>Fisik jawaban ditemukan -> Di jawaban_temp: <b>$c_temp soal</b> | Di jawaban permanen: <b>$c_jwb soal</b></p>";

    if ($c_temp > 0 || $c_jwb > 0) {
        // Pindahkan dari jawaban_temp jika ada
        if ($c_temp > 0) {
            mysqli_query($koneksi, "INSERT IGNORE INTO jawaban (id_jawaban, id_siswa, id_mapel, id_soal, id_ujian, jawaban, jawabx, jenis, esai, nilai_esai, ragu)
                SELECT id_jawaban, id_siswa, id_mapel, id_soal, '$idu', jawaban, jawabx, jenis, esai, nilai_esai, ragu 
                FROM jawaban_temp WHERE id_siswa='$ids' AND id_mapel='$idm'");
            mysqli_query($koneksi, "DELETE FROM jawaban_temp WHERE id_siswa='$ids' AND id_mapel='$idm'");
        }

        // Samakan id_ujian di tabel jawaban
        mysqli_query($koneksi, "UPDATE jawaban SET id_ujian='$idu' WHERE id_siswa='$ids' AND id_mapel='$idm'");

        // Hitung ulang nilai secara akurat dari bank soal
        $mapel = fetch($koneksi, 'mapel', ['id_mapel' => $idm]);
        $ujian = fetch($koneksi, 'ujian', ['id_ujian' => $idu]);
        $soal_pg = select($koneksi, 'soal', ['id_mapel' => $idm, 'jenis' => 1]);
        $soal_esai = select($koneksi, 'soal', ['id_mapel' => $idm, 'jenis' => 2]);

        $tampil_pg = !empty($ujian['tampil_pg']) ? (int)$ujian['tampil_pg'] : (!empty($mapel['tampil_pg']) ? (int)$mapel['tampil_pg'] : count($soal_pg));
        $tampil_pg = max(1, $tampil_pg);
        $bobot_pg = !empty($ujian['bobot_pg']) ? (float)$ujian['bobot_pg'] : (!empty($mapel['bobot_pg']) ? (float)$mapel['bobot_pg'] : 100);

        $benar = 0;
        $salah = 0;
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
                $salah++;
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

        $skor_baru = round(($benar / $tampil_pg) * $bobot_pg, 2);
        $jml_salah_baru = max(0, $tampil_pg - $benar);

        $upd_data = [
            'jml_benar' => $benar,
            'jml_salah' => $jml_salah_baru,
            'skor' => $skor_baru,
            'total' => $skor_baru,
            'jawaban' => serialize($arr_jwb),
            'jawaban_esai' => serialize($arr_esai),
            'online' => 0
        ];
        update($koneksi, 'nilai', $upd_data, ['id_nilai' => $id_nilai]);

        echo "<div class='success'>";
        echo "<b>Alhamdulillah! Nilai Berhasil Dipulihkan:</b><br>";
        echo "Total Soal: <b>$tampil_pg</b><br>";
        echo "Jawaban Benar: <b style='color:green;'>$benar</b><br>";
        echo "Jawaban Salah: <b style='color:red;'>$jml_salah_baru</b><br>";
        echo "Nilai Akhir: <b style='font-size:20px;color:blue;'>$skor_baru</b>";
        echo "</div>";

        echo "<table><tr><th>No</th><th>ID Soal</th><th>Jawaban Siswa</th><th>Kunci Asli</th><th>Hasil</th></tr>";
        $no = 1;
        foreach ($soal_pg as $s) {
            $j = $arr_jwb[$s['id_soal']] ?? 'X';
            $k = strtoupper(trim($s['jawaban']));
            $status = ($j === $k) ? "<span style='color:green;font-weight:bold;'>BENAR</span>" : "<span style='color:red;'>SALAH</span>";
            echo "<tr><td>$no</td><td>{$s['id_soal']}</td><td><b>$j</b></td><td>$k</td><td>$status</td></tr>";
            $no++;
        }
        echo "</table>";
        $total_pulih++;
    } else {
        echo "<p style='color:orange;'>Tidak ditemukan fisik jawaban di database untuk ujian ini.</p>";
    }
}

if ($total_pulih > 0) {
    echo "<p style='margin-top:20px;'><a href='panel/?pg=nilaiujian&ac=jawaban&id=41&ids=$ids' target='_blank' style='background:#007bff;color:#fff;padding:10px 18px;text-decoration:none;border-radius:4px;display:inline-block;'>Lihat Hasil di Panel Nilai</a></p>";
}

echo "</div></body></html>";
