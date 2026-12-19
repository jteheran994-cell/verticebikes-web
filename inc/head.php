<?php
function cabecera_html(string $titulo, string $desc = ''): void {
    $d = $desc !== '' ? $desc : 'Vértice Bikes, tienda y taller de ciclismo en Caracas. Ruta, montaña, urbana, repuestos e indumentaria con entrega el mismo día.';
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8">';
    echo '<title>' . e($titulo) . ' · ' . MARCA . '</title>';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="description" content="' . e($d) . '">';
    echo '<meta name="theme-color" content="#f8f6f1">';
    echo '<link rel="icon" type="image/png" href="/assets/img/ico.png">';
    echo '<link rel="stylesheet" href="/assets/css/base.css?v=' . @filemtime(__DIR__ . '/../assets/css/base.css') . '">';
    echo '<base href="/">'; echo '</head><body>';
}
