-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-12-2026 a las 21:30:53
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
-- Base de datos: `ventas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_producto`
--

CREATE TABLE `tm_producto` (
  `prod_id` int(11) NOT NULL,
  `prod_nom` varchar(150) NOT NULL,
  `fech_crea` datetime NOT NULL,
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `tm_producto`
--

INSERT INTO `tm_producto` (`prod_id`, `prod_nom`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(1, 'leche 1L', '2026-11-05 10:18:54', NULL, '2026-12-01 07:47:47', 0),
(2, 'Agua Mineral 1L', '2026-11-05 10:19:52', '2026-12-05 12:31:28', '2026-11-05 10:19:57', 1),
(3, 'Fanta Naranja 1.5 L', '2026-11-11 19:20:12', '2026-12-01 08:02:16', NULL, 1),
(4, 'Coca Cola retornable 2L', '2026-11-11 19:20:55', '2026-12-05 12:34:05', NULL, 1),
(5, 'Pulp  240ml', '2026-11-11 19:25:14', '2026-12-01 08:03:04', '2026-12-01 08:03:09', 0),
(6, 'Leche Descremada 1L', '2026-12-01 07:46:49', NULL, NULL, 1),
(7, 'Leche Entera 1L', '2026-12-01 07:47:22', NULL, '2026-12-01 07:48:02', 0),
(8, 'Leche 1L', '2026-12-01 07:59:14', NULL, '2026-12-01 08:00:56', 0),
(9, 'Yogurt sachet', '2026-12-01 08:06:22', NULL, '2026-12-05 12:31:47', 0),
(10, 'Agua con gas 220ml', '2026-12-05 12:34:34', '2026-12-05 21:09:05', NULL, 1),
(11, 'Coca Cola Zero 1L', '2026-12-06 13:37:23', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tm_usuario`
--

CREATE TABLE `tm_usuario` (
  `usu_id` int(11) NOT NULL,
  `usu_nom` varchar(150) NOT NULL,
  `usu_sesion` varchar(150) NOT NULL,
  `usu_clave` varchar(255) NOT NULL,
  `fech_crea` datetime NOT NULL,
  `fech_modi` datetime DEFAULT NULL,
  `fech_elim` datetime DEFAULT NULL,
  `est` int(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `tm_usuario`
--

INSERT INTO `tm_usuario` (`usu_id`, `usu_nom`, `usu_sesion`, `usu_clave`, `fech_crea`, `fech_modi`, `fech_elim`, `est`) VALUES
(7, 'Administrador', 'admin', '$2y$10$Q3oLw0Ezhlq7pbyaLA94VOvlOoqverC9KUle8buIZ25NoK8q6UmTO', '2026-12-06 12:52:54', NULL, NULL, 1),

-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tm_producto`
--
ALTER TABLE `tm_producto`
  ADD PRIMARY KEY (`prod_id`);

--
-- Indices de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  ADD PRIMARY KEY (`usu_id`),
  ADD UNIQUE KEY `uk_usu_sesion` (`usu_sesion`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tm_producto`
--
ALTER TABLE `tm_producto`
  MODIFY `prod_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `tm_usuario`
--
ALTER TABLE `tm_usuario`
  MODIFY `usu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
