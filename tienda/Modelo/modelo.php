<?php
require_once __DIR__ . '/../../config/auth.php';

class Tienda_model {
    private $conexion;

    public function __construct() {
        $this->conexion = db();
    }

    // precio neto unitario que se aplica según la cantidad (igual que el procedimiento sp_agregar_detalle_venta)
    public static function precio($p, $cantidad) {
        return ($p['precio_mayorista'] > 0 && $cantidad >= $p['cantidad_minima_mayorista']) ? $p['precio_mayorista'] : $p['precio_unitario'];
    }

    public function getCategorias() {
        return $this->conexion->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre")->fetchAll();
    }

    public function getValoresDistintos($columna) {
        $permitidas = ['material', 'uso'];
        if (!in_array($columna, $permitidas, true)) { return []; }
        return $this->conexion->query("SELECT DISTINCT $columna AS v FROM productos WHERE $columna IS NOT NULL AND $columna <> '' ORDER BY $columna")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getProductos($f) {
        $where = ['1=1'];
        $par = [];
        if (!empty($f['q'])) {
            $where[] = "(p.nombre LIKE :q1 OR p.codigo_sku LIKE :q2 OR p.material LIKE :q3 OR p.descripcion LIKE :q4 OR c.nombre LIKE :q5)";
            foreach ([1, 2, 3, 4, 5] as $i) { $par[':q' . $i] = '%' . $f['q'] . '%'; }
        }
        if (!empty($f['categoria'])) { $where[] = "p.id_categoria = :cat"; $par[':cat'] = (int) $f['categoria']; }
        if (!empty($f['material']))  { $where[] = "p.material = :mat";     $par[':mat'] = $f['material']; }
        if (!empty($f['uso']))       { $where[] = "p.uso = :uso";           $par[':uso'] = $f['uso']; }
        switch ($f['capacidad'] ?? '') {
            case 'a': $where[] = "p.capacidad_ml BETWEEN 1 AND 300"; break;
            case 'b': $where[] = "p.capacidad_ml BETWEEN 301 AND 600"; break;
            case 'c': $where[] = "p.capacidad_ml BETWEEN 601 AND 1000"; break;
            case 'd': $where[] = "p.capacidad_ml > 1000"; break;
        }
        if (!empty($f['stock'])) { $where[] = "p.stock_bodega > 0"; }
        if (!empty($f['mayorista'])) { $where[] = "p.precio_mayorista > 0"; }
        $orden = ['precio_asc' => 'p.precio_unitario ASC', 'precio_desc' => 'p.precio_unitario DESC', 'nombre' => 'p.nombre ASC'][$f['orden'] ?? ''] ?? 'p.id_producto ASC';
        $st = $this->conexion->prepare("SELECT p.*, c.nombre AS categoria FROM productos p INNER JOIN categorias c ON c.id_categoria = p.id_categoria
                                         WHERE " . implode(' AND ', $where) . " ORDER BY $orden");
        $st->execute($par);
        return $st->fetchAll();
    }

    public function getProductoById($id) {
        $st = $this->conexion->prepare("SELECT p.*, c.nombre AS categoria FROM productos p INNER JOIN categorias c ON c.id_categoria = p.id_categoria WHERE p.id_producto = :id");
        $st->execute([':id' => $id]);
        return $st->fetch();
    }

    // [id_producto => cantidad] -> líneas con datos del producto y totales
    public function getCarrito($carrito) {
        $lineas = [];
        $neto = 0;
        foreach ($carrito as $id => $cant) {
            $p = $this->getProductoById($id);
            if (!$p) { continue; }
            $precio = self::precio($p, $cant);
            $sub = $precio * $cant;
            $neto += $sub;
            $lineas[] = ['p' => $p, 'cantidad' => (int) $cant, 'precio' => $precio, 'subtotal' => $sub];
        }
        $iva = round($neto * 0.19);
        return ['lineas' => $lineas, 'neto' => $neto, 'iva' => $iva, 'total' => $neto + $iva];
    }

    public function getCliente($idCliente) {
        $st = $this->conexion->prepare("SELECT * FROM clientes WHERE id_cliente = :id");
        $st->execute([':id' => $idCliente]);
        return $st->fetch();
    }

    // Crea la venta completa en una transacción usando los procedimientos almacenados.
    // Si algo falla (por ejemplo stock insuficiente) no queda nada a medias.
    public function crearVentaCompleta($idCliente, $idUsuario, $tipoDocumento, $lineas, $conDespacho) {
        $this->conexion->beginTransaction();
        try {
            $st = $this->conexion->prepare("CALL sp_crear_venta(:c, :u, :t)");
            $st->execute([':c' => $idCliente, ':u' => $idUsuario, ':t' => $tipoDocumento]);
            $idVenta = (int) $st->fetchColumn();
            $st->closeCursor();

            foreach ($lineas as $l) {
                $st = $this->conexion->prepare("CALL sp_agregar_detalle_venta(:v, :p, :q)");
                $st->execute([':v' => $idVenta, ':p' => $l['p']['id_producto'], ':q' => $l['cantidad']]);
                $st->closeCursor();
            }
            if ($conDespacho) {
                $st = $this->conexion->prepare("CALL sp_crear_envio(:v, NULL)");
                $st->execute([':v' => $idVenta]);
                $st->closeCursor();
            }
            $this->conexion->commit();
            return $idVenta;
        } catch (Exception $e) {
            if ($this->conexion->inTransaction()) { $this->conexion->rollBack(); }
            throw $e;
        }
    }

    public function registrarPago($idVenta, $metodo, $aprobado) {
        $st = $this->conexion->prepare("CALL sp_registrar_pago(:v, :m, :a)");
        $st->execute([':v' => $idVenta, ':m' => $metodo, ':a' => $aprobado ? 1 : 0]);
        $st->closeCursor();
    }

    public function anularVenta($idVenta) {
        $st = $this->conexion->prepare("CALL sp_anular_venta(:v)");
        $st->execute([':v' => $idVenta]);
        $st->closeCursor();
    }
}
?>
