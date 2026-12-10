<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/cesta.php';
require __DIR__ . '/../inc/catalogo.php';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/top.php';
require __DIR__ . '/../inc/base.php';
require __DIR__ . '/../inc/mini.php';
cabecera_html('Ofertas');
menu_html();
?>
<div class="contenedor">
  <div class="migas"><a href="../index.php">Inicio</a> › Ofertas</div>
  <div class="titulo-seccion"><h2>Ofertas vigentes</h2><span>Hasta agotar existencia</span></div>
  <div class="rejilla productos">
    <?php foreach (PIEZAS as $id => $x) { if ($x['a'] > 0) { mini((string)$id, $x); } } ?>
  </div>
</div>
<?php pie_html(); ?>