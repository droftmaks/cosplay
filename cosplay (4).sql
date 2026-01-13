-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Янв 26 2025 г., 15:25
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `cosplay`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id_cart` int(100) NOT NULL,
  `id_user` int(100) NOT NULL,
  `id_product` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id_order` int(100) NOT NULL,
  `id_status` int(100) NOT NULL,
  `adress` varchar(200) NOT NULL,
  `payment` varchar(80) NOT NULL,
  `shipping` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `id_user` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id_order`, `id_status`, `adress`, `payment`, `shipping`, `price`, `id_user`) VALUES
(13, 3, 'барнаул', 'Наличные при доставке', 'Почта', '19999', 9),
(14, 5, 'новоалтайск', 'PayPal', 'Самовывоз', '16665', 9);

-- --------------------------------------------------------

--
-- Структура таблицы `order_produtcts`
--

CREATE TABLE `order_produtcts` (
  `id_order_products` int(100) NOT NULL,
  `id_order` int(100) NOT NULL,
  `id_product` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `order_produtcts`
--

INSERT INTO `order_produtcts` (`id_order_products`, `id_order`, `id_product`) VALUES
(9, 13, 5),
(10, 13, 9),
(11, 13, 10),
(12, 14, 3),
(13, 14, 4);

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id_product` int(100) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_price` varchar(100) NOT NULL,
  `product_img` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id_product`, `product_name`, `product_price`, `product_img`) VALUES
(1, 'BIG BOSS', '99999', 0x696d672f626967626f73732e6a7067),
(2, 'Bunny suit', '9999', 0x696d672f62756e6e79737569742e6a7067),
(3, 'Dante', '7777', 0x696d672f64616e74652e6a7067),
(4, 'FOX', '8888', 0x696d672f666f78737569742e6a7067),
(5, 'Квадробер', '8999', 0x696d672f6675722e6a7067),
(6, 'Nero', '6000', 0x696d672f6e65726f2e706e67),
(7, 'Nirvana', '79999', 0x696d672f6e697276616e612e6a7067),
(8, 'Quiet', '50000', 0x696d672f71756965742e6a7067),
(9, 'Twins', '1000', 0x696d672f7477696e732e6a7067),
(10, 'Vergil', '10000', 0x696d672f76657267696c2e6a7067);

-- --------------------------------------------------------

--
-- Структура таблицы `status`
--

CREATE TABLE `status` (
  `id_status` int(100) NOT NULL,
  `status_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `status`
--

INSERT INTO `status` (`id_status`, `status_name`) VALUES
(1, 'Не оплачен'),
(2, 'Оплачен'),
(3, 'В сборке'),
(4, 'В доставке'),
(5, 'Доставлен');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id_user` int(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id_user`, `email`, `password`, `status`) VALUES
(9, 'dumasovmaks@gmail.com', '$2y$10$r9x1Qdv5MK8UD1eEGlbpUuE5.qyrNk49e4HXbaQ6HHwn1btQLdR5e', 'admin'),
(10, 'umasovmaks@gmail.com', '$2y$10$K95bjfmXsl79POEdyGWg2.1RGrj1RsFJnZlXvCddJZqBKus562YHu', ''),
(11, 'masovmaks@gmail.com', '$2y$10$WHgZm8orKaWkADpXGbCB2eF5OsqCggYsOgyYIaww066MCD48ZH9QG', ''),
(12, 'asovmaks@gmail.com', '$2y$10$bwyTOQ3C8IwT0bIJhgb4S.SO2Fr83jml6eYapBF5sT/5.GciCixJC', ''),
(13, 'sovmaks@gmail.com', '$2y$10$Gk6sGP0G26Sv2lmaXzIMwufc7fl2XadHwKsA5rxkEJHUaRJwmBphG', ''),
(14, 'ovmaks@gmail.com', '$2y$10$pS3QyjzGFTWfxZP5c4EJee0LiGKjEgjmhurZ/i0o5MgoxwAZdTyoW', ''),
(15, 'vmaks@gmail.com', '$2y$10$aIAsd6P7M75hwHBVfKfLqudwOs8Udv7ewNmKVSmyavKnrq3Nwa8PC', ''),
(16, 'maks@gmail.com', '$2y$10$X4bBrI7Xe.Y2rbyXNop7nOKD60maje.lcjC9tTtWOony13C/pUDZ2', ''),
(17, 'dumasov@gmail.com', '$2y$10$W66OMQEwTE2NspIFiWvHL.NJQPe/ZMs0iVebLB4/XAbmbRp6oqzQu', ''),
(18, 'aks@gmail.com', '$2y$10$4X5L4zmQiOd1VSNWMp57t.LNqXIxQJqiZqpv6LX0se59JCLDcr8be', ''),
(19, 'duma@gmail.com', '$2y$10$fQlywKJz3LxvDA3GdhI57e87pjFN7id3I/Tfr/LP5mBz0vkLL7tiy', 'user');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id_cart`),
  ADD KEY `id_user` (`id_user`,`id_product`),
  ADD KEY `id_product` (`id_product`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `id_status` (`id_status`),
  ADD KEY `id_user` (`id_user`);

--
-- Индексы таблицы `order_produtcts`
--
ALTER TABLE `order_produtcts`
  ADD PRIMARY KEY (`id_order_products`),
  ADD KEY `id_order` (`id_order`,`id_product`),
  ADD KEY `id_product` (`id_product`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id_product`);

--
-- Индексы таблицы `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id_status`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id_cart` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `order_produtcts`
--
ALTER TABLE `order_produtcts`
  MODIFY `id_order_products` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id_product` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_status`) REFERENCES `status` (`id_status`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_produtcts`
--
ALTER TABLE `order_produtcts`
  ADD CONSTRAINT `order_produtcts_ibfk_1` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `order_produtcts_ibfk_2` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
