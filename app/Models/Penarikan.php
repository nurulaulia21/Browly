<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penarikan extends Model
{
    protected $fillable = [
        'kode', 'user_id', 'jumlah', 'tipe_tujuan', 'nama_tujuan', 'nomor_tujuan', 'atas_nama',
        'status', 'no_referensi', 'catatan_admin', 'diproses_oleh', 'diproses_at',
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
            'MENUNGGU' => 'Menunggu diproses',
            'SELESAI' => 'Sudah ditransfer',
            'DITOLAK' => 'Ditolak',
            default => $this->status,
        };
    }
}
