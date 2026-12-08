-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 04:37 PM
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
-- Database: `db_skm`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `respondent_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `unsur_id` bigint(20) UNSIGNED NOT NULL,
  `value` tinyint(3) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `respondent_id`, `question_id`, `unsur_id`, `value`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 1, 1, '2026-10-27 09:01:33', '2026-10-27 09:01:33'),
(2, 4, 1, 1, 3, '2026-10-27 09:36:28', '2026-10-27 09:36:28'),
(3, 4, 2, 2, 3, '2026-10-27 09:36:28', '2026-10-27 09:36:28'),
(4, 5, 1, 1, 4, '2026-10-27 21:38:52', '2026-10-27 21:38:52'),
(5, 5, 2, 2, 3, '2026-10-27 21:38:52', '2026-10-27 21:38:52'),
(6, 5, 3, 3, 4, '2026-10-27 21:38:52', '2026-10-27 21:38:52');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `nama`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Pantai Kartini', NULL, 'destinations/DrAR7Qi6c206CPpQXHnbLI4IxO1yL3UGkNae9GR4.jpg', '2026-10-01 17:21:29', '2026-10-27 07:49:37'),
(2, 'Pantai Bandengan', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(3, 'Pantai Blebak', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(4, 'Pantai Teluk Awur', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(5, 'Pantai Tirto Samudro', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(6, 'Pantai Empu Rancak', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(7, 'Pantai Punuk Sapi', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(8, 'Pantai Gua Manik', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(9, 'Pantai Bondo', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(10, 'Air Terjun Songgo Langit', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(11, 'Air Terjun Kedung Ombo', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(12, 'Benteng Portugis', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(13, 'Jepara Ourland Park', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(14, 'Museum R.A. Kartini', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(15, 'Desa Wisata Plajan', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(16, 'Desa Wisata Tempur', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29'),
(17, 'Karimunjawa', NULL, NULL, '2026-10-01 17:21:29', '2026-10-01 17:21:29');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_12_000001_create_unsurs_table', 1),
(5, '2026_02_12_000002_create_questions_table', 1),
(6, '2026_02_12_000003_create_options_table', 1),
(7, '2026_02_12_000004_create_respondents_table', 1),
(8, '2026_02_12_000005_create_answers_table', 1),
(9, '2026_05_21_063610_create_destinations_table', 1),
(10, '2026_05_21_063627_add_destination_id_to_respondents_table', 1),
(11, '2026_05_22_000000_add_email_and_no_hp_to_respondents_table', 1),
(12, '2026_06_09_000000_add_saran_masukan_to_respondents_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `value` tinyint(3) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `label`, `value`, `created_at`, `updated_at`) VALUES
(1, 'Sangat Tidak Puas', 1, '2026-10-27 08:50:42', '2026-10-27 08:50:42'),
(2, 'Tidak Puas', 2, '2026-10-27 08:50:42', '2026-10-27 08:50:42'),
(3, 'Puas', 3, '2026-10-27 08:50:42', '2026-10-27 08:50:42'),
(4, 'Sangat Puas', 4, '2026-10-27 08:50:42', '2026-10-27 08:50:42');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unsur_id` bigint(20) UNSIGNED NOT NULL,
  `isi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `unsur_id`, `isi`, `created_at`, `updated_at`) VALUES
(1, 1, 'Bagaimana Keramahannya?', '2026-10-27 07:50:30', '2026-10-27 08:42:08'),
(2, 2, 'Tempatnya Sesuai Ekspektasi?', '2026-10-27 09:06:57', '2026-10-27 09:06:57'),
(3, 3, 'Apakah Harganya Sesuai?', '2026-10-27 09:38:31', '2026-10-27 09:38:31');

-- --------------------------------------------------------

--
-- Table structure for table `respondents`
--

CREATE TABLE `respondents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `umur` int(11) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT NULL,
  `pendidikan` varchar(255) DEFAULT NULL,
  `pekerjaan` varchar(255) DEFAULT NULL,
  `jenis_layanan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `destination_id` bigint(20) UNSIGNED DEFAULT NULL,
  `saran_masukan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `respondents`
--

