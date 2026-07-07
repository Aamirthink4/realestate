-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 30, 2026 at 12:02 PM
-- Server version: 10.5.29-MariaDB
-- PHP Version: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `realestate`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `title`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(3, 'About Us', '<p class=\"isSelectedEnd\"><span>Welcome to our real estate company, where trust, transparency, and customer satisfaction are at the heart of everything we do. With years of experience in the real estate industry, we specialize in helping individuals, families, and investors find the perfect property that fits their needs and lifestyle.</span></p><p class=\"isSelectedEnd\"><span>Our team of dedicated professionals understands that buying, selling, or investing in property is one of the most important decisions in life. That’s why we are committed to providing expert guidance, market insights, and personalized services to ensure a smooth and successful real estate journey for every client.</span></p><p class=\"isSelectedEnd\"><span>We offer a wide range of services including residential and commercial property sales, property investment consulting, property management, and market analysis. Whether you are looking for your dream home, a profitable investment, or the right buyer for your property, we are here to make the process simple, transparent, and rewarding.</span></p><p><span>Our mission is to build long-term relationships with our clients by delivering honest advice, professional service, and the best real estate opportunities in the market.</span></p>', 'about-us/1775631269_69d5fba50418b.webp', 1, '2026-03-05 09:59:19', '2026-04-08 06:54:29');

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'India',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

CREATE TABLE `amenities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'gym', 1, '2026-01-16 09:01:30', '2026-01-19 00:59:45'),
(3, 'parking', 1, '2026-01-16 04:05:48', '2026-01-16 04:05:48'),
(4, 'swimming pool', 1, '2026-01-16 04:07:48', '2026-01-16 04:07:48'),
(5, 'Air Conditioning', 1, '2026-01-19 01:06:46', '2026-01-19 01:06:46'),
(6, 'Central Heating', 1, '2026-01-19 01:07:05', '2026-01-19 01:07:05'),
(7, 'Laundry Room', 1, '2026-01-19 01:07:17', '2026-01-19 01:07:17'),
(8, 'Alarm', 1, '2026-01-19 01:07:27', '2026-01-19 01:07:27'),
(9, 'Window Covering', 1, '2026-01-19 01:07:36', '2026-01-19 01:07:36'),
(10, 'Internet', 1, '2026-01-19 01:07:44', '2026-01-19 01:07:44'),
(11, 'Free WiFi', 1, '2026-01-19 01:07:53', '2026-01-19 01:07:53');

-- --------------------------------------------------------

--
-- Table structure for table `amenity_property`
--

CREATE TABLE `amenity_property` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `amenity_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `amenity_property`
--

INSERT INTO `amenity_property` (`id`, `property_id`, `amenity_id`) VALUES
(1, 11, 5),
(2, 11, 8),
(3, 11, 1),
(4, 11, 4),
(5, 10, 5),
(6, 10, 8),
(7, 10, 6),
(8, 10, 11),
(9, 10, 1),
(10, 10, 10),
(11, 10, 7),
(12, 12, 5),
(13, 12, 8),
(14, 12, 6),
(15, 12, 11),
(16, 12, 10),
(17, 12, 3),
(18, 12, 4),
(19, 12, 9),
(20, 13, 5),
(21, 13, 8),
(22, 13, 6),
(23, 13, 1),
(24, 13, 10),
(25, 13, 3),
(26, 13, 4),
(27, 13, 9),
(28, 18, 5),
(29, 18, 11),
(30, 18, 3),
(31, 18, 4),
(32, 19, 5),
(33, 19, 11),
(34, 19, 1),
(35, 19, 3),
(36, 19, 4),
(37, 21, 5),
(38, 21, 6),
(39, 21, 11),
(40, 21, 1),
(41, 21, 3),
(42, 49, 11),
(43, 49, 1),
(44, 49, 10),
(45, 49, 7);

-- --------------------------------------------------------

--
-- Table structure for table `areas`
--

CREATE TABLE `areas` (
  `id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `area_name` varchar(100) NOT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `areas`
--

INSERT INTO `areas` (`id`, `state_id`, `city_id`, `area_name`, `pincode`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 'sector-63', NULL, 1, '2026-01-12 05:43:52', '2026-01-12 05:47:09'),
(3, 3, 2, 'sector-59', NULL, 1, '2026-01-12 05:47:29', '2026-01-12 05:47:29'),
(4, 3, 2, 'sector 65', NULL, 1, '2026-01-14 04:21:13', '2026-01-14 04:21:13'),
(5, 3, 2, 'sector 64', NULL, 1, '2026-01-14 07:56:44', '2026-01-14 07:56:44'),
(6, 3, 2, 'sector 142', NULL, 1, '2026-01-19 03:47:55', '2026-01-19 03:47:55'),
(7, 4, 4, 'sector 65', NULL, 1, '2026-01-27 04:07:49', '2026-01-27 04:07:49'),
(8, 4, 4, 'sector 49', NULL, 1, '2026-01-27 04:08:14', '2026-01-27 04:08:14'),
(9, 8, 5, '1200 – 5000 Sq. Ft.', NULL, 1, '2026-03-02 09:22:08', '2026-03-02 09:22:08'),
(10, 8, 5, '1000 – 5000 Sq. Ft.', NULL, 1, '2026-03-05 06:35:09', '2026-03-05 06:35:09'),
(11, 8, 5, '800 – 2500 Sq. Ft.', NULL, 1, '2026-03-05 06:35:29', '2026-03-05 06:35:29'),
(12, 8, 5, '1200 – 4000 Sq. Ft.', NULL, 1, '2026-03-05 06:35:48', '2026-03-05 06:35:48'),
(13, 8, 5, '500 – 1500 Sq. Ft.', NULL, 1, '2026-03-05 06:36:12', '2026-03-05 06:36:12'),
(14, 8, 5, '900 – 3000 Sq. Ft.', NULL, 1, '2026-03-05 06:36:37', '2026-03-05 06:36:37'),
(15, 8, 5, '1500 – 3500 Sq. Ft.', NULL, 1, '2026-03-05 06:36:53', '2026-03-05 06:36:53'),
(16, 8, 5, '700 – 2000 Sq. Ft.', NULL, 1, '2026-03-05 06:37:14', '2026-03-05 06:37:14'),
(17, 8, 5, '600 – 1800 Sq. Ft.', NULL, 1, '2026-03-05 06:38:00', '2026-03-05 06:38:00'),
(18, 8, 5, '1000 – 3000 Sq. Ft.', NULL, 1, '2026-03-05 06:38:21', '2026-03-05 06:38:21'),
(19, 8, 5, '1200 – 4000 Sq. Ft.', NULL, 1, '2026-03-05 06:38:48', '2026-03-05 06:38:48');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `date` date DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `buy_now_orders`
--

CREATE TABLE `buy_now_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('real-estate-cache-kxrfujgx@immenseignite.info|192.210.150.199', 'i:4;', 1781982794),
('real-estate-cache-kxrfujgx@immenseignite.info|192.210.150.199:timer', 'i:1781982794;', 1781982794);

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
  `quantity` int(11) NOT NULL,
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
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `city_name` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `state_id`, `city_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Jaipur', 1, '2026-01-12 03:39:12', '2026-01-12 03:40:54'),
(2, 3, 'Noida', 1, '2026-01-12 03:41:08', '2026-01-12 03:41:08'),
(3, 2, 'Churu', 1, '2026-01-12 03:57:50', '2026-01-12 03:57:50'),
(4, 4, 'Gurugram', 1, '2026-01-12 03:58:21', '2026-01-12 03:58:21'),
(5, 8, 'Patna', 1, '2026-03-02 08:51:41', '2026-03-02 08:51:41'),
(6, 8, 'Gaya', 1, '2026-03-02 08:52:50', '2026-03-02 08:52:50'),
(7, 8, 'Bhagalpur', 1, '2026-03-02 08:58:35', '2026-03-02 08:58:35');

-- --------------------------------------------------------

--
-- Table structure for table `client_reviews`
--

CREATE TABLE `client_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `support_email` varchar(255) DEFAULT NULL,
  `enquiry_email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `google_map` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `title`, `email`, `phone`, `whatsapp`, `support_email`, `enquiry_email`, `address`, `description`, `google_map`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Infinity Solars', 'info@infinitysolars.com', '9876543210', NULL, 'info@infinitysolars.com', 'info@infinitysolars.com', 'AltF Mohan Cooperative - Block B, 3rd Floor TR-319, Delhi 110044', NULL, NULL, 1, '2025-12-18 03:58:18', '2026-01-07 12:27:39');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `phone`, `message`, `created_at`, `updated_at`) VALUES
(1, 'test', 'test@gmail.com', '7867564534', 'hjdhjdhjhd', '2026-03-10 08:17:34', '2026-03-10 08:17:34'),
(2, 'Sophie Lane', 'sophie@sendproud.com', '2155394452', 'Hi, I’m Sophie! I tried to find you on LinkedIn but couldn’t, so I’m reaching out here. I help businesses book meetings, drive traffic, and generate user sign ups through targeted outreach using my extensive private network, built over 12+ years, with access to over 100 million contacts. We’ll have a quick call to set a clear goal for your business, and I’ll personally work to make sure we reach it. You choose the result you want, whether that’s booked meetings, website traffic, user sign ups, or another measurable outcome, and if I fall short by even one, I’ll refund your money in full. Schedule a time with me here: https://calendly.com/sendproud/30min', '2026-04-16 07:33:46', '2026-04-16 07:33:46'),
(3, 'Sophie Lane', 'sophie@sendproud.com', '2155394452', 'Hi, I’m Sophie! I tried to find you on LinkedIn but couldn’t, so I’m reaching out here. I help businesses book meetings, drive traffic, and generate user sign ups through targeted outreach using my extensive private network, built over 12+ years, with access to over 100 million contacts. We’ll have a quick call to set a clear goal for your business, and I’ll personally work to make sure we reach it. You choose the result you want, whether that’s booked meetings, website traffic, user sign ups, or another measurable outcome, and if I fall short by even one, I’ll refund your money in full. Schedule a time with me here: https://calendly.com/sendproud/30min', '2026-04-16 07:34:10', '2026-04-16 07:34:10'),
(4, 'MichaelReabe', 'jacksrenome@gmx.com', '82612829147', 'YyErjcwdkdjwjjwjjdwjddjwsjf ndsaKAqwdweihduncbbwebidaa iudwnishqwuvdwqihbfvweuiojsqjqioqdefiw dwqsqwijbfiewdncbhvdifqhioqsjnqw delicious4u.com', '2026-04-19 18:41:56', '2026-04-19 18:41:56'),
(5, 'AndrewDrAgo', 'heathermgates01@gmail.com', '88217962453', 'The $27,000,000 Jackpot Is Your Chance to Beat the Average https://x11.pw/UXOIe \r\n \r\n \r\n \r\n \r\n \r\nBOOKING ID: k6yl7u0a8h3j1m4sm5gp0p6j3o9g5e0sx8iz9s2v8z7t0p5bq2kl4b2b6r6f3x8xr9zw0i0q7j8m3z0kh8fg3j2u7e5u5z6pb7lp7u0w1z6s9p9b', '2026-05-18 18:09:25', '2026-05-18 18:09:25'),
(6, 'AndrewDrAgo', 'heathermgates01@gmail.com', '84841521488', 'The $27,000,000 Jackpot Is Your Chance to Beat the Average https://x11.pw/UXOIe \r\n \r\n \r\n \r\n \r\n \r\nBOOKING ID: k6yl7u0a8h3j1m4sm5gp0p6j3o9g5e0sx8iz9s2v8z7t0p5bq2kl4b2b6r6f3x8xr9zw0i0q7j8m3z0kh8fg3j2u7e5u5z6pb7lp7u0w1z6s9p9b', '2026-05-18 18:09:27', '2026-05-18 18:09:27'),
(7, 'AndrewDrAgo', 'heathermgates01@gmail.com', '88625454337', 'The $27,000,000 Jackpot Is Your Chance to Beat the Average https://x11.pw/UXOIe \r\n \r\n \r\n \r\n \r\n \r\nBOOKING ID: k6yl7u0a8h3j1m4sm5gp0p6j3o9g5e0sx8iz9s2v8z7t0p5bq2kl4b2b6r6f3x8xr9zw0i0q7j8m3z0kh8fg3j2u7e5u5z6pb7lp7u0w1z6s9p9b', '2026-05-18 18:09:29', '2026-05-18 18:09:29'),
(8, 'AndrewDrAgo', 'heathermgates01@gmail.com', '87127586926', 'The $27,000,000 Jackpot Is Your Chance to Beat the Average https://x11.pw/UXOIe \r\n \r\n \r\n \r\n \r\n \r\nBOOKING ID: k6yl7u0a8h3j1m4sm5gp0p6j3o9g5e0sx8iz9s2v8z7t0p5bq2kl4b2b6r6f3x8xr9zw0i0q7j8m3z0kh8fg3j2u7e5u5z6pb7lp7u0w1z6s9p9b', '2026-05-18 18:09:31', '2026-05-18 18:09:31'),
(9, 'AndrewDrAgo', 'heathermgates01@gmail.com', '82439393252', 'The $27,000,000 Jackpot Is Your Chance to Beat the Average https://x11.pw/UXOIe \r\n \r\n \r\n \r\n \r\n \r\nBOOKING ID: k6yl7u0a8h3j1m4sm5gp0p6j3o9g5e0sx8iz9s2v8z7t0p5bq2kl4b2b6r6f3x8xr9zw0i0q7j8m3z0kh8fg3j2u7e5u5z6pb7lp7u0w1z6s9p9b', '2026-05-18 18:09:35', '2026-05-18 18:09:35'),
(10, 'AndrewDrAgo', 'shalandapereira@gmail.com', '89889896793', 'IMPORTANT MESSAGE! Don’t skip this 1.3426 BTC withdraw immediately https://hellokity.xyz/vLdYT \r\n \r\n \r\n \r\n \r\n \r\nPlan ID: r4jx3i5o8x8p3g4hd0dw0s6q0z5v9r8zv3nx9w4p7u4x5k1uw8ai6r3w3v2t5s6cb8iw3n3i0p3z1s7jg8ur1y4w0x0m3k6qi5cb2m8l4l2p7a2p', '2026-05-19 09:28:01', '2026-05-19 09:28:01'),
(11, 'AndrewDrAgo', 'shalandapereira@gmail.com', '86842514131', 'IMPORTANT MESSAGE! Don’t skip this 1.3426 BTC withdraw immediately https://hellokity.xyz/vLdYT \r\n \r\n \r\n \r\n \r\n \r\nPlan ID: r4jx3i5o8x8p3g4hd0dw0s6q0z5v9r8zv3nx9w4p7u4x5k1uw8ai6r3w3v2t5s6cb8iw3n3i0p3z1s7jg8ur1y4w0x0m3k6qi5cb2m8l4l2p7a2p', '2026-05-19 09:28:03', '2026-05-19 09:28:03'),
(12, 'AndrewDrAgo', 'shalandapereira@gmail.com', '86394482217', 'IMPORTANT MESSAGE! Don’t skip this 1.3426 BTC withdraw immediately https://hellokity.xyz/vLdYT \r\n \r\n \r\n \r\n \r\n \r\nPlan ID: r4jx3i5o8x8p3g4hd0dw0s6q0z5v9r8zv3nx9w4p7u4x5k1uw8ai6r3w3v2t5s6cb8iw3n3i0p3z1s7jg8ur1y4w0x0m3k6qi5cb2m8l4l2p7a2p', '2026-05-19 09:28:05', '2026-05-19 09:28:05'),
(13, 'AndrewDrAgo', 'shalandapereira@gmail.com', '89476898318', 'IMPORTANT MESSAGE! Don’t skip this 1.3426 BTC withdraw immediately https://hellokity.xyz/vLdYT \r\n \r\n \r\n \r\n \r\n \r\nPlan ID: r4jx3i5o8x8p3g4hd0dw0s6q0z5v9r8zv3nx9w4p7u4x5k1uw8ai6r3w3v2t5s6cb8iw3n3i0p3z1s7jg8ur1y4w0x0m3k6qi5cb2m8l4l2p7a2p', '2026-05-19 09:28:07', '2026-05-19 09:28:07'),
(14, 'AndrewDrAgo', 'shalandapereira@gmail.com', '86891578967', 'IMPORTANT MESSAGE! Don’t skip this 1.3426 BTC withdraw immediately https://hellokity.xyz/vLdYT \r\n \r\n \r\n \r\n \r\n \r\nPlan ID: r4jx3i5o8x8p3g4hd0dw0s6q0z5v9r8zv3nx9w4p7u4x5k1uw8ai6r3w3v2t5s6cb8iw3n3i0p3z1s7jg8ur1y4w0x0m3k6qi5cb2m8l4l2p7a2p', '2026-05-19 09:28:08', '2026-05-19 09:28:08'),
(15, 'AndrewDrAgo', 'roselineamynwanebu@gmail.com', '84113622633', 'URGENT MESSAGE! Withdraw 1.3426 BTC now to secure your bonus https://telegra.ph/You-Mined-13426-BTC-Message-ID-902605-05-04 \r\n \r\n \r\n \r\n \r\n \r\nID: g8jj4d0r2l0e6f4ym9de9q9e3p6q9o0yl0wp9e3i0y2q9z9zv4xj1g4b4b3j7z6gq6wz5c6i2c9u3d1tj1im8a9l3n7u5b9oc6te8q8z9q0b5a5n', '2026-05-21 16:35:33', '2026-05-21 16:35:33'),
(16, 'AndrewDrAgo', 'roselineamynwanebu@gmail.com', '84566947296', 'URGENT MESSAGE! Withdraw 1.3426 BTC now to secure your bonus https://telegra.ph/You-Mined-13426-BTC-Message-ID-902605-05-04 \r\n \r\n \r\n \r\n \r\n \r\nID: g8jj4d0r2l0e6f4ym9de9q9e3p6q9o0yl0wp9e3i0y2q9z9zv4xj1g4b4b3j7z6gq6wz5c6i2c9u3d1tj1im8a9l3n7u5b9oc6te8q8z9q0b5a5n', '2026-05-21 16:35:35', '2026-05-21 16:35:35'),
(17, 'AndrewDrAgo', 'roselineamynwanebu@gmail.com', '83235151987', 'URGENT MESSAGE! Withdraw 1.3426 BTC now to secure your bonus https://telegra.ph/You-Mined-13426-BTC-Message-ID-902605-05-04 \r\n \r\n \r\n \r\n \r\n \r\nID: g8jj4d0r2l0e6f4ym9de9q9e3p6q9o0yl0wp9e3i0y2q9z9zv4xj1g4b4b3j7z6gq6wz5c6i2c9u3d1tj1im8a9l3n7u5b9oc6te8q8z9q0b5a5n', '2026-05-21 16:35:36', '2026-05-21 16:35:36'),
(18, 'AndrewDrAgo', 'roselineamynwanebu@gmail.com', '86734142699', 'URGENT MESSAGE! Withdraw 1.3426 BTC now to secure your bonus https://telegra.ph/You-Mined-13426-BTC-Message-ID-902605-05-04 \r\n \r\n \r\n \r\n \r\n \r\nID: g8jj4d0r2l0e6f4ym9de9q9e3p6q9o0yl0wp9e3i0y2q9z9zv4xj1g4b4b3j7z6gq6wz5c6i2c9u3d1tj1im8a9l3n7u5b9oc6te8q8z9q0b5a5n', '2026-05-21 16:35:38', '2026-05-21 16:35:38'),
(19, 'AndrewDrAgo', 'roselineamynwanebu@gmail.com', '81887431885', 'URGENT MESSAGE! Withdraw 1.3426 BTC now to secure your bonus https://telegra.ph/You-Mined-13426-BTC-Message-ID-902605-05-04 \r\n \r\n \r\n \r\n \r\n \r\nID: g8jj4d0r2l0e6f4ym9de9q9e3p6q9o0yl0wp9e3i0y2q9z9zv4xj1g4b4b3j7z6gq6wz5c6i2c9u3d1tj1im8a9l3n7u5b9oc6te8q8z9q0b5a5n', '2026-05-21 16:35:39', '2026-05-21 16:35:39'),
(20, 'JasonVenor', 'campbelldashawn99@gmail.com', '87411152298', 'Hello. \r\nWithdraw your earned bitcoins: https://telegra.ph/You-Mined-13426-BTC-Message-ID-117763-05-04-2 \r\nWe are pleased to inform you that your website delicious4u.com has earned 1.3426 BTC in cloud mining on our service. \r\nURGENT! You must withdrawal your bitcoins within the next 24 hours, otherwise they will be lost.', '2026-05-26 10:31:11', '2026-05-26 10:31:11'),
(21, 'JasonVenor', 'campbelldashawn99@gmail.com', '84777948426', 'Hello. \r\nWithdraw your earned bitcoins: https://telegra.ph/You-Mined-13426-BTC-Message-ID-117763-05-04-2 \r\nWe are pleased to inform you that your website delicious4u.com has earned 1.3426 BTC in cloud mining on our service. \r\nURGENT! You must withdrawal your bitcoins within the next 24 hours, otherwise they will be lost.', '2026-05-26 10:31:12', '2026-05-26 10:31:12'),
(22, 'JasonVenor', 'campbelldashawn99@gmail.com', '84353866959', 'Hello. \r\nWithdraw your earned bitcoins: https://telegra.ph/You-Mined-13426-BTC-Message-ID-117763-05-04-2 \r\nWe are pleased to inform you that your website delicious4u.com has earned 1.3426 BTC in cloud mining on our service. \r\nURGENT! You must withdrawal your bitcoins within the next 24 hours, otherwise they will be lost.', '2026-05-26 10:31:14', '2026-05-26 10:31:14'),
(23, 'JasonVenor', 'campbelldashawn99@gmail.com', '88474787845', 'Hello. \r\nWithdraw your earned bitcoins: https://telegra.ph/You-Mined-13426-BTC-Message-ID-117763-05-04-2 \r\nWe are pleased to inform you that your website delicious4u.com has earned 1.3426 BTC in cloud mining on our service. \r\nURGENT! You must withdrawal your bitcoins within the next 24 hours, otherwise they will be lost.', '2026-05-26 10:31:16', '2026-05-26 10:31:16'),
(24, 'JasonVenor', 'campbelldashawn99@gmail.com', '83229837585', 'Hello. \r\nWithdraw your earned bitcoins: https://telegra.ph/You-Mined-13426-BTC-Message-ID-117763-05-04-2 \r\nWe are pleased to inform you that your website delicious4u.com has earned 1.3426 BTC in cloud mining on our service. \r\nURGENT! You must withdrawal your bitcoins within the next 24 hours, otherwise they will be lost.', '2026-05-26 10:31:17', '2026-05-26 10:31:17'),
(25, 'RussellGunty', 'investinginyourself100@gmail.com', '87898567618', 'THE $27,000,000 JACKPOT IS YOUR CHANCE TO MAKE A STATEMENT https://pedalhub.store/QkWfX', '2026-06-12 00:03:07', '2026-06-12 00:03:07'),
(26, 'RussellGunty', 'investinginyourself100@gmail.com', '89925321131', 'THE $27,000,000 JACKPOT IS YOUR CHANCE TO MAKE A STATEMENT https://pedalhub.store/QkWfX', '2026-06-12 00:03:10', '2026-06-12 00:03:10'),
(27, 'RussellGunty', 'investinginyourself100@gmail.com', '82544276822', 'THE $27,000,000 JACKPOT IS YOUR CHANCE TO MAKE A STATEMENT https://pedalhub.store/QkWfX', '2026-06-12 00:03:13', '2026-06-12 00:03:13'),
(28, 'RussellGunty', 'investinginyourself100@gmail.com', '83671854787', 'THE $27,000,000 JACKPOT IS YOUR CHANCE TO MAKE A STATEMENT https://pedalhub.store/QkWfX', '2026-06-12 00:03:16', '2026-06-12 00:03:16'),
(29, 'RussellGunty', 'investinginyourself100@gmail.com', '85132684156', 'THE $27,000,000 JACKPOT IS YOUR CHANCE TO MAKE A STATEMENT https://pedalhub.store/QkWfX', '2026-06-12 00:03:18', '2026-06-12 00:03:18'),
(30, 'RussellGunty', 'auntpearl42@gmail.com', '81421431255', 'Enter Once and Chase the $27,000,000 Jackpot http://poderdiario.com/vJYLt', '2026-06-15 02:46:06', '2026-06-15 02:46:06'),
(31, 'RussellGunty', 'auntpearl42@gmail.com', '85419439676', 'Enter Once and Chase the $27,000,000 Jackpot http://poderdiario.com/vJYLt', '2026-06-15 02:46:08', '2026-06-15 02:46:08'),
(32, 'RussellGunty', 'auntpearl42@gmail.com', '81217289587', 'Enter Once and Chase the $27,000,000 Jackpot http://poderdiario.com/vJYLt', '2026-06-15 02:46:10', '2026-06-15 02:46:10'),
(33, 'RussellGunty', 'auntpearl42@gmail.com', '87452124665', 'Enter Once and Chase the $27,000,000 Jackpot http://poderdiario.com/vJYLt', '2026-06-15 02:46:13', '2026-06-15 02:46:13'),
(34, 'RussellGunty', 'auntpearl42@gmail.com', '89782985337', 'Enter Once and Chase the $27,000,000 Jackpot http://poderdiario.com/vJYLt', '2026-06-15 02:46:15', '2026-06-15 02:46:15'),
(35, 'RussellGunty', 'nokwenzanimotshewana@gmail.com', '85181441479', 'THE $27,000,000 JACKPOT IS A PLATFORM OF PROFIT https://nordwit.com/rmVUmH', '2026-06-17 14:47:17', '2026-06-17 14:47:17'),
(36, 'RussellGunty', 'nokwenzanimotshewana@gmail.com', '85414165181', 'THE $27,000,000 JACKPOT IS A PLATFORM OF PROFIT https://nordwit.com/rmVUmH', '2026-06-17 14:47:20', '2026-06-17 14:47:20'),
(37, 'RussellGunty', 'nokwenzanimotshewana@gmail.com', '84325164559', 'THE $27,000,000 JACKPOT IS A PLATFORM OF PROFIT https://nordwit.com/rmVUmH', '2026-06-17 14:47:24', '2026-06-17 14:47:24'),
(38, 'RussellGunty', 'nokwenzanimotshewana@gmail.com', '85765728356', 'THE $27,000,000 JACKPOT IS A PLATFORM OF PROFIT https://nordwit.com/rmVUmH', '2026-06-17 14:47:27', '2026-06-17 14:47:27'),
(39, 'RussellGunty', 'nokwenzanimotshewana@gmail.com', '82669973388', 'THE $27,000,000 JACKPOT IS A PLATFORM OF PROFIT https://nordwit.com/rmVUmH', '2026-06-17 14:47:30', '2026-06-17 14:47:30'),
(40, 'RussellGunty', 'chrismaclex@gmail.com', '87655383223', 'THE $27,000,000 JACKPOT IS A MOONBEAM OF MONEY https://link.firststudyhub.com/UXWcE', '2026-06-19 18:28:10', '2026-06-19 18:28:10'),
(41, 'RussellGunty', 'chrismaclex@gmail.com', '85457148883', 'THE $27,000,000 JACKPOT IS A MOONBEAM OF MONEY https://link.firststudyhub.com/UXWcE', '2026-06-19 18:28:14', '2026-06-19 18:28:14'),
(42, 'RussellGunty', 'chrismaclex@gmail.com', '88237262288', 'THE $27,000,000 JACKPOT IS A MOONBEAM OF MONEY https://link.firststudyhub.com/UXWcE', '2026-06-19 18:28:17', '2026-06-19 18:28:17'),
(43, 'RussellGunty', 'chrismaclex@gmail.com', '85783246922', 'THE $27,000,000 JACKPOT IS A MOONBEAM OF MONEY https://link.firststudyhub.com/UXWcE', '2026-06-19 18:28:19', '2026-06-19 18:28:19'),
(44, 'RussellGunty', 'chrismaclex@gmail.com', '88682214634', 'THE $27,000,000 JACKPOT IS A MOONBEAM OF MONEY https://link.firststudyhub.com/UXWcE', '2026-06-19 18:28:22', '2026-06-19 18:28:22'),
(45, 'RussellGunty', 'jfins@comcast.net', '81885215874', 'Millions Have Tried—Will You Win the $27,000,000 Jackpot https://meumini.link/pUocxT', '2026-06-22 05:06:31', '2026-06-22 05:06:31'),
(46, 'RussellGunty', 'jfins@comcast.net', '85854396237', 'Millions Have Tried—Will You Win the $27,000,000 Jackpot https://meumini.link/pUocxT', '2026-06-22 05:06:34', '2026-06-22 05:06:34'),
(47, 'RussellGunty', 'jfins@comcast.net', '84425727152', 'Millions Have Tried—Will You Win the $27,000,000 Jackpot https://meumini.link/pUocxT', '2026-06-22 05:06:38', '2026-06-22 05:06:38'),
(48, 'RussellGunty', 'jfins@comcast.net', '81681221554', 'Millions Have Tried—Will You Win the $27,000,000 Jackpot https://meumini.link/pUocxT', '2026-06-22 05:06:40', '2026-06-22 05:06:40'),
(49, 'RussellGunty', 'jfins@comcast.net', '82185962625', 'Millions Have Tried—Will You Win the $27,000,000 Jackpot https://meumini.link/pUocxT', '2026-06-22 05:06:43', '2026-06-22 05:06:43'),
(50, 'RussellGunty', 'rowena64@webmai.co', '86922214632', 'A LITTLE NERVE GOES A LONG WAY TO THE $27,000,000 JACKPOT https://link.firststudyhub.com/yemBY', '2026-06-25 00:39:45', '2026-06-25 00:39:45'),
(51, 'RussellGunty', 'rowena64@webmai.co', '84313988416', 'A LITTLE NERVE GOES A LONG WAY TO THE $27,000,000 JACKPOT https://link.firststudyhub.com/yemBY', '2026-06-25 00:39:47', '2026-06-25 00:39:47'),
(52, 'RussellGunty', 'rowena64@webmai.co', '83441531242', 'A LITTLE NERVE GOES A LONG WAY TO THE $27,000,000 JACKPOT https://link.firststudyhub.com/yemBY', '2026-06-25 00:39:49', '2026-06-25 00:39:49'),
(53, 'RussellGunty', 'rowena64@webmai.co', '84359327999', 'A LITTLE NERVE GOES A LONG WAY TO THE $27,000,000 JACKPOT https://link.firststudyhub.com/yemBY', '2026-06-25 00:39:52', '2026-06-25 00:39:52'),
(54, 'RussellGunty', 'rowena64@webmai.co', '89387278875', 'A LITTLE NERVE GOES A LONG WAY TO THE $27,000,000 JACKPOT https://link.firststudyhub.com/yemBY', '2026-06-25 00:39:54', '2026-06-25 00:39:54'),
(55, 'RussellGunty', 'veronika_zima@mail.ru', '83236681659', 'IMPORTANT! YOU\'VE FORMED 1.3426 BTC NOW WITHDRAW https://x11.pw/sbtia', '2026-06-28 22:01:44', '2026-06-28 22:01:44'),
(56, 'RussellGunty', 'veronika_zima@mail.ru', '84947881215', 'IMPORTANT! YOU\'VE FORMED 1.3426 BTC NOW WITHDRAW https://x11.pw/sbtia', '2026-06-28 22:01:46', '2026-06-28 22:01:46'),
(57, 'RussellGunty', 'veronika_zima@mail.ru', '81268595424', 'IMPORTANT! YOU\'VE FORMED 1.3426 BTC NOW WITHDRAW https://x11.pw/sbtia', '2026-06-28 22:01:49', '2026-06-28 22:01:49'),
(58, 'RussellGunty', 'veronika_zima@mail.ru', '81467726127', 'IMPORTANT! YOU\'VE FORMED 1.3426 BTC NOW WITHDRAW https://x11.pw/sbtia', '2026-06-28 22:01:51', '2026-06-28 22:01:51'),
(59, 'RussellGunty', 'veronika_zima@mail.ru', '84818676583', 'IMPORTANT! YOU\'VE FORMED 1.3426 BTC NOW WITHDRAW https://x11.pw/sbtia', '2026-06-28 22:01:54', '2026-06-28 22:01:54');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` int(11) NOT NULL,
  `country_name` varchar(100) DEFAULT NULL,
  `country_code` varchar(10) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `country_name`, `country_code`, `status`, `created_at`, `updated_at`) VALUES
(1, 'India', NULL, 1, '2026-01-09 09:57:43', '2026-01-09 10:27:31');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `postal_code` varchar(255) NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_comments`
--

CREATE TABLE `customer_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `comment` text NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_orders`
--

CREATE TABLE `customer_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `customer_address_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_number` varchar(255) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_order_items`
--

CREATE TABLE `customer_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `distributors`
--

CREATE TABLE `distributors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `gst_number` varchar(255) DEFAULT NULL,
  `pan_number` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `distributors`
--

INSERT INTO `distributors` (`id`, `user_id`, `company_name`, `gst_number`, `pan_number`, `address`, `city`, `state`, `pincode`, `status`, `created_at`, `updated_at`) VALUES
(2, 1, 'rrr', '44444444', NULL, NULL, NULL, NULL, '22222', 1, '2025-12-16 07:10:14', '2025-12-16 07:15:29');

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
-- Table structure for table `login_otps`
--

CREATE TABLE `login_otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mobile` varchar(10) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `purpose` enum('login','register') NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `attempts` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_otps`
--

