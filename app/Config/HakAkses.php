<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Daftar halaman yang bisa diatur lewat menu Informasi > Hak Akses.
 *
 * Kunci  = segmen URL pertama halaman tersebut (contoh: site_url('Alfamidi') -> 'Alfamidi').
 *          Semua sub halaman (create, edit, save, delete, view, dst.) ikut kunci yang sama.
 *          Pengecualian: Daily Report memakai path lengkap per kategori (HistoryReport/alfa-grup, ...).
 * Nilai  = nama yang tampil di halaman Hak Akses.
 *
 * Urutan grup & halaman mengikuti sidebar. Halaman baru yang belum didaftarkan di sini
 * otomatis hanya bisa dibuka Administrator, jadi daftarkan setiap ada menu baru.
 */
class HakAkses extends BaseConfig
{
    /**
     * Grup => [segmen URL => label]
     *
     * @var array<string, array<string, string>>
     */
    public array $grup = [
        'Halaman Utama' => [
            'dashboard-manager' => 'Beranda',
        ],
        'Data Toko JWI Group' => [
            'Alfamidi'        => 'Data Toko - Alfamidi',
            'Lawson'          => 'Data Toko - Lawson',
            'Alfamart'        => 'Data Toko - Alfamart',
            'DataSI'          => 'Data Penggunaan - Simcard',
            'NMRInet'         => 'Data Penggunaan - Nomor Inet',
            'Perangkat'       => 'Master Data - Merek Perangkat',
            'Jns_perangkat'   => 'Master Data - Jenis Perangkat',
            'TypePerangkat'   => 'Master Data - Type Perangkat',
            'Vendor'          => 'Master Data - Vendor Non Celullar',
            'VendorCelulllar' => 'Master Data - Vendor Celulllar',
            'LayananVendor'   => 'Master Data - Layanan Vendor',
            'DCAdmin'         => 'Master Data - DC',
            'MediaKoneksi'    => 'Master Data - Media Koneksi',
            'PemilikProject'  => 'Master Data - Pemilik Projek',
            'Pelanggan'       => 'Master Data - Kategori Pelanggan',
            'NomorInet'       => 'Master Data - Nomor INET',
            'QuotaSIMCARD'    => 'Master Data - Kuota Simcard',
            'VPN'             => 'Master Data - VPN',
            'Map'             => 'Lokasi',
        ],
        'Activation' => [
            'Spk'          => 'SPK',
            'SuratTugas'   => 'Surat Tugas',
            'BastCorporate' => 'BAST - Corporate',
            'BastAlfamidi' => 'BAST - Alfamidi',
            'BastLawson'   => 'BAST - Lawson',
            'BastAlfamart' => 'BAST - Alfamart',
            'BastDandan'   => 'BAST - Dandan',
            'PksContract'  => 'PKS & Contract',
        ],
        'NOC Operation' => [
            'RFO'                   => 'RFO',
            'MDMaintenance'         => 'Notifikasi Maintenance',
            // Daily Report dipisah per kategori, masing-masing punya hak akses sendiri (kunci = path halaman).
            // Aksi bersama (HistoryReport/save, delete, Shift Handover, ...) dicek per kategori report di
            // App\Libraries\HakAkses::bolehDailyReport(). Kunci lama 'HistoryReport' di database = kedua halaman.
            'HistoryReport/alfa-grup'   => 'Report NOC - Daily Report NOC Alfa Grup',
            'HistoryReport/corp-retail' => 'Report NOC - Daily Report NOC Corp Dan Retail',
            'MaintenanceReport'     => 'Report NOC - Maintenance Report',
            'ReportSat'             => 'Report NOC - Daily Report SAT Group',
            'MonthlyReport'         => 'Report NOC - Monthly Report',
            'SurveyReport'          => 'Report NOC - Survey Report',
            'InstallationReport'    => 'Report NOC - Installation Report',
            'TroubleshootReport'    => 'Report NOC - Troubleshoot Report',
            'PreventiveMaintenance' => 'Report NOC - Preventive Maintenance',
            'DataRakDC'             => 'Data Teknis - Data Rak DC',
            'Interkoneksi'          => 'Data Teknis - Data Center & Interkoneksi',
            'Vlan'                  => 'Data Teknis - Data VLAN',
            'NetMon'                => 'Data Teknis - NetMon',
            'LinkGdoc'              => 'Data Teknis - Link GDOC',
            'DataRouter'            => 'Data Teknis - Data Router',
            'DataSwitch'            => 'Data Teknis - Data Switch',
            'DataOlt'               => 'Data Teknis - Data OLT',
            'DataCctv'              => 'Data Teknis - Data CCTV',
            'IpPublic'              => 'Data Teknis - Data IP Addres',
            'IpPrivate'             => 'Data Teknis - IP Private',
            'RekapDataMidi'         => 'Data Teknis - Rekap Data Toko',
            'FtpClient'             => 'Data Teknis - FTP Client',
            'DataOdcOdp'            => 'Data Teknis - Data ODC & ODP',
            'Kmz'                   => 'Data Teknis - KMZ',
            'DevicesBackbone'       => 'Data Teknis - Devices Backbone',
            'Bts'                   => 'Data Teknis - Data BTS',
            'PelangganNoc'          => 'Data Teknis - Data Pelanggan',
            'VendorNoc'             => 'Data Teknis - Data Vendor',
            'InventoryKantor'       => 'Data Teknis - Asset Management',
            'DataTopologi'          => 'Data Teknis - Data Topologi',
            'DataCenter'            => 'Data Teknis - Data Center (lama)',
            'DashboardNetmon'       => 'NMS JWI Group - Dashboard Netmon',
            'DeviceMonitoring'      => 'NMS JWI Group - Device Monitoring',
            'TrafficMonitoring'     => 'NMS JWI Group - Traffic Monitoring',
            'Nms'                   => 'NMS JWI Group - NMS Management',
            'Alert'                 => 'NMS JWI Group - Alert & Notifikasi',
            'Screen'                => 'NMS JWI Group - Screen',
            'NetmonZte'             => 'NMS JWI Group - NetMon ZTE',
            'ResiPengiriman'        => 'Resi Pengiriman',
            'Calendar'              => 'Jadwal NOC - Shift',
            'Piket'                 => 'Jadwal NOC - Piket',
            'Wiki'                  => 'Wiki NOC',
        ],
        'Informasi' => [
            'Profile'  => 'Profile',
            'settings' => 'Pengguna',
            'Logs'     => 'Change Log',
        ],
    ];

