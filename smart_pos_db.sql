-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2026 at 10:55 AM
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
-- Database: `smart_pos_db`
--
DROP DATABASE IF EXISTS `smart_pos_db`;
CREATE DATABASE IF NOT EXISTS `smart_pos_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `smart_pos_db`;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `name`) VALUES
(1, 'الفرع الرئيسي');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image`, `created_at`) VALUES
(1, 'التشكين', '', '2026-04-18 03:30:03'),
(2, 'الاكسترا', '', '2026-04-18 03:30:03'),
(3, 'وجبات الاطفال', '', '2026-04-18 03:30:03'),
(4, 'مشروبات', '', '2026-04-18 03:30:03'),
(5, 'الحلويات', '', '2026-04-18 03:30:03'),
(6, 'أصناف سابقة', '', '2026-04-18 05:30:07');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `image` varchar(255) DEFAULT 'default.png',
  `is_raw` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `category_id`, `price`, `cost`, `stock_quantity`, `is_active`, `image`, `is_raw`) VALUES
(1, 'V7 تفاح أخضر (كان)', 4, 40.00, NULL, 0, 1, 'v7_apple.jpg', 0),
(2, 'V7 أناناس منعش (كان)', 4, 40.00, NULL, 0, 1, 'v7_pineapple.jpg', 0),
(3, 'V7 بيناكولادا (كان)', 4, 45.00, NULL, 0, 1, 'v7_pinacolada.jpg', 0),
(4, 'V7 كولا (كان)', 4, 40.00, NULL, 0, 1, 'v7_cola.jpg', 0),
(5, 'بيبسي كولا (كان)', 4, 30.00, NULL, 0, 1, 'pepsi.jpg', 0),
(6, 'عصير جهينة تفاح (علبة)', 4, 25.00, NULL, 0, 1, 'juhayna_apple.jpg', 0),
(7, 'مياه معدنية طبيعية (زجاجة)', 4, 15.00, NULL, 0, 1, 'water.jpg', 0),
(8, 'بيست تشيكن رول', 6, 115.00, NULL, 0, 1, 'chicken_roll.jpg', 0),
(9, 'كريسبي تشيكن برجر', 6, 125.00, NULL, 0, 1, 'crispy_chicken.jpg', 0),
(10, 'بيست برجر مشوي', 6, 140.00, NULL, 0, 1, 'grilled_burger.jpg', 0),
(11, 'كلاسيك تشيز برجر', 6, 135.00, NULL, 0, 1, 'cheese_burger.jpg', 0),
(12, 'دجاج بصوص البيست', 6, 130.00, NULL, 0, 1, 'saucy_chicken.jpg', 0),
(13, 'كفتة بيست المخصوصة', 6, 90.00, NULL, 0, 1, 'kofta_special.jpg', 0),
(14, 'دبل بيست برجر', 6, 185.00, NULL, 0, 1, 'double_beast.jpg', 0),
(15, 'زنجر سوبر سبايسي', 6, 130.00, NULL, 0, 1, 'zinger_super.jpg', 0),
(16, 'حواوشي مصري ع الفحم', 6, 75.00, NULL, 0, 1, 'hawawshi.jpg', 0),
(17, 'حواوشي بيست بالجبنة', 6, 85.00, NULL, 0, 1, 'hawawshi_cheese.jpg', 0),
(18, 'موتزاريلا ستيكس', 5, 65.00, NULL, 0, 1, 'mozzarella_sticks.jpg', 0),
(19, 'حلقات بصل كريسبي', 6, 50.00, NULL, 0, 1, 'onion_rings.jpg', 0),
(20, 'حلقات بصل كريسبي', 6, 50.00, NULL, 0, 1, 'onion_rings_crispy.jpg', 0),
(21, 'بافلو وافل تشيكن', 5, 115.00, NULL, 0, 1, 'buffalo_waffle.jpg', 0),
(22, 'بولة كاتشب بيست', 6, 15.00, NULL, 0, 1, 'ketchup_dip.jpg', 0),
(23, 'بولة زبادي يوناني', 6, 45.00, NULL, 0, 1, 'greek_yogurt.jpg', 0),
(24, 'هاني مستردة بيست', 6, 25.00, NULL, 0, 1, 'honey_mustard.jpg', 0),
(25, 'بولة صوص رانش', 6, 25.00, NULL, 0, 1, 'ranch_dip.jpg', 0),
(26, 'صوص شيدر سايح', 6, 30.00, NULL, 0, 1, 'cheddar_sauce.jpg', 0),
(27, 'ترافل بوص دبل', 1, 205.00, NULL, 0, 1, '7.jpeg', 0),
(28, 'فاير بوص', 1, 170.00, NULL, 0, 1, '8.jpeg', 0),
(29, 'شيكن سيزر', 1, 145.00, NULL, 0, 1, '9.jpeg', 0),
(30, 'كاتشي رانشى', 1, 145.00, NULL, 0, 1, '10.jpeg', 0),
(31, 'باربيكيو صوص', 2, 15.00, NULL, 0, 1, '15.jpeg', 0),
(32, 'رانش صوص', 2, 15.00, NULL, 0, 1, '16.jpeg', 0),
(33, 'بطاطس وسط', 2, 45.00, NULL, 0, 1, '17.jpeg', 0),
(34, 'دوشكا صوص', 2, 15.00, NULL, 0, 1, '19.jpeg', 0),
(35, 'اضافه قطعه تشيكن فليه أوريجنال', 2, 59.00, NULL, 0, 1, '20.jpeg', 0),
(36, 'ثاوزند أيلند صوص', 2, 15.00, NULL, 0, 1, '21.jpeg', 0),
(37, 'اضافه قطعه بيف 170 جم', 2, 100.00, NULL, 0, 1, '22.jpeg', 0),
(38, 'لودد فرايز', 2, 75.00, NULL, 0, 1, '23.jpeg', 0),
(39, 'تندر لوديد', 2, 95.00, NULL, 0, 1, '24.jpeg', 0),
(40, 'وجبه أطفال برجر لحم', 3, 150.00, NULL, 0, 1, '11.jpeg', 0),
(41, 'وجبه أطفال برجر تشكن', 3, 150.00, NULL, 0, 1, '12.jpeg', 0),
(42, 'تندر بوكس 5 قطع', 3, 200.00, NULL, 0, 1, '13.jpeg', 0),
(43, 'تندر بوكس 3 قطع', 3, 155.00, NULL, 0, 1, '14.jpeg', 0),
(44, 'كويكز', 3, 40.00, NULL, 0, 1, '26.jpeg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` enum('cash','visa') DEFAULT 'cash',
  `tax_amount` decimal(10,2) DEFAULT 0.00,
  `subtotal` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `branch_id`, `total`, `created_at`, `payment_method`, `tax_amount`, `subtotal`) VALUES