INSERT INTO `respondents` (`id`, `nama`, `email`, `no_hp`, `umur`, `jenis_kelamin`, `pendidikan`, `pekerjaan`, `jenis_layanan`, `created_at`, `updated_at`, `destination_id`, `saran_masukan`) VALUES
(1, 'Doni', 'virgiandrian0@gmail.com', '081234567809', 21, 'L', 'S1', NULL, 'Karimunjawa', '2026-10-01 10:21:59', '2026-10-01 10:21:59', 17, NULL),
(2, 'Ahmad Doni', 'doni@gmail.com', '08977366523', 29, 'L', 'S2', NULL, 'Pantai Blebak', '2026-10-27 07:48:01', '2026-10-27 07:48:01', 3, NULL),
(3, 'RAFLI ZUDHA SASONGKO', '202353095@std.umk.ac.id', '089773665987', 25, 'L', 'D1 / D2 / D3', 'Mahasiswa', 'Pantai Teluk Awur', '2026-10-27 09:01:33', '2026-10-27 09:01:33', 4, 'Tingkatkan Lagi Kebersihannya'),
(4, 'Doni Ahmadi', NULL, '0897343463', 15, 'L', 'SMA / SMK / Sederajat', 'Sopir', 'Pantai Bandengan', '2026-10-27 09:36:28', '2026-10-27 09:36:28', 2, 'Tingkatkan Lagi Kebersihannya'),
(5, 'Yuda', NULL, '08213334444', 22, 'L', 'D4 / S1', 'Guru', 'Air Terjun Kedung Ombo', '2026-10-27 21:38:52', '2026-10-27 21:38:52', 11, 'Baik sekali'),
(6, 'Agus Pratama', 'responden001@gmail.com', '08379989904', 35, 'L', 'D3', 'PNS', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Area parkir perlu diperluas.'),
(7, 'Budi Handayani', 'responden002@gmail.com', '08977254687', 31, 'P', 'S2', 'Pensiunan', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Lingkungan wisata perlu lebih dijaga.'),
(8, 'Dimas Firmansyah', 'responden003@gmail.com', '08619770386', 21, 'P', 'SMK', 'Guru', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Perlu penambahan tempat sampah.'),
(9, 'Bayu Hidayat', 'responden004@gmail.com', '08485491912', 45, 'P', 'D3', 'Guru', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(10, 'Rina Anggraini', 'responden005@gmail.com', '08931088213', 42, 'L', 'D3', 'Mahasiswa', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Fasilitas toilet perlu diperbaiki.'),
(11, 'Agus Maharani', 'responden006@gmail.com', '08533325841', 32, 'L', 'D3', 'Mahasiswa', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Pelayanan petugas sudah cukup baik.'),
(12, 'Intan Kurniawan', 'responden007@gmail.com', '08468935907', 49, 'L', 'SMA', 'Karyawan Swasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Harga tiket masuk cukup terjangkau.'),
(13, 'Agus Hidayat', 'responden008@gmail.com', '08681618096', 45, 'L', 'S1', 'Karyawan Swasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Papan petunjuk arah perlu diperjelas.'),
(14, 'Putri Wulandari', 'responden009@gmail.com', '08168911161', 39, 'L', 'S2', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas kebersihan perlu ditingkatkan.'),
(15, 'Rizky Safitri', 'responden010@gmail.com', '08146464308', 38, 'L', 'SMP', 'Wiraswasta', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Harga tiket masuk cukup terjangkau.'),
(16, 'Budi Rahmawati', 'responden011@gmail.com', '08752449215', 36, 'L', 'S2', 'Pelajar', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(17, 'Rizky Permata', 'responden012@gmail.com', '08622826155', 26, 'L', 'SMA', 'Mahasiswa', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Papan petunjuk arah perlu diperjelas.'),
(18, 'Fitri Firmansyah', 'responden013@gmail.com', '08247204543', 21, 'L', 'S1', 'Guru', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Fasilitas toilet perlu diperbaiki.'),
(19, 'Rizky Prasetyo', 'responden014@gmail.com', '08540399143', 38, 'P', 'SMP', 'Mahasiswa', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Semoga pelayanan semakin ditingkatkan.'),
(20, 'Rina Santoso', 'responden015@gmail.com', '08930867385', 22, 'P', 'S2', 'Ibu Rumah Tangga', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Pelayanan petugas sudah cukup baik.'),
(21, 'Ahmad Ramadhan', 'responden016@gmail.com', '08386596756', 57, 'P', 'D3', 'Guru', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Papan petunjuk arah perlu diperjelas.'),
(22, 'Siti Maharani', 'responden017@gmail.com', '08953165763', 46, 'L', 'SMK', 'Guru', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Pelayanan petugas sudah cukup baik.'),
(23, 'Citra Nugroho', 'responden018@gmail.com', '08535085782', 59, 'L', 'SMA', 'Guru', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Lingkungan wisata perlu lebih dijaga.'),
(24, 'Andi Permata', 'responden019@gmail.com', '08427223263', 22, 'P', 'SMK', 'Karyawan Swasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas umum sudah cukup memadai.'),
(25, 'Fitri Pratama', 'responden020@gmail.com', '08261361293', 55, 'P', 'S1', 'Pelajar', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Fasilitas umum sudah cukup memadai.'),
(26, 'Arif Oktaviani', 'responden021@gmail.com', '08395319325', 34, 'L', 'S2', 'Ibu Rumah Tangga', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Semoga pelayanan semakin ditingkatkan.'),
(27, 'Budi Nugroho', 'responden022@gmail.com', '08218186309', 27, 'P', 'SMK', 'Karyawan Swasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Pelayanan petugas sudah cukup baik.'),
(28, 'Anisa Prasetyo', 'responden023@gmail.com', '08398089821', 47, 'P', 'SMK', 'Guru', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Semoga pelayanan semakin ditingkatkan.'),
(29, 'Maya Prasetyo', 'responden024@gmail.com', '08672713324', 26, 'L', 'SMK', 'Karyawan Swasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Papan petunjuk arah perlu diperjelas.'),
(30, 'Andi Rahmawati', 'responden025@gmail.com', '08142176439', 22, 'L', 'S2', 'PNS', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Papan petunjuk arah perlu diperjelas.'),
(31, 'Nadia Maharani', 'responden026@gmail.com', '08327348239', 25, 'L', 'D3', 'Mahasiswa', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Mohon menambah tempat duduk.'),
(32, 'Citra Firmansyah', 'responden027@gmail.com', '08905022588', 49, 'L', 'S2', 'Wiraswasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Pelayanan petugas sudah cukup baik.'),
(33, 'Rizky Rahmawati', 'responden028@gmail.com', '08401392406', 42, 'P', 'S1', 'PNS', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(34, 'Fajar Firmansyah', 'responden029@gmail.com', '08157980110', 45, 'L', 'SMA', 'Mahasiswa', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas umum sudah cukup memadai.'),
(35, 'Nadia Ramadhan', 'responden030@gmail.com', '08337580426', 46, 'P', 'S1', 'PNS', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Perlu penambahan tempat sampah.'),
(36, 'Maya Firmansyah', 'responden031@gmail.com', '08441988957', 27, 'L', 'SMK', 'Mahasiswa', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Fasilitas kebersihan perlu ditingkatkan.'),
(37, 'Maya Kurniawan', 'responden032@gmail.com', '08591830751', 36, 'P', 'SMK', 'PNS', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Papan petunjuk arah perlu diperjelas.'),
(38, 'Dewi Prasetyo', 'responden033@gmail.com', '08203522636', 47, 'L', 'SMK', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Fasilitas kebersihan perlu ditingkatkan.'),
(39, 'Arif Pratama', 'responden034@gmail.com', '08768391026', 45, 'L', 'SMA', 'Wiraswasta', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Area parkir perlu diperluas.'),
(40, 'Fajar Wulandari', 'responden035@gmail.com', '08541648336', 39, 'L', 'SMP', 'Petani', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Pelayanan petugas sudah cukup baik.'),
(41, 'Fitri Anggraini', 'responden036@gmail.com', '08959861970', 49, 'P', 'SMP', 'Karyawan Swasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Perlu penambahan tempat sampah.'),
(42, 'Citra Firmansyah', 'responden037@gmail.com', '08175070293', 44, 'P', 'SMK', 'PNS', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Perlu penambahan tempat sampah.'),
(43, 'Intan Maharani', 'responden038@gmail.com', '08992715345', 55, 'L', 'SMA', 'Pensiunan', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Semoga pelayanan semakin ditingkatkan.'),
(44, 'Anisa Anggraini', 'responden039@gmail.com', '08999086018', 19, 'L', 'SMK', 'Pelajar', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Fasilitas umum sudah cukup memadai.'),
(45, 'Arif Oktaviani', 'responden040@gmail.com', '08175779613', 29, 'L', 'SMA', 'Wiraswasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Mohon menambah tempat duduk.'),
(46, 'Nadia Permata', 'responden041@gmail.com', '08822007407', 35, 'P', 'S2', 'Mahasiswa', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Perlu penambahan tempat sampah.'),
(47, 'Putri Prasetyo', 'responden042@gmail.com', '08920575687', 42, 'L', 'SMA', 'Petani', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Papan petunjuk arah perlu diperjelas.'),
(48, 'Agus Oktaviani', 'responden043@gmail.com', '08824605236', 51, 'P', 'SMA', 'Petani', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Perlu penambahan tempat sampah.'),
(49, 'Citra Maharani', 'responden044@gmail.com', '08395063842', 46, 'L', 'S2', 'Wiraswasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Fasilitas kebersihan perlu ditingkatkan.'),
(50, 'Agus Nugroho', 'responden045@gmail.com', '08315722691', 54, 'P', 'SMP', 'Karyawan Swasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Semoga pelayanan semakin ditingkatkan.'),
(51, 'Intan Anggraini', 'responden046@gmail.com', '08173890638', 37, 'L', 'S2', 'Pelajar', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Papan petunjuk arah perlu diperjelas.'),
(52, 'Andi Anggraini', 'responden047@gmail.com', '08958056156', 48, 'P', 'D3', 'Petani', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Fasilitas toilet perlu diperbaiki.'),
(53, 'Rizky Prasetyo', 'responden048@gmail.com', '08403032975', 51, 'P', 'SMK', 'Ibu Rumah Tangga', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Area parkir perlu diperluas.'),
(54, 'Dewi Permata', 'responden049@gmail.com', '08544293630', 50, 'L', 'SMA', 'Pelajar', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Pelayanan petugas sudah cukup baik.'),
(55, 'Fitri Permata', 'responden050@gmail.com', '08368389899', 54, 'L', 'SMA', 'Ibu Rumah Tangga', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Fasilitas kebersihan perlu ditingkatkan.'),
(56, 'Citra Ramadhan', 'responden051@gmail.com', '08403019698', 20, 'L', 'S1', 'Pensiunan', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas kebersihan perlu ditingkatkan.'),
(57, 'Dewi Handayani', 'responden052@gmail.com', '08467954990', 41, 'P', 'S2', 'Ibu Rumah Tangga', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Harga tiket masuk cukup terjangkau.'),
(58, 'Putri Lestari', 'responden053@gmail.com', '08399265992', 52, 'L', 'S1', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Area parkir perlu diperluas.'),
(59, 'Dewi Anggraini', 'responden054@gmail.com', '08916038626', 41, 'L', 'D3', 'Karyawan Swasta', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Harga tiket masuk cukup terjangkau.'),
(60, 'Dewi Maharani', 'responden055@gmail.com', '08645260652', 19, 'L', 'SMA', 'Wiraswasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(61, 'Eko Hidayat', 'responden056@gmail.com', '08304586760', 43, 'L', 'S2', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Fasilitas toilet perlu diperbaiki.'),
(62, 'Rina Permata', 'responden057@gmail.com', '08204945757', 59, 'L', 'SMK', 'Ibu Rumah Tangga', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Semoga pelayanan semakin ditingkatkan.'),
(63, 'Dimas Safitri', 'responden058@gmail.com', '08325767733', 37, 'P', 'SMA', 'Petani', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Area parkir perlu diperluas.'),
(64, 'Maya Setiawan', 'responden059@gmail.com', '08819477072', 47, 'L', 'SMA', 'Pelajar', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Lingkungan wisata perlu lebih dijaga.'),
(65, 'Maya Handayani', 'responden060@gmail.com', '08842178541', 44, 'P', 'D3', 'Mahasiswa', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Fasilitas kebersihan perlu ditingkatkan.'),
(66, 'Agus Firmansyah', 'responden061@gmail.com', '08949126369', 59, 'P', 'SMP', 'Pelajar', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Papan petunjuk arah perlu diperjelas.'),
(67, 'Citra Pratama', 'responden062@gmail.com', '08342356403', 25, 'L', 'SMK', 'PNS', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Lingkungan wisata perlu lebih dijaga.'),
(68, 'Agus Firmansyah', 'responden063@gmail.com', '08961215886', 60, 'L', 'SMK', 'Petani', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Fasilitas kebersihan perlu ditingkatkan.'),
(69, 'Ahmad Prasetyo', 'responden064@gmail.com', '08818673267', 18, 'P', 'S1', 'Karyawan Swasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Harga tiket masuk cukup terjangkau.'),
(70, 'Nadia Hidayat', 'responden065@gmail.com', '08476064014', 41, 'P', 'SMP', 'Ibu Rumah Tangga', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Lingkungan wisata perlu lebih dijaga.'),
(71, 'Arif Santoso', 'responden066@gmail.com', '08425151103', 31, 'P', 'S2', 'Petani', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Mohon menambah tempat duduk.'),
(72, 'Anisa Pratama', 'responden067@gmail.com', '08602027301', 46, 'P', 'SMP', 'Ibu Rumah Tangga', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Mohon menambah tempat duduk.'),
(73, 'Andi Prasetyo', 'responden068@gmail.com', '08175549975', 36, 'P', 'SMA', 'Guru', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Papan petunjuk arah perlu diperjelas.'),
(74, 'Bayu Pratama', 'responden069@gmail.com', '08847277714', 23, 'L', 'S1', 'Wiraswasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Fasilitas kebersihan perlu ditingkatkan.'),
(75, 'Anisa Saputra', 'responden070@gmail.com', '08809752329', 49, 'L', 'SMK', 'Pelajar', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(76, 'Arif Firmansyah', 'responden071@gmail.com', '08630279343', 24, 'L', 'SMP', 'PNS', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Lingkungan wisata perlu lebih dijaga.'),
(77, 'Ahmad Safitri', 'responden072@gmail.com', '08576180964', 55, 'P', 'SMK', 'Pensiunan', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Fasilitas kebersihan perlu ditingkatkan.'),
(78, 'Nadia Firmansyah', 'responden073@gmail.com', '08682691318', 41, 'P', 'D3', 'Karyawan Swasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Lingkungan wisata perlu lebih dijaga.'),
(79, 'Citra Ramadhan', 'responden074@gmail.com', '08561192648', 56, 'P', 'S2', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Mohon menambah tempat duduk.'),
(80, 'Anisa Ramadhan', 'responden075@gmail.com', '08836420583', 36, 'P', 'D3', 'Wiraswasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Harga tiket masuk cukup terjangkau.'),
(81, 'Dewi Prasetyo', 'responden076@gmail.com', '08127957340', 28, 'L', 'SMK', 'Pelajar', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Pelayanan petugas sudah cukup baik.'),
(82, 'Dewi Wulandari', 'responden077@gmail.com', '08460365532', 21, 'L', 'SMA', 'PNS', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Lingkungan wisata perlu lebih dijaga.'),
(83, 'Dimas Setiawan', 'responden078@gmail.com', '08830535167', 50, 'L', 'S1', 'Guru', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Semoga pelayanan semakin ditingkatkan.'),
(84, 'Siti Kurniawan', 'responden079@gmail.com', '08370070789', 23, 'P', 'S2', 'PNS', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Area parkir perlu diperluas.'),
(85, 'Anisa Handayani', 'responden080@gmail.com', '08496076752', 50, 'L', 'S2', 'PNS', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Harga tiket masuk cukup terjangkau.'),
(86, 'Dewi Wulandari', 'responden081@gmail.com', '08440851078', 19, 'L', 'SMK', 'Mahasiswa', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(87, 'Fajar Maharani', 'responden082@gmail.com', '08598204872', 52, 'L', 'SMK', 'PNS', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Fasilitas umum sudah cukup memadai.'),
(88, 'Arif Ramadhan', 'responden083@gmail.com', '08892273509', 51, 'L', 'S2', 'Pensiunan', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Harga tiket masuk cukup terjangkau.'),
(89, 'Andi Santoso', 'responden084@gmail.com', '08270387519', 32, 'L', 'SMP', 'Karyawan Swasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Harga tiket masuk cukup terjangkau.'),
(90, 'Dimas Hidayat', 'responden085@gmail.com', '08239385507', 27, 'P', 'SMP', 'Karyawan Swasta', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Fasilitas toilet perlu diperbaiki.'),
(91, 'Ahmad Santoso', 'responden086@gmail.com', '08799835922', 33, 'P', 'SMK', 'Petani', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Lingkungan wisata perlu lebih dijaga.'),
(92, 'Agus Setiawan', 'responden087@gmail.com', '08294287744', 51, 'L', 'S1', 'Wiraswasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas umum sudah cukup memadai.'),
(93, 'Andi Ramadhan', 'responden088@gmail.com', '08597848386', 21, 'P', 'SMP', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Area parkir perlu diperluas.'),
(94, 'Dewi Setiawan', 'responden089@gmail.com', '08404681404', 35, 'L', 'SMP', 'Wiraswasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Lingkungan wisata perlu lebih dijaga.'),
(95, 'Eko Prasetyo', 'responden090@gmail.com', '08716232294', 36, 'L', 'SMK', 'Pensiunan', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Pelayanan petugas sudah cukup baik.'),
(96, 'Agus Permata', 'responden091@gmail.com', '08225515259', 17, 'P', 'SMP', 'Wiraswasta', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Fasilitas kebersihan perlu ditingkatkan.'),
(97, 'Andi Rahmawati', 'responden092@gmail.com', '08995057645', 55, 'L', 'SMK', 'Petani', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Pelayanan petugas sudah cukup baik.'),
(98, 'Putri Saputra', 'responden093@gmail.com', '08302811204', 59, 'L', 'S2', 'PNS', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Perlu penambahan tempat sampah.'),
(99, 'Fajar Maharani', 'responden094@gmail.com', '08760808569', 45, 'L', 'SMA', 'Wiraswasta', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Fasilitas umum sudah cukup memadai.'),
(100, 'Intan Setiawan', 'responden095@gmail.com', '08752232137', 30, 'L', 'SMP', 'Wiraswasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Pelayanan petugas sudah cukup baik.'),
(101, 'Citra Firmansyah', 'responden096@gmail.com', '08833940784', 35, 'P', 'S1', 'Pelajar', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Harga tiket masuk cukup terjangkau.'),
(102, 'Andi Anggraini', 'responden097@gmail.com', '08728638390', 40, 'P', 'SMK', 'Wiraswasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Fasilitas toilet perlu diperbaiki.'),
(103, 'Putri Firmansyah', 'responden098@gmail.com', '08771562524', 19, 'L', 'S2', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Papan petunjuk arah perlu diperjelas.'),
(104, 'Ahmad Anggraini', 'responden099@gmail.com', '08629512087', 58, 'P', 'S1', 'Pelajar', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Harga tiket masuk cukup terjangkau.'),
(105, 'Anisa Anggraini', 'responden100@gmail.com', '08857639328', 30, 'P', 'SMP', 'PNS', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Mohon menambah tempat duduk.'),
(106, 'Maya Firmansyah', 'responden101@gmail.com', '08551666033', 52, 'P', 'SMA', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Semoga pelayanan semakin ditingkatkan.'),
(107, 'Dewi Pratama', 'responden102@gmail.com', '08418442185', 49, 'P', 'SMP', 'Petani', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Perlu penambahan tempat sampah.'),
(108, 'Siti Wijaya', 'responden103@gmail.com', '08149098369', 56, 'L', 'SMP', 'Wiraswasta', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Fasilitas toilet perlu diperbaiki.'),
(109, 'Budi Maharani', 'responden104@gmail.com', '08143465599', 28, 'L', 'S2', 'Wiraswasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Mohon menambah tempat duduk.'),
(110, 'Dimas Anggraini', 'responden105@gmail.com', '08369471374', 38, 'L', 'SMP', 'Ibu Rumah Tangga', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Harga tiket masuk cukup terjangkau.'),
(111, 'Bayu Oktaviani', 'responden106@gmail.com', '08454201247', 53, 'P', 'SMK', 'Pelajar', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas toilet perlu diperbaiki.'),
(112, 'Fitri Kurniawan', 'responden107@gmail.com', '08192454417', 24, 'P', 'SMA', 'Ibu Rumah Tangga', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Fasilitas umum sudah cukup memadai.'),
(113, 'Budi Kurniawan', 'responden108@gmail.com', '08739276406', 25, 'P', 'SMK', 'Pensiunan', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Fasilitas toilet perlu diperbaiki.'),
(114, 'Agus Kurniawan', 'responden109@gmail.com', '08862750450', 57, 'L', 'SMK', 'Ibu Rumah Tangga', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(115, 'Fajar Setiawan', 'responden110@gmail.com', '08579095848', 32, 'L', 'S1', 'Wiraswasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Mohon menambah tempat duduk.'),
(116, 'Dewi Hidayat', 'responden111@gmail.com', '08972247110', 28, 'L', 'SMA', 'Mahasiswa', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Pelayanan petugas sudah cukup baik.'),
(117, 'Maya Setiawan', 'responden112@gmail.com', '08837001909', 52, 'P', 'SMK', 'Pelajar', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Mohon menambah tempat duduk.'),
(118, 'Citra Anggraini', 'responden113@gmail.com', '08738002001', 43, 'P', 'SMK', 'Pensiunan', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Perlu penambahan tempat sampah.'),
(119, 'Intan Oktaviani', 'responden114@gmail.com', '08170537254', 29, 'L', 'SMA', 'Karyawan Swasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Pelayanan petugas sudah cukup baik.'),
(120, 'Nadia Rahmawati', 'responden115@gmail.com', '08710614952', 27, 'L', 'SMA', 'Ibu Rumah Tangga', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Perlu penambahan tempat sampah.'),
(121, 'Rina Handayani', 'responden116@gmail.com', '08302092771', 46, 'P', 'D3', 'Ibu Rumah Tangga', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Fasilitas toilet perlu diperbaiki.'),
(122, 'Andi Nugroho', 'responden117@gmail.com', '08725726879', 60, 'P', 'SMA', 'Petani', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Fasilitas kebersihan perlu ditingkatkan.'),
(123, 'Eko Prasetyo', 'responden118@gmail.com', '08723638380', 40, 'P', 'SMP', 'Pelajar', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Area parkir perlu diperluas.'),
(124, 'Siti Pratama', 'responden119@gmail.com', '08576357563', 43, 'L', 'SMP', 'Guru', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(125, 'Eko Lestari', 'responden120@gmail.com', '08250831009', 17, 'P', 'S1', 'PNS', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Lingkungan wisata perlu lebih dijaga.'),
(126, 'Eko Pratama', 'responden121@gmail.com', '08832918920', 17, 'P', 'SMP', 'Wiraswasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Area parkir perlu diperluas.'),
(127, 'Putri Handayani', 'responden122@gmail.com', '08968049705', 34, 'L', 'SMP', 'Wiraswasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Fasilitas kebersihan perlu ditingkatkan.'),
(128, 'Siti Hidayat', 'responden123@gmail.com', '08199460475', 59, 'L', 'SMK', 'Pensiunan', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Akses jalan menuju lokasi perlu diperbaiki.'),
(129, 'Fajar Setiawan', 'responden124@gmail.com', '08550272980', 27, 'P', 'D3', 'Pelajar', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Area parkir perlu diperluas.'),
(130, 'Budi Kurniawan', 'responden125@gmail.com', '08739421057', 25, 'P', 'SMK', 'Pensiunan', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Fasilitas toilet perlu diperbaiki.'),
(131, 'Bayu Pratama', 'responden126@gmail.com', '08969764655', 50, 'P', 'SMA', 'PNS', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Fasilitas toilet perlu diperbaiki.'),
(132, 'Siti Oktaviani', 'responden127@gmail.com', '08309350555', 57, 'P', 'S1', 'Pelajar', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Perlu penambahan tempat sampah.'),
(133, 'Eko Kurniawan', 'responden128@gmail.com', '08682855341', 55, 'L', 'D3', 'Karyawan Swasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Pelayanan petugas sudah cukup baik.'),
(134, 'Andi Wijaya', 'responden129@gmail.com', '08702798360', 17, 'L', 'SMK', 'Petani', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Semoga pelayanan semakin ditingkatkan.'),
(135, 'Rina Anggraini', 'responden130@gmail.com', '08758127126', 47, 'L', 'SMP', 'Karyawan Swasta', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Area parkir perlu diperluas.'),
(136, 'Rizky Anggraini', 'responden131@gmail.com', '08999580350', 20, 'L', 'D3', 'Petani', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Fasilitas umum sudah cukup memadai.'),
(137, 'Fitri Prasetyo', 'responden132@gmail.com', '08216269406', 47, 'L', 'SMP', 'Petani', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Pelayanan petugas sudah cukup baik.'),
(138, 'Ahmad Firmansyah', 'responden133@gmail.com', '08958944164', 59, 'L', 'SMP', 'Petani', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Semoga pelayanan semakin ditingkatkan.'),
(139, 'Andi Firmansyah', 'responden134@gmail.com', '08120319836', 33, 'P', 'SMP', 'Guru', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Fasilitas kebersihan perlu ditingkatkan.'),
(140, 'Ahmad Pratama', 'responden135@gmail.com', '08232948887', 44, 'P', 'D3', 'Pelajar', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Pelayanan petugas sudah cukup baik.'),
(141, 'Budi Prasetyo', 'responden136@gmail.com', '08602865906', 57, 'P', 'SMP', 'Karyawan Swasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Harga tiket masuk cukup terjangkau.'),
(142, 'Agus Setiawan', 'responden137@gmail.com', '08305337073', 53, 'L', 'S1', 'Petani', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas toilet perlu diperbaiki.'),
(143, 'Siti Oktaviani', 'responden138@gmail.com', '08106864477', 56, 'P', 'S1', 'Karyawan Swasta', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Mohon menambah tempat duduk.'),
(144, 'Siti Wijaya', 'responden139@gmail.com', '08203027037', 25, 'P', 'SMK', 'Karyawan Swasta', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Semoga pelayanan semakin ditingkatkan.'),
(145, 'Eko Rahmawati', 'responden140@gmail.com', '08644566653', 55, 'P', 'SMP', 'Guru', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas kebersihan perlu ditingkatkan.'),
(146, 'Arif Permata', 'responden141@gmail.com', '08681801801', 44, 'L', 'SMP', 'Pelajar', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas kebersihan perlu ditingkatkan.'),
(147, 'Bayu Handayani', 'responden142@gmail.com', '08931780635', 23, 'L', 'D3', 'Pensiunan', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Harga tiket masuk cukup terjangkau.'),
(148, 'Dimas Nugroho', 'responden143@gmail.com', '08145479378', 51, 'P', 'SMK', 'Pelajar', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 4, 'Papan petunjuk arah perlu diperjelas.'),
(149, 'Bayu Safitri', 'responden144@gmail.com', '08513649009', 42, 'P', 'SMP', 'Petani', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 6, 'Lingkungan wisata perlu lebih dijaga.'),
(150, 'Anisa Lestari', 'responden145@gmail.com', '08840308115', 28, 'P', 'SMK', 'Pensiunan', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Area parkir perlu diperluas.'),
(151, 'Putri Kurniawan', 'responden146@gmail.com', '08854178499', 54, 'P', 'SMA', 'Ibu Rumah Tangga', 'Wisata Pantai', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Harga tiket masuk cukup terjangkau.'),
(152, 'Citra Kurniawan', 'responden147@gmail.com', '08972558122', 40, 'P', 'S2', 'Ibu Rumah Tangga', 'Wisata Alam', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 5, 'Papan petunjuk arah perlu diperjelas.'),
(153, 'Intan Rahmawati', 'responden148@gmail.com', '08376282154', 36, 'L', 'SMP', 'Guru', 'Wisata Sejarah', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 1, 'Perlu penambahan tempat sampah.'),
(154, 'Rina Kurniawan', 'responden149@gmail.com', '08164708860', 60, 'P', 'S1', 'Guru', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 2, 'Fasilitas umum sudah cukup memadai.'),
(155, 'Nadia Handayani', 'responden150@gmail.com', '08940401884', 27, 'L', 'SMP', 'Pelajar', 'Wisata Keluarga', '2026-11-04 15:30:45', '2026-11-04 15:30:45', 3, 'Lingkungan wisata perlu lebih dijaga.');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `unsurs`
--

CREATE TABLE `unsurs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `bobot` decimal(5,2) NOT NULL DEFAULT 1.00,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `unsurs`
--

INSERT INTO `unsurs` (`id`, `kode`, `nama`, `bobot`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'U1', 'Keramahan', 4.00, NULL, '2026-10-27 07:50:21', '2026-10-27 08:37:38'),
(2, 'U2', 'Tempat', 5.00, 'Tempatnya apakah proper?', '2026-10-27 09:03:46', '2026-10-27 09:06:06'),
(3, 'U3', 'Harga', 5.00, NULL, '2026-10-27 09:38:06', '2026-10-27 09:38:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'petugas',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@wisatajepara.test', 'admin', '2026-10-01 16:36:18', '$2y$12$LBFdoFjT9O377oZTYwjqY.ovFWPFBRPKeRleQYofT.vNa1vn5U/PG', NULL, '2026-10-01 16:36:18', '2026-10-01 16:36:18'),
(2, 'Petugas', 'petugas@wisatajepara.test', 'petugas', '2026-10-01 16:36:18', '$2y$12$LBFdoFjT9O377oZTYwjqY.ovFWPFBRPKeRleQYofT.vNa1vn5U/PG', NULL, '2026-10-01 16:36:18', '2026-10-01 16:36:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `answers_respondent_id_foreign` (`respondent_id`),
  ADD KEY `answers_question_id_foreign` (`question_id`),
  ADD KEY `answers_unsur_id_foreign` (`unsur_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questions_unsur_id_foreign` (`unsur_id`);

--
-- Indexes for table `respondents`
--
ALTER TABLE `respondents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `respondents_destination_id_foreign` (`destination_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `unsurs`
--
ALTER TABLE `unsurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unsurs_kode_unique` (`kode`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `respondents`
--
ALTER TABLE `respondents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT for table `unsurs`
--
ALTER TABLE `unsurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `answers_respondent_id_foreign` FOREIGN KEY (`respondent_id`) REFERENCES `respondents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `answers_unsur_id_foreign` FOREIGN KEY (`unsur_id`) REFERENCES `unsurs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_unsur_id_foreign` FOREIGN KEY (`unsur_id`) REFERENCES `unsurs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `respondents`
--
ALTER TABLE `respondents`
  ADD CONSTRAINT `respondents_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
