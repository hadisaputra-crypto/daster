-- File SQL untuk struktur database aplikasi Daster Cantik

CREATE DATABASE IF NOT EXISTS daster_db;
USE daster_db;

-- Tabel Users untuk Admin
CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password untuk admin@dastercantik.com adalah: password123
-- Hash digenerate menggunakan password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO `users` (`email`, `password`) VALUES
('admin@dastercantik.com', '$2y$10$A61f9L0dI.tZ8tW2N0y2VOTgJmU1a4qD7Z6GqI4fVq.6Y4Q4X.9Gq');

-- Tabel Categories
CREATE TABLE `categories` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`name`) VALUES 
('Daster Lengan Pendek'), 
('Daster Lengan Panjang'), 
('Daster Tanpa Lengan'),
('Daster Batik');

-- Tabel Products
CREATE TABLE `products` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` int(11) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data Dummy Products
INSERT INTO `products` (`category_id`, `name`, `price`, `description`, `image`, `created_at`) VALUES
(1, 'Daster Ruby V-Neck', 85000.00, 'Daster lengan pendek berbahan rayon premium yang adem dan nyaman dipakai seharian di rumah.', 'product1.png', NOW()),
(1, 'Daster Grey Blossom', 89000.00, 'Daster motif bunga dengan dasar warna abu-abu. Sangat elegan dan kekinian.', 'product2.png', NOW()),
(3, 'Daster White Peony', 95000.00, 'Daster tanpa lengan warna putih bersih dengan aksen bordir bunga merah yang menawan.', 'product3.png', NOW());
