<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\BrowlyNotification;
use Illuminate\Http\Request;

class ChatAndBookingControllerSnippet extends Controller
{
    /**
     * A. Halaman Transaksi Penyewa (Semua Transaksi, Menunggu Respon, Perlu Bayar, Sewa Berjalan, dll.)
     */
    public function indexRenterTransactions()
    {
        $bookings = Booking::with(['item', 'owner'])
            ->withCount('unreadMessages') // Wajib agar angka badge di tombol "Chat Pemilik" muncul
            ->where('renter_id', auth()->id())
            ->latest()
            ->get();

        return view('renter.transactions.index', compact('bookings'));
    }

    /**
     * B. Halaman Dashboard Pemilik (Booking Masuk, Barang Saya, Sewa Berjalan, Pengembalian & Denda)
     */
    public function indexOwnerBookings()
    {
        $bookings = Booking::with(['item', 'renter'])
            ->withCount('unreadMessages') // Wajib agar angka badge di tombol "Buka Chat" muncul
            ->where('owner_id', auth()->id())
            ->latest()
            ->get();

        return view('owner.bookings.index', compact('bookings'));
    }

    /**
     * C. Buka Ruang Chat (Halaman maupun AJAX/Modal)
     *    Langsung menandai semua pesan masuk dari lawan bicara sebagai sudah dibaca (is_read = true),
     *    sehingga angka badge di tombol chat langsung hilang setelah dibuka.
     */
    public function showChat(Booking $booking)
    {
        abort_unless(in_array(auth()->id(), [$booking->owner_id, $booking->renter_id]), 403);

        $booking->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $booking->messages()->with('sender')->oldest()->get();

        if (request()->expectsJson()) {
            return response()->json([
                'booking' => $booking,
                'messages' => $messages,
            ]);
        }

        return view('chat.show', compact('booking', 'messages'));
    }

    /**
     * D. Kirim Pesan Baru
     *    Otomatis tersimpan dengan is_read = false sehingga di sisi penerima akan muncul angka badge baru.
     */
    public function storeMessage(Request $request, Booking $booking)
    {
        abort_unless(in_array(auth()->id(), [$booking->owner_id, $booking->renter_id]), 403);

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $msg = $booking->messages()->create([
            'sender_id' => auth()->id(),
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['status' => 'ok', 'message' => $msg]);
        }

        return back();
    }

    /**
     * E. Trigger Notifikasi Lengkap (Pemilik, Penyewa, & Admin)
     */
    public function notifyOnNewBooking(Booking $booking): void
    {
        $booking->owner->notify(new BrowlyNotification(
            title: 'Booking Baru Masuk',
            message: "{$booking->renter->name} mengajukan sewa {$booking->item->name} ({$booking->code}).",
            url: route('owner.bookings.index', ['tab' => 'incoming']),
            category: 'booking',
            targetRole: 'owner'
        ));

        foreach (User::where('role', 'admin')->get() as $admin) {
            $admin->notify(new BrowlyNotification(
                title: 'Transaksi Baru Dibuat',
                message: "Booking {$booking->code} untuk {$booking->item->name} menunggu persetujuan pemilik.",
                url: route('admin.bookings.show', $booking->id),
                category: 'booking',
                targetRole: 'admin'
            ));
        }
    }

    public function notifyOnOwnerApproval(Booking $booking, bool $approved): void
    {
        $booking->renter->notify(new BrowlyNotification(
            title: $approved ? 'Pengajuan Sewa Disetujui!' : 'Pengajuan Sewa Ditolak',
            message: $approved
                ? "Pemilik menyetujui sewa {$booking->item->name} ({$booking->code}). Silakan lanjutkan pembayaran."
                : "Maaf, pengajuan sewa {$booking->item->name} ({$booking->code}) ditolak oleh pemilik.",
            url: route('renter.bookings.show', $booking->id),
            category: 'approval',
            targetRole: 'renter'
        ));
    }

    public function notifyOnPaymentSuccess(Booking $booking): void
    {
        $booking->owner->notify(new BrowlyNotification(
            title: 'Pembayaran Berhasil',
            message: "Pembayaran untuk {$booking->item->name} ({$booking->code}) telah lunas. Sewa berjalan.",
            url: route('owner.bookings.index', ['tab' => 'active']),
            category: 'payment',
            targetRole: 'owner'
        ));

        foreach (User::where('role', 'admin')->get() as $admin) {
            $admin->notify(new BrowlyNotification(
                title: 'Pembayaran Lunas',
                message: "Transaksi {$booking->code} ({$booking->item->name}) telah dibayar lunas.",
                url: route('admin.bookings.show', $booking->id),
                category: 'payment',
                targetRole: 'admin'
            ));
        }
    }
}
