-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 05, 2025 at 01:41 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `main_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `first_name`, `last_name`, `username`, `password`) VALUES
(1, 'Elimil', 'M.', 'eliot', '$2y$10$kggeKkIs6rEWf.p/6muJCOepa8zY4DcDU3CBZua8iNc9SBM3MMGym');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category` varchar(127) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category`) VALUES
(1, 'Senior Highschool Online Resources'),
(13, 'College Online Resources'),
(15, 'Contact Us'),
(17, 'About Us');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(10) UNSIGNED NOT NULL,
  `start` datetime NOT NULL,
  `end` datetime NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `start`, `end`, `title`, `content`, `category`) VALUES
(17, '2025-06-05 19:35:55', '2025-06-06 01:35:57', 'burat', '', ''),
(18, '2025-06-05 19:37:43', '2025-06-06 19:37:44', 'group 1 defense', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `grouping`
--

CREATE TABLE `grouping` (
  `id` int(11) NOT NULL,
  `group_number` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `post`
--

CREATE TABLE `post` (
  `post_id` int(11) NOT NULL,
  `post_title` varchar(127) NOT NULL,
  `post_text` text NOT NULL,
  `category` int(11) NOT NULL,
  `publish` int(2) NOT NULL DEFAULT 1,
  `cover_url` varchar(255) NOT NULL DEFAULT 'default.jpg',
  `crated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post`
--

INSERT INTO `post` (`post_id`, `post_title`, `post_text`, `category`, `publish`, `cover_url`, `crated_at`) VALUES
(24, 'Senior Highschool Online Resources', '<div><ul style=\"margin-top: 0px; margin-bottom: 1rem; font-family: \" century=\"\" gothic\";=\"\" font-size:=\"\" 14px;\"=\"\"><li style=\"position: relative; text-align: justify;\"><span style=\"position: relative; font-family: arial, helvetica, sans-serif; color: rgb(0, 0, 0);\"><span style=\"font-weight: bolder;\">Bibliomania:</span>&nbsp;free online literature with more than 2000 classic texts.&nbsp;<a href=\"http://www.bibliomania.com/\" style=\"color: rgb(0, 0, 0); text-decoration-line: none; background-color: transparent;\">http://www.bibliomania.com/</a></span></li><li style=\"position: relative; text-align: justify;\"><span style=\"position: relative; font-family: arial, helvetica, sans-serif; color: rgb(0, 0, 0);\"><span style=\"font-weight: bolder;\">Digital Book&nbsp;Index:&nbsp;</span>provide links to more than 139,000 full text digital books from more than 1800 commercial and non commercial publishers, universities and various private sites.&nbsp;<a href=\"http://www.digitalbookindex.org/about.htm\" style=\"color: rgb(0, 0, 0); text-decoration-line: none; background-color: transparent;\">http://www.digitalbookindex.org/about.htm</a></span></li><li style=\"position: relative; text-align: justify;\"><span style=\"position: relative; font-family: arial, helvetica, sans-serif; color: rgb(0, 0, 0);\"><span style=\"font-weight: bolder;\">E-books directory:</span>&nbsp;is a daily growing list of freely downloadable ebooks, documents and lecture notes found all over the internet. You can submit and promote your own ebooks, add comments on already posted books or just browse through the directory below and download anything you need.&nbsp;<a href=\"http://www.e-booksdirectory.com/\" style=\"color: rgb(0, 0, 0); text-decoration-line: none; background-color: transparent;\">http://www.e-booksdirectory.com/</a></span></li></ul></div>', 1, 1, 'COVER-683ab1e950a715.97617939.png', '2025-05-29 23:59:26'),
(25, 'College Online Resources', '<div><ul style=\"margin-top: 0px; margin-bottom: 1rem; font-family: \" century=\"\" gothic\";=\"\" font-size:=\"\" 14px;\"=\"\"><li style=\"position: relative; text-align: justify;\"><span style=\"position: relative; font-family: arial, helvetica, sans-serif;\"><span style=\"font-weight: bolder;\">American Educator</span><span style=\"font-weight: bolder;\">:</span>&nbsp;One of the most extensive journals currently available to web users, American Educator’s archive contains more than 70 quarterly publications dating back to 1977. While the journal has historically covered a diverse range of topics, most articles are devoted to three central themes: technology and innovation in the classroom, evaluative methods used by educators, and student outcome trends and strategies.<span style=\"position: relative; color: rgb(0, 0, 0);\">&nbsp;<a href=\"https://www.aft.org/ae\" style=\"color: rgb(0, 0, 0); text-decoration-line: none; background-color: transparent;\">https://www.aft.org/ae</a></span></span></li><li style=\"position: relative; text-align: justify;\"><span style=\"position: relative; font-family: arial, helvetica, sans-serif;\"><span style=\"font-weight: bolder;\">Asian Development Bank’s Evaluation Reports</span>– provides a full Catalogue of Evaluation Reports comprising of the following: Technical Assistance Performance Evaluation Reports, Project/Program Performance Evaluation Reports, Special Evaluation Studies, Assessments of Development Impact, Impact Evaluation Studies, Sector Assistance Program Evaluations, Country Assistance Program Evaluations, and Annual Evaluation Reports.&nbsp;<span style=\"position: relative; color: rgb(0, 0, 0);\"><a href=\"https://www.adb.org/site/evaluation/main\" style=\"color: rgb(0, 0, 0); text-decoration-line: none; background-color: transparent;\">https://www.adb.org/site/evaluation/main</a></span></span></li><li style=\"position: relative; text-align: justify;\"><span style=\"position: relative; font-family: arial, helvetica, sans-serif;\"><span style=\"font-weight: bolder;\">BioMed Central</span>– Committed to providing access to journals covering all areas of biology and medicine.&nbsp;<span style=\"position: relative; color: rgb(0, 0, 0);\"><a href=\"https://www.biomedcentral.com/\" style=\"color: rgb(0, 0, 0); text-decoration-line: none; background-color: transparent;\">https://www.biomedcentral.com/</a></span></span></li><li style=\"position: relative; text-align: justify;\"><span style=\"position: relative; font-family: arial, helvetica, sans-serif;\"><span style=\"font-weight: bolder;\">BMC Psychology</span>&nbsp;is an open access, peer-reviewed journal that considers manuscripts on all aspects of psychology, human behavior and the mind, including developmental, clinical, cognitive, experimental, health and social psychology, as well as personality and individual differences. The journal welcomes quantitative and qualitative research methods, including animal studies.&nbsp;<span style=\"position: relative; color: rgb(0, 0, 0);\"><a href=\"https://bmcpsychology.biomedcentral.com/\" style=\"color: rgb(0, 0, 0); text-decoration-line: none; background-color: transparent;\">https://bmcpsychology.biomedcentral.com/</a></span></span></li></ul></div>', 13, 1, 'COVER-683ab1e1d83479.85360281.png', '2025-05-29 23:59:44'),
(28, 'Contact Us', '<div><span style=\"font-size: 14px; text-indent: 30px; font-family: arial, helvetica, sans-serif;\"><span style=\"font-weight: bolder;\">CENTER FOR RESEARCH, PUBLICATION AND EXTENSION</span><br></span><span style=\"font-size: 14px; text-indent: 30px; font-family: arial, helvetica, sans-serif;\">Director: Cynthia R. Acosta, MAN<br>Second Floor, Saturnina De Leon Hall, Olivarez College<br>Dr. Arcadio Santos Avenue, San Dionisio, Parañaque City, Philippines<br>(632) 8260750 local 277<br></span><span style=\"font-size: 14px; text-indent: 30px; font-family: arial, helvetica, sans-serif;\">www.olivarezcollege.edu.ph<br>www.facebook.com/research.olivarez</span></div>', 15, 1, 'COVER-683ab1d860f533.27130988.png', '2025-05-31 15:35:08'),
(29, 'About Us', '<div><div><span style=\"font-size: 18px;\"><span style=\"font-weight: bolder;\"><span style=\"font-family: \" century=\"\" gothic\",=\"\" sans-serif;\"=\"\">Research</span></span></span></div><div><span style=\"font-family: arial, helvetica, sans-serif;\"><br>Olivarez College aims to carry out research and creative works of a consistently high international standard that contribute to the advancement of knowledge and understanding.</span></div></div><div><span style=\"font-family: arial, helvetica, sans-serif;\"><br></span></div><div><span style=\"font-family: arial, helvetica, sans-serif; font-size: 14px; text-align: justify; text-indent: 30px;\">The academic programs at Olivarez College are designed to produce outstanding professionals and cutting-edge researchers who are able to to address the challenging issues of our time. Such academic programs are dedicated to social and technological innovation and combine academic excellence with an entrepreneurial spirit by enabling the transfer of knowledge into the commercial domain, thus strengthening the links between the College and its community, as well as benefiting the wider society.</span><span style=\"font-family: arial, helvetica, sans-serif;\"></span></div>', 17, 1, 'COVER-683ab1c3dfb662.63851889.png', '2025-05-31 15:36:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fname`, `username`, `password`) VALUES
(7, 'eli', 'eliot', '$2y$10$ClHl/faPAyc73QwNpgeMQOc05n4.HFKoc5pd41umpJ7fvaWqBVk62'),
(12, 'makko', 'makko@gmail.com', '$2y$10$KYK3/f0LT.wxONQtCOFE1Ow4wUurJY7brPHvS5i/tkJ6c/dBGZnqW'),
(13, 'rj', 'rj@gmail.com', '$2y$10$HLpKbAjQCMOVDn60l2q0ye0KEr8v/3hpz1krk9GhtSkxmrpantF5S'),
(14, 'rjjj', 'rjj@gmail.com', '$2y$10$WqxWY/tmvRkT3NRzNhhaMuobhEEjjvn/1D.seXLJitrSfwJPwbbya'),
(15, 'r', 'r@gmail.com', '$2y$10$n0vgVHl8U2FRze8BN9SgOuK46FwGs2YKn5NF9n2mpYhz6IIbl2T2G');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grouping`
--
ALTER TABLE `grouping`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`post_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `grouping`
--
ALTER TABLE `grouping`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `post`
--
ALTER TABLE `post`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
