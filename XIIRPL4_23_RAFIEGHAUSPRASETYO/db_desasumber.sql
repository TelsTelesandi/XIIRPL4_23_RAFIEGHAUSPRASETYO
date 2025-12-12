-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 12, 2025 at 03:47 AM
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
-- Database: `db_desasumber`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `kategori`, `created_at`, `updated_at`) VALUES
(1, 'Pelantikan Pj Kepala Desa Baru, Ibu Ike Rahmawati Resmi Menjabat', 'Tambun Selatan, 1 Agustus 2025 – Pemerintah Kecamatan Tambun Selatan resmi melantik dan mengambil sumpah Penjabat Kepala Desa Sumberjaya  yang berlangsung khidmat pada hari Jumat (1/8) di Aula Kantor Kecamatan Tambun Selatan,di hadiri camat tambun selatan ,babinsa, perangkat desa, tokoh masyarakat serta warga setempat. Penjabat (Pj) Kepala Desa Sumberjaya yang dilantik,Ike Rahmawati. SE.,M.SI Pj Kepala Desa sumber jaya tambun selatan,Pelantikan ini dilakukan berdasarkan Surat Keputusan Bupati Bekasi  tentang Pengangkatan Penjabat Kepala Desa Sumberjaya Kecamatan Tambun Selatan. Camat Tambun Selatan,Drs Sopian Hadi,MM. bertindak langsung sebagai pejabat yang melantik. Dalam sambutannya, beliau menyampaikan ucapan selamat kepada penjabat yang baru dilantik serta menekankan pentingnya menjaga integritas, netralitas, dan pelayanan kepada masyarakat selama masa jabatan. \\\"Penjabat Kepala Desa diharapkan dapat menjalankan tugas-tugas pemerintahan desa dengan penuh tanggung jawab,memajukan desa,serta memastikan roda pemerintahan dan pelayanan publik tetap berjalan dengan baik hingga terpilihnya kepala desa definitif,\\\" ujar Camat Tambun Selatan. Dengan pelantikan ini, diharapkan Penjabat Kepala Desa dapat segera melaksanakan koordinasi dengan perangkat desa dan lembaga kemasyarakatan desa untuk menyusun program kerja prioritas yang mendukung pembangunan dan kesejahteraan masyarakat dan memajukan Desa Sumberjaya.', '690d629587da5.jpeg', 'Pelantikan', '2025-11-04 04:23:52', '2025-11-07 03:11:56'),
(4, 'Kerja Bakti Desa sumberjaya', 'fsf', '6930e06e8323d.jpg', 'Kegiatan', '2025-12-04 01:14:22', '2025-12-04 01:14:22');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text,
  `gambar` varchar(255) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `deskripsi`, `gambar`, `kategori`, `created_at`) VALUES
(4, 'Kerja Bakti Desa', 'Tes1234', '69097f9015640.png', NULL, '2025-11-04 04:22:40'),
(5, 'Rapat Mingguan Desa Sumberjaya Bahas Permohonan Pencairan APBDes Tahap II', 'Rapat Mingguan Desa', '690d67ebae07e.jpg', NULL, '2025-11-07 03:30:51'),
(6, 'Pelantikan Pj Kepala Desa Baru, Ibu Ike Rahmawati Resmi Menjabat', 'Pelantikan PJ Kepala Desa Baru', '690d682112538.jpeg', NULL, '2025-11-07 03:31:45'),
(7, 'Pegawai Pemerintahan Desa Sumberjaya', 'Pegawai Pemerintahan', '690d686b02f71.jpg', NULL, '2025-11-07 03:32:59');

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('pending','proses','selesai') DEFAULT 'pending',
  `tanggapan` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengaduan`
--

INSERT INTO `pengaduan` (`id`, `user_id`, `judul`, `isi`, `foto`, `status`, `tanggapan`, `created_at`, `updated_at`, `latitude`, `longitude`) VALUES
(2, 4, 'Kerusakan Jalan', 'Ada kerusakan jalan di jalan raya sumberjaya dan jalan raya puri cendana', 'pengaduan_1764593587_activitydiagramjurnal.drawio (3).png', 'selesai', 'Pengerjaan sudah selesai\r\n', '2025-12-01 12:53:07', '2025-12-01 12:55:05', NULL, NULL),
(6, 4, 'Tes 1234', 'Tes', NULL, 'proses', 'Sedang Di benerin', '2025-12-03 04:41:25', '2025-12-05 06:50:25', '-6.25320940', '107.06071440'),
(9, 4, 'T', 'few', NULL, 'pending', NULL, '2025-12-04 06:00:18', '2025-12-04 06:00:18', NULL, NULL),
(10, 4, 'T', 'BGDBDB', NULL, 'pending', NULL, '2025-12-04 06:27:12', '2025-12-04 06:27:12', '-6.20625900', '106.83023400'),
(11, 4, 'Kerja Bakti Desa sumberjaya', 'efwewfe', NULL, 'pending', NULL, '2025-12-04 06:28:38', '2025-12-04 06:28:38', '-6.20625900', '106.83023400');

-- --------------------------------------------------------

--
-- Table structure for table `surat`
--

CREATE TABLE `surat` (
  `id` int NOT NULL,
  `nik_pemohon` varchar(50) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(20) DEFAULT NULL,
  `agama` varchar(50) DEFAULT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `nama_usaha` varchar(255) DEFAULT NULL,
  `alamat_usaha` text,
  `jenis_usaha` varchar(100) DEFAULT NULL,
  `tanggal_kematian` date DEFAULT NULL,
  `sebab_kematian` varchar(255) DEFAULT NULL,
  `tempat_kematian` varchar(255) DEFAULT NULL,
  `alamat` text,
  `nama_pemohon` varchar(100) DEFAULT NULL,
  `user_id` int NOT NULL,
  `jenis_surat` varchar(100) NOT NULL,
  `nomer_surat` varchar(50) DEFAULT NULL,
  `nomor_surat` varchar(50) DEFAULT NULL,
  `keperluan` text NOT NULL,
  `ktp` varchar(255) DEFAULT NULL,
  `kk` varchar(255) DEFAULT NULL,
  `persyaratan_tambahan` text,
  `surat_pengantar_rt` varchar(255) DEFAULT NULL,
  `surat_pernyataan` varchar(255) DEFAULT NULL,
  `dokumen_pendukung` varchar(255) DEFAULT NULL,
  `status` enum('pending','proses','selesai','ditolak') DEFAULT 'pending',
  `catatan` text,
  `file_surat_selesai` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `alasan_penolakan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `surat`
