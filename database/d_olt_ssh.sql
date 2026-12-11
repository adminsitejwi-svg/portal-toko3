-- Akun SSH OLT untuk fitur "ONU & Redaman" di halaman Device Monitoring (khusus device OLT).
-- Dipakai portal untuk SSH ke OLT dan menjalankan perintah show (read-only), lalu menampilkan
-- daftar ONU + redaman (Rx power) dan info modem per pelanggan.
--  device_id  : device OLT di d_device_monitoring (1 akun per device)
--  ssh_host   : kosong = pakai ip_address device Device Monitoring
--  ssh_password : terenkripsi (Encrypter CI4 + encryption.key di .env), tidak pernah dikirim ke browser
--  host_key   : sidik SHA256 kunci server SSH yang disetujui (trust-on-first-use); login dibatalkan bila berubah
--  pon_default: PON port yang terakhir dibuka (mis. 1/1/1), untuk isian awal
CREATE TABLE IF NOT EXISTS `d_olt_ssh` (
  `id`          int(11) unsigned NOT NULL AUTO_INCREMENT,
  `device_id`   int(11) unsigned NOT NULL,
  `ssh_host`    varchar(100) DEFAULT NULL,
  `ssh_port`    int(11) unsigned NOT NULL DEFAULT 22,
  `ssh_user`    varchar(100) NOT NULL,
  `ssh_password` text NOT NULL,
  `host_key`    varchar(120) DEFAULT NULL,
  `pon_default` varchar(50) DEFAULT NULL,
  `created_at`  datetime DEFAULT current_timestamp(),
  `updated_at`  datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_device` (`device_id`),
  CONSTRAINT `fk_oltssh_device` FOREIGN KEY (`device_id`) REFERENCES `d_device_monitoring` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
