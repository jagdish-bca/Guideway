-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 09, 2026 at 06:20 PM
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
-- Database: `guideway`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `city` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `fname`, `password`, `email`, `city`, `phone`, `role`) VALUES
(1, 'admin', '$2y$10$kULhQv0TG9zFavX3H7Aaoui.5qhRjcPm3bUFCR43kOgw6E94Y8TKK', 'admintms@gmail.com', 'Honnavar', '8971046276', 'admin'),
(2, 'Ganesh', '$2y$10$otyIH3/xVlCEUqc3AxS8QelSSMMVkELWVyNTcZ/1gj9y0./ECI9F.', 'ganeshravinaik2001@gmail.com', 'Honnavar', '8971046276', 'user'),
(3, 'Aditya', '$2y$10$DofFcbIK5q8Q/t8W0QicxuquxI0c.uoyF4eiIG67RDWMo9KwoKMiG', 'adityag45@gmail.com', 'Manglore', '8574968283', 'user'),
(4, 'Kiran', 'AJkiran1', 'kiranaj56@gmail.com', 'Honnavar', '7586949199', 'user'),
(5, 'Prasad', 'Pra23444', 'prasad24@gmail.com', 'Honnavar', '7485961256', 'user'),
(6, 'Mahesh', 'Mahi1233', 'maheshmm@gmail.com', 'Kumta', '9978488656', 'user'),
(7, 'praewsh', '$2y$10$LY.3c/ey1uxBMB1BZZN2W.XTCLQqx.mZGnYyg9ieMcZ0N2.1YzNo6', 'prawesh', 'Kathmandu', '1234567890', 'user'),
(8, 'Bishal', '$2y$10$VWtnzNcrEIfgpdjbPag7f.JYrzBI9sttcyv9KXwwg2EEbkH8aGclS', 'bashant11@gmail.com', 'Kathmandu', '1234567890', 'user'),
(9, 'Jagdish', '$2y$10$Rx/XNlx9HjIpQnHdjubCZ.ecYOz6RBrcKhaRPjjKiPrf4Ap9XokSm', 'jagdish2@gmail.com', 'Dhangadhi', '8765432123', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `feedbk` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `feedbk`) VALUES
(1, 'Ganesh', 'ganeshravinaik2001@gmail.com', 'Great website, very easy to use!'),
(2, 'Aditya', 'adityag45@gmail.com', 'I found the guide details very helpful.'),
(3, 'Kiran', 'kiranaj56@gmail.com', 'Booking hotels was very smooth.'),
(4, 'Prasad', 'prasad24@gmail.com', 'Could add more images of destinations.'),
(5, 'Mahesh', 'maheshmm@gmail.com', 'Loved the guides section, very informative.'),
(6, 'Nishchay', 'nishibhatt234@gmail.com', 'User interface is clean and simple.'),
(7, 'Ganesh Khadka', 'ganeshravinaik2001@gmail.com', 'good espreance');

-- --------------------------------------------------------

--
-- Table structure for table `guide`
--

