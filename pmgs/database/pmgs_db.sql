-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 17, 2024 at 08:55 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pmgs_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_list`
--

CREATE TABLE `cart_list` (
  `id` int(30) NOT NULL,
  `client_id` int(30) NOT NULL,
  `product_id` int(30) NOT NULL,
  `quantity` float NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `category_list`
--

CREATE TABLE `category_list` (
  `id` int(30) NOT NULL,
  `vendor_id` int(30) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category_list`
--

INSERT INTO `category_list` (`id`, `vendor_id`, `name`, `description`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(6, 1, 'BLUE FALCON', 'BLUE FALCON', 1, 0, '2022-02-09 11:09:36', '2024-03-16 10:13:56');

-- --------------------------------------------------------

--
-- Table structure for table `client_list`
--

CREATE TABLE `client_list` (
  `id` int(30) NOT NULL,
  `code` varchar(100) NOT NULL,
  `firstname` text NOT NULL,
  `middlename` text DEFAULT NULL,
  `lastname` text NOT NULL,
  `gender` text NOT NULL,
  `contact` text NOT NULL,
  `address` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `client_list`
--

INSERT INTO `client_list` (`id`, `code`, `firstname`, `middlename`, `lastname`, `gender`, `contact`, `address`, `email`, `password`, `avatar`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(3, '202403-00001', 'Jhim', 'De Vera', 'Santos', 'Male', '09091137503', '#07 QUEZON BLVD. SAN CARLOS CITY PANGASINAN', 'jhimsantos@gmail.com', 'a8f5f167f44f4964e6c998dee827110c', 'uploads/clients/3.png?v=1710702550', 1, 0, '2024-03-11 21:44:49', '2024-03-18 03:09:10');

-- --------------------------------------------------------

--
-- Table structure for table `dam`
--

CREATE TABLE `dam` (
  `d_id` int(30) NOT NULL,
  `d_code` text NOT NULL,
  `d_name` text NOT NULL,
  `d_bloodline` varchar(100) NOT NULL,
  `d_datereg` date NOT NULL,
  `d_description` text NOT NULL,
  `d_age` int(10) NOT NULL,
  `d_cage` varchar(100) NOT NULL,
  `d_father_his` varchar(100) NOT NULL,
  `d_owner` varchar(100) NOT NULL,
  `d_bloodline_his` varchar(100) NOT NULL,
  `image_path` varchar(50) NOT NULL,
  `image_path2` varchar(50) NOT NULL,
  `image_path3` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dam`
--

INSERT INTO `dam` (`d_id`, `d_code`, `d_name`, `d_bloodline`, `d_datereg`, `d_description`, `d_age`, `d_cage`, `d_father_his`, `d_owner`, `d_bloodline_his`, `image_path`, `image_path2`, `image_path3`) VALUES
(1, 'PHA23 593-39334', 'BLUE NIGHT', 'BLUE BAR', '2024-03-14', '&lt;p style=&quot;line-height: 1;&quot;&gt;Father:&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;4x Wacko Freddy&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Wacko Freddy father of Porsche 911&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;&lt;br&gt;&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Mother:&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Half sister Winx Porsche 911 line&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;&quot;Winx&quot; afrikaPro winner 10/10 race&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;complete clocking up to 600km final race&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 10 601km 1161m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 9 239km 1333m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 8 480km 1233m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 7 280km 1104m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 6 430km 1530m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 5 383km 1088m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 4 330km 1190m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 3 280km 1157m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 2 183km 1324m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 1 234km 994m/m&lt;/p&gt;', 3, '20', 'RACE KING', 'ALVIN D. CASTRO', 'BLUE BAR', 'uploads/products/1dam.png?v=1710424021', 'uploads/products/1_img2dam.png?v=1710424022', 'uploads/products/1_img3dam.png?v=1710424022');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_id` int(30) NOT NULL,
  `product_id` int(30) NOT NULL,
  `quantity` double NOT NULL DEFAULT 0,
  `price` double NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`, `date_created`) VALUES
(7, 9, 1, 2500, '2024-03-16 10:53:25'),
(8, 9, 1, 2500, '2024-03-18 01:51:44');

-- --------------------------------------------------------

--
-- Table structure for table `order_list`
--

CREATE TABLE `order_list` (
  `id` int(30) NOT NULL,
  `code` varchar(100) NOT NULL,
  `client_id` int(30) NOT NULL,
  `vendor_id` int(30) NOT NULL,
  `total_amount` double NOT NULL DEFAULT 0,
  `delivery_address` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_list`
--

INSERT INTO `order_list` (`id`, `code`, `client_id`, `vendor_id`, `total_amount`, `delivery_address`, `status`, `date_created`, `date_updated`) VALUES
(7, '202403-00001', 3, 1, 2500, '#07 PNR SITE SAN CARLOS CITY PANGASINAN', 0, '2024-03-16 10:53:25', '2024-03-16 10:53:25'),
(8, '202403-00002', 3, 1, 2500, '#07 PNR SITE SAN CARLOS CITY PANGASINAN', 0, '2024-03-18 01:51:44', '2024-03-18 01:51:44');

-- --------------------------------------------------------

--
-- Table structure for table `product_list`
--

CREATE TABLE `product_list` (
  `id` int(30) NOT NULL,
  `vendor_id` int(30) DEFAULT NULL,
  `category_id` int(30) DEFAULT NULL,
  `code` text NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `price` double NOT NULL DEFAULT 0,
  `image_path` text DEFAULT NULL,
  `image_path2` text DEFAULT NULL,
  `image_path3` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product_list`
--

INSERT INTO `product_list` (`id`, `vendor_id`, `category_id`, `code`, `name`, `description`, `price`, `image_path`, `image_path2`, `image_path3`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(9, 1, 6, 'PHA 24-5252838', 'Queen Porsche', '&lt;p style=&quot;line-height: 1;&quot;&gt;Father:&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;4x Wacko Freddy&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Wacko Freddy father of Porsche 911&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;&lt;br&gt;&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Mother:&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Half sister Winx Porsche 911 line&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;&quot;Winx&quot; afrikaPro winner 10/10 race&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;complete clocking up to 600km final race&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 10 601km 1161m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 9 239km 1333m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 8 480km 1233m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 7 280km 1104m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 6 430km 1530m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 5 383km 1088m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 4 330km 1190m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 3 280km 1157m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 2 183km 1324m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 1 234km 994m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;&lt;br&gt;&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Bred by: Naguit Clan Loft&lt;/p&gt;', 2500, 'uploads/products/1.png?v=1644383112', 'uploads/products/2.png?v=1644383112', 'uploads/products/8.png?v=1644383112', 1, 0, '2024-03-14 14:11:30', '2024-03-16 09:43:18');

-- --------------------------------------------------------

--
-- Table structure for table `shop_type_list`
--

CREATE TABLE `shop_type_list` (
  `id` int(30) NOT NULL,
  `name` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `shop_type_list`
--

INSERT INTO `shop_type_list` (`id`, `name`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(1, 'Pet Shop', 1, 1, '2022-02-09 08:49:34', '2024-03-18 02:38:44'),
(2, 'Race Shop', 1, 1, '2022-02-09 08:49:46', '2024-03-18 02:38:49'),
(3, 'Breeding Shop', 1, 1, '2022-02-09 08:50:31', '2024-03-18 02:38:55'),
(4, 'Any', 1, 0, '2022-02-09 08:50:36', '2024-03-18 02:35:44'),
(5, 'Show Shop', 1, 1, '2022-02-09 08:50:41', '2024-03-18 02:39:20');

-- --------------------------------------------------------

--
-- Table structure for table `sire`
--

CREATE TABLE `sire` (
  `s_id` int(30) NOT NULL,
  `s_code` text NOT NULL,
  `s_name` text NOT NULL,
  `s_bloodline` varchar(100) NOT NULL,
  `s_datereg` date NOT NULL,
  `s_description` text NOT NULL,
  `s_age` int(10) NOT NULL,
  `s_cage` varchar(100) NOT NULL,
  `s_father_his` varchar(100) NOT NULL,
  `s_owner` varchar(100) NOT NULL,
  `s_bloodline_his` varchar(100) NOT NULL,
  `image_path` varchar(50) NOT NULL,
  `image_path2` varchar(50) NOT NULL,
  `image_path3` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sire`
--

INSERT INTO `sire` (`s_id`, `s_code`, `s_name`, `s_bloodline`, `s_datereg`, `s_description`, `s_age`, `s_cage`, `s_father_his`, `s_owner`, `s_bloodline_his`, `image_path`, `image_path2`, `image_path3`) VALUES
(1, 'PHA 52-22314', 'BLUE QUEEN', 'BLUE FALCON', '2024-03-14', '&lt;p style=&quot;line-height: 1;&quot;&gt;Father:&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;4x Wacko Freddy&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Wacko Freddy father of Porsche 911&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;&lt;br&gt;&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Mother:&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Half sister Winx Porsche 911 line&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;&quot;Winx&quot; afrikaPro winner 10/10 race&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;complete clocking up to 600km final race&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 10 601km 1161m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 9 239km 1333m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 8 480km 1233m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 7 280km 1104m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 6 430km 1530m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 5 383km 1088m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 4 330km 1190m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 3 280km 1157m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 2 183km 1324m/m&lt;/p&gt;&lt;p style=&quot;line-height: 1;&quot;&gt;Race 1 234km 994m/m&lt;/p&gt;', 5, '10', 'N/A', 'Mark Alvin C. Castro', 'BLUE FALCON', 'uploads/products/1.png?v=1710416141', 'uploads/products/1_img2.png?v=1710424005', 'uploads/products/1_img3.png?v=1710424005');

-- --------------------------------------------------------

--
-- Table structure for table `system_info`
--

CREATE TABLE `system_info` (
  `id` int(30) NOT NULL,
  `meta_field` text NOT NULL,
  `meta_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `system_info`
--

INSERT INTO `system_info` (`id`, `meta_field`, `meta_value`) VALUES
(1, 'name', 'Pigeons Management System'),
(6, 'short_name', 'PMGS'),
(11, 'logo', 'uploads/logo-1644367440.png'),
(13, 'user_avatar', 'uploads/user_avatar.jpg'),
(14, 'cover', 'uploads/cover-1710546411.png'),
(15, 'FB', ''),
(16, 'IG', ''),
(17, 'TW', ''),
(18, 'YT', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(50) NOT NULL,
  `firstname` varchar(250) NOT NULL,
  `lastname` varchar(250) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `password`, `avatar`, `last_login`, `type`, `date_added`, `date_updated`) VALUES
(1, 'Adminstrator', 'Admin', 'admin', '21232f297a57a5a743894a0e4a801fc3', 'uploads/avatar-1.png?v=1644472635', NULL, 1, '2021-01-20 14:02:37', '2024-03-16 07:52:23');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_list`
--

CREATE TABLE `vendor_list` (
  `id` int(30) NOT NULL,
  `code` varchar(100) NOT NULL,
  `shop_type_id` int(30) NOT NULL,
  `shop_name` text NOT NULL,
  `shop_owner` text NOT NULL,
  `contact` text NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL,
  `avatar` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(1) NOT NULL DEFAULT 0,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `vendor_list`
--

INSERT INTO `vendor_list` (`id`, `code`, `shop_type_id`, `shop_name`, `shop_owner`, `contact`, `username`, `password`, `avatar`, `status`, `delete_flag`, `date_created`, `date_updated`) VALUES
(1, '202202-00001', 4, 'Naguit Clan Loft', 'Mark John C. De Guzman', '09561239412', 'naguit', '49070815762e5e7c30716b1cb5b5f934', 'uploads/vendors/1.png?v=1710700879', 1, 0, '2022-02-09 10:50:53', '2024-03-18 02:41:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_list`
--
ALTER TABLE `cart_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `category_list`
--
ALTER TABLE `category_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_id` (`vendor_id`);

--
-- Indexes for table `client_list`
--
ALTER TABLE `client_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dam`
--
ALTER TABLE `dam`
  ADD PRIMARY KEY (`d_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_list`
--
ALTER TABLE `order_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `vendor_id` (`vendor_id`);

--
-- Indexes for table `product_list`
--
ALTER TABLE `product_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vendor_id` (`vendor_id`),
  ADD KEY `category_id` (`category_id`) USING BTREE;

--
-- Indexes for table `shop_type_list`
--
ALTER TABLE `shop_type_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sire`
--
ALTER TABLE `sire`
  ADD PRIMARY KEY (`s_id`);

--
-- Indexes for table `system_info`
--
ALTER TABLE `system_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vendor_list`
--
ALTER TABLE `vendor_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shop_type_id` (`shop_type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_list`
--
ALTER TABLE `cart_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `category_list`
--
ALTER TABLE `category_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `client_list`
--
ALTER TABLE `client_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `dam`
--
ALTER TABLE `dam`
  MODIFY `d_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_list`
--
ALTER TABLE `order_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product_list`
--
ALTER TABLE `product_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `shop_type_list`
--
ALTER TABLE `shop_type_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sire`
--
ALTER TABLE `sire`
  MODIFY `s_id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `system_info`
--
ALTER TABLE `system_info`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `vendor_list`
--
ALTER TABLE `vendor_list`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_list`
--
ALTER TABLE `cart_list`
  ADD CONSTRAINT `cart_list_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client_list` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_list_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_list`
--
ALTER TABLE `category_list`
  ADD CONSTRAINT `category_list_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_list`
--
ALTER TABLE `order_list`
  ADD CONSTRAINT `order_list_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client_list` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_list_ibfk_2` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_list`
--
ALTER TABLE `product_list`
  ADD CONSTRAINT `product_list_ibfk_1` FOREIGN KEY (`vendor_id`) REFERENCES `vendor_list` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `product_list_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `category_list` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_list`
--
ALTER TABLE `vendor_list`
  ADD CONSTRAINT `vendor_list_ibfk_1` FOREIGN KEY (`shop_type_id`) REFERENCES `shop_type_list` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
