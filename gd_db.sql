-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 28, 2019 at 01:49 AM
-- Server version: 10.1.36-MariaDB
-- PHP Version: 7.2.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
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
-- Table structure for table `adjustment`
--

CREATE TABLE `adjustment` (
  `id` int(11) NOT NULL,
  `lot_number` text,
  `godown_ref_id` text,
  `variety_ref_id` text NOT NULL,
  `increment` text,
  `decrement` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `adjustment`
--

INSERT INTO `adjustment` (`id`, `lot_number`, `godown_ref_id`, `variety_ref_id`, `increment`, `decrement`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(27, '103', '1', '4', '500', '', '2018-12-05', '03:39:54 PM', NULL),
(28, '102', '2', '3', '150', '', '2018-12-05', '03:40:02 PM', NULL),
(29, '102', '2', '3', '', '1500', '2018-12-05', '03:40:15 PM', NULL),
(30, '103', '1', '4', '', '258', '2018-12-05', '03:40:26 PM', NULL),
(31, 'KY434', '2', '9', '', '40', '2019-02-25', '07:58:55 PM', NULL),
(32, 'LT476', '1', '9', '100', '', '2019-02-25', '07:59:10 PM', NULL),
(33, 'LT476', '1', '9', '100', '', '2019-02-25', '08:08:07 PM', NULL),
(34, 'LT476', '1', '9', '100', '', '2019-02-25', '08:08:25 PM', NULL),
(35, '3434345', '2', '9', '500', '', '2019-02-28', '04:54:44 AM', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `broker`
--

CREATE TABLE `broker` (
  `id` int(11) NOT NULL,
  `broker_name` text,
  `broker_abbr` text,
  `broker_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `broker`
--

INSERT INTO `broker` (`id`, `broker_name`, `broker_abbr`, `broker_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Mohsin Cubix', 'MC', NULL, NULL, NULL, NULL),
(2, 'Rafay Cubix', 'RC', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `buyer`
--

CREATE TABLE `buyer` (
  `id` int(11) NOT NULL,
  `buyer_name` text,
  `buyer_abbr` text,
  `buyer_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `buyer`
--

INSERT INTO `buyer` (`id`, `buyer_name`, `buyer_abbr`, `buyer_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Siddiq Khalid-byer', 'SK', '', '', '', ''),
(2, 'Shahzad Sattar-byer', 'SS', '', '', '', ''),
(3, 'Mohson Buyer-byer', 'MB', 'This is demo data', '', '', ''),
(4, 'Self', 'SL', 'Purchase by own', NULL, NULL, NULL),
(5, 'Yaseen Buyer', 'YB', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `date` text,
  `amount` text,
  `exp_ref_id` text,
  `other_particular` text NOT NULL,
  `description` text NOT NULL,
  `lot_number` text,
  `godown_ref_id` text NOT NULL,
  `po_ref_id` text NOT NULL,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `date`, `amount`, `exp_ref_id`, `other_particular`, `description`, `lot_number`, `godown_ref_id`, `po_ref_id`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(47, '02-11-2018', '2500', '1', '', 'this is demo', '102', '2', '', NULL, NULL, NULL),
(48, '19-11-2018', '200', '3', '', '', '102', '2', '', NULL, NULL, NULL),
(49, '26-11-2018', '4500', '6', '', '', '102', '2', '', NULL, NULL, NULL),
(50, '04-11-2018', '587', '8', '', 'asdf', '102', '2', '', NULL, NULL, NULL),
(51, '06-11-2018', '3600', '11', '', '', '102', '2', '', NULL, NULL, NULL),
(52, '05-09-2017', '1200', '', 'Other demo expense', '', '102', '2', '', NULL, NULL, NULL),
(53, '21-11-2018', '2500', '2', '', 'this is demo desc', '103', '1', '', NULL, NULL, NULL),
(54, '21-11-2018', '3000', '4', '', '', '103', '1', '', NULL, NULL, NULL),
(55, '11-11-2018', '5600', '10', '', '', '103', '1', '', NULL, NULL, NULL),
(56, '22-11-2017', '1500', '4', '', '', NULL, '', '14', NULL, NULL, NULL),
(57, '04-08-2016', '698', '6', '', '', NULL, '', '14', NULL, NULL, NULL),
(58, '18-11-2016', '159', '8', '', '', NULL, '', '14', NULL, NULL, NULL),
(59, '25-07-2016', '4500', '9', '', '', NULL, '', '14', NULL, NULL, NULL),
(60, '14-11-2018', '1798', '1', '', '', NULL, '', '15', NULL, NULL, NULL),
(61, '27-11-2018', '2654', '4', '', '', NULL, '', '15', NULL, NULL, NULL),
(62, '07-02-2019', '1500', '1', '', 'this is demo', 'LT476', '1', '', NULL, NULL, NULL),
(63, '', '', '2', '', '', 'LT476', '1', '', NULL, NULL, NULL),
(64, '11-12-2018', '234', '3', '', 'This is another demo entry show you morery and if you are interested then i can ', 'LT476', '1', '', NULL, NULL, NULL),
(65, '', '', '4', '', '', 'LT476', '1', '', NULL, NULL, NULL),
(66, '', '', '5', '', '', 'LT476', '1', '', NULL, NULL, NULL),
(67, '05-02-2019', '4878', '6', '', '', 'LT476', '1', '', NULL, NULL, NULL),
(68, '', '', '7', '', '', 'LT476', '1', '', NULL, NULL, NULL),
(69, '', '', '8', '', '', 'LT476', '1', '', NULL, NULL, NULL),
(70, '', '', '9', '', '', 'LT476', '1', '', NULL, NULL, NULL),
(71, '06-02-2019', '445', '10', '', 'sd fasdf', 'LT476', '1', '', NULL, NULL, NULL),
(72, '', '', '11', '', '', 'LT476', '1', '', NULL, NULL, NULL),
(73, '07-02-2019', '45552', '1', '', 'po details asdfasdf', NULL, '', '40', NULL, NULL, NULL),
(74, '', '', '2', '', '', NULL, '', '40', NULL, NULL, NULL),
(75, '', '', '3', '', '', NULL, '', '40', NULL, NULL, NULL),
(76, '', '', '4', '', '', NULL, '', '40', NULL, NULL, NULL),
(77, '', '', '5', '', '', NULL, '', '40', NULL, NULL, NULL),
(78, '', '', '6', '', '', NULL, '', '40', NULL, NULL, NULL),
(79, '', '', '7', '', '', NULL, '', '40', NULL, NULL, NULL),
(80, '', '', '8', '', '', NULL, '', '40', NULL, NULL, NULL),
(81, '', '', '9', '', '', NULL, '', '40', NULL, NULL, NULL),
(82, '', '', '10', '', '', NULL, '', '40', NULL, NULL, NULL),
(83, '08-02-2019', '444', '11', '', 'sfasdf', NULL, '', '40', NULL, NULL, NULL),
(84, '07-02-2019', '4577', '1', '', 'dfasdf', '3434345', '2', '', NULL, NULL, NULL),
(85, '', '', '2', '', '', '3434345', '2', '', NULL, NULL, NULL),
(86, '', '', '3', '', '', '3434345', '2', '', NULL, NULL, NULL),
(87, '', '', '4', '', '', '3434345', '2', '', NULL, NULL, NULL),
(88, '', '', '5', '', '', '3434345', '2', '', NULL, NULL, NULL),
(89, '', '', '6', '', '', '3434345', '2', '', NULL, NULL, NULL),
(90, '02-02-2019', '45', '7', '', '', '3434345', '2', '', NULL, NULL, NULL),
(91, '', '', '8', '', '', '3434345', '2', '', NULL, NULL, NULL),
(92, '', '', '9', '', '', '3434345', '2', '', NULL, NULL, NULL),
(93, '', '', '10', '', '', '3434345', '2', '', NULL, NULL, NULL),
(94, '14-02-2019', '89', '11', '', 'fsdfasdf', '3434345', '2', '', NULL, NULL, NULL),
(95, '', '', '12', '', '', '3434345', '2', '', NULL, NULL, NULL),
(96, '09-02-2019', '441', '1', '', 'dsf', 'jg58', '2', '', NULL, NULL, NULL),
(97, '', '', '2', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(98, '', '', '3', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(99, '', '', '4', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(100, '', '', '5', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(101, '', '', '6', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(102, '', '', '7', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(103, '', '', '8', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(104, '', '', '9', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(105, '', '', '10', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(106, '', '', '11', '', '', 'jg58', '2', '', NULL, NULL, NULL),
(107, '13-02-2019', '1500', '12', '', '', 'jg58', '2', '', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `expenses_list`
--

CREATE TABLE `expenses_list` (
  `id` int(11) NOT NULL,
  `title` text,
  `exp_abbr` text,
  `exp_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expenses_list`
--

INSERT INTO `expenses_list` (`id`, `title`, `exp_abbr`, `exp_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Unlaoding', 'UNL', '', '', '', ''),
(2, 'Quli', 'QL', '', '', '', ''),
(3, 'PP Bags', 'PPB', NULL, NULL, NULL, NULL),
(4, 'Packing', 'PACK', '', NULL, NULL, NULL),
(5, 'Fumigation', 'FUM', NULL, NULL, NULL, NULL),
(6, 'Lot Shifting', 'LSH', NULL, NULL, NULL, NULL),
(7, 'Cleaning', 'CL', NULL, NULL, NULL, NULL),
(8, 'Poolish', 'POL', NULL, NULL, NULL, NULL),
(9, 'Godown Rent', 'GDR', NULL, NULL, NULL, NULL),
(10, 'Transportation', 'TRANS', NULL, NULL, NULL, NULL),
(11, 'Car rent', 'CR', '', '', '', ''),
(12, 'Rent', 'rn', NULL, '27-02-2019', '10:51:17pm', NULL);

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
(1, 'Madni Godown', 'MDS', 'as fsadfasdfsadf as', '', '', ''),
(2, 'Landi Godown', 'LG', 'asdfasdf', NULL, NULL, NULL);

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
(4, 'Ethiopian Check Peas', 'ECP', 'asdlkf jasdklfj aslkdjf las;dfsssss\'sadf', '', '', ''),
(5, 'Lentils', 'LTS', '', '', '', ''),
(8, 'Desi Check Peas', 'DCP', '', '07-12-2018', '04:00:48pm', ''),
(9, 'KC Lentils', 'KCL', 'this is demo', '28-02-2019', '12:33:16am', '');

-- --------------------------------------------------------

--
-- Table structure for table `loader`
--

CREATE TABLE `loader` (
  `id` int(11) NOT NULL,
  `loader_name` text,
  `loader_abbr` text,
  `loader_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `loader`
--

INSERT INTO `loader` (`id`, `loader_name`, `loader_abbr`, `loader_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Saleem Molana', 'SM', NULL, NULL, NULL, NULL),
(2, 'Abbas Idrees', 'AI', NULL, NULL, NULL, NULL);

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
(2, 'India', 'IN', 'assd fasdf asdfasdf', '', '', ''),
(3, 'Russia', 'RUS', '', NULL, NULL, NULL),
(4, 'Australia', 'Aust', '-', '07-12-2018', '04:01:43pm', '');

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
(1, '25', '25k', 'sadf asdfas', '', '', ''),
(2, '50', '50k', 'asdfasdfasdfsdf', '', '', ''),
(3, '100', '100k', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order`
--

CREATE TABLE `purchase_order` (
  `id` int(11) NOT NULL,
  `broker_ref_id` text,
  `buyer_ref_id` text,
  `deliveryFrom_ref_id` text,
  `delivety_qty` text,
  `file_reference` text,
  `item_ref_id` text,
  `market_price` text,
  `origin_ref_id` text,
  `packing_ref_id` text,
  `po_date` text,
  `po_number` text,
  `purchase_price` text,
  `quantity` text,
  `remarks` text,
  `seller_ref_id` text,
  `termDate` text,
  `termDays` text,
  `status` text NOT NULL,
  `variety_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `purchase_order`
--

INSERT INTO `purchase_order` (`id`, `broker_ref_id`, `buyer_ref_id`, `deliveryFrom_ref_id`, `delivety_qty`, `file_reference`, `item_ref_id`, `market_price`, `origin_ref_id`, `packing_ref_id`, `po_date`, `po_number`, `purchase_price`, `quantity`, `remarks`, `seller_ref_id`, `termDate`, `termDays`, `status`, `variety_ref_id`) VALUES
(38, '2', '2', '', '', 'Cont # PKT4545', '1', '13', '4', '3', '14-02-2019', '1', '12', '1500', NULL, '1', '25-02-2019', '4', 'received', '5'),
(39, '2', '5', '1,2,3', '200,600,400', 'Cont # YURT5445', '5', '57', '3', '1', '06-02-2019', '2', '56', '1200', NULL, '1', '09-02-2019', '6', 'received', '9'),
(40, '2', '3', '', '', 'Cont # RT6487', '5', '65', '3', '2', '12-02-2019', '3', '45', '3000', NULL, '1', '15-02-2019', '6', 'pending', '9'),
(41, '2', '3', '1,5,2', '200,500,300', 'Cont # TR6547', '5', '44', '3', '3', '12-02-2019', '4', '45', '1000', NULL, '1', '27-02-2019', '3', 'pending', '9'),
(42, '2', '2', '', '', 'Cont # 4587', '4', '66', '3', '3', '09-02-2019', '5', '45', '200', NULL, '1', '18-02-2019', '5', 'received', '7');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_receive`
--

CREATE TABLE `purchase_order_receive` (
  `id` int(11) NOT NULL,
  `po_ref_id` text,
  `po_receive_date` text,
  `truck_number` text,
  `number_of_bags` text,
  `deliveryFrom_ref_id` text,
  `weight` text,
  `deliveryTo_ref_id` text,
  `packing_ref_id` text,
  `lot_number` text,
  `lot_status` text NOT NULL,
  `godown_ref_id` text,
  `loader_ref_id` text,
  `transporter_ref_id` text,
  `so_ref_id` text,
  `sor_ref_id` text NOT NULL,
  `remarks` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `purchase_order_receive`
--

INSERT INTO `purchase_order_receive` (`id`, `po_ref_id`, `po_receive_date`, `truck_number`, `number_of_bags`, `deliveryFrom_ref_id`, `weight`, `deliveryTo_ref_id`, `packing_ref_id`, `lot_number`, `lot_status`, `godown_ref_id`, `loader_ref_id`, `transporter_ref_id`, `so_ref_id`, `sor_ref_id`, `remarks`) VALUES
(3, '38', '08-02-2019', 'TR34', '45', NULL, '1500', NULL, '2', 'LT457', '', '2', '1', '2', NULL, '', NULL),
(4, '39', '07-02-2019', 'TR-45', '45', '2', '600', NULL, '2', 'LT476', '', '1', '2', '1', NULL, '', NULL),
(5, '39', '07-02-2019', '444', '34', '3', '400', NULL, '1', 'KY434', '', '2', '2', '2', NULL, '', NULL),
(6, '39', '07-02-2019', '3434', '34', '1', '200', NULL, '2', '3434345', '', '2', '1', '2', NULL, '', NULL),
(7, '40', '25-02-2019', 'iv76', '67', NULL, '2000', NULL, NULL, '', '', NULL, '1', '2', '7', '3', NULL),
(8, '41', '15-02-2019', 'tr68', '67', '5', '500', NULL, NULL, NULL, '', NULL, '1', '2', '9', '6', NULL),
(9, '42', '14-02-2019', 'tr68', '57', NULL, '200', NULL, '2', 'jg58', '', '2', '1', '2', NULL, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sale_order`
--

CREATE TABLE `sale_order` (
  `id` int(11) NOT NULL,
  `so_date` text,
  `so_number` text,
  `po_ref_id` text,
  `lot_por_ref_id` text,
  `lot_number` text NOT NULL,
  `file_reference` text NOT NULL,
  `godown_ref_id` text NOT NULL,
  `variety_ref_id` text NOT NULL,
  `buyer_ref_id` text,
  `broker_ref_id` text,
  `delivery_3rd_ref_id` text NOT NULL,
  `packing_ref_id` text,
  `quantity` text,
  `selling_price` text,
  `termDate` text,
  `termDays` text,
  `remarks` text,
  `deliveryFrom_ref_id` text,
  `delivety_qty` text,
  `deliveryFrom_ref_id_po` text NOT NULL,
  `status` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sale_order`
--

INSERT INTO `sale_order` (`id`, `so_date`, `so_number`, `po_ref_id`, `lot_por_ref_id`, `lot_number`, `file_reference`, `godown_ref_id`, `variety_ref_id`, `buyer_ref_id`, `broker_ref_id`, `delivery_3rd_ref_id`, `packing_ref_id`, `quantity`, `selling_price`, `termDate`, `termDays`, `remarks`, `deliveryFrom_ref_id`, `delivety_qty`, `deliveryFrom_ref_id_po`, `status`) VALUES
(6, '12-02-2019', '1', '', '4', 'LT476', 'Cont # YURT5445', '1', '9', '2', '2', '2', '1', '200', '23', '11-02-2019', '3', NULL, '', '', '', 'received'),
(7, '12-02-2019', '2', '40', '', '', '', '', '', '2', '1', '5', '2', '2000', '12', NULL, '13', NULL, '', '', '', 'received'),
(8, '21-02-2019', '3', '', '6', '3434345', 'Cont # PKT4545', '2', '9', '2', '1', '5', '3', '200', '34', '19-02-2019', '3', NULL, '2,3,5', '100,25,75', '', 'received'),
(9, '06-02-2019', '4', '41', '', '', '', '', '', '1', '1', '5', '3', ' 500', '12', '26-02-2019', '4', '', '', '', '5 ', 'received');

-- --------------------------------------------------------

--
-- Table structure for table `sale_order_receive`
--

CREATE TABLE `sale_order_receive` (
  `id` int(11) NOT NULL,
  `weight` text,
  `so_ref_id` text NOT NULL,
  `so_delivery_date` text,
  `truck_number` text,
  `number_of_bags` text,
  `transporter_ref_id` text,
  `loader_ref_id` text,
  `remarks` text,
  `po_ref_id` text,
  `deliveryFrom_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sale_order_receive`
--

INSERT INTO `sale_order_receive` (`id`, `weight`, `so_ref_id`, `so_delivery_date`, `truck_number`, `number_of_bags`, `transporter_ref_id`, `loader_ref_id`, `remarks`, `po_ref_id`, `deliveryFrom_ref_id`) VALUES
(1, '200', '6', '15-02-2019', 'tr646', '46', '2', '1', NULL, NULL, NULL),
(2, '25', '8', '15-02-2019', 'tr857', '86', '2', '1', NULL, NULL, '3'),
(3, '2000', '7', '25-02-2019', 'iv76', '67', '2', '1', '', '40', ''),
(4, '75', '8', '21-02-2019', 'tr75', '78', '2', '1', NULL, NULL, '5'),
(5, '100', '8', '15-02-2019', 'tr78', '67', '2', '1', NULL, NULL, '2'),
(6, '500', '9', '15-02-2019', 'tr68', '67', '2', '1', '', '41', '5');

-- --------------------------------------------------------

--
-- Table structure for table `seller`
--

CREATE TABLE `seller` (
  `id` int(11) NOT NULL,
  `seller_name` text,
  `seller_abbr` text,
  `seller_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `seller`
--

INSERT INTO `seller` (`id`, `seller_name`, `seller_abbr`, `seller_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Kashif Fazal', 'KF', 'asdf sadf ,masndf,asn', NULL, NULL, NULL),
(2, 'Danish Fazal', 'DF', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `transporter`
--

CREATE TABLE `transporter` (
  `id` int(11) NOT NULL,
  `transporter_name` text,
  `transporter_abbr` text,
  `transporter_desc` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transporter`
--

INSERT INTO `transporter` (`id`, `transporter_name`, `transporter_abbr`, `transporter_desc`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, 'Yasir tr', 'YT', NULL, NULL, NULL, NULL),
(2, 'Junaid Tr', 'JT', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `username` text,
  `password` text,
  `role` text,
  `role_title` text NOT NULL,
  `status` text,
  `type` text NOT NULL,
  `deviceToken` text NOT NULL,
  `createDate` text,
  `createTime` text,
  `createdBy` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `role`, `role_title`, `status`, `type`, `deviceToken`, `createDate`, `createTime`, `createdBy`) VALUES
(1, 'Kashif Fazal', 'kashiffazal', '123456', 'admin', 'Developer', 'active', 'app', '', '19-11-2018', '7:19:45 pm', 'ksahif fazal'),
(2, 'Kashif Fazal', 'kashiffazal99@gmail.com', '123456a', 'admin', 'Developer', 'active', 'mobile', 'ExponentPushToken[43JvnLM6_juNUOPkIRXi5j]', '02-02-2019', '5:02:45 PM', '1'),
(5, 'Danish Fazal', 'danishfazal99@gmail.com', '123456w', 'warehouse', 'Developer', 'active', 'mobile', 'ExponentPushToken[43JvnLM6_juNUOPkIRXi5j]', '02-02-2019', '5:02:45 PM', '1');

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
  `item_ref_id` text NOT NULL,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `variety`
--

INSERT INTO `variety` (`id`, `title`, `variety_abbr`, `variety_desc`, `insert_date`, `insert_time`, `item_ref_id`, `user_ref_id`) VALUES
(1, '60-62', '60/62', 'sd fasdfsadasss-------', '', '', '1', ''),
(2, '70-75', '70/75', 'asdf asdf', '', '', '1', ''),
(3, 'Yellow', 'YL', '', '13-10-2018', '05:57:55pm', '3', ''),
(4, '20-30', '20/30', '', '04-11-2018', '06:09:40pm', '2', ''),
(5, '80-90', '80/90', '', '06-12-2018', '11:42:08am', '1', ''),
(6, '-', '-', NULL, '06-12-2018', '11:42:35am', '4', NULL),
(7, 'Black', 'black', '', '06-12-2018', '11:42:46am', '4', ''),
(8, 'A', 'a', NULL, '07-12-2018', '05:25:51pm', '8', NULL),
(9, 'white', 'wt', NULL, '23-02-2019', '03:08:06pm', '5', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `weight_out`
--

CREATE TABLE `weight_out` (
  `id` int(11) NOT NULL,
  `lot_ref_id` text,
  `date` text,
  `so_ref_number` text,
  `truck_no` text,
  `loader_name` text,
  `party_ref_id` text,
  `packing_ref_id` text,
  `bags` text,
  `quantity` text,
  `remarks_out` text,
  `insert_date` text,
  `insert_time` text,
  `user_ref_id` text
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `weight_out`
--

INSERT INTO `weight_out` (`id`, `lot_ref_id`, `date`, `so_ref_number`, `truck_no`, `loader_name`, `party_ref_id`, `packing_ref_id`, `bags`, `quantity`, `remarks_out`, `insert_date`, `insert_time`, `user_ref_id`) VALUES
(1, '28', '28-08-2018', 'SO-776', '6876', 'Khalid', '1', '1', '40', '1000', 'hgjhjg', NULL, NULL, NULL),
(2, '28', '15-08-2018', 'SO-3344', '2345', 'Khalid', '1', '3', '50', '5000', 'dfasfd', NULL, NULL, NULL),
(4, '28', '16-08-2018', 'SO-345', '3456', 'Khalid', '2', '3', '10', '1000', NULL, NULL, NULL, NULL),
(5, '28', '15-08-2018', 'SO-45', '2345,2345234,345,234', 'Khalid', '2', '1', '40', '1000', NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adjustment`
--
ALTER TABLE `adjustment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `broker`
--
ALTER TABLE `broker`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buyer`
--
ALTER TABLE `buyer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses_list`
--
ALTER TABLE `expenses_list`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `loader`
--
ALTER TABLE `loader`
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
-- Indexes for table `purchase_order`
--
ALTER TABLE `purchase_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_order_receive`
--
ALTER TABLE `purchase_order_receive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_order`
--
ALTER TABLE `sale_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sale_order_receive`
--
ALTER TABLE `sale_order_receive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seller`
--
ALTER TABLE `seller`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transporter`
--
ALTER TABLE `transporter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `variety`
--
ALTER TABLE `variety`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `weight_out`
--
ALTER TABLE `weight_out`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adjustment`
--
ALTER TABLE `adjustment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `broker`
--
ALTER TABLE `broker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `buyer`
--
ALTER TABLE `buyer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `expenses_list`
--
ALTER TABLE `expenses_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `godown`
--
ALTER TABLE `godown`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `loader`
--
ALTER TABLE `loader`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `origins`
--
ALTER TABLE `origins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `packing`
--
ALTER TABLE `packing`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `purchase_order`
--
ALTER TABLE `purchase_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `purchase_order_receive`
--
ALTER TABLE `purchase_order_receive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sale_order`
--
ALTER TABLE `sale_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sale_order_receive`
--
ALTER TABLE `sale_order_receive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `seller`
--
ALTER TABLE `seller`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transporter`
--
ALTER TABLE `transporter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `variety`
--
ALTER TABLE `variety`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `weight_out`
--
ALTER TABLE `weight_out`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
