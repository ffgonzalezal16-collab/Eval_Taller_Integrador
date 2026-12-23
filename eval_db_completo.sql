-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-11-2026 a las 23:02:26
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
-- Base de datos: `eval_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alertas_stock`
--

CREATE TABLE `alertas_stock` (
  `id_alerta` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `ubicacion` enum('Bodega','Local') NOT NULL,
  `stock_actual` int(11) NOT NULL,
  `mensaje` varchar(255) NOT NULL,
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(10) UNSIGNED NOT NULL,
  `rut_identificador` varchar(20) NOT NULL,
  `razon_social` varchar(150) NOT NULL,
  `giro` varchar(120) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras`
--

CREATE TABLE `compras` (
  `id_compra` int(10) UNSIGNED NOT NULL,
  `id_proveedor` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `num_factura` varchar(50) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `total` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_compras`
--

CREATE TABLE `detalle_compras` (
  `id_detalle_compra` int(10) UNSIGNED NOT NULL,
  `id_compra` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `costo_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id_detalle_venta` int(10) UNSIGNED NOT NULL,
  `id_venta` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_inventario`
--

CREATE TABLE `movimientos_inventario` (
  `id_movimiento` int(10) UNSIGNED NOT NULL,
  `id_producto` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `tipo` enum('Traspaso','Merma','Ajuste') NOT NULL,
  `origen` enum('Bodega','Local','Externo') NOT NULL,
  `destino` enum('Bodega','Local','Baja') NOT NULL,
  `cantidad` int(11) NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(10) UNSIGNED NOT NULL,
  `id_categoria` int(10) UNSIGNED NOT NULL,
  `codigo_sku` varchar(50) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio_compra` decimal(10,2) NOT NULL DEFAULT 0.00,
  `precio_mayorista` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_bodega` int(11) NOT NULL DEFAULT 0,
  `stock_local` int(11) NOT NULL DEFAULT 0,
  `stock_minimo` int(11) NOT NULL DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int(10) UNSIGNED NOT NULL,
  `rut_identificador` varchar(20) NOT NULL,
  `razon_social` varchar(150) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(10) UNSIGNED NOT NULL,
  `nombre_rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'SuperAdmin'),
(2, 'Admin'),
(3, 'Vendedor'),
(4, 'bodeguero'),
(5, 'repartidor'),
(6, 'cajero');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `id_rol` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `genero` enum('hombre','mujer') NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `email` varchar(120) NOT NULL,
  `telefono` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre`, `apellido`, `genero`, `fecha_nacimiento`, `email`, `telefono`, `password`, `estado`) VALUES
(1, 1, 'Fernando ', 'Gonzalez', 'hombre', '2004-08-20', 'loquesea@gmail.com', '9 6684 7536', 'Admin123', 1),
(2, 1, 'Joel ', 'Seura', 'hombre', '2004-03-02', 'loquesea2@gmail.com', '', 'Crispy64*', 1),
(3, 1, 'Vicente ', 'Prado', 'hombre', '2004-12-29', 'loquesea3@alumnos.ucentral.cl', '', 'BaseDeDatos777', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(10) UNSIGNED NOT NULL,
  `id_cliente` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `tipo_documento` enum('Boleta','Factura') NOT NULL DEFAULT 'Factura',
  `estado_pago` enum('Pagado','Pendiente','Anulado') NOT NULL DEFAULT 'Pagado',
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `total` decimal(12,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `alertas_stock`
--
ALTER TABLE `alertas_stock`
  ADD PRIMARY KEY (`id_alerta`),
  ADD KEY `fk_alertas_productos` (`id_producto`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `rut_identificador` (`rut_identificador`);

--
-- Indices de la tabla `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_compras_proveedores` (`id_proveedor`),
  ADD KEY `fk_compras_usuarios` (`id_usuario`);

--
-- Indices de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD PRIMARY KEY (`id_detalle_compra`),
  ADD KEY `fk_detcompra_compras` (`id_compra`),
  ADD KEY `fk_detcompra_productos` (`id_producto`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id_detalle_venta`),
  ADD KEY `fk_detventa_ventas` (`id_venta`),
  ADD KEY `fk_detventa_productos` (`id_producto`);

--
-- Indices de la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `fk_movimientos_productos` (`id_producto`),
  ADD KEY `fk_movimientos_usuarios` (`id_usuario`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD UNIQUE KEY `codigo_sku` (`codigo_sku`),
  ADD KEY `fk_productos_categorias` (`id_categoria`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`),
  ADD UNIQUE KEY `rut_identificador` (`rut_identificador`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_usuarios_roles` (`id_rol`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_ventas_clientes` (`id_cliente`),
  ADD KEY `fk_ventas_usuarios` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `alertas_stock`
--
ALTER TABLE `alertas_stock`
  MODIFY `id_alerta` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  MODIFY `id_detalle_compra` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id_detalle_venta` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  MODIFY `id_movimiento` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `alertas_stock`
--
ALTER TABLE `alertas_stock`
  ADD CONSTRAINT `fk_alertas_productos` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_compras_proveedores` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`),
  ADD CONSTRAINT `fk_compras_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `detalle_compras`
--
ALTER TABLE `detalle_compras`
  ADD CONSTRAINT `fk_detcompra_compras` FOREIGN KEY (`id_compra`) REFERENCES `compras` (`id_compra`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detcompra_productos` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `fk_detventa_productos` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_detventa_ventas` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE;

--
-- Filtros para la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD CONSTRAINT `fk_movimientos_productos` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `fk_movimientos_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_productos_categorias` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_roles` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_ventas_clientes` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `fk_ventas_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);
COMMIT;


-- ============================================================
-- Migración eval_db: envíos + imagen de producto
-- Ejecutar sobre la base de datos eval_db ya existente
-- (phpMyAdmin -> eval_db -> Importar)
-- ============================================================

-- ------------------------------------------------------------
-- 1) Imagen del producto (se guarda la ruta del archivo)
-- ------------------------------------------------------------
ALTER TABLE `productos`
  ADD COLUMN `imagen` varchar(255) DEFAULT NULL AFTER `descripcion`;

