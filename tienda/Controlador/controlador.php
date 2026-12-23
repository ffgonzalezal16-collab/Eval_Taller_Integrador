<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/pedidos.php';
require_once __DIR__ . '/../../includes/layout.php';
require_once __DIR__ . '/../Modelo/modelo.php';

$modelo = new Tienda_model();
$action = $_GET['action'] ?? 'catalogo';
$_SESSION['carrito'] = $_SESSION['carrito'] ?? [];
$irTienda = 'tienda/Controlador/controlador.php';

// pedido que pertenece al cliente logueado (nunca se confía en un id de cliente enviado por el formulario)
function pedido_del_cliente($id) {
    $u = usuario_actual();
    $p = new Pedido_model();
    $v = $p->venta((int) $id);
    if (!$v || !$u || $u['id_rol'] !== ROL_CLIENTE || (int) $v['id_cliente'] !== $u['id_cliente']) {
        http_response_code(404);
        exit('Pedido no encontrado.');
    }
    return $v;
}

function solo_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirigir('tienda/Controlador/controlador.php?action=catalogo'); }
    csrf_validar();
}

switch ($action) {
    case 'catalogo':
        $filtros = [
            'q' => trim($_GET['q'] ?? ''), 'categoria' => $_GET['categoria'] ?? '', 'material' => $_GET['material'] ?? '',
            'capacidad' => $_GET['capacidad'] ?? '', 'uso' => $_GET['uso'] ?? '', 'stock' => $_GET['stock'] ?? '',
            'mayorista' => $_GET['mayorista'] ?? '', 'orden' => $_GET['orden'] ?? '',
        ];
        $productos = $modelo->getProductos($filtros);
        $categorias = $modelo->getCategorias();
        $materiales = $modelo->getValoresDistintos('material');
        $usos = $modelo->getValoresDistintos('uso');
        include __DIR__ . '/../Vista/catalogo.php';
        break;

    case 'producto':
        $producto = $modelo->getProductoById((int) ($_GET['id'] ?? 0));
        if (!$producto) { http_response_code(404); exit('Producto no encontrado.'); }
        include __DIR__ . '/../Vista/producto.php';
        break;

    case 'agregar':
        solo_post();
        $id = (int) ($_POST['id_producto'] ?? 0);
        $cant = max(1, (int) ($_POST['cantidad'] ?? 1));
        $p = $modelo->getProductoById($id);
        if (!$p) { flash('error', 'El producto no existe.'); redirigir($irTienda . '?action=catalogo'); }
        $nueva = ($_SESSION['carrito'][$id] ?? 0) + $cant;
        if ($nueva > $p['stock_bodega']) {
            $nueva = (int) $p['stock_bodega'];
            flash('aviso', 'Solo hay ' . numero($p['stock_bodega']) . ' unidades disponibles de ' . $p['nombre'] . '.');
        }
        if ($nueva > 0) {
            $_SESSION['carrito'][$id] = $nueva;
            flash('ok', 'Agregado al carrito: ' . $p['nombre']);
        }
        redirigir($irTienda . '?action=carrito');
        break;

    case 'actualizar_carrito':
        solo_post();
        foreach (($_POST['cantidad'] ?? []) as $id => $c) {
            $id = (int) $id; $c = (int) $c;
            $p = $modelo->getProductoById($id);
            if (!$p || !isset($_SESSION['carrito'][$id])) { continue; }
            if ($c <= 0) { unset($_SESSION['carrito'][$id]); continue; }
            if ($c > $p['stock_bodega']) { $c = (int) $p['stock_bodega']; flash('aviso', 'Cantidad ajustada al stock de ' . $p['nombre'] . '.'); }
            if ($c <= 0) { unset($_SESSION['carrito'][$id]); } else { $_SESSION['carrito'][$id] = $c; }
        }
        redirigir($irTienda . '?action=carrito');
        break;

    case 'quitar':
        solo_post();
        unset($_SESSION['carrito'][(int) ($_POST['id_producto'] ?? 0)]);
        redirigir($irTienda . '?action=carrito');
        break;

    case 'carrito':
        $c = $modelo->getCarrito($_SESSION['carrito']);
        include __DIR__ . '/../Vista/carrito.php';
        break;

    case 'checkout':
        require_login();
        $u = usuario_actual();
        if ($u['id_rol'] !== ROL_CLIENTE) { flash('aviso', 'Para comprar debes ingresar con una cuenta de cliente.'); redirigir($irTienda . '?action=carrito'); }
        if (!$_SESSION['carrito']) { redirigir($irTienda . '?action=carrito'); }
        $c = $modelo->getCarrito($_SESSION['carrito']);
        $cliente = $modelo->getCliente($u['id_cliente']);
        include __DIR__ . '/../Vista/checkout.php';
        break;

    case 'confirmar':
        require_login();
        solo_post();
        $u = usuario_actual();
        if ($u['id_rol'] !== ROL_CLIENTE || !$_SESSION['carrito']) { redirigir($irTienda . '?action=carrito'); }
        $entrega = ($_POST['entrega'] ?? '') === 'despacho' ? 'despacho' : 'retiro';
        $metodo = in_array($_POST['metodo'] ?? '', ['Webpay', 'Transferencia', 'PayPal'], true) ? $_POST['metodo'] : 'Webpay';
        $doc = ($_POST['tipo_documento'] ?? '') === 'Boleta' ? 'Boleta' : 'Factura';
        $cliente = $modelo->getCliente($u['id_cliente']);
        if ($entrega === 'despacho' && trim((string) $cliente['direccion']) === '') {
            flash('error', 'Para pedir despacho necesitas una dirección en tu portal. Agrégala o elige retiro en bodega.');
            redirigir($irTienda . '?action=checkout');
        }
        $c = $modelo->getCarrito($_SESSION['carrito']);
        try {
            $idVenta = $modelo->crearVentaCompleta($u['id_cliente'], $u['id_usuario'], $doc, $c['lineas'], $entrega === 'despacho');
        } catch (PDOException $e) {
            flash('error', mensaje_bd($e));
            redirigir($irTienda . '?action=checkout');
        }
        $_SESSION['carrito'] = [];
        $_SESSION['metodo_pago'][$idVenta] = $metodo;
        redirigir($irTienda . '?action=pago&id=' . $idVenta);
        break;

    case 'pago':
        require_login();
        $venta = pedido_del_cliente($_GET['id'] ?? 0);
        if ($venta['estado_pago'] !== 'Pendiente') { redirigir($irTienda . '?action=confirmacion&id=' . $venta['id_venta']); }
        if (!empty($_GET['metodo']) && in_array($_GET['metodo'], ['Webpay', 'Transferencia', 'PayPal'], true)) {
            $_SESSION['metodo_pago'][$venta['id_venta']] = $_GET['metodo'];
        }
        $metodo = $_SESSION['metodo_pago'][$venta['id_venta']] ?? 'Webpay';
        $intentos = (new Pedido_model())->pagos($venta['id_venta']);
        include __DIR__ . '/../Vista/pago.php';
        break;

    case 'pagar':
        require_login();
        solo_post();
        $venta = pedido_del_cliente($_POST['id_venta'] ?? 0);
        $metodo = in_array($_POST['metodo'] ?? '', ['Webpay', 'Transferencia', 'PayPal'], true) ? $_POST['metodo'] : 'Webpay';
        $aprobado = ($_POST['resultado'] ?? '') === 'aprobar';
        try {
            $modelo->registrarPago($venta['id_venta'], $metodo, $aprobado);
        } catch (PDOException $e) {
            flash('error', mensaje_bd($e));
            redirigir($irTienda . '?action=confirmacion&id=' . $venta['id_venta']);
        }
        if ($aprobado) { flash('ok', 'Pago aprobado. Ya estamos preparando tu pedido.'); redirigir($irTienda . '?action=confirmacion&id=' . $venta['id_venta']); }
        flash('error', 'El pago fue rechazado. Tu pedido sigue reservado: puedes reintentar o cambiar de medio de pago.');
        redirigir($irTienda . '?action=pago&id=' . $venta['id_venta']);
        break;

    case 'cancelar':
        require_login();
        solo_post();
        $venta = pedido_del_cliente($_POST['id_venta'] ?? 0);
        if ($venta['estado_pago'] === 'Pendiente') {
            try { $modelo->anularVenta($venta['id_venta']); flash('info', 'Pedido cancelado. El stock quedó liberado.'); }
            catch (PDOException $e) { flash('error', mensaje_bd($e)); }
        }
        redirigir($irTienda . '?action=catalogo');
        break;

    case 'confirmacion':
        require_login();
        $venta = pedido_del_cliente($_GET['id'] ?? 0);
        $ped = new Pedido_model();
        $detalle = $ped->detalle($venta['id_venta']);
        $envio = $ped->envio($venta['id_venta']);
        $pagos = $ped->pagos($venta['id_venta']);
        include __DIR__ . '/../Vista/confirmacion.php';
        break;

    case 'ayuda':
        include __DIR__ . '/../Vista/ayuda.php';
        break;

    default:
        redirigir($irTienda . '?action=catalogo');
}
?>
