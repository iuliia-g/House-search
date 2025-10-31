-- phpMyAdmin SQL Dump
-- version 5.2.1deb1+deb12u1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 28, 2025 at 11:30 AM
-- Server version: 10.11.14-MariaDB-0+deb12u2
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `215576`
--

-- --------------------------------------------------------

--
-- Table structure for table `talot`
--

CREATE TABLE `talot` (
  `talon_id` int(11) NOT NULL,
  `katu` varchar(150) NOT NULL,
  `makuuhuoneet` int(11) NOT NULL,
  `kylpyhuoneet` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `talot`
--

INSERT INTO `talot` (`talon_id`, `katu`, `makuuhuoneet`, `kylpyhuoneet`) VALUES
(1, 'Koivutie 1', 3, 2),
(2, 'Mäntypolku 5', 2, 1),
(3, 'Lehtikuja 3', 4, 3),
(4, 'Haavikkotie 7', 5, 2),
(5, 'Katajatie 9', 3, 1),
(6, 'Kuusikatu 2', 2, 1),
(7, 'Pihlajatie 6', 4, 2),
(8, 'Tammikuja 8', 3, 2),
(9, 'Vaahteratie 10', 5, 3),
(10, 'Raitatie 4', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `talot`
--
ALTER TABLE `talot`
  ADD PRIMARY KEY (`talon_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `talot`
--
ALTER TABLE `talot`
  MODIFY `talon_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
