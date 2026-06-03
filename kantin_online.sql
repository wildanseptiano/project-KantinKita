-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Jun 2026 pada 11.56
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
-- Database: `kantin_online`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int(11) NOT NULL,
  `id_pesanan` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `status_kantin` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_produk`, `jumlah`, `subtotal`, `harga`, `status_kantin`) VALUES
(4, 4, 32, 1, NULL, 5000, 'pending'),
(5, 4, 21, 1, NULL, 6000, 'pending'),
(6, 4, 37, 1, NULL, 5000, 'pending'),
(7, 4, 42, 1, NULL, 3000, 'pending'),
(8, 5, 37, 1, NULL, 5000, 'pending'),
(9, 6, 27, 1, NULL, 5000, 'pending'),
(10, 6, 26, 1, NULL, 5000, 'pending'),
(11, 6, 25, 1, NULL, 5000, 'pending'),
(12, 6, 28, 1, NULL, 5000, 'pending'),
(13, 6, 29, 1, NULL, 5000, 'pending'),
(14, 6, 30, 1, NULL, 5000, 'pending'),
(15, 7, 21, 18, NULL, 6000, 'pending'),
(16, 8, 44, 1, NULL, 8000, 'pending'),
(17, 8, 45, 1, NULL, 6000, 'pending'),
(18, 8, 46, 1, NULL, 6000, 'pending'),
(19, 9, 44, 1, NULL, 8000, 'pending'),
(20, 9, 45, 1, NULL, 6000, 'pending'),
(21, 10, 21, 3, NULL, 6000, 'pending'),
(22, 10, 37, 1, NULL, 5000, 'pending'),
(23, 10, 42, 1, NULL, 3000, 'pending'),
(24, 11, 21, 1, NULL, 6000, 'pending'),
(25, 11, 37, 1, NULL, 5000, 'pending'),
(26, 11, 42, 1, NULL, 3000, 'pending'),
(27, 12, 21, 7, NULL, 6000, 'pending'),
(28, 13, 21, 8, NULL, 6000, 'pending'),
(29, 14, 21, 1, NULL, 6000, 'pending'),
(30, 14, 37, 1, NULL, 5000, 'pending'),
(31, 14, 42, 1, NULL, 3000, 'pending'),
(32, 14, 22, 5, NULL, 5000, 'pending'),
(33, 14, 23, 1, NULL, 5000, 'pending'),
(34, 14, 24, 1, NULL, 5000, 'pending'),
(35, 14, 25, 1, NULL, 5000, 'pending'),
(36, 14, 26, 1, NULL, 5000, 'pending'),
(37, 14, 27, 1, NULL, 5000, 'pending'),
(38, 15, 42, 1, NULL, 3000, 'pending'),
(39, 15, 37, 1, NULL, 5000, 'pending'),
(40, 15, 21, 1, NULL, 6000, 'pending'),
(41, 15, 22, 1, NULL, 5000, 'pending'),
(42, 15, 23, 1, NULL, 5000, 'pending'),
(43, 15, 24, 1, NULL, 5000, 'pending'),
(44, 17, 21, 1, NULL, 6000, 'pending'),
(45, 18, 21, 1, NULL, 6000, 'pending'),
(46, 18, 37, 1, NULL, 5000, 'pending'),
(47, 18, 42, 1, NULL, 3000, 'pending'),
(48, 18, 22, 1, NULL, 5000, 'pending'),
(49, 19, 23, 1, NULL, 5000, 'pending'),
(50, 19, 24, 1, NULL, 5000, 'pending'),
(51, 19, 26, 1, NULL, 5000, 'pending'),
(52, 20, 37, 1, NULL, 5000, 'pending'),
(53, 20, 21, 1, NULL, 6000, 'pending'),
(54, 20, 42, 1, NULL, 3000, 'pending'),
(55, 21, 37, 1, NULL, 5000, 'pending'),
(56, 21, 21, 1, NULL, 6000, 'pending'),
(57, 22, 23, 1, NULL, 5000, 'pending'),
(58, 22, 22, 1, NULL, 5000, 'pending'),
(59, 22, 24, 1, NULL, 5000, 'pending'),
(60, 23, 52, 1, NULL, 5000, 'pending'),
(61, 23, 47, 1, NULL, 7000, 'pending'),
(62, 23, 53, 1, NULL, 2500, 'pending'),
(63, 25, 39, 1, NULL, 10000, 'pending'),
(64, 25, 26, 1, NULL, 5000, 'pending'),
(65, 25, 37, 1, NULL, 5000, 'pending'),
(66, 26, 37, 1, NULL, 5000, 'pending'),
(67, 26, 24, 1, NULL, 5000, 'pending'),
(68, 26, 38, 1, NULL, 10000, 'pending'),
(69, 27, 39, 6, NULL, 10000, 'pending'),
(70, 28, 26, 1, NULL, 5000, 'pending'),
(71, 28, 21, 1, NULL, 6000, 'pending'),
(72, 28, 52, 1, NULL, 5000, 'pending'),
(73, 28, 28, 2, NULL, 5000, 'pending'),
(74, 28, 24, 1, NULL, 5000, 'pending'),
(75, 28, 37, 1, NULL, 5000, 'pending'),
(76, 28, 45, 1, NULL, 6000, 'pending'),
(77, 28, 54, 1, NULL, 1000, 'pending'),
(78, 28, 55, 1, NULL, 1000, 'pending'),
(79, 28, 48, 2, NULL, 3000, 'pending'),
(80, 28, 58, 1, NULL, 5000, 'pending'),
(81, 29, 21, 1, NULL, 6000, 'pending'),
(82, 29, 26, 1, NULL, 5000, 'pending'),
(83, 29, 39, 1, NULL, 10000, 'pending'),
(84, 29, 53, 1, NULL, 2500, 'pending'),
(85, 29, 47, 1, NULL, 7000, 'pending'),
(86, 29, 52, 1, NULL, 5000, 'pending'),
(87, 30, 25, 1, NULL, 5000, 'pending'),
(88, 30, 38, 1, NULL, 10000, 'pending'),
(89, 30, 53, 1, NULL, 2500, 'pending'),
(90, 30, 52, 1, NULL, 5000, 'pending'),
(91, 31, 33, 1, NULL, 5000, 'pending'),
(92, 31, 32, 1, NULL, 5000, 'pending'),
(93, 31, 34, 1, NULL, 5000, 'pending'),
(94, 31, 45, 1, NULL, 6000, 'pending'),
(95, 31, 46, 1, NULL, 6000, 'pending'),
(96, 31, 44, 1, NULL, 8000, 'pending'),
(97, 31, 48, 1, NULL, 3000, 'pending'),
(98, 32, 22, 1, NULL, 5000, 'pending'),
(99, 32, 23, 1, NULL, 5000, 'pending'),
(100, 32, 27, 1, NULL, 5000, 'pending'),
(101, 32, 44, 1, NULL, 8000, 'pending'),
(102, 32, 45, 1, NULL, 6000, 'pending'),
(103, 32, 46, 1, NULL, 6000, 'pending'),
(104, 33, 21, 1, NULL, 6000, 'pending'),
(105, 33, 26, 1, NULL, 5000, 'pending'),
(106, 33, 38, 1, NULL, 10000, 'pending'),
(107, 33, 45, 1, NULL, 6000, 'pending'),
(108, 33, 58, 1, NULL, 5000, 'pending'),
(109, 33, 59, 1, NULL, 2000, 'pending'),
(110, 34, 38, 1, NULL, 10000, 'pending'),
(111, 34, 24, 1, NULL, 5000, 'pending'),
(112, 34, 54, 1, NULL, 1000, 'pending'),
(113, 34, 67, 1, NULL, 6000, 'pending'),
(114, 35, 21, 1, NULL, 6000, 'pending'),
(115, 35, 26, 1, NULL, 5000, 'pending'),
(116, 35, 39, 2, NULL, 10000, 'pending'),
(117, 35, 22, 2, NULL, 5000, 'pending'),
(118, 35, 23, 1, NULL, 5000, 'pending'),
(119, 35, 27, 1, NULL, 5000, 'pending'),
(120, 35, 25, 1, NULL, 5000, 'pending'),
(121, 35, 38, 2, NULL, 10000, 'pending'),
(122, 35, 24, 1, NULL, 5000, 'pending'),
(123, 35, 42, 2, NULL, 3000, 'pending'),
(124, 35, 37, 1, NULL, 5000, 'pending'),
(125, 35, 28, 2, NULL, 5000, 'pending'),
(126, 35, 29, 1, NULL, 5000, 'pending'),
(127, 35, 30, 1, NULL, 5000, 'pending'),
(128, 35, 31, 1, NULL, 5000, 'pending'),
(129, 35, 34, 1, NULL, 5000, 'pending'),
(130, 35, 33, 1, NULL, 5000, 'pending'),
(131, 35, 32, 1, NULL, 5000, 'pending'),
(132, 35, 35, 1, NULL, 5000, 'pending'),
(133, 35, 36, 1, NULL, 5000, 'pending'),
(134, 35, 40, 1, NULL, 8000, 'pending'),
(135, 35, 50, 1, NULL, 5000, 'pending'),
(136, 35, 43, 1, NULL, 8000, 'pending'),
(137, 35, 41, 1, NULL, 1000, 'pending'),
(138, 35, 51, 1, NULL, 1000, 'pending'),
(139, 36, 53, 2, NULL, 2500, 'pending'),
(140, 36, 47, 1, NULL, 7000, 'pending'),
(141, 36, 52, 1, NULL, 5000, 'pending'),
(142, 36, 44, 1, NULL, 8000, 'pending'),
(143, 36, 45, 1, NULL, 6000, 'pending'),
(144, 36, 46, 1, NULL, 6000, 'pending'),
(145, 36, 48, 1, NULL, 3000, 'pending'),
(146, 36, 54, 1, NULL, 1000, 'pending'),
(147, 36, 55, 1, NULL, 1000, 'pending'),
(148, 36, 59, 1, NULL, 2000, 'pending'),
(149, 36, 63, 1, NULL, 2000, 'pending'),
(150, 36, 67, 1, NULL, 6000, 'pending'),
(151, 36, 71, 1, NULL, 5000, 'pending'),
(152, 36, 81, 1, NULL, 1000, 'pending'),
(153, 36, 80, 1, NULL, 2000, 'pending'),
(154, 36, 82, 1, NULL, 2000, 'pending'),
(155, 36, 77, 1, NULL, 5000, 'pending'),
(156, 36, 79, 1, NULL, 2000, 'pending'),
(157, 36, 78, 1, NULL, 2000, 'pending'),
(158, 37, 21, 1, NULL, 6000, 'pending'),
(159, 37, 26, 1, NULL, 5000, 'pending'),
(160, 37, 39, 1, NULL, 10000, 'pending'),
(161, 37, 27, 1, NULL, 5000, 'pending'),
(162, 37, 23, 1, NULL, 5000, 'pending'),
(163, 37, 22, 1, NULL, 5000, 'pending'),
(164, 37, 25, 1, NULL, 5000, 'pending'),
(165, 37, 38, 1, NULL, 10000, 'pending'),
(166, 37, 24, 1, NULL, 5000, 'pending'),
(167, 37, 28, 1, NULL, 5000, 'pending'),
(168, 37, 37, 1, NULL, 5000, 'pending'),
(169, 37, 42, 1, NULL, 3000, 'pending'),
(170, 37, 29, 1, NULL, 5000, 'pending'),
(171, 37, 30, 1, NULL, 5000, 'pending'),
(172, 37, 31, 1, NULL, 5000, 'pending'),
(173, 37, 53, 1, NULL, 2500, 'pending'),
(174, 37, 47, 1, NULL, 7000, 'pending'),
(175, 37, 52, 1, NULL, 5000, 'pending'),
(176, 37, 46, 1, NULL, 6000, 'pending'),
(177, 37, 45, 1, NULL, 6000, 'pending'),
(178, 37, 44, 1, NULL, 8000, 'pending'),
(179, 38, 21, 2, NULL, 6000, 'pending'),
(180, 38, 26, 2, NULL, 5000, 'pending'),
(181, 38, 39, 2, NULL, 10000, 'pending'),
(182, 38, 22, 2, NULL, 5000, 'pending'),
(183, 38, 23, 2, NULL, 5000, 'pending'),
(184, 38, 27, 2, NULL, 5000, 'pending'),
(185, 39, 53, 1, NULL, 2500, 'pending'),
(186, 39, 47, 1, NULL, 7000, 'pending'),
(187, 39, 52, 1, NULL, 5000, 'pending'),
(188, 39, 46, 1, NULL, 6000, 'pending'),
(189, 39, 45, 1, NULL, 6000, 'pending'),
(190, 39, 44, 1, NULL, 8000, 'pending'),
(191, 39, 48, 1, NULL, 3000, 'pending'),
(192, 39, 54, 1, NULL, 1000, 'pending'),
(193, 39, 55, 1, NULL, 1000, 'pending'),
(194, 39, 59, 1, NULL, 2000, 'pending'),
(195, 39, 58, 1, NULL, 5000, 'pending'),
(196, 39, 56, 1, NULL, 1000, 'pending'),
(197, 40, 26, 1, NULL, 5000, 'pending'),
(198, 40, 39, 1, NULL, 10000, 'pending'),
(199, 40, 22, 1, NULL, 5000, 'pending'),
(200, 40, 25, 1, NULL, 5000, 'pending'),
(201, 40, 27, 1, NULL, 5000, 'pending'),
(202, 40, 23, 1, NULL, 5000, 'pending'),
(203, 41, 53, 1, NULL, 2500, 'pending'),
(204, 41, 47, 1, NULL, 7000, 'pending'),
(205, 41, 52, 1, NULL, 5000, 'pending'),
(206, 41, 44, 1, NULL, 8000, 'pending'),
(207, 41, 45, 1, NULL, 6000, 'pending'),
(208, 41, 46, 1, NULL, 6000, 'pending'),
(209, 42, 26, 1, NULL, 5000, 'pending'),
(210, 42, 39, 1, NULL, 10000, 'pending'),
(211, 42, 22, 1, NULL, 5000, 'pending'),
(212, 42, 23, 1, NULL, 5000, 'pending'),
(213, 42, 27, 1, NULL, 5000, 'pending'),
(214, 42, 25, 1, NULL, 5000, 'pending'),
(215, 42, 42, 1, NULL, 3000, 'pending'),
(216, 42, 24, 1, NULL, 5000, 'pending'),
(217, 42, 38, 1, NULL, 10000, 'pending'),
(218, 43, 53, 1, NULL, 2500, 'pending'),
(219, 43, 47, 1, NULL, 7000, 'pending'),
(220, 43, 52, 1, NULL, 5000, 'pending'),
(221, 43, 46, 1, NULL, 6000, 'pending'),
(222, 43, 45, 1, NULL, 6000, 'pending'),
(223, 43, 44, 1, NULL, 8000, 'pending'),
(224, 44, 26, 1, NULL, 5000, 'pending'),
(225, 44, 39, 1, NULL, 10000, 'pending'),
(226, 44, 22, 1, NULL, 5000, 'pending'),
(227, 44, 23, 1, NULL, 5000, 'pending'),
(228, 44, 27, 1, NULL, 5000, 'pending'),
(229, 44, 25, 1, NULL, 5000, 'pending'),
(230, 44, 53, 1, NULL, 2500, 'pending'),
(231, 44, 47, 1, NULL, 7000, 'pending'),
(232, 44, 52, 1, NULL, 5000, 'pending'),
(233, 44, 44, 1, NULL, 8000, 'pending'),
(234, 44, 45, 1, NULL, 6000, 'pending'),
(235, 44, 46, 1, NULL, 6000, 'pending'),
(236, 45, 26, 1, NULL, 5000, 'pending'),
(237, 45, 53, 1, NULL, 2500, 'pending'),
(238, 46, 26, 1, NULL, 5000, 'pending'),
(239, 46, 22, 1, NULL, 5000, 'pending'),
(240, 46, 40, 1, NULL, 8000, 'pending'),
(241, 46, 50, 1, NULL, 5000, 'pending'),
(242, 47, 27, 2, NULL, 5000, 'pending'),
(243, 47, 25, 1, NULL, 5000, 'pending'),
(244, 47, 38, 1, NULL, 10000, 'pending'),
(245, 47, 22, 1, NULL, 5000, 'pending'),
(246, 47, 23, 1, NULL, 5000, 'pending'),
(247, 47, 39, 1, NULL, 10000, 'pending'),
(248, 47, 28, 1, NULL, 5000, 'pending'),
(249, 48, 47, 1, NULL, 7000, 'pending'),
(250, 48, 53, 1, NULL, 2500, 'pending'),
(251, 48, 21, 1, NULL, 7000, 'pending'),
(252, 48, 26, 1, NULL, 5000, 'pending'),
(253, 48, 22, 1, NULL, 5000, 'pending'),
(254, 49, 22, 1, NULL, 5000, 'pending'),
(255, 49, 23, 1, NULL, 5000, 'pending'),
(256, 49, 26, 1, NULL, 5000, 'pending'),
(257, 49, 38, 1, NULL, 10000, 'pending'),
(258, 49, 29, 1, NULL, 5000, 'pending'),
(259, 51, 101, 1, NULL, 7000, 'pending'),
(260, 51, 102, 1, NULL, 8000, 'pending'),
(261, 51, 103, 1, NULL, 5000, 'pending'),
(262, 51, 104, 1, NULL, 3000, 'pending'),
(263, 51, 105, 1, NULL, 3000, 'pending'),
(264, 52, 102, 1, NULL, 8000, 'pending'),
(265, 52, 103, 1, NULL, 5000, 'pending'),
(266, 53, 26, 1, NULL, 5000, 'pending'),
(267, 54, 27, 1, NULL, 5000, 'pending'),
(268, 54, 25, 1, NULL, 5000, 'pending'),
(269, 54, 38, 1, NULL, 10000, 'pending'),
(270, 55, 23, 1, NULL, 5000, 'pending'),
(271, 55, 22, 1, NULL, 5000, 'pending'),
(272, 55, 26, 1, NULL, 5000, 'pending'),
(273, 55, 106, 1, NULL, 6000, 'pending'),
(274, 55, 133, 1, NULL, 8000, 'pending'),
(275, 55, 134, 1, NULL, 7000, 'pending'),
(276, 56, 133, 1, NULL, 8000, 'pending'),
(277, 56, 134, 1, NULL, 7000, 'pending'),
(278, 56, 53, 2, NULL, 2500, 'pending'),
(279, 57, 26, 1, NULL, 5000, 'selesai'),
(280, 57, 22, 1, NULL, 5000, 'selesai'),
(281, 57, 23, 6, NULL, 5000, 'selesai'),
(282, 57, 106, 1, NULL, 6000, 'selesai'),
(283, 57, 133, 1, NULL, 8000, 'selesai'),
(284, 57, 134, 1, NULL, 7000, 'selesai'),
(285, 58, 22, 13, NULL, 5000, 'selesai'),
(286, 58, 133, 12, NULL, 8000, 'selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kantin`
--

