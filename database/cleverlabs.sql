-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2021 at 02:16 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cleverlabs`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(20) NOT NULL,
  `nama_admin` varchar(60) NOT NULL,
  `alamat_admin` text NOT NULL,
  `hp_admin` varchar(15) NOT NULL,
  `email_admin` varchar(30) NOT NULL,
  `foto_admin` text NOT NULL,
  `username_admin` varchar(50) NOT NULL,
  `password_admin` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `alamat_admin`, `hp_admin`, `email_admin`, `foto_admin`, `username_admin`, `password_admin`) VALUES
(1, 'Admin', 'alamat', '085102307654', 'email@gmail.com', 'default.jpg', 'admin', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92'),
(3, 'Vikky ', 'Tomohon', '08956023533', 'kenshinemor11@gmail.com', 'IMG_20201223_160506.jpg', 'Vikky', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92');

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas`
--

CREATE TABLE `aktivitas` (
  `id_aktivitas` int(10) NOT NULL,
  `idp_pro` int(5) NOT NULL,
  `idp_tim` int(5) NOT NULL,
  `nama_aktivitas` text NOT NULL,
  `catatan_aktivitas` text DEFAULT NULL,
  `tanggalselesai_aktivitas` date DEFAULT NULL,
  `status_aktivitas` enum('0','1','2') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `aktivitas`
--

INSERT INTO `aktivitas` (`id_aktivitas`, `idp_pro`, `idp_tim`, `nama_aktivitas`, `catatan_aktivitas`, `tanggalselesai_aktivitas`, `status_aktivitas`) VALUES
(23, 15, 38, 'implementasi', 'selesai', '2021-12-13', '0'),
(24, 15, 39, 'desain interface', 'a', '2021-12-14', '1'),
(25, 15, 37, 'analisis', 'sudah', '2021-12-13', '0'),
(27, 15, 40, 'tes aplikasi', NULL, NULL, '0'),
(28, 15, 39, 'desain database', NULL, NULL, '0'),
(29, 16, 41, 'analisis', 'sudah', '2021-12-15', '1'),
(30, 16, 43, 'membuat perancangan', 'selesai', '2021-12-15', '1'),
(31, 16, 42, 'mengimplementasi', 'selesai', '2021-12-15', '1'),
(32, 16, 44, 'tes aplikasi', NULL, NULL, '0'),
(33, 16, 41, 'analisis database', NULL, NULL, '0');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(20) NOT NULL,
  `nama_kategori` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(8, 'Desktop'),
(9, 'Mobile'),
(10, 'Website');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id_keahlian` int(10) NOT NULL,
  `nama_keahlian` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id_keahlian`, `nama_keahlian`) VALUES
(2, 'Programmer'),
(3, 'UI/UX'),
(4, 'Sistem Analis'),
(5, 'Project Manager'),
(6, 'Tester'),
(7, 'Direktur');

-- --------------------------------------------------------

--
-- Table structure for table `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id_konsultasi` int(20) NOT NULL,
  `nama_konsultasi` varchar(50) NOT NULL,
  `email_konsultasi` text NOT NULL,
  `hp_konsultasi` varchar(13) NOT NULL,
  `pesan_konsultasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `konsultasi`
--

INSERT INTO `konsultasi` (`id_konsultasi`, `nama_konsultasi`, `email_konsultasi`, `hp_konsultasi`, `pesan_konsultasi`) VALUES
(8, 'Koki Eudora', 'Koki@gamil.com', '0895602353', 'Berapa untuk biaya pembuatan aplikasi?'),
(9, 'Niryani Suri', 'Niryani@gmail.com', '08956023332', 'apakah bisa membuat aplikasi sistem informasi ?\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(10) NOT NULL,
  `idn_aktivitas` int(10) NOT NULL,
  `idn_pengguna` int(11) NOT NULL,
  `idn_proyek` int(11) NOT NULL,
  `status_notifikasi` int(11) NOT NULL,
  `isi_notifikasi` text NOT NULL,
  `waktu_notifikasi` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id_notifikasi`, `idn_aktivitas`, `idn_pengguna`, `idn_proyek`, `status_notifikasi`, `isi_notifikasi`, `waktu_notifikasi`) VALUES
