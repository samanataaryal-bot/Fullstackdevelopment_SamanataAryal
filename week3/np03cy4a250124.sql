-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 21, 2026 at 02:52 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cy4a250124`
--

-- --------------------------------------------------------

--
-- Table structure for table `LearnoraCourse`
--

CREATE TABLE `LearnoraCourse` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(150) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `Level` varchar(50) DEFAULT NULL,
  `LengthWeeks` int(11) DEFAULT NULL,
  `ImageURL` varchar(255) DEFAULT NULL,
  `ImageAlt` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearnoraCourse`
--

INSERT INTO `LearnoraCourse` (`CourseID`, `CourseName`, `Description`, `Level`, `LengthWeeks`, `ImageURL`, `ImageAlt`) VALUES
(1, 'Computational Mathematics', 'Learn the maths behind computing, from matrices to numerical methods.', 'Advanced', 6, 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?auto=format&fit=crop&w=800&q=80', 'Mathematics on a board'),
(2, 'Server Management', 'Learn to set up, secure and maintain servers.', 'Beginner', 5, 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80', 'Server room'),
(3, 'Virtualization', 'Discover virtual machines, hypervisors and cloud basics.', 'Intermediate', 8, 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80', 'Network visualisation'),
(4, 'Database Systems', 'Introduction to databases.', 'Beginner', 4, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `LearnoraResource`
--

CREATE TABLE `LearnoraResource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `ResourceURL` varchar(255) DEFAULT NULL,
  `CourseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearnoraResource`
--

INSERT INTO `LearnoraResource` (`ResourceID`, `Title`, `Description`, `ResourceURL`, `CourseID`) VALUES
(1, 'Maths for Computing', 'Learn the maths used in computing.', 'https://www.khanacademy.org/math', 1),
(2, 'Linux Server Guide', 'Discover how to run and manage Linux servers.', 'https://linuxjourney.com/', 2),
(3, 'Virtualization Manual', 'Explore how virtual machines work.', 'https://www.virtualbox.org/manual/', 3);

-- --------------------------------------------------------

--
-- Stand-in structure for view `learnora_course_resources`
-- (See below for the actual view)
--
CREATE TABLE `learnora_course_resources` (
`CourseName` varchar(150)
,`Title` varchar(150)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `LearnoraCourse`
--
ALTER TABLE `LearnoraCourse`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `LearnoraResource`
--
ALTER TABLE `LearnoraResource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `LearnoraCourse`
--
ALTER TABLE `LearnoraCourse`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `LearnoraResource`
--
ALTER TABLE `LearnoraResource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `learnora_course_resources`
--
DROP TABLE IF EXISTS `learnora_course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250124`@`localhost` SQL SECURITY DEFINER VIEW `learnora_course_resources`  AS SELECT `LearnoraCourse`.`CourseName` AS `CourseName`, `LearnoraResource`.`Title` AS `Title` FROM (`LearnoraCourse` join `LearnoraResource` on(`LearnoraCourse`.`CourseID` = `LearnoraResource`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `LearnoraResource`
--
ALTER TABLE `LearnoraResource`
  ADD CONSTRAINT `LearnoraResource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `LearnoraCourse` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
