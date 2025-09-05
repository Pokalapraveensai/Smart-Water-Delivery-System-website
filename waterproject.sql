-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 13, 2023 at 05:54 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `waterproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `porders`
--

CREATE TABLE `porders` (
  `username` varchar(260) DEFAULT NULL,
  `phoneno` varchar(15) NOT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `porders`
--

INSERT INTO `porders` (`username`, `phoneno`, `address`) VALUES
('rajesh', '12345678', 'RRCE hostel, ramohalli cross, kumbalgodu'),
('rohit', '123456789', 'RRCE hostel, ramohalli cross, kumbalgodu'),
('khalid', '1234567899', 'RRCE hostel, ramohalli cross, kumbalgodu'),
('rohit', '5555555555', 'RRCE hostel, ramohalli cross, kumbalgodu'),
('Pokalapraveensai', '6576543567', 'RRCE hostel, ramohalli cross, kumbalgodu'),
('rohit', '6789008877', 'RRCE hostel, ramohalli cross, kumbalgodu');

-- --------------------------------------------------------

--
-- Table structure for table `pusers`
--

CREATE TABLE `pusers` (
  `username` varchar(260) NOT NULL,
  `email` varchar(35) DEFAULT NULL,
  `password` varchar(20) DEFAULT NULL,
  `conformpassword` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pusers`
--

INSERT INTO `pusers` (`username`, `email`, `password`, `conformpassword`) VALUES
('khalid', 'khalid123@gmail.com', '12345678', '12345678'),
('Pokalapraveensai', 'pokalapraveensai8836@gmail.com', '11111111', '11111111'),
('raja', 'pokalapraveensai8836@gmail.com', '123456789', '123456789'),
('rajesh', 'rajesg12@gmail.com', '12345678', '12345678'),
('rohit', 'pokalapraveensai8836@gmail.com', 'wwwwwww', 'wwwwwww');

-- --------------------------------------------------------

--
-- Table structure for table `shoping1`
--

CREATE TABLE `shoping1` (
  `productname` varchar(28) DEFAULT NULL,
  `required` varchar(25) DEFAULT NULL,
  `tot_amount` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shoping1`
--

INSERT INTO `shoping1` (`productname`, `required`, `tot_amount`) VALUES
('WATERCAN', '10', '800'),
('WATERCAN', '10', '800'),
('WATER BOTTLE', '10', '200'),
('WATERCAN', '10', '800'),
('WATERCAN', '5', '400');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `porders`
--
ALTER TABLE `porders`
  ADD PRIMARY KEY (`phoneno`),
  ADD KEY `username` (`username`);

--
-- Indexes for table `pusers`
--
ALTER TABLE `pusers`
  ADD PRIMARY KEY (`username`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `porders`
--
ALTER TABLE `porders`
  ADD CONSTRAINT `porders_ibfk_1` FOREIGN KEY (`username`) REFERENCES `pusers` (`username`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
