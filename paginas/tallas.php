<?php
require __DIR__ . '/_marco.php';
pagina('Guía de tallas', <<<'HTML'
<p>La talla correcta evita lesiones y hace la bici manejable. Mide tu estatura y tu entrepierna descalzo, y compara con la tabla.</p>
<table style="width:100%;border-collapse:collapse;font-size:14px;background:#fff;margin:14px 0">
  <tr><th style="text-align:left;padding:9px;border:1px solid var(--linea);background:var(--fondo)">Estatura</th><th style="text-align:left;padding:9px;border:1px solid var(--linea);background:var(--fondo)">Talla de cuadro</th><th style="text-align:left;padding:9px;border:1px solid var(--linea);background:var(--fondo)">Rodado</th></tr>
  <tr><td style="padding:9px;border:1px solid var(--linea)">1,50 - 1,60 m</td><td style="padding:9px;border:1px solid var(--linea)">XS (48-50)</td><td style="padding:9px;border:1px solid var(--linea)">27,5"</td></tr>
  <tr><td style="padding:9px;border:1px solid var(--linea)">1,60 - 1,70 m</td><td style="padding:9px;border:1px solid var(--linea)">S (51-53)</td><td style="padding:9px;border:1px solid var(--linea)">27,5" o 29"</td></tr>
  <tr><td style="padding:9px;border:1px solid var(--linea)">1,70 - 1,80 m</td><td style="padding:9px;border:1px solid var(--linea)">M (54-56)</td><td style="padding:9px;border:1px solid var(--linea)">29"</td></tr>
  <tr><td style="padding:9px;border:1px solid var(--linea)">1,80 - 1,88 m</td><td style="padding:9px;border:1px solid var(--linea)">L (57-59)</td><td style="padding:9px;border:1px solid var(--linea)">29"</td></tr>
  <tr><td style="padding:9px;border:1px solid var(--linea)">Más de 1,88 m</td><td style="padding:9px;border:1px solid var(--linea)">XL (60-62)</td><td style="padding:9px;border:1px solid var(--linea)">29"</td></tr>
</table>
<h3>Indumentaria</h3>
<p>Jersey y culote se eligen por contorno de pecho y cadera. Si dudas, toma la talla mayor: el corte es ajustado.</p>
<h3>Si quedas entre dos tallas</h3>
<p>Escríbenos por WhatsApp al <?php echo WHATS; ?> con tu estatura y entrepierna y te orientamos. También puedes venir a la tienda y probar sobre rodillo.</p>
HTML);