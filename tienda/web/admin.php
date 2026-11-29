<?php include 'header.php';
$res = $db->query('SELECT p.id, p.fecha, p.total, p.estado, c.nombre, c.rut, c.email, c.telefono, c.direccion
                   FROM pedidos p JOIN clientes c ON c.id = p.cliente_id ORDER BY p.id DESC'); ?>
<h2>Panel de administracion - Pedidos</h2>
<table><tr><th>N&deg;</th><th>Fecha</th><th>Cliente</th><th>RUT</th><th>Correo</th><th>Telefono</th><th>Direccion</th><th>Total</th><th>Estado</th></tr>
<?php while ($r = $res->fetch_assoc()): ?>
<tr><td><?= $r['id'] ?></td><td><?= h($r['fecha']) ?></td><td><?= h($r['nombre']) ?></td><td><?= h($r['rut']) ?></td><td><?= h($r['email']) ?></td>
<td><?= h($r['telefono']) ?></td><td><?= h($r['direccion']) ?></td><td><?= clp($r['total']) ?></td><td><?= h($r['estado']) ?></td></tr>
<?php endwhile; ?></table>
<?php include 'footer.php'; ?>
