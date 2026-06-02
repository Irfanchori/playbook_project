-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 12:28 PM
-- Server version: 10.4.32-MariaDB-log
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `playbook_db`
--
CREATE DATABASE IF NOT EXISTS `playbook_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `playbook_db`;

-- --------------------------------------------------------

--
-- Table structure for table `fines`
--

DROP TABLE IF EXISTS `fines`;
CREATE TABLE IF NOT EXISTS `fines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rental_id` int(11) NOT NULL,
  `fine_amount` int(11) NOT NULL,
  `fine_reason` text DEFAULT NULL,
  `fine_status` enum('unpaid','paid') DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `rental_id` (`rental_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fines`
--

INSERT INTO `fines` (`id`, `rental_id`, `fine_amount`, `fine_reason`, `fine_status`, `created_at`, `updated_at`) VALUES
(1, 4, 100000, 'Terlambat 2 jam', 'paid', '2026-05-25 13:11:16', '2026-05-25 13:12:44');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rental_id` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `amount` int(11) NOT NULL,
  `payment_status` enum('unpaid','paid','failed') DEFAULT 'unpaid',
  `payment_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `rental_id` (`rental_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `rental_id`, `payment_method`, `amount`, `payment_status`, `payment_note`, `created_at`, `updated_at`) VALUES
(5, 4, 'cash', 50000, 'paid', 'pembayaran pertama', '2026-05-25 12:55:58', '2026-05-25 13:03:08');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `permission_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_name` (`permission_name`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `permission_name`, `description`) VALUES
(1, 'manage_users', 'Admin dapat mengelola data pengguna'),
(2, 'manage_rooms', 'Admin dapat mengelola data room atau unit PlayStation'),
(3, 'manage_prices', 'Admin dapat mengelola paket harga rental'),
(4, 'view_all_reservations', 'Admin dapat melihat semua data reservasi'),
(5, 'confirm_reservation', 'Admin dapat mengonfirmasi reservasi'),
(6, 'cancel_any_reservation', 'Admin dapat membatalkan reservasi siapa pun'),
(7, 'manage_payment_status', 'Admin dapat mengubah status pembayaran'),
(8, 'view_reports', 'Admin dapat melihat laporan transaksi'),
(9, 'view_rooms', 'User dapat melihat daftar room PlayStation'),
(10, 'create_reservation', 'User dapat membuat reservasi'),
(11, 'view_own_reservation', 'User dapat melihat reservasi miliknya sendiri'),
(12, 'cancel_own_reservation', 'User dapat membatalkan reservasi miliknya sendiri'),
(13, 'edit_own_profile', 'User dapat mengubah profil sendiri');

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

DROP TABLE IF EXISTS `rentals`;
CREATE TABLE IF NOT EXISTS `rentals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `rental_unit_id` int(11) NOT NULL,
  `rental_package_id` int(11) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `total_price` int(11) NOT NULL,
  `guarantee_type` varchar(50) DEFAULT NULL,
  `guarantee_note` text DEFAULT NULL,
  `pickup_status` enum('waiting_pickup','picked_up','returned') DEFAULT 'waiting_pickup',
  `rental_status` enum('pending','confirmed','ongoing','completed','cancelled') DEFAULT 'pending',
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `rental_unit_id` (`rental_unit_id`),
  KEY `rental_package_id` (`rental_package_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`id`, `user_id`, `rental_unit_id`, `rental_package_id`, `start_datetime`, `end_datetime`, `total_price`, `guarantee_type`, `guarantee_note`, `pickup_status`, `rental_status`, `note`, `created_at`, `updated_at`) VALUES
(4, 2, 1, 1, '2026-05-25 11:35:28', '2026-05-25 14:35:28', 50000, 'KTP', 'KTP Asli', 'returned', 'completed', 'Rental pertama', '2026-05-25 09:35:28', '2026-05-25 09:48:13'),
(5, 2, 4, 4, '0000-00-00 00:00:00', '2026-05-31 07:21:08', 250000, 'KTP', 'KTP Asli', 'returned', 'completed', 'Rental testing', '2026-05-30 05:21:08', '2026-05-30 06:39:28'),
(6, 2, 1, 1, '0000-00-00 00:00:00', '2026-05-30 10:43:31', 60000, 'KTP', 'KTP Asli', 'waiting_pickup', 'cancelled', 'Rental testing', '2026-05-30 05:43:31', '2026-05-30 06:40:23');

-- --------------------------------------------------------

--
-- Table structure for table `rental_packages`
--

