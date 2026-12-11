<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('../login.php');

require_once __DIR__ . '/../koneksi.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $kode = trim($_POST['kode'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $waktuTerdaftar = trim($_POST['update'] ?? '');

    $tanggal = DateTime::createFromFormat('Y-m-d\TH:i', $waktuTerdaftar);
    if (
        $nama === '' ||
        $username === '' ||
        $kode === '' ||
        strlen($kode) > 50 ||
        $password === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !$tanggal
    ) {
        die('Input tidak valid. Periksa kembali nama, username, kode, email, password, dan waktu pendaftaran.');
    }

    $waktuTerdaftar = $tanggal->format('Y-m-d H:i:s');
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $insert = mysqli_prepare(
        $koneksi,
        "INSERT INTO user (nama, username, kode, email, `password`, `update`) VALUES (?, ?, ?, ?, ?, ?)"
    );

    if (!$insert) {
        die('Gagal menyiapkan penyimpanan data: ' . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param($insert, 'ssssss', $nama, $username, $kode, $email, $passwordHash, $waktuTerdaftar);
    if (!mysqli_stmt_execute($insert)) {
        die('Gagal menyimpan data: ' . mysqli_stmt_error($insert));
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
        <title>Data Tersimpan</title>
    </head>
    <body class="grid min-h-screen place-items-center bg-slate-100 p-6 text-slate-900">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-xl">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-emerald-100 text-2xl font-bold text-emerald-700" aria-hidden="true">✓</div>
            <h1 class="mt-4 text-xl font-bold">Data berhasil disimpan</h1>
            <p class="mt-2 text-sm text-slate-500">Daftar pengguna sedang diperbarui.</p>
            <a href="data_user.php" class="mt-6 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Kembali ke daftar</a>
        </div>
        <script>
            if (window.opener && !window.opener.closed) {
                window.opener.location.reload();
                window.close();
            } else {
                window.location.href = 'data_user.php';
            }
        </script>
    </body>
    </html>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Tambah Pengguna</title>
</head>
<body class="min-h-screen bg-slate-100 p-4 text-slate-900 sm:p-6">
    <main class="mx-auto max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
        <div class="flex items-start justify-between bg-gradient-to-r from-indigo-700 to-violet-600 px-6 py-6 text-white sm:px-8">
            <div>
                <p class="text-sm font-medium text-indigo-100">Manajemen pengguna</p>
                <h1 class="mt-1 text-2xl font-bold">Tambah Pengguna</h1>
                <p class="mt-2 text-sm text-indigo-100">Lengkapi informasi pengguna di bawah ini.</p>
            </div>
            <button type="button" onclick="window.close()" aria-label="Tutup popup" class="rounded-lg px-3 py-1 text-2xl leading-none text-white/80 hover:bg-white/10 hover:text-white">&times;</button>
        </div>

        <form method="post" class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
            <div>
                <label for="nama" class="mb-1.5 block text-sm font-medium text-slate-700">Nama</label>
                <input type="text" id="nama" name="nama" maxlength="50" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>
            <div>
                <label for="username" class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                <input type="text" id="username" name="username" maxlength="50" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>
            <div>
                <label for="kode" class="mb-1.5 block text-sm font-medium text-slate-700">Kode</label>
                <input type="text" id="kode" name="kode" maxlength="50" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" id="email" name="email" maxlength="50" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                <p class="mt-1.5 text-xs text-slate-500">Password akan disimpan dengan aman.</p>
            </div>
            <div>
                <label for="update" class="mb-1.5 block text-sm font-medium text-slate-700">Terdaftar Pada</label>
                <input type="datetime-local" id="update" name="update" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:col-span-2 sm:flex-row sm:justify-end">
                <a href="data_user.php" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200">Simpan Pengguna</button>
            </div>
        </form>
    </main>
</body>
</html>
