@extends('layouts.app')

@section('title', 'Chat Transaksi ' . $booking->booking_code . ' - Browly')

@section('content')
<div class="w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xl shadow-slate-200/60 overflow-hidden flex flex-col h-[78vh] chat-room-box">
        <!-- Chat Header -->
        <div class="p-4 sm:p-5 bg-gradient-to-r from-slate-950 via-slate-900 to-slate-950 text-white flex items-center justify-between border-b border-slate-800">
            <div class="flex items-center gap-3">
                <a href="{{ route('booking.show', $booking->booking_code) }}"
                   class="p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 transition duration-150">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('pengguna.show', $otherUser->id) }}" title="Lihat profil {{ $otherUser->name }}" class="shrink-0">
                    <x-avatar :user="$otherUser" :size="44" radius="1rem" />
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-black text-white">
                            <a href="{{ route('pengguna.show', $otherUser->id) }}" class="hover:underline">{{ $otherUser->name }}</a>
                        </h2>
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $otherUser->id === $booking->pemilik_id ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' }}">
                            {{ $otherUser->id === $booking->pemilik_id ? 'Pemilik Barang' : 'Penyewa' }}
                        </span>
                    </div>
                    <span class="text-xs text-slate-400 block font-normal mt-0.5 truncate max-w-xs sm:max-w-md">
                        Transaksi: <span class="font-mono text-slate-300">{{ $booking->booking_code }}</span> • {{ $booking->barang->nama_barang }}
                    </span>
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-1.5 text-xs text-emerald-400 bg-emerald-500/10 px-3.5 py-1.5 rounded-xl border border-emerald-500/20 font-bold">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Chat Aktif & Resmi</span>
            </div>
        </div>

        <!-- Chat Subheader Notice -->
        <div class="bg-emerald-50/80 px-4 sm:px-6 py-2.5 border-b border-emerald-100 flex items-center justify-between text-xs text-emerald-900">
            <div class="flex items-center gap-2 font-medium">
                <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span class="text-[11px] sm:text-xs">Gunakan ruang obrolan ini untuk menyepakati lokasi & waktu serah terima barang sewaan.</span>
            </div>
            <a href="{{ route('booking.show', $booking->booking_code) }}" class="font-extrabold text-emerald-700 hover:underline text-xs whitespace-nowrap ml-2">
                Rincian Sewa &rarr;
            </a>
        </div>

        <!-- Messages Stream -->
        <div id="messageStream" class="flex-grow min-h-0 p-4 sm:p-6 overflow-y-auto space-y-4 bg-slate-50/60" style="overscroll-behavior:contain;">
            @forelse($messages as $msg)
                @php
                    $isMe = $msg->sender_id === auth()->id();
                @endphp
                <div class="flex items-end gap-2 {{ $isMe ? 'justify-end' : 'justify-start' }}" data-msg-id="{{ $msg->id }}">
                  @unless($isMe)
                    <a href="{{ route('pengguna.show', $otherUser->id) }}" class="shrink-0 mb-5"><x-avatar :user="$otherUser" :size="30" /></a>
                  @endunless
                  <div class="flex flex-col min-w-0 {{ $isMe ? 'items-end' : 'items-start' }}">
                    <div class="max-w-xs sm:max-w-md px-4 py-3 rounded-2xl shadow-xs text-xs sm:text-sm {{ $isMe ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-br-2xs' : 'bg-white text-slate-800 border border-slate-200/90 rounded-bl-2xs' }}">
                        <p class="leading-relaxed whitespace-pre-wrap font-normal">{{ $msg->pesan }}</p>
                    </div>
                    <div class="text-[10px] text-slate-400 mt-1 flex items-center gap-1 font-medium px-1">
                        <span>{{ $msg->created_at->copy()->timezone(config('browly.zona_waktu', 'Asia/Makassar'))->format('H:i') }}</span>
                        @if($isMe)
                            <i data-lucide="check-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                        @endif
                    </div>
                  </div>
                </div>
            @empty
                <div class="text-center py-16 text-slate-400">
                    <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 text-slate-300 flex items-center justify-center mx-auto mb-3 shadow-xs">
                        <i data-lucide="message-square" class="w-7 h-7"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-600">Belum ada percakapan</p>
                    <p class="text-xs text-slate-400 mt-0.5">Kirim pesan pertama untuk memulai koordinasi serah terima barang.</p>
                </div>
            @endforelse
        </div>

        <div style="position:relative;height:0;">
            <button type="button" id="newMsgPill" class="hidden"
                    style="position:absolute;right:1rem;bottom:.75rem;z-index:5;padding:.4rem .8rem;border-radius:9999px;background:#059669;color:#fff;font-size:11px;font-weight:800;box-shadow:0 4px 12px rgba(5,150,105,.35);cursor:pointer;">
                Pesan baru ↓
            </button>
        </div>

        <!-- Chat Input Bar -->
        <div class="p-3 sm:p-4 bg-white border-t border-slate-200/80">
            <form id="chatForm" action="{{ route('chat.send', $booking->booking_code) }}" method="POST" class="flex items-center gap-2">
                @csrf
                <input type="text" id="chatInput" name="pesan" required autocomplete="off" maxlength="1000"
                       placeholder="Ketik pesan untuk koordinasi serah terima..."
                       class="flex-grow text-xs sm:text-sm px-4 py-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-slate-50 focus:bg-white font-medium transition duration-150">
                <button type="submit" id="chatSendBtn"
                        class="px-5 sm:px-6 py-3 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs sm:text-sm font-extrabold shadow-md shadow-emerald-600/25 transition-all duration-200 flex items-center gap-1.5 shrink-0 hover:-translate-y-0.5">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Kirim</span>
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
@php
    $otherPayload = [
        'profil' => route('pengguna.show', $otherUser->id),
        'avatar' => $otherUser->avatar_url,
        'ini' => mb_strtoupper(mb_substr($otherUser->name, 0, 2)),
        'nama' => $otherUser->name,
    ];
