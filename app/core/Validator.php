<?php
/**
 * Kelas Validator — SIMASET.
 *
 * Menangani sanitasi dan validasi input sisi server (FR-C.3, NFR-I.10)
 * untuk entitas Pengguna, entitas Produk, serta parameter ID dari URL/form.
 */

declare(strict_types=1);

class Validator
{
    /** Batas atas nilai INT bertanda pada MySQL */
    private const MAX_MYSQL_INT = 2147483647;

    /**
     * Membersihkan string dari spasi berlebih di awal/akhir dan karakter kontrol berbahaya.
     * Catatan: Escaping HTML dilakukan saat output (view) menggunakan htmlspecialchars()
     * agar data asli (termasuk pengujian teks literal SQLi) tersimpan akurat di database.
     *
     * @param mixed $value Nilai input mentah
     * @return string
     */
    public static function sanitizeString(mixed $value): string
    {
        if (!is_scalar($value)) {
            return '';
        }

        $clean = trim((string) $value);
        // Hapus null byte dan karakter kontrol ASCII selain spasi standar
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $clean) ?? '';

        return $clean;
    }

    /**
     * Memvalidasi data input form Pengguna (nama & email).
     *
     * @param array<string, mixed> $input Data POST dari formulir pengguna
     * @return array{valid: bool, data: array{nama: string, email: string}, errors: array<string, string>}
     */
    public static function validatePengguna(array $input): array
    {
        $nama   = self::sanitizeString($input['nama'] ?? '');
        $email  = self::sanitizeString($input['email'] ?? '');
        $errors = [];

        if ($nama === '') {
            $errors['nama'] = 'Nama pengguna wajib diisi.';
        } elseif (mb_strlen($nama, 'UTF-8') > 100) {
            $errors['nama'] = 'Nama pengguna maksimal 100 karakter.';
        }

        if ($email === '') {
            $errors['email'] = 'Email pengguna wajib diisi.';
        } elseif (mb_strlen($email, 'UTF-8') > 100) {
            $errors['email'] = 'Email maksimal 100 karakter.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Format email tidak valid (contoh: nama@domain.ac.id).';
        }

        return [
            'valid'  => empty($errors),
            'data'   => [
                'nama'  => $nama,
                'email' => $email,
            ],
            'errors' => $errors,
        ];
    }

    /**
     * Memvalidasi data input form Produk (nama_produk, harga, stok).
     * Memastikan harga dan stok adalah bilangan bulat non-negatif (>= 0).
     *
     * @param array<string, mixed> $input Data POST dari formulir produk
     * @return array{valid: bool, data: array{nama_produk: string, harga: int|string, stok: int|string}, errors: array<string, string>}
     */
    public static function validateProduk(array $input): array
    {
        $namaProduk = self::sanitizeString($input['nama_produk'] ?? '');
        $rawHarga   = self::sanitizeString($input['harga'] ?? '');
        $rawStok    = self::sanitizeString($input['stok'] ?? '');
        $errors     = [];

        $hargaVal = $rawHarga;
        $stokVal  = $rawStok;

        if ($namaProduk === '') {
            $errors['nama_produk'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($namaProduk, 'UTF-8') > 100) {
            $errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
        }

        if ($rawHarga === '') {
            $errors['harga'] = 'Harga produk wajib diisi.';
        } elseif (!preg_match('/^-?\d+$/', $rawHarga)) {
            $errors['harga'] = 'Harga harus berupa angka bulat (tidak boleh teks atau desimal).';
        } else {
            $parsedHarga = filter_var($rawHarga, FILTER_VALIDATE_INT);
            if ($parsedHarga === false || $parsedHarga > self::MAX_MYSQL_INT) {
                $errors['harga'] = 'Nilai harga melebihi batas maksimum yang diizinkan.';
            } elseif ($parsedHarga < 0) {
                $errors['harga'] = 'Harga tidak boleh bernilai negatif.';
            } else {
                $hargaVal = $parsedHarga;
            }
        }

        if ($rawStok === '') {
            $errors['stok'] = 'Stok produk wajib diisi.';
        } elseif (!preg_match('/^-?\d+$/', $rawStok)) {
            $errors['stok'] = 'Stok harus berupa angka bulat (tidak boleh teks atau desimal).';
        } else {
            $parsedStok = filter_var($rawStok, FILTER_VALIDATE_INT);
            if ($parsedStok === false || $parsedStok > self::MAX_MYSQL_INT) {
                $errors['stok'] = 'Nilai stok melebihi batas maksimum yang diizinkan.';
            } elseif ($parsedStok < 0) {
                $errors['stok'] = 'Stok tidak boleh bernilai negatif.';
            } else {
                $stokVal = $parsedStok;
            }
        }

        return [
            'valid'  => empty($errors),
            'data'   => [
                'nama_produk' => $namaProduk,
                'harga'       => $hargaVal,
                'stok'        => $stokVal,
            ],
            'errors' => $errors,
        ];
    }

    /**
     * Memvalidasi parameter ID agar berupa bilangan bulat positif (> 0).
     *
     * @param mixed $id Nilai ID mentah dari query string atau POST
     * @return int|null Integer positif jika valid, null jika tidak valid
     */
    public static function validatePositiveId(mixed $id): ?int
    {
        if (!is_scalar($id)) {
            return null;
        }

        $str = trim((string) $id);
        if (!preg_match('/^[1-9]\d*$/', $str)) {
            return null;
        }

        $parsed = filter_var($str, FILTER_VALIDATE_INT);
        if ($parsed === false || $parsed <= 0 || $parsed > self::MAX_MYSQL_INT) {
            return null;
        }

        return $parsed;
    }
}
