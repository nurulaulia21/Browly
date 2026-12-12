<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50 selection:bg-emerald-500 selection:text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Browly - Platform Penyewaan Barang Antar Pengguna')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (function() {
            try {
                if (window.innerWidth >= 768 && localStorage.getItem('browly_sidebar_collapsed') === '1') {
                    document.documentElement.classList.add('sidebar-is-collapsed-init');
                }
            } catch(e) {}
        })();
    </script>

    <style>
        html, body {
            overflow-x: clip;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
    <style>
        /* Sembunyikan ikon mata/hapus bawaan browser (Edge) agar tidak dobel dengan tombol kita */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear { display: none; }


        /* Tombol ☰ hanya untuk layar kecil; di desktop disembunyikan (tidak bergantung pada build Tailwind) */
        @media (min-width: 768px) { #sidebarToggleBtn { display: none !important; } }

        /* Sidebar desktop: mode ciut (hanya ikon) saat tombol panah ditekan */
        #desktopSidebar { transition: width .25s ease; overflow: hidden; }
        #desktopSidebar.collapsed,
        html.sidebar-is-collapsed-init #desktopSidebar { width: 4.75rem; }
        #desktopSidebar.collapsed > div > div.p-5,
        html.sidebar-is-collapsed-init #desktopSidebar > div > div.p-5 {
            flex-direction: column; gap: .75rem; padding: 1rem .5rem;
        }
        #desktopSidebar.collapsed > div > div.p-5 a > div,
        html.sidebar-is-collapsed-init #desktopSidebar > div > div.p-5 a > div { display: none; }
        #desktopSidebar.collapsed .browly-nav-logo,
        html.sidebar-is-collapsed-init #desktopSidebar .browly-nav-logo { width: 2.5rem; height: 2.5rem; }
        #desktopSidebar.collapsed nav,
        html.sidebar-is-collapsed-init #desktopSidebar nav { padding: .75rem .5rem; }
        #desktopSidebar.collapsed nav div.uppercase,
        html.sidebar-is-collapsed-init #desktopSidebar nav div.uppercase { display: none; }
        #desktopSidebar.collapsed nav a,
        #desktopSidebar.collapsed nav button,
        html.sidebar-is-collapsed-init #desktopSidebar nav a,
        html.sidebar-is-collapsed-init #desktopSidebar nav button {
            justify-content: center; gap: 0; padding-left: 0; padding-right: 0;
        }
        #desktopSidebar.collapsed nav a span,
        #desktopSidebar.collapsed nav button span,
        html.sidebar-is-collapsed-init #desktopSidebar nav a span,
        html.sidebar-is-collapsed-init #desktopSidebar nav button span { display: none; }
        #desktopSidebar.collapsed > div > div.p-4,
        html.sidebar-is-collapsed-init #desktopSidebar > div > div.p-4 { padding: .75rem .5rem; }
        #desktopSidebar.collapsed > div > div.p-4 > div,
        html.sidebar-is-collapsed-init #desktopSidebar > div > div.p-4 > div { justify-content: center; }
        #desktopSidebar.collapsed > div > div.p-4 a > div.min-w-0,
        #desktopSidebar.collapsed > div > div.p-4 form,
        #desktopSidebar.collapsed > div > div.p-4 .space-y-2,
        html.sidebar-is-collapsed-init #desktopSidebar > div > div.p-4 a > div.min-w-0,
        html.sidebar-is-collapsed-init #desktopSidebar > div > div.p-4 form,
        html.sidebar-is-collapsed-init #desktopSidebar > div > div.p-4 .space-y-2 { display: none; }



        /* Kolom pencarian dengan ikon kaca pembesar: teks tidak lagi menimpa ikon (berlaku untuk semua halaman) */
        .relative:has(> [data-lucide="search"].absolute) > input,
        .relative:has(> svg.lucide-search.absolute) > input { padding-left: 2.5rem !important; }
        .relative > [data-lucide="search"].absolute,
        .relative > svg.lucide-search.absolute {
            top: 50%; left: .85rem; translate: none; transform: translateY(-50%); pointer-events: none;
        }


        /* Dua kolom kiri-kanan dengan scroll terpisah (layar lebar): tiap kolom punya scroll sendiri */
        @media (min-width: 1024px) {
            .split-scroll { align-items: start; }
            .split-scroll > .split-col {
                position: sticky; top: 5.5rem;
                max-height: calc(100vh - 6.5rem);
                overflow-y: auto; overscroll-behavior: auto;
                padding: .25rem .5rem .75rem .25rem; margin: -.25rem -.5rem -.75rem -.25rem;
                scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;
            }
            .split-scroll > .split-col .sticky { position: static !important; }
            .split-scroll > .split-col::-webkit-scrollbar { width: 6px; }
            .split-scroll > .split-col::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
            .split-scroll > .split-col::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        }

        /* Dialog konfirmasi & notifikasi kecil (pengganti pop up bawaan browser) */
        .bw-overlay { position: fixed; inset: 0; z-index: 9999; display: flex; align-items: center; justify-content: center; padding: 1rem;
            background: rgba(15, 23, 42, .45); backdrop-filter: blur(2px); opacity: 0; transition: opacity .18s ease; }
        .bw-overlay.show { opacity: 1; }
        .bw-dialog { width: 100%; max-width: 21rem; background: #fff; border-radius: 1.5rem; padding: 1.5rem 1.5rem 1.25rem; text-align: center;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, .35); border: 1px solid rgba(226, 232, 240, .9);
            transform: translateY(8px) scale(.96); transition: transform .2s cubic-bezier(.2, .9, .3, 1.2); }
        .bw-overlay.show .bw-dialog { transform: translateY(0) scale(1); }
        .bw-icon { width: 3rem; height: 3rem; border-radius: 9999px; margin: 0 auto .85rem; display: flex; align-items: center; justify-content: center; }
        .bw-icon.ok { background: #d1fae5; color: #059669; }
        .bw-icon.danger { background: #ffe4e6; color: #e11d48; }
        .bw-title { font-size: .95rem; font-weight: 800; color: #0f172a; }
        .bw-msg { font-size: .8rem; color: #64748b; margin-top: .35rem; line-height: 1.55; word-break: break-word; }
        .bw-actions { display: flex; gap: .6rem; margin-top: 1.15rem; }
        .bw-btn { flex: 1; padding: .7rem 1rem; border-radius: .9rem; font-size: .75rem; font-weight: 800; cursor: pointer; border: 0; transition: background .15s ease, transform .1s ease; }
        .bw-btn:active { transform: scale(.97); }
        .bw-btn.cancel { background: #f1f5f9; color: #475569; }
        .bw-btn.cancel:hover { background: #e2e8f0; }
        .bw-btn.confirm { color: #fff; background: linear-gradient(90deg, #059669, #0d9488); box-shadow: 0 6px 14px rgba(5, 150, 105, .25); }
        .bw-btn.confirm:hover { background: linear-gradient(90deg, #10b981, #14b8a6); }
        .bw-btn.confirm.danger { background: linear-gradient(90deg, #e11d48, #f43f5e); box-shadow: 0 6px 14px rgba(225, 29, 72, .25); }
        .bw-btn:focus-visible { outline: 2px solid #34d399; outline-offset: 2px; }
        #bwToasts { position: fixed; top: 1rem; left: 50%; transform: translateX(-50%); z-index: 10000; display: flex; flex-direction: column; gap: .5rem; align-items: center; width: calc(100% - 2rem); max-width: 24rem; pointer-events: none; }
        .bw-toast { pointer-events: auto; display: flex; align-items: flex-start; gap: .6rem; width: 100%; background: #fff; border-radius: 1rem; padding: .75rem .9rem;
            border: 1px solid #e2e8f0; box-shadow: 0 12px 28px -8px rgba(15, 23, 42, .25); font-size: .78rem; font-weight: 600; color: #334155; line-height: 1.45;
            opacity: 0; transform: translateY(-8px); transition: opacity .2s ease, transform .2s ease; }
        .bw-toast.show { opacity: 1; transform: translateY(0); }
        .bw-toast .dot { width: 1.5rem; height: 1.5rem; border-radius: 9999px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .bw-toast.warning .dot { background: #fef3c7; color: #d97706; }
        .bw-toast.error .dot { background: #ffe4e6; color: #e11d48; }
        .bw-toast.success .dot { background: #d1fae5; color: #059669; }

        /* Efek gerak logo Browly */
        @keyframes browly-float {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50%      { transform: translateY(-8px) rotate(2deg); }
        }
        @keyframes browly-glow {
            0%, 100% { opacity: .35; transform: scale(.9); }
            50%      { opacity: .75; transform: scale(1.15); }
        }
        @keyframes browly-wiggle {
            0%, 100% { transform: rotate(0) scale(1.08); }
            25%      { transform: rotate(-8deg) scale(1.12); }
            75%      { transform: rotate(8deg) scale(1.12); }
        }
        .browly-float { animation: browly-float 3.6s ease-in-out infinite; }
        .browly-glow  { animation: browly-glow 3.6s ease-in-out infinite; }
        .browly-nav-logo { transition: transform .2s ease; }
        .group:hover .browly-nav-logo { animation: browly-wiggle .6s ease-in-out; }
        @media (prefers-reduced-motion: reduce) {
            .browly-float, .browly-glow, .group:hover .browly-nav-logo { animation: none; }
        }
    


        /* Select dengan ikon panah buatan sendiri: sembunyikan panah bawaan browser agar tidak tampil ganda */
        .relative:has(> select):has(> .pointer-events-none [data-lucide="chevron-down"], > .pointer-events-none svg.lucide-chevron-down, > [data-lucide="chevron-down"].absolute, > svg.lucide-chevron-down.absolute) > select {
            -webkit-appearance: none; appearance: none; padding-right: 2.25rem;
        }

        /* ===== Perbaikan tampilan HP ===== */
        /* Bayangan menu samping yang sedang tertutup tidak boleh bocor di tepi kiri layar */
        #mobileSidebar.-translate-x-full { box-shadow: none; }
        /* Tab/pil yang bisa digeser: teks tidak terpotong jadi dua baris */
        .scroll-hint > a, .scroll-hint > button { white-space: nowrap; flex-shrink: 0; }
        @media (max-width: 767.98px) {
            html, body { max-width: 100%; overflow-x: clip; }
            img, svg, video, canvas { max-width: 100%; }
            h1, h2, h3 { overflow-wrap: anywhere; }
            /* Kartu terakhir yang sendirian pada grid 2 kolom dibuat selebar penuh */
            .grid.grid-cols-2 > :last-child:nth-child(odd) { grid-column: 1 / -1; }
            /* Kolom isian 16px agar iPhone tidak otomatis memperbesar halaman saat mengetik */
            input:not([type="checkbox"]):not([type="radio"]):not([type="range"]), select, textarea { font-size: 16px; }
            /* Tinggi ruang chat mengikuti tinggi layar HP yang sebenarnya (bilah alamat browser ikut dihitung) */
            .chat-room-box { height: calc(100dvh - 8.5rem) !important; min-height: 26rem; }
        }

        /* Filter katalog yang bisa dilipat (hanya layar kecil) */
        .filter-toggle { display: none; }
        @media (max-width: 1023.98px) {
            .filter-toggle { display: flex; margin-bottom: .75rem; }
            .filter-collapsible.is-closed { display: none; }
        }

        /* Petunjuk "masih bisa digeser": sisi kanan memudar selama masih ada isi tersembunyi */
        .scroll-hint { scrollbar-width: thin; }
        .scroll-hint.has-more {
            -webkit-mask-image: linear-gradient(to right, #000 calc(100% - 44px), transparent);
            mask-image: linear-gradient(to right, #000 calc(100% - 44px), transparent);
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen text-slate-800 antialiased bg-slate-50/70">
    <!-- sidebar-v2 -->
    <div class="min-h-screen flex flex-col md:flex-row">

        {{-- Desktop Left Sidebar (Menu Samping Kiri - Tetap Diam / Sticky saat halaman discroll) --}}
        <aside id="desktopSidebar" class="hidden md:flex md:w-64 lg:w-72 shrink-0 bg-white border-r border-slate-200/90 h-screen sticky top-0 flex-col justify-between z-30 shadow-xs">
            @include('layouts.partials.sidebar-content', ['isMobile' => false])
        </aside>

        {{-- Mobile Sidebar Drawer & Backdrop --}}
        <div id="mobileSidebarBackdrop" onclick="toggleSidebar()" class="hidden md:hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-xs transition-opacity"></div>
        <aside id="mobileSidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 flex flex-col justify-between -translate-x-full md:hidden transition-transform duration-300 ease-in-out shadow-2xl">
            @include('layouts.partials.sidebar-content', ['isMobile' => true])
        </aside>

        {{-- Right Side Area: Content & Footer --}}
        <div class="flex-1 min-w-0 flex flex-col min-h-screen">
            {{-- Top Bar with Hamburger Menu (☰ - Tetap Diam / Sticky saat halaman discroll) --}}
            <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 px-4 sm:px-6 py-2.5 flex items-center justify-between shadow-2xs">
                <div class="flex items-center gap-3">
                    <button type="button" id="sidebarToggleBtn" onclick="toggleSidebar()"
                            class="md:hidden p-2 rounded-xl text-slate-700 hover:text-emerald-700 hover:bg-emerald-50 border border-slate-200/90 hover:border-emerald-300 transition cursor-pointer flex items-center justify-center shadow-2xs group"
                            title="Buka / Sembunyikan Menu Sidebar (☰)" aria-label="Toggle Menu">
                        <i data-lucide="menu" class="w-5 h-5 text-slate-700 group-hover:text-emerald-600 transition"></i>
                    </button>

                    <a href="{{ route('home') }}" id="topbarBrand" class="flex items-center gap-2 group">
                        <img src="{{ asset('images/logo.png') }}" alt="Browly" class="w-8 h-8 object-contain">
                        <span class="text-base font-black tracking-tight text-blue-600 group-hover:text-blue-700 transition">Browly</span>
                    </a>
                </div>

                <div class="flex items-center gap-2.5">
                    @auth
                        @php
                            $activeMode = request()->routeIs('pemilik.*') ? 'pemilik'
                                : (request()->routeIs('penyewa.*') ? 'penyewa' : (auth()->check() ? session('mode') : null));
                        @endphp
                        @if(auth()->user()->isPengguna())
                            <a href="{{ route('mode.pilih') }}" title="Ganti mode Penyewa / Pemilik"
                               class="px-3 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5 {{ request()->routeIs('pemilik.*') ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                                <i data-lucide="arrow-left-right" class="w-3.5 h-3.5"></i>
                                <span class="hidden sm:inline">Mode:</span>
                                <span class="capitalize">{{ $activeMode ?? 'Pengguna' }}</span>
                            </a>
                        @endif

                        <a href="{{ route('profile.show') }}" class="flex items-center gap-2 p-1 rounded-xl hover:bg-slate-100 transition" title="Profil Saya">
                            @if(auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" alt="Foto profil" class="w-7 h-7 rounded-full object-cover ring-1 ring-slate-200">
                            @else
                                <div class="w-7 h-7 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                </div>
                            @endif
                            <span class="text-xs font-bold text-slate-700 hidden md:inline">{{ auth()->user()->name }}</span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" title="Keluar dari akun"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-xs font-bold text-rose-600 hover:text-white bg-rose-50 hover:bg-rose-600 border border-rose-200/80 transition cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" x2="9" y1="12" y2="12"/>
                                </svg>
                                <span class="hidden sm:inline">Keluar</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 text-xs font-bold text-slate-700 hover:text-emerald-600 rounded-xl hover:bg-slate-100 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-3.5 py-1.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-xs transition">
                            Daftar
                        </a>
                    @endauth
                </div>
            </header>

            <!-- Flash Notifications -->
            <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                @if(session('success'))
                    <div class="flash-toast flex items-center justify-between gap-3 p-4 mb-3 text-sm rounded-2xl bg-emerald-50/95 text-emerald-900 border border-emerald-200/90 shadow-sm shadow-emerald-500/10 backdrop-blur-xs transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                            </div>
                            <div class="font-bold text-xs sm:text-sm">{{ session('success') }}</div>
                        </div>
                        <button type="button" onclick="dismissToast(this)" class="p-1 rounded-lg text-emerald-600 hover:text-emerald-900 hover:bg-emerald-100/70 transition cursor-pointer" title="Tutup">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flash-toast flex items-center justify-between gap-3 p-4 mb-3 text-sm rounded-2xl bg-rose-50/95 text-rose-900 border border-rose-200/90 shadow-sm shadow-rose-500/10 backdrop-blur-xs transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            </div>
                            <div class="font-bold text-xs sm:text-sm">{{ session('error') }}</div>
                        </div>
                        <button type="button" onclick="dismissToast(this)" class="p-1 rounded-lg text-rose-600 hover:text-rose-900 hover:bg-rose-100/70 transition cursor-pointer" title="Tutup">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="flash-toast flex items-center justify-between gap-3 p-4 mb-3 text-sm rounded-2xl bg-sky-50/95 text-sky-900 border border-sky-200/90 shadow-sm shadow-sky-500/10 backdrop-blur-xs transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                                <i data-lucide="info" class="w-4 h-4"></i>
                            </div>
                            <div class="font-bold text-xs sm:text-sm">{{ session('info') }}</div>
                        </div>
                        <button type="button" onclick="dismissToast(this)" class="p-1 rounded-lg text-sky-600 hover:text-sky-900 hover:bg-sky-100/70 transition cursor-pointer" title="Tutup">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flash-toast flex items-start justify-between gap-3 p-4 mb-3 text-sm rounded-2xl bg-amber-50/95 text-amber-900 border border-amber-200/90 shadow-sm shadow-amber-500/10 backdrop-blur-xs transition-all">
                        <div>
                            <div class="font-bold flex items-center gap-2 mb-1.5 text-xs sm:text-sm">
                                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                                Terdapat beberapa kesalahan:
                            </div>
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-amber-800">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" onclick="dismissToast(this)" class="p-1 rounded-lg text-amber-600 hover:text-amber-900 hover:bg-amber-100/70 transition cursor-pointer" title="Tutup">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif
            </div>

            <!-- Main Content Area -->
            <main class="flex-grow">
                @include('layouts.partials.back-button')
                @yield('content')
            </main>


        </div>
    </div>

    <script>
        // Inisialisasi awal icon Lucide
        if (window.lucide) {
            lucide.createIcons();
        }

        // Ikon panah berganti sesuai kondisi sidebar + tooltip nama menu saat mode ikon
        function syncSidebarCollapseUI() {
            const sb = document.getElementById('desktopSidebar');
            if (!sb) return;
            const collapsed = sb.classList.contains('collapsed');

            sb.querySelectorAll('.sidebar-collapse-btn').forEach(btn => {
                btn.title = collapsed ? 'Perluas Sidebar' : 'Sembunyikan Sidebar';
                btn.setAttribute('aria-label', btn.title);
                btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                btn.innerHTML = '<i data-lucide="' + (collapsed ? 'panel-left-open' : 'panel-left-close') + '" class="w-5 h-5"></i>';
            });

            sb.querySelectorAll('nav a, nav button').forEach(el => {
                if (!el.dataset.sbTitle) {
                    const label = el.querySelector('span')?.textContent.trim();
                    if (label) el.dataset.sbTitle = label;
                }
                if (el.dataset.sbTitle) {
                    if (collapsed) el.title = el.dataset.sbTitle; else el.removeAttribute('title');
                }
            });

            if (window.lucide) lucide.createIcons();
        }

        // Fungsi Toggle Sidebar (Desktop Collapsible & Mobile Slide-out Drawer)
        function toggleSidebar() {
            const isDesktop = window.innerWidth >= 768;

            if (isDesktop) {
                const desktopSidebar = document.getElementById('desktopSidebar');
                if (!desktopSidebar) return;

                const isNowCollapsed = desktopSidebar.classList.toggle('collapsed');
                document.body.classList.toggle('sidebar-is-collapsed', isNowCollapsed);

                try {
                    localStorage.setItem('browly_sidebar_collapsed', isNowCollapsed ? '1' : '0');
                } catch (e) {}
                syncSidebarCollapseUI();
            } else {
                const mobileSidebar = document.getElementById('mobileSidebar');
                const backdrop = document.getElementById('mobileSidebarBackdrop');
                if (!mobileSidebar || !backdrop) return;

                const isClosed = mobileSidebar.classList.contains('-translate-x-full');
                if (isClosed) {
                    mobileSidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                } else {
                    mobileSidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }
            }

            if (window.lucide) {
                lucide.createIcons();
            }
        }

        // Kompatibilitas alias untuk fungsi toggle
        window.toggleSidebar = toggleSidebar;
        window.toggleMobileSidebar = toggleSidebar;

        // Pulihkan preferensi sidebar yang tersimpan di localStorage saat reload
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth >= 768) {
                try {
                    const savedCollapsed = localStorage.getItem('browly_sidebar_collapsed') === '1';
                    const desktopSidebar = document.getElementById('desktopSidebar');
                    if (desktopSidebar && savedCollapsed) {
                        desktopSidebar.classList.add('collapsed');
                        document.body.classList.add('sidebar-is-collapsed');
                    }
                } catch (e) {}
            }
            if (document.documentElement.classList.contains('sidebar-is-collapsed-init')) {
                document.documentElement.classList.remove('sidebar-is-collapsed-init');
            }
            syncSidebarCollapseUI();

            if (window.lucide) {
                lucide.createIcons();
            }
        });

        // Tutup mobile drawer jika window diperlebar ke ukuran desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                const mobileSidebar = document.getElementById('mobileSidebar');
                const backdrop = document.getElementById('mobileSidebarBackdrop');
                if (mobileSidebar && !mobileSidebar.classList.contains('-translate-x-full')) {
                    mobileSidebar.classList.add('-translate-x-full');
                    if (backdrop) backdrop.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }
            }
        });

        // Auto-dismiss notification toasts after 3.2 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.flash-toast');
            toasts.forEach(toast => {
                setTimeout(() => {
                    dismissToastElement(toast);
                }, 3200);
            });
        });

        function dismissToast(btn) {
            const toast = btn.closest('.flash-toast');
            if (toast) {
                dismissToastElement(toast);
            }
        }

        function dismissToastElement(toast) {
            toast.style.transition = 'opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1), transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), max-height 0.4s ease, margin 0.4s ease, padding 0.4s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                toast.style.maxHeight = '0';
                toast.style.marginTop = '0';
                toast.style.marginBottom = '0';
                toast.style.paddingTop = '0';
                toast.style.paddingBottom = '0';
                toast.style.overflow = 'hidden';
                setTimeout(() => toast.remove(), 400);
            }, 200);
        }
    </script>
    <script>
        // Tombol lihat / sembunyikan password untuk semua kolom password
        document.addEventListener('DOMContentLoaded', function () {
            var EYE = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
            var EYE_OFF = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>';

            document.querySelectorAll('input[type="password"]').forEach(function (input) {
                var wrap = document.createElement('div');
                wrap.style.position = 'relative';
                input.parentNode.insertBefore(wrap, input);
                wrap.appendChild(input);
                input.style.paddingRight = '2.75rem';

                var btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('aria-label', 'Tampilkan password');
                btn.setAttribute('title', 'Tampilkan / sembunyikan password');
                btn.style.cssText = 'position:absolute;top:0;bottom:0;right:0;padding:0 .8rem;display:flex;align-items:center;background:none;border:0;color:#94a3b8;cursor:pointer;';
                btn.innerHTML = EYE;
                btn.addEventListener('mouseenter', function () { btn.style.color = '#059669'; });
                btn.addEventListener('mouseleave', function () { btn.style.color = '#94a3b8'; });
                btn.addEventListener('click', function () {
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.innerHTML = show ? EYE_OFF : EYE;
                    btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                });
                wrap.appendChild(btn);
            });
        });
    </script>
    <script>
        // Tandai area yang masih bisa digeser ke kanan (tab dan tabel di layar kecil)
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.scroll-hint').forEach(function (el) {
                function perbarui() {
                    el.classList.toggle('has-more', el.scrollWidth - el.clientWidth - el.scrollLeft > 6);
                }
                el.addEventListener('scroll', perbarui, { passive: true });
                window.addEventListener('resize', perbarui);
                perbarui();
            });
        });
    </script>
    <script>
    // Pengganti alert() dan confirm() bawaan browser: notifikasi kecil & dialog konfirmasi yang lebih rapi
    (function () {
        const ICON = {
            ok: '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>',
            danger: '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
            warning: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4"/><path d="M12 17h.01"/><circle cx="12" cy="12" r="10"/></svg>',
            success: '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>'
        };

        // ---------- Toast (pengganti alert) ----------
        window.showToast = function (message, type) {
            type = ICON[type] && type !== 'ok' && type !== 'danger' ? type : 'warning';
            let root = document.getElementById('bwToasts');
            if (!root) { root = document.createElement('div'); root.id = 'bwToasts'; document.body.appendChild(root); }
            const t = document.createElement('div');
            t.className = 'bw-toast ' + type;
            t.setAttribute('role', 'status');
            t.innerHTML = '<span class="dot">' + ICON[type] + '</span><span class="txt"></span>';
            t.querySelector('.txt').textContent = String(message);
            root.appendChild(t);
            requestAnimationFrame(() => t.classList.add('show'));
            const close = () => { t.classList.remove('show'); setTimeout(() => t.remove(), 220); };
            t.addEventListener('click', close);
            setTimeout(close, 4500);
        };
        window.alert = function (message) { window.showToast(message, 'warning'); };

        // ---------- Dialog konfirmasi ----------
        let overlay = null, onOk = null, lastFocus = null;

        function closeDialog() {
            if (!overlay) return;
            const o = overlay; overlay = null; onOk = null;
            o.classList.remove('show');
            document.body.style.overflow = '';
            setTimeout(() => o.remove(), 200);
            if (lastFocus && lastFocus.focus) { try { lastFocus.focus(); } catch (e) {} }
        }

        window.bwConfirm = function (message, callback) {
            if (overlay) closeDialog();
            lastFocus = document.activeElement;
            onOk = callback;

            const danger = /hapus|tolak|batalkan|nonaktif|blokir|ubah status/i.test(message);
            const okLabel = /hapus/i.test(message) ? 'Ya, Hapus' : (/tolak/i.test(message) ? 'Ya, Tolak' : 'Ya, Lanjutkan');

            overlay = document.createElement('div');
            overlay.className = 'bw-overlay';
            overlay.innerHTML =
                '<div class="bw-dialog" role="alertdialog" aria-modal="true" aria-labelledby="bwTitle" aria-describedby="bwMsg">' +
                    '<div class="bw-icon ' + (danger ? 'danger' : 'ok') + '">' + (danger ? ICON.danger : ICON.ok) + '</div>' +
                    '<div class="bw-title" id="bwTitle">' + (danger ? 'Perhatian' : 'Konfirmasi') + '</div>' +
                    '<div class="bw-msg" id="bwMsg"></div>' +
                    '<div class="bw-actions">' +
                        '<button type="button" class="bw-btn cancel">Batal</button>' +
                        '<button type="button" class="bw-btn confirm' + (danger ? ' danger' : '') + '">' + okLabel + '</button>' +
                    '</div>' +
                '</div>';
            overlay.querySelector('#bwMsg').textContent = message;
            document.body.appendChild(overlay);
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(() => overlay && overlay.classList.add('show'));

            overlay.addEventListener('click', e => { if (e.target === overlay) closeDialog(); });
            overlay.querySelector('.cancel').addEventListener('click', closeDialog);
            overlay.querySelector('.confirm').addEventListener('click', function () {
                const cb = onOk; closeDialog(); if (cb) cb();
            });
            setTimeout(() => overlay && overlay.querySelector('.confirm').focus(), 30);
        };

        document.addEventListener('keydown', function (e) {
            if (!overlay) return;
            if (e.key === 'Escape') { e.preventDefault(); closeDialog(); }
            if (e.key === 'Tab') {                       // fokus tetap di dalam dialog
                const btns = overlay.querySelectorAll('.bw-btn');
                const i = Array.prototype.indexOf.call(btns, document.activeElement);
                e.preventDefault();
                btns[(i + (e.shiftKey ? -1 : 1) + btns.length) % btns.length].focus();
            }
        });

        // ---------- Ubah onclick/onsubmit="return confirm('...')" menjadi dialog di atas ----------
        const RE = /return\s+confirm\(\s*(['"])([\s\S]*?)\1\s*\)/;
        function adopt(el) {
            ['onclick', 'onsubmit'].forEach(attr => {
                const code = el.getAttribute && el.getAttribute(attr);
                const m = code && RE.exec(code);
                if (m) { el.dataset.confirm = m[2]; el.removeAttribute(attr); }
            });
        }
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[onclick*="confirm("], [onsubmit*="confirm("]').forEach(adopt);
        });

        document.addEventListener('click', function (e) {
            const el = e.target.closest('button, input[type="submit"], a, [data-confirm]');
            if (!el) return;
            adopt(el);
            const msg = el.dataset.confirm;
            if (!msg) return;
            if (el.dataset.confirmed === '1') { delete el.dataset.confirmed; return; }

            e.preventDefault();
            e.stopPropagation();
            const form = el.form;
            const isSubmit = form && (el.type === 'submit');
            if (isSubmit && !form.checkValidity()) { form.reportValidity(); return; }   // isian wajib dicek dulu

            window.bwConfirm(msg, function () {
                if (isSubmit) { el.dataset.confirmed = '1'; form.requestSubmit(el); delete el.dataset.confirmed; }
                else if (el.tagName === 'A' && el.href) { window.location.href = el.href; }
                else { el.dataset.confirmed = '1'; el.click(); }
            });
        }, true);

        document.addEventListener('submit', function (e) {
            const form = e.target;
            adopt(form);
            const msg = form.dataset && form.dataset.confirm;
            if (!msg) return;
            if (form.dataset.confirmed === '1') { delete form.dataset.confirmed; return; }

            e.preventDefault();
            e.stopImmediatePropagation();
            const submitter = e.submitter || undefined;
            window.bwConfirm(msg, function () {
                form.dataset.confirmed = '1';
                form.requestSubmit(submitter);
            });
        }, true);
    })();
    </script>
    <script>
    // Tombol "Kembali" (berikon panah kiri) selalu membawa pengguna ke halaman yang dikunjungi sebelumnya,
    // bukan ke beranda. Bila tidak ada riwayat (halaman dibuka langsung), tautan aslinya dipakai.
    (function () {
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            const a = e.target.closest && e.target.closest('a');
            if (!a || a.target === '_blank') return;
            if (!a.querySelector('[data-lucide="arrow-left"], svg.lucide-arrow-left')) return;
            if (!/^\s*Kembali/i.test(a.textContent)) return;

            let dariSitusSama = false;
            try { dariSitusSama = !!document.referrer && new URL(document.referrer).origin === location.origin; } catch (err) {}
            if (dariSitusSama && history.length > 1) {
                e.preventDefault();
                history.back();
            }
        }, true);
    })();
    </script>
    <script>
    // Halaman dua kolom: roda mouse di mana pun (termasuk celah antar kolom) menggulir kolom terdekat,
    // dan bila kolom sudah di ujung, gulir diteruskan ke halaman.
    (function () {
        document.addEventListener('wheel', function (e) {
            if (e.ctrlKey || window.innerWidth < 1024) return;
            const wrap = document.querySelector('.split-scroll');
            if (!wrap) return;
            if (e.target.closest && e.target.closest('.split-col, textarea, select, [role="listbox"], #bwToasts, .bw-overlay')) return;

            const r = wrap.getBoundingClientRect();
            if (e.clientY < r.top - 120 || e.clientY > r.bottom + 120) return;
            const cols = [...wrap.querySelectorAll(':scope > .split-col')];
            if (!cols.length) return;
            let best = null, dist = Infinity;
            cols.forEach(c => {
                const cr = c.getBoundingClientRect();
                const d = e.clientX < cr.left ? cr.left - e.clientX : (e.clientX > cr.right ? e.clientX - cr.right : 0);
                if (d < dist) { dist = d; best = c; }
            });
            if (!best) return;
            const atTop = best.scrollTop <= 0, atBottom = best.scrollTop + best.clientHeight >= best.scrollHeight - 1;
            if ((e.deltaY < 0 && atTop) || (e.deltaY > 0 && atBottom)) return;   // sudah di ujung: biarkan halaman bergulir
            best.scrollTop += e.deltaY;
            e.preventDefault();
        }, { passive: false });
    })();
    </script>
    @auth
    <script>
    // Badge angka pesan chat masuk: diperbarui otomatis tanpa reload halaman
    (function () {
        if (!document.querySelector('[data-chat-badge-code]')) return;
        const URL_UNREAD = @json(route('chat.unread'));
        async function refreshChatBadges() {
            if (document.hidden) return;
            try {
                const res = await fetch(URL_UNREAD, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                document.querySelectorAll('[data-chat-badge-code]').forEach(el => {
                    const n = (data.counts && data.counts[el.dataset.chatBadgeCode]) || 0;
                    el.textContent = n > 99 ? '99+' : n;
                    el.style.display = n > 0 ? 'flex' : 'none';
                });
            } catch (e) { /* abaikan, coba lagi pada putaran berikutnya */ }
        }
        setInterval(refreshChatBadges, 8000);
        document.addEventListener('visibilitychange', refreshChatBadges);
    })();
    </script>
    @endauth
    @stack('scripts')
</body>
</html>