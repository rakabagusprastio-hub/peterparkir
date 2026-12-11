<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

require_once __DIR__ . '/../koneksi.php';

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$id = filter_var(
    $requestMethod === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null),
    FILTER_VALIDATE_INT
);
if (!$id || $id < 1) {
    http_response_code(400);
    die('ID peminjaman tidak valid.');
}

$select = mysqli_prepare(
    $koneksi,
    'SELECT user_id, book_id, borrowed_at, returned_at FROM loans WHERE id = ?'
);
if (!$select) {
    die('Gagal menyiapkan pembacaan peminjaman: ' . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($select, 'i', $id);
if (!mysqli_stmt_execute($select)) {
    die('Gagal membaca peminjaman: ' . mysqli_stmt_error($select));
}
$loanResult = mysqli_stmt_get_result($select);
$loan = mysqli_fetch_assoc($loanResult);
mysqli_stmt_close($select);
if (!$loan) {
    http_response_code(404);
    die('Data peminjaman tidak ditemukan.');
}

$error = '';
$userId = (string) $loan['user_id'];
$bookId = (string) $loan['book_id'];
$borrowedAt = date('Y-m-d\TH:i', strtotime($loan['borrowed_at']));
$returnedAt = $loan['returned_at'] !== null
    ? date('Y-m-d\TH:i', strtotime($loan['returned_at']))
    : '';

if ($requestMethod === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        http_response_code(403);
        die('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    $userId = trim($_POST['user_id'] ?? '');
    $bookId = trim($_POST['book_id'] ?? '');
    $borrowedAt = trim($_POST['borrowed_at'] ?? '');
    $returnedAt = trim($_POST['returned_at'] ?? '');

    $validUserId = filter_var($userId, FILTER_VALIDATE_INT);
    $validBookId = filter_var($bookId, FILTER_VALIDATE_INT);
    $borrowedDate = DateTime::createFromFormat('Y-m-d\TH:i', $borrowedAt);
    $borrowedErrors = DateTime::getLastErrors();
    $returnedDate = $returnedAt !== ''
        ? DateTime::createFromFormat('Y-m-d\TH:i', $returnedAt)
        : null;
    $returnedErrors = $returnedAt !== '' ? DateTime::getLastErrors() : false;

    if (
        !$validUserId ||
        $validUserId < 1 ||
        !$validBookId ||
        $validBookId < 1 ||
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
        $update = mysqli_prepare(
            $koneksi,
            'UPDATE loans SET user_id = ?, book_id = ?, borrowed_at = ?, returned_at = ? WHERE id = ?'
        );
        if (!$update) {
            die('Gagal menyiapkan perubahan peminjaman: ' . mysqli_error($koneksi));
        }
        mysqli_stmt_bind_param(
            $update,
            'iissi',
            $validUserId,
            $validBookId,
            $borrowedAtSql,
            $returnedAtSql,
            $id
        );
        if (!mysqli_stmt_execute($update)) {
            die('Gagal memperbarui peminjaman: ' . mysqli_stmt_error($update));
        }
        mysqli_stmt_close($update);
        mysqli_close($koneksi);
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <script src="https://cdn.tailwindcss.com"></script>
            <title>Peminjaman Diperbarui</title>
        </head>
        <body class="grid min-h-screen place-items-center bg-slate-100 p-6 text-slate-900">
            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-xl">
                <h1 class="text-xl font-bold">Peminjaman berhasil diperbarui</h1>
                <p class="mt-2 text-sm text-slate-500">Riwayat peminjaman sedang diperbarui.</p>
                <a href="peminjaman.php" class="mt-6 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Kembali ke riwayat</a>
            </div>
            <script>
                if (window.opener && !window.opener.closed) {
                    window.opener.location.reload();
                    window.close();
                } else {
                    window.location.href = 'peminjaman.php';
                }
            </script>
        </body>
        </html>
        <?php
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

$pageTitle = 'Edit Peminjaman';
$basePath = '../';
$activeMenu = 'loans';
require __DIR__ . '/../includes/header.php';
?>
    <div class="mx-auto w-full max-w-7xl flex-1 px-4 py-7 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-[240px_minmax(0,1fr)]">
            <?php require __DIR__ . '/../includes/menu.php'; ?>
            <main class="min-w-0">
                <section class="mx-auto max-w-3xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="bg-gradient-to-r from-indigo-700 to-violet-600 px-6 py-6 text-white sm:px-8">
                        <p class="text-sm text-indigo-100">Manajemen sirkulasi</p>
                        <h1 class="mt-1 text-2xl font-bold">Edit Peminjaman</h1>
                        <p class="mt-2 text-sm text-indigo-100">Ubah peminjam, buku, atau tanggal transaksi.</p>
                    </div>
                    <form method="post" class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                        <input type="hidden" name="id" value="<?= (int) $id; ?>">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php if ($error !== ''): ?>
                            <p role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 sm:col-span-2"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                        <div>
                            <label for="user_id" class="mb-1.5 block text-sm font-medium text-slate-700">Peminjam</label>
                            <select id="user_id" name="user_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                <?php while ($user = mysqli_fetch_assoc($users)): ?>
                                    <option value="<?= (int) $user['id']; ?>" <?= (string) $user['id'] === $userId ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($user['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?> (<?= htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label for="book_id" class="mb-1.5 block text-sm font-medium text-slate-700">Buku</label>
                            <select id="book_id" name="book_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                <?php while ($book = mysqli_fetch_assoc($books)): ?>
                                    <option value="<?= (int) $book['id']; ?>" <?= (string) $book['id'] === $bookId ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?> — <?= htmlspecialchars($book['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label for="borrowed_at" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal dipinjam</label>
                            <input type="datetime-local" id="borrowed_at" name="borrowed_at" value="<?= htmlspecialchars($borrowedAt, ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                        <div>
                            <label for="returned_at" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal dikembalikan</label>
                            <input type="datetime-local" id="returned_at" name="returned_at" value="<?= htmlspecialchars($returnedAt, ENT_QUOTES, 'UTF-8'); ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            <p class="mt-1.5 text-xs text-slate-500">Kosongkan jika buku belum dikembalikan.</p>
                        </div>
                        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:col-span-2 sm:flex-row sm:justify-end">
                            <a href="peminjaman.php" class="inline-flex justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                            <button type="submit" class="inline-flex justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Perubahan</button>
                        </div>
                    </form>
                </section>
            </main>
        </div>
    </div>
<?php
mysqli_free_result($users);
mysqli_free_result($books);
mysqli_close($koneksi);
require __DIR__ . '/../includes/footer.php';
