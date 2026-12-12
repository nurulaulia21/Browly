@extends('layouts.app')

@section('title', 'Tarik Dana - Browly')

@section('content')
@php
    $bisaTarik = $saldo > 0;
    $min = (int) config('browly.minimal_penarikan');
    $tipeAwal = old('tipe_tujuan', $terakhir->tipe_tujuan ?? 'bank');
    $namaAwal = old('nama_tujuan', $terakhir->nama_tujuan ?? '');

    $bankItems = collect(config('browly.bank'))->map(fn ($n) => [
        'nama' => $n,
        'brand' => \App\Support\PaymentBrand::info($n, 'bank'),
    ])->values();

    $ewalletItems = collect(config('browly.ewallet'))->map(fn ($n) => [
        'nama' => $n,
        'brand' => \App\Support\PaymentBrand::info($n, 'ewallet'),
    ])->values();
@endphp
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('pemilik.keuangan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-emerald-700"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Keuangan</a>
        <h1 class="text-2xl font-black text-slate-900 mt-3">Tarik Dana</h1>
        <p class="text-xs text-slate-500 mt-1">Pindahkan saldo Browly ke rekening bank atau e-wallet pribadi Anda. Dana langsung masuk secara otomatis tanpa perlu persetujuan admin (simulasi).</p>

        <div class="mt-5 p-5 rounded-3xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white shadow-md">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Saldo yang dapat ditarik</div>
            <div class="text-3xl font-black mt-1">{{ \App\Support\Rupiah::format($saldo) }}</div>
            <div class="text-[11px] text-emerald-100 mt-1">Minimal penarikan {{ \App\Support\Rupiah::format($min) }}</div>
        </div>

        @if(! $bisaTarik)
            <div class="mt-5 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
                Saldo Anda {{ $saldo < 0 ? 'minus (tagihan komisi)' : 'kosong' }}, jadi belum ada dana yang bisa ditarik.
                @if($saldo < 0) <a href="{{ route('pemilik.keuangan.setor') }}" class="font-extrabold underline">Setor ke Browly</a> untuk melunasi tagihan. @endif
            </div>
        @else
            <form action="{{ route('pemilik.keuangan.tarik.store') }}" method="POST" class="mt-5 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 space-y-5">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="jumlah">Jumlah penarikan (Rp)</label>
                    <div class="flex gap-2">
                        <input id="jumlah" name="jumlah" type="number" min="{{ $min }}" max="{{ $saldo }}" step="1" required value="{{ old('jumlah') }}" placeholder="Contoh: 100000"
                               class="flex-1 px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-semibold">
                        <button type="button" onclick="document.getElementById('jumlah').value = {{ $saldo }}" class="px-4 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700">Semua</button>
                    </div>
                </div>

                <div>
                    <span class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tujuan</span>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach(['bank' => 'Rekening Bank', 'ewallet' => 'E-Wallet'] as $nilai => $nama)
                            <label class="cursor-pointer">
                                <input type="radio" name="tipe_tujuan" value="{{ $nilai }}" class="peer sr-only" {{ $tipeAwal === $nilai ? 'checked' : '' }} onchange="gantiTipeTujuan()">
                                <div class="px-4 py-3 rounded-xl border-2 border-slate-200 text-center text-xs font-bold text-slate-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition">{{ $nama }}</div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="cari_tujuan">Bank / E-Wallet Tujuan</label>
                    <input type="hidden" id="nama_tujuan" name="nama_tujuan" value="{{ $namaAwal }}">

                    {{-- Kolom ketik dengan popup kecil: hasil muncul melayang di bawah kolom, tidak mendorong halaman --}}
                    <div style="position:relative;">
                        <span style="position:absolute;left:.7rem;top:50%;transform:translateY(-50%);display:flex;align-items:center;pointer-events:none;">
                            <img id="selectedBrandLogo" src="" alt="" style="display:none;width:2.5rem;height:1.6rem;border-radius:.4rem;object-fit:cover;border:1px solid rgba(0,0,0,.1);">
                            <span id="tujuanSearchIcon" style="display:flex;color:#94a3b8;"><i data-lucide="search" style="width:16px;height:16px;"></i></span>
                        </span>
                        <input id="cari_tujuan" type="text" required autocomplete="off" spellcheck="false" role="combobox" aria-expanded="false" aria-controls="list_tujuan"
                               placeholder="Ketik untuk mencari bank atau e-wallet..."
                               style="padding-left:2.5rem;padding-right:2.5rem;"
                               class="w-full py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <span style="position:absolute;right:.9rem;top:50%;transform:translateY(-50%);pointer-events:none;color:#94a3b8;display:flex;">
                            <i data-lucide="chevrons-up-down" style="width:16px;height:16px;"></i>
                        </span>

                        <div id="list_tujuan" role="listbox"
                             style="display:none;position:absolute;left:0;right:0;top:calc(100% + 6px);z-index:30;max-height:15rem;overflow-y:auto;background:#fff;border:1px solid #e2e8f0;border-radius:1rem;box-shadow:0 16px 32px -10px rgba(15,23,42,.28);padding:.4rem;"></div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Ketik nama bank atau e-wallet, misalnya BCA, BRI, GoPay, atau DANA.</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="nomor_tujuan">Nomor rekening / e-wallet</label>
                        <input id="nomor_tujuan" name="nomor_tujuan" type="text" inputmode="numeric" required value="{{ old('nomor_tujuan', $terakhir->nomor_tujuan ?? '') }}" placeholder="Hanya angka"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="atas_nama">Atas nama</label>
                        <input id="atas_nama" name="atas_nama" type="text" required maxlength="80" value="{{ old('atas_nama', $terakhir->atas_nama ?? auth()->user()->name) }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <button type="submit" class="w-full inline-flex justify-center items-center gap-2 py-3.5 rounded-2xl text-sm font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-md transition">
                    <i data-lucide="send" class="w-4 h-4"></i> Tarik Dana Sekarang
                </button>
                <p class="text-[11px] text-slate-400 text-center">Saldo langsung dipotong dan dana otomatis masuk ke rekening / e-wallet tujuan tanpa menunggu persetujuan admin.</p>
            </form>

            <script>
                var DATA_TUJUAN = {
                    bank: @json($bankItems),
                    ewallet: @json($ewalletItems)
                };

                (function () {
                    var hidden = document.getElementById('nama_tujuan');
                    var input = document.getElementById('cari_tujuan');
                    var list = document.getElementById('list_tujuan');
                    var logoEl = document.getElementById('selectedBrandLogo');
                    var iconEl = document.getElementById('tujuanSearchIcon');
                    var active = -1, shown = [];

                    function tipe() { return document.querySelector('input[name=tipe_tujuan]:checked').value; }
                    function data() { return DATA_TUJUAN[tipe()] || []; }
                    function current() { return data().find(function (x) { return x.nama === hidden.value; }); }
                    function validity() { input.setCustomValidity(hidden.value ? '' : 'Pilih bank atau e-wallet tujuan dari daftar yang muncul.'); }

                    // Logo bank/e-wallet terpilih tampil di dalam kolom
                    function paintSelected() {
                        var c = current();
                        if (c) {
                            logoEl.src = c.brand.logo_url; logoEl.alt = c.nama; logoEl.style.display = 'block';
                            iconEl.style.display = 'none'; input.style.paddingLeft = '4.1rem';
                        } else {
                            logoEl.style.display = 'none'; iconEl.style.display = 'flex'; input.style.paddingLeft = '2.5rem';
                        }
                    }

                    function close() { list.style.display = 'none'; input.setAttribute('aria-expanded', 'false'); active = -1; }

                    function paintActive() {
                        Array.prototype.forEach.call(list.children, function (el, i) {
                            if (!el.dataset.nama) return;
                            el.style.background = i === active ? '#ecfdf5' : (el.dataset.nama === hidden.value ? '#f0fdf4' : '');
                        });
                        var el = list.children[active];
                        if (el && el.scrollIntoView) el.scrollIntoView({ block: 'nearest' });
                    }

                    function choose(item) {
                        hidden.value = item.nama; input.value = item.nama;
                        validity(); paintSelected(); close();
                    }

                    function render(query) {
                        var q = (query || '').toLowerCase().trim();
                        shown = data().filter(function (it) {
                            return !q || it.nama.toLowerCase().indexOf(q) !== -1 || it.brand.code.toLowerCase().indexOf(q) !== -1;
                        });
                        list.innerHTML = '';

                        if (!shown.length) {
                            var empty = document.createElement('div');
                            empty.textContent = 'Bank atau e-wallet tidak ditemukan.';
                            empty.style.cssText = 'padding:.9rem;font-size:.75rem;color:#94a3b8;text-align:center;font-style:italic;';
                            list.appendChild(empty);
                        }

                        shown.forEach(function (it, i) {
                            var aktif = it.nama === hidden.value;
                            var row = document.createElement('div');
                            row.dataset.nama = it.nama;
                            row.setAttribute('role', 'option');
                            row.style.cssText = 'display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:.45rem .6rem;border-radius:.7rem;cursor:pointer;';

                            var left = document.createElement('div');
                            left.style.cssText = 'display:flex;align-items:center;gap:.75rem;min-width:0;';
                            var img = document.createElement('img');
                            img.src = it.brand.logo_url; img.alt = it.nama;
                            img.style.cssText = 'width:2.75rem;height:1.75rem;border-radius:.4rem;object-fit:cover;flex-shrink:0;border:1px solid rgba(0,0,0,.1);';
                            var name = document.createElement('span');
                            name.textContent = it.nama;
                            name.style.cssText = 'font-size:.8rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;' + (aktif ? 'font-weight:800;color:#047857;' : 'font-weight:600;color:#334155;');
                            left.appendChild(img); left.appendChild(name); row.appendChild(left);
                            if (aktif) { var ck = document.createElement('span'); ck.innerHTML = '&#10003;'; ck.style.cssText = 'color:#059669;font-weight:800;font-size:.75rem;'; row.appendChild(ck); }

                            row.addEventListener('mouseenter', function () { active = i; paintActive(); });
                            row.addEventListener('mousedown', function (e) { e.preventDefault(); choose(it); });
                            list.appendChild(row);
                        });

                        active = shown.length && q ? 0 : -1;
                        list.style.display = 'block';
                        input.setAttribute('aria-expanded', 'true');
                        paintActive();
                    }

                    var terpilihPenuh = function () { return hidden.value && input.value === hidden.value; };

                    input.addEventListener('focus', function () { input.select(); render(terpilihPenuh() ? '' : input.value); });
                    input.addEventListener('click', function () { if (list.style.display === 'none') render(terpilihPenuh() ? '' : input.value); });
                    input.addEventListener('input', function () { hidden.value = ''; validity(); paintSelected(); render(input.value); });
                    input.addEventListener('keydown', function (e) {
                        var terbuka = list.style.display !== 'none';
                        if (!terbuka && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) { e.preventDefault(); render(terpilihPenuh() ? '' : input.value); return; }
                        if (e.key === 'ArrowDown') { e.preventDefault(); active = Math.min(active + 1, shown.length - 1); paintActive(); }
                        else if (e.key === 'ArrowUp') { e.preventDefault(); active = Math.max(active - 1, 0); paintActive(); }
                        else if (e.key === 'Enter' && terbuka) {
                            e.preventDefault();
                            var pick = shown[active] || (shown.length === 1 ? shown[0] : null);
                            if (pick) choose(pick);
                        } else if (e.key === 'Escape' && terbuka) { e.stopPropagation(); close(); }
                    });
                    input.addEventListener('blur', function () {
                        if (!hidden.value) {
                            var exact = data().find(function (x) { return x.nama.toLowerCase() === input.value.trim().toLowerCase(); });
                            if (exact) choose(exact);
                        }
                        close();
                        if (hidden.value) input.value = hidden.value;
                        paintSelected();
                    });

                    // Dipanggil saat tab Rekening Bank / E-Wallet diganti
                    window.gantiTipeTujuan = function () {
                        if (!current()) { hidden.value = ''; input.value = ''; }
                        input.placeholder = tipe() === 'ewallet' ? 'Ketik untuk mencari e-wallet...' : 'Ketik untuk mencari bank...';
                        validity(); paintSelected(); close();
                    };

                    if (current()) input.value = hidden.value; else hidden.value = '';
                    input.placeholder = tipe() === 'ewallet' ? 'Ketik untuk mencari e-wallet...' : 'Ketik untuk mencari bank...';
                    validity(); paintSelected();
                })();
            </script>
        @endif
    </div>
</div>
@endsection
