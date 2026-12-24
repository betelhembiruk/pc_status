-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 12:29 PM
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
-- Database: `pc_status`
--

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE `attachments` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `ticket_id`, `assigned_to`, `created_at`) VALUES
(1, 26, 'Created', 34, NULL, '2026-05-18 05:32:16'),
(2, 26, 'Created', 35, NULL, '2026-05-18 05:39:45'),
(3, 26, 'Created', 36, NULL, '2026-05-18 08:14:47'),
(4, 26, 'Created', 37, NULL, '2026-05-18 08:19:00'),
(5, 26, 'Created', 38, NULL, '2026-05-18 08:20:53'),
(6, 27, 'Created', 41, NULL, '2026-05-21 08:47:34'),
(7, 18, 'Created', 42, NULL, '2026-05-22 09:09:41'),
(8, 25, 'Created', 44, NULL, '2026-05-22 11:52:49'),
(9, 26, 'Created', 45, NULL, '2026-05-29 07:13:44'),
(10, 26, 'Created', 46, NULL, '2026-06-03 10:39:05'),
(11, 26, 'Created', 47, NULL, '2026-06-03 12:56:41'),
(12, 26, 'Created', 48, NULL, '2026-06-04 08:59:54'),
(13, 26, 'Created', 49, NULL, '2026-06-04 09:02:42'),
(14, 27, 'Created', 50, NULL, '2026-06-04 11:56:53'),
(15, 27, 'Created', 51, NULL, '2026-06-05 06:06:30'),
(16, 27, 'Created', 52, NULL, '2026-06-05 06:10:27'),
(17, 26, 'Created', 53, NULL, '2026-06-08 10:57:19'),
(18, 26, 'Created', 54, NULL, '2026-06-10 10:38:34'),
(19, 26, 'Created', 55, NULL, '2026-06-22 10:29:34'),
(20, 26, 'Created', 56, NULL, '2026-06-25 05:32:31'),
(21, 26, 'Created', 57, NULL, '2026-06-25 13:56:28'),
(22, 26, 'Created', 58, NULL, '2026-06-25 14:06:11'),
(23, 26, 'Created', 59, NULL, '2026-06-25 14:12:29'),
(24, 26, 'Created', 60, NULL, '2026-06-26 09:17:15'),
(25, 31, 'Created', 61, NULL, '2026-06-29 06:59:49'),
(26, 27, 'Created', 62, NULL, '2026-07-03 11:03:35'),
(27, 27, 'Created', 63, NULL, '2026-07-03 11:05:14'),
(28, 27, 'Created', 64, NULL, '2026-07-03 11:06:30'),
(29, 27, 'Created', 65, NULL, '2026-07-03 11:07:52'),
(30, 18, 'Created', 66, NULL, '2026-07-06 06:59:12'),
(31, 26, 'Created', 67, NULL, '2026-07-06 08:02:33'),
(32, 26, 'Created', 68, NULL, '2026-07-06 11:43:41'),
(33, 27, 'Created', 69, NULL, '2026-07-06 12:58:17'),
(34, 27, 'Created', 70, NULL, '2026-07-06 13:02:14'),
(35, 27, 'Created', 71, NULL, '2026-07-08 05:08:44'),
(36, 27, 'Created', 72, NULL, '2026-07-08 05:13:53'),
(37, 18, 'Created', 73, NULL, '2026-07-08 07:58:48'),
(38, 27, 'Created', 76, NULL, '2026-07-13 10:49:42'),
(39, 27, 'Created', 77, NULL, '2026-07-15 10:44:01'),
(40, 27, 'Created', 78, NULL, '2026-07-16 10:04:26'),
(41, 27, 'Created', 79, NULL, '2026-07-17 08:38:35'),
(42, 27, 'Created', 80, NULL, '2026-07-20 12:41:24'),
(43, 27, 'Created', 81, NULL, '2026-07-20 12:43:09'),
(44, 27, 'Created', 82, NULL, '2026-07-21 07:12:15'),
(45, 27, 'Created', 83, NULL, '2026-07-21 07:14:22'),
(46, 26, 'Created', 84, NULL, '2026-07-22 07:32:04'),
(47, 27, 'Created', 85, NULL, '2026-07-27 06:49:47'),
(48, 27, 'Created', 86, NULL, '2026-07-27 06:50:46'),
(49, 27, 'Created', 87, NULL, '2026-07-27 06:53:10'),
(50, 27, 'Created', 88, NULL, '2026-07-27 06:54:39'),
(51, 27, 'Created', 90, NULL, '2026-07-28 07:34:02'),
(52, 27, 'Created', 91, NULL, '2026-07-28 07:41:27'),
(53, 18, 'Created', 92, NULL, '2026-07-29 07:22:44'),
(54, 26, 'Created', 93, NULL, '2026-07-29 09:43:55'),
(55, 18, 'Created', 94, NULL, '2026-07-31 12:25:56'),
(56, 18, 'Created', 95, NULL, '2026-08-01 06:59:54'),
(57, 27, 'Created', 96, NULL, '2026-08-03 08:06:04'),
(58, 26, 'Created', 97, NULL, '2026-08-05 07:24:06'),
(59, 26, 'Created', 98, NULL, '2026-08-06 06:05:11'),
(60, 26, 'Created', 99, NULL, '2026-08-06 06:07:44'),
(61, 18, 'Created', 100, NULL, '2026-08-07 08:46:45'),
(62, 26, 'Created', 101, NULL, '2026-08-10 13:36:35'),
(63, 26, 'Created', 102, NULL, '2026-08-11 07:20:49'),
(64, 26, 'Created', 103, NULL, '2026-08-11 12:33:41'),
(65, 27, 'Created', 104, NULL, '2026-08-11 12:46:49'),
(66, 27, 'Created', 105, NULL, '2026-08-12 11:23:09'),
(67, 27, 'Created', 106, NULL, '2026-08-12 11:27:55'),
(68, 26, 'Created', 107, NULL, '2026-08-15 08:42:44'),
(69, 26, 'Created', 108, NULL, '2026-08-15 08:49:25'),
(70, 26, 'Created', 109, NULL, '2026-08-18 08:06:40'),
(71, 26, 'Created', 110, NULL, '2026-08-18 08:41:19'),
(72, 26, 'Created', 111, NULL, '2026-08-18 08:50:04'),
(73, 26, 'Created', 112, NULL, '2026-08-18 08:58:57'),
(74, 26, 'Created', 113, NULL, '2026-08-18 09:01:31'),
(75, 26, 'Created', 114, NULL, '2026-08-19 06:32:07'),
(76, 26, 'Created', 115, NULL, '2026-08-19 06:54:51'),
(77, 26, 'Created', 116, NULL, '2026-08-19 13:29:57'),
(78, 26, 'Created', 117, NULL, '2026-08-19 13:51:32'),
(79, 27, 'Created', 118, NULL, '2026-08-19 13:55:09'),
(80, 26, 'Created', 119, NULL, '2026-08-19 14:34:59'),
(81, 26, 'Created', 120, NULL, '2026-08-20 10:37:45'),
(82, 26, 'Created', 121, NULL, '2026-08-21 06:32:06'),
(83, 26, 'Created', 122, NULL, '2026-08-21 10:09:49'),
(84, 18, 'Created', 123, NULL, '2026-08-24 11:55:19'),
(85, 26, 'Created', 124, NULL, '2026-08-24 11:55:24'),
(86, 26, 'Created', 125, NULL, '2026-08-24 11:56:22'),
(87, 26, 'Created', 126, NULL, '2026-08-24 12:02:17'),
(88, 18, 'Created', 127, NULL, '2026-08-26 12:51:30'),
(89, 18, 'Created', 128, NULL, '2026-08-26 12:54:32'),
(90, 27, 'Created', 129, NULL, '2026-08-27 05:39:46'),
(91, 27, 'Created', 130, NULL, '2026-08-27 05:41:53'),
(92, 25, 'Created', 131, NULL, '2026-08-28 07:28:29'),
(93, 25, 'Created', 132, NULL, '2026-08-28 07:29:56'),
(94, 27, 'Created', 133, NULL, '2026-08-31 08:34:02'),
(95, 27, 'Created', 134, NULL, '2026-08-31 08:39:35'),
(96, 27, 'Created', 135, NULL, '2026-08-31 08:41:27'),
(97, 27, 'Created', 136, NULL, '2026-08-31 08:43:14'),
(98, 27, 'Created', 137, NULL, '2026-09-02 06:03:38'),
(99, 25, 'Created', 138, NULL, '2026-09-03 07:03:51'),
(100, 25, 'Created', 139, NULL, '2026-09-03 07:05:21'),
(101, 27, 'Created', 140, NULL, '2026-09-04 07:58:10'),
(102, 27, 'Created', 141, NULL, '2026-09-04 08:04:51'),
(103, 26, 'Created', 142, NULL, '2026-09-07 07:04:10'),
(104, 18, 'Created', 143, NULL, '2026-09-07 08:38:21'),
(105, 18, 'Created', 144, NULL, '2026-09-07 08:41:07'),
(106, 26, 'Created', 145, NULL, '2026-09-08 10:23:24'),
(107, 26, 'Created', 146, NULL, '2026-09-14 09:01:23'),
(108, 26, 'Created', 147, NULL, '2026-09-14 09:14:35'),
(109, 18, 'Created', 148, NULL, '2026-09-16 06:39:56'),
(110, 26, 'Created', 149, NULL, '2026-09-16 07:11:33'),
(111, 26, 'Created', 150, NULL, '2026-09-16 08:59:02'),
(112, 26, 'Created', 151, NULL, '2026-09-17 10:50:35'),
(113, 18, 'Created', 152, NULL, '2026-09-18 06:06:44'),
(114, 18, 'Created', 153, NULL, '2026-09-21 06:08:37'),
(115, 18, 'Created', 154, NULL, '2026-09-22 11:18:15'),
(116, 18, 'Created', 155, NULL, '2026-09-23 06:13:44'),
(117, 26, 'Created', 156, NULL, '2026-09-23 07:58:13'),
(118, 18, 'Created', 157, NULL, '2026-09-25 11:51:41'),
(119, 18, 'Created', 158, NULL, '2026-09-26 06:23:24'),
(120, 27, 'Created', 159, NULL, '2026-09-30 10:51:42'),
(121, 27, 'Created', 160, NULL, '2026-09-30 10:52:46'),
(122, 18, 'Created', 161, NULL, '2026-10-07 06:43:07'),
(123, 27, 'Created', 162, NULL, '2026-10-09 07:25:59'),
(124, 27, 'Created', 163, NULL, '2026-10-09 13:19:04'),
(125, 18, 'Created', 164, NULL, '2026-10-09 13:22:33'),
(126, 26, 'Created', 165, NULL, '2026-12-22 11:54:44'),
(127, 26, 'Created', 166, NULL, '2026-12-22 11:55:03'),
(128, 26, 'Created', 167, NULL, '2026-12-22 11:55:47'),
(256, 26, 'Created', 168, NULL, '2026-12-24 11:18:53'),
(257, 26, 'Assigned', 168, 24, '2026-12-24 11:23:57'),
(258, 26, 'Closed', 168, NULL, '2026-12-24 11:24:29'),
(259, 26, 'Assigned', 168, 26, '2026-12-24 11:25:26'),
(260, 26, 'Closed', 168, NULL, '2026-12-24 11:25:47');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `serialNumber` varchar(100) DEFAULT NULL,
  `tagNumber` varchar(100) DEFAULT NULL,
  `pcModel` varchar(100) DEFAULT NULL,
  `hardwareType` varchar(100) DEFAULT NULL,
  `branch` varchar(100) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `priority` enum('Low','Medium','High','Critical') DEFAULT 'Medium',
  `issue` text DEFAULT NULL,
  `resolution` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `phone` varchar(30) DEFAULT NULL,
  `broughtBy` varchar(100) DEFAULT NULL,
  `slaDays` int(11) DEFAULT 3,
  `returnedBy` varchar(100) DEFAULT NULL,
  `returnedPerson` varchar(100) DEFAULT NULL,
  `signed_document` varchar(255) DEFAULT NULL,
  `maintenanceType` varchar(255) DEFAULT NULL,
  `maintenanceNotes` text DEFAULT NULL,
  `maintenanceReasonNotDone` text DEFAULT NULL,
  `returned_at` datetime DEFAULT NULL,
  `returnedByType` varchar(50) DEFAULT NULL,
  `returnedByName` varchar(255) DEFAULT NULL,
  `returnedByPhone` varchar(50) DEFAULT NULL,
  `maintenanceStatus` enum('Under Maintenance','Maintained') DEFAULT NULL,
  `maintenanceDescription` text DEFAULT NULL,
  `broughtByName` varchar(255) DEFAULT NULL,
  `broughtByPhone` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `serialNumber`, `tagNumber`, `pcModel`, `hardwareType`, `branch`, `status`, `priority`, `issue`, `resolution`, `assigned_to`, `created_by`, `due_date`, `created_at`, `updated_at`, `phone`, `broughtBy`, `slaDays`, `returnedBy`, `returnedPerson`, `signed_document`, `maintenanceType`, `maintenanceNotes`, `maintenanceReasonNotDone`, `returned_at`, `returnedByType`, `returnedByName`, `returnedByPhone`, `maintenanceStatus`, `maintenanceDescription`, `broughtByName`, `broughtByPhone`) VALUES
