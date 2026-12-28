    <!doctype html>
    <html lang="en" class="light">

    <head>
        <meta charset="utf-8" />
        <title>Beranda</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <link rel="icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
        <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
        <link rel="apple-touch-icon" href="<?= base_url('favicon-N.png') ?>?v=4">
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
        <!-- Feather icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

        <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

        <!-- Font Awesome (for brand & solid icons) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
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
                            success: {
                                500: '#1de9b6',
                                600: '#1bd1a3'
                            },
                            warning: {
                                500: '#f4c22b'
                            },
                            danger: {
                                500: '#f44236',
                                600: '#e23b30'
                            },
                            purple: {
                                500: '#7759de'
                            },
                            sidebar: '#1c232f',
                            sidebaractive: '#04a9f5',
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

            .dark body,
            body.darkbody {
                background: #1d2630;
            }

            /* scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
                height: 6px
            }

            ::-webkit-scrollbar-thumb {
                background: #b9c1c9;
                border-radius: 3px
            }

            .dark ::-webkit-scrollbar-thumb {
                background: #3a4658
            }

            /* card */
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

            .card-header {
                padding: 20px 25px;
                border-bottom: 1px solid #f1f1f1;
            }

            .dark .card-header {
                border-color: #37404c
            }

            .card-header h5 {
                font-size: 16px;
                font-weight: 500;
                margin: 0;
                color: #37474f
            }

            .dark .card-header h5 {
                color: #e7eaf0
            }

            .card-body {
                padding: 25px
            }

            /* sidebar transition */
            .pc-sidebar {
                transition: transform .25s ease, width .25s ease
            }

            .pc-link.active {
                color: #fff !important;
            }

            .pc-link.active .pc-micon {
                color: #04a9f5
            }

            /* dropdown */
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

            .custom-scroll::-webkit-scrollbar {
                width: 6px;
            }

            .custom-scroll::-webkit-scrollbar-track {
                background: transparent;
            }

            .custom-scroll::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 9999px;
            }

            .custom-scroll::-webkit-scrollbar-thumb:hover {
                background: #94a3b8;
            }

            .dark .custom-scroll::-webkit-scrollbar-thumb {
                background: #475569;
            }

            .dark .custom-scroll::-webkit-scrollbar-thumb:hover {
                background: #64748b;
            }

            .brand-text {
                font-size: 18px;
            }

            .vendor-card table td,
            .vendor-card table th {
                white-space: nowrap;
            }

            .vendor-card .custom-scroll {
                scrollbar-width: thin;
            }

            /* ===== BERANDA (referensi: public/d/tampilan beranda.jpg) ===== */
            .db-page {
                position: relative;
                min-height: calc(100vh - 74px);
                overflow: hidden;
                font-family: 'Inter', sans-serif;
            }

            .db-page>*:not(.db-latar) {
                position: relative;
                z-index: 1;
            }

            /* Judul halaman di bagian atas konten (sama dengan judul halaman index lain, mis. RFO) */
            .db-judul {
                display: flex;
                align-items: center;
                gap: 16px;
                margin-bottom: 24px;
            }

            .db-judul-ic {
                width: 56px;
                height: 56px;
                border-radius: 16px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 auto;
                font-size: 28px;
                color: #fff;
                background: linear-gradient(135deg, #3b82f6, #2f6bff);
                box-shadow: 0 8px 20px rgba(47, 107, 255, .3);
            }

            .db-judul-top b {
                display: block;
                font-size: 24px;
                font-weight: 800;
                color: var(--ra-heading);
                line-height: 1.2;
            }

            .db-judul-top small {
                display: block;
                margin-top: 2px;
                font-size: 14px;
                color: var(--ra-muted);
            }

            /* kartu umum */
            .db-card {
                display: block;
                border: 1px solid var(--ra-border);
                border-radius: 14px;
                background: var(--ra-card);
                box-shadow: 0 6px 22px rgba(31, 42, 68, .07);
            }

            /* kartu toko */
            .db-toko-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
                margin-bottom: 18px;
            }

            .db-toko {
                overflow: hidden;
                transition: transform .2s, box-shadow .2s;
            }

            .db-toko:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 26px rgba(31, 42, 68, .12);
            }

            .db-toko-atas {
                position: relative;
                display: flex;
                align-items: flex-start;
                gap: 16px;
                padding: 16px 18px 18px;
                min-height: 92px;
            }

            .db-toko-ic {
                flex: none;
                display: grid;
                place-items: center;
                width: 40px;
                height: 40px;
                border-radius: 11px;
                font-size: 24px;
                color: #fff;
            }

            .db-toko-ic.is-ungu {
                background: linear-gradient(135deg, #a855f7, #7c3aed);
            }

            .db-toko-ic.is-oranye {
                background: linear-gradient(135deg, #fb923c, #ea580c);
            }

            .db-toko-nama {
                font-size: 17px;
                font-weight: 800;
                color: var(--ra-heading);
            }

            .db-toko-angka {
                font-size: 28px;
                font-weight: 800;
                line-height: 1;
                color: var(--ra-heading);
            }

            .db-toko-hias {
                position: absolute;
                right: 22px;
                top: 50%;
                transform: translateY(-50%);
                font-size: 84px;
                color: #2f6bff;
                opacity: .08;
                pointer-events: none;
            }

            .db-toko-bawah {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 9px 12px;
                font-size: 12.5px;
                color: var(--ra-muted);
                border-top: 1px solid var(--ra-border);
            }

            .db-toko-bawah b {
                color: var(--ra-heading);
            }

            .db-sep {
                width: 1px;
                height: 14px;
                background: var(--ra-border);
            }

            /* latar gelombang & gedung */
            .db-latar {
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0;
                width: 100%;
                height: 190px;
                z-index: 0;
                pointer-events: none;
            }

            .db-latar-kota rect {
                fill: rgba(47, 107, 255, .06);
            }

            .db-latar-gel1 {
                fill: rgba(47, 107, 255, .07);
            }

            .db-latar-gel2 {
                fill: rgba(47, 107, 255, .11);
            }

            html.dark .db-latar-kota rect {
                fill: rgba(122, 167, 255, .045);
            }

            html.dark .db-latar-gel1 {
                fill: rgba(122, 167, 255, .05);
            }

            html.dark .db-latar-gel2 {
                fill: rgba(122, 167, 255, .08);
            }

            html.dark .db-card {
                box-shadow: 0 6px 22px rgba(0, 0, 0, .25);
            }

            html.dark .db-toko-hias {
                color: #7aa7ff;
            }

            @media (max-width: 1024px) {
                .db-toko-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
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

                <div id="successAlert"
                    class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4">

                    <div class="bg-green-500 text-white rounded-xl shadow-xl overflow-hidden">

                        <div class="flex items-center gap-3 px-5 py-4">

                            <i class="ti ti-circle-check text-3xl"></i>

                            <div>

                                <h4 class="font-bold">
                                    Login Berhasil!
                                </h4>

                                <p class="text-sm">
                                    <?= session()->getFlashdata('success') ?>
                                </p>

                            </div>

                        </div>

                        <div class="h-1 bg-green-400">

                            <div id="progressBar"
                                class="h-full bg-white w-full">
                            </div>

                        </div>

                    </div>

                </div>

            <?php endif; ?>
            <!-- menu -->
            <div class="flex-1 overflow-y-auto overflow-x-hidden py-2.5">
                <ul class="px-0">
                    <li class="px-6 py-3 text-[11px] uppercase tracking-wide text-[#5b6b7f] font-semibold">Halaman Utama</li>
                    <li>
                        <a href="<?= site_url('dashboard-manager') ?>" class="pc-link active flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white relative">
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
                            <li><a href="<?= site_url('NomorInet') ?>" class=" block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Nomor INET</a></li>
                            <li><a href="<?= site_url('QuotaSIMCARD') ?>" class=" block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Kuota Simcard</a></li>
                            <li><a href="<?= site_url('VPN') ?>" class=" block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">VPN</a></li>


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
                        <a href="#" onclick="toggleSub(this);return false;" class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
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

                    <li>
                        <a href="<?= site_url('Profile') ?>"
                            class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">

                            <span class="pc-micon w-5">
                                <i class="ti ti-user-circle"></i>
                            </span>

                            <span>Profile</span>

                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('settings') ?>"
                            class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">

                            <span class="pc-micon w-5">
                                <i class="ti ti-settings"></i>
                            </span>

                            <span>Pengguna</span>

                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('Logs') ?>"
                            class="pc-link flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">

                            <span class="pc-micon w-5">
                                <i class="ti ti-report-search"></i>
                            </span>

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
                    <!-- theme -->

                    <!-- settings -->

                    <!-- notifications -->

                    <!-- profile -->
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
                                <button onclick="window.location.href='<?= site_url('logout') ?>'"
                                    class="w-full mt-3 bg-primary-500 hover:bg-red-600 text-white py-2 rounded flex items-center justify-center gap-2 text-sm">

                                    <i class="fas fa-sign-out-alt"></i>
                                    Logout

                                </button>
                            </div>
                        </div>
                    </li>
                </ul>
            </header>

            <!-- CONTENT (referensi: public/d/tampilan beranda.jpg) -->
            <div class="db-page p-6">

                <!-- JUDUL (di konten halaman, bukan di header) -->
                <div class="db-judul">
                    <!-- rfo-title-ic: penanda kotak ikon judul agar ruang.js tidak menambah ikon kedua -->
                    <span class="db-judul-ic rfo-title-ic"><i class="ti ti-home"></i></span>
                    <h1 class="db-judul-top">
                        <b>Beranda</b>
                        <small>Ringkasan data toko<?= $dasbor ? ' &amp; RFO' : ' Alfamidi &amp; Lawson' ?></small>
                    </h1>
                </div>
                <?php
                $toko = [
                    ['nama' => 'Alfamidi', 'url' => 'Alfamidi', 'ikon' => 'ti-user-square-rounded', 'warna' => 'is-ungu', 'jml' => $tokoMidi],
                    ['nama' => 'Lawson', 'url' => 'Lawson', 'ikon' => 'ti-building-store', 'warna' => 'is-oranye', 'jml' => $tokoLawson],
                ];
                ?>

                <!-- ===== KARTU TOKO ===== -->
                <div class="db-toko-grid">
                    <?php foreach ($toko as $t) : ?>
                        <a href="<?= site_url($t['url']) ?>" class="db-card db-toko" title="Buka data <?= esc($t['nama']) ?>">
                            <div class="db-toko-atas">
                                <span class="db-toko-ic <?= $t['warna'] ?>"><i class="ti <?= $t['ikon'] ?>"></i></span>
                                <div>
                                    <div class="db-toko-nama"><?= esc($t['nama']) ?></div>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span class="db-toko-angka"><?= number_format($t['jml']['total']) ?></span>
                                    </div>
                                </div>
                                <i class="ti ti-building-store db-toko-hias" aria-hidden="true"></i>
                            </div>
                            <div class="db-toko-bawah">
                                <span>FO : <b><?= number_format($t['jml']['fo']) ?></b></span>
                                <span class="db-sep"></span>
                                <span>Modem : <b><?= number_format($t['jml']['modem']) ?></b></span>
                                <span class="db-sep"></span>
                                <span>VSAT : <b><?= number_format($t['jml']['vsat']) ?></b></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php if ($dasbor) : ?>
                    <?= view('manager/_rfo', $dasbor) ?>
                <?php endif; ?>

                <?php if ($statusTiket !== null) : ?>
                    <?= view('manager/_status_tiket', ['status' => $statusTiket]) ?>
                <?php endif; ?>

                <?php if ($kategoriAktivitas) : ?>
                    <?= view('manager/_aktivitas', ['aktivitas' => $aktivitas, 'kategori' => $kategoriAktivitas]) ?>
                <?php endif; ?>

                <!-- hiasan latar: gelombang & siluet gedung -->
                <svg class="db-latar" viewBox="0 0 1200 260" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
                    <g class="db-latar-kota">
                        <rect x="880" y="120" width="34" height="140" />
                        <rect x="920" y="80" width="40" height="180" />
                        <rect x="966" y="140" width="28" height="120" />
                        <rect x="1000" y="60" width="44" height="200" />
                        <rect x="1050" y="110" width="30" height="150" />
                        <rect x="1086" y="90" width="38" height="170" />
                        <rect x="1130" y="150" width="30" height="110" />
                        <rect x="1166" y="125" width="34" height="135" />
                        <rect x="830" y="160" width="40" height="100" />
                    </g>
                    <path class="db-latar-gel1" d="M0 200 C200 150 420 250 650 205 S1000 140 1200 190 L1200 260 L0 260 Z" />
                    <path class="db-latar-gel2" d="M0 230 C260 190 480 260 760 228 S1060 190 1200 220 L1200 260 L0 260 Z" />
                </svg>
            </div>
        </div>
        <script>
            // ---- Sidebar toggle ----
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

            // ---- Dropdowns ----
            function toggleDrop(e, el) {
                e.preventDefault();
                e.stopPropagation();
                const menu = el.parentElement.querySelector('.dropdown-menu');
                const isOpen = menu.classList.contains('show');
                document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
                if (!isOpen) menu.classList.add('show');
            }
            // Tutup sidebar di mobile kalau klik di luar area sidebar & tombol menu
            document.addEventListener('click', function(e) {
                if (window.innerWidth < 1024) {
                    const sb = document.getElementById('sidebar');
                    const menuBtn = e.target.closest('[onclick*="toggleSidebar"]');
                    if (sb.classList.contains('mobile-open') && !sb.contains(e.target) && !menuBtn) {
                        sb.classList.remove('mobile-open');
                    }
                }
                // tutup dropdown header (gabung dengan logika lama)
                document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
            });
            // ---- Submenu ----
            function toggleSub(el) {

                const parent = el.closest('.hasmenu');
                const sub = parent.querySelector('.submenu');
                const arrow = parent.querySelector('.arrow');

                sub.classList.toggle('open');

                if (arrow) {

                    arrow.style.transform = sub.classList.contains('open') ?
                        'rotate(90deg)' :
                        'rotate(0deg)';
                }
            }

            // ---- Theme ----
            function setTheme(t) {
                if (t === 'dark') document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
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

                        alertBox.style.transition = "all 0.5s ease";

                        alertBox.style.opacity = "0";

                        alertBox.style.transform =
                            "translate(-50%, -20px)";

                        setTimeout(() => {

                            alertBox.remove();

                        }, 500);

                    }, 3000);

                }

            });
        </script>
        <?php if (!session()->get('logged_in')) : ?>
            <script>
                window.location.href = "<?= base_url('/login') ?>";
            </script>
        <?php endif; ?>

        <script>
            // PENGHALANG KOSMETIK SAJA — bukan security, mudah dilewati
            document.addEventListener('contextmenu', e => e.preventDefault()); // klik kanan
            document.addEventListener('keydown', e => {
                if (e.key === 'F12') e.preventDefault(); // F12
                if (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(e.key.toUpperCase())) e.preventDefault();
                if (e.ctrlKey && e.key.toUpperCase() === 'U') e.preventDefault(); // view-source
            });
        </script>
    </body>

    </html>