@props(['booking', 'viewer' => 'penyewa', 'compact' => false])

@php
    $r = $booking->returnReminder();
    $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
    $tgl = $r ? $r['end']->locale('id')->translatedFormat('d M Y') : null;
    $isOwner = $viewer === 'pemilik';

    if ($r) {
        [$box, $icon, $title, $body] = match ($r['state']) {
            'overdue' => [
                'bg-rose-50 border-rose-300 text-rose-800',
                'alert-octagon',
                "Terlambat {$r['late_days']} hari dari batas pengembalian",
                $isOwner
                    ? "Batas pengembalian {$tgl} sudah lewat. Denda keterlambatan berjalan: <b>{$rp($r['fine'])}</b> ({$rp($r['fine_per_day'])} × {$r['late_days']} hari). Anda dapat menagihnya saat mengonfirmasi pengembalian."
                    : "Batas pengembalian {$tgl} sudah lewat. Denda keterlambatan berjalan: <b>{$rp($r['fine'])}</b> ({$rp($r['fine_per_day'])} × {$r['late_days']} hari). Denda bertambah {$rp($r['fine_per_day'])} setiap hari sampai barang dikembalikan, segera ajukan pengembalian.",
            ],
            'today' => [
                'bg-amber-50 border-amber-300 text-amber-900',
                'alarm-clock',
                $isOwner ? 'Hari ini batas pengembalian barang Anda' : 'Hari ini batas pengembalian barang',
                $isOwner
                    ? "Penyewa dijadwalkan mengembalikan barang hari ini ({$tgl}). Jika terlambat, denda {$rp($r['fine_per_day'])} per hari mulai berlaku besok."
                    : "Kembalikan barang hari ini ({$tgl}) agar tidak terkena denda. Mulai besok, keterlambatan dikenakan denda {$rp($r['fine_per_day'])} per hari.",
            ],
            default => [
                'bg-yellow-50 border-yellow-300 text-yellow-900',
                'bell-ring',
                $isOwner ? 'Besok batas pengembalian barang Anda' : 'Besok batas pengembalian barang',
                $isOwner
                    ? "Penyewa dijadwalkan mengembalikan barang besok ({$tgl})."
                    : "Siapkan barang untuk dikembalikan besok ({$tgl}). Keterlambatan dikenakan denda {$rp($r['fine_per_day'])} per hari.",
            ],
        };
    }
@endphp

@if($r)
    @if($compact)
        <div class="mt-3 px-3 py-2 rounded-xl border text-[11px] font-semibold flex items-start gap-2 {{ $box }}" role="alert">
            <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0 mt-px"></i>
            <div>
                <span class="font-extrabold">{{ $title }}.</span>
                @if($r['state'] === 'overdue')
                    Denda berjalan <b>{{ $rp($r['fine']) }}</b> ({{ $rp($r['fine_per_day']) }}/hari).
                @else
                    Batas: {{ $tgl }}.
                @endif
            </div>
        </div>
    @else
        <div class="p-5 rounded-3xl border shadow-xs mb-8 flex items-start gap-3.5 {{ $box }}" role="alert">
            <span class="w-10 h-10 rounded-2xl bg-white/70 flex items-center justify-center shrink-0">
                <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
            </span>
            <div>
                <h3 class="text-sm font-extrabold">{{ $title }}</h3>
                <p class="text-xs mt-1 leading-relaxed">{!! $body !!}</p>
            </div>
        </div>
    @endif
@endif
