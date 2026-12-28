<?php
/**
 * Beranda: "Status Maintenance Report" bulan ini (tampilan mengikuti dashboard lead.jwi.id).
 * Data dari MaintenanceReportModel::statusBulanIni().
 *
 * @var array<string, int> $status status => jumlah
 */
// status => warna
$tampil = [
    'Resolved'    => '#1f9d6b',
    'On Progress' => '#3b82e0',
    'Pending'     => '#e5943a',
    'Monitoring'  => '#8b6be0',
];
$total = array_sum(array_intersect_key($status, $tampil));
?>
<style>
    .st-kartu { padding: 28px 24px; margin-bottom: 24px; }
    .st-kartu h2 { margin: 0; font-size: 21px; font-weight: 700; line-height: 1.4; color: var(--ra-heading); }
    .st-kartu > p { margin: 4px 0 0; font-size: 14px; color: var(--ra-muted); }
    .st-bar { display: flex; gap: 2px; height: 9px; margin: 24px 0 14px; border-radius: 5px; overflow: hidden; background: var(--ra-border); }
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
    <h2 id="stJudul">Status Maintenance Report</h2>
    <p>Pembagian <?= number_format($total, 0, ',', '.') ?> report bulan ini</p>
    <div class="st-bar <?= $total ? 'ada' : '' ?>" aria-hidden="true">
        <?php foreach ($tampil as $k => $warna) : ?>
            <?php if ($status[$k]) : ?>
                <span style="flex-grow:<?= $status[$k] ?>;background:<?= $warna ?>" data-tip="<?= $k ?>: <?= number_format($status[$k], 0, ',', '.') ?> report"></span>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <ul class="st-ket">
        <?php foreach ($tampil as $k => $warna) : ?>
            <li><i style="background:<?= $warna ?>"></i><?= $k ?> <strong><?= number_format($status[$k], 0, ',', '.') ?></strong></li>
        <?php endforeach; ?>
    </ul>
    <div class="st-tip" hidden></div>
</section>

<script>
    // Status Maintenance Report: keterangan mengikuti kursor saat bar disorot
    (function() {
        const bar = document.querySelector('#stTiket .st-bar');
        const tip = document.querySelector('#stTiket .st-tip');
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
