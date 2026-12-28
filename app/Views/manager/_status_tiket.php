<?php
/**
 * Beranda: "Status Maintenance Report" (tampilan mengikuti dashboard lead.jwi.id).
 * Data dari MaintenanceReportModel::statusPerBulan().
 *
 * @var array<string, array<string, int>> $status bulan ('2026-12') => [status => jumlah]
 */
// status => warna
$tampil = [
    'Resolved'    => '#1f9d6b',
    'On Progress' => '#3b82e0',
    'Pending'     => '#e5943a',
    'Monitoring'  => '#8b6be0',
];
$kini = (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m');
?>
<style>
    .st-kartu { padding: 28px 24px; margin-bottom: 24px; }
    .st-kartu h2 { margin: 0; font-size: 21px; font-weight: 700; line-height: 1.4; color: var(--ra-heading); }
    .st-atas { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
    .st-bulan { width: 160px; height: 38px; padding: 0 6px 0 10px !important; border: 1px solid var(--ra-border) !important; border-radius: 6px; font-size: 13px; font-weight: 600; color: var(--ra-heading) !important; background-color: var(--ra-card) !important; cursor: pointer; }
    .st-bar { display: flex; gap: 2px; height: 9px; margin: 20px 0 14px; border-radius: 5px; overflow: hidden; background: var(--ra-border); }
    .st-bar.ada { background: none; }
    .st-bar span { flex: 1 1 0; min-width: 6px; }
    .st-ket { display: flex; flex-wrap: wrap; gap: 8px 20px; margin: 0; padding: 0; list-style: none; font-size: 14px; color: var(--ra-text); }
    .st-ket li { display: flex; align-items: center; gap: 7px; }
    .st-ket i { width: 11px; height: 11px; border-radius: 3px; }
    .st-ket strong { font-weight: 700; color: var(--ra-heading); }
    .st-tip { position: fixed; z-index: 9999; padding: 7px 11px; border-radius: 7px; font-size: 13px; white-space: nowrap; color: #fff; background: #1b2126; box-shadow: 0 4px 14px rgba(0, 0, 0, .3); pointer-events: none; }
    .st-tip[hidden] { display: none; }
</style>

<section class="db-card st-kartu" id="stTiket" aria-labelledby="stJudul">
    <div class="st-atas">
        <h2 id="stJudul">Status Maintenance Report</h2>
        <select class="st-bulan" aria-label="Pilih bulan dan tahun" title="Pilih bulan dan tahun">
            <option value="">Semua data</option>
        </select>
    </div>
    <div class="st-bar" aria-hidden="true"></div>
    <ul class="st-ket">
        <?php foreach ($tampil as $k => $warna) : ?>
            <li><i style="background:<?= $warna ?>"></i><?= $k ?> <strong data-status="<?= $k ?>">0</strong></li>
        <?php endforeach; ?>
    </ul>
    <div class="st-tip" hidden></div>
</section>

<script>
    // Status Maintenance Report: pilih bulan & tahun, keterangan mengikuti kursor saat bar disorot
    (function() {
        const DATA = <?= json_encode((object) $status, JSON_HEX_TAG) ?>;
        const WARNA = <?= json_encode($tampil) ?>;
        const box = document.getElementById('stTiket');
        const bar = box.querySelector('.st-bar');
        const tip = box.querySelector('.st-tip');
        const bulan = box.querySelector('.st-bulan');

        // bulan sekarang + semua bulan yang punya report, terbaru dulu
        [...new Set(['<?= $kini ?>', ...Object.keys(DATA)])].filter(Boolean).sort().reverse().forEach(k => {
            const [tahun, bln] = k.split('-').map(Number);
            bulan.add(new Option(new Date(tahun, bln - 1, 1).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }), k));
        });

        function tampil() {
            const isi = bulan.value ? [DATA[bulan.value] || {}] : Object.values(DATA);
            bar.replaceChildren();
            Object.entries(WARNA).forEach(([status, warna]) => {
                const n = isi.reduce((j, b) => j + (b[status] || 0), 0);
                const teks = n.toLocaleString('id-ID');
                box.querySelector('[data-status="' + status + '"]').textContent = teks;
                if (!n) return;
                const s = document.createElement('span');
                s.style.cssText = 'flex-grow:' + n + ';background:' + warna;
                s.dataset.tip = status + ': ' + teks + ' report';
                bar.append(s);
            });
            bar.classList.toggle('ada', bar.childElementCount > 0);
        }
        bulan.addEventListener('change', tampil);
        tampil();

        document.body.append(tip); // di luar kartu supaya posisinya mengikuti layar
        bar.addEventListener('pointermove', e => {
            const teks = e.target.dataset.tip;
            tip.hidden = !teks;
            if (!teks) return;
            tip.textContent = teks;
            tip.style.left = Math.min(e.clientX + 12, innerWidth - tip.offsetWidth - 8) + 'px';
            tip.style.top = Math.max(e.clientY - tip.offsetHeight - 10, 8) + 'px';
        });
        bar.addEventListener('pointerleave', () => tip.hidden = true);
    })();
</script>
