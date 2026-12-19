<?php
/**
 * Kelas Csrf — SIMASET.
 *
 * Menyediakan perlindungan Cross-Site Request Forgery (CSRF) pada seluruh
 * operasi perubahan data (Create, Update, Delete) menggunakan token acak
 * kriptografis berbasis session.
 */

declare(strict_types=1);

class Csrf
{
    private const SESSION_KEY = 'simaset_csrf_token';

    /**
     * Mengambil token CSRF aktif atau membuat token baru jika belum ada.
     *
     * @return string Token heksadesimal 64 karakter
     */
    public static function generateToken(): string
    {
        if (empty($_SESSION[self::SESSION_KEY]) || !is_string($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Memverifikasi kecocokan token CSRF secara aman dari timing attack.
     *
     * @param string|null $token Token yang dikirim bersama request POST
     * @return bool True jika valid, false jika tidak valid atau kosong
     */
    public static function verifyToken(?string $token): bool
    {
        if (empty($_SESSION[self::SESSION_KEY]) || !is_string($token) || $token === '') {
            return false;
        }

        return hash_equals($_SESSION[self::SESSION_KEY], $token);
    }

    /**
     * Menghasilkan elemen HTML input hidden untuk disisipkan ke dalam form.
     *
     * @return string Elemen HTML <input type="hidden">
     */
    public static function inputField(): string
    {
        $token = htmlspecialchars(self::generateToken(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }
}
