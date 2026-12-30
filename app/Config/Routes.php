<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

use App\Controllers\Auth\Register;
use App\Controllers\Auth\Login;
use App\Controllers\DashboardManager;
use App\Controllers\DCAdmin;
use App\Controllers\MediaKoneksi;
use App\Controllers\PemilikProject;
use App\Controllers\Vendor;
use App\Controllers\LayananVendor;
use App\Controllers\Perangkat;
use App\Controllers\Jns_perangkat;
use App\Controllers\Alfamidi;
use App\Controllers\Lawson;
use App\Controllers\Alfamart;
use App\Controllers\Map;
use App\Controllers\TypePerangkat;
use App\Controllers\Pelanggan;
use App\Controllers\NomorInet;
use App\Controllers\QuotaSIMCARD;
use App\Controllers\DataSI;
use App\Controllers\NMRInet;
use App\Controllers\Logs;
use App\Controllers\VendorCelulllar;
use App\Controllers\VPN;
use App\Controllers\Profile;
use App\Models\InventoryKantor;






/* =========================================================
 |  PUBLIC (tanpa login)
 ========================================================= */

$routes->get('/', [Login::class, 'index']);
$routes->get('/login', [Login::class, 'index']);
$routes->post('/login/auth', [Login::class, 'auth']);
$routes->get('logout', [Login::class, 'logout']);

// Webhook Telegram (hosting) — token rahasia ada di URL, lihat App\Controllers\TelegramWebhook
$routes->post('telegram-webhook/(:segment)', 'TelegramWebhook::handle/$1');

// Setup webhook lewat browser (tanpa SSH) — setara "php spark telegram:webhook set".
// Boleh dihapus lagi setelah dipakai sekali.
$routes->get('telegram-webhook-setup/(:segment)', 'TelegramWebhook::setup/$1');

// API hanya-baca untuk Management NOC. Wajib membawa kunci rahasia (sinkron.kunci di .env), lihat App\Controllers\SinkronApi
$routes->get('sinkron-data/(:segment)', 'SinkronApi::index/$1');
$routes->get('sinkron-data/(:segment)/(:num)', 'SinkronApi::index/$1/$2');




