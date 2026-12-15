-- Device Monitoring per PT (menu NMS JWI Group > Device Monitoring > PT ...)
-- Judul & Sub Judul bertingkat TANPA BATAS untuk mengelompokkan device di tiap halaman PT.
-- Jalankan sekali, setelah database/d_device_monitoring.sql.
--
-- md_device_judul
--   pt        : slug PT (lihat App\Models\DeviceJudulModel::PT), mis. juragan-wifi-indonesia
--   parent_id : NULL = Judul utama, selain itu = Sub Judul di bawah baris tersebut (sedalam apa pun)
CREATE TABLE IF NOT EXISTS `md_device_judul` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `pt` varchar(60) NOT NULL,
  `parent_id` int(11) unsigned DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_device_judul_pt` (`pt`, `parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Penempatan device: pt NULL = belum ditentukan PT-nya; judul_id NULL = belum masuk judul mana pun
ALTER TABLE `d_device_monitoring`
  ADD COLUMN `pt` varchar(60) DEFAULT NULL AFTER `deskripsi`,
  ADD COLUMN `judul_id` int(11) unsigned DEFAULT NULL AFTER `pt`,
  ADD KEY `idx_device_monitoring_pt` (`pt`, `judul_id`);
