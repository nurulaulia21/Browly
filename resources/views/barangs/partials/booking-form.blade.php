<form action="{{ route('booking.store', $barang->id) }}" method="POST" id="bookingForm" class="space-y-4">
    @csrf

    <!-- Date Inputs -->
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                Tanggal Mulai
            </label>
            <input type="date" name="tanggal_mulai" id="tanggal_mulai" required
                   min="{{ date('Y-m-d') }}"
                   value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                   class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white font-semibold">
        </div>
        <div>
            <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                Tanggal Selesai
            </label>
            <input type="date" name="tanggal_selesai" id="tanggal_selesai" required
                   min="{{ date('Y-m-d') }}"
                   value="{{ old('tanggal_selesai', date('Y-m-d', strtotime('+1 day'))) }}"
                   class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white font-semibold">
        </div>
    </div>

    <p class="text-[10px] text-slate-400 -mt-2">Durasi sewa maksimal {{ \App\Services\BookingService::MAX_DURASI_HARI }} hari per booking.</p>

    <!-- Live Availability Notice -->
    <div id="availabilityNotice" class="hidden p-3.5 rounded-2xl text-xs flex items-center gap-2 font-medium"></div>

    <!-- Delivery Method -->
    <div>
        <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
            Metode Pengambilan
        </label>
        <div class="grid grid-cols-2 gap-2">
            @if(in_array($barang->metode_pengambilan, ['ambil_sendiri', 'both']))
                <label class="flex items-center p-3 border rounded-2xl cursor-pointer hover:border-emerald-500 text-xs has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 transition">
                    <input type="radio" name="metode_pengambilan" value="ambil_sendiri" class="sr-only" checked onchange="calculateCost()">
                    <div class="flex items-center gap-2">
                        <i data-lucide="store" class="w-4 h-4 text-emerald-600"></i>
                        <span class="font-bold text-slate-800">Ambil Sendiri (Rp0)</span>
                    </div>
                </label>
            @endif

            @if(in_array($barang->metode_pengambilan, ['diantar', 'both']))
                <label class="flex items-center p-3 border rounded-2xl cursor-pointer hover:border-emerald-500 text-xs has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 transition">
                    <input type="radio" name="metode_pengambilan" value="diantar" class="sr-only" {{ $barang->metode_pengambilan === 'diantar' ? 'checked' : '' }} onchange="calculateCost()">
                    <div class="flex items-center gap-2">
                        <i data-lucide="truck" class="w-4 h-4 text-emerald-600"></i>
                        <span class="font-bold text-slate-800">Diantar Pemilik</span>
                    </div>
                </label>
            @endif
        </div>
    </div>

    <!-- Delivery Fields Container -->
    <div id="deliveryFields" class="hidden space-y-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider">
                    Lokasi Tujuan Pengantaran
                </label>
                <button type="button" onclick="openBookingDeliveryMap()" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2 py-0.5 rounded-lg transition cursor-pointer">
                    <i data-lucide="map-pin" class="w-3 h-3 text-emerald-600"></i>
                    <span>Pilih via Maps</span>
                </button>
            </div>

            <div id="bookingMapSelectedBadge" class="hidden mb-2 p-2.5 rounded-xl bg-emerald-50/80 border border-emerald-200 text-xs">
                <div class="font-bold text-slate-900" id="bookingMapKecamatanKota">-</div>
                <div class="text-[11px] text-slate-500 line-clamp-2 mt-0.5" id="bookingMapFullAddress">-</div>
            </div>

            <input type="text" name="alamat_pengantaran" id="alamatPengantaranInput" placeholder="Pilih via Maps atau ketik Jalan, No. Rumah, Patokan lokasi..."
                   class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white font-medium">
        </div>
        <div>
            <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                Jarak Pengantaran (Otomatis)
            </label>
            <!-- Nilai dikirim ke server lewat input tersembunyi; diisi otomatis dari lokasi barang ke lokasi tujuan -->
            <input type="hidden" name="jarak_km" id="jarak_km" value="">
            <div id="jarakCard" class="rounded-xl border border-dashed border-slate-300 bg-white px-3.5 py-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 min-w-0">
                        <i data-lucide="route" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                        <span id="jarakValue" class="text-sm font-extrabold text-slate-800">Belum dihitung</span>
                    </div>
                    <button type="button" id="jarakRetry" class="hidden text-[11px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2 py-0.5 rounded-lg transition cursor-pointer">
                        Hitung ulang
                    </button>
                </div>
                <p id="jarakInfo" class="text-[11px] mt-1.5 font-medium text-slate-500">Pilih lokasi tujuan lewat Maps, jarak dan ongkir dihitung otomatis dari lokasi barang.</p>
            </div>
            <span class="text-[10px] text-slate-400 mt-1 block">Tarif: Rp{{ number_format($barang->tarif_pengantaran_per_km, 0, ',', '.') }}/km</span>
        </div>
    </div>

    <!-- Payment Options -->
    <div>
        <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
            Pilihan Metode Pembayaran
        </label>
        <div class="grid grid-cols-2 gap-2">
            @if(in_array($barang->metode_pembayaran, ['qris', 'both']))
                <label class="flex items-center p-3 border rounded-2xl cursor-pointer hover:border-emerald-500 text-xs has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 transition">
                    <input type="radio" name="metode_pembayaran" value="qris" class="sr-only" checked>
                    <div class="flex items-center gap-2">
                        <i data-lucide="qr-code" class="w-4 h-4 text-emerald-600"></i>
                        <span class="font-bold text-slate-800">Simulasi QRIS</span>
                    </div>
                </label>
            @endif

            @if(in_array($barang->metode_pembayaran, ['cash', 'both']))
                <label class="flex items-center p-3 border rounded-2xl cursor-pointer hover:border-emerald-500 text-xs has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 transition">
                    <input type="radio" name="metode_pembayaran" value="cash" class="sr-only" {{ $barang->metode_pembayaran === 'cash' ? 'checked' : '' }}>
                    <div class="flex items-center gap-2">
                        <i data-lucide="banknote" class="w-4 h-4 text-emerald-600"></i>
                        <span class="font-bold text-slate-800">Tunai (Cash / COD)</span>
                    </div>
                </label>
            @endif
        </div>
    </div>

    <!-- Notes -->
    <div>
        <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1">
            Catatan / Kebutuhan Tambahan
        </label>
        <textarea name="catatan_penyewa" rows="2" placeholder="Misal: untuk acara akhir pekan, mohon disiapkan tas cadangan"
                  class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 font-medium"></textarea>
    </div>

    <!-- Real-time Cost Calculation Card -->
    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
        <div class="flex justify-between text-slate-600 font-medium">
            <span>Biaya Sewa (<span id="calcDays" class="font-bold text-slate-800">1</span> hari)</span>
            <span class="font-bold text-slate-800" id="calcRental">Rp0</span>
        </div>
        <div class="flex justify-between text-slate-600 font-medium">
            <span>Ongkos Kirim</span>
            <span class="font-bold text-slate-800" id="calcOngkir">Rp0</span>
        </div>
        <div class="pt-2 border-t border-slate-200 flex justify-between text-sm font-extrabold text-slate-900">
            <span>Total Biaya</span>
            <span class="text-emerald-600 font-black text-base" id="calcTotal">Rp0</span>
        </div>
    </div>

    <!-- Rules Micro-Notice -->
    <div class="p-3.5 rounded-2xl bg-blue-50/80 border border-blue-100 text-[11px] text-blue-900 space-y-1">
        <div class="font-bold flex items-center gap-1.5 text-blue-800">
            <i data-lucide="info" class="w-3.5 h-3.5 text-blue-600 shrink-0"></i>
            <span>Ketentuan Transaksi:</span>
        </div>
        <p>• Pemilik memiliki waktu <strong>24 jam</strong> untuk menyetujui booking Anda.</p>
        <p>• Ruang chat resmi aktif setelah pembayaran berhasil diselesaikan.</p>
    </div>

    <!-- Submit Button -->
    @if(!empty($isOwnerPreview))
        <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs text-center font-bold">
            <i data-lucide="eye" class="w-4 h-4 inline-block mr-1"></i> Mode Pratinjau: Tombol ajukan sewa dinonaktifkan untuk pemilik
        </div>
    @else
        <button type="submit" id="btnSubmitBooking"
                class="w-full py-4 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-sm transition-all duration-200 shadow-md shadow-emerald-600/30 flex items-center justify-center gap-2 hover:-translate-y-0.5 cursor-pointer">
            <i data-lucide="send" class="w-4 h-4"></i>
            <span>Ajukan Booking Sekarang</span>
        </button>
    @endif
