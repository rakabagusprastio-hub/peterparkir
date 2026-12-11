<?php
require_once __DIR__ . '/koneksi.php';

$books = mysqli_query(
    $koneksi,
    'SELECT id, title, author, jenis, penerbit, coverbuku
     FROM buku
     ORDER BY id DESC
     LIMIT 6'
);
if (!$books) {
    die('Gagal mengambil koleksi buku: ' . mysqli_error($koneksi));
}
$bookCount = mysqli_num_rows($books);

$announcements = [
    [
        'date' => 'Informasi',
        'title' => 'Selamat datang di perpustakaan NexaLib',
        'description' => 'Temukan bacaan pilihan dan jelajahi koleksi buku yang tersedia.',
        'color' => 'bg-indigo-100 text-indigo-700',
    ],
    [
        'date' => 'Peminjaman',
        'title' => 'Informasi peminjaman buku',
        'description' => 'Silakan masuk atau hubungi petugas untuk mendapatkan informasi peminjaman.',
        'color' => 'bg-emerald-100 text-emerald-700',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jelajahi koleksi dan informasi perpustakaan NexaLib.">
    <title>Beranda | Perpustakaan NexaLib</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-indigo-100 selection:text-indigo-900">
    <header class="sticky top-0 z-20 border-b border-slate-200/80 bg-white/95 shadow-sm shadow-slate-900/[0.02] backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3.5 sm:px-8">
            <a href="#beranda" class="flex items-center gap-3" aria-label="Perpustakaan NexaLib, beranda">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-700 text-lg font-bold text-white shadow-md shadow-indigo-200">N</span>
                <span>
                    <span class="block text-base font-bold tracking-tight text-slate-900">NexaLib</span>
                    <span class="mt-0.5 block text-[11px] font-medium uppercase tracking-[0.16em] text-slate-400">Perpustakaan</span>
                </span>
            </a>
            <nav aria-label="Menu utama" class="hidden items-center gap-8 md:flex">
                <a href="#beranda" class="text-sm font-semibold text-indigo-700 transition">Beranda</a>
                <a href="#koleksi" class="text-sm font-medium text-slate-600 transition hover:text-indigo-700">Koleksi Buku</a>
                <a href="#pengumuman" class="text-sm font-medium text-slate-600 transition hover:text-indigo-700">Pengumuman</a>
                <a href="login.php" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                    Masuk
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </a>
            </nav>
            <a href="login.php" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm md:hidden">Masuk</a>
        </div>
        <nav aria-label="Menu mobile" class="flex gap-2 overflow-x-auto border-t border-slate-100 px-4 py-2.5 md:hidden">
            <a href="#beranda" class="whitespace-nowrap rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700">Beranda</a>
            <a href="#koleksi" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Koleksi Buku</a>
            <a href="#pengumuman" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Pengumuman</a>
        </nav>
    </header>

    <main>
        <section id="beranda" class="scroll-mt-28 px-4 pb-10 pt-7 sm:px-8 sm:pb-16 sm:pt-12">
            <div class="relative mx-auto grid max-w-7xl items-center gap-10 overflow-hidden rounded-[2rem] bg-gradient-to-br from-indigo-800 via-indigo-700 to-violet-700 px-6 py-10 text-white shadow-2xl shadow-indigo-200/70 sm:px-12 sm:py-14 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="pointer-events-none absolute -right-24 -top-32 h-96 w-96 rounded-full border-[48px] border-white/[0.04]"></div>
                <div class="pointer-events-none absolute -bottom-36 left-[38%] h-72 w-72 rounded-full bg-violet-400/10 blur-2xl"></div>
                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-indigo-50 ring-1 ring-inset ring-white/15">
                        <span class="h-2 w-2 rounded-full bg-emerald-300 shadow-[0_0_10px_rgba(110,231,183,0.8)]"></span>
                        Ruang untuk membaca dan bertumbuh
                    </span>
                    <h1 class="mt-6 max-w-2xl text-4xl font-bold leading-[1.12] tracking-tight sm:text-5xl lg:text-[3.5rem]">
                        Satu buku, <span class="text-indigo-200">banyak kemungkinan.</span>
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-indigo-100 sm:text-lg sm:leading-8">
                        Jelajahi koleksi bacaan pilihan dan dapatkan informasi terbaru dari Perpustakaan NexaLib.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#koleksi" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-indigo-700 shadow-lg shadow-indigo-950/10 transition hover:-translate-y-0.5 hover:bg-indigo-50">
                            Jelajahi koleksi
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                        </a>
                        <a href="#pengumuman" class="inline-flex items-center rounded-xl border border-white/25 px-5 py-3 text-sm font-semibold text-white transition hover:border-white/40 hover:bg-white/10">
                            Lihat pengumuman
                        </a>
                    </div>
                </div>
                <div class="relative flex min-h-[270px] items-center justify-center sm:min-h-[320px]" aria-hidden="true">
                    <div class="absolute h-64 w-64 rounded-full border border-white/10 sm:h-80 sm:w-80"></div>
                    <div class="absolute h-48 w-48 rounded-full border border-white/15 sm:h-64 sm:w-64"></div>
                    <div class="absolute right-[12%] top-[8%] h-12 w-12 rounded-full bg-amber-300/80 blur-[1px]"></div>
                    <div class="absolute left-[8%] top-[12%] h-10 w-10 rounded-xl bg-emerald-300/80 rotate-12"></div>
                    <div class="absolute bottom-[8%] right-[8%] h-12 w-12 rounded-xl bg-violet-300/70 -rotate-12"></div>
                    <div class="relative z-10 flex h-60 w-44 -rotate-6 flex-col justify-between overflow-hidden rounded-2xl border-l-[7px] border-amber-100/70 bg-gradient-to-br from-amber-200 via-orange-300 to-orange-500 p-5 text-orange-950 shadow-2xl shadow-indigo-950/40 transition duration-500 hover:rotate-0 sm:h-72 sm:w-52">
                        <div class="absolute -right-12 -top-10 h-40 w-40 rounded-full border-[18px] border-white/20"></div>
                        <div class="relative">
                            <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path>
                                <path d="M4 5.5v12A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h7"></path>
                            </svg>
                            <p class="mt-7 text-[10px] font-bold uppercase tracking-[0.22em]">Koleksi pilihan</p>
                            <p class="mt-2 text-2xl font-black leading-tight sm:text-3xl">Buka<br>cerita baru</p>
                        </div>
                        <div class="relative flex items-center justify-between border-t border-orange-950/20 pt-3">
                            <span class="text-[10px] font-bold uppercase tracking-widest">NexaLib</span>
                            <span class="text-xs font-semibold">01</span>
                        </div>
                    </div>
                    <div class="absolute bottom-8 left-[12%] z-0 h-52 w-40 rotate-6 rounded-2xl border-l-[6px] border-white/30 bg-gradient-to-br from-emerald-300 to-teal-600 shadow-xl sm:h-60 sm:w-44"></div>
                    <div class="absolute right-[12%] top-8 z-0 h-48 w-36 rotate-12 rounded-2xl border-l-[6px] border-white/30 bg-gradient-to-br from-violet-300 to-fuchsia-600 shadow-xl sm:h-56 sm:w-40"></div>
                </div>
            </div>
        </section>

        <section id="koleksi" class="scroll-mt-24 px-5 py-10 sm:px-8 sm:py-14">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-indigo-600">Jelajahi</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Koleksi Buku</h2>
                        <p class="mt-2 text-slate-500">Jelajahi koleksi buku yang tersedia di perpustakaan.</p>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-600 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        <?= $bookCount; ?> buku terbaru
                    </span>
                </div>

                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <?php if ($bookCount > 0): ?>
                    <?php $bookIndex = 0; ?>
                    <?php while ($book = mysqli_fetch_assoc($books)): ?>
                        <?php
                        $coverStyles = [
                            'from-violet-500 to-indigo-700',
                            'from-emerald-500 to-teal-700',
                            'from-amber-500 to-orange-700',
                        ];
                        $coverStyle = $coverStyles[$bookIndex % count($coverStyles)];
                        $bookIndex++;
                        ?>
                        <article class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/70">
                            <div class="relative flex h-60 items-center justify-center overflow-hidden bg-gradient-to-br <?= $coverStyle; ?> p-6">
                                <?php if (!empty($book['coverbuku'])): ?>
                                    <img src="<?= htmlspecialchars($book['coverbuku'], ENT_QUOTES, 'UTF-8'); ?>"
                                         alt="Cover buku <?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                         loading="lazy"
                                         class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/65 via-transparent to-slate-950/10"></div>
                                    <div class="relative mt-auto w-full text-white drop-shadow">
                                        <span class="block text-[10px] font-bold uppercase tracking-[0.18em]">Koleksi NexaLib</span>
                                        <span class="mt-1 block line-clamp-2 text-lg font-extrabold leading-tight"><?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="absolute -right-10 -top-12 h-48 w-48 rounded-full border-[26px] border-white/10 transition duration-500 group-hover:scale-110"></span>
                                    <div class="relative flex h-48 w-36 -rotate-2 flex-col justify-between overflow-hidden rounded-lg border-l-[5px] border-white/50 bg-white/15 p-4 text-white shadow-2xl backdrop-blur-sm transition duration-300 group-hover:rotate-0 sm:h-52 sm:w-40">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path>
                                            <path d="M4 5.5v12A2.5 2.5 0 0 1 6.5 15H20"></path>
                                        </svg>
                                        <div>
                                            <span class="block text-[9px] font-bold uppercase tracking-[0.18em] text-white/80">Koleksi NexaLib</span>
                                            <span class="mt-2 line-clamp-3 block text-sm font-extrabold leading-tight"><?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                            <span class="mt-1 block text-[10px] text-white/80"><?= htmlspecialchars($book['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-5 sm:p-6">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700"><?= htmlspecialchars($book['jenis'] ?: 'Jenis belum diisi', ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="text-xs text-slate-400">#<?= (int) $book['id']; ?></span>
                                </div>
                                <h3 class="mt-4 line-clamp-2 text-lg font-bold leading-snug text-slate-900"><?= htmlspecialchars($book['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="mt-1 text-sm text-slate-500">Penulis: <?= htmlspecialchars($book['author'] ?: 'Belum diisi', ENT_QUOTES, 'UTF-8'); ?></p>
                                <p class="mt-1 text-sm text-slate-500">Penerbit: <?= htmlspecialchars($book['penerbit'] ?: 'Belum diisi', ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </article>
                    <?php endwhile; ?>
                    <?php else: ?>
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center sm:col-span-2 lg:col-span-3">
                            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-indigo-50 text-indigo-600">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path>
                                    <path d="M4 5.5v12A2.5 2.5 0 0 1 6.5 15H20"></path>
                                </svg>
                            </span>
                            <h3 class="mt-4 font-bold text-slate-900">Koleksi buku belum tersedia</h3>
                            <p class="mt-1 text-sm text-slate-500">Buku yang ditambahkan akan tampil di sini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section id="pengumuman" class="scroll-mt-24 bg-white px-5 py-12 sm:px-8 sm:py-16">
            <div class="mx-auto max-w-7xl">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.16em] text-indigo-600">Kabar terbaru</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Pengumuman</h2>
                    <p class="mt-2 text-slate-500">Informasi penting dari Perpustakaan NexaLib.</p>
                </div>
                <div class="mt-7 grid gap-5 lg:grid-cols-2">
                    <?php foreach ($announcements as $announcement): ?>
                        <article class="group flex gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:border-indigo-200 hover:bg-white hover:shadow-md sm:p-6">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl <?= htmlspecialchars($announcement['color'], ENT_QUOTES, 'UTF-8'); ?>">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M4 11v2a1 1 0 0 0 1 1h2l9 5V5l-9 5H5a1 1 0 0 0-1 1Z"></path>
                                    <path d="M16 9a4 4 0 0 1 0 6M7 14l1.5 5H12l-2-4.2"></path>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600"><?= htmlspecialchars($announcement['date'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <h3 class="mt-1 font-bold text-slate-900 transition group-hover:text-indigo-700"><?= htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="mt-2 text-sm leading-6 text-slate-500"><?= htmlspecialchars($announcement['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="px-5 py-12 sm:px-8">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-5 rounded-3xl border border-indigo-100 bg-gradient-to-r from-indigo-50 to-violet-50 p-6 sm:flex-row sm:items-center sm:p-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-indigo-600">Mulai sekarang</p>
                    <h2 class="text-xl font-bold text-slate-900">Siap menjelajahi koleksi?</h2>
                    <p class="mt-1 text-sm text-slate-600">Masuk untuk mengakses layanan perpustakaan.</p>
                </div>
                <a href="login.php" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-200 transition hover:-translate-y-0.5 hover:bg-indigo-700">
                    Masuk ke akun <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white px-5 py-7 sm:px-8">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 sm:flex-row">
            <a href="#beranda" class="flex items-center gap-2.5">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-600 text-sm font-bold text-white">N</span>
                <span class="text-sm font-bold text-slate-800">Perpustakaan NexaLib</span>
            </a>
            <p class="text-center text-xs text-slate-500">&copy; <?= date('Y'); ?> NexaLib. Contoh tampilan front end statis.</p>
            <a href="login.php" class="text-sm font-semibold text-indigo-700 transition hover:text-indigo-900">Masuk</a>
        </div>
    </footer>
</body>
</html>
<?php
mysqli_free_result($books);
mysqli_close($koneksi);
?>
