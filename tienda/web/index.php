<?php include 'header.php';
$q = substr(trim((string)($_GET['q'] ?? '')), 0, 100);
// R-G13-01: consulta parametrizada; la búsqueda nunca se concatena en el SQL.
$st = $db->prepare('SELECT id, nombre, descripcion, precio, stock FROM productos WHERE nombre LIKE ? ORDER BY id');
$like = '%' . $q . '%';
$st->bind_param('s', $like);
$ok = $st->execute();
$res = $ok ? $st->get_result() : false;
if (!$ok) { error_log('tienda: error en busqueda: ' . $st->error); }
?>
<form method="get"><input name="q" maxlength="100" placeholder="Buscar producto..." value="<?= h($q) ?>"></form>
<div class="grid">
<?php if ($res) while ($p = $res->fetch_assoc()): ?>
  <div class="card">
    <h3><?= h($p['nombre']) ?></h3>
    <p><?= h($p['descripcion']) ?></p>
    <p class="precio"><?= clp($p['precio']) ?></p>
    <p>Stock: <?= (int)$p['stock'] ?></p>
    <form method="post" action="carrito.php">
      <?= csrf_campo() ?>
      <input type="hidden" name="agregar" value="<?= (int)$p['id'] ?>">
      <button<?= (int)$p['stock'] < 1 ? ' disabled' : '' ?>>Agregar al carrito</button>
    </form>
  </div>
<?php endwhile; else echo '<p>No fue posible cargar el catalogo. Intente mas tarde.</p>'; ?>
</div>
<?php include 'footer.php'; ?>
