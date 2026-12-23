<?php
// Estructura visual compartida: tienda (pública / cliente) y panel interno
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/archivos.php';

function cabeza_html($titulo, $claseBody = '') {
    ?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo h($titulo); ?> · Eval</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo h(url('assets/css/eval.css')); ?>">
</head>
<body class="<?php echo h($claseBody); ?>">
<?php
}

function mostrar_flash() {
    foreach (flash() as $m) {
        echo '<div class="aviso aviso-' . h($m['tipo']) . '">' . h($m['mensaje']) . '</div>';
    }
}

function cantidad_carrito() {
    return array_sum($_SESSION['carrito'] ?? []);
}

// ---------------------------------------------------------------- TIENDA
function tienda_header($titulo, $activo = '') {
    $u = usuario_actual();
    cabeza_html($titulo, 'tienda');
    $q = $_GET['q'] ?? '';
    ?>
<div class="barra-aviso">Precios netos + IVA 19% · Despachos a todo Chile · Retiro en bodega</div>
<header class="cabecera">
    <div class="contenedor cabecera-fila">
        <a class="marca" href="<?php echo h(url('tienda/Controlador/controlador.php?action=catalogo')); ?>"><img src="<?php echo h(url('assets/img/logo-eval.png')); ?>" alt="Eval" width="117" height="34"></a>
        <form class="buscador" method="get" action="<?php echo h(url('tienda/Controlador/controlador.php')); ?>">
            <input type="hidden" name="action" value="catalogo">
            <input type="search" name="q" value="<?php echo h($q); ?>" placeholder="Busca por envase, material, capacidad o SKU" aria-label="Buscar productos">
        </form>
        <nav class="accesos">
            <?php if ($u && $u['id_rol'] === ROL_CLIENTE): ?>
                <a href="<?php echo h(url('portal/Controlador/controlador.php?action=perfil')); ?>"><?php echo h($u['nombre']); ?> · Mi portal</a>
            <?php elseif ($u): ?>
                <a href="<?php echo h(url(url_inicio_rol($u['id_rol']))); ?>">Panel interno</a>
            <?php else: ?>
                <a href="<?php echo h(url('login/Controlador/controlador.php')); ?>">Portal de cliente</a>
            <?php endif; ?>
            <a class="carrito-link" href="<?php echo h(url('tienda/Controlador/controlador.php?action=carrito')); ?>">Carrito (<?php echo (int) cantidad_carrito() > 0 ? count($_SESSION['carrito']) : 0; ?>)</a>
            <?php if ($u): ?><a class="salir" href="<?php echo h(url('login/Controlador/controlador.php?action=salir')); ?>">Salir</a><?php endif; ?>
        </nav>
    </div>
    <div class="menu-comercial">
        <div class="contenedor menu-fila">
            <a class="<?php echo $activo === 'inicio' ? 'activo' : ''; ?>" href="<?php echo h(url('tienda/Controlador/controlador.php?action=catalogo')); ?>">Inicio</a>
            <a class="<?php echo $activo === 'volumen' ? 'activo' : ''; ?>" href="<?php echo h(url('tienda/Controlador/controlador.php?action=catalogo&mayorista=1')); ?>">Compra por volumen</a>
            <a href="<?php echo h(url('tienda/Controlador/controlador.php?action=ayuda')); ?>">Ayuda</a>
            <span class="menu-derecha">Despachos a todo Chile · Retiro en bodega</span>
        </div>
    </div>
</header>
<main class="contenedor principal">
<?php mostrar_flash(); ?>
<?php
}

function tienda_footer() {
    ?>
</main>
<footer class="pie">
    <div class="contenedor pie-grid">
        <div>
            <div class="pie-logo"><img src="<?php echo h(url('assets/img/logo-eval.png')); ?>" alt="Eval" width="117" height="34"></div>
            <p>Envases para el día a día de tu negocio.</p>
        </div>
        <div>
            <h4>Conversemos</h4>
            <p>contacto@eval.example<br>Bodega · Santiago, Región Metropolitana</p>
        </div>
        <div>
            <h4>Atención y documentos</h4>
            <p>Horario: lun–vie, 09:00–18:00<br>Boleta y Factura Electrónica · IVA 19%</p>
        </div>
    </div>
    <div class="contenedor pie-base">© Eval SpA · Proyecto académico de Base de Datos</div>
</footer>
</body>
</html>
<?php
}

