-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 04, 2025 at 02:00 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ch`
--

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `department` enum('Police','WAPDA','Municipal') NOT NULL,
  `complaint_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `area` varchar(100) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `date_submitted` datetime DEFAULT current_timestamp(),
  `latitude` double DEFAULT NULL,
  `longitude` double DEFAULT NULL,
  `department_admin_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `user_id`, `department`, `complaint_type`, `description`, `area`, `status`, `date_submitted`, `latitude`, `longitude`, `department_admin_id`) VALUES
(45, 10, 'Police', 'Theft', 'Robbers were found near Mango Park yesterday.\r\nThey were 3 or 4 in number and all were wearing black mask.\r\nThey tried to snatch the mobile phones and money from us but couldnt and so they ran away.', 'Chowk Shaheedan', 'resolved', '2025-05-27 09:52:11', 33.148327754178496, 73.7427217825533, 15),
(46, 10, 'Municipal', 'Road Damage', 'The road of Sector D-4 is too damaged and the bumps on it has made driving impossible. Please take action!', 'Sector D4', 'resolved', '2025-05-27 09:53:35', 33.14399412264676, 73.7295577116025, 24),
(47, 10, 'WAPDA', 'Salinity or Water Logging', 'Poor services are done by the gov workers here and the rain water gets stucked here for days everytime. It is hazardzious for the public but no one is paying heed to it.', 'Mian Muhammad Road', 'resolved', '2025-05-27 09:55:10', 33.14738232598584, 73.77088939536823, 3),
(48, 10, 'Municipal', 'Garbage Collection', 'Its been a couple of weeks that no one came here to collect the garbadge from garbadge turnk and the rush is been lying there for past many days. We need urgent action right now.', 'Sector F1', 'resolved', '2025-05-27 10:40:42', 33.152229725962606, 73.74010857461546, 24),
(49, 59, 'WAPDA', 'Water Supply Issue', 'Water tankers are empty for 2 days and no wagon came to serve us. We all are facing severe water supply issues.', 'Rashidabad', 'resolved', '2025-05-27 11:40:47', 33.14693030093225, 73.75644249145067, 3),
(50, 10, 'Police', 'Drugs', 'Drugs are being sold here by a crew of members who stay here and there near chowk. Alot of shop keepers are also involved in this act.', 'Chowk Shaheedan', 'resolved', '2025-05-27 20:48:18', 33.14229539212992, 73.74762170573878, 15),
(51, 62, 'WAPDA', 'Salinity or Water Logging', 'Too much water logging out there in the streets. We are tired if it.', 'Sector D4', 'resolved', '2025-05-27 21:14:31', 33.143110176505985, 73.72972390275683, 3),
(52, 63, 'Police', 'Assault', 'An old woman is being assulted here in house#4. Her family members are mostly out of country and she stays alone there.', 'Chowk Shaheedan', 'resolved', '2025-05-28 19:08:21', 33.13091565670631, 73.7514083538628, 15),
(53, 63, 'Municipal', 'Sewerage Overflow', 'The sewerage system here is not working for past 5 days.', 'Mian Muhammad Road', 'in_progress', '2025-05-28 19:09:26', 33.147161099816714, 73.75617448150184, 24),
(54, 63, 'WAPDA', 'Faulty Transformer', 'The transformer got heated up last night due to severe hot and it turned out to blast. No electricity now.', 'Sector D4', 'in_progress', '2025-05-28 19:11:04', 33.14684757769799, 73.74411526994598, 3),
(55, 63, 'WAPDA', 'Electricity Outage', 'The shops near chowk are facing severe cut down  of power for last week. The load shedding is at its peak.', 'Chowk Shaheedan', 'in_progress', '2025-05-28 19:12:16', 33.14884775913415, 73.74854733083578, 3),
(56, 63, 'Police', 'Other', 'There are alot of people that do not give electricity bills and have straight wires to the gov wires of power.', 'Sector F1', 'Pending', '2025-05-28 19:13:46', 33.148703330512184, 73.75816710022161, 15),
(57, 59, 'Police', 'Harassment', 'In EFA School, the female students under grade 9 and 10th are harrassed by the male teachers.', 'Mian Muhammad Road', 'in_progress', '2025-05-28 19:16:10', 33.14691450948032, 73.75070487865604, 15),
(58, 59, 'Municipal', 'Other', 'This area is suffering from bad health due to excess of insects. We need urgent assistance in the form of vaccines.', 'Mian Muhammad Road', 'pending', '2025-05-28 19:17:11', 33.14444856799725, 73.7578574362236, 24),
(59, 59, 'WAPDA', 'Low Voltage', 'all the houses in this street are facing power outage due to low voltage applied to this area.', 'Rashidabad', 'Pending', '2025-05-28 19:17:54', 33.13858639462952, 73.74688793779761, 3),
(60, 62, 'Police', 'Vandalism', 'Vandalism cases are been recorded here several times. Visit this area asap.', 'Sector D4', 'pending', '2025-05-28 19:19:45', 33.140964426827914, 73.73717308171862, 15),
(61, 62, 'Municipal', 'Sewerage Overflow', 'Outside my house, the seweage is lying in troops. Bad smell has made life uneasy. Visit us asap.', 'Sector F1', 'pending', '2025-05-28 19:20:47', 33.127635341404364, 73.73919178573348, 24),
(62, 62, 'WAPDA', 'Other', 'No power and supply out here.', 'Chowk Shaheedan', 'pending', '2025-05-28 19:21:42', 33.148425040545796, 73.73563065334608, 3),
(74, 123, 'Municipal', 'Garbage Collection', 'too much garbadge', 'Sector F1', 'in_progress', '2025-06-16 12:28:56', 33.149245112749966, 73.74509979831817, 24),
(76, 10, 'Police', 'Vandalism', 'destroyed\r\n', 'Ban Hurma', 'in_progress', '2025-06-25 09:56:02', 33.12281929233964, 73.73375584228559, 15);

-- --------------------------------------------------------

--
-- Table structure for table `complaint_reports`
--

CREATE TABLE `complaint_reports` (
  `id` int(11) NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `sender_role` enum('user','mediator') NOT NULL,
  `sender_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime DEFAULT current_timestamp(),
  `is_read` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint_reports`
--

INSERT INTO `complaint_reports` (`id`, `complaint_id`, `sender_role`, `sender_id`, `message`, `sent_at`, `is_read`) VALUES
(19, 76, 'user', 10, 'its pending still', '2025-06-25 12:17:11', 1),
(20, 76, 'mediator', 15, 'in 2 days', '2025-06-25 12:17:52', 1),
(21, 76, 'user', 10, 'ok', '2025-06-25 12:17:59', 1),
(26, 48, 'user', 10, 'still penfing', '2025-06-25 12:57:22', 1),
(27, 48, 'mediator', 24, 'in 5 days', '2025-06-25 12:57:47', 1),
(28, 46, 'user', 10, 'not yet', '2025-06-25 13:00:02', 1),
(29, 46, 'mediator', 24, 'done', '2025-06-25 13:00:13', 1),
(30, 47, 'user', 10, 'not yet', '2025-06-25 13:06:27', 0),
(31, 48, 'user', 10, 'whyy', '2025-06-25 18:32:30', 1),
(32, 48, 'user', 10, 'he', '2025-06-25 18:39:56', 1),
(33, 46, 'user', 10, 'again', '2025-06-25 18:48:41', 1),
(34, 48, 'user', 10, 'ok', '2025-06-25 19:06:33', 1),
(35, 76, 'user', 10, 'still pending', '2025-06-25 19:28:38', 1),
(36, 76, 'user', 10, 'why', '2025-06-25 19:29:44', 1),
(37, 76, 'mediator', 15, 'wait', '2025-06-25 19:30:08', 1),
(38, 48, 'user', 10, 'wh', '2025-06-25 19:30:50', 1),
(39, 48, 'mediator', 24, 'sorry', '2025-06-25 19:31:12', 1),
(40, 48, 'user', 10, 'ok', '2025-06-25 19:31:32', 1),
(41, 76, 'user', 10, 'ok', '2025-06-25 19:32:09', 1),
(42, 50, 'user', 10, 'myc', '2025-06-25 19:34:24', 1),
(43, 50, 'user', 10, 'myc', '2025-06-25 19:36:21', 1),
(44, 47, 'mediator', 3, '2 days', '2025-06-25 19:43:07', 1),
(45, 47, 'user', 10, 'ok', '2025-06-25 19:43:26', 0),
(46, 76, 'user', 10, 'Done\r\n', '2025-06-27 09:48:29', 1),
(47, 76, 'mediator', 15, 'Ok', '2025-06-27 09:49:54', 1),
(48, 76, 'mediator', 15, 'ok', '2025-06-29 12:41:32', 1),
(49, 76, 'user', 10, 'kdklv', '2025-06-29 16:19:40', 1),
(50, 76, 'user', 10, 'still nit resolved', '2025-06-30 11:23:04', 1);

-- --------------------------------------------------------

--
-- Table structure for table `department_admins`
--

CREATE TABLE `department_admins` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department` enum('Police','Sanitation','Municipal','WAPDA') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_admins`
--

INSERT INTO `department_admins` (`id`, `full_name`, `email`, `password`, `department`, `status`, `created_at`, `last_login`) VALUES
(3, 'Waseem Aslam', 'wapda@complainthub.com', '$2y$10$fSklzOYGz5zjA9UD/4IHmOwRqq945Q497lSfRyHEqhSmEWqdx4bb6', 'WAPDA', 'inactive', '2025-05-02 11:49:03', '2025-06-25 19:42:30'),
(15, 'Pasha Meer', 'police@complainthub.com', '$2y$10$CsaJKbJBkaealCKw4w404eeCY725ZMi/3Z.DW1fXLonFQDabJHhvy', 'Police', 'active', '2025-05-15 15:31:20', '2025-07-04 15:44:57'),
(24, 'Muhammad Ali', 'municipal@complainthub.com', '$2y$10$saNAiO3IRtqbcuRZauWw1OiOdztl29TUJwXSp6Idkjkx5EsIfxqaC', 'Municipal', 'inactive', '2025-05-31 12:03:06', '2025-06-29 12:42:54');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `message`, `submitted_at`, `user_id`) VALUES
(11, 'good', '2025-05-26 14:14:29', 62),
(13, 'good', '2025-05-26 16:09:58', 63),
(14, 'good job', '2025-05-27 04:52:47', 10),
(15, 'I found this platform really proficient.', '2025-05-28 14:14:13', 63),
(16, 'I would star it 5. Really helpful.', '2025-05-28 14:18:19', 59),
(17, 'Best platform for addressing issues.', '2025-05-28 14:21:59', 62);

-- --------------------------------------------------------

--
-- Table structure for table `master_admin`
--

CREATE TABLE `master_admin` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_admin`
--

