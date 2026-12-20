<?php
require("../../config/config.default.php");
require("../../config/config.function.php");
cek_session_guru();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan']);
    exit;
}

$message = trim($_POST['message'] ?? '');
$id_ujian = (int)($_POST['id_ujian'] ?? 0);
$id_pengawas = (int)($_SESSION['id_pengawas'] ?? 0);
$level = $_SESSION['level'] ?? '';

if ($message === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Pesan wajib diisi']);
    exit;
}
if (strlen($message) > 1000) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Pesan maksimal 1000 karakter']);
    exit;
}

if ($id_ujian === 0 && $level !== 'admin') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Pilih jadwal ujian tertentu untuk mengirim pesan']);
    exit;
}

// Pesan untuk ujian tertentu harus berasal dari admin atau guru pemilik jadwal.
if ($id_ujian > 0 && $level !== 'admin') {
    $stmt_access = mysqli_prepare($koneksi, "SELECT id_ujian FROM ujian WHERE id_ujian=? AND id_guru=? LIMIT 1");
    mysqli_stmt_bind_param($stmt_access, 'ii', $id_ujian, $id_pengawas);
    mysqli_stmt_execute($stmt_access);
    mysqli_stmt_store_result($stmt_access);
    $allowed = mysqli_stmt_num_rows($stmt_access) > 0;
    mysqli_stmt_close($stmt_access);
    if (!$allowed) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak memiliki akses ke jadwal ujian ini']);
        exit;
    }
}

$stmt = mysqli_prepare($koneksi, "INSERT INTO exam_messages (id_ujian, message, created_by, created_at, is_active) VALUES (?, ?, ?, NOW(), 1)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Tabel pesan belum tersedia. Jalankan pembaruan sistem terlebih dahulu.']);
    exit;
}
mysqli_stmt_bind_param($stmt, 'isi', $id_ujian, $message, $id_pengawas);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if (!$ok) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Pesan gagal disimpan']);
    exit;
}
echo json_encode(['status' => 'success', 'message' => 'Pesan berhasil dikirim']);