(1, 1, 640.00, '2026-04-15 03:09:52', 'cash', 0.00, 0.00),
(2, 1, 400.00, '2026-04-15 03:53:26', 'cash', 0.00, 0.00),
(3, 1, 565.00, '2026-04-15 03:53:56', 'cash', 0.00, 0.00),
(4, 1, 365.00, '2026-04-15 03:54:03', 'cash', 0.00, 0.00),
(5, 1, 535.00, '2026-04-15 03:54:15', 'cash', 0.00, 0.00),
(6, 1, 730.00, '2026-04-15 04:49:20', 'cash', 0.00, 0.00),
(8, 1, 360.00, '2026-04-15 04:50:55', 'cash', 0.00, 0.00),
(9, 1, 1335.00, '2026-04-15 05:21:27', 'cash', 0.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `item_id`, `quantity`, `price`) VALUES
(1, 1, 14, 1, 185.00),
(2, 1, 6, 1, 25.00),
(3, 1, 7, 1, 15.00),
(4, 1, 11, 1, 135.00),
(5, 1, 3, 1, 45.00),
(6, 1, 2, 1, 40.00),
(7, 1, 15, 1, 130.00),
(8, 1, 18, 1, 65.00),
(9, 2, 7, 1, 15.00),
(10, 2, 6, 1, 25.00),
(11, 2, 8, 2, 115.00),
(12, 2, 15, 1, 130.00),
(13, 3, 21, 1, 115.00),
(14, 3, 13, 1, 90.00),
(15, 3, 14, 1, 185.00),
(16, 3, 23, 1, 45.00),
(17, 3, 15, 1, 130.00),
(18, 4, 13, 2, 90.00),
(19, 4, 14, 1, 185.00),
(20, 5, 15, 2, 130.00),
(21, 5, 5, 1, 30.00),
(22, 5, 2, 1, 40.00),
(23, 5, 21, 1, 115.00),
(24, 5, 13, 1, 90.00),
(25, 6, 1, 1, 40.00),
(26, 6, 10, 2, 140.00),
(27, 6, 11, 1, 135.00),
(28, 6, 13, 1, 90.00),
(29, 6, 14, 1, 185.00),
(33, 8, 6, 1, 25.00),
(34, 8, 5, 1, 30.00),
(35, 8, 4, 1, 40.00),
(36, 8, 9, 1, 125.00),
(37, 8, 10, 1, 140.00),
(38, 9, 10, 3, 140.00),
(39, 9, 11, 3, 135.00),
(40, 9, 12, 1, 130.00),
(41, 9, 13, 1, 90.00),
(42, 9, 15, 1, 130.00),
(43, 9, 16, 1, 75.00),
(44, 9, 17, 1, 85.00);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_details`
--

DROP TABLE IF EXISTS `purchase_details`;
CREATE TABLE `purchase_details` (
  `id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `cost` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_invoices`
--

DROP TABLE IF EXISTS `purchase_invoices`;
CREATE TABLE `purchase_invoices` (
  `id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `store_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_settings`
