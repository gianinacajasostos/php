<?php
// Conexión a MySQL de XAMPP (usuario root, sin clave, puerto 3306).
// Si tu MySQL usa otro puerto, cambia 'localhost' por 'localhost:3307' (por ejemplo).
mysqli_report(MYSQLI_REPORT_OFF);
$db = @new mysqli('localhost', 'root', '', 'happypopphp');
if ($db->connect_errno) {
    die('No hay conexión con la base de datos. Enciende MySQL en XAMPP e importa database.sql en phpMyAdmin.');
}
$db->set_charset('utf8mb4');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
