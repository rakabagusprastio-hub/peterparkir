<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../includes/book_cover.php';

$title = '';
$author = '';
$kodeBuku = '';
$jenis = '';
$penerbit = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        http_response_code(403);
        die('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $kodeBuku = trim($_POST['kode_buku'] ?? '');
    $jenis = trim($_POST['jenis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');

    if (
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
        $error = 'Judul, penulis, jenis, dan penerbit wajib diisi. Periksa panjang tiap isian.';
    } else {
        $coverError = '';
        $coverPath = store_book_cover($_FILES['coverbuku'] ?? null, $coverError);
        if ($coverError !== '') {
            $error = $coverError;
        } else {
            $insert = mysqli_prepare(
                $koneksi,
                'INSERT INTO buku (title, author, kode_buku, jenis, penerbit, coverbuku) VALUES (?, ?, ?, ?, ?, ?)'
            );
            if (!$insert) {
                if ($coverPath !== null && !delete_book_cover($coverPath)) {
                    die('Gagal menyiapkan penyimpanan buku dan cover sementara gagal dibersihkan: ' . mysqli_error($koneksi));
                }
                die('Gagal menyiapkan penyimpanan buku: ' . mysqli_error($koneksi));
            }

            mysqli_stmt_bind_param($insert, 'ssssss', $title, $author, $kodeBuku, $jenis, $penerbit, $coverPath);
            if (!mysqli_stmt_execute($insert)) {
                $dbError = mysqli_stmt_error($insert);
                mysqli_stmt_close($insert);
                if ($coverPath !== null && !delete_book_cover($coverPath)) {
                    die('Gagal menyimpan buku dan cover sementara gagal dibersihkan: ' . $dbError);
                }
                die('Gagal menyimpan buku: ' . $dbError);
            }
            mysqli_stmt_close($insert);
            mysqli_close($koneksi);
            ?>
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <script src="https://cdn.tailwindcss.com"></script>
                <title>Buku Disimpan</title>
            </head>
            <body class="grid min-h-screen place-items-center bg-slate-100 p-6 text-slate-900">
                <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-xl">
                    <h1 class="text-xl font-bold">Buku berhasil ditambahkan</h1>
                    <p class="mt-2 text-sm text-slate-500">Daftar koleksi sedang diperbarui.</p>
                    <a href="buku.php" class="mt-6 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Kembali ke daftar buku</a>
                </div>
                <script>
                    if (window.opener && !window.opener.closed) {
                        window.opener.location.reload();
                        window.close();
                    } else {
                        window.location.href = 'buku.php';
                    }
                </script>
            </body>
            </html>
            <?php
            exit;
        }
    }
}

$pageTitle = 'Tambah Buku';
$basePath = '../';
$activeMenu = 'books';
require __DIR__ . '/../includes/header.php';
?>
    <div class="mx-auto w-full max-w-7xl flex-1 px-4 py-7 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[240px_minmax(0,1fr)]">
            <?php require __DIR__ . '/../includes/menu.php'; ?>
            <main class="min-w-0">
                <section class="mx-auto max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="bg-gradient-to-r from-indigo-700 to-violet-600 px-6 py-6 text-white sm:px-8">
                        <p class="text-sm text-indigo-100">Manajemen koleksi</p>
                        <h1 class="mt-1 text-2xl font-bold">Tambah Buku</h1>
                    </div>
                    <form method="post" enctype="multipart/form-data" class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php if ($error !== ''): ?>
                            <p role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 sm:col-span-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                        <div class="sm:col-span-2">
                            <label for="title" class="mb-1.5 block text-sm font-medium text-slate-700">Judul Buku</label>
                            <input type="text" id="title" name="title" maxlength="100" value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="author" class="mb-1.5 block text-sm font-medium text-slate-700">Penulis</label>
                            <input type="text" id="author" name="author" maxlength="100" value="<?= htmlspecialchars($author, ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="kode_buku" class="mb-1.5 block text-sm font-medium text-slate-700">Kode Buku <span class="font-normal text-slate-400">(opsional)</span></label>
                            <input type="text" id="kode_buku" name="kode_buku" maxlength="50" value="<?= htmlspecialchars($kodeBuku, ENT_QUOTES, 'UTF-8'); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="jenis" class="mb-1.5 block text-sm font-medium text-slate-700">Jenis</label>
                            <input type="text" id="jenis" name="jenis" maxlength="50" value="<?= htmlspecialchars($jenis, ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="penerbit" class="mb-1.5 block text-sm font-medium text-slate-700">Penerbit</label>
                            <input type="text" id="penerbit" name="penerbit" maxlength="100" value="<?= htmlspecialchars($penerbit, ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="coverbuku" class="mb-1.5 block text-sm font-medium text-slate-700">Cover Buku <span class="font-normal text-slate-400">(opsional)</span></label>
                            <input type="file" id="coverbuku" name="coverbuku" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700">
                            <p class="mt-1.5 text-xs text-slate-500">Format JPG, PNG, atau WebP; ukuran maksimal 5 MB.</p>
                        </div>
                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:col-span-2 sm:flex-row sm:justify-end">
                            <a href="buku.php" class="inline-flex justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                            <button type="submit" class="inline-flex justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Buku</button>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
