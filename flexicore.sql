-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 17, 2025 at 12:16 PM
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
-- Database: `flexicore`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_page_sections`
--

CREATE TABLE `about_page_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `style` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_page_sections`
--

INSERT INTO `about_page_sections` (`id`, `title`, `content`, `image`, `style`, `created_at`, `updated_at`) VALUES
(3, 'Affordable Products for Every Home', 'At MegaMart, we believe that quality should be affordable for everyone. That\'s why we provide a wide range of products at prices that fit any budget. From daily essentials to luxury items, we have something for every home.\r\nWhether you\'re renovating your kitchen or upgrading your tech gadgets, you’ll find the perfect products here. MegaMart offers deals and discounts that help you save while getting the best products for your household. Shop now to find items that bring convenience and style to your home without breaking the bank.', 'uploads/about/1739342751.jpg', '2', '2025-02-12 00:30:23', '2025-02-12 01:15:51'),
(6, 'Welcome to MegaMart - Your One-Stop Shop', 'MegaMart is the leading online store designed to bring you the best shopping experience. Whether you\'re looking for the latest fashion trends, high-tech gadgets, or everyday essentials, we\'ve got you covered. With MegaMart, you can expect top-notch quality, unbeatable prices, and reliable customer service.\r\nShop across various categories such as electronics, clothing, home appliances, groceries, and more. Start your shopping journey with us and discover why we\'re the go-to platform for all your shopping needs.', 'uploads/about/1739342563.jpg', '1', '2025-02-12 00:41:11', '2025-02-12 01:12:43'),
(7, 'Fast and Reliable Delivery', 'Experience the convenience of shopping at MegaMart with our fast and reliable delivery service. We understand how important it is for you to receive your orders on time, and that’s why we make sure every order is processed and delivered with the utmost care.\r\nWith MegaMart, you get:\r\n\r\nSame-day dispatch for most products.\r\nMultiple delivery options, including express and scheduled delivery.\r\nReal-time tracking for your orders. We work with trusted delivery partners to ensure your products arrive safely at your doorsteps, quickly and hassle-free.', 'uploads/about/1739342803.jpg', '3', '2025-02-12 00:41:22', '2025-02-12 01:16:43'),
(8, 'MegaMart - Shop the Best Deals', 'Looking for the best deals on your favorite products? MegaMart offers unbeatable discounts on the top-selling products in every category. Take advantage of our special offers, seasonal sales, and flash discounts that are updated regularly to give you more savings.\r\nWhether it’s a holiday sale, a weekly promotion, or a clearance event, you can always count on MegaMart to deliver great prices on high-quality products. Don’t miss out on the best deals — shop with us today and get the most for your money.', 'uploads/about/1739343275.jpg', '4', '2025-02-12 01:04:39', '2025-02-12 01:24:35');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(8, 'Shopping Guides', '2025-03-04 01:59:54', '2025-03-04 06:19:29'),
(9, 'Product Reviews', '2025-03-04 04:57:27', '2025-03-04 06:19:03'),
(10, 'Sales & Discounts', '2025-03-04 06:19:43', '2025-03-04 06:19:43'),
(11, 'Product Tutorials', '2025-03-04 06:19:50', '2025-03-04 06:19:50'),
(12, 'Gift Ideas', '2025-03-04 06:19:58', '2025-03-04 06:19:58'),
(13, 'Fashion & Trends', '2025-03-04 06:20:11', '2025-03-04 06:20:11');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=visible,1=hidden',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`, `category_id`, `subcategory_id`) VALUES
(1, 'Apple', 'apple', 0, '2025-01-01 00:29:32', '2025-01-31 00:36:22', 11, NULL),
(2, 'Samsung', 'samsung', 0, '2025-01-01 00:29:43', '2025-01-31 00:36:17', 11, NULL),
(3, 'Oppo', 'oppo', 0, '2025-01-07 06:44:04', '2025-02-02 05:30:29', 11, NULL),
(8, 'Oneplus', 'oneplus', 0, '2025-01-30 06:34:45', '2025-01-31 00:36:06', 11, NULL),
(9, 'IQOO', 'iqoo', 0, '2025-01-30 23:22:38', '2025-01-31 00:36:00', 11, NULL),
(10, 'Realme', 'realme', 0, '2025-01-30 23:38:52', '2025-01-31 00:35:01', 11, NULL),
(11, 'Asus', 'asus', 0, '2025-02-02 05:30:59', '2025-02-02 05:30:59', 11, NULL),
(13, 'logitech', 'logitech', 0, '2025-02-03 04:12:07', '2025-02-03 05:04:54', 11, NULL),
(14, 'Zebronics', 'zebronics', 0, '2025-02-03 04:17:49', '2025-02-03 05:05:26', 11, NULL),
(15, 'Firebolt', 'firebolt', 0, '2025-02-03 04:20:44', '2025-02-03 05:08:29', 11, NULL),
(16, 'crossbeats', 'crossbeats', 0, '2025-02-03 05:06:33', '2025-02-03 05:08:37', 11, NULL),
(17, 'Noise', 'noise', 0, '2025-02-03 05:07:12', '2025-02-03 05:08:48', 11, NULL),
(18, 'Boat', 'boat', 0, '2025-02-03 05:07:34', '2025-02-03 05:08:55', 11, NULL),
(19, 'Sony', 'sony', 0, '2025-02-03 05:10:02', '2025-02-03 05:10:02', 11, NULL),
(20, 'Canon', 'canon', 0, '2025-02-03 05:10:20', '2025-02-03 05:10:20', 11, NULL),
(21, 'BOSE', 'bose', 0, '2025-02-03 05:11:18', '2025-02-03 05:11:18', 11, NULL),
(22, 'JBL', 'jbl', 0, '2025-02-03 05:11:33', '2025-02-03 05:11:33', 11, NULL),
(23, 'Butterfly', 'butterfly', 0, '2025-02-03 09:45:49', '2025-02-03 09:45:49', 12, NULL),
(24, 'Prestige ', 'prestige', 0, '2025-02-03 09:52:31', '2025-02-03 09:52:31', 12, NULL),
(25, 'Crompton', 'crompton', 0, '2025-02-03 10:02:48', '2025-02-03 10:03:27', 12, NULL),
(26, 'Ecovacs', 'ecovacs', 0, '2025-02-03 10:12:48', '2025-02-03 10:12:48', 12, NULL),
(27, 'Godrej', 'godrej', 0, '2025-02-03 10:24:33', '2025-02-03 10:24:33', 12, NULL),
(28, 'LG', 'lg', 0, '2025-02-03 10:54:33', '2025-02-03 10:54:33', 12, NULL),
(29, 'Adorn', 'adorn', 0, '2025-02-03 11:03:00', '2025-02-03 11:03:00', 12, NULL),
(30, 'KUMAR INDUSTRIES', 'kumar-industries', 0, '2025-02-03 11:13:50', '2025-02-03 11:13:50', 12, NULL),
(31, 'SNEAKARE', 'sneakare', 0, '2025-02-03 11:21:13', '2025-02-03 11:21:13', 12, NULL),
(32, 'Bosch', 'bosch', 0, '2025-02-04 00:05:27', '2025-02-04 00:05:27', 13, NULL),
(33, 'Stanley', 'stanley', 0, '2025-02-04 00:06:29', '2025-02-04 00:06:29', 13, NULL),
(34, 'WD-40', 'wd-40', 0, '2025-02-04 00:16:33', '2025-02-04 00:16:33', 13, NULL),
(35, 'Dr. Fixit', 'dr-fixit', 0, '2025-02-04 00:16:53', '2025-02-04 00:16:53', 13, NULL),
(36, 'Stanley', 'stanley', 0, '2025-02-04 00:24:25', '2025-02-04 00:24:25', 13, NULL),
(37, 'EQUAL', 'equal', 0, '2025-02-04 00:26:08', '2025-02-04 00:26:08', 13, NULL),
(38, 'Littmann', 'littmann', 0, '2025-02-04 00:40:42', '2025-02-04 00:40:42', 13, NULL),
(39, 'ESAW', 'esaw', 0, '2025-02-04 00:41:10', '2025-02-04 00:41:10', 13, NULL),
(40, 'SECUREMENT', 'securement', 0, '2025-02-04 00:54:04', '2025-02-04 00:54:04', 13, NULL),
(41, 'GLUN', 'glun', 0, '2025-02-04 01:04:54', '2025-02-04 01:04:54', 13, NULL),
(42, 'KYARI', 'kyari', 0, '2025-02-04 04:13:35', '2025-02-04 04:13:35', 14, NULL),
(43, 'UGAOO', 'ugaoo', 0, '2025-02-04 04:19:42', '2025-02-04 04:19:42', 14, NULL),
(44, 'Snazzy', 'snazzy', 0, '2025-02-04 04:30:16', '2025-02-04 04:30:16', 14, NULL),
(45, 'NAYRA', 'nayra', 0, '2025-02-04 04:31:09', '2025-02-04 04:31:09', 14, NULL),
(46, 'WAAREE', 'waaree', 0, '2025-02-04 05:16:14', '2025-02-04 05:16:14', 14, NULL),
(47, 'Epyz', 'epyz', 0, '2025-02-04 05:17:01', '2025-02-04 05:17:01', 14, NULL),
(48, 'UGAOO', 'ugaoo', 0, '2025-02-04 05:36:40', '2025-02-04 05:36:40', 14, NULL),
(49, 'TrustBasket', 'trustbasket', 0, '2025-02-04 05:40:53', '2025-02-04 05:40:53', 14, NULL),
(50, 'Kraft', 'kraft', 0, '2025-02-04 05:48:29', '2025-02-04 05:48:29', 14, NULL),
(51, 'Jakmister', 'jakmister', 0, '2025-02-04 05:48:57', '2025-02-04 05:48:57', 14, NULL),
(52, 'DVI', 'dvi', 0, '2025-02-04 06:17:00', '2025-02-04 06:17:00', 14, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `product_color_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) NOT NULL,
  `meta_keyword` varchar(255) NOT NULL,
  `meta_description` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=visible,1=hidden',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `meta_title`, `meta_keyword`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(15, 'Alabaster', 'alabaster', 'Alabaster', 'uploads/category/1762856598.jpg', 'Alabaster', 'Alabaster', 'Alabaster', 0, '2025-10-30 05:07:15', '2025-11-11 04:53:18'),
(16, 'Marble', 'marble', 'Marble', 'uploads/category/1762856690.jpg', 'Marble', 'Marble', 'Marble', 0, '2025-10-30 05:56:06', '2025-11-11 04:54:50'),
(17, 'Mosaic', 'mosaic', 'Mosaic', 'uploads/category/1762856703.jpg', 'Mosaic', 'Mosaic', 'Mosaic', 0, '2025-10-30 05:57:18', '2025-11-11 04:55:03'),
(18, 'Plain Surface', 'plain-surface', 'Plain Surface', 'uploads/category/1762856739.jpg', 'Plain Surface', 'Plain Surface', 'Plain Surface', 0, '2025-10-30 05:57:48', '2025-11-11 04:55:39'),
(19, 'Sparkle', 'sparkle', 'Sparkle', 'uploads/category/1762856719.jpg', 'Sparkle', 'Sparkle', 'Sparkle', 0, '2025-10-30 05:58:18', '2025-11-11 04:55:19'),
(20, 'Translucent', 'translucent', 'Translucent', 'uploads/category/1762856729.jpg', 'Translucent', 'Translucent', 'Translucent', 0, '2025-10-30 05:59:05', '2025-11-11 04:55:29');

-- --------------------------------------------------------

--
-- Table structure for table `colors`
--

CREATE TABLE `colors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1=hidden, 0=visible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `colors`
--

INSERT INTO `colors` (`id`, `name`, `code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Red', '#ff0000', 0, '2025-01-02 01:14:19', '2025-01-08 04:46:03'),
(2, 'Green', '#008000', 0, '2025-01-02 01:15:07', '2025-01-08 04:46:16');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `subject` text NOT NULL,
  `message` text NOT NULL,
  `reply` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `subject`, `message`, `reply`, `created_at`, `updated_at`) VALUES
(1, 'mohit', 'mayurchavda122006@gmail.com', '9904598373', 'temporary', 'testing', 'thank for contact us... <<<<<<<<<<3', '2025-01-28 01:20:14', '2025-02-19 01:04:31');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `discount_percentage` decimal(5,2) NOT NULL,
  `upto_price` decimal(10,2) DEFAULT NULL,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `title`, `description`, `discount_percentage`, `upto_price`, `valid_from`, `valid_until`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'WELCOME10', 'welcome coupon', 'welcome coupon for new user', 10.00, 5000.00, '2025-02-04 18:00:00', '2025-03-27 18:00:00', 1, '2025-02-20 07:00:49', '2025-03-03 05:12:02');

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
-- Table structure for table `location_settings`
--

CREATE TABLE `location_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `location_settings`
--

INSERT INTO `location_settings` (`id`, `address`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 'Rk University Rajkot Tramba', 22.2408069, 70.9016180, '2025-02-12 02:15:20', '2025-02-12 04:59:19');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2024_12_28_065719_add_details_to_users_table', 2),
(7, '2024_12_28_100716_create_categories_table', 3),
(13, '2024_12_30_072158_create_brands_table', 4),
(14, '2024_12_30_125751_create_products_table', 4),
(15, '2024_12_30_131035_create_product_images_table', 4),
(16, '2025_01_02_051930_create_colors_table', 5),
(18, '2025_01_02_100722_create_product_colors_table', 6),
(20, '2025_01_03_050529_create_sliders_table', 7),
(21, '2025_01_07_050659_add_category_id_to_brands_table', 8),
(22, '2025_01_09_050455_create_wishlists_table', 9),
(23, '2025_01_09_121444_create_carts_table', 10),
(24, '2025_01_11_113442_create_orders_table', 11),
(25, '2025_01_11_114036_create_order_items_table', 11),
(27, '2025_01_17_053411_add_featured_to_products_table', 12),
(29, '2025_01_17_073928_create_settings_table', 13),
(30, '2025_01_21_120218_create_user_details_table', 14),
(32, '2025_01_28_063024_create_contacts_table', 15),
(34, '2025_01_28_113017_add_verification_token_to_users_table', 16),
(41, '2025_01_30_045957_create_subcategories_table', 17),
(42, '2025_01_30_062916_add_subcategory_id_to_products_table', 17),
(43, '2025_01_31_054516_add_subcategory_id_to_brands_table', 18),
(45, '2025_02_01_133623_create_reviews_table', 19),
(46, '2025_02_04_121312_add_banner_to_subcategories_table', 20),
(48, '2025_02_12_052443_create_about_page_sections_table', 21),
(49, '2025_02_12_070735_create_location_settings_table', 22),
(51, '2025_02_12_115235_create_theme_settings_table', 23),
(52, '2025_02_13_113850_add_logo_to_settings_table', 24),
(56, '2025_02_18_051640_create_recommendations_table', 25),
(58, '2025_02_19_051500_create_coupons_table', 26),
(60, '2025_02_20_050347_add_coupon_code_and_discounted_price_to_orders_table', 27),
(61, '2025_02_25_070830_add_font_style_to_theme_settings_table', 28),
(62, '2025_02_27_111923_add_cancellation_reason_to_orders_table', 29),
(63, '2025_02_28_053244_add_refund_columns_to_orders_table', 30),
(66, '2025_03_04_052733_create_blog_categories_table', 31),
(67, '2025_03_04_053447_create_posts_table', 31),
(68, '2025_03_05_053343_add_medium_description_to_posts_table', 32);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `tracking_no` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `address` mediumtext NOT NULL,
  `status_message` varchar(255) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `coupon_code` varchar(255) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `refund_status` enum('Pending','Processed','Failed') NOT NULL DEFAULT 'Pending',
  `refund_amount` decimal(8,2) DEFAULT NULL,
  `refund_processed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `tracking_no`, `fullname`, `email`, `phone`, `pincode`, `address`, `status_message`, `payment_mode`, `payment_id`, `created_at`, `updated_at`, `coupon_code`, `total_price`, `cancellation_reason`, `refund_status`, `refund_amount`, `refund_processed_at`) VALUES
(52, 2, 'MegaMart-i6e41iVI6B', 'mayur chavda', 'mayurchavda122006@gmail.com', '9904598373', '360003', 'rajkot gujrat', 'Cancelled', 'Cash on Delivery', NULL, '2022-01-19 23:59:18', '2025-02-27 06:59:39', 'NEW50', 30848.00, 'sds', 'Pending', NULL, NULL),
(53, 2, 'MegaMart-Tdafq9f3pV', 'mayur chavda', 'mayurchavda122006@gmail.com', '9904598373', '360003', 'rajkot gujrat', 'Cancelled', 'Cash on Delivery', NULL, '2024-01-20 00:00:28', '2025-02-27 23:38:33', NULL, 35848.00, 'it\'s my mistake', 'Pending', NULL, NULL),
(54, 2, 'MegaMart-s1wAdTn6Jb', 'mayur chavda', 'mayurchavda122006@gmail.com', '9904598373', '360003', 'rajkot gujrat', 'Cancelled', 'Cash on Delivery', NULL, '2025-02-20 00:19:41', '2025-02-27 23:45:52', 'FLAT20', 33848.00, 'sds', 'Pending', NULL, NULL),
(58, 2, 'MegaMart-8LedCCkuTX', 'mayur chavda', 'mayurchavda122006@gmail.com', '9904598373', '360003', 'rajkot gujrat', 'Cancelled', 'Razorpay', 'pay_Q11TvdMZ1BmSHB', '2025-02-28 00:27:06', '2025-02-28 00:28:18', NULL, 2195.00, 'i dont want it..', 'Processed', 2195.00, '2025-02-28 00:28:18'),
(59, 2, 'MegaMart-Ru81M0wZ6s', 'mayur chavda', 'mayurchavda122006@gmail.com', '9904598373', '360003', 'rajkot gujrat', 'Cancelled', 'Razorpay', 'pay_Q11WwPisH7gOKq', '2025-02-28 00:29:55', '2025-02-28 00:30:41', NULL, 199.00, 'dont want it', 'Processed', 199.00, '2025-02-28 00:30:41'),
(60, 2, 'MegaMart-zN13VYlzrR', 'mayur chavda', 'mayurchavda122006@gmail.com', '9904598373', '360003', 'rajkot gujrat', 'Order Placed', 'Cash on Delivery', NULL, '2025-02-28 01:03:54', '2025-02-28 01:03:54', NULL, 2195.00, NULL, 'Pending', NULL, NULL),
(61, 2, 'MegaMart-EJ4wSwrNzX', 'mayur chavda', 'mayurchavda122006@gmail.com', '9904598373', '360003', 'rajkot gujrat', 'Delivered', 'Razorpay', 'pay_Q127l9Cy6aFb9o', '2025-02-28 01:04:48', '2025-02-28 06:34:14', NULL, 199.00, NULL, 'Pending', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_color_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_color_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(37, 40, 17, 17, 1, 45999, '2025-02-01 08:21:00', '2025-02-01 08:21:00'),
(38, 41, 17, 17, 1, 45999, '2025-02-01 11:06:24', '2025-02-01 11:06:24'),
(39, 42, 21, 21, 1, 99999, '2025-02-01 11:07:23', '2025-02-01 11:07:23'),
(40, 42, 10, 10, 1, 42998, '2025-02-01 11:07:23', '2025-02-01 11:07:23'),
(41, 42, 22, 22, 1, 54998, '2025-02-01 11:07:23', '2025-02-01 11:07:23'),
(42, 43, 13, 13, 1, 11999, '2025-02-02 23:23:06', '2025-02-02 23:23:06'),
(43, 44, 21, 21, 2, 99999, '2025-02-03 00:04:36', '2025-02-03 00:04:36'),
(44, 45, 22, 22, 1, 54998, '2025-02-05 06:27:23', '2025-02-05 06:27:23'),
(45, 46, 36, 36, 1, 3324, '2025-02-07 04:10:32', '2025-02-07 04:10:32'),
(46, 47, 42, 42, 1, 29999, '2025-02-07 04:11:26', '2025-02-07 04:11:26'),
(47, 48, 49, 49, 1, 6870, '2025-02-07 04:12:21', '2025-02-07 04:12:21'),
(48, 49, 65, 65, 1, 1199, '2025-02-07 22:31:32', '2025-02-07 22:31:32'),
(49, 50, 21, 21, 1, 99999, '2025-02-07 22:38:16', '2025-02-07 22:38:16'),
(50, 52, 12, 12, 1, 29998, '2025-02-19 23:59:18', '2025-02-19 23:59:18'),
(51, 52, 50, 50, 1, 5850, '2025-02-19 23:59:19', '2025-02-19 23:59:19'),
(52, 53, 12, 12, 1, 29998, '2025-02-20 00:00:28', '2025-02-20 00:00:28'),
(53, 53, 50, 50, 1, 5850, '2025-02-20 00:00:28', '2025-02-20 00:00:28'),
(54, 54, 12, 12, 1, 29998, '2025-02-20 00:19:41', '2025-02-20 00:19:41'),
(55, 54, 50, 50, 1, 5850, '2025-02-20 00:19:41', '2025-02-20 00:19:41'),
(56, 55, 36, 36, 1, 3324, '2025-02-20 00:40:59', '2025-02-20 00:40:59'),
(57, 56, 56, 56, 1, 99, '2025-02-24 23:16:21', '2025-02-24 23:16:21'),
(58, 56, 65, 65, 1, 1199, '2025-02-24 23:16:21', '2025-02-24 23:16:21'),
(59, 57, 56, 56, 1, 99, '2025-02-24 23:21:53', '2025-02-24 23:21:53'),
(60, 58, 58, 58, 1, 2195, '2025-02-28 00:27:06', '2025-02-28 00:27:06'),
(61, 59, 64, 64, 1, 199, '2025-02-28 00:29:55', '2025-02-28 00:29:55'),
(62, 60, 58, 58, 1, 2195, '2025-02-28 01:03:54', '2025-02-28 01:03:54'),
(63, 61, 64, 64, 1, 199, '2025-02-28 01:04:48', '2025-02-28 01:04:48');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('mchavda433@rku.ac.in', '$2y$12$PWy4FmNxbQMtXe92UkOUROozOYNrSh5Mxcuh0gHvEzZ7V4LytYCEq', '2024-12-28 00:03:44'),
('miteshkava04@gmail.com', '$2y$12$yxMSDkKo1rn1DDH/1i/0MO68rJlQpySarcgDhzboVYNG6EBknKErm', '2025-01-28 01:30:30');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `medium_description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `slug`, `category_id`, `image`, `created_at`, `updated_at`, `medium_description`) VALUES
(4, 'Top 5 Wireless Headphones of 2025', '<header>\r\n    <h1>Top 5 Wireless Headphones of 2025</h1>\r\n    <p>Wireless headphones have become essential for music lovers, commuters, and those who want the freedom to move without being tangled up in cords. In 2025, the market is filled with innovative models offering incredible sound quality, cutting-edge technology, and superior comfort. In this guide, we’re highlighting the top 5 wireless headphones that stand out in 2025.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; 1. Sony WH-1000XM5 &#9733;</h2>\r\n    <p>The Sony WH-1000XM5 continues to be one of the best all-around wireless headphones on the market. Known for its industry-leading noise cancellation, the WH-1000XM5 is perfect for travelers, commuters, and anyone who wants to block out distractions.</p>\r\n    <p>Key Features:</p>\r\n    <ul>\r\n        <li><strong>Active Noise Cancelling:</strong> Sony’s best-in-class noise cancellation technology adapts to your environment, offering an immersive listening experience.</li>\r\n        <li><strong>Sound Quality:</strong> The WH-1000XM5 delivers clear, dynamic sound with a balanced bass response and crisp highs.</li>\r\n        <li><strong>Comfort:</strong> With plush earcups and a lightweight design, these headphones are ideal for long listening sessions.</li>\r\n        <li><strong>Battery Life:</strong> Up to 30 hours of playback with noise cancellation on, and a quick 10-minute charge gives you 5 hours of use.</li>\r\n    </ul>\r\n    <p>These headphones are perfect for anyone who values top-tier sound quality and noise cancellation. Whether you’re listening to music, watching movies, or taking calls, the WH-1000XM5 has you covered.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; 2. Apple AirPods Max &#9733;</h2>\r\n    <p>The Apple AirPods Max are designed for those who want a premium listening experience, combining Apple’s seamless ecosystem with high-quality sound and exceptional build quality. Whether you’re an Apple user or not, the AirPods Max offers exceptional performance.</p>\r\n    <p>Key Features:</p>\r\n    <ul>\r\n        <li><strong>Spatial Audio:</strong> Enjoy an immersive 3D sound experience with dynamic head tracking for movies and music.</li>\r\n        <li><strong>Active Noise Cancellation:</strong> Block out the world with excellent noise cancellation technology, perfect for noisy environments.</li>\r\n        <li><strong>Build Quality:</strong> The AirPods Max features a sleek, premium design with memory foam ear cups and a stainless-steel frame.</li>\r\n        <li><strong>Battery Life:</strong> 20 hours of playback with both noise cancellation and spatial audio activated.</li>\r\n    </ul>\r\n    <p>For those who are looking for a luxurious audio experience with the full integration of Apple’s ecosystem, the AirPods Max offers unparalleled sound quality and comfort.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; 3. Bose QuietComfort 45 &#9733;</h2>\r\n    <p>If comfort and noise cancellation are your top priorities, the Bose QuietComfort 45 headphones are a top contender. Known for their superior comfort and quiet listening experience, the QC45 is perfect for those who need to concentrate or travel frequently.</p>\r\n    <p>Key Features:</p>\r\n    <ul>\r\n        <li><strong>Noise Cancellation:</strong> Bose’s acclaimed noise cancellation technology effectively blocks external sounds, ensuring a peaceful listening environment.</li>\r\n        <li><strong>Sound Quality:</strong> Balanced, clear audio that is perfect for both music and podcasts.</li>\r\n        <li><strong>Comfort:</strong> The lightweight and breathable ear cups ensure all-day comfort, even during extended listening sessions.</li>\r\n        <li><strong>Battery Life:</strong> Up to 24 hours of continuous playback on a single charge.</li>\r\n    </ul>\r\n    <p>The Bose QC45 is the go-to choice for travelers or anyone who wants to block out distractions while enjoying pristine audio quality and supreme comfort.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; 4. Sennheiser Momentum 4 Wireless &#9733;</h2>\r\n    <p>The Sennheiser Momentum 4 Wireless headphones offer a balanced and clear sound profile that audiophiles will love. With a sleek, modern design and advanced features, these headphones provide an excellent value for anyone who enjoys top-notch audio.</p>\r\n    <p>Key Features:</p>\r\n    <ul>\r\n        <li><strong>Sound Quality:</strong> The Momentum 4 Wireless boasts a deep, punchy bass, and clear, natural highs, making it ideal for a variety of music genres.</li>\r\n        <li><strong>Noise Cancellation:</strong> Advanced noise cancellation technology to provide a distraction-free listening experience.</li>\r\n        <li><strong>Comfort:</strong> Soft ear cups and an adjustable headband ensure a comfortable fit for long listening sessions.</li>\r\n        <li><strong>Battery Life:</strong> Up to 60 hours of playback on a full charge, making them perfect for long flights or road trips.</li>\r\n    </ul>\r\n    <p>For audiophiles looking for a combination of exceptional sound and noise cancellation, the Sennheiser Momentum 4 is an excellent choice.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; 5. Jabra Elite 85h &#9733;</h2>\r\n    <p>The Jabra Elite 85h headphones offer a great balance of sound quality, comfort, and durability. With smart features like active noise cancellation and customizable sound profiles, these headphones are perfect for people who are always on the go.</p>\r\n    <p>Key Features:</p>\r\n    <ul>\r\n        <li><strong>Sound Quality:</strong> Clear and detailed audio with customizable equalizer settings to tailor the sound to your preferences.</li>\r\n        <li><strong>Active Noise Cancellation:</strong> Offers customizable noise cancellation settings based on your environment.</li>\r\n        <li><strong>Durability:</strong> These headphones are water and dust-resistant, making them perfect for use during workouts or outdoor activities.</li>\r\n        <li><strong>Battery Life:</strong> Up to 36 hours of playback with noise cancellation on, or up to 41 hours without it.</li>\r\n    </ul>\r\n    <p>The Jabra Elite 85h headphones are a great option for anyone who needs durable, versatile headphones that offer excellent sound and performance in a variety of environments.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Choosing the right wireless headphones in 2025 depends on your needs, whether it\'s the best noise cancellation, superior sound quality, or incredible battery life. The headphones listed in this guide represent the top choices for a variety of uses, from travel and work to casual listening and serious audiophile experiences. Whether you go with Sony, Apple, Bose, Sennheiser, or Jabra, you can’t go wrong with any of these top picks.</p>\r\n    <p>Upgrade your listening experience with the best wireless headphones of 2025 and enjoy high-quality audio wherever you go!</p>\r\n</footer>', 'top-5-wireless-headphones-of-2025', 9, 'uploads/blogs/1741090013.jpg', '2025-03-04 02:40:22', '2025-03-05 00:31:22', 'Looking for the best wireless headphones in 2025? Check out our top 5 picks for superior sound quality, comfort, and cutting-edge features that make them stand out from the competition.'),
(5, 'Is the Latest iPhone Worth the Hype? A Full Review', '<header>\r\n    <h1>Is the Latest iPhone Worth the Hype? A Full Review</h1>\r\n    <p>The release of a new iPhone always generates excitement, and 2025 is no different. With enhanced features, a sleek design, and Apple\'s reputation for innovation, the latest iPhone has garnered a lot of attention. But is it really worth the hype? In this detailed review, we’ll break down the key aspects of the latest iPhone, including its performance, camera quality, battery life, design, and more, to help you make an informed decision.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; Design and Display &#9733;</h2>\r\n    <p>Apple’s design philosophy continues to impress with the latest iPhone. The new model retains its premium feel, but with subtle tweaks to improve both aesthetics and functionality.</p>\r\n    <p>Some key design features include:</p>\r\n    <ul>\r\n        <li><strong>Refined Build:</strong> The latest iPhone features a matte glass back with a polished stainless steel frame, offering a clean and modern look.</li>\r\n        <li><strong>Display:</strong> The Super Retina XDR OLED display has been upgraded to deliver brighter, more vibrant colors and better contrast, with a smoother refresh rate of 120Hz.</li>\r\n        <li><strong>Smaller Notch:</strong> The notch is slightly reduced, offering a more immersive display, although it’s still present, which some users may not find ideal.</li>\r\n    </ul>\r\n    <p>Overall, the design feels sleek, durable, and comfortable to hold, maintaining Apple’s premium status in the smartphone market.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Performance and Speed &#9733;</h2>\r\n    <p>When it comes to performance, the latest iPhone packs a serious punch. Powered by the newest A17 Bionic chip, it\'s faster and more energy-efficient than its predecessors, making multitasking, gaming, and demanding applications smoother than ever before.</p>\r\n    <p>Performance highlights:</p>\r\n    <ul>\r\n        <li><strong>Speed:</strong> The A17 Bionic chip is optimized for both efficiency and performance, allowing for faster app load times, better gaming experiences, and seamless multitasking.</li>\r\n        <li><strong>AI and Machine Learning:</strong> Apple\'s neural engine handles more advanced tasks like on-device processing for photos and videos, making for faster and more accurate results.</li>\r\n        <li><strong>Battery Efficiency:</strong> Thanks to the new chip, the phone is optimized for better battery life despite offering more powerful performance.</li>\r\n    </ul>\r\n    <p>Whether you’re gaming, working, or streaming, this iPhone handles it all with ease. The raw speed and power are definitely noticeable, making it a worthy upgrade for anyone who demands top-tier performance.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Camera Capabilities &#9733;</h2>\r\n    <p>Apple has always excelled in the smartphone camera department, and the latest iPhone continues to impress with its upgraded camera system. From enhanced night mode to improved video capabilities, the camera is one of the standout features of the 2025 model.</p>\r\n    <p>Camera features include:</p>\r\n    <ul>\r\n        <li><strong>ProRAW and ProRes:</strong> Apple has expanded its capabilities in the professional-grade photo and video editing space, allowing users to capture photos and videos in ProRAW and ProRes formats.</li>\r\n        <li><strong>Improved Low-Light Performance:</strong> Night mode has been significantly improved, offering more natural-looking shots even in challenging lighting conditions.</li>\r\n        <li><strong>Enhanced Zoom:</strong> The optical zoom has been upgraded to allow for higher-quality close-ups without the loss of detail, a crucial feature for those who frequently take zoomed-in shots.</li>\r\n    </ul>\r\n    <p>For photography enthusiasts, the latest iPhone offers incredible versatility, with a wide range of options for every situation—from casual snapshots to professional-level content creation.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Battery Life &#9733;</h2>\r\n    <p>Battery life has always been an important consideration for smartphone users, and Apple continues to make strides in improving it. With the more power-efficient A17 Bionic chip, the latest iPhone delivers impressive battery life despite its powerful performance.</p>\r\n    <p>Battery highlights include:</p>\r\n    <ul>\r\n        <li><strong>All-Day Battery Life:</strong> Apple claims that the latest iPhone offers up to 20 hours of video playback, making it suitable for heavy users throughout the day.</li>\r\n        <li><strong>Optimized Charging:</strong> New software updates continue to improve charging efficiency and extend battery health over time.</li>\r\n        <li><strong>Fast Charging:</strong> With a 20W fast charger, the iPhone can be charged to 50% in about 30 minutes.</li>\r\n    </ul>\r\n    <p>If battery life is one of your primary concerns, this iPhone will likely meet your expectations, offering enough power to get you through the day without any significant compromises.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Software and Features &#9733;</h2>\r\n    <p>With every new iPhone, Apple releases an updated version of iOS, and the latest model comes with the newest iOS 18. The software is more integrated with the hardware than ever, enhancing the user experience with new features and improvements.</p>\r\n    <p>Key software features include:</p>\r\n    <ul>\r\n        <li><strong>Focus Mode:</strong> Focus mode allows you to filter notifications based on your activities or location, helping you stay productive or unwind without distractions.</li>\r\n        <li><strong>App Privacy Enhancements:</strong> Apple continues to prioritize user privacy with features like App Privacy Reports, giving you more control over your personal data.</li>\r\n        <li><strong>Live Activities:</strong> A new feature that allows you to see real-time updates from apps like sports scores or food delivery status right on your lock screen.</li>\r\n    </ul>\r\n    <p>With each new iOS release, Apple continues to refine the user experience, and iOS 18 is no exception. It brings new features that enhance productivity, privacy, and entertainment on your device.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Pricing and Value &#9733;</h2>\r\n    <p>At a premium price point, the latest iPhone isn’t exactly affordable for everyone. However, considering the impressive upgrades across design, performance, camera capabilities, and battery life, it offers great value for those who rely on their phones for everyday tasks, entertainment, and professional use.</p>\r\n    <p>The pricing details are as follows:</p>\r\n    <ul>\r\n        <li><strong>Base Model:</strong> Starts at $999 for the entry-level model with 128GB of storage.</li>\r\n        <li><strong>Pro Models:</strong> The iPhone Pro models start at $1,199 and come with additional camera features, a higher-quality display, and more storage options.</li>\r\n    </ul>\r\n    <p>If you’re looking for a top-tier smartphone with premium features, this iPhone justifies its price. However, for those on a budget, it’s worth considering older models like the iPhone 14 or 13, which still offer great value.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>So, is the latest iPhone worth the hype? If you value cutting-edge technology, exceptional camera quality, and smooth performance, then absolutely. With its powerful A17 Bionic chip, improved design, and enhanced software features, it delivers a high-end experience that few competitors can match.</p>\r\n    <p>However, if you’re not overly invested in the latest features or your current iPhone still meets your needs, it might not be essential to upgrade right away. That said, for those who want the best of the best, the latest iPhone is definitely worth considering in 2025.</p>\r\n</footer>', 'is-the-latest-iphone-worth-the-hype-a-full-review', 9, 'uploads/blogs/1741090033.jpg', '2025-03-04 04:57:51', '2025-03-05 00:29:37', 'The new iPhone always generates excitement, but is it really worth upgrading? In this blog post, we review the latest iPhone model, analyzing its new features, performance, camera quality, and value for money.'),
(6, 'Best Fitness Trackers for 2025: What to Buy and Why', '<header>\r\n    <h1>Best Fitness Trackers for 2025: What to Buy and Why</h1>\r\n    <p>Fitness trackers have become an essential tool for anyone looking to monitor their health, track workouts, and improve their overall well-being. With advancements in technology, 2025 brings even more powerful options that offer a mix of stylish designs, smart features, and accurate data. Whether you\'re a beginner or a fitness enthusiast, this guide will help you find the perfect fitness tracker for your needs.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; Why Choose a Fitness Tracker in 2025? &#9733;</h2>\r\n    <p>Fitness trackers are no longer just about counting steps. In 2025, these wearables come packed with features such as heart rate monitoring, GPS tracking, sleep analysis, and even advanced health metrics like blood oxygen levels, ECG monitoring, and stress tracking. They’ve evolved into comprehensive tools that provide a deeper understanding of your health and fitness progress.</p>\r\n    <p>Here’s why you should consider investing in a fitness tracker this year:</p>\r\n    <ul>\r\n        <li><strong>Health Monitoring:</strong> Fitness trackers now offer more than just basic activity tracking. Features like heart rate variability, blood oxygen saturation, and even ECG readings can help detect early signs of health issues.</li>\r\n        <li><strong>Motivation & Accountability:</strong> Seeing your progress in real-time and having your data easily accessible helps keep you motivated and focused on your fitness goals.</li>\r\n        <li><strong>Integration with Apps:</strong> Many fitness trackers sync with apps that help track calories, meal plans, and workouts. This makes it easier to stay on top of your health goals.</li>\r\n    </ul>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Top Fitness Trackers for 2025 &#9733;</h2>\r\n    <p>Now that you know why fitness trackers are essential in 2025, here’s a list of the best options available:</p>\r\n\r\n    <h3>1. Garmin Venu 3</h3>\r\n    <p>The <strong>Garmin Venu 3</strong> is an all-around performer with a high-resolution AMOLED display, built-in GPS, and advanced health tracking features. It tracks everything from sleep and stress levels to your workouts and heart rate variability.</p>\r\n    <p>Why buy it:</p>\r\n    <ul>\r\n        <li>Long-lasting battery life (up to 6 days)</li>\r\n        <li>Advanced health features including body battery, heart rate, and pulse ox tracking</li>\r\n        <li>Multiple sport modes for athletes</li>\r\n    </ul>\r\n    <p>This tracker is perfect for fitness enthusiasts who want a balance of advanced features and everyday usability.</p>\r\n\r\n    <h3>2. Fitbit Charge 6</h3>\r\n    <p>Fitbit has been a leader in the fitness tracker space, and the <strong>Fitbit Charge 6</strong> continues that legacy with a sleeker design and more precise sensors. It offers all the essential tracking features, including heart rate, sleep stages, and active minutes, along with a built-in GPS for outdoor activities.</p>\r\n    <p>Why buy it:</p>\r\n    <ul>\r\n        <li>Accurate heart rate and sleep tracking</li>\r\n        <li>Smaller, more comfortable design</li>\r\n        <li>Affordable price point compared to other premium trackers</li>\r\n    </ul>\r\n    <p>The Fitbit Charge 6 is ideal for those who want a reliable, no-fuss tracker with a sleek design.</p>\r\n\r\n    <h3>3. Apple Watch Series 9</h3>\r\n    <p>While primarily a smartwatch, the <strong>Apple Watch Series 9</strong> excels in fitness tracking thanks to its advanced sensors and integration with Apple’s Fitness+ app. It offers GPS, heart rate monitoring, ECG, and even a blood oxygen sensor. It also tracks your activity levels and provides personalized workout suggestions.</p>\r\n    <p>Why buy it:</p>\r\n    <ul>\r\n        <li>Advanced health features like ECG and blood oxygen level monitoring</li>\r\n        <li>Seamless integration with iPhone and other Apple devices</li>\r\n        <li>Rich fitness ecosystem with Apple Fitness+</li>\r\n    </ul>\r\n    <p>The Apple Watch Series 9 is best for iPhone users who want a fitness tracker that also serves as a smart device for everyday use.</p>\r\n\r\n    <h3>4. Whoop Strap 4.0</h3>\r\n    <p>If you\'re an athlete looking for detailed performance insights, the <strong>Whoop Strap 4.0</strong> is a game-changer. This tracker is focused on recovery and performance monitoring, providing data on your strain, recovery, and sleep quality. It also offers a unique membership model for premium features and insights.</p>\r\n    <p>Why buy it:</p>\r\n    <ul>\r\n        <li>In-depth recovery and performance data</li>\r\n        <li>Lightweight, unobtrusive design</li>\r\n        <li>Subscription model provides access to a wealth of data and insights</li>\r\n    </ul>\r\n    <p>Whoop is ideal for serious athletes or anyone interested in improving their fitness with an emphasis on recovery.</p>\r\n\r\n    <h3>5. Oura Ring Gen 3</h3>\r\n    <p>The <strong>Oura Ring Gen 3</strong> is a sleek, unobtrusive fitness tracker that’s worn on your finger rather than your wrist. It tracks sleep, activity, heart rate, and body temperature while offering insights into your overall well-being. The Oura app is known for its clear and actionable feedback.</p>\r\n    <p>Why buy it:</p>\r\n    <ul>\r\n        <li>Unique ring design for those who dislike wearing wrist-based trackers</li>\r\n        <li>Advanced sleep tracking and recovery insights</li>\r\n        <li>Long battery life (up to 7 days)</li>\r\n    </ul>\r\n    <p>The Oura Ring is perfect for those who want a minimalist tracker with a focus on sleep and recovery.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; How to Choose the Right Fitness Tracker for You &#9733;</h2>\r\n    <p>Choosing the best fitness tracker in 2025 depends on your individual needs and goals. Here’s how to make an informed decision:</p>\r\n\r\n    <h3>1. Determine Your Fitness Goals</h3>\r\n    <p>Are you training for a marathon, looking to lose weight, or simply interested in improving your health? Knowing your goals will help you prioritize features like GPS, heart rate monitoring, or sleep tracking.</p>\r\n\r\n    <h3>2. Consider Battery Life</h3>\r\n    <p>If you’re always on the go, long battery life is crucial. Some trackers last up to 7 days on a single charge, while others may require more frequent charging, especially if you use advanced features like GPS tracking.</p>\r\n\r\n    <h3>3. Look for Design and Comfort</h3>\r\n    <p>Comfort matters, especially if you plan to wear your tracker all day. Consider the size, weight, and design of the tracker. Some trackers are designed to be worn 24/7, while others are meant for specific workout activities.</p>\r\n\r\n    <h3>4. Budget Considerations</h3>\r\n    <p>Fitness trackers vary widely in price, from affordable models to premium options. Determine your budget and look for a tracker that offers the best value for the features you need.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Fitness trackers in 2025 offer a range of powerful features that can help you achieve your fitness goals. Whether you’re looking for a sleek design, advanced health monitoring, or a fitness-focused experience, there’s a tracker out there for you. Choose wisely based on your needs, preferences, and budget, and start your fitness journey with the right wearable today!</p>\r\n</footer>', 'best-fitness-trackers-for-2025-what-to-buy-and-why', 9, 'uploads/blogs/1741090056.jpg', '2025-03-04 05:59:04', '2025-03-05 00:28:23', 'Discover the top fitness trackers for 2025. From advanced health metrics to sleek designs, this guide helps you choose the perfect wearable for your fitness journey this year'),
(7, 'How to Choose the Best Laptop for Your Needs in 2025', '<header>\r\n    <h1>How to Choose the Best Laptop for Your Needs in 2025</h1>\r\n    <p>With so many laptops on the market in 2025, it can be overwhelming to pick the right one for your needs. Whether you\'re a student, a professional, or a gamer, finding the ideal laptop involves understanding your specific requirements and knowing what features to prioritize. This guide will break down the key factors you need to consider to choose the best laptop that fits your lifestyle.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; Understand Your Primary Use Case &#9733;</h2>\r\n    <p>The first step in choosing the best laptop is understanding your primary use case. What will you use the laptop for most? This will help you determine which features and specifications are most important to you. Here are some common use cases:</p>\r\n    <ul>\r\n        <li><strong>General Use:</strong> For browsing the web, streaming movies, and handling day-to-day tasks like document editing, you won’t need top-tier specs. A budget-friendly laptop with a good balance of performance and battery life will suffice.</li>\r\n        <li><strong>Professional Work:</strong> If you use resource-intensive software for tasks like video editing, 3D modeling, or programming, you’ll need a laptop with a more powerful processor, a higher amount of RAM, and a dedicated graphics card.</li>\r\n        <li><strong>Gaming:</strong> For gaming, you’ll need a laptop with a powerful graphics card, a high refresh rate display, and ample storage for large game files.</li>\r\n        <li><strong>Portability:</strong> If you’re a frequent traveler or student, lightweight and slim designs with long battery life will be more important than raw power.</li>\r\n    </ul>\r\n    <p>Identifying your needs early on will guide your laptop selection process and ensure you don’t overspend on unnecessary features.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Key Specifications to Look For &#9733;</h2>\r\n    <p>Once you\'ve defined your primary use case, it’s important to consider the key specifications that will impact your laptop\'s performance and functionality. Here’s what to look for:</p>\r\n\r\n    <h3>1. Processor (CPU)</h3>\r\n    <p>The processor is the heart of your laptop. In 2025, the latest Intel Core i5 and i7 chips, as well as AMD Ryzen 5 and 7 processors, provide solid performance for most tasks. However, for heavy workloads, look for high-performance models such as Intel Core i9 or AMD Ryzen 9.</p>\r\n\r\n    <h3>2. RAM (Memory)</h3>\r\n    <p>RAM determines how many tasks your laptop can handle simultaneously. For general use, 8GB of RAM should suffice. However, for gaming, video editing, or running virtual machines, go for 16GB or more.</p>\r\n\r\n    <h3>3. Storage</h3>\r\n    <p>Storage affects your laptop\'s speed and how much data you can store. SSDs (Solid State Drives) are faster and more reliable than traditional HDDs. A 512GB SSD is ideal for most users, but if you work with large files, consider upgrading to 1TB or more.</p>\r\n\r\n    <h3>4. Graphics Card (GPU)</h3>\r\n    <p>If you’re into gaming, video editing, or graphic design, a dedicated GPU is crucial. Nvidia GeForce GTX or RTX and AMD Radeon RX series offer solid graphics performance. For everyday use, integrated graphics like Intel Iris or AMD Vega are sufficient.</p>\r\n\r\n    <h3>5. Display</h3>\r\n    <p>The display quality can greatly impact your laptop experience. Look for at least a Full HD (1920x1080) display. For creative work, 4K displays offer superior color accuracy and clarity. Additionally, consider a high refresh rate (120Hz or higher) for smoother visuals, especially for gaming.</p>\r\n\r\n    <h3>6. Battery Life</h3>\r\n    <p>Battery life is crucial for portability. For students or professionals who travel often, aim for laptops that offer at least 8-10 hours of battery life. Ultrabooks and laptops with energy-efficient processors tend to have the best battery life.</p>\r\n\r\n    <h3>7. Operating System (OS)</h3>\r\n    <p>In 2025, the main operating systems you\'ll encounter are:</p>\r\n    <ul>\r\n        <li><strong>Windows 11:</strong> Ideal for general productivity, gaming, and professional tasks.</li>\r\n        <li><strong>macOS:</strong> Best for creatives, designers, and those already within the Apple ecosystem.</li>\r\n        <li><strong>Chrome OS:</strong> Great for light tasks like web browsing, emails, and document editing, often found in Chromebooks.</li>\r\n    </ul>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Consider Form Factor and Design &#9733;</h2>\r\n    <p>The design and form factor of your laptop play an important role in your experience. Depending on your needs, you’ll want to consider the following:</p>\r\n    <ul>\r\n        <li><strong>Traditional Laptop:</strong> These are perfect for those who need power and versatility. Typically, they feature larger screens and more ports.</li>\r\n        <li><strong>Ultrabooks:</strong> Slim, lightweight, and often have better battery life. They’re ideal for portability but may sacrifice some performance for size.</li>\r\n        <li><strong>2-in-1 Laptops:</strong> These can be used as both laptops and tablets, making them ideal for users who need versatility for drawing or note-taking.</li>\r\n        <li><strong>Gaming Laptops:</strong> These feature powerful CPUs, GPUs, and high-refresh-rate displays, but are typically larger and heavier due to their powerful hardware.</li>\r\n    </ul>\r\n    <p>Also, consider the build quality. Aluminum or magnesium alloy builds are more durable and often lighter than plastic options.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Brand Reputation and Support &#9733;</h2>\r\n    <p>Brand reputation matters when purchasing a laptop. Renowned brands like Dell, Apple, Lenovo, HP, and ASUS generally offer reliable products with strong customer support. Check reviews and customer feedback for insights on build quality, after-sales service, and overall reliability.</p>\r\n    <p>Also, ensure that the brand offers a good warranty and easy access to technical support if needed.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Price and Budget &#9733;</h2>\r\n    <p>In 2025, laptop prices can vary widely depending on the specs and features you require. Setting a budget will help you narrow down your options. Here’s a rough guide to pricing:</p>\r\n    <ul>\r\n        <li><strong>Budget Laptops:</strong> Starting at $300-$600, these are perfect for basic tasks like browsing the web and checking emails.</li>\r\n        <li><strong>Mid-Range Laptops:</strong> Ranging from $600-$1,200, these offer a good balance of performance for everyday tasks, moderate gaming, and productivity.</li>\r\n        <li><strong>Premium Laptops:</strong> Over $1,200, these laptops offer cutting-edge features like high-end processors, high-res displays, and robust build quality.</li>\r\n        <li><strong>Gaming Laptops:</strong> Expect to pay $1,200-$2,000 or more for a gaming laptop with the latest GPUs and high refresh rate displays.</li>\r\n    </ul>\r\n    <p>It’s essential to prioritize the specs that matter most to you while staying within your budget.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Choosing the right laptop in 2025 comes down to understanding your needs, considering key specifications, and finding the perfect balance between performance and price. Whether you’re a student, professional, gamer, or casual user, there’s a laptop that fits your needs. By following this guide, you’ll be well on your way to selecting the best device for your lifestyle.</p>\r\n</footer>', 'how-to-choose-the-best-laptop-for-your-needs-in-2025', 8, 'uploads/blogs/1741090278.jpg', '2025-03-04 06:41:18', '2025-03-05 00:26:59', 'Finding the perfect laptop in 2025 can be tricky. This guide will help you navigate through the latest specs and features to choose the ideal device for your personal or professional needs.'),
(8, 'Ultimate Guide to Buying the Right Smart Home Devices', '<header>\r\n    <h1>Ultimate Guide to Buying the Right Smart Home Devices</h1>\r\n    <p>Smart home devices can make your life more convenient, secure, and energy-efficient. But with so many options available, it can be challenging to figure out where to start. This guide will walk you through everything you need to know to choose the right smart home devices for your needs. From security systems to smart lighting, let’s explore the best options for creating a fully connected home.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; What is a Smart Home? &#9733;</h2>\r\n    <p>A <strong>smart home</strong> is a house that uses internet-connected devices to automate and control systems like lighting, heating, security, and more. These devices allow homeowners to control their home’s functions remotely, often through a smartphone app or voice commands, making life more efficient and streamlined.</p>\r\n    <p>Some of the main advantages of a smart home include:</p>\r\n    <ul>\r\n        <li><strong>Convenience:</strong> Control all your home systems from anywhere with your smartphone.</li>\r\n        <li><strong>Energy Efficiency:</strong> Automate tasks to reduce waste, like adjusting thermostats or turning off lights when not needed.</li>\r\n        <li><strong>Security:</strong> Monitor and secure your home with smart security devices such as cameras, doorbells, and sensors.</li>\r\n        <li><strong>Customization:</strong> Create routines that make your home smarter, such as setting lighting schedules or having music play automatically when you arrive home.</li>\r\n    </ul>\r\n    <p>Now that you understand what a smart home is, let\'s dive into the must-have devices for a truly connected experience.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Smart Speakers & Voice Assistants &#9733;</h2>\r\n    <p>The <strong>smart speaker</strong> is the backbone of many smart homes. These devices let you control other smart home products through voice commands and help manage daily tasks like playing music, setting reminders, or asking for weather updates.</p>\r\n    <p>Top options include:</p>\r\n    <ul>\r\n        <li><strong>Amazon Echo:</strong> Integrates with Alexa for easy voice control and supports a wide range of smart home devices.</li>\r\n        <li><strong>Google Nest Audio:</strong> A great option for users who prefer Google Assistant for voice control and integration with Google services.</li>\r\n        <li><strong>Apple HomePod:</strong> Best suited for users within the Apple ecosystem, it integrates seamlessly with other Apple devices.</li>\r\n    </ul>\r\n    <p>Choose a smart speaker based on your preferred voice assistant and the devices it supports in your home.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Smart Lighting &#9733;</h2>\r\n    <p><strong>Smart lighting</strong> allows you to control the brightness, color, and schedule of your lights through your smartphone, voice assistant, or automation. It can improve the ambiance of your home and help save energy by scheduling lights to turn off when they’re not in use.</p>\r\n    <p>Popular smart lighting options include:</p>\r\n    <ul>\r\n        <li><strong>Philips Hue:</strong> Offers a wide range of smart bulbs and light strips that can be customized in terms of color and brightness.</li>\r\n        <li><strong>LIFX:</strong> Known for easy setup and vibrant colors, LIFX bulbs don’t require a hub.</li>\r\n        <li><strong>Amazon Echo Flex:</strong> A compact, voice-controlled light that plugs directly into a wall outlet.</li>\r\n    </ul>\r\n    <p>Smart lighting is a simple way to add convenience and energy savings to your home while enhancing its aesthetic.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Smart Thermostats &#9733;</h2>\r\n    <p><strong>Smart thermostats</strong> allow you to control the temperature of your home remotely, learn your temperature preferences, and adjust the climate for efficiency. This can lead to energy savings by optimizing heating and cooling systems based on your schedule.</p>\r\n    <p>Popular smart thermostats include:</p>\r\n    <ul>\r\n        <li><strong>Nest Learning Thermostat:</strong> Automatically adjusts your home’s temperature based on your habits and preferences, helping save on energy bills.</li>\r\n        <li><strong>Ecobee SmartThermostat:</strong> Features voice control, a built-in Alexa assistant, and sensors for improved temperature control throughout your home.</li>\r\n        <li><strong>Honeywell Home T9:</strong> Offers remote sensors for better room-by-room temperature control.</li>\r\n    </ul>\r\n    <p>A smart thermostat is a great addition to any home, especially for those looking to cut down on energy consumption.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Smart Security &#9733;</h2>\r\n    <p>Keeping your home safe is a top priority, and <strong>smart security devices</strong> provide peace of mind with features like remote monitoring, motion detection, and real-time alerts. Some essential smart security devices include:</p>\r\n    <ul>\r\n        <li><strong>Smart Doorbell:</strong> Devices like the <strong>Ring Video Doorbell</strong> allow you to see and speak to visitors through your phone, even when you’re not home.</li>\r\n        <li><strong>Smart Cameras:</strong> Options like the <strong>Arlo Pro</strong> or <strong>Google Nest Cam</strong> allow you to monitor your home with live video and receive motion alerts.</li>\r\n        <li><strong>Smart Locks:</strong> Devices like the <strong>August Smart Lock</strong> or <strong>Schlage Encode</strong> let you lock or unlock your door remotely and provide keyless entry for enhanced security.</li>\r\n    </ul>\r\n    <p>Smart security devices help ensure that you’re always in control of your home’s safety, whether you\'re at home or away.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Smart Plugs &#9733;</h2>\r\n    <p><strong>Smart plugs</strong> allow you to control non-smart appliances like lamps, fans, or coffee makers through your smartphone. With smart plugs, you can schedule when your devices turn on or off, helping you save energy and automate your daily routine.</p>\r\n    <p>Top smart plug options include:</p>\r\n    <ul>\r\n        <li><strong>TP-Link Kasa Smart Plug:</strong> A reliable and affordable option for controlling household appliances remotely.</li>\r\n        <li><strong>Wemo Mini Smart Plug:</strong> Works well with Alexa, Google Assistant, and Apple HomeKit for voice control.</li>\r\n        <li><strong>Amazon Smart Plug:</strong> Seamlessly integrates with Alexa devices for easy control.</li>\r\n    </ul>\r\n    <p>Smart plugs are an affordable way to add convenience and control to your non-smart devices, making them an easy entry point into smart home technology.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Smart Home Hubs &#9733;</h2>\r\n    <p>If you have a wide range of smart devices, a <strong>smart home hub</strong> can help connect everything into one cohesive system. These hubs allow all your devices to work together, streamlining automation and control.</p>\r\n    <p>Top smart hubs include:</p>\r\n    <ul>\r\n        <li><strong>Amazon Echo Show:</strong> Combines a smart speaker with a display and integrates with Alexa-compatible devices.</li>\r\n        <li><strong>Samsung SmartThings Hub:</strong> Works with a variety of devices and is compatible with Zigbee, Z-Wave, and other protocols.</li>\r\n        <li><strong>Apple HomePod Mini:</strong> Great for users in the Apple ecosystem, connecting with Apple HomeKit-compatible devices.</li>\r\n    </ul>\r\n    <p>A smart hub can act as the central control point for your smart home, ensuring seamless integration across all your devices.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Smart home devices can significantly enhance your lifestyle by making your home more convenient, efficient, and secure. When choosing smart home products, it’s important to consider your needs, budget, and the ecosystem you prefer (Amazon Alexa, Google Assistant, or Apple HomeKit). With the right devices, you can create a connected home that makes everyday tasks easier and more enjoyable. Happy smart shopping!</p>\r\n</footer>', 'ultimate-guide-to-buying-the-right-smart-home-devices', 8, 'uploads/blogs/1741090350.jpg', '2025-03-04 06:42:30', '2025-03-05 00:25:38', 'Transform your home into a smart hub with the right devices. This guide will help you choose the best smart home technology to enhance convenience, security, and efficiency.'),
(9, 'Essential Gear for Every Adventure Traveler', '<header>\r\n    <h1>Essential Gear for Every Adventure Traveler</h1>\r\n    <p>Whether you\'re hiking through rugged terrains, embarking on a mountain trek, or exploring remote locations, having the right gear can make all the difference in your adventure. In this guide, we’ll cover the essential equipment that every adventure traveler should pack to ensure safety, comfort, and convenience on their journey.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; Multi-Tool or Swiss Army Knife &#9733;</h2>\r\n    <p>Adventure travelers often find themselves in unpredictable situations, and having a reliable <strong>multi-tool or Swiss Army knife</strong> can be a lifesaver. These compact tools typically include various blades, screwdrivers, pliers, and even scissors, making them perfect for a variety of tasks—from fixing gear to preparing food.</p>\r\n    <p>Look for a tool that’s lightweight yet durable, and choose one with a range of functionalities suited to your specific adventure. Some of the most popular multi-tools include:</p>\r\n    <ul>\r\n        <li>Leatherman Wave Plus: Known for its strength and versatility.</li>\r\n        <li>Victorinox Swiss Army Knife: Compact and reliable with a variety of tools.</li>\r\n        <li>Gerber Suspension: Great for outdoor use with an affordable price tag.</li>\r\n    </ul>\r\n    <p>This gear is a must-have for anyone planning an outdoor adventure!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; High-Quality Backpack &#9733;</h2>\r\n    <p>Having a <strong>high-quality backpack</strong> is key to carrying all your adventure essentials comfortably. Whether you’re trekking for a day or planning an extended trip, a good backpack should distribute weight evenly, keep your belongings organized, and offer quick access to your gear.</p>\r\n    <p>When choosing a backpack, consider these factors:</p>\r\n    <ul>\r\n        <li><strong>Capacity:</strong> Choose a size based on the length of your trip (20-30 liters for day hikes, 50+ liters for multi-day adventures).</li>\r\n        <li><strong>Comfort:</strong> Look for padded straps, adjustable waistbands, and breathable back panels to ensure comfort during long hauls.</li>\r\n        <li><strong>Durability:</strong> Opt for waterproof or water-resistant materials to protect your gear from the elements.</li>\r\n    </ul>\r\n    <p>Top recommended backpacks for adventure travel include:</p>\r\n    <ul>\r\n        <li>Osprey Aether AG: Great for multi-day treks with excellent comfort and organization.</li>\r\n        <li>Deuter Aircontact Lite: Known for durability and versatility.</li>\r\n        <li>Gregory Baltoro: Offers advanced ventilation and optimal carrying comfort.</li>\r\n    </ul>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Portable Water Filter &#9733;</h2>\r\n    <p>Staying hydrated is crucial, especially on long hikes or remote adventures. A <strong>portable water filter</strong> allows you to purify water from natural sources, ensuring you always have access to clean drinking water.</p>\r\n    <p>Look for filters that are lightweight, easy to use, and effective at removing bacteria and protozoa. Some of the best portable water filters include:</p>\r\n    <ul>\r\n        <li><strong>LifeStraw Personal Water Filter:</strong> Compact, affordable, and highly effective for backpacking.</li>\r\n        <li><strong>Sawyer MINI Water Filter:</strong> Lightweight and easy to use with a long lifespan.</li>\r\n        <li><strong>Katadyn BeFree:</strong> A fast and reliable option for both backcountry and travel use.</li>\r\n    </ul>\r\n    <p>Having a portable water filter can save you money and reduce your reliance on bottled water while traveling in remote areas.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Durable Footwear &#9733;</h2>\r\n    <p>Comfortable and durable footwear is essential for adventure travelers. Whether you\'re hiking through forests, climbing rocky mountains, or crossing streams, a reliable pair of <strong>durable shoes or boots</strong> will keep your feet protected and supported.</p>\r\n    <p>When selecting adventure footwear, keep these tips in mind:</p>\r\n    <ul>\r\n        <li><strong>Fit:</strong> Ensure your shoes or boots fit well to prevent blisters and discomfort.</li>\r\n        <li><strong>Waterproofing:</strong> Look for waterproof shoes if you’ll be trekking in wet conditions.</li>\r\n        <li><strong>Traction:</strong> The sole should provide good grip for rocky or uneven terrain.</li>\r\n    </ul>\r\n    <p>Top choices include:</p>\r\n    <ul>\r\n        <li>Salomon X Ultra 3 GTX: Lightweight and perfect for technical hiking.</li>\r\n        <li>Merrell Moab 2 Waterproof: Known for comfort and durability on a variety of trails.</li>\r\n        <li>Columbia Newton Ridge Plus: Excellent for day hikes and weekend adventures.</li>\r\n    </ul>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Lightweight Tent &#9733;</h2>\r\n    <p>If you’re planning on camping during your adventure, a <strong>lightweight tent</strong> is a must. Look for one that is easy to set up, weather-resistant, and light enough to carry on long treks.</p>\r\n    <p>Key factors to consider when choosing a tent include:</p>\r\n    <ul>\r\n        <li><strong>Weather Resistance:</strong> Ensure the tent is built to withstand rain and wind, with a waterproof floor and rain fly.</li>\r\n        <li><strong>Weight:</strong> A lightweight tent will make your backpacking experience much easier.</li>\r\n        <li><strong>Space:</strong> Consider how much room you’ll need for sleeping and storing gear.</li>\r\n    </ul>\r\n    <p>Popular options include:</p>\r\n    <ul>\r\n        <li>Big Agnes Copper Spur HV UL2: Ultra-light and highly durable.</li>\r\n        <li>MSR Hubba Hubba NX: Great for both solo and two-person trips.</li>\r\n        <li>REI Co-op Half Dome 2 Plus: Affordable and spacious for two people.</li>\r\n    </ul>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; GPS Device or Map &#9733;</h2>\r\n    <p>For remote adventures, a <strong>GPS device or map</strong> is essential to help you navigate the terrain. Even if you’re familiar with your destination, having a backup navigation tool can be invaluable in case of unexpected detours or poor visibility.</p>\r\n    <p>Popular options for GPS devices include:</p>\r\n    <ul>\r\n        <li>Garmin InReach Mini: Small, lightweight, and allows you to send messages and track your route.</li>\r\n        <li>Garmin Montana 700i: A reliable option with satellite communication and mapping capabilities.</li>\r\n        <li>Delorme inReach Explorer+: Offers two-way messaging and GPS tracking, even in remote areas.</li>\r\n    </ul>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Having the right gear is crucial for a successful adventure. Whether you’re trekking across mountains, exploring remote forests, or camping under the stars, these essential items will help ensure you stay safe, comfortable, and prepared for whatever challenges lie ahead. Invest in high-quality gear that suits your specific needs and make your adventure travel experience unforgettable!</p>\r\n</footer>', 'essential-gear-for-every-adventure-traveler', 8, 'uploads/blogs/1741090457.jpg', '2025-03-04 06:44:17', '2025-03-05 00:24:18', 'Planning your next adventure? Don\'t leave home without these essential travel gear items. From backpacks to portable chargers, we’ve compiled the ultimate shopping list for all your travel needs.');
INSERT INTO `posts` (`id`, `title`, `content`, `slug`, `category_id`, `image`, `created_at`, `updated_at`, `medium_description`) VALUES
(10, 'The Best Deals for Spring: Up to 50% Off on Clothing', '<header>\r\n    <h1>The Best Deals for Spring: Up to 50% Off on Clothing</h1>\r\n    <p>Spring is the perfect time to refresh your wardrobe, and there’s no better way to do that than by taking advantage of the amazing clothing deals available right now! With discounts of up to 50%, you can update your closet with the latest trends without breaking the bank. Read on to discover how to snag the best spring clothing deals and make the most of this season’s sales.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; Why Spring is the Perfect Time for a Wardrobe Refresh &#9733;</h2>\r\n    <p>Spring brings warmer weather, blooming flowers, and, of course, new fashion trends! It’s the ideal time to swap out your winter wardrobe for lighter fabrics, fresh colors, and breezy styles. Here’s why you should take advantage of these discounts:</p>\r\n    <ul>\r\n        <li><strong>New Arrivals:</strong> Spring collections are filled with bright colors, floral prints, and lightweight fabrics that are perfect for the season.</li>\r\n        <li><strong>Transitional Pieces:</strong> The discounts apply to versatile pieces that can take you from cool spring days to the warmer summer months.</li>\r\n        <li><strong>Budget-Friendly Shopping:</strong> With up to 50% off, you can shop for high-quality clothing without worrying about the cost.</li>\r\n    </ul>\r\n    <p>Now is the perfect time to treat yourself to new items and revitalize your wardrobe for the season ahead!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Top Spring Fashion Trends to Look For &#9733;</h2>\r\n    <p>While the discounts are tempting, it’s also important to know what’s trending this spring. Here are some of the top spring fashion trends to look for when shopping:</p>\r\n    <ul>\r\n        <li><strong>Floral Prints:</strong> Spring and flowers go hand in hand, and floral prints are everywhere this season. From dresses to blouses, floral patterns will add a fresh touch to your wardrobe.</li>\r\n        <li><strong>Pastels and Bright Colors:</strong> Soft pastels like lavender, mint, and blush are popular, as are bold, eye-catching colors like orange, cobalt blue, and yellow.</li>\r\n        <li><strong>Lightweight Fabrics:</strong> Fabrics like cotton, linen, and chiffon will keep you cool and comfortable during warmer weather.</li>\r\n        <li><strong>Maxi Dresses and Skirts:</strong> Flowing maxi dresses and skirts are perfect for a laid-back spring look. They can be dressed up or down depending on the occasion.</li>\r\n        <li><strong>Sustainable Fashion:</strong> Many retailers are now offering eco-friendly clothing options made from organic fabrics or recycled materials.</li>\r\n    </ul>\r\n    <p>These spring trends are perfect for updating your wardrobe, and with up to 50% off, you can get all these trendy pieces for less!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; How to Maximize Your Savings &#9733;</h2>\r\n    <p>To ensure you’re getting the best possible deal, follow these tips when shopping for spring clothing:</p>\r\n    <ul>\r\n        <li><strong>Shop Early:</strong> Spring sales often have limited stock, so shopping early ensures you get the best selection of sizes and styles.</li>\r\n        <li><strong>Check for Extra Discounts:</strong> Many stores offer additional discounts for new customers or first-time shoppers. Look for coupon codes or sign-up promotions.</li>\r\n        <li><strong>Use Price Comparison Tools:</strong> Use apps or websites to compare prices across different retailers to ensure you\'re getting the lowest price on your items.</li>\r\n        <li><strong>Sign Up for Newsletters:</strong> Many retailers send exclusive deals to their email subscribers. Signing up for newsletters will keep you in the loop about upcoming sales and discounts.</li>\r\n    </ul>\r\n    <p>By being strategic about your shopping, you can maximize your savings and get the most bang for your buck during these spring sales!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Best Stores for Spring Clothing Deals &#9733;</h2>\r\n    <p>If you’re looking for the best spring clothing deals, here are some top retailers that offer up to 50% off on their spring collections:</p>\r\n    <ul>\r\n        <li><strong>H&M:</strong> Known for offering affordable, stylish clothing, H&M has great spring deals on dresses, tops, and accessories.</li>\r\n        <li><strong>Zara:</strong> If you’re after trendy, high-fashion looks, Zara offers significant discounts on spring arrivals, especially on their dresses and outerwear.</li>\r\n        <li><strong>Uniqlo:</strong> Offering a wide selection of casual and comfortable clothing, Uniqlo is perfect for building a spring wardrobe on a budget.</li>\r\n        <li><strong>ASOS:</strong> ASOS frequently runs major sales with up to 50% off on clothing, including trendy spring pieces for men and women.</li>\r\n        <li><strong>Nordstrom Rack:</strong> Known for offering discounts on high-end fashion, Nordstrom Rack is a great place to find discounted spring clothing from premium brands.</li>\r\n    </ul>\r\n    <p>These retailers offer fantastic spring clothing at prices that won’t break the bank. Check out their current sales and grab your favorite pieces before they’re gone!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Don’t Forget Accessories and Shoes! &#9733;</h2>\r\n    <p>When shopping for your spring wardrobe, don\'t forget about accessories and shoes. Many retailers offer discounts on these items too, and they can complete your look:</p>\r\n    <ul>\r\n        <li><strong>Sunglasses:</strong> A stylish pair of sunglasses is a must-have for sunny spring days.</li>\r\n        <li><strong>Scarves and Hats:</strong> Lightweight scarves and trendy hats add both style and practicality to your spring outfits.</li>\r\n        <li><strong>Sandals and Sneakers:</strong> Comfortable and stylish footwear options like sandals, espadrilles, and sneakers are essential for the warmer months.</li>\r\n    </ul>\r\n    <p>Pair your new clothing with the right accessories and shoes to make the most out of your spring wardrobe!</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Spring is the perfect time to update your wardrobe, and with discounts of up to 50%, there’s never been a better opportunity to shop for stylish clothing. Whether you\'re updating your basics, exploring new trends, or investing in a few key pieces, these spring sales will help you get the best value for your money. Don’t miss out—start shopping now and enjoy your refreshed spring wardrobe!</p>\r\n</footer>', 'the-best-deals-for-spring-up-to-50-off-on-clothing', 10, 'uploads/blogs/1741151149.jpg', '2025-03-04 23:35:49', '2025-03-05 00:23:18', 'Spring is the perfect time to refresh your wardrobe, and we’ve got the best sales for you! From trendy summer dresses to comfortable activewear, here are the top clothing discounts you shouldn’t miss.'),
(11, 'How to Save Big During Black Friday: Top Tips and Tricks', '<header>\r\n    <h1>How to Save Big During Black Friday: Top Tips and Tricks</h1>\r\n    <p>Black Friday is the perfect opportunity to score massive savings on everything from electronics to fashion. But with so many deals, it’s easy to feel overwhelmed. Don’t worry! This guide will help you navigate Black Friday like a pro and ensure you get the best discounts.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; Plan Ahead and Make a List &#9733;</h2>\r\n    <p>One of the best ways to save big on Black Friday is by planning your shopping in advance. Here’s how:</p>\r\n    <ul>\r\n        <li><strong>Research Early:</strong> Many retailers release Black Friday ads and deals ahead of time. Take note of the products you want and their regular prices to spot the best deals.</li>\r\n        <li><strong>Make a List:</strong> Write down the items you want to purchase and set a budget. This will help you avoid impulse buys and ensure you only spend on what you really need.</li>\r\n        <li><strong>Prioritize Big-Ticket Items:</strong> Focus on purchasing expensive items like electronics, appliances, or designer goods that rarely go on sale.</li>\r\n    </ul>\r\n    <p>By having a clear idea of what you want, you can avoid wasting time on items that don’t offer substantial savings.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Sign Up for Email Newsletters &#9733;</h2>\r\n    <p>Many retailers offer exclusive Black Friday deals and early bird specials to customers who are subscribed to their email lists. Here’s why it’s worth signing up:</p>\r\n    <ul>\r\n        <li><strong>Early Access:</strong> Subscribers often get early access to Black Friday sales, giving you a head start on the best deals.</li>\r\n        <li><strong>Exclusive Offers:</strong> Some stores send out additional discount codes or early promotions to their email list members.</li>\r\n        <li><strong>Stay Informed:</strong> You’ll be the first to know about limited-time flash sales, price drops, and surprise doorbusters.</li>\r\n    </ul>\r\n    <p>Sign up for newsletters from your favorite stores well in advance to ensure you don’t miss out on any deals.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Shop Online for Early Deals &#9733;</h2>\r\n    <p>Black Friday shopping doesn’t have to mean waiting in long lines. Many stores offer online discounts starting days or even weeks before the big day:</p>\r\n    <ul>\r\n        <li><strong>Pre-Black Friday Sales:</strong> Take advantage of sales leading up to Black Friday. Many retailers start discounting products well before the official day.</li>\r\n        <li><strong>Cyber Monday:</strong> If you miss a deal on Black Friday, don’t worry! Cyber Monday often offers similar discounts online, especially for tech and gadgets.</li>\r\n        <li><strong>Compare Prices:</strong> Use websites and apps that aggregate Black Friday deals from various stores. This will help you compare prices and find the best discounts.</li>\r\n    </ul>\r\n    <p>Shopping online can also help you avoid the crowds, and you can often get your items delivered directly to your doorstep.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Use Price Tracking Tools &#9733;</h2>\r\n    <p>To ensure you\'re getting the best price on Black Friday, consider using price tracking tools. These apps and websites track product prices and alert you when they drop:</p>\r\n    <ul>\r\n        <li><strong>Honey:</strong> This browser extension automatically finds and applies the best available coupon codes at checkout.</li>\r\n        <li><strong>CamelCamelCamel:</strong> Track Amazon price history and see if the Black Friday deal is truly a bargain.</li>\r\n        <li><strong>Price.com:</strong> Compare prices from multiple retailers and see historical price trends to make sure the discount is substantial.</li>\r\n    </ul>\r\n    <p>Using these tools ensures you’re not just buying on impulse but actually getting the best possible price.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Take Advantage of Store-Specific Programs &#9733;</h2>\r\n    <p>Many stores offer extra savings through loyalty programs, credit cards, or rewards memberships. Here’s how to make the most of them:</p>\r\n    <ul>\r\n        <li><strong>Loyalty Programs:</strong> If you’re a member of a retailer’s loyalty program, you might get early access to sales, extra discounts, or reward points for your purchases.</li>\r\n        <li><strong>Store Credit Cards:</strong> Some stores offer additional discounts (e.g., 10-20%) if you use their store-branded credit card to make a purchase.</li>\r\n        <li><strong>Cashback Offers:</strong> Look for cashback offers through apps or websites like Rakuten or Ibotta. These programs can provide you with additional savings on top of Black Friday deals.</li>\r\n    </ul>\r\n    <p>Make sure to check if your favorite stores offer these perks, and if they do, be sure to take advantage of them on Black Friday!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Be Ready for Doorbusters and Flash Sales &#9733;</h2>\r\n    <p>Many stores hold limited-time flash sales or “doorbusters” on Black Friday, where they offer huge discounts on select items for a short period. Here’s how to make the most of them:</p>\r\n    <ul>\r\n        <li><strong>Set an Alarm:</strong> Many doorbusters start early in the morning or late at night. Set an alarm so you’re ready when the sale begins.</li>\r\n        <li><strong>Stay Updated:</strong> Follow your favorite stores on social media and check their websites regularly for announcements about flash sales or doorbusters.</li>\r\n        <li><strong>Know the Limits:</strong> Be aware that doorbusters often have limited quantities, so act quickly before they sell out.</li>\r\n    </ul>\r\n    <p>These time-sensitive deals can help you snag high-demand products at a fraction of the regular price.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Don’t Forget About Returns and Warranties &#9733;</h2>\r\n    <p>Before you make any Black Friday purchase, it’s important to understand the store’s return policy and warranty options:</p>\r\n    <ul>\r\n        <li><strong>Check the Return Policy:</strong> Many Black Friday items are final sale or have a shorter return window. Make sure you’re comfortable with the store’s return policy before purchasing.</li>\r\n        <li><strong>Consider Warranties:</strong> For big-ticket items like electronics, consider purchasing an extended warranty or protection plan in case anything goes wrong with the product.</li>\r\n    </ul>\r\n    <p>Understanding these policies ensures you can make confident purchases without worrying about being stuck with an unwanted item.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Black Friday is the perfect opportunity to score huge discounts, but it’s important to shop smart. Plan ahead, do your research, and take advantage of loyalty programs, price tracking tools, and flash sales. By following these tips, you’ll ensure you save big on the products you want most. Happy shopping!</p>\r\n</footer>', 'how-to-save-big-during-black-friday-top-tips-and-tricks', 10, 'uploads/blogs/1741151186.jpg', '2025-03-04 23:36:26', '2025-03-05 00:22:33', 'Black Friday is one of the best shopping days of the year, but it can be overwhelming. In this post, we share our expert tips for getting the best deals, navigating the chaos, and avoiding common mistakes while shopping for the hottest products.'),
(12, 'Exclusive VIP Member Discount: Save 30% on Your Next Order', '<header>\r\n    <h1>Exclusive VIP Member Discount: Save 30% on Your Next Order</h1>\r\n    <p>As a valued VIP member, we\'re thrilled to offer you an exclusive 30% discount on your next order! This special offer is designed to reward your loyalty and give you the chance to save big on your favorite products. Read on to learn how to unlock and use this discount!</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; How to Access Your VIP Member Discount &#9733;</h2>\r\n    <p>Getting your 30% discount is quick and easy! Here’s how you can access this amazing offer:</p>\r\n    <ul>\r\n        <li><strong>Log In to Your VIP Account:</strong> Ensure you\'re logged into your account on our website. This discount is exclusively available to VIP members.</li>\r\n        <li><strong>Browse and Shop:</strong> Explore our wide range of products. Whether it\'s fashion, electronics, or home goods, your discount applies to everything.</li>\r\n        <li><strong>Apply the Code:</strong> During checkout, enter the unique promo code provided to you. The 30% discount will be automatically applied to your total order.</li>\r\n    </ul>\r\n    <p>Don’t forget to check your email for the discount code, or visit your VIP dashboard for easy access!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Terms and Conditions &#9733;</h2>\r\n    <p>Before you start shopping, here are some important details about the discount:</p>\r\n    <ul>\r\n        <li><strong>Eligibility:</strong> This offer is available only to VIP members. Make sure your membership is active to qualify for the discount.</li>\r\n        <li><strong>Minimum Order Requirement:</strong> A minimum purchase of $50 (or your local equivalent) is required to use the discount.</li>\r\n        <li><strong>Expiration Date:</strong> Be sure to use the discount before the expiration date, which is specified in your email or VIP portal.</li>\r\n        <li><strong>Non-transferable:</strong> The discount is for personal use only and cannot be shared or transferred to others.</li>\r\n    </ul>\r\n    <p>Make sure to read all the terms to maximize your savings while shopping!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Best Items to Use Your Discount On &#9733;</h2>\r\n    <p>Now that you have your exclusive 30% discount, it’s time to start shopping! Here are some popular categories where you can make the most of your savings:</p>\r\n    <ul>\r\n        <li><strong>Fashion & Apparel:</strong> Update your wardrobe with stylish clothes, shoes, and accessories.</li>\r\n        <li><strong>Tech Gadgets:</strong> Grab the latest gadgets, from smartwatches to headphones, at a fraction of the price.</li>\r\n        <li><strong>Home Essentials:</strong> Refresh your home with furniture, décor, or kitchen essentials.</li>\r\n    </ul>\r\n    <p>Don’t forget to check out our special collections for additional limited-time offers and exclusive VIP products!</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Why You Should Keep Your VIP Membership Active &#9733;</h2>\r\n    <p>As a VIP member, you get access to a wealth of benefits designed to make your shopping experience more rewarding:</p>\r\n    <ul>\r\n        <li><strong>Exclusive Discounts:</strong> VIP members receive early access to promotions and special discounts like this 30% offer.</li>\r\n        <li><strong>Priority Customer Service:</strong> Get faster support and personalized service when you need it.</li>\r\n        <li><strong>Exclusive Products:</strong> Be the first to shop limited-edition items that are only available to VIP members.</li>\r\n        <li><strong>Special Invitations:</strong> Receive invites to members-only events, flash sales, and giveaways.</li>\r\n    </ul>\r\n    <p>Keeping your VIP membership active ensures you’ll always have access to these fantastic perks and savings.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Share the Love: Refer a Friend and Save More &#9733;</h2>\r\n    <p>As a VIP member, you can share the love and help others enjoy the benefits of VIP membership too! When you refer a friend, they get a special discount, and you earn additional rewards.</p>\r\n    <p>It’s simple:</p>\r\n    <ul>\r\n        <li>Refer your friends using your unique referral link.</li>\r\n        <li>When they sign up and make their first purchase, they’ll get a discount.</li>\r\n        <li>You’ll receive rewards or additional discounts on your future orders.</li>\r\n    </ul>\r\n    <p>Help us grow the VIP community and unlock even more exclusive deals for yourself and your friends!</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Your exclusive 30% VIP member discount is waiting for you! It’s the perfect time to treat yourself and enjoy fantastic savings on all your favorite products. Remember, this offer is only available for a limited time, so be sure to use your discount before it expires. Happy shopping!</p>\r\n    <p>If you have any questions about your VIP membership or the discount process, feel free to reach out to our customer service team. We’re here to help!</p>\r\n</footer>', 'exclusive-vip-member-discount-save-30-on-your-next-order', 10, 'uploads/blogs/1741151216.jpg', '2025-03-04 23:36:56', '2025-03-05 00:21:22', 'Being a VIP member has its perks! In this blog post, we share how you can save 30% on your next order, access exclusive product launches, and more. Don\'t miss out on our special offers—become a VIP member today!'),
(13, 'How to Set Up Your New Smart TV: A Step-by-Step Guide', '<header>\r\n    <h1>How to Set Up Your New Smart TV: A Step-by-Step Guide</h1>\r\n    <p>Congratulations on your new Smart TV! Whether you\'re upgrading your home entertainment system or making your first dive into the world of Smart TVs, this guide will walk you through the process of setting up your TV, connecting it to Wi-Fi, and getting it ready for streaming.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; Unbox and Prepare Your TV &#9733;</h2>\r\n    <p>The first step in setting up your new Smart TV is unboxing it and ensuring all components are accounted for. Here’s what to check:</p>\r\n    <ul>\r\n        <li><strong>TV Unit</strong>: Ensure the screen is free from damage.</li>\r\n        <li><strong>Remote Control</strong>: Most Smart TVs come with a remote that includes buttons for volume, input selection, and smart features.</li>\r\n        <li><strong>Power Cord</strong>: Ensure you have a properly sized cord for your setup.</li>\r\n        <li><strong>Stand or Mount</strong>: Decide if you\'ll be placing the TV on a stand or mounting it on the wall. Ensure you have the right tools for either option.</li>\r\n    </ul>\r\n    <p>Once everything is unboxed, find a safe area to place the TV and ensure you have easy access to the back for port connections.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Position Your TV &#9733;</h2>\r\n    <p>Proper positioning is key to getting the most out of your new TV. Here are some tips:</p>\r\n    <ul>\r\n        <li>Place the TV at eye level for optimal viewing comfort.</li>\r\n        <li>If using a stand, ensure the surface is stable and free of obstructions.</li>\r\n        <li>If mounting the TV, use the proper brackets and ensure your wall is sturdy enough to support the weight.</li>\r\n    </ul>\r\n    <p>Make sure there’s enough space around the TV for ventilation and easy access to the ports and connections on the back.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Connect to Power and Input Devices &#9733;</h2>\r\n    <p>Now that your TV is in place, it’s time to connect it to power and any external devices, such as a cable box, gaming console, or Blu-ray player. Here’s how:</p>\r\n    <ul>\r\n        <li><strong>Plug in the Power Cord</strong>: Connect the TV’s power cord to the back of the TV and plug it into an electrical outlet.</li>\r\n        <li><strong>Connect HDMI or AV Cables</strong>: Use HDMI cables to connect external devices like your gaming console, streaming devices, or cable box to the TV. Ensure they are securely plugged into the correct HDMI input ports.</li>\r\n        <li><strong>Set up Audio</strong>: If you have external speakers or a soundbar, connect them via HDMI ARC, optical cable, or Bluetooth depending on your setup.</li>\r\n    </ul>\r\n    <p>Double-check all connections to ensure they are firmly in place before turning on your TV.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Power On and Begin Setup &#9733;</h2>\r\n    <p>Now that everything is connected, press the power button on the remote or TV. The setup process will guide you through initial configurations, such as:</p>\r\n    <ul>\r\n        <li><strong>Language and Region:</strong> Choose your preferred language and region to ensure the TV shows relevant content and supports local services.</li>\r\n        <li><strong>Wi-Fi Connection:</strong> Select your Wi-Fi network and enter the password. Make sure the TV is connected to a stable network for optimal streaming performance.</li>\r\n        <li><strong>TV Software Updates:</strong> Your TV may prompt you to download the latest software updates. It’s important to stay updated to get the best features and fixes.</li>\r\n    </ul>\r\n    <p>Once the setup is complete, you should be greeted by the home screen or main menu of your TV.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Set Up Streaming and Apps &#9733;</h2>\r\n    <p>One of the best features of a Smart TV is access to streaming services and apps. Follow these steps to get your favorite services up and running:</p>\r\n    <ul>\r\n        <li><strong>Sign in to Apps:</strong> Log in to popular streaming apps like Netflix, Hulu, Amazon Prime Video, Disney+, and YouTube with your account credentials.</li>\r\n        <li><strong>Install Additional Apps:</strong> Browse your TV’s app store to install other apps like Spotify, social media apps, or weather apps.</li>\r\n        <li><strong>Customize Your Home Screen:</strong> Organize the apps and services you use most frequently for quick access.</li>\r\n    </ul>\r\n    <p>Make sure to enable automatic app updates so you always have the latest features and content available.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Customize Picture and Sound Settings &#9733;</h2>\r\n    <p>To get the best viewing experience, you’ll want to adjust the picture and sound settings to your preference:</p>\r\n    <ul>\r\n        <li><strong>Picture Settings:</strong> Choose a picture mode based on what you’re watching—options like Standard, Cinema, or Sports may be available. You can also adjust brightness, contrast, sharpness, and color saturation for more detailed control.</li>\r\n        <li><strong>Sound Settings:</strong> Enable surround sound or adjust the bass and treble settings. If you have external speakers, make sure the TV is set to output audio to them.</li>\r\n    </ul>\r\n    <p>Take some time to tweak these settings until you get the visual and audio experience that best suits your preferences.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Connect Additional Devices &#9733;</h2>\r\n    <p>If you have additional devices like gaming consoles, Blu-ray players, or other smart devices, here’s how to connect them:</p>\r\n    <ul>\r\n        <li><strong>Gaming Consoles:</strong> Connect your PlayStation, Xbox, or Nintendo Switch using HDMI ports.</li>\r\n        <li><strong>Soundbar or External Speakers:</strong> If you have a sound system, connect it via HDMI ARC, Bluetooth, or optical cable.</li>\r\n        <li><strong>Smart Home Devices:</strong> Some Smart TVs integrate with smart home devices like Alexa or Google Assistant. Enable this feature for voice control.</li>\r\n    </ul>\r\n    <p>These connections will further enhance your TV’s capabilities and turn it into the heart of your home entertainment system.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Setting up your new Smart TV doesn’t have to be difficult. By following these simple steps, you’ll be ready to enjoy a seamless streaming experience, with crisp visuals and clear sound. Remember to explore the various settings, apps, and customization options to get the most out of your new TV. Happy watching!</p>\r\n</footer>', 'how-to-set-up-your-new-smart-tv-a-step-by-step-guide', 11, 'uploads/blogs/1741151360.jpg', '2025-03-04 23:39:20', '2025-03-05 00:20:18', 'Setting up a new smart TV can be tricky, but we’re here to help. This tutorial walks you through every step, from unboxing to connecting your TV to Wi-Fi and setting up your favorite streaming apps.'),
(14, 'How to Assemble Your New Furniture Like a Pro', '<header>\r\n    <h1>How to Assemble Your New Furniture Like a Pro</h1>\r\n    <p>Assembling new furniture can seem intimidating, but with the right tools and knowledge, you can complete the task quickly and efficiently. Whether you\'re setting up a new bookshelf, sofa, or dresser, this guide will help you assemble your furniture like a pro.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; Gather Your Tools and Space &#9733;</h2>\r\n    <p>Before you start, ensure you have the right tools and enough space to work. You’ll typically need:</p>\r\n    <ul>\r\n        <li><strong>Screwdriver</strong> (usually both flathead and Phillips).</li>\r\n        <li><strong>Hammer</strong> or <strong>Rubber Mallet</strong> for gentle tapping.</li>\r\n        <li><strong>Measuring Tape</strong> to ensure correct alignment.</li>\r\n        <li><strong>Level</strong> to keep everything straight.</li>\r\n        <li><strong>Allen Wrenches</strong> (sometimes included with the furniture).</li>\r\n    </ul>\r\n    <p>Clear out a space large enough to lay down parts and read through the instructions before diving in.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Organize and Sort All Parts &#9733;</h2>\r\n    <p>Once you’ve unboxed everything, take the time to organize and check all the components against the instruction list. This helps prevent missing parts and will make assembly smoother.</p>\r\n    <p>Group the following parts together:</p>\r\n    <ul>\r\n        <li>Wooden panels or furniture boards.</li>\r\n        <li>Screws, bolts, and dowels.</li>\r\n        <li>Tools and hardware such as cams, brackets, and hinges.</li>\r\n    </ul>\r\n    <p>Sorting these pieces out will save you time and frustration during assembly.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Follow the Instructions Step by Step &#9733;</h2>\r\n    <p>It’s easy to get eager and jump ahead, but following the manufacturer’s instructions is key. Each piece of furniture will have its own specific assembly guide, and skipping steps could lead to mistakes.</p>\r\n    <p>Here’s a quick strategy:</p>\r\n    <ul>\r\n        <li>Start with the basic structure before attaching smaller parts.</li>\r\n        <li>Double-check each step as you go—do not skip over any diagrams or details.</li>\r\n        <li>If a part doesn’t fit, backtrack and check if you missed something.</li>\r\n    </ul>\r\n    <p>Be patient and take your time—completing one step at a time ensures a successful outcome.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Don\'t Over-Tighten Screws &#9733;</h2>\r\n    <p>One common mistake when assembling furniture is over-tightening the screws. Doing so can cause the wood to crack or the metal fasteners to strip.</p>\r\n    <p>Follow these tips:</p>\r\n    <ul>\r\n        <li>Tighten screws snugly, but don’t use excessive force.</li>\r\n        <li>If the furniture includes cams, make sure they’re properly aligned before tightening.</li>\r\n        <li>Leave some parts slightly loose until the final assembly stage, so you can adjust them for alignment.</li>\r\n    </ul>\r\n    <p>This will help ensure the furniture remains stable without damaging the parts.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Use a Level for Precision &#9733;</h2>\r\n    <p>When putting together furniture like shelves or cabinets, make sure to use a <strong>level</strong> to ensure everything is perfectly aligned. Even a slight tilt can make the furniture look uneven.</p>\r\n    <p>For shelves and tables:</p>\r\n    <ul>\r\n        <li>Place the level on top of the structure as you assemble to check for alignment.</li>\r\n        <li>If parts aren’t aligned, gently adjust them before tightening the screws completely.</li>\r\n    </ul>\r\n    <p>A level ensures your furniture is both functional and aesthetically pleasing.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Enlist Help When Needed &#9733;</h2>\r\n    <p>Some furniture items are large or require multiple hands for assembly. Don’t hesitate to ask for help—having an extra pair of hands will make the process faster and easier, especially for heavy pieces like sofas or large cabinets.</p>\r\n    <p>If you\'re assembling a large bed or couch, for example, having someone help you hold panels or align parts can make a big difference.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Double-Check for Stability &#9733;</h2>\r\n    <p>Once your furniture is fully assembled, it’s essential to double-check its stability. Gently wiggle the structure to ensure that it’s solid and everything is fastened securely.</p>\r\n    <p>For added peace of mind:</p>\r\n    <ul>\r\n        <li>Check for any loose screws or parts.</li>\r\n        <li>Re-tighten screws that feel a little loose.</li>\r\n        <li>If possible, test the weight limit to make sure your piece can hold up to daily use.</li>\r\n    </ul>\r\n    <p>Safety and functionality are just as important as style, so make sure your new furniture is stable and secure before using it.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Assembling your new furniture doesn’t have to be stressful. By following these professional tips and taking the time to organize your parts, follow the instructions, and ensure proper assembly, you’ll be able to create a functional and stylish piece for your home.</p>\r\n    <p>With a little patience and attention to detail, you’ll be able to assemble your furniture like a pro—and enjoy your new pieces with confidence!</p>\r\n</footer>', 'how-to-assemble-your-new-furniture-like-a-pro', 11, 'uploads/blogs/1741151388.jpg', '2025-03-04 23:39:48', '2025-03-05 00:19:17', 'Bought new furniture online? We’ll show you how to assemble your new items quickly and easily. With helpful tips and tricks, you’ll have everything set up in no time!'),
(15, 'Master Your New DSLR Camera: A Beginner’s Guide', '<header>\r\n    <h1>Master Your New DSLR Camera: A Beginner’s Guide</h1>\r\n    <p>Congratulations on your new DSLR! With a few simple tips and tricks, you can master the basics of photography. This guide will walk you through the essential features and settings to get started with your DSLR, and soon you’ll be capturing professional-quality images.</p>\r\n</header>\r\n\r\n<section>\r\n    <h2>&#9733; What is a DSLR Camera? &#9733;</h2>\r\n    <p>A <strong>DSLR camera</strong> (Digital Single-Lens Reflex) combines advanced features with interchangeable lenses, allowing photographers to take high-quality photos. With its mirror mechanism, a DSLR provides an accurate viewfinder that previews exactly what you’ll capture.</p>\r\n    <p>Key benefits of owning a DSLR include:</p>\r\n    <ul>\r\n        <li>Exceptional image quality with large sensors.</li>\r\n        <li>Wide range of interchangeable lenses to suit different styles.</li>\r\n        <li>Optical viewfinders for more accurate framing.</li>\r\n    </ul>\r\n    <p>Whether you\'re capturing portraits, landscapes, or action shots, a DSLR gives you the flexibility and precision you need to take stunning photos.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Understanding the Exposure Triangle &#9733;</h2>\r\n    <p>The <strong>exposure triangle</strong> is made up of three key settings: aperture, shutter speed, and ISO. These settings work together to determine the brightness and quality of your photos.</p>\r\n    <p>Here’s how they influence your images:</p>\r\n    <ul>\r\n        <li><strong>Aperture:</strong> Controls the amount of light that enters your camera. A larger aperture (lower f-stop number) creates a blurred background, ideal for portraits, while a smaller aperture (higher f-stop number) keeps the whole scene in focus.</li>\r\n        <li><strong>Shutter Speed:</strong> Dictates how long the camera’s sensor is exposed to light. Fast shutter speeds freeze motion, while slower speeds can capture movement or create a sense of blur.</li>\r\n        <li><strong>ISO:</strong> Affects the sensitivity of your camera’s sensor to light. Lower ISOs are great in bright conditions, while higher ISOs are useful in low light but can introduce noise (graininess).</li>\r\n    </ul>\r\n    <p>Mastering these settings will help you control the exposure of your photos and enhance your creative options.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Choosing the Right Shooting Mode &#9733;</h2>\r\n    <p>Your DSLR offers various shooting modes to make photography easier and more creative. Here\'s a breakdown of the most common ones:</p>\r\n    <ul>\r\n        <li><strong>Auto Mode:</strong> Perfect for beginners. The camera adjusts all settings for you, so you can focus on composing your shot.</li>\r\n        <li><strong>Portrait Mode:</strong> Focuses on creating a sharp subject with a blurred background, perfect for photographing people.</li>\r\n        <li><strong>Landscape Mode:</strong> Ensures everything in your shot, from foreground to background, stays in focus, making it ideal for scenic views.</li>\r\n        <li><strong>Manual Mode:</strong> Offers full control over aperture, shutter speed, and ISO. Perfect for advanced users looking to experiment and perfect their technique.</li>\r\n    </ul>\r\n    <p>Starting with auto mode is easy, but as you progress, you can shift to manual mode to have more creative control.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Understanding Focus and Composition &#9733;</h2>\r\n    <p>Getting the focus right is essential for sharp, professional-looking photos. In addition, a strong composition ensures that your photos tell a compelling story.</p>\r\n    <p>Follow these tips:</p>\r\n    <ul>\r\n        <li><strong>Rule of Thirds:</strong> Imagine dividing your frame into a 3x3 grid. Place the subject along the lines or at their intersections for a balanced composition.</li>\r\n        <li><strong>Focus Points:</strong> Ensure your subject is sharp. Use your camera\'s autofocus or manually adjust the focus ring.</li>\r\n        <li><strong>Keep the Horizon Straight:</strong> A tilted horizon can distract from the photo. Always check that the horizon is level, especially for landscape shots.</li>\r\n    </ul>\r\n    <p>Focus and composition are key to making your photos stand out, so always be mindful of how you frame your shots.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Experimenting with Lighting &#9733;</h2>\r\n    <p>Lighting is one of the most important elements of photography. Understanding natural and artificial light can completely transform the look of your photos.</p>\r\n    <p>Here are some tips to improve your lighting:</p>\r\n    <ul>\r\n        <li><strong>Golden Hour:</strong> The first hour after sunrise and the last hour before sunset provides soft, warm light that is ideal for portraits.</li>\r\n        <li><strong>Overcast Days:</strong> Cloudy skies act as a natural diffuser, creating soft, even lighting without harsh shadows.</li>\r\n        <li><strong>Artificial Lighting:</strong> When shooting indoors or at night, consider using diffused lamps or softboxes to control the light and reduce shadows.</li>\r\n    </ul>\r\n    <p>Play with different lighting situations and observe how they affect your photos to gain more control over your shots.</p>\r\n</section>\r\n\r\n<section>\r\n    <h2>&#9733; Common Beginner Mistakes and How to Avoid Them &#9733;</h2>\r\n    <p>As a beginner, you may encounter a few challenges along the way. Here are some common mistakes and tips on how to avoid them:</p>\r\n    <ul>\r\n        <li><strong>Overexposing or Underexposing Photos:</strong> Make sure your exposure settings are correct. Use the camera’s histogram to check your exposure level.</li>\r\n        <li><strong>Not Using the Right ISO:</strong> Avoid using high ISO settings in bright conditions, as this can introduce noise into your photos. Stick to lower ISO in daylight.</li>\r\n        <li><strong>Ignoring Composition:</strong> Always be mindful of what’s in your frame. A cluttered background or off-center subject can take away from your image.</li>\r\n    </ul>\r\n    <p>With practice, these mistakes become less frequent, and you’ll gain more confidence in your ability to adjust settings on the fly.</p>\r\n</section>\r\n\r\n<footer>\r\n    <h2>Conclusion</h2>\r\n    <p>Mastering your DSLR is all about practice and understanding the key settings. As you familiarize yourself with exposure, focus, and composition, you’ll start capturing stunning images with ease. Don’t be afraid to experiment and make mistakes, as that’s all part of the learning process. Happy shooting!</p>\r\n</footer>', 'master-your-new-dslr-camera-a-beginners-guide', 11, 'uploads/blogs/1741151415.jpg', '2025-03-04 23:40:15', '2025-03-05 00:18:11', 'Medium Description: Unlock the full potential of your new DSLR camera with this beginner’s guide. Learn the basics of settings, exposure, and composition to start capturing stunning photos in no time!'),
(16, 'Best Gifts for Tech Lovers: Top Gadgets of 2025', '<header>\r\n        <h1>Best Gifts for Tech Lovers: Top Gadgets of 2025</h1>\r\n        <p>If you\'re searching for the perfect gift for a tech lover in your life, look no further! The year 2025 is bringing a wave of innovative gadgets and devices that are sure to impress even the most tech-savvy individuals. From AI-powered assistants to futuristic wearables, here\'s a rundown of the must-have gadgets that will make amazing gifts this year.</p>\r\n    </header>\r\n\r\n    <section>\r\n        <h2>&#9733; AI-Powered Smart Glasses &#9733;</h2>\r\n        <p>AI-powered smart glasses are quickly becoming one of the most sought-after gadgets for 2025. With features like augmented reality (AR) integration, hands-free navigation, and real-time translation, these glasses are a game-changer in the tech world.</p>\r\n        <p>Why they\'ll love it:</p>\r\n        <ul>\r\n            <li>Seamless integration with smartphones and wearables for a hands-free experience.</li>\r\n            <li>Augmented reality apps for enhanced gaming, education, and entertainment.</li>\r\n            <li>Stylish designs that don\'t compromise on performance.</li>\r\n        </ul>\r\n        <p>Whether it\'s for work or play, these glasses are the ultimate accessory for tech enthusiasts looking to stay ahead of the curve.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Virtual Reality (VR) Headset &#9733;</h2>\r\n        <p>The <strong>VR headset</strong> has come a long way, and 2025 brings some of the most advanced models yet. With high-definition displays, immersive sound, and greater comfort, VR headsets offer experiences that are more immersive than ever before.</p>\r\n        <p>Popular choices include:</p>\r\n        <ul>\r\n            <li>Next-gen <strong>Meta Quest 3</strong> for a truly untethered VR experience.</li>\r\n            <li><strong>HTC Vive XR Elite</strong> for cutting-edge features like eye-tracking and hand gestures.</li>\r\n            <li><strong>PlayStation VR2</strong> for those who prefer gaming on their consoles.</li>\r\n        </ul>\r\n        <p>VR is perfect for gaming, virtual meetings, and even fitness programs. It\'s a great gift for anyone wanting to experience the next level of entertainment.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Smart Home Automation Systems &#9733;</h2>\r\n        <p>For the tech lover who enjoys a connected lifestyle, <strong>smart home automation systems</strong> are a must-have. These systems allow you to control lights, thermostats, security cameras, and even appliances using voice commands or an app on your phone.</p>\r\n        <p>Best smart home gadgets for 2025:</p>\r\n        <ul>\r\n            <li><strong>Google Nest Hub Max</strong> for smart displays and voice commands.</li>\r\n            <li><strong>Amazon Echo Show 15</strong> with a larger screen for smarter home management.</li>\r\n            <li><strong>Ring Video Doorbell Pro 3</strong> for home security with real-time video feeds.</li>\r\n        </ul>\r\n        <p>These devices not only provide convenience but also add a layer of security and energy efficiency to any home.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Wearable Fitness Trackers &#9733;</h2>\r\n        <p>Fitness lovers and tech enthusiasts alike will adore the latest <strong>wearable fitness trackers</strong> of 2025. These advanced trackers go beyond basic steps and calories, offering detailed health metrics like heart rate variability, stress levels, and even sleep quality.</p>\r\n        <p>Top picks for fitness enthusiasts:</p>\r\n        <ul>\r\n            <li><strong>Apple Watch Series 9</strong> with new health tracking features and a sleeker design.</li>\r\n            <li><strong>Whoop Strap 4.0</strong> for detailed fitness and recovery insights.</li>\r\n            <li><strong>Fitbit Charge 6</strong> for an affordable, no-fuss fitness tracker.</li>\r\n        </ul>\r\n        <p>These devices are perfect for anyone looking to stay on top of their health and fitness goals in 2025.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Foldable Smartphones &#9733;</h2>\r\n        <p>Foldable smartphones are no longer just a futuristic dream – they’re here to stay in 2025. With cutting-edge displays that allow users to seamlessly unfold their phones into larger screens, these devices are perfect for those who want the best of both worlds: a compact phone and a tablet-like experience when needed.</p>\r\n        <p>Top foldable phones to consider:</p>\r\n        <ul>\r\n            <li><strong>Samsung Galaxy Z Fold 6</strong> for its durability and large, immersive display.</li>\r\n            <li><strong>Motorola Razr 2025</strong> for a more compact, retro flip design with modern tech.</li>\r\n            <li><strong>Oppo Find N2</strong> for a smaller form factor that still offers a unique foldable experience.</li>\r\n        </ul>\r\n        <p>These smartphones combine technology and innovation, making them an ideal gift for anyone who loves experimenting with new gadgets.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Noise-Canceling Headphones &#9733;</h2>\r\n        <p>In 2025, noise-canceling headphones are better than ever, offering crystal-clear sound and a peaceful listening experience in any environment. Whether it\'s for travel, work, or leisure, these headphones make it easy to tune out distractions and focus on what\'s important.</p>\r\n        <p>Best noise-canceling headphones:</p>\r\n        <ul>\r\n            <li><strong>Sony WH-1000XM5</strong> for superior sound quality and advanced noise-canceling technology.</li>\r\n            <li><strong>Bose QuietComfort 50</strong> for an ultra-comfortable fit and premium audio experience.</li>\r\n            <li><strong>Apple AirPods Max</strong> for seamless integration with Apple devices and excellent sound quality.</li>\r\n        </ul>\r\n        <p>Perfect for the audiophile or frequent traveler, these headphones offer a luxurious listening experience.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; 5G Wi-Fi Routers &#9733;</h2>\r\n        <p>As the world continues to transition to 5G, having a high-quality 5G Wi-Fi router is becoming essential. These routers provide ultra-fast internet speeds and better coverage, making them ideal for streaming, gaming, or remote work.</p>\r\n        <p>Top picks for 2025:</p>\r\n        <ul>\r\n            <li><strong>Netgear Nighthawk 5G</strong> for a powerful 5G-enabled router with exceptional speed.</li>\r\n            <li><strong>Asus RT-AX88U</strong> for a robust, all-around router with Wi-Fi 6 and 5G capabilities.</li>\r\n            <li><strong>TP-Link Archer GX90</strong> for fast, reliable connections and excellent coverage.</li>\r\n        </ul>\r\n        <p>A 5G router is the perfect gift for anyone who needs lightning-fast internet to support their tech-heavy lifestyle.</p>\r\n    </section>\r\n\r\n    <footer>\r\n        <h2>Conclusion</h2>\r\n        <p>From AI-powered smart glasses to noise-canceling headphones, the top gadgets of 2025 are sure to make any tech lover’s day. These innovative devices combine cutting-edge technology with practical functionality, offering something for everyone, whether they\'re into gaming, fitness, or home automation. Give the gift of technology this year and watch as your favorite tech enthusiast enjoys these amazing gadgets!</p>\r\n    </footer>', 'best-gifts-for-tech-lovers-top-gadgets-of-2025', 12, NULL, '2025-03-04 23:40:45', '2025-03-05 00:13:19', 'Looking for the perfect gift for a tech lover? Explore the top gadgets of 2025, from cutting-edge smart devices to innovative accessories. These high-tech gifts will wow any tech enthusiast and keep them ahead of the curve.');
INSERT INTO `posts` (`id`, `title`, `content`, `slug`, `category_id`, `image`, `created_at`, `updated_at`, `medium_description`) VALUES
(17, 'Gift Guide for Every Occasion: Birthdays, Anniversaries, and More!', '<header>\r\n        <h1>Gift Guide for Every Occasion: Birthdays, Anniversaries, and More!</h1>\r\n        <p>Choosing the right gift for your loved ones can be tricky, especially when it comes to special occasions like birthdays, anniversaries, holidays, and more. But don’t worry—we’ve got you covered! Whether you\'re looking for the perfect gift for a friend, partner, family member, or colleague, this guide is packed with ideas for every type of celebration. Let’s dive into the world of thoughtful and unique gifts!</p>\r\n    </header>\r\n\r\n    <section>\r\n        <h2>&#9733; Birthday Gifts &#9733;</h2>\r\n        <p>Birthdays are all about celebrating someone special and showing them how much you care. A great birthday gift reflects the recipient\'s personality, interests, and passions. Here are some personalized and thoughtful birthday gift ideas for various people in your life:</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>For your <strong>best friend</strong>, a custom <strong>photo book</strong> filled with memories of your adventures together.</li>\r\n            <li>For <strong>parents</strong>, a personalized <strong>family portrait</strong> or a custom <strong>engraved jewelry piece</strong> with family names.</li>\r\n            <li>For a <strong>partner</strong>, surprise them with a <strong>romantic getaway</strong> or a personalized <strong>engraved piece of jewelry</strong>.</li>\r\n            <li>For a <strong>teenager</strong>, trendy tech gadgets like wireless headphones or a stylish <strong>phone case</strong> with their name.</li>\r\n        </ul>\r\n        <p>Choose a gift that aligns with the recipient\'s hobbies, preferences, and lifestyle to make their birthday extra special!</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Anniversary Gifts &#9733;</h2>\r\n        <p>Anniversaries are the perfect time to celebrate love, commitment, and the beautiful memories you\'ve created together. Whether it’s for your romantic partner or your wedding anniversary, personalized gifts are a thoughtful way to mark the occasion.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>For your <strong>spouse</strong>, a <strong>customized love letter</strong> or a <strong>memory jar</strong> filled with notes recalling your favorite moments together.</li>\r\n            <li>For a <strong>couple</strong>, a personalized <strong>engraved wine set</strong> or a <strong>matching bracelet set</strong> with initials or a special date.</li>\r\n            <li>For your <strong>partner</strong>, surprise them with a <strong>custom star map</strong> showing the stars on the night you first met or married.</li>\r\n        </ul>\r\n        <p>Anniversary gifts should reflect the love and joy shared between you and your partner, making the day memorable with a deeply personal touch.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Holiday Gifts &#9733;</h2>\r\n        <p>Holidays are full of joy and warmth, and finding the perfect holiday gift can enhance the festive atmosphere. Whether it\'s Christmas, Thanksgiving, or New Year’s, here are a few ideas to help you spread the holiday cheer.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>For <strong>Christmas</strong>, a custom <strong>ornament</strong> or a personalized <strong>gift basket</strong> with treats and goodies.</li>\r\n            <li>For <strong>Thanksgiving</strong>, personalized <strong>table settings</strong> such as engraved plates or napkin rings, to elevate the family dinner.</li>\r\n            <li>For <strong>New Year’s</strong>, a set of engraved <strong>champagne flutes</strong> or a custom <strong>2025 planner</strong> to help the recipient start the new year in style.</li>\r\n        </ul>\r\n        <p>Holiday gifts should create a sense of joy and celebration, whether they’re practical or decorative. Choose something that fits the holiday spirit and the recipient’s personality.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Wedding Gifts &#9733;</h2>\r\n        <p>Weddings are monumental occasions that deserve a truly special gift. Wedding gifts should reflect the couple’s new journey together and provide them with something meaningful that they can cherish as they build their life together.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>A personalized <strong>engraved cutting board</strong> with the couple’s names and wedding date.</li>\r\n            <li>For a fun twist, a custom <strong>honeymoon luggage tag</strong> set or <strong>personalized passport holders</strong>.</li>\r\n            <li>A beautiful <strong>engraved picture frame</strong> for the couple’s favorite wedding photo.</li>\r\n        </ul>\r\n        <p>Weddings are a time to celebrate love, so a thoughtful and lasting gift will always be appreciated by the newlyweds.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Baby Shower Gifts &#9733;</h2>\r\n        <p>Welcoming a new baby is a joyous occasion! Baby shower gifts should be practical, thoughtful, and full of love. Personalized gifts can make these celebrations extra special for the new parents.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>A custom <strong>baby blanket</strong> with the baby’s name or birth date embroidered on it.</li>\r\n            <li>Personalized <strong>baby onesies</strong> with funny or sweet quotes.</li>\r\n            <li>A <strong>baby handprint kit</strong> for parents to capture their little one’s first prints and memories.</li>\r\n        </ul>\r\n        <p>Baby shower gifts that are functional and sentimental will be greatly appreciated by the parents as they welcome their new bundle of joy!</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Graduation Gifts &#9733;</h2>\r\n        <p>Graduations are monumental milestones in a person\'s life. Whether it\'s high school or college graduation, this is the time to celebrate hard work, achievement, and new beginnings. Graduation gifts should inspire, motivate, and commemorate this exciting accomplishment.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>A custom <strong>graduation journal</strong> to document the next chapter of life.</li>\r\n            <li>Personalized <strong>travel gear</strong>, such as a monogrammed suitcase or duffle bag, for the grad on the go.</li>\r\n            <li>A <strong>framed diploma</strong> or <strong>graduation picture frame</strong> to preserve their achievement for years to come.</li>\r\n        </ul>\r\n        <p>Graduation gifts that are both practical and motivational can provide the recipient with useful tools as they take on new adventures.</p>\r\n    </section>\r\n\r\n    <footer>\r\n        <h2>Conclusion</h2>\r\n        <p>Finding the perfect gift doesn’t have to be stressful—there’s something for every occasion! Whether it’s a birthday, anniversary, wedding, or special holiday, personalized gifts will show your loved ones how much you care. Keep in mind their personality, interests, and the significance of the occasion when choosing your gift. Thoughtful, meaningful gifts create lasting memories and bring joy to both the giver and the recipient!</p>\r\n    </footer>', 'gift-guide-for-every-occasion-birthdays-anniversaries-and-more', 12, NULL, '2025-03-04 23:41:08', '2025-03-05 00:12:52', 'Find the perfect gift for any occasion with our ultimate guide! From thoughtful birthday surprises to memorable anniversary presents, discover ideas that will make your loved ones feel special on every celebration.'),
(18, 'Unique Personalized Gifts for Friends and Family', '<header>\r\n        <h1>Unique Personalized Gifts for Friends and Family</h1>\r\n        <p>Finding the perfect gift for your friends and family can sometimes feel like a challenge, but personalized gifts always hit the mark! Customizing a gift adds a personal touch that shows how much you care. Whether for a birthday, anniversary, or holiday, these unique personalized gifts will be sure to leave a lasting impression.</p>\r\n    </header>\r\n\r\n    <section>\r\n        <h2>&#9733; Custom Jewelry &#9733;</h2>\r\n        <p>Jewelry is always a thoughtful gift, and when personalized, it becomes even more meaningful. Custom jewelry can commemorate a special occasion, highlight a meaningful quote, or showcase initials or names of loved ones. It\'s a timeless gift that can be worn daily or saved for special occasions.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>Personalized <strong>name necklaces</strong> with your loved one’s name or initials.</li>\r\n            <li>Engraved <strong>birthstone rings</strong> or bracelets that represent family members or friends.</li>\r\n            <li>Custom <strong>coordinates bracelets</strong> with the latitude and longitude of a special location.</li>\r\n        </ul>\r\n        <p>These pieces are perfect for showing your appreciation and making a person feel truly special!</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Monogrammed Home Décor &#9733;</h2>\r\n        <p>Home décor items that feature personalized monograms are a great gift for friends and family members. From custom-made pillows to engraved cutting boards, these items add a personal touch to any home while being both practical and stylish.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li><strong>Monogrammed towels</strong> or bathrobes for a luxurious, personalized touch to any bathroom.</li>\r\n            <li>Custom <strong>engraved wooden photo frames</strong> with a family photo or memorable quote.</li>\r\n            <li>Personalized <strong>doormats</strong> with your loved one\'s family name or initial.</li>\r\n        </ul>\r\n        <p>These personalized home décor pieces are sure to add warmth and style to any living space!</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Customized Kitchenware &#9733;</h2>\r\n        <p>For those who love to cook or entertain, customized kitchenware makes for a thoughtful and useful gift. From engraved knives to personalized cutting boards, these items will elevate anyone’s kitchen setup while providing them with a gift they can use every day.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>Engraved <strong>wooden cutting boards</strong> with a family name, recipe, or special date.</li>\r\n            <li>Customized <strong>engraved wine glasses</strong> or <strong>mugs</strong> with initials or a memorable message.</li>\r\n            <li>Personalized <strong>aprons</strong> with a funny or heartwarming quote for the cook in your life.</li>\r\n        </ul>\r\n        <p>Not only are these gifts practical, but they also make every meal feel like a celebration!</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Personalized Books &#9733;</h2>\r\n        <p>Personalized books are a unique and thoughtful gift that allows you to customize the characters\' names, making the recipient feel like the story revolves around them. Perfect for children, adults, or families, these books can create lasting memories.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>Personalized <strong>children’s storybooks</strong> with the child\'s name and likeness included in the plot.</li>\r\n            <li>Customized <strong>romantic love stories</strong> for anniversaries or weddings.</li>\r\n            <li><strong>Family-themed books</strong> that tell the story of your loved ones’ adventures and special moments together.</li>\r\n        </ul>\r\n        <p>Books make a wonderful keepsake and provide entertainment for years to come.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Personalized Photo Gifts &#9733;</h2>\r\n        <p>Turning memories into a personalized photo gift is a fantastic way to create something that lasts. Whether it’s a framed family portrait, a customized calendar with pictures from past holidays, or a canvas print, these gifts help preserve special moments in a beautifully creative way.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>Personalized <strong>photo books</strong> with a collection of memories over the years.</li>\r\n            <li><strong>Canvas prints</strong> of a family photo or a memorable vacation shot.</li>\r\n            <li>Custom <strong>photo blankets</strong> featuring pictures of your loved ones, pets, or significant milestones.</li>\r\n        </ul>\r\n        <p>These gifts help to preserve treasured moments and bring them into everyday life in a functional, yet sentimental way.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Personalized Experience Gifts &#9733;</h2>\r\n        <p>If you\'re looking for something beyond physical gifts, experience-based gifts can be incredibly meaningful. Whether it’s a personalized adventure, a trip, or a special activity tailored to their interests, this type of gift can create lifelong memories.</p>\r\n        <p>Ideas to try:</p>\r\n        <ul>\r\n            <li>Gift a personalized <strong>wine-tasting tour</strong> or <strong>spa day</strong> with custom experiences.</li>\r\n            <li>Buy a <strong>cooking class</strong> or <strong>art workshop</strong> experience that reflects your loved one’s hobbies or interests.</li>\r\n            <li>Plan a <strong>personalized scavenger hunt</strong> or adventure trip for a birthday or anniversary.</li>\r\n        </ul>\r\n        <p>These gifts give your loved ones the opportunity to experience something unique and special, rather than just a physical object.</p>\r\n    </section>\r\n\r\n    <footer>\r\n        <h2>Conclusion</h2>\r\n        <p>Personalized gifts show that you\'ve put thought and effort into making someone feel truly special. Whether it’s through custom jewelry, monogrammed décor, or unique experiences, these gifts help create lasting memories. So, the next time you’re looking for the perfect present, think outside the box and give something that’s as unique as the person you\'re gifting it to!</p>\r\n    </footer>', 'unique-personalized-gifts-for-friends-and-family', 12, NULL, '2025-03-04 23:41:32', '2025-03-05 00:12:27', 'Looking for the perfect gift? Discover unique personalized gifts that add a personal touch to any occasion. From custom jewelry to monogrammed home decor, these thoughtful presents will show your loved ones how much you care!'),
(19, 'Spring Fashion Trends You Need to Know About', '<header>\r\n        <h1>Spring Fashion Trends You Need to Know About</h1>\r\n        <p>Spring is here, and with it comes a fresh new batch of fashion trends that are sure to take your wardrobe to the next level. Whether you\'re ready to embrace bold colors, experiment with new silhouettes, or simply refresh your basics, this season has something for everyone. Get ready to step into the season with the most stylish looks for 2025!</p>\r\n    </header>\r\n\r\n    <section>\r\n        <h2>&#9733; Vibrant Colors & Bold Hues &#9733;</h2>\r\n        <p>Spring is the time to shed the heavy winter layers and embrace color in all its glory! Bold, vibrant colors are taking over this season, and it’s all about wearing hues that make a statement. Think rich emerald greens, electric blues, hot pinks, and fiery oranges.</p>\r\n        <p>How to wear it:</p>\r\n        <ul>\r\n            <li>Pair a <strong>vibrant blazer</strong> with neutral pants or skirts for a pop of color in your office attire.</li>\r\n            <li>Choose <strong>monochromatic looks</strong> for maximum impact, like an all-red outfit or an all-yellow dress.</li>\r\n            <li>Mix and match <strong>contrasting colors</strong> for a playful look, like teal with fuchsia or orange with lavender.</li>\r\n        </ul>\r\n        <p>These bold hues will inject energy into your wardrobe and help you stand out this spring.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Pastel Shades &#9733;</h2>\r\n        <p>If you\'re not into bold hues, pastels are still in vogue and make for a softer, more romantic look. This season, pastel colors like lilac, pale blue, soft peach, and mint green will dominate the runways and retail stores alike.</p>\r\n        <p>How to wear it:</p>\r\n        <ul>\r\n            <li>Look for <strong>pastel blouses</strong> or <strong>lightweight sweaters</strong> paired with classic denim for a casual yet refined look.</li>\r\n            <li>Pastel-colored <strong>skirts</strong> or dresses are perfect for warmer days, giving off a fresh, breezy vibe.</li>\r\n            <li>Opt for <strong>color-blocking</strong> by mixing pastel shades with neutrals to create a balanced, chic appearance.</li>\r\n        </ul>\r\n        <p>Pastels are perfect for achieving a feminine, soft look, and they are a go-to choice for everything from brunch dates to garden parties.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Relaxed Silhouettes &#9733;</h2>\r\n        <p>Say goodbye to body-hugging outfits and hello to relaxed, flowing silhouettes. The spring 2025 runways featured plenty of looser fits, giving us more freedom and comfort without sacrificing style.</p>\r\n        <p>How to wear it:</p>\r\n        <ul>\r\n            <li>Choose <strong>oversized blazers</strong> paired with wide-leg trousers for a chic and effortless look.</li>\r\n            <li>Try <strong>loose-fitting maxi dresses</strong> for a laid-back yet stylish outfit that can take you from day to night.</li>\r\n            <li>Opt for <strong>baggy jeans</strong> paired with a fitted top for a balance of relaxed and structured style.</li>\r\n        </ul>\r\n        <p>The relaxed silhouette trend is perfect for those who want to combine style with comfort. Embrace flowy garments and loose-fitting items to stay on-trend.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Sporty Chic &#9733;</h2>\r\n        <p>Sporty-chic is a trend that continues to dominate in 2025. Athleisure-inspired looks are no longer just for the gym – they’ve become a key part of everyday fashion. From track pants to sporty jackets, this trend blends comfort with style effortlessly.</p>\r\n        <p>How to wear it:</p>\r\n        <ul>\r\n            <li>Pair a <strong>track jacket</strong> with high-waisted trousers or a mini skirt for a casual yet fashion-forward outfit.</li>\r\n            <li>Go for <strong>athletic sneakers</strong> that add a touch of street style to your look.</li>\r\n            <li>Incorporate <strong>sporty accessories</strong> like caps, backpacks, or chunky sneakers to enhance the athletic vibe.</li>\r\n        </ul>\r\n        <p>Sporty chic is ideal for those who want to maintain a casual yet fashionable appearance, whether you\'re running errands or meeting friends for brunch.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Vintage Revival &#9733;</h2>\r\n        <p>The vintage trend is back in full force, with many designers drawing inspiration from past decades like the \'70s, \'80s, and \'90s. Think about retro prints, high-waisted trousers, and old-school accessories that are making a major comeback this spring.</p>\r\n        <p>How to wear it:</p>\r\n        <ul>\r\n            <li>Opt for <strong>high-waisted denim</strong> paired with a tucked-in vintage t-shirt for a 90s-inspired look.</li>\r\n            <li>Choose <strong>floral prints</strong> or paisley patterns for a boho, \'70s-inspired vibe.</li>\r\n            <li>Accessorize with <strong>round sunglasses</strong>, <strong>chunky sneakers</strong>, or a <strong>retro handbag</strong> to finish off the look.</li>\r\n        </ul>\r\n        <p>The vintage revival trend gives you the freedom to explore timeless fashion pieces that bring personality and nostalgia to your spring wardrobe.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Statement Sleeves &#9733;</h2>\r\n        <p>Statement sleeves have been all the rage for a few seasons now, and they’re sticking around for spring 2025. From puffed-up shoulders to billowing sleeves, this trend adds drama and style to any outfit.</p>\r\n        <p>How to wear it:</p>\r\n        <ul>\r\n            <li>Try a <strong>puff sleeve blouse</strong> tucked into high-waisted trousers or a pencil skirt.</li>\r\n            <li>Pair a <strong>flowy sleeve dress</strong> with delicate heels or ankle boots for a balanced look.</li>\r\n            <li>Opt for <strong>dramatic sleeves</strong> on blazers or jackets to make a statement in your outfit.</li>\r\n        </ul>\r\n        <p>This trend is all about embracing volume and drama, so don’t be afraid to wear bold, exaggerated sleeves that draw attention and showcase your style.</p>\r\n    </section>\r\n\r\n    <footer>\r\n        <h2>Conclusion</h2>\r\n        <p>Spring 2025 fashion is all about embracing boldness, comfort, and nostalgia. From vibrant colors and pastel shades to relaxed silhouettes and sporty chic, this season’s trends offer something for everyone. Whether you’re drawn to vintage vibes or statement-making details, there are countless ways to refresh your wardrobe. Get ready to experiment with these spring fashion trends and step into the season looking chic, stylish, and confident!</p>\r\n    </footer>', 'spring-fashion-trends-you-need-to-know-about', 13, NULL, '2025-03-04 23:41:57', '2025-03-05 00:11:42', 'Spring 2025 is all about fresh, vibrant styles! From pastel colors to bold patterns, discover the top fashion trends you need to stay on top of this season. Refresh your wardrobe with these must-have pieces and step into spring in style'),
(20, 'How to Style Denim: 5 Looks for Every Occasion', '<header>\r\n        <h1>How to Style Denim: 5 Looks for Every Occasion</h1>\r\n        <p>Denim is a timeless fabric that can be styled in countless ways. Whether you\'re heading to a casual brunch, a business meeting, or a night out, denim is versatile enough to work for any occasion. Here, we’ll show you 5 chic and effortless denim looks that will make you stand out wherever you go. Get ready to elevate your wardrobe with these stylish combinations!</p>\r\n    </header>\r\n\r\n    <section>\r\n        <h2>&#9733; Casual Day Out: Denim Jeans & Graphic Tee &#9733;</h2>\r\n        <p>The perfect look for a laid-back day around town or grabbing coffee with friends, a classic denim pair of jeans combined with a graphic tee is a timeless combination. This look is ideal for effortless style without sacrificing comfort.</p>\r\n        <p>How to style it:</p>\r\n        <ul>\r\n            <li>Pair your <strong>skinny or straight-leg jeans</strong> with a fun graphic tee for a casual vibe.</li>\r\n            <li>Opt for a pair of <strong>white sneakers</strong> or chunky loafers to complete the look.</li>\r\n            <li>Add a crossbody bag or a backpack for a practical yet stylish accessory.</li>\r\n        </ul>\r\n        <p>This look is all about comfort and individuality, so don’t be afraid to experiment with different graphic designs or playful colors.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Business Casual: Dark Denim & Blazer &#9733;</h2>\r\n        <p>Denim doesn’t have to be limited to casual wear. You can dress up your denim for business meetings or a day at the office by choosing a dark wash and pairing it with a sharp blazer.</p>\r\n        <p>How to style it:</p>\r\n        <ul>\r\n            <li>Choose <strong>dark indigo or black denim</strong> for a polished, professional look.</li>\r\n            <li>Pair with a <strong>blazer</strong> (either in classic black or a muted tone like gray or navy).</li>\r\n            <li>Wear a tucked-in blouse or a button-down shirt to keep the look sharp.</li>\r\n            <li>Finish with <strong>sleek heels</strong> or polished flats for a refined touch.</li>\r\n        </ul>\r\n        <p>This business casual look is ideal for office environments where you want to look stylish yet professional.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Date Night: Denim Skirt & Feminine Top &#9733;</h2>\r\n        <p>For a night out with that special someone, a denim skirt paired with a feminine blouse or top strikes the perfect balance between flirty and fashionable. It’s a chic look that’s both comfortable and sophisticated.</p>\r\n        <p>How to style it:</p>\r\n        <ul>\r\n            <li>Choose a <strong>high-waisted denim skirt</strong> that hits just above the knee for a flattering silhouette.</li>\r\n            <li>Pair it with a <strong>soft blouse</strong>, such as a puff-sleeve top or a lace blouse, for a touch of romance.</li>\r\n            <li>Slip on a pair of <strong>strappy sandals</strong> or <strong>ankle boots</strong> for added style.</li>\r\n            <li>Add delicate jewelry like a dainty necklace or hoop earrings to complete the look.</li>\r\n        </ul>\r\n        <p>This date night outfit is perfect for a romantic dinner, a casual evening event, or a fun night out with friends.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Weekend Getaway: Denim Jacket & Maxi Dress &#9733;</h2>\r\n        <p>When you\'re heading out for a weekend getaway or a day trip, a <strong>denim jacket</strong> over a <strong>maxi dress</strong> is an ideal way to stay stylish and comfortable. This look works perfectly for a variety of occasions, from sightseeing to casual dining.</p>\r\n        <p>How to style it:</p>\r\n        <ul>\r\n            <li>Opt for a <strong>flowy maxi dress</strong> in a neutral or floral print for a relaxed vibe.</li>\r\n            <li>Throw on a classic <strong>denim jacket</strong> for layering, especially on cooler evenings.</li>\r\n            <li>Pair with <strong>comfortable sneakers</strong> or casual sandals for easy movement.</li>\r\n            <li>Complete the look with a wide-brimmed hat or sunglasses for extra style.</li>\r\n        </ul>\r\n        <p>This weekend getaway look is a versatile, easy-to-wear option that will take you from a day of exploring to an evening of casual dining.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Evening Out: Denim Jumpsuit & Statement Accessories &#9733;</h2>\r\n        <p>For an evening out or a special event, a <strong>denim jumpsuit</strong> is the perfect way to mix edgy with elegant. By choosing the right accessories, you can turn this casual fabric into a chic, stylish outfit that’s perfect for a night out on the town.</p>\r\n        <p>How to style it:</p>\r\n        <ul>\r\n            <li>Look for a <strong>tailored denim jumpsuit</strong> that hugs your curves in all the right places.</li>\r\n            <li>Pair it with <strong>statement earrings</strong> or a chunky necklace to add glamour.</li>\r\n            <li>Wear a pair of <strong>high-heeled sandals</strong> or <strong>ankle boots</strong> to elevate the look.</li>\r\n            <li>Add a sleek <strong>clutch bag</strong> or crossbody to complete the ensemble.</li>\r\n        </ul>\r\n        <p>This evening look gives you the chance to experiment with denim in a way that’s both bold and sophisticated.</p>\r\n    </section>\r\n\r\n    <footer>\r\n        <h2>Conclusion</h2>\r\n        <p>Denim is one of the most versatile fabrics in fashion, and with the right styling, it can work for any occasion. Whether you’re dressing up for a business meeting, going on a romantic date, or simply enjoying a weekend getaway, denim offers endless possibilities for fashionable looks. The key is to choose the right type of denim, pair it with complementary pieces, and accessorize to elevate the overall vibe. With these 5 stylish denim looks, you\'ll be ready to conquer any event in style!</p>\r\n    </footer>', 'how-to-style-denim-5-looks-for-every-occasion', 13, NULL, '2025-03-04 23:42:19', '2025-03-05 00:10:18', 'Denim is a versatile wardrobe staple. From casual weekends to office wear, discover 5 stylish denim looks for every occasion. Whether it’s a classic jean jacket or tailored denim trousers, these outfits will elevate your style for any event!'),
(21, 'Must-Have Accessories for Fall 2025', '<header>\r\n        <h1>Must-Have Accessories for Fall 2025</h1>\r\n        <p>As we enter the crisp and cozy season of autumn, it\'s time to layer up and make the most of the changing weather. \r\n        Accessories play a pivotal role in making your fall wardrobe pop, adding style, warmth, and functionality. From statement scarves to oversized bags, \r\n        here’s a list of the top must-have accessories for Fall 2025 that will keep you fashionable and prepared for the cooler months ahead.</p>\r\n    </header>\r\n\r\n    <section>\r\n        <h2>&#9733; Chunky Scarves &#9733;</h2>\r\n        <p>Nothing screams fall fashion like a <strong>chunky scarf</strong>. These cozy essentials are not only practical for staying warm but also add a stylish touch to any outfit. \r\n        For Fall 2025, expect to see oversized scarves in a variety of textures, colors, and patterns.</p>\r\n        <p>Popular choices include:</p>\r\n        <ul>\r\n            <li>Chunky knit scarves in neutral tones like beige, gray, and brown.</li>\r\n            <li>Bold plaid prints that give off a classic fall vibe.</li>\r\n            <li>Color-blocked scarves that make a statement with vibrant hues.</li>\r\n        </ul>\r\n        <p>These scarves pair well with sweaters, jackets, and even casual t-shirts. Whether you\'re layering it over a trench coat or wrapping it around your neck with a loose blouse, the chunky scarf is the perfect accessory for Fall 2025.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Leather Gloves &#9733;</h2>\r\n        <p>When the weather starts to turn chilly, <strong>leather gloves</strong> are a must-have accessory for Fall 2025. Not only do they keep your hands warm, but they also add an element of sophistication to your fall wardrobe.</p>\r\n        <p>Opt for:</p>\r\n        <ul>\r\n            <li>Classic black or brown leather gloves for a timeless look.</li>\r\n            <li>Touchscreen-friendly gloves to keep your devices functional in the cold.</li>\r\n            <li>Gloves with intricate stitching or bold embellishments to make a fashion statement.</li>\r\n        </ul>\r\n        <p>Leather gloves are incredibly versatile and pair perfectly with a wide range of outerwear, from winter coats to leather jackets. They’re an elegant way to add refinement to any autumn look.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Oversized Tote Bags &#9733;</h2>\r\n        <p>The oversized <strong>tote bag</strong> continues to be one of the most practical and stylish accessories for Fall 2025. Whether you\'re heading to work, running errands, or enjoying a weekend getaway, a spacious tote will keep your essentials organized and easily accessible.</p>\r\n        <p>This fall, the trend is all about bold, statement-making bags. Look for:</p>\r\n        <ul>\r\n            <li>Structured leather totes in earthy tones like camel, olive, and rust.</li>\r\n            <li>Totes with large logos or artistic prints for a fashion-forward look.</li>\r\n            <li>Eco-friendly totes made from recycled materials, perfect for the sustainability-conscious fashionista.</li>\r\n        </ul>\r\n        <p>Oversized tote bags are not only functional but also effortlessly chic. They can be paired with any fall outfit, whether it\'s a casual sweater and jeans or a tailored trench coat and boots.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Statement Hats &#9733;</h2>\r\n        <p>As the weather cools down, it\'s time to top off your outfits with a <strong>statement hat</strong>. From fedoras to wide-brimmed hats, this fall accessory is designed to elevate your look while keeping you warm.</p>\r\n        <p>In Fall 2025, look for:</p>\r\n        <ul>\r\n            <li>Wide-brimmed wool hats in deep colors like maroon, mustard, and forest green.</li>\r\n            <li>Felt fedoras with unique embellishments like feathers or metallic details.</li>\r\n            <li>Bucket hats making a comeback in plaid, houndstooth, and corduroy materials.</li>\r\n        </ul>\r\n        <p>Hats are the ultimate accessory to complete a fall outfit. Pair them with trench coats, oversized sweaters, or a chic leather jacket to instantly transform your look.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Chunky Boots &#9733;</h2>\r\n        <p>Another key accessory for Fall 2025 is the <strong>chunky boot</strong>. These boots not only provide essential comfort and warmth, but they also offer an edgy vibe that’s perfect for the season.</p>\r\n        <p>For fall 2025, the focus will be on:</p>\r\n        <ul>\r\n            <li>Chunky combat boots with thick soles and bold laces.</li>\r\n            <li>Platform ankle boots that combine height with comfort.</li>\r\n            <li>Utility boots with buckles, zippers, and metal accents for a tough yet fashionable look.</li>\r\n        </ul>\r\n        <p>Chunky boots can be paired with dresses, skirts, jeans, or leggings for a stylish and functional fall outfit. They’ll keep your feet warm and stylish as you navigate through autumn’s unpredictable weather.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Silk and Velvet Scarves &#9733;</h2>\r\n        <p>In addition to the chunky knit scarves, <strong>silk</strong> and <strong>velvet scarves</strong> will be an essential accessory for Fall 2025. These luxurious fabrics elevate any outfit, adding a sense of richness and elegance to your look.</p>\r\n        <p>For a sophisticated look, choose:</p>\r\n        <ul>\r\n            <li>Silk scarves with floral prints or abstract designs for a feminine touch.</li>\r\n            <li>Velvet scarves in deep jewel tones like emerald, sapphire, and burgundy.</li>\r\n            <li>Scarves with subtle metallic threading to catch the light and add dimension to your outfit.</li>\r\n        </ul>\r\n        <p>These scarves are perfect for wearing with tailored coats or draped over a sweater to add texture and color. They’re especially great for evening wear when you want to make a stylish statement.</p>\r\n    </section>\r\n\r\n    <section>\r\n        <h2>&#9733; Layered Necklaces &#9733;</h2>\r\n        <p>In the accessories department, <strong>layered necklaces</strong> are another must-have for Fall 2025. Layering different necklace lengths and styles allows you to create a personalized look that reflects your unique style.</p>\r\n        <p>This season, try:</p>\r\n        <ul>\r\n            <li>Gold or silver layered necklaces that add a touch of elegance to any outfit.</li>\r\n            <li>Chunky chain necklaces mixed with delicate, minimalist pieces.</li>\r\n            <li>Necklaces with pendants or charms that offer a bit of symbolism or personal flair.</li>\r\n        </ul>\r\n        <p>Layered necklaces pair wonderfully with cozy turtlenecks, button-down shirts, or sweater dresses. They also add a modern touch to your overall fall aesthetic.</p>\r\n    </section>\r\n\r\n    <footer>\r\n        <h2>Conclusion</h2>\r\n        <p>As you prepare your fall wardrobe for 2025, make sure to incorporate these must-have accessories that will elevate your look and keep you stylish throughout the season. Whether you\'re wrapping up in a chunky scarf, carrying a bold tote, or stepping out in chic boots, the accessories you choose can make all the difference in creating an effortlessly fashionable fall style.</p>\r\n        <p>From functional to fashionable, these accessories are essential for embracing fall in all its cozy, colorful glory. Mix and match to express your personal style, and remember that the right accessories can make any outfit feel complete!</p>\r\n    </footer>', 'must-have-accessories-for-fall-2025', 13, NULL, '2025-03-04 23:42:45', '2025-03-05 00:09:27', '\"Fall 2025 is here with must-have accessories like cozy scarves, chic hats, and statement boots. These stylish pieces will keep you warm and fashionable all season long. Don’t miss out on the top trends for autumn!');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `small_description` mediumtext DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `original_price` int(11) DEFAULT NULL,
  `selling_price` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `trending` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1=trending,0=not-trending',
  `featured` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1 = featured, 0 = not featured',
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1=hidden,0=visible',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `name`, `slug`, `brand`, `small_description`, `description`, `original_price`, `selling_price`, `quantity`, `trending`, `featured`, `status`, `meta_title`, `meta_keyword`, `meta_description`, `created_at`, `updated_at`) VALUES
(68, 15, NULL, 'FC - 701', 'fc-701', NULL, 'FC - 701', 'FC - 701', NULL, NULL, NULL, 0, 0, 0, 'FC - 701', 'FC - 701', 'FC - 701', '2025-10-31 00:28:13', '2025-10-31 00:28:13'),
(69, 15, NULL, 'FC - 702', 'fc-702', NULL, 'FC - 702', 'FC - 702', NULL, NULL, NULL, 0, 0, 0, 'FC - 702', 'FC - 702', 'FC - 702', '2025-10-31 04:27:50', '2025-10-31 04:27:50'),
(70, 15, NULL, 'FC - 703', 'fc-703', NULL, 'FC - 703', 'FC - 703', NULL, NULL, NULL, 0, 0, 0, 'FC - 703', 'FC - 703', 'FC - 703', '2025-10-31 04:28:48', '2025-10-31 04:28:48'),
(71, 15, NULL, 'FC - 704', 'fc-704', NULL, 'FC - 704', 'FC - 704', NULL, NULL, NULL, 0, 0, 0, 'FC - 704', 'FC - 704', 'FC - 704', '2025-10-31 04:29:31', '2025-10-31 04:29:31'),
(72, 15, NULL, 'FC - 705', 'fc-705', NULL, 'FC - 705', 'FC - 705', NULL, NULL, NULL, 0, 0, 0, 'FC - 705', 'FC - 705', 'FC - 705', '2025-10-31 04:30:07', '2025-10-31 04:30:07'),
(73, 15, NULL, 'FC - 706', 'fc-706', NULL, 'FC - 706', 'FC - 706', NULL, NULL, NULL, 0, 0, 0, 'FC - 706', 'FC - 706', 'FC - 706', '2025-10-31 04:30:42', '2025-10-31 04:30:42'),
(74, 15, NULL, 'FC - 707', 'fc-707', NULL, 'FC - 707', 'FC - 707', NULL, NULL, NULL, 0, 0, 0, 'FC - 707', 'FC - 707', 'FC - 707', '2025-10-31 04:31:21', '2025-10-31 04:31:21'),
(75, 15, NULL, 'FC - 708', 'fc-708', NULL, 'FC - 708', 'FC - 708', NULL, NULL, NULL, 0, 0, 0, 'FC - 708', 'FC - 708', 'FC - 708', '2025-10-31 04:31:55', '2025-10-31 04:31:55'),
(76, 15, NULL, 'FC - 709', 'fc-709', NULL, 'FC - 709', 'FC - 709', NULL, NULL, NULL, 0, 0, 0, 'FC - 709', 'FC - 709', 'FC - 709', '2025-10-31 04:32:55', '2025-10-31 04:32:55'),
(77, 15, NULL, 'FC - 710', 'fc-710', NULL, 'FC - 710', 'FC - 710', NULL, NULL, NULL, 0, 0, 0, 'FC - 710', 'FC - 710', 'FC - 710', '2025-10-31 04:33:38', '2025-10-31 04:33:38'),
(78, 15, NULL, 'FC - 711', 'fc-711', NULL, 'FC - 711', 'FC - 711', NULL, NULL, NULL, 0, 0, 0, 'FC - 711', 'FC - 711', 'FC - 711', '2025-10-31 04:34:12', '2025-10-31 04:34:12'),
(79, 15, NULL, 'FC - 712', 'fc-712', NULL, 'FC - 712', 'FC - 712', NULL, NULL, NULL, 0, 0, 0, 'FC - 712', 'FC - 712', 'FC - 712', '2025-10-31 04:35:16', '2025-10-31 04:35:16'),
(80, 15, NULL, 'FC - 713', 'fc-713', NULL, 'FC - 713', 'FC - 713', NULL, NULL, NULL, 0, 0, 0, 'FC - 713', 'FC - 713', 'FC - 713', '2025-10-31 04:35:52', '2025-10-31 04:35:52'),
(81, 15, NULL, 'FC - 714', 'fc-714', NULL, 'FC - 714', 'FC - 714', NULL, NULL, NULL, 0, 0, 0, 'FC - 714', 'FC - 714', 'FC - 714', '2025-10-31 04:37:20', '2025-10-31 04:37:20'),
(82, 15, NULL, 'FC - 715', 'fc-715', NULL, 'FC - 715', 'FC - 715', NULL, NULL, NULL, 0, 0, 0, 'FC - 715', 'FC - 715', 'FC - 715', '2025-10-31 04:37:44', '2025-10-31 04:37:44'),
(83, 15, NULL, 'FC - 716', 'fc-716', NULL, 'FC - 716', 'FC - 716', NULL, NULL, NULL, 0, 0, 0, 'FC - 716', 'FC - 716', 'FC - 716', '2025-10-31 04:38:27', '2025-10-31 04:38:27'),
(84, 15, NULL, 'FC - 717', 'fc-717', NULL, 'FC - 717', 'FC - 717', NULL, NULL, NULL, 0, 0, 0, 'FC - 717', 'FC - 717', 'FC - 717', '2025-10-31 04:42:10', '2025-10-31 04:42:10'),
(85, 16, NULL, 'FC - 401', 'fc-401', NULL, 'FC - 401', 'FC - 401', NULL, NULL, NULL, 0, 0, 0, 'FC - 401', 'FC - 401', 'FC - 401', '2025-10-31 04:44:24', '2025-10-31 04:44:24'),
(86, 16, NULL, 'FC - 402', 'fc-402', NULL, 'FC - 402', 'FC - 402', NULL, NULL, NULL, 0, 0, 0, 'FC - 402', 'FC - 402', 'FC - 402', '2025-10-31 04:45:58', '2025-10-31 04:45:58'),
(87, 16, NULL, 'FC - 403', 'fc-403', NULL, 'FC - 403', 'FC - 403', NULL, NULL, NULL, 0, 0, 0, 'FC - 403', 'FC - 403', 'FC - 403', '2025-10-31 04:46:58', '2025-10-31 04:46:58'),
(88, 16, NULL, 'FC - 404', 'fc-404', NULL, 'FC - 404', 'FC - 404', NULL, NULL, NULL, 0, 0, 0, 'FC - 404', 'FC - 404', 'FC - 404', '2025-10-31 04:47:23', '2025-10-31 04:47:23'),
(89, 17, NULL, 'FC - 301', 'fc-301', NULL, 'FC - 301', 'FC - 301', NULL, NULL, NULL, 0, 0, 0, 'FC - 301', 'FC - 301', 'FC - 301', '2025-10-31 05:06:39', '2025-10-31 05:06:39'),
(90, 17, NULL, 'FC - 302', 'fc-302', NULL, 'FC - 302', 'FC - 302', NULL, NULL, NULL, 0, 0, 0, 'FC - 302', 'FC - 302', 'FC - 302', '2025-11-11 05:05:54', '2025-11-11 05:05:54'),
(91, 17, NULL, 'FC - 303', 'fc-303', NULL, 'FC - 303', 'FC - 303', NULL, NULL, NULL, 0, 0, 0, 'FC - 303', 'FC - 303', 'FC - 303', '2025-11-11 05:06:19', '2025-11-11 05:06:19'),
(92, 17, NULL, 'FC - 304', 'fc-304', NULL, 'FC - 304', 'FC - 304', NULL, NULL, NULL, 0, 0, 0, 'FC - 304', 'FC - 304', 'FC - 304', '2025-11-11 05:06:50', '2025-11-11 05:06:50'),
(93, 17, NULL, 'FC - 305', 'fc-305', NULL, 'FC - 305', 'FC - 305', NULL, NULL, NULL, 0, 0, 0, 'FC - 305', 'FC - 305', 'FC - 305', '2025-11-11 05:07:12', '2025-11-11 05:07:12'),
(94, 17, NULL, 'FC - 306', 'fc-306', NULL, 'FC - 306', 'FC - 306', NULL, NULL, NULL, 0, 0, 0, 'FC - 306', 'FC - 306', 'FC - 306', '2025-11-11 05:07:36', '2025-11-11 05:07:36'),
(95, 18, NULL, 'FC - 101', 'fc-101', NULL, 'FC - 101', 'FC - 101', NULL, NULL, NULL, 0, 0, 0, 'FC - 101', 'FC - 101', 'FC - 101', '2025-11-11 05:10:30', '2025-11-11 05:10:30'),
(96, 18, NULL, 'FC - 102', 'fc-102', NULL, 'FC - 102', 'FC - 102', NULL, NULL, NULL, 0, 0, 0, 'FC - 102', 'FC - 102', 'FC - 102', '2025-11-11 05:11:29', '2025-11-11 05:11:29'),
(97, 18, NULL, 'FC - 103', 'fc-103', NULL, 'FC - 103', 'FC - 103', NULL, NULL, NULL, 0, 0, 0, 'FC - 103', 'FC - 103', 'FC - 103', '2025-11-11 05:12:00', '2025-11-11 05:12:00'),
(98, 18, NULL, 'FC - 103', 'fc-103', NULL, 'FC - 103', 'FC - 103', NULL, NULL, NULL, 0, 0, 0, 'FC - 103', 'FC - 103', 'FC - 103', '2025-11-11 05:12:00', '2025-11-11 05:12:00'),
(99, 18, NULL, 'FC - 104', 'fc-104', NULL, 'FC - 104', 'FC - 104', NULL, NULL, NULL, 0, 0, 0, 'FC - 104', 'FC - 104', 'FC - 104', '2025-11-11 05:12:40', '2025-11-11 05:12:40'),
(100, 18, NULL, 'FC - 105', 'fc-105', NULL, 'FC - 105', 'FC - 105', NULL, NULL, NULL, 0, 0, 0, 'FC - 105', 'FC - 105', 'FC - 105', '2025-11-11 05:13:04', '2025-11-11 05:13:04'),
(101, 18, NULL, 'FC - 106', 'fc-106', NULL, 'FC - 106', 'FC - 106', NULL, NULL, NULL, 0, 0, 0, 'FC - 106', 'FC - 106', 'FC - 106', '2025-11-11 05:13:48', '2025-11-11 05:13:48'),
(102, 18, NULL, 'FC - 107', 'fc-107', NULL, 'FC - 107', 'FC - 107', NULL, NULL, NULL, 0, 0, 0, 'FC - 107', 'FC - 107', 'FC - 107', '2025-11-11 05:14:11', '2025-11-11 05:14:11'),
(103, 18, NULL, 'FC - 108', 'fc-108', NULL, 'FC - 108', 'FC - 108', NULL, NULL, NULL, 0, 0, 0, 'FC - 108', 'FC - 108', 'FC - 108', '2025-11-11 05:14:37', '2025-11-11 05:14:37'),
(104, 18, NULL, 'FC - 109', 'fc-109', NULL, 'FC - 109', 'FC - 109', NULL, NULL, NULL, 0, 0, 0, 'FC - 109', 'FC - 109', 'FC - 109', '2025-11-11 05:14:58', '2025-11-11 05:14:58'),
(105, 18, NULL, 'FC - 110', 'fc-110', NULL, 'FC - 110', 'FC - 110', NULL, NULL, NULL, 0, 0, 0, 'FC - 110', 'FC - 110', 'FC - 110', '2025-11-11 05:15:21', '2025-11-11 05:15:21'),
(106, 18, NULL, 'FC - 112', 'fc-112', NULL, 'FC - 112', 'FC - 112', NULL, NULL, NULL, 0, 0, 0, 'FC - 112', 'FC - 112', 'FC - 112', '2025-11-11 05:16:20', '2025-11-11 05:16:20'),
(107, 18, NULL, 'FC - 114', 'fc-114', NULL, 'FC - 114', 'FC - 114', NULL, NULL, NULL, 0, 0, 0, 'FC - 114', 'FC - 114', 'FC - 114', '2025-11-11 05:17:29', '2025-11-11 05:17:29'),
(108, 18, NULL, 'FC - 115', 'fc-115', NULL, 'FC - 115', 'FC - 115', NULL, NULL, NULL, 0, 0, 0, 'FC - 115', 'FC - 115', 'FC - 115', '2025-11-11 05:17:54', '2025-11-11 05:17:54'),
(109, 18, NULL, 'FC - 116', 'fc-116', NULL, 'FC - 116', 'FC - 116', NULL, NULL, NULL, 0, 0, 0, 'FC - 116', 'FC - 116', 'FC - 116', '2025-11-11 05:18:26', '2025-11-11 05:18:26'),
(110, 18, NULL, 'FC - 117', 'fc-117', NULL, 'FC - 117', 'FC - 117', NULL, NULL, NULL, 0, 0, 0, 'FC - 117', 'FC - 117', 'FC - 117', '2025-11-11 05:18:50', '2025-11-11 05:18:50'),
(111, 18, NULL, 'FC - 118', 'fc-118', NULL, 'FC - 118', 'FC - 118', NULL, NULL, NULL, 0, 0, 0, 'FC - 118', 'FC - 118', 'FC - 118', '2025-11-11 05:19:30', '2025-11-11 05:19:30'),
(112, 18, NULL, 'FC - 119', 'fc-119', NULL, 'FC - 119', 'FC - 119', NULL, NULL, NULL, 0, 0, 0, 'FC - 119', 'FC - 119', 'FC - 119', '2025-11-11 05:20:55', '2025-11-11 05:20:55'),
(113, 18, NULL, 'FC - 120', 'fc-120', NULL, 'FC - 120', 'FC - 120', NULL, NULL, NULL, 0, 0, 0, 'FC - 120', 'FC - 120', 'FC - 120', '2025-11-11 05:21:19', '2025-11-11 05:21:19'),
(114, 18, NULL, 'FC - 121', 'fc-121', NULL, 'FC - 121', 'FC - 121', NULL, NULL, NULL, 0, 0, 0, 'FC - 121', 'FC - 121', 'FC - 121', '2025-11-11 05:29:19', '2025-11-11 05:29:19'),
(115, 18, NULL, 'FC - 122', 'fc-122', NULL, 'FC - 122', 'FC - 122', NULL, NULL, NULL, 0, 0, 0, 'FC - 122', 'FC - 122', 'FC - 122', '2025-11-11 05:29:43', '2025-11-11 05:29:43'),
(116, 19, NULL, 'FC - 501', 'fc-501', NULL, 'FC - 501', 'FC - 501', NULL, NULL, NULL, 0, 0, 0, 'FC - 501', 'FC - 501', 'FC - 501', '2025-11-11 05:31:02', '2025-11-11 05:31:02'),
(117, 19, NULL, 'FC - 502', 'fc-502', NULL, 'FC - 502', 'FC - 502', NULL, NULL, NULL, 0, 0, 0, 'FC - 502', 'FC - 502', 'FC - 502', '2025-11-11 05:31:28', '2025-11-11 05:31:28'),
(118, 20, NULL, 'FC - 201', 'fc-201', NULL, 'FC - 201', 'FC - 201', NULL, NULL, NULL, 0, 0, 0, 'FC - 201', 'FC - 201', 'FC - 201', '2025-11-11 05:33:29', '2025-11-11 05:33:29'),
(119, 20, NULL, 'FC - 202', 'fc-202', NULL, 'FC - 202', 'FC - 202', NULL, NULL, NULL, 0, 0, 0, 'FC - 202', 'FC - 202', 'FC - 202', '2025-11-11 05:33:55', '2025-11-11 05:33:55'),
(120, 20, NULL, 'FC - 203', 'fc-203', NULL, 'FC - 203', 'FC - 203', NULL, NULL, NULL, 0, 0, 0, 'FC - 203', 'FC - 203', 'FC - 203', '2025-11-11 05:34:17', '2025-11-11 05:34:17'),
(121, 20, NULL, 'FC - 204', 'fc-204', NULL, 'FC - 204', 'FC - 204', NULL, NULL, NULL, 0, 0, 0, 'FC - 204', 'FC - 204', 'FC - 204', '2025-11-11 05:34:47', '2025-11-11 05:34:47'),
(122, 20, NULL, 'FC - 205', 'fc-205', NULL, 'FC - 205', 'FC - 205', NULL, NULL, NULL, 0, 0, 0, 'FC - 205', 'FC - 205', 'FC - 205', '2025-11-11 05:35:15', '2025-11-11 05:35:15'),
(123, 20, NULL, 'FC - 206', 'fc-206', NULL, 'FC - 206', 'FC - 206', NULL, NULL, NULL, 0, 0, 0, 'FC - 206', 'FC - 206', 'FC - 206', '2025-11-11 05:35:35', '2025-11-11 05:35:35'),
(124, 20, NULL, 'FC - 207', 'fc-207', NULL, 'FC - 207', 'FC - 207', NULL, NULL, NULL, 0, 0, 0, 'FC - 207', 'FC - 207', 'FC - 207', '2025-11-11 05:36:05', '2025-11-11 05:36:05'),
(125, 20, NULL, 'FC - 208', 'fc-208', NULL, 'FC - 208', 'FC - 208', NULL, NULL, NULL, 0, 0, 0, 'FC - 208', 'FC - 208', 'FC - 208', '2025-11-11 05:36:31', '2025-11-11 05:36:31'),
(126, 20, NULL, 'FC - 209', 'fc-209', NULL, 'FC - 209', 'FC - 209', NULL, NULL, NULL, 0, 0, 0, 'FC - 209', 'FC - 209', 'FC - 209', '2025-11-11 05:36:54', '2025-11-11 05:36:54'),
(127, 20, NULL, 'FC - 210', 'fc-210', NULL, 'FC - 210', 'FC - 210', NULL, NULL, NULL, 0, 0, 0, 'FC - 210', 'FC - 210', 'FC - 210', '2025-11-11 05:37:15', '2025-11-11 05:37:15');

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE `product_colors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `color_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `created_at`, `updated_at`) VALUES
(500, 68, 'uploads/products/17618905191.jpg', '2025-10-31 00:31:59', '2025-10-31 00:31:59'),
(501, 68, 'uploads/products/17618941251.png', '2025-10-31 01:32:05', '2025-10-31 01:32:05'),
(502, 69, 'uploads/products/17619046701.jpg', '2025-10-31 04:27:50', '2025-10-31 04:27:50'),
(503, 70, 'uploads/products/17619047281.jpg', '2025-10-31 04:28:48', '2025-10-31 04:28:48'),
(504, 71, 'uploads/products/17619047711.jpg', '2025-10-31 04:29:31', '2025-10-31 04:29:31'),
(505, 72, 'uploads/products/17619048071.jpg', '2025-10-31 04:30:07', '2025-10-31 04:30:07'),
(506, 73, 'uploads/products/17619048421.jpg', '2025-10-31 04:30:42', '2025-10-31 04:30:42'),
(507, 74, 'uploads/products/17619048811.jpg', '2025-10-31 04:31:21', '2025-10-31 04:31:21'),
(508, 75, 'uploads/products/17619049151.jpg', '2025-10-31 04:31:55', '2025-10-31 04:31:55'),
(509, 76, 'uploads/products/17619049751.jpg', '2025-10-31 04:32:55', '2025-10-31 04:32:55'),
(510, 77, 'uploads/products/17619050181.jpg', '2025-10-31 04:33:38', '2025-10-31 04:33:38'),
(511, 78, 'uploads/products/17619050521.jpg', '2025-10-31 04:34:12', '2025-10-31 04:34:12'),
(512, 79, 'uploads/products/17619051161.jpg', '2025-10-31 04:35:16', '2025-10-31 04:35:16'),
(513, 80, 'uploads/products/17619051521.jpg', '2025-10-31 04:35:52', '2025-10-31 04:35:52'),
(514, 81, 'uploads/products/17619052401.jpg', '2025-10-31 04:37:20', '2025-10-31 04:37:20'),
(515, 82, 'uploads/products/17619052641.jpg', '2025-10-31 04:37:44', '2025-10-31 04:37:44'),
(516, 83, 'uploads/products/17619053071.jpg', '2025-10-31 04:38:27', '2025-10-31 04:38:27'),
(517, 84, 'uploads/products/17619055301.jpg', '2025-10-31 04:42:10', '2025-10-31 04:42:10'),
(518, 85, 'uploads/products/17619056641.png', '2025-10-31 04:44:24', '2025-10-31 04:44:24'),
(519, 86, 'uploads/products/17619057591.png', '2025-10-31 04:45:59', '2025-10-31 04:45:59'),
(520, 87, 'uploads/products/17619058181.png', '2025-10-31 04:46:58', '2025-10-31 04:46:58'),
(521, 88, 'uploads/products/17619058431.png', '2025-10-31 04:47:23', '2025-10-31 04:47:23'),
(522, 89, 'uploads/products/17619069991.png', '2025-10-31 05:06:39', '2025-10-31 05:06:39'),
(523, 90, 'uploads/products/17628573541.png', '2025-11-11 05:05:54', '2025-11-11 05:05:54'),
(524, 91, 'uploads/products/17628573791.png', '2025-11-11 05:06:19', '2025-11-11 05:06:19'),
(525, 92, 'uploads/products/17628574101.png', '2025-11-11 05:06:50', '2025-11-11 05:06:50'),
(526, 93, 'uploads/products/17628574321.png', '2025-11-11 05:07:12', '2025-11-11 05:07:12'),
(527, 94, 'uploads/products/17628574561.png', '2025-11-11 05:07:36', '2025-11-11 05:07:36'),
(528, 95, 'uploads/products/17628576301.png', '2025-11-11 05:10:30', '2025-11-11 05:10:30'),
(529, 96, 'uploads/products/17628576891.png', '2025-11-11 05:11:29', '2025-11-11 05:11:29'),
(530, 97, 'uploads/products/17628577201.png', '2025-11-11 05:12:00', '2025-11-11 05:12:00'),
(531, 98, 'uploads/products/17628577201.png', '2025-11-11 05:12:00', '2025-11-11 05:12:00'),
(532, 99, 'uploads/products/17628577601.png', '2025-11-11 05:12:40', '2025-11-11 05:12:40'),
(533, 100, 'uploads/products/17628577841.png', '2025-11-11 05:13:04', '2025-11-11 05:13:04'),
(534, 101, 'uploads/products/17628578281.png', '2025-11-11 05:13:48', '2025-11-11 05:13:48'),
(535, 102, 'uploads/products/17628578511.png', '2025-11-11 05:14:11', '2025-11-11 05:14:11'),
(536, 103, 'uploads/products/17628578771.png', '2025-11-11 05:14:37', '2025-11-11 05:14:37'),
(537, 104, 'uploads/products/17628578981.png', '2025-11-11 05:14:59', '2025-11-11 05:14:59'),
(538, 105, 'uploads/products/17628579211.png', '2025-11-11 05:15:21', '2025-11-11 05:15:21'),
(539, 106, 'uploads/products/17628579801.png', '2025-11-11 05:16:20', '2025-11-11 05:16:20'),
(540, 107, 'uploads/products/17628580491.png', '2025-11-11 05:17:29', '2025-11-11 05:17:29'),
(541, 108, 'uploads/products/17628580741.png', '2025-11-11 05:17:54', '2025-11-11 05:17:54'),
(542, 109, 'uploads/products/17628581061.png', '2025-11-11 05:18:26', '2025-11-11 05:18:26'),
(543, 110, 'uploads/products/17628581301.png', '2025-11-11 05:18:50', '2025-11-11 05:18:50'),
(544, 111, 'uploads/products/17628581701.png', '2025-11-11 05:19:30', '2025-11-11 05:19:30'),
(545, 112, 'uploads/products/17628582551.png', '2025-11-11 05:20:55', '2025-11-11 05:20:55'),
(546, 113, 'uploads/products/17628582791.png', '2025-11-11 05:21:19', '2025-11-11 05:21:19'),
(547, 114, 'uploads/products/17628587591.png', '2025-11-11 05:29:19', '2025-11-11 05:29:19'),
(548, 115, 'uploads/products/17628587831.png', '2025-11-11 05:29:43', '2025-11-11 05:29:43'),
(549, 116, 'uploads/products/17628588621.png', '2025-11-11 05:31:02', '2025-11-11 05:31:02'),
(550, 117, 'uploads/products/17628588881.png', '2025-11-11 05:31:28', '2025-11-11 05:31:28'),
(551, 118, 'uploads/products/17628590091.png', '2025-11-11 05:33:29', '2025-11-11 05:33:29'),
(552, 119, 'uploads/products/17628590351.png', '2025-11-11 05:33:55', '2025-11-11 05:33:55'),
(553, 120, 'uploads/products/17628590571.png', '2025-11-11 05:34:17', '2025-11-11 05:34:17'),
(554, 121, 'uploads/products/17628590871.png', '2025-11-11 05:34:47', '2025-11-11 05:34:47'),
(555, 122, 'uploads/products/17628591151.png', '2025-11-11 05:35:15', '2025-11-11 05:35:15'),
(556, 123, 'uploads/products/17628591351.png', '2025-11-11 05:35:35', '2025-11-11 05:35:35'),
(557, 124, 'uploads/products/17628591651.png', '2025-11-11 05:36:05', '2025-11-11 05:36:05'),
(558, 125, 'uploads/products/17628591911.png', '2025-11-11 05:36:31', '2025-11-11 05:36:31'),
(559, 126, 'uploads/products/17628592141.png', '2025-11-11 05:36:54', '2025-11-11 05:36:54'),
(560, 127, 'uploads/products/17628592351.png', '2025-11-11 05:37:15', '2025-11-11 05:37:15');

