<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

require_once __DIR__ . '/../koneksi.php';

$error = '';
$selectedUser = '';
$selectedBook = '';
$borrowedAt = date('Y-m-d\TH:i');
$returnedAt = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        http_response_code(403);
        die('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    $action = $_POST['action'] ?? '';
    $loanId = filter_var($_POST['loan_id'] ?? null, FILTER_VALIDATE_INT);

    if ($action === 'return' || $action === 'delete') {
        if (!$loanId || $loanId < 1) {
            http_response_code(400);
            die('ID peminjaman tidak valid.');
        }

        if ($action === 'return') {
            $update = mysqli_prepare(
                $koneksi,
                'UPDATE loans SET returned_at = NOW() WHERE id = ? AND returned_at IS NULL'
            );
            if (!$update) {
                die('Gagal menyiapkan pengembalian buku: ' . mysqli_error($koneksi));
            }
            mysqli_stmt_bind_param($update, 'i', $loanId);
            if (!mysqli_stmt_execute($update)) {
                die('Gagal mencatat pengembalian buku: ' . mysqli_stmt_error($update));
            }
            mysqli_stmt_close($update);
            header('Location: peminjaman.php?status=returned');
            exit;
        }

        $delete = mysqli_prepare($koneksi, 'DELETE FROM loans WHERE id = ?');
        if (!$delete) {
            die('Gagal menyiapkan penghapusan peminjaman: ' . mysqli_error($koneksi));
        }
        mysqli_stmt_bind_param($delete, 'i', $loanId);
        if (!mysqli_stmt_execute($delete)) {
            die('Gagal menghapus peminjaman: ' . mysqli_stmt_error($delete));
        }
        mysqli_stmt_close($delete);
        header('Location: peminjaman.php?status=deleted');
        exit;
    }

    if ($action !== 'create') {
        http_response_code(400);
        die('Aksi peminjaman tidak valid.');
    }

    $selectedUser = trim($_POST['user_id'] ?? '');
    $selectedBook = trim($_POST['book_id'] ?? '');
    $borrowedAt = trim($_POST['borrowed_at'] ?? '');
    $returnedAt = trim($_POST['returned_at'] ?? '');

    $userId = filter_var($selectedUser, FILTER_VALIDATE_INT);
    $bookId = filter_var($selectedBook, FILTER_VALIDATE_INT);
    $borrowedDate = DateTime::createFromFormat('Y-m-d\TH:i', $borrowedAt);
    $borrowedErrors = DateTime::getLastErrors();
    $returnedDate = $returnedAt !== ''
        ? DateTime::createFromFormat('Y-m-d\TH:i', $returnedAt)
        : null;
    $returnedErrors = $returnedAt !== '' ? DateTime::getLastErrors() : false;

    if (
        !$userId ||
        $userId < 1 ||
        !$bookId ||
        $bookId < 1 ||
        !$borrowedDate ||
        ($borrowedErrors && ($borrowedErrors['warning_count'] || $borrowedErrors['error_count'])) ||
        ($returnedAt !== '' && (
            !$returnedDate ||
            ($returnedErrors && ($returnedErrors['warning_count'] || $returnedErrors['error_count']))
        ))
    ) {
        $error = 'Pilih peminjam dan buku, lalu isi tanggal peminjaman dengan benar.';
    } elseif ($returnedDate && $returnedDate < $borrowedDate) {
        $error = 'Tanggal pengembalian tidak boleh lebih awal dari tanggal peminjaman.';
    } else {
        $borrowedAtSql = $borrowedDate->format('Y-m-d H:i:s');
        $returnedAtSql = $returnedDate ? $returnedDate->format('Y-m-d H:i:s') : null;
        $insert = mysqli_prepare(
            $koneksi,
            'INSERT INTO loans (user_id, book_id, borrowed_at, returned_at) VALUES (?, ?, ?, ?)'
        );
        if (!$insert) {
            die('Gagal menyiapkan pencatatan peminjaman: ' . mysqli_error($koneksi));
        }
        mysqli_stmt_bind_param($insert, 'iiss', $userId, $bookId, $borrowedAtSql, $returnedAtSql);
        if (!mysqli_stmt_execute($insert)) {
            die('Gagal mencatat peminjaman: ' . mysqli_stmt_error($insert));
        }
        mysqli_stmt_close($insert);
        header('Location: peminjaman.php?status=created');
        exit;
    }
}

