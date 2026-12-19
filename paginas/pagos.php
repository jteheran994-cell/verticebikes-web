<?php
require __DIR__ . '/_marco.php';
pagina('Formas de pago', <<<'HTML'
<p>El pedido se despacha cuando el pago queda confirmado.</p>
<h3>Pago Móvil</h3>
<p>Mercantil, 0105. RIF J-40987654-3. Teléfono 0412-0937680. Titular Vértice Bikes, C.A.</p>
<h3>Transferencia</h3>
<p>Banesco, cuenta corriente 0134-0077-21-0987654321, RIF J-40987654-3.</p>
<h3>Zelle</h3>
<p>pagos@verticebikes.com, titular Vértice Bikes C.A.</p>
<h3>Tarjeta</h3>
<p>Visa y Mastercard, nacional e internacional, al confirmar el pedido.</p>
<h3>Efectivo</h3>
<p>Contra entrega con monto exacto, o en el mostrador.</p>
<h3>Financiamiento</h3>
<p>Cashea disponible para compras desde $80, con inicial del 30 %.</p>
HTML);