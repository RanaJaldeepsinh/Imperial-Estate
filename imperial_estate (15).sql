-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 10, 2024 at 08:00 AM
-- Server version: 5.7.24
-- PHP Version: 7.2.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `imperial_estate`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `aid` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  PRIMARY KEY (`aid`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`aid`, `name`, `password`, `email`) VALUES
(1, 'Jaldeepsinh', '12345', 'rana@gmail.com'),
(2, 'Tirthrajsinh', '123456', 'zala@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `amenities`
--

DROP TABLE IF EXISTS `amenities`;
CREATE TABLE IF NOT EXISTS `amenities` (
  `amenityid` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `projectid` int(10) NOT NULL,
  `type` varchar(50) NOT NULL,
  `images` varchar(50) NOT NULL,
  PRIMARY KEY (`amenityid`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `amenities`
--

INSERT INTO `amenities` (`amenityid`, `name`, `projectid`, `type`, `images`) VALUES
(1, 'Swimming pool', 1, 'outdoor', 'gallery/fpool.jpg'),
(2, 'Garden', 1, 'outdoor', 'gallery/flatgarden.jpg'),
(3, 'Childrens Park', 1, 'outdoor', 'gallery/fchildrenpark.jfif'),
(4, 'Open air shower', 2, 'outdoor', 'gallery/vopenshower.jfif'),
(5, 'Sun Deck', 2, 'outdoor', 'gallery/villasundeck.jpg'),
(6, 'Gym', 2, 'indoor', 'gallery/villagym.jpg'),
(7, 'Game Rooms', 2, 'indoor', 'gallery/vgames.jpg'),
(8, 'Jogging tracks', 3, 'outdoor', 'gallery/sjogging.webp'),
(9, 'Event spaces', 3, 'indoor', 'gallery/seventspaces.jfif'),
(10, 'Gym', 3, 'indoor', 'gallery/sgym.webp'),
(11, 'Tennis', 3, 'outdoor', 'gallery/stennis.webp');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `bid` int(10) NOT NULL AUTO_INCREMENT,
  `propertyid` varchar(10) NOT NULL,
  `uid` int(10) NOT NULL,
  `bookingdate` date NOT NULL,
  `status` varchar(20) NOT NULL,
  `tokenpayment` int(10) NOT NULL,
  PRIMARY KEY (`bid`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`bid`, `propertyid`, `uid`, `bookingdate`, `status`, `tokenpayment`) VALUES
(1, '1', 17, '2023-01-12', 'Booked', 251000),
(2, '2', 25, '2023-09-10', 'Booked', 251000),
(4, '8', 21, '2021-09-30', 'Pending', 251000),
(5, '18', 30, '2024-01-27', 'Pending', 251000),
(6, '10', 24, '2022-04-07', 'Pending', 251000),
(7, '17', 35, '2023-02-27', 'Pending', 251000),
(8, '7', 20, '2022-08-13', 'Pending', 251000),
(9, '16', 19, '2021-03-11', 'Pending', 251000),
(23, '19', 23, '2024-10-09', 'Pending', 251000);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

DROP TABLE IF EXISTS `contact`;
CREATE TABLE IF NOT EXISTS `contact` (
  `contactid` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phonenumber` varchar(20) NOT NULL,
  `comments` varchar(50) NOT NULL,
  PRIMARY KEY (`contactid`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`contactid`, `name`, `email`, `phonenumber`, `comments`) VALUES
(8, 'Tanvi Reddy', 'tanvi@gmail.com', '9876587655', 'Interested in properties near the beach.'),
(7, 'Arjun Joshi', 'arjun@gmail.com', '9876576544', 'Seeking guidance on property investment.'),
(4, 'Aanya Verma', 'anya@gmail.com', '9876543211', 'Interested in buying a 2BHK apartment'),
(5, 'Karan Mehta', 'karan@gmail.com', '9876554322', 'Looking for properties..'),
(6, 'Sneha Iyer', 'sneha@gmail.com', '9876565433', 'Need information on commercial spaces..');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
CREATE TABLE IF NOT EXISTS `projects` (
  `projectid` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(50) NOT NULL,
  `location` varchar(50) NOT NULL,
  `map` mediumtext NOT NULL,
  `plan` mediumtext NOT NULL,
  `poster` varchar(50) NOT NULL,
  `images` varchar(50) NOT NULL,
  PRIMARY KEY (`projectid`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`projectid`, `title`, `location`, `map`, `plan`, `poster`, `images`) VALUES
(1, 'Elite Harmony', 'PJGR+8HF, Harbansh Bagh, Surendranagar.;', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3680.0655976668368!2d71.6388467746765!3d22.725803079383027!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39594178d5a4acff%3A0x17167f73b4196d03!2sElite%20Harmony!5e0!3m2!1sen!2sin!4v1727096090648!5m2!1sen!2sin\" width=\"300\" height=\"250\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>;    \r\n                        ', 'Type: (e.g., 2BHK, 3BHK,4BHK) Size: (e.g., 764 - 981 sq. ft.) Facilities: (e.g., Modern kitchen, Spacious living room, Balcony, etc.;', 'gallery/1.jpg', 'pdffolder/flats.pdf'),
(2, 'Exotic Villa', 'Dumas Beach,Surat', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3722.605997483659!2d72.71762717462249!3d21.088393080575912!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be053509b4ad18d%3A0x98fb7df233048e44!2sExotic%20Villa!5e0!3m2!1sen!2sin!4v1727164592478!5m2!1sen!2sin\" width=\"300\" height=\"250\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'Type (e.g., Luxury Villa), Size (e.g., 121 sq \r\nmt) a spacious bedroom, an expansive veranda for relaxation and a sparkling swimming pool.', 'gallery/2.jpg', 'pdffolder/villa.pdf'),
(3, 'Riveria Bunglows', 'Sarkhej,Ahemdebad', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3672.948057111299!2d72.36311257468553!3d22.988937479197364!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e99e5d3959b13%3A0x86ace1b2155df716!2sRiviera%20Lake%20View%20Green%20Bunglows!5e0!3m2!1sen!2sin!4v1727165106568!5m2!1sen!2sin\" width=\"300\" height=\"250\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'gallery/3.jpg', 'pdffolder/society.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

DROP TABLE IF EXISTS `properties`;
CREATE TABLE IF NOT EXISTS `properties` (
  `pid` int(10) NOT NULL AUTO_INCREMENT,
  `price` int(10) NOT NULL,
  `description` mediumtext NOT NULL,
  `location` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL,
  `projectid` int(10) NOT NULL,
  `propertytype` varchar(20) NOT NULL,
  PRIMARY KEY (`pid`)
) ENGINE=MyISAM AUTO_INCREMENT=40 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`pid`, `price`, `description`, `location`, `status`, `projectid`, `propertytype`) VALUES
(1, 3000000, '101, Beautiful 2-bedroom,2-bathroom home with hardwood floors,modern kitchen, and spacious balcony. ', 'Left corner.', 'available', 1, 'Flat'),
(2, 3500000, '102, Well-Designed 3-bedroom, 2-bathroom home with modern kitchen, and spacious backyard. Contemporary kitchen, Balcony, High-Quality Finishes', 'Center.', 'available', 1, 'Flat'),
(3, 5000000, '103, Mordern 4 well-lit bedrooms, 3-bathroom, dining room, modern kitchen, and Guest room.', 'Right corner.', 'available', 1, 'Flat'),
(4, 3000000, '104, Beautiful 2-bedroom,2-bathroom home with hardwood floors,modern kitchen, and spacious balcony.', 'Left corner.', 'available', 1, 'Flat'),
(5, 3500000, '105, Well-Designed 3-bedroom, 2-bathroom home with modern kitchen, and spacious backyard. Contemporary kitchen, Balcony, High-Quality Finishes', 'Center.', 'available', 1, 'Flat'),
(6, 5000000, '106, Mordern 4 well-lit bedrooms, 3-bathroom, dining room, modern kitchen, and Guest room.', 'Right corner.', 'available', 1, 'Flat'),
(7, 3000000, '107, Beautiful 2-bedroom,2-bathroom home with hardwood floors,modern kitchen, and spacious balcony.', 'Left corner.', 'available', 1, 'Flat'),
(8, 3500000, '108, Well-Designed 3-bedroom, 2-bathroom home with modern kitchen, and spacious backyard. Contemporary kitchen, Balcony, High-Quality Finishes', 'Center.', 'available', 1, 'Flat'),
(9, 5000000, '109, Mordern 4 well-lit bedrooms, 3-bathroom, dining room, modern kitchen, and Guest room.', 'Right corner.', 'available', 1, 'Flat'),
(10, 3000000, '110, Beautiful 2-bedroom,2-bathroom home with hardwood floors,modern kitchen, and spacious balcony.', 'Left corner.', 'available', 1, 'Flat'),
(11, 3500000, '111,Well-Designed 3-bedroom, 2-bathroom home with modern kitchen, and spacious backyard. Contemporary kitchen, Balcony, High-Quality Finishes', 'Center.', 'available', 1, 'Flat'),
(12, 5000000, '112, Mordern 4 well-lit bedrooms, 3-bathroom, dining room, modern kitchen, and Guest room.', 'Right corner.', 'available', 1, 'Flat'),
(13, 3000000, '113, Beautiful 2-bedroom,2-bathroom home with hardwood floors,modern kitchen, and spacious balcony.', 'Left corner.', 'available', 1, 'Flat'),
(14, 3500000, '114, Well-Designed 3-bedroom, 2-bathroom home with modern kitchen, and spacious backyard. Contemporary kitchen, Balcony, High-Quality Finishes', 'Center.', 'available', 1, 'Flat'),
(15, 5000000, '115, Mordern 4 well-lit bedrooms, 3-bathroom, dining room, modern kitchen, and Guest room.', 'Right corner. ', 'available', 1, 'Flat'),
(16, 10000000, 'A1 , Leading out to a private veranda, swimming pool, open-air shower and sundeck, luxurious indoor-outdoor living.', 'Dumas Beach,Surat', 'available', 2, 'Beach pool villa'),
(17, 10000000, 'A2 ,Leading out to a private veranda, swimming pool, open-air shower and sundeck, luxurious indoor-outdoor living.', 'Dumas Beach,Surat', 'available', 2, 'Beach pool villa'),
(18, 10000000, 'A3 ,Leading out to a private veranda, swimming pool, open-air shower and sundeck, luxurious indoor-outdoor living.', 'Dumas Beach,Surat', 'available', 2, 'Beach pool villa'),
(19, 10000000, 'A4 ,Leading out to a private veranda, swimming pool, open-air shower and sundeck, luxurious indoor-outdoor living.', 'Dumas Beach,Surat', 'under construction', 2, 'Beach pool villa'),
(20, 10000000, 'A5 ,Leading out to a private veranda, swimming pool, open-air shower and sundeck, luxurious indoor-outdoor living.', 'Dumas Beach,Surat', 'under construction', 2, 'Beach pool villa'),
(21, 10000000, 'Bunglow -1 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(22, 10000000, 'Bunglow -2 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(23, 10000000, 'Bunglow -3 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(24, 10000000, 'Bunglow -4 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(25, 10000000, 'Bunglow -5 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(31, 10000000, 'Bunglow -6 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(32, 10000000, 'Bunglow -7 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(33, 10000000, 'Bunglow -8 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(34, 10000000, 'Bunglow -9 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House'),
(35, 10000000, 'Bunglow -10 ,This cozy 2BHK house includes a bright living room, a modern kitchen, and two comfortable bedrooms. The home also offers a well-designed layout with practical amenities and a welcoming atmosphere throughout.', 'sarkhej,ahmedabad', 'available', 3, 'House');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `rid` int(10) NOT NULL AUTO_INCREMENT,
  `pid` int(50) NOT NULL,
  `uid` int(10) NOT NULL,
  `rdate` date NOT NULL,
  `comments` mediumtext NOT NULL,
  `rating` int(2) NOT NULL,
  PRIMARY KEY (`rid`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`rid`, `pid`, `uid`, `rdate`, `comments`, `rating`) VALUES
(1, 17, 35, '2023-04-15', '\"We\'ve settled in nicely! The community is welcoming, and the local parks are a bonus.\"', 5),
(2, 1, 17, '2023-03-24', '\"We absolutely love our new home! The neighborhood is fantastic, and the amenities are top-notch.\"', 4),
(3, 23, 15, '2022-05-09', '\"The property is stunning! We couldn\'t have asked for a better place to start our life together.\"', 5),
(4, 2, 25, '2023-12-12', '\"The location is unbeatable! Close to everything we need, and the view is breathtaking.\"', 4),
(5, 8, 21, '2021-07-19', '\"Our new flat is perfect! Modern design, plenty of natural light, and so spacious.\"', 5),
(6, 10, 24, '2022-08-22', '\"We\'re thrilled with our purchase! The amenities are fantastic, especially the gym and pool.\"\r\n\r\n', 4),
(7, 18, 30, '2024-02-01', '\"The villa exceeded our expectations! Spacious, beautifully designed, and perfect for our family.\"\r\n\r\n', 5),
(8, 25, 32, '2024-10-05', '\"We were pleasantly surprised by the quality of the finishes. It feels very upscale!\"\r\n\r\n', 4),
(9, 7, 20, '2022-09-29', '\"Moving into this flat has been a dream! The balcony views are stunning.\"', 5),
(10, 16, 19, '2021-04-18', '\"Incredibly happy with our purchase! The layout is perfect, and the backyard is a dream.\"', 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `uid` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `cpassword` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `contactno` varchar(10) NOT NULL,
  `gender` varchar(50) NOT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=57 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `name`, `password`, `cpassword`, `email`, `contactno`, `gender`) VALUES
(15, 'Aarav Sharma	', '111', '111', 'aarav@gmail.com', '9898784565', 'male'),
(38, 'nirav', '123', '123', 'nirav@gmail.com', '9865456985', 'male'),
(39, 'Yash Patel', '123', '123', 'patel@gmail.com', '8975641323', 'Male'),
(19, 'Vihan Gupta', '331', '331', 'vihan@gmail.com', '9123645789', 'male'),
(18, 'Isha Patel', '212', '212', 'isha@gmail.com', '9451365785', 'female'),
(17, 'Raj Sharma	', '485', '485', 'raj@gmail.com', '9865784968', 'male'),
(16, 'Isha Patel', '212', '212', 'isha@gmail.com', '9451365785', 'female'),
(37, 'nirav', '123', '123', 'nirav@gmail.com', '9865456985', 'male'),
(20, 'Ananya Verma', '645', '645', 'ananya@gmail.com', '9456878123', 'female'),
(21, 'Arjun Reddy	', '897', '897', 'arjun@gmail.com', '9364785621', 'male'),
(22, 'Priya Nair	', '364', '364', 'priya@gmail.com', '9214562145', 'female'),
(23, 'Kabir Mehta	', '963', '963', 'kabir@gmail.com', '9457856451', 'male'),
(24, 'Sneha Joshi	', '283', '283', 'sneha@gmail.com', '9787974512', 'female'),
(25, 'Aditya Singh', '898', '898', 'aditya@gmail.com', '9889123625', 'male'),
(26, 'Neha Kapoor	', '555', '555', 'neha@gmail.com', '9125496969', 'female'),
(27, 'Karan Joshi	', '566', '566', 'karan@gmail.com', '9654784565', 'male'),
(28, 'Priya Nair	', '364', '364', 'priya@gmail.com', '9214562145', 'female'),
(29, 'Kabir Mehta	', '963', '963', 'kabir@gmail.com', '9457856451', 'male'),
(30, 'Jhanviba Rana	', '387', '387', 'jhanviba@gmail.com', '9787354925', 'female'),
(31, 'Aditya Singh', '898', '898', 'aditya@gmail.com', '9889123625', 'male'),
(32, 'Neha Kapoor	', '555', '555', 'neha@gmail.com', '9125496969', 'female'),
(33, 'Karan Joshi	', '566', '566', 'karan@gmail.com', '9654784565', 'male'),
(34, 'Aditi Bhatia	', '787', '787', 'aditi@gmail.com', '9787878787', 'female'),
(35, 'Ravi Gupta	', '946', '946', 'ravi@gmail.com', '9363645781', 'male');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
