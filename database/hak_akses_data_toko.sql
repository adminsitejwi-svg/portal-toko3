-- Hak akses Data Toko: role & akun khusus yang sudah boleh membuka Rekap Data Toko
-- sekarang juga boleh membuka Alfamidi & Lawson. Akses lain tidak diubah.
-- Jalankan SEKALI di database hosting (setelah d_toko.sql).
INSERT INTO `m_role_akses` (`role_id`, `halaman`)
SELECT a.`role_id`, h.`halaman`
FROM `m_role_akses` a
JOIN (SELECT 'Alfamidi' AS `halaman` UNION ALL SELECT 'Lawson') h
WHERE a.`halaman` = 'RekapDataMidi'
  AND NOT EXISTS (SELECT 1 FROM `m_role_akses` x WHERE x.`role_id` = a.`role_id` AND x.`halaman` = h.`halaman`);

INSERT INTO `m_user_akses` (`user_id`, `halaman`)
SELECT a.`user_id`, h.`halaman`
FROM `m_user_akses` a
JOIN (SELECT 'Alfamidi' AS `halaman` UNION ALL SELECT 'Lawson') h
WHERE a.`halaman` = 'RekapDataMidi'
  AND NOT EXISTS (SELECT 1 FROM `m_user_akses` x WHERE x.`user_id` = a.`user_id` AND x.`halaman` = h.`halaman`);
