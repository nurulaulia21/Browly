@props(['booking'])

{{-- Tombol Buka Chat untuk Dashboard Pemilik --}}
<a href="{{ route('chat.show', $booking->id) }}" 
   data-booking-chat-btn="{{ $booking->id }}"
   class="relative inline-flex items-center gap-2 bg-[#0F8A5F] hover:bg-[#0c724e] text-white text-sm font-medium px-4 py-2 rounded-lg transition">
    
    <!-- Ikon Chat -->
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
    </svg>
    <span>Buka Chat</span>

    <!-- Badge Angka Pesan Masuk di Pojok Kanan Atas Tombol -->
    @php
        $unreadChatCount = $booking->unread_messages_count ?? 0;
    @endphp
    <span data-chat-badge="{{ $booking->id }}"
          class="{{ $unreadChatCount > 0 ? 'flex' : 'hidden' }} absolute -top-2 -right-2 min-w-[22px] h-[22px] px-1.5 items-center justify-center rounded-full bg-red-500 text-white text-xs font-bold shadow-sm ring-2 ring-white">
        {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
    </span>
</a>
