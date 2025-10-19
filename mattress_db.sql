-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 14, 2025 at 10:21 AM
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
-- Database: `mattress_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

CREATE TABLE `stock` (
  `id` int(11) NOT NULL,
  `dimension` varchar(100) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `quality` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `action_type` enum('IN','OUT') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock`
--

INSERT INTO `stock` (`id`, `dimension`, `brand`, `quality`, `quantity`, `action_type`, `created_at`, `user_id`) VALUES
(1, '72*8', 'Salama', 'Standard', 70, 'IN', '2025-10-06 09:03:04', 2),
(2, '60*8', 'Sunshine', 'Medium', 90, 'IN', '2025-10-06 09:03:27', 2),
(4, '42*6', 'Rafiki Fiber', 'High Quality', 30, 'IN', '2025-10-06 09:05:01', 2),
(5, '54*8', 'Salama', 'Standard', 20, 'IN', '2025-10-06 09:13:52', 2),
(6, '54*8', 'Sunshine', 'Medium', 50, 'IN', '2025-10-06 16:23:29', 2),
(7, '48*6', 'Fiber', 'High Quality', 25, 'IN', '2025-10-06 16:43:56', 2),
(8, '48*8', 'Sunshine', 'Medium', 10, 'IN', '2025-10-06 16:44:32', 2),
(11, '36*6', 'Sunshine', 'Medium', 90, 'IN', '2025-10-07 07:10:40', 2),
(12, '36*4', 'Rafiki Faiba', 'Medium', 60, '', '2025-10-07 07:37:29', 2),
(13, '30*4', 'Fiber', 'Medium', 70, '', '2025-10-14 07:32:20', 2);

-- --------------------------------------------------------

--
-- Table structure for table `stock_out`
--

CREATE TABLE `stock_out` (
  `id` int(11) NOT NULL,
  `dimension` varchar(255) NOT NULL,
  `quality` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `quantity_out` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_out`
--

INSERT INTO `stock_out` (`id`, `dimension`, `quality`, `brand`, `quantity_out`, `date`, `user_id`) VALUES
(1, '48*6', 'High Quality', 'Fiber', 10, '2025-10-06 18:47:38', 2),
(2, '36*6', 'Medium', 'Sunshine', 60, '2025-10-07 07:12:16', 2),
(3, '36*6', 'Medium', 'Sunshine', 60, '2025-10-07 07:42:31', 2);

-- --------------------------------------------------------

--
-- Table structure for table `stock_return`
--

CREATE TABLE `stock_return` (
  `id` int(11) NOT NULL,
  `dimension` varchar(255) NOT NULL,
  `quality` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `quantity_return` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_return`
--

INSERT INTO `stock_return` (`id`, `dimension`, `quality`, `brand`, `quantity_return`, `date`, `user_id`) VALUES
(1, '48*6', 'High Quality', 'Fiber', 5, '2025-10-06 18:48:04', 2),
(2, '36*6', 'Medium', 'Sunshine', 30, '2025-10-07 07:12:59', 2),
(3, '36*6', 'Medium', 'Sunshine', 30, '2025-10-07 07:12:59', 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$KbQi8X1K0YPnVbZ/hvM/8uhDdEzPS0gsZ5uMqFlvPAmIKbGy95PBG'),
(2, 'kelvin', '$2y$10$NAOeOcL7ECXQxGtW2SCAUOvZTRZ2W0hyvZW9hRXQX7okAp3oNOOFO');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `stock_out`
--
ALTER TABLE `stock_out`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_return`
--
ALTER TABLE `stock_return`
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
-- AUTO_INCREMENT for table `stock`
--
ALTER TABLE `stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `stock_out`
--
ALTER TABLE `stock_out`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stock_return`
--
ALTER TABLE `stock_return`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `stock`
--
ALTER TABLE `stock`
  ADD CONSTRAINT `stock_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
