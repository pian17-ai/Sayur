-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Okt 2025 pada 13.22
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
-- Database: `sayur`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_sayur`
--

CREATE TABLE `kategori_sayur` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_sayur`
--

INSERT INTO `kategori_sayur` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Sayur Daun'),
(2, 'Sayur Buah'),
(3, 'Umbi-umbian');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order`
--

CREATE TABLE `order` (
  `id_order` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `id_sayur` int(11) NOT NULL,
  `jumlah` int(10) NOT NULL,
  `alamat` varchar(225) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order`
--

INSERT INTO `order` (`id_order`, `id_pembeli`, `id_sayur`, `jumlah`, `alamat`, `metode_pembayaran`, `status`) VALUES
(1, 4, 1, 1, NULL, NULL, 'Pending'),
(2, 4, 3, 7, NULL, NULL, 'Pending'),
(3, 4, 2, 1, NULL, NULL, 'Pending'),
(4, 4, 13, 1, NULL, NULL, 'Pending'),
(5, 4, 13, 1, 'BKT', NULL, 'Pending'),
(6, 4, 13, 1, 'BKT', NULL, 'Pending'),
(7, 4, 1, 1, 'BKT', NULL, 'Pending'),
(8, 4, 1, 1, 'BKT', NULL, 'Pending'),
(9, 4, 1, 1, 'BKT', NULL, 'Pending'),
(11, 4, 13, 1, 'BKT', NULL, 'Pending'),
(12, 5, 13, 1, 'CI', NULL, 'Pending'),
(13, 5, 13, 1, 'CI', NULL, 'Pending'),
(14, 5, 13, 1, 'CI', NULL, 'Pending'),
(15, 5, 1, 1, 'CI', 'COD', 'Menunggu Pembayaran');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id_order` int(11) NOT NULL,
  `id_pembeli` int(11) NOT NULL,
  `alamat` varchar(225) NOT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id_order`, `id_pembeli`, `alamat`, `metode_pembayaran`, `status`, `created_at`) VALUES
