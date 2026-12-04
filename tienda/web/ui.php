<?php
// Funciones de presentación de la tienda (sin acceso a datos sensibles).
// Toda salida de datos sigue pasando por h() definido en config.php.

// Ícono SVG según el tipo de producto. El SVG es fijo: no incluye datos del usuario ni de la BD.
function icono_producto($nombre) {
  $n = mb_strtolower((string)$nombre);
  $trazos = [
    'router'   => '<rect x="8" y="30" width="48" height="16" rx="4"/><path d="M20 30 14 14M44 30l6-16"/><circle cx="18" cy="38" r="2" fill="currentColor"/><circle cx="26" cy="38" r="2" fill="currentColor"/><path d="M38 38h10"/>',
    'switch'   => '<rect x="6" y="22" width="52" height="20" rx="4"/><path d="M14 30h4M22 30h4M30 30h4M38 30h4M46 30h4M14 35h4M22 35h4M30 35h4M38 35h4M46 35h4"/>',
    'cable'    => '<path d="M10 46c10 0 10-28 22-28s12 28 22 28"/><rect x="4" y="42" width="10" height="10" rx="2"/><rect x="50" y="42" width="10" height="10" rx="2"/>',
    'notebook' => '<rect x="14" y="14" width="36" height="26" rx="3"/><path d="M6 46h52l-4 6H10z"/>',
    'mouse'    => '<rect x="20" y="10" width="24" height="44" rx="12"/><path d="M32 10v14M20 24h24"/>',
    'disco'    => '<rect x="10" y="20" width="44" height="24" rx="3"/><path d="M16 28h20M16 34h12"/><circle cx="46" cy="32" r="3" fill="currentColor"/>',
    'camara'   => '<rect x="8" y="20" width="36" height="22" rx="5"/><path d="M44 27l12-6v20l-12-6"/><circle cx="24" cy="31" r="5"/><path d="M26 42v10M18 52h16"/>',
    'ups'      => '<rect x="16" y="8" width="32" height="48" rx="4"/><path d="M34 18l-6 12h8l-6 12"/>',
  ];
  $clave = 'caja';
  foreach (['router','switch','cable','notebook','mouse','disco','camara','ups'] as $k) {
    if (strpos($n, $k) !== false || ($k === 'disco' && strpos($n, 'ssd') !== false)) { $clave = $k; break; }
  }
  $d = $trazos[$clave] ?? '<rect x="12" y="18" width="40" height="32" rx="3"/><path d="M12 28h40M28 18v10"/>';
  return '<svg class="ico" viewBox="0 0 64 64" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">' . $d . '</svg>';
}

// Productos del carrito con precio vigente desde la BD (consulta parametrizada).
function carrito_items($db) {
  $items = []; $total = 0;
  $st = $db->prepare('SELECT nombre, precio, stock FROM productos WHERE id = ?');
  foreach ($_SESSION['carrito'] as $id => $cant) {
    $id = (int)$id; $cant = (int)$cant;
    $st->bind_param('i', $id); $st->execute();
    $p = $st->get_result()->fetch_assoc();
    if (!$p) continue;
    $sub = $p['precio'] * $cant; $total += $sub;
    $items[] = ['id' => $id, 'nombre' => $p['nombre'], 'precio' => (int)$p['precio'], 'stock' => (int)$p['stock'], 'cant' => $cant, 'sub' => $sub];
  }
  return [$items, $total];
}

// Estado de un pedido como badge; solo se aceptan valores conocidos para la clase CSS.
function badge_estado($estado) {
  $cls = ['pendiente' => 'est-pend', 'pagado' => 'est-pag', 'despachado' => 'est-desp'][$estado] ?? 'est-otro';
  return '<span class="estado ' . $cls . '">' . h(ucfirst((string)$estado)) . '</span>';
}

function fecha_corta($f) {
  $t = strtotime((string)$f);
  return $t ? date('d-m-Y H:i', $t) : (string)$f;
}
