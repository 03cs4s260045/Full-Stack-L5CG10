-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 05:26 PM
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
-- Database: `np03cs4s260045`
--

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `PhoneNo` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `LEVEL`
--

CREATE TABLE `LEVEL` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LEVEL`
--

INSERT INTO `LEVEL` (`LevelID`, `LevelName`) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Module`
--

CREATE TABLE `Module` (
  `ModuleCode` varchar(10) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Subtitle` varchar(150) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `ImageURL` text DEFAULT NULL,
  `AltText` varchar(150) DEFAULT NULL,
  `Featured` tinyint(1) DEFAULT 0,
  `DurationWeeks` int(11) NOT NULL,
  `LevelID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Module`
--

INSERT INTO `Module` (`ModuleCode`, `Title`, `Subtitle`, `Description`, `ImageURL`, `AltText`, `Featured`, `DurationWeeks`, `LevelID`) VALUES
('5CS019', 'Object-Oriented Design & Programming', 'Object-Oriented Design & Programming In Java', 'Classes, Objects, Inheritance, Polymorphism, Encapsulation, and Constructor Patterns.', 'https://imgs.search.brave.com/ZqrurCpZd9-wDbBXPYntD2DJEdzYA2E4aLBjxPfJ8CY/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9pLnBp/bmltZy5jb20vb3Jp/Z2luYWxzL2E1Lzhi/L2QyL2E1OGJkMjM4/NzE5MDUyYmJmOTJm/NTgwNDYwY2ZlMTcz/LmpwZw', 'Object-Oriented Design & Programming In Java', 0, 6, 2),
('5CS021', 'Numerical Methods and Concurrency', 'Parallel Computing & Algorithms', 'Multi-threading, synchronization, and numerical approximation methods.', '', 'Concurrency diagram', 0, 6, 2),
('5CS037', 'Concepts and Technologies of AI', 'Concepts and Technologies of Machine learning', 'Python essentials, recursion and foundational machine learning workflows', 'https://imgs.search.brave.com/SO8HZ0zxpNPkSdBVQjqQ5ptGs8D8RuMdCelqO8RbKoE/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly93d3cu/YWx0ZXhzb2Z0LmNv/bS9zdGF0aWMvY29u/dGVudC1pbWFnZS8y/MDI0LzYvZWM1NWFk/MDQtMTFjYS00NGYz/LThlZWMtOTM5OTkz/NmMyNmZmLnBuZw', 'Artificial Intelligence neural network visualization', 0, 6, 1),
('5CS045', 'Full Stack Development', 'Full Stack visualization', 'Responsive web architecture using semantic HTML5, Flexbox, CSS Grid, and PHP.', 'https://imgs.search.brave.com/5Mse2GAHwIxJC9DO7kYbA0FO0D1IAB9w-h6ghBCMilI/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly90My5m/dGNkbi5uZXQvanBn/LzIwLzg5Lzc1Lzky/LzM2MF9GXzIwODk3/NTkyODFfMmdJVXln/YWdoc2s3UjNuWHZD/akNZV1hzSzRrVjhz/NzMuanBn', 'Full Stack visualization', 1, 8, 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `module_resources`
-- (See below for the actual view)
--
CREATE TABLE `module_resources` (
`ModuleCode` varchar(10)
,`Title` varchar(150)
,`LevelName` varchar(50)
,`ResourceTitle` varchar(150)
,`ResourceURL` varchar(250)
);

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(11) NOT NULL,
  `ModuleCode` varchar(15) DEFAULT NULL,
  `ResourceTitle` varchar(150) NOT NULL,
  `ResourceURL` varchar(250) NOT NULL,
  `MainImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `ModuleCode`, `ResourceTitle`, `ResourceURL`, `MainImage`) VALUES
(1, '5CS037', 'View Practice Sheet Slides', '#multimedia', NULL),
(2, '5CS045', 'View Website Inspirations', '#multimedia', NULL),
(3, '5CS045', 'PHP & MySQL Setup Guide', '#multimedia', NULL),
(4, '5CS019', 'Review Java Slides', '#multimedia', NULL),
(5, '5CS021', 'OODP Figure', 'https://imgs.search.brave.com/ogMyT5-5_0rN-q0ayeluRDCXkpUbCsOzFp3lpgPyvFg/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9jb21t/dW5pdHkuc2FwLmNv/bS9sZWdhY3lmcy9v/bmxpbmUvc3RvcmFn/ZS9ibG9nX2F0dGFj/aG1lbnRzLzIwMDkv/MDUvb2NwX25vXzU5/NTE0LnBuZw', '385d540839d1421405497b66a53c4b66.webp');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`PhoneNo`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `LEVEL`
--
ALTER TABLE `LEVEL`
  ADD PRIMARY KEY (`LevelID`);

--
-- Indexes for table `Module`
--
ALTER TABLE `Module`
  ADD PRIMARY KEY (`ModuleCode`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `ModuleCode` (`ModuleCode`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `LEVEL`
--
ALTER TABLE `LEVEL`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- --------------------------------------------------------

--
-- Structure for view `module_resources`
--
DROP TABLE IF EXISTS `module_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4s260045`@`localhost` SQL SECURITY DEFINER VIEW `module_resources`  AS SELECT `m`.`ModuleCode` AS `ModuleCode`, `m`.`Title` AS `Title`, `l`.`LevelName` AS `LevelName`, `r`.`ResourceTitle` AS `ResourceTitle`, `r`.`ResourceURL` AS `ResourceURL` FROM ((`Module` `m` join `LEVEL` `l` on(`m`.`LevelID` = `l`.`LevelID`)) join `Resources` `r` on(`m`.`ModuleCode` = `r`.`ModuleCode`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Module`
--
ALTER TABLE `Module`
  ADD CONSTRAINT `Module_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `LEVEL` (`LevelID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`);

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `Resources_ibfk_1` FOREIGN KEY (`ModuleCode`) REFERENCES `Module` (`ModuleCode`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
