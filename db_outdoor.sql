-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Feb 2026 pada 16.47
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_outdoor`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alat`
--

CREATE TABLE `alat` (
  `id` int(11) NOT NULL,
  `nama_alat` varchar(100) NOT NULL,
  `kategori_id` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `harga_per_hari` decimal(10,2) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alat`
--

INSERT INTO `alat` (`id`, `nama_alat`, `kategori_id`, `stok`, `harga_per_hari`, `deskripsi`, `created_at`) VALUES
(1, 'Tenda Dome 4 Orang', 1, 10, 50000.00, 'Tenda dome kapasitas 4 orang, tahan air dan angin', '2026-02-12 01:18:06'),
(2, 'Tenda Ultralight 2 Orang', 1, 8, 35000.00, 'Tenda ringan untuk hiking, kapasitas 2 orang', '2026-02-12 01:18:06'),
(3, 'Sleeping Bag Winter -10°C', 2, 15, 25000.00, 'Sleeping bag untuk cuaca dingin hingga -10°C', '2026-02-12 01:18:06'),
(4, 'Sleeping Bag Summer', 2, 20, 15000.00, 'Sleeping bag ringan untuk cuaca hangat', '2026-02-12 01:18:06'),
(5, 'Carrier 60L', 3, 11, 35000.00, 'Tas carrier kapasitas 60 liter dengan rain cover', '2026-02-12 01:18:06'),
(6, 'Carrier 40L', 3, 15, 25000.00, 'Tas carrier kapasitas 40 liter untuk day hiking', '2026-02-12 01:18:06'),
(7, 'Kompor Gas Portable', 4, 18, 20000.00, 'Kompor gas portable dengan windshield', '2026-02-12 01:18:06'),
(8, 'Nesting Cookset', 4, 10, 15000.00, 'Set peralatan masak aluminium ringan', '2026-02-12 01:18:06'),
(9, 'Harness Climbing', 5, 8, 30000.00, 'Harness untuk panjat tebing dan via ferrata', '2026-02-12 01:18:06'),
(10, 'Helmet Climbing', 5, 12, 20000.00, 'Helm climbing dengan sertifikasi CE', '2026-02-12 01:18:06'),
(11, 'Sepatu Gunung High Cut', 6, 6, 40000.00, 'Sepatu gunung waterproof high cut', '2026-02-12 01:18:06'),
(12, 'Sepatu Hiking Low Cut', 6, 10, 30000.00, 'Sepatu hiking breathable low cut', '2026-02-12 01:18:06'),
(13, 'Jaket Hardshell', 7, 8, 45000.00, 'Jaket tahan air dan angin untuk kondisi ekstrem', '2026-02-12 01:18:06'),
(14, 'Jaket Softshell', 7, 12, 35000.00, 'Jaket windproof dan water resistant', '2026-02-12 01:18:06'),
(15, 'GPS Handheld', 8, 5, 25000.00, 'GPS handheld dengan peta topografi', '2026-02-12 01:18:06'),
(16, 'Kompas Silva', 8, 15, 10000.00, 'Kompas orienteering Silva dengan mirror', '2026-02-12 01:18:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`) VALUES
(1, 'Tenda', '2026-02-12 01:18:06'),
(2, 'Sleeping Bag', '2026-02-12 01:18:06'),
(3, 'Backpack', '2026-02-12 01:18:06'),
(4, 'Peralatan Masak', '2026-02-12 01:18:06'),
(5, 'Perlengkapan Climbing', '2026-02-12 01:18:06'),
(6, 'Sepatu Gunung', '2026-02-12 01:18:06'),
(7, 'Jaket Outdoor', '2026-02-12 01:18:06'),
(8, 'Peralatan Navigasi', '2026-02-12 01:18:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `aktivitas` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tabel_terkait` varchar(100) DEFAULT NULL,
  `id_terkait` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `aktivitas`, `deskripsi`, `tabel_terkait`, `id_terkait`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, 'TEST', 'Testing log activities system', 'test_table', 1, '127.0.0.1', 'Unknown', '2026-02-12 05:23:31'),
