<?php require_once 'config.php';
if (isset($_POST['agregar'])) { $id = (int)$_POST['agregar']; $_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + 1; header('Location: carrito.php'); exit; }
if (isset($_GET['quitar'])) { unset($_SESSION['carrito'][(int)$_GET['quitar']]); header('Location: carrito.php'); exit; }
include 'header.php'; $total = 0; ?>
<h2>Carrito de compras</h2>
<?php if (!$_SESSION['carrito']): ?><p>El carrito esta vacio.</p><?php else: ?>
<table><tr><th>Producto</th><th>Cantidad</th><th>Subtotal</th><th></th></tr>
<?php foreach ($_SESSION['carrito'] as $id => $cant):
  $st = $db->prepare('SELECT nombre, precio FROM productos WHERE id = ?'); $st->bind_param('i', $id); $st->execute();
  $p = $st->get_result()->fetch_assoc(); if (!$p) continue; $sub = $p['precio'] * $cant; $total += $sub; ?>
  <tr><td><?= h($p['nombre']) ?></td><td><?= $cant ?></td><td><?= clp($sub) ?></td><td><a href="?quitar=<?= $id ?>">Quitar</a></td></tr>
<?php endforeach; ?>
<tr><th colspan="2">Total</th><th><?= clp($total) ?></th><th></th></tr></table>
<p><a class="btn" href="checkout.php">Finalizar compra</a></p>
<?php endif; include 'footer.php'; ?>
