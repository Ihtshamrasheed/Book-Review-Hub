-- This script will completely reset the 'book_review_hub' database.

-- Drop the database if it exists to ensure a clean slate.
DROP DATABASE IF EXISTS `book_review_hub`;

-- Create the database with specified character set and collation.
CREATE DATABASE `book_review_hub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Switch to the newly created database.
USE `book_review_hub`;

--
-- Table structure for `person`
--
CREATE TABLE `person` (
  `Person_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(50) NOT NULL,
  `Join_Date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Email` varchar(255) NOT NULL,
  `Role` tinyint(1) DEFAULT 0,
  `Password` varchar(255) NOT NULL,
  PRIMARY KEY (`Person_ID`),
  UNIQUE KEY `Email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert sample users with hashed passwords
-- Admin User: ali@vu.com / Password: admin123
-- Regular User: ihtsham@vu.com / Password: user123
INSERT INTO `person` (`Person_ID`, `Username`, `Email`, `Role`, `Password`) VALUES
(1, 'Ihtsham', 'ihtsham@vu.com', 0, '$2y$10$L0qC7feZ3yA.cvq4y9a43uJ.fS2yM9i1rG8p2.J.a3w4.s6.k8.C2'),
(14, 'Ali G (Admin)', 'ali@vu.com', 1, '$2y$10$Z3g7X8wA.s6t9yA.z7v9B.eN4xR.o5tP.q8rT.u1wX.y2.z3A.b4C');

--
-- Table structure for `book`
--
CREATE TABLE `book` (
  `Book_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Title` varchar(255) NOT NULL,
  `Author` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Cover_Image` varchar(500) DEFAULT NULL,
  `Curr_Rating` float DEFAULT NULL,
  `Rating_User_Count` int(11) DEFAULT 0,
  PRIMARY KEY (`Book_ID`),
  KEY `idx_title` (`Title`),
  KEY `idx_author` (`Author`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for `rating`
--
CREATE TABLE `rating` (
  `Person_ID` int(11) NOT NULL,
  `Book_ID` int(11) NOT NULL,
  `Rating` int(11) NOT NULL,
  PRIMARY KEY (`Person_ID`, `Book_ID`),
  CONSTRAINT `fk_rating_person` FOREIGN KEY (`Person_ID`) REFERENCES `person` (`Person_ID`) ON DELETE CASCADE,
  CONSTRAINT `fk_rating_book` FOREIGN KEY (`Book_ID`) REFERENCES `book` (`Book_ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for `review`
--
CREATE TABLE `review` (
  `Review_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Person_ID` int(11) NOT NULL,
  `Book_ID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Content` text NOT NULL,
  `Contains_Spoilers` tinyint(1) NOT NULL DEFAULT 0,
  `Review_Date` timestamp NOT NULL DEFAULT current_timestamp(),
  `InDltProcess` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`Review_ID`),
  UNIQUE KEY `unique_review` (`Person_ID`, `Book_ID`),
  CONSTRAINT `fk_review_person` FOREIGN KEY (`Person_ID`) REFERENCES `person` (`Person_ID`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_book` FOREIGN KEY (`Book_ID`) REFERENCES `book` (`Book_ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for `wishlist`
--
CREATE TABLE `wishlist` (
  `Person_ID` int(11) NOT NULL,
  `Book_ID` int(11) NOT NULL,
  PRIMARY KEY (`Person_ID`, `Book_ID`),
  CONSTRAINT `fk_wishlist_person` FOREIGN KEY (`Person_ID`) REFERENCES `person` (`Person_ID`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_book` FOREIGN KEY (`Book_ID`) REFERENCES `book` (`Book_ID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;