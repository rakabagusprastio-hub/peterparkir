<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

if (!isset($_SESSION['csrf_token']) || !isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    die('Permintaan tidak valid. Muat ulang halaman dan coba lagi.');
}

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../includes/book_cover.php';

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    die('ID buku tidak valid.');
}

$select = mysqli_prepare($koneksi, 'SELECT coverbuku FROM buku WHERE id = ?');
if (!$select) {
    die('Gagal menyiapkan pembacaan cover buku: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($select, 'i', $id);
if (!mysqli_stmt_execute($select)) {
    die('Gagal membaca cover buku: ' . mysqli_stmt_error($select));
}
$result = mysqli_stmt_get_result($select);
$book = mysqli_fetch_assoc($result);
mysqli_stmt_close($select);
if (!$book) {
    http_response_code(404);
    die('Buku tidak ditemukan.');
}

$delete = mysqli_prepare($koneksi, 'DELETE FROM buku WHERE id = ?');
if (!$delete) {
    die('Gagal menyiapkan penghapusan buku: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($delete, 'i', $id);
if (!mysqli_stmt_execute($delete)) {
    if (mysqli_stmt_errno($delete) === 1451) {
        header('Location: buku.php?status=loaned');
        exit;
    }
    die('Gagal menghapus buku: ' . mysqli_stmt_error($delete));
}

mysqli_stmt_close($delete);
if (!delete_book_cover($book['coverbuku'])) {
    die('Data buku berhasil dihapus, tetapi file cover gagal dihapus.');
}
mysqli_close($koneksi);
header('Location: buku.php?status=deleted');
exit;
