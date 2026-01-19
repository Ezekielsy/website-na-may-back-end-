-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2026 at 06:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `barangay_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `document_type` varchar(50) DEFAULT NULL,
  `purpose` text DEFAULT NULL,
  `status` enum('Pending','Approved','Released','Rejected') NOT NULL DEFAULT 'Pending',
  `tracking_code` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `control_no` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `valid_id` varchar(100) DEFAULT NULL,
  `admin_remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `fullname`, `document_type`, `purpose`, `status`, `tracking_code`, `created_at`, `control_no`, `address`, `contact`, `valid_id`, `admin_remarks`) VALUES
(7, 'Ezekiel Mendiola', 'Barangay Clearance', 'awdawd', 'Approved', NULL, '2026-01-19 16:53:06', 'BRGY-2026-92688', 'avisea subdivision\r\navisea subdivision', '09690690020', 'Driver\'s License', 'adawd');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(100) DEFAULT NULL,
  `is_verified` tinyint(4) DEFAULT 0,
  `verification_code` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `password`, `role`, `created_at`, `email`, `is_verified`, `verification_code`) VALUES
(1, 'Ezekiel Mendiola', 'Ezekiel', '$2y$10$7bPYZTsNJJOnCguGqWyoquXROK5bCTBF.GwtlT7TPaauVqQRbIQ52', 'admin', '2026-01-19 15:58:57', 'ezekielmendi09@gmail.com', 0, '507f3728e1f4931113879852a2511238'),
(3, 'Francis Ladaga', 'Dags', '$2y$10$EDUy5uAW8iO5sI31FkvPBueD1XO4NExb4/VXGlccehhxtxOmedh9y', 'admin', '2026-01-19 16:01:37', 'Francisladaga@gmail.com', 1, '70fdad67dd44428e0465bfb667aa1e77'),
(4, 'Francis Ladaga', 'francis', '$2y$10$vjR3El2uVP4E6a30wt25QOpm.P7UBet11l02rQTnB0X54Skkb6gky', 'admin', '2026-01-19 16:02:54', 'Francisladaga1@gmail.com', 1, 'f8d3be2fce267945d2a1c7e81fac4da8');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
