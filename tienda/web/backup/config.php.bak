<?php
mysqli_report(MYSQLI_REPORT_OFF);
// Conexion a la base de datos de la tienda
$DB_HOST = '200.100.0.3';
$DB_USER = 'tienda';
$DB_PASS = 'Tienda2024';
$DB_NAME = 'darsr_tienda';

$db = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($db->connect_error) {
    die('Error de conexion a ' . $DB_HOST . ': ' . $db->connect_error);
}
$db->set_charset('utf8mb4');
session_start();
if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = []; }

function clp($n) { return '$' . number_format($n, 0, ',', '.'); }
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
