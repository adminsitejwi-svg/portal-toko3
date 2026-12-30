-- Link GDOC (menu Data Teknis NOC > Link GDOC): Judul > Sub Judul (bertingkat) > Link
-- user_id : akun pembuat. Data hanya tampil di akun pembuatnya; Administrator melihat semuanya.
-- publik  : 1 = dibuat Administrator, bisa dilihat semua akun yang punya akses halaman ini (hanya lihat).
--           Dicatat saat judul dibuat, jadi data pribadi tidak ikut terbuka bila role akun berubah.
-- Sub judul & link mengikuti pemilik judulnya.
CREATE TABLE IF NOT EXISTS `md_link_gdoc_judul` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) unsigned NOT NULL,
  `publik` tinyint(1) NOT NULL DEFAULT 0,
  `judul` varchar(150) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_link_gdoc_pemilik` (`user_id`, `publik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `md_link_gdoc_subjudul` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `judul_id` int(11) unsigned NOT NULL,
  `parent_id` int(11) unsigned DEFAULT NULL,
  `sub_judul` varchar(150) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_link_gdoc_sub` (`judul_id`, `parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_link_gdoc` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `judul_id` int(11) unsigned NOT NULL,
  `subjudul_id` int(11) unsigned DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `link` varchar(2000) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `gambar` varchar(60) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_link_gdoc_isi` (`judul_id`, `subjudul_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2026-12-30: foto latar kartu link (berkasnya di writable/uploads/link-gdoc). Aman dijalankan ulang.
ALTER TABLE `d_link_gdoc` ADD COLUMN IF NOT EXISTS `gambar` varchar(60) DEFAULT NULL AFTER `keterangan`;