(34, 'TRF34706W1', 'TAG', 'HP COMPAQ', 'PC', 'Bela Branch', 'Closed', 'Medium', 'OS Update', NULL, 26, 26, NULL, '2026-05-18 05:32:16', '2026-05-18 07:12:44', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-18 09:12:44', 'IT Department', 'Ermias Mesfin', '0939159908', 'Maintained', 'New OS Updated.', 'Betelhem Biruk', '0935197069'),
(35, 'E7567C8N970747', '-', 'Brother', 'Printer', 'Gurara Kidane Mihret Branch', 'Closed', 'Medium', 'NIC/PORT ', NULL, 25, 26, NULL, '2026-05-18 05:39:45', '2026-05-29 12:32:51', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-29 14:32:51', 'IT Department', 'Yonathan', '0939144162', 'Maintained', 'The board is maintained. Need drum  ', 'Betelhem Biruk', '0935197069'),
(36, 'CZC635B5R9', 'HA-00018451-16', 'HP ProDesk 400 G3', 'PC', 'Yared Branch', 'Closed', 'Medium', 'hard disk failed', NULL, 27, 26, NULL, '2026-05-18 08:14:47', '2026-05-19 05:47:54', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1779169674_6a0bf98a30a84.pdf', NULL, NULL, NULL, '2026-05-19 07:18:29', 'Branch', 'Getachew Tesfaye', '0911862327', 'Maintained', 'hard disk is changed and waiting to be delivered.', 'Getachew', ''),
(37, '9DMWD5J', 'HA-00005686-13', 'DELL OPTILEX 790', 'PC', 'Yared Branch', 'Closed', 'Medium', 'PC slow', NULL, 27, 26, NULL, '2026-05-18 08:19:00', '2026-05-19 05:46:56', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1779169616_6a0bf950cf217.pdf', NULL, NULL, NULL, '2026-05-19 07:17:46', 'Branch', 'Getachew Tesfaye', '0911862327', 'Maintained', 'Ram upgraded waiting to be deliverd', 'Getachew', ''),
(38, 'G46XD5J', 'HA-00002003.-13', 'Dell OPTILEX 790', 'PC', 'Yared Branch', 'Closed', 'Medium', 'hard disk failed', NULL, 27, 26, NULL, '2026-05-18 08:20:53', '2026-05-19 10:11:27', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-19 12:11:27', 'Car', '', '', 'Maintained', 'needs hard disk.', 'Getachew', ''),
(41, 'CZC5522BYT', 'HA-09586-16', 'HP', 'PC', 'Tikur Anbessa Branch', 'Closed', 'Medium', 'power supply problem', NULL, 25, 27, NULL, '2026-05-21 08:47:34', '2026-05-22 09:10:44', '', 'fikerte ', 3, NULL, NULL, 'uploads/signed_documents/signed_1779441044_6a101d94565b1.pdf', NULL, NULL, NULL, '2026-05-21 15:20:42', 'Branch', 'Fikirte Wondesen', '0947156641', 'Maintained', 'power supply is changed and maintained', 'fikrte wondesen', ''),
(42, 'CZC8277V86', 'HA-00000313-19', 'Hp', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'PC slow', NULL, 18, 18, NULL, '2026-05-22 09:09:41', '2026-05-22 12:17:47', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1779452267_6a10496b59c0d.pdf', NULL, NULL, NULL, '2026-05-22 13:58:25', 'Branch', 'FIKADU ABACHE', '0930101649', 'Maintained', 'RAM AND CIMOS added ', 'Fekadu', ''),
(44, 'CZC8277YPZ', 'HA-00001126-18', 'HP', 'PC', 'Addis Ababa Branch', 'Closed', 'Medium', 'Hard disk failed', NULL, 18, 25, NULL, '2026-05-22 11:52:49', '2026-05-25 10:32:31', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1779705151_6a14253fdaa2e.pdf', NULL, NULL, NULL, '2026-05-25 08:22:54', 'Car', 'Sisay ', '0912275206', '', 'Hard disk failed', '', ''),
(45, 'SN', 'HA-00010534-22', 'kyocera', 'Printer', 'Birhanina Selam Branch', 'Closed', 'Medium', 'To be determined', NULL, 26, 26, NULL, '2026-05-29 07:13:44', '2026-06-05 08:44:24', '', '', 3, NULL, NULL, 'uploads/signed_documents/signed_1780649064_6a228c682888d.pdf', NULL, NULL, NULL, '2026-06-05 10:24:08', 'Branch', 'abebe tadesse', '0968650852', 'Maintained', 'Drum Was maintained ', 'abbebe tadesse', ''),
(46, 'CZC635B352', 'HA-00018360-16', 'HP ProDesk 400 G3', 'PC', 'Theodros Square Branch', 'Closed', 'Medium', 'FORMAT', NULL, 26, 26, NULL, '2026-06-03 10:39:05', '2026-06-08 10:44:12', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-08 12:44:12', 'Car', 'Zenebe', '', 'Maintained', 'New os installed', 'desalegn', ''),
(47, 'J9KV85J', 'TAG', 'optilex 790', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'CMOS ', NULL, 26, 26, NULL, '2026-06-03 12:56:41', '2026-06-08 10:45:02', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-08 12:45:02', 'Car', 'zenebe', '', 'Maintained', 'Window upgraded', 'abel', ''),
(48, '4CE319BWBS', 'HA-00012979-23', 'hp pRO tOWER 290 G9 PCI', 'PC', 'IBS', 'Closed', 'Medium', 'Hard Disk Failure', NULL, 27, 26, NULL, '2026-06-04 08:59:54', '2026-06-06 08:04:34', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1780733074_6a23d492a5fbb.pdf', NULL, NULL, NULL, '2026-06-06 10:04:34', 'Car', '', '', '', 'Hard Disk Failed', 'UNKNOWN', ''),
(49, '4CE306BY6Y', 'HA-00012855-23', 'HP 290 G4', 'PC', 'IBS', 'Closed', 'Medium', 'Slow PC', NULL, 27, 26, NULL, '2026-06-04 09:02:42', '2026-06-06 08:03:18', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1780732998_6a23d446b9932.pdf', NULL, NULL, NULL, '2026-06-06 10:03:18', 'Car', '', '', 'Maintained', 'New Os Updated', 'UNKNOWN', ''),
(50, 'CZC7487HJ9', 'HA-00005642-18', 'HP', 'PC', 'Theodros Square Branch', 'Closed', 'Medium', 'BOARD AND HARDDISK FAIL', NULL, 26, 27, NULL, '2026-06-04 11:56:53', '2026-06-08 10:50:33', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-08 12:50:33', 'Car', 'Zenebe', '', 'Maintained', 'Its board and hard disk failed', 'MAHLET YARED', ''),
(51, '4CE517BMQ4', 'HA-00002261', 'HP', 'PC', 'Tilahun Abay Branch', 'Closed', 'Medium', 'Symantic blocking the network', NULL, 26, 27, NULL, '2026-06-05 06:06:30', '2026-06-08 06:09:27', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1780898967_6a265c97e6dd9.pdf', NULL, NULL, NULL, '2026-06-05 13:13:34', 'IT Department', 'Betelhem Biruk', '0935197069', 'Maintained', 'Format to window 11', 'Henok Kibebew', ''),
(52, 'CZC105CHG3', 'HA-', 'HP', 'PC', 'Lagahar Branch', 'Closed', 'Medium', 'Symantic blocking the network', NULL, 26, 27, NULL, '2026-06-05 06:10:27', '2026-06-08 06:03:34', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1780898614_6a265b36b05c3.pdf', NULL, NULL, NULL, '2026-06-05 13:12:37', 'IT Department', 'Betelhem Biruk', '0935197069', 'Maintained', 'OS Updated', 'Henok Kibebew', ''),
(53, 'CZC635B5VG', 'HA-00019515-16', 'HP ProDesk 400 G3', 'PC', 'Theodros Square Branch', 'Closed', 'Medium', 'Hard disk failed', NULL, 26, 26, NULL, '2026-06-08 10:57:19', '2026-06-08 10:57:54', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-08 12:57:54', 'Car', 'Zenebe', '', 'Maintained', 'Hard disk changed', 'nigusu', ''),
(54, '4CE517BNNM', 'HA-00002258-25', 'HP PRO TOWER 290 G9 PCI', 'PC', 'Yared Branch', 'Closed', 'Medium', 'NEW OS', NULL, 26, 26, NULL, '2026-06-10 10:38:34', '2026-06-10 10:39:17', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-10 12:39:17', 'IT Department', 'Ermias Mesfin', '', 'Maintained', 'Win 11 installed', 'BETELHEMBIRUK', ''),
(55, 'CZC5280W81', 'HA-00014673-15', 'HP ProDesk 400 G1', 'PC', 'Birhanina Selam Branch', 'Closed', 'Medium', 'Automatic Repair', NULL, 26, 26, NULL, '2026-06-22 10:29:34', '2026-07-10 06:19:45', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1783664385_6a508f01825ff.pdf', NULL, NULL, NULL, '2026-06-22 13:37:34', 'Branch', 'abebe tadesse', '0968650852', 'Maintained', 'os Restored', 'UNKNOWN', ''),
(56, '4CE213DDMF', 'HA-00011853-22', 'HP 290 G4', 'PC', 'Abiy Branch', 'Closed', 'Medium', 'cisco anyconect', NULL, 26, 26, NULL, '2026-06-25 05:32:31', '2026-06-25 05:33:12', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-06-25 07:33:12', 'IT Department', 'MAHLET', '', 'Maintained', 'NEW OS INSTALLED WITH BIG FIX', 'Betelhem Biruk', ''),
(57, 'CZC105CH6L', 'HA-00007543-21', 'HP ProDesk 600 G5', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'HARDWARE', NULL, 26, 26, NULL, '2026-06-25 13:56:28', '2026-08-31 07:20:51', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788160851_6a952b537a81d.tif', NULL, NULL, NULL, '2026-08-11 08:28:07', 'IT Department', 'mahlet', '', '', 'Board Failed', '', ''),
(58, 'CZC106989X', 'HA-00007492-21', 'HP ProDesk 600 G5 MT', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'NAC', NULL, 26, 26, NULL, '2026-06-25 14:06:11', '2026-07-10 06:18:08', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1783664288_6a508ea075dec.pdf', NULL, NULL, NULL, '2026-06-27 07:34:00', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'NAc working', '', ''),
(59, '4CE319C42C', 'HA-00014444-23', 'HP PRO TOWER 290 G9 PCI', 'PC', 'Filwuha Branch', 'Closed', 'Medium', 'OS UPGARDE', NULL, 26, 26, NULL, '2026-06-25 14:12:29', '2026-07-10 06:16:47', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1783664207_6a508e4f50a3c.pdf', NULL, NULL, NULL, '2026-06-27 07:33:38', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'New OS installed', 'MAHLET', ''),
(60, 'PX3Z009429', 'HA-00008114-19', 'EPSON DS-7500', 'Scanner', 'Gurara Kidane Mihret Branch', 'Closed', 'Medium', 'Communication Error', NULL, 26, 26, NULL, '2026-06-26 09:17:15', '2026-07-10 06:13:25', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1783664005_6a508d853da28.pdf', NULL, NULL, NULL, '2026-06-29 08:11:40', 'IT Department', 'selamawit tilahun', '', 'Maintained', 'Driver needs update', 'atale asimeraw', ''),
(61, 'CZC7498HX9', 'HA-0000557318', '', 'PC', 'Birhanina Selam Branch', 'Closed', 'Medium', 'VGA PORT', NULL, 26, 31, NULL, '2026-06-29 06:59:49', '2026-07-25 08:44:55', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1784969095_6a647787976e6.pdf', NULL, NULL, NULL, '2026-07-25 11:44:55', 'Branch', 'abebe', '', 'Maintained', 'Display fixed', 'Tizibt', ''),
(62, '4CE225C6GH', 'HA-00013736-22', 'HP', 'PC', 'Genet Tsigie Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-03 11:03:35', '2026-07-10 07:16:38', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1783667798_6a509c56c35c4.pdf', NULL, NULL, NULL, '2026-07-09 09:20:55', 'Car', '', '', '', 'Waiting for new hard disk to be replaced ', 'Henok Kibebew', ''),
(63, '4CE306CRV9', 'HA-', 'HP', 'PC', 'Genet Tsigie Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-03 11:05:14', '2026-07-10 07:23:42', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1783668222_6a509dfe0c538.pdf', NULL, NULL, NULL, '2026-07-09 09:17:31', 'Car', '', '', '', 'Waiting for new hard disk to be replaced', 'Henok Kibebew', ''),
(64, '4CE225C47H', 'HA-00013737-22', 'HP', 'PC', 'Genet Tsigie Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-03 11:06:30', '2026-07-10 07:17:32', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1783667852_6a509c8c75209.pdf', NULL, NULL, NULL, '2026-07-09 07:32:50', 'Car', '', '', 'Maintained', 'Format', 'Henok Kibebew', ''),
(65, 'CZC5280RPD', 'HA-00010186-15', 'HP', 'PC', 'Genet Tsigie Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-03 11:07:52', '2026-07-10 07:22:53', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1783668173_6a509dcd6507b.pdf', NULL, NULL, NULL, '2026-07-09 07:28:45', 'Car', '', '', 'Maintained', 'Format', 'Henok Kibebew', ''),
(66, 'CZC8277YKF', 'HA-00011060-18', 'HP', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'Hard Disk problem', NULL, 18, 18, NULL, '2026-07-06 06:59:12', '2026-07-17 13:11:13', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1784293873_6a5a29f1de65e.pdf', NULL, NULL, NULL, '2026-07-14 12:44:44', 'Branch', 'Firehiwot ', '0940240362', 'Maintained', 'Hard disk replacement requested', 'Abel', ''),
(67, 'PX3Z009731', 'HA', 'EPSON DS-7500', 'PC', 'Churchill Godana Branch', 'Closed', 'Medium', 'To Be Determined', NULL, 27, 26, NULL, '2026-07-06 08:02:33', '2026-07-10 07:15:09', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1783667709_6a509bfd3d8d8.pdf', NULL, NULL, NULL, '2026-07-08 12:59:35', 'Branch', 'wassihun', '', 'Maintained', 'service', 'rediet', ''),
(68, 'PX3Z009731', 'HA-00008114-19', 'EPSON DS-7500', 'Scanner', 'Gurara Kidane Mihret Branch', 'Closed', 'Medium', 'Communication Error', NULL, 27, 26, NULL, '2026-07-06 11:43:41', '2026-07-10 07:19:33', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1783667973_6a509d054d3f1.pdf', NULL, NULL, NULL, '2026-07-07 10:56:37', 'Branch', 'Tsiga', '0942646868', 'Maintained', 'service', '', ''),
(69, 'PX3Z009731', '', 'EPSON', 'Scanner', 'Churchill Godana Branch', 'Closed', 'Medium', 'Dosent operate properly', NULL, 27, 27, NULL, '2026-07-06 12:58:17', '2026-07-10 07:15:25', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1783667725_6a509c0d22bd8.pdf', NULL, NULL, NULL, '2026-07-07 09:11:16', 'Branch', 'wassihun', '0912664277', 'Maintained', 'service ', '', ''),
(70, 'PX3Z009429', 'HA-00008114-19', 'EPSON', 'Scanner', 'Gurara Kidane Mihret Branch', 'Closed', 'Medium', 'Doesnt operate properly', NULL, 27, 27, NULL, '2026-07-06 13:02:14', '2026-07-10 06:18:09', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1783664289_6a508ea1c8606.pdf', NULL, NULL, NULL, '2026-07-08 12:59:54', '', '', '', '', '', '', ''),
(71, 'CZC8277YKE', 'HA-00011060-18', 'HP', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'Harddisk', NULL, 18, 27, NULL, '2026-07-08 05:08:44', '2026-07-17 13:11:34', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1784293894_6a5a2a0605b05.pdf', NULL, NULL, NULL, '2026-07-14 12:46:33', '', 'Firehiwot', '0940240362', 'Maintained', 'Hared disk required', '', ''),
(72, '37RQ85J', 'CBE-225-CA-56744-13', 'DELL', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'It workes', NULL, 18, 27, NULL, '2026-07-08 05:13:53', '2026-07-17 13:12:21', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1784293941_6a5a2a352fa30.pdf', NULL, NULL, NULL, '2026-07-14 12:47:20', 'Branch', 'Firehiwot', '0940240362', 'Maintained', 'It works', '', ''),
(73, 'CZC6359YB0', 'HA-00020193-16', 'HP', 'PC', '41 Eyesus Branch', 'Closed', 'Medium', 'Storage sense', NULL, 26, 18, NULL, '2026-07-08 07:58:48', '2026-07-10 06:12:29', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1783663949_6a508d4d66d77.pdf', NULL, NULL, NULL, '2026-07-08 12:13:26', 'Branch', 'Yeabtsinat Getachew ', '0941258039', 'Maintained', 'storage cleared', '', ''),
(76, '5JRX85J', 'CBE-894-CA-57554-13', 'DELL', 'PC', 'Bela Mazoria Branch', 'Closed', 'Medium', 'Board Failure', NULL, 18, 27, NULL, '2026-07-13 10:49:42', '2026-07-30 12:53:31', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1785416011_6a6b494b0bc82.jpg', NULL, NULL, NULL, '2026-07-17 14:16:03', 'Car', 'Daniel', '0934407686', 'Maintained', 'Board Failure', '', ''),
(77, 'CZC6369YSF', 'HA-00018422-16', 'HP', 'PC', 'Theodros Square Branch', 'Closed', 'Medium', 'To be determind', NULL, 27, 27, NULL, '2026-07-15 10:44:01', '2026-07-20 11:27:17', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1784546837_6a5e061569ce0.pdf', NULL, NULL, NULL, '2026-07-16 11:40:27', 'Branch', 'Desaleg Gebre', '0911566561', '', 'Power supply is damaged but harddisk is functional', 'Desaleg gebre', '0911566561'),
(78, 'CZC749914H', 'HA-00005639', 'HP', 'PC', 'Theodros Square Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-16 10:04:26', '2026-07-20 11:26:02', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1784546762_6a5e05ca98551.pdf', NULL, NULL, NULL, '2026-07-16 15:37:34', 'Branch', 'Amanuel Tadesse', '0913295345', 'Maintained', 'Format', 'Desaleg Gebre', '0911566561'),
(79, 'CZC635B2XL', 'HA-00018623-16', 'HP', 'PC', 'Kidiste Mariam Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-17 08:38:35', '2026-07-21 06:56:19', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-07-21 09:56:19', 'Branch', 'Andualem', '0910822751', 'Maintained', 'FORMAT', 'Andualem', '0910822751'),
(80, '6T9S85J', 'HA-00006110-13', 'DELL', 'PC', 'Tikur Anbessa Branch', 'Closed', 'Medium', 'To be determined', NULL, 18, 27, NULL, '2026-07-20 12:41:24', '2026-07-30 10:27:29', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1785407249_6a6b271118472.pdf', NULL, NULL, NULL, '2026-07-29 09:37:13', 'Car', 'sisay ', '', 'Maintained', 'update the resource security', 'FIKERTE WONDESEN', '0947156641'),
(81, '4CE3006CBFX', 'HA-000128557-23', 'HP', 'PC', 'Tikur Anbessa Branch', 'Closed', 'Medium', 'To be determined', NULL, 18, 27, NULL, '2026-07-20 12:43:09', '2026-07-30 10:27:13', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1785407233_6a6b27014652b.pdf', NULL, NULL, NULL, '2026-07-23 14:30:09', 'Car', 'Sisay', '0918839071', 'Maintained', 'Format', 'FIKERTE WONDESEN', '0947156641'),
(82, 'WD75291320', 'HA-00001351-24', 'Kyosera Ecosys PA4500X', 'Printer', 'Birhanina Selam Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-21 07:12:15', '2026-07-30 12:32:08', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1785414728_6a6b44481f960.tif', NULL, NULL, NULL, '2026-07-23 11:01:17', 'Branch', 'Abebe Tadese', '0968650852', 'Maintained', '', 'Abebe', '0968650852'),
(83, 'R4E1630571', 'HA-00010534-22', 'Kyosera Ecosys P3150dn', 'Printer', 'Birhanina Selam Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-21 07:14:22', '2026-07-30 12:30:14', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1785414614_6a6b43d645a8d.pdf', NULL, NULL, NULL, '2026-07-23 11:00:26', 'Branch', 'Abebe Tadese', '0968650852', 'Maintained', '', 'Abebe', '0968650852'),
(84, 'CZC7487JVV', 'HA-00006364-14', 'HP proDesk 400 G4', 'PC', 'Gurara Kidane Mihret Branch', 'Closed', 'Medium', 'to be determined', NULL, 26, 26, NULL, '2026-07-22 07:32:04', '2026-07-27 12:38:01', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1785155881_6a675129aabe5.pdf', NULL, NULL, NULL, '2026-07-27 15:30:45', 'Branch', 'tigist(file operator)', '0977001925', 'Maintained', 'OS upgraded', 'Tigist', '0977001925'),
(85, 'E75665D8N993326', 'HA-00007250-19', 'Brother HL-L5200DW', 'Printer', 'Addis Ababa Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-27 06:49:47', '2026-07-30 12:29:02', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1785414542_6a6b438ece6df.tif', NULL, NULL, NULL, '2026-07-29 09:20:26', 'Car', '', '', 'Maintained', '', '', ''),
(86, 'E75665D8N994556  ', 'HA-00007251-19', 'Brother HL-L5200DW', 'Printer', 'Addis Ababa Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-27 06:50:46', '2026-07-30 12:28:29', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1785414509_6a6b436d567cf.tif', NULL, NULL, NULL, '2026-07-29 09:20:13', 'Car', '', '', 'Maintained', '', '', ''),
(87, 'CNG1JC9101024AB7KOH5312      ', ' HA-00006801-17', 'Small Samsung', 'Printer', 'Addis Ababa Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-27 06:53:10', '2026-08-31 07:58:56', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788163136_6a9534408f2a9.tif', NULL, NULL, NULL, '2026-08-17 13:10:08', 'Car', 'Henok Tamerat', '', '', 'Need fuser unit', '', ''),
(88, 'NULL', 'HA-091025-16', 'Samsung  ML-5015 ND', 'Printer', 'Addis Ababa Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-07-27 06:54:39', '2026-08-31 07:56:39', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788162999_6a9533b71ceb2.tif', NULL, NULL, NULL, '2026-08-17 13:09:29', 'Car', 'Henok Tamerat', '', '', 'Need fuser unit ', '', ''),
(90, 'X4RM002164', 'HA-00005246-19', 'EPSON LQ-590II', 'Printer', 'Menbere Patriarch Branch', 'Closed', 'Medium', 'To be determined', NULL, 26, 27, NULL, '2026-07-28 07:34:02', '2026-08-31 06:58:19', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159499_6a95260b37073.pdf', NULL, NULL, NULL, '2026-08-20 10:03:33', 'IT Department', 'meseret', '0918988000', '', 'Failed', '', ''),
(91, 'WD74Y81158', 'HA-00005065-25', 'Kyosera Ecosys', 'Printer', 'Menbere Patriarch Branch', 'Closed', 'Medium', 'To be determined', NULL, 26, 27, NULL, '2026-07-28 07:41:27', '2026-07-28 09:25:34', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1785230734_6a68758e525ca.tif', NULL, NULL, NULL, '2026-07-28 12:02:18', 'Branch', 'meseret tesfa', '0918988000', 'Maintained', 'Fixed', '', ''),
(92, 'CZC102CSM2', 'HA-00003172-21', 'HP', 'PC', 'Lagahar Branch', 'Closed', 'Medium', 'pc slow', NULL, 18, 18, NULL, '2026-07-29 07:22:44', '2026-07-30 11:47:42', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1785412062_6a6b39dec70de.tif', NULL, NULL, NULL, '2026-07-29 13:36:55', 'Car', 'gezahegn', '0939922177', 'Maintained', 'Format', 'Selamawit', '0939402171'),
(93, 'PW-0HS5NM', 'HA-00001649-25', 'THINKPAD', 'Laptop', 'Abiy Branch', 'Closed', 'Medium', 'SLEEP TIMER SETTING', NULL, 26, 26, NULL, '2026-07-29 09:43:55', '2026-07-30 11:29:03', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1785410943_6a6b357f19ce3.tif', NULL, NULL, NULL, '2026-07-29 13:38:05', 'IT Department', 'selamawit tilahun', '0939402171', 'Maintained', 'Setting fixed', 'BETELHEM', '0935197069'),
(94, '-', 'HA-00001351-24', 'Kyocera-Ecosys PA4500', 'Printer', 'Birhanina Selam Branch', 'Closed', 'Medium', 'Hardware problem', NULL, 27, 18, NULL, '2026-07-31 12:25:56', '2026-08-03 08:44:12', '', '', 3, NULL, NULL, 'uploads/signed_documents/signed_1785746652_6a7054dcaa4b9.tif', NULL, NULL, NULL, '2026-08-03 08:48:22', 'Branch', 'Abebe Tadese', '0968650852', 'Maintained', 'service', 'Abebe', '0968650852'),
(95, '4CE318BY9C', 'HA-00011864-23', 'HP', 'PC', 'Arada District Office Digital Banking Support', 'Closed', 'Medium', 'Board Failure', NULL, 18, 18, NULL, '2026-08-01 06:59:54', '2026-08-10 09:08:11', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1786352891_6a7994fb9422f.tif', NULL, NULL, NULL, '2026-08-08 08:42:42', 'Branch', 'Ashenafi', '0912686491', 'Maintained', 'Board Failure, and hard disk installed on other PC (HA-00015015-23) ', 'Ashenafi', ''),
(96, 'WD73539713', 'HA-00001282-24', 'Kyosera Ecosys PA4500X', 'Printer', 'Arat Kilo Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-08-03 08:06:04', '2026-08-10 12:02:00', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-10 15:02:00', 'Branch', '', '', 'Maintained', 'service', '', ''),
(97, 'CZC5522BL1', 'NO TAG', 'HP PRODESK 400 G2.5', 'PC', 'Piassa Branch', 'Closed', 'Medium', 'POWER NOT TURNING ON', NULL, 26, 26, NULL, '2026-08-05 07:24:06', '2026-08-31 07:24:39', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788161079_6a952c372241c.tif', NULL, NULL, NULL, '2026-08-11 08:28:57', 'IT Department', 'mahlet yared', '', '', 'Power supply failed', 'BETELHEM', '0935197069'),
(98, 'CZC7487HCJ', 'HA-00006813-18', 'HP PRODESK 400 G4', 'PC', 'Tilahun Abay Branch', 'Closed', 'Medium', 'power not turning on', NULL, 26, 26, NULL, '2026-08-06 06:05:11', '2026-08-10 08:55:42', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1786352142_6a79920e16f2b.tif', NULL, NULL, NULL, '2026-08-06 10:56:38', 'Branch', 'abebe', '0911106983', '', 'harddisk', 'abbebe', '0911106983'),
(99, '4CE306BZ6T', 'HA-00005316-23', 'HP 290 G4', 'PC', 'Tilahun Abay Branch', 'Closed', 'Medium', 'POWER BUTTON STUCK', NULL, 26, 26, NULL, '2026-08-06 06:07:44', '2026-08-10 08:55:16', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1786352116_6a7991f4368ae.tif', NULL, NULL, NULL, '2026-08-06 10:02:50', 'Branch', 'abbebe', '0911106983', 'Maintained', 'Fixed', 'abbebe', '0911106983'),
(100, 'CZC4351LV7', 'HA-00006644-16', 'HP', 'PC', 'Piassa Branch', 'Closed', 'Medium', 'Hard Disk problem', NULL, 26, 18, NULL, '2026-08-07 08:46:45', '2026-08-31 07:26:14', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788161174_6a952c969f7ac.tif', NULL, NULL, NULL, '2026-08-11 08:28:31', 'IT Department', 'mahlet', '', 'Maintained', 'fixed', 'Betelhem', '0935197069'),
(101, 'X4RK016579', 'HA-00007686-22', 'EPSON LQ 590II', 'Printer', 'Semen Mazegaja Branch', 'Closed', 'Medium', 'NOT Writing', NULL, 26, 26, NULL, '2026-08-10 13:36:35', '2026-09-17 11:52:59', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645979_6aabd49b004c0.tif', NULL, NULL, NULL, '2026-09-02 09:34:13', 'IT Department', 'mahlet', '0938042010', '', 'falied ', 'BETELHEM', '0935197069'),
(102, 'CNCHC24585', 'HA-00003920-11', 'HP lLazrJet P2055dn', 'Printer', 'Tayitu Bitul Branch', 'Closed', 'Medium', 'printer Port ', NULL, 27, 26, NULL, '2026-08-11 07:20:49', '2026-08-31 07:54:23', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788162863_6a95332fa4755.tif', NULL, NULL, NULL, '2026-08-17 13:08:47', 'Car', 'Henok Tamerat', '', '', 'Board Problem ', 'Tamrat', ''),
(103, 'CZC5532TCM', '', 'HP PRODESK 400 G2.5', 'PC', 'Birhanina Selam Branch', 'Closed', 'Medium', 'HARDDISK', NULL, 26, 26, NULL, '2026-08-11 12:33:41', '2026-08-31 07:34:35', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788161675_6a952e8b7a703.tif', NULL, NULL, NULL, '2026-08-19 09:37:10', 'Branch', 'HABTAMU ASEGE', '0941364926', 'Maintained', 'Hard disk replaced', '', ''),
(104, 'X4RK001772', 'NONE', 'EPSON LQ-590II', 'Printer', 'Meskel Square Branch', 'Closed', 'Medium', 'Port', NULL, 27, 27, NULL, '2026-08-11 12:46:49', '2026-08-31 07:52:47', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788162767_6a9532cf2609c.tif', NULL, NULL, NULL, '2026-08-12 08:54:38', 'Car', '', '', 'Maintained', 'Service ', 'mahlet yared', '0938042010'),
(105, '4GNS85J', 'HA-00001349-13', 'DELL', 'PC', 'Arada District Office Credit', 'Closed', 'Medium', 'To be determined', NULL, 26, 27, NULL, '2026-08-12 11:23:09', '2026-09-23 07:56:43', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-23 10:56:43', 'IT Department', 'mahlet', '0938042010', '', 'Board failed', 'Yared', '0912272492'),
(106, 'R4E1528549', 'NONE', 'Kyosera Ecosys P3150dn', 'Printer', 'Meskel Square Branch', 'Closed', 'Medium', 'To be determined', NULL, 26, 27, NULL, '2026-08-12 11:27:55', '2026-08-17 10:11:00', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-17 13:11:00', 'IT Department', 'Henok Tamrat', '0901001300', '', 'Drum Unit', '', ''),
(107, 'WD734343171', 'HA-00002486-23', 'Kyosera Ecosys', 'Printer', 'Abiy Branch', 'Closed', 'Medium', 'to be determined', NULL, 26, 26, NULL, '2026-08-15 08:42:44', '2026-08-31 07:32:23', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788161543_6a952e075f0f1.tif', NULL, NULL, NULL, '2026-08-17 13:10:15', 'IT Department', 'Henok Tamrat', '0901001300', '', 'Drum Unit', '', ''),
(108, 'CZC635B8H3', 'HA-00000783-11', 'HP PRODESK 400 G3', 'PC', 'Meskel Square Branch', 'Closed', 'Medium', 'to be determined', NULL, 26, 26, NULL, '2026-08-15 08:49:25', '2026-08-31 06:58:49', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159529_6a95262919de2.pdf', NULL, NULL, NULL, '2026-08-17 13:08:52', 'IT Department', 'Henok Tamrat', '0901001300', '', 'Hard disk failed', '', ''),
(109, 'PXCZ00940', 'HA-00008107-19', 'EPSON 7500', 'Scanner', 'Mahteme Ghandi Branch', 'Closed', 'Medium', 'BOARD', NULL, 26, 26, NULL, '2026-08-18 08:06:40', '2026-08-31 07:37:56', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788161876_6a952f543c533.tif', NULL, NULL, NULL, '2026-08-18 11:07:29', 'Branch', 'KETEMA', '0947387269', '', 'board FAILED', 'KETEMA', '0947387269'),
(110, 'CZC9321S3G', 'CBE-226-CA-101-14', 'HP 5800', 'PC', 'Mahteme Ghandi Branch', 'Closed', 'Medium', 'to be determined', NULL, 25, 26, NULL, '2026-08-18 08:41:19', '2026-09-17 11:49:57', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645797_6aabd3e5a931e.tif', NULL, NULL, NULL, '2026-08-27 09:26:59', 'Car', '', '', 'Maintained', '', 'KETEMA', '0947387269'),
(111, 'CZC82881W', 'HA-00009346-18', 'HP G5', 'PC', 'Mahteme Ghandi Branch', 'Closed', 'Medium', 'to be determined', NULL, 26, 26, NULL, '2026-08-18 08:50:04', '2026-08-31 07:02:36', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159756_6a95270c21fe9.pdf', NULL, NULL, NULL, '2026-08-26 08:56:29', 'IT Department', 'Mesele', '', 'Maintained', 'Format', 'KETEMA', '0947387269'),
(112, 'FRB4J2J', 'HA-017645-07', 'DELL GX520', 'PC', 'Mahteme Ghandi Branch', 'Closed', 'Medium', 'to be determined', NULL, 25, 26, NULL, '2026-08-18 08:58:57', '2026-09-17 11:49:27', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645767_6aabd3c7424f0.tif', NULL, NULL, NULL, '2026-08-27 09:26:47', 'Car', '', '', 'Maintained', '', 'KETEMA', '0947387269'),
(113, 'BZQQB5J', 'HA-00000110-07', 'DELL 790', 'PC', 'Mahteme Ghandi Branch', 'Closed', 'Medium', 'to be determined', NULL, 25, 26, NULL, '2026-08-18 09:01:31', '2026-09-17 11:50:52', '', '', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645852_6aabd41c2fe83.tif', NULL, NULL, NULL, '2026-08-27 09:26:36', 'Car', '', '', 'Maintained', '', 'KETEMA', '0947387269'),
(114, 'CZC635B7QS', 'HA-00006691-16', 'HP PRODESK 400 G3', 'PC', '41 Eyesus Branch', 'Closed', 'Medium', 'Cisco', NULL, 26, 26, NULL, '2026-08-19 06:32:07', '2026-08-31 07:35:58', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788161758_6a952ede14c1c.tif', NULL, NULL, NULL, '2026-08-19 09:32:37', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'OS Updated', 'BETELHEM', '0935197069'),
(115, 'CZC635B2Y5', 'HA-00018122-16', 'HP PRODESK 400 G3', 'PC', 'Kidiste Mariam Branch', 'Pending', 'Medium', 'slow', NULL, 27, 26, NULL, '2026-08-19 06:54:51', '2026-09-07 10:03:01', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Car', '', '', '', '', 'ANDUALEM', ''),
(116, 'CZC635BCT5', 'CBE-HA-112563-16', 'HP PRODESK 400 G3', 'PC', 'Minilik Hospital Branch', 'Closed', 'Medium', 'processor', NULL, 26, 26, NULL, '2026-08-19 13:29:57', '2026-08-19 13:30:28', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-08-19 16:30:28', 'Branch', 'roman', '0962022317', '', 'proccessor failed', 'roman degefa', '0962022317'),
(117, 'CZC0420DQK', 'NO TAG', 'HP COMPAC 6300', 'PC', 'Ferensay Legasion Branch', 'Closed', 'Medium', 'Cisco', NULL, 26, 26, NULL, '2026-08-19 13:51:32', '2026-08-31 06:56:20', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159380_6a95259485443.pdf', NULL, NULL, NULL, '2026-08-20 08:52:34', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'OS Updated', 'BETELHEM', '0935197069'),
(118, 'czc60101D0', 'HA-00003524-16', 'HP', 'PC', 'Genet Tsigie Branch', 'Closed', 'Medium', 'Network issue', NULL, 26, 27, NULL, '2026-08-19 13:55:09', '2026-08-31 06:57:17', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159437_6a9525cd318fd.pdf', NULL, NULL, NULL, '2026-08-20 08:52:10', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'OS Updated', 'mahlet yared', ''),
(119, 'CZC8277V2G', 'HA-00009633-18', 'HP PRODESK 400 G5', 'PC', 'Amist Killo Branch', 'Closed', 'Medium', 'Cisco', NULL, 26, 26, NULL, '2026-08-19 14:34:59', '2026-08-31 06:55:45', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159345_6a95257185ded.pdf', NULL, NULL, NULL, '2026-08-20 08:51:39', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'OS Updated', 'BETELHEM', '0935197069'),
(120, 'CZC635BJ9J', 'HA-00018052-16', 'HP', 'PC', 'Kebena Branch', 'Closed', 'Medium', 'Network issue', NULL, 26, 26, NULL, '2026-08-20 10:37:45', '2026-08-31 06:59:19', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159559_6a952647add8e.pdf', NULL, NULL, NULL, '2026-08-21 09:34:14', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'format', '', ''),
(121, 'CZC635BKC2', 'CBE-HA-110022-16', 'HP PRODESK 400 G3', 'PC', 'Bela  Branch', 'Closed', 'Medium', 'Cisco', NULL, 26, 26, NULL, '2026-08-21 06:32:06', '2026-08-31 06:59:53', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159593_6a9526690e5a6.pdf', NULL, NULL, NULL, '2026-08-21 09:33:05', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'OS Updated', 'Tamrat', ''),
(122, '27F885J', 'CBE-HA-059356-13', 'DELL OPTILEX 790', 'PC', 'Tayitu Bitul Branch', 'Closed', 'Medium', 'Cisco', NULL, 26, 26, NULL, '2026-08-21 10:09:49', '2026-08-31 07:00:21', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1788159621_6a9526855c93a.pdf', NULL, NULL, NULL, '2026-08-21 13:10:22', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'OS UPDATED', 'MAHLET YARED', ''),
(123, '3MCGQV3(ST)', 'HA-00008003-23', 'DELL', 'Laptop', 'Abiy Branch', 'Closed', 'Medium', 'Hardware problem', NULL, 18, 18, NULL, '2026-08-24 11:55:19', '2026-09-17 11:42:25', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645345_6aabd221ae587.tif', NULL, NULL, NULL, '2026-08-24 15:23:55', 'Car', 'Gezahegn', '', 'Maintained', 'The pc has been fully serviced  ', 'Ermias', '0939159908'),
(124, '4988SV3(ST)', 'HA-00008005-23', 'DELL', 'Laptop', 'Abiy Branch', 'Closed', 'Medium', 'keybord problem', NULL, 18, 26, NULL, '2026-08-24 11:55:24', '2026-09-17 11:42:03', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645323_6aabd20bbfb0b.tif', NULL, NULL, NULL, '2026-08-26 08:51:36', 'Car', 'Gezahegn', '', 'Maintained', 'Laptop fully serviced and maintained', 'ERMIAS MESFIN', ''),
(125, '3L38SV3(ST)', 'HA-00008038-23', 'DELL', 'Laptop', 'Abiy Branch', 'Closed', 'Medium', 'to be determined', NULL, 18, 26, NULL, '2026-08-24 11:56:22', '2026-09-17 11:40:22', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645222_6aabd1a68f8d2.tif', NULL, NULL, NULL, '2026-08-31 13:23:38', 'IT Department', 'selamawit', '', 'Maintained', 'Formatted to window11 changed to western pc', 'ERMIAS MESFIN', ''),
(126, '3359SV3', 'HA-00008024-23', 'DELL', 'Laptop', 'Abiy Branch', 'Closed', 'Medium', 'software problem', NULL, 18, 26, NULL, '2026-08-24 12:02:17', '2026-09-17 11:38:10', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645090_6aabd1222f168.tif', NULL, NULL, NULL, '2026-08-26 08:48:25', 'IT Department', 'Gezahegn', '', 'Maintained', 'Needs laptop image and keyboard changed', 'ER', ''),
(127, '-', 'HA-00008002-23', 'DELL', 'PC', 'Abiy Branch', 'Closed', 'Medium', 'Hardware problem', NULL, 18, 18, NULL, '2026-08-26 12:51:30', '2026-09-17 11:35:06', '', '', 3, NULL, NULL, 'uploads/signed_documents/signed_1789644906_6aabd06a7a73e.tif', NULL, NULL, NULL, '2026-08-31 13:26:10', 'IT Department', 'selamawit', '', '', 'damaged keyboard,fan system', 'selamawit', '0939402171'),
(128, 'TRF34706ZN', 'HA-00002552-15', 'HP', 'PC', 'Birhanina Selam Branch', 'Closed', 'Medium', 'Hardware problem', NULL, 18, 18, NULL, '2026-08-26 12:54:32', '2026-09-17 11:43:23', '', '', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645403_6aabd25b1d4a7.tif', NULL, NULL, NULL, '2026-08-27 16:31:44', 'Branch', 'Abebe', '0926063631', 'Maintained', 'Format', 'Anbesse', '0916953393'),
(129, 'WD75291320', 'HA00001351-24', 'kyocera ', 'Printer', 'Birhanina Selam Branch', 'Closed', 'Medium', 'To be determined', NULL, 26, 27, NULL, '2026-08-27 05:39:46', '2026-08-31 08:05:44', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788163544_6a9535d8139aa.pdf', NULL, NULL, NULL, '2026-08-27 16:35:17', 'Branch', 'Abebe', '', 'Maintained', 'drum unit damaged', 'Tizibt', ''),
(130, 'X4RK03083', 'HA-00008427-23', 'Epson LQ590II', 'Printer', 'Birhanina Selam Branch', 'Closed', 'Medium', 'To be determined', NULL, 26, 27, NULL, '2026-08-27 05:41:53', '2026-08-31 08:04:35', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788163475_6a95359396310.pdf', NULL, NULL, NULL, '2026-08-27 16:34:41', 'Branch', 'Abebe', '', 'Maintained', 'Serviced', 'Tizibt', ''),
(131, 'R4e1630571', 'HA-3010534-22', 'kycoera p3150dn', 'Printer', 'Birhanina Selam Branch', 'Closed', 'Medium', 'fixed', NULL, 26, 25, NULL, '2026-08-28 07:28:29', '2026-08-31 07:42:56', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788162176_6a953080d6d2d.tif', NULL, NULL, NULL, '2026-08-28 10:34:04', 'Branch', 'Daniel', '', 'Maintained', 'service', 'daniel', '0926063631'),
(132, 'WD75291320', 'HA-00001351-24', 'kyocera p4500', 'Printer', 'Birhanina Selam Branch', 'Closed', 'Medium', 'damaged', NULL, 26, 25, NULL, '2026-08-28 07:29:56', '2026-08-31 07:39:50', '', 'Branch Staff', 3, NULL, NULL, 'uploads/signed_documents/signed_1788161990_6a952fc616ffc.tif', NULL, NULL, NULL, '2026-08-28 10:33:02', 'Branch', 'Daneil', '', '', 'Damaged', 'daniel', '0926063631'),
(133, 'CZC7487K8X', 'HA-00007204-18', 'HP', 'PC', 'Jan Meda Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-08-31 08:34:02', '2026-09-02 06:12:02', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-02 09:12:02', 'Car', 'zenebe', '', '', 'harddisk', '', ''),
(134, 'CZC7487HG8', 'HA-00005528-18', 'HP', 'PC', 'IBS', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-08-31 08:39:35', '2026-09-02 06:11:29', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-02 09:11:29', 'Car', 'zenebe', '', '', 'harddisk', '', ''),
(135, 'CZC635BJFH', 'HA-112568', 'HP', 'PC', 'Minilik Hospital Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-08-31 08:41:27', '2026-09-02 06:10:26', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-02 09:10:26', 'Car', 'zenebe', '', '', 'Harddisk', '', ''),
(136, 'CZC7498YCK', 'HA-00006883', 'HP', 'PC', 'Addis Ababa Branch', 'Closed', 'Medium', 'HARDDISK FAIL', NULL, 27, 27, NULL, '2026-08-31 08:43:14', '2026-09-02 06:07:02', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-02 09:07:02', 'Car', 'zenebe', '', '', 'Need harddisk', '', ''),
(137, 'CZC8277XY9', 'HA-00011058-18', 'HP', 'PC', 'Addis Ababa Branch', 'Closed', 'Medium', 'To be determined', NULL, 27, 27, NULL, '2026-09-02 06:03:38', '2026-09-02 06:05:32', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-02 09:05:32', 'Car', 'zenebe', '', 'Maintained', 'Format', 'mahlet yared', ''),
(138, 'czc5530xsg', 'HA-00006635-16', 'HP', 'PC', 'Tikur Anbessa Branch', 'Active', 'Medium', 'TO BE DETERMINDE', NULL, NULL, 25, NULL, '2026-09-03 07:03:51', '2026-09-03 07:03:51', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', ''),
(139, '34VK85G', 'HA-00009885-14', 'DELL', 'PC', 'Bela Mazoria Branch', 'Closed', 'Medium', 'TO BE DETERMINDE', NULL, 27, 25, NULL, '2026-09-03 07:05:21', '2026-09-07 10:06:28', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-07 13:06:28', 'IT Department', 'mahlet yared', '', '', 'Harddisk fail', '', ''),
(140, 'CZC6359YKY', 'HA-00014357-16', 'HP', 'PC', 'Churchill Godana Branch', 'Closed', 'Medium', 'NETWORK CISCO UPDATE ISSUE', NULL, 27, 27, NULL, '2026-09-04 07:58:10', '2026-09-04 10:47:03', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-04 13:47:03', 'IT Department', 'mahlet', '', 'Maintained', 'format', 'MAHLET', ''),
(141, 'CZC1328PC0', 'NULL', 'HP', 'PC', 'Lagahar Branch', 'Closed', 'Medium', 'VGA PROBLEM', NULL, 27, 27, NULL, '2026-09-04 08:04:51', '2026-09-07 10:08:03', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-07 13:08:03', 'Car', '', '', 'Maintained', 'VGA worked', 'HENOK', ''),
(142, 'JHGX85J', 'HA-00000081-01', 'DELL', 'PC', 'Bela Mazoria Branch', 'Closed', 'Medium', 'Hard disk Failure', NULL, 27, 26, NULL, '2026-09-07 07:04:10', '2026-09-07 10:09:12', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-07 13:09:12', 'IT Department', 'mahlet yared', '', '', 'Harddisk failed', 'Hana', '0955396157'),
(143, '-', 'HA-00002785-13', 'DELL', 'PC', 'Addis Ababa Branch', 'Closed', 'Medium', 'TO BE DETERMINED', NULL, 27, 18, NULL, '2026-09-07 08:38:21', '2026-09-07 10:10:48', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-07 13:10:48', 'Car', '', '', '', 'Harddisk failed', '', ''),
(144, '6BF585J', 'HA-00001104-13', 'DELL', 'PC', 'Arat Kilo Branch', 'Closed', 'Medium', 'to be determined', NULL, 27, 18, NULL, '2026-09-07 08:41:07', '2026-09-14 08:58:06', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-14 11:58:06', NULL, NULL, NULL, NULL, NULL, '', ''),
(145, '4CE306BZ00', 'HA-00005287-23', 'HP', 'PC', 'Mahteme Ghandi Branch', 'Closed', 'Medium', 'NETWORK CISCO UPDATE ISSUE', NULL, 18, 26, NULL, '2026-09-08 10:23:24', '2026-09-08 10:29:13', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-08 13:29:13', 'Car', 'Yohannes', '0923854722', 'Maintained', 'CISCO Anyconnect updated', 'SELAMAWIT', '0939402171'),
(146, 'B7QS85J', 'cbe-ha-060298-14', 'DELL OPTILEX 790', 'PC', 'Dejach Wube Branch', 'Pending', 'Medium', 'BOOT OPTION', NULL, 26, 26, NULL, '2026-09-14 09:01:23', '2026-09-14 09:16:07', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'BETELHEM', '0935197069'),
(147, 'CZC5532PL7', 'HA-00006940-16', 'HP PRODESK 400 G2.5', 'PC', 'Dejach Wube Branch', 'Closed', 'Medium', 'Cisco', NULL, 26, 26, NULL, '2026-09-14 09:14:35', '2026-09-17 11:51:50', '', 'IT Department', 3, NULL, NULL, 'uploads/signed_documents/signed_1789645910_6aabd4564518d.tif', NULL, NULL, NULL, '2026-09-15 08:32:04', 'IT Department', 'betelhem biruk', '0935197069', 'Maintained', 'OS Updated', 'BETELHEM', '0935197069'),
(148, 'wd73431875', '-', 'KYOCERA ECOSYS PA4500', 'Printer', 'Addis Ababa Branch', 'Closed', 'Medium', 'Hardware problem', NULL, 18, 18, NULL, '2026-09-16 06:39:56', '2026-09-17 10:24:44', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-17 13:24:44', 'IT Department', 'Mese', '0911476246', 'Maintained', 'Maintained', '', ''),
(149, '4CE213DFRD', 'HA-00011907-22', 'HP 290 G4', 'PC', 'Addis Ababa Branch', 'Closed', 'Medium', 'Hard disk Failure', NULL, 18, 26, NULL, '2026-09-16 07:11:33', '2026-09-17 10:29:18', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-17 13:29:18', 'IT Department', 'Mese', '0911476246', '', 'Needs Hard disk replacement', 'abeba abebe', '0929138916'),
(150, 'CZC8288828M', 'HA-00009922-18', 'HP PRODESK 400 G5', 'PC', 'Tilahun Abay Branch', 'Closed', 'Medium', 'HARDDISK', NULL, 26, 26, NULL, '2026-09-16 08:59:02', '2026-09-17 12:13:32', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-17 15:13:32', '', 'samuel abesir', '0977709180', 'Maintained', 'Hard disk replaced', 'Tamrat', ''),
(151, 'CZC7487HCJ', 'HA-00006813-18', 'HP PRODESK 400 G4', 'PC', 'Tilahun Abay Branch', 'Closed', 'Medium', 'HARDDISK', NULL, 26, 26, NULL, '2026-09-17 10:50:35', '2026-09-17 12:12:59', '', 'samuel abesir', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-17 15:12:59', 'Branch', 'samuel abesir', '0977709180', '', 'Hardware failure', '', ''),
(152, 'CZC635B61B', 'CBE-HA-110775-16', 'HP ProDesk 400 G3', 'PC', 'Bela Mazoria Branch', 'Closed', 'Medium', 'Pc given from IT Department to Bela mazoria Branch', NULL, 18, 18, NULL, '2026-09-18 06:06:44', '2026-09-23 07:56:11', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-23 10:56:11', 'IT Department', 'Selamawit ', '', '', '', '', ''),
(153, '34VK85J', 'HA-00009885-14', 'DELL 790', 'PC', 'Bela Mazoria Branch', 'Closed', 'Medium', 'Power button', NULL, 18, 18, NULL, '2026-09-21 06:08:37', '2026-09-29 10:59:58', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-29 11:51:15', 'Branch', 'Sisay', '0918839071', 'Maintained', 'Maintained', 'Selamawit', '0939402171'),
(154, '90N75V3(ST)', 'HA-00008030-23', 'DELL', 'PC', 'Abiy Branch', 'Closed', 'Medium', 'To install WU', NULL, 18, 18, NULL, '2026-09-22 11:18:15', '2026-09-22 11:21:58', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-22 14:21:58', 'Car', 'Oliyad', '0920683484', 'Maintained', '', 'Selamawit', '0939402171'),
(155, 'E71448H4J768916', 'CBE-0E-097517-17', 'Brother', 'Printer', 'Diaspora Branch', 'Closed', 'Medium', 'Hardware problem', NULL, 18, 18, NULL, '2026-09-23 06:13:44', '2026-09-23 06:14:26', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-23 09:14:26', '', 'Mesele', '0911476246', 'Maintained', 'Maintained', 'Mesele', '0911476246'),
(156, 'CZC5293F1V', 'NO TAG', 'HP PRODESK 400 G1', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'OS CORUPTED', NULL, 26, 26, NULL, '2026-09-23 07:58:13', '2026-09-23 12:15:19', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-23 15:15:19', 'Branch', 'Frehiwot Lemma', '0940240362', '', '', 'FRE', ''),
(157, 'E75667C8N970747', '-', 'Brother', 'Printer', 'Gurara Kidane Mihret Branch', 'Closed', 'Medium', 'Hardware problem', NULL, 18, 18, NULL, '2026-09-25 11:51:41', '2026-09-25 11:53:07', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-25 14:52:36', 'Branch', 'Azale', '0932463380', 'Maintained', 'Maintained', 'Azale', '0932463380'),
(158, 'CZC7487K5Y', 'HA-00006362-18', 'HP ProDesk 400 G4', 'PC', 'Gurara Kidane Mihret Branch', 'Active', 'Medium', 'Hard disk Failure', NULL, NULL, 18, NULL, '2026-09-26 06:23:24', '2026-09-26 06:23:24', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Azale', '0932463380'),
(159, '4CE225C912', 'HA-00013774-22', 'HP', 'PC', 'Etege Menen Branch', 'Closed', 'Medium', 'TO BE DETERMNED', NULL, 27, 27, NULL, '2026-09-30 10:51:42', '2026-09-30 10:55:05', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-30 13:55:05', 'IT Department', '', '', 'Maintained', 'ADDITIONAL RAM IS ADDED', 'MESE', ''),
(160, '4CE306BXH8', 'HA-00005329-23', 'HP', 'PC', 'Etege Menen Branch', 'Closed', 'Medium', 'TO BE DETERMINED', NULL, 27, 27, NULL, '2026-09-30 10:52:46', '2026-09-30 10:54:32', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-09-30 13:54:32', 'IT Department', '', '', 'Maintained', 'ADDITIONAL RAM IS ADDED', 'MESE', ''),
(161, '4CE225D327', '-', 'HP ProDesk 290 G4', 'PC', 'Tikur Anbessa Branch', 'Closed', 'Medium', 'Hard disk Failure', NULL, 26, 18, NULL, '2026-10-07 06:43:07', '2026-10-17 06:28:26', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-17 09:28:26', 'Branch', 'fikirte getahun(cn)', '0913002862', 'Maintained', 'harddisk replaced', 'Selamawit', '0939402171'),
(162, '4CE22TBXMN', 'HA-00001550-23', 'HP', 'PC', 'Tikur Anbessa Branch', 'Closed', 'Medium', 'TO BE DETERMINED (HAVE IRRITATING VOICE)', NULL, 27, 27, NULL, '2026-10-09 07:25:59', '2026-10-12 05:50:15', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-12 08:50:15', 'Car', '', '', 'Maintained', 'maintained', 'mulu', '0991857399'),
(163, 'CZC8277W78', 'HA-00009553-18', 'HP', 'PC', 'Finfine Branch', 'Closed', 'Medium', 'FORMAT', NULL, 26, 27, NULL, '2026-10-09 13:19:04', '2026-10-13 07:48:43', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-10-13 10:48:43', 'Branch', 'abel', '0913238367', 'Maintained', 'OS upgraded', 'ABEL', '0913238367'),
(164, 'CZC6359Z01', 'HA-110044-16', 'HP', 'PC', 'Mehal Ketema', 'Closed', 'Medium', 'BOARD DAMAGED BY BERERO', NULL, NULL, 18, NULL, '2026-10-09 13:22:33', '2026-12-22 12:07:25', '', 'Branch Staff', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-22 15:07:25', NULL, NULL, NULL, NULL, NULL, '', ''),
(165, 'CZC6359Z01j', 'HA-110044-16n', 'hp', 'PC', 'Mehal Ketema', 'Active', 'Medium', 'not', NULL, NULL, 26, NULL, '2026-12-22 11:54:44', '2026-12-22 11:54:44', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'B', 'M'),
(166, 'sn', 'tg', 'hp', 'Laptop', '41 Eyesus Branch', 'Closed', 'Medium', 'not', NULL, NULL, 26, NULL, '2026-12-22 11:55:03', '2026-12-22 11:55:29', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-22 14:55:29', NULL, NULL, NULL, NULL, NULL, 'n', 'm'),
(167, 'sn', 'tg', 'hp', 'Laptop', 'Filwuha Branch', 'Active', 'Medium', 'not', NULL, NULL, 26, NULL, '2026-12-22 11:55:47', '2026-12-22 11:55:47', '', '', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', ''),
(168, 'sn-sn', 'HA-110044-16', 'hp', 'Printer', 'Ferensay Legasion Branch', 'Closed', 'Medium', 'not', NULL, 26, 26, NULL, '2026-12-24 11:18:53', '2026-12-24 11:25:47', '', 'IT Department', 3, NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-24 14:25:47', '', '', '', '', '', 'B', 'M');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_files`
--

CREATE TABLE `ticket_files` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `must_change_password` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `password`, `role`, `created_at`, `must_change_password`, `last_login`, `status`) VALUES
(1, 'Super Admin', '1234567', 'super_admin', '2026-05-10 11:38:32', 0, '2026-09-17 13:45:38', 'active'),
(18, 'Selamawit Tilahun', 'Welcome3cbe', 'admin', '2026-05-15 13:24:30', 0, '2026-10-09 16:19:37', 'active'),
(24, 'Ermias Mesfin', 'Welcome2ERMI', 'user', '2026-05-16 08:48:31', 0, '2026-10-15 13:16:05', 'active'),
(25, 'Henok Tamrat', '1234567@H', 'user', '2026-05-16 09:05:47', 0, '2026-09-17 14:48:00', 'active'),
(26, 'Betelhem biruk', 'Welcome2@cbe', 'super_admin', '2026-05-18 05:29:41', 0, '2026-12-24 14:11:36', 'active'),
(27, 'Mahlet Yared', 'Mahi@123', 'admin', '2026-05-18 06:05:36', 0, '2026-10-17 08:32:52', 'active'),
(28, 'Tadesse Fiseha', 'Tade@1826', 'super_admin', '2026-05-18 07:27:25', 0, '2026-07-25 11:13:31', 'active'),
(30, 'yonatan wondu', 'Welcome2@cbe', 'user', '2026-05-18 13:00:32', 0, '2026-05-18 16:06:23', 'active'),
(31, 'Yedidia Melesse', 'Welcome2yidu', 'user', '2026-05-19 13:08:00', 0, '2026-06-29 09:57:54', 'active'),
(32, 'mesele Nigatu', 'Welcome2@cbe', 'admin', '2026-05-22 10:23:21', 0, '2026-05-22 13:29:36', 'active'),
(33, 'Yeabsira Alemayehu', 'Welcome3cbe', 'user', '2026-05-22 10:32:52', 0, '2026-05-22 13:34:09', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_id` (`ticket_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `fk_assigned_user` (`assigned_to`);

--
-- Indexes for table `ticket_files`
--
ALTER TABLE `ticket_files`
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
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=261;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- AUTO_INCREMENT for table `ticket_files`
--
ALTER TABLE `ticket_files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `attachments_ibfk_1` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `fk_assigned_user` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
