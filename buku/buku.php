<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../koneksi.php';

$result = mysqli_query(
    $koneksi,
    'SELECT id, title, author, kode_buku, jenis, penerbit, coverbuku FROM buku ORDER BY id DESC'
);
if (!$result) {
    die('Gagal mengambil daftar buku: ' . mysqli_error($koneksi));
}

$pageTitle = 'Data Buku';
$basePath = '../';
$activeMenu = 'books';
require __DIR__ . '/../includes/header.php';
?>
    <div class="mx-auto w-full max-w-7xl flex-1 px-4 py-7 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[240px_minmax(0,1fr)]">
            <?php require __DIR__ . '/../includes/menu.php'; ?>

            <main class="min-w-0">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-indigo-600">Manajemen koleksi</p>
                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Data Buku</h1>
                        <p class="mt-2 text-sm text-slate-500">Kelola identitas, penerbit, dan cover buku perpustakaan.</p>
                    </div>
                    <a href="tambah.php"
                       onclick="window.open(this.href, 'tambahBuku', 'width=720,height=700,resizable=yes,scrollbars=yes'); return false;"
                       class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                        <span class="text-lg leading-none" aria-hidden="true">+</span> Tambah Buku
                    </a>
                </div>

                <?php if (($_GET['status'] ?? '') === 'saved'): ?>
                    <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">Data buku berhasil disimpan.</p>
                <?php elseif (($_GET['status'] ?? '') === 'updated'): ?>
                    <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">Data buku berhasil diperbarui.</p>
                <?php elseif (($_GET['status'] ?? '') === 'deleted'): ?>
                    <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">Data buku berhasil dihapus.</p>
                <?php elseif (($_GET['status'] ?? '') === 'loaned'): ?>
                    <p class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">Buku masih memiliki riwayat peminjaman, jadi tidak dapat dihapus.</p>
                <?php endif; ?>

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                        <div>
                            <h2 class="font-bold text-slate-900">Koleksi Buku</h2>
                            <p class="mt-1 text-sm text-slate-500"><?= mysqli_num_rows($result); ?> buku terdaftar</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-3.5 font-semibold">ID</th>
                                    <th class="px-5 py-3.5 font-semibold">Cover</th>
                                    <th class="px-5 py-3.5 font-semibold">Judul</th>
                                    <th class="px-5 py-3.5 font-semibold">Penulis</th>
                                    <th class="px-5 py-3.5 font-semibold">Kode Buku</th>
                                    <th class="px-5 py-3.5 font-semibold">Jenis</th>
                                    <th class="px-5 py-3.5 font-semibold">Penerbit</th>
                                    <th class="px-5 py-3.5 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if (mysqli_num_rows($result) > 0): ?>
                                    <?php while ($book = mysqli_fetch_assoc($result)): ?>
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-5 py-4 text-slate-500"><?= (int) $book['id']; ?></td>
                                            <td class="px-5 py-3">
                                                <?php if (!empty($book['coverbuku'])): ?>
                                                    <img src="../<?= htmlspecialchars($book['coverbuku'], ENT_QUOTES, 'UTF-8'); ?>" alt="Cover <?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="h-16 w-12 rounded-md border border-slate-200 object-cover">
                                                <?php else: ?>
                                                    <span class="grid h-16 w-12 place-items-center rounded-md bg-slate-100 text-[10px] text-slate-400">Tanpa cover</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-5 py-4 font-semibold text-slate-800"><?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="px-5 py-4 text-slate-600"><?= htmlspecialchars($book['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="px-5 py-4 text-slate-600"><?= htmlspecialchars($book['kode_buku'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="px-5 py-4 text-slate-600"><?= htmlspecialchars($book['jenis'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="px-5 py-4 text-slate-600"><?= htmlspecialchars($book['penerbit'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="whitespace-nowrap px-5 py-4">
                                                <a href="edit.php?id=<?= (int) $book['id']; ?>"
                                                   onclick="window.open(this.href, 'editBuku', 'width=720,height=700,resizable=yes,scrollbars=yes'); return false;"
                                                   class="font-semibold text-indigo-700 hover:text-indigo-900">Edit</a>
                                                <form method="post" action="delete.php" class="ml-3 inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                                    <input type="hidden" name="id" value="<?= (int) $book['id']; ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <button type="submit" class="font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="px-5 py-12 text-center text-slate-500">Belum ada data buku. Tambahkan buku pertama untuk memulai.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>
<?php
mysqli_free_result($result);
mysqli_close($koneksi);
require __DIR__ . '/../includes/footer.php';
