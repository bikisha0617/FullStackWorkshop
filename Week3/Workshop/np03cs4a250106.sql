-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 01:35 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250106`
--

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Level` varchar(20) DEFAULT NULL,
  `DurationWeeks` int(11) DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `CourseName`, `Description`, `Level`, `DurationWeeks`, `ImagePath`) VALUES
(1, 'Introductory Programming And Problem Solving', 'Introductory Programming And Problem Solving introduces the fundamentals of programming and problem-solving,\r\n    covering basic programming concepts, control structures, loops, functions, and arrays. Develops logical thinking\r\n    and computational skills to design algorithms and create effective solutions to real-world problems.', 'Level 4', 12, 'assets/ipps.jpg'),
(2, 'Fundamentals of Computing', 'Fundamentals of Computing introduces the fundamental concepts of computing, covering computer hardware, software, 	   operating systems, data representation, computer networks, and information systems. Develops an understanding of\r\n    how computers work, process information, and support various applications in everyday life and modern technology.', 'Level 4', 12, 'assets/foc.jpg'),
(3, 'Internet Software Architecture', 'Internet Software Architecture explores the principles and technologies behind internet-based software systems, 	 covering web architecture, client-server models, HTTP protocols, web services, APIs, and application integration. 		Develops an understanding of how scalable, secure, and efficient web applications are designed, structured, and 	deployed.', 'Level 4', 12, 'assets/isa.jpg'),
(4, 'Concepts and Technologies of AI', 'Concepts and Technologies of AI introduces the fundamentals of Artificial Intelligence, covering machine learning, 	deep learning, natural language processing, robotics, and expert systems. Explores real-world applications, 		benefits, limitations, and ethical considerations of AI in everyday life and industries.', 'Level 5', 12, 'assets/ai.jpg'),
(5, 'Object-Oriented Design and Programming', 'Object-Oriented Design and Programming covers object-oriented programming principles, including classes, objects, 	   inheritance, polymorphism, encapsulation, and abstraction. Develops problem-solving and programming skills to 		create modular, reusable, maintainable, and efficient software applications.', 'Level 5', 12, 'assets/oodp.jpg'),
(6, 'Full Stack Development', 'Full Stack Development covers front-end and back-end web development, including UI design, client-side 			programming, server-side development, database management, API integration, and deployment. Develops practical 		skills to build responsive, dynamic, and fully functional web applications.', 'Level 5', 12, 'assets/fullstack.jpg');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseName` varchar(150)
,`ResourceTitle` varchar(150)
);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `ResourceTitle` varchar(150) NOT NULL,
  `ResourceType` varchar(50) DEFAULT NULL,
  `ResourceURL` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `CourseID`, `ResourceTitle`, `ResourceType`, `ResourceURL`, `Description`) VALUES
(1, 1, 'Python Programming Basics', 'Website', 'https://www.w3schools.com/python/', 'Learn basic Python programming concepts.'),
(2, 1, 'Python Tutorial', 'Documentation', 'https://docs.python.org/3/tutorial/', 'Learn Python programming through the official tutorial.'),
(3, 3, 'HTML and CSS Tutorial', 'Website', 'https://www.w3schools.com/', 'Learn the basics of web development.'),
(4, 3, 'JavaScript Guide', 'Documentation', 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide', 'Learn JavaScript programming concepts.'),
(5, 4, 'Introduction to Artificial Intelligence', 'Website', 'https://www.ibm.com/think/topics/artificial-intelligence', 'Understand artificial intelligence and its applications.'),
(6, 4, 'Machine Learning Basics', 'Website', 'https://www.ibm.com/think/topics/machine-learning', 'Learn the fundamentals of machine learning.'),
(7, 5, 'Java Programming Tutorial', 'Website', 'https://docs.oracle.com/javase/tutorial/', 'Learn object-oriented programming using Java.'),
(8, 5, 'Java Classes and Objects', 'Documentation', 'https://docs.oracle.com/javase/tutorial/java/javaOO/', 'Understand classes, objects and object-oriented concepts.'),
(9, 6, 'Full Stack Development Guide', 'Website', 'https://developer.mozilla.org/en-US/docs/Learn_web_development', 'Learn front-end and back-end web development.'),
(10, 6, 'SQL Tutorial', 'Website', 'https://www.w3schools.com/sql/', 'Learn database management and SQL queries.');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_CustomerOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_CustomerOrders` (
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250106`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`CourseName` AS `CourseName`, `r`.`ResourceTitle` AS `ResourceTitle` FROM (`Courses` `c` join `Resources` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_CustomerOrders`
--
DROP TABLE IF EXISTS `vw_CustomerOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250106`@`localhost` SQL SECURITY DEFINER VIEW `vw_CustomerOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `p`.`ProductName` AS `ProductName`, `o`.`OrderID` AS `OrderID`, `cp`.`PhoneNumber` AS `PhoneNumber` FROM (((`Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`o`.`ProductID` = `p`.`ProductID`)) join `CustomerPhones` `cp` on(`cp`.`PhoneNumber` = `c`.`CustomerID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `Resources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
