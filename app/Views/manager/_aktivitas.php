<?php
/**
 * Beranda: "Aktivitas terbaru" dari Shift Handover (Daily Report), tampilan mengikuti dashboard lead.jwi.id.
 * Data dari HistoryReportModel::aktivitas().
 *
 * @var list<array>  $aktivitas
 * @var list<string> $kategori kategori Daily Report yang boleh dibuka akun ini
 */
use App\Models\HistoryReportModel;

// isi handover yang ada di kategori akun ini (NOC Corp Dan Retail tidak memakai Pengiriman)
$handover = HistoryReportModel::HANDOVER;
if (! array_filter($kategori, [HistoryReportModel::class, 'adaPengiriman'])) {
    unset($handover['pengiriman']);
}
$ikon = [
    'gangguan'    => ['ti-alert-triangle', 'is-merah'],
    'followup'    => ['ti-phone-call', 'is-biru'],
    'pengiriman'  => ['ti-truck-delivery', 'is-biru'],
    'maintenance' => ['ti-calendar-time', 'is-biru'],
    'catatan'     => ['ti-notes', 'is-biru'],
    'aktivasi'    => ['ti-plug-connected', 'is-hijau'],
];
?>
<style>
    .ak-kartu { padding: 28px 24px; margin-bottom: 24px; }
    .ak-atas { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
    .ak-atas h2 { margin: 0; font-size: 21px; font-weight: 700; line-height: 1.4; color: var(--ra-heading); }
    .ak-atas p { margin: 4px 0 0; font-size: 14px; color: var(--ra-muted); }
    .ak-alat { display: flex; flex-wrap: wrap; gap: 10px; }
    .ak-pilih { width: auto; min-width: 160px; height: 38px; padding: 0 28px 0 12px !important; border: 1px solid var(--ra-border) !important; border-radius: 6px; font-size: 14px; color: var(--ra-heading) !important; background-color: var(--ra-card) !important; cursor: pointer; }
    .ak-daftar { max-height: 440px; margin: 0; padding: 0 12px 0 0; overflow-y: auto; list-style: none; }
    .ak-daftar li { position: relative; display: flex; gap: 14px; padding-bottom: 24px; }
    .ak-daftar li[hidden], .ak-kosong[hidden] { display: none; }
    /* garis penghubung antar ikon */
    .ak-daftar li::before { content: ""; position: absolute; left: 14px; top: 36px; bottom: 6px; width: 2px; background: var(--ra-border); }
    .ak-daftar li.ak-akhir { padding-bottom: 0; }
    .ak-daftar li.ak-akhir::before { display: none; }
    .ak-ikon { flex: none; display: grid; place-items: center; width: 30px; height: 30px; border-radius: 50%; font-size: 17px; }
    .ak-ikon.is-merah { color: #b3261e; background: rgba(179, 38, 30, .12); }
    .ak-ikon.is-biru { color: #1d5fb8; background: rgba(29, 95, 184, .12); }
    .ak-ikon.is-hijau { color: #066f49; background: rgba(6, 111, 73, .12); }
    html.dark .ak-ikon.is-merah { color: #ffaaa3; background: rgba(230, 80, 70, .2); }
    html.dark .ak-ikon.is-biru { color: #9cc6ff; background: rgba(51, 133, 240, .2); }
    html.dark .ak-ikon.is-hijau { color: #7fe0b8; background: rgba(30, 175, 120, .2); }
    .ak-isi { flex: 1; min-width: 0; font-size: 14px; }
    .ak-isi a { font-weight: 600; color: var(--ra-heading); overflow-wrap: anywhere; }
    .ak-isi a:hover { color: #3385f0; }
    .ak-tanda { display: inline-block; margin-left: 6px; padding: 0 8px; border: 1px solid var(--ra-border); border-radius: 12px; font-size: 11.5px; font-weight: 600; line-height: 18px; white-space: nowrap; color: var(--ra-text); background: var(--ra-hover); }
    .ak-isi p { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; line-clamp: 2; overflow: hidden; margin: 4px 0 0; color: var(--ra-muted); overflow-wrap: anywhere; }
    .ak-daftar time { flex: none; font-size: 13px; color: var(--ra-muted); }
    .ak-kosong { margin: 0; padding: 32px 12px; text-align: center; font-size: 14px; color: var(--ra-muted); }
    @media (max-width: 640px) {
        .ak-kartu { padding: 18px; }
        .ak-daftar li { flex-wrap: wrap; }
        .ak-isi { flex-basis: calc(100% - 44px); }
        .ak-daftar time { margin-left: 44px; }
    }
</style>

<section class="db-card ak-kartu" id="akAktivitas" aria-labelledby="akJudul">
    <div class="ak-atas">
        <div>
            <h2 id="akJudul">Aktivitas terbaru</h2>
            <p>Catatan kerja tim NOC</p>
        </div>
        <div class="ak-alat">
            <?php if (count($kategori) > 1) : ?>
                <select class="ak-pilih" data-ak="kategori" aria-label="Pilih NOC">
                    <option value="">Semua NOC</option>
                    <?php foreach ($kategori as $k) : ?>
                        <option value="<?= esc($k, 'attr') ?>" data-pengiriman="<?= (int) HistoryReportModel::adaPengiriman($k) ?>"><?= esc($k) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
            <select class="ak-pilih" data-ak="tab" aria-label="Pilih isi handover">
                <option value="">Semua Handover</option>
                <?php foreach ($handover as $tab => $nama) : ?>
                    <option value="<?= $tab ?>"><?= esc($nama) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <ul class="ak-daftar" tabindex="0" aria-labelledby="akJudul">
        <?php foreach ($aktivitas as $i => $a) : ?>
            <?php [$gambar, $warna] = $a['selesai'] && $a['tab'] !== 'aktivasi' ? ['ti-check', 'is-hijau'] : $ikon[$a['tab']]; ?>
            <li data-kategori="<?= esc($a['kategori'], 'attr') ?>" data-tab="<?= $a['tab'] ?>" class="<?= $i === count($aktivitas) - 1 ? 'ak-akhir' : '' ?>">
                <span class="ak-ikon <?= $warna ?>"><i class="ti <?= $gambar ?>" aria-hidden="true"></i></span>
                <div class="ak-isi">
                    <a href="<?= site_url('HistoryReport/gangguan/' . $a['report_id']) . '?tab=' . $a['tab'] ?>"><?= esc($a['judul']) ?></a>
                    <span class="ak-tanda"><?= esc($a['kategori'] . ' · ' . $a['shift']) ?></span>
                    <p><?= esc($a['isi']) ?></p>
                </div>
                <time datetime="<?= esc($a['waktu'], 'attr') ?>" title="<?= esc(date('d/m/Y H:i', strtotime($a['waktu'])), 'attr') ?>"><?= esc(HistoryReportModel::waktuLalu($a['waktu'])) ?></time>
            </li>
        <?php endforeach; ?>
    </ul>
    <p class="ak-kosong" <?= $aktivitas ? 'hidden' : '' ?>>Belum ada aktivitas.</p>
</section>

<script>
    // Aktivitas terbaru: dropdown NOC & isi handover
    (function() {
        const box = document.getElementById('akAktivitas');
        const noc = box.querySelector('[data-ak="kategori"]'); // tidak ada bila akun hanya punya satu NOC
        const tab = box.querySelector('[data-ak="tab"]');
        const kirim = tab.querySelector('[value="pengiriman"]');
        const baris = [...box.querySelectorAll('.ak-daftar li')];

        function tampil() {
            // Pengiriman hanya ditawarkan untuk NOC yang memakainya
            if (noc && kirim) {
                kirim.hidden = kirim.disabled = noc.selectedOptions[0].dataset.pengiriman === '0';
                if (kirim.disabled && tab.value === 'pengiriman') tab.value = '';
            }
            const cocok = baris.filter(li =>
                (!noc || !noc.value || li.dataset.kategori === noc.value) && (!tab.value || li.dataset.tab === tab.value));
            baris.forEach(li => {
                li.hidden = !cocok.includes(li);
                li.classList.toggle('ak-akhir', li === cocok[cocok.length - 1]);
            });
            box.querySelector('.ak-kosong').hidden = cocok.length > 0;
            box.querySelector('.ak-daftar').scrollTop = 0;
        }
        box.querySelectorAll('.ak-pilih').forEach(p => p.addEventListener('change', tampil));
        tampil(); // browser bisa mengingat pilihan lama saat halaman dimuat ulang
    })();
</script>
