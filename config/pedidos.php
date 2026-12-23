<?php
// Consultas de ventas/pedidos compartidas por la tienda, el portal del cliente y el panel
require_once __DIR__ . '/auth.php';

// Folio visible del pedido: EV-0012
function folio($idVenta) {
    return 'EV-' . str_pad((string) $idVenta, 4, '0', STR_PAD_LEFT);
}

class Pedido_model {
    private $db;

    public function __construct() {
        $this->db = db();
    }

    public function venta($id) {
        $st = $this->db->prepare("SELECT v.*, c.razon_social, c.rut_identificador, c.giro, c.direccion, c.telefono, c.email AS email_cliente
                                    FROM ventas v INNER JOIN clientes c ON c.id_cliente = v.id_cliente WHERE v.id_venta = :id");
        $st->execute([':id' => $id]);
        return $st->fetch();
    }

    public function detalle($id) {
        $st = $this->db->prepare("SELECT d.*, p.codigo_sku, p.nombre, p.imagen FROM detalle_ventas d
                                    INNER JOIN productos p ON p.id_producto = d.id_producto WHERE d.id_venta = :id ORDER BY d.id_detalle_venta");
        $st->execute([':id' => $id]);
        return $st->fetchAll();
    }

    public function pagos($id) {
        $st = $this->db->prepare("SELECT * FROM pagos WHERE id_venta = :id ORDER BY id_pago");
        $st->execute([':id' => $id]);
        return $st->fetchAll();
    }

    public function envio($idVenta) {
        $st = $this->db->prepare("SELECT e.*, vi.estado AS estado_viaje, vi.fecha_salida, ca.patente,
                                         CONCAT(TRIM(u.nombre), ' ', TRIM(u.apellido)) AS repartidor
                                    FROM envios e
                                    LEFT JOIN viajes vi ON vi.id_viaje = e.id_viaje
                                    LEFT JOIN camiones ca ON ca.id_camion = vi.id_camion
                                    LEFT JOIN usuarios u ON u.id_usuario = vi.id_usuario
                                   WHERE e.id_venta = :id");
        $st->execute([':id' => $idVenta]);
        return $st->fetch();
    }

    public function ventasDeCliente($idCliente) {
        $st = $this->db->prepare("SELECT v.*, e.estado AS estado_envio, e.id_envio FROM ventas v
                                    LEFT JOIN envios e ON e.id_venta = v.id_venta
                                   WHERE v.id_cliente = :c ORDER BY v.fecha DESC, v.id_venta DESC");
        $st->execute([':c' => $idCliente]);
        return $st->fetchAll();
    }

    // Pasos que ve el cliente en el seguimiento: estado = hecho | actual | pendiente | error
    public function seguimiento($venta, $envio) {
        $pasos = [];
        $pasos[] = ['Pedido recibido', fecha_hora($venta['fecha']) . ' · ' . folio($venta['id_venta']), 'hecho'];

        if ($venta['estado_pago'] === 'Anulado') {
            $pasos[] = ['Pedido anulado', 'El pedido fue anulado y el stock quedó liberado.', 'error'];
            return $pasos;
        }
        $pagado = $venta['estado_pago'] === 'Pagado';
        $pasos[] = ['Pago', $pagado ? 'Pago validado' : 'Pendiente de pago', $pagado ? 'hecho' : 'actual'];

        $ped = $venta['estado_pedido'];
        $listo = in_array($ped, ['Listo para entrega', 'Entregado'], true);
        $pasos[] = ['Preparación en bodega',
                    $listo ? 'Pedido empacado' : ($ped === 'En preparación' ? 'Estamos preparando tu pedido' : 'Se prepara una vez validado el pago'),
                    $listo ? 'hecho' : ($ped === 'En preparación' ? 'actual' : 'pendiente')];

        if ($envio) {
            $detalle = 'Esperando asignación a un viaje';
            $est = 'pendiente';
            if ($envio['estado'] === 'Entregado')      { $detalle = 'Entregado el ' . fecha_hora($envio['fecha_entrega']); $est = 'hecho'; }
            elseif ($envio['estado'] === 'En ruta')    { $detalle = 'En camino a ' . $envio['direccion_entrega'] . ($envio['repartidor'] ? ' · Repartidor: ' . $envio['repartidor'] : ''); $est = 'actual'; }
            elseif ($envio['estado'] === 'No entregado') { $detalle = 'No se pudo entregar. Te contactaremos.'; $est = 'error'; }
            elseif ($envio['id_viaje'])                { $detalle = 'Asignado a un viaje · destino ' . $envio['direccion_entrega']; $est = $listo ? 'actual' : 'pendiente'; }
            elseif ($listo)                            { $detalle = 'Listo para despacho · destino ' . $envio['direccion_entrega']; $est = 'actual'; }
            $pasos[] = ['Despacho', $detalle, $est];
        } else {
            $pasos[] = ['Retiro en bodega', $ped === 'Entregado' ? 'Retirado' : ($listo ? 'Tu pedido está listo para retirar' : 'Disponible para retiro cuando esté preparado'),
                        $ped === 'Entregado' ? 'hecho' : ($listo ? 'actual' : 'pendiente')];
        }
        $pasos[] = ['Entregado', $ped === 'Entregado' ? 'Pedido entregado' : 'Pendiente', $ped === 'Entregado' ? 'hecho' : 'pendiente'];
        return $pasos;
    }
}
?>
