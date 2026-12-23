<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/pedidos.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../Modelo/modelo.php';

$modelo = new Panel_model();
$pedidos = new Pedido_model();
$action = $_GET['action'] ?? 'dashboard';
$irPanel = 'panel/Controlador/controlador.php';

// roles permitidos por acción
$permisos = [
    'dashboard' => [ROL_SUPERADMIN, ROL_ADMIN],
    'pedidos' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO], 'pedido' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO],
    'cambiar_estado' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO],
    'crear_envio' => [ROL_SUPERADMIN, ROL_ADMIN], 'anular' => [ROL_SUPERADMIN, ROL_ADMIN],
    'inventario' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO], 'recepcion' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO],
    'movimiento' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO], 'alerta_leida' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO],
    'despacho' => [ROL_SUPERADMIN, ROL_ADMIN], 'crear_viaje' => [ROL_SUPERADMIN, ROL_ADMIN], 'asignar_viaje' => [ROL_SUPERADMIN, ROL_ADMIN],
    'repartidor' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_REPARTIDOR], 'salir_ruta' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_REPARTIDOR],
    'entregar' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_REPARTIDOR], 'no_entregado' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_REPARTIDOR],
    'administracion' => [ROL_SUPERADMIN, ROL_ADMIN, ROL_BODEGUERO],
];
if (!isset($permisos[$action])) { $action = 'dashboard'; }
require_rol($permisos[$action]);
$u = usuario_actual();

function post_panel() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirigir('panel/Controlador/controlador.php?action=dashboard'); }
    csrf_validar();
}
function volver($ruta) { redirigir($ruta); }
function es_admin() { return in_array(usuario_actual()['id_rol'], [ROL_SUPERADMIN, ROL_ADMIN], true); }

// Un repartidor solo puede tocar viajes que son suyos; admin puede todos
function viaje_permitido($modelo, $idViaje) {
    $v = $modelo->viaje((int) $idViaje);
    if (!$v) { http_response_code(404); exit('Viaje no encontrado.'); }
    if (!es_admin() && (int) $v['id_usuario'] !== usuario_actual()['id_usuario']) { http_response_code(403); exit('Este viaje no es tuyo.'); }
    return $v;
}

