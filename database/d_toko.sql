-- Data Toko > Alfamidi & Lawson dengan isian yang sama seperti Rekap Data Toko (2026-12-28).
-- Jalankan di database hosting (aman bila dijalankan ulang). Tabel lama d_midi & d_lawson tidak diubah / dihapus.

CREATE TABLE IF NOT EXISTS `d_toko_midi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kategori` enum('fo','modem','vsat') NOT NULL DEFAULT 'fo',
  `nama_pengisi` varchar(100) NOT NULL,
  `perusahaan` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `toko` varchar(20) NOT NULL DEFAULT 'Midi',
  `branch` varchar(100) NOT NULL,
  `kode_toko` varchar(50) NOT NULL,
  `nama_toko` varchar(150) NOT NULL,
  `foto_sn_fortigate` varchar(255) DEFAULT NULL,
  `id_pelanggan_fo` varchar(100) DEFAULT NULL,
  `sn_ont_fo` varchar(255) DEFAULT NULL,
  `tipe_modem_gsm_1` varchar(100) DEFAULT NULL,
  `foto_imei_modem_1` varchar(255) DEFAULT NULL,
  `msisdn_modem_1` varchar(150) DEFAULT NULL,
  `iccid_modem_1` varchar(150) DEFAULT NULL,
  `tipe_modem_gsm_2` varchar(100) DEFAULT NULL,
  `foto_imei_modem_2` varchar(255) DEFAULT NULL,
  `msisdn_modem_2` varchar(150) DEFAULT NULL,
  `iccid_modem_2` varchar(150) DEFAULT NULL,
  `sharelock_tikor_alamat` text NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `kategori_koneksi_vsat` varchar(100) DEFAULT NULL,
  `nama_vendor` varchar(150) DEFAULT NULL,
  `nomor_inet` varchar(100) DEFAULT NULL,
  `kategori_produk` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_kode_toko` (`kode_toko`),
  KEY `idx_branch` (`branch`),
  KEY `idx_perusahaan` (`perusahaan`),
  KEY `idx_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_toko_lawson` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kategori` enum('fo','modem','vsat') NOT NULL DEFAULT 'fo',
  `nama_pengisi` varchar(100) NOT NULL,
  `perusahaan` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `toko` varchar(20) NOT NULL DEFAULT 'Lawson',
  `branch` varchar(100) NOT NULL,
  `kode_toko` varchar(50) NOT NULL,
  `nama_toko` varchar(150) NOT NULL,
  `foto_sn_fortigate` varchar(255) DEFAULT NULL,
  `id_pelanggan_fo` varchar(100) DEFAULT NULL,
  `sn_ont_fo` varchar(255) DEFAULT NULL,
  `tipe_modem_gsm_1` varchar(100) DEFAULT NULL,
  `foto_imei_modem_1` varchar(255) DEFAULT NULL,
  `msisdn_modem_1` varchar(150) DEFAULT NULL,
  `iccid_modem_1` varchar(150) DEFAULT NULL,
  `tipe_modem_gsm_2` varchar(100) DEFAULT NULL,
  `foto_imei_modem_2` varchar(255) DEFAULT NULL,
  `msisdn_modem_2` varchar(150) DEFAULT NULL,
  `iccid_modem_2` varchar(150) DEFAULT NULL,
  `sharelock_tikor_alamat` text NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `kategori_koneksi_vsat` varchar(100) DEFAULT NULL,
  `nama_vendor` varchar(150) DEFAULT NULL,
  `nomor_inet` varchar(100) DEFAULT NULL,
  `kategori_produk` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_kode_toko` (`kode_toko`),
  KEY `idx_branch` (`branch`),
  KEY `idx_perusahaan` (`perusahaan`),
  KEY `idx_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kolom titik koordinat untuk peta Lokasi. Hanya berpengaruh bila tabelnya sudah dibuat sebelum kolom ini ada.
ALTER TABLE `d_toko_midi`
  ADD COLUMN IF NOT EXISTS `latitude` decimal(10,7) DEFAULT NULL AFTER `sharelock_tikor_alamat`,
  ADD COLUMN IF NOT EXISTS `longitude` decimal(10,7) DEFAULT NULL AFTER `latitude`;
ALTER TABLE `d_toko_lawson`
  ADD COLUMN IF NOT EXISTS `latitude` decimal(10,7) DEFAULT NULL AFTER `sharelock_tikor_alamat`,
  ADD COLUMN IF NOT EXISTS `longitude` decimal(10,7) DEFAULT NULL AFTER `latitude`;