CREATE TABLE `kantin` (
  `id_kantin` int(11) NOT NULL,
  `nama_kantin` varchar(100) NOT NULL,
  `status` enum('buka','tutup') DEFAULT 'buka',
  `id_penjual` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kantin`
--

INSERT INTO `kantin` (`id_kantin`, `nama_kantin`, `status`, `id_penjual`) VALUES
(11, 'Kantin Ceria', 'buka', 17),
(12, 'Kantin Mardika', 'buka', 18),
(18, 'Kantin Pak Sahudi', 'buka', 27),
(19, 'Kantin Bu Kom', 'buka', 28),
(20, 'Kantin Erna', 'buka', 29),
(21, 'Kantin Pak Angga', 'buka', 30),
(22, 'Kantin Pak Sukamto', 'buka', 31),
(23, 'Kantin Pak Basuni', 'buka', 32),
(24, 'Kantin Pak Fajar', 'buka', 33),
(25, 'Kantin Bu Dian', 'buka', 34);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT 1,
  `harga` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keranjang`
--

INSERT INTO `keranjang` (`id_keranjang`, `id_user`, `id_produk`, `jumlah`, `harga`, `total`, `created_at`) VALUES
(29, 23, 21, 1, NULL, NULL, '2026-05-20 03:56:24'),
(30, 23, 42, 1, NULL, NULL, '2026-05-20 03:56:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(11) NOT NULL,
  `id_user` varchar(50) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `jenis` enum('pesanan_selesai','pesanan_baru','rating') DEFAULT 'pesanan_selesai',
  `dibuat_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `dibaca` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `notifikasi`
--

INSERT INTO `notifikasi` (`id_notifikasi`, `id_user`, `id_pesanan`, `pesan`, `jenis`, `dibuat_at`, `dibaca`) VALUES
(1, '12', 11, 'Pesanan #11 (Es Bucin) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:14:48', 1),
(2, '12', 6, 'Pesanan #6 (Es Soria) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:14:53', 1),
(3, '12', 10, 'Pesanan #10 (Es Bucin) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:14:54', 1),
(4, '12', 14, 'Pesanan #14 (Es Bucin) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:14:56', 1),
(5, '12', 13, 'Pesanan #13 (Es Bucin) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:14:57', 1),
(6, '12', 7, 'Pesanan #7 (Es Bucin) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:14:58', 1),
(7, '12', 9, 'Pesanan #9 (Nasi Ayam Geprek) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:21:05', 1),
(8, '12', 8, 'Pesanan #8 (Nasi Ayam Geprek) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:21:07', 1),
(9, '12', 15, 'Pesanan #15 (Air Mineral) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:23:34', 1),
(10, '12', 17, 'Pesanan #17 (Es Bucin) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:25:16', 1),
(11, '12', 18, 'Pesanan #18 (Es Bucin) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 03:26:40', 1),
(12, '12', 19, 'Pesanan #19 (Es LDR) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 04:11:57', 1),
(13, '12', 20, 'Pesanan #20 (Kripset) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 04:14:17', 1),
(14, '12', 19, 'Pesanan #19 (Es LDR) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 04:14:19', 1),
(15, '12', 21, 'Pesanan #21 (Kripset) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 04:23:40', 1),
(16, '12', 22, 'Pesanan #22 (Es LDR) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 05:02:06', 1),
(17, '12', 23, 'Pesanan #23 (Mille Crepes) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 05:05:26', 1),
(18, '25', 26, 'Pesanan #26 (Kripset) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 05:10:52', 1),
(19, '12', 25, 'Pesanan #25 (Nasi Ayam Goreng) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 05:10:54', 1),
(20, '25', 28, 'Pesanan #28 (Es HTS) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 06:21:06', 1),
(21, '25', 27, 'Pesanan #27 (Nasi Ayam Goreng) telah selesai! Silakan ambil di kantin.', 'pesanan_selesai', '2026-05-21 06:21:09', 1),
(22, '12', 35, 'Pesanan #35 telah selesai!', 'pesanan_selesai', '2026-05-21 15:40:14', 1),
(23, '25', 34, 'Pesanan #34 telah selesai!', 'pesanan_selesai', '2026-05-21 15:40:16', 0),
(24, '25', 33, 'Pesanan #33 telah selesai!', 'pesanan_selesai', '2026-05-21 15:40:17', 0),
(25, '25', 32, 'Pesanan #32 telah selesai!', 'pesanan_selesai', '2026-05-21 15:40:18', 0),
(26, '25', 31, 'Pesanan #31 telah selesai!', 'pesanan_selesai', '2026-05-21 15:40:19', 0),
(27, '25', 30, 'Pesanan #30 telah selesai!', 'pesanan_selesai', '2026-05-21 15:40:21', 0),
(28, '25', 29, 'Pesanan #29 telah selesai!', 'pesanan_selesai', '2026-05-21 15:40:23', 0),
(29, '12', 36, 'Pesanan #36 telah selesai!', 'pesanan_selesai', '2026-05-21 15:43:36', 1),
(30, '12', 37, 'Pesanan #37 telah selesai!', 'pesanan_selesai', '2026-05-21 16:21:44', 1),
(31, '12', 38, 'Pesanan #38 telah selesai!', 'pesanan_selesai', '2026-05-21 16:27:17', 1),
(32, '12', 39, 'Pesanan #39 telah selesai!', 'pesanan_selesai', '2026-05-21 16:27:34', 1),
(33, '12', 41, 'Pesanan #41 telah selesai!', 'pesanan_selesai', '2026-05-21 16:41:29', 1),
(34, '12', 40, 'Pesanan #40 telah selesai!', 'pesanan_selesai', '2026-05-21 16:49:36', 1),
(35, '12', 42, 'Pesanan #42 telah selesai!', 'pesanan_selesai', '2026-05-21 16:49:40', 1),
(36, '12', 43, 'Pesanan #43 telah selesai!', 'pesanan_selesai', '2026-05-21 16:49:59', 1),
(37, '12', 44, 'Pesanan #44 telah selesai!', 'pesanan_selesai', '2026-05-22 00:55:04', 1),
(38, '12', 45, 'Pesanan #45 telah selesai!', 'pesanan_selesai', '2026-05-22 00:57:05', 1),
(39, '12', 0, 'Password berhasil diubah', 'pesanan_selesai', '2026-05-26 05:29:56', 1),
(40, '12', 48, 'Pesanan #48 telah selesai!', 'pesanan_selesai', '2026-05-28 07:34:01', 1),
(41, '12', 47, 'Pesanan #47 telah selesai!', 'pesanan_selesai', '2026-05-28 07:34:03', 1),
(42, '12', 46, 'Pesanan #46 telah selesai!', 'pesanan_selesai', '2026-05-28 07:34:04', 1),
(43, '12', 51, 'Pesanan #51 telah selesai!', 'pesanan_selesai', '2026-05-29 01:05:37', 1),
(44, '12', 52, 'Pesanan #52 telah selesai!', 'pesanan_selesai', '2026-05-29 01:06:39', 1),
(45, '12', 49, 'Pesanan #49 telah selesai!', 'pesanan_selesai', '2026-05-29 01:58:07', 1),
(46, '12', 53, 'Pesanan #53 telah selesai!', 'pesanan_selesai', '2026-06-02 00:23:58', 1),
(47, '12', 54, 'Pesanan #54 telah selesai!', 'pesanan_selesai', '2026-06-02 00:24:03', 1),
(48, '12', 55, 'Pesanan #55 telah selesai!', 'pesanan_selesai', '2026-06-02 00:24:10', 1),
(49, '12', 56, 'Pesanan #56 telah selesai!', 'pesanan_selesai', '2026-06-02 00:29:29', 1),
(50, '12', 57, 'Pesanan #57 telah selesai!', 'pesanan_selesai', '2026-06-02 00:56:33', 1),
(51, '12', 58, 'Pesanan #58 telah selesai!', 'pesanan_selesai', '2026-06-02 01:05:37', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesan`
--

CREATE TABLE `pesan` (
  `id_pesan` int(11) NOT NULL,
  `pengirim` int(11) DEFAULT NULL,
  `penerima` int(11) DEFAULT NULL,
  `isi_pesan` text DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `catatan` text DEFAULT NULL,
  `tanggal_pesanan` datetime DEFAULT current_timestamp(),
  `status` enum('menunggu','diterima','disiapkan','selesai') DEFAULT 'menunggu',
  `total_harga` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `dilihat_pembeli` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `catatan`, `tanggal_pesanan`, `status`, `total_harga`, `id_user`, `dilihat_pembeli`) VALUES
(1, '1', '2026-05-17 16:16:59', 'selesai', 13000, NULL, 0),
(2, '2', '2026-05-17 16:16:59', 'selesai', 28000, NULL, 0),
(3, '1', '2026-05-20 11:58:22', 'selesai', 19000, 12, 0),
(4, '1', '2026-05-20 12:00:26', 'selesai', 19000, 12, 0),
(5, '1', '2026-05-20 12:00:43', 'selesai', 5000, 12, 0),
(6, '1', '2026-05-20 12:07:45', 'selesai', 30000, 12, 0),
(7, '2', '2026-05-20 12:17:28', 'selesai', 108000, 12, 0),
(8, '2', '2026-05-20 12:19:18', 'selesai', 20000, 12, 0),
(9, '2', '2026-05-20 12:24:10', 'selesai', 14000, 12, 0),
(10, '0', '2026-05-21 08:30:55', 'selesai', 26000, 12, 0),
(11, '0', '2026-05-21 08:52:14', 'selesai', 14000, 12, 0),
(12, '0', '2026-05-21 08:54:28', 'selesai', 42000, 12, 0),
(13, '0', '2026-05-21 08:54:59', 'selesai', 48000, 12, 0),
(14, '0', '2026-05-21 08:56:37', 'selesai', 64000, 12, 0),
(15, '0', '2026-05-21 10:19:39', 'selesai', 29000, 12, 0),
(16, '0', '2026-05-21 10:19:50', 'selesai', 0, 12, 0),
(17, '0', '2026-05-21 10:24:55', 'selesai', 6000, 12, 0),
(18, '0', '2026-05-21 10:26:05', 'selesai', 19000, 12, 0),
(19, '0', '2026-05-21 10:48:04', 'selesai', 15000, 12, 0),
(20, '0', '2026-05-21 11:07:49', 'selesai', 14000, 12, 0),
(21, '0', '2026-05-21 11:21:59', 'selesai', 11000, 12, 0),
(22, '0', '2026-05-21 12:00:50', 'selesai', 15000, 12, 0),
(23, '0', '2026-05-21 12:03:39', 'selesai', 14500, 12, 0),
(24, '0', '2026-05-21 12:04:41', 'selesai', 0, 12, 0),
(25, '2', '2026-05-21 12:06:36', 'selesai', 20000, 12, 0),
(26, '0', '2026-05-21 12:10:14', 'selesai', 20000, 25, 0),
(27, '0', '2026-05-21 12:17:10', 'selesai', 60000, 25, 0),
(28, '0', '2026-05-21 13:16:29', 'selesai', 55000, 25, 0),
(29, '0', '2026-05-21 14:31:04', 'selesai', 35500, 25, 0),
(30, '0', '2026-05-21 16:24:12', 'selesai', 22500, 25, 0),
(31, '0', '2026-05-21 17:00:46', 'selesai', 38000, 25, 0),
(32, '0', '2026-05-21 17:02:41', 'selesai', 35000, 25, 0),
(33, '0', '2026-05-21 17:14:02', 'selesai', 34000, 25, 0),
(34, '0', '2026-05-21 17:31:36', 'selesai', 22000, 25, 0),
(35, '0', '2026-05-21 22:38:56', 'selesai', 165000, 12, 0),
(36, '0', '2026-05-21 22:42:42', 'selesai', 71000, 12, 0),
(37, '0', '2026-05-21 23:14:28', 'selesai', 118500, 12, 0),
(38, '0', '2026-05-21 23:25:56', 'selesai', 72000, 12, 0),
(39, '0', '2026-05-21 23:26:35', 'selesai', 47500, 12, 0),
(40, '0', '2026-05-21 23:40:15', 'selesai', 35000, 12, 0),
(41, '0', '2026-05-21 23:40:52', 'selesai', 34500, 12, 0),
(42, '0', '2026-05-21 23:48:34', 'selesai', 53000, 12, 0),
(43, '0', '2026-05-21 23:49:04', 'selesai', 34500, 12, 0),
(44, '', '2026-05-22 07:54:12', 'selesai', 69500, 12, 0),
(45, '', '2026-05-22 07:56:05', 'selesai', 7500, 12, 0),
(46, '', '2026-05-26 07:15:41', 'selesai', 23000, 12, 0),
(47, '', '2026-05-28 13:26:25', 'selesai', 50000, 12, 0),
(48, '', '2026-05-28 13:30:11', 'selesai', 26500, 12, 0),
(49, 'ga pake sambel', '2026-05-29 07:21:46', 'selesai', 30000, 12, 0),
(50, 'ga pake sambel', '2026-05-29 07:22:05', 'menunggu', 0, 12, 0),
(51, '', '2026-05-29 08:04:35', 'selesai', 26000, 12, 0),
(52, '', '2026-05-29 08:06:12', 'selesai', 13000, 12, 0),
(53, 'ngga pedes ya kakkk', '2026-05-29 09:52:27', 'selesai', 5000, 12, 0),
(54, '', '2026-05-29 19:23:44', 'selesai', 20000, 12, 0),
(55, '', '2026-06-02 07:23:13', 'selesai', 36000, 12, 0),
(56, '', '2026-06-02 07:27:37', 'selesai', 20000, 12, 0),
(57, '', '2026-06-02 07:55:17', 'selesai', 61000, 12, 0),
(58, '', '2026-06-02 08:01:23', 'selesai', 161000, 12, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `id_kantin` int(11) DEFAULT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `gambar` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `item_baru` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `id_kantin`, `nama_produk`, `harga`, `stok`, `gambar`, `deskripsi`, `item_baru`) VALUES
(21, 11, 'Es Bucin', 7000, 0, 'bucin.jpeg', 'Minuman segar dengan rasa manis yang bikin hari makin bucin dan bikin kangen sama cintaku\r\n', 0),
(22, 11, 'Es Romantis', 5000, 14, 'romantis.jpeg', 'Kopi Creamy dan Cincauu', 0),
(23, 11, 'Es LDR', 5000, 29, 'ldr.jpeg', 'Milo Mix Cincau', 0),
(24, 11, 'Es Kasmaran', 5000, 40, 'kasmaran.jpeg', 'Mojito dengan Jeruk Nipis dan Selasih', 0),
(25, 11, 'Es PDKT', 5000, 40, 'pdkt.jpeg', 'Milkshake Creamy Topping Choco Crack', 0),
(26, 11, 'Es HTS', 5000, 29, 'hts.jpeg', 'Perpaduan Matcha dan Espresso', 0),
(27, 11, 'Es Soria', 5000, 37, 'soria.jpeg', 'Soda Manis Segar dengan Susu\r\n', 0),
(28, 11, 'Es Jomblo', 5000, 43, 'jomblo.jpeg', 'Soda Galaxy yang Segar dan Cantik\r\n', 0),
(29, 11, 'Es Gamon', 5000, 46, 'gamon.jpeg', 'Matcha dengan Strawberry', 0),
(30, 11, 'Es TTM', 5000, 47, 'ttm.jpeg', 'Strawbery Milky Soda', 0),
(31, 11, 'Es PHP', 5000, 48, 'php.jpeg', 'Americano Mix Susu', 0),
(32, 11, 'Es CLBK', 5000, 47, 'clbk.jpeg', 'Matcha Susu dengan Topping Bubble', 0),
(33, 11, 'Es Friendzone', 5000, 48, 'friendzone.jpeg', 'Americano dengan Ice', 0),
(34, 11, 'Es Toxic', 5000, 48, 'toxic.jpeg', 'Nescafe Mix Milo\r\n', 0),
(35, 11, 'Banroll', 5000, 29, 'banrol.jpeg', 'Banana roll crispy dengan isian manis lembut', 0),
(36, 11, 'Cheeseroll', 5000, 49, 'cheeseroll.jpeg', 'Roll crispy isi keju yang gurih dan lezat', 0),
(37, 11, 'Kripset', 5000, 16, 'kripset.jpeg', 'Keripik Pisang Berbalur Coklat Lumer', 0),
(38, 11, 'Nasi Ayam Geprek', 10000, 14, 'ayprek.jpeg', 'Ayam geprek pedas dengan sambal mantap dan nasi hangat', 0),
(39, 11, 'Nasi Ayam Goreng', 10000, 8, 'aygor.jpeg', 'Ayam goreng crispy disajikan dengan nasi hangat', 0),
(40, 11, 'Soto Ayam', 8000, 18, 'soto.jpeg', 'Soto ayam hangat dengan kuah gurih yang lezat', 0),
(41, 11, 'Telur Gulung', 1000, 99, 'terlung.jpeg', 'Camilan telur gulung gurih favorit anak sekolah', 0),
(42, 11, 'Air Mineral', 3000, 39, 'mineral.jpeg', 'Air mineral segar pelepas dahaga', 0),
(43, 11, 'Nasi Pecel', 8000, 19, 'nascel.jpeg', 'Nasi pecel dengan sayuran segar dan sambal kacang', 0),
(44, 12, 'Nasi Ayam Geprek', 8000, 15, 'ayprek.jpeg', 'Ayam geprek pedas dengan sambal mantap dan nasi hangat', 0),
(45, 12, 'Nasi Telur + Sambel', 6000, 13, 'nastel.jpeg', 'Nasi dengan telur dan sambal pedas sederhana namun nikmat', 0),
(46, 12, 'Nasi Pecel', 6000, 11, 'nascel.jpeg', 'Nasi pecel dengan sayuran segar dan sambal kacang', 0),
(47, 12, 'Soto Ayam', 7000, 11, 'soto.jpeg', 'Soto ayam hangat dengan kuah gurih yang lezat', 0),
(48, 12, 'Air Mineral', 3000, 45, 'mineral.jpeg', 'Air mineral segar pelepas dahaga', 0),
(50, 11, 'Mie Instant', 5000, 48, 'miegor.jpeg', 'Mie instant hangat favorit semua kalangan', 0),
(51, 11, 'Sempol Ayam', 1000, 99, 'sempol.jpeg', 'Sempol ayam gurih dengan tekstur kenyal dan nikmat', 0),
(52, 12, 'Mille Crepes', 5000, 20, 'mile.jpeg', 'Kue crepes lembut dengan lapisan manis creamy', 0),
(53, 12, 'Dimsum Goreng Keju', 2500, 36, 'dimgor.jpeg', 'Dimsum goreng crispy dengan isi keju lumer', 0),
(54, 12, 'Sate Tahu', 1000, 96, 'sahu.jpeg', 'Sate tahu gurih dengan bumbu lezat', 0),
(55, 12, 'Cireng Isi Ayam Suwir', 1000, 97, 'cireng.jpeg', 'Cireng crispy isi ayam suwir pedas gurih', 0),
(56, 12, 'Pempek', 1000, 99, 'pempek.jpeg', 'Pempek gurih dengan tekstur kenyal khas Palembang', 0),
(58, 12, 'Mie Instant', 5000, 47, 'miegor.jpeg', 'Mie instant hangat favorit semua kalangan', 0),
(59, 12, 'Seblak Kering', 2000, 67, 'seblak.jpeg', 'Seblak kering pedas gurih dengan rasa khas', 0),
(60, 12, 'Makaroni Balado', 2000, 70, 'makaroni.jpeg', 'Makaroni balado renyah dengan bumbu pedas manis', 0),
(61, 12, 'Sate Usus', 2000, 70, 'satsus.jpeg', 'Sate usus bumbu gurih pedas yang menggugah selera', 0),
(62, 12, 'Martabak Telur Mini', 1000, 80, 'martabak.jpeg', 'Martabak telur mini gurih dengan isian lezat', 0),
(63, 12, 'Martabak Manis Mini', 2000, 79, 'manis.jpeg', 'Martabak manis mini lembut dengan rasa manis nikmat', 0),
(67, 12, 'Nasi Pecel', 6000, 98, 'nascel.jpeg', 'Nasi pecel dengan sambal kacang', 0),
(68, 12, 'Soto Ayam', 7000, 100, 'soto.jpeg', 'Soto ayam hangat dan gurih', 0),
(69, 12, 'Air Mineral', 3000, 100, 'mineral.jpeg', 'Air mineral dingin', 0),
(71, 12, 'Mille Crepes', 5000, 99, 'mile.jpeg', 'Kue mille crepes lembut', 0),
(72, 12, 'Dimsum Goreng Keju', 2500, 100, 'dimgor.jpeg', 'Dimsum goreng isi keju', 0),
(73, 12, 'Sate Tahu', 1000, 100, 'sahu.jpeg', 'Sate tahu bumbu gurih', 0),
(74, 12, 'Cireng Isi Ayam Suwir', 1000, 100, 'cireng.jpeg', 'Cireng isi ayam suwir pedas', 0),
(75, 12, 'Pempek', 1000, 100, 'pempek.jpeg', 'Pempek dengan kuah cuko', 0),
(77, 12, 'Mie Instant', 5000, 99, 'miegor.jpeg', 'Mie instant hangat', 0),
(78, 12, 'Seblak Kering', 2000, 99, 'seblak.jpeg', 'Seblak kering pedas', 0),
(79, 12, 'Makaroni Balado', 2000, 99, 'makaroni.jpeg', 'Makaroni balado pedas', 0),
(80, 12, 'Sate Usus', 2000, 99, 'satsus.jpeg', 'Sate usus bumbu manis', 0),
(81, 12, 'Martabak Telur Mini', 1000, 99, 'martabak.jpeg', 'Martabak telur ukuran mini', 0),
(82, 12, 'Martabak Manis Mini', 2000, 99, 'manis.jpeg', 'Martabak manis mini aneka topping', 0),
(96, 18, 'Bakso', 6000, 50, '../uploads/1779961739_bakso.jpeg', 'Bola-bola daging ayam dengan kuah kaldu mix ', 1),
(97, 18, 'Nasi Ayam Goreng', 8000, 50, '../uploads/1779961797_aygor.jpeg', 'Nasi dengan lauk ayam goreng yang renyah', 1),
(98, 18, 'Nasi Ayam Bakar', 8000, 50, '../uploads/1779961852_aykar.jpeg', 'Nasi dengan lauk ayam bakar harum', 1),
(99, 18, 'Pop Ice Melon', 3000, 50, '../uploads/1779962023_popice.jpeg', 'Pop ice rasa melon dan memberikkan efek kesegaran', 1),
(100, 18, 'Nutrisari', 3000, 50, '../uploads/1779962083_nutrisari.jpeg', 'Minuman dengan rasa buah yang menyejukkan', 1),
(101, 19, 'Soto Ayam', 7000, 49, '../uploads/1779962185_soto.jpeg', 'Nasi dengan kuah soto dan lauk ayam yang enak \r\n', 1),
(102, 19, 'Nasi Ayam Geprek', 8000, 48, '../uploads/1779962289_ayprek.jpeg', 'Nasi dengan lauk ayam goreng tepung lalu digeprek dan ditambahkan sambel yang lezat', 1),
(103, 19, 'Mie Goreng', 5000, 48, '../uploads/1779962392_miegor.jpeg', 'Mie rebus dengan bumbu mie goreng yang enak', 1),
(104, 19, 'Es Jeruk', 3000, 49, '../uploads/1779962621_jeruk.jpeg', 'Minuman perasan buah jeruk', 1),
(105, 19, 'Es Teh', 3000, 49, '../uploads/1779962704_teh.jpeg', 'Minuman dengan ekstrak daun teh yang segar', 1),
(106, 20, 'Nasi Pecel', 6000, 48, '../uploads/1779963836_nascel.jpeg', 'Nasi dengan sayuran rebus dan saus kacang yang pedas dan gurih', 1),
(107, 21, 'Mie Ngaco', 7000, 50, '../uploads/1779972061_ngaco.jpeg', 'Mie goreng pedas yang menggugah selera', 1),
(108, 21, 'Mie Ayam', 7000, 50, '../uploads/1779972118_mieayam.jpeg', 'Mie toping ayam yang berkuah', 1),
(109, 21, 'Chicken Katsu', 8000, 50, '../uploads/1779972171_katsu.jpeg', 'Nasi lauk ayam goreng tepung panir ', 1),
(110, 21, 'Es Teh', 3000, 50, '../uploads/1779972215_teh.jpeg', 'Minuman yang di ekstrak dari dauh teh yang segar', 1),
(111, 21, 'Es Jeruk', 3000, 50, '../uploads/1779972248_jeruk.jpeg', 'Minuman perasan air buah jeruk segar', 1),
(113, 22, 'Nasi Ayam Geprek', 8000, 50, '../uploads/1779973829_ayprek.jpeg', 'Nasi dengan lauk ayam goreng tepung yang di goreng', 1),
(114, 22, 'Nasi Ayam Bakar', 8000, 50, '../uploads/1779973952_aykar.jpeg', 'Nasi dengan lauk ayam bakar harum', 1),
(115, 22, 'Nasi Pecel', 6000, 50, '../uploads/1779974200_nascel.jpeg', 'Nasi dengan saus kacang dan sayuran', 1),
(116, 22, 'Nasi Soto Ayam', 7000, 50, '../uploads/1779974259_soto.jpeg', 'Nasi dengan kuah soto dan suwiran ayam', 1),
(117, 22, 'Es Teh', 3000, 50, '../uploads/1779974315_teh.jpeg', 'Minuman dari ekstrak daun teh yang segar', 1),
(118, 22, 'Kopi', 3000, 50, '../uploads/1779974383_kopi.jpeg', 'Minuman dari ekstrak biji kopi yang akan menemani dikala sedang mengerjakan tugas dan bersantai', 1),
(119, 22, 'Kopi Susu', 4000, 50, '../uploads/1779974433_kopisusu.jpeg', 'Minuman kopi yang dicampur dengan susu', 1),
(120, 23, 'Nasi Soto Ayam', 7000, 50, '../uploads/1779974491_soto.jpeg', 'Nasi dengan kuah soto dan ayam suwir', 1),
(122, 23, 'Mie Goreng', 5000, 50, '../uploads/1779974615_miegor.jpeg', 'Mie goreng yang lezat', 1),
(123, 23, 'Kopi', 3000, 50, '../uploads/1779974656_kopi.jpeg', 'Minuman yang di ekstrak dari biji kopi', 1),
(124, 23, 'Es Teh', 3000, 50, '../uploads/1779974704_teh.jpeg', 'Minuman yang di ekstrak dari daun teh segar', 1),
(125, 23, 'Es Jeruk', 3000, 50, '../uploads/1779974744_jeruk.jpeg', 'Minuman dari perasan sari buah jeruk yang segar', 1),
(126, 24, 'Nasi Soto Ayam', 7000, 50, '../uploads/1779974832_soto.jpeg', 'Nasi dengan kuah soto dan suwiran ayam', 1),
(127, 24, 'Mie Goreng', 5000, 50, '../uploads/1779974855_miegor.jpeg', 'Mie goreng lezat', 1),
(128, 24, 'Es Teh', 3000, 50, '../uploads/1779974893_teh.jpeg', 'Minuman yang di ekstrak dari daun teh segar', 1),
(129, 24, 'Es Jeruk', 3000, 50, '../uploads/1779974933_jeruk.jpeg', 'Minuman dengan perasan sari buah jeruk yang menyegarkan', 1),
(130, 24, 'Nutrisari', 3000, 50, '../uploads/1779975307_nutrisari.jpeg', 'Minuman segar ', 1),
(131, 24, 'Kopi', 3000, 50, '../uploads/1779975357_kopi.jpeg', 'Minuman yang di ekstrak dari biji kopi', 1),
(132, 24, 'Kopi Susu', 4000, 50, '../uploads/1779975400_kopisusu.jpeg', 'Minuman kopi yang dicampur dengan susu', 1),
(133, 20, 'Nasi Ayam Geprek', 8000, 35, '../uploads/1779975627_ayprek.jpeg', 'Nasi dengan lauk ayam goreng tepung dengan dicampur sambal yang pedas', 1),
(134, 20, 'Nasi Soto Ayam', 7000, 47, '../uploads/1779975663_soto.jpeg', 'Nasi dengan kuah soto dan suwiran ayam', 1),
(135, 20, 'Es Jeruk', 3000, 50, '../uploads/1779975715_jeruk.jpeg', 'Minuman dengan perasan sari jeruk yang segar', 1),
(136, 20, 'Es Teh', 3000, 50, '../uploads/1779975752_teh.jpeg', 'Minuman ekstrak daun teh segar', 1),
(137, 20, 'Kopi', 4000, 50, '../uploads/1779975778_kopi.jpeg', 'Minuman ekstrak biji kopi ', 1),
(138, 25, 'Dimsum', 5000, 50, '../uploads/1779976844_mentai.jpeg', 'Dimsum kukus dengan saus mentai/chili oil pedas', 1),
(139, 25, 'Dimsum Goreng', 2000, 50, '../uploads/1779976914_dimwir.jpeg', 'Dimsum goreng dengan isian ayam suwir pedas', 1),
(140, 25, 'Tahu Bakso', 5000, 50, '../uploads/1779976950_taso.jpeg', 'Tahu isi bakso dengan saus mentai/chili oil', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `rating_produk`
--

CREATE TABLE `rating_produk` (
  `id_rating` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `ulasan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rating_produk`
--

INSERT INTO `rating_produk` (`id_rating`, `id_user`, `id_produk`, `rating`, `ulasan`, `created_at`) VALUES
(1, 12, 42, 4, NULL, '2026-05-19 03:52:18'),
(2, 12, 21, 5, NULL, '2026-05-19 03:55:38'),
(3, 12, 37, 5, NULL, '2026-05-19 04:37:34'),
(4, 12, 26, 5, NULL, '2026-05-21 05:11:56'),
(5, 12, 39, 4, NULL, '2026-05-21 05:11:59'),
(6, 12, 53, 5, NULL, '2026-05-21 05:12:06'),
(7, 12, 47, 5, NULL, '2026-05-21 05:12:09'),
(8, 12, 52, 4, NULL, '2026-05-21 05:12:16'),
(9, 12, 24, 5, NULL, '2026-05-21 05:12:20'),
(10, 12, 22, 5, NULL, '2026-05-21 05:12:23'),
(11, 12, 23, 5, NULL, '2026-05-21 05:12:28'),
(12, 12, 27, 5, NULL, '2026-05-21 05:12:38'),
(13, 12, 25, 5, NULL, '2026-05-21 05:12:44'),
(14, 25, 37, 1, NULL, '2026-05-21 05:18:40'),
(15, 25, 38, 5, NULL, '2026-05-21 05:18:43'),
(16, 25, 24, 4, NULL, '2026-05-21 05:18:49'),
(17, 12, 101, 5, NULL, '2026-05-29 02:39:21'),
(18, 12, 102, 5, NULL, '2026-05-29 02:39:23'),
(19, 12, 103, 5, NULL, '2026-05-29 02:39:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','penjual','pembeli') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `foto_profil` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`, `created_at`, `foto_profil`) VALUES
(1, 'Admin Kantin', 'admin', 'admin', 'admin', '2026-05-02 12:58:37', NULL),
(12, 'Wildan', 'wildan', '$2y$10$qL2TM1vp2OhvOAKCL5kHQ.hEsk51BIo9DRwHkKcHH13BBtJ.FkxKK', 'pembeli', '2026-05-02 12:58:37', NULL),
(13, 'lianaaa', 'liana2010', '$2y$10$q0XcOMzQYlAxKHBCwKpN9ulHGi9iXE36J2tiwIQYwkBy/sinm9ifS', 'pembeli', '2026-05-03 13:10:30', NULL),
(14, 'Salma', 'salmonnnn', '$2y$10$plz1HpXbSSht0nzuwl9U..gxqbKA84GzbVPm5G/DuqQt19Ec9KYIG', 'pembeli', '2026-05-04 04:20:57', NULL),
(15, 'Nandaaa', 'Nanda', '$2y$10$sTBKP7uW3qM.ya0NplyRAONyZ/bKy8oR4QDBa0uOkOJATc8YWKBY.', 'pembeli', '2026-05-05 05:03:01', NULL),
(17, 'Penjual Ceria', 'ceria', '12345', 'penjual', '2026-05-18 15:00:02', 'ceria.jpeg'),
(18, 'Penjual Mardika', 'mardika', '12345', 'penjual', '2026-05-18 15:00:02', 'mardika.jpeg'),
(19, 'lindan', 'linnn', '$2y$10$KLNCZhjsujbuo0TaAfPpTO2GlRf8XN8II64/QCX1b5TJ.0NTpxZv2', 'pembeli', '2026-05-19 06:13:22', NULL),
(23, 'salmafikri', 'salma', '$2y$10$MvyJu5YwIN.pgT5UW3OzQONfqpWvqZk0iU7G7BObphRhhjEixRJp2', 'pembeli', '2026-05-20 03:55:28', NULL),
(27, 'Sahudi', 'Sahudi', '123456', 'penjual', '2026-05-26 05:59:24', NULL),
(28, 'Bu Kom', 'Bu Kom', '123456', 'penjual', '2026-05-26 06:00:19', 'bukom.jpeg'),
(29, 'Erna', 'Erna', '123456', 'penjual', '2026-05-26 06:00:56', NULL),
(30, 'Angga', 'Angga', '123456', 'penjual', '2026-05-26 06:01:42', NULL),
(31, 'Sukamto', 'Sukamto', '123456', 'penjual', '2026-05-26 06:02:33', NULL),
(32, 'Basuni', 'Basuni', '123456', 'penjual', '2026-05-26 06:03:29', NULL),
(33, 'Fajar', 'Fajar', '123456', 'penjual', '2026-05-26 06:04:09', NULL),
(34, 'Dian', 'Dian', '123456', 'penjual', '2026-05-28 13:59:28', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `kantin`
--
ALTER TABLE `kantin`
  ADD PRIMARY KEY (`id_kantin`),
  ADD KEY `id_penjual` (`id_penjual`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `idx_user` (`id_user`),
  ADD KEY `idx_dibaca` (`dibaca`);

--
-- Indeks untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD PRIMARY KEY (`id_pesan`),
  ADD KEY `pengirim` (`pengirim`),
  ADD KEY `penerima` (`penerima`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kantin` (`id_kantin`);

--
-- Indeks untuk tabel `rating_produk`
--
ALTER TABLE `rating_produk`
  ADD PRIMARY KEY (`id_rating`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=287;

--
-- AUTO_INCREMENT untuk tabel `kantin`
--
ALTER TABLE `kantin`
  MODIFY `id_kantin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=319;

--
-- AUTO_INCREMENT untuk tabel `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT untuk tabel `pesan`
--
ALTER TABLE `pesan`
  MODIFY `id_pesan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT untuk tabel `rating_produk`
--
ALTER TABLE `rating_produk`
  MODIFY `id_rating` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kantin`
--
ALTER TABLE `kantin`
  ADD CONSTRAINT `kantin_ibfk_1` FOREIGN KEY (`id_penjual`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Ketidakleluasaan untuk tabel `pesan`
--
ALTER TABLE `pesan`
  ADD CONSTRAINT `pesan_ibfk_1` FOREIGN KEY (`pengirim`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `pesan_ibfk_2` FOREIGN KEY (`penerima`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_kantin`) REFERENCES `kantin` (`id_kantin`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
