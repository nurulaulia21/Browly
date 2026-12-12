<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\KasTransaksi;
use App\Models\MutasiSaldo;
use App\Models\Pembayaran;
use App\Models\Penarikan;
use App\Models\Setoran;
use App\Models\User;
use App\Support\Rupiah;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Keuangan virtual Browly (simulasi, bukan uang sungguhan).
 *
 *  - Pembayaran QRIS masuk ke "rekening Browly". Saat transaksi SELESAI, pemilik menerima
 *    (100% - komisi) ke saldonya.
 *  - Pembayaran tunai diterima pemilik langsung. Saat transaksi SELESAI, komisi Browly
 *    DIPOTONG dari saldo pemilik (saldo boleh negatif = tagihan ke Browly).
 *  - Pemilik dapat menarik saldo ke rekening/e-wallet pribadi, dan menyetor ke Browly
 *    (QRIS simulasi atau transfer bank) untuk melunasi tagihan.
 */
class KeuanganService
{
    /** Status booking yang uangnya masih "berjalan" (belum diselesaikan ke saldo/komisi). */
    public const STATUS_BERJALAN = ['DIBAYAR', 'AKTIF', 'DIKEMBALIKAN'];

    public function komisiPersen(): float
    {
        return (float) config('browly.komisi_persen', 10);
    }

    /** @return array{0:int,1:int} [komisi, pendapatan pemilik] */
    public function bagiHasil(int $total, ?float $persen = null): array
    {
        $persen ??= $this->komisiPersen();
        $komisi = (int) round($total * $persen / 100);

        return [$komisi, $total - $komisi];
    }

    private static function kode(string $awalan): string
    {
        return $awalan.'-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
    }

    /** Catat mutasi + ubah saldo secara atomik. Jumlah positif = masuk, negatif = keluar. */
    public function catat(User $user, string $tipe, int $jumlah, string $keterangan, ?Booking $booking = null, ?string $referensi = null): MutasiSaldo
    {
        return DB::transaction(function () use ($user, $tipe, $jumlah, $keterangan, $booking, $referensi) {
            $u = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $baru = (int) $u->saldo + $jumlah;
            $u->forceFill(['saldo' => $baru])->save();

            return MutasiSaldo::create([
                'user_id' => $u->id,
                'booking_id' => $booking?->id,
                'tipe' => $tipe,
                'jumlah' => $jumlah,
                'saldo_setelah' => $baru,
                'keterangan' => $keterangan,
                'referensi' => $referensi,
            ]);
        });
    }

    /**
     * Selesaikan perhitungan uang sebuah booking yang berstatus SELESAI. Aman dipanggil berulang
     * (hanya diproses sekali).
     */
    public function selesaikanBooking(Booking $booking): bool
    {
        return DB::transaction(function () use ($booking) {
            $b = Booking::whereKey($booking->id)->lockForUpdate()->first();
            if (! $b || $b->status !== 'SELESAI' || $b->dana_diselesaikan_at) {
                return false;
            }

            $persen = $this->komisiPersen();
            [$komisi, $pendapatan] = $this->bagiHasil((int) $b->total_biaya, $persen);

            $b->forceFill([
                'komisi_persen' => $persen,
                'komisi_nominal' => $komisi,
                'pendapatan_pemilik' => $pendapatan,
                'dana_diselesaikan_at' => now(),
            ])->save();

            $pemilik = User::findOrFail($b->pemilik_id);
            $persenTeks = rtrim(rtrim(number_format($persen, 2, ',', ''), '0'), ',');

            if ($b->metode_pembayaran === 'qris') {
                $this->catat($pemilik, 'pendapatan', $pendapatan,
                    "Pendapatan sewa {$b->booking_code} (total ".Rupiah::format($b->total_biaya)." dipotong komisi {$persenTeks}%)", $b);
            } else {
                $this->catat($pemilik, 'komisi_tunai', -$komisi,
                    "Komisi Browly {$persenTeks}% untuk transaksi tunai {$b->booking_code} (uang tunai sudah diterima pemilik)", $b);
            }

            return true;
        });
    }

