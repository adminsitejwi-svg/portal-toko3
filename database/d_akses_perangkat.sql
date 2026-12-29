-- Akses Perangkat (sidebar NOC Operation, di atas Asset Management): Akses Router, Akses Cloud & Akses Switch.
-- password : terenkripsi memakai encryption.key di .env, tidak bisa dibaca dari database.
-- port     : Akses Router = port, Akses Switch = port SSH. port_telnet hanya dipakai Akses Switch.
CREATE TABLE IF NOT EXISTS `d_akses_perangkat` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `jenis` enum('router','cloud','switch') NOT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `username` varchar(150) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `port` smallint(5) unsigned DEFAULT NULL,
  `port_telnet` smallint(5) unsigned DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_akses_jenis` (`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tambah Kolom (2026-12-28): kolom buatan pengguna per sheet. File ini aman dijalankan ulang di database yang tabelnya sudah ada.
-- tambahan : isi kolom buatan, JSON {"k<id kolom>": "isi"}
ALTER TABLE `d_akses_perangkat` ADD COLUMN IF NOT EXISTS `tambahan` text DEFAULT NULL AFTER `keterangan`;

CREATE TABLE IF NOT EXISTS `d_akses_kolom` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `jenis` enum('router','cloud','switch') NOT NULL,
  `nama` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_akses_kolom` (`jenis`, `nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