-- --------------------------------------------------------

--
-- Table structure for table `recommendations`
--

CREATE TABLE `recommendations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `recommended_product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `review` text DEFAULT NULL,
  `approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `order_item_id`, `product_id`, `rating`, `review`, `approved`, `created_at`, `updated_at`) VALUES
(1, 23, 37, 89, 4, 'nice', 1, NULL, '2025-11-03 04:44:30'),
(2, 1, 38, 85, 5, 'very good', 1, NULL, '2025-11-03 04:46:51'),
(3, 23, 37, 89, 5, 'nice', 1, NULL, NULL),
(4, 23, 37, 89, 4, 'good', 1, NULL, NULL),
(5, 2, 38, 85, 3, 'very good', 1, NULL, NULL),
(6, 23, 37, 75, 5, 'very nice', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `website_name` varchar(255) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(500) DEFAULT NULL,
  `meta_description` varchar(500) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `phone1` varchar(255) DEFAULT NULL,
  `phone2` varchar(255) DEFAULT NULL,
  `email1` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `website_name`, `website_url`, `page_title`, `meta_keyword`, `meta_description`, `address`, `phone1`, `phone2`, `email1`, `email2`, `facebook`, `twitter`, `instagram`, `youtube`, `created_at`, `updated_at`, `logo`) VALUES
(1, 'MegaMart', 'http://ecommerce.test/', 'xyz1a', 'Ecommerce1', 'Ecommerce website using laravel livewire', 'rajkot', '9724102264', '9904598373', 'mayurchavda122006@gmail.com', 'mchavda433@rku.ac.in', 'https://www.facebook.com/', 'https://x.com/', 'https://www.instagram.com/', NULL, '2025-01-17 05:11:17', '2025-10-31 03:28:35', 'uploads/logo/1761901115.png');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` mediumtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1=hidden, 0=visible',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Exclusive Deals Just for You!', 'Discover limited-time offers and discounts across all categories. Don’t miss out on unbeatable savings at MegaMart, your one-stop shopping destination.', 'uploads/slider/1738754499.jpg', 0, '2025-01-03 04:33:54', '2025-02-05 05:51:39'),
(4, 'MegaMart\'s Best-Sellers!', 'These top-rated products are flying off the shelves! See what customers are loving and shop our best-sellers for the most popular picks at great prices.', 'uploads/slider/1738754464.jpg', 0, '2025-01-03 04:34:06', '2025-02-05 05:51:04'),
(5, 'Shop the Latest Trends!', 'Stay ahead of the curve with our new arrivals. Browse through the freshest fashion, gadgets, and home essentials—curated for every style and need.', 'uploads/slider/1738754485.jpg', 0, '2025-01-03 04:59:59', '2025-02-05 05:51:25');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) NOT NULL,
  `meta_keyword` varchar(255) NOT NULL,
  `meta_description` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=visible,1=hidden',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `theme_settings`
