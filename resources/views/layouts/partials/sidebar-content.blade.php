@php
    $activeMode = request()->routeIs('pemilik.*') ? 'pemilik'
        : (request()->routeIs('penyewa.*') ? 'penyewa' : (auth()->check() ? session('mode') : null));
    $isMobile = $isMobile ?? false;
@endphp

<div class="flex flex-col h-full justify-between">
    {{-- Header: Logo & Brand (Terkunci di Atas Sidebar) --}}
    <div class="shrink-0 p-5 border-b border-slate-100 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('images/logo.png') }}" alt="Browly" class="browly-nav-logo w-12 h-12 object-contain group-hover:scale-105 transition-transform duration-200 shrink-0">
            <div class="min-w-0">
                <span class="text-xl font-black tracking-tight text-blue-600 group-hover:text-blue-700 transition block">Browly</span>
                <span class="text-[9px] uppercase font-bold tracking-wider text-slate-400 block truncate">Platform Sewa Lokal</span>
            </div>
        </a>

        <button type="button" onclick="toggleSidebar()" class="{{ $isMobile ? '' : 'sidebar-collapse-btn ' }}p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer shrink-0" title="{{ $isMobile ? 'Tutup Menu' : 'Sembunyikan Sidebar' }}" aria-label="Toggle Sidebar">
            <i data-lucide="{{ $isMobile ? 'x' : 'panel-left-close' }}" class="w-5 h-5"></i>
        </button>
    </div>

    {{-- Navigasi Menu Utama (Bisa discroll mandiri jika menu melebihi tinggi layar) --}}
    <nav class="flex-1 min-h-0 p-4 space-y-1 overflow-y-auto">
        <div class="px-3.5 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
            Menu Utama
        </div>

            {{-- Beranda --}}
            <a href="{{ route('home') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                <i data-lucide="home" class="w-4 h-4 {{ request()->routeIs('home') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                <span>Beranda</span>
            </a>

            {{-- Katalog Barang --}}
            <a href="{{ route('barangs.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('barangs.*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                <i data-lucide="package" class="w-4 h-4 {{ request()->routeIs('barangs.*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                <span>Katalog Barang</span>
            </a>

            @auth
                {{-- Profil Saya --}}
                <a href="{{ route('profile.show') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('profile.*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                    <i data-lucide="user" class="w-4 h-4 {{ request()->routeIs('profile.*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                    <span>Profil Saya</span>
                </a>

                {{-- Dashboard Link Sesuai Mode / Peran --}}
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('admin.*') && ! request()->routeIs('admin.keuangan*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                        <i data-lucide="shield" class="w-4 h-4 {{ request()->routeIs('admin.*') && ! request()->routeIs('admin.keuangan*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                        <span>Dashboard Admin</span>
                    </a>
                    <a href="{{ route('admin.keuangan') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('admin.keuangan*') ? 'bg-emerald-50 text-emerald-700 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        <i data-lucide="wallet" class="w-4 h-4 {{ request()->routeIs('admin.keuangan*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                        <span>Keuangan Platform</span>
                    </a>
                    <a href="{{ route('admin.bantuan.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('admin.bantuan*') ? 'bg-emerald-50 text-emerald-700 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        <i data-lucide="inbox" class="w-4 h-4 {{ request()->routeIs('admin.bantuan*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                        <span>Pengajuan Bantuan</span>
                        @php $tiketBaruSidebar = \App\Models\TiketBantuan::where('status', 'baru')->count(); @endphp
                        @if($tiketBaruSidebar > 0)
                            <span class="ml-auto" style="min-width:20px;height:20px;padding:0 6px;border-radius:9999px;background:#ef4444;color:#fff;font-size:11px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;">{{ $tiketBaruSidebar }}</span>
                        @endif
                    </a>
                @elseif($activeMode === 'pemilik')
                    <a href="{{ route('pemilik.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('pemilik.*') && ! request()->routeIs('pemilik.keuangan.*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                        <i data-lucide="store" class="w-4 h-4 {{ request()->routeIs('pemilik.*') && ! request()->routeIs('pemilik.keuangan.*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                        <span>Dashboard Pemilik</span>
                    </a>
                    <a href="{{ route('pemilik.keuangan.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('pemilik.keuangan.*') ? 'bg-emerald-50 text-emerald-700 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        <i data-lucide="wallet" class="w-4 h-4 {{ request()->routeIs('pemilik.keuangan.*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                        <span>Keuangan</span>
                        @php $saldoSidebar = (int) auth()->user()->saldo; @endphp
                        <span class="ml-auto text-[10px] font-extrabold {{ $saldoSidebar < 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ \App\Support\Rupiah::format($saldoSidebar) }}</span>
                    </a>
                @elseif($activeMode === 'penyewa')
                    <a href="{{ route('penyewa.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('penyewa.*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                        <i data-lucide="shopping-bag" class="w-4 h-4 {{ request()->routeIs('penyewa.*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                        <span>Dashboard Penyewa</span>
                    </a>
                @endif

                {{-- Aksi Tambahan --}}
                @if(auth()->user()->isPengguna())
                    <div class="pt-4 mt-3 border-t border-slate-100 space-y-1.5">
                        <div class="px-3.5 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                            Aksi Mode
                        </div>

                        @if($activeMode === 'pemilik')
                            <a href="{{ route('pemilik.barang.create') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 shadow-sm shadow-emerald-600/20 transition-all duration-150">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                <span>Sewakan Barang Baru</span>
                            </a>
                        @endif

                        <a href="{{ route('mode.pilih') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('mode.*') ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100/80 border border-slate-200/70' }}">
                            <i data-lucide="arrow-left-right" class="w-4 h-4 text-slate-400"></i>
                            <span>Ganti / Pilih Mode</span>
                        </a>
                    </div>
                @endif

                {{-- Sesi / Logout --}}
                <div class="pt-4 mt-3 border-t border-slate-100 space-y-1.5">
                    <div class="px-3.5 py-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                        Sesi Akun
                    </div>
                    {{-- Menu Bantuan hanya untuk penyewa/pemilik; admin yang menerima pengajuan (lihat menu Pengajuan Bantuan) --}}
                    @unless(auth()->user()->isAdmin())
                    <a href="{{ route('bantuan.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition-all duration-150 {{ request()->routeIs('bantuan.*') ? 'bg-emerald-50 text-emerald-800 border border-emerald-200/70 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                        <i data-lucide="life-buoy" class="w-4 h-4 {{ request()->routeIs('bantuan.*') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
                        <span>Bantuan</span>
                        @auth
                            @php
                                $balasanBaruSidebar = auth()->user()->isAdmin() ? 0 : \App\Models\TiketBantuan::where('user_id', auth()->id())->whereNotNull('balasan')->where('balasan_dilihat', false)->count();
                            @endphp
                            @if($balasanBaruSidebar > 0)
                                <span class="ml-auto" title="Balasan baru dari admin" style="min-width:20px;height:20px;padding:0 6px;border-radius:9999px;background:#ef4444;color:#fff;font-size:11px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;">{{ $balasanBaruSidebar }}</span>
                            @endif
                        @endauth
                    </a>
                    @endunless
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold text-rose-600 hover:text-rose-700 hover:bg-rose-50 transition-all duration-150 cursor-pointer text-left">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" x2="9" y1="12" y2="12"/>
                            </svg>
                            <span>Logout / Keluar</span>
                        </button>
                    </form>
                </div>
            @endauth
        </nav>

    {{-- Footer Sidebar: User Profile & Logout / Login Actions (Terkunci di Bawah) --}}
    <div class="shrink-0 p-4 border-t border-slate-100 bg-slate-50/70">
        @auth
            <div class="flex items-center justify-between gap-2.5">
                <a href="{{ route('profile.show') }}" class="flex items-center gap-2.5 min-w-0 group" title="Lihat Profil">
                    @if(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" alt="Foto profil" class="w-9 h-9 rounded-full object-cover ring-2 ring-emerald-400/80 shrink-0">
                    @else
                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-emerald-500 to-teal-500 text-white font-bold flex items-center justify-center text-xs shadow-2xs shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-slate-800 truncate group-hover:text-emerald-700 transition">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="text-[10px] text-slate-400 font-semibold capitalize truncate">
                            {{ auth()->user()->isAdmin() ? 'Admin' : ($activeMode ? 'Mode ' . ucfirst($activeMode) : 'Pengguna') }}
                        </div>
                    </div>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" title="Keluar dari akun"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl text-[11px] font-bold text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200/80 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" x2="9" y1="12" y2="12"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        @else
            <div class="space-y-2">
                <a href="{{ route('login') }}" class="w-full py-2.5 px-3 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 text-center block transition shadow-xs">
                    Masuk ke Akun
                </a>
                <a href="{{ route('register') }}" class="w-full py-2.5 px-3 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-center block transition shadow-xs">
                    Daftar Akun Baru
                </a>
            </div>
        @endauth
    </div>
</div>
