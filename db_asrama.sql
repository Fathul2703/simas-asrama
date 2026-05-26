-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 26 Bulan Mei 2026 pada 12.47
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_asrama`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_piket`
--

CREATE TABLE `jadwal_piket` (
  `id_jadwal` int(11) NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `waktu` varchar(50) NOT NULL,
  `area_tugas` varchar(100) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `status` enum('Selesai','Belum') DEFAULT 'Belum'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_piket`
--

INSERT INTO `jadwal_piket` (`id_jadwal`, `hari`, `waktu`, `area_tugas`, `id_user`, `status`) VALUES
(2, 'Senin', '07:00', 'dapur', 26, 'Belum');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kas_asrama`
--

CREATE TABLE `kas_asrama` (
  `id_kas` int(11) NOT NULL,
  `tipe` enum('Masuk','Keluar') NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kas_asrama`
--

INSERT INTO `kas_asrama` (`id_kas`, `tipe`, `keterangan`, `jumlah`, `tanggal`) VALUES
(1, 'Masuk', 'Iuran Bulanan (Agustus 2026) - MUHAMMAD FATHUL KOHI', 200000, '2026-05-26 07:25:02'),
(2, 'Keluar', 'beli sapu', 20000, '2026-05-26 07:32:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `periode` varchar(50) NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status` enum('Belum Dibayar','Menunggu Verifikasi','Lunas','Ditolak') DEFAULT 'Belum Dibayar',
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_user`, `periode`, `jumlah`, `bukti_bayar`, `status`, `tanggal_upload`) VALUES
(10, 16, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(11, 17, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(12, 18, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(13, 19, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(14, 20, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(15, 21, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(16, 22, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(17, 23, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(18, 24, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(19, 25, 'juli 2026', 200000.00, NULL, 'Belum Dibayar', '2026-05-26 09:48:21'),
(20, 26, 'juli 2026', 200000.00, 'STRUK_20_1779789103.jpeg', 'Menunggu Verifikasi', '2026-05-26 09:51:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id_pengumuman` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id_pengumuman`, `judul`, `isi`, `tanggal_dibuat`) VALUES
(1, 'Kerja Bakti', 'dilakukan pada:\r\nhari : sabtu\r\ntanggal : 2 januari 2026\r\njam : 19:00 WIB', '2026-05-26 05:40:19'),
(2, 'jam malam', '12:00 AM', '2026-05-26 07:23:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Penghuni','Bendahara') NOT NULL,
  `no_kamar` varchar(20) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `kampus` varchar(100) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `no_kamar`, `tanggal_lahir`, `no_hp`, `kampus`, `jurusan`, `semester`, `foto_profil`) VALUES
(3, 'Budi Bendahara', 'bendahara@simas.com', '$2y$10$wNcl8D2fU1hC76.B9G86COWfV20LzbeT6hYvSHeOaW5b5Rkbeo/Kq', 'Bendahara', NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(4, 'admin', 'admin@simas.com', '$2y$10$5SO41M//E/qh7ViDSkvWjOyj6m7W22OuCr9WaBoCokPm.8hm2Tg1S', 'Admin', NULL, '2026-07-14', '0895619496762', '', '', 0, 'default.png'),
(16, 'Dimas Nugroho', 'dimas.nugroho@mail.com', '$2y$10$8v89DaeM247D.rUWWfAnIe1zZ8bX6Xm7t4XfP9t72gfeHqWhKqgO6', 'Penghuni', '2', NULL, NULL, 'UIN Sunan Kalijaga', 'Ilmu Perpustakaan', 2, 'default.png'),
(17, 'Fadli Akbar', 'fadli.akbar@mail.com', '$2y$10$8v89DaeM247D.rUWWfAnIe1zZ8bX6Xm7t4XfP9t72gfeHqWhKqgO6', 'Penghuni', '3', NULL, NULL, 'Universitas Akprind Indonesia', 'Teknik Mesin', 6, 'default.png'),
(18, 'Muhammad Fathul', 'm.fathul@mail.com', '$2y$10$8v89DaeM247D.rUWWfAnIe1zZ8bX6Xm7t4XfP9t72gfeHqWhKqgO6', 'Penghuni', '4', NULL, NULL, 'Universitas Akprind Indonesia', 'Teknik Elektro', 4, 'default.png'),
(19, 'Bintang Saputra', 'bintang.s@mail.com', '$2y$10$8v89DaeM247D.rUWWfAnIe1zZ8bX6Xm7t4XfP9t72gfeHqWhKqgO6', 'Penghuni', '5', NULL, NULL, 'UMY', 'Hubungan Internasional', 2, 'default.png'),
(20, 'Andika Pratama', 'andika.p@mail.com', '$2y$10$vK3NbeKzS8M1FmN0Fm1Fm.bX2I7w2qWbW5G2O0vG2W2G2O2G2O2G2', 'Penghuni', '6', NULL, NULL, 'UNY', 'Pendidikan Teknik Otomotif', 8, 'default.png'),
(21, 'Rizky Ramadhan', 'rizky.ramadhan@mail.com', '$2y$10$8v89DaeM247D.rUWWfAnIe1zZ8bX6Xm7t4XfP9t72gfeHqWhKqgO6', 'Penghuni', '7', NULL, NULL, 'UII', 'Arsitektur', 6, 'default.png'),
(22, 'Fajar Sidiq', 'fajar.sidiq@mail.com', '$2y$10$8v89DaeM247D.rUWWfAnIe1zZ8bX6Xm7t4XfP9t72gfeHqWhKqgO6', 'Penghuni', '8', NULL, NULL, 'Universitas Akprind Indonesia', 'Sistem Informasi', 2, 'default.png'),
(23, 'Hendra Wijaya', 'hendra.w@mail.com', '$2y$10$8v89DaeM247D.rUWWfAnIe1zZ8bX6Xm7t4XfP9t72gfeHqWhKqgO6', 'Penghuni', '9', NULL, NULL, 'UGM', 'Hukum', 4, 'default.png'),
(24, 'Aditya Pratama', 'aditya.p@mail.com', '$2y$10$8v89DaeM247D.rUWWfAnIe1zZ8bX6Xm7t4XfP9t72gfeHqWhKqgO6', 'Penghuni', '10', NULL, NULL, 'Universitas Akprind Indonesia', 'Teknik Kimia', 6, 'default.png'),
(25, 'riski', 'riski@gmail.com', '$2y$10$E3LZtOpUKeNIdXipCgc5fu5MAKXbUKQUjc.zgCNVm1pxcSClziv9u', 'Penghuni', '12', NULL, NULL, NULL, NULL, NULL, 'default.png'),
(26, 'MUHAMMAD FATHUL KOHIR', 'saya272003@gmail.com', '$2y$10$Ps7StR6i1NgjBArNnNyUpuj2r11w7dwaEdcgiHecm1esgvwi8ckCW', 'Penghuni', '13', NULL, '0895619496762', '', '', 4, 'foto_26_1779788806.jpeg'),
(27, 'ronaldo', 'ronaldo@gmail.com', '$2y$10$loQk9iVAQZ7bJTsu/IGaqesPeo/.y7cs1l5ba0GK3hS9tBsd2PIye', 'Penghuni', '14', NULL, NULL, NULL, NULL, NULL, 'default.png');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `jadwal_piket`
--
ALTER TABLE `jadwal_piket`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `kas_asrama`
--
ALTER TABLE `kas_asrama`
  ADD PRIMARY KEY (`id_kas`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id_pengumuman`);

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
-- AUTO_INCREMENT untuk tabel `jadwal_piket`
--
ALTER TABLE `jadwal_piket`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `kas_asrama`
--
ALTER TABLE `kas_asrama`
  MODIFY `id_kas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id_pengumuman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `jadwal_piket`
--
ALTER TABLE `jadwal_piket`
  ADD CONSTRAINT `jadwal_piket_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