$users = mysqli_query($koneksi, 'SELECT id, nama, username FROM user ORDER BY nama ASC');
if (!$users) {
    die('Gagal mengambil daftar pengguna: ' . mysqli_error($koneksi));
}
$books = mysqli_query($koneksi, 'SELECT id, title, author FROM buku ORDER BY title ASC');
if (!$books) {
    die('Gagal mengambil daftar buku: ' . mysqli_error($koneksi));
}
$canCreateLoan = mysqli_num_rows($users) > 0 && mysqli_num_rows($books) > 0;

$loans = mysqli_query(
    $koneksi,
    'SELECT loans.id, loans.borrowed_at, loans.returned_at, user.nama, user.username, buku.title, buku.author
     FROM loans
     INNER JOIN user ON user.id = loans.user_id
     INNER JOIN buku ON buku.id = loans.book_id
     ORDER BY loans.borrowed_at DESC'
);
if (!$loans) {
    die('Gagal mengambil riwayat peminjaman: ' . mysqli_error($koneksi));
}

$pageTitle = 'Data Peminjaman';
$basePath = '../';
$activeMenu = 'loans';
require __DIR__ . '/../includes/header.php';
?>
    <div class="mx-auto w-full max-w-7xl flex-1 px-4 py-7 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[240px_minmax(0,1fr)]">
            <?php require __DIR__ . '/../includes/menu.php'; ?>
            <main class="min-w-0">
                <div class="mb-5">
                    <p class="text-sm font-medium text-indigo-600">Datacoding</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Data Peminjaman</h1>
                </div>

                <?php if (!$canCreateLoan): ?>
                    <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-900">
                        Tambahkan setidaknya satu pengguna dan satu buku sebelum membuat peminjaman.
                        <?php if (mysqli_num_rows($users) === 0): ?>
                            <a href="../user/data_user.php" class="ml-1 font-semibold underline">Kelola pengguna</a>
                        <?php endif; ?>
                        <?php if (mysqli_num_rows($users) === 0 && mysqli_num_rows($books) === 0): ?> · <?php endif; ?>
                        <?php if (mysqli_num_rows($books) === 0): ?>
                            <a href="../buku/buku.php" class="ml-1 font-semibold underline">Kelola buku</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <?php
                $statusMessages = [
                    'created' => 'Peminjaman berhasil dicatat.',
                    'returned' => 'Pengembalian buku berhasil dicatat.',
                    'deleted' => 'Catatan peminjaman berhasil dihapus.',
                ];
                $status = $_GET['status'] ?? '';
                if (isset($statusMessages[$status])):
                ?>
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <?= htmlspecialchars($statusMessages[$status], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                    <h2 class="text-lg font-bold text-slate-900">Catat Peminjaman</h2>
                    <p class="mt-1 text-sm text-slate-500">Tanggal pengembalian boleh dikosongkan jika buku belum kembali.</p>

                    <form method="post" class="mt-5 grid gap-5 md:grid-cols-2">
                        <input type="hidden" name="action" value="create">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                        <div>
                            <label for="user_id" class="mb-1.5 block text-sm font-medium text-slate-700">Peminjam</label>
                            <select id="user_id" name="user_id" required <?= mysqli_num_rows($users) === 0 ? 'disabled' : ''; ?>
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 disabled:bg-slate-100">
                                <option value="">Pilih pengguna</option>
                                <?php while ($user = mysqli_fetch_assoc($users)): ?>
                                    <option value="<?= (int) $user['id']; ?>" <?= (string) $user['id'] === $selectedUser ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($user['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?> (<?= htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label for="book_id" class="mb-1.5 block text-sm font-medium text-slate-700">Buku</label>
                            <select id="book_id" name="book_id" required <?= mysqli_num_rows($books) === 0 ? 'disabled' : ''; ?>
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 disabled:bg-slate-100">
                                <option value="">Pilih buku</option>
                                <?php while ($book = mysqli_fetch_assoc($books)): ?>
                                    <option value="<?= (int) $book['id']; ?>" <?= (string) $book['id'] === $selectedBook ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?> — <?= htmlspecialchars($book['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label for="borrowed_at" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal dipinjam</label>
                            <input type="datetime-local" id="borrowed_at" name="borrowed_at" value="<?= htmlspecialchars($borrowedAt, ENT_QUOTES, 'UTF-8'); ?>" required
                                   class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="returned_at" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal dikembalikan</label>
                            <input type="datetime-local" id="returned_at" name="returned_at" value="<?= htmlspecialchars($returnedAt, ENT_QUOTES, 'UTF-8'); ?>"
                                   class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div class="flex justify-end border-t border-slate-100 pt-4 md:col-span-2">
                            <button type="submit" <?= !$canCreateLoan ? 'disabled' : ''; ?>
                                    class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200 disabled:cursor-not-allowed disabled:bg-slate-400">
                                Catat Peminjaman
                            </button>
                        </div>
                    </form>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                        <h2 class="font-bold text-slate-900">Riwayat peminjaman</h2>
                        <p class="mt-1 text-sm text-slate-500"><?= mysqli_num_rows($loans); ?> transaksi tercatat</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-5 py-3.5 font-semibold">Peminjam</th>
                                    <th class="px-5 py-3.5 font-semibold">Buku</th>
                                    <th class="px-5 py-3.5 font-semibold">Dipinjam</th>
                                    <th class="px-5 py-3.5 font-semibold">Dikembalikan</th>
                                    <th class="px-5 py-3.5 font-semibold">Status</th>
                                    <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php if (mysqli_num_rows($loans) > 0): ?>
                                    <?php while ($loan = mysqli_fetch_assoc($loans)): ?>
                                        <tr class="hover:bg-slate-50">
                                            <td class="whitespace-nowrap px-5 py-4">
                                                <p class="font-semibold text-slate-800"><?= htmlspecialchars($loan['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                                <p class="mt-0.5 text-xs text-slate-500"><?= htmlspecialchars($loan['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                            </td>
                                            <td class="px-5 py-4">
                                                <p class="font-medium text-slate-800"><?= htmlspecialchars($loan['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                                <p class="mt-0.5 text-xs text-slate-500"><?= htmlspecialchars($loan['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-4 text-slate-600"><?= htmlspecialchars($loan['borrowed_at'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="whitespace-nowrap px-5 py-4 text-slate-600"><?= htmlspecialchars($loan['returned_at'] ?? '—', ENT_QUOTES, 'UTF-8'); ?></td>
                                            <td class="px-5 py-4">
                                                <span class="<?= $loan['returned_at'] === null ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700'; ?> inline-flex rounded-full px-2.5 py-1 text-xs font-semibold">
                                                    <?= $loan['returned_at'] === null ? 'Dipinjam' : 'Dikembalikan'; ?>
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                                <a href="edit.php?id=<?= (int) $loan['id']; ?>"
                                                   onclick="window.open(this.href, 'editPeminjaman', 'width=720,height=760,resizable=yes,scrollbars=yes'); return false;"
                                                   class="font-semibold text-indigo-700 hover:text-indigo-900">Edit</a>
                                                <?php if ($loan['returned_at'] === null): ?>
                                                    <form method="post" class="ml-3 inline" onsubmit="return confirm('Tandai buku ini sudah dikembalikan?');">
                                                        <input type="hidden" name="action" value="return">
                                                        <input type="hidden" name="loan_id" value="<?= (int) $loan['id']; ?>">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                                        <button type="submit" class="font-semibold text-emerald-700 hover:text-emerald-900">Kembalikan</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="post" class="ml-3 inline" onsubmit="return confirm('Hapus catatan peminjaman ini?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="loan_id" value="<?= (int) $loan['id']; ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                                    <button type="submit" class="font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada catatan peminjaman.</td>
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
mysqli_free_result($users);
mysqli_free_result($books);
mysqli_free_result($loans);
mysqli_close($koneksi);
require __DIR__ . '/../includes/footer.php';
