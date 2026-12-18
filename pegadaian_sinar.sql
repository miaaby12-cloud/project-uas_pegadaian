-- ============================================================
-- Basis data: pegadaian_sinar (Sistem Informasi Pegadaian Sinar Papua)
-- Impor melalui phpMyAdmin atau: mysql -u root < pegadaian_sinar.sql
-- Akun awal (admin, kasir, owner) memakai kata sandi yang tertulis pada README.md.
-- Segera ganti kata sandi setelah login pertama.
-- ============================================================
CREATE DATABASE IF NOT EXISTS `pegadaian_sinar` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pegadaian_sinar`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `lelang`;
DROP TABLE IF EXISTS `transaksi`;
DROP TABLE IF EXISTS `gadai`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `nasabah`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','kasir','owner') NOT NULL DEFAULT 'kasir',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `nasabah` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nik` CHAR(16) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(20) NOT NULL,
  `alamat` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nasabah_nik` (`nik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kategori` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(10) NOT NULL,
  `nama` VARCHAR(60) NOT NULL,
  `ltv_persen` DECIMAL(5,2) NOT NULL DEFAULT 70.00,
  `tarif_persen` DECIMAL(4,2) NOT NULL DEFAULT 1.20,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kategori_kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `gadai` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_sbg` VARCHAR(30) NOT NULL,
  `nasabah_id` INT(11) UNSIGNED NOT NULL,
  `kategori_id` INT(11) UNSIGNED NOT NULL,
  `user_id` INT(11) UNSIGNED NULL,
  `nama_barang` VARCHAR(120) NOT NULL,
  `keterangan` TEXT NULL,
  `taksiran` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `pinjaman` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `tarif_persen` DECIMAL(4,2) NOT NULL DEFAULT 0.00,
  `tanggal_gadai` DATE NOT NULL,
  `jatuh_tempo` DATE NOT NULL,
  `perpanjangan_ke` TINYINT(3) UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('aktif','lunas','lelang') NOT NULL DEFAULT 'aktif',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_gadai_no_sbg` (`no_sbg`),
  KEY `idx_gadai_status` (`status`, `jatuh_tempo`),
  CONSTRAINT `fk_gadai_nasabah` FOREIGN KEY (`nasabah_id`) REFERENCES `nasabah` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_gadai_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_gadai_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `gadai_id` INT(11) UNSIGNED NOT NULL,
  `user_id` INT(11) UNSIGNED NULL,
  `jenis` ENUM('perpanjang','tebus') NOT NULL,
  `lama_hari` INT(11) NOT NULL DEFAULT 0,
  `periode` INT(11) NOT NULL DEFAULT 1,
  `sewa_modal` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `pokok_dibayar` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `total_bayar` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `jumlah_bayar` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `kembalian` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_transaksi_kode` (`kode`),
  CONSTRAINT `fk_transaksi_gadai` FOREIGN KEY (`gadai_id`) REFERENCES `gadai` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `lelang` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `gadai_id` INT(11) UNSIGNED NOT NULL,
  `user_id` INT(11) UNSIGNED NULL,
  `pembeli` VARCHAR(100) NOT NULL,
  `harga_jual` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `kewajiban` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `kelebihan` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `tanggal_lelang` DATE NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lelang_gadai` (`gadai_id`),
  CONSTRAINT `fk_lelang_gadai` FOREIGN KEY (`gadai_id`) REFERENCES `gadai` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_lelang_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Data awal
-- ------------------------------------------------------------
INSERT INTO `users` (`id`,`username`,`email`,`password`,`role`,`created_at`,`updated_at`) VALUES
(1,'admin','admin@sinarpapua.test','$2y$10$7hbQm1ou9DCMst80Oyq74ebXpn8Lgd6qvkHs9s6l.n0YLRlMrofY2','admin',NOW(),NOW()),
(2,'kasir','kasir@sinarpapua.test','$2y$10$7hbQm1ou9DCMst80Oyq74ebXpn8Lgd6qvkHs9s6l.n0YLRlMrofY2','kasir',NOW(),NOW()),
(3,'owner','owner@sinarpapua.test','$2y$10$7hbQm1ou9DCMst80Oyq74ebXpn8Lgd6qvkHs9s6l.n0YLRlMrofY2','owner',NOW(),NOW());

INSERT INTO `nasabah` (`id`,`nik`,`nama`,`telepon`,`alamat`,`created_at`,`updated_at`) VALUES
(1,'9171010101900001','Andi Pratama','081311110001','Jl. Raya Abepura No. 12, Jayapura',NOW(),NOW()),
(2,'9171010202910002','Siti Rahma','081311110002','Jl. Percetakan No. 5, Jayapura',NOW(),NOW()),
(3,'9171010303920003','Yohanes Wally','081311110003','Jl. Sentani Kota No. 21, Jayapura',NOW(),NOW()),
(4,'9171010404930004','Maria Kogoya','081311110004','Jl. Waena Indah No. 7, Jayapura',NOW(),NOW()),
(5,'9171010505940005','Budi Hartono','081311110005','Perumahan Kotaraja Blok C-9, Jayapura',NOW(),NOW()),
(6,'9171010606950006','Dewi Lestari','081311110006','Jl. Ahmad Yani No. 30, Jayapura',NOW(),NOW());

INSERT INTO `kategori` (`id`,`kode`,`nama`,`ltv_persen`,`tarif_persen`,`created_at`,`updated_at`) VALUES
(1,'EMS','Emas dan Perhiasan',90.00,1.15,NOW(),NOW()),
(2,'ELK','Elektronik',70.00,1.25,NOW(),NOW()),
(3,'KND','Kendaraan Bermotor',75.00,1.10,NOW(),NOW()),
(4,'LNN','Barang Lainnya',60.00,1.40,NOW(),NOW());

INSERT INTO `gadai` (`id`,`no_sbg`,`nasabah_id`,`kategori_id`,`user_id`,`nama_barang`,`keterangan`,`taksiran`,`pinjaman`,`tarif_persen`,`tanggal_gadai`,`jatuh_tempo`,`perpanjangan_ke`,`status`,`created_at`,`updated_at`) VALUES
(1,CONCAT('SBG-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '01'),1,1,2,'Cincin Emas 22K','Berat 8 gram, kondisi baik',6400000,5000000,1.15,DATE_SUB(CURDATE(), INTERVAL 40 DAY),DATE_ADD(CURDATE(), INTERVAL 80 DAY),0,'aktif',NOW(),NOW()),
(2,CONCAT('SBG-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '02'),2,2,2,'Laptop ASUS VivoBook 14','Lengkap dengan charger',5500000,3500000,1.25,DATE_SUB(CURDATE(), INTERVAL 130 DAY),DATE_SUB(CURDATE(), INTERVAL 10 DAY),0,'aktif',NOW(),NOW()),
(3,CONCAT('SBG-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '03'),3,3,2,'Honda Vario 125 (BPKB)','Tahun 2019, plat PA',12000000,8000000,1.10,DATE_SUB(CURDATE(), INTERVAL 20 DAY),DATE_ADD(CURDATE(), INTERVAL 100 DAY),0,'aktif',NOW(),NOW()),
(4,CONCAT('SBG-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '04'),4,1,2,'Kalung Emas 18K','Berat 12 gram',7800000,6000000,1.15,DATE_SUB(CURDATE(), INTERVAL 30 DAY),DATE_ADD(CURDATE(), INTERVAL 90 DAY),1,'aktif',NOW(),NOW()),
(5,CONCAT('SBG-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '05'),5,2,2,'Smartphone Samsung Galaxy A54','Baterai normal',3000000,1800000,1.25,DATE_SUB(CURDATE(), INTERVAL 45 DAY),DATE_ADD(CURDATE(), INTERVAL 75 DAY),0,'lunas',NOW(),NOW()),
(6,CONCAT('SBG-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '06'),6,4,2,'Kamera DSLR Canon 700D','Dengan lensa kit',4000000,2000000,1.40,DATE_SUB(CURDATE(), INTERVAL 150 DAY),DATE_SUB(CURDATE(), INTERVAL 30 DAY),0,'lelang',NOW(),NOW());

INSERT INTO `transaksi` (`id`,`kode`,`gadai_id`,`user_id`,`jenis`,`lama_hari`,`periode`,`sewa_modal`,`pokok_dibayar`,`total_bayar`,`jumlah_bayar`,`kembalian`,`created_at`,`updated_at`) VALUES
(1,CONCAT('TRX-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '01'),4,2,'perpanjang',30,2,138000,0,138000,150000,12000,NOW(),NOW()),
(2,CONCAT('TRX-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'), '02'),5,2,'tebus',45,3,67500,1800000,1867500,1900000,32500,NOW(),NOW());

INSERT INTO `lelang` (`id`,`gadai_id`,`user_id`,`pembeli`,`harga_jual`,`kewajiban`,`kelebihan`,`tanggal_lelang`,`created_at`,`updated_at`) VALUES
(1,6,1,'CV Maju Bersama',3100000,2252000,848000,DATE_SUB(CURDATE(), INTERVAL 20 DAY),NOW(),NOW());
