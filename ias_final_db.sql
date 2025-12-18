-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2025 at 11:37 AM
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
-- Database: `ias_final_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `log_id` int(11) UNSIGNED NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_fullname` varchar(100) NOT NULL,
  `role` enum('Admin','Regular') NOT NULL,
  `action` varchar(50) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`log_id`, `timestamp`, `user_fullname`, `role`, `action`, `description`) VALUES
(1, '2025-12-15 19:47:00', 'System', 'Admin', 'Setup', 'Database tables and initial user accounts created.'),
(2, '2025-12-15 19:47:34', 'Marymae Admin', 'Admin', 'Logout', 'User logged out successfully'),
(3, '2025-12-15 19:47:54', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(4, '2025-12-15 19:48:00', 'MARYMAE GATULAY', 'Admin', 'Enable User', 'Enabled account for user: em_user (Reset from Locked/Disabled)'),
(5, '2025-12-15 19:48:23', 'MARYMAE GATULAY', 'Admin', 'Add User', 'Added new user: daniella18'),
(6, '2025-12-15 20:02:40', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(7, '2025-12-15 20:03:00', 'MARYMAE GATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(8, '2025-12-15 20:03:10', 'Em Employee', 'Regular', 'Login', 'User logged in successfully'),
(9, '2025-12-16 02:47:53', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(10, '2025-12-16 10:21:07', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(11, '2025-12-16 10:51:13', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(12, '2025-12-17 01:53:05', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(13, '2025-12-17 01:54:09', 'MARYMAE GATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(14, '2025-12-17 01:54:55', 'Em Employee', 'Regular', 'Login', 'User logged in successfully'),
(15, '2025-12-17 01:59:19', 'Em Employee', 'Regular', 'Logout', 'User logged out successfully'),
(16, '2025-12-17 01:59:47', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(17, '2025-12-17 02:03:28', 'MARYMAE GATULAY', 'Admin', 'Edit User', 'Updated user ID: 3'),
(18, '2025-12-17 02:35:15', 'MARYMAE GATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(19, '2025-12-17 03:10:21', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(20, '2025-12-17 03:10:42', 'MARYMAE GATULAY', 'Admin', 'Edit User', 'Updated user ID: 3'),
(21, '2025-12-17 03:10:49', 'MARYMAE GATULAY', 'Admin', 'Reset User', 'Reset password for user: daniella18. (New Password: CtHQxB1AMibA)'),
(22, '2025-12-17 03:11:17', 'MARYMAE GATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(23, '2025-12-17 03:11:36', 'DANIELLA AGUS', 'Regular', 'Login', 'User logged in successfully'),
(24, '2025-12-17 03:13:40', 'DANIELLA AGUS', 'Regular', 'Change Password', 'Successfully changed password'),
(25, '2025-12-17 03:14:36', 'MARYMAE GATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(26, '2025-12-17 03:14:52', 'MARYMAE GATULAY', 'Admin', 'Edit User', 'Updated user ID: 1'),
(27, '2025-12-17 03:15:16', 'MARYMAE GATULAY', 'Admin', 'Edit User', 'Updated user ID: 3'),
(28, '2025-12-17 03:15:18', 'MARYMAE GATULAY', 'Admin', 'Enable User', 'Enabled account for user: daniella18 (Reset from Locked/Disabled)'),
(29, '2025-12-17 03:17:06', 'MARYMAE GATULAY', 'Admin', 'Add User', 'Added new user: nicole34'),
(30, '2025-12-17 03:17:21', 'MARYMAE GATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(31, '2025-12-17 03:17:40', 'NICOLE ESTRABO', 'Regular', 'Login', 'User logged in successfully'),
(32, '2025-12-17 03:20:17', 'NICOLE ESTRABO', 'Regular', 'Logout', 'User logged out successfully'),
(33, '2025-12-17 03:21:26', 'Em Employee', 'Regular', 'Login', 'User logged in successfully'),
(34, '2025-12-17 03:21:39', 'Em Employee', 'Regular', 'Logout', 'User logged out successfully'),
(35, '2025-12-17 03:21:53', 'DANIELLA AGUS', 'Admin', 'Login', 'Admin logged in successfully'),
(36, '2025-12-17 03:22:05', 'DANIELLA AGUS', 'Admin', 'Edit User', 'Updated user ID: 2'),
(37, '2025-12-17 03:22:09', 'DANIELLA AGUS', 'Admin', 'Logout', 'User logged out successfully'),
(38, '2025-12-17 03:22:18', 'Em Employee', 'Regular', 'Login', 'User logged in successfully'),
(39, '2025-12-17 03:23:45', 'Em Employee', 'Regular', 'Add Employee', 'Added new employee record: JOSHUA CATULAY (E2025-03)'),
(40, '2025-12-17 07:38:11', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(41, '2025-12-17 07:43:11', 'System Administrator', 'Admin', 'Reset User', 'Reset password for user: nicole34. (New Password: zqWkqkAb1wAb)'),
(42, '2025-12-17 07:43:14', 'System Administrator', 'Admin', 'Reset User', 'Reset password for user: nicole34. (New Password: U8M1x41r5PbA)'),
(43, '2025-12-17 07:43:17', 'System Administrator', 'Admin', 'Reset User', 'Reset password for user: nicole34. (New Password: 6G50O1A3n6bS)'),
(44, '2025-12-17 07:43:21', 'System Administrator', 'Admin', 'Reset User', 'Reset password for user: nicole34. (New Password: bA1Min)qqA3y)'),
(45, '2025-12-17 08:31:49', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(46, '2025-12-17 08:58:44', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(47, '2025-12-17 09:00:14', 'MARYMAE CATULAY', 'Admin', 'Add User', 'Added new user: ashley62'),
(48, '2025-12-17 09:00:16', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(49, '2025-12-17 09:02:46', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(50, '2025-12-17 09:02:55', 'MARYMAE CATULAY', 'Admin', 'Enable User', 'Enabled account for user: ashley62 (Reset from Locked/Disabled)'),
(51, '2025-12-17 09:03:01', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(52, '2025-12-17 09:03:09', 'ashley', 'Regular', 'Login', 'User logged in successfully'),
(53, '2025-12-17 09:04:48', 'ashley', 'Regular', 'Change Password', 'Successfully changed password'),
(54, '2025-12-17 09:05:16', 'ashley', 'Regular', 'Login', 'User logged in successfully'),
(55, '2025-12-17 09:15:26', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(56, '2025-12-17 09:16:10', 'MARYMAE CATULAY', 'Admin', 'Add User', 'Added new user: trixie75'),
(57, '2025-12-17 09:16:24', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(58, '2025-12-17 09:23:16', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(59, '2025-12-17 09:23:55', 'MARYMAE CATULAY', 'Admin', 'Add User', 'Added new user: roca63'),
(60, '2025-12-17 09:24:08', 'MARYMAE CATULAY', 'Admin', 'Disable User', 'Disabled account for user: ashley62'),
(61, '2025-12-17 09:24:17', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(62, '2025-12-17 09:25:12', 'roca grace', 'Regular', 'Login', 'User logged in successfully'),
(63, '2025-12-17 09:25:21', 'roca grace', 'Regular', 'Logout', 'User logged out successfully'),
(64, '2025-12-17 09:26:29', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(65, '2025-12-17 09:26:36', 'MARYMAE CATULAY', 'Admin', 'Enable User', 'Enabled account for user: roca63 (Reset from Locked/Disabled)'),
(66, '2025-12-17 09:59:24', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(67, '2025-12-17 10:00:30', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(68, '2025-12-17 10:03:00', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(69, '2025-12-17 10:03:16', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(70, '2025-12-17 10:03:50', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(71, '2025-12-17 10:04:24', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(72, '2025-12-17 10:06:33', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(73, '2025-12-17 10:10:36', 'MARYMAE CATULAY', 'Admin', 'Add User', 'Added new user: andrew28'),
(74, '2025-12-17 10:11:03', 'MARYMAE CATULAY', 'Admin', 'Add User', 'Added new user: andie11'),
(75, '2025-12-17 10:11:24', 'MARYMAE CATULAY', 'Admin', 'Add User', 'Added new user: andrea97'),
(76, '2025-12-17 10:12:06', 'MARYMAE CATULAY', 'Admin', 'Add User', 'Added new user: andrei31'),
(77, '2025-12-17 10:13:03', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(78, '2025-12-17 10:13:24', 'andrei', 'Regular', 'Login', 'User logged in successfully'),
(79, '2025-12-17 10:15:11', 'andrei', 'Regular', 'Change Password', 'Successfully changed password'),
(80, '2025-12-17 10:15:23', 'andrei', 'Regular', 'Login', 'User logged in successfully'),
(81, '2025-12-17 10:18:01', 'andrei', 'Regular', 'Logout', 'User logged out successfully'),
(82, '2025-12-17 10:18:20', 'andrea', 'Regular', 'Login', 'User logged in successfully'),
(83, '2025-12-17 10:18:47', 'andrea', 'Regular', 'Logout', 'User logged out successfully'),
(84, '2025-12-17 10:20:12', 'andie', 'Admin', 'Login', 'Admin logged in successfully'),
(85, '2025-12-17 10:20:17', 'andie', 'Admin', 'Enable User', 'Enabled account for user: andrei31 (Reset from Locked/Disabled)'),
(86, '2025-12-17 10:20:22', 'andie', 'Admin', 'Logout', 'User logged out successfully'),
(87, '2025-12-17 10:21:53', 'andie', 'Admin', 'Login', 'Admin logged in successfully'),
(88, '2025-12-17 10:22:05', 'andie', 'Admin', 'Enable User', 'Enabled account for user: andrei31 (Reset from Locked/Disabled)'),
(89, '2025-12-17 10:22:07', 'andie', 'Admin', 'Logout', 'User logged out successfully'),
(90, '2025-12-17 10:23:10', 'andrei', 'Regular', 'Login', 'User logged in successfully'),
(91, '2025-12-17 12:01:09', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(92, '2025-12-17 12:01:52', 'MARYMAE CATULAY', 'Admin', 'Add User', 'Added new user: balot41'),
(93, '2025-12-17 12:02:25', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully'),
(94, '2025-12-17 12:05:20', 'MARYMAE CATULAY', 'Admin', 'Login', 'Admin logged in successfully'),
(95, '2025-12-17 12:05:24', 'MARYMAE CATULAY', 'Admin', 'Disable User', 'Disabled account for user: marymae_admin'),
(96, '2025-12-17 12:05:27', 'MARYMAE CATULAY', 'Admin', 'Logout', 'User logged out successfully');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `emp_id` int(11) UNSIGNED NOT NULL,
  `employee_number` varchar(20) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `department` varchar(50) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `hired_date` date DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`emp_id`, `employee_number`, `fullname`, `department`, `position`, `hired_date`, `contact`, `address`, `created_at`) VALUES
(1, 'E2025-001', 'MARYMAE GATULAY', 'IT Department', 'System Administrator', '2025-01-01', '09171234567', 'Quezon City, Philippines', '2025-12-15 19:47:00'),
(2, 'E2025-002', 'Em Employee', 'HR Department', 'HR Staff', '2025-02-15', '09987654321', 'Makati City, Philippines', '2025-12-15 19:47:00'),
(3, 'E2025-03', 'JOSHUA CATULAY', 'MARKETING DEPARTMENT', 'SALES', '2004-12-20', '09874589632', '73 BRGY TONDO MANILA CITY', '2025-12-17 03:23:45');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(6) UNSIGNED NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Regular') NOT NULL DEFAULT 'Regular',
  `permissions` varchar(255) DEFAULT 'View',
  `status` enum('Active','Locked','Disabled') NOT NULL DEFAULT 'Active',
  `failed_attempts` int(2) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `username`, `password`, `role`, `permissions`, `status`, `failed_attempts`, `created_at`) VALUES
(1, 'MARYMAE CATULAY', 'marymae@admin.ph', 'marymae_admin', 'Marymae@2025', 'Admin', 'Add,Edit,View', 'Disabled', 0, '2025-12-15 19:47:00'),
(12, 'balot', 'balot@gmail.com', 'balot41', 'GbMuEKSA81', 'Regular', 'View', 'Locked', 3, '2025-12-17 12:01:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`emp_id`),
  ADD UNIQUE KEY `employee_number` (`employee_number`);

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
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `log_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `emp_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
