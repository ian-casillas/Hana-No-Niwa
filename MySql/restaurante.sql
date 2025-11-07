-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-10-2025 a las 12:35:54
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `restaurante`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `meseros`
--

CREATE TABLE `meseros` (
  `matricula` varchar(20) NOT NULL,
  `id_mesero` varchar(2) NOT NULL,
  `nombre_mesero` varchar(100) DEFAULT NULL,
  `mesas` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `meseros`
--

INSERT INTO `meseros` (`matricula`, `id_mesero`, `nombre_mesero`, `mesas`) VALUES
('100', '01', 'Guillermo Mondragon Anaya', '1-2-3'),
('200', '02', 'Yaxkin Garduño Nuñez', '4-5-6'),
('300', '03', 'Ivette Diaz Uribe', '7-8-9');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `mesero_id` varchar(20) NOT NULL,
  `mesero_nombre` varchar(100) NOT NULL,
  `mesa_num` varchar(20) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `ticket_path` varchar(255) DEFAULT NULL,
  `ubicacion` varchar(255) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `orders`
--

INSERT INTO `orders` (`id`, `mesero_id`, `mesero_nombre`, `mesa_num`, `total`, `ticket_path`, `ubicacion`, `telefono`, `created_at`) VALUES
(31, '02', 'Yaxkin Garduño Nuñez', '6', 45.00, 'comandas/comanda_20251027_053508_31.txt', 'Salon 6', '777-123-4567', '2025-10-26 22:35:08'),
(34, '02', 'Yaxkin Garduño Nuñez', '6', 155.00, 'comandas/comanda_20251027_054432_34.txt', 'Salon 6', '777-123-4567', '2025-10-26 22:44:32'),
(35, '02', 'Yaxkin Garduño Nuñez', '6', 250.00, 'comandas/comanda_20251027_054448_35.txt', 'Salon 6', '777-123-4567', '2025-10-26 22:44:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` varchar(50) DEFAULT NULL,
  `product_name` varchar(150) DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `qty`, `price`, `notes`, `subtotal`) VALUES
(52, 31, 'E01', 'Gyozas', 1, 45.00, '', 45.00),
(55, 34, 'P01', 'Ramen Tonkotsu', 1, 110.00, '', 110.00),
(56, 34, 'PS01', 'Helado de Marácuya', 1, 45.00, '', 45.00),
(57, 35, 'S01', 'Sushi de pescado', 1, 250.00, '', 250.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `meseros`
--
ALTER TABLE `meseros`
  ADD PRIMARY KEY (`matricula`);

--
-- Indices de la tabla `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
