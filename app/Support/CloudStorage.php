<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Penyimpanan foto unggahan (foto barang & foto profil).
 *
 * - Bila CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, dan CLOUDINARY_API_SECRET diisi, foto disimpan di Cloudinary
 *   (permanen, tidak hilang saat deploy ulang di Vercel) dan yang tersimpan di database adalah alamat URL-nya.
 * - Bila belum diisi (misalnya saat pengembangan lokal), foto disimpan di disk "public" seperti biasa.
 *
 * Memakai HTTP biasa, sehingga tidak butuh paket tambahan.
 */
class CloudStorage
{
    public static function aktif(): bool
    {
        $c = config('services.cloudinary');

        return filled($c['cloud'] ?? null) && filled($c['key'] ?? null) && filled($c['secret'] ?? null);
    }

    /** Simpan foto; kembalikan URL (Cloudinary) atau path relatif (disk lokal). */
    public static function simpan(UploadedFile $file, string $folder): string
    {
        if (! self::aktif()) {
            return $file->store($folder, 'public');
        }

        $c = config('services.cloudinary');
        $params = ['folder' => 'browly/' . $folder, 'timestamp' => time()];

        $res = Http::timeout(60)
            ->attach('file', fopen($file->getRealPath(), 'r'), $file->getClientOriginalName())
            ->post("https://api.cloudinary.com/v1_1/{$c['cloud']}/image/upload", $params + [
                'api_key' => $c['key'],
                'signature' => self::tandatangani($params, $c['secret']),
            ]);

        $url = $res->json('secure_url');
        if (! $res->successful() || ! $url) {
            throw new RuntimeException('Foto gagal diunggah ke penyimpanan awan: ' . ($res->json('error.message') ?? ('HTTP ' . $res->status())));
        }

        return $url;
    }

    /** Hapus foto lama (URL Cloudinary atau file lokal). Kegagalan menghapus tidak menghentikan proses. */
    public static function hapus(?string $nilai): void
    {
        if (blank($nilai)) {
            return;
        }

        if (! str_starts_with($nilai, 'http')) {
            Storage::disk('public')->delete($nilai);

            return;
        }

        $publicId = self::publicId($nilai);
        if (! $publicId || ! self::aktif()) {
            return;
        }

        $c = config('services.cloudinary');
        $params = ['public_id' => $publicId, 'timestamp' => time()];

        try {
            Http::timeout(20)->asForm()->post("https://api.cloudinary.com/v1_1/{$c['cloud']}/image/destroy", $params + [
                'api_key' => $c['key'],
                'signature' => self::tandatangani($params, $c['secret']),
            ]);
        } catch (\Throwable $e) {
            // foto lama yang gagal dihapus tidak boleh menggagalkan pembaruan data
        }
    }

    /** Perkecil dan optimalkan gambar Cloudinary saat ditampilkan (format & kualitas otomatis). */
    public static function optimasi(string $url, string $transformasi = 'f_auto,q_auto'): string
    {
        if (str_contains($url, 'res.cloudinary.com') && str_contains($url, '/image/upload/') && ! str_contains($url, '/upload/f_auto')) {
            return str_replace('/image/upload/', "/image/upload/{$transformasi}/", $url);
        }

        return $url;
    }

    /** public_id dari URL Cloudinary milik akun ini, atau null bila bukan URL Cloudinary kita. */
    public static function publicId(string $url): ?string
    {
        $cloud = (string) config('services.cloudinary.cloud');
        if ($cloud === '' || ! str_contains($url, "res.cloudinary.com/{$cloud}/image/upload/")) {
            return null;
        }

        $setelahUpload = explode('/image/upload/', parse_url($url, PHP_URL_PATH) ? $url : $url, 2)[1] ?? '';
        $setelahUpload = strtok($setelahUpload, '?');
        $bagian = explode('/', $setelahUpload);

        foreach ($bagian as $i => $b) {
            if (preg_match('/^v\d+$/', $b)) {
                $bagian = array_slice($bagian, $i + 1);
                break;
            }
        }

        $path = implode('/', $bagian);

        return preg_replace('/\.[A-Za-z0-9]+$/', '', $path) ?: null;
    }

    private static function tandatangani(array $params, string $secret): string
    {
        ksort($params);
        $teks = collect($params)->map(fn ($v, $k) => "{$k}={$v}")->implode('&');

        return sha1($teks . $secret);
    }
}
