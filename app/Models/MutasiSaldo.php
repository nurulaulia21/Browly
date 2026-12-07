<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiSaldo extends Model
{
    protected $fillable = ['user_id', 'booking_id', 'tipe', 'jumlah', 'saldo_setelah', 'keterangan', 'referensi'];

    protected $casts = ['jumlah' => 'integer', 'saldo_setelah' => 'integer'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /** Label singkat untuk tampilan. */
    public function getLabelTipeAttribute(): string
    {
        return match ($this->tipe) {
            'pendapatan' => 'Pendapatan sewa',
            'komisi_tunai' => 'Komisi transaksi tunai',
            'penarikan' => 'Penarikan dana',
            'penarikan_ditolak' => 'Pengembalian dana',
            'setoran' => 'Setoran ke Browly',
            'penyesuaian' => 'Penyesuaian',
            default => ucfirst($this->tipe),
        };
    }
}
