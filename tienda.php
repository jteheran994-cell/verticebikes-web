<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/cesta.php';
require __DIR__ . '/inc/catalogo.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/top.php';
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/mini.php';

$c = (string)($_GET['c'] ?? '');
if ($c !== '' && !isset(CATS[$c])) { $c = ''; }
$q = trim((string)($_GET['q'] ?? ''));
$o = (string)($_GET['o'] ?? '');
$pg = max(1, (int)($_GET['pg'] ?? 1));

$lista = $q !== '' ? filtrar($q) : PIEZAS;
if ($c !== '') { $lista = array_filter($lista, fn($x) => $x['c'] === $c); }
if ($o === 'menor') { uasort($lista, fn($a, $b) => $a['p'] <=> $b['p']); }
if ($o === 'mayor') { uasort($lista, fn($a, $b) => $b['p'] <=> $a['p']); }

$total = count($lista);
$por = 12;
$pgs = max(1, (int)ceil($total / $por));
$pg = min($pg, $pgs);
$lista = array_slice($lista, ($pg - 1) * $por, $por, true);

$tit = $c !== '' ? CATS[$c] : ($q !== '' ? 'Búsqueda: ' . $q : 'Catálogo');
cabecera_html($tit);
menu_html();
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › <a href="tienda.php">Tienda</a><?php if ($c !== '') { echo ' › ' . e(CATS[$c]); } ?></div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;padding-bottom:14px;border-bottom:1px solid var(--linea);margin-bottom:18px">
    <a class="btn <?php echo $c === '' ? 'btn-oscuro' : 'btn-borde'; ?>" style="padding:8px 15px;font-size:12.5px" href="tienda.php">Todo</a>
    <?php foreach (CATS as $k => $n) { echo '<a class="btn ' . ($c === $k ? 'btn-oscuro' : 'btn-borde') . '" style="padding:8px 15px;font-size:12.5px" href="tienda.php?c=' . e($k) . '">' . e($n) . '</a>'; } ?>
  </div>
  <div class="titulo-seccion"><h2><?php echo e($tit); ?></h2><span><?php echo $total; ?> resultados · <a href="tienda.php?c=<?php echo e($c); ?>&o=menor">menor precio</a> · <a href="tienda.php?c=<?php echo e($c); ?>&o=mayor">mayor precio</a></span></div>
  <?php if ($total === 0) { ?>
    <div class="aviso info">Sin resultados. Prueba otra palabra o mira el <a href="tienda.php"><b>catálogo completo</b></a>.</div>
  <?php } else { ?>
    <div class="rejilla productos"><?php foreach ($lista as $id => $x) { mini((string)$id, $x); } ?></div>
    <?php if ($pgs > 1) { ?>
    <div style="display:flex;gap:6px;justify-content:center;margin-top:22px">
      <?php for ($i = 1; $i <= $pgs; $i++) { echo '<a class="btn ' . ($i === $pg ? 'btn-oscuro' : 'btn-borde') . '" style="padding:8px 14px" href="tienda.php?c=' . e($c) . '&q=' . e(urlencode($q)) . '&o=' . e($o) . '&pg=' . $i . '">' . $i . '</a>'; } ?>
    </div>
    <?php } ?>
  <?php } ?>
</div>
<?php pie_html(); ?>