-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: May 12, 2025 at 08:38 PM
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
-- Database: `school_hr`
--

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` enum('login','logout') NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `action`, `timestamp`, `ip_address`, `user_agent`) VALUES
(1, 21, 'login', '2025-05-12 09:59:33', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(2, 21, 'login', '2025-05-12 10:02:01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(3, 21, 'logout', '2025-05-12 10:02:10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(4, 28, 'login', '2025-05-12 10:03:13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(5, 21, 'login', '2025-05-12 10:18:19', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(6, 21, 'logout', '2025-05-12 10:18:22', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(7, 28, 'login', '2025-05-12 10:18:25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(8, 28, 'login', '2025-05-12 10:51:40', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(9, 21, 'login', '2025-05-12 12:49:46', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(10, 21, 'logout', '2025-05-12 12:49:57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(11, 28, 'login', '2025-05-12 12:50:13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(12, 21, 'login', '2025-05-12 12:54:15', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(13, 21, 'login', '2025-05-12 13:14:59', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(14, 21, 'logout', '2025-05-12 13:36:44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(15, 28, 'login', '2025-05-12 13:36:52', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(16, 28, 'login', '2025-05-12 18:02:46', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(20, 28, 'login', '2025-05-12 18:05:16', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(23, 28, 'login', '2025-05-12 18:22:46', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(26, 21, 'login', '2025-05-12 18:23:17', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(27, 21, 'logout', '2025-05-12 18:23:58', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0'),
(28, 28, 'login', '2025-05-12 18:24:09', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0');

-- --------------------------------------------------------

--
-- Table structure for table `qualifications`
--

CREATE TABLE `qualifications` (
  `id` int(11) NOT NULL,
  `staff_teacher_id` int(11) DEFAULT NULL,
  `degree` varchar(100) DEFAULT NULL,
  `certification` text DEFAULT NULL,
  `license` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qualifications`
--

INSERT INTO `qualifications` (`id`, `staff_teacher_id`, `degree`, `certification`, `license`) VALUES
(35, 16, 'Bachelor of Science in Information Technology (BSIT)', 'CompTIA Security+', 'Licensed Electronics Technician (LET)'),
(36, 18, 'Bachelor of Science in Computer Science (BSCS)', 'Cisco Certified Network Associate (CCNA)', 'Bar License / Attorney-at-Law1'),
(37, 17, 'Bachelor of Science in Software Engineering', 'Certified Public Accountant (CPA)', 'Registered Computer Engineer'),
(38, 24, 'Bachelor of Science in Computer Science (BSCS)', 'Certified Ethical Hacker (CEH)', 'DICT IT Professional Certification11'),
(39, 22, 'Bachelor of Science in Information Technology (BSIT)', 'Project Management Professional (PMP)', 'Registered Computer Engineer'),
(40, 25, 'Bachelor of Science in Computer Science (BSCS)', 'Oracle Certified Java Programmer', 'DICT IT Professional Certification'),
(43, 21, 'Master of Business Administration (MBA)', 'Project Management Professional (PMP)', 'Registered Nurse (RN) License'),
(44, 27, '111', '111', '111'),
(45, 21, 'Bachelor of Science in Computer Science (BSc CS)', 'Project Management Professional (PMP)', 'Registered Nurse (RN) License');

-- --------------------------------------------------------

--
-- Table structure for table `schedule`
--

