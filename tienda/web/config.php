<?php
mysqli_report(MYSQLI_REPORT_OFF);

// R-G13-04: las credenciales ya no están en el código publicado.
// Se leen desde un archivo fuera del webroot (/etc/tienda/secreto.php, root:apache 640)
// que crea el despliegue con una contraseña generada al azar.
$cfg = @include '/etc/tienda/secreto.php';
if (!is_array($cfg)) {
    error_log('tienda: no se encontro /etc/tienda/secreto.php');
    http_response_code(500);
    exit('Servicio no disponible.');
}

$db = @new mysqli($cfg['DB_HOST'], $cfg['DB_USER'], $cfg['DB_PASS'], $cfg['DB_NAME']);
if ($db->connect_error) {
    // R-G13-08: el detalle queda en el log del servidor, nunca en pantalla.
    error_log('tienda: error de conexion a la BD: ' . $db->connect_error);
    http_response_code(503);
    exit('Servicio no disponible. Intente mas tarde.');
}
$db->set_charset('utf8mb4');

// R-G13-16: cookie de sesión solo por HTTPS, inaccesible desde JavaScript y sin envío entre sitios.
session_name('TNSESSID');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Strict']);
session_start();
if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = []; }
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }

$ADMIN_USER = $cfg['ADMIN_USER'] ?? 'admin';
$ADMIN_HASH = $cfg['ADMIN_HASH'] ?? '';

function clp($n) { return '$' . number_format($n, 0, ',', '.'); }
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// R-G13-16: token CSRF en todos los formularios que modifican datos.
function csrf_campo() { return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">'; }
function csrf_ok() { return isset($_POST['csrf']) && is_string($_POST['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']); }

// R-G13-10: registro de eventos de seguridad en el log de Apache (error_log).
function registrar($evento) { error_log('tienda-seguridad: ' . $evento . ' ip=' . ($_SERVER['REMOTE_ADDR'] ?? '-')); }
