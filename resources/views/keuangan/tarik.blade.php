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
                    <input type="hidden" id="nama_tujuan" name="nama_tujuan" value="{{ $namaAwal }}" required>

                    <div id="selectedBrandCard" class="mb-2.5 p-3 rounded-2xl border border-emerald-200 bg-emerald-50/70 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img id="selectedBrandLogo" src="" alt="" class="w-12 h-8 rounded-lg object-cover shrink-0 border border-black/10">
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Tujuan Terpilih</div>
                                <div id="selectedBrandName" class="text-sm font-extrabold text-slate-900 truncate">-</div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white text-[10px] font-bold shrink-0">Dipilih</span>
                    </div>

                    <div class="relative mb-2">
                        <input id="cari_tujuan" type="text" placeholder="Cari nama bank atau e-wallet (misal: BCA, BRI, GoPay, DANA, SeaBank)..."
                               oninput="renderDaftarTujuan()"
                               class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>

                    <div id="list_tujuan" class="max-h-60 overflow-y-auto rounded-2xl border border-slate-200 divide-y divide-slate-100 bg-slate-50/40 p-1.5 space-y-1"></div>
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
                var PILIHAN_SAAT_INI = @json($namaAwal);

                function pilihItemTujuan(item) {
                    PILIHAN_SAAT_INI = item.nama;
                    document.getElementById('nama_tujuan').value = item.nama;
                    var logoEl = document.getElementById('selectedBrandLogo');
                    logoEl.src = item.brand.logo_url;
                    logoEl.alt = item.nama;
                    document.getElementById('selectedBrandName').textContent = item.nama;
                    renderDaftarTujuan();
                }

                function gantiTipeTujuan() {
                    var tipe = document.querySelector('input[name=tipe_tujuan]:checked').value;
                    var list = DATA_TUJUAN[tipe] || [];
                    document.getElementById('cari_tujuan').value = '';
                    var ada = list.find(function (x) { return x.nama === PILIHAN_SAAT_INI; });
                    if (!ada && list.length > 0) {
                        PILIHAN_SAAT_INI = list[0].nama;
                    }
                    renderDaftarTujuan();
                }

                function renderDaftarTujuan() {
                    var tipe = document.querySelector('input[name=tipe_tujuan]:checked').value;
                    var q = (document.getElementById('cari_tujuan').value || '').toLowerCase().trim();
                    var list = DATA_TUJUAN[tipe] || [];
                    var container = document.getElementById('list_tujuan');
                    container.innerHTML = '';

                    var filtered = list.filter(function (item) {
                        return !q || item.nama.toLowerCase().includes(q) || item.brand.code.toLowerCase().includes(q);
                    });

                    var selectedObj = list.find(function (x) { return x.nama === PILIHAN_SAAT_INI; }) || filtered[0];
                    if (selectedObj) {
                        document.getElementById('nama_tujuan').value = selectedObj.nama;
                        var logoEl = document.getElementById('selectedBrandLogo');
                        logoEl.src = selectedObj.brand.logo_url;
                        logoEl.alt = selectedObj.nama;
                        document.getElementById('selectedBrandName').textContent = selectedObj.nama;
                    }

                    if (filtered.length === 0) {
                        container.innerHTML = '<div class="py-6 text-center text-xs text-slate-400">Bank atau e-wallet tidak ditemukan.</div>';
                        return;
                    }

                    filtered.forEach(function (item) {
                        var aktif = item.nama === PILIHAN_SAAT_INI;
                        var btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'w-full flex items-center justify-between gap-3 px-3 py-2 rounded-xl text-left transition cursor-pointer '
                            + (aktif ? 'bg-emerald-100/80 border border-emerald-400 text-emerald-950 font-extrabold' : 'bg-white hover:bg-slate-100 border border-transparent text-slate-700 font-semibold');

                        btn.innerHTML = '<div class="flex items-center gap-3 min-w-0">'
                            + '<img src="' + item.brand.logo_url + '" alt="' + item.nama.replace(/"/g, '&quot;') + '" class="w-11 h-7 rounded-md object-cover shrink-0 border border-black/10">'
                            + '<span class="text-xs truncate">' + item.nama + '</span>'
                            + '</div>'
                            + (aktif ? '<span class="text-[10px] font-extrabold text-emerald-700 shrink-0">&#10003;</span>' : '');

                        btn.onclick = function () { pilihItemTujuan(item); };
                        container.appendChild(btn);
                    });
                }

                gantiTipeTujuan();
            </script>
        @endif
    </div>
</div>
@endsection