DROP TABLE IF EXISTS `rental_packages`;
CREATE TABLE IF NOT EXISTS `rental_packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_name` varchar(100) NOT NULL,
  `duration_hours` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_packages`
--

INSERT INTO `rental_packages` (`id`, `package_name`, `duration_hours`, `price`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Paket 3 Jam Premium', 3, 60000, 'Update test', 'inactive', '2026-05-25 06:55:29', '2026-05-26 05:09:36'),
(2, 'Paket 6 Jam', 6, 90000, 'Sewa PlayStation selama 6 jam.', 'active', '2026-05-25 06:55:29', '2026-05-25 06:55:29'),
(3, 'Paket 12 Jam', 12, 160000, 'Sewa PlayStation selama 12 jam.', 'active', '2026-05-25 06:55:29', '2026-05-25 06:55:29'),
(4, 'Paket 24 Jam', 24, 250000, 'Sewa PlayStation selama 1 hari.', 'active', '2026-05-25 06:55:29', '2026-05-25 06:55:29'),
(5, 'Paket 2 Jam', 2, 30000, 'Sewa PS di tempat selama 2 jam', 'active', '2026-05-25 13:54:38', '2026-05-25 13:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `rental_units`
--

DROP TABLE IF EXISTS `rental_units`;
CREATE TABLE IF NOT EXISTS `rental_units` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `unit_name` varchar(100) NOT NULL,
  `console_type` varchar(50) NOT NULL,
  `included_items` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('available','rented','maintenance','inactive') DEFAULT 'available',
  `condition_status` enum('good','minor_damage','damaged') DEFAULT 'good',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_units`
--

INSERT INTO `rental_units` (`id`, `unit_name`, `console_type`, `included_items`, `description`, `status`, `condition_status`, `created_at`, `updated_at`) VALUES
(1, 'PS5 Premium', 'PlayStation 5', '2 controller', 'Update unit', 'available', 'good', '2026-05-25 06:55:06', '2026-05-30 05:36:39'),
(2, 'PS4 Unit B', 'PlayStation 4', '1 unit PS4, 2 controller, kabel HDMI, kabel power', 'Unit PS4 standar untuk rental rumahan.', 'available', 'good', '2026-05-25 06:55:06', '2026-05-25 06:55:06'),
(3, 'PS5 Unit C', 'PlayStation 5', '1 unit PS5, 2 controller, 5 game digital, kabel HDMI, kabel power', 'Unit PS5 premium untuk keluarga atau acara kecil.', 'available', 'good', '2026-05-25 06:55:06', '2026-05-25 06:55:06'),
(4, 'PS5 Unit D', 'PlayStation 5', '2 controller', 'Unit baru', 'available', 'good', '2026-05-28 08:01:22', '2026-05-30 06:39:28');

-- --------------------------------------------------------

--
-- Table structure for table `rental_unit_images`
--

DROP TABLE IF EXISTS `rental_unit_images`;
CREATE TABLE IF NOT EXISTS `rental_unit_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rental_unit_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `rental_unit_id` (`rental_unit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`) VALUES
(1, 'admin', 'Pengelola sistem dengan akses penuh'),
(2, 'user', 'Pelanggan yang dapat melakukan reservasi PlayStation');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `role_id` (`role_id`),
  KEY `permission_id` (`permission_id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`) VALUES
(1, 1, 6),
(2, 1, 12),
(3, 1, 5),
(4, 1, 10),
(5, 1, 13),
(6, 1, 7),
(7, 1, 3),
(8, 1, 2),
(9, 1, 1),
(10, 1, 4),
(11, 1, 11),
(12, 1, 8),
(13, 1, 9),
(16, 1, 6),
(17, 1, 12),
(18, 1, 5),
(19, 1, 10),
(20, 1, 13),
(21, 1, 7),
(22, 1, 3),
(23, 1, 2),
(24, 1, 1),
(25, 1, 4),
(26, 1, 11),
(27, 1, 8),
(28, 1, 9),
(31, 2, 12),
(32, 2, 10),
(33, 2, 13),
(34, 2, 11),
(35, 2, 9);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `token`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Admin PlayBook', 'admin@playbook.com', 'admin12345', '081111111111', 'f314be8e9f70d1f7008f3fe05850d4e489e93c0d80e5638c55ae5c80b8cc7e07', 'active', '2026-05-25 06:44:20', '2026-05-30 13:48:16'),
(2, 2, 'User Test', 'userbaru@test.com', 'user12345', '081234567890', '9c8b0808faf1d01d90d07136b7f7baafd8c8a97d63b7001ff4acd58f547d968b', 'active', '2026-05-25 06:44:20', '2026-05-30 14:15:10'),
(3, 2, 'Irfan Test', 'irfan@test.com', '12345678', '081234567890', 'ffb3882bfba3ffa6144341d10be3b1a5166ba53ec2bf40159b978e33b175a68c', 'active', '2026-05-25 08:52:38', '2026-05-25 08:53:20'),
(4, 2, 'Irfan Test 2', 'irfan2@test.com', '12345678', '081393927150', 'b699f4d903e7fc7ec1c20e449e38590cbed39c47949adb6b8f9292d8a4810263', 'active', '2026-05-30 09:10:05', '2026-05-30 09:10:41'),
(5, 2, 'Testing Audit', 'audit@test.com', '12345678', '081234567890', NULL, 'active', '2026-05-30 13:45:32', '2026-05-30 13:50:27');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fines`
--
ALTER TABLE `fines`
  ADD CONSTRAINT `fines_ibfk_1` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`id`);

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`rental_unit_id`) REFERENCES `rental_units` (`id`),
  ADD CONSTRAINT `rentals_ibfk_3` FOREIGN KEY (`rental_package_id`) REFERENCES `rental_packages` (`id`);

--
-- Constraints for table `rental_unit_images`
--
ALTER TABLE `rental_unit_images`
  ADD CONSTRAINT `rental_unit_images_ibfk_1` FOREIGN KEY (`rental_unit_id`) REFERENCES `rental_units` (`id`);

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
