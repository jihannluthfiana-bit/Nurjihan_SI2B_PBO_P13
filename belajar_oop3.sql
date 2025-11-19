-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 08:25 AM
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
-- Database: `belajar_oop3`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_barang`
--

CREATE TABLE `tb_barang` (
  `id_barang` int(11) NOT NULL,
  `kd_barang` varchar(100) DEFAULT NULL,
  `nama_barang` varchar(255) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `harga_beli` int(11) DEFAULT NULL,
  `harga_jual` int(11) DEFAULT NULL,
  `gambar_produk` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_barang`
--

INSERT INTO `tb_barang` (`id_barang`, `kd_barang`, `nama_barang`, `stok`, `harga_beli`, `harga_jual`, `gambar_produk`) VALUES
(1, 'BRG01', 'Samsung M30s', 6, 2500000, 2700000, '732-735-samsung m30s.jpeg'),
(2, 'BRG02', 'Xiaomi Redmi Note 8 Pro', 12, 2600000, 3000000, '955-340-redmi note 8.jpg'),
(3, 'BRG03', 'Xiaomi Redmi Note 9 Pro', 11, 2800000, 3200000, '630-220-redmi note 9 pro.jpg'),
(4, 'BRG04', 'Vivo X70 Pro', 9, 5500000, 6000000, '975-890-1-VivoX70Pro.jpg'),
(5, 'BRG05', 'Oppo Reno 7 Pro', 10, 5200000, 5800000, '323-945-Oppo-Reno-6-5G-FAQs.jpg'),
(6, 'BRG06', 'Realme 5 Pro', 7, 2500000, 2900000, '359-509-realme_realme_5_pro.jpg'),
(7, 'BRG07', 'Asus ROG Phone 3', 5, 7500000, 8200000, '166-105-pngtree-shopping-on-mobile-png-image_5354478.jpg'),
(8, 'BRG08', 'Xiaomi Redmi Note 11 Pro 5G', 9, 3100000, 3500000, '370-160-xiaomi-redmi-note11-pro-.jpg'),
(9, 'BRG09', 'Oppo Reno 5 5G', 8, 3600000, 4100000, '873-945-Oppo-Reno-6-5G-FAQs.jpg'),
(10, 'BRG010', 'Iphone 16 Plus', 6, 16500000, 17429000, '297-108-899-iphone 8 plus.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(10) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `tipe_user` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `tipe_user`) VALUES
(1, 'admin', 'admin', 'Administrator'),
(2, 'petugas', 'petugas', 'Petugas');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_barang`
--
ALTER TABLE `tb_barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_barang`
--
ALTER TABLE `tb_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
