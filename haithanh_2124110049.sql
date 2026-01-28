-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 26, 2026 at 04:47 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `haithanh_2124110049`
--

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_brands`
--

CREATE TABLE `haithanh_brands` (
  `brand_id` int NOT NULL,
  `brand_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `trash` tinyint(1) DEFAULT '0',
  `alias` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haithanh_brands`
--

INSERT INTO `haithanh_brands` (`brand_id`, `brand_name`, `trash`, `alias`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Mercedes-Benz', 0, 'mercedes-benz', 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(2, 'BMW', 0, 'bmw', 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(3, 'Audi', 0, 'audi', 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(4, 'Lexus', 0, 'lexus', 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_carts`
--

CREATE TABLE `haithanh_carts` (
  `cart_id` int NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haithanh_carts`
--

INSERT INTO `haithanh_carts` (`cart_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 3, '2026-01-25 08:45:45', '2026-01-25 08:45:45');

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_cart_items`
--

CREATE TABLE `haithanh_cart_items` (
  `cart_item_id` int NOT NULL,
  `cart_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_categories`
--

CREATE TABLE `haithanh_categories` (
  `cat_id` int NOT NULL,
  `cat_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alias` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `parent_id` int DEFAULT '0',
  `trash` tinyint(1) DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haithanh_categories`
--

INSERT INTO `haithanh_categories` (`cat_id`, `cat_name`, `alias`, `parent_id`, `trash`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sedan', 'sedan', 0, 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(2, 'SUV', 'suv', 0, 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(3, 'Coupe / Sports', 'coupe-sports', 0, 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(4, 'EV (Xe điện)', 'ev-xe-dien', 0, 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(5, 'MPV', 'mpv', 0, 0, 1, '2026-01-23 01:33:11', '2026-01-25 15:37:42');

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_orders`
--

CREATE TABLE `haithanh_orders` (
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `full_name` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fullname` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `note` text COLLATE utf8mb4_general_ci,
  `total_money` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','confirmed','shipping','completed','cancelled') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haithanh_orders`
--

INSERT INTO `haithanh_orders` (`order_id`, `user_id`, `full_name`, `fullname`, `phone`, `address`, `note`, `total_money`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, NULL, 'thanh', '0886109476', 'ho chi minh', 'thanh123456', '6480000000.00', 'pending', '2026-01-25 08:46:08', '2026-01-25 08:46:08'),
(2, 3, 'thanh', 'thanh', '0886109476', 'ho chi minh', '1233', '6480050000.00', 'pending', '2026-01-26 04:39:14', '2026-01-26 04:39:14');

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_order_items`
--

CREATE TABLE `haithanh_order_items` (
  `order_item_id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haithanh_order_items`
--

INSERT INTO `haithanh_order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `unit_price`, `created_at`) VALUES
(1, 1, 1, 4, '1620000000.00', '2026-01-25 08:46:08'),
(2, 2, 1, 4, '0.00', '2026-01-26 04:39:14');

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_pages`
--

CREATE TABLE `haithanh_pages` (
  `page_id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_by` int NOT NULL,
  `trash` tinyint(1) DEFAULT '0',
  `status` tinyint(1) NOT NULL,
  `create_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `update_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haithanh_pages`
--

