<?php
require("../../config/config.default.php");
require("../../config/config.function.php");
require("../../config/functions.crud.php");
cek_session_guru();
(isset($_GET['pg'])) ? $pg = $_GET['pg'] : $pg = '';
if ($pg == 'ubah') {
    $wkt = explode(" ",  $_POST['tgl_ujian']);
    $wkt_ujian = $wkt[1];
    $id = $_POST['idm'];
    $acak = (isset($_POST['acak'])) ? 1 : 0;
    $token = (isset($_POST['token'])) ? 1 : 0;
    $hasil = (isset($_POST['hasil'])) ? 1 : 0;
    $acakopsi = (isset($_POST['acakopsi'])) ? 1 : 0;
    $reset = (isset($_POST['reset'])) ? 1 : 0;
    $ulangkkm = (isset($_POST['ulangkkm'])) ? 1 : 0;
    $mode_ujian = (!empty($_POST['mode_ujian']) && $_POST['mode_ujian'] == 'olimpiade') ? 'olimpiade' : 'reguler';
    $poin_benar = (isset($_POST['poin_benar']) && $_POST['poin_benar'] !== '') ? floatval($_POST['poin_benar']) : null;
    $poin_salah = (isset($_POST['poin_salah']) && $_POST['poin_salah'] !== '') ? floatval($_POST['poin_salah']) : null;
    $poin_kosong = (isset($_POST['poin_kosong']) && $_POST['poin_kosong'] !== '') ? floatval($_POST['poin_kosong']) : null;
    $data = [
        'mode_ujian'         => $mode_ujian,
        'poin_benar'         => $poin_benar,
        'poin_salah'         => $poin_salah,
        'poin_kosong'        => $poin_kosong,
        'lama_ujian'         => $_POST['lama_ujian'],
        'tgl_ujian'        => $_POST['tgl_ujian'],
        'tgl_selesai'        => $_POST['tgl_selesai'],
        'waktu_ujian' => $wkt_ujian,
        'sesi'       => $_POST['sesi'],
        'acak'        => $acak,
        'token'        => $token,
        'hasil'        => $hasil,
        'ulang'        => $acakopsi,
        'reset'        => $reset,
        'btn_selesai'       => $_POST['btn_selesai'],
        'ulang_kkm'        => $ulangkkm,
        'pelanggaran'       => $_POST['pelanggaran']
    ];
    $exec = update($koneksi, 'ujian', $data, ['id_ujian' => $id]);
    if ($exec) {
        update($koneksi, 'nilai', ['hasil' => $hasil], ['id_ujian' => $id]);
    }
    echo mysqli_error($koneksi);
}
if ($pg == 'tambah') {
    $wkt = explode(" ",  $_POST['tgl_ujian']);
    $wkt_ujian = $wkt[1];
    $acak = (isset($_POST['acak'])) ? 1 : 0;
    $token = (isset($_POST['token'])) ? 1 : 0;
    $hasil = (isset($_POST['hasil'])) ? 1 : 0;
    $acakopsi = (isset($_POST['acakopsi'])) ? 1 : 0;
    $reset = (isset($_POST['reset'])) ? 1 : 0;
    $ulangkkm = (isset($_POST['ulangkkm'])) ? 1 : 0;
    $bank = fetch($koneksi, 'mapel', ['id_mapel' => $_POST['idmapel']]);
    $mode_ujian = (!empty($_POST['mode_ujian']) && $_POST['mode_ujian'] == 'olimpiade') ? 'olimpiade' : ((!empty($bank['mode_ujian']) && $bank['mode_ujian'] == 'olimpiade') ? 'olimpiade' : 'reguler');
    $poin_benar = (isset($_POST['poin_benar']) && $_POST['poin_benar'] !== '') ? floatval($_POST['poin_benar']) : null;
    $poin_salah = (isset($_POST['poin_salah']) && $_POST['poin_salah'] !== '') ? floatval($_POST['poin_salah']) : null;
    $poin_kosong = (isset($_POST['poin_kosong']) && $_POST['poin_kosong'] !== '') ? floatval($_POST['poin_kosong']) : null;
    $data = [
        'mode_ujian' => $mode_ujian,
        'poin_benar' => $poin_benar,
        'poin_salah' => $poin_salah,
        'poin_kosong' => $poin_kosong,
        'id_pk'     => $bank['idpk'],
        'id_mapel'         => $_POST['idmapel'],
        'nama'          => $bank['kode'],
        'jml_soal'   => $bank['jml_soal'],
        'jml_esai'         => $bank['jml_esai'],
        'lama_ujian'         => $_POST['lama_ujian'],
        'tgl_ujian'        => $_POST['tgl_ujian'],
        'tgl_selesai'        => $_POST['tgl_selesai'],
        'waktu_ujian'     => $wkt_ujian,
        'level'     => $bank['level'],
        'sesi'       => $_POST['sesi'],
        'acak'        => $acak,
        'token'        => $token,
        'status'        => 1,
        'bobot_pg'        => $bank['bobot_pg'],
        'bobot_esai'        => $bank['bobot_esai'],
        'id_guru'        => $_SESSION['id_pengawas'],
        'tampil_pg'        => $bank['tampil_pg'],
        'tampil_esai'        => $bank['tampil_esai'],
        'hasil'        => $hasil,
        'kelas'        => $bank['kelas'],
        'opsi'        => $bank['opsi'],
        'kode_ujian'        => $_POST['kode_ujian'],
        'kkm'        => $bank['kkm'],
        'ulang'        => $acakopsi,
        'soal_agama'        => $bank['soal_agama'],
        'kode_nama'        => $bank['kode'],
        'reset'        => $reset,
        'btn_selesai'       => $_POST['btn_selesai'],
        'ulang_kkm'        => $ulangkkm,
        'pelanggaran'       => $_POST['pelanggaran']
    ];
    $cek = rowcount($koneksi, 'ujian', ['kode_nama' => $bank['kode'], 'sesi' => $_POST['sesi']]);
    if ($cek > 0) {
        echo "jadwal sudah ada";
    } else {
        $exec = insert($koneksi, 'ujian', $data);
        if ($exec) {
            echo $exec;
        } else {
            echo mysqli_error($koneksi);
        }
    }
}
if ($pg == 'aktivasi') {
    $ujians = isset($_POST['ujian']) && is_array($_POST['ujian']) ? $_POST['ujian'] : [];
    if (empty($ujians)) {
        echo "Pilih minimal satu jadwal ujian.";
        exit;
    }
    $aksi = $_POST['aksi'] ?? '';
    $updated = 0;
    $deleted = 0;

    if ($aksi === 'hapus') {
        foreach ($ujians as $ujian) {
            $id_u = intval($ujian);
            if ($id_u <= 0) continue;
            if (delete($koneksi, 'ujian', ['id_ujian' => $id_u])) {
                $deleted++;
            }
        }
        echo "Berhasil menghapus $deleted jadwal ujian.";
        exit;
    }

    $update_data = [];
    if ($aksi === '1' || $aksi === '0') {
        $update_data['status'] = intval($aksi);
    }
    if (!empty($_POST['sesi'])) {
        $update_data['sesi'] = $_POST['sesi'];
    }
    if (!empty($_POST['tgl_ujian'])) {
        $tgl_u = trim($_POST['tgl_ujian']);
        $update_data['tgl_ujian'] = $tgl_u;
        $wkt = explode(' ', $tgl_u);
        if (!empty($wkt[1])) {
            $update_data['waktu_ujian'] = $wkt[1];
        }
    }
    if (!empty($_POST['tgl_selesai'])) {
        $update_data['tgl_selesai'] = trim($_POST['tgl_selesai']);
    }
    if (isset($_POST['lama_ujian']) && $_POST['lama_ujian'] !== '') {
        $durasi = intval($_POST['lama_ujian']);
        if ($durasi < 1) {
            echo "Durasi pengerjaan harus minimal 1 menit.";
            exit;
        }
        $update_data['lama_ujian'] = $durasi;
    }
    if (isset($_POST['btn_selesai']) && $_POST['btn_selesai'] !== '') {
        $update_data['btn_selesai'] = max(0, intval($_POST['btn_selesai']));
    }
    if (isset($_POST['pelanggaran']) && $_POST['pelanggaran'] !== '') {
        $update_data['pelanggaran'] = max(0, intval($_POST['pelanggaran']));
    }
    $flag_map = [
        'acak' => 'acak',
        'acakopsi' => 'ulang',
        'token' => 'token',
        'hasil' => 'hasil',
        'reset' => 'reset',
    ];
    foreach ($flag_map as $post_key => $col_name) {
        if (isset($_POST[$post_key]) && ($_POST[$post_key] === '1' || $_POST[$post_key] === '0')) {
            $update_data[$col_name] = intval($_POST[$post_key]);
        }
    }

    if (empty($update_data)) {
        echo "Pilih minimal satu perubahan (Aksi, Sesi, Waktu, Lama Ujian, Selesai, Pelanggaran, atau Opsi).";
        exit;
    }

    foreach ($ujians as $ujian) {
        $id_u = intval($ujian);
        if ($id_u <= 0) continue;
        $exec = update($koneksi, 'ujian', $update_data, ['id_ujian' => $id_u]);
        if ($exec) {
            $updated++;
            if (isset($update_data['hasil'])) {
                update($koneksi, 'nilai', ['hasil' => $update_data['hasil']], ['id_ujian' => $id_u]);
            }
            if (isset($update_data['status']) && $update_data['status'] == 0) {
                $q_unfinish = mysqli_query($koneksi, "SELECT id_siswa, id_mapel FROM nilai WHERE id_ujian='$id_u' AND (ujian_selesai IS NULL OR ujian_selesai='' OR skor IS NULL)");
                while ($row_uf = mysqli_fetch_assoc($q_unfinish)) {
                    finalkan_ujian_siswa($koneksi, $id_u, $row_uf['id_mapel'], $row_uf['id_siswa'], $datetime, $tanggal, $waktu, $setting);
                }
            }
        }
    }
    echo "Berhasil memperbarui $updated jadwal ujian.";
}
if ($pg == 'toggle_status') {
    $id_u = intval($_POST['id_ujian'] ?? 0);
    $new_status = intval($_POST['status'] ?? 0);
    if ($id_u > 0) {
        $exec = update($koneksi, 'ujian', ['status' => $new_status], ['id_ujian' => $id_u]);
        if ($exec && $new_status == 0) {
            $q_unfinish = mysqli_query($koneksi, "SELECT id_siswa, id_mapel FROM nilai WHERE id_ujian='$id_u' AND (ujian_selesai IS NULL OR ujian_selesai='' OR skor IS NULL)");
            while ($row_uf = mysqli_fetch_assoc($q_unfinish)) {
                finalkan_ujian_siswa($koneksi, $id_u, $row_uf['id_mapel'], $row_uf['id_siswa'], $datetime, $tanggal, $waktu, $setting);
            }
        }
        echo $exec ? 'OK' : mysqli_error($koneksi);
    }
}
if ($pg == 'token') {
    function create_random($length)
    {
        $data = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $string = '';
        for ($i = 0; $i < $length; $i++) {
            $pos = rand(0, strlen($data) - 1);
            $string .= $data[$pos];
        }
        return $string;
    }
    $token = create_random(6);
    $now = date('Y-m-d H:i:s');
    echo $token;
    $cek = rowcount($koneksi, 'token');
    if ($cek <> 0) {
        $query = fetch($koneksi, 'token');
        $time = $query['time'];
        $tgl = buat_tanggal('H:i:s', $time);
        $exec = update($koneksi, 'token', ['token' => $token, 'time' => $now], ['id_token' => 1]);
    } else {
        $exec = insert($koneksi, 'token', ['token' => $token, 'masa_berlaku' => '00:15:00']);
    }
}
