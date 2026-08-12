-- =====================================================================
--  THE BLACK HART — Premium Pub Website
--  File:    database/database.sql
--  Purpose: Complete MySQL schema (12 tables) — Step 2
--  Engine:  InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
--
--  Import options:
--    1) phpMyAdmin  →  Import  →  choose this file
--    2) CLI         →  mysql -u root -p < database.sql
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

-- ---------------------------------------------------------------------
-- Database
-- ---------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `blackhart`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `blackhart`;

-- ---------------------------------------------------------------------
-- Drop existing tables (safe re-runs). Children first, then parents.
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `seo_settings`;
DROP TABLE IF EXISTS `opening_hours`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `reservations`;
DROP TABLE IF EXISTS `gallery`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `menu_items`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `menu_categories`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `admins`;


-- =====================================================================
-- 1) ADMINS
-- =====================================================================
CREATE TABLE `admins` (
  `id`            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(50)      NOT NULL,
  `password_hash` VARCHAR(255)     NOT NULL,
  `full_name`     VARCHAR(100)     NOT NULL,
  `email`         VARCHAR(150)     NOT NULL,
  `avatar`        VARCHAR(255)     DEFAULT NULL,
  `role`          ENUM('super_admin','admin','staff') NOT NULL DEFAULT 'admin',
  `last_login_at` DATETIME         DEFAULT NULL,
  `last_login_ip` VARCHAR(45)      DEFAULT NULL,
  `status`        ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`),
  KEY `idx_admins_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 2) SETTINGS  (key/value — drives all branding)
-- =====================================================================
CREATE TABLE `settings` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key`  VARCHAR(100) NOT NULL,
  `setting_value` TEXT        DEFAULT NULL,
  `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 3) MENU CATEGORIES
-- =====================================================================
CREATE TABLE `menu_categories` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(100) NOT NULL,
  `slug`        VARCHAR(120) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `icon`        VARCHAR(50)  DEFAULT NULL,
  `sort_order`  INT          NOT NULL DEFAULT 0,
  `status`      ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_menucat_slug` (`slug`),
  KEY `idx_menucat_status_sort` (`status`,`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 4) CUSTOMERS  (parent of reservations/reviews)
-- =====================================================================
CREATE TABLE `customers` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `email`      VARCHAR(150) DEFAULT NULL,
  `phone`      VARCHAR(30)  DEFAULT NULL,
  `notes`      TEXT         DEFAULT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_customers_email` (`email`),
  KEY `idx_customers_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 5) MENU ITEMS
-- =====================================================================
CREATE TABLE `menu_items` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name`        VARCHAR(150) NOT NULL,
  `slug`        VARCHAR(170) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  `price`       DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  `image`       VARCHAR(255) DEFAULT NULL,
  `is_featured` TINYINT(1)   NOT NULL DEFAULT 0,
  `status`      ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `sort_order`  INT          NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_menuitem_slug` (`slug`),
  KEY `idx_menuitem_category` (`category_id`),
  KEY `idx_menuitem_status` (`status`),
  KEY `idx_menuitem_featured` (`is_featured`),
  CONSTRAINT `fk_menuitem_category`
    FOREIGN KEY (`category_id`) REFERENCES `menu_categories` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 6) EVENTS
