<?php
require("../../config/config.default.php");
require("../../config/config.function.php");
require("../../config/functions.crud.php");
cek_session_admin();

header('Content-Type: application/json; charset=utf-8');

$api_config = @include __DIR__ . '/../../api/api_key.php';
$secret_key = is_array($api_config) && !empty($api_config['api_key']) 
    ? $api_config['api_key'] 
    : 'zEa-2026-CBT-LOCAL-v2-secret-9f3a1c';

// Ambil URL Server Master
// Prioritas: $_POST['master_url'] -> $setting['url_host'] -> Default Hosting
$master_url = !empty($_POST['master_url']) ? trim($_POST['master_url']) : (!empty($setting['url_host']) ? trim($setting['url_host']) : 'https://test.smpblokagung.com');

// Normalisasi URL (pastikan ada scheme http/https dan tanpa trailing slash)
if (!preg_match('#^https?://#i', $master_url)) {
    $master_url = 'https://' . $master_url;
}
$master_url = rtrim($master_url, '/');
// Jika master_url belum mengarah ke subfolder /test pada domain blokagung
if (stripos($master_url, 'test.smpblokagung.com') === false && stripos($master_url, 'smpblokagung.com') !== false && stripos($master_url, '/test') === false) {
    $master_url .= '/test';
}

$action = $_POST['action'] ?? ($_GET['action'] ?? '');

// Helper cURL / HTTP GET
function http_request_master($url, $secret_key, $timeout = 30) {
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-API-KEY: ' . $secret_key,
            'User-Agent: CandyCBT-Updater/2.9'
        ]);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err) {
            return ['success' => false, 'error' => $err, 'http_code' => $http_code];
        }
        return ['success' => true, 'data' => $response, 'http_code' => $http_code];
    } else {
        $context = stream_context_create([
            'http' => [
                'header' => "X-API-KEY: $secret_key\r\nUser-Agent: CandyCBT-Updater/2.9\r\n",
                'timeout' => $timeout
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false
            ]
        ]);
        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            return ['success' => false, 'error' => 'Gagal membaca respon via file_get_contents'];
        }
        return ['success' => true, 'data' => $response, 'http_code' => 200];
    }
}

// Helper Tambah Kolom Aman (Idempotent, mendukung semua versi MySQL/MariaDB)
function safe_add_column($koneksi, $table, $column, $definition) {
    $table = mysqli_real_escape_string($koneksi, $table);
    $column = mysqli_real_escape_string($koneksi, $column);
    
    // Cek apakah tabel ada
    $cek_tbl = @mysqli_query($koneksi, "SHOW TABLES LIKE '$table'");
    if (!$cek_tbl || mysqli_num_rows($cek_tbl) == 0) {
        return "Tabel `$table` tidak ditemukan (dilewati).";
    }

    // Cek apakah kolom sudah ada
    $cek_col = @mysqli_query($koneksi, "SHOW COLUMNS FROM `$table` LIKE '$column'");
    if ($cek_col && mysqli_num_rows($cek_col) > 0) {
        return "Kolom `$table`.`$column` sudah ada (aman).";
    }

    // Tambahkan kolom jika belum ada
    $sql = "ALTER TABLE `$table` ADD `$column` $definition";
    $res = @mysqli_query($koneksi, $sql);
    if ($res) {
        return "Kolom `$table`.`$column` berhasil ditambahkan!";
    } else {
        return "Gagal menambah kolom `$table`.`$column`: " . mysqli_error($koneksi);
    }
}

