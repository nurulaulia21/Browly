@props(['booking', 'viewer' => 'penyewa', 'recorded' => false])

@php
    $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
    $pg = $booking->pengembalian;
    $dendas = $booking->relationLoaded('dendas') ? $booking->dendas : $booking->dendas()->get();
    $menunggu = $booking->status === 'DIKEMBALIKAN' && $pg;
    if ($menunggu) {
        $late = $pg->lateDays();
        $perHari = \App\Models\Pengembalian::dendaPerHari();
        $fine = $pg->lateFine();
        $batas = \Carbon\Carbon::parse($booking->tanggal_selesai)->locale('id')->translatedFormat('d M Y');
        $aktual = $pg->tanggal_pengembalian_aktual->locale('id')->translatedFormat('d M Y');
    }
@endphp

@if($menunggu)
    @if($late > 0)
        <div class="mt-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 flex items-start gap-2.5" role="status">
            <i data-lucide="alert-octagon" class="w-4 h-4 text-rose-600 shrink-0 mt-px"></i>
            <div>
                <div class="font-extrabold">Denda keterlambatan: {{ $rp($fine) }}</div>
                <div class="text-[11px] mt-0.5 leading-relaxed">
                    {{ $late }} hari terlambat × {{ $rp($perHari) }} per hari (batas {{ $batas }}, dikembalikan {{ $aktual }}).
                    Menunggu konfirmasi pemilik, nominal akhir ditetapkan pemilik saat konfirmasi.
                </div>
            </div>
        </div>
    @else
        <div class="mt-4 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex items-start gap-2.5" role="status">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-px"></i>
            <div>
                <div class="font-extrabold">Dikembalikan tepat waktu, tidak ada denda keterlambatan</div>
                <div class="text-[11px] mt-0.5 leading-relaxed">Menunggu konfirmasi pemilik. Denda kerusakan hanya ada jika pemilik menemukan kerusakan pada barang.</div>
            </div>
        </div>
    @endif
@endif

@if($recorded && $dendas->count() > 0)
    <div class="mt-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
        <div class="flex items-center justify-between gap-2 mb-2">
            <span class="font-extrabold flex items-center gap-1.5">
                <i data-lucide="alert-octagon" class="w-4 h-4 text-rose-600"></i> Denda Transaksi
            </span>
            <strong>{{ $rp($dendas->sum('nominal')) }}</strong>
        </div>
        <ul class="space-y-1.5">
            @foreach($dendas as $d)
                <li class="flex items-center justify-between gap-3 text-[11px]">
                    <span>
                        {{ $d->jenis_label }}
                        <span class="text-rose-600">({{ $d->status_pembayaran === 'sudah_dibayar' ? 'sudah dibayar' : 'belum dibayar' }})</span>
                    </span>
                    <span class="font-bold">{{ $rp($d->nominal) }}</span>
                </li>
            @endforeach
        </ul>
    </div>
@endif
