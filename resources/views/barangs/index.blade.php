@extends('layouts.app')

@section('title', 'Katalog Barang Sewaan - Browly')

@section('content')
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <!-- Header with Result Count & Sorter -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100/70 text-emerald-800">
                    <i data-lucide="compass" class="w-3.5 h-3.5"></i> Eksplorasi
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Katalog Barang Sewaan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Menemukan <span class="font-extrabold text-emerald-600">{{ $barangs->total() }}</span> barang siap sewa di wilayah lokal Anda.
            </p>
        </div>

        <!-- Sort Control -->
        <form method="GET" action="{{ route('barangs.index') }}" class="flex items-center gap-2 self-start sm:self-auto">
            @foreach(request()->except('sort', 'page') as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <label for="sort" class="text-xs font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">
                Urutan:
            </label>
            <div class="relative">
                <select id="sort" name="sort" onchange="this.form.submit()"
                        class="text-xs font-bold border border-slate-200/90 rounded-xl px-3.5 py-2.5 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-xs cursor-pointer pr-8" style="-webkit-appearance:none;appearance:none;">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Terendah ke Tertinggi</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Tertinggi ke Terendah</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2.5 text-slate-400">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </div>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Filter Sidebar -->
        <div class="lg:col-span-1">
            @php
                $jumlahFilterAktif = collect(['q', 'kategori', 'lokasi_id', 'lokasi_custom_kecamatan', 'kota', 'pengambilan', 'max_harga'])->filter(fn ($k) => request()->filled($k))->count();
            @endphp

            {{-- Tombol buka/tutup filter: hanya tampil di layar kecil --}}
            <button type="button" id="filterToggle" aria-expanded="{{ $jumlahFilterAktif ? 'true' : 'false' }}" aria-controls="filterPanel"
                    class="filter-toggle w-full items-center justify-between gap-2 px-4 py-3 rounded-2xl bg-white border border-slate-200 shadow-sm text-sm font-extrabold text-slate-900">
                <span class="flex items-center gap-2">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4 text-emerald-600"></i>
                    Filter Pencarian
                    @if($jumlahFilterAktif)
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">{{ $jumlahFilterAktif }} aktif</span>
                    @endif
                </span>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
            </button>

            <div id="filterPanel" class="filter-collapsible {{ $jumlahFilterAktif ? '' : 'is-closed' }}">
            <div class="bg-white/95 backdrop-blur-md p-6 rounded-3xl border border-slate-200/90 shadow-sm">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
                    <span class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-emerald-600"></i>
                        <span>Filter Pencarian</span>
                    </span>
                    @if(request()->anyFilled(['q', 'kategori', 'lokasi_id', 'lokasi_custom_kecamatan', 'pengambilan', 'min_harga', 'max_harga']))
                        <a href="{{ route('barangs.index') }}"
                           class="text-xs font-bold text-rose-600 hover:text-rose-700 bg-rose-50 px-2 py-1 rounded-lg transition">
                            Reset
                        </a>
                    @endif
                </div>

                <form method="GET" action="{{ route('barangs.index') }}" id="filterSidebarForm" class="space-y-5">
                    <!-- Search Input -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            <i data-lucide="search" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Nama Barang</span>
                        </label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: Sony A7, Tenda..."
                               class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-medium bg-white">
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            <i data-lucide="grid" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Kategori</span>
                        </label>
                        <select name="kategori"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white font-medium cursor-pointer">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->slug }}" {{ request('kategori') == $kat->slug ? 'selected' : '' }}>
                                    {{ $kat->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Location Filter (Searchable Combobox + Pilih via Maps persis seperti form Pemilik) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-bold text-slate-700">Lokasi Penyewaan Barang</label>
                            <button type="button" onclick="openCatalogLocationMap()" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2 py-0.5 rounded-lg transition cursor-pointer">
                                <i data-lucide="map-pin" class="w-3 h-3 text-emerald-600"></i>
                                <span>Pilih via Maps</span>
                            </button>
                        </div>

                        <input type="hidden" name="lokasi_id" id="catalogLokasiIdInput" value="{{ request('lokasi_id') }}">
                        <input type="hidden" name="lokasi_custom_kecamatan" id="catalogLokasiCustomKecamatan" value="{{ request('lokasi_custom_kecamatan') }}">
                        <input type="hidden" name="lokasi_custom_kota" id="catalogLokasiCustomKota" value="{{ request('lokasi_custom_kota') }}">

                        <div class="relative">
                            <div id="catalogLokasiTrigger" onclick="toggleCatalogLokasiDropdown()"
                                 class="w-full text-xs p-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white cursor-pointer flex items-center justify-between select-none hover:border-slate-400 transition min-h-[44px]">
                                <div class="min-w-0 flex-1 pr-2">
                                    <span id="catalogLokasiTriggerText" class="block truncate text-slate-700 font-medium">-- Pilih Wilayah / Kecamatan --</span>
                                    <span id="catalogLokasiTriggerDetail" class="hidden text-[11px] text-slate-500 font-normal leading-relaxed mt-0.5 break-words line-clamp-2"></span>
                                </div>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" id="catalogLokasiChevron"></i>
                            </div>

                            <div id="catalogLokasiDropdown" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 p-2 space-y-1">
                                <div class="relative mb-1">
                                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                                    <input type="text" id="catalogLokasiSearchInput" placeholder="Ketik untuk mencari kecamatan / kota..."
                                           class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50"
                                           onclick="event.stopPropagation()" oninput="filterCatalogLokasiOptions(this.value)">
                                </div>

                                <div id="catalogLokasiOptionsList" class="max-h-48 overflow-y-auto space-y-0.5 pr-0.5">
                                    <!-- Opsi Semua Wilayah -->
                                    <div class="catalog-lokasi-option px-3 py-2 rounded-xl text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer flex items-center justify-between transition"
                                         data-id=""
                                         data-name="semua wilayah kecamatan"
                                         onclick="selectCatalogLokasi('', '-- Pilih Wilayah / Kecamatan --')">
                                        <span>Semua Wilayah / Kecamatan</span>
                                        <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600 hidden check-icon"></i>
                                    </div>

                                    @foreach($lokasis as $lok)
                                        <div class="catalog-lokasi-option px-3 py-2 rounded-xl text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer flex items-center justify-between transition"
                                             data-id="{{ $lok->id }}"
                                             data-name="{{ strtolower($lok->kecamatan . ' ' . $lok->kota) }}"
                                             onclick="selectCatalogLokasi('{{ $lok->id }}', '{{ addslashes($lok->kecamatan . ', ' . $lok->kota) }}')">
                                            <span>{{ $lok->kecamatan }}, {{ $lok->kota }}</span>
                                            <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600 hidden check-icon"></i>
                                        </div>
                                    @endforeach
                                    <div id="catalogLokasiNoMatch" class="hidden px-3 py-2 text-xs text-slate-400 text-center italic">
                                        Wilayah tidak ditemukan dalam daftar
                                    </div>
                                </div>

                                <!-- Persistent Other / Open Map Option -->
                                <div id="catalogLokasiOtherOption"
                                     class="px-3 py-2.5 rounded-xl text-xs font-semibold text-indigo-800 bg-indigo-50 hover:bg-indigo-100 cursor-pointer flex items-center justify-between border-t border-slate-100 mt-1 transition"
                                     onclick="selectCatalogLokasiOtherMaps()">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="map" class="w-4 h-4 text-indigo-600"></i>
                                        <span>Other (Deteksi / Tentukan Lewat Maps)</span>
                                    </div>
                                    <span class="text-[10px] bg-indigo-200 text-indigo-800 px-1.5 py-0.5 rounded-md font-bold">Buka Maps</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Method Filter -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            <i data-lucide="truck" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Metode Pengambilan</span>
                        </label>
                        <div class="space-y-1.5 text-xs font-medium text-slate-600">
                            <label class="flex items-center gap-2 p-2 rounded-xl hover:bg-slate-50 cursor-pointer">
                                <input type="radio" name="pengambilan" value="" {{ !request('pengambilan') ? 'checked' : '' }}
                                       class="text-emerald-600 focus:ring-emerald-500">
                                <span>Semua Metode</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-xl hover:bg-slate-50 cursor-pointer">
                                <input type="radio" name="pengambilan" value="ambil_sendiri" {{ request('pengambilan') == 'ambil_sendiri' ? 'checked' : '' }}
                                       class="text-emerald-600 focus:ring-emerald-500">
                                <span>Ambil Sendiri (Rp0)</span>
                            </label>
                            <label class="flex items-center gap-2 p-2 rounded-xl hover:bg-slate-50 cursor-pointer">
                                <input type="radio" name="pengambilan" value="diantar" {{ request('pengambilan') == 'diantar' ? 'checked' : '' }}
                                       class="text-emerald-600 focus:ring-emerald-500">
                                <span>Diantar Pemilik</span>
                            </label>
                        </div>
                    </div>

                    <!-- Max Price -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            <i data-lucide="banknote" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Batas Harga / Hari (Rp)</span>
                        </label>
                        <div class="flex items-center rounded-xl border border-slate-300 overflow-hidden bg-white focus-within:ring-2 focus-within:ring-emerald-500 focus-within:border-emerald-500">
                            <span class="px-3 py-2.5 bg-slate-100 text-xs font-bold text-slate-600 border-r border-slate-200">Rp</span>
                            <input type="text" inputmode="numeric" name="max_harga"
                                   value="{{ request('max_harga') ? number_format((int) str_replace('.', '', request('max_harga')), 0, ',', '.') : '' }}"
                                   placeholder="150.000"
                                   class="format-rupiah w-full text-xs px-3 py-2 focus:outline-none font-medium bg-transparent">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                        <span>Terapkan Filter</span>
                    </button>
                </form>
            </div>
            </div>{{-- /#filterPanel --}}
        </div>

        <!-- Product Grid -->
        <div class="lg:col-span-3">
            @if($barangs->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($barangs as $item)
                        <div class="group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:shadow-slate-200/70 hover:border-emerald-400/80 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                            <!-- Image -->
                            <div class="relative aspect-4/3 bg-slate-100 overflow-hidden">
                                <img src="{{ $item->foto }}" alt="{{ $item->nama_barang }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                                <div class="absolute top-3 left-3">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold bg-white/95 backdrop-blur text-slate-800 shadow-sm border border-slate-200/60">
                                        {{ $item->kategori->nama }}
                                    </span>
                                </div>
                                <div class="absolute top-3 right-3">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-600/90 text-white shadow-sm backdrop-blur">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Info -->
                            <div class="p-5 flex-grow flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between text-xs text-slate-500 mb-2 font-medium">
                                        <span class="flex items-center gap-1 truncate max-w-[65%]">
                                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-rose-500 shrink-0"></i>
                                            <span class="truncate">{{ $item->lokasi->kecamatan }}, {{ $item->lokasi->kota }}</span>
                                        </span>
                                        <span class="flex items-center gap-1 font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-md">
                                            <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
                                            {{ $item->average_rating }} ({{ $item->reviews_count }})
                                        </span>
                                    </div>

                                    <h3 class="font-extrabold text-base text-slate-900 line-clamp-1 group-hover:text-emerald-600 transition">
                                        <a href="{{ route('barangs.show', $item->slug) }}">
                                            {{ $item->nama_barang }}
                                        </a>
                                    </h3>

                                    <p class="text-xs text-slate-500 line-clamp-2 mt-1.5 font-normal leading-relaxed">
                                        {{ Str::limit($item->deskripsi, 85) }}
                                    </p>

                                    <div class="flex flex-wrap gap-1.5 mt-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-600">
                                            Kondisi: {{ $item->kondisi }}
                                        </span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                                            {{ $item->metode_pembayaran === 'both' ? 'QRIS & Tunai' : strtoupper($item->metode_pembayaran) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-5 pt-3.5 border-t border-slate-100 flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tarif Sewa</span>
                                        <div class="text-base font-black text-emerald-600">
                                            Rp{{ number_format($item->harga_sewa_per_hari, 0, ',', '.') }}<span class="text-[11px] font-normal text-slate-500">/hari</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('barangs.show', $item->slug) }}"
                                       class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold shadow-xs transition duration-200">
                                        Detail & Booking
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $barangs->links() }}
                </div>
            @else
                <div class="bg-white p-12 text-center rounded-3xl border border-slate-200/90 shadow-xs">
                    <div class="w-16 h-16 rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="package-x" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Tidak ada barang yang cocok</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                        Coba gunakan kata kunci pencarian yang lebih umum atau sesuaikan filter wilayah dan kategori.
                    </p>
                    <a href="{{ route('barangs.index') }}"
                       class="inline-flex items-center gap-1.5 mt-5 px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition shadow-xs">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset Semua Filter</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Peta Interaktif --}}
@include('components.location-picker-modal')

<script>
document.querySelectorAll('.format-rupiah').forEach(input => {
    input.addEventListener('input', function(e) {
        let cursorPosition = this.selectionStart;
        let originalLength = this.value.length;
        let rawDigits = this.value.replace(/\D/g, '');
        if (!rawDigits) {
            this.value = '';
            return;
        }
        let formatted = rawDigits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        this.value = formatted;
        let newLength = formatted.length;
        cursorPosition = cursorPosition + (newLength - originalLength);
        if (cursorPosition < 0) cursorPosition = 0;
        this.setSelectionRange(cursorPosition, cursorPosition);
    });
});

const filterSidebarForm = document.getElementById('filterSidebarForm');
if (filterSidebarForm) {
    filterSidebarForm.addEventListener('submit', function() {
        document.querySelectorAll('.format-rupiah').forEach(input => {
            input.value = input.value.replace(/\./g, '');
        });
    });
}

// ==========================================
// LOKASI DROPDOWN & MAP INTERACTIVE (KATALOG PENYEWA)
// ==========================================
document.addEventListener('click', function(e) {
    const lokDropdown = document.getElementById('catalogLokasiDropdown');
    const lokTrigger = document.getElementById('catalogLokasiTrigger');
    if (lokDropdown && lokTrigger && !lokDropdown.contains(e.target) && !lokTrigger.contains(e.target)) {
        lokDropdown.classList.add('hidden');
        document.getElementById('catalogLokasiChevron')?.classList.remove('rotate-180');
    }
});

function toggleCatalogLokasiDropdown() {
    const dropdown = document.getElementById('catalogLokasiDropdown');
    const chevron = document.getElementById('catalogLokasiChevron');
    dropdown.classList.toggle('hidden');
    if (!dropdown.classList.contains('hidden')) {
        chevron?.classList.add('rotate-180');
        const searchInput = document.getElementById('catalogLokasiSearchInput');
        if (searchInput) setTimeout(() => searchInput.focus(), 50);
    } else {
        chevron?.classList.remove('rotate-180');
    }
}

function filterCatalogLokasiOptions(query) {
    const q = query.trim().toLowerCase();
    const options = document.querySelectorAll('.catalog-lokasi-option');
    let hasMatch = false;

    options.forEach(opt => {
        const name = opt.dataset.name || '';
        if (name.includes(q)) {
            opt.classList.remove('hidden');
            hasMatch = true;
        } else {
            opt.classList.add('hidden');
        }
    });

    const noMatch = document.getElementById('catalogLokasiNoMatch');
    if (noMatch) {
        noMatch.classList.toggle('hidden', hasMatch || q === '');
    }
}

function selectCatalogLokasi(id, label) {
    const input = document.getElementById('catalogLokasiIdInput');
    const triggerText = document.getElementById('catalogLokasiTriggerText');
    const triggerDetail = document.getElementById('catalogLokasiTriggerDetail');

    input.value = id;
    triggerText.textContent = label;
    if (id) {
        triggerText.classList.add('font-semibold', 'text-slate-900');
    } else {
        triggerText.classList.remove('font-semibold', 'text-slate-900', 'font-bold');
    }

    if (triggerDetail) {
        triggerDetail.textContent = '';
        triggerDetail.classList.add('hidden');
    }

    document.getElementById('catalogLokasiCustomKecamatan').value = '';
    document.getElementById('catalogLokasiCustomKota').value = '';

    document.querySelectorAll('.catalog-lokasi-option').forEach(opt => {
        const check = opt.querySelector('.check-icon');
        if (opt.dataset.id === id) {
            opt.classList.add('bg-emerald-50', 'text-emerald-700', 'font-bold');
            if (check) check.classList.remove('hidden');
        } else {
            opt.classList.remove('bg-emerald-50', 'text-emerald-700', 'font-bold');
            if (check) check.classList.add('hidden');
        }
    });

    document.getElementById('catalogLokasiDropdown').classList.add('hidden');
    document.getElementById('catalogLokasiChevron')?.classList.remove('rotate-180');
}

function selectCatalogLokasiOtherMaps() {
    document.getElementById('catalogLokasiDropdown').classList.add('hidden');
    document.getElementById('catalogLokasiChevron')?.classList.remove('rotate-180');
    openCatalogLocationMap();
}

function openCatalogLocationMap() {
    openSharedLocationMapModal({
        title: 'Pilih Titik Lokasi Penyewaan Barang',
        onApply: function(loc) {
            const kec = loc.kecamatan || 'Wilayah Peta';
            const kota = loc.kota || 'Makassar';
            const fullAddress = loc.fullAddress || `${kec}, ${kota}`;

            document.getElementById('catalogLokasiIdInput').value = 'other';
            document.getElementById('catalogLokasiCustomKecamatan').value = kec;
            document.getElementById('catalogLokasiCustomKota').value = kota;

            const triggerText = document.getElementById('catalogLokasiTriggerText');
            const triggerDetail = document.getElementById('catalogLokasiTriggerDetail');

            triggerText.textContent = `📍 ${kec}, ${kota} (dari Peta)`;
            triggerText.classList.add('font-bold', 'text-slate-900');
            triggerText.classList.remove('text-slate-700', 'font-medium');

            if (triggerDetail) {
                triggerDetail.textContent = fullAddress;
                triggerDetail.classList.remove('hidden');
            }

            document.querySelectorAll('.catalog-lokasi-option').forEach(opt => {
                opt.classList.remove('bg-emerald-50', 'text-emerald-700', 'font-bold');
                const check = opt.querySelector('.check-icon');
                if (check) check.classList.add('hidden');
            });
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const currentLokId = document.getElementById('catalogLokasiIdInput')?.value;
    const customKec = document.getElementById('catalogLokasiCustomKecamatan')?.value;
    const customKota = document.getElementById('catalogLokasiCustomKota')?.value;

    if (currentLokId === 'other' && customKec) {
        const triggerText = document.getElementById('catalogLokasiTriggerText');
        triggerText.textContent = `📍 ${customKec}${customKota ? ', ' + customKota : ''} (dari Peta)`;
        triggerText.classList.add('font-bold', 'text-slate-900');
    } else if (currentLokId) {
        const opt = document.querySelector(`.catalog-lokasi-option[data-id="${currentLokId}"]`);
        if (opt) {
            selectCatalogLokasi(currentLokId, opt.querySelector('span').textContent);
        }
    }
});
</script>
@endsection

@push('scripts')
<script>
    (function () {
        var tombol = document.getElementById('filterToggle');
        var panel = document.getElementById('filterPanel');
        if (!tombol || !panel) return;
        tombol.addEventListener('click', function () {
            var tertutup = panel.classList.toggle('is-closed');
            tombol.setAttribute('aria-expanded', tertutup ? 'false' : 'true');
        });
    })();
</script>
@endpush