</form>

@include('components.location-picker-modal')

<script>
// Titik asal pengantaran = lokasi barang yang ditetapkan pemilik
const BOOKING_ORIGIN = {
    lat: @json($barang->latitude),
    lng: @json($barang->longitude),
    label: @json($barang->lokasi ? $barang->lokasi->kecamatan . ', ' . $barang->lokasi->kota : null),
    query: @json($barang->lokasi ? $barang->lokasi->kecamatan . ', ' . $barang->lokasi->kota . ', Indonesia' : null),
};
let bookingDistanceToken = 0;

function setJarakInfo(text, tone) {
    const el = document.getElementById('jarakInfo');
    if (!el) return;
    el.textContent = text;
    el.className = 'text-[11px] mt-1.5 font-medium ' + ({
        ok: 'text-emerald-700', warn: 'text-amber-700', err: 'text-rose-600', load: 'text-slate-500'
    }[tone] || 'text-slate-500');
}

function setJarakValue(text, canRetry) {
    const v = document.getElementById('jarakValue');
    const r = document.getElementById('jarakRetry');
    if (v) v.textContent = text;
    if (r) r.classList.toggle('hidden', !canRetry);
}

function resetJarak() {
    const input = document.getElementById('jarak_km');
    if (input) input.value = '';
    if (typeof calculateCost === 'function') calculateCost();
}

