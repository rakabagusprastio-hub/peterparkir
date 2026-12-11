<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../koneksi.php';

if ($requestMethod === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        http_response_code(403);
        die('Permintaan tidak valid. Muat ulang halaman dan coba lagi.');
    }

    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        http_response_code(400);
        die('ID pengguna tidak valid.');
    }

    $delete = mysqli_prepare($koneksi, 'DELETE FROM user WHERE id = ?');
    if (!$delete) {
        die('Gagal menyiapkan penghapusan data: ' . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param($delete, 'i', $id);
    if (!mysqli_stmt_execute($delete)) {
        die('Gagal menghapus data: ' . mysqli_stmt_error($delete));
    }

    mysqli_stmt_close($delete);
    header('Location: data_user.php');
    exit;
}

$query = "SELECT id, nama, username, email, `password`, `update`
          FROM user ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$pageTitle = 'Data Pengguna';
$basePath = '../';
$activeMenu = 'users';
require __DIR__ . '/../includes/header.php';
?>

    <div class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[220px_minmax(0,1fr)]">
            <?php require __DIR__ . '/../includes/menu.php'; ?>

            <main class="min-w-0">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-indigo-600">Manajemen</p>
                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Data Pengguna</h1>
                    </div>
                    <a href="tambah_user.php"
                       onclick="window.open(this.href, 'tambahPengguna', 'width=720,height=800,resizable=yes,scrollbars=yes'); return false;"
                       class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                        Tambah Pengguna
                    </a>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">No</th>
                                    <th class="px-4 py-3 font-semibold">Nama</th>
                                    <th class="px-4 py-3 font-semibold">Username</th>
                                    <th class="px-4 py-3 font-semibold">Email</th>
                                    <th class="px-4 py-3 font-semibold">Password</th>
                                    <th class="px-4 py-3 font-semibold">Terdaftar Pada</th>
                                    <th class="px-4 py-3 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if (mysqli_num_rows($result) > 0): ?>
                                    <?php $no = 1; ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-4 py-3 text-slate-500"><?= $no++; ?></td>
                                            <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-800"><?= htmlspecialchars($row['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="whitespace-nowrap px-4 py-3 text-slate-600"><?= htmlspecialchars($row['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="whitespace-nowrap px-4 py-3 text-slate-600"><?= htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="px-4 py-3 text-slate-500"><?= !empty($row['password']) ? '****' : 'Belum diatur'; ?></td>
                                            <td class="whitespace-nowrap px-4 py-3 text-slate-600"><?= htmlspecialchars($row['update'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="whitespace-nowrap px-4 py-3">
                                                <a href="edit_user.php?id=<?= (int) $row['id']; ?>"
                                                   onclick="window.open(this.href, 'editPengguna', 'width=720,height=800,resizable=yes,scrollbars=yes'); return false;"
                                                   class="font-medium text-indigo-700 hover:text-indigo-900">
                                                    Edit
                                                </a>
                                                <form method="post" class="ml-3 inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus data pengguna ini?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?= (int) $row['id']; ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada data pengguna.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

<?php
mysqli_free_result($result);
mysqli_close($koneksi);
require __DIR__ . '/../includes/footer.php';
?>