-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2023 at 06:22 PM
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
-- Database: `clone_tracker`
--

-- --------------------------------------------------------

--
-- Table structure for table `brand_products`
--

CREATE TABLE `brand_products` (
  `Brand_ProductsID` varchar(10) NOT NULL,
  `CatogeryID` varchar(10) NOT NULL,
  `CompanyID` varchar(8) NOT NULL,
  `Number Of Products` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brand_products`
--

INSERT INTO `brand_products` (`Brand_ProductsID`, `CatogeryID`, `CompanyID`, `Number Of Products`) VALUES
('BPI1', 'CAT1', 'CID01', 1000),
('BPI10', 'CAT4', 'CID01', 300),
('BPI11', 'CAT4', 'CID02', 300),
('BPI12', 'CAT4', 'CID03', 400),
('BPI2', 'CAT1', 'CID02', 20000),
('BPI3', 'CAT1', 'CID03', 12000),
('BPI4', 'CAT1', 'CID04', 11500),
('BPI5', 'CAT2', 'CID01', 500),
('BPI6', 'CAT2', 'CID02', 2000),
('BPI7', 'CAT2', 'CID03', 800),
('BPI8', 'CAT3', 'CID01', 500),
('BPI9', 'CAT3', 'CID02', 1200);

-- --------------------------------------------------------

--
-- Table structure for table `catogery`
--

CREATE TABLE `catogery` (
  `CatogeryID` varchar(10) NOT NULL,
  `CatogeryName` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `catogery`
--

INSERT INTO `catogery` (`CatogeryID`, `CatogeryName`) VALUES
('CA01', 'Mobile Phone'),
('CAT1', 'Mobile Phone'),
('CAT2', 'Tab'),
('CAT3', 'Laptop'),
('CAT4', 'Smart Watch');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `CompanyID` varchar(8) NOT NULL,
  `CompanyName` varchar(80) NOT NULL,
  `Country` varchar(30) NOT NULL,
  `State` varchar(30) NOT NULL,
  `Distric` varchar(30) NOT NULL,
  `City` varchar(30) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `ContractNO` varchar(15) NOT NULL,
  `Email` varchar(45) NOT NULL,
  `ManufacturerID` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`CompanyID`, `CompanyName`, `Country`, `State`, `Distric`, `City`, `Address`, `ContractNO`, `Email`, `ManufacturerID`) VALUES
('CID01', 'Apple', 'United States of America', 'California', '-', 'Cupertino', 'One Apple Park Way, Cupertino, California, 95014', '408 9961010', 'myapple@gmail.com', 'M01'),
('CID02', 'Samsung', 'South Korea', 'Soul', 'South Soul', 'Ridgefield', 'Samsung,105 Challenger Rd., Ridgefield Park, NJ 07660-0511', '(800) 726-7864', 'samsung@gmail.com', 'M02'),
('CID03', 'Huawei', 'China', 'Guangdong', 'Longgang District', 'Shenzhen', 'Bantian, Huawei Base, Longgang District, Shenzhen, Guangdong, 518100', '86 75528780808', 'huawei@gmail.com', 'M03'),
('CID04', 'Nokia', 'Finland', 'Espoo', '-', 'Karkaari', 'Karakaari 7 02610 Espoo, Finland, FI-00045 ', '+358 10 4488 00', 'nokia@gmail.com', 'M04');

-- --------------------------------------------------------

--
-- Table structure for table `manufacturer`
--

CREATE TABLE `manufacturer` (
  `ManufacturerID` varchar(8) NOT NULL,
  `ManufacturerName` varchar(60) NOT NULL,
  `DOB` varchar(12) NOT NULL,
  `ContactNO` varchar(15) NOT NULL,
  `Email` varchar(45) NOT NULL,
  `Address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `manufacturer`
--

INSERT INTO `manufacturer` (`ManufacturerID`, `ManufacturerName`, `DOB`, `ContactNO`, `Email`, `Address`) VALUES
('M01', 'Jhon', '21/10/1968', '+68 254632147', 'Jhon@gmail.com', 'US'),
('M02', 'Mark', '12/12/1990', '+79 153478962', 'Mark@gmail.com', 'UK'),
('M03', 'Henry', '14/08/1970', '+55 453712263', 'Henry@gmail.com', 'US'),
('M04', 'Michello', '02/06/1985', '+68 213444755', 'Michello@gmail.com', 'China');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `ProductsID` varchar(15) NOT NULL,
  `SerialNO` varchar(80) NOT NULL,
  `Brand_ProductsID` varchar(10) NOT NULL,
  `Sold_States` varchar(30) NOT NULL,
  `ShopID` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`ProductsID`, `SerialNO`, `Brand_ProductsID`, `Sold_States`, `ShopID`) VALUES
