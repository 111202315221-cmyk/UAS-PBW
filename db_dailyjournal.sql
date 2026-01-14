-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 04:06 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_dailyjournal`
--

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `gambar`, `keterangan`, `tanggal`) VALUES
(1, 'sb.png', 'spongebob', '2026-01-14 02:51:39'),
(3, 'GelasPlastik.png', 'Gelas Plastik\r\n', '2026-01-14 02:59:25'),
(4, 'Plasitk.png', 'Plastik', '2026-01-14 02:59:48'),
(5, 'Daun.png', 'Daun', '2026-01-14 03:00:08'),
(6, 'Apel.png', 'Apel', '2026-01-14 03:00:27');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
(1, 'danny', '$2y$10$NbimgB2XbI4iwAMPcRjavuxUgaR5cKFBKtSJq4XULc5PljNh7rx7u', '73-730154_open-default-profile-picture-png.png'),
(2, 'kacul', '$2y$10$MPT3vrd5ByCjo0VDlFqw6.KLg76phZoVSI4c/VKsPcn.Ww8lvXn12', '73-730154_open-default-profile-picture-png.png'),
(3, 'admin', '$2y$10$dzpRlo8XRmQj7AlcPc0Ije5IVHcAKOVbOtO6/zJAlds3SsEgNeJkW', '73-730154_open-default-profile-picture-png.png'),
(4, 'dosen', '$2y$10$pWSy1DW1dj9bTT62oRQ3AOiSuQZ1mVsldoQmqs.NtCZsZFCOge142', '73-730154_open-default-profile-picture-png.png'),
(5, 'user gatot', '$2y$10$coXkHJRLgjz1YAkYRXNG7.Y8t6/BCm61J107h/5x8QZ9MJKH2zCaa', '73-730154_open-default-profile-picture-png.png'),
(6, 'user jungler', '$2y$10$vMrRes50IPbAMljLT.IFG.pRgMuQdZA3rtsKIpvHu1.r/HsTWzSHm', '73-730154_open-default-profile-picture-png.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