    /**
     * Selalu boleh untuk semua akun yang login (bukan halaman menu):
     * logout & ganti password akun sendiri.
     * Halaman Informasi (Profile, Pengguna, Change Log) diatur Administrator lewat grup 'Informasi' di atas.
     *
     * @var list<string>
     */
    public array $selaluBoleh = [
        'forgot-password',
        'logout',
        // Informasi > Request: tiap akun hanya melihat request yang ditujukan ke akunnya
        // (siapa yang boleh mengisi dipilih Administrator di setiap request)
        'Request',
    ];

    /**
     * Hanya Administrator, tidak bisa diberikan ke role lain.
     * Boleh berupa segmen ('HakAkses') atau path lengkap ('settings/delete').
     *
     * @var list<string>
     */
    public array $khususAdmin = [
        'HakAkses',
        'Terminal', // alat jaringan & SSH ke perangkat
        'register',
        'settings/delete',
        'Wiki/sampah',     // Wiki NOC: sampah, audit log, pengaturan
        'Wiki/audit',
        'Wiki/pengaturan',
        'Request/kelola', // buat / ubah / hapus request + lihat & review jawaban
    ];

    /** Halaman default role Support & User saat SQL pertama kali dijalankan. */
    public array $defaultRoleBiasa = ['RekapDataMidi'];

    /** Semua kunci halaman yang bisa diatur (urut sesuai sidebar). */
    public function semuaHalaman(): array
    {
        $out = [];
        foreach ($this->grup as $halaman) {
            foreach ($halaman as $kunci => $label) {
                $out[$kunci] = $label;
            }
        }

        return $out;
    }
}
