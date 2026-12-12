@extends('layouts.app')

@section('title', 'Keuangan Platform - Browly')

@section('content')
@php
    $rp = fn ($n) => \App\Support\Rupiah::format($n);
    $persen = rtrim(rtrim(number_format($ringkasan['komisi_persen'], 2, ',', ''), '0'), ',');
    $tabs = [
        'ringkasan' => 'Ringkasan',
        'kas' => 'Kas Browly',
        'berjalan' => 'Transaksi Berjalan' . ($ringkasan['jumlah_berjalan'] ? ' (' . $ringkasan['jumlah_berjalan'] . ')' : ''),
        'penarikan' => 'Penarikan' . ($ringkasan['jumlah_penarikan_menunggu'] ? ' (' . $ringkasan['jumlah_penarikan_menunggu'] . ')' : ''),
        'setoran' => 'Setoran' . ($ringkasan['jumlah_setoran_menunggu'] ? ' (' . $ringkasan['jumlah_setoran_menunggu'] . ')' : ''),
        'pemilik' => 'Saldo Pemilik',
        'mutasi' => 'Semua Mutasi',
    ];
@endphp
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <span class="text-xs font-extrabold tracking-wider text-indigo-600 uppercase">Super Administrator</span>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Keuangan Platform</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kas virtual Browly: dana pembayaran QRIS, komisi {{ $persen }}%, penarikan, dan setoran pemilik. Semua nilai adalah simulasi.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openKasModal('setor')"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white border border-slate-300 hover:border-emerald-400 hover:text-emerald-700 text-slate-800 text-xs font-extrabold transition cursor-pointer">
                <i data-lucide="download" class="w-4 h-4"></i> Setor ke Kas
            </button>
            <button type="button" onclick="openKasModal('tarik')"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-extrabold shadow-md shadow-emerald-600/20 transition cursor-pointer">
                <i data-lucide="upload" class="w-4 h-4"></i> Tarik Dana
            </button>
        </div>
    </div>

    <div class="scroll-hint flex items-center gap-2 overflow-x-auto pb-2 mb-6 border-b border-slate-200">
        @foreach($tabs as $kunci => $nama)
            <a href="{{ route('admin.keuangan', ['tab' => $kunci]) }}"
               class="px-4 py-2.5 rounded-t-xl text-xs font-bold whitespace-nowrap transition {{ $tab === $kunci ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100' }}">{{ $nama }}</a>
        @endforeach
    </div>

    @if($tab === 'ringkasan')
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="col-span-2 lg:col-span-1 p-5 rounded-3xl bg-gradient-to-br from-slate-900 to-slate-800 text-white shadow-md">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kas Virtual Browly</div>
                <div class="text-3xl font-black text-emerald-400 mt-1">{{ $rp($ringkasan['kas_virtual']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">QRIS masuk + setoran &minus; penarikan yang sudah ditransfer</div>
                <div class="mt-2.5 pt-2.5 border-t border-white/10 text-[11px] text-slate-300">
                    Dapat ditarik Browly: <b class="text-emerald-300">{{ $rp($dapatDitarik) }}</b>
                </div>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pendapatan Komisi</div>
                <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $rp($ringkasan['total_komisi']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $persen }}% dari transaksi selesai</div>
            </div>
            <a href="{{ route('admin.keuangan', ['tab' => 'berjalan']) }}" class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs hover:border-amber-300 transition">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dana Tertahan</div>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $rp($ringkasan['dana_tertahan_total']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $ringkasan['jumlah_berjalan'] }} transaksi tertahan</div>
                <div class="text-[11px] text-slate-400 mt-0.5">komisi {{ $persen }}% Browly = {{ $rp($ringkasan['komisi_qris_menunggu'] + $ringkasan['komisi_tunai_menunggu']) }}</div>
            </a>
            <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Saldo Milik Pemilik</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $rp($ringkasan['saldo_pemilik']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Kewajiban Browly kepada pemilik</div>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tagihan ke Pemilik</div>
                <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $rp($ringkasan['utang_pemilik']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $ringkasan['jumlah_berutang'] }} pemilik bersaldo minus</div>
            </div>
            <a href="{{ route('admin.keuangan', ['tab' => 'penarikan']) }}" class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs hover:border-amber-300 transition">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Penarikan Menunggu</div>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $rp($ringkasan['nilai_penarikan_menunggu']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $ringkasan['jumlah_penarikan_menunggu'] }} menunggu (penarikan baru otomatis)</div>
            </a>
            <a href="{{ route('admin.keuangan', ['tab' => 'setoran']) }}" class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs hover:border-blue-300 transition">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Setoran Menunggu</div>
                <div class="text-2xl font-extrabold text-blue-600 mt-1">{{ $rp($ringkasan['nilai_setoran_menunggu']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $ringkasan['jumlah_setoran_menunggu'] }} transfer perlu dikonfirmasi</div>
            </a>
            <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sudah Dibayar ke Pemilik</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $rp($ringkasan['dibayar_ke_pemilik']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Total penarikan yang sudah ditransfer</div>
            </div>
        </div>
        <div class="p-4 sm:p-5 rounded-2xl bg-indigo-50/60 border border-indigo-100 text-xs text-slate-600 leading-relaxed">
            <div class="font-extrabold text-indigo-900 mb-1.5">Cara membaca angka</div>
            <ul class="list-disc pl-5 space-y-1">
                <li><b>QRIS masuk:</b> {{ $rp($ringkasan['qris_masuk']) }} dan <b>setoran masuk:</b> {{ $rp($ringkasan['setoran_masuk']) }} adalah uang yang diterima Browly.</li>
                <li>Saat transaksi QRIS <b>selesai</b>, {{ 100 - $ringkasan['komisi_persen'] }}% menjadi saldo pemilik dan {{ $persen }}% menjadi komisi Browly. Transaksi tunai: komisi dipotong dari saldo pemilik (bisa minus).</li>
                <li><b>Dana tertahan</b> hanya QRIS (uangnya sudah di Browly). <b>Transaksi tunai berjalan</b> tidak menambah kas Browly karena uangnya diterima pemilik, tetapi komisinya akan dipotong dari saldo pemilik saat selesai. Semua transaksi berjalan terlihat di tab <b>Transaksi Berjalan</b>.</li>
                <li><b>Tarik Dana</b> hanya bisa sebesar dana milik Browly (kas dikurangi saldo pemilik dan QRIS tertahan). <b>Setor ke Kas</b> menambah kas Browly, misalnya untuk menutup kekurangan kas. Riwayatnya ada di tab Kas Browly.</li>
                <li>Persentase komisi diatur lewat <code>BROWLY_KOMISI_PERSEN</code> di file <code>.env</code>.</li>
            </ul>
        </div>

    @elseif($tab === 'kas')
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
            <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dapat Ditarik Browly</div>
                <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $rp($dapatDitarik) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Kas {{ $rp($ringkasan['kas_virtual']) }} &minus; saldo pemilik {{ $rp($ringkasan['saldo_pemilik']) }} &minus; QRIS tertahan {{ $rp($ringkasan['dana_tertahan']) }}</div>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Ditarik Admin</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $rp($ringkasan['kas_tarik_admin']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Penarikan dana Browly ke rekening / e-wallet</div>
            </div>
            <div class="p-5 rounded-3xl bg-white border border-slate-200 shadow-xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Disetor Admin</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $rp($ringkasan['kas_setor_admin']) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Dana yang ditambahkan ke kas Browly</div>
            </div>
        </div>

        <div class="space-y-3">
            @forelse($kasTransaksis as $k)
                @php $tarik = $k->jenis === 'tarik'; @endphp
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono text-[11px] font-bold bg-slate-100 px-2 py-0.5 rounded">{{ $k->kode }}</span>
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $tarik ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">{{ $k->label_jenis }}</span>
                            </div>
                            <div class="text-xs text-slate-600 mt-2">
                                {{ $tarik ? 'Ditransfer ke' : 'Sumber dana' }}
                                <b>{{ $k->nama_tujuan }}</b>
                                @if($k->nomor_tujuan)<span class="font-mono">{{ $k->nomor_tujuan }}</span>@endif
                                @if($k->atas_nama) a.n. <b>{{ $k->atas_nama }}</b>@endif
                            </div>
                            @if($k->catatan)<div class="text-[11px] text-slate-500 mt-0.5">Catatan: {{ $k->catatan }}</div>@endif
                            <div class="text-[10px] text-slate-400 mt-1">
                                {{ $k->created_at->timezone(config('browly.zona_waktu', 'Asia/Makassar'))->translatedFormat('d M Y, H:i') }}
                                &middot; oleh {{ $k->admin->name ?? '-' }} &middot; Ref: {{ $k->no_referensi }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-extrabold {{ $tarik ? 'text-rose-600' : 'text-emerald-600' }}">{{ $tarik ? '−' : '+' }}{{ $rp($k->jumlah) }}</div>
                            <div class="text-[10px] text-slate-400">Kas setelahnya {{ $rp($k->kas_setelah) }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-14 text-center text-sm text-slate-400 bg-white rounded-3xl border border-slate-200">Belum ada penarikan atau setoran kas Browly. Gunakan tombol Tarik Dana atau Setor ke Kas di atas.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $kasTransaksis->links() }}</div>

    @elseif($tab === 'berjalan')
        <div class="mb-4 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
            <b>{{ $ringkasan['jumlah_berjalan'] }} transaksi berjalan</b> senilai {{ $rp($ringkasan['nilai_berjalan']) }}.
            Komisi yang akan diterima Browly saat selesai: <b>{{ $rp($ringkasan['komisi_qris_menunggu'] + $ringkasan['komisi_tunai_menunggu']) }}</b>
            ({{ $rp($ringkasan['komisi_qris_menunggu']) }} dari QRIS, {{ $rp($ringkasan['komisi_tunai_menunggu']) }} dari tunai yang dipotong dari saldo pemilik).
        </div>
        @include('keuangan.partials.transaksi-berjalan', ['transaksi' => $berjalan, 'tampilPemilik' => true])

    @elseif($tab === 'penarikan')
        <div class="space-y-3">
            @forelse($penarikans as $p)
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono text-[11px] font-bold bg-slate-100 px-2 py-0.5 rounded">{{ $p->kode }}</span>
                                @include('keuangan.partials.status', ['status' => $p->status, 'label' => $p->label_status])
                            </div>
                            <div class="text-sm font-extrabold text-slate-900 mt-2">{{ $p->user->name }} <span class="text-xs font-medium text-slate-400">({{ $p->user->email }})</span></div>
                            <div class="text-xs text-slate-600 mt-1">Transfer ke <b>{{ $p->nama_tujuan }}</b> <span class="font-mono">{{ $p->nomor_tujuan }}</span> a.n. <b>{{ $p->atas_nama }}</b></div>
                            <div class="text-[10px] text-slate-400 mt-0.5">Diajukan {{ $p->created_at->translatedFormat('d M Y, H:i') }}@if($p->diproses_at) &middot; diproses {{ $p->diproses_at->translatedFormat('d M Y, H:i') }} oleh {{ $p->pemroses?->name ?? 'sistem' }}@endif</div>
                            @if($p->no_referensi)<div class="text-[11px] text-emerald-700 mt-1">No. referensi: <b>{{ $p->no_referensi }}</b></div>@endif
                            @if($p->status === 'DITOLAK')<div class="text-[11px] text-rose-700 mt-1">Alasan: {{ $p->catatan_admin }}</div>@endif
                        </div>
                        <div class="text-lg font-extrabold text-slate-900">{{ $rp($p->jumlah) }}</div>
                    </div>
                    @if($p->status === 'MENUNGGU')
                        <div class="mt-4 grid md:grid-cols-2 gap-3">
                            <form action="{{ route('admin.keuangan.penarikan.selesai', $p) }}" method="POST" class="p-3 rounded-2xl bg-emerald-50/60 border border-emerald-100 space-y-2">
                                @csrf
                                <div class="text-[11px] font-extrabold text-emerald-800 uppercase tracking-wider">Sudah ditransfer</div>
                                <input type="text" name="no_referensi" placeholder="No. referensi transfer (opsional)" maxlength="60" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-300">
                                <button type="submit" class="w-full py-2 rounded-lg text-xs font-extrabold text-white bg-emerald-600 hover:bg-emerald-500" onclick="return confirm('Tandai penarikan {{ $p->kode }} sudah ditransfer ke pemilik?')">Tandai Selesai</button>
                            </form>
                            <form action="{{ route('admin.keuangan.penarikan.tolak', $p) }}" method="POST" class="p-3 rounded-2xl bg-rose-50/60 border border-rose-100 space-y-2">
                                @csrf
                                <div class="text-[11px] font-extrabold text-rose-800 uppercase tracking-wider">Tolak (dana kembali ke saldo)</div>
                                <input type="text" name="catatan_admin" required placeholder="Alasan penolakan" maxlength="300" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-300">
                                <button type="submit" class="w-full py-2 rounded-lg text-xs font-extrabold text-white bg-rose-600 hover:bg-rose-500" onclick="return confirm('Tolak penarikan {{ $p->kode }}?')">Tolak</button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="py-14 text-center text-sm text-slate-400 bg-white rounded-3xl border border-slate-200">Belum ada permintaan penarikan.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $penarikans->links() }}</div>

    @elseif($tab === 'setoran')
        <div class="space-y-3">
            @forelse($setorans as $s)
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-mono text-[11px] font-bold bg-slate-100 px-2 py-0.5 rounded">{{ $s->kode }}</span>
                                @include('keuangan.partials.status', ['status' => $s->status, 'label' => $s->label_status])
                            </div>
                            <div class="text-sm font-extrabold text-slate-900 mt-2">{{ $s->user->name }} <span class="text-xs font-medium text-slate-400">({{ $s->user->email }})</span></div>
                            <div class="text-xs text-slate-600 mt-1">Via {{ $s->metode === 'qris' ? 'QRIS (simulasi)' : 'transfer bank' }}@if($s->bank_pengirim) &middot; dari <b>{{ $s->bank_pengirim }}</b> a.n. <b>{{ $s->nama_pengirim }}</b>@endif</div>
                            @if($s->no_referensi)<div class="text-[11px] text-slate-500 mt-0.5">No. referensi: <b>{{ $s->no_referensi }}</b></div>@endif
                            @if($s->catatan)<div class="text-[11px] text-slate-500 mt-0.5">Catatan pemilik: {{ $s->catatan }}</div>@endif
                            <div class="text-[10px] text-slate-400 mt-0.5">Dibuat {{ $s->created_at->translatedFormat('d M Y, H:i') }}</div>
                            @if($s->status === 'DITOLAK')<div class="text-[11px] text-rose-700 mt-1">Alasan: {{ $s->catatan_admin }}</div>@endif
                        </div>
                        <div class="text-lg font-extrabold text-slate-900">{{ $rp($s->jumlah) }}</div>
                    </div>
                    @if($s->status === 'MENUNGGU_KONFIRMASI')
                        <div class="mt-4 grid md:grid-cols-2 gap-3">
                            <form action="{{ route('admin.keuangan.setoran.konfirmasi', $s) }}" method="POST" class="p-3 rounded-2xl bg-emerald-50/60 border border-emerald-100 space-y-2">
                                @csrf
                                <div class="text-[11px] font-extrabold text-emerald-800 uppercase tracking-wider">Uang sudah masuk</div>
                                <button type="submit" class="w-full py-2 rounded-lg text-xs font-extrabold text-white bg-emerald-600 hover:bg-emerald-500" onclick="return confirm('Konfirmasi setoran {{ $s->kode }}? Saldo pemilik akan bertambah.')">Konfirmasi &amp; Tambah Saldo</button>
                            </form>
                            <form action="{{ route('admin.keuangan.setoran.tolak', $s) }}" method="POST" class="p-3 rounded-2xl bg-rose-50/60 border border-rose-100 space-y-2">
                                @csrf
                                <div class="text-[11px] font-extrabold text-rose-800 uppercase tracking-wider">Tolak setoran</div>
                                <input type="text" name="catatan_admin" required placeholder="Alasan penolakan" maxlength="300" class="w-full text-xs px-3 py-2 rounded-lg border border-slate-300">
                                <button type="submit" class="w-full py-2 rounded-lg text-xs font-extrabold text-white bg-rose-600 hover:bg-rose-500" onclick="return confirm('Tolak setoran {{ $s->kode }}?')">Tolak</button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="py-14 text-center text-sm text-slate-400 bg-white rounded-3xl border border-slate-200">Belum ada setoran dari pemilik.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $setorans->links() }}</div>

    @elseif($tab === 'pemilik')
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="scroll-hint overflow-x-auto">
                <table class="w-full text-xs min-w-[560px]">
                    <thead><tr class="text-left text-[10px] uppercase tracking-wider text-slate-400 border-b border-slate-100"><th class="px-5 py-3">Pemilik</th><th class="px-5 py-3">Email</th><th class="px-5 py-3 text-right">Saldo</th><th class="px-5 py-3">Status</th></tr></thead>
                    <tbody>
                        @forelse($pemiliks as $u)
                            <tr class="border-b border-slate-50">
                                <td class="px-5 py-3 font-bold text-slate-900">{{ $u->name }}</td>
                                <td class="px-5 py-3 text-slate-500">{{ $u->email }}</td>
                                <td class="px-5 py-3 text-right font-extrabold {{ $u->saldo < 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $rp($u->saldo) }}</td>
                                <td class="px-5 py-3">@if($u->saldo < 0)<span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold">Wajib setor</span>@elseif($u->saldo > 0)<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Ada saldo</span>@else<span class="text-slate-400">-</span>@endif</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-10 text-center text-slate-400">Belum ada data pemilik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="scroll-hint overflow-x-auto">
                <table class="w-full text-xs min-w-[700px]">
                    <thead><tr class="text-left text-[10px] uppercase tracking-wider text-slate-400 border-b border-slate-100"><th class="px-5 py-3">Waktu</th><th class="px-5 py-3">Pemilik</th><th class="px-5 py-3">Jenis</th><th class="px-5 py-3">Keterangan</th><th class="px-5 py-3 text-right">Jumlah</th></tr></thead>
                    <tbody>
                        @forelse($mutasis as $m)
                            <tr class="border-b border-slate-50 align-top">
                                <td class="px-5 py-3 text-slate-500 whitespace-nowrap">{{ $m->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-5 py-3 font-bold text-slate-900">{{ $m->user->name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $m->label_tipe }}</td>
                                <td class="px-5 py-3 text-slate-500">{{ $m->keterangan }}</td>
                                <td class="px-5 py-3 text-right font-extrabold whitespace-nowrap {{ $m->jumlah >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $m->jumlah >= 0 ? '+' : '' }}{{ $rp($m->jumlah) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-10 text-center text-slate-400">Belum ada mutasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $mutasis->links() }}</div>
    @endif
</div>

{{-- ================= POP UP: Tarik / Setor kas Browly ================= --}}
@php
    $bankList = config('browly.bank');
    $ewalletList = config('browly.ewallet');
    $lbl = 'block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5';
    $inp = 'w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white';
    $kasBuka = old('_kas');
@endphp
@foreach(['tarik' => 'Tarik Dana dari Kas Browly', 'setor' => 'Setor Dana ke Kas Browly'] as $jenis => $judul)
    <div id="kasModal-{{ $jenis }}" role="dialog" aria-modal="true"
         style="position:fixed;inset:0;z-index:70;background:rgba(15,23,42,.55);display:none;align-items:center;justify-content:center;padding:1rem;"
         onclick="if (event.target === this) closeKasModal()">
        <div class="bg-white rounded-3xl shadow-2xl w-full border border-slate-200" style="max-width:28rem;max-height:92vh;overflow-y:auto;">
            <div class="flex items-start justify-between gap-3 p-6 pb-2">
                <div>
                    <h2 class="text-sm font-black text-slate-900 flex items-center gap-2">
                        <i data-lucide="{{ $jenis === 'tarik' ? 'upload' : 'download' }}" class="w-4 h-4 text-emerald-600"></i> {{ $judul }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        @if($jenis === 'tarik')
                            Dana milik Browly yang dapat ditarik saat ini: <b class="text-emerald-700">{{ $rp($dapatDitarik) }}</b>.
                        @else
                            Menambah kas virtual Browly (simulasi). Kas saat ini {{ $rp($ringkasan['kas_virtual']) }}.
                        @endif
                    </p>
                </div>
                <button type="button" onclick="closeKasModal()" aria-label="Tutup" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form action="{{ route($jenis === 'tarik' ? 'admin.keuangan.kas.tarik' : 'admin.keuangan.kas.setor') }}" method="POST" class="p-6 pt-4 space-y-4">
                @csrf
                @php $aktif = $kasBuka === $jenis; @endphp
                <div>
                    <label class="{{ $lbl }}">Jumlah (Rp)</label>
                    <input type="number" name="jumlah" required min="1" step="1" inputmode="numeric" value="{{ $aktif ? old('jumlah') : '' }}" placeholder="Contoh: 50000" class="{{ $inp }}">
                    @if($aktif)@error('jumlah')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror @endif
                </div>

                <div>
                    <label class="{{ $lbl }}">{{ $jenis === 'tarik' ? 'Tujuan Transfer' : 'Sumber Dana' }}</label>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        @foreach(['bank' => 'Bank', 'ewallet' => 'E-Wallet'] as $tv => $tl)
                            <label class="cursor-pointer">
                                <input type="radio" name="tipe_tujuan" value="{{ $tv }}" class="peer sr-only" data-kas-tipe="{{ $jenis }}"
                                       @checked(($aktif ? old('tipe_tujuan', 'bank') : 'bank') === $tv)>
                                <span class="block text-center py-2 rounded-xl border border-slate-300 text-xs font-bold text-slate-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition">{{ $tl }}</span>
                            </label>
                        @endforeach
                    </div>
                    {{-- Kolom pilih bank/e-wallet yang bisa dicari dengan mengetik --}}
                    <div style="position:relative;">
                        <input type="hidden" name="nama_tujuan" id="kasNama-{{ $jenis }}" value="{{ $aktif ? old('nama_tujuan') : '' }}">
                        <input type="text" id="kasCari-{{ $jenis }}" required autocomplete="off" spellcheck="false" role="combobox" aria-expanded="false"
                               placeholder="Ketik untuk mencari bank..." style="padding-right:2.25rem;" class="{{ $inp }}">
                        <span style="position:absolute;right:.85rem;top:50%;transform:translateY(-50%);pointer-events:none;color:#94a3b8;display:flex;">
                            <i data-lucide="search" style="width:15px;height:15px;"></i>
                        </span>
                        <div id="kasList-{{ $jenis }}" role="listbox"
                             style="display:none;position:absolute;left:0;right:0;top:calc(100% + 4px);z-index:20;max-height:11.5rem;overflow-y:auto;background:#fff;border:1px solid #e2e8f0;border-radius:.9rem;box-shadow:0 12px 28px -8px rgba(15,23,42,.25);padding:.35rem;"></div>
                    </div>
                    @if($aktif)@error('nama_tujuan')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="{{ $lbl }}">No. Rekening / E-Wallet @if($jenis === 'setor')<span class="normal-case font-medium text-slate-400">(opsional)</span>@endif</label>
                        <input type="text" name="nomor_tujuan" inputmode="numeric" @if($jenis === 'tarik') required @endif value="{{ $aktif ? old('nomor_tujuan') : '' }}" placeholder="Hanya angka" class="{{ $inp }}">
                        @if($aktif)@error('nomor_tujuan')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror @endif
                    </div>
                    <div>
                        <label class="{{ $lbl }}">Atas Nama @if($jenis === 'setor')<span class="normal-case font-medium text-slate-400">(opsional)</span>@endif</label>
                        <input type="text" name="atas_nama" maxlength="80" @if($jenis === 'tarik') required @endif value="{{ $aktif ? old('atas_nama') : '' }}" class="{{ $inp }}">
                        @if($aktif)@error('atas_nama')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror @endif
                    </div>
                </div>

                <div>
                    <label class="{{ $lbl }}">Catatan <span class="normal-case font-medium text-slate-400">(opsional)</span></label>
                    <input type="text" name="catatan" maxlength="300" value="{{ $aktif ? old('catatan') : '' }}" placeholder="Contoh: pencairan komisi bulan Desember" class="{{ $inp }}">
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <button type="submit" class="flex-1 flex justify-center items-center gap-2 py-3 px-4 rounded-2xl text-xs font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 transition cursor-pointer"
                            onclick="return confirm('{{ $jenis === 'tarik' ? 'Tarik dana dari kas Browly sekarang?' : 'Setor dana ke kas Browly sekarang?' }}')">
                        <i data-lucide="check" class="w-4 h-4"></i> {{ $jenis === 'tarik' ? 'Tarik Dana' : 'Setor ke Kas' }}
                    </button>
                    <button type="button" onclick="closeKasModal()" class="py-3 px-5 rounded-2xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

@push('scripts')
<script>
    const KAS_BANK = @json($bankList);
    const KAS_EWALLET = @json($ewalletList);

    // Pilih bank / e-wallet dengan mengetik (pencarian langsung), tidak perlu scroll daftar panjang
    function initKasCombo(jenis) {
        const hidden = document.getElementById('kasNama-' + jenis);
        const input = document.getElementById('kasCari-' + jenis);
        const list = document.getElementById('kasList-' + jenis);
        let active = -1, shown = [];

        const tipe = () => document.querySelector('input[data-kas-tipe="' + jenis + '"]:checked')?.value === 'ewallet' ? 'ewallet' : 'bank';
        const daftar = () => tipe() === 'ewallet' ? KAS_EWALLET : KAS_BANK;
        const validity = () => input.setCustomValidity(hidden.value ? '' : 'Pilih bank atau e-wallet dari daftar yang muncul.');

        function close() { list.style.display = 'none'; input.setAttribute('aria-expanded', 'false'); active = -1; }

        function paintActive() {
            [...list.children].forEach((el, i) => { if (el.dataset.name) el.style.background = i === active ? '#ecfdf5' : (el.dataset.name === hidden.value ? '#f0fdf4' : ''); });
            const el = list.children[active]; if (el && el.scrollIntoView) el.scrollIntoView({ block: 'nearest' });
        }

        function render(query) {
            const q = (query || '').trim().toLowerCase();
            shown = daftar().filter(n => !q || n.toLowerCase().includes(q));
            list.innerHTML = '';
            if (!shown.length) {
                const empty = document.createElement('div');
                empty.textContent = 'Tidak ditemukan. Coba kata kunci lain.';
                empty.style.cssText = 'padding:.6rem .75rem;font-size:.75rem;color:#94a3b8;text-align:center;font-style:italic;';
                list.appendChild(empty);
            }
            shown.forEach((n, i) => {
                const el = document.createElement('div');
                el.dataset.name = n;
                el.setAttribute('role', 'option');
                el.style.cssText = 'padding:.5rem .75rem;border-radius:.6rem;font-size:.8rem;color:#334155;cursor:pointer;display:flex;justify-content:space-between;gap:.5rem;';
                el.textContent = n;
                if (n === hidden.value) { el.style.fontWeight = '800'; el.style.color = '#047857'; el.insertAdjacentHTML('beforeend', '<span>✓</span>'); }
                el.addEventListener('mouseenter', () => { active = i; paintActive(); });
                el.addEventListener('mousedown', e => { e.preventDefault(); choose(n); });
                list.appendChild(el);
            });
            active = shown.length && q ? 0 : -1;
            list.style.display = 'block';
            input.setAttribute('aria-expanded', 'true');
            paintActive();
        }

        function choose(name) {
            hidden.value = name; input.value = name; validity(); close();
        }

        input.addEventListener('focus', () => render(hidden.value && input.value === hidden.value ? '' : input.value));
        input.addEventListener('click', () => { if (list.style.display === 'none') render(hidden.value && input.value === hidden.value ? '' : input.value); });
        input.addEventListener('input', () => { hidden.value = ''; validity(); render(input.value); });
        input.addEventListener('keydown', e => {
            if (list.style.display === 'none' && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) { render(input.value); e.preventDefault(); return; }
            if (e.key === 'ArrowDown') { e.preventDefault(); active = Math.min(active + 1, shown.length - 1); paintActive(); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); active = Math.max(active - 1, 0); paintActive(); }
            else if (e.key === 'Enter') { if (list.style.display !== 'none') { e.preventDefault(); const pick = shown[active] ?? (shown.length === 1 ? shown[0] : null); if (pick) choose(pick); } }
            else if (e.key === 'Escape' && list.style.display !== 'none') { e.stopPropagation(); close(); }
        });
        input.addEventListener('blur', () => {
            // Jika teks persis sama dengan satu pilihan, anggap terpilih; selain itu pilihan harus dari daftar
            if (!hidden.value) {
                const exact = daftar().find(n => n.toLowerCase() === input.value.trim().toLowerCase());
                if (exact) choose(exact);
            }
            close();
            if (hidden.value) input.value = hidden.value;
        });

        document.querySelectorAll('input[data-kas-tipe="' + jenis + '"]').forEach(r => r.addEventListener('change', () => {
            hidden.value = ''; input.value = ''; validity();
            input.placeholder = tipe() === 'ewallet' ? 'Ketik untuk mencari e-wallet...' : 'Ketik untuk mencari bank...';
            close();
        }));

        if (hidden.value) input.value = hidden.value;
        input.placeholder = tipe() === 'ewallet' ? 'Ketik untuk mencari e-wallet...' : 'Ketik untuk mencari bank...';
        validity();
    }
    ['tarik', 'setor'].forEach(initKasCombo);

    function openKasModal(jenis) {
        closeKasModal();
        document.getElementById('kasModal-' + jenis).style.display = 'flex';
        document.body.style.overflow = 'hidden';
        setTimeout(() => document.querySelector('#kasModal-' + jenis + ' input[name="jumlah"]')?.focus(), 50);
        if (window.lucide) lucide.createIcons();
    }
    function closeKasModal() {
        ['tarik', 'setor'].forEach(j => { document.getElementById('kasModal-' + j).style.display = 'none'; });
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeKasModal(); });
    @if($kasBuka === 'tarik' || $kasBuka === 'setor')
        document.addEventListener('DOMContentLoaded', () => openKasModal(@json($kasBuka)));
    @endif
</script>
@endpush
@endsection
