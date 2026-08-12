-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2026 at 10:07 PM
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
-- Database: `blackhart`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('super_admin','admin','staff') NOT NULL DEFAULT 'admin',
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `full_name`, `email`, `avatar`, `role`, `last_login_at`, `last_login_ip`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Head Bartender', 'admin@theblackhart.com', NULL, 'super_admin', '2026-08-08 09:55:26', '::1', 'active', '2026-08-08 02:52:01', '2026-08-08 04:55:26');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(180) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `event_type` enum('live_music','dj_night','quiz_night','karaoke','sports_night','comedy_night','special_event') NOT NULL DEFAULT 'special_event',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('published','draft','cancelled') NOT NULL DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_categories`
--

CREATE TABLE `menu_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL DEFAULT 0.00,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `opening_hours`
--

CREATE TABLE `opening_hours` (
  `id` int(10) UNSIGNED NOT NULL,
  `day` enum('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
  `open_time` time DEFAULT NULL,
  `close_time` time DEFAULT NULL,
  `is_closed` tinyint(1) NOT NULL DEFAULT 0,
  `note` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `opening_hours`
--

INSERT INTO `opening_hours` (`id`, `day`, `open_time`, `close_time`, `is_closed`, `note`) VALUES
(1, 'monday', '18:00:00', '03:00:00', 0, NULL),
(2, 'tuesday', '18:00:00', '03:00:00', 0, NULL),
(3, 'wednesday', '18:00:00', '03:00:00', 0, NULL),
(4, 'thursday', '18:00:00', '03:00:00', 0, NULL),
(5, 'friday', '18:00:00', '03:00:00', 0, NULL),
(6, 'saturday', '18:00:00', '03:00:00', 0, NULL),
(7, 'sunday', '18:00:00', '03:00:00', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `guests` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `special_request` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `title` varchar(150) DEFAULT NULL,
  `content` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seo_settings`
--

CREATE TABLE `seo_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `page` varchar(50) NOT NULL,
  `meta_title` varchar(180) DEFAULT NULL,
  `meta_description` varchar(320) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `og_title` varchar(180) DEFAULT NULL,
  `og_description` varchar(320) DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `robots` varchar(80) NOT NULL DEFAULT 'index,follow',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seo_settings`
--

