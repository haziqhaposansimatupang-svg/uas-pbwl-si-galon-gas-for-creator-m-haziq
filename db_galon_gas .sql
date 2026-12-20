-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 05:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_galon_gas`
--

-- --------------------------------------------------------

--
-- Table structure for table `pelanggans`
--

CREATE TABLE `pelanggans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_pelanggan` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `status_langganan` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggans`
--

INSERT INTO `pelanggans` (`id`, `kode_pelanggan`, `nama`, `no_hp`, `alamat`, `status_langganan`, `created_at`, `updated_at`) VALUES
(1, 'PLG-001', 'Budi Santoso', '081234567801', 'Jl. Melati No. 12, Medan', 'aktif', '2026-12-20 03:49:51', '2026-12-20 03:49:51'),
(2, 'PLG-002', 'Siti Aminah', '081234567802', 'Jl. Mawar No. 5, Medan', 'aktif', '2026-12-20 03:49:51', '2026-12-20 03:49:51'),
(3, 'PLG-003', 'Rudi Hartono', '081234567803', 'Jl. Kenanga No. 21, Medan', 'aktif', '2026-12-20 03:49:51', '2026-12-20 03:49:51'),
(4, 'PLG-004', 'Dewi Lestari', '081234567804', 'Jl. Anggrek Blok B3, Medan', 'aktif', '2026-12-20 03:49:51', '2026-12-19 21:40:43');

-- --------------------------------------------------------

--
-- Table structure for table `pesanans`
--

CREATE TABLE `pesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_pesanan` varchar(25) NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pesan` date NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `total_harga` int(10) UNSIGNED NOT NULL,
  `status_antar` enum('menunggu','diantar','selesai') NOT NULL DEFAULT 'menunggu',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanans`
--

INSERT INTO `pesanans` (`id`, `kode_pesanan`, `pelanggan_id`, `produk_id`, `user_id`, `tanggal_pesan`, `jumlah`, `total_harga`, `status_antar`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 'PSN-20261220-001', 1, 1, 1, '2026-12-20', 2, 44000, 'selesai', 'Titip di teras rumah', '2026-12-20 03:49:51', '2026-12-20 03:49:51'),
(2, 'PSN-20261220-002', 2, 3, 1, '2026-12-20', 1, 20000, 'selesai', 'Tukar tabung kosong', '2026-12-20 03:49:51', '2026-12-19 21:39:48'),
(3, 'PSN-20261220-003', 3, 2, 1, '2026-12-20', 3, 21000, 'diantar', 'Antar sore jam 16.00', '2026-12-20 03:49:51', '2026-12-19 21:39:57');

-- --------------------------------------------------------

--
-- Table structure for table `produks`
--

CREATE TABLE `produks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_produk` varchar(20) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `kategori` enum('Galon','Gas LPG') NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produks`
--

INSERT INTO `produks` (`id`, `kode_produk`, `nama_produk`, `kategori`, `harga`, `stok`, `created_at`, `updated_at`) VALUES
(1, 'PRD-001', 'Galon Aqua 19L', 'Galon', 22000, 45, '2026-12-20 03:49:51', '2026-12-20 03:49:51'),
(2, 'PRD-002', 'Galon Isi Ulang RO 19L', 'Galon', 7000, 80, '2026-12-20 03:49:51', '2026-12-19 21:39:57'),
(3, 'PRD-003', 'Gas LPG 3 Kg (Melon)', 'Gas LPG', 20000, 25, '2026-12-20 03:49:51', '2026-12-19 21:39:48'),
(4, 'PRD-004', 'Gas LPG 12 Kg (Bright Gas)', 'Gas LPG', 210000, 8, '2026-12-20 03:49:51', '2026-12-20 03:49:51');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('RAQ84BrexVJsi3VPlIOICge9JKsc6NZsADYw3nxi', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJJblY4YWJnNDRuQWplMnYzRWI4UnZQTk5sM1E3U0JSdGJ0R05RRjk1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvc2ktZ2Fsb24tZ2FzXC9wdWJsaWNcL3Byb2R1a3MiLCJyb3V0ZSI6InByb2R1a3MuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiJlMmI4ZTMxYWU3ZTFiZTRiOWVmOWI5OWRiZDA3YWYxMGZmNTBmMTYxNzA4YTk3ZTFiOTJmOGMyZDZhMTVkYmVmIn0=', 1797741969);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Depot', 'admin@gmail.com', NULL, '123', NULL, '2026-12-20 03:49:51', '2026-12-20 04:34:47'),
(2, 'Admin Depot', 'admin@galongas.test', NULL, '$2y$12$bJkqYDUtn0K0gG3hUncyju2cMvCJU7xPxS1bh9wiI.NxFLRjD9DW6', NULL, '2026-12-19 21:36:49', '2026-12-19 21:37:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pelanggans`
--
ALTER TABLE `pelanggans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pelanggans_kode_pelanggan_unique` (`kode_pelanggan`);

--
-- Indexes for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanans_kode_pesanan_unique` (`kode_pesanan`),
  ADD KEY `pesanans_pelanggan_id_foreign` (`pelanggan_id`),
  ADD KEY `pesanans_produk_id_foreign` (`produk_id`),
  ADD KEY `pesanans_user_id_foreign` (`user_id`);

--
-- Indexes for table `produks`
--
ALTER TABLE `produks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `produks_kode_produk_unique` (`kode_produk`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `pelanggans`
--
ALTER TABLE `pelanggans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pesanans`
--
ALTER TABLE `pesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `produks`
--
ALTER TABLE `produks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD CONSTRAINT `pesanans_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggans` (`id`),
  ADD CONSTRAINT `pesanans_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`),
  ADD CONSTRAINT `pesanans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
