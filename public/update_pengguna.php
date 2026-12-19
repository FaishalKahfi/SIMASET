<?php
/**
 * Entry Point Edit Pengguna — SIMASET (FR-U.3, SRS Bab 8.C.1 & 8.E.3).
 *
 * Jika parameter ID tidak valid atau data tidak ditemukan (misal ?id=99999),
 * pengguna dialihkan ke index.php dengan notifikasi SweetAlert2 Error.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app         = bootstrapApp();
$rawId       = $_GET['id'] ?? null;
$errors      = [];
$inlineAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $app['penggunaController']->handleUpdate($rawId, $_POST);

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
    $existing = $app['penggunaController']->getForEdit($rawId);
    if (!$existing['found'] || $existing['data'] === null) {
        Flash::set('error', 'Data Tidak Ditemukan', $existing['message']);
        redirect('index.php');
    }
    $formData = $existing['data'];
}

renderView('pengguna/form', [
    'pageTitle'    => 'Edit Pengguna',
    'pageSubtitle' => 'Perbarui informasi pengguna yang sudah terdaftar',
    'activeMenu'   => 'pengguna',
    'mode'         => 'edit',
    'formData'     => $formData,
    'errors'       => $errors,
    'inlineAlert'  => $inlineAlert,
]);
