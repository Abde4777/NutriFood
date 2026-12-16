-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-12-2026 a las 23:47:55
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `nutrifood_db`
--
CREATE DATABASE IF NOT EXISTS `nutrifood_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `nutrifood_db`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alimentos`
--

CREATE TABLE `alimentos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `ingredientes` text DEFAULT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `kcal` decimal(7,2) DEFAULT NULL COMMENT 'Por 100 g',
  `grasas` decimal(7,2) DEFAULT NULL COMMENT 'Por 100 g',
  `grasas_saturadas` decimal(7,2) DEFAULT NULL COMMENT 'Por 100 g',
  `hidratos` decimal(7,2) DEFAULT NULL COMMENT 'Por 100 g',
  `azucares` decimal(7,2) DEFAULT NULL COMMENT 'Por 100 g',
  `fibra` decimal(7,2) DEFAULT NULL COMMENT 'Por 100 g',
  `proteinas` decimal(7,2) DEFAULT NULL COMMENT 'Por 100 g',
  `sal` decimal(7,2) DEFAULT NULL COMMENT 'Por 100 g',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `alimentos`
--

INSERT INTO `alimentos` (`id`, `nombre`, `descripcion`, `ingredientes`, `categoria_id`, `usuario_id`, `imagen`, `kcal`, `grasas`, `grasas_saturadas`, `hidratos`, `azucares`, `fibra`, `proteinas`, `sal`, `creado_en`, `actualizado_en`) VALUES
(1, 'Café instantáneo en polvo', 'Café instantáneo en polvo, sin preparar.', 'Café instantáneo.', 7, 3, 'cafe_instantaneo.jpg', 353.00, 0.50, 0.20, 75.40, 0.00, 0.00, 12.20, 0.09, '2026-12-11 17:05:44', '2026-12-16 21:24:34'),
(3, 'Pechuga de pollo', 'Carne magra con un alto contenido de proteínas.', 'Pechuga de pollo.', 4, NULL, 'pechuga_pollo.jpg', 165.00, 3.60, 1.00, 0.00, 0.00, 0.00, 31.00, 0.07, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(4, 'Quinoa seca', 'Quinoa en seco, antes de cocinar.', 'Quinoa.', 3, NULL, 'quinoa_seca.jpg', 368.00, 6.07, 0.71, 64.16, 4.57, 7.00, 14.12, 0.02, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(5, 'Arroz integral seco', 'Arroz integral en seco, antes de cocinar.', 'Arroz integral.', 3, NULL, 'arroz_integral_seco.jpg', 367.00, 2.68, 0.60, 76.69, 0.85, 3.60, 7.50, 0.01, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(6, 'Tortitas de arroz', 'Producto elaborado principalmente con arroz.', 'Arroz y sal.', 3, NULL, 'tortitas_arroz.png', 387.00, 2.80, 0.60, 81.00, 0.90, 3.50, 7.50, 0.40, '2026-12-11 17:05:44', '2026-12-11 17:53:37'),
(7, 'Tostadas pan integral', 'Alimento que aporta carbohidratos y fibra.', 'Harina integral de trigo, agua, levadura y sal.', 3, NULL, 'pan_integral.png', 350.00, 4.20, 0.80, 65.00, 5.00, 8.00, 13.00, 1.20, '2026-12-11 17:05:44', '2026-12-11 17:53:30'),
(8, 'Copos de avena', 'Cereal que aporta fibra y carbohidratos.', 'Avena integral.', 3, NULL, 'avena.png', 389.00, 6.90, 1.20, 66.30, 0.99, 10.60, 16.90, 0.01, '2026-12-11 17:05:44', '2026-12-11 17:53:26'),
(9, 'Aguacate', 'Fruta con un contenido destacado de grasas insaturadas.', 'Aguacate.', 1, NULL, 'aguacate.jpg', 160.00, 14.70, 2.10, 8.50, 0.70, 6.70, 2.00, 0.01, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(10, 'Naranja', 'Fruta cítrica con contenido de vitamina C.', 'Naranja.', 1, NULL, 'naranja.jpg', 47.00, 0.10, 0.02, 11.80, 9.40, 2.40, 0.90, 0.00, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(11, 'Plátano', 'Fruta energética que aporta carbohidratos y potasio.', 'Plátano.', 1, NULL, 'platano.jpg', 89.00, 0.30, 0.11, 22.80, 12.20, 2.60, 1.10, 0.00, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(12, 'Manzana', 'Fruta fresca de sabor dulce y textura crujiente.', 'Manzana.', 1, NULL, 'manzana.jpg', 52.00, 0.20, 0.03, 13.80, 10.40, 2.40, 0.30, 0.00, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(13, 'Almendras', 'Fruto seco con grasas insaturadas, fibra y proteínas.', 'Almendras.', 9, NULL, 'almendras.jpg', 579.00, 49.90, 3.80, 21.60, 4.40, 12.50, 21.20, 0.01, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(14, 'Crema de cacahuete', 'Contiene grasas y proteínas.', 'Cacahuetes tostados.', 9, NULL, 'crema_cacahuete.png', 588.00, 50.00, 10.00, 20.00, 9.00, 6.00, 25.00, 0.50, '2026-12-11 17:05:44', '2026-12-11 17:53:10'),
(16, 'Yogur griego natural', 'Fuente de proteínas y calcio.', 'Leche, nata y fermentos lácticos.', 6, NULL, 'yogur_griego.png', 97.00, 5.00, 3.30, 3.98, 3.98, 0.00, 9.00, 0.10, '2026-12-11 17:05:44', '2026-12-11 17:53:16'),
(17, 'Garbanzos secos', 'Garbanzos secos, antes de cocinar.', 'Garbanzos.', 8, NULL, 'garbanzos_secos.jpg', 378.00, 6.04, 0.60, 62.95, 10.70, 12.20, 20.47, 0.06, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(18, 'Lentejas secas', 'Lentejas secas, antes de cocinar.', 'Lentejas.', 8, NULL, 'lentejas_secas.jpg', 352.00, 1.06, 0.15, 63.10, 2.03, 10.70, 24.63, 0.02, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(19, 'Hummus', 'Preparado de garbanzos que aporta fibra y proteínas.', 'Garbanzos, tahini de sésamo, aceite de oliva, limón, ajo y sal.', 8, NULL, 'hummus.png', 166.00, 9.60, 1.40, 14.30, 0.30, 6.00, 7.90, 0.60, '2026-12-11 17:05:44', '2026-12-11 17:52:59'),
(20, 'Salmón fresco', 'Pescado que aporta proteínas y grasas saludables.', 'Salmón.', 5, NULL, 'salmon_fresco.jpg', 208.00, 13.40, 3.10, 0.00, 0.00, 0.00, 20.40, 0.06, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(21, 'Atún claro al natural', 'Alimento que destaca por su contenido en proteínas.', 'Atún, agua y sal.', 5, NULL, 'atun.png', 116.00, 0.80, 0.20, 0.00, 0.00, 0.00, 25.50, 0.80, '2026-12-11 17:05:44', '2026-12-11 17:52:43'),
(22, 'Chocolate 85%', 'Chocolate con un alto porcentaje de cacao.', 'Pasta de cacao, manteca de cacao, cacao en polvo y azúcar.', 10, NULL, 'chocolate_85.webp', 598.00, 42.60, 25.00, 19.60, 11.00, 10.90, 12.80, 0.02, '2026-12-11 17:05:44', '2026-12-11 17:52:51'),
(23, 'Patata cocida', 'Alimento rico en carbohidratos, preparado mediante cocción.', 'Patata.', 2, NULL, 'patata_cocida.jpg', 87.00, 0.10, 0.03, 20.10, 0.90, 1.80, 1.90, 0.01, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(24, 'Tomate', 'Verdura fresca que se utiliza en ensaladas y otros platos.', 'Tomate.', 2, NULL, 'tomate.jpg', 18.00, 0.20, 0.03, 3.90, 2.60, 1.20, 0.90, 0.01, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(25, 'Zanahoria', 'Verdura crujiente que puede consumirse cruda o cocinada.', 'Zanahoria.', 2, NULL, 'zanahoria.jpg', 41.00, 0.20, 0.04, 9.60, 4.70, 2.80, 0.90, 0.07, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(26, 'Brócoli', 'Verdura que aporta fibra y vitaminas.', 'Brócoli.', 2, NULL, 'brocoli.jpg', 34.00, 0.40, 0.08, 6.60, 1.70, 2.60, 2.80, 0.03, '2026-12-11 17:05:44', '2026-12-11 18:18:39'),
(27, 'Anacardos', 'Són frutos secos muy ricos.', 'Anacardos.', 9, NULL, 'alimento_6b215d85351d25.74090577.jpg', 590.00, 20.00, 4.00, 10.00, 2.00, 9.00, 20.00, 3.00, '2026-12-15 15:32:21', '2026-12-15 15:32:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `busquedas`
--

CREATE TABLE `busquedas` (
  `id` int(10) UNSIGNED NOT NULL,
  `termino` varchar(255) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `busquedas`
--

INSERT INTO `busquedas` (`id`, `termino`, `fecha`) VALUES
(1, 'atun', '2026-12-16 21:47:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `icono` varchar(16) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `icono`) VALUES
(1, 'Fruta', '🍎'),
(2, 'Verduras', '🥕'),
(3, 'Cereales', '🌾'),
(4, 'Carnes', '🥩'),
(5, 'Pescado', '🐟'),
(6, 'Lácteos', '🥛'),
(7, 'Bebidas', '🥤'),
(8, 'Legumbres', '🫘'),
(9, 'Frutos secos', '🥜'),
(10, 'Snacks', '🍬');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nickname` varchar(50) NOT NULL,
  `fullname` varchar(120) DEFAULT NULL,
  `email` varchar(254) NOT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `social_provider` varchar(30) DEFAULT NULL,
  `social_id` varchar(100) DEFAULT NULL,
  `foto_usuario` varchar(255) DEFAULT NULL,
  `remember_me_token` char(64) DEFAULT NULL,
  `remember_me_expiry` datetime DEFAULT NULL,
  `admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nickname`, `fullname`, `email`, `password_hash`, `creado_en`, `social_provider`, `social_id`, `foto_usuario`, `remember_me_token`, `remember_me_expiry`, `admin`) VALUES
