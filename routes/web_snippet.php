<?php

use App\Models\Booking;
use App\Models\Message;
use Illuminate\Support\Facades\Route;

// Tambahkan route berikut ke dalam group middleware('auth') di routes/web.php

Route::middleware('auth')->group(function () {
    // Tandai 1 notifikasi sudah dibaca & buka halaman tujuan
    Route::get('/notifications/{id}/read', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? '/');
    })->name('notifications.read');

    // Tandai semua notifikasi sudah dibaca
    Route::post('/notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();

        return back();
    })->name('notifications.readAll');

    // Tandai chat pada 1 booking sudah dibaca (dipakai jika chat dibuka via Modal Pop-up)
    Route::post('/chat/{booking}/mark-read', function (Booking $booking) {
        abort_unless(in_array(auth()->id(), [$booking->owner_id, $booking->renter_id]), 403);

        $booking->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['status' => 'read']);
    })->name('chat.markRead');

    // Endpoint JSON untuk auto-update angka notifikasi & badge chat (Pemilik & Penyewa)
    Route::get('/notifications/poll', function () {
        $user = auth()->user();

        $unreadChatsPerBooking = Message::selectRaw('booking_id, COUNT(*) as total')
            ->whereHas('booking', function ($q) use ($user) {
                $q->where('owner_id', $user->id)
                    ->orWhere('renter_id', $user->id);
            })
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->groupBy('booking_id')
            ->pluck('total', 'booking_id');

        return response()->json([
            'unread_notifications' => $user->unreadNotifications()->count(),
            'unread_chats_total' => $unreadChatsPerBooking->sum(),
            'unread_chats_per_booking' => $unreadChatsPerBooking,
        ]);
    })->name('notifications.poll');
});
