@once
    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        .leaflet-popup-content-wrapper { border-radius: 1rem; font-family: inherit; }
        .leaflet-container { font-family: inherit; border-radius: 1rem; z-index: 10; }
    </style>
    @endpush

    <!-- Modal Peta Interaktif (OpenStreetMap & Leaflet) -->
    <div id="sharedLocationMapModal" class="hidden fixed inset-0 z-50 bg-black/70 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200 flex flex-col max-h-[92vh]">
            <!-- Header -->
            <div class="p-4 px-6 bg-slate-900 text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold" id="sharedMapModalTitle">Pilih Titik Lokasi</h4>
                        <p class="text-[11px] text-slate-400">Deteksi via GPS atau klik/geser pin di peta untuk memindahkan lokasi</p>
                    </div>
                </div>
                <button type="button" onclick="closeSharedLocationMapModal()" class="text-slate-400 hover:text-white p-1 rounded-lg transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Toolbar: Search address & GPS Detect -->
            <div class="p-3 px-6 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" id="sharedMapSearchAddress" placeholder="Cari nama jalan, tempat, atau area..."
                           class="w-full text-xs pl-8 pr-16 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white"
                           onkeydown="if(event.key==='Enter'){event.preventDefault();searchSharedAddressOnMap();}">
                    <button type="button" onclick="searchSharedAddressOnMap()" class="absolute right-1.5 top-1/2 -translate-y-1/2 px-2.5 py-1 text-[11px] font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg transition">
                        Cari
                    </button>
                </div>
                <button type="button" id="btnSharedGpsDetect" onclick="detectSharedCurrentLocation()"
                        class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition flex items-center justify-center gap-1.5 shrink-0">
                    <i data-lucide="crosshair" class="w-3.5 h-3.5"></i>
                    <span>Deteksi Lokasi Saya (GPS)</span>
                </button>
            </div>

            <!-- Map Container -->
            <div class="relative flex-1 min-h-[300px] sm:min-h-[360px] bg-slate-100">
                <div id="sharedLeafletMap" class="w-full h-full" style="min-height: 340px;"></div>
                <div id="sharedMapLoading" class="hidden absolute inset-0 bg-white/75 backdrop-blur-xs flex flex-col items-center justify-center gap-2" style="z-index: 1000;">
                    <i data-lucide="loader-2" class="w-7 h-7 text-emerald-600 animate-spin"></i>
                    <span class="text-xs font-semibold text-slate-700" id="sharedMapLoadingText">Memuat koordinat lokasi...</span>
                </div>
            </div>

            <!-- Footer Info & Apply Button -->
            <div class="p-4 px-6 bg-white border-t border-slate-200 shrink-0 space-y-3">
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                        <i data-lucide="navigation" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">Lokasi Dipilih</span>
                            <span class="text-[10px] text-slate-400" id="sharedMapCoordinatesLabel">-</span>
                        </div>
                        <div class="text-xs font-bold text-slate-800 mt-1" id="sharedMapDetectedKecamatanKota">Belum ada lokasi dipilih</div>
                        <div class="text-[11px] text-slate-500 truncate" id="sharedMapDetectedAddress">Klik di peta atau klik 'Deteksi Lokasi Saya'</div>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 pt-1">
                    <p class="text-[11px] text-slate-400 hidden sm:block">
                        💡 Tip: Anda bisa menggeser (drag) pin di peta untuk memindahkan titik lokasi secara akurat.
                    </p>
                    <div class="flex items-center gap-2 ml-auto">
                        <button type="button" onclick="closeSharedLocationMapModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                            Batal
                        </button>
                        <button type="button" id="btnSharedApplyLocation" onclick="applySharedMapLocation()" disabled
                                class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition flex items-center gap-1.5">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            <span>Gunakan Lokasi Ini</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
    let sharedLeafletMap = null;
    let sharedMapMarker = null;
    let sharedDetectedLocation = null;
    let sharedMapApplyCallback = null;
    const sharedDefaultCoords = [-5.147665, 119.432732]; // Makassar center

    function openSharedLocationMapModal(options = {}) {
        const modal = document.getElementById('sharedLocationMapModal');
        const titleEl = document.getElementById('sharedMapModalTitle');
        if (titleEl && options.title) {
            titleEl.textContent = options.title;
        }
        sharedMapApplyCallback = typeof options.onApply === 'function' ? options.onApply : null;

        modal.classList.remove('hidden');
        if (window.lucide) { lucide.createIcons(); }

        setTimeout(() => {
            initSharedLeafletMap();
        }, 150);
    }

    function closeSharedLocationMapModal() {
        document.getElementById('sharedLocationMapModal').classList.add('hidden');
    }

    function initSharedLeafletMap() {
        if (typeof L === 'undefined') {
            setTimeout(initSharedLeafletMap, 300);
            return;
        }

        if (!sharedLeafletMap) {
            sharedLeafletMap = L.map('sharedLeafletMap').setView(sharedDefaultCoords, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(sharedLeafletMap);

            sharedLeafletMap.on('click', function(e) {
                setSharedMarkerLocation(e.latlng.lat, e.latlng.lng);
            });

            detectSharedCurrentLocation();
        } else {
            sharedLeafletMap.invalidateSize();
        }
    }

    function setSharedMarkerLocation(lat, lng) {
        if (!sharedMapMarker) {
            sharedMapMarker = L.marker([lat, lng], { draggable: true }).addTo(sharedLeafletMap);
            sharedMapMarker.on('dragend', function(e) {
                const pos = e.target.getLatLng();
                reverseGeocodeShared(pos.lat, pos.lng);
            });
        } else {
            sharedMapMarker.setLatLng([lat, lng]);
        }
        sharedLeafletMap.panTo([lat, lng]);
        reverseGeocodeShared(lat, lng);
    }

    function detectSharedCurrentLocation() {
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung deteksi GPS.');
            if (!sharedMapMarker) setSharedMarkerLocation(sharedDefaultCoords[0], sharedDefaultCoords[1]);
            return;
        }

        showSharedMapLoading('Mendeteksi posisi GPS Anda...');
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                if (sharedLeafletMap) {
                    sharedLeafletMap.setView([lat, lng], 15);
                }
                setSharedMarkerLocation(lat, lng);
            },
            function(err) {
                hideSharedMapLoading();
                console.warn('GPS error:', err.message);
                if (!sharedMapMarker) {
                    setSharedMarkerLocation(sharedDefaultCoords[0], sharedDefaultCoords[1]);
                }
            },
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
        );
    }

    async function searchSharedAddressOnMap() {
        const input = document.getElementById('sharedMapSearchAddress');
        const query = input.value.trim();
        if (!query) return;

        showSharedMapLoading('Mencari alamat...');
        try {
            const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`;
            const res = await fetch(url, { headers: { 'Accept-Language': 'id, en' } });
            const data = await res.json();
            if (data && data.length > 0) {
                const lat = parseFloat(data[0].lat);
                const lng = parseFloat(data[0].lon);
                sharedLeafletMap.setView([lat, lng], 15);
                setSharedMarkerLocation(lat, lng);
            } else {
                alert('Alamat atau tempat tidak ditemukan. Coba ketik nama jalan atau daerah lain.');
            }
        } catch (e) {
            console.warn('Search address error:', e);
        } finally {
            hideSharedMapLoading();
        }
    }

    async function reverseGeocodeShared(lat, lng) {
        showSharedMapLoading('Mendeteksi nama wilayah...');
        try {
            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
            const res = await fetch(url, { headers: { 'Accept-Language': 'id, en' } });
            const data = await res.json();

            let kecamatan = '';
            let kota = '';

            if (data && data.address) {
                kecamatan = data.address.suburb || data.address.district || data.address.city_district || data.address.quarter || data.address.neighbourhood || data.address.town || data.address.village || '';
                kota = data.address.city || data.address.town || data.address.municipality || data.address.regency || data.address.county || data.address.state || 'Makassar';
            }

            kecamatan = kecamatan.replace(/^Kecamatan\s+/i, '').trim();
            kota = kota.replace(/^(Kota|Kabupaten)\s+/i, '').trim();

            if (!kecamatan) kecamatan = 'Wilayah Peta';
            if (!kota) kota = 'Makassar';

            const displayAddress = data?.display_name || `${kecamatan}, ${kota}`;

            sharedDetectedLocation = {
                lat: lat,
                lng: lng,
                kecamatan: kecamatan,
                kota: kota,
                fullAddress: displayAddress
            };

            updateSharedMapDetectedUI();
        } catch (err) {
            console.warn('Reverse geocode error:', err);
            sharedDetectedLocation = {
                lat: lat,
                lng: lng,
                kecamatan: 'Wilayah Peta',
                kota: 'Makassar',
                fullAddress: `Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)}`
            };
            updateSharedMapDetectedUI();
        } finally {
            hideSharedMapLoading();
        }
    }

    function updateSharedMapDetectedUI() {
        if (!sharedDetectedLocation) return;
        document.getElementById('sharedMapCoordinatesLabel').textContent = `${sharedDetectedLocation.lat.toFixed(4)}, ${sharedDetectedLocation.lng.toFixed(4)}`;
        document.getElementById('sharedMapDetectedKecamatanKota').textContent = `${sharedDetectedLocation.kecamatan}, ${sharedDetectedLocation.kota}`;
        document.getElementById('sharedMapDetectedAddress').textContent = sharedDetectedLocation.fullAddress;
        document.getElementById('btnSharedApplyLocation').removeAttribute('disabled');
    }

    function applySharedMapLocation() {
        if (!sharedDetectedLocation) return;
        if (typeof sharedMapApplyCallback === 'function') {
            sharedMapApplyCallback(sharedDetectedLocation);
        }
        closeSharedLocationMapModal();
    }

    function showSharedMapLoading(text = 'Memuat...') {
        const loading = document.getElementById('sharedMapLoading');
        const loadingText = document.getElementById('sharedMapLoadingText');
        if (loading && loadingText) {
            loadingText.textContent = text;
            loading.classList.remove('hidden');
        }
    }

    function hideSharedMapLoading() {
        const loading = document.getElementById('sharedMapLoading');
        if (loading) loading.classList.add('hidden');
    }
    </script>
    @endpush
@endonce