INSERT INTO `master_admin` (`id`, `full_name`, `email`, `password`, `created_at`) VALUES
(3, 'Bilal Yasar', 'master@complainthub.com', '$2y$10$H9i6DFg18fiXBui4s7UN6uRmDReOZeQZdDSvzOoS4gueXL/ir.fGW', '2025-05-01 15:26:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `cnic` varchar(13) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `username` varchar(100) NOT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `verification_code` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone_number`, `cnic`, `created_at`, `username`, `is_verified`, `verification_code`) VALUES
(10, 'Sadia Naveed', 'sadiyajarral@gmail.com', '$2y$10$baLbaVgFtxn0fMARehvVUuVBEtDyRb1pYfswxY7nLqcDXwhZ0lxgW', '03169190897', '34101-2707590', '2025-05-01 10:27:22', 'sadiyajarral', 1, '0'),
(59, 'Arooj Asghar', 'arooj88991@gmail.com', '$2y$10$cs6cknYVo74zs7eUESHKMeseJa2NTVE5DboHgqqEPn9Wd/kD4FSl.', '03237564857', '81202-1620770', '2025-05-27 05:23:06', 'aroojasghar', 1, '0'),
(62, 'Hina Naveed', 'sadianaveed0609@gmail.com', '$2y$10$9o9i1jC8x0/fCRWKj.Zev.VGqkg/oDD1rXs7YrI7ft8TY4yFXskYS', '03126465005', '34101-2907590', '2025-05-27 05:31:35', 'hinamirza', 1, '0'),
(63, 'Ayesha Zafar', 'ayeshaazafar204@gmail.com', '$2y$10$2gQNFafASoJL0bNfjH5cf.MpktKFE3vMWQ.umhMfYHMrS4CR2DBxu', '03557658575', '84219-4799435', '2025-05-27 05:49:05', 'ayeshazafar', 1, '0'),
(123, 'Sadia Nadeem', 'sadianaveed1023@gmail.com', '$2y$10$/dG54BiD3.JL2S9VYFNokeTNIFa8RVjswVzNaoygYPxqkLs7j7mbO', '03677865577', '77777-7777777', '2025-06-16 07:27:03', 'sadia', 1, '0');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_id` (`user_id`),
  ADD KEY `fk_department_admin` (`department_admin_id`);

--
-- Indexes for table `complaint_reports`
--
ALTER TABLE `complaint_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_id` (`complaint_id`);

--
-- Indexes for table `department_admins`
--
ALTER TABLE `department_admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_feedback_user` (`user_id`);

--
-- Indexes for table `master_admin`
--
ALTER TABLE `master_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `cnic` (`cnic`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `username_2` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `complaint_reports`
--
ALTER TABLE `complaint_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `department_admins`
--
ALTER TABLE `department_admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `master_admin`
--
ALTER TABLE `master_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_department_admin` FOREIGN KEY (`department_admin_id`) REFERENCES `department_admins` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_reports`
--
ALTER TABLE `complaint_reports`
  ADD CONSTRAINT `complaint_reports_ibfk_1` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
