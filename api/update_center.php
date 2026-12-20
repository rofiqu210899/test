<?php
/**
 * Master Update Center API - Candy CBT
 * Digunakan oleh Server Klien (Komputer Lab 1 & 2) untuk memeriksa dan mengunduh
 * pembaruan kode dan database secara otomatis tanpa kehilangan data.
 */

error_reporting(0);
header('Content-Type: application/json; charset=utf-8');

$api_config = @include __DIR__ . '/api_key.php';
$secret_key = is_array($api_config) && !empty($api_config['api_key']) 
    ? $api_config['api_key'] 
    : 'zEa-2026-CBT-LOCAL-v2-secret-9f3a1c';

// Verifikasi Autentikasi
$header_key = $_SERVER['HTTP_X_API_KEY'] ?? '';
$get_key = $_GET['key'] ?? '';
$post_key = $_POST['key'] ?? '';
$client_key = $header_key ?: ($get_key ?: $post_key);

if ($client_key !== $secret_key) {
    http_response_code(403);
    echo json_encode([
        'status' => 'error',
        'message' => 'Akses ditolak: API Key tidak valid atau tidak disertakan.'
    ]);
    exit;
}

$action = $_GET['action'] ?? ($_POST['action'] ?? 'check');

// Definisi Versi Rilis & Daftar Migrasi Database Aman
$LATEST_BUILD = '2026.12.20.7';
$LATEST_VERSION = '2.9.2 r2.21 (60+ Model Custom AI Router)';
$RELEASE_DATE = '2026-12-20';

