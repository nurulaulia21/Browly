<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ChatMessage;
use App\Models\ChatRoom;
use App\Support\ChatUnread;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function show(string $code): View|RedirectResponse
    {
        $booking = Booking::with(['barang', 'penyewa', 'pemilik', 'chatRoom.messages.sender'])
            ->where('booking_code', $code)
            ->firstOrFail();

        $user = Auth::user();

        if ($user->id !== $booking->penyewa_id && $user->id !== $booking->pemilik_id && ! $user->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke ruang chat transaksi ini.');
        }

        if (! $booking->isChatActive()) {
            return redirect()->route('booking.show', $booking->booking_code)
                ->with('error', 'Ruang chat transaksi belum aktif. Sesuai aturan Browly, komunikasi chat hanya dapat dibuka setelah pembayaran transaksi dikonfirmasi.');
        }

        $chatRoom = $booking->chatRoom ?? ChatRoom::firstOrCreate([
            'booking_id' => $booking->id,
            'penyewa_id' => $booking->penyewa_id,
            'pemilik_id' => $booking->pemilik_id,
        ], ['is_active' => true]);

        ChatMessage::where('chat_room_id', $chatRoom->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => Carbon::now()]);

        $messages = $chatRoom->messages()->with('sender')->oldest()->get();
        $otherUser = $user->id === $booking->penyewa_id ? $booking->pemilik : $booking->penyewa;

        return view('chat.show', compact('booking', 'chatRoom', 'messages', 'otherUser'));
    }

    public function sendMessage(Request $request, string $code): RedirectResponse|JsonResponse
    {
        $booking = Booking::where('booking_code', $code)->firstOrFail();
        $user = Auth::user();

        if ($user->id !== $booking->penyewa_id && $user->id !== $booking->pemilik_id && ! $user->isAdmin()) {
            abort(403);
        }

        if (! $booking->isChatActive()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Chat belum aktif karena pembayaran belum selesai.'], 403);
            }

            return back()->with('error', 'Chat belum aktif karena pembayaran belum selesai.');
        }

        $request->validate([
            'pesan' => ['required', 'string', 'max:1000'],
        ]);

        $chatRoom = $booking->chatRoom;
        if (! $chatRoom) {
            $chatRoom = ChatRoom::create([
                'booking_id' => $booking->id,
                'penyewa_id' => $booking->penyewa_id,
                'pemilik_id' => $booking->pemilik_id,
                'is_active' => true,
            ]);
        }

        $message = ChatMessage::create([
            'chat_room_id' => $chatRoom->id,
            'sender_id' => $user->id,
            'pesan' => trim($request->pesan),
        ]);

        // Pengiriman lewat AJAX: kembalikan pesan agar langsung tampil tanpa memuat ulang halaman
        if ($request->expectsJson()) {
            return response()->json(['message' => $this->formatMessage($message, $user->id)]);
        }

        return redirect()->route('chat.show', $booking->booking_code)
            ->with('success', 'Pesan terkirim.');
    }

    /**
     * Ambil pesan baru (id > after) untuk pembaruan chat langsung tanpa reload halaman.
     */
    public function messages(Request $request, string $code): JsonResponse
    {
        $booking = Booking::with('chatRoom')->where('booking_code', $code)->firstOrFail();
        $user = Auth::user();

        if ($user->id !== $booking->penyewa_id && $user->id !== $booking->pemilik_id && ! $user->isAdmin()) {
            abort(403);
        }

        if (! $booking->isChatActive() || ! $booking->chatRoom) {
            return response()->json(['messages' => []]);
        }

        $room = $booking->chatRoom;
        $after = (int) $request->query('after', 0);

        $messages = ChatMessage::where('chat_room_id', $room->id)
            ->where('id', '>', $after)
            ->orderBy('id')
            ->get();

        // Tandai pesan lawan bicara sebagai terbaca
        ChatMessage::where('chat_room_id', $room->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => Carbon::now()]);

        return response()->json([
            'messages' => $messages->map(fn ($m) => $this->formatMessage($m, $user->id))->values(),
        ])->header('Cache-Control', 'no-store');
    }

    private function formatMessage(ChatMessage $m, int $userId): array
    {
        return [
            'id' => $m->id,
            'mine' => $m->sender_id === $userId,
            'pesan' => $m->pesan,
            'time' => $m->created_at->copy()->timezone(config('browly.zona_waktu', 'Asia/Makassar'))->format('H:i'),
        ];
    }

    /**
     * Jumlah pesan belum dibaca per transaksi (dipakai badge angka pada tombol chat).
     */
    public function unread(): JsonResponse
    {
        $counts = ChatUnread::counts(Auth::id(), true);

        return response()->json([
            'counts' => (object) $counts,
            'total' => array_sum($counts),
        ])->header('Cache-Control', 'no-store');
    }
}
