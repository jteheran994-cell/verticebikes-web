<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/cesta.php';
require __DIR__ . '/../inc/catalogo.php';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/top.php';
require __DIR__ . '/../inc/base.php';

function pagina(string $titulo, string $cuerpo): void {
    cabecera_html($titulo);
    menu_html();
    echo '<div class="contenedor" style="max-width:840px">';
    echo '<div class="migas"><a href="../index.php">Inicio</a> › ' . e($titulo) . '</div>';
    echo '<h1 style="font-size:25px;margin:6px 0 16px">' . e($titulo) . '</h1>';
    echo '<div style="font-size:14.5px;line-height:1.75">' . $cuerpo . '</div>';
    echo '</div>';
    pie_html();
}