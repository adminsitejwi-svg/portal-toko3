<!doctype html>
<html lang="en" class="light">

<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
    <link rel="apple-touch-icon" href="<?= base_url('favicon-N.png') ?>?v=4">
    <title>Shift Handover</title>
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

        /* Link "Selengkapnya" di kolom teks panjang */
        .ringkasan-more {
            color: #04a9f5;
            font-weight: 600;
            font-size: 12px;
            white-space: nowrap;
        }

        .ringkasan-more:hover {
            text-decoration: underline;
        }

        .brand-text {
            font-size: 18px;
        }

        /* ===== SHIFT HANDOVER: header & tab ===== */
        .ho-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #1d6fd8;
        }

        .ho-title {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.3;
        }

        .ho-sub {
            font-size: 12px;
            color: #6b7280;
            margin-top: 2px;
        }

        .ho-pic {
            font-weight: 700;
            text-transform: uppercase;
            color: #4b5563;
        }

        .ho-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 6px;
            background: #f8fafc;
            border: 1px solid #e5e9f0;
            border-radius: 12px;
        }

        .ho-tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #4b5563;
            transition: all .15s ease;
        }

        .ho-tab:hover {
            background: #fff;
        }

        .ho-tab.active {
            background: #fff;
            border-color: #e5e9f0;
            color: #1e4fa3;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .08);
        }

        .ho-count {
            min-width: 22px;
            padding: 2px 7px;
            border-radius: 6px;
            background: #eef1f5;
            color: #4b5563;
            font-size: 12px;
            text-align: center;
        }

        .ho-tab.active .ho-count {
            background: #e3edfb;
            color: #1e4fa3;
        }

        /* ===== KARTU HEADER: tab bergaris bawah di dalam kartu ===== */
        .rfo-page .ho-head {
            padding-bottom: 0;
        }

        .rfo-page .ho-head .ho-tabs {
            margin: 18px -22px 0;
            padding: 0 22px !important;
            gap: 6px;
            background: transparent !important;
            border: 0 !important;
            border-top: 1px solid var(--rf-border) !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .rfo-page .ho-head .ho-tab {
            padding: 12px 6px;
            margin-right: 14px;
            border: 0;
            border-radius: 0;
            color: var(--rf-muted);
            background: transparent !important;
            box-shadow: none;
        }

        .rfo-page .ho-head .ho-tab:hover {
            color: #2f6bff;
        }

        .rfo-page .ho-head .ho-tab.active {
            color: #2f6bff;
            box-shadow: inset 0 -2px 0 #2f6bff;
        }

        .rfo-page .ho-head .ho-count {
            border-radius: 7px;
            font-weight: 700;
        }

        .rfo-page .ho-head .ho-tab.active .ho-count {
            background: #e8efff;
            color: #2f6bff;
        }

        .dark .rfo-page .ho-head .ho-count {
            background: rgba(255, 255, 255, .06);
            color: #b8c4dc;
        }

        .dark .rfo-page .ho-head .ho-tab.active .ho-count {
            background: rgba(47, 107, 255, .18);
            color: #8fb2ff;
        }

        /* ===== TOMBOL AKSI TABEL: ikon saja (nama tombol tampil saat kursor diarahkan) ===== */
        .rfo-page .ho-table .btn {
            width: 30px;
            height: 30px;
            padding: 0;
            justify-content: center;
            margin: 2px 2px 2px 0;
        }

        .rfo-page .ho-table .btn span {
            display: none;
        }

        .rfo-page .ho-table .btn i {
            font-size: 16px;
        }

        .dark .ho-title {
            color: #e5e7eb;
        }

        .dark .ho-pic {
            color: #cbd5e1;
        }

        .dark .ho-tabs {
            background: rgba(255, 255, 255, .03);
            border-color: rgba(255, 255, 255, .08);
        }

        .dark .ho-tab {
            color: #bfc8d6;
        }

        .dark .ho-tab:hover,
        .dark .ho-tab.active {
            background: #263240;
            border-color: rgba(255, 255, 255, .1);
        }

        .dark .ho-tab.active {
            color: #7cb4ff;
        }

        .dark .ho-count {
            background: rgba(255, 255, 255, .06);
            color: #bfc8d6;
        }

        /* ===== PILIH SEMUA + HAPUS TERPILIH (kategori di HistoryReportModel::HAPUS_TERPILIH) ===== */
        .ho-cek-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
        }

        .ho-cek {
            width: 16px;
            height: 16px;
            accent-color: #dc2626;
            cursor: pointer;
            flex-shrink: 0;
        }

        .rfo-page .ho-table tbody tr.ho-terpilih>td {
            background: rgba(220, 38, 38, .07) !important;
        }

        .dark .rfo-page .ho-table tbody tr.ho-terpilih>td {
            background: rgba(248, 113, 113, .12) !important;
        }

        .ho-hapus-terpilih {
            background: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #fff !important;
        }

        .ho-hapus-terpilih:hover {
            background: #b91c1c !important;
        }

        .ho-hapus-terpilih[hidden] {
            display: none !important;
        }

        .ho-hapus-terpilih .ho-jml {
            background: rgba(255, 255, 255, .25);
            border-radius: 999px;
            padding: 0 7px;
            font-size: 12px;
            margin-left: 2px;
        }

        /* ===== Form Tambah / Edit / Duplikat selalu di depan pop up View (z 1100) ===== */
        #gangguanModal,
        #followUpModal,
        #pengirimanModal,
        #maintenanceModal,
        #aktivasiModal,
        #catatanModal {
            z-index: 1110;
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
            <?php
            $hm = static fn($t) => $t ? substr($t, 0, 5) : '-';
            $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $tglPendek = static function ($t) use ($bulan) {
                if (! $t) return '-';
                $ts = strtotime($t);
                return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
            };
            // Kolom teks panjang: lebih dari satu paragraf -> paragraf pertama + "Selengkapnya" (isi lengkap di pop up)
            $tdTeks = static function ($teks, string $label, string $info = '', string $minW = 'min-w-[240px]') {
                $teks = trim((string) $teks);
                if ($teks === '') $teks = '-';
                $paragraf = array_values(array_filter(array_map('trim', preg_split('/\R+/', $teks)), 'strlen'));
                $isi = esc($teks);
                if (count($paragraf) > 1) {
                    $isi = esc($paragraf[0]) . '… <button type="button" class="ringkasan-more" onclick="openTeksModal(this)"'
                        . ' data-full="' . esc($teks, 'attr') . '" data-label="' . esc($label, 'attr') . '" data-info="' . esc($info, 'attr') . '">Selengkapnya</button>';
                }
                return '<td class="whitespace-pre-line ' . $minW . '" data-search="' . esc($teks, 'attr') . '" data-full="' . esc($teks, 'attr') . '">' . $isi . '</td>';
            };
            // Badge warna status & priority
            $statusBadge = [
                'Resolved'    => 'badge-paid',
                'On Progress' => 'badge-service',
                'Monitoring'  => 'badge-pending',
                'Down'        => 'badge-due',
                'Pending'     => 'badge-pending',
            ];
            $priorityBadge = [
                'High'   => 'badge-due',
                'Medium' => 'badge-pending',
                'Low'    => 'badge-service',
            ];

            $kirimBadge = [
                'Requested'  => 'badge-pending',
                'Shipped'    => 'badge-service',
                'In Transit' => 'badge-service',
                'Received'   => 'badge-paid',
                'Installed'  => 'badge-paid',
                'Closed'     => 'badge-paid',
            ];

            $mtBadge = [
                'Planned'     => 'badge-service',
                'On Progress' => 'badge-pending',
                'Done'        => 'badge-paid',
                'Pending'     => 'badge-due',
            ];

            $kategoriBadge = [
                'Info'      => 'badge-service',
                'Note'      => 'badge-pending',
                'Recurring' => 'badge-paid',
            ];
            $catatanStatusBadge = [
                'Open' => 'badge-pending',
                'Done' => 'badge-paid',
            ];

            // Form yang gagal validasi di server (dibuka lagi beserta tab-nya)
            $oldForm = old('_form');
            if (in_array($oldForm, ['gangguan', 'followup', 'pengiriman', 'maintenance', 'aktivasi', 'catatan'], true)) {
                $activeTab = $oldForm;
            }

            $tabs = [
                'gangguan'   => ['icon' => '🚨', 'label' => 'Gangguan', 'count' => count($gangguan)],
                'followup'   => ['icon' => '🔔', 'label' => 'Follow Up', 'count' => count($followUp)],
                'pengiriman' => ['icon' => '📦', 'label' => 'Pengiriman', 'count' => count($pengiriman)],
                'maintenance' => ['icon' => '🛠️', 'label' => 'Maintenance', 'count' => count($maintenance)],
                'aktivasi'    => ['icon' => '⚡', 'label' => 'Aktivasi', 'count' => count($aktivasi)],
                'catatan'     => ['icon' => '📌', 'label' => 'Catatan', 'count' => count($catatan)],
            ];
            // Kategori NOC Corp Dan Retail tidak memakai Pengiriman: tab disembunyikan
            if (($adaPengiriman ?? true) === false) {
                unset($tabs['pengiriman']);
            }
            ?>

            <!-- KARTU HEADER SHIFT HANDOVER: judul + tab -->
            <div class="rfo-panel ho-head mb-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <span class="rfo-title-ic is-blue"><i class="ti ti-clipboard-text"></i></span>
                        <div>
                            <div class="ho-eyebrow">Shift Handover</div>
                            <h1 class="rfo-title"><?= esc($report['shift']); ?> · <?= $tglPendek($report['tanggal']); ?></h1>
                            <div class="ho-sub">
                                <span class="ho-pic"><?= esc($report['pic_shift']); ?></span>
                                · <?= $hm($report['jam_mulai']); ?>–<?= $hm($report['jam_selesai']); ?>
                            </div>
                        </div>
                    </div>
                    <a href="<?= \App\Models\HistoryReportModel::urlKategori($report['kategori'] ?? null) ?>" class="rfo-btn rfo-btn-gray">
                        <i class="ti ti-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- TAB -->
                <div class="ho-tabs" role="tablist">
                    <?php foreach ($tabs as $key => $t) : ?>
                        <button type="button" role="tab" data-tab="<?= $key ?>" onclick="switchTab('<?= $key ?>')"
                            class="ho-tab <?= $activeTab === $key ? 'active' : '' ?>">
                            <span><?= $t['icon'] ?></span>
                            <span><?= $t['label'] ?></span>
                            <span class="ho-count"><?= $t['count'] ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- ====== PANEL GANGGUAN ====== -->
            <div class="ho-panel <?= $activeTab === 'gangguan' ? '' : 'hidden' ?>" data-panel="gangguan">
                <div class="card">
                    <div class="card-body">

                        <!-- TOOLBAR -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="length-area"></div>
                                <!-- FILTER: data-col = indeks kolom tabel (cocok persis) -->
                                <select class="filter-select col-filter" data-col="6" title="Filter Status">
                                    <option value="">Semua Status</option>
                                    <?php foreach ($statusOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="filter-select col-filter" data-col="2" title="Filter Group">
                                    <option value="">Semua Group</option>
                                    <?php foreach ($grupOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="filter-select col-filter" data-col="7" title="Filter Priority">
                                    <option value="">Semua Priority</option>
                                    <?php foreach ($priorityOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="rfo-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" class="search-input" placeholder="Cari data..." />
                                </div>
                                <button type="button" class="rfo-ghost-btn rfo-reset"><i class="ti ti-refresh"></i> Reset</button>
                                <div class="export-area"></div>
                                <button type="button" onclick="openGangguanModal()" class="rfo-btn rfo-btn-blue">
                                    <i class="ti ti-plus"></i> Tambah
                                </button>
                            </div>
                        </div>

                        <!-- TABLE -->
                        <div class="table-scroll">
                            <table id="gangguanTable" class="ho-table rfo-table display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>Group</th>
                                        <th>Sub Group</th>
                                        <th>Customer / Site</th>
                                        <th>CID / Ticket</th>
                                        <th>Status</th>
                                        <th>Priority</th>
                                        <th>Gangguan / Problem</th>
                                        <th>Tindakan</th>
                                        <th>Next Action / Handover</th>
                                        <th>PIC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($gangguan as $row) : ?>
                                        <tr data-id="<?= (int) $row['id'] ?>">
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openViewModal('gangguan', JSON.parse(this.dataset.row))"
                                                    title="View"
                                                    class="btn btn-sm btn-info">
                                                    <i class="ti ti-eye"></i> <span>View</span>
                                                </button>

                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openGangguanModal(JSON.parse(this.dataset.row))"
                                                    title="Edit"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i> <span>Edit</span>
                                                </button>


                                                <button type="button"

                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"

                                                    onclick="duplikatData(FORM_GANGGUAN, JSON.parse(this.dataset.row))"

                                                    title="Duplikat"

                                                    class="btn btn-sm btn-success">

                                                    <i class="ti ti-copy-plus"></i> <span>Duplikat</span>

                                                </button>

                                                <button type="button"
                                                    onclick="confirmDelete('<?= site_url('HistoryReport/gangguan/delete/' . $row['id']) ?>')"
                                                    title="Hapus"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="ti ti-trash"></i> <span>Hapus</span>
                                                </button>
                                            </td>
                                            <td><?= esc($row['grup']); ?></td>
                                            <td><?= esc($row['sub_grup'] ?: '-'); ?></td>
                                            <td class="whitespace-normal min-w-[160px]"><?= esc($row['customer_site']); ?></td>
                                            <td><?= esc($row['cid_ticket'] ?: '-'); ?></td>
                                            <td><span class="badge <?= $statusBadge[$row['status']] ?? 'badge-service' ?>"><?= esc($row['status']); ?></span></td>
                                            <td><span class="badge <?= $priorityBadge[$row['priority']] ?? 'badge-service' ?>"><?= esc($row['priority']); ?></span></td>
                                            <?= $tdTeks($row['gangguan'], 'Gangguan / Problem', $row['customer_site']); ?>
                                            <?= $tdTeks($row['tindakan'], 'Tindakan', $row['customer_site']); ?>
                                            <?= $tdTeks($row['next_action'], 'Next Action / Handover', $row['customer_site']); ?>
                                            <td class="whitespace-normal min-w-[140px]"><?= esc($row['pic']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ====== PANEL FOLLOW UP ====== -->
            <div class="ho-panel <?= $activeTab === 'followup' ? '' : 'hidden' ?>" data-panel="followup">
                <div class="card">
                    <div class="card-body">

                        <!-- TOOLBAR -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="length-area"></div>
                                <!-- FILTER: data-col = indeks kolom tabel (cocok persis) -->
                                <select class="filter-select col-filter" data-col="2" title="Filter Group">
                                    <option value="">Semua Group</option>
                                    <?php foreach ($grupOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="filter-select col-filter" data-col="4" title="Filter Priority">
                                    <option value="">Semua Priority</option>
                                    <?php foreach ($priorityOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="rfo-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" class="search-input" placeholder="Cari data..." />
                                </div>
                                <button type="button" class="rfo-ghost-btn rfo-reset"><i class="ti ti-refresh"></i> Reset</button>
                                <div class="export-area"></div>
                                <button type="button" onclick="openFollowUpModal()" class="rfo-btn rfo-btn-blue">
                                    <i class="ti ti-plus"></i> Tambah
                                </button>
                            </div>
                        </div>

                        <!-- TABLE -->
                        <div class="table-scroll">
                            <table id="followUpTable" class="ho-table rfo-table display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>Group</th>
                                        <th>Customer / Site</th>
                                        <th>Priority</th>
                                        <th>Due Date</th>
                                        <th>PIC</th>
                                        <th>Issue</th>
                                        <th>Action / Next Step</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($followUp as $row) : ?>
                                        <tr data-id="<?= (int) $row['id'] ?>">
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openViewModal('followup', JSON.parse(this.dataset.row))"
                                                    title="View"
                                                    class="btn btn-sm btn-info">
                                                    <i class="ti ti-eye"></i> <span>View</span>
                                                </button>

                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openFollowUpModal(JSON.parse(this.dataset.row))"
                                                    title="Edit"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i> <span>Edit</span>
                                                </button>


                                                <button type="button"

                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"

                                                    onclick="duplikatData(FORM_FOLLOW_UP, JSON.parse(this.dataset.row))"

                                                    title="Duplikat"

                                                    class="btn btn-sm btn-success">

                                                    <i class="ti ti-copy-plus"></i> <span>Duplikat</span>

                                                </button>

                                                <button type="button"
                                                    onclick="confirmDelete('<?= site_url('HistoryReport/followup/delete/' . $row['id']) ?>')"
                                                    title="Hapus"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="ti ti-trash"></i> <span>Hapus</span>
                                                </button>
                                            </td>
                                            <td><?= esc($row['grup']); ?></td>
                                            <td class="whitespace-normal min-w-[160px]"><?= esc($row['customer_site']); ?></td>
                                            <td><span class="badge <?= $priorityBadge[$row['priority']] ?? 'badge-service' ?>"><?= esc($row['priority']); ?></span></td>
                                            <td data-order="<?= esc($row['due_date'] ?? '') ?>"><?= $row['due_date'] ? date('d-m-Y', strtotime($row['due_date'])) : '-'; ?></td>
                                            <td class="whitespace-normal min-w-[140px]"><?= esc($row['pic']); ?></td>
                                            <?= $tdTeks($row['issue'], 'Issue', $row['customer_site']); ?>
                                            <?= $tdTeks($row['action'], 'Action / Next Step', $row['customer_site']); ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ====== PANEL PENGIRIMAN ====== -->
            <div class="ho-panel <?= $activeTab === 'pengiriman' ? '' : 'hidden' ?>" data-panel="pengiriman">
                <div class="card">
                    <div class="card-body">

                        <!-- TOOLBAR -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="length-area"></div>
                                <!-- FILTER: data-col = indeks kolom tabel (cocok persis) -->
                                <select class="filter-select col-filter" data-col="2" title="Filter Group">
                                    <option value="">Semua Group</option>
                                    <?php foreach ($grupOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="filter-select col-filter" data-col="6" title="Filter Status">
                                    <option value="">Semua Status</option>
                                    <?php foreach ($pengirimanStatusOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="rfo-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" class="search-input" placeholder="Cari data..." />
                                </div>
                                <button type="button" class="rfo-ghost-btn rfo-reset"><i class="ti ti-refresh"></i> Reset</button>
                                <div class="export-area"></div>
                                <button type="button" onclick="openPengirimanModal()" class="rfo-btn rfo-btn-blue">
                                    <i class="ti ti-plus"></i> Tambah
                                </button>
                            </div>
                        </div>

                        <!-- TABLE -->
                        <div class="table-scroll">
                            <table id="pengirimanTable" class="ho-table rfo-table display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>Group</th>
                                        <th>Customer</th>
                                        <th>Device</th>
                                        <th>Tracking / Resi</th>
                                        <th>Status</th>
                                        <th>ETA</th>
                                        <th>PIC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($pengiriman as $row) : ?>
                                        <tr data-id="<?= (int) $row['id'] ?>">
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openViewModal('pengiriman', JSON.parse(this.dataset.row))"
                                                    title="View"
                                                    class="btn btn-sm btn-info">
                                                    <i class="ti ti-eye"></i> <span>View</span>
                                                </button>

                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openPengirimanModal(JSON.parse(this.dataset.row))"
                                                    title="Edit"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i> <span>Edit</span>
                                                </button>


                                                <button type="button"

                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"

                                                    onclick="duplikatData(FORM_PENGIRIMAN, JSON.parse(this.dataset.row))"

                                                    title="Duplikat"

                                                    class="btn btn-sm btn-success">

                                                    <i class="ti ti-copy-plus"></i> <span>Duplikat</span>

                                                </button>

                                                <button type="button"
                                                    onclick="confirmDelete('<?= site_url('HistoryReport/pengiriman/delete/' . $row['id']) ?>')"
                                                    title="Hapus"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="ti ti-trash"></i> <span>Hapus</span>
                                                </button>
                                            </td>
                                            <td><?= esc($row['grup']); ?></td>
                                            <td class="whitespace-normal min-w-[160px]"><?= esc($row['customer']); ?></td>
                                            <td class="whitespace-normal min-w-[160px]"><?= esc($row['device']); ?></td>
                                            <td><?= esc($row['tracking_resi'] ?: '-'); ?></td>
                                            <td><span class="badge <?= $kirimBadge[$row['status']] ?? 'badge-service' ?>"><?= esc($row['status']); ?></span></td>
                                            <td data-order="<?= esc($row['eta'] ?? '') ?>"><?= $row['eta'] ? date('d-m-Y', strtotime($row['eta'])) : '-'; ?></td>
                                            <td class="whitespace-normal min-w-[140px]"><?= esc($row['pic']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ====== PANEL MAINTENANCE ====== -->
            <div class="ho-panel <?= $activeTab === 'maintenance' ? '' : 'hidden' ?>" data-panel="maintenance">
                <div class="card">
                    <div class="card-body">

                        <!-- TOOLBAR -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="length-area"></div>
                                <!-- FILTER: data-col = indeks kolom tabel (cocok persis) -->
                                <select class="filter-select col-filter" data-col="2" title="Filter Group">
                                    <option value="">Semua Group</option>
                                    <?php foreach ($grupOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="filter-select col-filter" data-col="6" title="Filter Status">
                                    <option value="">Semua Status</option>
                                    <?php foreach ($maintenanceStatusOptions as $opt) : ?>
                                        <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="rfo-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" class="search-input" placeholder="Cari data..." />
                                </div>
                                <button type="button" class="rfo-ghost-btn rfo-reset"><i class="ti ti-refresh"></i> Reset</button>
                                <div class="export-area"></div>
                                <button type="button" onclick="openMaintenanceModal()" class="rfo-btn rfo-btn-blue">
                                    <i class="ti ti-plus"></i> Tambah
                                </button>
                            </div>
                        </div>

                        <!-- TABLE -->
                        <div class="table-scroll">
                            <table id="maintenanceTable" class="ho-table rfo-table display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>Group</th>
                                        <th>Site</th>
                                        <th>Schedule</th>
                                        <th>Status</th>
                                        <th>PIC</th>
                                        <th>Issue</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($maintenance as $row) : ?>
                                        <tr data-id="<?= (int) $row['id'] ?>">
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openViewModal('maintenance', JSON.parse(this.dataset.row))"
                                                    title="View"
                                                    class="btn btn-sm btn-info">
                                                    <i class="ti ti-eye"></i> <span>View</span>
                                                </button>

                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openMaintenanceModal(JSON.parse(this.dataset.row))"
                                                    title="Edit"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i> <span>Edit</span>
                                                </button>


                                                <button type="button"

                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"

                                                    onclick="duplikatData(FORM_MAINTENANCE, JSON.parse(this.dataset.row))"

                                                    title="Duplikat"

                                                    class="btn btn-sm btn-success">

                                                    <i class="ti ti-copy-plus"></i> <span>Duplikat</span>

                                                </button>

                                                <button type="button"
                                                    onclick="confirmDelete('<?= site_url('HistoryReport/maintenance/delete/' . $row['id']) ?>')"
                                                    title="Hapus"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="ti ti-trash"></i> <span>Hapus</span>
                                                </button>
                                            </td>
                                            <td><?= esc($row['grup']); ?></td>
                                            <td class="whitespace-normal min-w-[160px]"><?= esc($row['site']); ?></td>
                                            <td data-order="<?= esc($row['schedule']) ?>"><?= date('d-m-Y', strtotime($row['schedule'])); ?></td>
                                            <td><span class="badge <?= $mtBadge[$row['status']] ?? 'badge-service' ?>"><?= esc($row['status']); ?></span></td>
                                            <td class="whitespace-normal min-w-[140px]"><?= esc($row['pic']); ?></td>
                                            <?= $tdTeks($row['issue'], 'Issue', $row['site']); ?>
                                            <?= $tdTeks($row['action'], 'Action', $row['site']); ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ====== PANEL AKTIVASI ====== -->
            <div class="ho-panel <?= $activeTab === 'aktivasi' ? '' : 'hidden' ?>" data-panel="aktivasi">
                <div class="card">
                    <div class="card-body">

                        <!-- TOOLBAR -->
                        <?php
                        // Opsi filter aktivasi: nilai unik dari data (teks bebas, bukan pilihan tetap)
                        $opsiAktivasi = static function (string $kolom) use ($aktivasi): array {
                            $nilai = array_unique(array_filter(array_map('trim', array_column($aktivasi, $kolom)), 'strlen'));
                            natcasesort($nilai);
                            return $nilai;
                        };
                        ?>
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="length-area"></div>
                                <!-- FILTER: data-col = indeks kolom tabel (cocok persis) -->
                                <?php foreach (['id_pelanggan' => [2, 'ID Pelanggan'], 'nama_pelanggan' => [3, 'Nama Pelanggan'], 'sn' => [5, 'SN']] as $kolom => [$col, $label]) : ?>
                                    <select class="filter-select col-filter max-w-[200px]" data-col="<?= $col ?>" title="Filter <?= $label ?>">
                                        <option value="">Semua <?= $label ?></option>
                                        <?php foreach ($opsiAktivasi($kolom) as $opt) : ?>
                                            <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php endforeach; ?>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="rfo-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" class="search-input" placeholder="Cari data..." />
                                </div>
                                <button type="button" class="rfo-ghost-btn rfo-reset"><i class="ti ti-refresh"></i> Reset</button>
                                <div class="export-area"></div>
                                <button type="button" onclick="openAktivasiModal()" class="rfo-btn rfo-btn-blue">
                                    <i class="ti ti-plus"></i> Tambah
                                </button>
                            </div>
                        </div>

                        <!-- TABLE -->
                        <div class="table-scroll">
                            <table id="aktivasiTable" class="ho-table rfo-table display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>ID Pelanggan</th>
                                        <th>Nama Pelanggan</th>
                                        <th>Kapasitas (Mbps)</th>
                                        <th>SN</th>
                                        <th>Tanggal Aktivasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($aktivasi as $row) : ?>
                                        <tr data-id="<?= (int) $row['id'] ?>">
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openViewModal('aktivasi', JSON.parse(this.dataset.row))"
                                                    title="View"
                                                    class="btn btn-sm btn-info">
                                                    <i class="ti ti-eye"></i> <span>View</span>
                                                </button>

                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"
                                                    onclick="openAktivasiModal(JSON.parse(this.dataset.row))"
                                                    title="Edit"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i> <span>Edit</span>
                                                </button>


                                                <button type="button"

                                                    data-row="<?= esc(json_encode($row), 'attr') ?>"

                                                    onclick="duplikatData(FORM_AKTIVASI, JSON.parse(this.dataset.row))"

                                                    title="Duplikat"

                                                    class="btn btn-sm btn-success">

                                                    <i class="ti ti-copy-plus"></i> <span>Duplikat</span>

                                                </button>

                                                <button type="button"
                                                    onclick="confirmDelete('<?= site_url('HistoryReport/aktivasi/delete/' . $row['id']) ?>')"
                                                    title="Hapus"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="ti ti-trash"></i> <span>Hapus</span>
                                                </button>
                                            </td>
                                            <!-- data-search: nilai tanpa spasi tepi, dicocokkan persis oleh filter dropdown -->
                                            <td data-search="<?= esc(trim($row['id_pelanggan']), 'attr') ?>"><?= esc($row['id_pelanggan']); ?></td>
                                            <td data-search="<?= esc(trim($row['nama_pelanggan']), 'attr') ?>" class="whitespace-normal min-w-[160px]"><?= esc($row['nama_pelanggan']); ?></td>
                                            <td><?= esc($row['kapasitas_mbps']); ?></td>
                                            <td data-search="<?= esc(trim($row['sn']), 'attr') ?>" class="whitespace-normal min-w-[140px]"><?= esc($row['sn']); ?></td>
                                            <td data-order="<?= esc($row['tanggal_aktivasi'] ?? '') ?>"><?= $row['tanggal_aktivasi'] ? date('d-m-Y', strtotime($row['tanggal_aktivasi'])) : '-'; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ====== PANEL CATATAN ====== -->
            <div class="ho-panel <?= $activeTab === 'catatan' ? '' : 'hidden' ?>" data-panel="catatan">
                <div class="card">
                    <div class="card-body">

                        <!-- TOOLBAR -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="length-area"></div>
                                <!-- FILTER: data-col = indeks kolom tabel (cocok persis); pilihan sama dengan form catatan -->
                                <?php foreach (
                                    [
                                        [2, 'Group', $catatanGrupOptions],
                                        [3, 'Kategori', $catatanKategoriOptions],
                                        [4, 'Priority', $priorityOptions],
                                        [5, 'Status', $catatanStatusOptions],
                                    ] as [$col, $label, $opsi]
                                ) : ?>
                                    <select class="filter-select col-filter" data-col="<?= $col ?>" title="Filter <?= $label ?>">
                                        <option value="">Semua <?= $label ?></option>
                                        <?php foreach ($opsi as $opt) : ?>
                                            <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php endforeach; ?>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="rfo-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" class="search-input" placeholder="Cari data..." />
                                </div>
                                <button type="button" class="rfo-ghost-btn rfo-reset"><i class="ti ti-refresh"></i> Reset</button>
                                <div class="export-area"></div>
                                <button type="button" onclick="openCatatanModal()" class="rfo-btn rfo-btn-blue">
                                    <i class="ti ti-plus"></i> Tambah
                                </button>
                            </div>
                        </div>

                        <!-- TABLE -->
                        <div class="table-scroll">
                            <table id="catatanTable" class="ho-table rfo-table display nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Aksi</th>
                                        <th>Group</th>
                                        <th>Kategori</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Judul</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($catatan as $row) : ?>
                                        <?php $poin = \App\Models\CatatanModel::poin($row['catatan']); ?>
                                        <tr data-id="<?= (int) $row['id'] ?>">
                                            <td><?= $no++; ?></td>
                                            <td>
                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row + ['poin' => $poin]), 'attr') ?>"
                                                    onclick="openViewModal('catatan', JSON.parse(this.dataset.row))"
                                                    title="View"
                                                    class="btn btn-sm btn-info">
                                                    <i class="ti ti-eye"></i> <span>View</span>
                                                </button>

                                                <button type="button"
                                                    data-row="<?= esc(json_encode($row + ['poin' => $poin]), 'attr') ?>"
                                                    onclick="openCatatanModal(JSON.parse(this.dataset.row))"
                                                    title="Edit"
                                                    class="btn btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i> <span>Edit</span>
                                                </button>


                                                <button type="button"

                                                    data-row="<?= esc(json_encode($row + ['poin' => $poin]), 'attr') ?>"

                                                    onclick="duplikatData(FORM_CATATAN, JSON.parse(this.dataset.row))"

                                                    title="Duplikat"

                                                    class="btn btn-sm btn-success">

                                                    <i class="ti ti-copy-plus"></i> <span>Duplikat</span>

                                                </button>

                                                <button type="button"
                                                    onclick="confirmDelete('<?= site_url('HistoryReport/catatan/delete/' . $row['id']) ?>')"
                                                    title="Hapus"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="ti ti-trash"></i> <span>Hapus</span>
                                                </button>
                                            </td>
                                            <td><?= esc($row['grup']); ?></td>
                                            <td><span class="badge <?= $kategoriBadge[$row['kategori']] ?? 'badge-service' ?>"><?= esc($row['kategori']); ?></span></td>
                                            <td><span class="badge <?= $priorityBadge[$row['priority']] ?? 'badge-service' ?>"><?= esc($row['priority']); ?></span></td>
                                            <td><span class="badge <?= $catatanStatusBadge[$row['status']] ?? 'badge-service' ?>"><?= esc($row['status']); ?></span></td>
                                            <td class="whitespace-normal min-w-[180px] font-medium"><?= esc($row['judul']); ?></td>
                                            <!-- poin catatan bernomor, satu per baris -->
                                            <?php
                                            $teksPoin = '';
                                            foreach ($poin as $i => $p) {
                                                $teksPoin .= ($i ? "\n" : '') . ($i + 1) . '. ' . $p;
                                            }
                                            ?>
                                            <?= $tdTeks($teksPoin, 'Catatan', $row['judul'], 'min-w-[280px]'); ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ====== POP UP TAMBAH / EDIT CATATAN ====== -->
    <div id="catatanModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-3xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold" id="catatanModalTitle">Tambah Catatan</h3>
                <div class="flex items-center gap-3">
                    <button type="button" data-tombol-duplikat onclick="duplikatDariForm(FORM_CATATAN)" title="Buat data baru dari isian form ini" class="px-3 py-1.5 text-sm bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2"><i class="ti ti-copy-plus"></i> Duplikat</button>
                    <button type="button" onclick="closeModal('catatanModal')" title="Tutup" aria-label="Tutup" class="w-8 h-8 shrink-0 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"><i class="ti ti-x text-lg"></i></button>
                </div>
            </div>

            <form action="<?= site_url('HistoryReport/catatan/save') ?>" method="POST" id="catatanForm">
                <?= csrf_field() ?>
                <input type="hidden" name="_form" value="catatan">
                <div data-info-duplikat class="hidden mb-4 px-4 py-3 rounded-lg text-sm bg-green-50 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700"></div>
                <input type="hidden" name="id" id="c_id">
                <input type="hidden" name="report_id" value="<?= esc($report['id']) ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Group <span class="text-red-500">*</span></label>
                        <select name="grup" id="c_grup" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Group --</option>
                            <?php foreach ($catatanGrupOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori" id="c_kategori" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($catatanKategoriOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Priority <span class="text-red-500">*</span></label>
                        <select name="priority" id="c_priority" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Priority --</option>
                            <?php foreach ($priorityOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="c_status" required class="w-full border rounded-lg p-3">
                            <?php foreach ($catatanStatusOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Judul <span class="text-red-500">*</span></label>
                        <input type="text" name="judul" id="c_judul" maxlength="255" required placeholder="Masukan Judul" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Catatan <span class="text-red-500">*</span></label>
                        <!-- baris catatan ditambah lewat tombol "+ Tambah Catatan" -->
                        <div id="c_list" class="space-y-2"></div>
                        <button type="button" onclick="addCatatanRow('', true)" class="mt-2 px-3 py-2 text-sm text-blue-600 border border-blue-200 hover:bg-blue-50 rounded-lg flex items-center gap-1">
                            <i class="ti ti-plus"></i> Tambah Catatan
                        </button>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('catatanModal')" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Batal</button>
                    <button type="submit" id="catatanSubmit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ====== POP UP TAMBAH / EDIT MAINTENANCE ====== -->
    <div id="maintenanceModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-3xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold" id="maintenanceModalTitle">Tambah Maintenance</h3>
                <div class="flex items-center gap-3">
                    <button type="button" data-tombol-duplikat onclick="duplikatDariForm(FORM_MAINTENANCE)" title="Buat data baru dari isian form ini" class="px-3 py-1.5 text-sm bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2"><i class="ti ti-copy-plus"></i> Duplikat</button>
                    <button type="button" onclick="closeModal('maintenanceModal')" title="Tutup" aria-label="Tutup" class="w-8 h-8 shrink-0 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"><i class="ti ti-x text-lg"></i></button>
                </div>
            </div>

            <form action="<?= site_url('HistoryReport/maintenance/save') ?>" method="POST" id="maintenanceForm">
                <?= csrf_field() ?>
                <input type="hidden" name="_form" value="maintenance">
                <div data-info-duplikat class="hidden mb-4 px-4 py-3 rounded-lg text-sm bg-green-50 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700"></div>
                <input type="hidden" name="id" id="m_id">
                <input type="hidden" name="report_id" value="<?= esc($report['id']) ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Group <span class="text-red-500">*</span></label>
                        <select name="grup" id="m_grup" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Group --</option>
                            <?php foreach ($grupOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Site <span class="text-red-500">*</span></label>
                        <input type="text" name="site" id="m_site" maxlength="255" required placeholder="Masukan Site" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Schedule <span class="text-red-500">*</span></label>
                        <input type="date" name="schedule" id="m_schedule" required class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="m_status" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Status --</option>
                            <?php foreach ($maintenanceStatusOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">PIC <span class="text-red-500">*</span></label>
                        <input type="text" name="pic" id="m_pic" maxlength="255" required placeholder="Masukan Nama PIC" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Issue</label>
                        <textarea name="issue" id="m_issue" rows="3" placeholder="Masukan issue" class="w-full border rounded-lg p-3"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Action</label>
                        <textarea name="action" id="m_action" rows="3" placeholder="Masukan action" class="w-full border rounded-lg p-3"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('maintenanceModal')" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Batal</button>
                    <button type="submit" id="maintenanceSubmit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ====== POP UP TAMBAH / EDIT PENGIRIMAN ====== -->
    <div id="pengirimanModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-3xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold" id="pengirimanModalTitle">Tambah Pengiriman</h3>
                <div class="flex items-center gap-3">
                    <button type="button" data-tombol-duplikat onclick="duplikatDariForm(FORM_PENGIRIMAN)" title="Buat data baru dari isian form ini" class="px-3 py-1.5 text-sm bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2"><i class="ti ti-copy-plus"></i> Duplikat</button>
                    <button type="button" onclick="closeModal('pengirimanModal')" title="Tutup" aria-label="Tutup" class="w-8 h-8 shrink-0 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"><i class="ti ti-x text-lg"></i></button>
                </div>
            </div>

            <form action="<?= site_url('HistoryReport/pengiriman/save') ?>" method="POST" id="pengirimanForm">
                <?= csrf_field() ?>
                <input type="hidden" name="_form" value="pengiriman">
                <div data-info-duplikat class="hidden mb-4 px-4 py-3 rounded-lg text-sm bg-green-50 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700"></div>
                <input type="hidden" name="id" id="p_id">
                <input type="hidden" name="report_id" value="<?= esc($report['id']) ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Group <span class="text-red-500">*</span></label>
                        <select name="grup" id="p_grup" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Group --</option>
                            <?php foreach ($grupOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Customer <span class="text-red-500">*</span></label>
                        <input type="text" name="customer" id="p_customer" maxlength="255" required placeholder="Masukan Customer" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Device <span class="text-red-500">*</span></label>
                        <input type="text" name="device" id="p_device" maxlength="255" required placeholder="Masukan Device" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Tracking / Resi</label>
                        <input type="text" name="tracking_resi" id="p_tracking_resi" maxlength="255" placeholder="Masukan No. Tracking / Resi" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="p_status" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Status --</option>
                            <?php foreach ($pengirimanStatusOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">ETA</label>
                        <input type="date" name="eta" id="p_eta" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">PIC <span class="text-red-500">*</span></label>
                        <input type="text" name="pic" id="p_pic" maxlength="255" required placeholder="Masukan Nama PIC" class="w-full border rounded-lg p-3">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('pengirimanModal')" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Batal</button>
                    <button type="submit" id="pengirimanSubmit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ====== POP UP TAMBAH / EDIT GANGGUAN ====== -->
    <div id="gangguanModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-3xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold" id="gangguanModalTitle">Tambah Gangguan</h3>
                <div class="flex items-center gap-3">
                    <button type="button" data-tombol-duplikat onclick="duplikatDariForm(FORM_GANGGUAN)" title="Buat data baru dari isian form ini" class="px-3 py-1.5 text-sm bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2"><i class="ti ti-copy-plus"></i> Duplikat</button>
                    <button type="button" onclick="closeModal('gangguanModal')" title="Tutup" aria-label="Tutup" class="w-8 h-8 shrink-0 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"><i class="ti ti-x text-lg"></i></button>
                </div>
            </div>

            <form action="<?= site_url('HistoryReport/gangguan/save') ?>" method="POST" id="gangguanForm">
                <?= csrf_field() ?>
                <input type="hidden" name="_form" value="gangguan">
                <div data-info-duplikat class="hidden mb-4 px-4 py-3 rounded-lg text-sm bg-green-50 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700"></div>
                <input type="hidden" name="id" id="g_id">
                <input type="hidden" name="report_id" value="<?= esc($report['id']) ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Group <span class="text-red-500">*</span></label>
                        <select name="grup" id="g_grup" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Group --</option>
                            <?php foreach ($grupOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Sub Group</label>
                        <input type="text" name="sub_grup" id="g_sub_grup" maxlength="255" placeholder="Masukan Sub Group" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Customer / Site <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_site" id="g_customer_site" maxlength="255" required placeholder="Masukan Customer / Site" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">CID / Ticket</label>
                        <input type="text" name="cid_ticket" id="g_cid_ticket" maxlength="255" placeholder="Masukan CID / Ticket" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Status <span class="text-red-500">*</span></label>
                        <select name="status" id="g_status" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Status --</option>
                            <?php foreach ($statusOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Priority <span class="text-red-500">*</span></label>
                        <select name="priority" id="g_priority" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Priority --</option>
                            <?php foreach ($priorityOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Gangguan / Problem <span class="text-red-500">*</span></label>
                        <textarea name="gangguan" id="g_gangguan" rows="3" required placeholder="Masukan gangguan / problem" class="w-full border rounded-lg p-3"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Tindakan</label>
                        <textarea name="tindakan" id="g_tindakan" rows="3" placeholder="Masukan tindakan yang sudah dilakukan" class="w-full border rounded-lg p-3"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Next Action / Handover</label>
                        <textarea name="next_action" id="g_next_action" rows="3" placeholder="Masukan next action / handover" class="w-full border rounded-lg p-3"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">PIC <span class="text-red-500">*</span></label>
                        <input type="text" name="pic" id="g_pic" maxlength="255" required placeholder="Masukan Nama PIC" class="w-full border rounded-lg p-3">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('gangguanModal')" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Batal</button>
                    <button type="submit" id="gangguanSubmit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ====== POP UP TAMBAH / EDIT FOLLOW UP ====== -->
    <div id="followUpModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-3xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold" id="followUpModalTitle">Tambah Follow Up</h3>
                <div class="flex items-center gap-3">
                    <button type="button" data-tombol-duplikat onclick="duplikatDariForm(FORM_FOLLOW_UP)" title="Buat data baru dari isian form ini" class="px-3 py-1.5 text-sm bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2"><i class="ti ti-copy-plus"></i> Duplikat</button>
                    <button type="button" onclick="closeModal('followUpModal')" title="Tutup" aria-label="Tutup" class="w-8 h-8 shrink-0 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"><i class="ti ti-x text-lg"></i></button>
                </div>
            </div>

            <form action="<?= site_url('HistoryReport/followup/save') ?>" method="POST" id="followUpForm">
                <?= csrf_field() ?>
                <input type="hidden" name="_form" value="followup">
                <div data-info-duplikat class="hidden mb-4 px-4 py-3 rounded-lg text-sm bg-green-50 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700"></div>
                <input type="hidden" name="id" id="f_id">
                <input type="hidden" name="report_id" value="<?= esc($report['id']) ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Group <span class="text-red-500">*</span></label>
                        <select name="grup" id="f_grup" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Group --</option>
                            <?php foreach ($grupOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Customer / Site <span class="text-red-500">*</span></label>
                        <input type="text" name="customer_site" id="f_customer_site" maxlength="255" required placeholder="Masukan Customer / Site" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Priority <span class="text-red-500">*</span></label>
                        <select name="priority" id="f_priority" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Priority --</option>
                            <?php foreach ($priorityOptions as $opt) : ?>
                                <option value="<?= esc($opt, 'attr') ?>"><?= esc($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Due Date</label>
                        <input type="date" name="due_date" id="f_due_date" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">PIC <span class="text-red-500">*</span></label>
                        <input type="text" name="pic" id="f_pic" maxlength="255" required placeholder="Masukan Nama PIC" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Issue <span class="text-red-500">*</span></label>
                        <textarea name="issue" id="f_issue" rows="3" required placeholder="Masukan issue" class="w-full border rounded-lg p-3"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Action / Next Step</label>
                        <textarea name="action" id="f_action" rows="3" placeholder="Masukan action / next step" class="w-full border rounded-lg p-3"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('followUpModal')" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Batal</button>
                    <button type="submit" id="followUpSubmit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ====== POP UP TAMBAH / EDIT AKTIVASI ====== -->
    <div id="aktivasiModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-3xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold" id="aktivasiModalTitle">Tambah Aktivasi</h3>
                <div class="flex items-center gap-3">
                    <button type="button" data-tombol-duplikat onclick="duplikatDariForm(FORM_AKTIVASI)" title="Buat data baru dari isian form ini" class="px-3 py-1.5 text-sm bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2"><i class="ti ti-copy-plus"></i> Duplikat</button>
                    <button type="button" onclick="closeModal('aktivasiModal')" title="Tutup" aria-label="Tutup" class="w-8 h-8 shrink-0 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"><i class="ti ti-x text-lg"></i></button>
                </div>
            </div>

            <form action="<?= site_url('HistoryReport/aktivasi/save') ?>" method="POST" id="aktivasiForm">
                <?= csrf_field() ?>
                <input type="hidden" name="_form" value="aktivasi">
                <div data-info-duplikat class="hidden mb-4 px-4 py-3 rounded-lg text-sm bg-green-50 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700"></div>
                <input type="hidden" name="id" id="a_id">
                <input type="hidden" name="report_id" value="<?= esc($report['id']) ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">ID Pelanggan <span class="text-red-500">*</span></label>
                        <input type="text" name="id_pelanggan" id="a_id_pelanggan" maxlength="100" required placeholder="Masukan ID Pelanggan" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Nama Pelanggan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pelanggan" id="a_nama_pelanggan" maxlength="255" required placeholder="Masukan Nama Pelanggan" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="text-sm font-medium">Kapasitas (Mbps) <span class="text-red-500">*</span></label>
                        <!-- pilihan kapasitas; "Isi Manual" memunculkan input teks. Nilai yang dikirim tetap dari input a_kapasitas_mbps -->
                        <select id="a_kapasitas_pilih" onchange="pilihKapasitas()" required class="w-full border rounded-lg p-3">
                            <option value="">-- Pilih Kapasitas --</option>
                            <?php foreach (['35', '50', '100', '200'] as $kap) : ?>
                                <option value="<?= $kap ?>"><?= $kap ?> Mbps</option>
                            <?php endforeach; ?>
                            <option value="manual">Isi Manual...</option>
                        </select>
                        <input type="text" name="kapasitas_mbps" id="a_kapasitas_mbps" maxlength="50" placeholder="Masukan kapasitas, contoh: 300" class="w-full border rounded-lg p-3 mt-2 hidden">
                    </div>
                    <div>
                        <label class="text-sm font-medium">SN <span class="text-red-500">*</span></label>
                        <input type="text" name="sn" id="a_sn" maxlength="255" required placeholder="Masukan Serial Number" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Tanggal Aktivasi <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_aktivasi" id="a_tanggal_aktivasi" required class="w-full border rounded-lg p-3">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal('aktivasiModal')" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Batal</button>
                    <button type="submit" id="aktivasiSubmit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ====== POP UP VIEW (Gangguan / Follow Up / Pengiriman / Maintenance / Aktivasi / Catatan) ====== -->
    <div id="viewModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4" onclick="if (event.target === this) closeModal('viewModal')">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold" id="viewModalTitle">View</h3>
                <div class="flex items-center gap-3">
                    <button type="button" onclick="duplikatDariView()" title="Buat data baru dari data ini" class="px-3 py-1.5 text-sm bg-green-600 hover:bg-green-700 text-white rounded-lg flex items-center gap-2"><i class="ti ti-copy-plus"></i> Duplikat</button>
                    <button type="button" onclick="closeModal('viewModal')" title="Tutup" aria-label="Tutup" class="w-8 h-8 shrink-0 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"><i class="ti ti-x text-lg"></i></button>
                </div>
            </div>
            <dl id="viewModalBody" class="space-y-3"></dl>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeModal('viewModal')" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Tutup</button>
            </div>
        </div>
    </div>

    <!-- ====== POP UP TEKS LENGKAP (Selengkapnya) ====== -->
    <div id="teksModal" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4" onclick="if (event.target === this) closeModal('teksModal')">
        <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xl font-bold" id="tk_label"></h3>
                    <div class="text-sm text-gray-500 mt-1" id="tk_info"></div>
                </div>
                <button type="button" onclick="closeModal('teksModal')" title="Tutup" aria-label="Tutup" class="w-8 h-8 shrink-0 flex items-center justify-center bg-red-600 hover:bg-red-700 text-white rounded-lg"><i class="ti ti-x text-lg"></i></button>
            </div>
            <div class="text-sm leading-relaxed whitespace-pre-line break-words" id="tk_text"></div>
            <div class="flex justify-end mt-6">
                <button type="button" onclick="closeModal('teksModal')" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        // Selengkapnya: tampilkan teks lengkap kolom di pop up
        function openTeksModal(btn) {
            document.getElementById('tk_label').textContent = btn.dataset.label || '';
            document.getElementById('tk_info').textContent = btn.dataset.info || '';
            document.getElementById('tk_text').textContent = btn.dataset.full || '-';
            document.getElementById('teksModal').classList.remove('hidden');
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeModal('teksModal');
        });
    </script>

    <script>
        // ====== TAB ======
        function switchTab(key) {
            document.querySelectorAll('.ho-tab').forEach(t => t.classList.toggle('active', t.dataset.tab === key));
            document.querySelectorAll('.ho-panel').forEach(p => p.classList.toggle('hidden', p.dataset.panel !== key));
            // simpan tab di URL agar tetap terbuka saat halaman dimuat ulang
            const url = new URL(window.location);
            url.searchParams.set('tab', key);
            history.replaceState(null, '', url);
            // DataTables perlu hitung ulang lebar kolom setelah panel tampil
            if (window.jQuery && $.fn.dataTable) $.fn.dataTable.tables({
                visible: true,
                api: true
            }).columns.adjust();
        }

        // ====== POP UP VIEW (hanya baca) ======
        const VIEW_FIELDS = {
            gangguan: {
                label: 'Gangguan',
                fields: [
                    ['grup', 'Group'],
                    ['sub_grup', 'Sub Group'],
                    ['customer_site', 'Customer / Site'],
                    ['cid_ticket', 'CID / Ticket'],
                    ['status', 'Status'],
                    ['priority', 'Priority'],
                    ['gangguan', 'Gangguan / Problem'],
                    ['tindakan', 'Tindakan'],
                    ['next_action', 'Next Action / Handover'],
                    ['pic', 'PIC']
                ],
            },
            followup: {
                label: 'Follow Up',
                fields: [
                    ['grup', 'Group'],
                    ['customer_site', 'Customer / Site'],
                    ['priority', 'Priority'],
                    ['due_date', 'Due Date'],
                    ['pic', 'PIC'],
                    ['issue', 'Issue'],
                    ['action', 'Action / Next Step']
                ],
            },
            pengiriman: {
                label: 'Pengiriman',
                fields: [
                    ['grup', 'Group'],
                    ['customer', 'Customer'],
                    ['device', 'Device'],
                    ['tracking_resi', 'Tracking / Resi'],
                    ['status', 'Status'],
                    ['eta', 'ETA'],
                    ['pic', 'PIC']
                ],
            },
            maintenance: {
                label: 'Maintenance',
                fields: [
                    ['grup', 'Group'],
                    ['site', 'Site'],
                    ['schedule', 'Schedule'],
                    ['status', 'Status'],
                    ['pic', 'PIC'],
                    ['issue', 'Issue'],
                    ['action', 'Action']
                ],
            },
            aktivasi: {
                label: 'Aktivasi',
                fields: [
                    ['id_pelanggan', 'ID Pelanggan'],
                    ['nama_pelanggan', 'Nama Pelanggan'],
                    ['kapasitas_mbps', 'Kapasitas (Mbps)'],
                    ['sn', 'SN'],
                    ['tanggal_aktivasi', 'Tanggal Aktivasi']
                ],
            },
            catatan: {
                label: 'Catatan',
                fields: [
                    ['grup', 'Group'],
                    ['kategori', 'Kategori'],
                    ['priority', 'Priority'],
                    ['status', 'Status'],
                    ['judul', 'Judul'],
                    ['poin', 'Catatan']
                ],
            },
        };

        let viewAktif = null; // data yang sedang dilihat, dipakai tombol Duplikat di pop up View

        function openViewModal(jenis, d) {
            viewAktif = {
                jenis,
                d
            };
            const cfg = VIEW_FIELDS[jenis];
            document.getElementById('viewModalTitle').textContent = 'View ' + cfg.label;
            const body = document.getElementById('viewModalBody');
            body.innerHTML = '';
            cfg.fields.forEach(([key, label]) => {
                let v = d[key];
                if (Array.isArray(v)) v = v.map((p, i) => (i + 1) + '. ' + p).join('\n'); // poin catatan
                const wrap = document.createElement('div');
                const dt = document.createElement('dt');
                dt.className = 'text-xs font-semibold text-gray-500 uppercase';
                dt.textContent = label;
                const dd = document.createElement('dd');
                dd.className = 'whitespace-pre-line text-sm break-words';
                dd.textContent = (v === null || v === undefined || String(v).trim() === '') ? '-' : v;
                wrap.append(dt, dd);
                body.appendChild(wrap);
            });
            document.getElementById('viewModal').classList.remove('hidden');
        }

        // ====== POP UP TAMBAH / EDIT ======
        // Satu fungsi untuk kedua form: prefix id field g_ (gangguan) / f_ (follow up)
        function openFormModal(cfg, d) {
            d = d || {};
            const isEdit = !!d.id;
            const f = document.getElementById(cfg.form);
            f.reset();
            f.action = isEdit ? cfg.urlUpdate : cfg.urlSave;
            document.getElementById(cfg.title).textContent = (isEdit ? 'Edit ' : 'Tambah ') + cfg.label;
            document.getElementById(cfg.submit).textContent = isEdit ? 'Update' : 'Simpan';

            ['id', ...cfg.fields].forEach(k => document.getElementById(cfg.prefix + k).value = d[k] || '');
            if (cfg.fill) cfg.fill(d, isEdit);
            cfg.awal = JSON.stringify(bacaForm(cfg)); // pembanding: form Edit sudah diubah atau belum
            setModeDuplikat(cfg, false);

            document.getElementById(cfg.modal).classList.remove('hidden');
        }

        // ====== DUPLIKAT ======
        // Form duplikat = form tambah yang sudah terisi (tanpa id, jadi tersimpan sebagai data baru).
        // Dibuka dari baris tabel, pop up View, atau form Tambah / Edit. Bila dari form Tambah / Edit,
        // isian form asal disimpan di formAsal dan dibuka lagi setelah duplikat dibatalkan / disimpan.
        let modeDuplikat = false;
        let formAsal = null;
        const KUNCI_DUPLIKAT = 'shiftHandover.duplikat.<?= (int) $report['id'] ?>';

        function bacaForm(cfg) {
            const d = {};
            ['id', ...cfg.fields].forEach(k => d[k] = document.getElementById(cfg.prefix + k).value);
            if (cfg.baca) cfg.baca(d);
            return d;
        }

        function setModeDuplikat(cfg, aktif, asal = null) {
            modeDuplikat = aktif;
            formAsal = asal;
            const f = document.getElementById(cfg.form);
            document.getElementById(cfg.modal).querySelector('[data-tombol-duplikat]').classList.toggle('hidden', aktif);
            const info = f.querySelector('[data-info-duplikat]');
            info.classList.toggle('hidden', !aktif);
            if (!aktif) return;
            document.getElementById(cfg.title).textContent = 'Duplikat ' + cfg.label;
            info.textContent = 'Data ini akan disimpan sebagai data baru.' +
                (asal ? ' Form ' + (asal.d.id ? 'Edit' : 'Tambah') + ' sebelumnya ' +
                    (asal.berubah ? 'dibuka lagi setelah ini, isiannya tidak hilang.' : 'dibuka lagi jika dibatalkan.') : '');
        }

        function duplikatData(cfg, d, asal = null) {
            const salinan = Object.assign({}, d);
            delete salinan.id;
            openFormModal(cfg, salinan);
            setModeDuplikat(cfg, true, asal);
            animasiMuncul(cfg);
        }

        function duplikatDariView() {
            if (viewAktif) duplikatData(FORM_PER_JENIS[viewAktif.jenis], viewAktif.d);
        }

        function duplikatDariForm(cfg) {
            const d = bacaForm(cfg);
            const terisi = cfg.fields.some(k => k !== cfg.bawaan && d[k].trim() !== '') || (d.poin || []).some(p => p.trim() !== '');
            if (!terisi) {
                Swal.fire({
                    icon: 'info',
                    title: 'Form Masih Kosong',
                    text: 'Isi data terlebih dahulu sebelum diduplikat.',
                    confirmButtonColor: '#185a82'
                });
                return;
            }
            duplikatData(cfg, d, {
                d,
                awal: cfg.awal,
                berubah: !d.id || JSON.stringify(d) !== cfg.awal // form Tambah selalu dianggap belum tersimpan
            });
        }

        function bukaFormAsal(cfg, asal) {
            openFormModal(cfg, asal.d);
            cfg.awal = asal.awal;
            animasiMuncul(cfg);
        }

        // Pop up yang sama dipakai ulang: putar lagi animasi munculnya & kembali ke atas
        function animasiMuncul(cfg) {
            const kotak = document.getElementById(cfg.modal).firstElementChild;
            kotak.style.animation = 'none';
            void kotak.offsetWidth;
            kotak.style.animation = '';
            kotak.scrollTop = 0;
        }

        function closeModal(id) {
            // batal dari form duplikat: kembali ke form Tambah / Edit asalnya
            if (formAsal) {
                const cfg = Object.values(FORM_PER_JENIS).find(c => c.modal === id);
                if (cfg) return bukaFormAsal(cfg, formAsal);
            }
            document.getElementById(id).classList.add('hidden');
        }

        const FORM_GANGGUAN = {
            label: 'Gangguan',
            prefix: 'g_',
            modal: 'gangguanModal',
            form: 'gangguanForm',
            title: 'gangguanModalTitle',
            submit: 'gangguanSubmit',
            urlSave: "<?= site_url('HistoryReport/gangguan/save') ?>",
            urlUpdate: "<?= site_url('HistoryReport/gangguan/update') ?>",
            fields: ['grup', 'sub_grup', 'customer_site', 'cid_ticket', 'status', 'priority', 'gangguan', 'tindakan', 'next_action', 'pic'],
            wajib: ['grup', 'customer_site', 'status', 'priority', 'gangguan', 'pic'],
        };
        const FORM_FOLLOW_UP = {
            label: 'Follow Up',
            prefix: 'f_',
            modal: 'followUpModal',
            form: 'followUpForm',
            title: 'followUpModalTitle',
            submit: 'followUpSubmit',
            urlSave: "<?= site_url('HistoryReport/followup/save') ?>",
            urlUpdate: "<?= site_url('HistoryReport/followup/update') ?>",
            fields: ['grup', 'customer_site', 'priority', 'due_date', 'pic', 'issue', 'action'],
            wajib: ['grup', 'customer_site', 'priority', 'pic', 'issue'],
        };

        const FORM_PENGIRIMAN = {
            label: 'Pengiriman',
            prefix: 'p_',
            modal: 'pengirimanModal',
            form: 'pengirimanForm',
            title: 'pengirimanModalTitle',
            submit: 'pengirimanSubmit',
            urlSave: "<?= site_url('HistoryReport/pengiriman/save') ?>",
            urlUpdate: "<?= site_url('HistoryReport/pengiriman/update') ?>",
            fields: ['grup', 'customer', 'device', 'tracking_resi', 'status', 'eta', 'pic'],
            wajib: ['grup', 'customer', 'device', 'status', 'pic'],
        };

        const openGangguanModal = d => openFormModal(FORM_GANGGUAN, d);
        const openFollowUpModal = d => openFormModal(FORM_FOLLOW_UP, d);
        const openPengirimanModal = d => openFormModal(FORM_PENGIRIMAN, d);

        const FORM_MAINTENANCE = {
            label: 'Maintenance',
            prefix: 'm_',
            modal: 'maintenanceModal',
            form: 'maintenanceForm',
            title: 'maintenanceModalTitle',
            submit: 'maintenanceSubmit',
            urlSave: "<?= site_url('HistoryReport/maintenance/save') ?>",
            urlUpdate: "<?= site_url('HistoryReport/maintenance/update') ?>",
            fields: ['grup', 'site', 'schedule', 'status', 'pic', 'issue', 'action'],
            wajib: ['grup', 'site', 'schedule', 'status', 'pic'],
        };
        const openMaintenanceModal = d => openFormModal(FORM_MAINTENANCE, d);

        const FORM_AKTIVASI = {
            label: 'Aktivasi',
            prefix: 'a_',
            modal: 'aktivasiModal',
            form: 'aktivasiForm',
            title: 'aktivasiModalTitle',
            submit: 'aktivasiSubmit',
            urlSave: "<?= site_url('HistoryReport/aktivasi/save') ?>",
            urlUpdate: "<?= site_url('HistoryReport/aktivasi/update') ?>",
            fields: ['id_pelanggan', 'nama_pelanggan', 'kapasitas_mbps', 'sn', 'tanggal_aktivasi'],
            wajib: ['id_pelanggan', 'nama_pelanggan', 'kapasitas_mbps', 'sn', 'tanggal_aktivasi'],
            // edit / gagal validasi: pilih opsi yang cocok, selain itu tampilkan sebagai isi manual
            fill: function(d) {
                const nilai = String(d.kapasitas_mbps || '').trim();
                const angka = nilai.replace(/\s*mbps$/i, '');
                const ada = PILIHAN_KAPASITAS.includes(angka);
                document.getElementById('a_kapasitas_pilih').value = nilai === '' ? '' : (ada ? angka : 'manual');
                if (ada) document.getElementById('a_kapasitas_mbps').value = angka;
                pilihKapasitas(false);
            },
        };
        const openAktivasiModal = d => openFormModal(FORM_AKTIVASI, d);

        // Kapasitas (Mbps): dropdown 35/50/100/200 atau isi manual (input teks wajib diisi hanya saat manual)
        const PILIHAN_KAPASITAS = ['35', '50', '100', '200'];

        function pilihKapasitas(focus = true) {
            const sel = document.getElementById('a_kapasitas_pilih');
            const input = document.getElementById('a_kapasitas_mbps');
            const manual = sel.value === 'manual';
            input.classList.toggle('hidden', !manual);
            input.required = manual;
            if (manual) {
                // nilai pilihan sebelumnya jangan terbawa ke isian manual
                if (focus && PILIHAN_KAPASITAS.includes(input.value)) input.value = '';
                if (focus) input.focus();
            } else {
                input.value = sel.value;
            }
        }

        // ====== CATATAN: beberapa baris poin catatan ======
        function addCatatanRow(value, focus) {
            const list = document.getElementById('c_list');
            const row = document.createElement('div');
            row.className = 'catatan-row flex items-start gap-2';
            row.innerHTML =
                '<span class="catatan-no w-6 pt-3 text-sm text-gray-500 text-right"></span>' +
                '<textarea name="catatan[]" rows="2" placeholder="Masukan catatan" class="flex-1 border rounded-lg p-3"></textarea>' +
                '<button type="button" title="Hapus baris" class="mt-2 w-9 h-9 flex items-center justify-center text-red-500 hover:bg-red-50 rounded-lg">' +
                '<i class="ti ti-x"></i></button>';
            row.querySelector('textarea').value = value || '';
            row.querySelector('button').onclick = () => {
                row.remove();
                if (!list.children.length) addCatatanRow(''); // minimal satu baris
                renumberCatatan();
            };
            list.appendChild(row);
            renumberCatatan();
            if (focus) row.querySelector('textarea').focus();
        }

        function renumberCatatan() {
            document.querySelectorAll('#c_list .catatan-no').forEach((el, i) => el.textContent = (i + 1) + '.');
        }

        const FORM_CATATAN = {
            label: 'Catatan',
            prefix: 'c_',
            modal: 'catatanModal',
            form: 'catatanForm',
            title: 'catatanModalTitle',
            submit: 'catatanSubmit',
            urlSave: "<?= site_url('HistoryReport/catatan/save') ?>",
            urlUpdate: "<?= site_url('HistoryReport/catatan/update') ?>",
            fields: ['grup', 'kategori', 'priority', 'status', 'judul'],
            wajib: ['grup', 'kategori', 'priority', 'status', 'judul'],
            fill: function(d) {
                if (!d.status) document.getElementById('c_status').value = 'Open';
                // edit: d.poin dari tabel; gagal validasi: d.catatan berupa array input lama
                const poin = Array.isArray(d.catatan) ? d.catatan : (d.poin || []);
                document.getElementById('c_list').innerHTML = '';
                (poin.length ? poin : ['']).forEach(p => addCatatanRow(p));
            },
            bawaan: 'status', // sudah terisi "Open" sejak form dibuka
            baca: d => d.poin = [...document.querySelectorAll('#c_list textarea')].map(t => t.value),
            // minimal satu poin catatan terisi
            check: () => [...document.querySelectorAll('#c_list textarea')].some(t => t.value.trim() !== ''),
        };
        const openCatatanModal = d => openFormModal(FORM_CATATAN, d);

        const FORM_PER_JENIS = {
            gangguan: FORM_GANGGUAN,
            followup: FORM_FOLLOW_UP,
            pengiriman: FORM_PENGIRIMAN,
            maintenance: FORM_MAINTENANCE,
            aktivasi: FORM_AKTIVASI,
            catatan: FORM_CATATAN,
        };

        // ====== VALIDASI SEBELUM SUBMIT ======
        Object.entries(FORM_PER_JENIS).forEach(([jenis, cfg]) => {
            document.getElementById(cfg.form).addEventListener('submit', function(e) {
                const kosong = cfg.wajib.some(k => document.getElementById(cfg.prefix + k).value.trim() === '') ||
                    (cfg.check && !cfg.check());
                if (kosong) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Form Belum Lengkap',
                        text: 'Semua field bertanda * wajib diisi.',
                        confirmButtonColor: '#185a82'
                    });
                    return false;
                }
                // halaman dimuat ulang setelah simpan: titipkan isian form asal agar bisa dibuka lagi
                sessionStorage.removeItem(KUNCI_DUPLIKAT);
                if (modeDuplikat) sessionStorage.setItem(KUNCI_DUPLIKAT, JSON.stringify({
                    jenis,
                    asal: formAsal
                }));
            });
        });

        <?php
        // Gagal validasi di server: buka lagi pop up dengan isian terakhir
        $oldKeys = ['id', 'grup', 'sub_grup', 'customer_site', 'cid_ticket', 'status', 'priority', 'gangguan', 'tindakan', 'next_action', 'pic', 'due_date', 'issue', 'action', 'customer', 'device', 'tracking_resi', 'eta', 'site', 'schedule', 'kategori', 'judul', 'catatan', 'id_pelanggan', 'nama_pelanggan', 'kapasitas_mbps', 'sn', 'tanggal_aktivasi'];
        $oldData = [];
        foreach ($oldKeys as $k) {
            $oldData[$k] = old($k, null, false);
        }
        ?>
        <?php if ($oldForm === 'gangguan') : ?>
            openGangguanModal(<?= json_encode($oldData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
        <?php elseif ($oldForm === 'followup') : ?>
            openFollowUpModal(<?= json_encode($oldData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
        <?php elseif ($oldForm === 'pengiriman') : ?>
            openPengirimanModal(<?= json_encode($oldData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
        <?php elseif ($oldForm === 'maintenance') : ?>
            openMaintenanceModal(<?= json_encode($oldData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
        <?php elseif ($oldForm === 'aktivasi') : ?>
            openAktivasiModal(<?= json_encode($oldData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
        <?php elseif ($oldForm === 'catatan') : ?>
            openCatatanModal(<?= json_encode($oldData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
        <?php endif; ?>

        // Lanjutan form duplikat setelah halaman dimuat ulang
        (function() {
            const titipan = JSON.parse(sessionStorage.getItem(KUNCI_DUPLIKAT) || 'null');
            sessionStorage.removeItem(KUNCI_DUPLIKAT);
            const gagal = <?= json_encode($oldForm ?: null, JSON_HEX_TAG) ?>;
            const berhasil = <?= session()->getFlashdata('success') ? 'true' : 'false' ?>;
            if (gagal && FORM_PER_JENIS[gagal]) FORM_PER_JENIS[gagal].awal = null; // isian ini belum tersimpan
            if (!titipan) return;
            const cfg = FORM_PER_JENIS[titipan.jenis];
            if (gagal === titipan.jenis) setModeDuplikat(cfg, true, titipan.asal); // ditolak server: tetap form duplikat
            else if (berhasil && titipan.asal && titipan.asal.berubah) bukaFormAsal(cfg, titipan.asal);
        })();
    </script>

    <script>
        // ====== DELETE ======
        function confirmDelete(url) {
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
                    window.location.href = url;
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
        // ====== PILIH SEMUA + HAPUS TERPILIH (kategori di HistoryReportModel::HAPUS_TERPILIH) ======
        const HAPUS_TERPILIH = <?= ! empty($hapusTerpilih) ? 'true' : 'false' ?>;

        // checkbox di kolom No (indeks kolom lain tidak bergeser -> filter & export tetap)
        function pasangCheckbox(tableId) {
            const tbl = document.getElementById(tableId);
            const th = tbl.querySelector('thead th');
            th.innerHTML = '<label class="ho-cek-wrap" title="Pilih semua"><input type="checkbox" class="ho-cek ho-cek-semua"><span>No</span></label>';
            tbl.querySelectorAll('tbody tr[data-id]').forEach(function(tr) {
                const td = tr.cells[0];
                const no = td.textContent.trim();
                td.innerHTML = '<label class="ho-cek-wrap"><input type="checkbox" class="ho-cek ho-cek-baris" value="' + tr.dataset.id + '"><span class="ho-no"></span></label>';
                td.querySelector('.ho-no').textContent = no;
            });
        }

        function aktifkanHapusTerpilih(table, $panel) {
            const tab = $panel.data('panel');
            const $btn = $('<button type="button" class="rfo-btn ho-hapus-terpilih" hidden>' +
                '<i class="ti ti-trash"></i> Hapus Terpilih <span class="ho-jml">0</span></button>');
            $panel.find('.rfo-btn-blue').first().before($btn);
            const $semua = $(table.table().header()).find('.ho-cek-semua');

            // baris yang lolos filter/pencarian (semua halaman tabel)
            const barisTampil = () => $(table.rows({
                search: 'applied'
            }).nodes());
            const terpilih = () => barisTampil().find('.ho-cek-baris:checked');

            function segarkan() {
                const total = barisTampil().find('.ho-cek-baris').length;
                const n = terpilih().length;
                $semua.prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
                $btn.prop('hidden', n === 0).find('.ho-jml').text(n);
                $(table.rows().nodes()).each(function() {
                    this.classList.toggle('ho-terpilih', $(this).find('.ho-cek-baris').prop('checked'));
                });
            }

            $semua.on('click', function(e) {
                e.stopPropagation(); // jangan memicu urutkan kolom
                barisTampil().find('.ho-cek-baris').prop('checked', this.checked);
                segarkan();
            });
            $(table.table().header()).find('.ho-cek-wrap').on('click', e => e.stopPropagation());
            $(table.table().body()).on('change', '.ho-cek-baris', segarkan);
            table.on('search.dt', () => setTimeout(segarkan));

            $btn.on('click', function() {
                const ids = terpilih().map(function() {
                    return this.value;
                }).get();
                if (!ids.length) return;
                Swal.fire({
                    title: 'Hapus ' + ids.length + ' Data?',
                    text: 'Data terpilih yang dihapus tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus ' + ids.length + ' Data!',
                    cancelButtonText: 'Batal'
                }).then(function(r) {
                    if (!r.isConfirmed) return;
                    const f = document.createElement('form');
                    f.method = 'post';
                    f.action = '<?= site_url('HistoryReport') ?>/' + tab + '/hapus-terpilih';
                    const isi = {
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>',
                        report_id: '<?= (int) $report['id'] ?>'
                    };
                    Object.keys(isi).forEach(function(k) {
                        f.insertAdjacentHTML('beforeend', '<input type="hidden">');
                        f.lastChild.name = k;
                        f.lastChild.value = isi[k];
                    });
                    ids.forEach(function(id) {
                        f.insertAdjacentHTML('beforeend', '<input type="hidden" name="ids[]">');
                        f.lastChild.value = id;
                    });
                    document.body.appendChild(f);
                    f.submit();
                });
            });
            segarkan();
        }
    </script>

    <script>
        $(document).ready(function() {
            const exportConfig = {
                exportOptions: {
                    columns: (idx) => idx !== 1, // tanpa kolom Aksi
                    format: {
                        body: function(data, row, column, node) {
                            // kolom teks panjang: export teks lengkap, bukan potongan + "Selengkapnya"
                            if (node && node.dataset && node.dataset.full !== undefined) return node.dataset.full;
                            const tmp = document.createElement('div');
                            tmp.innerHTML = data;
                            return tmp.textContent.trim();
                        }
                    }
                }
            };

            // tombol export dengan cek data kosong
            function exportBtn(ext, text, title, extra) {
                return {
                    extend: ext,
                    text: text,
                    title: title,
                    ...exportConfig,
                    ...(extra || {}),
                    action: function(e, dt, button, config) {
                        if (isTableEmpty(dt)) return showEmptyExportAlert();
                        $.fn.dataTable.ext.buttons[ext].action.call(this, e, dt, button, config);
                    }
                };
            }

            // Inisialisasi satu tabel beserta toolbar di panelnya
            function initTable(tableId, title, emptyText) {
                const $panel = $('#' + tableId).closest('.ho-panel');
                if (HAPUS_TERPILIH) pasangCheckbox(tableId);

                const table = $('#' + tableId).DataTable({
                    pageLength: 10,
                    lengthMenu: [
                        [10, 15, 25, 50, -1],
                        [10, 15, 25, 50, "Semua"]
                    ],
                    order: [],
                    autoWidth: false,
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
                        buttons: [
                            exportBtn('copyHtml5', '<i class="ti ti-copy"></i> Copy', title),
                            exportBtn('csvHtml5', '<i class="ti ti-file-text"></i> Export CSV', title),
                            exportBtn('excelHtml5', '<i class="ti ti-file-spreadsheet"></i> Export Excel', title),
                            exportBtn('pdfHtml5', '<i class="ti ti-file-type-pdf"></i> Export PDF', title, {
                                orientation: 'landscape',
                                pageSize: 'A4',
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
                            })
                        ]
                    }],
                    language: {
                        lengthMenu: "_MENU_",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 - 0 dari 0 data",
                        infoFiltered: "(disaring dari _MAX_ data)",
                        emptyTable: emptyText,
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
                        const no = cell.querySelector('.ho-no'); // ada checkbox: ganti angkanya saja
                        if (no) no.textContent = ++i;
                        else cell.innerHTML = ++i;
                    });
                });
                table.draw();
                if (HAPUS_TERPILIH) aktifkanHapusTerpilih(table, $panel);

                // pindahkan kontrol bawaan DataTables ke toolbar panel ini
                const $wrap = $('#' + tableId + '_wrapper');
                $panel.find('.length-area').append($wrap.find('.dataTables_length'));
                $panel.find('.export-area').append($wrap.find('.dt-buttons'));

                const $search = $panel.find('.search-input');
                $search.on('keyup', function() {
                    table.search(this.value).draw();
                });
                $search.on('keypress', function(e) {
                    if (e.which === 13) table.search(this.value).draw();
                });

                // Filter dropdown (cocok persis pada kolom data-col)
                $panel.find('.col-filter').on('change', function() {
                    const re = this.value ? '^' + $.fn.dataTable.util.escapeRegex(this.value) + '$' : '';
                    table.column($(this).data('col')).search(re, true, false).draw();
                });
            }

            initTable('gangguanTable', 'Data Gangguan', 'Data gangguan belum tersedia');
            initTable('followUpTable', 'Data Follow Up', 'Data follow up belum tersedia');
            initTable('pengirimanTable', 'Data Pengiriman', 'Data pengiriman belum tersedia');
            initTable('maintenanceTable', 'Data Maintenance', 'Data maintenance belum tersedia');
            initTable('aktivasiTable', 'Data Aktivasi', 'Data aktivasi belum tersedia');
            initTable('catatanTable', 'Data Catatan', 'Data catatan belum tersedia');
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