function fetchWithTimeout(url, options, ms) {
    const ctrl = new AbortController();
    const timer = setTimeout(() => ctrl.abort(), ms || 8000);
    return fetch(url, Object.assign({}, options, { signal: ctrl.signal })).finally(() => clearTimeout(timer));
}

function haversineKm(lat1, lon1, lat2, lon2) {
    const rad = d => d * Math.PI / 180;
    const a = Math.sin(rad(lat2 - lat1) / 2) ** 2
        + Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lon2 - lon1) / 2) ** 2;
    return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

async function resolveBookingOrigin() {
    if (BOOKING_ORIGIN.lat !== null && BOOKING_ORIGIN.lng !== null) {
        return { lat: BOOKING_ORIGIN.lat, lng: BOOKING_ORIGIN.lng, approx: false };
    }
    if (BOOKING_ORIGIN.cached) return BOOKING_ORIGIN.cached;
    if (!BOOKING_ORIGIN.query) return null;
    // Barang lama belum punya titik presisi: pakai titik tengah kecamatan
    const res = await fetchWithTimeout('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(BOOKING_ORIGIN.query), {
        headers: { 'Accept-Language': 'id, en' }
    }, 8000);
    const data = await res.json();
    if (!data || !data.length) return null;
    BOOKING_ORIGIN.cached = { lat: parseFloat(data[0].lat), lng: parseFloat(data[0].lon), approx: true };
    return BOOKING_ORIGIN.cached;
}

let lastDestination = null;

