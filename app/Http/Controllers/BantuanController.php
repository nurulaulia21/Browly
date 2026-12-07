<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TiketBantuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BantuanController extends Controller
{
    /**
     * Pusat Bantuan untuk penyewa & pemilik. Tab awal mengikuti mode yang sedang aktif.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        // Admin yang menerima pengajuan bantuan, bukan yang meminta: arahkan ke kotak masuk
        if ($user->isAdmin()) {
            return redirect()->route('admin.bantuan.index');
        }

        // Hanya tampilkan bantuan sesuai mode yang sedang aktif (pemilik / penyewa).
        $mode = session('mode') === 'pemilik' ? 'pemilik' : 'penyewa';

        $tikets = collect();
        $bookingsUser = collect();
        $balasanBaruIds = [];

        if (! $user->isAdmin()) {
            $tikets = TiketBantuan::with(['booking.barang', 'admin'])
                ->where('user_id', $user->id)
                ->latest()
                ->limit(20)
                ->get();

            $balasanBaruIds = $tikets->where('balasan_dilihat', false)->pluck('id')->all();
            if ($balasanBaruIds) {
                // Pengguna sudah membuka halaman ini: tandai balasan admin sebagai sudah dilihat
                TiketBantuan::whereIn('id', $balasanBaruIds)->update(['balasan_dilihat' => true]);
            }

            $bookingsUser = Booking::with('barang:id,nama_barang')
                ->where(fn ($q) => $q->where('penyewa_id', $user->id)->orWhere('pemilik_id', $user->id))
                ->latest()
                ->limit(30)
                ->get(['id', 'booking_code', 'barang_id']);
        }

        return view('bantuan.index', [
            'tabAwal' => $mode,
            'komisi' => rtrim(rtrim(number_format((float) config('browly.komisi_persen', 10), 2, ',', ''), '0'), ','),
            'tarifKm' => (int) config('browly.tarif_pengantaran_per_km', 2000),
            'minTarik' => (int) config('browly.minimal_penarikan', 10000),
            'minSetor' => (int) config('browly.minimal_setoran', 10000),
            'maxHari' => \App\Services\BookingService::MAX_DURASI_HARI,
            'kontakEmail' => config('browly.bantuan.email'),
            'kontakWa' => config('browly.bantuan.whatsapp'),
            'tikets' => $tikets,
            'bookingsUser' => $bookingsUser,
            'balasanBaruIds' => $balasanBaruIds,
        ]);
    }

    /** Pengguna mengajukan bantuan; pengajuan masuk ke kotak masuk admin Browly. */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return back()->with('error', 'Akun admin tidak dapat mengajukan bantuan.');
        }

        $data = $request->validate([
            'kategori' => ['required', Rule::in(array_keys(TiketBantuan::KATEGORI))],
            'booking_code' => ['nullable', 'string', 'max:50'],
            'subjek' => ['required', 'string', 'max:120'],
            'pesan' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'kategori.required' => 'Pilih kategori masalah.',
            'kategori.in' => 'Kategori tidak valid.',
            'subjek.required' => 'Judul masalah wajib diisi.',
            'subjek.max' => 'Judul maksimal 120 karakter.',
            'pesan.required' => 'Jelaskan masalah Anda.',
            'pesan.min' => 'Penjelasan minimal 10 karakter agar admin memahami masalahnya.',
            'pesan.max' => 'Penjelasan maksimal 2000 karakter.',
        ]);

        $bookingId = null;
        if (! empty($data['booking_code'])) {
            $booking = Booking::where('booking_code', $data['booking_code'])
                ->where(fn ($q) => $q->where('penyewa_id', $user->id)->orWhere('pemilik_id', $user->id))
                ->first();

            if (! $booking) {
                throw ValidationException::withMessages(['booking_code' => 'Transaksi tidak ditemukan pada akun Anda.']);
            }
            $bookingId = $booking->id;
        }

        $tiket = TiketBantuan::create([
            'kode' => TiketBantuan::buatKode(),
            'user_id' => $user->id,
            'booking_id' => $bookingId,
            'kategori' => $data['kategori'],
            'subjek' => trim($data['subjek']),
            'pesan' => trim($data['pesan']),
            'status' => 'baru',
        ]);

        return redirect()->route('bantuan.index')
            ->with('success', "Pengajuan bantuan {$tiket->kode} terkirim ke admin Browly. Pantau statusnya di bagian Pengajuan Bantuan Saya.");
    }
}
