-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 05:19 PM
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
-- Database: `bayar_spp`
--

-- --------------------------------------------------------

--
-- Table structure for table `bayar`
--

CREATE TABLE `bayar` (
  `id_bayar` int(11) NOT NULL,
  `NIS` varchar(20) DEFAULT NULL,
  `Cr_byr` varchar(50) DEFAULT NULL,
  `Tgl_trf` date DEFAULT NULL,
  `Tgl_bayar` date DEFAULT NULL,
  `Jumlahbayar` decimal(12,2) DEFAULT NULL,
  `Usaku` varchar(100) DEFAULT NULL,
  `ByrLengkap` enum('Y','N') DEFAULT 'N',
  `KurangByr` decimal(12,2) DEFAULT 0.00,
  `Keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `biaya`
--

CREATE TABLE `biaya` (
  `id_biaya` int(11) NOT NULL,
  `kode_biaya` varchar(10) NOT NULL,
  `nama_biaya` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biaya`
--

INSERT INTO `biaya` (`id_biaya`, `kode_biaya`, `nama_biaya`, `keterangan`) VALUES
(1, 'SPP', 'SPP', NULL),
(2, 'AMA', 'AMA', NULL),
(3, 'OKG', 'OKG', NULL),
(4, 'LOG', 'LOG', NULL),
(5, 'SBS', 'SBS', NULL),
(6, 'INF', 'INF', NULL),
(7, 'DLL', 'DLL', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jenjang`
--

CREATE TABLE `jenjang` (
  `Id_jenjang` int(11) NOT NULL,
  `Nm_jenjang` varchar(50) NOT NULL,
  `Keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pri_santri`
--

CREATE TABLE `pri_santri` (
  `NIS` varchar(20) NOT NULL,
  `Nm_santri` varchar(100) NOT NULL,
  `Tgl_lahir` date DEFAULT NULL,
  `Gender` enum('L','P') DEFAULT NULL,
  `Usia_masuk` int(11) DEFAULT NULL,
  `Asal_sekolah` varchar(100) DEFAULT NULL,
  `Nm_Bpk` varchar(100) DEFAULT NULL,
  `Nm_Ibu` varchar(100) DEFAULT NULL,
  `Nm_Wali` varchar(100) DEFAULT NULL,
  `Alamat` text DEFAULT NULL,
  `KotaTinggal` varchar(50) DEFAULT NULL,
  `Pkj_Ortu` varchar(50) DEFAULT NULL,
  `Pkj_Wali` varchar(50) DEFAULT NULL,
  `Keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tariff`
--

CREATE TABLE `tariff` (
  `Id_tarif` int(11) NOT NULL,
  `Id_th_ajar` int(11) DEFAULT NULL,
  `Id_jenjang` int(11) DEFAULT NULL,
  `Trf_spp` decimal(12,2) DEFAULT NULL,
  `Trf_ama` decimal(12,2) DEFAULT NULL,
  `Trf_Okg` decimal(12,2) DEFAULT NULL,
  `Trf_Log` decimal(12,2) DEFAULT NULL,
  `Trf_SBS` decimal(12,2) DEFAULT NULL,
  `Trf_Inf` decimal(12,2) DEFAULT NULL,
  `Trf_dll` decimal(12,2) DEFAULT NULL,
  `Keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `th_ajar`
--

CREATE TABLE `th_ajar` (
  `Id_th_ajar` int(11) NOT NULL,
  `Angt_thn` varchar(20) NOT NULL,
  `Mulai` date DEFAULT NULL,
  `Akhir` date DEFAULT NULL,
  `Keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bayar`
--
ALTER TABLE `bayar`
  ADD PRIMARY KEY (`id_bayar`),
  ADD KEY `NIS` (`NIS`);

--
-- Indexes for table `biaya`
--
ALTER TABLE `biaya`
  ADD PRIMARY KEY (`id_biaya`),
  ADD UNIQUE KEY `kode_biaya` (`kode_biaya`);

--
-- Indexes for table `jenjang`
--
ALTER TABLE `jenjang`
  ADD PRIMARY KEY (`Id_jenjang`);

--
-- Indexes for table `pri_santri`
--
ALTER TABLE `pri_santri`
  ADD PRIMARY KEY (`NIS`);

--
-- Indexes for table `tariff`
--
ALTER TABLE `tariff`
  ADD PRIMARY KEY (`Id_tarif`),
  ADD KEY `Id_th_ajar` (`Id_th_ajar`),
  ADD KEY `Id_jenjang` (`Id_jenjang`);

--
-- Indexes for table `th_ajar`
--
ALTER TABLE `th_ajar`
  ADD PRIMARY KEY (`Id_th_ajar`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bayar`
--
ALTER TABLE `bayar`
  MODIFY `id_bayar` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `biaya`
--
ALTER TABLE `biaya`
  MODIFY `id_biaya` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jenjang`
--
ALTER TABLE `jenjang`
  MODIFY `Id_jenjang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tariff`
--
ALTER TABLE `tariff`
  MODIFY `Id_tarif` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `th_ajar`
--
ALTER TABLE `th_ajar`
  MODIFY `Id_th_ajar` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bayar`
--
ALTER TABLE `bayar`
  ADD CONSTRAINT `bayar_ibfk_1` FOREIGN KEY (`NIS`) REFERENCES `pri_santri` (`NIS`);

--
-- Constraints for table `tariff`
--
ALTER TABLE `tariff`
  ADD CONSTRAINT `tariff_ibfk_1` FOREIGN KEY (`Id_th_ajar`) REFERENCES `th_ajar` (`Id_th_ajar`),
  ADD CONSTRAINT `tariff_ibfk_2` FOREIGN KEY (`Id_jenjang`) REFERENCES `jenjang` (`Id_jenjang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
