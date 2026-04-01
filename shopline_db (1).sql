-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2026 at 01:46 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shopline_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Mac'),
(2, 'iPad'),
(3, 'iPhone'),
(4, 'Watch'),
(5, 'Audio'),
(6, 'Accessories');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Packed','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
  `shipping_address` text NOT NULL,
  `contact_details` varchar(255) DEFAULT NULL,
  `courier` varchar(255) DEFAULT NULL,
  `waybill_number` varchar(255) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_ref_number` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `shipping_address`, `contact_details`, `courier`, `waybill_number`, `payment_method`, `payment_ref_number`, `created_at`) VALUES
(4, 7, 299.00, 'Packed', 'novie\n0938098123\nCapricorn Street Batimana Compound Valenzuela City', NULL, NULL, NULL, 'GCash', '3123131', '2026-01-04 12:33:30');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(4, 4, 18, 1, 299.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `image_url`, `category_id`) VALUES
(1, 'Iphone17', 'Iphone17', 3000.00, 20, 'iphone17.jpg', 3),
(2, 'MacBook Air 13\" (M3)', 'Strikingly thin and fast. Built for Apple Intelligence with 18-hour battery life.', 1099.00, 7, 'MacBookAirM3.png', 1),
(3, 'MacBook Pro 14', 'The world\'s most advanced chips for pros. Liquid Retina XDR display.', 1599.00, 5, 'MacBook Pro 14.png', 1),
(4, 'iMac 24', 'The world’s best all-in-one desktop, now supercharged by the M3 chip', 1299.00, 7, 'iMac 24.png', 1),
(5, 'iPhone 16 Pro Max', 'The ultimate iPhone. Titanium design. 48MP Ultra Wide camera. A18 Pro chip.', 1199.00, 8, 'iPhone 16 Pro Max.png', 3),
(6, 'iPhone 16', 'A giant leap in battery life. Featuring the new Camera Control button.', 799.00, 3, 'iPhone 16.png', 3),
(7, 'iPhone SE', 'Pocket-sized power. Iconic design. Lightning-fast A15 Bionic chip.', 429.00, 8, 'iPhone SE.png', 3),
(8, 'iPad Pro (M4)', 'Thinpossible. Featuring the world’s most advanced Ultra Retina XDR display.', 999.00, 6, 'Ipadpro.png', 2),
(9, 'iPad Air (M2)', 'Two sizes. Faster performance. All-day battery life. Now with M2 power.', 599.00, 7, 'iPad Air (M2).png', 2),
(10, 'iPad mini', 'Mega power. Mini size. Designed for the palm of your hand.', 499.00, 7, 'iPad mini.png', 2),
(11, 'Apple Watch Series 10', 'Our biggest display. Our thinnest design. Advanced health insights.', 399.00, 6, 'WatchSeries10.png', 4),
(12, 'Apple Watch Ultra 2', 'The most rugged and capable watch. Built for the toughest environments.', 799.00, 7, 'Apple Watch Ultra 2.png', 4),
(13, 'Apple Watch SE', 'Everything you need. For less than you’d expect. Heavy on features.', 249.00, 8, 'Apple Watch SE.png', 4),
(14, 'AirPods Max 2', 'High-fidelity audio. Active Noise Cancellation. Now with USB-C charging.', 549.00, 7, 'AirpodsMax2.png', 5),
(15, 'AirPods Pro (2nd Gen)', 'Rebuilt from the sound up. Up to 2x more Active Noise Cancellation.', 249.00, 6, 'AirPods Pro (2nd Gen).png', 5),
(16, 'HomePod (2nd Gen)', 'Immersive, high-fidelity audio. An intelligent assistant for your home.', 299.00, 7, 'HomePod (2nd Gen).png', 5),
(17, 'Apple Pencil Pro', 'Engineered for pixel-perfect precision. Squeeze, barrel roll, and haptics.', 129.00, 7, 'Apple Pencil Pro.png', 6),
(18, 'Magic Keyboard', 'A comfortable, backlit typing experience and trackpad for iPad Pro.', 299.00, 6, 'Magic Keyboard.png', 6),
(19, 'AirTag (4 Pack)', 'Keep track of your keys, wallet, and luggage in the Find My app.', 99.00, 6, 'AirTag (4 Pack).png', 6),
(20, 'MagSafe Charger', 'Wireless charging made easy with perfectly aligned magnets.', 39.00, 4, 'MagSafe Charger.png', 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `login_attempts` int(11) DEFAULT 0,
  `lockout_time` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `security_question` varchar(255) DEFAULT NULL,
  `security_answer` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `login_attempts`, `lockout_time`, `created_at`, `security_question`, `security_answer`) VALUES
(6, 'Iyaa', 'Iya@gmail.com', '$2y$10$dsCyqEvNvYRBh2rmpwetO.la8fsD8EGrDAC7XB8S3AgvB2cmBXr1y', 'admin', 0, NULL, '2026-01-04 12:15:55', 'What was your first pet\'s name?', '$2y$10$KhQy2sorN8sPJ27ZBUlYUeRo8NP633roL.2Y6e2Kn3U0hJuRLJ2iK'),
(7, 'novie', 'novie@gmail.com', '$2y$10$ZaKzeNI3iL.P95usGMvd9.N3aWvcWUkYHsOHzIJVx7RwYOJ0l9j4i', 'customer', 0, NULL, '2026-01-04 12:32:59', 'What was your first pet\'s name?', '$2y$10$LQEoIjSZE5.GUu2OMngXZeBDQhwfcr7naI4bCOJ2NRXo.CVvQVHvC');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_user` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_item_order` (`order_id`),
  ADD KEY `fk_item_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_item_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
