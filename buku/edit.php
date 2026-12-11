<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../includes/book_cover.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    die('ID buku tidak valid.');
}

$select = mysqli_prepare($koneksi, 'SELECT title, author, kode_buku, jenis, penerbit, coverbuku FROM buku WHERE id = ?');
if (!$select) {
    die('Gagal menyiapkan pembacaan data buku: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($select, 'i', $id);
if (!mysqli_stmt_execute($select)) {
    die('Gagal membaca data buku: ' . mysqli_stmt_error($select));
}
$result = mysqli_stmt_get_result($select);
$book = mysqli_fetch_assoc($result);
mysqli_stmt_close($select);
if (!$book) {
    http_response_code(404);
    die('Buku tidak ditemukan.');
}

$pageTitle = 'Edit Buku';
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
                        <h1 class="mt-1 text-2xl font-bold">Edit Buku</h1>
                    </div>
                    <form method="post" action="update.php" enctype="multipart/form-data" class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                        <input type="hidden" name="id" value="<?= (int) $id; ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="sm:col-span-2">
                            <label for="title" class="mb-1.5 block text-sm font-medium text-slate-700">Judul Buku</label>
                            <input type="text" id="title" name="title" maxlength="100" value="<?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="author" class="mb-1.5 block text-sm font-medium text-slate-700">Penulis</label>
                            <input type="text" id="author" name="author" maxlength="100" value="<?= htmlspecialchars($book['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="kode_buku" class="mb-1.5 block text-sm font-medium text-slate-700">Kode Buku <span class="font-normal text-slate-400">(opsional)</span></label>
                            <input type="text" id="kode_buku" name="kode_buku" maxlength="50" value="<?= htmlspecialchars($book['kode_buku'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="jenis" class="mb-1.5 block text-sm font-medium text-slate-700">Jenis</label>
                            <input type="text" id="jenis" name="jenis" maxlength="50" value="<?= htmlspecialchars($book['jenis'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="penerbit" class="mb-1.5 block text-sm font-medium text-slate-700">Penerbit</label>
                            <input type="text" id="penerbit" name="penerbit" maxlength="100" value="<?= htmlspecialchars($book['penerbit'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="coverbuku" class="mb-1.5 block text-sm font-medium text-slate-700">Cover Buku <span class="font-normal text-slate-400">(pilih file baru jika ingin mengganti)</span></label>
                            <?php if (!empty($book['coverbuku'])): ?>
                                <img src="../<?= htmlspecialchars($book['coverbuku'], ENT_QUOTES, 'UTF-8'); ?>" alt="Cover <?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="mb-3 h-32 w-24 rounded-md border border-slate-200 object-cover">
                            <?php endif; ?>
                            <input type="file" id="coverbuku" name="coverbuku" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-indigo-700">
                            <p class="mt-1.5 text-xs text-slate-500">Format JPG, PNG, atau WebP; ukuran maksimal 5 MB.</p>
                        </div>
                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:col-span-2 sm:flex-row sm:justify-end">
                            <a href="buku.php" class="inline-flex justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                            <button type="submit" class="inline-flex justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Perubahan</button>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </div>
<?php
mysqli_close($koneksi);
require __DIR__ . '/../includes/footer.php';
