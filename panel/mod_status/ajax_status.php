<?php
require("../../config/config.default.php");
require("../../config/config.function.php");
require("../../config/functions.crud.php");
cek_session_guru();
(isset($_GET['pg'])) ? $pg = $_GET['pg'] : $pg = '';
if ($pg == 'selesaikan') {
    $idnilai = $_POST['id'];
    $nilai = fetch($koneksi, 'nilai', array('id_nilai' => $idnilai));
    $idm = $nilai['id_mapel'];
    $ids = $nilai['id_siswa'];
    $idu = $nilai['id_ujian'];
    finalkan_ujian_siswa($koneksi, $idu, $idm, $ids, $datetime, $tanggal, $waktu, $setting);
    echo "Berhasil diselesaikan";
}
if ($pg == 'selesaisemua') {
    if (empty($_GET['id'])) {
        $query = mysqli_query($koneksi, "SELECT * FROM nilai where skor is null or ujian_selesai is null or ujian_selesai=''");
    } else {
        $query = mysqli_query($koneksi, "SELECT * FROM nilai where (skor is null or ujian_selesai is null or ujian_selesai='') and id_ujian='$_GET[id]'");
    }

    while ($nilai = mysqli_fetch_assoc($query)) {
        finalkan_ujian_siswa($koneksi, $nilai['id_ujian'], $nilai['id_mapel'], $nilai['id_siswa'], $datetime, $tanggal, $waktu, $setting);
    }
    echo "Berhasil diselesaikan";
}
if ($pg == 'resetlogin') {
    $kode = $_POST['kode'];
    $query = mysqli_query($koneksi, "UPDATE nilai set online='0' where id_nilai in (" . $kode . ")");
    if ($query) {
        echo 1;
    } else {
        echo 0;
    }
}
if ($pg == 'ulangujian') {
    $idnilai = $_POST['id'];
    $nilai = fetch($koneksi, 'nilai', array('id_nilai' => $idnilai));
    $idu = $nilai['id_ujian'];
    $idm = $nilai['id_mapel'];
    $ids = $nilai['id_siswa'];
    $where2 = array(
        'id_mapel' => $idm,
        'id_siswa' => $ids,
        'id_ujian' => $idu
    );
    delete($koneksi, 'nilai', ['id_nilai' => $idnilai]);
    delete($koneksi, 'jawaban', $where2);
}
if ($pg == 'toggle_pause') {
    header('Content-Type: application/json');
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if (!$id) {
        echo json_encode(['status' => 'error', 'message' => 'ID nilai tidak valid']);
        exit;
    }

    // Auto-migrate column jika belum ada
    $check_col = mysqli_query($koneksi, "SHOW COLUMNS FROM nilai LIKE 'is_pause'");
    if (mysqli_num_rows($check_col) == 0) {
        mysqli_query($koneksi, "ALTER TABLE nilai ADD COLUMN is_pause TINYINT(1) NOT NULL DEFAULT 0, ADD COLUMN time_pause DATETIME DEFAULT NULL");
    }

    $nilai = fetch($koneksi, 'nilai', ['id_nilai' => $id]);
    if (!$nilai) {
        echo json_encode(['status' => 'error', 'message' => 'Data ujian siswa tidak ditemukan']);
        exit;
    }

    $is_paused = (isset($nilai['is_pause']) && $nilai['is_pause'] == 1);
    if (!$is_paused) {
        // PAUSE: Waktu dihentikan
        $now = date('Y-m-d H:i:s');
        mysqli_query($koneksi, "UPDATE nilai SET is_pause = 1, time_pause = '$now', ujian_berlangsung = '$now' WHERE id_nilai = '$id'");
        echo json_encode([
            'status' => 'ok',
            'action' => 'paused',
            'message' => 'Waktu ujian siswa berhasil dijeda (dihentikan sementara).'
        ]);
    } else {
        // RESUME: Waktu dilanjutkan
        $now = time();
        $time_pause = !empty($nilai['time_pause']) ? strtotime($nilai['time_pause']) : strtotime($nilai['ujian_berlangsung']);
        $durasi_pause = max(0, $now - $time_pause);

        $old_mulai = strtotime($nilai['ujian_mulai']);
        $new_mulai = date('Y-m-d H:i:s', $old_mulai + $durasi_pause);
        $datetime_now = date('Y-m-d H:i:s', $now);

        mysqli_query($koneksi, "UPDATE nilai SET is_pause = 0, time_pause = NULL, ujian_mulai = '$new_mulai', ujian_berlangsung = '$datetime_now' WHERE id_nilai = '$id'");

        $menit_pause = floor($durasi_pause / 60);
        $detik_pause = $durasi_pause % 60;
        $info_durasi = ($menit_pause > 0) ? "$menit_pause menit $detik_pause detik" : "$detik_pause detik";

        echo json_encode([
            'status' => 'ok',
            'action' => 'resumed',
            'message' => "Waktu ujian siswa berhasil dilanjutkan (Durasi izin: $info_durasi otomatis dikompensasikan).",
            'durasi_pause' => $durasi_pause
        ]);
    }
    exit;
}

