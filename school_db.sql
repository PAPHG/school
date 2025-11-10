-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 10, 2025 at 01:57 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `teacher_id` int NOT NULL,
  `class_id` int NOT NULL,
  `date` date NOT NULL,
  `status` enum('present','absent','late','excused') NOT NULL,
  `remarks` varchar(120) NOT NULL,
  `recorded_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_attendance_student` (`student_id`),
  KEY `fk_attendance_teacher` (`teacher_id`),
  KEY `fk_attendance_class` (`class_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `teacher_id`, `class_id`, `date`, `status`, `remarks`, `recorded_at`) VALUES
(1, 2024007312, 12, 2, '2025-10-09', 'present', '5', '2025-10-09 03:37:19'),
(2, 2, 77, 1, '2025-10-09', 'absent', 'punishment', '2025-10-09 05:33:22'),
(3, 2, 2, 2, '2025-10-10', 'present', 'good', '2025-10-10 00:33:39'),
(4, 2, 7, 1, '2025-10-23', 'late', 'always', '2025-10-11 04:54:53');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
CREATE TABLE IF NOT EXISTS `classes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `year` varchar(120) NOT NULL,
  `section` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `year`, `section`) VALUES
(1, 'pentagon', '3', 'morning'),
(2, 'computer science', '2', 'evening'),
(3, 'jumbaa', '2', 'weekend');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE IF NOT EXISTS `enrollments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `class_id` int NOT NULL,
  `enrolled_on` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_enrollment_student` (`student_id`),
  KEY `fk_enrollment_class` (`class_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `class_id`, `enrolled_on`) VALUES
(1, 1222, 2023, '2025-10-09'),
(2, 79, 88, '2025-10-09');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

DROP TABLE IF EXISTS `grades`;
CREATE TABLE IF NOT EXISTS `grades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `term` varchar(50) NOT NULL,
  `year` year NOT NULL,
  `score` decimal(5,2) NOT NULL,
  `grade` varchar(5) NOT NULL,
  `recorded_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `coursework` decimal(5,2) NOT NULL DEFAULT '0.00',
  `test` decimal(5,2) NOT NULL DEFAULT '0.00',
  `final_exam` decimal(5,2) NOT NULL DEFAULT '0.00',
  `total` decimal(5,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `fk_grades_student` (`student_id`),
  KEY `fk_grades_subject` (`subject_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `student_id`, `subject_id`, `term`, `year`, `score`, `grade`, `recorded_at`, `coursework`, `test`, `final_exam`, `total`) VALUES
(9, 2, 2, '2', '2025', 61.00, 'B', '2025-10-11 04:33:49', 5.00, 16.00, 40.00, 61.00),
(2, 2, 23, '1', '2002', 38.00, 'F', '2025-10-09 05:29:30', 5.00, 8.00, 25.00, 38.00),
(3, 2, 1, '2', '2002', 56.00, 'C', '2025-10-10 00:36:00', 6.00, 20.00, 30.00, 56.00),
(4, 3, 22, '1', '2002', 45.00, 'D', '2025-10-10 01:54:07', 5.00, 10.00, 30.00, 45.00),
(5, 3, 2, '2', '2025', 66.00, 'B', '2025-10-10 03:38:36', 6.00, 15.00, 45.00, 66.00),
(11, 1, 1, '2', '2025', 80.00, 'A', '2025-10-11 07:54:19', 8.00, 17.00, 55.00, 80.00),
(7, 5, 1, '2', '2025', 77.00, 'A', '2025-10-10 06:18:00', 7.00, 15.00, 55.00, 77.00),
(10, 2, 2, '2', '2025', 59.00, 'C', '2025-10-11 07:36:12', 7.00, 13.00, 39.00, 59.00),
(12, 1, 2, '2', '2025', 63.00, 'B', '2025-10-12 22:23:15', 8.00, 15.00, 40.00, 63.00),
(13, 5, 1, '1', '2025', 79.00, 'A', '2025-10-12 22:54:38', 7.00, 17.00, 55.00, 79.00),
(14, 6, 6, '3', '2025', 66.00, 'B', '2025-10-12 23:28:07', 8.00, 14.00, 44.00, 66.00),
(15, 1, 1, '1', '2025', 64.00, 'B', '2025-11-10 16:54:02', 7.00, 12.00, 45.00, 64.00);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL,
  `sender_id` int NOT NULL,
  `receiver_id` int NOT NULL,
  `subject` varchar(150) NOT NULL,
  `body` text NOT NULL,
  `is_read` tinyint(1) NOT NULL,
  `sent_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `message` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_messages_sender` (`sender_id`),
  KEY `fk_messages_receiver` (`receiver_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `subject`, `body`, `is_read`, `sent_at`, `message`) VALUES
(0, 23, 12, 'help', '', 0, '2025-10-09 05:50:38', 'picking id');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `student_name` varchar(150) NOT NULL,
  `admission_no` varchar(150) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('M','F','Other') NOT NULL,
  `class_id` int NOT NULL,
  `parent_name` varchar(150) NOT NULL,
  `parent_contact` varchar(50) NOT NULL,
  `address` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_students_user` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `student_name`, `admission_no`, `dob`, `gender`, `class_id`, `parent_name`, `parent_contact`, `address`) VALUES