('P1', 'A0001', 'BPI1', 'YES', 'SP01'),
('P10', 'A0010', 'BPI1', 'NO', 'SP02'),
('P11', 'S0001', 'BPI2', 'NO', 'SP01'),
('P12', 'S0002', 'BPI2', 'YES', 'SP01'),
('P13', 'S0003', 'BPI2', 'YES', 'SP01'),
('P14', 'S0004', 'BPI2', 'YES', 'SP01'),
('P15', 'S0005', 'BPI2', 'NO', 'SP01'),
('P16', 'S0006', 'BPI2', 'YES', 'SP02'),
('P17', 'S0007', 'BPI2', 'YES', 'SP02'),
('P18', 'S0008', 'BPI2', 'NO', 'SP02'),
('P19', 'S0009', 'BPI2', 'YES', 'SP02'),
('P2', 'A0002', 'BPI1', 'NO', 'SP01'),
('P20', 'S0010', 'BPI2', 'YES', 'SP02'),
('P21', 'H0001', 'BPI3', 'YES', 'SP01'),
('P22', 'H0002', 'BPI3', 'YES', 'SP01'),
('P23', 'H0003', 'BPI3', 'YES', 'SP01'),
('P24', 'H0004', 'BPI3', 'YES', 'SP02'),
('P25', 'H0005', 'BPI3', 'YES', 'SP02'),
('P26', 'H0006', 'BPI3', 'NO', 'SP02'),
('P27', 'N0007', 'BPI4', 'YES', 'SP01'),
('P28', 'N0008', 'BPI4', 'YES', 'SP01'),
('P29', 'N0009', 'BPI4', 'YES', 'SP02'),
('P3', 'A0003', 'BPI1', 'NO', 'SP01'),
('P30', 'N0010', 'BPI4', 'YES', 'SP02'),
('P31', 'A0011', 'BPI1', 'YES', 'SP01'),
('P32', 'A0012', 'BPI1', 'YES', 'SP01'),
('P33', 'A0013', 'BPI1', 'NO', 'SP02'),
('P34', 'A0014', 'BPI1', 'YES', 'SP02'),
('P35', 'S0011', 'BPI2', 'YES', 'SP01'),
('P36', 'S0012', 'BPI2', 'NO', 'SP01'),
('P37', 'S0013', 'BPI2', 'NO', 'SP01'),
('P38', 'S0014', 'BPI2', 'YES', 'SP02'),
('P39', 'S0015', 'BPI2', 'NO', 'SP02'),
('P4', 'A0004', 'BPI1', 'YES', 'SP01'),
('P40', 'S0016', 'BPI2', 'YES', 'SP02'),
('P41', 'H0007', 'BPI3', 'NO', 'SP01'),
('P42', 'H0008', 'BPI3', 'YES', 'SP01'),
('P43', 'H0009', 'BPI3', 'NO', 'SP02'),
('P44', 'H0010', 'BPI3', 'YES', 'SP02'),
('P45', 'A0015', 'BPI1', 'YES', 'SP01'),
('P46', 'A0016', 'BPI1', 'YES', 'SP01'),
('P47', 'A0017', 'BPI1', 'NO', 'SP01'),
('P48', 'A0018', 'BPI1', 'YES', 'SP02'),
('P49', 'A0019', 'BPI1', 'NO', 'SP02'),
('P5', 'A0005', 'BPI1', 'NO', 'SP01'),
('P50', 'A0020', 'BPI1', 'YES', 'SP02'),
('P51', 'S0017', 'BPI2', 'YES', 'SP01'),
('P52', 'S0018', 'BPI2', 'YES', 'SP01'),
('P53', 'S0019', 'BPI2', 'YES', 'SP01'),
('P54', 'S0020', 'BPI2', 'YES', 'SP02'),
('P55', 'S0021', 'BPI2', 'NO', 'SP02'),
('P56', 'S0022', 'BPI2', 'YES', 'SP02'),
('P57', 'A0021', 'BPI1', 'YES', 'SP01'),
('P58', 'A0022', 'BPI1', 'NO', 'SP01'),
('P59', 'A0023', 'BPI1', 'NO', 'SP02'),
('P6', 'A0006', 'BPI1', 'YES', 'SP02'),
('P60', 'A0024', 'BPI1', 'YES', 'SP02'),
('P61', 'S0023', 'BPI2', 'NO', 'SP01'),
('P62', 'S0024', 'BPI2', 'YES', 'SP01'),
('P63', 'S0025', 'BPI2', 'YES', 'SP02'),
('P64', 'S0026', 'BPI2', 'YES', 'SP02'),
('P65', 'H0011', 'BPI3', 'YES', 'SP01'),
('P66', 'H0012', 'BPI3', 'YES', 'SP01'),
('P67', 'H0013', 'BPI3', 'YES', 'SP02'),
('P68', 'H0014', 'BPI3', 'YES', 'SP02'),
('P7', 'A0007', 'BPI1', 'YES', 'SP02'),
('P8', 'A0008', 'BPI1', 'NO', 'SP02'),
('P9', 'A0009', 'BPI1', 'YES', 'SP02');

