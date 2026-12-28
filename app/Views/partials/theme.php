<?php
/**
 * Tema tampilan RuangAdmin + dark mode untuk semua halaman.
 * Dipanggil tepat sebelum </head> dengan: <?= view('partials/theme') ?>
 *
 * Versi file (filemtime) ditambahkan agar browser memuat ulang saat tema diubah.
 */
$ver = static fn (string $file) => @filemtime(FCPATH . $file) ?: '1';
?>
    <!-- ===== Tema RuangAdmin + dark mode (public/assets/theme) ===== -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('assets/theme/ruang.css') ?>?v=<?= $ver('assets/theme/ruang.css') ?>">
    <script src="<?= base_url('assets/theme/ruang.js') ?>?v=<?= $ver('assets/theme/ruang.js') ?>"></script>
<?php
/*
 * ===== Hak Akses (Informasi > Hak Akses) =====
 * Sidebar ada di tiap view, jadi menu yang tidak boleh dibuka disembunyikan dari sini:
 *  - CSS langsung menyembunyikan link (tanpa kedip)
 *  - JS merapikan grup/judul yang jadi kosong & menambah menu "Hak Akses" untuk Administrator
 * Penjagaan sebenarnya tetap di App\Filters\AuthFilter (URL yang diketik manual tetap ditolak).
 */
if (session()->get('logged_in')) :
    $hakAkses  = \App\Libraries\HakAkses::instance();
    $terlarang = $hakAkses->halamanTerlarang();
    $tampilHakAkses = $hakAkses->tersedia() && $hakAkses->isAdmin();
    $aksesDitolak   = session()->getFlashdata('akses_ditolak');

    // ===== Request (Informasi > Request) =====
    // menu Request untuk semua akun + badge jumlah request yang belum diisi,
    // dan pengingat di halaman yang dipilih Administrator pada request tersebut.
    $tampilRequest = \App\Libraries\RequestForm::tersedia();
    $rqTertunda    = $tampilRequest ? \App\Libraries\RequestForm::tertunda((int) session()->get('user_id')) : [];
    // jawaban yang menunggu approve / resolve dari akun ini sebagai penanggung jawab
    $rqTugas       = $tampilRequest ? \App\Libraries\RequestForm::tugasPj((int) session()->get('user_id')) : 0;
    $rqPath        = strtolower(trim(uri_string(), '/'));
    $rqSegmen      = explode('/', $rqPath)[0] ?? '';
    // halaman request = segmen pertama (Alfamidi) atau path lengkap (HistoryReport/alfa-grup)
    $rqDiHalaman   = $rqSegmen === '' || $rqSegmen === 'request' ? [] : array_values(array_filter(
        $rqTertunda,
        static fn ($r) => $r['halaman'] && (strtolower($r['halaman']) === $rqSegmen
            || $rqPath === strtolower($r['halaman']) || str_starts_with($rqPath, strtolower($r['halaman']) . '/'))
    ));
