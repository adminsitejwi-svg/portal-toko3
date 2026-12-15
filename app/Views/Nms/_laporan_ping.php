<?php
// Laporan Ping gaya PRTG ("Report for Ping"), dipakai tab History Monitoring (Nms/index) dan Export PDF (Nms/export).
// Data dari App\Libraries\LaporanPing lewat LaporanPing.isi(data) di JavaScript.
?>
<style>
    .lp {
        --lp-bg: #fff; --lp-kop: #ccc; --lp-garis: #8c8c8c; --lp-a: #f1f1f1; --lp-b: #f8f8f8; --lp-teks: #111; --lp-redup: #777;
        --lp-navy: #00225a; --lp-plot: #fcfcfc; --lp-grid: #e4e4e4; --lp-bingkai: #111;
        --lp-down: #d71920; --lp-ping: #5bc4bf; --lp-min: #00225a; --lp-maks: #f06eaa; --lp-loss: #78733c;
        position: relative; background: var(--lp-bg); color: var(--lp-teks); min-width: 0;
        font-family: 'Open Sans', 'Segoe UI', Tahoma, sans-serif; font-size: 12px; line-height: 1.35;
        -webkit-print-color-adjust: exact; print-color-adjust: exact;
    }
    .dark .lp {
        --lp-bg: transparent; --lp-kop: #2b3a56; --lp-garis: #3d4d6b; --lp-a: #17233a; --lp-b: #1a2740; --lp-teks: #e6ebf4; --lp-redup: #a3b0c6;
        --lp-navy: #9cc0ff; --lp-plot: #0c1524; --lp-grid: #223049; --lp-bingkai: #8494b0; --lp-min: #7aa5ff; --lp-loss: #b5ad5c;
    }
    .lp h2 { margin: 0 0 12px; font-size: 15px; font-weight: 400; color: var(--lp-navy); }
    .lp h2.lp-sub { margin: 18px 0 12px; text-transform: uppercase; }
    .lp-gulir { overflow-x: auto; }
    .lp table { width: 100%; border-collapse: collapse; }
    .lp th, .lp td { padding: 3px 4px; border: 1px solid var(--lp-garis); text-align: left; font-weight: 400; vertical-align: middle; }
    .lp th { background: var(--lp-kop); }
    .lp tbody tr { background: var(--lp-a); break-inside: avoid; }
    .lp tbody tr:nth-child(even) { background: var(--lp-b); }
    .lp-kop { font-size: 11px; min-width: 620px; }
    .lp-kop td:first-child { width: 120px; }
    .lp-kop .is-angka { text-align: right; border-right: 0; white-space: nowrap; }
    .lp-kop .is-lama { border-left: 0; color: var(--lp-redup); }
    .lp-kop i { display: inline-block; width: 7px; height: 11px; margin-left: 2px; vertical-align: -1px; background: #00b81b; }
    .lp-kop i.is-buruk { background: var(--lp-down); }
    .lp-judul { margin: 18px 0 6px; text-align: center; line-height: 1.45; overflow-wrap: anywhere; }
    .lp-grafik { position: relative; }
    .lp-grafik svg { display: block; width: 100%; height: auto; }
    .lp-grafik text { fill: var(--lp-teks); }
    .lp-catat { display: flex; justify-content: space-between; gap: 12px; padding: 4px 6px; color: var(--lp-redup); }
    .lp-ket { display: flex; flex-wrap: wrap; gap: 5px 16px; margin: 2px 0 26px; font-size: 11px; }
    .lp-ket span { display: inline-flex; align-items: center; gap: 4px; }
    .lp-ket i { width: 11px; height: 11px; }
    .lp-ket em { margin-left: 10px; font-style: normal; color: var(--lp-redup); }
    .lp-data { min-width: 680px; table-layout: fixed; }
    .lp-data th:first-child, .lp-data td:first-child { width: 34%; }
    .lp-data + .lp-data { margin-top: 7px; }
    .lp-data tr.is-down { background: #ffd9d9 !important; }
    .dark .lp-data tr.is-down { background: #4a1f2b !important; }
    .lp-status { min-width: 560px; }
    .lp-status td:first-child { width: 16%; }
    .lp-status i { display: inline-block; width: 8px; height: 14px; margin: 0 4px 0 2px; vertical-align: -3px; }
    .lp-status .lp-lama { display: inline-grid; grid-template-columns: 290px 100px auto; align-items: center; }
    .lp-status u { display: block; height: 14px; }
    .lp-status small { font-size: inherit; color: var(--lp-redup); }
    .lp-kosong { padding: 40px 10px; text-align: center; color: var(--lp-redup); }
    .lp-tip { position: absolute; z-index: 5; pointer-events: none; padding: 7px 10px; border: 1px solid var(--lp-garis); background: var(--lp-b); color: var(--lp-teks); font-size: 11.5px; white-space: nowrap; box-shadow: 0 4px 14px rgba(0, 0, 0, .18); }
    .lp-tip i { display: inline-block; width: 9px; height: 9px; margin-right: 5px; }
    .lp [hidden] { display: none; }
    /* body.cetak dipasang sesaat sebelum mencetak (Nms/export): halaman 1 = kepala laporan, grafik & keterangan warna,
       tabel mulai di halaman 2. Aturannya di sini (bukan @media print) supaya tinggi grafik bisa diukur lebih dulu. */
    .cetak .lp-gulir { overflow: visible; }
    .cetak .lp-kop, .cetak .lp-data, .cetak .lp-status { min-width: 0; font-size: 9.5px; }
    .cetak .lp-kop td { padding: .5px 4px; }
    .cetak .lp-data th, .cetak .lp-data td, .cetak .lp-status th, .cetak .lp-status td { padding: 1.5px 4px; }
    .cetak .lp-judul { margin: 6px 0 2px; line-height: 1.25; }
    .cetak .lp-catat { padding: 1px 6px; }
    .cetak .lp h2.lp-sub { margin-top: 12px; }
    .cetak .lp-ket { margin-bottom: 0; font-size: 12px; }
    .cetak .lp h2 { margin-bottom: 5px; }
    @media print {
        .lp-atas { break-inside: avoid; }
        .lp [data-tabel] { break-before: page; }
        .lp-tip { display: none; }
        .lp h2 { break-after: avoid; }
        .lp thead { display: table-header-group; }
    }
</style>

<div class="lp" id="lp"><div class="lp-kosong">Memuat data...</div></div>

<script>
    const LaporanPing = (function() {
        const wadah = document.getElementById('lp');
        const aman = s => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        const angka = (v, d) => Number(v).toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d });
        // [nama, satuan, warna, kolom baris data, sumbu kanan]
        const SERI = [
            ['Downtime', '%', 'var(--lp-down)', 6, true],
            ['Ping Time', 'msec', 'var(--lp-ping)', 2, false],
            ['Minimum', 'msec', 'var(--lp-min)', 3, false],
            ['Maximum', 'msec', 'var(--lp-maks)', 4, false],
            ['Packet Loss', '%', 'var(--lp-loss)', 5, true]
        ];
        const STATUS = { Up: '#b4cc38', Down: '#d71920', Unknown: '#808282' };
        let D = null, lebar = 0;

        // waktu server (WIB), tidak tergantung zona waktu komputer
        const w = t => new Date((t + D.zona) * 1000).toISOString();
        const tgl = t => w(t).slice(0, 10).split('-').reverse().join('/');
        const jam = (t, detik) => w(t).slice(11, detik ? 19 : 16).replace(/:/g, '.');
        const tglJam = t => tgl(t) + ' ' + jam(t, true);
        const nilai = (v, sat) => v === null ? '' : (v > 0 && v < 1 ? '<1' : angka(v, 0)) + ' ' + sat;
        const persen = v => v === null ? '-' : angka(v, v > 0 && v < 100 ? 2 : 0) + ' %';

        function lama(s, spasi) {
            const b = [[Math.floor(s / 86400), 'd'], [Math.floor(s / 3600) % 24, 'h'], [Math.floor(s / 60) % 60, 'm'], [s % 60, 's']];
            let i = b.findIndex(x => x[0] > 0);
            if (i < 0) i = 3;
            return b.slice(i, spasi ? i + 2 : 4).filter((x, k) => !spasi || !k || x[0] > 0).map(x => spasi ? x[0] + ' ' + x[1] : x[0] + x[1]).join(spasi ? ' ' : '');
        }
        const rata = () => { const b = D.bucket; return b >= 86400 ? b / 86400 + ' d' : b >= 3600 ? b / 3600 + ' h' : b >= 60 ? b / 60 + ' m' : b + ' s'; };

        // ====== GRAFIK ======
        function tandaY(maks, jumlah, cadangan) {
            if (!(maks > 0)) maks = cadangan;
            const kasar = maks / jumlah, p = 10 ** Math.floor(Math.log10(kasar));
            const langkah = [1, 2, 5, 10].map(x => x * p).find(x => x >= kasar * .999);
            const hasil = [];
            for (let i = 0; i * langkah <= maks * 1.001; i++) hasil.push(i * langkah);
            return { atas: maks * 1.05, hasil, des: Math.max(0, Math.ceil(-Math.log10(langkah) - 1e-9)) };
        }

        function svg(lw, f, h) {
            const n = v => v.toFixed(1);
            const B = D.baris, maks = kn => Math.max(0, ...SERI.filter(s => s[4] === kn).flatMap(s => B.map(r => r[s[3]] ?? 0)));
            const jml = Math.max(3, Math.min(6, Math.round(h / (f * 4))));
            const kiri = tandaY(maks(false), jml, 1), kanan = tandaY(maks(true), jml, 100);
            kanan.des = Math.max(kanan.des, 2);
            const panjang = s => Math.max(...s.hasil.map(v => angka(v, s.des).length)) * f * .56;
            const L = panjang(kiri) + f * 2.6 + 8, R = panjang(kanan) + f * 2.4 + 8, T = 4;

            const hari = D.bucket >= 86400, campur = !hari && D.sampai - D.dari > 100000, dtk = D.bucket < 60;
            const tulisX = t => hari ? tgl(t - 1).slice(0, 5) : (campur ? tgl(t).slice(0, 5) + ' ' : '') + jam(t, dtk); // per hari: tanggal datanya
            const bawah = Math.max(0, ...B.map(r => tulisX(r[1]).length)) * f * .56 + 14;
            const pw = lw - L - R, ph = h - T - bawah, nol = T + ph * .976;
            // titik diletakkan di akhir rentangnya, seperti PRTG
            const x = i => L + (B.length > 1 ? i / (B.length - 1) : .5) * pw;
            const y = (v, kn) => nol - v / (kn ? kanan : kiri).atas * (nol - T);

            let o = `<rect x="${n(L)}" y="${T}" width="${n(pw)}" height="${n(ph)}" fill="var(--lp-plot)"/>`;
            const loncat = Math.max(1, Math.ceil(B.length * f * 1.5 / pw));
            B.forEach((r, i) => {
                if ((B.length - 1 - i) % loncat) return;
                o += `<path d="M${n(x(i))} ${T}v${n(ph)}" stroke="var(--lp-grid)"/><path d="M${n(x(i))} ${n(T + ph)}v5" stroke="var(--lp-bingkai)"/><text transform="translate(${n(x(i) + f * .36)} ${n(T + ph + 9)}) rotate(-90)" text-anchor="end">${tulisX(r[1])}</text>`;
            });
            kiri.hasil.forEach(v => o += `<path d="M${n(L)} ${n(y(v))}h${n(pw)}" stroke="var(--lp-grid)"/><path d="M${n(L - 5)} ${n(y(v))}h5" stroke="var(--lp-bingkai)"/><text x="${n(L - 9)}" y="${n(y(v) + f * .36)}" text-anchor="end">${angka(v, kiri.des)}</text>`);
            kanan.hasil.forEach(v => o += `<path d="M${n(L + pw)} ${n(y(v, true))}h5" stroke="var(--lp-bingkai)"/><text x="${n(L + pw + 9)}" y="${n(y(v, true) + f * .36)}">${angka(v, kanan.des)}</text>`);
            o += `<text transform="translate(${n(f)} ${n(T + ph / 2)}) rotate(-90)" text-anchor="middle">msec</text><text transform="translate(${n(lw - 3)} ${n(T + ph / 2)}) rotate(-90)" text-anchor="middle">%</text>`;

            const tebal = Math.max(1.3, f / 11);
            let titik = '', tulisan = '';
            const garis = s => {
                const p = [];
                let atas = null, rendah = null;
                B.forEach((r, i) => {
                    const v = r[s[3]];
                    if (v === null) return; // waktu tanpa data disambung ke titik berikutnya
                    const q = [x(i), y(v, s[4]), v];
                    p.push(q);
                    if (!atas || v > atas[2]) atas = q;
                    if (!rendah || v < rendah[2]) rendah = q;
                });
                if (!p.length) return;
                const d = 'M' + p.map(q => n(q[0]) + ' ' + n(q[1])).join('L');
                if (s[3] === 2) {
                    o += `<path d="${d}L${n(p[p.length - 1][0])} ${n(nol)}L${n(p[0][0])} ${n(nol)}Z" fill="${s[2]}" opacity=".25"/><path d="M${n(p[0][0])} ${n(nol)}V${n(p[0][1])}" stroke="${s[2]}" stroke-width="${tebal}"/>`;
                    const tulis = (awal, q, py) => {
                        const isi = awal + angka(q[2], q[2] < 10 ? 2 : q[2] < 100 ? 1 : 0) + ' msec', l = isi.length * f * .54 + 8;
                        const px = Math.min(L + pw - l / 2 - 2, Math.max(L + l / 2 + 2, q[0]));
                        py = Math.min(T + ph - 5, Math.max(T + f + 2, py));
                        return `<rect x="${n(px - l / 2)}" y="${n(py - f)}" width="${n(l)}" height="${n(f * 1.35)}" fill="var(--lp-plot)" opacity=".72"/><text x="${n(px)}" y="${n(py)}" text-anchor="middle">${isi}</text>`;
                    };
                    tulisan = (rendah[2] < atas[2] ? tulis('Min: ', rendah, rendah[1] + f * 1.5) : '') + tulis('Max: ', atas, atas[1] - f * .7);
                }
                if (p.length > 1) o += `<path d="${d}" fill="none" stroke="${s[2]}" stroke-width="${n(tebal)}" stroke-linejoin="round"/>`;
                titik += [atas, rendah].map(q => `<circle cx="${n(q[0])}" cy="${n(q[1])}" r="${n(Math.max(2.5, f * .24))}" fill="${s[2]}"/>`).join('');
            };
            [1, 3, 2, 4].forEach(i => garis(SERI[i]));
            o += `<path d="M${n(L)} ${n(nol)}h${n(pw)}" stroke="var(--lp-down)" stroke-width="${n(tebal)}"/>`;
            garis(SERI[0]);
            o += `<rect x="${n(L)}" y="${T}" width="${n(pw)}" height="${n(ph)}" fill="none" stroke="var(--lp-bingkai)" stroke-width="1.6"/>`;
            if (!D.nilai) o += `<text x="${n(L + pw / 2)}" y="${n(T + ph / 2)}" text-anchor="middle">No data</text>`;
            return { isi: `<svg viewBox="0 0 ${lw} ${n(h)}" font-size="${n(f)}" role="img" aria-label="Grafik ping">${o}${titik}${tulisan}<path class="lp-tanda" d="" stroke="var(--lp-redup)" stroke-dasharray="3 3"/></svg>`, L, pw, T, ph, f };
        }

        const TINGGI_KERTAS = 194 / 25.4 * 96 - 6; // isi A4 landscape (210 mm - margin 2 x 8 mm, lihat @page di Nms/export) dalam px, dikurangi sedikit agar tidak terdorong ke halaman 2
        let ukuran = null;

        function gambar() {
            const g = wadah.querySelector('.lp-grafik');
            if (!D || !g) return;
            const gbr = g.querySelector('.lp-svg'), cetak = document.body.classList.contains('cetak');
            lebar = Math.max(300, g.clientWidth);
            const f = cetak ? lebar / 64 : Math.max(11, Math.min(22, lebar / 80));
            wadah.querySelector('.lp-judul').style.fontSize = Math.max(14, f * 1.05) + 'px';
            wadah.querySelector('.lp-catat').style.fontSize = Math.max(10, f * .72) + 'px';
            let h = Math.max(260, Math.min(640, lebar * .29));
            if (cetak) { // grafik mengisi sisa halaman pertama sampai keterangan warna
                gbr.innerHTML = '';
                h = Math.max(220, TINGGI_KERTAS - (wadah.querySelector('.lp-ket').getBoundingClientRect().bottom + window.scrollY));
            }
            ukuran = svg(lebar, f, h);
            gbr.innerHTML = ukuran.isi;
            g.querySelector('.lp-tip').hidden = true;
        }

        // nilai saat grafik ditunjuk kursor / disentuh
        function tunjuk(e) {
            const g = e.target.closest('.lp-svg');
            const tip = wadah.querySelector('.lp-tip'), tanda = wadah.querySelector('.lp-tanda');
            if (!tip || !tanda) return;
            if (!g || !ukuran || !D.baris.length) {
                tip.hidden = true;
                tanda.setAttribute('d', '');
                return;
            }
            const k = g.getBoundingClientRect(), px = (e.clientX - k.left) / k.width * lebar, N = D.baris.length;
            const i = Math.max(0, Math.min(N - 1, Math.round((px - ukuran.L) / ukuran.pw * (N - 1)))), r = D.baris[i];
            const gx = ukuran.L + (N > 1 ? i / (N - 1) : .5) * ukuran.pw;
            tanda.setAttribute('d', `M${gx.toFixed(1)} ${ukuran.T}v${ukuran.ph.toFixed(1)}`);
            tip.innerHTML = `<b>${rentang(r)}</b>` + SERI.map(s => `<div><i style="background:${s[2]}"></i>${s[0]}: ${r[s[3]] === null ? '-' : angka(r[s[3]], 2) + ' ' + s[1]}</div>`).join('');
            tip.hidden = false;
            const kiri = gx / lebar * k.width;
            tip.style.left = Math.max(0, kiri + 14 + tip.offsetWidth > k.width ? kiri - 14 - tip.offsetWidth : kiri + 14) + 'px';
            tip.style.top = '24px';
        }
        wadah.addEventListener('pointermove', tunjuk);
        wadah.addEventListener('pointerleave', tunjuk);

        // ====== TABEL ======
        const rentang = r => tglJam(r[0]) + ' – ' + (tgl(r[1]) === tgl(r[0]) || D.bucket < 86400 ? jam(r[1], true) : tglJam(r[1]));
        const sel = v => `<td>${nilai(v[0], 'msec')}</td><td>${nilai(v[1], 'msec')}</td><td>${nilai(v[2], 'msec')}</td><td>${nilai(v[3], '%')}</td><td>${nilai(v[4], '%')}</td><td>${nilai(v[5], '%')}</td>`;

        function kepala() {
            const kotak = (label, [p, n], isi, buruk) => `<td>${label}</td><td class="is-angka">${persen(p)}<i${buruk && p > 0 ? ' class="is-buruk"' : ''}></i></td><td class="is-lama">[${isi(n)}]</td>`;
            const angkaN = n => angka(n, 0);
            return `<table class="lp-kop"><tbody>
                <tr><td>Report Time Span:</td><td colspan="6">${tglJam(D.dari)} - ${tglJam(D.sampai)}</td></tr>
                <tr><td>Sensor Type:</td><td colspan="6">${aman(D.tipe)}</td></tr>
                <tr><td>Probe, Group, Device:</td><td colspan="6">${aman(D.jalur)}</td></tr>
                ${D.interface ? `<tr><td>Interface:</td><td colspan="6">${aman(D.interface)}</td></tr>` : ''}
                <tr><td>Uptime Stats:</td>${kotak('Up:', D.up, s => lama(s))}${kotak('Down:', D.down, s => lama(s), true)}</tr>
                <tr><td>Request Stats:</td>${kotak('Good:', D.good, angkaN)}${kotak('Failed:', D.failed, angkaN, true)}</tr>
                <tr><td>Average (Ping Time):</td><td colspan="6">${nilai(D.rata, 'msec') || '-'}</td></tr>
            </tbody></table>`;
        }

        function tabel() {
            const kop = '<thead><tr><th>Date Time</th><th>Ping Time</th><th>Minimum</th><th>Maximum</th><th>Packet Loss</th><th>Downtime</th><th>Coverage</th></tr></thead>';
            const total = D.status.reduce((a, s) => a + s[2] - s[1], 0) || 1;
            return `<div class="lp-gulir">
                    <table class="lp-data">${kop}<tbody><tr><td><b>Averages (of ${D.nilai} values)</b></td>${sel(D.rerata)}</tr></tbody></table>
                    <table class="lp-data">${kop}<tbody>${D.baris.map(r => `<tr${r[6] >= 100 ? ' class="is-down"' : ''}><td>${rentang(r)}</td>${sel(r.slice(2))}</tr>`).join('')}</tbody></table>
                </div>
                <h2 class="lp-sub">Sensor Status History</h2>
                <div class="lp-gulir"><table class="lp-status"><thead><tr><th>Status</th><th>Date Time</th></tr></thead><tbody>
                    ${D.status.map(([s, a, b]) => `<tr><td><i style="background:${STATUS[s]}"></i>${s}</td><td><span class="lp-lama">${tglJam(a)} – ${tglJam(b)}<u style="width:${((b - a) / total * 90).toFixed(1)}px;background:${STATUS[s]}"></u><small>(=${lama(b - a, true)})</small></span></td></tr>`).join('') || '<tr><td colspan="2">Belum ada data pada rentang ini.</td></tr>'}
                </tbody></table></div>
                ${D.nStatus > D.status.length ? `<p style="margin:6px 0 0;color:var(--lp-redup)">Menampilkan ${D.status.length} perubahan status terakhir dari ${D.nStatus}.</p>` : ''}`;
        }

        const catatan = () => `${tglJam(D.waktu)} - ${rata()} Average - ID ${D.id}`;

        /** hanyaGrafik = kepala & grafik saja yang diperbarui (periode per detik), tabel dibiarkan. */
        function isi(data, hanyaGrafik) {
            D = data;
            if (!wadah.querySelector('.lp-atas')) {
                hanyaGrafik = false;
                wadah.innerHTML = `<div class="lp-atas"><h2>Report for Ping</h2><div class="lp-gulir" data-kepala></div>
                    <div class="lp-judul"></div>
                    <div class="lp-grafik"><div class="lp-svg"></div><div class="lp-tip" hidden></div></div>
                    <div class="lp-catat"><span>Portal NOC</span><span data-catat></span></div>
                    <div class="lp-ket">${SERI.map(s => `<span><i style="background:${s[2]}"></i>${s[0]}<em>(${s[1]})</em></span>`).join('')}</div></div>
                    <div data-tabel></div>`;
            }
            wadah.querySelector('[data-kepala]').innerHTML = kepala();
            wadah.querySelector('.lp-judul').innerHTML = `Sensor: Ping<br>${aman(D.judul)}`;
            wadah.querySelector('[data-catat]').textContent = catatan();
            gambar();
            if (!hanyaGrafik) wadah.querySelector('[data-tabel]').innerHTML = tabel();
        }

        function kosong(teks) {
            D = null;
            wadah.innerHTML = `<div class="lp-kosong">${aman(teks)}</div>`;
        }

        new ResizeObserver(() => {
            const g = wadah.querySelector('.lp-grafik');
            if (g && g.clientWidth && Math.max(300, g.clientWidth) !== lebar) gambar();
        }).observe(wadah);

        return { isi, kosong, gambar };
    })();
</script>