    // ------------------------------------------------------------------ Penarikan

    public function ajukanPenarikan(User $user, array $d): Penarikan
    {
        return DB::transaction(function () use ($user, $d) {
            $u = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $jumlah = (int) $d['jumlah'];
            $min = (int) config('browly.minimal_penarikan');

            if ($jumlah < $min) {
                throw new \DomainException('Penarikan minimal '.Rupiah::format($min).'.');
            }
            if ((int) $u->saldo <= 0) {
                throw new \DomainException('Saldo Anda tidak mencukupi untuk penarikan.');
            }
            if ($jumlah > (int) $u->saldo) {
                throw new \DomainException('Jumlah melebihi saldo Anda ('.Rupiah::format($u->saldo).').');
            }

            $noReferensi = 'TRF-'.now()->format('ymdHis').'-'.strtoupper(Str::random(4));

            $p = Penarikan::create([
                'kode' => self::kode('PNR'),
                'user_id' => $u->id,
                'jumlah' => $jumlah,
                'tipe_tujuan' => $d['tipe_tujuan'],
                'nama_tujuan' => $d['nama_tujuan'],
                'nomor_tujuan' => $d['nomor_tujuan'],
                'atas_nama' => $d['atas_nama'],
                'status' => 'SELESAI',
                'no_referensi' => $noReferensi,
                'diproses_at' => now(),
            ]);

            // Saldo langsung dipotong dan otomatis ditransfer tanpa perlu persetujuan admin.
            $this->catat($u, 'penarikan', -$jumlah, "Penarikan dana {$p->kode} langsung ke {$p->nama_tujuan} {$p->nomor_tujuan} (Ref: {$noReferensi})", null, $p->kode);

            return $p;
        });
    }

    public function selesaikanPenarikan(Penarikan $penarikan, User $admin, ?string $noReferensi, ?string $catatan): void
    {
        DB::transaction(function () use ($penarikan, $admin, $noReferensi, $catatan) {
            $p = Penarikan::whereKey($penarikan->id)->lockForUpdate()->firstOrFail();
            if ($p->status !== 'MENUNGGU') {
                throw new \DomainException('Penarikan ini sudah diproses sebelumnya.');
            }
            $p->update([
                'status' => 'SELESAI', 'no_referensi' => $noReferensi, 'catatan_admin' => $catatan,
                'diproses_oleh' => $admin->id, 'diproses_at' => now(),
            ]);
        });
    }

    public function tolakPenarikan(Penarikan $penarikan, User $admin, string $alasan): void
    {
        DB::transaction(function () use ($penarikan, $admin, $alasan) {
            $p = Penarikan::whereKey($penarikan->id)->lockForUpdate()->firstOrFail();
            if ($p->status !== 'MENUNGGU') {
                throw new \DomainException('Penarikan ini sudah diproses sebelumnya.');
            }
            $p->update([
                'status' => 'DITOLAK', 'catatan_admin' => $alasan,
                'diproses_oleh' => $admin->id, 'diproses_at' => now(),
            ]);
            // Dana dikembalikan ke saldo pemilik.
            $this->catat($p->user, 'penarikan_ditolak', (int) $p->jumlah, "Penarikan {$p->kode} ditolak, dana dikembalikan ke saldo", null, $p->kode);
        });
    }

    // ------------------------------------------------------------------ Setoran

    public function buatSetoran(User $user, int $jumlah, string $metode): Setoran
    {
        $min = (int) config('browly.minimal_setoran');
        if ($jumlah < $min) {
            throw new \DomainException('Setoran minimal '.Rupiah::format($min).'.');
        }

        return Setoran::create([
            'kode' => self::kode('STR'),
            'user_id' => $user->id,
            'jumlah' => $jumlah,
            'metode' => $metode,
            'status' => 'MENUNGGU_PEMBAYARAN',
        ]);
    }

