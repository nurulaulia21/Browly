@extends('layouts.app')

@section('title', 'Setoran ' . $setoran->kode . ' - Browly')

@section('content')
@php $rek = config('browly.rekening'); @endphp
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('pemilik.keuangan.index', ['tab' => 'setoran']) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-emerald-700"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Keuangan</a>

        <div class="mt-3 flex items-center gap-3 flex-wrap">
            <h1 class="text-2xl font-black text-slate-900">Setoran ke Browly</h1>
            @include('keuangan.partials.status', ['status' => $setoran->status, 'label' => $setoran->label_status])
        </div>
        <div class="mt-1 text-xs text-slate-500"><span class="font-mono font-bold">{{ $setoran->kode }}</span> &middot; {{ $setoran->created_at->translatedFormat('d M Y, H:i') }}</div>

        <div class="mt-5 p-5 rounded-3xl bg-slate-900 text-white shadow-md">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jumlah yang harus dibayar</div>
            <div class="text-3xl font-black text-emerald-400 mt-1">{{ \App\Support\Rupiah::format($setoran->jumlah) }}</div>
        </div>

        @if($setoran->status === 'MENUNGGU_PEMBAYARAN' && $setoran->metode === 'qris')
            <div class="mt-5 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 text-center">
                <div class="text-xs font-bold text-slate-500 mb-3">Pindai QRIS Browly (simulasi)</div>
                <div class="inline-block p-3 bg-white border border-slate-200 rounded-2xl">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=BROWLY-SETOR-{{ $setoran->kode }}-{{ $setoran->jumlah }}" alt="QRIS" class="w-48 h-48">
                </div>
                <p class="text-[11px] text-slate-400 mt-3">Ini simulasi, tidak ada uang sungguhan yang berpindah.</p>
                <form action="{{ route('pemilik.keuangan.setor.qris', $setoran) }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full inline-flex justify-center items-center gap-2 py-3.5 rounded-2xl text-sm font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-md transition">
                        <i data-lucide="check-circle" class="w-4 h-4"></i> Simulasikan Bayar QRIS Berhasil
                    </button>
                </form>
            </div>
        @elseif($setoran->status === 'MENUNGGU_PEMBAYARAN' && $setoran->metode === 'transfer')
            <div class="mt-5 bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6">
                <div class="text-xs font-extrabold text-slate-900 mb-3">1. Transfer ke rekening Browly</div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5 text-xs">
                    <div class="flex justify-between"><span class="text-slate-500">Bank</span><b>{{ $rek['bank'] }}</b></div>
                    <div class="flex justify-between"><span class="text-slate-500">Nomor rekening</span><b class="font-mono">{{ $rek['nomor'] }}</b></div>
                    <div class="flex justify-between"><span class="text-slate-500">Atas nama</span><b>{{ $rek['atas_nama'] }}</b></div>
                    <div class="flex justify-between"><span class="text-slate-500">Nominal</span><b class="text-emerald-600">{{ \App\Support\Rupiah::format($setoran->jumlah) }}</b></div>
                </div>
                <p class="text-[11px] text-slate-400 mt-2">Bisa dari bank atau e-wallet mana pun. Rekening ini hanya simulasi.</p>

                <form action="{{ route('pemilik.keuangan.setor.transfer', $setoran) }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div class="text-xs font-extrabold text-slate-900">2. Kirim konfirmasi transfer</div>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="bank_pengirim">Bank / e-wallet asal</label>
                            <input id="bank_pengirim" name="bank_pengirim" list="daftar_bank_ewallet" type="text" required maxlength="80" value="{{ old('bank_pengirim') }}" placeholder="Ketik atau pilih bank / e-wallet..."
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <datalist id="daftar_bank_ewallet">
                                @foreach(array_merge(config('browly.bank'), config('browly.ewallet')) as $item)
                                    <option value="{{ $item }}"></option>
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="nama_pengirim">Nama pengirim</label>
                            <input id="nama_pengirim" name="nama_pengirim" type="text" required maxlength="80" value="{{ old('nama_pengirim', auth()->user()->name) }}"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="no_referensi">No. referensi transfer (opsional)</label>
                        <input id="no_referensi" name="no_referensi" type="text" maxlength="60" value="{{ old('no_referensi') }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5" for="catatan">Catatan (opsional)</label>
                        <textarea id="catatan" name="catatan" rows="2" maxlength="300" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('catatan') }}</textarea>
                    </div>
                    <button type="submit" class="w-full inline-flex justify-center items-center gap-2 py-3.5 rounded-2xl text-sm font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-md transition">
                        <i data-lucide="send" class="w-4 h-4"></i> Saya Sudah Transfer
                    </button>
                </form>
            </div>
        @elseif($setoran->status === 'MENUNGGU_KONFIRMASI')
            <div class="mt-5 p-5 rounded-3xl bg-blue-50 border border-blue-200 text-xs text-blue-900 space-y-1.5">
                <div class="font-extrabold">Menunggu konfirmasi admin</div>
                <p>Konfirmasi transfer Anda sudah diterima. Saldo bertambah setelah admin Browly memeriksa dan mengonfirmasi.</p>
                <div class="pt-2 border-t border-blue-200/70 space-y-0.5">
                    <div>Dari: <b>{{ $setoran->bank_pengirim }}</b> a.n. <b>{{ $setoran->nama_pengirim }}</b></div>
                    @if($setoran->no_referensi)<div>No. referensi: <b>{{ $setoran->no_referensi }}</b></div>@endif
                    @if($setoran->catatan)<div>Catatan: {{ $setoran->catatan }}</div>@endif
                </div>
            </div>
        @elseif($setoran->status === 'DIKONFIRMASI')
            <div class="mt-5 p-5 rounded-3xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900">
                <div class="font-extrabold">Setoran berhasil</div>
                <p class="mt-1">Saldo Anda sudah bertambah {{ \App\Support\Rupiah::format($setoran->jumlah) }}.</p>
            </div>
        @else
            <div class="mt-5 p-5 rounded-3xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
                <div class="font-extrabold">Setoran ditolak</div>
                <p class="mt-1">Alasan: {{ $setoran->catatan_admin }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
