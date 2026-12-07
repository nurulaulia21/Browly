@props(['booking'])

{{-- Tombol Chat Pemilik untuk Halaman Transaksi Penyewa --}}
<a href="{{ route('chat.show', $booking->id) }}" 
   data-booking-chat-btn="{{ $booking->id }}"
   class="relative w-full inline-flex items-center justify-center gap-2 bg-[#111827] hover:bg-[#1f2937] text-white text-sm font-medium px-4 py-2.5 rounded-xl transition">
    
    <!-- Ikon Chat Hijau -->
    <svg class="w-4 h-4 text-[#10B981]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
    </svg>
    <span>Chat Pemilik</span>

    <!-- Badge Angka Pesan Masuk di Pojok Kanan Atas Tombol -->
    @php
        $unreadChatCount = $booking->unread_messages_count ?? 0;
    @endphp
    <span data-chat-badge="{{ $booking->id }}"
          class="{{ $unreadChatCount > 0 ? 'flex' : 'hidden' }} absolute -top-2 -right-2 min-w-[22px] h-[22px] px-1.5 items-center justify-center rounded-full bg-red-500 text-white text-xs font-bold shadow-sm ring-2 ring-white">
        {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
    </span>
</a>
