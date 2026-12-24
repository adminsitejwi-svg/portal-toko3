-- Wiki NOC (NOC Operation > Wiki NOC): dokumentasi Rak > Buku > Bab > Halaman.
-- Jalankan di database lokal & hosting. Aman dijalankan ulang (IF NOT EXISTS), tidak menyentuh tabel lain.
-- File gambar & lampiran disimpan di writable/uploads/wiki/ (bukan public), dibuka lewat controller Wiki.

-- Semua isi wiki: rak, buku, bab, halaman (dibedakan kolom tipe)
CREATE TABLE IF NOT EXISTS `d_wiki` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `tipe` enum('rak','buku','bab','halaman') NOT NULL,
  `buku_id` int(11) unsigned DEFAULT NULL,
  `bab_id` int(11) unsigned DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `sampul_id` int(11) unsigned DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `html` longtext DEFAULT NULL,
  `markdown` longtext DEFAULT NULL,
  `teks` longtext DEFAULT NULL,
  `editor` enum('wysiwyg','markdown') NOT NULL DEFAULT 'wysiwyg',
  `template` tinyint(1) NOT NULL DEFAULT 0,
  `template_id` int(11) unsigned DEFAULT NULL,
  `jml_revisi` int(11) NOT NULL DEFAULT 0,
  `pemilik_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` int(11) DEFAULT NULL,
  `hapus_id` int(11) unsigned DEFAULT NULL COMMENT 'id item yang dihapus (isi buku ikut terhapus bersama bukunya)',
  PRIMARY KEY (`id`),
  KEY `tipe` (`tipe`,`deleted_at`),
  KEY `buku_id` (`buku_id`,`urutan`),
  KEY `bab_id` (`bab_id`),
  KEY `hapus_id` (`hapus_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Buku bisa berada di beberapa rak
CREATE TABLE IF NOT EXISTS `d_wiki_rak_buku` (
  `rak_id` int(11) unsigned NOT NULL,
  `buku_id` int(11) unsigned NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`rak_id`,`buku_id`),
  KEY `buku_id` (`buku_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_revisi` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `halaman_id` int(11) unsigned NOT NULL,
  `nomor` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `html` longtext DEFAULT NULL,
  `markdown` longtext DEFAULT NULL,
  `editor` varchar(10) NOT NULL DEFAULT 'wysiwyg',
  `ringkasan` varchar(180) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `halaman_id` (`halaman_id`,`nomor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Draft otomatis per akun (halaman_id NULL = halaman baru yang belum disimpan)
CREATE TABLE IF NOT EXISTS `d_wiki_draft` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `halaman_id` int(11) unsigned DEFAULT NULL,
  `buku_id` int(11) unsigned DEFAULT NULL,
  `bab_id` int(11) unsigned DEFAULT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `html` longtext DEFAULT NULL,
  `markdown` longtext DEFAULT NULL,
  `editor` varchar(10) NOT NULL DEFAULT 'wysiwyg',
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`,`halaman_id`),
  KEY `halaman_id` (`halaman_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_tag` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `item_id` int(11) unsigned NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nilai` varchar(100) NOT NULL DEFAULT '',
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `nama` (`nama`,`nilai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_komentar` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `halaman_id` int(11) unsigned NOT NULL,
  `induk_id` int(11) unsigned DEFAULT NULL,
  `isi` text NOT NULL,
  `arsip` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `halaman_id` (`halaman_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_gambar` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `halaman_id` int(11) unsigned DEFAULT NULL,
  `jenis` enum('gambar','drawio','sampul') NOT NULL DEFAULT 'gambar',
  `nama` varchar(255) NOT NULL,
  `file` varchar(100) NOT NULL,
  `mime` varchar(50) NOT NULL,
  `ukuran` int(11) unsigned NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `halaman_id` (`halaman_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lampiran halaman: file (kolom file) atau link (kolom link)
CREATE TABLE IF NOT EXISTS `d_wiki_lampiran` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `halaman_id` int(11) unsigned NOT NULL,
  `nama` varchar(255) NOT NULL,
  `file` varchar(100) DEFAULT NULL,
  `link` varchar(2000) DEFAULT NULL,
  `ukuran` int(11) unsigned NOT NULL DEFAULT 0,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `halaman_id` (`halaman_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_favorit` (
  `user_id` int(11) NOT NULL,
  `item_id` int(11) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`,`item_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pantau: baru = halaman baru; pembaruan = + halaman diubah; komentar = + komentar; abaikan = tanpa notifikasi
CREATE TABLE IF NOT EXISTS `d_wiki_pantau` (
  `user_id` int(11) NOT NULL,
  `item_id` int(11) unsigned NOT NULL,
  `level` enum('abaikan','baru','pembaruan','komentar') NOT NULL,
  PRIMARY KEY (`user_id`,`item_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_notifikasi` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) unsigned NOT NULL,
  `pelaku_id` int(11) DEFAULT NULL,
  `pesan` varchar(255) NOT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`,`dibaca`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_dilihat` (
  `user_id` int(11) NOT NULL,
  `item_id` int(11) unsigned NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 1,
  `terakhir` datetime NOT NULL,
  PRIMARY KEY (`user_id`,`item_id`),
  KEY `item_id` (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_aktivitas` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `aksi` varchar(40) NOT NULL,
  `item_id` int(11) unsigned DEFAULT NULL,
  `tipe` varchar(10) DEFAULT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `item_id` (`item_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Izin per item. Tidak ada baris = ikut induknya. role_id 0 = role lainnya.
CREATE TABLE IF NOT EXISTS `d_wiki_izin` (
  `item_id` int(11) unsigned NOT NULL,
  `role_id` int(11) unsigned NOT NULL,
  `lihat` tinyint(1) NOT NULL DEFAULT 0,
  `buat` tinyint(1) NOT NULL DEFAULT 0,
  `ubah` tinyint(1) NOT NULL DEFAULT 0,
  `hapus` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`item_id`,`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tautan antar isi & gambar yang dipakai (diisi otomatis setiap halaman disimpan)
CREATE TABLE IF NOT EXISTS `d_wiki_referensi` (
  `dari_id` int(11) unsigned NOT NULL,
  `ke_jenis` enum('item','gambar') NOT NULL,
  `ke_id` int(11) unsigned NOT NULL,
  PRIMARY KEY (`dari_id`,`ke_jenis`,`ke_id`),
  KEY `ke` (`ke_jenis`,`ke_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_wiki_pengaturan` (
  `kunci` varchar(50) NOT NULL,
  `nilai` text DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pasangan isi Wiki NOC dengan wiki.jwi.id (sinkron otomatis, lihat app/Libraries/WikiSinkron.php)
CREATE TABLE IF NOT EXISTS `d_wiki_sinkron` (
  `kunci` varchar(80) NOT NULL COMMENT 'halaman:12, buku:3, bab:4, rak:1, gambar:<md5 alamat>, lampiran:5',
  `lokal_id` int(11) unsigned NOT NULL,
  `versi` varchar(80) NOT NULL DEFAULT '' COMMENT 'updated_at di sumber saat terakhir disalin',
  `revisi` int(11) NOT NULL DEFAULT 0 COMMENT 'jml_revisi lokal saat terakhir disalin; berbeda = pernah diubah di portal',
  `bentrok` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'berubah di kedua sisi',
  `url` varchar(500) DEFAULT NULL,
  `oleh` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`kunci`),
  KEY `lokal_id` (`lokal_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