(2, 1, 'VIEW', 'Melihat halaman data alat', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-12 05:24:31'),
(3, 1, 'VIEW', 'Melihat halaman data alat', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-12 05:25:28'),
(4, 1, 'VIEW', 'Melihat halaman data alat', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-12 05:26:03'),
(5, 1, 'LOGOUT', 'User Administrator logout dari sistem', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-12 05:34:05'),
(6, 1, 'LOGIN', 'User Administrator berhasil login ke sistem', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-12 05:34:07'),
(7, 1, 'LOGIN', 'User Administrator berhasil login ke sistem', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 07:13:13'),
(8, 1, 'UPDATE', 'Memproses pengembalian ID: 2 - Kondisi: hilang', 'peminjaman', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 07:14:25'),
(9, 1, 'VIEW', 'Melihat halaman data alat', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 07:14:41'),
(10, 1, 'VIEW', 'Melihat halaman data alat', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 07:15:11'),
(11, 1, 'VIEW', 'Melihat halaman data alat', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 07:15:13'),
(12, 1, 'LOGOUT', 'User Administrator logout dari sistem', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 07:15:50'),
(13, 3, 'LOGIN', 'User Peminjam Demo berhasil login ke sistem', 'users', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 07:15:53'),
(14, 1, 'LOGIN', 'User Administrator berhasil login ke sistem', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 08:36:01'),
(15, 1, 'VIEW', 'Melihat halaman data alat', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 08:37:14'),
(16, 1, 'LOGOUT', 'User Administrator logout dari sistem', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 08:39:47'),
(17, 2, 'LOGIN', 'User Petugas Outdoor berhasil login ke sistem', 'users', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 08:39:52'),
(18, 2, 'VIEW', 'Melihat halaman data alat', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 08:40:27'),
(19, 2, 'LOGOUT', 'User Petugas Outdoor logout dari sistem', 'users', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 08:40:36'),
(20, 3, 'LOGIN', 'User Peminjam Demo berhasil login ke sistem', 'users', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 08:40:39'),
(21, 3, 'LOGOUT', 'User Peminjam Demo logout dari sistem', 'users', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:03:20'),
(22, 1, 'LOGIN', 'User Administrator berhasil login ke sistem', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:03:24'),
(23, 1, 'UPDATE', 'Menyetujui peminjaman ID: 1 - ', 'peminjaman', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:04:27'),
(24, 1, 'UPDATE', 'Memproses pengembalian ID: 1 - Kondisi: baik', 'peminjaman', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:09:02'),
(25, 1, 'LOGOUT', 'User Administrator logout dari sistem', 'users', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:09:18'),
(26, 2, 'LOGIN', 'User Petugas Outdoor berhasil login ke sistem', 'users', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:09:22'),
(27, 2, 'LOGOUT', 'User Petugas Outdoor logout dari sistem', 'users', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:09:38'),
(28, 3, 'LOGIN', 'User Peminjam Demo berhasil login ke sistem', 'users', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:09:44'),
(29, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:09:57'),
(30, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:10:08'),
(31, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:11:48'),
(32, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:11:57'),
(33, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:12:03'),
(34, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:12:07'),
(35, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:15:40'),
(36, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:15:42'),
(37, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:15:44'),
(38, 3, 'VIEW', 'Melihat detail alat: Sleeping Bag Winter -10°C', 'alat', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:15:47'),
(39, 3, 'VIEW', 'Melihat detail alat: Sleeping Bag Winter -10°C', 'alat', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:18:08'),
(40, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:19:45'),
(41, 3, 'VIEW', 'Melihat detail alat: Kompas Silva', 'alat', 16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:19:48'),
(42, 3, 'VIEW', 'Melihat detail alat: Kompas Silva', 'alat', 16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:20:06'),
(43, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:20:15'),
(44, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:22:57'),
(45, 3, 'VIEW', 'Melihat detail alat: Jaket Hardshell', 'alat', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:23:02'),
(46, 3, 'VIEW', 'Melihat detail alat: Jaket Hardshell', 'alat', 13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:23:42'),
(47, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:35:03'),
(48, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:35:05'),
(49, 3, 'VIEW', 'Melihat detail alat: Jaket Softshell', 'alat', 14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:35:48'),
(50, 3, 'VIEW', 'Melihat detail alat: Jaket Softshell', 'alat', 14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:36:10'),
(51, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:36:22'),
(52, 3, 'VIEW', 'Melihat detail alat: GPS Handheld', 'alat', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:36:25'),
(53, 3, 'VIEW', 'Melihat detail alat: GPS Handheld', 'alat', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:36:38'),
(54, 3, 'LOGOUT', 'User Peminjam Demo logout dari sistem', 'users', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:36:48'),
(55, 3, 'LOGIN', 'User Peminjam Demo berhasil login ke sistem', 'users', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:37:23'),
(56, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:37:37'),
(57, 3, 'VIEW', 'Melihat detail alat: GPS Handheld', 'alat', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:37:39'),
(58, 3, 'VIEW', 'Melihat detail alat: GPS Handheld', 'alat', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:37:51'),
(59, 3, 'VIEW', 'Melihat katalog alat outdoor', 'alat', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:43:30'),
(60, 3, 'VIEW', 'Melihat detail alat: GPS Handheld', 'alat', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:43:32'),
(61, 3, 'VIEW', 'Melihat detail alat: GPS Handheld', 'alat', 15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-02-15 15:43:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `alat_id` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `tanggal_dikembalikan` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','terlambat') DEFAULT 'dipinjam',
  `total_harga` decimal(10,2) DEFAULT NULL,
  `denda` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `validated_by` int(11) DEFAULT NULL,
  `validated_at` timestamp NULL DEFAULT NULL,
  `catatan_validasi` text DEFAULT NULL,
  `catatan_kembali` text DEFAULT NULL,
  `processed_by` int(11) DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `status_validasi` enum('pending','disetujui','ditolak') DEFAULT 'pending',
  `kondisi_kembali` enum('baik','rusak','hilang') DEFAULT NULL,
  `keperluan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','peminjam') DEFAULT 'peminjam',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `last_login`) VALUES
(1, 'Administrator', 'admin@gmail.com', '$2y$10$Sa5VSk4AG5JAxeRb.4Ek..jTKaBil0czcONaWbuZAgPVRVh8En43.', 'admin', '2026-02-12 01:18:06', '2026-02-15 09:03:24'),
(2, 'Petugas Outdoor', 'petugas@gmail.com', '$2y$10$vBExaQPJOwVgetk0bm13Qet7jrrtoi1G13L8paet7WTw0.4ZhFk4q', 'petugas', '2026-02-12 01:18:06', '2026-02-15 09:09:22'),
(3, 'Peminjam Demo', 'peminjam@gmail.com', '$2y$10$2/BNsOAn8HRr9rXxNoB0nO9FDYAGXiPMUxjflw2tFEQS9tvbUxhU6', 'peminjam', '2026-02-12 01:18:06', '2026-02-15 09:37:23');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_aktivitas` (`user_id`,`created_at`),
  ADD KEY `idx_tabel_terkait` (`tabel_terkait`,`id_terkait`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `alat_id` (`alat_id`),
  ADD KEY `idx_validated_by` (`validated_by`),
  ADD KEY `idx_processed_by` (`processed_by`),
  ADD KEY `idx_status_validasi` (`status_validasi`),
  ADD KEY `idx_user_status` (`user_id`,`status_validasi`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alat`
--
ALTER TABLE `alat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `alat`
--
ALTER TABLE `alat`
  ADD CONSTRAINT `alat_ibfk_1` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `fk_processed_by` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`alat_id`) REFERENCES `alat` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
