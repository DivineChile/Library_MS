-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 11, 2025 at 07:24 PM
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
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password`, `created_at`) VALUES
(5, 'admin', 'admin@gmail.com', '$2y$10$G2.zWnbl7KGONzD3pJibQuboIKstuNcOZe7DMht8RyLYXvEdlgQgi', '2025-08-09 08:25:30');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `category` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `added_by` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `category`, `quantity`, `added_by`, `created_at`) VALUES
(1, 'Atomic Habits', 'James Clear', '9780735211292', 'Self-help', 9, 'admin', '2025-08-07 17:45:11'),
(2, 'The Pragmatic Programmer', 'Andrew Hunt', '9780201616224', 'Programming', 6, 'admin', '2025-08-07 17:45:11'),
(3, 'Clean Code', 'Robert C. Martin', '9780132350884', 'Programming', 6, 'admin', '2025-08-07 17:45:11'),
(4, 'Rich Dad Poor Dad', 'Robert Kiyosaki', '9781612680194', 'Finance', 13, 'admin', '2025-08-07 17:45:11'),
(5, 'Think and Grow Rich', 'Napoleon Hill', '9780449214923', 'Motivational', 8, 'admin', '2025-08-07 17:45:11'),
(6, 'Deep Work', 'Cal Newport', '9781455586691', 'Productivity', 6, 'admin', '2025-08-07 17:45:11'),
(8, 'The Psychology of Money', 'Morgan Housel', '9780857197689', 'Finance', 10, 'admin', '2025-08-07 17:45:11'),
(9, 'Cracking the Coding Interview', 'Gayle Laakmann McDowell', '9780984782857', 'Programming', 7, 'admin', '2025-08-07 17:45:11'),
(10, 'The Alchemist', 'Paulo Coelho', '9780061122415', 'Fiction', 15, 'admin', '2025-08-07 17:45:11');

-- --------------------------------------------------------

--
-- Table structure for table `borrowed_books`
--

CREATE TABLE `borrowed_books` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('pending','borrowed','returned','cancelled') NOT NULL,
  `request_status` enum('pending','approved','declined') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowed_books`
--

INSERT INTO `borrowed_books` (`id`, `user_id`, `book_id`, `borrow_date`, `due_date`, `return_date`, `status`, `request_status`) VALUES
(1, 1, 2, '2025-08-10', '2025-08-24', '2025-08-10', 'returned', 'approved'),
(2, 1, 4, '2025-08-10', '2025-08-24', '2025-08-10', 'returned', 'approved'),
(3, 2, 3, '2025-08-10', '2025-08-24', NULL, 'borrowed', 'approved'),
(4, 1, 8, '2025-08-10', '2025-08-24', '2025-08-10', 'returned', 'approved'),
(5, 1, 1, '2025-08-10', '2025-08-24', '2025-08-10', 'returned', 'approved'),
(6, 1, 9, '2025-08-10', '2025-08-24', '2025-08-10', 'returned', 'approved'),
(7, 1, 10, '2025-08-10', '2025-08-24', NULL, 'borrowed', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `fines`
--

CREATE TABLE `fines` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `borrow_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('unpaid','paid') DEFAULT 'unpaid',
  `issued_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `paid_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `school` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `matric_no` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `school`, `department`, `matric_no`, `email`, `password`, `created_at`, `status`) VALUES
(1, 'Chile Divine Chigere', 'School of Applied Sciences', 'Computer Science', '2024/HND2/COMP/003', 'divinechile16@gmail.com', '$2y$10$jC8jrBA2hInB.SqEZa17k.dqprIPs6WSKuL1I8bSNElfmHTYtHf26', '2025-08-07 19:19:56', 'active'),
(2, 'John Doe', 'School of Engineering', 'Electrical and Electronics', '2024/HND2/COMP/001', 'divinechile19@gmail.com', '$2y$10$alYRUHhJLW/fxvm8C7NnS.YKfgs9g.6tU1jQw9z01seukAmiCCoRK', '2025-08-08 09:49:27', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`email`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `fines`
--
ALTER TABLE `fines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matric_no` (`matric_no`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `fines`
--
ALTER TABLE `fines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD CONSTRAINT `borrowed_books_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrowed_books_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
