<?php
function pie_html(): void {
?>
<footer class="pie"><div class="contenedor">
  <div class="pie-sup">
    <div>
      <a class="logo" href="index.php"><i>V</i><?php echo MARCA; ?></a>
      <p><?php echo ESLOGAN; ?>.<br>RIF <?php echo RIF; ?><br><?php echo DIRECC; ?><br><?php echo TELF; ?><br><?php echo CORREO; ?></p>
    </div>
    <div><h4>Tienda</h4><ul>
      <?php foreach (array_slice(CATS, 0, 4) as $k => $n) { echo '<li><a href="tienda.php?c=' . e($k) . '">' . e($n) . '</a></li>'; } ?>
      <li><a href="paginas/ofertas.php">Ofertas</a></li>
    </ul></div>
    <div><h4>Servicio</h4><ul>
      <li><a href="paginas/envios.php">Envíos</a></li>
      <li><a href="paginas/devoluciones.php">Devoluciones</a></li>
      <li><a href="paginas/garantia.php">Garantía</a></li>
      <li><a href="paginas/tallas.php">Guía de tallas</a></li>
      <li><a href="paginas/faq.php">Preguntas frecuentes</a></li>
    </ul></div>
    <div><h4>Empresa</h4><ul>
      <li><a href="paginas/nosotros.php">Quiénes somos</a></li>
      <li><a href="paginas/terminos.php">Términos</a></li>
      <li><a href="paginas/privacidad.php">Privacidad</a></li>
      <li><a href="paginas/pagos.php">Formas de pago</a></li>
      <li><a href="paginas/contacto.php">Contacto</a></li>
    </ul></div>
  </div>
  <div class="pie-inf">
    <div>© <?php echo date('Y'); ?> <?php echo MARCA; ?>. RIF <?php echo RIF; ?>.</div>
    <div class="redes"><a href="https://www.instagram.com/verticebikes" target="_blank" rel="noopener">Instagram</a><a href="https://www.tiktok.com/@verticebikes" target="_blank" rel="noopener">TikTok</a><a href="https://www.strava.com/clubs/verticebikes" target="_blank" rel="noopener">Strava</a></div>
    <div class="pagos"><span>Pago Móvil</span><span>Transferencia</span><span>Zelle</span><span>Tarjeta</span><span>Cashea</span></div>
  </div>
</div>
<a class="wa" href="https://wa.me/584120937680" target="_blank" rel="noopener">WhatsApp</a>
</footer>
<script src="/assets/js/main.js"></script>
</body></html>
<?php
}