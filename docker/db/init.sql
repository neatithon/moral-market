SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `moral`
--
CREATE DATABASE IF NOT EXISTS `moral` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `moral`;

-- --------------------------------------------------------
-- Table structure for table `banklist`
--
CREATE TABLE `banklist` (
  `banklist_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `banklist_id` text NOT NULL,
  `banklist_thname` text NOT NULL,
  `banklist_thnameshort` text NOT NULL,
  `banklist_enname` text NOT NULL,
  `banklist_ennameshort` text NOT NULL,
  PRIMARY KEY (`banklist_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `banklist` (`banklist_id`, `banklist_thname`, `banklist_thnameshort`, `banklist_enname`, `banklist_ennameshort`) VALUES
('002', 'ธนาคารกรุงเทพ', 'BBL', 'Bangkok Bank', 'BBL'),
('004', 'ธนาคารกสิกรไทย', 'KBANK', 'Kasikornbank', 'KBANK'),
('006', 'ธนาคารกรุงไทย', 'KTB', 'Krung Thai Bank', 'KTB'),
('011', 'ธนาคารทหารไทยธนชาต', 'TTB', 'TMBThanachart Bank', 'TTB'),
('014', 'ธนาคารไทยพาณิชย์', 'SCB', 'Siam Commercial Bank', 'SCB'),
('025', 'ธนาคารกรุงศรีอยุธยา', 'BAY', 'Bank of Ayudhya', 'BAY'),
('030', 'ธนาคารออมสิน', 'GSB', 'Government Savings Bank', 'GSB'),
('034', 'ธนาคารเพื่อการเกษตรและสหกรณ์การเกษตร', 'BAAC', 'Bank for Agriculture and Agricultural Cooperatives', 'BAAC');

-- --------------------------------------------------------
-- Table structure for table `branch_info`
--
CREATE TABLE `branch_info` (
  `branch_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `branch_name` text NOT NULL,
  `branch_detail` text NOT NULL DEFAULT '',
  `branch_keylock` text NOT NULL DEFAULT '',
  `branch_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `branch_updatetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`branch_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `branch_info` (`branch_name`, `branch_detail`, `branch_keylock`) VALUES
('Central Branch', 'Main location', 'central123'),
('North Branch', 'Northern regional office', 'north123');

-- --------------------------------------------------------
-- Table structure for table `product_info`
--
CREATE TABLE `product_info` (
  `product_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `product_upc` text NOT NULL,
  `product_name` text NOT NULL,
  `product_detail` text NOT NULL DEFAULT '',
  `product_price` decimal(9,2) NOT NULL DEFAULT 0.00,
  `product_inventory` int(11) NOT NULL DEFAULT 0,
  `product_seller_keyid` int(11) NOT NULL DEFAULT 0,
  `product_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `product_updatetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`product_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `product_info` (`product_upc`, `product_name`, `product_detail`, `product_price`, `product_inventory`, `product_seller_keyid`) VALUES
('8850000000001', 'Mineral Water', '500ml bottle', 10.00, 100, 1),
('8850000000002', 'Orange Juice', '250ml box', 15.00, 50, 1),
('8850000000003', 'Sandwich', 'Ham Cheese', 25.00, 20, 2),
('8850000000004', 'Potato Chips', 'Original Flavor', 20.00, 30, 2);

-- --------------------------------------------------------
-- Table structure for table `product_shelf`
--
CREATE TABLE `product_shelf` (
  `product_shelf_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `product_keyid` int(11) NOT NULL DEFAULT 0,
  `shelf_keyid` int(11) NOT NULL DEFAULT 0,
  `product_qty` int(11) NOT NULL DEFAULT 0,
  `product_shelf_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `product_shelf_updatetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`product_shelf_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `product_shelf` (`product_keyid`, `shelf_keyid`, `product_qty`) VALUES
(1, 1, 10),
(2, 1, 10),
(3, 2, 5),
(4, 2, 5);

-- --------------------------------------------------------
-- Table structure for table `promptpay_info`
--
CREATE TABLE `promptpay_info` (
  `promptpay_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `promptpay_alias` text NOT NULL,
  `promptpay_code` text NOT NULL DEFAULT '',
  `promptpay_seller_keyid` int(11) NOT NULL DEFAULT 0,
  `promptpay_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `promptpay_updatetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`promptpay_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `promptpay_info` (`promptpay_alias`, `promptpay_code`, `promptpay_seller_keyid`) VALUES
('Seller 1 PromptPay', '0812345678', 1),
('Seller 2 PromptPay', '0898765432', 2);

-- --------------------------------------------------------
-- Table structure for table `promptpay_txn`
--
CREATE TABLE `promptpay_txn` (
  `promptpay_txn_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `promptpay_txn_promptpay_keyid` int(11) NOT NULL DEFAULT 0,
  `promptpay_txn_detail` text NOT NULL DEFAULT '',
  `promptpay_txn_amount` decimal(9,2) NOT NULL DEFAULT 0.00,
  `promptpay_txn_balance` decimal(9,2) NOT NULL DEFAULT 0.00,
  `promptpay_txn_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `promptpay_txn_memo` text NOT NULL DEFAULT '',
  PRIMARY KEY (`promptpay_txn_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `receipt`
--
CREATE TABLE `receipt` (
  `receipt_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `receipt_no` text NOT NULL,
  `receipt_crc` text NOT NULL,
  `receipt_ref` text NOT NULL,
  `receipt_branch_keyid` int(11) NOT NULL DEFAULT 0,
  `receipt_shelf_keyid` int(11) NOT NULL DEFAULT 0,
  `receipt_shelf_number` int(11) NOT NULL DEFAULT 0,
  `receipt_seller_keyid` int(11) NOT NULL DEFAULT 0,
  `receipt_promptpay_keyid` int(11) NOT NULL DEFAULT 0,
  `receipt_promptpay_code` text NOT NULL DEFAULT '',
  `receipt_product_keyid` int(11) NOT NULL DEFAULT 0,
  `receipt_product_upc` text NOT NULL,
  `receipt_product_name` text NOT NULL,
  `receipt_product_detail` text NOT NULL DEFAULT '',
  `receipt_product_qty` int(11) NOT NULL DEFAULT 0,
  `receipt_product_price` decimal(9,2) NOT NULL DEFAULT 0.00,
  `receipt_miniqr` text NOT NULL DEFAULT '',
  `receipt_miniqrbankid` text NOT NULL DEFAULT '',
  `receipt_miniqrtransref` text NOT NULL DEFAULT '',
  `receipt_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`receipt_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `shelfcart`
--
CREATE TABLE `shelfcart` (
  `shelfcart_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `shelfcart_branch_keyid` int(11) NOT NULL DEFAULT 0,
  `shelfcart_shelf_keyid` int(11) NOT NULL DEFAULT 0,
  `shelfcart_shelf_number` int(11) NOT NULL DEFAULT 0,
  `shelfcart_product_upc` text NOT NULL,
  `shelfcart_product_keyid` int(11) NOT NULL DEFAULT 0,
  `shelfcart_name` text NOT NULL,
  `shelfcart_detail` text NOT NULL DEFAULT '',
  `shelfcart_qty` int(11) NOT NULL DEFAULT 0,
  `shelfcart_price` decimal(9,2) NOT NULL DEFAULT 0.00,
  `shelfcart_promptpay_keyid` int(11) NOT NULL DEFAULT 0,
  `shelfcart_promptpay_alias` text NOT NULL DEFAULT '',
  `shelfcart_promptpay_code` text NOT NULL DEFAULT '',
  `shelfcart_seller_keyid` int(11) NOT NULL DEFAULT 0,
  `shelfcart_seller_shopname` text NOT NULL DEFAULT '',
  `shelfcart_seller_firstname` text NOT NULL DEFAULT '',
  `shelfcart_seller_lastname` text NOT NULL DEFAULT '',
  `shelfcart_seller_tel` text NOT NULL DEFAULT '',
  `shelfcart_pay` varchar(1) NOT NULL DEFAULT 'N',
  `shelfcart_miniqr` text NOT NULL DEFAULT '',
  `shelfcart_miniqrbankid` text NOT NULL DEFAULT '',
  `shelfcart_miniqrtransref` text NOT NULL DEFAULT '',
  `shelfcart_receiptref` text NOT NULL DEFAULT '',
  `shelfcart_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `shelfcart_updatetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`shelfcart_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `shelf_info`
--
CREATE TABLE `shelf_info` (
  `shelf_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `shelf_branch_keyid` int(11) NOT NULL DEFAULT 0,
  `shelf_number` int(11) NOT NULL DEFAULT 0,
  `shelf_seller_keyid` int(11) NOT NULL DEFAULT 0,
  `shelf_promptpay_keyid` int(11) NOT NULL DEFAULT 0,
  `shelf_linenotifytoken` text NOT NULL DEFAULT '',
  `shelf_memo` text NOT NULL DEFAULT '',
  `shelf_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `shelf_updatetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`shelf_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `shelf_info` (`shelf_branch_keyid`, `shelf_number`, `shelf_seller_keyid`, `shelf_promptpay_keyid`, `shelf_memo`) VALUES
(1, 1, 1, 1, 'Shelf 1 at Central'),
(1, 2, 2, 2, 'Shelf 2 at Central');

-- --------------------------------------------------------
-- Table structure for table `slideshowimg`
--
CREATE TABLE `slideshowimg` (
  `slideshowimg_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `slideshowimg_src` text NOT NULL,
  `slideshowimg_caption` text NOT NULL DEFAULT '',
  `slideshowimg_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`slideshowimg_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `slideshowimg` (`slideshowimg_src`, `slideshowimg_caption`) VALUES
('https://picsum.photos/1200/400?random=1', 'Welcome to Moral Market'),
('https://picsum.photos/1200/400?random=2', 'Fresh products every day');

-- --------------------------------------------------------
-- Table structure for table `user_manager`
--
CREATE TABLE `user_manager` (
  `manager_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `manager_id` varchar(20) NOT NULL,
  `manager_firstname` text NOT NULL DEFAULT '',
  `manager_lastname` text NOT NULL DEFAULT '',
  `manager_birthday` date NOT NULL,
  `manager_tel` text NOT NULL DEFAULT '',
  `manager_pin` text NOT NULL DEFAULT '',
  `manager_linenotifytoken` text NOT NULL DEFAULT '',
  `manager_active` int(11) NOT NULL DEFAULT 1,
  `manager_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `manager_updatetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`manager_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user_manager` (`manager_id`, `manager_firstname`, `manager_lastname`, `manager_birthday`, `manager_tel`, `manager_pin`, `manager_active`) VALUES
('admin', 'Super', 'Admin', '1990-01-01', '0812345678', 'ec6a6536ca304edf844d1d248a4f08dc', 1);

-- --------------------------------------------------------
-- Table structure for table `user_seller`
--
CREATE TABLE `user_seller` (
  `seller_keyid` int(11) NOT NULL AUTO_INCREMENT,
  `seller_id` varchar(20) NOT NULL,
  `seller_shopname` text NOT NULL DEFAULT '',
  `seller_firstname` text NOT NULL DEFAULT '',
  `seller_lastname` text NOT NULL DEFAULT '',
  `seller_gender` varchar(1) NOT NULL DEFAULT '' COMMENT 'M=Male, F=Female',
  `seller_birthday` date NOT NULL,
  `seller_address` text NOT NULL DEFAULT '',
  `seller_tel` text NOT NULL DEFAULT '',
  `seller_pin` text NOT NULL DEFAULT '',
  `seller_linenotifytoken` text NOT NULL DEFAULT '',
  `seller_active` int(11) NOT NULL DEFAULT 1,
  `seller_inserttimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `seller_updatetimestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`seller_keyid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user_seller` (`seller_id`, `seller_shopname`, `seller_firstname`, `seller_lastname`, `seller_gender`, `seller_birthday`, `seller_address`, `seller_tel`, `seller_pin`, `seller_active`) VALUES
('seller1', 'Shop One', 'Somsak', 'Jaidee', 'M', '1995-05-15', 'Chiang Mai', '0890000001', 'ec6a6536ca304edf844d1d248a4f08dc', 1),
('seller2', 'Shop Two', 'Suda', 'Rakthai', 'F', '1992-12-20', 'Lamphun', '0890000002', 'ec6a6536ca304edf844d1d248a4f08dc', 1);

COMMIT;
