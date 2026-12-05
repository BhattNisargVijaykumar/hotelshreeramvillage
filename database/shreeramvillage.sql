-- ============================================================================
-- Hotel Shree Ram Village (હોટલ શ્રી રામ વિલેજ) - MySQL / phpMyAdmin Schema
-- Compatible with MySQL 5.7+ / 8.0+ / MariaDB (XAMPP / WAMP / Hostinger)
-- Encoding: utf8mb4 for full Gujarati & English Unicode support
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `shreeramvillage`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `shreeramvillage`;

-- ----------------------------------------------------------------------------
-- 1. Site Settings (Editable via phpMyAdmin or Admin Panel)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('hotel_name_en', 'Hotel Shree Ram Village'),
('hotel_name_gu', 'હોટલ શ્રી રામ વિલેજ'),
('tagline_gu', 'સ્વાદિષ્ટ ગુજરાતી થાળી અને ફન ફેમિલી ટાઇમ'),
('tagline_en', 'Authentic Gujarati Thali & Fun Family Time'),
('address_gu', 'હોટલ શ્રી રામ વિલેજ, દહેગામ–નરોડા રોડ, ગુજરાત - 382305'),
('address_en', 'Hotel Shree Ram Village, Dahegam-Naroda Road, Gujarat - 382305'),
('phone_primary', '+91 91982 60470'),
('phone_secondary', '+91 99906 13510'),
('opening_hours_gu', 'ખુલ્લું છે - સવારે ૧૧ થી રાત્રે ૧૧ વાગ્યા સુધી'),
('opening_hours_en', 'Open Daily: 11:00 AM – 11:00 PM'),
('email', 'info@hotelshreeramvillage.com'),
('about_gu', 'હોટલ શ્રી રામ વિલેજમાં શુદ્ધ ઘી અને પરંપરાગત મસાલાઓથી બનેલી અસલ ગુજરાતી થાળી, તાજું ભોજન અને પરિવાર સાથે આનંદદાયક સમય માણવાનું ઉત્તમ સ્થળ છે.'),
('about_en', 'Hotel Shree Ram Village brings you authentic Gujarati Thali, fresh ingredients, warm traditional hospitality, and a joyful family dining atmosphere.'),
('map_embed_query', 'Dahegam Naroda Road, Gujarat 382305');

-- ----------------------------------------------------------------------------
-- 2. Menu Categories
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `menu_items`;
DROP TABLE IF EXISTS `menu_categories`;

CREATE TABLE `menu_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(80) NOT NULL,
  `name_en` VARCHAR(120) NOT NULL,
  `name_gu` VARCHAR(120) NOT NULL,
  `image_path` VARCHAR(255) DEFAULT 'assets/images/gujarati-thali.jpg',
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `menu_categories` (`id`, `slug`, `name_en`, `name_gu`, `image_path`, `sort_order`, `is_active`) VALUES
(1, 'gujarati-thali', 'Gujarati Thali', 'ગુજરાતી થાળી', 'assets/images/gujarati-thali.jpg', 1, 1),
(2, 'dal', 'Dal', 'દાળ', 'assets/images/menu-pulao.jpg', 2, 1),
(3, 'rice-pulao', 'Rice & Pulao', 'રાઇસ અને પુલાવ', 'assets/images/menu-pulao.jpg', 3, 1),
(4, 'chinese-rice', 'Chinese Rice', 'ચાઇનીઝ રાઇસ', 'assets/images/menu-pulao.jpg', 4, 1),
(5, 'tea-coffee', 'Tea & Coffee', 'ચા - કોફી', 'assets/images/menu-chai.jpg', 5, 1);

-- ----------------------------------------------------------------------------
-- 3. Menu Items
-- ----------------------------------------------------------------------------
CREATE TABLE `menu_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `name_en` VARCHAR(150) NOT NULL,
  `name_gu` VARCHAR(150) NOT NULL,
  `description_en` VARCHAR(255) DEFAULT NULL,
  `description_gu` VARCHAR(255) DEFAULT NULL,
  `price` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  `is_special` TINYINT(1) NOT NULL DEFAULT 0,
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category_id` (`category_id`),
  CONSTRAINT `fk_menu_category` FOREIGN KEY (`category_id`) REFERENCES `menu_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `menu_items` (`category_id`, `name_en`, `name_gu`, `description_en`, `description_gu`, `price`, `is_special`, `sort_order`) VALUES
