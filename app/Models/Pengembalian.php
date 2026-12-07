<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'tanggal_pengembalian_aktual',
        'kondisi_barang',
        'catatan',
        'hari_keterlambatan',
        'foto_bukti',
        'status',
    ];

    protected $casts = [
        'tanggal_pengembalian_aktual' => 'datetime',
        'hari_keterlambatan' => 'integer',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function dendas(): HasMany
    {
        return $this->hasMany(Denda::class);
    }

    /**
     * Selisih hari kalender antara tanggal pengembalian aktual dan batas pengembalian (tanggal selesai sewa).
     * Dikembalikan 1 hari setelah batas = terlambat 1 hari. Tepat waktu / lebih cepat = 0.
     */
    public static function hitungHariTerlambat(Carbon|string $batasPengembalian, Carbon|string $tanggalAktual): int
    {
        $end = Carbon::parse($batasPengembalian)->startOfDay();
        $actual = Carbon::parse($tanggalAktual)->startOfDay();

        return max(0, (int) round($end->diffInDays($actual, false)));
    }

    public function calculateLateDays(Carbon|string $expectedEndDate): int
    {
        return self::hitungHariTerlambat($expectedEndDate, $this->tanggal_pengembalian_aktual);
    }

    /** Hari terlambat dihitung ulang dari tanggal (bukan dari nilai tersimpan, agar data lama ikut benar). */
    public function lateDays(): int
    {
        if (! $this->tanggal_pengembalian_aktual || ! $this->booking) {
            return max(0, (int) $this->hari_keterlambatan);
        }

        return self::hitungHariTerlambat($this->booking->tanggal_selesai, $this->tanggal_pengembalian_aktual);
    }

    public static function dendaPerHari(): int
    {
        return (int) config('browly.denda_keterlambatan_per_hari', 20000);
    }

    /** Denda keterlambatan otomatis = hari terlambat × tarif denda per hari yang ditetapkan Browly. */
    public function lateFine(): int
    {
        return $this->lateDays() * self::dendaPerHari();
    }
}
