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
                        <li><a href="<?= site_url('DeviceMonitoring') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Device Monitoring</a></li>
                        <li><a href="<?= site_url('TrafficMonitoring') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Traffic Monitoring</a></li>
                        <li><a href="<?= site_url('Nms') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">NMS Management</a></li>
                        <li><a href="<?= site_url('Alert') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Alert</a></li>
                        <li><a href="<?= site_url('Screen') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] hover:text-white">Screen</a></li>
                        <li><a href="<?= site_url('NetmonZte') ?>" class="block pl-[52px] pr-6 py-2 text-[13px] text-white font-semibold">NetMon ZTE</a></li>
                    </ul>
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
                        <div class="onu-pon"><span class="onu-pon-pre">gpon_olt-</span><input type="text" id="ponPort" value="<?= $oltAkun ? esc($oltAkun['pon_default'], 'attr') : '1/1/1' ?>" placeholder="1/1/1"></div>
                        <button type="button" id="btnOnu" onclick="muatOnu()" class="rfo-btn rfo-btn-green"><i class="ti ti-list-search"></i> Tampilkan ONU</button>
                    </div>
                </div>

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
                            <div><label class="rf-label">Password SSH</label><input type="password" id="sshPass" maxlength="100" placeholder="<?= $oltAkun ? 'Kosongkan bila tidak diubah' : 'Password' ?>" class="rf-input" autocomplete="new-password"></div>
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

                <div id="onuStatus" class="rfo-subtitle onu-stat">Pilih PON port lalu klik "Tampilkan ONU".</div>

                <!-- Kartu daftar ONU (bisa ditutup/buka) -->
                <div id="onuCard" class="onu-card hidden">
                    <div class="onu-card-head" onclick="toggleTabelOnu()">
                        <span class="onu-card-title"><i id="onuChev" class="ti ti-chevron-down"></i> <span id="onuJudul">Daftar ONU</span></span>
                        <span id="onuRingkas" class="onu-chips"></span>
                    </div>
                    <div id="onuTabelWrap">
                        <!-- Toolbar: length, filter status, search, export (gaya Data Pelanggan) -->
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="flex items-center gap-3 flex-wrap">
                                <div id="onuLength"></div>
                                <select id="onuFilterStatus" class="filter-select" title="Filter Status">
                                    <option value="">Semua Status</option>
                                    <option value="Normal">Normal</option>
                                    <option value="Lemah">Lemah</option>
                                    <option value="Buruk">Buruk</option>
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
                                    <tr><th>No</th><th>ONU</th><th>Nama / No. Pelanggan</th><th>Rx Power (dBm)</th><th>Status</th><th>Aksi</th></tr>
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
                    <span class="onu-badge onu-bad">Buruk</span> &lt; -28 / &gt; -8 dBm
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
                .onu-legend { display:flex;flex-wrap:wrap;gap:6px;align-items:center;margin-top:12px }
                .onu-stat { margin-bottom:10px }
                .onu-stat:empty { display:none;margin:0 }
                /* kartu daftar ONU */
                .onu-card { border:1px solid var(--rf-border,#e3e8ee);border-radius:14px;overflow:hidden;margin-top:14px }
                .onu-card-head { display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:11px 14px;background:var(--rf-soft,#f8fafc);cursor:pointer;user-select:none }
                .onu-card-head:hover { background:var(--rf-border,#eef2f7) }
                .onu-card-title { display:flex;align-items:center;gap:8px;font-weight:700;color:var(--rf-head,#1e293b);font-size:14px }
                .onu-card-title .ti { transition:transform .2s;font-size:18px }
                .onu-card.tutup .onu-card-title .ti { transform:rotate(-90deg) }
                .onu-count { color:var(--rf-muted,#64748b);font-weight:600;font-size:13px }
                .onu-chips { display:flex;flex-wrap:wrap;gap:6px }
                .onu-card.tutup #onuTabelWrap { display:none }
                #onuTabelWrap { padding:12px 14px }
                #onuPanel .table-scroll table { min-width:0 }
                #onuTable thead th { color:var(--rf-head,#1e293b) }
                #onuTable tbody td { color:var(--rf-text,#334155) }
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
            </style>

            <script>
                const ONU = {
                    id: <?= (int) $dv['id'] ?>,
                    urlAkun: "<?= site_url('NetmonZte/onu-akun') ?>",
                    urlData: "<?= site_url('NetmonZte/onu-data') ?>",
                    urlDetail: "<?= site_url('NetmonZte/onu-detail') ?>",
                    urlNama: "<?= site_url('NetmonZte/onu-nama') ?>"
                };
                const esc = s => String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');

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
                        .then(r => r.json())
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

                // Tutup / buka tabel daftar ONU
                function toggleTabelOnu() { document.getElementById('onuCard').classList.toggle('tutup'); }
                function bukaTabelOnu() { document.getElementById('onuCard').classList.remove('tutup'); }

                function ringkasOnu(rows) {
                    const c = { good:0, warn:0, bad:0, unknown:0 };
                    rows.forEach(r => c[r.kelas] = (c[r.kelas] || 0) + 1);
                    const chip = (k, label, n) => n ? '<span class="onu-badge '+k+'">'+label+' '+n+'</span>' : '';
                    document.getElementById('onuRingkas').innerHTML =
                        chip('onu-good','Normal',c.good) + chip('onu-warn','Lemah',c.warn) + chip('onu-bad','Buruk',c.bad) + chip('onu-unknown','N/A',c.unknown);
                }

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

                function muatOnu() {
                    const pon = document.getElementById('ponPort').value.trim();
                    const btn = document.getElementById('btnOnu');
                    const stat = document.getElementById('onuStatus');
                    const tbody = document.getElementById('onuBody');
                    const card = document.getElementById('onuCard');
                    btn.disabled = true; btn.innerHTML = '<i class="ti ti-loader"></i> Membaca OLT...';
                    stat.textContent = 'Menghubungi OLT lewat SSH untuk PON ' + pon + '...';
                    card.classList.add('hidden');
                    fetch(ONU.urlData, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({id:ONU.id, pon}) })
                        .then(r => r.json())
                        .then(res => {
                            const rawWrap = document.getElementById('onuRawWrap');
                            const raw = document.getElementById('onuRaw');
                            if (res.raw !== undefined) { rawWrap.classList.remove('hidden'); raw.textContent = res.raw || '(output kosong dari OLT)'; } else { rawWrap.classList.add('hidden'); }
                            if (!res.ok) { stat.textContent = res.pesan; return; }

                            const rows = res.rows || [];
                            card.classList.remove('hidden');
                            bukaTabelOnu();
                            ringkasOnu(rows);
                            resetOnuTable();
                            if (!rows.length) {
                                document.getElementById('onuJudul').textContent = '0 ONU pada PON ' + res.pon;
                                stat.textContent = 'Tidak ada ONU terbaca pada PON ' + esc(res.pon) + '. Cek "Output mentah dari OLT".';
                                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:16px">Kosong.</td></tr>';
                                isiDropdownNama();
                                return;
                            }
                            document.getElementById('onuJudul').textContent = rows.length + ' ONU terbaca pada PON ' + res.pon;
                            stat.textContent = '';
                            const urut = { good:3, warn:2, unknown:1, bad:0 };
                            for (const k in onuRowIndex) delete onuRowIndex[k];
                            tbody.innerHTML = rows.map((r,i) => {
                                onuRowIndex[r.id] = i;
                                const rxOrder = (r.rx !== null ? r.rx : -999);
                                return '<tr><td>'+(i+1)+'</td><td>gpon_onu-'+esc(r.id)+'</td>'+
                                    '<td class="onu-nama" data-onu="'+esc(r.id)+'">'+(r.nama !== undefined ? esc(r.nama) : '<span class="onu-nama-load"><i class="ti ti-loader"></i></span>')+'</td>'+
                                    '<td class="onu-rx" data-order="'+rxOrder+'">'+(r.rx!==null?esc(r.rx):esc(r.teks))+'</td>'+
                                    '<td data-search="'+esc(r.label)+'" data-order="'+(urut[r.kelas] ?? 0)+'">'+badge(r.kelas,r.label)+'</td>'+
                                    '<td><button type="button" class="onu-btn-detail" onclick="detailOnu(\''+esc(r.id)+'\')"><i class="ti ti-info-circle"></i> Detail</button></td></tr>';
                            }).join('');
                            // tabel baru: filter & pencarian lama dikosongkan agar sama dengan isi tabel
                            document.getElementById('onuFilterStatus').value = '';
                            document.getElementById('onuFilterNama').value = '';
                            document.getElementById('onuSearch').value = '';
                            initOnuTable();
                            isiDropdownNama();
                            muatNama(rows, ++onuGen);
                        })
                        .catch(err => {
                            console.error('[NetMon ZTE] muatOnu', err);
                            stat.textContent = (err instanceof SyntaxError)
                                ? 'Respon server tidak valid (bukan JSON). Coba muat ulang halaman / login lagi.'
                                : 'Permintaan gagal: ' + (err && err.message ? err.message : 'coba lagi.');
                        })
                        .finally(() => { btn.disabled=false; btn.innerHTML='<i class="ti ti-list-search"></i> Tampilkan ONU'; });
                }

                // Isi kolom Nama/No. Pelanggan di latar belakang lewat API DataTable (agar ikut search & export)
                // Nama/No. Pelanggan: yang sudah ada di cache server (< 5 menit) langsung tampil dari onu-data;
                // sisanya dibaca 64 ONU per permintaan (satu sesi SSH, per ONU berhenti di prompt OLT).
                // Lewat API DataTable agar ikut search & export.
                function muatNama(rows, gen) {
                    const stat = document.getElementById('onuStatus');
                    const total = rows.length;
                    let selesai = rows.filter(r => r.nama !== undefined).length;
                    const antre = rows.filter(r => r.nama === undefined).map(r => r.id);
                    const sudahUlang = {};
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
                            ? 'Membaca nama pelanggan dari OLT: ' + selesai + ' / ' + total + ' ...'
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
                        aktif++;
                        fetch(ONU.urlNama, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({id:ONU.id, onus:part.join(',')}) })
                            .then(r => r.json())
                            .then(res => {
                                const data = (res.ok && res.data) ? res.data : {};
                                part.forEach(onu => {
                                    if (data[onu]) { isi(onu, data[onu].name || '-'); selesai++; }
                                    else if (res.ok && !sudahUlang[onu]) { sudahUlang[onu] = 1; antre.push(onu); } // belum sempat terbaca: ulang sekali
                                    else { isi(onu, '-'); selesai++; }
                                });
                            })
                            .catch(() => part.forEach(onu => { isi(onu, '-'); selesai++; }))
                            .finally(() => { aktif--; if (gen === onuGen && onuDT) { onuDT.draw(false); isiDropdownNama(); } progres(); ambil(); });
                    }
                    progres();
                    if (!antre.length) return;
                    for (let k = 0; k < jalur; k++) ambil();
                }

                // ====== Filter status, pencarian, reset ======
                document.getElementById('onuFilterStatus').addEventListener('change', function () {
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
                    if (onuDT) { onuDT.column(4).search(''); onuDT.column(2).search(''); onuDT.search('').draw(); }
                });

                function barisInfo(label, nilai) {
                    if (nilai === undefined || nilai === null || nilai === '') return '';
                    return '<tr><td style="padding:5px 10px;color:#64748b;white-space:nowrap">'+esc(label)+'</td><td style="padding:5px 10px;font-weight:600">'+esc(nilai)+'</td></tr>';
                }
                function seksiInfo(judul) {
                    return '<tr><td colspan="2" style="padding:14px 10px 5px;font-weight:700;color:#1e293b;border-bottom:1px solid #e3e8ee">'+esc(judul)+'</td></tr>';
                }

                function detailOnu(onu) {
                    Swal.fire({ title:'Membaca ONU '+esc(onu), html:'<i class="ti ti-loader"></i> Menghubungi OLT...', allowOutsideClick:false, didOpen:()=>Swal.showLoading() });
                    fetch(ONU.urlDetail, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:new URLSearchParams({id:ONU.id, onu}) })
                        .then(r => r.json())
                        .then(res => {
                            if (!res.ok) { Swal.fire({icon:'error',title:'Gagal',text:res.pesan}); return; }
                            const d = res.detail || {}, a = res.atten || {}, ip = res.iphost || {};
                            const acsBadge = res.acs
                                ? '<span class="onu-badge onu-good"><i class="ti ti-cloud-check"></i> Terkoneksi ke ACS</span>'
                                : '<span class="onu-badge onu-unknown"><i class="ti ti-cloud-off"></i> Belum terkoneksi ke ACS</span>';
                            let html = '<div style="margin:2px 0 12px">'+acsBadge+'</div>';
                            html += '<table style="width:100%;text-align:left;border-collapse:collapse">';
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
                            if (!ip.ip && !ip.mac) html += '<tr><td colspan="2" style="padding:6px 10px;color:#94a3b8">IP management tidak terbaca.</td></tr>';
                            html += '</table>';
                            Swal.fire({ title:'ONU '+esc(onu), html, width:540, confirmButtonColor:'#2f6bff' });
                        })
                        .catch(() => Swal.fire({icon:'error',title:'Gagal',text:'Permintaan gagal, coba lagi.'}));
                }
            </script>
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