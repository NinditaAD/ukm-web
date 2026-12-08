-- INSTALASI LENGKAP SEKALI IMPORT (XAMPP/MariaDB): database + 9 tabel + data awal + akun testing
CREATE DATABASE IF NOT EXISTS `pjbl_ketahanan_umkm` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pjbl_ketahanan_umkm`;
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 11:17 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pjbl_ketahanan_umkm`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(10) UNSIGNED NOT NULL,
  `sku` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `item_type` enum('raw_material','finished_product') NOT NULL,
  `material_category` enum('wood','natural_fiber','mixed','other') NOT NULL DEFAULT 'wood',
  `origin_region` varchar(100) DEFAULT 'Internal',
  `unit` varchar(30) NOT NULL DEFAULT 'pcs',
  `stock_qty` int(11) NOT NULL DEFAULT 0,
  `min_stock` int(11) NOT NULL DEFAULT 50,
  `condition_status` enum('normal','low_stock','damaged') NOT NULL DEFAULT 'normal',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `sku`, `name`, `item_type`, `material_category`, `origin_region`, `unit`, `stock_qty`, `min_stock`, `condition_status`, `updated_at`) VALUES
(1, 'BB-JTM-01', 'Bahan Kayu Olahan Grade A', 'raw_material', 'wood', 'Jawa Timur', 'batang', 320, 200, 'normal', '2026-11-29 10:02:26'),
(2, 'BB-JTM-02', 'Serat Alam Kering Ekspor', 'raw_material', 'natural_fiber', 'Jawa Timur', 'kg', 85, 100, 'low_stock', '2026-11-29 10:02:26'),
(3, 'PRD-EXP-01', 'Dekorasi Dinding Kayu & Serat', 'finished_product', 'mixed', 'Kasongan', 'pcs', 1250, 300, 'normal', '2026-11-29 10:02:26');

-- --------------------------------------------------------

--
-- Table structure for table `operational_issues`
--

CREATE TABLE `operational_issues` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED DEFAULT NULL,
  `item_id` int(10) UNSIGNED DEFAULT NULL,
  `issue_type` enum('supply_delay','quality_defect','stock_mismatch','packing_bottleneck','other') NOT NULL,
  `severity` enum('low','medium','high') NOT NULL DEFAULT 'medium',
  `description` text NOT NULL,
  `status` enum('open','in_progress','resolved') NOT NULL DEFAULT 'open',
  `reported_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `operational_issues`
--

INSERT INTO `operational_issues` (`id`, `order_id`, `item_id`, `issue_type`, `severity`, `description`, `status`, `reported_by`, `created_at`, `resolved_at`) VALUES
(1, 1, 2, 'supply_delay', 'high', 'Pengiriman serat alam dari Jawa Timur lebih lambat dari jadwal sehingga stok menipis', 'in_progress', 2, '2026-11-29 10:02:26', NULL),
(2, 1, 3, 'packing_bottleneck', 'medium', 'Antrean packing ekspor menumpuk menjelang pengiriman batch besar', 'open', 3, '2026-11-29 10:02:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_code` varchar(50) NOT NULL,
  `buyer_name` varchar(150) NOT NULL,
  `market_type` enum('export','domestic') NOT NULL DEFAULT 'export',
  `destination` varchar(120) NOT NULL,
  `item_id` int(10) UNSIGNED NOT NULL,
  `target_qty` int(11) NOT NULL,
  `completed_qty` int(11) NOT NULL DEFAULT 0,
  `current_stage` enum('production','finishing','packing','ready_to_ship','shipped') NOT NULL DEFAULT 'production',
  `deadline` date NOT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `buyer_name`, `market_type`, `destination`, `item_id`, `target_qty`, `completed_qty`, `current_stage`, `deadline`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'ORD-2026-001', 'Global Home Living', 'export', 'Eropa', 3, 1500, 950, 'packing', '2026-12-15', 2, '2026-11-29 10:02:26', '2026-11-29 10:02:26'),
(2, 'ORD-2026-002', 'Pacific Craft Import', 'export', 'Jepang', 3, 1000, 350, 'finishing', '2026-12-22', 2, '2026-11-29 10:02:26', '2026-11-29 10:02:26');

-- --------------------------------------------------------

--
-- Table structure for table `order_stage_logs`
--

CREATE TABLE `order_stage_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `stage` enum('production','finishing','packing','ready_to_ship','shipped') NOT NULL,
  `processed_qty` int(11) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_stage_logs`
--

