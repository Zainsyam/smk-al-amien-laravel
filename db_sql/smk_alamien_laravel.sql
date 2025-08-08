-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Aug 07, 2025 at 05:06 AM
-- Server version: 10.4.16-MariaDB
-- PHP Version: 7.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smk_alamien_laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensis`
--

CREATE TABLE `absensis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `tahunajaran_id` bigint(20) UNSIGNED NOT NULL,
  `is_hadir` tinyint(1) NOT NULL DEFAULT 0,
  `is_alpa` tinyint(1) NOT NULL DEFAULT 0,
  `is_izin` tinyint(1) NOT NULL DEFAULT 0,
  `is_sakit` tinyint(1) NOT NULL DEFAULT 0,
  `is_pulang` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `absensis`
--

INSERT INTO `absensis` (`id`, `tanggal`, `guru_id`, `siswa_id`, `kelas_id`, `tahunajaran_id`, `is_hadir`, `is_alpa`, `is_izin`, `is_sakit`, `is_pulang`, `created_at`, `updated_at`) VALUES
(1, '2025-07-01', 9, 2, 1, 2, 1, 0, 0, 0, 0, NULL, NULL),
(2, '2025-07-02', 9, 2, 1, 2, 0, 1, 0, 0, 0, NULL, NULL),
(3, '2025-07-03', 9, 2, 1, 2, 0, 0, 1, 0, 0, NULL, NULL),
(5, '2025-07-05', 9, 2, 1, 2, 1, 0, 0, 0, 0, NULL, '2025-07-11 03:35:26'),
(6, '2025-07-06', 9, 2, 1, 2, 1, 0, 0, 0, 0, NULL, NULL),
(7, '2025-07-07', 9, 2, 1, 2, 1, 0, 0, 0, 0, NULL, NULL),
(8, '2025-07-11', 9, 2, 1, 2, 1, 0, 0, 0, 0, '2025-07-11 04:17:26', '2025-07-11 10:11:23'),
(9, '2025-08-06', 9, 6, 1, 4, 1, 0, 0, 0, 0, '2025-08-06 03:41:41', '2025-08-06 03:41:41'),
(10, '2025-08-06', 9, 7, 1, 4, 1, 0, 0, 0, 0, '2025-08-06 03:41:41', '2025-08-06 03:41:41'),
(11, '2025-08-06', 1, 6, 1, 4, 1, 0, 0, 0, 0, '2025-08-06 03:54:08', '2025-08-06 03:54:08'),
(12, '2025-08-06', 1, 7, 1, 4, 0, 1, 0, 0, 0, '2025-08-06 03:54:08', '2025-08-06 09:08:58'),
(13, '2025-08-05', 1, 6, 1, 4, 1, 0, 0, 0, 0, '2025-08-06 03:54:33', '2025-08-06 03:54:33'),
(14, '2025-08-05', 1, 7, 1, 4, 1, 0, 0, 0, 0, '2025-08-06 03:54:33', '2025-08-06 03:55:36'),
(15, '2025-08-07', 9, 6, 1, 4, 1, 0, 0, 0, 0, '2025-08-06 04:08:45', '2025-08-06 04:09:03'),
(16, '2025-08-07', 9, 7, 1, 4, 0, 0, 1, 0, 0, '2025-08-06 04:08:45', '2025-08-06 04:10:23'),
(17, '2025-08-08', 9, 6, 1, 4, 0, 0, 1, 0, 0, '2025-08-06 09:07:26', '2025-08-06 09:07:26'),
(18, '2025-08-08', 9, 7, 1, 4, 0, 0, 1, 0, 0, '2025-08-06 09:07:26', '2025-08-06 09:07:26'),
(19, '2025-08-10', 9, 6, 1, 4, 0, 1, 0, 0, 0, '2025-08-06 09:07:46', '2025-08-06 09:07:46'),
(20, '2025-08-10', 9, 7, 1, 4, 0, 1, 0, 0, 0, '2025-08-06 09:07:46', '2025-08-06 09:07:46');

-- --------------------------------------------------------

--
-- Table structure for table `beritas`
--

CREATE TABLE `beritas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beritas`
--

INSERT INTO `beritas` (`id`, `tanggal`, `judul`, `keterangan`, `foto`, `created_at`, `updated_at`) VALUES
(1, '2025-07-14', 'Peringatan Hari Pendidikan Nasional', 'SMK Al-Amien Tegal menyelenggarakan upacara bendera dalam rangka memperingati Hari Pendidikan Nasional dengan tema \"Bergerak Bersama Semarakkan Merdeka Belajar\".', 'berita/zjKDtArPCiqWOTGEtlQKL5zjjttIj0bwQzyiyjGm.jpg', '2025-07-14 06:58:49', '2025-07-14 07:18:03');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ekstrakurikuler`
--

CREATE TABLE `ekstrakurikuler` (
  `id` int(11) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ekstrakurikuler`
--

