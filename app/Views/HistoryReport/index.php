<!doctype html>
<html lang="en" class="light">

<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
    <link rel="apple-touch-icon" href="<?= base_url('favicon-N.png') ?>?v=4">
    <title>Daily Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- DataTables core + Buttons -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#e3f5fe',
                            100: '#b9e6fc',
                            200: '#8bd5fb',
                            300: '#5cc4f9',
                            400: '#38b7f7',
                            500: '#04a9f5',
                            600: '#03a0ec',
                            700: '#0396e2',
                            800: '#028cd9',
                            900: '#017bc8'
                        },
                        sidebar: '#1c232f',
                        bodybg: '#f4f7fa'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    spacing: {
                        'header': '74px',
                        'sidebar': '264px'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fa;
        }

        .dark body {
            background: #1d2630;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px
        }

        ::-webkit-scrollbar-thumb {
            background: #b9c1c9;
            border-radius: 4px
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #3a4658
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 20px 0 rgba(69, 90, 100, .08);
            margin-bottom: 24px;
        }

        .dark .card {
            background: #263240;
            color: #bfc8d6;
            box-shadow: none
        }

        .card-body {
            padding: 25px
        }

        .pc-sidebar {
            transition: transform .25s ease, width .25s ease
        }

        .pc-link.active {
            color: #fff !important;
        }

        .pc-link.active .pc-micon {
            color: #04a9f5
        }

        .dropdown-menu {
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        /* ===== LINK "Selengkapnya" di kolom Ringkasan / Keterangan ===== */
        .ringkasan-more {
            color: #04a9f5;
            font-weight: 600;
            font-size: 12px;
            white-space: nowrap;
        }

        .ringkasan-more:hover {
            text-decoration: underline;
        }

        /* ===== FILTER DROPDOWN ===== */
        .filter-select {
            border: 1px solid #e3e8ee;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 13px;
            color: #3b4754;
            background: #fff;
            outline: none;
            max-width: 100%;
            cursor: pointer;
        }

        .filter-select:focus {
            border-color: #04a9f5;
        }

        .dark .filter-select {
            background: #263240;
            color: #bfc8d6;
            border-color: rgba(255, 255, 255, .1);
        }

        /* ===== MENU AKSI (titik tiga) — fixed agar tidak terpotong .table-scroll ===== */
        /* ===== TAB KATEGORI (gaya tab Master Data crm.jwi.id) ===== */
        .kategori-tabs {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            padding: 6px 10px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
        }

        .kategori-tab {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12.5px;
            color: #475569;
            white-space: nowrap;
            transition: background .15s, color .15s;
        }

        .kategori-tab i {
            font-size: 14px;
        }

        .kategori-tab:hover {
            background: #f3f4f6;
            color: #1e293b;
        }

        .kategori-tab.active {
            background: var(--ra-primary-soft, #eef0fd);
            color: var(--ra-primary, #6777ef);
            font-weight: 600;
            box-shadow: inset 0 -2px 0 var(--ra-primary, #6777ef);
            cursor: default;
        }

        .dark .kategori-tabs {
            background: #263240;
            border-color: rgba(255, 255, 255, .1);
        }

        .dark .kategori-tab {
            color: #bfc8d6;
        }

        .dark .kategori-tab:hover {
            background: rgba(255, 255, 255, .06);
        }

        .dark .kategori-tab.active {
            background: rgba(103, 119, 239, .22);
            color: #c7cdfb;
            box-shadow: inset 0 -2px 0 #8f9cf5;
        }

        .aksi-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #5b6b7f;
        }

        .aksi-btn:hover,
        .aksi-btn.open {
            background: #eef1f5;
            color: #1e4fa3;
        }

        #statusMenu {
            position: fixed;
            z-index: 1050;
            min-width: 190px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
            padding: 6px;
        }

        #statusMenu .aksi-title {
            padding: 6px 12px 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #94a3b8;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 4px;
        }

        #statusMenu button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
            color: #3b4754;
            text-align: left;
        }

        #statusMenu button i {
            font-size: 17px;
            color: #64748b;
        }

        #statusMenu button:hover {
            background: #f3f4f6;
        }

        #statusMenu button.danger,
        #statusMenu button.danger i {
            color: #dc2626;
        }

        #statusMenu hr {
            margin: 4px 0;
            border-color: #f1f5f9;
        }

        .dark #statusMenu {
            background: #263240;
            border-color: rgba(255, 255, 255, .1);
        }

        .dark #statusMenu button {
            color: #bfc8d6;
        }

        .dark #statusMenu button:hover {
            background: rgba(255, 255, 255, .05);
        }

        /* ===== CARD REKAP (bisa diklik) ===== */
        .rekap-card {
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
        }

        .rekap-card:hover,
        .rekap-card:focus-visible {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
            outline: none;
        }

        /* ===== MENU STATUS GANGGUAN (titik tiga di card Gangguan) ===== */
        #statusMenu button {
            justify-content: space-between;
        }

        #statusMenu button.active {
            background: #eef4ff;
            color: #1e4fa3;
            font-weight: 600;
        }

        #statusMenu .st-count {
            min-width: 26px;
            padding: 1px 8px;
            border-radius: 999px;
            background: #f1f5f9;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .dark #statusMenu button.active {
            background: rgba(4, 169, 245, .15);
            color: #7cc8f5;
        }

        .dark #statusMenu .st-count {
            background: rgba(255, 255, 255, .08);
        }

        /* ===== JUMLAH PER GROUP (kotak biru kecil) ===== */
        .grup-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 26px;
            height: 24px;
            padding: 0 7px;
            border-radius: 7px;
            background: #eef1f5;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 700;
        }

        .grup-count.has {
            background: #e8efff;
            color: #2f6bff;
        }

        .dark .grup-count {
            background: rgba(255, 255, 255, .06);
        }

        .dark .grup-count.has {
            background: rgba(47, 107, 255, .18);
            color: #8fb2ff;
        }

        /* ===== KARTU HEADER (judul + kategori halaman + tombol Tambah) ===== */
        .rfo-page .dr-head {
            padding: 20px 22px;
        }

        .dr-head-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .dr-head-judul {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 10px;
        }

        .dr-head .rfo-subtitle {
            margin-top: 4px;
        }

        /* label kategori halaman di samping judul */
        .dr-kategori {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            line-height: 1.3;
            color: #2f6bff;
            background: rgba(47, 107, 255, .1);
            border: 1px solid rgba(47, 107, 255, .25);
            white-space: nowrap;
        }

        .dr-kategori i {
            font-size: 15px;
        }

        .dark .dr-kategori {
            color: #8fb2ff;
            background: rgba(47, 107, 255, .18);
            border-color: rgba(143, 178, 255, .3);
        }

        .dr-head .dr-tambah {
            flex: 0 0 auto;
            padding: 10px 18px;
        }

        @media (max-width: 640px) {
            .dr-head .dr-tambah {
                width: 100%;
                justify-content: center;
            }
        }

        /* ===== KARTU REKAP (gaya kartu statistik RFO) ===== */
        .rekap-card.rfo-stat {
            padding-right: 52px;
        }

        .rekap-card .rfo-stat-chart {
            top: auto;
            bottom: 16px;
            transform: none;
            font-size: 30px;
        }

        .dr-rekap-menu {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .dr-rekap-st {
            font-weight: 600;
            color: var(--rf-muted);
        }

        /* ===== TOMBOL AKSI TABEL: ikon saja (nama tombol tampil saat kursor diarahkan) ===== */
        #reportTable .btn {
            width: 30px;
            height: 30px;
            padding: 0;
            justify-content: center;
            margin: 2px 2px 2px 0;
        }

        #reportTable .btn span {
            display: none;
        }

        #reportTable .btn i {
            font-size: 16px;
        }

        .grup-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #e3edfb;
            color: #1e4fa3;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .rekap-red {
            background: #fde8ec;
        }

        .rekap-amber {
            background: #fdf3e3;
        }

        .rekap-blue {
            background: #e3edfb;
        }

        .rekap-green {
            background: #e7f8f1;
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: all .3s ease;
        }

        .submenu.open {
            max-height: 1000px;
            overflow: visible;
        }

        @media (max-width:1024px) {
            .pc-sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1050;
            }

            .pc-sidebar.mobile-open {
                transform: translateX(0);
            }

            .pc-container {
                margin-left: 0 !important;
            }
        }

        .brand-text {
            font-size: 18px;
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('assets/theme/rfo.css') ?>?v=<?= @filemtime(FCPATH . 'assets/theme/rfo.css') ?: '1' ?>">
    <script src="<?= base_url('assets/theme/rfo.js') ?>?v=<?= @filemtime(FCPATH . 'assets/theme/rfo.js') ?: '1' ?>" defer></script>
    <?= view('partials/theme') ?>
</head>

<body class="text-[#37474f] dark:text-[#bfc8d6]">
    <!-- ============ SIDEBAR ============ -->
    <nav id="sidebar" class="pc-sidebar fixed top-0 left-0 h-screen w-sidebar bg-sidebar text-[#a9b7c6] z-[1030] flex flex-col">
        <!-- brand -->
        <div class="flex items-center h-header px-6 shrink-0">
            <a href="#" class="flex items-center gap-2 text-white text-2xl font-semibold">
                <span class="text-primary-500"></span>
                <span class="brand-text">Sistem Operasional <br> JWI Group</span>
            </a>
        </div>
        <?php if (session()->getFlashdata('success')) : ?>
            <div id="successAlert" class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4">
                <div class="bg-green-500 text-white rounded-xl shadow-xl overflow-hidden">
                    <div class="flex items-center gap-3 px-5 py-4">
                        <i class="ti ti-circle-check text-3xl"></i>
                        <div>
                            <h4 class="font-bold">Berhasil</h4>
                            <p class="text-sm"><?= session()->getFlashdata('success') ?></p>
                        </div>
                    </div>
                    <div class="h-1 bg-green-400">
                        <div id="progressBar" class="h-full bg-white w-full"></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
            <div id="errorAlert" class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4">
                <div class="bg-red-500 text-white rounded-xl shadow-xl overflow-hidden">
                    <div class="flex items-center gap-3 px-5 py-4">
                        <i class="ti ti-alert-circle text-3xl"></i>
                        <div>
                            <h4 class="font-bold">Gagal</h4>
                            <p class="text-sm"><?= session()->getFlashdata('error') ?></p>
                        </div>
                    </div>
                    <div class="h-1 bg-red-400">
                        <div id="progressBarError" class="h-full bg-white w-full"></div>
                    </div>
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const box = document.getElementById('errorAlert');
                    const bar = document.getElementById('progressBarError');
                    if (!box) return;
                    if (bar) {
                        bar.style.transition = 'width 4s linear';
                        setTimeout(function() {
                            bar.style.width = '0%';
                        }, 100);
                    }
                    setTimeout(function() {
                        box.style.transition = 'all .5s ease';
                        box.style.opacity = '0';
                        box.style.transform = 'translate(-50%, -20px)';
                        setTimeout(function() {
                            box.remove();
                        }, 500);
                    }, 4000);
                });
            </script>
        <?php endif; ?>
        <!-- menu -->
        <div class="flex-1 overflow-y-auto overflow-x-hidden py-2.5">
            <ul class="px-0">
                <li class="px-6 py-3 text-[11px] uppercase tracking-wide text-[#5b6b7f] font-semibold">Halaman Utama</li>
                <li>
                    <a href="<?= site_url('dashboard-manager') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white relative">
                        <span class="pc-micon w-5"><i class="ti ti-home fs-5"></i></span>
                        <span class="pc-mtext">Beranda</span>
                    </a>
                </li>
                <li class="px-6 py-3 text-[11px] uppercase tracking-wide text-[#5b6b7f] font-semibold">Data Toko JWI Group</li>

                <li class="hasmenu">
                    <a href="#" onclick="toggleSub(this);return false;" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-building-store fs-1"></i></span>
                        <span class="flex-1">Data Toko</span>
                        <i data-feather="chevron-right" class="arrow w-4 h-4 transition-transform"></i>
                    </a>
                    <ul class="submenu bg-black/20">
                        <li><a href="<?= site_url('Alfamidi') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">ALFAMIDI</a></li>
                        <li><a href="<?= site_url('Lawson') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">LAWSON</a></li>
                        <li><a href="<?= site_url('Alfamart') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">ALFAMART</a></li>
                    </ul>
                </li>
                <li class="hasmenu">
                    <a href="#" onclick="toggleSub(this);return false;" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-brand-databricks"></i></span>
                        <span class="flex-1">Data Penggunaan</span>
                        <i data-feather="chevron-right" class="arrow w-4 h-4 transition-transform"></i>
                    </a>
                    <ul class="submenu bg-black/20">
                        <li><a href="<?= site_url('DataSI') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Simcard</a></li>
                        <li><a href="<?= site_url('NMRInet') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Nomor Inet</a></li>
                    </ul>
                </li>
                <li class="hasmenu">
                    <a href="#" onclick="toggleSub(this);return false;" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-category"></i></span>
                        <span class="flex-1">Master Data</span>
                        <i data-feather="chevron-right" class="arrow w-4 h-4 transition-transform"></i>
                    </a>
                    <ul class="submenu bg-black/20">
                        <li><a href="<?= site_url('Perangkat') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Merek Perangkat</a></li>
                        <li><a href="<?= site_url('Jns_perangkat') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Jenis Perangkat</a></li>
                        <li><a href="<?= site_url('TypePerangkat') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Type Perangkat</a></li>
                        <li><a href="<?= site_url('Vendor') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Vendor Non Celullar</a></li>
                        <li><a href="<?= site_url('VendorCelulllar') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Vendor Celulllar</a></li>
                        <li><a href="<?= site_url('LayananVendor') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Layanan Vendor</a></li>
                        <li><a href="<?= site_url('DCAdmin') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">DC</a></li>
                        <li><a href="<?= site_url('MediaKoneksi') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Media Koneksi</a></li>
                        <li><a href="<?= site_url('PemilikProject') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Pemilik Projek</a></li>
                        <li><a href="<?= site_url('Pelanggan') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Kategori Pelanggan</a></li>
                        <li><a href="<?= site_url('NomorInet') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Nomor INET</a></li>
                        <li><a href="<?= site_url('QuotaSIMCARD') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Kuota Simcard</a></li>
                        <li><a href="<?= site_url('VPN') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">VPN</a></li>
                    </ul>
                </li>
                <li><a href="<?= site_url('Map') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white"><span class="pc-micon w-5"><i class="ti ti-map-pin"></i></span><span>Lokasi</span></a></li>
                <li class="px-6 py-3 text-[11px] uppercase tracking-wide text-[#5b6b7f] font-semibold">Activation</li>
                <li>
                    <a href="<?= site_url('Spk') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-file-certificate"></i></span>
                        <span>SPK</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('SuratTugas') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-file-text"></i></span>
                        <span>Surat Tugas</span>
                    </a>
                </li>
                <li class="hasmenu">
                    <a href="#" onclick="toggleSub(this);return false;" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-file-check"></i></span>
                        <span class="flex-1">BAST</span>
                        <i data-feather="chevron-right" class="arrow w-4 h-4 transition-transform"></i>
                    </a>
                    <ul class="submenu bg-black/20">
                        <li><a href="<?= site_url('BastCorporate') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Corporate</a></li>
                        <li><a href="<?= site_url('BastAlfamidi') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Alfamidi</a></li>
                        <li><a href="<?= site_url('BastLawson') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Lawson</a></li>
                        <li><a href="<?= site_url('BastAlfamart') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Alfamart</a></li>
                        <li><a href="<?= site_url('BastDandan') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Dandan</a></li>
                    </ul>
                </li>
                <li>
                    <a href="<?= site_url('PksContract') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-file-text"></i></span>
                        <span>PKS &amp; Contract</span>
                    </a>
                </li>
                <li class="px-6 py-3 text-[11px] uppercase tracking-wide text-[#5b6b7f] font-semibold">NOC Operation</li>
                <li>
                    <a href="<?= site_url('RFO') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-file-alert"></i></span>
                        <span>RFO</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('MDMaintenance') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-tool"></i></span>
                        <span>Notifikasi Maintenance</span>
                    </a>
                </li>
                <li class="hasmenu">
                    <a href="#" onclick="toggleSub(this);return false;" class="pc-link active flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-history"></i></span>
                        <span class="flex-1">Report NOC</span>
                        <i data-feather="chevron-right" class="arrow w-4 h-4 transition-transform"></i>
                    </a>
                    <ul class="submenu bg-black/20">
                        <li class="hasmenu ra-nested" data-ra-menu="daily report">
                            <a href="#" onclick="toggleSub(this);return false;" data-ra-icon="ti-clipboard-text" class="ra-nested-toggle flex items-center pl-[52px] pr-6 py-2 text-[13px] hover:text-white"><span class="flex-1">Daily Report</span><i data-feather="chevron-right" class="arrow w-4 h-4"></i></a>
                            <ul class="submenu bg-black/20">
                                <li><a href="<?= site_url('HistoryReport/alfa-grup') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">NOC Alfa Grup</a></li>
                                <li><a href="<?= site_url('HistoryReport/corp-retail') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">NOC Corp Dan Retail</a></li>
                            </ul>
                        </li>
                        <li><a href="<?= site_url('MaintenanceReport') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Maintenance Report</a></li>
                        <li><a href="<?= site_url('ReportSat') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Daily Report SAT Group</a></li>
                        <li><a href="<?= site_url('MonthlyReport') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Monthly Report</a></li>
                        <li><a href="<?= site_url('SurveyReport') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Survey Report</a></li>
                        <li><a href="<?= site_url('InstallationReport') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Installation Report</a></li>
                        <li><a href="<?= site_url('TroubleshootReport') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Troubleshoot Report</a></li>
                        <li><a href="<?= site_url('PreventiveMaintenance') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Preventive Maintenance</a></li>
                    </ul>
                </li>
                <li class="hasmenu">
                    <a href="#" onclick="toggleSub(this);return false;" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-category"></i></span>
                        <span class="flex-1">Data Teknis NOC</span>
                        <i data-feather="chevron-right" class="arrow w-4 h-4 transition-transform"></i>
                    </a>
                    <ul class="submenu bg-black/20">
                        <li><a href="<?= site_url('DataRakDC') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data Rak DC</a></li>
                        <li><a href="<?= site_url('Interkoneksi') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data Center &amp; Interkoneksi</a></li>
                        <li><a href="<?= site_url('Vlan') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data VLAN</a></li>
                        <li><a href="<?= site_url('NetMon') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">NetMon</a></li>
                        <li><a href="<?= site_url('DataRouter') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data Router</a></li>
                        <li><a href="<?= site_url('DataSwitch') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data Switch</a></li>
                        <li><a href="<?= site_url('DataOlt') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data OLT</a></li>
                        <li><a href="<?= site_url('DataCctv') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data CCTV</a></li>
                        <li><a href="<?= site_url('IpPublic') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data IP Addres</a></li>
                        <li><a href="<?= site_url('RekapDataMidi') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] text-white font-semibold">Rekap Data Toko</a></li>
                        <li><a href="<?= site_url('FtpClient') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">FTP Client</a></li>
                        <li><a href="<?= site_url('DataOdcOdp') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data ODC &amp; ODP</a></li>
                        <li><a href="<?= site_url('Kmz') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">KMZ</a></li>
                        <li><a href="<?= site_url('DevicesBackbone') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Devices Backbone</a></li>
                        <li><a href="<?= site_url('Bts') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data BTS</a></li>
                        <li><a href="<?= site_url('PelangganNoc') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data Pelanggan</a></li>
                        <li><a href="<?= site_url('VendorNoc') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data Vendor</a></li>
                        <li><a href="<?= site_url('InventoryKantor') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Asset Management</a></li>
                        <li><a href="<?= site_url('DataTopologi') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Data Topologi</a></li>
                    </ul>
                </li>
                <li class="hasmenu">
                    <a href="#" onclick="toggleSub(this);return false;" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-activity-heartbeat"></i></span>
                        <span class="flex-1">NMS JWI Group</span>
                        <i data-feather="chevron-right" class="arrow w-4 h-4 transition-transform"></i>
                    </a>
                    <ul class="submenu bg-black/20">
                        <li><a href="<?= site_url('DashboardNetmon') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Dashboard Netmon</a></li>
                        <li class="hasmenu ra-nested" data-ra-menu="device monitoring">
                            <a href="#" onclick="toggleSub(this);return false;" data-ra-icon="ti-device-desktop-analytics" class="ra-nested-toggle flex items-center pl-[52px] pr-6 py-2 text-[13px] hover:text-white"><span class="flex-1">Device Monitoring</span><i data-feather="chevron-right" class="arrow w-4 h-4"></i></a>
                            <ul class="submenu bg-black/20">
                                <li><a href="<?= site_url('DeviceMonitoring/pt/juragan-wifi-indonesia') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">PT Juragan Wifi Indonesia</a></li>
                                <li><a href="<?= site_url('DeviceMonitoring/pt/genezis-mitra-technology') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">PT Genezis Mitra Technology</a></li>
                                <li><a href="<?= site_url('DeviceMonitoring/pt/norlec-telekomunikasi-indonesia') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">PT Norlec Telekomunikasi Indonesia</a></li>
                            </ul>
                        </li>
                        <li><a href="<?= site_url('TrafficMonitoring') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Traffic Monitoring</a></li>
                        <li><a href="<?= site_url('Nms') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">NMS Management</a></li>
                        <li><a href="<?= site_url('Alert') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Alert</a></li>
                        <li><a href="<?= site_url('Screen') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Screen</a></li>
                    </ul>
                </li>
                <li>
                    <a href="<?= site_url('NetmonZte') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-router"></i></span>
                        <span>NetMon ZTE</span>
                    </a>
                </li>
                <li class="hasmenu">
                    <a href="#" onclick="toggleSub(this);return false;" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-calendar-week"></i></span>
                        <span class="flex-1">Jadwal NOC</span>
                        <i data-feather="chevron-right" class="arrow w-4 h-4 transition-transform"></i>
                    </a>
                    <ul class="submenu bg-black/20">
                        <li><a href="<?= site_url('Calendar') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Shift</a></li>
                        <li><a href="<?= site_url('Piket') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Piket</a></li>
                    </ul>
                </li>

                <li class="px-6 py-3 text-[11px] uppercase tracking-wide text-[#5b6b7f] font-semibold">Informasi</li>
                <li>
                    <a href="<?= site_url('Profile') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-user-circle"></i></span>
                        <span>Profile</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('settings') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-settings"></i></span>
                        <span>Pengguna</span>
                    </a>
                </li>
                <li>
                    <a href="<?= site_url('Logs') ?>" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
                        <span class="pc-micon w-5"><i class="ti ti-report-search"></i></span>
                        <span>Change Log</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- ============ MAIN ============ -->
    <div id="container" class="pc-container ml-sidebar min-h-screen transition-[margin] duration-200">

        <!-- HEADER -->
        <header class="pc-header sticky top-0 z-[1025] bg-white dark:bg-[#263240] h-header flex items-center px-6 shadow-[0_1px_20px_0_rgba(69,90,100,.08)]">
            <ul class="flex items-center gap-1">
                <li><a href="#" onclick="toggleSidebar();return false;" class="head-link flex items-center justify-center w-10 h-10 rounded hover:bg-gray-100 dark:hover:bg-white/5"><i data-feather="menu"></i></a></li>
            </ul>

            <ul class="flex items-center gap-1 ml-auto">
                <li class="relative dropdown">
                    <a href="#" onclick="toggleDrop(event,this)" class="head-link flex items-center justify-center w-10 h-10 rounded hover:bg-gray-100 dark:hover:bg-white/5"><i data-feather="user"></i></a>
                    <div class="dropdown-menu absolute right-0 mt-1 w-64 bg-white dark:bg-[#263240] rounded shadow-lg overflow-hidden border border-gray-100 dark:border-white/10">
                        <div class="flex items-center gap-3 px-5 py-4 bg-primary-500 text-white">
                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                <i data-feather="user" class="w-5 h-5 text-gray-500"></i>
                            </div>
                            <div>
                                <h6 class="font-medium leading-tight"><?= session('username') ?></h6>
                            </div>
                        </div>
                        <div class="py-3 px-3">
                            <button onclick="window.location.href='<?= site_url('logout') ?>'" class="w-full mt-3 bg-primary-500 hover:bg-red-600 text-white py-2 rounded flex items-center justify-center gap-2 text-sm">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </div>
                    </div>
                </li>
            </ul>
        </header>

        <div class="rfo-page p-6">
            <!-- KARTU HEADER: judul + tab kategori -->
            <div class="rfo-panel dr-head mb-5">
                <?php $kategoriIcon = ['NOC Corp Dan Retail' => 'ti-building', 'NOC Alfa Grup' => 'ti-building-store']; ?>
                <div class="dr-head-row">
                    <div class="flex items-center gap-4 min-w-0">
                        <span class="rfo-title-ic is-blue"><i class="ti ti-tool"></i></span>
                        <div class="min-w-0">
                            <div class="dr-head-judul">
                                <h1 class="rfo-title">Daily Report</h1>
                                <span class="dr-kategori"><i class="ti <?= $kategoriIcon[$kategoriAktif] ?? 'ti-category' ?>"></i><?= esc($kategoriAktif) ?></span>
                            </div>
                            <p class="rfo-subtitle">Laporan aktivitas harian tim <?= esc($kategoriAktif) ?></p>
                        </div>
                    </div>
                    <button type="button" onclick="openReportModal()" class="rfo-btn rfo-btn-blue dr-tambah">
                        <i class="ti ti-plus"></i> Tambah Report
                    </button>
                </div>

                <!-- KATEGORI HALAMAN INI: tiap kategori punya halaman sendiri (sidebar Report NOC > Daily Report),
                     jadi tab kategori tidak dipakai lagi. Tabel & card rekap tetap difilter lewat #filterKategori. -->
                <input type="hidden" id="filterKategori" value="<?= esc($kategoriAktif, 'attr') ?>">
            </div>

            <?php
            // Badge warna per shift (mengikuti warna Jadwal NOC: hijau / kuning / biru)
            $shiftBadge = [
                'Pagi'  => 'badge-paid',
                'Siang' => 'badge-pending',
                'Malam' => 'badge-service',
            ];
            $hm = static fn($t) => $t ? substr($t, 0, 5) : '-';

            // Card rekap per jenis data Shift Handover (jumlah dari database)
            $dataCards = [
                'gangguan'    => ['label' => 'Gangguan', 'icon' => 'ti-alert-triangle', 'color' => 'red', 'note' => 'Total gangguan'],
                'followup'    => ['label' => 'Follow Up', 'icon' => 'ti-bell-ringing', 'color' => 'amber', 'note' => 'Total follow up'],
                'pengiriman'  => ['label' => 'Pengiriman', 'icon' => 'ti-package', 'color' => 'blue', 'note' => 'Total pengiriman'],
                'maintenance' => ['label' => 'Maintenance', 'icon' => 'ti-tool', 'color' => 'green', 'note' => 'Total maintenance'],
            ];
            ?>

            <!-- REKAP PER JENIS DATA -->
            <div id="rekapGrid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
                <?php foreach ($dataCards as $key => $card) : ?>
                    <!-- klik card: buka Shift Handover report terbaru, tab sesuai card -->
                    <div class="rfo-stat rfo-stat-<?= $card['color'] ?> rekap-card" data-jenis="<?= $key ?>" role="link" tabindex="0" title="Buka <?= esc($card['label'], 'attr') ?> report terbaru"
                        onclick="bukaRekapCard('<?= $key ?>')" onkeydown="if (event.key === 'Enter' && event.target === this) bukaRekapCard('<?= $key ?>')">
                        <span class="rfo-stat-ic"><i class="ti <?= $card['icon'] ?>"></i></span>
                        <div class="flex-1 min-w-0">
                            <div class="rfo-stat-label">
                                <?= $card['label'] ?>
                                <span data-rekap-label="<?= $key ?>" class="dr-rekap-st"></span>
                            </div>
                            <!-- angka diganti sesuai filter Kategori di header -->
                            <div class="rfo-stat-value" data-rekap="<?= $key ?>"><?= $dataCount[$kategoriOptions[0] ?? ''][$key] ?? 0 ?></div>
                            <div class="rfo-stat-note"><?= $card['note'] ?></div>
                        </div>
                        <i class="ti ti-chart-bar rfo-stat-chart"></i>
                        <!-- titik tiga: filter & hitung per status (follow up: priority) -->
                        <button type="button" onclick="toggleStatusMenu(event, this, '<?= $key ?>')" title="<?= esc($rekapStatusList[$key][2] ?? '', 'attr') ?>" class="aksi-btn dr-rekap-menu">
                            <i class="ti ti-dots-vertical"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="card">
                <div class="card-body">

                    <!-- TOOLBAR -->
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3 flex-wrap">
                            <div id="lengthArea"></div>
                            <?php
                            // Filter Bulan: daftar bulan (YYYY-MM) dari tanggal report, terbaru di atas
                            $namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                            $opsiBulan = [];
                            foreach ($report ?? [] as $row) {
                                $tgl = (string) ($row['tanggal'] ?? '');
                                if ($tgl !== '') {
                                    $opsiBulan[substr($tgl, 0, 7)] = $namaBulan[(int) substr($tgl, 5, 2)] . ' ' . substr($tgl, 0, 4);
                                }
                            }
                            krsort($opsiBulan);
                            ?>
                            <select id="filterBulan" class="filter-select" title="Filter Bulan">
                                <option value="">Semua Bulan</option>
                                <?php foreach ($opsiBulan as $ym => $label) : ?>
                                    <option value="<?= esc($ym) ?>"><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>

                        </div>
                        <div class="flex items-center gap-3 flex-wrap">
                            <div class="rfo-search">
                                <i class="ti ti-search"></i>
                                <input type="text" id="customSearch" placeholder="Cari data..." />
                            </div>
                            <button type="button" class="rfo-ghost-btn rfo-reset"><i class="ti ti-refresh"></i> Reset</button>
                            <div id="exportArea"></div>
                        </div>
                    </div>

                    <!-- TABLE -->
                    <div class="table-scroll">
                        <table id="reportTable" class="rfo-table display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Aksi</th>
                                    <th>Tanggal</th>
                                    <th>Shift</th>
                                    <th>Kategori</th>
                                    <th>PIC Shift</th>
                                    <th>Periode</th>
                                    <?php foreach ($grupList as $g) : ?>
                                        <th class="text-center"><?= esc($g) ?></th>
                                    <?php endforeach; ?>
                                    <th>Status</th>
                                    <th>Ringkasan / Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($report)) : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($report as $row) : ?>
                                        <tr data-bulan="<?= esc(substr((string) ($row['tanggal'] ?? ''), 0, 7), 'attr') ?>">
                                            <td><?= $no++; ?></td>
                                            <td data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                data-status="<?= array_sum($grupCount[$row['id']] ?? []) > 0 ? 'Completed' : 'Draft' ?>"
                                                data-copy="<?= esc($copyText[$row['id']] ?? '', 'attr') ?>">
                                                <!-- tombol aksi seperti halaman RFO; data baris ada di atribut <td> -->
                                                <button type="button"
                                                    onclick="openReportModal(JSON.parse(this.closest('td').dataset.row))"
                                                    class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="ti ti-edit"></i> <span>Edit</span>
                                                </button>

                                                <button type="button"
                                                    onclick="confirmDelete(<?= $row['id'] ?>)"
                                                    class="btn btn-sm btn-danger" title="Hapus">
                                                    <i class="ti ti-trash"></i> <span>Hapus</span>
                                                </button>

                                                <button type="button"
                                                    onclick="openViewModal(JSON.parse(this.closest('td').dataset.row), this.closest('td').dataset.status)"
                                                    class="btn btn-sm btn-info" title="View">
                                                    <i class="ti ti-eye"></i> <span>View</span>
                                                </button>

                                                <a href="<?= site_url('HistoryReport/gangguan/' . $row['id']) ?>"
                                                    class="btn btn-sm btn-info" title="Settings (Shift Handover)">
                                                    <i class="ti ti-tool"></i> <span>Settings</span>
                                                </a>

                                                <button type="button"
                                                    onclick="duplikatReport(JSON.parse(this.closest('td').dataset.row))"
                                                    class="btn btn-sm btn-success" title="Duplikat">
                                                    <i class="ti ti-copy-plus"></i> <span>Duplikat</span>
                                                </button>

                                                <button type="button"
                                                    onclick="copyReport(this.closest('td').dataset.copy)"
                                                    class="btn btn-sm btn-success" title="Copy">
                                                    <i class="ti ti-copy"></i> <span>Copy</span>
                                                </button>
                                            </td>
                                            <td data-order="<?= esc($row['tanggal']) ?>"><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                            <td><span class="badge <?= $shiftBadge[$row['shift']] ?? 'badge-service' ?>"><?= esc($row['shift']); ?></span></td>
                                            <td class="whitespace-normal min-w-[140px]"><?= esc($row['kategori'] ?: '-'); ?></td>
                                            <td class="whitespace-normal min-w-[160px]"><?= esc($row['pic_shift']); ?></td>
                                            <td data-order="<?= esc($row['jam_mulai'] ?? '') ?>"><?= $hm($row['jam_mulai']); ?> - <?= $hm($row['jam_selesai']); ?></td>
                                            <?php foreach ($grupList as $g) : ?>
                                                <?php $n = $grupCount[$row['id']][$g] ?? 0; ?>
                                                <td class="text-center"><span class="grup-count <?= $n ? 'has' : '' ?>"><?= $n ?></span></td>
                                            <?php endforeach; ?>
                                            <?php
                                            // Draft = Shift Handover (gangguan/follow up/pengiriman/maintenance/catatan) belum diisi
                                            $isiHandover = array_sum($grupCount[$row['id']] ?? []);
                                            ?>
                                            <td>
                                                <?php if ($isiHandover > 0) : ?>
                                                    <span class="badge badge-paid"><i class="ti ti-circle-check mr-1"></i>Completed</span>
                                                <?php else : ?>
                                                    <span class="badge badge-draft"><i class="ti ti-pencil mr-1"></i>Draft</span>
                                                <?php endif; ?>
                                            </td>
                                            <?php
                                            // Lebih dari satu paragraf: tampilkan paragraf pertama + "Selengkapnya" (isi lengkap di pop up)
                                            $ringkasan = trim((string) $row['ringkasan']);
                                            $paragraf  = preg_split('/\R+/', $ringkasan, -1, PREG_SPLIT_NO_EMPTY);
                                            $paragraf  = array_values(array_filter(array_map('trim', $paragraf), 'strlen'));
                                            ?>
                                            <td class="whitespace-pre-line min-w-[320px]" data-search="<?= esc($ringkasan, 'attr') ?>" data-full="<?= esc($ringkasan, 'attr') ?>"><?php if (count($paragraf) > 1) : ?><?= esc($paragraf[0]); ?>… <button type="button" class="ringkasan-more" onclick="openRingkasanModal(this)" data-full="<?= esc($ringkasan, 'attr') ?>" data-info="<?= esc(date('d-m-Y', strtotime($row['tanggal'])) . ' · Shift ' . $row['shift'] . ' · ' . $row['pic_shift'], 'attr') ?>">Selengkapnya</button><?php else : ?><?= esc($ringkasan); ?><?php endif; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ====== POP UP TAMBAH / EDIT ====== -->
    <div id="reportModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold" id="reportModalTitle">Tambah Daily Report</h3>
                <button type="button" onclick="closeReportModal()"><i class="ti ti-x text-2xl"></i></button>
            </div>

            <form action="<?= site_url('HistoryReport/save') ?>" method="POST" id="reportForm">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="r_id">
                <input type="hidden" name="duplikat_dari" id="r_duplikat_dari">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Tanggal <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal" id="r_tanggal" required class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Shift <span class="text-red-500">*</span></label>
                        <select name="shift" id="r_shift" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Shift --</option>
                            <option value="Pagi">Pagi</option>
                            <option value="Siang">Siang</option>
                            <option value="Malam">Malam</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori" id="r_kategori" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategoriOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">PIC Shift <span class="text-red-500">*</span></label>
                        <!-- nama diambil dari data shift (jadwal_noc), seperti Jadwal Piket -->
                        <select name="pic_shift" id="r_pic_shift" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Nama --</option>
                            <?php foreach ($picOptions as $nama) : ?>
                                <option value="<?= esc($nama, 'attr') ?>"><?= esc($nama) ?></option>
                            <?php endforeach; ?>
                            <option value="__manual__">Isi Manual...</option>
                        </select>
                        <!-- muncul saat "Isi Manual" dipilih -->
                        <input type="text" name="pic_manual" id="r_pic_manual" maxlength="255" placeholder="Masukan Nama" class="w-full border rounded-lg p-3 mt-2 hidden">
                        <?php if (empty($picOptions)) : ?>
                            <p class="text-[12px] text-gray-500 mt-1">Belum ada nama di data Shift, pilih "Isi Manual" untuk mengetik nama.</p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Jam Mulai <span class="text-red-500">*</span></label>
                        <input type="time" name="jam_mulai" id="r_jam_mulai" required class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Jam Selesai <span class="text-red-500">*</span></label>
                        <input type="time" name="jam_selesai" id="r_jam_selesai" required class="w-full border rounded-lg p-3">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Ringkasan / Keterangan <span class="text-red-500">*</span></label>
                        <textarea name="ringkasan" id="r_ringkasan" rows="5" required placeholder="Masukkan ringkasan kejadian selama shift" class="w-full border rounded-lg p-3"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeReportModal()" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Batal</button>
                    <button type="submit" id="reportSubmit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ====== POP UP VIEW (data d_report) ====== -->
    <div id="viewModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4" onclick="if (event.target === this) closeViewModal()">
        <!-- tampilan sama dengan pop up Detail Data di Master Data, tanpa ID -->
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-xl overflow-hidden max-h-[90vh] flex flex-col">

            <!-- Header biru -->
            <div class="flex justify-between items-center bg-primary-500 text-white px-5 py-3">
                <h3 class="font-semibold flex items-center gap-2">
                    Detail Data Daily Report
                </h3>
                <button type="button" onclick="closeViewModal()">
                    <i class="ti ti-x text-xl"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto">

                <!-- Keterangan ringkas -->
                <div class="bg-gray-50 border border-gray-100 rounded-lg px-4 py-3 mb-5">
                    <p class="text-xs text-gray-500 mb-1">Keterangan</p>
                    <p class="text-sm font-medium" id="v_ringkas">-</p>
                </div>

                <!-- Detail data -->
                <div class="border rounded-lg divide-y">
                    <div class="flex justify-between px-4 py-2.5 text-sm">
                        <span class="text-gray-500">Tanggal</span>
                        <span class="font-medium text-right" id="v_tanggal">-</span>
                    </div>
                    <div class="flex justify-between px-4 py-2.5 text-sm">
                        <span class="text-gray-500">Shift</span>
                        <span class="font-medium text-right" id="v_shift">-</span>
                    </div>
                    <div class="flex justify-between px-4 py-2.5 text-sm">
                        <span class="text-gray-500">Kategori</span>
                        <span class="font-medium text-right" id="v_kategori">-</span>
                    </div>
                    <div class="flex justify-between px-4 py-2.5 text-sm">
                        <span class="text-gray-500">PIC Shift</span>
                        <span class="font-medium text-right" id="v_pic_shift">-</span>
                    </div>
                    <div class="flex justify-between px-4 py-2.5 text-sm">
                        <span class="text-gray-500">Periode</span>
                        <span class="font-medium text-right" id="v_periode">-</span>
                    </div>
                    <div class="flex justify-between px-4 py-2.5 text-sm items-center">
                        <span class="text-gray-500">Status</span>
                        <span><span id="v_status" class="badge"></span></span>
                    </div>
                    <div class="px-4 py-2.5 text-sm">
                        <span class="text-gray-500">Ringkasan / Keterangan</span>
                        <p class="font-medium whitespace-pre-line mt-1" id="v_ringkasan">-</p>
                    </div>
                    <div class="flex justify-between px-4 py-2.5 text-sm">
                        <span class="text-gray-500">Created At</span>
                        <span class="font-medium text-right" id="v_created">-</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ====== POP UP RINGKASAN / KETERANGAN (Selengkapnya) ====== -->
    <div id="ringkasanModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4" onclick="if (event.target === this) closeRingkasanModal()">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xl font-bold">Ringkasan / Keterangan</h3>
                    <div class="text-sm text-gray-500 mt-1" id="rk_info"></div>
                </div>
                <button type="button" onclick="closeRingkasanModal()"><i class="ti ti-x text-2xl"></i></button>
            </div>
            <div class="text-sm leading-relaxed whitespace-pre-line" id="rk_text"></div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeRingkasanModal()" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Menu status (titik tiga di card rekap); isi dibuat JS sesuai card -->
    <div id="statusMenu" class="hidden" role="menu"></div>


    <script>
        // ====== TAB KATEGORI ======
        // Tandai tab aktif lalu ubah nilai #filterKategori; handler change-nya memfilter tabel & card rekap
        function pilihKategori(tab) {
            if (tab.classList.contains('active')) return;
            document.querySelectorAll('.kategori-tab').forEach(t => {
                t.classList.toggle('active', t === tab);
                t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
            });
            $('#filterKategori').val(tab.dataset.kategori).trigger('change');
        }

        // ====== STATUS PER CARD REKAP (titik tiga di card Gangguan/Follow Up/Pengiriman/Maintenance) ======
        // REKAP_STATUS: [jenis => [kategori => [status => jumlah]]]; ikut filter Kategori di header
        const REKAP_STATUS = <?= json_encode($rekapStatus) ?>;
        const REKAP_MENU = <?= json_encode(array_map(static fn($s) => ['judul' => $s[2], 'nilai' => $s[3]], $rekapStatusList)) ?>;
        const statusTerpilih = {}; // [jenis => status], '' = semua
        let statusMenuJenis = null;

        function jumlahRekap(jenis, kategori, status) {
            const per = (REKAP_STATUS[jenis] || {})[kategori] || {};
            return status ? (per[status] || 0) : Object.values(per).reduce((a, b) => a + b, 0);
        }

        // Angka card + label status terpilih (hanya card yang statusnya dipilih)
        function renderRekapStatus() {
            const kategori = document.getElementById('filterKategori').value;
            Object.keys(statusTerpilih).forEach(jenis => {
                const st = statusTerpilih[jenis];
                document.querySelector('[data-rekap="' + jenis + '"]').textContent = jumlahRekap(jenis, kategori, st);
                document.querySelector('[data-rekap-label="' + jenis + '"]').textContent = st ? '· ' + st : '';
            });
        }

        // Isi menu sesuai card: judul, "Semua", lalu setiap status beserta jumlahnya
        function buildStatusMenu(jenis) {
            const kategori = document.getElementById('filterKategori').value;
            const cfg = REKAP_MENU[jenis];
            const aktif = statusTerpilih[jenis] || '';
            const menu = document.getElementById('statusMenu');
            menu.innerHTML = '';

            const title = document.createElement('div');
            title.className = 'aksi-title';
            title.textContent = cfg.judul;
            menu.appendChild(title);

            ['', ...cfg.nilai].forEach((st, i) => {
                if (i === 1) menu.appendChild(document.createElement('hr'));
                const b = document.createElement('button');
                b.type = 'button';
                b.className = st === aktif ? 'active' : '';
                b.innerHTML = '<span></span><span class="st-count"></span>';
                b.children[0].textContent = st || 'Semua';
                b.children[1].textContent = jumlahRekap(jenis, kategori, st);
                b.addEventListener('click', () => pilihStatusRekap(jenis, st));
                menu.appendChild(b);
            });
        }

        function toggleStatusMenu(e, btn, jenis) {
            e.stopPropagation();
            const menu = document.getElementById('statusMenu');
            const bukaUlang = menu.classList.contains('hidden') || statusMenuJenis !== jenis;
            closeStatusMenu();
            if (!bukaUlang) return;

            statusMenuJenis = jenis;
            buildStatusMenu(jenis);
            btn.classList.add('open');
            menu.classList.remove('hidden');

            // di bawah tombol, rata kanan; pindah ke atas jika mentok layar
            const r = btn.getBoundingClientRect();
            const mw = menu.offsetWidth,
                mh = menu.offsetHeight;
            let top = r.bottom + 4,
                left = Math.max(8, r.right - mw);
            if (top + mh > window.innerHeight) top = Math.max(8, r.top - mh - 4);
            menu.style.top = top + 'px';
            menu.style.left = left + 'px';
        }

        function closeStatusMenu() {
            document.getElementById('statusMenu').classList.add('hidden');
            document.querySelectorAll('.aksi-btn.open').forEach(b => b.classList.remove('open'));
            statusMenuJenis = null;
        }

        // Klik card: Shift Handover report terbaru di kategori terpilih, langsung ke tab card tsb
        const REPORT_TERBARU = <?= json_encode((object) $reportTerbaru) ?>;
        const URL_HANDOVER = "<?= site_url('HistoryReport/gangguan') ?>/";

        function bukaRekapCard(jenis) {
            const kategori = document.getElementById('filterKategori').value;
            const id = REPORT_TERBARU[kategori];
            if (!id) {
                Swal.fire({
                    icon: 'info',
                    title: 'Belum Ada Report',
                    text: 'Belum ada Daily Report untuk kategori ' + kategori + '.',
                    confirmButtonColor: '#185a82'
                });
                return;
            }
            window.location.href = URL_HANDOVER + id + (jenis === 'gangguan' ? '' : '?tab=' + jenis);
        }

        function pilihStatusRekap(jenis, status) {
            statusTerpilih[jenis] = status;
            closeStatusMenu();
            renderRekapStatus();
        }

        document.addEventListener('click', e => {
            if (!e.target.closest('#statusMenu')) closeStatusMenu();
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeStatusMenu();
        });
        window.addEventListener('scroll', closeStatusMenu, true);
        window.addEventListener('resize', closeStatusMenu);

        // ====== DUPLIKAT / COPY / DETAIL ======
        const hm = t => t ? String(t).substring(0, 5) : '-';
        const tglIndo = t => t ? t.split('-').reverse().join('-') : '-';

        // Duplikat: buka form tambah dengan isian baris ini, tanggal diganti hari ini.
        // Gangguan, follow up, pengiriman, maintenance & catatan ikut disalin di server saat disimpan.
        function duplikatReport(d) {
            // Shift otomatis maju ke shift berikutnya: Pagi -> Siang -> Malam -> Pagi
            const urutShift = ['Pagi', 'Siang', 'Malam'];
            const idx = urutShift.indexOf(d.shift);
            const shiftBaru = idx === -1 ? d.shift : urutShift[(idx + 1) % urutShift.length];
            openReportModal({
                ...d,
                id: '',
                tanggal: todayStr(),
                shift: shiftBaru
            });
            isiJamShift(shiftBaru); // jam ikut shift baru, bukan jam baris asal
            document.getElementById('r_duplikat_dari').value = d.id;
            document.getElementById('reportModalTitle').textContent = 'Duplikat Daily Report';
        }

        // Copy: salin "NOC SHIFT REPORT" (format WhatsApp, disusun di server) ke clipboard
        function copyReport(text) {
            const done = () => Swal.fire({
                icon: 'success',
                title: 'Tersalin',
                text: 'Report siap di-paste ke WhatsApp.',
                timer: 1500,
                showConfirmButton: false
            });
            const fallback = () => {
                // untuk akses lewat http non-localhost (clipboard API tidak tersedia)
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                const ok = document.execCommand('copy');
                ta.remove();
                ok ? done() : Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Data tidak dapat disalin.'
                });
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done, fallback);
            } else {
                fallback();
            }
        }

        // View: tampilkan data report (d_report) di pop up
        function openViewModal(d, status) {
            // ringkas tanpa ID (beda dengan Master Data yang menampilkan ID)
            document.getElementById('v_ringkas').textContent =
                'Daily Report ' + (d.kategori || '-') + ' · ' + tglIndo(d.tanggal) + ' · Shift ' + (d.shift || '-');
            document.getElementById('v_tanggal').textContent = tglIndo(d.tanggal);
            document.getElementById('v_shift').textContent = d.shift || '-';
            document.getElementById('v_kategori').textContent = d.kategori || '-';
            document.getElementById('v_pic_shift').textContent = d.pic_shift || '-';
            document.getElementById('v_periode').textContent = hm(d.jam_mulai) + ' - ' + hm(d.jam_selesai);
            document.getElementById('v_created').textContent = d.created_at ? tglIndo(d.created_at.substring(0, 10)) + ' ' + d.created_at.substring(11, 16) : '-';
            document.getElementById('v_ringkasan').textContent = d.ringkasan || '-';

            const st = document.getElementById('v_status');
            st.textContent = status || 'Draft';
            st.className = 'badge ' + (status === 'Completed' ? 'badge-paid' : 'badge-draft');

            document.getElementById('viewModal').classList.remove('hidden');
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
        }

        // Selengkapnya: tampilkan ringkasan / keterangan lengkap di pop up
        function openRingkasanModal(btn) {
            document.getElementById('rk_info').textContent = btn.dataset.info || '';
            document.getElementById('rk_text').textContent = btn.dataset.full || '-';
            document.getElementById('ringkasanModal').classList.remove('hidden');
        }

        function closeRingkasanModal() {
            document.getElementById('ringkasanModal').classList.add('hidden');
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeRingkasanModal();
        });
    </script>

    <script>
        // ====== POP UP TAMBAH / EDIT ======
        const URL_SAVE = "<?= site_url('HistoryReport/save') ?>";
        const URL_UPDATE = "<?= site_url('HistoryReport/update') ?>";

        function togglePicManual(focus) {
            const manual = document.getElementById('r_pic_shift').value === '__manual__';
            const inp = document.getElementById('r_pic_manual');
            inp.classList.toggle('hidden', !manual);
            inp.required = manual;
            if (manual && focus) inp.focus();
        }
        document.getElementById('r_pic_shift').addEventListener('change', () => togglePicManual(true));

        // Jam otomatis sesuai shift (masih bisa diubah manual)
        const JAM_SHIFT = {
            Pagi: ['06:00', '14:00'],
            Siang: ['14:00', '22:00'],
            Malam: ['22:00', '06:00'],
        };

        function isiJamShift(shift) {
            const jam = JAM_SHIFT[shift];
            if (!jam) return;
            document.getElementById('r_jam_mulai').value = jam[0];
            document.getElementById('r_jam_selesai').value = jam[1];
        }
        document.getElementById('r_shift').addEventListener('change', function() {
            isiJamShift(this.value);
        });

        // Pilih PIC; nama yang tidak ada lagi di data shift tetap ditampilkan (seperti Jadwal Piket)
        function setPic(nama) {
            const sel = document.getElementById('r_pic_shift');
            sel.querySelectorAll('option[data-extra]').forEach(o => o.remove());
            if (nama && ![...sel.options].some(o => o.value === nama)) {
                const opt = new Option(nama, nama);
                opt.dataset.extra = '1';
                sel.add(opt, sel.options[sel.options.length - 1]); // sebelum "Isi Manual"
            }
            sel.value = nama || '';
        }

        function todayStr() {
            const t = new Date();
            return t.getFullYear() + '-' + String(t.getMonth() + 1).padStart(2, '0') + '-' + String(t.getDate()).padStart(2, '0');
        }

        // d kosong = tambah; d berisi data baris = edit
        function openReportModal(d) {
            d = d || {};
            const isEdit = !!d.id;
            const f = document.getElementById('reportForm');
            f.reset();
            f.action = isEdit ? URL_UPDATE : URL_SAVE;
            document.getElementById('reportModalTitle').textContent = isEdit ? 'Edit Daily Report' : 'Tambah Daily Report';
            document.getElementById('reportSubmit').textContent = isEdit ? 'Update' : 'Simpan';

            document.getElementById('r_id').value = d.id || '';
            document.getElementById('r_duplikat_dari').value = '';
            document.getElementById('r_tanggal').value = d.tanggal || todayStr();
            document.getElementById('r_shift').value = d.shift || '';
            // tambah baru: kategori otomatis sesuai halaman yang sedang dibuka
            document.getElementById('r_kategori').value = d.kategori || <?= json_encode($kategoriAktif) ?>;
            setPic(d.pic_shift || '');
            document.getElementById('r_pic_manual').value = d.pic_manual || '';
            document.getElementById('r_jam_mulai').value = (d.jam_mulai || '').substring(0, 5);
            document.getElementById('r_jam_selesai').value = (d.jam_selesai || '').substring(0, 5);
            document.getElementById('r_ringkasan').value = d.ringkasan || '';
            togglePicManual(false);

            document.getElementById('reportModal').classList.remove('hidden');
        }

        function closeReportModal() {
            document.getElementById('reportModal').classList.add('hidden');
        }

        // ====== VALIDASI SEBELUM SUBMIT ======
        document.getElementById('reportForm').addEventListener('submit', function(e) {
            const wajib = ['r_tanggal', 'r_shift', 'r_kategori', 'r_pic_shift', 'r_jam_mulai', 'r_jam_selesai', 'r_ringkasan']
                .map(id => document.getElementById(id).value.trim());
            if (document.getElementById('r_pic_shift').value === '__manual__') {
                wajib.push(document.getElementById('r_pic_manual').value.trim());
            }

            if (wajib.includes('')) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Form Belum Lengkap',
                    text: 'Semua field bertanda * wajib diisi.',
                    confirmButtonColor: '#185a82'
                });
                return false;
            }
        });

        <?php
        // Gagal validasi di server: buka lagi pop up dengan isian terakhir
        $oldKeys = ['id', 'tanggal', 'shift', 'kategori', 'pic_shift', 'pic_manual', 'jam_mulai', 'jam_selesai', 'ringkasan'];
        $oldData = [];
        foreach ($oldKeys as $k) {
            $oldData[$k] = old($k, null, false);
        }
        ?>
        <?php if ($oldData['tanggal'] !== null || $oldData['shift'] !== null) : ?>
            openReportModal(<?= json_encode($oldData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
        <?php endif; ?>
    </script>

    <script>
        // ====== DELETE ======
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Data?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "<?= site_url('HistoryReport/delete/') ?>" + id;
                }
            });
        }

        function isTableEmpty(table) {
            return table.rows({
                search: 'applied'
            }).data().length === 0;
        }

        function showEmptyExportAlert() {
            Swal.fire({
                icon: 'warning',
                title: 'Data Kosong',
                text: 'Tidak ada data yang bisa diexport.',
                confirmButtonColor: '#04a9f5'
            });
        }
    </script>

    <script>
        // ---- Sidebar ----
        let collapsed = false;

        function toggleSidebar() {
            const sb = document.getElementById('sidebar'),
                c = document.getElementById('container');
            if (window.innerWidth < 1024) {
                sb.classList.toggle('mobile-open');
            } else {
                collapsed = !collapsed;
                if (collapsed) {
                    sb.style.transform = 'translateX(-100%)';
                    c.classList.remove('ml-sidebar');
                    c.style.marginLeft = '0';
                } else {
                    sb.style.transform = 'translateX(0)';
                    c.style.marginLeft = '';
                    c.classList.add('ml-sidebar');
                }
            }
        }

        function toggleDrop(e, el) {
            e.preventDefault();
            e.stopPropagation();
            const menu = el.parentElement.querySelector('.dropdown-menu');
            const isOpen = menu.classList.contains('show');
            document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
            if (!isOpen) menu.classList.add('show');
        }

        document.addEventListener('click', function(e) {
            if (window.innerWidth < 1024) {
                const sb = document.getElementById('sidebar');
                const menuBtn = e.target.closest('[onclick*="toggleSidebar"]');
                if (sb.classList.contains('mobile-open') && !sb.contains(e.target) && !menuBtn) {
                    sb.classList.remove('mobile-open');
                }
            }
            document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
        });

        function toggleSub(el) {
            const parent = el.closest('.hasmenu');
            const sub = parent.querySelector('.submenu');
            const arrow = parent.querySelector('.arrow');
            sub.classList.toggle('open');
            if (arrow) arrow.style.transform = sub.classList.contains('open') ? 'rotate(90deg)' : 'rotate(0deg)';
        }

        feather.replace();
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertBox = document.getElementById('successAlert');
            const progressBar = document.getElementById('progressBar');
            if (alertBox) {
                if (progressBar) {
                    progressBar.style.transition = "width 3s linear";
                    setTimeout(() => {
                        progressBar.style.width = "0%";
                    }, 100);
                }
                setTimeout(() => {
                    alertBox.style.transition = "all .5s ease";
                    alertBox.style.opacity = "0";
                    alertBox.style.transform = "translate(-50%, -20px)";
                    setTimeout(() => {
                        alertBox.remove();
                    }, 500);
                }, 3000);
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            const exportConfig = {
                exportOptions: {
                    columns: ':visible',
                    format: {
                        body: function(data, row, column, node) {
                            // kolom ringkasan: export teks lengkap, bukan potongan + "Selengkapnya"
                            if (node && node.dataset && node.dataset.full !== undefined) return node.dataset.full;
                            const tmp = document.createElement('div');
                            tmp.innerHTML = data;
                            return tmp.textContent.trim();
                        }
                    }
                }
            };

            const table = $('#reportTable').DataTable({
                pageLength: 10,
                lengthMenu: [
                    [10, 15, 25, 50, -1],
                    [10, 15, 25, 50, "Semua"]
                ],
                order: [],
                columnDefs: [{
                    targets: [0, 1],
                    orderable: false,
                    searchable: false
                }],
                dom: "lBfrtip",
                buttons: [{
                    extend: 'collection',
                    text: '<i class="ti ti-download"></i> Export',
                    className: 'export-toggle',
                    buttons: [{
                            extend: 'copyHtml5',
                            text: '<i class="ti ti-copy"></i> Copy',
                            title: 'Data Daily Report',
                            ...exportConfig,
                            action: function(e, dt, button, config) {
                                if (isTableEmpty(dt)) return showEmptyExportAlert();
                                $.fn.dataTable.ext.buttons.copyHtml5.action.call(this, e, dt, button, config);
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: '<i class="ti ti-file-text"></i> Export CSV',
                            title: 'Data Daily Report',
                            ...exportConfig,
                            action: function(e, dt, button, config) {
                                if (isTableEmpty(dt)) return showEmptyExportAlert();
                                $.fn.dataTable.ext.buttons.csvHtml5.action.call(this, e, dt, button, config);
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<i class="ti ti-file-spreadsheet"></i> Export Excel',
                            title: 'Data Daily Report',
                            ...exportConfig,
                            action: function(e, dt, button, config) {
                                if (isTableEmpty(dt)) return showEmptyExportAlert();
                                $.fn.dataTable.ext.buttons.excelHtml5.action.call(this, e, dt, button, config);
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            text: '<i class="ti ti-file-type-pdf"></i> Export PDF',
                            title: 'Data Daily Report',
                            orientation: 'landscape',
                            pageSize: 'A4',
                            ...exportConfig,
                            action: function(e, dt, button, config) {
                                if (isTableEmpty(dt)) return showEmptyExportAlert();
                                $.fn.dataTable.ext.buttons.pdfHtml5.action.call(this, e, dt, button, config);
                            },
                            customize: function(doc) {
                                doc.styles.tableHeader = {
                                    fillColor: '#04a9f5',
                                    color: '#fff',
                                    bold: true,
                                    alignment: 'left'
                                };
                                doc.defaultStyle.fontSize = 10;
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.5,
                                    hLineColor: () => '#e0e0e0',
                                    vLineColor: () => '#e0e0e0'
                                };
                            }
                        }
                    ]
                }],
                language: {
                    lengthMenu: "_MENU_",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 - 0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ data)",
                    emptyTable: "Data daily report belum tersedia",
                    zeroRecords: "Tidak ada data yang cocok dengan pencarian",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Selanjutnya"
                    }
                }
            });

            table.on('draw.dt order.dt search.dt', function() {
                let i = table.page.info().start;
                table.column(0, {
                    page: 'current',
                    search: 'applied',
                    order: 'applied'
                }).nodes().each(function(cell) {
                    cell.innerHTML = ++i;
                });
            });
            table.draw();

            $('#lengthArea').append($('.dataTables_length'));
            $('#exportArea').append($('.dt-buttons'));

            // Filter Kategori: kolom "Kategori" dicocokkan persis (NOC Corp Dan Retail / NOC Alfa Grup)
            const kategoriCol = $('#reportTable thead th').filter(function() {
                return $(this).text().trim() === 'Kategori';
            }).index();
            // Card rekap (gangguan, follow up, pengiriman, maintenance) per kategori
            const DATA_COUNT = <?= json_encode($dataCount) ?>;
            const TANPA_PENGIRIMAN = <?= json_encode(\App\Models\HistoryReportModel::TANPA_PENGIRIMAN) ?>;

            // Ingat tab kategori & halaman tabel terakhir (per tab browser), agar setelah
            // tambah / edit / duplikat / hapus (halaman dimuat ulang) tidak kembali ke tab pertama & halaman 1
            // (disimpan per halaman kategori, agar halaman tabel Alfa Grup & Corp Dan Retail tidak saling menimpa)
            const STATE_KEY = 'dailyReport.state.' + <?= json_encode($kategoriAktif) ?>;
            let stateAwal = null;
            try {
                stateAwal = JSON.parse(sessionStorage.getItem(STATE_KEY));
            } catch (e) {}
            const tabAwal = stateAwal && $('.kategori-tab').filter(function() {
                return this.dataset.kategori === stateAwal.kategori;
            })[0];
            if (tabAwal) pilihKategori(tabAwal);

            $('#filterKategori').on('change', function() {
                const v = this.value;
                table.column(kategoriCol).search('^' + $.fn.dataTable.util.escapeRegex(v) + '$', true, false).draw();
                $('[data-rekap]').each(function() {
                    this.textContent = (DATA_COUNT[v] || {})[this.dataset.rekap] || 0;
                });
                renderRekapStatus(); // card mengikuti status terpilih di menu titik tiga
                // Kategori tanpa Pengiriman (NOC Corp Dan Retail): card Pengiriman disembunyikan, sisa card 3 kolom
                const tanpaKirim = TANPA_PENGIRIMAN.includes(v);
                $('.rekap-card[data-jenis="pengiriman"]').toggleClass('hidden', tanpaKirim);
                $('#rekapGrid').toggleClass('xl:grid-cols-4', !tanpaKirim).toggleClass('xl:grid-cols-3', tanpaKirim);
            }).trigger('change'); // kategori aktif (terakhir dipakai / pertama) langsung terfilter saat halaman dibuka

            // Filter Bulan: cocokkan data-bulan (YYYY-MM) di <tr>
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                const bulan = $('#filterBulan').val();
                return settings.nTable.id !== 'reportTable' || !bulan || settings.aoData[dataIndex].nTr.dataset.bulan === bulan;
            });
            $('#filterBulan').on('change', function() {
                table.draw();
            });

            $('#customSearch').on('keyup', function() {
                table.search(this.value).draw();
            });
            $('#customSearch').on('keypress', function(e) {
                if (e.which === 13) table.search(this.value).draw();
            });

            // kembalikan jumlah baris & halaman terakhir (dibatasi ke halaman terakhir yang ada)
            if (stateAwal) {
                if (stateAwal.len && table.page.len() !== stateAwal.len) {
                    table.page.len(stateAwal.len).draw();
                    $('.dataTables_length select').val(stateAwal.len);
                }
                const maxHal = Math.max(table.page.info().pages - 1, 0);
                table.page(Math.min(stateAwal.page || 0, maxHal)).draw(false);
            }
            // simpan setiap kali tabel berubah (pindah tab kategori, halaman, jumlah baris)
            const simpanState = function() {
                try {
                    sessionStorage.setItem(STATE_KEY, JSON.stringify({
                        kategori: $('#filterKategori').val(),
                        page: table.page(),
                        len: table.page.len()
                    }));
                } catch (e) {}
            };
            table.on('draw.dt', simpanState);
            simpanState();
        });
    </script>

    <?php if (!session()->get('logged_in')) : ?>
        <script>
            window.location.href = "<?= base_url('/login') ?>";
        </script>
    <?php endif; ?>
</body>
<script>
    // PENGHALANG KOSMETIK SAJA — bukan security, mudah dilewati
    document.addEventListener('contextmenu', e => e.preventDefault());
    document.addEventListener('keydown', e => {
        if (e.key === 'F12') e.preventDefault();
        if (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(e.key.toUpperCase())) e.preventDefault();
        if (e.ctrlKey && e.key.toUpperCase() === 'U') e.preventDefault();
    });
</script>

</html>