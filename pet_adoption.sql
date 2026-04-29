-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 03:54 PM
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
-- Database: `pet_adoption`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Admin_id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Admin User', 'admin@pethaven.com', 'admin123', '2025-11-22 07:55:05');

-- --------------------------------------------------------

--
-- Table structure for table `admin_settings`
--

CREATE TABLE `admin_settings` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_settings`
--

INSERT INTO `admin_settings` (`id`, `name`, `email`, `password`, `updated_at`) VALUES
(1, 'Admin User', 'admin@pethaven.com', 'admin123', '2025-11-22 07:55:05');

-- --------------------------------------------------------

--
-- Table structure for table `adoption_requests`
--

CREATE TABLE `adoption_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `preferred_pet` varchar(50) NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adoption_requests`
--

INSERT INTO `adoption_requests` (`id`, `user_id`, `phone`, `address`, `preferred_pet`, `reason`, `status`, `submitted_at`) VALUES
(1, 1, '0303 6756445', 'VPO Adhi Kot,Tehsil Noorpur Thal', 'dog', 'I love pets', 'pending', '2025-11-22 08:01:16'),
(2, 2, '345678899', 'vhjjjjj jjjjj', 'Parrot', 'hhhhhhhhhh', 'pending', '2025-11-22 10:07:11'),
(3, 2, '6677888', 'hhhhhhhhhhhhhhhhhhhhhh', 'cat', 'jjjltrdstttgg', 'pending', '2025-11-22 10:43:57'),
(4, 2, '888888888888', 'ajjajsjsusususu', 'dog', 'aahjsksns  s s  s s', 'pending', '2025-11-22 11:07:31'),
(5, 2, '888888888888', 'ajjajsjsusususu', 'dog', 'aahjsksns  s s  s s', 'pending', '2025-11-22 11:07:51'),
(6, 3, '0303 6756445', 'hhhhhhhhhhhhhh', 'Parrot', 'hhhhhhhhhhhhhhhhh', 'pending', '2025-11-22 11:20:59'),
(7, 6, '03076789567', 'VPO malik ailakh', 'cat', 'nnnnnnnnnnnnnnnnnn', 'pending', '2025-12-05 06:44:54'),
(8, 7, '0303 6756445', 'hhhsfffffhaff', 'Parrot', 'ttttyyyyttttt', 'pending', '2025-12-05 07:15:30'),
(9, 8, '7888823526645', 'hahhhhh', 'cat', 'rimshamalik', 'pending', '2025-12-05 07:48:17');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `applicant_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `pet_type` varchar(50) NOT NULL,
  `pet_name` varchar(100) DEFAULT NULL,
  `experience` text DEFAULT NULL,
  `reason` text NOT NULL,
  `housing_type` varchar(50) NOT NULL,
  `has_other_pets` varchar(10) DEFAULT 'no',
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `pet_name` varchar(100) NOT NULL,
  `pet_age` int(11) NOT NULL,
  `pet_type` varchar(50) NOT NULL,
  `pet_gender` enum('Male','Female') NOT NULL,
  `pet_image` varchar(255) NOT NULL,
  `pet_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `pet_name`, `pet_age`, `pet_type`, `pet_gender`, `pet_image`, `pet_description`, `created_at`) VALUES
(1, 'Max', 2, 'Dog', 'Male', 'images/pet7.jpeg', 'Friendly Labrador who loves to play', '2025-11-22 07:55:05'),
(2, 'Luna', 1, 'Cat', 'Female', 'images/pet17.jpeg', 'Calm Persian cat, perfect for apartments', '2025-11-22 07:55:05'),
(3, 'Sky', 1, 'Bird', 'Male', 'images/pet31.jpeg', 'Colorful parrot that can mimic sounds', '2025-11-22 07:55:05');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `question` text NOT NULL,
  `admin_reply` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `user_email`, `question`, `admin_reply`, `submitted_at`) VALUES
(1, 'admin@pethaven.com', 'In how much time,you will answer me', NULL, '2025-11-22 10:05:50'),
(2, 'admin@pethaven.com', 'ggg', NULL, '2025-11-22 11:19:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Malik T', 'tisgd2000@gmail.com', '$2y$10$pe.oMAhsnOvGvbThj3DASOZ1Do7fQfUK6inB51gU06AbKDgBpeHra', 'user', '2025-11-22 07:59:52'),
(2, '3840149789415', 'rimshaqaisarbscs@gmail.com', '$2y$10$XQtu6XyTv5D5no0NFvomse.vx0qedyRhHsQgKaNqG9sxZPmXZPQiO', 'user', '2025-11-22 10:05:23'),
(3, 'Bismillah', 'rimshamalik@gmail.com', '$2y$10$CCJFonz26nQ5iuf7IXxzFemT/BAdOkPip2FVUWDG4UTp6tnCjrjvq', 'user', '2025-11-22 11:19:22'),
(6, 'malik Asim', 'rmalikasim@gmail.cm', '$2y$10$HheTYjMqeU0mOzeRYvOIXe8uxOpILZgc3RqQJE8udtKk0uv0schE.', 'user', '2025-12-05 06:43:38'),
(7, 'Malikfani', 'fanijani@gmail.com', '$2y$10$TYFYkb3/Z0gcr8M/VptlSeP4OSw3PBGmn/sgYv3M7ers7q3tQAlAa', 'user', '2025-12-05 07:14:56'),
(8, 'Malik Farooq', 'malikfarooq@gmail.com', '$2y$10$QRwD0oQKJVCjRtGEjWP6/uDJ/St431AAAJBFXj2uoW/tau1UVYO4m', 'user', '2025-12-05 07:47:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_settings`
--
ALTER TABLE `admin_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `Admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_settings`
--
ALTER TABLE `admin_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  ADD CONSTRAINT `adoption_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`ID`);

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
