<?php
require __DIR__ . '/_marco.php';

$ok = false;
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = trim((string)($_POST['nombre'] ?? ''));
    $c = trim((string)($_POST['correo'] ?? ''));
    $m = trim((string)($_POST['mensaje'] ?? ''));
    if (mb_strlen($n) < 3) { $err = 'Indica tu nombre completo.'; }
    elseif (!filter_var($c, FILTER_VALIDATE_EMAIL)) { $err = 'Revisa el correo, no tiene formato válido.'; }
    elseif (mb_strlen($m) < 12) { $err = 'Cuéntanos un poco más en el mensaje.'; }
    else { $ok = true; }
}
$aviso = '';
if ($ok) { $aviso = '<div class="aviso ok">Mensaje recibido. Te respondemos en un máximo de 4 horas hábiles al correo indicado.</div>'; }
elseif ($err !== '') { $aviso = '<div class="aviso err">' . e($err) . '</div>'; }

pagina('Contacto', $aviso . <<<'HTML'
<div style="display:grid;grid-template-columns:1fr 1fr;gap:28px;align-items:start">
  <div>
    <p>Escríbenos o pásate por la tienda. Para taller y garantías, ten a mano el número de orden.</p>
    <form method="post" style="display:grid;gap:11px;margin-top:16px">
      <input name="nombre" placeholder="Nombre y apellido" required style="padding:11px 13px;border:1px solid #d8d5cc;border-radius:8px;background:#fff">
      <input name="correo" type="email" placeholder="Correo electrónico" required style="padding:11px 13px;border:1px solid #d8d5cc;border-radius:8px;background:#fff">
      <input name="telefono" placeholder="Teléfono (opcional)" style="padding:11px 13px;border:1px solid #d8d5cc;border-radius:8px;background:#fff">
      <select name="asunto" style="padding:11px 13px;border:1px solid #d8d5cc;border-radius:8px;background:#fff">
        <option>Consulta de producto</option>
        <option>Estado de mi pedido</option>
        <option>Taller y citas</option>
        <option>Garantía o devolución</option>
        <option>Otro</option>
      </select>
      <textarea name="mensaje" rows="6" placeholder="Describe tu caso" required style="padding:11px 13px;border:1px solid #d8d5cc;border-radius:8px;background:#fff;resize:vertical"></textarea>
      <button type="submit" style="padding:12px;border:0;border-radius:8px;background:#0e6b4f;color:#fff;font-weight:700;cursor:pointer">Enviar mensaje</button>
      <small style="color:#6b6b6b">O escríbenos directo a <a href="mailto:ventas@verticebikes.com" style="color:#0e6b4f">ventas@verticebikes.com</a></small>
    </form>
  </div>
  <div>
    <h3>Tienda y taller</h3>
    <p>Av. Francisco de Miranda, Torre Delta, PB, Los Palos Grandes, Caracas.<br>Lunes a viernes 8:00 am a 6:00 pm. Sábado 9:00 am a 2:00 pm.</p>
    <h3>Contacto directo</h3>
    <p>WhatsApp y llamadas: +58 412 093 7680<br>Ventas: ventas@verticebikes.com<br>Taller: taller@verticebikes.com<br>Facturación: cobranzas@verticebikes.com</p>
    <p>RIF J-40987654-3. Retiros y entregas hasta las 5:00 pm.</p>
    <div style="border:1px solid #d8d5cc;border-radius:12px;overflow:hidden;margin-top:14px">
      <iframe src="https://www.google.com/maps?q=Torre+Delta+Los+Palos+Grandes+Caracas&output=embed" width="100%" height="250" style="border:0;display:block" loading="lazy"></iframe>
    </div>
  </div>
</div>
HTML);