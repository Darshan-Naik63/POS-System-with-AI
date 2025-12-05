-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 04:41 PM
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
-- Database: `billing`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `barcode`, `price`, `stock`) VALUES
(1, 'Old Time\'s Sake Sundae', '8901234567890', 238.10, 100),
(2, 'Vanilla Ice Cream', '8905555555555', 120.00, 80),
(3, 'Chocolate Shake', '8909999999999', 160.00, 60),
(4, 'Example Product', 'AE123', 199.00, 10);

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` int(11) NOT NULL,
  `bill_no` int(11) DEFAULT NULL,
  `date_time` datetime DEFAULT NULL,
  `cashier` varchar(50) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `sgst` decimal(10,2) DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `receipts`
--

INSERT INTO `receipts` (`id`, `bill_no`, `date_time`, `cashier`, `payment_method`, `sgst`, `grand_total`) VALUES
(1, 2877, '2025-11-24 20:06:00', 'biller', 'UPI', 5.95, 250.00),
(23, 0, '2025-12-01 20:19:06', NULL, NULL, NULL, 360.00),
(24, 0, '2025-12-01 20:20:02', NULL, NULL, NULL, 360.00),
(25, 0, '2025-12-01 20:21:03', NULL, NULL, NULL, 360.00),
(26, 0, '2025-12-01 20:23:32', NULL, NULL, NULL, 480.00),
(27, 0, '2025-12-01 20:24:10', NULL, NULL, NULL, 120.00),
(28, 0, '2025-12-01 20:24:20', NULL, NULL, NULL, 120.00),
(29, 0, '2025-12-01 20:24:27', NULL, NULL, NULL, 120.00),
(30, 0, '2025-12-01 20:28:08', NULL, NULL, NULL, 240.00),
(31, 0, '2025-12-01 20:28:37', NULL, NULL, NULL, 120.00),
(32, 0, '2025-12-01 22:35:42', NULL, NULL, NULL, 120.00),
(33, 0, '2025-12-01 22:51:17', NULL, NULL, NULL, 120.00),
(34, 0, '2025-12-01 22:53:53', NULL, NULL, NULL, 120.00),
(35, 0, '2025-12-01 22:54:01', NULL, NULL, NULL, 120.00),
(36, 0, '2025-12-01 22:54:38', NULL, NULL, NULL, 120.00),
(37, 0, '2025-12-01 22:54:55', NULL, NULL, NULL, 240.00),
(38, 0, '2025-12-01 23:02:27', NULL, NULL, NULL, 360.00),
(39, 0, '2025-12-01 23:05:07', NULL, NULL, NULL, 240.00),
(40, 0, '2025-12-01 23:12:08', NULL, NULL, NULL, 120.00),
(41, 0, '2025-12-01 23:15:44', NULL, NULL, NULL, 120.00),
(42, 0, '2025-12-01 23:15:54', NULL, NULL, NULL, 120.00),
(43, 0, '2025-12-01 23:16:09', NULL, NULL, NULL, 120.00),
(44, 0, '2025-12-01 23:24:00', NULL, NULL, NULL, 120.00),
(45, 0, '2025-12-02 20:35:14', NULL, NULL, NULL, 120.00),
(46, 0, '2025-12-02 20:35:26', NULL, NULL, NULL, 120.00),
(47, 0, '2025-12-02 20:35:36', NULL, NULL, NULL, 120.00),
(48, 0, '2025-12-02 20:38:53', NULL, NULL, NULL, 120.00),
(49, 0, '2025-12-02 20:39:07', NULL, NULL, NULL, 240.00),
(50, 0, '2025-12-02 20:42:28', NULL, NULL, NULL, 360.00),
(51, 0, '2025-12-02 20:43:14', NULL, NULL, NULL, 480.00),
(52, 0, '2025-12-02 20:44:16', NULL, NULL, NULL, 120.00),
(53, 0, '2025-12-02 20:47:38', NULL, NULL, NULL, 240.00),
(54, 0, '2025-12-02 20:53:18', NULL, NULL, NULL, 240.00),
(55, 0, '2025-12-02 20:53:35', NULL, NULL, NULL, 240.00),
(56, 0, '2025-12-04 21:03:53', NULL, NULL, NULL, 120.00),
(57, 0, '2025-12-04 21:06:29', NULL, NULL, NULL, 120.00),
(58, 0, '2025-12-04 21:08:08', NULL, NULL, NULL, 120.00),
(59, 0, '2025-12-04 21:08:26', NULL, NULL, NULL, 120.00),
(60, 0, '2025-12-04 21:10:18', NULL, NULL, NULL, 240.00);

-- --------------------------------------------------------

--
-- Table structure for table `receipt_items`
--

CREATE TABLE `receipt_items` (
  `id` int(11) NOT NULL,
  `receipt_id` int(11) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `receipt_items`
--

INSERT INTO `receipt_items` (`id`, `receipt_id`, `product_id`, `item_name`, `qty`, `price`) VALUES
(1, 1, 0, 'Old Time\'s Sake Sundae', 1, 238.10),
(2, 26, 2, 'Vanilla Ice Cream', 4, 120.00),
(3, 27, 2, 'Vanilla Ice Cream', 1, 120.00),
(4, 28, 2, 'Vanilla Ice Cream', 1, 120.00),
(5, 29, 2, 'Vanilla Ice Cream', 1, 120.00),
(6, 30, 2, 'Vanilla Ice Cream', 2, 120.00),
(7, 31, 2, 'Vanilla Ice Cream', 1, 120.00),
(8, 32, 2, 'Vanilla Ice Cream', 1, 120.00),
(9, 33, 2, 'Vanilla Ice Cream', 1, 120.00),
(10, 34, 2, 'Vanilla Ice Cream', 1, 120.00),
(11, 35, 2, 'Vanilla Ice Cream', 1, 120.00),
(12, 36, 2, 'Vanilla Ice Cream', 1, 120.00),
(13, 37, 2, 'Vanilla Ice Cream', 2, 120.00),
(14, 38, 2, 'Vanilla Ice Cream', 3, 120.00),
(15, 39, 2, 'Vanilla Ice Cream', 2, 120.00),
(16, 40, 2, 'Vanilla Ice Cream', 1, 120.00),
(17, 51, 2, 'Vanilla Ice Cream', 4, 120.00),
(18, 52, 2, 'Vanilla Ice Cream', 1, 120.00),
(19, 53, 2, 'Vanilla Ice Cream', 2, 120.00),
(20, 56, 2, 'Vanilla Ice Cream', 1, 120.00),
(21, 57, 2, 'Vanilla Ice Cream', 1, 120.00),
(22, 58, 2, 'Vanilla Ice Cream', 1, 120.00),
(23, 59, 2, 'Vanilla Ice Cream', 1, 120.00),
(24, 60, 2, 'Vanilla Ice Cream', 2, 120.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barcode` (`barcode`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `receipt_items`
--
ALTER TABLE `receipt_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receipt_id` (`receipt_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `receipt_items`
--
ALTER TABLE `receipt_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `receipt_items`
--
ALTER TABLE `receipt_items`
  ADD CONSTRAINT `receipt_items_ibfk_1` FOREIGN KEY (`receipt_id`) REFERENCES `receipts` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
