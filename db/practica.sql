-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-10-2025 a las 07:53:28
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `practica`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plan`
--

CREATE TABLE `plan` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `materia` varchar(255) NOT NULL,
  `grado` varchar(255) NOT NULL,
  `objetivos` text DEFAULT NULL,
  `actividades` text DEFAULT NULL,
  `recursos` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `plan`
--

INSERT INTO `plan` (`id`, `titulo`, `materia`, `grado`, `objetivos`, `actividades`, `recursos`) VALUES
(1, 'trigonometria', 'matematicas', 'noveno', 'aprender seno, coseno y tangente', 'ejerciciotri1', 'librotri1'),
(2, 'aritmetica', 'matematicas', 'tercero', 'aprender a multiplicar y dividir', 'multi1, multi2, div1, div2', 'libroarit2'),
(4, 'fotosintesis', 'ciencias naturales', 'cuarto', 'aprender sobre la fotosintesis', 'sembrar una planta', 'libro de biologia'),
(5, 'fotosintesis', 'ciencias naturales', 'cuarto', 'aprender sobre la fotosintesis', 'sembrar una planta', 'libro de biologia'),
(6, 'fotosintesis', 'ciencias naturales', 'cuarto', 'aprender sobre la fotosintesis', 'sembrar una planta', 'libro de biologia'),
(7, 'fotosintesis', 'ciencias naturales', 'cuarto', 'aprender sobre la fotosintesis', 'sembrar una planta', 'libro de biologia');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `plan`
--
ALTER TABLE `plan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `plan`
--
ALTER TABLE `plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
