-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2026 at 06:15 AM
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
-- Database: `inventory-pos-cdsl`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'A',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `description`, `logo_url`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(2, 'Pusti', 'pusti', NULL, 'A', '2025-10-13 06:31:59', NULL, '2025-10-14 08:47:21', NULL);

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
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(10) DEFAULT 'A',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(1, 'Oil', 'Oil', 'A', '2025-10-13 07:22:18', NULL, '2025-10-14 08:47:42', NULL),
(2, 'Atta', 'Atta', 'A', '2025-10-13 07:22:27', NULL, '2025-10-14 08:48:53', NULL),
(4, 'Maida', 'Maida', 'A', '2025-10-14 08:49:07', NULL, NULL, NULL),
(5, 'Tea', 'Tea', 'A', '2025-10-14 08:49:19', NULL, NULL, NULL);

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
(4, '2025_10_12_063114_create_permission_tables', 1),
(5, '2025_10_12_063244_create_inventory_management_tables', 1),
(6, '2025_10_13_105544_create_purchase_orders_tables', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 8),
(5, 'App\\Models\\User', 5),
(6, 'App\\Models\\User', 6),
(8, 'App\\Models\\User', 7);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','paid','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `shipping_address` text DEFAULT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `email`, `phone`, `order_date`, `total_amount`, `discount_amount`, `status`, `payment_status`, `shipping_address`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(1, 9, NULL, NULL, NULL, '2025-10-16 11:43:27', 813.00, 0.00, 'pending', 'unpaid', 'aaa', '2025-10-16 11:43:27', NULL, '2025-10-16 11:43:27', NULL),
(3, 1, 'AAAAAA', 'aaaa@gmail.com', '013214522', '2025-10-16 17:54:17', 500.00, 0.00, 'pending', 'paid', 'Dhaka', '2025-10-16 11:54:17', NULL, '2025-10-16 11:54:17', NULL),
(7, NULL, 'Dhali Abir', 'dhali22@gmail.com', '0147852369', '2025-10-16 18:05:41', 1313.00, 0.00, 'pending', 'paid', 'Dhaka,Bangaladesh', '2025-10-16 12:05:41', NULL, '2025-10-16 12:05:41', NULL),
(10, NULL, 'Fahad', 'fahad@gmail.com', '0147521453', '2025-10-16 18:06:45', 2439.00, 0.00, 'pending', 'paid', 'Dhaka', '2025-10-16 12:06:45', NULL, '2025-10-16 12:06:45', NULL),
(11, NULL, 'jhon', 'jhon@mail.com', '01988888888', '2025-10-18 12:05:20', 1195.00, 0.00, 'pending', 'paid', 'Dhaka', '2025-10-18 06:05:20', NULL, '2025-10-18 06:05:20', NULL),
(12, NULL, 'abir tha', 'testing@gmail.com', '098987977897', '2025-10-18 12:22:19', 399.00, 0.00, 'pending', 'paid', 'Dhaka', '2025-10-18 06:22:19', NULL, '2025-10-18 06:22:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(1, 1, 2, 1, 813.00, '2025-10-16 11:43:27', NULL, NULL, NULL),
(2, 3, 5, 1, 500.00, '2025-10-16 11:54:17', NULL, NULL, NULL),
(6, 7, 2, 1, 813.00, '2025-10-16 12:05:41', NULL, NULL, NULL),
(7, 7, 5, 1, 500.00, '2025-10-16 12:05:41', NULL, NULL, NULL),
(10, 10, 2, 3, 813.00, '2025-10-16 12:06:45', NULL, NULL, NULL),
(11, 11, 2, 1, 813.00, '2025-10-18 06:05:20', NULL, NULL, NULL),
(12, 11, 8, 1, 382.00, '2025-10-18 06:05:20', NULL, NULL, NULL),
(13, 12, 4, 1, 17.00, '2025-10-18 06:22:19', NULL, NULL, NULL),
(14, 12, 8, 1, 382.00, '2025-10-18 06:22:19', NULL, NULL, NULL);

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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pos_sales`
--

CREATE TABLE `pos_sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `terminal_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `sale_datetime` datetime NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','card','mobile') NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pos_sales`
--

INSERT INTO `pos_sales` (`id`, `terminal_id`, `user_id`, `sale_datetime`, `total_amount`, `payment_method`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(5, 1, 1, '2025-10-14 11:55:22', 500.00, 'cash', '2025-10-14 11:55:22', NULL, '2025-10-14 11:55:22', NULL),
(6, 1, 1, '2025-10-14 12:13:30', 1313.00, 'cash', '2025-10-14 12:13:30', NULL, '2025-10-14 12:13:30', NULL),
(7, 1, 1, '2025-10-14 12:14:04', 1313.00, 'cash', '2025-10-14 12:14:04', NULL, '2025-10-14 12:14:04', NULL),
(8, 1, 1, '2025-10-14 12:14:15', 1313.00, 'cash', '2025-10-14 12:14:15', NULL, '2025-10-14 12:14:15', NULL),
(9, 1, 1, '2025-10-14 12:14:39', 813.00, 'cash', '2025-10-14 12:14:39', NULL, '2025-10-14 12:14:39', NULL),
(10, 1, 1, '2025-10-14 12:14:48', 813.00, 'cash', '2025-10-14 12:14:48', NULL, '2025-10-14 12:14:48', NULL),
(11, 1, 1, '2025-10-14 12:15:00', 813.00, 'cash', '2025-10-14 12:15:00', NULL, '2025-10-14 12:15:00', NULL),
(12, 1, 1, '2025-10-14 12:15:13', 500.00, 'cash', '2025-10-14 12:15:13', NULL, '2025-10-14 12:15:13', NULL),
(13, 1, 1, '2025-10-15 20:15:04', 813.00, 'cash', '2025-10-15 20:15:04', NULL, '2025-10-15 20:15:04', NULL),
(14, 1, 1, '2025-10-18 06:03:13', 2136.00, 'cash', '2025-10-18 06:03:13', NULL, '2025-10-18 06:03:13', NULL),
(15, 1, 1, '2025-10-18 06:30:22', 882.00, 'cash', '2025-10-18 06:30:22', NULL, '2025-10-18 06:30:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pos_sale_items`
--

CREATE TABLE `pos_sale_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sale_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pos_sale_items`
--

INSERT INTO `pos_sale_items` (`id`, `sale_id`, `product_id`, `quantity`, `unit_price`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(5, 5, 5, 1, 500.00, '2025-10-14 11:55:22', NULL, NULL, NULL),
(6, 6, 2, 1, 813.00, '2025-10-14 12:13:30', NULL, NULL, NULL),
(7, 6, 5, 1, 500.00, '2025-10-14 12:13:30', NULL, NULL, NULL),
(8, 7, 2, 1, 813.00, '2025-10-14 12:14:04', NULL, NULL, NULL),
(9, 7, 5, 1, 500.00, '2025-10-14 12:14:04', NULL, NULL, NULL),
(10, 8, 2, 1, 813.00, '2025-10-14 12:14:15', NULL, NULL, NULL),
(11, 8, 5, 1, 500.00, '2025-10-14 12:14:15', NULL, NULL, NULL),
(12, 9, 2, 1, 813.00, '2025-10-14 12:14:39', NULL, NULL, NULL),
(13, 10, 2, 1, 813.00, '2025-10-14 12:14:48', NULL, NULL, NULL),
(14, 11, 2, 1, 813.00, '2025-10-14 12:15:00', NULL, NULL, NULL),
(15, 12, 5, 1, 500.00, '2025-10-14 12:15:13', NULL, NULL, NULL),
(16, 13, 2, 1, 813.00, '2025-10-15 20:15:04', NULL, NULL, NULL),
(17, 14, 2, 1, 813.00, '2025-10-18 06:03:13', NULL, NULL, NULL),
(18, 14, 8, 1, 382.00, '2025-10-18 06:03:13', NULL, NULL, NULL),
(19, 14, 5, 1, 500.00, '2025-10-18 06:03:13', NULL, NULL, NULL),
(20, 14, 3, 1, 424.00, '2025-10-18 06:03:13', NULL, NULL, NULL),
(21, 14, 4, 1, 17.00, '2025-10-18 06:03:13', NULL, NULL, NULL),
(22, 15, 8, 1, 382.00, '2025-10-18 06:30:22', NULL, NULL, NULL),
(23, 15, 5, 1, 500.00, '2025-10-18 06:30:22', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pos_terminals`
--

CREATE TABLE `pos_terminals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pos_terminals`
--

INSERT INTO `pos_terminals` (`id`, `location`, `description`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(1, 'Mirpur,Dhaka', NULL, '2025-10-14 11:37:41', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `po_sequence`
--

CREATE TABLE `po_sequence` (
  `sequence_date` date NOT NULL,
  `current_number` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `po_sequence`
--

INSERT INTO `po_sequence` (`sequence_date`, `current_number`) VALUES
('2025-10-14', 3),
('2025-10-18', 2);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sku` varchar(255) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_id` bigint(20) DEFAULT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `status` varchar(10) NOT NULL DEFAULT 'A',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `sku`, `supplier_id`, `brand_id`, `product_type_id`, `category_id`, `subcategory_id`, `price`, `cost`, `image`, `stock_quantity`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(2, 'Pusti Atta', 'Pusti Atta', '3223323', 1, 2, 1, 2, 2, 813.00, 8.00, 'https://inventory.cdsl.com.bd/assets/product_image/1760608029.jpg', 0, 'A', '2025-10-13 08:39:37', NULL, '2025-10-18 05:58:05', NULL),
(3, 'Pusti Maida', 'Pusti Maida', '23432325', 1, 2, 1, 4, 5, 424.00, 86.00, 'https://inventory.cdsl.com.bd/assets/product_image/1760608038.jpg', 879, 'A', '2025-10-13 08:39:49', NULL, '2025-10-18 05:58:25', NULL),
(4, 'Pusti Mustard Oil', 'Pusti Mustard Oil', 'Optio nisi nobis qu', 1, 2, 2, 1, 1, 17.00, 49.00, 'https://inventory.cdsl.com.bd/assets/product_image/1760608052.jpg', 0, 'A', '2025-10-13 08:40:02', NULL, '2025-10-18 05:58:32', NULL),
(5, 'Pusti Fortified Soyabean Oil', 'Pusti Fortified Soyabean Oil', 'aaa222', 1, 2, 2, 1, 1, 500.00, 450.00, 'https://inventory.cdsl.com.bd/assets/product_image/1760608061.jpg', 0, 'A', '2025-10-14 08:55:10', NULL, '2025-10-18 05:58:51', NULL),
(8, 'Pusti Dust Tea', 'Pusti Dust Tea', 'MS011', 1, 2, 1, 5, 3, 382.00, 42.00, 'https://inventory.cdsl.com.bd/assets/product_image/1760607738.jpg', 810, 'A', '2025-10-16 09:21:07', NULL, '2025-10-18 05:59:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_inventory`
--

CREATE TABLE `product_inventory` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `price1` decimal(10,2) DEFAULT NULL,
  `price2` decimal(10,2) DEFAULT NULL,
  `price3` decimal(10,2) DEFAULT NULL,
  `price4` decimal(10,2) DEFAULT NULL,
  `price5` decimal(10,2) DEFAULT NULL,
  `price6` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_inventory`
--

INSERT INTO `product_inventory` (`id`, `product_id`, `warehouse_id`, `quantity`, `price1`, `price2`, `price3`, `price4`, `price5`, `price6`, `start_date`, `end_date`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(7, 2, 1, 86, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-14 11:03:15', NULL, '2025-10-18 06:05:20', NULL),
(8, 5, 1, 41, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-14 11:04:16', NULL, '2025-10-18 06:30:22', NULL),
(9, 8, 1, 196, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-18 06:01:40', NULL, '2025-10-18 06:30:22', NULL),
(10, 4, 1, 498, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-18 06:01:40', NULL, '2025-10-18 06:22:19', NULL),
(11, 3, 1, 399, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-18 06:02:47', NULL, '2025-10-18 06:03:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_types`
--

CREATE TABLE `product_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'A',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_types`
--

INSERT INTO `product_types` (`id`, `name`, `description`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(1, 'Packet', 'Packet', 'A', '2025-10-13 08:33:15', NULL, '2025-10-14 08:52:40', NULL),
(2, 'Bottle', 'Bottle', 'A', '2025-10-13 08:33:21', NULL, '2025-10-14 08:53:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percentage','fixed','bogo') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `usage_count` int(11) NOT NULL DEFAULT 0,
  `valid_from` timestamp NULL DEFAULT NULL,
  `valid_until` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_code_products`
--

CREATE TABLE `promo_code_products` (
  `promo_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_code_usage`
--

CREATE TABLE `promo_code_usage` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `promo_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `po_number` varchar(20) DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp(),
  `received_date` datetime DEFAULT NULL,
  `total_amount` decimal(12,2) NOT NULL,
  `status` enum('draft','ordered','partially_received','received','cancelled') NOT NULL DEFAULT 'draft',
  `payment_status` enum('unpaid','partial','paid') NOT NULL DEFAULT 'unpaid',
  `remarks` text DEFAULT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `po_number`, `supplier_id`, `warehouse_id`, `order_date`, `received_date`, `total_amount`, `status`, `payment_status`, `remarks`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(2, 'PO-14102025-00002', 1, 1, '2025-12-10 00:00:00', '2025-12-10 00:00:00', 15000.00, 'received', 'paid', 'Animi voluptate qua', '2025-10-14 11:03:15', NULL, '2025-10-14 11:06:04', NULL),
(3, 'PO-14102025-00003', 1, 1, '2025-10-11 00:00:00', '2025-10-14 00:00:00', 12500.00, 'received', 'paid', 'aaaaaaa', '2025-10-14 11:04:16', NULL, NULL, NULL),
(4, 'PO-18102025-00001', 1, 1, '2025-10-10 00:00:00', '2025-10-17 00:00:00', 100000.00, 'received', 'paid', 'Test', '2025-10-18 06:01:40', NULL, NULL, NULL),
(5, 'PO-18102025-00002', 1, 1, '2025-10-10 00:00:00', '2025-10-17 00:00:00', 80000.00, 'received', 'paid', 'Test', '2025-10-18 06:02:47', NULL, NULL, NULL);

--
-- Triggers `purchase_orders`
--
DELIMITER $$
CREATE TRIGGER `trg_generate_po_number` BEFORE INSERT ON `purchase_orders` FOR EACH ROW BEGIN
    DECLARE today DATE;
    DECLARE seq INT;

    SET today = CURDATE();

    -- Insert new date if not exists
    INSERT INTO po_sequence (sequence_date, current_number)
    VALUES (today, 1)
    ON DUPLICATE KEY UPDATE current_number = current_number + 1;

    -- Get today's sequence number
    SELECT current_number INTO seq
    FROM po_sequence
    WHERE sequence_date = today;

    -- Set PO number like PO-14102025-00001
    SET NEW.po_number = CONCAT(
        'PO-',
        DATE_FORMAT(today, '%d%m%Y'),
        '-',
        LPAD(seq, 5, '0')
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

CREATE TABLE `purchase_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `ordered_qty` int(11) NOT NULL,
  `received_qty` int(11) NOT NULL DEFAULT 0,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_order_items`
--

INSERT INTO `purchase_order_items` (`id`, `purchase_order_id`, `product_id`, `ordered_qty`, `received_qty`, `unit_price`, `total_price`) VALUES
(18, 3, 5, 50, 50, 250.00, 12500.00),
(19, 2, 2, 100, 100, 150.00, 15000.00),
(20, 4, 8, 200, 200, 100.00, 20000.00),
(21, 4, 4, 500, 500, 200.00, 0.00),
(22, 5, 3, 400, 400, 200.00, 80000.00);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2025-10-12 05:09:53', '2025-10-12 05:09:53'),
(2, 'Supplier', 'web', '2025-10-12 05:09:53', '2025-10-12 05:09:53'),
(3, 'Warehouse', 'web', '2025-10-12 05:09:53', '2025-10-12 05:09:53'),
(4, 'KYS', 'web', '2025-10-12 05:09:53', '2025-10-12 05:09:53'),
(5, 'Employee', 'web', '2025-10-12 05:09:53', '2025-10-12 05:09:53'),
(6, 'Guest', 'web', '2025-10-12 05:09:53', '2025-10-12 05:09:53'),
(7, 'Ecommerce', 'web', '2025-10-12 05:09:53', '2025-10-12 05:09:53'),
(8, 'Corporate', 'web', '2025-10-12 05:09:53', '2025-10-12 05:09:53');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('0PxMJu9D9OOe23N7XFmjkXRtiQQcVJbY65ssd83U', NULL, '66.132.153.126', 'Mozilla/5.0 (compatible; CensysInspect/1.1; +https://about.censys.io/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUW1GY1BESE9mVThrWGp2anFvQUE0OEZpQkgyM3V2dWR2b2JoMVdvWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMDMuMjQ4LjEzLjE0OC9pbnZlbnRvcnktcG9zLWNkc2wvcHVibGljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766591288),
('4BMHDXun0r3euiMgOR3TapQd04ymCYzpmDMRWy3X', NULL, '34.76.70.200', 'Mozilla/5.0 (Windows NT 10.0; rv:78.0) Gecko/20100101 Firefox/78.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT21scDQybVA5YURieW5mVU9WV0lteHd6ODdqSGc1MlNQRzFGNTlXOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMDMuMjQ4LjEzLjE0OC9pbnZlbnRvcnktcG9zLWNkc2wvcHVibGljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765684563),
('KTQpDQhuaDXfZCEFvNwXh9uUefMD3lgpzOllaReh', NULL, '167.94.146.54', 'Mozilla/5.0 (compatible; CensysInspect/1.1; +https://about.censys.io/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNDh2TlJRdGRnY1Q0ckpBb3hsQmhqcUpQRTdseGVVV0NLeEo4N2Z3QSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMDMuMjQ4LjEzLjE0OC9pbnZlbnRvcnktcG9zLWNkc2wvcHVibGljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1766350724),
('rylSj98gjufSNrEuc6cNyrYhLMI7Ftx6bWieq47r', NULL, '113.196.59.51', 'python-requests/2.32.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUHhDbWU0ZEVxZDJWVWdXYlNRQlhYSFdIZVZ3SFNrWUgyWXQxQjUyTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMDMuMjQ4LjEzLjE0OC9pbnZlbnRvcnktcG9zLWNkc2wvcHVibGljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765997519),
('z30rpoROliWFa6aClIJGqEdSVluDyLj1M84YkGR9', NULL, '34.140.71.81', 'Mozilla/5.0 (Windows NT 10.0; rv:78.0) Gecko/20100101 Firefox/78.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNGJsZ2JxQzJZV2NxamJnT2N1cjhhdFZYc295TjgxMnJiaVdCVEJHYSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly8xMDMuMjQ4LjEzLjE0OC9pbnZlbnRvcnktcG9zLWNkc2wvcHVibGljIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1767267776);

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `warehouse_id` bigint(20) UNSIGNED NOT NULL,
  `movement_type` enum('in','out','return') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `reference_type` enum('purchase','sale','return','manual') DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `moved_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `warehouse_id`, `movement_type`, `quantity`, `reason`, `reference_type`, `reference_id`, `moved_at`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(12, 5, 1, 'in', 50, 'Purchase fully received', 'purchase', 3, '2025-10-14 05:04:16', '2025-10-14 11:04:16', NULL, NULL, NULL),
(13, 2, 1, 'in', 100, 'Purchase fully received', 'purchase', 2, '2025-10-14 05:06:04', '2025-10-14 11:06:04', NULL, NULL, NULL),
(14, 5, 1, 'out', 1, 'POS Sale', 'sale', 5, '2025-10-14 05:55:22', '2025-10-14 11:55:22', NULL, NULL, NULL),
(15, 2, 1, 'out', 1, 'POS Sale', 'sale', 6, '2025-10-14 06:13:30', '2025-10-14 12:13:30', NULL, NULL, NULL),
(16, 5, 1, 'out', 1, 'POS Sale', 'sale', 6, '2025-10-14 06:13:30', '2025-10-14 12:13:30', NULL, NULL, NULL),
(17, 2, 1, 'out', 1, 'POS Sale', 'sale', 7, '2025-10-14 06:14:04', '2025-10-14 12:14:04', NULL, NULL, NULL),
(18, 5, 1, 'out', 1, 'POS Sale', 'sale', 7, '2025-10-14 06:14:04', '2025-10-14 12:14:04', NULL, NULL, NULL),
(19, 2, 1, 'out', 1, 'POS Sale', 'sale', 8, '2025-10-14 06:14:15', '2025-10-14 12:14:15', NULL, NULL, NULL),
(20, 5, 1, 'out', 1, 'POS Sale', 'sale', 8, '2025-10-14 06:14:15', '2025-10-14 12:14:15', NULL, NULL, NULL),
(21, 2, 1, 'out', 1, 'POS Sale', 'sale', 9, '2025-10-14 06:14:39', '2025-10-14 12:14:39', NULL, NULL, NULL),
(22, 2, 1, 'out', 1, 'POS Sale', 'sale', 10, '2025-10-14 06:14:48', '2025-10-14 12:14:48', NULL, NULL, NULL),
(23, 2, 1, 'out', 1, 'POS Sale', 'sale', 11, '2025-10-14 06:15:00', '2025-10-14 12:15:00', NULL, NULL, NULL),
(24, 5, 1, 'out', 1, 'POS Sale', 'sale', 12, '2025-10-14 06:15:13', '2025-10-14 12:15:13', NULL, NULL, NULL),
(25, 2, 1, 'out', 1, 'POS Sale', 'sale', 13, '2025-10-15 14:15:04', '2025-10-15 20:15:04', NULL, NULL, NULL),
(26, 2, 1, 'out', 1, 'POS Sale', 'sale', 1, '2025-10-16 05:43:27', '2025-10-16 11:43:27', NULL, NULL, NULL),
(27, 5, 1, 'out', 1, 'eCom Sale', 'sale', 3, '2025-10-16 05:54:17', '2025-10-16 11:54:17', NULL, NULL, NULL),
(28, 2, 1, 'out', 1, 'eCom Sale', 'sale', 7, '2025-10-16 06:05:41', '2025-10-16 12:05:41', NULL, NULL, NULL),
(29, 5, 1, 'out', 1, 'eCom Sale', 'sale', 7, '2025-10-16 06:05:41', '2025-10-16 12:05:41', NULL, NULL, NULL),
(30, 2, 1, 'out', 3, 'eCom Sale', 'sale', 10, '2025-10-16 06:06:45', '2025-10-16 12:06:45', NULL, NULL, NULL),
(31, 8, 1, 'in', 200, 'Purchase fully received', 'purchase', 4, '2025-10-18 00:01:40', '2025-10-18 06:01:40', NULL, NULL, NULL),
(32, 4, 1, 'in', 500, 'Purchase fully received', 'purchase', 4, '2025-10-18 00:01:40', '2025-10-18 06:01:40', NULL, NULL, NULL),
(33, 3, 1, 'in', 400, 'Purchase fully received', 'purchase', 5, '2025-10-18 00:02:47', '2025-10-18 06:02:47', NULL, NULL, NULL),
(34, 2, 1, 'out', 1, 'POS Sale', 'sale', 14, '2025-10-18 00:03:13', '2025-10-18 06:03:13', NULL, NULL, NULL),
(35, 8, 1, 'out', 1, 'POS Sale', 'sale', 14, '2025-10-18 00:03:13', '2025-10-18 06:03:13', NULL, NULL, NULL),
(36, 5, 1, 'out', 1, 'POS Sale', 'sale', 14, '2025-10-18 00:03:13', '2025-10-18 06:03:13', NULL, NULL, NULL),
(37, 3, 1, 'out', 1, 'POS Sale', 'sale', 14, '2025-10-18 00:03:13', '2025-10-18 06:03:13', NULL, NULL, NULL),
(38, 4, 1, 'out', 1, 'POS Sale', 'sale', 14, '2025-10-18 00:03:13', '2025-10-18 06:03:13', NULL, NULL, NULL),
(39, 2, 1, 'out', 1, 'eCom Sale', 'sale', 11, '2025-10-18 00:05:20', '2025-10-18 06:05:20', NULL, NULL, NULL),
(40, 8, 1, 'out', 1, 'eCom Sale', 'sale', 11, '2025-10-18 00:05:20', '2025-10-18 06:05:20', NULL, NULL, NULL),
(41, 4, 1, 'out', 1, 'eCom Sale', 'sale', 12, '2025-10-18 00:22:19', '2025-10-18 06:22:19', NULL, NULL, NULL),
(42, 8, 1, 'out', 1, 'eCom Sale', 'sale', 12, '2025-10-18 00:22:19', '2025-10-18 06:22:19', NULL, NULL, NULL),
(43, 8, 1, 'out', 1, 'POS Sale', 'sale', 15, '2025-10-18 00:30:22', '2025-10-18 06:30:22', NULL, NULL, NULL),
(44, 5, 1, 'out', 1, 'POS Sale', 'sale', 15, '2025-10-18 00:30:22', '2025-10-18 06:30:22', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'A',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `description`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(1, 1, 'Oil', 'Oil', 'A', '2025-10-13 07:42:35', NULL, '2025-10-14 08:47:56', NULL),
(2, 2, 'Atta', 'Atta', 'A', '2025-10-13 07:45:50', NULL, '2025-10-14 08:51:41', NULL),
(3, 5, 'Tea', 'Tea', 'A', '2025-10-13 08:34:48', NULL, '2025-10-14 08:49:41', NULL),
(5, 4, 'Maida', 'Maida', 'A', '2025-10-14 08:50:41', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `contact_person` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `company_name`, `contact_person`, `email`, `phone`, `address`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(1, 'PUSTI Company', 'Jhon Raid', 'jhon@gmail.com', '01235993', 'Dhaka,Bangladesh', 'pending', '2025-10-13 08:19:41', NULL, '2025-10-14 08:55:32', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `supplier_documents`
--

CREATE TABLE `supplier_documents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `document_type` varchar(255) NOT NULL,
  `document_url` varchar(255) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `status` varchar(10) DEFAULT 'A',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.com', NULL, '$2y$12$GP4vBXJ4ZxP73B8q7HUhR./AG4DSrHp.HTReheS2EtCuJAT5tF20S', NULL, 'A', '2025-10-12 05:09:58', '2025-10-12 05:09:58'),
(2, 'Supplier User', 'supplier@example.com', NULL, '$2y$12$MYJfZUL6MrAzdg3PwyIOYOMCPNi5w.DFmmE.DnCW97ZVuqIHPVzFG', NULL, 'A', '2025-10-12 05:09:58', '2025-10-12 05:09:58'),
(3, 'Warehouse User', 'warehouse@example.com', NULL, '$2y$12$UMFaqhwZBg8r2L7XXHy93uHc20qEvFGoIlNJSwTorosoo12vDMDci', NULL, 'A', '2025-10-12 05:09:58', '2025-10-12 05:09:58'),
(4, 'KYS User', 'kys@example.com', NULL, '$2y$12$H4sXd8P0eHJgmbrANNry4uzHhK9L.ILJzQBa2Y22Rxa/sRQUDyWou', NULL, 'A', '2025-10-12 05:09:58', '2025-10-12 05:09:58'),
(5, 'Employee User', 'employee@example.com', NULL, '$2y$12$2SI.iYrrRy9rg1nZc1QmmOA7/.zRgH50NrbY.F/h2vCNg/zDhUYe6', NULL, 'A', '2025-10-12 05:09:58', '2025-10-12 05:09:58'),
(6, 'Guest User', 'guest@example.com', NULL, '$2y$12$9djRAOqCcowzAfPx6Tv3oeXPHSCrxQfmeOesHleP7EUNafDv691yy', NULL, 'A', '2025-10-12 05:09:58', '2025-10-12 05:09:58'),
(7, 'Corporate User', 'corporate@example.com', NULL, '$2y$12$md70aPmskvO5BXVEv5vP9OC.CM/c0Wn.HJSnP0inJypDPG31a3T0K', NULL, 'A', '2025-10-12 05:09:58', '2025-10-12 05:09:58'),
(8, 'Doris Wynn', 'qimyxab@mailinator.com', NULL, '$2y$12$cqbFOnfWYpi3D3AHbKOrq..de2s1mmuvYjJ6Og66kxrnD34bI5n4C', NULL, 'D', '2025-10-14 02:37:04', '2025-10-14 02:40:01'),
(9, 'aa', 'abir@gmail.com', NULL, '$2y$12$DWtkqbhOHzQYeQOH2CO7yOP/mD3u59lI/lPgSBKnOYTrqv/mUbSdG', NULL, 'A', '2025-10-16 05:43:26', '2025-10-16 05:43:26');

-- --------------------------------------------------------

--
-- Table structure for table `warehouses`
--

CREATE TABLE `warehouses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `location` text DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `status` varchar(10) DEFAULT 'A',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `create_by` bigint(20) UNSIGNED DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `update_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warehouses`
--

INSERT INTO `warehouses` (`id`, `user_id`, `name`, `location`, `contact_person`, `phone`, `status`, `create_date`, `create_by`, `update_date`, `update_by`) VALUES
(1, 3, 'Warehouse 1', 'Mirpur,Dhaka', NULL, NULL, 'A', '2025-10-13 09:35:34', NULL, '2025-10-14 07:08:15', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_name_unique` (`name`);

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
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_user_id_foreign` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cart_id_foreign` (`cart_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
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
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `pos_sales`
--
ALTER TABLE `pos_sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pos_sales_terminal_id_foreign` (`terminal_id`),
  ADD KEY `pos_sales_user_id_foreign` (`user_id`);

--
-- Indexes for table `pos_sale_items`
--
ALTER TABLE `pos_sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pos_sale_items_sale_id_foreign` (`sale_id`),
  ADD KEY `pos_sale_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `pos_terminals`
--
ALTER TABLE `pos_terminals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `po_sequence`
--
ALTER TABLE `po_sequence`
  ADD PRIMARY KEY (`sequence_date`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_supplier_id_foreign` (`supplier_id`),
  ADD KEY `products_brand_id_foreign` (`brand_id`),
  ADD KEY `products_product_type_id_foreign` (`product_type_id`),
  ADD KEY `products_subcategory_id_foreign` (`subcategory_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`product_id`,`category_id`),
  ADD KEY `product_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_inventory`
--
ALTER TABLE `product_inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_inventory_product_id_warehouse_id_unique` (`product_id`,`warehouse_id`),
  ADD KEY `product_inventory_warehouse_id_foreign` (`warehouse_id`);

--
-- Indexes for table `product_types`
--
ALTER TABLE `product_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_types_name_unique` (`name`);

--
-- Indexes for table `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promo_codes_code_unique` (`code`);

--
-- Indexes for table `promo_code_products`
--
ALTER TABLE `promo_code_products`
  ADD PRIMARY KEY (`promo_id`,`product_id`),
  ADD KEY `promo_code_products_product_id_foreign` (`product_id`);

--
-- Indexes for table `promo_code_usage`
--
ALTER TABLE `promo_code_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promo_code_usage_promo_id_foreign` (`promo_id`),
  ADD KEY `promo_code_usage_user_id_foreign` (`user_id`),
  ADD KEY `promo_code_usage_order_id_foreign` (`order_id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `po_number` (`po_number`),
  ADD KEY `purchase_orders_supplier_id_foreign` (`supplier_id`),
  ADD KEY `purchase_orders_warehouse_id_foreign` (`warehouse_id`);

--
-- Indexes for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_order_items_purchase_order_id_foreign` (`purchase_order_id`),
  ADD KEY `purchase_order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_product_id_foreign` (`product_id`),
  ADD KEY `stock_movements_warehouse_id_foreign` (`warehouse_id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subcategories_category_id_foreign` (`category_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `suppliers_email_unique` (`email`);

--
-- Indexes for table `supplier_documents`
--
ALTER TABLE `supplier_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_documents_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pos_sales`
--
ALTER TABLE `pos_sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pos_sale_items`
--
ALTER TABLE `pos_sale_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `pos_terminals`
--
ALTER TABLE `pos_terminals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_inventory`
--
ALTER TABLE `product_inventory`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product_types`
--
ALTER TABLE `product_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promo_code_usage`
--
ALTER TABLE `promo_code_usage`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `supplier_documents`
--
ALTER TABLE `supplier_documents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `warehouses`
--
ALTER TABLE `warehouses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `cart` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pos_sales`
--
ALTER TABLE `pos_sales`
  ADD CONSTRAINT `pos_sales_terminal_id_foreign` FOREIGN KEY (`terminal_id`) REFERENCES `pos_terminals` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pos_sales_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pos_sale_items`
--
ALTER TABLE `pos_sale_items`
  ADD CONSTRAINT `pos_sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pos_sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `pos_sales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_product_type_id_foreign` FOREIGN KEY (`product_type_id`) REFERENCES `product_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD CONSTRAINT `product_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_categories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_inventory`
--
ALTER TABLE `product_inventory`
  ADD CONSTRAINT `product_inventory_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_inventory_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promo_code_products`
--
ALTER TABLE `promo_code_products`
  ADD CONSTRAINT `promo_code_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `promo_code_products_promo_id_foreign` FOREIGN KEY (`promo_id`) REFERENCES `promo_codes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promo_code_usage`
--
ALTER TABLE `promo_code_usage`
  ADD CONSTRAINT `promo_code_usage_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `promo_code_usage_promo_id_foreign` FOREIGN KEY (`promo_id`) REFERENCES `promo_codes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `promo_code_usage_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_orders_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD CONSTRAINT `purchase_order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_order_items_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_warehouse_id_foreign` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `supplier_documents`
--
ALTER TABLE `supplier_documents`
  ADD CONSTRAINT `supplier_documents_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
