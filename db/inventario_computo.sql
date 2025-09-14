-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-09-2025 a las 17:28:40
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
-- Base de datos: `inventario_computo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `equipos_computo`
--

CREATE TABLE `equipos_computo` (
  `id_equipo` int(11) NOT NULL,
  `nombre_dueño` varchar(100) NOT NULL,
  `documento_dueño` int(12) NOT NULL,
  `correo_dueño` varchar(100) DEFAULT NULL,
  `telefono_dueño` varchar(20) DEFAULT NULL,
  `tipo_equipo` enum('PC','Laptop','Servidor','Otro') NOT NULL,
  `marca` varchar(50) DEFAULT NULL,
  `modelo` varchar(50) DEFAULT NULL,
  `numero_serie` varchar(100) DEFAULT NULL,
  `sistema_operativo` varchar(50) DEFAULT NULL,
  `procesador` varchar(100) DEFAULT NULL,
  `memoria_ram` varchar(50) DEFAULT NULL,
  `almacenamiento` varchar(50) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `equipos_computo`
--

INSERT INTO `equipos_computo` (`id_equipo`, `nombre_dueño`, `documento_dueño`, `correo_dueño`, `telefono_dueño`, `tipo_equipo`, `marca`, `modelo`, `numero_serie`, `sistema_operativo`, `procesador`, `memoria_ram`, `almacenamiento`, `fecha_registro`) VALUES
(1, 'Luis Velasquez', 123456789, 'luis@example.com', '3001234567', 'Laptop', 'Dell', 'Inspiron 15', 'SN12345ABC', 'Windows 11', 'Intel i5 11th Gen', '8GB', '512GB SSD', '2025-09-14 14:04:50'),
(2, 'Luis Velasquez', 100200300, 'lv@example.com', '3216549870', '', 'HP', 'Pavilion 15', 'SN12345', 'Windows 11', 'Intel i5', '8GB', '512GB SSD', '2025-09-14 15:06:07'),
(3, 'Ana Torres', 200300400, 'ana.torres@example.com', '3124567890', '', 'Dell', 'OptiPlex 7080', 'SN67890', 'Windows 10', 'Intel i7', '16GB', '1TB HDD', '2025-09-14 15:06:07'),
(4, 'Carlos Mejía', 300400500, 'carlos.mejia@example.com', '3101234567', '', 'Lenovo', 'ThinkPad T14', 'SN54321', 'Ubuntu 22.04', 'AMD Ryzen 5', '8GB', '256GB SSD', '2025-09-14 15:06:07'),
(5, 'Maria López', 400500600, 'maria.lopez@example.com', '3009876543', '', 'Asus', 'VivoBook 14', 'SN98765', 'Windows 11', 'Intel i3', '4GB', '500GB HDD', '2025-09-14 15:06:07');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `equipos_computo`
--
ALTER TABLE `equipos_computo`
  ADD PRIMARY KEY (`id_equipo`),
  ADD UNIQUE KEY `numero_serie` (`numero_serie`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `equipos_computo`
--
ALTER TABLE `equipos_computo`
  MODIFY `id_equipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