INSERT INTO `login_otps` (`id`, `mobile`, `otp`, `purpose`, `expires_at`, `attempts`, `created_at`, `updated_at`) VALUES
(1, '8750768778', '2662', 'register', '2026-01-30 06:48:45', 0, '2026-01-30 06:46:45', '2026-01-30 06:46:45'),
(2, '8760787675', '7400', 'register', '2026-01-30 07:06:55', 0, '2026-01-30 07:04:55', '2026-01-30 07:04:55'),
(98, '9355222180', '4727', 'login', '2026-02-24 12:07:14', 0, '2026-02-24 12:05:14', '2026-02-24 12:05:14'),
(169, '9528884900', '1857', 'register', '2026-04-27 09:09:52', 0, '2026-04-27 09:07:52', '2026-04-27 09:07:52'),
(172, '1234567890', '4287', 'register', '2026-05-13 11:33:48', 0, '2026-05-13 11:31:48', '2026-05-13 11:31:48');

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
(4, '2025_12_15_052222_create_permission_tables', 1),
(5, '2025_12_15_081603_create_categories_table', 1),
(6, '2025_12_15_081624_create_products_table', 1),
(7, '2025_12_15_082040_create_orders_table', 1),
(8, '2025_12_15_082728_create_product_images_table', 1),
(9, '2025_12_15_082752_create_carts_table', 1),
(10, '2025_12_15_082813_create_order_items_table', 1),
(11, '2025_12_15_082832_create_addresses_table', 1),
(12, '2025_12_15_082913_create_payments_table', 1),
(13, '2025_12_16_111425_create_distributors_table', 1),
(14, '2025_12_16_083712_create_banners_table', 2),
(15, '2025_12_16_091720_add_order_to_banners_table', 2),
(16, '2025_12_16_093343_create_about_us_table', 2),
(17, '2025_12_16_102605_create_testimonials_table', 2),
(18, '2025_12_16_105755_create_why_choose_us_table', 2),
(19, '2025_12_16_112557_create_blogs_table', 2),
(20, '2025_12_16_115456_create_service_areas_table', 2),
(21, '2025_12_16_122722_create_contacts_table', 2),
(22, '2025_12_16_124435_create_social_settings_table', 2),
(23, '2025_12_17_052324_create_client_reviews_table', 2),
(24, '2025_12_17_073326_update_products_table_add_type_discount_change_stock', 2),
(25, '2025_12_17_091245_create_product_services_table', 3),
(26, '2025_12_17_101253_replace_type_with_product_service_id_column_in_products_table', 3),
(27, '2025_12_20_043315_create_customers_table', 4),
(28, '2025_12_20_044248_create_customer_comments_table', 5),
(29, '2025_12_31_090048_create_customers_table', 6),
(30, '2025_12_31_103753_create_customer_addresses_table', 7);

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
(1, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nearby_places`
--

CREATE TABLE `nearby_places` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `place_name` varchar(255) NOT NULL,
  `place_type` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nearby_places`
--

INSERT INTO `nearby_places` (`id`, `property_id`, `place_name`, `place_type`, `created_at`, `updated_at`) VALUES
(1, 11, 'Delhi Public School', 'school', '2026-02-12 06:56:55', '2026-02-12 06:56:55'),
(2, 11, 'Kokilaben Dhirubhai Ambani Hospital', 'hospital', '2026-02-12 06:56:55', '2026-02-12 06:56:55'),
(10, 21, 'Kokilaben Dhirubhai Ambani Hospital', 'hospital', '2026-02-12 23:14:36', '2026-02-12 23:14:36'),
(11, 21, 'Andheri Metro Station', 'metro', '2026-02-12 23:14:36', '2026-02-12 23:14:36'),
(12, 21, 'Delhi Public School', 'school', '2026-02-12 23:14:36', '2026-02-12 23:14:36'),
(61, 35, 'Noida Electronic City', 'metro', '2026-02-23 10:22:22', '2026-02-23 10:22:22'),
(62, 35, 'Delhi Public School', 'school', '2026-02-23 10:22:22', '2026-02-23 10:22:22'),
(63, 36, 'Noida Electronic City', 'metro', '2026-02-23 11:08:38', '2026-02-23 11:08:38'),
(64, 36, 'Delhi Public School', 'school', '2026-02-23 11:08:38', '2026-02-23 11:08:38'),
(65, 37, 'Rajiv Chowk', 'metro', '2026-02-24 10:06:15', '2026-02-24 10:06:15'),
(66, 37, 'Delhi Public School', 'school', '2026-02-24 10:06:15', '2026-02-24 10:06:15'),
(67, 38, 'Delhi Public School', 'school', '2026-02-24 10:10:31', '2026-02-24 10:10:31'),
(68, 38, 'Fortis', 'hospital', '2026-02-24 10:10:31', '2026-02-24 10:10:31'),
(81, 40, 'Delhi Public school', 'school', '2026-02-25 06:43:16', '2026-02-25 06:43:16'),
(82, 40, 'City Center metro', 'metro', '2026-02-25 06:43:16', '2026-02-25 06:43:16'),
(95, 42, 'Delhi Public school', 'school', '2026-02-25 08:34:11', '2026-02-25 08:34:11'),
(96, 42, 'Noida Electronic City', 'metro', '2026-02-25 08:34:11', '2026-02-25 08:34:11'),
(99, 43, 'Delhi Public school', 'metro', '2026-02-25 08:47:58', '2026-02-25 08:47:58'),
(100, 44, 'Delhi Public school', 'school', '2026-02-25 08:53:42', '2026-02-25 08:53:42'),
(102, 45, 'BSEB', 'school', '2026-02-25 09:09:49', '2026-02-25 09:09:49'),
(143, 46, 'Shaheen bagh metro', 'metro', '2026-03-05 06:32:09', '2026-03-05 06:32:09'),
(151, 48, 'Indian petrol pump', 'highway', '2026-03-07 09:11:36', '2026-03-07 09:11:36'),
(152, 47, 'BSEB Patna', 'school', '2026-03-07 09:16:09', '2026-03-07 09:16:09'),
(153, 47, 'Delhi public school', 'school', '2026-03-07 09:16:09', '2026-03-07 09:16:09'),
(154, 49, 'Jk Hospital Patna Bihar', 'hospital', '2026-03-11 07:51:50', '2026-03-11 07:51:50'),
(157, 51, 'Jk Hospital Patna Bihar', 'metro', '2026-04-04 09:57:16', '2026-04-04 09:57:16'),
(158, 51, 'Delhi Public School', 'school', '2026-04-04 09:57:16', '2026-04-04 09:57:16'),
(159, 50, 'NH-52', 'highway', '2026-04-07 11:29:54', '2026-04-07 11:29:54'),
(160, 52, 'Bihta', 'market', '2026-04-08 10:08:39', '2026-04-08 10:08:39');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `otps`
--

CREATE TABLE `otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) NOT NULL,
  `otp` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otps`
--

INSERT INTO `otps` (`id`, `phone`, `otp`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, '8750768682', '545887', '2026-02-23 10:30:55', '2026-01-17 04:18:47', '2026-02-23 10:25:55'),
(2, '8750876578', '224121', '2026-01-17 04:57:06', '2026-01-17 04:52:06', '2026-01-17 04:52:06'),
(3, '9078656565', '679163', '2026-01-17 05:04:48', '2026-01-17 04:59:04', '2026-01-17 04:59:48'),
(4, '8750876590', '640831', '2026-01-17 07:32:23', '2026-01-17 05:00:29', '2026-01-17 07:27:23'),
(5, '9078656540', '771060', '2026-01-17 05:14:37', '2026-01-17 05:08:28', '2026-01-17 05:09:37'),
(6, '8750879878', '662281', '2026-01-17 06:59:47', '2026-01-17 06:53:38', '2026-01-17 06:54:47'),
(7, '8750768688', '690336', '2026-01-17 07:12:43', '2026-01-17 07:07:43', '2026-01-17 07:07:43'),
(8, '8750876580', '181759', '2026-01-17 07:28:27', '2026-01-17 07:15:53', '2026-01-17 07:23:27'),
(9, '8292176161', '896956', '2026-02-20 23:28:27', '2026-02-20 05:07:09', '2026-02-20 23:23:27'),
(10, '8090461918', '378491', '2026-05-05 04:54:24', '2026-05-05 04:49:24', '2026-05-05 04:49:24');

-- --------------------------------------------------------

--
-- Table structure for table `owner_otps`
--

CREATE TABLE `owner_otps` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp` varchar(255) NOT NULL,
  `purpose` varchar(255) NOT NULL DEFAULT 'property_view',
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `attempts` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owner_otps`
--

INSERT INTO `owner_otps` (`id`, `phone`, `email`, `otp`, `purpose`, `expires_at`, `is_verified`, `attempts`, `created_at`, `updated_at`) VALUES
(37, '9355222180', 'ravikant.thinkadvertizing@gmail.com', '784165', 'property_view', '2026-02-24 11:49:14', 1, 0, '2026-02-24 11:48:38', '2026-02-24 11:49:14'),
(41, '8750876580', 'ravikumar.thinkadvertizing@gmail.com', '287296', 'property_view', '2026-02-25 05:51:37', 1, 0, '2026-02-25 05:51:06', '2026-02-25 05:51:37'),
(47, '8750768682', 'vikaskumar.think09@gmail.com', '867250', 'property_view', '2026-02-25 07:44:57', 1, 0, '2026-02-25 07:44:41', '2026-02-25 07:44:57'),
(49, '8750876578', 'ravikumar.thinkadvertizing@gmail.com', '247519', 'property_view', '2026-02-25 11:31:51', 0, 0, '2026-02-25 11:26:51', '2026-02-25 11:26:51'),
(59, '7867564534', 'kayum87098@gmail.com', '232078', 'property_view', '2026-04-02 05:27:48', 1, 0, '2026-04-02 05:27:28', '2026-04-02 05:27:48'),
(62, '7296920120', 'ansarimdshahabuddin8@gmail.com', '598635', 'property_view', '2026-04-02 10:22:39', 1, 0, '2026-04-02 10:21:42', '2026-04-02 10:22:39'),
(63, '8292176161', 'ansarimdshahabuddin82@gmail.com', '478606', 'property_view', '2026-04-07 07:32:17', 1, 0, '2026-04-07 07:31:47', '2026-04-07 07:32:17'),
(64, '9717339995', 'rizwanalam.srm@gmail.com', '483104', 'property_view', '2026-04-20 08:31:33', 1, 0, '2026-04-20 08:31:10', '2026-04-20 08:31:33'),
(65, '8090461918', 'aamir.think4@gmail.com', '761365', 'property_view', '2026-05-05 04:56:18', 1, 0, '2026-05-05 04:55:58', '2026-05-05 04:56:18'),
(66, '9334309998', 'rizwanalam.srm@gmail.com', '455282', 'property_view', '2026-05-05 05:31:26', 1, 0, '2026-05-05 05:30:58', '2026-05-05 05:31:26'),
(67, '8092333212', 'rizwanalam.srm@gmail.com', '486623', 'property_view', '2026-05-17 17:37:08', 1, 0, '2026-05-17 17:36:39', '2026-05-17 17:37:08');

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
('tech.thinkadvertizing@gmail.com', '156201', '2026-04-07 07:04:55');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_gateway` varchar(255) NOT NULL,
  `status` enum('pending','success','failed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'user.view', 'web', '2025-12-16 06:45:20', '2025-12-16 06:45:20'),
(2, 'user.create', 'web', '2025-12-16 06:45:20', '2025-12-16 06:45:20'),
(3, 'user.edit', 'web', '2025-12-16 06:45:20', '2025-12-16 06:45:20'),
(4, 'user.delete', 'web', '2025-12-16 06:45:20', '2025-12-16 06:45:20'),
(5, 'order.view', 'web', '2025-12-16 06:45:20', '2025-12-16 06:45:20'),
(6, 'order.manage', 'web', '2025-12-16 06:45:20', '2025-12-16 06:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `property_limit` int(11) NOT NULL,
  `price` decimal(8,2) DEFAULT 0.00,
  `duration_days` int(11) DEFAULT NULL,
  `is_free` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `name`, `property_limit`, `price`, `duration_days`, `is_free`, `created_at`, `updated_at`) VALUES
(1, 'Free', 3, 0.00, NULL, 1, '2026-02-16 14:27:04', '2026-02-16 14:27:04'),
(2, 'Silver', 10, 499.00, 30, 0, '2026-02-16 14:27:04', '2026-02-26 04:20:14'),
(3, 'Gold', 25, 799.00, 30, 0, '2026-02-16 14:27:04', '2026-02-16 14:27:04'),
(4, 'Diamond', 50, 999.00, 30, 0, '2026-02-16 14:27:04', '2026-02-16 14:27:04'),
(5, 'Titanium', 100, 1499.00, 30, 0, '2026-02-24 13:55:21', '2026-02-24 13:55:21');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `product_service_id` bigint(20) UNSIGNED DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_comments`
--

CREATE TABLE `product_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `comment` text NOT NULL,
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

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `review` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_services`
--

CREATE TABLE `product_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `home_description` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `image_one` varchar(255) DEFAULT NULL,
  `image_two` varchar(255) DEFAULT NULL,
  `image_three` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_services`
--

INSERT INTO `product_services` (`id`, `title`, `slug`, `home_description`, `description`, `banner_image`, `image_one`, `image_two`, `image_three`, `status`, `created_at`, `updated_at`) VALUES
(11, 'Residential Rooftop Solar Panels', 'residential-rooftop-solar-panels', NULL, '<p>Our Residential Rooftop Solar Panels are thoughtfully designed to help homeowners significantly reduce electricity bills while achieving long-term energy independence. Using high-efficiency solar cells and advanced inverter technology, these systems capture and convert maximum sunlight into clean, renewable power throughout the day. Each installation is customized based on roof structure, power consumption, and sunlight availability to ensure optimal performance. With low maintenance requirements, durable construction, and long operational life, our residential solar solutions provide consistent savings, increased property value, and a positive environmental impact—making them ideal for modern, eco-conscious homes.</p>', NULL, 'product-services/1767784764_695e413ca410d.webp', 'product-services/1767784764_695e413ca66fe.webp', NULL, 1, '2026-01-07 11:19:24', '2026-01-07 11:47:56'),
(12, 'Commercial Solar Panel Systems', 'commercial-solar-panel-systems', NULL, '<p>Commercial Solar Panel Systems offer businesses a smart and sustainable solution to manage rising energy costs. Designed for offices, shopping complexes, schools, hospitals, warehouses, and factories, these systems deliver high output and reliable performance even under demanding usage conditions. Our commercial solutions are scalable, allowing businesses to expand their solar capacity as energy needs grow. With faster return on investment, reduced operational expenses, and compliance with renewable energy standards, these systems help organizations lower their carbon footprint while enhancing brand sustainability and energy security.</p>', NULL, 'product-services/1767785631_695e449fd7462.webp', 'product-services/1767785631_695e449fdc0e9.webp', NULL, 1, '2026-01-07 11:26:19', '2026-01-07 11:48:08'),
(13, 'Industrial Solar Power Solutions', 'industrial-solar-power-solutions', NULL, '<p>Our Industrial Solar Power Solutions are engineered to meet the high-capacity energy demands of large-scale industrial operations. Built with robust infrastructure and high-load tolerance, these systems ensure uninterrupted and efficient power generation for manufacturing plants, industrial units, and large production facilities. From system design and load analysis to installation and performance monitoring, we deliver end-to-end industrial solar solutions that reduce dependency on conventional grid power. By optimizing energy consumption and promoting sustainable operations, our industrial solar systems help industries achieve long-term cost savings, operational stability, and environmental compliance.</p>', NULL, 'product-services/1767785666_695e44c22bf71.webp', 'product-services/1767785666_695e44c22e036.webp', NULL, 1, '2026-01-07 11:34:26', '2026-01-07 11:48:22');

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` tinyint(4) DEFAULT NULL,
  `plan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by_type` varchar(20) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `seller_city` varchar(255) DEFAULT NULL,
  `seller_locality` varchar(255) DEFAULT NULL,
  `seller_sub_locality` varchar(255) DEFAULT NULL,
  `area_id` int(11) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `sub_title` varchar(255) DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `video` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `property_purpose` varchar(50) DEFAULT NULL,
  `property_status` tinyint(4) DEFAULT 1 COMMENT '0=Inactive, 1=Active, 2=Sold',
  `property_type` varchar(255) DEFAULT NULL,
  `furnishing_status` varchar(255) DEFAULT NULL,
  `facing` varchar(255) DEFAULT NULL,
  `ownership_type` varchar(55) DEFAULT NULL,
  `property_age` int(11) DEFAULT NULL COMMENT 'In years',
  `price` decimal(12,2) DEFAULT NULL,
  `price_type` varchar(255) DEFAULT NULL,
  `area_size` decimal(10,2) DEFAULT NULL,
  `area_unit` varchar(50) DEFAULT NULL,
  `kitchens` tinyint(10) DEFAULT NULL,
  `bedrooms` int(11) DEFAULT NULL,
  `bathrooms` int(11) DEFAULT NULL,
  `balconies` int(11) DEFAULT NULL,
  `floors` int(11) DEFAULT NULL,
  `availability` varchar(50) DEFAULT NULL,
  `seller_amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `parking` tinyint(4) DEFAULT 0 COMMENT '0=No, 1=Yes',
  `lift` tinyint(4) DEFAULT 0,
  `office_type` varchar(100) DEFAULT NULL,
  `commercial_parking` tinyint(4) DEFAULT NULL,
  `plot_type` varchar(100) DEFAULT NULL,
  `water_available` tinyint(4) DEFAULT NULL,
  `electricity_available` tinyint(4) DEFAULT NULL,
  `security_deposit` bigint(20) DEFAULT NULL,
  `furnishing` varchar(50) DEFAULT NULL,
  `available_for` varchar(50) DEFAULT NULL,
  `available_from` date DEFAULT NULL,
  `lease_duration` varchar(50) DEFAULT NULL,
  `agent_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `commission_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `is_featured` tinyint(4) DEFAULT 0 COMMENT '0=No, 1=Yes',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `user_id`, `plan_id`, `created_by_type`, `state_id`, `city_id`, `seller_city`, `seller_locality`, `seller_sub_locality`, `area_id`, `zip_code`, `title`, `sub_title`, `images`, `video`, `slug`, `address`, `property_purpose`, `property_status`, `property_type`, `furnishing_status`, `facing`, `ownership_type`, `property_age`, `price`, `price_type`, `area_size`, `area_unit`, `kitchens`, `bedrooms`, `bathrooms`, `balconies`, `floors`, `availability`, `seller_amenities`, `parking`, `lift`, `office_type`, `commercial_parking`, `plot_type`, `water_available`, `electricity_available`, `security_deposit`, `furnishing`, `available_for`, `available_from`, `lease_duration`, `agent_id`, `description`, `commission_amount`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 3, NULL, 'test', NULL, NULL, NULL, 'testslug', NULL, 'sell', 1, NULL, NULL, NULL, NULL, NULL, 2300000.00, 'negotiable', 300.00, 'Sqft', NULL, 2, 2, NULL, NULL, NULL, NULL, 0, NULL, NULL, 0, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '<p>this is good property</p>', 0.00, 0, 0, '2026-01-13 06:14:17', '2026-02-16 05:05:55'),
