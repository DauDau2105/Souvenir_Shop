-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2025 at 09:36 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `teddys`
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
(1, 'Teddy'),
(8, 'Bear'),
(9, 'SnowBall'),
(10, 'Stitch'),
(11, 'We Are Bear'),
(12, 'Pokemon'),
(13, 'Zootopia'),
(14, 'Capypara');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_code` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `tax_fee` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `note`, `status`, `subtotal`, `tax_fee`, `total`, `created_at`, `updated_at`) VALUES
(1, 3, '', 'Tên: Binh Tran\nSĐT: 135468711\nĐịa chỉ: 15 Street\nEmail: huongbinh@gmail.com', 'Giao hàng thành công', NULL, NULL, 40.00, '2025-08-07 14:18:56', NULL),
(2, 3, '', 'Tên: Binh Tran\nSĐT: 135468711\nĐịa chỉ: 15 Street\nEmail: huongbinh@gmail.com', 'Đang vận chuyển', NULL, NULL, 40.00, '2025-08-07 14:19:56', NULL),
(3, 3, '', 'Tên: Binh Tran\nSĐT: 125487425\nĐịa chỉ: 15 Street\nEmail: huongbinh@gmail.com', 'Đã gửi hàng', NULL, NULL, 110.00, '2025-08-07 15:15:17', NULL),
(4, 1, '', 'Tên: Binh Tran\nSĐT: 125487425\nĐịa chỉ: 15 Street\nEmail: huongbinh@gmail.com', 'Giao hàng thành công', NULL, NULL, 40.00, '2025-08-07 15:25:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`) VALUES
(1, 2, 15, 1, 40.00, '2025-08-07 14:19:56'),
(2, 3, 13, 1, 110.00, '2025-08-07 15:15:17'),
(3, 4, 15, 1, 40.00, '2025-08-07 15:25:27');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `descriptions` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `descriptions`, `thumbnail`, `stock`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 'Pikachu', 45.00, 'This Pikachu plush is soft and cuddly. It looks like the popular character from Pokémon. A perfect gift for kids and Pokémon fans to hug and play with!', 'thumb_1754374340_6821.jpg', 20, 12, '2025-08-05 08:12:20', '2025-08-06 11:16:33'),
(3, 'Soft Takara Plush Toy', 50.00, 'This Takara plush is soft and cuddly. It is made by Takara Tomy, a famous toy brand. Perfect for kids and collectors who love cute and quality plush toys!', 'thumb_1754375505_5736.jpg', 50, 12, '2025-08-05 08:31:45', '2025-08-06 11:23:08'),
(4, 'Soft Snorlax Plush Toy', 60.00, 'This Snorlax plush is big, soft, and fun to hug. It looks like the sleepy Pokémon from the Pokémon series. A great gift for kids and fans who love Snorlax!', 'thumb_1754375531_1018.jpg', 40, 12, '2025-08-05 08:32:11', '2025-08-06 11:24:11'),
(5, 'Charmander', 40.00, 'This Charmander plush is soft and fun to hug. It looks like the little fire Pokémon with a flame on its tail. A perfect gift for kids and Pokémon fans!', 'thumb_1754375559_4164.jpg', 56, 12, '2025-08-05 08:32:39', '2025-08-06 11:25:21'),
(6, 'Eevee', 68.00, 'This Eevee plush is very soft and super cute. It looks like the friendly Pokémon with big ears and a fluffy tail. A great gift for kids and all Pokémon fans!', 'thumb_1754375602_8105.jpg', 40, 12, '2025-08-05 08:33:22', '2025-08-06 11:26:18'),
(7, 'Jigglypuff', 80.00, 'his Jigglypuff plush is soft, round, and very cute. It looks like the singing Pokémon from the Pokémon series. A fun gift for kids and fans who love Jigglypuff!', 'thumb_1754375638_9702.jpg', 45, 12, '2025-08-05 08:33:58', '2025-08-06 11:27:20'),
(8, 'Mew', 90.00, 'This Mew plush is soft and very cute. It looks like the rare and magical Pokémon. A great gift for kids and Pokémon fans to cuddle and enjoy!', 'thumb_1754375672_6005.jpg', 100, 12, '2025-08-05 08:34:32', '2025-08-06 11:20:53'),
(9, 'Togepi', 50.00, 'This Togepi plush is soft and cute. It looks like the happy Pokémon character with a shell. Perfect for kids and Pokémon fans to hug and collect!', 'thumb_1754375703_1463.jpg', 80, 12, '2025-08-05 08:35:03', '2025-08-06 11:18:51'),
(10, 'SnowBall', 110.00, 'The SnowBall teddy bear is made from super soft material and has a round, cute design just like a little snowball. It’s the perfect choice for cuddling and makes a great gift for all ages!', 'thumb_1754376592_4607.jpg', 200, 9, '2025-08-05 08:49:52', '2025-08-06 11:06:49'),
(11, 'Pikachu', 50.00, 'This Pikachu plush is soft and cuddly. It looks like the popular character from Pokémon. A perfect gift for kids and Pokémon fans to hug and play with!', 'thumb_1754376633_8664.jpg', 45, 12, '2025-08-05 08:50:24', '2025-08-06 11:15:26'),
(12, 'Judy', 78.00, 'These plush toys are soft and nice. They look like Judy and Nick, the fun characters from the movie Zootopia. Perfect gifts for kids and fans who love the movie!', 'thumb_1754376703_1887.jpg', 10, 13, '2025-08-05 08:51:43', '2025-08-06 11:13:26'),
(13, 'Nick&Judy', 110.00, 'These plush toys are soft and nice. They look like Judy and Nick, the fun characters from the movie Zootopia. Perfect gifts for kids and fans who love the movie!', 'thumb_1754376748_3090.jpg', 20, 13, '2025-08-05 08:52:28', '2025-08-06 11:13:44'),
(14, 'Stitch', 32.00, 'This set has two soft and cuddly Stitch plush toys. They look like the funny and friendly character from the Disney movie. Perfect for kids and fans who love Stitch!', 'thumb_1754376821_4891.jpg', 50, 10, '2025-08-05 08:53:41', '2025-08-06 11:09:43'),
(15, 'Stitch', 40.00, 'This Stitch plush is soft and cuddly. It looks like the funny and friendly character from the Disney movie. It is a perfect gift for kids and fans who love Stitch!', 'thumb_1754376837_4328.jpg', 50, 10, '2025-08-05 08:53:57', '2025-08-06 11:08:23'),
(16, 'Stitch', 50.00, 'This Stitch plush is soft and very cute. It looks like the funny character from the Disney movie. It is great for kids and Stitch fans as a gift or for hugging.', 'thumb_1754471465_8968.jpg', 50, 10, '2025-08-05 08:54:11', '2025-08-06 11:11:38'),
(17, 'SnowBall Carrot', 110.00, 'The SnowBall Carrot teddy bear features a cute design with a small, charming carrot. It’s soft and cuddly, perfect for anyone who loves teddy bears and adorable styles!', 'thumb_1754376911_2841.jpg', 45, 9, '2025-08-05 08:55:11', '2025-08-06 11:05:03'),
(18, 'Squirtle', 30.00, 'The soft Squirtle teddy bear comes in a perfect size and is designed just like the famous cartoon character. It’s an ideal gift for Pokémon fans and anyone who loves cute toys!', 'thumb_1754376956_4278.jpg', 20, 12, '2025-08-05 08:55:56', '2025-08-06 11:03:38'),
(19, 'We Are Bear', 110.00, 'hfedub', 'thumb_1754376997_5616.jpg', 50, 11, '2025-08-05 08:56:37', '2025-08-06 11:00:13'),
(20, 'We Are Bear', 110.00, 'drgvdxcgv', 'thumb_1754377009_7351.jpg', 50, 11, '2025-08-05 08:56:49', '2025-08-06 11:01:43'),
(21, 'We Are Bear', 110.00, 'gvxdcvgxdc', 'thumb_1754377021_5814.jpg', 50, 11, '2025-08-05 08:57:01', '2025-08-06 10:59:10'),
(22, 'Capypara Pink', 39.00, 'Capypara', 'thumb_1754470163_3777.jpg', 20, 14, '2025-08-06 08:59:39', '2025-08-06 10:56:12');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `image_url`, `product_id`) VALUES
(3, 'img_1754470128_7963_0.jpg', 22),
(5, 'img_1754470750_2684_0.jpg', 21),
(6, 'img_1754470813_2319_0.jpg', 19),
(7, 'img_1754470903_9840_0.jpg', 20),
(8, 'img_1754471018_4339_0.jpg', 18),
(9, 'img_1754471103_5840_0.jpg', 17),
(10, 'img_1754471209_5006_0.jpg', 10),
(11, 'img_1754471303_2266_0.jpg', 15),
(12, 'img_1754471383_2832_0.jpg', 14),
(13, 'img_1754471465_8667_0.jpg', 16),
(14, 'img_1754471606_2507_0.jpg', 12),
(15, 'img_1754471624_4034_0.jpg', 13),
(16, 'img_1754471726_7081_0.jpg', 11),
(17, 'img_1754471793_2691_0.jpg', 1),
(18, 'img_1754471931_3501_0.jpg', 9),
(19, 'img_1754472053_4073_0.jpg', 8),
(20, 'img_1754472188_2536_0.jpg', 3),
(21, 'img_1754472251_7538_0.jpg', 4),
(22, 'img_1754472321_3906_0.jpg', 5),
(23, 'img_1754472378_1199_0.jpg', 6),
(24, 'img_1754472440_2921_0.jpg', 7);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `address`) VALUES
(1, 'Admin User', 'admin@example.com', '0123456789', '$2y$10$f5oQlhIiwPTVedzsIbBljuE3/OlsRhCiKg1a6s8zLXEpOWmrgwZ.q', 'admin', '123 Admin Street'),
(3, 'Binh Tran', 'huongbinh@gmail.com', '0125487425', '$2y$10$B4ODUrcwiW0LhQmwqd9QUuMHdeKgOrE7FXrzb4p8TB767BacKDKd.', 'user', NULL),
(6, 'user', 'user1@email.com', '0524123510', '$2y$10$hbB4ShicqhAmKMN7U5Csm.3sKvhyZLlbfCzTOdQoWRH/3xvRcjMlW', 'user', '');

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
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
