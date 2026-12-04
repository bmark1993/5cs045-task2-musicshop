-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 09:35 AM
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
-- Database: `musicshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `prices`
--

CREATE TABLE `prices` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `updated_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prices`
--

INSERT INTO `prices` (`id`, `product_id`, `price`, `updated_date`) VALUES
(1, 1, 200.00, '2026-12-04'),
(2, 2, 549.00, '2024-01-01'),
(3, 3, 25.00, '2026-11-23'),
(4, 4, 10500.50, '2026-11-23'),
(5, 5, 1999.00, '2026-11-21');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `date_manufactured` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `type`, `date_manufactured`) VALUES
(1, 'Fender Stratocaster', 'Guitar', '2024-01-01'),
(2, 'Pearl Drum Kit', 'Drums', '2022-09-30'),
(3, 'Strings Guitar Demo', 'Guitar Accessories', '2023-02-05'),
(4, 'Gibson Les Paul', 'Guitar', '1960-06-07'),
(5, 'Avenger FR-S 50th Anniversary', 'Schechter Guitars', '2026-11-01');

-- --------------------------------------------------------

--
-- Table structure for table `shops`
--

CREATE TABLE `shops` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shops`
--

INSERT INTO `shops` (`id`, `branch_name`) VALUES
(1, 'Valletta Branch'),
(2, 'Sliema Branch'),
(3, 'Mosta Branch');

-- --------------------------------------------------------

--
-- Table structure for table `stock`
--

CREATE TABLE `stock` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock`
--

INSERT INTO `stock` (`id`, `product_id`, `shop_id`, `quantity`) VALUES
(1, 1, 2, 20),
(2, 2, 2, 3),
(3, 3, 3, 15),
(4, 4, 1, 25),
(5, 5, 2, 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `registered_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password_hash`, `role`, `registered_at`) VALUES
(1, 'Admin1', 'Mark', 'Borg', 'mark.borg@musichsop.com', '$2y$10$zTvxDaFiDs1jwy4XuTFNo.DMJq4YXmtN.E0Sm3mQ4sPSH8w7EVEEK', 'admin', '2026-11-15 14:27:42'),
(2, 'Admin2', 'Steve', 'Borg', 'Steve.Borg@musicshop.com', '$2y$10$vf9CkUwf15eICu28HAuhG.91t2yIs5Jye8Tm2FuCbnMf2T0Hd70AG', 'admin', '2026-11-15 12:49:21'),
(3, 'Admin3', 'Ben', 'Cutajar', 'Ben.Cutajar@musichsop.com', '$2y$10$KgUW5QsofgXleq2XyN82puIZKmdFfKFh3a7R4dS9ky2btzo.1/NyK', 'admin', '2026-11-15 12:50:33'),
(4, 'Mark564', 'Mark', 'Borg', 'Mark56412@gmail.com', '$2y$10$/swYLGG4tPr/IlXjlKvzfewVmoF3PoLvq/I0zDO2ysWrIIrBp90pW', 'customer', '2026-11-15 14:58:08'),
(7, 'Steve123', 'Steve', 'Fenech', 'steve.Fenech@gmail.com', '$2y$10$O91Zo2b94KzGzCfwVX.OhuPj6wy7ajFAIhKwAPQJTxfqcMOo1J3oW', 'customer', '2026-11-17 19:15:46'),
(8, 'Annaliese123', 'Annaliese', 'Borg', 'Lborg9105@gmail.com', '$2y$10$ZW8oY.gdQKnv.iAc3LGawOtub4/EqiBBtVFTOHo.ezrThGpYdRE6O', 'customer', '2026-11-22 13:29:47'),
(9, 'Sam123', 'Sam', 'Borg', 'Sam.Borg@gmail.com', '$2y$10$L1BOiHKcVvK6oLerqA693e1laFDEedLWQIuzv3b5ZPvSo5tHUjUxG', 'customer', '2026-11-22 13:44:55'),
(10, 'Lborg9105', 'Annaliese', 'Borg', 'lborg9105@yahoo.com', '$2y$10$aS166WCHZxlt55lOK0/ZRepnaR9D957Ug2FQPwH.5LBh/BGVDumQO', 'customer', '2026-12-04 05:53:58'),
(11, 'SamyBoy123', 'Sam', 'Pisano', 'sam.pisani@gmail.com', '$2y$10$a2NAiYbZFnGwZVo4x.UbwOu1/rq3CUAixK/YnODmmG3n3Paco1i2.', 'customer', '2026-12-04 09:21:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prices`
--
ALTER TABLE `prices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shops`
--
ALTER TABLE `shops`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock`
--
ALTER TABLE `stock`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product.id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `prices`
--
ALTER TABLE `prices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shops`
--
ALTER TABLE `shops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stock`
--
ALTER TABLE `stock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
