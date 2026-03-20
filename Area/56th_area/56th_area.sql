-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主機： 127.0.0.1
-- 產生時間： 2026-02-12 09:06:35
-- 伺服器版本： 10.4.32-MariaDB
-- PHP 版本： 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 資料庫： `56th_area`
--

-- --------------------------------------------------------

--
-- 資料表結構 `attractions`
--

CREATE TABLE `attractions` (
  `id` int(2) DEFAULT NULL,
  `region_id` int(1) DEFAULT NULL,
  `name` varchar(6) DEFAULT NULL,
  `description` varchar(13) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- 傾印資料表的資料 `attractions`
--

INSERT INTO `attractions` (`id`, `region_id`, `name`, `description`) VALUES
(1, 1, '台北101', '摩天大樓景觀與精品購物中心'),
(2, 1, '九份', '山城燈籠小徑與茶樓'),
(3, 1, '野柳地質公園', '異世界般的海蝕岩層'),
(4, 2, '日月潭', '景觀單車道與遊船之旅'),
(5, 2, '台中', '博物館、公園與文創園區'),
(6, 2, '阿里山', '茶園梯田與日出雲海'),
(7, 3, '台南', '台灣最古老的城市與在地小吃'),
(8, 3, '高雄', '駁二藝術特區與港灣美景'),
(9, 3, '墾丁', '白沙灣海灘與水上運動'),
(10, 4, '太魯閣峽谷', '大理石峽谷與雲端步道'),
(11, 4, '花蓮', '太平洋海岸線與稻田景致'),
(12, 4, '台東', '溫泉與悠閒的節慶');

-- --------------------------------------------------------

--
-- 資料表結構 `info_items`
--

CREATE TABLE `info_items` (
  `id` int(1) DEFAULT NULL,
  `category` varchar(14) DEFAULT NULL,
  `icon` varchar(11) DEFAULT NULL,
  `title` varchar(8) DEFAULT NULL,
  `body` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- 傾印資料表的資料 `info_items`
--

INSERT INTO `info_items` (`id`, `category`, `icon`, `title`, `body`) VALUES
(1, 'transportation', '#i-train', '高鐵 (HSR)', '約 1.5 小時即可往返台北與高雄等各大城市。可於線上或售票機預訂座位。'),
(2, 'transportation', '#i-landmark', '台鐵與區間車', '沿海與山線鐵路涵蓋較小的城鎮。悠遊卡適用於大多數服務。'),
(3, 'transportation', '#i-pin', '捷運與公車', '台北和高雄捷運均提供雙語標示且環境整潔。公車路網完善且價格實惠。'),
(4, 'accommodation', '#i-hotel', '飯店與青年旅館', '從豪華大樓到設計旅店應有盡有。週末及節慶期間請及早訂房。'),
(5, 'accommodation', '#i-landmark', '民宿 (B&B)', '溫馨且由家庭經營。在東海岸特別常見。'),
(6, 'accommodation', '#i-pin', '溫泉飯店', '在北投、礁溪或全島的山間避暑勝地享受溫泉。'),
(7, 'shopping', '#i-bag', '夜市', '在挑選紀念品的同時品嚐在地小吃。記得攜帶小額鈔票。'),
(8, 'shopping', '#i-utensils', '美味伴手禮', '鳳梨酥、牛軋糖、烏龍茶。請注意海關申報規定。'),
(9, 'shopping', '#i-globe', '退稅', '外國遊客可申請加值稅 (VAT) 退稅。請留意店面櫥窗上的標誌。');

-- --------------------------------------------------------

--
-- 資料表結構 `regions`
--

CREATE TABLE `regions` (
  `id` int(1) DEFAULT NULL,
  `key` varchar(7) DEFAULT NULL,
  `name` varchar(7) DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `summary` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- 傾印資料表的資料 `regions`
--

INSERT INTO `regions` (`id`, `key`, `name`, `color`, `summary`) VALUES
(1, 'north', 'North', '#22c55e', '城市活力與自然：台北 101、夜市、九份老街、野柳的獨特地質。'),
(2, 'central', 'Central', '#06b6d4', '雲霧山水：日月潭單車環湖、台中藝術、阿里山日出森林。'),
(3, 'south', 'South', '#f97316', '歷史風味與海灘：台南寺廟、高雄港區藝術、墾丁熱帶海岸。'),
(4, 'east', 'East', '#8b5cf6', '原始海岸與峽谷：太魯閣大理石斷崖、花蓮海洋景觀、台東熱氣球氛圍。');

-- --------------------------------------------------------

--
-- 資料表結構 `submissions`
--

CREATE TABLE `submissions` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `country` text NOT NULL,
  `interests` text NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 傾印資料表的資料 `submissions`
--

INSERT INTO `submissions` (`id`, `name`, `email`, `country`, `interests`, `message`, `submitted_at`) VALUES
(1, '1123', '123@.', '123', '123', '123', '2026-02-12 07:21:53'),
(2, '1', '2@.', '3', '4', '5', '2026-02-12 07:37:14');

--
-- 已傾印資料表的索引
--

--
-- 資料表索引 `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`);

--
-- 在傾印的資料表使用自動遞增(AUTO_INCREMENT)
--

--
-- 使用資料表自動遞增(AUTO_INCREMENT) `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
