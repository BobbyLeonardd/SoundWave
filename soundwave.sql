-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 06, 2026 at 05:30 PM
-- Server version: 8.0.30
-- PHP Version: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `soundwave`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Gitar & Bass', 'gitar-bass', NULL, '2026-01-13 11:27:48', '2026-01-13 11:27:48'),
(2, 'Drum & Perkusi', 'drum-perkusi', NULL, '2026-01-13 11:27:48', '2026-01-13 11:27:48'),
(3, 'Keyboard & Piano', 'keyboard-piano', NULL, '2026-01-13 11:27:48', '2026-01-13 11:27:48'),
(5, 'Biola & Alat Gesek', 'biola-alat-gesek', NULL, '2026-04-25 05:37:46', '2026-04-25 05:37:46'),
(6, 'Alat Musik Tiup', 'alat-musik-tiup', NULL, '2026-04-25 05:37:46', '2026-04-25 05:37:46'),
(7, 'Amplifier & Efek', 'amplifier-efek', NULL, '2026-04-25 05:37:46', '2026-04-25 05:37:46'),
(8, 'Studio & Recording', 'studio-recording', NULL, '2026-04-25 05:37:46', '2026-04-25 05:37:46'),
(9, 'Aksesoris Musik', 'aksesoris-musik', NULL, '2026-04-25 05:37:46', '2026-04-25 05:37:46'),
(10, 'DJ Equipment', 'dj-equipment', NULL, '2026-04-25 05:37:46', '2026-04-25 05:37:46');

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
(6, '2026_01_13_163608_create_categories_table', 1),
(7, '2026_01_13_163608_create_orders_table', 1),
(8, '2026_01_13_163608_create_products_table', 1),
(9, '2026_01_13_163612_create_order_items_table', 1),
(10, '2026_01_13_190852_create_news_table', 2),
(11, '2026_04_25_131955_add_payment_columns_to_orders_table', 3),
(12, '2026_04_26_062035_add_deleted_at_to_products_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `invoice_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `shipping_cost` decimal(15,2) NOT NULL,
  `grand_total` decimal(15,2) NOT NULL,
  `shipping_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_expired_at` datetime DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `estimated_delivery` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `invoice_number`, `total_price`, `shipping_cost`, `grand_total`, `shipping_address`, `shipping_method`, `payment_method`, `payment_code`, `payment_status`, `payment_expired_at`, `status`, `estimated_delivery`, `created_at`, `updated_at`) VALUES
