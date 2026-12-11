<?php
require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$email = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? null;
    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        http_response_code(403);
        die('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }

    $emailInput = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = is_string($emailInput) ? strtolower(trim($emailInput)) : '';

    if (
        !is_string($emailInput) ||
        !is_string($password) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 50 ||
        $password === ''
    ) {
        $error = 'Email atau password salah.';
    } else {
        require_once __DIR__ . '/koneksi.php';
        $select = mysqli_prepare(
            $koneksi,
            'SELECT id, nama, email, `password` FROM user WHERE email = ? LIMIT 1'
        );
        if (!$select) {
            die('Gagal menyiapkan proses login: ' . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($select, 's', $email);
        if (!mysqli_stmt_execute($select)) {
            die('Gagal memeriksa akun: ' . mysqli_stmt_error($select));
        }

        $result = mysqli_stmt_get_result($select);
        $account = mysqli_fetch_assoc($result);
        mysqli_stmt_close($select);

        $storedPassword = $account['password'] ?? '';
        $storedPasswordIsHash = password_get_info($storedPassword)['algo'] !== null;
        $passwordMatches = $account && (
            $storedPasswordIsHash
                ? password_verify($password, $storedPassword)
                : hash_equals($storedPassword, $password)
        );

        if ($passwordMatches) {
            if (!$storedPasswordIsHash) {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $upgrade = mysqli_prepare(
                    $koneksi,
                    'UPDATE user SET `password` = ? WHERE id = ?'
                );
                if (!$upgrade) {
                    die('Gagal menyiapkan pengamanan password: ' . mysqli_error($koneksi));
                }
                $accountId = (int) $account['id'];
                mysqli_stmt_bind_param($upgrade, 'si', $passwordHash, $accountId);
                if (!mysqli_stmt_execute($upgrade)) {
                    die('Gagal mengamankan password akun: ' . mysqli_stmt_error($upgrade));
                }
                mysqli_stmt_close($upgrade);
            }

            mysqli_close($koneksi);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $account['id'];
            $_SESSION['user_email'] = $account['email'];
            $_SESSION['user_name'] = $account['nama'] ?: $account['email'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            header('Location: dashboard.php');
            exit;
        }

        mysqli_close($koneksi);
        $error = 'Email atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Datacoding</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="grid min-h-screen place-items-center bg-slate-100 px-4 py-10 text-slate-900">
    <main class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
        <div class="bg-gradient-to-r from-indigo-700 to-violet-600 px-8 py-8 text-white">
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-white/15 text-xl font-bold ring-1 ring-inset ring-white/20">D</span>
                <div>
                    <p class="text-lg font-bold">Datacoding</p>
                    <p class="text-sm text-indigo-100">Panel administrasi</p>
                </div>
            </div>
            <h1 class="mt-8 text-2xl font-bold">Masuk ke akun</h1>
            <p class="mt-2 text-sm text-indigo-100">Gunakan email dan password akun pengguna Anda.</p>
        </div>

        <form method="post" class="space-y-5 p-8">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php if ($error !== ''): ?>
                <p role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" id="email" name="email" maxlength="50" autocomplete="username" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required autofocus
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required
                       class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>
            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200">
                Login
            </button>
        </form>
    </main>
</body>
</html>
