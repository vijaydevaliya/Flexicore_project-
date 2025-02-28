-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 28, 2025 at 09:54 AM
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
-- Database: `megamart`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_page_sections`
--

CREATE TABLE `about_page_sections` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '0=visible,1=hidden',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_id` int NOT NULL,
  `subcategory_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`, `category_id`, `subcategory_id`) VALUES
(1, 'Apple', 'apple', 0, '2025-01-01 00:29:32', '2025-01-31 00:36:22', 11, 1),
(2, 'Samsung', 'samsung', 0, '2025-01-01 00:29:43', '2025-01-31 00:36:17', 11, 1),
(3, 'Oppo', 'oppo', 0, '2025-01-07 06:44:04', '2025-02-02 05:30:29', 11, 4),
(8, 'Oneplus', 'oneplus', 0, '2025-01-30 06:34:45', '2025-01-31 00:36:06', 11, 1),
(9, 'IQOO', 'iqoo', 0, '2025-01-30 23:22:38', '2025-01-31 00:36:00', 11, 1),
(10, 'Realme', 'realme', 0, '2025-01-30 23:38:52', '2025-01-31 00:35:01', 11, 1),
(11, 'Asus', 'asus', 0, '2025-02-02 05:30:59', '2025-02-02 05:30:59', 11, 2),
(13, 'logitech', 'logitech', 0, '2025-02-03 04:12:07', '2025-02-03 05:04:54', 11, 3),
(14, 'Zebronics', 'zebronics', 0, '2025-02-03 04:17:49', '2025-02-03 05:05:26', 11, 3),
(15, 'Firebolt', 'firebolt', 0, '2025-02-03 04:20:44', '2025-02-03 05:08:29', 11, 5),
(16, 'crossbeats', 'crossbeats', 0, '2025-02-03 05:06:33', '2025-02-03 05:08:37', 11, 5),
(17, 'Noise', 'noise', 0, '2025-02-03 05:07:12', '2025-02-03 05:08:48', 11, 4),
(18, 'Boat', 'boat', 0, '2025-02-03 05:07:34', '2025-02-03 05:08:55', 11, 4),
(19, 'Sony', 'sony', 0, '2025-02-03 05:10:02', '2025-02-03 05:10:02', 11, 6),
(20, 'Canon', 'canon', 0, '2025-02-03 05:10:20', '2025-02-03 05:10:20', 11, 6),
(21, 'BOSE', 'bose', 0, '2025-02-03 05:11:18', '2025-02-03 05:11:18', 11, 7),
(22, 'JBL', 'jbl', 0, '2025-02-03 05:11:33', '2025-02-03 05:11:33', 11, 7),
(23, 'Butterfly', 'butterfly', 0, '2025-02-03 09:45:49', '2025-02-03 09:45:49', 12, 8),
(24, 'Prestige ', 'prestige', 0, '2025-02-03 09:52:31', '2025-02-03 09:52:31', 12, 8),
(25, 'Crompton', 'crompton', 0, '2025-02-03 10:02:48', '2025-02-03 10:03:27', 12, 9),
(26, 'Ecovacs', 'ecovacs', 0, '2025-02-03 10:12:48', '2025-02-03 10:12:48', 12, 9),
(27, 'Godrej', 'godrej', 0, '2025-02-03 10:24:33', '2025-02-03 10:24:33', 12, 10),
(28, 'LG', 'lg', 0, '2025-02-03 10:54:33', '2025-02-03 10:54:33', 12, 10),
(29, 'Adorn', 'adorn', 0, '2025-02-03 11:03:00', '2025-02-03 11:03:00', 12, 11),
(30, 'KUMAR INDUSTRIES', 'kumar-industries', 0, '2025-02-03 11:13:50', '2025-02-03 11:13:50', 12, 12),
(31, 'SNEAKARE', 'sneakare', 0, '2025-02-03 11:21:13', '2025-02-03 11:21:13', 12, 13),
(32, 'Bosch', 'bosch', 0, '2025-02-04 00:05:27', '2025-02-04 00:05:27', 13, 14),
(33, 'Stanley', 'stanley', 0, '2025-02-04 00:06:29', '2025-02-04 00:06:29', 13, 14),
(34, 'WD-40', 'wd-40', 0, '2025-02-04 00:16:33', '2025-02-04 00:16:33', 13, 16),
(35, 'Dr. Fixit', 'dr-fixit', 0, '2025-02-04 00:16:53', '2025-02-04 00:16:53', 13, 16),
(36, 'Stanley', 'stanley', 0, '2025-02-04 00:24:25', '2025-02-04 00:24:25', 13, 17),
(37, 'EQUAL', 'equal', 0, '2025-02-04 00:26:08', '2025-02-04 00:26:08', 13, 17),
(38, 'Littmann', 'littmann', 0, '2025-02-04 00:40:42', '2025-02-04 00:40:42', 13, 18),
(39, 'ESAW', 'esaw', 0, '2025-02-04 00:41:10', '2025-02-04 00:41:10', 13, 18),
(40, 'SECUREMENT', 'securement', 0, '2025-02-04 00:54:04', '2025-02-04 00:54:04', 13, 21),
(41, 'GLUN', 'glun', 0, '2025-02-04 01:04:54', '2025-02-04 01:04:54', 13, 20),
(42, 'KYARI', 'kyari', 0, '2025-02-04 04:13:35', '2025-02-04 04:13:35', 14, 22),
(43, 'UGAOO', 'ugaoo', 0, '2025-02-04 04:19:42', '2025-02-04 04:19:42', 14, 22),
(44, 'Snazzy', 'snazzy', 0, '2025-02-04 04:30:16', '2025-02-04 04:30:16', 14, 23),
(45, 'NAYRA', 'nayra', 0, '2025-02-04 04:31:09', '2025-02-04 04:31:09', 14, 23),
(46, 'WAAREE', 'waaree', 0, '2025-02-04 05:16:14', '2025-02-04 05:16:14', 14, 25),
(47, 'Epyz', 'epyz', 0, '2025-02-04 05:17:01', '2025-02-04 05:17:01', 14, 25),
(48, 'UGAOO', 'ugaoo', 0, '2025-02-04 05:36:40', '2025-02-04 05:36:40', 14, 26),
(49, 'TrustBasket', 'trustbasket', 0, '2025-02-04 05:40:53', '2025-02-04 05:40:53', 14, 26),
(50, 'Kraft', 'kraft', 0, '2025-02-04 05:48:29', '2025-02-04 05:48:29', 14, 27),
(51, 'Jakmister', 'jakmister', 0, '2025-02-04 05:48:57', '2025-02-04 05:48:57', 14, 27),
(52, 'DVI', 'dvi', 0, '2025-02-04 06:17:00', '2025-02-04 06:17:00', 14, 28);

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `product_color_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_keyword` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '0=visible,1=hidden',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `meta_title`, `meta_keyword`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(11, 'Electronics', 'electronics', 'Are you searching for the latest and most advanced electronics that meet your personal, professional, or entertainment needs? Look no further than MegaMart, where we offer a vast range of electronics at competitive prices. Whether you\'re in need of headphones, smartwatches, computer accessories, or musical instruments, we have a product to suit your needs.\r\n\r\nAt MegaMart, we pride ourselves on bringing you the best selection of high-quality electronics from renowned brands, all at your fingertips. Explore the latest innovations in technology with a comprehensive list of gadgets that cater to your lifestyle and enhance your experience. Whether you are a tech enthusiast, a musician, a photographer, or a professional seeking the best productivity tools, MegaMart has it all.', 'uploads/category/1738234494.jpg', 'electronics', 'electronics', 'electronics', 0, '2025-01-30 05:24:54', '2025-01-30 05:24:54'),
(12, 'Home & Kitchen', 'home-kitchen', 'Home & Kitchen', 'uploads/category/1738602060.jpeg', 'Home & Kitchen', 'Home & Kitchen', 'Home & Kitchen', 0, '2025-02-03 01:13:50', '2025-02-03 11:31:00'),
(13, 'Tools & More', 'tools-more', 'Tools & More', 'uploads/category/1738646663.jpg', 'Tools & More', 'Tools & More', 'Tools & More', 0, '2025-02-03 23:54:23', '2025-02-03 23:54:23'),
(14, 'Gardening & Solar', 'gardening-solar', 'Gardening & Solar', 'uploads/category/1738652875.jpg', 'Gardening & Solar', 'Gardening & Solar', 'Gardening & Solar', 0, '2025-02-04 01:37:55', '2025-02-04 01:37:55');

-- --------------------------------------------------------

--
-- Table structure for table `colors`
--

