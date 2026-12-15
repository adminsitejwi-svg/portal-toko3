<?php
// Laporan NMS (Nms/export): halaman cetak -> tombol "Cetak / Simpan PDF" (dialog print browser).
// Isi laporannya sama dengan tab History Monitoring (Nms/_laporan_ping.php).
// logo perusahaan yang dipilih saat export (sama dengan RFO); tanpa pilihan = logo halaman login (auth/Login)
$kop      = $kop ?? null;
$fileLogo = $kop['logo'] ?? 'Logo/Logo-N2.png';
$logo     = is_file(FCPATH . $fileLogo) ? base_url($fileLogo) : null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
    <title>Laporan NMS - <?= esc($device['hostname']) ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #172033; background: #eef2f7; margin: 0; padding: 25px; }
        .report { max-width: 1100px; margin: auto; background: #fff; padding: 35px; }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 20px; border-bottom: 3px solid #2f6bff; padding-bottom: 18px; }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand img { height: 46px; }
        .brand.is-kop img { height: 64px; max-width: 260px; object-fit: contain; }
        .header.is-kop, .brand.is-kop .brand-teks { border-color: var(--kop); }
        .brand.is-kop .brand-teks { color: var(--kop); font-size: 19px; }
        .brand-teks { font-size: 22px; font-weight: 800; color: #1d4ed8; letter-spacing: .5px; }
        .subtitle { font-size: 11px; color: #64748b; margin-top: 4px; letter-spacing: 1px; }
        h1 { font-size: 22px; margin: 25px 0 5px; }
        h2 { font-size: 15px; margin: 0 0 12px; }
        .meta { color: #64748b; font-size: 12px; }
        .footer { border-top: 1px solid #e2e8f0; margin-top: 28px; padding-top: 12px; color: #64748b; font-size: 11px; display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
        .actions { text-align: right; margin-bottom: 18px; }
        button { border: 0; background: #2f6bff; color: #fff; padding: 11px 18px; border-radius: 6px; cursor: pointer; font-weight: 700; }
        body.cetak { padding: 0; }
        body.cetak .actions { display: none; }
        body.cetak h1 { margin-top: 12px; }
        body.cetak .isi { margin-top: 12px !important; }
        body.cetak .header { padding-bottom: 12px; }
        body.cetak .footer { margin-top: 10px; padding-top: 6px; }
        body.cetak .report { width: 281mm; max-width: none; padding: 0; }
        @media print {
            @page { size: A4 landscape; margin: 8mm; }
            body { background: #fff; padding: 0; }
            .report { max-width: none; padding: 0; }
            .actions { display: none; }
        }
        @media screen and (max-width: 700px) {
            body:not(.cetak) { padding: 10px; }
            body:not(.cetak) .report { padding: 18px; }
            .header { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>

<body>
    <div class="report">
        <div class="actions"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button></div>

        <div class="header <?= $kop ? 'is-kop' : '' ?>" <?= $kop ? 'style="--kop:' . esc($kop['warna'], 'attr') . '"' : '' ?>>
            <div class="brand <?= $kop ? 'is-kop' : '' ?>">
                <?php if ($logo) : ?><img id="logoKop" src="<?= $logo ?>" alt="Logo <?= esc($kop['nama'] ?? 'Network Operasional') ?>"><?php endif; ?>
                <div>
                    <div class="brand-teks"><?= esc($kop['nama'] ?? 'NMS · JWI Group') ?></div>
                    <div class="subtitle">NETWORK MANAGEMENT SYSTEM</div>
                </div>
            </div>
            <div style="text-align:right;font-size:12px;color:#64748b">
                <strong>NETWORK PERFORMANCE REPORT</strong><br>
                Dibuat: <?= esc($dibuat) ?><?= $oleh !== '' ? '<br>Oleh: ' . esc($oleh) : '' ?>
            </div>
        </div>

        <h1>Laporan Monitoring Jaringan</h1>
        <div class="meta">Laporan performa perangkat berdasarkan data polling NMS (ping ICMP, SNMP &amp; traffic interface).</div>

        <div class="isi" style="margin-top:22px"><?= view('Nms/_laporan_ping') ?></div>

        <div class="footer">
            <span>NMS · <?= esc($kop['nama'] ?? 'Sistem Operasional JWI Group') ?></span>
            <span>Confidential - Internal Network Report</span>
        </div>
    </div>

    <?php if ($kop && $logo) : ?>
    <script>
        // file logo punya banyak ruang kosong: dipotong di browser agar logo tampil besar (kalau gagal, logo asli tetap dipakai)
        (function () {
            const img = document.getElementById('logoKop');
            function potong() {
                try {
                    const k = Math.min(1, 1000 / img.naturalWidth);
                    const w = Math.round(img.naturalWidth * k), h = Math.round(img.naturalHeight * k);
                    const c = document.createElement('canvas');
                    c.width = w;
                    c.height = h;
                    const x = c.getContext('2d');
                    x.drawImage(img, 0, 0, w, h);
                    const p = x.getImageData(0, 0, w, h).data;
                    let kiri = w, atas = h, kanan = -1, bawah = -1;
                    for (let i = 0; i < w * h; i++) {
                        const a = i * 4;
                        if (p[a + 3] < 16 || (p[a] > 245 && p[a + 1] > 245 && p[a + 2] > 245)) continue; // transparan / putih
                        const px = i % w, py = (i - px) / w;
                        if (px < kiri) kiri = px;
                        if (px > kanan) kanan = px;
                        if (py < atas) atas = py;
                        if (py > bawah) bawah = py;
                    }
                    if (kanan < kiri || bawah < atas) return;
                    const lw = kanan - kiri + 1, lh = bawah - atas + 1;
                    const o = document.createElement('canvas');
                    o.width = lw;
                    o.height = lh;
                    o.getContext('2d').drawImage(c, kiri, atas, lw, lh, 0, 0, lw, lh);
                    img.src = o.toDataURL('image/png');
                } catch (e) { /* logo asli */ }
            }
            if (img.complete && img.naturalWidth) potong();
            else img.addEventListener('load', potong, { once: true });
        })();
    </script>
    <?php endif; ?>

    <script>
        const D = <?= json_encode($laporan, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
        LaporanPing.isi(D);

        // grafik digambar ulang selebar kertas saat dicetak (body.cetak = lebar isi A4 landscape)
        function siapCetak(ya) {
            document.body.classList.toggle('cetak', ya);
            LaporanPing.gambar();
        }
        window.addEventListener('beforeprint', () => siapCetak(true));
        window.addEventListener('afterprint', () => siapCetak(false));
    </script>
</body>

</html>
