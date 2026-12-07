<?php

namespace App\Http\Controllers;

use App\Models\KasTransaksi;
use App\Models\MutasiSaldo;
use App\Models\Penarikan;
use App\Models\Setoran;
use App\Models\User;
use App\Services\KeuanganService;
use Illuminate\Http\RedirectResponse;
use App\Support\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Keuangan platform untuk admin Browly: kas virtual, penarikan, setoran, dan saldo pemilik. */
class AdminKeuanganController extends Controller
{
    public function __construct(private KeuanganService $keuangan) {}

    public function index(Request $request): View
    {
        $tab = in_array($request->query('tab'), ['ringkasan', 'kas', 'berjalan', 'penarikan', 'setoran', 'pemilik', 'mutasi'], true)
            ? $request->query('tab') : 'ringkasan';

        $ringkasan = $this->keuangan->ringkasanPlatform();
        $berjalan = $this->keuangan->transaksiBerjalan();

        $penarikans = Penarikan::with('user')
            ->orderByRaw("case status when 'MENUNGGU' then 0 else 1 end")->latest('id')->paginate(15, ['*'], 'p_penarikan')->withQueryString();
        $setorans = Setoran::with('user')
            ->orderByRaw("case status when 'MENUNGGU_KONFIRMASI' then 0 else 1 end")->latest('id')->paginate(15, ['*'], 'p_setoran')->withQueryString();
        $pemiliks = User::where('role', '!=', 'admin')
            ->where(fn ($q) => $q->where('saldo', '!=', 0)->orWhereHas('barangs')->orWhereHas('mutasiSaldos'))
            ->orderBy('saldo')->get();
        $mutasis = MutasiSaldo::with(['user', 'booking'])->latest('id')->paginate(20, ['*'], 'p_mutasi')->withQueryString();

        $kasTransaksis = KasTransaksi::with('admin')->latest('id')->paginate(15, ['*'], 'p_kas')->withQueryString();
        $dapatDitarik = $this->keuangan->dapatDitarikKas($ringkasan);

        return view('dashboard.admin-keuangan', compact('tab', 'ringkasan', 'berjalan', 'penarikans', 'setorans', 'pemiliks', 'mutasis', 'kasTransaksis', 'dapatDitarik'));
    }

    /** Admin menarik dana milik Browly dari kas virtual. */
    public function kasTarik(Request $request): RedirectResponse
    {
        $request->merge(['nomor_tujuan' => preg_replace('/\D+/', '', (string) $request->input('nomor_tujuan')), '_kas' => 'tarik']);

        $daftar = $request->input('tipe_tujuan') === 'ewallet' ? config('browly.ewallet') : config('browly.bank');
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'tipe_tujuan' => ['required', Rule::in(['bank', 'ewallet'])],
            'nama_tujuan' => ['required', Rule::in($daftar)],
            'nomor_tujuan' => ['required', 'regex:/^[0-9]{6,20}$/'],
            'atas_nama' => ['required', 'string', 'max:80'],
            'catatan' => ['nullable', 'string', 'max:300'],
        ], [
            'jumlah.required' => 'Jumlah penarikan wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'nama_tujuan.in' => 'Pilih bank atau e-wallet tujuan dari daftar.',
            'nomor_tujuan.required' => 'Nomor rekening / e-wallet wajib diisi.',
            'nomor_tujuan.regex' => 'Nomor rekening / e-wallet harus 6 sampai 20 digit angka.',
            'atas_nama.required' => 'Nama pemilik rekening wajib diisi.',
        ]);

        try {
            $kas = $this->keuangan->tarikKasPlatform($request->user(), $data);
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.keuangan', ['tab' => 'kas'])
            ->with('success', "Penarikan kas {$kas->kode} sebesar ".Rupiah::format($kas->jumlah)." ke {$kas->nama_tujuan} {$kas->nomor_tujuan} berhasil (Ref: {$kas->no_referensi}).");
    }

    /** Admin menyetor dana ke kas virtual Browly. */
    public function kasSetor(Request $request): RedirectResponse
    {
        $request->merge(['nomor_tujuan' => preg_replace('/\D+/', '', (string) $request->input('nomor_tujuan')) ?: null, '_kas' => 'setor']);

        $daftar = $request->input('tipe_tujuan') === 'ewallet' ? config('browly.ewallet') : config('browly.bank');
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'tipe_tujuan' => ['required', Rule::in(['bank', 'ewallet'])],
            'nama_tujuan' => ['required', Rule::in($daftar)],
            'nomor_tujuan' => ['nullable', 'regex:/^[0-9]{6,20}$/'],
            'atas_nama' => ['nullable', 'string', 'max:80'],
            'catatan' => ['nullable', 'string', 'max:300'],
        ], [
            'jumlah.required' => 'Jumlah setoran wajib diisi.',
            'jumlah.integer' => 'Jumlah harus berupa angka.',
            'nama_tujuan.in' => 'Pilih bank atau e-wallet sumber dana dari daftar.',
            'nomor_tujuan.regex' => 'Nomor rekening / e-wallet harus 6 sampai 20 digit angka.',
        ]);

        try {
            $kas = $this->keuangan->setorKasPlatform($request->user(), $data);
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.keuangan', ['tab' => 'kas'])
            ->with('success', "Setoran ke kas {$kas->kode} sebesar ".Rupiah::format($kas->jumlah)." berhasil dicatat (Ref: {$kas->no_referensi}).");
    }

    public function penarikanSelesai(Request $request, Penarikan $penarikan): RedirectResponse
    {
        $data = $request->validate(['no_referensi' => ['nullable', 'string', 'max:60'], 'catatan_admin' => ['nullable', 'string', 'max:300']]);

        try {
            $this->keuangan->selesaikanPenarikan($penarikan, $request->user(), $data['no_referensi'] ?? null, $data['catatan_admin'] ?? null);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Penarikan {$penarikan->kode} ditandai sudah ditransfer ke {$penarikan->user->name}.");
    }

    public function penarikanTolak(Request $request, Penarikan $penarikan): RedirectResponse
    {
        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:300']], ['catatan_admin.required' => 'Alasan penolakan wajib diisi.']);

        try {
            $this->keuangan->tolakPenarikan($penarikan, $request->user(), $data['catatan_admin']);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Penarikan {$penarikan->kode} ditolak dan dana dikembalikan ke saldo pemilik.");
    }

    public function setoranKonfirmasi(Request $request, Setoran $setoran): RedirectResponse
    {
        if ($setoran->status !== 'MENUNGGU_KONFIRMASI') {
            return back()->with('error', 'Hanya setoran yang menunggu konfirmasi yang dapat dikonfirmasi.');
        }

        try {
            $this->keuangan->konfirmasiSetoran($setoran, $request->user(), $request->input('catatan_admin'));
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Setoran {$setoran->kode} dikonfirmasi. Saldo {$setoran->user->name} bertambah.");
    }

    public function setoranTolak(Request $request, Setoran $setoran): RedirectResponse
    {
        $data = $request->validate(['catatan_admin' => ['required', 'string', 'max:300']], ['catatan_admin.required' => 'Alasan penolakan wajib diisi.']);

        try {
            $this->keuangan->tolakSetoran($setoran, $request->user(), $data['catatan_admin']);
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Setoran {$setoran->kode} ditolak.");
    }
}
