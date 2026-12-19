<?php
/**
 * Entry Point Tambah Produk — SIMASET (FR-P.2, FR-C.1, FR-C.3).
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app         = bootstrapApp();
$errors      = [];
$formData    = ['nama_produk' => '', 'harga' => '', 'stok' => ''];
$inlineAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result   = $app['produkController']->handleCreate($_POST);
    $formData = $result['data'];

    if ($result['success']) {
        Flash::set('success', 'Berhasil!', $result['message']);
        redirect('index.php');
    }

    $errors      = $result['errors'];
    $inlineAlert = [
        'type'    => 'error',
        'title'   => 'Gagal Menyimpan!',
        'message' => $result['message'],
    ];
}

renderView('produk/form', [
    'pageTitle'    => 'Tambah Produk',
    'pageSubtitle' => 'Tambahkan data produk baru ke tabel produk',
    'activeMenu'   => 'produk',
    'mode'         => 'create',
    'formData'     => $formData,
    'errors'       => $errors,
    'inlineAlert'  => $inlineAlert,
]);
