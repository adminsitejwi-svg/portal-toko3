-- Halaman sensor (Device Monitoring > PT ... > device > klik sensor): tab 30 days & 365 days.
-- Riwayat mentah hanya disimpan 7 hari (traffic) / 30 hari (ping, CPU, memory), jadi diringkas otomatis oleh polling:
--   skala 1 = rata-rata per jam (disimpan 31 hari), skala 2 = rata-rata per hari (disimpan 366 hari).
-- Jalankan sekali, setelah database/d_device_traffic.sql & database/d_device_nms.sql.

-- 1 = link interface down saat dicek (untuk Downtime)
ALTER TABLE `d_device_interface_traffic`
  ADD COLUMN `down` tinyint(1) unsigned NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS `d_device_interface_rekap` (
  `interface_id` int(11) unsigned NOT NULL COMMENT 'd_device_interface.id',
  `skala` tinyint(1) unsigned NOT NULL COMMENT '1 = jam, 2 = hari',
  `waktu` datetime NOT NULL COMMENT 'awal jam / hari',
  `device_id` int(11) unsigned NOT NULL,
  `sampel` int(10) unsigned NOT NULL DEFAULT 0,
  `down` int(10) unsigned NOT NULL DEFAULT 0,
  `rx_avg` bigint(20) unsigned DEFAULT NULL,
  `tx_avg` bigint(20) unsigned DEFAULT NULL,
  `rx_min` bigint(20) unsigned DEFAULT NULL,
  `tx_min` bigint(20) unsigned DEFAULT NULL,
  `total_min` bigint(20) unsigned DEFAULT NULL,
  `rx_max` bigint(20) unsigned DEFAULT NULL,
  `tx_max` bigint(20) unsigned DEFAULT NULL,
  `total_max` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`interface_id`, `skala`, `waktu`),
  KEY `idx_skala_waktu` (`skala`, `waktu`),
  KEY `idx_device` (`device_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `d_device_nms_rekap` (
  `device_id` int(11) unsigned NOT NULL COMMENT 'd_device_monitoring.id',
  `skala` tinyint(1) unsigned NOT NULL COMMENT '1 = jam, 2 = hari',
  `waktu` datetime NOT NULL COMMENT 'awal jam / hari',
  `sampel` int(10) unsigned NOT NULL DEFAULT 0,
  `ping_down` int(10) unsigned NOT NULL DEFAULT 0,
  `snmp_down` int(10) unsigned NOT NULL DEFAULT 0,
  `ping_avg` decimal(10,2) DEFAULT NULL,
  `ping_min` decimal(10,2) DEFAULT NULL,
  `ping_max` decimal(10,2) DEFAULT NULL,
  `loss_avg` decimal(5,2) DEFAULT NULL,
  `loss_min` decimal(5,2) DEFAULT NULL,
  `loss_max` decimal(5,2) DEFAULT NULL,
  `cpu_avg` decimal(5,2) DEFAULT NULL,
  `cpu_min` decimal(5,2) DEFAULT NULL,
  `cpu_max` decimal(5,2) DEFAULT NULL,
  `mem_avg` decimal(5,2) DEFAULT NULL COMMENT 'persen tersedia',
  `mem_min` decimal(5,2) DEFAULT NULL,
  `mem_max` decimal(5,2) DEFAULT NULL,
  `free_avg` bigint(20) DEFAULT NULL COMMENT 'byte tersedia',
  `free_min` bigint(20) DEFAULT NULL,
  `free_max` bigint(20) DEFAULT NULL,
  `uptime_avg` bigint(20) unsigned DEFAULT NULL COMMENT 'ticks (1/100 detik), nilai tertinggi di rentang itu',
  `uptime_min` bigint(20) unsigned DEFAULT NULL,
  `uptime_max` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`device_id`, `skala`, `waktu`),
  KEY `idx_skala_waktu` (`skala`, `waktu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