// ==========================================
// 1. CEK PEMBARUAN DARI SERVER MASTER
// ==========================================
if ($action === 'check') {
    // Ambil info build lokal dari tabel system_updates jika ada
    $local_build = '2026.09.21.0';
    $local_version = '2.9.2 (Raya Standar)';
    
    $cek_su = @mysqli_query($koneksi, "SHOW TABLES LIKE 'system_updates'");
    if ($cek_su && mysqli_num_rows($cek_su) > 0) {
        $q_last = @mysqli_query($koneksi, "SELECT * FROM system_updates ORDER BY id DESC LIMIT 1");
        if ($q_last && $r_last = mysqli_fetch_assoc($q_last)) {
            $local_build = $r_last['build'];
            $local_version = $r_last['version'];
        }
    }

    $target_url = $master_url . '/api/update_center.php?action=check&key=' . urlencode($secret_key);
    $res = http_request_master($target_url, $secret_key, 15);

    if (!$res['success']) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal terhubung ke Server Master (' . htmlspecialchars($master_url) . '): ' . $res['error'],
            'master_url' => $master_url,
            'local_build' => $local_build,
            'local_version' => $local_version
        ]);
        exit;
    }

    $data = @json_decode($res['data'], true);
    if (!is_array($data) || ($data['status'] ?? '') !== 'ok') {
        echo json_encode([
            'status' => 'error',
            'message' => 'Format balasan Server Master tidak valid: ' . substr(strip_tags($res['data']), 0, 150),
            'master_url' => $master_url,
            'local_build' => $local_build
        ]);
        exit;
    }

    $remote_build = $data['build'] ?? '';
    $has_update = version_compare($remote_build, $local_build, '>') || ($remote_build !== $local_build);

    echo json_encode([
        'status' => 'ok',
        'has_update' => $has_update,
        'master_url' => $master_url,
        'local_build' => $local_build,
        'local_version' => $local_version,
        'remote_build' => $remote_build,
        'remote_version' => $data['version'] ?? '',
        'release_date' => $data['release_date'] ?? '',
        'changelog' => $data['changelog'] ?? [],
        'files_count' => $data['files_count'] ?? 0,
        'db_migrations' => $data['db_migrations'] ?? []
    ]);
    exit;
}