-- Gujarati Thali
(1, 'Unlimited Gujarati Thali', 'અનલિમિટેડ ગુજરાતી થાળી', '2 Sabzi, Dal, Kadhi, Farsan, Rotis, Rice, Papad, Chaas & Sweet', '૨ શાક, દાળ, કઢી, ફરસાણ, રોટલી, ભાત, પાપડ, છાશ અને મીઠાઈ', 280.00, 1, 1),
(1, 'Special Shree Ram Village Thali', 'સ્પેશિયલ શ્રી રામ વિલેજ થાળી', '3 Sabzi, Kathol, 2 Farsan, Pure Ghee Rotis, Sweet & Shrikhand', '૩ શાક, કઠોળ, ૨ ફરસાણ, શુદ્ધ ઘીની રોટલી, મીઠાઈ અને શ્રીખંડ', 350.00, 1, 2),
(1, 'Kids Gujarati Thali', 'બાળકો માટે ગુજરાતી થાળી', 'Mild flavors curated specially for kids', 'બાળકો માટે ખાસ હળવા સ્વાદની થાળી', 180.00, 0, 3),

-- Dal
(2, 'Dal Fry', 'દાળ ફ્રાય', 'Classic tempered yellow toor dal', 'પરંપરાગત તડકાવાળી દાળ ફ્રાય', 120.00, 0, 1),
(2, 'Dal Fry Butter', 'દાળ ફ્રાય બટર', 'Rich butter-finished yellow dal', 'માખણથી બનેલી સ્વાદિષ્ટ દાળ ફ્રાય', 140.00, 0, 2),
(2, 'Dal Tadka', 'દાળ તડકા', 'Smoky ghee, cumin and garlic tadka', 'જીરું અને લસણના તડકાવાળી દાળ', 150.00, 1, 3),
(2, 'Dal Makhani', 'દાળ મખની', 'Slow-simmered black lentils with cream', 'મલાઈદાર અને ઘટ્ટ દાળ મખની', 170.00, 0, 4),
(2, 'Gujarati Dal', 'ગુજરાતી દાળ', 'Sweet and tangy authentic Gujarati dal', 'ખાટી-મીઠી અસલ ગુજરાતી દાળ', 110.00, 0, 5),

-- Rice & Pulao
(3, 'Plain Steamed Rice', 'સાદા ભાત', 'Steamed aromatic basmati rice', 'ગરમાગરમ બાસમતી ભાત', 80.00, 0, 1),
(3, 'Jeera Rice', 'જીરા રાઇસ', 'Cumin tempered basmati rice', 'ઘી અને જીરાથી વઘારેલા ભાત', 110.00, 0, 2),
(3, 'Veg. Pulao', 'વેજ પુલાવ', 'Garden vegetables cooked with fragrant spices', 'તાજા શાકભાજી અને મસાલા સાથે વેજ પુલાવ', 150.00, 0, 3),
(3, 'Sp. Shree Ram Village Pulao', 'સ્પેશિયલ શ્રી રામ વિલેજ પુલાવ', 'Chef signature dry-fruit & paneer village pulao', 'ડ્રાયફ્રુટ અને પનીર સાથે ખાસ વિલેજ પુલાવ', 190.00, 1, 4),
(3, 'Veg. Biryani', 'વેજ બિરયાની', 'Layered aromatic rice served with raita', 'રાયતા સાથે સ્વાદિષ્ટ વેજ બિરયાની', 180.00, 0, 5),
(3, 'Kashmiri Pulao', 'કાશ્મીરી પુલાવ', 'Mild sweet pulao with fruits and nuts', 'ફળો અને કાજુ-દ્રાક્ષ સાથે કાશ્મીરી પુલાવ', 190.00, 0, 6),

