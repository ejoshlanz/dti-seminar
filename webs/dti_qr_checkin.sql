-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Mar 18, 2026 at 02:58 PM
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
-- Database: `dti_qr_checkin`
--
CREATE DATABASE IF NOT EXISTS `dti_qr_checkin` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `dti_qr_checkin`;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `qr_code_data` varchar(255) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `time_in` datetime DEFAULT NULL,
  `title` varchar(20) DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) NOT NULL,
  `suffix` varchar(20) DEFAULT NULL,
  `sex` enum('M','F') NOT NULL,
  `age` int(11) DEFAULT NULL,
  `employer_type` enum('Private','Government','Self-Employed','Unemployed','Student') DEFAULT NULL,
  `employment_status` enum('Gov''t Employee','Private Employee','Self-Employed','None') DEFAULT NULL,
  `company_office` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `device_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `qr_code_data`, `event_id`, `time_in`, `title`, `first_name`, `middle_name`, `last_name`, `suffix`, `sex`, `age`, `employer_type`, `employment_status`, `company_office`, `address`, `email`, `created_at`, `device_id`) VALUES
(1, 'CCMS-2026', 1, '0000-00-00 00:00:00', 'Mr.', 'user1', '', 'info', '', 'M', 25, 'Student', 'Self-Employed', 'OfficeHouse', '1Street', 'user1@gmail.com', '2026-03-18 12:18:03', 'device_3rlokwrha_1773835830241'),
(2, 'CCMS-2026', 1, '0000-00-00 00:00:00', 'Mr.', 'Anonymous', 'Ok', 'Desic', '', 'M', 30, 'Unemployed', 'Private Employee', 'Okajdjddj', 'Sidhdhdhddhh', 'nicolevedad143@gmail.com', '2026-03-18 12:19:24', 'device_z4xermmou_1773835413907'),
(3, 'CCMS-2026', 1, '0000-00-00 00:00:00', 'Mr.', 'Harry ', '', 'Potter', 'Jr.', 'M', 30, 'Government', 'Gov\'t Employee', 'CCMS', 'ORIGATO', 'gracerayven@gmail.com', '2026-03-18 12:23:37', 'device_1773836560946_qqnb7tgje'),
(4, 'present', 1, '0000-00-00 00:00:00', 'Mr.', 'Jake', 'Sakrus', 'Ang', '', 'M', 34, 'Unemployed', 'Self-Employed', 'Taran', 'jake@example.com', 'abc@example.com', '2026-03-18 13:05:16', 'device_1773839030312_mxzmzxl3l');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_classification`
--

