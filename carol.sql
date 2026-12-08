-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-12-2026 a las 01:27:22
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
-- Base de datos: `carol`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `codigo` varchar(50) NOT NULL,
  `descripcion` varchar(20) NOT NULL,
  `Precio` int(5) NOT NULL,
  `cantidad` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`codigo`, `descripcion`, `Precio`, `cantidad`) VALUES
('AAAA', 'Lapiz HB', 6, 6),
('AAAB', 'Pluma azul', 8, 80),
('AAAC', 'Borrador blanco', 5, 60),
('AAAD', 'Regla de 30 cm', 12, 50),
('AAAE', 'Cuaderno profesional', 35, 50),
('AAAF', 'Paquete de hojas bla', 95, 80),
('AAAG', 'Caja de colores de 1', 45, 30),
('AAAH', 'Marcador permanente ', 18, 35),
('AAAI', 'Tijeras escolares', 22, 0),
('AAAJ', 'Pegamento en barra', 15, 1000),
('AAAK', 'Sacapuntas escolar', 6, 55),
('AAAL', 'Carpeta tamaño carta', 20, 40),
('AAAM', 'Cinta adhesiva trans', 13, 35),
('AAAN', 'Folder tamaño carta', 4, 95),
('AAAO', 'Caja de crayones', 28, 25),
('AAAP', 'Notas adhesivas', 18, 30),
('AAAQ', 'Goma moldeable', 9, 0),
('AAAR', 'Compas escolar', 25, 15),
('AAAS', 'Libreta de raya', 22, 50),
('AAAT', 'Sobre amarillo tamañ', 4, 70);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `Empresa` varchar(20) NOT NULL,
  `correo` varchar(40) NOT NULL,
  `codigo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`Empresa`, `correo`, `codigo`) VALUES
('Distribuidora Escola', 'ventas@escolardelcentro.com', 'AAAA'),
('Papeleria y Utiles d', 'contacto@utilesnorte.com', 'AAAB'),
('Suministros Escolare', 'ventas@suministrosemx.com', 'AAAC'),
('Regalos y Papeleria ', 'info@papeleriauniversal.com', 'AAAD'),
('Cuadernos del Pacifi', 'ventas@cuadernospacifico.com', 'AAAE'),
('Papelera Nacional', 'contacto@papeleranacional.com', 'AAAF'),
('Colores y Arte SA', 'ventas@coloresyarte.com', 'AAAG'),
('Marcadores Profesion', 'info@marcadorespro.com', 'AAAH'),
('Distribuidora de Tij', 'ventas@tijerasmx.com', 'AAAI'),
('Pegamentos industria', 'naomi.mejiaugalde24@cbtis145.mx', 'AAAJ'),
('Articulos Escolares ', 'ventas@escolaresrivera.com', 'AAAK'),
('Carpetas y Archivos ', 'info@carpetasyarchivos.com', 'AAAL'),
('Adhesivos Mexicanos', 'ventas@adhesivosmex.com', 'AAAM'),
('Papeles y Folders de', 'contacto@foldersdelsur.com', 'AAAN'),
('Crayones y Colores S', 'ventas@crayonesycolores.com', 'AAAO'),
('Oficina Creativa MX', 'info@oficinacreativa.com', 'AAAP'),
('Gomas y Material Esc', 'ventas@gomasescolares.com', 'AAAQ'),
('Instrumentos de Dibu', 'contacto@instrumentosdibujo.com', 'AAAR'),
('Libretas Escolares d', 'ventas@libretasbajio.com', 'AAAS'),
('Sobres y Empaques Me', 'info@sobresempaques.com', 'AAAT');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_sistema`
--

CREATE TABLE `usuarios_sistema` (
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave_hash` varchar(255) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios_sistema`
--

INSERT INTO `usuarios_sistema` (`id_usuario`, `usuario`, `clave_hash`, `activo`, `creado_en`) VALUES
(1, 'alfredo', '$2y$12$pLHGrHr9h80CHmRRt.sg7eG0qsbQjJWq8/s7cdO/1hQ8qq6farw4C', 1, '2026-12-07 23:47:39');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`codigo`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`codigo`);

--
-- Indices de la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  MODIFY `id_usuario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
