<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\BrowlyNotification;

class ChatAndBookingExamples extends Controller
{
    /**
     * 1. Contoh mengambil daftar booking beserta jumlah chat belum dibaca
     *    (Untuk tab Booking Masuk, Sewa Berjalan, Pengembalian & Denda, maupun Riwayat Penyewa)
     */
    public function indexOwnerBookings()
    {
        $bookings = Booking::with(['item', 'renter', 'owner'])
            ->withCount('unreadMessages') // Menghasilkan $booking->unread_messages_count
            ->where('owner_id', auth()->id())
            ->latest()
            ->get();

        return view('owner.bookings.index', compact('bookings'));
    }

    /**
     * 2. Tandai semua pesan dari lawan bicara sebagai sudah dibaca saat tombol "Buka Chat" diklik
     */
    public function showChat(Booking $booking)
    {
        $booking->messages()
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = $booking->messages()->with('sender')->get();

        return view('chat.show', compact('booking', 'messages'));
    }

    /**
     * 3. Trigger Notifikasi saat Penyewa mengajukan sewa baru (Kirim ke Pemilik & Admin)
     */
    public function notifyOnNewBooking(Booking $booking): void
    {
        // Notifikasi ke Pemilik Barang
        $booking->owner->notify(new BrowlyNotification(
            title: 'Booking Baru Masuk',
            message: "{$booking->renter->name} mengajukan sewa {$booking->item->name} ({$booking->code}).",
            url: route('owner.bookings.index', ['tab' => 'incoming']),
            category: 'booking',
            targetRole: 'owner'
        ));

        // Notifikasi ke Semua Admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new BrowlyNotification(
                title: 'Transaksi Baru Dibuat',
                message: "Booking {$booking->code} untuk {$booking->item->name} menunggu persetujuan pemilik.",
                url: route('admin.bookings.show', $booking->id),
                category: 'booking',
                targetRole: 'admin'
            ));
        }
    }

    /**
     * 4. Trigger Notifikasi saat Pemilik menyetujui atau menolak sewa (Kirim ke Penyewa)
     */
    public function notifyOnOwnerDecision(Booking $booking, bool $isApproved): void
    {
        if ($isApproved) {
            $booking->renter->notify(new BrowlyNotification(
                title: 'Pengajuan Sewa Disetujui!',
                message: "Pemilik menyetujui sewa {$booking->item->name} ({$booking->code}). Silakan lanjutkan pembayaran.",
                url: route('renter.bookings.show', $booking->id),
                category: 'approval',
                targetRole: 'renter'
            ));
        } else {
            $booking->renter->notify(new BrowlyNotification(
                title: 'Pengajuan Sewa Ditolak',
                message: "Maaf, pengajuan sewa {$booking->item->name} ({$booking->code}) tidak dapat disetujui pemilik.",
                url: route('renter.bookings.show', $booking->id),
                category: 'approval',
                targetRole: 'renter'
            ));
        }
    }

    /**
     * 5. Trigger Notifikasi saat Pembayaran Berhasil (Kirim ke Pemilik & Admin)
     */
    public function notifyOnPaymentSuccess(Booking $booking): void
    {
        $booking->owner->notify(new BrowlyNotification(
            title: 'Pembayaran Berhasil',
            message: "Pembayaran untuk {$booking->item->name} ({$booking->code}) telah lunas. Sewa berjalan.",
            url: route('owner.bookings.index', ['tab' => 'active']),
            category: 'payment',
            targetRole: 'owner'
        ));

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new BrowlyNotification(
                title: 'Pembayaran Lunas',
                message: "Transaksi {$booking->code} ({$booking->item->name}) telah dibayar lunas.",
                url: route('admin.bookings.show', $booking->id),
                category: 'payment',
                targetRole: 'admin'
            ));
        }
    }

    /**
     * 6. Trigger Notifikasi saat Pengembalian / Selesai / Denda (Kirim ke Pemilik, Penyewa & Admin)
     */
    public function notifyOnReturnCompleted(Booking $booking, int $fineAmount = 0): void
    {
        $fineText = $fineAmount > 0 ? ' dengan denda Rp'.number_format($fineAmount, 0, ',', '.') : '';

        $booking->renter->notify(new BrowlyNotification(
            title: 'Pengembalian Dikonfirmasi',
            message: "Barang {$booking->item->name} ({$booking->code}) telah dikonfirmasi kembali{$fineText}.",
            url: route('renter.bookings.show', $booking->id),
            category: 'return',
            targetRole: 'renter'
        ));

        if ($fineAmount > 0) {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new BrowlyNotification(
                    title: 'Catatan Denda Pengembalian',
                    message: "Booking {$booking->code} selesai{$fineText}.",
                    url: route('admin.bookings.show', $booking->id),
                    category: 'return',
                    targetRole: 'admin'
                ));
            }
        }
    }
}
