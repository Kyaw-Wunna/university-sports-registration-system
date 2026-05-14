-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 30, 2024 at 07:26 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `SportsRegistration`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `name` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`name`, `password`) VALUES
('admin', '81dc9bdb52d04dc20036dbd8313ed055');

-- --------------------------------------------------------

--
-- Table structure for table `competitions`
--

CREATE TABLE `competitions` (
  `Id` int(11) NOT NULL,
  `year` varchar(10) NOT NULL,
  `sports` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `date` varchar(20) NOT NULL,
  `time` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `competitions`
--

INSERT INTO `competitions` (`Id`, `year`, `sports`, `gender`, `date`, `time`) VALUES
(2, '2024SEM2', 'Futsal', 'M', '27JUNE2024', '4:30PM'),
(3, '2024SEM2', 'Basketball', 'M', '28JUNE2024', '4:30PM'),
(4, '2024SEM2', '200 Meters', 'Both', '26JUNE2024', '8:00AM'),
(6, '2024SEM2', 'Football', 'M', '26JUNE2024', '8:30AM'),
(7, '2024SEM2', 'Petanque', 'Both', '29JUNE2024', '9:30AM');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `message` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`) VALUES
(14, 'Thant Zin Oo', 'thantzinoo99@gmail.com', 'Basketball', 'I wanted to ask if the university will be providing the necessary equipment (jerseys) for the upcoming basketball matches, or if participants need to bring their own.'),
(15, 'Thae Oo Linkar', 'thaeoolinkar@gmail.com', 'Badminton', 'Are there specific warm-up or practice sessions available before the matches?'),
(16, 'Wint Wah Khin', 'wintwahkhin@gmail.com', 'Petanque', 'Are there any prizes or awards for top performers in the Petanque tournament?'),
(17, 'Than Zaw Htay', 'tzh47390@gmail.com', 'Place', 'Want to know where volleyball matches will be held');

-- --------------------------------------------------------

--
-- Table structure for table `records`
--

CREATE TABLE `records` (
  `Id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `SNo` varchar(30) NOT NULL,
  `acyear` varchar(50) NOT NULL,
  `sports` varchar(50) NOT NULL,
  `major` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `Tname` varchar(50) NOT NULL,
  `achievement` varchar(50) DEFAULT NULL,
  `year` varchar(10) NOT NULL,
  `selection` int(10) DEFAULT NULL,
  `sachievement` int(10) DEFAULT NULL,
  `dselection` int(10) DEFAULT NULL,
  `dachievement` int(10) DEFAULT NULL,
  `nselection` int(10) DEFAULT NULL,
  `nachievement` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `records`
--

INSERT INTO `records` (`Id`, `name`, `SNo`, `acyear`, `sports`, `major`, `gender`, `Tname`, `achievement`, `year`, `selection`, `sachievement`, `dselection`, `dachievement`, `nselection`, `nachievement`) VALUES
(1, 'Kyaw Wunna', 'MU-48217', 'FirstYearHonours', 'Basketball', 'Computer Science', 'M', 'CS', '1', '2023SEM2', 1, 0, 0, NULL, NULL, NULL),
(2, 'Thant Zin Oo', 'MU-', 'SecondYear', 'Basketball', 'Computer Science', 'M', 'CS', '2', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(3, 'Zin Min Thant', 'MU-', 'FirstYear', 'Badminton', 'Computer Science', 'M', 'CS', '1', '2023SEM2', 1, 0, 0, NULL, NULL, NULL),
(4, 'Kaung Sett Win', 'MU-', 'FirstYear', 'TableTennis', 'Computer Science', 'M', 'CS', '2', '2023SEM2', 1, 3, 1, 3, 0, NULL),
(5, 'Kyaw Ko Ko Htet', 'MU-', 'SecondYear', 'Basketball', 'Computer Science', 'M', 'CS', '1', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(6, 'Hsu Lab Yadanar', 'MU-', 'FirstYear', 'Volleyball', 'Computer Science', 'F', 'AllStarA', '1', '2023SEM2', 1, 2, 1, 1, 0, NULL),
(7, 'Kyaw Ko Ko Htet', 'MU-', 'SecondYear', 'TableTennis', 'Computer Science', 'M', 'i', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(8, 'Akar Phyo', 'MU-', 'SecondYear', 'Basketball', 'Computer Science', 'M', 'AllStarB', '2', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(9, 'Lwin Min Thein', 'MU-', 'SecondYear', 'BasketBall', 'Computer Science', 'M', 'AllStarB', '2', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(10, 'Aung Myo Hein', 'MU-', 'SecondYear', 'Basketball', 'Geology', 'M', 'AllStarA', '1', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(11, 'Kyaw Wunna', 'MU-48217', 'FirstYearHonours', 'TableTennis', 'Computer Science', 'M', 'i', '2', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(12, 'Myint Myat Kyelsin', 'MU-', 'SecondYear', 'TableTennis', 'English', 'M', 'i', '0', '2024SEM1', 1, 3, NULL, NULL, NULL, NULL),
(13, 'Thura Ko', 'MU-', 'SecondYear', 'TableTennis', 'English', 'M', 'i', '0', '2024SEM1', 1, 3, NULL, NULL, NULL, NULL),
(14, 'Khant Wai Phyo', 'MU-', 'SecondYear', 'TableTennis', 'Computer Science', 'M', 'i', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(15, 'Kaung Set Win', 'MU-', 'SecondYear', 'Volleyball', 'Computer Science', 'M', 'AllStarA', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(16, 'Hsu Lab Yadanar', 'MU-', 'SecondYear', 'Volleyball', 'Computer Science', 'F', 'AllStarA', '1', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(17, 'Nein Pyae Sone', 'MU-', 'SecondYear', 'Volleyball', 'Geology', 'M', 'i', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(18, 'Htet Lyan Phyo', 'MU-', 'FourthYear', 'Sepak Takraw', 'Myanmar', 'M', 'All Star A', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(19, 'Aung Ye Min', 'MU-', 'FirstYear', 'Sepak Takraw', 'Computer Science', 'M', 'All Star A', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(20, 'La Pyae Htun', 'MU-', 'SecondYear', 'Sepak Takraw', 'Chemistry', 'M', 'All Star A', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(21, 'Zay Yan Kyaw', 'MU-', 'SecondYear', 'Sepak Takraw', 'English', 'M', 'All Star B', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(22, 'Htoo Myat Naing', 'MU-', 'SecondYear', 'Sepak Takraw', 'Computer Science', 'M', 'All Star B', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(23, 'Eaint Kyr Phu', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'F', 'AllStarA', '2', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(24, 'Su Myat Thu', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarA', '2', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(25, 'Htun Su Su San', 'MU-', 'SecondYear', 'Volleyball', 'English', 'F', 'AllStarA', '2', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(26, 'Khin Su Han', 'MU-', 'ThirdYear', 'Volleyball', 'Philosophy', 'F', 'AllStarB', '3', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(27, 'Hnin Nu Aung', 'MU-', 'SecondYear', 'Volleyball', 'PoliticalScience', 'F', 'AllStarA', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(28, 'Myat Lay Nwal', 'MU-', 'ThirdYear', 'Volleyball', 'English', 'F', 'AllStarA', '2', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(29, 'Phyo Phyo', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarB', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(30, 'Aye Thet Kaing', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarB', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(31, 'Htar Htar Shein', 'MU-', 'SecondYear', 'Volleyball', 'Myanmar', 'F', 'AllStarC', '1', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(32, 'Yoon Wai Wai Hlaing', 'MU-', 'SecondYear', 'Volleyball', 'Myanmar', 'F', 'AllStarC', '1', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(33, 'Thet Htar Nwal', 'MU-', 'SecondYear', 'Volleyball', 'Myanmar', 'F', 'AllStarC', '1', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(34, 'Han Nway Oo', 'MU-', 'ThirdYear', 'Volleyball', 'Philosophy', 'F', 'AllStarB', '3', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(35, 'Htet Honey Shin', 'MU-', 'ThirdYear', 'Volleyball', 'Mathematistics', 'F', 'AllStarB', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(36, 'Myat Lay Nwal', 'MU-', 'SecondYear', 'Volleyball', 'English', 'F', 'AllStarB', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(37, 'Khine Wuttyi Kyaw', 'MU-', 'ThirdYear', 'Volleyball', 'Philosophy', 'F', 'AllStarC', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(38, 'Khine Zar Thwal', 'MU-', 'SecondYear', 'Volleyball', 'Geology', 'F', 'AllStarC', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(39, 'Su Su Lae Naing', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'F', 'AllStarC', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(40, 'Khin Hnin Khine', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarC', '0', '2024SEM1', 0, 0, NULL, NULL, NULL, NULL),
(41, 'Thaw Yan Yan Chann', 'MU-', 'SecondYear', 'Volleyball', 'IndustrialChemistry', 'F', 'AllStarB', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(42, 'Zon Pwint Wai', 'MU-', 'SecondYear', 'Volleyball', 'Physics', 'F', 'AllStarC', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(43, 'Thandar Swe', 'MU-', 'ThirdYear', 'Volleyball', 'Computer Science', 'F', 'AllStarC', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(44, 'Aye Mya Mya Myo', 'MU-', 'ThirdYear', 'TableTennis', 'Law', 'F', 'i', '0', '2024SEM1', 1, 3, NULL, NULL, NULL, NULL),
(45, 'May Thu', 'MU-', 'ThirdYear', 'TableTennis', 'English', 'F', 'i', '2', '2024SEM1', 1, 3, NULL, NULL, NULL, NULL),
(46, 'May Thu', 'MU-', 'ThirdYear', 'TableTennis', 'English', 'F', 'i', '0', '2024SEM1', 1, 3, NULL, NULL, NULL, NULL),
(47, 'Su Sandi Htun', 'MU-', 'SecondYear', 'TableTennis', 'English', 'F', 'i', '0', '2024SEM1', 1, 3, NULL, NULL, NULL, NULL),
(48, 'Thara Phi Hlaing', 'MU-', 'SecondYear', 'TableTennis', 'Zoology', 'F', 'i', '0', '2024SEM1', 1, 3, NULL, NULL, NULL, NULL),
(49, 'Su Lae Lae Htun', 'MU-', 'SecondYear', 'TableTennis', 'Law', 'F', 'i', '0', '2024SEM1', 1, 0, NULL, NULL, NULL, NULL),
(50, 'Zay Yan Kyaw', 'MU-', 'SecondYear', 'Volleyball', 'English', 'M', 'AllStarA', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(51, 'Htet Lyan Phyo', 'MU-', 'ThirdYear', 'Volleyball', 'Myanmar', 'M', 'AllStarB', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(52, 'Lwin Min Thain', 'MU-', 'SecondYear', 'Volleyball', 'Computer Science', 'M', 'AllStarA', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(53, 'Khain Lin So', 'MU-', 'SecondYear', 'Volleyball', 'Botany', 'M', 'AllStarB', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(54, 'Aung Myo Hein', 'MU-', 'SecondYear', 'Volleyball', 'Geology', 'M', 'AllStarB', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(55, 'Kaung Sis Han', 'MU-', 'SecondYear', 'Volleyball', 'English', 'M', 'AllStarA', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(56, 'Wai Phyo', 'MU-', 'ThirdYear', 'Volleyball', 'Physics', 'M', 'AllStarC', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(57, 'Min Thant Zaw', 'MU-', 'ThirdYear', 'Volleyball', 'Physics', 'M', 'AllStarC', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(58, 'Nyi Lin Htet', 'MU-', 'ThirdYear', 'Futsal', 'Mathematics', 'M', 'AllStarB', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(59, 'Zay Lin Htet', 'MU-', 'ThirdYear', 'Futsal', 'Geology', 'M', 'AllStarB', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(60, 'Kyaw Zin Win', 'MU-', 'FirstYear', 'Futsal', 'Botany', 'M', 'AllStarA', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(61, 'Nyi Khant Kaing', 'MU-', 'SecondYear', 'Futsal', 'Botany', 'M', 'AllStarB', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(62, 'Onin Nay Ka', 'MU-', 'ThirdYear', 'Futsal', 'Mathematics', 'M', 'AllStarA', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(63, 'Nein Pyae Kyaw', 'MU-', 'SecondYear', 'Futsal', 'Geology', 'M', 'AllStarA', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(64, 'Pine Zayar Phyo', 'MU-', 'FirstYear', 'Basketball', 'Geology', 'M', 'AllStarC', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(65, 'Wunna Aung', 'MU-', 'SecondYear', 'Futsal', 'Political Science', 'M', 'AllStarC', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(66, 'That Paing', 'MU-', 'ThirdYear', 'Futsal', 'Law', 'M', 'AllStarC', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(67, 'Min Thant Ko', 'MU-', 'ThirdYear', 'Futsal', 'Geology', 'M', 'AllStarC', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(68, 'Lwin Oo Maung', 'MU-', 'ThirdYear', 'Futsal', 'Geology', 'M', 'AllStarC', '0', '2023SEM2', 0, 0, NULL, NULL, NULL, NULL),
(69, 'Hsu Lab Yadanar', 'MU-', 'SecondYear', 'Volleyball', 'Computer Science', 'F', 'AllStarA', '2', '2024SEM2', 1, 2, 1, 1, 0, NULL),
(70, 'Eaint Kyr Phu', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'F', 'AllStarB', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(71, 'Su Myat Thu', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarC', '3', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(72, 'Htun Su Su San', 'MU-', 'SecondYear', 'Volleyball', 'English', 'F', 'AllStarA', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(73, 'Khin Su Han', 'MU-', 'ThirdYear', 'Volleyball', 'Philosophy', 'F', 'AllStarC', '3', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(74, 'Hnin Nu Aung', 'MU-', 'SecondYear', 'Volleyball', 'PoliticalScience', 'F', 'AllStarA', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(75, 'Myat Lay Nwal', 'MU-', 'ThirdYear', 'Volleyball', 'English', 'F', 'AllStarA', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(76, 'Phyo Phyo', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarC', '3', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(77, 'Aye Thet Kaing', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarC', '3', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(78, 'Htar Htar Shein', 'MU-', 'SecondYear', 'Volleyball', 'Myanmar', 'F', 'AllStarB', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(79, 'Han Nway Oo', 'MU-', 'ThirdYear', 'Volleyball', 'Philosophy', 'F', 'AllStarC', '3', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(80, 'Htet Honey Shin', 'MU-', 'ThirdYear', 'Volleyball', 'Mathematistics', 'F', 'AllStarB', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(81, 'Khine Zar Thwal', 'MU-', 'SecondYear', 'Volleyball', 'Geology', 'F', 'AllStarB', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(82, 'Su Su Lae Naing', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'F', 'AllStarB', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(83, 'Khin Hnin Khine', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarC', '3', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(84, 'Kon Cho Khaing', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'F', 'AllStarA', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(85, 'Su Yadanar Htet', 'MU-', 'SecondYear', 'Volleyball', 'Chemistry', 'F', 'AllStarA', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(86, 'Thae Oo Linkar', 'MU-', 'SecondYearHonours', 'Volleyball', 'Computer Science', 'F', 'AllStarA', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(87, 'Kay Thawe Khaing', 'MU-', 'ThirdYear', 'Volleyball', 'English', 'F', 'AllStarB', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(88, 'Thaint Nay Chi Wai', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'F', 'AllStarB', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(89, 'Aye Thinzar Nyi', 'MU-', 'SecondYear', 'Volleyball', 'Mathematics', 'F', 'AllStarB', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(90, 'Win Min Thant', 'MU-', 'SecondYear', 'Football ', 'Geology', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(91, 'Kaw Bun', 'MU-', 'ThirdYear', 'Football', 'Geology', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(92, 'Yan Paing', 'MU-', 'ThirdYear', 'Football', 'Geology', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(93, 'Zay Lin Htet', 'MU-', 'FourthYear', 'Football', 'Geology', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(94, 'Kyaw Zin Win', 'MU-', 'SecondYear', 'Football', 'Botany', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(95, 'Nay Lin Htet', 'MU-', 'ThirdYear', 'Football', 'Botany', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(96, 'Aung Zay Lin Htet', 'MU-', 'FourthYear', 'Football', 'Myanmar', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(97, 'Htun Zaw Lin', 'MU-', 'ThirdYear', 'Football', 'Geology', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(98, 'Lwin Oo Maung', 'MU-', 'FourthYear', 'Football', 'Geology', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(99, 'Kaung Si Tu', 'MU-', 'ThirdYear', 'Football', 'Enterology', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(100, 'Min Thant Ko', 'MU-', 'ThirdYear', 'Football', 'Physics', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(101, 'That Naing Htun', 'MU-', 'ThirdYear', 'Football', 'English', 'M', 'AllStarA', '1', '2024SEM2', NULL, 0, NULL, NULL, NULL, NULL),
(102, 'Moe Htet Kyaw', 'MU-', 'ThirdYear', 'Football', 'Law', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(103, 'Sha Lon Mua La', 'MU-', 'FourthYear', 'Football', 'Chemistry', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(104, 'Kaung Thant Zwe Lwin', 'MU-', 'ThirdYear', 'Football', 'Law', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(105, 'That Paing Kyaw', 'MU-', 'FifthYear', 'Football', 'Law', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(106, 'Min Thant Zaw', 'MU-', 'FourthYear', 'Football', 'Physics', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(107, 'Zin Min Thant', 'MU-', 'ThirdYear', 'Football', 'Computer Science', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(108, 'Pyae Chit Maung', 'MU-', 'FourthYear', 'Football', 'IndustrialChemistry', 'M', 'AllStarA', '1', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(109, 'San Yan Naing', 'MU-', 'ThirdYear', 'Football', 'Geology', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(110, 'Sai Aung Kyaw Zin', 'MU-', 'ThirdYear', 'Football', 'Law', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(112, 'Kyaw Zin Thant', 'MU-', 'SecondYear', 'Football', 'Geology', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(113, 'Paing Zay Yar Phyo', 'MU-', 'SecondYear', 'Football', 'Mathematics', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(114, 'Akar Kyaw', 'MU-', 'ThirdYear', 'Football', 'Chemistry', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(115, 'Paing Thu Zaw Win', 'MU-', 'FourthYear', 'Football', 'Law', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(116, 'Wai Phyo', 'MU-', 'FourthYear', 'Football', 'Physics', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(117, 'Wunna Aung', 'MU-', 'ThirdYear', 'Football', 'Political Science', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(118, 'Nyi Khant Naing', 'MU-', 'ThirdYear', 'Football', 'Botany', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(119, 'La Pyae Htun', 'MU-', 'SecondYear', 'Football', 'Chemistry', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(120, 'Htet Naing Zaw', 'MU-', 'ThirdYear', 'Football', 'Myanmar', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(121, 'Kaung Khant', 'MU-', 'SecondYear', 'Football', 'Botany', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(122, 'Toe Aung Hlaing', 'MU-', 'ThirdYear', 'Football', 'Geology', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(123, 'Wai Yan Aung', 'MU-', 'ThirdYear', 'Football', 'Etymology', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(124, 'Phone Nay Ka', 'MU-', 'FourthYear', 'Football', 'Mathematics', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(125, 'Ye Yint Kyaw', 'MU-', 'ThirdYear', 'Football', 'Law', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(126, 'Htet Lyan Phyo', 'MU-', 'FourthYear', 'Football', 'Myanmar', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(127, 'Pyae Phyo Phyo Aung', 'MU-', 'ThirdYear', 'Football', 'Physics', 'M', 'AllStarB', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(128, 'Kyaw Wunna', 'MU-48217', 'SecondYearHonours', 'Volleyball', 'Computer Science', 'M', 'CS', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(129, 'Akar Phyo', 'MU-', 'ThirdYear', 'Volleyball', 'Computer Science', 'M', 'CS', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(130, 'Kaung Set Win', 'MU-', 'ThirdYear', 'Volleyball', 'Computer Science', 'M', 'CS', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(131, 'Kyaw Ko Ko Htet', 'MU-', 'ThirdYear', 'Volleyball', 'Computer Science', 'M', 'CS', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(132, 'Lwin Min Thain', 'MU-', 'ThirdYear', 'Volleyball', 'Computer Science', 'M', 'CS', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(133, 'Thant Zin Oo', 'MU-', 'ThirdYear', 'Volleyball', 'Computer Science', 'M', 'CS', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(134, 'Than Zaw Htay', 'MU-48276', 'SecondYearHonours', 'Volleyball', 'Computer Science', 'M', 'CS', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(135, 'Thiha Naing', 'MU-', 'ThirdYear', 'Volleyball', 'Computer Science', 'M', 'CS', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(136, 'Zin Min Thant', 'MU-', 'ThirdYear', 'Volleyball', 'Computer Science', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(137, 'Zay Yan Kyaw', 'MU-', 'ThirdYear', 'Volleyball', 'English', 'M', 'AllStarB', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL),
(138, 'Myo Khant Ko', 'MU-', 'ThirdYear', 'Volleyball', 'Botany', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(139, 'Thiha Htoo San', 'MU-', 'SecondYear', 'Volleyball', 'English', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(140, 'Htet Naing Zaw', 'MU-', 'ThirdYear', 'Volleyball', 'Myanmar', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(141, 'Kyaw Phyo Thant', 'MU-', 'FourthYear', 'Volleyball', 'Law', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(142, 'Kaung Sis Han', 'MU-', 'ThirdYear', 'Volleyball', 'English', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(143, 'Pyae Phyo Phyo Aung', 'MU-', 'ThirdYear', 'Volleyball', 'Physics', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(144, 'Ye Naing Oo', 'MU-', 'ThirdYear', 'Volleyball', 'Myanmar', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(145, 'Wunna Aung', 'MU-', 'ThirdYear', 'Volleyball', 'Political Science', 'M', 'AllStarB', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(146, 'Htet Lyan Phyo', 'MU-', 'FourthYear', 'Volleyball', 'Myanmar', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(147, 'Phone Nay Ka', 'MU-', 'FourthYear', 'Volleyball', 'Mathematics', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(148, 'Nyi Lin Htet', 'MU-', 'FourthYear', 'Volleyball', 'Mathematics', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(149, 'Naing Lin So', 'MU-', 'ThirdYear', 'Volleyball', 'Botany', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(150, 'Kyaw Zin Win', 'MU-', 'SecondYear', 'Volleyball', 'Botany', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(151, 'Wai Phyo', 'MU-', 'FourthYear', 'Volleyball', 'Physics', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(152, 'Win Min Thant', 'MU-', 'SecondYear', 'Volleyball', 'Geology', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(153, 'Nyi Khant Naing', 'MU-', 'ThirdYear', 'Volleyball', 'Botany', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(154, 'La Pyae Htun', 'MU-', 'SecondYear', 'Volleyball', 'Chemistry', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(155, 'Paing Zin Ko Ko', 'MU-', 'ThirdYear', 'Volleyball', 'Law', 'M', 'AllStarA', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(156, 'Paing Zay Yar Phyo', 'MU-', 'SecondYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(157, 'Aung Myo Hein', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(158, 'Zay Lin Htet', 'MU-', 'FourthYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(159, 'Lwin Oo Maung', 'MU-', 'FourthYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(160, 'Nay LIn Htet', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(161, 'Yan Paing', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(162, 'Hlaing Min Khant', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(163, 'Htun Zaw Lin', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(164, 'Zwe Htet Aung', 'MU-', 'ThirdYear', 'Volleyball', 'Geology', 'M', 'Geology', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(165, 'Kyaw Wunna', 'MU-48287', 'Second Year Honours', 'Badminton', 'Computer Science', 'M', 'AllStarG', '1', '2024SEM2', 1, 1, 1, 2, 1, 1),
(166, 'Than Zaw Htay', 'MU-48244', 'Second Year Honours', 'Badminton', 'Computer Science', 'M', 'AllStarG', '1', '2024SEM2', 1, 1, 1, 2, 0, NULL),
(169, 'Kyaw Wunna', 'MU-48287', 'Second Year Honours', 'TableTennis', 'Computer Science', 'M', 'i', '1', '2024SEM2', 1, 1, 1, 2, 1, 3),
(170, 'Than Zaw Htay', 'MU-482322', 'Second Year Honours', 'TableTennis', 'Computer Science', 'M', 'i', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(172, 'Htet Lyan Phyo', 'MU-', 'Fourth Year', 'Sepak Takraw', 'Myanmar', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(174, 'Aung Ye Min', 'MU-', 'FirstYear', 'Sepak Takraw', 'Computer Science', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(175, 'La Pyae Htun', 'MU-', 'Second Year', 'Sepak Takraw', 'Chemistry', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(176, 'Zay Yan Kyaw', 'MU-', 'Second Year', 'Sepak Takraw', 'English', 'M', 'All Star B', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(177, 'Htoo Myat Naing', 'MU-', 'FirstYear', 'Sepak Takraw', 'Computer Science', 'M', 'All Star B', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(178, 'Zin Min Thant', 'MU-', 'ThirdYear', 'Badminton', 'Computer Science', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(179, 'Kaung Sett Win', 'MU-', 'Third Year', 'Badminton', 'Computer Science', 'M', 'All Star A', NULL, '2024SEM2', 1, NULL, 1, NULL, 0, NULL),
(180, 'Wint Wah Khin ', 'MU-', 'FourthYear', 'Badminton', 'Computer Science', 'F', 'All Star A', '1', '2024SEM2', 0, NULL, NULL, NULL, NULL, NULL),
(181, 'Thae Oo Linkar', 'MU-', 'Second Year Honours', 'Badminton', 'Computer Science', 'F', 'All Star A', '1', '2024SEM2', 1, NULL, NULL, NULL, NULL, NULL),
(182, 'Aung Myo Hein', 'MU-', 'Third Year', 'Basketball', 'Geology', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(183, 'Kaung Sett Win', 'MU-', 'Third Year', 'Basketball', 'Computer Science', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(184, 'Arkar Phyo', 'MU-', 'Third Year', 'Basketball', 'Computer Science', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(185, 'Thura Tun', 'MU-', 'Third Year', 'Basketball', 'Computer Science', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(186, 'Kyaw Wunna', 'MU-', 'Second Year Honours', 'Basketball', 'Computer Science', 'M', 'All Star B', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(187, 'Thant Zin Oo', 'MU-', 'Third Year', 'Basketball', 'Computer Science', 'M', 'All Star B', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(188, 'Kyaw Ko Ko Htet', 'MU-', 'Third Year', 'Basketball', 'Computer Science', 'M', 'All Star B', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(189, 'Thura Naing', 'MU-', 'Third Year', 'Basketball', 'Computer Science', 'M', 'All Star B', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(190, 'Su Shwe Zin Htun', 'MU-', 'Second Year', 'Badminton', 'IR', 'F', 'All Star B', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(191, 'Khaing Zar Thwe', 'MU-', 'Fourth Year', 'Badminton', 'Geology', 'F', 'All Star B', '2', '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(192, 'Than Zaw Htay', 'MU-48287', 'Second Year Honours', 'Sepak Takraw', 'Computer Science', 'M', 'All Star A', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL),
(194, 'Rkar Phyo', 'MU-47324', 'Third Year', 'Futsal', 'Computer Science', 'M', 'AllStarC', NULL, '2024SEM2', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id` int(10) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `SNo` varchar(50) NOT NULL,
  `Major` varchar(50) NOT NULL,
  `AcademicYear` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id`, `firstName`, `lastName`, `SNo`, `Major`, `AcademicYear`, `email`, `password`) VALUES
(1, 'Kyaw', 'Wunna', 'MU-48287', 'Computer Science', 'Second Year Honours', 'kyawwunna6656@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055'),
(3, 'Than Zaw', 'Htay', 'MU-48276', 'Computer Science', 'Second Year Honours', 'tzh47390@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b'),
(4, 'Wai Yan', 'Htun', 'MU-4538', 'Computer Science', 'Third Year', 'waiyanhtun17mdy@gmail.com', '8ff21d63f2c7ab28fc22377076e51e86'),
(5, 'RKar ', 'Phyo', 'MU-298', 'Computer Science', 'Third Year', 'rkarphyo211221@gmail.com', '4b7b30666f0846f32a8fb403594aaf31'),
(6, 'Thant Zin', 'Oo', 'MU-48259', 'Computer Science', 'Third Year', 'oot024468@gmail.com', '2db500244832a21f58a79bee30d7b516'),
(7, 'Moe', 'Hnin', 'MU-1233', 'IR', 'Second Year', 'moehnin@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055'),
(8, 'Kyaw', 'Thiha', 'MU-1234', 'Computer Science', 'Second Year ', 'kyawthiha123@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055'),
(9, 'Lainmaw', 'Thee', 'MU-38265', 'Computer Science', 'Third Year', 'kyawkokoh45@gmail.com', 'a1d62639c88ce6b71bb4410bdd4dd04b'),
(10, 'Thae Oo', 'Lin Kar', 'MU-48906', 'Computer Science', 'Second Year Honours', 'thaeoolinkar2@gmail.com', '25d55ad283aa400af464c76d713c07ad'),
(12, 'aung kyaw ', 'phyo', 'mu-46900', 'cs', 'h3', 'ibatman972@gmail.com', 'e19d5cd5af0378da05f63f891c7467af');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `competitions`
--
ALTER TABLE `competitions`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `records`
--
ALTER TABLE `records`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `competitions`
--
ALTER TABLE `competitions`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `records`
--
ALTER TABLE `records`
  MODIFY `Id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=195;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `Id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
