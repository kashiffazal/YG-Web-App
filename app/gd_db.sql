-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2018 at 10:25 PM
-- Server version: 10.1.9-MariaDB
-- PHP Version: 5.6.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gd_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `godown`
--

CREATE TABLE `godown` (
  `id` int(11) NOT NULL,
  `godown_name` text,
  `godown_abbr` text,
  `godown_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `godown`
--

INSERT INTO `godown` (`id`, `godown_name`, `godown_abbr`, `godown_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Madni Godown', 'MDS', 'as fsadfasdfsadf as', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `item_name` text,
  `item_abbr` text,
  `item_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `item_name`, `item_abbr`, `item_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Kabuli Chick Peas', 'KCP', 'This is demo 2222', '', '', ''),
(2, 'Chick Peas', 'CP', 'as sadf asdfasd fasdf asdf asdf asdfl;askdfjlk;asd jflkasjdfls jalkjas', '', '', ''),
(3, 'RED Whole Lentils', 'RWL', 'sdaf asdfasd fasd f', NULL, NULL, NULL),
(4, 'Ethiopian Check Peas', 'ECP', 'asdlkf jasdklfj aslkdjf las;dfsssss''sadf', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `origins`
--

CREATE TABLE `origins` (
  `id` int(11) NOT NULL,
  `origin` text,
  `origin_abbr` text,
  `origin_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `origins`
--

INSERT INTO `origins` (`id`, `origin`, `origin_abbr`, `origin_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Canada', 'CN', 'ssdfasdf asdf asd', NULL, NULL, NULL),
(2, 'India', 'IN', 'assd fasdf asdfasdf', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `packing`
--

CREATE TABLE `packing` (
  `id` int(11) NOT NULL,
  `title` text,
  `packing_abbr` text,
  `packing_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `packing`
--

INSERT INTO `packing` (`id`, `title`, `packing_abbr`, `packing_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, '25kg', '25k', 'sadf asdfas', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `party`
--

CREATE TABLE `party` (
  `id` int(11) NOT NULL,
  `party_name` text,
  `party_abbr` text,
  `party_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `party`
--

INSERT INTO `party` (`id`, `party_name`, `party_abbr`, `party_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Kashif Fazal', 'KF', 'klas dflasjf lasjfdl', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `variety`
--

CREATE TABLE `variety` (
  `id` int(11) NOT NULL,
  `title` text,
  `variety_abbr` text,
  `variety_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `variety`
--

INSERT INTO `variety` (`id`, `title`, `variety_abbr`, `variety_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, '60-62', '60/62', 'sd fasdfsadasss-------', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `weight_in`
--

CREATE TABLE `weight_in` (
  `id` int(11) NOT NULL,
  `date` text,
  `lot_number` text,
  `file_reference` text,
  `item` text,
  `origin` text,
  `variety` text,
  `packing` text,
  `quantity` text,
  `party` text,
  `purchase_price` text,
  `market_price` text,
  `tr_no` text,
  `godown_rent_per_bag` text,
  `total_bags` text,
  `godown_name` text,
  `remarks` text,
  `insert_date` text NOT NULL,
  `insert_time` text NOT NULL,
  `user_ref_id` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `weight_in`
--

INSERT INTO `weight_in` (`id`, `date`, `lot_number`, `file_reference`, `item`, `origin`, `variety`, `packing`, `quantity`, `party`, `purchase_price`, `market_price`, `tr_no`, `godown_rent_per_bag`, `total_bags`, `godown_name`, `remarks`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(13, '04-07-2018', '321654', 'Kashif', 'CP', 'India', 'asdfas', 'asdfasd', 'fasdfasd', 'asdfas', 'dfasdf', 'fasdf', 'fasdfasd', 'fasdf', 'asdfas', 'asdfasdf', 'asdfasd', '', '', ''),
(14, '04-07-2018', '321654', 'FAizan Fazal', 'CP', 'India', 'asdfas', 'asdfasd', 'fasdfasd', 'asdfas', 'dfasdf', 'fasdf', 'fasdfasd', 'fasdf', 'asdfas', 'asdfasdf', 'asdfasd', '', '', ''),
(15, '04-07-2018', '654987', 'Danish Fazal', 'CP', 'India', 'asdfas', 'asdfasd', 'fasdfasd', 'asdfas', 'dfasdf', 'fasdf', 'fasdfasd', 'fasdf', 'asdfas', 'asdfasdf', 'asdfasd', '', '', ''),
(16, '04-07-2018', 'adsfasd', 'asdfasdf', 'CP', 'India', 'asdfas', 'asdfasd', 'fasdfasd', 'asdfas', 'dfasdf', 'fasdf', 'fasdfasd', 'fasdf', 'asdfas', 'asdfasdf', 'asdfasd', '', '', ''),
(17, '04-07-2018', 'adsfasd', 'asdfasdf', 'CP', 'India', 'asdfas', 'asdfasd', 'fasdfasd', 'asdfas', 'dfasdf', 'fasdf', 'fasdfasd', 'fasdf', 'asdfas', 'asdfasdf', 'asdfasd', '', '', ''),
(18, '04-07-2018', '98798', 'Siddiq', 'CP', 'India', 'asdfas', 'asdfasd', 'fasdfasd', 'asdfas', 'dfasdf', 'fasdf', 'fasdfasd', 'fasdf', 'asdfas', 'asdfasdf', 'asdfasd', '', '', ''),
(19, '31-07-2018', 'asdfasd', 'asdfsdf', 'KCP', 'India', 'asdfa', 'fasdf', 'sadf', 'asdfas', 'fasdf', 'asdfasd', 'asdf', 'asdfas', 'dfasdf', 'asdfasdfas', 'dfasdf', '', '', ''),
(20, '31-07-2018', 'asdfasd', 'asdfsdf', 'KCP', 'India', 'asdfa', 'fasdf', 'sadf', 'asdfas', 'fasdf', 'asdfasd', 'asdf', 'asdfas', 'dfasdf', 'asdfasdfas', 'dfasdf', '', '', ''),
(21, '31-07-2018', 'asdfasd', 'asdfsdf', 'KCP', 'India', 'asdfa', 'fasdf', 'sadf', 'asdfas', 'fasdf', 'asdfasd', 'asdf', 'asdfas', 'dfasdf', 'asdfasdfas', 'dfasdf', '', '', ''),
(22, '18-07-2018', 'sadfasd', 'asdfas', 'CP', 'Russia', 'asdfas', 'sadfas', 'asdfas', 'asdfas', 'dfsadf', 'asdf', 'dfasdf', 'asdfas', 'dfasdf', 'asdfasdf', 'asdfasdf', '', '', ''),
(23, '31-07-2018', 'asdfas', 'dfasdf', 'KCP', 'India', 'asdfasd', 'dfasdf', 'asdfas', 'asfasf', 'dfasdf', 'asdf', 'asdf', 'asdf', 'asdfas', 'asdfasdf', 'asdf', '', '', ''),
(24, '10-07-2018', 'dsafasd', 'fasdfas', 'CP', 'Russia', 'asdfasdf', 'dfasdf', 'asdfas', 'asdfasdf', 'asdf', 'asdfasdf', 'sadf', 'asdfasd', 'fasdf', 'adsfasdf', 'sadfasdf', '', '', ''),
(25, '17-07-2018', '32478899', 'saf32345', 'CP', 'Russia', 'asdfas', 'dfasdfasd', 'fasdf', 'asdf', 'dfasdf', 'dfasdf', 'asdfas', 'sadfasdf', 'asdfasdf', 'sdfasdf', 'asdf asd fasdf', '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `godown`
--
ALTER TABLE `godown`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `origins`
--
ALTER TABLE `origins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `packing`
--
ALTER TABLE `packing`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `party`
--
ALTER TABLE `party`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `variety`
--
ALTER TABLE `variety`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `weight_in`
--
ALTER TABLE `weight_in`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `godown`
--
ALTER TABLE `godown`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `origins`
--
ALTER TABLE `origins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `packing`
--
ALTER TABLE `packing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `party`
--
ALTER TABLE `party`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `variety`
--
ALTER TABLE `variety`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `weight_in`
--
ALTER TABLE `weight_in`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
