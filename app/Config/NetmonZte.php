<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan NetMon ZTE (ONU & redaman OLT lewat SSH).
 *
 * Sinkron otomatis: php spark netmonzte:sync dari cron / Task Scheduler (disarankan tiap 5 menit),
 * lihat app/Commands/NetmonZteSync.php.
 */
class NetmonZte extends BaseConfig
{
    /** Jarak minimal antar sinkron cron per OLT (menit). Cron lebih sering dari ini dilewati. */
    public int $intervalSyncMenit = 5;

    /** Batas waktu satu kali sinkron semua OLT (detik), agar tidak bertumpuk dengan cron berikutnya. */
    public int $batasDetikSync = 240;

    /**
     * Nama/No. Pelanggan dibaca ulang dari OLT oleh cron bila lebih tua dari ini (menit).
     * ONU baru selalu langsung dibaca. Membaca nama = 1 perintah per ONU, jadi jangan terlalu kecil.
     */
    public int $namaSyncMenit = 180;

    /** Di halaman: nama lebih tua dari ini (menit) tetap tampil, lalu diperbarui di latar belakang. */
    public int $namaSegarMenit = 5;

    /** Riwayat Rx power (grafik Detail ONU) disimpan berapa hari. */
    public int $simpanRiwayatHari = 30;

    // ====== Deteksi & aktivasi ONT ======

    /** Tipe ONU yang dipakai saat mendaftarkan ONT (onu <no> type <tipe> sn <sn>). */
    public string $tipeOnt = 'ALL-ONT';

    /** Isian awal VLAN di form aktivasi. */
    public int $vlanInternet = 2;
    public int $vlanAcs = 30;

    /** ACS (TR-069) yang dipasang ke ONT. Password di .env: netmonzte.acsPassword */
    public string $acsUrl = 'http://10.10.2.14:9909/v1/acs';
    public string $acsUser = 'cpe';
    public string $acsPassword = '';
}
