@extends('layouts.app')

@section('title', 'Keuangan - Browly')

@php
    $saldo = $ringkasan['saldo'];
    $negatif = $saldo < 0;
    $persenKomisi = rtrim(rtrim(number_format($ringkasan['komisi_persen'], 2, ',', ''), '0'), ',');
    $persenPemilik = rtrim(rtrim(number_format(100 - $ringkasan['komisi_persen'], 2, ',', ''), '0'), ',');
    $tabs = ['berjalan' => 'Transaksi Berjalan (' . $ringkasan['jumlah_berjalan'] . ')', 'mutasi' => 'Mutasi Saldo', 'penarikan' => 'Riwayat Penarikan', 'setoran' => 'Riwayat Setoran'];
@endphp

@section('content')
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
        <div>
            <span class="text-xs font-extrabold tracking-wider text-emerald-600 uppercase">Keuangan Pemilik</span>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Dompet Browly</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pantau saldo, pendapatan dari sewa, tarik dana ke rekening pribadi, dan setor tagihan komisi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('pemilik.keuangan.setor') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:border-emerald-400 hover:text-emerald-700 transition">
                <i data-lucide="arrow-down-to-line" class="w-4 h-4"></i> Setor ke Browly
            </a>
            <a href="{{ route('pemilik.keuangan.tarik') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-md transition">
                <i data-lucide="arrow-up-from-line" class="w-4 h-4"></i> Tarik Dana
            </a>
        </div>
    </div>

    @if($negatif)
        <div class="mb-6 p-4 sm:p-5 rounded-2xl bg-rose-50 border border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                <div>
                    <div class="text-sm font-extrabold text-rose-800">Anda memiliki tagihan komisi {{ \App\Support\Rupiah::format(abs($saldo)) }}</div>
                    <p class="text-xs text-rose-700 mt-0.5 leading-relaxed">Transaksi tunai membuat saldo Anda berkurang sebesar komisi Browly ({{ $persenKomisi }}%). Saldo yang kosong atau minus berarti Anda perlu menyetor ke Browly. Pendapatan dari transaksi QRIS berikutnya otomatis menutup tagihan ini.</p>
                </div>
            </div>
            <a href="{{ route('pemilik.keuangan.setor') }}" class="shrink-0 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-rose-600 hover:bg-rose-500 transition">Setor Sekarang</a>
        </div>
    @endif

    {{-- Kartu ringkasan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="col-span-2 lg:col-span-1 p-5 rounded-3xl border {{ $negatif ? 'bg-rose-50 border-rose-200' : 'bg-gradient-to-br from-emerald-600 to-teal-600 border-emerald-700 text-white' }} shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider {{ $negatif ? 'text-rose-500' : 'text-emerald-100' }}">Saldo Anda</div>
            <div class="text-3xl font-black mt-1 {{ $negatif ? 'text-rose-600' : '' }}">{{ \App\Support\Rupiah::format($saldo) }}</div>
            <div class="text-[11px] mt-1 {{ $negatif ? 'text-rose-600' : 'text-emerald-100' }}">{{ $negatif ? 'Tagihan komisi ke Browly' : 'Dapat ditarik ke rekening Anda' }}</div>
        </div>
        <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dana Tertahan</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ \App\Support\Rupiah::format($ringkasan['dana_tertahan']) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">{{ $ringkasan['jumlah_tertahan'] }} transaksi QRIS berjalan, cair saat selesai</div>
            @if($ringkasan['jumlah_tunai_berjalan'] > 0)
                <div class="text-[11px] text-rose-500 font-semibold mt-1">+ {{ $ringkasan['jumlah_tunai_berjalan'] }} transaksi tunai berjalan ({{ \App\Support\Rupiah::format($ringkasan['tunai_berjalan_total']) }}): komisi {{ \App\Support\Rupiah::format($ringkasan['komisi_tunai_menunggu']) }} dipotong saat selesai</div>
            @endif
        </div>
        <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pendapatan Bersih</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ \App\Support\Rupiah::format($ringkasan['total_pendapatan']) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Dari semua transaksi selesai</div>
        </div>
        <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Komisi Browly</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ \App\Support\Rupiah::format($ringkasan['total_komisi']) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">{{ $persenKomisi }}% dari tiap transaksi</div>
        </div>
    </div>

    {{-- Cara kerja --}}
    <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-indigo-50/60 border border-indigo-100 text-xs text-slate-600 leading-relaxed">
        <div class="font-extrabold text-indigo-900 mb-1.5 flex items-center gap-1.5"><i data-lucide="info" class="w-4 h-4"></i> Cara kerja bagi hasil {{ $persenPemilik }}:{{ $persenKomisi }}</div>
        <ul class="list-disc pl-5 space-y-1">
            <li><b>Bayar QRIS / transfer:</b> uang masuk ke Browly lebih dulu. Setelah transaksi <b>selesai</b>, Anda menerima {{ $persenPemilik }}% ke saldo (dipotong komisi {{ $persenKomisi }}%).</li>
            <li><b>Bayar tunai:</b> uang diterima langsung oleh Anda. Setelah transaksi selesai, komisi {{ $persenKomisi }}% <b>dipotong dari saldo</b> Anda. Bila saldo kosong, saldo menjadi minus dan Anda perlu <b>setor ke Browly</b>.</li>
            <li><b>Tarik dana:</b> pindahkan saldo ke rekening bank atau e-wallet pribadi Anda. Ini adalah simulasi, belum memakai uang sungguhan.</li>
        </ul>
    </div>

    {{-- Tab --}}
    <div class="scroll-hint flex items-center gap-2 overflow-x-auto pb-2 mb-5 border-b border-slate-200">
        @foreach($tabs as $kunci => $nama)
            <a href="{{ route('pemilik.keuangan.index', ['tab' => $kunci]) }}"
               class="px-4 py-2.5 rounded-t-xl text-xs font-bold whitespace-nowrap transition {{ $tab === $kunci ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100' }}">{{ $nama }}</a>
        @endforeach
    </div>

    @if($tab === 'berjalan')
        <div class="mb-4 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
            <b>{{ $ringkasan['jumlah_berjalan'] }} transaksi berjalan</b> senilai {{ \App\Support\Rupiah::format($ringkasan['nilai_berjalan']) }}.
            Setelah semuanya selesai, perkiraan saldo Anda menjadi
            <b class="{{ $ringkasan['perkiraan_saldo'] < 0 ? 'text-rose-600' : '' }}">{{ \App\Support\Rupiah::format($ringkasan['perkiraan_saldo']) }}</b>
            (saldo sekarang {{ \App\Support\Rupiah::format($ringkasan['saldo']) }}
            @if($ringkasan['dana_tertahan'] > 0) + dana QRIS tertahan {{ \App\Support\Rupiah::format($ringkasan['dana_tertahan']) }}@endif
            @if($ringkasan['komisi_tunai_menunggu'] > 0) &minus; komisi tunai {{ \App\Support\Rupiah::format($ringkasan['komisi_tunai_menunggu']) }}@endif).
        </div>
        @include('keuangan.partials.transaksi-berjalan', ['transaksi' => $berjalan, 'tampilPemilik' => false])
    @elseif($tab === 'mutasi')
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            @forelse($mutasi as $m)
                <div class="px-5 py-4 flex items-start justify-between gap-4 {{ ! $loop->last ? 'border-b border-slate-100' : '' }}">
                    <div class="flex items-start gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl shrink-0 flex items-center justify-center {{ $m->jumlah >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                            <i data-lucide="{{ $m->jumlah >= 0 ? 'arrow-down-left' : 'arrow-up-right' }}" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-extrabold text-slate-900">{{ $m->label_tipe }}</div>
                            <div class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $m->keterangan }}</div>
                            <div class="text-[10px] text-slate-400 mt-1">{{ $m->created_at->translatedFormat('d M Y, H:i') }}
                                @if($m->booking) &middot; <a href="{{ route('booking.show', $m->booking->booking_code) }}" class="text-emerald-600 font-bold hover:underline">{{ $m->booking->booking_code }}</a>@endif
                            </div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-extrabold {{ $m->jumlah >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $m->jumlah >= 0 ? '+' : '' }}{{ \App\Support\Rupiah::format($m->jumlah) }}</div>
                        <div class="text-[10px] text-slate-400 mt-0.5">Saldo {{ \App\Support\Rupiah::format($m->saldo_setelah) }}</div>
                    </div>
                </div>
            @empty
                <div class="py-14 text-center text-sm text-slate-400">Belum ada mutasi saldo. Pendapatan akan muncul di sini setelah transaksi selesai.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $mutasi->links() }}</div>
    @elseif($tab === 'penarikan')
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            @forelse($penarikans as $p)
                <div class="px-5 py-4 {{ ! $loop->last ? 'border-b border-slate-100' : '' }}">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2"><span class="font-mono text-[11px] font-bold bg-slate-100 px-2 py-0.5 rounded">{{ $p->kode }}</span>
                                @include('keuangan.partials.status', ['status' => $p->status, 'label' => $p->label_status])</div>
                            <div class="flex items-center gap-2 text-xs text-slate-600 mt-1.5">{!! \App\Support\PaymentBrand::badgeHtml($p->nama_tujuan, $p->tipe_tujuan, 'w-9 h-6') !!}<span>Ke <b>{{ $p->nama_tujuan }}</b> {{ $p->nomor_tujuan }} a.n. {{ $p->atas_nama }}</span></div>
                            <div class="text-[10px] text-slate-400 mt-0.5">Diajukan {{ $p->created_at->translatedFormat('d M Y, H:i') }}@if($p->diproses_at) &middot; diproses {{ $p->diproses_at->translatedFormat('d M Y, H:i') }}@endif</div>
                            @if($p->status === 'SELESAI' && $p->no_referensi)<div class="text-[11px] text-emerald-700 mt-1">No. referensi transfer: <b>{{ $p->no_referensi }}</b></div>@endif
                            @if($p->status === 'DITOLAK')<div class="text-[11px] text-rose-700 mt-1">Alasan: {{ $p->catatan_admin }} (dana sudah kembali ke saldo)</div>@endif
                        </div>
                        <div class="text-sm font-extrabold text-slate-900">{{ \App\Support\Rupiah::format($p->jumlah) }}</div>
                    </div>
                </div>
            @empty
                <div class="py-14 text-center text-sm text-slate-400">Belum ada penarikan dana.</div>
            @endforelse
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            @forelse($setorans as $s)
                <div class="px-5 py-4 {{ ! $loop->last ? 'border-b border-slate-100' : '' }}">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2"><span class="font-mono text-[11px] font-bold bg-slate-100 px-2 py-0.5 rounded">{{ $s->kode }}</span>
                                @include('keuangan.partials.status', ['status' => $s->status, 'label' => $s->label_status])</div>
                            <div class="text-xs text-slate-600 mt-1.5">Via {{ $s->metode === 'qris' ? 'QRIS (simulasi)' : 'transfer bank' }}</div>
                            <div class="text-[10px] text-slate-400 mt-0.5">Dibuat {{ $s->created_at->translatedFormat('d M Y, H:i') }}</div>
                            @if($s->status === 'DITOLAK')<div class="text-[11px] text-rose-700 mt-1">Alasan: {{ $s->catatan_admin }}</div>@endif
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-extrabold text-slate-900">{{ \App\Support\Rupiah::format($s->jumlah) }}</div>
                            @if(in_array($s->status, ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI']))
                                <a href="{{ route('pemilik.keuangan.setor.show', $s) }}" class="inline-block mt-1.5 text-[11px] font-bold text-emerald-600 hover:underline">{{ $s->status === 'MENUNGGU_PEMBAYARAN' ? 'Lanjutkan pembayaran' : 'Lihat detail' }} &rarr;</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-14 text-center text-sm text-slate-400">Belum ada setoran ke Browly.</div>
            @endforelse
        </div>
    @endif
</div>
@endsection
