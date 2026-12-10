<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/cesta.php';
require __DIR__ . '/../inc/catalogo.php';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/top.php';
require __DIR__ . '/../inc/base.php';

$ok = false;
$err = [];
$v = ['nom'=>'','mail'=>'','tel'=>'','asunto'=>'Consulta de producto','msg'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $d) { $v[$k] = trim((string)($_POST[$k] ?? $d)); }
    if ($v['nom'] === '') { $err['nom'] = 1; }
    if (!filter_var($v['mail'], FILTER_VALIDATE_EMAIL)) { $err['mail'] = 1; }
    if (mb_strlen($v['msg']) < 12) { $err['msg'] = 1; }
    if (!$err) { $ok = true; $v = ['nom'=>'','mail'=>'','tel'=>'','asunto'=>'Consulta de producto','msg'=>'']; }
}
cabecera_html('Contacto');
menu_html();
?>
<div class="contenedor" style="max-width:880px">
  <div class="migas"><a href="../index.php">Inicio</a> › Contacto</div>
  <div class="titulo-seccion"><h2>Escríbenos</h2><span>Respuesta en menos de 24 horas hábiles</span></div>
  <?php if ($ok) { ?><div class="aviso ok">Mensaje enviado. Te respondemos al correo indicado.</div><?php } ?>
  <?php if ($err) { ?><div class="aviso err">Revisa los campos marcados.</div><?php } ?>
  <div style="display:grid;grid-template-columns:1fr 290px;gap:22px;align-items:start">
    <form method="post" style="background:#fff;border:1px solid var(--linea);border-radius:14px;padding:18px">
      <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:11px">
        <label>Nombre<input name="nom" value="<?php echo e($v['nom']); ?>" style="width:100%;padding:11px"></label>
        <label>Correo<input name="mail" type="email" value="<?php echo e($v['mail']); ?>" style="width:100%;padding:11px"></label>
      </div>
      <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:11px;margin-top:11px">
        <label>Teléfono<input name="tel" value="<?php echo e($v['tel']); ?>" style="width:100%;padding:11px"></label>
        <label>Asunto<select name="asunto" style="width:100%;padding:11px">
          <?php foreach (['Consulta de producto','Estado de pedido','Taller y citas','Garantía','Devolución','Otro'] as $a) { echo '<option' . ($a === $v['asunto'] ? ' selected' : '') . '>' . e($a) . '</option>'; } ?>
        </select></label>
      </div>
      <label style="display:block;margin-top:11px">Mensaje<textarea name="msg" rows="6" style="width:100%;padding:11px"><?php echo e($v['msg']); ?></textarea></label>
      <button class="btn btn-naranja" type="submit" style="margin-top:13px">Enviar</button>
    </form>
    <aside class="cat" style="background:#fff">
      <b>Tienda y taller</b>
      <small><?php echo DIRECC; ?></small>
      <small>Teléfono <?php echo TELF; ?></small>
      <small>WhatsApp <?php echo WHATS; ?></small>
      <small><?php echo CORREO; ?></small>
      <small>Lunes a sábado 8:00 a 17:00</small>
    </aside>
  </div>
</div>
<?php pie_html(); ?>