<?php require_once 'config.php';
// R-G13-02: el panel exige autenticación (usuario + contraseña con hash), con bloqueo tras intentos fallidos.
$MAX_INTENTOS = 5; $BLOQUEO = 300; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salir'])) {
  if (csrf_ok()) { $_SESSION = []; session_regenerate_id(true); }
  header('Location: admin.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario'])) {
  $bloq = $_SESSION['bloqueado_hasta'] ?? 0;
  if (!csrf_ok()) { $error = 'La sesión expiró. Vuelve a intentarlo.'; }
  elseif ($bloq > time()) { $error = 'Demasiados intentos. Espera unos minutos antes de volver a intentar.'; registrar('login admin bloqueado'); }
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
    $error = 'Usuario o contraseña incorrectos.';
  }
}

include 'header.php';
if (empty($_SESSION['admin'])): ?>
<div class="login">
  <h1>Panel de administración</h1>
  <p class="lead">Acceso restringido al personal de TecnoNorte.</p>
  <?php if ($error): ?><div class="alerta" role="alert"><?= h($error) ?></div><?php endif; ?>
  <form method="post" class="panel">
    <?= csrf_campo() ?>
    <div class="campo"><label for="usuario">Usuario</label><input id="usuario" name="usuario" required autocomplete="username"></div>
    <div class="campo"><label for="clave">Contraseña</label><input id="clave" name="clave" type="password" required autocomplete="current-password"></div>
    <button class="ancho">Ingresar</button>
  </form>
</div>
<?php else:
$res = $db->query('SELECT p.id, p.fecha, p.total, p.estado, c.nombre, c.rut, c.email, c.telefono, c.direccion
                   FROM pedidos p JOIN clientes c ON c.id = p.cliente_id ORDER BY p.id DESC');
$pedidos = $res ? $res->fetch_all(MYSQLI_ASSOC) : []; ?>
<div class="cab">
  <div><h1>Pedidos</h1><p class="lead" style="margin:0"><?= count($pedidos) ?> pedido<?= count($pedidos) === 1 ? '' : 's' ?> · total <?= clp(array_sum(array_column($pedidos, 'total'))) ?></p></div>
  <form method="post"><?= csrf_campo() ?><input type="hidden" name="salir" value="1"><button class="btn-sec">Cerrar sesión</button></form>
</div>
<div class="tabla" tabindex="0" role="region" aria-label="Tabla de pedidos (se desplaza horizontalmente)">
<table><thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>RUT</th><th>Correo</th><th>Teléfono</th><th>Dirección</th><th class="t">Total</th><th>Estado</th></tr></thead><tbody>
<?php foreach ($pedidos as $r): ?>
<tr><td class="n"><?= (int)$r['id'] ?></td><td class="f"><?= h(fecha_corta($r['fecha'])) ?></td><td class="c"><?= h($r['nombre']) ?></td><td class="r"><?= h($r['rut']) ?></td><td><?= h($r['email']) ?></td>
<td class="r"><?= h($r['telefono']) ?></td><td class="d"><?= h($r['direccion']) ?></td><td class="t"><?= clp($r['total']) ?></td><td><?= badge_estado($r['estado']) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; include 'footer.php'; ?>
