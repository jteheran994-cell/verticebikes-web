<?php
function mini(string $id, array $p): void {
    $of = $p['a'] > 0;
    $ag = $p['s'] <= 0;
    echo '<article class="prod">';
    if ($ag) { echo '<span class="badge rojo">Agotado</span>'; }
    elseif ($of) { echo '<span class="badge">Oferta</span>'; }
    elseif ($p['s'] < 6) { echo '<span class="badge oro">Últimas ' . (int)$p['s'] . '</span>'; }
    echo '<a class="prod-img" href="pieza.php?id=' . e($id) . '"><img src="/assets/img/' . e($id) . '.jpg" alt="' . e($p['n']) . '" loading="lazy"></a>';
    echo '<div class="prod-cuerpo"><span class="prod-marca">' . e($p['m']) . '</span>';
    echo '<a class="prod-nombre" href="pieza.php?id=' . e($id) . '">' . e($p['n']) . '</a>';
    echo '<div class="prod-precio"><strong>' . precio((float)$p['p']) . '</strong>';
    if ($of) { echo '<small><s>' . precio((float)$p['a']) . '</s> · Ahorras ' . precio((float)$p['a'] - (float)$p['p']) . '</small>'; }
    else { echo '<small>' . bs((float)$p['p']) . '</small>'; }
    echo '</div></div></article>';
}