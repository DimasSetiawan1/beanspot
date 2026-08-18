-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Agu 2026 pada 16.46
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
-- Database: `db_beanspot`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id` int(11) NOT NULL,
  `kode_bahan` varchar(20) NOT NULL,
  `nama_bahan` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `stok_minimum` int(11) NOT NULL,
  `lead_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bahan_baku`
--

INSERT INTO `bahan_baku` (`id`, `kode_bahan`, `nama_bahan`, `stok`, `satuan`, `stok_minimum`, `lead_time`) VALUES
(1, 'BB001', 'Biji Kopi Arabica', -81, 'Kg', 10, 3),
(2, 'BB002', 'Fresh Milk', 15, 'Liter', 5, 2),
(3, 'BB003', 'Gula Aren', 10, 'Kg', 5, 3),
(4, 'BB004', 'Cup 16 Oz', 200, 'Pcs', 50, 7),
(10, 'BB005', 'Tutup Cup', 300, 'Pcs', 50, 7),
(11, 'BB006', 'Sedotan Hitam', 500, 'Pcs', 100, 7),
(12, 'BB007', 'Es Batu', 100, 'Kg', 20, 7),
(13, 'BB008', 'Air Mineral', 50, 'Liter', 10, 7),
(14, 'BB009', 'Susu Oat', 15, 'Liter', 5, 2),
(15, 'BB010', 'Susu Almond', 15, 'Liter', 5, 2),
(16, 'BB011', 'Sirup Vanilla', 10, 'Botol', 2, 3),
(17, 'BB012', 'Sirup Hazelnut', 10, 'Botol', 2, 3),
(18, 'BB013', 'Sirup Caramel', 10, 'Botol', 2, 3),
(19, 'BB014', 'Sirup Gula Aren', 10, 'Botol', 2, 3),
(20, 'BB015', 'Chocolate Powder', 15, 'Kg', 5, 5),
(21, 'BB016', 'Matcha Powder', 10, 'Kg', 3, 5),
(22, 'BB017', 'Whipping Cream', 15, 'Liter', 3, 2),
(23, 'BB018', 'Bubuk Taro', 10, 'Kg', 3, 5),
(24, 'BB019', 'Bubuk Red Velvet', 10, 'Kg', 3, 5),
(25, 'BB020', 'Biji Kopi Robusta', 20, 'Kg', 10, 3),
(26, 'BB021', 'Cup 22 Oz', 250, 'Pcs', 50, 7),
(27, 'BB022', 'Tutup Cup 22 Oz', 250, 'Pcs', 50, 7),
(28, 'BB023', 'Gelas Espresso', 100, 'Pcs', 20, 7),
(29, 'BB024', 'Tisu', 200, 'Pack', 30, 7),
(30, 'BB025', 'Sarung Tangan', 100, 'Pcs', 20, 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_rop`
--

