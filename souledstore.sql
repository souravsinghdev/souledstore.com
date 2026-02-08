-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2025 at 07:22 AM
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
-- Database: `souledstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_img` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) NOT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`, `category_img`, `category_slug`, `parent_id`) VALUES
(1, 'men', 'thumbnail.avif', 'men', NULL),
(2, 'women', 'thumbnail.avif', 'women', NULL),
(3, 'all-bottomwear', 'thumbnail.webp', 'all-bottomwear', 2),
(4, 'anime', 'thumbnail.webp', 'anime', 2),
(5, 'backpacks', 'thumbnail.webp', 'backpacks', 2),
(6, 'best-of-bottom', 'thumbnail.webp', 'best-of-bottom', 2),
(7, 'best-of-oversized-t-shirt', 'thumbnail.webp', 'best-of-oversized-t-shirt', 2),
(8, 'best-of-t-shirt', 'thumbnail.webp', 'best-of-t-shirt', 2),
(9, 'best-of-tops', 'thumbnail.webp', 'best-of-tops', 2),
(10, 'best-selling-accessories', 'thumbnail.webp', 'best-selling-accessories', 2),
(11, 'bestselling-shirt', 'thumbnail.webp', 'bestselling-shirt', 2),
(12, 'caps', 'thumbnail.webp', 'caps', 2),
(13, 'cargo', 'thumbnail.webp', 'cargo', 2),
(14, 'comic-books', 'thumbnail.webp', 'comic-books', 2),
(15, 'dc', 'thumbnail.webp', 'dc', 2),
(16, 'diy-pataches', 'thumbnail.webp', 'diy-pataches', 2),
(17, 'dresses', 'thumbnail.webp', 'dresses', 2),
(18, 'hoodies', 'thumbnail.webp', 'hoodies', 2),
(19, 'jeans', 'thumbnail.webp', 'jeans', 2),
(20, 'joggers', 'thumbnail.webp', 'joggers', 2),
(21, 'marvel', 'thumbnail.webp', 'marvel', 2),
(22, 'movie', 'thumbnail.webp', 'movie', 2),
(23, 'music-artists', 'thumbnail.webp', 'music-artists', 2),
(24, 'pants', 'thumbnail.webp', 'pants', 2),
(25, 'perfumes', 'thumbnail.webp', 'perfumes', 2),
(26, 'rugs', 'thumbnail.webp', 'rugs', 2),
(27, 'scoks', 'thumbnail.webp', 'scoks', 2),
(28, 'shorts', 'thumbnail.webp', 'shorts', 2),
(29, 'sneaker', 'thumbnail.webp', 'sneaker', 2),
(30, 't-shirt', 'thumbnail.webp', 't-shirt', 2),
(31, 'topwear', 'thumbnail.webp', 'topwear', 2),
(32, 'tvshow', 'thumbnail.webp', 'tvshow', 2),
(33, 'sneaker', 'thumbnail.avif', 'sneaker', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