--

INSERT INTO `surat` (`id`, `nik_pemohon`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `pekerjaan`, `nama_usaha`, `alamat_usaha`, `jenis_usaha`, `tanggal_kematian`, `sebab_kematian`, `tempat_kematian`, `alamat`, `nama_pemohon`, `user_id`, `jenis_surat`, `nomer_surat`, `nomor_surat`, `keperluan`, `ktp`, `kk`, `persyaratan_tambahan`, `surat_pengantar_rt`, `surat_pernyataan`, `dokumen_pendukung`, `status`, `catatan`, `file_surat_selesai`, `created_at`, `updated_at`, `alasan_penolakan`) VALUES
(2, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Domisili', NULL, NULL, 'Membuat KK baru', 'ktp_1764379937_contoh ktp.jpg', 'kk_1764379937_contoh kk.jpg', NULL, 'pengantar_1764379937_contoh surat pengantar.jpg', NULL, NULL, 'selesai', NULL, '692a9582837e2_surat.docx', '2025-11-29 01:32:17', '2025-11-29 06:41:06', NULL),
(4, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', NULL, NULL, 'Tes', 'ktp_1764503750_contoh ktp.jpg', 'kk_1764503750_contoh kk.jpg', NULL, 'pengantar_1764503750_contoh surat pengantar.jpg', NULL, 'tambahan_1764503750_MySQL-Logo.png', 'ditolak', NULL, NULL, '2025-11-30 11:55:50', '2025-11-30 11:56:18', 'Kurang berkas nya'),
(6, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', NULL, NULL, 'Mengajukan Pinjaman Bank', 'ktp_1764507684_contoh ktp.jpg', 'kk_1764507684_contoh kk.jpg', NULL, 'pengantar_1764507684_contoh surat pengantar.jpg', NULL, 'tambahan_1764507684_logovscode.png', 'selesai', NULL, '6_692c40380a7ef_surat.docx', '2025-11-30 13:01:24', '2025-11-30 13:01:44', ''),
(7, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', NULL, NULL, 'Pengajuan Rumah', 'ktp_1764508444_contoh ktp.jpg', 'kk_1764508444_contoh kk.jpg', NULL, 'pengantar_1764508444_contoh surat pengantar.jpg', NULL, 'tambahan_1764508444_Gedung-MPR.jpg', 'selesai', NULL, '7_692c432ce563a_surat.docx', '2025-11-30 13:14:04', '2025-11-30 13:14:21', ''),
(8, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', NULL, NULL, 'Membuat KK', 'ktp_1764552984_contoh ktp.jpg', 'kk_1764552984_contoh kk.jpg', NULL, 'pengantar_1764552984_contoh surat pengantar.jpg', NULL, 'tambahan_1764552984_mu0.jpg', 'selesai', NULL, '8_692cf130c8aeb_surat.docx', '2025-12-01 01:36:24', '2025-12-01 01:36:48', ''),
(9, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', '1', NULL, 'Mengajukan pinjaman bank', 'ktp_1764553989_contoh ktp.jpg', 'kk_1764553989_contoh kk.jpg', NULL, 'pengantar_1764553989_contoh surat pengantar.jpg', NULL, 'tambahan_1764553989_langkahkerjajurnal.drawio.png', 'selesai', NULL, '9_692cf5c019145_surat.docx', '2025-12-01 01:53:09', '2025-12-01 01:56:16', ''),
(10, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', '2', NULL, 'Mengajukan Pembelian Rumah', 'ktp_1764554374_contoh ktp.jpg', 'kk_1764554374_contoh kk.jpg', NULL, 'pengantar_1764554374_contoh surat pengantar.jpg', NULL, 'tambahan_1764554374_logo.png', 'selesai', NULL, '10_692cf69660e05_surat.docx', '2025-12-01 01:59:34', '2025-12-01 01:59:50', ''),
(11, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', '3', NULL, 'Pengajuan Hutang', 'ktp_1764554723_contoh ktp.jpg', 'kk_1764554723_contoh kk.jpg', NULL, 'pengantar_1764554723_contoh surat pengantar.jpg', NULL, 'tambahan_1764554723_images-removebg-preview.png', 'selesai', NULL, '11_692cf7f339046_surat.docx', '2025-12-01 02:05:23', '2025-12-01 02:05:39', ''),
(13, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', NULL, NULL, NULL, NULL, NULL, NULL, 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Domisili', '2', NULL, 'Pindah KK', 'ktp_1764573005_contoh ktp.jpg', 'kk_1764573005_contoh kk.jpg', NULL, 'pengantar_1764573005_contoh surat pengantar.jpg', NULL, NULL, 'selesai', NULL, '13_692d3fa6f1e7a_surat.docx', '2025-12-01 07:10:05', '2025-12-01 07:11:35', ''),
(14, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', 'Warung Rafie', 'Perumahan puri cendana blok F 18 No 31 Rt 001 Rw 048 Desa Sumberjaya, Kecamatan Tambun Selatan', 'Warung Sembako', NULL, '', '', 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Usaha', '1', NULL, 'Mengajukan pinjaman bank', 'ktp_1764590013_contoh ktp.jpg', 'kk_1764590013_contoh kk.jpg', NULL, 'pengantar_1764590013_contoh surat pengantar.jpg', NULL, 'tambahan_1764590013_langkahkerjajurnalfix.drawio (1).png', 'selesai', NULL, '14_692d822a6e638_surat.docx', '2025-12-01 11:53:33', '2025-12-01 11:55:22', ''),
(15, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', '2025-11-05', 'Sakit', 'Rumah', 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Kematian', '1', NULL, 'Pembuatan Akte Kematian', 'ktp_1764590343_contoh ktp.jpg', 'kk_1764590343_contoh kk.jpg', NULL, 'pengantar_1764590343_contoh surat pengantar.jpg', NULL, 'tambahan_1764590343_MySQL-Logo.png', 'selesai', NULL, '15_692d83224f4a5_surat.docx', '2025-12-01 11:59:03', '2025-12-01 11:59:30', ''),
(16, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', NULL, '', '', 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', '4', NULL, 'Tes', 'ktp_1764593016_dfdjurnal fix.drawio.png', 'kk_1764593016_activitydiagramadminjurnal.drawio (1).png', NULL, 'pengantar_1764593016_contoh ktp.jpg', NULL, 'tambahan_1764593016_laragonlogo.jpeg', 'selesai', NULL, '16_6932308727b18_surat.docx', '2025-12-01 12:43:36', '2025-12-05 01:08:23', ''),
(17, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', NULL, '', '', 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Domisili', '3', NULL, 'Tes', 'ktp_1764908519_ERDJURNALfix.drawio.png', 'kk_1764908519_dfdjurnal.drawio.png', NULL, 'pengantar_1764908519_web-student-login-img.png', NULL, NULL, 'ditolak', NULL, NULL, '2025-12-05 04:21:59', '2025-12-05 05:41:03', 'Berkas nya kurang lengkap'),
(18, '1218472940800081', 'Lampung', '2008-12-07', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', NULL, '', '', 'Perumahan Wanasari Indah Blok D 17 No 8 Rt 001 Rw 065', 'Rifqi Maulana Rochman', 5, 'Surat Keterangan Tidak Mampu', '5', NULL, 'Pengajuan Peminjaman Uang Di Bank', 'ktp_1765250575_ActivityDiagramDaftarAkunUser.drawio.png', 'kk_1765250575_images (1).jpeg', NULL, 'pengantar_1765250575_photo-travel-k.jpg', NULL, 'tambahan_1765250575_Rafie ghaus UML.jpg', 'selesai', NULL, '18_6937962b2db82_surat.docx', '2025-12-09 03:22:55', '2025-12-09 03:23:23', ''),
(19, '1218472940800081', 'Lampung', '2008-12-07', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', NULL, '', '', 'Perumahan Wanasari Indah Blok D 17 No 8 Rt 001 Rw 065', 'Rifqi Maulana Rochman', 5, 'Surat Keterangan Domisili', '4', NULL, 'Membuat KK Baru', 'ktp_1765250733_FlowchartAdminfix.drawio.png', 'kk_1765250733_cat.jpg', NULL, 'pengantar_1765250733_download-removebg-preview (1).png', NULL, NULL, 'selesai', NULL, '19_693796dc138fe_surat.docx', '2025-12-09 03:25:33', '2025-12-09 03:26:20', ''),
(20, '1218472940800081', 'Lampung', '2008-12-07', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', NULL, '', '', 'Perumahan Wanasari Indah Blok D 17 No 8 Rt 001 Rw 065', 'Rifqi Maulana Rochman', 5, 'Surat Keterangan Domisili', '5', NULL, 'Membuat KTP', 'ktp_1765250766_langkahkerjajurnal.drawio.png', 'kk_1765250766_download-removebg-preview.png', NULL, 'pengantar_1765250766_Rafie ghaus UML.jpg', NULL, NULL, 'ditolak', NULL, NULL, '2025-12-09 03:26:06', '2025-12-09 03:26:35', 'Berkas Nya Tidak Lengkap'),
(21, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', NULL, '', '', 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Domisili', '6', NULL, 'Membuat Akta Kelahiran', 'ktp_1765250937_cat.jpg', 'kk_1765250937_images (1).jpeg', NULL, 'pengantar_1765250937_backOk.jpg', NULL, NULL, 'pending', NULL, NULL, '2025-12-09 03:28:57', '2025-12-09 03:28:57', NULL),
(22, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', NULL, '', '', 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Domisili', '7', NULL, 'Membuat Akta Kelahiran', 'ktp_1765250952_cat.jpg', 'kk_1765250952_images (1).jpeg', NULL, 'pengantar_1765250952_backOk.jpg', NULL, NULL, 'pending', NULL, NULL, '2025-12-09 03:29:12', '2025-12-09 03:29:12', NULL),
(23, '3211848390003940', 'Kebumen', '2008-06-05', 'Laki-laki', 'Islam', 'Pelajar', '', '', '', NULL, '', '', 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'Rafie Ghaus Prasetyo', 4, 'Surat Keterangan Tidak Mampu', '6', NULL, 'Mengajukan Pinjaman Di Bank', 'ktp_1765251008_Gedung-MPR.jpg', 'kk_1765251008_activitydiagramjurnal.drawio (3).png', NULL, 'pengantar_1765251008_download-removebg-preview.png', NULL, 'tambahan_1765251008_photo-travel-k.jpg', 'pending', NULL, NULL, '2025-12-09 03:30:08', '2025-12-09 03:30:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu') DEFAULT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `nik` varchar(16) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `agama`, `pekerjaan`, `jenis_kelamin`, `nik`, `email`, `no_hp`, `alamat`, `role`, `created_at`, `status`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', NULL, NULL, NULL, NULL, NULL, '1234567890123456', 'admin@desasumber.id', '08123456789', 'Kantor Desa Sumber', 'admin', '2025-11-01 07:44:54', 'active'),
(4, 'rafie', '$2y$10$R154/fBaxnjwcyZhNxAi3O8F2DP9ZNUq7/aPGnszw1CHhhVSw9mCS', 'Rafie Ghaus Prasetyo', 'Kebumen', '2008-06-05', 'Islam', 'Pelajar', 'Laki-laki', '3211848390003940', 'rafieghaus031@gmail.com', '083870665255', 'Perumahan puri cendana blok F 18 No 30 Rt 001 Rw 048', 'user', '2025-11-29 01:31:15', 'inactive'),
(5, 'Rifqi', '$2y$10$nzhBmIWSZPSCThGbZdbFWOxVcBvLJX8j..jAryjfVH5JEsmKZmkSu', 'Rifqi Maulana Rochman', 'Lampung', '2008-12-07', 'Islam', 'Pelajar', 'Laki-laki', '1218472940800081', 'rifqi@gmail.com', '08324235233', 'Perumahan Wanasari Indah Blok D 17 No 8 Rt 001 Rw 065', 'user', '2025-12-09 03:20:58', 'inactive');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `surat`
--
ALTER TABLE `surat`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD CONSTRAINT `pengaduan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `surat`
--
ALTER TABLE `surat`
  ADD CONSTRAINT `surat_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