CREATE TABLE `colors` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '1=hidden, 0=visible',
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
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `reply` text COLLATE utf8mb4_unicode_ci,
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
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_percentage` decimal(5,2) NOT NULL,
  `upto_price` decimal(10,2) DEFAULT NULL,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `title`, `description`, `discount_percentage`, `upto_price`, `valid_from`, `valid_until`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 'tee', 'ere', 'erew', 121.00, 1212121.00, '2025-02-04 18:00:00', '2025-03-05 18:00:00', 1, '2025-02-20 07:00:49', '2025-02-27 23:29:46');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `location_settings`
--

CREATE TABLE `location_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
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
(63, '2025_02_28_053244_add_refund_columns_to_orders_table', 30);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int NOT NULL,
  `tracking_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pincode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_mode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `coupon_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `refund_status` enum('Pending','Processed','Failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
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
(61, 2, 'MegaMart-EJ4wSwrNzX', 'mayur chavda', 'mayurchavda122006@gmail.com', '9904598373', '360003', 'rajkot gujrat', 'Order Placed', 'Razorpay', 'pay_Q127l9Cy6aFb9o', '2025-02-28 01:04:48', '2025-02-28 01:04:48', NULL, 199.00, NULL, 'Pending', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_color_id` int DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` int NOT NULL,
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
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `subcategory_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `small_description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `original_price` int NOT NULL,
  `selling_price` int NOT NULL,
  `quantity` int NOT NULL,
  `trending` tinyint NOT NULL DEFAULT '0' COMMENT '1=trending,0=not-trending',
  `featured` tinyint NOT NULL DEFAULT '0' COMMENT '1 = featured, 0 = not featured',
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '1=hidden,0=visible',
  `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keyword` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `name`, `slug`, `brand`, `small_description`, `description`, `original_price`, `selling_price`, `quantity`, `trending`, `featured`, `status`, `meta_title`, `meta_keyword`, `meta_description`, `created_at`, `updated_at`) VALUES
(10, 11, 1, 'OnePlus 13R', 'oneplus-13r', 'Oneplus', 'Smarter with OnePlus AI (12GB RAM, 256GB Storage Nebula Noir)\r\n\r\nBrand: OnePlus\r\nOperating System: Android 15\r\nRAM Memory Installed Size: 16 GB\r\nMemory Storage Capacity: 256 GB\r\nScreen Size: 6.78 Inches\r\n\r\nUnlock the power of cutting-edge technology with the OnePlus AI smartphone, designed to enhance your everyday experience. With 16 GB of RAM and a massive 256 GB of storage, this device ensures smooth performance, whether you\'re multitasking or storing your favorite apps, photos, and videos. The 6.78-inch screen provides a large, immersive display perfect for entertainment and productivity. Powered by Android 15, you\'ll enjoy the latest features and optimizations, all housed in the stunning Nebula Noir finish. Stay ahead of the curve with OnePlus AI, making every task smarter and more efficient.', 'OnePlus AI Smartphone (12GB RAM, 256GB Storage Nebula Noir)\r\n\r\nExperience the future of mobile technology with the OnePlus AI, designed to deliver an intelligent, seamless, and incredibly smooth performance. This powerful smartphone is equipped with 16GB of RAM, allowing you to effortlessly multitask between apps, run multiple programs, and enjoy lag-free gaming or video streaming. With a generous 256GB of internal storage, you\'ll have plenty of space to store your favorite apps, photos, music, and videos without worrying about running out of space.\r\n\r\nRunning on the latest Android 15, this OnePlus device takes full advantage of new features and enhanced functionality, ensuring you always stay ahead with the latest advancements in mobile software. The 6.78-inch display offers a breathtaking visual experience with vibrant colors, deep contrasts, and a crisp resolution, making it perfect for gaming, watching videos, or browsing the web.\r\n\r\nThe Nebula Noir color adds a sophisticated and sleek finish to the phone, ensuring it stands out with its stunning design. Whether you\'re using it for professional purposes or as your primary entertainment hub, the OnePlus AI provides all the power you need in one sleek device.\r\n\r\nBut that’s not all – the OnePlus AI is equipped with advanced AI-driven features, improving everything from camera performance to battery life optimization, making this device smarter the more you use it. The enhanced camera system ensures your photos and videos are sharp, clear, and detailed, while the AI features help improve the overall user experience, tailoring the phone’s performance to your usage patterns.\r\n\r\nWith OnePlus’ reputation for building high-performance devices, you can trust that this smartphone is not just built to impress, but also designed for longevity and reliability.\r\n\r\nKey Features:\r\n\r\n16GB RAM: Powerful multitasking capabilities and smooth performance across apps.\r\n256GB Storage: Ample space for all your files, apps, and media.\r\n6.78-inch Display: A large, high-resolution screen for an immersive experience.\r\nAndroid 15 OS: Latest software features, security updates, and performance enhancements.\r\nNebula Noir Finish: A sleek and sophisticated design to match your style.\r\nAI-Powered Features: Smart optimizations for better battery life, camera performance, and overall user experience.\r\nWhether you\'re a tech enthusiast, a photographer, or someone who needs a phone that can keep up with your professional life, the OnePlus AI Smartphone is designed to provide the best in performance, design, and intelligence.', 44999, 42998, 7, 1, 1, 0, 'OnePlus 13R', 'OnePlus 13R', 'OnePlus 13R', '2025-01-30 06:41:48', '2025-02-01 11:07:23'),
(11, 11, 1, 'Samsung Galaxy S25 Ultra 5G', 'samsung-galaxy-s25-ultra-5g', 'Samsung', 'Samsung Galaxy S25 Ultra 5G AI Smartphone (Titanium Silverblue, 12GB RAM, 512GB Storage)<br>\r\n\r\nRAM: 12GB<br>\r\nROM: 512GB<br>\r\n\r\nElevate your mobile experience with the Samsung Galaxy S25 Ultra 5G, featuring 12GB RAM for smooth multitasking and 512GB storage for ample space to store all your files, apps, and media.<br>\r\n\r\nThe 200MP camera lets you capture stunning, high-resolution photos, while the included S Pen offers precision and creativity for those who love to create.<br>\r\n\r\nPowered by Android 15.0 and a Snapdragon CPU (4.47 GHz), this device delivers blazing-fast speed, ensuring seamless performance across all tasks.<br>\r\n\r\nWith long battery life, the Galaxy S25 Ultra ensures you\'re always ready to tackle the day—whether you\'re working, gaming, or capturing memories.<br>\r\n\r\nFinished in a sleek Titanium Silverblue, it’s as stylish as it is powerful.<br>', 'Samsung Galaxy S25 Ultra 5G AI Smartphone<br>\r\n\r\nMeet the Samsung Galaxy S25 Ultra, your true AI companion. Powered by the next-generation Galaxy AI, this smartphone adapts to your needs by learning your usage patterns, anticipating your tasks, and seamlessly connecting your world. With Now Brief, it delivers personalized insights to help you navigate through your day effortlessly.<br>\r\n\r\nWhether you\'re multitasking or handling complex workflows, the Galaxy S25 Ultra ensures smooth, efficient performance across all apps. Its powerful Snapdragon 8 Elite processor offers exceptional speed, while the 12GB RAM and 512GB storage ensure you can handle any task without lag or space concerns.<br>\r\n\r\nFor those who love to create, the 200MP camera with the AI ProVisual Engine provides exceptional quality. Capture stunning photos with versatility—switch seamlessly between Wide, Telephoto, and Ultra Wide lenses to get sharp, detailed images every time. Editing is a breeze with Galaxy’s advanced visual tools, offering professional-level results at your fingertips.<br>\r\n\r\nGamers will love the ultra-smooth, hyper-realistic gameplay, powered by the Snapdragon 8 Elite processor that ensures optimal performance and graphics.<br>\r\n\r\nAll of this is shielded in an ultra-strong titanium frame, paired with Corning Gorilla Armor 2, the toughest glass ever, providing durability and protection like never before.<br>\r\n\r\nThe Galaxy S25 Ultra is not just a smartphone—it\'s your intelligent, powerful, and creative partner in everyday life.<br>', 141999, 129999, 10, 1, 1, 0, 'Samsung Galaxy S25 Ultra 5G', 'Samsung Galaxy S25 Ultra 5G', 'Samsung Galaxy S25 Ultra 5G', '2025-01-30 06:58:17', '2025-01-31 00:21:38'),
(12, 11, 1, 'OnePlus Nord 4 5G', 'oneplus-nord-4-5g', 'Oneplus', 'OnePlus Nord 4 5G (Obsidian Midnight, 8GB RAM, 256GB Storage)<br>\r\n\r\nBrand: OnePlus<br>\r\nOperating System: OxygenOS<br>\r\nRAM: 8GB<br>\r\nCPU Model: Snapdragon<br>\r\nCPU Speed: 2.8 GHz<br>\r\n\r\nThe OnePlus Nord 4 5G offers smooth performance with 8GB of RAM and 256GB of storage to handle all your apps, media, and multitasking needs. Powered by a Snapdragon processor (2.8 GHz) and running on OxygenOS, enjoy a fast, responsive, and immersive experience. Finished in Obsidian Midnight, this device combines style and performance seamlessly.', 'Latest of the 7 Series – Snapdragon 7+ Gen 3<br>\r\nExperience power-optimized performance with Snapdragon 7+ Gen 3 and LPDDR5X memory, designed to handle heavy gaming, seamless multitasking, and on-device AI with ease. Play 5 hours of Battlegrounds Mobile without lag, while juggling 25 apps running in the background and powering AI applications. Expect top-tier performance and smoothness even when tackling the most demanding tasks.<br>\r\n\r\nAI-Centric Photography<br>\r\nRedefine your creativity with AI-driven photography features like AI Best Face to fix blinking or unexpected expressions, AI Eraser to remove photobombers with a single tap, and AI Smart Cutout to create stickers from your images effortlessly.<br>\r\n\r\nAI Productivity<br>\r\nStay ahead with AI-powered productivity tools like Audio Summaries that capture key points from lectures and meetings in a tap. AI Article Summaries help you quickly digest information from webpages and apps by generating concise summaries.<br>\r\n\r\nAI Battery Health Engine<br>\r\nWith cutting-edge AI and hardware optimizations, the Battery Health Engine ensures your battery stays at peak capacity for up to 4 years, providing long-lasting performance with every charge. Easily monitor and optimize settings for maximum longevity.<br>\r\n\r\n5500mAh Battery<br>\r\nEnjoy uninterrupted usage with a massive 5500mAh battery. 5 minutes of charging gives you 5 hours of Prime Video binging, keeping you connected and entertained throughout the day.<br>\r\n\r\n100W SUPERVOOC Fast Charging<br>\r\nExperience unmatched speed with 100W SUPERVOOC Fast Charging. Power up to 100% in just 28 minutes, ensuring you’re always ready to go with a full day of usage.<br>\r\n\r\nSleek, Durable, and Smart Design<br>\r\nThe OnePlus Nord 4 features a metal unibody for exceptional durability and elegance (0.8mm thickness). Rated \"A\" by TÜV SÜD, it guarantees 6 years of system fluency, with 4 Android updates and 6 years of security updates, keeping your device running like new for the long haul.<br>', 32999, 29998, 7, 1, 1, 0, 'OnePlus Nord 4 5G', 'OnePlus Nord 4 5G', 'OnePlus Nord 4 5G', '2025-01-30 07:07:04', '2025-02-20 00:19:41'),
(13, 11, 1, 'iQOO Z9x 5G', 'iqoo-z9x-5g', 'IQOO', 'Here’s a concise description for the iQOO Z9x 5G with <br> tags for line breaks:\r\n\r\niQOO Z9x 5G (Tornado Green, 4GB RAM, 128GB Storage)<br>\r\n\r\nBrand: iQOO<br>\r\nOperating System: Funtouch OS 14 based on Android 14<br>\r\nRAM: 4GB<br>\r\nCPU Model: Snapdragon<br>\r\nCPU Speed: 2.2 GHz<br>\r\n\r\nThe iQOO Z9x 5G offers powerful performance with the Snapdragon 6 Gen 1 chipset and an impressive 560k+ AnTuTu score. Featuring 4GB RAM and 128GB storage, this phone is designed for smooth multitasking and ample space for your apps and media. With a 6000mAh battery and 7.99mm slim design, you get long-lasting power in a sleek form. Enjoy fast charging with 44W FlashCharge for minimal downtime.', 'iQOO Z9x 5G (Tornado Green, 4GB RAM, 128GB Storage)<br>\r\n\r\n<b>Processor:</b> Powered by the advanced 4nm Snapdragon 6 Gen 1 chipset with an impressive 560K+ AnTuTu score, the iQOO Z9x delivers a lag-free smooth experience, ensuring you can easily handle multitasking, gaming, and more without any performance hiccups.<br>\r\n\r\n<b>Battery:</b> The iQOO Z9x comes with a massive 6000mAh ultra-slim battery, designed to last up to 2 full days on a single charge. With 44W FlashCharge, get up to 10 hours of binge-watching with just 30 minutes of charging. Enjoy uninterrupted usage, knowing you’ll have all-day power in a 7.99mm slim design.<br>\r\n\r\n<b>Display:</b> Experience a stunning 6.72-inch display with a 120Hz 7-level adaptive refresh rate for a fluid, smooth viewing experience. The 2408×1080 resolution delivers crisp and vibrant visuals, while 1000 nits high brightness mode (HBM) ensures clear visibility even under direct sunlight. The iQOO Z9x is also IP64 certified, making it resistant to dust and water for added durability.<br>\r\n\r\n<b>Entertainment:</b> Immerse yourself in a truly cinematic experience with dual stereo speakers enhanced by 300% Immersive Audio Booster. Whether you\'re watching movies, playing games, or listening to music, you’ll enjoy rich, high-quality sound that elevates your multimedia experience.<br>\r\n\r\n<b>Operating System:</b> The iQOO Z9x runs on Funtouch OS 14 based on Android 14, providing a smooth and intuitive user interface. Plus, with 2 years of Android updates and 3 years of security updates, your device will stay up-to-date with the latest features and security enhancements.<br>', 17999, 11999, 9, 1, 1, 0, 'iQOO Z9x 5G', 'iQOO Z9x 5G', 'iQOO Z9x 5G', '2025-01-30 23:26:03', '2025-02-02 23:23:06'),
(14, 11, 1, 'Samsung Galaxy S23 Ultra 5G', 'samsung-galaxy-s23-ultra-5g', 'Samsung', '<b>Samsung Galaxy S23 Ultra 5G AI Smartphone (Phantom Black, 12GB RAM, 256GB Storage)</b><br>\r\n\r\nThe Samsung Galaxy S23 Ultra 5G combines powerful performance with sleek design. Equipped with 12GB RAM and 256GB storage, this smartphone is perfect for multitasking and storing all your important data. Powered by the Snapdragon chipset and 3 GHz CPU speed, it ensures smooth performance whether you\'re gaming, working, or capturing stunning photos. Finished in Phantom Black, it’s both elegant and high-performing.<br>', '<b>Experience Galaxy AI</b><br>\r\nUnleash the full potential of Galaxy AI with the Samsung Galaxy S23 Ultra. Effortlessly perfect your photos with Photo Assist, communicate seamlessly across languages with Live Translate, and pick the right tone with Chat Assist. Whether you’re enhancing memories, breaking down language barriers, or ensuring your messages are delivered with the perfect tone, Galaxy AI has you covered, letting you sail through life with ease.<br>\r\n\r\n<b>200MP. Wow-worthy Resolution</b><br>\r\nThe 200MP Wide-angle Camera delivers nearly double the resolution, offering strikingly clear and detailed photos. Zoom in or crop to get a completely new perspective, or leave your shot intact for brilliant, corner-to-corner clarity. Capture every moment in stunning detail with ease.<br>\r\n\r\n<b>Power for Those Who Don’t Pause</b><br>\r\nYour quest for epic mobile gaming is finally over. The Snapdragon 8 Gen 2 Mobile Platform for Galaxy optimizes your device, ensuring silky-smooth gameplay without draining your battery. Experience peak performance as you dive into the latest mobile games with zero lag.<br>\r\n\r\n<b>Note’s Signature Tool Comes Built In</b><br>\r\nThe iconic S Pen, once exclusive to the Galaxy Note series, is now built into the S23 Ultra, bringing the legacy of Note back. Whether you\'re sketching, jotting down notes, or creating digital art, the S Pen makes it effortless and eco-friendly, reducing your reliance on notebooks.<br>\r\n\r\n<b>More Innovation, Less Footprint</b><br>\r\nThe Samsung Galaxy S23 Ultra not only offers cutting-edge innovation but also reduces its environmental impact. Its striking, symmetrical design features eco-conscious materials from the metal frame to the glass finish. Polished with fresh, nature-inspired colors, the S23 Ultra merges beauty and sustainability for a device that’s both sophisticated and eco-friendly.<br>', 149999, 79999, 10, 0, 0, 0, 'Samsung Galaxy S23 Ultra 5G', 'Samsung Galaxy S23 Ultra 5G', 'Samsung Galaxy S23 Ultra 5G', '2025-01-30 23:29:46', '2025-01-31 00:21:30'),
(15, 11, 1, 'Samsung Galaxy M35 5G', 'samsung-galaxy-m35-5g', 'Samsung', '<b>Samsung Galaxy M35 5G (Moonlight Blue, 6GB RAM, 128GB Storage)</b><br>\r\n\r\nThe Samsung Galaxy M35 5G offers a smooth, lag-free experience with 6GB RAM and 128GB storage. Powered by a 2.4 GHz CPU and optimized with Vapour Cooling Chamber, it’s perfect for gaming and multitasking. Enjoy a stunning 120Hz Super AMOLED display and a durable Corning Gorilla Glass Victus+. With a massive 6000mAh battery, you can go longer without worrying about charging.<br>', '<b>Monster Durability & Display</b><br>\r\nThe Samsung Galaxy M35 5G features Corning Gorilla Glass Victus+ for enhanced durability and a 16.83 cm (6.6-inch) Super AMOLED display that offers a stunning FHD+ resolution of 1080 x 2340 pixels. With a 120Hz refresh rate, enjoy smooth, responsive scrolling and vibrant visuals for an immersive viewing experience.<br>\r\n\r\n<b>Monster Processor</b><br>\r\nPowered by the Exynos 1380 processor, the Samsung Galaxy M35 ensures optimal performance with a Vapour Cooling Chamber to keep the device cool during intensive tasks. The phone runs on the latest Android 14 with the One UI 6.1 platform, delivering a smooth and intuitive interface. With a 2.4GHz and 2GHz clock speed on its Octa-Core processor, you’ll experience seamless multitasking and efficient performance.<br>\r\n\r\n<b>Monster Convenience & Security</b><br>\r\nFor added convenience and security, the Samsung Galaxy M35 5G comes with Samsung Wallet for easy Tap & Pay and Knox Security for top-tier protection. You can also look forward to up to 4 generations of Android OS upgrades and 5 years of security updates, ensuring your phone remains up-to-date and secure for years to come.<br>\r\n\r\n<b>Monster Camera</b><br>\r\nCapture every moment in stunning detail with the 50MP (F1.8) Main Wide Angle Camera, 8MP (F2.2) Ultra Wide Angle Camera, and 2MP (F2.4) Macro Angle Camera. With OIS (Optical Image Stabilization) and Nightography features, your photos will remain sharp and vibrant, even in low-light conditions. For selfies, the 13MP (F2.2) Selfie Camera ensures you always look your best. Plus, record videos in Ultra HD (3840 x 2160) resolution at 30fps for crystal-clear, high-quality video.<br>\r\n\r\n<b>Monster Battery</b><br>\r\nPowering the Samsung Galaxy M35 5G is a massive 6000mAh lithium-ion battery (non-removable), providing all-day usage. With C-Type Fast Charging and 25W charging support, you can quickly recharge your phone and get back to what matters most.<br>', 24499, 14999, 10, 1, 0, 0, 'Samsung Galaxy M35 5G', 'Samsung Galaxy M35 5G', 'Samsung Galaxy M35 5G', '2025-01-30 23:36:18', '2025-01-31 00:21:24'),
(16, 11, 1, 'NARZO 70 Turbo 5G', 'narzo-70-turbo-5g', 'Realme', '<b>realme NARZO 70 Turbo 5G (Turbo Yellow, 6GB RAM, 128GB Storage)</b><br>\r\n\r\nThe realme NARZO 70 Turbo 5G offers lightning-fast performance with the Dimensity 7300 Energy 5G Chipset and 6GB RAM, ensuring smooth multitasking and gaming. Featuring a 2.5 GHz CPU speed, this device delivers speed and efficiency. The Turbo Yellow color and motorsports-inspired design add a stylish touch, while the 128GB storage provides ample space for all your apps and media. Running on Android 14, it offers an enhanced user experience.<br>', '<b>Dimensity 7300 Energy 5G Chipset</b><br>\r\nPowering the realme NARZO 70 Turbo 5G is the Dimensity 7300 Energy 5G Chipset, the fastest in its segment, delivering unmatched speed and performance. Dominate your games with an unprecedented 750,000 AnTuTu score, and experience enhanced performance with AI BOOST 2.0, which offers up to 40% smoother gameplay.<br>\r\n\r\n<b>Advanced Cooling System</b><br>\r\nDesigned for peak performance, the realme NARZO 70 Turbo 5G comes with the most sophisticated vapor cooling system in its class. The 9-layer cooling structure and a massive cooling area of 6050mm² ensure that your phone stays cool even during intense gaming sessions, maintaining turbo speeds and comfort.<br>\r\n\r\n<b>92.65% Screen-to-Body Ratio & 120Hz Display</b><br>\r\nEnjoy an immersive viewing experience with the 92.65% screen-to-body ratio and a stunning 120Hz display. Crafted with Pro-XDR technology, the display offers liquid-smooth visuals and deep, vibrant colors, bringing your content to life. The AI Eye Protection technology works in the background to reduce eye strain, providing next-level comfort for long viewing or gaming sessions.<br>\r\n\r\n<b>Ultra-Slim and Comfortable Design</b><br>\r\nDespite housing the advanced cooling system, the realme NARZO 70 Turbo 5G remains ultra-thin, measuring just 7.6mm in thickness and weighing only 185g. This sleek, lightweight design makes it comfortable to hold, ensuring long-lasting comfort during extended use.<br>\r\n\r\n<b>Motorsports-Inspired Design</b><br>\r\nThe motorsports-inspired design of the realme NARZO 70 Turbo 5G brings the concept of extreme speed to life. With an advanced process, the back design captures the dynamic feeling of zipping through the air, offering a sleek, modern aesthetic that is built for speed.<br>', 19999, 16998, 10, 1, 0, 0, 'NARZO 70 Turbo 5G', 'NARZO 70 Turbo 5G', 'NARZO 70 Turbo 5G', '2025-01-30 23:42:27', '2025-01-31 00:21:20'),
(17, 11, 1, 'iQOO 12 5G', 'iqoo-12-5g', 'IQOO', '<b>iQOO 12 5G (Legend, 12GB RAM, 256GB Storage)</b><br>\r\n\r\nThe iQOO 12 5G delivers outstanding performance with 12GB RAM and 256GB storage, perfect for multitasking and storing all your important data. Powered by the Snapdragon chipset with a 3.3 GHz CPU speed, this phone ensures smooth and fast performance for gaming, work, and everything in between. Running on Funtouch OS 14 based on Android 14, it offers a sleek and efficient user experience.<br>', '<b>Powerful Snapdragon 8 Gen 3 Mobile Platform</b><br>\r\nThe iQOO 12 5G is powered by the 3.3 GHz Snapdragon 8 Gen 3 mobile platform, built on a 4nm TSMC process for incredible performance and energy efficiency. Enhanced graphic performance is ensured by the Adreno 750, delivering exceptional visuals for both gaming and media. With LPDDR5X RAM and UFS 4.0 storage, you get faster speeds, smoother multitasking, and ample space for your apps, games, and media.<br>\r\n\r\n<b>Revolutionary Camera Setup</b><br>\r\nCapture stunning, detailed photos with the 50MP Astrography Camera (f/1.68), which features a large 1/1.3\" sensor for incredible low-light performance. The 50MP Ultra-Wide Angle Camera (f/1.20) lets you capture wider shots, while the 64MP 3X Periscope Telephoto Camera (f/2.57) with 100X digital zoom ensures crystal-clear close-ups even from a distance. Whether you\'re capturing expansive landscapes or close-up details, this camera setup has you covered.<br>\r\n\r\n<b>Brightest Display Ever</b><br>\r\nThe iQOO 12 5G features a stunning 6.78\" LTPO AMOLED display with a 144Hz refresh rate for smooth scrolling and gaming. It boasts a 3000 nits peak brightness, making it incredibly vibrant even in direct sunlight. With SGS certification for low blue light, it ensures a more comfortable viewing experience. The 2160Hz PWM dimming uses the persistence of human vision to control display brightness, reducing eye strain during prolonged use.<br>\r\n\r\n<b>Supercomputing Chip Q1 & Enhanced Gaming Features</b><br>\r\nThe Supercomputing chip Q1 ensures lightning-fast processing for all your apps, games, and more. In addition, the symmetrical dual stereo speakers deliver immersive sound, while the 4D Game vibration and large X-axis linear motor enhance the overall gaming experience, making it feel even more real and responsive.<br>\r\n\r\n<b>Long-Lasting Battery & Fast Charging</b><br>\r\nThe iQOO 12 5G comes with a long-lasting battery, easily lasting throughout the day. When you need a charge, the 120W fast charger delivers rapid recharging so you can get back to using your phone without delay.<br>\r\n\r\n<b>IP64 Rating for Durability</b><br>\r\nWith an IP64 rating, the iQOO 12 5G is protected against dust and water, ensuring durability and peace of mind for everyday use.<br>\r\n\r\n<b>Funtouch OS 14 Based on Android 14</b><br>\r\nRunning on Funtouch OS 14, based on Android 14, the iQOO 12 5G offers a smooth, intuitive user interface with numerous enhancements, giving you the best of both functionality and customization.<br>', 59999, 45999, 8, 1, 1, 0, 'iQOO 12 5G', 'iQOO 12 5G', 'iQOO 12 5G', '2025-01-30 23:49:19', '2025-02-01 11:06:24'),
(20, 11, 1, 'iQOO Neo9 Pro 5G', 'iqoo-neo9-pro-5g', 'IQOO', '<b>iQOO 12 5G (Legend, 12GB RAM, 256GB Storage)</b><br>\r\n\r\nThe iQOO 12 5G combines powerful performance with seamless multitasking, featuring 12GB RAM and 256GB storage. Powered by the Snapdragon chipset with 3.2 GHz CPU speed, it ensures fast processing for gaming, work, and everything in between. Running on Funtouch OS 14, based on Android 14, it provides a smooth, responsive user experience.<br>', '<b>Unmatched Performance with Snapdragon 8 Gen 3</b><br>\r\nThe iQOO 12 5G is powered by the 3.3 GHz Snapdragon 8 Gen 3 mobile platform, built on a 4nm TSMC process, offering cutting-edge performance. Coupled with Adreno 750, it delivers enhanced graphics for a visually immersive experience, especially during gaming or media consumption. With LPDDR5X RAM and UFS 4.0 storage, enjoy faster speeds, seamless multitasking, and ample space for all your apps, games, and files.<br>\r\n\r\n<b>Exceptional Camera Setup</b><br>\r\nCapture every moment in stunning detail with the 50MP Astrography Camera (f/1.68), featuring a large 1/1.3\" sensor for superior low-light performance. The 50MP Ultra-Wide Angle Camera (f/1.20) allows you to capture expansive shots, while the 64MP 3X Periscope Telephoto Camera (f/2.57) with 100X digital zoom ensures sharp, detailed photos even at a distance. This powerful camera system enables you to take professional-grade photos in various scenarios, from wide-angle shots to detailed zoomed-in imagery.<br>\r\n\r\n<b>Vibrant & Immersive Display</b><br>\r\nThe iQOO 12 5G boasts the brightest display ever with its 6.78\" 144Hz LTPO AMOLED display that provides a smooth, responsive experience. With an incredible 3000 nits peak brightness, the display remains vibrant even under direct sunlight. SGS certification for low blue light ensures reduced eye strain, while the 2160Hz PWM dimming uses the persistence of human vision to control brightness, offering comfortable, flicker-free viewing.<br>\r\n\r\n<b>Enhanced Gaming Experience</b><br>\r\nFor gamers, the iQOO 12 5G is equipped with the Supercomputing chip Q1, ensuring smooth processing and high-speed performance. The symmetrical dual stereo speakers provide immersive sound, while 4D Game vibration and a large X-axis linear motor take your gaming experience to the next level, offering tactile feedback for a more responsive and realistic experience.<br>\r\n\r\n<b>Fast Charging & Battery Life</b><br>\r\nStay powered throughout the day with a massive battery and enjoy 120W fast charging, which rapidly charges your phone to full capacity, ensuring you\'re always ready to go. Whether for work or play, the iQOO 12 5G offers a fast, reliable battery experience.<br>\r\n\r\n<b>Durability & Protection</b><br>\r\nWith an IP64 rating, the iQOO 12 5G is protected against dust and water under normal use, ensuring that it remains durable and reliable even in challenging conditions.<br>\r\n\r\n<b>Funtouch OS 14 Based on Android 14</b><br>\r\nThe iQOO 12 5G runs on Funtouch OS 14, based on Android 14, providing an intuitive and enhanced user interface with greater customization, smoother performance, and the latest software features.<br>', 39999, 33999, 10, 0, 0, 0, 'iQOO Neo9 Pro 5G', 'iQOO Neo9 Pro 5G', 'iQOO Neo9 Pro 5G', '2025-01-31 01:30:39', '2025-01-31 01:30:39'),
(21, 11, 1, 'Samsung Galaxy S25 Plus 5G', 'samsung-galaxy-s25-plus-5g', 'Samsung', '<b>Samsung Galaxy S25 Plus 5G (12GB RAM + 512GB Storage)</b><br>\r\n\r\nThe Samsung Galaxy S25 Plus 5G combines sleek design and cutting-edge technology, featuring 12GB RAM and 512GB storage for seamless multitasking and plenty of space for all your apps, photos, and videos. Powered by the Snapdragon processor with a 4.47 GHz CPU speed, it ensures smooth, fast performance for everything from gaming to productivity. Running on Android 15.0, this device offers advanced features, multitasking capabilities, and a premium experience.<br>', '<b>Samsung Galaxy S25 Plus 5G (12GB RAM + 512GB Storage)</b><br>\r\n\r\nMeet the Samsung Galaxy S25+, your true AI companion, designed to elevate your mobile experience with cutting-edge technology. Powered by the next chapter of Galaxy AI, the Galaxy S25+ is equipped with multi-modality, allowing it to learn your patterns, anticipate your needs, and connect your world seamlessly. It adapts to your unique lifestyle and enhances your day-to-day tasks with AI-powered personalization. With Now Brief, the phone offers personalized insights, ensuring you\'re always one step ahead in managing your time and tasks.<br>\r\n\r\nNeed to switch between multiple apps or manage complex tasks? The Galaxy S25+ handles it effortlessly, performing seamless actions across apps with blazing speed. Whether you’re gaming, working, or multitasking, the Snapdragon 8 Elite processor ensures smooth performance with a powerful 4.47 GHz CPU speed, delivering top-tier processing power customized specifically for Galaxy devices.<br>\r\n\r\nCapture every moment with the Galaxy S25+’s exceptional camera system. Record incredible HDR video with flawless zoom and effortlessly take epic portraits that highlight your natural skin tones and textures exactly as your eyes see them. Every shot is crisp and vibrant, making your photos and videos more lifelike and immersive.<br>\r\n\r\nCreating content has never been easier. The Galaxy S25+ helps you effortlessly compile your videos and create stunning reels with the Auto Trim feature. AI detects key moments and trims your clips into highlight-ready videos, making it ideal for content creators and anyone looking to share their favorite moments in style.<br>\r\n\r\nPowered by Snapdragon 8 Elite, the Galaxy S25+ offers unparalleled performance with incredible speed and graphics, whether you’re multitasking, gaming, or creating content. With 12GB RAM and 512GB storage, you can rest assured that the phone has ample space and memory to handle all your apps, games, and media files.<br>\r\n\r\nExperience the next generation of mobile technology with the Samsung Galaxy S25+, where innovation meets intelligence for a truly futuristic experience.<br>', 111999, 99999, 6, 1, 1, 0, 'Samsung Galaxy S25 Plus 5G', 'Samsung Galaxy S25 Plus 5G', 'Samsung Galaxy S25 Plus 5G', '2025-01-31 01:37:29', '2025-02-07 22:38:16'),
(22, 11, 1, 'realme GT 7 Pro', 'realme-gt-7-pro', 'Realme', '<b>realme GT 7 Pro (Mars Orange, 12GB+256GB)</b><br>\r\n\r\nThe realme GT 7 Pro is powered by India’s first Snapdragon 8 Elite processor, offering blazing-fast performance and efficient multitasking. With 12GB RAM and 256GB storage, enjoy seamless app switching and plenty of space for your media. Capture stunning images with its 3X periscope flagship camera and experience vibrant visuals on the RealWorld Eco² OLED Plus Display. Running on Android 15, the GT 7 Pro combines power, style, and innovation in one premium package.<br>', '<b>realme GT 7 Pro (Mars Orange, 12GB+256GB)</b><br>\r\n\r\nThe realme GT 7 Pro is a powerhouse designed to deliver unmatched performance and cutting-edge technology. Powered by the 3nm Snapdragon 8 Elite processor, it boasts an impressive 3M AnTuTu score, offering extraordinary speed and responsiveness. Whether you\'re gaming, multitasking, or running demanding applications, this phone handles it all with ease, ensuring smooth and lag-free experiences.<br>\r\n\r\nThe device features a stunning Quad-Curved Display, designed for ultimate ergonomics and an immersive visual experience. This display strikes a perfect balance between hand comfort and cinematic viewing, making it easy to hold while delivering vibrant visuals for an enhanced entertainment experience.<br>\r\n\r\nThe RealWorld Eco² OLED Plus Display takes your viewing to the next level with a natural, eye-friendly screen. The OLED display offers ultra-clear clarity and vibrant colors, even under direct sunlight, ensuring that your content looks beautiful and easy to read in any lighting conditions. The Eco² technology helps reduce power consumption, offering more screen time on a single charge.<br>\r\n\r\nCapture stunning shots with the flagship camera system on the realme GT 7 Pro. Whether above or below water, this camera system lets you explore new worlds and capture pristine, vibrant moments in impeccable detail. It’s designed to help you document your life in ways you’ve never experienced before, capturing every moment with clarity and precision.<br>\r\n\r\nKeeping performance stable and efficient, the realme GT 7 Pro features an advanced cooling system to maintain optimal temperatures, even during extended or intense use. This ensures your device stays cool under pressure, preventing thermal throttling and delivering consistent performance throughout your day.<br>\r\n\r\nPacked with 12GB RAM and 256GB storage, the realme GT 7 Pro offers ample space for all your media, apps, and games, providing smooth performance and quick access to everything you need. Whether you’re a professional content creator, gamer, or just someone who demands top-tier performance, the realme GT 7 Pro offers everything you need in a flagship smartphone.<br>', 69999, 54998, 8, 1, 1, 0, 'realme GT 7 Pro', 'realme GT 7 Pro', 'realme GT 7 Pro', '2025-01-31 02:26:42', '2025-02-05 06:27:23'),
(23, 11, 2, 'ASUS Vivobook S 15 OLED', 'asus-vivobook-s-15-oled', 'Asus', '<b>ASUS Vivobook S 15 OLED (2023)</b><br>  \r\nPowerful and stylish, featuring a <b>13th Gen Intel Core i5-13500H</b> processor for smooth performance.<br>  \r\nEnjoy a stunning <b>15.6\" 2.8K 120Hz OLED display</b> for vibrant visuals.<br>  \r\nEquipped with <b>16GB RAM</b> and <b>512GB SSD</b> for seamless multitasking and fast storage.<br>  \r\nRuns on <b>Windows 11 Home</b> with <b>MS Office 2021</b> pre-installed.<br>  \r\nLightweight at <b>1.7 kg</b>, featuring a <b>Fingerprint Reader</b> and <b>Backlit Keyboard</b>.<br>  \r\nPerfect for professionals and students seeking power and portability.<br>', '<b>Processor:</b> Intel Core i5-13500H Processor (2.6 GHz, 18MB Cache, up to 4.7 GHz, 12 cores, 16 Threads) <br>\r\nThe laptop is equipped with the <b>Intel Core i5-13500H</b> processor, offering an optimal balance of performance and power efficiency. With a base clock speed of <b>2.6 GHz</b> and the ability to turbo boost up to <b>4.7 GHz</b>, this processor ensures smooth multitasking and excellent performance for both work and entertainment. With its <b>12 cores</b> and <b>16 threads</b>, it can handle demanding applications and multitasking with ease.<br><br>\r\n\r\n<b>Memory:</b> 16GB LPDDR5 4800MHz on board <br>\r\nThis device comes with <b>16GB of LPDDR5 RAM</b>, running at a speed of <b>4800 MHz</b>. The on-board memory ensures quick data access and smooth performance when running multiple applications simultaneously or during heavy workloads.<br><br>\r\n\r\n<b>Storage:</b> 512GB M.2 NVMe PCIe 4.0 SSD <br>\r\nThe laptop includes a high-speed <b>512GB M.2 NVMe PCIe 4.0 SSD</b>, providing fast read and write speeds. This storage solution ensures quicker boot times, faster file transfers, and ample space to store all your important files and applications.<br><br>\r\n\r\n<b>Display:</b> 15.6-inch 2.8K OLED Display (2880 x 1620), 120Hz refresh rate, 0.2ms response time <br>\r\nThe laptop features a stunning <b>15.6-inch OLED display</b> with a high resolution of <b>2880 x 1620 pixels</b>, delivering incredible detail and clarity. The 120Hz refresh rate offers smooth visuals, perfect for gaming and media consumption. The <b>0.2ms response time</b> makes it ideal for fast-paced tasks, such as gaming or video editing. Additionally, with a peak brightness of <b>600 nits</b>, this display ensures clear visuals even in bright environments. The display is <b>VESA CERTIFIED HDR True Black 600</b> and offers <b>100% DCI-P3 color gamut</b> for vibrant and accurate colors. The display is also <b>PANTONE validated</b> for color accuracy, providing professional-grade visuals.<br><br>\r\n\r\n<b>Graphics:</b> Integrated Intel Iris Xe Graphics <br>\r\nThe laptop uses integrated <b>Intel Iris Xe Graphics</b>, which provide decent graphical performance for daily tasks, casual gaming, and media consumption. It is designed to balance power efficiency with performance, making it a good option for lightweight gaming and content creation.<br><br>\r\n\r\n<b>Operating System:</b> Windows 11 Home with Lifetime Validity <br>\r\nThis laptop comes pre-installed with <b>Windows 11 Home</b>, offering a smooth and modern user experience with enhanced productivity tools, a redesigned Start Menu, and better multitasking capabilities. It comes with a <b>lifetime validity</b>, ensuring you always have access to the latest updates and features from Microsoft.<br><br>\r\n\r\n<b>Software Included:</b> Pre-installed Office Home and Student 2021, 1-Year McAfee Anti-Virus <br>\r\nThe laptop comes pre-loaded with <b>Office Home and Student 2021</b>, which includes essential applications like Word, Excel, and PowerPoint for productivity. Additionally, a <b>1-year subscription to McAfee Anti-Virus</b> is included, providing comprehensive security to protect your device from online threats.<br><br>', 75890, 106990, 10, 1, 0, 0, 'ASUS Vivobook S 15 OLED', 'ASUS Vivobook S 15 OLED', 'ASUS Vivobook S 15 OLED', '2025-02-03 00:07:44', '2025-02-03 00:49:16'),
(24, 11, 2, 'ASUS ROG Strix G16', 'asus-rog-strix-g16', 'Asus', 'The <b>ASUS ROG Strix G16 (2023)</b> is a powerful gaming laptop designed to deliver exceptional performance. It features a <b>16-inch</b> display with QHD+ resolution and a blazing-fast <b>240Hz refresh rate</b>, perfect for immersive gaming experiences. Powered by the latest <b>Intel Core i9-13980HX 13th Gen processor</b> and equipped with <b>16GB of RAM</b> and an <b>8GB RTX 4060</b> graphics card, it ensures smooth gameplay and multitasking. For storage, it comes with a <b>1TB SSD</b>, offering ample space for games and files. The laptop also boasts a long-lasting <b>90WHr battery</b> for uninterrupted gaming sessions. Running on <b>Windows 11</b> and including <b>Office 2021</b>, it’s ready for both work and play. With its <b>4-zone RGB lighting</b> and sleek <b>Eclipse Gray</b> finish, this laptop also offers a premium, customizable look. Weighing just <b>2.50 kg</b>, it\'s portable and packed with power.<br>', '<b>Processor:</b> Intel Core i9 Processor 14900HX 2.2 GHz (36MB cache, up to 5.8 GHz, 24 cores, 32 threads) enhanced for lag-free performance <br>\r\nThe laptop is powered by the cutting-edge <b>Intel Core i9-14900HX</b> processor, offering exceptional processing power. With a base speed of <b>2.2 GHz</b> and the ability to boost up to an impressive <b>5.8 GHz</b>, this processor delivers ultra-fast performance, making it ideal for demanding tasks like gaming, video editing, and 3D rendering. Featuring <b>24 cores</b> and <b>32 threads</b>, it ensures smooth multitasking without any lag.<br><br>\r\n\r\n<b>Graphics:</b> Dedicated NVIDIA GeForce RTX 4090 GPU 16GB GDDR6 VRAM <br>\r\nFor stunning visuals and smooth frame rates, this laptop comes equipped with the <b>NVIDIA GeForce RTX 4090</b> dedicated graphics card. With <b>16GB of GDDR6 VRAM</b>, it ensures high-end gaming performance and can handle the most graphically intense games and applications with ease. Whether it\'s for gaming or creative work, this GPU delivers exceptional performance.<br><br>\r\n\r\n<b>Memory:</b> 32GB DDR5 with SO-DIMM <br>\r\nThe laptop boasts a massive <b>32GB DDR5</b> of high-speed RAM, ensuring fast data processing and smooth performance even during heavy multitasking or resource-intensive applications. This ample memory allows for quick app switching and efficient handling of large files and projects.<br><br>\r\n\r\n<b>Storage:</b> 2TB PCIe 4.0 NVMe M.2 Performance SSD <br>\r\nStore all your games, files, and media on a lightning-fast <b>2TB PCIe 4.0 NVMe M.2 SSD</b>, which provides exceptional read and write speeds. Whether it\'s for loading large games or transferring data, this SSD offers a seamless experience with ultra-fast performance and ample space for all your data.<br><br>\r\n\r\n<b>Gaming Experience:</b> Play over 100 high-quality PC games, plus new and upcoming blockbusters <br>\r\nWith this laptop, enjoy an extensive library of over 100 high-quality PC games, including top-tier blockbusters like <b>Halo Infinite</b>, <b>Forza Horizon 5</b>, and <b>Age of Empires IV</b>. Plus, with <b>EA Play</b> and a one-month <b>Game Pass</b>, you\'ll have access to a growing catalog of games. Popular titles like <b>Back 4 Blood</b>, <b>Battlefield V</b>, <b>Need for Speed Heat</b>, <b>Microsoft Flight Simulator</b>, and <b>The Sims 4</b> are all available, with new games being added regularly to keep your gaming experience fresh and exciting. <br><br>\r\n\r\n<b>Included Games:</b> Age of Empires IV, Back 4 Blood, Battlefield V, Forza Horizon 5, Halo Infinite*, Knockout City, Microsoft Flight Simulator, Minecraft PC Bundle, Need for Speed Heat, Psychonauts 2, The Sims 4, Titanfall 2, 12 Minutes <br>\r\nDive into a massive selection of games, including fan favorites like <b>Age of Empires IV</b>, <b>Back 4 Blood</b>, <b>Battlefield V</b>, <b>Forza Horizon 5</b>, and <b>Halo Infinite</b>. The library also includes <b>Knockout City</b>, <b>Microsoft Flight Simulator</b>, <b>Minecraft PC Bundle</b>, <b>Need for Speed Heat</b>, <b>Psychonauts 2</b>, <b>The Sims 4</b>, <b>Titanfall 2</b>, and <b>12 Minutes</b>, with more being added all the time.<br>', 179999, 159999, 10, 0, 1, 0, 'ASUS ROG Strix G16', 'ASUS ROG Strix G16', 'ASUS ROG Strix G16', '2025-02-03 01:00:06', '2025-02-03 01:00:06'),
(25, 11, 3, 'Logitech Wireless USB Keyboard and Mouse Set', 'logitech-mk240-nano-wireless-usb-keyboard-and-mouse-set', 'logitech', '<b>The Logitech MK240 Nano Wireless USB Keyboard and Mouse Set</b> offers a sleek, compact design with a vibrant Black/Chartreuse Yellow color combo. <br> It features 12 function keys for easy shortcuts and a 2.4GHz wireless connection for smooth, lag-free performance. <br> With a spill-resistant design and 1000DPI for precise mouse control, this set is perfect for both PC and Mac users. <br> Enjoy comfortable typing and navigation wherever you go, with hassle-free wireless connectivity.', '<b>Spill-resistant design</b> keeps your investment safe. <br> ***Tested under limited conditions (maximum of 60 ml liquid spillage). <br> <b>Plug-and-play wireless</b>: Connect your keyboard and mouse to a single tiny receiver for plug-and-play connectivity up to 10 metres away. <br> *Wireless range may vary due to environmental and computing conditions. <br> <b>Logitech Advanced 2.4 GHz Wireless</b> ensures fast data transmission, no delays or dropouts, and wireless encryption (between keyboard and receiver). <br> <b>36-month keyboard and 12-month mouse battery life</b>, plus auto-sleep and on/off switch. <br> **Battery life may vary based on your use. <br> <b>Make a bold statement</b> on your desk with this space-saving colourful keyboard and comfortable, contoured mouse.', 2095, 1495, 10, 0, 1, 0, 'Logitech MK240 Nano Wireless USB Keyboard and Mouse Set', 'Logitech MK240 Nano Wireless USB Keyboard and Mouse Set', 'Logitech MK240 Nano Wireless USB Keyboard and Mouse Set', '2025-02-03 05:17:11', '2025-02-03 05:20:23'),
(26, 11, 3, 'Zebronics Cyclone Cooling Pad', 'zebronics-cyclone-cooling-pad', 'Zebronics', '<b>Zebronics Cyclone RGB Laptop Cooling Pad</b> with 5 fans provides effective cooling for your laptop. <br> Featuring adjustable fan speed and a USB hub, it ensures optimal performance during extended use. <br> The sleek black and blue design, with a durable metal body, offers both style and functionality. <br> With dimensions of 40.5L x 4.3W x 20.5H cm and weighing just 600 grams, this cooling pad is portable and lightweight, perfect for any workspace.', 'The Zebronics Cyclone RGB Laptop Cooling Pad is designed to keep your laptop cool while adding a stylish flair to your workspace. <br> Featuring 12 RGB effects, it gives the cooling pad a vibrant, customizable look that enhances your setup. <br> The 7-level adjustable height allows you to find the optimal viewing and typing angle for maximum comfort. <br> With 3-level adjustable fan speed, you can fine-tune the airflow based on your cooling needs. <br> The 3 modes to adjust the fans (on/off) give you full control over the cooling system, making it easy to turn the fans on when needed and conserve energy when not in use. <br> The cooling pad also comes with 2 USB ports, allowing you to easily connect other USB devices to your PC without any hassle. With a durable metal build and a sleek black and blue design, this cooling pad is both functional and aesthetically pleasing, offering superior performance and style for your laptop cooling needs.', 2999, 2199, 10, 1, 1, 0, 'Zebronics Cyclone Cooling Pad', 'Zebronics Cyclone Cooling Pad', 'Zebronics Cyclone Cooling Pad', '2025-02-03 05:25:22', '2025-02-03 05:25:22'),
(27, 11, 4, 'Noise Buds N1 Pro', 'noise-buds-n1-pro', 'Noise', '<b>Noise Buds N1 Pro</b> in-ear truly wireless earbuds offer a premium metallic finish and <b>Active Noise Cancellation</b> (up to 30dB) for an immersive listening experience. <br> With <b>60 hours of playtime</b> and <b>Dual Pairing</b>, these earbuds ensure long-lasting usage and easy connection to multiple devices. <br> The <b>Instacharge</b> feature provides 200 minutes of playtime with just a 10-minute charge. <br> Featuring <b>Bluetooth v5.3</b>, these earbuds deliver stable and seamless connectivity, all wrapped in a sleek Chrome Black design.', '<b>Noise Buds N1 Pro</b> in-ear truly wireless earbuds are designed for those who demand superior sound quality and style. <br> With <b>Active Noise Cancellation (ANC) up to 32 dB</b>, these earbuds let you enjoy your playlists without any background disturbances, offering an immersive listening experience. <br> The sleek <b>metallic + chrome finish</b> adds a premium touch, making these earbuds not just functional but also a stylish accessory. <br> Offering <b>up to 60 hours of playtime</b>, these earbuds ensure you’re always ready to enjoy your favorite music, podcasts, or shows. <br> Equipped with an <b>11mm driver</b>, they deliver a dynamic and well-balanced audio experience, perfect for all the audiophiles out there. <br> Enjoy <b>ultra-low latency (up to 40ms)</b> for seamless listening during gaming or binge-watching, ensuring no lag between sound and action. <br> With a <b>quad mic with ENC</b>, your conversations will be crystal clear, removing unnecessary distractions and enhancing voice clarity.', 4999, 1799, 10, 0, 0, 0, 'Noise Buds N1 Pro', 'Noise Buds N1 Pro', 'Noise Buds N1 Pro', '2025-02-03 05:29:34', '2025-02-03 05:29:34'),
(28, 11, 4, 'OPPO Enco Air3 Pro', 'oppo-enco-air3-pro', 'Oppo', '<b>OPPO Enco Air3 Pro</b> True Wireless In-Ear Earbuds feature an industry-first composite bamboo fiber for an eco-friendly and premium sound experience. <br> With <b>49dB Active Noise Cancellation (ANC)</b>, enjoy immersive audio without background distractions. <br> Offering <b>30 hours of playtime</b>, these earbuds are perfect for long listening sessions. <br> The <b>47ms ultra-low latency</b> ensures lag-free sound for gaming and videos. <br> With <b>Fast Charge</b> and Bluetooth 5.3, these earbuds provide quick and reliable connectivity, all wrapped in a sleek white design.', '<b>OPPO Enco Air3 Pro</b> True Wireless In-Ear Earbuds feature the <b>industry-first composite bamboo fiber</b>, innovatively used in the treble dome of the sound unit. This material enhances high-frequency detail and effectively suppresses distortion, delivering a more natural and rich sound. <br> The earbuds are equipped with a <b>12.4 mm large dynamic driver</b> that moves more air than smaller drivers, providing a more dynamic and exciting listening experience. <br> With <b>flagship-grade 49 dB Active Noise Cancellation (ANC)</b>, the earbuds block out unwanted noise in various environments, from home to the office or while on the go. The <b>adaptive ANC</b> automatically adjusts the noise control level to deliver increased comfort and prevent noise enhancement or floor issues. <br> Powered by <b>Bluetooth 5.3</b>, these earbuds offer stable, interference-free connectivity, and <b>smart Bluetooth connectivity</b> lets you pair with two devices simultaneously, eliminating the need to reconnect each time. <br> The <b>47ms ultra-low latency</b> in game mode ensures you hear every detail in real-time, whether it’s the sound of wind or footsteps in a game, giving you a competitive edge. <br> With <b>up to 30 hours of playtime</b>, the OPPO Enco Air3 Pro earbuds keep you entertained for long periods, and with just <b>10 minutes of charging</b>, you get <b>2 hours of listening time</b>, perfect for those on the go.', 7999, 4999, 10, 0, 0, 0, 'OPPO Enco Air3 Pro', 'OPPO Enco Air3 Pro', 'OPPO Enco Air3 Pro', '2025-02-03 05:35:46', '2025-02-03 05:35:46'),
(29, 11, 4, 'boAt Nirvana Ion ANC', 'boat-nirvana-ion-anc', 'Boat', '<b>boAt Nirvana Ion ANC</b> True Wireless In-Ear Earbuds deliver an immersive sound experience with <b>Active Noise Cancellation (~32dB)</b> to block out distractions. <br> Enjoy an impressive <b>120 hours of battery life</b>, perfect for long listening sessions. <br> Featuring <b>Crystal Bionic Sound</b> and <b>4-mic ENx technology</b>, these earbuds ensure crystal-clear audio and enhanced voice clarity. <br> With <b>Bluetooth v5.3</b>, you get stable and seamless connectivity, all housed in a sleek <b>Crystal Black</b> design.', '<b>boAt Nirvana Ion ANC</b> True Wireless In-Ear Earbuds offer a <b>massive 120 hours of playback</b>, with <b>24 hours of playback per charge</b> for extended listening. <br> Experience <b>Crystal Bionic Sound</b> powered by HiFi DSP 5, which supports dual EQ modes: <b>boAt Signature Sound</b> and <b>boAt Balanced Sound</b>, giving you a personalized audio experience. <br> With <b>4-mic ENx Technology</b>, these earbuds ensure <b>clear voice calls</b> by blocking unwanted noise and delivering crystal-clear audio during calls. <br> Enjoy <b>low latency</b> with <b>Beast Mode</b>, offering <b>60ms latency</b> to eliminate any lag during gaming sessions. <br> The <b>In-Ear Detection</b> feature pauses your music when you remove the earbuds and resumes when you place them back in your ears, offering a convenient and seamless experience.', 9990, 1990, 10, 1, 0, 0, 'boAt Nirvana Ion ANC', 'boAt Nirvana Ion ANC', 'boAt Nirvana Ion ANC', '2025-02-03 05:41:24', '2025-02-03 05:41:24');
INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `name`, `slug`, `brand`, `small_description`, `description`, `original_price`, `selling_price`, `quantity`, `trending`, `featured`, `status`, `meta_title`, `meta_keyword`, `meta_description`, `created_at`, `updated_at`) VALUES
(30, 11, 5, 'Fire-Boltt Phoenix Pro Smart Watch', 'fire-boltt-phoenix-pro-smart-watch', 'Firebolt', '<b>Fire-Boltt Phoenix Pro Smart Watch</b> features a <b>1.39-inch display</b> and <b>Bluetooth Calling</b> for seamless communication on the go. <br> With an <b>AI Voice Assistant</b>, <b>metal body</b>, and <b>120+ sports modes</b>, this smartwatch offers both style and functionality. <br> It includes advanced health tracking features such as <b>SpO2</b> and <b>heart rate monitoring</b>, along with <b>sleep monitoring</b> and <b>activity tracking</b>. <br> Compatible with both <b>Android</b> and <b>iOS</b>, this smartwatch offers a <b>280mAh battery</b> for long-lasting performance and <b>Bluetooth connectivity</b> for easy pairing with your devices.', '<b>Fire-Boltt Phoenix Pro Smart Watch</b> features a stunning <b>35.3mm (1.39 inch) TFT color full touch screen</b> with a high resolution of <b>240*240 pixels</b> and a <b>280 NITS peak brightness</b>, making it a perfect blend of functionality and style. <br> Designed for both men and women, this fashionable smartwatch offers a sleek, <b>metal body</b> that is both durable and long-lasting, with an anti-corrosive, glossy finish. <br> On a single charge, this smartwatch provides <b>7 days of battery life</b> without Bluetooth calling, or <b>4 days with Bluetooth calling</b> enabled, ensuring you stay connected throughout the week. <br> <b>Charging specs</b>: The watch takes approximately <b>3 hours to fully charge</b>, and a quick <b>30-40 minutes</b> is enough to charge it to <b>20%</b>. You can charge it using a <b>3.7V to 5V adapter</b> or any laptop USB output. <br> Although the watch does not support music storage, you can still <b>control your music</b> directly from the device. <br> With <b>120+ sports modes</b>, you can track a wide range of activities effectively, including calories burned, steps taken, and more, making it the perfect companion for your fitness journey. <br> While the watch doesn\'t have a dedicated volume control, you can adjust the <b>volume during Bluetooth calls</b> for a seamless experience.', 11999, 1900, 10, 0, 1, 0, 'Fire-Boltt Phoenix Pro Smart Watch', 'Fire-Boltt Phoenix Pro Smart Watch', 'Fire-Boltt Phoenix Pro Smart Watch', '2025-02-03 05:47:19', '2025-02-03 05:47:19'),
(31, 11, 5, 'CrossBeats Monarch Smartwatch', 'crossbeats-monarch-smartwatch', 'crossbeats', '<b>CrossBeats Monarch</b> 1.43” UHD Infinite Display Smartwatch features a stunning <b>360*360 pixels resolution</b> for clear, vibrant visuals. <br> With <b>700 Nits</b> brightness, it ensures easy readability even in bright sunlight. <br> Offering <b>advanced Bluetooth calling</b>, you can make and receive calls directly from your smartwatch. <br> The watch includes <b>125+ sports modes</b> and <b>SpO2 tracking</b> to monitor your fitness and health. <br> Powered by a <b>240mAh battery</b>, it ensures long-lasting usage, and is compatible with <b>Android</b> devices via <b>Bluetooth</b> for seamless connectivity. <br> The smartwatch is also equipped with an <b>accelerometer</b> for enhanced activity tracking.', '<b>UHD Clarity:</b> Watch every detail come to life with a stunning <b>1.43-inch Display</b> and a <b>360*360 pixel high resolution</b>. This Ultra HD display smartwatch comes equipped with <b>700 Nits</b> of brightness and an always-on display, ensuring clarity in every setting. <br>\r\n<b>Built for the Tough:</b> A one-of-a-kind smartwatch for men, it features a stylish sleek <b>full metal body</b> and strong <b>Gorilla Glass</b>, making it both tough and trendy. Whether you\'re out on an adventure or attending a business meeting, the Monarch smartwatch has you covered. <br>\r\n<b>Work from Anywhere:</b> Never miss a meeting, call, or message with <b>smart alerts</b>. The Monarch smartwatch comes with <b>single-chip BT Calling</b> and the latest <b>AAC 3W speaker</b> for crystal-clear calls. <br>\r\n<b>Advanced Health Tracking:</b> Stay on top of your health with features like heart rate monitoring, sleep tracking, and <b>SpO2</b>. With the most advanced biosensor, you can track your fitness on the go. <br>\r\n<b>The Smart Vault:</b> This digital watch is <b>passcode protected</b> to securely store all your information in one place. It is also <b>NFC enabled</b> and compatible with both <b>Siri</b> and <b>Google</b>, ensuring convenience and security. <br>\r\n<b>Rejuvenate and Recharge:</b> The CrossBeats Monarch smartwatch comes with <b>125+ sports modes</b>, allowing you to track activities such as football, cricket, cycling, running, and much more, helping you stay fit and motivated. <br>\r\n<b>Additional Stainless Steel Strap:</b> Choose between four stylish variants—black, blue, gold, or silver. Every watch comes with one silicone strap and one additional stainless steel strap, allowing you to pick and choose your look for any occasion.', 11990, 2100, 10, 0, 0, 0, 'CrossBeats Monarch Smartwatch', 'CrossBeats Monarch Smartwatch', 'CrossBeats Monarch Smartwatch', '2025-02-03 05:54:13', '2025-02-03 05:54:13'),
(32, 11, 6, 'Sony Alpha ZV-E10L APS-C Camera', 'sony-alpha-zv-e10l-aps-c-camera', 'Sony', '<b>Sony Alpha ZV-E10L APS-C Camera</b> is designed for creators with its <b>24.2 MP resolution</b> and advanced autofocus technology for stunning image quality. <br> This mirrorless camera features a <b>16-50mm lens</b> and offers <b>4K movie recording</b> to capture high-quality video content. <br> With a <b>CMOS sensor</b> and <b>APS-C photo sensor size</b>, it ensures exceptional low-light performance and clarity. <br> Compatible with <b>Sony E-mount</b> lenses, it is perfect for both photography and live streaming with a <b>maximum webcam image resolution of 24.2 MP</b> and clear audio for your vlogs.', '<b>Sony Alpha ZV-E10L APS-C Camera</b> is an <b>interchangeable-lens camera</b> designed specifically for vlogging, offering <b>versatile and high-quality content creation</b>. <br> Featuring a <b>large APS-C type 24.2-megapixel Exmor CMOS sensor</b>, this camera captures stunning detail and vibrant colors, perfect for both photos and videos. <br> The camera comes with a <b>directional 3-capsule mic</b> equipped with a <b>wind screen</b> to ensure clear and crisp audio, even in outdoor environments. <br> It includes features designed specifically for vloggers, such as the <b>Product Showcase Setting</b> for showcasing products with smooth transitions, the <b>Bokeh Switch</b> for beautiful background blur, and the <b>Still/Movie/S&Q button</b> for easy switching between modes. <br> With <b>flexible connectivity</b>, you can easily share your content to social media or transfer files, making the Sony Alpha ZV-E10L an excellent choice for creators who need convenience and high performance.', 69999, 61999, 8, 1, 1, 0, 'Sony Alpha ZV-E10L APS-C Camera', 'Sony Alpha ZV-E10L APS-C Camera', 'Sony Alpha ZV-E10L APS-C Camera', '2025-02-03 05:58:52', '2025-02-03 05:58:52'),
(33, 11, 6, 'Canon EOS R6 Mark', 'canon-eos-r6-mark', 'Canon', '<b>Canon EOS R6 Mark II</b> is a <b>24.2 MP mirrorless camera</b> designed for both photography and videography, offering high performance with an <b>RF24-105mm f/4 L IS USM lens kit</b>. <br> Featuring a <b>CMOS sensor</b> and <b>optical image stabilization</b>, it ensures sharp, steady images even in challenging conditions. <br> Capture stunning 4K UHD videos with <b>MP4 video format</b> and <b>linear PCM/AAC audio</b> for clear sound. <br> The camera supports a wide ISO range with a minimum of <b>ISO 100</b>, and its <b>maximum webcam image resolution</b> is <b>24.1 MP</b>, delivering impressive image quality. <br> Ideal for professionals, the <b>Canon EOS R6</b> offers seamless performance for both stills and dynamic video content.', '<b>Canon EOS R6 Mark II</b> is a powerful mirrorless camera that opens up boundless possibilities for content creators. Paired with the <b>RF 24–105mm f/4 L IS USM lens</b>, this camera delivers exceptional performance, featuring a <b>24.2MP full-frame CMOS sensor</b> and a <b>DIGIC X image processor</b> for stunning image quality and fast processing. <br> Designed for creativity and versatility, it shoots up to <b>40 frames per second</b>, ensuring you never miss a shot. <br> The camera supports <b>4K 60p video resolution</b> and <b>Full HD 180p slow-motion video</b>, perfect for capturing cinematic content. <br> With an <b>ISO range of 100-102400</b>, it performs excellently in both bright and low-light conditions. <br> The <b>Vari-Angle 3.2-inch touchscreen display</b> with <b>1620K dots</b> offers easy navigation and flexible shooting angles, making it ideal for both photography and vlogging. <br> Encased in an elegant <b>sleek black design</b>, the Canon EOS R6 Mark II is your perfect companion for immersive content creation and wildlife photography.', 343999, 267999, 10, 1, 1, 0, 'Canon EOS R6 Mark', 'Canon EOS R6 Mark', 'Canon EOS R6 Mark', '2025-02-03 06:04:40', '2025-02-03 06:04:40'),
(34, 11, 7, 'JBL Partybox 310', 'jbl-partybox-310', 'JBL', '<b>JBL Partybox 310</b> is a portable Bluetooth party speaker that delivers <b>240W monstrous pro sound</b> for an unforgettable party experience. <br> Featuring a <b>dynamic light show</b> and a <b>backlit panel</b>, it adds vibrant visuals to your music. <br> With a <b>telescopic handle and wheels</b>, it\'s easy to transport to any location, while <b>guitar and mic support</b> lets you turn any party into a live performance. <br> Connect via <b>Bluetooth, Auxiliary, or USB</b> and enjoy <b>stereo audio output</b> with a <b>frequency response of 50 Hz</b>, perfect for all your favorite tunes.', '<b>JBL Partybox 310</b> is the ultimate portable speaker to turn any gathering into an epic event. <br> Featuring <b>240 watts of JBL Original Pro Sound</b>, this speaker ensures your music is heard loud and clear, with extra deep bass that brings the party to life. Whether you’re singing, rapping, or strumming a guitar, it’s designed to amplify every performance. <br> The <b>dynamic party lights</b> create an exciting atmosphere by syncing to the beat of your music, with settings that range from subtle pulsing to powerful strobing effects, setting the perfect vibe for any party. <br> With up to <b>18 hours of playtime</b> thanks to its built-in rechargeable battery, you can keep the party going all day and night. The <b>telescopic handle</b> and smooth-glide <b>wheels</b> make it easy to transport, so you can take the party anywhere. <br> Rated <b>IPX4 splashproof</b>, it’s durable enough to withstand beach bashes, poolside parties, or dancing in the rain without missing a beat. <br> Enjoy <b>replacement, installation, and on-site repair within 24 hours</b> (in select cities). T&C apply.', 49999, 34999, 10, 1, 1, 0, 'JBL Partybox 310', 'JBL Partybox 310', 'JBL Partybox 310', '2025-02-03 07:25:34', '2025-02-03 07:25:34'),
(35, 11, 7, 'Bose Portable Home Speaker', 'bose-portable-home-speaker', 'BOSE', '<b>Bose Portable Home Speaker</b> offers <b>Alexa voice control built-in</b>, allowing you to effortlessly control your music and smart devices with just your voice. <br> With <b>Bluetooth, Wi-Fi, and wireless connectivity</b>, this speaker provides flexible and easy listening options. <br> The <b>stereo audio output</b> delivers clear, rich sound for any room. <br> Its <b>tabletop mount</b> design makes it a perfect addition to any space, while its sleek <b>Luxe Silver</b> finish adds a touch of elegance.', '<b>Bose Portable Home Speaker</b> is the most versatile smart speaker, combining a <b>home speaker, portable speaker, and voice control speaker</b> all in one. <br> Enjoy <b>360 degrees of deep, clear, lifelike sound</b> with powerful bass, no matter where you are or what you’re listening to. <br> <b>Around the house</b>, easily move it from room to room, and <b>outside the house</b>, take it with you wherever you go. <br> When within range of your <b>Wi-Fi network</b>, control the speaker with your voice using either <b>Alexa</b> or <b>Google Assistant</b>. <br> When outside Wi-Fi range, control the speaker with your <b>mobile phone or tablet</b>, enjoying all the music your device can play. <br> With both <b>Bluetooth and Wi-Fi</b> connectivity, this speaker offers flexibility and convenience wherever you are.', 42999, 38900, 10, 1, 1, 0, 'Bose Portable Home Speaker', 'Bose Portable Home Speaker', 'Bose Portable Home Speaker', '2025-02-03 07:38:10', '2025-02-03 07:38:10'),
(36, 12, 8, 'Butterfly Smart 3 Burner Glass Top Gas Stove', 'butterfly-smart-3-burner-glass-top-gas-stove', 'Butterfly', '<b>Butterfly Smart 3 Burner Glass Top Gas Stove</b> | Manual Ignition | Scratch Resistant Toughened Glass | Brass Burners | Skid-proof Legs | 1 Year Manufacturer\'s Warranty | Black<br>\r\n<b>Brand:</b> Butterfly<br>\r\n<b>Rating:</b> 3.9 out of 5 stars (27,808 ratings)<br>\r\n<b>Price:</b> ₹3,324.00 <b>with 49% savings</b> (M.R.P.: ₹6,495.00)<br>\r\n<b>Features:</b><br>\r\n- Manual Ignition<br>\r\n- Scratch Resistant Toughened Glass<br>\r\n- Brass Burners<br>\r\n- Skid-proof Legs<br>\r\n- 1 Year Manufacturer\'s Warranty<br>\r\n<b>Delivery:</b> Free delivery on Wednesday<br>\r\n<b>Offers:</b><br>\r\n- No Cost EMI available<br>\r\n- Upto ₹149.68 EMI interest savings on select Credit Cards<br>\r\n- Upto ₹2,000 discount on select Credit Cards<br>', '<b>Ergonomically designed with a precisely angled metal frame featuring a diamond cut design, this stove provides effortless access to controls, enhancing your cooking experience.</b><br><br>\r\n\r\n<b>6mm Ultra thick Glass</b> that can withstand heavy weight and is durable for a lifetime. The glass is masterfully crafted through a quenching technique with temperatures soaring up to 650 degrees, where every glass is tested through a 1Kg Iron Ball Drop Test to ensure quality and durability.<br><br>\r\n\r\nEquipped with a highly durable <b>ADC 12 mixing tube</b> and fully rustproof <b>powder-coated GI</b>, this stove also features heavy-duty burners and robustly forged pan stands, ensuring longevity and reliability for years to come.<br><br>\r\n\r\nOur <b>Lightweight glass top gas stove</b> is equipped with high-quality, easy-to-clean glass, an integrated drip tray, and a 360-degree nozzle, exponentially elevating the ease of use quotient.<br><br>\r\n\r\n<b>Optimum space between the burners</b> enables the stove to handle large utensils and coolers simultaneously. Now, you don’t have to worry about a busy morning or a sumptuous Sunday lunch with the extended family.<br><br>\r\n\r\nThe <b>diamond cut design</b>, coupled with <b>stylish designer knobs</b>, elevates your kitchen\'s style.<br><br>\r\n\r\n<b>Package Contents:</b> 3 Burner Gas Stove, User Manual with Warranty Card.', 6495, 3324, 3, 1, 1, 0, 'Butterfly Smart 3 Burner Glass Top Gas Stove', 'Butterfly Smart 3 Burner Glass Top Gas Stove', 'Butterfly Smart 3 Burner Glass Top Gas Stove', '2025-02-03 09:49:35', '2025-02-20 00:40:59'),
(37, 12, 8, 'Prestige Multi Cooker 1 Litre', 'prestige-multi-cooker-1-litre', 'Prestige', '<b>Prestige Multi Cooker 1 Litre - PMC 1.0+</b><br>\r\n<b>Brand:</b> Prestige<br>\r\n<b>Capacity:</b> 1 litre<br>\r\n<b>Material:</b> Steel<br>\r\n<b>Colour:</b> Silver<br>\r\n<b>Finish Type:</b> Glossy<br>\r\n<b>Product Dimensions:</b> 18D x 20W x 15H cm<br>', '<b>Ideal for Travel</b>, this compact cooker is perfect for your on-the-go lifestyle.<br><br>\r\n\r\n<b>Capacity:</b> 1 Litre<br>\r\n<b>Power:</b> 600 watts<br><br>\r\n\r\n<b>Stylish Stainless Steel Body</b> with an elegant <b>Glass Lid</b> adds a touch of sophistication to your kitchen.<br>\r\nIt also features a <b>Trendy Cool Touch Handle</b> for safe and comfortable use.<br><br>\r\n\r\nThe cooker is equipped with a <b>Concealed Element</b> for added safety and a <b>Power Indicator</b> to keep track of cooking progress.<br>\r\nThe <b>360-degree Swivel Base</b> ensures easy maneuverability and convenient storage.<br><br>\r\n\r\nEnjoy complete control with <b>Variable Control Temperature</b> to suit your cooking needs.<br>\r\n<b>Made In India</b> – A product of high-quality craftsmanship.<br><br>\r\n\r\n<b>Warranty:</b> 1 Year<br>', 1995, 1299, 5, 0, 0, 0, 'Prestige Multi Cooker 1 Litre', 'Prestige Multi Cooker 1 Litre', 'Prestige Multi Cooker 1 Litre', '2025-02-03 09:57:39', '2025-02-03 10:19:32'),
(38, 12, 9, 'Crompton Ozone Desert Air Cooler', 'crompton-ozone-desert-air-cooler', 'Crompton', '<b>Crompton Ozone Desert Air Cooler - 55L</b>; with <b>Everlast Pump</b>, <b>Auto Fill</b>, <b>4-Way Air Deflection</b> and <b>High Density Honeycomb Pads</b>; White & Teal<br>\r\n<b>Brand:</b> Crompton<br>\r\n<b>Mounting Type:</b> Freestanding<br>\r\n<b>Colour:</b> White and Maroon<br>\r\n<b>Air Flow Capacity:</b> 1 Cubic Feet Per Minute<br>\r\n<b>Controls Type:</b> Knob<br>\r\n<b>Reservoir Capacity:</b> 55 litres<br>\r\n<b>Model Name:</b> Ozone<br>\r\n<b>Recommended Uses For Product:</b> Commercial<br>\r\n<b>Included Components:</b> 1 Air Cooler<br>', '<b>PRODUCT:</b> Crompton\'s high performance portable desert air cooler with separate ice chambers.<br><br>\r\n\r\n<b>TECHNICAL SPECIFICATIONS:</b><br>\r\n<b>Capacity:</b> 55 L<br>\r\n<b>Air Delivery:</b> 4250 CMH<br>\r\n<b>Air Throw:</b> 50 ft.<br>\r\n<b>Power:</b> 190 W<br>\r\n<b>Operating Voltage:</b> 230 V<br>\r\n<b>Package Dimensions:</b> 114.2 x 68.3 x 46.3 cm<br>\r\n<b>Suitable for Area:</b> Upto 550 sq. ft.<br><br>\r\n\r\n<b>ENHANCED AIR FLOW AND COOLING:</b><br>\r\nMotorized and oscillating louvres for <b>4-way air deflection</b>.<br>\r\n<b>Honeycomb cooling pad</b> for improved water retention, ensuring optimal cooling performance.<br><br>\r\n\r\n<b>INVERTER CAPABILITY:</b><br>\r\nRelatively lower power requirement; can run on inverter power, making it energy-efficient.<br><br>\r\n\r\n<b>DURABLE:</b><br>\r\nRust-free body with smooth, easy-to-clean exteriors, ensuring long-lasting durability.<br><br>\r\n\r\n<b>PACKAGE CONTENTS:</b><br>\r\n1 unit of Crompton Air Cooler, Instructions Manual, and Warranty Card.<br><br>\r\n\r\n<b>WARRANTY:</b> 1 year provided by Crompton from the date of purchase.<br>', 15900, 10500, 5, 1, 1, 0, 'Crompton Ozone Desert Air Cooler', 'Crompton Ozone Desert Air Cooler', 'Crompton Ozone Desert Air Cooler', '2025-02-03 10:07:19', '2025-02-03 10:07:19'),
(39, 12, 9, 'ECOVACS DEEBOT N30 Pro Omni Robot Vacuum and Mop', 'omni-robot-vacuum-and-mop', 'Ecovacs', '<b>ECOVACS DEEBOT N30 Pro Omni Robot Vacuum and Mop</b>, 2024 New Launch<br>\r\n<b>Suction Power:</b> 10000Pa<br>\r\n<b>Special Features:</b> TruEdge Adaptive Edge Mopping, ZeroTangle 2.0 Technology, Hot Air-Drying, Self-Emptying, Auto-Lift Mopping<br>\r\n<b>Brand:</b> ECOVACS<br>\r\n<b>Model Name:</b> N30 PRO OMNI<br>\r\n<b>Colour:</b> N30 PRO OMNI BLACK<br>\r\n<b>Product Dimensions:</b> 75L x 46W x 43H Centimeters<br>\r\n<b>Special Features:</b> Omni Station and Retractable Side Brushes<br>', '<b>WORLD NO. 1 IN ROBOT VACUUM CLEANERS:</b> ECOVACS offers an unparalleled cleaning experience. Over the years, ECOVACS has emerged as the highest-selling Robot Vacuum Cleaner Brand. ECOVACS Robots come with cutting-edge technology, advanced mapping, efficient cleaning, and smart app controls.<br><br>\r\n\r\n<b>DESIGNED SPECIALLY FOR INDIAN HOUSES:</b> ECOVACS Robots are specially equipped to handle different floors (Tile, Wooden, Carpet, Marble) and are very efficient in cleaning edges.<br><br>\r\n\r\n<b>ALL-IN-ONE OMNI STATION:</b> The DEEBOT N30 PRO OMNI Station features automatic 60℃ hot water mop washing, self-emptying, and a post-cleaning 40℃ hot air-drying function to ensure your home smells fresh. It eliminates the need for frequent dust-bin emptying with its 2.6L dust bag that lasts up to 75 days.<br><br>\r\n\r\n<b>10,000PA SUCTION POWER:</b> Powered by advanced motor & airflow technology, the DEEBOT N30 PRO OMNI boasts a powerful 10,000Pa suction that effortlessly removes dirt and debris from hardwood floors, tiles, and carpets.<br><br>\r\n\r\n<b>ZEROTANGLE 2.0 TECHNOLOGY:</b> DEEBOT minimizes hair wrap-ups from humans and pets, ensuring thorough and efficient cleaning.<br><br>\r\n\r\n<b>TRUE-EDGE MOPPING & DUAL OZMO TURBO SYSTEM:</b> The DEEBOT N30 PRO OMNI features TrueEdge Technology for precise edge and corner cleaning with 1mm accuracy, covering 99% of hard-to-reach areas while preventing carpet contamination. Its upgraded OZMO Turbo 2.0 mopping system applies 6N of scrubbing pressure and rotates at 200 RPM, effectively deep cleaning spills and stubborn stains with customizable water levels for optimal results.<br><br>\r\n\r\n<b>ADVANCED NAVIGATION AND OBSTACLE AVOIDANCE:</b> With TrueDetect 3D 3.0 and TrueMapping 2.0, the DEEBOT N30 PRO OMNI creates detailed maps of your home and avoids obstacles with precision, ensuring efficient cleaning with minimal risk of getting stuck.<br><br>\r\n\r\n<b>320 MINUTES RUNTIME:</b> With a 5200mAh battery, the DEEBOT N30 PRO OMNI offers up to 320 minutes of runtime, covering up to 5,000+ square feet on a single charge, providing uninterrupted cleaning throughout your entire home.<br>', 99900, 59999, 5, 1, 1, 0, 'Omni Robot Vacuum and Mop', 'Omni Robot Vacuum and Mop', 'Omni Robot Vacuum and Mop', '2025-02-03 10:12:08', '2025-02-03 10:13:01'),
(40, 12, 10, 'Godrej 8 Kg 5 Star Fully-Automatic Front Load Washing Machine', 'godrej-8-kg-5-star-fully-automatic-front-load-washing-machine', 'Godrej', 'The <b>Godrej 8 Kg 5 Star Fully-Automatic Front Load Washing Machine (2024 Model, WFEON CRS 8012 5.0 FKEDM CNGR, Inbuilt Heater, Candy Grey)</b> is an advanced washing solution designed for modern homes. <br> With a large 8 kg capacity, it efficiently handles family-sized loads. <br> The washing machine features <b>Digi Inverter</b> technology, ensuring energy efficiency and quieter operation. <br> It also comes with an <b>Inbuilt Heater</b> for better stain removal and sanitization. <br> Additional features include <b>AI Tech</b>, <b>Turbidity Sensor</b>, and a <b>Tub Clean</b> function for maintaining cleanliness and hygiene. <br> The sleek <b>Candy Grey</b> color adds a touch of elegance to your laundry room.', 'The <b>Fully-automatic front load washing machine with i-Sense technology</b> delivers the best wash quality while being energy and water-efficient. <br> The ultra-intelligent system <b>automatically senses the cloth load</b> and adjusts the washing parameters to ensure the best possible results. <br> It redistributes unbalanced loads, <b>auto-sets the temperature</b>, adjusts the spin RPM, and detects and stops foam overflow. <br> Additionally, this washing machine <b>flashes error codes</b> through self-diagnosis and <b>auto-resumes the wash cycle</b> from where it left off in case of a power outage. <br> With a <b>capacity of 8 kg</b>, it is perfect for large families, accommodating sizable laundry loads with ease. <br> The washing machine is also rated with a <b>5 Star Energy Rating</b>, ensuring best-in-class efficiency and significantly reducing electricity consumption. <br> <b>Warranty</b>: 10 years warranty on the wash motor and 2 years warranty on the product, providing peace of mind for long-term usage.', 51000, 29900, 10, 1, 1, 0, 'Godrej 8 Kg 5 Star Fully-Automatic Front Load Washing Machine', 'Godrej 8 Kg 5 Star Fully-Automatic Front Load Washing Machine', 'Godrej 8 Kg 5 Star Fully-Automatic Front Load Washing Machine', '2025-02-03 10:28:32', '2025-02-03 10:28:32'),
(41, 12, 10, 'LG 246 L 3 Star Smart Inverter Frost-Free Double Door Refrigerator (2023 Model, GL-S262SESX, Ebony Sheen, Convertible)', 'lg-246-l-3-star-smart-inverter', 'LG', 'The <b>LG 246 L 3 Star Smart Inverter Frost-Free Double Door Refrigerator (2023 Model, GL-S262SESX, Ebony Sheen, Convertible)</b> offers excellent cooling performance with a sleek and stylish <b>Ebony Sheen</b> finish. <br> With a capacity of <b>246 litres</b>, it is ideal for medium-sized families. <br> The <b>Freezer-on-Top</b> configuration ensures easy access to both fridge and freezer sections. <br> Featuring a <b>3 Star Energy Rating</b>, it is designed to be energy-efficient while providing reliable cooling. <br> The <b>Convertible</b> feature allows flexibility to adjust the fridge’s storage space according to your needs.', 'The <b>Frost Free Double Door Refrigerator</b> with a capacity of <b>246 liters</b> is designed to prevent ice build-up with its <b>auto defrost function</b>, keeping your fridge and freezer functioning efficiently. <br> This refrigerator is suitable for small to medium-sized families with <b>2 to 3 members</b>, offering a freezer capacity of <b>58 L</b> and a fresh food capacity of <b>188 L</b>. <br> It comes with a <b>3 Star Energy Rating</b>, ensuring energy efficiency while keeping your electricity bills low. <br> The refrigerator is equipped with a <b>Smart Inverter Compressor</b> that is energy-efficient, produces less noise, and is more durable, offering long-lasting performance. <br> The <b>storage interior</b> is designed with <b>Trimless Tempered Glass</b> shelves that are adjustable to fit your needs. It includes <b>3 shelves</b> and a <b>vegetable tray</b> with a <b>23 L capacity</b>. <br> Other convenient features include a <b>double twist ice tray</b> that makes 12 ice cubes per tray, a <b>tray for eggs</b>, a <b>transparent door basket</b>, and an <b>anti-bacterial gasket</b> to keep your food safe and fresh. <br> The refrigerator is designed with an <b>anti-rat bite cover</b> to protect the wiring. <br> It also comes with a <b>1-year warranty on the product</b> and <b>10 years on the compressor</b> (terms and conditions apply). <br> <b>Included in the box:</b> 1 Refrigerator Unit, 1 User Manual, and Warranty Card.', 30999, 25699, 5, 1, 1, 0, 'LG 246 L 3 Star Smart Inverter', 'LG 246 L 3 Star Smart Inverter', 'LG 246 L 3 Star Smart Inverter', '2025-02-03 10:59:02', '2025-02-03 10:59:02'),
(42, 12, 11, 'Adorn India Maddox Tufted 3-1-1 5 Seater Wood Sofa Set (Grey)', 'adorn-india-maddox-tufted-3-1-1-5-seater-wood-sofa-set-grey', 'Adorn', 'The <b>Adorn India Maddox Tufted 3-1-1 5 Seater Wood Sofa Set (Grey)</b> offers a stylish and comfortable seating option for your living room. <br> With a <b>seat height of 41.91 cm</b>, this sofa set is designed for maximum comfort. <br> The <b>product dimensions</b> are <b>76.2D x 182.9W x 66H cm</b>, making it perfect for medium to large spaces. <br> Weighing <b>70 kg</b>, this sturdy sofa set does not require assembly and features a <b>beautiful grey color</b> that complements any modern décor', 'Add a pop of color and sophistication to your living room with the <b>Adorn India Maddox Tufted 3-1-1 5 Seater Wood Sofa Set</b> (Grey). <br> This modern sofa is eye-catching and designed to offer both style and comfort. The <b>tufted backrest</b> is filled with <b>high-density recron fiber</b>, adding a touch of classic elegance and ensuring a comfortable seating experience. <br> The seating is made with <b>40 high-density foam</b> for firm, supportive comfort. <br> Built with a <b>sturdy frame</b> made from <b>Sal wood and Pine wood</b>, this sofa offers long-lasting durability. It is equipped with <b>heavy-duty zigzag springs</b> to enhance support and stability. <br> The <b>upholstery material</b> is chenille (polyester), providing a soft, luxurious feel, while the <b>heavy-duty industrial fiber legs</b> add to its robustness. <br> The product color is <b>grey</b>, a versatile shade that fits seamlessly into any modern décor.\r\n\r\nThe sofa comes in three packages: <br>\r\n\r\n<b>Package 1</b>: Length 182.88 cm, Breadth 76.2 cm, Height 66.04 cm, Sitting Height 41.91 cm <br>\r\n<b>Package 2</b>: Length 81.28 cm, Breadth 76.2 cm, Height 66.04 cm, Sitting Height 41.91 cm <br>\r\n<b>Package 3</b>: Length 81.28 cm, Breadth 76.2 cm, Height 66.04 cm, Sitting Height 41.91 cm <br>\r\n<b>No assembly required</b>—the product is delivered in a preassembled state (only the legs need to be fixed by the customer). <br> Please expect slight unevenness of up to 1 cm in the product due to differences in surfaces and floor levels. <br> Note that the <b>color of the product</b> may vary slightly compared to the picture displayed on your screen due to lighting, pixel quality, and color settings. <br> Before purchasing, kindly check the product dimensions to ensure it will fit in the desired location and through the entrance(s) and door(s) of your premises.', 44999, 29999, 4, 1, 0, 0, 'Adorn India Maddox Tufted 3-1-1 5 Seater Wood Sofa Set (Grey)', 'Adorn India Maddox Tufted 3-1-1 5 Seater Wood Sofa Set (Grey)', 'Adorn India Maddox Tufted 3-1-1 5 Seater Wood Sofa Set (Grey)', '2025-02-03 11:06:47', '2025-02-07 04:11:26'),
(43, 12, 12, 'KUMAR INDUSTRIES Metal Wall Decor Gingo Wall Hanging Wall Arts For Home', 'kumar-industries-metal-wall-decor-gingo-wall-hanging-wall-arts-for-home', 'KUMAR INDUSTRIES', 'The <b>KUMAR INDUSTRIES Metal Wall Decor Gingo Wall Hanging</b> is a stunning piece of wall art perfect for your home, living room, bedroom, or even hotels. <br> The <b>size</b> is <b>51L x 24W cm</b>, making it an ideal accent piece for any space. <br> Crafted from durable <b>iron</b>, this <b>round</b> wall decor features a <b>multi-colored floral theme</b> that adds a vibrant touch to your interiors. <br> Weighing just <b>2.31 kilograms</b>, it’s lightweight yet robust, and its <b>landscape orientation</b> makes it perfect for various wall spaces.', '<b>Wall sculptures</b> are three-dimensional art pieces specifically designed to be mounted on walls. <br> These pieces of art add a unique and dynamic element to any room, offering a sense of depth and texture that traditional flat art cannot provide. <br> <b>Art metal wall decor</b> refers to decorative pieces made from metal that are specially designed to be hung on walls. <br> This type of wall decor can be crafted from a variety of metals such as steel, brass, aluminum, or wrought iron, providing both durability and aesthetic appeal. <br> <b>Metalworking techniques</b> such as cutting, welding, hammering, bending, etching, or engraving are often used in the creation of art metal wall decor, allowing for intricate designs and fine details. <br> Additionally, <b>art metal wall decor</b> can be further embellished with other materials like glass, mirrors, beads, or gemstones to enhance the visual impact, making each piece more striking and unique. <br> These decor pieces are perfect for adding elegance, character, and a touch of creativity to any living space.', 2900, 1899, 5, 1, 1, 0, 'KUMAR INDUSTRIES Metal Wall Decor Gingo Wall Hanging Wall Arts For Home', 'KUMAR INDUSTRIES Metal Wall Decor Gingo Wall Hanging Wall Arts For Home', 'KUMAR INDUSTRIES Metal Wall Decor Gingo Wall Hanging Wall Arts For Home', '2025-02-03 11:17:00', '2025-02-03 11:17:00'),
(44, 12, 13, 'SNEAKARE Plastic Shoe Storage Organizer, Set Of 5 Red Heavy-Duty Sneaker Box, Stackable Storage Box With Magnetic Closure, Easy Installation Foldable Multipurpose Storage Box Fit Size Uk14', 'sneakare-plastic-shoe-storage-organizer', 'SNEAKARE', 'The <b>SNEAKARE Plastic Shoe Storage Organizer</b> is a set of <b>5 heavy-duty sneaker boxes</b> designed to keep your shoes organized. <br> Made from durable <b>plastic</b>, these boxes feature a <b>stackable</b> design with a <b>magnetic closure</b> for easy access and secure storage. <br> The <b>foldable</b> design allows for easy installation and convenient storage. <br> Available in <b>red</b>, these multipurpose storage boxes are perfect for <b>indoor use only</b> and can fit up to <b>UK size 14</b> shoes.', 'Our <b>Stack’em Sneaker Crates</b> are specifically designed to store and organize your sneaker collection in style. <br> These crates provide an easy and <b>stylish storage solution</b> for your sneakers, allowing you to <b>stack them up</b> one above the other for an aesthetically pleasing display. <br> Our <b>side drop crates</b> are key to flexing your sneakers the <b>sneakerhead way</b>, showcasing your collection in the best possible way. <br>\r\n\r\n<b>What’s inside:</b>\r\n\r\n<ul> <li>5 x <b>top panel</b></li> <li>10 x <b>side panel</b></li> <li>5 x <b>back panel</b></li> <li>5 x <b>bottom panel</b></li> <li>5 x <b>magnetic door panel</b></li> </ul>\r\n<b>Key Features:</b>\r\n\r\n<ul> <li><b>Strong magnet closure</b> for secure storage</li> <li><b>UV protected panel</b> to protect shoes from sunlight damage</li> <li><b>Quick 20 seconds installation</b> for easy setup</li> <li>Fits up to <b>UK size 14</b> shoes</li> <li><b>High quality and durable</b> materials for long-lasting use</li> </ul>\r\n<b>How to Install:</b> <br> Join the <b>side panel</b> with the <b>back panel</b>, then insert the <b>bottom panel</b> from below. <br> Next, insert the <b>top panel</b> and clip it well from all sides. <br> Fix the <b>magnetic door</b> with the body and clip the locks for the final setup. <br> Once assembled, stack the crates on top of each other to create a neat, organized display.\r\n\r\n<b>Care Instructions:</b> <br> Do not wash. <br> Wipe with a damp cloth to clean. <br> Avoid direct sunlight and extreme heat to maintain the quality of the crates.', 8950, 6550, 10, 1, 1, 0, 'SNEAKARE Plastic Shoe Storage Organizer', 'SNEAKARE Plastic Shoe Storage Organizer', 'SNEAKARE Plastic Shoe Storage Organizer', '2025-02-03 11:24:52', '2025-02-03 11:24:52'),
(45, 13, 14, 'BOSCH Professional GSB 500 RE Corded-Electric Drill Tool Set | 500 W Motor | 100-piece Tools Box Kit | Speed Range upto 2600 RPM | Impact Rate upto 41600 BPM | Chuck Capacity of 10 mm | 1 Yr Warranty', 'bosch-professional-gsb-500-re-corded-electric-drill-tool-set', 'Bosch', 'The <b>BOSCH Professional GSB 500 RE Corded-Electric Drill Tool Set</b> is a <b>blue</b> drill featuring a <b>500 W motor</b> with a <b>speed range up to 2600 RPM</b> and an <b>impact rate of up to 41600 BPM</b>. <br> With a <b>10 mm chuck capacity</b> and a <b>100-piece tools box kit</b>, this drill is ideal for a variety of tasks. <br> <b>Portable, lightweight, and compact</b>, it’s perfect for both DIY and professional use. <br> The drill comes with a <b>1-year warranty</b> and runs on <b>230 Volts</b> corded electric power.', '<b>Powerful Motor & Dual Mode Functionality:</b> The <b>BOSCH GSB 500 RE Corded-Electric Drill</b> features a <b>500 W motor</b>, offering sufficient power for a variety of drilling and fastening jobs. <br> It operates in two modes: <b>rotary drilling</b> and <b>impact drilling</b>, allowing you to work with different materials and applications effortlessly. <br> This dual functionality makes it a dependable tool for both <b>DIY tasks</b> and <b>professional use</b>.\r\n\r\n<b>Compact Design & Lightweight Drill:</b> The compact design of this <b>electric impact drill</b> makes it perfect for working in confined spaces and overhead without feeling burdened. <br> With its <b>lightweight</b> and easy-to-handle construction, it promotes comfort even during prolonged use.\r\n\r\n<b>Electronic Variable Speed Trigger:</b> This impact drill features an <b>electronic variable speed trigger</b>, allowing you to modify the revolutions per minute (RPM) according to your task. <br> With a <b>speed range of 0-2600 RPM</b> and an <b>impact rate of 0-41,600 BPM</b>, you can tailor the speed for screwdriving and drilling, ensuring precision and control.\r\n\r\n<b>Chuck Capacity & Drill Spindle Thread:</b> The drill has a chuck that can hold bits with a maximum diameter of <b>10 mm</b>, providing flexibility for various applications. <br> It also includes a <b>43 mm spindle connection thread</b>, making it compatible with a wide variety of accessories and attachments, thereby enhancing its versatility and functionality.\r\n\r\n<b>Applications:</b> This electric corded impact drill is extremely versatile, suitable for a wide range of materials including <b>masonry (bricks)</b>, <b>metal</b>, and <b>wood</b>. <br> It is effective for both <b>drilling holes</b> and <b>driving screws</b>, making it an essential tool for <b>home improvement projects</b>, <b>renovations</b>, and <b>professional jobs</b>.\r\n\r\n<b>Scope of Supply:</b> Upon purchasing this kit, you will receive a <b>100-piece tool kit</b> in a carrying case, including an <b>auxiliary handle</b> to assist in gripping the drill, a <b>depth gauge</b> to measure drilling depth, and a <b>chuck key</b> for tightening.\r\n\r\n<b>Warranty:</b> The <b>warranty</b> for this product is valid for <b>1 year</b> from the invoice date (invoice copy required for claims). <br> For more details, you can reach out to BOSCH Power Tools via India\'s toll-free customer service number and use the <b>BOSCH BeConnected App</b> for an extended warranty and rewards.', 7655, 4550, 10, 0, 0, 0, 'BOSCH Professional GSB 500 RE Corded-Electric Drill Tool Set |', 'BOSCH Professional GSB 500 RE Corded-Electric Drill Tool Set |', 'BOSCH Professional GSB 500 RE Corded-Electric Drill Tool Set |', '2025-02-04 00:10:15', '2025-02-04 00:10:15'),
(46, 13, 14, 'STANLEY SDH550KP 550W 10mm Corded Single Speed Hammer Drill Machine and Hand Tool Kit (120-Pieces) - Includes Hammer Drill, Measurement Tape, Drill Bits, Hammer, 1 Year Warranty, YELLOW & BLACK', 'stanley-sdh550kp-550w-hammer-drill-machine', 'Stanley', 'The <b>STANLEY SDH550KP 550W Corded Hammer Drill</b> is a powerful <b>10mm hammer drill</b> that offers single-speed functionality. <br> With a <b>28V power source</b>, this tool is perfect for both <b>drilling</b> and <b>hammering</b> tasks. <br> The <b>120-piece accessory kit</b> includes a hammer, drill bits, measurement tape, and more. <br> It comes in a <b>yellow and black</b> design, backed by a <b>1-year warranty</b> for peace of mind.', 'The <b>STANLEY SDH550KP 550W Corded Hammer Drill Kit</b> includes <b>120 pieces</b>, making it an all-in-one solution for your drilling, fastening, and maintenance needs. <br> The kit contains a <b>hammer drill</b>, <b>drill bits</b>, <b>screwbit holder</b>, <b>hammer</b>, <b>measurement tape</b>, <b>utility knife</b>, <b>universal pliers</b>, <b>Lineman tester</b>, <b>Allen key set</b>, <b>interchangeable screw bits</b>, <b>screws & plug set</b>, and many more tools. <br>\r\n\r\nThe <b>light-weight, compact, and ergonomic design</b> of the drill provides <b>precision, control, and consistency</b>, helping to mitigate the risk of injury and ensuring better results for both professionals and DIY enthusiasts. <br>\r\n\r\nThe <b>550 W motor</b> powers the hammer drill, offering dual modes for <b>drilling and hammering</b>. Additionally, it has a <b>forward/reverse switch</b> for both <b>clockwise and counter-clockwise rotation</b>, making it versatile for different applications. <br>\r\n\r\nThis tool kit also includes precision tools for <b>measuring, fastening, and maintenance</b> applications. It comes with <b>hex keys</b> for fastening hex bolts, <b>universal pliers</b>, <b>measuring tapes</b>, and <b>precision drill bits</b>. <br>\r\n\r\nThe <b>auxiliary accessories</b> are ideal for <b>professional and DIY settings</b>. These accessories include a <b>set of tools and accessories</b> such as screws, plugs, utility knife, and a claw hammer, all provided in a <b>rugged tool box</b> for easy storage and portability. <br>\r\n\r\nThe product is <b>manufactured by Stanley Black & Decker</b>, with registered trademarks of <b>Stanley, Dewalt, and Black+Decker</b>, ensuring reliability and quality. <br>\r\n\r\nThis product comes with a <b>1-year warranty</b>, valid from the date of purchase, giving you peace of mind with your investment.', 6500, 3500, 10, 0, 0, 0, 'STANLEY SDH550KP 550W  Hammer Drill Machine', 'STANLEY SDH550KP 550W  Hammer Drill Machine', 'STANLEY SDH550KP 550W  Hammer Drill Machine', '2025-02-04 00:15:21', '2025-02-04 00:15:21'),
(47, 13, 16, 'Dr. Fixit Kwik N Ezee Wall Gap & Crack Filler, 150gm (White), DIY Waterproofing for Home Repairs, Kitchen Sink & Wall Cracks, Bathroom Tile Gaps Sealant, Metal, Wood, PVC, Best for Wet & Damp areas', 'dr-fixit-kwik-n-ezee-wall-gap-crack-filler', 'Dr. Fixit', 'The <b>Dr. Fixit Kwik N Ezee Wall Gap & Crack Filler</b> is a <b>150gm white</b> sealant designed for <b>DIY waterproofing</b> home repairs. <br> Perfect for <b>kitchen sink and wall cracks</b>, as well as <b>bathroom tile gaps</b>, this <b>acrylic-based material</b> is suitable for <b>metal, wood, and PVC</b> surfaces. <br> It works best in <b>wet and damp areas</b>, offering quick and effective sealing. <br> <b>Compact</b> in size, it’s easy to apply and store.', '<b>Ready to Use:</b> Dr. Fixit Kwik N Ezee is a one-component <b>tile grout, tile sealant, and crack filler</b> that is easy to apply. It is capable of repairing and sealing <b>cracks up to 5mm</b>, providing a quick and effective solution for home repairs. <br>\r\n\r\n<b>Eco-friendly:</b> Dr. Fixit Kwik N Ezee is a <b>non-hazardous</b> and <b>eco-friendly</b> sealant. Made with a <b>water-based formula</b>, it is a <b>non-organic volatile</b> grout and sealant that is completely safe for home use and <b>DIY tile sealing</b> purposes. The use of <b>gloves is recommended</b> to avoid the hassle of cleaning post-use. <br>\r\n\r\n<b>Multipurpose:</b> Kwik N Ezee is a versatile <b>crack filler</b> suitable for various surfaces like <b>concrete</b>, <b>stone</b>, <b>wood</b>, <b>PVC</b>, and <b>metals</b>. It works great as a <b>waterproof gap filler</b> for bathroom tiles, wash basins, windowsill joints, or any other gaps around your home. <br>\r\n\r\n<b>Use on Wet & Damp Areas:</b> This sealant easily sets on <b>wet and damp surfaces</b> such as bathroom floors, tile joints, and <b>nahni traps</b>. It effectively prevents leakages from windowsill joints during the rains, ensuring long-lasting protection. <br>\r\n\r\n<b>Dual Exposure Application:</b> Dr. Fixit Kwik N Ezee is <b>UV resistant</b>, making it ideal for both <b>indoor and outdoor applications</b>. From sealing leakages on the roof and parapet walls to bathroom and kitchen joints, it’s the perfect solution for fixing <b>sanitary joints</b>, <b>kitchen sink edges</b>, and <b>windowsills</b> during the monsoons. <br>', 350, 299, 10, 1, 1, 0, 'Dr. Fixit Kwik N Ezee Wall Gap & Crack Filler', 'Dr. Fixit Kwik N Ezee Wall Gap & Crack Filler', 'Dr. Fixit Kwik N Ezee Wall Gap & Crack Filler', '2025-02-04 00:19:47', '2025-02-04 00:19:47'),
(48, 13, 16, 'WD-40 Smart Straw 500ml | Multipurpose Spray to Clean Rust, Limescale, Jams, Stains, Hinges, Chains and Surfaces | All Purpose Cleaner for Home Improvement, Loosen Stuck & Rusted Parts | From Pidilite', 'wd-40-smart-straw-500ml', 'WD-40', 'The <b>WD-40 Smart Straw 500ml</b> is a <b>multipurpose spray</b> designed to clean rust, limescale, jams, stains, and more. <br> This all-purpose cleaner is ideal for <b>home improvement</b>, loosening stuck and rusted parts, and lubricating <b>hinges, chains</b>, and <b>bike frames</b>. <br> With a <b>500ml volume</b>, it is perfect for use on <b>countertops</b>, <b>sewing machines</b>, <b>automotive exteriors</b>, and various other surfaces.', '<b>Multipurpose Use:</b> The <b>WD-40 Smart Straw 500ml</b> is an <b>all-in-1 spray</b> designed for both <b>home improvement</b> and <b>automotive purposes</b>. It acts as a <b>rust remover</b>, <b>stain remover</b>, <b>lubricant</b>, and much more, offering countless utilities for various applications. <br>\r\n\r\n<b>Multi-Surface Applicability:</b> This versatile spray can be used on multiple surfaces such as <b>metal</b>, <b>iron</b>, <b>chrome</b>, <b>wood</b>, <b>aluminium</b>, and more. Whether at home, the office, on vehicles, or for commercial use, this spray provides effective solutions. <br>\r\n\r\n<b>Great for Lubrication:</b> The <b>WD-40 spray</b> is ideal for <b>lubricating</b> drawer channels, door hinges, sewing machines, cycle chains, and more. Its unique formula ensures that no external damage occurs to these surfaces while providing smooth operation. <br>\r\n\r\n<b>Great for Degreasing:</b> As an effective <b>degreasing agent</b>, the <b>WD-40</b> spray can remove grime, grease, and smudges from various surfaces like <b>wooden tables</b>, <b>countertops</b>, and even the <b>metallic surfaces</b> of cars and bikes, ensuring cleanliness and maintenance. <br>\r\n\r\n<b>Cleaning Agent:</b> This spray also functions as a powerful <b>cleaning agent</b>, removing stains, dirt, sticky residues, and dust particles with ease. It is effective for cleaning <b>automobile parts</b>, including <b>spark plugs</b> and <b>rusting showpieces</b>. Additionally, it can be used on various <b>tools and equipment</b>, including <b>bike frames</b>, <b>door locks</b>, <b>hinges</b>, <b>power tools</b>, <b>engines</b>, and <b>exhausts</b>.', 700, 400, 10, 1, 1, 0, 'WD-40 Smart Straw 500ml', 'WD-40 Smart Straw 500ml', 'WD-40 Smart Straw 500ml', '2025-02-04 00:23:03', '2025-02-04 00:23:03'),
(49, 13, 17, 'Stanley SXWT-FT520 Steel Hand Truck with 120 kg Capacity, Foldable Dolly Stack Truck with Telescopic Handle, Inbuilt Hand Grip with Knuckle Protection and Pneumatic Wheels, Yellow, (52 x 48 x 113 cm)', 'stanley-sxwt-ft520-steel-hand-truck', 'Stanley', 'The <b>Stanley SXWT-FT520 Steel Hand Truck</b> is a <b>foldable dolly stack truck</b> with a <b>120 kg capacity</b>. <br> Made from <b>alloy steel</b> and <b>plastic</b>, this <b>yellow hand truck</b> features a <b>telescopic handle</b>, <b>inbuilt hand grip</b> with knuckle protection, and <b>pneumatic wheels</b> for smooth handling. <br> Dimensions: <b>52 x 48 x 113 cm</b> and weight: <b>10 kg</b>. Perfect for heavy-duty use and easy maneuverability.', '<b>FOLDABLE HAND TRUCK</b> - The <b>Stanley Steel Hand Truck</b> has a <b>120 kg carrying capacity</b>, making it ideal for transporting heavy, bulky, and large items, boxes, and furniture around the home, garden, or workplace. <br>\r\n\r\n<b>SOLID FRAME AND WHEEL DESIGN</b> - This hand truck features a <b>solid steel frame</b> for enhanced strength and durability. It also includes <b>anti-puncture pneumatic wheels</b> for easy and safe steering on rugged surfaces. The <b>telescopic plastic grip handle</b> with knuckle protection ensures a comfortable and secure grip. <br>\r\n\r\n<b>COMPACT FOR CONVENIENT STORAGE</b> - The <b>top frame</b> slides into the <b>bottom frame</b> for easy storage. This <b>versatile utility foldable stair cart</b> folds and opens in seconds, and the <b>base plate</b> can be folded inwards after use. Additionally, it comes with a <b>steel guard plate</b> to protect loads from the wheels during transport. <br>\r\n\r\n<b>SECURE MANOEUVRING</b> - Weighing about <b>10 kg</b>, this <b>heavy-duty truck</b> features a strong, rigid steel handle for secure moving of loads. The <b>strong base plate</b> makes the truck highly manoeuvrable, making it ideal for use in constricted spaces. <br>\r\n\r\n<b>APPLICATIONS</b> - The <b>Stanley Hand Truck</b> is perfect for moving oversized items of all shapes. It is widely used inside and outside <b>commercial warehouses</b>, <b>loading docks</b>, <b>industrial factories</b>, <b>retail stores</b>, by <b>delivery services</b>, <b>manufacturing plants</b>, and <b>professional movers</b>.', 8420, 6870, 9, 1, 1, 0, 'Stanley SXWT-FT520 Steel Hand Truck', 'Stanley SXWT-FT520 Steel Hand Truck', 'Stanley SXWT-FT520 Steel Hand Truck', '2025-02-04 00:28:55', '2025-02-07 04:12:21');
INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `name`, `slug`, `brand`, `small_description`, `description`, `original_price`, `selling_price`, `quantity`, `trending`, `featured`, `status`, `meta_title`, `meta_keyword`, `meta_description`, `created_at`, `updated_at`) VALUES
(50, 13, 17, 'EQUAL 500kg Capacity Plastic Foldable Platform Trolley For Heavy Weight/Material Handling Goods Trolley For Home, Office, Warehouse & Industries - 63cm x 105cm (5\" Wheel/Blue)', 'equal-500kg-capacity-plastic-foldable-platform-trolley', 'EQUAL', '<b>EQUAL 500kg Capacity Plastic Foldable Platform Trolley</b> - This <b>heavy-duty platform trolley</b> is designed for material handling with a <b>500kg weight capacity</b>. Ideal for use in <b>home</b>, <b>office</b>, <b>warehouses</b>, and <b>industries</b>, it provides an efficient solution for moving heavy goods. <br>\r\n\r\n<b>Durable Construction</b> - Made from high-quality <b>polypropylene</b>, this trolley is built to last and is capable of withstanding heavy loads. <br>\r\n\r\n<b>Convenient and Foldable</b> - The <b>foldable design</b> allows for easy storage and portability when not in use. <br>\r\n\r\n<b>Size & Wheels</b> - With dimensions of <b>63cm x 105cm</b> and <b>5\" wheels</b>, this trolley ensures smooth movement even with heavy items. <br>\r\n\r\n<b>Color</b> - The trolley comes in a vibrant <b>blue</b> color, adding a professional touch to its practical functionality.', '<b>Material & Color:</b> The platform of the trolley is crafted from <b>high-density polypropylene</b>, providing superior toughness and resistance to pressure. Additionally, it features a <b>bottom reinforcement panel</b> that ensures long-lasting durability. The folding handle is made of <b>chrome steel</b>, finished in a vibrant <b>blue color</b> for both style and strength. <br>\r\n\r\n<b>Size & Capacity:</b> The <b>platform size</b> measures <b>105 x 63W x 14H cm</b>, with a sturdy <b>item weight of 17.5 kg</b>. The trolley has an impressive <b>maximum capacity of 500 kg</b>, making it suitable for transporting heavy-duty materials. <br>\r\n\r\n<b>Durable Wheels:</b> Equipped with <b>3 swivel wheels</b> and <b>2 fixed wheels</b> (5 inches), this platform trolley offers smooth movement across various surfaces. The swivel wheels are designed to rotate <b>360°</b> for enhanced maneuverability, making it easy to navigate tight spaces. Suitable for both <b>indoor</b> and <b>outdoor</b> use, it ensures convenience wherever it\'s needed. <br>\r\n\r\n<b>Multiple Use:</b> This foldable, <b>multi-purpose trolley</b> is perfect for transporting large or multiple items at once. The <b>high-quality anti-slip PVC rubber platform</b> provides extra grip, keeping your items secure during transport. It’s an ideal addition to any <b>workspace</b>, <b>job site</b>, <b>garden</b>, or <b>grocery store</b>, offering versatility and functionality. <br>\r\n\r\n<b>Assembly Instruction:</b> To assemble the trolley, attach the two <b>fixed casters</b> to the front, the two <b>swivel casters</b> to the rear, and one <b>swivel caster</b> to the middle. Ensure that all <b>bolts and washers</b> are securely tightened. For support, you can reach customer service at <b>1800 203 7688</b>.', 7999, 5850, 7, 1, 1, 0, 'EQUAL 500kg Capacity Plastic Foldable Platform Trolley', 'EQUAL 500kg Capacity Plastic Foldable Platform Trolley', 'EQUAL 500kg Capacity Plastic Foldable Platform Trolley', '2025-02-04 00:32:43', '2025-02-20 00:19:41'),
(51, 13, 18, 'ESAW 2500x Pathological Doctor Compound Student Binocular Microscope for Laboratory, Magnification 40x to 2500x (Field 18mm)', 'esaw-binocular-microscope-for-laboratory', 'ESAW', '<b>ESAW 2500x Pathological Doctor Compound Student Binocular Microscope</b> is an advanced laboratory microscope designed for high-precision studies. <br> Featuring a magnification range from 40x to 2500x with a field of view of 18mm, it ensures detailed observations. <br> The microscope is built with a sturdy metal frame and has a sleek white finish. <br> It also includes a bright LED light source for clear visibility. <br> With a real angle of view of 45 degrees, it offers comfortable and ergonomic viewing.', '<b>1500x High Point Clear Observations</b> is an advanced microscope designed for precision and clarity in scientific analysis. <br> It offers <b>6 magnification settings</b>: 40x, 100x, 250x, 400x, 1000x, and 1500x, allowing for versatile use in various laboratory applications. <br> With a <b>1-year ESAW Microscopes warranty</b>, this microscope ensures reliable performance, although please note that <b>no breakage is included</b> in the warranty. <br> The microscope features <b>wide-field pairs of 10x and 15x anti-fungal, anti-reflection coated optics</b>, which provide superior clarity and durability for long-term use. <br> For lighting, the <b>LED illumination</b> ensures bright and clear images, with the added convenience of a <b>battery backup</b> that lasts for 3-4 hours, ensuring continuous operation even during power interruptions. <br> Whether for educational or professional use, this microscope delivers high-quality performance and exceptional clarity.', 13555, 9575, 10, 1, 1, 0, 'ESAW  Binocular Microscope for Laboratory', 'ESAW  Binocular Microscope for Laboratory', 'ESAW  Binocular Microscope for Laboratory', '2025-02-04 00:45:42', '2025-02-04 00:45:42'),
(52, 13, 18, '3M Littmann Classic III Monitoring Stethoscope, Black Tube, 27 inch, 5620', '3m-littmann-classic-iii-monitoring-stethoscope', 'Littmann', '<b>3M Littmann Classic III Monitoring Stethoscope</b> is a high-quality stethoscope designed for accurate monitoring. <br> Featuring a <b>black tube</b> and <b>27-inch length</b>, it provides comfort and ease during use. <br> The <b>stainless steel exterior finish</b> ensures durability and a sleek appearance. <br> Weighing only <b>0.4 kilograms</b>, this stethoscope is lightweight for extended use without discomfort. <br> Trusted by professionals, the <b>Littmann</b> brand guarantees precision and reliability in every auscultation.', 'The <b>stainless steel chestpiece</b> of the 3M Littmann Classic III Monitoring Stethoscope is <b>precision-machined</b> into an <b>aesthetically pleasing</b> and <b>less angular shape</b>, ensuring a professional and sleek design. <br> The <b>stem</b> features an <b>open side indicator</b> for easy orientation, helping healthcare professionals use the stethoscope effectively. <br> For added comfort, the <b>snap-tight eartips</b> have a <b>soft, smooth surface</b>, which not only provides a <b>comfortable acoustic seal</b> but also ensures a <b>comfortable fit</b> for extended wear. <br> These thoughtful design features combine to deliver both high performance and comfort during clinical use.', 13990, 8990, 10, 1, 1, 0, '3M Littmann Classic III Monitoring Stethoscope', '3M Littmann Classic III Monitoring Stethoscope', '3M Littmann Classic III Monitoring Stethoscope', '2025-02-04 00:48:42', '2025-02-04 00:48:42'),
(53, 13, 21, 'SECUREMENT® (Size-16 x 12) Tamper Proof Polybags Bags/Pouches/Cover 55 Micron for Shipping/Packing [Pack of >50 Pcs. >>with Pod)', 'securement-tamper-proof-polybags-bagspouchescover', 'SECUREMENT', '<b>SECUREMENT® Tamper Proof Polybags</b> (Size-16 x 12) are designed to provide secure and reliable packaging for your shipments. <br> Featuring a <b>tamper-evident seal</b>, these bags offer an extra layer of protection against tampering and theft. <br> Made from <b>tear-resistant</b> and <b>stretchable plastic material</b>, they ensure that your items arrive intact and undamaged. <br> With a thickness of <b>51 microns</b>, these bags are strong enough to withstand the rigors of shipping and handling. <br> Their <b>versatile design</b> makes them ideal for a wide range of applications, including <b>e-commerce</b>, <b>courier services</b>, and more. <br> The <b>waterproof design</b> keeps items safe from liquids, protecting them from rain or snow during transit.', '<b>SECUREMENT® Tamper Proof Polybags</b> (Size-16 x 12) are the perfect solution for secure shipping and packing needs. <br> These bags come with a <b>tamper-evident seal</b> that provides an additional layer of <b>security</b> against tampering and theft, ensuring that the contents remain safe during transit. <br> Constructed from a <b>tear-resistant and stretchable plastic material</b>, these polybags are designed to handle the rigors of shipping, making sure your shipments arrive in the same condition as when they were packed. <br> With a thickness of <b>51 microns</b>, the bags are strong enough to withstand rough handling while keeping the contents secure. <br> Their <b>versatile design</b> makes them suitable for a variety of applications, including <b>e-commerce, courier services,</b> and many other shipping needs. <br> In addition to being durable, the <b>waterproof design</b> ensures that the items inside are kept safe from damage caused by rain or snow, providing extra peace of mind during delivery. <br> Available in a <b>pack of over 50 pieces</b>, these polybags are a reliable and cost-effective packaging solution for any business.', 450, 250, 10, 0, 0, 0, 'SECUREMENT®  Tamper Proof Polybags Bags/Pouches/Cover', 'SECUREMENT®  Tamper Proof Polybags Bags/Pouches/Cover', 'SECUREMENT®  Tamper Proof Polybags Bags/Pouches/Cover', '2025-02-04 01:03:23', '2025-02-04 01:03:23'),
(54, 13, 20, 'GLUN® Electronic Portable Digital LED Screen Luggage Weighing Scale, 50 kg/110 Lb For Multi-Purpose Use.', 'glun-electronic-portable-digital-led-screen-luggage-weighing-scale', 'GLUN', '<b>GLUN® Electronic Portable Digital LED Screen Luggage Weighing Scale</b> is a convenient and reliable tool for measuring luggage weight. <br> With a capacity of <b>50 kg/110 lbs</b>, it’s perfect for travel and multi-purpose use. <br> The <b>black</b> design adds a sleek, modern look, and its <b>lightweight</b> feature ensures easy portability. <br> Equipped with a <b>backlit LCD display</b>, the scale offers clear readings in any lighting, and the <b>auto shut-off</b> function helps conserve battery life. <br> This scale is an essential tool for travelers, providing both <b>accuracy</b> and <b>convenience</b>.', '<b>Portable LCD Electronic Balance Digital Scale</b> is a compact and <b>lightweight</b> weighing scale that’s perfect for on-the-go use. <br> Its small size makes it <b>convenient to carry</b> and store, easily fitting in your pocket or tackle box. <br> With a <b>capacity of 110lb/50kg</b> and <b>accuracy of 5g or 10g</b>, it delivers precise measurements, making it ideal for various applications. <br> The <b>LCD screen</b> clearly displays weight in <b>g/kg/lb/oz</b>, offering versatile measurement options. <br> Features like a <b>convenient weighing unit switch</b> and <b>data lock</b> ensure ease of use, while the <b>overload indication</b> helps protect the scale. <br> The <b>auto power off</b> function activates after 120 seconds of inactivity, conserving battery life. <br> The <b>blue LCD backlight</b> makes it easy to read the displayed value both during the day and at night, offering ultimate convenience for any situation.', 899, 359, 10, 1, 1, 0, 'GLUN® Electronic Portable Digital LED Screen Luggage Weighing Scale', 'GLUN® Electronic Portable Digital LED Screen Luggage Weighing Scale', 'GLUN® Electronic Portable Digital LED Screen Luggage Weighing Scale', '2025-02-04 01:07:29', '2025-02-04 01:07:29'),
(55, 14, 22, 'KYARI Jade Plant, Spide Plant, Oyster Plant, Rhoeo Combo of 4 Indoor Plants for Living Room | Live Plants | Plants with Black Self Watering Pot for Home | Air purifier plants for Home Decor', 'kyari-jade-plant', 'KYARI', '<b>KYARI Jade Plant, Spider Plant, Oyster Plant, Rhoeo Combo of 4 Indoor Plants</b><br>\r\n<b>Plant or Animal Product Type:</b> Jade Plant, Spider Plant, Oyster Plant, Rhoeo<br>\r\n<b>Indoor/Outdoor Usage:</b> Indoor<br>\r\n<b>Brand:</b> KYARI<br>\r\n<b>Material Feature:</b> Organic<br>\r\n<b>Colour:</b> Pack of 4 - Jade, Spider, Oyster & Rhoeo<br>\r\n<b>Item Weight:</b> 1680 Grams<br>\r\n<b>Net Quantity:</b> 1.0 count<br>\r\n<b>Product Care Instructions:</b> Indirect Sunlight<br>\r\n<b>Soil Type:</b> Peat Soil<br>\r\n<b>Moisture Needs:</b> Moderate Watering<br>', '<b>HOW ARE PLANTS SHIPPED?</b><br>\r\nPlants are shipped in sturdy packaging to ensure the safety of the plant and prevent spillage of manure and coco peat. The shipping box has an air hole for ventilation, and the plants are adequately watered to stay alive and green for up to 7 days.<br><br>\r\n\r\n<b>HOW TO TAKE CARE OF PLANTS?</b><br>\r\nWater once a week in summer and once a month in winter. Keep in moderate to bright indirect sunlight. Avoid temperature shock by shifting plants between indoors and outdoors for better growth. Perfect low-maintenance plants that can purify air in your home or office.<br><br>\r\n\r\n<b>IS TAP WATER GOOD FOR PLANTS?</b><br>\r\nDon\'t use chlorine water (tap water) as it kills the roots. If the coco peat becomes light brown or dry, it should be sprayed with drinking water.<br><br>\r\n\r\n<b>IS THE POT BIG OR SMALL?</b><br>\r\nIt is a small pot with a small plant. Lightweight and perfect for placement on the window, drawing room, bedroom, dining table, TV stands, office desk, or tabletop. You can also buy it as a gift for friends, family, or for occasions like anniversaries, birthdays, farewells, etc. The height is 11.5 cm, and the diameter is 8 cm.', 1899, 1199, 10, 0, 0, 0, 'KYARI Jade Plant', 'KYARI Jade Plant', 'KYARI Jade Plant', '2025-02-04 04:17:20', '2025-02-04 04:17:20'),
(56, 14, 22, 'UGAOO Palak or Spinach Vegetable Seeds (Green, Pack of 16 g) -1700 Seeds', 'ugaoo-palak-or-spinach-vegetable-seeds', 'UGAOO', '<b>UGAOO Palak or Spinach Vegetable Seeds</b><br>\r\nPlant Type: <b>Vegetables</b><br>\r\nUsage: <b>Outdoor</b><br>\r\nBrand: <b>UGAOO</b><br>\r\nMaterial: <b>Organic</b><br>\r\nColour: <b>Green</b><br>\r\nSpecial Feature: <b>Heirloom</b><br>\r\nBlooming Period: <b>Year Round</b><br>\r\nItem Weight: <b>16 Grams</b><br>\r\nSunlight Exposure: <b>Full Sun</b><br>\r\nNet Quantity: <b>1.00 Count</b><br>', '<b>Packet contains:</b> 1-Pack Seeds.<br>\r\n<b>Season of sowing:</b> All seasons.<br>\r\n<b>Mode of sowing:</b> Seeds are sown directly in raised beds or containers.<br>\r\n<b>Germination time:</b> 6 to 8 days from sowing.<br>\r\n<b>Harvesting:</b> 25 to 30 days from sowing.<br>', 145, 99, 8, 0, 0, 0, 'UGAOO Palak or Spinach Vegetable Seeds', 'UGAOO Palak or Spinach Vegetable Seeds', 'UGAOO Palak or Spinach Vegetable Seeds', '2025-02-04 04:22:34', '2025-02-24 23:21:53'),
(57, 14, 23, 'NAYRA Black Color Strong Legs Metal Round stands For Plant Pot Flower Pot Round Stand For Planter indoor and Outdoor (round stand) (SET OF 8)', 'nayra-metal-round-stands-for-plant-pot', 'NAYRA', '<b>NAYRA Black Color Strong Legs Metal Round Stands</b> <br>\r\nPerfect for both indoor and outdoor use, these <b>metal round stands</b> are designed to provide strong and stable support for your plant pots and flower pots. <br>\r\nThe <b>rust-resistant</b> material ensures durability and long-lasting performance, making it ideal for any garden or home setting. <br>\r\nThis set includes <b>8 stands</b> to accommodate multiple planters, adding elegance and practicality to your space.', '<b>Premium Quality Planter Stand</b> <br>\r\nThis planter stand is welded from the <b>best quality iron metal</b> to ensure maximum strength and sturdiness. It’s a heavy-duty stand designed to hold <b>small, medium, and large planters</b> with ease. Whether it’s a delicate flower pot or a heavy planter, this stand can support the weight without easily deforming. The <b>rust-resistant</b> finish ensures long-lasting durability, making it perfect for both indoor and outdoor use. <br><br>\r\n\r\n<b>Designed for the Design-Conscious Gardener</b> <br>\r\nCrafted with <b>elegance</b> in mind, this planter stand is perfect for the <b>design-conscious gardener</b> looking to enhance their home or garden decor. The <b>smooth, curved legs</b> ensure that the stand won’t scratch or damage your floors or furniture, offering both functionality and style. Its <b>modern design</b> makes it an ideal piece for your <b>art decor</b> or as a thoughtful <b>gift</b> for any plant enthusiast. <br><br>\r\n\r\n<b>Durable and Attractive Design</b> <br>\r\nThe planter stand features a <b>modern and elegant design</b> that is not only durable but also visually appealing. Its smooth, curved pegs are <b>safe for your furniture</b> and floors, providing an aesthetic touch while protecting surfaces from scratches. This stand is designed to complement a variety of plant types, showcasing plants and flowers beautifully while adding style to any space. <br><br>\r\n\r\n<b>Multi-Purpose for Home and Garden</b> <br>\r\nPerfect for both <b>indoor</b> and <b>outdoor</b> spaces, these planter stands are ideal for <b>home gardens, balconies, patios, terraces, or as part of your interior decor</b>. Whether placed in your living room, office, or outdoor garden, this stand adds both organizational and decorative value to your space. Simply pair it with some beautiful pots to create a stunning arrangement. <br><br>\r\n\r\n<b>Heavy Duty, Rust-Proof, and Ready to Use</b> <br>\r\nThis <b>metal potted plant stand</b> is made of <b>powder-coated iron</b>, ensuring it remains durable and resistant to rust, making it suitable for both <b>indoor</b> and <b>outdoor</b> use. Whether on the floor, deck, patio, lawn, or garden, this stand will maintain its strength and appearance. The stand is <b>ready to use right out of the box</b>, making it a hassle-free addition to your space. <br><br>\r\n\r\n<b>Ideal for Various Settings</b> <br>\r\nThis versatile planter stand can be placed in various settings such as your <b>home garden, balcony garden, indoor spaces, office, hotel, or bar</b>. It adds a touch of elegance and organization wherever you choose to display it.', 1299, 499, 10, 0, 0, 0, 'NAYRA Metal Round stands For Plant Pot', 'NAYRA Metal Round stands For Plant Pot', 'NAYRA Metal Round stands For Plant Pot', '2025-02-04 04:57:31', '2025-02-04 04:57:31'),
(58, 14, 23, 'Snazzy Plant Stand 3 Tier Indoor Outdoor Tall Corner Hanging Plant Shelf Metal Flower Stands Ladder Plant Holder for Room Balcony Garden Patio Multiple Plants, Dark Grey', 'snazzy-hanging-plant-shelf-metal-flower-stands', 'Snazzy', '<b>Snazzy Plant Stand - 3 Tier Indoor/Outdoor</b> <br>\r\nThis <b>3-tier plant stand</b> by <b>Snazzy</b> is the perfect addition to your home, balcony, garden, or patio. Made from high-quality <b>iron and metal</b>, it offers both durability and style for showcasing your plants. <br><br>\r\n\r\nWith its <b>tall, corner design</b>, this ladder-style plant shelf allows you to display multiple plants in a compact space. Its <b>dark grey</b> finish adds a modern touch to any setting. <br><br>\r\n\r\n<b>Dimensions:</b> 71.2 x 24.4 x 142 cm <br>\r\n<b>Weight:</b> 2 kilograms', '<b>Unique Hanging Design</b><br>\r\nWith the addition of a hanging function on top of the 3-tier plant stand, this tall plant stand allows you to better display your favorite plants, making it perfect for both <b>indoor</b> and <b>outdoor</b> settings.<br><br>\r\n\r\n<b>Practical Plant Shelf</b><br>\r\nThis <b>metal plant stand</b> offers large capacity and is space-saving, capable of holding up to <b>12 pots</b> of flowers. It can also be used as a shelf or shoe rack and is versatile enough to be placed in corners, balconies, living rooms, bedrooms, kitchens, garages, and more.<br><br>\r\n\r\n<b>Sturdy Structure</b><br>\r\nConstructed from <b>100% iron</b> with a waterproof and rustproof spray paint coating, this plant stand is designed to be strong, durable, and resistant to rust. It can withstand different indoor and outdoor weather conditions.<br><br>\r\n\r\n<b>Easy to Assemble</b><br>\r\nThe plant stand is designed for simple construction, allowing you to easily assemble it in just a few minutes. You can also refer to the installation video or assembly instructions for further guidance.<br><br>\r\n\r\n<b>Perfect After-Sales Guarantee</b><br>\r\nIf you have any questions or concerns about this plant shelf, feel free to contact us anytime via Buyer Message for quick assistance!', 5495, 2195, 8, 0, 0, 0, 'Snazzy Hanging Plant Shelf Metal Flower Stands', 'Snazzy Hanging Plant Shelf Metal Flower Stands', 'Snazzy Hanging Plant Shelf Metal Flower Stands', '2025-02-04 05:03:30', '2025-02-28 01:03:54'),
(59, 14, 25, 'WAAREE II Pack of 10, 5.7kW II 575 Watt Topcon Solar Panel II N Type Bifacial Solar Panel II 144 Half-Cut Cell II Topcon Bifacial, 5.7kW.', 'waaree-575-watt-topcon-solar-panel', 'WAAREE', '<b>WAAREE II Pack of 10, 5.7kW Topcon Solar Panel</b><br>\r\nThe <b>WAAREE II Pack</b> features <b>10 solar panels</b>, each with a <b>575 Watt</b> capacity, totaling <b>5.7kW</b>. Made from <b>Topcon Bifacial</b> technology, these <b>N-Type Bifacial Solar Panels</b> are designed for high efficiency and durability. <br><br>\r\n\r\n<b>Dimensions:</b> 113.3L x 3.5W x 228H cm <br>\r\n<b>Weight:</b> 325 kg <br>\r\n<b>Efficiency:</b> High Efficiency for optimal power generation.', '<b>High Efficiency Bifacial Solar Panel</b><br>\r\nThe <b>WAAREE 575 Watt Bifacial Topcon Panel</b> is a cutting-edge solar panel designed to maximize energy production. With its innovative bifacial technology, this panel generates energy from both the <b>front</b> and <b>back sides</b>, significantly increasing its overall efficiency.<br><br>\r\n\r\nThis unique design allows the panel to capture more <b>sunlight</b> from reflected light, making it capable of generating more <b>power</b> compared to conventional solar panels. Whether installed on rooftops, open fields, or commercial setups, it can effectively harness solar energy under various conditions.<br><br>\r\n\r\nThe <b>Topcon Bifacial Technology</b> incorporated in this solar panel ensures optimal performance, even in low-light environments. The result is an ideal solution for a variety of applications, including <b>residential</b>, <b>commercial</b>, and <b>industrial</b> use.<br><br>\r\n\r\nWith its high efficiency, this panel helps in reducing overall energy costs, contributing to a more sustainable energy future.<br>', 189999, 127999, 10, 1, 1, 0, 'WAAREE 575 Watt Topcon Solar Panel.', 'WAAREE 575 Watt Topcon Solar Panel.', 'WAAREE 575 Watt Topcon Solar Panel.', '2025-02-04 05:20:21', '2025-02-04 05:20:21'),
(60, 14, 25, 'Epyz 150Watt Solar Street Light Outdoor Waterproof with Remote 392 Led Motion Sensor Light and Dusk to Dawn for Garden, Street, Lawn [ with Out Pole ] [ Pack of 1, Warm Yellow ]', 'epyz-150watt-solar-street-light', 'Epyz', '<b>Epyz 150Watt Solar Street Light</b><br>\r\nThe <b>Epyz 150Watt Solar Street Light</b> is a high-quality, solar-powered light designed for outdoor use. With <b>392 LEDs</b> and <b>motion sensor</b> functionality, it provides bright, efficient lighting for gardens, streets, and lawns. The <b>waterproof plastic</b> material ensures durability, while the <b>dusk-to-dawn</b> feature optimizes energy use. Its <b>hexagon style</b> and <b>warm yellow</b> light add a stylish touch to your outdoor space. Ideal for <b>garages, pathways, and outdoor areas</b>, this light operates on solar power, reducing electricity costs. <br> Dimensions: <b>26L x 6W x 62H cm</b>, <b>without pole</b>.', '<b>NO ELECTRICITY BILL & WIRELESS</b><br>\r\nThis <b>solar-powered light</b> eliminates the need for electricity bills, as it converts solar energy into electricity. No wires are required, making installation quick and easy. Perfect for areas with no lighting such as <b>driveways, paths, rooftops, walkways, garages, backyards, farms, countryside roads, patios, barns, courts, and dark spaces.</b><br>\r\n\r\n<b>HIGH EFFICIENT SOLAR PANELS</b><br>\r\nEquipped with a <b>6V/12W polycrystalline solar panel</b>, this light converts up to <b>20% of sunlight</b> into electrical energy. The built-in <b>12000mAh LiFePO4 battery</b> can be fully charged in just 6 hours, providing <b>12 hours of continuous working time</b> for long-lasting illumination.<br>\r\n\r\n<b>MOTION & LIGHT SENSOR</b><br>\r\nThe <b>dusk-to-dawn security light</b> charges during the day and automatically lights up at night. With <b>motion sensor</b> capabilities, it adjusts brightness and lighting modes, ensuring optimal efficiency.<br>\r\n\r\n<b>TWO MODES AND REMOTE CONTROL</b><br>\r\nChoose between two modes: \r\n1) <b>High light when motion is detected</b>, switching to dim light after motion stops. \r\n2) <b>Constant illumination for 6 to 8 hours</b>. Use the remote control to easily adjust brightness and select the <b>no sensor mode</b> with time options of <b>2, 3, or 4 hours</b>.<br>\r\n\r\n<b>WATERPROOF & DURABLE</b><br>\r\nMade from <b>durable ABS material</b>, this light is built to withstand harsh outdoor weather conditions. It operates in extreme temperatures, from <b>-50℉ to 140℉</b>, and is highly reliable. The recommended installation height is between <b>13 and 16.4 feet</b> for optimal performance.', 5999, 3399, 10, 1, 1, 0, 'Epyz 150Watt Solar Street Light', 'Epyz 150Watt Solar Street Light', 'Epyz 150Watt Solar Street Light', '2025-02-04 05:30:02', '2025-02-04 05:30:02'),
(61, 14, 26, 'Ugaoo Organic Potting Garden Soil Mix for Plants Home Garden 5 Kg', 'ugaoo-organic-potting-garden-soil-mix-for-plants', 'UGAOO', 'Ugaoo Organic Potting Garden Soil Mix is a high-quality, nutrient-rich soil designed for healthy plant growth. <b>Ideal for home gardens</b>, this 5 kg pack provides the perfect blend of organic materials to support your plants\' needs, promoting strong roots and vibrant foliage. <b>Perfect for all types of indoor and outdoor plants.</b><br>', 'Garden Soil Mix is a premium organic potting soil, specially formulated for a wide range of plants. <b>This nutrient-rich mixture</b> includes a perfect blend of red soil and cow manure, providing plants with essential nutrients for healthy growth. <b>Ideal for both indoor and outdoor plants,</b> including flowering plants, cactus, succulents, and even vegetables and herbs. <br><b>Ready to use straight from the pack,</b> no further mixing required, making it convenient and easy to work with. This custom-blended soil mix ensures optimal growth conditions for all varieties of pot plants and bedding plants, enhancing the health and beauty of your garden.', 499, 369, 10, 1, 0, 0, 'Ugaoo Organic Potting Garden Soil Mix for Plants', 'Ugaoo Organic Potting Garden Soil Mix for Plants', 'Ugaoo Organic Potting Garden Soil Mix for Plants', '2025-02-04 05:43:47', '2025-02-04 05:43:47'),
(63, 14, 26, 'TrustBasket Potting Soil 5kg 100% Natural & Organic, Ready-to-Use Soil Mix | Nutrient-Rich, High Water Retention, Anti-Fungal, Super Fertile for All Plants | Perfect for Indoor Outdoor & Home Gardens', 'trustbasket-potting-soil', 'TrustBasket', 'TrustBasket Potting Soil is a 100% natural and organic, ready-to-use soil mix that is perfect for all types of plants. <b>Rich in nutrients</b> and <b>high in water retention,</b> this soil provides the ideal environment for healthy plant growth. <br>With anti-fungal properties, it ensures your plants stay disease-free, making it perfect for both indoor and outdoor gardens. <br><b>Super fertile</b> and versatile, this potting mix supports all plant varieties, from houseplants to garden blooms, delivering exceptional results.', 'TrustBasket 100% Natural & Organic Potting Soil is the perfect choice for healthier, vibrant plants. <b>Enriched with organic nutrients</b>, this eco-friendly soil is free from harmful chemicals, making it safe for both your plants and the environment. <br> It comes <b>ready-to-use</b>, eliminating the need for any additional preparation, allowing you to start planting right away. <br> This nutrient-rich soil is <b>ideal for flowering plants, vegetables, and indoor greenery</b>, ensuring lush, vibrant growth. <br> With <b>high water retention</b>, it helps keep the soil hydrated for longer periods, allowing for optimal root absorption and preventing dryness. <br> The <b>anti-fungal protection</b> ensures your plants remain safe from diseases, creating a thriving garden environment. <br> The <b>super fertile mix</b> improves soil structure and boosts fertility, offering the perfect growing medium for strong, robust plants. <br> This <b>versatile solution</b> works wonderfully for indoor, outdoor, balcony, and home gardens, catering to the needs of all plant types.', 599, 350, 10, 1, 0, 0, 'TrustBasket Potting Soil', 'TrustBasket Potting Soil', 'TrustBasket Potting Soil', '2025-02-04 05:46:30', '2025-02-04 05:46:30'),
(64, 14, 27, 'Kraft Seeds by 10CLUB Assorted Hand Pruner Cutter - 1 Pc (Steel Blades) Heavy Duty Gardening Cutter Tool | Plant Cutter for Home Garden | Wood Branch Trimmer | Grass Cutting Accessory', 'kraft-seeds-by-10club-assorted-hand-pruner-cutter', 'Kraft', 'The Kraft Seeds Assorted Hand Pruner Cutter is a <b>heavy-duty gardening tool</b> designed for <b>efficient cutting and trimming</b>. <br> Featuring <b>steel blades</b>, this pruner is perfect for trimming plants, cutting wood branches, and even grass. <br> Lightweight and <b>easy to use</b>, it\'s ideal for home gardens and all your gardening needs.', 'The Kraft Seeds Assorted Hand Pruner Cutter is made from <b>high-quality stainless steel</b> with <b>colorful plastic handles</b>, offering a durable and ergonomic design. <br> It features <b>high-carbon steel blades</b> with Ultra-fine Polishing Technology, ensuring <b>precision and sharpness</b> for cutting. <br> The <b>ergonomically designed, non-slip handles</b> provide comfort and control during use. <br> Additionally, the <b>sap groove design</b> prevents the blades from sticking by channeling off sap, keeping them clean for longer use. <br> This pruner can cut tree branches up to <b>3/4\" diameter</b>, making it ideal for a variety of trimming tasks. <br> Backed by an <b>exclusive lifetime guarantee</b>, Kraft Seeds ensures top-quality products for your gardening needs. If you\'re not fully satisfied, their customer service is ready to assist you.', 279, 199, 8, 1, 0, 0, 'Kraft Seeds by 10CLUB Assorted Hand Pruner Cutter', 'Kraft Seeds by 10CLUB Assorted Hand Pruner Cutter', 'Kraft Seeds by 10CLUB Assorted Hand Pruner Cutter', '2025-02-04 05:51:45', '2025-02-28 01:04:48'),
(65, 14, 27, 'Jakmister 900 Watts (Unbreakable Body Sparkless Technology) 100% Copper Air Blower', 'jakmister-900-watts-air-blower', 'Jakmister', 'The <b>Jakmister 900 Watts Air Blower</b> features an <b>unbreakable body</b> with <b>sparkless technology</b> for safe and reliable performance. <br> This <b>handheld blower</b> is powered by <b>100% copper motor</b>, ensuring high efficiency and long-lasting durability. <br> It operates on <b>220 volts</b> and is <b>corded electric</b>, making it ideal for both indoor and outdoor use. <br> Lightweight at just <b>1.5 kg</b>, this blower comes with a convenient <b>bag</b> for easy storage. <br> The sleek <b>black and red design</b> makes it a stylish addition to your tool collection.', 'The <b>Jakmister 900 Watts Air Blower</b> is built with an <b>unbreakable body</b> that ensures <b>long-lasting durability</b> and reliability, providing a robust tool that withstands frequent use. <br> It features <b>sparkless technology</b>, a safety enhancement that prevents sparks, making it a safe choice for various environments. <br> Powered by a <b>100% copper motor</b>, this blower is known for its <b>efficiency, reliability, and extended lifespan</b>, offering superior performance with every use. <br> Its <b>versatile design</b> makes it perfect for a wide range of tasks, from cleaning to industrial applications, catering to both light and heavy-duty needs. <br> The <b>efficient airflow</b> ensures quick and powerful air delivery, making it ideal for <b>cleaning, drying, and other applications</b> that require fast and effective air movement.', 2899, 1199, 8, 1, 1, 0, 'Jakmister 900 Watts Air Blower', 'Jakmister 900 Watts Air Blower', 'Jakmister 900 Watts Air Blower', '2025-02-04 06:02:55', '2025-02-24 23:16:21'),
(66, 14, 28, 'DVI 35CC 4STROKE PORTABLE PETROL WATER PUMP (1.5 INCH) USED FOR AGRICULTURE, HIGH RISE BUILDINGS, PROCESS INDUSTRIES, GARDENS, WATER LOGGING (WATER PUMP (WATER PUMP (1.5 INCH) 4 STROKE/35CC)', 'dvi-35cc-4stroke-portable-petrol-water-pump-15-inch', 'DVI', 'The <b>DVI 35CC 4-Stroke Portable Petrol Water Pump</b> is a powerful <b>fuel-powered</b> water pump designed for efficient water transfer. <br> Ideal for <b>agriculture, high-rise buildings, process industries, and gardens</b>, it provides reliable performance in various environments. <br> With a <b>1.5-inch hose diameter</b>, this pump is capable of handling water logging and other water management tasks with ease. <br> Its <b>metal construction</b> ensures durability and long-lasting use, while the <b>compact design</b> makes it easy to transport and store.', 'The <b>DVI 35CC 4-Stroke Portable Petrol Water Pump</b> is built to deliver superior performance with its <b>heavy-duty metal forged impeller</b> featuring vane-type fins. <br> This ensures <b>higher suction power</b> and a <b>high discharge</b> in its operating range, making it ideal for <b>agriculture, irrigation, water supply, and more</b>. <br> With a <b>vertical suction capacity of 20 feet</b>, <b>horizontal flow capacity of 1000 feet</b>, and a <b>head capacity of 40-45 feet</b>, this pump efficiently handles various water pumping tasks. <br> It runs on <b>pure petrol</b> with an <b>air-cooled engine</b> for <b>fuel efficiency</b> and <b>easy maintenance</b>. <br> The <b>compact and portable design</b> allows for easy transport and usage across different settings, from <b>gardens to industrial water circulation</b>. <br> Ideal for <b>apartments, bungalows, hotels, hospitals, and construction sites</b>, it is also great for use in <b>high-rise buildings and farming</b>. <br> <b>DVI pumps</b> are versatile, making them perfect for irrigation, water supply systems, and more, offering high <b>efficiency and durability</b>.', 18500, 12480, 10, 1, 1, 0, 'DVI 35CC 4STROKE PORTABLE PETROL WATER PUMP (1.5 INCH)', 'DVI 35CC 4STROKE PORTABLE PETROL WATER PUMP (1.5 INCH)', 'DVI 35CC 4STROKE PORTABLE PETROL WATER PUMP (1.5 INCH)', '2025-02-04 06:28:37', '2025-02-04 06:28:37');

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE `product_colors` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `color_id` bigint UNSIGNED DEFAULT NULL,
  `quantity` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_colors`
--

INSERT INTO `product_colors` (`id`, `product_id`, `color_id`, `quantity`, `created_at`, `updated_at`) VALUES
(10, 66, 1, 2, '2025-02-07 22:56:19', '2025-02-07 22:56:19'),
(11, 66, 2, 4, '2025-02-07 22:56:19', '2025-02-07 22:56:19');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `created_at`, `updated_at`) VALUES
(37, 10, 'uploads/products/17382391085.jpg', '2025-01-30 06:41:48', '2025-01-30 06:41:48'),
(38, 10, 'uploads/products/17382391611.jpg', '2025-01-30 06:42:41', '2025-01-30 06:42:41'),
(41, 10, 'uploads/products/17382391743.jpg', '2025-01-30 06:42:54', '2025-01-30 06:42:54'),
(42, 10, 'uploads/products/17382391911.jpg', '2025-01-30 06:43:11', '2025-01-30 06:43:11'),
(43, 10, 'uploads/products/17382391912.jpg', '2025-01-30 06:43:11', '2025-01-30 06:43:11'),
(49, 11, 'uploads/products/17382400976.jpg', '2025-01-30 06:58:17', '2025-01-30 06:58:17'),
(57, 12, 'uploads/products/17382406248.jpg', '2025-01-30 07:07:04', '2025-01-30 07:07:04'),
(58, 12, 'uploads/products/17382407191.jpg', '2025-01-30 07:08:39', '2025-01-30 07:08:39'),
(59, 12, 'uploads/products/17382407192.jpg', '2025-01-30 07:08:39', '2025-01-30 07:08:39'),
(60, 12, 'uploads/products/17382407193.jpg', '2025-01-30 07:08:39', '2025-01-30 07:08:39'),
(61, 12, 'uploads/products/17382407194.jpg', '2025-01-30 07:08:39', '2025-01-30 07:08:39'),
(62, 12, 'uploads/products/17382407195.jpg', '2025-01-30 07:08:39', '2025-01-30 07:08:39'),
(63, 12, 'uploads/products/17382407196.jpg', '2025-01-30 07:08:39', '2025-01-30 07:08:39'),
(64, 12, 'uploads/products/17382407197.jpg', '2025-01-30 07:08:39', '2025-01-30 07:08:39'),
(65, 13, 'uploads/products/17382993631.jpg', '2025-01-30 23:26:03', '2025-01-30 23:26:03'),
(66, 13, 'uploads/products/17382993632.jpg', '2025-01-30 23:26:03', '2025-01-30 23:26:03'),
(67, 13, 'uploads/products/17382993633.jpg', '2025-01-30 23:26:03', '2025-01-30 23:26:03'),
(68, 13, 'uploads/products/17382993634.jpg', '2025-01-30 23:26:03', '2025-01-30 23:26:03'),
(75, 14, 'uploads/products/17382995867.jpg', '2025-01-30 23:29:46', '2025-01-30 23:29:46'),
(81, 14, 'uploads/products/17382996486.jpg', '2025-01-30 23:30:48', '2025-01-30 23:30:48'),
(82, 14, 'uploads/products/17382996871.jpg', '2025-01-30 23:31:27', '2025-01-30 23:31:27'),
(83, 14, 'uploads/products/17382997161.jpg', '2025-01-30 23:31:56', '2025-01-30 23:31:56'),
(84, 14, 'uploads/products/17382997162.jpg', '2025-01-30 23:31:56', '2025-01-30 23:31:56'),
(85, 14, 'uploads/products/17382997163.jpg', '2025-01-30 23:31:56', '2025-01-30 23:31:56'),
(86, 14, 'uploads/products/17382997164.jpg', '2025-01-30 23:31:56', '2025-01-30 23:31:56'),
(87, 15, 'uploads/products/17382999781.jpg', '2025-01-30 23:36:18', '2025-01-30 23:36:18'),
(90, 15, 'uploads/products/17383000063.jpg', '2025-01-30 23:36:46', '2025-01-30 23:36:46'),
(91, 15, 'uploads/products/17383000064.jpg', '2025-01-30 23:36:46', '2025-01-30 23:36:46'),
(92, 15, 'uploads/products/17383000065.jpg', '2025-01-30 23:36:46', '2025-01-30 23:36:46'),
(93, 15, 'uploads/products/17383000066.jpg', '2025-01-30 23:36:46', '2025-01-30 23:36:46'),
(94, 15, 'uploads/products/17383000341.jpg', '2025-01-30 23:37:14', '2025-01-30 23:37:14'),
(95, 15, 'uploads/products/17383000342.jpg', '2025-01-30 23:37:14', '2025-01-30 23:37:14'),
(104, 16, 'uploads/products/17383003479.jpg', '2025-01-30 23:42:27', '2025-01-30 23:42:27'),
(105, 16, 'uploads/products/17383004101.jpg', '2025-01-30 23:43:30', '2025-01-30 23:43:30'),
(106, 16, 'uploads/products/17383004271.jpg', '2025-01-30 23:43:47', '2025-01-30 23:43:47'),
(107, 16, 'uploads/products/17383004272.jpg', '2025-01-30 23:43:47', '2025-01-30 23:43:47'),
(108, 16, 'uploads/products/17383004401.jpg', '2025-01-30 23:44:00', '2025-01-30 23:44:00'),
(109, 16, 'uploads/products/17383004402.jpg', '2025-01-30 23:44:00', '2025-01-30 23:44:00'),
(110, 16, 'uploads/products/17383004521.jpg', '2025-01-30 23:44:12', '2025-01-30 23:44:12'),
(111, 16, 'uploads/products/17383004661.jpg', '2025-01-30 23:44:26', '2025-01-30 23:44:26'),
(112, 16, 'uploads/products/17383004771.jpg', '2025-01-30 23:44:37', '2025-01-30 23:44:37'),
(113, 16, 'uploads/products/17383004772.jpg', '2025-01-30 23:44:37', '2025-01-30 23:44:37'),
(114, 17, 'uploads/products/17383007591.jpg', '2025-01-30 23:49:19', '2025-01-30 23:49:19'),
(115, 17, 'uploads/products/17383007711.jpg', '2025-01-30 23:49:31', '2025-01-30 23:49:31'),
(116, 17, 'uploads/products/17383007712.jpg', '2025-01-30 23:49:31', '2025-01-30 23:49:31'),
(117, 17, 'uploads/products/17383007811.jpg', '2025-01-30 23:49:41', '2025-01-30 23:49:41'),
(118, 17, 'uploads/products/17383007812.jpg', '2025-01-30 23:49:41', '2025-01-30 23:49:41'),
(119, 17, 'uploads/products/17383007901.jpg', '2025-01-30 23:49:50', '2025-01-30 23:49:50'),
(121, 20, 'uploads/products/17383068391.jpg', '2025-01-31 01:30:39', '2025-01-31 01:30:39'),
(122, 20, 'uploads/products/17383068571.jpg', '2025-01-31 01:30:57', '2025-01-31 01:30:57'),
(123, 20, 'uploads/products/17383068572.jpg', '2025-01-31 01:30:57', '2025-01-31 01:30:57'),
(124, 20, 'uploads/products/17383068661.jpg', '2025-01-31 01:31:06', '2025-01-31 01:31:06'),
(125, 20, 'uploads/products/17383068662.jpg', '2025-01-31 01:31:06', '2025-01-31 01:31:06'),
(126, 20, 'uploads/products/17383069001.jpg', '2025-01-31 01:31:40', '2025-01-31 01:31:40'),
(127, 21, 'uploads/products/17383072491.jpg', '2025-01-31 01:37:29', '2025-01-31 01:37:29'),
(128, 21, 'uploads/products/17383072631.jpg', '2025-01-31 01:37:43', '2025-01-31 01:37:43'),
(129, 21, 'uploads/products/17383072632.jpg', '2025-01-31 01:37:43', '2025-01-31 01:37:43'),
(130, 21, 'uploads/products/17383072771.jpg', '2025-01-31 01:37:57', '2025-01-31 01:37:57'),
(131, 21, 'uploads/products/17383072772.jpg', '2025-01-31 01:37:57', '2025-01-31 01:37:57'),
(132, 21, 'uploads/products/17383078831.jpg', '2025-01-31 01:48:03', '2025-01-31 01:48:03'),
(133, 21, 'uploads/products/17383078832.jpg', '2025-01-31 01:48:03', '2025-01-31 01:48:03'),
(134, 21, 'uploads/products/17383078833.jpg', '2025-01-31 01:48:03', '2025-01-31 01:48:03'),
(135, 11, 'uploads/products/17383095131.jpg', '2025-01-31 02:15:13', '2025-01-31 02:15:13'),
(136, 11, 'uploads/products/17383095132.jpg', '2025-01-31 02:15:13', '2025-01-31 02:15:13'),
(137, 11, 'uploads/products/17383095133.jpg', '2025-01-31 02:15:13', '2025-01-31 02:15:13'),
(138, 11, 'uploads/products/17383095134.jpg', '2025-01-31 02:15:13', '2025-01-31 02:15:13'),
(139, 11, 'uploads/products/17383095135.jpg', '2025-01-31 02:15:13', '2025-01-31 02:15:13'),
(140, 22, 'uploads/products/17383102021.jpg', '2025-01-31 02:26:42', '2025-01-31 02:26:42'),
(141, 22, 'uploads/products/17383102151.jpg', '2025-01-31 02:26:55', '2025-01-31 02:26:55'),
(142, 22, 'uploads/products/17383102152.jpg', '2025-01-31 02:26:55', '2025-01-31 02:26:55'),
(143, 22, 'uploads/products/17383102331.jpg', '2025-01-31 02:27:13', '2025-01-31 02:27:13'),
(144, 22, 'uploads/products/17383102332.jpg', '2025-01-31 02:27:13', '2025-01-31 02:27:13'),
(145, 22, 'uploads/products/17383102531.jpg', '2025-01-31 02:27:33', '2025-01-31 02:27:33'),
(146, 22, 'uploads/products/17383102532.jpg', '2025-01-31 02:27:33', '2025-01-31 02:27:33'),
(147, 22, 'uploads/products/17383102681.jpg', '2025-01-31 02:27:48', '2025-01-31 02:27:48'),
(148, 22, 'uploads/products/17383102682.jpg', '2025-01-31 02:27:48', '2025-01-31 02:27:48'),
(149, 23, 'uploads/products/17385610641.jpg', '2025-02-03 00:07:44', '2025-02-03 00:07:44'),
(150, 23, 'uploads/products/17385637671.jpg', '2025-02-03 00:52:47', '2025-02-03 00:52:47'),
(151, 23, 'uploads/products/17385637672.jpg', '2025-02-03 00:52:47', '2025-02-03 00:52:47'),
(152, 23, 'uploads/products/17385637831.jpg', '2025-02-03 00:53:03', '2025-02-03 00:53:03'),
(153, 23, 'uploads/products/17385637832.jpg', '2025-02-03 00:53:03', '2025-02-03 00:53:03'),
(154, 23, 'uploads/products/17385637931.jpg', '2025-02-03 00:53:13', '2025-02-03 00:53:13'),
(155, 23, 'uploads/products/17385637932.jpg', '2025-02-03 00:53:13', '2025-02-03 00:53:13'),
(156, 23, 'uploads/products/17385637933.jpg', '2025-02-03 00:53:13', '2025-02-03 00:53:13'),
(157, 23, 'uploads/products/17385638371.jpg', '2025-02-03 00:53:57', '2025-02-03 00:53:57'),
(158, 23, 'uploads/products/17385638372.jpg', '2025-02-03 00:53:57', '2025-02-03 00:53:57'),
(159, 23, 'uploads/products/17385638373.jpg', '2025-02-03 00:53:57', '2025-02-03 00:53:57'),
(161, 23, 'uploads/products/17385638711.jpg', '2025-02-03 00:54:31', '2025-02-03 00:54:31'),
(162, 23, 'uploads/products/17385638712.jpg', '2025-02-03 00:54:31', '2025-02-03 00:54:31'),
(163, 23, 'uploads/products/17385638713.jpg', '2025-02-03 00:54:31', '2025-02-03 00:54:31'),
(164, 24, 'uploads/products/17385642061.jpg', '2025-02-03 01:00:06', '2025-02-03 01:00:06'),
(165, 24, 'uploads/products/17385642191.jpg', '2025-02-03 01:00:19', '2025-02-03 01:00:19'),
(166, 24, 'uploads/products/17385642192.jpg', '2025-02-03 01:00:19', '2025-02-03 01:00:19'),
(167, 24, 'uploads/products/17385642193.jpg', '2025-02-03 01:00:19', '2025-02-03 01:00:19'),
(168, 24, 'uploads/products/17385642194.jpg', '2025-02-03 01:00:19', '2025-02-03 01:00:19'),
(169, 24, 'uploads/products/17385642195.jpg', '2025-02-03 01:00:19', '2025-02-03 01:00:19'),
(170, 24, 'uploads/products/17385642461.jpg', '2025-02-03 01:00:46', '2025-02-03 01:00:46'),
(171, 24, 'uploads/products/17385642462.jpg', '2025-02-03 01:00:46', '2025-02-03 01:00:46'),
(172, 24, 'uploads/products/17385642463.jpg', '2025-02-03 01:00:46', '2025-02-03 01:00:46'),
(173, 24, 'uploads/products/17385642464.jpg', '2025-02-03 01:00:46', '2025-02-03 01:00:46'),
(174, 24, 'uploads/products/17385642465.jpg', '2025-02-03 01:00:46', '2025-02-03 01:00:46'),
(175, 24, 'uploads/products/17385642466.jpg', '2025-02-03 01:00:46', '2025-02-03 01:00:46'),
(176, 24, 'uploads/products/17385642467.jpg', '2025-02-03 01:00:46', '2025-02-03 01:00:46'),
(177, 25, 'uploads/products/17385796311.jpg', '2025-02-03 05:17:11', '2025-02-03 05:17:11'),
(178, 26, 'uploads/products/17385801221.jpg', '2025-02-03 05:25:22', '2025-02-03 05:25:22'),
(179, 25, 'uploads/products/17385801361.jpg', '2025-02-03 05:25:36', '2025-02-03 05:25:36'),
(180, 25, 'uploads/products/17385801362.jpg', '2025-02-03 05:25:36', '2025-02-03 05:25:36'),
(181, 25, 'uploads/products/17385801363.jpg', '2025-02-03 05:25:36', '2025-02-03 05:25:36'),
(182, 25, 'uploads/products/17385801364.jpg', '2025-02-03 05:25:36', '2025-02-03 05:25:36'),
(183, 25, 'uploads/products/17385801365.jpg', '2025-02-03 05:25:36', '2025-02-03 05:25:36'),
(184, 25, 'uploads/products/17385801366.jpg', '2025-02-03 05:25:36', '2025-02-03 05:25:36'),
(185, 26, 'uploads/products/17385801551.jpg', '2025-02-03 05:25:55', '2025-02-03 05:25:55'),
(186, 26, 'uploads/products/17385801552.jpg', '2025-02-03 05:25:55', '2025-02-03 05:25:55'),
(187, 26, 'uploads/products/17385801553.jpg', '2025-02-03 05:25:55', '2025-02-03 05:25:55'),
(188, 26, 'uploads/products/17385801554.jpg', '2025-02-03 05:25:55', '2025-02-03 05:25:55'),
(189, 26, 'uploads/products/17385801555.jpg', '2025-02-03 05:25:55', '2025-02-03 05:25:55'),
(190, 26, 'uploads/products/17385801556.jpg', '2025-02-03 05:25:55', '2025-02-03 05:25:55'),
(191, 26, 'uploads/products/17385801557.jpg', '2025-02-03 05:25:55', '2025-02-03 05:25:55'),
(192, 27, 'uploads/products/17385803741.jpg', '2025-02-03 05:29:34', '2025-02-03 05:29:34'),
(193, 27, 'uploads/products/17385804021.jpg', '2025-02-03 05:30:02', '2025-02-03 05:30:02'),
(194, 27, 'uploads/products/17385804022.jpg', '2025-02-03 05:30:02', '2025-02-03 05:30:02'),
(195, 27, 'uploads/products/17385804023.jpg', '2025-02-03 05:30:02', '2025-02-03 05:30:02'),
(196, 27, 'uploads/products/17385804024.jpg', '2025-02-03 05:30:02', '2025-02-03 05:30:02'),
(197, 27, 'uploads/products/17385804025.jpg', '2025-02-03 05:30:02', '2025-02-03 05:30:02'),
(198, 28, 'uploads/products/17385807461.jpg', '2025-02-03 05:35:46', '2025-02-03 05:35:46'),
(199, 28, 'uploads/products/17385807571.jpg', '2025-02-03 05:35:57', '2025-02-03 05:35:57'),
(200, 28, 'uploads/products/17385807572.jpg', '2025-02-03 05:35:57', '2025-02-03 05:35:57'),
(201, 28, 'uploads/products/17385807671.jpg', '2025-02-03 05:36:07', '2025-02-03 05:36:07'),
(202, 28, 'uploads/products/17385807672.jpg', '2025-02-03 05:36:07', '2025-02-03 05:36:07'),
(203, 28, 'uploads/products/17385807771.jpg', '2025-02-03 05:36:17', '2025-02-03 05:36:17'),
(204, 28, 'uploads/products/17385807772.jpg', '2025-02-03 05:36:17', '2025-02-03 05:36:17'),
(205, 28, 'uploads/products/17385807773.jpg', '2025-02-03 05:36:17', '2025-02-03 05:36:17'),
(206, 28, 'uploads/products/17385807774.jpg', '2025-02-03 05:36:17', '2025-02-03 05:36:17'),
(207, 29, 'uploads/products/17385810841.jpg', '2025-02-03 05:41:24', '2025-02-03 05:41:24'),
(208, 29, 'uploads/products/17385810961.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(209, 29, 'uploads/products/17385810962.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(210, 29, 'uploads/products/17385810963.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(211, 29, 'uploads/products/17385810964.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(212, 29, 'uploads/products/17385810965.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(213, 29, 'uploads/products/17385810966.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(214, 29, 'uploads/products/17385810967.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(215, 29, 'uploads/products/17385810968.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(216, 29, 'uploads/products/17385810969.jpg', '2025-02-03 05:41:36', '2025-02-03 05:41:36'),
(217, 30, 'uploads/products/17385814391.jpg', '2025-02-03 05:47:19', '2025-02-03 05:47:19'),
(218, 30, 'uploads/products/17385814551.jpg', '2025-02-03 05:47:35', '2025-02-03 05:47:35'),
(219, 30, 'uploads/products/17385814552.jpg', '2025-02-03 05:47:35', '2025-02-03 05:47:35'),
(220, 30, 'uploads/products/17385814553.jpg', '2025-02-03 05:47:35', '2025-02-03 05:47:35'),
(221, 30, 'uploads/products/17385814554.jpg', '2025-02-03 05:47:35', '2025-02-03 05:47:35'),
(222, 30, 'uploads/products/17385814555.jpg', '2025-02-03 05:47:35', '2025-02-03 05:47:35'),
(223, 30, 'uploads/products/17385814556.jpg', '2025-02-03 05:47:35', '2025-02-03 05:47:35'),
(224, 30, 'uploads/products/17385814557.jpg', '2025-02-03 05:47:35', '2025-02-03 05:47:35'),
(225, 31, 'uploads/products/17385818531.jpg', '2025-02-03 05:54:13', '2025-02-03 05:54:13'),
(226, 31, 'uploads/products/17385818681.jpg', '2025-02-03 05:54:28', '2025-02-03 05:54:28'),
(227, 31, 'uploads/products/17385818692.jpg', '2025-02-03 05:54:29', '2025-02-03 05:54:29'),
(228, 31, 'uploads/products/17385818693.jpg', '2025-02-03 05:54:29', '2025-02-03 05:54:29'),
(229, 31, 'uploads/products/17385818694.jpg', '2025-02-03 05:54:29', '2025-02-03 05:54:29'),
(230, 31, 'uploads/products/17385818695.jpg', '2025-02-03 05:54:29', '2025-02-03 05:54:29'),
(231, 31, 'uploads/products/17385818696.jpg', '2025-02-03 05:54:29', '2025-02-03 05:54:29'),
(232, 32, 'uploads/products/17385821321.jpg', '2025-02-03 05:58:52', '2025-02-03 05:58:52'),
(233, 32, 'uploads/products/17385821451.jpg', '2025-02-03 05:59:05', '2025-02-03 05:59:05'),
(234, 32, 'uploads/products/17385821452.jpg', '2025-02-03 05:59:05', '2025-02-03 05:59:05'),
(235, 32, 'uploads/products/17385821453.jpg', '2025-02-03 05:59:05', '2025-02-03 05:59:05'),
(236, 32, 'uploads/products/17385821454.jpg', '2025-02-03 05:59:05', '2025-02-03 05:59:05'),
(237, 32, 'uploads/products/17385821455.jpg', '2025-02-03 05:59:05', '2025-02-03 05:59:05'),
(238, 32, 'uploads/products/17385821731.jpg', '2025-02-03 05:59:33', '2025-02-03 05:59:33'),
(239, 32, 'uploads/products/17385821732.jpg', '2025-02-03 05:59:33', '2025-02-03 05:59:33'),
(240, 32, 'uploads/products/17385821733.jpg', '2025-02-03 05:59:33', '2025-02-03 05:59:33'),
(241, 32, 'uploads/products/17385821734.jpg', '2025-02-03 05:59:33', '2025-02-03 05:59:33'),
(242, 32, 'uploads/products/17385821735.jpg', '2025-02-03 05:59:33', '2025-02-03 05:59:33'),
(243, 32, 'uploads/products/17385821941.jpg', '2025-02-03 05:59:54', '2025-02-03 05:59:54'),
(244, 32, 'uploads/products/17385821942.jpg', '2025-02-03 05:59:54', '2025-02-03 05:59:54'),
(245, 32, 'uploads/products/17385821943.jpg', '2025-02-03 05:59:54', '2025-02-03 05:59:54'),
(253, 33, 'uploads/products/17385830731.jpg', '2025-02-03 06:14:33', '2025-02-03 06:14:33'),
(254, 33, 'uploads/products/17385850071.jpg', '2025-02-03 06:46:47', '2025-02-03 06:46:47'),
(255, 33, 'uploads/products/17385850072.jpg', '2025-02-03 06:46:47', '2025-02-03 06:46:47'),
(256, 33, 'uploads/products/17385850073.jpg', '2025-02-03 06:46:47', '2025-02-03 06:46:47'),
(257, 33, 'uploads/products/17385850074.jpg', '2025-02-03 06:46:47', '2025-02-03 06:46:47'),
(258, 33, 'uploads/products/17385850075.jpg', '2025-02-03 06:46:47', '2025-02-03 06:46:47'),
(259, 34, 'uploads/products/17385873351.jpg', '2025-02-03 07:25:35', '2025-02-03 07:25:35'),
(260, 34, 'uploads/products/17385873501.jpg', '2025-02-03 07:25:50', '2025-02-03 07:25:50'),
(261, 34, 'uploads/products/17385873502.jpg', '2025-02-03 07:25:50', '2025-02-03 07:25:50'),
(262, 34, 'uploads/products/17385873503.jpg', '2025-02-03 07:25:50', '2025-02-03 07:25:50'),
(263, 34, 'uploads/products/17385873504.jpg', '2025-02-03 07:25:50', '2025-02-03 07:25:50'),
(264, 34, 'uploads/products/17385873505.jpg', '2025-02-03 07:25:50', '2025-02-03 07:25:50'),
(265, 34, 'uploads/products/17385873506.jpg', '2025-02-03 07:25:50', '2025-02-03 07:25:50'),
(266, 34, 'uploads/products/17385873507.jpg', '2025-02-03 07:25:50', '2025-02-03 07:25:50'),
(267, 35, 'uploads/products/17385880901.jpg', '2025-02-03 07:38:10', '2025-02-03 07:38:10'),
(268, 35, 'uploads/products/17385881041.jpg', '2025-02-03 07:38:24', '2025-02-03 07:38:24'),
(269, 35, 'uploads/products/17385881042.jpg', '2025-02-03 07:38:24', '2025-02-03 07:38:24'),
(270, 35, 'uploads/products/17385881043.jpg', '2025-02-03 07:38:24', '2025-02-03 07:38:24'),
(271, 35, 'uploads/products/17385881151.jpg', '2025-02-03 07:38:35', '2025-02-03 07:38:35'),
(272, 35, 'uploads/products/17385881152.jpg', '2025-02-03 07:38:35', '2025-02-03 07:38:35'),
(273, 35, 'uploads/products/17385881153.jpg', '2025-02-03 07:38:35', '2025-02-03 07:38:35'),
(278, 36, 'uploads/products/17385959894.jpg', '2025-02-03 09:49:49', '2025-02-03 09:49:49'),
(280, 37, 'uploads/products/17385964591.jpg', '2025-02-03 09:57:39', '2025-02-03 09:57:39'),
(281, 37, 'uploads/products/17385964751.jpg', '2025-02-03 09:57:55', '2025-02-03 09:57:55'),
(282, 37, 'uploads/products/17385964752.jpg', '2025-02-03 09:57:55', '2025-02-03 09:57:55'),
(283, 37, 'uploads/products/17385964753.jpg', '2025-02-03 09:57:55', '2025-02-03 09:57:55'),
(284, 37, 'uploads/products/17385964754.jpg', '2025-02-03 09:57:55', '2025-02-03 09:57:55'),
(285, 37, 'uploads/products/17385964755.jpg', '2025-02-03 09:57:55', '2025-02-03 09:57:55'),
(286, 37, 'uploads/products/17385964756.jpg', '2025-02-03 09:57:55', '2025-02-03 09:57:55'),
(287, 37, 'uploads/products/17385964757.jpg', '2025-02-03 09:57:55', '2025-02-03 09:57:55'),
(288, 38, 'uploads/products/17385970391.jpg', '2025-02-03 10:07:19', '2025-02-03 10:07:19'),
(289, 38, 'uploads/products/17385970541.jpg', '2025-02-03 10:07:34', '2025-02-03 10:07:34'),
(290, 38, 'uploads/products/17385970542.jpg', '2025-02-03 10:07:34', '2025-02-03 10:07:34'),
(291, 38, 'uploads/products/17385970543.jpg', '2025-02-03 10:07:34', '2025-02-03 10:07:34'),
(292, 38, 'uploads/products/17385970544.jpg', '2025-02-03 10:07:34', '2025-02-03 10:07:34'),
(293, 38, 'uploads/products/17385970545.jpg', '2025-02-03 10:07:34', '2025-02-03 10:07:34'),
(294, 38, 'uploads/products/17385970546.jpg', '2025-02-03 10:07:34', '2025-02-03 10:07:34'),
(295, 38, 'uploads/products/17385970547.jpg', '2025-02-03 10:07:34', '2025-02-03 10:07:34'),
(296, 39, 'uploads/products/17385973281.jpg', '2025-02-03 10:12:08', '2025-02-03 10:12:08'),
(297, 36, 'uploads/products/17385978171.jpg', '2025-02-03 10:20:17', '2025-02-03 10:20:17'),
(298, 36, 'uploads/products/17385978172.jpg', '2025-02-03 10:20:17', '2025-02-03 10:20:17'),
(299, 36, 'uploads/products/17385978173.jpg', '2025-02-03 10:20:17', '2025-02-03 10:20:17'),
(300, 36, 'uploads/products/17385978174.jpg', '2025-02-03 10:20:17', '2025-02-03 10:20:17'),
(301, 36, 'uploads/products/17385978175.jpg', '2025-02-03 10:20:17', '2025-02-03 10:20:17'),
(302, 40, 'uploads/products/17385983121.jpg', '2025-02-03 10:28:32', '2025-02-03 10:28:32'),
(303, 40, 'uploads/products/17385983321.jpg', '2025-02-03 10:28:52', '2025-02-03 10:28:52'),
(304, 40, 'uploads/products/17385983322.jpg', '2025-02-03 10:28:52', '2025-02-03 10:28:52'),
(305, 40, 'uploads/products/17385983323.jpg', '2025-02-03 10:28:52', '2025-02-03 10:28:52'),
(306, 40, 'uploads/products/17385983324.jpg', '2025-02-03 10:28:52', '2025-02-03 10:28:52'),
(307, 40, 'uploads/products/17385983325.jpg', '2025-02-03 10:28:52', '2025-02-03 10:28:52'),
(308, 40, 'uploads/products/17385983326.jpg', '2025-02-03 10:28:52', '2025-02-03 10:28:52'),
(309, 40, 'uploads/products/17385983327.jpg', '2025-02-03 10:28:52', '2025-02-03 10:28:52'),
(310, 40, 'uploads/products/17385983328.jpg', '2025-02-03 10:28:52', '2025-02-03 10:28:52'),
(312, 41, 'uploads/products/17386001691.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(313, 41, 'uploads/products/17386001692.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(314, 41, 'uploads/products/17386001693.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(315, 41, 'uploads/products/17386001694.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(316, 41, 'uploads/products/17386001695.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(317, 41, 'uploads/products/17386001696.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(318, 41, 'uploads/products/17386001697.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(319, 41, 'uploads/products/17386001698.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(320, 41, 'uploads/products/17386001699.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(321, 41, 'uploads/products/173860016910.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(322, 41, 'uploads/products/173860016911.jpg', '2025-02-03 10:59:29', '2025-02-03 10:59:29'),
(323, 41, 'uploads/products/17386002211.jpg', '2025-02-03 11:00:21', '2025-02-03 11:00:21'),
(324, 42, 'uploads/products/17386006071.jpg', '2025-02-03 11:06:47', '2025-02-03 11:06:47'),
(325, 42, 'uploads/products/17386006351.jpg', '2025-02-03 11:07:15', '2025-02-03 11:07:15'),
(326, 42, 'uploads/products/17386006352.jpg', '2025-02-03 11:07:15', '2025-02-03 11:07:15'),
(327, 42, 'uploads/products/17386006353.jpg', '2025-02-03 11:07:15', '2025-02-03 11:07:15'),
(328, 42, 'uploads/products/17386006354.jpg', '2025-02-03 11:07:15', '2025-02-03 11:07:15'),
(329, 42, 'uploads/products/17386006355.jpg', '2025-02-03 11:07:15', '2025-02-03 11:07:15'),
(330, 42, 'uploads/products/17386006356.jpg', '2025-02-03 11:07:15', '2025-02-03 11:07:15'),
(331, 42, 'uploads/products/17386006357.jpg', '2025-02-03 11:07:15', '2025-02-03 11:07:15'),
(332, 43, 'uploads/products/17386012201.jpg', '2025-02-03 11:17:00', '2025-02-03 11:17:00'),
(333, 43, 'uploads/products/17386012351.jpg', '2025-02-03 11:17:15', '2025-02-03 11:17:15'),
(334, 43, 'uploads/products/17386012352.jpg', '2025-02-03 11:17:15', '2025-02-03 11:17:15'),
(335, 43, 'uploads/products/17386012353.jpg', '2025-02-03 11:17:15', '2025-02-03 11:17:15'),
(336, 43, 'uploads/products/17386012354.jpg', '2025-02-03 11:17:15', '2025-02-03 11:17:15'),
(337, 43, 'uploads/products/17386012351.jpg', '2025-02-03 11:17:15', '2025-02-03 11:17:15'),
(338, 43, 'uploads/products/17386012352.jpg', '2025-02-03 11:17:15', '2025-02-03 11:17:15'),
(339, 43, 'uploads/products/17386012353.jpg', '2025-02-03 11:17:15', '2025-02-03 11:17:15'),
(340, 43, 'uploads/products/17386012354.jpg', '2025-02-03 11:17:15', '2025-02-03 11:17:15'),
(341, 44, 'uploads/products/17386016921.jpg', '2025-02-03 11:24:52', '2025-02-03 11:24:52'),
(342, 44, 'uploads/products/17386017041.jpg', '2025-02-03 11:25:04', '2025-02-03 11:25:04'),
(343, 44, 'uploads/products/17386017042.jpg', '2025-02-03 11:25:04', '2025-02-03 11:25:04'),
(344, 44, 'uploads/products/17386017043.jpg', '2025-02-03 11:25:04', '2025-02-03 11:25:04'),
(345, 44, 'uploads/products/17386017044.jpg', '2025-02-03 11:25:04', '2025-02-03 11:25:04'),
(346, 45, 'uploads/products/17386476151.jpg', '2025-02-04 00:10:15', '2025-02-04 00:10:15'),
(347, 45, 'uploads/products/17386476391.jpg', '2025-02-04 00:10:39', '2025-02-04 00:10:39'),
(348, 45, 'uploads/products/17386476541.jpg', '2025-02-04 00:10:54', '2025-02-04 00:10:54'),
(349, 45, 'uploads/products/17386476542.jpg', '2025-02-04 00:10:54', '2025-02-04 00:10:54'),
(350, 45, 'uploads/products/17386476543.jpg', '2025-02-04 00:10:54', '2025-02-04 00:10:54'),
(351, 45, 'uploads/products/17386476544.jpg', '2025-02-04 00:10:54', '2025-02-04 00:10:54'),
(352, 45, 'uploads/products/17386476545.jpg', '2025-02-04 00:10:54', '2025-02-04 00:10:54'),
(353, 46, 'uploads/products/17386479211.jpg', '2025-02-04 00:15:21', '2025-02-04 00:15:21'),
(354, 46, 'uploads/products/17386479401.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(355, 46, 'uploads/products/17386479402.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(356, 46, 'uploads/products/17386479403.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(357, 46, 'uploads/products/17386479404.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(358, 46, 'uploads/products/17386479405.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(359, 46, 'uploads/products/17386479406.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(360, 46, 'uploads/products/17386479407.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(361, 46, 'uploads/products/17386479408.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(362, 46, 'uploads/products/17386479409.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(363, 46, 'uploads/products/173864794010.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(364, 46, 'uploads/products/173864794011.jpg', '2025-02-04 00:15:40', '2025-02-04 00:15:40'),
(365, 47, 'uploads/products/17386481871.jpg', '2025-02-04 00:19:47', '2025-02-04 00:19:47'),
(366, 47, 'uploads/products/17386481991.jpg', '2025-02-04 00:19:59', '2025-02-04 00:19:59'),
(367, 47, 'uploads/products/17386481992.jpg', '2025-02-04 00:19:59', '2025-02-04 00:19:59'),
(368, 47, 'uploads/products/17386481993.jpg', '2025-02-04 00:19:59', '2025-02-04 00:19:59'),
(369, 47, 'uploads/products/17386481994.jpg', '2025-02-04 00:19:59', '2025-02-04 00:19:59'),
(370, 47, 'uploads/products/17386481995.jpg', '2025-02-04 00:19:59', '2025-02-04 00:19:59'),
(371, 47, 'uploads/products/17386481996.jpg', '2025-02-04 00:19:59', '2025-02-04 00:19:59'),
(372, 48, 'uploads/products/17386483831.jpg', '2025-02-04 00:23:03', '2025-02-04 00:23:03'),
(373, 48, 'uploads/products/17386483951.jpg', '2025-02-04 00:23:15', '2025-02-04 00:23:15'),
(374, 48, 'uploads/products/17386483952.jpg', '2025-02-04 00:23:15', '2025-02-04 00:23:15'),
(375, 48, 'uploads/products/17386483953.jpg', '2025-02-04 00:23:15', '2025-02-04 00:23:15'),
(376, 48, 'uploads/products/17386483954.jpg', '2025-02-04 00:23:15', '2025-02-04 00:23:15'),
(377, 48, 'uploads/products/17386483955.jpg', '2025-02-04 00:23:15', '2025-02-04 00:23:15'),
(378, 48, 'uploads/products/17386483956.jpg', '2025-02-04 00:23:15', '2025-02-04 00:23:15'),
(379, 48, 'uploads/products/17386483957.jpg', '2025-02-04 00:23:15', '2025-02-04 00:23:15'),
(380, 49, 'uploads/products/17386487351.jpg', '2025-02-04 00:28:55', '2025-02-04 00:28:55'),
(381, 49, 'uploads/products/17386487491.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(382, 49, 'uploads/products/17386487492.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(383, 49, 'uploads/products/17386487493.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(384, 49, 'uploads/products/17386487494.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(385, 49, 'uploads/products/17386487495.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(386, 49, 'uploads/products/17386487496.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(387, 49, 'uploads/products/17386487497.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(388, 49, 'uploads/products/17386487498.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(389, 49, 'uploads/products/17386487499.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(390, 49, 'uploads/products/173864874910.jpg', '2025-02-04 00:29:09', '2025-02-04 00:29:09'),
(391, 50, 'uploads/products/17386489631.jpg', '2025-02-04 00:32:43', '2025-02-04 00:32:43'),
(392, 50, 'uploads/products/17386489731.jpg', '2025-02-04 00:32:53', '2025-02-04 00:32:53'),
(393, 50, 'uploads/products/17386489732.jpg', '2025-02-04 00:32:53', '2025-02-04 00:32:53'),
(394, 50, 'uploads/products/17386489733.jpg', '2025-02-04 00:32:53', '2025-02-04 00:32:53'),
(395, 50, 'uploads/products/17386489734.jpg', '2025-02-04 00:32:53', '2025-02-04 00:32:53'),
(396, 50, 'uploads/products/17386489735.jpg', '2025-02-04 00:32:53', '2025-02-04 00:32:53'),
(397, 50, 'uploads/products/17386489736.jpg', '2025-02-04 00:32:53', '2025-02-04 00:32:53'),
(398, 50, 'uploads/products/17386489737.jpg', '2025-02-04 00:32:53', '2025-02-04 00:32:53'),
(399, 50, 'uploads/products/17386489738.jpg', '2025-02-04 00:32:53', '2025-02-04 00:32:53'),
(400, 51, 'uploads/products/17386497421.jpg', '2025-02-04 00:45:42', '2025-02-04 00:45:42'),
(401, 51, 'uploads/products/17386497501.jpg', '2025-02-04 00:45:50', '2025-02-04 00:45:50'),
(402, 51, 'uploads/products/17386497502.jpg', '2025-02-04 00:45:50', '2025-02-04 00:45:50'),
(403, 51, 'uploads/products/17386497503.jpg', '2025-02-04 00:45:50', '2025-02-04 00:45:50'),
(404, 52, 'uploads/products/17386499221.jpg', '2025-02-04 00:48:42', '2025-02-04 00:48:42'),
(405, 52, 'uploads/products/17386499321.jpg', '2025-02-04 00:48:52', '2025-02-04 00:48:52'),
(406, 52, 'uploads/products/17386499322.jpg', '2025-02-04 00:48:52', '2025-02-04 00:48:52'),
(407, 52, 'uploads/products/17386499323.jpg', '2025-02-04 00:48:52', '2025-02-04 00:48:52'),
(408, 52, 'uploads/products/17386499324.jpg', '2025-02-04 00:48:52', '2025-02-04 00:48:52'),
(409, 52, 'uploads/products/17386499325.jpg', '2025-02-04 00:48:52', '2025-02-04 00:48:52'),
(410, 52, 'uploads/products/17386499326.jpg', '2025-02-04 00:48:52', '2025-02-04 00:48:52'),
(411, 52, 'uploads/products/17386499327.jpg', '2025-02-04 00:48:52', '2025-02-04 00:48:52'),
(412, 53, 'uploads/products/17386508031.jpg', '2025-02-04 01:03:23', '2025-02-04 01:03:23'),
(413, 53, 'uploads/products/17386508291.jpg', '2025-02-04 01:03:49', '2025-02-04 01:03:49'),
(414, 53, 'uploads/products/17386508292.jpg', '2025-02-04 01:03:49', '2025-02-04 01:03:49'),
(415, 53, 'uploads/products/17386508293.jpg', '2025-02-04 01:03:49', '2025-02-04 01:03:49'),
(416, 53, 'uploads/products/17386508294.jpg', '2025-02-04 01:03:49', '2025-02-04 01:03:49'),
(417, 53, 'uploads/products/17386508295.jpg', '2025-02-04 01:03:49', '2025-02-04 01:03:49'),
(418, 53, 'uploads/products/17386508296.jpg', '2025-02-04 01:03:49', '2025-02-04 01:03:49'),
(419, 54, 'uploads/products/17386510491.jpg', '2025-02-04 01:07:29', '2025-02-04 01:07:29'),
(420, 54, 'uploads/products/17386510981.jpg', '2025-02-04 01:08:18', '2025-02-04 01:08:18'),
(421, 54, 'uploads/products/17386510982.jpg', '2025-02-04 01:08:18', '2025-02-04 01:08:18'),
(422, 54, 'uploads/products/17386510983.jpg', '2025-02-04 01:08:18', '2025-02-04 01:08:18'),
(423, 54, 'uploads/products/17386510984.jpg', '2025-02-04 01:08:18', '2025-02-04 01:08:18'),
(424, 55, 'uploads/products/17386624401.jpg', '2025-02-04 04:17:20', '2025-02-04 04:17:20'),
(425, 55, 'uploads/products/17386624501.jpg', '2025-02-04 04:17:30', '2025-02-04 04:17:30'),
(426, 55, 'uploads/products/17386624502.jpg', '2025-02-04 04:17:30', '2025-02-04 04:17:30'),
(427, 55, 'uploads/products/17386624503.jpg', '2025-02-04 04:17:30', '2025-02-04 04:17:30'),
(428, 55, 'uploads/products/17386624504.jpg', '2025-02-04 04:17:30', '2025-02-04 04:17:30'),
(429, 55, 'uploads/products/17386624505.jpg', '2025-02-04 04:17:30', '2025-02-04 04:17:30'),
(430, 56, 'uploads/products/17386627541.jpg', '2025-02-04 04:22:34', '2025-02-04 04:22:34'),
(431, 56, 'uploads/products/17386627651.jpg', '2025-02-04 04:22:45', '2025-02-04 04:22:45'),
(432, 56, 'uploads/products/17386627652.jpg', '2025-02-04 04:22:45', '2025-02-04 04:22:45'),
(433, 56, 'uploads/products/17386627653.jpg', '2025-02-04 04:22:45', '2025-02-04 04:22:45'),
(434, 56, 'uploads/products/17386627654.jpg', '2025-02-04 04:22:45', '2025-02-04 04:22:45'),
(435, 56, 'uploads/products/17386627655.jpg', '2025-02-04 04:22:45', '2025-02-04 04:22:45'),
(436, 57, 'uploads/products/17386648511.jpg', '2025-02-04 04:57:31', '2025-02-04 04:57:31'),
(437, 57, 'uploads/products/17386648641.jpg', '2025-02-04 04:57:44', '2025-02-04 04:57:44'),
(438, 57, 'uploads/products/17386648642.jpg', '2025-02-04 04:57:44', '2025-02-04 04:57:44'),
(439, 57, 'uploads/products/17386648643.jpg', '2025-02-04 04:57:44', '2025-02-04 04:57:44'),
(440, 57, 'uploads/products/17386648644.jpg', '2025-02-04 04:57:44', '2025-02-04 04:57:44'),
(441, 57, 'uploads/products/17386648645.jpg', '2025-02-04 04:57:44', '2025-02-04 04:57:44'),
(442, 57, 'uploads/products/17386648646.jpg', '2025-02-04 04:57:44', '2025-02-04 04:57:44'),
(443, 58, 'uploads/products/17386652101.jpg', '2025-02-04 05:03:30', '2025-02-04 05:03:30'),
(444, 58, 'uploads/products/17386652191.jpg', '2025-02-04 05:03:39', '2025-02-04 05:03:39'),
(445, 58, 'uploads/products/17386652192.jpg', '2025-02-04 05:03:39', '2025-02-04 05:03:39'),
(446, 58, 'uploads/products/17386652193.jpg', '2025-02-04 05:03:39', '2025-02-04 05:03:39'),
(447, 58, 'uploads/products/17386652194.jpg', '2025-02-04 05:03:39', '2025-02-04 05:03:39'),
(448, 58, 'uploads/products/17386652195.jpg', '2025-02-04 05:03:39', '2025-02-04 05:03:39'),
(449, 59, 'uploads/products/17386662211.jpg', '2025-02-04 05:20:21', '2025-02-04 05:20:21'),
(450, 59, 'uploads/products/17386662321.jpg', '2025-02-04 05:20:32', '2025-02-04 05:20:32'),
(451, 59, 'uploads/products/17386662322.jpg', '2025-02-04 05:20:32', '2025-02-04 05:20:32'),
(452, 59, 'uploads/products/17386662323.jpg', '2025-02-04 05:20:32', '2025-02-04 05:20:32'),
(453, 59, 'uploads/products/17386662324.jpg', '2025-02-04 05:20:32', '2025-02-04 05:20:32'),
(454, 59, 'uploads/products/17386662325.jpg', '2025-02-04 05:20:32', '2025-02-04 05:20:32'),
(455, 59, 'uploads/products/17386662326.jpg', '2025-02-04 05:20:32', '2025-02-04 05:20:32'),
(456, 60, 'uploads/products/17386668021.jpg', '2025-02-04 05:30:02', '2025-02-04 05:30:02'),
(457, 60, 'uploads/products/17386668111.jpg', '2025-02-04 05:30:11', '2025-02-04 05:30:11'),
(458, 60, 'uploads/products/17386668112.jpg', '2025-02-04 05:30:11', '2025-02-04 05:30:11'),
(459, 60, 'uploads/products/17386668113.jpg', '2025-02-04 05:30:11', '2025-02-04 05:30:11'),
(460, 60, 'uploads/products/17386668114.jpg', '2025-02-04 05:30:11', '2025-02-04 05:30:11'),
(468, 63, 'uploads/products/17386677901.jpg', '2025-02-04 05:46:30', '2025-02-04 05:46:30'),
(469, 63, 'uploads/products/17386677981.jpg', '2025-02-04 05:46:38', '2025-02-04 05:46:38'),
(470, 63, 'uploads/products/17386677982.jpg', '2025-02-04 05:46:38', '2025-02-04 05:46:38'),
(471, 63, 'uploads/products/17386677993.jpg', '2025-02-04 05:46:39', '2025-02-04 05:46:39'),
(472, 63, 'uploads/products/17386677994.jpg', '2025-02-04 05:46:39', '2025-02-04 05:46:39'),
(473, 63, 'uploads/products/17386677995.jpg', '2025-02-04 05:46:39', '2025-02-04 05:46:39'),
(474, 64, 'uploads/products/17386681051.jpg', '2025-02-04 05:51:45', '2025-02-04 05:51:45'),
(475, 64, 'uploads/products/17386681161.jpg', '2025-02-04 05:51:56', '2025-02-04 05:51:56'),
(476, 64, 'uploads/products/17386681162.jpg', '2025-02-04 05:51:56', '2025-02-04 05:51:56'),
(477, 64, 'uploads/products/17386681163.jpg', '2025-02-04 05:51:56', '2025-02-04 05:51:56'),
(478, 64, 'uploads/products/17386681164.jpg', '2025-02-04 05:51:56', '2025-02-04 05:51:56'),
(479, 65, 'uploads/products/17386687751.jpg', '2025-02-04 06:02:55', '2025-02-04 06:02:55'),
(480, 65, 'uploads/products/17386687871.jpg', '2025-02-04 06:03:07', '2025-02-04 06:03:07'),
(481, 65, 'uploads/products/17386687872.jpg', '2025-02-04 06:03:07', '2025-02-04 06:03:07'),
(482, 65, 'uploads/products/17386687873.jpg', '2025-02-04 06:03:07', '2025-02-04 06:03:07'),
(483, 65, 'uploads/products/17386687874.jpg', '2025-02-04 06:03:07', '2025-02-04 06:03:07'),
(484, 65, 'uploads/products/17386687875.jpg', '2025-02-04 06:03:07', '2025-02-04 06:03:07'),
(485, 65, 'uploads/products/17386687876.jpg', '2025-02-04 06:03:07', '2025-02-04 06:03:07'),
(488, 66, 'uploads/products/17386703292.jpg', '2025-02-04 06:28:49', '2025-02-04 06:28:49'),
(489, 66, 'uploads/products/17386703303.jpg', '2025-02-04 06:28:50', '2025-02-04 06:28:50'),
(490, 66, 'uploads/products/17386703304.jpg', '2025-02-04 06:28:50', '2025-02-04 06:28:50'),
(491, 66, 'uploads/products/17386703305.jpg', '2025-02-04 06:28:50', '2025-02-04 06:28:50'),
(492, 66, 'uploads/products/17386703306.jpg', '2025-02-04 06:28:50', '2025-02-04 06:28:50'),
(493, 66, 'uploads/products/17386703307.jpg', '2025-02-04 06:28:50', '2025-02-04 06:28:50'),
(494, 66, 'uploads/products/17386703308.jpg', '2025-02-04 06:28:50', '2025-02-04 06:28:50'),
(495, 66, 'uploads/products/17386706721.jpg', '2025-02-04 06:34:32', '2025-02-04 06:34:32'),
(497, 61, 'uploads/products/17386885201.jpg', '2025-02-04 11:32:00', '2025-02-04 11:32:00');

-- --------------------------------------------------------

--
-- Table structure for table `recommendations`
--

CREATE TABLE `recommendations` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `recommended_product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recommendations`
--

INSERT INTO `recommendations` (`id`, `product_id`, `recommended_product_id`, `created_at`, `updated_at`) VALUES
(1, 10, 14, '2025-02-18 04:26:57', '2025-02-18 04:26:57'),
(3, 10, 13, '2025-02-18 05:19:13', '2025-02-18 05:19:13'),
(4, 12, 50, '2025-02-19 23:11:34', '2025-02-19 23:11:34');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `order_item_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `rating` int NOT NULL,
  `review` text COLLATE utf8mb4_unicode_ci,
  `approved` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `order_item_id`, `product_id`, `rating`, `review`, `approved`, `created_at`, `updated_at`) VALUES