// ---------------------------------------------------------------- PANEL
function menu_panel() {
    $r = [
        ['dashboard',      'Resumen',         'panel/Controlador/controlador.php?action=dashboard',      [ROL_SUPERADMIN, ROL_ADMIN]],
        ['pedidos',        'Pedidos',         'panel/Controlador/controlador.php?action=pedidos',        [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO]],
        ['inventario',     'Inventario',      'panel/Controlador/controlador.php?action=inventario',     [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO]],
        ['despacho',       'Despacho',        'panel/Controlador/controlador.php?action=despacho',       [ROL_SUPERADMIN, ROL_ADMIN]],
        ['repartidor',     'Mis entregas',    'panel/Controlador/controlador.php?action=repartidor',     [ROL_SUPERADMIN, ROL_ADMIN, ROL_REPARTIDOR]],
        ['administracion', 'Administración',  'panel/Controlador/controlador.php?action=administracion', [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO]],
    ];
    $u = usuario_actual();
    return array_values(array_filter($r, function ($i) use ($u) { return $u && in_array($u['id_rol'], $i[3], true); }));
}

function panel_inicio($activo) {
    $u = usuario_actual();
    ?>
<div class="panel">
    <aside class="lateral">
        <a class="lateral-logo" href="<?php echo h(url('tienda/Controlador/controlador.php?action=catalogo')); ?>"><img src="<?php echo h(url('assets/img/logo-eval.png')); ?>" alt="Eval" width="117" height="34"></a>
        <div class="lateral-sub">GESTIÓN INTERNA</div>
        <nav>
            <?php foreach (menu_panel() as $it): ?>
                <a class="<?php echo $it[0] === $activo ? 'activo' : ''; ?>" href="<?php echo h(url($it[2])); ?>"><?php echo h($it[1]); ?></a>
            <?php endforeach; ?>
            <a class="<?php echo $activo === 'perfil' ? 'activo' : ''; ?>" href="<?php echo h(url('perfil/Controlador/controlador.php')); ?>">Mi perfil</a>
            <a href="<?php echo h(url('tienda/Controlador/controlador.php?action=catalogo')); ?>">Ver tienda</a>
        </nav>
        <div class="lateral-pie">
            <?php echo h($u['nombre'] . ' ' . $u['apellido']); ?><br>
            <span class="chip chip-claro"><?php echo h($u['rol']); ?></span><br>
            <a href="<?php echo h(url('login/Controlador/controlador.php?action=salir')); ?>">Cerrar sesión</a>
        </div>
    </aside>
    <div class="panel-derecha">
        <div class="panel-barra">
            <span>Operaciones</span>
            <span class="panel-usuario"><?php echo h($u['nombre'] . ' ' . $u['apellido']); ?> · <?php echo h($u['rol']); ?></span>
        </div>
        <main class="contenido">
<?php
}

function panel_header($titulo, $activo = '') {
    cabeza_html($titulo, 'panel-body');
    panel_inicio($activo);
    mostrar_flash();
}

function panel_footer() {
    ?>
        </main>
    </div>
</div>
</body>
</html>
<?php
}

// Para los módulos CRUD originales: se mantiene su HTML, solo se envuelve con el panel
function panel_inicio_simple() {
    panel_inicio('administracion');
    mostrar_flash();
    echo '<div class="contenido-legacy">';
}
function panel_fin_simple() {
    echo '</div></main></div></div>';
}

// Cabecera del cuerpo para los CRUD originales: enlaza el CSS dentro del <head> existente
function enlace_css() {
    echo '<link rel="stylesheet" href="' . h(url('assets/css/eval.css')) . '">';
}

function badge_estado($estado) {
    $mapa = ['Pagado' => 'ok', 'Entregado' => 'ok', 'Aprobado' => 'ok', 'Disponible' => 'ok', 'Finalizado' => 'ok',
             'Pendiente' => 'aviso', 'En preparación' => 'info', 'Listo para entrega' => 'info', 'En ruta' => 'info', 'Programado' => 'info',
             'Anulado' => 'error', 'Rechazado' => 'error', 'No entregado' => 'error'];
    return '<span class="badge badge-' . ($mapa[$estado] ?? 'neutro') . '">' . h($estado) . '</span>';
}
?>
