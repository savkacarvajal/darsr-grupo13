<?php require_once 'config.php';
// R-G13-02: el panel exige autenticación (usuario + contraseña con hash), con bloqueo tras intentos fallidos.
$MAX_INTENTOS = 5; $BLOQUEO = 300; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salir'])) {
  if (csrf_ok()) { $_SESSION = []; session_regenerate_id(true); }
  header('Location: admin.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario'])) {
  $bloq = $_SESSION['bloqueado_hasta'] ?? 0;
  if (!csrf_ok()) { $error = 'Solicitud invalida.'; }
  elseif ($bloq > time()) { $error = 'Demasiados intentos. Espere unos minutos.'; registrar('login admin bloqueado'); }
  elseif ($ADMIN_HASH !== '' && hash_equals($ADMIN_USER, (string)$_POST['usuario']) && password_verify((string)($_POST['clave'] ?? ''), $ADMIN_HASH)) {
    session_regenerate_id(true);
    $_SESSION['admin'] = true; $_SESSION['intentos'] = 0;
    registrar('login admin correcto');
    header('Location: admin.php'); exit;
  } else {
    $_SESSION['intentos'] = ($_SESSION['intentos'] ?? 0) + 1;
    if ($_SESSION['intentos'] >= $MAX_INTENTOS) { $_SESSION['bloqueado_hasta'] = time() + $BLOQUEO; $_SESSION['intentos'] = 0; }
    registrar('login admin fallido');
    sleep(1);
    $error = 'Usuario o contrasena incorrectos.';
  }
}

include 'header.php';
if (empty($_SESSION['admin'])): ?>
<h2>Acceso al panel de administracion</h2>
<?php if ($error): ?><p style="color:#c8102e"><?= h($error) ?></p><?php endif; ?>
<form method="post" class="card" style="max-width:360px">
  <?= csrf_campo() ?>
  Usuario<input name="usuario" required autocomplete="username">
  Contrasena<input name="clave" type="password" required autocomplete="current-password">
  <button>Ingresar</button>
</form>
<?php else:
$res = $db->query('SELECT p.id, p.fecha, p.total, p.estado, c.nombre, c.rut, c.email, c.telefono, c.direccion
                   FROM pedidos p JOIN clientes c ON c.id = p.cliente_id ORDER BY p.id DESC'); ?>
<h2>Panel de administracion - Pedidos</h2>
<form method="post"><?= csrf_campo() ?><input type="hidden" name="salir" value="1"><button>Cerrar sesion</button></form>
<table><tr><th>N&deg;</th><th>Fecha</th><th>Cliente</th><th>RUT</th><th>Correo</th><th>Telefono</th><th>Direccion</th><th>Total</th><th>Estado</th></tr>
<?php if ($res) while ($r = $res->fetch_assoc()): ?>
<tr><td><?= (int)$r['id'] ?></td><td><?= h($r['fecha']) ?></td><td><?= h($r['nombre']) ?></td><td><?= h($r['rut']) ?></td><td><?= h($r['email']) ?></td>
<td><?= h($r['telefono']) ?></td><td><?= h($r['direccion']) ?></td><td><?= clp($r['total']) ?></td><td><?= h($r['estado']) ?></td></tr>
<?php endwhile; ?></table>
<?php endif; include 'footer.php'; ?>
