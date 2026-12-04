<?php require_once 'config.php';
$MAX_POR_PRODUCTO = 10;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_ok()) { registrar('csrf invalido en carrito'); http_response_code(400); exit('Solicitud invalida.'); }
  if (isset($_POST['agregar'])) {
    $id = (int)$_POST['agregar'];
    if ($id > 0) { $_SESSION['carrito'][$id] = min($MAX_POR_PRODUCTO, ($_SESSION['carrito'][$id] ?? 0) + 1); }
  } elseif (isset($_POST['restar'])) {
    $id = (int)$_POST['restar'];
    if (isset($_SESSION['carrito'][$id])) {
      $_SESSION['carrito'][$id]--;
      if ($_SESSION['carrito'][$id] < 1) unset($_SESSION['carrito'][$id]);
    }
  } elseif (isset($_POST['quitar'])) {
    unset($_SESSION['carrito'][(int)$_POST['quitar']]);
  }
  header('Location: carrito.php'); exit;
}
include 'header.php';
[$items, $total] = carrito_items($db); ?>
<h1>Carrito de compras</h1>
<?php if (!$items): ?>
  <div class="vacio"><h2>Tu carrito está vacío</h2><p>Agrega productos desde el catálogo para comprarlos.</p><a class="btn" href="index.php">Ver productos</a></div>
<?php else: ?>
  <p class="lead"><?= array_sum(array_column($items, 'cant')) ?> producto<?= array_sum(array_column($items, 'cant')) === 1 ? '' : 's' ?> en tu carrito</p>
  <div class="dos">
    <section class="panel" aria-label="Productos del carrito">
      <ul class="lineas">
      <?php foreach ($items as $it): ?>
        <li class="linea">
          <div class="mini-img"><?= icono_producto($it['nombre']) ?></div>
          <div>
            <div class="nom"><?= h($it['nombre']) ?></div>
            <div class="uni"><?= clp($it['precio']) ?> c/u</div>
            <form method="post" class="quitar"><?= csrf_campo() ?><input type="hidden" name="quitar" value="<?= (int)$it['id'] ?>"><button aria-label="Quitar <?= h($it['nombre']) ?> del carrito">Quitar</button></form>
          </div>
          <div class="cant" role="group" aria-label="Cantidad de <?= h($it['nombre']) ?>">
            <form method="post"><?= csrf_campo() ?><input type="hidden" name="restar" value="<?= (int)$it['id'] ?>"><button aria-label="Quitar una unidad">−</button></form>
            <output aria-live="polite"><?= (int)$it['cant'] ?></output>
            <form method="post"><?= csrf_campo() ?><input type="hidden" name="agregar" value="<?= (int)$it['id'] ?>"><button aria-label="Agregar una unidad"<?= $it['cant'] >= min($MAX_POR_PRODUCTO, $it['stock']) ? ' disabled' : '' ?>>+</button></form>
          </div>
          <div class="sub"><?= clp($it['sub']) ?></div>
        </li>
      <?php endforeach; ?>
      </ul>
    </section>
    <aside class="panel resumen" aria-label="Resumen del pedido">
      <h2>Resumen</h2>
      <div class="fila"><span>Productos</span><span><?= clp($total) ?></span></div>
      <div class="fila"><span>Despacho</span><span>Se coordina al confirmar</span></div>
      <div class="fila total"><span>Total</span><span><?= clp($total) ?></span></div>
      <a class="btn ancho" href="checkout.php">Finalizar compra</a>
      <a class="btn btn-link" href="index.php">Seguir comprando</a>
    </aside>
  </div>
<?php endif; include 'footer.php'; ?>
