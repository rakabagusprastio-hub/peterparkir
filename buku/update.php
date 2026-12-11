<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

if (!isset($_SESSION['csrf_token']) || !isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    http_response_code(403);
    die('Permintaan tidak valid. Kembali ke halaman edit dan coba lagi.');
}

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../includes/book_cover.php';

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$kodeBuku = trim($_POST['kode_buku'] ?? '');
$jenis = trim($_POST['jenis'] ?? '');
$penerbit = trim($_POST['penerbit'] ?? '');

if (
    !$id ||
    $id < 1 ||
    $title === '' ||
    strlen($title) > 100 ||
    $author === '' ||
    strlen($author) > 100 ||
    strlen($kodeBuku) > 50 ||
    $jenis === '' ||
    strlen($jenis) > 50 ||
    $penerbit === '' ||
    strlen($penerbit) > 100
) {
    http_response_code(400);
    die('Data buku tidak valid. Periksa judul, penulis, kode, jenis, dan penerbit.');
}

$current = mysqli_prepare($koneksi, 'SELECT coverbuku FROM buku WHERE id = ?');
if (!$current) {
    die('Gagal menyiapkan pembacaan cover buku: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($current, 'i', $id);
if (!mysqli_stmt_execute($current)) {
    die('Gagal membaca cover buku: ' . mysqli_stmt_error($current));
}
$currentResult = mysqli_stmt_get_result($current);
$currentBook = mysqli_fetch_assoc($currentResult);
mysqli_stmt_close($current);
if (!$currentBook) {
    http_response_code(404);
    die('Buku tidak ditemukan.');
}

$coverError = '';
$newCoverPath = store_book_cover($_FILES['coverbuku'] ?? null, $coverError);
if ($coverError !== '') {
    http_response_code(400);
    die(htmlspecialchars($coverError, ENT_QUOTES, 'UTF-8'));
}
$coverPath = $newCoverPath ?? $currentBook['coverbuku'];

$update = mysqli_prepare(
    $koneksi,
    'UPDATE buku SET title = ?, author = ?, kode_buku = ?, jenis = ?, penerbit = ?, coverbuku = ? WHERE id = ?'
);
if (!$update) {
    if ($newCoverPath !== null && !delete_book_cover($newCoverPath)) {
        die('Gagal menyiapkan perubahan dan cover baru gagal dibersihkan: ' . mysqli_error($koneksi));
    }
    die('Gagal menyiapkan perubahan buku: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($update, 'ssssssi', $title, $author, $kodeBuku, $jenis, $penerbit, $coverPath, $id);
if (!mysqli_stmt_execute($update)) {
    $dbError = mysqli_stmt_error($update);
    mysqli_stmt_close($update);
    if ($newCoverPath !== null && !delete_book_cover($newCoverPath)) {
        die('Gagal memperbarui buku dan cover baru gagal dibersihkan: ' . $dbError);
    }
    die('Gagal memperbarui buku: ' . $dbError);
}

mysqli_stmt_close($update);
if ($newCoverPath !== null && !delete_book_cover($currentBook['coverbuku'])) {
    die('Data buku berhasil diperbarui, tetapi cover lama gagal dihapus.');
}
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Buku Diperbarui</title>
</head>
<body class="grid min-h-screen place-items-center bg-slate-100 p-6 text-slate-900">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-xl">
        <h1 class="text-xl font-bold">Data buku berhasil diperbarui</h1>
        <p class="mt-2 text-sm text-slate-500">Daftar koleksi sedang diperbarui.</p>
        <a href="buku.php?status=updated" class="mt-6 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Kembali ke daftar buku</a>
    </div>
    <script>
        if (window.opener && !window.opener.closed) {
            window.opener.location.reload();
            window.close();
        } else {
            window.location.href = 'buku.php?status=updated';
        }
    </script>
</body>
</html>
