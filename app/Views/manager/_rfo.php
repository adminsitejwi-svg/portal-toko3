<?php
/**
 * Beranda: "Reason For Outage (RFO)" & "Penyebab gangguan" (tampilan mengikuti dashboard lead.jwi.id).
 * Data dari halaman RFO, lihat RFOModel::dasbor().
 *
 * @var list<array> $rfo
 */
use App\Models\RFOModel;

$warnaStatus = ['On Progress' => 'is-biru', 'Monitoring' => 'is-ungu', 'Pending' => 'is-oranye', 'Resolved' => 'is-hijau'];

// pilihan PT: semua PT di form RFO + PT lain yang masih ada di data lama
$daftarPt = array_unique(array_merge(array_keys(RFOModel::PERUSAHAAN), array_column($rfo, 'perusahaan')));

// pilihan bulan: bulan ini + semua bulan yang punya RFO, terbaru dulu ('2026-12' => 'Desember 2026')
$namaBulan   = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$daftarBulan = [(new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m') => ''];
foreach ($rfo as $r) {
    $daftarBulan[substr($r['waktu_gangguan'], 0, 7)] = '';
}
krsort($daftarBulan);
foreach ($daftarBulan as $k => $v) {
    $daftarBulan[$k] = ($namaBulan[(int) substr($k, 5)] ?? '-') . ' ' . substr($k, 0, 4);
}
?>
<style>
    .gp-grid { display: grid; grid-template-columns: minmax(0, 2.4fr) minmax(0, 1fr); margin-bottom: 24px; overflow: hidden; }
    .gp-kiri { display: flex; flex-direction: column; padding: 28px 24px; min-width: 0; }
    .gp-kanan { display: flex; flex-direction: column; min-width: 0; padding: 28px 24px; border-left: 1px solid var(--ra-border); background: var(--ra-body); }
    .gp-grid h2 { margin: 0; font-size: 21px; font-weight: 700; line-height: 1.4; color: var(--ra-heading); }
    .gp-ket { margin: 4px 0 0; font-size: 14px; color: var(--ra-muted); }
    .gp-atas { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
    .gp-cari { display: flex; align-items: center; gap: 8px; width: 200px; max-width: 100%; height: 38px; padding: 0 12px; border-radius: 6px; background: var(--ra-hover); color: var(--ra-heading); }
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
    .gp-alat { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .gp-batas { width: auto; height: 38px; padding: 0 6px 0 10px !important; border: 1px solid var(--ra-border) !important; border-radius: 6px; font-size: 13px; font-weight: 600; color: var(--ra-heading) !important; background-color: var(--ra-card) !important; cursor: pointer; }
    .gp-bulan { width: 150px; }
    .gp-pt { width: 200px; max-width: 100%; text-overflow: ellipsis; }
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
    .gp-daftar { margin: 0 0 16px; padding: 0; list-style: none; }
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
        .gp-alat { gap: 8px; }
        .gp-pt { width: 125px; }
        .gp-bulan { width: 146px; }
        .gp-alat [data-gp="batas"] { width: 68px; }
        .gp-cari { width: 140px; }
        .gp-kanan .gp-kaki button span { display: none; }
        .gp-kanan .gp-kaki button { min-width: 36px; justify-content: center; font-size: 17px; }
    }
    @media (max-width: 1500px) {
        .gp-grid { grid-template-columns: minmax(0, 1fr); }
        .gp-kanan { border-left: 0; border-top: 1px solid var(--ra-border); }
        .gp-tabel .gp-waktu { white-space: normal; min-width: 92px; }
    }
    @media (max-width: 640px) {
        .gp-kiri, .gp-kanan { padding: 18px; }
        .gp-alat, .gp-cari { width: 100%; }
        .gp-pt, .gp-bulan { flex: 1; min-width: 130px; }
    }
</style>

<div class="db-card gp-grid">
    <section class="gp-kiri" id="gpRfo" aria-labelledby="gpJudul">
        <div class="gp-atas">
            <div>
                <h2 id="gpJudul">Reason For Outage (RFO)</h2>
            </div>
            <div class="gp-alat">
                <select class="gp-batas gp-pt" data-gp="pt" aria-label="Pilih PT" title="Pilih PT">
                    <option value="">Semua PT</option>
                    <?php foreach ($daftarPt as $pt) : ?>
                        <option value="<?= esc($pt, 'attr') ?>"><?= esc($pt) ?></option>
                    <?php endforeach; ?>
                </select>
                <select class="gp-batas gp-bulan" data-gp="bulan" aria-label="Pilih bulan dan tahun" title="Pilih bulan dan tahun">
                    <option value="">Semua data</option>
                    <?php foreach ($daftarBulan as $k => $nama) : ?>
                        <option value="<?= esc($k, 'attr') ?>"><?= esc($nama) ?></option>
                    <?php endforeach; ?>
                </select>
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
                        <tr data-pt="<?= esc($r['perusahaan'], 'attr') ?>" data-bulan="<?= esc(substr($r['waktu_gangguan'], 0, 7), 'attr') ?>" <?= $i >= 10 ? 'hidden' : '' ?>>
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
        <p class="gp-kosong" data-gp="kosong" <?= $rfo ? 'hidden' : '' ?>><?= $rfo ? 'Tidak ada RFO yang cocok.' : 'Belum ada RFO.' ?></p>
        <div class="gp-kaki">
            <span data-gp="info" role="status"></span>
            <button type="button" data-gp="semua">Tampilkan semua</button>
            <button type="button" data-gp="sebelum"><i class="ti ti-chevron-left" aria-hidden="true"></i> Sebelumnya</button>
            <button type="button" data-gp="berikut">Berikutnya <i class="ti ti-chevron-right" aria-hidden="true"></i></button>
        </div>
    </section>

    <section class="gp-kanan" id="gpSebab" aria-labelledby="gpJudulSebab">
        <h2 id="gpJudulSebab">Penyebab gangguan</h2>
        <p class="gp-ket" data-gp="ket">Semua data</p>
        <div class="gp-donat">
            <svg viewBox="0 0 200 200" aria-hidden="true"></svg>
            <p><strong data-gp="total">0</strong><span>total RFO</span></p>
        </div>
        <ul class="gp-daftar"></ul>
        <p class="gp-kosong" data-gp="kosong" hidden>Belum ada RFO.</p>
        <div class="gp-kaki">
            <span data-gp="info" role="status"></span>
            <button type="button" data-gp="sebelum" aria-label="Penyebab sebelumnya"><i class="ti ti-chevron-left" aria-hidden="true"></i> <span>Sebelumnya</span></button>
            <button type="button" data-gp="berikut" aria-label="Penyebab berikutnya"><span>Berikutnya</span> <i class="ti ti-chevron-right" aria-hidden="true"></i></button>
        </div>
    </section>
</div>

<script>
    // Penyebab gangguan: dihitung dari RFO di bulan & PT yang dipilih, 6 baris per halaman
    const gpSebab = (function() {
        const PER_HAL = 6;
        // diulang bila penyebabnya lebih banyak dari daftar warna
        const WARNA = ['#adcef9', '#74acf5', '#3385f0', '#2f62a8', '#8b7bea', '#4fb3bf', '#5fbf8f', '#e0a84e', '#d97b8f', '#94a3b8'];
        const box = document.getElementById('gpSebab');
        const el = nama => box.querySelector('[data-gp="' + nama + '"]');
        const svg = box.querySelector('svg');
        const daftar = box.querySelector('.gp-daftar');
        let baris = [];
        let hal = 0;

        function tampil() {
            const akhirHal = Math.max(Math.ceil(baris.length / PER_HAL) - 1, 0);
            const dari = hal * PER_HAL;
            const sampai = Math.min(dari + PER_HAL, baris.length);
            // tinggi dikunci supaya kartu tidak naik-turun di halaman terakhir
            daftar.style.minHeight = hal ? daftar.offsetHeight + 'px' : '';
            baris.forEach((li, i) => li.hidden = i < dari || i >= sampai);
            el('info').textContent = baris.length ? (dari + 1) + '-' + sampai + ' dari ' + baris.length + ' penyebab' : '';
            el('sebelum').disabled = hal === 0;
            el('berikut').disabled = hal >= akhirHal;
        }

        function lingkaran(atribut) {
            const c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            Object.entries({ cx: 100, cy: 100, r: 92, ...atribut }).forEach(([k, v]) => c.setAttribute(k, v));
            svg.append(c);
        }

        function buatBaris(nama, persen, jumlah, warna) {
            const li = document.createElement('li');
            li.innerHTML = '<i></i><span></span><strong></strong><span class="gp-kali"><span class="gp-pil"></span></span>';
            li.children[0].style.background = warna;
            li.children[1].textContent = nama;
            li.children[2].textContent = persen.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + '%';
            li.querySelector('.gp-pil').textContent = jumlah + ' kali';
            return li;
        }

        el('sebelum').addEventListener('click', () => {
            hal--;
            tampil();
        });
        el('berikut').addEventListener('click', () => {
            hal++;
            tampil();
        });
        window.addEventListener('resize', () => daftar.style.minHeight = '');

        // sebab: daftar penyebab (satu isi per RFO), ket: keterangan di bawah judul
        return function(sebab, ket) {
            const hitung = new Map();
            sebab.forEach(nama => {
                const k = nama.toLowerCase(); // beda huruf besar/kecil = penyebab yang sama
                const h = hitung.get(k) || { nama, jumlah: 0 };
                h.jumlah++;
                hitung.set(k, h);
            });
            const urut = [...hitung.values()].sort((a, b) => b.jumlah - a.jumlah);

            svg.replaceChildren();
            if (!urut.length) lingkaran({ stroke: 'var(--ra-border)' });
            let mulai = 0;
            baris = urut.map((h, i) => {
                const persen = h.jumlah / sebab.length * 100;
                const warna = WARNA[i % WARNA.length];
                const celah = urut.length > 1 ? Math.min(1, persen / 3) : 0; // jarak antar potongan
                lingkaran({ pathLength: 100, stroke: warna, 'stroke-dasharray': (persen - celah) + ' 100', 'stroke-dashoffset': -mulai });
                mulai += persen;
                return buatBaris(h.nama, persen, h.jumlah, warna);
            });
            daftar.replaceChildren(...baris);
            el('total').textContent = sebab.length.toLocaleString('id-ID');
            el('ket').textContent = ket;
            el('kosong').hidden = baris.length > 0;
            hal = 0;
            tampil();
        };
    })();

    // Tabel RFO: pilih bulan & PT, cari, batas baris per halaman, tampilkan semua
    (function() {
        let perHal = 10;
        const box = document.getElementById('gpRfo');
        const el = nama => box.querySelector('[data-gp="' + nama + '"]');
        const baris = [...box.querySelectorAll('tbody tr')].map(tr => ({
            tr,
            teks: tr.textContent.replace(/\s+/g, ' ').toLowerCase()
        }));
        const cari = box.querySelector('input');
        const pt = el('pt');
        const bulan = el('bulan');
        let hal = 0;
        let semua = false;

        const terpilih = b => (!pt.value || b.tr.dataset.pt === pt.value) && (!bulan.value || b.tr.dataset.bulan === bulan.value);

        function tampil() {
            const kata = cari.value.trim().toLowerCase();
            const cocok = baris.filter(b => terpilih(b) && b.teks.includes(kata));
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

        // tabel & grafik penyebab mengikuti bulan & PT yang dipilih
        function gantiPilihan() {
            hal = 0;
            tampil();
            gpSebab(
                baris.filter(terpilih).map(b => b.tr.querySelector('td:nth-child(3)').textContent.trim()),
                bulan.selectedOptions[0].text + (pt.value ? ' · ' + pt.value : '')
            );
        }

        bulan.addEventListener('change', gantiPilihan);
        pt.addEventListener('change', gantiPilihan);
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
        gantiPilihan();
    })();
</script>
