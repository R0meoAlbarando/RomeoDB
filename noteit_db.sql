-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 18, 2025 at 05:45 AM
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
-- Database: `noteit_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(100) NOT NULL,
  `content` text DEFAULT NULL,
  `is_favorite` tinyint(1) DEFAULT 0,
  `is_archived` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `title`, `content`, `is_favorite`, `is_archived`, `created_at`, `updated_at`, `archived`, `archived_at`) VALUES
(1, 2, 'Thomas Notes', '\"The fate of love is that it always seems too little or too much.\" ~ Amelia Barr', 0, 0, '2025-03-31 06:09:50', '2025-04-04 14:19:01', 0, NULL),
(2, 1, 'Romeo Notes', '“It’s not about money or connections.  It’s the willingness to outwork and outlearn everyone when it comes to your business.” – Mark Cuban', 0, 0, '2025-03-31 06:27:00', '2025-04-02 07:03:34', 0, NULL),
(3, 1, 'Romeo 2nd Notes', 'Love is composed of a single soul inhabiting two bodies.', 0, 0, '2025-03-31 06:40:19', '2025-04-20 07:22:22', 0, NULL),
(4, 1, 'Romeo 3rd Notes', 'Sweet sleep fell upon his eyelids, unwakeful, most pleasant, the nearest like death.', 1, 0, '2025-03-31 07:52:35', '2025-04-13 08:32:53', 0, NULL),
(5, 3, 'Mike Notes', '\"Keep your dreams alive. Understand to achieve anything requires faith and belief in yourself, vision, hard work, determination, and dedication. Remember all things are possible for those who believe.\" ~ Gail Devers', 0, 0, '2025-03-31 12:11:09', '2025-04-04 12:59:16', 0, NULL),
(6, 3, 'Mike 2nd Notes', '\"The ultimate measure of a man is not where he stands in moments of comfort and convenience, but where he stands at times of challenge and controversy.\" ~ Martin Luther King, Jr.', 1, 0, '2025-03-31 12:26:49', '2025-04-19 05:19:01', 0, NULL),
(7, 3, 'Mike 3rd Notes', '\"If you\'re trying to achieve, there will be roadblocks. I\'ve had them; everybody has had them. But obstacles don\'t have to stop you. If you run into a wall, don\'t turn around and give up. Figure out how to climb it, go through it, or work around it.\" ~ Michael Jordan', 0, 1, '2025-03-31 12:48:17', '2025-04-13 08:47:58', 0, NULL),
(8, 2, 'Thomas 2nd Notes', '\"Meanings are not determined by situations, but we determine ourselves by the meanings we give to situations.\" ~ Alfred Adler', 0, 0, '2025-03-31 12:55:34', '2025-03-31 13:34:27', 0, NULL),
(9, 2, 'Thomas 3rd Notes', '\"Never let your head hang down. Never give up and sit down and grieve. Find another way. And don\'t pray when it rains if you don\'t pray when the sun shines.\" ~ Richard M. Nixon', 1, 0, '2025-03-31 12:56:28', '2025-03-31 13:34:20', 0, NULL),
(10, 3, 'Mike 4th Notes ', '\"Sometimes the break in your heart is like the hole in the flute. Sometimes it’s the place where the music comes through.\" ~ Andrea Gibson ', 1, 0, '2025-04-02 03:54:35', '2025-04-04 12:59:06', 0, NULL),
(11, 4, 'tae', 'tae na nipilit sa bongbong', 1, 0, '2025-04-02 03:59:39', '2025-04-02 03:59:44', 0, NULL),
(12, 4, 'Minim incididunt dol', 'Harum eos tempor com', 0, 0, '2025-04-02 04:00:40', '2025-04-02 04:00:40', 0, NULL),
(13, 4, 'TAES IRING', 'Taes Iring naay plastic', 0, 0, '2025-04-02 04:02:31', '2025-04-04 23:34:41', 0, NULL),
(14, 5, 'Josh Notes', '“Success is not final; failure is not fatal; it is the courage to continue that counts.” – Winston Churchill', 0, 0, '2025-04-02 07:09:02', '2025-04-02 07:09:02', 0, NULL),
(15, 5, 'Josh 2nd Notes', '“Don’t stop when you’re tired. Stop when you’re done.” – Wesley Snipes', 1, 0, '2025-04-02 07:10:38', '2025-04-02 07:11:06', 0, NULL),
(16, 1, 'Romeo 4th Notes', '“Don’t stop when you’re tired. Stop when you’re done.” – Wesley Snipes', 0, 1, '2025-04-04 11:49:42', '2025-04-16 04:56:37', 0, NULL),
(17, 3, 'Tempore dolorum fug', 'Esse porro qui odio', 0, 1, '2025-04-13 08:40:43', '2025-04-18 13:50:18', 0, NULL),
(18, 3, 'Pariatur Et fugiat ', 'Voluptatem Incididu', 0, 0, '2025-04-17 15:57:41', '2025-04-17 16:01:03', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('Male','Female','LGBTQA') DEFAULT NULL,
  `civil_status` enum('Single','Married','Divorce') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `age`, `birthday`, `phone`, `address`, `email`, `username`, `password`, `gender`, `civil_status`, `created_at`) VALUES
(1, 'Romeo V. Albarando Jr.', 27, '1997-11-11', '09953695315', 'Tubod, Minglanilla, Cebu', 'romeoalbarando115@gmail.com', 'romeo', '$2y$10$reiBFY6PAVrcSmV.DEgr4unC8TWoID0/BvAatV9AkEWOifo3fDH3a', 'Male', 'Single', '2025-03-31 05:16:04'),
(2, 'Wyoming Thomas', 5, '1996-08-06', '+1 (205) 126-6659', 'Omnis sint error har', 'pezujo@mailinator.com', 'thomas', '$2y$10$fpNE29osELiRYnBwjESJh.r1dj2vSREyD3KRvLKP2Ly6a1DP6oHda', 'Male', 'Single', '2025-03-31 06:08:50'),
(3, 'Mike Christian Cortez', 30, '1996-12-25', '09674365473', 'Tubod, Minglanilla, Cebu', 'mike@gmail.com', 'mike', '$2y$10$fmIaeP2TWHo.cst.4ysD/OxocRvJg.6eC2a8B8iTk9IG4Z1DNPwdK', 'Male', 'Married', '2025-03-31 08:28:28'),
(4, 'Steven Pable', 23, '2025-04-10', '09876543212', 'Pakigne Minglanilla, Cebu', 'pable@gmail.com', 'qwerty', '$2y$10$DXRt3hhBFv7Ssz42vB92fuSzUbdi7zSABrF4taKJZOxkA93t/r0Ue', 'LGBTQA', 'Divorce', '2025-04-02 03:59:07'),
(5, 'Josh Leigh Mendoza', 22, '2024-04-07', '09453765434', 'Carcar Cebu', 'josh@gmail.com', 'josh', '$2y$10$/a2iP7X81qaZACt9CsmAae7TIutqntPvKP99ji3SszXI4uYZ6Nwtm', 'Male', 'Single', '2025-04-02 07:06:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
