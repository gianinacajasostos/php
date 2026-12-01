<?php
// Recibe el pedido del formulario público y lo guarda en la base de datos.
require __DIR__ . '/includes/db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // errores como excepciones

function volver($q) { header('Location: index.php?' . $q . '#pedir'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') volver('');

$nombre = trim($_POST['nombre'] ?? '');
$tel    = preg_replace('/\D+/', '', $_POST['telefono'] ?? '');
$fecha  = !empty($_POST['fecha']) ? $_POST['fecha'] : null;
$dir    = trim($_POST['direccion'] ?? '');
$notas  = trim($_POST['notas'] ?? '');

if ($nombre === '' || strlen($tel) < 7) volver('err=' . urlencode('Escribe tu nombre y un celular válido.'));

// Los precios se leen de la base de datos, nunca del formulario.
$items = []; $total = 0;
foreach (($_POST['cant'] ?? []) as $pid => $cant) {
    $pid = (int)$pid; $cant = (int)$cant;
    if ($cant <= 0 || $cant > 50) continue;
    $q = $db->prepare('SELECT precio FROM productos WHERE id=? AND activo=1 AND precio>0');
    $q->bind_param('i', $pid); $q->execute();
    $r = $q->get_result()->fetch_assoc();
    if (!$r) continue;
    $sub = $r['precio'] * $cant; $total += $sub;
    $items[] = [$pid, $cant, $r['precio'], $sub];
}
if (!$items) volver('err=' . urlencode('Elige al menos un producto.'));

$db->begin_transaction();
try {
    $q = $db->prepare('SELECT id FROM clientes WHERE telefono=?');
    $q->bind_param('s', $tel); $q->execute();
    $c = $q->get_result()->fetch_assoc();
    if ($c) { $cid = (int)$c['id']; }
    else {
        $q = $db->prepare('INSERT INTO clientes(nombre,telefono,direccion) VALUES(?,?,?)');
        $q->bind_param('sss', $nombre, $tel, $dir); $q->execute();
        $cid = $db->insert_id;
    }
    $q = $db->prepare('INSERT INTO pedidos(cliente_id,fecha_entrega,direccion,notas,total) VALUES(?,?,?,?,?)');
    $q->bind_param('isssd', $cid, $fecha, $dir, $notas, $total); $q->execute();
    $pedido = $db->insert_id;
    $d = $db->prepare('INSERT INTO detalle_pedido(pedido_id,producto_id,cantidad,precio_unit,subtotal) VALUES(?,?,?,?,?)');
    foreach ($items as $it) { $d->bind_param('iiidd', $pedido, $it[0], $it[1], $it[2], $it[3]); $d->execute(); }
    $db->commit();
} catch (Throwable $ex) {
    $db->rollback();
    volver('err=' . urlencode('No se pudo registrar el pedido. Intenta de nuevo o escríbenos por WhatsApp.'));
}
volver('ok=' . $pedido);
