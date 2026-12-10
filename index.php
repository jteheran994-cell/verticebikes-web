<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/cesta.php';
require __DIR__ . '/inc/catalogo.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/top.php';
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/mini.php';
cabecera_html('Inicio');
menu_html();
?>
<div class="hero"><div class="contenedor">
  <div>
    <span class="etiqueta">Armado y ajuste gratis</span>
    <h1>Rueda más lejos con la bici bien armada</h1>
    <p>Ruta, montaña y urbana de Trek, Specialized, Giant, Scott y Merida. Taller propio, repuestos en stock y entrega hoy en Caracas.</p>
    <a class="btn btn-naranja" href="tienda.php">Ver catálogo</a>
    <a class="btn btn-borde" href="taller.php" style="margin-left:8px">Agendar taller</a>
  </div>
  <div class="hero-foto"><img src="assets/img/portada.jpg" alt="Ciclista en ruta"></div>
</div></div>

<section class="bloque"><div class="contenedor">
  <div class="titulo-seccion"><h2>Qué buscas</h2><a href="tienda.php">Ver todo</a></div>
  <div class="rejilla cats">
    <?php foreach (CATS as $k => $n) { $c = count(array_filter(PIEZAS, fn($x) => $x['c'] === $k)); ?>
    <a class="cat" href="tienda.php?c=<?php echo e($k); ?>"><b><?php echo e($n); ?></b><small><?php echo $c; ?> modelos</small></a>
    <?php } ?>
  </div>
</div></section>

<section class="bloque" style="background:#fff;border-top:1px solid var(--linea);border-bottom:1px solid var(--linea)"><div class="contenedor">
  <div class="titulo-seccion"><h2>Nuevos ingresos</h2><span>Actualizado esta semana</span></div>
  <div class="rejilla productos">
    <?php $i = 0; foreach (['m2','r2','u1','a1','p1','i2','m4','a4'] as $id) { if ($i < 4) { mini($id, PIEZAS[$id]); $i++; } } ?>
  </div>
</div></section>

<section class="bloque"><div class="contenedor">
  <div class="titulo-seccion"><h2>Ofertas</h2><a href="paginas/ofertas.php">Todas las ofertas</a></div>
  <div class="rejilla productos">
    <?php $i = 0; foreach (PIEZAS as $id => $x) { if ($x['a'] > 0 && $i < 4) { mini((string)$id, $x); $i++; } } ?>
  </div>
</div></section>

<section class="bloque" style="background:var(--tinta);color:#fff"><div class="contenedor" style="display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:center">
  <div>
    <h2 style="font-size:26px;margin-bottom:10px">Taller con cita en línea</h2>
    <p style="color:#a9b3ba;margin:0 0 18px">Ajuste de cambios, centrado de ruedas, purga de frenos y armado desde caja. Mecánicos certificados, entrega en 24 horas.</p>
    <a class="btn btn-naranja" href="taller.php">Ver servicios y precios</a>
  </div>
  <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:12px">
    <div class="cat" style="background:#22282e;border-color:#2e353c;color:#fff"><b>Ajuste de cambios</b><small style="color:#93a0a8">$12</small></div>
    <div class="cat" style="background:#22282e;border-color:#2e353c;color:#fff"><b>Centrado de rueda</b><small style="color:#93a0a8">$15</small></div>
    <div class="cat" style="background:#22282e;border-color:#2f363c;color:#fff"><b>Purga de frenos</b><small style="color:#93a0a8">$18</small></div>
    <div class="cat" style="background:#22282e;border-color:#2f363c;color:#fff"><b>Armado desde caja</b><small style="color:#93a0a8">$35</small></div>
  </div>
</div></section>

<section class="bloque"><div class="contenedor">
  <div class="rejilla" style="grid-template-columns:repeat(3,1fr)">
    <div class="cat"><b>Entrega el mismo día</b><small>Caracas, pedidos antes de las 2 pm</small></div>
    <div class="cat"><b>Garantía de cuadro</b><small>De por vida en marcas seleccionadas</small></div>
    <div class="cat"><b>Factura fiscal</b><small>RIF <?php echo RIF; ?></small></div>
  </div>
</div></section>
<?php pie_html(); ?>