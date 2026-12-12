@props(['user' => null, 'size' => 40, 'radius' => '9999px'])

{{-- Foto profil pengguna; bila belum punya foto, tampil inisial. Dipakai di semua tempat yang menampilkan profil. --}}
@php
    $px = (int) $size;
    $nama = $user->name ?? 'Pengguna';
    $inisial = strtoupper(mb_substr($nama, 0, 2));
    $url = $user->avatar_url ?? null;
    $paleta = [
        'linear-gradient(135deg,#6366f1,#4338ca)',
        'linear-gradient(135deg,#10b981,#0d9488)',
        'linear-gradient(135deg,#f59e0b,#d97706)',
        'linear-gradient(135deg,#ec4899,#be185d)',
        'linear-gradient(135deg,#0ea5e9,#0369a1)',
    ];
    $warna = $paleta[(int) ($user->id ?? 0) % count($paleta)];
    $gaya = "width:{$px}px;height:{$px}px;min-width:{$px}px;border-radius:{$radius};flex-shrink:0;";
@endphp
@if($url)
    <img src="{{ $url }}" alt="Foto profil {{ $nama }}" loading="lazy" {{ $attributes }}
         style="{{ $gaya }}object-fit:cover;box-shadow:0 0 0 2px rgba(255,255,255,.85),0 1px 3px rgba(15,23,42,.2);">
@else
    <span {{ $attributes }} aria-label="{{ $nama }}"
          style="{{ $gaya }}display:inline-flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:{{ max(10, round($px * 0.36)) }}px;background:{{ $warna }};box-shadow:0 0 0 2px rgba(255,255,255,.85),0 1px 3px rgba(15,23,42,.2);">{{ $inisial }}</span>
@endif
