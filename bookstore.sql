-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2025 at 06:31 PM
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
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `Book_ID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Genre` varchar(100) DEFAULT NULL,
  `ISBN` varchar(50) NOT NULL,
  `Author` text NOT NULL,
  `Stock` int(11) DEFAULT 0,
  `YearPublished` year(4) NOT NULL,
  `PublicationCompany` varchar(255) NOT NULL,
  `Price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`Book_ID`, `Title`, `Genre`, `ISBN`, `Author`, `Stock`, `YearPublished`, `PublicationCompany`, `Price`) VALUES
(1, 'Science, Technology, And Society', 'Academic', '978-621-8148-05-5', 'Joseph T. Moraca & Nerissa B. Capili', 20, '2023', 'Earist Publication', 300.00),
(2, 'Understanding The Self', 'Academic', '978-971-821-804-4', 'Clarinda A. Reyes & Eric G. Claudio', 20, '2018', 'Mutya Publishing House', 350.00),
(3, 'Ikigai', 'Purpose in Life', '978-0143130727', 'Héctor García, Francesc Miralles', 50, '2017', 'Penguin Random House', 500.00),
(4, 'Atomic Habits', 'Self-help', '978-0735211292', 'James Clear', 50, '2018', 'Penguin Random House', 850.00),
(5, 'Rich Dad Poor Dad', 'Personal Finance, Self-help', '0-446-67745-0', 'Robert Kiyosaki', 25, '2000', 'Warner Books', 720.00),
(6, 'Essentials of Data Structure', 'Academic', '978-621-8148-01-7', 'Hazel F. Anuncio & Merlita C. Latip', 30, '2019', 'Earist Publication', 350.00),
(7, 'Presence', 'Self-awareness', '978-0316256582', 'Amy Cuddy', 10, '2015', 'Little, Brown and Company', 780.00),
(8, 'Art Appreciation', 'Academic', '978-621-8148-09-3', 'Virgel E. Diamante', 100, '2015', 'Cisne Printing Service', 380.00),
(9, 'Panitikan ng Pilipinas', 'Academic', '978-0-798-40615-7', 'Dennis P. Mangubat', 75, '2024', 'Cisne Printing Service', 300.00),
(10, 'Discrete Mathematics', 'Academic', '978-621-8425-01-9', 'Jovelyn W. Fajardo & Melody L. Gabas', 25, '2024', 'Printmasters Publishing', 400.00),
(11, 'The Power of Now', 'Self-help, Mindfulness', '978-1577314806', 'Eckhart Tolle', 30, '2004', 'New World Library', 950.00),
(12, 'Grit: The Power of Passion and Perseverance', 'Self-help, Psychology', '978-1501111105', 'Angela Duckworth', 40, '2016', 'Scribner', 880.00),
(13, 'The Art of Thinking Clearly', 'Self-awareness, Decision-making', '978-0062219695', 'Rolf Dobelli', 35, '2013', 'Harper', 790.00),
(14, 'Introduction to Algorithms', 'Academic, Computer Science', '978-0262033848', 'Thomas H. Cormen et al.', 15, '2009', 'MIT Press', 400.00),
(15, 'The Design of Everyday Things', 'Academic, Design, Psychology', '978-0465050659', 'Don Norman', 20, '2013', 'Basic Books', 850.00);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Customer_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `PhoneNumber` varchar(13) NOT NULL,
  `DateOfBirth` date NOT NULL,
  `Age` int(11) GENERATED ALWAYS AS (year(curdate()) - year(`DateOfBirth`)) VIRTUAL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `Employee_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Role` enum('Staff','Delivery Rider') NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `Order_ID` int(11) NOT NULL,
  `Customer_ID` int(11) DEFAULT NULL,
  `Book_ID` int(11) DEFAULT NULL,
  `Price` decimal(10,2) NOT NULL COMMENT 'Price in PHP',
  `Quantity` int(11) DEFAULT 1,
  `Bill` decimal(10,2) GENERATED ALWAYS AS (`Price` * `Quantity`) VIRTUAL,
  `DiscountType` varchar(100) DEFAULT NULL,
  `DiscountRate` decimal(5,2) DEFAULT NULL,
  `OrderDate` date NOT NULL,
  `OrderType` enum('Pooling','Standard','Priority') DEFAULT 'Standard',
  `DiscountAmount` decimal(10,2) GENERATED ALWAYS AS (`Bill` * (`DiscountRate` / 100)) VIRTUAL,
  `TotalAmount` decimal(10,2) GENERATED ALWAYS AS (`Bill` - `DiscountAmount`) VIRTUAL,
  `Status` enum('Pending','Preparing Your Order','Order is on the Way','Delivered') DEFAULT 'Pending',
  `Payment_Method` enum('Cash on Delivery','Gcash','Credit Card') DEFAULT 'Cash on Delivery',
  `Employee_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `Return_ID` int(11) NOT NULL,
  `Order_ID` int(11) DEFAULT NULL,
  `Book_ID` int(11) DEFAULT NULL,
  `Customer_ID` int(11) NOT NULL,
  `Reason` enum('Wrong Item','Damaged Item','Changed my mind') DEFAULT NULL,
  `Request_Date` datetime DEFAULT current_timestamp(),
  `Status` enum('Pending','Approved','Pick up is on the way','Rejected','Completed','Endorsed to Admin') DEFAULT 'Pending',
  `Employee_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`Book_ID`),
  ADD UNIQUE KEY `ISBN` (`ISBN`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Customer_ID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`Employee_ID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`Order_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`),
  ADD KEY `Book_ID` (`Book_ID`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`Return_ID`),
  ADD KEY `Order_ID` (`Order_ID`),
  ADD KEY `Book_ID` (`Book_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `Book_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Customer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `Employee_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `Order_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `Return_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`Customer_ID`) REFERENCES `customer` (`Customer_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`Book_ID`) REFERENCES `books` (`Book_ID`) ON DELETE SET NULL;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_ibfk_1` FOREIGN KEY (`Order_ID`) REFERENCES `orders` (`Order_ID`),
  ADD CONSTRAINT `returns_ibfk_2` FOREIGN KEY (`Book_ID`) REFERENCES `books` (`Book_ID`),
  ADD CONSTRAINT `returns_ibfk_3` FOREIGN KEY (`Customer_ID`) REFERENCES `customer` (`Customer_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