CREATE TABLE `hasil_rop` (
  `id` int(11) NOT NULL,
  `id_bahan` int(11) DEFAULT NULL,
  `forecast` decimal(10,2) DEFAULT NULL,
  `lead_time` int(11) DEFAULT NULL,
  `safety_stock` int(11) DEFAULT NULL,
  `reorder_point` decimal(10,2) DEFAULT NULL,
  `stok_minimum` int(11) DEFAULT NULL,
  `nilai_rop` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil_rop`
--

INSERT INTO `hasil_rop` (`id`, `id_bahan`, `forecast`, `lead_time`, `safety_stock`, `reorder_point`, `stok_minimum`, `nilai_rop`, `status`, `tanggal`) VALUES
(1, 1, 56.00, 3, NULL, NULL, 10, 178.00, 'Perlu Pemesanan', '2026-08-03'),
(2, 2, 56.40, 2, NULL, NULL, 5, 117.80, 'Perlu Pemesanan', '2026-08-03'),
(3, 3, 73.60, 3, NULL, NULL, 5, 225.80, 'Perlu Pemesanan', '2026-08-03'),
(4, 4, 113.30, 7, NULL, NULL, 50, 843.10, 'Perlu Pemesanan', '2026-08-03'),
(5, 10, 38.40, 7, NULL, NULL, 50, 318.80, 'Perlu Pemesanan', '2026-08-03'),
(6, 11, 163.00, 7, NULL, NULL, 100, 1241.00, 'Perlu Pemesanan', '2026-08-03'),
(7, 12, 142.00, 7, NULL, NULL, 20, 1014.00, 'Perlu Pemesanan', '2026-08-03'),
(8, 13, 172.00, 7, NULL, NULL, 10, 1214.00, 'Perlu Pemesanan', '2026-08-03'),
(9, 14, 284.30, 2, NULL, NULL, 5, 573.60, 'Perlu Pemesanan', '2026-08-03'),
(10, 15, 242.00, 2, NULL, NULL, 5, 489.00, 'Perlu Pemesanan', '2026-08-03'),
(11, 16, 94.00, 3, NULL, NULL, 2, 284.00, 'Perlu Pemesanan', '2026-08-03'),
(12, 17, 55.60, 3, NULL, NULL, 2, 168.80, 'Perlu Pemesanan', '2026-08-03'),
(13, 18, 25.60, 3, NULL, NULL, 2, 78.80, 'Perlu Pemesanan', '2026-08-03'),
(14, 19, 19.60, 3, NULL, NULL, 2, 60.80, 'Perlu Pemesanan', '2026-08-03'),
(15, 20, 36.00, 5, NULL, NULL, 5, 185.00, 'Perlu Pemesanan', '2026-08-03'),
(16, 21, 13.90, 5, NULL, NULL, 3, 72.50, 'Perlu Pemesanan', '2026-08-03'),
(17, 22, 56.00, 2, NULL, NULL, 3, 115.00, 'Perlu Pemesanan', '2026-08-03'),
(18, 23, 22.60, 5, NULL, NULL, 3, 116.00, 'Perlu Pemesanan', '2026-08-03'),
(19, 24, 0.50, 5, NULL, NULL, 3, 5.50, 'Stok Aman', '2026-08-03'),
(20, 25, 5.00, 3, NULL, NULL, 10, 25.00, 'Perlu Pemesanan', '2026-08-03'),
(21, 26, 0.00, 7, NULL, NULL, 50, 50.00, 'Stok Aman', '2026-08-03'),
(22, 27, 0.00, 7, NULL, NULL, 50, 50.00, 'Stok Aman', '2026-08-03'),
(23, 28, 0.00, 7, NULL, NULL, 20, 20.00, 'Stok Aman', '2026-08-03'),
(24, 29, 0.00, 7, NULL, NULL, 30, 30.00, 'Stok Aman', '2026-08-03'),
(25, 30, 0.00, 7, NULL, NULL, 20, 20.00, 'Stok Aman', '2026-08-03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_topsis`
--

CREATE TABLE `hasil_topsis` (
  `id` int(11) NOT NULL,
  `id_bahan` int(11) DEFAULT NULL,
  `forecast` decimal(10,2) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `stok_minimum` int(11) DEFAULT NULL,
  `lead_time` int(11) DEFAULT NULL,
  `nilai_preferensi` decimal(10,4) DEFAULT NULL,
  `ranking` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil_topsis`
--

INSERT INTO `hasil_topsis` (`id`, `id_bahan`, `forecast`, `stok`, `stok_minimum`, `lead_time`, `nilai_preferensi`, `ranking`, `tanggal`) VALUES
(1, 11, 163.00, 500, 100, 7, 211.2500, 1, '2026-08-03'),
(2, 14, 284.30, 15, 5, 2, 118.7700, 2, '2026-08-03'),
(3, 4, 113.30, 200, 50, 7, 106.3700, 3, '2026-08-03'),
(4, 15, 242.00, 15, 5, 2, 101.8500, 4, '2026-08-03'),
(5, 10, 38.40, 300, 50, 7, 101.4100, 5, '2026-08-03'),
(6, 12, 142.00, 100, 20, 7, 86.8500, 6, '2026-08-03'),
(7, 13, 172.00, 50, 10, 7, 84.3500, 7, '2026-08-03'),
(8, 26, 0.00, 250, 50, 7, 73.5500, 8, '2026-08-03'),
(9, 27, 0.00, 250, 50, 7, 73.5500, 9, '2026-08-03'),
(10, 29, 0.00, 200, 30, 7, 57.0500, 10, '2026-08-03'),
(11, 16, 94.00, 10, 2, 3, 40.9500, 11, '2026-08-03'),
(12, 3, 73.60, 10, 5, 3, 33.3900, 12, '2026-08-03'),
(13, 28, 0.00, 100, 20, 7, 30.0500, 13, '2026-08-03'),
(14, 30, 0.00, 100, 20, 7, 30.0500, 14, '2026-08-03'),
(15, 2, 56.40, 15, 5, 2, 27.6100, 15, '2026-08-03'),
(16, 22, 56.00, 15, 3, 2, 27.0500, 16, '2026-08-03'),
(17, 17, 55.60, 10, 2, 3, 25.5900, 17, '2026-08-03'),
(18, 20, 36.00, 15, 5, 5, 19.9000, 18, '2026-08-03'),
(19, 18, 25.60, 10, 2, 3, 13.5900, 19, '2026-08-03'),
(20, 23, 22.60, 10, 3, 5, 12.8900, 20, '2026-08-03'),
(21, 19, 19.60, 10, 2, 3, 11.1900, 21, '2026-08-03'),
(22, 25, 5.00, 20, 10, 3, 9.4500, 22, '2026-08-03'),
(23, 21, 13.90, 10, 3, 5, 9.4100, 23, '2026-08-03'),
(24, 1, 56.00, -81, 10, 3, 4.6000, 24, '2026-08-03'),
(25, 24, 0.50, 10, 3, 5, 4.0500, 25, '2026-08-03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_wma`
--

CREATE TABLE `hasil_wma` (
  `id` int(11) NOT NULL,
  `id_bahan` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `sep` int(11) DEFAULT 0,
  `okt` int(11) DEFAULT 0,
  `nov` int(11) DEFAULT 0,
  `des` int(11) DEFAULT 0,
  `forecast` double DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil_wma`
--

INSERT INTO `hasil_wma` (`id`, `id_bahan`, `tanggal`, `sep`, `okt`, `nov`, `des`, `forecast`) VALUES
(1, 1, '2026-08-15', 54, 45, 52, 65, 56),
(2, 2, '2026-08-15', 55, 48, 55, 62, 56.4),
(3, 3, '2026-08-15', 92, 60, 68, 80, 73.6),
(4, 4, '2026-08-15', 104, 105, 113, 120, 113.3),
(5, 10, '2026-08-15', 44, 32, 36, 42, 38.4),
(6, 11, '2026-08-15', 245, 136, 147, 168, 163),
(7, 12, '2026-08-15', 206, 117, 128, 149, 142),
(8, 13, '2026-08-15', 245, 146, 157, 178, 172),
(9, 14, '2026-08-15', 410, 232, 263, 295, 284.3),
(10, 15, '2026-08-15', 367, 198, 219, 250, 242),
(11, 16, '2026-08-15', 126, 77, 88, 99, 94),
(12, 17, '2026-08-15', 65, 46, 53, 60, 55.6),
(13, 18, '2026-08-15', 25, 20, 25, 29, 25.6),
(14, 19, '2026-08-15', 19, 16, 19, 22, 19.6),
(15, 20, '2026-08-15', 35, 30, 35, 40, 36),
(16, 21, '2026-08-15', 18, 11, 13, 15, 13.9),
(17, 22, '2026-08-15', 80, 45, 50, 60, 56),
(18, 23, '2026-08-15', 30, 18, 20, 25, 22.6),
(19, 24, '2026-08-15', 5, 0, 0, 0, 0.5),
(20, 25, '2026-08-15', 50, 0, 0, 0, 5),
(21, 26, '2026-08-15', 0, 0, 0, 0, 0),
(22, 27, '2026-08-15', 0, 0, 0, 0, 0),
(23, 28, '2026-08-15', 0, 0, 0, 0, 0),
(24, 29, '2026-08-15', 0, 0, 0, 0, 0),
(25, 30, '2026-08-15', 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria_topsis`
--

CREATE TABLE `kriteria_topsis` (
  `id` int(11) NOT NULL,
  `kode` varchar(5) DEFAULT NULL,
  `nama_kriteria` varchar(100) DEFAULT NULL,
  `bobot` decimal(3,2) DEFAULT NULL,
  `atribut` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kriteria_topsis`
--

INSERT INTO `kriteria_topsis` (`id`, `kode`, `nama_kriteria`, `bobot`, `atribut`) VALUES
(1, 'C1', 'Prediksi WMA', 0.35, 'Benefit'),
(2, 'C2', 'Jumlah Pemakaian', 0.30, 'Benefit'),
(3, 'C3', 'Stok Tersedia', 0.20, 'Cost'),
(4, 'C4', 'Lead Time Supplier', 0.15, 'Cost');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_topsis`
--

CREATE TABLE `nilai_topsis` (
  `id` int(11) NOT NULL,
  `id_bahan` int(11) DEFAULT NULL,
  `c1` decimal(10,2) DEFAULT NULL,
  `c2` decimal(10,2) DEFAULT NULL,
  `c3` decimal(10,2) DEFAULT NULL,
  `c4` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `nilai_topsis`
--

INSERT INTO `nilai_topsis` (`id`, `id_bahan`, `c1`, `c2`, `c3`, `c4`) VALUES
(1, 1, -3.00, -4.00, 3.00, 4.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemakaian`
--

CREATE TABLE `pemakaian` (
  `id` int(11) NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemakaian`
--

INSERT INTO `pemakaian` (`id`, `id_bahan`, `jumlah`, `tanggal`) VALUES
(1, 1, 100, '2026-01-31'),
(2, 1, 120, '2026-02-28'),
(3, 1, 150, '2026-03-31'),
(4, 1, 140, '2026-04-30'),
(5, 1, 160, '2026-05-31'),
(6, 1, 170, '2026-06-30'),
(7, 1, 180, '2026-07-31'),
(8, 1, 190, '2026-08-31'),
(9, 1, 200, '2026-09-30'),
(10, 1, 210, '2026-10-31'),
(11, 1, 220, '2026-11-30'),
(12, 1, 230, '2026-12-31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_pemakaian`
--

CREATE TABLE `transaksi_pemakaian` (
  `id` int(11) NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi_pemakaian`
--

INSERT INTO `transaksi_pemakaian` (`id`, `id_bahan`, `jumlah`, `tanggal`) VALUES
(1, 1, 100, '2026-01-31'),
(2, 1, 18, '2025-09-01'),
(3, 2, 15, '2025-09-01'),
(4, 3, 40, '2025-09-01'),
(5, 4, 12, '2025-09-01'),
(6, 5, 10, '2025-09-01'),
(7, 6, 8, '2025-09-01'),
(8, 7, 7, '2025-09-01'),
(9, 8, 6, '2025-09-01'),
(10, 9, 22, '2025-09-01'),
(11, 10, 18, '2025-09-01'),
(12, 11, 120, '2025-09-01'),
(13, 12, 100, '2025-09-01'),
(14, 13, 120, '2025-09-01'),
(15, 14, 200, '2025-09-01'),
(16, 15, 180, '2025-09-01'),
(17, 16, 60, '2025-09-01'),
(18, 17, 25, '2025-09-01'),
(19, 18, 9, '2025-09-01'),
(20, 19, 6, '2025-09-01'),
(21, 20, 10, '2025-09-01'),
(22, 21, 9, '2025-09-01'),
(23, 22, 40, '2025-09-01'),
(24, 23, 15, '2025-09-01'),
(25, 24, 5, '2025-09-01'),
(26, 25, 50, '2025-09-01'),
(27, 1, 1, '2026-08-02'),
(28, 48, 10, '2026-08-02'),
(29, 1, 18, '2025-09-05'),
(30, 1, 20, '2025-10-08'),
(31, 1, 22, '2025-11-10'),
(32, 1, 25, '2025-12-12'),
(33, 2, 25, '2025-09-05'),
(34, 2, 28, '2025-10-08'),
(35, 2, 30, '2025-11-10'),
(36, 2, 32, '2025-12-12'),
(37, 3, 12, '2025-09-05'),
(38, 3, 15, '2025-10-08'),
(39, 3, 18, '2025-11-10'),
(40, 3, 20, '2025-12-12'),
(41, 4, 80, '2025-09-05'),
(42, 4, 90, '2025-10-08'),
(43, 4, 95, '2025-11-10'),
(44, 4, 100, '2025-12-12'),
(45, 5, 80, '2025-09-05'),
(46, 5, 90, '2025-10-08'),
(47, 5, 95, '2025-11-10'),
(48, 5, 100, '2025-12-12'),
(49, 6, 100, '2025-09-05'),
(50, 6, 110, '2025-10-08'),
(51, 6, 120, '2025-11-10'),
(52, 6, 130, '2025-12-12'),
(53, 7, 30, '2025-09-05'),
(54, 7, 35, '2025-10-08'),
(55, 7, 38, '2025-11-10'),
(56, 7, 40, '2025-12-12'),
(57, 8, 15, '2025-09-05'),
(58, 8, 18, '2025-10-08'),
(59, 8, 20, '2025-11-10'),
(60, 8, 22, '2025-12-12'),
(61, 9, 8, '2025-09-05'),
(62, 9, 10, '2025-10-08'),
(63, 9, 12, '2025-11-10'),
(64, 9, 13, '2025-12-12'),
(65, 10, 8, '2025-09-05'),
(66, 10, 10, '2025-10-08'),
(67, 10, 11, '2025-11-10'),
(68, 10, 12, '2025-12-12'),
(69, 11, 5, '2025-09-05'),
(70, 11, 6, '2025-10-08'),
(71, 11, 7, '2025-11-10'),
(72, 11, 8, '2025-12-12'),
(73, 12, 6, '2025-09-05'),
(74, 12, 7, '2025-10-08'),
(75, 12, 8, '2025-11-10'),
(76, 12, 9, '2025-12-12'),
(77, 13, 5, '2025-09-05'),
(78, 13, 6, '2025-10-08'),
(79, 13, 7, '2025-11-10'),
(80, 13, 8, '2025-12-12'),
(81, 14, 10, '2025-09-05'),
(82, 14, 12, '2025-10-08'),
(83, 14, 13, '2025-11-10'),
(84, 14, 15, '2025-12-12'),
(85, 15, 7, '2025-09-05'),
(86, 15, 8, '2025-10-08'),
(87, 15, 9, '2025-11-10'),
(88, 15, 10, '2025-12-12'),
(89, 16, 6, '2025-09-05'),
(90, 16, 7, '2025-10-08'),
(91, 16, 8, '2025-11-10'),
(92, 16, 9, '2025-12-12'),
(93, 17, 15, '2025-09-05'),
(94, 17, 16, '2025-10-08'),
(95, 17, 18, '2025-11-10'),
(96, 17, 20, '2025-12-12'),
(97, 18, 7, '2025-09-05'),
(98, 18, 8, '2025-10-08'),
(99, 18, 10, '2025-11-10'),
(100, 18, 11, '2025-12-12'),
(101, 19, 7, '2025-09-05'),
(102, 19, 8, '2025-10-08'),
(103, 19, 9, '2025-11-10'),
(104, 19, 10, '2025-12-12'),
(105, 20, 15, '2025-09-05'),
(106, 20, 18, '2025-10-08'),
(107, 20, 20, '2025-11-10'),
(108, 20, 22, '2025-12-12'),
(109, 1, 18, '2025-09-01'),
(110, 2, 15, '2025-09-01'),
(111, 3, 40, '2025-09-01'),
(112, 4, 12, '2025-09-01'),
(113, 5, 10, '2025-09-01'),
(114, 6, 8, '2025-09-01'),
(115, 7, 7, '2025-09-01'),
(116, 8, 6, '2025-09-01'),
(117, 9, 22, '2025-09-01'),
(118, 10, 18, '2025-09-01'),
(119, 11, 120, '2025-09-01'),
(120, 12, 100, '2025-09-01'),
(121, 13, 120, '2025-09-01'),
(122, 14, 200, '2025-09-01'),
(123, 15, 180, '2025-09-01'),
(124, 16, 60, '2025-09-01'),
(125, 17, 25, '2025-09-01'),
(126, 18, 9, '2025-09-01'),
(127, 19, 6, '2025-09-01'),
(128, 20, 10, '2025-09-01'),
(129, 21, 9, '2025-09-01'),
(130, 22, 40, '2025-09-01'),
(131, 23, 15, '2025-09-01'),
(132, 1, 25, '2025-10-01'),
(133, 2, 20, '2025-10-01'),
(134, 3, 45, '2025-10-01'),
(135, 4, 15, '2025-10-01'),
(136, 5, 12, '2025-10-01'),
(137, 6, 10, '2025-10-01'),
(138, 7, 9, '2025-10-01'),
(139, 8, 8, '2025-10-01'),
(140, 9, 28, '2025-10-01'),
(141, 10, 22, '2025-10-01'),
(142, 11, 130, '2025-10-01'),
(143, 12, 110, '2025-10-01'),
(144, 13, 140, '2025-10-01'),
(145, 14, 220, '2025-10-01'),
(146, 15, 190, '2025-10-01'),
(147, 16, 70, '2025-10-01'),
(148, 17, 30, '2025-10-01'),
(149, 18, 12, '2025-10-01'),
(150, 19, 8, '2025-10-01'),
(151, 20, 12, '2025-10-01'),
(152, 21, 11, '2025-10-01'),
(153, 22, 45, '2025-10-01'),
(154, 23, 18, '2025-10-01'),
(155, 1, 30, '2025-11-01'),
(156, 2, 25, '2025-11-01'),
(157, 3, 50, '2025-11-01'),
(158, 4, 18, '2025-11-01'),
(159, 5, 15, '2025-11-01'),
(160, 6, 12, '2025-11-01'),
(161, 7, 10, '2025-11-01'),
(162, 8, 9, '2025-11-01'),
(163, 9, 35, '2025-11-01'),
(164, 10, 25, '2025-11-01'),
(165, 11, 140, '2025-11-01'),
(166, 12, 120, '2025-11-01'),
(167, 13, 150, '2025-11-01'),
(168, 14, 250, '2025-11-01'),
(169, 15, 210, '2025-11-01'),
(170, 16, 80, '2025-11-01'),
(171, 17, 35, '2025-11-01'),
(172, 18, 15, '2025-11-01'),
(173, 19, 10, '2025-11-01'),
(174, 20, 15, '2025-11-01'),
(175, 21, 13, '2025-11-01'),
(176, 22, 50, '2025-11-01'),
(177, 23, 20, '2025-11-01'),
(178, 1, 40, '2025-12-01'),
(179, 2, 30, '2025-12-01'),
(180, 3, 60, '2025-12-01'),
(181, 4, 20, '2025-12-01'),
(182, 5, 18, '2025-12-01'),
(183, 6, 15, '2025-12-01'),
(184, 7, 12, '2025-12-01'),
(185, 8, 10, '2025-12-01'),
(186, 9, 40, '2025-12-01'),
(187, 10, 30, '2025-12-01'),
(188, 11, 160, '2025-12-01'),
(189, 12, 140, '2025-12-01'),
(190, 13, 170, '2025-12-01'),
(191, 14, 280, '2025-12-01'),
(192, 15, 240, '2025-12-01'),
(193, 16, 90, '2025-12-01'),
(194, 17, 40, '2025-12-01'),
(195, 18, 18, '2025-12-01'),
(196, 19, 12, '2025-12-01'),
(197, 20, 18, '2025-12-01'),
(198, 21, 15, '2025-12-01'),
(199, 22, 60, '2025-12-01'),
(200, 23, 25, '2025-12-01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_pemesanan`
--

CREATE TABLE `transaksi_pemesanan` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `pengaju` varchar(100) DEFAULT NULL,
  `status` enum('Menunggu','Disetujui') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi_pemesanan`
--

INSERT INTO `transaksi_pemesanan` (`id`, `tanggal`, `id_bahan`, `jumlah`, `keterangan`, `pengaju`, `status`) VALUES
(1, '2026-08-16', 13, 2, 'air rte habis', 'Riky', 'Menunggu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('crew','cos') NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`, `level`, `status`) VALUES
(1, 'Riky', 'crew', '123', 'crew', 'aktif'),
(2, 'Assypa', 'Cos', '123', 'cos', 'aktif');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hasil_rop`
--
ALTER TABLE `hasil_rop`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hasil_topsis`
--
ALTER TABLE `hasil_topsis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hasil_wma`
--
ALTER TABLE `hasil_wma`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kriteria_topsis`
--
ALTER TABLE `kriteria_topsis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `nilai_topsis`
--
ALTER TABLE `nilai_topsis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pemakaian`
--
ALTER TABLE `pemakaian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_bahan` (`id_bahan`);

--
-- Indeks untuk tabel `transaksi_pemakaian`
--
ALTER TABLE `transaksi_pemakaian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi_pemesanan`
--
ALTER TABLE `transaksi_pemesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT untuk tabel `hasil_rop`
--
ALTER TABLE `hasil_rop`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `hasil_topsis`
--
ALTER TABLE `hasil_topsis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `hasil_wma`
--
ALTER TABLE `hasil_wma`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `kriteria_topsis`
--
ALTER TABLE `kriteria_topsis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `nilai_topsis`
--
ALTER TABLE `nilai_topsis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pemakaian`
--
ALTER TABLE `pemakaian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `transaksi_pemakaian`
--
ALTER TABLE `transaksi_pemakaian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;

--
-- AUTO_INCREMENT untuk tabel `transaksi_pemesanan`
--
ALTER TABLE `transaksi_pemesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pemakaian`
--
ALTER TABLE `pemakaian`
  ADD CONSTRAINT `pemakaian_ibfk_1` FOREIGN KEY (`id_bahan`) REFERENCES `bahan_baku` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
