-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 16, 2025 at 01:52 PM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dental_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_id` int DEFAULT NULL,
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `email`, `password`, `user_id`) VALUES
(15, 'admin@ps.com', '123', 15);

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `appointment_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `dentist_id` int DEFAULT NULL,
  `service_id` int DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `notification_status` enum('Pending','Sent') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `service_name` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Cancelled','Completed') NOT NULL,
  `feedback` text,
  `rating` int DEFAULT NULL,
  `cancellation_reason` text,
  PRIMARY KEY (`appointment_id`),
  KEY `dentist_id` (`dentist_id`),
  KEY `service_id` (`service_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `user_id`, `dentist_id`, `service_id`, `appointment_date`, `appointment_time`, `notification_status`, `created_at`, `updated_at`, `service_name`, `status`, `feedback`, `rating`, `cancellation_reason`) VALUES
(1, 16, 1, 1, '2025-01-10', '09:30:00', 'Sent', '2025-01-04 15:29:09', '2025-01-11 10:02:32', 'Routine Checkup', 'Completed', NULL, NULL, NULL),
(25, 16, NULL, 4, '2025-01-11', '10:00:00', 'Sent', '2025-01-10 04:36:09', '2025-01-16 05:24:09', 'Tooth Extraction', 'Completed', NULL, NULL, 'I cant attend '),
(26, 16, NULL, 5, '2025-01-17', '09:00:00', 'Pending', '2025-01-10 04:36:24', '2025-01-16 09:04:12', 'Root Canal Treatment', 'Cancelled', NULL, NULL, 'cant attend \r\n\r\n'),
(27, 16, NULL, 4, '2025-01-17', '09:00:00', 'Pending', '2025-01-10 04:36:47', '2025-01-10 04:36:47', 'Tooth Extraction', 'Pending', NULL, NULL, NULL),
(77, 16, 2, 2, '2025-01-17', '10:00:00', 'Sent', '2025-01-01 00:00:00', '2025-01-16 02:31:47', 'Scaling', 'Completed', NULL, NULL, NULL),
(78, 16, NULL, 2, '2025-01-17', '09:00:00', 'Pending', '2025-01-16 03:27:01', '2025-01-16 03:27:01', 'Scaling', 'Pending', NULL, NULL, NULL),
(79, 16, NULL, 4, '2025-01-24', '14:00:00', 'Pending', '2025-01-16 08:07:37', '2025-01-16 08:07:37', 'Tooth Extraction', 'Pending', NULL, NULL, NULL),
(80, 16, NULL, 1, '2025-01-16', '09:00:00', 'Pending', '2025-01-16 09:20:17', '2025-01-16 09:20:17', 'Routine Checkup', 'Pending', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `availability`
--

DROP TABLE IF EXISTS `availability`;
CREATE TABLE IF NOT EXISTS `availability` (
  `availability_id` int NOT NULL AUTO_INCREMENT,
  `dentist_id` int NOT NULL,
  `status` enum('available','on_leave','emergency_leave','half_day') DEFAULT 'available',
  `max_slots` int NOT NULL,
  `booked_slots` int NOT NULL DEFAULT '0',
  `slot_available` time NOT NULL,
  `appointment_time` time NOT NULL,
  `available_date` date NOT NULL,
  `appointment_id` int NOT NULL,
  PRIMARY KEY (`availability_id`),
  KEY `dentist_id` (`dentist_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Triggers `availability`
--
DROP TRIGGER IF EXISTS `set_default_available_date`;
DELIMITER $$
CREATE TRIGGER `set_default_available_date` BEFORE INSERT ON `availability` FOR EACH ROW BEGIN
    IF NEW.available_date IS NULL THEN
        SET NEW.available_date = CURDATE();
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `availability_exceptions`
--

DROP TABLE IF EXISTS `availability_exceptions`;
CREATE TABLE IF NOT EXISTS `availability_exceptions` (
  `exception_id` int NOT NULL AUTO_INCREMENT,
  `dentist_id` int NOT NULL,
  `date` date NOT NULL,
  `status` enum('on_leave','emergency_leave','half_day') NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `reason` text,
  PRIMARY KEY (`exception_id`),
  KEY `dentist_id` (`dentist_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `availability_exceptions`
--

INSERT INTO `availability_exceptions` (`exception_id`, `dentist_id`, `date`, `status`, `start_time`, `end_time`, `reason`) VALUES
(1, 1, '2025-01-15', 'half_day', '08:00:00', '12:00:00', 'Personal commitment');

-- --------------------------------------------------------

--
-- Table structure for table `default_working_hours`
--

DROP TABLE IF EXISTS `default_working_hours`;
CREATE TABLE IF NOT EXISTS `default_working_hours` (
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `break_start` time DEFAULT NULL,
  `break_end` time DEFAULT NULL,
  PRIMARY KEY (`day_of_week`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `default_working_hours`
--

INSERT INTO `default_working_hours` (`day_of_week`, `start_time`, `end_time`, `break_start`, `break_end`) VALUES
('Monday', '08:00:00', '17:00:00', '13:00:00', '14:00:00'),
('Tuesday', '08:00:00', '17:00:00', '13:00:00', '14:00:00'),
('Wednesday', '08:00:00', '17:00:00', '13:00:00', '14:00:00'),
('Thursday', '08:30:00', '17:00:00', '13:00:00', '14:00:00'),
('Friday', '08:00:00', '17:00:00', '12:00:00', '14:45:00'),
('Saturday', '00:00:00', '00:00:00', NULL, NULL),
('Sunday', '00:00:00', '00:00:00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dentists`
--

DROP TABLE IF EXISTS `dentists`;
CREATE TABLE IF NOT EXISTS `dentists` (
  `user_id` int DEFAULT NULL,
  `dentist_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `phone_number` varchar(15) NOT NULL,
  PRIMARY KEY (`dentist_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dentists`
--

INSERT INTO `dentists` (`user_id`, `dentist_id`, `full_name`, `specialization`, `phone_number`) VALUES
(1, 1, 'Dr. Muhamad Iqbal Bin Rosali', 'Head of Unit, Dental Officer', '04-6534933'),
(2, 2, 'Dr. \'Aishah Binti Azman', 'Dental Officer', '04-6534931'),
(3, 3, 'Dr. Fadhli Bin Rusli', 'Dental Officer', '04-6534934'),
(4, 4, 'Dr. Nilufar Riazi Binti Mehdi', 'Dental Officer', '04-6534932'),
(5, 5, 'Ropidah Binti Yaakop', 'Dental Surgery Assistant', '04-6534928'),
(6, 6, 'Fairul Azwan Bin Abdul Aziz', 'Dental Surgery Assistant', '04-6534928'),
(7, 7, 'Asdayanti Binti Mat Amim', 'Dental Surgery Assistant', '04-6534928'),
(8, 8, 'Norhayati Binti Saud', 'Dental Surgery Assistant', '04-6534928'),
(9, 9, 'Mohammad Zuhairie Bin Ahmad Ramli', 'Dental Surgery Assistant', '04-6534928'),
(10, 10, 'Muhammad Hafiz Bin Ramli', 'Dental Surgery Assistant', '04-6534928');

-- --------------------------------------------------------

--
-- Table structure for table `dentist_appointments`
--

DROP TABLE IF EXISTS `dentist_appointments`;
CREATE TABLE IF NOT EXISTS `dentist_appointments` (
  `appointment_id` int NOT NULL AUTO_INCREMENT,
  `dentist_name` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  PRIMARY KEY (`appointment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dentist_leave`
--

DROP TABLE IF EXISTS `dentist_leave`;
CREATE TABLE IF NOT EXISTS `dentist_leave` (
  `leave_id` int NOT NULL AUTO_INCREMENT,
  `dentist_id` int DEFAULT NULL,
  `leave_date` date DEFAULT NULL,
  PRIMARY KEY (`leave_id`),
  KEY `dentist_id` (`dentist_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE IF NOT EXISTS `feedback` (
  `id` int NOT NULL AUTO_INCREMENT,
  `appointment_id` int NOT NULL,
  `user_id` int NOT NULL,
  `feedback` text NOT NULL,
  `rating` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `appointment_id` (`appointment_id`),
  KEY `user_id` (`user_id`)
) ;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `appointment_id`, `user_id`, `feedback`, `rating`, `created_at`) VALUES
(1, 1, 16, 'good', 3, '2025-01-11 16:58:38');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `appointment_id` int DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('Unread','Read') DEFAULT 'Unread',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `user_id` (`user_id`),
  KEY `appointment_id` (`appointment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
CREATE TABLE IF NOT EXISTS `patients` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `age` int NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dental_history` text,
  `registration_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `profile_picture` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`user_id`, `full_name`, `phone_number`, `age`, `gender`, `dental_history`, `registration_date`, `profile_picture`) VALUES
(16, 'test patient', '0123456789', 25, 'Male', 'No significant dental issues', '2024-12-27 16:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `service_id` int NOT NULL AUTO_INCREMENT,
  `service_name` varchar(255) NOT NULL,
  `description` text,
  `image_path` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`service_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `description`, `image_path`) VALUES
(1, 'Routine Checkup', 'General dental checkup for oral health assessment', NULL),
(2, 'Scaling', 'Cleaning and polishing teeth to remove plaque and tartar', NULL),
(3, 'Filling', 'Restoring teeth damaged by cavities or decay', NULL),
(4, 'Tooth Extraction', 'Removal of a damaged or decayed tooth', NULL),
(5, 'Root Canal Treatment', 'Treatment for infected tooth pulp and saving the tooth', NULL),
(6, 'Emergency Dental Services', 'Immediate dental care for urgent needs', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `time_slots`
--

DROP TABLE IF EXISTS `time_slots`;
CREATE TABLE IF NOT EXISTS `time_slots` (
  `slot_id` int NOT NULL AUTO_INCREMENT,
  `dentist_id` int NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('Available','Booked') DEFAULT 'Available',
  PRIMARY KEY (`slot_id`),
  UNIQUE KEY `dentist_id` (`dentist_id`,`date`,`start_time`)
) ENGINE=InnoDB AUTO_INCREMENT=404 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `time_slots`
--

INSERT INTO `time_slots` (`slot_id`, `dentist_id`, `date`, `start_time`, `end_time`, `status`) VALUES
(1, 1, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(2, 1, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(3, 1, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(4, 1, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(5, 1, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(6, 1, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(7, 1, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(8, 1, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(9, 1, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(10, 1, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(11, 1, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(12, 1, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(13, 1, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(14, 1, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(15, 1, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(16, 1, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(17, 1, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(18, 1, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(19, 1, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(20, 1, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(21, 1, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(22, 1, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(23, 1, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(24, 1, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(25, 1, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(26, 1, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(27, 1, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(28, 1, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(29, 1, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(30, 1, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(31, 1, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(32, 1, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(33, 1, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(34, 1, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(35, 1, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(36, 1, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(37, 1, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(38, 1, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(39, 1, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(40, 1, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(41, 2, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(42, 2, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(43, 2, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(44, 2, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(45, 2, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(46, 2, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(47, 2, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(48, 2, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(49, 2, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(50, 2, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(51, 2, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(52, 2, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(53, 2, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(54, 2, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(55, 2, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(56, 2, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(57, 2, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(58, 2, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(59, 2, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(60, 2, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(61, 2, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(62, 2, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(63, 2, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(64, 2, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(65, 2, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(66, 2, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(67, 2, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(68, 2, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(69, 2, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(70, 2, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(71, 2, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(72, 2, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(73, 2, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(74, 2, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(75, 2, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(76, 2, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(77, 2, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(78, 2, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(79, 2, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(80, 2, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(81, 3, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(82, 3, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(83, 3, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(84, 3, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(85, 3, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(86, 3, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(87, 3, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(88, 3, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(89, 3, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(90, 3, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(91, 3, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(92, 3, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(93, 3, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(94, 3, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(95, 3, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(96, 3, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(97, 3, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(98, 3, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(99, 3, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(100, 3, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(101, 3, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(102, 3, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(103, 3, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(104, 3, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(105, 3, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(106, 3, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(107, 3, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(108, 3, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(109, 3, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(110, 3, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(111, 3, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(112, 3, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(113, 3, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(114, 3, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(115, 3, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(116, 3, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(117, 3, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(118, 3, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(119, 3, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(120, 3, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(121, 4, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(122, 4, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(123, 4, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(124, 4, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(125, 4, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(126, 4, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(127, 4, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(128, 4, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(129, 4, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(130, 4, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(131, 4, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(132, 4, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(133, 4, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(134, 4, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(135, 4, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(136, 4, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(137, 4, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(138, 4, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(139, 4, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(140, 4, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(141, 4, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(142, 4, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(143, 4, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(144, 4, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(145, 4, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(146, 4, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(147, 4, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(148, 4, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(149, 4, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(150, 4, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(151, 4, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(152, 4, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(153, 4, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(154, 4, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(155, 4, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(156, 4, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(157, 4, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(158, 4, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(159, 4, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(160, 4, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(161, 5, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(162, 5, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(163, 5, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(164, 5, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(165, 5, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(166, 5, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(167, 5, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(168, 5, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(169, 5, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(170, 5, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(171, 5, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(172, 5, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(173, 5, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(174, 5, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(175, 5, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(176, 5, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(177, 5, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(178, 5, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(179, 5, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(180, 5, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(181, 5, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(182, 5, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(183, 5, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(184, 5, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(185, 5, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(186, 5, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(187, 5, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(188, 5, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(189, 5, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(190, 5, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(191, 5, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(192, 5, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(193, 5, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(194, 5, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(195, 5, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(196, 5, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(197, 5, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(198, 5, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(199, 5, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(200, 5, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(201, 6, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(202, 6, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(203, 6, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(204, 6, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(205, 6, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(206, 6, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(207, 6, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(208, 6, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(209, 6, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(210, 6, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(211, 6, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(212, 6, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(213, 6, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(214, 6, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(215, 6, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(216, 6, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(217, 6, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(218, 6, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(219, 6, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(220, 6, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(221, 6, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(222, 6, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(223, 6, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(224, 6, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(225, 6, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(226, 6, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(227, 6, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(228, 6, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(229, 6, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(230, 6, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(231, 6, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(232, 6, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(233, 6, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(234, 6, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(235, 6, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(236, 6, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(237, 6, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(238, 6, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(239, 6, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(240, 6, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(241, 7, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(242, 7, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(243, 7, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(244, 7, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(245, 7, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(246, 7, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(247, 7, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(248, 7, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(249, 7, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(250, 7, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(251, 7, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(252, 7, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(253, 7, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(254, 7, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(255, 7, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(256, 7, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(257, 7, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(258, 7, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(259, 7, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(260, 7, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(261, 7, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(262, 7, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(263, 7, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(264, 7, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(265, 7, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(266, 7, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(267, 7, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(268, 7, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(269, 7, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(270, 7, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(271, 7, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(272, 7, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(273, 7, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(274, 7, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(275, 7, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(276, 7, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(277, 7, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(278, 7, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(279, 7, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(280, 7, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(281, 8, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(282, 8, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(283, 8, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(284, 8, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(285, 8, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(286, 8, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(287, 8, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(288, 8, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(289, 8, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(290, 8, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(291, 8, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(292, 8, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(293, 8, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(294, 8, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(295, 8, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(296, 8, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(297, 8, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(298, 8, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(299, 8, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(300, 8, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(301, 8, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(302, 8, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(303, 8, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(304, 8, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(305, 8, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(306, 8, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(307, 8, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(308, 8, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(309, 8, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(310, 8, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(311, 8, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(312, 8, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(313, 8, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(314, 8, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(315, 8, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(316, 8, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(317, 8, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(318, 8, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(319, 8, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(320, 8, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(321, 9, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(322, 9, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(323, 9, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(324, 9, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(325, 9, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(326, 9, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(327, 9, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(328, 9, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(329, 9, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(330, 9, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(331, 9, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(332, 9, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(333, 9, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(334, 9, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(335, 9, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(336, 9, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(337, 9, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(338, 9, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(339, 9, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(340, 9, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(341, 9, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(342, 9, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(343, 9, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(344, 9, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(345, 9, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(346, 9, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(347, 9, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(348, 9, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(349, 9, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(350, 9, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(351, 9, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(352, 9, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(353, 9, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(354, 9, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(355, 9, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(356, 9, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(357, 9, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(358, 9, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(359, 9, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(360, 9, '2025-01-10', '16:00:00', '17:00:00', 'Available'),
(361, 10, '2025-01-06', '09:00:00', '10:00:00', 'Available'),
(362, 10, '2025-01-06', '10:00:00', '11:00:00', 'Available'),
(363, 10, '2025-01-06', '11:00:00', '12:00:00', 'Available'),
(364, 10, '2025-01-06', '12:00:00', '13:00:00', 'Available'),
(365, 10, '2025-01-06', '13:00:00', '14:00:00', 'Available'),
(366, 10, '2025-01-06', '14:00:00', '15:00:00', 'Available'),
(367, 10, '2025-01-06', '15:00:00', '16:00:00', 'Available'),
(368, 10, '2025-01-06', '16:00:00', '17:00:00', 'Available'),
(369, 10, '2025-01-07', '09:00:00', '10:00:00', 'Available'),
(370, 10, '2025-01-07', '10:00:00', '11:00:00', 'Available'),
(371, 10, '2025-01-07', '11:00:00', '12:00:00', 'Available'),
(372, 10, '2025-01-07', '12:00:00', '13:00:00', 'Available'),
(373, 10, '2025-01-07', '13:00:00', '14:00:00', 'Available'),
(374, 10, '2025-01-07', '14:00:00', '15:00:00', 'Available'),
(375, 10, '2025-01-07', '15:00:00', '16:00:00', 'Available'),
(376, 10, '2025-01-07', '16:00:00', '17:00:00', 'Available'),
(377, 10, '2025-01-08', '09:00:00', '10:00:00', 'Available'),
(378, 10, '2025-01-08', '10:00:00', '11:00:00', 'Available'),
(379, 10, '2025-01-08', '11:00:00', '12:00:00', 'Available'),
(380, 10, '2025-01-08', '12:00:00', '13:00:00', 'Available'),
(381, 10, '2025-01-08', '13:00:00', '14:00:00', 'Available'),
(382, 10, '2025-01-08', '14:00:00', '15:00:00', 'Available'),
(383, 10, '2025-01-08', '15:00:00', '16:00:00', 'Available'),
(384, 10, '2025-01-08', '16:00:00', '17:00:00', 'Available'),
(385, 10, '2025-01-09', '09:00:00', '10:00:00', 'Available'),
(386, 10, '2025-01-09', '10:00:00', '11:00:00', 'Available'),
(387, 10, '2025-01-09', '11:00:00', '12:00:00', 'Available'),
(388, 10, '2025-01-09', '12:00:00', '13:00:00', 'Available'),
(389, 10, '2025-01-09', '13:00:00', '14:00:00', 'Available'),
(390, 10, '2025-01-09', '14:00:00', '15:00:00', 'Available'),
(391, 10, '2025-01-09', '15:00:00', '16:00:00', 'Available'),
(392, 10, '2025-01-09', '16:00:00', '17:00:00', 'Available'),
(393, 10, '2025-01-10', '09:00:00', '10:00:00', 'Available'),
(394, 10, '2025-01-10', '10:00:00', '11:00:00', 'Available'),
(395, 10, '2025-01-10', '11:00:00', '12:00:00', 'Available'),
(396, 10, '2025-01-10', '12:00:00', '13:00:00', 'Available'),
(397, 10, '2025-01-10', '13:00:00', '14:00:00', 'Available'),
(398, 10, '2025-01-10', '14:00:00', '15:00:00', 'Available'),
(399, 10, '2025-01-10', '15:00:00', '16:00:00', 'Available'),
(400, 10, '2025-01-10', '16:00:00', '17:00:00', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('dentist','patient','admin') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `phone_number` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `user_type`, `created_at`, `updated_at`, `phone_number`) VALUES
(1, 'Dr. Muhamad Iqbal bin Rosali', 'muhamadiqbal@usm.my', 'password123', 'dentist', '2024-12-24 07:50:58', '2024-12-27 03:16:39', NULL),
(2, 'Dr. Aishah binti Azman ', 'aishahazman@usm.my', 'password123', 'dentist', '2024-12-24 07:50:58', '2024-12-27 03:16:39', NULL),
(3, 'Dr. Fadhli bin Rusli', 'fadhlibinrusli@usm.my', 'password123', 'dentist', '2024-12-24 07:50:58', '2024-12-27 03:16:39', NULL),
(4, 'Dr. Nilufar Riazi binti Mehdi ', 'nilufarriazi@usm.my', 'password123', 'dentist', '2024-12-24 07:50:58', '2024-12-27 03:16:39', NULL),
(5, 'Ropiah binti Yaakop', 'ropidayaakop@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2024-12-27 03:16:39', NULL),
(6, 'Fairul Azwan bin Abdul Aziz ', 'fairulazwan@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2024-12-27 03:16:39', NULL),
(7, 'Asdayanti binti Mat Amim ', 'asdayantimatamim@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2024-12-27 03:16:39', NULL),
(8, 'Norhayati binti Saud ', 'norhayatisaud@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2024-12-27 03:16:39', NULL),
(9, 'Mohammad Zuhairie bin Ahmad Ramli ', 'zuhairieramli@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2024-12-27 03:16:39', NULL),
(10, 'Muhammad Hafiz bin Ramli ', 'hafizramli@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2024-12-27 03:16:39', NULL),
(15, 'admin', 'admin@ps.com', '123', 'admin', '2024-12-24 08:28:01', '2024-12-27 03:16:39', NULL),
(16, 'test patient ', 'testpatient@usm.my', '123', 'patient', '2024-12-26 18:23:46', '2025-01-11 17:38:07', '0112768090'),
(18, 'Nur Rabiatul', 'nrabiatul@usm.my', '123', 'patient', '2025-01-11 22:47:45', '2025-01-11 22:47:45', ''),
(19, 'Ali Ahmad', 'ali@usm.my', 'iloveusm123', 'patient', '2025-01-11 22:55:02', '2025-01-11 22:55:02', ''),
(20, 'Dr Haziqah', 'drhaziqah@usm.my', '123', 'patient', '2025-01-11 22:57:00', '2025-01-11 22:57:00', ''),
(21, 'Dr Siti', 'siti@usm.my', '321', 'dentist', '2025-01-11 23:03:34', '2025-01-11 23:03:34', '0192391212');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `patients` (`user_id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`dentist_id`) REFERENCES `dentists` (`dentist_id`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`),
  ADD CONSTRAINT `appointments_ibfk_4` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `availability`
--
ALTER TABLE `availability`
  ADD CONSTRAINT `availability_ibfk_1` FOREIGN KEY (`dentist_id`) REFERENCES `dentists` (`dentist_id`);

--
-- Constraints for table `availability_exceptions`
--
ALTER TABLE `availability_exceptions`
  ADD CONSTRAINT `availability_exceptions_ibfk_1` FOREIGN KEY (`dentist_id`) REFERENCES `dentists` (`dentist_id`);

--
-- Constraints for table `dentists`
--
ALTER TABLE `dentists`
  ADD CONSTRAINT `dentists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_dentists_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `dentist_leave`
--
ALTER TABLE `dentist_leave`
  ADD CONSTRAINT `dentist_leave_ibfk_1` FOREIGN KEY (`dentist_id`) REFERENCES `dentists` (`dentist_id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`),
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `patients` (`user_id`),
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`),
  ADD CONSTRAINT `notifications_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `notifications_ibfk_4` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`);

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `fk_patients_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD CONSTRAINT `time_slots_ibfk_1` FOREIGN KEY (`dentist_id`) REFERENCES `dentists` (`dentist_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
