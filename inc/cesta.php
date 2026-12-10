<?php
declare(strict_types=1);
function cesta_ini(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    if (!isset($_SESSION['cesta']) || !is_array($_SESSION['cesta'])) { $_SESSION['cesta'] = []; }
}
function cesta(): array { cesta_ini(); return $_SESSION['cesta']; }
function cesta_add(string $id, int $q = 1): void { cesta_ini(); $c = &$_SESSION['cesta']; $c[$id] = max(1, (int)($c[$id] ?? 0) + $q); }
function cesta_set(string $id, int $q): void { cesta_ini(); if ($q <= 0) { unset($_SESSION['cesta'][$id]); return; } $_SESSION['cesta'][$id] = $q; }
function cesta_del(string $id): void { cesta_ini(); unset($_SESSION['cesta'][$id]); }
function cesta_vaciar(): void { cesta_ini(); $_SESSION['cesta'] = []; }
function cesta_cuenta(): int { return array_sum(cesta()); }