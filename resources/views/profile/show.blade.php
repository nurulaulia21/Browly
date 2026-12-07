@extends('layouts.app')

@section('title', 'Profil Saya - Browly')

@section('content')
@php
    $editOpen = $errors->hasAny(['name', 'email', 'phone', 'lokasi_id', 'alamat_lengkap']);
    $pwOpen = $errors->hasAny(['current_password', 'password']);
    $photoError = $errors->first('avatar');
    $inputCls = 'w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 font-medium bg-white transition';
    $labelCls = 'block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5';
@endphp

<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="mb-6">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100/70 text-emerald-800">
            <i data-lucide="user-round" class="w-3.5 h-3.5"></i> Akun Saya
        </span>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-1">Profil Saya</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Informasi akun Anda dan pengaturan keamanan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 split-scroll">
        {{-- ================= KIRI: Informasi akun ================= --}}
        <div class="lg:col-span-3 space-y-6 split-col">
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8">

                {{-- Header: foto + nama + tombol edit --}}
                <div class="flex items-center gap-4 pb-6 border-b border-slate-100">
                    <div class="relative shrink-0">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}" class="w-20 h-20 rounded-full object-cover shadow-md border-2 border-white ring-1 ring-slate-200">
                        @else
                            <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-emerald-500 to-teal-500 text-white font-black flex items-center justify-center text-2xl shadow-md">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif

                        {{-- Ubah foto (otomatis terkirim setelah memilih file) --}}
                        <form id="photo-form" action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label for="avatar-input" title="Ubah foto profil"
                                   class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center border-2 border-white hover:bg-emerald-600 transition cursor-pointer">
                                <i data-lucide="camera" class="w-4 h-4"></i>
                            </label>
                            <input id="avatar-input" name="avatar" type="file" accept="image/png,image/jpeg,image/webp" class="hidden"
                                   onchange="previewAvatar(this)">
                        </form>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="text-lg font-black text-slate-900 truncate">{{ $user->name }}</div>
                        <span class="inline-flex items-center gap-1 mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $user->isAdmin() ? 'bg-indigo-100 text-indigo-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}
                        </span>
                        <div class="flex items-center gap-3 mt-2 text-[11px]">
                            <label for="avatar-input" class="font-bold text-emerald-700 hover:underline cursor-pointer inline-flex items-center gap-1">
                                <i data-lucide="{{ $user->avatar ? 'camera' : 'image-plus' }}" class="w-3.5 h-3.5"></i>
                                {{ $user->avatar ? 'Ubah Foto' : 'Tambah Foto Profil' }}
                            </label>
                            @if($user->avatar)
                                <form action="{{ route('profile.photo.destroy') }}" method="POST" class="inline" onsubmit="return confirm('Hapus foto profil?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-bold text-rose-600 hover:underline cursor-pointer">Hapus Foto</button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <button type="button" id="edit-toggle"
                            class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-700 transition cursor-pointer shrink-0"
                            onclick="toggleEdit(true)">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit Profil
                    </button>
                </div>

                <p class="text-[11px] {{ $photoError ? 'text-rose-600 font-semibold' : 'text-slate-400' }} mt-3">{{ $photoError ?: 'Foto: JPG, PNG, atau WEBP. Posisi foto bisa diatur sebelum disimpan.' }}</p>

                {{-- Mode lihat --}}
                <div id="view-mode" class="{{ $editOpen ? 'hidden' : '' }}">
                    <dl class="mt-6 space-y-4 text-sm">
                        <div class="flex items-start gap-3">
                            <i data-lucide="mail" class="w-4 h-4 text-slate-400 mt-0.5"></i>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Email</dt>
                                <dd class="font-semibold text-slate-800 break-all">{{ $user->email }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="phone" class="w-4 h-4 text-slate-400 mt-0.5"></i>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nomor Telepon</dt>
                                <dd class="font-semibold text-slate-800">{{ $user->phone ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="w-4 h-4 text-slate-400 mt-0.5"></i>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Lokasi</dt>
                                <dd class="font-semibold text-slate-800">{{ $user->lokasi ? $user->lokasi->kecamatan . ', ' . $user->lokasi->kota : '-' }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="home" class="w-4 h-4 text-slate-400 mt-0.5"></i>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap</dt>
                                <dd class="font-semibold text-slate-800">{{ $user->alamat_lengkap ?: '-' }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i data-lucide="calendar" class="w-4 h-4 text-slate-400 mt-0.5"></i>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Bergabung Sejak</dt>
                                <dd class="font-semibold text-slate-800">{{ $user->created_at?->translatedFormat('d F Y') }}</dd>
                            </div>
                        </div>
                    </dl>

                    <button type="button" class="sm:hidden mt-6 w-full inline-flex justify-center items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-700 transition cursor-pointer"
                            onclick="toggleEdit(true)">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit Profil
                    </button>
                </div>

                {{-- Mode edit --}}
                <form id="edit-mode" action="{{ route('profile.update') }}" method="POST" class="mt-6 space-y-4 {{ $editOpen ? '' : 'hidden' }}">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="{{ $labelCls }}">Nama Lengkap</label>
                        <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="{{ $inputCls }}">
                    </div>
                    <div>
                        <label for="email" class="{{ $labelCls }}">Email</label>
                        <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="{{ $inputCls }}">
                    </div>
                    <div>
                        <label for="phone" class="{{ $labelCls }}">Nomor Telepon</label>
                        <input id="phone" name="phone" type="tel" required value="{{ old('phone', $user->phone) }}" class="{{ $inputCls }}">
                    </div>
                    <div>
                        <label for="lokasi_id" class="{{ $labelCls }}">Lokasi</label>
                        <select id="lokasi_id" name="lokasi_id" {{ $user->isAdmin() ? '' : 'required' }} class="{{ $inputCls }}">
                            <option value="">-- Pilih lokasi --</option>
                            @foreach($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}" {{ (string) old('lokasi_id', $user->lokasi_id) === (string) $lokasi->id ? 'selected' : '' }}>
                                    {{ $lokasi->kecamatan }}, {{ $lokasi->kota }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="alamat_lengkap" class="{{ $labelCls }}">Alamat Lengkap</label>
                        <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3" class="{{ $inputCls }}">{{ old('alamat_lengkap', $user->alamat_lengkap) }}</textarea>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <button type="submit" class="flex-1 inline-flex justify-center items-center gap-2 py-3 px-4 rounded-2xl text-xs font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 transition cursor-pointer">
                            <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
                        </button>
                        <button type="button" onclick="toggleEdit(false)" class="py-3 px-5 rounded-2xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            @if($stats)
                <div class="grid grid-cols-3 gap-3">
                    <div class="p-4 bg-white rounded-2xl border border-slate-200 text-center shadow-xs">
                        <div class="text-xl font-black text-slate-900">{{ $stats['barang'] }}</div>
                        <div class="text-[11px] font-semibold text-slate-400 mt-0.5">Barang Disewakan</div>
                    </div>
                    <div class="p-4 bg-white rounded-2xl border border-slate-200 text-center shadow-xs">
                        <div class="text-xl font-black text-slate-900">{{ $stats['sewa'] }}</div>
                        <div class="text-[11px] font-semibold text-slate-400 mt-0.5">Transaksi Menyewa</div>
                    </div>
                    <div class="p-4 bg-white rounded-2xl border border-slate-200 text-center shadow-xs">
                        <div class="text-xl font-black text-slate-900">{{ $stats['disewa'] }}</div>
                        <div class="text-[11px] font-semibold text-slate-400 mt-0.5">Barang Anda Disewa</div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ================= KANAN: Keamanan akun ================= --}}
        <div class="lg:col-span-2 split-col">
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-2 mb-1">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                    <h2 class="text-sm font-black text-slate-900">Keamanan Akun</h2>
                </div>
                <p class="text-xs text-slate-500 mb-5">Jaga akun Anda tetap aman dengan password yang kuat dan diganti secara berkala.</p>

                <button type="button" onclick="openPasswordModal()"
                        class="w-full flex items-center justify-between gap-3 p-4 rounded-2xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/50 transition cursor-pointer text-left group">
                    <span class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-emerald-100 flex items-center justify-center transition">
                            <i data-lucide="lock-keyhole" class="w-4 h-4 text-slate-600 group-hover:text-emerald-700"></i>
                        </span>
                        <span>
                            <span class="block text-xs font-extrabold text-slate-900">Ubah Password</span>
                            <span class="block text-[11px] text-slate-500">Ganti password akun Anda</span>
                        </span>
                    </span>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ================= POP UP: Ubah Password ================= --}}
<div id="passwordModal" role="dialog" aria-modal="true" aria-labelledby="passwordModalTitle"
     style="position:fixed;inset:0;z-index:70;background:rgba(15,23,42,.55);display:none;align-items:center;justify-content:center;padding:1rem;"
     onclick="if (event.target === this) closePasswordModal()">
    <div class="bg-white rounded-3xl shadow-2xl w-full border border-slate-200" style="max-width:26rem;max-height:92vh;overflow-y:auto;">
        <div class="flex items-start justify-between gap-3 p-6 pb-2">
            <div>
                <div class="flex items-center gap-2">
                    <i data-lucide="lock-keyhole" class="w-4 h-4 text-emerald-600"></i>
                    <h2 id="passwordModalTitle" class="text-sm font-black text-slate-900">Ubah Password</h2>
                </div>
                <p class="text-xs text-slate-500 mt-1">Masukkan password saat ini, lalu password baru Anda.</p>
            </div>
            <button type="button" onclick="closePasswordModal()" aria-label="Tutup"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('profile.password') }}" method="POST" class="p-6 pt-4 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="{{ $labelCls }}">Password Saat Ini</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="{{ $inputCls }}">
                @error('current_password')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="{{ $labelCls }}">Password Baru</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter, huruf dan angka" class="{{ $inputCls }}">
                @error('password')<p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="{{ $labelCls }}">Ulangi Password Baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="{{ $inputCls }}">
            </div>

            <div class="flex items-center gap-2 pt-1">
                <button type="submit" class="flex-1 flex justify-center items-center gap-2 py-3 px-4 rounded-2xl text-xs font-extrabold text-white bg-slate-900 hover:bg-slate-700 transition cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Password Baru</span>
                </button>
                <button type="button" onclick="closePasswordModal()" class="py-3 px-5 rounded-2xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ================= POP UP: Atur foto profil ================= --}}
