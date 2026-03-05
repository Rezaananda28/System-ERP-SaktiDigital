-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 16, 2025 at 03:16 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `erp_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `title` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `contact_no` varchar(10) NOT NULL,
  `district` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `title`, `first_name`, `middle_name`, `last_name`, `contact_no`, `district`) VALUES
(10, 'Mr', 'Rizal', 'Saputra', 'Mahendra', '8123456789', '1'),
(11, 'Mrs', 'Ayu', 'Dewi', 'Permata', '8213456789', '2'),
(12, 'Mr', 'Fajar', 'Setia', 'Budi', '8734598723', '13'),
(13, 'Mrs', 'Aulia', 'Permata', 'Sari', '8490224857', '4'),
(14, 'Mr', 'Zaki', 'Hakim', 'Kencana', '8433490234', '6'),
(15, 'Mrs', 'Dwi', 'Putri', 'Anjani', '8477291568', '19'),
(16, 'Mrs', 'Nur', 'Cahaya', 'Putri', '8392074623', '11'),
(17, 'Mrs', 'Putri', 'Dwi', 'Sanjani', '8374600123', '3'),
(18, 'Mr', 'Bagas', 'Wirawan', 'Prakoso', '8476390876', '12'),
(19, 'Mr', 'Reihan ', 'Kencana', 'Surya', '8374098123', '18');

-- --------------------------------------------------------

--
-- Table structure for table `district`
--

CREATE TABLE `district` (
  `district` varchar(50) DEFAULT NULL,
  `active` varchar(10) DEFAULT NULL,
  `id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `district`
--

INSERT INTO `district` (`district`, `active`, `id`) VALUES
('Jakarta', 'yes', 1),
('Surabaya', 'yes', 2),
('Bandung', 'yes', 3),
('Medan', 'yes', 4),
('Semarang', 'yes', 5),
('Makassar', 'yes', 6),
('Palembang', 'yes', 7),
('Tangerang', 'yes', 8),
('Depok', 'yes', 9),
('Bekasi', 'yes', 10),
('Bogor', 'yes', 11),
('Malang', 'yes', 12),
('Padang', 'yes', 13),
('Pekanbaru', 'yes', 14),
('Denpasar', 'yes', 15),
('Yogyakarta', 'yes', 16),
('Banjarmasin', 'yes', 17),
('Samarinda', 'yes', 18),
('Pontianak', 'yes', 19),
('Manado', 'yes', 20),
('Balikpapan', 'yes', 21),
('Jayapura', 'yes', 22),
('Mataram', 'yes', 23),
('Kendari', 'yes', 24),
('Ambon', 'yes', 25);

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `customer` varchar(10) NOT NULL,
  `item_count` varchar(50) NOT NULL,
  `amount` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`id`, `date`, `time`, `invoice_no`, `customer`, `item_count`, `amount`) VALUES
