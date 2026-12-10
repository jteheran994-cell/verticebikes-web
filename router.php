<?php
$u = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($u === '/ping') { header('Content-Type: text/plain'); echo 'ok'; exit; }
if ($u !== '/' && is_file(__DIR__ . $u)) { return false; }
require __DIR__ . '/index.php';