INSERT INTO `seo_settings` (`id`, `page`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `robots`, `updated_at`) VALUES
(1, 'home', 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Triple 7 Lounge Bar in Business Bay, Dubai, offering food, dancing, live performances, outdoor seating, happy hour food, arcade games, and a trendy upscale atmosphere.', 'bar à cocktails, cocktails, Paris, Quartier Latin, bar Paris', NULL, 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Experience the pulse of Business Bay. Live performances, dancing, and upscale dining at Triple 7 Lounge Bar.', NULL, 'index,follow', '2026-08-09 15:36:20'),
(2, 'about', 'About Us | Triple 7 Lounge Bar Dubai', 'Discover Triple 7 Lounge Bar, a women-owned, upscale sanctuary in Business Bay, Dubai. Wheelchair accessible with valet parking and live performances.', 'about, history, pub story', NULL, 'About Triple 7 Lounge Bar', 'A trendy, cozy, and upscale lounge bar on Marasi Drive, Dubai.', NULL, 'index,follow', '2026-08-09 15:36:20'),
(3, 'menu', 'Menu | Triple 7 Lounge Bar Dubai', 'Explore the menu at Triple 7 Lounge Bar in Business Bay, Dubai. Happy hour food, premium drinks, and upscale dining options.', 'menu, drinks, food, cocktails', NULL, 'Menu | Triple 7 Lounge Bar', 'Food, happy hour specials, and premium drinks in Business Bay.', NULL, 'index,follow', '2026-08-09 15:36:20'),
(4, 'events', 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Triple 7 Lounge Bar in Business Bay, Dubai, offering food, dancing, live performances, outdoor seating, happy hour food, arcade games, and a trendy upscale atmosphere.', 'events, live music, quiz, dj', NULL, 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Experience the pulse of Business Bay. Live performances, dancing, and upscale dining at Triple 7 Lounge Bar.', NULL, 'index,follow', '2026-08-09 15:36:20'),
(5, 'gallery', 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Triple 7 Lounge Bar in Business Bay, Dubai, offering food, dancing, live performances, outdoor seating, happy hour food, arcade games, and a trendy upscale atmosphere.', 'gallery, photos, pub', NULL, 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Experience the pulse of Business Bay. Live performances, dancing, and upscale dining at Triple 7 Lounge Bar.', NULL, 'index,follow', '2026-08-09 15:36:20'),
(6, 'reservations', 'Reservations | Triple 7 Lounge Bar Dubai', 'Reserve your table at Triple 7 Lounge Bar in Business Bay, Dubai. Perfect for groups, tourists, and solo dining.', 'reservations, booking, table', NULL, 'Reserve a Table | Triple 7 Lounge Bar', 'Book your night out in Business Bay, Dubai.', NULL, 'index,follow', '2026-08-09 15:36:20'),
(7, 'contact', 'Contact | Triple 7 Lounge Bar Dubai', 'Contact Triple 7 Lounge Bar on Marasi Dr, Business Bay, Dubai. Call +971 56 690 0777 for reservations and directions.', 'contact, location, phone', NULL, 'Contact Us | Triple 7 Lounge Bar', 'Find us in Business Bay, Dubai. Valet parking available.', NULL, 'index,follow', '2026-08-09 15:36:20'),
(8, 'reviews', 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Triple 7 Lounge Bar in Business Bay, Dubai, offering food, dancing, live performances, outdoor seating, happy hour food, arcade games, and a trendy upscale atmosphere.', 'reviews, ratings, testimonials', NULL, 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Experience the pulse of Business Bay. Live performances, dancing, and upscale dining at Triple 7 Lounge Bar.', NULL, 'index,follow', '2026-08-09 15:36:20'),
(9, '404', 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Triple 7 Lounge Bar in Business Bay, Dubai, offering food, dancing, live performances, outdoor seating, happy hour food, arcade games, and a trendy upscale atmosphere.', NULL, NULL, 'Triple 7 Lounge Bar | Lounge Bar in Business Bay, Dubai', 'Experience the pulse of Business Bay. Live performances, dancing, and upscale dining at Triple 7 Lounge Bar.', NULL, 'index,follow', '2026-08-09 15:36:20');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'pub_name', 'Triple 7 Lounge Bar', '2026-08-09 15:36:20'),
(2, 'tagline', 'Where Dubai Nights Come Alive', '2026-08-09 15:36:20'),
(3, 'logo', 'assets/images/logo/logo.svg', '2026-08-08 16:26:59'),
(4, 'phone', '+971566900777', '2026-08-09 15:36:20'),
(5, 'email', '', '2026-08-08 16:26:59'),
(6, 'address', 'Marasi Dr - Business Bay - Dubai - United Arab Emirates', '2026-08-09 15:36:20'),
(7, 'city', 'Dubai', '2026-08-09 15:36:20'),
(8, 'currency', 'AED', '2026-08-09 15:36:20'),
(9, 'footer_text', 'A trendy, upscale lounge bar in the heart of Business Bay, Dubai.', '2026-08-09 15:36:20'),
(10, 'social_facebook', '', '2026-08-08 16:26:59'),
(11, 'social_instagram', '', '2026-08-08 16:26:59'),
(12, 'social_x', '', '2026-08-08 16:26:59'),
(13, 'social_tiktok', '', '2026-08-08 16:26:59'),
(14, 'reservation_min_guests', '1', '2026-08-08 02:52:01'),
(15, 'reservation_max_guests', '20', '2026-08-08 02:52:01'),
(16, 'reservation_notice', 'For large groups or VIP table service, please call us directly.', '2026-08-09 15:36:20'),
(17, 'google_verification', '', '2026-08-08 02:52:01'),
(18, 'map_directions_url', 'https://www.google.com/maps/search/?api=1&query=Triple+7+Lounge+Bar+Marasi+Dr+Business+Bay+Dubai', '2026-08-09 15:36:20'),
(19, 'map_embed_url', 'https://www.openstreetmap.org/export/embed.html?bbox=55.2500%2C25.1800%2C55.2800%2C25.2000&layer=mapnik&marker=25.1900%2C55.2650', '2026-08-09 15:36:20'),
(20, 'google_rating', '', '2026-08-09 15:36:20'),
(21, 'google_reviews_count', '', '2026-08-09 15:36:20'),
(22, 'google_reviews_url', '', '2026-08-09 15:36:20'),
(23, 'phone_display', '+971 56 690 0777', '2026-08-09 15:36:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admins_username` (`username`),
  ADD UNIQUE KEY `uq_admins_email` (`email`),
  ADD KEY `idx_admins_status` (`status`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_msg_read` (`is_read`),
  ADD KEY `idx_msg_created` (`created_at`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_customers_email` (`email`),
  ADD KEY `idx_customers_phone` (`phone`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_events_slug` (`slug`),
  ADD KEY `idx_events_date` (`event_date`),
  ADD KEY `idx_events_status` (`status`),
  ADD KEY `idx_events_featured` (`is_featured`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_gallery_category` (`category`),
  ADD KEY `idx_gallery_status` (`status`);

--
-- Indexes for table `menu_categories`
--
ALTER TABLE `menu_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_menucat_slug` (`slug`),
  ADD KEY `idx_menucat_status_sort` (`status`,`sort_order`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_menuitem_slug` (`slug`),
  ADD KEY `idx_menuitem_category` (`category_id`),
  ADD KEY `idx_menuitem_status` (`status`),
  ADD KEY `idx_menuitem_featured` (`is_featured`);

--
-- Indexes for table `opening_hours`
--
ALTER TABLE `opening_hours`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hours_day` (`day`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_res_date` (`reservation_date`),
  ADD KEY `idx_res_status` (`status`),
  ADD KEY `idx_res_customer` (`customer_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reviews_status` (`status`),
  ADD KEY `idx_reviews_rating` (`rating`),
  ADD KEY `idx_reviews_customer` (`customer_id`);

--
-- Indexes for table `seo_settings`
--
ALTER TABLE `seo_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_seo_page` (`page`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_settings_key` (`setting_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `menu_categories`
--
ALTER TABLE `menu_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `opening_hours`
--
ALTER TABLE `opening_hours`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `seo_settings`
--
ALTER TABLE `seo_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `fk_menuitem_category` FOREIGN KEY (`category_id`) REFERENCES `menu_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `fk_res_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