-- =====================================================================
CREATE TABLE `events` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(180) NOT NULL,
  `slug`        VARCHAR(200) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  `event_date`  DATE         NOT NULL,
  `event_time`  TIME         DEFAULT NULL,
  `end_time`    TIME         DEFAULT NULL,
  `image`       VARCHAR(255) DEFAULT NULL,
  `location`    VARCHAR(150) DEFAULT NULL,
  `event_type`  ENUM('live_music','dj_night','quiz_night','karaoke','sports_night','comedy_night','special_event')
                NOT NULL DEFAULT 'special_event',
  `is_featured` TINYINT(1)   NOT NULL DEFAULT 0,
  `status`      ENUM('published','draft','cancelled') NOT NULL DEFAULT 'published',
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_events_slug` (`slug`),
  KEY `idx_events_date` (`event_date`),
  KEY `idx_events_status` (`status`),
  KEY `idx_events_featured` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 7) GALLERY
-- =====================================================================
CREATE TABLE `gallery` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(150) DEFAULT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `image`       VARCHAR(255) NOT NULL,
  `category`    VARCHAR(80)  DEFAULT NULL,
  `sort_order`  INT          NOT NULL DEFAULT 0,
  `status`      ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_gallery_category` (`category`),
  KEY `idx_gallery_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 8) RESERVATIONS
-- =====================================================================
CREATE TABLE `reservations` (
  `id`               INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `customer_id`      INT UNSIGNED    DEFAULT NULL,
  `name`             VARCHAR(120)    NOT NULL,
  `email`            VARCHAR(150)    DEFAULT NULL,
  `phone`            VARCHAR(30)     DEFAULT NULL,
  `reservation_date` DATE            NOT NULL,
  `reservation_time` TIME            NOT NULL,
  `guests`           TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `special_request`  TEXT            DEFAULT NULL,
  `status`           ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_res_date` (`reservation_date`),
  KEY `idx_res_status` (`status`),
  KEY `idx_res_customer` (`customer_id`),
  CONSTRAINT `fk_res_customer`
    FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 9) REVIEWS
-- =====================================================================
CREATE TABLE `reviews` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_id` INT UNSIGNED DEFAULT NULL,
  `name`        VARCHAR(120) NOT NULL,
  `rating`      TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `title`       VARCHAR(150) DEFAULT NULL,
  `content`     TEXT         NOT NULL,
  `status`      ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_reviews_status` (`status`),
  KEY `idx_reviews_rating` (`rating`),
  KEY `idx_reviews_customer` (`customer_id`),
  CONSTRAINT `fk_reviews_customer`
    FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 10) CONTACT MESSAGES
-- =====================================================================
CREATE TABLE `contact_messages` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `phone`      VARCHAR(30)  DEFAULT NULL,
  `subject`    VARCHAR(180) DEFAULT NULL,
  `message`    TEXT         NOT NULL,
  `is_read`    TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_msg_read` (`is_read`),
  KEY `idx_msg_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 11) OPENING HOURS