(1, 3, 'INV-HNTBMLWFDB', 15000000.00, 20000.00, 15020000.00, 'iuhiuh', NULL, NULL, NULL, 'pending', NULL, 'paid', NULL, '2026-01-13 11:28:20', '2026-01-13 11:28:20'),
(2, 5, 'INV-TQMZJXASWW', 2500000.00, 20000.00, 2520000.00, 'ligym', NULL, NULL, NULL, 'failed', NULL, 'paid', NULL, '2026-04-25 05:59:31', '2026-04-25 06:26:37'),
(3, 5, 'INV-CAEGUCQYPJ', 1800000.00, 50000.00, 1850000.00, 'kaligayam', 'express', 'BCA Virtual Account', 'INV-20260425-HQPCAB3N', 'paid', '2026-04-26 13:26:05', 'dikirim', '2026-04-26', '2026-04-25 06:26:05', '2026-04-26 00:08:54'),
(4, 5, 'INV-5IDAWBITHY', 2800000.00, 20000.00, 2820000.00, 'gdsdfds', 'regular', 'OVO', 'INV-20260426-RKYTHKNC', 'pending', '2026-04-27 06:01:45', 'pending', '2026-04-29', '2026-04-25 23:01:45', '2026-04-25 23:01:45'),
(5, 6, 'INV-KHRIEBNHEM', 2500000.00, 20000.00, 2520000.00, 'jl bromo no.22a', 'regular', 'BCA Virtual Account', 'INV-20260426-75I8G3UH', 'pending', '2026-04-27 06:49:41', 'pending', '2026-04-29', '2026-04-25 23:49:41', '2026-04-25 23:49:41'),
(6, 5, 'INV-BNN9KMPUYJ', 1800000.00, 50000.00, 1850000.00, 'ijho', 'express', 'BCA Virtual Account', 'INV-20260426-G79KJYK7', 'pending', '2026-04-27 07:07:14', 'pending', '2026-04-27', '2026-04-26 00:07:14', '2026-04-26 00:07:14'),
(7, 6, 'INV-A7WGBHMAFN', 5500000.00, 50000.00, 5550000.00, 'jjj', 'express', 'OVO', 'INV-20260426-ZP18P0QK', 'paid', '2026-04-27 08:09:24', 'dikirim', '2026-04-27', '2026-04-26 01:09:24', '2026-04-26 01:10:08'),
(8, 5, 'INV-MRKOCTZIRH', 15000000.00, 8000.00, 15008000.00, 'rt07rw02', 'JNE-REG', 'BCA Virtual Account', 'INV-20260525-YQHULQRC', 'paid', '2026-05-26 12:04:43', 'diproses', '2026-05-28', '2026-05-25 05:04:43', '2026-05-25 05:05:16');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 15000000.00, '2026-01-13 11:28:20', '2026-01-13 11:28:20'),
(2, 2, 5, 1, 2500000.00, '2026-04-25 05:59:31', '2026-04-25 05:59:31'),
(3, 3, 7, 1, 1800000.00, '2026-04-25 06:26:05', '2026-04-25 06:26:05'),
(4, 4, 8, 1, 2800000.00, '2026-04-25 23:01:45', '2026-04-25 23:01:45'),
(5, 5, 5, 1, 2500000.00, '2026-04-25 23:49:41', '2026-04-25 23:49:41'),
(6, 6, 7, 1, 1800000.00, '2026-04-26 00:07:14', '2026-04-26 00:07:14'),
(7, 7, 10, 1, 5500000.00, '2026-04-26 01:09:24', '2026-04-26 01:09:24'),
(8, 8, 6, 1, 15000000.00, '2026-05-25 05:04:43', '2026-05-25 05:04:43');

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
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `stock` int NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `stock`, `image`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Fender Stratocaster Player Series', 'fender-stratocaster-player-series', 'Gitar elektrik legendaris dengan suara clean yang jernih.', 12500000.00, 5, '1768429375.png', '2026-01-13 11:27:48', '2026-01-14 15:22:55', NULL),
(2, 1, 'Yamaha C315 Klasik', 'yamaha-c315-klasik', 'Gitar klasik nilon cocok untuk pemula.', 1200000.00, 20, '1768429288.png', '2026-01-13 11:27:48', '2026-01-14 15:21:28', NULL),
(3, 2, 'Pearl Export EXX Drum Kit', 'pearl-export-exx-drum-kit', 'Drum kit terlaris di dunia, lengkap dengan hardware.', 15000000.00, 2, '1768429452.png', '2026-01-13 11:27:48', '2026-01-14 15:24:12', NULL),
(4, 3, 'Roland XPS-10 Synthesizer', 'roland-xps-10-synthesizer', 'Keyboard synthesizer performa tinggi yang ringan.', 8500000.00, 8, '1768429529.png', '2026-01-13 11:27:48', '2026-01-14 15:25:29', NULL),
(5, 5, 'Yamaha V3SKA Violin', 'yamaha-v3ska-violin', 'Biola akustik berkualitas tinggi yang dirancang khusus untuk pemula dan profesional.', 2500000.00, 8, 'violin_product.png', '2026-04-25 05:37:46', '2026-04-25 23:49:41', NULL),
(6, 6, 'Yamaha YAS-280 Saxophone', 'yamaha-yas-280-saxophone', 'Saksofon alto premium dengan desain elegan dan suara jernih.', 15000000.00, 4, 'saxophone_product.png', '2026-04-25 05:37:46', '2026-05-25 05:04:43', NULL),
(7, 7, 'Marshall MG15G Guitar Amp', 'marshall-mg15g-guitar-amp', 'Amplifier gitar legendaris dengan distorsi yang gahar dan kuat.', 1800000.00, 13, 'amp_product.png', '2026-04-25 05:37:46', '2026-04-26 00:07:14', NULL),
(8, 8, 'Focusrite Scarlett 2i2', 'focusrite-scarlett-2i2', 'Audio interface terlaris di dunia, sangat cocok untuk home studio.', 2800000.00, 7, 'audio_interface_product.png', '2026-04-25 05:37:46', '2026-04-25 23:01:45', NULL),
(9, 9, 'Ernie Ball Regular Slinky', 'ernie-ball-regular-slinky', 'Senar gitar elektrik andalan para musisi profesional.', 120000.00, 50, 'guitar_strings_product.png', '2026-04-25 05:37:46', '2026-04-25 05:37:46', NULL),
(10, 10, 'Pioneer DJ DDJ-FLX4', 'pioneer-dj-ddj-flx4', 'DJ Controller 2-channel terbaik untuk pemula dengan fitur profesional.', 5500000.00, 3, 'dj_controller_product.png', '2026-04-25 05:37:46', '2026-04-26 01:09:24', NULL);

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
  `role` enum('super_admin','admin','customer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin SoundWave', 'superadmin@soundwave.com', NULL, '$2y$10$dBkqqnvQkiB6os.G42F5fuRNXBq9qiVokGFPCG7Eu7w1n/Lxe522G', 'super_admin', NULL, '2026-01-13 11:27:48', '2026-01-13 11:27:48'),
