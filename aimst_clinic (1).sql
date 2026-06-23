-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2026 at 03:34 AM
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
-- Database: `aimst_clinic`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_list`
--

CREATE TABLE `admin_list` (
  `admin_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone_number` varchar(30) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_list`
--

INSERT INTO `admin_list` (`admin_id`, `user_id`, `full_name`, `email`, `phone_number`, `gender`, `position`, `created_at`) VALUES
(3, 19, 'Tan Wee Kiong', 'admin2@aimst.edu.my', '0125874693', 'Male', NULL, '2026-06-09 00:53:04');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `queue_no` int(11) DEFAULT NULL,
  `queue_status` enum('waiting','called','completed','cancelled') DEFAULT 'waiting'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `reason`, `status`, `created_at`, `queue_no`, `queue_status`) VALUES
(21, 2, NULL, '2026-06-16', '11:00:00', 'FLU', 'approved', '2026-06-16 02:24:27', 3, 'waiting'),
(22, 3, NULL, '2026-06-16', '10:26:34', 'FLU', 'completed', '2026-06-16 02:26:34', 2, 'completed'),
(23, 2, NULL, '2026-06-20', '19:00:00', 'ALLERGIES', 'pending', '2026-06-20 10:26:15', NULL, 'waiting'),
(24, 3, NULL, '2026-06-21', '21:38:14', 'FLU', 'approved', '2026-06-21 13:38:14', 1, 'waiting'),
(25, 6, NULL, '2026-06-21', '21:38:50', 'ALLERGIES', 'approved', '2026-06-21 13:38:50', 2, 'waiting'),
(26, 3, NULL, '2026-06-22', '00:06:37', 'Influenza (Flu)', 'completed', '2026-06-21 16:06:37', 1, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `doctors_list`
--

CREATE TABLE `doctors_list` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `phone_number` varchar(30) DEFAULT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors_list`
--

INSERT INTO `doctors_list` (`doctor_id`, `user_id`, `specialization`, `phone_number`, `full_name`, `qualification`, `email`, `gender`) VALUES
(2, 11, 'ENT', '0123456789', 'ALI', '', 'ali@gmail.com', 'Male'),
(3, 21, 'General Medicine', '0156324789', 'Dr. Ahmad Faiz', '', 'ahmadfaiz@aimst.edu.my', 'Male'),
(4, 22, 'Family Medicine', '0123456789', 'Dr. Siti Aisyah', '', 'sitiaisyah@aimst.edu.my', 'Female');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `invoice_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `consultation_fee` decimal(10,2) DEFAULT 0.00,
  `medicine_fee` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `invoice_date` date NOT NULL,
  `payment_status` enum('unpaid','paid') DEFAULT 'unpaid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`invoice_id`, `patient_id`, `consultation_fee`, `medicine_fee`, `total_amount`, `invoice_date`, `payment_status`) VALUES
(14, 5, 10.00, 6.00, 16.00, '2026-06-09', 'paid'),
(17, 7, 10.00, 5.00, 15.00, '2026-06-09', 'paid'),
(18, 3, 10.00, 6.00, 16.00, '2026-06-16', 'paid'),
(20, 3, 10.00, 12.00, 22.00, '2026-06-22', 'paid');

-- --------------------------------------------------------

--
-- Table structure for table `medical_certificates`
--

CREATE TABLE `medical_certificates` (
  `mc_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `diagnosis` varchar(255) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_days` int(11) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_certificates`
--

INSERT INTO `medical_certificates` (`mc_id`, `patient_id`, `doctor_id`, `diagnosis`, `start_date`, `end_date`, `total_days`, `remarks`, `created_at`) VALUES
(2, 3, 2, 'FLU', '2026-06-08', '2026-06-15', 8, 'Recommend to Rest at home', '2026-06-08 16:32:42'),
(3, 3, 2, 'FLU', '2026-06-08', '2026-06-15', 8, 'Recommed to rest', '2026-06-08 16:34:38'),
(4, 2, 2, 'Common Cold', '2026-06-08', '2026-06-10', 3, 'Rest, drink plenty of fluids, and monitor symptoms for 3 days.', '2026-06-08 20:18:10'),
(5, 5, 3, 'Allergic Rhinitis', '2026-06-09', '2026-06-10', 2, 'Advise patient to avoid exposure to known allergens such as dust, pollen, pet fur, and smoke.\r\nMaintain good personal hygiene and keep the living environment clean.\r\nIncrease fluid intake and ensure adequate rest.\r\nMonitor symptoms and return for follow-up if symptoms worsen or persist.', '2026-06-09 09:23:43'),
(6, 7, 3, 'Influenza (Flu)', '2026-06-09', '2026-06-09', 1, 'Patient advised to have adequate rest and maintain proper hydration.\r\nIncrease fluid intake and consume nutritious meals.\r\nMonitor body temperature and symptoms regularly.\r\nAvoid strenuous activities and close contact with others to prevent the spread of infection.\r\nPatient should return for follow-up if symptoms worsen or persist for more than 5 to 7 days.\r\n', '2026-06-09 13:52:23'),
(7, 7, 3, 'Influenza (Flu)', '2026-06-09', '2026-06-09', 1, 'Patient advised to have adequate rest and maintain proper hydration.\r\nIncrease fluid intake and consume nutritious meals.\r\nMonitor body temperature and symptoms regularly.\r\nAvoid strenuous activities and close contact with others to prevent the spread of infection.\r\nPatient should return for follow-up if symptoms worsen or persist for more than 5 to 7 days.\r\n', '2026-06-09 15:46:58'),
(8, 3, 3, 'Influenza (Flu)', '2026-06-16', '2026-06-16', 1, 'Patient advised to have adequate rest and maintain proper hydration.\r\nIncrease fluid intake and consume nutritious meals.\r\nMonitor body temperature and symptoms regularly.\r\nAvoid strenuous activities and close contact with others to prevent the spread of infection.\r\nPatient should return for follow-up if symptoms worsen or persist for more than 5 to 7 days.\r\n', '2026-06-16 10:28:07');

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `record_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `diagnosis` text NOT NULL,
  `treatment_notes` text DEFAULT NULL,
  `visit_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`record_id`, `patient_id`, `doctor_id`, `diagnosis`, `treatment_notes`, `visit_date`) VALUES
(1, 2, 2, 'FLU', 'FLU', '2026-06-07'),
(2, 3, 2, 'FLU', 'EAT ', '2026-06-08'),
(3, 2, 2, 'Common Cold', 'Rest, drink plenty of fluids, and monitor symptoms for 3 days.', '2026-06-08'),
(4, 2, 3, 'Influenza (Flu)', 'Advise patient to get adequate rest and drink plenty of fluids.\r\nMonitor body temperature regularly.\r\nTake prescribed medications as directed.\r\nAvoid close contact with others to prevent spreading infection.\r\nReturn for follow-up if symptoms worsen or persist for more than 7 days.', '2026-06-09'),
(5, 5, 3, 'Allergic Rhinitis', 'Advise patient to avoid exposure to known allergens such as dust, pollen, pet fur, and smoke.\r\nMaintain good personal hygiene and keep the living environment clean.\r\nIncrease fluid intake and ensure adequate rest.\r\nMonitor symptoms and return for follow-up if symptoms worsen or persist.', '2026-06-09'),
(6, 2, 3, 'Influenza (Flu)', 'Patient advised to have adequate rest and maintain proper hydration.\r\nIncrease fluid intake and consume nutritious meals.\r\nMonitor body temperature and symptoms regularly.\r\nAvoid strenuous activities and close contact with others to prevent the spread of infection.\r\nPatient should return for follow-up if symptoms worsen or persist for more than 5 to 7 days.\r\n', '2026-06-09'),
(7, 7, 3, 'Influenza (Flu)', 'Patient advised to have adequate rest and maintain proper hydration.\r\nIncrease fluid intake and consume nutritious meals.\r\nMonitor body temperature and symptoms regularly.\r\nAvoid strenuous activities and close contact with others to prevent the spread of infection.\r\nPatient should return for follow-up if symptoms worsen or persist for more than 5 to 7 days.\r\n\r\n', '2026-06-09'),
(8, 3, 3, 'Influenza (Flu)', 'Patient advised to have adequate rest and maintain proper hydration.\r\nIncrease fluid intake and consume nutritious meals.\r\nMonitor body temperature and symptoms regularly.\r\nAvoid strenuous activities and close contact with others to prevent the spread of infection.\r\nPatient should return for follow-up if symptoms worsen or persist for more than 5 to 7 days.\r\n\r\n', '2026-06-16'),
(9, 3, 3, 'Influenza (Flu)', 'Patient advised to have adequate rest and maintain proper hydration.\r\nIncrease fluid intake and consume nutritious meals.\r\nMonitor body temperature and symptoms regularly.\r\nAvoid strenuous activities and close contact with others to prevent the spread of infection.\r\nPatient should return for follow-up if symptoms worsen or persist for more than 5 to 7 days.\r\n', '2026-06-22');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `medicine_id` int(11) NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `price` decimal(10,2) DEFAULT 0.00,
  `expiry_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`medicine_id`, `medicine_name`, `description`, `quantity`, `price`, `expiry_date`) VALUES
(2, 'Paracetamol 500mg', 'Pain reliever and fever reducer', 486, 5.00, '2028-05-19'),
(3, 'Ibuprofen 400mg', 'Anti-inflammatory pain relief', 300, 8.50, '2027-05-08'),
(4, 'Amoxicillin 500mg', 'Antibiotic for bacterial infections', 200, 15.00, '2027-04-08'),
(5, 'Cetirizine 10mg', 'Antihistamine for allergies', 397, 6.00, '2027-04-08'),
(6, 'Cough Syrup 100ml', 'Relief for cough and sore throat', 150, 12.00, '2027-01-08'),
(7, 'Vitamin C 500mg', 'Immune system supplement', 350, 10.00, '2027-05-08'),
(8, 'Omeprazole 20mg', 'Treatment for acid reflux', 250, 18.00, '2027-03-14'),
(9, 'Metformin 500mg', 'Diabetes management medication', 300, 20.00, '2027-05-01'),
(10, 'Amlodipine 5mg', 'Blood pressure medication', 280, 20.00, '2027-08-30'),
(11, 'Salbutamol Inhaler', 'Asthma relief inhaler', 1, 35.00, '2027-01-16'),
(12, 'Aspirin 100mg', 'Blood thinner and pain reliever', 400, 7.50, '2027-10-10'),
(13, 'Antacid Tablets', 'Relief from indigestion and heartburn', 250, 5.50, '2027-06-15'),
(14, 'ORS Sachet', 'Oral rehydration salts', 200, 2.50, '2027-08-21'),
(15, 'Eye Drops 10ml', 'Relief for dry and irritated eyes', 120, 9.00, '2027-02-09'),
(16, 'Zinc Supplement', 'Supports immune health', 180, 12.50, '2027-06-12'),
(17, 'Diclofenac Gel', 'Topical pain relief gel', 90, 14.00, '2027-05-16'),
(18, 'Hydrocortisone Cream', 'Treatment for skin irritation', 110, 11.00, '2027-04-18'),
(19, 'Multivitamin Tablets', 'Daily vitamin supplement', 300, 18.50, '2027-08-21'),
(20, 'Loratadine 10mg', 'Non-drowsy allergy medication', 250, 7.00, '2027-02-19'),
(21, 'Methyl Salicylate Balm', 'Muscle pain relief balm', 130, 6.50, '2027-05-11');

-- --------------------------------------------------------

--
-- Table structure for table `patient_list`
--

CREATE TABLE `patient_list` (
  `patient_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `phone_number` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `student_staff_id` varchar(50) DEFAULT NULL,
  `faculty` varchar(100) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `patient_type` enum('student','staff') DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `chronic_disease` text DEFAULT NULL,
  `emergency_contact_name` varchar(150) DEFAULT NULL,
  `emergency_contact_phone` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_list`
--

INSERT INTO `patient_list` (`patient_id`, `user_id`, `full_name`, `gender`, `date_of_birth`, `phone_number`, `email`, `address`, `student_staff_id`, `faculty`, `course`, `patient_type`, `department`, `position`, `blood_group`, `allergies`, `chronic_disease`, `emergency_contact_name`, `emergency_contact_phone`) VALUES
(2, 9, 'HII YING YING', 'Female', '2004-01-12', '011-10721335', 'hiiyingying04@gmail.com', '91H LORONG STAPOK SELATAN 5 93250 KUCHING SARAWAK', 'E23101357', 'FACULTY OF ENGINEERING AND COMPUTER TECHNOLOGY', 'BACHELOR OF COMPUTER SCIENCE', 'student', '', '', 'A', 'PEANUT', '-', 'HII TECK SIEW', '019-8868335'),
(3, 12, 'BENJAMIN LAU', 'Male', '2004-01-01', '0123456789', 'benjaminlau@gmail.com', 'AIMST UNIVERSITY', 'P23101259', '', '', 'staff', 'FOM', 'LECTURER', 'O+', 'SEAFOOD', '', 'LAU WEN WEN', '0123456789'),
(4, 16, 'Lim Wei Jian', 'Male', '2002-08-20', '0134567890', 'limwj@gmail.com', 'Taman Sejati,\r\nSungai Petani, Kedah', 'E23101421', 'Faculty of Engineering and Computer Technology', 'Bachelor of Information Technology', 'student', NULL, NULL, 'A+', 'Seafood', 'Asthma', 'Lim Siew Ling', '0127788990'),
(5, 17, 'Tan Mei Ling', 'Female', '1990-05-18', '0167894322', 'tanml@aimst.edu.my', 'Staff Residence,\r\nAIMST University,\r\nBedong, Kedah', 'ST2026001', '', '', 'staff', 'Administration', 'Administrative Officer', 'B+', 'Penicillin', '-', 'Tan Wei Ming', '0161234567'),
(6, 18, 'Raj Kumar', 'Male', '1985-11-10', '0179988776', 'rajkumar@aimst.edu.my', 'AIMST Staff Quarters,\r\nBedong, Kedah', 'ST2026002', NULL, NULL, 'staff', 'Medical Faculty', 'Lecturer', 'AB+', 'Dust', 'Hypertension', 'Priya Raj', '0178877665'),
(7, 25, 'Nur Syafiqah Binti Ahmad', 'Female', '2024-08-12', '0178899123', 'e23101421@aimst.edu.my', 'AIMST Hostel Block B', 'P23101421', 'Faculty of Pharmacy', 'Bachelor of Pharmacy', 'student', '', '', 'A+', 'Seafood', '-', 'Ahmad Bin Ismail', '0177766554'),
(8, 26, 'Tan Jia Wen', 'Male', '2004-01-08', '0126655443', 'e23101435@aimst.edu.my', 'Sungai Petani, Kedah', 'E23101435', 'Faculty of Engineering', 'Electrical and Electronic Engineering', 'student', '', '', 'A+', '', '', 'Tan Kok Beng', '0129988771');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `invoice_id` int(11) NOT NULL,
  `payment_method` enum('cash','tng') NOT NULL,
  `payment_date` datetime NOT NULL,
  `amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `invoice_id`, `payment_method`, `payment_date`, `amount`) VALUES
(11, 14, 'tng', '2026-06-09 09:36:35', 16.00),
(13, 17, 'tng', '2026-06-09 15:49:07', 15.00),
(14, 18, 'tng', '2026-06-16 10:30:04', 16.00),
(15, 20, 'tng', '2026-06-22 00:38:16', 22.00);

-- --------------------------------------------------------

--
-- Table structure for table `pharmacist_list`
--

CREATE TABLE `pharmacist_list` (
  `pharmacist_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone_number` varchar(30) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pharmacist_list`
--

INSERT INTO `pharmacist_list` (`pharmacist_id`, `user_id`, `full_name`, `qualification`, `email`, `phone_number`, `gender`) VALUES
(2, 10, 'HII JIA JIA', 'PHD', 'hiijiajia04@gmail.com', '0123456789', 'Female'),
(3, 23, 'Lee Jun Hao', 'Bachelor of Pharmacy', 'junhao@aimst.edu.my', '01110589632', 'Male');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `prescription_id` int(11) NOT NULL,
  `record_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected','dispensed') DEFAULT 'pending',
  `pharmacist_note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`prescription_id`, `record_id`, `doctor_id`, `status`, `pharmacist_note`, `created_at`) VALUES
(3, 3, 2, 'dispensed', '', '2026-06-08 12:17:29'),
(4, 4, 3, 'dispensed', '', '2026-06-09 01:10:11'),
(5, 5, 3, 'dispensed', '', '2026-06-09 01:22:57'),
(6, 6, 3, 'dispensed', '', '2026-06-09 05:51:21'),
(7, 7, 3, 'dispensed', '', '2026-06-09 07:46:30'),
(8, 8, 3, 'dispensed', '', '2026-06-16 02:27:31'),
(9, 9, 3, 'dispensed', '', '2026-06-21 16:07:24');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_details`
--

CREATE TABLE `prescription_details` (
  `prescription_detail_id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `dosage` varchar(100) DEFAULT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescription_details`
--

INSERT INTO `prescription_details` (`prescription_detail_id`, `prescription_id`, `medicine_id`, `dosage`, `quantity`) VALUES
(3, 3, 2, '1 tablet every 6 hours after meals', 10),
(4, 4, 2, '1 tablet every 6 hours when necessary for fever and body aches.', 2),
(5, 5, 5, '1 tablet once daily at night', 1),
(6, 6, 2, '1 tablet every 6 hours when necessary', 1),
(7, 7, 2, '1 tablet every 6 hours when necessary', 1),
(8, 8, 5, '1 tablet once daily at night', 1),
(9, 9, 5, '1 tablet once daily at night', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','pharmacist','patient') NOT NULL,
  `account_status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `account_status`, `created_at`) VALUES