-- --------------------------------------------------------

--
-- Table structure for table `seller`
--

CREATE TABLE `seller` (
  `SellerID` varchar(8) NOT NULL,
  `NIC` varchar(12) NOT NULL,
  `SellerName` varchar(60) NOT NULL,
  `DOB` varchar(12) DEFAULT NULL,
  `ContactNo` varchar(15) NOT NULL,
  `Email` varchar(45) NOT NULL,
  `Address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seller`
--

INSERT INTO `seller` (`SellerID`, `NIC`, `SellerName`, `DOB`, `ContactNo`, `Email`, `Address`) VALUES
('SE01', '200000000001', 'Sample Seller 1', '20000101', '+94 700000001', 'seller1@example.com', 'Sample Address 1'),
('SE02', '200000000002', 'Sample Seller 2', '20000102', '+94 700000002', 'seller2@example.com', 'Sample Address 2');

-- --------------------------------------------------------

--
-- Table structure for table `shop`
--

CREATE TABLE `shop` (
  `ShopID` varchar(8) NOT NULL,
  `ShopName` varchar(60) NOT NULL,
  `Country` varchar(30) NOT NULL,
  `State` varchar(30) NOT NULL,
  `Distric` varchar(30) NOT NULL,
  `City` varchar(30) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `ContactNO` varchar(15) NOT NULL,
  `Email` varchar(45) NOT NULL,
  `SellerID` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop`
--

INSERT INTO `shop` (`ShopID`, `ShopName`, `Country`, `State`, `Distric`, `City`, `Address`, `ContactNO`, `Email`, `SellerID`) VALUES
('SP01', 'Asia House', 'China', 'Shanghi', 'Wuhan', 'Michin', 'Shanghi, China', '+65 675648922', 'Asiahouse@gmail.com', 'SE01'),
('SP02', 'Doctor Mobile', 'Sri lanka', 'Western', 'Colombo', 'Kollupitiya', 'Colombo, Sri lanka', '+94 342564735', 'Doctormobile@gmail.com', 'SE02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brand_products`
--
ALTER TABLE `brand_products`
  ADD PRIMARY KEY (`Brand_ProductsID`),
  ADD KEY `CatogeryID_idx` (`CatogeryID`),
  ADD KEY `CompanyID_idx` (`CompanyID`);

--
-- Indexes for table `catogery`
--
ALTER TABLE `catogery`
  ADD PRIMARY KEY (`CatogeryID`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`CompanyID`),
  ADD KEY `ManufacturerID_idx` (`ManufacturerID`);

--
-- Indexes for table `manufacturer`
--
ALTER TABLE `manufacturer`
  ADD PRIMARY KEY (`ManufacturerID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`ProductsID`),
  ADD KEY `Brand_ProductsID_idx` (`Brand_ProductsID`),
  ADD KEY `ShopID_idx` (`ShopID`);

--
-- Indexes for table `seller`
--
ALTER TABLE `seller`
  ADD PRIMARY KEY (`SellerID`,`NIC`);

--
-- Indexes for table `shop`
--
ALTER TABLE `shop`
  ADD PRIMARY KEY (`ShopID`),
  ADD KEY `SellerID_idx` (`SellerID`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `brand_products`
--
ALTER TABLE `brand_products`
  ADD CONSTRAINT `CatogeryID` FOREIGN KEY (`CatogeryID`) REFERENCES `catogery` (`CatogeryID`),
  ADD CONSTRAINT `CompanyID` FOREIGN KEY (`CompanyID`) REFERENCES `company` (`CompanyID`);

--
-- Constraints for table `company`
--
ALTER TABLE `company`
  ADD CONSTRAINT `ManufacturerID` FOREIGN KEY (`ManufacturerID`) REFERENCES `manufacturer` (`ManufacturerID`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `Brand_ProductsID` FOREIGN KEY (`Brand_ProductsID`) REFERENCES `brand_products` (`Brand_ProductsID`),
  ADD CONSTRAINT `ShopID` FOREIGN KEY (`ShopID`) REFERENCES `shop` (`ShopID`);

--
-- Constraints for table `shop`
--
ALTER TABLE `shop`
  ADD CONSTRAINT `SellerID` FOREIGN KEY (`SellerID`) REFERENCES `seller` (`SellerID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
