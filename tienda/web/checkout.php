<?php require_once 'config.php';
$ok = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['carrito']) {
  $st = $db->prepare('INSERT INTO clientes (nombre, rut, email, telefono, direccion) VALUES (?,?,?,?,?)');
  $st->bind_param('sssss', $_POST['nombre'], $_POST['rut'], $_POST['email'], $_POST['telefono'], $_POST['direccion']);
  $st->execute(); $cid = $db->insert_id; $total = 0; $items = [];
  foreach ($_SESSION['carrito'] as $id => $cant) {
    $r = $db->query('SELECT precio FROM productos WHERE id = ' . (int)$id)->fetch_assoc();
    if ($r) { $items[] = [$id, $cant, $r['precio']]; $total += $r['precio'] * $cant; }
  }
  $db->query("INSERT INTO pedidos (cliente_id, total) VALUES ($cid, $total)"); $pid = $db->insert_id;
  foreach ($items as [$id, $cant, $precio]) {
    $db->query("INSERT INTO detalle_pedido (pedido_id, producto_id, cantidad, precio) VALUES ($pid, $id, $cant, $precio)");
    $db->query("UPDATE productos SET stock = stock - $cant WHERE id = $id");
  }
  $_SESSION['carrito'] = []; $ok = $pid;
}
include 'header.php'; ?>
<h2>Finalizar compra</h2>
<?php if ($ok): ?><p>Pedido N&deg; <?= $ok ?> registrado. Gracias por su compra.</p>
<?php elseif (!$_SESSION['carrito']): ?><p>El carrito esta vacio.</p>
<?php else: ?>
<form method="post" class="card">
  Nombre<input name="nombre" required>
  RUT<input name="rut" required>
  Correo<input name="email" type="email" required>
  Telefono<input name="telefono">
  Direccion de despacho<input name="direccion" required>
  <button>Confirmar pedido</button>
</form>
<?php endif; include 'footer.php'; ?>
