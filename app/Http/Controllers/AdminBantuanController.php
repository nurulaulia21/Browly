<?php

namespace App\Http\Controllers;

use App\Models\TiketBantuan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminBantuanController extends Controller
{
    /** Kotak masuk pengajuan bantuan dari penyewa & pemilik. */
    public function index(Request $request): View
    {
        $tab = $request->query('status', 'baru');
        if (! in_array($tab, ['baru', 'diproses', 'selesai', 'semua'], true)) {
            $tab = 'baru';
        }

        $query = TiketBantuan::with(['user', 'booking.barang', 'admin'])->latest();
        if ($tab !== 'semua') {
            $query->where('status', $tab);
        }

        $counts = TiketBantuan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard.admin-bantuan', [
            'tikets' => $query->paginate(10)->withQueryString(),
            'tab' => $tab,
            'counts' => [
                'baru' => (int) ($counts['baru'] ?? 0),
                'diproses' => (int) ($counts['diproses'] ?? 0),
                'selesai' => (int) ($counts['selesai'] ?? 0),
                'semua' => (int) $counts->sum(),
            ],
        ]);
    }

    public function update(Request $request, TiketBantuan $tiket): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(TiketBantuan::STATUS))],
            'balasan' => ['nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'balasan.max' => 'Balasan maksimal 2000 karakter.',
        ]);

        $balasan = trim((string) ($data['balasan'] ?? ''));
        $update = ['status' => $data['status']];

        if ($balasan !== '' && $balasan !== (string) $tiket->balasan) {
            $update += [
                'balasan' => $balasan,
                'dibalas_oleh' => Auth::id(),
                'dibalas_at' => now(),
                'balasan_dilihat' => false, // pengguna melihat tanda "balasan baru"
            ];
        }

        $tiket->update($update);

        return back()->with('success', "Pengajuan {$tiket->kode} diperbarui.");
    }
}