// Daftar Migrasi Database Aman (Hanya ADD COLUMN / CREATE TABLE IF NOT EXISTS - TIDAK PERNAH DROP / TRUNCATE)
$DB_MIGRATIONS = [
    [
        'type' => 'raw_sql',
        'name' => 'table_exam_messages',
        'sql' => "CREATE TABLE IF NOT EXISTS `exam_messages` (
            `id_message` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `id_ujian` int(11) NOT NULL DEFAULT 0,
            `id_siswa` int(11) NOT NULL DEFAULT 0,
            `message` text NOT NULL,
            `created_by` int(11) NOT NULL DEFAULT 0,
            `created_at` datetime NOT NULL,
            `is_active` tinyint(1) NOT NULL DEFAULT 1,
            KEY `idx_exam_message_active` (`id_ujian`, `id_siswa`, `is_active`, `id_message`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    ],
    [
        'table' => 'exam_messages',
        'column' => 'id_siswa',
        'definition' => 'int(11) NOT NULL DEFAULT 0'
    ],
    [
        'table' => 'jawaban',
        'column' => 'ragu',
        'definition' => 'int(1) DEFAULT 0'
    ],
    [
        'table' => 'jawaban_temp',
        'column' => 'ragu',
        'definition' => 'int(1) DEFAULT 0'
    ],
    [
        'table' => 'nilai',
        'column' => 'is_pause',
        'definition' => 'int(1) DEFAULT 0'
    ],
    [
        'table' => 'nilai',
        'column' => 'time_pause',
        'definition' => 'int(11) DEFAULT 0'
    ],
    [
        'table' => 'nilai',
        'column' => 'pindah_tab',
        'definition' => 'int(11) DEFAULT 0'
    ],
    [
        'table' => 'nilai',
        'column' => 'log_pelanggaran',
        'definition' => 'text DEFAULT NULL'
    ],
    [
        'table' => 'nilai',
        'column' => 'status_kamera',
        'definition' => 'varchar(30) DEFAULT "idle"'
    ],
    [
        'table' => 'nilai',
        'column' => 'dispensasi_kamera',
        'definition' => 'tinyint(1) DEFAULT 0'
    ],
    [
        'table' => 'setting',
        'column' => 'notif_pindah_tab',
        'definition' => 'int(1) DEFAULT 1'
    ],
    [
        'table' => 'setting',
        'column' => 'stream_signal',
        'definition' => 'int(1) DEFAULT 0'
    ],
    [
        'table' => 'setting',
        'column' => 'poin_benar',
        'definition' => 'FLOAT NOT NULL DEFAULT 4.0'
    ],
    [
        'table' => 'setting',
        'column' => 'poin_salah',
        'definition' => 'FLOAT NOT NULL DEFAULT -1.0'
    ],
    [
        'table' => 'setting',
        'column' => 'poin_kosong',
        'definition' => 'FLOAT NOT NULL DEFAULT 0.0'
    ],
    [
        'table' => 'ujian',
        'column' => 'mode_ujian',
        'definition' => 'varchar(20) NOT NULL DEFAULT "reguler"'
    ],
    [
        'table' => 'ujian',
        'column' => 'poin_benar',
        'definition' => 'FLOAT NULL DEFAULT NULL'
    ],
    [
        'table' => 'ujian',
        'column' => 'poin_salah',
        'definition' => 'FLOAT NULL DEFAULT NULL'
    ],
    [
        'table' => 'ujian',
        'column' => 'poin_kosong',
        'definition' => 'FLOAT NULL DEFAULT NULL'
    ],
    [
        'table' => 'mapel',
        'column' => 'mode_ujian',
        'definition' => 'varchar(20) NOT NULL DEFAULT "reguler"'
    ],
    [
        'table' => 'mapel',
        'column' => 'poin_benar',
        'definition' => 'FLOAT NULL DEFAULT NULL'
    ],
    [
        'table' => 'mapel',
        'column' => 'poin_salah',
        'definition' => 'FLOAT NULL DEFAULT NULL'
    ],
    [
        'table' => 'mapel',
        'column' => 'poin_kosong',
        'definition' => 'FLOAT NULL DEFAULT NULL'
    ],
    [
        'table' => 'nilai',
        'column' => 'jml_kosong',
        'definition' => 'int(11) NOT NULL DEFAULT 0'
    ],
    [
        'type' => 'raw_sql',
        'name' => 'table_system_updates',
        'sql' => "CREATE TABLE IF NOT EXISTS `system_updates` (
            `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            `build` varchar(50) NOT NULL,
            `version` varchar(100) NOT NULL,
            `update_time` datetime NOT NULL,
            `files_updated` int(11) DEFAULT 0,
            `db_status` varchar(255) DEFAULT NULL,
            `notes` text,
            `updated_by` varchar(100) DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;"
    ]
];

// Daftar file yang dipaketkan dalam pembaruan sistem (Hanya core engine & modules)
// PENTING: config/config.database.php dan config/config.default.php TIDAK BOLEH DIMASUKKAN
$FILES_TO_PACK = [
    'config/config.function.php',
    'config/functions.crud.php',
    'panel/content.php',
    'panel/index.php',
    'panel/home.php',
    'panel/css/dashboard.modern.css',
    'panel/css/menubar.hallmark.css',
    'panel/css/banksoal.hallmark.css',
    'panel/mod_banksoal/banksoal.php',
    'panel/mod_banksoal/crud_banksoal.php',
    'panel/mod_banksoal/cetaksoal.php',
    'panel/mod_banksoal/input_soal.php',
    'panel/mod_banksoal/ajax_analisis_ai.php',
    'panel/mod_jadwal/jadwal.php',
    'panel/mod_jadwal/crud_jadwal.php',
    'panel/mod_master/import.php',
    'panel/mod_master/import_master.php',
    'panel/mod_nilai/nilaiujian2.php',
    'panel/mod_nilai/fix_nilai.php',
    'panel/mod_nilai/ulangujian.php',
    'panel/mod_nilai/report_excel.php',
    'panel/mod_nilai/report_excel_all.php',
    'panel/mod_nilai/report_excel_semua.php',
    'panel/mod_nilai/printjawab.php',
    'panel/mod_pembaruan/pembaruan.php',
    'panel/mod_pembaruan/crud_pembaruan.php',
    'panel/mod_setting/crud_setting.php',
    'panel/mod_setting/setting.php',
    'panel/mod_siswa/siswa.php',
    'panel/mod_siswa/crud_siswa.php',
    'panel/mod_status/ajax_status.php',
    'panel/mod_status/status_peserta.php',
    'panel/mod_status/statussiswa.php',
    'panel/mod_status/kirim_pesan.php',
    'panel/mod_status/statusall.php',
    'panel/mod_status/statusall_ujian.php',
    'panel/mod_sinkron/sinkron.php',
    'panel/mod_sinkron/sinkronreset.php',
    'panel/mod_sinkron/sinkronsetting.php',
    'dist/img/avatar-6.png',
    'dist/img/avatar5.png',
    'dist/fonts/NotoSansJavanese-Regular.ttf',
    'api/endpoint.php',
    'api/update_center.php',
    'api_stream.php',
    'catat_pindah_tab.php',
    'cek_pause.php',
    'cekselesai.php',
    'pulihkan_nilai.php',
    'selesai.php',
    'soal.php',
    'syncsoal.php',
    'live_olimpiade.php',
    'index.php'
];

$CHANGELOG = [
    "Konfigurasi AI Multi-Provider: tambah 60+ preset model (WeizeRouter Premium/Reguler, Uncensored, Bansos, Ollama lokal). Klik badge model otomatis mengisi Model, Base URL, dan API Key; badge warna menandai status ketersediaan (hijau=siap, kuning=dijeda, oranye=error sementara, merah=tidak tersedia).",
    "Pertahankan dua opsi pesan: kirim individual ke satu peserta atau kirim massal ke semua peserta dalam satu jadwal ujian.",
    "Perbarui label Set Secara Massal: Waktu Mulai Ujian, Waktu Ujian Ditutup, Lama Ujian, Sesi, Selesai, dan Pelanggaran.",
    "Perjelas Durasi Pengerjaan Siswa pada Set Secara Massal: durasi dihitung sejak siswa mulai mengerjakan, terpisah dari waktu penutupan jadwal.",
    "Ubah Kirim Pesan menjadi per peserta: pengawas memilih peserta langsung dari baris Status Peserta.",
    "Tambah Kirim Pesan: pengawas dapat mengirim pesan dari Status Peserta dan peserta melihatnya di layar ujian.",
    "Tambah Download Semua Nilai: export Excel rekap nilai seluruh siswa dari semua tingkatan dan kelas.",
    "Security: menambahkan guard autentikasi pada endpoint reset, export, print, import, status siswa, dan sinkron reset.",
    "UI Admin Panel Light & Navy: Dashboard eksekutif 3-zona dengan grafik distribusi data, menubar Light & Navy, dan tampilan Card Grid pada Bank Soal.",
    "Fix Sinkronisasi Gambar Soal: Gambar yang diunggah di soal (kolom file/file1/fileA-E & tag img) kini otomatis terunduh ke folder files/ lokal.",
    "Fix Menu Sidebar & Tambah/Import Siswa: Menu sidebar kiri kini terbuka dalam 1 klik, serta perbaikan form Tambah Siswa & Import Data Master.",
    "Pengaturan Dinamis Penilaian Olimpiade: Pengaturan poin Benar (+4), Salah (-1), dan Kosong (0) kini dapat diubah sewaktu-waktu melalui menu Pengaturan tanpa membongkar source code.",
    "Fitur Hitung Ulang Nilai: Tombol 'Hitung Ulang Semua Nilai Olimpiade' untuk memperbarui skor seluruh peserta sesuai bobot poin terbaru secara otomatis.",
    "Override Poin Per-Jadwal: Fleksibilitas menentukan poin khusus pada masing-masing jadwal ujian atau mengikuti standar baku sistem.",
    "Mode Ujian Olimpiade: Sistem penilaian khusus Benar +4, Salah -1, dan Kosong 0 dengan skor minus murni apa adanya.",
    "Fitur Kosongkan Jawaban: Tombol Kosongkan pada lembar soal olimpiade untuk membatalkan pilihan jawaban jika peserta ragu.",
    "Papan Peringkat Live (/live_olimpiade.php): Klasemen nilai real-time otomatis setiap 2.5 detik dengan dukungan proyektor fullscreen.",
    "Validasi Fleksibel: Mode Olimpiade mengizinkan peserta mengumpulkan ujian meskipun ada soal yang belum terjawab/dikosongkan.",
    "Fix Sinkronisasi Soal ('Error establishing a database connection'): Mengarahkan pengunduhan berkas media soal ke host CBT dan mengunduh berkas secara bertahap (batch) agar tidak melebihi batas koneksi database hosting pusat.",
    "Lockout Layar Kamera: Kunci otomatis layar ujian jika siswa menolak/memblokir izin kamera browser.",
    "Fitur Dispensasi Kamera: Pengawas dapat memberikan dispensasi ujian tanpa kamera langsung dari monitor status peserta (misal jika PC tidak ada webcam).",
    "Sinkronisasi Jadwal Cerdas (UPSERT): Memperbarui jadwal tanpa mereset data siswa atau memutus ujian yang sedang berjalan.",
    "Tombol 'Perbaiki Nilai Kosong/0' di menu Hasil Ujian untuk memulihkan nilai siswa yang serba 'X' atau 0.",
    "Fitur Pembaruan 1-Klik untuk menyinkronkan kode dan database ke Server Lab 1 & 2 tanpa mereset data lokal."
];

// ACTION 1: Cek Status Pembaruan
if ($action === 'check') {
    echo json_encode([
        'status' => 'ok',
        'build' => $LATEST_BUILD,
        'version' => $LATEST_VERSION,
        'release_date' => $RELEASE_DATE,
        'changelog' => $CHANGELOG,
        'db_migrations' => $DB_MIGRATIONS,
        'files_count' => count($FILES_TO_PACK),
        'files_list' => $FILES_TO_PACK
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

// ACTION 2: Unduh Paket Pembaruan (ZIP)
if ($action === 'download_package') {
    if (!class_exists('ZipArchive')) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'PHP ZipArchive extension tidak tersedia di server master.']);
        exit;
    }

    $base_dir = dirname(__DIR__) . '/';
    $temp_zip = sys_get_temp_dir() . '/candy_update_' . $LATEST_BUILD . '.zip';

    $zip = new ZipArchive();
    if ($zip->open($temp_zip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Gagal membuat file arsip ZIP di server.']);
        exit;
    }

    $added_count = 0;
    foreach ($FILES_TO_PACK as $rel_file) {
        $abs_file = $base_dir . $rel_file;
        if (file_exists($abs_file)) {
            $zip->addFile($abs_file, $rel_file);
            $added_count++;
        }
    }

    // Tambahkan manifest file ke dalam ZIP
    $manifest = [
        'build' => $LATEST_BUILD,
        'version' => $LATEST_VERSION,
        'release_date' => $RELEASE_DATE,
        'files_count' => $added_count,
        'db_migrations' => $DB_MIGRATIONS
    ];
    $zip->addFromString('update_manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    $zip->close();

    if (!file_exists($temp_zip)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'File paket ZIP tidak ditemukan setelah proses pembuatan.']);
        exit;
    }

    // Kirim file ZIP ke klien
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="candy_cbt_update_' . $LATEST_BUILD . '.zip"');
    header('Content-Length: ' . filesize($temp_zip));
    header('Pragma: no-cache');
    header('Expires: 0');
    readfile($temp_zip);
    @unlink($temp_zip);
    exit;
}

// Default error
echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid']);
