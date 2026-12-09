-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Час створення: Гру 09 2026 р., 16:34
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
-- База даних: `avto`
--

-- --------------------------------------------------------

--
-- Структура таблиці `auto`
--

CREATE TABLE `auto` (
  `key` varchar(10) NOT NULL,
  `marka` varchar(50) DEFAULT NULL,
  `year` varchar(15) DEFAULT NULL,
  `color` varchar(30) DEFAULT NULL,
  `cost` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `auto`
--

INSERT INTO `auto` (`key`, `marka`, `year`, `color`, `cost`) VALUES
('A1', 'audi', '0000-00-00', 'red', 70000),
('A2', 'ford', '0000-00-00', 'black', 50000),
('A3', 'ford', '0000-00-00', 'blue', 150000),
('A4', 'reno', '0000-00-00', 'yellow', 100000),
('A5', 'kia', '0000-00-00', 'black', 160000),
('A7', 'BMW', '2007-01-11', 'grey', 30000);

-- --------------------------------------------------------

--
-- Структура таблиці `auto_parts`
--

CREATE TABLE `auto_parts` (
  `part_id` int(11) NOT NULL,
  `part_name` varchar(100) DEFAULT NULL,
  `price` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `auto_parts`
--

INSERT INTO `auto_parts` (`part_id`, `part_name`, `price`) VALUES
(1, 'Фільтр масляний', 450),
(2, 'Гальмівні колодки', 1800);

-- --------------------------------------------------------

--
-- Структура таблиці `supplier`
--

CREATE TABLE `supplier` (
  `sup_id` int(11) NOT NULL,
  `sup_name` varchar(100) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `supplier`
--

INSERT INTO `supplier` (`sup_id`, `sup_name`, `city`) VALUES
(1, 'АвтоДеталь Плюс', 'Київ'),
(2, 'ЄвроЗапчастина', 'Львів');

-- --------------------------------------------------------

--
-- Структура таблиці `supply`
--

CREATE TABLE `supply` (
  `supply_id` int(11) NOT NULL,
  `sup_id` int(11) DEFAULT NULL,
  `part_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `supply`
--

INSERT INTO `supply` (`supply_id`, `sup_id`, `part_id`, `quantity`) VALUES
(1, 1, 1, 25),
(2, 2, 2, 10);

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `auto`
--
ALTER TABLE `auto`
  ADD PRIMARY KEY (`key`);

--
-- Індекси таблиці `auto_parts`
--
ALTER TABLE `auto_parts`
  ADD PRIMARY KEY (`part_id`);

--
-- Індекси таблиці `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`sup_id`);

--
-- Індекси таблиці `supply`
--
ALTER TABLE `supply`
  ADD PRIMARY KEY (`supply_id`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `auto_parts`
--
ALTER TABLE `auto_parts`
  MODIFY `part_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблиці `supplier`
--
ALTER TABLE `supplier`
  MODIFY `sup_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблиці `supply`
--
ALTER TABLE `supply`
  MODIFY `supply_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
