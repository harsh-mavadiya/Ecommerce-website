-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 21, 2026 at 03:51 PM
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
-- Database: `shopsphere`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','sub_admin') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `full_name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Super Admin', 'admin@shopsphere.com', '$2y$10$2UWfFDX3chHXvgi7W/a6Y..6dk.F7Aa32X4IJMM7kQxQ8yhCZdxBS', 'super_admin', '2026-02-20 04:23:49'),
(2, 'Harsh mavadiya', 'harshmavadiya1595@gmail.com', '$2y$10$rhRDC938FzMpp/b3DZ.Ad.pFHCUaGYpO89vBoS4dGwGf0ugSsHhe2', 'admin', '2026-02-20 04:49:06'),
(3, 'raj mavadiya', 'rajmavadiya@gmail.com', '$2y$10$ma6dgIYuinvRcb.vWT2Ih.EMTT2YAnI2.RRaJ/RUszA5A5qV1nO9i', 'sub_admin', '2026-02-20 04:51:04');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `quantity`, `added_date`) VALUES
(36, 15, 5, 1, '2026-02-21 10:16:12'),
(37, 18, 7, 1, '2026-02-21 11:07:13');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `category_description` text DEFAULT NULL,
  `category_image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_description`, `category_image`, `status`, `created_at`) VALUES
(1, 'Electronics', NULL, 'Electronics.jpg', 1, '2026-02-14 14:27:05'),
(2, 'Fashion', NULL, 'Fashion.jpg', 1, '2026-02-14 14:27:05'),
(3, 'Home Appliances', NULL, 'Home Appliances.jpg', 1, '2026-02-14 14:27:05'),
(4, 'Books', NULL, 'Books.jpg', 1, '2026-02-14 14:27:05'),
(5, 'Accessories', NULL, 'Accessories.jpg', 1, '2026-02-14 14:27:05'),
(7, 'men clothes', 'men clothes', '6995e9826478b.jpg', 1, '2026-02-18 16:32:02'),
(8, 'women clothes', 'women clothes', '6995eb118fcb1.jpg', 1, '2026-02-18 16:38:41'),
(9, 'kids', 'kids', '6995eb8091035.jpg', 1, '2026-02-18 16:40:32'),
(10, 'home', 'home', '6995ec0bec472.jpg', 1, '2026-02-18 16:42:51'),
(11, 'toy', 'toy', '6995ec444351b.jpg', 1, '2026-02-18 16:43:48');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `coupon_id` int(11) NOT NULL,
  `coupon_code` varchar(20) NOT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `expiry_date` date NOT NULL,
  `usage_limit` int(11) DEFAULT 0,
  `used_count` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`coupon_id`, `coupon_code`, `discount_type`, `discount_value`, `expiry_date`, `usage_limit`, `used_count`, `status`, `created_at`) VALUES
