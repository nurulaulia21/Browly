<?php

use App\Http\Controllers\AdminKeuanganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardPemilikController;
use App\Http\Controllers\DashboardPenyewaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ModeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Borrowly Platform
|--------------------------------------------------------------------------
*/

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/media/barang/{file}', [MediaController::class, 'barang'])->where('file', '[A-Za-z0-9._\-]+')->name('media.barang');
Route::get('/avatar/{user}', [ProfileController::class, 'avatar'])->name('avatar.show');
Route::get('/pengguna/{user}', [\App\Http\Controllers\PenggunaController::class, 'show'])->whereNumber('user')->name('pengguna.show');
Route::get('/barangs', [BarangController::class, 'index'])->name('barangs.index');
Route::get('/barangs/{slug}', [BarangController::class, 'show'])->name('barangs.show');
Route::get('/barangs/{barang}/calendar', [BarangController::class, 'calendarData'])->name('barangs.calendar');
Route::post('/barangs/{barang}/check-availability', [BarangController::class, 'checkAvailability'])->name('barangs.check-availability');

// Autentikasi & Quick Demo Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Lupa password
    Route::get('/lupa-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'verify'])->middleware('throttle:6,1')->name('password.verify');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute Pengguna Terautentikasi (Auth)
Route::middleware('auth')->group(function () {
    // Profil akun & ubah password
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/foto', [ProfileController::class, 'uploadPhoto'])->name('profile.photo');
    Route::delete('/profil/foto', [ProfileController::class, 'deletePhoto'])->name('profile.photo.destroy');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Pusat Bantuan (penyewa & pemilik)
    Route::get('/bantuan', [\App\Http\Controllers\BantuanController::class, 'index'])->name('bantuan.index');
    Route::post('/bantuan', [\App\Http\Controllers\BantuanController::class, 'store'])->middleware('throttle:6,10')->name('bantuan.store');

    // Pilih mode pengguna: Penyewa atau Pemilik (bisa ditukar kapan saja)
    Route::get('/pilih-mode', [ModeController::class, 'pilih'])->name('mode.pilih');
    Route::post('/pilih-mode/{mode}', [ModeController::class, 'set'])->whereIn('mode', ['penyewa', 'pemilik'])->name('mode.set');

    // Booking
    Route::post('/barangs/{barang}/book', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{code}', [BookingController::class, 'show'])->name('booking.show');

    // Pembayaran Simulasi QRIS & Cash
    Route::get('/booking/{code}/pembayaran', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::post('/booking/{code}/pembayaran', [PembayaranController::class, 'process'])->name('pembayaran.process');

    // Chat Khusus Transaksi (Aktif hanya jika sudah dibayar)
    Route::get('/chat/unread', [ChatController::class, 'unread'])->name('chat.unread');
    Route::get('/booking/{code}/chat', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/booking/{code}/chat', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/booking/{code}/chat/messages', [ChatController::class, 'messages'])->name('chat.messages');

    // Pengembalian Barang
    Route::post('/booking/{booking}/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
    Route::post('/booking/{booking}/pengembalian/confirm', [PengembalianController::class, 'confirm'])->name('pengembalian.confirm');

    // Review & Rating
    Route::post('/booking/{booking}/review', [ReviewController::class, 'store'])->name('review.store');

    // Dashboard Penyewa
    Route::get('/dashboard/penyewa', [DashboardPenyewaController::class, 'index'])->name('penyewa.dashboard');

    // Dashboard & Manajemen Pemilik (Role: Pemilik / Admin)
    Route::middleware('role:pemilik,admin')->group(function () {
        Route::get('/dashboard/pemilik', [DashboardPemilikController::class, 'index'])->name('pemilik.dashboard');
        Route::post('/pemilik/booking/{booking}/approve', [DashboardPemilikController::class, 'approveBooking'])->name('pemilik.booking.approve');
        Route::post('/pemilik/booking/{booking}/reject', [DashboardPemilikController::class, 'rejectBooking'])->name('pemilik.booking.reject');

        // CRUD Barang
        Route::get('/pemilik/barang/create', [DashboardPemilikController::class, 'createBarang'])->name('pemilik.barang.create');
        Route::post('/pemilik/barang', [DashboardPemilikController::class, 'storeBarang'])->name('pemilik.barang.store');
        Route::get('/pemilik/barang/{barang}/edit', [DashboardPemilikController::class, 'editBarang'])->name('pemilik.barang.edit');
        Route::put('/pemilik/barang/{barang}', [DashboardPemilikController::class, 'updateBarang'])->name('pemilik.barang.update');
        Route::patch('/pemilik/barang/{barang}/toggle-status', [DashboardPemilikController::class, 'toggleStatus'])->name('pemilik.barang.toggle-status');
        Route::delete('/pemilik/barang/{barang}', [DashboardPemilikController::class, 'destroyBarang'])->name('pemilik.barang.destroy');

        // Blokir Kalender Ketersediaan
        Route::post('/pemilik/barang/{barang}/block-date', [DashboardPemilikController::class, 'blockDate'])->name('pemilik.barang.block-date');
        Route::delete('/pemilik/blocked-date/{blockedDate}', [DashboardPemilikController::class, 'deleteBlockedDate'])->name('pemilik.blocked-date.destroy');

        // Keuangan pemilik: saldo, mutasi, penarikan, setoran ke Browly
        Route::get('/keuangan', [KeuanganController::class, 'index'])->name('pemilik.keuangan.index');
        Route::get('/keuangan/tarik', [KeuanganController::class, 'tarikForm'])->name('pemilik.keuangan.tarik');
        Route::post('/keuangan/tarik', [KeuanganController::class, 'tarikStore'])->name('pemilik.keuangan.tarik.store');
        Route::get('/keuangan/setor', [KeuanganController::class, 'setorForm'])->name('pemilik.keuangan.setor');
        Route::post('/keuangan/setor', [KeuanganController::class, 'setorStore'])->name('pemilik.keuangan.setor.store');
        Route::get('/keuangan/setor/{setoran}', [KeuanganController::class, 'setorShow'])->name('pemilik.keuangan.setor.show');
        Route::post('/keuangan/setor/{setoran}/qris', [KeuanganController::class, 'setorQris'])->name('pemilik.keuangan.setor.qris');
        Route::post('/keuangan/setor/{setoran}/transfer', [KeuanganController::class, 'setorTransfer'])->name('pemilik.keuangan.setor.transfer');
    });

    // Dashboard Admin (Role: Admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard/admin', [DashboardAdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/bantuan', [\App\Http\Controllers\AdminBantuanController::class, 'index'])->name('admin.bantuan.index');
        Route::patch('/admin/bantuan/{tiket}', [\App\Http\Controllers\AdminBantuanController::class, 'update'])->name('admin.bantuan.update');
        Route::post('/admin/kategori', [DashboardAdminController::class, 'storeKategori'])->name('admin.kategori.store');
        Route::post('/admin/lokasi', [DashboardAdminController::class, 'storeLokasi'])->name('admin.lokasi.store');
        Route::delete('/admin/user/{user}', [DashboardAdminController::class, 'deleteUser'])->name('admin.user.destroy');
        Route::patch('/admin/barang/{barang}/toggle', [DashboardAdminController::class, 'toggleBarangStatus'])->name('admin.barang.toggle');

        // Keuangan platform (admin)
        Route::get('/admin/keuangan', [AdminKeuanganController::class, 'index'])->name('admin.keuangan');
        Route::post('/admin/keuangan/kas/tarik', [AdminKeuanganController::class, 'kasTarik'])->name('admin.keuangan.kas.tarik');
        Route::post('/admin/keuangan/kas/setor', [AdminKeuanganController::class, 'kasSetor'])->name('admin.keuangan.kas.setor');
        Route::post('/admin/keuangan/penarikan/{penarikan}/selesai', [AdminKeuanganController::class, 'penarikanSelesai'])->name('admin.keuangan.penarikan.selesai');
        Route::post('/admin/keuangan/penarikan/{penarikan}/tolak', [AdminKeuanganController::class, 'penarikanTolak'])->name('admin.keuangan.penarikan.tolak');
        Route::post('/admin/keuangan/setoran/{setoran}/konfirmasi', [AdminKeuanganController::class, 'setoranKonfirmasi'])->name('admin.keuangan.setoran.konfirmasi');
        Route::post('/admin/keuangan/setoran/{setoran}/tolak', [AdminKeuanganController::class, 'setoranTolak'])->name('admin.keuangan.setoran.tolak');
    });
});

// Halaman tidak ditemukan: lewat grup web agar sesi/login tetap terbaca di halaman 404.
Route::fallback(fn () => abort(404));