INSERT INTO `ekstrakurikuler` (`id`, `gambar`, `nama`, `keterangan`, `created_at`, `updated_at`) VALUES
(3, '1752484197.jpg', 'Futsal', 'Ekstrakurikuler futsal melatih keterampilan bermain bola dalam tim, meningkatkan kebugaran jasmani, dan membangun sportivitas.', '2025-07-14 09:09:57', '2025-07-14 09:09:57');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `namafasilitas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` (`id`, `namafasilitas`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Ruang kelas ber-AC dengan kapasitas 30 siswa dilengkapi LCD projector dan sound system.', 'fasilitas/mitu2ycrtfbCnmoZBs6wYoJ4vcMWwRqehQePuHuM.jpg', '2025-07-14 07:34:12', '2025-07-14 07:34:12');

-- --------------------------------------------------------

--
-- Table structure for table `galery`
--

CREATE TABLE `galery` (
  `id` int(11) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `galery`
--

INSERT INTO `galery` (`id`, `gambar`, `judul`, `created_at`, `updated_at`) VALUES
(5, '1752484236.jpg', 'Kegiatan Peringatan Hari Pendidikan Nasional 2023', '2025-07-14 09:10:36', '2025-07-14 09:10:36');

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `nig` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `birth_place` varchar(100) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `gender` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `matapelajaran` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `photo`, `nig`, `name`, `birth_place`, `birth_date`, `address`, `religion`, `gender`, `phone`, `matapelajaran`, `user_id`, `created_at`, `updated_at`) VALUES
(1, '1751876946.png', 123123, 'Bambang', 'Palembang', '2025-07-07', 'Palembang', 'Islam', 'Laki-laki', '081234567890', 'Matematika', 4, '2025-07-07 07:53:00', '2025-07-12 05:03:53'),
(9, '1754384400.jpg', 18237192, 'Guru Agustus', 'Palembang', '2025-08-05', 'Palembang', 'Islam', 'Laki-laki', '081234567890', 'Bahasa Inggris', 35, '2025-08-05 08:58:15', '2025-08-05 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `jadwalpelajarans`
--

CREATE TABLE `jadwalpelajarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `hari` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `waktu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwalpelajarans`
--

INSERT INTO `jadwalpelajarans` (`id`, `created_at`, `updated_at`, `kelas_id`, `hari`, `jam`, `guru_id`, `waktu`) VALUES
(10, '2025-07-15 07:24:41', '2025-07-15 07:24:41', 1, 'Senin', '1', 1, '07:00 - 07:40');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jurusans`
--

CREATE TABLE `jurusans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `namajurusan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jurusans`
--

INSERT INTO `jurusans` (`id`, `namajurusan`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Otomotif', 'Jurusan TKJ mempelajari tentang perakitan, instalasi, perbaikan, dan perawatan komputer, serta pengembangan jaringan komputer. Siswa akan dibekali dengan sertifikasi kompetensi seperti MikroTik dan Cisco untuk meningkatkan daya saing di dunia kerja.', 'jurusan/51pb45EZGbcFTheQYf1XURp041qLQQK6xgTuAyOf.jpg', NULL, '2025-07-14 09:31:32'),
(2, 'Teknik Pengolahan Hasil Pertanian', 'Jurusan Akuntansi mempersiapkan siswa untuk menguasai siklus akuntansi perusahaan jasa, dagang, dan manufaktur. Siswa akan belajar membuat laporan keuangan, mengoperasikan software akuntansi, dan memahami perpajakan untuk siap bekerja di berbagai sektor bisnis.', 'jurusan/1synEutLnb6fgNjMKdm7ZYJUwTSWCYGW3aWKn1Zh.jpg', NULL, '2025-07-14 09:31:44');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `namakelas` varchar(50) NOT NULL,
  `kategori` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `namakelas`, `kategori`, `created_at`, `updated_at`) VALUES
(1, 'X TBSM', 'TBSM', '2025-07-08 03:38:19', '2025-07-12 02:17:30'),
(2, 'XI TBSM', 'TBSM', '2025-07-08 03:44:46', '2025-07-12 02:17:32'),
(3, 'XII TBSM', 'TBSM', '2025-07-10 03:40:39', '2025-07-12 02:17:33'),
(4, 'X APHP', 'APHP', '2025-07-10 03:40:39', '2025-07-12 02:17:39'),
(5, 'XI APHP', 'APHP', '2025-07-10 03:40:49', '2025-07-12 02:17:40'),
(6, 'XII APHP', 'APHP', '2025-07-10 03:40:49', '2025-07-12 02:17:42');

-- --------------------------------------------------------

--
-- Table structure for table `matapelajarans`
--

CREATE TABLE `matapelajarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `matapelajarans`
--

INSERT INTO `matapelajarans` (`id`, `guru_id`, `kelas_id`, `created_at`, `updated_at`) VALUES
(9, 1, 1, '2025-07-12 09:06:27', '2025-07-12 09:06:27'),
(11, 1, 2, '2025-07-12 09:08:08', '2025-07-12 09:08:08');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_05_181807_create_jadwalpelajarans_table', 2),
(5, '2025_07_05_192123_create_matapelajarans_table', 3),
(6, '2025_07_09_104418_create_absensis_table', 4),
(7, '2025_07_10_142535_create_nilais_table', 5),
(8, '2025_07_11_144358_create_nilai_afektifs_table', 6),
(9, '2025_07_11_144414_create_nilai_psikomotoriks_table', 6),
(10, '2025_07_14_134528_create_beritas_table', 7),
(11, '2025_07_14_142155_create_fasilitas_table', 8),
(12, '2025_07_14_143809_create_tentangs_table', 9),
(13, '2025_07_14_154630_create_staff_sekolahs_table', 10),
(15, '2025_07_14_161206_create_jurusans_table', 11),
(16, '2025_07_15_104226_create_training_models_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `nilais`
--

CREATE TABLE `nilais` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_nilai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai` int(11) NOT NULL DEFAULT 0,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `tahunajaran_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilais`
--

INSERT INTO `nilais` (`id`, `type_nilai`, `nilai`, `siswa_id`, `guru_id`, `kelas_id`, `tahunajaran_id`, `created_at`, `updated_at`) VALUES
(1, 'NH1', 70, 2, 1, 1, 2, '2025-07-10 08:22:49', '2025-07-11 10:03:17'),
(2, 'NH2', 75, 2, 1, 1, 2, '2025-07-11 09:59:56', '2025-07-11 10:00:11'),
(3, 'NH3', 90, 2, 1, 1, 2, '2025-07-11 10:03:33', '2025-07-11 10:09:51'),
(4, 'NH4', 45, 2, 1, 1, 2, '2025-07-11 10:10:06', '2025-07-11 10:10:06'),
(5, 'PAS', 91, 2, 1, 1, 2, '2025-07-15 01:39:18', '2025-07-15 01:39:18'),
(6, 'NH1', 80, 6, 1, 1, 4, '2025-08-06 02:58:47', '2025-08-06 02:58:47'),
(7, 'NH1', 80, 7, 1, 1, 4, '2025-08-06 02:58:47', '2025-08-06 09:02:02');

-- --------------------------------------------------------

--
-- Table structure for table `nilai_afektifs`
--

CREATE TABLE `nilai_afektifs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `tahunajaran_id` bigint(20) UNSIGNED NOT NULL,
  `is_baik` tinyint(1) NOT NULL DEFAULT 0,
  `is_kurangbaik` tinyint(1) NOT NULL DEFAULT 0,
  `is_buruk` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilai_afektifs`
--

INSERT INTO `nilai_afektifs` (`id`, `siswa_id`, `kelas_id`, `guru_id`, `tahunajaran_id`, `is_baik`, `is_kurangbaik`, `is_buruk`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 2, 1, 0, 0, '2025-07-11 08:16:49', '2025-07-14 10:40:58'),
(3, 6, 1, 1, 4, 1, 0, 0, '2025-08-06 03:07:32', '2025-08-06 03:07:32'),
(4, 7, 1, 1, 4, 0, 1, 0, '2025-08-06 03:07:32', '2025-08-06 03:07:32'),
(5, 6, 1, 9, 4, 0, 0, 1, '2025-08-06 03:19:56', '2025-08-06 03:19:56'),
(6, 7, 1, 9, 4, 0, 0, 1, '2025-08-06 03:19:56', '2025-08-06 03:19:56'),
(7, 6, 1, 1, 4, 1, 0, 0, '2025-08-06 04:27:56', '2025-08-06 04:27:56'),
(8, 7, 1, 1, 4, 1, 0, 0, '2025-08-06 04:27:56', '2025-08-06 04:27:56'),
(9, 6, 1, 1, 4, 0, 0, 1, '2025-08-06 04:36:33', '2025-08-06 04:36:33'),
(10, 7, 1, 1, 4, 0, 1, 0, '2025-08-06 04:36:33', '2025-08-06 04:36:33'),
(11, 6, 1, 1, 4, 1, 0, 0, '2025-08-06 09:03:21', '2025-08-06 09:03:21'),
(12, 7, 1, 1, 4, 1, 0, 0, '2025-08-06 09:03:21', '2025-08-06 09:03:21'),
(13, 6, 1, 9, 4, 1, 0, 0, '2025-08-06 09:06:11', '2025-08-06 09:06:11'),
(14, 7, 1, 9, 4, 1, 0, 0, '2025-08-06 09:06:11', '2025-08-06 09:06:11');

-- --------------------------------------------------------

--
-- Table structure for table `nilai_psikomotoriks`
--

CREATE TABLE `nilai_psikomotoriks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `siswa_id` bigint(20) UNSIGNED NOT NULL,
  `kelas_id` bigint(20) UNSIGNED NOT NULL,
  `guru_id` bigint(20) UNSIGNED NOT NULL,
  `tahunajaran_id` bigint(20) UNSIGNED NOT NULL,
  `is_baik` tinyint(1) NOT NULL DEFAULT 0,
  `is_kurangbaik` tinyint(1) NOT NULL DEFAULT 0,
  `is_buruk` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilai_psikomotoriks`
--

INSERT INTO `nilai_psikomotoriks` (`id`, `siswa_id`, `kelas_id`, `guru_id`, `tahunajaran_id`, `is_baik`, `is_kurangbaik`, `is_buruk`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 2, 1, 0, 0, '2025-07-11 08:17:04', '2025-07-14 10:41:30'),
(3, 6, 1, 9, 4, 1, 0, 0, '2025-08-06 09:05:48', '2025-08-06 09:05:48'),
(4, 7, 1, 9, 4, 1, 0, 0, '2025-08-06 09:05:48', '2025-08-06 09:05:48');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ppdb`
--

CREATE TABLE `ppdb` (
  `id` int(11) NOT NULL,
  `register_id` varchar(100) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `agama` varchar(50) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `jurusan` varchar(100) NOT NULL,
  `nama_ayah` varchar(100) NOT NULL,
  `pekerjaan_ayah` varchar(100) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `pekerjaan_ibu` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `kk` varchar(255) NOT NULL,
  `akta` varchar(255) NOT NULL,
  `ijazah` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ppdb`
--

INSERT INTO `ppdb` (`id`, `register_id`, `foto`, `nama`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `jenis_kelamin`, `agama`, `nik`, `nisn`, `asal_sekolah`, `jurusan`, `nama_ayah`, `pekerjaan_ayah`, `nama_ibu`, `pekerjaan_ibu`, `no_hp`, `kk`, `akta`, `ijazah`, `status`, `created_at`, `updated_at`) VALUES
(6, '1754465982', 'ppdb/foto/r2pn4kZoSaq8TyMOJQXsJvGoWYfvydFn658PHcPz.jpg', 'Sugeng Terbaru', 'Palembang', '2025-08-06', 'Palembang', 'Laki-laki', 'Islam', '1234567890123454', '12345678903', 'SMPN 1 Palembang', 'TBSM', 'Daddy', 'wiraswasta', 'Mommy', 'irt', '081234567890', 'ppdb/kk/ZiaIdAbrMDhhDRddm5xhsvAZW0XPsAfulPrGyHI3.pdf', 'ppdb/akta/jq7aP5fND9qh5YwtSeEf5lg3kCyYTdXy82r27OMH.pdf', 'ppdb/ijazah/dx84oIBdJB7ikL5N02V1RKS2B8VIhpAGEWQa04ot.pdf', 1, '2025-08-06 07:39:43', '2025-08-06 09:14:49');

-- --------------------------------------------------------

--
-- Table structure for table `profil_sekolah`
--

CREATE TABLE `profil_sekolah` (
  `id` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `sambutan` text DEFAULT NULL,
  `kepala_sekolah` varchar(100) DEFAULT NULL,
  `status_ppdb` tinyint(4) DEFAULT 0,
  `kalimat_ppdb` varchar(255) DEFAULT NULL,
  `keterangan_ppdb` text DEFAULT NULL,
  `visi` text DEFAULT NULL,
  `misi` text DEFAULT NULL,
  `motto` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `profil_sekolah`
--

INSERT INTO `profil_sekolah` (`id`, `foto`, `sambutan`, `kepala_sekolah`, `status_ppdb`, `kalimat_ppdb`, `keterangan_ppdb`, `visi`, `misi`, `motto`, `created_at`, `updated_at`) VALUES
(1, '1751956320.png', 'Puji syukur kehadirat Allah SWT atas rahmat dan karunia-Nya, kami dapat terus mengembangkan SMK Al-Amien Tegal menjadi lembaga pendidikan yang unggul dan berkarakter. Dengan semangat \'Unggul dalam Prestasi, Berakhlak Mulia\', kami berkomitmen untuk memberikan pendidikan terbaik yang mengintegrasikan ilmu pengetahuan, teknologi, dan nilai-nilai keislaman. Selamat datang di website resmi kami, semoga dapat menjadi jembatan informasi antara sekolah dengan masyarakat.', 'Drs. H. Ahmad Fauzi, M.Pd.', 1, 'Penerimaan Peserta Didik Baru Tahun Ajaran 2026/2027', 'Silahkan lihat alur pendaftaran di bawah ini untuk mendaftar ke SMK Al-Amien Tegal New', 'Menjadi SMK Unggulan yang menghasilkan lulusan kompeten, berakhlak mulia, berwawasan lingkungan, dan siap bersaing di era global', '[\"Menyelenggarakan pendidikan kejuruan yang berkualitas dengan berbasis teknologi informasi\",\"Mengembangkan kurikulum yang adaptif terhadap perkembangan industri\",\"Menumbuhkan karakter islami melalui pembiasaan nilai-nilai agama dalam kehidupan sehari-hari\",\"Meningkatkan kompetensi guru melalui pengembangan profesi berkelanjutan\",\"Membangun kerjasama dengan dunia industri dan perguruan tinggi\",\"Menciptakan lingkungan sekolah yang bersih, hijau, dan nyaman\",\"Mengembangkan jiwa wirausaha peserta didik melalui program kewirausahaan\"]', 'Unggul dalam Prestasi, Berakhlak Mulia, Berakhlak Mulia, Berakhlak Mulia', '2025-07-08 06:27:50', '2025-08-06 07:37:18');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('dI5LkN028TXCfEDxnaEeA4j5iGsUyNrOI3l5qqAW', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidTRyTjB5UFhzTkNPM2g0aWhWWGtiV2xYZmZIQ2syOHZTbEM1eERPaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTU6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9wYW5lbC9qYWR3YWxwZWxhamFyYW50YW1iYWgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1754535917),
('FvwhkRxbKzPfukJioMVYXmD9Ri8TGs3qw7oN7D9I', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiTlIyMlVxNXBQa3NLSDNrV0VjWE15YmptdlB2WkxwUEZxdFRRc01XeCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9wYW5lbCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6NTg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9ndXJ1L2Fic2Vuc2lzaXN3YT9rZWxhcz0zJnNlbWVzdGVyPTQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1754471861);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `birth_place` varchar(100) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `gender` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `ayah` varchar(100) DEFAULT NULL,
  `pekerjaan_ayah` varchar(100) DEFAULT NULL,
  `ibu` varchar(100) DEFAULT NULL,
  `pekerjaan_ibu` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `naik_kelas` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `photo`, `nis`, `nisn`, `nik`, `name`, `birth_place`, `birth_date`, `address`, `religion`, `gender`, `ayah`, `pekerjaan_ayah`, `ibu`, `pekerjaan_ibu`, `phone`, `kelas_id`, `status`, `user_id`, `naik_kelas`, `created_at`, `updated_at`) VALUES
(2, 'siswa1751944924.png', '2020120', '1231221', '3123213', 'Sugeng', 'Palembang', '2025-07-08', 'karangsari sukorejo blitar', 'Islam', 'Laki-laki', 'Deddy', 'Wiraswasta', 'Mommy', 'Ibu Rumah Tangga', '081249847527', 2, 1, 7, 0, '2025-07-08 03:22:04', '2025-07-16 10:26:17'),
(6, 'siswa1754387982.jpg', '001', '12345678901', '1234849576', 'Sherlyn', 'Palembang', '2025-08-05', 'Palembang', 'Islam', 'Laki-laki', 'Deddy', 'wiraswasta', 'Mommy', 'irt', '081234567890', 1, 1, 38, 0, '2025-08-05 09:47:22', '2025-08-05 09:59:42'),
(7, 'siswa1754448188.jpg', '002', '12345678902', '1234567890123455', 'Sherlyn New', 'Palembang', '2025-08-06', 'Palembang', 'Islam', 'Perempuan', 'Daddy', 'wiraswasta', 'Mommy', 'irt', '081234567890', 1, 1, 39, 0, '2025-08-06 02:43:09', '2025-08-06 08:56:59'),
(8, 'siswa1754471689.jpg', '003', '12345678903', '1234567890123454', 'Sugeng Terbaru', 'Palembang', '2025-08-06', 'Palembang', 'Islam', 'Laki-laki', 'Daddy', 'wiraswasta', 'Mommy', 'irt', '081234567890', 1, 1, 42, 0, '2025-08-06 09:14:49', '2025-08-06 09:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `nig` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `birth_place` varchar(100) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `gender` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `photo`, `nig`, `name`, `birth_place`, `birth_date`, `address`, `religion`, `gender`, `phone`, `status`, `user_id`, `created_at`, `updated_at`) VALUES
(3, '1752295510.jpg', 182738, 'Administrator', 'Palembang', '2025-07-12', 'Palembang Kota', 'Islam', 'Laki-laki', '081234567890', 'Tata Usaha', 1, '2025-07-12 03:13:06', '2025-07-12 04:45:10'),
(7, NULL, 29047209374, 'Staff Baru', 'Palembang', '2025-08-06', 'Palembang', 'Islam', 'Laki-laki', '081234567890', 'Sekretaris', 41, '2025-08-06 08:55:21', '2025-08-06 08:55:21');

-- --------------------------------------------------------

--
-- Table structure for table `staff_sekolahs`
--

CREATE TABLE `staff_sekolahs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_sekolahs`
--

INSERT INTO `staff_sekolahs` (`id`, `nama`, `jabatan`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Drs. Bambang Susanto, M.Pd.', 'Wakil Kepala Sekolah', 'staffsekolah/CEbXf11T3NOITNwlwQvTXyR0iggQtaa2dkvS4VJY.jpg', '2025-07-14 09:04:02', '2025-07-14 09:04:02');

-- --------------------------------------------------------

--
-- Table structure for table `tahunajarans`
--

CREATE TABLE `tahunajarans` (
  `idtahunajaran` bigint(20) UNSIGNED NOT NULL,
  `tahun` varchar(255) NOT NULL,
  `semester` varchar(6) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tahunajarans`
--

INSERT INTO `tahunajarans` (`idtahunajaran`, `tahun`, `semester`, `status`) VALUES
(1, '2025/2026', 'Ganjil', 0),
(2, '2025/2026', 'Genap', 0),
(4, '2026/2027', 'Ganjil', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tentangs`
--

CREATE TABLE `tentangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fb` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `twitter` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nohp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `waktu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gmaps` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tentangs`
--

INSERT INTO `tentangs` (`id`, `deskripsi`, `fb`, `twitter`, `instagram`, `youtube`, `alamat`, `nohp`, `email`, `waktu`, `gmaps`, `created_at`, `updated_at`) VALUES
(1, 'SMK Al-Amien Tegal adalah lembaga pendidikan kejuruan yang berdiri sejak tahun 1998 dengan visi\r\n                        menjadi sekolah kejuruan unggulan yang menghasilkan lulusan kompeten, berakhlak mulia, dan siap\r\n                        kerja.', 'https://facebook.com', 'https://twitter.com', 'https://instagram.com', 'https://youtube.com', 'Jl. Raya Prenduan No. 123, Tegal, Jawa Tengah', '(0283) 1234567', 'info@smkal-amientegal.sch.id', 'Senin-Jumat: 07.00 - 16.00 WIB', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1979.581232507026!2d113.67124759479107!3d-7.107162699284783!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd9df59caf2c6df%3A0xe118eabbc8b721e5!2sSMK%20Al%20-Amien%20Tegal!5e0!3m2!1sen!2sid!4v175', '2025-07-14 07:55:30', '2025-07-14 08:00:27');

-- --------------------------------------------------------

--
-- Table structure for table `training_models`
--

CREATE TABLE `training_models` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `afektif` enum('baik','kurangbaik','buruk') COLLATE utf8mb4_unicode_ci NOT NULL,
  `psikomotorik` enum('baik','kurangbaik','buruk') COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` enum('berprestasi','tidak berprestasi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `training_models`
--

INSERT INTO `training_models` (`id`, `afektif`, `psikomotorik`, `label`, `created_at`, `updated_at`) VALUES
(1, 'baik', 'baik', 'berprestasi', NULL, NULL),
(2, 'baik', 'kurangbaik', 'berprestasi', NULL, NULL),
(3, 'kurangbaik', 'baik', 'berprestasi', NULL, NULL),
(4, 'buruk', 'buruk', 'tidak berprestasi', NULL, NULL),
(5, 'kurangbaik', 'buruk', 'tidak berprestasi', NULL, NULL),
(6, 'buruk', 'kurangbaik', 'tidak berprestasi', NULL, NULL),
(7, 'baik', 'buruk', 'berprestasi', NULL, NULL),
(8, 'kurangbaik', 'kurangbaik', 'tidak berprestasi', NULL, NULL),
(9, 'baik', 'baik', 'berprestasi', NULL, NULL),
(10, 'buruk', 'baik', 'tidak berprestasi', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_plain` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `password_plain`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@gmail.com', NULL, '$2y$12$JietCj2i2PGYNleb1J3CfeVDqjD/nPHqncaQERWR.ipZ0Qz1vw69G', '', 'Admin', NULL, NULL, '2025-06-26 04:19:17'),
(4, 'Bambang', 'guru', 'guru@gmail.com', NULL, '$2y$12$m3cKojX4Crihj1XbtiS9PulvBeL.bm.fXeBPoLLdZa3Jo3IbE8Oa6', 'guru', 'Guru', NULL, NULL, '2025-07-16 07:18:43'),
(5, 'Bambang', 'walikelas', 'walikelas@gmail.com', NULL, '$2y$12$KptNIXfTwsWZz0gHtOml7OQiu49PmTPQ522s6S3ldcy1vOHvZboIO', 'walikelas', 'Wali Kelas', NULL, NULL, '2025-07-16 07:42:13'),
(7, 'Sugeng', 'sugeng', 'sugeng@gmail.com', NULL, '$2y$12$wcnBIyDYNJkRSTyoFjM1QecT23WRrqYhyTMqu4vVsN6XW.R8xEnv.', 'sugeng', 'Siswa', NULL, NULL, '2025-07-16 08:01:07'),
(23, 'Siswa Baru', 'siswa', NULL, NULL, '$2y$12$2Rh8oygbAJCLkXjkbg7Xoeb/9b85yQryAjzXyoWb8ddZWFB8b.uuO', '', 'Siswa', NULL, '2025-07-12 04:12:21', '2025-07-12 04:14:01'),
(24, 'Guru Baru', 'gurunew', NULL, NULL, '$2y$12$mztCrtgstYnEfjDkOhU2n.pV9Ml3vuw5D/1qy2t2uuH5pwri3Tfvy', 'gurunew', 'Guru', NULL, '2025-07-14 10:43:47', '2025-07-16 07:15:21'),
(25, 'Tester Admin', 'adminbaru', NULL, NULL, '$2y$12$m7YrPljuxj2udxS5C.k0NeIDKVS9cbC6.m785.eV6ijGrgMrsOua6', 'adminbaru123', 'Admin', NULL, '2025-07-16 03:48:10', '2025-07-16 06:29:36'),
(28, 'Walikelas New', 'walikelasnew', NULL, NULL, '$2y$12$O3ZW7fDFHOlgKS7Z273/3.OONSGd9iUCd7wd4J0i.LzX43JbhZ9ha', 'walikelas', 'Wali Kelas', NULL, '2025-07-16 07:50:43', '2025-07-16 07:50:43'),
(35, 'Guru Agustus', 'guruagustus', NULL, NULL, '$2y$12$DvUfrH8RTVorxFjp3h/JfOIXYR.P46IB7urgfsy6ZoUe8N9MbbStu', 'guruagustus', 'Guru', NULL, '2025-08-05 08:58:15', '2025-08-06 09:04:40'),
(37, 'Guru Agustus', 'guruagustus', NULL, NULL, '$2y$12$9epQ1m9IMuWD5QSCs2Q6L.Xuycj1IYmy5KSZV3qNGroVLqkwL/Lwq', 'guruagustuswk', 'Wali Kelas', NULL, '2025-08-05 09:27:53', '2025-08-06 08:56:39'),
(38, 'Sherlyn', 'sherlyn', NULL, NULL, '$2y$12$9GjDm5xtfsqVIXvG3sQnsO2uitNsgCbXrRPSIMkzx59xTPZoQeLr2', '001', 'Siswa', NULL, '2025-08-05 09:47:22', '2025-08-05 09:47:22'),
(39, 'Sherlyn', 'sherlynnew', NULL, NULL, '$2y$12$AmvFwSGOp3vUdRLlLxw1Xuruf2XPcXbS/1TK7UEYMQwmYU4/3Ku/y', 'sherlynnew', 'Siswa', NULL, '2025-08-06 02:43:09', '2025-08-06 08:57:16'),
(41, 'Staff Baru', 'staffbaru', NULL, NULL, '$2y$12$6iEHdZw9jSNJhvTx/3oFSuK22X.EFeEdXetVm1DpZZO/yWcD3N9em', 'staffbaru', 'Admin', NULL, '2025-08-06 08:55:21', '2025-08-06 08:56:06'),
(42, 'Sugeng Terbaru', 'sugengterbaru', NULL, NULL, '$2y$12$I0eGCPaskEYQr3K2jfMW1uP9U/7utI7outbwxphlab5e6xWqrEimG', '003', 'Siswa', NULL, '2025-08-06 09:14:49', '2025-08-06 09:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `wali_kelas`
--

CREATE TABLE `wali_kelas` (
  `id` int(11) NOT NULL,
  `nig` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `kelas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `wali_kelas`
--

INSERT INTO `wali_kelas` (`id`, `nig`, `name`, `kelas_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 123123, 'Bambang', 1, 5, '2025-07-07 08:40:41', '2025-07-12 06:16:44'),
(8, 18237192, 'Guru Agustus', 2, 37, '2025-08-05 09:27:53', '2025-08-05 09:27:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensis`
--
ALTER TABLE `absensis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absensis_kelas_id_foreign` (`kelas_id`),
  ADD KEY `absensis_siswa_id_foreign` (`siswa_id`),
  ADD KEY `absensis_tahunajaran_id_foreign` (`tahunajaran_id`),
  ADD KEY `absensis_guru_id_foreign` (`guru_id`);

--
-- Indexes for table `beritas`
--
ALTER TABLE `beritas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galery`
--
ALTER TABLE `galery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nig` (`nig`),
  ADD KEY `guru_user_id_foreign` (`user_id`);

--
-- Indexes for table `jadwalpelajarans`
--
ALTER TABLE `jadwalpelajarans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwalpelajarans_guru_id_foreign` (`guru_id`),
  ADD KEY `jadwalpelajarans_kelas_id_foreign` (`kelas_id`);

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
-- Indexes for table `jurusans`
--
ALTER TABLE `jurusans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `matapelajarans`
--
ALTER TABLE `matapelajarans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `matapelajarans_guru_id_foreign` (`guru_id`),
  ADD KEY `matapelajarans_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilais`
--
ALTER TABLE `nilais`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nilais_guru_id_foreign` (`guru_id`),
  ADD KEY `nilais_kelas_id_foreign` (`kelas_id`),
  ADD KEY `nilais_siswa_id_foreign` (`siswa_id`),
  ADD KEY `nilais_tahunajaran_id_foreign` (`tahunajaran_id`);

--
-- Indexes for table `nilai_afektifs`
--
ALTER TABLE `nilai_afektifs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nilai_afektifs_kelas_id_foreign` (`kelas_id`),
  ADD KEY `nilai_afektifs_siswa_id_foreign` (`siswa_id`),
  ADD KEY `nilai_afektifs_tahunajaran_id_foreign` (`tahunajaran_id`),
  ADD KEY `nilai_afektifs_guru_id_foreign` (`guru_id`);

--
-- Indexes for table `nilai_psikomotoriks`
--
ALTER TABLE `nilai_psikomotoriks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nilai_psikomotoriks_kelas_id_foreign` (`kelas_id`),
  ADD KEY `nilai_psikomotoriks_siswa_id_foreign` (`siswa_id`),
  ADD KEY `nilai_psikomotoriks_tahunajaran_id_foreign` (`tahunajaran_id`),
  ADD KEY `nilai_psikomotoriks_guru_id_foreign` (`guru_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `ppdb`
--
ALTER TABLE `ppdb`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `nisn` (`nisn`);

--
-- Indexes for table `profil_sekolah`
--
ALTER TABLE `profil_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `nisn` (`nisn`),
  ADD KEY `siswa_kelas_id_foreign` (`kelas_id`),
  ADD KEY `siswa_user_id_foreign` (`user_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nig` (`nig`),
  ADD KEY `staff_user_id_foreign` (`user_id`);

--
-- Indexes for table `staff_sekolahs`
--
ALTER TABLE `staff_sekolahs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tahunajarans`
--
ALTER TABLE `tahunajarans`
  ADD PRIMARY KEY (`idtahunajaran`);

--
-- Indexes for table `tentangs`
--
ALTER TABLE `tentangs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_models`
--
ALTER TABLE `training_models`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wali_kelas_nig_foreign` (`nig`),
  ADD KEY `wali_kelas_kelas_id_foreign` (`kelas_id`),
  ADD KEY `wali_kelas_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensis`
--
ALTER TABLE `absensis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `beritas`
--
ALTER TABLE `beritas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `galery`
--
ALTER TABLE `galery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `jadwalpelajarans`
--
ALTER TABLE `jadwalpelajarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jurusans`
--
ALTER TABLE `jurusans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `matapelajarans`
--
ALTER TABLE `matapelajarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `nilais`
--
ALTER TABLE `nilais`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `nilai_afektifs`
--
ALTER TABLE `nilai_afektifs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `nilai_psikomotoriks`
--
ALTER TABLE `nilai_psikomotoriks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ppdb`
--
ALTER TABLE `ppdb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `profil_sekolah`
--
ALTER TABLE `profil_sekolah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `staff_sekolahs`
--
ALTER TABLE `staff_sekolahs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tahunajarans`
--
ALTER TABLE `tahunajarans`
  MODIFY `idtahunajaran` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tentangs`
--
ALTER TABLE `tentangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `training_models`
--
ALTER TABLE `training_models`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensis`
--
ALTER TABLE `absensis`
  ADD CONSTRAINT `absensis_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensis_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensis_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensis_tahunajaran_id_foreign` FOREIGN KEY (`tahunajaran_id`) REFERENCES `tahunajarans` (`idtahunajaran`) ON DELETE CASCADE;

--
-- Constraints for table `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `guru_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jadwalpelajarans`
--
ALTER TABLE `jadwalpelajarans`
  ADD CONSTRAINT `jadwalpelajarans_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwalpelajarans_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `matapelajarans`
--
ALTER TABLE `matapelajarans`
  ADD CONSTRAINT `matapelajarans_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `matapelajarans_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nilais`
--
ALTER TABLE `nilais`
  ADD CONSTRAINT `nilais_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilais_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilais_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilais_tahunajaran_id_foreign` FOREIGN KEY (`tahunajaran_id`) REFERENCES `tahunajarans` (`idtahunajaran`) ON DELETE CASCADE;

--
-- Constraints for table `nilai_afektifs`
--
ALTER TABLE `nilai_afektifs`
  ADD CONSTRAINT `nilai_afektifs_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_afektifs_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_afektifs_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_afektifs_tahunajaran_id_foreign` FOREIGN KEY (`tahunajaran_id`) REFERENCES `tahunajarans` (`idtahunajaran`) ON DELETE CASCADE;

--
-- Constraints for table `nilai_psikomotoriks`
--
ALTER TABLE `nilai_psikomotoriks`
  ADD CONSTRAINT `nilai_psikomotoriks_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_psikomotoriks_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_psikomotoriks_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nilai_psikomotoriks_tahunajaran_id_foreign` FOREIGN KEY (`tahunajaran_id`) REFERENCES `tahunajarans` (`idtahunajaran`) ON DELETE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  ADD CONSTRAINT `wali_kelas_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `wali_kelas_nig_foreign` FOREIGN KEY (`nig`) REFERENCES `guru` (`nig`) ON DELETE CASCADE,
  ADD CONSTRAINT `wali_kelas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