(1, 'SHOPSPHERE_11', 'percentage', 2.01, '2026-02-21', 1, 1, 1, '2026-02-20 04:00:08'),
(3, 'WELCOMES_10', 'fixed', 10.00, '2026-02-22', 12, 0, 1, '2026-02-21 14:16:47');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'Mavadiya Harshkumar Sanjaybhai', 'harshmavadiya1298@gmail.com', 'hhhhhhhhhhh', '2026-02-15 15:10:15');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `shipping_amount` decimal(10,2) DEFAULT 0.00,
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `grand_total` decimal(10,2) NOT NULL,
  `payment_method` enum('cod','card','upi') DEFAULT 'cod',
  `payment_status` enum('pending','completed','failed','refunded') DEFAULT 'pending',
  `order_status` enum('pending','confirmed','packed','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `delivery_estimate` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `order_number`, `email`, `order_date`, `total_amount`, `discount_amount`, `shipping_amount`, `tax_amount`, `grand_total`, `payment_method`, `payment_status`, `order_status`, `shipping_address`, `delivery_estimate`, `created_at`) VALUES
(1, 15, 'ORD69948BF24EDCD', NULL, '2026-02-17 15:40:34', 59999.00, 0.00, 0.00, 10799.82, 70798.82, 'cod', 'completed', 'delivered', 'bavavadi jalaram mandir pase manavadar, Manavadar, Gujarat - 362630', NULL, '2026-02-17 15:40:34'),
(2, 15, 'ORD69948C6BC342C', NULL, '2026-02-17 15:42:35', 59999.00, 0.00, 0.00, 10799.82, 70798.82, 'cod', 'completed', 'delivered', 'bavavadi jalaram mandir pase manavadar, Manavadar, Gujarat - 362630', NULL, '2026-02-17 15:42:35'),
(3, 2, 'ORD6995DFBD106D6', NULL, '2026-02-18 15:50:21', 99.00, 0.00, 50.00, 17.82, 166.82, 'cod', 'completed', 'delivered', 'F4VR+PCW, Manavadar, Gujarat - 362630', NULL, '2026-02-18 15:50:21'),
(4, 2, 'ORD6995EF4F09A67', NULL, '2026-02-18 16:56:47', 700000.00, 0.00, 0.00, 126000.00, 826000.00, 'cod', '', 'delivered', 'bavavadi jalaram mandir pase manavadar, Manavadar, Gujarat - 362630', NULL, '2026-02-18 16:56:47'),
(5, 15, 'ORD699985B40058B', NULL, '2026-02-21 10:15:16', 99.00, 3.35, 50.00, 17.82, 163.47, 'cod', 'pending', 'pending', 'bavavadi jalaram mandir pase manavadar, Manavadar, Gujarat - 362630', NULL, '2026-02-21 10:15:16'),
(6, 2, 'ORD6999AFF20A00A', NULL, '2026-02-21 13:15:30', 99.00, 0.00, 50.00, 17.82, 166.82, 'cod', 'pending', 'pending', 'Jalaram manadir, Manavadar, Gujarat - 362630', NULL, '2026-02-21 13:15:30'),
(7, 2, 'ORD6999C3B85A138', 'john@example.com', '2026-02-21 14:39:52', 599.00, 0.00, 0.00, 107.82, 706.82, 'cod', 'pending', 'pending', 'bavavadi jalaram mandir pase manavadar, Manavadar, Gujarat - 362630', NULL, '2026-02-21 14:39:52');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_applied` decimal(10,2) DEFAULT 0.00,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price`, `discount_applied`, `total_price`) VALUES
(1, 1, 1, 1, 59999.00, 0.00, 59999.00),
(2, 2, 1, 1, 59999.00, 0.00, 59999.00),
(3, 3, 7, 1, 99.00, 0.00, 99.00),
(4, 4, 4, 20, 35000.00, 0.00, 700000.00),
(5, 5, 7, 1, 99.00, 0.00, 99.00),
(6, 6, 7, 1, 99.00, 0.00, 99.00),
(7, 7, 5, 1, 599.00, 0.00, 599.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` enum('pending','success','failed') DEFAULT 'pending',
  `transaction_id` varchar(100) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `user_id`, `payment_amount`, `payment_method`, `payment_status`, `transaction_id`, `payment_date`) VALUES
(1, 1, 15, 70798.82, 'cod', 'pending', NULL, '2026-02-17 15:40:34'),
(2, 2, 15, 70798.82, 'cod', 'pending', NULL, '2026-02-17 15:42:35'),
(3, 3, 2, 166.82, 'cod', 'pending', NULL, '2026-02-18 15:50:21'),
(4, 4, 2, 826000.00, 'cod', 'pending', NULL, '2026-02-18 16:56:47'),
(5, 5, 15, 163.47, 'cod', 'pending', NULL, '2026-02-21 10:15:16'),
(6, 6, 2, 166.82, 'cod', 'pending', NULL, '2026-02-21 13:15:30'),
(7, 7, 2, 706.82, 'cod', 'pending', NULL, '2026-02-21 14:39:52');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_description` text DEFAULT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_discount` int(11) DEFAULT 0,
  `product_stock` int(11) DEFAULT 0,
  `product_image` varchar(255) DEFAULT NULL,
  `product_rating` decimal(2,1) DEFAULT 0.0,
  `featured` tinyint(1) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `product_name`, `product_description`, `product_price`, `product_discount`, `product_stock`, `product_image`, `product_rating`, `featured`, `status`, `created_at`) VALUES
(1, 1, 'Smartphone X', 'Latest smartphone', 59999.00, 0, 101, 'Smartphone X.jpg', 0.0, 1, 1, '2026-02-14 14:27:05'),
(2, 1, 'Laptop Pro', 'High-performance laptop', 89999.00, 0, 100, 'Laptop Pro.jpg', 0.0, 1, 1, '2026-02-14 14:27:05'),
(3, 2, 'Man\'s T-Shirt', 'Comfortable cotton', 999.00, 0, 100, 'Men\'s T-Shirt.jpg', 0.0, 1, 1, '2026-02-14 14:27:05'),
(4, 3, 'Refrigerator', 'Energy efficient', 35000.00, 0, 100, 'Refrigerator.jpg', 0.0, 0, 1, '2026-02-14 14:27:05'),
(5, 4, 'Programming Book', 'Learn PHP', 599.00, 0, 99, 'Programming Book.jpg', 0.0, 1, 1, '2026-02-14 14:27:05'),
(7, 5, 'c-otg', 'Portronics Bridge Y USB 3.0 to Type C OTG Adaptor, 10Gbps High Speed Data Transfer, Thunderbolt to USB Adapter, Compatible for All Type C Devices, Smartphone, Laptops, Tablets, Chargers, MacBook', 99.00, 0, 98, '699492040a070.jpg', 0.0, 0, 1, '2026-02-17 16:06:28');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `review_title` varchar(200) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `product_id`, `rating`, `review_title`, `review_text`, `status`, `created_at`) VALUES
(1, 2, 7, 5, 'c-otg', 'jor dar che', 'approved', '2026-02-18 15:43:27');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`, `updated_at`) VALUES
('contact_address', '123 E-commerce St, Web City', '2026-02-20 15:14:10'),
('contact_email', 'admin@shopsphere.com', '2026-02-20 15:14:10'),
('contact_phone', '+1234567890', '2026-02-20 15:14:10'),
('currency', 'INR (₹)', '2026-02-20 15:17:21'),
('facebook_link', 'https://facebook.com', '2026-02-20 15:14:10'),
('instagram_link', 'https://instagram.com', '2026-02-20 15:14:10'),
('logo_path', 'assets/images/logo.png', '2026-02-20 15:14:10'),
('smtp_host', 'smtp.example.com', '2026-02-20 15:14:10'),
('smtp_pass', '', '2026-02-20 15:14:10'),
('smtp_port', '587', '2026-02-20 15:14:10'),
('smtp_user', 'user@example.com', '2026-02-20 15:14:10'),
('twitter_link', 'https://twitter.com', '2026-02-20 15:14:10'),
('website_name', 'ShopSphere', '2026-02-20 15:14:10');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(100) DEFAULT 'ShopSphere',
  `site_logo` varchar(255) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `smtp_host` varchar(100) DEFAULT NULL,
  `smtp_user` varchar(100) DEFAULT NULL,
  `smtp_pass` varchar(100) DEFAULT NULL,
  `smtp_port` int(11) DEFAULT 587,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `site_name`, `site_logo`, `contact_email`, `contact_phone`, `facebook_url`, `instagram_url`, `twitter_url`, `smtp_host`, `smtp_user`, `smtp_pass`, `smtp_port`, `updated_at`) VALUES
