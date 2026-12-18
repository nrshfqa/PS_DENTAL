-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2025 at 04:30 PM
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
-- Database: `dental_db4`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `email`, `password`, `user_id`) VALUES
(15, 'admin@ps.com', '123', 15);

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `dentist_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `notification_status` enum('Pending','Sent') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `service_name` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Cancelled','Completed','Scheduled','Rescheduled') NOT NULL,
  `feedback` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `cancellation_reason` text DEFAULT NULL,
  `records` varchar(255) DEFAULT NULL,
  `rescheduled_to_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `user_id`, `dentist_id`, `service_id`, `appointment_date`, `appointment_time`, `notification_status`, `created_at`, `updated_at`, `service_name`, `status`, `feedback`, `rating`, `cancellation_reason`, `records`, `rescheduled_to_date`) VALUES
(94, 16, 2, 1, '2025-01-20', '09:00:00', 'Sent', '2025-01-22 12:39:57', '2025-01-22 15:14:10', 'Routine Checkup', 'Scheduled', NULL, NULL, 'System did not proceed.', NULL, NULL),
(95, 16, 2, 1, '2025-01-20', '09:00:00', 'Sent', '2025-01-22 12:58:48', '2025-01-22 15:14:03', 'Routine Checkup', 'Cancelled', NULL, NULL, 'System did not proceed.', 'q', NULL),
(96, 16, 2, 1, '2025-01-23', '09:30:00', 'Pending', '2025-01-22 13:08:16', '2025-01-22 15:15:14', 'Routine Checkup', 'Cancelled', NULL, NULL, '-', 'okay', NULL),
(97, 16, 2, 1, '2025-01-22', '10:00:00', 'Pending', '2025-01-22 13:09:32', '2025-01-22 15:14:34', 'Routine Checkup', 'Scheduled', NULL, NULL, NULL, NULL, NULL),
(98, 16, 2, 1, '2025-01-24', '11:00:00', 'Pending', '2025-01-22 13:28:36', '2025-01-22 15:13:37', 'Routine Checkup', 'Pending', NULL, NULL, 'unable to attend', NULL, NULL),
(99, 16, 1, 1, '2025-03-21', '12:30:00', 'Pending', '2025-01-22 14:07:36', '2025-01-22 15:13:37', 'Routine Checkup', 'Pending', NULL, NULL, NULL, NULL, NULL),
(100, 16, NULL, 1, '2025-04-12', '11:30:00', 'Pending', '2025-01-22 14:09:21', '2025-01-22 15:13:37', 'Routine Checkup', 'Pending', NULL, NULL, NULL, NULL, NULL),
(101, 16, 2, 1, '2025-01-30', '10:00:00', 'Pending', '2025-01-22 14:54:45', '2025-01-22 15:13:37', 'Routine Checkup', 'Pending', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `dentists`
--

CREATE TABLE `dentists` (
  `user_id` int(11) DEFAULT NULL,
  `dentist_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `phone_number` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dentists`
--

INSERT INTO `dentists` (`user_id`, `dentist_id`, `full_name`, `specialization`, `phone_number`) VALUES
(1, 1, 'Dr. Muhamad Iqbal Bin Rosali', 'Head of Unit, Dental Officer', '04-6534933'),
(2, 2, 'Dr. Aishah Binti Azman', 'Dental Officer', '04-6534931'),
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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `faqs_id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`faqs_id`, `question`, `answer`) VALUES
(1, 'What are the clinic`s operating hours?', 'We are open from Monday to Friday, 8:00 AM to 5:00 PM. The clinic is closed on Saturday, Sundays, and public holidays.'),
(2, 'Where is Pusat Sejahtera Dental Clinic located?', 'The clinic is located at H29 Pusat Sejahtera (Kesihatan & Pergigian), Universiti Sains Malaysia, 11800 USM, Pulau Pinang, easily accessible via public transport or by car.'),
(3, 'Can I reschedule or cancel my appointment?', 'Yes, you can reschedule or cancel appointments by logging into your account, rebook new appointment/cancel your current appointment or you can call us at 604-6534937/4938. Please notify us at least 24 hours in advance.'),
(4, 'What should I bring to my first appointment?', 'Please bring a valid Identification Card/Passport, insurance card (if applicable), and any medical or dental records that may be relevant.'),
(5, 'Does the clinic offer cosmetic dentistry?', 'No, we do not provide any cosmetic dentistry.'),
(6, 'How often should I visit the dentist?', 'It is recommended to visit the dentist every six months for a routine check-up and cleaning.'),
(7, 'How can I maintain good oral hygiene at home?', 'Brush your teeth twice a day with fluoride toothpaste, floss daily, and maintain a balanced diet. Avoid sugary snacks and drinks or you can read more on the article provided.'),
(8, 'What should I do if I have a dental emergency?', 'If you experience severe pain, bleeding, or trauma to your teeth, contact us immediately at 04-653 4928.'),
(9, 'What COVID-19 precautions are in place?', 'We follow strict hygiene protocols, including sanitization, mask usage, and social distancing, to ensure the safety of our patients and staff.'),
(10, 'Can I refer a friend or family member to the clinic?', 'Absolutely! We have a referral program. For more details, ask our front desk or visit the referral section in your patient profile.'),
(11, 'What are the signs that I need a root canal?', 'Symptoms include severe tooth pain, sensitivity to hot or cold, swelling in the gums, or a darkened tooth. Please consult us for a proper diagnosis.'),
(12, 'How often should I replace my toothbrush?', 'Replace your toothbrush every 3-4 months or sooner if the bristles are frayed.'),
(13, 'How do I know if I?m brushing and flossing correctly?', 'During your appointment, our dentist or hygienist can demonstrate proper brushing and flossing techniques.'),
(14, 'Is parking available at the clinic?', 'Yes, we have free parking available for our patients.'),
(15, 'What is your cancellation policy?', 'We request at least 24 hours? notice for cancellations or rescheduling to avoid a cancellation fee.'),
(16, 'Do I need a referral for specialist treatments?', 'No, a referral is not required to access most of our treatments. However, some insurance plans may require a referral for specialist services.');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `feedback` text NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('read','unread') DEFAULT 'unread',
  `archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `appointment_id`, `user_id`, `feedback`, `rating`, `created_at`, `status`, `archived`) VALUES
(6, 95, 16, 'Fantastic', 5, '2025-01-22 13:06:40', 'unread', 0);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('Unread','Read') DEFAULT 'Unread',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `appointment_id`, `message`, `status`, `created_at`) VALUES
(1, 16, 94, 'Your appointment on 2025-01-23 at 09:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 12:48:23'),
(2, 16, 97, 'Your appointment on 2025-01-24 at 10:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:09:50'),
(3, 16, 98, 'Your appointment on 2025-01-24 at 11:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:29:11'),
(4, 16, 97, 'Your appointment on 2025-01-22 at 10:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:30:50'),
(5, 16, 98, 'Your appointment on 2025-01-24 at 11:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:34:07'),
(6, 16, 98, 'Your appointment on 2025-01-24 at 11:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:42:31'),
(7, 16, 98, 'Your appointment on 2025-01-24 at 11:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:42:55'),
(8, 16, 98, 'Your appointment request on 2025-01-24 at 11:00:00 is rejected. Please choose another date.', 'Unread', '2025-01-22 13:44:30'),
(9, 16, 97, 'Your appointment on 2025-01-22 at 10:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:47:43'),
(10, 16, 97, 'Your appointment on 2025-01-22 at 10:00:00 has been rescheduled. Please make another appointment.', 'Unread', '2025-01-22 13:48:39'),
(11, 16, 95, 'Your appointment on 2025-01-20 at 09:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:51:14'),
(12, 16, 94, 'Your appointment request on 2025-01-22 at 09:00:00 is rejected. Please choose another date.', 'Unread', '2025-01-22 13:51:55'),
(13, 16, 97, 'Your appointment on 2025-01-22 at 10:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 13:52:16'),
(14, 16, 99, 'Your appointment on 2025-03-21 at 12:30:00 is accepted and scheduled.', 'Unread', '2025-01-22 14:08:31'),
(15, 16, 100, 'Your appointment request on 2025-04-12 at 11:30:00 is rejected. Please choose another date.', 'Unread', '2025-01-22 14:09:33'),
(16, 16, 101, 'Your appointment on 2025-01-30 at 10:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 14:55:31'),
(17, 16, 94, 'Your appointment on 2025-01-20 at 09:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 15:14:10'),
(18, 16, 97, 'Your appointment on 2025-01-22 at 10:00:00 is accepted and scheduled.', 'Unread', '2025-01-22 15:14:34');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dental_history` text DEFAULT NULL,
  `registration_date` timestamp NULL DEFAULT current_timestamp(),
  `profile_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`user_id`, `full_name`, `phone_number`, `age`, `gender`, `dental_history`, `registration_date`, `profile_picture`) VALUES
(16, 'test patient', '0123456789', 25, 'Male', 'No significant dental issues', '2024-12-27 16:00:00', NULL),
(23, 'Sophia Lim', '04-6123456', 26, 'Female', 'No significant dental issues', '2025-01-11 14:51:45', NULL),
(24, 'Farid bin Abdul Rahim', '04-6234567', 41, 'Male', 'No significant dental issues', '2025-01-11 14:52:45', NULL),
(25, 'Arif bin Halim', '04-6345678', 29, 'Male', 'No significant dental issues', '2025-01-11 14:53:45', NULL),
(26, 'Sarah binti Ahmad', '04-6456789', 37, 'Female', 'No significant dental issues', '2025-01-11 14:54:45', NULL),
(27, 'Zaid bin Nordin', '04-6567890', 34, 'Male', 'No significant dental issues', '2025-01-11 14:55:45', NULL),
(28, 'Amira binti Halim', '04-6678901', 25, 'Female', 'No significant dental issues', '2025-01-11 14:56:45', NULL),
(29, 'Imran bin Idris', '04-6789012', 31, 'Male', 'No significant dental issues', '2025-01-11 14:57:45', NULL),
(30, 'Nadia binti Kamarul', '04-6890123', 28, 'Female', 'No significant dental issues', '2025-01-11 14:58:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `time_slots` (
  `slot_id` int(11) NOT NULL,
  `dentist_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` enum('Available','Booked') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('dentist','patient','admin') NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `phone_number` varchar(15) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `user_type`, `created_at`, `updated_at`, `phone_number`, `gender`, `age`, `profile_image`) VALUES
(1, 'Dr. Muhamad Iqbal bin Rosali', 'muhamadiqbal@usm.my', 'password123', 'dentist', '2024-12-24 07:50:58', '2025-01-19 17:12:34', '04-6534933', 'Male', 25, NULL),
(2, 'Dr. Aishah binti Azman ', 'aishahazman@usm.my', 'password123', 'dentist', '2024-12-24 07:50:58', '2025-01-19 17:20:13', '04-6534931', 'Female', 37, 'uploads/profiles/aishah.jpg'),
(3, 'Dr. Fadhli bin Rusli', 'fadhlibinrusli@usm.my', 'password123', 'dentist', '2024-12-24 07:50:58', '2025-01-19 17:17:43', '04-6534934', 'Male', 37, NULL),
(4, 'Dr. Nilufar Riazi binti Mehdi ', 'nilufarriazi@usm.my', 'password123', 'dentist', '2024-12-24 07:50:58', '2025-01-19 17:17:43', '04-6534932', 'Male', 45, NULL),
(5, 'Ropiah binti Yaakop', 'ropidayaakop@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2025-01-19 17:17:43', '04-6534928', 'Female', 52, NULL),
(6, 'Fairul Azwan bin Abdul Aziz ', 'fairulazwan@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2025-01-19 17:17:43', '04-6534928', 'Male', 50, NULL),
(7, 'Asdayanti binti Mat Amim ', 'asdayantimatamim@usm.my', 'asdayanti9@', 'dentist', '2024-12-24 07:51:00', '2025-01-19 17:17:43', '04-6534928', 'Female', 35, NULL),
(8, 'Norhayati binti Saud ', 'norhayatisaud@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2025-01-19 17:17:43', '04-6534928', 'Female', 39, NULL),
(9, 'Mohammad Zuhairie bin Ahmad Ramli ', 'zuhairieramli@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2025-01-19 17:17:43', '04-6534928', 'Male', 39, NULL),
(10, 'Muhammad Hafiz bin Ramli ', 'hafizramli@usm.my', 'password123', 'dentist', '2024-12-24 07:51:00', '2025-01-19 17:17:43', '04-6534928', 'Male', 39, NULL),
(15, 'Admin', 'admin@ps.com', '123', 'admin', '2024-08-23 23:50:58', '2025-01-22 12:47:21', NULL, NULL, NULL, NULL),
(16, 'test patient ', 'testpatient@usm.my', '123', 'patient', '2024-12-26 18:23:46', '2025-01-20 06:29:36', '0125241556', 'Male', 25, 'uploads/profiles/overallmodule.drawio (3).png'),
(18, 'Nur Rabiatul', 'nrabiatul@usm.my', '123', 'patient', '2025-01-11 22:47:45', '2025-01-22 12:25:42', '014-6531982', NULL, NULL, NULL),
(22, 'Dr. Izham bin Mokhtar', 'izham@usm.my', 'password123', 'dentist', '2024-12-24 00:53:00', '2025-01-19 23:19:43', '04-6534010', 'Male', 45, NULL),
(23, 'Sophia Lim', 'sophialim@gmail.com', 'password123', 'patient', '2025-01-11 14:51:45', '2025-01-11 14:51:45', '04-6123456', 'Female', 26, NULL),
(24, 'Farid bin Abdul Rahim', 'faridrahim@yahoo.com', 'password123', 'patient', '2025-01-11 14:52:45', '2025-01-11 14:52:45', '04-6234567', 'Male', 41, NULL),
(25, 'Arif bin Halim', 'arifhalim@gmail.com', 'password123', 'patient', '2025-01-11 14:53:45', '2025-01-11 14:53:45', '04-6345678', 'Male', 29, NULL),
(26, 'Sarah binti Ahmad', 'sarahahmad@yahoo.com', 'password123', 'patient', '2025-01-11 14:54:45', '2025-01-11 14:54:45', '04-6456789', 'Female', 37, NULL),
(27, 'Zaid bin Nordin', 'zaidnordin@gmail.com', 'password123', 'patient', '2025-01-11 14:55:45', '2025-01-11 14:55:45', '04-6567890', 'Male', 34, NULL),
(28, 'Amira binti Halim', 'amirahalim@usm.my', 'password123', 'patient', '2025-01-11 14:56:45', '2025-01-11 14:56:45', '04-6678901', 'Female', 25, NULL),
(29, 'Imran bin Idris', 'imranidris@gmail.com', 'password123', 'patient', '2025-01-11 14:57:45', '2025-01-11 14:57:45', '04-6789012', 'Male', 31, NULL),
(30, 'Nadia binti Kamarul', 'nadiakamarul@yahoo.com', 'password123', 'patient', '2025-01-11 14:58:45', '2025-01-11 14:58:45', '04-6890123', 'Female', 28, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `dentist_id` (`dentist_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `dentists`
--
ALTER TABLE `dentists`
  ADD PRIMARY KEY (`dentist_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`faqs_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `time_slots`
--
ALTER TABLE `time_slots`
  ADD PRIMARY KEY (`slot_id`),
  ADD UNIQUE KEY `dentist_id` (`dentist_id`,`date`,`start_time`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `dentists`
--
ALTER TABLE `dentists`
  MODIFY `dentist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `time_slots`
--
ALTER TABLE `time_slots`
  MODIFY `slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=404;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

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
-- Constraints for table `dentists`
--
ALTER TABLE `dentists`
  ADD CONSTRAINT `dentists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_dentists_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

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