(2, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 3, NULL, 'uvgvg', NULL, '[]', NULL, 'gvgv', 'vdgvggvg', 'sell', 1, 'villa', NULL, 'north', 'leasehold', 99, 2300000.00, 'negotiable', 230.00, 'Sqft', NULL, 2, 2, 2, 1, NULL, NULL, 1, 1, NULL, 0, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0, 0, '2026-01-13 08:06:38', '2026-02-16 05:05:58'),
(3, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 4, NULL, 'Ready to Move 2 BHK Flat in Indore', NULL, '[\"1768473368_6968c31831b2b.jpg\",\"1768473368_6968c31838cc7.jpg\",\"1768473368_6968c31839974.jpg\",\"1768473368_6968c3183a94a.jpg\"]', NULL, 'Ready-to-Move-2-BHK-Flat-in-Indore', 'A-202 lohia nagar noida sector-63', 'sell', 1, 'apartment', NULL, 'east', 'freehold', 99, 2000000.00, 'fixed', 5000.00, 'Sqft', NULL, 3, 2, 2, 4, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>Ready to move property with clear ownership and all approvals in place.</p>', 0.00, 1, 0, '2026-01-14 01:51:44', '2026-02-25 10:11:43'),
(4, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 3, NULL, 'Modern Villa with Parking & Terrace', NULL, '[\"1768381679_69675cef305c8.jpg\",\"1768381679_69675cef34ad3.jpg\",\"1768398876_6967a01c56d38.jpg\"]', NULL, 'Modern-Villa-with-Parking -Terrace', 'noida', 'sell', 1, 'apartment', NULL, 'north', 'freehold', 100, 100000.00, 'fixed', 1000.00, 'Sqft', NULL, 2, 2, 2, 2, NULL, NULL, 1, 1, NULL, 0, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '<p>This beautifully designed property offers a perfect blend of comfort and modern living. Located in a prime area, it features spacious rooms, excellent ventilation, and high-quality fittings. The property is well connected to schools, hospitals, shopping centers, and public transport, making it an ideal choice for families as well as working professionals.</p>', 0.00, 1, 1, '2026-01-14 03:37:59', '2026-02-16 05:06:02'),
(5, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 3, NULL, 'Luxurious 2BHK in Noida', NULL, '[\"1768384657_696768916bc34.png\",\"1768384657_696768916fc37.jpg\",\"1768385266_69676af2ebd52.jpg\"]', NULL, 'luxurious-2BHK-in-noida', 'A-202 noida sector 63 201301', 'sell', 1, 'villa', NULL, 'east', 'leasehold', 100, 200000.00, 'negotiable', 2000.00, 'Sqft', NULL, 3, 3, 3, 2, NULL, NULL, 1, 1, NULL, 0, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '<p>Luxurious 2BHK apartment in Andheri West, Mumbai.&nbsp;<br>Spacious 3 bedrooms, 2 bathrooms, 1 balcony, fully furnished kitchen.&nbsp;<br>24/7 security, covered parking, gym and swimming pool access.&nbsp;<br>Located near schools, malls, and public transport.</p>', 0.00, 1, 1, '2026-01-14 04:27:37', '2026-02-16 05:06:04'),
(6, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 4, NULL, 'sadas', NULL, '[\"1768395761_696793f18d36b.jpg\",\"1768396901_69679865678b9.jpg\"]', NULL, 'sadas', 'dasdas asdasd', 'sell', 1, 'villa', NULL, 'east', 'freehold', NULL, 2323.00, NULL, 1000.00, 'Sqft', NULL, 2, 2, NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>asdas asdasd</p>', 0.00, 1, 1, '2026-01-14 07:32:41', '2026-02-16 05:06:08'),
(7, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 3, NULL, 'Spacious 2BHK with Balcony & Parking', NULL, '[\"1768397404_69679a5cb95fa.png\",\"1768397404_69679a5cbd5f3.jpg\",\"1768397404_69679a5cbe0f0.jpg\",\"1768397404_69679a5cbeb5a.jpg\"]', NULL, 'spacious-2BHK-with-balcony -parking', 'B-20 near park noida', 'sell', 1, 'apartment', NULL, 'west', 'freehold', 100, 400000.00, 'fixed', 200.00, 'Sqft', NULL, 2, 2, 2, 2, NULL, NULL, 1, 0, NULL, 0, NULL, 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '<p>This well-maintained property is available for rent and is suitable for families or professionals. It features spacious rooms, natural lighting, and a peaceful neighborhood. Nearby facilities include markets, schools, hospitals, and public transport.</p>', 0.00, 1, 1, '2026-01-14 08:00:04', '2026-02-16 05:06:10'),
(8, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 3, NULL, 'Corner Plot with Park Facing', NULL, '[\"1768463166_69689b3e03fff.webp\",\"1768463166_69689b3e07409.jpg\",\"1768463166_69689b3e07d53.jpg\",\"1768463166_69689b3e086b0.jpg\"]', NULL, 'Corner-Plot-with-Park-Facing', 'B-50 ARV Park Noida Sector-59', 'sell', 1, 'plot', NULL, 'east', 'leasehold', 99, 50000.00, 'fixed', 2000.00, 'Sqft', 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'residential', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, '<p>This residential plot is located in a fast-developing area with excellent connectivity to main roads and highways.</p>', 0.00, 1, 1, '2026-01-15 02:16:06', '2026-02-16 05:06:11'),
(9, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 5, NULL, '4 BHK Villa with Private Garden in Noida', NULL, '[\"1768467703_6968acf750961.jpg\",\"1768467703_6968acf753558.jpg\",\"1768467703_6968acf754146.jpg\",\"1768468210_6968aef20524b.jpg\"]', NULL, '4-BHK-Villa-with-Private-Garden-in-Noida', 'D-45 Lohia road Noida sector-64', 'rent', 1, 'apartment', NULL, 'east', 'leasehold', 99, 900000.00, 'negotiable', 2000.00, 'Sqft', 4, 3, 3, 3, 3, NULL, NULL, 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>The apartment comes with dedicated parking, lift facility, and 24x7 water and electricity supply.&nbsp;<br>It is close to schools, hospitals, shopping malls, and public transport, making it an ideal choice for families.</p>', 0.00, 1, 1, '2026-01-15 03:31:43', '2026-02-16 05:06:13'),
(10, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 3, NULL, 'Office Space for Rent in Cyber City', NULL, '[\"1768468449_6968afe1e6a1f.jpg\",\"1768468449_6968afe1eafe0.jpg\",\"1768468449_6968afe1ec6e0.jpg\",\"1768468449_6968afe1ed231.jpg\",\"1768468542_6968b03eab811.jpg\"]', NULL, 'Office-pace-for-Rent-in-Cyber-City', 'E-301 ARV Noida Sector-59', 'rent', 1, 'commercial', NULL, 'south', 'leasehold', 100, 10000.00, 'fixed', 1500.00, 'Sqft', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'office', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>The apartment comes with dedicated parking, lift facility, and 24x7 water and electricity supply.&nbsp;<br>It is close to schools, hospitals, shopping malls, and public transport, making it an ideal choice for families.</p>', 0.00, 1, 1, '2026-01-15 03:44:09', '2026-02-16 05:06:15'),
(11, 1, NULL, NULL, 2, 3, NULL, NULL, NULL, 1, NULL, 'Ready to Move 2 BHK Flat', NULL, '[\"1768555368_696a036818fca.jpg\",\"1768555517_696a03fda3926.jpg\",\"1768555517_696a03fda7b67.jpg\",\"1768555517_696a03fda856b.jpg\"]', NULL, 'Ready-to-Move-2-BHK-Flat-in-rajasthan', 'G-155 New Ashok Nagar', 'sell', 1, 'villa', NULL, 'east', 'leasehold', 99, 6000000.00, 'negotiable', 4000.00, 'Sqft', 2, 5, 3, 5, 4, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'Fully Furnished', 'All', NULL, NULL, NULL, '<p>The apartment comes with dedicated parking, lift facility, and 24x7 water and electricity supply.&nbsp;<br>It is close to schools, hospitals, shopping malls, and public transport, making it an ideal choice for families.</p>', 0.00, 1, 1, '2026-01-15 04:43:32', '2026-02-16 05:06:18'),
(12, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 6, NULL, 'Modern 3 BHK Apartment in Prime Location', NULL, '[\"1768814808_696df8d8c15c8.jpg\",\"1768814808_696df8d8c506d.jpg\",\"1768814808_696df8d8c5e3d.jpg\",\"1768814808_696df8d8c66b7.jpg\"]', NULL, 'Modern-3-BHK-Apartment-in-Prime-Location', 'Noida Sector 142 Metro Station, Advant Navis Business Park', 'sell', 1, 'apartment', NULL, 'east', 'leasehold', 99, 800000.00, 'fixed', 2500.00, 'Sqft', 6, 3, 3, 3, 2, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>Yeh spacious aur well-designed 3 BHK apartment ek prime residential area me located hai. Property me natural sunlight, proper ventilation aur peaceful environment milta hai. Society me parking, security, lift aur power backup jaise essential amenities available hain. Schools, hospitals, market aur public transport easily accessible hain, jo is property ko family living ke liye perfect banata hai.</p>', 0.00, 1, 1, '2026-01-19 03:56:48', '2026-02-16 05:06:20'),
(13, 1, NULL, NULL, 4, 4, NULL, NULL, NULL, 8, NULL, 'Residential Plot Situated at Gurugram', NULL, '[\"1769509518_6978928e0d65b.jpg\",\"1769509519_6978928f3e212.jpg\",\"1769509519_6978928f3e9b2.jpg\",\"1769509519_6978928f3fe0d.jpg\"]', NULL, 'Residential-Plot-Situated-at-Gurugram', 'hariyan gururgram', 'sell', 1, 'villa', NULL, 'east', 'leasehold', 99, 700000.00, 'fixed', 2000.00, 'Sqft', NULL, 2, 2, 2, 2, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>Freehold Independent Residential Villa Located in Gurugram, Haryana</p>', 0.00, 1, 0, '2026-01-27 04:55:19', '2026-02-25 10:20:37'),
(16, 34, NULL, 'seller', NULL, NULL, 'Noida', 'Sector 62', 'near by indian oil petrol pump', NULL, NULL, 'Affordable 1 BHK Flat for Sale in Virar West', NULL, '\"[\\\"1771225376_6992c120de292.jpg\\\",\\\"1771225377_6992c121e38dd.jpg\\\",\\\"1771225377_6992c121e4107.jpg\\\",\\\"1771225377_6992c121e4a6d.jpg\\\",\\\"1771225377_6992c121e54e9.jpg\\\"]\"', NULL, 'affordable-1-bhk-flat-for-sale-virar-west', 'GF-1 A-202, Block-A, Sector 63, Noida, UP, Pin- 201301', 'Sell', 1, 'villa', NULL, NULL, 'Freehold', 100, 2000000.00, 'Fixed', 2000.00, 'Sqft', 3, 2, 3, 3, 4, 'ready to move', '\"[\\\"Lift\\\",\\\"Parking\\\",\\\"Power Backup\\\",\\\"Security\\\",\\\"Garden\\\",\\\"Swimming Pool\\\"]\"', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>Freehold Independent Residential Villa Located in Gurugram, Haryana</p>', 0.00, 0, 2, '2026-02-09 05:00:38', '2026-02-25 10:26:28'),
(17, 34, NULL, 'seller', NULL, NULL, 'Noida', 'Sector 62', 'Electronic City', NULL, NULL, 'Commercial Office Space for Rent in Noida Sector 62', NULL, '[\"1770638548_6989ccd4e5b08.jpg\",\"1770638548_6989ccd4ea07f.jpg\",\"1770638548_6989ccd4eaa65.jpg\",\"1770638548_6989ccd4eb51b.jpg\"]', NULL, 'commercial-office-space-for-rent-noida-sector-62', 'Office No. 1203, Tower B, Electronic City, Sector 62, Noida, UP – 201309', 'Rent', 1, 'commercial', NULL, NULL, 'Freehold', 100, 2000000.00, 'Negotiable', 1500.00, 'Sqft', 4, 4, 2, 2, 2, 'ready to move', '[\"Lift\",\"Gym\",\"Parking\",\"Power Backup\",\"Security\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>Freehold Independent Residential Villa Located in Gurugram, Haryana</p>', 0.00, 0, 1, '2026-02-09 06:32:28', '2026-04-09 11:11:19'),
(18, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 4, NULL, 'Spacious 3BHK Apartment for Rent in Sector 65 Noida', NULL, '[\"1770891220_698da7d465200.jpg\",\"1770891221_698da7d55c66f.jpg\",\"1770891221_698da7d55cdf4.jpg\",\"1770891221_698da7d55d6a4.jpg\",\"1770891221_698da7d55df40.jpg\"]', NULL, 'spacious-3bhk-apartment-for-rent-in-sector-65-noida', 'C-24, Sector 65, Noida, Gautam Buddha Nagar, Uttar Pradesh – 201301', 'rent', 1, 'apartment', NULL, 'east', 'freehold', 99, 25000.00, 'fixed', 2000.00, 'Sqft', 3, 3, 4, 3, 4, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'family', '2026-02-20', NULL, NULL, '<p data-start=\"192\" data-end=\"418\">Spacious and well-ventilated 3BHK apartment available for rent in the prime location of Sector 65, Noida. The property is situated in a well-maintained residential society with 24x7 security, power backup, and lift facility.</p><p data-start=\"420\" data-end=\"602\">The apartment features 3 bedrooms, 2 bathrooms, a modular kitchen, and a balcony with open view. The property receives ample natural light and offers a peaceful living environment.</p><p data-start=\"604\" data-end=\"759\">Located close to schools, hospitals, markets, and public transport, this home ensures excellent connectivity to NH-24 and major commercial hubs of Noida.</p>', 0.00, 1, 0, '2026-02-12 04:43:41', '2026-02-25 09:29:17'),
(19, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 6, NULL, '2 BHK Furnished Apartment for Rent in Andheri West', NULL, '[\"1770893463_698db0973d932.jpg\",\"1770893463_698db09741c76.jpg\",\"1770893463_698db09742e55.jpg\",\"1770893463_698db09743b9b.jpg\"]', NULL, '2-bhk-furnished-apartment-for-rent-in-andheri-west', 'Address Line 1: Office No. 804, Tower B, One BKC\r\nLocality: Bandra East\r\nCity: Mumbai\r\nState: Maharashtra\r\nPincode: 400051\r\nCountry: India', 'rent', 1, 'villa', NULL, 'east', 'freehold', 99, 100000.00, 'fixed', 1500.00, 'Sqft', 2, 4, 4, 2, 2, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'furnished', 'family', '2026-02-25', NULL, NULL, '<p>Spacious 3 BHK apartment available for rent in Andheri West. The apartment is fully furnished with modern interiors, modular kitchen, air conditioning, and branded fittings. It offers 2 bathrooms, a large living room, and a balcony with city views. Amenities include 24/7 security, power backup, and reserved parking. Located near Infinity Mall, schools, and public transport, making it ideal for families.</p>', 0.00, 1, 0, '2026-02-12 05:21:03', '2026-02-25 10:21:31'),
(20, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 3, NULL, '3 BHK Furnished Apartment for Rent in Noida', NULL, '[\"1770898762_698dc54ac079b.jpg\",\"1770898763_698dc54bcc298.jpg\",\"1770898763_698dc54bcceae.jpg\",\"1770898763_698dc54bcd8eb.jpg\",\"1770898763_698dc54bce3de.jpg\",\"1770898763_698dc54bcef70.jpg\"]', NULL, '3-bhk-furnished-apartment-for-rent-in-noida', 'New Link Road, Andheri West, Noida – 400058', 'rent', 1, 'apartment', NULL, 'east', 'freehold', 99, 45000.00, 'fixed', 2000.00, 'Sqft', 2, 3, 4, 2, 4, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'furnished', 'family', '2026-03-01', NULL, NULL, '<p>Well-known CBSE-affiliated school offering quality education from primary to senior secondary level. Located within 15 minutes drive, making it convenient for families with school-going children.</p><p data-start=\"523\" data-end=\"707\">Multi-speciality hospital equipped with advanced medical facilities and 24/7 emergency services. Easily accessible from the property within a short driving distance.</p>', 0.00, 1, 0, '2026-02-12 06:49:23', '2026-02-25 09:28:04'),
(21, 1, NULL, NULL, 3, 2, NULL, NULL, NULL, 5, NULL, '3 BHK Furnished Apartment for Rent in Andheri East', NULL, '[\"1770899523_698dc84337585.jpg\",\"1770899523_698dc843380f4.jpg\",\"1770899523_698dc84338b46.jpg\",\"1770899523_698dc8433968a.jpg\",\"1770899523_698dc8433a15c.jpg\"]', NULL, '3-bhk-furnished-apartment-for-rent-in-andheri-east', 'New Link Road, Andheri West, Delhi, Delhi 400053', 'sell', 1, 'apartment', NULL, 'east', 'freehold', 99, 5500000.00, 'fixed', 2500.00, 'Sqft', 2, 5, 4, 2, 4, NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'furnished', NULL, NULL, NULL, NULL, '<p>Well-known CBSE-affiliated school offering quality education from primary to senior secondary level. Located within 15 minutes drive, making it convenient for families with school-going children.</p><p>Well-known CBSE-affiliated school offering quality education from primary to senior secondary level. Located within 15 minutes drive, making it convenient for families with school-going children.</p>', 0.00, 1, 0, '2026-02-12 07:02:03', '2026-02-25 09:28:27'),
(35, 18, 2, 'seller', NULL, NULL, 'Noida', 'Gaur City 25', 'near by indian oil petrol pump', NULL, NULL, '3BHK Luxury Apartment in Dwarka', NULL, '[\"1771842142_699c2a5eb412b.jpg\",\"1771842142_699c2a5eb7b9b.jpg\",\"1771842142_699c2a5eb8a8f.jpg\",\"1771842142_699c2a5eb98ef.jpg\"]', NULL, '3bhk-luxury-apartment-in-dwarka', 'Near City Center Mall, Noida Extension', 'Sell', 1, 'apartment', NULL, NULL, 'Freehold', 99, 4500000.00, 'Fixed', 2000.00, 'Sqft', NULL, 2, 3, 1, 2, 'ready to move', '[\"Lift\",\"Gym\",\"Parking\",\"Power Backup\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'This is a spacious 3BHK luxury apartment located in Sector 21, Dwarka.\r\nThe property includes 3 bedrooms, 2 bathrooms, modular kitchen, and a balcony.\r\nIt is close to metro station, schools, and shopping malls.\r\n24/7 security and power backup available.\r\nThis is a spacious 3BHK luxury apartment located in Sector 21, Dwarka.\r\nThe property includes 3 bedrooms, 2 bathrooms, modular kitchen, and a balcony.\r\nIt is close to metro station, schools, and shopping malls.\r\n24/7 security and power backup available.', 0.00, 0, 0, '2026-02-23 10:22:22', '2026-02-23 10:22:22'),
(36, 18, 2, 'seller', NULL, NULL, 'Noida', 'Gaur City 25', 'Electronic City', NULL, NULL, '3BHK Luxury Apartment in Noida', NULL, '[\"1771844918_699c3536c3496.jpg\",\"1771844918_699c3536c5b55.jpg\",\"1771844918_699c3536c6756.jpg\",\"1771844918_699c3536c6da2.jpg\",\"1771844918_699c3536c72b2.jpg\"]', NULL, '3bhk-luxury-apartment-in-noida', 'Vaishali Nagar, Jaipur, Rajasthan', 'Sell', 1, 'apartment', NULL, NULL, 'Freehold', 99, 5000000.00, 'Fixed', NULL, NULL, NULL, 1, 2, 1, 2, 'ready to move', '[\"Lift\",\"Gym\",\"Parking\",\"Power Backup\",\"Security\",\"Garden\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'This is a spacious 3BHK luxury apartment located in Sector 21, Dwarka.\r\nThe property includes 3 bedrooms, 2 bathrooms, modular kitchen, and a balcony.\r\nIt is close to metro station, schools, and shopping malls.\r\n24/7 security and power backup available.', 12500.00, 0, 0, '2026-02-23 11:08:38', '2026-02-23 11:08:38'),
(37, 18, 2, 'seller', NULL, NULL, 'Delhi', 'Rajiv chowk', 'near by indian oil petrol pump', NULL, NULL, 'Commercial Office Space in Connaught Place Delhi', NULL, '[\"1771927575_699d7817018f3.jpg\",\"1771927575_699d781704932.jpg\",\"1771927575_699d78170556f.jpg\",\"1771927575_699d78170813d.jpg\"]', NULL, 'commercial-office-space-connaught-place-delhi', '2nd Floor, ABC Tower, Connaught Place, New Delhi, Delhi 110001', 'Sell', 1, 'apartment', NULL, NULL, 'Freehold', 100, 5500000.00, 'Fixed', 3000.00, 'Sqft', NULL, 1, 2, 2, 2, 'ready to move', '[\"Gym\",\"Parking\",\"Power Backup\",\"Security\",\"Garden\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Connaught Place ke prime business hub mein yeh fully furnished office space available hai. Approx 1500 sq. ft. area ke saath cabins, conference room, reception area aur pantry included hai. High-speed internet connectivity, 24/7 security aur power backup facility di gayi hai. Metro station aur major corporate offices ke bilkul paas — startups aur established businesses dono ke liye ideal.', 13750.00, 0, 1, '2026-02-24 10:06:15', '2026-02-25 08:17:00'),
(38, 18, 2, 'seller', NULL, NULL, 'Mumbai', 'Sunshine Residency, Andheri West, Mumbai', 'Flat No. 1203, Sunshine Residency', NULL, NULL, '2 bhk luxury apartment andheri East', NULL, '[\"1771927831_699d79174f969.jpg\",\"1771927831_699d791751eb0.jpg\",\"1771927831_699d7917523d3.jpg\",\"1771927831_699d791752c24.jpg\"]', NULL, '2-bhk-luxury-apartment-andheri-east', 'Flat No. 1203, Sunshine Residency, Andheri West, Mumbai, Maharashtra 400058', 'Sell', 1, 'villa', NULL, NULL, 'Freehold', 99, 9900000.00, 'Fixed', 5000.00, 'Sqft', NULL, 1, 2, 2, 2, 'ready to move', '[\"Gym\",\"Parking\",\"Power Backup\",\"Security\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Yeh spacious 3 BHK luxury apartment Andheri West ke prime location mein situated hai. Property mein 3 bedrooms, 3 bathrooms, modular kitchen aur balcony with city view available hai. Society mein 24/7 security, lift, power backup, gym aur covered parking facility di gayi hai. Metro station, schools, malls aur hospitals walking distance par hain. Family ke liye perfect ready-to-move option.', 24750.00, 0, 1, '2026-02-24 10:10:31', '2026-02-25 08:16:38'),
(40, 37, 1, 'seller', NULL, NULL, 'Noida', 'Mamura', 'Apartment #12, Jasmine Block, Bahria Town', NULL, NULL, 'Luxury 3BHK Apartment for Sale in Bahria Town Lahore – Prime Location', NULL, '[\"1772001796_699e9a049319c.jpg\",\"1772001796_699e9a0499221.jpg\",\"1772001796_699e9a049b45a.jpg\",\"1772001796_699e9a049be35.jpg\"]', NULL, 'luxury-3bhk-apartment-for-sale-bahria-town-lahore', 'Apartment #12, Jasmine Block, Bahria Town, Lahore, India', 'Sell', 1, 'apartment', NULL, NULL, 'Freehold', 100, 9500000.00, 'Fixed', 2500.00, 'Sqft', NULL, 1, 2, 2, 2, 'ready to move', '[\"Lift\",\"Gym\",\"Parking\",\"Power Backup\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Beautifully designed 3-bedroom apartment available for sale in Bahria Town Lahore. The apartment features spacious bedrooms with attached bathrooms, a modern kitchen, a comfortable TV lounge, and a balcony with open view. Located in a secure gated community with 24/7 security, electricity backup, and nearby parks, schools, and commercial areas.', 23750.00, 0, 1, '2026-02-25 06:43:16', '2026-02-25 08:16:45'),
(42, 37, 1, 'seller', NULL, NULL, 'Noida', 'Mamura', 'Apartment #12, Jasmine Block, India', NULL, NULL, 'Luxury 3BHK Apartment for Sale in Prime Location', NULL, '\"[\\\"1772008218_699eb31a11403.jpg\\\",\\\"1772008218_699eb31a13d25.png\\\",\\\"1772008218_699eb31a15730.jpg\\\",\\\"1772008218_699eb31a1654b.jpg\\\",\\\"1772008451_699eb4035d3a6.jpg\\\",\\\"1772008451_699eb40360f34.jpg\\\",\\\"1772008451_699eb40362661.jpg\\\",\\\"1772008451_699eb40362fc8.jpg\\\"]\"', NULL, 'luxury-3bhk-apartment-for-sale-prime-location', 'Flat No. 402, Green Residency, Sector 62, Noida, Uttar Pradesh, India – 201309', 'Sell', 1, 'apartment', NULL, NULL, 'Freehold', 100, 6500000.00, 'Fixed', 4400.00, 'Sqft', NULL, 2, 3, 1, 2, 'ready to move', '\"[\\\"Lift\\\",\\\"Gym\\\",\\\"Parking\\\",\\\"Power Backup\\\"]\"', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'This spacious 3BHK apartment offers modern interiors, ample natural light, and premium fittings. The property includes a modular kitchen, attached balconies, covered parking, 24/7 security, and power backup. Located in a well-connected area with easy access to schools, hospitals, shopping centers, and public transport, this home is perfect for families looking for comfort and convenience.', 16250.00, 0, 0, '2026-02-25 08:30:18', '2026-02-25 09:29:50'),
(43, 37, 1, 'seller', NULL, NULL, 'Patna', 'Boring Road', 'Apartment #12, patna', NULL, NULL, 'Brand New Luxury Villa for Sale – Prime Location', NULL, '\"[\\\"1772009080_699eb678105c9.jpg\\\",\\\"1772009080_699eb678117fb.jpg\\\",\\\"1772009080_699eb6781207a.jpg\\\",\\\"1772009158_699eb6c6b7367.jpg\\\",\\\"1772009158_699eb6c6bbf67.jpg\\\",\\\"1772009158_699eb6c6bcc82.jpg\\\"]\"', NULL, 'brand-new-luxury-villa-for-sale-prime-location', 'Apartment #12, boring road patna', 'Sell', 1, 'villa', NULL, NULL, 'Freehold', 100, 800000.00, 'Fixed', 2000.00, 'Sqft', NULL, 3, 3, 3, 4, 'ready to move', '\"[\\\"Lift\\\",\\\"Gym\\\",\\\"Parking\\\",\\\"Power Backup\\\",\\\"Security\\\",\\\"Garden\\\"]\"', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Brand new modern villa available for sale in a peaceful and secure neighborhood. This beautifully designed villa offers spacious bedrooms with attached bathrooms, a stylish modern kitchen, wide TV lounge, and elegant interior finishing.', 20000.00, 0, 0, '2026-02-25 08:44:40', '2026-02-25 10:24:04'),
(44, 37, 2, 'seller', NULL, NULL, 'Patna', 'Boring Road', 'Apartment #12, Boring Block, Bahria Town', NULL, NULL, 'Luxury 3BHK Apartment for Sale', NULL, '[\"1772009622_699eb89678e94.webp\",\"1772009622_699eb8967ac15.jpg\",\"1772009622_699eb8967afbd.jpg\",\"1772009622_699eb8967bbfe.jpg\"]', NULL, 'luxury-3bhk-apartment-for-sale', 'Flat No. 402, Green Residency, Sector 62, Noida, Uttar Pradesh, India – 201309', 'Sell', 1, 'villa', NULL, NULL, 'Freehold', 100, 800000.00, 'Fixed', 2000.00, 'Sqft', NULL, 3, 3, 1, 4, 'ready to move', '[\"Lift\",\"Gym\",\"Parking\",\"Power Backup\",\"Security\",\"Garden\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'This spacious 3BHK apartment offers modern interiors, ample natural light, and premium fittings. The property includes a modular kitchen, attached balconies, covered parking, 24/7 security, and power backup. Located in a well-connected area with easy access to schools, hospitals, shopping centers, and public transport, this home is perfect for families looking for comfort and convenience.', 2000.00, 0, 1, '2026-02-25 08:53:42', '2026-02-25 08:54:06'),
(45, 37, 2, 'seller', NULL, NULL, 'Patna', 'Boring Road Patna Bihar', 'Apartment #12, Boring Road Patna Bihar', NULL, NULL, 'Brand New Luxury Villa for Sale', NULL, '\"[\\\"1772010564_699ebc444eb0d.jpg\\\",\\\"1772010564_699ebc4451e92.jpg\\\",\\\"1772010564_699ebc445359a.jpg\\\",\\\"1772010564_699ebc4453c1f.jpg\\\",\\\"1772010589_699ebc5ddfdd7.webp\\\"]\"', NULL, 'brand-new-luxury-villa-for-sale', 'Apartment #12, Boring Road Patna Bihar 110044', 'Sell', 1, 'villa', NULL, NULL, 'Freehold', 60, 9000000.00, 'Fixed', 3000.00, 'Sqft', NULL, 3, 3, 1, 3, 'ready to move', '\"[\\\"Lift\\\",\\\"Gym\\\",\\\"Parking\\\",\\\"Power Backup\\\",\\\"Security\\\",\\\"Garden\\\"]\"', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Brand new modern villa available for sale in a peaceful and secure neighborhood. This beautifully designed villa offers spacious bedrooms with attached bathrooms, a stylish modern kitchen, wide TV lounge, and elegant interior finishing.\r\n\r\nThe villa is ideal for families looking for comfort, privacy, and a premium lifestyle. Located near parks, schools, mosques, and commercial areas with easy access to main roads.', 22500.00, 0, 0, '2026-02-25 09:09:24', '2026-02-25 10:25:14'),
(46, 37, 3, 'seller', 8, 5, 'Delhi', 'H312 abu fajal shaheen bagh', 'shaheen bagh', 9, NULL, 'Modern 2 Bedroom Apartment for Sale', NULL, '[\"1772011018_699ebe0a8762f.jpg\",\"1772011018_699ebe0a89bf1.jpg\",\"1772011018_699ebe0a8aafb.jpg\",\"1772011018_699ebe0a8d1de.jpg\",\"1772011018_699ebe0a8e5ec.jpg\"]', NULL, 'modern-2-bedroom-apartment-for-sale', '40 futta road shaheen bagh 110034', 'sell', 1, 'apartment', NULL, 'west', 'freehold', 70, 9500000.00, NULL, 1000.00, 'Sqft', 1, 3, 2, 2, 3, 'ready to move', '[\"Lift\",\"Gym\",\"Parking\",\"Power Backup\",\"Security\",\"Garden\",\"Club House\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '<p>Beautiful and well-maintained apartment available for sale in a secure and peaceful residential area. The apartment features spacious bedrooms with attached bathrooms, a modern kitchen, comfortable TV lounge, and balcony with open view. The building offers 24/7 security, lift facility, electricity backup, and dedicated parking. Ideal for small families or investment purpose.</p>', 23750.00, 0, 1, '2026-02-25 09:16:58', '2026-03-05 06:32:09'),
(47, 37, 3, 'seller', NULL, NULL, 'Patna', 'H32 Boring Road Patna Bihar 800001', 'H32 Boring Road Patna Bihar 800001', NULL, NULL, 'Commercial Office / Shop Space', NULL, '[\"1772704616_69a953682dea2.webp\"]', NULL, 'commercial-office-shop', 'H32 Boring Road Patna Bihar 800001', 'Sell', 1, 'commercial', NULL, NULL, 'Freehold', 70, 220000.00, 'Fixed', 1200.00, 'Sqft', NULL, 3, 3, 1, 2, 'ready to move', '\"[\\\"Lift\\\",\\\"Gym\\\",\\\"Parking\\\",\\\"Power Backup\\\",\\\"Security\\\",\\\"Garden\\\"]\"', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'This premium commercial property offers a perfect opportunity for investors and business owners looking to establish or expand their presence in a prime location. The property is surrounded by banks, restaurants, and corporate offices, ensuring strong visibility and business growth potential.\r\n\r\n📍 Property Highlights:\r\n- Located in a high-footfall commercial zone\r\n- Excellent road connectivity\r\n- Spacious & well-ventilated layout\r\n- Modern infrastructure with lift & power backup\r\n- Ample parking space\r\n- Suitable for offices, retail shops, clinics, coaching centers & startups', 550.00, 0, 1, '2026-03-02 09:23:02', '2026-03-07 09:16:09'),
(48, 37, 3, 'seller', NULL, NULL, 'Boring Road Patna Bihar', 'Boring Road Patna Bihar', 'E-15 gali number 5 near by Indian petrol pump Boring Road Patna Bihar', NULL, NULL, 'Commercial Space – Boring Road', NULL, '[\"1772691875_69a921a389baf.jpg\"]', NULL, 'Commercial-Space-boring-road', 'E-15 gali number 5 near by Indian petrol pump Boring Road Patna Bihar 800001', 'Sell', 1, 'commercial', NULL, NULL, 'Freehold', 60, 900000.00, 'Fixed', 2500.00, 'Sqft', NULL, 3, 3, 2, 2, 'ready to move', '\"[\\\"Lift\\\",\\\"Gym\\\",\\\"Parking\\\",\\\"Power Backup\\\",\\\"Security\\\",\\\"Garden\\\",\\\"Club House\\\"]\"', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Patna is one of the fastest-growing business hubs in Bihar, offering excellent opportunities for investors and business owners. From retail shops to office spaces, the city has several prime locations ideal for commercial investment.', 2250.00, 0, 1, '2026-03-05 06:24:35', '2026-03-07 09:11:36'),
(49, NULL, NULL, NULL, 8, 5, NULL, NULL, NULL, 18, NULL, 'Patna Trade Center', NULL, '[\"1773215329_69b11e611d871.jpg\"]', NULL, 'patna-trade-center', 'Budh Vihar, Exhibition Road, Fraser Road, Patna-800001, Bihar.', 'sell', 1, 'commercial', NULL, 'east', 'freehold', 70, 800000.00, 'fixed', 800.00, 'Sqft', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'shop', 1, NULL, NULL, NULL, NULL, 'furnished', NULL, NULL, NULL, NULL, '<p><span style=\"background-color:rgb(255,255,255);color:rgb(71,71,71);font-family:&quot;Google Sans&quot;, Arial, sans-serif;font-size:16px;\"><span style=\"-webkit-text-stroke-width:0px;font-style:normal;font-variant-caps:normal;font-variant-ligatures:normal;font-weight:400;letter-spacing:normal;orphans:2;text-align:start;text-decoration-color:initial;text-decoration-style:initial;text-decoration-thickness:initial;text-indent:0px;text-transform:none;white-space:normal;widows:2;word-spacing:0px;\" data-huuid=\"15857468865511034878\">A trade center is </span><mark class=\"QVRyCf\" style=\"animation:0.75s cubic-bezier(0.05, 0.7, 0.1, 1) 0.25s 1 normal forwards running highlight-animation;background-color:rgba(0, 0, 0, 0);border-radius:4px;color:rgb(4, 12, 40);font-weight:500;padding:0px 2px;\"><span style=\"-webkit-text-stroke-width:0px;font-style:normal;font-variant-caps:normal;font-variant-ligatures:normal;font-weight:400;letter-spacing:normal;orphans:2;text-align:start;text-decoration-color:initial;text-decoration-style:initial;text-decoration-thickness:initial;text-indent:0px;text-transform:none;white-space:normal;widows:2;word-spacing:0px;\" data-huuid=\"15857468865511034878\">a central hub for commercial activity, facilitating the exchange of goods, services, and ideas</span></mark><span style=\"-webkit-text-stroke-width:0px;font-style:normal;font-variant-caps:normal;font-variant-ligatures:normal;font-weight:400;letter-spacing:normal;orphans:2;text-align:start;text-decoration-color:initial;text-decoration-style:initial;text-decoration-thickness:initial;text-indent:0px;text-transform:none;white-space:normal;widows:2;word-spacing:0px;\" data-huuid=\"15857468865511034878\">, ranging from local markets and commercial districts to large complexes like the World Trade Center (WTC) network that host global commerce services under one roof. </span><span style=\"-webkit-text-stroke-width:0px;font-style:normal;font-variant-caps:normal;font-variant-ligatures:normal;font-weight:400;letter-spacing:normal;orphans:2;text-align:start;text-decoration-color:initial;text-decoration-style:initial;text-decoration-thickness:initial;text-indent:0px;text-transform:none;white-space:normal;widows:2;word-spacing:0px;\" data-huuid=\"15857468865511031235\">These centers can be physical places like convention centers for trade shows, financial districts for transactions, or even digital platforms, all designed to boost national and international trade.</span></span></p>', 0.00, 1, 1, '2026-03-05 07:01:52', '2026-03-11 07:48:49'),
(50, 37, 3, 'seller', NULL, NULL, 'churu', 'poonia colony', 'poonia colony', NULL, NULL, 'churu trade center', NULL, '[\"1772858070_69abaad6ee301.jpg\",\"1772858070_69abaad6edb30.jpg\",\"1772858070_69abaad6e9b89.jpg\"]', NULL, 'churu-trade-center', 'poonia colony, churu', 'Sell', 1, 'apartment', NULL, NULL, 'Freehold', 99, 4000000.00, 'Negotiable', 400.00, 'Sqft', NULL, 3, 3, 2, 1, 'ready to move', '\"[\\\"Lift\\\",\\\"Gym\\\",\\\"Parking\\\",\\\"Power Backup\\\",\\\"Security\\\",\\\"Garden\\\"]\"', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '3BHK apprtment fully furnished', 10000.00, 0, 1, '2026-03-07 04:34:30', '2026-04-08 06:48:18'),
(51, 37, 4, 'seller', NULL, NULL, 'Greater Noida 108', 'Sector 108 Greater Noida', 'Sector 108 Greater Noida', NULL, NULL, 'Omaxe Palm Villa', NULL, '[\"1775296604_69d0e05c13e02.jpg\",\"1775296636_69d0e07c25bf0.jpg\",\"1775296636_69d0e07c294f0.jpg\",\"1775296636_69d0e07c2a3fc.jpg\",\"1775296636_69d0e07c2a955.jpg\",\"1775296636_69d0e07c2af09.jpg\",\"1775296636_69d0e07c2b48a.jpg\",\"1775296636_69d0e07c2ba4e.jpg\"]', NULL, 'omaxe-palm-villa', 'Sector 108 Greater Noida', 'Sell', 1, 'villa', NULL, NULL, 'Freehold', 80, 160000.00, 'Fixed', 1742.00, 'Sqft', NULL, 3, 3, 1, 3, 'ready to move', '\"[\\\"Lift\\\",\\\"Gym\\\",\\\"Parking\\\",\\\"Power Backup\\\",\\\"Security\\\",\\\"Garden\\\",\\\"Club House\\\",\\\"Swimming Pool\\\",\\\"Play Area\\\"]\"', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'maxe Palm Villas is a residential project located at Sector MU of Greater Noida.These villas stroke your sensations to mollycoddle you to the undreamt desires. Charming and heartening through every corner of the home, these luxury villas in Greater Noida add to the feasibility, user friendly and sumptuous quotient.', 400.00, 0, 1, '2026-04-04 09:56:44', '2026-04-07 09:43:47'),
(52, 39, 1, 'seller', NULL, NULL, 'Patna', 'Danapur', NULL, NULL, NULL, 'Test', NULL, '[\"1775642919_69d62927206ca.webp\"]', NULL, 'test', 'Patna', 'Sell', 1, 'apartment', NULL, NULL, 'Freehold', 50, 50000.00, 'Fixed', 20.00, 'Sqft', NULL, 3, 2, 2, 2, 'ready to move', '[\"Lift\"]', 0, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'hello', 125.00, 0, 1, '2026-04-08 10:08:39', '2026-04-09 11:35:28');

-- --------------------------------------------------------

--
-- Table structure for table `property_images`
--

CREATE TABLE `property_images` (
  `id` int(11) UNSIGNED NOT NULL,
  `property_id` int(11) NOT NULL,
  `image` longtext NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_images`
--

INSERT INTO `property_images` (`id`, `property_id`, `image`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 8, 'property-images/ohCWQ7bJDkWxfy7lkqBd5tYGtfEQj6cZonlkWxh8.jpg', 1, 1, '2026-01-16 04:56:24', '2026-01-19 00:59:04'),
(2, 12, 'property-images/cSZYVKaVK4YtyWZbdg3fnfUU4tamobqPQSkItrIZ.jpg', 0, 0, '2026-01-16 04:56:24', '2026-02-24 03:24:08'),
(3, 12, 'property-images/8LhIEROFgZtG7rJG3zrStbKUoGGA3PFyWGN8xzhV.jpg', 0, 0, '2026-01-16 04:56:24', '2026-02-24 03:24:13'),
(4, 12, 'property-images/YxzcEh9zWnmhu2FyygD7Poy7fmFIoNjvqAAUMOBa.jpg', 0, 0, '2026-01-16 04:56:24', '2026-02-24 03:24:02'),
(5, 7, 'property-images/pfQ94FVaDjgnaShyclOFe5Mrr6mc6dMzgTJYtBFI.jpg', 1, 1, '2026-01-16 05:25:07', '2026-01-19 00:26:20'),
(6, 11, 'property-images/ZizmAK7PfIhQWKs6XS7gw5cEVvDvANfNWmHRvWj9.jpg', 0, 1, '2026-01-16 05:25:07', '2026-01-19 00:58:39'),
(7, 12, 'property-images/OdqheR139xxTGZjQmWmF0hs2DYgQzsXSdgZaebp8.jpg', 1, 0, '2026-01-16 06:11:30', '2026-01-19 00:49:53'),
(8, 4, 'property-images/NIYmPGdpSJpnZOoKOtqCzdpo9KCMe2mssRE6kCrE.jpg', 0, 1, '2026-01-16 06:11:30', '2026-01-19 01:05:40'),
(9, 4, 'property-images/VTDpA4ChWgtICHX7szWfHJjDF3iRntudPTBPR7hO.jpg', 1, 1, '2026-01-16 06:11:30', '2026-01-19 00:54:36'),
(10, 4, 'property-images/OQF2EwIn9XfDb5dhKLseManubONw2SamjGXRvgUw.jpg', 0, 1, '2026-01-19 01:03:09', '2026-01-19 01:05:11'),
(11, 47, 'property-images/GVUo2k1FxFX1FLMzHiI1PtqK4voAhZHJFE0jBTpe.webp', 1, 1, '2026-03-05 05:54:24', '2026-03-05 05:54:24'),
(12, 49, 'property-images/mYrVYFXQSjr0b8JncwgYaERnmSmxrfYf3z6P3qim.png', 1, 1, '2026-03-05 07:40:23', '2026-03-05 07:40:38');

-- --------------------------------------------------------

--
-- Table structure for table `property_inquiries`
--

CREATE TABLE `property_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED DEFAULT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `user_type` enum('individual','dealer') NOT NULL,
  `reason` enum('investment','self_use') DEFAULT NULL,
  `status` enum('new','contacted','closed') NOT NULL DEFAULT 'new',
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_inquiries`
--

INSERT INTO `property_inquiries` (`id`, `seller_id`, `property_id`, `name`, `email`, `phone`, `message`, `user_type`, `reason`, `status`, `verified_at`, `created_at`, `updated_at`) VALUES
(3, 1, 11, 'Vikas Kumar', 'vikaskumar.think09@gmail.com', '8750768682', 'asdasds fsdfsdf', 'individual', 'investment', 'new', NULL, '2026-02-21 05:29:05', '2026-02-21 05:29:05'),
(4, 1, 11, 'Vikas Kumar', 'vikaskumar.think09@gmail.com', '8750768682', 'xfsd das asdas sds', 'individual', 'investment', 'new', NULL, '2026-02-21 05:39:11', '2026-02-21 05:39:11'),
(5, 1, 11, 'Vikas Kumar', 'vikaskumar.think09@gmail.com', '8750768682', 'dsadas sdasd', 'individual', 'investment', 'new', NULL, '2026-02-21 05:40:07', '2026-02-21 05:40:07'),
(13, 1, 5, 'Amir Think', 'aamir.think4@gmail.com', '8090461918', 'Test Test Test Test', 'individual', 'investment', 'new', NULL, '2026-05-05 04:50:13', '2026-05-05 04:50:13');

-- --------------------------------------------------------

--
-- Table structure for table `property_leads`
--

CREATE TABLE `property_leads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp_verified` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_leads`
--

INSERT INTO `property_leads` (`id`, `property_id`, `name`, `phone`, `email`, `otp_verified`, `created_at`, `updated_at`) VALUES
(1, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:28:16', '2026-02-23 02:28:16'),
(2, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:30:29', '2026-02-23 02:30:29'),
(3, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:35:12', '2026-02-23 02:35:12'),
(4, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:38:07', '2026-02-23 02:38:07'),
(5, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:43:08', '2026-02-23 02:43:08'),
(6, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:45:51', '2026-02-23 02:45:51'),
(7, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:47:56', '2026-02-23 02:47:56'),
(8, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:49:03', '2026-02-23 02:49:03'),
(9, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:51:49', '2026-02-23 02:51:49'),
(10, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:53:16', '2026-02-23 02:53:16'),
(11, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:55:25', '2026-02-23 02:55:25'),
(12, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 02:58:37', '2026-02-23 02:58:37'),
(13, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 03:01:14', '2026-02-23 03:01:14'),
(14, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 03:02:27', '2026-02-23 03:02:27'),
(15, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 03:04:42', '2026-02-23 03:04:42'),
(16, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 03:12:36', '2026-02-23 03:12:36'),
(17, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 03:12:48', '2026-02-23 03:12:48'),
(18, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 03:14:12', '2026-02-23 03:14:12'),
(19, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-23 10:27:44', '2026-02-23 10:27:44'),
(20, 35, 'Ram', '8750876578', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 05:03:43', '2026-02-24 05:03:43'),
(21, 35, 'Shyam', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 05:09:25', '2026-02-24 05:09:25'),
(22, 35, 'Rajesh Kumar', '8292176161', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 05:41:26', '2026-02-24 05:41:26'),
(23, 35, 'Suresh Kumar', '8750876580', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 05:51:14', '2026-02-24 05:51:14'),
(24, 35, 'Ravi kumar', '8292176161', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 06:02:26', '2026-02-24 06:02:26'),
(25, 35, 'Shabuddin', '8292176161', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 06:14:26', '2026-02-24 06:14:26'),
(26, 32, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 06:16:50', '2026-02-24 06:16:50'),
(27, 32, 'Vikas Kumar', '8292176161', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 06:19:30', '2026-02-24 06:19:30'),
(28, 36, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-24 10:54:30', '2026-02-24 10:54:30'),
(30, 36, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-25 05:33:18', '2026-02-25 05:33:18'),
(31, 36, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-25 05:44:34', '2026-02-25 05:44:34'),
(35, 36, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-25 06:32:20', '2026-02-25 06:32:20'),
(36, 36, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-25 06:33:37', '2026-02-25 06:33:37'),
(37, 36, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-25 06:35:02', '2026-02-25 06:35:02'),
(38, 12, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-25 06:53:38', '2026-02-25 06:53:38'),
(39, 37, 'Vikas Kumar', '8750768682', 'vikaskumar.think09@gmail.com', 1, '2026-02-25 07:44:57', '2026-02-25 07:44:57'),
(41, 37, 'Shah', '8292176161', 'tech.thinkadvertizing@gmail.com', 1, '2026-02-26 07:45:44', '2026-02-26 07:45:44'),
(42, 12, 'test', '7867564534', 'kayum87098@gmail.com', 1, '2026-03-19 07:03:20', '2026-03-19 07:03:20'),
(43, 46, 'Test', '8292176161', 'tech.thinkadvertizing@gmail.com', 1, '2026-03-23 11:33:18', '2026-03-23 11:33:18'),
(44, 37, 'Test', '9717339995', 'rizwanalam.srm@gmail.com', 1, '2026-03-29 12:14:57', '2026-03-29 12:14:57'),
(45, 12, 'kayum', '7296920120', 'kayum87098@gmail.com', 1, '2026-04-01 11:34:11', '2026-04-01 11:34:11'),
(46, 46, 'kayum', '7867564534', 'kayum87098@gmail.com', 1, '2026-04-02 05:22:16', '2026-04-02 05:22:16'),
(47, 10, 'kayum', '7867564534', 'kayum87098@gmail.com', 1, '2026-04-02 05:27:48', '2026-04-02 05:27:48'),
(48, 7, 'Think Advertizng Media', '8292176161', 'tech.thinkadvertizing@gmail.com', 1, '2026-04-02 09:24:17', '2026-04-02 09:24:17'),
(49, 37, 'Think Advertizng Media', '8292176161', 'tech.thinkadvertizing@gmail.com', 1, '2026-04-02 10:05:49', '2026-04-02 10:05:49'),
(50, 40, 'Kayum Khan', '7296920120', 'ansarimdshahabuddin8@gmail.com', 1, '2026-04-02 10:22:39', '2026-04-02 10:22:39'),
(51, 38, 'Md Shahabuddin', '8292176161', 'ansarimdshahabuddin82@gmail.com', 1, '2026-04-07 07:32:17', '2026-04-07 07:32:17'),
(52, 51, 'mohammad rizwan alam', '9717339995', 'rizwanalam.srm@gmail.com', 1, '2026-04-20 08:31:33', '2026-04-20 08:31:33'),
(53, 10, 'Amir Think', '8090461918', 'aamir.think4@gmail.com', 1, '2026-05-05 04:56:18', '2026-05-05 04:56:18'),
(54, 46, 'Sarfraz', '9334309998', 'rizwanalam.srm@gmail.com', 1, '2026-05-05 05:31:26', '2026-05-05 05:31:26'),
(55, 12, 'Test', '8092333212', 'rizwanalam.srm@gmail.com', 1, '2026-05-17 17:37:08', '2026-05-17 17:37:08');

-- --------------------------------------------------------

--
-- Table structure for table `property_videos`
--

CREATE TABLE `property_videos` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `type` enum('youtube','vimeo','upload') NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_videos`
--

INSERT INTO `property_videos` (`id`, `property_id`, `type`, `video_url`, `thumbnail`, `created_at`, `updated_at`) VALUES
(2, 5, 'youtube', 'https://youtu.be/4jnzf1yj48M?si=nrNJUUnHTj_u5nCb', 'property-videos/bqdqOyu3gfKfzjvAQviQY6557GdjShiJ37EtV0u6.jpg', '2026-01-17 02:25:59', '2026-01-17 02:25:59'),
(3, 11, 'youtube', 'https://youtu.be/4jnzf1yj48M?si=GJI-K8UZGTt1Vtd4', 'property-videos/2DZHyZaknVek4sf5xeviwPHxXqDfJUBWRcOvT7pN.jpg', '2026-01-17 02:28:16', '2026-01-19 06:24:58'),
(4, 11, 'upload', 'property-videos/aZjqL6ZtMkomfAeppfLFOYD36HTERf03JjVuXs4i.mp4', 'property-videos/3rbdCO4kiDwSdywBn9QSiGfQZl8g4zk2EmYRt0LG.jpg', '2026-01-17 03:13:04', '2026-01-19 06:19:26'),
(5, 5, 'upload', 'property-videos/cySd4aoou6bsa4tCNWRNj5PUv9LEtC7PLp07hjeC.mp4', 'property-videos/ZOMoVahxxUUsVat02gIzF3SbrSwhSKX3J5UgWah7.jpg', '2026-01-17 03:32:17', '2026-01-19 06:18:49');

-- --------------------------------------------------------

--
-- Table structure for table `recent_searches`
--

CREATE TABLE `recent_searches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `search_url` text NOT NULL,
  `property_type` varchar(255) DEFAULT NULL,
  `bedrooms` varchar(255) DEFAULT NULL,
  `budget` varchar(255) DEFAULT NULL,
  `state_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city_id` bigint(20) UNSIGNED DEFAULT NULL,
  `area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recent_searches`
--

INSERT INTO `recent_searches` (`id`, `user_id`, `search_url`, `property_type`, `bedrooms`, `budget`, `state_id`, `city_id`, `area_id`, `address`, `created_at`, `updated_at`) VALUES
(1, 40, 'https://delicious4u.com/properties/search?address=&area_id=&bedrooms=&budget=&city_id=&property_type=Plot&state_id=', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-01 11:07:56', '2026-04-01 11:07:56'),
(2, 40, 'https://delicious4u.com/properties/search?address=&area_id=&bedrooms=&budget=&city_id=2&property_type=&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-01 11:08:55', '2026-04-01 11:08:55'),
(3, 40, 'https://delicious4u.com/properties/search?address=&area_id=&bedrooms=&budget=&city_id=1&property_type=&state_id=2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 05:26:11', '2026-04-02 05:26:11'),
(4, 40, 'https://delicious4u.com/properties/search?address=&area_id=4&bedrooms=&budget=&city_id=2&property_type=&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 09:36:43', '2026-04-02 09:36:43'),
(5, 40, 'https://delicious4u.com/properties/search?address=c24&area_id=4&bedrooms=&budget=&city_id=2&property_type=&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 09:38:06', '2026-04-02 09:38:06'),
(6, 37, 'https://delicious4u.com/properties/search?address=C-24%2C%20Sector%2065%2C%20Noida%2C%20Gautam%20Buddha%20Nagar%2C%20Uttar%20Pradesh%20%E2%80%93%20201301&area_id=4&bedrooms=&budget=&city_id=2&property_type=&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 09:40:10', '2026-04-02 09:40:10'),
(7, 37, 'https://delicious4u.com/properties/search?address=&area_id=4&bedrooms=&budget=&city_id=2&property_type=&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 09:44:06', '2026-04-02 09:44:06'),
(8, 37, 'https://delicious4u.com/properties/search?address=&area_id=9&bedrooms=&budget=&city_id=5&property_type=&state_id=8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 09:48:24', '2026-04-02 09:48:24'),
(9, 40, 'https://delicious4u.com/properties/search?address=&area_id=9&bedrooms=&budget=&city_id=5&property_type=&state_id=8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 09:48:50', '2026-04-02 09:48:50'),
(10, 37, 'https://delicious4u.com/properties/search?address=&area_id=9&bedrooms=1&budget=0-1000000&city_id=5&property_type=Apartment&state_id=8', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 12:10:41', '2026-04-02 12:10:41'),
(11, 37, 'https://delicious4u.com/properties/search?address=&area_id=&bedrooms=&budget=&city_id=&property_type=&state_id=', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-02 12:30:33', '2026-04-02 12:30:33'),
(12, 40, 'https://delicious4u.com/properties/search?address=A-202%20lohia%20nagar%20noida%20sector-63&area_id=4&bedrooms=&budget=&city_id=2&property_type=&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-03 02:50:22', '2026-04-03 02:50:22'),
(13, 40, 'https://delicious4u.com/properties/search?address=&area_id=3&bedrooms=&budget=&city_id=2&property_type=&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-03 02:50:51', '2026-04-03 02:50:51'),
(14, 40, 'https://delicious4u.com/properties/search?address=Office%20No.%201203%2C%20Tower%20B%2C%20Electronic%20City%2C%20Sector%2062%2C%20Noida%2C%20UP%20%E2%80%93%20201309&area_id=&bedrooms=&budget=&city_id=&property_type=&state_id=', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-03 02:52:38', '2026-04-03 02:52:38'),
(15, 40, 'https://delicious4u.com/properties/search?address=noida&area_id=&bedrooms=&budget=&city_id=&property_type=&state_id=', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-03 02:52:52', '2026-04-03 02:52:52'),
(16, 40, 'https://delicious4u.com/properties/search?address=&area_id=&bedrooms=1&budget=0-1000000&city_id=&property_type=Apartment&state_id=', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-03 02:54:18', '2026-04-03 02:54:18'),
(17, 40, 'https://delicious4u.com/properties/search?address=&area_id=&bedrooms=1&budget=1000000-2500000&city_id=&property_type=Apartment&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-03 02:54:36', '2026-04-03 02:54:36'),
(18, 37, 'https://delicious4u.com/properties/search?address=&area_id=6&bedrooms=&budget=&city_id=2&property_type=&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-07 08:11:48', '2026-04-07 08:11:48'),
(19, 39, 'https://delicious4u.com/properties/search?address=Gurgaon%20HR%20India&area_id=8&bedrooms=2&budget=2500000-5000000&city_id=4&property_type=Apartment&state_id=4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-01 10:16:54', '2026-05-01 10:16:54'),
(20, 42, 'https://delicious4u.com/properties/search?address=New%20Delhi&area_id=4&bedrooms=1&budget=1000000-2500000&city_id=2&property_type=Apartment&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-05 04:53:35', '2026-05-05 04:53:35'),
(21, 42, 'https://delicious4u.com/properties/search?address=&area_id=3&bedrooms=2&budget=2500000-5000000&city_id=2&property_type=Apartment&state_id=3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-05 05:41:33', '2026-05-05 05:41:33');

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
(1, 'super_admin', 'web', '2025-12-16 06:45:20', '2025-12-16 06:45:20'),
(2, 'distributor', 'web', '2025-12-16 06:45:20', '2025-12-16 06:45:20');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(5, 2),
(6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `service_areas`
--

CREATE TABLE `service_areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_areas`
--

INSERT INTO `service_areas` (`id`, `title`, `description`, `background_image`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Our Service Area', '<p>We provide our services in different areas all over the India</p><ul style=\"display:flex;flex-wrap:wrap;gap:30px;\"><li>Noida</li><li>Delhi</li><li>Gurgaon</li></ul>', 'service-areas/bg/1767789077_695e5215a5786.webp', 'service-areas/1767789950_695e557e4533a.png', 1, '2025-12-20 01:32:21', '2026-01-07 12:45:50');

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
('05SAHA008pZo5PJB5lhLsaNTIs7fV7IY6vMYS3Nj', NULL, '114.119.132.61', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSU5tZE9SaXlUMjVxUndmN3lvSkM5OTM3ajY5cmZWSWlaSnNBZnExNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9wYXRuYS10cmFkZS1jZW50ZXIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782267149),
('05wX0aSL6HaCWwkI2iMfSDmQBtj7uwx14c2KOylI', NULL, '92.99.91.236', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_6) AppleWebKit/537.36 (KHTML, like Gecko) Brave Chrome/86.0.4240.99 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3BLVXkzamhGNVNNN1NOWlNWZ1NkeTdkdXUyZnVSb3pkZXVEanRRMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1JbmRvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782445960),
('0n7sSmVkGhDGqxsvnDDxKQFlVEbl1Bndu05l9S8E', NULL, '31.10.151.184', 'Mozilla/5.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQlI4TjVTSGx0OE9xblRKTnNOUXdwV1EwWnZDQWUxVGVMSDg5bXFzRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1jb250YWN0ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782601418),
('0qD0GKgF2F3fuLZigoYgkxm9pA0Xq86nhiRd95fe', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid3BnZWtUV2prSnNHQnpUOGZpRmpYWkswc1psYmtrQWpuQXZZWmFLRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zcGFjZS1jb25uYXVnaHQtcGxhY2UtZGVsaGkiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731939),
('0R9WQ4gbKXlCf66gswpyuQjHRi7CQz4rV6sY4wpG', NULL, '213.230.86.12', 'Mozilla/5.0 (Windows NT 11.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/99.0.4868.173 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQkxWZXhoZ1FNVjVtdlQwYkxiN3BuTWl0UmVWRE1LVE5EdDllMG1zdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi1WaWxsYS13aXRoLVBhcmtpbmclMjAtVGVycmFjZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782655273),
('0VQiJplqzdioNpAH8smMFXj4uJY5w8plIiy6blMG', NULL, '198.244.226.231', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWnkzNHBVbUdscjE5RjhrVEQxZUxqNEJVSGtqTlh1MExHSXRXMnEzUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3BhdG5hLXRyYWRlLWNlbnRlciI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782812324),
('1bkMogENlnElosQrIBI8hvAejKmGmCc3iwXzRlUf', NULL, '14.254.181.135', 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/84.0.4147.125 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMHZHdGZkZDZDdzN3NnZ4aHhFUTFyQ3BhdWZtaGN4Y3U3ZzBJMldBSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782720919),
('1nMZl0U6ZRUi2J9Rwy6xqD5DsVIjtkVhrcUKmZFD', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRTdET3BuQm02MUUxQ05Bekk5eWVYanQxVGF6V3R0UUtNMkFERkRodSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jb250YWN0IjtzOjU6InJvdXRlIjtzOjE2OiJmcm9udGVuZC5jb250YWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782352404),
('1pYIvxbI6Ur0jo1A1lAYBC4OZeW9bP1AbIgHktn4', NULL, '178.238.236.44', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVFA1Y1k3WXFoM3BLUjhFZHo4RG84UnFiUEVPMVNZZ0pzdXhGRDU5ViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cnktM2Joay1hcGFydG1lbnQtZm9yLXNhbGUtYmFocmlhLXRvd24tbGFob3JlIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560911),
('1s5MVEwtYNAzJah0hxK8cSwF8hDxOxvGSpfAmGmk', NULL, '190.242.130.155', 'Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/98.0.4758.81 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNzNJMmV3bmsweWZuS2JraDRTa1ZETW9wZ1NHVjFRMG1ySlNCZjk5USI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyaW91cy0yQkhLLWluLW5vaWRhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782678285),
('1sH54ILptcVS4BiZVekygA7lxjIRLSZUGwYTxt4h', NULL, '77.75.76.160', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR3dNOE4yb2FTV3VEWHd6STlwUEo3ZVJnTDYxTGIyOVdyb1Z3amRFQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3Rlc3QiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782817534),
('1w8nQQBQP9TWvftGLrEOzYAoQeqABk9Nss456iRP', NULL, '77.75.76.161', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVGNVaENMQW9lQ2w2WWdMT1hCOHBjdFZmNTlqSGhHYUxmUkJDT0F0bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi0zLUJISy1BcGFydG1lbnQtaW4tUHJpbWUtTG9jYXRpb24iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782712519),
('1xS4AaadK7g4TUizuapZ5RLjWRrYvc8D29yOCwcW', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN3pvYXRmZGVLRWtHcVlIRmRrSlJINEhmaGF6bmV0U0hydlJhZWdFQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cnktM2Joay1hcGFydG1lbnQtZm9yLXNhbGUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782319969),
('1ZY1y63v07BEJkcF2CsaQCjNEIwiEIghwkiM2jaT', NULL, '77.75.77.109', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVWhMWFNYNzBvTzhteWJSMGhFMDMwMnBPNGpSTmN4ZXdsMEs0Um9nUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3N1Ym1pdC1wcm9wZXJ0eSI7czo1OiJyb3V0ZSI7czoxNToicHJvcGVydHkuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782487632),
('2MvhpqPgYicdrpMnSlYpTi77zlQjAQNsR8yrLMGW', NULL, '77.75.78.166', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibW9yNjVKeUhNcEtDb3pNVVJCUlJYTWdqcEFnZ1kwemJCR0JocVFmZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782806251),
('2QhQtnKUoAbRQ5pOjJrDSDE8HUnN11rJNpxOjSmM', NULL, '93.197.160.6', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOVBMRzhxeVRndndZZW9CSkNNeDRlaVpBMTN6enJZelQ2RlNiVXBqUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1jb250YWN0ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782214186),
('2qTS7ONsGZutSmBi1ExQN68iblmZSBeV5f1UDrFf', NULL, '39.56.65.122', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/101.0.4951.64 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieXBWSUlreWtWMEwxM0FWelNyMWJySlBoaXR1blB3SElvMWxIZUJUUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782187785),
('32Htep85JC34ARJjyUkpKbshjcgZ2grvwmmBl110', NULL, '66.249.73.69', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSnFZc3Bja2FVVTdqZE1MY25PQ0d5WDZxUE9rR0EyYlJ5M2JJSWtIWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782347646),
('35pU1LFY1CsVa9Nr3xJuqPBbWwY0uYF295dFE7Ra', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNkhiMkxia2c1UncybzBDR0JxWGY5bFpxVGxTc1BTblNwR2RwNGRJdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zcGFjZS1jb25uYXVnaHQtcGxhY2UtZGVsaGkiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782678435),
('37J8nE4RmIyZh4t8UapdUHmNmBHyJqeyoYzxPmQl', NULL, '41.193.79.128', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/66.0.3359.117 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRExXWGVXUlY4aHluWGU3aHViNlpTeFU3VGVlMU9RNG1YNVpBQ2txbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782759576),
('3cugqXf4t3r4eyH8sZQDa2CjTqPiFkGaivKmSGHL', NULL, '207.180.248.44', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZWFnVTZVRTVFbmtWQ21xaFA5QnFIa3pRN0FnbkhCamN6REl0QkxxNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9taXNzaW9uIjtzOjU6InJvdXRlIjtzOjE2OiJmcm9udGVuZC5taXNzaW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560899),
('3dUgRFsUq48xvDCzCAJGyguJJki6BdneoIs4bEF5', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNUZrSXNRa21Na294N3V2WUY0bFVBVFZJTHRjMWV4aXlWT2NBT1ZPSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L0NvbW1lcmNpYWwtU3BhY2UtYm9yaW5nLXJvYWQiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782323972),
('3FCkShwqaMj8eCgNTXB4xsmoJgCpGQZF2QjxqI4J', NULL, '185.2.101.221', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQzFFd0k2ZkRzT3dKcTlNZGZXS3hyYURkbGlVY1dNUFVNMWhIREtNciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xpc3RpbmciO3M6NToicm91dGUiO3M6MTY6ImN1c3RvbWVyLmxpc3RpbmciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426150),
('3fI4KuOYQjnFkPxxsXCsOmrm7vGR1eQyjQQ142eH', NULL, '177.23.176.219', 'Mozilla/5.0 (Windows NT 5.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/34.0.1866.237 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZFhSaWF6akZQV01LMXMzNERrNFJXcUJ4Mm5kYkdUZHkzVjhkVFBPVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L09mZmljZS1wYWNlLWZvci1SZW50LWluLUN5YmVyLUNpdHkiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782814449),
('3fPhdSr7qtzHeq6Z5jD2Co7bSLHUO3LRgEgL8XZW', NULL, '159.65.24.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVnUyWWhUOVpSVDVSRUpzY3RJeVJKbDNqQlZ4NnNXZlNsUWRxZFZOcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWx1eHVyeS1hcGFydG1lbnQtYW5kaGVyaS1lYXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782715722),
('3h0wQL3TgiHeYi0sU0j1ytVlhPsbB78s6WTXktCD', NULL, '77.75.79.62', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRHhYVHhuNWJNSndGN0RSMnRMRERaSVhNaDlyaDZZc2VJb1BpSWdaTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzQtQkhLLVZpbGxhLXdpdGgtUHJpdmF0ZS1HYXJkZW4taW4tTm9pZGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782815122),
('3NzicMxziZltaPcfFRgET4Ij1o6O4QM9dFNACrYV', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid2lLVFV1THViUHdXUWlQbFNNTTZUZlNDYkF3U1VtMzY5RW51VGM4TyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9tb2Rlcm4tMi1iZWRyb29tLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782379254),
('3R5E2nsPfJCeMbmd3p3hLeW1ZQVDctLXLkA7POhJ', NULL, '14.240.68.220', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/95.0.4638.69 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ3JKWk1aVG40c2t1VUZiUjh4dFZVbTBhSnM2REY0NWxJR3NHbEVNViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1Jlc2lkZW50aWFsLVBsb3QtU2l0dWF0ZWQtYXQtR3VydWdyYW0iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782532629),
('49TaVvgPizvKjdqzWjwLRt0Et8L6F7f3dvdxRLTH', NULL, '106.192.202.21', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTXJQVkZuZjZsQkEyRzRDRGQ1RkZwMm1WMUFZakdaTEhPTnk2RmdYNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782716408),
('4ErGu4uoPRFUGsiz0d6vrtVlSa7sTEO4ml9PSQfH', NULL, '134.82.68.52', 'IMJ-CompanyPage-Scraper/2.0_fix2 (+https://example.com)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUW1SZm1SNWFleHhza2Q3YUoybFdWV3NkRWQ2WFlTeHBKbVlweXNwUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782669264),
('4LgjFQudTRUIfvVWJVNu7Ot5TP05OK8aM9aJ25r9', NULL, '98.89.108.39', 'Mozilla/5.0 (X11; Linux x86_64; rv:104.0) Gecko/20100101 Firefox/104.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiek51NmVMYk92eHFESjNQNk9oUXhIMk5XeXBGT3V4Zk1XWkVOYVhZcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782327336),
('4qBUiUAGoFsH3dd7IlAEJjfF95T81GCFmfJsuszc', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRzVzNkxPZURXa215QUc5V0FSS2Iwc0FNN1hsZjc5Y1BySDhCU2VXMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jb250YWN0IjtzOjU6InJvdXRlIjtzOjE2OiJmcm9udGVuZC5jb250YWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731953),
('4QumjP6u6ugJqpbfonI2UekKipJPjNEJIZybTruo', NULL, '185.12.148.78', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Viewer/99.9.8853.8', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiME92SEo3T1JtWW5tc3RJV0UwNFBoM05JcThXdUpoQ29Wd21DbUVlNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZS1iYWhyaWEtdG93bi1sYWhvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782150127),
('4unncAqK4sXPplFmxrgjWhx4abvaAezwcRpp9WNl', NULL, '77.75.77.36', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZnJPczA0Z3p6bGtvb3Nmd0NsRncwdndpc00zOEFNSWl5M1FnT29UaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnRpZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782419427),
('4xmWTv0dEsKe53vyyoxnl1aK9TtIqR8geOpPws63', NULL, '13.61.100.187', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2ZFSmY3TEp1ajAyeVpYVFF6ZlkxNHhrRzBvY0k4SU9SUkZoYzZORCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782809483),
('564MYqVsCe3odjFFIBoEt45Ly4bilwZguGW2Udx4', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUmtKNXA3MzBUNklOcElWNmZpRENjUDlCbDJLY2hYM21CNjl2Rmp1VCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Nb2Rlcm4tVmlsbGEtd2l0aC1QYXJraW5nJTIwLVRlcnJhY2UiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731932),
('58jdO86AmspaffsPB5WfAsQLkEcXM4jvtvpkKEyr', NULL, '170.80.237.2', 'Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/87.0.4280.141 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNDBQWVRucTd4UTdjckxYdnZsV0VyWGp1S2wzMUs4ald4RTdWR3dDWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1Jlc2lkZW50aWFsLVBsb3QtU2l0dWF0ZWQtYXQtR3VydWdyYW0iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782656797),
('59iOEKNuT1ZyCVw94x1GRcQYIvHtGpIh1TrttjIC', NULL, '114.119.132.61', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRkVzekVuQU9ETnlZWG5qektRVFFVdmNvUmlOQWNOcVM5MnhjbG9XZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNob3AiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782447874),
('5A7X9D75mtVTpyxkWJRzp9XUbby4gfLNvTYHU8yu', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3NhbFFNZ1VqclZCYlBzWVNjcjJMQlZjY0F1dW8yYkthM3dVVDY0RyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyaW91cy0yQkhLLWluLW5vaWRhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782543680),
('5dbnAuIoBNn7ppGmmEtADvaesQW6uLXEMPqz5i1P', NULL, '23.90.151.38', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRGJSdDdZVDBPRm5KejFuWUd4M0ZxOUZVTGU2VE9ET0JTbFZyNXB5SiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782422707),
('5DZurr1Qap5iJJnoJ9XdugCNr9mumZFu498ZsX87', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia3NDY1B5UnY5Z1hlbkExVkJOYktQSjhYMmg1TFJOdk1GS2VNcFB2aSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj12aWV3ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782334636),
('5eGl9tQa7xhLP5WNSQ9yullj4m59GMhHgKzZeGwD', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVjlSWHcxa0JzZ0U1NTBoTDg1dWk5d2JzSklqYjdzbmtuejFaSlZ5OSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWx1eHVyeS1hcGFydG1lbnQtYW5kaGVyaS1lYXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782745154),
('5euW7E6VMtdu5OIVliDkfDIpEAvG3NADxavtpejW', NULL, '51.68.111.217', 'Mozilla/5.0 (compatible; MJ12bot/v2.0.5; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVXdnMUtXSWpkZnF2VWxDMWw0UzJXMmh6V2NvcHA1T1c2Y3M4Y1JaZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782253830),
('5IKpP2nIm10VYpF6ThP6AEyBHWyysGl2kAKERepa', NULL, '147.135.253.34', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieWtqcWZwQzVINGRCbXFIUDA5dkxhRUo5bGtod0tMUEQxUXpsMWhkYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L29tYXhlLXBhbG0tdmlsbGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782255757),
('5IyDPFzcoWvmlvIMkJPAN6jjAPo9oHspld2IYj3W', NULL, '51.77.217.119', 'Mozilla/5.0 (compatible; DomainScores/2.1; +https://www.domainscores.net/headers)', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiOWFBU0Jhc3NyanVHaVk2SEVKbDVhUGZuaHpPczRyVW1oTmJVWURlciI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782556515),
('5qdkQkfwMyaF0fJ57l5FJe3PbJGdtb4vnVzVHjFS', NULL, '198.244.226.239', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYW91S0twQ3UyOE9ZYzhUOEk3SzNqRWlzcThxMVBrbXdRZEk2TDUyRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL21pc3Npb24iO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLm1pc3Npb24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782235546),
('5v4XKdE5MI2Q5OocFcIHZYndOKapITT8rlFwrKZv', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidm1vWjYwTHFHN2tpUVhER0tBVmxNR1JqejFJbllIWXE4a25vOFFNSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9cmVjZW50IjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782484027),
('5wvdIziAQKX3qDzx0B6CZvB4uyBwElra0fguBxtR', NULL, '66.249.73.67', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieHBkM0NTODFFcVE5ZzE0RWdpWEFaYTQ5Q3hTdDZZY2FJaWNSTHBMaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5IjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782168696),
('5XaAqOUkrBXeKfxWL9nr3LgtTfxkQAwqCsRV7GgS', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibERMandJOWpjQ3lvREhWY0NXNjJYbkRqOERBRkNLa3hCQTA2Y1NyaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zcGFjZS1jb25uYXVnaHQtcGxhY2UtZGVsaGkiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782212544),
('5YL4GWeFZOfj3bQDi3hdViuxPRzOvOi4w5J3YPWD', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZTNlUjVJbmV1QzNFRWF1bVNib2tIdFBjNlNIazFqblJpdUxicjV3OCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cmlvdXMtMkJISy1pbi1ub2lkYSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731933),
('62dSSBtqKU8Q84NmkLEZXwym4fFvim1YJNp6NB2P', NULL, '139.135.45.44', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_14_5) AppleWebKit/537.36 (KHTML, like Gecko) Brave Chrome/79.0.3945.88 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSXB5N09aenF5TlFNa0p5M0ZPS0lybk1MYTc2NkNOV1ZKUHJkMTY3bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1Jlc2lkZW50aWFsLVBsb3QtU2l0dWF0ZWQtYXQtR3VydWdyYW0iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782187259),
('65X8CRiixEiXeIQ8Nl1Iyds48dPVIh42LkjL1xhd', NULL, '77.75.79.62', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidGpXZFlVOEFuRTY4azROWXNQZFhjNnNNMWRTUVdmbnZKeVNwZ2dpdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782808714),
('67O0izPFQDgFVr3DX2nEFn5z1TS0EZM9phrfNfiJ', NULL, '77.75.77.17', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieEpYZzlGY1A0OXc4ZWY1c1RMYW81YmhLSmhsMFF5Yzg3QVptbUFkYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL21pc3Npb24iO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLm1pc3Npb24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782558206),
('6bAGv9fdNiU7jDIR8TQyETWc73GPTLAGaKPGyR6K', NULL, '66.249.73.69', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUlpMYnN6NE5veDN0Z0xFWkU1YnpwM1c2NXh0MWZVbm9aNllMQ0poQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782132426),
('6e2IzXR7BLRnjSeDVrELkjSCerMObr9LZVXcYMZG', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic2lwUnUweXVxTlBxWG83bm9aREFkRUpSY1pRcHRYb0gzNzhkUW9LciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3BhdG5hLXRyYWRlLWNlbnRlciI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782269831),
('6GUmT4KUtH0qsSHHmBAdJi46IOim5ZmyNuNegWBq', NULL, '186.10.141.46', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/68.0.3440.84 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRzVnd2xSVFdFdEhOR0tPVXV1SW9WS2dTMldMeXZYTWYxRTFXb1c0TSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzNiaGstaW5kZXBlbmRlbnQtaG91c2Utc2FsZS1zZWN0b3ItNDEtbm9pZGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782791761),
('6ix1TWp1fgpf6tKYjnaoEv7LYG3SXzsxEoMD6VJX', NULL, '43.173.178.238', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib0R0WERCb05rZ1I3RnhPWTdnOVRibTVkRU1JT0pyekhVSVdQZ1V0NCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782174452),
('6JY4WKDTbno4tKgChcsFcEsVzIzM1sEhQWHZdRHC', NULL, '217.113.194.192', 'Mozilla/5.0 (compatible; Barkrowler/0.9; +https://babbar.tech/crawler)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY2pYbm1oenNOTWdNYld3b0VEQ2U2d0o3MzRSdDVCbmpqOFBDaGRJbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi0zLUJISy1BcGFydG1lbnQtaW4tUHJpbWUtTG9jYXRpb24iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782336893),
('6lWV4vyP1qvieG32VjyUtAp3ocdaRIkgYhRJbL9t', NULL, '173.239.214.179', 'Go-http-client/2.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibVgzNXBGZWpmUFFiMHZ2dFp1bG16Vm0zWU1aMFFVZ2JhY0JDTDFjTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782458677),
('6nbmyyRZOIg8FsDdDyPIB4uyt2Cvp5HnrzJkj1wd', NULL, '14.174.230.179', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_7_3) AppleWebKit/537.36 (KHTML, like Gecko, Mediapartners-Google) Chrome/81.0.4044.108 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMHNVcVhHenpjODhxYkl3S2tLaXhvMEtpTkZkRG4wOHVEUmM1eUdzbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2FmZm9yZGFibGUtMS1iaGstZmxhdC1mb3Itc2FsZS12aXJhci13ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782811456),
('72WO2k80bLze47Vsd3wapfwtDcQi7kvT2IczmC8u', NULL, '77.75.76.161', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUFpMTEVLN2VqUGU4b3JleGxxOHlmeWZqbjBIYlZSSDc0eDdEQVVPTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L29tYXhlLXBhbG0tdmlsbGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782812637),
('79dk4IHos9gU5eXrNdemit0Xwl8TSMHSA3FYpTXg', NULL, '116.212.148.86', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNUN5U29NY0NVUVdDeWF2M0Q3QVZFRUdiQjk2eFdSc2szYkZnSW93SiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782159125),
('7RBXslwXbEblutFDbFaTVyd8dDOuIp4LkylapUU6', NULL, '69.164.211.190', 'RootEvidence/1.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUENCY2xrUE4wdkFFQVFoS0lsTURFeGZSZE5UYVVzU25HQlo4NTNYbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782556877),
('8B6J85tOZnPZorEXODFpbgfT8eYuJAG6wbyr01gf', NULL, '159.65.24.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibDdqbTA1djdZcGVNQ2tiWjZzT1hEaU5jcE10NFdEeVNtY0t4N1FFYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1yYWphc3RoYW4iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782715725),
('8bUHgFYC1mUD13hM5q1I345K1Om4tvzmksYMAyR3', NULL, '5.133.192.140', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/105.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidGE5RTF2cHNNSFhCTnBHMFh4OGxpNjJ5UDdLYTFOQnlhakJHaEpjTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782266565),
('8e8dvdbifeRQgi2RXtKctzdwfzvY0IB2L2y5GcDu', NULL, '181.36.199.78', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_14_5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/75.0.3770.142 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVnhnZlZOOFB6Z0dEaW1GWnh4aXZnRUJjYXA1cjZUWDhlUEkzeTdKaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3NwYWNpb3VzLTJCSEstd2l0aC1iYWxjb255JTIwLXBhcmtpbmciO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782612733),
('8IPWhE0RDqddexS2NVNwPMyS2UuAhuCu2ItJX9hZ', NULL, '114.119.132.61', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibkp0MEd4S1pZUzdTS3pyRThTVXdYN2RLd2xmMmhqRE92Q2d5aEZSZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9Y29udGFjdGVkIjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782376127),
('8koK31TxKoffKZNDLbUmBOivDjp5EPUpD30TKDf8', NULL, '103.174.1.108', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Brave Chrome/87.0.4280.141 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieU9hTHk2UzZlSjF5bkdUa1VzcmY4alY0ZjRmcnBhRnZ5TWNXdzFSciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi0zLUJISy1BcGFydG1lbnQtaW4tUHJpbWUtTG9jYXRpb24iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782729951),
('8m0IP2GSWQdOLq2ztWBP3uuAhIOttQuyCXQ5Z3Zq', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieVAxeGwyUmxRcHR4S3pBUGJUY2dCZDVFVzlXQ0ZGbVpQWTYwMmNVVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS90ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782719601),
('8RcnT20r4tMkqfmJVbSxyQL5DSML1da2hic4SQ4P', NULL, '5.133.192.173', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Viewer/99.9.8853.8', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRE1JMGs1S1NkS1liNGlBWWNZSHBvS0pZY29LSTJEakNHaUNaZndUYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWZvci1yZW50LW5vaWRhLXNlY3Rvci02MiI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782150130),
('8S99nisXfh9empYotHuB8tTLs1hHDwAH63NzYBhl', NULL, '80.241.220.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQnJLQ3dtZ21zS0I2TmtWNE9XQlFKNUtoV2lUcWs3bnJ0aFZucHZkRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782386661),
('8YvDNouFxdzrrG5ZmDieVpN1eJUmnry2UHPh4tei', NULL, '66.249.64.108', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTWpscFAya2VSa1NQbW1VdGNSdnVSUUZsYUNwMFlWSElRdDNpcm1ROCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782760402),
('968BwzXfMJMJvMQW6Q3PYkAabnk51gircjMKtGBq', NULL, '113.176.251.42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/80.0.3987.132 Safari/537.36 Kinza/6.1.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU29DOUx4NjdodFJlS2JaVHdFUFdkT2tCRjRBaW12dVFRMDNqWHJxQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1JbmRvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782754195),
('9CxkL4ES3dZtG4Mewx5IxtHiErNepVdtlNz2OCYq', NULL, '45.88.189.187', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRWRaZUUzZ3lDZDZUZkZlWU0xZk83c2p3amVPTlA0Mk1WWENHbm5KYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Db3JuZXItUGxvdC13aXRoLVBhcmstRmFjaW5nIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560923),
('9f2GtJo5ArqxuV3J9HmKJDItSYD3zbpdSZtygdYR', NULL, '93.197.160.6', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidlJIbU5zWlhCYnBSVnBTZ0JOOFE2c1F5YW92NWlKOHNKQ256OG9SZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1yZWNlbnQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782214196),
('9FPe4W4Ke7F4BLspBeBkUBY9GqqQmP3nHen52Wcy', NULL, '77.75.78.171', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNGZ3OHN5Tkt4WTZCQ3I3Y3FpZVdBZzBqZmFSRjhoUUp2UVZ2SVVRMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782525757),
('9ItIRJc4vR3AKH9fFjILUbn7uTh25Zn1ifX2Fflr', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicVJ0WXJXV3hjZzB6SGJpMnlQWllDbzZOazd5Y1RzVGNYbmVzMWNJNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi0zLUJISy1BcGFydG1lbnQtaW4tUHJpbWUtTG9jYXRpb24iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782306750),
('9SSDTf5W5AUl4jhjIhCqBUTfxM3e6SoQ7LYlbZhR', NULL, '5.107.228.231', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_7_3) AppleWebKit/537.36 (KHTML, like Gecko, Mediapartners-Google) Chrome/83.0.4103.118 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1Y1QUo5Zk1NSFBnZ0pnMHF5OHM2WjZBMWRSWERhVDF4cmVaWkx2ZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWZvci1yZW50LW5vaWRhLXNlY3Rvci02MiI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782760237),
('9tPQivQKEZgKj2y2JUDCysAXguADbjgbNyqhlu4m', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYjJ6M2JqRmFER2doY3pFM0pBZmZQckFNY2pWcDlJUURWMEhNSVp6VSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9Y29udGFjdGVkIjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731952),
('9WqrW2YYMgr1OCFJqPG3aruaPdScpuQtVQvRjubS', NULL, '173.249.6.62', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV2dESVBMOXFZTVRLU0lIZHdHM1RSMkJRNHRMWk9palZZaWN6MGZKQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzQtQkhLLVZpbGxhLXdpdGgtUHJpdmF0ZS1HYXJkZW4taW4tTm9pZGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426145),
('a8tgPahUSFv77R7zE0mlB1tsjEEVjDlJeNHDprbK', NULL, '106.255.253.74', 'Python/3.9 aiohttp/3.13.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTGlzUTZSdWc1RWZZbXBMaEtlQjdoWEs0ZGxmY25lZDlMVXNxcjZLMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782240720),
('A9aEjywlk6wlhU3n3J9LXkwPCczXF3Z6l7Xtl3VX', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmN4UzJ1enNxNnZVeTVhOGY3MGRKdktQRFlmbFlrMTRkdkcyTHc5cyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731889),
('a9mVz9NkxMGO6sagCWMLRiRGYgfvW0LIPzTMepXI', NULL, '159.65.24.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWnBFTTJlMWJ3T3Z4SnhZRWVRcUk3SmhpemdxMTMwWkd6alAzZU0zaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3NhZGFzIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782715728),
('afGAr8YKsrrXdWvhgTzgZ2FZ7p4eI7dVs3xYWDzj', NULL, '77.75.78.165', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3pXaTNlVVVrV0tWVFo2MEU5bHJad3dKQWl1OXlKTFk1UGV3Q045VCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL21pc3Npb24iO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLm1pc3Npb24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782395272),
('aGw7yuBfMLoqBtvG2GbcvEhQErSTUIluIcQkcBl5', NULL, '34.87.61.32', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibGl1NGZyNUh1UGQ2Rkc3aWo1YlRaWWlQamdJclZWRUtYcmU1Rml5dyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782325204),
('ahE0gFKwj5NlMy6j2EGcdTuNqX8CtyZ8am3Xmehq', NULL, '74.7.243.232', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUDJWaDdKM3FmME00ODZRaEFKODdVTk5paFNrYURZS2tsaEx4YVRkTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782244412),
('aLa9VXVVRLx907s3S47wXA9C0xKoUX15xMeKIXf5', NULL, '51.89.129.7', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM0RTbDFPblNJcUNxVnFSaWNWcXY1OXpUUHBwMjVrNU9aRGtBcFFUUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnRpZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782233151),
('AlkGM9j4XUnCLfGoao5Zl2rcjMG61PVX328QmK2E', NULL, '159.65.24.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN1o4TEVpNnVwaUswYmdzU0NIQ1BkTDJmZzYzYUlDRnZnbnRpcXkxSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782715717),
('AsIwJqjNGe85p8iFAx7W6JGhFEFw7pfCFeyHYAdm', NULL, '77.75.77.17', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUm5LOTV4WDlNeFZsbHBqeWlBcngwT0lWdTdFSzRUMDBTWWU5RU9KcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782214798),
('auQg2A8GQwRGqradjaTh1vwGDZmZiaaPESzp6Z8n', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTzdYazF0Wk5oUzBWWWNXbHJlcU9zVThPOGFsR1BwNnNIbHZaQVphaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi1WaWxsYS13aXRoLVBhcmtpbmclMjAtVGVycmFjZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782457808),
('avkNMji3u6n4HBky7T1IaBQtG0OFqhy6ldOKQvtR', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTURldzZlbmJKZFRsT1h2aWZrenl5dnBVUzhPUjZFcXREUG1mOTNiNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cnktM2Joay1hcGFydG1lbnQtZm9yLXNhbGUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782784900),
('aVnbHxQcFxfGeoisawhuRQxMRJh9mORtxe7g0A21', NULL, '45.88.191.216', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0tTT1E5YTc4WG9Ea3FHZjJ6TW82WDJUUmVLa0h3c0ZqVnp0WGJMciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1yZWNlbnQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426139),
('aYDomVCkmxVwCfooGvyWkeRKbffGGwfZRCCbMFza', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNzFSek11TDl0b0Jld1JvVDRrRU0walIzMzRaRU1vVDREZ1g1WjZvWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L21vZGVybi0yLWJlZHJvb20tYXBhcnRtZW50LWZvci1zYWxlIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782267232),
('AZppToXQWBafbPGhKrSx91k1JUGvNQUepqGBNzIU', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWU5yc3hIMkZzUGlpWnlpN0N2M1dTRlBDOGlnZjVFaHdtNkM4SkpkYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782268124);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('B1jkEUMXxAplhfc9RMUclZ15fgVpAntjKDaV26FP', NULL, '185.222.242.27', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSzByVmJVOVJ2R3M3ZzgwZDJlMmJUQnJVQnJLTjZvWDJZcWxWVVlSZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL21pc3Npb24iO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLm1pc3Npb24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426131),
('b7A7WxjIG4vf24BrXAYOZstGDM6KmbqOhre9xMid', NULL, '77.75.77.95', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibDNoYlJJeGg1V0lVYWxoNEJUZnZQbVEzVXZBdEZVZlhIRVRlU2FxaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnRpZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782569183),
('b7TEahkF2QAMkUzrl1iKJ3OSGmNdPLRMTfQI8sx2', NULL, '194.103.212.184', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/122.0.6261.89 Mobile/15E148 Safari/604', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFMybFJyS0xYeDlhUjlxRVZER3BwOTlFYTAydXFodXBpQU94MzhpeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWZvci1yZW50LW5vaWRhLXNlY3Rvci02MiI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782493273),
('baPbQhEMnbPRGnZgIsTXU2l7LJZi0MPdf4GbCAwP', NULL, '103.133.206.22', 'Mozilla/5.0 (Windows NT 6.1; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/106.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVUFhRHZxRUNBZGYxZDBrVVBlaW5KakV6WHVpZkVUVkpIU1M3bkFZWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2xpc3RpbmdzIjtzOjU6InJvdXRlIjtzOjE3OiJmcm9udGVuZC5saXN0aW5ncyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782734933),
('bdB1yMoKf2oNAYHreWrvH80WtMaOOrKcUC8MXZ0d', NULL, '62.169.23.208', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRG94UzFPMExTRjVlbHBuUHltRHlYajBhbjE2YngzNHNIcHlDeDNaQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS8yLWJoay1sdXh1cnktYXBhcnRtZW50LWFuZGhlcmktZWFzdCI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560917),
('bEvG0Z46xSfoY83EAhjm9rEX1V2qLkCWHNeheOzQ', NULL, '43.134.236.36', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTDBieWlYRDFiYkNITUhFd1BKVjV4MWR3YlFaRVU4VzZWTXBoWUJ1dyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782546898),
('bFIGQvQt4mS6nvrv9L75QOlhvaflLKuNGtfGMZqz', NULL, '89.217.190.56', 'Mozilla/5.0 CRM-WILDI Homepage Finder V7.2', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRzE4OE5EbVY4VDhTblBoM2NDb3F4Sm92M2d5WWZPdWlWTjkxSk43bCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782201739),
('BQVTtI9TjptYLjNKUGwnEy68pCyxsly8lR8qppNh', NULL, '217.60.241.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZFFEN1pmYkpSS0lqYVlvV3JUSlB6NEJaODRoZU5tSzJQeUlJaHdBZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782419786),
('bS4vFdW4z94Rq84uA5VHGD4VYrDcYvWcpqZSXuFu', NULL, '54.209.118.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/83.0.4093.0 Safari/537.36 Edg/83.0.470.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUDg1ZjVLak5BVEM0OWZwQjAxMlB6aXRLekdrT3lyNzhHWDhwZHRFViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782323357),
('BV4RsZHoci8xUjT61W0bqwXjsNXLsitJlU4p7JfB', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicVFqczllMTEyRVFPMVlzN2w2MEZHS0syUnNaNk5HcUw2TWh3NzZLUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWx1eHVyeS1hcGFydG1lbnQtYW5kaGVyaS1lYXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782305845),
('bVQkyiOGa93cYlPOQTijceTU6u5j5FakSOJgrEzf', NULL, '61.129.155.204', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 Edg/122.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicjM2ODExd3dSY3BKalJhdVJ4MEVSTmRkYmF2N1M0Y09GVkNmVU15aCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782425589),
('bwkkr5eW4p7aW9w87zWcnz2QddEofNIck55LAxZc', NULL, '62.169.20.3', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZWRVcGRrZDVhY0F1cUZnUWYxcHVXdFV2eDM3alQzTXdFRmZ2UW5uciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9Y29udGFjdGVkIjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560909),
('C6wDQ1POsYOJCQH5zdwbYnyP9qiRTgpLwNwpOkOr', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib1Nnc0pYYmZXamhGaHFCckVEalRkVFE3dW16VzNDWnJRYzExMFVQTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3NwYWNpb3VzLTJCSEstd2l0aC1iYWxjb255JTIwLXBhcmtpbmciO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782345692),
('C79O12ezZGvEaQkJ6qTXWldQkCDeCjYMSZgwwCFH', NULL, '185.222.242.204', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieWk2Z0xGMzBaNGx4RmR3bnZNSXhubHdzSDlraEMwZjNZeFRkNUs4byI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi0zLUJISy1BcGFydG1lbnQtaW4tUHJpbWUtTG9jYXRpb24iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426142),
('Cc4a8ISgUci67nYmnNhhd5gFMYld0krON7eKi2yO', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOWY0UHI5czU3dUNEczlLVWFCczg5YnhaV1dPc0dSeDlPSVFuZ0o0NCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9SZWFkeS10by1Nb3ZlLTItQkhLLUZsYXQtaW4tcmFqYXN0aGFuIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782573282),
('cCAU7HekG2ifCbJ57DiV334Y9XD9pjBZdN5wmxNa', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjRUZHBWN2E1UlZwZjZGclJlTmQ1OWxxUHpkRXdneFJteGtPVTQxUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9hYm91dC1VcyI7czo1OiJyb3V0ZSI7czoxNDoiZnJvbnRlbmQuYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731956),
('cCM8rftB92MdgrTyWsdYjPKYHbsv6D28fTYinpMz', NULL, '43.134.236.36', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFJ6VWpVV2xId2Nicm11V1FpT2dHek41ZmpWQjV5c2d6d3J3VWpFNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zcGFjZS1jb25uYXVnaHQtcGxhY2UtZGVsaGkiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782549569),
('CeGfPu4snHmCP0ZipHqjM250GI0wITQCLiiRb2w0', NULL, '143.244.190.107', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjVPV1h5c1ZUREE2dmFwa2ZERG1wVHlsa1U3T0JvZmlVejB1dGZIciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782455311),
('cgoQ8ScBaTvRCM8FfFzypkzkgWK8v0mcbaY8xPKE', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSGFiM2tObm1pak45RXp6akkxaVlYTkVEN2hDZUdtUjVwQkY5SlZMbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782750849),
('cin9VHx0C2lwF87tane679wrMNIH763QhXBeEa5O', NULL, '161.97.184.65', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYkNodmVETUtBT0NwNFdQUmpYcFZhSlBWb1FoOWlzUmNoNkRFWVRJNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Nb2Rlcm4tMy1CSEstQXBhcnRtZW50LWluLVByaW1lLUxvY2F0aW9uIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560910),
('cJ6dyGRrkiX2huTUXFFSMsCosQgAeMIlig2AXQJL', NULL, '34.244.137.252', 'Pandalytics/2.0 (https://domainsbot.com/pandalytics/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUnJXNTVRZ3BpWVZWUHZiY2MyaWpnTDBSeUZPZDBRcUxtSGdNWU9qbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782689246),
('clDddFYfA5D2mHr8pvWYf4d8CyplTPDCQxHuHAP8', NULL, '62.84.176.195', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibG9DTVR1ZzlJQ3FYMWtSSkJJZDVYbnozWkU0RjRXNDk5eWFhZkJDUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L0Nvcm5lci1QbG90LXdpdGgtUGFyay1GYWNpbmciO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426153),
('cN19JkiNgnxUOFl6S5Q9g0KgCj1v0SN2bZ2GFjDV', NULL, '23.27.145.241', 'Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMExpSkR2djBSN0toUHR1dGxRSjA4MERoeUZMWElsQ0M2elJDdjltbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782688574),
('crImggQ3Vj0f6POuEfkpKDaDXNZHj2bGkLA75eaC', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTWZ0MlF0eFFUZnZZNWxHaXFQcEtsWXVhRnlmMVRQbGJTR3l4TXFBdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Db3JuZXItUGxvdC13aXRoLVBhcmstRmFjaW5nIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731935),
('Cs5MHwxZ9NSbCLt4X5ecNZBy4fannOQCm2IazwUl', NULL, '192.71.142.176', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/122.0.6261.89 Mobile/15E148 Safari/604', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTFd1eEhuYkJBcTZwM1dJWnZPUjJzeEFCSTlSd2g1YXdPREFzQmlnMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZS1iYWhyaWEtdG93bi1sYWhvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782493267),
('CUwbpKD6Oci3Vy1fcTd6ExHt81L2Kb4Y1WFMe2sz', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNnl5QXNRWTNsQ3dzOFhqbFkzUE1wVURic2R4U0NoU2dKdDZGdVpFbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782280703),
('dAS5S7pz8BtVzenSRvm7twgVsTEeVrKim3VwupZx', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRlN1TUxDMGxGQVpUR0RZOGxyU1doeFVhY2p0VUlOYTJRVXRCNFpERCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782280951),
('DAyavTsycHlwEGw4y7R6BTVz3gojnw003CusIHo9', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU0FqdDE1aDhRUnU1Q0ZEdTBnYlBydTU1Q2tQa201TGlPNnVDWGN2SiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L21vZGVybi0yLWJlZHJvb20tYXBhcnRtZW50LWZvci1zYWxlIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782721036),
('db25wnF5lWMyYE5524Sl8XbYwrw6ntQVN3Qtd0xz', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3dQcmV0N0JrbWdVbEtDZzlQU2Y0RmZoU1pha2xISlZqekxFcjZIaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731927),
('dBACCBmBZk1R5ybzDvCLIpXLKLBiLaEh5hLH1Eyh', NULL, '185.194.219.220', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT1JJU1Q2eWlpMTB2Y0xpZUUxSFJYOXFFME1Rc1RjbFZGYTZNZE15ZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZS1iYWhyaWEtdG93bi1sYWhvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426142),
('DbbN7GR9I95SsbMDKrxVsTw7v08vLRLfwQoAUTPy', NULL, '188.236.98.69', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_6) AppleWebKit/537.36 (KHTML, like Gecko) Brave Chrome/84.0.4147.125 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUkk0Z2Y4RlpPbjFqa1BiTTRERVlib2FUS0FwS1UwdjlBdHVXQjJ3NiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWZ1cm5pc2hlZC1hcGFydG1lbnQtZm9yLXJlbnQtaW4tYW5kaGVyaS13ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782359558),
('dBDHwvOteh60AtQmSrWECKoQlAeUTZvZNEZhJCSu', NULL, '77.75.76.169', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaGdqMVBSY1dkT09QWWY1aFhtV3ZQdVFKY255RVNDT1JKZ2l5cDJ6YSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782515093),
('DENQk4iEh7j0A35UncXucKDtopuAA8lkHVj6C5iw', NULL, '212.47.72.52', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVU9ZUmxOS1NlWTlqWGluRmRkeGRReDd5QXllNXdRaGhpak94MFFOVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9SZWFkeS10by1Nb3ZlLTItQkhLLUZsYXQtaW4tcmFqYXN0aGFuIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560917),
('dhr0yZWkThgOv57fnRJaTiZ86CJkUKL6rCGUvC47', NULL, '185.208.207.253', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWkM0N2FDQXViZ0RHVnBhcFF6MVRpVDdDQjByeWQ5WHFzZmFOQW1qZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3N1Ym1pdC1wcm9wZXJ0eSI7czo1OiJyb3V0ZSI7czoxNToicHJvcGVydHkuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426136),
('dJyG2h7SeJHxYVJzpqNSd213oPmbAhQc4CBbkCYY', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieXhSTmMxTmVOWnN2NGZoYktlc1IwS1M0aTdaSkVpcFJkUWZoWVp6aSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2xpc3RpbmdzIjtzOjU6InJvdXRlIjtzOjE3OiJmcm9udGVuZC5saXN0aW5ncyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782354246),
('DKKxl2Wvo2b20sjIT3bbMUWO26w8oOGp0Nv7VSOW', NULL, '94.46.206.64', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoianVJeEtVeUE4QkhGdm1ObFp6MWFwWWp4TWw5UXVrWHkwUU9PRE1aQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782592763),
('DNuVJkjlyTtaK0YljaUkPJ6GsRiQmoGUCzI2dCAy', NULL, '201.141.110.253', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_14_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/88.0.4324.96 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDhMVDBENE5Ra3Q5bFJlb2liNndWY3RuZEl3Qm1nTXViUklCYkFTTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1JbmRvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782187827),
('dtn1y9nlTcBuZo5zYHresPMvnI6He3akp97Y9jOI', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFRIOEhQa1JZWTByREM1MlgwQkxtaDZleDFKa3kxQUQ2UEY1cVFUSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jaHVydS10cmFkZS1jZW50ZXIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731940),
('DUeXim9tBiYVUs4J1xgkfF8EhdnDUs0hCdw7mKp1', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYWtLM1ZhbkJKZkNWRm5Ua0VLSU9RTmRGVDBoTExoRnA0V3NDVVhCcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782212711),
('Dxu5re8QjL4xeXCyNVK7yQtBCHajsBE8JRFukm71', NULL, '103.135.135.86', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/86.0.4240.75 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRzJEcnVQR2FRaDR1WVhjQXgyMnh2eEhOc3g3VWJRUHRaYzZhMEl0aCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyaW91cy0yQkhLLWluLW5vaWRhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782662496),
('e39EDijLrPp4IcpWpRHjdq9SKGfIoCM4CA8AGYtB', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidzhiU2xDakQxbEJiUkwxcjFRVDdWb0dESjhkWHJMQnkzS0xkZ2pBYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1zaG9ydGxpc3RlZCI7czo1OiJyb3V0ZSI7czoxMToibXkuYWN0aXZpdHkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782399589),
('E7NXCcq7xPraeiwaYApkV5Mu739Df7YDBkoQ1Wnk', NULL, '192.71.142.176', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/122.0.6261.89 Mobile/15E148 Safari/604', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWHlqc1JSSUdvTnJudEY2M1NGdmZhZTkxZU44R3BHUHRHN1VmZXJ5RSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWNvbm5hdWdodC1wbGFjZS1kZWxoaSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782493276),
('Ea7ZA5g4Wk5vP6Vna8bHoZxdqOl7vpFS23rB8aFO', NULL, '147.135.213.175', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibzlaQ3N3am5PMERMQ0ZDZktwY0E5ajR1OHdtd3VVNWlieW56RUo1UiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3Rlc3QiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782667965),
('Eab7IASqnijuhvQLKEVhXc9axvUj4rMzpo225p0L', NULL, '79.143.191.155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGRUck5tUEdsdnZtMmU2QU8wdlB5Q0VnVlkyRW9wRHU5RlhZRndRNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnRpZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426135),
('eI3TuL3YfOZEucZvncIvwUY9KWVowgAnMc36efm5', NULL, '66.249.73.69', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaEpaWDFKcEJpaXR4cERLaG9kMXlxRlF6eGRuSGtUSExmODRENjEwMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1yZWNlbnQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782206394),
('El63tDBN0FhiriRCrSob0TuQ994jjMqLUL01NBoC', NULL, '162.55.97.171', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_2_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.2 Mobile/15E148 Safari/604.', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS291T044OU9iOTA2M2VMckp5aXRaRGp6SmpNRHJaUlBpc0RTOHhwUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782594121),
('eMes8I6pMt13Bwc8vCM6xlBOZc8oxWj2aQ4jim3o', NULL, '163.227.63.45', 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/87.0.4280.66 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNHQ1RHduTkU0NzhmNnUyZFhGYUl2YTlsdTExVlpKUUs1bmlaMGg0VCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3Rlc3QiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782810341),
('EpVa7vEf9JCZH5mn9KlzeNGH8iViHGzzeudgqipM', NULL, '114.119.132.61', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRWc5cGZTMEplMlBmQUZDcmlMak1ZWFk0ZTBGck9OdXRlVGtXcVNxUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWNvbm5hdWdodC1wbGFjZS1kZWxoaSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782281035),
('eSKYr5RbJvGzMcal1PWBHg4c9CFWTUVaBqrS7EQL', NULL, '51.195.183.240', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2Jsd0RzUnd6WHVRazR6YkpKc3F2dHFJQjJzVWJOcmRhN0luaWV3ViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782189253),
('EZ1JVA3sPDXqi8ccZVVvsJxWFTB5asnkBFysIXQ8', NULL, '192.71.2.56', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/122.0.6261.89 Mobile/15E148 Safari/604', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2JuM3NQV013NXE1MmZUdEFLNHFYZ3U5bE4xN1VoMnZ3UUJuU2VJYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782493262),
('F1IpLj8jUgY02s3cdgvtofj15EE9Gd3Z2tNewS45', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR2VPckk1blJ2MjJESTNoM0xjOXVBSHhFa0xleVhObHdIQzNqNVZsZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1jb250YWN0ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782447944),
('F5qfCzMEf7G3oGsiELbecwhdDtEOlFZGMnmM6RsZ', NULL, '51.195.183.152', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSzNIZExwWFQ4TjdZOE5VMkRPTjF6VElpTTdJdTU5b083YUxDRlhMSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782210987),
('f8sGRb0uOsu5aYS94NOY7fbMO0AGaoX9Ukr2gqXy', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUlSY3MyNnBSMkl4czd6TTdBZGpJaVNjem82d2YxMEliOGtRV3luZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782377018),
('fC4cpW7X0wrcKqpsABd4PWpFGFPDpcgPFFZNS9ZO', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNlZnVDRFZlk2dzNsTVgzUmROc2c5dzRzMlJBbkpydUV2YUQzaFdPeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782354318),
('FHgBnZGk712knLEdSaw3kVv2u7SvQbgqauuw4jgz', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUVVtcHdVNjJwdjd4cHM0b0RrQVVhSk1iZEdZZ0w5eVhRclVUYlRhVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTk6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zaG9wIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731941),
('fLM3qO5jH00YrDmprE3C7l4Cn4q0Dglig6WKghb4', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRFZGUVVVMTBJT1hFYkE2SmZKRm1TekUxOEJUMklTZXNnNWFpeFVLNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0aWVzIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0aWVzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782720787),
('FMMMg9jtdBq5nYoiVZBveERO7Wk3egvl8YGSZsEO', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTU5CTWNDMVRDMWZnbHFzdWdvRWJ6SFU2U2RYa3FIanV6Z3RtNWkzRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cnktM2Joay1hcGFydG1lbnQtZm9yLXNhbGUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731933),
('fNRZNGVF6k9yxOcR3ndBIbZvyzTBmPmq70E7YGjI', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTU91Y01haVEwckVCVHRxaHZSVXNGUjJnd3ZmNVRZWnpGT0RtNld3bSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782764205),
('FpFEvAC3qwpK3XPZsKTvQUgEDyrLPxgaN6g86iYF', NULL, '198.244.240.67', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjNGY2M0MWxOcGpYM3QycWgyVEFmN3ZiaUU1SmZldHpNOWkxc0NZVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782644302),
('fRxuUIGt36wPhtF8G8YhiInB0QfUbrONv9kwVskp', NULL, '212.104.141.90', 'RootEvidence/1.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVk5CQWFPS0RkcTU5Y3Q3MkdGaHpjSExYUE1FWEdFcHRpMTFsQXV1ViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782555162),
('fUhmOs1740MH3KXtfQK5bSG5euvr3Lr462mLgXoW', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidFhmWmUyU1hVQzhGYnBoc2NIRkJvQmhEUVFvVk5STVhHTGF1TlB4ZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Nb2Rlcm4tMy1CSEstQXBhcnRtZW50LWluLVByaW1lLUxvY2F0aW9uIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782705651),
('G3aeRyzWwpWHi9xldZVxYtQ5QqFf0JhMrH5oaJXu', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNTR5bXB2c1BHNVpFOXRQOENLN3FQV1YzckxzY0o3bDgxOWpDRk5JYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1yYWphc3RoYW4iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782479304),
('g7WNU4ZnzpOTdChItAgJgA7Hqo6ToVY3ZC3cO5Cr', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibjY5YldsQjAxWTByeEpaSFl4alp4aTBwSUNPeEVXNVljdE1DZVNCMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9SZWFkeS10by1Nb3ZlLTItQkhLLUZsYXQtaW4tcmFqYXN0aGFuIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782550211),
('g7zWwFPjHJJ30GivZbk1nKzK6CRjdeM01ti40lhP', NULL, '188.113.206.71', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.4896.60 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUZLcjd0dWJqcmc1dFdVMVQ5ajdkWDZpYTkyQU1OSkp0Q1pOTHlNUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZS1iYWhyaWEtdG93bi1sYWhvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782631835),
('gaJ0fq8hojWO6sXTsmSLyozT2L7ycdvdhPwT0S0X', NULL, '31.220.84.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQzFkdVFreUdWcGd0cmZnYjU2ekFRU21LVHROVGlyWW12ZWRNZm9lUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNob3AiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426152),
('GCzhii6qpUQUFtdbqeGLx7mpBu7HjBZlGd4hbsrj', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibUFEaFBmVFlSYk9tUEcyMUhpc3dnR3lHaHhpYUJTbTFFMkJGR3c5SiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS8yLWJoay1sdXh1cnktYXBhcnRtZW50LWFuZGhlcmktZWFzdCI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782651769),
('Gemxyy3lNxV779tuUxpVwsXdBW4uze1CUhNR7XvP', NULL, '212.47.70.155', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibHJ3SnVkYVd4Sk84YW5PMkZsUHRzN2RmQWRmQzhCRWlvOHA0eXRXRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9vbWF4ZS1wYWxtLXZpbGxhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560918),
('Gew2IIYMBCbbVgLnR4V5XzaLOyVPlIH3ReQu6LFc', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidFBmOU95eGppeGRINXRUanBvV2dlZHdDUFFyamREY214end4VzdNdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1zaG9ydGxpc3RlZCI7czo1OiJyb3V0ZSI7czoxMToibXkuYWN0aXZpdHkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782484107),
('gFB5okdR2zuTEg6cvaUylNBEnAczneAUbNhHmFmG', NULL, '162.55.97.171', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/107.0.0.0 Safari/537.36 Edg/107.0.1418.', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibTNxRXo3eG12d21acFU3c3BHRVFNeThPNUZqaTFPcnhSM2VQVXBKUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782594126),
('GHYh0VjMNASzMEPzjZJggcZeZrV83dZNDI9OkjO4', NULL, '23.90.151.38', 'Python/3.12 aiohttp/3.13.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYmdsNzVQWTlBUm80N2l3Ym11TFVzdzM3Q2pWRlRPVmxoSDlYZ3pTbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782422679),
('glwE6ZUKZpGRM4Ag1NJUldKHz9O1gxUrnogLB8bg', NULL, '161.35.46.236', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYllMeXRtc0oxVHJDaXJXWnZsTjNRUUZmMmJhQVBWQm1RUU9MRGhOZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782648859),
('GxSbhgsmRaMbaHKqR1EBo6eVBnxgQYANWJqaBZQD', NULL, '186.189.96.212', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/86.0.4240.75 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWjJMZ3dZYjFwMXNsSUdYNWtva3QxbFZ3UUlXdlZ2T1JSYjM2VU9aUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1Jlc2lkZW50aWFsLVBsb3QtU2l0dWF0ZWQtYXQtR3VydWdyYW0iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782702342),
('GYYwyuir6ShRTv8K0Prxdgm3CelDuyAnS3Cni1n6', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNTJ0RndHSVhiNTJtaUVIa3pYS3hzTTF4Z2hQQVcxUGtQSWlMOEJWRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782777296),
('Gzk5FsQmJL7cTEICQawYXz27n33yHnrFmGaFrk89', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUDZncm5rcHhMaXVQZkJzUjJnT0UwSjBPREo2MWxSdlpMMHQ4TU0yeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Db3JuZXItUGxvdC13aXRoLVBhcmstRmFjaW5nIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782326502),
('gZOuOtYxlgCrauYyoR4VsoVnLuD6alTYct4y4Iou', NULL, '84.247.140.248', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY0FkN0F5Y1Eyb3JnRFFZQXBvN3RWQ0VnTWUxZ0RDQVBGRjMzYWtHSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi1WaWxsYS13aXRoLVBhcmtpbmclMjAtVGVycmFjZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782426147),
('H2tB2Yo9FXMMdvwXNgfjxkfoLKySkDvECWyZdls4', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEtCYldYWWVyZ2h5eGFQRUpwYUxCdThjaHhXWE9VZk43Tmk5aGlYNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jaHVydS10cmFkZS1jZW50ZXIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782784978),
('h3cpSLCA5sUhiOqn6q2yAYh2iNuFcQTaQtAhfDYX', NULL, '103.160.213.178', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibFBGc2I5b3NGREhYbllhQ1dYSkpla0RTenQwWU5kZHlPNGNEVTZSTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782510926),
('h9JrztfZ3pGYiOERLTADzEuPU2bRVkR7OFnFc37q', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTm8wQnJldXZ2UjJtdWFJTFplWkJYUXZta2JpMGxORURnWWxOSXFQYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731953),
('Haa3dCYG6TUQhZPFUr7j4hrSAWF4sT7VMqZ5Fl8T', NULL, '178.238.228.80', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibFpUWU9TaHVyVng4V091enp6bjQ3THQzTW9idTFyM3FUTGRmc0ZNdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560895),
('hCHaGTCqalZljOM7cKs4yzG9z99uoo5uuj8hvKyq', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjlzMFhyOWJFMW1lSnpLZjRsOERDc2hDR2g5UXhIYUkzY3pnV1FjVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS90ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782229374),
('HFP8WmTG2gltMvCVCYHlZySLCXVon9XyA8bVLfN8', NULL, '43.172.198.124', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieDJrTW43bjRFMWU0UTZZQTB2QVJwM0I3Y2V6REpFcjBVbFlMTXVwTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782540689),
('hFX5Dh6oiAy8cGXC6lEo4FV9Anx1wSy3gO4iDOWw', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTmxlbW1pT3BOaEYzUFZMY0RPOTVVM084YzJiMlEwOGx5c1BpSE9BMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cmlvdXMtMkJISy1pbi1ub2lkYSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782299491),
('hg27XviZxdQIojtRHwTXBuH0I9FiaRhaYFLhG0p1', NULL, '66.249.64.110', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGNYNnNKQU9tZXlYcWMyM0MzSEZuV2V5YjVvU09SVWpuT1l0WVhybCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9hYm91dC1VcyI7czo1OiJyb3V0ZSI7czoxNDoiZnJvbnRlbmQuYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782337195),
('hjgeyk9kgxgJuqBmuvdCPynUDTjWkBgon2CmdBNj', NULL, '13.216.227.78', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicUp1VjQyaTlZb2tNNHAzU2FZNHRRb2pEQnp2dFZJOVdJQnpONFVxNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782535840),
('hk8ExFYzFY3t71sAy0wJnnnFEC03CGmlWUDu9xPc', NULL, '212.47.70.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUXdYWndOMW1tdjcwdkJXNGJnVEFMZ3A4MzhYZnBoem9KZFM4eklyTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9tb2Rlcm4tMi1iZWRyb29tLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560914),
('hlCNZx8jpVr2Ph37OSMA7l9qMwAnv9ZSJVYdXQaV', NULL, '14.165.237.197', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Brave Chrome/84.0.4147.89 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQlFFNEN0d2ZmTTlIbHQ1TUp5ZE1sVWtwWUNQMnBObGVBaTlUb2taVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnRpZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782629957),
('HNHU5jBuFwvXtKbHCdWMKqMXTBFCvkNjOrHlXvQk', NULL, '101.132.116.96', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko; compatible; BuiltWith/1.4; rb.gy/xprgqj) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV2xVQll6RHlmd3F1OFJFcnJzQjJJOVdxTkdrTVpxMDVKTUZSN01JbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782556734),
('HoTDw0CJTxs8vtIsohLRinmqcuYavXt1zs0MWFJJ', NULL, '212.47.74.166', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVnJ1ZkNkbDAzQ1JUR0hMN2J6ZHc2Y0RQSkp3b2F3ZjVNd2ZzaGhhcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9dmlld2VkIjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560908),
('hQFoW9EvtBNyrmxPnHcbatNcF5dHSJi00v3i3f6r', NULL, '74.7.227.49', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidTdMMjFWZXJLYWlpWGZqRTUyNzRzTGVkdHJBckFGRWxBdENRcEYwYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782333528),
('hQIg9PAkQoQIgO21J1JNRZvSHKS2OBSCBQDd0IST', NULL, '51.195.215.149', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVUszcTlhc3hLQk1VUlFXNGN6R2dVNDFRalNjTG1lWXN5MmVuZWxkMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2xpc3RpbmdzIjtzOjU6InJvdXRlIjtzOjE3OiJmcm9udGVuZC5saXN0aW5ncyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782214324),
('HRL0okEi496oTDXp1gCi6nTVFgi4R5grabnJAiCD', NULL, '79.143.179.77', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQnJjano5T0t6cHFBMHpGOWNTVWZ4TWdZbUJ2R20xTHRDQnBDUThwRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9cmVjZW50IjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560905),
('HRTj363oYhoBQEWvbsUtFA7H27U1UDkXY0nUHSN4', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVW43dU5UN0JqZG5RY2FnOE5tNGppWmU0NUdUMzBRdjBUVElCbE5rayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9saXN0aW5ncyI7czo1OiJyb3V0ZSI7czoxNzoiZnJvbnRlbmQubGlzdGluZ3MiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731951),
('huBKgRLkI1GwetaWeug5r772iJKz64zZz3uEmqIV', NULL, '217.60.241.46', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieWxSeGJjM2UxaDBXaFlVaFZURUxpNXNpUnVQakhITG1lSVlrRGZYNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782419781);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('huVR86bqYQKQzqXqQ66pt5BMKZgnlHRC98nTP4N4', NULL, '217.60.241.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNzVOTDJaT04yT3JTZ3kwOU5obXJKanpNdUtRTmJmWjViM3R3V0FqOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782480230),
('Hy2zcYBePzlgnNHyAMCVEvJpgTxj3ML15otZ8ava', NULL, '34.79.125.197', 'Python/3.11 aiohttp/3.14.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ0xJV1p3OVgxb0RDZWtZOE1pZnloMlBsVGxMYXIwOWtwTzJyNFZ3ZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782308678),
('HY3fO4IyRm9Zqoh3ooQRYuxuuMWM0wtQeofqGZ0o', NULL, '212.47.68.147', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZUVIc2lpMzlGT05jd2pOUVRFZ3JNVm12Yjg2QmRCMTlGWXZUMjNLTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS90ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560908),
('i1TcBJsW0c0DghCrQPGNhoaNj2qbzJAuTixnO0pi', NULL, '178.238.227.39', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQThNWk1mM3pyTG9GRGpxZmcwMlpZVWRLekZ4YTRuc3hmeWViSkNnWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L09mZmljZS1wYWNlLWZvci1SZW50LWluLUN5YmVyLUNpdHkiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426152),
('I4qaTjJHysvuMcezntNxb3fdN9a1ET43FXswvWhT', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMmtjcVRGVHgzMHhSVnZLWUZWT1h2dktwNGNRVXd0TmJTTEhzOTFnayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9zcGFjaW91cy0yQkhLLXdpdGgtYmFsY29ueSUyMC1wYXJraW5nIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782267070),
('i574kliwWNQ5tT1tSKoAqdJEgyKv4DSl43c65omV', NULL, '173.249.53.222', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicTdmVDdHVVEwNjlqVGY5UDdlaUhLSjAzNmJ1SXlVYVVXM3JXNkJyQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426134),
('i7kh2TVBWW7hj4h4d0qjIiGT0WkFgGv16ADls2rC', NULL, '177.10.9.72', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/80.0.3987.132 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUW5mY3E4SklnNVRnME5uMzcyUHQ3dmlQdTZCdVdWdXhpUWM2cDVZZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782736907),
('I9x9gE1vW6R1hSSaxXbVvrgZj62FfjuRDAYMiHRa', NULL, '86.48.0.254', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFRrNkRUMEthaU1vN2dKUWlBM0VoT2syVW94ZlNsV0o4aVZ0OW90NSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1jb250YWN0ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426141),
('Ib5aOkgystkiapwWZ81M5ZNhOAy26dOpbMbekvi1', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHU5NU81MkY0dVlLTFY4VlY5c2J3NUphTnVsYjBoZVhiZHBzUnkzMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9c2hvcnRsaXN0ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731949),
('iEELf4ylQLhp98UgDhzf0EOb51OZwxi5Bjdr8YDR', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNWM0Y2h6QkhzeVlJaWY0WDhKSG9uVjg1VjRqT2Vzb0pPRURQNGxNViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1yZWNlbnQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782480959),
('iFY1HWmeBWOEIXxwxGN6ydQ1rmBT9QNSL5OEJVM7', NULL, '129.226.195.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWnVjckZVQkIzaVA2OUVhbGlpZE1UYTRVUXEwUjRuTnhERHVpaWYzQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9hYm91dC1VcyI7czo1OiJyb3V0ZSI7czoxNDoiZnJvbnRlbmQuYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782550780),
('iqXVmnjsHIIxkVmNPfWzy4DC7VEkkTA6WgIPhPD5', NULL, '77.75.76.169', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOG1BN2tnWTc0ZFhHUU1YRWsxaXlld2NzRjUxYTBBbVJJZWZmcFd5SCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3N1Ym1pdC1wcm9wZXJ0eSI7czo1OiJyb3V0ZSI7czoxNToicHJvcGVydHkuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782515091),
('isGCViPNecQplQ2gEuwde42VxJTmJ6QZucpbd9FZ', NULL, '192.71.3.222', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Viewer/99.9.8853.8', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZVRjOFJzRnM5VlU5d3FxQmZyeXJHYU9GajZrZjAzVVk4RGhYa2pGNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782150120),
('iUlih0hKGTEQe8dkgqoyQJy7c9e80ARXsiqmK7IL', NULL, '178.238.234.162', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVDNXaUMyU1NkdTFjbXo4WnhyWktZR0V0MkVVWndJVDRVN2c5aEE3diI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MTk6ImN1c3RvbWVyLnByb3BlcnRpZXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426152),
('j8p060hQjFPpUmOwF6j671X6It9AC5837xO7BbLw', NULL, '212.104.141.90', 'RootEvidence/1.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWU0zVGFJTUVlZEFuU3NtUThRTGlOaTRGQm9GOWxRdjE0MnJ1WW9JciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782555487),
('JahzgUgWUE31IxjP5jjTod90oKtxCvy2UrqweV0y', NULL, '80.241.219.211', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMDdhd1JIaklmcnE5OGdUMGpEWUxvSDU4RHlkOURtbks4UVJ5OVFWcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jb250YWN0IjtzOjU6InJvdXRlIjtzOjE2OiJmcm9udGVuZC5jb250YWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560903),
('jB4oWLammwkRoATZworBnouRSIYVF7xPOGPbQ8Vg', NULL, '158.173.21.176', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/103.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQjk5YmNFdHVmRkRoRmtmZzVubXRQR1lLa1lMZ0FLVUdSUlJBRkNrciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YToxOntpOjA7czo3OiJzdWNjZXNzIjt9czozOiJuZXciO2E6MDp7fX1zOjc6InN1Y2Nlc3MiO3M6MjY6Ik1lc3NhZ2Ugc2VudCBzdWNjZXNzZnVsbHkhIjt9', 1782684114),
('JcoQCMXpZ9aq5jitPVpS1vu5FTkKNjadXsi5bSBa', NULL, '80.241.222.226', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMDdmemI3UTM4bnE5bDB3ZDJtanpNTzU5MUNMUnVlMzlaMmRuR1NISSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9zdWJtaXQtcHJvcGVydHkiO3M6NToicm91dGUiO3M6MTU6InByb3BlcnR5LmNyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560905),
('JFQfE9AALRlrKt4YTJjcKTAHzJbOWP0OCciZTgKd', NULL, '212.47.71.64', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidVhPQ1F2Rm5UUUZBSlppWlIzemJsdXlMUjllUGRFREpwT29UckgxOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWZvci1yZW50LW5vaWRhLXNlY3Rvci02MiI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782426152),
('jHDUnasko1lIQEiaC9cqASOiHSXkaQBq7uLm8mla', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDBLV2Q0Ym1MOUFZa1F2QjZYQ2l0N2h0Y0ZiRXE5Vm5BdkFqemVIMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzQtQkhLLVZpbGxhLXdpdGgtUHJpdmF0ZS1HYXJkZW4taW4tTm9pZGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782281118),
('jjvrpjPVHzrynYuWFgWtP8EjfOTugKYq0msRgils', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaU5KbTBJNFVzS2l0RVhsY0YxamlXNWRxZjB1OXNoVlVFQkI2NE1JSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9vbWF4ZS1wYWxtLXZpbGxhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731932),
('jogvcJloDnRHMt42SwHhbkgDAti6Aup7Q43wYj56', NULL, '212.47.69.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic2t1ZnV0bDBTd0NuVk1SeFh1QTNUdGlHVDVvanl0R0JWckw3Rko4VyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9zcGFjaW91cy0yQkhLLXdpdGgtYmFsY29ueSUyMC1wYXJraW5nIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560915),
('JRdaLU5W9uuWpZOluDmwroxs0IvNu6JA2Ys2ur1U', NULL, '213.136.67.234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYmJpZUFtVkNuRDdDQ29RdWw3YVdWR2ZUZ2pQMDE1OEFvZW5lak5nayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS80LUJISy1WaWxsYS13aXRoLVByaXZhdGUtR2FyZGVuLWluLU5vaWRhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560915),
('Jtf3ecjxKPaKaSBnZZdx8NFvSQse00XWSaGXoQfR', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY3lNSXdlYUx0STlldW9yY1k2Q1Mxd2czcmJIOFdzRWxYWWFRZ2JQZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3NhZGFzIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782208635),
('JthHx8mep57noHo4a4t2eaSF5SZ759iA7AwtBhcQ', NULL, '35.153.7.64', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid2hST3V1U21lUTgwVExMT0k1cnpBUXRwTEJRd0hHT1FTbTZEUVEwbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782212374),
('jYuWfEi7RMwOFk5wKAHCY71MAFLyhPRFBGdNGeKa', NULL, '158.173.75.185', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/103.0.5060.114 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRWoxdE9ueXBLc3NYeVpCbUtoSG9NYWZGY21RNTM3ekNSQ0gxd3FYOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YToxOntpOjA7czo3OiJzdWNjZXNzIjt9czozOiJuZXciO2E6MDp7fX1zOjc6InN1Y2Nlc3MiO3M6MjY6Ik1lc3NhZ2Ugc2VudCBzdWNjZXNzZnVsbHkhIjt9', 1782347994),
('JzkOshRLIezk3VXhfMy89dlxinZqYEjEYY5APBM5', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibHhIVTZQWm1INkZ0ajdwazdpWXVqc0lKaXJEN3VRWVNzYnFlNnhjViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9dmlld2VkIjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731950),
('K3gDwBiCWyQbzxd7SI8uYGltPQXWWoeZygbZJeOJ', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV3FIY2FQUm1meHlzR29raFpOS2o5dFBKelpobHpuQ1NBSU5Zd01SSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782257040),
('k3hVnej7CnFsDBAEqqezNx6Ot08EyZ8s0PR7YlBA', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoienJTVkpZS0lVMjN4OVBycXRPMGdNM1k4cm5CSFo1QVc5b0NRTkF0dyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782128982),
('kGKNyAW9wx5euoS4EU5i7h3sPITyUKHHO2n8ZOtZ', NULL, '66.249.73.68', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMG9SenhEUnROak01THlvVmtKRFRJdllQZjB2bml3YTRVWVQ4TlJxWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782695741),
('KjwmBPsQ3iO7sXommzMcE3h0KGGT2E1oxCk1qzBR', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibmFUMG82dWNveVlaNlRHZjh6bEp4Y1RTRmFEQkRPWTNPT3hEUzZFRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9SZWFkeS10by1Nb3ZlLTItQkhLLUZsYXQtaW4tcmFqYXN0aGFuIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731931),
('kKJ2cmCpFFBP3sXVp9WFd6sHtRnOIU0aaQqGMPUy', NULL, '37.60.229.217', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMlZkMVVqTDdQSjdBTDJyTjhWeHdZTTZCZ2MzYmVQYklGdkRzWjVjWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1yYWphc3RoYW4iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426148),
('knCtUSAwAInAnXmyJUV1ljp1BWlvcU6FdUjRwEOH', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMFE3UWo1MWdob3BpUlJQWmdHZWtENm43V2Rod0JSUGpaVk9lNzZSayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9dmlld2VkIjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782646686),
('KPllFg6vEmS7lZTsBV1aG8vcmQXNbCkipWCoDK2g', NULL, '14.176.92.146', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_14_4) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/88.0.4324.192 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOTNMNXdQcFE2ajE4aUk3RW1lb0c3SE9aaXhhS2pJMTAyeExXRVROSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1Jlc2lkZW50aWFsLVBsb3QtU2l0dWF0ZWQtYXQtR3VydWdyYW0iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782798931),
('ksvNBD9wuTQMOLyS2jieTgRXyqkYFTvu0LtrLMSd', NULL, '37.114.144.144', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/94.0.4606.81 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTzQydm9jVGpNejd2S3lWM3BobVE5Nk85S09WaTlnU3FpMlgwRUhKaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782187786),
('KVkgcLu8bIdjuFfNhPEo2s7M7irpnh3AJ46LO1Uq', NULL, '77.75.77.17', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVWIxRGYzVEw5SGNSTFdBc1AxanBEcTBZazJIUjgxUTZoclhva0pkZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782472334),
('KxbZbBItpUR9HqTsMRyg6NRb5kfGDiBl57IW5MUs', NULL, '18.201.230.136', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0gzUDNraWFnUFJIdHNDRGhwNWszMFlPNkRNUE1MelpLUXpUYk1TaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782567610),
('L1etmYYKc0mnvMk7c10ix1gl1SGHxUs74tm7y5fx', NULL, '159.65.89.119', 'Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTzRpc0U2VU5pdm9nRVh6WnVPaUZoZWFOcHBqbHN4ODhHWGZkMGxBdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782309952),
('l68xeu7xvYaWu7GPo9PGIaAJPm2m89HGSSdAcjaZ', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSUczb2lGVGpDNWZxQzliVG9YbUladTVyRHVyMHBQWk9jdTRVQkJyTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzE6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9PZmZpY2UtcGFjZS1mb3ItUmVudC1pbi1DeWJlci1DaXR5IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731931),
('l6ruk96HHUV40N72lngozG8yM1lEZ6t6C7NAdU9X', NULL, '95.217.33.120', 'Mozilla/5.0 (X11; Linux i686; rv:133.0) Gecko/20100101 Firefox/133.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNGdxdm1vdlBxdmVEb0NrcVoxbVk1Z21NVDZhU2lyTGVFcm1hTVZEZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782456088),
('la7mIVZzsgiW6zQ66SvYbgfMwefaki3H1VIQUHlk', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoienJwTHBFRzB3YUY4MFZQVk0waDAxaVk2RHRnRExiOXZQMWQwdU5wNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9vbWF4ZS1wYWxtLXZpbGxhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782568498),
('leTwaJGmLxqskzs3lK41388IA9Mdz76F50pbn7Wc', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid1JPUHNSSHd4TzZQR285SFhmVzlVdmJ6Qk5IUFhkS2xYTWR5VFVrQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cnktM2Joay1hcGFydG1lbnQtZm9yLXNhbGUtYmFocmlhLXRvd24tbGFob3JlIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782548466),
('lfjaCvVMBFXOnHQFthc3HJk0ELgrG4cWOD4a2sxw', NULL, '114.119.132.61', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiazcyZ2o3cVdoRlA0bDVscnpMbjVnNXF4TFFVZ3BzOFdkZWFkeVRqdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L0Nvcm5lci1QbG90LXdpdGgtUGFyay1GYWNpbmciO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782305762),
('ljGoPmHPtSnEx0quXxO9jeT0Tbx97USSAnqohdJl', NULL, '178.238.229.171', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXU2Z3lyc2dnWmdINWROejVXSTJBR1hQdkgxOG1BVGxobEFmQ0lTcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426128),
('lJkQ9ua9tkNESJaMKMzW2lFlNWlNrtW5Y8d3FvjH', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid3hzNFRRR1NBQlRnNW10WFViSUp2eDJ6NUZsVVBqUVQwY1dDZ01VSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782190393),
('lLmVW8LtNQvFU5lT3pkH6MV47cC42SdxMEcAFtFO', NULL, '178.238.230.205', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibGdQN0U0NVlYcDRjeGtLZXM4U2RBanc5N2pKZmJlb3ZncnE3bk9lWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L21vZGVybi0yLWJlZHJvb20tYXBhcnRtZW50LWZvci1zYWxlIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426142),
('lNos8fttkdisLWrXXRMgOV8xYJjpNnMb5q9irQzm', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWtiYVE1WkFZNDdaVlRydmZqQ0xYcnhiUzM1WmVtZ0dWOXRMMUFYQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnRpZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782783784),
('LQ2ZchYFo2Ge4y360we5BmUKmroFUB8AqqoSmXin', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM2xFczQzMm1JS29BTVRJMmhPQVgzQ3NlZmNlR2pLcWFGREtEc0pKQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9saXN0aW5ncyI7czo1OiJyb3V0ZSI7czoxNzoiZnJvbnRlbmQubGlzdGluZ3MiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782505851),
('ltmxYWQefZFELletqtb5kh11Mad3B3ZavWIVgFU1', NULL, '62.84.185.67', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjVaSU05VndKVUlGWFZIeUN0NFA1TFNBMWlNQVZWcXd1ZnBDenJybSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnRpZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782559685),
('LuOQV5epNzySYGfusTZRuuRuwsSEY45PA8Pt2VYy', NULL, '45.132.158.199', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOTV4T3J2REo2VTdFakZncktHa25lVDFMakFyZHZ6eGRxWm1qdFAxbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzE6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9PZmZpY2UtcGFjZS1mb3ItUmVudC1pbi1DeWJlci1DaXR5IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560923),
('LuveV482LRqCGcGxUFn4ZQzzZ2Un4233xbJVnU1I', NULL, '45.88.189.230', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWFNPOTJkV3gydE52dmtYYUVtZ2lLMzZid1ZxdUpKRlJYZ3FTVzdxWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9hYm91dC1VcyI7czo1OiJyb3V0ZSI7czoxNDoiZnJvbnRlbmQuYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782560897),
('LYahvF5xKn7iLMayveL5FtJNZwGI8CkNiWYja3aR', NULL, '101.132.116.96', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko; compatible; BuiltWith/1.4; rb.gy/xprgqj) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZmtCS29QTzF3U1UzczdrclZtTlhFalgzdHd2RkhBemluR0x5MWFIOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782556726),
('lYVxiq12RkugejJ5ppx4Ytv0AMS5oLQgdNqQlz7H', NULL, '178.238.236.85', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoienVzVDdjdHhvOHpRZXBHdnJwME9yRzNyUDBCc3ZCNHZpS0ZoaUEzNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L29tYXhlLXBhbG0tdmlsbGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426148),
('Lzaua8jQEhEkj3oYP1wyQogd54EMBlBLNjzMzwSf', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib013c0xVWEFBeVBneHVIUm1NNW1xdTQxMWVzVEZqT0pBZTFrdTQybSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9hYm91dC1VcyI7czo1OiJyb3V0ZSI7czoxNDoiZnJvbnRlbmQuYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782229536),
('m1kvf5FckyGqJCjFMDNwRR4N2DIv7uqaLUvu4Lra', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicXFsR2tPcDZDeUZSRXBoUUFZUEU1dGp0eXprNmNTdWpnWGJiTE5ZMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782704684),
('mBC6edy8mpmTIwyC9x5Zz32VHhZJMNrwN8ftmcLV', NULL, '190.250.84.228', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_13_5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/67.0.3396.87 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1lpcWhONDRIWGNWeUFaWHFaTEt0dG53S3lNOUZKWFZiYlNUMjVjeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL21pc3Npb24iO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLm1pc3Npb24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782615498),
('mG88wKGoLVU1bY71DFZ7W0Q9cVhmYMigrVA7Uhzg', NULL, '52.73.245.39', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36 clst-pab', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaENmVVRHNFp5MmE5V2tVczhYM2NoU0RxZXBxMW9KM0RnWjZYUWNoNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782319445),
('MK5B1JUZ3oGeVhpvTWB9mSPyJe2v758zGBEImj0C', NULL, '194.230.233.128', 'domain-discovery/0.1 (+gibses)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSldHYlR3dExEbmJHZnBtZ3dFS09JRjJxQjYxS0NVZGQya3F3OFh1cSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO319', 1782437044),
('MLE9AUeSc0x5m3iwdWGnjLhy63dp4mtO6DlsRZA4', NULL, '213.136.64.254', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY3BjS2Q4a1JMeGJMTHFKOVAzbkczVE5jUGJCR2h0ZGI3RTk5MzJYcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782426149),
('mMsKdIhx1WiDYOWg2JyfMoF31yB8r59DY7d0Gl7H', NULL, '159.65.24.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaFBxQ21JR3J4c09YWDNMMEpIMUNobjdwS21EcWUwZ3IyMWdyZENRNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyaW91cy0yQkhLLWluLW5vaWRhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782715726),
('mNEjDE42vcb7jXBlEe7E74zVlYVQxS6dHaPR8vul', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZEQyRXA3Z0Z1SHphd1B6aFVHZXI1V1hhc1pTd0RpZXk2RW4xbTFMWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Db21tZXJjaWFsLVNwYWNlLWJvcmluZy1yb2FkIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731937),
('mRIfPU2YN9Sx41uhz8Jrbtq1BU6ENKMUJGYB7RbY', NULL, '80.241.221.200', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicHpnQUd6SDhnZURXcGRtS3hwR1ludlJPUU9OckdCYVBCWmVLS3FoNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cnktM2Joay1hcGFydG1lbnQtZm9yLXNhbGUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782560920),
('MT8c5N9NeuA2k5W25WKUd7pKc9IDeCmePwTYgIYx', NULL, '156.198.250.131', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/79.0.3945.117 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZWRFc2hWOHdpdUNqZmQ2MVlVZ1hkWVRsZ3phOWR3V0lRRFpGTERNbCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1Jlc2lkZW50aWFsLVBsb3QtU2l0dWF0ZWQtYXQtR3VydWdyYW0iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782274433),
('Mw7AvDdZzQFCOuQ7dIxNl5N3Blg0fOvpFEMyxNvy', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVElPT2pTYmFQbXBHRVpiamh0S1JXdUVZQUh4bERsb012VEJzSzJKNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3Rlc3QiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782272346),
('n5Vge4DIM1afHMNJGAacAP2UZppayCtrkg6wiCTE', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM0NHa3Nxc2p5clZ6MGp0V1FhSU5HcEtYeTVsNGJ1MDFvRVhzRUpMcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9zYWRhcyI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731926),
('n80wAaFzwx1y7sN8DkdFDL6sjV8Shw69jmyBjJWc', NULL, '80.241.208.70', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSmhqSEQzcU5VQmdieTQ1TEdMT3BmSW94SzFtR005dGx6bFpoSnQwbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cmlvdXMtMkJISy1pbi1ub2lkYSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560919),
('N96Vy0a15hzs1SO6hBVKhB58EDOW4T7KhMWkdKyQ', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS1NTY2xEME03Q2NFUkRzNDIzQ2FsOVNwOUZEajBhR3B1ZjZKQm1aWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L0NvbW1lcmNpYWwtU3BhY2UtYm9yaW5nLXJvYWQiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782785065),
('NbvCt4xm4cYDG8y2POs2a3UzYCN2YGOtWNNKdpkz', NULL, '192.121.136.190', 'Mozilla/5.0 (Windows NT 6.1; Win64; x64; rv:109.0) Gecko/20100101 Firefox/115', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieFdYUFFCaDQ3a3h3U1FKVU1uUUFVeFVUam4yUm9wMEtrbDFORmpoUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426580),
('NEyk6aSZBFGycqYDVN97DKekrM0AqXwnpyT2hZtw', NULL, '52.167.144.19', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNlV5NUFNRmkwSVlteFdDMmxZM3BnbGprQkVnc0hzVVU4YVpHZkJXNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782187009),
('Nf22vKxPJTS6wKxXEdNkl5Xfq72hWZOEtRTrW5pT', NULL, '66.249.73.69', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/99.0.4844.84 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieGt6WG44NkVWZGY2TXZZVmE5d0V3QTdib3VqbU1kUVMwaTc3OExiUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782695740),
('ngeHtnNzdJGE3naJGUJXXCgkCBC83Lygvo5sqBtc', NULL, '66.249.73.67', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUE3dndsamZaVmxTMWRGQ3BhWU95MFlCWGlOenRXbzZaQmZnengyWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1yZWNlbnQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782208764),
('nKZot5Fzc8TuBfCtfhXgxOIlRoAaXXuHVr4KSxP7', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia2FybmgxV3lHczNDNEhxNUxITll4WjJUSmRENVc3bU1QNnVzdDlDNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Nb2Rlcm4tMy1CSEstQXBhcnRtZW50LWluLVByaW1lLUxvY2F0aW9uIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731933),
('Nn4g2PYtoQCXV9tPGWBTbfox2mxORu243THcIbdg', NULL, '52.167.144.229', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMUY0czR5SlBUdTVEM2dJcE1na1ZKWGpNam9iZjh0VWtqVHlKT1lvdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzE6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9SZWFkeS10by1Nb3ZlLTItQkhLLUZsYXQtaW4tSW5kb3JlIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782128995),
('NoxcZjE8kw41urE6sUkic6JnVCBjjIUnDC822tKD', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUUJrZXVCNkFESzBKa2hkOFpUTkdMUXIzUnY5MGlCN1QxN1FCdTJORyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NodXJ1LXRyYWRlLWNlbnRlciI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782579008),
('NP8GMASfqAsvuNmamVZzmhouQVwaX7vF5p8TpHLV', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWmk2Uk9RejJBbE1LT1c4RzV6ZEJ2allVRGV5bjFGckdmSlBsYldaciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3NwYWNpb3VzLTJCSEstd2l0aC1iYWxjb255JTIwLXBhcmtpbmciO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782783699),
('NPct3Q58VTAZci7ltTeNUyLAxeCcmeL5rxiNwqp2', NULL, '66.249.64.109', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVVB2MWc2cE55WHhVN1ZxbE9sQU4zWkZXT1NBUXBZOFFhWFE3dmwyTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782219987),
('npO2IeEktqLDkqCJjUvHAeYBrxnfYYXHaK1l9UeK', NULL, '38.190.144.87', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/102.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieENuYTI3aHpoYkRlSVVhRUY0ZFJJalVHc3VIR0Q1NTJlMWFGYmtWVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzQtQkhLLVZpbGxhLXdpdGgtUHJpdmF0ZS1HYXJkZW4taW4tTm9pZGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782766384),
('nSA1FdKJvpRH8dLCN4GwikHAtIsPvXyVb1lNY3Yo', NULL, '178.238.233.97', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHJ2b2hXS0ExSlNmUWN4MUlsb01YZ3Uzcm9vUnFFejhFalM2NVZZVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zcGFjZS1mb3ItcmVudC1ub2lkYS1zZWN0b3ItNjIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782560922),
('NThjzBRtEGxxkhckEFCDtiTyonWkG6TfoZwacL2p', NULL, '80.241.219.121', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM2JMZHQ5N2dERUJ1SzhyVXJHUFVXZzQxN3l4Wm04Q0R3bDk2SDJSWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWx1eHVyeS1hcGFydG1lbnQtYW5kaGVyaS1lYXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426149),
('NuwSGRrzEMkasTr2jXGyoJubWtT9hGao1wfPZYLA', NULL, '69.164.211.190', 'RootEvidence/1.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTGxLV0J1djBSMHE1b3ZKanQxOVNZYzFTampsUDFQR1U0aEp6MDhRTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782557077),
('NWjD4UXaVs2ffl4Fe483HVleCFIrP2Pce12Eiu25', NULL, '43.134.78.217', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWFtbkpUMmRnQ0t2bDdxQ0V5OVhJMjJhQ25KN3JQbFBOdUpOaHhXMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9tZXNzYWdlcy5odG1sIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782555039),
('NxVSov6lfJvArtRxSMGxhKTpdwgEZkxRx9Syfvp0', NULL, '100.49.180.170', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/64.0.3282.186 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQjVnakZrT1dLUnlNbW1wa1dvMlMxQnd4TmFKczk0WjNNS2ZYY3VQTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782308436),
('NZsFbjKDCxVeJ8omdnyJl536wKf8ZAXSXph3FTpE', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUlWcTNIU094ZWhiSFRMemU3TTRWdVhIQ28zbWppTmREQnh0MHd3SiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782234204),
('OCHShBhS9CiFYW6v95stG7NUMXyOXTNi8GGGD7f2', NULL, '38.17.170.123', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_14_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/89.0.4389.128 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWTdJc1k3MHhZaWZEanlFME5vMWdXckU5OVY5VVFEcjh3WkRFUEFmQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2FmZm9yZGFibGUtMS1iaGstZmxhdC1mb3Itc2FsZS12aXJhci13ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782591541),
('onzwZ6tIPJxEnzW9WWj7A3ERSz40SKXoTQHd9GcZ', NULL, '146.190.245.135', 'Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNHN6cFUyTTdBWW9pdHVCN0ZZZVhsQzlZZW84YlhwTWNrVHVaOFJwMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782137355),
('oOGw61RljRjltUqORzpyFiuiX8ExMitJZ35mZ052', NULL, '103.14.144.137', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_5) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/68.0.3440.106 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTXV6RnlyWFZzNTRYMTltS0l0SDJxUDFoeDV1WURqYXZXV0NVS0prQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2FmZm9yZGFibGUtMS1iaGstZmxhdC1mb3Itc2FsZS12aXJhci13ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782187009),
('OueqMO45fqeypD5eyYMWzolOllo4sqOpHuZeoWVz', NULL, '159.65.24.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTmhoZ2dDcE1EVkZUUmxDNkxYaVB1R1NBa1kwWk9XUzRRWXhPZENmYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L29tYXhlLXBhbG0tdmlsbGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782715719),
('oWR8GWoyzu7xkXKiyBWqLORNPamWXT8ytLrLGuDC', NULL, '52.167.144.195', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSFIxN010TWhOWGJTWTBXYXIwdjkyRXZXUzF5UG11NTZ0eDJQVmtwMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782386725),
('p26Bdbp2KLa5I17GM3WnWFU5jhPh2zJSxzeuj2Wq', NULL, '93.197.160.6', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN0o1ZEhreno2bXB5RmJDa3lHS1hINkFOcXhEUnFMOXpmM1F4Nm9PQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1zaG9ydGxpc3RlZCI7czo1OiJyb3V0ZSI7czoxMToibXkuYWN0aXZpdHkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782214205),
('pBPILVHwfOc7VMHpZo3hczs7XDAYeqN0SfIPSCqP', NULL, '66.249.73.69', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUDhLbkE3WGVWWkxXbUxBbFVxbWN5cVIwdjJHcVlrT1VRMnl0dVhQNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782716647),
('PFFH1Y0PEuC6KzpUjmJG78WwXrHAZdY8Y2iKk21I', NULL, '43.156.37.91', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVjZ0ZDU3emdFVDhCQVJzSXJnN3F5dzFLTWpMbFg3Z3NjSFIyZUp4QiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782225037),
('pgpgKMeLRxyO7cB5XO4R5wrQCMd2oWJ16nbnqxpx', NULL, '43.173.177.146', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicEdRVnJwRkw4dmRHSWpnOTZMcTdDN1U4d1oxSG56M1c3VWk1VHdJbSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782139472),
('PJQPV6AVJ1EfqvPo5zxA1XNWPyWozrEVb3fMFrJZ', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMXJuMWpacjRMdTNiMkswN2JYVW5qZEM5RXI5WDRqeTg2aWJTNmZDSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS90ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731922);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('PJWlnUNWxXxcdM40wEy6Ebou87sWU63DHw9QE5SW', NULL, '23.90.151.38', 'Python/3.12 aiohttp/3.13.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSW9QNjRYZzNBQXJlTVY5ZnFKTk5Vd0Rzb1M4MEpkaFdEWTQyTmNHNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782422680),
('pkZbvmw3puiiDGy4HEuSryfDv5okT4EExkMeD8yT', NULL, '54.209.118.28', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRWVMS0Ywd2hHSTlNVGY0aWZhblRHeXlBUnNUTFdQVkVTemUzMmQ2MCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782338519),
('pMn6pDuXMzuzHSnkmqvdVvnvZWmQmmdxDIDR2YT6', NULL, '66.249.73.69', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibjVWNU13VkpGR1lSMzV0a0YzcGFHYUZ0eGpKWVEzN0I5eE9JWTAyeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782623676),
('poydlwQ5VOy4S9OVQ3K6m2KFIpLuHWhP7oAAHPQ8', NULL, '217.113.194.241', 'Mozilla/5.0 (compatible; Barkrowler/0.9; +https://babbar.tech/crawler)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2lsRkZnY085WlF2cFlKdnNlM0RDZ2VzV3JtMUYySk5oRzQwc2cwOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWx1eHVyeS1hcGFydG1lbnQtYW5kaGVyaS1lYXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782336860),
('Pq2voAI69f24ixVBnavSkOvhTRTlRdzOP9BoBcdR', NULL, '51.195.244.248', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1hQQ2tJOXlkaEd2SlMwdEJ0UjRXbEc1eGZJQkFoNkxzZnRDUmxFQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWx1eHVyeS1hcGFydG1lbnQtYW5kaGVyaS1lYXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782819079),
('PSepqNicHmLkwyT2IQhdkDtZ8ZWL083eBrzrePTy', NULL, '77.75.79.62', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibFNYZG1uVHhJcVV4NmRjTHNJMnVNbXBXc1RpN3NoVjBPQXViQkhLTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzQtQkhLLVZpbGxhLXdpdGgtUHJpdmF0ZS1HYXJkZW4taW4tTm9pZGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782551724),
('PTsiGc8Mj9F4Jmj8IeyUa3yOfGjEClLhomYDKecw', NULL, '205.169.39.26', 'Mozilla/5.0 (Windows NT 10.0) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/106.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSE8zcXUxR0NHS3llY3AycDZQSXZYWndpM2pBdzQ3dVRLVlFIZFNEZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782264900),
('PXBO1ia4zgLvGT3HbvDxeKOi4Xn2KHH5gUhHSc6T', NULL, '51.195.215.37', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZzBaanpmQzlDRGE5TXR4TGVlRmZyTFg3aGUyb0w1ZHNsQ3FvaVhZVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzNiaGstaW5kZXBlbmRlbnQtaG91c2Utc2FsZS1zZWN0b3ItNDEtbm9pZGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782683953),
('Pz3CYcTiHUa60aYkSdDB6yJ7STNZ3ehYh904QAzv', NULL, '198.244.240.110', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS3ZsMm5vYndvWU1tT1pyZTQ0YVNHZ3ZBdFBlZ2NRTUJsVjdYV2FEUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782815705),
('q5Pt61kx1svZ36917VEO9I66BuoucFcq4yJjTk1P', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSlZzM1lpc0VrdWFjSmNLeXBxZ0hpU3d4dWxxaVFyQ1ZJWG9UWkV6dSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9cmVjZW50IjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731949),
('qFFuyjfyb2RrPPni1oK2oDgQQQx06Gt3c6HdkiiO', NULL, '81.17.99.72', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYm1TUlU1TmJnTkRONXpFcllXNkplNHFXUjE4VEVJNnlTU3g4ckRzRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3Rlc3QiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426141),
('qfZyuqDtt3WwUpFqg9krXPLkKnrD1YPkE0zH7t04', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVmpJZzlRNER5ckNTNkgwTTBmcm5iUkRuR2FmQ0czQ1EzMDNROGV2SCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS8yLWJoay1sdXh1cnktYXBhcnRtZW50LWFuZGhlcmktZWFzdCI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731950),
('qGYldPvT4qj0ZdBLUMWGYp4H6oNzuB3KbKYqdhCq', NULL, '193.187.129.238', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRjlKNFJKQ3dINkFPNFBKUnhCbTRoR0hWNlNPazdIdUdVeTZENjVOUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWNvbm5hdWdodC1wbGFjZS1kZWxoaSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782426141),
('qNOFnq9BLmqOb5ln6BsW0xCjPKXSRAYHPrhPEFar', NULL, '40.77.167.22', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTmxrbzAwZlpvOXFJTmVXRW9FTkRCck45aThiQzJxSG83TXJpRGFJeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782286561),
('qoqQ3WXe5pFWUn6NlAaad5sYuC7l2BpuLfb8e56O', NULL, '18.204.70.187', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaTE1ajRqUkhFRklmQXFFODQ2YzZIVk94MU02TUxmWjNRQUlkdXE3VSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782312424),
('qsJifP3vs6Or2s1xs9VbPeNbBSowl2Pch5YS135M', NULL, '77.75.76.163', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMU8wTFRVZ244UlRTQjh3Vk9XejB3eEN0eTRpQThzcDRSUUtKdkRWWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L29tYXhlLXBhbG0tdmlsbGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782547316),
('qSXIrtYZS9dT6BAi5XRp0DkLB2huZ6mjYH9zNE7n', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaUJnY3dDeFVHd3hjWUhUdHVJeXRlZW9qNHFwS3hER3ZTZ2JSb3EyUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zcGFjZS1mb3ItcmVudC1ub2lkYS1zZWN0b3ItNjIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731938),
('qvxhPF1fGbuzCWe8BrLm5RavpUOcX1XA0jUMrOk7', NULL, '79.143.187.126', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid3JtSXdjN0JvWnBMc2JSa3k2TG44UVBrQWtET3NUd250Y2pjdTRadCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9zYWRhcyI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782560922),
('qZ0EOH2k9eGNkV9iCEnPZWbgcvt92ibg17raNULM', NULL, '66.249.73.69', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVmhEYXFzWmpocTVyZWRCMTZOUkllVDZpcHVwU2JMTmJ1N1EzUkozSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj12aWV3ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782160891),
('qzWoCyMTI7eF4ZgpcGurMXLz9Xkf8E20oBml0u2G', NULL, '178.238.229.165', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYnc0dkVUdTlweEh0cDRveVlGa2x3ejJkc2RqTXV6bE5uSjJpNzZpTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3NhZGFzIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426150),
('R3tWKSHWkxMGjROkLsH59iA36x289hQtokKN5scm', NULL, '176.28.176.1', 'Mozilla/5.0 (Microsoft Windows NT 10.0.16299.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/63.0.3239.132 Safari/537.36 (FTM)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidW1VdkxHTnhZbHZqVzBaempGMVpnVktDbWxncm1GVVNiZTVHNkZidiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L01vZGVybi1WaWxsYS13aXRoLVBhcmtpbmclMjAtVGVycmFjZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782753177),
('R5nkaEbgkaA3jpiXjeLoPfbU7vFhnQieXU7HOMsy', NULL, '178.62.255.48', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSGpUOGhlOFhkT2xSdUJ3dktQbURsUkc5azEzV3dOWEFZZW5jTkJraCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782482270),
('r99TtW6utLSmBYpDcafra4UDGjeU29Go16qd4hwr', NULL, '213.230.87.17', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 11_2_3) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/88.0.4324.192 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXdjMFNZUnFJdUVaNkp2dkswS245dTlCM1gzSThDMXdxYkhYYVlWayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWx1eHVyeS1hcGFydG1lbnQtYW5kaGVyaS1lYXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782791784),
('raGHqv8FA8g3Un5YNSebUckCHuaraiG6WJlKwCPw', NULL, '191.7.190.143', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_10_1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/41.0.2227.1 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQnRwZlhLekVBNkZMZ3VWd1dKdTY4UzBDeHZwdlk3NmVpODhQMGtZSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzNiaGstaW5kZXBlbmRlbnQtaG91c2Utc2FsZS1zZWN0b3ItNDEtbm9pZGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731079),
('RC0Q2FyMrZNkspMOE5RCsrfNNWvESht39VoqEYoe', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNTUyckpHdDliTXpoVEFkNWtKb2RzcGprS0cyREZZMDliSkRXWlFWZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782279529),
('rGeVhySwIOPHTkCn7ii8Gw0tYe9i2sU9bbKmtNFt', NULL, '157.173.106.165', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTXM1ektPSXhVZmZaZlRzaFFSbXVTRFN4WmFWZWVwTG16S0haVXYxUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj12aWV3ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426139),
('RgQDZXkR2p4C8OcrYbvrqonir9BGGYW05r4fx4lK', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVEVPSkpjMTNvZWhlc09sSURPc1owU1VOeVlZOXJYRFFLaWU2NUpWciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnRpZXMiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnRpZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782325068),
('rHq1QoyGGJ87CVqcpA90O15ulXF0WXOlscXIKfSj', NULL, '77.75.77.36', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoia0VaQmxtMGhZUHgwdHFkSGt4ZmhMTUlUOUtxcVhWdUdsQTJZdTdBZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2xpc3RpbmdzIjtzOjU6InJvdXRlIjtzOjE3OiJmcm9udGVuZC5saXN0aW5ncyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782507527),
('rhQquiIcxgZWO6YHZ2iCgk49kBgIORWKhUGI8Tbm', NULL, '105.117.22.69', 'Mozilla/5.0 (Windows NT 10.0) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/66.0.3359.2 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWlRpQjBTMUx4VnM2dUpnaGpaZzhoczRxcldCTVZqYmVCaFcxR3B2ZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZS1iYWhyaWEtdG93bi1sYWhvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782810859),
('rVzHp3GbzTmdnTC3fvdIwuSvmg7XEmDt8ib6K6zb', NULL, '54.38.147.87', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicExoc2NZQW4yU1BQVWJhdG1VcHhsdGprQzBTUGN4dUVrR3JjZ21YSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5LzItYmhrLWZ1cm5pc2hlZC1hcGFydG1lbnQtZm9yLXJlbnQtaW4tYW5kaGVyaS13ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782809395),
('rYer69nBDeJby8Kne5dANayQG1KxqQBk2VqvPf8g', NULL, '190.86.32.86', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_0) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/65.0.3325.93 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYXhqMEQ1MHhJejZaUEJIbmtyY082VVhHS2xyTzJtam1iMmlxbzBlRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZS1iYWhyaWEtdG93bi1sYWhvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782631849),
('RYW9zjfJgk1Db9mwqc1R6TCFKOD2PyedT2B0vtXJ', NULL, '62.171.182.102', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUnQzOHh6aTBuajN2QnVVNEQ4NTByUzF2RDE1V1VlNHlOdUZxWUdNeSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jaHVydS10cmFkZS1jZW50ZXIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782560917),
('rZ73nsIbL8Lz9MlSRs67CGzr4JDN9sWmFIvqpLz2', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczRhc3VuWVBhU3lWUGNsV2pmSXdXR05QaWhya2RRSnlwQUNoU0hxNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731958),
('s7FSdrQINK0K8o9C92FnM1wKGS52QHAlGCc2VEl0', NULL, '80.241.210.194', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOTZRS0ZQeWFUS0NWOUUxZWplQ3lGRlAxNkpmZFdmREtkUko3WEFkNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9saXN0aW5ncyI7czo1OiJyb3V0ZSI7czoxNzoiZnJvbnRlbmQubGlzdGluZ3MiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782560899),
('SGA6oppLfRXym60BPFR3AcPWtSPtfsXzNNcHnNmG', NULL, '178.238.234.147', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibFFkRFRuQlM0cnFJSWlmSFFGV0RIcktFVWxiVUFpaTRESFFrdlc1RyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Nb2Rlcm4tVmlsbGEtd2l0aC1QYXJraW5nJTIwLVRlcnJhY2UiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782560916),
('sk4VBwPSj6SZoNbF4snQis6Wj1OoLCF51pzDpoq9', NULL, '51.68.111.214', 'Mozilla/5.0 (compatible; MJ12bot/v2.0.5; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHBrUjdzY0x0cE5qdjNDcW1wN0RFNDVyc1BVQ0JHeVR1VVdBZDhjSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782313176),
('Skdm6nwcJDcbZRFgBTt5GAHPMtQ7gSpmlPSp8eSB', NULL, '54.147.8.166', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/116.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2JtWmp6WGRsVEdreGh6VzNqWjJFb2UxTDV5bHFvN3FlNDNQV0hHNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782335260),
('SkTOdhZM5z3sB7hUNrmya25v2Za8ryNmaHuDC9cX', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNm1VdTN1N3FIcFNGUHNpQ2h4bU56Tm1aMHRiRXV3dG5sclN0dlBmOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731952),
('sQWEc450txcDxC7dHTy2N3ZTNaH2ObeH2c72zQRv', NULL, '5.175.146.109', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_14_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/107.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicm1MYVY4TGViTG9YdFQ0TlQ2cmdFd3VVRTIwZWIyZVVVSHFoMEhUaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782752644),
('stNKa5ZT3jhRHJk1txBE7B2qs3c8I7RYtnY8j8aC', NULL, '109.199.107.32', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWldTZVF3YU9TbXFpNkZiV3JrUTJRQmFMM1NFdDhJTjkwWE04ZjE0eiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3BhdG5hLXRyYWRlLWNlbnRlciI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782426148),
('Su4QhYzd8KYvNiXnS1NBHxLkXRXffTgIjATyP07z', NULL, '178.238.227.148', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSkdkeUtaMDdaRU5CbWtkU0hyY3A4Mk1MVE51ckhndEhBT1Uzb3lSWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3NwYWNpb3VzLTJCSEstd2l0aC1iYWxjb255JTIwLXBhcmtpbmciO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426145),
('T2hbPO3BnLJEVmOmejIqwshlglu9mvTOQYm4iSSb', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1dudG91YXkyMkhVeFNpdUUyV2tYbXUwRkN3TEt5M1ZIRU9BcDI5QiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzE6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9PZmZpY2UtcGFjZS1mb3ItUmVudC1pbi1DeWJlci1DaXR5IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782372288),
('t3V7YoqhpuOv4PAS1lQYNXlss9wl0T9I597JIrvi', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ3NZSnpWSG0zbnhPdHNoTFNBM1FhSEtMNFhjSmVreUZva1JFOEVPSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9zYWRhcyI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782212460),
('t5xP124ZRgLdyPbSVlMIbLAT6Rc9JK35DPw6J24s', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiamI0d2NEZ2VBQWJlOUhUZEpiYVRwTUZGaFRoVjFXQ1FYaHZZVUdTSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS80LUJISy1WaWxsYS13aXRoLVByaXZhdGUtR2FyZGVuLWluLU5vaWRhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782531001),
('T94Aqdp8abPV6CxE3BtnsIc86a9clmWXLmErNsfF', NULL, '77.75.78.172', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOFo1Q0dvZkFQRXloUHIzRUZ4TlZKenZuT2FnazNRbEtYS3JKZXZHSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782519394),
('TD5CIRKzy7Ge2kZzJaQGcmX0FxF68FDvlgQJCJRR', NULL, '217.113.194.241', 'Mozilla/5.0 (compatible; Barkrowler/0.9; +https://babbar.tech/crawler)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaGh1MExWekpmczdMYllJMzRxQXA1cXBrSTdESjlGdW5FVUpDdUxuZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzA6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1yYWphc3RoYW4iO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782336876),
('tg0G0yQvJhzOvUfxkQIfQcrwQVD3OgpOMZma6I0O', NULL, '34.79.125.197', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNHROdnlLUHN2RUtJb3lDYkFmMFd6VDdwSnhEWGZORDllZWJ5NmwwTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9zdWJtaXQtcHJvcGVydHkuaHRtbCI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782308666),
('ThdKIMmDEmXW4A7sdsLyCr06CNpJX7EzduEWA6tl', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZnRtc3IyVXdHYzgydnRUWVlHbWh2aHZ5TTAwaU85dDVxeGdSMDBDTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cmlvdXMtMkJISy1pbi1ub2lkYSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782750766),
('ThOG1aMAyGf072mjiZJHWC7xFOD1YSDUaFOfkTHN', NULL, '62.84.191.30', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMkVPdERjYk1meTI1THhWZ3pBNWhoTXJPemxtSTdSYlp4d0NQb2hxRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9saXN0aW5nIjtzOjU6InJvdXRlIjtzOjE2OiJjdXN0b21lci5saXN0aW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560921),
('ThTmIP0MEGM6KVcDxxcsWvKGN3igsms1pp9tTGzz', NULL, '74.7.227.28', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0Q5dGExUTkwdllwaE5LQllObkZRNTN4MTdlaTJrOENycEVmTkVyUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782142791),
('TscuSE0dizfKP45s0xLzv9IafYyVETDUTjAG2gHJ', NULL, '79.143.178.87', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ1BUaU5INmNUT3h0YWlCSXhIVkdqR1FoRm5BeFdUT0RkRjJLbkxFaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1zaG9ydGxpc3RlZCI7czo1OiJyb3V0ZSI7czoxMToibXkuYWN0aXZpdHkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426138),
('TXL0Mrm9PaBrMVJuYP1BYaFGQHlYPDJ0zdRYHBsN', NULL, '3.224.3.239', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/112.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczYwdzI1VUxjVE5Wd2lDTDlWb0k2OG1iZVJMVkhQZElQUHBtOFlzTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782354972),
('TyN1Uml2PSCTvDm00EB45pURt3GEff6gsDMtn4oO', NULL, '74.7.227.49', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDhmVDc5V1J0OUZOVnpTM0pJWGhsSkNFeGRuWllneUxvdXN4U2FVYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2FkbWluL3JlZ2lzdGVyIjtzOjU6InJvdXRlIjtzOjg6InJlZ2lzdGVyIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782661181),
('tz53jfWBEJBfCG3PpIZm65lRX4DCVwAGUcSnw5Bx', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR29rUlJpbndvNTNxeGxoOVZHZzRaRlp3REp4Mk14MkhqbzM3dkFIaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782305679),
('tZuH0NdaUmwvBhS2n9iLHwVLePESDUYet9zREAtC', NULL, '166.114.154.72', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_11_6) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/69.0.3497.100 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVklsRDVIYjNhbkhvSVJacmhubUdFclRkWkZhbEZIOUZOMDhtNVVxTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3Rlc3QiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782742593),
('u0iFzV1h2leBPtDlgyXf0THrW0zR9DfqOnDP82fs', NULL, '77.75.77.109', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicVBhTk91bHVCWnQzRjlQUEFFaUFXdmxCbjJidkx6cjFzS3hqeHI0USI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782487635),
('u9qvQJb5E69XC0cqWh6qVXPEgVEIYij02eKb7H9K', NULL, '147.135.213.175', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSEVBNVNsY0s1Z1ptYmJndkNNc0s3d210UTNpT3ZsVDNUeUhyTU4zVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL21pc3Npb24iO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLm1pc3Npb24iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782667962),
('UAAYlzIZnyBDwlfm6tHHhvBJXf7SYK2kd6g83oG4', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXVadGdwRGhkbkxuN0NkV3pEVHFlMm5PZ2FwcTRzZGtGYjFkbXJzZiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9wYXRuYS10cmFkZS1jZW50ZXIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782731930),
('uCAwlT4AN5L17EmIjuYjZ8TioB4tBUOVcMa7tPUn', NULL, '93.197.160.6', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTlU1Z1QydU41QWtndTM4VEltc1dVZEg3VDFvYWJnVGtFTDFoRVBySCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj12aWV3ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782214211),
('ud5BhEP91Ot3qY3Q10ec8z7RIwH49D8US9t5ddDd', NULL, '66.249.73.68', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTFFkbnVKSVFIWFZUZlBLUTRDT3B4WnhXTHl5bkRzMUV1NXVBS29hVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1yZWNlbnQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782543492),
('udJjLxwj3wLDpFyavFEVfydhGJzpwKGRGc4tJvdD', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNGJ2aTdNVmp5dE9zdE1hS0ZiSXJkSEJVdFYzWVpVdzg0ZlVYYjQybSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L29tYXhlLXBhbG0tdmlsbGEiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782397102),
('uFBaCMva6qHRHfDATe7NQp28Iupawo3xKlCAhFtX', NULL, '43.173.173.214', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/105.0.0.0 Safari/537.3', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSjNNa2RBNnFqQk5xUGUzREptUHRaYWxVbnFhQmVIQWhjdFpmcDVDUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782540679),
('UiKtUggpi4zdCx2RfkcrhBkIycTQwBJ2jHt92Wsh', NULL, '66.249.64.110', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZHh0R3FJZ0ZRZnlRUmplZmtlYUpucExDdnB6WmVZVVJxREU2OTE0RyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782215487),
('UKIKSYocDE5dRuTtJf3Lt6C3dnP26oyTHybGpeqE', NULL, '84.247.132.246', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ1JGeVlaMVlRdm9JYjY3YWhXS293aDdUS3pFV2lhdWtzclpnWWpUcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTk6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zaG9wIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560923),
('uNXy8D0MHuoPuyzGQxjB9NYNlcYaPQ9zbjp0TYzX', NULL, '66.249.73.69', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjBpVnUyUUJ0T09TeFpjWmQ2a0xSUFJRNzE1MDVnTnVsM3RFdnVSUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1yZWNlbnQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782303842),
('uWm3jxWlmbwQ1E4xZJIJ3qu95ccWigNEWmZIqUD8', NULL, '49.47.9.103', 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/80.0.3987.106 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUHg4ZERuY2JQcWVnMWNNcUc3REFySmt3VmttdjUxcnhlTHRYSTJNZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2FmZm9yZGFibGUtMS1iaGstZmxhdC1mb3Itc2FsZS12aXJhci13ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782448018),
('UYvhS5mOZiWnUofDFwksVYPxp7gqOvtw6Theud2M', NULL, '212.47.72.16', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTFBnTzhiNmFRNFJqMlFOenVjd0NkNXVBMDVMRnJYNnBTNDVLUDE0dCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0aWVzIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0aWVzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560900),
('V1gsj5fsNfjARNfwvjg4k64Tow8zjBqKFU4Re2fk', NULL, '74.7.241.55', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXBDVWNOeDBOanhzelczcUM5RWFyVVRTaHZIWk1wcnZ0eTFWZ0kwTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782474916),
('v2bIuWR1zbQgH7dAnZjgDZiYO7zwQlFKswk8GBob', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidE9PNUJCeHJlckduNVJwazZCVjdaSTNVQmdjcmRlNXZFR2k3ZlU2OSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9sdXh1cnktM2Joay1hcGFydG1lbnQtZm9yLXNhbGUtYmFocmlhLXRvd24tbGFob3JlIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731933),
('V8oD4bW2Ua4SSawItc49qaDZnzXqbNI1DyMuSTJP', NULL, '213.136.67.27', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR2lDem02am1MWE11MjFtd0hrVjhhYWJUMldxV1htcGxkREhuUXliUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9c2hvcnRsaXN0ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560907),
('Vj4V5QkuNxJLNIn2oFpkMQVCeZLCpXvD3GVwIeRV', NULL, '51.89.129.24', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWkx4cm92VlpSSEdUWVVHTDEzaHJ2OVZDVldoYVJXS2NFSzNuMnZScSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1JbmRvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782280283),
('VjZA9B4Q1rJ1zXCJmwgOMauiQV1QBLZOdZ5vdt9v', NULL, '161.97.94.196', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUW81bkJVczY3U0VrYnBQRWVpWE5OMmhWSkM0dEZURXNqSUc2bmhNUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Db21tZXJjaWFsLVNwYWNlLWJvcmluZy1yb2FkIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560923),
('VlovAsliCNLs0iouT2MWWAKk2bQKDkCN5gz7oDg9', NULL, '185.13.98.57', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Viewer/99.9.8853.8', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYzFJemdlMWdKQjltd1d5ODQwcDFiRHhERDh5ODZmV01COWpYSTg5VCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWNvbm5hdWdodC1wbGFjZS1kZWxoaSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782150133),
('vlWmR1MfbM4tMzjqOmudu0zTVCzku5yzvWbFDTB0', NULL, '123.21.122.194', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_5) AppleWebKit/537.36 (KHTML, like Gecko) Brave Chrome/84.0.4147.105 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ1FjdG5OTjZENXpIUTU5VE9pTHNxYUNmY093UW9zNnpFamxwMG04RyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWNvbm5hdWdodC1wbGFjZS1kZWxoaSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782763896),
('vMqy3vA3kKdWyH32mvu4vIacujwdq29LD9nHbTRF', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 8.0.0; SM-G955U Build/R16NW) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieVNPMGxFeUpoSkdTbnNYbFg3Q2YxNnFhT0ZCY2xGTGxlZUE4SkF5ayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Nb2Rlcm4tMy1CSEstQXBhcnRtZW50LWluLVByaW1lLUxvY2F0aW9uIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782268035),
('VNiIXACvwLHKWqJnE2GJUlUts9HDbG3oncE3zhpy', NULL, '159.65.24.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMFEyQm92NGl3eHRHeEpmV2Q5bXpxcnFLYkVEWmdmNWtRaG5XWVNJbyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782715720),
('Vo90JcvBy4VCUtuhxTS3zYcKMtUm5GdzHVlP3pPQ', NULL, '144.91.87.64', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSW91cUk2UUUyTzJ5VGY5ZTN1V3ZyY2tOTFZMaEFKV0Z3UTdVUVdFYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9wcm9wZXJ0aWVzIjtzOjU6InJvdXRlIjtzOjE5OiJjdXN0b21lci5wcm9wZXJ0aWVzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782560921),
('voCjP8YMYXLnsITaco1qF7x1RTN9jAj9rxF8ZLfP', NULL, '66.249.64.110', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.7778.96 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY3VycEtCbkVlc3FXcGRJU1phZzZ6eDhkMnNvRWxKWU8xT2F4RkgwVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9hYm91dC1VcyI7czo1OiJyb3V0ZSI7czoxNDoiZnJvbnRlbmQuYWJvdXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782613886),
('vP0AejlXkSUnlVF8VW6VmssTz7RKLjbMEJKoLg7s', NULL, '77.75.77.109', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNlhpU2dwcWVvb3RnZTExNWVSb3RLckVBS29TZXFyV0U5ZmdIc2pBSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3Rlc3QiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782573513),
('vpwQvArjCXnz6nYRrBiMyPsXUDGXOARspO2vypfh', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjAxaWJmTHA5YmxJRWNIdkJLdDJ0c2Z6ZXZPM1Z0bGJ3dkRGZmhzdyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Db21tZXJjaWFsLVNwYWNlLWJvcmluZy1yb2FkIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782507268),
('vqjDOCvCzsamegELeqJrExPotAHSdQN2NR7LsXHV', NULL, '178.238.230.169', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQU5VMjdIWDMxMzdxaWZoNzdkVDNSa3plWFpnNnBEaDY5NzBkTnJ6NSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L0NvbW1lcmNpYWwtU3BhY2UtYm9yaW5nLXJvYWQiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782426150),
('VRSmGfDBBryjz8Tj2YytTSCIaVnyR4J2Fm8MYMXu', NULL, '114.119.149.1', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV05yUjc3bFFDU2FwaE05Mm1xaktVUnVmOUVVdlQ1M2pDejNsTkJvaCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbSI7czo1OiJyb3V0ZSI7czoxMzoiZnJvbnRlbmQuaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782229454),
('vS754SDJ6yP7jazxHx5uBARRKog8oVC5sekaVX7I', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQTdpbm5ETzZ1MkNLejRzT0ZQaG1MREtPUEs2YWhnQ0w5SzdBQkphdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzc6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS80LUJISy1WaWxsYS13aXRoLVByaXZhdGUtR2FyZGVuLWluLU5vaWRhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731949),
('VshyMyuZIxahFtLoy9j0qliGcihexNH7syPbYBHh', NULL, '114.119.150.16', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicGZXTTFUbVRmU0VHQm9kRzNjUGJBelhFZkowTUNybWNkWUdiVFo4SSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2N1c3RvbWVyL2xvZ2luIjtzOjU6InJvdXRlIjtzOjE0OiJjdXN0b21lci5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782258418),
('vxsiu9BxEB6TCeqxGDy8pR2pLx6cM4M4d2ZhcfE2', NULL, '51.89.129.90', 'Mozilla/5.0 (compatible; AhrefsBot/7.0; +http://ahrefs.com/robot/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVENDWXk4U05XZ0FDWm5qR1BqY3VkVUxQTWIxeTNpQVlRRjRHSDRKRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782374496),
('vzNPajjoyJmzuMxhD3VaxIbuxmnr2eXpp363UA0M', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNk9sTmFxUFRPUkR2RGlnZVJjOVQyeVlQYXpQUGRVMTEzeVN0M21uZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0aWVzIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0aWVzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731949),
('w244oSTy2UntOmd73ihhbLIOZ0vkzTb0fqaMsfjZ', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaVBaSEg0MkpOWG9RdlRhaTFrM3JTQ2hoMVN6VEtpMGtZSVpqcDBWcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782720871),
('w5sQ8RHTNMhDeGJFXuMw5Ne0EZ8IrWd9ANW8F9yt', NULL, '51.68.111.214', 'Mozilla/5.0 (compatible; MJ12bot/v2.0.5; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVDcxV3pxWWJDbHRrUGtpekxPSlo1OUpjWThyR250cFh2V3ZsZm5WeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782313177),
('WaUN9ngduJymdSUy6GTe6yG0S14kOBJLIDaMdP05', NULL, '36.112.209.154', 'Mozilla/5.0 Firefox/35.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ2E4bGl0QWZxWjJzb05wSmpRZzJVbXg5RkNXdUxDV1ZiSm00SEFtTCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782232196),
('wBmlTxI3oAN5Gn1g4K29kD3dvJGmB0oj5GSpBD4s', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ25VNGZ0dEg3anFjZ3psSVhwQ1NUQmdCRk9Nc0MwcDNPUjFaMHFoaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3BhdG5hLXRyYWRlLWNlbnRlciI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782720953),
('wj4irIZZhbbApXgT03kJhokeoh4RCVk505LA0lTU', NULL, '147.135.253.34', 'Mozilla/5.0 (compatible; MJ12bot/v1.4.8; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoianluTFdtdlZsaXl1V2ZVVWRuSXVJNlFCYmkwNTNndnhCMXFMVGRNQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NodXJ1LXRyYWRlLWNlbnRlciI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782255752),
('WNYhb7aiPGknnkNcFHri4FFcLVkxLYcs5N8nWN4T', NULL, '41.34.180.183', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/80.0.3987.122 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieXBEU1ZUUFdsQjRyRVJ6eEtISTZ6TTFZWlk2Y21JSTNGem1vMHB2eSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZS1iYWhyaWEtdG93bi1sYWhvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782736154),
('wPjMKin4HnBFincN2JUACYInokuGcPaK04onSspu', NULL, '178.238.233.13', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVTZtdG5MZ3FOcXhCemsySzVDRUJnYlZVOHFkNjB6Qlp0RWI5b2VGcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9wYXRuYS10cmFkZS1jZW50ZXIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782560921);
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('wsprJxME30tnEejJRBZra6g3losg9Z3gn8Q3kUYn', NULL, '77.75.78.166', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHZXWTlXRmdUU1Zsenp6ckh0em9ld1BJOXZ3YmZzTXZldXNQS2ZMeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2xpc3RpbmdzIjtzOjU6InJvdXRlIjtzOjE3OiJmcm9udGVuZC5saXN0aW5ncyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782803853),
('wXES0QUJLvoMM2A4upmByLOMwaazWUcBt2HzfcDM', NULL, '217.76.51.170', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNFAyTW9ER1BreEU1Rko4NEFGNjVhZGNrb1Q2OW1SZUhUT0hQcWpWayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zcGFjZS1jb25uYXVnaHQtcGxhY2UtZGVsaGkiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782560910),
('X1oJQybP70QIxoOWIGKqeKKXMbJFxm0R2f175cJd', NULL, '77.75.77.109', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZW44VW9NTDVMYW1jcXJobUhhTHNsZWlheXJ6V29uN1pUbUVHdG9PcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782400692),
('xFNcE08X2uAdSpGrZWxkBhqeSOKUoDj9buObkgG3', NULL, '89.217.190.56', 'Mozilla/5.0 (compatible; CRM-WILDI-HomepageFinder/10.1; +https://gysumo.ch)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzNPS2tWZkM1cmJhY0tQVVRJeWtabUY0TkthTXdSNnFzNnhLdVFJWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782645295),
('xGWGv8DWUZGkPYbEa4Et8JuZZedDWWqJimtNQLRQ', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU2oxdUd6ZWlhYmVWNnJrVkk1OHlTZWR2U3V0bEJxNVU2a0wweWs1WSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTk6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9jb21tZXJjaWFsLW9mZmljZS1zaG9wIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782352321),
('XoTI7f5oEHNUHYVlVGKSHTJgjHqGE09pOuG9UDq8', NULL, '77.75.76.160', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZEZMWVRMbWJLdFBRMUdpcFV6WlBET0hZV2Jaam5YU29zM1JoRGV2WiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782820044),
('xtG4kGzJ0HcD4aG4PMbdTzDq7GZFpN9KE50n1obY', NULL, '178.238.231.85', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid1NYaGg2STJDZkFLNVNMaGg5Q3ZBV1VXdm8xM29IN3gyY1J1RnFrViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2xpc3RpbmdzIjtzOjU6InJvdXRlIjtzOjE3OiJmcm9udGVuZC5saXN0aW5ncyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782426132),
('XUOndp7XBGcdwmbZAkaFMXZ6RDBUpnq1fpOrnpDy', NULL, '46.228.199.158', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.114 Safari/537.36 Edg/91.0.864.54', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid2tnWk95dGJCUTF4VHRtVVNCZGxUME13ak85R1laS3dKZGZUWU5GTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782475096),
('xvxJWJq1sYxSsRLEodiYhzTmljHFRg1gHG63jC50', NULL, '41.90.69.157', 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/95.0.4638.69 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaVBtTDhMOEJleWtTa2ZUNmNaZm5XM0ZOdm9PR255VHNhczZ0M1BQOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2FmZm9yZGFibGUtMS1iaGstZmxhdC1mb3Itc2FsZS12aXJhci13ZXN0IjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782273856),
('y6HNpW3dl4ek3c3GWdT4hvkBMpauL67tUFEOM39p', NULL, '148.251.108.25', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 14.3; rv:115.0) Gecko/20100101 Firefox/115.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSHNrVUNINElpWDFsVGx6ZmxFWEFPR3QxMUdyV2NGMzZNNUM5VVQ1MCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2NvbnRhY3QiO3M6NToicm91dGUiO3M6MTY6ImZyb250ZW5kLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782594124),
('y93t7grCXo4G538XW5gRV0GiUOzRDpyrQk3mlNSx', NULL, '114.119.132.61', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNVpFaHY4eHFERXh6cDJCckZvaHRqYVFQdm04REk1TVI5akpGcFpLUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3NhZGFzIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782646770),
('yC1jcS8ksYSCUxNhcVj6173UKAYwBBOLYhU7W1JD', NULL, '45.88.191.104', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM2xlSWVMTVpHU1VrR1dkM1VZaG1QM3oybzgzc2FyVDhwUEZMOVdIdSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyaW91cy0yQkhLLWluLW5vaWRhIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782426149),
('Ycsmo70Bma1lltWCvRPpKMPw95yjwpw1AJsaAgKJ', NULL, '114.119.162.251', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTlVaRjY1WEdhanlIOGpzdGlITHNONzQ3OXhNVVV1MFl5TzNUMEFyYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L09mZmljZS1wYWNlLWZvci1SZW50LWluLUN5YmVyLUNpdHkiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782352492),
('YdnMaAbc4Qmn8aNaaRLJ5rutggwJKiEIbrV4Ezp3', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidVQ2ZFFxaVhUYkdEVWRDcVNqaktaV3VLcFhRV2xnVDVrcmlFUFdoRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Nb2Rlcm4tVmlsbGEtd2l0aC1QYXJraW5nJTIwLVRlcnJhY2UiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782647651),
('yjSNIaJb0nRKYMBAWt7KQIRNf3b29YrfulwplPNb', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRU5jeXdTUVhJQVFNeTV3b3VEZEY3YlQ5OXdrdjZya3dPM3JzSUtEVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzQ6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9zcGFjaW91cy0yQkhLLXdpdGgtYmFsY29ueSUyMC1wYXJraW5nIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731927),
('yJTa6ZNi5eJc4g7jHiG25cdMOK2Mr0XC7SbNsH4Y', NULL, '213.55.148.60', 'Mozilla/5.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibDloS2plTTM1d2R4MUF5eGNtQnRkNmQwWmdvSHIzWGJmUnVScndRcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1jb250YWN0ZWQiO3M6NToicm91dGUiO3M6MTE6Im15LmFjdGl2aXR5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782199688),
('Yldr8t7di1b5iIhA7NAGFyMV3OsMm9JzjLddv8hr', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYWFxc3dwWXhUTTJNZ0N1SlB3S0tiUVZheW90SFVKeWxaNVV6Qjh4biI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9tb2Rlcm4tMi1iZWRyb29tLWFwYXJ0bWVudC1mb3Itc2FsZSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782731931),
('yNqaX8LWz7KKlKYFI01lZZzrfltLHRJGVdz2pjzV', NULL, '217.113.194.241', 'Mozilla/5.0 (compatible; Barkrowler/0.9; +https://babbar.tech/crawler)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY0J4cUhTbTVCck84TEFTcUlRa3gyUVNFQzlualhoaFNWQ1NGd0cwNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL215LWFjdGl2aXR5P3RhYj1zaG9ydGxpc3RlZCI7czo1OiJyb3V0ZSI7czoxMToibXkuYWN0aXZpdHkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782336844),
('yQWgqfyHg7xZVMkm0HlbQVn6jEEw8vC4nmzURF0I', NULL, '114.119.147.205', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN3MzSmxvYkF6djczcEozUXZpZk5lYnVYTHk2cUlRM3luY0VGOHF1YSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9wYXRuYS10cmFkZS1jZW50ZXIiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782784789),
('Yv8lwaXPDQNmtk0iF9OxQcNNlElIqaRlB9OFE48o', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZDBUUVlldXFla1ZUWk5hOWR3RktkMmI3MzhUalNNUEd0M2dEMmUyOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9taXNzaW9uIjtzOjU6InJvdXRlIjtzOjE2OiJmcm9udGVuZC5taXNzaW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782246285),
('YZIZxo0SmgyCu6djQty27f0w1ussnGum7WvLZe44', NULL, '74.7.241.55', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.4; +https://openai.com/gptbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXg2QXhQd2tzazFEazQyUGZWRFJUYXhta1ZQUm5uS053eXVLQm1seiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9cmVjZW50IjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782730321),
('z4JRfvn677en3VgrU3rItG6C402QMdy3di57upMl', NULL, '114.119.139.183', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSndwb2VNeDFubU52Tk9JZ21QWnFKaEZwQjhWbHNMemtBTEszT0ZDcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Nzg6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NvbW1lcmNpYWwtb2ZmaWNlLXNwYWNlLWNvbm5hdWdodC1wbGFjZS1kZWxoaSI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782797115),
('Z4sasT8q945C3xptUSIZje0xHDYiu8xN37j45AX7', NULL, '77.75.78.163', 'Mozilla/5.0 (compatible; SeznamBot/4.0; +https://o-seznam.cz/napoveda/vyhledavani/en/seznambot-crawler/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWc0REtrVVYxWmhEUXNxNGxUd0pWSEtEaGtOSHdDdUNlOEV0cDVoSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782491662),
('z6sX6gUn08PhBTFIvkos8VCXNxbpSkgVdVsUZ5yn', NULL, '114.119.132.61', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib2JvOXVXUnE2WmtOUzZwWU5EQkU2cnlHaXVtSXY1NXo2VDNuTHNmUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6ODI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2x1eHVyeS0zYmhrLWFwYXJ0bWVudC1mb3Itc2FsZS1iYWhyaWEtdG93bi1sYWhvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782269913),
('Z8vUgeYKSyYotUnhZwDyR1RxLq9HOPIVto9D1dxK', NULL, '87.106.210.166', 'python-requests/2.31.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNG5KVkRKc2JvT1MzWXdhbkJLcEZLVjhtUHZQak00dXBzSnl1ekhWTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782513038),
('zB90ADRo9W4urcu9lLrDdox8Wp3k6FHw8hAkmZFf', NULL, '114.119.128.5', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV0ttYVBqbmh1ajBpN0lUNU5OS01Da3Q2T3Rac2dSemhIb0RnN0YyNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTA6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9teS1hY3Rpdml0eT90YWI9dmlld2VkIjtzOjU6InJvdXRlIjtzOjExOiJteS5hY3Rpdml0eSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782628912),
('zdEnVPg5oqhK6IUDIL7SrU1kZxRXjUWWXLfyVotz', NULL, '45.132.158.250', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNG04MzQ4dzFlNVJ0dkprcURIN3JEamJxMW5xUmk1MUFIYlVCdlkyUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L2NodXJ1LXRyYWRlLWNlbnRlciI7czo1OiJyb3V0ZSI7czoyNToiZnJvbnRlbmQucHJvcGVydHkuZGV0YWlscyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782426142),
('zdJxNkVQQvYylZRF2fh9Dl5YiAOrJnMCMdRV8V7q', NULL, '217.60.241.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVDZmeDVMcG5EN21aZDk2dlBsZXlPUEg0SHNjUk9venVJTnplUlpKayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782480259),
('zkG5rLMhincqXtsKv8AsV8sNj5wHh0W32eiDLngS', NULL, '34.79.125.197', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.11; rv:52.0) Gecko/20100101 Firefox/52.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN3lONEliTnR0RFhubzFTbWRYeXlnMjMxWEpvYjZKR1VYRUZJMDhQQyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L3N1Ym1pdC1wcm9wZXJ0eS5odG1sIjtzOjU6InJvdXRlIjtzOjI1OiJmcm9udGVuZC5wcm9wZXJ0eS5kZXRhaWxzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782308598),
('ZLxUkNIsVgvgrDlh3qY6E7xQfAMziDJYbGfsDyhO', NULL, '5.182.17.252', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiU1Rib1VWR1JJemI0cGJibnZHNXk0aUpkS3pnVmhNNTIxbnFoZGFmeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL2Fib3V0LVVzIjtzOjU6InJvdXRlIjtzOjE0OiJmcm9udGVuZC5hYm91dCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782426130),
('zmZ27hZHR09cUnyMyumWueqRANpq97MPcIGFR3du', NULL, '36.227.182.226', 'Mozilla/5.0 (compatible; Baiduspider/2.0; +http://www.baidu.com/search/spider.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOG41TkptbExCY0pVZTBrN2xTTXI5Z25oREpITjZmd05WMkhBdWdYWSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9taXNzaW9uIjtzOjU6InJvdXRlIjtzOjE2OiJmcm9udGVuZC5taXNzaW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782731951),
('zoP8xTZdh5xQvhNANH3cn65uW1dFAG9Uig2STwd5', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiY01PYUYxMXM2WWViZXFPVzczNElzQnFVbkU5WkpQcE1HaWtPa0tTMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9jdXN0b21lci9sb2dpbiI7czo1OiJyb3V0ZSI7czoxNDoiY3VzdG9tZXIubG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782797458),
('ZTPUOUYYnA4IxRDZ2jB3B072TTmpOxE6OhkEit01', NULL, '223.123.13.232', 'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4450.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRHh6UldjWUVmZXB4MlJzSzZ2Ym5xZnJzT2RNV0p1YXhabGtodkNQVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Njc6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tL3Byb3BlcnR5L1JlYWR5LXRvLU1vdmUtMi1CSEstRmxhdC1pbi1JbmRvcmUiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782360257),
('ZX5acSvfoNUaBsMKWEdYoHLzEvGrxKtbaE6uFPL6', NULL, '114.119.155.115', 'Mozilla/5.0 (Linux; Android 7.0;) AppleWebKit/537.36 (HTML, like Gecko) Mobile Safari/537.36 (compatible; PetalBot;+https://webmaster.petalsearch.com/site/petalbot)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicDVGc1lhVEVMTnJ2VHFMYUU4MW8zUTJBdzFwbnFjWU9DYkI0SVB6QyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzM6Imh0dHBzOi8vd3d3LmRlbGljaW91czR1LmNvbS9wcm9wZXJ0eS9Nb2Rlcm4tVmlsbGEtd2l0aC1QYXJraW5nJTIwLVRlcnJhY2UiO3M6NToicm91dGUiO3M6MjU6ImZyb250ZW5kLnByb3BlcnR5LmRldGFpbHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782212627),
('ZxWEVzOMgJJ2YIRRyUQIElP0frxelZ6wvgJJfRGk', NULL, '52.214.127.231', 'Plesk screenshot bot https://support.plesk.com/hc/en-us/articles/10301006946066', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidkJMVGVvVHRxYWh6T2lPV2JGazZpRjFudFVyYndWZ2tUWXRFVkZJMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vZGVsaWNpb3VzNHUuY29tIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udGVuZC5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782820732);

-- --------------------------------------------------------

--
-- Table structure for table `shortlisted_properties`
--

CREATE TABLE `shortlisted_properties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shortlisted_properties`
--

INSERT INTO `shortlisted_properties` (`id`, `user_id`, `property_id`, `created_at`, `updated_at`) VALUES
(12, 40, 46, '2026-04-01 11:27:33', '2026-04-01 11:27:33'),
(13, 40, 40, '2026-04-01 11:27:40', '2026-04-01 11:27:40'),
(15, 37, 37, '2026-04-02 09:50:37', '2026-04-02 09:50:37'),
(20, 37, 10, '2026-04-07 08:07:09', '2026-04-07 08:07:09'),
(21, 37, 51, '2026-04-07 09:27:56', '2026-04-07 09:27:56'),
(27, 42, 50, '2026-05-05 04:54:30', '2026-05-05 04:54:30'),
(28, 42, 46, '2026-05-05 04:54:31', '2026-05-05 04:54:31'),
(29, 42, 40, '2026-05-05 04:54:34', '2026-05-05 04:54:34');

-- --------------------------------------------------------

--
-- Table structure for table `social_settings`
--

CREATE TABLE `social_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `facebook_status` tinyint(1) NOT NULL DEFAULT 0,
  `instagram` varchar(255) DEFAULT NULL,
  `instagram_status` tinyint(1) NOT NULL DEFAULT 0,
  `twitter` varchar(255) DEFAULT NULL,
  `twitter_status` tinyint(1) NOT NULL DEFAULT 0,
  `youtube` varchar(255) DEFAULT NULL,
  `youtube_status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_settings`
--

INSERT INTO `social_settings` (`id`, `facebook`, `facebook_status`, `instagram`, `instagram_status`, `twitter`, `twitter_status`, `youtube`, `youtube_status`, `created_at`, `updated_at`) VALUES
(1, '#', 1, '#', 1, '#', 1, '#', 1, '2025-12-18 03:09:33', '2026-01-06 11:44:40');

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` int(11) NOT NULL,
  `state_name` varchar(100) NOT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `state_name`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Rajasthan', 1, '2026-01-12 01:49:46', '2026-01-12 01:49:46'),
(3, 'Uttar Pradesh', 1, '2026-01-12 01:52:31', '2026-01-12 01:52:47'),
(4, 'Haryana', 1, '2026-01-12 01:53:06', '2026-01-12 01:53:06'),
(5, 'Madhya Pradesh', 1, '2026-01-12 01:53:24', '2026-01-12 01:53:24'),
(6, 'Punjab', 1, '2026-01-12 01:54:06', '2026-01-12 01:54:06'),
(8, 'Bihar', 1, '2026-01-12 01:59:31', '2026-01-15 07:18:57');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

CREATE TABLE `subscription_plans` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `inquiry_limit` int(11) NOT NULL DEFAULT 0,
  `duration_days` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscription_plans`
--

INSERT INTO `subscription_plans` (`id`, `name`, `price`, `inquiry_limit`, `duration_days`, `created_at`, `updated_at`) VALUES
(1, 'Free', 0.00, 2, 365, '2026-02-21 07:56:31', '2026-02-21 08:26:07'),
(2, 'Basic', 499.00, 50, 60, '2026-02-21 07:56:31', '2026-02-21 11:12:00'),
(3, 'Pro', 699.00, 100, 90, '2026-02-21 07:56:31', '2026-02-21 07:56:31'),
(4, 'Premium', 599.00, 500, 180, '2026-02-21 07:56:31', '2026-02-21 07:56:31');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `designation`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(5, 'kayum khan', 'web developer', '<p>its a good experience&nbsp;</p>', NULL, 1, '2026-03-10 08:54:55', '2026-03-10 08:54:55'),
(6, 'Aamir', 'PHP developer', '<p>i have buy a property using this platform and its a good experience</p>', NULL, 1, '2026-03-10 08:57:19', '2026-03-10 08:57:19'),
(7, 'Md Shahabuddin', 'Software Testing', '<p>Ensures that the software works perfectly, delivering quality, reliability, and a seamless user experience.</p>', 'testimonials/1775113322_69ce146a97c18.jpg', 1, '2026-04-02 07:02:02', '2026-04-02 07:03:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(10) DEFAULT NULL,
  `user_type` varchar(255) DEFAULT NULL,
  `mobile_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `role` enum('super_admin','distributor','customer') NOT NULL DEFAULT 'customer',
  `free_property_limit` int(11) DEFAULT 3,
  `is_subscribed` tinyint(1) DEFAULT 0,
  `subscription_expiry` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `user_type`, `mobile_verified_at`, `password`, `remember_token`, `role`, `free_property_limit`, `is_subscribed`, `subscription_expiry`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '8750768685', 'Buyer', NULL, '$2y$12$t8kYFs8iM/TJltuPpc7eTuGkVo3asQU9plgXA4vDpU.QUiT8wfNwe', '8FkTkxF7uDzpmbE1YZIiZ2KXPPJm6fmY5uY3OsHn7QaXf0vLyK8tuImLRP2D', 'super_admin', 3, 0, NULL, 1, '2025-12-16 06:47:16', '2025-12-16 06:47:35'),
(18, 'Vikas', 'vikaskumar.think09@gmail.com', '8750768682', 'Owner', '2026-02-02 06:12:15', '$2y$12$G0MqeiQpqpRTV/RvKTXcjuXnPo2ghtpiJiJjCeKI2OMOnv59FvEN2', NULL, 'customer', 3, 0, NULL, 1, '2026-02-02 06:12:15', '2026-02-02 06:12:15'),
(33, 'Test', 'test@gmail.com', '8750768684', 'Owner', '2026-02-06 01:59:23', '$2y$12$F4IaIrCyRUfJ1iEhCOs.desjW2MdN8AIgqPzXbkNUTw4WuRVpBLDK', NULL, 'customer', 3, 0, NULL, 1, '2026-02-06 01:59:23', '2026-02-06 01:59:23'),
(34, 'RaviKant', 'ravikumar.thinkadvertizing@gmail.com', '9504665703', 'Owner', '2026-02-09 04:54:54', '$2y$12$ZhB3fexIETVrp.gKnmVMJOivTvsO3LWKNW.tlcLpVNgUJqvkwVqUW', NULL, 'customer', 3, 0, NULL, 1, '2026-02-09 04:54:54', '2026-02-09 04:54:54'),
(37, 'Md Shahabuddin', 'tech.thinkadvertizing@gmail.com', '8292176161', 'Owner', '2026-02-18 00:55:58', '$2y$12$ToPqOZSr/wc8yw9VzidUIeTAFrKYSpdyUirNvZkoj8r4Hr8nLZHZS', NULL, 'customer', 3, 0, NULL, 1, '2026-02-18 00:55:58', '2026-04-07 07:00:12'),
(38, 'RAVI', 'ravikant.thinkadvertizing@gmail.com', '9355222180', 'Owner', '2026-02-24 12:03:41', '$2y$12$MGgrEWkPmoMuvCzlUJpxaeLIrpmThbcpUdX/8SO8Sjglzhpls8rXK', NULL, 'customer', 3, 0, NULL, 1, '2026-02-24 12:03:41', '2026-02-24 12:03:41'),
(39, 'Anurag singh', 'anurag.think302@gmail.com', '8102087968', 'Owner', '2026-03-11 06:49:23', '$2y$12$N.js.tGFpKW4q6fM/6ZiheawDoqJF35Tk6mzVq/uyFgemMKlOJ5WW', NULL, 'customer', 3, 0, NULL, 1, '2026-03-11 06:49:23', '2026-04-07 09:03:20'),
(40, 'kayum khan', 'kayum87098@gmail.com', '7296920120', 'Dealer', '2026-03-31 04:47:46', '$2y$12$GgdcGHVWbICcJKbyTy9JNuV1O/0YrFpszFEsYwokRhC7/fggxf792', NULL, 'customer', 3, 0, NULL, 1, '2026-03-31 04:47:46', '2026-04-01 03:47:10'),
(41, 'Ravii', 'mauryaravikant108@gmail.com', '9504665705', 'Buyer', '2026-04-06 11:03:28', '$2y$12$4yeIA7JPLJiQK.t7Ouzlpu6rHwslVbrHM.2TRxB2FmV49qatPPlBu', NULL, 'customer', 3, 0, NULL, 1, '2026-04-06 11:03:28', '2026-04-07 05:21:43'),
(42, 'Amir', 'aamir.think4@gmail.com', '8090461918', 'Owner', '2026-05-04 07:48:07', '$2y$12$k2kw0SncydEZpMfzOHIXcubug7RZC0904zuARWSlQWtOb50oTSWlO', NULL, 'customer', 3, 0, NULL, 1, '2026-05-04 07:48:07', '2026-05-04 07:48:07');

-- --------------------------------------------------------

--
-- Table structure for table `user_plans`
--

CREATE TABLE `user_plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_plans`
--

INSERT INTO `user_plans` (`id`, `user_id`, `plan_id`, `start_date`, `end_date`, `is_active`, `created_at`, `updated_at`) VALUES
(3, 37, 1, '2026-02-18', NULL, 0, '2026-02-18 00:55:58', '2026-04-04 09:25:51'),
(6, 18, 2, '2026-02-23', '2026-03-25', 0, '2026-02-23 10:18:51', '2026-02-24 09:50:32'),
(7, 18, 2, '2026-02-24', '2026-03-26', 0, '2026-02-24 09:48:34', '2026-02-24 09:50:32'),
(8, 18, 2, '2026-02-24', '2026-03-26', 1, '2026-02-24 09:50:32', '2026-02-24 09:50:32'),
(9, 38, 1, '2026-02-24', NULL, 1, '2026-02-24 12:03:41', '2026-02-24 12:03:41'),
(10, 37, 2, '2026-02-25', '2026-03-27', 0, '2026-02-25 08:50:32', '2026-04-04 09:25:51'),
(11, 37, 2, '2026-02-25', '2026-03-27', 0, '2026-02-25 09:12:34', '2026-04-04 09:25:51'),
(12, 37, 3, '2026-02-25', '2026-03-27', 0, '2026-02-25 09:12:49', '2026-04-04 09:25:51'),
(13, 39, 1, '2026-03-11', NULL, 1, '2026-03-11 06:49:23', '2026-03-11 06:49:23'),
(14, 40, 1, '2026-03-31', NULL, 1, '2026-03-31 04:47:46', '2026-03-31 04:47:46'),
(15, 37, 3, '2026-04-04', '2026-05-04', 0, '2026-04-04 09:25:39', '2026-04-04 09:25:51'),
(16, 37, 4, '2026-04-04', '2026-05-04', 1, '2026-04-04 09:25:51', '2026-04-04 09:25:51'),
(17, 41, 1, '2026-04-06', NULL, 1, '2026-04-06 11:03:28', '2026-04-06 11:03:28'),
(18, 42, 1, '2026-05-04', NULL, 1, '2026-05-04 07:48:07', '2026-05-04 07:48:07');

-- --------------------------------------------------------

--
-- Table structure for table `user_subscriptions`
--

CREATE TABLE `user_subscriptions` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `subscription_plan_id` int(11) NOT NULL,
  `used_inquiries` int(11) NOT NULL DEFAULT 0,
  `starts_at` datetime NOT NULL,
  `expires_at` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_subscriptions`
--

INSERT INTO `user_subscriptions` (`id`, `email`, `phone`, `subscription_plan_id`, `used_inquiries`, `starts_at`, `expires_at`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'vikaskumar.think09@gmail.com', '8750768682', 1, 2, '2026-02-21 09:19:39', '2027-02-21 09:19:39', 0, '2026-02-21 03:49:39', '2026-02-21 05:43:47'),
(8, 'vikaskumar.think09@gmail.com', '8750768682', 2, 7, '2026-02-21 11:13:47', '2026-04-22 11:13:47', 1, '2026-02-21 05:43:47', '2026-02-23 10:26:15'),
(9, 'aamir.think4@gmail.com', '8090461918', 1, 1, '2026-05-05 04:50:13', '2027-05-05 04:50:13', 1, '2026-05-05 04:50:13', '2026-05-05 04:50:13');

-- --------------------------------------------------------

--
-- Table structure for table `viewed_properties`
--

CREATE TABLE `viewed_properties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `property_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `viewed_properties`
--

INSERT INTO `viewed_properties` (`id`, `user_id`, `property_id`, `created_at`, `updated_at`) VALUES
(9, 40, 8, '2026-04-01 10:44:01', '2026-04-01 10:44:01'),
(10, 40, 12, '2026-04-01 11:08:59', '2026-04-01 11:08:59'),
(11, 40, 40, '2026-04-01 11:28:31', '2026-04-01 11:28:31'),
(12, 40, 46, '2026-04-02 05:00:31', '2026-04-02 05:00:31'),
(13, 40, 10, '2026-04-02 05:26:32', '2026-04-02 05:26:32'),
(14, 37, 7, '2026-04-02 09:21:10', '2026-04-02 09:21:10'),
(15, 40, 6, '2026-04-02 09:36:47', '2026-04-02 09:36:47'),
(16, 37, 6, '2026-04-02 09:44:13', '2026-04-02 09:44:13'),
(17, 37, 46, '2026-04-02 09:48:40', '2026-04-02 09:48:40'),
(18, 37, 37, '2026-04-02 09:51:36', '2026-04-02 09:51:36'),
(19, 37, 40, '2026-04-02 10:17:09', '2026-04-02 10:17:09'),
(20, 39, 7, '2026-04-06 08:28:26', '2026-04-06 08:28:26'),
(21, 37, 38, '2026-04-07 07:30:39', '2026-04-07 07:30:39'),
(22, 37, 12, '2026-04-07 08:11:51', '2026-04-07 08:11:51'),
(23, 39, 37, '2026-04-07 11:07:29', '2026-04-07 11:07:29'),
(24, 37, 50, '2026-04-07 11:30:28', '2026-04-07 11:30:28'),
(25, 39, 12, '2026-04-08 05:04:06', '2026-04-08 05:04:06'),
(26, 39, 46, '2026-04-08 06:55:08', '2026-04-08 06:55:08'),
(27, 39, 38, '2026-04-08 07:35:01', '2026-04-08 07:35:01'),
(28, 39, 40, '2026-04-08 09:44:39', '2026-04-08 09:44:39'),
(29, 39, 9, '2026-04-08 11:27:46', '2026-04-08 11:27:46'),
(30, 39, 11, '2026-04-08 12:45:55', '2026-04-08 12:45:55'),
(31, 34, 47, '2026-04-09 08:38:33', '2026-04-09 08:38:33'),
(32, 34, 8, '2026-04-09 08:39:51', '2026-04-09 08:39:51'),
(33, 34, 51, '2026-04-09 09:15:56', '2026-04-09 09:15:56'),
(34, 34, 44, '2026-04-09 09:17:02', '2026-04-09 09:17:02'),
(35, 34, 46, '2026-04-09 09:56:11', '2026-04-09 09:56:11'),
(36, 34, 17, '2026-04-09 11:25:38', '2026-04-09 11:25:38'),
(37, 39, 51, '2026-04-09 11:56:46', '2026-04-09 11:56:46'),
(38, 39, 48, '2026-04-17 07:42:20', '2026-04-17 07:42:20'),
(39, 39, 52, '2026-04-17 07:44:00', '2026-04-17 07:44:00'),
(40, 42, 37, '2026-05-04 10:26:16', '2026-05-04 10:26:16'),
(41, 42, 47, '2026-05-04 11:47:24', '2026-05-04 11:47:24'),
(42, 42, 5, '2026-05-05 04:48:59', '2026-05-05 04:48:59'),
(43, 42, 10, '2026-05-05 04:55:07', '2026-05-05 04:55:07'),
(44, 42, 52, '2026-05-05 07:24:51', '2026-05-05 07:24:51');

-- --------------------------------------------------------

--
-- Table structure for table `why_choose_us`
--

CREATE TABLE `why_choose_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `why_choose_us`
--

INSERT INTO `why_choose_us` (`id`, `title`, `description`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'End-to-End Solar Solutions', '<p>From site assessment and system design to installation, monitoring, and maintenance, we follow a structured, end-to-end approach. Each stage is optimized to eliminate energy losses and ensure seamless solar power generation for daily use.</p>', 'why-choose-us/1766211086_69463e0e6547a.png', 1, '2025-12-20 00:25:09', '2026-01-07 11:51:35'),
(2, 'MNRE-Compliant Quality Standards', '<p>All our solar solutions comply with MNRE and Indian renewable energy standards, ensuring safety, efficiency, and reliability. This compliance gives homeowners, businesses, and industries confidence in system performance and regulatory approval.</p>', 'why-choose-us/1766211097_69463e19908fc.png', 1, '2025-12-20 00:38:22', '2026-01-07 11:51:05'),
(3, 'High-Efficiency Solar Panels & Components', '<p>We use advanced, high-performance solar panels and certified components to ensure maximum energy generation. Every system is designed to deliver consistent output, durability, and long-term value.</p>', 'why-choose-us/1766211117_69463e2d4cedf.png', 1, '2025-12-20 00:39:09', '2026-01-07 11:50:50'),
(4, 'Expert Installation & Timely Execution', '<p>A solar project’s success depends on proper planning and execution. Our trained professionals ensure precise installation, adherence to safety standards, and on-time project completion across residential, commercial, and industrial sites.</p>', 'why-choose-us/1766211142_69463e46bcef6.png', 1, '2025-12-20 00:42:22', '2026-01-07 11:50:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `addresses_user_id_foreign` (`user_id`);

--
-- Indexes for table `amenities`
--
ALTER TABLE `amenities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `amenity_property`
--
ALTER TABLE `amenity_property`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_amenity_property_property` (`property_id`),
  ADD KEY `fk_amenity_property_amenity` (`amenity_id`);

--
-- Indexes for table `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buy_now_orders`
--
ALTER TABLE `buy_now_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buy_now_orders_product_id_index` (`product_id`);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_reviews`
--
ALTER TABLE `client_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`);

--
-- Indexes for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_addresses_customer_id_index` (`customer_id`);

--
-- Indexes for table `customer_comments`
--
ALTER TABLE `customer_comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_orders`
--
ALTER TABLE `customer_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_orders_order_number_unique` (`order_number`);

--
-- Indexes for table `customer_order_items`
--
ALTER TABLE `customer_order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `distributors`
--
ALTER TABLE `distributors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `distributors_user_id_foreign` (`user_id`);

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
-- Indexes for table `login_otps`
--
ALTER TABLE `login_otps`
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
-- Indexes for table `nearby_places`
--
ALTER TABLE `nearby_places`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_id` (`property_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `otps`
--
ALTER TABLE `otps`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `owner_otps`
--
ALTER TABLE `owner_otps`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`);

--
-- Indexes for table `product_comments`
--
ALTER TABLE `product_comments`
  ADD PRIMARY KEY (`id`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_services`
--
ALTER TABLE `product_services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_services_slug_unique` (`slug`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `properties_plan_id_foreign` (`plan_id`);

--
-- Indexes for table `property_images`
--
ALTER TABLE `property_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_property_id` (`property_id`);

--
-- Indexes for table `property_inquiries`
--
ALTER TABLE `property_inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `property_inquiries_customer_id_foreign` (`seller_id`),
  ADD KEY `property_inquiries_property_id_foreign` (`property_id`);

--
-- Indexes for table `property_leads`
--
ALTER TABLE `property_leads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `property_videos`
--
ALTER TABLE `property_videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_property_id` (`property_id`);

--
-- Indexes for table `recent_searches`
--
ALTER TABLE `recent_searches`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `service_areas`
--
ALTER TABLE `service_areas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shortlisted_properties`
--
ALTER TABLE `shortlisted_properties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shortlisted_properties_user_id_property_id_unique` (`user_id`,`property_id`);

--
-- Indexes for table `social_settings`
--
ALTER TABLE `social_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `user_plans`
--
ALTER TABLE `user_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_plans_user` (`user_id`),
  ADD KEY `fk_user_plans_plan` (`plan_id`);

--
-- Indexes for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_subscription_plan` (`subscription_plan_id`);

--
-- Indexes for table `viewed_properties`
--
ALTER TABLE `viewed_properties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `viewed_properties_user_id_property_id_unique` (`user_id`,`property_id`);

--
-- Indexes for table `why_choose_us`
--
ALTER TABLE `why_choose_us`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `amenities`
--
ALTER TABLE `amenities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `amenity_property`
--
ALTER TABLE `amenity_property`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `areas`
--
ALTER TABLE `areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `buy_now_orders`
--
ALTER TABLE `buy_now_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `client_reviews`
--
ALTER TABLE `client_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_comments`
--
ALTER TABLE `customer_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_orders`
--
ALTER TABLE `customer_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_order_items`
--
ALTER TABLE `customer_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `distributors`
--
ALTER TABLE `distributors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
-- AUTO_INCREMENT for table `login_otps`
--
ALTER TABLE `login_otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `nearby_places`
--
ALTER TABLE `nearby_places`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `otps`
--
ALTER TABLE `otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `owner_otps`
--
ALTER TABLE `owner_otps`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `product_comments`
--
ALTER TABLE `product_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_services`
--
ALTER TABLE `product_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `property_images`
--
ALTER TABLE `property_images`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `property_inquiries`
--
ALTER TABLE `property_inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `property_leads`
--
ALTER TABLE `property_leads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `property_videos`
--
ALTER TABLE `property_videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `recent_searches`
--
ALTER TABLE `recent_searches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `service_areas`
--
ALTER TABLE `service_areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shortlisted_properties`
--
ALTER TABLE `shortlisted_properties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `social_settings`
--
ALTER TABLE `social_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `user_plans`
--
ALTER TABLE `user_plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `viewed_properties`
--
ALTER TABLE `viewed_properties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `why_choose_us`
--
ALTER TABLE `why_choose_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `amenity_property`
--
ALTER TABLE `amenity_property`
  ADD CONSTRAINT `fk_amenity_property_amenity` FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_amenity_property_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `distributors`
--
ALTER TABLE `distributors`
  ADD CONSTRAINT `distributors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `nearby_places`
--
ALTER TABLE `nearby_places`
  ADD CONSTRAINT `nearby_places_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `properties_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `property_inquiries`
--
ALTER TABLE `property_inquiries`
  ADD CONSTRAINT `property_inquiries_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_plans`
--
ALTER TABLE `user_plans`
  ADD CONSTRAINT `fk_user_plans_plan` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user_plans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
  ADD CONSTRAINT `fk_subscription_plan` FOREIGN KEY (`subscription_plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
