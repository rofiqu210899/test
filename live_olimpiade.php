<?php
require("config/config.default.php");
require("config/config.candy.php");

// AJAX Handler for Realtime Data
if (isset($_GET['action']) && $_GET['action'] === 'data') {
    header('Content-Type: application/json; charset=utf-8');
    $id_ujian = isset($_GET['id_ujian']) ? intval($_GET['id_ujian']) : 0;

    // Cari jadwal ujian aktif jika tidak ditentukan
    if ($id_ujian <= 0) {
        $q_u = mysqli_query($koneksi, "SELECT id_ujian FROM ujian WHERE status=1 AND mode_ujian='olimpiade' ORDER BY id_ujian DESC LIMIT 1");
        if ($ru = mysqli_fetch_assoc($q_u)) {
            $id_ujian = intval($ru['id_ujian']);
        } else {
            $q_u2 = mysqli_query($koneksi, "SELECT id_ujian FROM ujian WHERE status=1 ORDER BY id_ujian DESC LIMIT 1");
            if ($ru2 = mysqli_fetch_assoc($q_u2)) {
                $id_ujian = intval($ru2['id_ujian']);
            }
        }
    }

    if ($id_ujian <= 0) {
        echo json_encode(['status' => 'empty', 'message' => 'Tidak ada jadwal ujian aktif', 'data' => []]);
        exit;
    }

    $ujian = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM ujian WHERE id_ujian='$id_ujian'"));
    $mapel = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM mapel WHERE id_mapel='$ujian[id_mapel]'"));
    $setting = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM setting WHERE id_setting=1"));
    $is_olim = (($ujian['mode_ujian'] ?? '') === 'olimpiade') || (($mapel['mode_ujian'] ?? '') === 'olimpiade');
    $total_soal = intval($ujian['tampil_pg'] ?: ($mapel['tampil_pg'] ?: $mapel['jml_soal']));

    $p_benar = (isset($ujian['poin_benar']) && $ujian['poin_benar'] !== null && $ujian['poin_benar'] !== '') 
        ? floatval($ujian['poin_benar']) 
        : ((isset($mapel['poin_benar']) && $mapel['poin_benar'] !== null && $mapel['poin_benar'] !== '') 
            ? floatval($mapel['poin_benar']) 
            : ((isset($setting['poin_benar']) && $setting['poin_benar'] !== null && $setting['poin_benar'] !== '') 
                ? floatval($setting['poin_benar']) : 4.0));

    $p_salah = (isset($ujian['poin_salah']) && $ujian['poin_salah'] !== null && $ujian['poin_salah'] !== '') 
        ? floatval($ujian['poin_salah']) 
        : ((isset($mapel['poin_salah']) && $mapel['poin_salah'] !== null && $mapel['poin_salah'] !== '') 
            ? floatval($mapel['poin_salah']) 
            : ((isset($setting['poin_salah']) && $setting['poin_salah'] !== null && $setting['poin_salah'] !== '') 
                ? floatval($setting['poin_salah']) : -1.0));

    $p_kosong = (isset($ujian['poin_kosong']) && $ujian['poin_kosong'] !== null && $ujian['poin_kosong'] !== '') 
        ? floatval($ujian['poin_kosong']) 
        : ((isset($mapel['poin_kosong']) && $mapel['poin_kosong'] !== null && $mapel['poin_kosong'] !== '') 
            ? floatval($mapel['poin_kosong']) 
            : ((isset($setting['poin_kosong']) && $setting['poin_kosong'] !== null && $setting['poin_kosong'] !== '') 
                ? floatval($setting['poin_kosong']) : 0.0));

    // Ambil semua peserta di tabel nilai untuk ujian ini
    $q_peserta = mysqli_query($koneksi, "SELECT n.*, s.nama, s.no_peserta, s.id_kelas, s.ruang, s.sesi 
        FROM nilai n 
        JOIN siswa s ON n.id_siswa=s.id_siswa 
        WHERE n.id_ujian='$id_ujian'");

    $leaderboard = [];
    while ($row = mysqli_fetch_assoc($q_peserta)) {
        $ids = $row['id_siswa'];
        $is_selesai = (!empty($row['ujian_selesai']));

        if ($is_selesai) {
            $benar = intval($row['jml_benar']);
            $salah = intval($row['jml_salah']);
            $kosong = isset($row['jml_kosong']) ? intval($row['jml_kosong']) : max(0, $total_soal - $benar - $salah);
            $skor = is_numeric($row['skor']) ? floatval($row['skor']) : (($benar * $p_benar) + ($salah * $p_salah) + ($kosong * $p_kosong));
            $terjawab = $total_soal - $kosong;
        } else {
            // Sedang berlangsung: Hitung live dari jawaban_temp vs kunci bank soal
            $q_ans = mysqli_query($koneksi, "SELECT jt.jawaban, s.jawaban as kunci 
                FROM jawaban_temp jt 
                JOIN soal s ON jt.id_soal=s.id_soal 
                WHERE jt.id_siswa='$ids' AND jt.id_ujian='$id_ujian' AND jt.jenis=1");

            $benar = 0;
            $salah = 0;
            $terjawab = 0;
            while ($ra = mysqli_fetch_assoc($q_ans)) {
                if (!empty($ra['jawaban']) && strtoupper($ra['jawaban']) !== 'X') {
                    $terjawab++;
                    if (strtoupper($ra['jawaban']) === strtoupper($ra['kunci'])) {
                        $benar++;
                    } else {
                        $salah++;
                    }
                }
            }

            $kosong = max(0, $total_soal - $terjawab);
            if ($is_olim) {
                $skor = ($benar * $p_benar) + ($salah * $p_salah) + ($kosong * $p_kosong);
            } else {
                $skor = ($total_soal > 0) ? round(($benar / $total_soal) * 100, 2) : 0;
            }
        }

        $leaderboard[] = [
            'id_siswa' => $ids,
            'no_peserta' => $row['no_peserta'],
            'nama' => $row['nama'],
            'kelas' => $row['id_kelas'],
            'sesi' => $row['sesi'],
            'terjawab' => $terjawab,
            'total_soal' => $total_soal,
            'benar' => $benar,
            'salah' => $salah,
            'kosong' => $kosong,
            'skor' => $skor,
            'skor_formatted' => number_format($skor, 2, '.', ''),
            'is_selesai' => $is_selesai,
            'pindah_tab' => intval($row['pindah_tab'] ?? 0)
        ];
    }

    // Sort by skor DESC, then by benar DESC, then by nama ASC
    usort($leaderboard, function ($a, $b) {
        if ($b['skor'] != $a['skor']) {
            return ($b['skor'] < $a['skor']) ? -1 : 1;
        }
        if ($b['benar'] != $a['benar']) {
            return $b['benar'] - $a['benar'];
        }
        return strcmp($a['nama'], $b['nama']);
    });

    echo json_encode([
        'status' => 'ok',
        'ujian' => [
            'id_ujian' => $id_ujian,
            'nama' => $ujian['nama'],
            'kode_ujian' => $ujian['kode_ujian'],
            'mode_ujian' => $ujian['mode_ujian'] ?: ($mapel['mode_ujian'] ?: 'reguler'),
            'poin_benar' => $p_benar,
            'poin_salah' => $p_salah,
            'poin_kosong' => $p_kosong,
            'total_soal' => $total_soal,
            'total_peserta' => count($leaderboard)
        ],
        'data' => $leaderboard
    ]);
    exit;
}

// Ambil daftar ujian yang tersedia untuk filter dropdown
$daftar_ujian = mysqli_query($koneksi, "SELECT u.id_ujian, u.nama, u.kode_ujian, u.mode_ujian, u.tgl_ujian 
    FROM ujian u 
    ORDER BY u.id_ujian DESC LIMIT 15");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Score & Leaderboard Olimpiade | <?= htmlspecialchars($setting['sekolah'] ?? 'CBT') ?></title>
    <link rel="icon" type="image/png" href="favicon.ico" />
    <link rel="stylesheet" href="dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="plugins/animate/animate.min.css">
    <style>
        :root {
            --bg-main: #0b0f19;
            --bg-card: #151c2c;
            --bg-row-alt: #1a2337;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #243049;
            --accent-gold: #f59e0b;
            --accent-silver: #94a3b8;
            --accent-bronze: #d97706;
            --accent-green: #10b981;
            --accent-red: #ef4444;
            --accent-blue: #3b82f6;
        }
        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            padding: 20px;
        }
        .live-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #1e293b 100%);
            border: 1px solid #312e81;
            border-radius: 16px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border: 1px solid #ef4444;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .live-dot {
            width: 10px;
            height: 10px;
            background-color: #ef4444;
            border-radius: 50%;
            display: inline-block;
            animation: pulseDot 1.4s infinite;
        }
        @keyframes pulseDot {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { transform: scale(1.15); box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        .leaderboard-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }
        .leaderboard-table {
            width: 100%;
            margin-bottom: 0;
            color: var(--text-main);
        }
        .leaderboard-table th {
            background-color: #0f172a;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            padding: 16px 14px;
            border-bottom: 2px solid var(--border-color) !important;
            border-top: none !important;
        }
        .leaderboard-table td {
            padding: 14px 14px;
            vertical-align: middle !important;
            border-top: 1px solid var(--border-color) !important;
            font-size: 14px;
        }
        .leaderboard-table tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.08);
        }
        .rank-badge {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 800;
            font-size: 13px;
        }
        .rank-1 { background: linear-gradient(135deg, #fbbf24, #d97706); color: #000; box-shadow: 0 0 12px rgba(245, 158, 11, 0.5); }
        .rank-2 { background: linear-gradient(135deg, #e2e8f0, #94a3b8); color: #0f172a; }
        .rank-3 { background: linear-gradient(135deg, #f97316, #b45309); color: #fff; }
        .rank-other { background: #1e293b; color: #94a3b8; border: 1px solid #334155; }
        
        .score-box {
            font-size: 18px;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-block;
            min-width: 70px;
            text-align: center;
        }
        .score-positive { background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.4); }
        .score-zero { background: rgba(148, 163, 184, 0.2); color: #cbd5e1; border: 1px solid rgba(148, 163, 184, 0.4); }
        .score-negative { background: rgba(239, 68, 68, 0.25); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.5); }
        
        .badge-correct { background: rgba(16, 185, 129, 0.2); color: #34d399; font-weight: 700; padding: 4px 8px; border-radius: 6px; }
        .badge-wrong { background: rgba(239, 68, 68, 0.2); color: #f87171; font-weight: 700; padding: 4px 8px; border-radius: 6px; }
        .badge-empty { background: rgba(148, 163, 184, 0.2); color: #94a3b8; font-weight: 700; padding: 4px 8px; border-radius: 6px; }
        
        .status-badge {
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }
        .status-active { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.4); }
        .status-done { background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.4); }
        
        .controls-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        select.custom-select {
            background-color: #1e293b;
            color: #f8fafc;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 13px;
        }
        .btn-fullscreen {
            background: #334155;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-fullscreen:hover {
            background: #475569;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <!-- Header -->
    <div class="live-header">
        <div>
            <div style="display:flex; align-items:center; gap:12px; margin-bottom:5px;">
                <span class="live-badge"><span class="live-dot"></span> LIVE TIME MONITOR</span>
                <span id="badge-mode" class="badge" style="background:#4f46e5;font-size:12px;padding:5px 10px;">MODE OLIMPIADE</span>
            </div>
            <h2 id="title-ujian" style="margin:0;font-size:24px;font-weight:800;letter-spacing:-0.5px;">Memuat Data Ujian...</h2>
            <div style="color:var(--text-muted);font-size:13px;margin-top:4px;">
                <span id="sub-info">Aturan Poin: Benar <b>+1</b> | Salah <b>-1</b> | Kosong <b>0</b> (Nilai Minus ditampilkan apa adanya)</span>
            </div>
        </div>

        <div class="controls-row">
            <select id="select-ujian" class="custom-select">
                <?php while ($du = mysqli_fetch_assoc($daftar_ujian)) : ?>
                    <option value="<?= $du['id_ujian'] ?>"><?= htmlspecialchars($du['nama']) ?> (<?= $du['kode_ujian'] ?>)</option>
                <?php endwhile; ?>
            </select>
            <button class="btn-fullscreen" onclick="toggleFullScreen()" title="Layar Penuh (Projector Mode)"><i class="fas fa-expand"></i></button>
        </div>
    </div>

    <!-- Leaderboard Table Card -->
    <div class="leaderboard-card">
        <div style="padding:14px 20px;background:#0f172a;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border-color);">
            <div style="font-size:14px;font-weight:700;color:var(--text-main);">
                <i class="fas fa-trophy text-warning"></i> PAPAN PERINGKAT REALTIME (<span id="count-peserta">0</span> PESERTA)
            </div>
            <div style="font-size:12px;color:var(--text-muted);">
                Auto-update tiap <b>2 detik</b> &bull; Terakhir diperbarui: <span id="last-update" style="color:#38bdf8;">--:--:--</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table leaderboard-table text-center">
                <thead>
                    <tr>
                        <th width="60">RANK</th>
                        <th width="120">NO PESERTA</th>
                        <th class="text-left">NAMA SISWA</th>
                        <th width="90">KELAS</th>
                        <th width="110">PROGRESS</th>
                        <th width="80" title="Benar (+1)">BENAR</th>
                        <th width="80" title="Salah (-1)">SALAH</th>
                        <th width="80" title="Kosong (0)">KOSONG</th>
                        <th width="110" title="Skor Akhir / Skor Sementara">LIVE SKOR</th>
                        <th width="130">STATUS</th>
                    </tr>
                </thead>
                <tbody id="leaderboard-body">
                    <tr>
                        <td colspan="10" style="padding:40px;color:var(--text-muted);">
                            <i class="fas fa-circle-notch fa-spin fa-2x"></i><br><br>
                            Sedang memuat data peringkat langsung dari server...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="dist/vendor/jquery/jquery-3.2.1.min.js"></script>
<script>
    var currentUjianId = $('#select-ujian').val() || 0;

    $('#select-ujian').on('change', function() {
        currentUjianId = $(this).val();
        loadLeaderboardData();
    });

    function loadLeaderboardData() {
        $.ajax({
            url: 'live_olimpiade.php?action=data&id_ujian=' + currentUjianId,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                var now = new Date();
                $('#last-update').text(now.toLocaleTimeString());

                if (!res || res.status !== 'ok') {
                    $('#leaderboard-body').html('<tr><td colspan="10" style="padding:40px;color:#f87171;">' + (res.message || 'Tidak ada data peserta.') + '</td></tr>');
                    return;
                }

                // Update Header info
                $('#title-ujian').text(res.ujian.nama + ' (' + res.ujian.kode_ujian + ')');
                $('#count-peserta').text(res.ujian.total_peserta);
                if (res.ujian.mode_ujian === 'olimpiade') {
                    $('#badge-mode').text('MODE OLIMPIADE').css('background', '#7c3aed');
                    var pBenar = (res.ujian.poin_benar >= 0 ? '+' : '') + res.ujian.poin_benar;
                    var pSalah = (res.ujian.poin_salah >= 0 ? '+' : '') + res.ujian.poin_salah;
                    var pKosong = (res.ujian.poin_kosong >= 0 ? '+' : '') + res.ujian.poin_kosong;
                    $('#sub-info').html('Aturan Poin: Benar <b>' + pBenar + '</b> | Salah <b>' + pSalah + '</b> | Kosong <b>' + pKosong + '</b> (Nilai Minus ditampilkan apa adanya)');
                } else {
                    $('#badge-mode').text('MODE REGULER').css('background', '#2563eb');
                    $('#sub-info').html('Mode Reguler (Skor Bobot 0 - 100)');
                }

                var html = '';
                var list = res.data || [];
                if (list.length === 0) {
                    html = '<tr><td colspan="10" style="padding:40px;color:var(--text-muted);">Belum ada peserta yang memulai ujian ini.</td></tr>';
                } else {
                    $.each(list, function(idx, item) {
                        var rank = idx + 1;
                        var rankBadge = '';
                        if (rank === 1) {
                            rankBadge = '<span class="rank-badge rank-1" title="Juara 1">🥇 1</span>';
                        } else if (rank === 2) {
                            rankBadge = '<span class="rank-badge rank-2" title="Juara 2">🥈 2</span>';
                        } else if (rank === 3) {
                            rankBadge = '<span class="rank-badge rank-3" title="Juara 3">🥉 3</span>';
                        } else {
                            rankBadge = '<span class="rank-badge rank-other">' + rank + '</span>';
                        }

                        var scoreCls = 'score-zero';
                        if (item.skor > 0) scoreCls = 'score-positive';
                        else if (item.skor < 0) scoreCls = 'score-negative';

                        var statusBadge = item.is_selesai 
                            ? '<span class="status-badge status-done"><i class="fas fa-check-circle"></i> Selesai</span>'
                            : '<span class="status-badge status-active"><i class="fas fa-spinner fa-spin"></i> Mengerjakan</span>';

                        html += '<tr>' +
                            '<td>' + rankBadge + '</td>' +
                            '<td><code style="background:#1e293b;color:#38bdf8;padding:3px 6px;border-radius:4px;">' + (item.no_peserta || '-') + '</code></td>' +
                            '<td class="text-left" style="font-weight:600;font-size:15px;">' + item.nama + '</td>' +
                            '<td><span class="label label-default" style="background:#1e293b;border:1px solid #334155;color:#e2e8f0;">' + item.kelas + '</span></td>' +
                            '<td><b>' + item.terjawab + '</b> / ' + item.total_soal + '</td>' +
                            '<td><span class="badge-correct">+' + item.benar + '</span></td>' +
                            '<td><span class="badge-wrong">-' + item.salah + '</span></td>' +
                            '<td><span class="badge-empty">' + item.kosong + '</span></td>' +
                            '<td><span class="score-box ' + scoreCls + '">' + item.skor_formatted + '</span></td>' +
                            '<td>' + statusBadge + '</td>' +
                        '</tr>';
                    });
                }
                $('#leaderboard-body').html(html);
            },
            error: function() {
                $('#last-update').text('Gagal Terhubung');
            }
        });
    }

    // Auto-update every 2.5 seconds in real time
    setInterval(loadLeaderboardData, 2500);
    loadLeaderboardData();

    function toggleFullScreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    }
</script>
</body>
</html>
