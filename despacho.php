<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/cesta.php';
require __DIR__ . '/inc/catalogo.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/top.php';
require __DIR__ . '/inc/base.php';

$it = cesta();
if (!$it) { header('Location: cesta.php'); exit; }

$err = [];
$v = ['nom'=>'','ape'=>'','ced'=>'','tel'=>'','mail'=>'','edo'=>'','ciudad'=>'','dir'=>'','ref'=>'','tipo'=>'envio','pago'=>'movil'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $d) { $v[$k] = trim((string)($_POST[$k] ?? $d)); }
    if ($v['nom'] === '') { $err['nom'] = 1; }
    if ($v['ape'] === '') { $err['ape'] = 1; }
    if (!preg_match('/^[VEJvej]?[0-9]{6,9}$/', preg_replace('/[^0-9VEJvej]/', '', $v['ced']))) { $err['ced'] = 1; }
    if (!preg_match('/^0[0-9]{9,10}$/', preg_replace('/[^0-9]/', '', $v['tel']))) { $err['tel'] = 1; }
    if (!filter_var($v['mail'], FILTER_VALIDATE_EMAIL)) { $err['mail'] = 1; }
    if ($v['tipo'] === 'envio' && mb_strlen($v['dir']) < 10) { $err['dir'] = 1; }
    if (!$err) { $_SESSION['despacho'] = $v; header('Location: pago.php'); exit; }
}
cabecera_html('Despacho');
menu_html();
$sub = 0.0;
foreach ($it as $id => $q) { $x = pieza((string)$id); if ($x) { $sub += $x['p'] * (int)$q; } }
$env = ($v['tipo'] === 'envio' && $sub < GRATIS_DESDE) ? ENVIO : 0.0;
$tot = $sub + $env;
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › <a href="cesta.php">Cesta</a> › Despacho</div>
  <div class="titulo-seccion"><h2>Datos del despacho</h2><span>Paso 1 de 2</span></div>
  <?php if ($err) { ?><div class="aviso err">Faltan datos o están mal escritos.</div><?php } ?>
  <form method="post" style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">
    <div>
      <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:11px">
        <label>Nombre<input name="nom" value="<?php echo e($v['nom']); ?>" style="width:100%;padding:11px"></label>
        <label>Apellido<input name="ape" value="<?php echo e($v['ape']); ?>" style="width:100%;padding:11px"></label>
        <label>Cédula<input name="ced" value="<?php echo e($v['ced']); ?>" placeholder="V-12345678" style="width:100%;padding:11px"></label>
        <label>Teléfono<input name="tel" value="<?php echo e($v['tel']); ?>" placeholder="0412-1234567" style="width:100%;padding:11px"></label>
      </div>
      <label style="display:block;margin-top:11px">Correo<input name="mail" type="email" value="<?php echo e($v['mail']); ?>" style="width:100%;padding:11px"></label>
      <h3 style="font-size:15px;margin:20px 0 8px">Entrega</h3>
      <label style="display:flex;gap:8px;padding:10px;border:1.5px solid var(--linea);border-radius:10px;margin-bottom:7px;background:#fff"><input type="radio" name="tipo" value="envio" <?php echo $v['tipo']==='envio'?'checked':''; ?>> Envío a domicilio · <?php echo precio(ENVIO); ?> (gratis desde <?php echo precio(GRATIS_DESDE); ?>)</label>
      <label style="display:flex;gap:8px;padding:10px;border:1.5px solid var(--linea);border-radius:10px;background:#fff"><input type="radio" name="tipo" value="retiro" <?php echo $v['tipo']==='retiro'?'checked':''; ?>> Retiro en tienda · <?php echo DIRECC; ?></label>
      <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:11px;margin-top:11px">
        <label>Estado<input name="edo" value="<?php echo e($v['edo']); ?>" style="width:100%;padding:11px"></label>
        <label>Ciudad<input name="ciudad" value="<?php echo e($v['ciudad']); ?>" style="width:100%;padding:11px"></label>
      </div>
      <label style="display:block;margin-top:11px">Dirección<input name="dir" value="<?php echo e($v['dir']); ?>" style="width:100%;padding:11px"></label>
      <label style="display:block;margin-top:11px">Referencia<input name="ref" value="<?php echo e($v['ref']); ?>" style="width:100%;padding:11px"></label>
      <h3 style="font-size:15px;margin:20px 0 8px">Pago</h3>
      <?php foreach (['movil'=>'Pago Móvil','transf'=>'Transferencia','zelle'=>'Zelle','tarjeta'=>'Tarjeta','efectivo'=>'Efectivo contra entrega'] as $pk => $pn) { ?>
        <label style="display:flex;gap:8px;padding:9px;border:1.5px solid var(--linea);border-radius:10px;margin-bottom:6px;background:#fff"><input type="radio" name="pago" value="<?php echo $pk; ?>" <?php echo $v['pago']===$pk?'checked':''; ?>> <?php echo $pn; ?></label>
      <?php } ?>
      <button class="btn btn-naranja btn-bloque" type="submit" style="margin-top:14px">Ir al pago</button>
    </div>
    <aside style="background:#fff;border:1px solid var(--linea);border-radius:14px;padding:15px">
      <h3 style="font-size:15px;margin-bottom:10px">Pedido</h3>
      <?php foreach ($it as $id => $q) { $x = pieza((string)$id); if (!$x) continue; ?>
        <div style="display:flex;justify-content:space-between;gap:8px;font-size:12.5px;margin-bottom:6px"><span><?php echo (int)$q; ?> × <?php echo e($x['n']); ?></span><b><?php echo precio($x['p'] * (int)$q); ?></b></div>
      <?php } ?>
      <hr style="border:none;border-top:1px solid var(--linea);margin:10px 0">
      <div style="display:flex;justify-content:space-between;font-size:16px"><b>Total</b><b><?php echo precio($tot); ?></b></div>
    </aside>
  </form>
</div>
<?php pie_html(); ?>