-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 15, 2026 at 11:30 AM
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
-- Database: `compsem26_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','event_admin') NOT NULL DEFAULT 'event_admin',
  `status` enum('active','pending','inactive') NOT NULL DEFAULT 'active',
  `event_access` varchar(100) DEFAULT 'all'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `role`, `status`, `event_access`) VALUES
(1, 'admin', '123', 'event_admin', 'active', 'all'),
(3, 'mukesh', '$2y$10$z1gAofVGQUu.31ErZqW6BuPUfOm4GraNJWrIma7IFO.7GJzUzNw/e', 'event_admin', 'active', 'all'),
(4, '123', '$2y$10$q02dof5maUTURLWYtK6zA.MXs6nn4raXy4iazMNVLgmEoXZ2LOkZ2', 'event_admin', 'active', '8');

-- --------------------------------------------------------

--
-- Table structure for table `coordinators`
--

CREATE TABLE `coordinators` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `type` enum('student','staff') NOT NULL,
  `name` varchar(100) NOT NULL,
  `dept` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `coordinators`
--

INSERT INTO `coordinators` (`id`, `event_id`, `type`, `name`, `dept`, `phone`, `photo`) VALUES
(5, 8, 'student', 'mani', 'cse', '3343434', 'assets/images/coordinators/std_8_0_17710891296990ace927a41.png');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `event_name` varchar(100) NOT NULL,
  `category` enum('technical','nontechnical') NOT NULL,
  `event_type` enum('group','individual') NOT NULL,
  `venue` varchar(100) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `description` text DEFAULT NULL,
  `reg_open` datetime DEFAULT NULL,
  `reg_close` datetime DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `category`, `event_type`, `venue`, `event_date`, `event_time`, `description`, `reg_open`, `reg_close`, `image_url`) VALUES
(1, 'Technical Connection', 'technical', 'group', 'Phoenix`99 Hall', '2025-03-03', NULL, 'Connect the technical terms.', NULL, NULL, NULL),
(2, 'Technical Quiz', 'technical', 'group', 'Phoenix`99 Hall', '2025-03-04', NULL, 'Test your technical knowledge.', NULL, NULL, NULL),
(3, 'Web Development', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-05', NULL, 'Create stunning web pages.', NULL, NULL, NULL),
(4, 'Poster Design', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-06', NULL, 'Design creative posters.', NULL, NULL, NULL),
(5, 'Aptitude', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-07', NULL, 'Crack the aptitude test.', NULL, NULL, NULL),
(6, 'Coding Challenge', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-10', NULL, 'Solve coding problems.', NULL, NULL, NULL),
(7, 'Paper Presentation', 'technical', 'individual', 'Phoenix`99 Hall', '2025-03-11', NULL, 'Present your research paper.', NULL, NULL, NULL),
(8, 'Chess', 'technical', 'individual', 'Phoenix`99 Hall', '2026-03-12', NULL, 'Mind game challenge.', '2026-02-15 08:24:00', '2026-12-12 12:12:00', NULL),
(9, 'Essay Writing', 'nontechnical', 'individual', 'Main Block', '2025-03-03', NULL, 'Write an essay on topic.', NULL, NULL, NULL),
(10, 'Speech Competition', 'nontechnical', 'individual', 'Main Block', '2025-03-04', NULL, 'Speak your mind.', NULL, NULL, NULL),
(11, 'Drawing', 'nontechnical', 'individual', 'Main Block', '2025-03-05', NULL, 'Draw your imagination.', NULL, NULL, NULL),
(12, 'Photography', 'nontechnical', 'individual', 'Main Block', '2025-03-06', NULL, 'Capture the moment.', NULL, NULL, NULL),
(13, 'Meme Creation', 'nontechnical', 'individual', 'Main Block', '2025-03-07', NULL, 'Create funny memes.', NULL, NULL, NULL),
(14, 'Debate', 'nontechnical', 'individual', 'Main Block', '2025-03-10', NULL, 'Debate on current issues.', NULL, NULL, NULL),
(15, 'Cook Without Fire', 'nontechnical', 'group', 'Main Block', '2025-03-11', NULL, 'Cook delicious food without fire.', NULL, NULL, NULL),
(16, 'Short Film', 'nontechnical', 'group', 'Main Block', '2025-03-12', NULL, 'Create a short film.', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `roll_no` varchar(50) DEFAULT NULL,
  `college` varchar(100) NOT NULL,
  `dept` varchar(100) NOT NULL,
  `batch` varchar(50) DEFAULT NULL,
  `year` varchar(20) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `team_members` text DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `event_id`, `name`, `roll_no`, `college`, `dept`, `batch`, `year`, `phone`, `email`, `team_members`, `registration_date`) VALUES
(1, 8, 'mani', '12133231212', 'Annamalai University', 'CSE', '2023-27', '3', '9794543545', 'mani1750@gmail.com', '', '2026-02-15 08:26:41');

-- --------------------------------------------------------

--
-- Table structure for table `staff_coordinators`
--

CREATE TABLE `staff_coordinators` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `dept` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_coordinators`
--

CREATE TABLE `student_coordinators` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `dept` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_coordinators`
--

INSERT INTO `student_coordinators` (`id`, `event_id`, `name`, `dept`, `phone`, `photo`) VALUES
(1, 8, 'mmm', 'cse', '23243', 'uploads/coordinators/student_new_1771071203_0.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `coordinators`
--
ALTER TABLE `coordinators`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `staff_coordinators`
--
ALTER TABLE `staff_coordinators`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `student_coordinators`
--
ALTER TABLE `student_coordinators`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `coordinators`
--
ALTER TABLE `coordinators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff_coordinators`
--
ALTER TABLE `staff_coordinators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_coordinators`
--
ALTER TABLE `student_coordinators`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `coordinators`
--
ALTER TABLE `coordinators`
  ADD CONSTRAINT `coordinators_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `staff_coordinators`
--
ALTER TABLE `staff_coordinators`
  ADD CONSTRAINT `staff_coordinators_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_coordinators`
--
ALTER TABLE `student_coordinators`
  ADD CONSTRAINT `student_coordinators_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
