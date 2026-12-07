@php
    $unreadCount = auth()->user()->unreadNotifications->count();
    $notifications = auth()->user()->notifications()->latest()->take(12)->get();
@endphp

<div x-data="{ openNotif: false }" class="relative">
    <!-- Tombol Ikon Lonceng di Pojok Atas -->
    <button @click="openNotif = !openNotif" 
            type="button"
            aria-label="Notifikasi"
            class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-full transition focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" 
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>

        <!-- Badge Angka Notifikasi Belum Dibaca -->
        <span id="navbar-notif-badge" 
              class="{{ $unreadCount > 0 ? 'flex' : 'hidden' }} absolute top-1 right-1 min-w-[18px] h-[18px] px-1 items-center justify-center rounded-full bg-red-500 text-white text-[11px] font-bold ring-2 ring-white">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    </button>

    <!-- Dropdown Panel Notifikasi -->
    <div x-show="openNotif" 
         @click.away="openNotif = false"
         x-transition
         style="display: none;"
         class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden z-50">
        
        <!-- Header Dropdown -->
        <div class="px-4 py-3 bg-gray-50/80 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="font-semibold text-gray-800 text-sm">Notifikasi</span>
                @if($unreadCount > 0)
                    <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-0.5 rounded-full">
                        {{ $unreadCount }} Baru
                    </span>
                @endif
            </div>
            @if($unreadCount > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-[#0F8A5F] hover:underline font-medium">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <!-- Daftar Item Notifikasi -->
        <div class="max-h-96 overflow-y-auto divide-y divide-gray-100">
            @forelse($notifications as $notif)
                <a href="{{ route('notifications.read', $notif->id) }}" 
                   class="block px-4 py-3 hover:bg-gray-50 transition {{ is_null($notif->read_at) ? 'bg-emerald-50/40' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-1.5">
                                @php
                                    $roleBadge = match($notif->data['target_role'] ?? 'user') {
                                        'owner'  => ['label' => 'Pemilik', 'class' => 'bg-blue-50 text-blue-600'],
                                        'renter' => ['label' => 'Penyewa', 'class' => 'bg-amber-50 text-amber-600'],
                                        'admin'  => ['label' => 'Admin',   'class' => 'bg-purple-50 text-purple-600'],
                                        default  => ['label' => 'Info',    'class' => 'bg-gray-100 text-gray-600'],
                                    };
                                @endphp
                                <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded {{ $roleBadge['class'] }}">
                                    {{ $roleBadge['label'] }}
                                </span>
                                <p class="text-sm font-semibold text-gray-800 line-clamp-1">
                                    {{ $notif->data['title'] ?? 'Notifikasi' }}
                                </p>
                            </div>
                            <p class="text-xs text-gray-600 mt-1 leading-relaxed">
                                {{ $notif->data['message'] ?? '' }}
                            </p>
                            <span class="text-[11px] text-gray-400 mt-1 block">
                                {{ $notif->created_at->diffForHumans() }}
                            </span>
                        </div>

                        @if(is_null($notif->read_at))
                            <span class="w-2 h-2 rounded-full bg-[#0F8A5F] mt-1.5 shrink-0"></span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="py-10 text-center text-gray-400 text-sm">
                    Belum ada notifikasi masuk.
                </div>
            @endforelse
        </div>
    </div>
</div>
