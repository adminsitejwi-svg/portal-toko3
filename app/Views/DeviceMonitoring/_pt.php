<?php
// Isi halaman PT (dipanggil dari DeviceMonitoring/index.php). Tampilan & alurnya mengikuti Data IP Public:
// pohon di kiri, daftar judul / sub judul dan tabel device di kanan. Tingkat sub judul tidak dibatasi.
$jsonAman = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

$anakDari = $deviceDari = [];
foreach ($pohon as $j) {
    $anakDari[(int) $j['parent_id']][] = $j;
}
foreach ($device as $d) {
    $deviceDari[(int) ($d['judul_id'] ?? 0)][] = $d;
}

// ikon judul / sub judul / PT, digambar ulang dari public/d/tampilan iconn.jpg (15 x 15 piksel)
$ikonGrup = '<svg class="ip-ikon" viewBox="0 0 15 15" aria-hidden="true">'
    . '<path fill="none" stroke="currentColor" d="M.5 5V.5h10V3"/>'
    . '<path fill="#fff" d="M4 4h11v6H4z"/><path fill="none" stroke="currentColor" d="M4.5 8V4.5h10v5H13"/>'
    . '<path fill="#e58fb0" d="M6 6h5v2H6z"/><path fill="#b5b5b5" d="M12 6h1v2h-1z"/>'
    . '<path fill="#fff" stroke="currentColor" d="M.5 9.5h10v5H.5z"/>'
    . '<path fill="#b0607f" d="M2 11h3v2H2z"/><path fill="#8f8f8f" d="M7 11h2v2H7z"/></svg>';

// ikon device, digambar ulang dari public/d/icon sensor.jpg (kotak 15 x 8 piksel, satu titik merah & dua abu-abu)
$ikonDevice = '<svg class="ip-ikon" viewBox="0 0 15 15" aria-hidden="true">'
    . '<path fill="#fff" stroke="currentColor" d="M.5 4.5h14v7H.5z"/>'
    . '<path fill="#f0bdd3" d="M2 6h4v4H2z"/><path fill="#e07ba3" d="M3 6h2v4H3zM2 7h4v2H2z"/><path fill="#b02c5e" d="M3 7h2v2H3z"/>'
    . '<path fill="#c6c9cb" d="M7 6h5v4H7z"/><path fill="#6e7374" d="M7 7h1v2H7zM10 7h2v2h-2z"/></svg>';

