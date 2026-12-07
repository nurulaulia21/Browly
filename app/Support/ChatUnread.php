<?php

namespace App\Support;

use App\Models\ChatMessage;

/**
 * Hitung pesan chat yang belum dibaca per transaksi untuk seorang pengguna.
 * Satu query per request (hasil disimpan sementara), dipakai badge angka pada semua tombol chat.
 */
class ChatUnread
{
    private static array $cache = [];

    /** @return array<string,int> [booking_code => jumlah pesan belum dibaca] */
    public static function counts(int $userId, bool $fresh = false): array
    {
        if ($fresh || ! isset(self::$cache[$userId])) {
            self::$cache[$userId] = ChatMessage::query()
                ->join('chat_rooms', 'chat_rooms.id', '=', 'chat_messages.chat_room_id')
                ->join('bookings', 'bookings.id', '=', 'chat_rooms.booking_id')
                ->where('chat_messages.sender_id', '!=', $userId)
                ->whereNull('chat_messages.read_at')
                ->where(function ($q) use ($userId) {
                    $q->where('chat_rooms.penyewa_id', $userId)->orWhere('chat_rooms.pemilik_id', $userId);
                })
                ->groupBy('bookings.booking_code')
                ->selectRaw('bookings.booking_code as code, count(*) as total')
                ->pluck('total', 'code')
                ->map(fn ($n) => (int) $n)
                ->all();
        }

        return self::$cache[$userId];
    }

    public static function forBooking(int $userId, string $bookingCode): int
    {
        return self::counts($userId)[$bookingCode] ?? 0;
    }
}