(4, 2, 39, 21, 4, 'Nice products', 1, '2025-02-01 11:08:05', '2025-02-20 02:17:25'),
(5, 2, 42, 13, 4, 'good', 0, '2025-02-02 23:23:44', '2025-02-20 02:17:39'),
(6, 2, 48, 65, 4, 'nice', 1, '2025-02-07 22:35:49', '2025-02-20 02:17:26');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `website_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `page_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keyword` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `website_name`, `website_url`, `page_title`, `meta_keyword`, `meta_description`, `address`, `phone1`, `phone2`, `email1`, `email2`, `facebook`, `twitter`, `instagram`, `youtube`, `created_at`, `updated_at`, `logo`) VALUES
(1, 'MegaMart', 'http://ecommerce.test/', 'xyz1a', 'Ecommerce1', 'Ecommerce website using laravel livewire', 'rajkot', '9724102264', '9904598373', 'mayurchavda122006@gmail.com', 'mchavda433@rku.ac.in', 'https://www.facebook.com/', 'http://x.com/', 'https://www.instagram.com/', NULL, '2025-01-17 05:11:17', '2025-02-13 06:48:39', 'uploads/logo/1739449119.gif');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '1=hidden, 0=visible',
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
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_keyword` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0' COMMENT '0=visible,1=hidden',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `slug`, `description`, `image`, `banner`, `meta_title`, `meta_keyword`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(1, 11, 'Mobiles', 'mobiles', 'Mobiles', 'uploads/subcategory/1738317523.jpg', 'uploads/subcategory/banner/1738673192.png', 'Mobiles', 'Mobiles', 'Mobiles', 0, '2025-01-31 00:21:01', '2025-02-04 07:16:32'),
(2, 11, 'Laptops', 'laptops', 'Laptops', 'uploads/subcategory/1738317745.jpg', 'uploads/subcategory/banner/1738674473.png', 'Laptops', 'Laptops', 'Laptops', 0, '2025-01-31 00:35:49', '2025-02-04 07:37:53'),
(3, 11, 'Computer Accessories', 'computer-accessories', 'Computer Accessories', 'uploads/subcategory/1738321199.jpg', 'uploads/subcategory/banner/1738674873.png', 'Computer Accessories', 'Computer Accessories', 'Computer Accessories', 0, '2025-01-31 05:05:37', '2025-02-04 07:44:33'),
(4, 11, 'Headphones', 'headphones', 'Headphones', 'uploads/subcategory/1738321601.jpg', 'uploads/subcategory/banner/1738675226.png', 'Headphones', 'Headphones', 'Headphones', 0, '2025-01-31 05:36:41', '2025-02-04 07:50:26'),
(5, 11, 'Smartwatches', 'smartwatches', 'Smartwatches', 'uploads/subcategory/1738321747.jpg', 'uploads/subcategory/banner/1738675244.png', 'Smartwatches', 'Smartwatches', 'Smartwatches', 0, '2025-01-31 05:39:07', '2025-02-04 07:50:44'),
(6, 11, 'Cameras', 'cameras', 'Cameras', 'uploads/subcategory/1738322114.jpg', 'uploads/subcategory/banner/1738681369.png', 'Cameras', 'Cameras', 'Cameras', 0, '2025-01-31 05:44:13', '2025-02-04 09:32:49'),
(7, 11, 'Soundbar Speakers', 'soundbar-speakers', 'Soundbar Speakers', 'uploads/subcategory/1738322447.jpg', 'uploads/subcategory/banner/1738681381.png', 'Soundbar Speakers', 'Soundbar Speakers', 'Soundbar Speakers', 0, '2025-01-31 05:50:47', '2025-02-04 09:33:01'),
(8, 12, 'Kitchen Appliances', 'kitchen-appliances', 'Kitchen Appliances', 'uploads/subcategory/1738600782.jpg', 'uploads/subcategory/banner/1738682203.png', 'Kitchen Appliances', 'Kitchen Appliances', 'Kitchen Appliances', 0, '2025-02-03 01:14:14', '2025-02-04 09:46:43'),
(9, 12, 'Home Appliances', 'home-appliances', 'Home Appliances', 'uploads/subcategory/1738596725.jpg', 'uploads/subcategory/banner/1738683102.png', 'Home Appliances', 'Home Appliances', 'Home Appliances', 0, '2025-02-03 10:00:42', '2025-02-04 10:01:42'),
(10, 12, 'Large Appliances', 'large-appliances', 'Large Appliances', 'uploads/subcategory/1738598004.jpg', 'uploads/subcategory/banner/1738682800.png', 'Large Appliances', 'Large Appliances', 'Large Appliances', 0, '2025-02-03 10:23:24', '2025-02-04 09:56:40'),
(11, 12, 'Furniture', 'furniture', 'Furniture', 'uploads/subcategory/1738600352.jpg', 'uploads/subcategory/banner/1738683462.png', 'Furniture', 'Furniture', 'Furniture', 0, '2025-02-03 11:02:32', '2025-02-04 10:07:42'),
(12, 12, 'Home Decor', 'home-decor', 'Home Decor', 'uploads/subcategory/1738600747.jpg', 'uploads/subcategory/banner/1738683618.png', 'Home Decor', 'Home Decor', 'Home Decor', 0, '2025-02-03 11:09:07', '2025-02-04 10:10:18'),
(13, 12, 'Storage & Organisation', 'storage-organisation', 'Storage & Organisation', 'uploads/subcategory/1738601423.jpg', 'uploads/subcategory/banner/1738684069.png', 'Storage & Organisation', 'Storage & Organisation', 'Storage & Organisation', 0, '2025-02-03 11:10:55', '2025-02-04 10:17:49'),
(14, 13, 'Power Tools & More', 'power-tools-more', 'Power Tools & More', 'uploads/subcategory/1738651936.jpg', 'uploads/subcategory/banner/1738685238.png', 'Power Tools & More', 'Power Tools & More', 'Power Tools & More', 0, '2025-02-04 00:00:38', '2025-02-04 10:37:18'),
(16, 13, 'Tapes & adhesives', 'cleanin-supplieas', 'Cleanin Supplieas', 'uploads/subcategory/1738680087.jpg', 'uploads/subcategory/banner/1738685539.png', 'Cleanin Supplieas', 'Cleanin Supplieas', 'Cleanin Supplieas', 0, '2025-02-04 00:02:05', '2025-02-04 10:42:19'),
(17, 13, 'Material Handling', 'material-handling', 'Material Handling', 'uploads/subcategory/1738651665.jpg', 'uploads/subcategory/banner/1738685697.png', 'Material Handling', 'Material Handling', 'Material Handling', 0, '2025-02-04 00:02:44', '2025-02-04 10:44:57'),
(18, 13, 'Professional Medical', 'professional-medical', 'Professional Medical', 'uploads/subcategory/1738651464.jpg', 'uploads/subcategory/banner/1738904426.png', 'Professional Medical', 'Professional Medical', 'Professional Medical', 0, '2025-02-04 00:03:11', '2025-02-06 23:30:26'),
(20, 13, 'Measuring Instruments', 'measuring-instruments', 'Measuring Instruments', 'uploads/subcategory/1738651437.jpg', 'uploads/subcategory/banner/1738904812.png', 'Measuring Instruments', 'Measuring Instruments', 'Measuring Instruments', 0, '2025-02-04 00:04:21', '2025-02-06 23:36:52'),
(21, 13, 'Packaging Supplies', 'packaging-supplies', 'Packaging Supplies', 'uploads/subcategory/1738651332.jpg', 'uploads/subcategory/banner/1738905046.png', 'Packaging Supplies', 'Packaging Supplies', 'Packaging Supplies', 0, '2025-02-04 00:52:51', '2025-02-06 23:40:46'),
(22, 14, 'Plants & Seeds', 'plants-seeds', 'Plants & Seeds', 'uploads/subcategory/1738654449.jpg', 'uploads/subcategory/banner/1738905572.png', 'Plants & Seeds', 'Plants & Seeds', 'Plants & Seeds', 0, '2025-02-04 02:04:09', '2025-02-06 23:49:32'),
(23, 14, 'Pots & Planters', 'pots-planters', 'Pots & Planters', 'uploads/subcategory/1738662942.jpg', 'uploads/subcategory/banner/1738905923.png', 'Pots & Planters', 'Pots & Planters', 'Pots & Planters', 0, '2025-02-04 04:25:42', '2025-02-06 23:55:23'),
(25, 14, 'Solar', 'solar', 'Solar', 'uploads/subcategory/1738665336.jpg', 'uploads/subcategory/banner/1738906271.png', 'Solar', 'Solar', 'Solar', 0, '2025-02-04 05:05:36', '2025-02-07 00:01:11'),
(26, 14, 'Soil & tools', 'soil-tools', 'Soil & tools', 'uploads/subcategory/1738665443.jpg', 'uploads/subcategory/banner/1738906444.png', 'Soil & tools', 'Soil & tools', 'Soil & tools', 0, '2025-02-04 05:07:23', '2025-02-07 00:04:04'),
(27, 14, 'Landscaping', 'landscaping', 'Landscaping', 'uploads/subcategory/1738665566.jpg', 'uploads/subcategory/banner/1738906808.png', 'Landscaping', 'Landscaping', 'Landscaping', 0, '2025-02-04 05:09:26', '2025-02-07 00:10:08'),
(28, 14, 'Water Pumps', 'water-pumps', 'Water Pumps', 'uploads/subcategory/1738665922.jpg', 'uploads/subcategory/banner/1738907384.png', 'Water Pumps', 'Water Pumps', 'Water Pumps', 0, '2025-02-04 05:15:22', '2025-02-07 00:19:44');