INSERT INTO `order_stage_logs` (`id`, `order_id`, `stage`, `processed_qty`, `notes`, `updated_by`, `created_at`) VALUES
(1, 1, 'production', 1500, 'Produksi dasar batch 1.500 pcs selesai', 3, '2026-11-29 10:02:26'),
(2, 1, 'finishing', 1200, 'Sebagian masuk antrean quality control finishing', 3, '2026-11-29 10:02:26'),
(3, 1, 'packing', 950, 'Tahap pengemasan ekspor berjalan, cek kelembapan barang', 2, '2026-11-29 10:02:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` enum('owner','admin','produksi') NOT NULL DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `role`, `created_at`) VALUES
(1, 'Owner Utama', 'owner', '2026-11-29 10:02:26'),
(2, 'Admin Operasional', 'admin', '2026-11-29 10:02:26'),
(3, 'Koordinator Produksi', 'produksi', '2026-11-29 10:02:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`);

--
-- Indexes for table `operational_issues`
--
ALTER TABLE `operational_issues`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_issues_order` (`order_id`),
  ADD KEY `fk_issues_item` (`item_id`),
  ADD KEY `fk_issues_user` (`reported_by`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `fk_orders_item` (`item_id`),
  ADD KEY `fk_orders_user` (`created_by`);

--
-- Indexes for table `order_stage_logs`
--
ALTER TABLE `order_stage_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_stage_logs_order` (`order_id`),
  ADD KEY `fk_stage_logs_user` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `operational_issues`
--
ALTER TABLE `operational_issues`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_stage_logs`
--
ALTER TABLE `order_stage_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `operational_issues`
--
ALTER TABLE `operational_issues`
  ADD CONSTRAINT `fk_issues_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_issues_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_issues_user` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `order_stage_logs`
--
ALTER TABLE `order_stage_logs`
  ADD CONSTRAINT `fk_stage_logs_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_stage_logs_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

USE `pjbl_ketahanan_umkm`;
-- Import SETELAH pjbl_ketahanan_umkm.sql (pilih database pjbl_ketahanan_umkm dulu)
ALTER TABLE `users`
  ADD COLUMN `username` varchar(50) NULL AFTER `name`,
  ADD COLUMN `password` varchar(255) NULL AFTER `username`,
  ADD UNIQUE KEY `uq_users_username` (`username`);
ALTER TABLE `items`
  ADD COLUMN `price` decimal(12,2) NULL AFTER `unit`,
  ADD COLUMN `description` text NULL AFTER `price`,
  ADD COLUMN `photo` varchar(255) NULL AFTER `description`,
  ADD COLUMN `is_featured` tinyint(1) NOT NULL DEFAULT 0 AFTER `photo`;
-- Akun testing (password semua: admin123) -> WAJIB diganti setelah login pertama
UPDATE `users` SET username='owner', password='$2b$12$Ph1L1u7hoHxfUHaoWW4wd.4BL3q78sHzmc6PoaHjsOE8KM1xmKhQi' WHERE id=1;
UPDATE `users` SET username='admin', password='$2b$12$Ph1L1u7hoHxfUHaoWW4wd.4BL3q78sHzmc6PoaHjsOE8KM1xmKhQi' WHERE id=2;
UPDATE `users` SET username='produksi', password='$2b$12$Ph1L1u7hoHxfUHaoWW4wd.4BL3q78sHzmc6PoaHjsOE8KM1xmKhQi' WHERE id=3;
UPDATE `items` SET is_featured=1, price=85000,
 description='Dekorasi dinding handmade perpaduan kayu dan serat alam, dibuat pengrajin Kasongan, Sleman. Cocok untuk interior rumah, kafe, dan hotel. Tersedia untuk ekspor maupun domestik.' WHERE id=3;
UPDATE `items` SET description='Bahan baku kayu olahan grade A dari Jawa Timur.' WHERE id=1;
UPDATE `items` SET description='Serat alam kering kualitas ekspor dari Jawa Timur.' WHERE id=2;
-- Import ini jika database SUDAH pernah di-import (klik dulu database pjbl_ketahanan_umkm di phpMyAdmin)
CREATE TABLE IF NOT EXISTS `site_highlights` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` varchar(80) NOT NULL,
  `description` varchar(160) NOT NULL DEFAULT '',
  `link_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `site_highlights` (`title`,`description`,`link_url`,`sort_order`) VALUES
('Sejak 1998','Berpengalaman di Gamping, Sleman',NULL,1),
('Ekspor & Domestik','Kargo aman, grosir & retail','catalog.php',2),
('Bahan Alami','Kayu, serat & tempurung pilihan',NULL,3),
('Pemesanan Langsung','Via WhatsApp atau email','index.php#kontak',4);
-- Import jika database SUDAH pernah di-import (pilih database pjbl_ketahanan_umkm dulu). Aman diulang.
CREATE TABLE IF NOT EXISTS `site_settings` (
  `k` varchar(50) NOT NULL PRIMARY KEY,
  `v` text NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `site_settings` (`k`,`v`) VALUES
('hero_title','Kerajinan Kayu & Serat Kelapa dari Sleman, Yogyakarta'),
('hero_subtitle','Kelapa Aren Handy Craft - pengrajin sejak 1998 di Gamping, Sleman. Melayani pemesanan ekspor dan domestik.'),
('about_text','Kami mengolah kayu, serat alam, dan tempurung kelapa menjadi dekorasi dan produk kerajinan buatan tangan. Dikelola oleh Ibu Icha bersama pengrajin lokal Kasongan dan sekitarnya.'),
('wa_number','6281234567890'),
('email','kelapaaren.handycraft@example.com'),
('address','Gamping, Sleman, Daerah Istimewa Yogyakarta');
-- IMPORT SETELAH install_xampp.sql (pilih database pjbl_ketahanan_umkm dulu). Aman diulang (MariaDB/XAMPP).
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  UNIQUE KEY `uq_customers_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `customer_id` int(10) UNSIGNED NULL,
  ADD COLUMN IF NOT EXISTS `customer_phone` varchar(30) NULL,
  ADD COLUMN IF NOT EXISTS `shipping_address` text NULL,
  ADD COLUMN IF NOT EXISTS `customer_note` text NULL,
  ADD COLUMN IF NOT EXISTS `source` enum('admin','web') NOT NULL DEFAULT 'admin',
  ADD COLUMN IF NOT EXISTS `total_amount` decimal(14,2) NULL,
  ADD KEY IF NOT EXISTS `idx_orders_customer` (`customer_id`);

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `order_id` int(10) UNSIGNED NOT NULL,
  `item_id` int(10) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `unit_price` decimal(12,2) NULL,
  KEY `idx_oi_order` (`order_id`),
  KEY `idx_oi_item` (`item_id`),
  CONSTRAINT `fk_oi_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_oi_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