    /** Kreditkan setoran ke saldo pemilik (hanya sekali). */
    public function konfirmasiSetoran(Setoran $setoran, ?User $admin = null, ?string $catatan = null): void
    {
        DB::transaction(function () use ($setoran, $admin, $catatan) {
            $s = Setoran::whereKey($setoran->id)->lockForUpdate()->firstOrFail();
            if (! in_array($s->status, ['MENUNGGU_PEMBAYARAN', 'MENUNGGU_KONFIRMASI'], true)) {
                throw new \DomainException('Setoran ini sudah diproses sebelumnya.');
            }
            $s->update([
                'status' => 'DIKONFIRMASI', 'catatan_admin' => $catatan,
                'diproses_oleh' => $admin?->id, 'diproses_at' => now(),
            ]);
            $via = $s->metode === 'qris' ? 'QRIS' : 'transfer bank';
            $this->catat($s->user, 'setoran', (int) $s->jumlah, "Setoran ke Browly {$s->kode} via {$via}", null, $s->kode);
        });
    }

    public function tolakSetoran(Setoran $setoran, User $admin, string $alasan): void
    {
        DB::transaction(function () use ($setoran, $admin, $alasan) {
            $s = Setoran::whereKey($setoran->id)->lockForUpdate()->firstOrFail();
            if ($s->status !== 'MENUNGGU_KONFIRMASI') {
                throw new \DomainException('Setoran ini tidak sedang menunggu konfirmasi.');
            }
            $s->update(['status' => 'DITOLAK', 'catatan_admin' => $alasan, 'diproses_oleh' => $admin->id, 'diproses_at' => now()]);
        });
    }

    /**
     * Semua transaksi yang sedang berjalan (QRIS maupun tunai) beserta estimasi pembagian hasilnya.
     * Dihitung langsung dari data booking sehingga selalu sama dengan kondisi sebenarnya.
     *
     * @return Collection<int,Booking>
     */
    public function transaksiBerjalan(?int $pemilikId = null): Collection
    {
        $persen = $this->komisiPersen();

        $query = Booking::with(['barang:id,nama_barang', 'penyewa:id,name', 'pemilik:id,name'])
            ->whereIn('status', self::STATUS_BERJALAN)
            ->whereNull('dana_diselesaikan_at')
            ->orderBy('tanggal_selesai');

        if ($pemilikId) {
            $query->where('pemilik_id', $pemilikId);
        }

        return $query->get()->map(function (Booking $b) use ($persen) {
            [$komisi, $pendapatan] = $this->bagiHasil((int) $b->total_biaya, $persen);
            $b->setAttribute('komisi_estimasi', $komisi);
            $b->setAttribute('pendapatan_estimasi', $pendapatan);

            return $b;
        });
    }

    /** @return array<string,int> ringkasan angka dari daftar transaksi berjalan */
    private function hitungBerjalan(Collection $berjalan): array
    {
        $qris = $berjalan->where('metode_pembayaran', 'qris');
        $tunai = $berjalan->where('metode_pembayaran', '!=', 'qris');

        return [
            'jumlah_berjalan' => $berjalan->count(),
            'nilai_berjalan' => (int) $berjalan->sum('total_biaya'),
            'jumlah_tertahan' => $qris->count(),
            'dana_tertahan' => (int) $qris->sum('pendapatan_estimasi'),
            'dana_tertahan_bruto' => (int) $qris->sum('total_biaya'),
            'komisi_qris_menunggu' => (int) $qris->sum('komisi_estimasi'),
            // Gabungan semua transaksi berjalan (QRIS + tunai): bagian pemilik setelah potongan komisi
            'dana_tertahan_semua' => (int) $berjalan->sum('pendapatan_estimasi'),
            'jumlah_tunai_berjalan' => $tunai->count(),
            'tunai_berjalan_total' => (int) $tunai->sum('total_biaya'),
            'komisi_tunai_menunggu' => (int) $tunai->sum('komisi_estimasi'),
        ];
    }

