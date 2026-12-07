@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Browly')

@section('content')
<div class="relative py-12 sm:px-6 lg:px-8 overflow-hidden">
    <!-- Ambient Blur Background -->
    <div class="pointer-events-none absolute top-20 left-1/2 -translate-x-1/2 w-[700px] h-[400px] bg-gradient-to-tr from-emerald-400/20 via-teal-300/15 to-indigo-400/15 blur-3xl rounded-full opacity-70"></div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center relative z-10">
        <a href="{{ route('home') }}" class="inline-block group mb-3">
            <img src="{{ asset('images/logo.png') }}" alt="Browly" class="w-24 h-24 object-contain mx-auto group-hover:scale-105 transition-all duration-300">
        </a>
        <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">
            Daftar Akun Browly
        </h2>
        <p class="mt-1 text-xs sm:text-sm text-slate-500 max-w-sm mx-auto">
            Bergabunglah dengan ekosistem penyewaan barang lokal yang aman dan terpercaya
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-xl relative z-10">
        <div class="bg-white/95 backdrop-blur-xl py-8 px-6 sm:px-10 shadow-xl shadow-slate-200/60 border border-slate-200/90 rounded-3xl">
            <form class="space-y-4" action="{{ route('register') }}" method="POST">
                @csrf

                <!-- Full Name -->
                <div>
                    <label for="name" class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        <i data-lucide="user" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span>Nama Lengkap</span>
                    </label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           placeholder="Contoh: Budi Santoso"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium bg-white transition">
                </div>

                <!-- Email & Phone Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            <i data-lucide="mail" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Alamat Email</span>
                        </label>
                        <input id="email" name="email" type="email" required value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium bg-white transition">
                    </div>

                    <div>
                        <label for="phone" class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            <i data-lucide="phone" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Nomor WhatsApp / HP</span>
                        </label>
                        <input id="phone" name="phone" type="text" required value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium bg-white transition">
                    </div>
                </div>

                <!-- Location Selector (Searchable Combobox + Opsi Maps) -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Wilayah Domisili (Kecamatan & Kota)</span>
                        </label>
                        <button type="button" onclick="openRegisterLocationMap()" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2 py-0.5 rounded-lg transition normal-case tracking-normal">
                            <i data-lucide="map-pin" class="w-3 h-3 text-emerald-600"></i>
                            <span>Pilih via Maps</span>
                        </button>
                    </div>

                    <input type="hidden" name="lokasi_id" id="lokasiIdInput" value="{{ old('lokasi_id') }}">
                    <input type="hidden" name="lokasi_custom_kecamatan" id="lokasiCustomKecamatan" value="{{ old('lokasi_custom_kecamatan') }}">
                    <input type="hidden" name="lokasi_custom_kota" id="lokasiCustomKota" value="{{ old('lokasi_custom_kota') }}">

                    <div class="relative">
                        <div id="lokasiTrigger" onclick="toggleLokasiDropdown()"
                             class="w-full text-xs sm:text-sm px-4 py-2.5 rounded-xl border border-slate-300 bg-white cursor-pointer flex items-center justify-between select-none hover:border-slate-400 transition min-h-[44px]">
                            <div class="min-w-0 flex-1 pr-2">
                                <span id="lokasiTriggerText" class="block truncate text-slate-700 font-medium">-- Pilih Wilayah Domisili Anda --</span>
                                <span id="lokasiTriggerDetail" class="hidden text-[11px] text-slate-500 font-normal leading-relaxed mt-0.5 break-words line-clamp-2"></span>
                            </div>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" id="lokasiChevron"></i>
                        </div>

                        <div id="lokasiDropdown" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 p-2 space-y-1">
                            <div class="relative mb-1">
                                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                                <input type="text" id="lokasiSearchInput" placeholder="Ketik untuk mencari kecamatan / kota..."
                                       class="w-full text-xs pl-8 pr-3 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50"
                                       onclick="event.stopPropagation()" oninput="filterLokasiOptions(this.value)"
                                       onkeydown="if(event.key==='Enter'){event.preventDefault();}">
                            </div>

                            <div id="lokasiOptionsList" class="max-h-48 overflow-y-auto space-y-0.5 pr-0.5">
                                @foreach($lokasis as $lokasi)
                                    <div class="lokasi-option px-3 py-2 rounded-xl text-xs text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 cursor-pointer flex items-center justify-between transition"
                                         data-id="{{ $lokasi->id }}"
                                         data-name="{{ strtolower($lokasi->kecamatan . ' ' . $lokasi->kota) }}"
                                         data-label="{{ $lokasi->kecamatan }}, {{ $lokasi->kota }}"
                                         onclick="selectLokasi(this.dataset.id, this.dataset.label)">
                                        <span>{{ $lokasi->kecamatan }}, {{ $lokasi->kota }}</span>
                                        <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600 hidden check-icon"></i>
                                    </div>
                                @endforeach
                                <div id="lokasiNoMatch" class="hidden px-3 py-2 text-xs text-slate-400 text-center italic">
                                    Wilayah tidak ditemukan dalam daftar
                                </div>
                            </div>

                            <!-- Opsi Other / Buka Maps (selalu tampil) -->
                            <div id="lokasiOtherOption"
                                 class="px-3 py-2.5 rounded-xl text-xs font-semibold text-indigo-800 bg-indigo-50 hover:bg-indigo-100 cursor-pointer flex items-center justify-between border-t border-slate-100 mt-1 transition"
                                 onclick="selectLokasiOtherMaps()">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="map" class="w-4 h-4 text-indigo-600"></i>
                                    <span>Other (Deteksi / Tentukan Lewat Maps)</span>
                                </div>
                                <span class="text-[10px] bg-indigo-200 text-indigo-800 px-1.5 py-0.5 rounded-md font-bold">Buka Maps</span>
                            </div>
                        </div>
                    </div>

                    @error('lokasi_id')
                        <p class="mt-2 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                    <p id="lokasiRequiredMsg" class="hidden mt-2 text-xs text-rose-600 font-medium">Silakan pilih wilayah domisili Anda terlebih dahulu.</p>
                    @if($lokasis->isEmpty())
                        <p class="mt-2 text-xs text-slate-500 font-medium">Daftar wilayah masih kosong, gunakan opsi <b>Other (Maps)</b> untuk menentukan lokasi Anda.</p>
                    @endif
                </div>

                <!-- Full Address / Landmark -->
                <div>
                    <label for="alamat_lengkap" class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        <i data-lucide="navigation" class="w-3.5 h-3.5 text-emerald-600"></i>
                        <span>Alamat Lengkap / Patokan Serah Terima</span>
                    </label>
                    <input id="alamat_lengkap" name="alamat_lengkap" type="text" value="{{ old('alamat_lengkap') }}"
                           placeholder="Nama jalan, nomor rumah, atau patokan serah terima"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium bg-white transition">
                </div>

                <!-- Passwords -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            <i data-lucide="lock" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Kata Sandi</span>
                        </label>
                        <input id="password" name="password" type="password" required
                               placeholder="Min. 8 karakter, huruf dan angka"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium bg-white transition">
                    </div>

                    <div>
                        <label for="password_confirmation" class="flex items-center gap-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Konfirmasi Sandi</span>
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               placeholder="Ulangi sandi"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium bg-white transition">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-3">
                    <button type="submit" id="btnRegisterSubmit"
                            class="w-full flex justify-center items-center gap-2 py-3.5 px-4 rounded-2xl shadow-md shadow-emerald-600/25 text-xs sm:text-sm font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer">
                        <i data-lucide="user-plus" class="w-4 h-4" id="registerIcon"></i>
                        <span id="registerBtnText">Daftar Akun Baru</span>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500 font-normal">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-bold text-emerald-600 hover:text-emerald-700 ml-1">
                    Masuk di sini &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

