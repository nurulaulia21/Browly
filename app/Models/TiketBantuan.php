<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TiketBantuan extends Model
{
    use HasFactory;

    protected $table = 'tiket_bantuans';

    public const KATEGORI = [
        'booking' => 'Booking / Transaksi',
        'pembayaran' => 'Pembayaran',
        'pengembalian' => 'Pengembalian & Denda',
        'akun' => 'Akun & Profil',
        'lainnya' => 'Lainnya',
    ];

    public const STATUS = [
        'baru' => 'Baru',
        'diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'kode', 'user_id', 'booking_id', 'kategori', 'subjek', 'pesan',
        'status', 'balasan', 'dibalas_oleh', 'dibalas_at', 'balasan_dilihat',
    ];

    protected $casts = [
        'dibalas_at' => 'datetime',
        'balasan_dilihat' => 'boolean',
    ];

    public static function buatKode(): string
    {
        do {
            $kode = 'BTN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibalas_oleh');
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }
}
