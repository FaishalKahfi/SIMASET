<?php
/**
 * Entry Point Detail Pengguna — SIMASET (FR-U.3).
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app    = bootstrapApp();
$result = $app['penggunaController']->detail($_GET['id'] ?? null);

if (!$result['found'] || $result['data'] === null) {
    Flash::set('error', 'Data Tidak Ditemukan', $result['message']);
    redirect('index.php');
}

renderView('pengguna/detail', [
    'pageTitle'    => 'Detail Pengguna',
    'pageSubtitle' => 'Rincian informasi pengguna terpilih',
    'activeMenu'   => 'pengguna',
    'pengguna'     => $result['data'],
]);
