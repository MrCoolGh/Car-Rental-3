-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2025 at 02:09 PM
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
-- Database: `carrental`
--

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `car_name` varchar(100) NOT NULL,
  `year` int(11) NOT NULL,
  `transmission` enum('automatic','manual') NOT NULL,
  `num_people` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `main_photo` varchar(255) NOT NULL,
  `gallery_photo_1` varchar(255) DEFAULT NULL,
  `gallery_photo_2` varchar(255) DEFAULT NULL,
  `gallery_photo_3` varchar(255) DEFAULT NULL,
  `gallery_photo_4` varchar(255) DEFAULT NULL,
  `gallery_photo_5` varchar(255) DEFAULT NULL,
  `gallery_photo_6` varchar(255) DEFAULT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `car_mileage` int(11) NOT NULL,
  `fuel_type` enum('petrol','electric','diesel','hybrid') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_hidden` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `car_name`, `year`, `transmission`, `num_people`, `description`, `main_photo`, `gallery_photo_1`, `gallery_photo_2`, `gallery_photo_3`, `gallery_photo_4`, `gallery_photo_5`, `gallery_photo_6`, `price_per_day`, `car_mileage`, `fuel_type`, `created_at`, `is_hidden`) VALUES
(8, 'ksksksksksk', 2025, 'automatic', 1, 'we', 'uploads/cars/main_685751f0d1be7_Screenshot 2025-06-21 005706.jpg', 'uploads/cars/gallery0_685751f0d1dd1_Screenshot 2025-06-21 223927.jpg', NULL, NULL, NULL, NULL, NULL, 65.00, 4, 'hybrid', '2025-06-22 00:44:32', 0),
(9, 'Toyota Yaris', 2025, 'automatic', 3, '333', 'uploads/cars/main_68575534a9afc_Screenshot 2025-06-21 223753.jpg', 'uploads/cars/gallery0_68575534a9d58_Screenshot 2025-06-21 223753.jpg', NULL, NULL, NULL, NULL, NULL, 32.00, 33, 'hybrid', '2025-06-22 00:58:28', 0);

-- --------------------------------------------------------

--
-- Table structure for table `car_reservations`
--

CREATE TABLE `car_reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `car_id` int(11) NOT NULL,
  `pick_up_location` varchar(255) NOT NULL,
  `pick_up_date` date NOT NULL,
  `pick_up_time` time NOT NULL,
  `drop_off_date` date NOT NULL,
  `drop_off_time` time NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `car_reservations`
--

INSERT INTO `car_reservations` (`id`, `user_id`, `car_id`, `pick_up_location`, `pick_up_date`, `pick_up_time`, `drop_off_date`, `drop_off_time`, `note`, `created_at`, `updated_at`, `status`) VALUES
(8, 25, 9, 'office', '2025-06-19', '00:43:00', '2025-06-27', '14:43:00', 'fffsddd', '2025-06-22 03:50:07', '2025-06-22 06:06:52', 'approved'),
(9, 51, 8, 'Accra', '2025-06-23', '12:12:00', '2025-06-23', '12:43:00', 'Come and see me now', '2025-06-22 06:02:08', '2025-06-22 06:06:49', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `user_type` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `phone`, `password`, `profile_photo`, `user_type`, `created_at`) VALUES
(25, 'Kwamena', 'Dwamena', 'pd855000@gmail.com', '0543877778', '$2y$10$X4dNlzy.Q9UUuI5kJEyK6uJTI1lb3pmsJclc69b4OQGIQhU.uVany', 'assets/images/profiles/profile_68579d1da6a425.55243721.jpg', 'admin', '2025-06-21 21:58:18'),
(46, 'Fatima', 'Ibrahim', 'fjssbfkvsm@gmail.com', '0534453781', '$2y$10$Dd2nes4sQI7S5dkdt24FgeNmALZD3QPvqnMg0q/4..d6gwDMXynsm', '', 'admin', '2025-06-22 06:57:46'),
(51, 'ABDUL-BASIT', 'TOYIBU', 'zaidabasit88@gmail.com', '0245983957', '$2y$10$7w7TMcePxnXPXFnv.i0qb.i5GwazVyQc/wphAGGvgJImlrR0XLEAG', 'assets/images/profiles/profile_68579c0dc1b296.78570503.jpg', 'customer', '2025-06-22 07:02:46'),
(52, 'COMFORT', 'DENKYI', 'comfortdenkyi855@gmail.com', '0543877778', '$2y$10$Sdyq5oil5Yg3TItPHVaGs.FBlm/oij2ZjNuDU8WchqhR8Bz91aRHS', 'assets/images/profiles/profile_68579e1c414088.76310546.jpg', 'customer', '2025-06-22 06:09:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `car_reservations`
--
ALTER TABLE `car_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_reservation_user` (`user_id`),
  ADD KEY `fk_reservation_car` (`car_id`);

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
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `car_reservations`
--
ALTER TABLE `car_reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `car_reservations`
--
ALTER TABLE `car_reservations`
  ADD CONSTRAINT `fk_reservation_car` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reservation_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
