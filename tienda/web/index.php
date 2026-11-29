<?php include 'header.php';
$q = $_GET['q'] ?? '';
$sql = "SELECT * FROM productos WHERE nombre LIKE '%$q%' ORDER BY id";
$res = $db->query($sql);
?>
<form method="get"><input name="q" placeholder="Buscar producto..." value="<?= h($q) ?>"></form>
<div class="grid">
<?php if ($res) while ($p = $res->fetch_assoc()): ?>
  <div class="card">
    <h3><?= h($p['nombre']) ?></h3>
    <p><?= h($p['descripcion']) ?></p>
    <p class="precio"><?= clp($p['precio']) ?></p>
    <p>Stock: <?= (int)$p['stock'] ?></p>
    <form method="post" action="carrito.php">
      <input type="hidden" name="agregar" value="<?= (int)$p['id'] ?>">
      <button>Agregar al carrito</button>
    </form>
  </div>
<?php endwhile; else echo '<p>Error: ' . h($db->error) . '</p>'; ?>
</div>
<?php include 'footer.php'; ?>
