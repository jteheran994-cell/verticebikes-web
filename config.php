<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
const MARCA = 'Vértice Bikes';
const ESLOGAN = 'Bicicletas, repuestos y taller para quien pedalea en serio';
const RIF = 'V-19045673-4';
const TELF = '+58 412 093 7680';
const WHATS = '+58 412 093 7680';
const CORREO = 'ventas@verticebikes.com';
const DIRECC = 'Av. Francisco de Miranda, Torre Delta, PB, Los Palos Grandes, Caracas';
const TASA = 36.50;
const ENVIO = 5.00;
const GRATIS_DESDE = 90.00;

function precio(float $usd): string { return '$' . number_format($usd, 2, '.', ','); }
function bs(float $usd): string { return 'Bs. ' . number_format($usd * TASA, 2, ',', '.'); }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

const CATS = [
    'ruta'        => 'Bicicletas de ruta',
    'mtb'         => 'Montaña y trail',
    'urbana'      => 'Urbanas y paseo',
    'accesorios'  => 'Accesorios',
    'repuestos'   => 'Repuestos y transmisión',
    'indumentaria'=> 'Indumentaria',
];