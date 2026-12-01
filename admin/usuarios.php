<?php
require __DIR__ . '/crud.php';
crud([
    'tabla' => 'usuarios', 'titulo' => 'Usuarios', 'singular' => 'usuario',
    'solo_admin' => true, 'protegido' => $_SESSION['uid'] ?? 0,
    'buscar' => ['nombre', 'usuario'],
    'campos' => [
        'nombre'  => ['l' => 'Nombre', 't' => 'text', 'r' => 1, 'v' => 1],
        'usuario' => ['l' => 'Usuario (para ingresar)', 't' => 'text', 'r' => 1, 'v' => 1],
        'clave'   => ['l' => 'Contraseña', 't' => 'password', 'r' => 1],
        'rol'     => ['l' => 'Rol', 't' => 'select', 'o' => ['admin' => 'Administrador', 'empleado' => 'Empleado'], 'v' => 1],
        'activo'  => ['l' => 'Activo', 't' => 'checkbox', 'd' => 1, 'v' => 1],
    ],
]);
