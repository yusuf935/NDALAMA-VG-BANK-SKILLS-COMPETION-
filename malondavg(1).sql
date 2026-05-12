-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 24, 2025 at 10:58 AM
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
-- Database: `malondavg`
--

-- --------------------------------------------------------

--
-- Table structure for table `loan`
--

CREATE TABLE `loan` (
  `id` int(11) NOT NULL,
  `member_id` int(255) NOT NULL,
  `amount` int(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan`
--

INSERT INTO `loan` (`id`, `member_id`, `amount`, `created_at`) VALUES
(2, 8, 12345, '2025-10-23 06:48:48'),
(3, 11, 123300, '2025-10-24 00:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `n_id` int(255) NOT NULL,
  `phone` int(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `name`, `n_id`, `phone`, `status`, `date`) VALUES
(8, 'john', 29789, 939946499, 'active', '2025-10-23 06:41:52'),
(9, 'Jane Doe', 16757, 883789795, 'active', '2025-10-23 07:27:45'),
(10, 'sam', 37689, 888136795, 'active', '2025-10-23 07:36:25'),
(11, 'mary', 25697, 178111223, 'active', '2025-10-23 07:37:07'),
(12, 'yusuf', 58994, 899711437, 'active', '2025-10-23 07:37:20'),
(13, 'River Pace', 65992, 2147483647, 'active', '2025-10-23 07:38:05'),
(15, 'Kaleb Hardy', 14567, 892896682, 'active', '2025-10-23 07:38:53'),
(16, 'yusuf', 21474, 812345676, 'active', '2025-10-24 00:22:28');

-- --------------------------------------------------------

--
-- Table structure for table `shares`
--

CREATE TABLE `shares` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shares`
--

INSERT INTO `shares` (`id`, `member_id`, `amount`, `created_at`) VALUES
(4, 8, 1234, '2025-10-23 06:47:04'),
(5, 9, 12346, '2025-10-23 07:28:10'),
(6, 10, 12000, '2025-10-24 00:24:45'),
(7, 10, 1000, '2025-10-24 00:28:08'),
(8, 12, 16798, '2025-10-24 00:29:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `n_id` int(255) NOT NULL,
  `phone` int(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `n_id`, `phone`, `password`, `created_at`) VALUES
(1, 'Treasure', 0, 988188242, '$2y$10$z6yItYoyDHFuLX3fNT.pPuURVR6EAckNqkVW/4hY9/LIpZMKyY/SW', '2025-10-23 00:09:03'),
(4, 'treasure2', 12345, 999, '$2y$10$FZwyKozblVQ7R/6zigXF8ehsG3.rS035XLxSQftqvCGAV7R9YwZUO', '2025-10-24 00:35:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `loan`
--
ALTER TABLE `loan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shares`
--
ALTER TABLE `shares`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `loan`
--
ALTER TABLE `loan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `shares`
--
ALTER TABLE `shares`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
