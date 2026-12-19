<?php
/**
 * Entry Point Edit Produk — SIMASET (FR-P.3, SRS Bab 8.C.2).
 *
 * Jika parameter ID tidak valid atau data tidak ditemukan, pengguna dialihkan
 * ke index.php dengan notifikasi SweetAlert2 Error.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app         = bootstrapApp();
$rawId       = $_GET['id'] ?? null;
$errors      = [];
$inlineAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $app['produkController']->handleUpdate($rawId, $_POST);

    if (!$result['found']) {
        Flash::set('error', 'Data Tidak Ditemukan', $result['message']);
        redirect('index.php');
    }

    if ($result['success']) {
        Flash::set('success', 'Berhasil!', $result['message']);
        redirect('index.php');
    }

    $formData    = $result['data'];
    $errors      = $result['errors'];
    $inlineAlert = [
        'type'    => 'error',
        'title'   => 'Gagal Memperbarui!',
        'message' => $result['message'],
    ];
} else {
    $existing = $app['produkController']->getForEdit($rawId);
    if (!$existing['found'] || $existing['data'] === null) {
        Flash::set('error', 'Data Tidak Ditemukan', $existing['message']);
        redirect('index.php');
    }
    $formData = $existing['data'];
}

renderView('produk/form', [
    'pageTitle'    => 'Edit Produk',
    'pageSubtitle' => 'Perbarui informasi produk yang sudah terdaftar',
    'activeMenu'   => 'produk',
    'mode'         => 'edit',
    'formData'     => $formData,
    'errors'       => $errors,
    'inlineAlert'  => $inlineAlert,
]);