-- =====================================================================
CREATE TABLE `opening_hours` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `day`        ENUM('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
  `open_time`  TIME         DEFAULT NULL,
  `close_time` TIME         DEFAULT NULL,
  `is_closed`  TINYINT(1)   NOT NULL DEFAULT 0,
  `note`       VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_hours_day` (`day`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================================
-- 12) SEO SETTINGS
-- =====================================================================
CREATE TABLE `seo_settings` (
  `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `page`             VARCHAR(50)  NOT NULL,
  `meta_title`       VARCHAR(180) DEFAULT NULL,
  `meta_description` VARCHAR(320) DEFAULT NULL,
  `meta_keywords`    VARCHAR(255) DEFAULT NULL,
  `canonical_url`    VARCHAR(255) DEFAULT NULL,
  `og_title`         VARCHAR(180) DEFAULT NULL,
  `og_description`   VARCHAR(320) DEFAULT NULL,
  `og_image`         VARCHAR(255) DEFAULT NULL,
  `robots`           VARCHAR(80)  NOT NULL DEFAULT 'index,follow',
  `updated_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_seo_page` (`page`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS = 1;


baba yaga 

USE `blackhart`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DELETE FROM `menu_items`;
DELETE FROM `menu_categories`;
DELETE FROM `events`;
DELETE FROM `gallery`;
DELETE FROM `reviews`;
DELETE FROM `reservations`;
DELETE FROM `contact_messages`;
DELETE FROM `customers`;

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('pub_name', 'Baba Yaga'),
('tagline', 'Le cocktail bar mystérieux au cœur de Paris'),
('logo', 'assets/images/logo/logo.svg'),
('phone', '+33 6 58 13 21 68'),
('email', ''),
('address', '1 Rue des Grands Degrés, Paris'),
('city', 'Paris'),
('currency', '€'),
('footer_text', 'Bar à cocktails au cœur de Paris.'),
('social_facebook', ''),
('social_instagram', ''),
('social_x', ''),
('social_tiktok', ''),
('reservation_min_guests', '1'),
('reservation_max_guests', '20'),
('reservation_notice', 'Pour les groupes de plus de 20 personnes, merci de nous appeler directement.'),
('google_verification', ''),
('map_directions_url', 'https://www.google.com/maps/search/?api=1&query=Baba%20Yaga%2C%201%20Rue%20des%20Grands%20Degr%C3%A9s%2C%20Paris'),
('map_embed_url', 'https://www.openstreetmap.org/export/embed.html?bbox=2.3485%2C48.8479%2C2.3585%2C48.8519&layer=mapnik&marker=48.8499%2C2.3535'),
('google_rating', '4,8'),
('google_reviews_count', '455'),
('google_reviews_url', 'https://www.google.com/maps/search/?api=1&query=Baba%20Yaga%20Paris')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

INSERT INTO `menu_categories`
  (`id`, `name`, `slug`, `description`, `icon`, `sort_order`, `status`) VALUES
(1, 'Cocktails Signature', 'cocktails-signature', 'Les créations emblématiques du bar', 'bi-stars', 1, 'active'),
(2, 'Cocktails Classiques', 'cocktails-classiques', 'Les incontournables, exécutés avec précision', 'bi-cup-straw', 2, 'active'),
(3, 'Sans Alcool', 'sans-alcool', 'Créations sans alcool', 'bi-droplet', 3, 'active'),
(4, 'Bières', 'bieres', 'Sélection de bières', 'bi-mug', 4, 'active'),
(5, 'Vins', 'vins', 'Vins au verre et à la bouteille', 'bi-flower1', 5, 'active'),
(6, 'Spiritueux', 'spiritueux', 'Whiskies, rhums et autres spiritueux', 'bi-gem', 6, 'active')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `gallery` (`title`, `description`, `image`, `category`, `sort_order`, `status`) VALUES
('Le comptoir', 'Le bar principal, entre bois sombre et laiton', 'assets/images/hero/hero-bar.jpg', 'le-bar', 1, 'active'),
('Salon intimiste', 'Un coin feutré pour vos soirées', 'assets/images/interior/velvet.jpg', 'le-bar', 2, 'active'),
('Cocktail fumé', 'Un grand glaçon, une note fumée', 'assets/images/cocktails/smoked.jpg', 'cocktails', 3, 'active'),
('Création en coupe', 'Servi frais, sans glace', 'assets/images/cocktails/coupe.jpg', 'cocktails', 4, 'active'),
('Aux herbes', 'Fraîcheur botanique et fruits noirs', 'assets/images/cocktails/berry.jpg', 'cocktails', 5, 'active'),
('Le geste précis', 'Chaque cocktail est préparé à la commande', 'assets/images/about/bartender.jpg', 'ambiance', 6, 'active'),
('Entre amis', 'Lever de verres au cœur de la nuit', 'assets/images/ambiance/toast.jpg', 'ambiance', 7, 'active'),
('Soirées au bar', 'Une atmosphère qui monte en intensité', 'assets/images/ambiance/soiree.jpg', 'soirees', 8, 'active'),
('Au cœur de Paris', 'Une ruelle discrète du Quartier Latin', 'assets/images/paris/street.jpg', 'paris', 9, 'active');

UPDATE `opening_hours` SET `open_time` = NULL, `close_time` = NULL, `is_closed` = 0, `note` = 'Horaires à confirmer';
UPDATE `opening_hours` SET `open_time` = '16:00:00, ' , `close_time` = NULL, `note` = NULL WHERE `day` = 'saturday';
UPDATE `opening_hours` SET `open_time` = '16:00:00', `close_time` = '02:00:00', `note` = NULL WHERE `day` = 'saturday';

UPDATE `seo_settings` SET
  `meta_title` = 'Baba Yaga | Bar à cocktails à Paris',
  `meta_description` = 'Baba Yaga, bar à cocktails au cœur de Paris, 1 Rue des Grands Degrés. Cocktails créatifs, atmosphère élégante et mystérieuse. Réservation recommandée.',
  `meta_keywords` = 'bar à cocktails, cocktails, Paris, Quartier Latin, bar Paris',
  `og_title` = 'Baba Yaga | Bar à cocktails à Paris',
  `og_description` = 'Cocktails créatifs et atmosphère unique au cœur de Paris.',
  `robots` = 'index,follow'
WHERE `page` = 'home';

UPDATE `seo_settings` SET
  `meta_title` = 'À propos | Baba Yaga, bar à cocktails à Paris',
  `meta_description` = 'Découvrez Baba Yaga, un cocktail bar au caractère unique situé 1 Rue des Grands Degrés à Paris. Atmosphère chaleureuse et mystérieuse, créations originales.',
  `og_title` = 'À propos | Baba Yaga',
  `og_description` = 'Un cocktail bar au caractère unique au cœur de Paris.',
  `robots` = 'index,follow'
WHERE `page` = 'about';

UPDATE `seo_settings` SET
  `meta_title` = 'La carte | Baba Yaga, bar à cocktails à Paris',
  `meta_description` = 'La carte de Baba Yaga : cocktails signature, classiques, sans alcool, bières, vins et spiritueux. 1 Rue des Grands Degrés, Paris.',
  `og_title` = 'La carte | Baba Yaga',
  `og_description` = 'Cocktails signature, classiques et spiritueux au cœur de Paris.',
  `robots` = 'index,follow'
WHERE `page` = 'menu';

UPDATE `seo_settings` SET
  `meta_title` = 'Événements | Baba Yaga, bar à cocktails à Paris',
  `meta_description` = 'Soirées et événements du bar Baba Yaga à Paris. Découvrez prochainement notre programmation.',
  `og_title` = 'Événements | Baba Yaga',
  `og_description` = 'Les soirées et événements de Baba Yaga, à Paris.',
  `robots` = 'index,follow'
WHERE `page` = 'events';

UPDATE `seo_settings` SET
  `meta_title` = 'Galerie | Baba Yaga, bar à cocktails à Paris',
  `meta_description` = 'Plongez dans l’atmosphère de Baba Yaga : cocktails, bar feutré et nuits parisiennes en images.',
  `og_title` = 'Galerie | Baba Yaga',
  `og_description` = 'L’atmosphère de Baba Yaga en images.',
  `robots` = 'index,follow'
WHERE `page` = 'gallery';

UPDATE `seo_settings` SET
  `meta_title` = 'Réservation | Baba Yaga, bar à cocktails à Paris',
  `meta_description` = 'Réservez votre table chez Baba Yaga, bar à cocktails au cœur de Paris, 1 Rue des Grands Degrés. Confirmation rapide par téléphone.',
  `og_title` = 'Réservation | Baba Yaga',
  `og_description` = 'Réservez votre table au cœur de Paris.',
  `robots` = 'index,follow'
WHERE `page` = 'reservations';

UPDATE `seo_settings` SET
  `meta_title` = 'Contact | Baba Yaga, bar à cocktails à Paris',
  `meta_description` = 'Contactez Baba Yaga : 1 Rue des Grands Degrés, Paris. Téléphone : +33 6 58 13 21 68. Itinéraire et réservation.',
  `og_title` = 'Contact | Baba Yaga',
  `og_description` = 'Nous trouver au cœur de Paris.',
  `robots` = 'index,follow'
WHERE `page` = 'contact';

UPDATE `seo_settings` SET
  `meta_title` = 'Avis | Baba Yaga, bar à cocktails à Paris',
  `meta_description` = 'Baba Yaga est noté 4,8 sur 5 sur la base de 455 avis Google. Découvrez pourquoi.',
  `og_title` = 'Avis | Baba Yaga',
  `og_description` = '4,8/5 — 455 avis Google.',
  `robots` = 'index,follow'
WHERE `page` = 'reviews';

UPDATE `seo_settings` SET
  `meta_title` = 'Page introuvable | Baba Yaga',
  `meta_description` = 'La page demandée n’existe pas. Retournez à l’accueil de Baba Yaga.',
  `robots` = 'noindex,follow'
WHERE `page` = '404';

SET FOREIGN_KEY_CHECKS = 1;