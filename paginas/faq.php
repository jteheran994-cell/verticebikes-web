<?php
require __DIR__ . '/_marco.php';
pagina('Preguntas frecuentes', <<<'HTML'
<h3>¿Las bicicletas vienen armadas?</h3>
<p>Sí. Cada bici se arma en el taller, se centra y se prueba en ruta antes de entregarse.</p>
<h3>¿Hacen envíos al interior?</h3>
<p>Sí, por agencia de carga con flete por cobrar. La guía se envía por correo.</p>
<h3>¿Puedo pagar con Zelle?</h3>
<p>Sí, y también con pago móvil, transferencia, tarjeta o efectivo contra entrega.</p>
<h3>¿Emiten factura fiscal?</h3>
<p>Sí, con RIF J-40987654-3. Para crédito a empresas se pide ficha de cliente.</p>
<h3>¿Ajustan una bici comprada en otro lado?</h3>
<p>Sí, el taller atiende cualquier marca con cita previa.</p>
<h3>¿Tienen garantía las bicis usadas?</h3>
<p>Las de nuestro catálogo de ocasión tienen 30 días de garantía en cuadro, por escrito.</p>
<h3>¿Puedo devolver una bici rodada?</h3>
<p>Sí, dentro de 7 días y con menos de 5 km, sin señales de uso.</p>
<h3>¿Cómo agendo el taller?</h3>
<p>Por WhatsApp al <?php echo WHATS; ?> o en el mostrador. Hay cupos de lunes a sábado.</p>
HTML);