--

DROP TABLE IF EXISTS `restaurant_settings`;
CREATE TABLE `restaurant_settings` (
  `id` int(11) NOT NULL,
  `res_name` varchar(255) NOT NULL,
  `store_code` varchar(50) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `header_note` text DEFAULT NULL,
  `footer_note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurant_settings`
--

INSERT INTO `restaurant_settings` (`id`, `res_name`, `store_code`, `logo`, `email`, `phone`, `address`, `city`, `header_note`, `footer_note`) VALUES
(1, 'Smart POS', '', 'logo_1776625011.jpg', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `phone`) VALUES
(1, 'شركة النور', '01000'),
(2, 'مخازن الأمل', '01222');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','cashier','manager') DEFAULT 'cashier'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`) VALUES
(1, 'admin', '$2y$10$W9X2QhPR.Kh0aEIjarb8EOcHqFJ9y1cSifhjwOhLJFLejt7EqzPS6', 'ِAlaa Ali', 'admin'),
(2, 'cashier', '$2y$10$6AnIs5N0DuVhHGUdltUof.yKB1oaWHSJ8nUGb32OGvIDeDp6rc58y', 'cashier', 'cashier'),
(3, 'ali', '$2y$10$83cTRoLFRWkMOFpTi99m1.S2KHqBFncfyV67yEgs72T97j1wJh3He', 'ali', 'manager'),
(4, '', '$2y$10$X0UBUhg4YGmtUMcn5jUJ8.JjQgRYE4jBc5AkftfpqdiLVWS2jOp1a', '', 'cashier');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_id` (`invoice_id`);

--
-- Indexes for table `purchase_invoices`
--
ALTER TABLE `purchase_invoices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `restaurant_settings`
--
ALTER TABLE `restaurant_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `purchase_details`
--
ALTER TABLE `purchase_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_invoices`
--
ALTER TABLE `purchase_invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `restaurant_settings`
--
ALTER TABLE `restaurant_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD CONSTRAINT `purchase_details_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `purchase_invoices` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
