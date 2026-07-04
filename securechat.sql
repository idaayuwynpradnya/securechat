-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 04, 2026 at 03:05 AM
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
-- Database: `securechat`
--

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender` varchar(100) DEFAULT NULL,
  `receiver` varchar(100) DEFAULT NULL,
  `plaintext` text DEFAULT NULL,
  `ciphertext` text DEFAULT NULL,
  `aes_key` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `file_name` text DEFAULT NULL,
  `file_type` text DEFAULT NULL,
  `file_cipher` longtext DEFAULT NULL,
  `is_read` int(11) DEFAULT 0,
  `is_delivered` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender`, `receiver`, `plaintext`, `ciphertext`, `aes_key`, `created_at`, `file_name`, `file_type`, `file_cipher`, `is_read`, `is_delivered`) VALUES
(29, 'mitak', 'cintata', 'halo', 'h9BUJeVXYt8Juh+ufvwmEg==', 'df35a6b5d570abf8c3363442de45789f', '2026-07-01 07:09:17', '', '', '', 0, 1),
(30, 'mitak', 'cintata', 'hallo', 'JGGCHHf9Vm87GXdwWzDmmw==', 'a069ad15d2df6752577290e76882848f', '2026-07-03 14:39:41', '', '', '', 0, 1),
(31, 'Citra', 'Bunga', 'Hello', 'GI9x8gxKrX+HZwBhzdzW8Q==', '3121d765497604512cca314e2661e092', '2026-07-03 15:59:43', '', '', '', 1, 1),
(32, 'Bunga', 'Citra', 'hii!! how are u?', '1nz04xcfQmN8qrS+Pz0M3OK+f79yMRyKrFnpkfm/JhQ=', '12d59b591d985afc745b7217f62cd961', '2026-07-03 16:00:35', '', '', '', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `is_online` int(11) DEFAULT 0,
  `last_typing` datetime DEFAULT NULL,
  `last_seen` datetime DEFAULT NULL,
  `typing_to` varchar(100) DEFAULT NULL,
  `display_name` varchar(100) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `is_online`, `last_typing`, `last_seen`, `typing_to`, `display_name`, `photo`) VALUES
(9, 'Bunga', '$2y$10$gs0PWrOiECNsMKRlGpvIOuKeniDOjGdluKb05xF5DmydMaTPoeqpK', 0, NULL, '2026-07-04 07:59:14', '', 'Bunga', '1783126641_Bunga.webp'),
(10, 'Citra', '$2y$10$lVocRTKXZUoVVeCx7CL3LeNeJhlmb3QHV45hJklXZnozs0Q1hExeq', 0, NULL, '2026-07-03 23:01:26', '', 'Citra', '1783094373_Citra.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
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
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