?>
<?php if ($hakAkses->bisa('Alert') && \App\Models\DeviceAlertModel::siap()) : ?>
    <!-- lonceng notifikasi alert di navbar (untuk akun yang boleh membuka halaman Alert) -->
    <link rel="stylesheet" href="<?= base_url('assets/theme/notifikasi.css') ?>?v=<?= $ver('assets/theme/notifikasi.css') ?>">
    <script>
        window.NOTIF_ALERT = <?= json_encode([
            'alert' => site_url('Alert'),
            'data'  => site_url('Alert/notifikasi'),
            'baca'  => site_url('Alert/dibaca'),
            'cek'   => site_url('Alert/cek'),
            'token' => \App\Controllers\Alert::token(),
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>;
    </script>
    <script src="<?= base_url('assets/theme/notifikasi.js') ?>?v=<?= $ver('assets/theme/notifikasi.js') ?>"></script>
<?php endif; ?>
    <?php /* Menu Activation (SPK, Surat Tugas, BAST, PKS & Contract), Data Penggunaan, Master Data,
             Data Toko > Alfamart, Data Teknis NOC > Rekap Data Toko & Devices Backbone,
             dan Report NOC > Monthly, Survey, Installation & Troubleshoot Report
             dinonaktifkan dari sidebar 2026-12-28.
             Halaman & datanya tetap ada; hapus baris menunya di <style> ini untuk menampilkannya lagi. */ ?>
    <style id="menu-nonaktif">
        /* Data Toko > Alfamart */
        #sidebar li:has(> a[href$="/Alfamart" i]),
        /* Data Teknis NOC > Rekap Data Toko (sekarang di Data Toko > Alfamidi & Lawson) */
        #sidebar li:has(> a[href$="/RekapDataMidi" i]),
        /* Devices Backbone */
        #sidebar li:has(> a[href$="/DevicesBackbone" i]),
        /* Report NOC > Monthly, Survey, Installation, Troubleshoot Report */
        #sidebar li:has(> a[href$="/MonthlyReport" i]),
        #sidebar li:has(> a[href$="/SurveyReport" i]),
        #sidebar li:has(> a[href$="/InstallationReport" i]),
        #sidebar li:has(> a[href$="/TroubleshootReport" i]),
        /* Data Penggunaan */
        #sidebar li.hasmenu:has(a[href$="/DataSI" i]),
        /* Master Data */
        #sidebar li.hasmenu:has(a[href$="/Jns_perangkat" i]),
        /* Activation */
        #sidebar li:has(+ li > a[href$="/Spk" i]),
        #sidebar li:has(> a[href$="/Spk" i]),
        #sidebar li:has(> a[href$="/SuratTugas" i]),
        #sidebar li.hasmenu:has(a[href$="/BastCorporate" i]),
        #sidebar li:has(> a[href$="/PksContract" i]) { display: none !important; }
    </style>
<?php if ($terlarang) : ?>
    <style id="hak-akses-css">
<?php foreach ($terlarang as $k) : $k = addcslashes($k, '"\\'); ?>
        #sidebar li:has(> a[href$="/<?= $k ?>" i]),
        <?php /* sub halaman, mis. HistoryReport/alfa-grup (Report NOC > Daily Report > NOC Alfa Grup) */ ?>
        #sidebar li:has(> a[href*="/<?= $k ?>/" i]),
<?php endforeach; ?>
        #sidebar li.__hak_akses_kosong { display: none !important; }
    </style>
<?php endif; ?>
    <script>
        <?php if ($tampilHakAkses) : ?>
        // menu Hak Akses (khusus Administrator) di bawah Change Log.
        // Disisipkan saat readyState "interactive" (sebelum DOMContentLoaded) supaya ikut dihias
        // ruang.js (ikon + teks kecil "Role & Akses Halaman" dari MENU_ICON['hak akses']).
        (function () {
            function sisipkan() {
                var sb = document.getElementById('sidebar');
                if (!sb || sb.querySelector('a[href$="/HakAkses" i]')) return;
                var logs = sb.querySelector('a[href$="/Logs" i]');
                if (!logs) return;
                var li = document.createElement('li');
                li.innerHTML = '<a href="<?= site_url('HakAkses') ?>" class="pc-link' +
                    ' flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">' +
                    '<span class="pc-micon w-5"><i class="ti ti-shield-lock"></i></span><span>Hak Akses</span></a>';
                logs.closest('li').after(li);
                if (/\/HakAkses(\/|$)/i.test(location.pathname)) {
                    sb.querySelectorAll('.pc-link.active').forEach(function (a) { a.classList.remove('active'); });
                    li.firstChild.classList.add('active');
                }
            }
            if (document.readyState === 'loading') {
                document.addEventListener('readystatechange', function () {
                    if (document.readyState === 'interactive') sisipkan();
                });
            } else {
                sisipkan();
            }
        })();
        <?php endif; ?>

        <?php if ($hakAkses->bisa('LinkGdoc')) : ?>
        // menu Link GDOC di dropdown Data Teknis NOC, setelah NetMon (disisipkan di sini karena sidebar tersalin di semua halaman)
        (function () {
            function sisipkanLinkGdoc() {
                var sb = document.getElementById('sidebar');
                if (!sb || sb.querySelector('a[href$="/LinkGdoc" i]')) return;
                var acuan = sb.querySelector('a[href$="/NetMon" i]');
                if (!acuan) return;
                var li = document.createElement('li');
                li.innerHTML = '<a href="<?= site_url('LinkGdoc') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Link GDOC</a>';
                acuan.closest('li').after(li);
            }
            if (document.readyState === 'loading') {
                document.addEventListener('readystatechange', function () {
                    if (document.readyState === 'interactive') sisipkanLinkGdoc();
                });
            } else {
                sisipkanLinkGdoc();
            }
        })();
        <?php endif; ?>

        <?php if ($hakAkses->bisa('Wiki')) : ?>
        // menu Wiki NOC di bagian NOC Operation, di atas Jadwal NOC.
        // Disisipkan di sini (bukan di tiap view) karena sidebar tersalin di semua halaman.
        (function () {
            function sisipkanWiki() {
                var sb = document.getElementById('sidebar');
                if (!sb || sb.querySelector('a[href$="/Wiki" i]')) return;
                var acuan = sb.querySelector('a[href$="/Calendar" i]');
                if (!acuan) return;
                var li = document.createElement('li');
                li.innerHTML = '<a href="<?= site_url('Wiki') ?>" class="pc-link' +
                    ' flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">' +
                    '<span class="pc-micon w-5"><i class="ti ti-books"></i></span><span>Wiki NOC</span></a>';
                (acuan.closest('.hasmenu') || acuan.closest('li')).before(li);
            }
            if (document.readyState === 'loading') {
                document.addEventListener('readystatechange', function () {
                    if (document.readyState === 'interactive') sisipkanWiki();
                });
            } else {
                sisipkanWiki();
            }
        })();
        <?php endif; ?>

        // ===== Susunan menu Data Teknis NOC, Data Infrastructure & Asset Management (2026-12-28) =====
        // Isi sidebar tersalin di semua halaman, jadi urutan & nama menunya ditata di sini.
        // Format: [alamat halaman, nama menu]. Menu yang tidak ada di daftar tetap di tempatnya.
        (function () {
            var TEKNIS = <?= json_encode([
                ['NetMon', 'NetMon'], ['LinkGdoc', 'Link GDOC'], ['IpPublic', 'Data IP Address'], ['Vlan', 'Data VLAN'],
                ['FtpClient', 'FTP Client'], ['DataTopologi', 'Data Topologi'], ['VendorNoc', 'Data Vendor'], ['PelangganNoc', 'Data Pelanggan'],
            ]) ?>;
            var INFRA = <?= json_encode([
                ['DataRakDC', 'Data Rak Data Center'], ['Interkoneksi', 'Data Interkoneksi'], ['Bts', 'Data BTS'], ['DataRouter', 'Data Router'],
                ['DataSwitch', 'Data Switch'], ['DataOlt', 'Data OLT'], ['DataCctv', 'Data CCTV'], ['Kmz', 'Data KMZ'],
                ['DataOdcOdp', 'Data ODP & ODC'], ['DataTopologi', 'Data Topologi'],
            ]) ?>;

            function tataSidebar() {
                var sb = document.getElementById('sidebar');
                var acuan = sb && sb.querySelector('.submenu a[href$="/DataRouter" i]');
                var teknis = acuan && acuan.closest('.hasmenu');
                if (!teknis || sb.querySelector('[data-infra]')) return;
                var ulTeknis = teknis.querySelector('.submenu');

                // dropdown baru: salinan dropdown Data Teknis NOC tanpa isinya
                var infra = teknis.cloneNode(true);
                infra.setAttribute('data-infra', '');
                infra.querySelector('.pc-link .flex-1').textContent = 'Data Infrastructure';
                var ulInfra = infra.querySelector('.submenu');
                ulInfra.innerHTML = '';
                // tanda terbuka yang tertulis di halaman dibuang; ruang.js yang membuka dropdown menu aktif
                ulTeknis.classList.remove('open');
                ulInfra.classList.remove('open');
                infra.querySelector('.pc-link').classList.remove('active');
                teknis.after(infra);

                function isi(ul, daftar) {
                    var sudah = null; // menu terakhir yang ditempatkan
                    daftar.forEach(function (m) {
                        var a = sb.querySelector('.submenu a[href$="/' + m[0] + '" i]');
                        if (!a) return;
                        var li = a.closest('li');
                        // Data Topologi ada di dua dropdown: yang kedua disalin
                        if (ul === ulInfra && TEKNIS.some(function (t) { return t[0] === m[0]; })) {
                            li = li.cloneNode(true);
                            a = li.querySelector('a');
                        }
                        a.textContent = m[1];
                        if (sudah) sudah.after(li); else ul.prepend(li);
                        sudah = li;
                    });
                }
                isi(ulTeknis, TEKNIS);
                isi(ulInfra, INFRA);

                // Asset Management berdiri sendiri, di atas Jadwal NOC
                var aset = sb.querySelector('.submenu a[href$="/InventoryKantor" i]');
                var jadwal = sb.querySelector('a[href$="/Calendar" i]');
                if (aset && jadwal) {
                    var li = document.createElement('li');
                    li.innerHTML = '<a href="<?= site_url('InventoryKantor') ?>" class="pc-link' +
                        ' flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">' +
                        '<span class="pc-micon w-5"><i class="ti ti-package"></i></span><span>Asset Management</span></a>';
                    aset.closest('li').remove();
                    (jadwal.closest('.hasmenu') || jadwal.closest('li')).before(li);
                }

                <?php if ($hakAkses->bisa('AksesPerangkat')) : ?>
                // Akses Perangkat, tepat di atas Asset Management
                var sesudah = sb.querySelector('a.pc-link[href$="/InventoryKantor" i]') || jadwal;
                if (sesudah) {
                    var akses = document.createElement('li');
                    akses.innerHTML = '<a href="<?= site_url('AksesPerangkat') ?>" class="pc-link' +
                        ' flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">' +
                        '<span class="pc-micon w-5"><i class="ti ti-key"></i></span><span>Akses Perangkat</span></a>';
                    (sesudah.closest('.hasmenu') || sesudah.closest('li')).before(akses);
                }
                <?php endif; ?>
            }
            if (document.readyState === 'loading') {
                document.addEventListener('readystatechange', function () {
                    if (document.readyState === 'interactive') tataSidebar();
                });
            } else {
                tataSidebar();
            }
        })();

        <?php if ($tampilRequest) : ?>
        // menu Request (semua akun) di bawah Hak Akses / Change Log, dengan badge request yang belum diisi
        (function () {
            function sisipkanRequest() {
                var sb = document.getElementById('sidebar');
                if (!sb || sb.querySelector('a[href$="/Request" i]')) return;
                var acuan = sb.querySelector('a[href$="/HakAkses" i]') || sb.querySelector('a[href$="/Logs" i]');
                if (!acuan) return;
                var jml = <?= count($rqTertunda) + $rqTugas ?>;
                var li = document.createElement('li');
                li.innerHTML = '<a href="<?= site_url('Request') ?>" class="pc-link' +
                    ' flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">' +
                    '<span class="pc-micon w-5"><i class="ti ti-forms"></i></span><span>Request</span>' +
                    (jml ? '<b class="rq-badge" title="Request yang belum diisi / menunggu approve &amp; resolve" style="margin-left:auto;min-width:20px;height:20px;padding:0 6px;border-radius:999px;background:#ef4444;color:#fff;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">' + jml + '</b>' : '') +
                    '</a>';
                acuan.closest('li').after(li);
                if (/\/Request(\/|$)/i.test(location.pathname)) {
                    sb.querySelectorAll('.pc-link.active').forEach(function (a) { a.classList.remove('active'); });
                    li.firstChild.classList.add('active');
                }
            }
            if (document.readyState === 'loading') {
                document.addEventListener('readystatechange', function () {
                    if (document.readyState === 'interactive') sisipkanRequest();
                });
            } else {
                sisipkanRequest();
            }
        })();
        <?php endif; ?>

        <?php if ($rqDiHalaman) : ?>
        // pengingat request untuk halaman ini (dipilih Administrator saat membuat request)
        document.addEventListener('DOMContentLoaded', function () {
            var daftar = <?= json_encode(array_map(static fn ($r) => [
                'url'   => site_url('Request/isi/' . $r['id']),
                'judul' => $r['judul'],
                'batas' => $r['batas_waktu'] ? date('d M Y H:i', strtotime($r['batas_waktu'])) : '',
                'revisi' => $r['status_jawaban'] === 'revisi',
            ], $rqDiHalaman), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
            var kunci = 'rq-tutup-' + location.pathname;
            try { if (sessionStorage.getItem(kunci)) return; } catch (e) {}
            var gelap = document.documentElement.classList.contains('dark');
            var box = document.createElement('div');
            box.setAttribute('role', 'status');
            box.style.cssText = 'position:fixed;right:20px;bottom:20px;z-index:3000;width:340px;max-width:calc(100vw - 32px);' +
                'border-radius:14px;box-shadow:0 18px 45px rgba(15,23,42,.25);overflow:hidden;font-size:13px;' +
                (gelap ? 'background:#263240;color:#e2e8f0;border:1px solid rgba(255,255,255,.1)' : 'background:#fff;color:#334155;border:1px solid #e2e8f0');
            var esc = function (s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; };
            var isi = '<div style="display:flex;align-items:center;gap:8px;padding:12px 14px;background:#04a9f5;color:#fff;font-weight:700">' +
                '<i class="ti ti-forms" style="font-size:18px"></i><span style="flex:1">Ada ' + daftar.length + ' request untuk halaman ini</span>' +
                '<button type="button" aria-label="Tutup" style="background:none;border:0;color:#fff;font-size:18px;cursor:pointer;line-height:1">&times;</button></div>' +
                '<div style="padding:8px 14px 12px">';
            daftar.forEach(function (r) {
                isi += '<a href="' + esc(r.url) + '" style="display:block;padding:8px 0;border-bottom:1px dashed ' + (gelap ? 'rgba(255,255,255,.1)' : '#e2e8f0') + ';color:inherit;text-decoration:none">' +
                    '<b style="display:block">' + esc(r.judul) + '</b>' +
                    '<span style="font-size:12px;opacity:.75">' + (r.revisi ? '<span style="color:#f59e0b;font-weight:600">Perlu revisi</span> · ' : '') +
                    (r.batas ? 'Batas ' + esc(r.batas) : 'Tanpa batas waktu') + '</span>' +
                    '<span style="display:inline-block;margin-top:4px;color:#04a9f5;font-weight:600">Isi sekarang &rarr;</span></a>';
            });
            box.innerHTML = isi + '</div>';
            box.querySelector('button').addEventListener('click', function () {
                try { sessionStorage.setItem(kunci, '1'); } catch (e) {}
                box.remove();
            });
            document.body.appendChild(box);
        });
        <?php endif; ?>

        document.addEventListener('DOMContentLoaded', function () {
            var sb = document.getElementById('sidebar');
            if (!sb) return;
            var tersembunyi = function (el) { return getComputedStyle(el).display === 'none'; };

            // grup dropdown yang semua isinya tersembunyi (dari yang terdalam dulu, agar dropdown
            // bertingkat seperti Report NOC > Daily Report ikut terhitung kosong)
            Array.prototype.slice.call(sb.querySelectorAll('li.hasmenu')).reverse().forEach(function (g) {
                var isi = g.querySelectorAll('.submenu > li');
                if (isi.length && Array.prototype.every.call(isi, tersembunyi)) g.classList.add('__hak_akses_kosong');
            });

            // judul bagian (Data Toko, Activation, NOC Operation, ...) yang tidak punya menu tersisa
            sb.querySelectorAll('ul').forEach(function (ul) {
                var judul = null, adaIsi = false;
                var tutup = function () { if (judul && !adaIsi) judul.classList.add('__hak_akses_kosong'); };
                Array.prototype.forEach.call(ul.children, function (li) {
                    if (li.tagName !== 'LI') return;
                    if (li.classList.contains('uppercase') && !li.querySelector('a')) {
                        tutup(); judul = li; adaIsi = false;
                    } else if (li.querySelector('a') && !tersembunyi(li)) {
                        adaIsi = true;
                    }
                });
                tutup();
            });

            <?php if ($aksesDitolak) : ?>
            var pesan = <?= json_encode($aksesDitolak) ?>;
            if (window.Swal) {
                Swal.fire({ icon: 'warning', title: 'Akses Ditolak', text: pesan, confirmButtonColor: '#04a9f5' });
            } else {
                var t = document.createElement('div');
                t.textContent = pesan;
                t.style.cssText = 'position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:99999;background:#dc2626;color:#fff;padding:12px 18px;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.2);font-size:14px';
                document.body.appendChild(t);
                setTimeout(function () { t.remove(); }, 4000);
            }
            <?php endif; ?>
        });
    </script>
<?php endif; ?>