(3, 'Luns47', NULL, 'luns123@gmail.com', '$2y$10$.1RD3BjTWK0gH0BKUrkK1uuHt1paSHW1sFiS/iHNCwAPsMX8fTogm', '2026-12-16 21:23:14', NULL, NULL, 'usuario_6b230dd9d5c6e2.88005211.png', NULL, NULL, 1),
(4, 'demo_nutri_01', 'Ana García', 'demo.nutri.01@example.com', '$2y$10$DUMuqrx1wjPQIILX90Z2neoFZNpv4M9TSm6azVn9GW7XGs6gxyKNq', '2026-12-16 21:31:41', NULL, NULL, NULL, NULL, NULL, 0),
(5, 'demo_nutri_02', 'Luis Martínez', 'demo.nutri.02@example.com', '$2y$10$LNT7pfl699JBObwfQo3m..Y1xQrzrCbm2njb1A6Dm2b9AlXfgs7P.', '2026-12-16 21:31:41', NULL, NULL, NULL, NULL, NULL, 0),
(6, 'demo_nutri_03', 'Marta López', 'demo.nutri.03@example.com', '$2y$10$aP5e.gp8U7RZaNSCCzE0o.HSGLqvuwC5jNC41s2viZaqhriLBODh6', '2026-12-16 21:31:41', NULL, NULL, NULL, NULL, NULL, 0),
(7, 'demo_nutri_04', 'Pablo Sánchez', 'demo.nutri.04@example.com', '$2y$10$D3By79itsMibQBOr4EaEtO.FNqSfYJxvj6/3WjrJaWeXwTIlQ5.jm', '2026-12-16 21:31:41', NULL, NULL, NULL, NULL, NULL, 0),
(8, 'demo_nutri_05', 'Lucía Fernández', 'demo.nutri.05@example.com', '$2y$10$TtE3PoGDNv85gxSCNIT9AeSwHeeFQVAM3Kw2ESegAnHYjWkYevGtG', '2026-12-16 21:31:41', NULL, NULL, NULL, NULL, NULL, 0),
(9, 'demo_nutri_06', 'Diego Romero', 'demo.nutri.06@example.com', '$2y$10$y.HkX96It8wr15pqfPLU4ud202f8vJ1llnOgWuLDHgxc/dMg6rX5O', '2026-12-16 21:31:41', NULL, NULL, NULL, NULL, NULL, 0),
(10, 'demo_nutri_07', 'Elena Torres', 'demo.nutri.07@example.com', '$2y$10$yXC6/v7l4HNbzP/Fkmi/s.82YhvCccbawt2DiZGRt587r9BGWpQjy', '2026-12-16 21:31:41', NULL, NULL, NULL, NULL, NULL, 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alimentos`
--
ALTER TABLE `alimentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_alimentos_categoria` (`categoria_id`),
  ADD KEY `idx_alimentos_usuario` (`usuario_id`);

--
-- Indices de la tabla `busquedas`
--
ALTER TABLE `busquedas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nickname` (`nickname`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `uq_usuario_cuenta_social` (`social_provider`,`social_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alimentos`
--
ALTER TABLE `alimentos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `busquedas`
--
ALTER TABLE `busquedas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alimentos`
--
ALTER TABLE `alimentos`
  ADD CONSTRAINT `fk_alimentos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_alimentos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
