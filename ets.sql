-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2026 at 02:10 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;
--
-- Database: `ets_db`
--
-- --------------------------------------------------------
--
-- Table structure for table `administrators`
--
CREATE TABLE `administrators` (
    `AdminID` int(11) NOT NULL,
    `Name` varchar(100) NOT NULL,
    `Designation` varchar(100) NOT NULL,
    `Username` varchar(50) NOT NULL,
    `Email` varchar(100) NOT NULL,
    `Password` varchar(255) DEFAULT NULL,
    `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `administrators`
--
INSERT INTO `administrators` (
        `AdminID`,
        `Name`,
        `Designation`,
        `Username`,
        `Email`,
        `Password`,
        `CreatedAt`
    )
VALUES (
        5,
        'Super Admin',
        'Manager',
        'superadmin',
        'admin@test.com',
        'admin123',
        '2026-07-24 12:02:14'
    );
-- --------------------------------------------------------
--
-- Table structure for table `bookings`
--
CREATE TABLE `bookings` (
    `BookingID` int(11) NOT NULL,
    `CustomerID` int(11) NOT NULL,
    `EventID` int(11) NOT NULL,
    `CategoryID` int(11) NOT NULL,
    `Quantity` int(11) NOT NULL DEFAULT 1,
    `IsUsed` tinyint(1) DEFAULT 0,
    `UsedAt` datetime DEFAULT NULL,
    `TotalAmount` decimal(10, 2) DEFAULT NULL,
    `TicketCode` varchar(50) DEFAULT NULL,
    `BookingDate` timestamp NOT NULL DEFAULT current_timestamp(),
    `BookingStatus` enum('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    `PaymentStatus` enum('Pending', 'Paid', 'Verified') DEFAULT 'Pending',
    `Remarks` varchar(255) DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `bookings`
--
INSERT INTO `bookings` (
        `BookingID`,
        `CustomerID`,
        `EventID`,
        `CategoryID`,
        `Quantity`,
        `IsUsed`,
        `UsedAt`,
        `TotalAmount`,
        `TicketCode`,
        `BookingDate`,
        `BookingStatus`,
        `PaymentStatus`,
        `Remarks`
    )
VALUES (
        3,
        1,
        4,
        1,
        1,
        0,
        NULL,
        1000.00,
        'TKT-6A63741A260D8',
        '2026-07-24 14:18:02',
        '',
        '',
        'Booked 1 tickets for Regular'
    ),
    (
        19,
        1,
        2,
        13,
        1,
        0,
        NULL,
        NULL,
        NULL,
        '2026-07-24 19:14:40',
        '',
        '',
        'Code:TKT-6A63B9A0ACA64 | Qty:1 | Total:Ksh 0 | General Entry'
    ),
    (
        20,
        1,
        2,
        14,
        1,
        0,
        NULL,
        NULL,
        NULL,
        '2026-07-24 19:15:54',
        '',
        '',
        'Code:TKT-6A63B9EA2FF4E | Qty:1 | Total:Ksh 200 | Student Pass'
    ),
    (
        22,
        1,
        6,
        7,
        1,
        0,
        NULL,
        NULL,
        NULL,
        '2026-07-25 20:07:03',
        '',
        'Verified',
        'Code:TKT-6A651767BBC96 | Qty:1 | Total:Ksh 200 | Terrace'
    ),
    (
        24,
        1,
        2,
        15,
        1,
        0,
        NULL,
        NULL,
        NULL,
        '2026-07-26 15:11:39',
        '',
        'Verified',
        'Code:TKT-6A6623AB5AA5D | Qty:1 | Total:Ksh 15000 | Exhibitor Booth'
    ),
    (
        25,
        2,
        13,
        24,
        1,
        0,
        NULL,
        NULL,
        NULL,
        '2026-07-26 15:42:47',
        '',
        'Verified',
        'Code:TKT-6A662AF743A5F | Qty:1 | Total:Ksh 2000 | VVIP'
    );
-- --------------------------------------------------------
--
-- Table structure for table `customers`
--
CREATE TABLE `customers` (
    `CustomerID` int(11) NOT NULL,
    `FullName` varchar(150) NOT NULL,
    `DateOfBirth` date NOT NULL,
    `Gender` enum('Male', 'Female', 'Other') NOT NULL,
    `Email` varchar(150) NOT NULL,
    `PhoneNumber` varchar(20) NOT NULL,
    `Password` varchar(255) NOT NULL,
    `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp(),
    `otp_code` varchar(6) DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `customers`
--
INSERT INTO `customers` (
        `CustomerID`,
        `FullName`,
        `DateOfBirth`,
        `Gender`,
        `Email`,
        `PhoneNumber`,
        `Password`,
        `CreatedAt`,
        `otp_code`
    )
VALUES (
        1,
        'lance odo',
        '2001-02-24',
        'Male',
        'lanceodo4@gmail.com',
        '0797381808',
        '$2y$10$oS8VObwV7W2Om/S1Soh8Her772p9Thoaf9Fz1V.PKCZeBqjug6DBy',
        '2026-07-24 13:25:00',
        NULL
    ),
    (
        2,
        'Emmy liano',
        '2013-07-17',
        'Female',
        'lianoemmy@gmail.com',
        '0117292344',
        '$2y$10$XFKGDDDLHSu6iV/01AYatu6zZFAIMJW4F1E9jI10596drA7AwSeCe',
        '2026-07-26 15:40:30',
        NULL
    );
-- --------------------------------------------------------
--
-- Table structure for table `events`
--
CREATE TABLE `events` (
    `EventID` int(11) NOT NULL,
    `EventName` varchar(150) NOT NULL,
    `EventType` varchar(100) NOT NULL,
    `EventDate` datetime NOT NULL,
    `Status` enum('Active', 'Inactive') DEFAULT 'Active',
    `Venue` varchar(150) NOT NULL,
    `Description` text NOT NULL,
    `Image` varchar(255) DEFAULT NULL,
    `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `events`
--
INSERT INTO `events` (
        `EventID`,
        `EventName`,
        `EventType`,
        `EventDate`,
        `Status`,
        `Venue`,
        `Description`,
        `Image`,
        `CreatedAt`
    )
VALUES (
        1,
        'Nairobi Music Festival',
        'Concert',
        '2026-09-12 18:00:00',
        'Active',
        'Kasarani Stadium',
        '',
        NULL,
        '2026-07-24 09:51:52'
    ),
    (
        2,
        'Tech Innovate Expo 2026',
        'Exhibition',
        '2026-08-20 09:00:00',
        'Active',
        'KICC, Nairobi',
        '',
        NULL,
        '2026-07-24 09:51:52'
    ),
    (
        3,
        'National Football Finals',
        'Sports',
        '2026-10-05 15:00:00',
        'Active',
        'Nyayo Stadium',
        'Gor Mahia faces their rivals FC Leopards in highly anticipated Mashemeji Derby',
        NULL,
        '2026-07-24 09:51:52'
    ),
    (
        4,
        'Eldoret Music Fest',
        'Concert',
        '2026-09-15 18:00:00',
        'Active',
        'Eldoret Sports Club',
        'Live performances from top Kenyan artists. Gates open 4PM',
        NULL,
        '2026-07-24 09:59:33'
    ),
    (
        5,
        'Tech Expo Eldoret',
        'Expo',
        '2026-10-02 09:00:00',
        'Active',
        'Rivatex Hall',
        'Showcase of startups and tech companies. Free entry For Student (Carry Your School ID).\r\n',
        NULL,
        '2026-07-24 09:59:33'
    ),
    (
        6,
        'Gospel Night',
        'Church',
        '2026-11-20 16:00:00',
        'Active',
        'Kabras Showground',
        'Praise and worship night with guest choirs',
        NULL,
        '2026-07-24 09:59:33'
    ),
    (
        7,
        'Sol Fest',
        'Concert',
        '2026-08-30 16:00:00',
        'Active',
        'Eldoret Sports Club',
        'The biggest Sol Fest with top DJs and live performances. Come vibe!',
        NULL,
        '2026-07-24 10:01:17'
    ),
    (
        8,
        'Amapiano Fest',
        'Concert',
        '2026-09-20 18:00:00',
        'Active',
        'Kabras Showground',
        'Dance all night to the best Amapiano hits. Dress code: Amapiano wear',
        NULL,
        '2026-07-24 10:01:17'
    ),
    (
        9,
        'Football Match',
        'Sports',
        '2026-10-05 15:00:00',
        'Active',
        'Eldoret Municipal Stadium',
        'Eldoret FC vs Nairobi City Stars. Premier League Match',
        NULL,
        '2026-07-24 10:01:17'
    ),
    (
        10,
        'Basket ball',
        'Sports',
        '2026-07-24 05:09:00',
        'Inactive',
        'Nyayo Stadium',
        'Leage championship',
        'event_1784895020.jpg',
        '2026-07-24 12:10:20'
    ),
    (
        11,
        'Basket ball',
        'Sports',
        '2026-07-24 05:09:00',
        'Inactive',
        'Nyayo Stadium',
        'Leage championship',
        'event_1784895406.jpg',
        '2026-07-24 12:16:46'
    ),
    (
        12,
        'Summertides',
        'Concert',
        '2026-12-25 08:14:00',
        'Active',
        'Coastal Hotel, Kilifi County',
        'Experience the best coastal adventure',
        'event_1785078958.jpg',
        '2026-07-26 15:15:58'
    ),
    (
        13,
        'Summertides',
        'Concert',
        '2026-12-25 08:14:00',
        'Active',
        'Coastal Hotel, Kilifi County',
        'Experience the best coastal adventure',
        'event_1785078971.jpg',
        '2026-07-26 15:16:11'
    );
-- --------------------------------------------------------
--
-- Table structure for table `event_categories`
--
CREATE TABLE `event_categories` (
    `CategoryID` int(11) NOT NULL,
    `EventID` int(11) NOT NULL,
    `CategoryName` varchar(100) NOT NULL,
    `Price` decimal(10, 2) NOT NULL,
    `AvailableSeats` int(11) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `event_categories`
--
INSERT INTO `event_categories` (
        `CategoryID`,
        `EventID`,
        `CategoryName`,
        `Price`,
        `AvailableSeats`
    )
VALUES (1, 4, 'Regular', 1000.00, 498),
    (2, 4, 'VIP', 2500.00, 100),
    (3, 4, 'VVIP', 5000.00, 50),
    (4, 5, 'Early Bird', 800.00, 200),
    (5, 5, 'Regular', 1500.00, 400),
    (6, 5, 'VIP Table', 10000.00, 20),
    (7, 6, 'Terrace', 200.00, 999),
    (8, 6, 'VIP Stand', 500.00, 300),
    (9, 6, 'VVIP Pavilion', 1000.00, 100),
    (10, 1, 'Regular', 500.00, 300),
    (11, 1, 'VIP', 1500.00, 100),
    (12, 1, 'VVIP', 3000.00, 50),
    (13, 2, 'General Entry', 0.00, 997),
    (14, 2, 'Student Pass', 200.00, 497),
    (15, 2, 'Exhibitor Booth', 15000.00, 29),
    (16, 3, 'Regular', 300.00, 400),
    (17, 3, 'VIP', 800.00, 150),
    (18, 3, 'Front Row', 1200.00, 100),
    (19, 12, 'Regular', 500.00, 300),
    (20, 12, 'VIP', 1500.00, 100),
    (21, 12, 'VVIP', 2000.00, 50),
    (22, 13, 'Regular', 500.00, 300),
    (23, 13, 'VIP', 1500.00, 100),
    (24, 13, 'VVIP', 2000.00, 49);
-- --------------------------------------------------------
--
-- Table structure for table `payments`
--
CREATE TABLE `payments` (
    `PaymentID` int(11) NOT NULL,
    `BookingID` int(11) NOT NULL,
    `PaymentMethod` varchar(50) NOT NULL,
    `ReferenceCode` varchar(100) NOT NULL,
    `ProofFile` varchar(255) DEFAULT NULL,
    `AmountPaid` decimal(10, 2) NOT NULL,
    `PaymentDate` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `ticket_categories`
--
CREATE TABLE `ticket_categories` (
    `CategoryID` int(11) NOT NULL,
    `EventID` int(11) NOT NULL,
    `CategoryName` enum('Regular', 'VIP', 'VVIP') NOT NULL,
    `Price` decimal(10, 2) NOT NULL,
    `AvailableSlots` int(11) NOT NULL DEFAULT 0
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `ticket_categories`
--
INSERT INTO `ticket_categories` (
        `CategoryID`,
        `EventID`,
        `CategoryName`,
        `Price`,
        `AvailableSlots`
    )
VALUES (1, 1, 'Regular', 1500.00, 300),
    (2, 1, 'VIP', 3000.00, 100),
    (3, 1, 'VVIP', 6000.00, 30),
    (4, 2, 'Regular', 1000.00, 200),
    (5, 2, 'VIP', 2500.00, 60),
    (6, 3, 'Regular', 800.00, 400),
    (7, 3, 'VIP', 2000.00, 80);
-- --------------------------------------------------------
--
-- Table structure for table `verifications`
--
CREATE TABLE `verifications` (
    `VerificationID` int(11) NOT NULL,
    `BookingID` int(11) NOT NULL,
    `CustomerID` int(11) NOT NULL,
    `AdminID` int(11) NOT NULL,
    `VerificationStatus` enum('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    `VerificationDate` timestamp NOT NULL DEFAULT current_timestamp(),
    `Remarks` varchar(255) DEFAULT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Indexes for dumped tables
--
--
-- Indexes for table `administrators`
--
ALTER TABLE `administrators`
ADD PRIMARY KEY (`AdminID`),
    ADD UNIQUE KEY `Username` (`Username`),
    ADD UNIQUE KEY `Email` (`Email`);
--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
ADD PRIMARY KEY (`BookingID`),
    ADD UNIQUE KEY `TicketCode` (`TicketCode`),
    ADD KEY `CustomerID` (`CustomerID`),
    ADD KEY `EventID` (`EventID`),
    ADD KEY `bookings_ibfk_3` (`CategoryID`);
--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
ADD PRIMARY KEY (`CustomerID`),
    ADD UNIQUE KEY `Email` (`Email`);
--
-- Indexes for table `events`
--
ALTER TABLE `events`
ADD PRIMARY KEY (`EventID`);
--
-- Indexes for table `event_categories`
--
ALTER TABLE `event_categories`
ADD PRIMARY KEY (`CategoryID`);
--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
ADD PRIMARY KEY (`PaymentID`),
    ADD KEY `BookingID` (`BookingID`);
--
-- Indexes for table `ticket_categories`
--
ALTER TABLE `ticket_categories`
ADD PRIMARY KEY (`CategoryID`),
    ADD KEY `EventID` (`EventID`);
--
-- Indexes for table `verifications`
--
ALTER TABLE `verifications`
ADD PRIMARY KEY (`VerificationID`),
    ADD KEY `BookingID` (`BookingID`),
    ADD KEY `CustomerID` (`CustomerID`),
    ADD KEY `AdminID` (`AdminID`);
--
-- AUTO_INCREMENT for dumped tables
--
--
-- AUTO_INCREMENT for table `administrators`
--
ALTER TABLE `administrators`
MODIFY `AdminID` int(11) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 6;
--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
MODIFY `BookingID` int(11) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 26;
--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 3;
--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
MODIFY `EventID` int(11) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 14;
--
-- AUTO_INCREMENT for table `event_categories`
--
ALTER TABLE `event_categories`
MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 25;
--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `ticket_categories`
--
ALTER TABLE `ticket_categories`
MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT,
    AUTO_INCREMENT = 8;
--
-- AUTO_INCREMENT for table `verifications`
--
ALTER TABLE `verifications`
MODIFY `VerificationID` int(11) NOT NULL AUTO_INCREMENT;
--
-- Constraints for dumped tables
--
--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`) ON DELETE CASCADE,
    ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`EventID`) REFERENCES `events` (`EventID`) ON DELETE CASCADE,
    ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`CategoryID`) REFERENCES `event_categories` (`CategoryID`) ON DELETE CASCADE;
--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`BookingID`) REFERENCES `bookings` (`BookingID`) ON DELETE CASCADE;
--
-- Constraints for table `ticket_categories`
--
ALTER TABLE `ticket_categories`
ADD CONSTRAINT `ticket_categories_ibfk_1` FOREIGN KEY (`EventID`) REFERENCES `events` (`EventID`) ON DELETE CASCADE;
--
-- Constraints for table `verifications`
--
ALTER TABLE `verifications`
ADD CONSTRAINT `verifications_ibfk_1` FOREIGN KEY (`BookingID`) REFERENCES `bookings` (`BookingID`) ON DELETE CASCADE,
    ADD CONSTRAINT `verifications_ibfk_2` FOREIGN KEY (`CustomerID`) REFERENCES `customers` (`CustomerID`) ON DELETE CASCADE,
    ADD CONSTRAINT `verifications_ibfk_3` FOREIGN KEY (`AdminID`) REFERENCES `administrators` (`AdminID`);
COMMIT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;