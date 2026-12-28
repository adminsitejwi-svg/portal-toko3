<?php
// Isian Titik Koordinat + peta (Data Toko Alfamidi & Lawson). Variabel: $titik ("lat, lng" / kosong), $inputCls
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    /* z-index: peta tetap di bawah navbar & pop up */
    #petaTitik { height: 380px; border-radius: 12px; z-index: 0; }
</style>
<div class="form-group md:col-span-2">
    <label for="r_titik">Titik Koordinat (Tikor) <span style="color:red">*</span></label>
    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1.5">Isi angka koordinat (latitude, longitude), klik peta, atau geser pin sampai tepat di toko.</p>
    <div class="flex flex-wrap gap-3">
        <input type="text" name="titik" id="r_titik" required autocomplete="off" maxlength="60" placeholder="Contoh: -6.2819826, 106.7933620"
            value="<?= esc($titik, 'attr') ?>" class="<?= $inputCls ?>" style="flex:1 1 280px;width:auto">
        <a href="#" id="btnLokasiSaya" class="rfo-btn rfo-btn-blue"><i class="ti ti-current-location"></i> Lokasi Saya</a>
    </div>
    <p id="ketTitik" class="text-xs mt-1.5 mb-3" role="status"></p>
    <div id="petaTitik"></div>
</div>
<script>
    (function() {
        const input = document.getElementById('r_titik');
        const ket = document.getElementById('ketTitik');
        const jalan = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        });
        const satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: '© Esri'
        });
        const peta = L.map('petaTitik', {
            layers: [jalan]
        }).setView([-2.5, 118], 4);
        L.control.layers({
            'Peta Jalan': jalan,
            'Satelit': satelit
        }).addTo(peta);

        let pin = null;

        function info(teks, warna) {
            ket.textContent = teks;
            ket.style.color = warna || '';
        }

        function pasang(lat, lng, pusatkan) {
            input.value = Number(lat).toFixed(7) + ', ' + Number(lng).toFixed(7);
            input.setCustomValidity('');
            if (!pin) {
                pin = L.marker([lat, lng], {
                    draggable: true,
                    icon: L.divIcon({
                        className: '',
                        iconSize: [30, 40],
                        iconAnchor: [15, 40],
                        html: '<svg xmlns="http://www.w3.org/2000/svg" width="30" height="40" viewBox="0 0 30 40"><path d="M15 0C7.27 0 1 6.27 1 14c0 10.5 14 26 14 26S29 24.5 29 14C29 6.27 22.73 0 15 0z" fill="#ef4444" stroke="#fff" stroke-width="1.5"/><circle cx="15" cy="14" r="5.5" fill="#fff"/></svg>'
                    })
                }).addTo(peta);
                pin.on('dragend', () => {
                    const p = pin.getLatLng();
                    pasang(p.lat, p.lng);
                });
            }
            pin.setLatLng([lat, lng]);
            if (pusatkan) peta.setView([lat, lng], 18);
            info('Titik terpasang. Periksa pin di peta, geser bila belum tepat.', '#10b981');
        }

        function hapusPin(pesan) {
            if (pin) pin.remove();
            pin = null;
            input.setCustomValidity(pesan);
            info(pesan, '#ef4444');
        }

        // hanya angka "lat, lng" di wilayah Indonesia (aturan yang sama dengan TitikLokasi::dariAngka di server)
        function baca() {
            const teks = input.value.trim();
            if (!teks) {
                hapusPin('');
                return;
            }
            const m = teks.match(/^(-?\d{1,2}\.\d{3,})(?:\s*,\s*|\s+)(\d{2,3}\.\d{3,})$/);
            const lat = m ? Number(m[1]) : NaN;
            const lng = m ? Number(m[2]) : NaN;
            if (lat >= -11.5 && lat <= 6.5 && lng >= 94 && lng <= 142) pasang(lat, lng, true);
            else hapusPin('Isi dengan angka koordinat saja, contoh: -6.2819826, 106.7933620. Link tidak bisa dipakai.');
        }

        input.addEventListener('change', baca);
        input.addEventListener('paste', () => setTimeout(baca, 0));
        input.addEventListener('input', () => input.setCustomValidity(''));
        // Enter di kotak ini = baca titik, bukan simpan form
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                baca();
            }
        });
        peta.on('click', e => pasang(e.latlng.lat, e.latlng.lng));

        document.getElementById('btnLokasiSaya').addEventListener('click', e => {
            e.preventDefault();
            if (!navigator.geolocation || !window.isSecureContext) {
                info('Lokasi Saya hanya bisa dipakai bila halaman dibuka lewat https.', '#ef4444');
                return;
            }
            info('Mencari lokasi perangkat...');
            navigator.geolocation.getCurrentPosition(p => {
                pasang(p.coords.latitude, p.coords.longitude, true);
                info('Lokasi perangkat terpasang, akurasi sekitar ' + Math.round(p.coords.accuracy) + ' meter. Geser pin bila belum tepat di toko.', '#10b981');
            }, () => info('Lokasi perangkat tidak bisa diambil. Izinkan akses lokasi di browser.', '#ef4444'), {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            });
        });

        if (input.value) baca();
    })();
</script>
