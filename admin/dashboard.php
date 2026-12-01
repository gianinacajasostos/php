<?php
require __DIR__ . '/layout.php';
function uno($sql) { global $db; return $db->query($sql)->fetch_row()[0]; }

$kpis = [
    'Pedidos pendientes' => uno("SELECT COUNT(*) FROM pedidos WHERE estado='Pendiente'"),
    'Ventas del mes'     => 'S/ ' . number_format(uno("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE estado<>'Cancelado' AND YEAR(creado)=YEAR(CURDATE()) AND MONTH(creado)=MONTH(CURDATE())"), 2),
    'Clientes'           => uno('SELECT COUNT(*) FROM clientes'),
    'Productos activos'  => uno('SELECT COUNT(*) FROM productos WHERE activo=1'),
];
$estados = $db->query("SELECT estado, COUNT(*) n FROM pedidos GROUP BY estado")->fetch_all(MYSQLI_ASSOC);
$max = max(1, ...array_column($estados, 'n') ?: [1]);
$ultimos = $db->query('SELECT p.id, c.nombre, p.total, p.estado, p.creado FROM pedidos p JOIN clientes c ON c.id=p.cliente_id ORDER BY p.id DESC LIMIT 8')->fetch_all(MYSQLI_ASSOC);
$top = $db->query("SELECT pr.nombre, SUM(d.cantidad) n FROM detalle_pedido d JOIN productos pr ON pr.id=d.producto_id JOIN pedidos p ON p.id=d.pedido_id WHERE p.estado<>'Cancelado' GROUP BY pr.id ORDER BY n DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$maxTop = max(1, ...array_column($top, 'n') ?: [1]);

cabecera('Dashboard'); ?>
<div class="kpis"><?php foreach ($kpis as $k => $v): ?><div class="kpi"><b><?= e($v) ?></b><span><?= e($k) ?></span></div><?php endforeach; ?></div>
<div class="dos">
  <div class="caja"><h2>Últimos pedidos</h2>
    <table><tr><th>N.º</th><th>Cliente</th><th>Total</th><th>Estado</th><th></th></tr>
    <?php foreach ($ultimos as $u): ?><tr><td><?= $u['id'] ?></td><td><?= e($u['nombre']) ?></td><td>S/ <?= number_format($u['total'], 2) ?></td>
      <td><span class="chip <?= $u['estado'] ?>"><?= $u['estado'] ?></span></td><td><a href="pedidos.php?id=<?= $u['id'] ?>">Ver</a></td></tr><?php endforeach; ?>
    <?php if (!$ultimos) echo '<tr><td colspan="5">Aún no hay pedidos.</td></tr>'; ?></table></div>
  <div>
    <div class="caja" style="margin-bottom:16px"><h2>Pedidos por estado</h2>
      <?php foreach ($estados as $s): ?><div><?= e($s['estado']) ?> · <b><?= $s['n'] ?></b></div><div class="bar"><i style="width:<?= round($s['n'] / $max * 100) ?>%"></i></div><?php endforeach; ?></div>
    <div class="caja"><h2>Más vendidos</h2>
      <?php foreach ($top as $s): ?><div><?= e($s['nombre']) ?> · <b><?= $s['n'] ?></b></div><div class="bar"><i style="width:<?= round($s['n'] / $maxTop * 100) ?>%"></i></div><?php endforeach; ?>
      <?php if (!$top) echo 'Sin ventas todavía.'; ?></div>
  </div>
</div>
<?php pie();
