-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2025 at 11:17 PM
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
-- Database: `health_records`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `appointment_date` datetime DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `status`) VALUES
(2, 5, 2, '2025-10-28 15:22:00', 'Scheduled');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_role` varchar(50) NOT NULL,
  `action` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `user_role`, `action`, `ip_address`, `created_at`) VALUES
(1, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 07:36:03'),
(2, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 07:36:59'),
(3, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 07:38:29'),
(4, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 07:45:51'),
(5, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 07:48:53'),
(6, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 07:49:41'),
(7, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 07:59:25'),
(8, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 07:59:53'),
(9, 1, 'admin', 'Sent message to user_id=2', '::1', '2025-11-07 08:00:06');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialization`, `phone`, `email`) VALUES
(1, 'Dr. John Doe', 'Cardiology', '0712345678', 'dr.john@example.com');

-- --------------------------------------------------------

--
-- Table structure for table `drugs`
--

CREATE TABLE `drugs` (
  `id` int(11) NOT NULL,
  `drug_name` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `reorder_level` int(11) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `date_added` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drugs`
--

INSERT INTO `drugs` (`id`, `drug_name`, `category`, `quantity`, `reorder_level`, `expiry_date`, `unit_price`, `date_added`) VALUES
(2, 'Ipbrufen', 'Pain killer', 4, 2, '0000-00-00', 600.00, '2025-11-06 11:27:58'),
(4, 'Ipbrufen', 'Pain killer', 5, 1, '0000-00-00', 500.00, '2025-11-06 11:33:56'),
(5, 'Ipbrufen', 'Pain killer', 3, 1, '0000-00-00', 400.00, '2025-11-07 11:28:12'),
(6, 'Ipbrufen', 'Pain killer', 12, 1, '0000-00-00', 100.00, '2025-11-07 11:32:03');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `drug_name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `reorder_level` int(11) DEFAULT 10,
  `expiry_date` date DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `added_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lab_results`
--

CREATE TABLE `lab_results` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `test_name` varchar(100) DEFAULT NULL,
  `findings` text DEFAULT NULL,
  `date_tested` datetime DEFAULT current_timestamp(),
  `technician_name` varchar(100) DEFAULT NULL,
  `status` enum('Pending','Completed') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lab_tests`
--

CREATE TABLE `lab_tests` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `patient_name` varchar(100) DEFAULT NULL,
  `test_type` varchar(100) DEFAULT NULL,
  `test_results` text DEFAULT NULL,
  `requested_by` varchar(100) DEFAULT NULL,
  `status` enum('Pending','Completed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `result_file` varchar(255) DEFAULT NULL,
  `completed_by` varchar(100) DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lab_tests`
--

INSERT INTO `lab_tests` (`id`, `patient_id`, `patient_name`, `test_type`, `test_results`, `requested_by`, `status`, `created_at`, `result_file`, `completed_by`, `completed_at`) VALUES
(1, NULL, 'Chege Erastus', 'Covid', NULL, 'Jane Lab', 'Completed', '2025-11-04 08:03:06', 'results/1762243625_2018j.pdf', 'Jane Lab', '2025-11-04 11:07:05'),
(2, NULL, 'Chege Erastus', 'Covid', NULL, 'Jane Lab', 'Pending', '2025-11-04 11:24:58', NULL, NULL, NULL),
(3, NULL, 'Dennis Mukita', 'Covid', NULL, 'Jane Lab', 'Pending', '2025-11-04 11:25:11', NULL, NULL, NULL),
(4, NULL, 'Chege Erastus', 'Covid', NULL, 'Jane Lab', 'Completed', '2025-11-04 11:25:28', 'results/1762504562_health_records.pdf', 'Jane Lab', '2025-11-07 11:36:02'),
(5, NULL, 'dit', 'HIV', NULL, 'Jane Lab', 'Pending', '2025-11-04 11:34:10', NULL, NULL, NULL),
(6, NULL, 'dit', 'HIV', NULL, 'Jane Lab', 'Pending', '2025-11-04 11:34:26', NULL, NULL, NULL),
(7, NULL, 'Chege Erastus', 'HIV', NULL, 'Jane Lab', 'Completed', '2025-11-07 08:34:17', 'results/1762504598_health_records.pdf', 'Jane Lab', '2025-11-07 11:36:38'),
(8, NULL, 'regina', 'Covid', NULL, 'Jane Lab', 'Pending', '2025-11-07 10:04:07', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `prescription` text DEFAULT NULL,
  `visit_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `expiry_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sent_at` datetime DEFAULT current_timestamp(),
  `status` enum('unread','read') DEFAULT 'unread',
  `is_broadcast` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `sent_at`, `status`, `is_broadcast`) VALUES
(1, 12, 17, 'jhjgg', '2025-11-04 14:19:09', 'unread', 0),
(2, 12, 2, 'gg', '2025-11-04 14:19:42', 'unread', 0),
(3, 13, 2, 'bb', '2025-11-06 17:29:06', 'unread', 0),
(4, 13, 2, 'bb', '2025-11-06 17:32:18', 'unread', 0),
(5, 13, 2, 'bb', '2025-11-06 17:34:31', 'unread', 0),
(6, 13, 2, 'bb', '2025-11-06 17:37:07', 'unread', 0),
(20, 1, 2, 'rr', '2025-11-07 10:49:41', '', 0),
(21, 1, 2, 'rr', '2025-11-07 10:59:25', '', 0),
(22, 1, 2, 'rr', '2025-11-07 10:59:53', '', 0),
(23, 1, 2, 'rr', '2025-11-07 11:00:06', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `nurses`
--

CREATE TABLE `nurses` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `nurse_tasks`
--

CREATE TABLE `nurse_tasks` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `nurse_id` int(11) NOT NULL,
  `task_description` varchar(255) NOT NULL,
  `status` enum('Pending','Completed') DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `age` int(11) NOT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `assigned_doctor` varchar(100) DEFAULT NULL,
  `status` enum('Admitted','Not Admitted') DEFAULT 'Not Admitted',
  `admission_date` datetime DEFAULT current_timestamp(),
  `blood_pressure` varchar(10) DEFAULT NULL,
  `temperature` varchar(10) DEFAULT NULL,
  `pulse` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `full_name`, `gender`, `age`, `contact`, `assigned_doctor`, `status`, `admission_date`, `blood_pressure`, `temperature`, `pulse`) VALUES
(1, 'Peter Otieno', 'Male', 45, '0712345678', 'dr halima', '', '2025-10-09 10:08:49', NULL, NULL, NULL),
(2, 'Jane Wambui', 'Female', 29, '0723456789', 'Dr. John Mwangi', 'Admitted', '2025-10-09 10:08:49', NULL, NULL, NULL),
(3, 'Dennis Mukita', 'Male', 22, '0724361516', 'Dr. John Mwangi', '', '2025-10-09 09:22:41', NULL, NULL, NULL),
(4, 'Fabias Kabutu', 'Male', 70, '010101001', NULL, 'Not Admitted', '2025-10-09 13:13:37', NULL, NULL, NULL),
(5, 'Chege Erastus', 'Male', 45, '0724361516', 'dr Ayni', '', '2025-10-21 10:50:12', NULL, NULL, NULL),
(6, 'Fabias Kabutu', 'Male', 23, '0724361516', 'Dr. John Mwangi', 'Admitted', '2025-10-26 13:19:58', NULL, NULL, NULL),
(7, 'Chege Erastus', 'Male', 37, '0724361516', 'Dr. John Mwangi', 'Admitted', '2025-10-28 11:08:20', NULL, NULL, NULL),
(8, 'dit', 'Male', 21, '0724361516', 'Dr. John Mwangi', 'Admitted', '2025-10-28 15:05:52', NULL, NULL, NULL),
(9, 'cit', 'Male', 23, '0724361516', 'Dr. John Mwangi', 'Admitted', '2025-10-28 12:50:21', NULL, NULL, NULL),
(10, 'fozia', 'Female', 20, '0724361516', 'Dr. John Mwangi', 'Admitted', '2025-10-31 06:34:27', NULL, NULL, NULL),
(11, 'regina', 'Female', 26, '0724361516', 'Dr. John Mwangi', 'Admitted', '2025-11-07 10:50:30', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `nurse_id` int(11) DEFAULT NULL,
  `drug_name` varchar(255) DEFAULT NULL,
  `dosage` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Dispensed') DEFAULT 'Pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `patient_id`, `doctor_id`, `nurse_id`, `drug_name`, `dosage`, `status`, `created_at`) VALUES
(6, 1, 2, 4, 'Amoxicillin 500mg', 'Take 1 capsule three times daily after meals for 5 days.', 'Dispensed', '2025-11-04 10:41:23'),
(7, 2, 2, 5, 'Paracetamol 500mg', 'Take 2 tablets every 6 hours for fever.', 'Dispensed', '2025-11-02 10:41:23'),
(8, 3, 3, 5, 'Cetrizine 10mg', 'Take 1 tablet daily for 7 days.', 'Dispensed', '2025-11-03 10:41:23'),
(9, 4, 2, 6, 'Metformin 500mg', 'Take 1 tablet after breakfast and dinner.', 'Dispensed', '2025-11-01 10:41:23'),
(10, 5, 3, 4, 'Ibuprofen 200mg', 'Take 1 tablet every 8 hours for pain.', 'Dispensed', '2025-11-04 10:41:23');

-- --------------------------------------------------------

--
-- Table structure for table `records`
--

CREATE TABLE `records` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `diagnosis` text NOT NULL,
  `treatment` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `records`
--

INSERT INTO `records` (`id`, `patient_id`, `doctor_id`, `diagnosis`, `treatment`, `notes`, `created_at`) VALUES
(2, 3, 1, 'malaria', 'hhh', 'ftff', '2025-10-02 15:02:52'),
(3, 3, 1, 'mkg', 'fhgc', 'tdydy', '2025-10-02 15:05:23'),
(4, 2, 1, 'kh', 'rds', 'tstx', '2025-10-02 15:13:53');

-- --------------------------------------------------------

--
-- Table structure for table `test_types`
--

CREATE TABLE `test_types` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_types`
--

INSERT INTO `test_types` (`id`, `name`, `created_at`) VALUES
(1, 'HIV', '2025-11-04 11:00:47'),
(2, 'Covid', '2025-11-04 11:00:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','nurse','pharmacist','lab_technician') NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','suspended') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `name`, `email`, `specialization`, `department`, `contact`, `created_at`, `status`) VALUES
(1, 'admin', '1234', 'admin', 'System Admin', 'admin@hospital.com', NULL, 'Administration', '0700000000', '2025-10-09 07:07:32', 'active'),
(2, 'dr.john', '1234', 'doctor', 'Dr. John Mwangi', 'john@gmail.com', 'General Physician', 'Medical', '0711222333', '2025-10-09 07:07:32', 'active'),
(3, 'nurse.anne', '1234', 'nurse', 'Nurse Anne', 'anne@hospital.com', NULL, 'Nursing', '0722333444', '2025-10-09 07:07:32', 'suspended'),
(12, 'pharma1', '1234', 'pharmacist', 'John Chemist', 'pharma@hospital.com', NULL, 'Pharmacy', NULL, '2025-10-28 14:27:24', 'active'),
(13, 'labtech1', '1234', 'lab_technician', 'Jane Lab', 'lab@hospital.com', NULL, 'Laboratory', NULL, '2025-10-28 14:27:24', 'active'),
(14, 'dr mercy', '12345', 'doctor', 'dr mercy', 'drmercy@gmail.com', NULL, NULL, NULL, '2025-10-31 05:43:56', 'active'),
(15, 'dr halima', '273346', 'doctor', 'dr halima', 'drhalima@gmail.com', NULL, NULL, NULL, '2025-10-31 05:46:36', 'active'),
(16, 'dr kulmy', '273346', 'doctor', 'dr kulmy', 'drkulmy@gmail.com', NULL, NULL, NULL, '2025-10-31 05:47:22', 'active'),
(17, 'dr Ayni', '12345', 'doctor', 'dr Ayni', 'drayni254@gmail.com', NULL, NULL, NULL, '2025-10-31 05:48:46', 'suspended'),
(19, 'nurse unice', '12345', 'nurse', 'nurse unice', 'eunice254@gmail.com', NULL, NULL, NULL, '2025-10-31 05:53:27', 'active'),
(20, 'nurse wendy', '12345', 'nurse', 'nurse wendy', 'nurse254@gmail.com', NULL, NULL, NULL, '2025-10-31 05:54:29', 'active'),
(23, 'nurse jane', '12345', 'nurse', 'nurse jane', 'jane@gmail.com', NULL, NULL, NULL, '2025-10-31 05:57:46', 'active'),
(24, 'nurse neila', '12345', 'nurse', 'nurse neila', 'nurse@gmail.com', NULL, NULL, NULL, '2025-10-31 06:01:47', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `vitals`
--

CREATE TABLE `vitals` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `temperature` decimal(5,2) DEFAULT NULL,
  `blood_pressure` varchar(20) DEFAULT NULL,
  `pulse_rate` int(11) DEFAULT NULL,
  `respiration_rate` int(11) DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `recorded_by` varchar(100) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vitals`
--

INSERT INTO `vitals` (`id`, `patient_id`, `temperature`, `blood_pressure`, `pulse_rate`, `respiration_rate`, `weight`, `recorded_by`, `recorded_at`) VALUES
(1, 3, 32.00, '120/80', 45, 23, 45.00, 'mary', '2025-10-09 07:25:21'),
(2, 7, 39.00, '120/80', 5, 67, 70.00, 'Nurse Anne', '2025-10-28 10:11:02'),
(3, 3, 32.00, '100', 43, 12, 65.00, 'Nurse Anne', '2025-10-28 11:48:27'),
(4, 10, 32.00, '120/80', 21, 23, 68.00, 'Dr. John Mwangi', '2025-10-31 03:36:18'),
(5, 11, 20.00, '100', 1, 2, 60.00, 'Nurse Anne', '2025-11-07 09:58:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drugs`
--
ALTER TABLE `drugs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `added_by` (`added_by`);

--
-- Indexes for table `lab_results`
--
ALTER TABLE `lab_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `lab_tests`
--
ALTER TABLE `lab_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `nurses`
--
ALTER TABLE `nurses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nurse_tasks`
--
ALTER TABLE `nurse_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `nurse_id` (`nurse_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `nurse_id` (`nurse_id`);

--
-- Indexes for table `records`
--
ALTER TABLE `records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `test_types`
--
ALTER TABLE `test_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `vitals`
--
ALTER TABLE `vitals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `drugs`
--
ALTER TABLE `drugs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lab_results`
--
ALTER TABLE `lab_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lab_tests`
--
ALTER TABLE `lab_tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `nurses`
--
ALTER TABLE `nurses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `nurse_tasks`
--
ALTER TABLE `nurse_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `records`
--
ALTER TABLE `records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `test_types`
--
ALTER TABLE `test_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `vitals`
--
ALTER TABLE `vitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`);

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `lab_results`
--
ALTER TABLE `lab_results`
  ADD CONSTRAINT `lab_results_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nurse_tasks`
--
ALTER TABLE `nurse_tasks`
  ADD CONSTRAINT `nurse_tasks_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `nurse_tasks_ibfk_2` FOREIGN KEY (`nurse_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `prescriptions_ibfk_3` FOREIGN KEY (`nurse_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `records`
--
ALTER TABLE `records`
  ADD CONSTRAINT `records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `records_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vitals`
--
ALTER TABLE `vitals`
  ADD CONSTRAINT `vitals_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