    // ------------------------------------------------------------------ Ringkasan

    /** @return array<string,int|float> */
    public function ringkasanPemilik(User $user): array
    {
        $persen = $this->komisiPersen();
        $berjalan = $this->hitungBerjalan($this->transaksiBerjalan($user->id));

        $selesai = Booking::where('pemilik_id', $user->id)->whereNotNull('dana_diselesaikan_at');

        return $berjalan + [
            'saldo' => (int) $user->saldo,
            // saldo setelah semua transaksi berjalan selesai: + pendapatan QRIS, - komisi tunai
            'perkiraan_saldo' => (int) $user->saldo + $berjalan['dana_tertahan'] - $berjalan['komisi_tunai_menunggu'],
            'total_pendapatan' => (int) (clone $selesai)->sum('pendapatan_pemilik'),
            'total_komisi' => (int) (clone $selesai)->sum('komisi_nominal'),
            'penarikan_menunggu' => (int) Penarikan::where('user_id', $user->id)->where('status', 'MENUNGGU')->sum('jumlah'),
            'setoran_menunggu' => (int) Setoran::where('user_id', $user->id)->where('status', 'MENUNGGU_KONFIRMASI')->sum('jumlah'),
            'komisi_persen' => $persen,
        ];
    }

    /** @return array<string,int|float> */
    public function ringkasanPlatform(): array
    {
        $persen = $this->komisiPersen();
        $berjalan = $this->hitungBerjalan($this->transaksiBerjalan());
        $tertahan = $berjalan['dana_tertahan_bruto']; // QRIS yang sudah diterima Browly dan masih ditahan
        $qrisMasuk = Pembayaran::where('metode', 'qris')->where('status', 'berhasil')->sum('nominal');
        $setoranMasuk = Setoran::where('status', 'DIKONFIRMASI')->sum('jumlah');
        $dibayarKePemilik = Penarikan::where('status', 'SELESAI')->sum('jumlah');
        $kasSetor = KasTransaksi::where('jenis', 'setor')->sum('jumlah');
        $kasTarik = KasTransaksi::where('jenis', 'tarik')->sum('jumlah');
        $nonAdmin = User::where('role', '!=', 'admin');

        // array_merge: nilai 'dana_tertahan' platform (bruto QRIS yang ditahan) menimpa nilai bersih pemilik
        return array_merge($berjalan, [
            'komisi_persen' => $persen,
            'dana_tertahan' => (int) $tertahan,
            // Dana tertahan gabungan: QRIS (di kas Browly) + tunai (dipegang pemilik) dari transaksi yang belum selesai
            'dana_tertahan_total' => (int) ($tertahan + $berjalan['tunai_berjalan_total']),
            'saldo_pemilik' => (int) (clone $nonAdmin)->where('saldo', '>', 0)->sum('saldo'),
            'utang_pemilik' => (int) abs((clone $nonAdmin)->where('saldo', '<', 0)->sum('saldo')),
            'jumlah_berutang' => (clone $nonAdmin)->where('saldo', '<', 0)->count(),
            'total_komisi' => (int) Booking::whereNotNull('dana_diselesaikan_at')->sum('komisi_nominal'),
            'jumlah_penarikan_menunggu' => Penarikan::where('status', 'MENUNGGU')->count(),
            'nilai_penarikan_menunggu' => (int) Penarikan::where('status', 'MENUNGGU')->sum('jumlah'),
            'jumlah_setoran_menunggu' => Setoran::where('status', 'MENUNGGU_KONFIRMASI')->count(),
            'nilai_setoran_menunggu' => (int) Setoran::where('status', 'MENUNGGU_KONFIRMASI')->sum('jumlah'),
            'qris_masuk' => (int) $qrisMasuk,
            'setoran_masuk' => (int) $setoranMasuk,
            'dibayar_ke_pemilik' => (int) $dibayarKePemilik,
            'kas_setor_admin' => (int) $kasSetor,
            'kas_tarik_admin' => (int) $kasTarik,
            'kas_virtual' => (int) ($qrisMasuk + $setoranMasuk + $kasSetor - $dibayarKePemilik - $kasTarik),
        ]);
    }

