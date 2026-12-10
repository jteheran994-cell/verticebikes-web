<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/cesta.php';
require __DIR__ . '/inc/catalogo.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/top.php';
require __DIR__ . '/inc/base.php';
cabecera_html('Taller');
menu_html();
?>
<div class="contenedor" style="max-width:840px">
  <div class="migas"><a href="index.php">Inicio</a> › Taller</div>
  <div class="titulo-seccion"><h2>Taller Vértice</h2><span>Mecánicos certificados</span></div>
  <p style="color:var(--gris)">Atendemos con cita para no hacerte esperar. Todos los trabajos incluyen prueba de ruta y garantía de 30 días sobre la mano de obra.</p>
  <table style="width:100%;border-collapse:collapse;font-size:14px;background:#fff;margin:16px 0">
    <tr><th style="text-align:left;padding:10px;border:1px solid var(--linea);background:var(--fondo)">Servicio</th><th style="text-align:left;padding:10px;border:1px solid var(--linea);background:var(--fondo)">Precio</th><th style="text-align:left;padding:10px;border:1px solid var(--linea);background:var(--fondo)">Tiempo</th></tr>
    <tr><td style="padding:10px;border:1px solid var(--linea)">Ajuste de cambios y desviadores</td><td style="padding:10px;border:1px solid var(--linea)">$12</td><td style="padding:10px;border:1px solid var(--linea)">40 min</td></tr>
    <tr><td style="padding:10px;border:1px solid var(--linea)">Centrado de rueda</td><td style="padding:10px;border:1px solid var(--linea)">$15</td><td style="padding:10px;border:1px solid var(--linea)">1 h</td></tr>
    <tr><td style="padding:10px;border:1px solid var(--linea)">Purga y ajuste de frenos de disco</td><td style="padding:10px;border:1px solid var(--linea)">$18</td><td style="padding:10px;border:1px solid var(--linea)">1 h</td></tr>
    <tr><td style="padding:10px;border:1px solid var(--linea)">Armado desde caja</td><td style="padding:10px;border:1px solid var(--linea)">$35</td><td style="padding:10px;border:1px solid var(--linea)">3 h</td></tr>
    <tr><td style="padding:10px;border:1px solid var(--linea)">Mantenimiento completo</td><td style="padding:10px;border:1px solid var(--linea)">$55</td><td style="padding:10px;border:1px solid var(--linea)">1 día</td></tr>
  </table>
  <div class="aviso info">Citas por WhatsApp <b><?php echo WHATS; ?></b> o en el mostrador. <?php echo DIRECC; ?>, lunes a sábado de 8:00 a 17:00.</div>
  <a class="btn btn-naranja" href="https://wa.me/584145558899" target="_blank" rel="noopener">Agendar por WhatsApp</a>
</div>
<?php pie_html(); ?>