/* =========================================================
 |  AREA TERPROTEKSI  (hanya perlu login)
 ========================================================= */
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->get('/register', [Register::class, 'index']);
    $routes->post('/register/save', [Register::class, 'save']);

    $routes->get('forgot-password', 'Auth\Login::forgotPassword');
    $routes->post('forgot-password/update', 'Auth\Login::resetPassword');

    $routes->get('dashboard-manager', [DashboardManager::class, 'index']);
    $routes->get('Logs', [Logs::class, 'index']);


    // halaman settings
    $routes->get('settings', 'SettingsController::index');
    $routes->get('settings/delete/(:num)', 'SettingsController::delete/$1');

    // Hak Akses (Informasi > Hak Akses) — khusus Administrator, lihat app/Config/HakAkses.php
    $routes->get('HakAkses', 'HakAkses::index');
    $routes->post('HakAkses/role/save', 'HakAkses::saveRole');
    $routes->get('HakAkses/role/delete/(:num)', 'HakAkses::deleteRole/$1');
    $routes->post('HakAkses/akun/save', 'HakAkses::saveAkun');

    // Terminal (Informasi > Terminal): halaman dihilangkan 2026-12-28, alamatnya tidak bisa dibuka siapa pun.
    // Untuk mengaktifkan lagi: buka komentar 4 baris ini dan pasang lagi menunya di partials/theme.php.
    // $routes->get('Terminal', 'Terminal::index');
    // $routes->post('Terminal/jalankan', 'Terminal::jalankan');
    // $routes->post('Terminal/ssh', 'Terminal::ssh');
    // $routes->post('Terminal/putus', 'Terminal::putus');

    // Request (Informasi > Request, di bawah Hak Akses) — form buatan Administrator, lihat database/d_request.sql
    // Request, Request/isi, Request/kirim, Request/file : semua akun (hanya request yang ditujukan ke akunnya)
    // Request/kelola/... : khusus Administrator (app/Config/HakAkses.php -> $khususAdmin), hanya request buatannya sendiri
    // Request/tangani/... : penanggung jawab request (dicek di controller)
    $routes->get('Request', 'RequestForm::index');
    $routes->get('Request/isi/(:num)', 'RequestForm::isi/$1');
    $routes->post('Request/kirim/(:num)', 'RequestForm::kirim/$1');
    $routes->get('Request/file/(:num)/(:segment)', 'RequestForm::file/$1/$2');
    $routes->get('Request/kelola/buat', 'RequestForm::buat');
    $routes->get('Request/kelola/ubah/(:num)', 'RequestForm::ubah/$1');
    $routes->post('Request/kelola/simpan', 'RequestForm::simpan');
    $routes->get('Request/kelola/hapus/(:num)', 'RequestForm::hapus/$1');
    $routes->get('Request/kelola/status/(:num)', 'RequestForm::status/$1');
    $routes->get('Request/kelola/jawaban/(:num)', 'RequestForm::jawaban/$1');
    $routes->post('Request/kelola/review', 'RequestForm::review');
    // penanggung jawab (akun role Administrator, dipilih pembuat setelah request ditutup): Approve -> Resolved / Batalkan
    $routes->post('Request/kelola/pj/(:num)', 'RequestForm::pilihPj/$1');
    $routes->get('Request/tangani/(:num)', 'RequestForm::tangani/$1');
    $routes->post('Request/tangani/proses', 'RequestForm::proses');


    // DC
    $routes->get('DCAdmin', [DCAdmin::class, 'index']);
    $routes->get('DCAdmin/create', 'DCAdmin::create');
    $routes->post('DCAdmin/save', 'DCAdmin::save');
    $routes->get('DCAdmin/delete/(:num)', 'DCAdmin::delete/$1');
    $routes->post('DCAdmin/update', 'DCAdmin::update');
    $routes->get('DCAdmin/show/(:num)', 'DCAdmin::show/$1');

    // Media Koneksi
    $routes->get('MediaKoneksi', [MediaKoneksi::class, 'index']);
    $routes->get('MediaKoneksi/create', 'MediaKoneksi::create');
    $routes->post('MediaKoneksi/save', 'MediaKoneksi::save');
    $routes->get('MediaKoneksi/delete/(:num)', 'MediaKoneksi::delete/$1');
    $routes->post('MediaKoneksi/update', 'MediaKoneksi::update');
    $routes->get('MediaKoneksi/show/(:num)', 'MediaKoneksi::show/$1');

    // Layanan JWI


    // Pemilik Project
    $routes->get('PemilikProject', [PemilikProject::class, 'index']);
    $routes->get('PemilikProject/create', 'PemilikProject::create');
    $routes->post('PemilikProject/save', 'PemilikProject::save');
    $routes->get('PemilikProject/delete/(:num)', 'PemilikProject::delete/$1');
    $routes->post('PemilikProject/update', 'PemilikProject::update');
    $routes->get('PemilikProject/show/(:num)', 'PemilikProject::show/$1');

    // Vendor
    $routes->get('Vendor', [Vendor::class, 'index']);
    $routes->get('Vendor/create', 'Vendor::create');
    $routes->post('vendor/save', 'Vendor::save');
    $routes->post('vendor/update', 'Vendor::update');
    $routes->get('Vendor/delete/(:num)', 'Vendor::delete/$1');
    $routes->get('Vendor/show/(:num)', 'Vendor::show/$1');

    $routes->get('VendorCelulllar', [VendorCelulllar::class, 'index']);
    $routes->get('VendorCelulllar/create', 'VendorCelulllar::create');
    $routes->post('VendorCelulllar/save', 'VendorCelulllar::save');
    $routes->post('VendorCelulllar/update', 'VendorCelulllar::update');
    $routes->get('VendorCelulllar/delete/(:num)', 'VendorCelulllar::delete/$1');
    $routes->get('VendorCelulllar/show/(:num)', 'VendorCelulllar::show/$1');

    // Layanan Vendor
    $routes->get('LayananVendor', [LayananVendor::class, 'index']);
    $routes->get('LayananVendor/create', 'LayananVendor::create');
    $routes->post('LayananVendor/save', 'LayananVendor::save');
    $routes->post('LayananVendor/update', 'LayananVendor::update');
    $routes->get('LayananVendor/delete/(:num)', 'LayananVendor::delete/$1');
    $routes->get('LayananVendor/show/(:num)', 'LayananVendor::show/$1');

    // Perangkat
    $routes->get('Perangkat', [Perangkat::class, 'index']);
    $routes->get('Perangkat/create', 'Perangkat::create');
    $routes->post('Perangkat/save', 'Perangkat::save');
    $routes->post('Perangkat/update', 'Perangkat::update');
    $routes->get('Perangkat/delete/(:num)', 'Perangkat::delete/$1');
    $routes->get('Perangkat/show/(:num)', 'Perangkat::show/$1');

    $routes->get('Jns_perangkat', [Jns_perangkat::class, 'index']);
    $routes->get('Jns_perangkat/create', 'Jns_perangkat::create');
    $routes->post('Jns_perangkat/save', 'Jns_perangkat::save');
    $routes->post('Jns_perangkat/update', 'Jns_perangkat::update');
    $routes->get('Jns_perangkat/delete/(:num)', 'Jns_perangkat::delete/$1');
    $routes->get('Jns_perangkat/show/(:num)', 'Jns_perangkat::show/$1');

    $routes->get('Alfamidi', 'Alfamidi::index');
    $routes->get('Alfamidi/FormTambahRKD/(fo|modem|vsat)', 'Alfamidi::create/$1');
    $routes->post('Alfamidi/save', 'Alfamidi::save');
    $routes->get('Alfamidi/FormEditRKD/(:num)', 'Alfamidi::edit/$1');
    $routes->post('Alfamidi/update', 'Alfamidi::update');
    $routes->post('Alfamidi/import', 'Alfamidi::import');
    $routes->post('Alfamidi/exportExcel', 'Alfamidi::exportExcel');
    $routes->get('Alfamidi/delete/(:num)', 'Alfamidi::delete/$1');
    $routes->get('Alfamidi/getMapData', 'Alfamidi::getMapData');

    $routes->get('Lawson', 'Lawson::index');
    $routes->get('Lawson/FormTambahRKD/(fo|modem|vsat)', 'Lawson::create/$1');
    $routes->post('Lawson/save', 'Lawson::save');
    $routes->get('Lawson/FormEditRKD/(:num)', 'Lawson::edit/$1');
    $routes->post('Lawson/update', 'Lawson::update');
    $routes->post('Lawson/import', 'Lawson::import');
    $routes->post('Lawson/exportExcel', 'Lawson::exportExcel');
    $routes->get('Lawson/delete/(:num)', 'Lawson::delete/$1');
    $routes->get('Lawson/getMapData', 'Lawson::getMapData');

    $routes->get('Alfamart', [Alfamart::class, 'index']);
    $routes->get('Alfamart/create', 'Alfamart::create');
    $routes->post('Alfamart/save', 'Alfamart::save');
    $routes->get('Alfamart/delete/(:num)', 'Alfamart::delete/$1');
    $routes->get('Alfamart/edit/(:num)', 'Alfamart::edit/$1');
    $routes->get('Alfamart/view/(:num)', 'Alfamart::view/$1');
    $routes->post('Alfamart/update', 'Alfamart::update');
    $routes->get('Alfamart/file/(:segment)', 'Alfamart::serveFile/$1');
    $routes->get('Alfamart/getMapData', 'Alfamart::getMapData');

    $routes->get('Map', [Map::class, 'index']);

    $routes->get('TypePerangkat', [TypePerangkat::class, 'index']);
    $routes->get('TypePerangkat/create', 'TypePerangkat::create');
    $routes->post('TypePerangkat/save', 'TypePerangkat::save');
    $routes->post('TypePerangkat/update', 'TypePerangkat::update');
    $routes->get('TypePerangkat/delete/(:num)', 'TypePerangkat::delete/$1');
    $routes->get('TypePerangkat/show/(:num)', 'TypePerangkat::show/$1');

    $routes->get('Pelanggan', [Pelanggan::class, 'index']);
    $routes->get('Pelanggan/create', 'Pelanggan::create');
    $routes->post('Pelanggan/save', 'Pelanggan::save');
    $routes->post('Pelanggan/update', 'Pelanggan::update');
    $routes->get('Pelanggan/delete/(:num)', 'Pelanggan::delete/$1');
    $routes->get('Pelanggan/show/(:num)', 'Pelanggan::show/$1');


    $routes->get('NomorInet', [NomorInet::class, 'index']);
    $routes->get('NomorInet/create', 'NomorInet::create');
    $routes->post('NomorInet/save', 'NomorInet::save');
    $routes->post('NomorInet/update', 'NomorInet::update');
    $routes->get('NomorInet/delete/(:num)', 'NomorInet::delete/$1');
    $routes->get('NomorInet/show/(:num)', 'NomorInet::show/$1');

    $routes->get('QuotaSIMCARD', [QuotaSIMCARD::class, 'index']);
    $routes->get('QuotaSIMCARD/create', 'QuotaSIMCARD::create');
    $routes->post('QuotaSIMCARD/save', 'QuotaSIMCARD::save');
    $routes->post('QuotaSIMCARD/update', 'QuotaSIMCARD::update');
    $routes->get('QuotaSIMCARD/delete/(:num)', 'QuotaSIMCARD::delete/$1');
    $routes->get('QuotaSIMCARD/show/(:num)', 'QuotaSIMCARD::show/$1');

    $routes->get('DataSI', [DataSI::class, 'index']);
    $routes->get('DataSI/create', 'DataSI::create');
    $routes->post('DataSI/save', 'DataSI::save');
    $routes->post('DataSI/update', 'DataSI::update');
    $routes->get('DataSI/delete/(:num)', 'DataSI::delete/$1');
    $routes->get('DataSI/edit/(:num)', 'DataSI::edit/$1');
    $routes->get('DataSI/show/(:num)', 'DataSI::show/$1');

    $routes->get('NMRInet', [NMRInet::class, 'index']);
    $routes->get('NMRInet/create', 'NMRInet::create');
    $routes->post('NMRInet/save', 'NMRInet::save');
    $routes->post('NMRInet/update', 'NMRInet::update');
    $routes->get('NMRInet/delete/(:num)', 'NMRInet::delete/$1');
    $routes->get('NMRInet/edit/(:num)', 'NMRInet::edit/$1');
    $routes->get('NMRInet/show/(:num)', 'NMRInet::show/$1');

    $routes->get('VPN', [VPN::class, 'index']);
    $routes->get('VPN/create', 'VPN::create');
    $routes->post('VPN/save', 'VPN::save');
    $routes->post('VPN/update', 'VPN::update');
    $routes->get('VPN/delete/(:num)', 'VPN::delete/$1');
    $routes->get('VPN/show/(:num)', 'VPN::show/$1');

    $routes->get('Profile', 'Profile::index');
    $routes->post('profile/delete', 'Profile::deleteAccount');

    $routes->get('Calendar',           'Calendar::index');
    $routes->get('Calendar/events',    'Calendar::events');
    $routes->post('Calendar/save',     'Calendar::save');
    $routes->post('Calendar/delete/(:num)', 'Calendar::delete/$1');
    $routes->post('Calendar/import',   'Calendar::import');
    $routes->get('Calendar/notes',  'Calendar::notes');
    $routes->post('Calendar/notes', 'Calendar::notes');

    $routes->get('Piket',                'Piket::index');
    $routes->get('Piket/events',         'Piket::events');
    $routes->post('Piket/save',          'Piket::save');
    $routes->post('Piket/delete/(:num)', 'Piket::delete/$1');
    $routes->post('Piket/import',        'Piket::import');


    // Akses Perangkat: akun Router, Cloud & Switch (lembar seperti Excel)
    $routes->get('AksesPerangkat', 'AksesPerangkat::index');
    $routes->post('AksesPerangkat/simpan', 'AksesPerangkat::simpan');
    $routes->post('AksesPerangkat/hapus', 'AksesPerangkat::hapus');
    $routes->post('AksesPerangkat/password', 'AksesPerangkat::password');
    $routes->post('AksesPerangkat/kolom', 'AksesPerangkat::simpanKolom');
    $routes->post('AksesPerangkat/kolom/hapus', 'AksesPerangkat::hapusKolom');

    $routes->get('InventoryKantor', 'InventoryKantor::index');
    $routes->get('InventoryKantor/create', 'InventoryKantor::create');
    $routes->post('InventoryKantor/save', 'InventoryKantor::save');
    $routes->post('InventoryKantor/update', 'InventoryKantor::update');
    $routes->get('InventoryKantor/delete/(:num)', 'InventoryKantor::delete/$1');
    $routes->get('InventoryKantor/show/(:num)', 'InventoryKantor::show/$1');

    $routes->get('RFO', 'RFO::index');
    $routes->get('RFO/create', 'RFO::create');
    $routes->post('RFO/save', 'RFO::save');
    $routes->get('RFO/edit/(:num)', 'RFO::edit/$1');
    $routes->post('RFO/update', 'RFO::update');
    $routes->get('RFO/delete/(:num)', 'RFO::delete/$1');
    $routes->get('RFO/view/(:num)', 'RFO::view/$1');
    $routes->post('RFO/email', 'RFO::email');
    $routes->get('RFO/email-log', 'RFO::emailLog');
    $routes->get('RFO/email-log/body/(:num)', 'RFO::emailLogBody/$1');
    $routes->get('RFO/pdf/(:num)', 'RFO::pdf/$1');
    $routes->get('RFO/email-preview/(:num)', 'RFO::emailPreview/$1');

    $routes->get('MDMaintenance', 'MDMaintenance::index');
    $routes->get('MDMaintenance/create', 'MDMaintenance::create');
    $routes->post('MDMaintenance/save', 'MDMaintenance::save');
    $routes->get('MDMaintenance/edit/(:num)', 'MDMaintenance::edit/$1');
    $routes->post('MDMaintenance/update', 'MDMaintenance::update');
    $routes->get('MDMaintenance/delete/(:num)', 'MDMaintenance::delete/$1');
    $routes->get('MDMaintenance/view/(:num)', 'MDMaintenance::view/$1');
    $routes->post('MDMaintenance/email', 'MDMaintenance::email');
    $routes->get('MDMaintenance/email-log', 'MDMaintenance::emailLog');
    $routes->get('MDMaintenance/email-log/body/(:num)', 'MDMaintenance::emailLogBody/$1');
    $routes->get('MDMaintenance/pdf/(:num)', 'MDMaintenance::pdf/$1');
    $routes->get('MDMaintenance/email-preview/(:num)', 'MDMaintenance::emailPreview/$1');

    $routes->get('MaintenanceReport', 'MaintenanceReport::index');
    $routes->post('MaintenanceReport/save', 'MaintenanceReport::save');
    $routes->post('MaintenanceReport/update', 'MaintenanceReport::update');
    $routes->get('MaintenanceReport/delete/(:num)', 'MaintenanceReport::delete/$1');

    // Daily Report SAT Group (menu sendiri di sidebar): tab Tiket FO Loss
    $routes->get('ReportSat', 'ReportSat::index');
    $routes->get('ReportSat/create', 'ReportSat::create');
    $routes->get('ReportSat/edit/(:num)', 'ReportSat::edit/$1');
    $routes->post('ReportSat/save', 'ReportSat::save');
    $routes->post('ReportSat/update', 'ReportSat::update');
    $routes->get('ReportSat/delete/(:num)', 'ReportSat::delete/$1');

    // Daily Report SAT Group: tab Resi Pengiriman
    $routes->get('ResiPengiriman', 'ResiPengiriman::index');
    $routes->get('ResiPengiriman/create', 'ResiPengiriman::create');
    $routes->get('ResiPengiriman/edit/(:num)', 'ResiPengiriman::edit/$1');
    $routes->post('ResiPengiriman/save', 'ResiPengiriman::save');
    $routes->post('ResiPengiriman/update', 'ResiPengiriman::update');
    $routes->get('ResiPengiriman/delete/(:num)', 'ResiPengiriman::delete/$1');

    // Data Center (menu sendiri di sidebar)
    $routes->get('DataCenter', 'DataCenter::index');
    $routes->get('DataCenter/create', 'DataCenter::create');
    $routes->get('DataCenter/edit/(:num)', 'DataCenter::edit/$1');
    $routes->post('DataCenter/save', 'DataCenter::save');
    $routes->post('DataCenter/update', 'DataCenter::update');
    $routes->get('DataCenter/delete/(:num)', 'DataCenter::delete/$1');

    // Data Rak DC (menu All NOC di sidebar): Data Center, Data Rak, Data Perangkat & Visual Rak dalam satu halaman
    $routes->get('DataRakDC', 'DataRakDC::index');
    $routes->post('DataRakDC/dc/save', 'DataRakDC::saveDc');
    $routes->post('DataRakDC/dc/update', 'DataRakDC::updateDc');
    $routes->get('DataRakDC/dc/delete/(:num)', 'DataRakDC::deleteDc/$1');
    $routes->post('DataRakDC/rak/save', 'DataRakDC::saveRak');
    $routes->post('DataRakDC/rak/update', 'DataRakDC::updateRak');
    $routes->get('DataRakDC/rak/delete/(:num)', 'DataRakDC::deleteRak/$1');
    $routes->post('DataRakDC/perangkat/save', 'DataRakDC::savePerangkat');
    $routes->post('DataRakDC/perangkat/update', 'DataRakDC::updatePerangkat');
    $routes->get('DataRakDC/perangkat/delete/(:num)', 'DataRakDC::deletePerangkat/$1');

    // NetMon (menu All NOC di sidebar): kartu link website monitoring, form berupa pop up
    $routes->get('NetMon', 'NetMon::index');
    $routes->post('NetMon/save', 'NetMon::save');
    $routes->post('NetMon/update', 'NetMon::update');
    $routes->get('NetMon/delete/(:num)', 'NetMon::delete/$1');

    // Link GDOC (menu Data Teknis NOC): Judul > Sub Judul > Link, data pribadi per akun (lihat database/d_link_gdoc.sql)
    $routes->get('LinkGdoc', 'LinkGdoc::index');
    $routes->post('LinkGdoc/judul/save', 'LinkGdoc::saveJudul');
    $routes->post('LinkGdoc/judul/update', 'LinkGdoc::updateJudul');
    $routes->post('LinkGdoc/judul/delete/(:num)', 'LinkGdoc::deleteJudul/$1');
    $routes->post('LinkGdoc/subjudul/save', 'LinkGdoc::saveSubjudul');
    $routes->post('LinkGdoc/subjudul/update', 'LinkGdoc::updateSubjudul');
    $routes->post('LinkGdoc/subjudul/delete/(:num)', 'LinkGdoc::deleteSubjudul/$1');
    $routes->get('LinkGdoc/gambar/(:num)', 'LinkGdoc::gambar/$1'); // foto latar kartu, hak lihatnya sama dengan link
    $routes->post('LinkGdoc/link/save', 'LinkGdoc::saveLink');
    $routes->post('LinkGdoc/link/update', 'LinkGdoc::updateLink');
    $routes->post('LinkGdoc/link/delete/(:num)', 'LinkGdoc::deleteLink/$1');

    // Menu All NOC yang belum dibuat: tampil halaman "Segera Hadir" (nama & ikon di Config/AllNoc.php)
    // (saat halamannya jadi, ganti handler route-nya & ubah 'soon' di Config/AllNoc.php)

    // FTP Client (menu Data Teknis NOC): connect FTP/FTPS/SFTP, jelajahi file, import file/folder/ZIP
    // (diekstrak) untuk backup, download, rename, hapus, buat folder & simpan akun (password terenkripsi)
    $routes->get('FtpClient', 'FtpClient::index');
    $routes->post('FtpClient/connect', 'FtpClient::connect');
    $routes->post('FtpClient/disconnect', 'FtpClient::disconnect');
    $routes->get('FtpClient/list', 'FtpClient::list');
    $routes->post('FtpClient/mkdir', 'FtpClient::mkdir');
    $routes->post('FtpClient/rename', 'FtpClient::rename');
    $routes->post('FtpClient/delete', 'FtpClient::delete');
    $routes->get('FtpClient/download', 'FtpClient::download');
    $routes->post('FtpClient/upload', 'FtpClient::upload');
    $routes->post('FtpClient/catat', 'FtpClient::catat');
    $routes->post('FtpClient/akun/delete/(:num)', 'FtpClient::hapusAkun/$1');

    $routes->get('IpPrivate', 'ComingSoon::show/IpPrivate');

    // Dashboard Netmon (dropdown NMS JWI Group), mengikuti netmon/index.php: ringkasan status & performa perangkat
    $routes->get('DashboardNetmon', 'DashboardNetmon::index');
    $routes->get('DashboardNetmon/data', 'DashboardNetmon::data');

    // Device Monitoring (dropdown NMS JWI Group): data perangkat + konfigurasi SNMP, status Up/Down
    // dari polling SNMP v2c (otomatis selama halaman terbuka, atau cron: php spark devicemonitoring:poll)
    $routes->get('DeviceMonitoring', 'DeviceMonitoring::index');
    $routes->get('DeviceMonitoring/create', 'DeviceMonitoring::create');
    $routes->post('DeviceMonitoring/save', 'DeviceMonitoring::save');
    $routes->get('DeviceMonitoring/edit/(:num)', 'DeviceMonitoring::edit/$1');
    $routes->post('DeviceMonitoring/update', 'DeviceMonitoring::update');
    $routes->get('DeviceMonitoring/delete/(:num)', 'DeviceMonitoring::delete/$1');
    $routes->get('DeviceMonitoring/view/(:num)', 'DeviceMonitoring::view/$1');
    $routes->get('DeviceMonitoring/poll/(:num)', 'DeviceMonitoring::poll/$1');
    $routes->get('DeviceMonitoring/poll-due', 'DeviceMonitoring::pollDue');
    $routes->get('DeviceMonitoring/sensor/(:num)', 'DeviceMonitoring::sensor/$1'); // tabel sensor device di halaman PT
    $routes->get('DeviceMonitoring/sensor/(:num)/(:segment)', 'DeviceMonitoring::sensorDetail/$1/$2'); // halaman satu sensor (Overview, Live, 24h, 30d, 365d)
    $routes->get('DeviceMonitoring/sensor/(:num)/(:segment)/data', 'DeviceMonitoring::sensorData/$1/$2');
    $routes->get('DeviceMonitoring/sensor-grafik/(:num)', 'DeviceMonitoring::sensorGrafik/$1');
    $routes->post('DeviceMonitoring/test', 'DeviceMonitoring::test');
    // Halaman per PT (slug di App\Models\DeviceJudulModel::PT): judul & sub judul bertingkat tanpa batas + device-nya
    $routes->get('DeviceMonitoring/pt/(:segment)', 'DeviceMonitoring::pt/$1');
    $routes->post('DeviceMonitoring/pt/(:segment)/judul/save', 'DeviceMonitoring::saveJudul/$1');
    $routes->post('DeviceMonitoring/pt/(:segment)/judul/update', 'DeviceMonitoring::updateJudul/$1');
    $routes->post('DeviceMonitoring/pt/(:segment)/judul/delete', 'DeviceMonitoring::deleteJudul/$1');
    $routes->post('DeviceMonitoring/pt/(:segment)/device', 'DeviceMonitoring::tempatkanDevice/$1');

    // NetMon ZTE (dropdown NMS JWI Group): ONU & Redaman OLT ZTE, SSH ke OLT menjalankan perintah show (read-only)
    $routes->get('NetmonZte', 'NetmonZte::index');
    $routes->post('NetmonZte/onu-akun', 'NetmonZte::onuAkun');
    $routes->post('NetmonZte/onu-data', 'NetmonZte::onuData');
    $routes->post('NetmonZte/onu-detail', 'NetmonZte::onuDetail');
    $routes->post('NetmonZte/onu-nama', 'NetmonZte::onuNama');
    $routes->post('NetmonZte/onu-ports', 'NetmonZte::onuPorts');
    $routes->post('NetmonZte/ont-deteksi', 'NetmonZte::ontDeteksi'); // ONT baru yang belum didaftarkan
    $routes->post('NetmonZte/ont-aktivasi', 'NetmonZte::ontAktivasi'); // pratinjau, atau jalan=1 menulis ke OLT
    $routes->post('NetmonZte/onu-aksi', 'NetmonZte::onuAksi'); // ubah nama / reboot / hapus ONU; jalan=1 menulis ke OLT
    $routes->post('NetmonZte/onu-status', 'NetmonZte::onuStatus'); // pantau ONU offline/online setelah reboot
    $routes->post('NetmonZte/onu-riwayat', 'NetmonZte::onuRiwayat'); // riwayat Rx dari sinkron cron (php spark netmonzte:sync)
    $routes->post('NetmonZte/onu-live', 'NetmonZte::onuLive'); // grafik 5 Menit: Rx satu ONU dibaca langsung tiap +-2 detik

    // Traffic Monitoring (dropdown NMS JWI Group): traffic RX/TX per interface device Device Monitoring,
    // dari polling SNMP v2c IF-MIB (otomatis selama halaman terbuka, atau cron: php spark devicemonitoring:poll)
    $routes->get('TrafficMonitoring', 'TrafficMonitoring::index');
    $routes->get('TrafficMonitoring/data', 'TrafficMonitoring::data');
    $routes->get('TrafficMonitoring/grafik/(:num)', 'TrafficMonitoring::grafik/$1');
    $routes->get('TrafficMonitoring/detik/(:num)', 'TrafficMonitoring::detik/$1'); // grafik 10 Menit per detik

    // NMS / Network Management System (dropdown NMS JWI Group), mengikuti netmon/nms.php: Live & History
    // latency/packet loss (ping ICMP), CPU/RAM (SNMP) & traffic interface device Device Monitoring + export PDF
    $routes->get('Nms', 'Nms::index');
    $routes->get('Nms/data', 'Nms::data');
    $routes->get('Nms/history', 'Nms::history');
    $routes->get('Nms/detik', 'Nms::detik'); // grafik 10 Menit per detik (Live & History)
    $routes->get('Nms/export', 'Nms::export');

    // Alert (dropdown NMS JWI Group), mengikuti netmon/alerts.php: Alert Center + lonceng notifikasi di navbar.
    // Alert dideteksi setiap device di-poll (App\Models\DeviceAlertModel)
    $routes->get('Alert', 'Alert::index');
    $routes->get('Alert/export', 'Alert::export');
    $routes->post('Alert/acknowledge/(:num)', 'Alert::acknowledge/$1');
    $routes->post('Alert/resolve/(:num)', 'Alert::resolve/$1');
    $routes->post('Alert/interface/(:num)', 'Alert::aturInterface/$1');
    $routes->get('Alert/notifikasi', 'Alert::notifikasi');
    $routes->post('Alert/dibaca', 'Alert::dibaca');
    $routes->get('Alert/cek', 'Alert::cek');

    // Screen / Network Wallboard (dropdown NMS JWI Group), mengikuti netmon/screen.php:
    // grafik traffic live banyak interface dalam satu layar (fullscreen untuk layar NOC)
    $routes->get('Screen', 'Screen::index');
    $routes->get('Screen/data', 'Screen::data');
    $routes->get('Screen/detik', 'Screen::detik'); // grafik 10 Menit per detik

    // Surat Tugas (menu Activation): tampilan & fitur seperti RFO (tanpa kirim email),
    // struktur dari 17 SPK NCIX KARET_OCT.pdf
    $routes->get('SuratTugas', 'SuratTugas::index');
    $routes->get('SuratTugas/create', 'SuratTugas::create');
    $routes->post('SuratTugas/save', 'SuratTugas::save');
    $routes->get('SuratTugas/edit/(:num)', 'SuratTugas::edit/$1');
    $routes->post('SuratTugas/update', 'SuratTugas::update');
    $routes->get('SuratTugas/delete/(:num)', 'SuratTugas::delete/$1');
    $routes->get('SuratTugas/view/(:num)', 'SuratTugas::view/$1');
    $routes->get('SuratTugas/ttd/(:num)', 'SuratTugas::ttd/$1');

    // Data IP Public (menu Data Teknis NOC): Judul (per perusahaan) -> Sub Judul -> Subnet, form berupa pop up
    $routes->get('IpPublic', 'IpPublic::index');
    $routes->post('IpPublic/judul/save', 'IpPublic::saveJudul');
    $routes->post('IpPublic/judul/update', 'IpPublic::updateJudul');
    $routes->get('IpPublic/judul/delete/(:num)', 'IpPublic::deleteJudul/$1');
    $routes->post('IpPublic/subjudul/save', 'IpPublic::saveSubjudul');
    $routes->post('IpPublic/subjudul/update', 'IpPublic::updateSubjudul');
    $routes->get('IpPublic/subjudul/delete/(:num)', 'IpPublic::deleteSubjudul/$1');
    $routes->post('IpPublic/subnet/save', 'IpPublic::saveSubnet');
    $routes->post('IpPublic/subnet/update', 'IpPublic::updateSubnet');
    $routes->get('IpPublic/subnet/delete/(:num)', 'IpPublic::deleteSubnet/$1');
    // Data Hostname di dalam subnet
    $routes->post('IpPublic/host/save', 'IpPublic::saveHost');
    $routes->post('IpPublic/host/update', 'IpPublic::updateHost');
    $routes->post('IpPublic/host/import', 'IpPublic::importHost'); // import Excel / CSV ke subnet terpilih
    $routes->get('IpPublic/host/delete/(:num)', 'IpPublic::deleteHost/$1');

    // Data Router (menu Data Teknis NOC di sidebar): form berupa pop up, Nama Router / SN / IP tidak boleh dobel
    $routes->get('DataRouter', 'DataRouter::index');
    $routes->post('DataRouter/save', 'DataRouter::save');
    $routes->post('DataRouter/update', 'DataRouter::update');
    $routes->get('DataRouter/delete/(:num)', 'DataRouter::delete/$1');

    // Data Switch (menu Data Teknis NOC di sidebar): form berupa pop up, Nama Switch / IP / SN tidak boleh dobel
    $routes->get('DataSwitch', 'DataSwitch::index');
    $routes->post('DataSwitch/save', 'DataSwitch::save');
    $routes->post('DataSwitch/update', 'DataSwitch::update');
    $routes->get('DataSwitch/delete/(:num)', 'DataSwitch::delete/$1');

    // Data OLT (menu Data Teknis NOC di sidebar): form berupa pop up, Nama OLT / IP / SN tidak boleh dobel
    $routes->get('DataOlt', 'DataOlt::index');
    $routes->post('DataOlt/save', 'DataOlt::save');
    $routes->post('DataOlt/update', 'DataOlt::update');
    $routes->get('DataOlt/delete/(:num)', 'DataOlt::delete/$1');

    // KMZ (menu Data Teknis NOC di sidebar): upload file .kmz / .kml maks. 30 MB, info file tercatat otomatis
    $routes->get('Kmz', 'Kmz::index');
    $routes->post('Kmz/upload', 'Kmz::upload');
    $routes->get('Kmz/download/(:num)', 'Kmz::download/$1');
    $routes->get('Kmz/delete/(:num)', 'Kmz::delete/$1');

    // Data ODC & ODP (menu Data Teknis NOC di sidebar): tab Wilayah / ODC / ODP, kode & nama ODC / ODP otomatis per wilayah
    $routes->get('DataOdcOdp', 'DataOdcOdp::index');
    $routes->post('DataOdcOdp/wilayah/save', 'DataOdcOdp::saveWilayah');
    $routes->post('DataOdcOdp/wilayah/update', 'DataOdcOdp::updateWilayah');
    $routes->get('DataOdcOdp/wilayah/delete/(:num)', 'DataOdcOdp::deleteWilayah/$1');
    $routes->post('DataOdcOdp/odc/save', 'DataOdcOdp::saveOdc');
    $routes->post('DataOdcOdp/odc/update', 'DataOdcOdp::updateOdc');
    $routes->get('DataOdcOdp/odc/delete/(:num)', 'DataOdcOdp::deleteOdc/$1');
    $routes->post('DataOdcOdp/odp/save', 'DataOdcOdp::saveOdp');
    $routes->post('DataOdcOdp/odp/update', 'DataOdcOdp::updateOdp');
    $routes->get('DataOdcOdp/odp/delete/(:num)', 'DataOdcOdp::deleteOdp/$1');
    $routes->post('DataOdcOdp/pelanggan/save', 'DataOdcOdp::savePelanggan');
    $routes->post('DataOdcOdp/pelanggan/update', 'DataOdcOdp::updatePelanggan');
    $routes->get('DataOdcOdp/pelanggan/delete/(:num)', 'DataOdcOdp::deletePelanggan/$1');

    // Monthly Report: tambah / edit lewat pop up, Duration dihitung otomatis dari Start - Finish Time
    $routes->get('MonthlyReport', 'MonthlyReport::index');
    $routes->post('MonthlyReport/save', 'MonthlyReport::save');
    $routes->post('MonthlyReport/update', 'MonthlyReport::update');
    $routes->get('MonthlyReport/delete/(:num)', 'MonthlyReport::delete/$1');

    // Survey Report: tampilan & fitur seperti RFO (form, View, PDF terkunci, kirim email + riwayat),
    // perusahaan & logo sama dengan RFO; struktur dari Survey Report Form Yesnet.docx
    $routes->get('SurveyReport', 'SurveyReport::index');
    $routes->get('SurveyReport/create', 'SurveyReport::create');
    $routes->post('SurveyReport/save', 'SurveyReport::save');
    $routes->get('SurveyReport/edit/(:num)', 'SurveyReport::edit/$1');
    $routes->post('SurveyReport/update', 'SurveyReport::update');
    $routes->get('SurveyReport/delete/(:num)', 'SurveyReport::delete/$1');
    $routes->get('SurveyReport/view/(:num)', 'SurveyReport::view/$1');
    $routes->get('SurveyReport/pdf/(:num)', 'SurveyReport::pdf/$1');
    $routes->get('SurveyReport/foto/(:num)/(:segment)', 'SurveyReport::foto/$1/$2');
    $routes->post('SurveyReport/email', 'SurveyReport::email');
    $routes->get('SurveyReport/email-log', 'SurveyReport::emailLog');
    $routes->get('SurveyReport/email-log/body/(:num)', 'SurveyReport::emailLogBody/$1');
    $routes->get('SurveyReport/email-preview/(:num)', 'SurveyReport::emailPreview/$1');

    // Installation Report: tampilan & fitur sama dengan Survey Report (form, View, PDF terkunci, kirim email + riwayat);
    // struktur dari Installation Report Form Yesnet (1).docx
    $routes->get('InstallationReport', 'InstallationReport::index');
    $routes->get('InstallationReport/create', 'InstallationReport::create');
    $routes->post('InstallationReport/save', 'InstallationReport::save');
    $routes->get('InstallationReport/edit/(:num)', 'InstallationReport::edit/$1');
    $routes->post('InstallationReport/update', 'InstallationReport::update');
    $routes->get('InstallationReport/delete/(:num)', 'InstallationReport::delete/$1');
    $routes->get('InstallationReport/view/(:num)', 'InstallationReport::view/$1');
    $routes->get('InstallationReport/pdf/(:num)', 'InstallationReport::pdf/$1');
    $routes->get('InstallationReport/foto/(:num)/(:segment)', 'InstallationReport::foto/$1/$2');
    $routes->post('InstallationReport/email', 'InstallationReport::email');
    $routes->get('InstallationReport/email-log', 'InstallationReport::emailLog');
    $routes->get('InstallationReport/email-log/body/(:num)', 'InstallationReport::emailLogBody/$1');
    $routes->get('InstallationReport/email-preview/(:num)', 'InstallationReport::emailPreview/$1');

    // Troubleshoot Report: tampilan & fitur sama dengan Survey Report (form, View, PDF terkunci, kirim email + riwayat);
    // struktur dari Troubleshooting Report Form Yesnet (1).docx
    $routes->get('TroubleshootReport', 'TroubleshootReport::index');
    $routes->get('TroubleshootReport/create', 'TroubleshootReport::create');
    $routes->post('TroubleshootReport/save', 'TroubleshootReport::save');
    $routes->get('TroubleshootReport/edit/(:num)', 'TroubleshootReport::edit/$1');
    $routes->post('TroubleshootReport/update', 'TroubleshootReport::update');
    $routes->get('TroubleshootReport/delete/(:num)', 'TroubleshootReport::delete/$1');
    $routes->get('TroubleshootReport/view/(:num)', 'TroubleshootReport::view/$1');
    $routes->get('TroubleshootReport/pdf/(:num)', 'TroubleshootReport::pdf/$1');
    $routes->get('TroubleshootReport/foto/(:num)/(:segment)', 'TroubleshootReport::foto/$1/$2');
    $routes->post('TroubleshootReport/email', 'TroubleshootReport::email');
    $routes->get('TroubleshootReport/email-log', 'TroubleshootReport::emailLog');
    $routes->get('TroubleshootReport/email-log/body/(:num)', 'TroubleshootReport::emailLogBody/$1');
    $routes->get('TroubleshootReport/email-preview/(:num)', 'TroubleshootReport::emailPreview/$1');

    // Preventive Maintenance: tampilan & fitur sama dengan Survey Report (form, View, PDF terkunci, kirim email + riwayat);
    // struktur dari Maintenance Report Form Yesnet.docx
    $routes->get('PreventiveMaintenance', 'PreventiveMaintenance::index');
    $routes->get('PreventiveMaintenance/create', 'PreventiveMaintenance::create');
    $routes->post('PreventiveMaintenance/save', 'PreventiveMaintenance::save');
    $routes->get('PreventiveMaintenance/edit/(:num)', 'PreventiveMaintenance::edit/$1');
    $routes->post('PreventiveMaintenance/update', 'PreventiveMaintenance::update');
    $routes->get('PreventiveMaintenance/delete/(:num)', 'PreventiveMaintenance::delete/$1');
    $routes->get('PreventiveMaintenance/view/(:num)', 'PreventiveMaintenance::view/$1');
    $routes->get('PreventiveMaintenance/pdf/(:num)', 'PreventiveMaintenance::pdf/$1');
    $routes->get('PreventiveMaintenance/foto/(:num)/(:segment)', 'PreventiveMaintenance::foto/$1/$2');
    $routes->post('PreventiveMaintenance/email', 'PreventiveMaintenance::email');
    $routes->get('PreventiveMaintenance/email-log', 'PreventiveMaintenance::emailLog');
    $routes->get('PreventiveMaintenance/email-log/body/(:num)', 'PreventiveMaintenance::emailLogBody/$1');
    $routes->get('PreventiveMaintenance/email-preview/(:num)', 'PreventiveMaintenance::emailPreview/$1');

    // Menu Activation (SPK, BAST, PKS & Contract) yang belum dibuat: tampil halaman "Segera Hadir"
    $routes->get('Spk', 'Spk::index');
    $routes->post('Spk/upload', 'Spk::upload');
    $routes->get('Spk/lihat/(:num)', 'Spk::lihat/$1');
    $routes->get('Spk/download/(:num)', 'Spk::download/$1');
    $routes->get('Spk/delete/(:num)', 'Spk::delete/$1');
    $routes->get('BastCorporate', 'BastCorporate::index');
    $routes->post('BastCorporate/upload', 'BastCorporate::upload');
    $routes->get('BastCorporate/lihat/(:num)', 'BastCorporate::lihat/$1');
    $routes->get('BastCorporate/download/(:num)', 'BastCorporate::download/$1');
    $routes->get('BastCorporate/delete/(:num)', 'BastCorporate::delete/$1');
    $routes->get('BastAlfamidi', 'BastAlfamidi::index');
    $routes->post('BastAlfamidi/upload', 'BastAlfamidi::upload');
    $routes->get('BastAlfamidi/lihat/(:num)', 'BastAlfamidi::lihat/$1');
    $routes->get('BastAlfamidi/download/(:num)', 'BastAlfamidi::download/$1');
    $routes->get('BastAlfamidi/delete/(:num)', 'BastAlfamidi::delete/$1');
    $routes->get('BastLawson', 'BastLawson::index');
    $routes->post('BastLawson/upload', 'BastLawson::upload');
    $routes->get('BastLawson/lihat/(:num)', 'BastLawson::lihat/$1');
    $routes->get('BastLawson/download/(:num)', 'BastLawson::download/$1');
    $routes->get('BastLawson/delete/(:num)', 'BastLawson::delete/$1');
    $routes->get('BastAlfamart', 'BastAlfamart::index');
    $routes->post('BastAlfamart/upload', 'BastAlfamart::upload');
    $routes->get('BastAlfamart/lihat/(:num)', 'BastAlfamart::lihat/$1');
    $routes->get('BastAlfamart/download/(:num)', 'BastAlfamart::download/$1');
    $routes->get('BastAlfamart/delete/(:num)', 'BastAlfamart::delete/$1');
    $routes->get('BastDandan', 'BastDandan::index');
    $routes->post('BastDandan/upload', 'BastDandan::upload');
    $routes->get('BastDandan/lihat/(:num)', 'BastDandan::lihat/$1');
    $routes->get('BastDandan/download/(:num)', 'BastDandan::download/$1');
    $routes->get('BastDandan/delete/(:num)', 'BastDandan::delete/$1');
    $routes->get('PksContract', 'PksContract::index');
    $routes->post('PksContract/upload', 'PksContract::upload');
    $routes->get('PksContract/lihat/(:num)', 'PksContract::lihat/$1');
    $routes->get('PksContract/download/(:num)', 'PksContract::download/$1');
    $routes->get('PksContract/delete/(:num)', 'PksContract::delete/$1');

    // Data VLAN (menu All NOC di sidebar): VLAN + mapping perangkat, form berupa pop up
    $routes->get('Vlan', 'Vlan::index');
    $routes->post('Vlan/save', 'Vlan::save');
    $routes->post('Vlan/update', 'Vlan::update');
    $routes->get('Vlan/delete/(:num)', 'Vlan::delete/$1');

    // Data Interkoneksi (menu All NOC di sidebar)
    $routes->get('Interkoneksi', 'Interkoneksi::index');
    $routes->get('Interkoneksi/create', 'Interkoneksi::create');
    $routes->get('Interkoneksi/edit/(:num)', 'Interkoneksi::edit/$1');
    $routes->post('Interkoneksi/save', 'Interkoneksi::save');
    $routes->post('Interkoneksi/update', 'Interkoneksi::update');
    $routes->get('Interkoneksi/delete/(:num)', 'Interkoneksi::delete/$1');
    $routes->get('Interkoneksi/file/(:num)', 'Interkoneksi::file/$1');

    // Devices Backbone (menu All NOC di sidebar)
    $routes->get('DevicesBackbone', 'DevicesBackbone::index');
    $routes->get('DevicesBackbone/create', 'DevicesBackbone::create');
    $routes->get('DevicesBackbone/edit/(:num)', 'DevicesBackbone::edit/$1');
    $routes->post('DevicesBackbone/save', 'DevicesBackbone::save');
    $routes->post('DevicesBackbone/update', 'DevicesBackbone::update');
    $routes->get('DevicesBackbone/delete/(:num)', 'DevicesBackbone::delete/$1');

    // BTS (menu All NOC di sidebar)
    $routes->get('Bts', 'Bts::index');
    $routes->get('Bts/create', 'Bts::create');
    $routes->get('Bts/edit/(:num)', 'Bts::edit/$1');
    $routes->post('Bts/save', 'Bts::save');
    $routes->post('Bts/update', 'Bts::update');
    $routes->get('Bts/delete/(:num)', 'Bts::delete/$1');

    // Data Pelanggan (menu All NOC di sidebar, beda dengan menu Pelanggan lama)
    $routes->get('PelangganNoc', 'PelangganNoc::index');
    $routes->get('PelangganNoc/create', 'PelangganNoc::create');
    $routes->get('PelangganNoc/edit/(:num)', 'PelangganNoc::edit/$1');
    $routes->post('PelangganNoc/save', 'PelangganNoc::save');
    $routes->post('PelangganNoc/update', 'PelangganNoc::update');
    $routes->get('PelangganNoc/delete/(:num)', 'PelangganNoc::delete/$1');
    $routes->get('PelangganNoc/file/(:num)', 'PelangganNoc::file/$1');

    // Data Vendor (menu All NOC di sidebar, beda dengan menu Vendor Non Celullar)
    $routes->get('VendorNoc', 'VendorNoc::index');
    $routes->get('VendorNoc/create', 'VendorNoc::create');
    $routes->get('VendorNoc/edit/(:num)', 'VendorNoc::edit/$1');
    $routes->post('VendorNoc/save', 'VendorNoc::save');
    $routes->post('VendorNoc/update', 'VendorNoc::update');
    $routes->get('VendorNoc/delete/(:num)', 'VendorNoc::delete/$1');

    $routes->get('HistoryReport', 'HistoryReport::index');
    // Daily Report dipisah per kategori (dropdown Report NOC > Daily Report di sidebar)
    $routes->get('HistoryReport/(alfa-grup|corp-retail)', 'HistoryReport::halaman/$1');
    $routes->post('HistoryReport/save', 'HistoryReport::save');
    $routes->post('HistoryReport/update', 'HistoryReport::update');
    $routes->get('HistoryReport/delete/(:num)', 'HistoryReport::delete/$1');

    // Gangguan per report (tombol Settings di History Report)
    $routes->get('HistoryReport/gangguan/(:num)', 'Gangguan::index/$1');
    $routes->post('HistoryReport/gangguan/save', 'Gangguan::save');
    $routes->post('HistoryReport/gangguan/update', 'Gangguan::update');
    $routes->get('HistoryReport/gangguan/delete/(:num)', 'Gangguan::delete/$1');

    // Follow up per report (tab Follow Up di halaman gangguan)
    $routes->post('HistoryReport/followup/save', 'FollowUp::save');
    $routes->post('HistoryReport/followup/update', 'FollowUp::update');
    $routes->get('HistoryReport/followup/delete/(:num)', 'FollowUp::delete/$1');

    // Pengiriman per report (tab Pengiriman di halaman gangguan)
    $routes->post('HistoryReport/pengiriman/save', 'Pengiriman::save');
    $routes->post('HistoryReport/pengiriman/update', 'Pengiriman::update');
    $routes->get('HistoryReport/pengiriman/delete/(:num)', 'Pengiriman::delete/$1');

    // Maintenance per report (tab Maintenance di halaman gangguan)
    $routes->post('HistoryReport/maintenance/save', 'Maintenance::save');
    $routes->post('HistoryReport/maintenance/update', 'Maintenance::update');
    $routes->get('HistoryReport/maintenance/delete/(:num)', 'Maintenance::delete/$1');

    // Catatan per report (tab Catatan di halaman gangguan)
    $routes->post('HistoryReport/catatan/save', 'Catatan::save');
    $routes->post('HistoryReport/catatan/update', 'Catatan::update');
    $routes->get('HistoryReport/catatan/delete/(:num)', 'Catatan::delete/$1');

    // Aktivasi per report (tab Aktivasi di halaman gangguan)
    $routes->post('HistoryReport/aktivasi/save', 'Aktivasi::save');
    $routes->post('HistoryReport/aktivasi/update', 'Aktivasi::update');
    $routes->get('HistoryReport/aktivasi/delete/(:num)', 'Aktivasi::delete/$1');

    // Hapus banyak data Shift Handover sekaligus (checkbox Pilih Semua, kategori di HistoryReportModel::HAPUS_TERPILIH)
    $routes->post('HistoryReport/(gangguan|followup|pengiriman|maintenance|catatan|aktivasi)/hapus-terpilih', 'HistoryReport::hapusTerpilih/$1');

    $routes->get('Interkoneksi', 'Interkoneksi::index');
    $routes->get('Interkoneksi/create', 'Interkoneksi::create');
    $routes->get('Interkoneksi/edit/(:num)', 'Interkoneksi::edit/$1');
    $routes->post('Interkoneksi/save', 'Interkoneksi::save');
    $routes->post('Interkoneksi/update', 'Interkoneksi::update');
    $routes->get('Interkoneksi/delete/(:num)', 'Interkoneksi::delete/$1');
    $routes->get('Interkoneksi/file/(:num)', 'Interkoneksi::file/$1');

    $routes->get('DataCctv', 'DataCctv::index');
    $routes->post('DataCctv/saveNvr', 'DataCctv::saveNvr');
    $routes->post('DataCctv/updateNvr', 'DataCctv::updateNvr');
    $routes->get('DataCctv/deleteNvr/(:num)', 'DataCctv::deleteNvr/$1');

    $routes->post('DataCctv/saveCctv', 'DataCctv::saveCctv');
    $routes->post('DataCctv/updateCctv', 'DataCctv::updateCctv');
    $routes->get('DataCctv/deleteCctv/(:num)', 'DataCctv::deleteCctv/$1');

    $routes->get('DataTopologi', 'DataTopologi::index');
    $routes->post('DataTopologi/save', 'DataTopologi::save');
    $routes->post('DataTopologi/update', 'DataTopologi::update');
    $routes->get('DataTopologi/view/(:num)', 'DataTopologi::view/$1');
    $routes->get('DataTopologi/editor/(:num)', 'DataTopologi::editor/$1');
    $routes->post('DataTopologi/simpanDiagram', 'DataTopologi::simpanDiagram');
    $routes->get('DataTopologi/download/(:num)', 'DataTopologi::download/$1');
    $routes->get('DataTopologi/delete/(:num)', 'DataTopologi::delete/$1');

    // Wiki NOC (NOC Operation > Wiki NOC): Rak > Buku > Bab > Halaman, lihat database/d_wiki.sql
    // Wiki/sampah, Wiki/audit, Wiki/pengaturan : khusus Administrator (app/Config/HakAkses.php -> $khususAdmin)
    $routes->get('Wiki', 'Wiki::index');
    $routes->get('Wiki/(rak|buku)', 'Wiki::daftar/$1');
    $routes->get('Wiki/rak/(:num)', 'Wiki::rak/$1');
    $routes->get('Wiki/buku/(:num)', 'Wiki::buku/$1');
    $routes->get('Wiki/bab/(:num)', 'Wiki::bab/$1');
    $routes->get('Wiki/halaman/(:num)', 'Wiki::halaman/$1');
    $routes->get('Wiki/favorit', 'Wiki::favoritSaya');
    $routes->post('Wiki/favorit/(:num)', 'Wiki::favorit/$1');
    $routes->get('Wiki/terbaru', 'Wiki::terbaru');
    $routes->get('Wiki/tag', 'Wiki::daftarTag');
    $routes->get('Wiki/tautan/(:num)', 'Wiki::tautan/$1');
    $routes->get('Wiki/tambah/(rak|buku|bab)', 'Wiki::tambah/$1');
    $routes->get('Wiki/ubah/(:num)', 'Wiki::ubah/$1');
    $routes->post('Wiki/simpan', 'Wiki::simpan');
    $routes->get('Wiki/tulis', 'Wiki::tulis');
    $routes->post('Wiki/simpanHalaman', 'Wiki::simpanHalaman');
    $routes->post('Wiki/draft', 'Wiki::draft');
    $routes->post('Wiki/draft/hapus', 'Wiki::hapusDraft');
    $routes->post('Wiki/konversi', 'Wiki::konversi');
    $routes->get('Wiki/template/(:num)', 'Wiki::isiTemplate/$1');
    $routes->get('Wiki/gambar', 'Wiki::galeri');
    $routes->get('Wiki/gambar/(:num)', 'Wiki::gambar/$1');
    $routes->post('Wiki/gambar/unggah', 'Wiki::unggahGambar');
    $routes->post('Wiki/gambar/hapus/(:num)', 'Wiki::hapusGambar/$1');
    $routes->get('Wiki/lampiran/(:num)', 'Wiki::lampiran/$1');
    $routes->get('Wiki/salin/(:num)', 'Wiki::formSalin/$1');
    $routes->post('Wiki/salin/(:num)', 'Wiki::salin/$1');
    $routes->get('Wiki/pindah/(:num)', 'Wiki::formPindah/$1');
    $routes->post('Wiki/pindah/(:num)', 'Wiki::pindah/$1');
    $routes->get('Wiki/urut/(:num)', 'Wiki::formUrut/$1');
    $routes->post('Wiki/urut/(:num)', 'Wiki::urut/$1');
    $routes->post('Wiki/ubahjadi/(:num)', 'Wiki::ubahJadi/$1');
    $routes->get('Wiki/izin/(:num)', 'Wiki::formIzin/$1');
    $routes->post('Wiki/izin/(:num)', 'Wiki::izin/$1');
    $routes->get('Wiki/revisi/(:num)', 'Wiki::revisi/$1');
    $routes->get('Wiki/revisi/lihat/(:num)', 'Wiki::lihatRevisi/$1');
    $routes->get('Wiki/revisi/banding/(:num)', 'Wiki::bandingRevisi/$1');
    $routes->post('Wiki/revisi/pulihkan/(:num)', 'Wiki::pulihkanRevisi/$1');
    $routes->post('Wiki/revisi/hapus/(:num)', 'Wiki::hapusRevisi/$1');
    $routes->post('Wiki/komentar', 'Wiki::komentar');
    $routes->post('Wiki/komentar/ubah/(:num)', 'Wiki::ubahKomentar/$1');
    $routes->post('Wiki/komentar/hapus/(:num)', 'Wiki::hapusKomentar/$1');
    $routes->post('Wiki/komentar/arsip/(:num)', 'Wiki::arsipKomentar/$1');
    $routes->post('Wiki/pantau/(:num)', 'Wiki::pantau/$1');
    $routes->get('Wiki/notifikasi', 'Wiki::notifikasi');
    $routes->post('Wiki/hapus/(:num)', 'Wiki::hapus/$1');
    $routes->get('Wiki/ekspor/(:num)/(html|pdf|txt|md|zip)', 'Wiki::ekspor/$1/$2');
    $routes->get('Wiki/impor', 'Wiki::formImpor');
    $routes->post('Wiki/impor', 'Wiki::impor');
    $routes->get('Wiki/cari', 'Wiki::cari');
    $routes->get('Wiki/cari/cepat', 'Wiki::cariCepat');
    $routes->get('Wiki/sampah', 'Wiki::sampah');
    $routes->post('Wiki/sampah/pulihkan/(:num)', 'Wiki::pulihkanSampah/$1');
    $routes->post('Wiki/sampah/hapus/(:num)', 'Wiki::hapusSampah/$1');
    $routes->post('Wiki/sampah/kosongkan', 'Wiki::kosongkanSampah');
    $routes->get('Wiki/audit', 'Wiki::audit');
    $routes->get('Wiki/pengaturan', 'Wiki::pengaturan');
    $routes->post('Wiki/pengaturan', 'Wiki::simpanPengaturan');
    $routes->post('Wiki/sinkron', 'Wiki::sinkron');
    $routes->post('Wiki/sinkron/otomatis', 'Wiki::sinkronOtomatis');
    $routes->post('Wiki/sinkron/sumber/(:num)', 'Wiki::pakaiSumber/$1');

    // Rekap Data Toko: 3 tab (FO + Modem 2, Modem 1 + Modem 2, VSAT + Modem)
    $routes->get('RekapDataMidi', 'RekapDataMidi::index/fo');
    $routes->get('RekapDataMidi/modem', 'RekapDataMidi::index/modem');
    $routes->get('RekapDataMidi/vsat', 'RekapDataMidi::index/vsat');
    $routes->get('RekapDataMidi/FormTambahRKD', 'RekapDataMidi::create/fo');
    $routes->get('RekapDataMidi/FormTambahRKD/(fo|modem|vsat)', 'RekapDataMidi::create/$1');
    $routes->post('RekapDataMidi/save', 'RekapDataMidi::save');
    $routes->get('RekapDataMidi/FormEditRKD/(:num)', 'RekapDataMidi::edit/$1');
    $routes->post('RekapDataMidi/update', 'RekapDataMidi::update');
    $routes->post('RekapDataMidi/import', 'RekapDataMidi::import');
    $routes->post('RekapDataMidi/exportExcel', 'RekapDataMidi::exportExcel');
    $routes->get('RekapDataMidi/delete/(:num)', 'RekapDataMidi::delete/$1');
});
