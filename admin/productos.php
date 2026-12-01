<?php
require __DIR__ . '/crud.php';
$cats = ['Cheesecakes' => 'Cheesecakes', 'Alfajores' => 'Alfajores', 'Regalos' => 'Regalos', 'Por encargo' => 'Por encargo', 'Más antojos' => 'Más antojos'];
crud([
    'tabla' => 'productos', 'titulo' => 'Productos', 'singular' => 'producto',
    'buscar' => ['nombre', 'categoria'],
    'campos' => [
        'imagen'      => ['l' => 'Imagen (nombre del archivo en la carpeta img/)', 't' => 'text', 'img' => 1, 'v' => 1],
        'nombre'      => ['l' => 'Nombre', 't' => 'text', 'r' => 1, 'v' => 1],
        'categoria'   => ['l' => 'Categoría', 't' => 'select', 'o' => $cats, 'v' => 1],
        'precio'      => ['l' => 'Precio S/ (0 = solo por consulta, no sale en el pedido en línea)', 't' => 'number', 'money' => 1, 'r' => 1, 'v' => 1],
        'descripcion' => ['l' => 'Descripción', 't' => 'textarea'],
        'activo'      => ['l' => 'Activo (visible en la página)', 't' => 'checkbox', 'd' => 1, 'v' => 1],
    ],
]);
