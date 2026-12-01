<?php
require_once __DIR__ . '/../includes/auth.php';
$err = '';

$res = $db->query('SELECT COUNT(*) FROM usuarios');
if (!$res) die('Falta importar database.sql en phpMyAdmin.');
if ($res->fetch_row()[0] == 0) {   // primer uso: crea admin / admin123
    $h = password_hash('admin123', PASSWORD_DEFAULT);
    $st = $db->prepare("INSERT INTO usuarios(nombre,usuario,clave,rol) VALUES('Administrador','admin',?,'admin')");
    $st->bind_param('s', $h); $st->execute();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['usuario'] ?? '');
    $st = $db->prepare('SELECT id,usuario,clave,rol FROM usuarios WHERE usuario=? AND activo=1');
    $st->bind_param('s', $u); $st->execute();
    $r = $st->get_result()->fetch_assoc();
    if ($r && password_verify($_POST['clave'] ?? '', $r['clave'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $r['id']; $_SESSION['usuario'] = $r['usuario']; $_SESSION['rol'] = $r['rol'];
        header('Location: dashboard.php'); exit;
    }
    $err = 'Usuario o contraseña incorrectos.';
}
?><!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ingresar · Happy Pop Admin</title><link rel="stylesheet" href="admin.css"></head>
<body><form class="login" method="post">
<div class="brand" style="color:var(--vino)">Happy Pop<small>Panel de administración</small></div>
<?php if ($err): ?><div class="aviso err"><?= e($err) ?></div><?php endif; ?>
<input name="usuario" placeholder="Usuario" required autofocus>
<input type="password" name="clave" placeholder="Contraseña" required>
<button class="btn">Ingresar</button>
</form></body></html>
