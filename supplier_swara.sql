-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Des 2025 pada 06.18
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
-- Database: `supplier_swara`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `kode_kriteria` varchar(5) NOT NULL,
  `nama_kriteria` varchar(100) NOT NULL,
  `jenis` enum('Benefit','Cost') NOT NULL DEFAULT 'Benefit',
  `urutan` int(11) NOT NULL,
  `nilai_sj` double NOT NULL DEFAULT 0,
  `bobot` double NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `kode_kriteria`, `nama_kriteria`, `jenis`, `urutan`, `nilai_sj`, `bobot`) VALUES
(1, 'C1', 'Harga', 'Cost', 1, 0, 0.26013725794211),
(2, 'C2', 'Kualitas Barang', 'Benefit', 2, 0.2, 0.21678104828509),
(3, 'C3', 'Ketepatan Pengiriman', 'Benefit', 3, 0.15, 0.18850525937834),
(4, 'C4', 'Ketersediaan Stok', 'Benefit', 4, 0.1, 0.17136841761667),
(5, 'C5', 'Pelayanan', 'Benefit', 5, 0.05, 0.16320801677778);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_supplier`
--

CREATE TABLE `nilai_supplier` (
  `id_nilai` int(11) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `nilai_supplier`
--

INSERT INTO `nilai_supplier` (`id_nilai`, `id_supplier`, `id_kriteria`, `nilai`) VALUES
(1, 1, 5, 5),
(2, 1, 4, 4),
(3, 1, 3, 4),
(4, 1, 2, 5),
(5, 1, 1, 4),
(6, 2, 5, 4),
(7, 2, 4, 4),
(8, 2, 3, 3),
(9, 2, 2, 4),
(10, 2, 1, 5),
(11, 3, 5, 3),
(12, 3, 4, 5),
(13, 3, 3, 5),
(14, 3, 2, 4),
(15, 3, 1, 3),
(16, 4, 5, 4),
(17, 4, 4, 3),
(18, 4, 3, 4),
(19, 4, 2, 5),
(20, 4, 1, 4),
(21, 5, 5, 3),
(22, 5, 4, 4),
(23, 5, 3, 4),
(24, 5, 2, 3),
(25, 5, 1, 5),
(32, 6, 1, 3),
(33, 6, 2, 3),
(34, 6, 3, 3),
(35, 6, 4, 3),
(36, 6, 5, 3),
(37, 8, 1, 3),
(38, 8, 2, 4),
(39, 8, 3, 4),
(40, 8, 4, 2),
(41, 8, 5, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `kode_supplier` varchar(5) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `kode_supplier`, `nama_supplier`, `alamat`) VALUES
(1, 'S1', 'CV Kolaka Jaya Sejahtera', 'Kolaka'),
(2, 'S2', 'UD Mekar Abadi', 'Kolaka Utara'),
(3, 'S3', 'Toko Grosir Nusantara', 'Kolaka'),
(4, 'S4', 'CV Sultra Mandiri', 'Pomalaa'),
(5, 'S5', 'UD Bintang Timur', 'Kolaka Timur'),
(6, 'S6', 'toko nya anto', 'anawoi'),
(8, 's7', 'toko nya siapa', 'kolaka');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`),
  ADD UNIQUE KEY `uk_kode_kriteria` (`kode_kriteria`);

--
-- Indeks untuk tabel `nilai_supplier`
--
ALTER TABLE `nilai_supplier`
  ADD PRIMARY KEY (`id_nilai`),
  ADD KEY `id_supplier` (`id_supplier`),
  ADD KEY `id_kriteria` (`id_kriteria`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`),
  ADD UNIQUE KEY `uk_kode_supplier` (`kode_supplier`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `nilai_supplier`
--
ALTER TABLE `nilai_supplier`
  MODIFY `id_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `nilai_supplier`
--
ALTER TABLE `nilai_supplier`
  ADD CONSTRAINT `nilai_supplier_ibfk_1` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_supplier_ibfk_2` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id_kriteria`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
