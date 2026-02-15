-- Update untuk menambahkan fitur transaksi dan denda
-- Jalankan query ini setelah import db_outdoor.sql

-- Tambah tabel transaksi pembayaran
CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `peminjaman_id` int(11) NOT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL,
  `metode_pembayaran` enum('tunai','transfer','e-wallet') DEFAULT 'tunai',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status_pembayaran` enum('pending','lunas','sebagian') DEFAULT 'pending',
  `tanggal_bayar` timestamp NOT NULL DEFAULT current_timestamp(),
  `diproses_oleh` int(11) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `peminjaman_id` (`peminjaman_id`),
  KEY `diproses_oleh` (`diproses_oleh`),
  CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`diproses_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tambah kolom untuk sistem denda dan pembayaran di tabel peminjaman
ALTER TABLE `peminjaman` 
ADD COLUMN IF NOT EXISTS `denda_per_hari` decimal(10,2) DEFAULT 10000.00 AFTER `denda`,
ADD COLUMN IF NOT EXISTS `total_denda` decimal(10,2) DEFAULT 0.00 AFTER `denda_per_hari`,
ADD COLUMN IF NOT EXISTS `total_bayar` decimal(10,2) DEFAULT 0.00 AFTER `total_denda`,
ADD COLUMN IF NOT EXISTS `sisa_bayar` decimal(10,2) DEFAULT 0.00 AFTER `total_bayar`,
ADD COLUMN IF NOT EXISTS `status_pembayaran` enum('belum_bayar','dp','lunas') DEFAULT 'belum_bayar' AFTER `sisa_bayar`;

-- Update data yang sudah ada
UPDATE `peminjaman` SET `sisa_bayar` = `total_harga` WHERE `sisa_bayar` = 0;

-- Tambah tabel notifikasi
CREATE TABLE IF NOT EXISTS `notifikasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `tipe` enum('info','warning','danger','success') DEFAULT 'info',
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `is_read` (`is_read`),
  CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tambah tabel rating dan review
CREATE TABLE IF NOT EXISTS `review` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `peminjaman_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `alat_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL CHECK (`rating` >= 1 AND `rating` <= 5),
  `komentar` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `peminjaman_id` (`peminjaman_id`),
  KEY `user_id` (`user_id`),
  KEY `alat_id` (`alat_id`),
  CONSTRAINT `review_ibfk_1` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE CASCADE,
  CONSTRAINT `review_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `review_ibfk_3` FOREIGN KEY (`alat_id`) REFERENCES `alat` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tambah kolom rating di tabel alat
ALTER TABLE `alat` 
ADD COLUMN IF NOT EXISTS `rating_avg` decimal(2,1) DEFAULT 0.0 AFTER `deskripsi`,
ADD COLUMN IF NOT EXISTS `total_review` int(11) DEFAULT 0 AFTER `rating_avg`;
