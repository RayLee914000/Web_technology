-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： localhost
-- 產生時間： 2025 年 07 月 04 日 07:47
-- 伺服器版本： 10.5.29-MariaDB-0+deb11u1
-- PHP 版本： 8.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `55_web02_module_d`
--

-- --------------------------------------------------------

--
-- 資料表結構 `companys`
--

CREATE TABLE `companys` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `address` text NOT NULL,
  `telephone` text NOT NULL,
  `email` text NOT NULL,
  `owner` int(11) NOT NULL,
  `contact` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `companys`
--

INSERT INTO `companys` (`id`, `name`, `address`, `telephone`, `email`, `owner`, `contact`) VALUES
(1, 'a', 'a', 'a', 'a', 1, 2);

-- --------------------------------------------------------

--
-- 資料表結構 `poeples`
--

CREATE TABLE `poeples` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `mobile` text NOT NULL,
  `email` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `poeples`
--

INSERT INTO `poeples` (`id`, `name`, `mobile`, `email`) VALUES
(1, 'asdf', 'asdf', 'asdf'),
(2, 'ew', 'ew', 'ew');

-- --------------------------------------------------------

--
-- 資料表結構 `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `name_french` text NOT NULL,
  `GTIN` int(20) NOT NULL,
  `description` text NOT NULL,
  `description_french` text NOT NULL,
  `brand` text NOT NULL,
  `country` text NOT NULL,
  `weight` int(11) NOT NULL,
  `content weight` int(11) NOT NULL,
  `weight unit` int(11) NOT NULL,
  `image` text DEFAULT NULL,
  `company` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `products`
--

INSERT INTO `products` (`id`, `name`, `name_french`, `GTIN`, `description`, `description_french`, `brand`, `country`, `weight`, `content weight`, `weight unit`, `image`, `company`) VALUES
(1, 'sadf', 'asdf', 12342134, 'asdf', 'asdf', 'asfdsa', 'asdf', 323, 232, 4323, 's', 1),
(2, 'zxv', 'xzcv', 12435678, 'zxcv', 'zx', 'zxcv', 'zxcv', 3245, 76543, 43567, '', 1);

-- --------------------------------------------------------

--
-- 資料表結構 `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 傾印資料表的資料 `users`
--

INSERT INTO `users` (`id`, `password`) VALUES
(1, 'test\r\n'),
(2, 's');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `companys`
--
ALTER TABLE `companys`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner` (`owner`),
  ADD KEY `contact` (`contact`);

--
-- 資料表索引 `poeples`
--
ALTER TABLE `poeples`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `companys`
--
ALTER TABLE `companys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `poeples`
--
ALTER TABLE `poeples`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