(1, 5, 'CI', 'COD', 'Diproses', '2025-09-21 14:54:14'),
(2, 5, 'CI', NULL, 'Pending', '2025-09-21 14:54:42'),
(3, 5, 'CI', NULL, 'Pending', '2025-09-21 14:54:54'),
(4, 5, 'CI', 'COD', 'Diproses', '2025-09-21 14:55:05'),
(5, 5, 'CI', 'Transfer Bank', 'Diproses', '2025-09-21 15:25:24'),
(6, 5, 'CI', 'Transfer Bank', 'Diproses', '2025-09-21 15:25:38'),
(7, 8, 'JATWAR MACET', 'Transfer Bank', 'Diproses', '2025-09-21 15:39:24'),
(8, 8, 'JATWAR MACET', 'COD', 'Diproses', '2025-09-21 15:46:13'),
(9, 8, 'JATWAR MACET', 'Transfer Bank', 'Diproses', '2025-09-21 16:01:14'),
(10, 4, 'BKT', 'COD', 'Diproses', '2025-09-21 23:57:41'),
(11, 5, 'CI', 'Transfer Bank', 'Diproses', '2025-10-20 10:48:55'),
(12, 5, 'CI', 'E-Wallet', 'Diproses', '2025-10-20 10:50:24'),
(13, 5, 'CI', 'E-Wallet - QRIS', 'Menunggu Pembayaran', '2025-10-20 10:56:18'),
(14, 5, 'CI', 'Bank - BCA', 'Menunggu Pembayaran', '2025-10-20 10:58:50'),
(15, 5, 'CI', 'E-Wallet - GoPay', 'Menunggu Pembayaran', '2025-10-20 11:01:43'),
(16, 5, 'CI', 'E-Wallet - DANA', 'Menunggu Pembayaran', '2025-10-20 11:13:16'),
(17, 5, 'CI', 'Transfer Bank', 'Diproses', '2025-10-20 11:15:34'),
(18, 5, 'CI', 'COD', 'Menunggu Pembayaran', '2025-10-20 11:16:26'),
(19, 5, 'CI', 'Bank - BCA', 'Menunggu Pembayaran', '2025-10-20 11:16:36'),
(20, 5, 'CI', 'E-Wallet - GoPay', 'Menunggu Pembayaran', '2025-10-20 11:16:47'),
(21, 5, 'CI', 'Bank - BNI', 'Menunggu Pembayaran', '2025-10-20 11:17:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id_item` int(11) NOT NULL,
  `id_order` int(11) NOT NULL,
  `id_sayur` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id_item`, `id_order`, `id_sayur`, `jumlah`, `harga_satuan`) VALUES
(1, 1, 1, 1, 50000),
(2, 2, 14, 1, 28000),
(3, 3, 14, 1, 28000),
(4, 3, 12, 1, 35000),
(5, 3, 13, 1, 32000),
(6, 4, 14, 1, 28000),
(7, 4, 12, 1, 35000),
(8, 4, 13, 1, 32000),
(9, 4, 8, 1, 7000),
(10, 5, 14, 1, 28000),
(11, 6, 13, 1, 32000),
(12, 7, 12, 1, 35000),
(13, 8, 8, 5, 7000),
(14, 9, 11, 1, 6000),
(15, 10, 13, 1, 32000),
(16, 11, 8, 1, 7000),
(17, 11, 12, 1, 35000),
(18, 12, 8, 1, 7000),
(19, 12, 12, 1, 35000),
(20, 13, 12, 1, 35000),
(21, 14, 12, 1, 35000),
(22, 15, 12, 1, 35000),
(23, 16, 11, 1, 6000),
(24, 17, 13, 1, 32000),
(25, 18, 13, 1, 32000),
(26, 19, 13, 1, 32000),
(27, 20, 4, 1, 100000),
(28, 21, 2, 1, 10000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembeli`
--

CREATE TABLE `pembeli` (
  `id_pembeli` int(11) NOT NULL,
  `nama_pembeli` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `foto` varchar(255) NOT NULL DEFAULT 'default.jpg',
  `telepon` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `no_pembeli` int(11) NOT NULL,
  `alamat_pembeli` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembeli`
--

INSERT INTO `pembeli` (`id_pembeli`, `nama_pembeli`, `email`, `password`, `alamat`, `foto`, `telepon`, `created_at`, `no_pembeli`, `alamat_pembeli`) VALUES
(4, 'dwiandikuy', 'dwicahyo@gmail.com', '$2y$10$Ufy9ifU0/7vuPVSP//h2A.Y9Jo5BZn9wIbyAFTs4uwTo7R8RB8MiS', 'BKT', 'profil_4.png', '0812345667', '2025-09-21 14:01:23', 0, ''),
(5, 'ALVIAN', 'alvian@gmail.com', '$2y$10$wOO3huBEjR9GyhtdDw3Z7.RES33vPc/sfvFuiMM156KWVMUxRgXjm', 'CI', '', '08123456672', '2025-09-21 14:38:53', 0, ''),
(7, 'rz', 'rz@gmail.com', '$2y$10$vUudtYfAsBsPcknNPEi8Y.zYCGZAG9FPaK.cPXmvrvcH6NKSzrrru', 'rz', 'default.jpg', '', '2025-09-21 15:37:37', 0, ''),
(8, 'fahra', 'fahra@gmail.com', '$2y$10$v0zTqOEYu2U86q5DFpz.A.PtIzzrhyaA4XTbpSS0jwOvk4sCDyxq6', 'JATWAR MACET', '', '1', '2025-09-21 15:38:52', 0, '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sayurs`
--

CREATE TABLE `sayurs` (
  `id_sayur` int(11) NOT NULL,
  `nama_sayur` varchar(50) NOT NULL,
  `harga_sayur` int(50) NOT NULL,
  `stok_sayur` int(50) NOT NULL,
  `img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sayurs`
--

INSERT INTO `sayurs` (`id_sayur`, `nama_sayur`, `harga_sayur`, `stok_sayur`, `img`) VALUES
(1, 'bayem', 50000, 9, 'bayem.jpg'),
(2, 'kangkung', 10000, 24, 'kangkung.jpg'),
(3, 'kol', 100000, 225, 'kol.jpg'),
(4, 'jagung', 100000, 232, 'jagung.jpg'),
(5, 'Sawi Hijau', 6000, 80, 'sawi_hijau.jpg'),
(6, 'Wortel', 12000, 100, 'wortel.jpg'),
(7, 'Tomat', 9000, 150, 'tomat.jpg'),
(8, 'Timun', 7000, 122, 'timun.jpg'),
(9, 'Buncis', 11000, 80, 'buncis.jpg'),
(10, 'Kacang Panjang', 8000, 100, 'kacang_panjang.jpg'),
(11, 'Labu Siam', 6000, 73, 'labu_siam.jpg'),
(12, 'Bawang Merah', 35000, 72, 'bawang_merah.jpg'),
(13, 'Bawang Putih', 32000, 82, 'bawang_putih.jpg'),
(14, 'Bawang Bombay', 28000, 56, 'bawang_bombay.jpg'),
(15, 'Cabe Merah', 30000, 100, 'cabe_merah.jpg'),
(16, 'Terong Ungu', 8500, 95, 'terong.jpg');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kategori_sayur`
--
ALTER TABLE `kategori_sayur`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `fk_pem` (`id_pembeli`),
  ADD KEY `fk_or` (`id_sayur`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `id_pembeli` (`id_pembeli`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id_item`),
  ADD KEY `id_order` (`id_order`),
  ADD KEY `id_sayur` (`id_sayur`);

--
-- Indeks untuk tabel `pembeli`
--
ALTER TABLE `pembeli`
  ADD PRIMARY KEY (`id_pembeli`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `sayurs`
--
ALTER TABLE `sayurs`
  ADD PRIMARY KEY (`id_sayur`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kategori_sayur`
--
ALTER TABLE `kategori_sayur`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `order`
--
ALTER TABLE `order`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id_item` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `pembeli`
--
ALTER TABLE `pembeli`
  MODIFY `id_pembeli` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `sayurs`
--
ALTER TABLE `sayurs`
  MODIFY `id_sayur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `fk_or` FOREIGN KEY (`id_sayur`) REFERENCES `sayurs` (`id_sayur`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pem` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_pembeli`) REFERENCES `pembeli` (`id_pembeli`);

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`id_sayur`) REFERENCES `sayurs` (`id_sayur`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
