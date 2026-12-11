<?php
require_once __DIR__ . '/includes/auth.php';
require_login('login.php');

$menus = [
    [
        'label' => 'Dashboard',
        'href' => 'dashboard.php',
        'active' => true,
        'icon' => '<rect x="3" y="3" width="7" height="8" rx="1.5"></rect><rect x="14" y="3" width="7" height="5" rx="1.5"></rect><rect x="14" y="12" width="7" height="9" rx="1.5"></rect><rect x="3" y="15" width="7" height="6" rx="1.5"></rect>',
    ],
    [
        'label' => 'Data Pengguna',
        'href' => 'user/data_user.php',
        'active' => false,
        'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>',
    ],
    [
        'label' => 'Data Buku',
        'href' => 'buku/buku.php',
        'active' => false,
        'icon' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path><path d="M4 5.5v12A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h7"></path>',
    ],
    [
        'label' => 'Data Peminjaman',
        'href' => 'peminjaman/peminjaman.php',
        'active' => false,
        'icon' => '<path d="M17 3l4 4-4 4M3 7h18M7 21l-4-4 4-4m14 4H3"></path>',
    ],
];

$cards = [
    [
        'title' => 'Data Pengguna',
        'description' => 'Buka daftar pengguna untuk melihat, menambah, mengedit, atau menghapus data.',
        'href' => 'user/data_user.php',
        'action' => 'Buka Data Pengguna',
        'color' => 'indigo',
        'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="10" cy="7" r="4"></circle><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>',
    ],
    [
        'title' => 'Data Buku',
        'description' => 'Kelola koleksi buku dan informasi penulis.',
        'href' => 'buku/buku.php',
        'action' => 'Buka Data Buku',
        'color' => 'emerald',
        'icon' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path><path d="M4 5.5v12A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h7"></path>',
    ],
    [
        'title' => 'Data Peminjaman',
        'description' => 'Lihat peminjam, buku yang dipinjam, dan tanggal pengembalian.',
        'href' => 'peminjaman/peminjaman.php',
        'action' => 'Buka Peminjaman',
        'color' => 'amber',
        'icon' => '<path d="M17 3l4 4-4 4M3 7h18M7 21l-4-4 4-4m14 4H3"></path>',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Datacoding</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen lg:flex">
        <aside class="flex w-full flex-col border-b border-slate-200 bg-white lg:min-h-screen lg:w-[292px] lg:flex-none lg:border-b-0 lg:border-r">
            <a href="dashboard.php" class="flex h-[74px] items-center gap-3 border-b border-slate-100 px-6">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-600 text-lg font-bold text-white shadow-sm shadow-indigo-200">D</span>
                <span class="text-xl font-bold tracking-tight text-slate-900">Datacoding</span>
            </a>
            <div class="px-3 py-6 lg:px-3">
                <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Menu</p>
                <nav class="grid grid-cols-2 gap-1 sm:grid-cols-4 lg:grid-cols-1">
                    <?php foreach ($menus as $menu): ?>
                        <a href="<?= htmlspecialchars($menu['href'], ENT_QUOTES, 'UTF-8'); ?>"
                           class="<?= $menu['active'] ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50'; ?> flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                            <svg class="h-5 w-5 shrink-0 <?= $menu['active'] ? 'text-indigo-600' : 'text-slate-400'; ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><?= $menu['icon']; ?></svg>
                            <span><?= htmlspecialchars($menu['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </aside>

        <main class="flex min-h-screen min-w-0 flex-1 flex-col">
            <header class="flex h-[74px] items-center justify-between border-b border-slate-200 bg-white px-5 sm:px-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Datacoding</p>
                    <h1 class="mt-0.5 text-lg font-semibold text-slate-900">Dashboard</h1>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden text-sm font-medium text-slate-600 sm:inline"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?></span>
                    <form method="post" action="logout.php">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" class="rounded-full bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">Keluar</button>
                    </form>
                </div>
            </header>

            <div class="flex-1 px-5 py-8 sm:px-8 sm:py-10">
                <div class="mx-auto max-w-7xl">
                    <section>
                        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Ringkasan</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Selamat datang</h2>
                        <p class="mt-3 text-base text-slate-500">Pilih menu untuk mulai mengelola data.</p>
                    </section>

                    <section class="mt-9 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                        <?php foreach ($cards as $card): ?>
                            <?php
                            $iconColor = [
                                'indigo' => 'bg-indigo-50 text-indigo-600',
                                'emerald' => 'bg-emerald-50 text-emerald-700',
                                'amber' => 'bg-amber-50 text-amber-700',
                            ][$card['color']];
                            $buttonColor = [
                                'indigo' => 'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-200',
                                'emerald' => 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-200',
                                'amber' => 'bg-amber-600 hover:bg-amber-700 shadow-amber-200',
                            ][$card['color']];
                            ?>
                            <article class="flex min-h-[300px] flex-col rounded-2xl border border-slate-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:shadow-lg sm:p-8">
                                <span class="grid h-14 w-14 place-items-center rounded-2xl <?= $iconColor; ?>">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><?= $card['icon']; ?></svg>
                                </span>
                                <h3 class="mt-6 text-xl font-bold text-slate-900"><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="mt-3 flex-1 text-[15px] leading-7 text-slate-500"><?= htmlspecialchars($card['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <a href="<?= htmlspecialchars($card['href'], ENT_QUOTES, 'UTF-8'); ?>"
                                   class="mt-6 inline-flex w-fit items-center gap-2 rounded-lg px-4 py-3 text-sm font-semibold text-white shadow-sm transition <?= $buttonColor; ?>">
                                    <?= htmlspecialchars($card['action'], ENT_QUOTES, 'UTF-8'); ?>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </article>
                        <?php endforeach; ?>
                    </section>
                </div>
            </div>

            <footer class="border-t border-slate-200 bg-white px-5 py-5 text-center text-sm text-slate-500 sm:px-8">
                &copy; <?= date('Y'); ?> Datacoding. Hak cipta dilindungi.
            </footer>
        </main>
    </div>
</body>
</html>
