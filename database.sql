-- My Cafe — Database schema
-- Import this into phpMyAdmin on your host (InfinityFree: cPanel → MySQL Databases → phpMyAdmin).
-- Charset/collation chosen for compatibility with free hosts.

CREATE DATABASE IF NOT EXISTS `cafe_management`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cafe_management`;

-- ---------------------------------------------------------------
-- products: items shown on the menu and managed by the admin
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- orders: one row per checkout
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(100) NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL,
  `order_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `order_status` VARCHAR(20) NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- order_items: line items belonging to an order
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `quantity` INT(11) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------
-- admins: admin login
-- ---------------------------------------------------------------
-- IMPORTANT: this project stores passwords in plain text (see
-- admin/login.php). Change the default below before going live.
-- Recommended: hash passwords with PHP password_hash() and update
-- admin/login.php to use password_verify().
-- ---------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin: username = admin, password = admin123
INSERT INTO `admins` (`username`, `password`) VALUES
  ('admin', 'admin123')
ON DUPLICATE KEY UPDATE `username` = `username`;

-- ---------------------------------------------------------------
-- Sample products so the menu isn't empty after first install
-- Categories must match the buttons in menu.php: 'Beverages' / 'Snacks' / 'Dessert'
-- Image filenames must exist in assets/images/ on the host.
-- ---------------------------------------------------------------
INSERT INTO `products` (`name`, `category`, `price`, `image`) VALUES
  ('Espresso',          'Beverages', 120.00, 'coffee1.jpg'),
  ('Cappuccino',        'Beverages', 150.00, 'coffee2.jpg'),
  ('Latte',             'Beverages', 160.00, 'coffee3.jpg'),
  ('Americano',         'Beverages', 130.00, 'coffee4.jpg'),
  ('Cold Coffee',       'Beverages', 180.00, 'coffee5.jpg'),
  ('Mocha',             'Beverages', 170.00, 'coffee6.jpg'),
  ('Masala Tea',        'Beverages',  60.00, 'tea1.jpg'),
  ('Green Tea',         'Beverages',  80.00, 'tea2.jpg'),
  ('Lemon Tea',         'Beverages',  70.00, 'tea3.jpg'),
  ('Samosa',            'Snacks',     25.00, 'snack1.jpg'),
  ('Vada Pav',          'Snacks',     30.00, 'snack2.jpg'),
  ('Bread Pakora',      'Snacks',     40.00, 'snack3.jpg'),
  ('Sandwich',          'Snacks',    100.00, 'snack4.jpg'),
  ('Burger',            'Snacks',    120.00, 'snack5.jpg'),
  ('Brownie',           'Dessert',   150.00, 'dessert1.jpg'),
  ('Cupcake',           'Dessert',   100.00, 'dessert2.jpg'),
  ('Cheesecake',        'Dessert',   200.00, 'dessert3.jpg'),
  ('Ice Cream Sundae',  'Dessert',   130.00, 'dessert4.jpg'),
  ('Donut',             'Dessert',    80.00, 'dessert5.jpg'),
  ('Pastry',            'Dessert',    90.00, 'dessert6.jpg');
