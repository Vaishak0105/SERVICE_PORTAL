-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 16, 2025 at 06:25 AM
-- Server version: 9.1.0
-- PHP Version: 8.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `service_engineer_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `engineer_services`
--

DROP TABLE IF EXISTS `engineer_services`;
CREATE TABLE IF NOT EXISTS `engineer_services` (
  `id` int NOT NULL AUTO_INCREMENT,
  `engineer_id` int NOT NULL,
  `service_type` enum('Electrician','Home Appliance Repair Technician','Plumber','Painter','Mechanic') NOT NULL,
  `description` text NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `engineer_id` (`engineer_id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `engineer_services`
--

INSERT INTO `engineer_services` (`id`, `engineer_id`, `service_type`, `description`, `is_active`, `created_at`) VALUES
(11, 2, 'Mechanic', 'i have proper knowledge for Mechanic work.', 1, '2025-07-16 05:38:57'),
(10, 2, 'Home Appliance Repair Technician', 'i have proper knowledge for Technician work.', 1, '2025-07-16 05:38:57'),
(9, 2, 'Electrician', 'i have proper knowledge for Electrical work.', 1, '2025-07-16 05:38:57');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `engineer_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `razorpay_order_id` varchar(255) NOT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `payment_status` enum('created','paid','failed') DEFAULT 'created',
  `payment_method` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `user_id` (`user_id`),
  KEY `engineer_id` (`engineer_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_engineers`
--

DROP TABLE IF EXISTS `service_engineers`;
CREATE TABLE IF NOT EXISTS `service_engineers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `location` varchar(200) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT 'default-avatar.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `service_engineers`
--

INSERT INTO `service_engineers` (`id`, `name`, `email`, `location`, `mobile`, `password`, `profile_photo`, `created_at`, `updated_at`) VALUES
(2, 'Vishal', 'engineer@gmail.com', 'Coimbatore', '8778944714', '$2y$12$9rPnQPw4HZuY0hpNtwrNKuT.0bN78aa5KnK0nx68DumPNLC9gb8Z.', 'profiles/68773a9e66cf4.jpg', '2025-07-16 05:37:34', '2025-07-16 05:37:34');

-- --------------------------------------------------------

--
-- Table structure for table `service_orders`
--

DROP TABLE IF EXISTS `service_orders`;
CREATE TABLE IF NOT EXISTS `service_orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `engineer_id` int NOT NULL,
  `service_type` varchar(100) NOT NULL,
  `service_date` date NOT NULL,
  `status` enum('pending','accepted','not_available','completed_unpaid','completed_paid') DEFAULT 'pending',
  `service_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `payment_id` varchar(255) DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `payment_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `engineer_id` (`engineer_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `service_orders`
--

INSERT INTO `service_orders` (`id`, `user_id`, `engineer_id`, `service_type`, `service_date`, `status`, `service_amount`, `payment_status`, `payment_id`, `razorpay_order_id`, `razorpay_payment_id`, `payment_date`, `created_at`, `updated_at`) VALUES
(3, 2, 2, 'Home Appliance Repair Technician', '2025-07-17', 'completed_paid', 1600.00, 'paid', NULL, 'order_1752644519_4912', 'PAY_1752644555778_66228', '2025-07-16 05:42:35', '2025-07-16 05:40:05', '2025-07-16 05:42:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT 'default-avatar.jpg',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `address`, `phone`, `password`, `profile_photo`, `created_at`, `updated_at`) VALUES
(2, 'ezhil', 'user@gmail.com', '1-1005 f, 7th street, gandhipuram, coimbatore-641019', '08765432109', '$2y$12$68PRRo/mNKroxlwuLCLzMuUSDHEJZ5aMmJ52eP3o0NCxWqCdrg/XC', 'profiles/68774557c7084.jpg', '2025-07-16 05:39:34', '2025-07-16 06:23:19');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
