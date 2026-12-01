<?php
require __DIR__ . '/crud.php';
crud([
    'tabla' => 'clientes', 'titulo' => 'Clientes', 'singular' => 'cliente',
    'buscar' => ['nombre', 'telefono', 'email'],
    'campos' => [
        'nombre'    => ['l' => 'Nombre completo', 't' => 'text',  'r' => 1, 'v' => 1],
        'telefono'  => ['l' => 'Teléfono (WhatsApp)', 't' => 'tel', 'r' => 1, 'v' => 1],
        'email'     => ['l' => 'Correo', 't' => 'email', 'v' => 1],
        'direccion' => ['l' => 'Dirección', 't' => 'text', 'v' => 1],
    ],
]);
