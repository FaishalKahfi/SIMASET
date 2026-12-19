<?php
/**
 * Kelas Flash — SIMASET.
 *
 * Menyimpan pesan notifikasi sementara (flash message) di session agar
 * dapat dirender secara konsisten menggunakan SweetAlert2 (FR-C.1, NFR-I.8)
 * setelah redirect (pola Post-Redirect-Get).
 */

declare(strict_types=1);

class Flash
{
    private const SESSION_KEY = 'simaset_flash';

    /**
     * Menyimpan flash message untuk ditampilkan pada pemuatan halaman berikutnya.
     *
     * @param string $type    Tipe ikon SweetAlert2: 'success' | 'error' | 'warning' | 'info'
     * @param string $title   Judul notifikasi
     * @param string $message Isi pesan notifikasi
     */
    public static function set(string $type, string $title, string $message): void
    {
        $_SESSION[self::SESSION_KEY] = [
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
        ];
    }

    /**
     * Mengambil sekaligus menghapus flash message dari session (sekali tampil).
     *
     * @return array{type: string, title: string, message: string}|null
     */
    public static function get(): ?array
    {
        if (!self::has()) {
            return null;
        }

        $flash = $_SESSION[self::SESSION_KEY];
        unset($_SESSION[self::SESSION_KEY]);

        return $flash;
    }

    /**
     * Memeriksa apakah terdapat flash message yang menunggu ditampilkan.
     *
     * @return bool
     */
    public static function has(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]) && is_array($_SESSION[self::SESSION_KEY]);
    }
}
