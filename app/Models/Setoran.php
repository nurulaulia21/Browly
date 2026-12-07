<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setoran extends Model
{
    protected $table = 'setorans';

    protected $fillable = [
        'kode', 'user_id', 'jumlah', 'metode', 'status', 'bank_pengirim', 'nama_pengirim',
        'no_referensi', 'catatan', 'catatan_admin', 'diproses_oleh', 'diproses_at',
    ];

    protected $casts = ['jumlah' => 'integer', 'diproses_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function getLabelStatusAttribute(): string
    {
        return match ($this->status) {
            'MENUNGGU_PEMBAYARAN' => 'Menunggu pembayaran',
            'MENUNGGU_KONFIRMASI' => 'Menunggu konfirmasi admin',
            'DIKONFIRMASI' => 'Berhasil',
            'DITOLAK' => 'Ditolak',
            default => $this->status,
        };
    }
}
