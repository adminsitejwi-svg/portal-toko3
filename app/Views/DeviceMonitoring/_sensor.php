<?php
// Isi halaman satu sensor (DeviceMonitoring/Sensor.php), tampilannya mengikuti PRTG:
// tab Overview, Live Data, 24 hours, 30 days, 365 days dalam satu halaman. Data dari DeviceMonitoring::sensorData().
// $d, $sensor, $nama, $kanal, $isPort, $kembali
$tab = [
    'overview' => 'Overview',
    'live'     => 'Live Data',
    '24h'      => '24 hours',
    '30d'      => '30 days',
    '365d'     => '365 days',
];
$aktif = (string) service('request')->getGet('tab');
$aktif = isset($tab[$aktif]) ? $aktif : 'overview';
?>
<style>
    .sd {
        --sd-bg: #fff;
        --sd-panel: #f1f1f1;
        --sd-kop: #ccc;
        --sd-garis: #d4d4d4;
        --sd-baris: #f4f4f4;
        --sd-teks: #111;
        --sd-redup: #666;
        --sd-navy: #00225a;
        --sd-plot: #fcfcfc;
        --sd-grid: #e4e4e4;
        --sd-bingkai: #111;
        --sd-cap: #cfcfcf;
        min-height: calc(100vh - 74px);
        padding: 14px 8px 40px;
        background: var(--sd-bg);
        color: var(--sd-teks);
        font-family: 'Open Sans', 'Segoe UI', Tahoma, sans-serif;
        font-size: 12.5px;
        line-height: 1.35;
    }

    .dark .sd {
        --sd-bg: #101a2b;
        --sd-panel: #1a2740;
        --sd-kop: #2b3a56;
        --sd-garis: #33435f;
        --sd-baris: #17233a;
        --sd-teks: #e6ebf4;
        --sd-redup: #a3b0c6;
        --sd-navy: #9cc0ff;
        --sd-plot: #0c1524;
        --sd-grid: #223049;
        --sd-bingkai: #8494b0;
        --sd-cap: #3d4d6b;
    }

    .sd-judul {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        font-size: 17px;
        line-height: 1.3;
        color: var(--sd-navy);
    }

    .sd-judul h1 {
        min-width: 0;
        margin: 0;
        overflow-wrap: anywhere;
        font-size: 17px;
        font-weight: 400;
        color: inherit;
    }

    .sd-judul h1 b {
        font-weight: 600;
    }

    .sd-ic {
        flex: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 21px;
        height: 21px;
        font-size: 14px;
        font-weight: 800;
        color: #fff;
        background: var(--sd-status);
    }

    /* tombolnya sama dengan halaman lain (rfo-btn), sedikit lebih ramping */
    .sd-judul .sd-kembali {
        margin-left: auto;
        padding: 8px 16px;
        font-size: 13px;
        white-space: nowrap;
    }

    .sd-tab {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 1px solid var(--sd-garis);
    }

    .sd-tab button {
        padding: 3px 6px;
        font-size: 12px;
        color: var(--sd-redup);
        background: var(--sd-kop);
        border: 1px solid transparent;
        border-bottom: 0;
    }

    .sd-tab button:hover {
        color: var(--sd-teks);
    }

    .sd-tab button[aria-selected="true"] {
        margin-bottom: -1px;
        font-weight: 700;
        color: var(--sd-teks);
        background: var(--sd-bg);
        border-color: var(--sd-garis);
    }

    .sd-pesan {
        margin-top: 4px;
        padding: 6px 5px 9px;
        color: var(--sd-tulis);
        background: var(--sd-status);
    }

    .sd-pesan b {
        display: block;
        margin-top: 5px;
        font-size: 15px;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .sd-info {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 8px 22px;
        margin: 4px 0;
        padding: 7px 60px 9px 5px;
        background: var(--sd-panel);
    }

    .sd-info span {
        display: block;
        margin-bottom: 2px;
        color: var(--sd-redup);
    }

    /* ===== Overview ===== */
    .sd-ov {
        display: grid;
        grid-template-columns: minmax(0, 648fr) minmax(0, 876fr) minmax(0, 378fr);
        gap: 5px;
        align-items: start;
    }

    .sd-meter {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        grid-template-rows: repeat(3, 59px);
        gap: 4px;
    }

    .sd-meter>div {
        position: relative;
        padding: 3px 5px;
        overflow: hidden;
        background: var(--sd-panel);
    }

    .sd-meter .is-utama {
        grid-row: 1 / 4;
        font-size: 14px;
    }

    .sd-meter .is-lebar {
        grid-column: 2 / 4;
    }

    .sd-meter p {
        position: absolute;
        left: 5px;
        bottom: 4px;
        margin: 0;
    }

    .sd-meter .is-utama p {
        left: 12px;
    }

    .sd-meter svg {
        position: absolute;
        right: 3px;
        top: 5px;
        height: 44px;
    }

    .sd-meter .is-utama svg {
        right: 4px;
        top: 16px;
        height: 165px;
        max-width: 72%;
    }

    .sd-mini {
        margin-bottom: 5px;
        padding: 3px;
        background: var(--sd-panel);
        cursor: pointer;
    }

    .sd-mini:focus-visible {
        outline: 2px solid #2f6bff;
    }

    .sd-ket {
        display: grid;
        grid-template-columns: repeat(4, auto);
        gap: 6px 5px;
        justify-content: start;
        margin: 12px 2px;
        white-space: nowrap;
    }

    .sd-ket span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .sd-ket i {
        flex: none;
        width: 13px;
        height: 13px;
    }

    .sd-ket em {
        font-style: normal;
        color: var(--sd-redup);
    }

    /* ===== grafik besar ===== */
    .sd-besar {
        margin-bottom: 12px;
        padding: 14px 6px 12px;
        background: var(--sd-panel);
    }

    .sd svg {
        display: block;
    }

    .sd-besar svg,
    .sd-mini svg {
        width: 100%;
        height: auto;
    }

    .sd-catat {
        display: flex;
        justify-content: space-between;
        padding: 0 4px;
        font-size: 9.5px;
        color: var(--sd-redup);
    }

    .sd-nav {
        display: flex;
        justify-content: flex-end;
        gap: 4px;
        margin: 4px 0 12px;
    }

    .sd-nav button,
    .sd-pilih>button {
        padding: 1px 6px;
        font-size: 11.5px;
        color: var(--sd-teks);
        background: var(--sd-kop);
    }

    .sd-nav button:hover:not(:disabled),
    .sd-pilih>button:hover {
        filter: brightness(.93);
    }

    .sd-nav button:disabled {
        opacity: .45;
        cursor: default;
    }

    .sd-pilih {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px 12px;
        padding: 0 6px;
    }

    .sd-pilih label {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }

    .sd-pilih input {
        appearance: none;
        flex: none;
        width: 14px;
        height: 14px;
        margin: 0;
        padding: 0;
        border: 1.5px solid var(--w);
        border-radius: 0;
        background: var(--sd-plot);
        cursor: pointer;
    }

    .sd-pilih input:checked {
        background: var(--sd-plot) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath d='M2 6l3 3 5-6.500' fill='none' stroke='%23777' stroke-width='2'/%3E%3C/svg%3E") center / 11px no-repeat;
    }

    .sd-pilih em {
        margin-left: 8px;
        font-style: normal;
        color: var(--sd-redup);
    }

    /* ===== tabel ===== */
    .sd-gulir {
        overflow-x: auto;
    }

    .sd-t {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .sd-t th,
    .sd-t td {
        height: 18px;
        padding: 0 2px;
        border: 0;
        border-right: 1px solid var(--sd-garis);
        text-align: right;
    }

    .sd-t th {
        font-weight: 400;
        text-align: left;
        color: var(--sd-navy);
        background: var(--sd-kop);
    }

    .sd-t td:first-child {
        text-align: left;
    }

    .sd-t th:last-child,
    .sd-t td:last-child {
        border-right: 0;
    }

    .sd-t tbody tr:nth-child(odd) td {
        background: var(--sd-baris);
    }

    .sd-t tbody tr.is-down td {
        background: rgba(215, 25, 32, .14);
    }

    .sd-t th button {
        color: inherit;
    }

    .sd-jumlah {
        margin-bottom: 7px;
    }

    .sd-jumlah th {
        color: var(--sd-teks);
    }

    .sd-hal {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 0 3px;
        background: var(--sd-kop);
        border-bottom: 1px solid var(--sd-bg);
    }

    .sd-hal button {
        padding: 0 3px;
        color: var(--sd-navy);
    }

    .sd-hal button:disabled {
        opacity: .35;
        cursor: default;
    }

    .sd-hal label {
        margin-left: auto;
    }

    .sd-hal select {
        padding: 0 2px;
        border: 1px solid var(--sd-garis);
        color: var(--sd-teks);
        background: var(--sd-bg);
    }

    .sd-kosong {
        padding: 10px 6px;
        color: var(--sd-redup);
    }

    /* diukur dari lebar halaman isi (bukan layar), jadi sidebar buka / tutup ikut dihitung */
    #sdIsi {
        container-type: inline-size;
    }

    @container (max-width: 1200px) {
        .sd-ov {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

<div class="sd" id="sd" style="--sd-status:#808282;--sd-tulis:#fff">
    <div class="sd-judul">
        <span class="sd-ic" id="sdIc">?</span>
        <h1>Sensor <b><?= esc($nama) ?></b></h1>
        <a href="<?= esc($kembali, 'attr') ?>" class="rfo-btn rfo-btn-gray sd-kembali" title="Kembali ke <?= esc($d['hostname'], 'attr') ?>"><i class="ti ti-arrow-left"></i> Kembali</a>
    </div>

    <div class="sd-tab" role="tablist">
        <?php foreach ($tab as $k => $label) : ?>
            <button type="button" role="tab" data-tab="<?= $k ?>" aria-selected="<?= $k === $aktif ? 'true' : 'false' ?>"><?= $label ?></button>
        <?php endforeach; ?>
    </div>

    <div class="sd-pesan">Last Message: <b id="sdPesan">Memuat...</b></div>
    <div class="sd-info" id="sdInfo"></div>
    <div id="sdIsi"></div>
</div>

<script>
    (() => {
        const URL_DATA = <?= json_encode(site_url('DeviceMonitoring/sensor/' . $d['id'] . '/' . $sensor . '/data')) ?>;
        const URL_POLL = <?= json_encode(site_url('DeviceMonitoring/poll-due')) ?>;
        const DEVICE = <?= (int) $d['id'] ?>;
        const INDUK = <?= json_encode($d['hostname'], JSON_HEX_TAG) ?>;
        const PORT = <?= json_encode($isPort) ?>;
        const REKAP = <?= json_encode(\App\Models\DeviceRekapModel::siap()) ?>;
        // biru tua memakai variabel supaya tetap terlihat di mode gelap
        const KANAL = <?= json_encode($kanal, JSON_HEX_TAG) ?>.map(k => Object.assign(k, { warna: k.warna === '#00225a' ? 'var(--sd-navy)' : k.warna }));
        const DOWN = { id: -4, nama: 'Downtime', satuan: '%', warna: '#d71920' };
        const WARNA = { Up: ['#b4cc38', '#111', '✓'], Down: ['#d71920', '#fff', '!!'], Warning: ['#ffcb05', '#111', 'W'], Paused: ['#447fc1', '#fff', 'II'], Unknown: ['#808282', '#fff', '?'] };
        const JUDUL = { live: 'Live Graph, 5 minutes', '24h': '24 hours', '30d': '30 days', '365d': '365 days' };
        const RATA = { live: '', '24h': '5 m Average - ', '30d': '1 h Average - ', '365d': '24 h Average - ' };
        const PILIHAN_BARIS = [20, 50, 100]; // baris tabel per halaman, terbaru dulu
        const SEGAR = 300000; // selain live diperbarui tiap 5 menit

        const $ = id => document.getElementById(id);
        const aman = s => String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
        const S = { tab: <?= json_encode($aktif) ?>, kepala: null, data: {}, geser: 0, hal: 0, per: PILIHAN_BARIS[0], naik: false, jendela: null, sembunyi: new Set() };

        // ====== FORMAT ANGKA & WAKTU ======
        const angka = (v, des = 0) => v.toLocaleString('id-ID', { minimumFractionDigits: des, maximumFractionDigits: des });
        const dua = n => String(n).padStart(2, '0');
        const jam = (t, detik) => { const d = new Date(t); return dua(d.getHours()) + '.' + dua(d.getMinutes()) + (detik ? '.' + dua(d.getSeconds()) : ''); };
        const tanggal = t => { const d = new Date(t); return dua(d.getDate()) + '/' + dua(d.getMonth() + 1) + '/' + d.getFullYear(); };

        function nilai(v, satuan) {
            if (v === null || v === undefined) return '';
            if (satuan === '%') return (v > 0 && v < 1 ? '<1' : v > 99 && v < 100 ? '>99' : angka(v)) + ' %';
            if (satuan === 'd') return v >= 1 ? angka(Math.floor(v)) + ' d' : v * 24 >= 1 ? angka(Math.floor(v * 24)) + ' h' : angka(Math.floor(v * 1440)) + ' m';
            if (satuan === 'Mbit/s') return (v > 0 && v < 0.01 ? '< 0,01' : angka(v, v > 0 && v < 10 ? 2 : 0)) + ' Mbit/s';
            return angka(v) + ' ' + satuan;
        }
        const volume = (mbit, detik) => mbit === null ? null : mbit * 1e6 * detik / 8 / 1024;

        function lalu(t) {
            if (!t) return '-';
            const s = Math.max(0, Math.round((Date.now() + S.geser - t) / 1000));
            return s < 120 ? s + ' s' : s < 7200 ? Math.floor(s / 60) + ' m' : s < 172800 ? Math.floor(s / 3600) + ' h' : Math.floor(s / 86400) + ' d';
        }

        // ====== BAGIAN ATAS ======
        function gambarKepala() {
            const k = S.kepala;
            if (!k) return;
            const [warna, tulis, tanda] = WARNA[k.status] || WARNA.Unknown;
            $('sd').style.setProperty('--sd-status', warna);
            $('sd').style.setProperty('--sd-tulis', tulis);
            $('sdIc').textContent = tanda;
            $('sdPesan').textContent = k.pesan;
            const p4 = v => v === null ? '-' : angka(v, 4) + '%';
            $('sdInfo').innerHTML = [
                ['Last Scan', lalu(k.scan)],
                ['Last Up', lalu(k.up)],
                ['Last Down', lalu(k.down)],
                ['Uptime', k.downtime === null ? '-' : p4(100 - k.downtime)],
                ['Downtime', p4(k.downtime)],
                ['Coverage', k.coverage === null ? '-' : Math.round(k.coverage) + '%'],
                ['Sensor Type', k.tipe],
                ['Dependency', 'Parent (' + INDUK + ')'],
                ['Interval', 'every ' + k.interval + ' s'],
                ['ID', '#' + k.id]
            ].map(([a, b]) => `<div><span>${a}:</span><b>${aman(b)}</b></div>`).join('');
        }

        // ====== GRAFIK ======
        const MENIT = 60000, JAM = 3600000, HARI = 86400000;
        const LANGKAH_X = [MENIT, 2 * MENIT, 5 * MENIT, 10 * MENIT, 15 * MENIT, 30 * MENIT, JAM, 2 * JAM, 3 * JAM, 6 * JAM, 12 * JAM, HARI, 2 * HARI, 5 * HARI];

        function tandaX(a, b, pxPerMs, minPx) {
            const langkah = LANGKAH_X.find(l => l * pxPerMs >= minPx);
            const t = new Date(a);
            t.setHours(0, 0, 0, 0);
            const hasil = [];
            if (!langkah) { // per bulan
                t.setDate(1);
                for (; +t <= b; t.setMonth(t.getMonth() + 1)) if (+t >= a) hasil.push(+t);
                return { hasil, hari: true };
            }
            if (langkah >= HARI) {
                for (; +t <= b; t.setDate(t.getDate() + langkah / HARI)) if (+t >= a) hasil.push(+t);
                return { hasil, hari: true };
            }
            for (let x = +t + Math.ceil((a - t) / langkah) * langkah; x <= b; x += langkah) hasil.push(x);
            return { hasil, hari: false };
        }

        function tandaY(maks, jumlah, satuan) {
            const kosong = !(maks > 0);
            if (kosong) maks = satuan === '%' ? 100 : 1;
            const kasar = maks / jumlah, p = 10 ** Math.floor(Math.log10(kasar));
            const langkah = [1, 2, 5, 10].map(x => x * p).find(x => x >= kasar * .999);
            const des = kosong ? 2 : langkah >= 1 ? 0 : Math.min(4, Math.ceil(-Math.log10(langkah) - 1e-9));
            const hasil = [];
            for (let i = 0; i * langkah <= maks * 1.001; i++) hasil.push([i * langkah, angka(i * langkah, des)]);
            return { atas: maks * 1.06, hasil };
        }

        /** Satu grafik sebagai SVG, gayanya sama dengan assets/theme/nms-grafik.js (public/d/tampilan Graffik.jpg). */
        function grafik(rentang, w, h, kecil) {
            const D = S.data[rentang];
            const [a, b] = !kecil && S.jendela ? S.jendela : [D.dari, D.sampai];
            const rapat = kecil && w < 480; // grafik Overview yang lebar memakai ukuran huruf grafik besar
            const f = rapat ? 9 : 11;
            const baris = D.baris.filter(r => r[0] >= a - D.bucket * 1000 && r[0] <= b).reverse();
            const semuaPersen = KANAL.every(k => k.satuan === '%');
            const lihat = k => kecil || !S.sembunyi.has(k.id);
            const seri = KANAL.map((k, i) => ({ k, ambil: r => r[1][i], kanan: !semuaPersen && k.satuan === '%' }));
            seri.push({ k: DOWN, ambil: r => r[2], kanan: true });
            const tampil = seri.filter(s => lihat(s.k));
            const maks = kanan => Math.max(0, ...tampil.filter(s => s.kanan === kanan).flatMap(s => baris.map(r => s.ambil(r) ?? 0)));
            const satuanKiri = (KANAL.find(k => semuaPersen || k.satuan !== '%')).satuan;

            const kiri = tandaY(maks(false), Math.max(2, Math.min(10, Math.round(h / (rapat ? 45 : 35)))), satuanKiri);
            // Downtime (& kanal persen) selalu 0 - 100 %
            const kanan = { atas: 106, hasil: (h < 190 ? [0, 50, 100] : [0, 20, 40, 60, 80, 100]).map(v => [v, angka(v, 2)]) };
            const lebarKiri = Math.max(...kiri.hasil.map(t => t[1].length)) * f * .56;
            const L = lebarKiri + (rapat ? 20 : 28), R = rapat ? 48 : 60, T = rapat ? 6 : 8;
            const pw = w - L - R;
            const X = tandaX(a, b, pw / (b - a), Math.max(rapat ? (rentang === 'live' ? 13 : 19) : 21, pw / 32)); // paling banyak 32 tanda: 24 jam = per jam, 30 hari = per hari
            const B = X.hari && !kecil ? f * 5.6 + 10 : f * 2.9 + 8;
            const ph = h - T - B;
            const x = t => L + (Math.min(b, Math.max(a, t)) - a) / (b - a) * pw;
            const nol = T + ph * .976; // garis nol sedikit di atas bingkai bawah
            const y = (v, kn) => nol - v / (kn ? kanan : kiri).atas * (nol - T);
            const n = v => v.toFixed(1);

            let o = `<rect x="${L}" y="${T}" width="${pw}" height="${ph}" fill="var(--sd-plot)"/>`;
            o += X.hasil.map(t => `<path d="M${n(x(t))} ${T}v${ph}" stroke="var(--sd-grid)"/><path d="M${n(x(t))} ${T + ph}v4" stroke="var(--sd-bingkai)"/>` +
                `<text transform="translate(${n(x(t) + f * .36)} ${T + ph + 7}) rotate(-90)" text-anchor="end">${X.hari ? tanggal(t).slice(0, kecil ? 5 : 10) : b - a > 1.5 * HARI && new Date(t).getHours() === 0 ? tanggal(t).slice(0, 5) : jam(t)}</text>`).join('');
            o += kiri.hasil.map(([v, l]) => `<path d="M${L} ${n(y(v))}h${pw}" stroke="var(--sd-grid)"/><path d="M${L - 4} ${n(y(v))}h4" stroke="var(--sd-bingkai)"/><text x="${L - 7}" y="${n(y(v) + f * .36)}" text-anchor="end">${l}</text>`).join('');
            o += `<text transform="translate(${f} ${T + ph / 2}) rotate(-90)" text-anchor="middle">${satuanKiri}</text>`;
            if (kecil) o += `<text x="${L + 6}" y="${T + 18}" font-size="16" style="fill:var(--sd-cap)">${JUDUL[rentang]}</text>`;

            o += `<path d="M${L} ${n(nol)}h${pw}" stroke="${DOWN.warna}"/>`;

            // garis selalu menyatu: waktu tanpa data disambung ke titik berikutnya
            let titik = '';
            tampil.forEach((s, ke) => {
                const p = [];
                let tinggi = null, rendah = null;
                baris.forEach(r => {
                    const v = s.ambil(r);
                    if (v === null) return;
                    p.push([x(r[0]), y(v, s.kanan)]);
                    if (tinggi === null || v > tinggi[1]) tinggi = [r[0], v];
                    if (rendah === null || v <= rendah[1]) rendah = [r[0], v];
                });
                const warna = s.k.warna;
                if (p.length) {
                    const d = 'M' + p.map(q => n(q[0]) + ' ' + n(q[1])).join('L');
                    if (s.k.id === KANAL[0].id) o += `<path d="${d}L${n(p[p.length - 1][0])} ${n(nol)}L${n(p[0][0])} ${n(nol)}Z" fill="${warna}" opacity=".25"/>`;
                    o += p.length > 1 ? `<path d="${d}" fill="none" stroke="${warna}" stroke-width="${rapat ? 1.1 : 1.5}" stroke-linejoin="round"/>` : `<circle cx="${n(p[0][0])}" cy="${n(p[0][1])}" r="1.5" fill="${warna}"/>`;
                }
                if (!tinggi) return;
                titik += [tinggi, rendah].map(q => `<circle cx="${n(x(q[0]))}" cy="${n(y(q[1], s.kanan))}" r="${rapat ? 2 : 3}" fill="${warna}"/>`).join('');
                if (s.k.id === DOWN.id || tampil.findIndex(q => q.k.id !== DOWN.id) !== ke) return;
                // Max & Min seri utama, dengan kotak tembus di belakang tulisan
                const tulis = (awal, [t, v], py) => {
                    const isi = awal + angka(v, v > 0 && v < 10 ? 2 : v > 0 && v < 100 ? 1 : 0) + ' ' + s.k.satuan;
                    const l = isi.length * f * .52 + 8, px = Math.min(L + pw - l / 2 - 2, Math.max(L + l / 2 + 2, x(t)));
                    py = Math.min(T + ph - 4, Math.max(T + f + 2, py));
                    return `<rect x="${n(px - l / 2)}" y="${n(py - f)}" width="${n(l)}" height="${f + 3}" fill="var(--sd-plot)" opacity=".72"/><text x="${n(px)}" y="${n(py)}" text-anchor="middle">${isi}</text>`;
                };
                if (rendah[1] < tinggi[1]) titik += tulis('Min: ', rendah, y(rendah[1], s.kanan) + f + 5);
                titik += tulis('Max: ', tinggi, y(tinggi[1], s.kanan) - (rapat ? 5 : 8));
            });

            o += `<rect x="${L}" y="${T}" width="${pw}" height="${ph}" fill="none" stroke="var(--sd-bingkai)" stroke-width="1.3"/>`;
            o += `<path d="M${L + pw} ${T}v${ph}" stroke="${DOWN.warna}" stroke-width="1.5"/>`;
            o += kanan.hasil.map(([v, l]) => `<path d="M${L + pw} ${n(y(v, true))}h4" stroke="${DOWN.warna}"/><text x="${L + pw + 7}" y="${n(y(v, true) + f * .36)}">${l}</text>`).join('');
            o += `<text transform="translate(${w - 3} ${T + ph / 2}) rotate(-90)" text-anchor="middle">%</text>`;
            if (!baris.length) o += `<text x="${L + pw / 2}" y="${T + ph / 2 + 4}" text-anchor="middle" style="fill:var(--sd-redup)">No data</text>`;
            return `<svg viewBox="0 0 ${w} ${h}" font-size="${f}" style="fill:var(--sd-teks)" role="img" aria-label="Grafik ${JUDUL[rentang]}">${o}${titik}</svg>`;
        }

        // jarum & cincin: skala 0 sampai nilai tertinggi yang pernah tercatat (persen: sampai 100)
        function meter(v, maks, satuan, besar) {
            const bagian = maks > 0 && v !== null ? Math.min(1, Math.max(0, v / maks)) : 0;
            const sudut = (225 - 270 * bagian) * Math.PI / 180;
            const px = (r, s) => (80 + r * Math.cos(s)).toFixed(1) + ' ' + (74 - r * Math.sin(s)).toFixed(1);
            const s0 = 225 * Math.PI / 180, s1 = -45 * Math.PI / 180;
            return `<svg viewBox="0 0 160 ${besar ? 165 : 148}" aria-hidden="true">
                <path d="M${px(72, s0)}A72 72 0 1 1 ${px(72, s1)}L${px(43, s1)}A43 43 0 1 0 ${px(43, s0)}Z" fill="#b4cc38"/>
                <path d="M${px(76, sudut)}L${px(5, sudut + Math.PI / 2)}L${px(8, sudut + Math.PI)}L${px(5, sudut - Math.PI / 2)}Z" fill="var(--sd-teks)" stroke="var(--sd-teks)" stroke-width="2" stroke-linejoin="round"/>
                ${besar ? `<text x="28" y="152" text-anchor="middle" font-size="11" style="fill:var(--sd-teks)">0</text><text x="158" y="152" text-anchor="end" font-size="11" style="fill:var(--sd-teks)">${maks === null ? '' : nilai(maks, satuan)}</text>` : ''}
            </svg>`;
        }

        // ====== OVERVIEW ======
        function gambarOverview() {
            const k = S.kepala;
            const nk = i => k ? k.kanal[i] : [null, null, null];
            const kotak = i => {
                const [akhir, , maks] = nk(i);
                return `${KANAL[i].nama}<p>${nilai(akhir, KANAL[i].satuan) || 'No data'}</p>${meter(akhir, KANAL[i].satuan === '%' ? 100 : maks, KANAL[i].satuan, i === 0)}`;
            };
            const kecil = KANAL.slice(1).map((_, i) => `<div>${kotak(i + 1)}</div>`);
            while (kecil.length < 2) kecil.push('<div></div>');

            const urut = KANAL.map((x, i) => [x, nk(i)]).sort((a, b) => a[0].nama.localeCompare(b[0].nama));
            const kolom = PORT ? ['Last Value (volume)', 'Last Value (speed)'] : ['Last Value'];
            const tabel = `<div class="sd-gulir"><table class="sd-t"><thead><tr><th>Channel</th><th>ID</th>${kolom.map(x => `<th>${x}</th>`).join('')}<th>Minimum</th><th>Maximum</th></tr></thead><tbody>
                <tr><td>Downtime</td><td>${DOWN.id}</td>${kolom.map(() => '<td></td>').join('')}<td></td><td></td></tr>
                ${urut.map(([x, [akhir, min, maks]]) => `<tr><td>${x.nama}</td><td>${x.id}</td>${PORT ? `<td>${akhir === null ? '' : angka(volume(akhir, k.interval)) + ' KByte'}</td>` : ''}<td>${nilai(akhir, x.satuan)}</td><td>${nilai(min, x.satuan)}</td><td>${nilai(maks, x.satuan)}</td></tr>`).join('')}
            </tbody></table></div>`;

            $('sdIsi').innerHTML = `<div class="sd-ov">
                <div class="sd-meter"><div class="is-utama">${kotak(0)}</div>${kecil.join('')}<div class="is-lebar"></div><div class="is-lebar"></div></div>
                <div>${tabel}</div>
                <div class="sd-mini-wadah">
                    ${Object.keys(JUDUL).map(r => `<div class="sd-mini" data-buka="${r}" role="button" tabindex="0" title="Buka ${JUDUL[r]}"><div class="sd-kosong">Memuat ${JUDUL[r]}...</div></div>`).join('')}
                    <div class="sd-ket">${[DOWN, ...KANAL].map(x => `<span><i style="background:${x.warna}"></i>${x.nama}</span><em>(${x.satuan})</em>`).join('')}</div>
                </div>
            </div>`;
            Object.keys(JUDUL).forEach(gambarMini);
        }

        // grafik Overview mengikuti lebar tempatnya; makin lebar, sedikit makin tinggi
        function gambarMini(r) {
            const m = document.querySelector(`[data-buka="${r}"]`);
            if (!m || !S.data[r]) return;
            const w = Math.max(240, Math.round(m.clientWidth - 6)); // 6 = jarak tepi .sd-mini
            m.innerHTML = r === 'live' ? grafik(r, w, Math.max(168, Math.min(260, w * .3)), true) : grafik(r, w, Math.max(112, Math.min(210, w * .24)), true);
        }

        // lebar berubah (layar diputar, jendela diubah, sidebar dibuka / ditutup): digambar ulang, tulisannya tidak ikut mengecil
        let lebarIsi = 0;
        new ResizeObserver(() => {
            const w = $('sdIsi').clientWidth;
            if (!w || w === lebarIsi) return;
            lebarIsi = w;
            if (S.tab === 'overview') Object.keys(JUDUL).forEach(gambarMini);
            else if ($('sdGrafik')) gambarBesar();
        }).observe($('sdIsi'));

        // ====== LIVE DATA, 24 HOURS, 30 DAYS, 365 DAYS ======
        const keterangan = r => `${tanggal(S.data[r].waktu)} ${jam(S.data[r].waktu, true)} - ${RATA[r]}ID ${S.kepala ? S.kepala.id : ''}`;

        function gambarRentang(r) {
            const D = S.data[r];
            if (!D) {
                $('sdIsi').innerHTML = '<div class="sd-kosong">Memuat data...</div>';
                return;
            }
            $('sdIsi').innerHTML = `<div class="sd-besar">
                    <div id="sdGrafik"></div>
                    <div class="sd-catat"><span>Portal NOC</span><span id="sdWaktu">${keterangan(r)}</span></div>
                    <div class="sd-nav">${[['awal', '«', 'Ke data paling awal'], ['mundur', '‹', 'Geser ke kiri'], ['besar', '+', 'Perbesar'], ['reset', '×', 'Tampilan awal'], ['kecil', '-', 'Perkecil'], ['maju', '›', 'Geser ke kanan'], ['akhir', '»', 'Ke data terbaru']].map(([a, t, j]) => `<button type="button" data-nav="${a}" title="${j}" aria-label="${j}">${t}</button>`).join('')}</div>
                    <div class="sd-pilih">
                        ${[DOWN, ...KANAL].map(x => `<label><input type="checkbox" data-kanal="${x.id}" style="--w:${x.warna}" ${S.sembunyi.has(x.id) ? '' : 'checked'}>${x.nama}<em>(${x.satuan})</em></label>`).join('')}
                        <button type="button" data-semua="1" style="margin-left:auto">Show all</button><button type="button" data-semua="0">Hide all</button>
                    </div>
                </div>
                <div id="sdTabel"></div>`;
            gambarBesar();
            gambarTabel();
        }

        function gambarBesar() {
            const D = S.data[S.tab];
            // selebar tempatnya; makin lebar, makin tinggi. Tab bertanggal butuh ruang lebih untuk tulisan tegaknya
            const w = Math.max(280, $('sdGrafik').clientWidth || 830);
            $('sdGrafik').innerHTML = grafik(S.tab, w, Math.max(270, Math.min(400, w * .27)) + (S.tab === 'live' || S.tab === '24h' ? 0 : 20), false);
            const [a, b] = S.jendela || [D.dari, D.sampai];
            document.querySelectorAll('[data-nav]').forEach(t => t.disabled = {
                awal: a <= D.dari, mundur: a <= D.dari, akhir: b >= D.sampai, maju: b >= D.sampai,
                reset: !S.jendela, kecil: !S.jendela, besar: b - a <= D.bucket * 10000
            }[t.dataset.nav]);
        }

        function gambarTabel() {
            const r = S.tab, D = S.data[r], n = D.baris.length;
            if (!n) {
                $('sdTabel').innerHTML = `<div class="sd-kosong">${!REKAP && (r === '30d' || r === '365d')
                    ? 'Tabel rekap belum dibuat. Jalankan database/d_device_sensor_rekap.sql.'
                    : r === 'live' ? 'Belum ada data dalam 5 menit terakhir.' : 'Belum ada data untuk rentang ini. Data terkumpul otomatis dari hasil polling.'}</div>`;
                return;
            }
            const kolom = KANAL.flatMap((k, i) => PORT
                ? [[k.nama + ' (volume)', b => volume(b[1][i], b[4]), v => v === null ? '' : angka(v) + ' KByte', true], [k.nama + ' (speed)', b => b[1][i], v => nilai(v, k.satuan)]]
                : [[k.nama, b => b[1][i], v => nilai(v, k.satuan)]]);
            kolom.push(['Downtime', b => b[2], v => nilai(v, '%')], ['Coverage', b => b[3], v => nilai(v, '%')]);
            const jumlah = ambil => D.baris.map(ambil).filter(v => v !== null);
            const total = v => v.reduce((a, b) => a + b, 0);
            const lebar = `<colgroup><col style="width:19%">${kolom.map(k => `<col style="width:${/Downtime|Coverage/.test(k[0]) ? 6 : 69 / (kolom.length - 2)}%">`).join('')}</colgroup>`;
            const kop = kolom.map(k => `<th>${k[0]}</th>`).join('');

            const halAkhir = Math.ceil(n / S.per) - 1;
            S.hal = Math.min(S.hal, halAkhir);
            const urut = S.naik ? [...D.baris].reverse() : D.baris;
            const awal = S.hal * S.per;
            const isi = urut.slice(awal, awal + S.per);
            const waktu = t => tanggal(t) + ' ' + jam(t, true) + (r === '24h' || r === '30d' ? ' – ' + jam(t + D.bucket * 1000, true) : '');
            const tombol = (ke, ikon, label, mati) => `<button type="button" data-hal="${ke}" aria-label="${label}" title="${label}" ${mati ? 'disabled' : ''}><i class="ti ti-${ikon}"></i></button>`;

            $('sdTabel').innerHTML = `<div class="sd-gulir">
                <table class="sd-t sd-jumlah">${lebar}<thead><tr><th>Date Time</th>${kop}</tr></thead><tbody>
                    ${PORT ? `<tr><td><b>Sums (of ${angka(n)} values)</b></td>${kolom.map(k => `<td>${k[3] ? k[2](total(jumlah(k[1]))) : ''}</td>`).join('')}</tr>` : ''}
                    <tr><td><b>Averages (of ${angka(n)} values)</b></td>${kolom.map(k => { const v = jumlah(k[1]); return `<td>${v.length ? k[2](total(v) / v.length) : ''}</td>`; }).join('')}</tr>
                </tbody></table>
                <div class="sd-hal">${tombol(0, 'arrow-bar-to-left', 'Halaman pertama', !S.hal)}${tombol(S.hal - 1, 'arrow-left', 'Halaman sebelumnya', !S.hal)}
                    <span>${angka(awal + 1)} to ${angka(awal + isi.length)} of ${angka(n)}</span>
                    ${tombol(S.hal + 1, 'arrow-right', 'Halaman berikutnya', S.hal >= halAkhir)}${tombol(halAkhir, 'arrow-bar-to-right', 'Halaman terakhir', S.hal >= halAkhir)}<label>Items: <select data-per aria-label="Jumlah baris per halaman">${PILIHAN_BARIS.map(x => `<option ${x === S.per ? 'selected' : ''}>${x}</option>`).join('')}</select></label></div>
                <table class="sd-t">${lebar}<thead><tr><th aria-sort="${S.naik ? 'ascending' : 'descending'}"><button type="button" data-urut>Date Time <i class="ti ti-caret-${S.naik ? 'down' : 'up'}-filled"></i></button></th>${kop}</tr></thead><tbody>
                    ${isi.map(b => `<tr class="${b[2] >= 100 ? 'is-down' : ''}"><td>${waktu(b[0])}</td>${kolom.map(k => `<td>${k[2](k[1](b))}</td>`).join('')}</tr>`).join('')}
                </tbody></table></div>`;
        }

        // ====== DATA ======
        function gambar() {
            gambarKepala();
            S.tab === 'overview' ? gambarOverview() : gambarRentang(S.tab);
        }

        function muat(rentang, kepala) {
            return fetch(URL_DATA + '?rentang=' + rentang + (kepala ? '&kepala=1' : ''), { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' } })
                .then(r => r.json())
                .then(r => {
                    if (!r.ok) throw new Error(r.pesan);
                    S.geser = r.kini - Date.now();
                    if (r.kepala) S.kepala = r.kepala;
                    S.data[rentang] = Object.assign(r.data, { waktu: r.kini, ambil: Date.now() });
                    // jendela zoom tetap; tampilan penuh ikut bergeser
                    gambar();
                });
        }

        const perlu = () => (S.tab === 'overview' ? Object.keys(JUDUL) : [S.tab]).filter(r => !S.data[r] || Date.now() - S.data[r].ambil >= SEGAR);

        function muatPerlu() {
            const gagal = () => { if (!S.kepala) $('sdPesan').textContent = 'Data sensor gagal dimuat. Muat ulang halaman ini.'; };
            perlu().forEach((r, i) => muat(r, i === 0).catch(gagal));
        }

        // ====== LIVE 5 MENIT, PER DETIK ======
        let tabelLive = 0;
        async function putaranLive() {
            const mulai = performance.now(), D = S.data.live;
            let tunggu = 1000;
            if (!document.hidden && D && (S.tab === 'live' || S.tab === 'overview')) {
                try {
                    const r = await fetch(URL_DATA + '?rentang=live&sejak=' + (D.baris.length ? D.baris[0][0] : 0), { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' } }).then(x => x.json());
                    const L = S.data.live, akhir = L.baris.length ? L.baris[0][0] : 0; // bisa sudah diganti muat() selama menunggu
                    L.baris = r.data.baris.filter(b => b[0] > akhir).concat(L.baris).filter(b => b[0] >= r.data.dari);
                    Object.assign(L, { dari: r.data.dari, sampai: r.data.sampai, waktu: r.kini, ambil: Date.now() });
                    S.geser = r.kini - Date.now();
                    if (S.tab === 'live' && $('sdGrafik')) {
                        if (S.jendela && S.jendela[0] < L.dari) S.jendela = null;
                        gambarBesar();
                        $('sdWaktu').textContent = keterangan('live');
                        if (Date.now() - tabelLive >= 5000 && !document.activeElement?.matches('[data-per]')) { gambarTabel(); tabelLive = Date.now(); } // tombol tabel tetap enak diklik
                    } else if (S.tab === 'overview') {
                        gambarMini('live');
                    }
                } catch (e) { tunggu = 5000; }
            }
            setTimeout(putaranLive, Math.max(50, tunggu - (performance.now() - mulai)));
        }

        // tiap 15 detik: jalankan polling yang jatuh tempo, gambar ulang kalau device ini punya data baru
        let sibuk = false;
        setInterval(async () => {
            if (document.hidden || sibuk) return;
            sibuk = true;
            try {
                const r = await fetch(URL_POLL, { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' } }).then(x => x.json());
                const d = (r.device || []).find(x => x.id === DEVICE);
                const lama = S.poll;
                S.poll = d && d.last_poll;
                if (d && lama !== S.poll) await muat(S.tab === 'overview' || S.tab === 'live' ? 'live' : S.tab, true);
                muatPerlu();
            } catch (e) {} finally {
                sibuk = false;
            }
        }, 15000);
        setInterval(gambarKepala, 1000); // Last Scan, Last Up, Last Down berjalan

        // ====== TOMBOL ======
        function bukaTab(t) {
            Object.assign(S, { tab: t, hal: 0, naik: false, jendela: null });
            document.querySelectorAll('.sd-tab button').forEach(b => b.setAttribute('aria-selected', b.dataset.tab === t));
            const u = new URL(location.href);
            u.searchParams.set('tab', t);
            history.replaceState(null, '', u);
            gambar();
            muatPerlu();
        }

        function geserJendela(aksi) {
            const D = S.data[S.tab];
            let [a, b] = S.jendela || [D.dari, D.sampai];
            const l = b - a, tengah = (a + b) / 2;
            if (aksi === 'reset') { S.jendela = null; return gambarBesar(); }
            if (aksi === 'besar') [a, b] = [tengah - l / 4, tengah + l / 4];
            if (aksi === 'kecil') [a, b] = [tengah - l, tengah + l];
            if (aksi === 'mundur') [a, b] = [a - l / 2, b - l / 2];
            if (aksi === 'maju') [a, b] = [a + l / 2, b + l / 2];
            if (aksi === 'awal') [a, b] = [D.dari, D.dari + l];
            if (aksi === 'akhir') [a, b] = [D.sampai - l, D.sampai];
            const lebar = Math.min(b - a, D.sampai - D.dari);
            a = Math.max(D.dari, Math.min(a, D.sampai - lebar));
            S.jendela = lebar >= D.sampai - D.dari ? null : [a, a + lebar];
            gambarBesar();
        }

        $('sd').addEventListener('click', e => {
            const t = e.target.closest('button, [data-buka]');
            if (!t) return;
            const x = t.dataset;
            if (x.tab) bukaTab(x.tab);
            else if (x.buka) bukaTab(x.buka);
            else if (x.nav) geserJendela(x.nav);
            else if (x.hal) { S.hal = +x.hal; gambarTabel(); }
            else if ('urut' in x) { S.naik = !S.naik; S.hal = 0; gambarTabel(); }
            else if (x.semua) {
                S.sembunyi = new Set(x.semua === '1' ? [] : [DOWN, ...KANAL].map(k => k.id));
                document.querySelectorAll('[data-kanal]').forEach(c => c.checked = x.semua === '1');
                gambarBesar();
            }
        });
        $('sd').addEventListener('keydown', e => {
            if ((e.key === 'Enter' || e.key === ' ') && e.target.matches('[data-buka]')) { e.preventDefault(); bukaTab(e.target.dataset.buka); }
        });
        $('sd').addEventListener('change', e => {
            if ('per' in e.target.dataset) {
                // baris teratas yang sedang dilihat tetap tampil
                S.hal = Math.floor(S.hal * S.per / e.target.value);
                S.per = +e.target.value;
                return gambarTabel();
            }
            const id = e.target.dataset.kanal;
            if (id === undefined) return;
            S.sembunyi[e.target.checked ? 'delete' : 'add'](+id);
            gambarBesar();
        });

        gambar();
        muatPerlu();
        putaranLive();
    })();
</script>
