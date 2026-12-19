<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/cesta.php';
require __DIR__ . '/inc/catalogo.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/top.php';
require __DIR__ . '/inc/base.php';

$it = cesta();
$d = $_SESSION['despacho'] ?? null;
if (!$it || !$d) { header('Location: cesta.php'); exit; }

$sub = 0.0;
$lineas = [];
foreach ($it as $id => $q) { $x = pieza((string)$id); if ($x) { $sub += $x['p'] * (int)$q; $lineas[] = ['n' => $x['n'], 'p' => $x['p'], 'q' => (int)$q]; } }
$env = ($d['tipo'] === 'envio' && $sub < GRATIS_DESDE) ? ENVIO : 0.0;
$tot = $sub + $env;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num = 'VB-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    $_SESSION['ultimo'] = ['num' => $num, 'guia' => 'GR-' . strtoupper(substr(md5($num), 0, 8)), 'cliente' => $d, 'lineas' => $lineas, 'env' => $env, 'tot' => $tot, 'pago' => $d['pago'], 'ref' => trim((string)($_POST['ref'] ?? ''))];
    cesta_vaciar();
    unset($_SESSION['despacho']);
    header('Location: listo.php');
    exit;
}
cabecera_html('Pago');
menu_html();
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › <a href="cesta.php">Cesta</a> › Pago</div>
  <div class="titulo-seccion"><h2>Pago</h2><span>Paso 2 de 2</span></div>
  <div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">
    <div>
      <div class="aviso info">Total: <b><?php echo precio($tot); ?></b> (<?php echo bs($tot); ?>)</div>
      <form method="post" style="background:#fff;border:1px solid var(--linea);border-radius:14px;padding:18px">
        <?php if ($d['pago'] === 'movil') { ?>
          <h3 style="font-size:16px;margin-bottom:10px">Datos del Pago Móvil</h3>
          <table style="font-size:14px;border-collapse:collapse;margin-bottom:12px">
            <tr><th style="text-align:left;padding:7px 13px;background:var(--fondo);border:1px solid var(--linea)">Banco</th><td style="padding:7px 13px;border:1px solid var(--linea)">Mercantil · 0105</td></tr>
            <tr><th style="text-align:left;padding:7px 13px;background:var(--fondo);border:1px solid var(--linea)">RIF</th><td style="padding:7px 13px;border:1px solid var(--linea)"><?php echo RIF; ?></td></tr>
            <tr><th style="text-align:left;padding:7px 13px;background:var(--fondo);border:1px solid var(--linea)">Teléfono</th><td style="padding:7px 13px;border:1px solid var(--linea)">0412-0937680</td></tr>
          </table>
          <label style="font-size:13px">Referencia del pago<input name="ref" required style="width:100%;padding:11px;margin-top:5px"></label>
        <?php } elseif ($d['pago'] === 'transf') { ?>
          <h3 style="font-size:16px;margin-bottom:10px">Datos para transferir</h3>
          <table style="font-size:14px;border-collapse:collapse;margin-bottom:12px">
            <tr><th style="text-align:left;padding:7px 13px;background:var(--fondo);border:1px solid var(--linea)">Banco</th><td style="padding:7px 13px;border:1px solid var(--linea)">Banesco · 0134</td></tr>
            <tr><th style="text-align:left;padding:7px 13px;background:var(--fondo);border:1px solid var(--linea)">Cuenta</th><td style="padding:7px 13px;border:1px solid var(--linea)">0134-0077-21-0987654321</td></tr>
            <tr><th style="text-align:left;padding:7px 13px;background:var(--fondo);border:1px solid var(--linea)">RIF</th><td style="padding:7px 13px;border:1px solid var(--linea)"><?php echo RIF; ?></td></tr>
          </table>
          <label style="font-size:13px">Referencia<input name="ref" required style="width:100%;padding:11px;margin-top:5px"></label>
        <?php } elseif ($d['pago'] === 'zelle') { ?>
          <h3 style="font-size:16px;margin-bottom:10px">Zelle</h3>
          <div class="aviso info">Envía <?php echo precio($tot); ?> a <b>pagos@verticebikes.com</b>, titular Vértice Bikes C.A.</div>
          <label style="font-size:13px">Correo del titular<input name="ref" required type="email" style="width:100%;padding:11px;margin-top:5px"></label>
        <?php } elseif ($d['pago'] === 'tarjeta') { ?>
          <h3 style="font-size:16px;margin-bottom:10px">Tarjeta</h3>
          <label style="font-size:13px">Número<input name="ref" required inputmode="numeric" maxlength="19" placeholder="0000 0000 0000 0000" style="width:100%;padding:11px;margin:5px 0 10px"></label>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:9px">
            <label style="font-size:13px">Vence<input placeholder="MM/AA" maxlength="5" style="width:100%;padding:11px;margin-top:5px"></label>
            <label style="font-size:13px">CVV<input placeholder="123" maxlength="4" style="width:100%;padding:11px;margin-top:5px"></label>
          </div>
        <?php } else { ?>
          <h3 style="font-size:16px;margin-bottom:10px">Efectivo</h3>
          <div class="aviso info">Paga al recibir, monto exacto <b><?php echo precio($tot); ?></b>.</div>
          <input type="hidden" name="ref" value="efectivo">
        <?php } ?>
        <button class="btn btn-naranja btn-bloque" type="submit" style="margin-top:14px">Confirmar pedido</button>
        <div style="font-size:11.5px;color:var(--gris);margin-top:9px">Al confirmar aceptas los <a href="paginas/terminos.php">términos</a> y la <a href="paginas/privacidad.php">privacidad</a>.</div>
      </form>
    </div>
    <aside style="background:#fff;border:1px solid var(--linea);border-radius:14px;padding:15px">
      <h3 style="font-size:15px;margin-bottom:9px">Entrega</h3>
      <div style="font-size:13px;line-height:1.5"><?php echo e($d['nom'] . ' ' . $d['ape']); ?><br><?php echo e($d['ced']); ?><br><?php echo e($d['tel']); ?><br><?php echo e($d['mail']); ?></div>
      <hr style="border:none;border-top:1px solid var(--linea);margin:10px 0">
      <div style="font-size:13px"><?php echo $d['tipo'] === 'retiro' ? 'Retiro en tienda' : e($d['dir'] . ', ' . $d['ciudad'] . ', ' . $d['edo']); ?></div>
      <hr style="border:none;border-top:1px solid var(--linea);margin:10px 0">
      <div style="display:flex;justify-content:space-between;font-size:16px"><b>Total</b><b><?php echo precio($tot); ?></b></div>
    </aside>
  </div>
</div>
<?php pie_html(); ?>