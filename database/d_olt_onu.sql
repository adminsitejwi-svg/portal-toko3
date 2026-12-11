-- NetMon ZTE: sinkron otomatis ONU & redaman OLT (php spark netmonzte:sync lewat cron).
-- Jalankan SETELAH d_device_monitoring.sql dan d_olt_ssh.sql.
--
--  d_olt_onu        : snapshot terakhir tiap ONU per OLT (dipakai halaman NetMon ZTE agar langsung tampil)
--                     onu      = port:id, mis. 1/1/3:12
--                     rx       = Rx power ONU (dBm), NULL bila N/A
--                     nama     = Name di OLT (No./Nama Pelanggan), nama_at = kapan nama terakhir dibaca
--                     rx_at    = kapan Rx terakhir dibaca
--  d_olt_onu_rx_log : riwayat Rx power tiap sinkron cron (grafik di popup Detail), dihapus otomatis
--                     setelah simpanRiwayatHari (app/Config/NetmonZte.php)
--  d_olt_sync       : status sinkron terakhir per OLT (tampil di halaman)

CREATE TABLE IF NOT EXISTS `d_olt_onu` (
  `id`        int(11) unsigned NOT NULL AUTO_INCREMENT,
  `device_id` int(11) unsigned NOT NULL,
  `pon`       varchar(20) NOT NULL,
  `onu`       varchar(30) NOT NULL,
  `rx`        decimal(7,3) DEFAULT NULL,
  `rx_teks`   varchar(30) DEFAULT NULL,
  `rx_at`     datetime DEFAULT NULL,
  `nama`      varchar(255) DEFAULT NULL,
  `sn`        varchar(64) DEFAULT NULL,
  `nama_at`   datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_device_onu` (`device_id`, `onu`),
  KEY `idx_device_pon` (`device_id`, `pon`),
  CONSTRAINT `fk_oltonu_device` FOREIGN KEY (`device_id`) REFERENCES `d_device_monitoring` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_olt_onu_rx_log` (
  `id`         bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `device_id`  int(11) unsigned NOT NULL,
  `onu`        varchar(30) NOT NULL,
  `rx`         decimal(7,3) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_device_onu_waktu` (`device_id`, `onu`, `created_at`),
  KEY `idx_waktu` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_olt_sync` (
  `device_id`  int(11) unsigned NOT NULL,
  `mulai`      datetime DEFAULT NULL,
  `selesai`    datetime DEFAULT NULL,
  `ok`         tinyint(1) NOT NULL DEFAULT 0,
  `pesan`      varchar(500) DEFAULT NULL,
  `jumlah_pon` int(11) unsigned NOT NULL DEFAULT 0,
  `jumlah_onu` int(11) unsigned NOT NULL DEFAULT 0,
  `nama_dibaca` int(11) unsigned NOT NULL DEFAULT 0,
  `durasi_detik` decimal(8,1) DEFAULT NULL,
  PRIMARY KEY (`device_id`),
  CONSTRAINT `fk_oltsync_device` FOREIGN KEY (`device_id`) REFERENCES `d_device_monitoring` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
