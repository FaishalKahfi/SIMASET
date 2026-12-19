<?php
/**
 * Entry Point Utama (Dashboard) — SIMASET.
 *
 * Menampilkan ringkasan KPI serta seluruh data tabel Pengguna dan Produk
 * dalam tampilan Bootstrap 5 responsif (FR-U.1, FR-P.1, SRS Bab 8.B.1).
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app = bootstrapApp();

$penggunaList = $app['penggunaController']->index();
$produkList   = $app['produkController']->index();

$stats = [
    'total_pengguna' => count($penggunaList),
    'total_produk'   => count($produkList),
    'total_stok'     => $app['produkModel']->getTotalStok(),
    'total_nilai'    => $app['produkModel']->getTotalNilaiAset(),
];

renderView('dashboard/index', [
    'pageTitle'    => 'Dashboard',
    'pageSubtitle' => 'Ringkasan data pengguna dan persediaan produk SIMASET',
    'activeMenu'   => 'dashboard',
    'stats'        => $stats,
    'penggunaList' => $penggunaList,
    'produkList'   => $produkList,
]);