(20, 24, 31, 15, 0, 'Designer telah menyelesaikan <strong>desain interface</strong> pada proyek Aplikasi Pemesanan Makanan', '2021-12-14 00:24:13'),
(21, 29, 33, 16, 0, 'Sistem Analis telah menyelesaikan <strong>analisis</strong> pada proyek Aplikasi perhitungan', '2021-12-15 05:18:27'),
(22, 30, 31, 16, 0, 'Designer telah menyelesaikan <strong>membuat perancangan</strong> pada proyek Aplikasi perhitungan', '2021-12-15 05:27:12'),
(23, 31, 30, 16, 0, 'Programmer telah menyelesaikan <strong>mengimplementasi</strong> pada proyek Aplikasi perhitungan', '2021-12-15 21:05:19');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(20) NOT NULL,
  `nama_pengguna` varchar(50) NOT NULL,
  `nik_pengguna` bigint(16) NOT NULL,
  `idp_keahlian` text DEFAULT NULL,
  `alamat_pengguna` text NOT NULL,
  `hp_pengguna` varchar(15) NOT NULL,
  `email_pengguna` varchar(50) NOT NULL,
  `foto_pengguna` varchar(200) NOT NULL,
  `username_pengguna` varchar(20) NOT NULL,
  `password_pengguna` text NOT NULL,
  `tahunmasuk_pengguna` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama_pengguna`, `nik_pengguna`, `idp_keahlian`, `alamat_pengguna`, `hp_pengguna`, `email_pengguna`, `foto_pengguna`, `username_pengguna`, `password_pengguna`, `tahunmasuk_pengguna`) VALUES
(29, 'Direktur', 7073032211000002, '7', 'manado', '0895602353353', 'direktur@gmail.com', '8.jpg', 'direktur', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2020),
(30, 'Programmer', 7073032211000002, '2', 'malalayang', '0895602353353', 'programmer@gmail.com', '7.jpg', 'programmer', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2022),
(31, 'Designer', 7073032211000002, '3', 'banjer', '0895602353353', 'desainer@gmail.com', '4.jpg', 'designer', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2021),
(32, 'tester', 7073032211000002, '6', 'malalayang', '0895602353353', 'tester@gmail.com', '2.jpg', 'tester', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2020),
(33, 'Sistem Analis', 7073032211000002, '4', 'tomohon', '0895602353353', 'analis@gmail.com', '5.jpg', 'analis', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2021),
(34, 'Project Manager', 7073032211000002, '5', 'kayau', '0895602353353', 'manager@gmail.com', '3.jpg', 'manager', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2020),
(35, 'Project Manager 2', 7073032211000002, '5', 'manado', '0895602353353', 'manager2@gmail.com', '8.jpg', 'manager2', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2020),
(36, 'Project Manager 3', 7073032211000002, '5', 'kaskasen', '0895602353353', 'manager3@gmail.com', '1.jpg', 'manager3', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2021),
(37, 'Programmer 2', 7073032211000002, '2', 'cikarang', '0895602353353', 'programmer2@gmail.com', 'PicsArt_11-10-12.28.21.jpg', 'programmer2', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 2020);

-- --------------------------------------------------------

--
-- Table structure for table `permintaan`
--

CREATE TABLE `permintaan` (
  `id_permintaan` int(20) NOT NULL,
  `nama_pelanggan` varchar(25) NOT NULL,
  `hp_pelanggan` varchar(15) NOT NULL,
  `email_pelanggan` varchar(50) NOT NULL,
  `alamat_pelanggan` text NOT NULL,
  `ktp_pelanggan` varchar(200) NOT NULL,
  `namaaplikasi_pelanggan` text NOT NULL,
  `platform_pelanggan` set('Website','Mobile','Desktop') NOT NULL,
  `tujuan_pelanggan` text NOT NULL,
  `pengguna_pelanggan` text NOT NULL,
  `fitur_pelanggan` varchar(500) NOT NULL,
  `deskripsi_pelanggan` varchar(500) NOT NULL,
  `status_pelanggan` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `permintaan`
--

INSERT INTO `permintaan` (`id_permintaan`, `nama_pelanggan`, `hp_pelanggan`, `email_pelanggan`, `alamat_pelanggan`, `ktp_pelanggan`, `namaaplikasi_pelanggan`, `platform_pelanggan`, `tujuan_pelanggan`, `pengguna_pelanggan`, `fitur_pelanggan`, `deskripsi_pelanggan`, `status_pelanggan`) VALUES
(36, 'Stanly', '0895602353353', 'stanly@gmail.com', 'kaskasen', '41efaebb5fb1ca208ee2e002e14ffbb5.jpg', 'Aplikasi Pemesanan Makanan', 'Website', 'aaaaa', 'sssss', 'ddddd', 'fffffff', '1'),
(37, 'mey', '0895602353353', 'mey@gmail.com', 'kaskasen', '41efaebb5fb1ca208ee2e002e14ffbb5.jpg', 'Aplikasi perhitungan', 'Desktop', 'aaaa', 'ssss', 'eeee', 'rrrrr', '1'),
(38, 'Iyana Olivia', '0895602353353', 'Iyanaolivia@gmail.com', 'Bitung', 'WhatsApp Image 2021-12-15 at 04.35.23.jpeg', 'Aplikasi Sensus penduduk', 'Website,Mobile', 'Untuk mensensus penduduk yang ada di kota manado', 'admin, penduduk', 'pendataan, perhitungan', 'aplikasi ini digunakan dalam kota manado\r\n', '0'),
(39, 'Jesika Kali', '081223332154', 'jeskali@gmail.com', 'Malalayang', 'WhatsApp Image 2021-12-15 at 04.35.23.jpeg', 'Aplikasi Diagnosa Penyakit', 'Website', 'Untuk mendiagnosa awal penyakit yang dialami pasien', 'Perwat, dokter', 'pendataan pasient, diagnosa penyakit', 'aplikasi ini digunkan di puskesmas malalayang', '1'),
(41, 'Bryen Sipo', '08882334322', 'bryen@gmail.com', 'sindulang', 'WhatsApp Image 2021-12-15 at 04.35.23.jpeg', 'Aplikasi Mendata Pembeli', 'Desktop', 'Untuk mendata pembeli yang datang ', 'pengguna, admin', 'Pendataan, login, pembayaran', 'Aplikasi ini digunakan di bidang penjualan barang di toko\r\n', '0');

-- --------------------------------------------------------

--
-- Table structure for table `portofolio`
--

CREATE TABLE `portofolio` (
  `id_portofolio` int(20) NOT NULL,
  `nama_portofolio` varchar(100) NOT NULL,
  `icon_portofolio` varchar(200) NOT NULL,
  `idp_kategori` varchar(60) DEFAULT NULL,
  `keterangan_portofolio` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `portofolio`
--

INSERT INTO `portofolio` (`id_portofolio`, `nama_portofolio`, `icon_portofolio`, `idp_kategori`, `keterangan_portofolio`) VALUES
(16, 'Akses Bang Dali', 'aksesbangdali.jpg', '9', 'https://play.google.com/store/apps/details?id=id.cleverlabs.aksesbangdali'),
(17, 'Si tali merah', 'sitalimerah.jpg', '10', 'maengket.cleverlabs.id'),
(18, 'MANJOKASULUT', 'manjokasulut.jpg', '9', 'https://play.google.com/store/apps/details?id=id.cleverlabs.manjokasulut'),
(19, 'Gbula', 'gbula.jpg', '10', 'guestbook.cleverlabs.id'),
(20, 'Sinergi', 'sinergi.jpg', '9', ',');

-- --------------------------------------------------------

--
-- Table structure for table `proyek`
--

CREATE TABLE `proyek` (
  `id_pro` int(20) NOT NULL,
  `idp_permintaan` int(20) NOT NULL,
  `nama_pro` varchar(250) NOT NULL,
  `tanggalmulai_pro` date NOT NULL,
  `lamapembuatan_pro` int(11) NOT NULL,
  `deadline_pro` date NOT NULL,
  `biaya_pro` bigint(50) NOT NULL,
  `projectmanager_pro` int(3) DEFAULT NULL,
  `catatan_pro` text DEFAULT NULL,
  `status_pro` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `proyek`
--

INSERT INTO `proyek` (`id_pro`, `idp_permintaan`, `nama_pro`, `tanggalmulai_pro`, `lamapembuatan_pro`, `deadline_pro`, `biaya_pro`, `projectmanager_pro`, `catatan_pro`, `status_pro`) VALUES
(15, 36, 'Aplikasi Pemesanan Makanan', '2021-12-01', 4, '2021-12-23', 20000000, 34, 'kerjakan\r\n', 2),
(16, 37, 'Aplikasi perhitungan', '2021-12-01', 3, '2022-01-13', 34444444, 36, 'dsd', 2),
(17, 39, 'Aplikasi Diagnosa Penyakit', '2021-09-01', 10, '2021-12-01', 1400, 34, '', 2);

-- --------------------------------------------------------

--
-- Table structure for table `proyek_tim`
--

CREATE TABLE `proyek_tim` (
  `id_tim` int(10) NOT NULL,
  `idp_pro` int(5) NOT NULL,
  `idp_pengguna` int(5) NOT NULL,
  `job_tim` varchar(50) NOT NULL,
  `status_tim` enum('0','1') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `proyek_tim`
--

INSERT INTO `proyek_tim` (`id_tim`, `idp_pro`, `idp_pengguna`, `job_tim`, `status_tim`) VALUES
(37, 15, 33, 'System Analyst', '0'),
(38, 15, 30, 'Programmer', '0'),
(39, 15, 31, 'UI/UX', '0'),
(40, 15, 32, 'Application Tester', '0'),
(41, 16, 33, 'System Analyst', '0'),
(42, 16, 30, 'Programmer', '0'),
(43, 16, 31, 'UI/UX', '0'),
(44, 16, 32, 'Application Tester', '0'),
(45, 17, 33, 'Sistem Analis', '0'),
(46, 17, 30, 'Programmer', '0'),
(47, 17, 31, 'UI/UX', '0'),
(48, 17, 32, 'Tester Aplikasi', '0');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `aktivitas`
--
ALTER TABLE `aktivitas`
  ADD PRIMARY KEY (`id_aktivitas`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id_keahlian`);

--
-- Indexes for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id_konsultasi`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indexes for table `permintaan`
--
ALTER TABLE `permintaan`
  ADD PRIMARY KEY (`id_permintaan`);

--
-- Indexes for table `portofolio`
--
ALTER TABLE `portofolio`
  ADD PRIMARY KEY (`id_portofolio`);

--
-- Indexes for table `proyek`
--
ALTER TABLE `proyek`
  ADD PRIMARY KEY (`id_pro`);

--
-- Indexes for table `proyek_tim`
--
ALTER TABLE `proyek_tim`
  ADD PRIMARY KEY (`id_tim`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `aktivitas`
--
ALTER TABLE `aktivitas`
  MODIFY `id_aktivitas` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id_keahlian` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id_konsultasi` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `permintaan`
--
ALTER TABLE `permintaan`
  MODIFY `id_permintaan` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `portofolio`
--
ALTER TABLE `portofolio`
  MODIFY `id_portofolio` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `proyek`
--
ALTER TABLE `proyek`
  MODIFY `id_pro` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `proyek_tim`
--
ALTER TABLE `proyek_tim`
  MODIFY `id_tim` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