if ($pg == 'toggle_dispensasi') {
    header('Content-Type: application/json');
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $val = isset($_POST['val']) ? intval($_POST['val']) : 0;
    if (!$id) {
        echo json_encode(['status' => 'error', 'message' => 'ID nilai tidak valid']);
        exit;
    }

    $new_status = ($val == 1) ? 'dispensasi' : 'idle';
    $upd = mysqli_query($koneksi, "UPDATE nilai SET dispensasi_kamera='$val', status_kamera='$new_status' WHERE id_nilai='$id'");
    if ($upd) {
        echo json_encode(['status' => 'ok', 'dispensasi' => $val]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
    }
    exit;
}

if ($pg == 'detail_pelanggaran') {
    $id = intval($_POST['id'] ?? 0);
    $nilai = fetch($koneksi, 'nilai', ['id_nilai' => $id]);
    if (!$nilai) {
        echo "<div class='alert alert-danger'>Data tidak ditemukan</div>";
        exit;
    }
    $siswa = fetch($koneksi, 'siswa', ['id_siswa' => $nilai['id_siswa']]);
    $logs = [];
    if (!empty($nilai['log_pelanggaran'])) {
        $decoded = json_decode($nilai['log_pelanggaran'], true);
        if (is_array($decoded)) {
            $logs = $decoded;
        }
    }

    $copies = array_filter($logs, function($l) { return ($l['tipe'] ?? '') === 'copy'; });
    $returns = array_filter($logs, function($l) { return ($l['tipe'] ?? '') === 'return'; });
    $total_keluar = intval($nilai['pindah_tab'] ?? 0);
    $total_durasi = 0;
    foreach ($returns as $r) {
        $total_durasi += intval($r['durasi'] ?? 0);
    }
    $menit_out = floor($total_durasi / 60);
    $detik_out = $total_durasi % 60;
    $durasi_str = ($menit_out > 0) ? "{$menit_out}m {$detik_out}s" : "{$detik_out}s";

    echo "<h4><b>" . htmlspecialchars($siswa['nama'] ?? '') . "</b> (" . htmlspecialchars($siswa['nis'] ?? '') . ")</h4>";
    echo "<div class='row' style='margin-bottom:15px;'>";
    echo "<div class='col-xs-4'><div class='well well-sm text-center' style='margin:0;background:#fcf8e3;'><small>Total Pindah Tab</small><br><b style='font-size:18px;color:#8a6d3b;'>{$total_keluar}x</b></div></div>";
    echo "<div class='col-xs-4'><div class='well well-sm text-center' style='margin:0;background:#f2dede;'><small>Waktu di Luar Tab</small><br><b style='font-size:16px;color:#a94442;'>{$durasi_str}</b></div></div>";
    echo "<div class='col-xs-4'><div class='well well-sm text-center' style='margin:0;background:#d9edf7;'><small>Teks Disalin</small><br><b style='font-size:18px;color:#31708f;'>" . count($copies) . "x</b></div></div>";
    echo "</div>";

    if (count($copies) > 0) {
        echo "<h5 style='font-weight:bold;color:#c9302c;'><i class='fa fa-copy'></i> Teks yang Disalin Siswa (Dicari):</h5>";
        echo "<div style='max-height:180px;overflow-y:auto;background:#fff;border:1px solid #ddd;border-radius:4px;padding:8px;margin-bottom:15px;'>";
        echo "<ul class='list-unstyled' style='margin:0;'>";
        foreach (array_reverse($copies) as $c) {
            $w = htmlspecialchars($c['waktu'] ?? '-');
            $t = htmlspecialchars($c['teks'] ?? '');
            echo "<li style='padding:5px 0;border-bottom:1px dashed #eee;'><span class='label label-danger' style='font-size:10px;'>$w</span> <span style='font-family:monospace;background:#f9f9f9;padding:2px 5px;border-radius:3px;'>\"$t\"</span></li>";
        }
        echo "</ul></div>";
    }

    if (count($returns) > 0) {
        echo "<h5 style='font-weight:bold;color:#ec971f;'><i class='fa fa-history'></i> Riwayat Durasi Keluar Tab:</h5>";
        echo "<div style='max-height:150px;overflow-y:auto;background:#fff;border:1px solid #ddd;border-radius:4px;padding:8px;'>";
        echo "<ul class='list-unstyled' style='margin:0;'>";
        foreach (array_reverse($returns) as $ret) {
            $w = htmlspecialchars($ret['waktu'] ?? '-');
            $d = intval($ret['durasi'] ?? 0);
            $d_str = ($d >= 60) ? floor($d/60) . " m " . ($d%60) . " s" : "{$d} detik";
            echo "<li style='padding:4px 0;border-bottom:1px dashed #eee;'><span class='label label-warning' style='font-size:10px;'>$w</span> Keluar selama <b>$d_str</b></li>";
        }
        echo "</ul></div>";
    }

    if (count($copies) == 0 && count($returns) == 0) {
        echo "<div class='alert alert-info text-center' style='margin:0;'>Belum ada rekaman teks disalin atau durasi keluar.</div>";
    }
    exit;
}
