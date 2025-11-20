-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 06:07 AM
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
-- Database: `db_alumni_stella`
--

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `id_alumni` int(11) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `tahun_lulus` year(4) DEFAULT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  `pekerjaan_saat_ini` varchar(100) DEFAULT NULL,
  `nomor_telepon` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `alamat` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`id_alumni`, `nama_lengkap`, `tahun_lulus`, `jurusan`, `pekerjaan_saat_ini`, `nomor_telepon`, `email`, `alamat`) VALUES
(1, 'sigit765', '0000', 'RPL', '3575y', 'u6u6', 'kikiajasiiii@gmail.com', '000000'),
(2, 'dsafkwhefih2iegtf', '2005', 'TKJ', 'fsqwet3t', 'etg3dhg', 'bahtearaaa@gmail.com', '0000000000000'),
(3, 'dsafkwhefih2iegtf', '2006', 'RPL', 'drew', '7563786868', 'yanti@gmail.com', 'efghtjh'),
(4, 'dsafkwhefih2iegtf', '2006', 'RPL', 'drew', '7563786868', 'yanti@gmail.com', 'efghtjh'),
(5, 'sigit765', '2005', 'TKJ', 'gjnjgtj', 'tjjtt', 'kikiajasiiiii@gmail.com', 'ggfh'),
(6, 'sigit765', '2003', 'TKJ', 'drew', 'u6u6', 'yan1ti@gmail.com', 'fhtjt');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`id_alumni`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `id_alumni` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
