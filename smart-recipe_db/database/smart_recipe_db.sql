-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 15, 2026 at 12:52 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_recipe_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan`
--

CREATE TABLE `bahan` (
  `id_bahan` int(11) NOT NULL,
  `nama_bahan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan`
--

INSERT INTO `bahan` (`id_bahan`, `nama_bahan`) VALUES
(3, 'Bawang Merah'),
(4, 'Bawang Putih'),
(8, 'Cabai'),
(9, 'Daun Bawang'),
(6, 'Garam'),
(12, 'Kangkung'),
(5, 'Kecap Manis'),
(7, 'Minyak Goreng'),
(2, 'Nasi'),
(1, 'Telur'),
(10, 'Tepung Terigu'),
(11, 'Wortel');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Makanan Utama', 'Hidangan utama untuk makan sehari-hari'),
(2, 'Makanan Ringan', 'Camilan dan makanan ringan'),
(3, 'Minuman', 'Berbagai jenis minuman'),
(4, 'Makanan Tradisional', 'Masakan khas Nusantara'),
(5, 'Makanan Sehat', 'Menu makanan sehat dan bergizi');

-- --------------------------------------------------------

--
-- Table structure for table `langkah_memasak`
--

CREATE TABLE `langkah_memasak` (
  `id_langkah` int(11) NOT NULL,
  `id_resep` int(11) NOT NULL,
  `nomor_urutan` int(11) NOT NULL,
  `instruksi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `langkah_memasak`
--

INSERT INTO `langkah_memasak` (`id_langkah`, `id_resep`, `nomor_urutan`, `instruksi`) VALUES
(1, 1, 1, 'Siapkan seluruh bahan yang diperlukan.'),
(2, 1, 2, 'Panaskan minyak dalam wajan.'),
(3, 1, 3, 'Masukkan bawang merah dan bawang putih.'),
(4, 1, 4, 'Masukkan telur dan aduk hingga matang.'),
(5, 1, 5, 'Masukkan nasi, kecap, dan garam.'),
(6, 1, 6, 'Aduk hingga tercampur rata dan sajikan.'),
(7, 2, 1, 'Pecahkan telur ke dalam mangkuk.'),
(8, 2, 2, 'Tambahkan bawang, daun bawang, dan garam.'),
(9, 2, 3, 'Kocok hingga seluruh bahan tercampur.'),
(10, 2, 4, 'Goreng telur hingga matang dan sajikan.'),
(11, 3, 1, 'Siapkan dan bersihkan kangkung.'),
(12, 3, 2, 'Tumis bawang merah dan bawang putih.'),
(13, 3, 3, 'Masukkan cabai dan kangkung.'),
(14, 3, 4, 'Tambahkan garam dan aduk hingga matang.');

-- --------------------------------------------------------

--
-- Table structure for table `resep`
--

CREATE TABLE `resep` (
  `id_resep` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_resep` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `waktu_menit` int(11) NOT NULL,
  `kalori` decimal(8,2) DEFAULT 0.00,
  `protein` decimal(8,2) DEFAULT 0.00,
  `lemak` decimal(8,2) DEFAULT 0.00,
  `karbohidrat` decimal(8,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resep`
--

INSERT INTO `resep` (`id_resep`, `id_kategori`, `nama_resep`, `deskripsi`, `gambar`, `waktu_menit`, `kalori`, `protein`, `lemak`, `karbohidrat`, `created_at`, `updated_at`) VALUES
(1, 1, 'Nasi Goreng Telur', 'Nasi goreng sederhana dengan telur dan bumbu pilihan.', 'nasi-goreng-telur.jpg', 15, 350.00, 12.00, 10.00, 48.00, '2026-11-08 12:45:56', '2026-11-08 12:45:56'),
(2, 2, 'Telur Dadar', 'Telur dadar sederhana dengan bawang dan daun bawang.', 'telur-dadar.jpg', 10, 180.00, 11.00, 13.00, 2.00, '2026-11-08 12:45:56', '2026-11-08 12:45:56'),
(3, 1, 'Tumis Kangkung', 'Tumis kangkung dengan bawang dan bumbu sederhana.', 'tumis-kangkung.jpg', 15, 120.00, 4.00, 7.00, 10.00, '2026-11-08 12:45:56', '2026-11-08 12:45:56');

-- --------------------------------------------------------

--
-- Table structure for table `resep_bahan`
--

CREATE TABLE `resep_bahan` (
  `id_resep_bahan` int(11) NOT NULL,
  `id_resep` int(11) NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `takaran` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resep_bahan`
--

INSERT INTO `resep_bahan` (`id_resep_bahan`, `id_resep`, `id_bahan`, `takaran`) VALUES
(1, 1, 1, '1 butir'),
(2, 1, 2, '1 piring'),
(3, 1, 3, '2 siung'),
(4, 1, 4, '1 siung'),
(5, 1, 5, '1 sendok makan'),
(6, 1, 6, 'Secukupnya'),
(7, 1, 7, '2 sendok makan'),
(8, 2, 1, '2 butir'),
(9, 2, 3, '2 siung'),
(10, 2, 6, 'Secukupnya'),
(11, 2, 7, '1 sendok makan'),
(12, 2, 9, '1 batang'),
(13, 3, 3, '2 siung'),
(14, 3, 4, '2 siung'),
(15, 3, 6, 'Secukupnya'),
(16, 3, 7, '1 sendok makan'),
(17, 3, 8, '2 buah'),
(18, 3, 12, '1 ikat');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan`
--
ALTER TABLE `bahan`
  ADD PRIMARY KEY (`id_bahan`),
  ADD UNIQUE KEY `nama_bahan` (`nama_bahan`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indexes for table `langkah_memasak`
--
ALTER TABLE `langkah_memasak`
  ADD PRIMARY KEY (`id_langkah`),
  ADD UNIQUE KEY `id_resep` (`id_resep`,`nomor_urutan`);

--
-- Indexes for table `resep`
--
ALTER TABLE `resep`
  ADD PRIMARY KEY (`id_resep`),
  ADD KEY `fk_resep_kategori` (`id_kategori`);

--
-- Indexes for table `resep_bahan`
--
ALTER TABLE `resep_bahan`
  ADD PRIMARY KEY (`id_resep_bahan`),
  ADD UNIQUE KEY `id_resep` (`id_resep`,`id_bahan`),
  ADD UNIQUE KEY `unique_resep_bahan` (`id_resep`,`id_bahan`),
  ADD KEY `fk_resep_bahan_bahan` (`id_bahan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan`
--
ALTER TABLE `bahan`
  MODIFY `id_bahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `langkah_memasak`
--
ALTER TABLE `langkah_memasak`
  MODIFY `id_langkah` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `resep`
--
ALTER TABLE `resep`
  MODIFY `id_resep` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `resep_bahan`
--
ALTER TABLE `resep_bahan`
  MODIFY `id_resep_bahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `langkah_memasak`
--
ALTER TABLE `langkah_memasak`
  ADD CONSTRAINT `fk_langkah_resep` FOREIGN KEY (`id_resep`) REFERENCES `resep` (`id_resep`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `resep`
--
ALTER TABLE `resep`
  ADD CONSTRAINT `fk_resep_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE;

--
-- Constraints for table `resep_bahan`
--
ALTER TABLE `resep_bahan`
  ADD CONSTRAINT `fk_resep_bahan_bahan` FOREIGN KEY (`id_bahan`) REFERENCES `bahan` (`id_bahan`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_resep_bahan_resep` FOREIGN KEY (`id_resep`) REFERENCES `resep` (`id_resep`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