    // ------------------------------------------------------------------ Kas Browly (admin)

    /**
     * Dana milik Browly yang aman ditarik: kas virtual dikurangi kewajiban kepada pemilik
     * (saldo positif pemilik) dan dana QRIS transaksi yang masih berjalan.
     */
    public function dapatDitarikKas(?array $ringkasan = null): int
    {
        $r = $ringkasan ?? $this->ringkasanPlatform();

        return max(0, (int) ($r['kas_virtual'] - $r['saldo_pemilik'] - $r['dana_tertahan']));
    }

    /** Admin menarik dana milik Browly dari kas virtual ke rekening / e-wallet Browly (simulasi, langsung selesai). */
    public function tarikKasPlatform(User $admin, array $d): KasTransaksi
    {
        return DB::transaction(function () use ($admin, $d) {
            User::whereKey($admin->id)->lockForUpdate()->firstOrFail(); // cegah dua admin menarik bersamaan

            $jumlah = (int) $d['jumlah'];
            $min = (int) config('browly.minimal_penarikan', 10000);
            if ($jumlah < $min) {
                throw new \DomainException('Penarikan minimal '.Rupiah::format($min).'.');
            }

            $ringkasan = $this->ringkasanPlatform();
            $maks = $this->dapatDitarikKas($ringkasan);
            if ($jumlah > $maks) {
                throw new \DomainException('Jumlah melebihi dana milik Browly yang dapat ditarik ('.Rupiah::format($maks).'). Sebagian kas adalah saldo pemilik dan dana QRIS yang masih tertahan.');
            }

            return KasTransaksi::create([
                'kode' => self::kode('KAS'),
                'jenis' => 'tarik',
                'jumlah' => $jumlah,
                'tipe_tujuan' => $d['tipe_tujuan'],
                'nama_tujuan' => $d['nama_tujuan'],
                'nomor_tujuan' => $d['nomor_tujuan'],
                'atas_nama' => $d['atas_nama'],
                'no_referensi' => 'TRF-'.now()->format('ymdHis').'-'.strtoupper(Str::random(4)),
                'catatan' => $d['catatan'] ?? null,
                'kas_setelah' => (int) $ringkasan['kas_virtual'] - $jumlah,
                'admin_id' => $admin->id,
            ]);
        });
    }

    /** Admin menyetor dana ke kas virtual Browly (misalnya menambah modal atau menutup kekurangan kas). */
    public function setorKasPlatform(User $admin, array $d): KasTransaksi
    {
        return DB::transaction(function () use ($admin, $d) {
            User::whereKey($admin->id)->lockForUpdate()->firstOrFail();

            $jumlah = (int) $d['jumlah'];
            $min = (int) config('browly.minimal_setoran', 10000);
            if ($jumlah < $min) {
                throw new \DomainException('Setoran minimal '.Rupiah::format($min).'.');
            }

            $ringkasan = $this->ringkasanPlatform();

            return KasTransaksi::create([
                'kode' => self::kode('KAS'),
                'jenis' => 'setor',
                'jumlah' => $jumlah,
                'tipe_tujuan' => $d['tipe_tujuan'],
                'nama_tujuan' => $d['nama_tujuan'],
                'nomor_tujuan' => $d['nomor_tujuan'] ?? null,
                'atas_nama' => $d['atas_nama'] ?? null,
                'no_referensi' => 'STR-'.now()->format('ymdHis').'-'.strtoupper(Str::random(4)),
                'catatan' => $d['catatan'] ?? null,
                'kas_setelah' => (int) $ringkasan['kas_virtual'] + $jumlah,
                'admin_id' => $admin->id,
            ]);
        });
    }
}