(2, 'Admin Staff', 'admin@soundwave.com', NULL, '$2y$10$jMH0Mm33bbCve3PJf.z9B.OMtIQKC82VBeRHT0JHzByCTZsH9cs6a', 'admin', NULL, '2026-01-13 11:27:48', '2026-01-13 11:27:48'),
(3, 'Pelanggan Setia', 'customer@gmail.com', NULL, '$2y$10$qW4qhz5XS3ws13yQY4zSIe6.j7PG6jhzYxyu62SkoaZ64oL7/bQJS', 'customer', NULL, '2026-01-13 11:27:48', '2026-01-13 11:27:48'),
(4, 'izzul', 'izzul@gmail.com', NULL, '$2y$10$wAhenJVtB/4PXBhU4v16gOHwWoPGhzJriFVKvfAS6dtdbi73p3rp.', 'customer', NULL, '2026-01-13 12:22:49', '2026-01-13 12:22:49'),
(5, 'bobby', 'bobby@gmail.com', NULL, '$2y$10$EbTM1OqO7bSknn2wH2Fl6OvzRUqd3926kby0Wz0fx/57d8Zep6eqS', 'customer', NULL, '2026-04-25 05:50:36', '2026-04-25 05:50:36'),
(6, 'linda cantik', 'lindacantik@gmail.com', NULL, '$2y$10$o3iQKiI5.QOvXKbkOsSAJOUHjTf6av7M5BT3vjpaH3mlUfuwgpRuu', 'customer', NULL, '2026-04-25 23:47:53', '2026-04-25 23:47:53'),
(7, 'bobleo', 'bobleo@gmail.com', NULL, '$2y$10$HoVELYKpiR/nFQJSK4aUOu2MEwlvIFJovxkGYCbHwaItnXiAB0o8e', 'customer', NULL, '2026-05-18 00:37:15', '2026-05-18 00:37:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_invoice_number_unique` (`invoice_number`),
  ADD UNIQUE KEY `orders_payment_code_unique` (`payment_code`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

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
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
