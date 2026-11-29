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
  if (mb_strlen($d['nombre']) < 2 || mb_strlen($d['nombre']) > 100) $e[] = 'Nombre invalido.';
  if (!rut_valido($d['rut'])) $e[] = 'RUT invalido.';
  if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || strlen($d['email']) > 100) $e[] = 'Correo invalido.';
  if ($d['telefono'] !== '' && !preg_match('/^\+?[0-9 ]{8,15}$/', $d['telefono'])) $e[] = 'Telefono invalido.';
  if (mb_strlen($d['direccion']) < 5 || mb_strlen($d['direccion']) > 150) $e[] = 'Direccion invalida.';
  return $e;
}

$ok = null; $errores = [];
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
      $_SESSION['carrito'] = []; $ok = $pid;
    } catch (RuntimeException $e) {
      $db->rollback(); $errores[] = $e->getMessage();
    } catch (Throwable $e) {
      $db->rollback(); error_log('tienda: error al registrar pedido: ' . $e->getMessage());
      $errores[] = 'No fue posible registrar el pedido. Intente mas tarde.';
    }
  }
}
include 'header.php'; ?>
<h2>Finalizar compra</h2>
<?php if ($ok): ?><p>Pedido N&deg; <?= (int)$ok ?> registrado. Gracias por su compra.</p>
<?php elseif (!$_SESSION['carrito']): ?><p>El carrito esta vacio.</p>
<?php else: ?>
<?php foreach ($errores as $e): ?><p style="color:#c8102e"><?= h($e) ?></p><?php endforeach; ?>
<form method="post" class="card">
  <?= csrf_campo() ?>
  Nombre<input name="nombre" required maxlength="100" value="<?= h($d['nombre']) ?>">
  RUT<input name="rut" required maxlength="12" placeholder="12.345.678-5" value="<?= h($d['rut']) ?>">
  Correo<input name="email" type="email" required maxlength="100" value="<?= h($d['email']) ?>">
  Telefono<input name="telefono" maxlength="15" value="<?= h($d['telefono']) ?>">
  Direccion de despacho<input name="direccion" required maxlength="150" value="<?= h($d['direccion']) ?>">
  <button>Confirmar pedido</button>
</form>
<?php endif; include 'footer.php'; ?>