--

CREATE TABLE `theme_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `primary_color` varchar(255) NOT NULL DEFAULT '#f39c12',
  `secondary_color` varchar(255) NOT NULL DEFAULT '#2ecc71',
  `background_color` varchar(255) NOT NULL DEFAULT '#ecf0f1',
  `button_color` varchar(255) NOT NULL DEFAULT '#3498db',
  `text_color` varchar(255) NOT NULL DEFAULT '#000000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `font_style` varchar(255) NOT NULL DEFAULT 'Roboto'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `theme_settings`
--

INSERT INTO `theme_settings` (`id`, `primary_color`, `secondary_color`, `background_color`, `button_color`, `text_color`, `created_at`, `updated_at`, `font_style`) VALUES
(1, '#C800AC', '#475BC3', '#343440', '#6883A6', '#FFFFFF', '2025-02-12 06:24:11', '2025-02-25 01:43:07', 'Poppins');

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
  `role_as` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=user,1=admin',
  `verification_token` varchar(255) DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `otp_verified_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_as`, `verification_token`, `otp`, `otp_expires_at`, `otp_verified_at`) VALUES
(1, 'mayur', 'mchavda433@rku.ac.in', '2025-01-27 02:09:19', '$2y$12$ZohNADGoGeEpiYkI/ZkDueiuDqCGCWyAkZapWxMdCDm2tK7Abro5S', 'sZ2iFtJnmGzUENYak1vQhyPbcZm3q3WLbDuxxeuG0kcYk2iUAiwVQTuKYspV', '2024-12-28 00:02:13', '2025-01-29 23:15:13', 1, NULL, '950720', '2025-01-29 23:24:36', '2025-01-29 23:15:03'),
(2, 'mayur chavda', 'mayurchavda122006@gmail.com', '2025-01-28 23:28:27', '$2y$12$KXU0FEUo3QrsqlWPm1cERep6sYTnukpfMqsK5hBTQ.UgJVv9WQiP.', 'E24D78cp78UzkUdcPO8MnVcOcmIBBZkZMyCcbwWWQXIcz9lUsFbyGd0zrIr6', '2025-01-03 04:32:21', '2025-01-29 00:18:05', 0, NULL, '660033', '2025-01-29 00:27:52', '2025-01-29 00:18:05'),
(22, 'mohit', 'mbaraiya119@gmail.com', '2025-01-28 23:45:19', '$2y$12$99gVAOkqrXOw4wNY/Co2XOh4QIK/AhPcCfBRLNkbL1gypTKzPkvHS', NULL, '2025-01-28 06:06:18', '2025-01-29 01:29:07', 0, NULL, '178748', '2025-01-29 01:38:50', '2025-01-29 01:29:07'),
(23, 'RUTVA CHAUHAN', 'rutva.chauhan2006@gmail.com', NULL, '$2y$12$g8w.ycRSV5IgRjS3Xe4jCu/T1ETt2PppiEeFgeiae6/hXivskYwLy', NULL, '2025-10-30 02:02:08', '2025-10-30 02:02:08', 1, 'giI5O6ermilxlU5KHhVPC6koErL3aJG0hisUQkDcGC5z38I1nwb0dLG2pio7', NULL, NULL, NULL),
(24, 'admin', 'admin1@gmail.com', NULL, '$2y$12$IDXrwTcol6z4/8wllHDJD.8h.LJEsuJEWrOFFYsjGPYjCgkDHuD2y', NULL, '2025-11-17 00:30:00', '2025-11-17 00:30:00', 1, 'o1GN4jIyXJsqttDrezMMoT82jrniyaushpz7k6eQl9bKhZtweTmbNiPh40gX', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `address` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`id`, `user_id`, `phone`, `pincode`, `address`, `created_at`, `updated_at`) VALUES
(2, 2, '9904598373', '360003', 'rajkot gujrat', '2025-01-21 07:46:24', '2025-01-21 07:46:24'),
(3, 1, '9904598373', '360003', 'rajkot gujrat india', '2025-01-25 04:48:27', '2025-03-03 05:52:31');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(1, 3, 23, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_page_sections`
--
ALTER TABLE `about_page_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brands_subcategory_id_foreign` (`subcategory_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `colors`
--
ALTER TABLE `colors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `location_settings`
--
ALTER TABLE `location_settings`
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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `posts_category_id_foreign` (`category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_colors_product_id_foreign` (`product_id`),
  ADD KEY `product_colors_color_id_foreign` (`color_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `recommendations`
--
ALTER TABLE `recommendations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recommendations_product_id_foreign` (`product_id`),
  ADD KEY `recommendations_recommended_product_id_foreign` (`recommended_product_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_order_item_id_foreign` (`order_item_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subcategories_category_id_foreign` (`category_id`);

--
-- Indexes for table `theme_settings`
--
ALTER TABLE `theme_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_details_user_id_unique` (`user_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_page_sections`
--
ALTER TABLE `about_page_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `colors`
--
ALTER TABLE `colors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `location_settings`
--
ALTER TABLE `location_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=561;

--
-- AUTO_INCREMENT for table `recommendations`
--
ALTER TABLE `recommendations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `theme_settings`
--
ALTER TABLE `theme_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `brands`
--
ALTER TABLE `brands`
  ADD CONSTRAINT `brands_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD CONSTRAINT `product_colors_color_id_foreign` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `product_colors_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recommendations`
--
ALTER TABLE `recommendations`
  ADD CONSTRAINT `recommendations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recommendations_recommended_product_id_foreign` FOREIGN KEY (`recommended_product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_details`
--
ALTER TABLE `user_details`
  ADD CONSTRAINT `user_details_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