switch ($action) {
    case 'dashboard':
        $k = $modelo->kpis();
        $serie = $modelo->ventasPorDia(14);
        $top = $modelo->topProductos(5);
        $critico = $modelo->stockCritico();
        $enviosPend = $modelo->enviosPendientes();
        include __DIR__ . '/../Vista/dashboard.php';
        break;

    case 'pedidos':
        $filtros = ['pago' => $_GET['pago'] ?? '', 'estado' => $_GET['estado'] ?? '', 'q' => trim($_GET['q'] ?? '')];
        $lista = $modelo->pedidos($filtros);
        include __DIR__ . '/../Vista/pedidos.php';
        break;

    case 'pedido':
        $venta = $pedidos->venta((int) ($_GET['id'] ?? 0));
        if (!$venta) { http_response_code(404); exit('Pedido no encontrado.'); }
        $detalle = $pedidos->detalle($venta['id_venta']);
        $envio = $pedidos->envio($venta['id_venta']);
        $pagos = $pedidos->pagos($venta['id_venta']);
        $seg = $pedidos->seguimiento($venta, $envio);
        $viajes = es_admin() ? $modelo->viajesAbiertos() : [];
        include __DIR__ . '/../Vista/pedido.php';
        break;

    case 'cambiar_estado':
        post_panel();
        $id = (int) ($_POST['id_venta'] ?? 0);
        $venta = $pedidos->venta($id);
        $envio = $venta ? $pedidos->envio($id) : null;
        $nuevo = $_POST['estado'] ?? '';
        $err = null;
        if (!$venta) { $err = 'Pedido no encontrado.'; }
        elseif ($venta['estado_pago'] !== 'Pagado') { $err = 'Solo se puede avanzar un pedido ya pagado.'; }
        elseif ($nuevo === 'Listo para entrega' && $venta['estado_pedido'] === 'En preparación') { /* ok */ }
        elseif ($nuevo === 'Entregado' && $venta['estado_pedido'] === 'Listo para entrega' && !$envio) { /* retiro en bodega */ }
        else { $err = 'Ese cambio de estado no está permitido (los despachos los cierra el repartidor).'; }
        if ($err) { flash('error', $err); } else { $modelo->cambiarEstadoPedido($id, $nuevo); flash('ok', 'Pedido actualizado: ' . $nuevo . '.'); }
        volver($irPanel . '?action=pedido&id=' . $id);
        break;

    case 'crear_envio':
        post_panel();
        $id = (int) ($_POST['id_venta'] ?? 0);
        try { $modelo->crearEnvio($id, (int) ($_POST['id_viaje'] ?? 0)); flash('ok', 'Despacho creado con la dirección del cliente.'); }
        catch (PDOException $e) { flash('error', mensaje_bd($e)); }
        volver($irPanel . '?action=pedido&id=' . $id);
        break;

    case 'anular':
        post_panel();
        $id = (int) ($_POST['id_venta'] ?? 0);
        try { $modelo->anularVenta($id); flash('ok', 'Pedido anulado y stock repuesto.'); }
        catch (PDOException $e) { flash('error', mensaje_bd($e)); }
        volver($irPanel . '?action=pedido&id=' . $id);
        break;

    case 'inventario':
        $productos = $modelo->productos();
        $alertas = $modelo->alertas();
        $movs = $modelo->movimientos(8);
        $compras = $modelo->comprasRecientes(5);
        $proveedores = $modelo->proveedores();
        include __DIR__ . '/../Vista/inventario.php';
        break;

    case 'alerta_leida':
        post_panel();
        $modelo->marcarAlerta((int) ($_POST['id_alerta'] ?? 0));
        volver($irPanel . '?action=inventario');
        break;

    case 'recepcion':
        post_panel();
        $cant = (int) ($_POST['cantidad'] ?? 0);
        $costo = (float) ($_POST['costo_unitario'] ?? 0);
        $factura = trim($_POST['num_factura'] ?? '');
        if ($cant <= 0 || $costo <= 0 || $factura === '') { flash('error', 'Completa factura, cantidad y costo (mayores a cero).'); volver($irPanel . '?action=inventario'); }
        try {
            $modelo->recepcionCompra((int) $_POST['id_proveedor'], $u['id_usuario'], $factura, (int) $_POST['id_producto'], $cant, $costo);
            flash('ok', 'Recepción registrada: el stock de bodega aumentó en ' . numero($cant) . ' unidades.');
        } catch (PDOException $e) { flash('error', mensaje_bd($e)); }
        volver($irPanel . '?action=inventario');
        break;

    case 'movimiento':
        post_panel();
        $tipo = $_POST['tipo'] ?? '';
        $origen = $_POST['origen'] ?? '';
        $destino = $tipo === 'Merma' ? 'Baja' : ($origen === 'Bodega' ? 'Local' : 'Bodega');
        try {
            $modelo->movimiento((int) $_POST['id_producto'], $u['id_usuario'], $tipo, $origen, $destino, (int) ($_POST['cantidad'] ?? 0), trim($_POST['motivo'] ?? ''));
            flash('ok', $tipo . ' registrado.');
        } catch (PDOException $e) { flash('error', mensaje_bd($e)); }
        volver($irPanel . '?action=inventario');
        break;

    case 'despacho':
        $envios = $modelo->envios();
        $viajes = $modelo->viajesAbiertos();
        $camiones = $modelo->camiones();
        $repartidores = $modelo->repartidores();
        include __DIR__ . '/../Vista/despacho.php';
        break;

    case 'crear_viaje':
        post_panel();
        try { $modelo->crearViaje((int) $_POST['id_camion'], (int) $_POST['id_usuario']); flash('ok', 'Viaje creado.'); }
        catch (PDOException $e) { flash('error', mensaje_bd($e)); }
        volver($irPanel . '?action=despacho');
        break;

    case 'asignar_viaje':
        post_panel();
        $destino = $_POST['volver'] ?? 'despacho';
        $res = $modelo->asignarViaje((int) ($_POST['id_envio'] ?? 0), (int) ($_POST['id_viaje'] ?? 0) ?: null);
        $mensajes = [
            'ok' => ['ok', 'Envío asignado al viaje. La tabla ya muestra el cambio.'],
            'igual' => ['info', 'Ese envío ya estaba asignado a ese viaje, no hubo cambios.'],
            'no_pendiente' => ['error', 'El envío ya salió a ruta o fue cerrado, ya no se puede cambiar de viaje.'],
            'sin_envio' => ['error', 'El envío no existe.'],
            'sin_viaje' => ['error', 'El viaje no existe o ya está finalizado.'],
        ];
        flash($mensajes[$res][0], $mensajes[$res][1]);
        volver($irPanel . '?action=' . ($destino === 'pedido' ? 'pedido&id=' . (int) $_POST['id_venta'] : 'despacho'));
        break;

    case 'repartidor':
        $viajes = $modelo->misViajes($u['id_usuario'], es_admin());
        $detalleViajes = [];
        foreach ($viajes as $v) {
            $envs = $modelo->enviosDeViaje($v['id_viaje']);
            foreach ($envs as &$e) { $e['productos'] = $modelo->productosDeVenta($e['id_venta']); }
            unset($e);
            $detalleViajes[$v['id_viaje']] = $envs;
        }
        include __DIR__ . '/../Vista/repartidor.php';
        break;

    case 'salir_ruta':
        post_panel();
        $v = viaje_permitido($modelo, $_POST['id_viaje'] ?? 0);
        try { $modelo->salirARuta($v['id_viaje']); flash('ok', 'Saliste a ruta. Los pedidos listos pasaron a "En camino".'); }
        catch (PDOException $e) { flash('error', mensaje_bd($e)); }
        volver($irPanel . '?action=repartidor');
        break;

    case 'entregar':
    case 'no_entregado':
        post_panel();
        $envio = $modelo->envio((int) ($_POST['id_envio'] ?? 0));
        if (!$envio || !$envio['id_viaje']) { flash('error', 'Envío no encontrado.'); volver($irPanel . '?action=repartidor'); }
        $v = viaje_permitido($modelo, $envio['id_viaje']);
        $n = $modelo->marcarEnvio($envio['id_envio'], $action === 'entregar' ? 'Entregado' : 'No entregado');
        if ($n) {
            flash('ok', $action === 'entregar' ? 'Entrega registrada.' : 'Marcado como no entregado.');
            if ($modelo->cerrarViajeSiTermino($v['id_viaje'])) { flash('info', 'Terminaste todas las entregas: viaje finalizado.'); }
        } else { flash('error', 'Ese envío no está en ruta.'); }
        volver($irPanel . '?action=repartidor');
        break;

    case 'administracion':
        include __DIR__ . '/../Vista/administracion.php';
        break;
}
?>