async function hitungJarakDariMaps(loc) {
    const token = ++bookingDistanceToken;
    const input = document.getElementById('jarak_km');
    if (!input || loc.lat == null || loc.lng == null) return;
    lastDestination = loc;

    resetJarak();
    setJarakValue('Menghitung...', false);
    setJarakInfo('Menghitung jarak dari lokasi barang...', 'load');

    const fail = (msg) => {
        if (token !== bookingDistanceToken) return;
        resetJarak();
        setJarakValue('Gagal dihitung', true);
        setJarakInfo(msg, 'err');
    };

    try {
        const origin = await resolveBookingOrigin();
        if (token !== bookingDistanceToken) return;
        if (!origin) return fail('Lokasi barang tidak dapat dideteksi. Klik "Hitung ulang" atau coba beberapa saat lagi.');

        let km = null;
        let method = 'rute jalan';
        try {
            const url = `https://router.project-osrm.org/route/v1/driving/${origin.lng},${origin.lat};${loc.lng},${loc.lat}?overview=false`;
            const res = await fetchWithTimeout(url, {}, 8000);
            const data = await res.json();
            if (data && data.code === 'Ok' && data.routes && data.routes[0]) {
                km = data.routes[0].distance / 1000;
            }
        } catch (e) { /* fallback di bawah */ }

        if (km === null) {
            // Cadangan: jarak garis lurus dikali faktor jalan
            km = haversineKm(origin.lat, origin.lng, loc.lat, loc.lng) * 1.3;
            method = 'estimasi';
        }
        if (token !== bookingDistanceToken) return;

        const rounded = Math.max(0.5, Math.round(km * 2) / 2);
        if (rounded > 50) {
            resetJarak();
            setJarakValue(`±${km.toFixed(1)} km`, false);
            setJarakInfo('Jarak melebihi batas maksimal pengantaran 50 km. Silakan pilih lokasi tujuan yang lebih dekat atau pilih Ambil Sendiri.', 'err');
            return;
        }

        input.value = rounded;
        const ongkir = Math.round(rounded * {{ (int) $barang->tarif_pengantaran_per_km }});
        setJarakValue(`${rounded.toLocaleString('id-ID')} km`, false);
        let note = `Dihitung otomatis (${method}) dari ${BOOKING_ORIGIN.label || 'lokasi barang'} ke lokasi tujuan Anda. Ongkir ≈ Rp${ongkir.toLocaleString('id-ID')}.`;
        if (origin.approx) note += ' Titik barang dihitung dari pusat kecamatan.';
        setJarakInfo(note, 'ok');
        if (typeof calculateCost === 'function') calculateCost();
    } catch (e) {
        fail('Gagal menghitung jarak otomatis. Klik "Hitung ulang" untuk mencoba lagi.');
    }
}

document.getElementById('jarakRetry')?.addEventListener('click', function () {
    if (lastDestination) hitungJarakDariMaps(lastDestination);
});

// Booking "Diantar" wajib punya lokasi tujuan dari Maps agar jarak terhitung
document.getElementById('bookingForm')?.addEventListener('submit', function (e) {
    const method = document.querySelector('#bookingForm input[name="metode_pengambilan"]:checked');
    const jarak = document.getElementById('jarak_km');
    if (method && method.value === 'diantar' && (!jarak || !jarak.value)) {
        e.preventDefault();
        setJarakInfo('Pilih lokasi tujuan lewat tombol "Pilih via Maps" terlebih dahulu agar jarak dan ongkir terhitung.', 'err');
        document.getElementById('jarakCard')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

function openBookingDeliveryMap() {
    openSharedLocationMapModal({
        title: 'Pilih Titik Lokasi Tujuan Pengantaran',
        onApply: function(loc) {
            const kec = loc.kecamatan || 'Wilayah Peta';
            const kota = loc.kota || 'Makassar';
            const fullAddress = loc.fullAddress || `${kec}, ${kota}`;

            const alamatInput = document.getElementById('alamatPengantaranInput');
            if (alamatInput) {
                alamatInput.value = fullAddress;
            }

            const badge = document.getElementById('bookingMapSelectedBadge');
            const kecKotaEl = document.getElementById('bookingMapKecamatanKota');
            const fullAddrEl = document.getElementById('bookingMapFullAddress');

            if (badge && kecKotaEl && fullAddrEl) {
                kecKotaEl.textContent = `📍 ${kec}, ${kota} (dari Peta)`;
                fullAddrEl.textContent = fullAddress;
                badge.classList.remove('hidden');
            }

            hitungJarakDariMaps(loc);
        }
    });
}

// Batasi pilihan tanggal selesai: tidak sebelum tanggal mulai dan maksimal {{ \App\Services\BookingService::MAX_DURASI_HARI }} hari.
(function () {
    var mulai = document.getElementById('tanggal_mulai');
    var selesai = document.getElementById('tanggal_selesai');
    if (!mulai || !selesai) return;
    var MAKS = {{ \App\Services\BookingService::MAX_DURASI_HARI }};
    function fmt(d) { return d.toISOString().slice(0, 10); }
    function batasi() {
        if (!mulai.value) return;
        var awal = new Date(mulai.value + 'T00:00:00Z');
        var akhir = new Date(awal.getTime() + (MAKS - 1) * 86400000);
        selesai.min = mulai.value;
        selesai.max = fmt(akhir);
        if (selesai.value && selesai.value > selesai.max) {
            selesai.value = selesai.max;
            selesai.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }
    mulai.addEventListener('change', batasi);
    batasi();
})();
</script>
