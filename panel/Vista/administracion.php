<?php
require_once __DIR__ . '/../../includes/layout.php';
panel_header('Administración', 'administracion');
$todos = [
    ['productos', 'Productos', 'Catálogo, precios, fotos', [1, 2, 4]], ['categorias', 'Categorías', 'Tipos de producto', [1, 2, 4]],
    ['proveedores', 'Proveedores', 'Datos de proveedores', [1, 2, 4]], ['compras', 'Compras', 'Facturas de compra', [1, 2, 4]],
    ['detalle_compras', 'Detalle de compras', 'Líneas de cada compra', [1, 2, 4]], ['movimientos_inventario', 'Movimientos', 'Traspasos y mermas', [1, 2, 4]],
    ['alertas_stock', 'Alertas de stock', 'Avisos de stock mínimo', [1, 2, 4]], ['clientes', 'Clientes', 'Empresas clientes', [1, 2]],
    ['ventas', 'Ventas', 'Registro de ventas', [1, 2]], ['detalle_ventas', 'Detalle de ventas', 'Líneas de cada venta', [1, 2]],
    ['camiones', 'Camiones', 'Flota', [1, 2]], ['viajes', 'Viajes', 'Salidas de camiones', [1, 2]], ['envios', 'Envíos', 'Despachos a clientes', [1, 2]],
    ['usuarios', 'Usuarios', 'Cuentas y roles', [1]], ['roles', 'Roles', 'Tipos de usuario', [1]],
];
?>
<div class="encabezado-pagina"><div><div class="sobretitulo">Base de datos</div><h1>Administración</h1><p class="suave">Acceso directo a las tablas de la empresa según tu rol.</p></div></div>
<div class="grid-modulos">
<?php foreach ($todos as $m): if (!in_array($u['id_rol'], $m[3], true)) { continue; } ?>
    <a class="modulo" href="<?php echo h(url($m[0] . '/Controlador/controlador.php')); ?>"><?php echo h($m[1]); ?><small><?php echo h($m[2]); ?></small></a>
<?php endforeach; ?>
</div>
<?php panel_footer(); ?>
