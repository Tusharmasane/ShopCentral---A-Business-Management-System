-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 19, 2025 at 07:36 PM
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
-- Database: `db_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `categories_id` int(11) NOT NULL,
  `categories_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categories_id`, `categories_name`) VALUES
(1, 'Category1');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_mobile` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `customer_name`, `customer_mobile`, `customer_email`, `customer_address`) VALUES
(1, 'Customer1', '8765876545', 'customer1@gmail.com', 'Gujarat');

-- --------------------------------------------------------

--
-- Table structure for table `gst`
--

CREATE TABLE `gst` (
  `gst_id` int(11) NOT NULL,
  `gst_name` varchar(255) NOT NULL,
  `gst_per` varchar(255) DEFAULT NULL,
  `gst_type` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gst`
--

INSERT INTO `gst` (`gst_id`, `gst_name`, `gst_per`, `gst_type`) VALUES
(1, 'None', 'None', 0),
(2, 'IGST @0%', '0', 1),
(3, 'GST @0%', '0', 2),
(4, 'IGST @0.25%', '0.25', 1),
(5, 'GST @0.25%', '0.25', 2),
(6, 'IGST @3%', '3', 1),
(7, 'GST @3%', '3', 2),
(8, 'IGST @5%', '5', 1),
(9, 'GST @5%', '5', 2),
(10, 'IGST @12%', '12', 1),
(11, 'GST @12%', '12', 2),
(12, 'IGST @18%', '18', 1),
(13, 'GST @18%', '18', 2),
(14, 'IGST @28%', '28', 1),
(15, 'GST @28%', '28', 2);

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `invoice_id` int(11) NOT NULL,
  `invoice_date` date NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `totalQnty` varchar(255) DEFAULT NULL,
  `subtotal` varchar(255) DEFAULT NULL,
  `SGST` varchar(255) DEFAULT NULL,
  `CGST` varchar(255) DEFAULT NULL,
  `discount_per` varchar(255) DEFAULT NULL,
  `discount_amt` varchar(255) DEFAULT NULL,
  `grand_total` varchar(255) DEFAULT NULL,
  `AmtWords` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`invoice_id`, `invoice_date`, `customer_id`, `totalQnty`, `subtotal`, `SGST`, `CGST`, `discount_per`, `discount_amt`, `grand_total`, `AmtWords`) VALUES
(1, '2025-03-19', 1, '1', '508.47', '45.77', '45.77', '', '', '600.00', 'six hundred Rupees and Zero paisa only');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `invoice_items_id` int(11) NOT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_code` varchar(255) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `product_qnty` varchar(255) DEFAULT NULL,
  `product_price` varchar(255) DEFAULT NULL,
  `product_unit` varchar(255) DEFAULT NULL,
  `product_gstPer` varchar(255) DEFAULT NULL,
  `product_gstAmt` varchar(255) DEFAULT NULL,
  `product_Amt` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`invoice_items_id`, `invoice_id`, `product_id`, `product_code`, `product_name`, `product_qnty`, `product_price`, `product_unit`, `product_gstPer`, `product_gstAmt`, `product_Amt`) VALUES
(1, 1, 1, '1', 'Product1', '1', '508.47', '', 'IGST @18%', '91.53', '600.00');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `categories_id` int(11) DEFAULT NULL,
  `product_HSN` varchar(255) DEFAULT NULL,
  `product_code` varchar(255) DEFAULT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `product_saleprice` varchar(255) DEFAULT NULL,
  `product_purchaseprice` varchar(255) DEFAULT NULL,
  `gst_id` int(11) DEFAULT NULL,
  `product_actualPrice` varchar(255) DEFAULT NULL,
  `product_gstPer` varchar(255) DEFAULT NULL,
  `product_gstAmt` varchar(255) DEFAULT NULL,
  `product_sgst` varchar(255) DEFAULT NULL,
  `product_cgst` varchar(255) DEFAULT NULL,
  `product_igst` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `categories_id`, `product_HSN`, `product_code`, `unit_id`, `product_saleprice`, `product_purchaseprice`, `gst_id`, `product_actualPrice`, `product_gstPer`, `product_gstAmt`, `product_sgst`, `product_cgst`, `product_igst`) VALUES
(1, 'Product1', 1, '1234', '1', 4, '600', '300', 12, '508.47', '18', '91.53', '45.77', '45.77', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `unit`
--

CREATE TABLE `unit` (
  `unit_id` int(11) NOT NULL,
  `unit_name` varchar(255) NOT NULL,
  `unit_short` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `unit`
--

INSERT INTO `unit` (`unit_id`, `unit_name`, `unit_short`) VALUES
(1, 'None', 'None'),
(2, 'Bags', 'Bag'),
(3, 'Bottles', 'btl'),
(4, 'Box', 'Box'),
(5, 'Bundles', 'Bdl'),
(6, 'Cans', 'Can'),
(7, 'Cartons', 'Ctn'),
(8, 'Dozens', 'Dzn'),
(9, 'Grammes', 'Gm'),
(10, 'Kilograms', 'Kg'),
(11, 'Litre', 'Ltr'),
(12, 'Meters', 'Mtr'),
(13, 'Mililitre', 'Ml'),
(14, 'Numbers', 'Nos'),
(15, 'Packs', 'Pac'),
(16, 'Pairs', 'Prs'),
(17, 'Pieces', 'Pcs'),
(18, 'Quintal', 'Qtl'),
(19, 'Rolls', 'Rol'),
(20, 'Square Feet', 'Sqf'),
(21, 'Square Meters', 'Sq,'),
(22, 'Tablets', 'Tbs');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`categories_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `gst`
--
ALTER TABLE `gst`
  ADD PRIMARY KEY (`gst_id`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`invoice_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`invoice_items_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `unit`
--
ALTER TABLE `unit`
  ADD PRIMARY KEY (`unit_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `categories_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gst`
--
ALTER TABLE `gst`
  MODIFY `gst_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `invoice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `invoice_items_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `unit`
--
ALTER TABLE `unit`
  MODIFY `unit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
