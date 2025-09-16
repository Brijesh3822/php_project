-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 09, 2024 at 04:55 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `testing`
--

-- --------------------------------------------------------

--
-- Table structure for table `review_table`
--

CREATE TABLE `review_table` (
  `review_id` int(11) NOT NULL,
  `user_name` varchar(200) NOT NULL,
  `user_rating` int(1) NOT NULL,
  `city` varchar(20) NOT NULL,
  `user_review` text NOT NULL,
  `datetime` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `review_table`
--

INSERT INTO `review_table` (`review_id`, `user_name`, `user_rating`, `city`, `user_review`, `datetime`) VALUES
(8, 'Raj Kundra', 1, '', 'Worst Product, lost my money and too high cost !!', 0),
(9, 'chandu', 2, '', 'amazing !!', 0),
(23, 'happy', 3, '', 'mk', 0),
(24, 'guddo', 4, '', 'fklfmdl', 0),
(25, 'happy', 2, '', 'dfd', 0),
(26, 'happy', 2, '', 'mk', 0),
(27, 'guddi', 3, 'Manali', 'njca', 0),
(28, 'Yagnesh', 4, 'Mumbai', 'hello', 0),
(29, 'grg', 5, 'Ladakh', 'greg', 0),
(30, 'rg', 4, 'Rajasthan', 'dfsf', 2147483647),
(31, 'Het', 4, 'Manali', 'kjknvjkn', 2147483647),
(32, 'Malay', 4, 'Sikkim', 'kfm', 2147483647),
(33, 'jthyt', 4, 'Goa', 'tyty', 6),
(34, 'regg', 4, 'Mumbai', 'grgrg', 1709743948),
(36, 'Divy', 4, 'Mumbai', 'Overall good experience!!', 1709785778),
(37, 'Nirish', 5, 'Sikkim', 'Best ever travel agency.', 1709785816),
(38, 'Shyam', 5, 'Chennai', 'Memorable and enjoyable travel experience.', 1709786261),
(39, 'Rohit', 3, 'ambaji', 'Memorable and enjoyable travel experience.', 1709786285),
(40, 'Bumrah`', 3, 'Ladakh', 'Overall positive experience.', 1709786315),
(41, 'Siraj', 5, 'Surat', 'Smooth and well-organized travel arrangements.', 1709786352),
(42, 'MIthil', 1, 'Pune', 'Poor customer service and communication.', 1709786378),
(43, 'Honey', 1, 'Sikkim', 'Subpar service, fell short of expectations', 1709786411),
(44, 'Shruti', 4, 'Manali', 'Good customer service and responsiveness, Minor areas for improvement, but generally satisfied.', 1709786452),
(45, 'Prit', 3, 'Rajasthan', 'Average customer support.', 1709786487),
(46, 'Smit', 3, 'ambaji', 'Well-planned itinerary and accommodations.\nGood customer service and responsiveness.', 1709786510),
(47, 'Mihir', 3, 'Chennai', 'Outstanding customer support and communication.\nMemorable and enjoyable travel experience.', 1709786545),
(48, 'Harshil', 5, 'Pune', 'The travel agency consistently provided outstanding customer service.\nStaff members were friendly, knowledgeable, and responsive to inquiries.', 1709786608),
(49, 'Parth', 3, 'Goa', 'Itineraries were subpar, with notable shortcomings in meeting client preferences and providing an enjoyable experience.', 1709786644),
(50, 'Smriti Patel', 3, 'Surat', 'The travel agency demonstrated exceptional expertise in creating well-organized and enjoyable itineraries.\nThey took into account client preferences and customized trips accordingly.', 1709786729),
(51, 'Virat', 4, 'Mumbai', 'Clients felt that the services provided were worth the cost.\nTransparent pricing with no hidden fees contributed to a positive perception.', 1709786776),
(52, 'Divy', 4, 'Pune', 'Communication was severely lacking, leading to confusion and frustration among clients.', 1709786817),
(53, 'Divy', 4, 'Pune', 'Communication was severely lacking, leading to confusion and frustration among clients.', 1709786824),
(54, 'Het', 2, 'Sikkim', 'The travel agency faced significant challenges in meeting schedules and delivering on promised services.', 1709786866),
(55, 'Nevil', 5, 'Surat', 'Great experience!!', 1709786983),
(56, 'Dev', 1, 'Rajasthan', 'Clients felt that the services provided did not come close to justifying the cost, leading to a strong sense of dissatisfaction.', 1709787033),
(57, 'Avinash', 1, 'Mumbai', 'Customer service was satisfactory but had noticeable areas for improvement.', 1709787065),
(58, 'Chandresh', 1, 'Surat', 'The travel agency demonstrated exceptional expertise in creating well-organized and enjoyable itineraries.\nThey took into account client preferences and customized trips accordingly.', 1709787094),
(59, 'Harsh', 4, 'Ladakh', 'Great tour!!', 1709787135),
(60, 'Pal ', 4, 'Surat', 'They went above and beyond to address any concerns or special requests. THANKS for great experience!!', 1709787172),
(61, 'Viral', 4, 'ambaji', 'Communication was good, Overall good!!', 1709787208),
(62, 'David', 2, 'Chennai', 'Not Good Stuff...', 1713420007),
(63, 'het', 4, 'Manali', 'good', 1713422880);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `review_table`
--
ALTER TABLE `review_table`
  ADD PRIMARY KEY (`review_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `review_table`
--
ALTER TABLE `review_table`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
