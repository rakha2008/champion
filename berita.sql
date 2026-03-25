-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 17, 2025 at 03:20 AM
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
-- Database: `indobladders`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `tanggal`) VALUES
(1, 'Leaderstion 3.0', 'Kepemimpinan untuk menunjang efektifitas kepemimpinan dalam sebuah perusahaan untuk keberlangsungan perusahaan kedepannya', '1763343419-374eaf4392.png', '2025-11-17 01:36:59'),
(2, 'Permintaan Global dan Musim Hujan Tekan Kinerja Ekspor Karet Sumut ', 'Gabungan Perusahaan Karet Indonesia (Gapkindo) Sumatra Utara (Sumut) menyebut penguatan harga karet alam di tingkat global belum mampu meningkatkan kinerja ekspor karet alam dari Sumut secara signifikan\r\nNamun, secara tahunan (year-on-year/YoY) kinerja ekspor karet Sumut masih melemah sebesar 13% jika dibandingkan dengan September 2024 yang mencapai 26,042 ton. Sementara rata-rata harga karet SICOM-TSR20 di pasar internasional selama September 2025 mencapai 173,63 sen AS per kilogram.\r\n', '1763343662-022d485fc7.jpg', '2025-11-17 01:41:02'),
(3, 'Komunikasi Kunci Utama Kesuksesan', 'komunikasi sangat penting dalam hal penyampaian arahan dalam bekerja', '1763344076-afd1a8a184.jpg', '2025-11-17 01:47:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
