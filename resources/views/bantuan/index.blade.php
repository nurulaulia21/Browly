@extends('layouts.app')

@section('title', 'Bantuan - Browly')

@section('content')
@php
    $dendaHari = (int) config('browly.denda_keterlambatan_per_hari', 20000);
    $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');

    // Setiap item: [pertanyaan, jawaban]
    $faq = [
        'penyewa' => [
            'Memulai' => [
                ['Bagaimana cara menyewa barang?', "Buka <b>Katalog Barang</b>, pilih barang, lalu atur tanggal sewa dan metode pengambilan di formulir booking. Tekan <b>Ajukan Booking Sekarang</b>. Pemilik akan meninjau pengajuan Anda, lalu Anda melanjutkan ke pembayaran setelah disetujui."],
                ['Bagaimana cara memilih tanggal sewa?', "Di kalender ketersediaan pada halaman barang, klik <b>tanggal mulai</b> lalu klik <b>tanggal selesai</b>. Formulir booking terisi otomatis. Hijau = tersedia, kuning = menunggu konfirmasi, merah = sedang disewa, hitam = dipakai pemilik, ungu = pilihan Anda. Durasi sewa maksimal {$maxHari} hari per booking."],
                ['Berapa lama pemilik menyetujui booking saya?', "Pemilik memiliki waktu <b>24 jam</b> untuk menyetujui booking Anda."],
            ],
            'Pengantaran & Pembayaran' => [
                ['Bagaimana ongkos kirim dihitung?', "Jika memilih <b>Diantar Pemilik</b>, tentukan lokasi tujuan lewat tombol <b>Pilih via Maps</b>. Jarak dihitung otomatis dari lokasi barang ke lokasi tujuan Anda dengan tarif {$rp($tarifKm)} per km. Jarak pengantaran maksimal 50 km."],
                ['Metode pembayaran apa yang tersedia?', "Pembayaran lewat <b>QRIS</b> atau <b>Tunai (Cash/COD)</b>, tergantung opsi yang diterima pemilik pada barang tersebut."],
                ['Kapan saya bisa chat dengan pemilik?', "Ruang chat resmi aktif setelah pembayaran berhasil diselesaikan. Chat bisa dibuka dari halaman detail booking."],
            ],
            'Setelah Menyewa' => [
                ['Bagaimana cara mengembalikan barang?', "Buka detail booking Anda, lalu ajukan pengembalian. Pemilik kemudian mengonfirmasi bahwa barang sudah diterima kembali."],
                ['Bagaimana jika saya terlambat mengembalikan barang?', "Browly menampilkan peringatan saat batas pengembalian sudah dekat (H-1 dan hari terakhir). Jika lewat batas, dikenakan <b>denda keterlambatan {$rp($dendaHari)} per hari</b> sampai barang dikembalikan. Nilai akhir denda dikonfirmasi pemilik saat pengembalian."],
                ['Bagaimana cara memberi ulasan?', "Setelah transaksi selesai, Anda dapat memberi rating dan ulasan dari halaman detail booking."],
                ['Di mana saya melihat riwayat booking?', "Buka <b>Dashboard Penyewa</b>. Semua booking beserta statusnya tampil di sana."],
            ],
        ],
        'pemilik' => [
            'Mengelola Barang' => [
                ['Bagaimana cara menyewakan barang?', "Pilih <b>Sewakan Barang Baru</b> di menu samping, isi nama, kategori, lokasi, kondisi, harga per hari, foto, dan deskripsi, lalu tekan <b>Simpan &amp; Terbitkan Barang</b>."],
                ['Mengapa lokasi barang sebaiknya dipilih lewat Maps?', "Titik dari Maps disimpan sebagai lokasi barang, sehingga jarak pengantaran ke penyewa dihitung lebih akurat. Jika memilih dari daftar wilayah, jarak dihitung dari pusat kecamatan."],
                ['Bagaimana menonaktifkan sementara atau memblokir tanggal tertentu?', "Gunakan tombol status pada daftar barang di Dashboard Pemilik untuk menonaktifkan barang, dan fitur <b>blokir tanggal</b> untuk menandai tanggal ketika barang Anda pakai sendiri (tampil hitam di kalender)."],
            ],
            'Booking & Pengantaran' => [
                ['Bagaimana cara menyetujui atau menolak booking?', "Booking masuk tampil di Dashboard Pemilik. Pilih <b>Setujui</b> atau <b>Tolak</b>. Anda memiliki waktu <b>24 jam</b> untuk merespons."],
                ['Berapa tarif pengantaran?', "Tarif pengantaran ditetapkan Browly sebesar {$rp($tarifKm)} per km dan berlaku sama untuk semua barang. Jarak dihitung otomatis dari lokasi barang Anda ke lokasi penyewa, jadi Anda tidak perlu mengaturnya."],
                ['Bagaimana denda keterlambatan bekerja?', "Jika penyewa melewati batas pengembalian, sistem menghitung denda {$rp($dendaHari)} per hari terlambat dan menampilkannya di detail transaksi. Saat Anda mengonfirmasi pengembalian, nilai denda sudah terisi otomatis dan masih bisa Anda ubah."],
                ['Bagaimana mengonfirmasi barang sudah kembali?', "Setelah penyewa mengajukan pengembalian, buka detail booking dan konfirmasi bahwa barang sudah Anda terima kembali."],
            ],
            'Keuangan' => [
                ['Berapa komisi Browly?', "Browly mengambil komisi {$komisi}% dari total pembayaran setiap transaksi yang selesai. Sisanya menjadi pendapatan Anda."],
                ['Bagaimana cara menarik saldo?', "Buka menu <b>Keuangan</b>, pilih <b>Tarik</b>, lalu isi nominal dan rekening tujuan. Minimal penarikan {$rp($minTarik)}."],
                ['Apa itu setoran ke Browly?', "Jika saldo Anda minus, misalnya karena komisi dari transaksi tunai, Anda dapat menyetor lewat menu Keuangan, pilih <b>Setor</b>. Minimal setoran {$rp($minSetor)}."],
            ],
        ],
    ];

    $akun = [
        ['Bagaimana mengubah profil, foto, atau password?', "Buka <b>Profil Saya</b>. Di sana Anda dapat mengubah data diri, mengganti foto, dan memperbarui password."],
        ['Saya lupa password. Bagaimana?', "Di halaman masuk pilih <b>Lupa password</b> lalu ikuti langkahnya."],
        ['Bagaimana berpindah antara mode penyewa dan pemilik?', "Pilih <b>Ganti / Pilih Mode</b> di menu samping. Satu akun bisa dipakai untuk menyewa maupun menyewakan barang."],
    ];

    $langkah = [
        'penyewa' => [
            ['search', 'Pilih barang', 'Cari barang di Katalog.'],
            ['calendar-check', 'Pilih tanggal', 'Klik tanggal di kalender.'],
            ['credit-card', 'Bayar', 'Setelah booking disetujui pemilik.'],
            ['package-check', 'Gunakan & kembalikan', 'Lalu beri ulasan.'],
        ],
        'pemilik' => [
            ['plus-circle', 'Terbitkan barang', 'Isi detail dan lokasi.'],
            ['inbox', 'Tinjau booking', 'Setujui dalam 24 jam.'],
            ['truck', 'Serahkan barang', 'Ambil sendiri atau diantar.'],
            ['wallet', 'Terima pendapatan', 'Setelah transaksi selesai.'],
        ],
    ];