CREATE TABLE `attendance_classification` (
  `attendance_id` int(11) NOT NULL,
  `classification_id` int(11) NOT NULL,
  `other_specify` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `attendance_summary`
-- (See below for the actual view)
--
CREATE TABLE `attendance_summary` (
`id` int(11)
,`event_name` varchar(255)
,`time_in` datetime
,`full_name` varchar(344)
,`sex` enum('M','F')
,`age` int(11)
,`employer_type` enum('Private','Government','Self-Employed','Unemployed','Student')
,`employment_status` enum('Gov''t Employee','Private Employee','Self-Employed','None')
,`company_office` varchar(255)
,`address` text
,`email` varchar(100)
,`classifications` mediumtext
);

-- --------------------------------------------------------

--
-- Table structure for table `client_surveys`
--

CREATE TABLE `client_surveys` (
  `id` int(11) NOT NULL,
  `qr_code_data` varchar(255) DEFAULT NULL,
  `attendance_id` int(11) DEFAULT NULL,
  `training_title` varchar(255) DEFAULT NULL,
  `evaluation_date` date DEFAULT NULL,
  `participant_name` varchar(255) DEFAULT NULL,
  `speaker1_name` varchar(255) DEFAULT NULL,
  `speaker1_q1` int(11) DEFAULT NULL,
  `speaker1_q2` int(11) DEFAULT NULL,
  `speaker1_q3` int(11) DEFAULT NULL,
  `speaker1_q4` int(11) DEFAULT NULL,
  `speaker1_q5` int(11) DEFAULT NULL,
  `speaker1_q6` int(11) DEFAULT NULL,
  `speaker1_q7` int(11) DEFAULT NULL,
  `speaker2_name` varchar(255) DEFAULT NULL,
  `speaker2_q1` int(11) DEFAULT NULL,
  `speaker2_q2` int(11) DEFAULT NULL,
  `speaker2_q3` int(11) DEFAULT NULL,
  `speaker2_q4` int(11) DEFAULT NULL,
  `speaker2_q5` int(11) DEFAULT NULL,
  `quality_q1` int(11) DEFAULT NULL,
  `quality_q2` int(11) DEFAULT NULL,
  `quality_q3` int(11) DEFAULT NULL,
  `quality_q4` int(11) DEFAULT NULL,
  `timeliness` int(11) DEFAULT NULL,
  `timeliness_q1` int(11) DEFAULT NULL,
  `timeliness_q2` int(11) DEFAULT NULL,
  `activities` int(11) DEFAULT NULL,
  `achievement` int(11) DEFAULT NULL,
  `capability` int(11) DEFAULT NULL,
  `overall_quality` int(11) DEFAULT NULL,
  `interesting_thing` text DEFAULT NULL,
  `improvement_suggestion` text DEFAULT NULL,
  `additional_comments` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `device_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` int(11) NOT NULL,
  `qr_code_data` varchar(255) DEFAULT NULL,
  `event_name` varchar(255) DEFAULT NULL,
  `attendee_name` varchar(255) DEFAULT NULL,
  `attendance_id` int(11) DEFAULT NULL,
  `overall_rating` int(11) DEFAULT NULL,
  `content_rating` int(11) DEFAULT NULL,
  `speaker_rating` int(11) DEFAULT NULL,
  `venue_rating` int(11) DEFAULT NULL,
  `organization_rating` int(11) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `event_date`, `venue`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Emerging Technologies in Artificial Intelligence for Creative Industries', '2025-09-16', 'CCMS Lab 1, CNSC, Daet Camarines Norte', 'AI for Creative Industry Seminars', '2026-03-18 10:29:19', '2026-03-18 13:35:52');

-- --------------------------------------------------------

--
-- Table structure for table `participant_sessions`
--

CREATE TABLE `participant_sessions` (
  `id` int(11) NOT NULL,
  `qr_code_data` varchar(255) DEFAULT NULL,
  `device_id` varchar(255) DEFAULT NULL,
  `session_token` varchar(255) DEFAULT NULL,
  `attendance_completed` tinyint(1) DEFAULT 0,
  `evaluation_completed` tinyint(1) DEFAULT 0,
  `attendance_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `participant_sessions`
--

INSERT INTO `participant_sessions` (`id`, `qr_code_data`, `device_id`, `session_token`, `attendance_completed`, `evaluation_completed`, `attendance_id`, `created_at`) VALUES
(1, 'CCMS-2026', 'device_3rlokwrha_1773835830241', NULL, 1, 0, 1, '2026-03-18 12:18:03'),
(2, 'CCMS-2026', 'device_z4xermmou_1773835413907', NULL, 1, 0, 2, '2026-03-18 12:19:24'),
(3, 'CCMS-2026', 'device_1773836560946_qqnb7tgje', NULL, 1, 0, 3, '2026-03-18 12:23:37'),
(4, 'present', 'device_1773839030312_mxzmzxl3l', NULL, 1, 0, 4, '2026-03-18 13:05:16');

-- --------------------------------------------------------

--
-- Table structure for table `social_classifications`
--

CREATE TABLE `social_classifications` (
  `id` int(11) NOT NULL,
  `classification_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `social_classifications`
--

INSERT INTO `social_classifications` (`id`, `classification_name`) VALUES
(4, '4PS'),
(2, 'Abled'),
(7, 'Indigenous Person (IP)'),
(1, 'None'),
(8, 'OFW'),
(9, 'Others'),
(3, 'PWD'),
(6, 'Senior Citizen'),
(5, 'Youth');

-- --------------------------------------------------------

--
-- Structure for view `attendance_summary`
--
DROP TABLE IF EXISTS `attendance_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `attendance_summary`  AS SELECT `a`.`id` AS `id`, `e`.`event_name` AS `event_name`, `a`.`time_in` AS `time_in`, concat_ws(' ',`a`.`title`,`a`.`first_name`,`a`.`middle_name`,`a`.`last_name`,`a`.`suffix`) AS `full_name`, `a`.`sex` AS `sex`, `a`.`age` AS `age`, `a`.`employer_type` AS `employer_type`, `a`.`employment_status` AS `employment_status`, `a`.`company_office` AS `company_office`, `a`.`address` AS `address`, `a`.`email` AS `email`, group_concat(`sc`.`classification_name` separator ', ') AS `classifications` FROM (((`attendance` `a` left join `events` `e` on(`a`.`event_id` = `e`.`id`)) left join `attendance_classification` `ac` on(`a`.`id` = `ac`.`attendance_id`)) left join `social_classifications` `sc` on(`ac`.`classification_id` = `sc`.`id`)) GROUP BY `a`.`id` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attendance_event` (`event_id`),
  ADD KEY `idx_attendance_time` (`time_in`),
  ADD KEY `idx_attendance_email` (`email`);

--
-- Indexes for table `attendance_classification`
--
ALTER TABLE `attendance_classification`
  ADD PRIMARY KEY (`attendance_id`,`classification_id`),
  ADD KEY `classification_id` (`classification_id`);

--
-- Indexes for table `client_surveys`
--
ALTER TABLE `client_surveys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_id` (`attendance_id`);

--
-- Indexes for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_id` (`attendance_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `participant_sessions`
--
ALTER TABLE `participant_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_participant` (`qr_code_data`,`device_id`);

--
-- Indexes for table `social_classifications`
--
ALTER TABLE `social_classifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `classification_name` (`classification_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `client_surveys`
--
ALTER TABLE `client_surveys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `participant_sessions`
--
ALTER TABLE `participant_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `social_classifications`
--
ALTER TABLE `social_classifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

--
-- Constraints for table `attendance_classification`
--
ALTER TABLE `attendance_classification`
  ADD CONSTRAINT `attendance_classification_ibfk_1` FOREIGN KEY (`attendance_id`) REFERENCES `attendance` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_classification_ibfk_2` FOREIGN KEY (`classification_id`) REFERENCES `social_classifications` (`id`);

--
-- Constraints for table `client_surveys`
--
ALTER TABLE `client_surveys`
  ADD CONSTRAINT `client_surveys_ibfk_1` FOREIGN KEY (`attendance_id`) REFERENCES `attendance` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `evaluations_ibfk_1` FOREIGN KEY (`attendance_id`) REFERENCES `attendance` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
