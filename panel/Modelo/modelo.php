<?php
require_once __DIR__ . '/../../config/auth.php';

class Panel_model {
    private $db;
    public function __construct() { $this->db = db(); }

    private function uno($sql, $par = []) { $s = $this->db->prepare($sql); $s->execute($par); return $s->fetch(); }
    private function todos($sql, $par = []) { $s = $this->db->prepare($sql); $s->execute($par); return $s->fetchAll(); }
    private function ejecutar($sql, $par = []) { $s = $this->db->prepare($sql); $s->execute($par); return $s->rowCount(); }

    // ------------------------------------------------ dashboard
    public function kpis() {
        $hoy = $this->uno("SELECT COALESCE(SUM(total),0) AS monto, COUNT(*) AS n FROM ventas WHERE estado_pago='Pagado' AND DATE(fecha)=CURDATE()");
        $mes = $this->uno("SELECT COALESCE(SUM(total),0) AS monto, COUNT(*) AS n, COALESCE(AVG(total),0) AS prom FROM ventas
                            WHERE estado_pago='Pagado' AND YEAR(fecha)=YEAR(CURDATE()) AND MONTH(fecha)=MONTH(CURDATE())");
        $porEntregar = $this->uno("SELECT COUNT(*) AS n FROM ventas WHERE estado_pago='Pagado' AND estado_pedido <> 'Entregado'");
        $porPagar = $this->uno("SELECT COUNT(*) AS n FROM ventas WHERE estado_pago='Pendiente'");
        return ['hoy' => $hoy, 'mes' => $mes, 'por_entregar' => $porEntregar['n'], 'por_pagar' => $porPagar['n']];
    }

    public function ventasPorDia($dias = 14) {
        $filas = $this->todos("SELECT DATE(fecha) AS dia, SUM(total) AS monto FROM ventas
                                WHERE estado_pago='Pagado' AND fecha >= DATE_SUB(CURDATE(), INTERVAL " . (int) ($dias - 1) . " DAY)
                                GROUP BY DATE(fecha)");
        $mapa = [];
        foreach ($filas as $f) { $mapa[$f['dia']] = (float) $f['monto']; }
        $res = [];
        for ($i = $dias - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-$i day"));
            $res[] = ['dia' => $d, 'monto' => $mapa[$d] ?? 0];
        }
        return $res;
    }

    public function topProductos($n = 5) {
        return $this->todos("SELECT p.nombre, SUM(d.cantidad) AS unidades, SUM(d.subtotal) AS monto
                               FROM detalle_ventas d INNER JOIN ventas v ON v.id_venta = d.id_venta
                               INNER JOIN productos p ON p.id_producto = d.id_producto
                              WHERE v.estado_pago = 'Pagado' GROUP BY p.id_producto, p.nombre ORDER BY unidades DESC LIMIT " . (int) $n);
    }

    public function stockCritico() {
        return $this->todos("SELECT * FROM productos WHERE stock_bodega <= stock_minimo ORDER BY stock_bodega ASC");
    }

    public function enviosPendientes() {
        return $this->uno("SELECT COUNT(*) AS n FROM envios WHERE estado IN ('Pendiente','En ruta')")['n'];
    }

    // ------------------------------------------------ pedidos
    public function pedidos($f) {
        $w = ['1=1']; $p = [];
        if (!empty($f['pago'])) { $w[] = 'v.estado_pago = :pago'; $p[':pago'] = $f['pago']; }
        if (!empty($f['estado'])) { $w[] = 'v.estado_pedido = :est'; $p[':est'] = $f['estado']; }
        if (!empty($f['q'])) { $w[] = '(c.razon_social LIKE :q1 OR c.rut_identificador LIKE :q2 OR v.id_venta = :q3)'; $p[':q1'] = '%' . $f['q'] . '%'; $p[':q2'] = '%' . $f['q'] . '%'; $p[':q3'] = (int) preg_replace('/\D/', '', $f['q']); }
        return $this->todos("SELECT v.*, c.razon_social, e.estado AS estado_envio, e.id_envio
                               FROM ventas v INNER JOIN clientes c ON c.id_cliente = v.id_cliente
                               LEFT JOIN envios e ON e.id_venta = v.id_venta
                              WHERE " . implode(' AND ', $w) . " ORDER BY v.fecha DESC, v.id_venta DESC LIMIT 200", $p);
    }

    public function cambiarEstadoPedido($id, $nuevo) {
        return $this->ejecutar("UPDATE ventas SET estado_pedido = :e WHERE id_venta = :id", [':e' => $nuevo, ':id' => $id]);
    }

    public function crearEnvio($idVenta, $idViaje) {
        $st = $this->db->prepare("CALL sp_crear_envio(:v, :vi)");
        $st->execute([':v' => $idVenta, ':vi' => $idViaje ?: null]);
        $st->closeCursor();
    }

    public function anularVenta($id) {
        $st = $this->db->prepare("CALL sp_anular_venta(:v)");
        $st->execute([':v' => $id]);
        $st->closeCursor();
    }

    // ------------------------------------------------ inventario
    public function productos() {
        return $this->todos("SELECT p.*, c.nombre AS categoria FROM productos p INNER JOIN categorias c ON c.id_categoria = p.id_categoria ORDER BY p.nombre");
    }
    public function proveedores() { return $this->todos("SELECT id_proveedor, razon_social FROM proveedores ORDER BY razon_social"); }
    public function alertas() {
        return $this->todos("SELECT a.*, p.nombre FROM alertas_stock a INNER JOIN productos p ON p.id_producto = a.id_producto WHERE a.leida = 0 ORDER BY a.fecha DESC LIMIT 20");
    }
    public function marcarAlerta($id) { $this->ejecutar("UPDATE alertas_stock SET leida = 1 WHERE id_alerta = :id", [':id' => $id]); }
    public function movimientos($n = 10) {
        return $this->todos("SELECT m.*, p.nombre FROM movimientos_inventario m INNER JOIN productos p ON p.id_producto = m.id_producto ORDER BY m.fecha DESC, m.id_movimiento DESC LIMIT " . (int) $n);
    }
    public function comprasRecientes($n = 6) {
        return $this->todos("SELECT c.*, pr.razon_social FROM compras c INNER JOIN proveedores pr ON pr.id_proveedor = c.id_proveedor ORDER BY c.fecha DESC, c.id_compra DESC LIMIT " . (int) $n);
    }

    public function movimiento($idProducto, $idUsuario, $tipo, $origen, $destino, $cant, $motivo) {
        $st = $this->db->prepare("CALL sp_registrar_movimiento(:p, :u, :t, :o, :d, :c, :m)");
        $st->execute([':p' => $idProducto, ':u' => $idUsuario, ':t' => $tipo, ':o' => $origen, ':d' => $destino, ':c' => $cant, ':m' => $motivo]);
        $st->closeCursor();
    }

    // Recepción de mercadería: compra + detalle; el trigger sube el stock de bodega
    public function recepcionCompra($idProveedor, $idUsuario, $factura, $idProducto, $cantidad, $costo) {
        $this->db->beginTransaction();
        try {
            $total = $cantidad * $costo;
            $this->ejecutar("INSERT INTO compras (id_proveedor, id_usuario, num_factura, total) VALUES (:pr, :u, :f, :t)",
                            [':pr' => $idProveedor, ':u' => $idUsuario, ':f' => $factura, ':t' => $total]);
            $idCompra = (int) $this->db->lastInsertId();
            $this->ejecutar("INSERT INTO detalle_compras (id_compra, id_producto, cantidad, costo_unitario, subtotal) VALUES (:c, :p, :q, :co, :s)",
                            [':c' => $idCompra, ':p' => $idProducto, ':q' => $cantidad, ':co' => $costo, ':s' => $total]);
            $this->db->commit();
            return $idCompra;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) { $this->db->rollBack(); }
            throw $e;
        }
    }

    // ------------------------------------------------ despacho
    public function envios() {
        return $this->todos("SELECT e.*, v.total, c.razon_social, vi.estado AS estado_viaje, ca.patente
                               FROM envios e INNER JOIN ventas v ON v.id_venta = e.id_venta
                               INNER JOIN clientes c ON c.id_cliente = v.id_cliente
                               LEFT JOIN viajes vi ON vi.id_viaje = e.id_viaje LEFT JOIN camiones ca ON ca.id_camion = vi.id_camion
                              WHERE v.estado_pago <> 'Anulado' ORDER BY FIELD(e.estado,'Pendiente','En ruta','No entregado','Entregado'), e.id_envio DESC LIMIT 100");
    }
    public function viajesAbiertos() {
        return $this->todos("SELECT vi.*, ca.patente, CONCAT(TRIM(u.nombre),' ',TRIM(u.apellido)) AS repartidor
                               FROM viajes vi INNER JOIN camiones ca ON ca.id_camion = vi.id_camion INNER JOIN usuarios u ON u.id_usuario = vi.id_usuario
                              WHERE vi.estado <> 'Finalizado' ORDER BY vi.fecha_salida DESC");
    }
    public function camiones() { return $this->todos("SELECT * FROM camiones ORDER BY patente"); }
    public function repartidores() { return $this->todos("SELECT id_usuario, CONCAT(TRIM(nombre),' ',TRIM(apellido)) AS nombre FROM usuarios WHERE id_rol = 5 AND estado = 1 ORDER BY nombre"); }

    public function crearViaje($idCamion, $idRepartidor) {
        $this->ejecutar("INSERT INTO viajes (id_camion, id_usuario, fecha_salida, estado) VALUES (:c, :u, NOW(), 'Programado')", [':c' => $idCamion, ':u' => $idRepartidor]);
        return (int) $this->db->lastInsertId();
    }
    // Devuelve: 'ok' (asignado o cambiado), 'igual' (ya estaba en ese viaje), 'no_pendiente', 'sin_envio' o 'sin_viaje'.
    // Antes se usaba el número de filas afectadas, pero MySQL devuelve 0 cuando no hay cambios y eso se veía como error.
    public function asignarViaje($idEnvio, $idViaje) {
        $e = $this->envio($idEnvio);
        if (!$e) { return 'sin_envio'; }
        if ($e['estado'] !== 'Pendiente') { return 'no_pendiente'; }
        if ($idViaje) {
            $v = $this->viaje($idViaje);
            if (!$v || $v['estado'] === 'Finalizado') { return 'sin_viaje'; }
            if ((int) $e['id_viaje'] === (int) $idViaje) { return 'igual'; }
        } elseif ($e['id_viaje'] === null) {
            return 'igual';
        }
        $this->ejecutar("UPDATE envios SET id_viaje = :vi WHERE id_envio = :e", [':vi' => $idViaje ?: null, ':e' => $idEnvio]);
        return 'ok';
    }

    // ------------------------------------------------ repartidor
    public function misViajes($idUsuario, $todos = false) {
        $sql = "SELECT vi.*, ca.patente FROM viajes vi INNER JOIN camiones ca ON ca.id_camion = vi.id_camion
                 WHERE vi.estado <> 'Finalizado'" . ($todos ? '' : ' AND vi.id_usuario = :u') . " ORDER BY vi.estado = 'En ruta' DESC, vi.fecha_salida";
        return $this->todos($sql, $todos ? [] : [':u' => $idUsuario]);
    }
    public function viaje($id) { return $this->uno("SELECT * FROM viajes WHERE id_viaje = :id", [':id' => $id]); }
    public function enviosDeViaje($idViaje) {
        return $this->todos("SELECT e.*, v.id_venta, c.razon_social, c.telefono FROM envios e INNER JOIN ventas v ON v.id_venta = e.id_venta
                               INNER JOIN clientes c ON c.id_cliente = v.id_cliente WHERE e.id_viaje = :v ORDER BY e.id_envio", [':v' => $idViaje]);
    }
    public function productosDeVenta($idVenta) {
        return $this->todos("SELECT p.id_producto, p.codigo_sku, p.nombre, d.cantidad FROM detalle_ventas d INNER JOIN productos p ON p.id_producto = d.id_producto WHERE d.id_venta = :v", [':v' => $idVenta]);
    }
    public function envio($id) { return $this->uno("SELECT * FROM envios WHERE id_envio = :id", [':id' => $id]); }

    public function salirARuta($idViaje) {
        $this->db->beginTransaction();
        try {
            $v = $this->viaje($idViaje);
            $this->ejecutar("UPDATE viajes SET estado = 'En ruta', fecha_salida = NOW() WHERE id_viaje = :v AND estado = 'Programado'", [':v' => $idViaje]);
            $this->ejecutar("UPDATE envios e INNER JOIN ventas ve ON ve.id_venta = e.id_venta SET e.estado = 'En ruta'
                              WHERE e.id_viaje = :v AND e.estado = 'Pendiente' AND ve.estado_pedido IN ('Listo para entrega')", [':v' => $idViaje]);
            $this->ejecutar("UPDATE camiones SET estado = 'En ruta' WHERE id_camion = :c", [':c' => $v['id_camion']]);
            $this->db->commit();
        } catch (Exception $e) {
            if ($this->db->inTransaction()) { $this->db->rollBack(); }
            throw $e;
        }
    }

    public function marcarEnvio($idEnvio, $estado) {
        return $this->ejecutar("UPDATE envios SET estado = :e WHERE id_envio = :id AND estado = 'En ruta'", [':e' => $estado, ':id' => $idEnvio]);
    }

    // cierra el viaje si ya no quedan envíos en ruta
    public function cerrarViajeSiTermino($idViaje) {
        $pend = $this->uno("SELECT COUNT(*) AS n FROM envios WHERE id_viaje = :v AND estado IN ('Pendiente','En ruta')", [':v' => $idViaje])['n'];
        if ($pend > 0) { return false; }
        $v = $this->viaje($idViaje);
        $this->ejecutar("UPDATE viajes SET estado = 'Finalizado', fecha_regreso = NOW() WHERE id_viaje = :v", [':v' => $idViaje]);
        $this->ejecutar("UPDATE camiones SET estado = 'Disponible' WHERE id_camion = :c", [':c' => $v['id_camion']]);
        return true;
    }
}
?>
