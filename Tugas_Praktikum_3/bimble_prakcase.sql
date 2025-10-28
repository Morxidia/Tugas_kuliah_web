-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 28, 2025 at 04:42 PM
-- Server version: 8.0.43-0ubuntu0.24.04.1
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bimble_prakcase`
--

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `paket` varchar(50) NOT NULL,
  `additional_facilities` text,
  `location` varchar(50) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `notes` text,
  `package_cost` int DEFAULT NULL,
  `location_cost` int DEFAULT NULL,
  `facilities_cost` int DEFAULT NULL,
  `taxes` int DEFAULT NULL,
  `service_fee` int DEFAULT NULL,
  `total_fee` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`id`, `name`, `email`, `paket`, `additional_facilities`, `location`, `payment_method`, `notes`, `package_cost`, `location_cost`, `facilities_cost`, `taxes`, `service_fee`, `total_fee`) VALUES
(1, 'Anya Geraldine', 'anya@gmail.com', 'Paket Supercamp SBMPTN', 'Modul Cetak Lengkap,Video Rekaman Kelas', 'Aceh', 'Transfer Bank', 'Tolong kirim modul ke alamat rumah.', 750000, 250000, 100000, 110000, 5000, 1215000),
(4, 'Kuhaku', 'inazuma@gmail.com', 'Paket Intensif SBMPTN', 'Modul Cetak Lengkap,Modul PDF,Video Rekaman Kelas,Grup Diskusi Telegram', 'Surabaya', 'Transfer Bank', 'yaudah gitu aja', 500000, 150000, 190000, 84000, 3000, 927000),
(5, 'kurohige', 'kiri@tankap.com', 'Paket Supercamp SBMPTN', 'Modul Cetak Lengkap,Modul PDF,Video Rekaman Kelas,Grup Diskusi Telegram', 'Makassar', 'Transfer Bank', 'fdas', 1000000, 115000, 190000, 130500, 3000, 1438500);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
