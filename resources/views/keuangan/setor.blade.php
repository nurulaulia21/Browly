@extends('layouts.app')

@section('title', 'Setor ke Browly - Browly')

@section('content')
@php
    $min = (int) config('browly.minimal_setoran');
    $saran = $saldo < 0 ? abs($saldo) : null;
@endphp
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('pemilik.keuangan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-emerald-700"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Keuangan</a>
        <h1 class="text-2xl font-black text-slate-900 mt-3">Setor ke Browly</h1>
        <p class="text-xs text-slate-500 mt-1">Setoran menambah saldo Anda. Gunakan untuk melunasi tagihan komisi dari transaksi tunai (saldo minus).</p>

        <div class="mt-5 p-5 rounded-3xl border {{ $saldo < 0 ? 'bg-rose-50 border-rose-200' : 'bg-white border-slate-200' }} shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Saldo saat ini</div>
            <div class="text-3xl font-black mt-1 {{ $saldo < 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ \App\Support\Rupiah::format($saldo) }}</div>
            @if($saran) <div class="text-xs text-rose-700 mt-1">Setor minimal {{ \App\Support\Rupiah::format($saran) }} untuk melunasi tagihan.</div> @endif
        </div>

        <form action="{{ route('pemilik.keuangan.setor.store') }}" method="POST" class="mt-5 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 space-y-5">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="jumlah">Jumlah setoran (Rp)</label>
                <div class="flex gap-2">
                    <input id="jumlah" name="jumlah" type="number" min="{{ $min }}" step="1" required value="{{ old('jumlah', $saran) }}" placeholder="Minimal {{ $min }}"
                           class="flex-1 px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-semibold">
                    @if($saran)
                        <button type="button" onclick="document.getElementById('jumlah').value = {{ $saran }}" class="px-4 rounded-xl text-xs font-bold bg-rose-100 hover:bg-rose-200 text-rose-700 whitespace-nowrap">Lunasi tagihan</button>
                    @endif
                </div>
            </div>

            <div>
                <span class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Metode setoran</span>
                <div class="grid sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer block">
                        <input type="radio" name="metode" value="qris" class="peer sr-only" {{ old('metode', 'qris') === 'qris' ? 'checked' : '' }}>
                        <div class="h-full p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50/90 peer-checked:ring-2 peer-checked:ring-blue-500/20 peer-checked:shadow-sm transition-all [&_.metode-check]:opacity-0 peer-checked:[&_.metode-check]:opacity-100 peer-checked:[&_.metode-title]:text-blue-900 peer-checked:[&_.metode-icon]:text-blue-600 peer-checked:[&_.metode-dot]:border-blue-600 peer-checked:[&_.metode-dot]:bg-blue-600">
                            <div class="flex items-center justify-between gap-2">
                                <div class="metode-title flex items-center gap-2 text-sm font-extrabold text-slate-900 transition-colors">
                                    <i data-lucide="qr-code" class="metode-icon w-4 h-4 text-slate-500 transition-colors"></i>
                                    <span>QRIS (simulasi)</span>
                                </div>
                                <span class="metode-dot w-4 h-4 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0 transition-colors">
                                    <span class="metode-check w-1.5 h-1.5 rounded-full bg-white transition-opacity"></span>
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">Bayar lewat QRIS, saldo langsung bertambah.</p>
                        </div>
                    </label>
                    <label class="cursor-pointer block">
                        <input type="radio" name="metode" value="transfer" class="peer sr-only" {{ old('metode') === 'transfer' ? 'checked' : '' }}>
                        <div class="h-full p-4 rounded-2xl border-2 border-slate-200 bg-white hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50/90 peer-checked:ring-2 peer-checked:ring-blue-500/20 peer-checked:shadow-sm transition-all [&_.metode-check]:opacity-0 peer-checked:[&_.metode-check]:opacity-100 peer-checked:[&_.metode-title]:text-blue-900 peer-checked:[&_.metode-icon]:text-blue-600 peer-checked:[&_.metode-dot]:border-blue-600 peer-checked:[&_.metode-dot]:bg-blue-600">
                            <div class="flex items-center justify-between gap-2">
                                <div class="metode-title flex items-center gap-2 text-sm font-extrabold text-slate-900 transition-colors">
                                    <i data-lucide="landmark" class="metode-icon w-4 h-4 text-slate-500 transition-colors"></i>
                                    <span>Transfer bank</span>
                                </div>
                                <span class="metode-dot w-4 h-4 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0 transition-colors">
                                    <span class="metode-check w-1.5 h-1.5 rounded-full bg-white transition-opacity"></span>
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">Transfer dari bank mana pun, lalu kirim konfirmasi. Admin akan memverifikasi.</p>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 py-3.5 rounded-2xl text-sm font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-md transition">
                Lanjutkan <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>
    </div>
</div>
@endsection
