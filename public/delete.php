<?php
/**
 * Entry Point Hapus Data Terpusat — SIMASET (FR-U.4, FR-P.4, SRS Bab 8.D & 8.E.2).
 *
 * Melindungi akses langsung via GET atau tanpa parameter `table` / `id` / CSRF valid.
 * Seluruh kesalahan dialihkan ke index.php dengan notifikasi SweetAlert2 Error.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

$app = bootstrapApp();

// Hanya izinkan metode POST agar operasi hapus terlindungi dari akses langsung & CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Flash::set('error', 'Akses Tidak Valid', 'Permintaan hapus harus dikirim melalui tombol Hapus dengan parameter yang valid.');
    redirect('index.php');
}

$table     = isset($_POST['table']) ? trim((string) $_POST['table']) : '';
$rawId     = $_POST['id'] ?? null;
$csrfToken = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : null;

// Whitelist tujuan redirect untuk mencegah Open Redirect
$allowedReturns = ['index.php', 'pengguna.php', 'produk.php'];
$returnTo       = isset($_POST['return_to']) && in_array($_POST['return_to'], $allowedReturns, true)
    ? (string) $_POST['return_to']
    : 'index.php';

if ($table === '' || $rawId === null || $rawId === '') {
    Flash::set('error', 'Parameter Tidak Lengkap', 'Parameter tabel atau ID untuk penghapusan tidak ditemukan.');
    redirect('index.php');
}

if ($table === 'pengguna') {
    $result = $app['penggunaController']->handleDelete($rawId, $csrfToken);
} elseif ($table === 'produk') {
    $result = $app['produkController']->handleDelete($rawId, $csrfToken);
} else {
    Flash::set('error', 'Parameter Tidak Valid', 'Tabel target penghapusan tidak dikenali oleh sistem.');
    redirect('index.php');
}

if ($result['success']) {
    Flash::set('success', 'Berhasil Dihapus!', $result['message']);
} else {
    Flash::set('error', 'Gagal Menghapus', $result['message']);
}

redirect($returnTo);