(1, 'ShopSphere', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 587, '2026-02-19 04:52:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `full_name`, `phone`, `address`, `city`, `state`, `pincode`, `role`, `created_at`, `updated_at`, `reset_token`, `reset_expiry`, `status`) VALUES
(1, 'admin', 'admin@shopsphere.com ', '$2y$10$hoqfjQXbW8gc5ew4zgBLkeAhKV3fI6CHgVD7KNQVXi90wunuPNhzi', 'Administrator', NULL, NULL, NULL, NULL, NULL, 'admin', '2026-02-14 14:27:05', '2026-02-15 10:18:56', NULL, NULL, 1),
(2, 'john_doe', 'john@example.com', '$2y$10$.QzMQ6Gksm5wjd7YzEWVgushUetomJONASeqojNkaw5fXH9ybbJ5u', 'John Doe', '9876543210', NULL, NULL, NULL, NULL, 'customer', '2026-02-14 14:27:05', '2026-02-18 15:29:52', NULL, NULL, 1),
(15, 'testuser', 'test@shopsphere.com', '$2y$10$N5NvFOZR..nIMAgUvO29UekXkBZAyMpYaYFT1v/bXQwSEUhtALf.q', 'Test User', '8780852584', 'bavavadi jalaram mandir pase manavadar', 'Manavadar', 'Gujarat', '362630', 'customer', '2026-02-15 12:08:56', '2026-02-18 05:00:00', NULL, NULL, 1),
(16, 'student', 'harshmavadiya1298@gmail.com', '$2y$10$H2dTMgD2ZUMjpgFhjKRsEupKBFp6I2X2..pA9KnvKUsSOkjUASjl.', 'Mavadiya Harshkumar Sanjaybhai', '08780852584', NULL, NULL, NULL, NULL, 'customer', '2026-02-15 12:22:35', '2026-02-18 15:19:59', '8cdd0e220b635d754586d197aedbe519cdc808c8391e416fdc7021dba993aad7', '2026-02-18 11:49:59', 1),
(17, 'raj', 'rajmavadiya@gmail.com', '$2y$10$52NkLvRSa4w5z.MIDulTZe3t3A9yENLZuwi550xV/2V5c8a3FrIYy', 'raj mavadiya', '08780852584', NULL, NULL, NULL, NULL, 'customer', '2026-02-20 15:23:01', '2026-02-20 15:23:54', NULL, NULL, 1),
(18, 'testuser123', 'test@example.com', '$2y$10$nWQvd65uH1MfbAnjeta7LODSa/xDLYl6M31/OS7RI9aHSAPz47Lza', 'Test User', '1234567890', NULL, NULL, NULL, NULL, 'customer', '2026-02-21 11:06:23', '2026-02-21 11:06:23', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `wishlist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`wishlist_id`, `user_id`, `product_id`, `created_at`) VALUES
(3, 15, 1, '2026-02-18 15:45:44'),
(4, 15, 2, '2026-02-21 10:08:04'),
(5, 2, 7, '2026-02-21 14:05:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`coupon_id`),
  ADD UNIQUE KEY `coupon_code` (`coupon_code`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`wishlist_id`),
  ADD UNIQUE KEY `unique_wishlist` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `coupon_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `wishlist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