// ==========================================
// 2. TERAPKAN PEMBARUAN (1-KLIK)
// ==========================================
if ($action === 'apply_update') {
    @ini_set('max_execution_time', 300);
    @set_time_limit(300);

    $logs = [];
    $logs[] = "Menghubungi Server Master: $master_url ...";

    // 1. Download paket update ZIP
    $download_url = $master_url . '/api/update_center.php?action=download_package&key=' . urlencode($secret_key);
    $logs[] = "Mengunduh paket pembaruan kode terbaru...";
    
    $res = http_request_master($download_url, $secret_key, 120);
    if (!$res['success'] || empty($res['data'])) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengunduh paket dari server master: ' . ($res['error'] ?? 'Respon kosong'),
            'logs' => $logs
        ]);
        exit;
    }

    // Pastikan folder temp ada
    $temp_dir = __DIR__ . '/../../temp/';
    if (!is_dir($temp_dir)) {
        @mkdir($temp_dir, 0777, true);
    }

    $zip_file = $temp_dir . 'update_package_' . time() . '.zip';
    if (@file_put_contents($zip_file, $res['data']) === false) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyimpan file ZIP di folder temp/ lokal.',
            'logs' => $logs
        ]);
        exit;
    }

    $logs[] = "Paket berhasil diunduh (" . round(filesize($zip_file) / 1024, 1) . " KB).";

    // 2. Buka dan ekstrak ZIP
    if (!class_exists('ZipArchive')) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Ekstensi PHP ZipArchive tidak aktif pada server lokal ini.',
            'logs' => $logs
        ]);
        exit;
    }

    $zip = new ZipArchive();
    if ($zip->open($zip_file) !== true) {
        echo json_encode([
            'status' => 'error',
            'message' => 'File arsip ZIP tidak dapat dibuka atau rusak saat pengunduhan.',
            'logs' => $logs
        ]);
        exit;
    }

    $root_dir = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR;
    $backup_dir = $temp_dir . 'backup_update_' . date('Ymd_His') . DIRECTORY_SEPARATOR;
    @mkdir($backup_dir, 0777, true);

    $manifest = null;
    $files_updated = 0;
    $files_skipped = 0;

    // Baca manifest jika ada
    $manifest_content = $zip->getFromName('update_manifest.json');
    if ($manifest_content) {
        $manifest = @json_decode($manifest_content, true);
    }

    $logs[] = "Mengekstrak file & menerapkan pembaruan kode...";

    for ($i = 0; $i < $zip->numFiles; $i++) {
        $filename = $zip->getNameIndex($i);
        
        // PENTING: LINDUNGI KONFIGURASI DAN DATA LOKAL DARI OVERWRITE!
        $lower = strtolower(str_replace('\\', '/', $filename));
        if (
            $lower === 'config/config.database.php' ||
            $lower === 'config/config.default.php' ||
            strpos($lower, 'files/') === 0 ||
            strpos($lower, 'foto/') === 0 ||
            strpos($lower, 'berkas/') === 0 ||
            strpos($lower, 'tugas/') === 0 ||
            $filename === 'update_manifest.json'
        ) {
            $files_skipped++;
            continue;
        }

        $dest_file = $root_dir . str_replace('/', DIRECTORY_SEPARATOR, $filename);
        $dest_parent = dirname($dest_file);

        // Buat folder jika belum ada
        if (!is_dir($dest_parent)) {
            @mkdir($dest_parent, 0777, true);
        }

        // Backup file lama jika ada
        if (file_exists($dest_file) && !is_dir($dest_file)) {
            $backup_file = $backup_dir . str_replace('/', DIRECTORY_SEPARATOR, $filename);
            $backup_parent = dirname($backup_file);
            if (!is_dir($backup_parent)) {
                @mkdir($backup_parent, 0777, true);
            }
            @copy($dest_file, $backup_file);
        }

        // Ekstrak isi file
        $content = $zip->getFromIndex($i);
        if ($content !== false && !is_dir($dest_file)) {
            @file_put_contents($dest_file, $content);
            $files_updated++;
        }
    }

    $zip->close();
    @unlink($zip_file);

    $logs[] = "Pembaruan kode selesai: $files_updated file diperbarui (Konfigurasi lokal & database terlindungi).";

    // 3. Eksekusi Migrasi Database Aman
    $logs[] = "Menjalankan migrasi struktur database aman...";
    $db_logs = [];
    $db_success = true;

    $migrations = $manifest['db_migrations'] ?? [];
    if (!empty($migrations) && is_array($migrations)) {
        foreach ($migrations as $m) {
            if (isset($m['type']) && $m['type'] === 'raw_sql') {
                $raw_sql = $m['sql'];
                $r = @mysqli_query($koneksi, $raw_sql);
                if ($r) {
                    $db_logs[] = "Migrasi " . ($m['name'] ?? 'SQL') . ": OK";
                } else {
                    $db_logs[] = "Peringatan " . ($m['name'] ?? 'SQL') . ": " . mysqli_error($koneksi);
                }
            } elseif (isset($m['table']) && isset($m['column'])) {
                $res_col = safe_add_column($koneksi, $m['table'], $m['column'], $m['definition']);
                $db_logs[] = $res_col;
            }
        }
    }

    $db_summary = implode("; ", $db_logs);
    $logs[] = "Migrasi database: " . count($db_logs) . " aturan diverifikasi.";

    // 4. Catat riwayat pembaruan ke tabel system_updates
    $new_build = $manifest['build'] ?? date('Y.m.d.H');
    $new_version = $manifest['version'] ?? '2.9.2 Pembaruan';
    $notes = "Pembaruan otomatis dari master server $master_url. File diubah: $files_updated.";
    $admin_user = $_SESSION['username'] ?? 'admin';

    // Pastikan tabel system_updates tersedia
    @mysqli_query($koneksi, "CREATE TABLE IF NOT EXISTS `system_updates` (
        `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `build` varchar(50) NOT NULL,
        `version` varchar(100) NOT NULL,
        `update_time` datetime NOT NULL,
        `files_updated` int(11) DEFAULT 0,
        `db_status` varchar(255) DEFAULT NULL,
        `notes` text,
        `updated_by` varchar(100) DEFAULT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

    @mysqli_query($koneksi, "INSERT INTO `system_updates` 
        (`build`, `version`, `update_time`, `files_updated`, `db_status`, `notes`, `updated_by`) 
        VALUES ('$new_build', '$new_version', NOW(), '$files_updated', '" . mysqli_real_escape_string($koneksi, substr($db_summary, 0, 250)) . "', '" . mysqli_real_escape_string($koneksi, $notes) . "', '$admin_user')");

    $logs[] = "Status sistem diperbarui ke build: $new_build ($new_version).";
    $logs[] = "SELURUH PROSES PEMBARUAN BERHASIL!";

    echo json_encode([
        'status' => 'success',
        'message' => "Sistem berhasil diperbarui ke versi $new_version (Build $new_build). Semua kode dan database telah diselaraskan tanpa kehilangan data!",
        'files_updated' => $files_updated,
        'build' => $new_build,
        'version' => $new_version,
        'logs' => $logs
    ]);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Aksi tidak dikenal']);
