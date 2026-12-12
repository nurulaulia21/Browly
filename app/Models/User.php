<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'lokasi_id',
        'alamat_lengkap',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'saldo' => 'integer',
        ];
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }

    public function bookingsAsPenyewa(): HasMany
    {
        return $this->hasMany(Booking::class, 'penyewa_id');
    }

    public function bookingsAsPemilik(): HasMany
    {
        return $this->hasMany(Booking::class, 'pemilik_id');
    }

    public function reviewsGiven(): HasMany
    {
        return $this->hasMany(Review::class, 'penyewa_id');
    }

    public function reviewsReceived(): HasMany
    {
        return $this->hasMany(Review::class, 'pemilik_id');
    }

    /** URL foto profil (null jika belum ada). Disajikan lewat route, tanpa perlu storage:link. */
    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar) {
            return null;
        }

        // Foto yang tersimpan di Cloudinary berupa URL penuh
        if (str_starts_with($this->avatar, 'http')) {
            return \App\Support\CloudStorage::optimasi($this->avatar, 'f_auto,q_auto,w_256,h_256,c_fill');
        }

        return route('avatar.show', ['user' => $this->id, 'v' => $this->updated_at?->timestamp]);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Hanya ada 2 jenis akun: admin dan pengguna.
     * Pengguna dapat berperan sebagai penyewa ATAU pemilik (dipilih setelah login).
     * Role lama ('penyewa'/'pemilik') tetap dianggap pengguna.
     */
    public function isPengguna(): bool
    {
        return ! $this->isAdmin();
    }

    // ---------------- Keuangan (dompet virtual) ----------------
    // Catatan: 'saldo' sengaja TIDAK ada di $fillable; hanya diubah lewat KeuanganService.

    public function mutasiSaldos(): HasMany
    {
        return $this->hasMany(MutasiSaldo::class);
    }

    public function penarikans(): HasMany
    {
        return $this->hasMany(Penarikan::class);
    }

    public function setorans(): HasMany
    {
        return $this->hasMany(Setoran::class);
    }
}
