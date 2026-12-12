<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /** Seed data master (lokasi, kategori) dan akun Admin Borrowly saja. */
    public function run(): void
    {
        $lokasiData = [
            ['kota' => 'Makassar', 'kecamatan' => 'Panakkukang'],
            ['kota' => 'Makassar', 'kecamatan' => 'Rappocini'],
            ['kota' => 'Makassar', 'kecamatan' => 'Tamalanrea'],
            ['kota' => 'Makassar', 'kecamatan' => 'Mariso'],
            ['kota' => 'Makassar', 'kecamatan' => 'Ujung Pandang'],
            ['kota' => 'Gowa', 'kecamatan' => 'Somba Opu'],
        ];

        foreach ($lokasiData as $data) {
            Lokasi::firstOrCreate($data);
        }

        $kategoriData = [
            ['nama' => 'Fotografi & Kamera', 'slug' => 'fotografi-kamera', 'icon' => 'camera', 'deskripsi' => 'Kamera DSLR, mirrorless, lensa, tripod, dan perlengkapan foto/video.'],
            ['nama' => 'Camping & Outdoor', 'slug' => 'camping-outdoor', 'icon' => 'tent', 'deskripsi' => 'Tenda dome, carrier, matras, kompor portable, dan perlengkapan outdoor.'],
            ['nama' => 'Elektronik & Presentasi', 'slug' => 'elektronik-presentasi', 'icon' => 'projector', 'deskripsi' => 'Proyektor LCD, layar, mic wireless, dan perlengkapan presentasi.'],
            ['nama' => 'Pesta & Acara', 'slug' => 'pesta-acara', 'icon' => 'party-popper', 'deskripsi' => 'Speaker portable, sound system, lampu disko, dan dekorasi acara.'],
            ['nama' => 'Peralatan & Perkakas', 'slug' => 'peralatan-perkakas', 'icon' => 'wrench', 'deskripsi' => 'Bor listrik, tangga lipat, dan perkakas rumah tangga.'],
        ];

        foreach ($kategoriData as $data) {
            Kategori::firstOrCreate(['slug' => $data['slug']], $data);
        }

        $panakkukang = Lokasi::where('kota', 'Makassar')->where('kecamatan', 'Panakkukang')->first();

        // Akun admin dibuat HANYA bila belum ada, sehingga password yang sudah diganti lewat menu Profil
        // tidak ikut di-reset setiap seeder dijalankan (misalnya otomatis saat deploy).
        // Email dan password awal bisa diatur lewat Environment Variables: ADMIN_EMAIL dan ADMIN_PASSWORD.
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@borrowly.test')],
            [
                'name' => 'Admin Borrowly',
                'phone' => '08111223344',
                'role' => 'admin',
                'lokasi_id' => $panakkukang?->id,
                'alamat_lengkap' => 'Jl. Boulevard No. 12, Panakkukang, Makassar',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            ]
        );
    }
}