(1, 0, 'semahoro epaphra', '037', '1999-10-05', 'M', 2, 'Bamenya David', '0787786809', 'kisoro'),
(2, 0, 'wojja arnold', '039', '1999-10-05', 'M', 2, 'Bamenya David', '0787786809', 'kayunga'),
(6, 0, 'nuwajuna julian', '044', '2005-02-09', 'M', 2, 'kkkk', '0787791074', 'kanungu'),
(5, 0, 'clair merry', '038', '2025-10-11', 'F', 2, 'kamukama peter', '0787791074', 'tororo');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `code` varchar(60) NOT NULL,
  `teacher_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `code`, `teacher_id`) VALUES
(1, 'data structure', '023', 0),
(2, 'web development', '022', 0),
(3, 'computerised accounting', '032', 0),
(5, 'computer repair & mantainance', 'compm01', 0),
(6, 'literacy 1', 'lit002', 0);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
CREATE TABLE IF NOT EXISTS `teachers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `staff_no` varchar(100) NOT NULL,
  `subjects` text NOT NULL,
  `hire_date` date NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `role` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_teacher_user` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `staff_no`, `subjects`, `hire_date`, `first_name`, `last_name`, `email`, `phone`, `role`) VALUES
(1, 0, '', '', '0000-00-00', 'Hakizimana', 'Alex', 'alexhak@gamil.com', '0777730957', 'teacher'),
(2, 0, '', '', '0000-00-00', 'semahoro', 'epaphra', 'epaphrasema@gmail.com', '0777730957', 'teacher'),
(3, 0, '', '', '0000-00-00', 'Alex', 'mukuru', 'mukurualex@gmail.com', '0787786809', 'staff'),
(4, 0, '', '', '0000-00-00', 'Wojja', 'Anorld', 'wojjanorld@gmail.com', '0777730957', 'teacher');

-- --------------------------------------------------------

--
-- Table structure for table `timetable`
--

DROP TABLE IF EXISTS `timetable`;
CREATE TABLE IF NOT EXISTS `timetable` (
  `id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL,
  `subject_id` int NOT NULL,
  `teacher_id` int NOT NULL,
  `day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room` varchar(50) NOT NULL,
  `class_name` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_timetable_class` (`class_id`),
  KEY `fk_timetable_subject` (`subject_id`),
  KEY `fk_timetable_teacher` (`teacher_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `timetable`
--

INSERT INTO `timetable` (`id`, `class_id`, `subject_id`, `teacher_id`, `day`, `start_time`, `end_time`, `room`, `class_name`) VALUES
(1, 1, 2, 1, 'Monday', '04:00:00', '05:00:00', 'jubilee lab', 'pentagon'),
(3, 2, 3, 2, 'Saturday', '10:00:00', '12:45:00', 'computer lab', 'computer science');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role` enum('admin','teacher','student','staff') NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `username`, `email`, `password`, `first_name`, `last_name`, `phone`, `created_at`, `reset_token`, `reset_expires`) VALUES
(1, 'teacher', 'alex', 'alexhak@gmail.com', '$2y$10$mMTyMuAjHdugCoXOhYq59u3X.Qn4XqdHH4flKkZ9O2vfwt2eS3YGa', 'Alex ', 'hakizimana', '0787791074', '2025-10-11 06:43:01', NULL, NULL),
(3, 'admin', 'epaphra', 'epaphrasema@gmail.com', '$2y$10$AMGjD3AiFAik.ANhKKM63uhUsahR0l85NyNsDc5QIU8k07h9I6bDu', 'semahoro', 'epaphra', '0777730957', '2025-10-12 23:50:46', '40342ee7b5f098f594f2a0dd62742dfe6d5d87551ef43ee5726067ec05fe3d66e33efab365e17d893fcd26acc99f8a7bbb4c', '2025-10-13 08:19:20');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
