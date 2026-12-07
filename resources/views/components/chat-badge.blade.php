@props(['booking'])

@php
    $unread = auth()->check() ? \App\Support\ChatUnread::forBooking(auth()->id(), $booking->booking_code) : 0;
@endphp
{{-- Angka kecil pesan masuk di pojok kanan atas tombol chat (induknya harus position: relative) --}}
<span data-chat-badge-code="{{ $booking->booking_code }}"
      title="Pesan belum dibaca"
      style="position:absolute;top:-9px;right:-9px;min-width:22px;height:22px;padding:0 6px;border-radius:9999px;background:#ef4444;color:#fff;font-size:11px;font-weight:800;line-height:1;align-items:center;justify-content:center;box-shadow:0 0 0 2px #fff,0 2px 6px rgba(239,68,68,.45);pointer-events:none;display:{{ $unread > 0 ? 'flex' : 'none' }};">{{ $unread > 99 ? '99+' : $unread }}</span>