<div id="photoModal" role="dialog" aria-modal="true" aria-labelledby="photoModalTitle"
     style="position:fixed;inset:0;z-index:70;background:rgba(15,23,42,.55);display:none;align-items:center;justify-content:center;padding:1rem;"
     onclick="if (event.target === this) cancelAvatar()">
    <div class="bg-white rounded-3xl shadow-2xl w-full border border-slate-200 p-6 text-center" style="max-width:22rem;max-height:94vh;overflow-y:auto;">
        <h2 id="photoModalTitle" class="text-sm font-black text-slate-900">Atur foto profil</h2>
        <p class="text-xs text-slate-500 mt-1">Seret foto untuk mengatur posisi, geser slider untuk memperbesar.</p>

        {{-- Bingkai lingkaran: foto digeser di dalamnya --}}
        <div id="cropBox"
             style="position:relative;width:240px;height:240px;margin:1.25rem auto;border-radius:9999px;overflow:hidden;cursor:grab;touch-action:none;background:#e2e8f0;user-select:none;-webkit-user-select:none;"
             class="shadow-md ring-2 ring-emerald-400/70">
            <img id="cropImg" src="" alt="Pratinjau foto profil" draggable="false"
                 style="position:absolute;max-width:none;pointer-events:none;user-select:none;">
        </div>

        <div class="flex items-center gap-2.5 px-2">
            <i data-lucide="image-minus" class="w-4 h-4 text-slate-400 shrink-0"></i>
            <input id="cropZoom" type="range" min="1" max="3" step="0.01" value="1" aria-label="Perbesar foto"
                   style="flex:1;accent-color:#059669;cursor:pointer;">
            <i data-lucide="image-plus" class="w-4 h-4 text-slate-400 shrink-0"></i>
        </div>
        <button type="button" onclick="resetCrop()" class="mt-2 text-[11px] font-bold text-slate-500 hover:text-emerald-700 hover:underline cursor-pointer">Atur ulang posisi</button>

        <p id="photoError" class="hidden text-xs text-rose-600 font-semibold mt-3"></p>

        <div class="flex items-center gap-2 mt-4">
            <button type="button" id="photoSaveBtn" onclick="saveAvatar()"
                    class="flex-1 flex justify-center items-center gap-2 py-3 px-4 rounded-2xl text-xs font-extrabold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 transition cursor-pointer">
                <i data-lucide="check" class="w-4 h-4"></i> Simpan Foto
            </button>
            <button type="button" onclick="cancelAvatar()" class="py-3 px-5 rounded-2xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
    function toggleEdit(open) {
        document.getElementById('view-mode').classList.toggle('hidden', open);
        document.getElementById('edit-mode').classList.toggle('hidden', !open);
        var btn = document.getElementById('edit-toggle');
        if (btn) {
            btn.classList.toggle('hidden', open);
            btn.classList.toggle('sm:inline-flex', !open);
        }
        if (open) document.getElementById('name').focus();
    }
    @if($editOpen)
        document.addEventListener('DOMContentLoaded', function () { toggleEdit(true); });
    @endif

    // ---------- Pop up Ubah Password ----------
    function openPasswordModal() {
        const m = document.getElementById('passwordModal');
        m.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        setTimeout(() => document.getElementById('current_password')?.focus(), 50);
        if (window.lucide) lucide.createIcons();
    }
    function closePasswordModal() {
        document.getElementById('passwordModal').style.display = 'none';
        document.body.style.overflow = '';
    }
    @if($pwOpen)
        document.addEventListener('DOMContentLoaded', openPasswordModal);
    @endif

    // ---------- Atur posisi & zoom foto profil (tanpa batas ukuran file) ----------
    const CROP_VIEW = 240;     // ukuran bingkai di layar (px)
    const CROP_OUT = 512;      // ukuran hasil foto (px), foto asli sebesar apa pun dikecilkan ke ini
    const crop = { nw: 0, nh: 0, zoom: 1, ox: 0, oy: 0, url: null };

    function cropScale() { return (CROP_VIEW / Math.min(crop.nw, crop.nh)) * crop.zoom; }

    function clampCrop() {
        const sc = cropScale();
        const maxX = Math.max(0, (crop.nw * sc - CROP_VIEW) / 2);
        const maxY = Math.max(0, (crop.nh * sc - CROP_VIEW) / 2);
        crop.ox = Math.min(maxX, Math.max(-maxX, crop.ox));
        crop.oy = Math.min(maxY, Math.max(-maxY, crop.oy));
    }

    function renderCrop() {
        clampCrop();
        const sc = cropScale();
        const img = document.getElementById('cropImg');
        img.style.width = (crop.nw * sc) + 'px';
        img.style.height = (crop.nh * sc) + 'px';
        img.style.left = (CROP_VIEW / 2 + crop.ox - crop.nw * sc / 2) + 'px';
        img.style.top = (CROP_VIEW / 2 + crop.oy - crop.nh * sc / 2) + 'px';
    }

    function resetCrop() {
        crop.zoom = 1; crop.ox = 0; crop.oy = 0;
        document.getElementById('cropZoom').value = 1;
        renderCrop();
    }

    function previewAvatar(input) {
        const file = input.files && input.files[0];
        if (!file) return;

        const err = document.getElementById('photoError');
        const save = document.getElementById('photoSaveBtn');
        err.classList.add('hidden');
        save.disabled = false;
        save.style.opacity = '';

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            input.value = '';
            alert('Format foto harus JPG, PNG, atau WEBP.');
            return;
        }

        if (crop.url) URL.revokeObjectURL(crop.url);
        crop.url = URL.createObjectURL(file);

        const img = document.getElementById('cropImg');
        img.onload = function () {
            crop.nw = img.naturalWidth; crop.nh = img.naturalHeight;
            resetCrop();
        };
        img.onerror = function () {
            err.textContent = 'Foto tidak dapat dibaca. Coba pilih foto lain.';
            err.classList.remove('hidden');
            save.disabled = true; save.style.opacity = '.5';
        };
        img.src = crop.url;

        document.getElementById('photoModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
        if (window.lucide) lucide.createIcons();
    }

    function cancelAvatar() {
        document.getElementById('avatar-input').value = '';
        document.getElementById('photoModal').style.display = 'none';
        document.body.style.overflow = '';
        if (crop.url) { URL.revokeObjectURL(crop.url); crop.url = null; }
    }

    // Potong sesuai posisi yang diatur, lalu kirim sebagai foto persegi 512x512
    function saveAvatar() {
        const img = document.getElementById('cropImg');
        const sc = cropScale();
        const r = CROP_OUT / CROP_VIEW;

        const canvas = document.createElement('canvas');
        canvas.width = canvas.height = CROP_OUT;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, CROP_OUT, CROP_OUT);
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(
            img,
            (CROP_VIEW / 2 + crop.ox - crop.nw * sc / 2) * r,
            (CROP_VIEW / 2 + crop.oy - crop.nh * sc / 2) * r,
            crop.nw * sc * r,
            crop.nh * sc * r
        );

        canvas.toBlob(function (blob) {
            if (!blob) { alert('Gagal memproses foto. Coba lagi.'); return; }
            const input = document.getElementById('avatar-input');
            const dt = new DataTransfer();
            dt.items.add(new File([blob], 'avatar.jpg', { type: 'image/jpeg' }));
            input.files = dt.files;
            document.getElementById('photo-form').submit();
        }, 'image/jpeg', 0.9);
    }

    (function initCropInteraction() {
        const box = document.getElementById('cropBox');
        const zoom = document.getElementById('cropZoom');
        let drag = null;

        box.addEventListener('pointerdown', function (e) {
            drag = { x: e.clientX, y: e.clientY };
            box.setPointerCapture(e.pointerId);
            box.style.cursor = 'grabbing';
        });
        box.addEventListener('pointermove', function (e) {
            if (!drag) return;
            crop.ox += e.clientX - drag.x;
            crop.oy += e.clientY - drag.y;
            drag = { x: e.clientX, y: e.clientY };
            renderCrop();
        });
        ['pointerup', 'pointercancel'].forEach(ev => box.addEventListener(ev, function () {
            drag = null; box.style.cursor = 'grab';
        }));
        box.addEventListener('wheel', function (e) {
            e.preventDefault();
            zoom.value = Math.min(3, Math.max(1, parseFloat(zoom.value) - e.deltaY * 0.002));
            zoom.dispatchEvent(new Event('input'));
        }, { passive: false });
        zoom.addEventListener('input', function () {
            crop.zoom = parseFloat(zoom.value);
            renderCrop();
        });
    })();

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (document.getElementById('passwordModal').style.display === 'flex') closePasswordModal();
        if (document.getElementById('photoModal').style.display === 'flex') cancelAvatar();
    });
</script>
@endsection
