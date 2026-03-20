-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： 127.0.0.1
-- 產生時間： 2024-05-10 15:19:25
-- 伺服器版本： 10.4.27-MariaDB
-- PHP 版本： 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `53nationaltaskd`
--

-- --------------------------------------------------------

--
-- 資料表結構 `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `image_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_id` int(11) DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 傾印資料表的資料 `comments`
--

INSERT INTO `comments` (`id`, `image_id`, `user_id`, `comment_id`, `content`, `created_at`) VALUES
(2, 1, 4, NULL, 'test456', '2023-08-30 13:01:56'),
(3, 1, 4, NULL, 'test456', '2023-08-30 13:02:15'),
(4, 1, 4, NULL, 'test789', '2023-08-30 13:02:26'),
(5, 1, 4, NULL, 'hihihihihih', '2023-08-30 13:02:38'),
(6, 1, 4, 2, 'ander test', '2023-08-30 13:04:30'),
(7, 1, 4, 2, 'ander test', '2023-08-30 13:04:45'),
(9, 1, 1, 2, 'hi can i play with you?', '2023-08-31 08:37:09');

-- --------------------------------------------------------

--
-- 資料表結構 `images`
--

CREATE TABLE `images` (
  `id` int(11) NOT NULL,
  `url` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` text NOT NULL,
  `description` text NOT NULL,
  `width` int(11) NOT NULL,
  `height` int(11) NOT NULL,
  `mimetype` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 傾印資料表的資料 `images`
--

INSERT INTO `images` (`id`, `url`, `user_id`, `title`, `description`, `width`, `height`, `mimetype`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'image/Uc6BdcIt9Pgp8pHcgyDxIQi6VMFBSeBg3lS3zz78.jpg', 1, 'test1', 'test1descr', 640, 853, 'image/jpeg', '2023-08-30 11:07:35', '2023-08-30 11:07:35', NULL),
(2, 'image/2TwJwuHGBcewtvPL9Fhr4dOUW1aIdt3eL0RLx2wZ.jpg', 1, 'test2', 'test2descrt', 640, 360, 'jpg', '2023-08-30 11:12:03', '2023-08-30 11:12:03', NULL),
(3, 'image/R96erk78XRW6LuNU1iuO16hVN7KIEzPBCkTNGUY1.jpg', 1, 'test3', 'test3descr', 640, 458, 'image/jpeg', '2023-08-30 11:14:17', '2023-08-30 11:14:17', NULL),
(4, 'image/MujGDhfCxWA5oCx289SVHpFwIc9cEVOuPQCoQEYT.jpg', 1, 'test5', 'test5desc', 640, 458, 'image/jpeg', '2023-08-30 11:15:20', '2023-08-30 11:34:54', '2023-08-30 13:29:28'),
(5, 'image/e4zJQJWWB5nDjWeEn9Yc2ReN2UQrc4Anymv0kvza.jpg', 1, 'test4', 'test4descr', 640, 507, 'image/jpeg', '2023-08-30 11:26:18', '2023-08-30 11:26:18', NULL),
(6, 'image/5h2txSi2pq8zn3McUmDur6IdRK8TR6I4KT4BV6f8.png', 1, 'test4', 'test4descr', 476, 361, 'image/jpeg', '2023-09-14 14:03:40', '2023-09-14 14:03:40', NULL);

-- --------------------------------------------------------

--
-- 資料表結構 `image_views`
--

CREATE TABLE `image_views` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `image_id` int(11) NOT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- 資料表結構 `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `nickname` text NOT NULL,
  `profile_image` text NOT NULL,
  `type` text NOT NULL,
  `access_token` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 傾印資料表的資料 `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `nickname`, `profile_image`, `type`, `access_token`, `created_at`) VALUES
(1, 'admin@web.tw', '$2y$10$ciHT9PyrbyqkgqLeHYXSUutofDbrywkMWJjgO7oCh3vedS76SWIJe', 'admin', 'image/8bc18426e7414f8814ca085f9f3332ea50e39f935536cd403bc647d858f1b637.jpg', 'ADMIN', '291124ddb96730a006d48d4b74fa37f3a1e040dffbe2549b3e0778e7bbf51eb2', '2023-08-30 10:40:05'),
(2, 'user@web.tw', '$2y$10$Jv18PN4oPUsnkQytlmcl4umj2DXRwVfWNFQ9KAK7ZqdVMY5Z0GNTC', 'user', 'image/8bc18426e7414f8814ca085f9f3332ea50e39f935536cd403bc647d858f1b638.jpg', 'USER', NULL, '2023-08-30 10:40:05'),
(4, 'test1@web.tw', '$2y$10$aR7nZn8F0NrQNH1QbvZameHcK2lPmgwzlIhZAqoQzuBFEM9m97gDS', 'test1', 'image/wAbzx2ncNUYxzUZIO07sjlkEY4QEqiY3SDGgu4dn.jpg', 'USER', NULL, '2023-08-30 10:41:36'),
(5, 'test2@web.tw', '$2y$10$GUHK5gE3Z8RBN66NWLJzHOmHIQv9iPKM5YUFZZcvHff.cwnjTD/eW', 'test2', 'image/zs2kHiaWNLwrb8u2OegLcr41mBNtWxxhwNLGu8Cy.jpg', 'USER', NULL, '2023-08-30 10:42:49'),
(6, 'test3@web.tw', '$2y$10$gjWNsmwRV5YvJq8RONlufenI4lcDhpxXY26tR4R1qzeFQ44tJCf1K', 'test2', 'image/Lk6BzELpdgTiS11uFkAxtEBrdCRFP9gj9JiDIBDi.mp4', 'USER', NULL, '2023-08-30 10:43:20'),
(8, 'test7@web.tw', '$2y$10$l.SRt.gCGh.WtkRthyajue1zHL266cd.2QVSlxPCgRCtffj4Q9dSK', 'test7', 'image/Ys3byksx5PVASBiD3PtBHwiZn2wgu0aTJXPhnqCU.jpg', 'USER', NULL, '2023-08-30 11:47:49'),
(9, 'test8@web.tw', '$2y$10$Awr8Me51gTAx05Z6gNgnpOp0vVMNT0t5eCliwqtVjZ62a6RjMN75q', 'test8', 'image/bgWhUYbWSLTTY9vGTaMmCDPAQI4MbMUKsrpDCG1r.png', 'USER', NULL, '2023-09-14 13:32:51'),
(10, 'test100@web.tw', '$2y$10$Joydrmgf0N6DuypM56Y6fO0m49oEezXBwfXcsIlxvQtrlOAbOdZj2', 'test8', 'image/P8QWQ2Jo2VJl1j3sooX5F0ZLXASjuLHR6FkN1aT3.png', 'USER', NULL, '2024-04-28 03:22:17');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`);

--
-- 資料表索引 `image_views`
--
ALTER TABLE `image_views`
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
-- 使用資料表自動遞增(AUTO_INCREMENT) `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `images`
--
ALTER TABLE `images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `image_views`
--
ALTER TABLE `image_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
