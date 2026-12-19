<?php
/**
 * Entry Point Detail Produk — SIMASET (FR-P.3).
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app    = bootstrapApp();
$result = $app['produkController']->detail($_GET['id'] ?? null);

if (!$result['found'] || $result['data'] === null) {
    Flash::set('error', 'Data Tidak Ditemukan', $result['message']);
    redirect('index.php');
}

renderView('produk/detail', [
    'pageTitle'    => 'Detail Produk',
    'pageSubtitle' => 'Rincian informasi produk dan nilai persediaan',
    'activeMenu'   => 'produk',
    'produk'       => $result['data'],
]);