(1, 'admin', '$2y$10$J8O6KOY9IXq5y/l0dT3cJuJgl288XpuZwTbNVYXAk6YqJIw2oU3dO', 'admin', 'active', '2026-05-31 10:03:11'),
(9, 'hiiying', '$2y$10$j39nwAUpxhIlyXZQQaZ3iu2sa448nYXidyou2dafiLMkt0JGVQm3.', 'patient', 'active', '2026-05-31 13:59:43'),
(10, 'hiijia', '$2y$10$H2nQjJk7WQsE1paJfJuhxODR5EPHjXJCk26WJY9ElLRWC6x0rUtEW', 'pharmacist', 'active', '2026-05-31 14:29:57'),
(11, 'ali', '$2y$10$3l9dEhdKnO7peuIF7XIDRejn5RsBbkUQdSztkcDChjJC1Uome1AHy', 'doctor', 'active', '2026-05-31 14:30:44'),
(12, 'benjamin', '$2y$10$7JDIu5DmJQrvBtJ8fx.cEOL/hGYQygHj/jHRg0fIKv.dtL3UAnfjS', 'patient', 'active', '2026-06-07 13:00:06'),
(16, 'student02', '$2y$10$EoAJq6Of4M9pQbievbuwLei6LvoLS.kSxzwQ6rQ9559ooXNRkzLt.', 'patient', 'active', '2026-06-09 00:36:47'),
(17, 'staff01', '$2y$10$/Di/MkIF9OSwa/2WCN9sTuDFzii/KoZtybpQa0Iw5kh1WfGQflvQ6', 'patient', 'active', '2026-06-09 00:38:23'),
(18, 'staff02', '$2y$10$x7yJ6Gh.W4pKj6XD2wTnAO6XwuL.d57o58ppcajivOaH.HFqjN71C', 'patient', 'active', '2026-06-09 00:39:48'),
(19, 'admin2', '$2y$10$iiVr4K3ndZZ/SOJ65jxFL.5Oecj98Pdpvyap6HENJGiCVMzV.BC1.', 'admin', 'active', '2026-06-09 00:53:04'),
(21, 'doctor1', '$2y$10$vyLAeLW2bgEr7kYb/eJZ8ef3s62m140aiOQv13PrbzVvoYdlBg14O', 'doctor', 'active', '2026-06-09 00:54:52'),
(22, 'doctor3', '$2y$10$ENIcTb2T3Vzqj6t.VqOQ/OUV4kxKyycL2QRtIvHVLRX8JoidYpuXC', 'doctor', 'active', '2026-06-09 00:56:04'),
(23, 'pharm1', '$2y$10$eZMCuKnukETH/bachbdNuOLBsf7JT813ad3.Uhjmk9uDWOCG4wTb2', 'pharmacist', 'active', '2026-06-09 00:56:58'),
(25, 'student03', '$2y$10$g2TxEgaqpb6nmusPM8VAt.KKWwqgMp3yUMFsszodELa1EjkqjHfza', 'patient', 'active', '2026-06-09 05:42:56'),
(26, 'student04', '$2y$10$Idkh3YK2SqcdaEIgVGj71OP/wjcxleSmUWRZLIscqQqEVqb49MAF2', 'patient', 'active', '2026-06-09 07:42:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_list`
--
ALTER TABLE `admin_list`
  ADD PRIMARY KEY (`admin_id`),
  ADD KEY `fk_admin_user` (`user_id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors_list`
--
ALTER TABLE `doctors_list`
  ADD PRIMARY KEY (`doctor_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`invoice_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `medical_certificates`
--
ALTER TABLE `medical_certificates`
  ADD PRIMARY KEY (`mc_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`medicine_id`);

--
-- Indexes for table `patient_list`
--
ALTER TABLE `patient_list`
  ADD PRIMARY KEY (`patient_id`),
  ADD UNIQUE KEY `student_staff_id` (`student_staff_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `invoice_id` (`invoice_id`);

--
-- Indexes for table `pharmacist_list`
--
ALTER TABLE `pharmacist_list`
  ADD PRIMARY KEY (`pharmacist_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`prescription_id`),
  ADD KEY `record_id` (`record_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `prescription_details`
--
ALTER TABLE `prescription_details`
  ADD PRIMARY KEY (`prescription_detail_id`),
  ADD KEY `prescription_id` (`prescription_id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_list`
--
ALTER TABLE `admin_list`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `doctors_list`
--
ALTER TABLE `doctors_list`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `medical_certificates`
--
ALTER TABLE `medical_certificates`
  MODIFY `mc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `patient_list`
--
ALTER TABLE `patient_list`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pharmacist_list`
--
ALTER TABLE `pharmacist_list`
  MODIFY `pharmacist_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `prescription_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `prescription_details`
--
ALTER TABLE `prescription_details`
  MODIFY `prescription_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_list`
--
ALTER TABLE `admin_list`
  ADD CONSTRAINT `fk_admin_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient_list` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors_list` (`doctor_id`) ON DELETE SET NULL;

--
-- Constraints for table `doctors_list`
--
ALTER TABLE `doctors_list`
  ADD CONSTRAINT `doctors_list_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient_list` (`patient_id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_certificates`
--
ALTER TABLE `medical_certificates`
  ADD CONSTRAINT `medical_certificates_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient_list` (`patient_id`),
  ADD CONSTRAINT `medical_certificates_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors_list` (`doctor_id`);

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patient_list` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors_list` (`doctor_id`) ON DELETE CASCADE;

--
-- Constraints for table `patient_list`
--
ALTER TABLE `patient_list`
  ADD CONSTRAINT `patient_list_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`invoice_id`) ON DELETE CASCADE;

--
-- Constraints for table `pharmacist_list`
--
ALTER TABLE `pharmacist_list`
  ADD CONSTRAINT `pharmacist_list_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`record_id`) REFERENCES `medical_records` (`record_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors_list` (`doctor_id`) ON DELETE CASCADE;

--
-- Constraints for table `prescription_details`
--
ALTER TABLE `prescription_details`
  ADD CONSTRAINT `prescription_details_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`prescription_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `prescription_details_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`medicine_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
