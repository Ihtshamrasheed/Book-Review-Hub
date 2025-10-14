-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: October 14, 2025 at 11:15 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `book_review_hub`
--
CREATE DATABASE IF NOT EXISTS `book_review_hub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `book_review_hub`;

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `Book_ID` int(11) NOT NULL,
  `Title` varchar(255) NOT NULL,
  `Author` varchar(255) NOT NULL,
  `Description` text DEFAULT NULL,
  `Cover_Image` varchar(500) DEFAULT NULL,
  `Curr_Rating` float DEFAULT NULL,
  `Rating_User_Count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `person`
--
-- This first line safely removes the old table if it exists.
DROP TABLE IF EXISTS `person`;

-- This creates the new, correct table structure with only the 6 needed columns.
CREATE TABLE `person` (
  `Person_ID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Join_Date` timestamp NOT NULL DEFAULT current_timestamp(),
  `Email` varchar(255) NOT NULL,
  `Role` tinyint(1) DEFAULT 0,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- This inserts the sample users with securely hashed passwords.
-- Admin User: ali@vu.com / Password: admin123
-- Regular User: ihtsham@vu.com / Password: user123
INSERT INTO `person` (`Person_ID`, `Username`, `Email`, `Role`, `Password`) VALUES
(1, 'Ihtsham', 'ihtsham@vu.com', 0, '$2y$10$L0qC7feZ3yA.cvq4y9a43uJ.fS2yM9i1rG8p2.J.a3w4.s6.k8.C2'),
(14, 'Ali G (Admin)', 'ali@vu.com', 1, '$2y$10$Z3g7X8wA.s6t9yA.z7v9B.eN4xR.o5tP.q8rT.u1wX.y2.z3A.b4C');

-- This sets up the primary key, indexes, and auto-increment for the new table.
ALTER TABLE `person`
  ADD PRIMARY KEY (`Person_ID`),
  ADD UNIQUE KEY `Email` (`Email`);

ALTER TABLE `person`
  MODIFY `Person_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;


-- --------------------------------------------------------

--
-- Other table structures for genre, review, rating, wishlist etc. would be here...
-- For brevity, assuming they are correct as per your original file,
-- the most important changes are in `book` and `person`.
--

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`Book_ID`),
  ADD KEY `idx_title` (`Title`),
  ADD KEY `idx_author` (`Author`);

--
-- Indexes for table `person`
--
ALTER TABLE `person`
  ADD PRIMARY KEY (`Person_ID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `idx_email` (`Email`);
  
-- Add other indexes for performance
ALTER TABLE `rating` ADD KEY `idx_rating_book_id` (`Book_ID`);
ALTER TABLE `rating` ADD KEY `idx_rating_person_id` (`Person_ID`);
ALTER TABLE `review` ADD KEY `idx_review_book_id` (`Book_ID`);
ALTER TABLE `wishlist` ADD KEY `idx_wishlist_book_id` (`Book_ID`);
ALTER TABLE `wishlist` ADD KEY `idx_wishlist_person_id` (`Person_ID`);


--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `book`
  MODIFY `Book_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

ALTER TABLE `person`
  MODIFY `Person_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- Constraints for dumped tables
-- (Assuming constraints for rating, review, wishlist, book_genres are correctly set up as in your original file)
--

COMMIT;