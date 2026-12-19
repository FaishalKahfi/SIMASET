<?php
/**
 * Entry Point Tambah Pengguna — SIMASET (FR-U.2, FR-C.1, FR-C.3).
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app         = bootstrapApp();
$errors      = [];
$formData    = ['nama' => '', 'email' => ''];
$inlineAlert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result   = $app['penggunaController']->handleCreate($_POST);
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

renderView('pengguna/form', [
    'pageTitle'    => 'Tambah Pengguna',
    'pageSubtitle' => 'Tambahkan data pengguna baru ke tabel pengguna',
    'activeMenu'   => 'pengguna',
    'mode'         => 'create',
    'formData'     => $formData,
    'errors'       => $errors,
    'inlineAlert'  => $inlineAlert,
]);
