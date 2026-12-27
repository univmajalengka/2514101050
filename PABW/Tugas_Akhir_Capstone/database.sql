-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 27, 2026 at 05:23 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `goajepang`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id` int NOT NULL,
  `kode` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `tarif` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id`, `kode`, `nama`, `keterangan`, `tarif`) VALUES
(1, 'penginapan', 'Penginapan', 'Tempat menginap untuk rombongan selama perjalanan (kamar dibagi 2 orang).', 150000),
(2, 'transportasi', 'Transportasi', 'Antar-jemput selama perjalanan dengan kendaraan patungan 10 sampai 15 orang.', 100000),
(3, 'makanan', 'Makanan', 'Makan 2 kali sehari beserta minum selama perjalanan.', 70000);

-- --------------------------------------------------------

--
-- Table structure for table `paket_wisata`
--

CREATE TABLE `paket_wisata` (
  `id` int NOT NULL,
  `nama_paket` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `cocok_untuk` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `rencana` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `link_youtube` varchar(200) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `paket_wisata`
--

INSERT INTO `paket_wisata` (`id`, `nama_paket`, `kategori`, `deskripsi`, `cocok_untuk`, `rencana`, `gambar`, `link_youtube`) VALUES
(1, 'Jelajah Sejarah', 'Wisata sejarah', 'Cara santai mengenal Goa Jepang lebih dekat: melihat bunkernya, membaca cerita di papan informasi, lalu beristirahat di taman sebelum pulang.', 'Rombongan sekolah, kelompok kuliah, atau komunitas yang ingin belajar sejarah lokal.', 'Tiba di kawasan dan melihat bunker dari area yang terbuka untuk pengunjung\nMembaca papan informasi sejarah dan berfoto bersama\nBeristirahat di taman atau gazebo', 'images/jelajah.jpeg', 'https://www.youtube.com/watch?v=pO_NnF53yKk'),
(2, 'Santai Sore', 'Rekreasi dan kuliner', 'Datang sore hari, pilih tempat duduk, nikmati minuman dan camilan, lalu berbincang sampai langit mulai gelap. Cocok untuk berkumpul tanpa rencana yang rumit.', 'Keluarga, reuni kecil, atau komunitas yang ingin bersantai bersama.', 'Berkumpul dan memilih tempat duduk di coffee space\nMenikmati minuman dan camilan\nBerjalan santai atau berfoto di sekitar taman dan gazebo', 'images/camilansore.png', 'https://www.youtube.com/watch?v=pO_NnF53yKk'),
(3, 'Sejarah dan Kuliner', 'Wisata sejarah dan kuliner', 'Paket paling lengkap: keliling kawasan Goa Jepang lebih dulu, lalu makan siang bersama di coffee space. Pas untuk rombongan yang ingin satu hari yang terasa utuh.', 'Study tour, gathering kampus atau kantor, dan wisata keluarga.', 'Menjelajahi kawasan dan bunker dari area yang terbuka untuk pengunjung\nMembaca papan informasi sejarah\nMakan siang bersama di coffee space', 'images/makansiang.png', 'https://www.youtube.com/watch?v=pO_NnF53yKk');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int NOT NULL,
  `nama_pemesan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `id_paket` int NOT NULL,
  `tanggal_berangkat` date NOT NULL,
  `lama_hari` int NOT NULL,
  `jumlah_peserta` int NOT NULL,
  `penginapan` tinyint(1) NOT NULL DEFAULT '0',
  `transportasi` tinyint(1) NOT NULL DEFAULT '0',
  `makanan` tinyint(1) NOT NULL DEFAULT '0',
  `harga_paket` int NOT NULL,
  `total_tagihan` bigint NOT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `status` enum('Menunggu','Dikonfirmasi','Selesai','Dibatalkan') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Menunggu',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `paket_wisata`
--
ALTER TABLE `paket_wisata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_paket` (`id_paket`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `paket_wisata`
--
ALTER TABLE `paket_wisata`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`id_paket`) REFERENCES `paket_wisata` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