CREATE TABLE `guide` (
  `gid` int(11) NOT NULL,
  `gname` varchar(50) NOT NULL,
  `gemail` varchar(100) NOT NULL,
  `gphone` varchar(15) NOT NULL,
  `gcity` varchar(50) NOT NULL,
  `gpickup_city` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guide`
--

INSERT INTO `guide` (`gid`, `gname`, `gemail`, `gphone`, `gcity`, `gpickup_city`) VALUES
(2, 'Sita Rana', 'sita.rana@gmail.com', '9845234567', 'Kathmandu', 'Pokhara'),
(3, 'Ramesh Koirala', 'ramesh.koirala@gmail.com', '9845345678', 'Sudurpaschim', 'Kathmandu'),
(4, 'Anita Gurung', 'anita.gurung@gmail.com', '9845456789', 'Sudurpaschim', 'Kathmandu'),
(5, 'Prakash Shrestha', 'prakash.shrestha@gmail.com', '9845567890', 'Karnali', 'Kathmandu'),
(6, 'Bikash Rai', 'bikash.rai@gmail.com', '9845678901', 'Lumbini', 'Kathmandu'),
(7, 'Maya Sharma', 'maya.sharma@gmail.com', '9845789012', 'Pokhara', 'Kathmandu'),
(8, 'Suman Bhandari', 'suman.bhandari@gmail.com', '9845890123', 'Koshi', 'Kathmandu'),
(9, 'Rita Tamang', 'rita.tamang@gmail.com', '9845901234', 'Gandaki', 'Kathmandu'),
(10, 'Binod Yadav', 'binod.yadav@gmail.com', '9845012345', 'Chitwan', 'Kathmandu'),
(11, 'Anil KC', 'anil.kc@gmail.com', '9845123098', 'Sagarmatha', 'Kathmandu'),
(12, 'Nisha Thapa', 'nisha.thapa@gmail.com', '9845123099', 'Janaki', 'Kathmandu'),
(13, 'Rajesh Lama', 'rajesh.lama@gmail.com', '9845123100', 'Pokhara', 'Kathmandu'),
(14, 'Sabita Rai', 'sabita.rai@gmail.com', '9845123101', 'Gandaki', 'Kathmandu');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `hid` int(11) NOT NULL,
  `hname` varchar(100) NOT NULL,
  `hphone` varchar(15) NOT NULL,
  `hcity` varchar(50) NOT NULL,
  `hpickup_city` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`hid`, `hname`, `hphone`, `hcity`, `hpickup_city`) VALUES
(1, 'Kathmandu Grand Hotel', '9801122334', 'Kathmandu', 'Kathmandu'),
(2, 'Everest View Lodge', '9812345678', 'Kathmandu', 'kathmandu'),
(3, 'Sudurpaschim Retreat', '9856677889', 'Sudurpaschim', 'kathmandu'),
(4, 'Karnali Riverside Inn', '9865544332', 'Karnali', 'Lumbini'),
(5, 'Lumbini Peace Hotel', '9844112233', 'Lumbini', 'Janakpur'),
(6, 'Pokhara Lakeside Resort', '9811223344', 'Pokhara', 'Kathmandu'),
(7, 'Mountain View Hotel', '9822334455', 'Pokhara', 'Kathmandu'),
(8, 'Devotee', '9811224456', 'Sudurpaschim', 'Kathmandu');

-- --------------------------------------------------------

--
-- Table structure for table `information`
--

CREATE TABLE `information` (
  `id` int(11) NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pdescription` text NOT NULL,
  `pi_main` varchar(255) NOT NULL,
  `pi1` varchar(255) DEFAULT NULL,
  `pi2` varchar(255) DEFAULT NULL,
  `pi3` varchar(255) DEFAULT NULL,
  `package_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `information`
--

INSERT INTO `information` (`id`, `pname`, `pdescription`, `pi_main`, `pi1`, `pi2`, `pi3`, `package_id`) VALUES
(1, 'Kathmandu', 'Shyambhunath, often called the Monkey Temple, is one of the oldest and most iconic religious sites in Kathmandu, Nepal. Perched atop a hill in the Kathmandu Valley, it offers panoramic views of the city. The site is sacred to both Buddhists and Hindus and is believed to date back over 2,000 years. The main feature of Shyambhunath is its massive white stupa with a golden spire, adorned with the all-seeing eyes of Buddha painted on all four sides. Pilgrims and tourists walk around the stupa clockwise, spinning prayer wheels and offering prayers. The complex also includes shrines, temples, and smaller stupas, and it is famous for the playful monkeys that inhabit the hill, hence the nickname Monkey Temple. Kathmandu Durbar Square is the historic heart of Kathmandu city and a UNESCO World Heritage Site. It served as the royal palace complex of the former Kathmandu Kingdom and is surrounded by courtyards, temples, and historic buildings that showcase exquisite Newar architecture.', 'images/destination/ktm2.jpg', 'images/destination/ktm1.jpg', 'images/destination/ktm3.jpg', 'images/destination/kalinchowk1.jpg', 1),
(2, 'Sudurpaschim', 'Bishimalika is a remote and culturally rich area in far western Nepal, known for its scenic hills, rivers, and dense forests. The region is home to traditional villages where local communities preserve their customs, festivals, and religious practices. Its temples and shrines attract pilgrims, while the surrounding natural trails offer excellent opportunities for trekking, hiking, and experiencing authentic rural Nepali life. Khaptad National Park spans several districts and protects diverse flora, fauna, and rare medicinal herbs. The area also holds great spiritual significance, as the legendary sage Khaptad Baba meditated here.', 'images/destination/badi1.jpg', 'images/destination/khaptad1.jpg', 'images/destination/khaptad2.jpg', 'images/destination/khaptad3.jpg', 2),
(3, 'Karnali', 'Rara is one of Nepal’s most famous natural treasures, located in Mugu District, Karnali Province. It is renowned for Rara Lake, the largest lake in Nepal, which lies at an altitude of about 2,990 meters. The lake is surrounded by snow-capped mountains, dense pine forests, and diverse wildlife, creating a breathtakingly serene landscape. Rara National Park protects this area, offering opportunities for trekking, bird watching, and exploring unique flora and fauna. Pachal Waterfall is located nearby and is celebrated for its cascading waters and natural charm.', 'images/destination/rara2.jpg', 'images/destination/rara1.jpg', 'images/destination/pachal1.jpg', 'images/destination/pachal2.jpg', 3),
(4, 'Lumbini', 'Lumbini is the birthplace of Lord Buddha, located in Rupandehi District, Lumbini Province of southern Nepal. It is a UNESCO World Heritage Site attracting pilgrims, tourists, and researchers worldwide. The area is home to sacred monuments, monasteries from various countries, and the beautiful Mayadevi Temple. Banke and Bardiya National Parks in Lumbini Province preserve wildlife including tigers, rhinos, and elephants.', 'images/destination/lumbini5.jpg', 'images/destination/lumbini3.jpg', 'images/destination/banki1.jpg', 'images/destination/banki1.jpg', 4),
(5, 'Pokhara', 'Pokhara, located in Kaski District, Gandaki Province, is one of Nepal’s most popular tourist destinations, known for its stunning natural beauty and adventure opportunities. The city is nestled at the base of the Himalayas, offering breathtaking views of peaks like Machhapuchhre and Annapurna. Fewa Tal (Phewa Lake) is famous for its calm waters and the Tal Barahi Temple on an island in the lake. The city offers trekking, paragliding, and cultural experiences.', 'images/destination/pokhara1.jpg', 'images/destination/pokhara2.jpg', 'images/destination/pokhara3.jpg', 'images/destination/palpa2.jpg', 5),
(6, 'Koshi', 'Koshi region offers scenic rivers, wildlife, and traditional culture. Ilam is a beautiful hill district in Koshi Province, known for lush green landscapes, tea gardens, and cool climate. The district offers peaceful atmosphere, diverse cultures, and traditional lifestyles, making it a favorite destination for nature lovers and travelers seeking tranquility.', 'images/destination/ilam2.jpg', 'images/destination/ilam1.jpg', 'images/destination/ilam3.jpg', 'images/destination/koshi1.jpg', 6),
(7, 'Gandaki', 'Gandaki province features hills, trekking routes, and ancient temples. Manakamana Temple in Gorkha District is a sacred pilgrimage site believed to fulfill the wishes of devotees. Annapurna Base Camp (ABC Camp) in Kaski District offers breathtaking panoramic views and is one of the most rewarding treks in the Himalayas.', 'images/destination/manakamana1.jpg', 'images/destination/manakamana2.jpg', 'images/destination/abc1.jpg', 'images/destination/abc3.jpg', 7),
(8, 'Chitwan', 'Chitwan is famous for wildlife safaris and natural reserves. Chitwan National Park, Nepal’s first national park, is a UNESCO World Heritage Site with diverse flora and fauna including tigers, rhinos, and elephants. Visitors can enjoy jungle safaris and experience local Tharu culture.', 'images/destination/chitwan1.jpg', 'images/destination/chitwan2.jpg', 'images/destination/Bardia1.jpg', 'images/destination/bardia3.jpg', 8),
(9, 'Sagarmatha', 'Sagarmatha region is home to the highest peaks, including Mount Everest. Sagarmatha National Park in Solukhumbu District is a UNESCO World Heritage Site with glaciers, alpine landscapes, and diverse flora and fauna. It is home to the Sherpa community and offers trekking through Everest Base Camp.', 'images/destination/sagarmatha1.jpg', 'images/destination/sagarmatha2.jpg', 'images/destination/sagarmatha3.jpg', 'images/destination/Sudurpaschim.jpg', 9),
(10, 'Janaki', 'Janaki Temple is a famous Hindu temple in Janakpur, Dhanusha District, Province No. 2. It is dedicated to Goddess Sita (Janaki), consort of Lord Rama. The temple is built in the Nauvari style with intricate carvings and red sandstone walls. Janakpur is steeped in mythological and cultural heritage.', 'images/destination/janaki4.jpg', 'images/destination/janaki3.jpg', 'images/destination/janaki2.jpg', 'images/destination/janaki1.jpg', 10),
(11, 'Birgunj', 'Birgunj is a major commercial city in Parsa District, Province No. 2, near the Indian border. It is called the \'Gateway to Nepal\', connecting the country with India. The city has bustling markets, warehouses, industries, and diverse cultural traditions.', 'images/destination/birgunj2.jpg', 'images/destination/birgunj1.jpg', 'images/destination/birgunj3.jpg', 'images/destination/bulbule1.jpg', 11),
(12, 'Bagmati', 'Pashupati Temple is one of Nepal’s most sacred Hindu temples, located in Kathmandu, Bagmati Province along the Bagmati River. Kalinchowk Bhagwati Temple is a scenic hilltop destination in Dolakha District, Bagmati Province, popular for trekking and panoramic mountain views.', 'images/destination/pa1.jpg', 'images/destination/pa2.jpg', 'images/destination/kalinchowk1.jpg', 'images/destination/kalinchowk2.jpg', 12);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `date_time` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `user`, `pass`, `date_time`) VALUES
(2, 'Ganesh', 'Gane1234', '2026-02-22 10:15:00'),
(3, 'Aditya', 'Adi12389', '2026-02-22 10:30:00'),
(4, 'Kiran', 'AJkiran1', '2026-02-22 10:45:00'),
(5, 'Prasad', 'Pra23444', '2026-02-22 11:00:00'),
(6, 'Mahesh', 'Mahi1233', '2026-02-22 11:15:00'),
(0, 'Ganesh', '', '2026-03-04 13:02:55'),
(0, 'admin', '', '2026-03-04 13:09:28');

-- --------------------------------------------------------

--
-- Table structure for table `places`
--

CREATE TABLE `places` (
  `pid` int(11) NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pcity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `places`
--

INSERT INTO `places` (`pid`, `pname`, `pcity`) VALUES
(1, 'Pashupatinath Temple', 'Kathmandu'),
(2, 'Badhi Malika', 'Sudurpaschim'),
(3, 'Rara Lake', 'Karnali'),
(4, 'Lumbini Garden', 'Lumbini'),
(5, 'Fewa Lake', 'Pokhara');

-- --------------------------------------------------------

--
-- Table structure for table `remember_tokens`
--

CREATE TABLE `remember_tokens` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_requests`
--

CREATE TABLE `user_requests` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_requests`
--
ALTER TABLE `user_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `remember_tokens`
--
ALTER TABLE `remember_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_requests`
--
ALTER TABLE `user_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
