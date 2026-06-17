-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2026 at 07:07 AM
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
-- Database: `jio_mart`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `image`, `status`, `created_at`, `updated_at`) VALUES
(7, 'Enzo', 'enzo', '1781095450.png', 1, '2026-06-10 07:14:10', '2026-06-10 07:14:10'),
(8, 'reliance', 'reliance', '1781096590.avif', 1, '2026-06-10 07:33:10', '2026-06-10 07:33:10'),
(9, 'Panasonic', 'panasonic', '1781096885.webp', 1, '2026-06-10 07:38:05', '2026-06-10 07:38:05'),
(10, 'Crompton', 'crompton', '1781239012.jpg', 1, '2026-06-10 07:42:09', '2026-06-11 23:06:52'),
(11, 'parle', 'parle', '1781153577.jpg', 1, '2026-06-10 23:22:57', '2026-06-10 23:22:57'),
(12, 'Private Label', 'private-label', '1781157220.jpg', 1, '2026-06-11 00:23:40', '2026-06-11 00:23:40'),
(13, 'amul', 'amul', '1781526626.jpg', 1, '2026-06-11 07:54:35', '2026-06-15 07:00:26'),
(14, 'Britannia', 'britannia', '1781265706.jpg', 1, '2026-06-12 06:31:46', '2026-06-12 06:31:46'),
(15, 'Apple', 'apple', '1781524230.jpg', 1, '2026-06-15 06:20:30', '2026-06-15 06:20:30'),
(16, 'YWXTW', 'ywxtw', '1781525658.jpg', 1, '2026-06-15 06:44:18', '2026-06-15 06:44:18'),
(17, 'vivo', 'vivo', '1781526043.jpg', 1, '2026-06-15 06:50:43', '2026-06-15 06:50:43'),
(18, 'GANESH', 'ganesh', '1781526943.jpg', 1, '2026-06-15 07:05:43', '2026-06-15 07:05:43'),
(19, 'RUWA', 'ruwa', '1781527109.jpg', 1, '2026-06-15 07:08:29', '2026-06-15 07:08:29'),
(20, 'Bonsenkitchen', 'bonsenkitchen', '1781527388.jpg', 1, '2026-06-15 07:13:08', '2026-06-15 07:13:08'),
(21, 'parel', 'parel', '1781528158.jpg', 1, '2026-06-15 07:25:58', '2026-06-15 07:25:58'),
(22, 'TEKCOOL', 'tekcool', '1781528899.jpg', 1, '2026-06-15 07:38:19', '2026-06-15 07:38:19'),
(23, 'GYM', 'gym', '1781529775.jpg', 1, '2026-06-15 07:52:55', '2026-06-15 07:52:55'),
(24, 'SLOVIC', 'slovic', '1781609063.jpg', 1, '2026-06-16 05:54:23', '2026-06-16 05:54:23'),
(25, 'OGGN', 'oggn', '1781610436.jpg', 1, '2026-06-16 06:17:16', '2026-06-16 06:17:16');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-shiv1@gmail.com|127.0.0.1', 'i:1;', 1781519363),
('laravel-cache-shiv1@gmail.com|127.0.0.1:timer', 'i:1781519363;', 1781519363);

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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `product_id`, `qty`, `created_at`, `updated_at`) VALUES
(29, 1, 67, 1, '2026-06-16 06:15:42', '2026-06-16 06:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `image`, `status`, `created_at`, `updated_at`) VALUES
(15, NULL, 'Grocery', 'grocery', '1781093725.webp', 1, '2026-06-10 06:45:25', '2026-06-14 23:22:00'),
(16, NULL, 'Electronics', 'electronics', '1781094250.avif', 1, '2026-06-10 06:54:10', '2026-06-14 23:22:00'),
(17, NULL, 'Fashion', 'fashion', '1781094361.avif', 1, '2026-06-10 06:56:01', '2026-06-14 23:22:00'),
(18, NULL, 'Beauty', 'beauty', '1781094440.avif', 1, '2026-06-10 06:57:20', '2026-06-14 23:22:00'),
(19, NULL, 'Home & Kitchen', 'home-kitchen', '1781094505.png', 1, '2026-06-10 06:58:25', '2026-06-14 23:22:00'),
(20, NULL, 'Premium Fruits', 'premium-fruits', '1781094591.jpg', 1, '2026-06-10 06:59:51', '2026-06-14 23:22:00'),
(21, NULL, 'Books', 'books', '1781094608.jpg', 1, '2026-06-10 07:00:08', '2026-06-14 23:22:00'),
(22, NULL, 'Furniture', 'furniture', '1781094658.jpg', 1, '2026-06-10 07:00:58', '2026-06-14 23:22:00'),
(23, 15, 'mangos', 'mangos', '1781094876.jpg', 1, '2026-06-10 07:04:36', '2026-06-14 23:22:00'),
(24, 15, 'potato', 'potato', '1781095000.webp', 1, '2026-06-10 07:06:40', '2026-06-14 23:22:00'),
(25, 16, 'Batteries', 'batteries', '1781095064.png', 1, '2026-06-10 07:07:44', '2026-06-14 23:22:00'),
(26, 16, 'LED Bulbs', 'led-bulbs', '1781095139.webp', 1, '2026-06-10 07:08:59', '2026-06-14 23:22:00'),
(27, 19, 'Essential Kitchen Tools', 'essential-kitchen-tools', '1781095272.jpg', 1, '2026-06-10 07:11:12', '2026-06-14 23:22:00'),
(28, NULL, 'Biscuits, & Snacks', 'biscuits-snacks', '1781153816.jpg', 1, '2026-06-10 23:26:56', '2026-06-14 23:22:00'),
(29, 15, 'Vegetables', 'vegetables', '1781157483.jpg', 1, '2026-06-11 00:28:03', '2026-06-14 23:22:00'),
(30, 15, 'milk', 'milk', '1781184220.jpg', 1, '2026-06-11 07:53:40', '2026-06-14 23:22:00'),
(31, NULL, 'Gym & Duffle Bags', 'gym-duffle-bags', '1781529502.jpg', 1, '2026-06-15 07:48:22', '2026-06-15 07:48:22');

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
(4, '2026_06_08_110740_add_role_to_users_table', 2),
(5, '2026_06_08_112550_create_categories_table', 3),
(6, '2026_06_09_050631_create_brands_table', 4),
(8, '2026_06_09_061310_create_products_table', 5),
(10, '2026_06_10_000000_create_product_images_table', 6),
(11, '2026_06_09_085002_add_parent_id_to_categories_table', 7),
(12, '2026_06_09_092602_add_parent_id_to_categories_table', 7),
(13, '2026_06_11_090521_create_carts_table', 7),
(14, '2026_06_12_045235_create_product_reviews_table', 8),
(15, '2026_06_12_065611_add_status_to_users_table', 9),
(16, '2026_06_12_123000_add_subcategory_id_to_products_table', 10),
(17, '2026_06_15_044843_add_slug_to_categories_table', 11),
(18, '2026_06_15_053151_create_addresses_table', 11),
(19, '2026_06_15_053151_create_orders_table', 11),
(20, '2026_06_15_053156_create_order_items_table', 11),
(21, '2026_06_15_053158_create_payments_table', 11),
(22, '2026_06_16_085243_create_stocks_table', 12),
(23, '2026_06_16_085403_remove_stock_from_products_table', 13);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `grand_total` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `full_name`, `phone`, `email`, `address`, `city`, `state`, `pincode`, `grand_total`, `payment_method`, `payment_status`, `order_status`, `razorpay_payment_id`, `created_at`, `updated_at`) VALUES
(1, 5, 'Amy Holloway', '1234567899', 'vazyfufyge@mailinator.com', 'Hic soluta sit excep', 'Fugit molestiae pro', 'Punjab', '123456', 1150.00, 'razorpay', 'paid', 'delivered', 'pay_T1omS3KFdrBfjq', '2026-06-15 01:42:23', '2026-06-15 05:43:48'),
(2, 5, 'raj', '1234567899', 'raj@gmail.com', 'surat', 'Surat', 'Gujarat', '391231', 47.00, 'razorpay', 'paid', 'delivered', 'pay_T1owYZbTSQ0Apt', '2026-06-15 01:44:33', '2026-06-15 05:44:06'),
(4, 5, 'Shiv Patel', '1439248152', 'raj@gmail.com', 'Corrupti quia in oc', 'Surat', 'Gujarat', '869689', 180.00, 'razorpay', 'paid', 'delivered', 'pay_T1p2yxPNGIuAaF', '2026-06-15 01:50:38', '2026-06-15 05:44:02'),
(5, 5, 'oikujhg', '1439248152', 'raj@gmail.com', 'Eos laboris elit e', 'Omnis consequatur I', 'Punjab', '698909', 575.00, 'cod', 'cod', 'delivered', NULL, '2026-06-15 01:51:55', '2026-06-15 05:43:57'),
(6, 1, 'Shiv Patel', '1987654313', 'admin@gmail.com', 'Beatae provident la', 'Quidem aliquip est', 'Punjab', '122222', 465.00, 'razorpay', 'paid', 'delivered', 'pay_T1qjbdwjIigbTe', '2026-06-15 03:29:40', '2026-06-15 05:43:53'),
(7, 1, 'Shiv Patel', '8141493411', 'admin@gmail.com', 'Eos laboris elit e', 'Surat', 'West Bengal', '111111', 575.00, 'razorpay', 'paid', 'delivered', 'pay_T1qpDuHHZQpTSu', '2026-06-15 03:34:58', '2026-06-15 05:43:36'),
(8, 1, 'Lucy Morgan', '1234567899', 'raj@gmail.com', 'Dignissimos unde a s', 'Aspernatur omnis aut', 'Tamil Nadu', '111111', 47.00, 'cod', 'cod', 'delivered', NULL, '2026-06-15 03:36:07', '2026-06-15 05:43:42'),
(9, 1, 'Shiv Patel', '8141493411', 'admin@gmail.com', 'surat', 'Surat', 'Gujarat', '999999', 3600.00, 'cod', 'cod', 'delivered', NULL, '2026-06-15 05:42:41', '2026-06-15 05:43:30'),
(10, 1, 'Shiv Patel', '8141493411', 'admin@gmail.com', 'Ipsam ipsum mollit', 'Eveniet hic qui sed', 'Uttar Pradesh', '111111', 270.00, 'razorpay', 'paid', 'pending', 'pay_T1t74FnzEFSPwA', '2026-06-15 05:49:16', '2026-06-15 06:16:00'),
(11, 1, 'Shiv Patel', '8141493411', 'shiv@gmail.com', 'surat', 'Surat', 'Gujarat', '111111', 80000.00, 'razorpay', 'paid', 'pending', 'pay_T1tmNDP3I18eT4', '2026-06-15 06:28:23', '2026-06-15 06:28:23'),
(12, 5, 'raj', '1111991817', 'raj@gmail.com', 'surat', 'Surat', 'Gujarat', '111111', 17000.00, 'cod', 'cod', 'pending', NULL, '2026-06-15 06:52:49', '2026-06-15 06:52:49'),
(13, 1, 'Shiv Patel', '9876543211', 'admin@gmail.com', 'Corrupti quia in oc', 'Aut officia vel fugi', 'Madhya Pradesh', '123454', 29.00, 'razorpay', 'paid', 'pending', 'pay_T2Anw2GhPOkhpf', '2026-06-15 23:07:39', '2026-06-15 23:07:39'),
(14, 1, 'Shiv Patel', '8141493411', 'admin@gmail.com', 'surat', 'Surat', 'Gujarat', '111111', 49.00, 'cod', 'cod', 'pending', NULL, '2026-06-15 23:17:44', '2026-06-15 23:17:44'),
(15, 2, 'Shiv Patel', '8141493411', 'shiv@gmail.com', 'Vero ea hic mollitia', 'Quidem aliquip est', 'Punjab', '000000', 29.00, 'cod', 'cod', 'pending', NULL, '2026-06-16 01:25:10', '2026-06-16 01:25:10'),
(16, 4, 'meet', '9988991727', 'meet@gmail.com', 'surat', 'Surat', 'Gujarat', '111111', 888.00, 'cod', 'cod', 'pending', NULL, '2026-06-16 02:03:07', '2026-06-16 02:03:07'),
(17, 5, 'raj Patel', '1111111111', 'raj@gmail.com', '1', '1', 'Madhya Pradesh', '111110', 120.00, 'razorpay', 'paid', 'pending', 'pay_T2HD4Nfswok2Eo', '2026-06-16 05:23:36', '2026-06-16 05:23:36'),
(18, 2, 'Shiv Patel', '8141493411', 'shiv@gmail.com', 'surat', 'Surat', 'Gujarat', '000000', 1548.00, 'razorpay', 'paid', 'pending', 'pay_T2HvQlKeLGqXjG', '2026-06-16 06:05:36', '2026-06-16 06:05:36');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `qty`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 70, 2, 575.00, '2026-06-15 01:42:23', '2026-06-15 01:42:23'),
(2, 2, 75, 1, 47.00, '2026-06-15 01:44:33', '2026-06-15 01:44:33'),
(3, 4, 76, 2, 90.00, '2026-06-15 01:50:38', '2026-06-15 01:50:38'),
(4, 5, 70, 1, 575.00, '2026-06-15 01:51:55', '2026-06-15 01:51:55'),
(5, 6, 76, 1, 90.00, '2026-06-15 03:29:40', '2026-06-15 03:29:40'),
(6, 6, 69, 1, 375.00, '2026-06-15 03:29:40', '2026-06-15 03:29:40'),
(7, 7, 70, 1, 575.00, '2026-06-15 03:34:58', '2026-06-15 03:34:58'),
(8, 8, 75, 1, 47.00, '2026-06-15 03:36:07', '2026-06-15 03:36:07'),
(9, 9, 74, 45, 80.00, '2026-06-15 05:42:41', '2026-06-15 05:42:41'),
(10, 10, 76, 3, 90.00, '2026-06-15 05:49:16', '2026-06-15 05:49:16'),
(11, 11, 79, 1, 80000.00, '2026-06-15 06:28:23', '2026-06-15 06:28:23'),
(12, 12, 83, 1, 17000.00, '2026-06-15 06:52:49', '2026-06-15 06:52:49'),
(13, 13, 71, 1, 29.00, '2026-06-15 23:07:39', '2026-06-15 23:07:39'),
(14, 14, 73, 1, 49.00, '2026-06-15 23:17:44', '2026-06-15 23:17:44'),
(15, 15, 71, 1, 29.00, '2026-06-16 01:25:10', '2026-06-16 01:25:10'),
(16, 16, 82, 1, 888.00, '2026-06-16 02:03:07', '2026-06-16 02:03:07'),
(17, 17, 67, 2, 60.00, '2026-06-16 05:23:36', '2026-06-16 05:23:36'),
(18, 18, 101, 1, 1548.00, '2026-06-16 06:05:36', '2026-06-16 06:05:36');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('raj@gmail.com', '$2y$12$TZaNJDZ5zsOKMOgxmKVIcu44KPvczQWQzhrTuWgrNxufQSwLNdvxe', '2026-06-12 05:29:58');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) DEFAULT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `brand_id`, `name`, `slug`, `description`, `price`, `sale_price`, `image`, `status`, `created_at`, `updated_at`) VALUES
(67, 19, 27, 25, 'Woody Taveta', 'woody-taveta', NULL, 60.00, NULL, NULL, 1, '2026-05-10 07:17:42', '2026-06-16 06:17:44'),
(68, 19, 27, 7, 'Home One Stainless Steel 6 Sided Slicer/Grater', 'home-one-stainless-steel-6-sided-slicergrater-1781095924', NULL, 300.00, NULL, NULL, 1, '2026-06-10 07:22:04', '2026-06-10 07:22:04'),
(69, 15, 23, 7, 'Alphonso 1 Dozen (Box) (Approx 2400 g - 3200 g)', 'alphonso-1-dozen-box-approx-2400-g-3200-g', NULL, 375.00, NULL, NULL, 1, '2026-06-10 07:24:42', '2026-06-16 06:34:06'),
(70, 15, 23, 7, 'Mango Kesar 5 kg', 'mango-kesar-5-kg', NULL, 575.00, NULL, NULL, 1, '2026-06-10 07:25:44', '2026-06-16 06:33:47'),
(71, 15, 24, 8, 'Potato (Approx. 900 g - 1000 g)', 'potato-approx-900-g-1000-g', NULL, 29.00, NULL, NULL, 1, '2026-06-10 07:27:50', '2026-06-11 00:20:48'),
(72, 16, 25, 9, 'Panasonic Gold Plus AAA Dry Battery (Pack of 10)', 'panasonic-gold-plus-aaa-dry-battery-pack-of-10', NULL, 99.00, NULL, NULL, 1, '2026-06-10 07:39:48', '2026-06-16 06:33:19'),
(73, 16, 26, 10, 'Crompton Ecoglo Dynaray Led Bulb 9W', 'crompton-ecoglo-dynaray-led-bulb-9w', NULL, 49.00, NULL, NULL, 1, '2026-06-10 07:45:29', '2026-06-16 06:28:31'),
(74, 28, NULL, 11, 'Parle Hide & Seek Choco Rolls 200 g', 'parle-hide-seek-choco-rolls-200-g', NULL, 80.00, NULL, NULL, 1, '2026-06-10 23:28:20', '2026-06-16 06:32:47'),
(75, 15, NULL, 12, 'Cauliflower 1 pc (Approx 300 g - 500 g)', 'cauliflower-1-pc-approx-300-g-500-g', NULL, 47.00, NULL, NULL, 1, '2026-06-11 00:29:17', '2026-06-16 06:32:34'),
(76, 15, 30, 13, 'Amul A2 Buffalo Milk 1 l', 'amul-a2-buffalo-milk-1-l', NULL, 90.00, NULL, NULL, 1, '2026-06-11 07:58:21', '2026-06-16 06:32:21'),
(79, 16, NULL, 15, 'Apple iPhone 17 256 GB, White', 'apple-iphone-17-256-gb-white', NULL, 80000.00, NULL, '1781524535_0_6a2fe837b9f28.jpg', 1, '2026-06-15 06:25:35', '2026-06-16 06:32:11'),
(80, 16, NULL, 15, 'Apple 20 W Adapter, Type-C, Fast & Efficient Charging, Compatible with iPhone 17, iPhone 16, iPhone 15, iPhone 14, iPhone 13, iPhone 12, iPhone 11, iPhone SE (2nd generation) & USB-C enabled devices, White', 'apple-20-w-adapter-type-c-fast-efficient-charging-compatible-with-iphone-17-iphone-16-iphone-15-iphone-14-iphone-13-iphone-12-iphone-11-iphone-se-2nd-generation-usb-c-enabled-devices-white', NULL, 1799.00, NULL, '1781525020_0_6a2fea1c961fd.jpg', 1, '2026-06-15 06:33:40', '2026-06-16 06:31:58'),
(81, 16, NULL, 15, 'Apple iPhone 17 Pro 256 GB, Cosmic Orange', 'apple-iphone-17-pro-256-gb-cosmic-orange', NULL, 130790.00, NULL, '1781525277_0_6a2feb1d88946.jpg', 1, '2026-06-15 06:37:57', '2026-06-15 06:38:29'),
(82, 16, NULL, 16, 'YWXTW Camera Lens Protector for Samsung Galaxy S26 Ultra, [5X Stronger] Individual Metal Ring Tempered Glass Camera Cover for Galaxy S26 Ultra Accessories, Anti-Scratch, 1 Set', 'ywxtw-camera-lens-protector-for-samsung-galaxy-s26-ultra-5x-stronger-individual-metal-ring-tempered-glass-camera-cover-for-galaxy-s26-ultra-accessories-anti-scratch-1-set', NULL, 888.00, NULL, '1781525742_0_6a2feceeab4a7.jpg', 1, '2026-06-15 06:45:42', '2026-06-16 06:31:08'),
(83, 16, NULL, 17, 'vivo Y11 5G (Cosmic Gold, 4GB RAM, 64GB Storage) with No Cost EMI/Additional Exchange Offers', 'vivo-y11-5g-cosmic-gold-4gb-ram-64gb-storage-with-no-cost-emiadditional-exchange-offers', NULL, 17000.00, NULL, '1781526008_0_6a2fedf8b62f6.jpg', 1, '2026-06-15 06:50:08', '2026-06-15 06:50:54'),
(84, 15, NULL, 8, 'Ginger 100 g', 'ginger-100-g', NULL, 28.00, NULL, '1781526485_0_6a2fefd5cee58.jpg', 1, '2026-06-15 06:58:05', '2026-06-16 06:29:11'),
(86, 15, NULL, 13, 'Amul Pasteurised Butter 100 g', 'amul-pasteurised-butter-100-g', NULL, 61.00, NULL, '1781526825_0_6a2ff12940b09.jpg', 1, '2026-06-15 07:03:45', '2026-06-16 06:29:01'),
(87, 19, 27, 18, 'Ganesh Spark Gas Lighter for Kitchen Use Restaurants Metal Gas Stove Lighter Regular Size Easy Grip Long Lasting, Rust Proof', 'ganesh-spark-gas-lighter-for-kitchen-use-restaurants-metal-gas-stove-lighter-regular-size-easy-grip-long-lasting-rust-proof', NULL, 70.00, NULL, '1781527010_0_6a2ff1e22bae8.jpg', 1, '2026-06-15 07:06:50', '2026-06-16 06:30:42'),
(88, 19, 27, 19, 'RUWA 2 Burner Gas Stove Glass Top for Kitchen - Manual Ignition Cooktop Modern Glass Stove for Modular Kitchen, ISI Certified & Compatible with LPG - 1 Year Warranty', 'ruwa-2-burner-gas-stove-glass-top-for-kitchen-manual-ignition-cooktop-modern-glass-stove-for-modular-kitchen-isi-certified-compatible-with-lpg-1-year-warranty', NULL, 1499.00, NULL, '1781527245_0_6a2ff2cd593ae.jpg', 1, '2026-06-15 07:10:45', '2026-06-16 06:30:31'),
(89, 19, NULL, 20, 'Bonsenkitchen Rechargeable Milk Frother & Coffee Whisker with Dual Spring Tech |Coffee Frother Electric Blender Mixer |Hand Blender |Coffee Maker and Beater Electric(Multi)', 'bonsenkitchen-rechargeable-milk-frother-coffee-whisker-with-dual-spring-tech-coffee-frother-electric-blender-mixer-hand-blender-coffee-maker-and-beater-electricmulti', NULL, 199.00, NULL, '1781527436_0_6a2ff38c8c443.jpg', 1, '2026-06-15 07:13:56', '2026-06-16 06:30:14'),
(90, 19, 27, 18, 'GANESH Stainless Steel Potato Crusher Vegetable Smasher Pav Bhaji Masher with Handle for Effortless Kitchen Uses (Pack of 1, Assorted)', 'ganesh-stainless-steel-potato-crusher-vegetable-smasher-pav-bhaji-masher-with-handle-for-effortless-kitchen-uses-pack-of-1-assorted', NULL, 88.00, NULL, '1781527663_0_6a2ff46f800fa.jpg', 1, '2026-06-15 07:17:43', '2026-06-16 06:30:03'),
(91, 28, NULL, 8, 'Unibic Cookies Assorted, 67.5G/75 G(Pack Of 10)|Biscuits Combo Pack|Choco Chip|Butter | Fruit&Nut||Honey Oatmeal I Cashew I Jeera I Digestive I 675G/750G Weight may vary', 'unibic-cookies-assorted-675g75-gpack-of-10biscuits-combo-packchoco-chipbutter-fruitnuthoney-oatmeal-i-cashew-i-jeera-i-digestive-i-675g750g-weight-may-vary', NULL, 198.00, NULL, '1781527859_0_6a2ff533b93d4.jpg', 1, '2026-06-15 07:20:59', '2026-06-16 06:28:52'),
(92, 28, NULL, 8, 'Parle Hide and Seek Chocolate Chip Cookies, 200g', 'parle-hide-and-seek-chocolate-chip-cookies-200g', NULL, 99.00, NULL, '1781527953_0_6a2ff591e8f1b.jpg', 1, '2026-06-15 07:22:33', '2026-06-16 06:29:46'),
(93, 28, NULL, 21, 'Parle Monaco Classic Biscuit, 46.4g+5.8g EXTRA = 52.2G', 'parle-monaco-classic-biscuit-464g58g-extra-522g', NULL, 10.00, NULL, '1781528198_0_6a2ff686ddb60.jpg', 1, '2026-06-15 07:26:38', '2026-06-16 06:29:22'),
(94, 28, NULL, 21, 'Britannia Treat Jim Jam (4+1) 460g or 500g On Pack Combi', 'britannia-treat-jim-jam-41-460g-or-500g-on-pack-combi', NULL, 98.00, NULL, '1781528538_0_6a2ff7da6f7f9.jpg', 1, '2026-06-15 07:32:18', '2026-06-16 06:29:31'),
(95, 28, NULL, 21, 'Nutella Hazelnut Spread with Cocoa, 180 gram', 'nutella-hazelnut-spread-with-cocoa-180-gram', NULL, 205.00, NULL, '1781528702_0_6a2ff87ecb23d.jpg', 1, '2026-06-15 07:35:02', '2026-06-16 06:28:42'),
(96, 16, NULL, 22, 'Car Washer High Pressure Gun TEKCOOL Cordless Portable Wireless Pressure Washer Gun 48V 12000mah High Pressure Water Gun for Car Wash Bike Washing Cleaning| Adjustable Nozzle and 5M Hose Pipe (FDS)', 'car-washer-high-pressure-gun-tekcool-cordless-portable-wireless-pressure-washer-gun-48v-12000mah-high-pressure-water-gun-for-car-wash-bike-washing-cleaning-adjustable-nozzle-and-5m-hose-pipe-fds', NULL, 1685.00, NULL, '1781529007_0_6a2ff9af71c8d.jpg', 1, '2026-06-15 07:40:07', '2026-06-16 06:27:04'),
(97, 31, NULL, 23, 'MuscleBlaze Hybrid Gym Bag Cum Backpack, Duffle Bag (Black, 40L) | for Men and Women | Sports Bag', 'muscleblaze-hybrid-gym-bag-cum-backpack-duffle-bag-black-40l-for-men-and-women-sports-bag', NULL, 1099.00, NULL, '1781529571_0_6a2ffbe3b0f40.jpg', 1, '2026-06-15 07:49:31', '2026-06-15 07:53:18'),
(98, 31, NULL, 23, 'MuscleBlaze Stainless Steel Gym Shaker Pro (Black, 700ml)', 'muscleblaze-stainless-steel-gym-shaker-pro-black-700ml', NULL, 999.00, NULL, '1781529738_0_6a2ffc8ac6de3.jpg', 1, '2026-06-15 07:52:18', '2026-06-15 07:53:08'),
(99, 31, NULL, 23, 'Boldfit Gym Gloves for Men Workout Unisex Cushion Hand Gloves for Gym for Men & Women for Cycling, Weightlifting, Workout Comfortable Fit Bike Riding, Cycling Handgloves - Apexgrip Black Yellow XL', 'boldfit-gym-gloves-for-men-workout-unisex-cushion-hand-gloves-for-gym-for-men-women-for-cycling-weightlifting-workout-comfortable-fit-bike-riding-cycling-handgloves-apexgrip-black-yellow-xl', NULL, 999.00, NULL, '1781529927_0_6a2ffd47bccd0.jpg', 1, '2026-06-15 07:55:27', '2026-06-16 06:25:53'),
(100, 31, NULL, 23, 'Protoner PVC 3 in 1 convertible DM 4-40 Kg Dumbbells Set and Fitness Kit for Men and Women Whole Body Workout (8 kg (2 kg x 4), 3 in 1 convertible) Red Black', 'protoner-pvc-3-in-1-convertible-dm-4-40-kg-dumbbells-set-and-fitness-kit-for-men-and-women-whole-body-workout-8-kg-2-kg-x-4-3-in-1-convertible-red-black', NULL, 499.00, NULL, '1781530065_0_6a2ffdd16cbfd.jpg', 1, '2026-06-15 07:57:45', '2026-06-16 06:26:36'),
(101, 31, NULL, 24, 'Slovic Dumbbell Set 10 KG (5 KG x 2) | Hexa Dumbbells Set for Home Workout | 5 KG Dumbbells Pair for Exercise | Gym Equipment for Home Workout | Anti Skid Rubber Dumbbell Black', 'slovic-dumbbell-set-10-kg-5-kg-x-2-hexa-dumbbells-set-for-home-workout-5-kg-dumbbells-pair-for-exercise-gym-equipment-for-home-workout-anti-skid-rubber-dumbbell-black', NULL, 1548.00, NULL, '1781609134_0_6a3132aee12d1.jpg', 1, '2026-06-16 05:55:34', '2026-06-16 06:05:56');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `sort_order`, `is_primary`, `created_at`, `updated_at`) VALUES
(31, 67, '1781095662_0_6a295cee25afc.jpg', 0, 1, '2026-06-10 07:17:42', '2026-06-10 07:17:42'),
(32, 67, '1781095662_1_6a295cee26813.jpg', 0, 0, '2026-06-10 07:17:42', '2026-06-10 07:17:42'),
(33, 67, '1781095662_2_6a295cee272a7.jpg', 0, 0, '2026-06-10 07:17:42', '2026-06-10 07:17:42'),
(34, 67, '1781095662_3_6a295cee27b0e.jpg', 0, 0, '2026-06-10 07:17:42', '2026-06-10 07:17:42'),
(35, 68, '1781095924_0_6a295df4a57f1.jpg', 0, 1, '2026-06-10 07:22:04', '2026-06-10 07:22:04'),
(36, 68, '1781095924_1_6a295df4a6594.jpg', 0, 0, '2026-06-10 07:22:04', '2026-06-10 07:22:04'),
(37, 68, '1781095924_2_6a295df4a6fa2.jpg', 0, 0, '2026-06-10 07:22:04', '2026-06-10 07:22:04'),
(38, 68, '1781095924_3_6a295df4a7933.jpg', 0, 0, '2026-06-10 07:22:04', '2026-06-10 07:22:04'),
(39, 68, '1781095924_4_6a295df4a8166.jpg', 0, 0, '2026-06-10 07:22:04', '2026-06-10 07:22:04'),
(40, 68, '1781095924_5_6a295df4a8b0d.jpg', 0, 0, '2026-06-10 07:22:04', '2026-06-10 07:22:04'),
(41, 69, '1781096082_0_6a295e9257313.jpg', 0, 1, '2026-06-10 07:24:42', '2026-06-10 07:24:42'),
(42, 69, '1781096082_1_6a295e92584f3.jpg', 0, 0, '2026-06-10 07:24:42', '2026-06-10 07:24:42'),
(43, 70, '1781096144_0_6a295ed08fe5c.jpg', 0, 1, '2026-06-10 07:25:44', '2026-06-10 07:25:44'),
(44, 71, '1781096270_0_6a295f4e61dea.jpg', 0, 1, '2026-06-10 07:27:50', '2026-06-10 07:27:50'),
(45, 72, '1781096988_0_6a29621cc248f.jpg', 0, 1, '2026-06-10 07:39:48', '2026-06-10 07:39:48'),
(46, 72, '1781096988_1_6a29621cc30cf.jpg', 0, 0, '2026-06-10 07:39:48', '2026-06-10 07:39:48'),
(47, 72, '1781096988_2_6a29621cc39a8.jpg', 0, 0, '2026-06-10 07:39:48', '2026-06-10 07:39:48'),
(48, 73, '1781097329_0_6a296371917c2.jpg', 0, 1, '2026-06-10 07:45:29', '2026-06-10 07:45:29'),
(49, 73, '1781097329_1_6a296371923b0.jpg', 0, 0, '2026-06-10 07:45:29', '2026-06-10 07:45:29'),
(50, 73, '1781097329_2_6a2963719316b.jpg', 0, 0, '2026-06-10 07:45:29', '2026-06-10 07:45:29'),
(51, 73, '1781097329_3_6a29637193b54.jpg', 0, 0, '2026-06-10 07:45:29', '2026-06-10 07:45:29'),
(52, 73, '1781097329_4_6a29637194881.jpg', 0, 0, '2026-06-10 07:45:29', '2026-06-10 07:45:29'),
(53, 73, '1781097329_5_6a296371951ab.jpg', 0, 0, '2026-06-10 07:45:29', '2026-06-10 07:45:29'),
(54, 73, '1781097329_6_6a29637195b99.jpg', 0, 0, '2026-06-10 07:45:29', '2026-06-10 07:45:29'),
(55, 73, '1781097329_7_6a296371964ef.jpg', 0, 0, '2026-06-10 07:45:29', '2026-06-10 07:45:29'),
(56, 74, '1781153900_0_6a2a406cd8650.jpg', 0, 1, '2026-06-10 23:28:20', '2026-06-10 23:28:20'),
(57, 74, '1781153900_1_6a2a406cd9212.jpg', 0, 0, '2026-06-10 23:28:20', '2026-06-10 23:28:20'),
(58, 74, '1781153900_2_6a2a406cd99e1.jpg', 0, 0, '2026-06-10 23:28:20', '2026-06-10 23:28:20'),
(59, 74, '1781153900_3_6a2a406cda273.jpg', 0, 0, '2026-06-10 23:28:20', '2026-06-10 23:28:20'),
(60, 74, '1781153900_4_6a2a406ce4e10.jpg', 0, 0, '2026-06-10 23:28:20', '2026-06-10 23:28:20'),
(61, 75, '1781157557_0_6a2a4eb5a1661.jpg', 0, 1, '2026-06-11 00:29:17', '2026-06-11 00:29:17'),
(62, 75, '1781157557_1_6a2a4eb5a2443.jpg', 0, 0, '2026-06-11 00:29:17', '2026-06-11 00:29:17'),
(63, 76, '1781184501_0_6a2ab7f56a76d.jpg', 0, 1, '2026-06-11 07:58:21', '2026-06-11 07:58:21'),
(64, 76, '1781184501_1_6a2ab7f56b5ec.jpg', 0, 0, '2026-06-11 07:58:21', '2026-06-11 07:58:21'),
(65, 76, '1781184501_2_6a2ab7f571fc5.jpg', 0, 0, '2026-06-11 07:58:21', '2026-06-11 07:58:21'),
(66, 76, '1781184501_3_6a2ab7f5728ab.jpg', 0, 0, '2026-06-11 07:58:21', '2026-06-11 07:58:21'),
(67, 76, '1781184501_4_6a2ab7f573440.jpg', 0, 0, '2026-06-11 07:58:21', '2026-06-11 07:58:21'),
(68, 76, '1781184501_5_6a2ab7f574284.jpg', 0, 0, '2026-06-11 07:58:21', '2026-06-11 07:58:21'),
(69, 76, '1781184501_6_6a2ab7f574e4c.jpg', 0, 0, '2026-06-11 07:58:21', '2026-06-11 07:58:21'),
(88, 79, '1781524535_0_6a2fe837b9f28.jpg', 0, 1, '2026-06-15 06:25:35', '2026-06-15 06:25:35'),
(89, 79, '1781524535_1_6a2fe837ba9f1.jpg', 0, 0, '2026-06-15 06:25:35', '2026-06-15 06:25:35'),
(90, 79, '1781524535_2_6a2fe837bb194.jpg', 0, 0, '2026-06-15 06:25:35', '2026-06-15 06:25:35'),
(91, 79, '1781524535_3_6a2fe837bba1d.jpg', 0, 0, '2026-06-15 06:25:35', '2026-06-15 06:25:35'),
(92, 79, '1781524535_4_6a2fe837bc17b.jpg', 0, 0, '2026-06-15 06:25:35', '2026-06-15 06:25:35'),
(93, 80, '1781525020_0_6a2fea1c961fd.jpg', 0, 1, '2026-06-15 06:33:40', '2026-06-15 06:33:40'),
(94, 80, '1781525020_1_6a2fea1c96ced.jpg', 0, 0, '2026-06-15 06:33:40', '2026-06-15 06:33:40'),
(95, 80, '1781525020_2_6a2fea1c9728b.jpg', 0, 0, '2026-06-15 06:33:40', '2026-06-15 06:33:40'),
(96, 81, '1781525277_0_6a2feb1d88946.jpg', 0, 1, '2026-06-15 06:37:57', '2026-06-15 06:37:57'),
(97, 81, '1781525277_1_6a2feb1d894fe.jpg', 0, 0, '2026-06-15 06:37:57', '2026-06-15 06:37:57'),
(98, 81, '1781525277_2_6a2feb1d89eb7.jpg', 0, 0, '2026-06-15 06:37:57', '2026-06-15 06:37:57'),
(99, 81, '1781525277_3_6a2feb1d8a560.jpg', 0, 0, '2026-06-15 06:37:57', '2026-06-15 06:37:57'),
(100, 82, '1781525742_0_6a2feceeab4a7.jpg', 0, 1, '2026-06-15 06:45:42', '2026-06-15 06:45:42'),
(101, 82, '1781525742_1_6a2feceeac12a.jpg', 0, 0, '2026-06-15 06:45:42', '2026-06-15 06:45:42'),
(102, 82, '1781525742_2_6a2feceead4af.jpg', 0, 0, '2026-06-15 06:45:42', '2026-06-15 06:45:42'),
(103, 82, '1781525742_3_6a2feceead855.jpg', 0, 0, '2026-06-15 06:45:42', '2026-06-15 06:45:42'),
(104, 82, '1781525742_4_6a2feceeadd6a.jpg', 0, 0, '2026-06-15 06:45:42', '2026-06-15 06:45:42'),
(105, 83, '1781526008_0_6a2fedf8b62f6.jpg', 0, 1, '2026-06-15 06:50:08', '2026-06-15 06:50:08'),
(106, 83, '1781526008_1_6a2fedf8b6d69.jpg', 0, 0, '2026-06-15 06:50:08', '2026-06-15 06:50:08'),
(107, 83, '1781526008_2_6a2fedf8b760f.jpg', 0, 0, '2026-06-15 06:50:08', '2026-06-15 06:50:08'),
(108, 83, '1781526008_3_6a2fedf8b802b.jpg', 0, 0, '2026-06-15 06:50:08', '2026-06-15 06:50:08'),
(109, 84, '1781526485_0_6a2fefd5cee58.jpg', 0, 1, '2026-06-15 06:58:05', '2026-06-15 06:58:05'),
(110, 84, '1781526485_1_6a2fefd5cfaf9.jpg', 0, 0, '2026-06-15 06:58:05', '2026-06-15 06:58:05'),
(119, 86, '1781526825_0_6a2ff12940b09.jpg', 0, 1, '2026-06-15 07:03:45', '2026-06-15 07:03:45'),
(120, 87, '1781527010_0_6a2ff1e22bae8.jpg', 0, 1, '2026-06-15 07:06:50', '2026-06-15 07:06:50'),
(121, 87, '1781527010_1_6a2ff1e22c756.jpg', 0, 0, '2026-06-15 07:06:50', '2026-06-15 07:06:50'),
(122, 87, '1781527010_2_6a2ff1e22d03e.jpg', 0, 0, '2026-06-15 07:06:50', '2026-06-15 07:06:50'),
(123, 87, '1781527010_3_6a2ff1e22d789.jpg', 0, 0, '2026-06-15 07:06:50', '2026-06-15 07:06:50'),
(124, 88, '1781527245_0_6a2ff2cd593ae.jpg', 0, 1, '2026-06-15 07:10:45', '2026-06-15 07:10:45'),
(125, 88, '1781527245_1_6a2ff2cd5a0ff.jpg', 0, 0, '2026-06-15 07:10:45', '2026-06-15 07:10:45'),
(126, 88, '1781527245_2_6a2ff2cd5aad3.jpg', 0, 0, '2026-06-15 07:10:45', '2026-06-15 07:10:45'),
(127, 88, '1781527245_3_6a2ff2cd5b3d9.jpg', 0, 0, '2026-06-15 07:10:45', '2026-06-15 07:10:45'),
(128, 89, '1781527436_0_6a2ff38c8c443.jpg', 0, 1, '2026-06-15 07:13:56', '2026-06-15 07:13:56'),
(129, 89, '1781527436_1_6a2ff38c8d801.jpg', 0, 0, '2026-06-15 07:13:56', '2026-06-15 07:13:56'),
(130, 89, '1781527436_2_6a2ff38c8e062.jpg', 0, 0, '2026-06-15 07:13:56', '2026-06-15 07:13:56'),
(131, 89, '1781527436_3_6a2ff38c8e6e7.jpg', 0, 0, '2026-06-15 07:13:56', '2026-06-15 07:13:56'),
(132, 90, '1781527663_0_6a2ff46f800fa.jpg', 0, 1, '2026-06-15 07:17:43', '2026-06-15 07:17:43'),
(133, 90, '1781527663_1_6a2ff46f80c8a.jpg', 0, 0, '2026-06-15 07:17:43', '2026-06-15 07:17:43'),
(134, 90, '1781527663_2_6a2ff46f81468.jpg', 0, 0, '2026-06-15 07:17:43', '2026-06-15 07:17:43'),
(135, 90, '1781527663_3_6a2ff46f81cbd.jpg', 0, 0, '2026-06-15 07:17:43', '2026-06-15 07:17:43'),
(136, 91, '1781527859_0_6a2ff533b93d4.jpg', 0, 1, '2026-06-15 07:20:59', '2026-06-15 07:20:59'),
(137, 91, '1781527859_1_6a2ff533b9ff7.jpg', 0, 0, '2026-06-15 07:20:59', '2026-06-15 07:20:59'),
(138, 91, '1781527859_2_6a2ff533ba729.jpg', 0, 0, '2026-06-15 07:20:59', '2026-06-15 07:20:59'),
(139, 91, '1781527859_3_6a2ff533baeac.jpg', 0, 0, '2026-06-15 07:20:59', '2026-06-15 07:20:59'),
(140, 91, '1781527859_4_6a2ff533bb715.jpg', 0, 0, '2026-06-15 07:20:59', '2026-06-15 07:20:59'),
(141, 91, '1781527859_5_6a2ff533bbed7.jpg', 0, 0, '2026-06-15 07:20:59', '2026-06-15 07:20:59'),
(142, 92, '1781527953_0_6a2ff591e8f1b.jpg', 0, 1, '2026-06-15 07:22:33', '2026-06-15 07:22:33'),
(143, 92, '1781527953_1_6a2ff591e9a01.jpg', 0, 0, '2026-06-15 07:22:33', '2026-06-15 07:22:33'),
(144, 92, '1781527953_2_6a2ff591ea0c7.jpg', 0, 0, '2026-06-15 07:22:33', '2026-06-15 07:22:33'),
(145, 92, '1781527953_3_6a2ff591ea7b9.jpg', 0, 0, '2026-06-15 07:22:33', '2026-06-15 07:22:33'),
(146, 93, '1781528198_0_6a2ff686ddb60.jpg', 0, 1, '2026-06-15 07:26:38', '2026-06-15 07:26:38'),
(147, 93, '1781528198_1_6a2ff686de69e.jpg', 0, 0, '2026-06-15 07:26:38', '2026-06-15 07:26:38'),
(148, 93, '1781528198_2_6a2ff686def8a.jpg', 0, 0, '2026-06-15 07:26:38', '2026-06-15 07:26:38'),
(149, 93, '1781528198_3_6a2ff686df816.jpg', 0, 0, '2026-06-15 07:26:38', '2026-06-15 07:26:38'),
(150, 93, '1781528198_4_6a2ff686dff60.jpg', 0, 0, '2026-06-15 07:26:38', '2026-06-15 07:26:38'),
(151, 93, '1781528198_5_6a2ff686e0747.jpg', 0, 0, '2026-06-15 07:26:38', '2026-06-15 07:26:38'),
(152, 94, '1781528538_0_6a2ff7da6f7f9.jpg', 0, 1, '2026-06-15 07:32:18', '2026-06-15 07:32:18'),
(153, 94, '1781528538_1_6a2ff7da70421.jpg', 0, 0, '2026-06-15 07:32:18', '2026-06-15 07:32:18'),
(154, 94, '1781528538_2_6a2ff7da70bc4.jpg', 0, 0, '2026-06-15 07:32:18', '2026-06-15 07:32:18'),
(155, 94, '1781528538_3_6a2ff7da71336.jpg', 0, 0, '2026-06-15 07:32:18', '2026-06-15 07:32:18'),
(156, 95, '1781528702_0_6a2ff87ecb23d.jpg', 0, 1, '2026-06-15 07:35:02', '2026-06-15 07:35:02'),
(157, 95, '1781528702_1_6a2ff87ecbda6.jpg', 0, 0, '2026-06-15 07:35:02', '2026-06-15 07:35:02'),
(158, 95, '1781528702_2_6a2ff87ecc51d.jpg', 0, 0, '2026-06-15 07:35:02', '2026-06-15 07:35:02'),
(159, 95, '1781528702_3_6a2ff87eccbc4.jpg', 0, 0, '2026-06-15 07:35:02', '2026-06-15 07:35:02'),
(160, 96, '1781529007_0_6a2ff9af71c8d.jpg', 0, 1, '2026-06-15 07:40:07', '2026-06-15 07:40:07'),
(161, 96, '1781529007_1_6a2ff9af728b1.jpg', 0, 0, '2026-06-15 07:40:07', '2026-06-15 07:40:07'),
(162, 96, '1781529007_2_6a2ff9af730c0.jpg', 0, 0, '2026-06-15 07:40:07', '2026-06-15 07:40:07'),
(163, 96, '1781529007_3_6a2ff9af73995.jpg', 0, 0, '2026-06-15 07:40:07', '2026-06-15 07:40:07'),
(164, 97, '1781529571_0_6a2ffbe3b0f40.jpg', 0, 1, '2026-06-15 07:49:31', '2026-06-15 07:49:31'),
(165, 97, '1781529571_1_6a2ffbe3b1e64.jpg', 0, 0, '2026-06-15 07:49:31', '2026-06-15 07:49:31'),
(166, 97, '1781529571_2_6a2ffbe3b266c.jpg', 0, 0, '2026-06-15 07:49:31', '2026-06-15 07:49:31'),
(167, 97, '1781529571_3_6a2ffbe3b2eef.jpg', 0, 0, '2026-06-15 07:49:31', '2026-06-15 07:49:31'),
(168, 98, '1781529738_0_6a2ffc8ac6de3.jpg', 0, 1, '2026-06-15 07:52:18', '2026-06-15 07:52:18'),
(169, 98, '1781529738_1_6a2ffc8ac7cb7.jpg', 0, 0, '2026-06-15 07:52:18', '2026-06-15 07:52:18'),
(170, 98, '1781529738_2_6a2ffc8ac83dd.jpg', 0, 0, '2026-06-15 07:52:18', '2026-06-15 07:52:18'),
(171, 98, '1781529738_3_6a2ffc8ac89e9.jpg', 0, 0, '2026-06-15 07:52:18', '2026-06-15 07:52:18'),
(172, 99, '1781529927_0_6a2ffd47bccd0.jpg', 0, 1, '2026-06-15 07:55:27', '2026-06-15 07:55:27'),
(173, 99, '1781529927_1_6a2ffd47bd8eb.jpg', 0, 0, '2026-06-15 07:55:27', '2026-06-15 07:55:27'),
(174, 99, '1781529927_2_6a2ffd47be0cd.jpg', 0, 0, '2026-06-15 07:55:27', '2026-06-15 07:55:27'),
(175, 99, '1781529927_3_6a2ffd47be94c.jpg', 0, 0, '2026-06-15 07:55:27', '2026-06-15 07:55:27'),
(176, 100, '1781530065_0_6a2ffdd16cbfd.jpg', 0, 1, '2026-06-15 07:57:45', '2026-06-15 07:57:45'),
(177, 100, '1781530065_1_6a2ffdd16d836.jpg', 0, 0, '2026-06-15 07:57:45', '2026-06-15 07:57:45'),
(178, 100, '1781530065_2_6a2ffdd16df57.jpg', 0, 0, '2026-06-15 07:57:45', '2026-06-15 07:57:45'),
(179, 100, '1781530065_3_6a2ffdd16e6c8.jpg', 0, 0, '2026-06-15 07:57:45', '2026-06-15 07:57:45'),
(180, 101, '1781609134_0_6a3132aee12d1.jpg', 0, 1, '2026-06-16 05:55:34', '2026-06-16 05:55:34'),
(181, 101, '1781609134_1_6a3132aee1cc6.jpg', 0, 0, '2026-06-16 05:55:34', '2026-06-16 05:55:34'),
(182, 101, '1781609134_2_6a3132aee249a.jpg', 0, 0, '2026-06-16 05:55:34', '2026-06-16 05:55:34'),
(183, 101, '1781609134_3_6a3132aee2b8a.jpg', 0, 0, '2026-06-16 05:55:34', '2026-06-16 05:55:34');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `user_id`, `rating`, `review`, `created_at`, `updated_at`) VALUES
(1, 75, 1, 5, 'good', '2026-06-11 23:38:53', '2026-06-11 23:38:53'),
(2, 75, 1, 5, 'Good cauliflower', '2026-06-11 23:48:56', '2026-06-11 23:48:56'),
(8, 75, 2, 5, 'good', '2026-06-12 00:15:15', '2026-06-12 00:15:15'),
(10, 75, 2, 4, 'good', '2026-06-12 00:16:56', '2026-06-12 00:16:56'),
(12, 76, 5, 2, 'good', '2026-06-12 00:44:04', '2026-06-12 00:44:04'),
(13, 71, 5, 5, 'good', '2026-06-12 01:08:28', '2026-06-12 01:08:28'),
(14, 67, 1, 4, 'good', '2026-06-12 05:02:49', '2026-06-12 05:02:49'),
(15, 71, 5, 4, 'i am raj', '2026-06-12 05:35:57', '2026-06-12 05:35:57'),
(16, 69, 5, 5, 'good', '2026-06-12 06:00:47', '2026-06-12 06:00:47'),
(19, 74, 1, 5, 'good', '2026-06-12 07:47:01', '2026-06-12 07:47:01'),
(20, 81, 1, 4, 'Good', '2026-06-15 06:40:06', '2026-06-15 06:40:06'),
(21, 71, 1, 3, 'rt', '2026-06-15 23:06:36', '2026-06-15 23:06:36'),
(22, 67, 5, 1, 'good', '2026-06-16 05:21:55', '2026-06-16 05:21:55'),
(23, 101, 5, 5, 'Great product. Each dumbbell weighs exactly 7.5 KG. Very impressive. Good grip. Rubber smell is there but should go in a week or two. Recommended', '2026-06-16 05:58:34', '2026-06-16 05:58:34'),
(24, 101, 2, 5, 'Perfect one', '2026-06-16 06:01:18', '2026-06-16 06:01:18');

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
('5QTu9PiXiIyMXXivuoateDjkKDyjL5IkmSq8pkbQ', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidk1ZN251MFJCUG4xdm1MSW1rOWFzUUVUNDVoNG9QdE5tNjNLejNUQyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9maWxlIjtzOjU6InJvdXRlIjtzOjEyOiJwcm9maWxlLmVkaXQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo1O30=', 1781672835);

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

CREATE TABLE `stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stocks`
--

INSERT INTO `stocks` (`id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 67, 4, '2026-06-16 03:49:33', '2026-06-16 05:35:31'),
(2, 101, 1, '2026-06-16 05:55:34', '2026-06-16 06:25:40'),
(3, 68, 1, '2026-06-16 06:25:29', '2026-06-16 06:25:29'),
(4, 99, 1, '2026-06-16 06:25:53', '2026-06-16 06:25:53'),
(5, 100, 1, '2026-06-16 06:26:36', '2026-06-16 06:26:36'),
(6, 98, 3, '2026-06-16 06:26:44', '2026-06-16 06:26:44'),
(7, 97, 18, '2026-06-16 06:26:54', '2026-06-16 06:26:54'),
(8, 96, 11, '2026-06-16 06:27:04', '2026-06-16 06:27:04'),
(9, 73, 11, '2026-06-16 06:28:31', '2026-06-16 06:28:31'),
(10, 95, 11, '2026-06-16 06:28:42', '2026-06-16 06:28:42'),
(11, 91, 4, '2026-06-16 06:28:52', '2026-06-16 06:28:52'),
(12, 86, 5, '2026-06-16 06:29:01', '2026-06-16 06:29:01'),
(13, 84, 6, '2026-06-16 06:29:11', '2026-06-16 06:29:11'),
(14, 93, 5, '2026-06-16 06:29:22', '2026-06-16 06:29:22'),
(15, 94, 5, '2026-06-16 06:29:31', '2026-06-16 06:29:31'),
(16, 92, 6, '2026-06-16 06:29:46', '2026-06-16 06:29:46'),
(17, 90, 7, '2026-06-16 06:30:03', '2026-06-16 06:30:03'),
(18, 89, 8, '2026-06-16 06:30:14', '2026-06-16 06:30:14'),
(19, 88, 8, '2026-06-16 06:30:31', '2026-06-16 06:30:31'),
(20, 87, 4, '2026-06-16 06:30:42', '2026-06-16 06:30:42'),
(21, 81, 7, '2026-06-16 06:30:56', '2026-06-16 06:30:56'),
(22, 82, 6, '2026-06-16 06:31:08', '2026-06-16 06:31:08'),
(23, 83, 7, '2026-06-16 06:31:36', '2026-06-16 06:31:36'),
(24, 80, 8, '2026-06-16 06:31:58', '2026-06-16 06:31:58'),
(25, 79, 8, '2026-06-16 06:32:11', '2026-06-16 06:32:11'),
(26, 76, 9, '2026-06-16 06:32:21', '2026-06-16 06:32:21'),
(27, 75, 6, '2026-06-16 06:32:34', '2026-06-16 06:32:34'),
(28, 74, 3, '2026-06-16 06:32:47', '2026-06-16 06:32:47'),
(29, 72, 4, '2026-06-16 06:33:19', '2026-06-16 06:33:19'),
(30, 71, 7, '2026-06-16 06:33:35', '2026-06-16 06:33:35'),
(31, 70, 9, '2026-06-16 06:33:47', '2026-06-16 06:33:47'),
(32, 69, 6, '2026-06-16 06:34:06', '2026-06-16 06:34:06');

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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `status`) VALUES
(1, 'admin', 'admin@gmail.com', NULL, '$2y$12$.sewV9vwMitD1xaEoBttweKELMfcYxnp0eSE7Et7Yggy5txXqLIY2', NULL, NULL, '2026-06-12 01:55:50', 'admin', 1),
(2, 'shiv', 'shiv@gmail.com', NULL, '$2y$12$uIcbLd6uj2tv.z94Kp7YquDJdga4n9QeNlahylaJ9JvK6vcW5F7NO', NULL, '2026-06-12 03:54:48', '2026-06-15 04:58:06', 'admin', 1),
(4, 'Meet', 'meet@gmail.com', NULL, '$2y$12$bPZX7/ECu3moQOUdDMw0GeK/VqvFZ1LR49cx0CKCKwoApLl83xnM2', NULL, '2026-06-12 05:09:12', '2026-06-12 05:09:12', 'user', 1),
(5, 'raj', 'raj@gmail.com', NULL, '$2y$12$gTp0GKq8X2a/.rs0BkYJX.09bJ1ItSWnMJ8VYISMHLvuLBc7upuu.', 'DuqUmcY4WRtm17JtB0gbx3K7cujfKZsOp9lDpvm1o5p0D09zhLnkvp7IVX8Y', '2026-06-12 05:29:32', '2026-06-12 07:00:58', 'user', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_foreign` (`user_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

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
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_order_id_foreign` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_brand_id_foreign` (`brand_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_reviews_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stocks_product_id_foreign` (`product_id`);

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
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stocks`
--
ALTER TABLE `stocks`
  ADD CONSTRAINT `stocks_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
