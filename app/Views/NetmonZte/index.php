<!doctype html>
<html lang="en" class="light">

<head>
    <meta charset="utf-8" />
    <link rel="icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('favicon-N.png') ?>?v=4">
    <link rel="apple-touch-icon" href="<?= base_url('favicon-N.png') ?>?v=4">
    <title>NetMon ZTE</title>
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
    <!-- Chart.js (grafik riwayat Rx, tampilan sama dengan Traffic Monitoring) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script src="<?= base_url('assets/theme/nms-grafik.js') ?>?v=<?= @filemtime(FCPATH . 'assets/theme/nms-grafik.js') ?>"></script>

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

        .brand-text {
            font-size: 18px;
        }

        /* ===== TABEL: scroll di dalam card, header kolom tetap terlihat ===== */
        .rfo-page .table-scroll {
            overflow: auto;
        }

        .rfo-page .table-scroll thead th {
            /* !important: DataTables memberi position:relative pada kolom yang bisa diurutkan */
            position: sticky !important;
            top: 0;
            z-index: 2;
            box-shadow: inset 0 -1px 0 var(--rf-border);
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
                    <a href="<?= site_url('NetmonZte') ?>" class="pc-link active flex items-center gap-3 px-6 py-2.5 text-[14px] hover:text-white">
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

        <?php
        $olt       = $olt ?? [];
        $oltAkun   = $oltAkun ?? null;
        $sshSiap   = $sshSiap ?? false;
        $tabelSiap = $tabelSiap ?? false;
        ?>
        <style>
            .sr-section {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 4px 0 16px;
                padding-bottom: 10px;
                border-bottom: 1px solid var(--rf-border, #e3e8ee);
                font-size: 15px;
                font-weight: 800;
                color: var(--rf-head, #1e293b);
            }

            .sr-section .sr-no {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 26px;
                height: 26px;
                border-radius: 8px;
                background: #2f6bff;
                color: #fff;
                font-size: 13px;
            }

            /* popup Deteksi & aktivasi ONT */
            .ont-gulir { overflow-x:auto }
            .ont-tabel { width:100%;border-collapse:collapse;font-size:14px;text-align:left }
            .ont-tabel th,.ont-tabel td { padding:10px 12px;border-bottom:1px solid var(--rf-border,#e3e8ee);white-space:nowrap }
            .ont-form { display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;text-align:left }
            .ont-isian[for="ontNama"],.ont-isian[for="ontProfil"] { grid-column:1/-1 }
            .ont-isian span { display:block;margin-bottom:6px;font-size:13px;font-weight:600 }
            .ont-isian input,.ont-isian select { width:100%;padding:10px 12px;border:1px solid var(--rf-border,#cbd5e1);border-radius:10px;background:var(--rf-card,#fff);color:var(--rf-head,#1e293b);font-size:14px }
            .ont-isian input:focus,.ont-isian select:focus { outline:2px solid #2f6bff;outline-offset:-1px }
            .ont-isian input[readonly] { opacity:.7;cursor:default }
            .ont-ket { margin:14px 0 6px;font-size:13px;font-weight:600;text-align:left }
            .ont-catatan { margin-top:12px;padding:10px 12px;border-radius:10px;background:#fef3c7;color:#92400e;font-size:13px;text-align:left }
            .ont-pre,.ont-raw pre { max-height:260px;overflow:auto;padding:12px;border-radius:10px;background:#0f172a;color:#e2e8f0;font:12.5px/1.6 ui-monospace,Consolas,monospace;text-align:left;white-space:pre-wrap;overflow-wrap:anywhere }
            .ont-raw { margin-top:14px;font-size:13px;text-align:left }
            .ont-raw summary { margin-bottom:8px;cursor:pointer }
            @media (max-width:560px) { .ont-form { grid-template-columns:1fr } }

            .nz-pilih { display:flex;flex-wrap:wrap;align-items:center;gap:10px }
            .nz-pilih select { padding:9px 12px;border:1px solid var(--rf-border,#e3e8ee);border-radius:10px;background:var(--rf-card,#fff);color:var(--rf-head,#1e293b);font-size:14px;min-width:260px }
        </style>

        <div class="rfo-page p-6">
            <!-- JUDUL -->
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-4">
                    <span class="rfo-title-ic is-sky"><i class="ti ti-router"></i></span>
                    <div>
                        <h1 class="rfo-title">NetMon ZTE</h1>
                        <p class="rfo-subtitle">ONU &amp; redaman OLT ZTE lewat SSH<?= $dv ? ' · ' . esc($dv['hostname']) . ' (' . esc($dv['ip_address']) . ')' : '' ?></p>
                    </div>
                </div>
                <?php if ($olt) : ?>
                    <form method="get" action="<?= site_url('NetmonZte') ?>" class="nz-pilih">
                        <select name="id" onchange="this.form.submit()" title="Pilih OLT">
                            <?php foreach ($olt as $o) : ?>
                                <option value="<?= (int) $o['id'] ?>" <?= $dv && (int) $dv['id'] === (int) $o['id'] ? 'selected' : '' ?>><?= esc($o['hostname']) ?> · <?= esc($o['ip_address']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($dv) : ?>
                            <a href="<?= site_url('DeviceMonitoring/view/' . $dv['id']) ?>" class="rfo-btn rfo-btn-gray"><i class="ti ti-device-desktop-analytics"></i> Detail Device</a>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>

            <?php if (! $tabelSiap) : ?>
                <div class="rfo-panel"><p class="rfo-subtitle">Tabel Device Monitoring belum ada. Jalankan database/d_device_monitoring.sql terlebih dahulu.</p></div>
            <?php elseif (! $dv) : ?>
                <div class="rfo-panel"><p class="rfo-subtitle">Belum ada device OLT. Tambahkan OLT di <a href="<?= site_url('DeviceMonitoring') ?>" style="color:#2f6bff;font-weight:600">Device Monitoring</a> dengan Device Group <b>OLT</b> (atau vendor ZTE).</p></div>
            <?php elseif (! $sshSiap) : ?>
                <div class="rfo-panel"><p class="rfo-subtitle">Tabel d_olt_ssh belum ada. Jalankan database/d_olt_ssh.sql terlebih dahulu.</p></div>
            <?php else : ?>
            <!-- 4b. ONU & REDAMAN (OLT) -->
            <div class="rfo-panel mb-6" id="onuPanel" data-id="<?= (int) $dv['id'] ?>" data-ip="<?= esc($dv['ip_address'], 'attr') ?>">
                <div class="sr-section onu-head">
                    <span class="onu-head-title"><span class="sr-no"><i class="ti ti-router"></i></span> ONU &amp; Redaman <small class="rfo-subtitle">(lewat SSH ke OLT)</small></span>
                    <div class="onu-bar">
                        <?php
                        // Dropdown gpon_olt (gaya Traffic Monitoring): PON hasil sinkron + jumlah ONU & ONU bermasalah,
                        // dikelompokkan per kartu (1/1, 1/2, ...). Daftar port sepenuhnya dari data Traffic Monitoring
                        // (interface gpon_olt-x/y/z hasil SNMP) + hasil sinkron; tidak ada daftar bawaan / isian manual.
                        $ponList  = $ponList ?? [];
                        $ponPilih = $oltAkun ? (string) $oltAkun['pon_default'] : '1/1/1';
                        $ponData  = [];
                        foreach ($ponList as $p) {
                            $ponData[$p['pon']] = $p;
                        }
                        if (! array_key_exists($ponPilih, $ponData)) {
                            $ponPilih = (string) array_key_first($ponData); // PON terakhir tidak ada lagi: pakai port pertama
                        }
                        uksort($ponData, 'strnatcmp');
                        $perKartu = [];
                        foreach ($ponData as $pon => $info) {
                            $perKartu[substr($pon, 0, strrpos($pon, '/'))][$pon] = $info;
                        }
                        ?>
                        <label class="rfo-field onu-pon-field" title="Pilih PON port (gpon_olt)">
                            <i class="ti ti-plug-connected" style="color:#6d5dfc"></i>
                            <select id="ponPort" class="tm-select" <?= $ponData ? '' : 'disabled' ?>>
                                <?php if (! $ponData) : ?>
                                    <option value="">Belum ada port GPON (tunggu Traffic Monitoring)</option>
                                <?php endif; ?>
                                <?php foreach ($perKartu as $kartu => $daftar) : ?>
                                    <optgroup label="Kartu <?= esc($kartu) ?> (<?= count($daftar) ?> PON<?= array_filter($daftar, static fn ($x) => $x && $x['adaData']) ? ', ' . number_format(array_sum(array_map(static fn ($x) => $x['onu'] ?? 0, $daftar)), 0, ',', '.') . ' ONU' : '' ?>)">
                                        <?php foreach ($daftar as $pon => $info) : ?>
                                            <?php
                                            $teks = 'gpon_olt-' . $pon;
                                            if ($info && $info['adaData']) {
                                                $masalah = $info['lemah'] + $info['sangat'] + $info['kuat'];
                                                $teks .= ' · ' . $info['onu'] . ' ONU' . ($masalah ? ' · ' . $masalah . ' bermasalah' : '') . ($info['na'] ? ' · ' . $info['na'] . ' N/A' : '');
                                            }
                                            if ($info && $info['oper'] === 2) {
                                                $teks .= ' · port down'; // status SNMP dari Traffic Monitoring
                                            }
                                            ?>
                                            <option value="<?= esc($pon, 'attr') ?>" <?= $info && $info['oper'] === 2 ? 'data-down="1"' : '' ?> <?= $pon === $ponPilih ? 'selected' : '' ?>><?= esc($teks) ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <button type="button" id="btnOnu" onclick="muatOnu()" title="Baca ulang langsung dari OLT sekarang (tanpa menunggu sinkron otomatis)" class="rfo-btn rfo-btn-green"><i class="ti ti-refresh"></i> Refresh dari OLT</button>
                        <button type="button" id="btnDeteksiOnt" onclick="deteksiOnt()" class="rfo-btn rfo-btn-blue"><i class="ti ti-radar-2"></i> Deteksi ONT</button>
                        <!-- muat ulang otomatis selama halaman terbuka (pilihan disimpan di browser) -->
                        <div class="onu-auto" title="Muat ulang tabel ONU otomatis. Filter, pencarian & halaman tabel tetap.">
                            <i class="ti ti-refresh-dot"></i>
                            <select id="onuAuto">
                                <option value="0">Auto refresh: mati</option>
                                <option value="1">Auto refresh: 1 menit</option>
                                <option value="2">Auto refresh: 2 menit</option>
                                <option value="5">Auto refresh: 5 menit</option>
                                <option value="10">Auto refresh: 10 menit</option>
                                <option value="15">Auto refresh: 15 menit</option>
                            </select>
                            <span id="onuAutoSisa" class="onu-auto-sisa"></span>
                        </div>
                    </div>
                </div>

                <!-- Kotak status sinkron otomatis dihapus atas permintaan user (2026-12-11); status sinkron tetap tercatat di d_olt_sync & writable/logs/netmonzte-sync.log -->

                <!-- Akun SSH OLT -->
                <div class="mb-4">
                    <?php if ($oltAkun) : ?>
                        <p class="rf-hint" id="akunInfo">SSH: <b><?= esc($oltAkun['user']) ?>@<?= esc($oltAkun['host']) ?><?= (int) $oltAkun['port'] !== 22 ? ':' . (int) $oltAkun['port'] : '' ?></b>
                            <button type="button" onclick="toggleAkun()" class="rfo-btn rfo-btn-gray" style="padding:2px 10px;margin-left:8px"><i class="ti ti-pencil"></i> Ubah akun</button>
                        </p>
                    <?php else : ?>
                        <p class="rf-hint" id="akunInfo">Akun SSH OLT belum diatur. Isi di bawah untuk mengaktifkan pembacaan ONU.</p>
                    <?php endif; ?>

                    <div id="akunForm" class="<?= $oltAkun ? 'hidden' : '' ?>" style="margin-top:10px">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <div><label class="rf-label">Username SSH</label><input type="text" id="sshUser" maxlength="100" value="<?= $oltAkun ? esc($oltAkun['user'], 'attr') : '' ?>" placeholder="admin" class="rf-input"></div>
                            <div><label class="rf-label">Password SSH</label><input type="password" id="sshPass" maxlength="100" placeholder="<?= $oltAkun ? 'Kosongkan bila host/user tidak diubah' : 'Password' ?>" class="rf-input" autocomplete="new-password"></div>
                            <div><label class="rf-label">Host <small>(opsional)</small></label><input type="text" id="sshHost" maxlength="100" value="<?= $oltAkun && $oltAkun['host'] !== $dv['ip_address'] ? esc($oltAkun['host'], 'attr') : '' ?>" placeholder="<?= esc($dv['ip_address'], 'attr') ?>" class="rf-input"></div>
                            <div><label class="rf-label">Port</label><input type="number" id="sshPort" min="1" max="65535" value="<?= $oltAkun ? (int) $oltAkun['port'] : 22 ?>" class="rf-input"></div>
                        </div>
                        <button type="button" id="btnAkun" onclick="simpanAkun()" class="rfo-btn rfo-btn-blue" style="margin-top:10px"><i class="ti ti-device-floppy"></i> Simpan Akun SSH</button>
                    </div>
                </div>

                <div class="onu-raw-wrap hidden" id="onuRawWrap">
                    <button type="button" onclick="document.getElementById('onuRaw').classList.toggle('hidden')" class="rfo-btn rfo-btn-gray" style="padding:9px 14px"><i class="ti ti-terminal-2"></i> Output mentah dari OLT</button>
                </div>
                <pre id="onuRaw" class="hidden"></pre>

                <div id="onuStatus" class="rfo-subtitle onu-stat">Pilih PON port di dropdown, atau klik "Refresh dari OLT".</div>

                <!-- Kartu daftar ONU: judul PON, kartu statistik, lalu tabel (semua di dalam satu kartu) -->
                <div id="onuCard" class="onu-card hidden">
                    <!-- Kartu ringkasan PON (English): judul, sumber data, kartu statistik per status (klik = filter) -->
                    <div class="onu-card-head">
                        <div class="onu-card-title">
                            <span class="onu-card-ic"><i class="ti ti-router"></i></span>
                            <div>
                                <div id="onuJudul">ONU List</div>
                                <div id="onuSub" class="onu-card-sub"></div>
                            </div>
                        </div>
                    </div>
                    <div id="onuRingkas" class="onu-stats"></div>
                    <div id="onuTabelWrap">
                        <!-- Toolbar: length, filter status, search, export (gaya Data Pelanggan) -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                            <div class="flex items-center gap-3 flex-wrap">
                                <div id="onuLength"></div>
                                <select id="onuFilterStatus" class="filter-select" title="Filter Status">
                                    <option value="">Semua Status</option>
                                    <option value="Normal">Normal</option>
                                    <option value="Lemah">Lemah</option>
                                    <option value="Sangat lemah">Sangat lemah</option>
                                    <option value="Terlalu kuat">Terlalu kuat</option>
                                    <option value="Tidak terbaca">Tidak terbaca</option>
                                </select>
                                <!-- diisi otomatis dari kolom Nama / No. Pelanggan (ikut bertambah selama nama dibaca dari OLT) -->
                                <select id="onuFilterNama" class="filter-select onu-filter-nama" title="Filter Nama / No. Pelanggan">
                                    <option value="">Semua Pelanggan</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-3 flex-wrap">
                                <div class="rfo-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" id="onuSearch" placeholder="Cari ONU / nama..." />
                                </div>
                                <button type="button" id="onuReset" class="rfo-ghost-btn"><i class="ti ti-refresh"></i> Reset</button>
                                <div id="onuExport"></div>
                            </div>
                        </div>
                        <div class="table-scroll">
                            <table id="onuTable" class="rfo-table display nowrap" style="width:100%">
                                <thead>
                                    <tr><th class="onu-c-no">No</th><th class="onu-c-onu">ONU</th><th class="onu-c-nama">Nama / No. Pelanggan</th><th class="onu-c-rx">Rx Power (dBm)</th><th class="onu-c-status">Status</th><th class="onu-c-aksi">Aksi</th></tr>
                                </thead>
                                <tbody id="onuBody">
                                    <tr><td colspan="6" style="text-align:center;padding:16px">Belum ada data.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <p class="rf-hint onu-legend">Status redaman (Rx power ONU):
                    <span class="onu-badge onu-good">Normal</span> -8 s/d -25 dBm
                    <span class="onu-badge onu-warn">Lemah</span> -25 s/d -28 dBm
                    <span class="onu-badge onu-bad">Sangat lemah</span> &lt; -28 dBm
                    <span class="onu-badge onu-bad">Terlalu kuat</span> &gt; -8 dBm
                    <span class="onu-badge onu-unknown">Tidak terbaca</span> N/A</p>
            </div>

            <style>
                #onuPanel .rf-label { display:block;font-size:13px;font-weight:600;color:var(--rf-head,#334155);margin-bottom:4px }
                #onuPanel .rf-input { width:100%;padding:9px 12px;border:1px solid var(--rf-border,#e3e8ee);border-radius:10px;background:var(--rf-card,#fff);color:var(--rf-head,#1e293b);font-size:14px }
                #onuPanel .rf-input:focus { outline:none;border-color:#2f6bff;box-shadow:0 0 0 3px rgba(47,107,255,.15) }
                #onuPanel .rf-hint { font-size:12.5px;color:var(--rf-muted,#64748b) }
                .onu-badge { display:inline-flex;align-items:center;gap:4px;padding:2px 10px;border-radius:999px;font-size:12px;font-weight:600 }
                .onu-good { background:#d1fae5;color:#047857 }
                .onu-warn { background:#fef3c7;color:#b45309 }
                .onu-bad  { background:#fee2e2;color:#b91c1c }
                .onu-unknown { background:#f1f5f9;color:#475569 }
                /* judul panel + kontrol PON di kanan */
                .onu-head { display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px }
                .onu-head-title { display:flex;align-items:center;gap:10px }
                .onu-bar { display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-left:auto }
                .onu-pon { display:flex;align-items:center;border:1px solid var(--rf-border,#e3e8ee);border-radius:10px;overflow:hidden;background:var(--rf-card,#fff) }
                .onu-pon-pre { padding:9px 10px;background:var(--rf-soft,#f1f5f9);color:var(--rf-muted,#64748b);font-size:13px;border-right:1px solid var(--rf-border,#e3e8ee);white-space:nowrap }
                .onu-pon input { border:0;outline:none;padding:9px 12px;font-size:14px;width:120px;background:transparent;color:var(--rf-head,#1e293b) }
                .onu-pon-field .tm-select { height:42px;border:1px solid var(--rf-border,#e3e8ee);border-radius:10px;padding:0 36px 0 38px;font-size:13px;font-weight:600;color:var(--rf-text,#334155);background-color:var(--rf-card,#fff);outline:none;cursor:pointer;width:330px;max-width:100%;appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%237a869a' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center }
                .onu-auto { display:flex;align-items:center;gap:6px;border:1px solid var(--rf-border,#e3e8ee);border-radius:10px;padding:0 10px;background:var(--rf-card,#fff);color:var(--rf-muted,#64748b) }
                .onu-auto select { border:0;outline:none;background:transparent;padding:9px 0;font-size:13px;color:var(--rf-head,#1e293b) }
                .onu-auto-sisa { font-size:12px;font-variant-numeric:tabular-nums;min-width:34px }
                .onu-sumber { font-size:12px;font-weight:600;color:var(--rf-muted,#64748b) }
                .onu-legend { display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin-top:12px }
                .onu-stat { margin-bottom:10px }
                .onu-stat:empty { display:none;margin:0 }
                /* kartu daftar ONU */
                .onu-card { border:1px solid var(--rf-border,#e3e8ee);border-radius:14px;overflow:hidden;margin-top:18px;transition:opacity .2s }
                .onu-card.onu-memuat { opacity:.45;pointer-events:none }
                .onu-card-head { display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:20px 24px 6px }
                .onu-card-title { display:flex;align-items:center;gap:14px;font-weight:700;color:var(--rf-head,#1e293b);font-size:17px;line-height:1.3 }
                .onu-card-ic { width:44px;height:44px;flex:none;border-radius:10px;background:#eef3ff;color:#2f6bff;display:inline-flex;align-items:center;justify-content:center;font-size:20px }
                .onu-card-sub { font-size:12px;font-weight:500;color:var(--rf-muted,#64748b);margin-top:4px }
                .onu-stats { display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:14px;padding:16px 24px 6px }
                .onu-stat-card { text-align:left;border:1px solid var(--rf-border,#e3e8ee);border-radius:12px;padding:14px 16px;background:var(--rf-card,#fff);cursor:pointer;transition:border-color .15s, box-shadow .15s }
                .onu-stat-card:hover { border-color:#2f6bff }
                .onu-stat-card.aktif { border-color:#2f6bff;box-shadow:0 0 0 3px rgba(47,107,255,.15) }
                .onu-stat-label { display:flex;align-items:center;gap:7px;font-size:12.5px;margin-bottom:4px;font-weight:600;color:var(--rf-muted,#64748b) }
                .onu-stat-dot { width:8px;height:8px;border-radius:50% }
                .onu-stat-val { font-size:22px;font-weight:700;color:var(--rf-head,#1e293b);line-height:1.3;font-variant-numeric:tabular-nums }
                .onu-count { color:var(--rf-muted,#64748b);font-weight:600;font-size:13px }
                .onu-chips { display:flex;flex-wrap:wrap;gap:6px }
                #onuTabelWrap { padding:20px 24px 22px }
                #onuPanel .table-scroll table { min-width:0 }
                #onuTable thead th { color:var(--rf-head,#1e293b) }
                #onuTable tbody td { color:var(--rf-text,#334155) }
                /* tabel ONU lebih lega: jarak sel, lebar kolom tetap, nama panjang boleh turun baris */
                #onuTable { border-collapse:separate;border-spacing:0 }
                #onuTable thead th { padding:12px 16px !important;font-size:12.5px;white-space:nowrap }
                #onuTable tbody td { padding:13px 16px !important;vertical-align:middle;border-bottom:1px solid var(--rf-border,#eef2f7) }
                #onuTable tbody tr:last-child td { border-bottom:0 }
                #onuTable .onu-c-no { width:56px;text-align:center }
                #onuTable tbody td:first-child { text-align:center;color:var(--rf-muted,#64748b) }
                #onuTable .onu-c-onu { width:180px }
                #onuTable .onu-c-rx { width:150px }
                #onuTable .onu-c-status { width:140px }
                #onuTable .onu-c-aksi { width:220px }
                #onuTable td.onu-nama { white-space:normal;word-break:break-word;line-height:1.45;min-width:260px }
                #onuTabelWrap .onu-toolbar, #onuTabelWrap > .flex { gap:10px 12px }
                #onuTabelWrap .rfo-footer { padding-top:14px }
                .onu-raw-wrap { margin:0 }
                #onuRaw { margin-top:8px;max-height:260px;overflow:auto;background:#0f172a;color:#e2e8f0;padding:12px;border-radius:10px;font-size:12px;white-space:pre-wrap }
                .onu-rx { font-variant-numeric:tabular-nums;font-weight:600 }
                .onu-nama { font-weight:600;color:var(--rf-head,#1e293b) }
                .onu-nama-load { color:var(--rf-muted,#94a3b8) }
                .onu-nama-load .ti { animation:onuspin 1s linear infinite;display:inline-block }
                @keyframes onuspin { to { transform:rotate(360deg) } }
                .onu-btn-detail { padding:3px 10px;border-radius:8px;border:1px solid var(--rf-border,#dbe3ee);background:var(--rf-card,#fff);color:#2f6bff;font-size:12px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:4px }
                .onu-filter-nama { max-width:280px;text-overflow:ellipsis }
                .onu-btn-detail:hover { background:#2f6bff;color:#fff;border-color:#2f6bff }
                .onu-aksi { display:flex;align-items:center;gap:6px }
                .onu-btn-ikon { padding:5px 8px;font-size:14px;line-height:1 }
                .onu-btn-ikon.is-reboot { color:#d97706 } .onu-btn-ikon.is-reboot:hover { background:#d97706;border-color:#d97706;color:#fff }
                .onu-btn-ikon.is-hapus { color:#dc2626 } .onu-btn-ikon.is-hapus:hover { background:#dc2626;border-color:#dc2626;color:#fff }
                .onu-aksi-info td:last-child { white-space:normal;overflow-wrap:anywhere }
                .onu-proses { margin-top:4px;font-size:12px;font-weight:600;white-space:normal }
                .onu-proses.is-jalan { color:#d97706 } .onu-proses.is-selesai { color:#059669 } .onu-proses.is-galat { color:#dc2626 }
                .onu-proses .ti-loader { display:inline-block;animation:onuspin 1s linear infinite }
            </style>

            <script>
                const ONU = {
                    id: <?= (int) $dv['id'] ?>,
                    urlAkun: "<?= site_url('NetmonZte/onu-akun') ?>",
                    urlData: "<?= site_url('NetmonZte/onu-data') ?>",
                    urlDetail: "<?= site_url('NetmonZte/onu-detail') ?>",
                    urlNama: "<?= site_url('NetmonZte/onu-nama') ?>",
                    urlRiwayat: "<?= site_url('NetmonZte/onu-riwayat') ?>",
                    urlLive: "<?= site_url('NetmonZte/onu-live') ?>",
                    urlAksi: "<?= site_url('NetmonZte/onu-aksi') ?>",
                    urlStatus: "<?= site_url('NetmonZte/onu-status') ?>",
                    adaAkun: <?= $oltAkun ? 'true' : 'false' ?>
                };
                const esc = s => String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');

                // ====== Deteksi & aktivasi ONT baru ======
                // Alur popup: deteksi -> daftar ONT -> form -> pratinjau perintah -> aktifkan
                const ONT = {
                    urlDeteksi: "<?= site_url('NetmonZte/ont-deteksi') ?>",
                    urlAktivasi: "<?= site_url('NetmonZte/ont-aktivasi') ?>",
                    vlan: <?= (int) $cfg->vlanInternet ?>,
                    vlanAcs: <?= (int) $cfg->vlanAcs ?>,
                    daftar: [], profil: []
                };
                const ontKirim = (url, isi) => fetch(url, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({ id:ONU.id, ...isi }) })
                    .then(jsonNz).catch(() => ({ ok:false, pesan:'Permintaan gagal, coba lagi.' }));
                const ontTunggu = (judul, teks) => Swal.fire({ title:judul, text:teks, allowOutsideClick:false, allowEscapeKey:false, showConfirmButton:false, didOpen:() => Swal.showLoading() });

                async function deteksiOnt() {
                    if (!ONU.adaAkun) return void Swal.fire({ icon:'warning', title:'Akun SSH Belum Diatur', text:'Simpan akun SSH OLT dulu, lalu coba lagi.', confirmButtonColor:'#2f6bff' });
                    ontTunggu('Mendeteksi ONT', 'Mencari ONT baru di OLT...');
                    const res = await ontKirim(ONT.urlDeteksi, {});
                    if (!res.ok) return void Swal.fire({ icon:'error', title:'Gagal', text:res.pesan, confirmButtonColor:'#2f6bff' });
                    ONT.daftar = res.ont;
                    ONT.profil = res.profil;
                    ontDaftar(res.raw);
                }

                async function ontDaftar(raw) {
                    const ada = ONT.daftar.length;
                    let html = ada
                        ? '<div class="ont-gulir"><table class="ont-tabel"><thead><tr><th>No</th><th>PON</th><th>Serial Number</th><th>Tipe</th><th>Aksi</th></tr></thead><tbody>'
                            + ONT.daftar.map((o, i) => '<tr><td>'+(i + 1)+'</td><td>'+esc(o.pon)+'</td><td><b>'+esc(o.sn)+'</b></td><td>'+esc(o.tipe || '-')+'</td>'
                                + '<td><button type="button" class="onu-btn-detail" data-ont="'+i+'"><i class="ti ti-plug-connected"></i> Aktivasi</button></td></tr>').join('')
                            + '</tbody></table></div>'
                        : '<p>Tidak ada ONT yang menunggu aktivasi di OLT ini.</p>';
                    if (raw) html += '<details class="ont-raw"><summary>Output mentah dari OLT</summary><pre>'+esc(raw)+'</pre></details>';
                    const y = await Swal.fire({
                        icon: ada ? undefined : 'info', title: ada ? ada+' ONT baru terdeteksi' : 'Tidak Ada ONT Baru', html, width:760,
                        showCancelButton:true, confirmButtonText:'Deteksi Ulang', cancelButtonText:'Tutup', reverseButtons:true, confirmButtonColor:'#2f6bff', cancelButtonColor:'#6b7280',
                        didOpen: el => el.querySelectorAll('[data-ont]').forEach(b => b.addEventListener('click', () => ontForm({ ...ONT.daftar[b.dataset.ont], vlan:ONT.vlan, vlan_acs:ONT.vlanAcs })))
                    });
                    if (y.isConfirmed) deteksiOnt();
                }

                async function ontForm(d) {
                    const isian = (id, label, isi) => '<label class="ont-isian" for="'+id+'"><span>'+label+'</span>'+isi+'</label>';
                    const teks = (id, nilai, lain) => '<input id="'+id+'" value="'+esc(nilai)+'" autocomplete="off" '+(lain || '')+'>';
                    const bandwidth = ONT.profil.length
                        ? '<select id="ontProfil"><option value="">Pilih bandwidth</option>'+ONT.profil.map(p => '<option'+(p === d.profil ? ' selected' : '')+'>'+esc(p)+'</option>').join('')+'</select>'
                        : teks('ontProfil', d.profil, 'maxlength="32"');
                    const y = await Swal.fire({
                        title:'Aktivasi ONT', width:620,
                        html:'<div class="ont-form">'
                            + isian('ontPon', 'PON', teks('ontPon', d.pon, 'readonly'))
                            + isian('ontSn', 'Serial Number', teks('ontSn', d.sn, 'readonly'))
                            + isian('ontNama', 'ID Pelanggan', teks('ontNama', d.nama, 'maxlength="64" placeholder="20100172 KLA25-ODP01-ODC01A/1 No Port : 3"'))
                            + isian('ontProfil', ONT.profil.length ? 'Bandwidth' : 'Bandwidth (nama profil di OLT)', bandwidth)
                            + isian('ontVlan', 'VLAN Internet', teks('ontVlan', d.vlan, 'inputmode="numeric" maxlength="4"'))
                            + isian('ontVlanAcs', 'VLAN ACS', teks('ontVlanAcs', d.vlan_acs, 'inputmode="numeric" maxlength="4"'))
                            + '</div>',
                        showCancelButton:true, confirmButtonText:'Lanjut', cancelButtonText:'Kembali', reverseButtons:true, confirmButtonColor:'#2f6bff', cancelButtonColor:'#6b7280',
                        focusConfirm:false, showLoaderOnConfirm:true, allowOutsideClick:false,
                        didOpen: () => {
                            document.getElementById('ontNama').focus();
                            document.querySelector('.ont-form').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); Swal.clickConfirm(); } });
                        },
                        preConfirm: async () => {
                            const v = id => document.getElementById(id).value.trim();
                            const isi = { pon:d.pon, sn:d.sn, nama:v('ontNama'), profil:v('ontProfil'), vlan:v('ontVlan'), vlan_acs:v('ontVlanAcs') };
                            const res = await ontKirim(ONT.urlAktivasi, isi);
                            if (!res.ok) { Swal.showValidationMessage(esc(res.pesan)); return false; }
                            return { isi, res };
                        }
                    });
                    if (y.isConfirmed) ontPratinjau({ ...d, ...y.value.isi }, y.value.res);
                    else if (y.dismiss === Swal.DismissReason.cancel) ontDaftar();
                }

                async function ontPratinjau(d, r) {
                    const y = await Swal.fire({
                        title:'Periksa Sebelum Diaktifkan', width:760,
                        html:'<div class="ont-gulir"><table class="ont-tabel"><tbody>'
                            + [['ONU', d.pon+':'+r.onu+' ('+r.terpakai+' ONU sudah terdaftar di PON ini)'], ['Serial Number', d.sn], ['ID Pelanggan', d.nama], ['Bandwidth', d.profil], ['VLAN Internet / ACS', d.vlan+' / '+d.vlan_acs]]
                                .map(([k, v]) => '<tr><td>'+k+'</td><td><b>'+esc(v)+'</b></td></tr>').join('')
                            + '</tbody></table></div>'
                            + (r.catatan ? '<p class="ont-catatan"><i class="ti ti-alert-triangle"></i> '+esc(r.catatan)+'</p>' : '')
                            + '<p class="ont-ket">Perintah yang akan dikirim ke OLT:</p><pre class="ont-pre">'+esc(r.perintah.join('\n'))+'</pre>',
                        showCancelButton:true, confirmButtonText:'Aktifkan', cancelButtonText:'Kembali', reverseButtons:true, focusCancel:true, confirmButtonColor:'#059669', cancelButtonColor:'#6b7280', allowOutsideClick:false
                    });
                    if (y.dismiss === Swal.DismissReason.cancel) return void ontForm(d);
                    if (!y.isConfirmed) return;
                    ontTunggu('Mengaktifkan ONT', 'Mengirim perintah ke OLT. Jangan tutup halaman ini.');
                    const { pon, sn, nama, profil, vlan, vlan_acs } = d;
                    const res = await ontKirim(ONT.urlAktivasi, { pon, sn, nama, profil, vlan, vlan_acs, onu:r.onu, jalan:1 });
                    if (!res.ok) {
                        return void Swal.fire({ icon:'error', title:'Aktivasi Belum Berhasil', width:760, confirmButtonColor:'#2f6bff',
                            html:'<p>'+esc(res.pesan)+'</p>'
                                + (res.jawab ? '<p class="ont-ket">Jawaban OLT:</p><pre class="ont-pre">'+esc(res.jawab)+'</pre>' : '')
                                + ((res.sisa || []).length ? '<p class="ont-ket">Perintah yang belum masuk:</p><pre class="ont-pre">'+esc(res.sisa.join('\n'))+'</pre>' : '') });
                    }
                    ONT.daftar = ONT.daftar.filter(o => o.sn !== d.sn);
                    await Swal.fire({ icon:'success', title:'Berhasil', text:res.pesan, confirmButtonColor:'#2f6bff' });
                    if (document.getElementById('ponPort').value === d.pon) muatOnu();
                }

                function toggleAkun() { document.getElementById('akunForm').classList.toggle('hidden'); }

                function simpanAkun() {
                    const btn = document.getElementById('btnAkun');
                    const body = new URLSearchParams({
                        id: ONU.id,
                        ssh_user: document.getElementById('sshUser').value.trim(),
                        ssh_password: document.getElementById('sshPass').value,
                        ssh_host: document.getElementById('sshHost').value.trim(),
                        ssh_port: document.getElementById('sshPort').value.trim()
                    });
                    btn.disabled = true; btn.innerHTML = '<i class="ti ti-loader"></i> Menguji login...';
                    fetch(ONU.urlAkun, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body })
                        .then(jsonNz)
                        .then(res => {
                            Swal.fire({ icon: res.ok ? 'success':'error', title: res.ok ? 'Tersimpan':'Gagal', text: res.pesan, confirmButtonColor:'#2f6bff' });
                            if (res.ok) { document.getElementById('sshPass').value=''; setTimeout(()=>location.reload(), 900); }
                        })
                        .catch(() => Swal.fire({icon:'error',title:'Gagal',text:'Permintaan gagal, coba lagi.'}))
                        .finally(() => { btn.disabled=false; btn.innerHTML='<i class="ti ti-device-floppy"></i> Simpan Akun SSH'; });
                }

                function badge(k, label) {
                    const kelas = {good:'onu-good',warn:'onu-warn',bad:'onu-bad',unknown:'onu-unknown'}[k] || 'onu-unknown';
                    return '<span class="onu-badge '+kelas+'">'+esc(label)+'</span>';
                }

                // Kartu statistik per status (English). Klik kartu = filter Status tabel; Total ONUs = semua status.
                function ringkasOnu(rows) {
                    const hit = label => rows.filter(r => r.label === label).length;
                    const kartu = [
                        ['', 'Total ONUs', rows.length, '#2f6bff'],
                        ['Normal', 'Normal', hit('Normal'), '#059669'],
                        ['Lemah', 'Weak', hit('Lemah'), '#d97706'],
                        ['Sangat lemah', 'Very Weak', hit('Sangat lemah'), '#dc2626'],
                        ['Terlalu kuat', 'Too Strong', hit('Terlalu kuat'), '#be185d'],
                        ['Tidak terbaca', 'N/A', hit('Tidak terbaca'), '#64748b'],
                    ];
                    const aktif = document.getElementById('onuFilterStatus').value;
                    document.getElementById('onuRingkas').innerHTML = kartu.map(([nilai, label, n, warna]) =>
                        '<button type="button" class="onu-stat-card'+(nilai === aktif ? ' aktif' : '')+'" data-status="'+esc(nilai)+'" title="Filter: '+esc(label)+'">'
                        + '<span class="onu-stat-label"><span class="onu-stat-dot" style="background:'+warna+'"></span>'+esc(label)+'</span>'
                        + '<span class="onu-stat-val">'+n+'</span></button>').join('');
                }
                function tandaiKartuStatus() {
                    const v = document.getElementById('onuFilterStatus').value;
                    document.querySelectorAll('.onu-stat-card').forEach(b => b.classList.toggle('aktif', b.dataset.status === v));
                }
                document.getElementById('onuRingkas').addEventListener('click', e => {
                    const b = e.target.closest('.onu-stat-card');
                    if (!b) return;
                    const s = document.getElementById('onuFilterStatus');
                    s.value = b.dataset.status;
                    s.dispatchEvent(new Event('change'));
                });

                let onuDT = null;               // instance DataTable tabel ONU
                const onuRowIndex = {};         // id ONU -> indeks baris DataTable (untuk isi nama)

                let onuGen = 0;                 // nomor muat ONU; isi nama dari muat lama diabaikan

                // Hapus DataTable lama sebelum tabel diisi ulang. Dicek lewat isDataTable, bukan hanya
                // variabel onuDT: bila init sebelumnya gagal di tengah jalan, tabel sudah ter-init tetapi
                // onuDT masih null, dan init berikutnya memunculkan "Cannot reinitialise DataTable".
                function resetOnuTable() {
                    if ($.fn.dataTable.isDataTable('#onuTable')) $('#onuTable').DataTable().destroy();
                    $('#onuTable').off('draw.dt');
                    onuDT = null;
                    $('#onuLength, #onuExport').empty();
                    $('#onuTabelWrap .rfo-footer').remove(); // info & pagination yang dipindah rfo.js
                }

                function initOnuTable() {
                    const exportConfig = {
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4], // tanpa kolom Aksi
                            format: { body: d => { const t = document.createElement('div'); t.innerHTML = String(d); return t.textContent.trim(); } }
                        }
                    };
                    const tombolExport = (ext, teks, judul, extra) => Object.assign({
                        extend: ext, text: teks, title: judul || 'Daftar ONU', ...exportConfig
                    }, extra || {});

                    resetOnuTable();
                    onuDT = $('#onuTable').DataTable({
                        destroy: true,
                        autoWidth: false,
                        pageLength: 10,
                        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
                        order: [],
                        columnDefs: [{ targets: [0, 5], orderable: false, searchable: false }],
                        dom: 'lBrtip',
                        buttons: [{
                            extend: 'collection',
                            text: '<i class="ti ti-download"></i> Export',
                            className: 'export-toggle',
                            buttons: [
                                tombolExport('copyHtml5', '<i class="ti ti-copy"></i> Copy'),
                                tombolExport('csvHtml5', '<i class="ti ti-file-text"></i> Export CSV'),
                                tombolExport('excelHtml5', '<i class="ti ti-file-spreadsheet"></i> Export Excel'),
                                tombolExport('pdfHtml5', '<i class="ti ti-file-type-pdf"></i> Export PDF', 'Daftar ONU', { orientation: 'landscape', pageSize: 'A4' })
                            ]
                        }],
                        language: {
                            lengthMenu: '_MENU_',
                            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ ONU',
                            infoEmpty: 'Menampilkan 0 - 0 dari 0 ONU',
                            infoFiltered: '(disaring dari _MAX_ ONU)',
                            zeroRecords: 'Tidak ada ONU yang cocok',
                            paginate: { previous: 'Sebelumnya', next: 'Selanjutnya' }
                        },
                        // Nomor urut lewat drawCallback (ikut terhapus saat destroy). Dulu memakai
                        // onuDT.on('draw.dt') yang TIDAK dilepas destroy(): saat muat ulang ia jalan
                        // sebelum onuDT terisi -> error -> "Permintaan gagal" lalu "Cannot reinitialise".
                        drawCallback: function () {
                            const api = this.api();
                            let n = api.page.info().start;
                            api.column(0, { page: 'current', search: 'applied', order: 'applied' }).nodes().each(c => { c.innerHTML = ++n; });
                        }
                    });
                    $('#onuLength').empty().append($('#onuTable_wrapper .dataTables_length'));
                    $('#onuExport').empty().append($('#onuTable_wrapper .dt-buttons'));
                    onuDT.draw();
                }

                let onuSibuk = false;     // sedang memuat (auto refresh menunggu)
                let onuAntre = null;      // permintaan muat yang datang saat masih memuat (mis. ganti PON)
                let onuPonAktif = null;   // PON yang sedang tampil di tabel

                // Respon JSON seragam: penolakan hak akses AuthFilter ({status:false, message}) dan sesi habis
                // (halaman login HTML) diubah menjadi {ok:false, pesan} agar tidak tampil 'undefined'.
                function jsonNz(r) {
                    return r.text().then(teks => {
                        let res;
                        try { res = JSON.parse(teks); } catch (e) { return { ok: false, pesan: 'Sesi habis atau respon server tidak valid. Muat ulang halaman / login lagi.' }; }
                        if (res && res.ok === undefined && res.status === false) return { ok: false, pesan: res.message || 'Akses ditolak.' };
                        return res;
                    });
                }

                function fmtWaktu(s) {
                    if (!s) return '';
                    const d = new Date(String(s).replace(' ', 'T'));
                    return isNaN(d) ? s : d.toLocaleString('id-ID', { day:'2-digit', month:'2-digit', year:'numeric', hour:'2-digit', minute:'2-digit', second:'2-digit' });
                }

                // opsi.mode: 'live' = SSH ke OLT (tombol), 'auto' = hasil sinkron cron bila masih segar, selain itu
                // SSH (auto refresh), 'db' = hanya dari database (saat halaman dibuka).
                // opsi.pertahankan: filter, pencarian, jumlah baris & halaman tabel tidak di-reset (auto refresh).
                function muatOnu(opsi) {
                    opsi = Object.assign({ mode: 'live', pertahankan: false }, opsi || {});
                    const pon = document.getElementById('ponPort').value.trim();
                    const btn = document.getElementById('btnOnu');
                    const stat = document.getElementById('onuStatus');
                    const tbody = document.getElementById('onuBody');
                    const card = document.getElementById('onuCard');
                    if (onuSibuk) { if (opsi.mode !== 'auto' || !opsi.pertahankan) onuAntre = opsi; return; }
                    const simpan = (opsi.pertahankan && onuDT && pon === onuPonAktif) ? {
                        status: document.getElementById('onuFilterStatus').value,
                        cari: document.getElementById('onuSearch').value,
                        page: onuDT.page(), len: onuDT.page.len()
                    } : null;
                    onuSibuk = true;
                    btn.disabled = true;
                    if (opsi.mode === 'live') {
                        btn.innerHTML = '<i class="ti ti-loader"></i> Membaca OLT...';
                        stat.textContent = 'Mohon Ditunggu Sebentar';
                        // tabel lama tetap tampil (diredupkan) sampai data baru datang: bila OLT gagal dibaca, data lama tidak hilang
                        card.classList.add('onu-memuat');
                    } else if (!simpan) {
                        stat.textContent = 'Mohon Ditunggu Sebentar';
                    }
                    fetch(ONU.urlData, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({id:ONU.id, pon, mode:opsi.mode}) })
                        .then(jsonNz)
                        .then(res => {
                            const rawWrap = document.getElementById('onuRawWrap');
                            const raw = document.getElementById('onuRaw');
                            if (res.raw !== undefined) { rawWrap.classList.remove('hidden'); raw.textContent = res.raw || '(output kosong dari OLT)'; }
                            else if (!simpan) { rawWrap.classList.add('hidden'); }
                            if (!res.ok) { stat.textContent = res.pesan; return; }
                            if (res.kosong) { stat.textContent = 'Belum ada data ONU tersimpan untuk PON ' + pon + ' (PON kosong atau belum disinkron). Klik "Refresh dari OLT" untuk membaca langsung.'; return; }

                            const rows = res.rows || [];
                            card.classList.remove('hidden');
                            ringkasOnu(rows);
                            resetOnuTable();
                            onuPonAktif = res.pon;
                            labelPon(res.pon, rows);
                            document.getElementById('onuSub').textContent = (res.sumber === 'db' ? 'Auto sync' : 'Live from OLT') + ' · ' + fmtWaktu(res.waktu);
                            const judulPon = n => n + ' ' + (n === 1 ? 'ONU' : 'ONUs') + ' on PON ' + res.pon;
                            if (!rows.length) {
                                document.getElementById('onuJudul').textContent = judulPon(0);
                                // port tanpa ONU (mis. 'port down' di Traffic Monitoring) adalah kondisi normal, bukan error
                                const opsi = [...document.getElementById('ponPort').options].find(o => o.value === res.pon);
                                stat.textContent = opsi && opsi.dataset.down
                                    ? 'PON ' + res.pon + ' belum ada ONU (port down di Traffic Monitoring).'
                                    : 'Tidak ada ONU di PON ' + res.pon + '. Bila seharusnya ada, cek "Output mentah dari OLT".';
                                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:16px">Kosong.</td></tr>';
                                isiDropdownNama();
                                ++onuGen; // hentikan pemuatan nama PON sebelumnya
                                return;
                            }
                            document.getElementById('onuJudul').textContent = judulPon(rows.length);
                            stat.textContent = '';
                            const urut = { good:3, warn:2, unknown:1, bad:0 };
                            for (const k in onuRowIndex) delete onuRowIndex[k];
                            tbody.innerHTML = rows.map((r,i) => {
                                onuRowIndex[r.id] = i;
                                const rxOrder = (r.rx !== null ? r.rx : -999);
                                return '<tr><td>'+(i+1)+'</td><td>'+selOnu(r.id)+'</td>'+
                                    '<td class="onu-nama" data-onu="'+esc(r.id)+'">'+(r.nama !== undefined ? esc(r.nama) : '<span class="onu-nama-load"><i class="ti ti-loader"></i></span>')+'</td>'+
                                    '<td class="onu-rx" data-order="'+rxOrder+'">'+(r.rx!==null?esc(r.rx):esc(r.teks))+'</td>'+
                                    '<td data-search="'+esc(r.label)+'" data-order="'+(urut[r.kelas] ?? 0)+'">'+badge(r.kelas,r.label)+'</td>'+
                                    '<td>'+tombolAksi(r.id)+'</td></tr>';
                            }).join('');
                            if (!simpan) {
                                // tabel baru: filter & pencarian lama dikosongkan agar sama dengan isi tabel
                                document.getElementById('onuFilterStatus').value = '';
                                document.getElementById('onuFilterNama').value = '';
                                document.getElementById('onuSearch').value = '';
                            }
                            initOnuTable();
                            isiDropdownNama();
                            tandaiKartuStatus();
                            if (simpan) {
                                // kembalikan filter, pencarian, jumlah baris & halaman seperti sebelum dimuat ulang
                                if (simpan.status) onuDT.column(4).search('^' + $.fn.dataTable.util.escapeRegex(simpan.status) + '$', true, false);
                                if (simpan.cari) onuDT.search(simpan.cari);
                                onuDT.page.len(simpan.len);
                                terapkanFilterNama();
                                const maks = Math.max(0, onuDT.page.info().pages - 1);
                                onuDT.page(Math.min(simpan.page, maks)).draw(false);
                            }
                            muatNama(rows, ++onuGen);
                        })
                        .catch(err => {
                            console.error('[NetMon ZTE] muatOnu', err);
                            stat.textContent = (err instanceof SyntaxError)
                                ? 'Respon server tidak valid (bukan JSON). Coba muat ulang halaman / login lagi.'
                                : 'Permintaan gagal: ' + (err && err.message ? err.message : 'coba lagi.');
                        })
                        .finally(() => {
                            card.classList.remove('onu-memuat');
                            onuSibuk = false; autoUlang(); btn.disabled=false; btn.innerHTML='<i class="ti ti-refresh"></i> Refresh dari OLT';
                            if (onuAntre) { const o = onuAntre; onuAntre = null; muatOnu(o); }
                        });
                }

                // ====== Auto refresh selama halaman terbuka ======
                let autoSisa = 0;
                function autoMenit() { return parseInt(document.getElementById('onuAuto').value, 10) || 0; }
                function autoUlang() { autoSisa = autoMenit() * 60; tampilAuto(); }
                function tampilAuto() {
                    const el = document.getElementById('onuAutoSisa');
                    if (!autoMenit() || !onuPonAktif) { el.textContent = ''; return; }
                    el.textContent = onuSibuk ? '...' : Math.floor(autoSisa / 60) + ':' + String(autoSisa % 60).padStart(2, '0');
                }
                (function () {
                    const sel = document.getElementById('onuAuto');
                    const tersimpan = localStorage.getItem('nzte_auto');
                    sel.value = (tersimpan !== null && [...sel.options].some(o => o.value === tersimpan)) ? tersimpan : '5';
                    sel.addEventListener('change', () => { localStorage.setItem('nzte_auto', sel.value); autoUlang(); });
                    autoUlang();
                    setInterval(() => {
                        if (!autoMenit() || !onuPonAktif || onuSibuk) { tampilAuto(); return; }
                        if (document.hidden) return;   // tab tidak dilihat: jeda, tidak membebani OLT
                        if (--autoSisa <= 0) {
                            document.getElementById('ponPort').value = onuPonAktif;
                            muatOnu({ mode: 'auto', pertahankan: true });
                        }
                        tampilAuto();
                    }, 1000);
                })();

                // Isi kolom Nama/No. Pelanggan di latar belakang lewat API DataTable (agar ikut search & export)
                // Nama/No. Pelanggan: yang sudah ada di cache server (< 5 menit) langsung tampil dari onu-data;
                // sisanya dibaca 64 ONU per permintaan (satu sesi SSH, per ONU berhenti di prompt OLT).
                // Lewat API DataTable agar ikut search & export.
                function muatNama(rows, gen) {
                    const stat = document.getElementById('onuStatus');
                    const total = rows.length;
                    // nama belum ada -> dibaca; nama ada tapi lebih tua dari 5 menit -> tetap tampil, diperbarui di latar belakang
                    let selesai = rows.filter(r => r.nama !== undefined && r.namaSegar !== false).length;
                    const antre = rows.filter(r => r.nama === undefined || r.namaSegar === false).map(r => r.id);
                    const sudahUlang = {};
                    // nama tersimpan: dipakai lagi bila pembaruan dari OLT gagal (jangan ditimpa '-')
                    const lama = {};
                    rows.forEach(r => { if (r.nama !== undefined) lama[r.id] = r.nama; });
                    const cadangan = onu => lama[onu] !== undefined ? lama[onu] : '-';
                    const chunk = 64, jalur = 1;   // OLT melayani sesi SSH paralel lebih lambat: 1 sesi, 64 ONU per permintaan
                    let aktif = 0;
                    const mulai = Date.now();
                    function isi(onu, teks) {
                        if (gen !== onuGen) return;   // tabel sudah dimuat ulang (PON lain)
                        const idx = onuRowIndex[onu];
                        if (idx !== undefined && onuDT) onuDT.cell(idx, 2).data(teks);
                    }
                    function progres() {
                        if (gen !== onuGen) return;
                        stat.textContent = selesai < total
                            ? 'Membaca / memperbarui nama pelanggan dari OLT: ' + selesai + ' / ' + total + ' ...'
                            : '';
                    }
                    function ambil() {
                        if (gen !== onuGen) return;
                        if (!antre.length) {
                            if (aktif === 0) {
                                if (onuDT) onuDT.draw(false);
                                progres();
                                console.log('[NetMon ZTE] nama ' + total + ' ONU selesai dalam ' + ((Date.now() - mulai) / 1000).toFixed(1) + ' detik');
                            }
                            return;
                        }
                        const part = antre.splice(0, chunk);
                        const dikirim = Date.now();
                        aktif++;
                        fetch(ONU.urlNama, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({id:ONU.id, onus:part.join(',')}) })
                            .then(jsonNz)
                            .then(res => {
                                const data = (res.ok && res.data) ? res.data : {};
                                part.forEach(onu => {
                                    if (onuNamaDiubah[onu] > dikirim) selesai++; // baru diubah lewat Ubah nama: bacaan ini sudah basi
                                    else if (data[onu]) { isi(onu, data[onu].name || '-'); selesai++; }
                                    else if (res.ok && !sudahUlang[onu]) { sudahUlang[onu] = 1; antre.push(onu); } // belum sempat terbaca: ulang sekali
                                    else { isi(onu, cadangan(onu)); selesai++; }
                                });
                            })
                            .catch(() => part.forEach(onu => { isi(onu, cadangan(onu)); selesai++; }))
                            .finally(() => { aktif--; if (gen === onuGen && onuDT) { onuDT.draw(false); isiDropdownNama(); } progres(); ambil(); });
                    }
                    progres();
                    if (!antre.length) return;
                    for (let k = 0; k < jalur; k++) ambil();
                }

                // ====== Filter status, pencarian, reset ======
                document.getElementById('onuFilterStatus').addEventListener('change', function () {
                    tandaiKartuStatus();
                    if (!onuDT) return;
                    const v = this.value;
                    onuDT.column(4).search(v ? '^' + $.fn.dataTable.util.escapeRegex(v) + '$' : '', true, false).draw();
                });
                // ====== Filter Nama / No. Pelanggan (dropdown seperti Semua Status) ======
                const TANPA_NAMA = '__tanpa_nama__';
                function teksSel(d) { const t = document.createElement('div'); t.innerHTML = String(d ?? ''); return t.textContent.trim(); }
                function nomorPelanggan(n) { const m = n.match(/^\d+/); return m ? m[0] : ''; }

                // Isi ulang opsi dari data tabel; pilihan yang sedang aktif dipertahankan
                function isiDropdownNama() {
                    const sel = document.getElementById('onuFilterNama');
                    if (!onuDT) { sel.innerHTML = '<option value="">Semua Pelanggan</option>'; return; }
                    const pilih = sel.value;
                    const daftar = new Set();
                    let tanpa = 0;
                    onuDT.column(2).data().toArray().forEach(d => {
                        if (/onu-nama-load/.test(String(d))) return;      // masih dibaca dari OLT
                        const n = teksSel(d);
                        if (n === '' || n === '-') tanpa++; else daftar.add(n);
                    });
                    // urut No. Pelanggan (angka di depan), lalu nama
                    const urut = [...daftar].sort((a, b) => {
                        const na = nomorPelanggan(a), nb = nomorPelanggan(b);
                        if (na && nb && na !== nb) return na.length - nb.length || (na < nb ? -1 : 1);
                        return a.localeCompare(b, 'id', { numeric: true });
                    });
                    sel.innerHTML = '<option value="">Semua Pelanggan (' + urut.length + ')</option>'
                        + urut.map(n => '<option value="' + esc(n) + '" title="' + esc(n) + '">' + esc(n) + '</option>').join('')
                        + (tanpa ? '<option value="' + TANPA_NAMA + '">Tanpa nama (' + tanpa + ')</option>' : '');
                    sel.value = [...sel.options].some(o => o.value === pilih) ? pilih : '';
                }

                function terapkanFilterNama() {
                    if (!onuDT) return;
                    const v = document.getElementById('onuFilterNama').value;
                    const pola = v === '' ? '' : (v === TANPA_NAMA ? '^\\s*-?\\s*$' : '^\\s*' + $.fn.dataTable.util.escapeRegex(v) + '\\s*$');
                    onuDT.column(2).search(pola, true, false).draw();
                }
                document.getElementById('onuFilterNama').addEventListener('change', terapkanFilterNama);

                document.getElementById('onuSearch').addEventListener('keyup', function () { if (onuDT) onuDT.search(this.value).draw(); });
                document.getElementById('onuReset').addEventListener('click', function () {
                    document.getElementById('onuFilterStatus').value = '';
                    document.getElementById('onuFilterNama').value = '';
                    document.getElementById('onuSearch').value = '';
                    tandaiKartuStatus();
                    if (onuDT) { onuDT.column(4).search(''); onuDT.column(2).search(''); onuDT.search('').draw(); }
                });

                // baris & judul seksi tabel info di popup Detail (gaya di .onu-info)
                function barisInfo(label, nilai) {
                    if (nilai === undefined || nilai === null || nilai === '') return '';
                    return '<tr><td class="onu-info-l">'+esc(label)+'</td><td class="onu-info-v">'+esc(nilai)+'</td></tr>';
                }
                function seksiInfo(judul) {
                    return '<tr class="onu-info-seksi"><td colspan="2">'+esc(judul)+'</td></tr>';
                }

                function detailOnu(onu) {
                    Swal.fire({ title:'Membaca ONU '+esc(onu), html:'<i class="ti ti-loader"></i> Menghubungi OLT...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
                    fetch(ONU.urlDetail, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({id:ONU.id, onu}) })
                        .then(jsonNz)
                        .then(res => {
                            if (!res.ok) { Swal.fire({icon:'error',title:'Gagal',text:res.pesan}); return; }
                            const d = res.detail || {}, a = res.atten || {}, ip = res.iphost || {};
                            const acsBadge = res.acs
                                ? '<span class="onu-badge onu-good"><i class="ti ti-cloud-check"></i> Terkoneksi ke ACS</span>'
                                : '<span class="onu-badge onu-unknown"><i class="ti ti-cloud-off"></i> Belum terkoneksi ke ACS</span>';
                            let html = '<div style="margin:2px 0 12px">'+acsBadge+'</div>';
                            html += '<table class="onu-info">';
                            html += seksiInfo('Informasi ONU');
                            html += barisInfo('Nama / No. Pelanggan', d.name);
                            html += barisInfo('Serial Number', d.sn);
                            html += barisInfo('Tipe ONU', d.type);
                            html += barisInfo('Status Admin', d.admin);
                            html += barisInfo('Phase', d.phase);
                            html += barisInfo('Config', d.config);
                            html += barisInfo('Jarak', d.distance);
                            html += barisInfo('Online', d.online);
                            html += barisInfo('Deskripsi', d.description);
                            if (a.down || a.up) {
                                html += seksiInfo('Redaman');
                                if (a.down) html += barisInfo('Down (ONU Rx)', a.down.onu_rx+' dBm · atenuasi '+a.down.atten+' dB');
                                if (a.up) html += barisInfo('Up (ONU Tx)', a.up.onu_tx+' dBm · atenuasi '+a.up.atten+' dB');
                            }
                            html += seksiInfo('IP Management ONT');
                            html += barisInfo('IP Address', ip.ip);
                            html += barisInfo('Subnet Mask', ip.mask);
                            html += barisInfo('Gateway', ip.gateway);
                            html += barisInfo('Primary DNS', ip.dns1);
                            html += barisInfo('Second DNS', ip.dns2);
                            html += barisInfo('MAC Address', ip.mac);
                            html += barisInfo('DHCP', ip.dhcp);
                            if (!ip.ip && !ip.mac) html += '<tr><td colspan="2" class="onu-info-kosong">IP management tidak terbaca.</td></tr>';
                            html += '</table>';
                            html += panelRiwayat();
                            Swal.fire({ title:'ONU '+esc(onu), html, width:860, confirmButtonColor:'#2f6bff',
                                didOpen: (el) => {
                                    el.querySelectorAll('.tm-rentang button').forEach(b => b.addEventListener('click', () => riwayatOnu(onu, b.dataset.rentang)));
                                    riwayatOnu(onu, rentangRiw);
                                },
                                willClose: () => { nomorRiw++; if (grafikRiw) { grafikRiw.destroy(); grafikRiw = null; } } });
                        })
                        .catch(() => Swal.fire({icon:'error',title:'Gagal',text:'Permintaan gagal, coba lagi.'}));
                }

                // ====== Ubah nama, reboot, hapus ONU ======
                // Popup membaca ONU dari OLT dulu, lalu perintah dikirim bersama SN-nya: server menolak bila nomor ONU sudah dipakai perangkat lain.
                const onuProses = {};      // id ONU -> { teks, kelas } keterangan reboot di kolom ONU
                const onuNamaDiubah = {};  // id ONU -> waktu nama diubah di sini, agar tidak ditimpa bacaan yang lebih lama

                function selOnu(id) {
                    const p = onuProses[id];
                    return 'gpon_onu-' + esc(id) + (p ? '<div class="onu-proses ' + p.kelas + '">' + (p.kelas === 'is-jalan' ? '<i class="ti ti-loader"></i> ' : '') + esc(p.teks) + '</div>' : '');
                }
                function tandaiProses(id, teks, kelas) {
                    if (teks) onuProses[id] = { teks, kelas }; else delete onuProses[id];
                    if (onuDT && onuRowIndex[id] !== undefined) onuDT.cell(onuRowIndex[id], 1).data(selOnu(id));
                }
                function tombolAksi(id) {
                    const tombol = (aksi, ikon, judul, kelas) => '<button type="button" class="onu-btn-detail onu-btn-ikon ' + kelas + '" onclick="aksiOnu(\'' + esc(id) + '\',\'' + aksi + '\')" title="' + judul + '" aria-label="' + judul + ' ' + esc(id) + '"><i class="ti ' + ikon + '"></i></button>';
                    return '<div class="onu-aksi"><button type="button" class="onu-btn-detail" onclick="detailOnu(\'' + esc(id) + '\')"><i class="ti ti-info-circle"></i> Detail</button>'
                        + tombol('nama', 'ti-pencil', 'Ubah nama', '') + tombol('reboot', 'ti-power', 'Reboot', 'is-reboot') + tombol('hapus', 'ti-trash', 'Hapus', 'is-hapus') + '</div>';
                }
                function kabarOnu(icon, title) {
                    // jangan menutup popup yang sedang dipakai; toast lama dan popup yang sedang menutup (swal2-hide) boleh diganti
                    if (Swal.isVisible() && !/swal2-(hide|toast)/.test(Swal.getPopup().className)) return;
                    Swal.fire({ toast:true, position:'top-end', icon, title:esc(title), showConfirmButton:false, timer:5000, timerProgressBar:true });
                }
                // baca ulang tabel dari OLT, hanya bila PON ONU itu yang sedang tampil
                function segarkanPon(onu) {
                    const pon = onu.split(':')[0];
                    if (onuPonAktif === pon && document.getElementById('ponPort').value === pon) muatOnu({ mode:'live', pertahankan:true });
                }

                async function aksiOnu(onu, aksi) {
                    if (aksi === 'reboot' && (onuProses[onu] || {}).kelas === 'is-jalan') return kabarOnu('info', 'ONU ' + onu + ' masih dalam proses reboot.');
                    ontTunggu('Membaca ONU ' + onu, 'Menghubungi OLT...');
                    const r = await ontKirim(ONU.urlAksi, { onu, aksi });
                    if (!r.ok) return void Swal.fire({ icon:'error', title:'Gagal', text:r.pesan, confirmButtonColor:'#2f6bff' });

                    const info = '<div class="ont-gulir"><table class="ont-tabel onu-aksi-info"><tbody>'
                        + [['ONU', onu], ['Nama / No. Pelanggan', r.nama || '-'], ['Serial Number', r.sn], ['Status', r.online ? 'Online' : 'Tidak online (' + (r.fase || '-') + ')']]
                            .map(([k, v]) => '<tr><td>' + k + '</td><td><b>' + esc(v) + '</b></td></tr>').join('') + '</tbody></table></div>';
                    const catatan = t => '<p class="ont-catatan"><i class="ti ti-alert-triangle"></i> ' + t + '</p>';
                    const popup = {
                        nama: { title:'Ubah Nama ONU', html:info, confirmButtonText:'Simpan', confirmButtonColor:'#2f6bff',
                            input:'text', inputLabel:'Nama baru', inputValue:r.nama, inputAttributes:{ maxlength:'64', autocomplete:'off' },
                            inputValidator: v => {
                                v = v.trim();
                                if (!v) return 'Nama wajib diisi.';
                                if (v === r.nama) return 'Nama masih sama dengan yang sekarang.';
                                if (/[?"']/.test(v)) return 'Nama tidak boleh memakai tanda tanya atau tanda kutip.';
                            } },
                        reboot: { icon:'warning', title:'Reboot ONU?', html:info + catatan('Internet pelanggan ini putus selama ONU menyala ulang.'), confirmButtonText:'Ya, Reboot!', confirmButtonColor:'#d97706', focusCancel:true },
                        hapus: { icon:'warning', title:'Hapus ONU?', html:info + catatan((r.online ? 'ONU ini sedang online, internet pelanggan akan langsung putus. ' : '') + 'Pendaftaran dan semua pengaturannya di OLT ikut terhapus dan tidak bisa dibatalkan.'), confirmButtonText:'Ya, Hapus!', confirmButtonColor:'#dc2626', focusCancel:true }
                    }[aksi];
                    let kirimPada = 0;
                    const y = await Swal.fire({
                        width:620, showCancelButton:true, cancelButtonText:'Batal', cancelButtonColor:'#6b7280', reverseButtons:true,
                        showLoaderOnConfirm:true, allowOutsideClick:() => !Swal.isLoading(), allowEscapeKey:() => !Swal.isLoading(), ...popup,
                        preConfirm: async v => {
                            kirimPada = Date.now();
                            const res = await ontKirim(ONU.urlAksi, { onu, aksi, sn:r.sn, nama:aksi === 'nama' ? v.trim() : '', jalan:1 });
                            if (res.ok) return res;
                            Swal.showValidationMessage('<div>' + esc(res.pesan) + (res.jawab ? '<pre class="ont-pre">' + esc(res.jawab) + '</pre>' : '') + '</div>');
                            return false;
                        }
                    });
                    if (!y.isConfirmed) return;
                    const res = y.value;

                    if (aksi === 'nama') {
                        onuNamaDiubah[onu] = Date.now();
                        if (onuDT && onuRowIndex[onu] !== undefined) {
                            onuDT.cell(onuRowIndex[onu], 2).data(esc(res.nama));
                            isiDropdownNama();
                            terapkanFilterNama();
                        }
                    } else if (aksi === 'hapus') {
                        segarkanPon(onu);
                    } else {
                        pantauReboot(onu, kirimPada);
                    }
                    kabarOnu('success', res.pesan);
                }

                // Setelah reboot: ikuti keadaan ONU di OLT (offline -> online), lalu tabel dibaca ulang sendiri.
                async function pantauReboot(onu, mulai) {
                    const batas = mulai + 6 * 60000;
                    let online = true, pernahMati = false, gagal = 0;
                    tandaiProses(onu, 'Reboot dikirim, menunggu ONU mati', 'is-jalan');
                    while (Date.now() < batas && gagal < 5) {
                        const r = await ontKirim(ONU.urlStatus, { onu, online:online ? 1 : 0 });
                        if (!r.ok) { gagal++; await new Promise(s => setTimeout(s, 4000)); continue; }
                        gagal = 0;
                        online = r.online;
                        if (!online) {
                            pernahMati = true;
                            tandaiProses(onu, 'Sedang reboot (' + r.fase + ')', 'is-jalan');
                        } else if (pernahMati || (r.detik !== null && r.detik * 1000 < Date.now() - mulai)) {
                            tandaiProses(onu, 'Online kembali', 'is-selesai');
                            kabarOnu('success', 'ONU ' + onu + ' sudah online kembali.');
                            segarkanPon(onu);
                            setTimeout(() => { if ((onuProses[onu] || {}).kelas === 'is-selesai') tandaiProses(onu); }, 60000);
                            return;
                        }
                    }
                    const teks = gagal ? 'Status reboot tidak terbaca' : (pernahMati ? 'Belum online setelah 6 menit' : 'ONU tidak terlihat reboot');
                    tandaiProses(onu, teks, 'is-galat');
                    kabarOnu('warning', 'ONU ' + onu + ': ' + teks + '.');
                    segarkanPon(onu);
                }

                // ====== Grafik riwayat Rx power (dari sinkron cron) di popup Detail ======
                // Tampilan sama dengan Traffic Monitoring: tombol rentang, 4 kartu ringkas, panel grafik gelap (assets/theme/nms-grafik.js)
                const RENTANG_RIW = <?= json_encode(array_map(static fn ($r) => $r[0], \App\Libraries\OltSync::RENTANG_RIWAYAT)) ?>;
                let rentangRiw = '24h', grafikRiw = null, nomorRiw = 0;
                try { const r = localStorage.getItem('nzte.rentang'); if (RENTANG_RIW[r] && r !== '5m') rentangRiw = r; } catch (e) {}
                const fmtDbm = v => (typeof v === 'number' && isFinite(v)) ? v.toFixed(2) + ' dBm' : '-';
                const warnaRx = v => v === null ? '' : (v >= -8 ? '#be185d' : v < -28 ? '#dc2626' : v < -25 ? '#d97706' : '#059669');

                function panelRiwayat() {
                    const kartu = (id, ikon, warna, label, sub) => '<div class="tm-mini"><div class="tm-mini-label"><i class="ti '+ikon+'" style="color:'+warna+'"></i> '+label+'</div>'
                        + '<div class="tm-mini-value" id="'+id+'">-</div><div class="rb-sub onu-riw-sub" '+(sub ? 'id="'+sub+'"' : '')+'>&nbsp;</div></div>';
                    return '<div class="onu-riw" id="onuRiw">'
                        + '<div class="onu-riw-head"><div class="tm-if-nama"><i class="ti ti-chart-line"></i> Riwayat Rx Power</div>'
                        + '<div class="tm-rentang" role="group" aria-label="Rentang grafik">'
                        + Object.keys(RENTANG_RIW).map(k => '<button type="button" data-rentang="'+k+'">'+RENTANG_RIW[k]+'</button>').join('') + '</div></div>'
                        + '<div class="onu-riw-grid">'
                        + kartu('riwNow', 'ti-antenna-bars-5', '#2f6bff', 'Rx Terakhir', 'riwNowWaktu')
                        + kartu('riwAvg', 'ti-math-avg', '#16a34a', 'Rata-rata', 'riwLabel1')
                        + kartu('riwMin', 'ti-trending-down', '#dc2626', 'Terendah (terburuk)', 'riwLabel2')
                        + kartu('riwMax', 'ti-trending-up', '#f59e0b', 'Tertinggi', 'riwLabel3')
                        + '</div>'
                        + '<div class="tm-chart-box"><canvas id="grafikRiw"></canvas>'
                        + '<div id="riwKosong" class="tm-chart-kosong" hidden><i class="ti ti-chart-line"></i> <span>Belum ada riwayat Rx pada rentang ini.</span></div></div>'
                        + '<p class="onu-riw-live" id="riwInfo" hidden><i class="ti ti-activity"></i> <span></span></p>'
                        + '<p class="onu-riw-catat"><i class="ti ti-info-circle"></i> 5 Menit = live dari OLT. Rentang lain dari sinkron otomatis tiap 5 menit. Garis putus: batas Lemah -25 dBm &amp; Sangat lemah -28 dBm (tampil bila masuk skala).</p>'
                        + '</div>';
                }

                // garis batas Lemah (-25) & Sangat lemah (-28): digambar plugin (bukan dataset) agar tidak ikut menentukan
                // skala sumbu Y. Sumbu Y mengikuti data (zoom) sehingga naik-turun kecil terlihat seperti Traffic Monitoring.
                if (window.Chart && !Chart.registry.plugins.get('nzteBatas')) {
                    Chart.register({ id: 'nzteBatas', afterDatasetsDraw(c) {
                        if (!c.$batas) return;
                        const y = c.scales.y, a = c.chartArea, k = c.ctx;
                        [[-25, '#d97706', 'Lemah -25'], [-28, '#e24d42', 'Sangat lemah -28']].forEach(([v, w, teks]) => {
                            if (v < y.min || v > y.max) return;
                            const py = y.getPixelForValue(v);
                            k.save(); k.setLineDash([5, 4]); k.lineWidth = 1; k.strokeStyle = w;
                            k.beginPath(); k.moveTo(a.left, py); k.lineTo(a.right, py); k.stroke();
                            k.setLineDash([]); k.fillStyle = w; k.font = '600 10px sans-serif'; k.textAlign = 'right';
                            k.fillText(teks, a.right - 4, py - 4); k.restore();
                        });
                    } });
                }

                function skalaRiw(nilai) {
                    const y = grafikRiw.options.scales.y;
                    if (!nilai.length) { y.min = -30; y.max = -15; return; }
                    const lo = Math.min(...nilai), hi = Math.max(...nilai);
                    const pad = Math.max(0.5, (hi - lo) * 0.25);
                    y.min = Math.floor((lo - pad) * 2) / 2;
                    y.max = Math.ceil((hi + pad) * 2) / 2;
                }

                function isiKartuRiw(data, labelRentang) {
                    const v = data.map(p => p.rx).filter(x => typeof x === 'number');
                    const akhir = [...data].reverse().find(p => p.rx !== null);
                    const isi = (id, nilai) => { const el = document.getElementById(id); if (!el) return; el.textContent = fmtDbm(nilai); el.style.color = warnaRx(typeof nilai === 'number' ? nilai : null); };
                    isi('riwNow', akhir ? akhir.rx : null);
                    isi('riwAvg', v.length ? v.reduce((a, b) => a + b, 0) / v.length : null);
                    isi('riwMin', v.length ? Math.min(...v) : null);
                    isi('riwMax', v.length ? Math.max(...v) : null);
                    const w = document.getElementById('riwNowWaktu');
                    if (w) w.textContent = akhir ? 'Sampel ' + new Date(akhir.ms).toLocaleTimeString('id-ID') : '-';
                    ['riwLabel1', 'riwLabel2', 'riwLabel3'].forEach(id => { const el = document.getElementById(id); if (el) el.textContent = labelRentang + ' terakhir (' + v.length + ' sampel)'; });
                    return v;
                }

                // tampilkan data [{ms, rx, olt_rx}] ke grafik
                function gambarRiw(data, perDetik) {
                    const label = data.map(p => {
                        const d = new Date(p.ms);
                        if (perDetik) return d.toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit', second:'2-digit' });
                        return RENTANG_RIW[rentangRiw].indexOf('Hari') > 0
                            ? d.toLocaleString('id-ID', { day:'2-digit', month:'2-digit', hour:'2-digit', minute:'2-digit' })
                            : d.toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit' });
                    });
                    const v = isiKartuRiw(data, RENTANG_RIW[rentangRiw]);
                    skalaRiw(v.concat(perDetik ? data.map(p => p.olt_rx).filter(x => typeof x === 'number') : []));
                    NmsGrafik.isi(grafikRiw, label, [data.map(p => p.rx), perDetik ? data.map(p => p.olt_rx ?? null) : []]);
                    document.getElementById('riwKosong').hidden = data.length > 0;
                }

                function infoRiw(teks, galat) {
                    const el = document.getElementById('riwInfo');
                    if (!el) return;
                    el.hidden = !teks;
                    el.classList.toggle('is-galat', !!galat);
                    el.lastElementChild.textContent = teks || '';
                }

                function riwayatOnu(onu, rentang) {
                    const box = document.getElementById('onuRiw');
                    if (!box || !window.NmsGrafik) return;
                    rentangRiw = RENTANG_RIW[rentang] ? rentang : '24h';
                    // 5 Menit (live SSH) tidak diingat: popup berikutnya tidak langsung membuka sesi SSH terus-menerus
                    if (rentangRiw !== '5m') { try { localStorage.setItem('nzte.rentang', rentangRiw); } catch (e) {} }
                    box.querySelectorAll('.tm-rentang button').forEach(b => b.classList.toggle('is-active', b.dataset.rentang === rentangRiw));
                    if (!grafikRiw) {
                        grafikRiw = NmsGrafik.buat(document.getElementById('grafikRiw'), [], [
                            { label: 'Rx ONU (down)', borderColor: NmsGrafik.WARNA.utama, area: true },
                            { label: 'Rx OLT (up)', borderColor: NmsGrafik.WARNA.rx }
                        ], fmtDbm, { satuan: 'dBm', bebas: true, down: false });
                        grafikRiw.$batas = true;
                    }
                    const nomor = ++nomorRiw;
                    infoRiw('');
                    if (rentangRiw === '5m') return liveRiw(onu, nomor, box);

                    box.classList.add('is-muat');
                    fetch(ONU.urlRiwayat, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({id:ONU.id, onu, rentang:rentangRiw}) })
                        .then(jsonNz)
                        .then(res => {
                            if (nomor !== nomorRiw || !document.getElementById('onuRiw') || !grafikRiw) return;
                            box.classList.remove('is-muat');
                            const kosong = document.getElementById('riwKosong');
                            kosong.lastElementChild.textContent = !res.ok ? (res.pesan || 'Gagal memuat riwayat.')
                                : !res.siap ? 'Riwayat belum aktif (jalankan database/d_olt_onu.sql & sinkron otomatis).'
                                : 'Belum ada riwayat Rx pada rentang ini.';
                            const data = ((res.ok && res.siap && res.data) || []).map(p => ({ ms: new Date(p.t.replace(' ', 'T')).getTime(), rx: p.rx }));
                            gambarRiw(data, false);
                        })
                        .catch(() => {
                            if (nomor !== nomorRiw || !document.getElementById('onuRiw')) return;
                            box.classList.remove('is-muat');
                            const kosong = document.getElementById('riwKosong');
                            kosong.lastElementChild.textContent = 'Gagal memuat riwayat.';
                            kosong.hidden = false;
                        });
                }

                // 5 Menit live: tiap permintaan membaca OLT +-15 detik (sampel tiap +-2 detik), lalu langsung diminta lagi
                // selama popup terbuka dan rentang masih 5 Menit. Jendela grafik bergeser, menyimpan 5 menit terakhir.
                async function liveRiw(onu, nomor, box) {
                    let buf = [], gagal = 0;
                    gambarRiw(buf, true);
                    box.classList.add('is-muat');
                    infoRiw('Mengambil Rx langsung dari OLT...');
                    while (nomor === nomorRiw && document.getElementById('onuRiw')) {
                        try {
                            const res = await fetch(ONU.urlLive, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({id:ONU.id, onu}) }).then(jsonNz);
                            if (nomor !== nomorRiw || !grafikRiw) return;
                            if (!res.ok) throw new Error(res.pesan || 'gagal');
                            gagal = 0;
                            const batas = Date.now() - 300000;
                            buf = buf.concat(res.data || []).filter(p => p.ms >= batas);
                            box.classList.remove('is-muat');
                            gambarRiw(buf, true);
                            infoRiw('Live dari OLT · sampel tiap ±2 detik · ' + buf.length + ' sampel');
                        } catch (e) {
                            if (nomor !== nomorRiw) return;
                            box.classList.remove('is-muat');
                            infoRiw('Gagal membaca OLT (' + (e.message || 'koneksi') + '), mencoba lagi...', true);
                            if (++gagal >= 5) { infoRiw('Berhenti: OLT tidak bisa dibaca 5 kali berturut-turut. Pilih 5 Menit lagi untuk mencoba.', true); return; }
                            await new Promise(r => setTimeout(r, 3000));
                        }
                    }
                }

                // ====== Dropdown PON (gpon_olt) ======
                // teks opsi PON diperbarui dengan jumlah ONU & ONU bermasalah hasil muat terakhir
                function labelPon(pon, rows) {
                    const o = [...document.getElementById('ponPort').options].find(x => x.value === pon);
                    if (!o) return;
                    const masalah = rows.filter(r => r.kelas === 'warn' || r.kelas === 'bad').length;
                    const na = rows.filter(r => r.kelas === 'unknown').length;
                    o.textContent = 'gpon_olt-' + pon + ' · ' + rows.length + ' ONU' + (masalah ? ' · ' + masalah + ' bermasalah' : '') + (na ? ' · ' + na + ' N/A' : '') + (o.dataset.down ? ' · port down' : ''); // status port dari Traffic Monitoring tetap ditampilkan
                }
                (function () {
                    const sel = document.getElementById('ponPort');
                    sel.addEventListener('change', function () {
                        // langsung tampilkan: pakai hasil sinkron bila masih segar, selain itu baca dari OLT
                        muatOnu({ mode: 'auto' });
                    });
                })();

                // Halaman dibuka: langsung tampilkan hasil sinkron terakhir PON terakhir (tanpa SSH)
                if (ONU.adaAkun && document.getElementById('ponPort').value) muatOnu({ mode: 'db' });
            </script>
            <style>
                /* grafik riwayat Rx: salinan gaya Traffic Monitoring (tm-rentang, tm-mini, tm-chart-box) */
                .onu-riw { margin-top:16px;border-top:1px solid #e3e8ee;padding-top:14px;text-align:left }
                .onu-riw-head { display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px }
                .onu-riw-grid { display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:14px }
                .onu-riw-sub { font-size:11px }
                .onu-riw-catat { font-size:11.5px;color:#64748b;margin-top:8px }
                /* tabel info popup Detail */
                .onu-info { width:100%;text-align:left;border-collapse:collapse;font-size:13.5px }
                .onu-info td { padding:9px 14px;border-bottom:1px solid #f1f5f9;vertical-align:top }
                .onu-info-l { width:34%;color:#64748b;white-space:nowrap }
                .onu-info-v { font-weight:600;color:#1e293b;word-break:break-word }
                .onu-info tr:not(.onu-info-seksi):hover td { background:#f8fafc }
                .onu-info-seksi td { padding:18px 14px 8px;font-weight:700;font-size:14px;color:#1e293b;border-bottom:2px solid #e3e8ee }
                .onu-info-seksi:first-child td { padding-top:6px }
                .onu-info-kosong { color:#94a3b8 !important;font-style:italic }
                .onu-riw-grid { gap:12px }
                .onu-riw-live { font-size:12px;font-weight:600;color:#059669;margin-top:8px } .onu-riw-live[hidden] { display:none } .onu-riw-live.is-galat { color:#dc2626 }
                .tm-rentang { display:inline-flex;border:1px solid var(--rf-border,#e3e8ee);border-radius:8px;overflow:hidden }
                .tm-rentang button { padding:7px 12px;font-size:12.5px;font-weight:600;color:var(--rf-muted,#64748b);background:var(--rf-card,#fff);border:0;cursor:pointer }
                .tm-rentang button + button { border-left:1px solid var(--rf-border,#e3e8ee) }
                .tm-rentang button.is-active { background:#2f6bff;color:#fff }
                .tm-if-nama { font-size:15px;font-weight:700;color:var(--rf-text,#1e293b) }
                .tm-mini { border:1px solid var(--rf-border,#e3e8ee);border-radius:10px;padding:12px 14px;background:var(--rf-soft,#f8fafc) }
                .tm-mini-label { font-size:12px;color:var(--rf-muted,#64748b);margin-bottom:6px;font-weight:600 }
                .tm-mini-value { font-size:18px;font-weight:700;color:var(--rf-text,#1e293b);line-height:1.3;font-variant-numeric:tabular-nums }
                .tm-chart-box { position:relative;height:300px;padding:14px;background:var(--gfx-panel);border:1px solid var(--gfx-garis);border-radius:6px }
                .tm-chart-kosong { position:absolute;inset:0;display:flex;align-items:center;justify-content:center;gap:6px;color:var(--gfx-redup);font-size:14px }
                .tm-chart-kosong[hidden] { display:none }
                .tm-chart-box canvas { transition:opacity .2s ease }
                .onu-riw.is-muat .tm-chart-box canvas { opacity:.35 }
                .onu-riw.is-muat .tm-chart-kosong { display:none }
                .onu-riw.is-muat .tm-chart-box::after { content:"Memuat data...";position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:var(--gfx-teks) }
                @media (max-width:640px) { .onu-riw-grid { grid-template-columns:repeat(2,minmax(0,1fr)) } .tm-chart-box { height:240px } .tm-rentang button { padding:6px 8px } }
            </style>
            <?php endif; ?>
        </div>
    </div>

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