(1, '2021-04-01', '07:00:14', '1001', '1', '2', '7500'),
(2, '2021-04-01', '14:23:12', '1002', '2', '1', '75000'),
(3, '2021-04-02', '10:12:55', '1003', '3', '1', '117000'),
(4, '2021-04-04', '15:44:22', '1004', '1', '2', '21000'),
(5, '2021-04-06', '13:15:52', '1005', '3', '4', '15000'),
(6, '2021-04-07', '14:22:36', '1006', '4', '10', '117500'),
(7, '2021-04-07', '16:11:48', '1006', '2', '32', '24016'),
(8, '2021-04-09', '12:11:55', '1007', '2', '2', '150000');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_master`
--

CREATE TABLE `invoice_master` (
  `id` int(11) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `item_id` varchar(50) NOT NULL,
  `quantity` varchar(50) NOT NULL,
  `unit_price` varchar(50) NOT NULL,
  `amount` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `invoice_master`
--

INSERT INTO `invoice_master` (`id`, `invoice_no`, `item_id`, `quantity`, `unit_price`, `amount`) VALUES
(1, '1001', '1', '1', '5000', '5000'),
(2, '1001', '4', '1', '2500', '2500'),
(3, '1002', '2', '1', '75000', '75000'),
(4, '1003', '5', '2', '58500', '117000'),
(5, '1004', '3', '1', '18500', '18500'),
(6, '1004', '4', '1', '2500', '2500'),
(7, '1004', '1', '2', '5000', '10000'),
(8, '1004', '4', '2', '2500', '5000'),
(9, '1005', '3', '5', '18500', '92500'),
(10, '1005', '1', '5', '5000', '25000'),
(11, '1006', '6', '32', '750.50', '24016'),
(12, '1007', '2', '2', '75000', '150000');

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `id` int(11) NOT NULL,
  `item_code` varchar(20) NOT NULL,
  `item_category` varchar(20) NOT NULL,
  `item_subcategory` varchar(20) NOT NULL,
  `item_name` varchar(20) NOT NULL,
  `quantity` varchar(20) NOT NULL,
  `unit_price` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`id`, `item_code`, `item_category`, `item_subcategory`, `item_name`, `quantity`, `unit_price`) VALUES
(14, 'ITM-001', '1', '1', 'HP DeskJet Ink Advan', '12', '699000'),
(15, 'ITM-002', '2', '2', 'Dell Inspiron 3520 i', '70', '6799000'),
(16, 'ITM-003', '2', '3', 'Lenovo IdeaPad Slim ', '50', '5499000'),
(17, 'ITM-004', '3', '5', 'Samsung Galaxy Buds ', '20', '1199000'),
(18, 'ITM-005', '2', '4', 'Acer Aspire 5 A514', '60', '7299000'),
(19, 'ITM-006', '4', '1', 'HP Ink Bottle 682 Bl', '25', '110000'),
(20, 'ITM-007', '3', '2', 'Dell 65W AC Adapter', '100', '350000'),
(21, 'ITM-008', '3', '3', 'Lenovo Wireless Mous', '30', '250000'),
(22, 'ITM-009', '1', '5', 'Samsung M2070 Laser ', '40', '1999000'),
(23, 'ITM-010', '5', '4', 'Acer Cartridge C11', '150', '199000'),
(24, 'ITM-011', '2', '1', 'HP Pavilion 15-eg303', '30', '10999000'),
(25, 'ITM-012', '5', '2', 'Dell Ink Cartridge S', '120', '299000'),
(26, 'ITM-013', '4', '3', 'Lenovo Ink Bottle 65', '180', '135000'),
(27, 'ITM-014', '3', '5', 'Samsung Portable SSD', '80', '1899000'),
(28, 'ITM-015', '3', '4', 'Acer 27\" Monitor KA2', '66', '2299000'),
(29, 'ITM-016', '1', '1', 'HP Smart Tank 500 Pr', '50', '2699000'),
(30, 'ITM-017', '2', '2', 'Dell Latitude 3420 i', '40', '9299000'),
(31, 'ITM-018', '2', '3', 'Lenovo ThinkPad E14 ', '60', '11499000'),
(32, 'ITM-019', '3', '5', 'Samsung Galaxy Tab A', '100', '2899000'),
(33, 'ITM-020', '5', '4', 'Acer Ink Cartridge 2', '90', '185000'),
(34, 'ITM-021', '4', '1', 'HP GT52 Ink Bottle C', '140', '120000'),
(35, 'ITM-022', '3', '2', 'Dell Active Pen PN57', '70', '899000'),
(36, 'ITM-023', '3', '3', 'Lenovo Legion M300 G', '110', '450000'),
(37, 'ITM-024', '1', '5', 'Samsung Xpress SL-M2', '30', '1899000'),
(38, 'ITM-025', '2', '4', 'Acer Aspire 3 A314 R', '50', '6799000');

-- --------------------------------------------------------

--
-- Table structure for table `item_category`
--

CREATE TABLE `item_category` (
  `id` int(11) NOT NULL,
  `category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `item_category`
--

INSERT INTO `item_category` (`id`, `category`) VALUES
(1, 'Printers'),
(2, 'Laptops'),
(3, 'Gadgets'),
(4, 'Ink bottels'),
(5, 'Cartridges');

-- --------------------------------------------------------

--
-- Table structure for table `item_subcategory`
--

CREATE TABLE `item_subcategory` (
  `id` int(11) NOT NULL,
  `sub_category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `item_subcategory`
--

INSERT INTO `item_subcategory` (`id`, `sub_category`) VALUES
(1, 'HP'),
(2, 'Dell'),
(3, 'Lenovo'),
(4, 'Acer'),
(5, 'Samsung');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `name`, `password`) VALUES
(2, 'admin', 'Tharaka Dharmarathne ', '$2y$10$eOGUhHT/LdwSuy65IE.yROlHT8j/.WYwXb6Hqw8NZ9cfR2Hcj98s6'),
(3, 'admin123', 'admin kece', '$2y$10$DBFhbfK29txOaJwMOrAtU.z/f43EtLEenVYVfrz0lvI4IwwSyOXUC'),
(4, 'wahyusinggih@gmail.com', 'Wahyu Singgih', '$2y$10$ayWT4PHK/0mvWbADhU9BouIuDu5FVDDE4T2pCX6QGkFAFsF746Nl2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `district`
--
ALTER TABLE `district`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_master`
--
ALTER TABLE `invoice_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_category`
--
ALTER TABLE `item_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_subcategory`
--
ALTER TABLE `item_subcategory`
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
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `district`
--
ALTER TABLE `district`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `invoice_master`
--
ALTER TABLE `invoice_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `item_category`
--
ALTER TABLE `item_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `item_subcategory`
--
ALTER TABLE `item_subcategory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
