<?php require_once 'config.php';

// R-G13-15: validación de entrada (además de la codificación de salida con h()).
function rut_valido($rut) {
  $r = strtoupper(preg_replace('/[^0-9kK]/', '', $rut));
  if (strlen($r) < 8 || strlen($r) > 9) return false;
  $cuerpo = substr($r, 0, -1); $dv = substr($r, -1); $suma = 0; $m = 2;
  for ($i = strlen($cuerpo) - 1; $i >= 0; $i--) { $suma += $cuerpo[$i] * $m; $m = $m == 7 ? 2 : $m + 1; }
  $esp = 11 - ($suma % 11); $esp = $esp == 11 ? '0' : ($esp == 10 ? 'K' : (string)$esp);
  return $dv === $esp;
}
function validar($d) {
  $e = [];
  if (mb_strlen($d['nombre']) < 2 || mb_strlen($d['nombre']) > 100) $e['nombre'] = 'Nombre inválido: escribe entre 2 y 100 caracteres.';
  if (!rut_valido($d['rut'])) $e['rut'] = 'RUT inválido: revisa los números y el dígito verificador.';
  if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || strlen($d['email']) > 100) $e['email'] = 'Correo inválido: usa el formato nombre@dominio.cl.';
  if ($d['telefono'] !== '' && !preg_match('/^\+?[0-9 ]{8,15}$/', $d['telefono'])) $e['telefono'] = 'Teléfono inválido: entre 8 y 15 dígitos, puede empezar con +.';
  if (mb_strlen($d['direccion']) < 5 || mb_strlen($d['direccion']) > 150) $e['direccion'] = 'Dirección inválida: escribe calle, número y comuna.';
  return $e;
}

$ok = null; $okTotal = 0; $errores = []; $general = [];
$d = ['nombre' => '', 'rut' => '', 'email' => '', 'telefono' => '', 'direccion' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['carrito']) {
  if (!csrf_ok()) { registrar('csrf invalido en checkout'); http_response_code(400); exit('Solicitud invalida.'); }
  foreach ($d as $k => $_) { $d[$k] = trim((string)($_POST[$k] ?? '')); }
  $errores = validar($d);
  if (!$errores) {
    // R-G13-17: todo el pedido en una transacción; el stock se descuenta solo si alcanza.
    $db->begin_transaction();
    try {
      $total = 0; $items = [];
      $sel = $db->prepare('SELECT precio, stock FROM productos WHERE id = ? FOR UPDATE');
      foreach ($_SESSION['carrito'] as $id => $cant) {
        $id = (int)$id; $cant = (int)$cant;
        $sel->bind_param('i', $id); $sel->execute(); $r = $sel->get_result()->fetch_assoc();
        if (!$r) continue;
        if ($cant < 1 || $r['stock'] < $cant) throw new RuntimeException('Stock insuficiente para uno de los productos.');
        $items[] = [$id, $cant, (int)$r['precio']]; $total += $r['precio'] * $cant;
      }
      if (!$items) throw new RuntimeException('El carrito esta vacio.');
      $st = $db->prepare('INSERT INTO clientes (nombre, rut, email, telefono, direccion) VALUES (?,?,?,?,?)');
      $st->bind_param('sssss', $d['nombre'], $d['rut'], $d['email'], $d['telefono'], $d['direccion']);
      if (!$st->execute()) throw new Exception($st->error);
      $cid = $db->insert_id;
      $st = $db->prepare('INSERT INTO pedidos (cliente_id, total) VALUES (?, ?)');
      $st->bind_param('ii', $cid, $total);
      if (!$st->execute()) throw new Exception($st->error);
      $pid = $db->insert_id;
      $det = $db->prepare('INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio) VALUES (?,?,?,?)');
      $upd = $db->prepare('UPDATE productos SET stock = stock - ? WHERE id = ? AND stock >= ?');
      foreach ($items as [$id, $cant, $precio]) {
        $det->bind_param('iiii', $pid, $id, $cant, $precio);
        if (!$det->execute()) throw new Exception($det->error);
        $upd->bind_param('iii', $cant, $id, $cant);
        if (!$upd->execute() || $upd->affected_rows !== 1) throw new RuntimeException('Stock insuficiente para uno de los productos.');
      }
      $db->commit();
      $_SESSION['carrito'] = []; $ok = $pid; $okTotal = $total;
    } catch (RuntimeException $e) {
      $db->rollback(); $general[] = $e->getMessage();
    } catch (Throwable $e) {
      $db->rollback(); error_log('tienda: error al registrar pedido: ' . $e->getMessage());
      $general[] = 'No fue posible registrar el pedido. Intenta de nuevo en unos minutos.';
    }
  }
}
include 'header.php';
// Campo del formulario con su etiqueta, ayuda y error asociados (accesibles).
function campo($k, $etq, $d, $errores, $attrs, $ayuda = '') {
  $err = $errores[$k] ?? '';
  $desc = trim(($ayuda ? "ayuda-$k " : '') . ($err ? "err-$k" : ''));
  echo '<div class="campo"><label for="f-' . $k . '">' . $etq . ($ayuda ? '<span class="ayuda" id="ayuda-' . $k . '">' . $ayuda . '</span>' : '') . '</label>';
  echo '<input id="f-' . $k . '" name="' . $k . '" ' . $attrs . ' value="' . h($d[$k]) . '"' . ($err ? ' aria-invalid="true"' : '') . ($desc ? ' aria-describedby="' . $desc . '"' : '') . '>';
  if ($err) echo '<span class="err" id="err-' . $k . '">' . h($err) . '</span>';
  echo '</div>';
}
if ($ok): ?>
  <div class="ok" role="status">
    <div class="check"><svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
    <h1>¡Gracias por tu compra!</h1>
    <p class="sr">Pedido N&deg; <?= (int)$ok ?> registrado</p>
    <p>Tu número de pedido es</p>
    <div class="num">N° <?= (int)$ok ?></div>
    <p>Total del pedido: <strong><?= clp($okTotal) ?></strong>. Te contactaremos al correo indicado para coordinar el despacho.</p>
    <a class="btn" href="index.php">Volver al catálogo</a>
  </div>