@endphp

<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 max-w-5xl">
    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100/70 text-emerald-800">
            <i data-lucide="life-buoy" class="w-3.5 h-3.5"></i> Pusat Bantuan · {{ $tabAwal === 'pemilik' ? 'Pemilik' : 'Penyewa' }}
        </span>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Ada yang bisa kami bantu?</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            {{ $tabAwal === 'pemilik' ? 'Panduan menyewakan barang di Browly untuk pemilik.' : 'Panduan menyewa barang di Browly untuk penyewa.' }}
        </p>
    </div>

    {{-- Pencarian --}}
    <div class="mb-6" style="position:relative;">
        <span style="position:absolute;left:16px;top:50%;transform:translateY(-50%);display:flex;pointer-events:none;color:#94a3b8;">
            <i data-lucide="search" style="width:16px;height:16px;"></i>
        </span>
        <input type="text" id="helpSearch" placeholder="Cari pertanyaan, misalnya: ongkir, komisi, kalender..."
               style="padding-left:44px;"
               class="w-full pr-4 py-3 rounded-2xl border border-slate-300 text-xs sm:text-sm bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium transition">
    </div>

    @foreach([$tabAwal] as $peran)
        <div class="help-panel space-y-6" data-panel="{{ $peran }}">
            {{-- Alur singkat --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 help-steps">
                @foreach($langkah[$peran] as $i => $st)
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-[11px] font-black flex items-center justify-center">{{ $i + 1 }}</span>
                            <i data-lucide="{{ $st[0] }}" class="w-4 h-4 text-emerald-600"></i>
                        </div>
                        <div class="text-xs font-extrabold text-slate-800">{{ $st[1] }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $st[2] }}</div>
                    </div>
                @endforeach
            </div>

            @foreach($faq[$peran] as $judul => $items)
                <section class="help-section">
                    <h2 class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mb-2 px-1">{{ $judul }}</h2>
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm divide-y divide-slate-100 overflow-hidden">
                        @foreach($items as $item)
                            <details class="help-item group">
                                <summary class="flex items-center justify-between gap-3 px-5 py-4 cursor-pointer list-none text-xs sm:text-sm font-bold text-slate-800 hover:bg-slate-50 transition">
                                    <span>{{ $item[0] }}</span>
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                                </summary>
                                <div class="px-5 pb-4 text-xs sm:text-[13px] text-slate-600 leading-relaxed">{!! $item[1] !!}</div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endforeach

            <section class="help-section">
                <h2 class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mb-2 px-1">Akun</h2>
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm divide-y divide-slate-100 overflow-hidden">
                    @foreach($akun as $item)
                        <details class="help-item group">
                            <summary class="flex items-center justify-between gap-3 px-5 py-4 cursor-pointer list-none text-xs sm:text-sm font-bold text-slate-800 hover:bg-slate-50 transition">
                                <span>{{ $item[0] }}</span>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0 transition-transform group-open:rotate-180"></i>
                            </summary>
                            <div class="px-5 pb-4 text-xs sm:text-[13px] text-slate-600 leading-relaxed">{!! $item[1] !!}</div>
                        </details>
                    @endforeach
                </div>
            </section>
        </div>
    @endforeach

    <p id="helpEmpty" class="hidden text-center text-xs text-slate-500 py-10">
        Tidak ada hasil untuk pencarian tersebut. Coba kata kunci lain, atau
        <button type="button" onclick="openTiketModal()" class="font-bold text-emerald-700 underline cursor-pointer">ajukan bantuan ke admin</button>.
    </p>

    {{-- ================= Ajukan Bantuan ke Admin ================= --}}
    @if(auth()->user()->isAdmin())
        <div class="mt-8 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-black text-slate-900">Pengajuan Bantuan Pengguna</h2>
                <p class="text-xs text-slate-500 mt-1">Pengajuan dari penyewa dan pemilik masuk ke kotak masuk admin.</p>
            </div>
            <a href="{{ route('admin.bantuan.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-700 text-white text-xs font-extrabold transition">
                <i data-lucide="inbox" class="w-4 h-4"></i> Buka Kotak Masuk
            </a>
        </div>
    @else
        <div class="mt-8 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <span class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                    <i data-lucide="headset" class="w-5 h-5"></i>
                </span>
                <div>
                    <h2 class="text-sm font-black text-slate-900">Belum menemukan jawaban?</h2>
                    <p class="text-xs text-slate-500 mt-1">Ajukan bantuan dan admin Browly akan membalas langsung di halaman ini.</p>
                </div>
            </div>
            <button type="button" onclick="openTiketModal()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-extrabold shadow-md shadow-emerald-600/20 transition cursor-pointer shrink-0">
                <i data-lucide="send" class="w-4 h-4"></i> Ajukan Bantuan
            </button>
        </div>

        @if($tikets->isNotEmpty())
            <section class="mt-6">
                <h2 class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mb-2 px-1">Pengajuan Bantuan Saya</h2>
                <div class="space-y-3">
                    @foreach($tikets as $t)
                        @php
                            $badge = ['baru' => 'bg-amber-100 text-amber-800', 'diproses' => 'bg-blue-100 text-blue-800', 'selesai' => 'bg-emerald-100 text-emerald-800'][$t->status] ?? 'bg-slate-100 text-slate-700';
                        @endphp
                        <div class="bg-white rounded-2xl border {{ in_array($t->id, $balasanBaruIds) ? 'border-emerald-400 ring-2 ring-emerald-100' : 'border-slate-200' }} shadow-sm p-4 sm:p-5">
                            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                <span class="font-mono text-[11px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">{{ $t->kode }}</span>
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full {{ $badge }}">{{ $t->status_label }}</span>
                                <span class="text-[10px] font-semibold text-slate-400">{{ $t->kategori_label }}</span>
                                @if(in_array($t->id, $balasanBaruIds))
                                    <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-emerald-600 text-white">Balasan baru</span>
                                @endif
                                <span class="ml-auto text-[10px] text-slate-400">{{ $t->created_at->timezone(config('browly.zona_waktu', 'Asia/Makassar'))->format('d M Y, H:i') }}</span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900">{{ $t->subjek }}</h3>
                            @if($t->booking)
                                <p class="text-[11px] text-slate-500 mt-0.5">Transaksi: <a href="{{ route('booking.show', $t->booking->booking_code) }}" class="font-bold text-emerald-700 hover:underline">{{ $t->booking->booking_code }}</a>@if($t->booking->barang) · {{ $t->booking->barang->nama_barang }}@endif</p>
                            @endif
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed whitespace-pre-line">{{ $t->pesan }}</p>

                            @if($t->balasan)
                                <div class="mt-3 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200">
                                    <div class="text-[11px] font-extrabold text-emerald-800 flex items-center gap-1.5">
                                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                        Balasan Admin Browly
                                        @if($t->dibalas_at)
                                            <span class="font-medium text-emerald-700/70">· {{ $t->dibalas_at->timezone(config('browly.zona_waktu', 'Asia/Makassar'))->format('d M Y, H:i') }}</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-emerald-900 mt-1.5 leading-relaxed whitespace-pre-line">{{ $t->balasan }}</p>
                                </div>
                            @else
                                <p class="mt-3 text-[11px] text-slate-400 italic">Menunggu balasan admin.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endif

    {{-- Kontak (tampil bila diisi di .env) --}}
    @if($kontakEmail || $kontakWa)
        <div class="mt-8 bg-gradient-to-br from-emerald-600 to-teal-600 rounded-3xl p-6 text-white shadow-md shadow-emerald-600/20">
            <h2 class="text-base font-black">Masih butuh bantuan?</h2>
            <p class="text-xs text-emerald-50 mt-1">Tim Browly siap membantu Anda.</p>
            <div class="flex flex-wrap gap-3 mt-4">
                @if($kontakWa)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $kontakWa) }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-emerald-700 text-xs font-extrabold hover:bg-emerald-50 transition">
                        <i data-lucide="message-circle" class="w-4 h-4"></i> WhatsApp
                    </a>
                @endif
                @if($kontakEmail)
                    <a href="mailto:{{ $kontakEmail }}"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/15 border border-white/30 text-white text-xs font-extrabold hover:bg-white/25 transition">
                        <i data-lucide="mail" class="w-4 h-4"></i> {{ $kontakEmail }}
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
(function () {
    const activeTab = @json($tabAwal);
    const search = document.getElementById('helpSearch');
    const empty = document.getElementById('helpEmpty');

    function applyFilter() {
        const q = search.value.trim().toLowerCase();
        const panel = document.querySelector(`.help-panel[data-panel="${activeTab}"]`);
        let total = 0;
        panel.querySelectorAll('.help-section').forEach(sec => {
            let shown = 0;
            sec.querySelectorAll('.help-item').forEach(item => {
                const match = !q || item.textContent.toLowerCase().includes(q);
                item.classList.toggle('hidden', !match);
                if (match) shown++;
                if (q && match) item.setAttribute('open', ''); else item.removeAttribute('open');
            });
            sec.classList.toggle('hidden', shown === 0);
            total += shown;
        });
        panel.querySelector('.help-steps')?.classList.toggle('hidden', !!q);
        empty.classList.toggle('hidden', total > 0);
    }

    search.addEventListener('input', applyFilter);
})();
</script>
@endpush
@unless(auth()->user()->isAdmin())
{{-- ================= POP UP: Ajukan Bantuan ================= --}}
<div id="tiketModal" role="dialog" aria-modal="true" aria-labelledby="tiketModalTitle"
     style="position:fixed;inset:0;z-index:70;background:rgba(15,23,42,.55);display:none;align-items:center;justify-content:center;padding:1rem;"
     onclick="if (event.target === this) closeTiketModal()">
    <div class="bg-white rounded-3xl shadow-2xl w-full border border-slate-200" style="max-width:30rem;max-height:92vh;overflow-y:auto;">
        <div class="flex items-start justify-between gap-3 p-6 pb-2">
            <div>
                <div class="flex items-center gap-2">
                    <i data-lucide="headset" class="w-4 h-4 text-emerald-600"></i>
                    <h2 id="tiketModalTitle" class="text-sm font-black text-slate-900">Ajukan Bantuan</h2>
                </div>
                <p class="text-xs text-slate-500 mt-1">Pengajuan Anda langsung masuk ke admin Browly.</p>
            </div>
            <button type="button" onclick="closeTiketModal()" aria-label="Tutup"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('bantuan.store') }}" method="POST" class="p-6 pt-4 space-y-4" id="tiketForm">
            @csrf
            @php
                $lbl = 'block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5';
                $inp = 'w-full text-xs sm:text-sm px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 bg-white';
            @endphp

            <div>
                <label for="tiket_kategori" class="{{ $lbl }}">Kategori Masalah</label>
                <select id="tiket_kategori" name="kategori" required class="{{ $inp }}">
                    <option value="">-- Pilih kategori --</option>
                    @foreach(\App\Models\TiketBantuan::KATEGORI as $k => $nama)
                        <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $nama }}</option>
                    @endforeach
                </select>
                @error('kategori')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="tiket_booking" class="{{ $lbl }}">Transaksi Terkait <span class="normal-case font-medium text-slate-400">(opsional)</span></label>
                <select id="tiket_booking" name="booking_code" class="{{ $inp }}">
                    <option value="">Tidak terkait transaksi tertentu</option>
                    @foreach($bookingsUser as $b)
                        <option value="{{ $b->booking_code }}" @selected(old('booking_code') === $b->booking_code)>{{ $b->booking_code }}@if($b->barang) · {{ $b->barang->nama_barang }}@endif</option>
                    @endforeach
                </select>
                @error('booking_code')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="tiket_subjek" class="{{ $lbl }}">Judul Masalah</label>
                <input id="tiket_subjek" name="subjek" type="text" required maxlength="120" value="{{ old('subjek') }}" placeholder="Contoh: Pembayaran QRIS belum terkonfirmasi" class="{{ $inp }}">
                @error('subjek')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="tiket_pesan" class="{{ $lbl }}">Jelaskan Masalah Anda</label>
                <textarea id="tiket_pesan" name="pesan" rows="5" required minlength="10" maxlength="2000" placeholder="Ceritakan kronologi atau kendala yang Anda alami..." class="{{ $inp }}">{{ old('pesan') }}</textarea>
                @error('pesan')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 pt-1">
                <button type="submit" class="flex-1 flex justify-center items-center gap-2 py-3 px-4 rounded-2xl text-xs font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 transition cursor-pointer">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Kirim ke Admin</span>
                </button>
                <button type="button" onclick="closeTiketModal()" class="py-3 px-5 rounded-2xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openTiketModal() {
        document.getElementById('tiketModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
        setTimeout(() => document.getElementById('tiket_kategori')?.focus(), 50);
        if (window.lucide) lucide.createIcons();
    }
    function closeTiketModal() {
        document.getElementById('tiketModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && document.getElementById('tiketModal').style.display === 'flex') closeTiketModal();
    });
    @if($errors->hasAny(['kategori', 'booking_code', 'subjek', 'pesan']))
        document.addEventListener('DOMContentLoaded', openTiketModal);
    @endif
</script>
@endpush
@endunless
@endsection
