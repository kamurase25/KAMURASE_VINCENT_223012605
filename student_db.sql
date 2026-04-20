-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 20, 2026 at 10:37 AM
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
-- Database: `student_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `address` text,
  `city` varchar(50) DEFAULT NULL,
  `pin_code` varchar(10) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `hobbies` varchar(255) DEFAULT NULL,
  `qualification` text,
  `course` varchar(50) DEFAULT NULL,
  `class_x_board` varchar(100) DEFAULT NULL,
  `class_x_percentage` varchar(10) DEFAULT NULL,
  `class_x_year` varchar(10) DEFAULT NULL,
  `class_xii_board` varchar(100) DEFAULT NULL,
  `class_xii_percentage` varchar(10) DEFAULT NULL,
  `class_xii_year` varchar(10) DEFAULT NULL,
  `graduation_board` varchar(100) DEFAULT NULL,
  `graduation_percentage` varchar(10) DEFAULT NULL,
  `graduation_year` varchar(10) DEFAULT NULL,
  `masters_board` varchar(100) DEFAULT NULL,
  `masters_percentage` varchar(10) DEFAULT NULL,
  `masters_year` varchar(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`first_name`, `last_name`, `dob`, `email`, `mobile`, `gender`, `address`, `city`, `pin_code`, `state`, `country`, `hobbies`, `qualification`, `course`, `class_x_board`, `class_x_percentage`, `class_x_year`, `class_xii_board`, `class_xii_percentage`, `class_xii_year`, `graduation_board`, `graduation_percentage`, `graduation_year`, `masters_board`, `masters_percentage`, `masters_year`) VALUES
(NULL, 'kamurase', '0000-00-00', '1990-1-1', '', '8888888', 'Male', 'kgl', 'huye', '3333', 'ohio', 'USA', 'Singing', 'BCA', 'yes', '89', '2000', 'yes', '90', '2002', 'yes', '80', '2008', 'yes', '70', '2009');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
