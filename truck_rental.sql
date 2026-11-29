-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 09:57 AM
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
-- Database: `truck_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `truck_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Rejected','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `pickup_location` varchar(255) DEFAULT NULL,
  `destination` varchar(255) DEFAULT NULL,
  `contact_number` varchar(30) DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `truck_id`, `start_date`, `end_date`, `purpose`, `location`, `status`, `created_at`, `pickup_location`, `destination`, `contact_number`, `notes`) VALUES
(6, 7, 2, '2026-09-14', '2026-09-19', 'Delivery', '', 'Cancelled', '2026-09-14 14:43:10', 'Muntinlupa CIty', 'Tarlac city', '09949202412', '');

-- --------------------------------------------------------

--
-- Table structure for table `trucks`
--

CREATE TABLE `trucks` (
  `id` int(11) NOT NULL,
  `truck_code` varchar(30) NOT NULL,
  `plate_number` varchar(30) NOT NULL,
  `truck_type` varchar(100) NOT NULL,
  `capacity_tons` decimal(6,2) NOT NULL,
  `status` enum('Available','Reserved','Maintenance') NOT NULL DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trucks`
--

INSERT INTO `trucks` (`id`, `truck_code`, `plate_number`, `truck_type`, `capacity_tons`, `status`, `created_at`) VALUES
(1, 'TRK-01', 'NDZ 9268', '6-Wheeled Cargo Truck', 5.00, 'Available', '2026-08-17 16:15:22'),
(2, 'TRK-02', 'NDZ 9263', '6-Wheeled Cargo Truck', 5.00, 'Available', '2026-08-17 17:03:52'),
(3, 'TRK-03', 'NDZ 9546', '6-Wheeled Cargo Truck', 5.00, 'Available', '2026-08-17 19:11:34'),
(4, 'TRK-04', 'USQ 507', 'Light Commercial Vehicle', 1.20, 'Available', '2026-08-17 19:17:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Rumer keen', 'rumrkeenlabatos@gmail.com', '$2y$10$yp9FBZAo2BdW57FV2uCE7edCucLv.qu3zKN6wThOBSXa.M/N4VgI6', 'admin', '2026-09-14 14:37:14'),
(7, 'keen', 'rumerkeenlabatos@gmail.com', '$2y$10$dl/PyNLMNfkZUIZpqdPp0eILYcxAY8GFCv4uaR3yLpa88bUFTJzmu', 'customer', '2026-09-14 14:42:08'),
(8, 'Edmark Lupiga', 'edmarklupiga@gmail.com', '$2y$10$T93ovtW0Bl4ARXzX9V0.nu6IndngDo3VJkSro8/K6lKpBxNXOsfoO', 'customer', '2026-10-01 00:27:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_reservation_dates` (`truck_id`,`start_date`,`end_date`,`status`);

--
-- Indexes for table `trucks`
--
ALTER TABLE `trucks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `truck_code` (`truck_code`),
  ADD UNIQUE KEY `plate_number` (`plate_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `trucks`
--
ALTER TABLE `trucks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`truck_id`) REFERENCES `trucks` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
