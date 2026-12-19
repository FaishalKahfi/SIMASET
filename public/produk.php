<?php
/**
 * Entry Point Daftar Produk — SIMASET (FR-P.1).
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app        = bootstrapApp();
$produkList = $app['produkController']->index();

renderView('produk/index', [
    'pageTitle'    => 'Manajemen Produk',
    'pageSubtitle' => 'Kelola daftar produk, harga, dan stok aset pada sistem SIMASET',
    'activeMenu'   => 'produk',
    'produkList'   => $produkList,
]);
