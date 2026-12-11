<aside class="h-fit rounded-2xl border border-slate-200 bg-white p-3 shadow-sm lg:sticky lg:top-24">
    <div class="px-3 pb-3 pt-2">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Workspace</p>
        <p class="mt-1 text-sm font-semibold text-slate-800">Navigasi utama</p>
    </div>
    <nav class="space-y-1.5">
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8'); ?>dashboard.php"
           class="<?= $activeMenu === 'dashboard' ? 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-100' : 'text-slate-600 hover:bg-slate-50'; ?> group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition">
            <svg class="<?= $activeMenu === 'dashboard' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600'; ?> h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <rect x="3" y="3" width="7" height="8" rx="1.5"></rect>
                <rect x="14" y="3" width="7" height="5" rx="1.5"></rect>
                <rect x="14" y="12" width="7" height="9" rx="1.5"></rect>
                <rect x="3" y="15" width="7" height="6" rx="1.5"></rect>
            </svg>
            <span>Dashboard</span>
        </a>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8'); ?>user/data_user.php"
           class="<?= $activeMenu === 'users' ? 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-100' : 'text-slate-600 hover:bg-slate-50'; ?> group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition">
            <svg class="<?= $activeMenu === 'users' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600'; ?> h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="10" cy="7" r="4"></circle>
                <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <span>Data Pengguna</span>
        </a>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8'); ?>buku/buku.php"
           class="<?= $activeMenu === 'books' ? 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-100' : 'text-slate-600 hover:bg-slate-50'; ?> group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition">
            <svg class="<?= $activeMenu === 'books' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600'; ?> h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"></path>
                <path d="M4 5.5v12A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h7"></path>
            </svg>
            <span>Data Buku</span>
        </a>
        <a href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8'); ?>peminjaman/peminjaman.php"
           class="<?= $activeMenu === 'loans' ? 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-100' : 'text-slate-600 hover:bg-slate-50'; ?> group flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition">
            <svg class="<?= $activeMenu === 'loans' ? 'text-indigo-600' : 'text-slate-400 group-hover:text-slate-600'; ?> h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M17 3l4 4-4 4M3 7h18M7 21l-4-4 4-4m14 4H3"></path>
            </svg>
            <span>Data Peminjaman</span>
        </a>
    </nav>
    <div class="mt-5 rounded-xl bg-slate-50 px-3 py-3">
        <p class="text-xs font-semibold text-slate-700">Tips</p>
        <p class="mt-1 text-xs leading-5 text-slate-500">Pilih menu untuk mulai mengelola data.</p>
    </div>
</aside>
