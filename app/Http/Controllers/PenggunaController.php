<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Booking;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    /**
     * Profil publik pengguna: foto, nama, dan daftar barang yang disewakannya.
     * Data pribadi (email, nomor HP, alamat lengkap) sengaja tidak ditampilkan.
     */
    public function show(User $user): View
    {
        abort_if($user->isAdmin(), 404);

        $barangs = Barang::with(['kategori', 'lokasi'])
            ->where('user_id', $user->id)
            ->where('status', 'tersedia')
            ->latest()
            ->get();

        $semuaBarangId = Barang::where('user_id', $user->id)->pluck('id');

        $stats = [
            'barang' => $barangs->count(),
            'selesai' => Booking::where('pemilik_id', $user->id)->where('status', 'SELESAI')->count(),
            'rating' => round((float) Review::whereIn('barang_id', $semuaBarangId)->avg('rating'), 1),
            'ulasan' => Review::whereIn('barang_id', $semuaBarangId)->count(),
        ];

        return view('pengguna.show', [
            'pengguna' => $user->loadMissing('lokasi'),
            'barangs' => $barangs,
            'stats' => $stats,
        ]);
    }
}
