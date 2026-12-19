<?php
/**
 * Entry Point Daftar Pengguna — SIMASET (FR-U.1).
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app          = bootstrapApp();
$penggunaList = $app['penggunaController']->index();

renderView('pengguna/index', [
    'pageTitle'    => 'Manajemen Pengguna',
    'pageSubtitle' => 'Kelola data pengguna terdaftar pada sistem SIMASET',
    'activeMenu'   => 'pengguna',
    'penggunaList' => $penggunaList,
]);
