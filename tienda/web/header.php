<?php require_once 'config.php'; require_once 'ui.php';
$n = array_sum($_SESSION['carrito']);
$pagina = basename($_SERVER['SCRIPT_NAME'] ?? '');
$actual = fn($p) => $pagina === $p ? ' aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TecnoNorte · Tienda</title>
<style>
:root{
  --azul:#1f2a44; --azul-2:#2b3a5c; --rojo:#c8102e; --rojo-d:#a00d25;
  --fondo:#f3f4f7; --panel:#fff; --texto:#1b2230; --suave:#5b6573; --borde:#dfe3ea;
  --verde:#16803c; --ambar:#a16207;
  --sans:"Adwaita Sans","Inter","Noto Sans","Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
  --ease:cubic-bezier(0.23,1,0.32,1);
}
*{box-sizing:border-box}
body{margin:0;font-family:var(--sans);background:var(--fondo);color:var(--texto);font-size:15px;line-height:1.5;font-feature-settings:"tnum" 1}
a{color:var(--rojo)}
:focus-visible{outline:2px solid var(--rojo);outline-offset:2px}
.saltar{position:absolute;left:-999px;top:8px;background:#fff;padding:8px 12px;border-radius:6px;z-index:10}
.saltar:focus{left:8px}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}

/* Cabecera */
.top{background:var(--azul);color:#fff}
.top-in{max-width:1080px;margin:0 auto;padding:0 20px;height:60px;display:flex;align-items:center;justify-content:space-between;gap:16px}
.marca{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none;font-weight:800;font-size:18px;letter-spacing:.2px}
.marca svg{width:26px;height:26px}
.marca small{font-weight:500;font-size:12px;color:#aab4c8;letter-spacing:0}
.top nav{display:flex;gap:4px}
.top nav a{color:#dfe6f3;text-decoration:none;padding:10px 12px;border-radius:8px;font-weight:600;font-size:14px;display:flex;align-items:center;gap:8px;min-height:44px}
.top nav a:hover{background:var(--azul-2);color:#fff}
.top nav a[aria-current]{color:#fff;box-shadow:inset 0 -2px 0 var(--rojo)}
.cuenta{min-width:22px;height:22px;padding:0 6px;border-radius:11px;background:var(--rojo);color:#fff;font-size:12px;font-weight:700;display:inline-grid;place-items:center}
.cuenta.cero{background:#3a4a6e;color:#cbd5e6}

main{max-width:1080px;margin:0 auto;padding:28px 20px 56px}
body.ancha main,body.ancha .top-in,body.ancha footer div{max-width:1320px}
h1{font-size:28px;line-height:1.2;letter-spacing:-.02em;margin:0 0 6px}
h2{font-size:19px;margin:0 0 12px}
.lead{color:var(--suave);margin:0 0 22px}

/* Botones */
button,.btn{font:inherit;font-weight:700;font-size:14px;background:var(--rojo);color:#fff;border:0;padding:0 18px;min-height:44px;border-radius:9px;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:background-color .15s var(--ease)}
button:hover,.btn:hover{background:var(--rojo-d)}
button:disabled{background:#c9ced8;color:#5b6573;cursor:not-allowed}
.btn-sec{background:var(--panel);color:var(--texto);box-shadow:inset 0 0 0 1px var(--borde)}
.btn-sec:hover{background:#eef0f4}
.btn-link{background:none;color:var(--suave);font-weight:600;padding:0 10px;text-decoration:underline;text-underline-offset:3px}
.btn-link:hover{background:none;color:var(--rojo)}
.ancho{width:100%}

/* Buscador */
.buscar{display:flex;gap:8px;margin:0 0 8px}
.buscar input{flex:1;min-height:46px;margin:0}
.conteo{color:var(--suave);font-size:13px;margin:0 0 18px}

/* Catálogo */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:18px}
.prod{background:var(--panel);border-radius:14px;box-shadow:0 1px 2px rgba(20,30,50,.06),0 0 0 1px var(--borde);display:flex;flex-direction:column;overflow:hidden}
.prod-img{background:linear-gradient(160deg,#eef1f7,#e2e7f0);color:var(--azul);display:grid;place-items:center;aspect-ratio:16/10}
.ico{width:72px;height:72px}
.solo-movil{display:none}
.prod-cuerpo{padding:16px 18px 18px;display:flex;flex-direction:column;gap:4px;flex:1}
.prod h2{font-size:16px;margin:0;line-height:1.3}
.prod .desc{color:var(--suave);font-size:13.5px;margin:0 0 10px}
.prod-pie{margin-top:auto;display:flex;align-items:flex-end;justify-content:space-between;gap:10px}
.precio{font-size:22px;font-weight:800;letter-spacing:-.01em;color:var(--texto);line-height:1.1}
.stock{font-size:12.5px;font-weight:600;color:var(--suave)}
.stock.poco{color:var(--ambar)}
.stock.agotado{color:var(--rojo)}
.prod form{margin-top:12px}
.vacio{background:var(--panel);border-radius:14px;padding:36px 24px;text-align:center;box-shadow:0 0 0 1px var(--borde)}
.vacio p{color:var(--suave);margin:6px 0 16px}

/* Formularios */
label{display:block;font-weight:600;font-size:14px;margin:0 0 6px}
.ayuda{display:block;font-size:12.5px;color:var(--suave);font-weight:400;margin-top:2px}
input{font:inherit;width:100%;min-height:44px;padding:9px 12px;border:1px solid #c5ccd8;border-radius:9px;background:#fff;color:var(--texto);margin:0}
input:focus-visible{outline:2px solid var(--rojo);outline-offset:0;border-color:var(--rojo)}
input[aria-invalid="true"]{border-color:var(--rojo);background:#fff6f7}
.campo{margin-bottom:16px}
.err{display:block;color:var(--rojo);font-size:13px;font-weight:600;margin-top:5px}
.alerta{background:#fdecee;color:#8a0b20;border-radius:10px;padding:12px 14px;margin:0 0 18px;font-size:14px}
.alerta ul{margin:6px 0 0;padding-left:18px}

/* Carrito y checkout */
.dos{display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start}
.panel{background:var(--panel);border-radius:14px;box-shadow:0 0 0 1px var(--borde);padding:22px}
.lineas{list-style:none;margin:0;padding:0}
.linea{display:grid;grid-template-columns:56px 1fr auto auto;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid var(--borde)}
.linea:first-child{padding-top:0}
.linea:last-child{border-bottom:0;padding-bottom:0}
.mini-img{width:56px;height:56px;border-radius:10px;background:#eef1f7;color:var(--azul);display:grid;place-items:center}
.mini-img .ico{width:34px;height:34px}
.linea .nom{font-weight:700}
.linea .uni{font-size:13px;color:var(--suave)}
.linea .sub{font-weight:700;min-width:90px;text-align:right}
.cant{display:flex;align-items:center;gap:2px;border:1px solid var(--borde);border-radius:10px;padding:2px}
.cant form{margin:0}
.cant button{min-height:38px;min-width:38px;padding:0;background:none;color:var(--texto);font-size:18px;border-radius:8px}
.cant button:hover{background:#eef0f4}
.cant button:disabled{background:none;color:#b8bec9}
.cant output{min-width:26px;text-align:center;font-weight:700}
.quitar{display:block;margin-top:4px}
.quitar button{min-height:32px;padding:0;background:none;color:var(--suave);font-size:12.5px;font-weight:600;text-decoration:underline;text-underline-offset:3px}
.quitar button:hover{background:none;color:var(--rojo)}
.resumen h2{font-size:16px}
.fila{display:flex;justify-content:space-between;gap:10px;font-size:14px;margin:6px 0;color:var(--suave)}
.fila.total{color:var(--texto);font-size:18px;font-weight:800;border-top:1px solid var(--borde);padding-top:12px;margin-top:12px}
.resumen .btn{margin-top:16px}
.resumen .btn-link{margin-top:6px;width:100%}
.nota{font-size:12.5px;color:var(--suave);margin:14px 0 0;display:flex;gap:6px;align-items:flex-start}

/* Confirmación */
.ok{text-align:center;max-width:520px;margin:20px auto 0}
.ok .check{width:64px;height:64px;border-radius:50%;background:#e4f3e9;color:var(--verde);display:grid;place-items:center;margin:0 auto 14px}
.ok .num{font-size:44px;font-weight:800;letter-spacing:-.02em;margin:4px 0}
.ok p{color:var(--suave)}

/* Admin */
.cab{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:18px}
.tabla{background:var(--panel);border-radius:14px;box-shadow:0 0 0 1px var(--borde);overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:14px;min-width:1000px}
th,td{padding:12px 14px;text-align:left;border-bottom:1px solid var(--borde);vertical-align:top}
th{font-size:12px;text-transform:uppercase;letter-spacing:.04em;color:var(--suave);background:#f8f9fb}
tr:last-child td{border-bottom:0}
td.n{font-weight:700;white-space:nowrap}
td.f,td.r,td.t,td:last-child{white-space:nowrap}
td.d{min-width:200px}
td.c{white-space:nowrap}
td.t{font-weight:700;text-align:right}
th.t{text-align:right}
.estado{display:inline-block;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700}
.est-pend{background:#fdf3dc;color:#7a4b00}
.est-pag{background:#e3edfb;color:#1d4a8a}
.est-desp{background:#e4f3e9;color:#11622f}
.est-otro{background:#eceef2;color:#3c4452}
.login{max-width:400px;margin:24px auto 0}

footer{border-top:1px solid var(--borde);color:var(--suave);font-size:13px}
footer div{max-width:1080px;margin:0 auto;padding:18px 20px;display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap}

@media (max-width:820px){
  .dos{grid-template-columns:1fr}
  .marca small{display:none}
}
@media (max-width:520px){
  main{padding:20px 14px 44px}
  h1{font-size:24px}
  .top-in{padding:0 12px}
  .top nav a{padding:10px 8px}
  .grid{grid-template-columns:1fr 1fr;gap:12px}
  .prod-cuerpo{padding:12px}
  .ico{width:52px;height:52px}
  .precio{font-size:18px}
  .prod-pie{flex-direction:column;align-items:flex-start;gap:2px}
  .solo-pc{display:none}
  .linea{grid-template-columns:48px 1fr auto;grid-template-areas:"img nom nom" "img cant sub"}
  .linea .mini-img{grid-area:img;width:48px;height:48px;align-self:start}
  .linea>div:nth-child(2){grid-area:nom}
  .linea .cant{grid-area:cant;justify-self:start}
  .linea .sub{grid-area:sub}
}
@media (prefers-reduced-motion:reduce){*{transition:none!important}}
</style></head><body<?= $pagina === 'admin.php' ? ' class="ancha"' : '' ?>>
<a class="saltar" href="#contenido">Saltar al contenido</a>
<header class="top"><div class="top-in">
  <a class="marca" href="index.php" aria-label="TecnoNorte, ir al catálogo">
    <svg viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="8" fill="#c8102e"/><path d="M8 10h16M16 10v13" stroke="#fff" stroke-width="3.2" stroke-linecap="round"/><circle cx="24" cy="23" r="2.4" fill="#fff"/></svg>
    <span>TecnoNorte <small>Redes y tecnología</small></span>
  </a>
  <nav aria-label="Principal">
    <a href="index.php"<?= $actual('index.php') ?>>Productos</a>
    <a href="carrito.php"<?= $actual('carrito.php') ?>>Carrito <span class="cuenta<?= $n ? '' : ' cero' ?>"><?= (int)$n ?></span><span class="sr"> productos</span></a>
  </nav>
</div></header>
<main id="contenido">
