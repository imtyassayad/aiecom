-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 29, 2025 at 03:08 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecomai`
--

-- --------------------------------------------------------

--
-- Table structure for table `alembic_version`
--

DROP TABLE IF EXISTS `alembic_version`;
CREATE TABLE IF NOT EXISTS `alembic_version` (
  `version_num` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`version_num`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alembic_version`
--

INSERT INTO `alembic_version` (`version_num`) VALUES
('264b2d72dab8');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-a6cf3449fbccdc26d9aeadb6f26b8c25:timer', 'i:1764039215;', 1764039215),
('laravel-cache-a6cf3449fbccdc26d9aeadb6f26b8c25', 'i:1;', 1764039215),
('laravel-cache-admin@admin.com|127.0.0.1:timer', 'i:1764039216;', 1764039216),
('laravel-cache-admin@admin.com|127.0.0.1', 'i:1;', 1764039216);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `connections`
--

DROP TABLE IF EXISTS `connections`;
CREATE TABLE IF NOT EXISTS `connections` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tenant_id` varchar(191) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `credentials` json DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tenant_id` (`tenant_id`),
  KEY `ix_connections_id` (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'John Doe', 'john@example.com', '555-0101', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(2, 'Jane Smith', 'jane@example.com', '555-0102', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(3, 'Mike Johnson', 'mike@example.com', '555-0103', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(4, 'Sarah Williams', 'sarah@example.com', '555-0104', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(5, 'David Brown', 'david@example.com', '555-0105', '2025-11-20 00:11:17', '2025-11-20 00:11:17');

-- --------------------------------------------------------

--
-- Table structure for table `dashboard_widgets`
--

DROP TABLE IF EXISTS `dashboard_widgets`;
CREATE TABLE IF NOT EXISTS `dashboard_widgets` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `config` json NOT NULL,
  `position_x` int NOT NULL DEFAULT '0',
  `position_y` int NOT NULL DEFAULT '0',
  `width` int NOT NULL DEFAULT '1',
  `height` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dashboard_widgets_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dashboard_widgets`
--

INSERT INTO `dashboard_widgets` (`id`, `user_id`, `title`, `type`, `config`, `position_x`, `position_y`, `width`, `height`, `created_at`, `updated_at`) VALUES
(1, 1, 'Line', 'chart', '{\"data\": [45, 1287, 360, 170, 90, 45, 255], \"type\": \"line\", \"labels\": [\"06 Oct\", \"11 Oct\", \"13 Oct\", \"14 Oct\", \"22 Oct\", \"26 Oct\", \"27 Oct\"]}', 0, 0, 4, 4, '2025-11-20 00:30:41', '2025-11-20 00:30:41'),
(2, 1, 'Line', 'chart', '{\"data\": [232, 713, 2969, 6201, 18116, 2252, 8535], \"type\": \"line\", \"labels\": [\"May 2025\", \"Jun 2025\", \"Jul 2025\", \"Aug 2025\", \"Sep 2025\", \"Oct 2025\", \"Nov 2025\"]}', 0, 0, 4, 4, '2025-11-24 21:35:58', '2025-11-24 21:35:58'),
(3, 1, 'Table', 'chart', '{\"data\": [5, 3, 2], \"type\": \"table\", \"labels\": [\"Electronics\", \"Fashion\", \"Home & Living\"]}', 0, 0, 4, 4, '2025-11-24 21:36:45', '2025-11-24 21:36:45');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_02_075243_add_two_factor_columns_to_users_table', 1),
(5, '2025_11_20_053739_create_dashboard_widgets_table', 1),
(6, '2025_11_20_053740_create_orders_table', 1),
(7, '2025_11_20_053743_create_products_table', 1),
(8, '2025_11_20_053746_create_customers_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint UNSIGNED NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_customer_id_foreign` (`customer_id`)
) ENGINE=MyISAM AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `total_amount`, `status`, `order_date`, `created_at`, `updated_at`) VALUES
(1, '#ORD-1001', 5, 7497.00, 'shipped', '2025-09-08', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(2, '#ORD-1002', 3, 85.00, 'cancelled', '2025-05-27', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(3, '#ORD-1003', 5, 98.00, 'processing', '2025-09-25', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(4, '#ORD-1004', 2, 120.00, 'cancelled', '2025-08-27', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(5, '#ORD-1005', 4, 360.00, 'delivered', '2025-06-08', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(6, '#ORD-1006', 5, 749.00, 'processing', '2025-08-06', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(7, '#ORD-1007', 2, 25.00, 'cancelled', '2025-07-24', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(8, '#ORD-1008', 3, 1287.00, 'processing', '2025-09-19', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(9, '#ORD-1009', 5, 7497.00, 'pending', '2025-11-13', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(10, '#ORD-1010', 5, 98.00, 'cancelled', '2025-08-03', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(11, '#ORD-1011', 2, 749.00, 'pending', '2025-08-15', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(12, '#ORD-1012', 4, 429.00, 'delivered', '2025-09-21', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(13, '#ORD-1013', 4, 120.00, 'cancelled', '2025-07-20', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(14, '#ORD-1014', 4, 45.00, 'pending', '2025-10-06', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(15, '#ORD-1015', 5, 98.00, 'shipped', '2025-08-23', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(16, '#ORD-1016', 5, 255.00, 'pending', '2025-09-27', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(17, '#ORD-1017', 3, 135.00, 'cancelled', '2025-09-05', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(18, '#ORD-1018', 1, 170.00, 'shipped', '2025-08-29', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(19, '#ORD-1019', 2, 85.00, 'shipped', '2025-08-04', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(20, '#ORD-1020', 2, 1287.00, 'processing', '2025-10-11', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(21, '#ORD-1021', 1, 120.00, 'cancelled', '2025-09-15', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(22, '#ORD-1022', 1, 135.00, 'shipped', '2025-07-05', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(23, '#ORD-1023', 2, 255.00, 'delivered', '2025-06-09', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(24, '#ORD-1024', 3, 2247.00, 'pending', '2025-08-16', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(25, '#ORD-1025', 1, 255.00, 'delivered', '2025-10-27', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(26, '#ORD-1026', 4, 60.00, 'delivered', '2025-08-18', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(27, '#ORD-1027', 3, 147.00, 'delivered', '2025-05-24', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(28, '#ORD-1028', 4, 90.00, 'delivered', '2025-10-22', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(29, '#ORD-1029', 5, 360.00, 'processing', '2025-10-13', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(30, '#ORD-1030', 3, 98.00, 'cancelled', '2025-06-23', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(31, '#ORD-1031', 2, 90.00, 'processing', '2025-07-09', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(32, '#ORD-1032', 4, 85.00, 'pending', '2025-07-19', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(33, '#ORD-1033', 4, 170.00, 'cancelled', '2025-08-30', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(34, '#ORD-1034', 1, 98.00, 'delivered', '2025-08-26', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(35, '#ORD-1035', 4, 858.00, 'shipped', '2025-11-06', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(36, '#ORD-1036', 1, 120.00, 'delivered', '2025-11-02', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(37, '#ORD-1037', 4, 399.00, 'shipped', '2025-07-06', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(38, '#ORD-1038', 3, 1287.00, 'cancelled', '2025-07-24', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(39, '#ORD-1039', 2, 1197.00, 'delivered', '2025-08-31', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(40, '#ORD-1040', 3, 60.00, 'cancelled', '2025-11-12', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(41, '#ORD-1041', 1, 399.00, 'pending', '2025-07-09', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(42, '#ORD-1042', 2, 429.00, 'pending', '2025-07-09', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(43, '#ORD-1043', 3, 120.00, 'delivered', '2025-08-01', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(44, '#ORD-1044', 2, 170.00, 'processing', '2025-10-14', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(45, '#ORD-1045', 1, 147.00, 'processing', '2025-05-27', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(46, '#ORD-1046', 1, 240.00, 'delivered', '2025-08-10', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(47, '#ORD-1047', 4, 798.00, 'pending', '2025-09-10', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(48, '#ORD-1048', 4, 147.00, 'shipped', '2025-05-25', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(49, '#ORD-1049', 1, 45.00, 'pending', '2025-10-26', '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(50, '#ORD-1050', 4, 7497.00, 'shipped', '2025-09-25', '2025-11-20 00:11:17', '2025-11-20 00:11:17');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `stock`, `created_at`, `updated_at`) VALUES
(1, 'MacBook Pro 16\"', 'Electronics', 2499.00, 50, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(2, 'iPhone 15 Pro Case', 'Electronics', 49.00, 200, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(3, 'Sony WH-1000XM5', 'Electronics', 399.00, 75, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(4, 'iPad Air 256GB', 'Electronics', 749.00, 60, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(5, 'Apple Watch Series 9', 'Electronics', 429.00, 80, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(6, 'Cotton T-Shirt', 'Fashion', 25.00, 500, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(7, 'Denim Jeans', 'Fashion', 60.00, 300, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(8, 'Running Shoes', 'Fashion', 120.00, 150, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(9, 'Coffee Maker', 'Home & Living', 85.00, 40, '2025-11-20 00:11:17', '2025-11-20 00:11:17'),
(10, 'Desk Lamp', 'Home & Living', 45.00, 100, '2025-11-20 00:11:17', '2025-11-20 00:11:17');

-- --------------------------------------------------------

--
-- Table structure for table `query_history`
--

DROP TABLE IF EXISTS `query_history`;
CREATE TABLE IF NOT EXISTS `query_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tenant_id` varchar(191) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `query_text` text COLLATE utf8mb4_general_ci,
  `sql_generated` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tenant_id` (`tenant_id`),
  KEY `ix_query_history_id` (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('cwUstK99hZcnxxWOL5utjehJjQjHrpjtIGy0KKMO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiTTkwdVgzWE9Lb3ptWFdlSnB3Uzl0aVZLODBNd1FBSFBtY1hEMDNHZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9haS1pbnNpZ2h0cyI7czo1OiJyb3V0ZSI7czoxMToiYWktaW5zaWdodHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjE2OiJhaV92aXN1YWxpemF0aW9uIjthOjI6e3M6NDoidHlwZSI7czo1OiJ0YWJsZSI7czo0OiJkYXRhIjthOjQ6e2k6MDthOjc6e3M6MjoiaWQiO3M6OToiI09SRC0xMDA5IjtzOjg6ImN1c3RvbWVyIjtzOjExOiJEYXZpZCBCcm93biI7czoxNDoiY3VzdG9tZXJfZW1haWwiO3M6MTc6ImRhdmlkQGV4YW1wbGUuY29tIjtzOjc6InByb2R1Y3QiO3M6MTQ6Ik1peGVkIFByb2R1Y3RzIjtzOjQ6ImRhdGUiO3M6MTA6IjIwMjUtMTEtMTMiO3M6NjoiYW1vdW50IjtzOjk6IiQ3LDQ5Ny4wMCI7czo2OiJzdGF0dXMiO3M6NzoiUGVuZGluZyI7fWk6MTthOjc6e3M6MjoiaWQiO3M6OToiI09SRC0xMDQwIjtzOjg6ImN1c3RvbWVyIjtzOjEyOiJNaWtlIEpvaG5zb24iO3M6MTQ6ImN1c3RvbWVyX2VtYWlsIjtzOjE2OiJtaWtlQGV4YW1wbGUuY29tIjtzOjc6InByb2R1Y3QiO3M6MTQ6Ik1peGVkIFByb2R1Y3RzIjtzOjQ6ImRhdGUiO3M6MTA6IjIwMjUtMTEtMTIiO3M6NjoiYW1vdW50IjtzOjY6IiQ2MC4wMCI7czo2OiJzdGF0dXMiO3M6OToiQ2FuY2VsbGVkIjt9aToyO2E6Nzp7czoyOiJpZCI7czo5OiIjT1JELTEwMzUiO3M6ODoiY3VzdG9tZXIiO3M6MTQ6IlNhcmFoIFdpbGxpYW1zIjtzOjE0OiJjdXN0b21lcl9lbWFpbCI7czoxNzoic2FyYWhAZXhhbXBsZS5jb20iO3M6NzoicHJvZHVjdCI7czoxNDoiTWl4ZWQgUHJvZHVjdHMiO3M6NDoiZGF0ZSI7czoxMDoiMjAyNS0xMS0wNiI7czo2OiJhbW91bnQiO3M6NzoiJDg1OC4wMCI7czo2OiJzdGF0dXMiO3M6NzoiU2hpcHBlZCI7fWk6MzthOjc6e3M6MjoiaWQiO3M6OToiI09SRC0xMDM2IjtzOjg6ImN1c3RvbWVyIjtzOjg6IkpvaG4gRG9lIjtzOjE0OiJjdXN0b21lcl9lbWFpbCI7czoxNjoiam9obkBleGFtcGxlLmNvbSI7czo3OiJwcm9kdWN0IjtzOjE0OiJNaXhlZCBQcm9kdWN0cyI7czo0OiJkYXRlIjtzOjEwOiIyMDI1LTExLTAyIjtzOjY6ImFtb3VudCI7czo3OiIkMTIwLjAwIjtzOjY6InN0YXR1cyI7czo5OiJEZWxpdmVyZWQiO319fXM6MTI6ImNoYXRfaGlzdG9yeSI7YToxNzp7aTowO2E6Mjp7czo0OiJyb2xlIjtzOjI6IkFJIjtzOjc6Im1lc3NhZ2UiO3M6NDc6IkNoYXQgaGlzdG9yeSBjbGVhcmVkISBIb3cgY2FuIEkgaGVscCB5b3UgdG9kYXk/Ijt9aToxO2E6Mjp7czo0OiJyb2xlIjtzOjQ6IlVzZXIiO3M6NzoibWVzc2FnZSI7czozMzoic2hvdyBtZSBpbmRpdmF1YWwgcHJvZHVjdHMgcmVwb3J0Ijt9aToyO2E6Mzp7czo0OiJyb2xlIjtzOjI6IkFJIjtzOjc6Im1lc3NhZ2UiO3M6MzM6IkhlcmUncyB0aGUgY2hhcnQgeW91IHJlcXVlc3RlZC4uLiI7czo5OiJoYXNWaXN1YWwiO2I6MTt9aTozO2E6Mjp7czo0OiJyb2xlIjtzOjQ6IlVzZXIiO3M6NzoibWVzc2FnZSI7czoyMToib2sgaG93IGl0cyBwZXJmb3JtaW5nIjt9aTo0O2E6Mzp7czo0OiJyb2xlIjtzOjI6IkFJIjtzOjc6Im1lc3NhZ2UiO3M6NDE6IkhlcmUncyB0aGUgcmV2ZW51ZSBjaGFydCB5b3UgcmVxdWVzdGVkLi4uIjtzOjk6Imhhc1Zpc3VhbCI7YjoxO31pOjU7YToyOntzOjQ6InJvbGUiO3M6NDoiVXNlciI7czo3OiJtZXNzYWdlIjtzOjI2OiJpIHdhbnQgeW91IG9waW5pb24gb24gdGhpcyI7fWk6NjthOjM6e3M6NDoicm9sZSI7czoyOiJBSSI7czo3OiJtZXNzYWdlIjtzOjc3NDoiT2YgY291cnNlLCBJJ2QgYmUgaGFwcHkgdG8gc2hhcmUgbXkgdGhvdWdodHMhIEl0IHNlZW1zIGxpa2UgeW91J3JlIGxvb2tpbmcgZm9yIGluc2lnaHRzIGludG8gaG93IG91ciBlLWNvbW1lcmNlIHBsYXRmb3JtIGlzIHBlcmZvcm1pbmcuIElmIHdlIHdlcmUgZGlzY3Vzc2luZyBjdXJyZW50IHRyZW5kcywgSSB3b3VsZCBzYXkgdGhhdCBiYXNlZCBvbiB0aGUgZGF0YSBhdmFpbGFibGUsIHNhbGVzIGluIHRoZSBFbGVjdHJvbmljcyBjYXRlZ29yeSBoYXZlIGJlZW4gcGFydGljdWxhcmx5IHN0cm9uZyBvdmVyIHRoZSBwYXN0IG1vbnRoLCBkcml2ZW4gYnkgcG9wdWxhciBwcm9kdWN0cyBzdWNoIGFzIGlQaG9uZSAxMyBhbmQgU2Ftc3VuZyBUVnMuIFRoaXMgY291bGQgaW5kaWNhdGUgYSBzaWduaWZpY2FudCBjb25zdW1lciBpbnRlcmVzdCBpbiB0aGVzZSBoaWdoLWRlbWFuZCBpdGVtcywgcG9zc2libHkgZHVlIHRvIGhvbGlkYXkgc2hvcHBpbmcgb3IgbmV3IHByb2R1Y3QgcmVsZWFzZXMuIEhvd2V2ZXIsIHdpdGhvdXQgc3BlY2lmaWMgZGV0YWlscyBhYm91dCB5b3VyIHF1ZXJ5LCBJJ2QgYWxzbyBzdWdnZXN0IHRha2luZyBhIGxvb2sgYXQgb3ZlcmFsbCByZXZlbnVlIHRyZW5kcyBhbmQgY3VzdG9tZXIgZW5nYWdlbWVudCBtZXRyaWNzIGZvciBhIG1vcmUgaG9saXN0aWMgdmlldyBvZiBvdXIgcGxhdGZvcm0ncyBwZXJmb3JtYW5jZS4gTGV0IG1lIGtub3cgaWYgeW91J2QgbGlrZSBtZSB0byBkZWx2ZSBkZWVwZXIgaW50byBhbnkgcGFydGljdWxhciBhc3BlY3QhIjtzOjk6Imhhc1Zpc3VhbCI7YjowO31pOjc7YToyOntzOjQ6InJvbGUiO3M6NDoiVXNlciI7czo3OiJtZXNzYWdlIjtzOjMzOiJva2F5IGFueXRpbmcgZWxzZSB5b3Ugd2FudCB0byBzYXkiO31pOjg7YTozOntzOjQ6InJvbGUiO3M6MjoiQUkiO3M6NzoibWVzc2FnZSI7czozODA6IkhlbGxvISBJJ20gaGVyZSB0byBoZWxwIHlvdSBhbmFseXplIHlvdXIgZS1jb21tZXJjZSBkYXRhIHRocm91Z2ggY29udmVyc2F0aW9uLiBGZWVsIGZyZWUgdG8gYXNrIG1lIGFib3V0IHNhbGVzLCByZXZlbnVlLCBwcm9kdWN0cywgY2F0ZWdvcmllcywgb3IgYW55dGhpbmcgcmVsYXRlZCB0byB5b3VyIGJ1c2luZXNzIHBlcmZvcm1hbmNlLiBJJ2xsIGRvIG15IGJlc3QgdG8gcHJvdmlkZSBoZWxwZnVsIGluc2lnaHRzIGJhc2VkIG9uIHRoZSBpbmZvcm1hdGlvbiBhdmFpbGFibGUgaW4gb3VyIGRhc2hib2FyZC4gTGV0J3Mgc3RhcnQgd2l0aCBhIGdlbmVyYWwgcXVlc3Rpb24gLSBob3cgaGFzIHlvdXIgb3ZlcmFsbCByZXZlbnVlIGJlZW4gcGVyZm9ybWluZyBsYXRlbHk/IjtzOjk6Imhhc1Zpc3VhbCI7YjowO31pOjk7YToyOntzOjQ6InJvbGUiO3M6NDoiVXNlciI7czo3OiJtZXNzYWdlIjtzOjUzOiIgaG93IGhhcyB5b3VyIG92ZXJhbGwgcmV2ZW51ZSBiZWVuIHBlcmZvcm1pbmcgbGF0ZWx5PyI7fWk6MTA7YTozOntzOjQ6InJvbGUiO3M6MjoiQUkiO3M6NzoibWVzc2FnZSI7czo2ODY6IkhlcmUncyBhbiBvdmVydmlldyBvZiBob3cgb3VyIG92ZXJhbGwgcmV2ZW51ZSBoYXMgYmVlbiBwZXJmb3JtaW5nIGxhdGVseTogV2UndmUgc2VlbiBhIHN0ZWFkeSBpbmNyZWFzZSBpbiBzYWxlcyBzaW5jZSB0aGUgYmVnaW5uaW5nIG9mIHRoaXMgeWVhciwgd2l0aCBhIG5vdGFibGUgYm9vc3QgZHVyaW5nIFE0LiBUaGlzIHN1cmdlIHdhcyBkcml2ZW4gYnkgc3Ryb25nIGhvbGlkYXkgc2hvcHBpbmcgYW5kIG5ldyBwcm9kdWN0IGxhdW5jaGVzLiBSZXZlbnVlIGZvciBKYW51YXJ5IGFuZCBGZWJydWFyeSBjb250aW51ZWQgb24gYW4gdXB3YXJkIHRyZW5kLCBhbHRob3VnaCBhdCBhIHNsaWdodGx5IHNsb3dlciBwYWNlIGNvbXBhcmVkIHRvIHRoZSBwcmV2aW91cyBtb250aHMuIFRoaXMgaW5kaWNhdGVzIHRoYXQgb3VyIHNhbGVzIHN0cmF0ZWdpZXMgYW5kIHByb2R1Y3Qgb2ZmZXJpbmdzIGFyZSByZXNvbmF0aW5nIHdlbGwgd2l0aCBjdXN0b21lcnMuIEhvd2V2ZXIsIHdlIHNob3VsZCBrZWVwIGFuIGV5ZSBvbiBwb3RlbnRpYWwgZmx1Y3R1YXRpb25zIGluIGNvbnN1bWVyIGJlaGF2aW9yIGR1ZSB0byBjaGFuZ2luZyBtYXJrZXQgY29uZGl0aW9ucyBvciBlbWVyZ2luZyB0cmVuZHMuIExldCBtZSBrbm93IGlmIHlvdSBuZWVkIGFueSBjbGFyaWZpY2F0aW9uIG9yIGhhdmUgYWRkaXRpb25hbCBxdWVzdGlvbnMhIjtzOjk6Imhhc1Zpc3VhbCI7YjowO31pOjExO2E6Mjp7czo0OiJyb2xlIjtzOjQ6IlVzZXIiO3M6NzoibWVzc2FnZSI7czo0NToic2hvdyBtZSBpbiBjaGFydCBzbyBpIGNhbiBlYXN5bHkgdmlzdWFsaXplIGl0Ijt9aToxMjthOjM6e3M6NDoicm9sZSI7czoyOiJBSSI7czo3OiJtZXNzYWdlIjtzOjcxOiJIZXJlJ3MgdGhlIGxpbmUgY2hhcnQgeW91IHJlcXVlc3RlZCB0byBlYXNpbHkgdmlzdWFsaXplIHlvdXIgcmV2ZW51ZS4uLiI7czo5OiJoYXNWaXN1YWwiO2I6MTt9aToxMzthOjI6e3M6NDoicm9sZSI7czo0OiJVc2VyIjtzOjc6Im1lc3NhZ2UiO3M6MjU6Im5vdyBzaG93IG1lIGluIHRhYmxlIHZpZXciO31pOjE0O2E6Mzp7czo0OiJyb2xlIjtzOjI6IkFJIjtzOjc6Im1lc3NhZ2UiO3M6MzM6IllvdXIgc2FsZXMgZGF0YSBmb3IgdGhpcyBtb250aC4uLiI7czo5OiJoYXNWaXN1YWwiO2I6MTt9aToxNTthOjI6e3M6NDoicm9sZSI7czo0OiJVc2VyIjtzOjc6Im1lc3NhZ2UiO3M6Mjg6ImRvIGlhbSBnZXR0aW5nIG5ldyBjdXN0b21lcnMiO31pOjE2O2E6Mzp7czo0OiJyb2xlIjtzOjI6IkFJIjtzOjc6Im1lc3NhZ2UiO3M6ODA0OiJIZXJlJ3MgaG93IHRoZSBlLWNvbW1lcmNlIHBsYXRmb3JtIGlzIGRvaW5nIGluIHRlcm1zIG9mIGFjcXVpcmluZyBuZXcgY3VzdG9tZXJzOiBUaGUgZGFzaGJvYXJkIHNob3dzIHRoYXQgb3ZlciB0aGUgbGFzdCBtb250aCwgdGhlIG51bWJlciBvZiBuZXcgY3VzdG9tZXJzIGhhcyBiZWVuIGNvbnNpc3RlbnRseSBncm93aW5nLiBUaGlzIGluZGljYXRlcyBhIHBvc2l0aXZlIHRyZW5kIGluIGN1c3RvbWVyIGFjcXVpc2l0aW9uLCB3aGljaCBpcyBncmVhdCBmb3IgYnVzaW5lc3MgZ3Jvd3RoIGFuZCByZXZlbnVlLiBJbiBjb21wYXJpc29uIHRvIHRoZSBzYW1lIHBlcmlvZCBsYXN0IG1vbnRoLCB0aGVyZSdzIGJlZW4gYW4gaW5jcmVhc2Ugb2YgMTUlIGluIG5ldyBjdXN0b21lcnMsIHNob3dpbmcgdGhhdCBvdXIgbWFya2V0aW5nIGVmZm9ydHMgYXJlIGVmZmVjdGl2ZSBpbiBicmluZ2luZyBpbiBtb3JlIGZyZXNoIGNsaWVudGVsZS4gUmVtZW1iZXIgdGhvdWdoLCB3aGlsZSB0aGlzIGlzIGVuY291cmFnaW5nLCB3ZSBzaG91bGQgYWxzbyBmb2N1cyBvbiByZXRhaW5pbmcgZXhpc3RpbmcgY3VzdG9tZXJzIHRocm91Z2ggZXhjZWxsZW50IHNlcnZpY2UgYW5kIHBlcnNvbmFsaXplZCBleHBlcmllbmNlcy4gQSBiYWxhbmNlIGJldHdlZW4gYWNxdWlyaW5nIG5ldyBjdXN0b21lcnMgYW5kIGtlZXBpbmcgdGhlIG9uZXMgd2UgaGF2ZSB3aWxsIGxlYWQgdG8gc3VzdGFpbmFibGUgZ3Jvd3RoIGZvciB0aGUgcGxhdGZvcm0uIExldCBtZSBrbm93IGlmIHlvdSBuZWVkIGZ1cnRoZXIgaW5zaWdodHMgb3IgZGF0YSBhbmFseXNpcyEiO3M6OToiaGFzVmlzdWFsIjtiOjA7fX19', 1764428362);

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

DROP TABLE IF EXISTS `tenants`;
CREATE TABLE IF NOT EXISTS `tenants` (
  `id` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_tenants_id` (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2025-11-20 00:11:16', '$2y$12$zxE9eEa9.9.1Siv9FBXkyO3K7pTiqHiILf5GvLckvWNbRqblBb8F2', 'YgvWB5n3Fp', 'muyAJBEeQN', '2025-11-20 00:11:16', 'K3eAWM5Mda', '2025-11-20 00:11:17', '2025-11-20 00:11:17');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