-- ------------------------------------------------------------
-- 2) Camiones
-- ------------------------------------------------------------
CREATE TABLE `camiones` (
  `id_camion` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `patente` varchar(10) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `estado` enum('Disponible','En ruta') NOT NULL DEFAULT 'Disponible',
  PRIMARY KEY (`id_camion`),
  UNIQUE KEY `patente` (`patente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 3) Viajes (un camión + un repartidor en una salida)
-- ------------------------------------------------------------
CREATE TABLE `viajes` (
  `id_viaje` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_camion` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `fecha_salida` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_regreso` datetime DEFAULT NULL,
  `estado` enum('Programado','En ruta','Finalizado') NOT NULL DEFAULT 'Programado',
  PRIMARY KEY (`id_viaje`),
  KEY `fk_viajes_camiones` (`id_camion`),
  KEY `fk_viajes_usuarios` (`id_usuario`),
  CONSTRAINT `fk_viajes_camiones` FOREIGN KEY (`id_camion`) REFERENCES `camiones` (`id_camion`),
  CONSTRAINT `fk_viajes_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 4) Envíos (una venta despachada; máximo un envío por venta)
--    id_viaje puede ser NULL mientras no tenga camión asignado
-- ------------------------------------------------------------
CREATE TABLE `envios` (
  `id_envio` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_venta` int(10) UNSIGNED NOT NULL,
  `id_viaje` int(10) UNSIGNED DEFAULT NULL,
  `direccion_entrega` varchar(200) NOT NULL,
  `estado` enum('Pendiente','En ruta','Entregado','No entregado') NOT NULL DEFAULT 'Pendiente',
  `fecha_entrega` datetime DEFAULT NULL,
  PRIMARY KEY (`id_envio`),
  UNIQUE KEY `id_venta` (`id_venta`),
  KEY `fk_envios_viajes` (`id_viaje`),
  CONSTRAINT `fk_envios_ventas` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE,
  CONSTRAINT `fk_envios_viajes` FOREIGN KEY (`id_viaje`) REFERENCES `viajes` (`id_viaje`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 5) Procedimiento: crear un envío a partir de una venta
--    - valida que la venta exista y no esté anulada
--    - valida que no tenga ya un envío
--    - valida que el viaje exista (si se indica)
--    - copia la dirección del cliente al envío
--    Devuelve el id del envío creado.
-- ------------------------------------------------------------
DROP PROCEDURE IF EXISTS `sp_crear_envio`;
DELIMITER $$
CREATE PROCEDURE `sp_crear_envio`(IN p_id_venta INT UNSIGNED, IN p_id_viaje INT UNSIGNED)
BEGIN
    DECLARE v_estado_pago VARCHAR(20);
    DECLARE v_direccion VARCHAR(200);

    SELECT v.estado_pago, c.direccion
      INTO v_estado_pago, v_direccion
      FROM ventas v
      INNER JOIN clientes c ON c.id_cliente = v.id_cliente
     WHERE v.id_venta = p_id_venta;

    IF v_estado_pago IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La venta no existe';
    END IF;

    IF v_estado_pago = 'Anulado' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede crear un envío para una venta anulada';
    END IF;

    IF EXISTS (SELECT 1 FROM envios WHERE id_venta = p_id_venta) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La venta ya tiene un envío registrado';
    END IF;

    IF v_direccion IS NULL OR TRIM(v_direccion) = '' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El cliente no tiene dirección registrada';
    END IF;

    IF p_id_viaje IS NOT NULL AND NOT EXISTS (SELECT 1 FROM viajes WHERE id_viaje = p_id_viaje) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El viaje indicado no existe';
    END IF;

    INSERT INTO envios (id_venta, id_viaje, direccion_entrega)
    VALUES (p_id_venta, p_id_viaje, v_direccion);

    SELECT LAST_INSERT_ID() AS id_envio;
END$$
DELIMITER ;

USE `eval_db`;
ALTER TABLE `usuarios` ADD COLUMN `foto` varchar(255) DEFAULT NULL;


-- ============================================================
-- Migración eval_db: acceso de clientes, logo y estado del pedido
-- Ejecutar DESPUÉS de envios_migracion.sql
-- (phpMyAdmin -> eval_db -> Importar)
-- ============================================================

-- ------------------------------------------------------------
-- 1) Nuevo rol: Cliente (id 7)
-- ------------------------------------------------------------
INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES (7, 'Cliente');

-- ------------------------------------------------------------
-- 2) Logo del cliente (se guarda la ruta del archivo)
-- ------------------------------------------------------------
ALTER TABLE `clientes`
  ADD COLUMN `logo` varchar(255) DEFAULT NULL AFTER `direccion`;

-- ------------------------------------------------------------
-- 3) Un usuario con rol Cliente pertenece a una empresa (clientes)
--    - un cliente tiene como máximo un usuario de acceso
--    - rol Cliente  => id_cliente obligatorio
--    - otro rol     => id_cliente debe quedar vacío
-- ------------------------------------------------------------
ALTER TABLE `usuarios`
  ADD COLUMN `id_cliente` int(10) UNSIGNED DEFAULT NULL AFTER `id_rol`,
  ADD UNIQUE KEY `id_cliente` (`id_cliente`),
  ADD CONSTRAINT `fk_usuarios_clientes` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `chk_usuarios_cliente` CHECK ((`id_rol` = 7) = (`id_cliente` IS NOT NULL));

-- ------------------------------------------------------------
-- 4) Estado del pedido (además de estado_pago, que ya existía)
--    sirve tanto para ventas con despacho como para retiro en local
-- ------------------------------------------------------------
ALTER TABLE `ventas`
  ADD COLUMN `estado_pedido` enum('Pendiente','En preparación','Listo para entrega','Entregado') NOT NULL DEFAULT 'Pendiente' AFTER `estado_pago`;

-- ============================================================
-- Migración eval_db: tienda online, pagos, procedimientos y triggers
-- Ejecutar DESPUÉS de envios_migracion.sql y cliente_roles_migracion.sql
-- (phpMyAdmin -> eval_db -> Importar)
-- ============================================================

-- ------------------------------------------------------------
-- 1) Datos de catálogo y precios en productos
--    precio_unitario = precio normal; precio_mayorista aplica desde
--    cantidad_minima_mayorista unidades. Precios netos (+ IVA 19%).
-- ------------------------------------------------------------
ALTER TABLE `productos`
  ADD COLUMN `precio_unitario` decimal(10,2) NOT NULL DEFAULT 0.00 AFTER `precio_compra`,
  ADD COLUMN `cantidad_minima_mayorista` int(11) NOT NULL DEFAULT 1 AFTER `precio_mayorista`,
  ADD COLUMN `material` varchar(60) DEFAULT NULL,
  ADD COLUMN `capacidad_ml` int(11) DEFAULT NULL,
  ADD COLUMN `uso` varchar(60) DEFAULT NULL;

-- Foto de perfil de los usuarios internos (la ruta del archivo, no la imagen)
ALTER TABLE `usuarios` ADD COLUMN `foto` varchar(255) DEFAULT NULL;

-- ------------------------------------------------------------
-- 2) Una línea por producto en cada venta (evita duplicados)
-- ------------------------------------------------------------
ALTER TABLE `detalle_ventas`
  ADD UNIQUE KEY `uq_detventa_venta_producto` (`id_venta`, `id_producto`);

-- ------------------------------------------------------------
-- 3) Neto e IVA en ventas (total = neto + iva)
-- ------------------------------------------------------------
ALTER TABLE `ventas`
  ADD COLUMN `neto` decimal(12,2) NOT NULL DEFAULT 0.00 AFTER `fecha`,
  ADD COLUMN `iva` decimal(12,2) NOT NULL DEFAULT 0.00 AFTER `neto`;

-- ------------------------------------------------------------
-- 4) Pagos (cada intento queda registrado, aprobado o rechazado)
-- ------------------------------------------------------------
CREATE TABLE `pagos` (
  `id_pago` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_venta` int(10) UNSIGNED NOT NULL,
  `metodo` enum('Webpay','Transferencia','PayPal') NOT NULL,
  `estado` enum('Aprobado','Rechazado') NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pago`),
  KEY `fk_pagos_ventas` (`id_venta`),
  CONSTRAINT `fk_pagos_ventas` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 5) Contraseñas con bcrypt para las cuentas que estaban en texto plano
-- ------------------------------------------------------------
UPDATE `usuarios` SET `password` = '$2y$10$KKhjbcr.vrrAVNd0osfa3OR7JHBcUQmpbtWkBOvJ86ctaWp8ehkIi' WHERE `id_usuario` = 1 AND `password` NOT LIKE '$2y$%';
UPDATE `usuarios` SET `password` = '$2y$10$oY2/AgCFqayzF/byYY0v1uwwx8JmzLM.RWckECeZbkCQAwHKbYPGO' WHERE `id_usuario` = 2 AND `password` NOT LIKE '$2y$%';
UPDATE `usuarios` SET `password` = '$2y$10$fOFMF0zrnv620uFN0T5f/OwBTZHFwB48mZpqo4e58J6wQfrmNEGjq' WHERE `id_usuario` = 3 AND `password` NOT LIKE '$2y$%';

-- ============================================================
-- PROCEDIMIENTOS ALMACENADOS (se llaman desde PHP)
-- ============================================================
DROP PROCEDURE IF EXISTS `sp_crear_venta`;
DROP PROCEDURE IF EXISTS `sp_agregar_detalle_venta`;
DROP PROCEDURE IF EXISTS `sp_registrar_pago`;
DROP PROCEDURE IF EXISTS `sp_anular_venta`;
DROP PROCEDURE IF EXISTS `sp_registrar_movimiento`;

DELIMITER $$

-- Crea la cabecera de una venta (queda pendiente de pago). Devuelve id_venta.
CREATE PROCEDURE `sp_crear_venta`(IN p_id_cliente INT UNSIGNED, IN p_id_usuario INT UNSIGNED, IN p_tipo_documento VARCHAR(10))
BEGIN
    IF NOT EXISTS (SELECT 1 FROM clientes WHERE id_cliente = p_id_cliente) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El cliente no existe';
    END IF;
    IF p_tipo_documento NOT IN ('Boleta', 'Factura') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tipo de documento inválido';
    END IF;

    INSERT INTO ventas (id_cliente, id_usuario, tipo_documento, estado_pago, estado_pedido, neto, iva, total)
    VALUES (p_id_cliente, p_id_usuario, p_tipo_documento, 'Pendiente', 'Pendiente', 0, 0, 0);

    SELECT LAST_INSERT_ID() AS id_venta;
END$$

-- Agrega un producto a una venta pendiente: elige el precio (mayorista si
-- llega a la cantidad mínima), inserta la línea y recalcula neto, IVA y total.
-- El descuento de stock y su validación los hacen los triggers de detalle_ventas.
CREATE PROCEDURE `sp_agregar_detalle_venta`(IN p_id_venta INT UNSIGNED, IN p_id_producto INT UNSIGNED, IN p_cantidad INT)
BEGIN
    DECLARE v_estado_pago VARCHAR(20);
    DECLARE v_precio_unitario DECIMAL(10,2);
    DECLARE v_precio_mayorista DECIMAL(10,2);
    DECLARE v_minimo INT;
    DECLARE v_precio DECIMAL(10,2);
    DECLARE v_neto DECIMAL(12,2);
    DECLARE v_iva DECIMAL(12,2);

    IF p_cantidad IS NULL OR p_cantidad <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La cantidad debe ser mayor a cero';
    END IF;

    SELECT estado_pago INTO v_estado_pago FROM ventas WHERE id_venta = p_id_venta;
    IF v_estado_pago IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La venta no existe';
    END IF;
    IF v_estado_pago <> 'Pendiente' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se pueden agregar productos a una venta pendiente de pago';
    END IF;

    SELECT precio_unitario, precio_mayorista, cantidad_minima_mayorista
      INTO v_precio_unitario, v_precio_mayorista, v_minimo
      FROM productos WHERE id_producto = p_id_producto;
    IF v_precio_unitario IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El producto no existe';
    END IF;

    IF v_precio_mayorista > 0 AND p_cantidad >= v_minimo THEN
        SET v_precio = v_precio_mayorista;
    ELSE
        SET v_precio = v_precio_unitario;
    END IF;

    INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal)
    VALUES (p_id_venta, p_id_producto, p_cantidad, v_precio, p_cantidad * v_precio);

    SELECT IFNULL(SUM(subtotal), 0) INTO v_neto FROM detalle_ventas WHERE id_venta = p_id_venta;
    SET v_iva = ROUND(v_neto * 0.19, 0);
    UPDATE ventas SET neto = v_neto, iva = v_iva, total = v_neto + v_iva WHERE id_venta = p_id_venta;
END$$

-- Registra un intento de pago. Si es aprobado, la venta pasa a Pagado y a
-- preparación; si es rechazado, la venta queda pendiente para reintentar.
CREATE PROCEDURE `sp_registrar_pago`(IN p_id_venta INT UNSIGNED, IN p_metodo VARCHAR(20), IN p_aprobado TINYINT)
BEGIN
    DECLARE v_estado_pago VARCHAR(20);
    DECLARE v_total DECIMAL(12,2);

    SELECT estado_pago, total INTO v_estado_pago, v_total FROM ventas WHERE id_venta = p_id_venta;
    IF v_estado_pago IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La venta no existe';
    END IF;
    IF v_estado_pago = 'Anulado' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La venta está anulada';
    END IF;
    IF v_estado_pago = 'Pagado' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La venta ya está pagada';
    END IF;
    IF p_metodo NOT IN ('Webpay', 'Transferencia', 'PayPal') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Método de pago inválido';
    END IF;

    IF p_aprobado = 1 THEN
        INSERT INTO pagos (id_venta, metodo, estado, monto) VALUES (p_id_venta, p_metodo, 'Aprobado', v_total);
        UPDATE ventas SET estado_pago = 'Pagado', estado_pedido = 'En preparación' WHERE id_venta = p_id_venta;
    ELSE
        INSERT INTO pagos (id_venta, metodo, estado, monto) VALUES (p_id_venta, p_metodo, 'Rechazado', v_total);
    END IF;
END$$

-- Anula una venta: repone el stock y quita el envío si todavía no sale a ruta.
CREATE PROCEDURE `sp_anular_venta`(IN p_id_venta INT UNSIGNED)
BEGIN
    DECLARE v_estado_pago VARCHAR(20);
    DECLARE v_estado_pedido VARCHAR(30);

    SELECT estado_pago, estado_pedido INTO v_estado_pago, v_estado_pedido FROM ventas WHERE id_venta = p_id_venta;
    IF v_estado_pago IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La venta no existe';
    END IF;
    IF v_estado_pago = 'Anulado' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La venta ya está anulada';
    END IF;
    IF v_estado_pedido = 'Entregado' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede anular una venta ya entregada';
    END IF;
    IF EXISTS (SELECT 1 FROM envios WHERE id_venta = p_id_venta AND estado IN ('En ruta', 'Entregado')) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se puede anular: el envío ya salió a ruta';
    END IF;

    UPDATE productos p
      INNER JOIN detalle_ventas d ON d.id_producto = p.id_producto
       SET p.stock_bodega = p.stock_bodega + d.cantidad
     WHERE d.id_venta = p_id_venta;

    DELETE FROM envios WHERE id_venta = p_id_venta;
    UPDATE ventas SET estado_pago = 'Anulado' WHERE id_venta = p_id_venta;
END$$

-- Movimientos de inventario: traspaso Bodega<->Local o merma (baja).
-- Valida el stock de origen, actualiza productos y deja el registro.
CREATE PROCEDURE `sp_registrar_movimiento`(IN p_id_producto INT UNSIGNED, IN p_id_usuario INT UNSIGNED, IN p_tipo VARCHAR(10), IN p_origen VARCHAR(10), IN p_destino VARCHAR(10), IN p_cantidad INT, IN p_motivo VARCHAR(255))
BEGIN
    DECLARE v_bodega INT;
    DECLARE v_local INT;
    DECLARE v_origen_stock INT;

    IF p_cantidad IS NULL OR p_cantidad <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La cantidad debe ser mayor a cero';
    END IF;

    SELECT stock_bodega, stock_local INTO v_bodega, v_local FROM productos WHERE id_producto = p_id_producto;
    IF v_bodega IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El producto no existe';
    END IF;

    IF p_tipo = 'Traspaso' AND NOT ((p_origen = 'Bodega' AND p_destino = 'Local') OR (p_origen = 'Local' AND p_destino = 'Bodega')) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Un traspaso debe ir entre Bodega y Local';
    ELSEIF p_tipo = 'Merma' AND NOT (p_origen IN ('Bodega', 'Local') AND p_destino = 'Baja') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Una merma sale de Bodega o Local hacia Baja';
    ELSEIF p_tipo NOT IN ('Traspaso', 'Merma') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tipo de movimiento no soportado';
    END IF;

    IF p_origen = 'Bodega' THEN SET v_origen_stock = v_bodega; ELSE SET v_origen_stock = v_local; END IF;
    IF p_cantidad > v_origen_stock THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuficiente en el origen del movimiento';
    END IF;

    IF p_origen = 'Bodega' THEN
        UPDATE productos SET stock_bodega = stock_bodega - p_cantidad WHERE id_producto = p_id_producto;
    ELSE
        UPDATE productos SET stock_local = stock_local - p_cantidad WHERE id_producto = p_id_producto;
    END IF;
    IF p_destino = 'Bodega' THEN
        UPDATE productos SET stock_bodega = stock_bodega + p_cantidad WHERE id_producto = p_id_producto;
    ELSEIF p_destino = 'Local' THEN
        UPDATE productos SET stock_local = stock_local + p_cantidad WHERE id_producto = p_id_producto;
    END IF;

    INSERT INTO movimientos_inventario (id_producto, id_usuario, tipo, origen, destino, cantidad, motivo)
    VALUES (p_id_producto, p_id_usuario, p_tipo, p_origen, p_destino, p_cantidad, p_motivo);
END$$

-- ============================================================
-- TRIGGERS
--  Categoría A (modifican OTRA tabla, sin condicionales):
--    trg_detalle_ventas_ai, trg_detalle_compras_ai
--  Categoría B (con IF para reglas de negocio):
--    trg_detalle_ventas_bi, trg_viajes_bi
--  Adicionales: trg_viajes_bu, trg_productos_au, trg_envios_bu, trg_envios_au
-- ============================================================
DROP TRIGGER IF EXISTS `trg_detalle_ventas_ai`$$
DROP TRIGGER IF EXISTS `trg_detalle_compras_ai`$$
DROP TRIGGER IF EXISTS `trg_detalle_ventas_bi`$$
DROP TRIGGER IF EXISTS `trg_viajes_bi`$$
DROP TRIGGER IF EXISTS `trg_viajes_bu`$$
DROP TRIGGER IF EXISTS `trg_productos_au`$$
DROP TRIGGER IF EXISTS `trg_envios_bu`$$
DROP TRIGGER IF EXISTS `trg_envios_au`$$

-- A1: al vender, se descuenta el stock de bodega del producto
CREATE TRIGGER `trg_detalle_ventas_ai` AFTER INSERT ON `detalle_ventas`
FOR EACH ROW
BEGIN
    UPDATE productos SET stock_bodega = stock_bodega - NEW.cantidad WHERE id_producto = NEW.id_producto;
END$$

-- A2: al recibir una compra, se suma el stock a bodega
CREATE TRIGGER `trg_detalle_compras_ai` AFTER INSERT ON `detalle_compras`
FOR EACH ROW
BEGIN
    UPDATE productos SET stock_bodega = stock_bodega + NEW.cantidad WHERE id_producto = NEW.id_producto;
END$$

-- B1: no se puede vender más de lo que hay en bodega
CREATE TRIGGER `trg_detalle_ventas_bi` BEFORE INSERT ON `detalle_ventas`
FOR EACH ROW
BEGIN
    DECLARE v_stock INT;
    DECLARE v_msg VARCHAR(200);

    SELECT stock_bodega INTO v_stock FROM productos WHERE id_producto = NEW.id_producto;
    IF v_stock IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El producto no existe';
    ELSEIF NEW.cantidad > v_stock THEN
        SET v_msg = CONCAT('Stock insuficiente: disponible ', v_stock, ' un. del producto n° ', NEW.id_producto);
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_msg;
    END IF;
END$$

-- B2: solo un usuario con rol Repartidor (id_rol 5) puede conducir un viaje
CREATE TRIGGER `trg_viajes_bi` BEFORE INSERT ON `viajes`
FOR EACH ROW
BEGIN
    IF NOT EXISTS (SELECT 1 FROM usuarios WHERE id_usuario = NEW.id_usuario AND id_rol = 5) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El usuario asignado al viaje no tiene rol Repartidor';
    END IF;
END$$

-- Mismas reglas al editar un viaje + un camión no puede estar en dos viajes en ruta
CREATE TRIGGER `trg_viajes_bu` BEFORE UPDATE ON `viajes`
FOR EACH ROW
BEGIN
    IF NOT EXISTS (SELECT 1 FROM usuarios WHERE id_usuario = NEW.id_usuario AND id_rol = 5) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El usuario asignado al viaje no tiene rol Repartidor';
    END IF;
    IF NEW.estado = 'En ruta' AND EXISTS (SELECT 1 FROM viajes WHERE id_camion = NEW.id_camion AND estado = 'En ruta' AND id_viaje <> NEW.id_viaje) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El camión ya tiene otro viaje en ruta';
    END IF;
END$$

-- Alerta automática cuando el stock cae bajo el mínimo
CREATE TRIGGER `trg_productos_au` AFTER UPDATE ON `productos`
FOR EACH ROW
BEGIN
    IF NEW.stock_bodega <= NEW.stock_minimo AND OLD.stock_bodega > NEW.stock_minimo THEN
        INSERT INTO alertas_stock (id_producto, ubicacion, stock_actual, mensaje)
        VALUES (NEW.id_producto, 'Bodega', NEW.stock_bodega,
                CONCAT('Stock crítico en bodega: ', NEW.nombre, ' (', NEW.stock_bodega, ' un., mínimo ', NEW.stock_minimo, ')'));
    END IF;
    IF NEW.stock_local <= NEW.stock_minimo AND OLD.stock_local > NEW.stock_minimo THEN
        INSERT INTO alertas_stock (id_producto, ubicacion, stock_actual, mensaje)
        VALUES (NEW.id_producto, 'Local', NEW.stock_local,
                CONCAT('Stock crítico en local: ', NEW.nombre, ' (', NEW.stock_local, ' un., mínimo ', NEW.stock_minimo, ')'));
    END IF;
END$$

-- Al marcar un envío como Entregado se completa la fecha de entrega
CREATE TRIGGER `trg_envios_bu` BEFORE UPDATE ON `envios`
FOR EACH ROW
BEGIN
    IF NEW.estado = 'Entregado' AND NEW.fecha_entrega IS NULL THEN
        SET NEW.fecha_entrega = NOW();
    END IF;
END$$

-- Envío entregado => el pedido de la venta queda Entregado
CREATE TRIGGER `trg_envios_au` AFTER UPDATE ON `envios`
FOR EACH ROW
BEGIN
    IF NEW.estado = 'Entregado' AND OLD.estado <> 'Entregado' THEN
        UPDATE ventas SET estado_pedido = 'Entregado' WHERE id_venta = NEW.id_venta;
    END IF;
END$$

DELIMITER ;

-- ============================================================

-- Datos de demostración eval_db (catálogo, usuarios, ventas)

-- Ejecutar DESPUÉS de tienda_migracion.sql

-- 

-- Usuarios de prueba (clave entre paréntesis):

--   admin@eval.cl (Admin123)         rol Admin

--   bodega@eval.cl (Bodega123)       rol Bodeguero

--   reparto@eval.cl (Reparto123)     rol Repartidor

--   mesaverde@cliente.cl (Cliente123) rol Cliente

--   cafe@cliente.cl, olivo@cliente.cl (Cliente123)

-- Las cuentas SuperAdmin originales conservan sus claves, ahora hasheadas.

-- ============================================================





INSERT INTO categorias (id_categoria, nombre, descripcion) VALUES
(1, 'Envases', 'Envases con tapa para alimentos'),
(2, 'Contenedores', 'Contenedores biodegradables'),
(3, 'Tapas', 'Tapas y sobretapas'),
(4, 'Vasos', 'Vasos para bebidas frías y calientes'),
(5, 'Cubiertos', 'Cubiertos y accesorios');

INSERT INTO proveedores (id_proveedor, rut_identificador, razon_social, telefono, email, direccion) VALUES
(1, '77.100.100-1', 'Plásticos del Sur SpA', '+56 2 2222 0001', 'ventas@plasticosdelsur.example', 'Av. Industrial 450, Quilicura'),
(2, '77.200.200-2', 'Ecoenvases Ltda.', '+56 2 2222 0002', 'contacto@ecoenvases.example', 'Camino Lo Boza 1020, Pudahuel');

INSERT INTO productos (id_producto, id_categoria, codigo_sku, nombre, descripcion, imagen, precio_compra, precio_unitario, precio_mayorista, cantidad_minima_mayorista, stock_bodega, stock_local, stock_minimo, material, capacidad_ml, uso) VALUES
(1, 1, 'PET-500', 'Envase PET 500 ml con tapa', 'Envase transparente de PET 1 reciclable con tapa. Ideal para delivery y alimentos fríos o tibios.', 'assets/img/productos/pet-500.jpg', 90, 180, 140, 1000, 9000, 200, 2000, 'PET', 500, 'Delivery y alimentos'),
(2, 1, 'KFT-750', 'Bowl kraft 750 ml con tapa', 'Bowl de papel kraft con tapa PET transparente. Resistente a líquidos y a la grasa.', 'assets/img/productos/kft-750.jpg', 120, 250, 220, 100, 3300, 150, 500, 'Papel/cartón', 750, 'Delivery y alimentos'),
(3, 2, 'BAG-900', 'Contenedor bagazo 900 ml', 'Contenedor de fibra de caña de azúcar, biodegradable y apto para microondas.', 'assets/img/productos/bag-900.jpg', 160, 320, 280, 500, 2200, 80, 400, 'Fibra vegetal', 900, 'Delivery y alimentos'),
(4, 5, 'ACC-100', 'Cuchara de madera 16 cm', 'Cuchara desechable de madera de abedul, lisa y sin astillas.', 'assets/img/productos/acc-100.jpg', 30, 60, 45, 1000, 25000, 500, 5000, 'Madera', NULL, 'Accesorio'),
(5, 3, 'TAP-95', 'Tapa PET 95 mm', 'Tapa plana de PET para vasos de 95 mm de diámetro.', NULL, 15, 40, 30, 1000, 240, 0, 500, 'PET', NULL, 'Bebidas'),
(6, 4, 'PLA-300', 'Vaso PLA 300 ml', 'Vaso compostable de PLA para bebidas frías.', NULL, 55, 130, 100, 1000, 180, 0, 400, 'PLA compostable', 300, 'Bebidas'),
(7, 1, 'PET-750', 'Envase PET 750 ml con tapa', 'Envase transparente de PET con tapa, formato grande.', 'assets/img/productos/pet-500.jpg', 120, 220, 170, 1000, 8000, 100, 1500, 'PET', 750, 'Delivery y alimentos'),
(8, 1, 'KFT-500', 'Bowl kraft 500 ml con tapa', 'Bowl de papel kraft con tapa PET, formato mediano.', 'assets/img/productos/kft-750.jpg', 100, 210, 180, 100, 5200, 90, 500, 'Papel/cartón', 500, 'Delivery y alimentos'),
(9, 4, 'VAS-360', 'Vaso PET 360 ml', 'Vaso transparente de PET para bebidas frías.', NULL, 40, 95, 70, 1000, 12000, 300, 3000, 'PET', 360, 'Bebidas'),
(10, 2, 'BAG-600', 'Contenedor bagazo 600 ml', 'Contenedor de fibra vegetal biodegradable, formato mediano.', 'assets/img/productos/bag-900.jpg', 130, 270, 230, 500, 1800, 60, 400, 'Fibra vegetal', 600, 'Delivery y alimentos');

INSERT INTO clientes (id_cliente, rut_identificador, razon_social, giro, telefono, email, direccion) VALUES
(1, '76.000.000-0', 'Comercial Mesa Verde', 'Restaurantes', '+56 9 1111 1111', 'contacto@mesaverde.example', 'Calle de ejemplo 123, Ñuñoa, RM'),
(2, '76.111.111-1', 'Café Horizonte', 'Cafetería', '+56 9 2222 2222', 'pedidos@cafehorizonte.example', 'Av. Providencia 2020, Providencia, RM'),
(3, '76.222.222-2', 'Banquetería Olivo', 'Banquetería', '+56 9 3333 3333', 'hola@olivo.example', 'Los Olivos 55, Maipú, RM');

INSERT INTO usuarios (id_usuario, id_rol, id_cliente, nombre, apellido, genero, fecha_nacimiento, email, telefono, password, estado) VALUES
(4, 2, NULL, 'Andrea', 'Vidal', 'mujer', '1990-05-14', 'admin@eval.cl', '+56 9 4000 0004', '$2y$10$9s6CpzVSw0DsLN1i/DuTHOO4tPCxhgu5Yh4KifJwxIcfcuaMc8oOO', 1),
(5, 4, NULL, 'Carlos', 'Rojas', 'hombre', '1992-03-21', 'bodega@eval.cl', '+56 9 4000 0005', '$2y$10$wASYqNuUn3aQcenY1h4V1eRjLIXzGYAFRKntJwvSsCTpVra2cZ0Nu', 1),
(6, 5, NULL, 'Diego', 'Muñoz', 'hombre', '1995-09-02', 'reparto@eval.cl', '+56 9 4000 0006', '$2y$10$ACTT83smi3cMmBg8MvzKM.rtf1Kg8OM0hYWgH9Q3IU.we4Fs50ef.', 1),
(7, 7, 1, 'Marta', 'Silva', 'mujer', '1988-11-30', 'mesaverde@cliente.cl', '+56 9 1111 1111', '$2y$10$Wq9/8J5WGiI.1fbzFMlk/ekD5lR4snU5Y60HVaRZNn03Cs4ePNo2S', 1),
(8, 7, 2, 'Pablo', 'Reyes', 'hombre', '1985-07-09', 'cafe@cliente.cl', '+56 9 2222 2222', '$2y$10$BkalWGVmW08RVgO2xuwNoeAZW81QHu9wGIE8dnMQCjBV.UgVNin/u', 1),
(9, 7, 3, 'Lucía', 'Olivares', 'mujer', '1991-01-25', 'olivo@cliente.cl', '+56 9 3333 3333', '$2y$10$9xADi3DHHNRm5Jzk3FzKXOWYd3p/IoDEnMnoXuVeNMQkiX4brNR6e', 1);

INSERT INTO camiones (id_camion, patente, descripcion, estado) VALUES
(1, 'AB1234', 'Camión 3/4 · Hyundai Porter', 'Disponible'),
(2, 'CD5678', 'Camión 1/2 · Kia Frontier', 'Disponible');

INSERT INTO viajes (id_viaje, id_camion, id_usuario, fecha_salida, estado) VALUES
(1, 1, 6, DATE_ADD(NOW(), INTERVAL 1 DAY), 'Programado');

INSERT INTO compras (id_compra, id_proveedor, id_usuario, num_factura, fecha, total) VALUES
(1, 1, 5, 'F-1001', DATE_SUB(NOW(), INTERVAL 15 DAY), 1250000),
(2, 2, 5, 'F-2040', DATE_SUB(NOW(), INTERVAL 9 DAY), 980000);

INSERT INTO detalle_compras (id_compra, id_producto, cantidad, costo_unitario, subtotal) VALUES
(1, 1, 5000, 90, 450000),
(1, 7, 5000, 120, 600000),
(2, 3, 1000, 160, 160000),
(2, 10, 1000, 130, 130000);

INSERT INTO ventas (id_venta, id_cliente, id_usuario, tipo_documento, estado_pago, estado_pedido, fecha, neto, iva, total) VALUES
(1, 1, 7, 'Factura', 'Pagado', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 13 DAY), INTERVAL 3 HOUR), 162000, 30780, 192780),
(2, 2, 8, 'Boleta', 'Pagado', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 12 DAY), INTERVAL 5 HOUR), 90000, 17100, 107100),
(3, 3, 9, 'Factura', 'Pagado', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 10 DAY), INTERVAL 2 HOUR), 184000, 34960, 218960),
(4, 1, 7, 'Factura', 'Pagado', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 8 DAY), INTERVAL 6 HOUR), 170000, 32300, 202300),
(5, 2, 8, 'Factura', 'Pagado', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 6 DAY), INTERVAL 4 HOUR), 210000, 39900, 249900),
(6, 3, 9, 'Factura', 'Pagado', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 4 DAY), INTERVAL 1 HOUR), 160000, 30400, 190400),
(7, 1, 7, 'Factura', 'Pagado', 'Listo para entrega', DATE_SUB(DATE_SUB(NOW(), INTERVAL 2 DAY), INTERVAL 3 HOUR), 246000, 46740, 292740),
(8, 2, 8, 'Boleta', 'Pagado', 'En preparación', DATE_SUB(DATE_SUB(NOW(), INTERVAL 1 DAY), INTERVAL 2 HOUR), 66000, 12540, 78540),
(9, 3, 9, 'Factura', 'Pendiente', 'Pendiente', DATE_SUB(DATE_SUB(NOW(), INTERVAL 0 DAY), INTERVAL 1 HOUR), 168000, 31920, 199920),
(10, 1, 7, 'Factura', 'Pendiente', 'Pendiente', DATE_SUB(DATE_SUB(NOW(), INTERVAL 5 DAY), INTERVAL 4 HOUR), 22000, 4180, 26180);

-- cada línea descuenta stock mediante el trigger trg_detalle_ventas_ai
INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES
(1, 1, 1000, 140, 140000),
(1, 2, 100, 220, 22000),
(2, 4, 2000, 45, 90000),
(3, 3, 500, 280, 140000),
(3, 2, 200, 220, 44000),
(4, 7, 1000, 170, 170000),
(5, 9, 3000, 70, 210000),
(6, 10, 500, 230, 115000),
(6, 4, 1000, 45, 45000),
(7, 1, 1500, 140, 210000),
(7, 8, 200, 180, 36000),
(8, 2, 300, 220, 66000),
(9, 3, 600, 280, 168000),
(10, 2, 100, 220, 22000);

INSERT INTO pagos (id_venta, metodo, estado, monto, fecha) VALUES
(1, 'Transferencia', 'Aprobado', 192780, DATE_SUB(DATE_SUB(NOW(), INTERVAL 13 DAY), INTERVAL 3 HOUR)),
(2, 'PayPal', 'Aprobado', 107100, DATE_SUB(DATE_SUB(NOW(), INTERVAL 12 DAY), INTERVAL 5 HOUR)),
(3, 'Webpay', 'Aprobado', 218960, DATE_SUB(DATE_SUB(NOW(), INTERVAL 10 DAY), INTERVAL 2 HOUR)),
(4, 'Transferencia', 'Aprobado', 202300, DATE_SUB(DATE_SUB(NOW(), INTERVAL 8 DAY), INTERVAL 6 HOUR)),
(5, 'PayPal', 'Aprobado', 249900, DATE_SUB(DATE_SUB(NOW(), INTERVAL 6 DAY), INTERVAL 4 HOUR)),
(6, 'Webpay', 'Aprobado', 190400, DATE_SUB(DATE_SUB(NOW(), INTERVAL 4 DAY), INTERVAL 1 HOUR)),
(7, 'Transferencia', 'Aprobado', 292740, DATE_SUB(DATE_SUB(NOW(), INTERVAL 2 DAY), INTERVAL 3 HOUR)),
(8, 'PayPal', 'Aprobado', 78540, DATE_SUB(DATE_SUB(NOW(), INTERVAL 1 DAY), INTERVAL 2 HOUR));

INSERT INTO envios (id_venta, id_viaje, direccion_entrega, estado, fecha_entrega) VALUES
(1, NULL, 'Calle de ejemplo 123, Ñuñoa, RM', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 13 DAY), INTERVAL 3 HOUR)),
(3, NULL, 'Los Olivos 55, Maipú, RM', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 10 DAY), INTERVAL 2 HOUR)),
(4, NULL, 'Calle de ejemplo 123, Ñuñoa, RM', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 8 DAY), INTERVAL 6 HOUR)),
(6, NULL, 'Los Olivos 55, Maipú, RM', 'Entregado', DATE_SUB(DATE_SUB(NOW(), INTERVAL 4 DAY), INTERVAL 1 HOUR)),
(7, 1, 'Calle de ejemplo 123, Ñuñoa, RM', 'Pendiente', NULL),
(8, NULL, 'Av. Providencia 2020, Providencia, RM', 'Pendiente', NULL);

-- la venta 10 se anula con el procedimiento (repone el stock)
CALL sp_anular_venta(10);

-- movimientos de ejemplo hechos por el bodeguero (usuario 5)
CALL sp_registrar_movimiento(1, 5, 'Traspaso', 'Bodega', 'Local', 300, 'Reposición del local');
CALL sp_registrar_movimiento(6, 5, 'Merma', 'Bodega', 'Baja', 10, 'Cajas dañadas en bodega');

INSERT INTO alertas_stock (id_producto, ubicacion, stock_actual, mensaje, leida, fecha) VALUES
(5, 'Bodega', 240, 'Stock crítico en bodega: Tapa PET 95 mm (240 un., mínimo 500)', 0, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(6, 'Bodega', 190, 'Stock crítico en bodega: Vaso PLA 300 ml (190 un., mínimo 400)', 0, DATE_SUB(NOW(), INTERVAL 1 DAY));

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