-- --------------------------------------------------------

--
-- Table structure for table `theme_settings`
--

CREATE TABLE `theme_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `primary_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#f39c12',
  `secondary_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#2ecc71',
  `background_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#ecf0f1',
  `button_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#3498db',
  `text_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#000000',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `font_style` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Roboto'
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
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_as` tinyint NOT NULL DEFAULT '0' COMMENT '0=user,1=admin',
  `verification_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `otp_verified_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_as`, `verification_token`, `otp`, `otp_expires_at`, `otp_verified_at`) VALUES
(1, 'mayur', 'mchavda433@rku.ac.in', '2025-01-27 02:09:19', '$2y$12$ZohNADGoGeEpiYkI/ZkDueiuDqCGCWyAkZapWxMdCDm2tK7Abro5S', 'JRtsXw4rYDaUfE9f2aMZ5KEpShw6QP5dCwxfPd3RzpzTo8wYvOFb268bKN3K', '2024-12-28 00:02:13', '2025-01-29 23:15:13', 1, NULL, '950720', '2025-01-29 23:24:36', '2025-01-29 23:15:03'),
(2, 'mayur chavda', 'mayurchavda122006@gmail.com', '2025-01-28 23:28:27', '$2y$12$KXU0FEUo3QrsqlWPm1cERep6sYTnukpfMqsK5hBTQ.UgJVv9WQiP.', 'zdSEIdanuwmZgpaipH031tMqFTSLTZ1snirk7mtkhLSI3lFWwgiLLIFKk2XV', '2025-01-03 04:32:21', '2025-01-29 00:18:05', 0, NULL, '660033', '2025-01-29 00:27:52', '2025-01-29 00:18:05'),
(22, 'mohit', 'mbaraiya119@gmail.com', '2025-01-28 23:45:19', '$2y$12$99gVAOkqrXOw4wNY/Co2XOh4QIK/AhPcCfBRLNkbL1gypTKzPkvHS', NULL, '2025-01-28 06:06:18', '2025-01-29 01:29:07', 0, NULL, '178748', '2025-01-29 01:38:50', '2025-01-29 01:29:07');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pincode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`id`, `user_id`, `phone`, `pincode`, `address`, `created_at`, `updated_at`) VALUES
(2, 2, '9904598373', '360003', 'rajkot gujrat', '2025-01-21 07:46:24', '2025-01-21 07:46:24'),
(3, 1, '9904598373', '360003', 'rajkot gujrat india', '2025-01-25 04:48:27', '2025-01-25 04:48:27');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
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
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `colors`
--
ALTER TABLE `colors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `location_settings`
--
ALTER TABLE `location_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=498;

--
-- AUTO_INCREMENT for table `recommendations`
--
ALTER TABLE `recommendations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `theme_settings`
--
ALTER TABLE `theme_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `brands`
--
ALTER TABLE `brands`
  ADD CONSTRAINT `brands_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL;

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
