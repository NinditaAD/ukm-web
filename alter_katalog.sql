-- Import SETELAH pjbl_ketahanan_umkm.sql dan alter_database.sql (pilih database pjbl_ketahanan_umkm dulu).
-- Jalankan SEKALI saja. Lalu import import_katalog.sql.
ALTER TABLE `items`
  MODIFY `material_category` enum('wood','natural_fiber','mixed','other','fiber_cement') NOT NULL DEFAULT 'wood',
  ADD COLUMN `category` varchar(60) NULL AFTER `item_type`,
  ADD COLUMN `material` varchar(120) NULL AFTER `material_category`,
  ADD COLUMN `size_text` varchar(255) NULL AFTER `unit`,
  ADD COLUMN `colour` varchar(120) NULL AFTER `size_text`,
  ADD COLUMN `pack_size` varchar(120) NULL AFTER `colour`,
  ADD COLUMN `cbm` decimal(8,3) NULL AFTER `pack_size`,
  ADD COLUMN `packing_note` varchar(80) NULL AFTER `cbm`,
  ADD COLUMN `gallery` text NULL AFTER `photo`,
  ADD COLUMN `source_catalog` varchar(80) NULL,
  -- 1 = item katalog saja (stok belum dicatat): tidak masuk alarm "Stok menipis". Otomatis jadi 0 saat stok masuk/keluar dicatat.
  ADD COLUMN `is_catalog_only` tinyint(1) NOT NULL DEFAULT 0,
  ADD KEY `idx_items_cat` (`item_type`,`category`),
  ADD KEY `idx_items_price` (`price`);