@include('components.location-picker-modal')

@push('scripts')
<script>
    // ==========================================
    // LOKASI DOMISILI: combobox + pilih via Maps
    // ==========================================
    function toggleLokasiDropdown() {
        const dd = document.getElementById('lokasiDropdown');
        const chevron = document.getElementById('lokasiChevron');
        dd.classList.toggle('hidden');
        chevron.classList.toggle('rotate-180', !dd.classList.contains('hidden'));
        if (!dd.classList.contains('hidden')) {
            setTimeout(() => document.getElementById('lokasiSearchInput')?.focus(), 50);
        }
    }

    function closeLokasiDropdown() {
        document.getElementById('lokasiDropdown')?.classList.add('hidden');
        document.getElementById('lokasiChevron')?.classList.remove('rotate-180');
    }

    document.addEventListener('click', function(e) {
        const dd = document.getElementById('lokasiDropdown');
        const trigger = document.getElementById('lokasiTrigger');
        if (dd && trigger && !dd.contains(e.target) && !trigger.contains(e.target)) {
            closeLokasiDropdown();
        }
    });

    function filterLokasiOptions(query) {
        const q = query.trim().toLowerCase();
        let hasMatch = false;
        document.querySelectorAll('.lokasi-option').forEach(opt => {
            const match = (opt.dataset.name || '').includes(q);
            opt.classList.toggle('hidden', !match);
            if (match) hasMatch = true;
        });
        document.getElementById('lokasiNoMatch')?.classList.toggle('hidden', hasMatch || q === '');
    }

    function markSelectedLokasi(id) {
        document.querySelectorAll('.lokasi-option').forEach(opt => {
            const check = opt.querySelector('.check-icon');
            const active = String(opt.dataset.id) === String(id);
            ['bg-emerald-50', 'text-emerald-700', 'font-bold'].forEach(c => opt.classList.toggle(c, active));
            if (check) check.classList.toggle('hidden', !active);
        });
    }

    function selectLokasi(id, label) {
        document.getElementById('lokasiIdInput').value = id;
        document.getElementById('lokasiCustomKecamatan').value = '';
        document.getElementById('lokasiCustomKota').value = '';

        const text = document.getElementById('lokasiTriggerText');
        text.textContent = label;
        text.classList.add('font-semibold', 'text-slate-900');

        const detail = document.getElementById('lokasiTriggerDetail');
        detail.textContent = '';
        detail.classList.add('hidden');

        markSelectedLokasi(id);
        document.getElementById('lokasiRequiredMsg')?.classList.add('hidden');
        closeLokasiDropdown();
    }

    function selectLokasiOtherMaps() {
        closeLokasiDropdown();
        openRegisterLocationMap();
    }

    function openRegisterLocationMap() {
        openSharedLocationMapModal({
            title: 'Pilih Titik Lokasi Domisili Anda',
            onApply: function(loc) {
                const kec = loc.kecamatan || 'Wilayah Peta';
                const kota = loc.kota || 'Makassar';
                const fullAddress = loc.fullAddress || `${kec}, ${kota}`;

                document.getElementById('lokasiIdInput').value = 'other';
                document.getElementById('lokasiCustomKecamatan').value = kec;
                document.getElementById('lokasiCustomKota').value = kota;

                const text = document.getElementById('lokasiTriggerText');
                text.textContent = `📍 ${kec}, ${kota} (dari Peta)`;
                text.classList.add('font-bold', 'text-slate-900');
                text.classList.remove('text-slate-700', 'font-medium');

                const detail = document.getElementById('lokasiTriggerDetail');
                detail.textContent = fullAddress;
                detail.classList.remove('hidden');

                markSelectedLokasi(null);
                document.getElementById('lokasiRequiredMsg')?.classList.add('hidden');

                // Isi otomatis alamat lengkap bila masih kosong
                const alamat = document.getElementById('alamat_lengkap');
                if (alamat && !alamat.value.trim()) {
                    alamat.value = fullAddress;
                }
            }
        });
    }

    // Pulihkan pilihan lama saat validasi gagal
    document.addEventListener('DOMContentLoaded', function() {
        const id = document.getElementById('lokasiIdInput')?.value;
        const kec = document.getElementById('lokasiCustomKecamatan')?.value;
        const kota = document.getElementById('lokasiCustomKota')?.value;

        if (id === 'other' && kec && kota) {
            const text = document.getElementById('lokasiTriggerText');
            text.textContent = `📍 ${kec}, ${kota} (dari Peta)`;
            text.classList.add('font-semibold', 'text-slate-900');
        } else if (id) {
            const opt = document.querySelector(`.lokasi-option[data-id="${id}"]`);
            if (opt) selectLokasi(id, opt.dataset.label);
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form[action="{{ route('register') }}"]');
        const btn = document.getElementById('btnRegisterSubmit');
        const btnText = document.getElementById('registerBtnText');
        const icon = document.getElementById('registerIcon');

        if (form && btn) {
            form.addEventListener('submit', function(e) {
                if (!document.getElementById('lokasiIdInput').value) {
                    e.preventDefault();
                    document.getElementById('lokasiRequiredMsg')?.classList.remove('hidden');
                    document.getElementById('lokasiTrigger')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
                btn.disabled = true;
                btn.classList.remove('hover:-translate-y-0.5');
                btn.classList.add('opacity-85', 'cursor-not-allowed');
                if (icon) {
                    icon.classList.add('animate-spin');
                    icon.setAttribute('data-lucide', 'loader-2');
                    lucide.createIcons();
                }
                if (btnText) {
                    btnText.textContent = 'Memproses Pendaftaran Akun...';
                }
            });
        }
    });
</script>
@endpush
@endsection