-- Chinese Rice
(4, 'Veg. Fried Rice', 'વેજ ફ્રાઇડ રાઇસ', 'Wok-tossed rice with crunchy veggies', 'તાજા શાકભાજી સાથે વેજ ફ્રાઇડ રાઇસ', 150.00, 0, 1),
(4, 'Manchurian Fried Rice', 'મન્ચુરિયન ફ્રાઇડ રાઇસ', 'Fried rice tossed with veg manchurian balls', 'વેજ મન્ચુરિયન સાથે ફ્રાઇડ રાઇસ', 170.00, 1, 2),
(4, 'Schezwan Fried Rice', 'શેઝવાન ફ્રાઇડ રાઇસ', 'Spicy schezwan wok-tossed rice', 'તીખા શેઝવાન સ્વાદવાળા રાઇસ', 160.00, 0, 3),
(4, 'Chilli Garlic Fried Rice', 'ચિલી ગાર્લિક ફ્રાઇડ રાઇસ', 'Burnt garlic and red chilli flavored rice', 'લસણ અને મરચાના સ્વાદ સાથે ફ્રાઇડ રાઇસ', 170.00, 0, 4),

-- Tea & Coffee
(5, 'Special Masala Chai', 'સ્પેશિયલ મસાલા ચા', 'Freshly brewed cardamom & ginger tea', 'એલચી અને આદુવાળી ગરમાગરમ મસાલા ચા', 30.00, 1, 1),
(5, 'Rajwadi Kulhad Chai', 'રજવાડી કુલ્હડ ચા', 'Served in traditional earthen clay cup', 'માટીના કુલ્હડમાં પીરસાતી ખાસ ચા', 40.00, 0, 2),
(5, 'Hot Coffee', 'હોટ કોફી', 'Creamy frothy hot coffee', 'ફીણવાળી ગરમ કોફી', 50.00, 0, 3),
(5, 'Cold Coffee', 'કોલ્ડ કોફી', 'Chilled blended coffee with ice cream option', 'ઠંડી મજેદાર કોલ્ડ કોફી', 90.00, 0, 4);

-- ----------------------------------------------------------------------------
-- 4. Online Table Bookings
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `table_bookings`;
CREATE TABLE `table_bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `booking_code` VARCHAR(30) NOT NULL,
  `customer_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(25) NOT NULL,
  `guests` INT UNSIGNED NOT NULL DEFAULT 2,
  `booking_date` DATE NOT NULL,
  `booking_time` VARCHAR(20) NOT NULL,
  `booking_type` VARCHAR(80) NOT NULL DEFAULT 'Regular Family Dining',
  `special_request` TEXT NULL,
  `status` ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_booking_code` (`booking_code`),
  KEY `idx_booking_date` (`booking_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Contact Messages
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(25) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Management / Owners & Partners
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `management_team`;
CREATE TABLE `management_team` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name_en` VARCHAR(120) NOT NULL,
  `name_gu` VARCHAR(120) NOT NULL,
  `role_en` VARCHAR(120) NOT NULL,
  `role_gu` VARCHAR(120) NOT NULL,
  `photo_path` VARCHAR(255) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `management_team` (`name_en`, `name_gu`, `role_en`, `role_gu`, `photo_path`, `sort_order`, `is_active`) VALUES
('Partner 1', 'પાર્ટનર ૧', 'Managing Partner', 'મેનેજિંગ પાર્ટનર', 'assets/images/partner-1.jpg', 1, 1),
('Partner 2', 'પાર્ટનર ૨', 'Operations Partner', 'ઓપરેશન્સ પાર્ટનર', 'assets/images/partner-2.jpg', 2, 1),
('Partner 3', 'પાર્ટનર ૩', 'Hospitality Partner', 'હોસ્પિટાલિટી પાર્ટનર', 'assets/images/partner-3.jpg', 3, 1);
