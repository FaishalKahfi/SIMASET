<?php
/**
 * Model Pengguna (OOP) — SIMASET.
 *
 * Mengelola seluruh operasi CRUD terhadap tabel `pengguna` (FR-U.1 s.d. FR-U.5)
 * menggunakan Prepared Statements penuh melalui kelas Database (NFR-I.6 / NFR-S.1).
 */

declare(strict_types=1);

class Pengguna
{
    private Database $db;

    /**
     * @param Database $db Instance koneksi Database PDO
     */
    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Mengambil seluruh data pengguna diurutkan dari terbaru (FR-U.1).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        // shortcut: loads all rows without pagination (~1000 rows ceiling), add LIMIT/OFFSET pagination when dataset grows
        $stmt = $this->db->executeQuery(
            'SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna DESC'
        );

        return $stmt->fetchAll();
    }

    /**
     * Mengambil satu data pengguna berdasarkan Primary Key (FR-U.3).
     *
     * @param int $id ID pengguna
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->executeQuery(
            'SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ? LIMIT 1',
            [$id]
        );
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /**
     * Memeriksa apakah alamat email sudah terdaftar di tabel `pengguna`.
     *
     * @param string   $email     Alamat email yang diperiksa
     * @param int|null $excludeId ID pengguna yang dikecualikan (digunakan saat Update)
     * @return bool True jika email sudah digunakan oleh baris lain
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->executeQuery(
                'SELECT COUNT(*) FROM pengguna WHERE LOWER(email) = LOWER(?) AND id_pengguna <> ?',
                [$email, $excludeId]
            );
        } else {
            $stmt = $this->db->executeQuery(
                'SELECT COUNT(*) FROM pengguna WHERE LOWER(email) = LOWER(?)',
                [$email]
            );
        }

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Menambahkan pengguna baru ke database (FR-U.2).
     *
     * @param string $nama  Nama pengguna
     * @param string $email Email unik pengguna
     * @return int ID pengguna yang baru dibuat
     */
    public function create(string $nama, string $email): int
    {
        $this->db->executeQuery(
            'INSERT INTO pengguna (nama, email) VALUES (?, ?)',
            [$nama, $email]
        );

        return (int) $this->db->getConnection()->lastInsertId();
    }

    /**
     * Memperbarui data pengguna berdasarkan ID (FR-U.3).
     *
     * @param int    $id    ID pengguna
     * @param string $nama  Nama baru
     * @param string $email Email baru
     * @return bool True jika query update berhasil dijalankan
     */
    public function update(int $id, string $nama, string $email): bool
    {
        $this->db->executeQuery(
            'UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?',
            [$nama, $email, $id]
        );

        return true;
    }

    /**
     * Menghapus data pengguna berdasarkan ID (FR-U.4).
     *
     * @param int $id ID pengguna
     * @return bool True jika terdapat baris yang terhapus
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->executeQuery(
            'DELETE FROM pengguna WHERE id_pengguna = ?',
            [$id]
        );

        return $stmt->rowCount() > 0;
    }

    /**
     * Menghitung total pengguna untuk ringkasan Dashboard.
     *
     * @return int
     */
    public function count(): int
    {
        $stmt = $this->db->executeQuery('SELECT COUNT(*) FROM pengguna');
        return (int) $stmt->fetchColumn();
    }
}
