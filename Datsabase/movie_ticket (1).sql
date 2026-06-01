-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2026 at 04:36 AM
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
-- Database: `movie_ticket`
--

-- --------------------------------------------------------

--
-- Table structure for table `actors`
--

CREATE TABLE `actors` (
  `actor_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `actors`
--

INSERT INTO `actors` (`actor_id`, `name`, `image`) VALUES
(1, '	 Jaafar Jackson, Nia Long, Juliano Valdi, KeiLyn Durrel Jones, Laura Harrier, Jessica Sula, Mike My', NULL),
(2, 'Zahid Hasan, Afsana Mimi, Chanchal Chowdhury, Jaya Ahsan, Aupee Karim, Tariq Anam Khan, Azad Abul Ka', NULL),
(3, 'Hashir H., Alan Bin Siraj, Ajin Joy, Vinayak V.', NULL),
(4, 'Lucien Laviscount, Hannah John-Kamen, Ethan Embry, Lewis Tan, Holt McCallany, Adam Levy', NULL),
(5, 'Matthew McConaughey, Anne Hathaway, Jessica Chastain, Bill Irwin, Ellen Burstyn, Michael Caine', NULL),
(6, 'Leonardo DiCaprio, Ken Watanabe, Joseph Gordon-Levitt, Marion Cotillard, Elliot Page, Tom Hardy, Cil', NULL),
(7, 'Soubin Shahir, Arjun Ashokan, Sajin Gopu, Siju Sunny, Chemban Vinod Jose, Anantharaman Ajay, Afsal P', NULL),
(8, 'Shane Nigam, Soubin Shahir, Fahadh Faasil, Sreenath Bhasi, Mathew Thomas', NULL),
(9, 'Soubin Shahir, Sreenath Bhasi, Deepak Parambol, Balu Varghese, Ganapathi S. Poduval, Lal Jr., Abhira', NULL),
(10, 'Dhanush, Arun Vijay, Sathyaraj, P. Samuthirakani, Nithya Menen, Shalini Pandey, Rajkiran, R. Parthib', NULL),
(11, 'Chanchal Chowdhury, Masuma Rahman Nabila, Partha Barua', NULL),
(12, 'Mosharraf Karim, Chanchal Chowdhury, Sariful Razz, Sabila Nur, Shyamol Mawla, Azmeri Haque Badhon, Z', NULL),
(13, 'Sally Field, Lewis Pullman, Joan Chen, Kathy Baker, Beth Grant, Sofia Black-D Elia, Colm Meaney, Alf', NULL),
(14, 'Jon Bernthal, Deborah Ann Woll, Jason R. Moore, Judith Light', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `seat_id` int(11) DEFAULT NULL,
  `show_id` int(11) DEFAULT NULL,
  `cust_id` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `seat_id`, `show_id`, `cust_id`, `status`) VALUES
(1, 46, 4, 5, 'pending'),
(2, 51, 4, 5, 'pending'),
(3, 0, 0, NULL, 'pending'),
(4, 45, 4, 5, 'pending'),
(5, 3, 4, 5, 'pending'),
(6, 0, 4, NULL, 'booked'),
(7, 0, 4, NULL, 'booked'),
(8, 38, 0, NULL, 'booked'),
(9, 9, 0, NULL, 'booked'),
(10, 6, 4, NULL, 'booked'),
(11, 10, 4, NULL, 'booked'),
(12, 105, 6, NULL, 'booked'),
(13, 204, 8, NULL, 'booked'),
(14, 236, 8, NULL, 'booked'),
(15, 175, 7, NULL, 'pending'),
(16, 175, 7, NULL, 'booked'),
(17, 175, 7, NULL, 'pending'),
(18, 175, 7, NULL, 'booked');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `cust_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `movie_id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `language` varchar(50) DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`movie_id`, `title`, `genre`, `language`, `poster`) VALUES
(1, 'Safe House', 'Thriller', 'English', 'uploads/Safe House.jpg'),
(2, 'Interstellar', 'Sci-fi/Adventure', 'English', 'uploads/Interstellar.jpg'),
(3, 'Inception', 'Sci-fi/Action', 'English', 'uploads/inception.jpg'),
(4, 'Romancham', 'Horror/Comedy', 'Malayalam', 'uploads/Romancham.jpg'),
(5, 'Kumbalangi Nights', 'Romance/Drama ', 'Malayalam', 'uploads/Kumbalangi Nights.jpg'),
(6, 'Manjummel Boys', ' Thriller/Drama', 'Malayalam', 'uploads/Munjummel Boys.jpg'),
(7, 'Idli Kadai', 'Family Drama', 'Tamil', 'uploads/Idli Kadai.jpg'),
(8, 'Vaazha II: Biopic of a Billion Bros', 'Coming of Age Action Comedy', 'Malayalam', 'uploads/Vaazha II.jpg'),
(9, 'Michael', 'Biographical Drama', 'English', 'uploads/Michael.jpg'),
(10, 'Aynabaji', 'Thriller/Crime', 'Bangla', 'uploads/Aynabaji.jpg'),
(11, 'Bonolota Express', 'Adventure/Comedy', 'Bangla', 'uploads/Bonolota Express.jpg'),
(12, 'Remarkably Bright Creatures', 'Mystery Drama', 'English', 'uploads/Remarkably Bright Creatures.jpg'),
(13, 'The Punisher: One Last Kill', 'Acrion/Crime', 'English', 'uploads/The Punisher One Last Kill.jpg'),
(14, 'Utshob', 'Comedy Drama', 'Bangla', 'uploads/Uthshob.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `movie_actor`
--

CREATE TABLE `movie_actor` (
  `movie_id` int(11) NOT NULL,
  `actor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movie_actor`
--

INSERT INTO `movie_actor` (`movie_id`, `actor_id`) VALUES
(1, 4),
(2, 5),
(3, 6),
(4, 7),
(5, 8),
(6, 9),
(7, 10),
(8, 3),
(9, 1),
(10, 11),
(11, 12),
(12, 13),
(13, 14),
(14, 2);

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `seat_id` int(11) NOT NULL,
  `theatre_id` int(11) DEFAULT NULL,
  `show_id` int(11) DEFAULT NULL,
  `seat_number` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`seat_id`, `theatre_id`, `show_id`, `seat_number`) VALUES
(2, 1, 4, 'A1'),
(3, 1, 4, 'A2'),
(4, 1, 4, 'A3'),
(5, 1, 4, 'A4'),
(6, 1, 4, 'A5'),
(7, 1, 4, 'A6'),
(8, 1, 4, 'A7'),
(9, 1, 4, 'A8'),
(10, 1, 4, 'A9'),
(11, 1, 4, 'A10'),
(12, 1, 4, 'B1'),
(13, 1, 4, 'B2'),
(14, 1, 4, 'B3'),
(15, 1, 4, 'B4'),
(16, 1, 4, 'B5'),
(17, 1, 4, 'B6'),
(18, 1, 4, 'B7'),
(19, 1, 4, 'B8'),
(20, 1, 4, 'B9'),
(21, 1, 4, 'B10'),
(22, 1, 4, 'C1'),
(23, 1, 4, 'C2'),
(24, 1, 4, 'C3'),
(25, 1, 4, 'C4'),
(26, 1, 4, 'C5'),
(27, 1, 4, 'C6'),
(28, 1, 4, 'C7'),
(29, 1, 4, 'C8'),
(30, 1, 4, 'C9'),
(31, 1, 4, 'C10'),
(32, 1, 4, 'D1'),
(33, 1, 4, 'D2'),
(34, 1, 4, 'D3'),
(35, 1, 4, 'D4'),
(36, 1, 4, 'D5'),
(37, 1, 4, 'D6'),
(38, 1, 4, 'D7'),
(39, 1, 4, 'D8'),
(40, 1, 4, 'D9'),
(41, 1, 4, 'D10'),
(42, 1, 4, 'E1'),
(43, 1, 4, 'E2'),
(44, 1, 4, 'E3'),
(45, 1, 4, 'E4'),
(46, 1, 4, 'E5'),
(47, 1, 4, 'E6'),
(48, 1, 4, 'E7'),
(49, 1, 4, 'E8'),
(50, 1, 4, 'E9'),
(51, 1, 4, 'E10'),
(52, 5, 5, 'A1'),
(53, 5, 5, 'A2'),
(54, 5, 5, 'A3'),
(55, 5, 5, 'A4'),
(56, 5, 5, 'A5'),
(57, 5, 5, 'A6'),
(58, 5, 5, 'A7'),
(59, 5, 5, 'A8'),
(60, 5, 5, 'A9'),
(61, 5, 5, 'A10'),
(62, 5, 5, 'B1'),
(63, 5, 5, 'B2'),
(64, 5, 5, 'B3'),
(65, 5, 5, 'B4'),
(66, 5, 5, 'B5'),
(67, 5, 5, 'B6'),
(68, 5, 5, 'B7'),
(69, 5, 5, 'B8'),
(70, 5, 5, 'B9'),
(71, 5, 5, 'B10'),
(72, 5, 5, 'C1'),
(73, 5, 5, 'C2'),
(74, 5, 5, 'C3'),
(75, 5, 5, 'C4'),
(76, 5, 5, 'C5'),
(77, 5, 5, 'C6'),
(78, 5, 5, 'C7'),
(79, 5, 5, 'C8'),
(80, 5, 5, 'C9'),
(81, 5, 5, 'C10'),
(82, 5, 5, 'D1'),
(83, 5, 5, 'D2'),
(84, 5, 5, 'D3'),
(85, 5, 5, 'D4'),
(86, 5, 5, 'D5'),
(87, 5, 5, 'D6'),
(88, 5, 5, 'D7'),
(89, 5, 5, 'D8'),
(90, 5, 5, 'D9'),
(91, 5, 5, 'D10'),
(92, 5, 5, 'E1'),
(93, 5, 5, 'E2'),
(94, 5, 5, 'E3'),
(95, 5, 5, 'E4'),
(96, 5, 5, 'E5'),
(97, 5, 5, 'E6'),
(98, 5, 5, 'E7'),
(99, 5, 5, 'E8'),
(100, 5, 5, 'E9'),
(101, 5, 5, 'E10'),
(102, 10, 6, 'A1'),
(103, 10, 6, 'A2'),
(104, 10, 6, 'A3'),
(105, 10, 6, 'A4'),
(106, 10, 6, 'A5'),
(107, 10, 6, 'A6'),
(108, 10, 6, 'A7'),
(109, 10, 6, 'A8'),
(110, 10, 6, 'A9'),
(111, 10, 6, 'A10'),
(112, 10, 6, 'B1'),
(113, 10, 6, 'B2'),
(114, 10, 6, 'B3'),
(115, 10, 6, 'B4'),
(116, 10, 6, 'B5'),
(117, 10, 6, 'B6'),
(118, 10, 6, 'B7'),
(119, 10, 6, 'B8'),
(120, 10, 6, 'B9'),
(121, 10, 6, 'B10'),
(122, 10, 6, 'C1'),
(123, 10, 6, 'C2'),
(124, 10, 6, 'C3'),
(125, 10, 6, 'C4'),
(126, 10, 6, 'C5'),
(127, 10, 6, 'C6'),
(128, 10, 6, 'C7'),
(129, 10, 6, 'C8'),
(130, 10, 6, 'C9'),
(131, 10, 6, 'C10'),
(132, 10, 6, 'D1'),
(133, 10, 6, 'D2'),
(134, 10, 6, 'D3'),
(135, 10, 6, 'D4'),
(136, 10, 6, 'D5'),
(137, 10, 6, 'D6'),
(138, 10, 6, 'D7'),
(139, 10, 6, 'D8'),
(140, 10, 6, 'D9'),
(141, 10, 6, 'D10'),
(142, 10, 6, 'E1'),
(143, 10, 6, 'E2'),
(144, 10, 6, 'E3'),
(145, 10, 6, 'E4'),
(146, 10, 6, 'E5'),
(147, 10, 6, 'E6'),
(148, 10, 6, 'E7'),
(149, 10, 6, 'E8'),
(150, 10, 6, 'E9'),
(151, 10, 6, 'E10'),
(152, 4, 7, 'A1'),
(153, 4, 7, 'A2'),
(154, 4, 7, 'A3'),
(155, 4, 7, 'A4'),
(156, 4, 7, 'A5'),
(157, 4, 7, 'A6'),
(158, 4, 7, 'A7'),
(159, 4, 7, 'A8'),
(160, 4, 7, 'A9'),
(161, 4, 7, 'A10'),
(162, 4, 7, 'B1'),
(163, 4, 7, 'B2'),
(164, 4, 7, 'B3'),
(165, 4, 7, 'B4'),
(166, 4, 7, 'B5'),
(167, 4, 7, 'B6'),
(168, 4, 7, 'B7'),
(169, 4, 7, 'B8'),
(170, 4, 7, 'B9'),
(171, 4, 7, 'B10'),
(172, 4, 7, 'C1'),
(173, 4, 7, 'C2'),
(174, 4, 7, 'C3'),
(175, 4, 7, 'C4'),
(176, 4, 7, 'C5'),
(177, 4, 7, 'C6'),
(178, 4, 7, 'C7'),
(179, 4, 7, 'C8'),
(180, 4, 7, 'C9'),
(181, 4, 7, 'C10'),
(182, 4, 7, 'D1'),
(183, 4, 7, 'D2'),
(184, 4, 7, 'D3'),
(185, 4, 7, 'D4'),
(186, 4, 7, 'D5'),
(187, 4, 7, 'D6'),
(188, 4, 7, 'D7'),
(189, 4, 7, 'D8'),
(190, 4, 7, 'D9'),
(191, 4, 7, 'D10'),
(192, 4, 7, 'E1'),
(193, 4, 7, 'E2'),
(194, 4, 7, 'E3'),
(195, 4, 7, 'E4'),
(196, 4, 7, 'E5'),
(197, 4, 7, 'E6'),
(198, 4, 7, 'E7'),
(199, 4, 7, 'E8'),
(200, 4, 7, 'E9'),
(201, 4, 7, 'E10'),
(202, 8, 8, 'A1'),
(203, 8, 8, 'A2'),
(204, 8, 8, 'A3'),
(205, 8, 8, 'A4'),
(206, 8, 8, 'A5'),
(207, 8, 8, 'A6'),
(208, 8, 8, 'A7'),
(209, 8, 8, 'A8'),
(210, 8, 8, 'A9'),
(211, 8, 8, 'A10'),
(212, 8, 8, 'B1'),
(213, 8, 8, 'B2'),
(214, 8, 8, 'B3'),
(215, 8, 8, 'B4'),
(216, 8, 8, 'B5'),
(217, 8, 8, 'B6'),
(218, 8, 8, 'B7'),
(219, 8, 8, 'B8'),
(220, 8, 8, 'B9'),
(221, 8, 8, 'B10'),
(222, 8, 8, 'C1'),
(223, 8, 8, 'C2'),
(224, 8, 8, 'C3'),
(225, 8, 8, 'C4'),
(226, 8, 8, 'C5'),
(227, 8, 8, 'C6'),
(228, 8, 8, 'C7'),
(229, 8, 8, 'C8'),
(230, 8, 8, 'C9'),
(231, 8, 8, 'C10'),
(232, 8, 8, 'D1'),
(233, 8, 8, 'D2'),
(234, 8, 8, 'D3'),
(235, 8, 8, 'D4'),
(236, 8, 8, 'D5'),
(237, 8, 8, 'D6'),
(238, 8, 8, 'D7'),
(239, 8, 8, 'D8'),
(240, 8, 8, 'D9'),
(241, 8, 8, 'D10'),
(242, 8, 8, 'E1'),
(243, 8, 8, 'E2'),
(244, 8, 8, 'E3'),
(245, 8, 8, 'E4'),
(246, 8, 8, 'E5'),
(247, 8, 8, 'E6'),
(248, 8, 8, 'E7'),
(249, 8, 8, 'E8'),
(250, 8, 8, 'E9'),
(251, 8, 8, 'E10');

-- --------------------------------------------------------

--
-- Table structure for table `shows`
--

CREATE TABLE `shows` (
  `show_id` int(11) NOT NULL,
  `movie_id` int(11) DEFAULT NULL,
  `theatre_id` int(11) DEFAULT NULL,
  `show_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shows`
--

INSERT INTO `shows` (`show_id`, `movie_id`, `theatre_id`, `show_date`, `start_time`, `end_time`) VALUES
(1, 2, 1, '2026-05-15', '10:00:00', '13:00:00'),
(2, 3, 1, '2026-05-15', '15:00:00', '17:30:00'),
(3, 1, 1, '2026-05-15', '19:00:00', '21:00:00'),
(4, 1, 1, '2026-05-19', '10:00:00', '13:00:00'),
(5, 8, 5, '2026-05-19', '10:00:00', '13:00:00'),
(6, 14, 10, '2026-05-19', '10:00:00', '13:00:00'),
(7, 4, 4, '2026-05-19', '15:00:00', '18:00:00'),
(8, 11, 8, '2026-05-19', '10:00:00', '13:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `theatre`
--

CREATE TABLE `theatre` (
  `theatre_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theatre`
--

INSERT INTO `theatre` (`theatre_id`, `name`, `location`) VALUES
(1, 'Star Cineplex', 'Bashundhara, Dhaka'),
(2, 'Blockbuster Cinemas', 'Jamuna Future Park, Dhaka'),
(3, 'Lion Cinemas', 'Keraniganj, Dhaka'),
(4, 'Silver Screen', 'Chittagong'),
(5, 'Dream Cinema Hall', 'Sylhet'),
(6, 'Rajmoni Cinema', 'Motijheel, Dhaka'),
(7, 'Modhumita Cinema Hall', 'Motijheel, Dhaka'),
(8, 'Sugandha Cinema Hall', 'Chittagong'),
(9, 'Balaka Cinema World', 'Mirpur, Dhaka'),
(10, 'Cineplex 71', 'Khulna');

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `ticket_id` int(11) NOT NULL,
  `show_id` int(11) DEFAULT NULL,
  `seat_id` int(11) DEFAULT NULL,
  `cust_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `ticket_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `trans_no` int(11) NOT NULL,
  `cust_id` int(11) DEFAULT NULL,
  `total_payment` int(11) DEFAULT NULL,
  `payment_type` varchar(50) DEFAULT NULL,
  `ticket_id` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`trans_no`, `cust_id`, `total_payment`, `payment_type`, `ticket_id`, `status`) VALUES
(1, 5, 0, 'cash', 3, 'success'),
(2, 5, 300, 'cash', 6, 'success'),
(3, 5, 300, 'cash', 7, 'success'),
(4, 5, 300, 'cash', 8, 'success'),
(5, 5, 300, 'cash', 9, 'success'),
(6, 5, 300, 'cash', 10, 'success'),
(7, 5, 300, 'cash', 11, 'success'),
(8, 5, 300, 'cash', 12, 'success'),
(9, 5, 300, 'cash', 13, 'success'),
(10, 9, 300, 'cash', 14, 'success'),
(11, 9, 300, 'cash', 15, 'pending'),
(12, 9, 300, 'cash', 16, 'success'),
(13, 9, 300, 'cash', 17, 'pending'),
(14, 9, 300, 'cash', 18, 'success');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Sajid Muntasir', 'sajidmuntasir09@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'customer'),
(2, 'Zunaeid Abrar', 'xyz@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'customer'),
(5, 'SAM', 'sajid@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', 'customer'),
(8, 'Admin', 'admin@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'admin'),
(9, 'Zahir Rayhan', 'zahir@gmail.com', 'e807f1fcf82d132f9bb018ca6738a19f', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actors`
--
ALTER TABLE `actors`
  ADD PRIMARY KEY (`actor_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`cust_id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`);

--
-- Indexes for table `movie_actor`
--
ALTER TABLE `movie_actor`
  ADD PRIMARY KEY (`movie_id`,`actor_id`),
  ADD KEY `actor_id` (`actor_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`seat_id`),
  ADD KEY `theatre_id` (`theatre_id`);

--
-- Indexes for table `shows`
--
ALTER TABLE `shows`
  ADD PRIMARY KEY (`show_id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `theatre_id` (`theatre_id`);

--
-- Indexes for table `theatre`
--
ALTER TABLE `theatre`
  ADD PRIMARY KEY (`theatre_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`ticket_id`),
  ADD UNIQUE KEY `show_id` (`show_id`,`seat_id`),
  ADD KEY `seat_id` (`seat_id`),
  ADD KEY `cust_id` (`cust_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`trans_no`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actors`
--
ALTER TABLE `actors`
  MODIFY `actor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `cust_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=252;

--
-- AUTO_INCREMENT for table `shows`
--
ALTER TABLE `shows`
  MODIFY `show_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `theatre`
--
ALTER TABLE `theatre`
  MODIFY `theatre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `ticket_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `trans_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `movie_actor`
--
ALTER TABLE `movie_actor`
  ADD CONSTRAINT `movie_actor_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`),
  ADD CONSTRAINT `movie_actor_ibfk_2` FOREIGN KEY (`actor_id`) REFERENCES `actors` (`actor_id`);

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`theatre_id`) REFERENCES `theatre` (`theatre_id`);

--
-- Constraints for table `shows`
--
ALTER TABLE `shows`
  ADD CONSTRAINT `shows_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`),
  ADD CONSTRAINT `shows_ibfk_2` FOREIGN KEY (`theatre_id`) REFERENCES `theatre` (`theatre_id`);

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`show_id`) REFERENCES `shows` (`show_id`),
  ADD CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`seat_id`),
  ADD CONSTRAINT `tickets_ibfk_3` FOREIGN KEY (`cust_id`) REFERENCES `customers` (`cust_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