@endphp
<script>
(function () {
    const stream = document.getElementById('messageStream');
    const form = document.getElementById('chatForm');
    const input = document.getElementById('chatInput');
    const sendBtn = document.getElementById('chatSendBtn');
    const pill = document.getElementById('newMsgPill');
    const MESSAGES_URL = @json(route('chat.messages', $booking->booking_code));
    const OTHER = @json($otherPayload);
    const csrf = form.querySelector('input[name="_token"]').value;

    const seen = new Set();
    let lastId = 0;
    stream.querySelectorAll('[data-msg-id]').forEach(el => {
        const id = parseInt(el.dataset.msgId, 10);
        seen.add(id);
        if (id > lastId) lastId = id;
    });

    // ---------- scroll ----------
    const nearBottom = () => stream.scrollHeight - stream.scrollTop - stream.clientHeight < 140;
    function scrollToBottom(smooth) {
        stream.scrollTo({ top: stream.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
        pill.classList.add('hidden');
    }
    scrollToBottom(false);
    stream.addEventListener('scroll', () => { if (nearBottom()) pill.classList.add('hidden'); });
    pill.addEventListener('click', () => { scrollToBottom(true); input.focus(); });

    // ---------- bangun gelembung pesan ----------
    function removeEmptyState() {
        stream.querySelectorAll('.chat-empty').forEach(el => el.remove());
    }
    const emptyEl = stream.querySelector('.text-center.py-16');
    if (emptyEl) emptyEl.classList.add('chat-empty');

    function avatarEl() {
        const a = document.createElement('a');
        a.href = OTHER.profil; a.className = 'shrink-0'; a.style.marginBottom = '1.25rem'; a.title = 'Lihat profil ' + OTHER.nama;
        const css = 'width:30px;height:30px;min-width:30px;border-radius:9999px;flex-shrink:0;box-shadow:0 0 0 2px rgba(255,255,255,.85),0 1px 3px rgba(15,23,42,.2);';
        if (OTHER.avatar) {
            const img = document.createElement('img');
            img.src = OTHER.avatar; img.alt = 'Foto profil ' + OTHER.nama; img.style.cssText = css + 'object-fit:cover;';
            a.appendChild(img);
        } else {
            const sp = document.createElement('span');
            sp.textContent = OTHER.ini;
            sp.style.cssText = css + 'display:inline-flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:11px;background:linear-gradient(135deg,#10b981,#0d9488);';
            a.appendChild(sp);
        }
        return a;
    }

    function bubble(m, pending) {
        const row = document.createElement('div');
        row.className = 'flex items-end gap-2 ' + (m.mine ? 'justify-end' : 'justify-start');
        if (m.id) row.dataset.msgId = m.id;
        if (!m.mine) row.appendChild(avatarEl());

        const wrap = document.createElement('div');
        wrap.className = 'flex flex-col min-w-0 ' + (m.mine ? 'items-end' : 'items-start');

        const box = document.createElement('div');
        box.className = 'chat-bubble max-w-xs sm:max-w-md px-4 py-3 rounded-2xl shadow-xs text-xs sm:text-sm ' + (m.mine
            ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-br-2xs'
            : 'bg-white text-slate-800 border border-slate-200/90 rounded-bl-2xs');
        if (pending) box.style.opacity = '.7';
        const p = document.createElement('p');
        p.className = 'leading-relaxed whitespace-pre-wrap font-normal';
        p.textContent = m.pesan;               // textContent: aman dari XSS
        box.appendChild(p);

        const meta = document.createElement('div');
        meta.className = 'text-[10px] text-slate-400 mt-1 flex items-center gap-1 font-medium px-1';
        const t = document.createElement('span');
        t.className = 'chat-time';
        t.textContent = pending ? 'Mengirim...' : m.time;
        meta.appendChild(t);
        if (m.mine && !pending) {
            const i = document.createElement('i');
            i.setAttribute('data-lucide', 'check-check');
            i.className = 'w-3.5 h-3.5 text-emerald-500';
            meta.appendChild(i);
        }

        wrap.appendChild(box);
        wrap.appendChild(meta);
        row.appendChild(wrap);
        return row;
    }

    function addMessages(list) {
        const stick = nearBottom();
        let added = 0, fromOther = 0;
        list.forEach(m => {
            if (seen.has(m.id)) return;
            seen.add(m.id);
            if (m.id > lastId) lastId = m.id;
            removeEmptyState();
            stream.appendChild(bubble(m, false));
            added++;
            if (!m.mine) fromOther++;
        });
        if (!added) return;
        if (window.lucide) lucide.createIcons();
        if (stick || fromOther === 0) scrollToBottom(true); else pill.classList.remove('hidden');
    }

    // ---------- kirim pesan tanpa reload, kursor tetap di kolom ketik ----------
    // Klik tombol Kirim tidak boleh mencuri fokus dari kolom ketik (penting juga di HP agar keyboard tetap terbuka)
    sendBtn.addEventListener('mousedown', e => e.preventDefault());
    sendBtn.addEventListener('touchstart', e => e.preventDefault(), { passive: false });
    sendBtn.addEventListener('touchend', e => { e.preventDefault(); form.requestSubmit(); });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) { input.value = ''; input.focus(); return; }

        input.value = '';
        input.focus();

        removeEmptyState();
        const temp = bubble({ mine: true, pesan: text }, true);
        stream.appendChild(temp);
        scrollToBottom(true);

        try {
            const fd = new FormData();
            fd.append('_token', csrf);
            fd.append('pesan', text);
            const res = await fetch(form.action, {
                method: 'POST',
                body: fd,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            const data = await res.json();
            const m = data.message;

            if (seen.has(m.id)) {
                temp.remove();                   // sudah masuk lewat polling
            } else {
                seen.add(m.id);
                if (m.id > lastId) lastId = m.id;
                const real = bubble(m, false);
                temp.replaceWith(real);
                if (window.lucide) lucide.createIcons();
            }
        } catch (err) {
            const box = temp.querySelector('.chat-bubble');
            box.style.opacity = '1';
            box.style.background = '#e11d48';
            temp.querySelector('.chat-time').textContent = 'Gagal terkirim, ketuk untuk kirim ulang';
            temp.querySelector('.chat-time').style.color = '#e11d48';
            temp.style.cursor = 'pointer';
            temp.addEventListener('click', function retry() {
                temp.removeEventListener('click', retry);
                temp.remove();
                input.value = text;
                form.requestSubmit();
            });
        }
        input.focus();
    });

    // Enter mengirim (sudah bawaan form), fokus awal di kolom ketik pada layar lebar
    if (window.innerWidth >= 768) input.focus();

    // ---------- pesan masuk langsung (polling ringan) ----------
    let polling = false;
    async function poll() {
        if (polling || document.hidden) return;
        polling = true;
        try {
            const res = await fetch(MESSAGES_URL + '?after=' + lastId, { headers: { 'Accept': 'application/json' } });
            if (res.ok) addMessages((await res.json()).messages || []);
        } catch (e) { /* coba lagi pada putaran berikutnya */ }
        polling = false;
    }
    setInterval(poll, 3000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });

    if (window.lucide) lucide.createIcons();
})();
</script>
@endpush
@endsection