<?php elseif (!$_SESSION['carrito']): ?>
  <h1>Finalizar compra</h1>
  <div class="vacio"><h2>Tu carrito está vacío</h2><p>Agrega productos antes de finalizar la compra.</p><a class="btn" href="index.php">Ver productos</a></div>
<?php else: [$items, $total] = carrito_items($db); ?>
  <h1>Finalizar compra</h1>
  <p class="lead">Completa tus datos para el despacho. Los campos con * son obligatorios.</p>
  <?php if ($errores || $general): ?>
    <div class="alerta" role="alert"><strong>Revisa los datos marcados antes de confirmar.</strong>
      <?php if ($general): ?><ul><?php foreach ($general as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul><?php endif; ?>
    </div>
  <?php endif; ?>
  <div class="dos">
    <form method="post" class="panel" novalidate>
      <?= csrf_campo() ?>
      <h2>Datos del cliente</h2>
      <?php campo('nombre', 'Nombre completo *', $d, $errores, 'required maxlength="100" autocomplete="name"'); ?>
      <?php campo('rut', 'RUT *', $d, $errores, 'required maxlength="12" inputmode="text" autocomplete="off" placeholder="12.345.678-5"', 'Con o sin puntos, con guion y dígito verificador'); ?>
      <?php campo('email', 'Correo *', $d, $errores, 'type="email" required maxlength="100" autocomplete="email"'); ?>
      <?php campo('telefono', 'Teléfono', $d, $errores, 'type="tel" maxlength="15" autocomplete="tel" placeholder="+56 9 1234 5678"', 'Opcional'); ?>
      <?php campo('direccion', 'Dirección de despacho *', $d, $errores, 'required maxlength="150" autocomplete="street-address"', 'Calle, número y comuna'); ?>
      <button class="ancho">Confirmar pedido</button>
      <p class="nota">Usamos tus datos solo para gestionar este pedido, según la Ley 21.719 de Protección de Datos Personales.</p>
    </form>
    <aside class="panel resumen" aria-label="Resumen del pedido">
      <h2>Tu pedido</h2>
      <?php foreach ($items as $it): ?>
        <div class="fila"><span><?= (int)$it['cant'] ?> × <?= h($it['nombre']) ?></span><span><?= clp($it['sub']) ?></span></div>
      <?php endforeach; ?>
      <div class="fila total"><span>Total</span><span><?= clp($total) ?></span></div>
      <a class="btn btn-link" href="carrito.php">Modificar carrito</a>
    </aside>
  </div>
<?php endif; include 'footer.php'; ?>
