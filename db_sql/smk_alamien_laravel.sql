-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Waktu pembuatan: 07 Jul 2025 pada 03.57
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
-- Database: `smk_alamien_laravel`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `jadwalpelajarans`
--

CREATE TABLE `jadwalpelajarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `kelasjurusan` varchar(255) NOT NULL,
  `hari` varchar(255) NOT NULL,
  `jam` varchar(255) NOT NULL,
  `matapelajaran` varchar(255) NOT NULL,
  `guru` varchar(255) NOT NULL,
  `waktu` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jadwalpelajarans`
--

INSERT INTO `jadwalpelajarans` (`id`, `created_at`, `updated_at`, `kelasjurusan`, `hari`, `jam`, `matapelajaran`, `guru`, `waktu`) VALUES
(1, '2025-07-05 12:02:26', '2025-07-05 12:02:26', 'X TBSM', 'Selasa', 'Jam 8', 'Mengendarai Mobil', 'Guruku', '09:00 - 12:00'),
(2, '2025-07-05 12:03:50', '2025-07-05 12:03:50', 'XI TBSM', 'Selasa', 'Jam 12', 'Membongkar Mesin Motor', 'Guru', '07:00 - 08:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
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
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `matapelajarans`
--

CREATE TABLE `matapelajarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `namaguru` varchar(255) NOT NULL,
  `nig` varchar(255) NOT NULL,
  `mapel` varchar(255) NOT NULL,
  `kelas` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `matapelajarans`
--

INSERT INTO `matapelajarans` (`id`, `namaguru`, `nig`, `mapel`, `kelas`, `created_at`, `updated_at`) VALUES
(1, 'Guruku', '', 'Teknik Mesin', 'X TBSM', '2025-07-05 12:36:54', '2025-07-05 12:36:54'),
(2, 'Guruku', '12101', 'Teknik Pengelasan', 'XI TBSM', '2025-07-05 12:40:11', '2025-07-05 12:40:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_05_181807_create_jadwalpelajarans_table', 2),
(5, '2025_07_05_192123_create_matapelajarans_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('9Hw7XI8pjL4FAVfV95Wa8r0eLw0Y8tnJWfKpDPqT', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSnVvVWQzaWFJU24wOXVFUGhDUjJtakpCbWR6Rnpaam1IckNqRnF1SCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMjcuMC4wLjE6ODA4MS9hZG1pbi9wYW5lbC9tYXRhcGVsYWphcmFuIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1751721123),
('raF00ySNQjSO3VJeIgxnQtvijaC4aSi3psqlbYtV', 1, '127.0.0.1', 'PostmanRuntime/7.42.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoid21WOGwwRzNhQ1lra2s4YUR1TDk4Y1RqaFZ0OUY2U0pmdHcza0FLViI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MzoiaHR0cDovLzEyNy4wLjAuMTo4MDgxL2FkbWluL3BhbmVsL21hdGFwZWxhamFyYW50YW1iYWgiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDgxL3BhbmVsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1751720883);

-- --------------------------------------------------------

--
-- Struktur dari tabel `staff`
--

CREATE TABLE `staff` (
  `idstaff` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tempatlahir` text NOT NULL,
  `tanggallahir` date NOT NULL,
  `alamat` text NOT NULL,
  `agama` varchar(255) NOT NULL,
  `jeniskelamin` varchar(255) NOT NULL,
  `nohp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tahunajarans`
--

CREATE TABLE `tahunajarans` (
  `idtahunajaran` int(11) NOT NULL,
  `kelasjurusan` varchar(255) NOT NULL,
  `tahun` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nig` varchar(255) DEFAULT NULL,
  `nis` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `jeniskelamin` varchar(255) NOT NULL,
  `nohp` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `status` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `matapelajaran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nig`, `nis`, `name`, `username`, `email`, `email_verified_at`, `password`, `jeniskelamin`, `nohp`, `alamat`, `status`, `role`, `remember_token`, `created_at`, `updated_at`, `matapelajaran`) VALUES
(1, '12312412', NULL, 'Administrator', 'admin', 'admin@gmail.com', NULL, '$2y$12$2atR43XmOEN7K0KUEXidT.r5H8c9CaxC4S8TEshqWcWz3UrEhvdXu', 'Laki-laki', '082282076702', 'Banyuasin', 'Tata Usaha', 'Admin', NULL, NULL, '2025-06-26 04:19:17', NULL),
(2, '123213', NULL, 'Fahrul Adib', 'sudendev', 'fahruladib9@gmail.com', NULL, '$2y$12$9rvW9fAmF7mZdQseoev8gu1uFw7gJu67HiyDaB.rJZhIQIttmgn.6', '', '', '', 'Tata-Usaha', 'Admin', NULL, NULL, NULL, NULL),
(3, '13112421213', NULL, 'Anton', 'anton', 'anton@gmail.com', NULL, '$2y$12$S5RKyMWsATIYx7DYxc7FKOa68vZ.xOKNRflhZf9v59T1jDTWU03Jq', '', '', '', 'Tata-Usaha', 'Admin', NULL, NULL, NULL, NULL),
(4, '131234123', NULL, 'Guru', 'guru', 'guru@gmail.com', NULL, '$2y$12$ZoB1AOiGZxMebpcQeaWAmOEqDwoFKcNnC3XtESndpicpcT2hl5soW', '', '', '', '', 'Guru', NULL, NULL, NULL, 'Matematika'),
(5, '3114213121421', NULL, 'Wali Kelas', 'walikelas', 'walikelas@gmail.com', NULL, '$2y$12$TAX5jia7g94wgv8VVfU79ep4uMb4RiNc2VWs7MbsgItSv/ilrchs2', '', '', '', '', 'Wali Kelas', NULL, NULL, NULL, NULL),
(6, NULL, '1231231', 'Siswa', 'siswa', 'siswa@gmail.com', NULL, '$2y$12$3UpyhLXz.KxlOMAf6JrJPOhJTioy.qFTQhV46HVuL2ljMWr7gbNcq', '', '', '', '', 'Siswa', NULL, NULL, NULL, NULL),
(7, NULL, '2020120', 'Sugeng', 'Sugeng', 'Sugeng@gmail.com', NULL, '$2y$12$m14IpYMiXnK6.hLdNw/.D.1HybsMQsY5pNenB/v2xWBWeP03itv9e', '', '', '', '', 'Siswa', NULL, NULL, NULL, NULL),
(8, '1202102', NULL, 'Waliekelas', 'Waliekelas', 'Waliekelas@gmaill.com', NULL, '$2y$12$r6D51SheKHPJ8F117tTEtOH/IVQC.YQYf56MuKoM9OpewcWbmgirO', '', '', '', '', 'Wali Kelas', NULL, NULL, NULL, NULL),
(9, '12101', NULL, 'Guruku', 'Guruku', 'Guruku@gmail.com', NULL, '$2y$12$Nwa74RwSLpMWfSkR38UMhuusnbURJDAGyQBX22YLhDVEYS4n37k.O', '', '', '', '', 'Guru', NULL, NULL, NULL, 'Guruku');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jadwalpelajarans`
--
ALTER TABLE `jadwalpelajarans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `matapelajarans`
--
ALTER TABLE `matapelajarans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`idstaff`);

--
-- Indeks untuk tabel `tahunajarans`
--
ALTER TABLE `tahunajarans`
  ADD PRIMARY KEY (`idtahunajaran`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jadwalpelajarans`
--
ALTER TABLE `jadwalpelajarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `matapelajarans`
--
ALTER TABLE `matapelajarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `staff`
--
ALTER TABLE `staff`
  MODIFY `idstaff` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tahunajarans`
--
ALTER TABLE `tahunajarans`
  MODIFY `idtahunajaran` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