$daunDevice = static function (array $d) use ($ikonDevice): string {
    return '<a class="ip-item ip-leaf" role="button" tabindex="0" data-pilih="device" data-id="' . (int) $d['id'] . '" title="' . esc($d['hostname'] . ' - ' . $d['ip_address'], 'attr') . '">'
        . $ikonDevice . '<span>' . esc($d['hostname']) . '<small class="ip-leaf-desk">' . esc($d['ip_address']) . '</small></span></a>';
};
$cabang = static function (int $induk) use (&$cabang, $anakDari, $deviceDari, $daunDevice, $ikonGrup): string {
    $html = '';
    foreach ($anakDari[$induk] ?? [] as $j) {
        $html .= '<div class="ip-grup"><a class="ip-item ip-folder" role="button" tabindex="0" data-pilih="judul" data-id="' . (int) $j['id'] . '" title="' . esc($j['nama'], 'attr') . '">'
            . '<i class="ip-caret"></i>' . $ikonGrup . '<span>' . esc($j['nama']) . '</span><em></em></a>'
            . '<div class="ip-anak">' . $cabang((int) $j['id']) . '</div></div>';
    }
    foreach ($deviceDari[$induk] ?? [] as $d) {
        $html .= $daunDevice($d);
    }

    return $html;
};
?>
<style>
    /* ===== sama dengan halaman Data IP Public ===== */
    .ip-layout {
        display: grid;
        grid-template-columns: 300px minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .ip-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    .ip-side {
        position: sticky;
        top: 90px;
        margin-bottom: 0;
        padding: 14px 10px 10px;
        max-height: calc(100vh - 110px);
        display: flex;
        flex-direction: column;
    }

    @media (max-width: 1024px) {
        .ip-side {
            position: static;
            max-height: 60vh;
        }
    }

    .ip-side-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 6px 10px;
        border-bottom: 1px solid var(--rf-border);
        font-size: 14.5px;
    }

    .ip-side-head b i {
        color: #2f6bff;
        margin-right: 4px;
    }

    .ip-side-cari {
        position: relative;
        margin: 10px 4px 8px;
    }

    .ip-side-cari i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--rf-muted);
    }

    .ip-side-cari input {
        width: 100%;
        padding: 7px 10px 7px 32px;
        border: 1px solid var(--rf-border);
        border-radius: 9px;
        font-size: 13px;
        background: var(--rf-card);
        color: var(--rf-text);
        outline: none;
    }

    .ip-side-cari input:focus {
        border-color: #2f6bff;
    }

    .ip-tree {
        overflow: auto;
        padding: 0 2px;
        font-size: 13px;
    }

    /* sub judul bisa sangat dalam: pohon digulir ke samping, bukan dipersempit */
    .ip-item {
        display: flex;
        align-items: center;
        gap: 6px;
        width: max-content;
        min-width: 100%;
        padding: 6px 8px;
        border-radius: 8px;
        cursor: pointer;
        color: var(--rf-text);
        user-select: none;
    }

    .ip-item:hover {
        background: var(--rf-soft);
    }

    .ip-item:focus-visible {
        outline: 2px solid #2f6bff;
        outline-offset: -2px;
    }

    .ip-item span {
        flex: 1;
        min-width: 0;
        max-width: 190px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ip-item em {
        font-style: normal;
        font-size: 11px;
        font-weight: 700;
        min-width: 22px;
        padding: 0 6px;
        border-radius: 999px;
        text-align: center;
        color: var(--rf-muted);
        background: var(--rf-soft);
    }

    .ip-item.is-aktif {
        color: #fff;
        background: linear-gradient(135deg, #4f8cff, #2f6bff);
    }

    .ip-pt {
        font-weight: 800;
        font-size: 12px;
        letter-spacing: .2px;
        margin-top: 6px;
    }

    .ip-ikon {
        flex: none;
        width: 15px;
        height: 15px;
        color: var(--rf-muted);
        shape-rendering: crispEdges;
    }

    .ip-card-nama .ip-ikon {
        width: 22px;
        height: 22px;
        shape-rendering: auto;
    }

    .ip-item.is-aktif .ip-ikon {
        color: #1e293b;
    }

    .ip-leaf {
        font-size: 12.5px;
    }

    .ip-item.is-aktif i,
    .ip-item.is-aktif em {
        color: #fff !important;
    }

    .ip-item.is-aktif em {
        background: rgba(255, 255, 255, .25);
    }

    .ip-item em.ada-down {
        color: #fff;
        background: #dc2626;
    }

    .ip-leaf-desk {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 1px;
        font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
        font-size: 11px;
        color: var(--rf-muted);
    }

    .ip-item.is-aktif .ip-leaf-desk {
        color: rgba(255, 255, 255, .85);
    }

    /* kotak + (tertutup) / - (terbuka) */
    .ip-caret {
        position: relative;
        z-index: 1;
        flex: none;
        box-sizing: border-box;
        width: 11px;
        height: 11px;
        border: 1px solid #868686;
        background: linear-gradient(#777, #777) center / 5px 1px no-repeat, linear-gradient(#777, #777) center / 1px 5px no-repeat #fff;
    }

    /* area klik lebih besar dari kotaknya */
    .ip-caret::after {
        content: "";
        position: absolute;
        inset: -9px -5px -9px -9px;
    }

    .ip-grup.is-buka>.ip-item .ip-caret {
        background: linear-gradient(#777, #777) center / 5px 1px no-repeat #fff;
    }

    .ip-anak {
        display: none;
        margin-left: 21px;
    }

    /* garis penghubung: lurus lewat tengah kotak +/-, berhenti di isi terakhir */
    .ip-anak>* {
        position: relative;
    }

    .ip-anak>*::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: 13px;
        width: 1px;
        background: var(--rf-muted);
        opacity: .45;
        pointer-events: none;
    }

    .ip-anak>.ip-grup:last-child::before {
        bottom: auto;
        height: 16px;
    }

    .ip-anak>.ip-leaf {
        padding-left: 26px;
    }

    .ip-anak>.ip-leaf:last-child::before {
        bottom: 50%;
    }

    .ip-grup.is-buka>.ip-anak {
        display: block;
    }

    /* judul yang belum berisi apa pun: tidak ada yang bisa dibuka */
    .ip-anak:empty {
        display: none !important;
    }

    .ip-grup:has(>.ip-anak:empty)>.ip-item .ip-caret {
        visibility: hidden;
    }

    .ip-kosong {
        padding: 4px 10px;
        font-size: 13px;
        color: var(--rf-muted);
    }

    .ip-cari-sembunyi {
        display: none !important;
    }

    .ipam-panel {
        padding: 18px 20px;
        margin-bottom: 0;
    }

    .ip-subjudul {
        margin-bottom: 12px;
        font-weight: 700;
        color: var(--rf-head);
    }

    .ip-card-list {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 8px;
    }

    .ip-card-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        padding: 11px 13px;
        border: 1px solid var(--rf-border);
        border-radius: 8px;
        background: var(--rf-card);
        color: var(--rf-text);
    }

    .ip-card-row:hover {
        background: var(--rf-soft);
        border-color: #2f6bff;
    }

    .ip-card-nama {
        display: flex;
        flex: 1;
        align-items: center;
        gap: 8px;
        min-width: 0;
        text-align: left;
        font-weight: 500;
    }

    .ip-card-nama b {
        font-weight: 500;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ip-card-aksi {
        display: flex;
        gap: 2px;
    }

    .ip-card-aksi button {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        font-size: 16px;
        color: var(--rf-muted);
    }

    .ip-card-aksi button:hover {
        color: #2f6bff;
        background: rgba(47, 107, 255, .12);
    }

    .ip-card-aksi button.is-hapus:hover {
        color: #dc2626;
        background: rgba(220, 38, 38, .12);
    }

    .ip-jml {
        flex: none;
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 999px;
        color: #15803d;
        background: rgba(22, 163, 74, .12);
        white-space: nowrap;
    }

    .ip-jml.is-device {
        color: #2f6bff;
        background: rgba(47, 107, 255, .12);
    }

    .ipam-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    .ipam-head h2 {
        font-size: 17px;
        font-weight: 800;
        color: var(--rf-head);
        overflow-wrap: anywhere;
    }

    .ipam-table {
        border-collapse: collapse !important;
        font-size: 13px;
    }

    .ipam-table thead th {
        padding: 10px 12px !important;
        border-top: 1px solid var(--rf-border);
        border-bottom: 1px solid var(--rf-border) !important;
        background: var(--rf-soft);
        color: #2f6bff;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .ipam-table tbody td {
        padding: 9px 12px !important;
        border-bottom: 1px solid var(--rf-border);
        color: var(--rf-text);
        vertical-align: middle;
    }

    .ipam-table tbody tr:hover td {
        background: var(--rf-soft);
    }

    .ipam-link {
        color: #2f6bff;
        font-weight: 600;
        text-align: left;
    }

    .ipam-link:hover {
        text-decoration: underline;
    }

    .ipam-btn-grup {
        display: inline-flex;
        border: 1px solid var(--rf-border);
        border-radius: 5px;
        overflow: hidden;
    }

    .ipam-btn-grup a,
    .ipam-btn-grup button {
        width: 30px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: var(--rf-text);
        background: var(--rf-card);
    }

    .ipam-btn-grup>*+* {
        border-left: 1px solid var(--rf-border);
    }

    .ipam-btn-grup a:hover,
    .ipam-btn-grup button:hover {
        color: #fff;
        background: #2f6bff;
    }

    .ipam-btn-grup button.is-hapus:hover {
        background: #dc2626;
    }

    #hierarkiKonten:not(.hidden)+#wadahTabel:not(.hidden) {
        margin-top: 20px;
    }

    /* ===== tabel sensor device ===== */
    .sn-alat {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin: 18px 0 10px;
    }

    .sn-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border: 1px solid var(--rf-border);
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--rf-text);
        background: var(--rf-card);
    }

    .sn-chip.is-aktif {
        border-color: #2f6bff;
        box-shadow: 0 0 0 1px #2f6bff;
    }

    .sn-ic {
        flex: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 17px;
        height: 17px;
        border-radius: 2px;
        font-size: 11px;
        font-weight: 800;
        font-style: normal;
        line-height: 1;
        color: #fff;
    }

    .sn-ic.is-Up { background: #5f9e14; }
    .sn-ic.is-Down { background: #d71920; }
    .sn-ic.is-Warning { background: #d9a400; }
    .sn-ic.is-Paused { background: #3f7fc4; }
    .sn-ic.is-Unknown { background: #7b8794; }

    .sn-tabel {
        width: 100%;
        min-width: 960px;
        table-layout: fixed;
    }

    .sn-tabel thead button {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-weight: 700;
        color: inherit;
    }

    .ipam-table.sn-tabel tbody td {
        padding: 5px 12px !important;
        overflow-wrap: anywhere;
    }

    .sn-tabel tbody tr:nth-child(even) td {
        background: var(--rf-soft);
    }

    .sn-tabel tbody tr.is-Down td {
        background: rgba(215, 25, 32, .13);
    }

    .sn-nama {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .sn-nama a {
        color: var(--rf-head);
        font-weight: 500;
    }

    .sn-nama a:hover {
        color: #2f6bff;
        text-decoration: underline;
    }

    /* bentuk mengikuti PRTG: nama di kiri, grafik abu-abu di separuh kanan, nilai terakhir menimpa grafik */
    .sn-grafik {
        --sn-garis: rgba(0, 0, 0, .25);
        --sn-isi: rgba(0, 0, 0, .1);
        position: relative;
        height: 24px;
        border-bottom: 1px solid var(--sn-garis);
        font-size: 11.5px;
        line-height: 21px;
        white-space: nowrap;
        color: var(--rf-text);
    }

    .dark .sn-grafik {
        --sn-garis: rgba(255, 255, 255, .42);
        --sn-isi: rgba(255, 255, 255, .15);
    }

    .sn-grafik span {
        position: absolute;
        left: 2px;
        width: calc(49% - 2px);
        overflow: hidden;
    }

    .sn-grafik svg {
        position: absolute;
        left: 49%;
        bottom: -1px;
        width: 51%;
        height: 23px;
    }

    .sn-grafik .sn-isi {
        fill: var(--sn-isi);
    }

    .sn-grafik .sn-garis {
        fill: none;
        stroke: var(--sn-garis);
        stroke-width: 1;
        vector-effect: non-scaling-stroke;
    }

    .sn-grafik b {
        position: absolute;
        right: 0;
        font-weight: 600;
        color: var(--rf-head);
    }

    .sn-hal button {
        min-width: 34px;
        padding: 6px 12px;
        border: 1px solid var(--rf-border);
        border-radius: 8px;
        font-size: 13px;
        color: var(--rf-text);
        background: var(--rf-card);
    }

    .sn-hal button:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    /* ===== rincian satu device ===== */
    .ip-rinci {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 14px 20px;
        padding: 16px;
        border: 1px solid var(--rf-border);
        border-radius: 8px;
    }

    .ip-rinci dt {
        font-size: 12px;
        color: var(--rf-muted);
    }

    .ip-rinci dd {
        margin-top: 2px;
        font-weight: 600;
        color: var(--rf-text);
        overflow-wrap: anywhere;
    }

    /* ===== pop up Pilih Device ===== */
    .dj-daftar {
        max-height: 42vh;
        overflow: auto;
        border: 1px solid var(--rf-border, #e8ecf5);
        border-radius: 10px;
    }

    .dj-daftar label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        cursor: pointer;
        border-bottom: 1px solid var(--rf-border, #e8ecf5);
    }

    .dj-daftar label.hidden {
        display: none;
    }

    .dj-daftar small {
        display: block;
        opacity: .75;
    }

    /* ===== layar HP ===== */
    @media (max-width: 640px) {
        .ipam-panel {
            padding: 16px 14px;
        }

        #alatTabel,
        #alatTabel>.relative:first-child,
        #cariDevice {
            width: 100%;
        }

        /* nama & jumlah di baris atas, tombol aksi di baris bawah */
        .ip-card-row {
            flex-wrap: wrap;
            gap: 8px;
        }

        .ip-card-nama {
            flex: 1 1 100%;
            flex-wrap: wrap;
        }

        .ip-card-nama b {
            max-width: calc(100% - 28px);
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .ip-card-aksi {
            flex: 1 1 100%;
            justify-content: flex-end;
            gap: 6px;
            padding-top: 6px;
            border-top: 1px solid var(--rf-border);
        }

        .ip-card-aksi button {
            width: 38px;
            height: 36px;
            font-size: 18px;
        }
    }
</style>

<div class="ip-layout">
    <!-- ====== KIRI: POHON JUDUL, SUB JUDUL & DEVICE ====== -->
    <aside class="ip-side card">
        <div class="ip-side-head">
            <b><i class="ti ti-sitemap"></i> Judul &amp; Sub Judul</b>
        </div>
        <div class="ip-side-cari">
            <i class="ti ti-search"></i>
            <input type="text" id="cariPohon" placeholder="Cari judul / device..." aria-label="Cari judul atau device">
        </div>
        <div class="ip-tree" id="ipTree">
            <div class="ip-grup is-buka">
                <a class="ip-item ip-pt" role="button" tabindex="0" data-pilih="pt" data-id="0">
                    <i class="ip-caret"></i><?= $ikonGrup ?><span title="<?= esc($namaPt, 'attr') ?>"><?= esc($namaPt) ?></span><em></em>
                </a>
                <div class="ip-anak"><?= $cabang(0) ?></div>
            </div>
        </div>
    </aside>

    <!-- ====== KANAN: DAFTAR JUDUL / SUB JUDUL & TABEL DEVICE ====== -->
    <section class="card min-w-0 ipam-panel">
        <div class="ipam-head">
            <h2><i class="ti ti-devices"></i> Data Device <small id="ipPilihanNama"></small></h2>
            <div class="flex items-center gap-3 flex-wrap" id="alatTabel">
                <div class="relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="cariDevice" aria-label="Cari device" class="pl-9 pr-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1d2630] text-gray-800 dark:text-gray-200 focus:outline-none focus:border-blue-500 w-64" placeholder="Cari hostname, IP, model..." />
                </div>
                <button type="button" onclick="bukaPilihDevice()" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-medium flex items-center gap-2"><i class="ti ti-checkbox"></i> Pilih Device</button>
                <div class="relative inline-block text-left">
                    <button type="button" id="btnExport" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium flex items-center gap-2">
                        <i class="ti ti-download"></i> Export <i class="ti ti-chevron-down text-xs"></i>
                    </button>
                    <div id="exportMenu" class="hidden absolute right-0 mt-2 w-44 bg-white dark:bg-[#263240] rounded-lg shadow-xl border border-gray-100 dark:border-gray-700 z-50 overflow-hidden py-1"></div>
                </div>
            </div>
        </div>

        <div id="hierarkiKonten" class="hidden"></div>

        <div id="wadahTabel" class="hidden">
            <select id="dmBaris" aria-label="Jumlah device per halaman" title="Jumlah device per halaman" class="mb-3 px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1d2630] text-gray-800 dark:text-gray-200"><option>20</option><option>50</option><option>100</option></select>
            <div class="table-scroll">
                <table id="dmTable" class="ipam-table display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>Hostname</th>
                            <th>IP Address</th>
                            <th>Judul / Sub Judul</th>
                            <th>Vendor</th>
                            <th>Model</th>
                            <th>Device Group</th>
                            <th>Status</th>
                            <th>Response</th>
                            <th>Uptime</th>
                            <th>Description</th>
                            <th class="no-export">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tabel as $row) : ?>
                            <?php
                            $id = (int) $row['id'];
                            $st = $status($row);
                            [$sKelas, $sIkon] = $statusBadge[$st];
                            ?>
                            <tr data-id="<?= $id ?>" data-judul="<?= (int) ($row['judul_id'] ?? 0) ?>">
                                <td><button type="button" class="ipam-link" onclick="pilih('device', <?= $id ?>)"><?= esc($row['hostname']) ?></button></td>
                                <td><button type="button" class="ipam-link" onclick="pilih('device', <?= $id ?>)"><?= esc($row['ip_address']) ?></button></td>
                                <td><?= esc($row['jalur'] ?: '-') ?></td>
                                <td><?= esc($row['vendor']) ?></td>
                                <td><?= esc($row['model'] ?: '-') ?></td>
                                <td><?= esc($row['device_group']) ?></td>
                                <td class="dm-status">
                                    <span class="rb <?= $sKelas ?>"><i class="ti <?= $sIkon ?>"></i><?= esc($st) ?></span>
                                    <div class="rb-sub" title="<?= esc($row['last_error'] ?? '', 'attr') ?>"><?= $row['last_poll'] ? $fmt($row['last_poll']) : 'Belum pernah di-poll' ?></div>
                                </td>
                                <td class="dm-ms" data-order="<?= $row['response_ms'] !== null ? (int) $row['response_ms'] : -1 ?>"><?= $row['response_ms'] !== null && $row['status'] === 'Up' ? (int) $row['response_ms'] . ' ms' : '-' ?></td>
                                <td class="dm-uptime"><?= $row['status'] === 'Up' ? \App\Libraries\SnmpKlien::formatUptime($row['sys_uptime'] !== null ? (int) $row['sys_uptime'] : null) : '-' ?></td>
                                <td><span class="cell-clip" title="<?= esc($row['deskripsi'] ?? '', 'attr') ?>"><?= esc($row['deskripsi'] ?: '-') ?></span></td>
                                <td>
                                    <span class="ipam-btn-grup">
                                        <a href="<?= site_url('DeviceMonitoring/view/' . $id . $qPt) ?>" title="Detail" aria-label="Detail"><i class="ti ti-eye"></i></a>
                                        <?php if (\App\Models\DeviceMonitoringModel::bisaPoll($row)) : ?>
                                            <button type="button" title="Poll sekarang" aria-label="Poll sekarang" onclick="pollSatu(<?= $id ?>, this)"><i class="ti ti-refresh"></i></button>
                                        <?php endif; ?>
                                        <a href="<?= site_url('DeviceMonitoring/edit/' . $id . $qPt) ?>" title="Edit" aria-label="Edit"><i class="ti ti-pencil"></i></a>
                                        <button type="button" class="is-hapus" title="Hapus" aria-label="Hapus" data-nama="<?= esc($row['hostname'] . ' (' . $row['ip_address'] . ')', 'attr') ?>" onclick="confirmDelete(<?= $id ?>, this.dataset.nama)"><i class="ti ti-x"></i></button>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- rincian device yang dipilih -->
        <div id="panelDevice" class="hidden">
            <div id="infoDevice"></div>
            <div class="sn-alat">
                <div class="flex flex-wrap gap-2" id="snChip"></div>
                <div class="flex flex-wrap items-center gap-2">
                    <select id="snBaris" aria-label="Jumlah baris per halaman" title="Jumlah baris per halaman" class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1d2630] text-gray-800 dark:text-gray-200"><option>20</option><option>50</option><option>100</option></select>
                    <select id="snJenis" aria-label="Jenis sensor" class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1d2630] text-gray-800 dark:text-gray-200">
                        <option value="">Semua sensor</option>
                        <option value="tanpa">Tanpa sesi PPPoE pelanggan</option>
                        <option value="hanya">Hanya sesi PPPoE pelanggan</option>
                    </select>
                    <input type="text" id="snCari" aria-label="Cari sensor" placeholder="Cari sensor / interface..." class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-[#1d2630] text-gray-800 dark:text-gray-200 focus:outline-none focus:border-blue-500 w-56">
                </div>
            </div>
            <div class="table-scroll">
                <table class="ipam-table sn-tabel">
                    <colgroup><col style="width:70px"><col><col style="width:100px"><col style="width:30%"><col style="width:230px"></colgroup>
                    <thead>
                        <tr>
                            <th><button type="button" data-urut="pos">Pos</button></th>
                            <th><button type="button" data-urut="nama">Sensor</button></th>
                            <th><button type="button" data-urut="status">Status</button></th>
                            <th>Message</th>
                            <th title="Grafik 24 jam terakhir"><button type="button" data-urut="nilai">Graph</button></th>
                        </tr>
                    </thead>
                    <tbody id="snIsi"></tbody>
                </table>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3 mt-3">
                <span class="text-sm"><span id="snInfo"></span><span id="snWaktu"></span></span>
                <span class="sn-hal flex items-center gap-2">
                    <button type="button" id="snSebelum">Sebelumnya</button>
                    <span class="text-sm" id="snHal"></span>
                    <button type="button" id="snLanjut">Selanjutnya</button>
                </span>
            </div>
        </div>

        <p class="rf-hint mt-3"><i class="ti ti-info-circle"></i> Status device diperbarui otomatis selama halaman ini terbuka. <span id="infoPoll"></span></p>
    </section>
</div>

<!-- ====== POP UP TAMBAH / UBAH JUDUL ====== -->
<div id="modal_judul" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
    <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-xl p-6 rfo-form">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold" id="djFormJudul"></h3>
            <button type="button" onclick="tutupModal('modal_judul')" aria-label="Tutup"><i class="ti ti-x text-2xl"></i></button>
        </div>
        <form method="POST" id="formJudul">
            <?= csrf_field() ?>
            <input type="hidden" name="id">
            <input type="hidden" name="parent_id">
            <div class="rf-group dj-khusus-sub">
                <label class="rf-label" for="djJudul">Judul <span class="req">*</span></label>
                <select class="rf-input" id="djJudul"></select>
            </div>
            <div class="rf-group">
                <label class="rf-label" for="djPerusahaan">Perusahaan</label>
                <input class="rf-input" id="djPerusahaan" value="<?= esc($namaPt, 'attr') ?>" readonly tabindex="-1">
            </div>
            <div class="rf-group dj-khusus-sub">
                <label class="rf-label" for="djInduk">Induk Sub Judul</label>
                <select class="rf-input" id="djInduk"></select>
                <p class="rf-hint">Pilih bila sub judul ini berada di dalam sub judul lain. Kosongkan bila langsung di bawah Judul.</p>
            </div>
            <div class="rf-group">
                <label class="rf-label" for="djNama"><span id="djLabelNama"></span> <span class="req">*</span></label>
                <input class="rf-input" name="nama" id="djNama" maxlength="150" required>
            </div>
            <div class="d-flex">
                <button type="submit"><i class="ti ti-device-floppy"></i> Simpan</button>
                <button type="button" class="btn-back" onclick="tutupModal('modal_judul')">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ====== POP UP PILIH DEVICE YANG SUDAH TERDAFTAR ====== -->
<div id="modal_device" class="fixed inset-0 bg-black/50 hidden z-[1100] flex items-center justify-center p-4">
    <div class="bg-white dark:bg-[#263240] rounded-xl shadow-xl w-full max-w-2xl p-6 rfo-form">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-xl font-bold">Pilih Device</h3>
            <button type="button" onclick="tutupModal('modal_device')" aria-label="Tutup"><i class="ti ti-x text-2xl"></i></button>
        </div>
        <form method="POST" action="<?= site_url('DeviceMonitoring/pt/' . $pt . '/device') ?>" id="formPilihDevice">
            <?= csrf_field() ?>
            <input type="hidden" name="judul_id">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
                <div class="rf-group">
                    <label class="rf-label" for="djTujuan">Judul <span class="req">*</span></label>
                    <select class="rf-input" id="djTujuan"></select>
                </div>
                <div class="rf-group">
                    <label class="rf-label" for="djTujuanSub">Sub Judul</label>
                    <select class="rf-input" id="djTujuanSub"></select>
                </div>
            </div>
            <div class="rf-group">
                <label class="rf-label" for="djCari">Device terdaftar</label>
                <input class="rf-input mb-2" type="text" id="djCari" placeholder="Cari hostname, IP, atau PT...">
                <div class="dj-daftar">
                    <?php foreach ($semuaDevice as $d) : ?>
                        <?php $tempat = implode(' › ', array_filter([$d['nama_pt'], $d['jalur']])) ?: 'Belum ditentukan PT-nya'; ?>
                        <label>
                            <input type="checkbox" name="device[]" value="<?= (int) $d['id'] ?>">
                            <span><b><?= esc($d['hostname']) ?></b> (<?= esc($d['ip_address']) ?>)<small><?= str_replace(' › ', ' <span class="whitespace-nowrap">-&gt;</span> ', esc($tempat)) ?></small></span>
                        </label>
                    <?php endforeach; ?>
                    <?php if (! $semuaDevice) : ?>
                        <p class="p-3 text-sm">Belum ada device terdaftar. Tambahkan lewat tombol Tambah Device.</p>
                    <?php endif; ?>
                </div>
                <p class="rf-hint">Satu device hanya berada di satu tempat: device yang sudah punya tempat akan dipindahkan.</p>
            </div>
            <div class="d-flex">
                <button type="submit"><i class="ti ti-device-floppy"></i> Simpan</button>
                <button type="button" class="btn-back" onclick="tutupModal('modal_device')">Batal</button>
            </div>
        </form>
    </div>
</div>

<form method="POST" id="formHapusJudul" action="<?= site_url('DeviceMonitoring/pt/' . $pt . '/judul/delete') ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id">
</form>

<?= view('DeviceMonitoring/_pilih_judul') ?>
<script>
    const URL_JUDUL = '<?= site_url('DeviceMonitoring/pt/' . $pt . '/judul') ?>/';
    const URL_TAMBAH = '<?= site_url('DeviceMonitoring/create?pt=' . $pt) ?>';
    const URL_DM = '<?= site_url('DeviceMonitoring') ?>/';
    const Q_PT = '<?= $qPt ?>';
    const NAMA_PT = <?= json_encode($namaPt, $jsonAman) ?>;
    const TAMPIL = <?= json_encode($tampil, $jsonAman) ?>; // kartu statistik yang dipilih (up / down / lainnya)
    // urut seperti pohon; leluhur = id semua induknya
    const JUDUL = new Map(<?= json_encode(array_map(static fn ($j) => [(int) $j['id'], ['id' => (int) $j['id'], 'induk' => (int) $j['parent_id'], 'nama' => $j['nama'], 'jalur' => $j['jalur'], 'leluhur' => $j['leluhur']]], array_values($pohon)), $jsonAman) ?>);
    // device milik PT ini; status, response & uptime diperbarui hasil polling
    const DEVICE_PT = new Map(<?= json_encode(array_map(static fn ($d) => [(int) $d['id'], [
        'id'          => (int) $d['id'],
        'judul'       => (int) ($d['judul_id'] ?? 0),
        'hostname'    => $d['hostname'],
        'ip'          => $d['ip_address'],
        'vendor'      => $d['vendor'],
        'model'       => $d['model'],
        'group'       => $d['device_group'],
        'lokasi'      => $d['lokasi'],
        'deskripsi'   => $d['deskripsi'],
        'snmp'        => $d['snmp_version'] . ' : ' . (int) $d['snmp_port'],
        'interval'    => (int) $d['polling_interval'],
        'bisaPoll'    => \App\Models\DeviceMonitoringModel::bisaPoll($d),
        'status'      => $status($d),
        'response_ms' => $d['response_ms'] !== null ? (int) $d['response_ms'] : null,
        'uptime'      => \App\Libraries\SnmpKlien::formatUptime($d['sys_uptime'] !== null ? (int) $d['sys_uptime'] : null),
        'last_poll'   => $d['last_poll'] ? $fmt($d['last_poll']) : null,
        'last_error'  => $d['last_error'],
    ]], $device), $jsonAman) ?>);

    // yang sedang dipilih di pohon. jenis: 'pt' | 'judul' | 'device'
    let PILIH = { jenis: 'pt', id: 0 };
    let SEDANG_EKSPOR = false;
    window.JUDUL_AKTIF = 0; // judul terpilih (atau judul milik device terpilih); 0 = belum ada
    const $id = id => document.getElementById(id);

    // judul sama dengan pilihan atau berada di bawahnya; pilihan 0 = seluruh PT
    function termasuk(judul, pilihan) {
        return pilihan === 0 || judul === pilihan || (JUDUL.has(judul) && JUDUL.get(judul).leluhur.includes(pilihan));
    }
    const IKON_GRUP = <?= json_encode($ikonGrup, $jsonAman) ?>;
    const subDari = id => [...JUDUL.values()].filter(j => j.induk === id);
    const kataCari = () => $id('cariDevice').value.trim();

    // ====== POHON ======
    // angka = jumlah device termasuk di sub judulnya, merah bila ada yang Down
    function hitungPohon() {
        const list = [...DEVICE_PT.values()];
        document.querySelectorAll('#ipTree .ip-item').forEach(el => {
            const id = +el.dataset.id;
            if (el.dataset.pilih === 'device') {
                const s = DEVICE_PT.get(id).status;
                el.classList.toggle('is-up', s === 'Up');
                el.classList.toggle('is-down', s === 'Down');
                return;
            }
            const isi = list.filter(d => termasuk(d.judul, id));
            const down = isi.filter(d => d.status === 'Down').length;
            const em = el.querySelector('em');
            em.textContent = isi.length;
            em.classList.toggle('ada-down', down > 0);
            em.title = isi.length + ' device' + (down ? ', ' + down + ' Down' : '');
        });
    }

    // dipanggil setelah polling (script di DeviceMonitoring/index.php)
    function segarkanPt(list) {
        const aktif = PILIH.jenis === 'device' ? DEVICE_PT.get(PILIH.id) : null;
        const pollLama = aktif && aktif.last_poll;
        list.forEach(d => DEVICE_PT.has(d.id) && Object.assign(DEVICE_PT.get(d.id), d));
        hitungPohon();
        if (!aktif) return;
        tampilDevice();
        if (aktif.last_poll !== pollLama) muatSensor(); // ada hasil polling baru
    }

    function pilih(jenis, id) {
        id = +id;
        if ((jenis === 'judul' && !JUDUL.has(id)) || (jenis === 'device' && !DEVICE_PT.has(id))) {
            jenis = 'pt';
            id = 0;
        }
        PILIH = { jenis, id };
        window.JUDUL_AKTIF = jenis === 'device' ? DEVICE_PT.get(id).judul : id;
        $id('cariDevice').value = '';

        const el = document.querySelector('#ipTree [data-pilih="' + jenis + '"][data-id="' + id + '"]');
        document.querySelectorAll('#ipTree .ip-item.is-aktif').forEach(x => x.classList.remove('is-aktif'));
        el.classList.add('is-aktif');
        // buka semua induknya supaya yang dipilih terlihat
        for (let g = el.closest('.ip-grup'); g; g = g.parentElement.closest('.ip-grup')) g.classList.add('is-buka');

        // pilihan ikut di URL agar tetap sama saat halaman dimuat ulang
        const u = new URL(location.href);
        u.searchParams.delete('judul');
        u.searchParams.delete('device');
        if (id) u.searchParams.set(jenis, id);
        history.replaceState(null, '', u);
        tampilIsi();
    }

    $id('ipTree').addEventListener('click', e => {
        const item = e.target.closest('.ip-item');
        if (!item) return;
        if (e.target.closest('.ip-caret')) return void item.parentElement.classList.toggle('is-buka');
        pilih(item.dataset.pilih, item.dataset.id);
    });
    $id('ipTree').addEventListener('keydown', e => {
        const item = e.target.closest('.ip-item');
        if (!item) return;
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            pilih(item.dataset.pilih, item.dataset.id);
        } else if ((e.key === 'ArrowRight' || e.key === 'ArrowLeft') && item.dataset.pilih !== 'device') {
            e.preventDefault();
            item.parentElement.classList.toggle('is-buka', e.key === 'ArrowRight');
        }
    });

    $id('cariPohon').addEventListener('input', function() {
        const kata = this.value.toLowerCase().trim();
        document.querySelectorAll('#ipTree .ip-item, #ipTree .ip-grup').forEach(x => x.classList.remove('ip-cari-sembunyi'));
        if (!kata) return;
        const ada = el => el.textContent.toLowerCase().includes(kata);
        document.querySelectorAll('#ipTree .ip-leaf').forEach(l => l.classList.toggle('ip-cari-sembunyi', !ada(l)));
        // dari yang terdalam ke atas; judul yang cocok menampilkan seluruh isinya
        [...document.querySelectorAll('#ipTree .ip-grup')].reverse().forEach(g => {
            const cocok = ada(g.querySelector(':scope > .ip-item > span'));
            if (cocok) g.querySelectorAll('.ip-cari-sembunyi').forEach(x => x.classList.remove('ip-cari-sembunyi'));
            const isi = [...g.querySelectorAll(':scope > .ip-anak > *')].some(x => !x.classList.contains('ip-cari-sembunyi'));
            g.classList.toggle('ip-cari-sembunyi', !cocok && !isi);
            if (isi) g.classList.add('is-buka');
        });
    });

    // ====== PANEL KANAN ======
    // Biasa: daftar sub judul + device yang langsung berada di judul terpilih.
    // Saat mencari / kartu statistik dipilih: tabel device termasuk yang ada di semua sub judulnya.
    const lintasSub = () => TAMPIL !== '' || kataCari() !== '';

    function tampilIsi() {
        const { jenis, id } = PILIH;
        const device = jenis === 'device';
        $id('ipPilihanNama').textContent = '— ' + (device ? DEVICE_PT.get(id).hostname : (id ? JUDUL.get(id).jalur : NAMA_PT));
        $id('alatTabel').classList.toggle('hidden', device);
        $id('panelDevice').classList.toggle('hidden', !device);
        if (device) {
            $id('hierarkiKonten').classList.add('hidden');
            $id('wadahTabel').classList.add('hidden');
            tampilDevice();
            return bukaSensor();
        }

        const langsung = [...DEVICE_PT.values()].some(d => d.judul === id);
        const tabel = lintasSub() || langsung;
        const kartu = !lintasSub() && (subDari(id).length > 0 || !langsung);
        $id('hierarkiKonten').classList.toggle('hidden', !kartu);
        $id('wadahTabel').classList.toggle('hidden', !tabel);
        if (kartu) tampilKartu(id);
        window.DM_TABLE.column(2).visible(lintasSub());
        window.DM_TABLE.search(kataCari()).draw();
        if (tabel) window.DM_TABLE.columns.adjust();
    }

    function tampilKartu(id) {
        const items = subDari(id);
        let html;
        if (items.length) {
            const list = [...DEVICE_PT.values()];
            html = '<div class="ip-subjudul">Daftar ' + (id ? 'Sub Judul' : 'Judul') + ':</div><div class="ip-card-list">' + items.map(x => {
                const sub = subDari(x.id).length;
                const dev = list.filter(d => termasuk(d.judul, x.id)).length;
                return `<div class="ip-card-row">
                    <button type="button" class="ip-card-nama" onclick="pilih('judul', ${x.id})">
                        ${IKON_GRUP}<b>${escapeHtml(x.nama)}</b>
                        ${sub ? `<span class="ip-jml">${sub} sub judul</span>` : ''}
                        ${dev ? `<span class="ip-jml is-device">${dev} device</span>` : ''}
                    </button>
                    <span class="ip-card-aksi">
                        <button type="button" title="Tambah Device di sini" aria-label="Tambah Device di sini" onclick="tambahDevice(${x.id})"><i class="ti ti-device-desktop-plus"></i></button>
                        <button type="button" title="Tambah Sub Judul di dalamnya" aria-label="Tambah Sub Judul di dalamnya" onclick="formJudul(${x.id})"><i class="ti ti-folder-plus"></i></button>
                        <button type="button" title="Edit" aria-label="Edit" onclick="formJudul(0, ${x.id})"><i class="ti ti-pencil"></i></button>
                        <button type="button" class="is-hapus" title="Hapus" aria-label="Hapus" onclick="hapusJudul(${x.id})"><i class="ti ti-x"></i></button>
                    </span>
                </div>`;
            }).join('') + '</div>';
        } else if (id) {
            html = `<div class="ip-kosong mb-3">Belum ada device di sini.</div>
                <div class="flex flex-wrap gap-3">
                    <button type="button" onclick="tambahDevice(${id})" class="rfo-btn rfo-btn-blue border-0 cursor-pointer"><i class="ti ti-plus"></i> Tambah Device</button>
                    <button type="button" onclick="formJudul(${id})" class="rfo-btn rfo-btn-green border-0 cursor-pointer"><i class="ti ti-folders"></i> Tambah Sub Judul</button>
                </div>`;
        } else {
            html = `<div class="ip-kosong mb-3">Belum ada judul. Buat judul dulu, lalu sub judul dan device bisa ditambahkan di dalamnya.</div>
                <button type="button" onclick="formJudul(0)" class="rfo-btn rfo-btn-blue border-0 cursor-pointer"><i class="ti ti-folder-plus"></i> Tambah Judul</button>`;
        }
        $id('hierarkiKonten').innerHTML = html;
    }

    function tampilDevice() {
        const d = DEVICE_PT.get(PILIH.id);
        const [kelas, ikon] = STATUS_BADGE[d.status] || STATUS_BADGE.Unknown;
        const up = d.status === 'Up';
        const isi = [
            ['IP Address', d.ip],
            ['Status', null, '<span class="rb ' + kelas + '"><i class="ti ' + ikon + '"></i>' + escapeHtml(d.status) + '</span>'],
            ['Judul / Sub Judul', d.judul ? JUDUL.get(d.judul).jalur : ''],
            ['Vendor / Model', [d.vendor, d.model].filter(Boolean).join(' / ')],
            ['Uptime', up ? d.uptime : ''],
            ['Terakhir di-poll', d.last_poll || 'Belum pernah']
        ];
        if (d.last_error && !up) isi.push(['Pesan terakhir', d.last_error]);
        $id('infoDevice').innerHTML = '<dl class="ip-rinci">' + isi.map(([k, v, h]) => '<div><dt>' + k + '</dt><dd>' + (h || escapeHtml(v || '-')) + '</dd></div>').join('') + '</dl>' +
            `<div class="flex flex-wrap gap-3 mt-4">
                <a href="${URL_DM}view/${d.id}${Q_PT}" class="rfo-btn rfo-btn-blue"><i class="ti ti-eye"></i> Detail Lengkap</a>
                ${d.bisaPoll ? `<button type="button" onclick="pollSatu(${d.id}, this)" class="rfo-btn rfo-btn-green border-0 cursor-pointer"><i class="ti ti-refresh"></i> Poll</button>` : ''}
                <a href="${URL_DM}edit/${d.id}${Q_PT}" class="rfo-btn rfo-btn-gray"><i class="ti ti-pencil"></i> Edit</a>
                <button type="button" onclick="confirmDelete(${d.id}, this.dataset.nama)" data-nama="${escapeHtml(d.hostname + ' (' + d.ip + ')')}" class="rfo-btn border-0 cursor-pointer" style="background:#dc2626;color:#fff"><i class="ti ti-trash"></i> Hapus</button>
            </div>`;
    }

    // ====== TABEL SENSOR DEVICE: ping, uptime, CPU, memory & semua interface ======
    const SN_TANDA = { Down: '!!', Warning: 'W', Up: '✓', Paused: 'II', Unknown: '?' };
    const snPerHal = () => +$id('snBaris').value; // 20 / 50 / 100 sensor per halaman
    const SN_BUCKET = <?= intdiv(\App\Libraries\SensorDevice::DETIK, \App\Libraries\SensorDevice::BUCKET) ?>;
    const SN = { device: 0, list: null, gagal: false, status: '', hal: 1, urut: 'pos', turun: false, titik: {}, ambil: {}, tampil: [], ke: 0, sibuk: false };
    const SN_JEDA = <?= \App\Libraries\SensorDevice::BUCKET ?> * 1000; // grafik bergeser satu titik tiap 5 menit

    // device baru dipilih: mulai dari tampilan awal
    function bukaSensor() {
        if (SN.device === PILIH.id) return;
        Object.assign(SN, { device: PILIH.id, list: null, gagal: false, status: '', hal: 1, urut: 'pos', turun: false, titik: {}, ambil: {}, tampil: [] });
        $id('snWaktu').textContent = '';
        $id('snCari').value = '';
        $id('snJenis').value = '';
        gambarSensor();
        muatSensor();
    }

    function ambilJson(url) {
        return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' } }).then(r => r.json()).then(r => r.ok ? r : Promise.reject());
    }

    function muatSensor() {
        const device = SN.device;
        ambilJson(URL_DM + 'sensor/' + device).then(r => {
            if (device !== SN.device) return;
            SN.list = r.sensor.map(([jenis, id, nama, status, pesan, label, nilai, urut], n) =>
                ({ pos: n + 1, kunci: id || jenis, jenis, id, nama, status, pesan, label, nilai, urut, ppp: nama.startsWith('Port <') }));
            SN.gagal = false;
            gambarSensor(true);
        }).catch(() => {
            if (device !== SN.device) return;
            SN.gagal = true;
            if (!SN.list) gambarSensor();
        });
    }

    function sensorTersaring() {
        const kata = $id('snCari').value.toLowerCase().split(/\s+/).filter(Boolean);
        const jenis = $id('snJenis').value;
        return (SN.list || []).filter(s => (!jenis || s.ppp === (jenis === 'hanya')) && kata.every(k => s.nama.toLowerCase().includes(k)));
    }

    // dataBaru = hasil polling baru: status & nilai ikut berubah, grafiknya tetap per 5 menit
    function gambarSensor(dataBaru) {
        const dasar = sensorTersaring();
        const n = {};
        dasar.forEach(s => n[s.status] = (n[s.status] || 0) + 1);
        const chip = (status, label, jumlah) => `<button type="button" class="sn-chip ${SN.status === status ? 'is-aktif' : ''}" data-status="${status}" aria-pressed="${SN.status === status}">` +
            (status ? `<i class="sn-ic is-${status}">${SN_TANDA[status]}</i>` : '') + `${label} ${jumlah.toLocaleString('id-ID')}</button>`;
        $id('snChip').innerHTML = chip('', 'Semua', dasar.length) + Object.keys(SN_TANDA).filter(s => n[s] || SN.status === s).map(s => chip(s, s, n[s] || 0)).join('');
        $id('snJenis').classList.toggle('hidden', !(SN.list || []).some(s => s.ppp));

        const tingkat = Object.keys(SN_TANDA);
        const banding = {
            pos: (a, b) => a.pos - b.pos,
            nama: (a, b) => a.nama.localeCompare(b.nama, 'id', { numeric: true }),
            status: (a, b) => tingkat.indexOf(a.status) - tingkat.indexOf(b.status) || a.pos - b.pos,
            // hanya sesama interface yang nilainya bisa dibandingkan; sensor sistem tetap di atas
            nilai: (a, b) => (a.jenis === 'port') - (b.jenis === 'port') || (a.jenis === 'port' ? b.urut - a.urut : a.pos - b.pos)
        }[SN.urut];
        const list = dasar.filter(s => !SN.status || s.status === SN.status).sort((a, b) => SN.turun ? banding(b, a) : banding(a, b));
        document.querySelectorAll('.sn-tabel [data-urut]').forEach(b => {
            const aktif = b.dataset.urut === SN.urut;
            b.querySelector('i')?.remove();
            b.parentElement.setAttribute('aria-sort', aktif ? (SN.turun ? 'descending' : 'ascending') : 'none');
            if (aktif) b.insertAdjacentHTML('beforeend', `<i class="ti ti-chevron-${SN.turun ? 'up' : 'down'}"></i>`);
        });

        const perHal = snPerHal();
        const jmlHal = Math.max(1, Math.ceil(list.length / perHal));
        SN.hal = Math.min(SN.hal, jmlHal);
        const awal = (SN.hal - 1) * perHal;
        const tampil = list.slice(awal, awal + perHal);
        const kosong = SN.gagal && !SN.list ? 'Data sensor gagal dimuat. Pilih device ini lagi atau muat ulang halaman.' :
            (!SN.list ? 'Memuat sensor...' : (!SN.list.length ? 'Belum ada data sensor. Klik Poll untuk membaca perangkat ini.' : 'Tidak ada sensor yang cocok.'));
        $id('snIsi').innerHTML = tampil.map(s => {
            const url = URL_DM + 'sensor/' + SN.device + '/' + s.kunci;
            return `<tr class="is-${s.status}">
                <td>${s.pos}.</td>
                <td><span class="sn-nama"><i class="sn-ic is-${s.status}">${SN_TANDA[s.status]}</i><a href="${url}" title="Buka halaman sensor">${escapeHtml(s.nama)}</a></span></td>
                <td>${s.status}</td>
                <td>${escapeHtml(s.pesan)}</td>
                <td><div class="sn-grafik" data-kunci="${s.kunci}" title="Grafik 24 jam terakhir"><span>${s.label}</span><svg viewBox="0 0 ${SN_BUCKET} 24" preserveAspectRatio="none" aria-hidden="true"></svg><b>${escapeHtml(s.nilai)}</b></div></td>
            </tr>`;
        }).join('') || `<tr><td colspan="5">${kosong}</td></tr>`;
        $id('snInfo').textContent = 'Menampilkan ' + (list.length ? (awal + 1).toLocaleString('id-ID') : 0) + ' - ' + (awal + tampil.length).toLocaleString('id-ID') + ' dari ' + list.length.toLocaleString('id-ID') + ' sensor';
        $id('snHal').textContent = SN.hal + ' / ' + jmlHal;
        $id('snSebelum').disabled = SN.hal <= 1;
        $id('snLanjut').disabled = SN.hal >= jmlHal;

        SN.tampil = tampil;
        gambarGrafik();
        // yang masih kosong dicoba lagi begitu ada hasil polling baru
        muatGrafik(tampil.filter(s => grafikBasi(s) || (dataBaru && !SN.titik[s.kunci].length)));
    }

    // belum pernah dimuat / sudah lewat 5 menit
    const grafikBasi = s => !(Date.now() - SN.ambil[s.kunci] < SN_JEDA);

    // grafik baris yang tampil bergerak sendiri tiap 5 menit, tidak menunggu polling
    setInterval(() => {
        if (document.hidden || SN.sibuk || PILIH.jenis !== 'device') return;
        const basi = SN.tampil.filter(grafikBasi);
        if (basi.length) muatGrafik(basi);
    }, 5000);

    function muatGrafik(baris) {
        const ke = ++SN.ke;
        SN.sibuk = baris.length > 0;
        if (!baris.length) return;
        const port = baris.filter(s => s.jenis === 'port').map(s => s.id);
        ambilJson(URL_DM + 'sensor-grafik/' + SN.device + '?if=' + port.join(',') + (port.length < baris.length ? '&sistem=1' : '')).then(r => {
            if (ke !== SN.ke) return; // halaman / saringan sudah berganti
            baris.forEach(s => {
                SN.titik[s.kunci] = r.titik[s.kunci] || [];
                SN.ambil[s.kunci] = Date.now();
            });
            $id('snWaktu').textContent = ' · Grafik bergerak otomatis tiap 5 menit, terakhir ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            gambarGrafik();
        }).catch(() => {}).finally(() => { if (ke === SN.ke) SN.sibuk = false; });
    }

    // grafik area kecil; jeda tanpa data lebih dari 15 menit turun ke garis dasar
    function gambarGrafik() {
        document.querySelectorAll('#snIsi .sn-grafik').forEach(el => {
            const titik = SN.titik[el.dataset.kunci];
            if (!titik) return;
            const maks = Math.max(...titik.map(t => t[1]), 0) || 1;
            let d = '';
            titik.forEach((t, i) => {
                const y = (23.5 - t[1] / maks * 22).toFixed(1);
                const lanjut = titik[i + 1];
                d += (!i || t[0] - titik[i - 1][0] > 3 ? `M${t[0]} 23.5` : '') + `L${t[0]} ${y}`;
                if (!lanjut || lanjut[0] - t[0] > 3) d += `L${t[0] + 1} ${y}` + (lanjut ? `L${t[0] + 1} 23.5` : '');
            });
            const akhir = titik.length ? titik[titik.length - 1][0] + 1 : 0;
            el.querySelector('svg').innerHTML = d ? `<path class="sn-isi" d="${d}L${akhir} 23.5"/><path class="sn-garis" d="${d}"/>` : '';
        });
    }

    $id('snCari').addEventListener('input', () => { SN.hal = 1; gambarSensor(); });
    $id('snJenis').addEventListener('change', () => { SN.hal = 1; gambarSensor(); });
    $id('snChip').addEventListener('click', e => {
        const b = e.target.closest('[data-status]');
        if (!b) return;
        SN.status = b.dataset.status;
        SN.hal = 1;
        gambarSensor();
    });
    $id('snBaris').addEventListener('change', () => { SN.hal = 1; gambarSensor(); });
    $id('snSebelum').addEventListener('click', () => { SN.hal--; gambarSensor(); });
    $id('snLanjut').addEventListener('click', () => { SN.hal++; gambarSensor(); });
    document.querySelector('.sn-tabel thead').addEventListener('click', e => {
        const b = e.target.closest('[data-urut]');
        if (!b) return;
        SN.turun = SN.urut === b.dataset.urut && !SN.turun;
        SN.urut = b.dataset.urut;
        SN.hal = 1;
        gambarSensor();
    });

    // ====== TAMBAH DEVICE / JUDUL ======
    // device selalu masuk ke judul / sub judul, jadi judulnya harus ada dulu
    function adaJudul(untuk) {
        if (JUDUL.size) return true;
        Swal.fire({
            icon: 'info',
            title: 'Buat judul dulu',
            text: untuk + ' ditambahkan di dalam judul atau sub judul.',
            showCancelButton: true,
            confirmButtonColor: '#2f6bff',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Tambah Judul',
            cancelButtonText: 'Batal'
        }).then(r => { if (r.isConfirmed) formJudul(0); });
        return false;
    }

    function tambahDevice(judul) {
        if (!adaJudul('Device')) return;
        judul = judul || window.JUDUL_AKTIF;
        location.href = URL_TAMBAH + (judul ? '&judul=' + judul : '');
    }

    function bukaModal(id) { $id(id).classList.remove('hidden'); }
    function tutupModal(id) { $id(id).classList.add('hidden'); }
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') ['modal_judul', 'modal_device'].forEach(tutupModal);
    });

    const isiJudulInduk = pasanganJudul($id('djJudul'), $id('djInduk'), $id('formJudul').elements.parent_id);
    const isiJudulTujuan = pasanganJudul($id('djTujuan'), $id('djTujuanSub'), $id('formPilihDevice').elements.judul_id);

    // formJudul(0) = judul baru | formJudul(induk) = sub judul di bawahnya | formJudul(0, id) = ubah
    function formJudul(induk, id, sub) {
        const f = $id('formJudul');
        const j = id ? JUDUL.get(id) : null;
        if (j) induk = j.induk;
        sub = sub || induk > 0;
        if (sub && !adaJudul('Sub judul')) return;
        const label = sub ? 'Sub Judul' : 'Judul';
        f.action = URL_JUDUL + (j ? 'update' : 'save');
        f.elements.id.value = j ? j.id : '';
        f.elements.nama.value = j ? j.nama : '';
        f.elements.nama.placeholder = sub ? 'Contoh: Rak 1' : 'Contoh: POP Cikarang';
        $id('djFormJudul').textContent = (j ? 'Edit ' : 'Tambah ') + label;
        $id('djLabelNama').textContent = label;
        f.querySelectorAll('.dj-khusus-sub').forEach(x => x.classList.toggle('hidden', !sub));
        isiJudulInduk([...JUDUL.values()], induk, { wajib: sub, kosongSub: '-- Langsung di bawah Judul --', lewati: j ? j.id : 0 });
        bukaModal('modal_judul');
        (sub && !induk ? $id('djJudul_cari') : f.elements.nama).focus();
    }

    function hapusJudul(id) {
        const j = JUDUL.get(id);
        Swal.fire({
            title: j.induk ? 'Hapus Sub Judul?' : 'Hapus Judul?',
            text: '"' + j.nama + '" akan dihapus. Hanya bisa bila sudah tidak berisi sub judul dan device.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(r => {
            if (!r.isConfirmed) return;
            const f = $id('formHapusJudul');
            f.elements.id.value = j.id;
            f.submit();
        });
    }

    function bukaPilihDevice() {
        if (!adaJudul('Device')) return;
        const f = $id('formPilihDevice');
        isiJudulTujuan([...JUDUL.values()], window.JUDUL_AKTIF, { wajib: true });
        f.querySelectorAll('input[type="checkbox"]').forEach(c => c.checked = false);
        const cari = $id('djCari');
        cari.value = '';
        cari.dispatchEvent(new Event('input'));
        bukaModal('modal_device');
    }
    $id('djCari').addEventListener('input', function() {
        const q = this.value.trim().toLowerCase();
        document.querySelectorAll('.dj-daftar label').forEach(l => l.classList.toggle('hidden', !l.textContent.toLowerCase().includes(q)));
    });
    $id('djCari').addEventListener('keydown', e => { if (e.key === 'Enter') e.preventDefault(); });
    $id('formPilihDevice').addEventListener('submit', function(e) {
        if (this.querySelector('input[type="checkbox"]:checked')) return;
        e.preventDefault();
        Swal.fire({ icon: 'warning', title: 'Belum ada yang dipilih', text: 'Centang minimal satu device.', confirmButtonColor: '#2f6bff' });
    });

    // ====== TABEL DEVICE ======
    $(document).ready(function() {
        $.fn.dataTable.ext.search.push((settings, data, i) => {
            if (settings.nTable.id !== 'dmTable') return true;
            const judul = +settings.aoData[i].nTr.dataset.judul;
            return SEDANG_EKSPOR || lintasSub() ? termasuk(judul, PILIH.id) : judul === PILIH.id;
        });
        window.DM_TABLE = $('#dmTable').DataTable({
            pageLength: +$id('dmBaris').value, // 20 / 50 / 100 device per halaman
            lengthChange: false,
            order: [],
            columnDefs: [{ targets: 10, orderable: false, searchable: false }],
            dom: 'rtip',
            language: {
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ device',
                infoEmpty: 'Menampilkan 0 device',
                infoFiltered: '',
                emptyTable: 'Belum ada data device',
                zeroRecords: 'Tidak ada device yang cocok',
                paginate: { previous: 'Sebelumnya', next: 'Selanjutnya' }
            }
        });

        $id('dmBaris').addEventListener('change', e => window.DM_TABLE.page.len(+e.target.value).draw());

        // export: semua device di bawah judul terpilih, termasuk di sub judulnya (ikut pencarian)
        const tombol = (jenis, teks, ikon, extra) => Object.assign({
            extend: jenis,
            text: '<i class="ti ' + ikon + ' mr-2"></i> ' + teks,
            title: () => 'Data Device ' + NAMA_PT + (PILIH.id ? ' - ' + JUDUL.get(PILIH.id).jalur.replace(/ › /g, ' - ') : ''),
            className: 'w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center',
            exportOptions: {
                columns: ':not(.no-export)',
                format: {
                    body: data => {
                        const tmp = document.createElement('div');
                        tmp.innerHTML = String(data).replace(/<\/span>/g, '</span> ');
                        return tmp.textContent.replace(/\s+/g, ' ').trim();
                    }
                }
            },
            action: function(e, dt, button, config) {
                SEDANG_EKSPOR = true;
                dt.draw();
                if (isTableEmpty(dt)) showEmptyExportAlert();
                else $.fn.dataTable.ext.buttons[jenis].action.call(this, e, dt, button, config);
                SEDANG_EKSPOR = false;
                dt.draw();
            }
        }, extra || {});
        const buttons = new $.fn.dataTable.Buttons(window.DM_TABLE, {
            buttons: [
                tombol('excelHtml5', 'Export Excel', 'ti-file-spreadsheet text-green-600'),
                tombol('csvHtml5', 'Export CSV', 'ti-file-text text-blue-600'),
                tombol('pdfHtml5', 'Export PDF', 'ti-file-description text-red-600', { orientation: 'landscape', pageSize: 'A4' })
            ]
        });
        $('#exportMenu').append(buttons.container().find('.dt-button'));
        $('#btnExport').on('click', e => {
            e.stopPropagation();
            $('#exportMenu').toggleClass('hidden');
        });
        $(document).on('click', () => $('#exportMenu').addClass('hidden'));

        $('#cariDevice').on('input', tampilIsi);

        hitungPohon();
        const q = new URLSearchParams(location.search);
        if (q.get('device')) pilih('device', q.get('device'));
        else pilih(q.get('judul') ? 'judul' : 'pt', q.get('judul') || 0);
        document.querySelector('#ipTree .is-aktif').scrollIntoView({ block: 'nearest', inline: 'nearest' });
    });
</script>
