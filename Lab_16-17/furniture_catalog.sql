-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Час створення: Гру 09 2026 р., 16:35
-- Версія сервера: 10.11.19-MariaDB
-- Версія PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `furniture_catalog`
--

-- --------------------------------------------------------

--
-- Структура таблиці `categories`
--

CREATE TABLE `categories` (
  `catid` int(11) NOT NULL,
  `catname` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `categories`
--

INSERT INTO `categories` (`catid`, `catname`) VALUES
(1, 'М\'які меблі'),
(2, 'Корпусні меблі'),
(3, 'Для кухні'),
(4, 'Офісні меблі'),
(5, 'Декор та аксесуари');

-- --------------------------------------------------------

--
-- Структура таблиці `goods`
--

CREATE TABLE `goods` (
  `goodsid` int(11) NOT NULL,
  `namemodel` varchar(150) NOT NULL,
  `catid` int(11) NOT NULL,
  `manufacturer` varchar(100) NOT NULL,
  `dimensions` varchar(100) NOT NULL,
  `material` varchar(150) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` float NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `goods`
--

INSERT INTO `goods` (`goodsid`, `namemodel`, `catid`, `manufacturer`, `dimensions`, `material`, `image`, `price`, `description`) VALUES
(1, 'Диван розкладний «Марсель»', 1, 'Blest', '230×105×88 см', 'Каркас дерево, оббивка рогожка', 'images/divan.jpg', 16800, 'Зручний диван із механізмом трансформації та нішею для білизни.'),
(2, 'Крісло м’яке «Берген»', 1, 'Blest', '82×85×92 см', 'Велюр, букові ніжки', 'images/krislo.jpg', 7900, 'Комфортне крісло для відпочинку з високою спинкою.'),
(3, 'Ліжко двоспальне «Венеція»', 1, 'Світ Меблів', '175×212×105 см', 'Масив бука, велюр', 'images/lizhko.jpg', 13500, 'Двоспальне ліжко з м’яким узголів’ям та ортопедичною основою.'),
(4, 'Шафа-купе «Лофт-2»', 2, 'GERBOR', '180×60×220 см', 'Ламінована ДСП 16 мм', 'images/shafa.jpg', 11400, 'Містка дводверна шафа-купе зі штангою для одягу та полицями.'),
(5, 'Комод «Скандинавія»', 2, 'BRW Україна', '120×45×85 см', 'ЛДСП, фасади МДФ', 'images/komod.jpg', 5400, 'Комод на чотири висувні шухляди з телескопічними напрямними.'),
(6, 'Тумба під телевізор «Модерн»', 2, 'GERBOR', '150×42×50 см', 'ЛДСП Дуб Сонома', 'images/tumba.jpg', 3850, 'Сучасна тумба з відкритими нішами та закритими секціями.'),
(7, 'Кухонний комплект «Олівія»', 3, 'BRW Україна', '200×60×210 см', 'Корпус ДСП, фасади МДФ', 'images/kuhnya.jpg', 14200, 'Набір кухонних шаф із вологостійкою стільницею.'),
(8, 'Стіл обідній «Дуб Класік»', 3, 'Меблі-Сервіс', '140×80×76 см', 'Масив дуба, шпон', 'images/stil_obid.jpg', 6800, 'Розкладний обідній стіл для сімейної кухні або вітальні.'),
(9, 'Комплект стільців «Ріо» (2 шт.)', 3, 'AMF', '45×50×88 см', 'Металевий каркас, екошкіра', 'images/stilets.jpg', 2900, 'Набір із двох ергономічних кухонних стільців.'),
(10, 'Стіл комп’ютерний «СК-14»', 4, 'AMF', '120×60×75 см', 'ЛДСП, металеві опори', 'images/stil.jpg', 4300, 'Робочий стіл із трьома висувними шухлядами для дому або офісу.'),
(11, 'Крісло офісне «Престиж»', 4, 'AMF', '62×64×115 см', 'Сітка, хромована хрестовина', 'images/krislo_ofis.jpg', 3600, 'Офісне крісло з регулюванням висоти та підтримкою попереку.'),
(12, 'Стелаж офісний «Офіс-5»', 4, 'Меблі-Сервіс', '80×35×185 см', 'Ламінована ДСП 18 мм', 'images/stelazh.jpg', 3100, 'Відкритий стелаж на п’ять полиць для папок і документів.'),
(13, 'Полиця настінна «ПН-3»', 5, 'Viorina-Deko', '90×22×45 см', 'ЛДСП Дуб Сонома', 'images/polytsya.jpg', 1150, 'Декоративна навісна полиця для книг та елементів інтер’єру.'),
(15, 'Столик другий', 4, 'Blest', '80×50×45 см', 'ЛДСП, металевий профіль', 'upload/furniture_4.webp', 3600, 'Компактний столик для вітальні.'),
(16, 'Диван новий', 1, 'Blest', '240×160×90', 'Дерев\'яний каркас, велюр, пінополіуретан', 'upload/furniture_3.webp', 12500, 'Короткий опис характеристик');

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`catid`);

--
-- Індекси таблиці `goods`
--
ALTER TABLE `goods`
  ADD PRIMARY KEY (`goodsid`),
  ADD KEY `catid` (`catid`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `categories`
--
ALTER TABLE `categories`
  MODIFY `catid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблиці `goods`
--
ALTER TABLE `goods`
  MODIFY `goodsid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `goods`
--
ALTER TABLE `goods`
  ADD CONSTRAINT `goods_ibfk_1` FOREIGN KEY (`catid`) REFERENCES `categories` (`catid`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