INSERT INTO `haithanh_pages` (`page_id`, `title`, `content`, `created_by`, `trash`, `status`, `create_at`, `update_at`) VALUES
(1, 'Trang chủ', 'Nội dung trang chủ', 1, 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(2, 'Giới thiệu', 'Nội dung giới thiệu', 1, 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(3, 'Liên hệ', 'Nội dung liên hệ', 1, 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11'),
(4, 'Tin tức', 'Nội dung tin tức', 1, 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_products`
--

CREATE TABLE `haithanh_products` (
  `product_id` int NOT NULL,
  `product_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `alias` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cat_id` int NOT NULL,
  `brand_id` int NOT NULL,
  `detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `price` decimal(15,2) NOT NULL,
  `image` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `trash` tinyint(1) DEFAULT '0',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `view` int DEFAULT '0',
  `sale_price` decimal(15,2) DEFAULT NULL,
  `summary` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tag` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `launch_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haithanh_products`
--

INSERT INTO `haithanh_products` (`product_id`, `product_name`, `alias`, `cat_id`, `brand_id`, `detail`, `price`, `image`, `trash`, `status`, `created_at`, `updated_at`, `view`, `sale_price`, `summary`, `tag`, `launch_date`) VALUES
(1, 'Mercedes-Benz A-Class', 'mercedes-benz-a-class-1', 1, 1, 'Mẫu xe Mercedes-Benz A-Class thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '1800000000.00', 'hinhsp_(1).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-25 15:48:18', 1, '1620000000.00', 'Xe hạng sang Mercedes-Benz A-Class.', 'car,luxury,mercedes-benz,cat1,m1', '2023-01-10'),
(2, 'BMW 3 Series', 'bmw-3-series-2', 1, 2, 'Mẫu xe BMW 3 Series thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2200000000.00', 'hinhsp_(2).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-25 12:29:29', 0, '2024000000.00', 'Xe hạng sang BMW 3 Series.', 'car,luxury,bmw,cat1,m2', '2023-01-19'),
(3, 'Audi A5 Sportback', 'audi-a5-sportback-3', 1, 3, 'Mẫu xe Audi A5 Sportback thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2600000000.00', 'hinhsp_(3).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-25 12:07:20', 4, '2444000000.00', 'Xe hạng sang Audi A5 Sportback.', 'car,luxury,audi,cat1,m3', '2023-01-28'),
(4, 'Lexus LS 500', 'lexus-ls-500-4', 1, 4, 'Mẫu xe Lexus LS 500 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '7800000000.00', 'hinhsp_(4).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '7410000000.00', 'Xe hạng sang Lexus LS 500.', 'car,luxury,lexus,cat1,m4', '2023-02-06'),
(5, 'Mercedes-Benz CLA', 'mercedes-benz-cla-5', 1, 1, 'Mẫu xe Mercedes-Benz CLA thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2200000000.00', 'hinhsp_(5).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '1936000000.00', 'Xe hạng sang Mercedes-Benz CLA.', 'car,luxury,mercedes-benz,cat1,m5', '2023-02-15'),
(6, 'BMW 8 Series', 'bmw-8-series-6', 1, 2, 'Mẫu xe BMW 8 Series thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '6400000000.00', 'hinhsp_(6).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-25 15:48:48', 1, '5760000000.00', 'Xe hạng sang BMW 8 Series.', 'car,luxury,bmw,cat1,m6', '2023-02-24'),
(7, 'Audi Q3', 'audi-q3-7', 2, 3, 'Mẫu xe Audi Q3 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2200000000.00', 'hinhsp_(7).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-25 12:08:19', 5, '2024000000.00', 'Xe hạng sang Audi Q3.', 'car,luxury,audi,cat2,m7', '2023-03-05'),
(8, 'Lexus RX 350', 'lexus-rx-350-8', 2, 4, 'Mẫu xe Lexus RX 350 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(8).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3948000000.00', 'Xe hạng sang Lexus RX 350.', 'car,luxury,lexus,cat2,m8', '2023-03-14'),
(9, 'Mercedes-Benz GLC 300', 'mercedes-benz-glc-300-9', 2, 1, 'Mẫu xe Mercedes-Benz GLC 300 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(9).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3040000000.00', 'Xe hạng sang Mercedes-Benz GLC 300.', 'car,luxury,mercedes-benz,cat2,m9', '2023-03-23'),
(10, 'BMW X4', 'bmw-x4-10', 2, 2, 'Mẫu xe BMW X4 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(10).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2816000000.00', 'Xe hạng sang BMW X4.', 'car,luxury,bmw,cat2,m10', '2023-04-01'),
(11, 'Audi Q4 e-tron', 'audi-q4-e-tron-11', 4, 3, 'Mẫu xe Audi Q4 e-tron thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3400000000.00', 'hinhsp_(11).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3060000000.00', 'Xe hạng sang Audi Q4 e-tron.', 'car,luxury,audi,cat4,m11', '2023-04-10'),
(12, 'Lexus LC 500', 'lexus-lc-500-12', 3, 4, 'Mẫu xe Lexus LC 500 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '10500000000.00', 'hinhsp_(12).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-25 15:51:52', 4, '9660000000.00', 'Xe hạng sang Lexus LC 500.', 'car,luxury,lexus,cat3,m12', '2023-04-19'),
(13, 'Mercedes-Benz G-Class (G 63)', 'mercedes-benz-g-class-g-63-13', 1, 1, 'Mẫu xe Mercedes-Benz G-Class (G 63) thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '13000000000.00', 'hinhsp_(13).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '12220000000.00', 'Xe hạng sang Mercedes-Benz G-Class (G 63).', 'car,luxury,mercedes-benz,cat1,m13', '2023-04-28'),
(14, 'BMW Z4', 'bmw-z4-14', 3, 2, 'Mẫu xe BMW Z4 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3600000000.00', 'hinhsp_(14).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3420000000.00', 'Xe hạng sang BMW Z4.', 'car,luxury,bmw,cat3,m14', '2023-05-07'),
(15, 'Audi R8', 'audi-r8-15', 3, 3, 'Mẫu xe Audi R8 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '18000000000.00', 'hinhsp_(15).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '15840000000.00', 'Xe hạng sang Audi R8.', 'car,luxury,audi,cat3,m15', '2023-05-16'),
(16, 'Lexus RZ 450e', 'lexus-rz-450e-16', 4, 4, 'Mẫu xe Lexus RZ 450e thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(16).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3780000000.00', 'Xe hạng sang Lexus RZ 450e.', 'car,luxury,lexus,cat4,m16', '2023-05-25'),
(17, 'Mercedes-Benz EQS', 'mercedes-benz-eqs-17', 4, 1, 'Mẫu xe Mercedes-Benz EQS thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '6800000000.00', 'hinhsp_(17).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '6256000000.00', 'Xe hạng sang Mercedes-Benz EQS.', 'car,luxury,mercedes-benz,cat4,m17', '2023-06-03'),
(18, 'BMW M8', 'bmw-m8-18', 3, 2, 'Mẫu xe BMW M8 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '10500000000.00', 'hinhsp_(18).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '9870000000.00', 'Xe hạng sang BMW M8.', 'car,luxury,bmw,cat3,m18', '2023-06-12'),
(19, 'Audi RS3', 'audi-rs3-19', 1, 3, 'Mẫu xe Audi RS3 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(19).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3990000000.00', 'Xe hạng sang Audi RS3.', 'car,luxury,audi,cat1,m19', '2023-06-21'),
(20, 'Lexus NX 450h+', 'lexus-nx-450h-20', 2, 4, 'Mẫu xe Lexus NX 450h+ thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4600000000.00', 'hinhsp_(20).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4048000000.00', 'Xe hạng sang Lexus NX 450h+.', 'car,luxury,lexus,cat2,m20', '2023-06-30'),
(21, 'Mercedes-Benz Maybach S-Class', 'mercedes-benz-maybach-s-class-21', 1, 1, 'Mẫu xe Mercedes-Benz Maybach S-Class thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '20000000000.00', 'hinhsp_(21).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '18000000000.00', 'Xe hạng sang Mercedes-Benz Maybach S-Class.', 'car,luxury,mercedes-benz,cat1,m21', '2023-07-09'),
(22, 'BMW iX', 'bmw-ix-22', 4, 2, 'Mẫu xe BMW iX thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '6500000000.00', 'hinhsp_(22).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '5980000000.00', 'Xe hạng sang BMW iX.', 'car,luxury,bmw,cat4,m22', '2023-07-18'),
(23, 'Audi SQ5', 'audi-sq5-23', 1, 3, 'Mẫu xe Audi SQ5 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(23).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3948000000.00', 'Xe hạng sang Audi SQ5.', 'car,luxury,audi,cat1,m23', '2023-07-27'),
(24, 'Lexus LC 500 Convertible', 'lexus-lc-500-convertible-24', 3, 4, 'Mẫu xe Lexus LC 500 Convertible thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '11500000000.00', 'hinhsp_(24).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '10925000000.00', 'Xe hạng sang Lexus LC 500 Convertible.', 'car,luxury,lexus,cat3,m24', '2023-08-05'),
(25, 'Mercedes-Benz S 580e', 'mercedes-benz-s-580e-25', 1, 1, 'Mẫu xe Mercedes-Benz S 580e thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '9800000000.00', 'hinhsp_(25).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '8624000000.00', 'Xe hạng sang Mercedes-Benz S 580e.', 'car,luxury,mercedes-benz,cat1,m25', '2023-08-14'),
(26, 'BMW 2 Series', 'bmw-2-series-26', 1, 2, 'Mẫu xe BMW 2 Series thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '1900000000.00', 'hinhsp_(26).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '1710000000.00', 'Xe hạng sang BMW 2 Series.', 'car,luxury,bmw,cat1,m1', '2023-08-23'),
(27, 'Audi A4', 'audi-a4-27', 1, 3, 'Mẫu xe Audi A4 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2100000000.00', 'hinhsp_(27).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '1932000000.00', 'Xe hạng sang Audi A4.', 'car,luxury,audi,cat1,m2', '2023-09-01'),
(28, 'Lexus ES 300h', 'lexus-es-300h-28', 1, 4, 'Mẫu xe Lexus ES 300h thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2900000000.00', 'hinhsp_(28).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2726000000.00', 'Xe hạng sang Lexus ES 300h.', 'car,luxury,lexus,cat1,m3', '2023-09-10'),
(29, 'Mercedes-Benz S-Class', 'mercedes-benz-s-class-29', 1, 1, 'Mẫu xe Mercedes-Benz S-Class thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '8500000000.00', 'hinhsp_(29).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '8075000000.00', 'Xe hạng sang Mercedes-Benz S-Class.', 'car,luxury,mercedes-benz,cat1,m4', '2023-09-19'),
(30, 'BMW 7 Series', 'bmw-7-series-30', 1, 2, 'Mẫu xe BMW 7 Series thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '7200000000.00', 'hinhsp_(30).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '6336000000.00', 'Xe hạng sang BMW 7 Series.', 'car,luxury,bmw,cat1,m5', '2023-09-28'),
(31, 'Audi A8 L', 'audi-a8-l-31', 1, 3, 'Mẫu xe Audi A8 L thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '7600000000.00', 'hinhsp_(31).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '6840000000.00', 'Xe hạng sang Audi A8 L.', 'car,luxury,audi,cat1,m6', '2023-10-07'),
(32, 'Lexus NX 350h', 'lexus-nx-350h-32', 2, 4, 'Mẫu xe Lexus NX 350h thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3400000000.00', 'hinhsp_(32).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3128000000.00', 'Xe hạng sang Lexus NX 350h.', 'car,luxury,lexus,cat2,m7', '2023-10-16'),
(33, 'Mercedes-Benz GLB', 'mercedes-benz-glb-33', 2, 1, 'Mẫu xe Mercedes-Benz GLB thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2600000000.00', 'hinhsp_(33).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2444000000.00', 'Xe hạng sang Mercedes-Benz GLB.', 'car,luxury,mercedes-benz,cat2,m8', '2023-10-25'),
(34, 'BMW X3', 'bmw-x3-34', 2, 2, 'Mẫu xe BMW X3 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2800000000.00', 'hinhsp_(34).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2660000000.00', 'Xe hạng sang BMW X3.', 'car,luxury,bmw,cat2,m9', '2023-11-03'),
(35, 'Audi Q8', 'audi-q8-35', 2, 3, 'Mẫu xe Audi Q8 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '5800000000.00', 'hinhsp_(35).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '5104000000.00', 'Xe hạng sang Audi Q8.', 'car,luxury,audi,cat2,m10', '2023-11-12'),
(36, 'Lexus LX 600', 'lexus-lx-600-36', 2, 4, 'Mẫu xe Lexus LX 600 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '9800000000.00', 'hinhsp_(36).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '8820000000.00', 'Xe hạng sang Lexus LX 600.', 'car,luxury,lexus,cat2,m11', '2023-11-21'),
(37, 'Mercedes-Benz GLS', 'mercedes-benz-gls-37', 2, 1, 'Mẫu xe Mercedes-Benz GLS thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '6500000000.00', 'hinhsp_(37).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '5980000000.00', 'Xe hạng sang Mercedes-Benz GLS.', 'car,luxury,mercedes-benz,cat2,m12', '2023-11-30'),
(38, 'BMW X7', 'bmw-x7-38', 2, 2, 'Mẫu xe BMW X7 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '6800000000.00', 'hinhsp_(38).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '6392000000.00', 'Xe hạng sang BMW X7.', 'car,luxury,bmw,cat2,m13', '2023-12-09'),
(39, 'Audi TT Coupe', 'audi-tt-coupe-39', 3, 3, 'Mẫu xe Audi TT Coupe thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3600000000.00', 'hinhsp_(39).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3420000000.00', 'Xe hạng sang Audi TT Coupe.', 'car,luxury,audi,cat3,m14', '2023-12-18'),
(40, 'Lexus LM 500h', 'lexus-lm-500h-40', 5, 4, 'Mẫu xe Lexus LM 500h thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '8500000000.00', 'hinhsp_(40).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '7480000000.00', 'Xe hạng sang Lexus LM 500h.', 'car,luxury,lexus,cat5,m15', '2023-12-27'),
(41, 'Mercedes-Benz EQE', 'mercedes-benz-eqe-41', 4, 1, 'Mẫu xe Mercedes-Benz EQE thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(41).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3780000000.00', 'Xe hạng sang Mercedes-Benz EQE.', 'car,luxury,mercedes-benz,cat4,m16', '2024-01-05'),
(42, 'BMW M5', 'bmw-m5-42', 3, 2, 'Mẫu xe BMW M5 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '8500000000.00', 'hinhsp_(42).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '7820000000.00', 'Xe hạng sang BMW M5.', 'car,luxury,bmw,cat3,m17', '2024-01-14'),
(43, 'Audi S5', 'audi-s5-43', 1, 3, 'Mẫu xe Audi S5 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3800000000.00', 'hinhsp_(43).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3572000000.00', 'Xe hạng sang Audi S5.', 'car,luxury,audi,cat1,m18', '2024-01-23'),
(44, 'Lexus RX 350h', 'lexus-rx-350h-44', 2, 4, 'Mẫu xe Lexus RX 350h thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4500000000.00', 'hinhsp_(44).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4275000000.00', 'Xe hạng sang Lexus RX 350h.', 'car,luxury,lexus,cat2,m19', '2024-02-01'),
(45, 'Mercedes-Benz V-Class', 'mercedes-benz-v-class-45', 5, 1, 'Mẫu xe Mercedes-Benz V-Class thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3600000000.00', 'hinhsp_(45).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-25 15:47:14', 1, '3168000000.00', 'Xe hạng sang Mercedes-Benz V-Class.', 'car,luxury,mercedes-benz,cat5,m20', '2024-02-10'),
(46, 'BMW i7', 'bmw-i7-46', 4, 2, 'Mẫu xe BMW i7 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '7800000000.00', 'hinhsp_(46).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '7020000000.00', 'Xe hạng sang BMW i7.', 'car,luxury,bmw,cat4,m21', '2024-02-19'),
(47, 'Audi RS7', 'audi-rs7-47', 1, 3, 'Mẫu xe Audi RS7 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '10500000000.00', 'hinhsp_(47).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '9660000000.00', 'Xe hạng sang Audi RS7.', 'car,luxury,audi,cat1,m22', '2024-02-28'),
(48, 'Lexus GX 550', 'lexus-gx-550-48', 2, 4, 'Mẫu xe Lexus GX 550 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '7500000000.00', 'hinhsp_(48).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '7050000000.00', 'Xe hạng sang Lexus GX 550.', 'car,luxury,lexus,cat2,m23', '2024-03-08'),
(49, 'Mercedes-Benz GLE Coupe', 'mercedes-benz-gle-coupe-49', 2, 1, 'Mẫu xe Mercedes-Benz GLE Coupe thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '5200000000.00', 'hinhsp_(49).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4940000000.00', 'Xe hạng sang Mercedes-Benz GLE Coupe.', 'car,luxury,mercedes-benz,cat2,m24', '2024-03-17'),
(50, 'BMW 330i M Sport', 'bmw-330i-m-sport-50', 1, 2, 'Mẫu xe BMW 330i M Sport thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2600000000.00', 'hinhsp_(50).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2288000000.00', 'Xe hạng sang BMW 330i M Sport.', 'car,luxury,bmw,cat1,m25', '2024-03-26'),
(51, 'Audi A3', 'audi-a3-51', 1, 3, 'Mẫu xe Audi A3 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '1700000000.00', 'hinhsp_(51).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '1530000000.00', 'Xe hạng sang Audi A3.', 'car,luxury,audi,cat1,m1', '2024-04-04'),
(52, 'Lexus ES', 'lexus-es-52', 1, 4, 'Mẫu xe Lexus ES thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2600000000.00', 'hinhsp_(52).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2392000000.00', 'Xe hạng sang Lexus ES.', 'car,luxury,lexus,cat1,m2', '2024-04-13'),
(53, 'Mercedes-Benz E-Class', 'mercedes-benz-e-class-53', 1, 1, 'Mẫu xe Mercedes-Benz E-Class thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(53).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3948000000.00', 'Xe hạng sang Mercedes-Benz E-Class.', 'car,luxury,mercedes-benz,cat1,m3', '2024-04-22'),
(54, 'BMW 5 Series', 'bmw-5-series-54', 1, 2, 'Mẫu xe BMW 5 Series thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3600000000.00', 'hinhsp_(54).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3420000000.00', 'Xe hạng sang BMW 5 Series.', 'car,luxury,bmw,cat1,m4', '2024-05-01'),
(55, 'Audi A7', 'audi-a7-55', 1, 3, 'Mẫu xe Audi A7 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(55).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3696000000.00', 'Xe hạng sang Audi A7.', 'car,luxury,audi,cat1,m5', '2024-05-10'),
(56, 'Lexus NX 350', 'lexus-nx-350-56', 2, 4, 'Mẫu xe Lexus NX 350 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(56).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2880000000.00', 'Xe hạng sang Lexus NX 350.', 'car,luxury,lexus,cat2,m6', '2024-05-19'),
(57, 'Mercedes-Benz GLA', 'mercedes-benz-gla-57', 2, 1, 'Mẫu xe Mercedes-Benz GLA thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2300000000.00', 'hinhsp_(57).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2116000000.00', 'Xe hạng sang Mercedes-Benz GLA.', 'car,luxury,mercedes-benz,cat2,m7', '2024-05-28'),
(58, 'BMW X2', 'bmw-x2-58', 2, 2, 'Mẫu xe BMW X2 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2100000000.00', 'hinhsp_(58).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '1974000000.00', 'Xe hạng sang BMW X2.', 'car,luxury,bmw,cat2,m8', '2024-06-06'),
(59, 'Audi Q7', 'audi-q7-59', 2, 3, 'Mẫu xe Audi Q7 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4800000000.00', 'hinhsp_(59).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4560000000.00', 'Xe hạng sang Audi Q7.', 'car,luxury,audi,cat2,m9', '2024-06-15'),
(60, 'Lexus GX 460', 'lexus-gx-460-60', 2, 4, 'Mẫu xe Lexus GX 460 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '6100000000.00', 'hinhsp_(60).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '5368000000.00', 'Xe hạng sang Lexus GX 460.', 'car,luxury,lexus,cat2,m10', '2024-06-24'),
(61, 'Mercedes-Benz GLE 450', 'mercedes-benz-gle-450-61', 2, 1, 'Mẫu xe Mercedes-Benz GLE 450 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4800000000.00', 'hinhsp_(61).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4320000000.00', 'Xe hạng sang Mercedes-Benz GLE 450.', 'car,luxury,mercedes-benz,cat2,m11', '2024-07-03'),
(62, 'BMW X6', 'bmw-x6-62', 2, 2, 'Mẫu xe BMW X6 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '5200000000.00', 'hinhsp_(62).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4784000000.00', 'Xe hạng sang BMW X6.', 'car,luxury,bmw,cat2,m12', '2024-07-12'),
(63, 'Audi e-tron GT', 'audi-e-tron-gt-63', 4, 3, 'Mẫu xe Audi e-tron GT thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '9800000000.00', 'hinhsp_(63).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '9212000000.00', 'Xe hạng sang Audi e-tron GT.', 'car,luxury,audi,cat4,m13', '2024-07-21'),
(64, 'Lexus RC F', 'lexus-rc-f-64', 3, 4, 'Mẫu xe Lexus RC F thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '6500000000.00', 'hinhsp_(64).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '6175000000.00', 'Xe hạng sang Lexus RC F.', 'car,luxury,lexus,cat3,m14', '2024-07-30'),
(65, 'Mercedes-Benz AMG GT', 'mercedes-benz-amg-gt-65', 3, 1, 'Mẫu xe Mercedes-Benz AMG GT thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '12000000000.00', 'hinhsp_(65).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '10560000000.00', 'Xe hạng sang Mercedes-Benz AMG GT.', 'car,luxury,mercedes-benz,cat3,m15', '2024-08-08'),
(66, 'BMW M4', 'bmw-m4-66', 3, 2, 'Mẫu xe BMW M4 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '5600000000.00', 'hinhsp_(66).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '5040000000.00', 'Xe hạng sang BMW M4.', 'car,luxury,bmw,cat3,m16', '2024-08-17'),
(67, 'Audi S4', 'audi-s4-67', 1, 3, 'Mẫu xe Audi S4 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(67).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2944000000.00', 'Xe hạng sang Audi S4.', 'car,luxury,audi,cat1,m17', '2024-08-26'),
(68, 'Lexus IS 300', 'lexus-is-300-68', 1, 4, 'Mẫu xe Lexus IS 300 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2300000000.00', 'hinhsp_(68).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2162000000.00', 'Xe hạng sang Lexus IS 300.', 'car,luxury,lexus,cat1,m18', '2024-09-04'),
(69, 'Mercedes-Benz EQC', 'mercedes-benz-eqc-69', 4, 1, 'Mẫu xe Mercedes-Benz EQC thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(69).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3040000000.00', 'Xe hạng sang Mercedes-Benz EQC.', 'car,luxury,mercedes-benz,cat4,m19', '2024-09-13'),
(70, 'BMW i5', 'bmw-i5-70', 4, 2, 'Mẫu xe BMW i5 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(70).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3696000000.00', 'Xe hạng sang BMW i5.', 'car,luxury,bmw,cat4,m20', '2024-09-22'),
(71, 'Audi RS6 Avant', 'audi-rs6-avant-71', 1, 3, 'Mẫu xe Audi RS6 Avant thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '9800000000.00', 'hinhsp_(71).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '8820000000.00', 'Xe hạng sang Audi RS6 Avant.', 'car,luxury,audi,cat1,m21', '2024-10-01'),
(72, 'Lexus LX 600 VIP', 'lexus-lx-600-vip-72', 2, 4, 'Mẫu xe Lexus LX 600 VIP thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '11500000000.00', 'hinhsp_(72).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '10580000000.00', 'Xe hạng sang Lexus LX 600 VIP.', 'car,luxury,lexus,cat2,m22', '2024-10-10'),
(73, 'Mercedes-Benz E 300 AMG', 'mercedes-benz-e-300-amg-73', 1, 1, 'Mẫu xe Mercedes-Benz E 300 AMG thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4500000000.00', 'hinhsp_(73).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4230000000.00', 'Xe hạng sang Mercedes-Benz E 300 AMG.', 'car,luxury,mercedes-benz,cat1,m23', '2024-10-19'),
(74, 'BMW X6 M', 'bmw-x6-m-74', 2, 2, 'Mẫu xe BMW X6 M thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '9800000000.00', 'hinhsp_(74).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '9310000000.00', 'Xe hạng sang BMW X6 M.', 'car,luxury,bmw,cat2,m24', '2024-10-28'),
(75, 'Audi A5 Coupe', 'audi-a5-coupe-75', 3, 3, 'Mẫu xe Audi A5 Coupe thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2700000000.00', 'hinhsp_(75).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2376000000.00', 'Xe hạng sang Audi A5 Coupe.', 'car,luxury,audi,cat3,m25', '2024-11-06'),
(76, 'Lexus IS', 'lexus-is-76', 1, 4, 'Mẫu xe Lexus IS thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2000000000.00', 'hinhsp_(76).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '1800000000.00', 'Xe hạng sang Lexus IS.', 'car,luxury,lexus,cat1,m1', '2024-11-15'),
(77, 'Mercedes-Benz C-Class', 'mercedes-benz-c-class-77', 1, 1, 'Mẫu xe Mercedes-Benz C-Class thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2400000000.00', 'hinhsp_(77).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2208000000.00', 'Xe hạng sang Mercedes-Benz C-Class.', 'car,luxury,mercedes-benz,cat1,m2', '2024-11-24'),
(78, 'BMW 4 Series', 'bmw-4-series-78', 1, 2, 'Mẫu xe BMW 4 Series thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2800000000.00', 'hinhsp_(78).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2632000000.00', 'Xe hạng sang BMW 4 Series.', 'car,luxury,bmw,cat1,m3', '2024-12-03'),
(79, 'Audi A6', 'audi-a6-79', 1, 3, 'Mẫu xe Audi A6 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(79).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3040000000.00', 'Xe hạng sang Audi A6.', 'car,luxury,audi,cat1,m4', '2024-12-12'),
(80, 'Lexus UX 250h', 'lexus-ux-250h-80', 2, 4, 'Mẫu xe Lexus UX 250h thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2100000000.00', 'hinhsp_(80).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '1848000000.00', 'Xe hạng sang Lexus UX 250h.', 'car,luxury,lexus,cat2,m5', '2024-12-21'),
(81, 'Mercedes-Benz CLS', 'mercedes-benz-cls-81', 1, 1, 'Mẫu xe Mercedes-Benz CLS thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '5200000000.00', 'hinhsp_(81).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4680000000.00', 'Xe hạng sang Mercedes-Benz CLS.', 'car,luxury,mercedes-benz,cat1,m6', '2024-12-30'),
(82, 'BMW X1', 'bmw-x1-82', 2, 2, 'Mẫu xe BMW X1 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2000000000.00', 'hinhsp_(82).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '1840000000.00', 'Xe hạng sang BMW X1.', 'car,luxury,bmw,cat2,m7', '2025-01-08'),
(83, 'Audi Q5', 'audi-q5-83', 2, 3, 'Mẫu xe Audi Q5 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(83).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3008000000.00', 'Xe hạng sang Audi Q5.', 'car,luxury,audi,cat2,m8', '2025-01-17'),
(84, 'Lexus RX 500h', 'lexus-rx-500h-84', 2, 4, 'Mẫu xe Lexus RX 500h thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '5200000000.00', 'hinhsp_(84).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4940000000.00', 'Xe hạng sang Lexus RX 500h.', 'car,luxury,lexus,cat2,m9', '2025-01-26'),
(85, 'Mercedes-Benz GLC Coupe', 'mercedes-benz-glc-coupe-85', 2, 1, 'Mẫu xe Mercedes-Benz GLC Coupe thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3400000000.00', 'hinhsp_(85).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2992000000.00', 'Xe hạng sang Mercedes-Benz GLC Coupe.', 'car,luxury,mercedes-benz,cat2,m10', '2025-02-04'),
(86, 'BMW X5', 'bmw-x5-86', 2, 2, 'Mẫu xe BMW X5 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4500000000.00', 'hinhsp_(86).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4050000000.00', 'Xe hạng sang BMW X5.', 'car,luxury,bmw,cat2,m11', '2025-02-13'),
(87, 'Audi Q8 e-tron', 'audi-q8-e-tron-87', 4, 3, 'Mẫu xe Audi Q8 e-tron thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '5200000000.00', 'hinhsp_(87).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4784000000.00', 'Xe hạng sang Audi Q8 e-tron.', 'car,luxury,audi,cat4,m12', '2025-02-22'),
(88, 'Lexus RC', 'lexus-rc-88', 3, 4, 'Mẫu xe Lexus RC thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(88).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3008000000.00', 'Xe hạng sang Lexus RC.', 'car,luxury,lexus,cat3,m13', '2025-03-03'),
(89, 'Mercedes-Benz SL', 'mercedes-benz-sl-89', 3, 1, 'Mẫu xe Mercedes-Benz SL thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '10000000000.00', 'hinhsp_(89).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '9500000000.00', 'Xe hạng sang Mercedes-Benz SL.', 'car,luxury,mercedes-benz,cat3,m14', '2025-03-12'),
(90, 'BMW M3', 'bmw-m3-90', 3, 2, 'Mẫu xe BMW M3 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '5200000000.00', 'hinhsp_(90).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '4576000000.00', 'Xe hạng sang BMW M3.', 'car,luxury,bmw,cat3,m15', '2025-03-21'),
(91, 'Audi S3', 'audi-s3-91', 1, 3, 'Mẫu xe Audi S3 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2600000000.00', 'hinhsp_(91).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2340000000.00', 'Xe hạng sang Audi S3.', 'car,luxury,audi,cat1,m16', '2025-03-30'),
(92, 'Lexus LS 500h', 'lexus-ls-500h-92', 1, 4, 'Mẫu xe Lexus LS 500h thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '8200000000.00', 'hinhsp_(92).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '7544000000.00', 'Xe hạng sang Lexus LS 500h.', 'car,luxury,lexus,cat1,m17', '2025-04-08'),
(93, 'Mercedes-Benz EQB', 'mercedes-benz-eqb-93', 4, 1, 'Mẫu xe Mercedes-Benz EQB thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2500000000.00', 'hinhsp_(93).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2350000000.00', 'Xe hạng sang Mercedes-Benz EQB.', 'car,luxury,mercedes-benz,cat4,m18', '2025-04-17'),
(94, 'BMW i4', 'bmw-i4-94', 4, 2, 'Mẫu xe BMW i4 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '3200000000.00', 'hinhsp_(94).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3040000000.00', 'Xe hạng sang BMW i4.', 'car,luxury,bmw,cat4,m19', '2025-04-26'),
(95, 'Audi RS5', 'audi-rs5-95', 1, 3, 'Mẫu xe Audi RS5 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '6500000000.00', 'hinhsp_(95).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '5720000000.00', 'Xe hạng sang Audi RS5.', 'car,luxury,audi,cat1,m20', '2025-05-05'),
(96, 'Lexus UX 300e', 'lexus-ux-300e-96', 4, 4, 'Mẫu xe Lexus UX 300e thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2500000000.00', 'hinhsp_(96).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2250000000.00', 'Xe hạng sang Lexus UX 300e.', 'car,luxury,lexus,cat4,m21', '2025-05-14'),
(97, 'Mercedes-Benz C 300 AMG', 'mercedes-benz-c-300-amg-97', 1, 1, 'Mẫu xe Mercedes-Benz C 300 AMG thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2700000000.00', 'hinhsp_(97).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2484000000.00', 'Xe hạng sang Mercedes-Benz C 300 AMG.', 'car,luxury,mercedes-benz,cat1,m22', '2025-05-23'),
(98, 'BMW X5 M', 'bmw-x5-m-98', 2, 2, 'Mẫu xe BMW X5 M thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '9500000000.00', 'hinhsp_(98).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '8930000000.00', 'Xe hạng sang BMW X5 M.', 'car,luxury,bmw,cat2,m23', '2025-06-01'),
(99, 'Audi A6 allroad', 'audi-a6-allroad-99', 1, 3, 'Mẫu xe Audi A6 allroad thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '4200000000.00', 'hinhsp_(99).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '3990000000.00', 'Xe hạng sang Audi A6 allroad.', 'car,luxury,audi,cat1,m24', '2025-06-10'),
(100, 'Lexus ES 250', 'lexus-es-250-100', 1, 4, 'Mẫu xe Lexus ES 250 thuộc phân khúc cao cấp. Giá trong bảng là giá tham khảo (VNĐ).', '2400000000.00', 'hinhsp_(100).jpg', 0, 1, '2026-01-23 01:33:11', '2026-01-23 01:33:11', 0, '2112000000.00', 'Xe hạng sang Lexus ES 250.', 'car,luxury,lexus,cat1,m25', '2025-06-19');

-- --------------------------------------------------------

--
-- Table structure for table `haithanh_users`
--

CREATE TABLE `haithanh_users` (
  `user_id` int NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fullname` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `avatar` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pass` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint(1) DEFAULT '1',
  `trash` tinyint(1) DEFAULT '0',
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `user_type` enum('user','admin') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'user',
  `admin_level` tinyint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haithanh_users`
--

INSERT INTO `haithanh_users` (`user_id`, `username`, `fullname`, `avatar`, `pass`, `status`, `trash`, `email`, `user_type`, `admin_level`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Hai Thanh Admin', NULL, '$2y$10$B3ewcJ.uq/eYAp0p.8kEV.k13W8GaOhQx1xiXs7x/02rDt2hm5D2e', 1, 0, 'admin@local.test', 'user', 1, '2026-01-23 01:33:11', '2026-01-25 09:23:50'),
(3, 'haithanh', 'ngtrhaithanh', NULL, '$2y$10$MWEvA1zBS6rK9LBULaY/zu/.txPhjnyaDdCA258H48E0z1f85BBDm', 1, 0, 'ngtrhaithanh123@gmail.com', 'admin', NULL, '2026-01-23 02:03:40', '2026-01-25 09:25:58');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type_id` int NOT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `type_id`, `summary`, `content`, `image`, `status`, `created_at`) VALUES
(1, 'Top 5 sedan hạng sang đáng mua', 'top-5-sedan-hang-sang', 2, 'Tổng hợp 5 mẫu sedan cao cấp nổi bật.', 'Bài viết tổng hợp các mẫu sedan hạng sang, tiêu chí chọn xe và mức giá tham khảo.', 'news_1.jpg', 1, '2026-01-23 01:33:11'),
(2, 'Giảm giá dịch vụ bảo dưỡng tháng này', 'giam-gia-bao-duong', 1, 'Ưu đãi bảo dưỡng định kỳ.', 'Áp dụng cho khách hàng đặt lịch trong tháng, ưu đãi tuỳ hãng.', 'news_2.jpg', 1, '2026-01-23 01:33:11'),
(3, 'Thị trường xe điện: xu hướng 2025', 'thi-truong-xe-dien-2025', 3, 'Tổng quan xe điện và hạ tầng sạc.', 'Phân tích xu hướng thị trường xe điện và gợi ý lựa chọn theo nhu cầu.', 'news_3.jpg', 1, '2026-01-23 01:33:11');

-- --------------------------------------------------------

--
-- Table structure for table `news_types`
--

CREATE TABLE `news_types` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news_types`
--

INSERT INTO `news_types` (`id`, `name`, `slug`, `status`) VALUES
(1, 'Khuyến mãi', 'khuyen-mai', 1),
(2, 'Đánh giá xe', 'danh-gia-xe', 1),
(3, 'Tin thị trường', 'tin-thi-truong', 1),
(4, 'Mẹo sử dụng', 'meo-su-dung', 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_cart_total`
-- (See below for the actual view)
--
CREATE TABLE `v_cart_total` (
`user_id` int
,`cart_id` int
,`total_money` decimal(47,2)
);

-- --------------------------------------------------------

--
-- Structure for view `v_cart_total`
--
DROP TABLE IF EXISTS `v_cart_total`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_cart_total`  AS SELECT `c`.`user_id` AS `user_id`, `c`.`cart_id` AS `cart_id`, coalesce(sum((`ci`.`quantity` * `ci`.`unit_price`)),0) AS `total_money` FROM (`haithanh_carts` `c` left join `haithanh_cart_items` `ci` on((`ci`.`cart_id` = `c`.`cart_id`))) GROUP BY `c`.`user_id`, `c`.`cart_id``cart_id`  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `haithanh_brands`
--
ALTER TABLE `haithanh_brands`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `haithanh_carts`
--
ALTER TABLE `haithanh_carts`
  ADD PRIMARY KEY (`cart_id`),
  ADD UNIQUE KEY `uq_cart_user` (`user_id`);

--
-- Indexes for table `haithanh_cart_items`
--
ALTER TABLE `haithanh_cart_items`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD UNIQUE KEY `uq_cart_product` (`cart_id`,`product_id`),
  ADD KEY `idx_cart_id` (`cart_id`),
  ADD KEY `idx_product_id` (`product_id`);

--
-- Indexes for table `haithanh_categories`
--
ALTER TABLE `haithanh_categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `haithanh_orders`
--
ALTER TABLE `haithanh_orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `idx_orders_user` (`user_id`),
  ADD KEY `idx_orders_status` (`status`);

--
-- Indexes for table `haithanh_order_items`
--
ALTER TABLE `haithanh_order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `idx_order_items_order` (`order_id`),
  ADD KEY `idx_order_items_product` (`product_id`);

--
-- Indexes for table `haithanh_pages`
--
ALTER TABLE `haithanh_pages`
  ADD PRIMARY KEY (`page_id`),
  ADD KEY `idx_created_by` (`created_by`);

--
-- Indexes for table `haithanh_products`
--
ALTER TABLE `haithanh_products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `idx_cat_id` (`cat_id`),
  ADD KEY `idx_brand_id` (`brand_id`);

--
-- Indexes for table `haithanh_users`
--
ALTER TABLE `haithanh_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_type_id` (`type_id`);

--
-- Indexes for table `news_types`
--
ALTER TABLE `news_types`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `haithanh_brands`
--
ALTER TABLE `haithanh_brands`
  MODIFY `brand_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `haithanh_carts`
--
ALTER TABLE `haithanh_carts`
  MODIFY `cart_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `haithanh_cart_items`
--
ALTER TABLE `haithanh_cart_items`
  MODIFY `cart_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `haithanh_categories`
--
ALTER TABLE `haithanh_categories`
  MODIFY `cat_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `haithanh_orders`
--
ALTER TABLE `haithanh_orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `haithanh_order_items`
--
ALTER TABLE `haithanh_order_items`
  MODIFY `order_item_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `haithanh_pages`
--
ALTER TABLE `haithanh_pages`
  MODIFY `page_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `haithanh_products`
--
ALTER TABLE `haithanh_products`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `haithanh_users`
--
ALTER TABLE `haithanh_users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `news_types`
--
ALTER TABLE `news_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `haithanh_carts`
--
ALTER TABLE `haithanh_carts`
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `haithanh_users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `haithanh_cart_items`
--
ALTER TABLE `haithanh_cart_items`
  ADD CONSTRAINT `fk_cartitem_cart` FOREIGN KEY (`cart_id`) REFERENCES `haithanh_carts` (`cart_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cartitem_product` FOREIGN KEY (`product_id`) REFERENCES `haithanh_products` (`product_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `haithanh_orders`
--
ALTER TABLE `haithanh_orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `haithanh_users` (`user_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `haithanh_order_items`
--
ALTER TABLE `haithanh_order_items`
  ADD CONSTRAINT `fk_orderitem_order` FOREIGN KEY (`order_id`) REFERENCES `haithanh_orders` (`order_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orderitem_product` FOREIGN KEY (`product_id`) REFERENCES `haithanh_products` (`product_id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `haithanh_pages`
--
ALTER TABLE `haithanh_pages`
  ADD CONSTRAINT `fk_pages_users` FOREIGN KEY (`created_by`) REFERENCES `haithanh_users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `haithanh_products`
--
ALTER TABLE `haithanh_products`
  ADD CONSTRAINT `fk_products_brands` FOREIGN KEY (`brand_id`) REFERENCES `haithanh_brands` (`brand_id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_products_categories` FOREIGN KEY (`cat_id`) REFERENCES `haithanh_categories` (`cat_id`) ON UPDATE CASCADE;

--
-- Constraints for table `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `fk_news_types` FOREIGN KEY (`type_id`) REFERENCES `news_types` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
