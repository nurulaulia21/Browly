@extends('layouts.app')

@section('title', $pengguna->name . ' - Browly')

@section('content')
@php $milikSendiri = auth()->check() && auth()->id() === $pengguna->id; @endphp
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 max-w-5xl">
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center gap-5">
            <x-avatar :user="$pengguna" :size="96" />
            <div class="min-w-0 flex-1">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100/70 text-emerald-800">
                    <i data-lucide="user" class="w-3.5 h-3.5"></i> Profil Pengguna
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1 break-words">{{ $pengguna->name }}</h1>
                <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                    @if($pengguna->lokasi)
                        <span class="inline-flex items-center gap-1"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-rose-500"></i>{{ $pengguna->lokasi->kecamatan }}, {{ $pengguna->lokasi->kota }}</span>
                    @endif
                    <span class="inline-flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>Bergabung sejak {{ $pengguna->created_at->locale('id')->translatedFormat('F Y') }}</span>
                </div>
            </div>
            @if($milikSendiri)
                <a href="{{ route('profile.show') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-700 text-white text-xs font-extrabold transition shrink-0">
                    <i data-lucide="pencil" class="w-4 h-4"></i> Edit Profil
                </a>
            @endif
        </div>

        <div class="grid grid-cols-3 gap-3 mt-6">
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                <div class="text-xl font-black text-slate-900">{{ $stats['barang'] }}</div>
                <div class="text-[11px] text-slate-500 font-medium">Barang disewakan</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                <div class="text-xl font-black text-slate-900">{{ $stats['selesai'] }}</div>
                <div class="text-[11px] text-slate-500 font-medium">Transaksi selesai</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                <div class="text-xl font-black text-slate-900 inline-flex items-center gap-1">
                    <i data-lucide="star" class="w-4 h-4 text-amber-400 fill-amber-400"></i>{{ $stats['ulasan'] > 0 ? $stats['rating'] : '-' }}
                </div>
                <div class="text-[11px] text-slate-500 font-medium">{{ $stats['ulasan'] }} ulasan</div>
            </div>
        </div>
    </div>

    <section class="mt-8">
        <h2 class="text-base font-black text-slate-900 flex items-center gap-2 mb-4">
            <i data-lucide="package" class="w-4 h-4 text-emerald-600"></i> Barang yang Disewakan
        </h2>

        @if($barangs->isEmpty())
            <div class="bg-white p-12 text-center rounded-3xl border border-slate-200">
                <i data-lucide="package-open" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
                <h3 class="font-bold text-slate-700 text-sm">Belum ada barang untuk disewakan</h3>
                <p class="text-xs text-slate-400 mt-1">{{ $milikSendiri ? 'Tambahkan barang pertama Anda lewat menu Sewakan Barang Baru.' : 'Pengguna ini belum menyewakan barang apa pun.' }}</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($barangs as $item)
                    <a href="{{ route('barangs.show', $item->slug) }}"
                       class="group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:shadow-slate-200/70 hover:border-emerald-400/80 transition">
                        <div class="relative aspect-4/3 bg-slate-100 overflow-hidden">
                            <img src="{{ $item->foto }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @if($item->kategori)
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-extrabold bg-white/95 text-slate-800 shadow-sm border border-slate-200/60">{{ $item->kategori->nama }}</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="text-[11px] text-slate-500 flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3 h-3 text-rose-500"></i>{{ $item->lokasi->kecamatan ?? '-' }}, {{ $item->lokasi->kota ?? '-' }}
                            </div>
                            <h3 class="font-extrabold text-slate-900 text-sm mt-1 truncate">{{ $item->nama_barang }}</h3>
                            <div class="mt-3 text-base font-black text-slate-900">
                                Rp{{ number_format($item->harga_sewa_per_hari, 0, ',', '.') }}<span class="text-[11px] font-normal text-slate-500">/hari</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
