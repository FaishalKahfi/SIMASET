<?php
/**
 * Fungsi Pembantu Terstruktur (Procedural Helpers) — SIMASET.
 *
 * Menerapkan pemrograman terstruktur (Unit Kompetensi J.620100.017.02)
 * dengan menyediakan fungsi-fungsi murni yang dapat digunakan ulang di
 * seluruh view dan entry point aplikasi.
 */

declare(strict_types=1);

/**
 * Melakukan sanitasi output HTML untuk mencegah Cross-Site Scripting (XSS).
 *
 * @param string|int|float|null $value Nilai yang akan ditampilkan di HTML
 * @return string String aman untuk dirender ke DOM
 */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Memformat bilangan bulat harga menjadi format mata uang Rupiah Indonesia.
 *
 * @param int $nominal Nilai harga dalam Rupiah
 * @return string Contoh: "Rp 10.000.000"
 */
function formatRupiah(int $nominal): string
{
    return 'Rp ' . number_format($nominal, 0, ',', '.');
}

/**
 * Melakukan pengalihan HTTP (redirect) secara aman dan menghentikan eksekusi skrip.
 *
 * @param string $url Tujuan redirect relatif (contoh: 'index.php')
 * @return never
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Menentukan kelas CSS 'active' pada tautan navigasi sidebar.
 *
 * @param string $currentPage Nama halaman aktif saat ini
 * @param string $targetPage  Nama halaman target menu
 * @return string
 */
function activeNav(string $currentPage, string $targetPage): string
{
    return $currentPage === $targetPage ? 'active' : '';
}

/**
 * Menentukan label dan kelas badge Bootstrap 5 berdasarkan jumlah stok produk.
 *
 * @param int $stok Jumlah stok produk
 * @return array{class: string, label: string, key: string, color: string, percent: int}
 */
function getStokBadge(int $stok): array
{
    if ($stok === 0) {
        return [
            'class'   => 'bg-danger-subtle text-danger',
            'label'   => 'Habis',
            'key'     => 'habis',
            'color'   => '#DC2626',
            'percent' => 0,
        ];
    }
    if ($stok <= 5) {
        return [
            'class'   => 'bg-warning-subtle text-warning-emphasis',
            'label'   => 'Menipis',
            'key'     => 'menipis',
            'color'   => '#D97706',
            'percent' => max(15, min(40, $stok * 8)),
        ];
    }
    return [
        'class'   => 'bg-success-subtle text-success',
        'label'   => 'Tersedia',
        'key'     => 'tersedia',
        'color'   => '#059669',
        'percent' => min(100, (int) round(($stok / 25) * 100)),
    ];
}

/**
 * Menghasilkan maksimal dua huruf inisial dari nama pengguna untuk monogram avatar.
 *
 * @param string $nama Nama lengkap pengguna
 * @return string Contoh: "AP" untuk "Andi Pratama"
 */
function getInitials(string $nama): string
{
    $clean = trim($nama);
    if ($clean === '') {
        return '?';
    }
    $parts = preg_split('/\s+/', $clean) ?: [];
    $first = mb_substr($parts[0] ?? '', 0, 1, 'UTF-8');
    $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1, 'UTF-8') : mb_substr($parts[0] ?? '', 1, 1, 'UTF-8');
    $initials = mb_strtoupper($first . $second, 'UTF-8');

    return $initials !== '' ? $initials : '?';
}

/**
 * Merender file view di dalam layout utama (header + konten + footer).
 *
 * @param string               $viewRelativePath Path relatif di dalam app/views/ (tanpa .php)
 * @param array<string, mixed> $data             Variabel yang dikirim ke view
 * @return void
 */
function renderView(string $viewRelativePath, array $data = []): void
{
    $viewsDir = dirname(__DIR__) . '/views';
    $viewFile = $viewsDir . '/' . $viewRelativePath . '.php';

    if (!file_exists($viewFile)) {
        http_response_code(500);
        echo 'Halaman tampilan tidak ditemukan.';
        exit;
    }

    extract($data, EXTR_SKIP);

    require $viewsDir . '/layouts/header.php';
    require $viewFile;
    require $viewsDir . '/layouts/footer.php';
}
