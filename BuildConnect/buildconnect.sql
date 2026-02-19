-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 18, 2026 at 05:37 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `buildconnect`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `full_name`, `email`, `password`, `created_at`) VALUES
(1, 'Admin', 'admin@mail.com', '123456', '2026-02-10 20:42:17');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int DEFAULT NULL,
  `contractor_id` int DEFAULT NULL,
  `booking_date` date NOT NULL,
  `location` text NOT NULL,
  `work_description` text,
  `status` enum('Pending','Accepted','Rejected','Completed') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `client_id` (`client_id`),
  KEY `contractor_id` (`contractor_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `client_id`, `contractor_id`, `booking_date`, `location`, `work_description`, `status`, `created_at`) VALUES
(1, 1, 2, '2026-01-29', '', 'broken', 'Pending', '2026-01-29 12:17:54'),
(2, 3, 0, '2026-01-29', '', 'plumbing\r\n', 'Pending', '2026-01-29 12:51:27'),
(3, 3, 2, '2026-01-29', 'kiambu', 'plumbing', 'Accepted', '2026-01-29 15:26:05'),
(4, 3, 3, '2026-02-10', 'nairobi', 'wood work', 'Accepted', '2026-02-10 18:39:11'),
(5, 3, 3, '2026-02-15', 'meru', 'build', 'Accepted', '2026-02-15 10:47:04'),
(6, 3, 3, '2026-02-15', 'naii', 'plumbing', 'Accepted', '2026-02-15 10:55:24'),
(7, 3, 3, '2026-02-16', 'kiambu', 'plumbing\r\n', 'Pending', '2026-02-16 18:59:04'),
(8, 3, 3, '2026-02-17', 'kiambu', 'plumbing', 'Pending', '2026-02-17 10:00:29');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `client_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`client_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `full_name`, `email`, `password`, `phone`, `created_at`) VALUES
(1, 'Benedict Nderitu', 'ben@students.com', '$2y$10$dokbBQEP2Km8NTQWfDLFmOj8eYbdWYUE21tx1uwi4SKG/Kg9Vg3xW', '0740960986', '2025-11-23 12:00:01'),
(2, 'minneh', 'giteebenedict@gmail.com', '$2y$10$om/Tanca1reVXxhxwKmtP.cAF0ZS4EnVz.e5Fxp/Iofeh.q8DdCN.', '0740960986', '2025-11-23 12:15:54'),
(3, 'Francis non', 'giteebenedict@ggmail.com', '$2y$10$lOiANj/eNdNzwhmTupJoYe9pryD/92nBxhtMTn712SA/Ym0hXLVJa', '0740960982', '2026-01-29 11:05:58'),
(4, 'Benedict Nderitu', 'giteeben@gmail.com', '$2y$10$2L0xxcegVucM0G.4Abd.tOCVPkfwfbsE6n1S1oQsnrxwLTGtr6kCK', '0740960986', '2026-02-17 09:58:56');

-- --------------------------------------------------------

--
-- Table structure for table `contractors`
--

DROP TABLE IF EXISTS `contractors`;
CREATE TABLE IF NOT EXISTS `contractors` (
  `contractor_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `experience` int NOT NULL,
  `projects_done` int DEFAULT '0',
  `profile_picture` varchar(255) DEFAULT NULL,
  `is_available` enum('Yes','No') DEFAULT 'Yes',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`contractor_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contractors`
--

INSERT INTO `contractors` (`contractor_id`, `full_name`, `email`, `password`, `phone`, `category`, `experience`, `projects_done`, `profile_picture`, `is_available`, `created_at`) VALUES
(1, 'Benedict Nderitu', 'ben@students.com', '', '0740960986', '', 5, 0, NULL, 'Yes', '2025-12-11 15:19:22'),
(2, 'deniss', 'den@jkuat', '$2y$10$pvjsuRjpKnEhl4X4KoGgR.m2A7OeLDego6rxu2pEw22/.m2pg/fWa', '071212321232', 'plumbing contractor', 4, 2, NULL, 'Yes', '2025-12-11 15:48:15'),
(3, 'Nderitu', 'giteebbenedict@gmail.com', '$2y$10$nobaaKGCr9J5cK2hiEFiauwJRytQbhNStAH592dt0WRRgOZ1tG/3.', '0740960986', 'plumbing contractor', 8, 0, 'contractor_3_1771152196.jpg', 'Yes', '2026-02-10 18:37:14');

-- --------------------------------------------------------

--
-- Table structure for table `contractor_applications`
--

DROP TABLE IF EXISTS `contractor_applications`;
CREATE TABLE IF NOT EXISTS `contractor_applications` (
  `application_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `experience` int NOT NULL,
  `category` text NOT NULL,
  `id_doc` varchar(255) NOT NULL,
  `permit` varchar(255) NOT NULL,
  `kra_doc` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `applied_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`application_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contractor_applications`
--

INSERT INTO `contractor_applications` (`application_id`, `full_name`, `email`, `phone`, `experience`, `category`, `id_doc`, `permit`, `kra_doc`, `status`, `applied_at`, `password`) VALUES
(5, 'Benedict Nderitu', 'ben@students.com', '0740960986', 5, 'electrical contractor', 'ERD.drawio', 'ERD.drawio', 'ERD.drawio', 'Pending', '2025-11-26 16:43:56', ''),
(7, 'Benedict Nderitu', 'ben@students.com', '0740960986', 4, 'plumbing contractor', '1766140874_id_ERD.drawio', '1766140874_permit_ERD.drawio', '1766140874_kra_ERD.drawio', 'Pending', '2025-12-19 10:41:14', '$2y$10$6EnoWWUf1W/UudY/2jVYWuvmE1wIgkv0QF0SINUllOzQ8nl2o4S3S');

-- --------------------------------------------------------

--
-- Table structure for table `contractor_projects`
--

DROP TABLE IF EXISTS `contractor_projects`;
CREATE TABLE IF NOT EXISTS `contractor_projects` (
  `project_id` int NOT NULL AUTO_INCREMENT,
  `contractor_id` int DEFAULT NULL,
  `project_title` varchar(150) DEFAULT NULL,
  `project_description` text,
  `project_image` varchar(255) DEFAULT NULL,
  `completed_on` date DEFAULT NULL,
  PRIMARY KEY (`project_id`),
  KEY `contractor_id` (`contractor_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contractor_updates`
--

DROP TABLE IF EXISTS `contractor_updates`;
CREATE TABLE IF NOT EXISTS `contractor_updates` (
  `update_id` int NOT NULL AUTO_INCREMENT,
  `contractor_id` int NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `experience` int DEFAULT NULL,
  `projects_done` int DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`update_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contractor_updates`
--

INSERT INTO `contractor_updates` (`update_id`, `contractor_id`, `full_name`, `email`, `phone`, `category`, `experience`, `projects_done`, `profile_picture`, `status`, `created_at`) VALUES
(1, 3, 'Nderitu', 'giteebbenedict@gmail.com', '0740960986', 'plumbing contractor', 8, 0, 'contractor_3_1771152196.jpg', 'approved', '2026-02-15 13:43:16');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

DROP TABLE IF EXISTS `login_logs`;
CREATE TABLE IF NOT EXISTS `login_logs` (
  `log_id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `login_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `user_email` varchar(100) DEFAULT NULL,
  `role` enum('client','contractor','admin') DEFAULT NULL,
  `message` text,
  `status` enum('Unread','Read') DEFAULT 'Unread',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `sender_email` varchar(255) NOT NULL,
  PRIMARY KEY (`notification_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_email`, `role`, `message`, `status`, `created_at`, `sender_email`) VALUES
(1, 'giteebenedict@ggmail.com', 'contractor', 'will show up', 'Unread', '2026-02-10 19:28:09', 'giteebbenedict@gmail.com'),
(2, 'giteebenedict@ggmail.com', 'contractor', 'come on', 'Unread', '2026-02-10 19:43:13', 'giteebbenedict@gmail.com'),
(3, 'giteebenedict@ggmail.com', 'contractor', 'very soon\r\n', 'Unread', '2026-02-15 10:00:23', 'giteebbenedict@gmail.com'),
(4, 'den@jkuat', 'contractor', 'yooh', 'Unread', '2026-02-15 10:03:23', 'giteebbenedict@gmail.com'),
(5, 'den@jkuat', 'contractor', 'yooh', 'Unread', '2026-02-15 10:03:34', 'giteebbenedict@gmail.com'),
(6, 'den@jkuat', 'contractor', 'jg\r\n', 'Unread', '2026-02-15 10:11:09', 'giteebbenedict@gmail.com'),
(7, 'giteebbenedict@gmail.com', 'contractor', 'theee', 'Unread', '2026-02-15 10:45:27', 'giteebbenedict@gmail.com'),
(8, 'giteebenedict@ggmail.com', 'contractor', 'Estimate submitted for plumbing. Deposit required: 20,000.00', 'Unread', '2026-02-15 21:01:59', 'giteebbenedict@gmail.com'),
(9, 'giteebenedict@ggmail.com', 'contractor', 'Estimate submitted for wood work. Deposit required: 121,800.00', 'Unread', '2026-02-15 21:02:36', 'giteebbenedict@gmail.com'),
(10, 'giteebenedict@ggmail.com', 'client', '0789467864', 'Unread', '2026-02-16 20:21:25', 'giteebenedict@ggmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `client_email` varchar(255) NOT NULL,
  `contractor_email` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_type` enum('deposit','final') NOT NULL,
  `status` enum('pending','paid') DEFAULT 'pending',
  `admin_verified_by` varchar(255) DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `client_email`, `contractor_email`, `amount`, `payment_type`, `status`, `admin_verified_by`, `verified_at`, `created_at`) VALUES
(1, 6, 'giteebbenedict@gmail.com', 'giteebbenedict@gmail.com', 20000.00, 'deposit', 'paid', 'giteebbenedict@gmail.com', '2026-02-15 21:36:38', '2026-02-15 21:12:09'),
(2, 4, 'giteebbenedict@gmail.com', 'giteebbenedict@gmail.com', 121800.00, 'deposit', 'pending', NULL, NULL, '2026-02-16 08:06:01'),
(3, 4, 'giteebbenedict@gmail.com', 'giteebbenedict@gmail.com', 121800.00, 'deposit', 'pending', NULL, NULL, '2026-02-18 05:24:15');

-- --------------------------------------------------------

--
-- Table structure for table `project_estimates`
--

DROP TABLE IF EXISTS `project_estimates`;
CREATE TABLE IF NOT EXISTS `project_estimates` (
  `estimate_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `contractor_email` varchar(255) NOT NULL,
  `estimated_amount` decimal(10,2) NOT NULL,
  `deposit_required` decimal(10,2) NOT NULL,
  `balance_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','deposit_paid','final_paid') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`estimate_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `project_estimates`
--

INSERT INTO `project_estimates` (`estimate_id`, `booking_id`, `contractor_email`, `estimated_amount`, `deposit_required`, `balance_amount`, `status`, `created_at`) VALUES
(1, 6, 'giteebbenedict@gmail.com', 100000.00, 20000.00, 80000.00, 'pending', '2026-02-15 21:01:59'),
(2, 4, 'giteebbenedict@gmail.com', 609000.00, 121800.00, 487200.00, 'pending', '2026-02-15 21:02:36');

-- --------------------------------------------------------

--
-- Table structure for table `project_status`
--

DROP TABLE IF EXISTS `project_status`;
CREATE TABLE IF NOT EXISTS `project_status` (
  `status_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `project_stage` enum('requested','accepted','estimate_submitted','waiting_for_deposit','deposit_paid','in_progress','halfway_done','waiting_final_payment','final_paid','completed','client_confirmed','admin_released_payment') DEFAULT 'requested',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`status_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `project_status`
--

INSERT INTO `project_status` (`status_id`, `booking_id`, `project_stage`, `updated_at`) VALUES
(1, 6, 'estimate_submitted', '2026-02-15 21:01:59'),
(2, 4, 'estimate_submitted', '2026-02-15 21:02:36'),
(3, 6, 'waiting_for_deposit', '2026-02-15 21:12:09'),
(4, 6, 'deposit_paid', '2026-02-15 21:36:38'),
(5, 4, 'waiting_for_deposit', '2026-02-16 08:06:01'),
(6, 4, 'waiting_for_deposit', '2026-02-18 05:24:15');

-- --------------------------------------------------------

--
-- Table structure for table `project_updates`
--

DROP TABLE IF EXISTS `project_updates`;
CREATE TABLE IF NOT EXISTS `project_updates` (
  `update_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `contractor_email` varchar(255) NOT NULL,
  `update_title` varchar(255) DEFAULT NULL,
  `update_description` text,
  `progress_percentage` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`update_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int DEFAULT NULL,
  `contractor_id` int DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `comment` text,
  `review_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  KEY `client_id` (`client_id`),
  KEY `contractor_id` (`contractor_id`)
) ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
