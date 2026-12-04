<?php include 'header.php';
$q = substr(trim((string)($_GET['q'] ?? '')), 0, 100);
// R-G13-01: consulta parametrizada; la búsqueda nunca se concatena en el SQL.
$st = $db->prepare('SELECT id, nombre, descripcion, precio, stock FROM productos WHERE nombre LIKE ? ORDER BY id');
$like = '%' . $q . '%';
$st->bind_param('s', $like);
$ok = $st->execute();
$res = $ok ? $st->get_result() : false;
if (!$ok) { error_log('tienda: error en busqueda: ' . $st->error); }
$productos = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
?>
<h1>Equipamiento de redes y tecnología</h1>
<p class="lead">Despacho en La Serena y Coquimbo.</p>

<form method="get" class="buscar" role="search">
  <label for="q" class="sr">Buscar producto</label>
  <input id="q" name="q" type="search" maxlength="100" placeholder="Buscar productos, ej.: router" value="<?= h($q) ?>">
  <button>Buscar</button>
</form>

<?php if (!$res): ?>
  <div class="vacio" role="alert"><h2>No pudimos cargar el catálogo</h2><p>Intenta de nuevo en unos minutos.</p></div>
<?php elseif (!$productos): ?>
  <div class="vacio"><h2>Sin resultados para «<?= h($q) ?>»</h2><p>Prueba con otra palabra o revisa todo el catálogo.</p><a class="btn btn-sec" href="index.php">Ver todos los productos</a></div>
<?php else: ?>
  <p class="conteo"><?= count($productos) ?> producto<?= count($productos) === 1 ? '' : 's' ?><?= $q !== '' ? ' para «' . h($q) . '» · <a href="index.php">ver todos</a>' : '' ?></p>
  <div class="grid">
  <?php foreach ($productos as $p): $stock = (int)$p['stock']; ?>
    <article class="prod">
      <div class="prod-img"><?= icono_producto($p['nombre']) ?></div>
      <div class="prod-cuerpo">
        <h2><?= h($p['nombre']) ?></h2>
        <p class="desc"><?= h($p['descripcion']) ?></p>
        <div class="prod-pie">
          <span class="precio"><?= clp($p['precio']) ?></span>
          <?php if ($stock < 1): ?><span class="stock agotado">Agotado</span>
          <?php elseif ($stock <= 10): ?><span class="stock poco">Quedan <?= $stock ?></span>
          <?php else: ?><span class="stock">En stock</span><?php endif; ?>
        </div>
        <form method="post" action="carrito.php">
          <?= csrf_campo() ?>
          <input type="hidden" name="agregar" value="<?= (int)$p['id'] ?>">
          <button class="ancho"<?= $stock < 1 ? ' disabled' : '' ?> aria-label="Agregar <?= h($p['nombre']) ?> al carrito">Agregar<span class="solo-pc"> al carrito</span></button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php include 'footer.php'; ?>
