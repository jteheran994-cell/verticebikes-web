<?php
function menu_html(): void {
?>
<div class="topbar"><div class="contenedor">
  <div>Taller propio en Los Palos Grandes · <b>Armado y ajuste gratis</b></div>
  <div>WhatsApp <b><?php echo WHATS; ?></b></div>
</div></div>
<header class="cabecera"><div class="contenedor">
  <a class="logo" href="index.php"><i>V</i><?php echo MARCA; ?></a>
  <form class="busca" action="tienda.php" method="get">
    <input type="search" name="q" placeholder="Buscar bicicleta, casco, cadena..." aria-label="Buscar">
    <button type="submit">Buscar</button>
  </form>
  <div class="acciones">
    <a class="icono-btn" href="taller.php">Taller</a>
    <a class="icono-btn" href="cesta.php">Cesta <span class="pill"><?php echo cesta_cuenta(); ?></span></a>
  </div>
</div></header>
<nav class="nav"><div class="contenedor">
  <a href="tienda.php">Ver todo</a>
<?php foreach (CATS as $k => $n) { echo '<a href="tienda.php?c=' . e($k) . '">' . e($n) . '</a>'; } ?>
  <a href="paginas/ofertas.php">Ofertas</a>
  <a href="paginas/contacto.php">Contacto</a>
</div></nav>
<?php
}