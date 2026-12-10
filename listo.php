<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/cesta.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/top.php';
require __DIR__ . '/inc/base.php';
$u = $_SESSION['ultimo'] ?? null;
cabecera_html('Pedido confirmado');
menu_html();
?>
<div class="contenedor" style="max-width:760px">
  <div class="migas"><a href="index.php">Inicio</a> › Pedido</div>
  <?php if (!$u) { ?>
    <div class="aviso err">No hay un pedido reciente. <a href="tienda.php">Ir a la tienda</a></div>
  <?php } else { ?>
  <div style="text-align:center;margin:16px 0 20px">
    <div style="width:60px;height:60px;border-radius:50%;margin:0 auto 12px;background:#e8f6ee;border:1px solid #bfe3cd;display:flex;align-items:center;justify-content:center;font-size:25px;color:#1a7a4c">✓</div>
    <h1 style="font-size:27px;margin-bottom:6px">Pedido exitoso</h1>
    <p style="color:var(--gris);margin:0">Pago <?php echo in_array($u['pago'], ['movil','transf'], true) ? 'reportado, en verificación' : 'exitoso'; ?>. Enviamos la confirmación a <b><?php echo e($u['cliente']['mail']); ?></b>.</p>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:11px;margin-bottom:16px">
    <div class="cat" style="background:#fff"><small>Pedido</small><b style="font-size:16px"><?php echo e($u['num']); ?></b></div>
    <div class="cat" style="background:#fff"><small>Guía</small><b style="font-size:16px"><?php echo e($u['guia']); ?></b></div>
  </div>
  <div class="aviso info">Guarda la guía: la pedimos en atención al cliente y en el retiro.</div>
  <table style="width:100%;border-collapse:collapse;font-size:14px;background:#fff;margin:16px 0">
    <?php foreach ($u['lineas'] as $l) { ?>
    <tr><td style="padding:8px;border-bottom:1px solid var(--linea)"><?php echo (int)$l['q']; ?> × <?php echo e($l['n']); ?></td><td style="padding:8px;border-bottom:1px solid var(--linea);text-align:right"><?php echo precio($l['p'] * $l['q']); ?></td></tr>
    <?php } ?>
    <tr><td style="padding:8px">Envío</td><td style="padding:8px;text-align:right"><?php echo $u['env'] > 0 ? precio($u['env']) : 'Gratis'; ?></td></tr>
    <tr><td style="padding:8px;font-weight:800">Total</td><td style="padding:8px;text-align:right;font-weight:800"><?php echo precio($u['tot']); ?></td></tr>
  </table>
  <a class="btn btn-naranja" href="tienda.php">Seguir viendo</a>
  <a class="btn btn-borde" href="paginas/contacto.php">Contactar</a>
  <?php } ?>
</div>
<?php pie_html(); ?>