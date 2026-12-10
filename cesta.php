<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/cesta.php';
require __DIR__ . '/inc/catalogo.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/top.php';
require __DIR__ . '/inc/base.php';

$m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acc = (string)($_POST['acc'] ?? '');
    $id = (string)($_POST['id'] ?? '');
    if ($acc === 'add' && pieza($id)) { cesta_add($id, max(1, (int)($_POST['q'] ?? 1))); $m = 'ok'; }
    if ($acc === 'del') { cesta_del($id); $m = 'del'; }
    if ($acc === 'set' && pieza($id)) { cesta_set($id, (int)($_POST['q'] ?? 1)); }
    if ($acc === 'vaciar') { cesta_vaciar(); $m = 'vac'; }
    header('Location: cesta.php?m=' . $m);
    exit;
}
$m = (string)($_GET['m'] ?? '');
cabecera_html('Cesta');
menu_html();
$it = cesta();
$sub = 0.0;
foreach ($it as $id => $q) { $x = pieza((string)$id); if ($x) { $sub += $x['p'] * (int)$q; } }
$env = ($sub > 0 && $sub < GRATIS_DESDE) ? ENVIO : 0.0;
$tot = $sub + $env;
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › Cesta</div>
  <?php if ($m === 'ok') { ?><div class="aviso ok">Añadido a la cesta.</div><?php } ?>
  <?php if ($m === 'del') { ?><div class="aviso info">Artículo retirado.</div><?php } ?>
  <?php if ($m === 'vac') { ?><div class="aviso info">Cesta vaciada.</div><?php } ?>
  <div class="titulo-seccion"><h2>Tu cesta</h2><span><?php echo cesta_cuenta(); ?> artículos</span></div>
  <?php if (!$it) { ?>
    <div class="aviso info">La cesta está vacía. <a href="tienda.php"><b>Ir a la tienda</b></a></div>
  <?php } else { ?>
  <div style="display:grid;grid-template-columns:1fr 310px;gap:22px;align-items:start">
    <div>
      <?php foreach ($it as $id => $q) { $x = pieza((string)$id); if (!$x) continue; ?>
      <div style="display:grid;grid-template-columns:78px 1fr auto;gap:12px;background:#fff;border:1px solid var(--linea);border-radius:14px;padding:10px;margin-bottom:9px;align-items:center">
        <img src="assets/img/<?php echo e($id); ?>.jpg" alt="" style="width:78px;height:78px;object-fit:cover;border-radius:9px">
        <div>
          <a href="pieza.php?id=<?php echo e($id); ?>" style="font-weight:700;font-size:13.5px"><?php echo e($x['n']); ?></a>
          <div style="font-size:12px;color:var(--gris);margin:2px 0 7px"><?php echo e($x['m']); ?> · <?php echo precio((float)$x['p']); ?></div>
          <div style="display:flex;gap:6px">
            <form method="post" style="display:flex;gap:6px">
              <input type="hidden" name="acc" value="set"><input type="hidden" name="id" value="<?php echo e($id); ?>">
              <input type="number" name="q" value="<?php echo (int)$q; ?>" min="1" style="width:60px;padding:6px;text-align:center">
              <button class="btn btn-borde" style="padding:6px 10px;font-size:11.5px" type="submit">Actualizar</button>
            </form>
            <form method="post"><input type="hidden" name="acc" value="del"><input type="hidden" name="id" value="<?php echo e($id); ?>"><button class="btn btn-borde" style="padding:6px 10px;font-size:11.5px" type="submit">Quitar</button></form>
          </div>
        </div>
        <strong><?php echo precio($x['p'] * (int)$q); ?></strong>
      </div>
      <?php } ?>
      <div style="display:flex;gap:8px;margin-top:6px">
        <a class="btn btn-borde" href="tienda.php">Seguir viendo</a>
        <form method="post"><input type="hidden" name="acc" value="vaciar"><button class="btn btn-borde" type="submit">Vaciar</button></form>
      </div>
    </div>
    <aside style="background:#fff;border:1px solid var(--linea);border-radius:14px;padding:16px">
      <h3 style="font-size:15px;margin-bottom:12px">Resumen</h3>
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px"><span>Subtotal</span><b><?php echo precio($sub); ?></b></div>
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px"><span>Envío</span><b><?php echo $env > 0 ? precio($env) : 'Gratis'; ?></b></div>
      <div style="display:flex;justify-content:space-between;font-size:16px;margin:10px 0 14px"><b>Total</b><b><?php echo precio($tot); ?></b></div>
      <a class="btn btn-naranja btn-bloque" href="despacho.php">Continuar</a>
    </aside>
  </div>
  <?php } ?>
</div>
<?php pie_html(); ?>