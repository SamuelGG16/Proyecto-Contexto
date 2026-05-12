-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-05-2026 a las 07:10:07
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
-- Base de datos: `proyecto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contratos`
--

CREATE TABLE `contratos` (
  `id_contrato` int(11) NOT NULL,
  `titulo_contrato` varchar(100) NOT NULL,
  `proveedor_contrato` varchar(50) NOT NULL,
  `descripcion_contrato` text NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_contrato` date NOT NULL DEFAULT curdate(),
  `estado_contrato` varchar(50) NOT NULL,
  `fecha_validacion` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci COMMENT='Contratos';

--
-- Volcado de datos para la tabla `contratos`
--

INSERT INTO `contratos` (`id_contrato`, `titulo_contrato`, `proveedor_contrato`, `descripcion_contrato`, `id_usuario`, `fecha_contrato`, `estado_contrato`, `fecha_validacion`) VALUES
(1, 'Prueba 123', 'azure', 'prueba 1', 123456789, '0000-00-00', 'Validado', '2026-05-11 23:45:43'),
(2, 'Prueba 1', 'azure', 'prueba 1', 123456789, '0000-00-00', 'Validado', '2026-05-11 23:50:42'),
(3, 'Prueba 2', 'aws', 'prueba 3', 123456789, '2026-05-11', 'Validado', NULL),
(4, 'Prueba 24', 'aws', 'prueba 45', 123456789, '2026-05-11', 'Validado', '2026-05-11 23:44:56'),
(5, 'SF', 'azure', 'SF', 123456789, '2026-05-12', 'Validado', NULL),
(6, 'SF', 'azure', 'sF', 123456789, '2026-05-12', 'Validado', NULL),
(7, 'SF', 'aws', 'huhuihuih', 123456789, '2026-05-12', 'Validado', NULL),
(8, 'aedf', 'azure', 'AEffefe', 123456789, '2026-05-12', 'Validado', NULL),
(9, 'contrato de prueba', 'azure', 'afgASASGASgsgasg', 123456789, '2026-05-12', 'Validado', NULL),
(10, 'contratos de prueba', 'aws', 'aFASFASFAwsff', 123456789, '2026-05-12', 'Validado', '2026-05-11 23:49:54'),
(11, 'prueba final 1', 'aws', 'advdagf', 123456789, '2026-05-12', 'Firmado', NULL),
(12, 'PRUEBA FINAL 2', 'azure', 'SAfsfsFA', 123456789, '2026-05-12', 'Borrador', NULL),
(13, 'PRUEBA FINAL 1', 'azure', 'Asfasf', 123456789, '2026-05-12', 'Validado', '2026-05-11 23:55:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `firmas_contratos`
--

CREATE TABLE `firmas_contratos` (
  `id_firma` int(11) NOT NULL,
  `id_contrato` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_firma` datetime NOT NULL DEFAULT current_timestamp(),
  `hash_firma` varchar(255) NOT NULL,
  `imagen_firma` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci COMMENT='Firmas de contratos';

--
-- Volcado de datos para la tabla `firmas_contratos`
--

INSERT INTO `firmas_contratos` (`id_firma`, `id_contrato`, `id_usuario`, `fecha_firma`, `hash_firma`, `imagen_firma`) VALUES
(1, 5, 123456789, '2026-05-11 22:37:49', 'a5b3554d0cc17a921a0b309f5677f4ce4e8afbedff7f2220d37a50e55dcf06a8', ''),
(2, 2, 123456789, '2026-05-11 22:40:03', '1959df8163fd4bb68fb98942babe08a9fecdca71932b4c811980dfb322444f56', ''),
(3, 7, 123456789, '2026-05-11 22:53:10', '08587c5074c14c8f9e459bab51d9c4490129500366655d7fef8489259e15858c', ''),
(4, 3, 123456789, '2026-05-11 23:29:30', 'f8b3e3648d46c4ab44e8ef931b7cbe4ee38385b605fa02265070c0a819f7ac2b', 'firma_3_123456789_1778560170.png'),
(5, 9, 123456789, '2026-05-11 23:33:22', 'f10aa3caad520b9c3f1df3b8c7bf109806b606f40926e6da07afc6ebb108627a', 'firma_9_123456789_1778560402.png'),
(6, 4, 123456789, '2026-05-11 23:44:50', '578a646d1e48168cd376de5d9d02886092310857bbfe50bb35354a7671ca4da2', 'firma_4_123456789_1778561090.png'),
(7, 1, 123456789, '2026-05-11 23:45:37', 'cb376dfecf6a12142b83ead5fef3a8b8232c79002d384d6fdf96df589a7e5a1c', 'firma_1_123456789_1778561137.jpeg'),
(8, 10, 123456789, '2026-05-11 23:49:47', '76d461fea97f22af0ab212f5f02dec644b6694e2cc8163aed5013924fc6baf40', 'firma_10_123456789_1778561387.jpeg'),
(9, 13, 123456789, '2026-05-11 23:55:44', '5fc311f247bceb45af766e563f46c94e1371c0a8ddcf191964f11d1e478e69df', 'firma_13_123456789_1778561744.png'),
(10, 11, 123456789, '2026-05-12 00:05:07', '233b2ae26c422beca5af1df3186011bebfe3185129273417283859935bacfb49', 'firma_11_123456789_1778562307.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partes_contratos`
--

CREATE TABLE `partes_contratos` (
  `id_parte` int(11) NOT NULL,
  `id_contrato` int(11) NOT NULL,
  `nombre_parte` varchar(100) NOT NULL,
  `rol_parte` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci COMMENT='Partes de los contratos';

--
-- Volcado de datos para la tabla `partes_contratos`
--

INSERT INTO `partes_contratos` (`id_parte`, `id_contrato`, `nombre_parte`, `rol_parte`) VALUES
(1, 2, 'DIANA RAMIREZ', 'Cliente'),
(4, 5, 'SF', 'Proveedor'),
(5, 6, 'SF', 'Cliente'),
(6, 7, 'tkfuyf', 'Proveedor'),
(7, 8, 'aef', 'Proveedor'),
(8, 9, 'DIANA RAMIREZ', 'Cliente'),
(19, 4, 'DIANA RAMIREZ', 'Cliente'),
(20, 4, 'SAMUEL DIAZ', 'Proveedor'),
(21, 1, 'SF', 'Cliente'),
(22, 10, 'Harold Hernandez', 'Proveedor'),
(24, 12, 'SF', 'Proveedor'),
(25, 13, 'asF', 'Cliente'),
(26, 11, 'adg', 'Proveedor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `email_usuario` varchar(100) NOT NULL,
  `contraseña_usuario` varchar(200) NOT NULL,
  `estado_usuario` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci COMMENT='Usuarios para el logIn';

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_usuario`, `email_usuario`, `contraseña_usuario`, `estado_usuario`) VALUES
(123456789, 'Usuario Prueba', 'desarrollador9@gmail.com', '$2y$10$udTFgeQWl3dRqVGCultYveOK.qSezxu0zEfM/DtPwQ86YEg1Ka.OO', 'ACTIVO');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contratos`
--
ALTER TABLE `contratos`
  ADD PRIMARY KEY (`id_contrato`);

--
-- Indices de la tabla `firmas_contratos`
--
ALTER TABLE `firmas_contratos`
  ADD PRIMARY KEY (`id_firma`);

--
-- Indices de la tabla `partes_contratos`
--
ALTER TABLE `partes_contratos`
  ADD PRIMARY KEY (`id_parte`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `contratos`
--
ALTER TABLE `contratos`
  MODIFY `id_contrato` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `firmas_contratos`
--
ALTER TABLE `firmas_contratos`
  MODIFY `id_firma` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `partes_contratos`
--
ALTER TABLE `partes_contratos`
  MODIFY `id_parte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123456790;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
