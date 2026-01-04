-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jan 2026 pada 15.14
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
-- Database: `db_studio_musik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_studio` int(11) DEFAULT NULL,
  `tgl_booking` date DEFAULT NULL,
  `jam_mulai` time DEFAULT NULL,
  `durasi` int(11) DEFAULT NULL,
  `total_bayar` int(11) DEFAULT NULL,
  `status_pembayaran` enum('pending','lunas','dibatalkan') DEFAULT 'pending',
  `metode_pembayaran` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id_booking`, `id_user`, `id_studio`, `tgl_booking`, `jam_mulai`, `durasi`, `total_bayar`, `status_pembayaran`, `metode_pembayaran`) VALUES
(1, 1, 1, '2025-12-31', '19:00:00', 1, 80000, 'pending', ''),
(2, 1, 1, '2025-12-30', '13:00:00', 1, 80000, 'pending', 'transfer'),
(3, 1, 4, '2026-01-01', '20:00:00', 2, 260000, 'pending', 'cash'),
(4, 3, 5, '2026-01-07', '08:00:00', 1, 180000, 'pending', 'cash'),
(5, 3, 5, '2026-01-09', '11:00:00', 3, 540000, 'pending', 'cash'),
(6, 1, 4, '2026-01-12', '08:00:00', 1, 130000, 'pending', 'transfer'),
(7, 3, 1, '2026-01-08', '13:00:00', 3, 240000, 'pending', 'transfer'),
(8, 3, 4, '2026-01-30', '08:00:00', 3, 390000, 'pending', 'transfer'),
(9, 3, 4, '2026-01-08', '08:00:00', 1, 130000, 'pending', 'transfer');

-- --------------------------------------------------------

--
-- Struktur dari tabel `studio`
--

CREATE TABLE `studio` (
  `id_studio` int(11) NOT NULL,
  `nama_studio` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_per_jam` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','penuh') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `studio`
--

INSERT INTO `studio` (`id_studio`, `nama_studio`, `deskripsi`, `harga_per_jam`, `foto`, `status`) VALUES
(1, 'NET\'STUDIO: Core Room', 'A sleek, budget-friendly creative den designed for high-energy rehearsals and daily jam sessions.', 80000, 'basic.jpg', 'tersedia'),
(4, 'NET\'STUDIO: Ambient Room', 'Your go-to professional space with balanced acoustics and top-tier sound for the perfect band practice.', 130000, '4.jpg', 'tersedia'),
(5, 'NET\'STUDIO: Zenith Suite', 'The ultimate premium stage featuring world-class gear and an exclusive vibe for pro-level sessions.', 180000, '6.jpg', 'tersedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `telepon`, `alamat`, `role`) VALUES
(1, 'nadia', 'nadiyahsyahidah16@upi.edu', '$2y$10$vYIW2X80whVuNIp9fTLhBuuDKIuuVi3wgaNdOnUEawDKyONJDSt5i', NULL, NULL, 'admin'),
(2, 'nana', 'nana1212@gmail.com', '$2y$10$x6dRiWscslY3.FV8M4Uy9eGwlAH9XSwuP2.frRG/819R5yB5IFhgO', NULL, NULL, 'user'),
(3, 'jack', 'jack123@gmail.com', '$2y$10$rduqw0LjGdAfUwHolAErwOfaaZ6TmlcRPiBqF/6Tiz4983/q9hjtC', NULL, NULL, 'user'),
(4, 'nathan', 'nathan23@gmail.com', '$2y$10$xehJxL0i6BSDZqQNywjqtuUrSCNzT3L664xTpfZD5g9Ql9s50/Kr2', NULL, NULL, 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_studio` (`id_studio`);

--
-- Indeks untuk tabel `studio`
--
ALTER TABLE `studio`
  ADD PRIMARY KEY (`id_studio`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `studio`
--
ALTER TABLE `studio`
  MODIFY `id_studio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`id_studio`) REFERENCES `studio` (`id_studio`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
