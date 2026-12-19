<?php
/**
 * Bootstrap & Konfigurasi Aplikasi Utama — SIMASET.
 *
 * Menginisialisasi session secara aman, header keamanan HTTP, pemuatan seluruh
 * komponen OOP dan terstruktur, serta menyediakan fungsi bootstrapApp()
 * dengan penanganan error koneksi yang aman bagi pengguna.
 */

declare(strict_types=1);

// shortcut: single-user local Admin mode without auth table per SRS scope, add session-based login if deployed beyond localhost
// Nonaktifkan tampilan error internal ke browser agar kredensial/path tidak bocor
ini_set('display_errors', '0');
error_reporting(E_ALL);

if (PHP_SAPI !== 'cli') {
    // Header keamanan dasar
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // Mulai session dengan cookie flags yang aman
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

define('APP_NAME', 'SIMASET');
define('APP_SUBTITLE', 'Sistem Manajemen Multi-Tabel Sederhana');
define('APP_ROOT', dirname(__DIR__, 2));

// Muat komponen Core (OOP & Terstruktur)
require_once APP_ROOT . '/app/core/Database.php';
require_once APP_ROOT . '/app/core/Validator.php';
require_once APP_ROOT . '/app/core/Csrf.php';
require_once APP_ROOT . '/app/core/Flash.php';
require_once APP_ROOT . '/app/core/helpers.php';

// Muat Models & Controllers (OOP)
require_once APP_ROOT . '/app/models/Pengguna.php';
require_once APP_ROOT . '/app/models/Produk.php';
require_once APP_ROOT . '/app/controllers/PenggunaController.php';
require_once APP_ROOT . '/app/controllers/ProdukController.php';

/**
 * Memuat konfigurasi database terpusat (prioritas database.local.php).
 *
 * @return array<string, mixed>
 */
function loadDatabaseConfig(): array
{
    $localFile   = APP_ROOT . '/app/config/database.local.php';
    $exampleFile = APP_ROOT . '/app/config/database.example.php';

    if (file_exists($localFile)) {
        /** @var array<string, mixed> $cfg */
        $cfg = require $localFile;
        return $cfg;
    }

    /** @var array<string, mixed> $cfg */
    $cfg = require $exampleFile;
    return $cfg;
}

/**
 * Menginisialisasi koneksi database, model, dan controller aplikasi.
 * Jika database tidak dapat dijangkau, menampilkan halaman error ramah pengguna
 * tanpa membocorkan kredensial atau stack trace.
 *
 * @return array{
 *     db: Database,
 *     penggunaModel: Pengguna,
 *     produkModel: Produk,
 *     penggunaController: PenggunaController,
 *     produkController: ProdukController
 * }
 */
function bootstrapApp(): array
{
    try {
        $db                 = Database::getInstance(loadDatabaseConfig());
        $penggunaModel      = new Pengguna($db);
        $produkModel        = new Produk($db);
        $penggunaController = new PenggunaController($penggunaModel);
        $produkController   = new ProdukController($produkModel);

        return [
            'db'                 => $db,
            'penggunaModel'      => $penggunaModel,
            'produkModel'        => $produkModel,
            'penggunaController' => $penggunaController,
            'produkController'   => $produkController,
        ];
    } catch (RuntimeException $e) {
        if (PHP_SAPI === 'cli') {
            throw $e;
        }

        http_response_code(503);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>Gangguan Koneksi — SIMASET</title>'
            . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
            . '</head><body class="bg-light d-flex align-items-center min-vh-100">'
            . '<div class="container"><div class="row justify-content-center"><div class="col-md-6">'
            . '<div class="card border-0 shadow-sm p-4 text-center">'
            . '<h4 class="fw-bold text-danger mb-2">Layanan Database Tidak Tersedia</h4>'
            . '<p class="text-secondary mb-3">' . e($e->getMessage()) . '</p>'
            . '<a href="index.php" class="btn btn-primary btn-sm">Coba Muat Ulang</a>'
            . '</div></div></div></div></body></html>';
        exit;
    }
}
