<?php
/**
 * Template Konfigurasi Database SIMASET.
 *
 * Salin file ini menjadi `database.local.php` di folder yang sama,
 * lalu sesuaikan kredensial MySQL/MariaDB lokal Anda (misalnya Laragon).
 * File `database.local.php` diabaikan oleh Git (.gitignore) agar kredensial
 * tidak pernah masuk ke repositori publik.
 */

return [
    'host'     => getenv('SIMASET_DB_HOST') ?: 'localhost',
    'port'     => (int) (getenv('SIMASET_DB_PORT') ?: 3306),
    'database' => getenv('SIMASET_DB_NAME') ?: 'simaset',
    'username' => getenv('SIMASET_DB_USER') ?: 'root',
    'password' => getenv('SIMASET_DB_PASS') !== false ? getenv('SIMASET_DB_PASS') : '',
    'charset'  => 'utf8mb4',
];
