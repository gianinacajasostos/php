<?php
require_once __DIR__ . '/../includes/auth.php';
requiere_login();

function cabecera($titulo) {
    $act = basename($_SERVER['SCRIPT_NAME'], '.php');
    $menu = ['dashboard' => 'Dashboard', 'pedidos' => 'Pedidos', 'clientes' => 'Clientes', 'productos' => 'Productos'];
    if (($_SESSION['rol'] ?? '') === 'admin') $menu['usuarios'] = 'Usuarios';
    ?><!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?> · Happy Pop Admin</title><link rel="stylesheet" href="admin.css"></head>
<body><div class="app"><aside>
<div class="brand">Happy Pop<small>Panel de administración</small></div>
<nav><?php foreach ($menu as $k => $v): ?><a href="<?= $k ?>.php" class="<?= $act === $k ? 'on' : '' ?>"><?= $v ?></a><?php endforeach; ?></nav>
<div class="pie-nav"><a href="../index.php" target="_blank">Ver sitio ↗</a><a href="logout.php">Salir (<?= e($_SESSION['usuario'] ?? '') ?>)</a></div>
</aside><main><h1><?= e($titulo) ?></h1>
<?php }

function pie() { echo '</main></div></body></html>'; }
