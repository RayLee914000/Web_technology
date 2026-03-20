-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： 127.0.0.1
-- 產生時間： 2024-03-27 08:00:17
-- 伺服器版本： 10.4.28-MariaDB
-- PHP 版本： 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `web01`
--

-- --------------------------------------------------------

--
-- 資料表結構 `book`
--

CREATE TABLE `book` (
  `id` int(11) NOT NULL,
  `room_id` text NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `phone` text NOT NULL,
  `remark` text NOT NULL,
  `first` bigint(20) NOT NULL,
  `last` bigint(20) NOT NULL,
  `room` text NOT NULL,
  `sum` int(11) NOT NULL,
  `create_day` date NOT NULL DEFAULT current_timestamp(),
  `delete_state` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- 傾印資料表的資料 `book`
--

INSERT INTO `book` (`id`, `room_id`, `name`, `email`, `phone`, `remark`, `first`, `last`, `room`, `sum`, `create_day`, `delete_state`) VALUES
(1, '202403270001', 'Test0123', 'Test0123@.', '123456789-', 'zzzzzz', 1710086400000, 1710172800000, '6,7,1,4,8,2,5,3', 10000, '2024-03-27', 0),
(2, '202403270002', '12', '2', '2', '12', 1709395200000, 1709568000000, '4,8,3,7,2', 13500, '2024-03-27', 1),
(3, '202403270003', '12', '12', '12', '12', 1709568000000, 1709568000000, '3,5,2,6', 5000, '2024-03-27', 0),
(4, '202403270004', 'name', 'adwadw', '09', 'dwdadad', 1709481600000, 1709481600000, '7', 5000, '2024-03-27', 0),
(5, '202403270005', 'ad111', 'awd222', 'ad333', 'aadad444', 1709740800000, 1709913600000, '7', 18000, '2024-03-27', 0),
(6, '202403270006', 'a', 'dawd', 'a', 'dadad', 1710950400000, 1711123200000, '4', 18000, '2024-03-27', 1);

-- --------------------------------------------------------

--
-- 資料表結構 `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `img` text NOT NULL,
  `email` text NOT NULL,
  `email_state` int(11) NOT NULL,
  `phone` text NOT NULL,
  `phone_state` int(11) NOT NULL,
  `content` text NOT NULL,
  `serial` text NOT NULL,
  `reply` text DEFAULT NULL,
  `top` int(11) NOT NULL DEFAULT 0,
  `create_time` datetime NOT NULL DEFAULT current_timestamp(),
  `update_time` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `delete_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- 傾印資料表的資料 `comment`
--

INSERT INTO `comment` (`id`, `name`, `img`, `email`, `email_state`, `phone`, `phone_state`, `content`, `serial`, `reply`, `top`, `create_time`, `update_time`, `delete_time`) VALUES
(2, 'Test021111', 'image/171151508746.jpg', 'Test02@.222', 1, '123456789-333', 1, 'balbalbal444', '1234', 'reply', 1, '2024-03-27 12:51:27', '2024-03-27 14:03:13', NULL),
(5, 'awd', 'image/171151934419.jpg', 'ad@bb.cc', 1, '09---', 1, 'dwawd', '1111', NULL, 0, '2024-03-27 14:02:24', '2024-03-27 14:02:36', NULL);

-- --------------------------------------------------------

--
-- 資料表結構 `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `content` text NOT NULL,
  `sum` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- 傾印資料表的資料 `orders`
--

INSERT INTO `orders` (`id`, `content`, `sum`) VALUES
(1, 'ç¾©å¤§åˆ©éºµï¼Š2', 240),
(2, 'ç¾©å¤§åˆ©éºµï¼Š2,ç„—é£¯ï¼Š2,ç´…èŒ¶ï¼Š2', 500);

-- --------------------------------------------------------

--
-- 資料表結構 `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `account` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- 傾印資料表的資料 `user`
--

INSERT INTO `user` (`id`, `account`, `password`) VALUES
(1, 'admin', '1234');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `book`
--
ALTER TABLE `book`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
