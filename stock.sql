-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2025 at 06:42 PM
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
-- Database: `stock`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','storekeeper','supervisor','') NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `image` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `username`, `password`, `role`, `created_at`, `image`) VALUES
(1, 'kato james kalemba', 'katojkalemba', 'b76308b526ec75c6a5474979b622116d', 'admin', '2025-08-04 09:51:55.000000', 'admin_image_871754457357.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(7, 'vegetables', '2025-08-11 11:43:17'),
(8, 'legumes', '2025-08-11 11:43:57'),
(9, 'cereals', '2025-08-11 11:44:09'),
(10, 'fruits', '2025-08-11 11:44:18'),
(11, 'animal products', '2025-08-11 11:44:32'),
(12, 'cooking ingredeients', '2025-08-11 11:44:40'),
(13, 'bakery', '2025-08-11 11:44:51'),
(14, 'cleaning and sanitation', '2025-08-11 11:45:07'),
(15, 'utencils or kitchenware', '2025-08-11 11:45:16');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `available_qty` int(11) DEFAULT NULL,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `product_id`, `available_qty`, `last_updated`) VALUES
(7, 10, 2, '2025-08-11 14:25:09'),
(8, 11, 100, '2025-08-11 12:50:47'),
(9, 12, 100, '2025-08-11 12:32:19'),
(10, 13, 150, '2025-08-11 12:32:39'),
(11, 14, 200, '2025-08-11 12:33:44'),
(12, 28, 100, '2025-08-11 12:34:07'),
(13, 26, 10, '2025-08-11 12:34:26'),
(14, 16, 50, '2025-08-11 12:34:42'),
(15, 17, 12, '2025-08-11 12:35:17');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `reorder_level` int(11) DEFAULT 0,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category_id`, `unit`, `image`, `expiry_date`, `reorder_level`, `created_by`, `created_at`) VALUES
(10, 'tomatoes', 7, 'box', '', '2026-01-01', 0, NULL, '2025-08-11 11:46:32'),
(11, 'sukuma wick', 7, 'box', '', '2025-08-11', 0, NULL, '2025-08-11 11:46:57'),
(12, 'onions', 7, 'box', '', '2025-08-11', 0, NULL, '2025-08-11 11:47:57'),
(13, 'beans', 8, 'kg', '', '2026-01-01', 0, NULL, '2025-08-11 11:48:22'),
(14, 'ground nuts', 8, 'kg', '', '2026-01-01', 0, NULL, '2025-08-11 11:48:53'),
(15, 'cow peas', 8, 'kg', '', '2026-01-01', 0, NULL, '2025-08-11 11:49:32'),
(16, 'rice', 9, 'kg', '', '2026-01-01', 0, NULL, '2025-08-11 11:50:04'),
(17, 'maize flour', 9, 'kg', '', '2026-01-01', 0, NULL, '2025-08-11 11:50:28'),
(18, 'avocado', 10, 'box', '', '2026-01-01', 0, NULL, '2025-08-11 11:51:02'),
(19, 'yellow banana', 10, 'box', '', '2025-08-11', 0, NULL, '2025-08-11 11:51:31'),
(20, 'water melon', 10, 'box', '', '2025-08-12', 0, NULL, '2025-08-11 11:52:07'),
(21, 'salt', 12, 'kg', '', '2026-01-01', 0, NULL, '2025-08-11 11:52:31'),
(22, 'sugar', 12, 'kg', '', '2026-01-01', 0, NULL, '2025-08-11 11:53:01'),
(23, 'beef', 11, 'kg', '', '2025-08-12', 0, NULL, '2025-08-11 11:53:19'),
(24, 'mandazi', 13, 'sacks', '', '2025-09-02', 0, NULL, '2025-08-11 11:53:44'),
(25, 'bread', 13, 'box', '', '2025-09-03', 0, NULL, '2025-08-11 11:54:20'),
(26, 'soap', 14, 'box', '', '2026-01-01', 0, NULL, '2025-08-11 11:55:00'),
(28, 'plates', 7, 'kg', '', '2025-08-21', 0, NULL, '2025-08-11 11:58:59'),
(29, 'tea leaves', 12, 'kg', '', '2026-01-01', 0, NULL, '2025-08-11 15:13:58');

-- --------------------------------------------------------

--
-- Table structure for table `stock_entries`
--

CREATE TABLE `stock_entries` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `entry_date` date NOT NULL,
  `added_by` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_entries`
--

INSERT INTO `stock_entries` (`id`, `product_id`, `quantity`, `entry_date`, `added_by`, `remarks`) VALUES
(21, 10, 200, '2025-08-11', 'admin', ''),
(22, 11, 100, '2025-08-11', 'admin', ''),
(23, 12, 100, '2025-08-11', 'admin', ''),
(24, 13, 150, '2025-08-11', 'admin', ''),
(25, 14, 200, '2025-08-11', 'admin', ''),
(26, 28, 100, '2025-08-11', 'admin', ''),
(27, 26, 10, '2025-08-11', 'admin', ''),
(28, 16, 50, '2025-08-11', 'admin', ''),
(29, 17, 12, '2025-08-11', '', ''),
(30, 10, 100, '2025-08-11', 'admin', '');

-- --------------------------------------------------------

--
-- Table structure for table `stock_user`
--

CREATE TABLE `stock_user` (
  `id` int(11) NOT NULL,
  `user_name` varchar(150) DEFAULT NULL,
  `phone_number` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_user`
--

INSERT INTO `stock_user` (`id`, `user_name`, `phone_number`) VALUES
(12, 'francis ocen', '0706147607'),
(13, 'Ketra Ocho', '+256744683027'),
(14, 'Kasagga John', '0755510546'),
(15, 'namatovu oliver', '0744683027'),
(16, 'kato paul', '0788173609');

-- --------------------------------------------------------

--
-- Table structure for table `usage_logs`
--

CREATE TABLE `usage_logs` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity_used` int(11) NOT NULL,
  `usage_date` date NOT NULL,
  `used_by` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usage_logs`
--

INSERT INTO `usage_logs` (`id`, `product_id`, `quantity_used`, `usage_date`, `used_by`, `remarks`) VALUES
(9, 10, 199, '2025-08-11', 'Kasagga John', ''),
(10, 10, 1, '2025-08-11', 'Kasagga John', '                                                                                                    '),
(11, 10, 98, '2025-08-11', 'Kasagga John', '');

-- --------------------------------------------------------

--
-- Table structure for table `weekly_reports`
--

CREATE TABLE `weekly_reports` (
  `id` int(11) NOT NULL,
  `report_start_date` date NOT NULL,
  `report_end_date` date NOT NULL,
  `generated_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `pdf_link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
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
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `stock_entries`
--
ALTER TABLE `stock_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `stock_user`
--
ALTER TABLE `stock_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usage_logs`
--
ALTER TABLE `usage_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `weekly_reports`
--
ALTER TABLE `weekly_reports`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `stock_entries`
--
ALTER TABLE `stock_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `stock_user`
--
ALTER TABLE `stock_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `usage_logs`
--
ALTER TABLE `usage_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `weekly_reports`
--
ALTER TABLE `weekly_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `stock_entries`
--
ALTER TABLE `stock_entries`
  ADD CONSTRAINT `stock_entries_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `usage_logs`
--
ALTER TABLE `usage_logs`
  ADD CONSTRAINT `usage_logs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
