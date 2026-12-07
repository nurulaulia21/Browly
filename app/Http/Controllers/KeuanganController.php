<?php

namespace App\Http\Controllers;

use App\Models\Penarikan;
use App\Models\Setoran;
use App\Services\KeuanganService;
use App\Support\Rupiah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Menu Keuangan untuk pemilik barang: saldo, mutasi, penarikan, dan setoran ke Browly. */
class KeuanganController extends Controller
{
    public function __construct(private KeuanganService $keuangan) {}

    public function index(Request $request): View|RedirectResponse
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.keuangan');
        }

        $ringkasan = $this->keuangan->ringkasanPemilik($user->fresh());
        $berjalan = $this->keuangan->transaksiBerjalan($user->id);

        // Tab awal: transaksi berjalan bila ada, agar semua dana yang sedang berjalan langsung terlihat
        $tab = in_array($request->query('tab'), ['berjalan', 'mutasi', 'penarikan', 'setoran'], true)
            ? $request->query('tab')
            : ($berjalan->isNotEmpty() ? 'berjalan' : 'mutasi');

        $mutasi = $user->mutasiSaldos()->with('booking')->latest('id')->paginate(15, ['*'], 'halaman')->withQueryString();
        $penarikans = $user->penarikans()->latest('id')->limit(30)->get();
        $setorans = $user->setorans()->latest('id')->limit(30)->get();

        return view('keuangan.index', compact('ringkasan', 'tab', 'mutasi', 'penarikans', 'setorans', 'berjalan'));
    }

    // ----------------------------------------------------------- Penarikan

    public function tarikForm(): View|RedirectResponse
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.keuangan');
        }

        $terakhir = $user->penarikans()->latest('id')->first();

        return view('keuangan.tarik', [
            'saldo' => (int) $user->fresh()->saldo,
            'terakhir' => $terakhir,
        ]);
    }

    public function tarikStore(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_if($user->isAdmin(), 403);

        $request->merge(['nomor_tujuan' => preg_replace('/\D+/', '', (string) $request->input('nomor_tujuan'))]);

        $tipe = $request->input('tipe_tujuan');
        $daftar = $tipe === 'ewallet' ? config('browly.ewallet') : config('browly.bank');

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'tipe_tujuan' => ['required', Rule::in(['bank', 'ewallet'])],
            'nama_tujuan' => ['required', Rule::in($daftar)],
            'nomor_tujuan' => ['required', 'regex:/^[0-9]{6,20}$/'],
            'atas_nama' => ['required', 'string', 'max:80'],
        ], [
            'jumlah.required' => 'Jumlah penarikan wajib diisi.',
            'jumlah.integer' => 'Jumlah penarikan harus berupa angka.',
            'nama_tujuan.in' => 'Pilih bank atau e-wallet tujuan dari daftar.',
            'nomor_tujuan.required' => 'Nomor rekening / e-wallet wajib diisi.',
            'nomor_tujuan.regex' => 'Nomor rekening / e-wallet harus 6 sampai 20 digit angka.',
            'atas_nama.required' => 'Nama pemilik rekening wajib diisi.',
        ]);

        try {
            $p = $this->keuangan->ajukanPenarikan($user, $data);
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('pemilik.keuangan.index', ['tab' => 'penarikan'])
            ->with('success', "Penarikan {$p->kode} sebesar ".Rupiah::format($p->jumlah)." berhasil! Dana langsung masuk ke {$p->nama_tujuan} ({$p->nomor_tujuan}) dengan No. Referensi {$p->no_referensi}.");
    }

    // ----------------------------------------------------------- Setoran

    public function setorForm(): View|RedirectResponse
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.keuangan');
        }

        return view('keuangan.setor', ['saldo' => (int) $user->fresh()->saldo]);
    }

    public function setorStore(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_if($user->isAdmin(), 403);

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'metode' => ['required', Rule::in(['qris', 'transfer'])],
        ], [
            'jumlah.required' => 'Jumlah setoran wajib diisi.',
            'jumlah.integer' => 'Jumlah setoran harus berupa angka.',
            'metode.required' => 'Pilih metode setoran.',
        ]);

        try {
            $setoran = $this->keuangan->buatSetoran($user, (int) $data['jumlah'], $data['metode']);
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('pemilik.keuangan.setor.show', $setoran);
    }

    public function setorShow(Setoran $setoran): View
    {
        $this->pastikanMilik($setoran);

        return view('keuangan.setor-detail', compact('setoran'));
    }

    public function setorQris(Setoran $setoran): RedirectResponse
    {
        $this->pastikanMilik($setoran);

        if ($setoran->metode !== 'qris' || $setoran->status !== 'MENUNGGU_PEMBAYARAN') {
            return redirect()->route('pemilik.keuangan.setor.show', $setoran)->with('error', 'Setoran ini tidak dapat dibayar lewat QRIS.');
        }

        try {
            $this->keuangan->konfirmasiSetoran($setoran, null, 'Pembayaran QRIS simulasi berhasil diverifikasi sistem.');
        } catch (\DomainException $e) {
            return redirect()->route('pemilik.keuangan.index')->with('error', $e->getMessage());
        }

        return redirect()->route('pemilik.keuangan.index')
            ->with('success', "Setoran {$setoran->kode} berhasil. Saldo Anda sudah diperbarui.");
    }

    public function setorTransfer(Request $request, Setoran $setoran): RedirectResponse
    {
        $this->pastikanMilik($setoran);

        if ($setoran->metode !== 'transfer' || $setoran->status !== 'MENUNGGU_PEMBAYARAN') {
            return redirect()->route('pemilik.keuangan.setor.show', $setoran)->with('error', 'Setoran ini tidak menunggu bukti transfer.');
        }

        $data = $request->validate([
            'bank_pengirim' => ['required', 'string', 'max:40'],
            'nama_pengirim' => ['required', 'string', 'max:80'],
            'no_referensi' => ['nullable', 'string', 'max:60'],
            'catatan' => ['nullable', 'string', 'max:300'],
        ], [
            'bank_pengirim.required' => 'Bank asal transfer wajib diisi.',
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
        ]);

        $setoran->update($data + ['status' => 'MENUNGGU_KONFIRMASI']);

        return redirect()->route('pemilik.keuangan.index', ['tab' => 'setoran'])
            ->with('success', "Konfirmasi transfer {$setoran->kode} terkirim. Saldo bertambah setelah admin mengonfirmasi.");
    }

    private function pastikanMilik(Setoran $setoran): void
    {
        // 404 (bukan 403) agar kode setoran milik orang lain tidak bisa ditebak.
        abort_unless($setoran->user_id === Auth::id(), 404);
    }
}
