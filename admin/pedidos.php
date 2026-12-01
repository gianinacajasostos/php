<?php
require __DIR__ . '/layout.php';
$estados = ['Pendiente', 'Confirmado', 'Entregado', 'Cancelado'];
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $pid = (int)($_POST['id'] ?? 0);
    if (($_POST['a'] ?? '') === 'estado' && in_array($_POST['estado'] ?? '', $estados, true)) {
        $st = $db->prepare('UPDATE pedidos SET estado=? WHERE id=?');
        $st->bind_param('si', $_POST['estado'], $pid); $st->execute();
        header("Location: pedidos.php?id=$pid&ok=1"); exit;
    }
    if (($_POST['a'] ?? '') === 'borrar') {
        $st = $db->prepare('DELETE FROM pedidos WHERE id=?'); $st->bind_param('i', $pid); $st->execute();
        header('Location: pedidos.php?borrado=1'); exit;
    }
}

if ($id) {   // ---------- Detalle de un pedido ----------
    $st = $db->prepare('SELECT p.*, c.nombre cliente, c.telefono FROM pedidos p JOIN clientes c ON c.id=p.cliente_id WHERE p.id=?');
    $st->bind_param('i', $id); $st->execute();
    $p = $st->get_result()->fetch_assoc();
    cabecera($p ? 'Pedido N.º ' . $id : 'Pedido no encontrado');
    if (!$p) { echo '<a class="btn sec" href="pedidos.php">Volver</a>'; pie(); exit; }
    $st = $db->prepare('SELECT pr.nombre, d.cantidad, d.precio_unit, d.subtotal FROM detalle_pedido d JOIN productos pr ON pr.id=d.producto_id WHERE d.pedido_id=?');
    $st->bind_param('i', $id); $st->execute();
    $items = $st->get_result()->fetch_all(MYSQLI_ASSOC);
    $wa = 'https://wa.me/51' . preg_replace('/\D+/', '', $p['telefono']) . '?text=' . urlencode('Hola ' . $p['cliente'] . ', te escribimos de Happy Pop por tu pedido N.º ' . $id);
    if (!empty($_GET['ok'])) echo '<div class="aviso ok">Estado actualizado.</div>'; ?>
    <div class="dos">
      <div class="caja"><h2>Productos</h2>
        <table><tr><th>Producto</th><th>Cant.</th><th>P. unit.</th><th>Subtotal</th></tr>
        <?php foreach ($items as $i): ?><tr><td><?= e($i['nombre']) ?></td><td><?= $i['cantidad'] ?></td><td>S/ <?= number_format($i['precio_unit'], 2) ?></td><td>S/ <?= number_format($i['subtotal'], 2) ?></td></tr><?php endforeach; ?>
        <tr><th colspan="3">Total</th><th>S/ <?= number_format($p['total'], 2) ?></th></tr></table>
      </div>
      <div class="caja"><h2>Datos</h2>
        <p><b>Cliente:</b> <?= e($p['cliente']) ?></p><p><b>Teléfono:</b> <?= e($p['telefono']) ?></p>
        <p><b>Entrega:</b> <?= e($p['fecha_entrega'] ?: 'Sin fecha') ?></p><p><b>Dirección:</b> <?= e($p['direccion']) ?></p>
        <p><b>Notas:</b> <?= e($p['notas']) ?></p><p><b>Registrado:</b> <?= e($p['creado']) ?></p><br>
        <form method="post" class="acc"><?= csrf_campo() ?><input type="hidden" name="a" value="estado"><input type="hidden" name="id" value="<?= $id ?>">
          <select name="estado"><?php foreach ($estados as $s): ?><option <?= $s === $p['estado'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
          <button class="btn">Cambiar</button></form><br>
        <div class="acc"><a class="btn sec" target="_blank" href="<?= e($wa) ?>">WhatsApp ↗</a><a class="btn sec" href="pedidos.php">Volver</a>
          <form method="post" onsubmit="return confirm('¿Eliminar este pedido?')"><?= csrf_campo() ?><input type="hidden" name="a" value="borrar"><input type="hidden" name="id" value="<?= $id ?>"><button class="btn peligro">Eliminar</button></form></div>
      </div>
    </div>
    <?php pie(); exit;
}

// ---------- Lista de pedidos ----------
$f = $_GET['estado'] ?? ''; $q = trim($_GET['q'] ?? '');
$sql = 'SELECT p.id, c.nombre cliente, c.telefono, p.fecha_entrega, p.total, p.estado, p.creado FROM pedidos p JOIN clientes c ON c.id=p.cliente_id WHERE 1=1';
$types = ''; $par = [];
if (in_array($f, $estados, true)) { $sql .= ' AND p.estado=?'; $types .= 's'; $par[] = $f; }
if ($q !== '') { $sql .= ' AND (c.nombre LIKE ? OR c.telefono LIKE ? OR p.id=?)'; $types .= 'ssi'; array_push($par, "%$q%", "%$q%", (int)$q); }
$st = $db->prepare($sql . ' ORDER BY p.id DESC LIMIT 300');
if ($par) $st->bind_param($types, ...$par);
$st->execute(); $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
cabecera('Pedidos');
if (!empty($_GET['borrado'])) echo '<div class="aviso ok">Pedido eliminado.</div>'; ?>
<div class="barra"><form method="get" class="acc"><input name="q" value="<?= e($q) ?>" placeholder="Cliente, teléfono o N.º">
  <select name="estado"><option value="">Todos los estados</option><?php foreach ($estados as $s): ?><option <?= $s === $f ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
  <button class="btn sec">Filtrar</button></form></div>
<table><tr><th>N.º</th><th>Cliente</th><th>Teléfono</th><th>Entrega</th><th>Total</th><th>Estado</th><th>Registrado</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><?= e($r['cliente']) ?></td><td><?= e($r['telefono']) ?></td><td><?= e($r['fecha_entrega'] ?: '—') ?></td>
<td>S/ <?= number_format($r['total'], 2) ?></td><td><span class="chip <?= $r['estado'] ?>"><?= $r['estado'] ?></span></td><td><?= e($r['creado']) ?></td>
<td><a class="btn chico sec" href="pedidos.php?id=<?= $r['id'] ?>">Ver</a></td></tr><?php endforeach; if (!$rows) echo '<tr><td colspan="8">Sin pedidos.</td></tr>'; ?>
</table>
<?php pie();