CREATE TABLE `schedule` (
  `schedule_id` int(11) NOT NULL,
  `person_id` int(11) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `room` varchar(50) DEFAULT NULL,
  `time_slot` varchar(100) DEFAULT NULL,
  `day` varchar(25) NOT NULL,
  `staff_teacher_name` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedule`
--

INSERT INTO `schedule` (`schedule_id`, `person_id`, `subject`, `room`, `time_slot`, `day`, `staff_teacher_name`) VALUES
(41, 21, 'English', '201', '08:00 - 09:00', 'Monday', 'Carlos Rivera'),
(42, 24, 'Math', '201', '09:00 - 10:00', 'Monday', 'Elena Cruz'),
(43, 23, 'Filipino', '201', '14:00 - 15:00', 'Wednesday', 'Ricardo Bautista'),
(45, 16, 'History', '401', '15:00 - 16:00', 'Tuesday', 'Maria Santos'),
(46, 19, 'Rizal', '204', '15:00 - 16:00', 'Monday', 'Pedro Gomez'),
(47, 22, 'PE', '501', '14:00 - 15:00', 'Monday', 'Grace Lim'),
(48, 20, 'TLE', '203', '13:00 - 14:00', 'Tuesday', 'Luisa Mendoza'),
(50, 17, '111', '123', '16:00 - 17:00', 'Wednesday', 'Jose Dela Cruz'),
(54, 27, '123', '123', '10:00 - 11:00', 'Monday', 'jerffrey arbolante1'),
(55, 19, '321', '213', '13:00 - 14:00', 'Monday', 'Pedro Gomez'),
(56, 21, 'Math', '205', '13:00 - 14:00', 'Tuesday', 'Carlos Rivera');

-- --------------------------------------------------------

--
-- Table structure for table `staff_teacher`
--

CREATE TABLE `staff_teacher` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('staff','teacher','admin') DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `password` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_teacher`
--

INSERT INTO `staff_teacher` (`id`, `name`, `contact`, `email`, `role`, `department`, `skills`, `experience`, `password`) VALUES
(16, 'Maria Santos', '09171234567', 'maria.santos@example.com', 'teacher', 'Mathematics', 'Algebra, Calculus', '10 years teaching experience', ''),
(17, 'Jose Dela Cruz', '09181234567', 'jose.cruz@example.com', 'teacher', 'Science', 'Biology, Chemistry', '8 years in high school education', ''),
(18, 'Ana Reyes', '09192223333', 'ana.reyes@example.com', 'teacher', 'English', 'Grammar, Literature', '7 years of teaching literature', ''),
(19, 'Pedro Gomez', '09203334444', 'pedro.gomez@example.com', 'teacher', 'Physical Education', 'Fitness, Team Sports', '5 years coaching experience', ''),
(20, 'Luisa Mendoza', '09214445555', 'luisa.mendoza@example.com', 'teacher', 'History', 'Philippine History, World History', '6 years teaching high school history', ''),
(21, 'Carlos Rivera', '09225556666', 'carlos.rivera@example.com', 'staff', 'Administration', 'Data Entry, Filing', '3 years administrative assistant', 'carlos'),
(22, 'Grace Lim', '09236667777', 'grace.lim@example.com', 'staff', 'IT Support', 'Troubleshooting, Network Maintenance', '5 years IT experience', ''),
(23, 'Ricardo Bautista', '09247778888', 'ricardo.bautista@example.com', 'staff', 'Finance', 'Bookkeeping, Budgeting', '6 years finance staff', ''),
(24, 'Elena Cruz', '09258889999', 'elena.cruz@example.com', 'staff', 'HR', 'Recruitment, Employee Relations', '4 years HR experience', ''),
(25, 'Marco David', '09269990000', 'marco.david@example.com', 'staff', 'Maintenance', 'Electrical, Plumbing', '7 years facility maintenance', ''),
(26, 'Jericho1', '095454545454', 'jericho@gmail.com', 'staff', '123', '123', '123', ''),
(27, 'jerffrey arbolante1', '123', 'jeffrey@gmail.com', 'teacher', '123', '123', '123', '123'),
(28, 'Admin', '095151648464', 'admin@gmail.com', 'admin', 'Administration', NULL, NULL, 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `INT` (`user_id`);

--
-- Indexes for table `qualifications`
--
ALTER TABLE `qualifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `qualifications_ibfk_1` (`staff_teacher_id`);

--
-- Indexes for table `schedule`
--
ALTER TABLE `schedule`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `schedule_ibfk_1` (`person_id`);

--
-- Indexes for table `staff_teacher`
--
ALTER TABLE `staff_teacher`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `qualifications`
--
ALTER TABLE `qualifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `schedule`
--
ALTER TABLE `schedule`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `staff_teacher`
--
ALTER TABLE `staff_teacher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `INT` FOREIGN KEY (`user_id`) REFERENCES `staff_teacher` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `qualifications`
--
ALTER TABLE `qualifications`
  ADD CONSTRAINT `qualifications_ibfk_1` FOREIGN KEY (`staff_teacher_id`) REFERENCES `staff_teacher` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `schedule`
--
ALTER TABLE `schedule`
  ADD CONSTRAINT `schedule_ibfk_1` FOREIGN KEY (`person_id`) REFERENCES `staff_teacher` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
