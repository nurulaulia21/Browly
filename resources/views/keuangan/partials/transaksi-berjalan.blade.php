@php
    $rp = fn ($n) => \App\Support\Rupiah::format($n);
    $statusLabel = ['DIBAYAR' => 'Dibayar', 'AKTIF' => 'Sedang Disewa', 'DIKEMBALIKAN' => 'Menunggu Konfirmasi Pengembalian'];
@endphp

<div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
    @forelse($transaksi as $b)
        @php $qris = $b->metode_pembayaran === 'qris'; @endphp
        <div class="px-5 py-4 {{ ! $loop->last ? 'border-b border-slate-100' : '' }}">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('booking.show', $b->booking_code) }}" class="font-mono text-[11px] font-bold bg-slate-100 hover:bg-slate-200 px-2 py-0.5 rounded">{{ $b->booking_code }}</a>
                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $qris ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800' }}">{{ $qris ? 'QRIS' : 'Tunai' }}</span>
                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">{{ $statusLabel[$b->status] ?? $b->status }}</span>
                    </div>
                    <div class="text-sm font-extrabold text-slate-900 mt-1.5">{{ $b->barang->nama_barang ?? 'Barang' }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">
                        @if($tampilPemilik)Pemilik: <b class="text-slate-700">{{ $b->pemilik->name ?? '-' }}</b> · @endif
                        Penyewa: <b class="text-slate-700">{{ $b->penyewa->name ?? '-' }}</b>
                        · {{ $b->tanggal_mulai->format('d M') }} - {{ $b->tanggal_selesai->format('d M Y') }}
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <div class="text-sm font-extrabold text-slate-900">{{ $rp($b->total_biaya) }}</div>
                    @if($qris)
                        <div class="text-[11px] font-bold text-emerald-600 mt-0.5">+{{ $rp($b->pendapatan_estimasi) }} ke saldo pemilik saat selesai</div>
                        <div class="text-[10px] text-slate-400">Komisi Browly {{ $rp($b->komisi_estimasi) }} · dana ditahan Browly</div>
                    @else
                        <div class="text-[11px] font-bold text-rose-600 mt-0.5">&minus;{{ $rp($b->komisi_estimasi) }} komisi dipotong dari saldo saat selesai</div>
                        <div class="text-[10px] text-slate-400">Uang tunai diterima langsung oleh pemilik</div>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="py-14 text-center text-sm text-slate-400">Tidak ada transaksi yang sedang berjalan.</div>
    @endforelse
</div>
