<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Penarikan dan setoran dana pada kas virtual Browly yang dilakukan admin. */
class KasTransaksi extends Model
{
    protected $table = 'kas_transaksis';

    protected $fillable = [
        'kode', 'jenis', 'jumlah', 'tipe_tujuan', 'nama_tujuan', 'nomor_tujuan', 'atas_nama',
        'no_referensi', 'catatan', 'kas_setelah', 'admin_id',
    ];

    protected $casts = ['jumlah' => 'integer', 'kas_setelah' => 'integer'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function getLabelJenisAttribute(): string
    {
        return $this->jenis === 'tarik' ? 'Penarikan Kas' : 'Setoran ke Kas';
    }
}
