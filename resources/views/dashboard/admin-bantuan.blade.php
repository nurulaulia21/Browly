@extends('layouts.app')

@section('title', 'Pengajuan Bantuan - Browly')

@section('content')
@php
    $tabs = [
        'baru' => 'Baru',
        'diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai',
        'semua' => 'Semua',
    ];
    $badge = ['baru' => 'bg-amber-100 text-amber-800', 'diproses' => 'bg-blue-100 text-blue-800', 'selesai' => 'bg-emerald-100 text-emerald-800'];
    $tz = config('browly.zona_waktu', 'Asia/Makassar');
    $inp = 'w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white';
@endphp
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <span class="text-xs font-extrabold tracking-wider text-indigo-600 uppercase">Super Administrator</span>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Pengajuan Bantuan</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Kotak masuk pengajuan bantuan dari penyewa dan pemilik barang. Balasan Anda tampil langsung di halaman Bantuan pengguna.</p>
    </div>

    <div class="scroll-hint flex items-center gap-2 overflow-x-auto pb-2 mb-6 border-b border-slate-200">
        @foreach($tabs as $kunci => $nama)
            <a href="{{ route('admin.bantuan.index', ['status' => $kunci]) }}"
               class="px-4 py-2.5 rounded-t-xl text-xs font-bold whitespace-nowrap transition flex items-center gap-2 {{ $tab === $kunci ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100' }}">
                {{ $nama }}
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $tab === $kunci ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600' }}">{{ $counts[$kunci] }}</span>
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse($tikets as $t)
            @php
                $wa = $t->user->phone ? 'https://wa.me/' . (str_starts_with(preg_replace('/\D/', '', $t->user->phone), '0') ? '62' . substr(preg_replace('/\D/', '', $t->user->phone), 1) : preg_replace('/\D/', '', $t->user->phone)) : null;
            @endphp
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-6">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="font-mono text-[11px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">{{ $t->kode }}</span>
                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $badge[$t->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $t->status_label }}</span>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $t->kategori_label }}</span>
                    <span class="ml-auto text-[11px] text-slate-400">{{ $t->created_at->timezone($tz)->format('d M Y, H:i') }}</span>
                </div>

                <h3 class="text-base font-extrabold text-slate-900">{{ $t->subjek }}</h3>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1.5 text-xs text-slate-500">
                    <span>Pengirim: <strong class="text-slate-700">{{ $t->user->name }}</strong></span>
                    <span>{{ $t->user->email }}</span>
                    @if($t->user->phone)
                        <span>{{ $t->user->phone }}</span>
                        @if($wa)
                            <a href="{{ $wa }}" target="_blank" rel="noopener" class="font-bold text-emerald-700 hover:underline">Hubungi via WhatsApp</a>
                        @endif
                    @endif
                    @if($t->booking)
                        <span>Transaksi:
                            <a href="{{ route('booking.show', $t->booking->booking_code) }}" class="font-bold text-indigo-700 hover:underline">{{ $t->booking->booking_code }}</a>
                            @if($t->booking->barang) · {{ $t->booking->barang->nama_barang }}@endif
                        </span>
                    @endif
                </div>

                <p class="mt-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed whitespace-pre-line">{{ $t->pesan }}</p>

                <form action="{{ route('admin.bantuan.update', $t->id) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="balasan-{{ $t->id }}" class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Balasan Admin
                            @if($t->dibalas_at)
                                <span class="normal-case font-medium text-slate-400">· terakhir dibalas {{ $t->dibalas_at->timezone($tz)->format('d M Y, H:i') }}@if($t->admin) oleh {{ $t->admin->name }}@endif</span>
                            @endif
                        </label>
                        <textarea id="balasan-{{ $t->id }}" name="balasan" rows="3" maxlength="2000" placeholder="Tulis balasan untuk pengguna..." class="{{ $inp }}">{{ old('balasan', $t->balasan) }}</textarea>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <select name="status" class="{{ $inp }}" style="width:auto;">
                            @foreach(\App\Models\TiketBantuan::STATUS as $k => $nama)
                                <option value="{{ $k }}" @selected($t->status === $k)>{{ $nama }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white text-xs font-extrabold transition cursor-pointer">
                            Simpan Balasan & Status
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-white p-12 text-center rounded-3xl border border-slate-200">
                <i data-lucide="inbox" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
                <h3 class="font-bold text-slate-700 text-sm">Tidak ada pengajuan bantuan</h3>
                <p class="text-xs text-slate-400 mt-1">Pengajuan dari pengguna pada kategori ini akan muncul di sini.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $tikets->links() }}</div>
</div>
@endsection
