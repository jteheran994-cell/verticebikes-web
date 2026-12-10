<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/cesta.php';
require __DIR__ . '/inc/catalogo.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/top.php';
require __DIR__ . '/inc/base.php';
require __DIR__ . '/inc/mini.php';

$id = (string)($_GET['id'] ?? '');
$x = pieza($id);
if (!$x) { http_response_code(404); cabecera_html('No encontrado'); menu_html(); echo '<div class="contenedor"><div class="aviso err">Pieza inexistente. <a href="tienda.php">Volver</a></div></div>'; pie_html(); exit; }
cabecera_html($x['n'], $x['d']);
menu_html();
$ag = $x['s'] <= 0;
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › <a href="tienda.php?c=<?php echo e($x['c']); ?>"><?php echo e(CATS[$x['c']]); ?></a> › <?php echo e($x['n']); ?></div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px;align-items:start">
    <div>
      <div style="border-radius:20px;overflow:hidden;background:#f1eee7"><img src="assets/img/<?php echo e($id); ?>.jpg" alt="<?php echo e($x['n']); ?>" style="width:100%;aspect-ratio:1/1;object-fit:cover"></div>
      <div style="display:flex;gap:8px;margin-top:8px">
        <img src="assets/img/<?php echo e($id); ?>.jpg" alt="" style="width:70px;height:70px;object-fit:cover;border-radius:10px;border:2px solid var(--naranja)">
        <img src="assets/img/<?php echo e($id); ?>.jpg" alt="" style="width:70px;height:70px;object-fit:cover;border-radius:10px;border:1px solid var(--linea);filter:brightness(1.05)">
      </div>
    </div>
    <div>
      <span class="prod-marca"><?php echo e($x['m']); ?></span>
      <h1 style="font-size:25px;margin:6px 0 10px"><?php echo e($x['n']); ?></h1>
      <div style="font-size:12.5px;color:var(--gris);margin-bottom:12px">Código <?php echo strtoupper(e($id)); ?> · <?php echo e(CATS[$x['c']]); ?></div>
      <div style="display:flex;align-items:flex-end;gap:10px">
        <strong style="font-size:28px"><?php echo precio((float)$x['p']); ?></strong>
        <?php if ($x['a'] > 0) { ?><s style="color:var(--gris)"><?php echo precio((float)$x['a']); ?></s><?php } ?>
      </div>
      <div style="color:var(--gris);font-size:12.5px;margin:4px 0 14px"><?php echo bs((float)$x['p']); ?> · IVA incluido</div>
      <?php if ($ag) { ?><div class="aviso err">Agotada. Consulta reposición al <?php echo TELF; ?>.</div><?php } else { ?><div class="aviso ok">Disponible · entrega hoy si compras antes de las 2 pm</div><?php } ?>
      <form method="post" action="cesta.php" style="display:flex;gap:9px;margin-bottom:10px">
        <input type="hidden" name="acc" value="add"><input type="hidden" name="id" value="<?php echo e($id); ?>">
        <input type="number" name="q" value="1" min="1" max="<?php echo max(1,(int)$x['s']); ?>" style="width:74px;padding:11px;text-align:center">
        <button class="btn btn-naranja" style="flex:1" type="submit" <?php echo $ag ? 'disabled' : ''; ?>>Añadir a la cesta</button>
      </form>
      <a class="btn btn-borde btn-bloque" href="cesta.php">Ver cesta</a>
      <ul style="list-style:none;padding:0;margin:16px 0 0;font-size:12.5px;color:var(--gris);display:flex;flex-direction:column;gap:6px">
        <li>Armado y ajuste gratis en nuestro taller</li>
        <li>Envío gratis desde <?php echo precio(GRATIS_DESDE); ?> · delivery <?php echo precio(ENVIO); ?></li>
        <li>Garantía del fabricante y factura fiscal</li>
      </ul>
    </div>
  </div>
  <section class="bloque">
    <div class="titulo-seccion"><h2>Descripción</h2></div>
    <p style="max-width:780px"><?php echo e($x['d']); ?></p>
    <table style="border-collapse:collapse;margin-top:14px;font-size:14px;min-width:400px">
      <?php foreach ($x['e'] as $s) { [$k, $v] = array_pad(explode(':', $s, 2), 2, ''); ?>
      <tr><th style="text-align:left;padding:9px 15px;background:#fff;border:1px solid var(--linea);width:190px"><?php echo e(trim($k)); ?></th><td style="padding:9px 15px;border:1px solid var(--linea);background:#fff"><?php echo e(trim($v)); ?></td></tr>
      <?php } ?>
    </table>
  </section>
  <section class="bloque">
    <div class="titulo-seccion"><h2>También te puede servir</h2></div>
    <div class="rejilla productos">
      <?php $i = 0; foreach (PIEZAS as $rid => $rp) { if ($rp['c'] === $x['c'] && $rid !== $id && $i < 4) { mini((string)$rid, $rp); $i++; } } ?>
    </div>
  </section>
</div>
<?php pie_html(); ?>