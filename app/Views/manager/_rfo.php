<?php
/**
 * Beranda: "Reason For Outage (RFO)" & "Penyebab gangguan" (tampilan mengikuti dashboard lead.jwi.id).
 * Data dari halaman RFO, lihat RFOModel::dasbor().
 *
 * @var list<array>        $rfo
 * @var array<string, int> $penyebab nama => jumlah bulan ini, terbanyak dulu
 * @var int                $total
 */
$warnaStatus = ['On Progress' => 'is-biru', 'Monitoring' => 'is-ungu', 'Pending' => 'is-oranye', 'Resolved' => 'is-hijau'];

// paling banyak 6 baris: 5 penyebab terbanyak + sisanya digabung
if (count($penyebab) > 6) {
    $sisa     = array_sum(array_slice($penyebab, 5));
    $penyebab = array_slice($penyebab, 0, 5, true);
    $penyebab['Lainnya'] = ($penyebab['Lainnya'] ?? 0) + $sisa;
}
$warna = ['#adcef9', '#74acf5', '#3385f0', '#2f62a8', '#8b7bea', '#94a3b8'];
$persen = static fn (int $n) => $total ? $n / $total * 100 : 0;
?>
<style>
    .gp-grid { display: grid; grid-template-columns: minmax(0, 2.4fr) minmax(0, 1fr); margin-bottom: 24px; overflow: hidden; }
    .gp-kiri { display: flex; flex-direction: column; padding: 28px 24px; min-width: 0; }
    .gp-kanan { padding: 28px 24px; border-left: 1px solid var(--ra-border); background: var(--ra-body); }
    .gp-grid h2 { margin: 0; font-size: 21px; font-weight: 700; line-height: 1.4; color: var(--ra-heading); }
    .gp-ket { margin: 4px 0 0; font-size: 14px; color: var(--ra-muted); }
    .gp-atas { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
    .gp-cari { display: flex; align-items: center; gap: 8px; width: 240px; max-width: 100%; height: 38px; padding: 0 12px; border-radius: 6px; background: var(--ra-hover); color: var(--ra-heading); }
    .gp-cari:focus-within { outline: 2px solid #3385f0; }
    .gp-cari input { flex: 1; min-width: 0; padding: 0 !important; border: 0 !important; outline: 0; box-shadow: none !important; background: transparent !important; font-size: 14px; color: inherit !important; }
    .gp-cari input::placeholder { color: var(--ra-muted); }
    .gp-gulir { overflow-x: auto; }
    .gp-tabel { width: 100%; border-collapse: collapse; font-size: 14px; color: var(--ra-text); }
    .gp-tabel th { padding: 12px 9px; font-weight: 600; text-align: left; white-space: nowrap; color: var(--ra-heading); background: var(--ra-hover); }
    .gp-tabel th:first-child { border-radius: 10px 0 0 10px; }
    .gp-tabel th:last-child { border-radius: 0 10px 10px 0; }
    .gp-tabel td { height: 56px; padding: 8px 9px; border-bottom: 1px solid var(--ra-border); }
    .gp-tabel tbody tr:hover td { background: var(--ra-hover); }
    .gp-nama { display: inline-flex; align-items: center; gap: 12px; font-weight: 500; color: var(--ra-heading); }
    .gp-nama:hover { color: #3385f0; }
    .gp-nama i { flex: none; display: grid; place-items: center; width: 34px; height: 34px; border-radius: 8px; font-size: 20px; color: #3385f0; background: rgba(51, 133, 240, .14); }
    .gp-pil { display: inline-block; padding: 1px 9px; border: 1px solid; border-radius: 12px; font-size: 11.5px; font-weight: 600; line-height: 17px; text-align: center; white-space: nowrap; }
    .gp-status { min-width: 92px; }
    .gp-pil.is-ungu { color: #6b3fb5; background: rgba(107, 63, 181, .12); border-color: rgba(107, 63, 181, .35); }
    .gp-pil.is-biru { color: #1d5fb8; background: rgba(29, 95, 184, .12); border-color: rgba(29, 95, 184, .35); }
    .gp-pil.is-oranye { color: #8f4e00; background: rgba(143, 78, 0, .12); border-color: rgba(143, 78, 0, .35); }
    .gp-pil.is-hijau { color: #066f49; background: rgba(6, 111, 73, .12); border-color: rgba(6, 111, 73, .35); }
    html.dark .gp-pil.is-ungu { color: #c9b2f5; background: rgba(150, 110, 230, .2); }
    html.dark .gp-pil.is-biru { color: #9cc6ff; background: rgba(51, 133, 240, .2); }
    html.dark .gp-pil.is-oranye { color: #ffc78a; background: rgba(230, 145, 50, .2); }
    html.dark .gp-pil.is-hijau { color: #7fe0b8; background: rgba(30, 175, 120, .2); }
    .gp-kosong { padding: 32px 12px; text-align: center; font-size: 14px; color: var(--ra-muted); }
    .gp-kaki { margin-top: auto; display: flex; flex-wrap: wrap; align-items: center; gap: 4px 16px; min-height: 52px; padding: 8px 14px; border-radius: 10px; font-size: 13px; color: var(--ra-heading); background: var(--ra-hover); }
    .gp-alat { display: flex; flex-wrap: wrap; align-items: center; gap: 10px 16px; }
    .gp-batas { width: auto; height: 38px; padding: 0 28px 0 10px !important; border: 1px solid var(--ra-border) !important; border-radius: 6px; font-size: 13px; font-weight: 600; color: var(--ra-heading) !important; background-color: var(--ra-card) !important; cursor: pointer; }
    .gp-kaki button { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; padding: 0 4px; border: 0; background: none; font-size: 13px; font-weight: 600; color: #3385f0; cursor: pointer; }
    html.dark .gp-kaki button { color: #7ab2ff; }
    .gp-kaki button:disabled, html.dark .gp-kaki button:disabled { color: var(--ra-muted); opacity: .7; cursor: default; }
    .gp-kaki button:focus-visible { outline: 2px solid #3385f0; border-radius: 6px; }
    .gp-kaki [data-gp="sebelum"] { margin-left: auto; }
    .gp-grid [hidden] { display: none !important; }
    .gp-donat { position: relative; width: 230px; max-width: 100%; margin: 24px auto; }
    .gp-donat svg { display: block; width: 100%; transform: rotate(-90deg); }
    .gp-donat circle { fill: none; stroke-width: 7; }
    .gp-donat p { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0; font-size: 14px; color: var(--ra-muted); }
    .gp-donat strong { font-size: 32px; font-weight: 700; line-height: 1.3; color: var(--ra-heading); }
    .gp-daftar { margin: 0; padding: 0; list-style: none; }
    .gp-daftar li { display: flex; align-items: center; gap: 12px; min-height: 52px; border-top: 1px solid var(--ra-border); font-size: 14px; color: var(--ra-text); }
    .gp-daftar i { flex: none; width: 7px; height: 24px; border-radius: 4px; }
    .gp-daftar li > span:nth-child(2) { flex: 1; min-width: 0; overflow-wrap: anywhere; }
    .gp-daftar strong { width: 60px; font-weight: 700; color: var(--ra-heading); }
    .gp-kali { min-width: 62px; text-align: right; }
    .gp-kali .gp-pil { color: var(--ra-text); border-color: var(--ra-border); background: var(--ra-hover); }
    .gp-klip { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; line-clamp: 2; overflow: hidden; min-width: 110px; max-width: 340px; overflow-wrap: anywhere; }
    .gp-rapat { white-space: nowrap; }
    /* layar sedang: Waktu Gangguan disembunyikan supaya tabel tetap muat di samping grafik */
    @media (min-width: 1501px) and (max-width: 1750px) {
        .gp-tabel .gp-waktu { display: none; }
        .gp-klip { min-width: 90px; }
    }
    @media (max-width: 1500px) {
        .gp-grid { grid-template-columns: minmax(0, 1fr); }
        .gp-kanan { border-left: 0; border-top: 1px solid var(--ra-border); }
        .gp-tabel .gp-waktu { white-space: normal; min-width: 92px; }
    }
    @media (max-width: 640px) {
        .gp-kiri, .gp-kanan { padding: 18px; }
        .gp-alat, .gp-cari { width: 100%; }
    }
</style>

<div class="db-card gp-grid">
    <section class="gp-kiri" id="gpRfo" aria-labelledby="gpJudul">
        <div class="gp-atas">
            <div>
                <h2 id="gpJudul">Reason For Outage (RFO)</h2>
                <p class="gp-ket">RFO bulan ini dan yang belum selesai</p>
            </div>
            <div class="gp-alat">
                <select class="gp-batas" data-gp="batas" aria-label="Jumlah data per halaman" title="Jumlah data per halaman">
                    <?php foreach ([5, 10, 25, 50, 100] as $n) : ?>
                        <option value="<?= $n ?>" <?= $n === 10 ? 'selected' : '' ?>><?= $n ?></option>
                    <?php endforeach; ?>
                </select>
                <label class="gp-cari">
                    <i class="ti ti-search" aria-hidden="true"></i>
                    <input type="search" placeholder="Cari RFO" aria-label="Cari RFO" autocomplete="off">
                </label>
            </div>
        </div>
        <div class="gp-gulir">
            <table class="gp-tabel">
                <thead>
                    <tr>
                        <th>RFO ID</th>
                        <th>Perusahaan</th>
                        <th>Penyebab</th>
                        <th>Impact</th>
                        <th class="gp-waktu">Waktu Gangguan</th>
                        <th>Durasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rfo as $i => $r) : ?>
                        <tr <?= $i >= 10 ? 'hidden' : '' ?>>
                            <td class="gp-rapat"><a href="<?= site_url('RFO/view/' . $r['id']) ?>" class="gp-nama"><i class="ti ti-file-alert" aria-hidden="true"></i><span><?= esc($r['rfo_id']) ?></span></a></td>
                            <td><?= esc($r['perusahaan']) ?></td>
                            <td><span class="gp-klip" title="<?= esc($r['penyebab'], 'attr') ?>"><?= esc($r['penyebab']) ?></span></td>
                            <td><span class="gp-klip" title="<?= esc($r['impact'], 'attr') ?>"><?= esc($r['impact']) ?></span></td>
                            <td class="gp-rapat gp-waktu"><?= date('d/m/Y H:i', strtotime($r['waktu_gangguan'])) ?></td>
                            <td class="gp-rapat"><?= esc($r['durasi']) ?></td>
                            <td><span class="gp-pil gp-status <?= $warnaStatus[$r['status']] ?? 'is-biru' ?>"><?= esc($r['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="gp-kosong" data-gp="kosong" <?= $rfo ? 'hidden' : '' ?>><?= $rfo ? 'Tidak ada RFO yang cocok.' : 'Belum ada RFO bulan ini.' ?></p>
        <div class="gp-kaki">
            <span data-gp="info" role="status"></span>
            <button type="button" data-gp="semua">Tampilkan semua</button>
            <button type="button" data-gp="sebelum"><i class="ti ti-chevron-left" aria-hidden="true"></i> Sebelumnya</button>
            <button type="button" data-gp="berikut">Berikutnya <i class="ti ti-chevron-right" aria-hidden="true"></i></button>
        </div>
    </section>

    <section class="gp-kanan" aria-labelledby="gpJudulSebab">
        <h2 id="gpJudulSebab">Penyebab gangguan</h2>
        <p class="gp-ket">RFO dalam bulan ini</p>
        <div class="gp-donat">
            <svg viewBox="0 0 200 200" aria-hidden="true">
                <circle cx="100" cy="100" r="92" stroke="var(--ra-border)" <?= $total ? 'stroke-opacity="0"' : '' ?>></circle>
                <?php $mulai = 0; $no = 0; $celah = count($penyebab) > 1 ? 1 : 0; ?>
                <?php foreach ($penyebab as $n) : ?>
                    <circle cx="100" cy="100" r="92" pathLength="100" stroke="<?= $warna[$no++] ?>" stroke-dasharray="<?= round(max($persen($n) - $celah, .4), 2) ?> 100" stroke-dashoffset="<?= round(-$mulai, 2) ?>"></circle>
                    <?php $mulai += $persen($n); ?>
                <?php endforeach; ?>
            </svg>
            <p><strong><?= number_format($total, 0, ',', '.') ?></strong><span>total RFO</span></p>
        </div>
        <?php if ($penyebab) : ?>
            <ul class="gp-daftar">
                <?php $no = 0; ?>
                <?php foreach ($penyebab as $nama => $n) : ?>
                    <li>
                        <i style="background:<?= $warna[$no++] ?>"></i>
                        <span><?= esc((string) $nama) ?></span>
                        <strong><?= number_format($persen($n), 1, ',', '.') ?>%</strong>
                        <span class="gp-kali"><span class="gp-pil"><?= $n ?> kali</span></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p class="gp-kosong">Belum ada RFO bulan ini.</p>
        <?php endif; ?>
    </section>
</div>

<script>
    // Tabel RFO: cari, batas baris per halaman, tampilkan semua
    (function() {
        let perHal = 10;
        const box = document.getElementById('gpRfo');
        const el = nama => box.querySelector('[data-gp="' + nama + '"]');
        const baris = [...box.querySelectorAll('tbody tr')].map(tr => ({
            tr,
            teks: tr.textContent.replace(/\s+/g, ' ').toLowerCase()
        }));
        const cari = box.querySelector('input');
        let hal = 0;
        let semua = false;

        function tampil() {
            const kata = cari.value.trim().toLowerCase();
            const cocok = baris.filter(b => b.teks.includes(kata));
            const akhirHal = Math.max(Math.ceil(cocok.length / perHal) - 1, 0);
            hal = semua ? 0 : Math.min(hal, akhirHal);
            const dari = hal * perHal;
            const sampai = semua ? cocok.length : Math.min(dari + perHal, cocok.length);

            baris.forEach(b => b.tr.hidden = true);
            cocok.slice(dari, sampai).forEach(b => b.tr.hidden = false);
            el('kosong').hidden = cocok.length > 0;
            el('info').textContent = cocok.length ? 'Menampilkan ' + (dari + 1) + '-' + sampai + ' dari ' + cocok.length + ' RFO' : '';
            el('semua').hidden = cocok.length <= perHal;
            el('semua').textContent = semua ? 'Tampilkan per halaman' : 'Tampilkan semua';
            el('sebelum').disabled = semua || hal === 0;
            el('berikut').disabled = semua || hal >= akhirHal;
        }

        cari.addEventListener('input', () => {
            hal = 0;
            tampil();
        });
        el('batas').addEventListener('change', e => {
            perHal = Number(e.target.value);
            semua = false;
            hal = 0;
            tampil();
        });
        el('semua').addEventListener('click', () => {
            semua = !semua;
            hal = 0;
            tampil();
        });
        el('sebelum').addEventListener('click', () => {
            hal--;
            tampil();
        });
        el('berikut').addEventListener('click', () => {
            hal++;
            tampil();
        });
        el('batas').value = perHal; // browser bisa mengingat pilihan lama saat halaman dimuat ulang
        tampil();
    })();
</script>
