<?php
/**
 * Model Produk (OOP) — SIMASET.
 *
 * Mengelola seluruh operasi CRUD terhadap tabel `produk` (FR-P.1 s.d. FR-P.5)
 * menggunakan Prepared Statements penuh melalui kelas Database (NFR-I.6 / NFR-S.1).
 */

declare(strict_types=1);

class Produk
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
     * Mengambil seluruh data produk diurutkan dari terbaru (FR-P.1).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        // shortcut: loads all rows without pagination (~1000 rows ceiling), add LIMIT/OFFSET pagination when dataset grows
        $stmt = $this->db->executeQuery(
            'SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk DESC'
        );

        return $stmt->fetchAll();
    }

    /**
     * Mengambil satu data produk berdasarkan Primary Key (FR-P.3).
     *
     * @param int $id ID produk
     * @return array<string, mixed>|null
     */
    public function getById(int $id): ?array
    {
        $stmt = $this->db->executeQuery(
            'SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ? LIMIT 1',
            [$id]
        );
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /**
     * Menambahkan produk baru ke database (FR-P.2).
     *
     * @param string $namaProduk Nama produk
     * @param int    $harga      Harga produk (>= 0)
     * @param int    $stok       Stok produk (>= 0)
     * @return int ID produk yang baru dibuat
     */
    public function create(string $namaProduk, int $harga, int $stok): int
    {
        $this->db->executeQuery(
            'INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)',
            [$namaProduk, $harga, $stok]
        );

        return (int) $this->db->getConnection()->lastInsertId();
    }

    /**
     * Memperbarui data produk berdasarkan ID (FR-P.3).
     *
     * @param int    $id         ID produk
     * @param string $namaProduk Nama produk baru
     * @param int    $harga      Harga baru (>= 0)
     * @param int    $stok       Stok baru (>= 0)
     * @return bool True jika query update berhasil dijalankan
     */
    public function update(int $id, string $namaProduk, int $harga, int $stok): bool
    {
        $this->db->executeQuery(
            'UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?',
            [$namaProduk, $harga, $stok, $id]
        );

        return true;
    }

    /**
     * Menghapus data produk berdasarkan ID (FR-P.4).
     *
     * @param int $id ID produk
     * @return bool True jika terdapat baris yang terhapus
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->executeQuery(
            'DELETE FROM produk WHERE id_produk = ?',
            [$id]
        );

        return $stmt->rowCount() > 0;
    }

    /**
     * Menghitung total jumlah produk untuk ringkasan Dashboard.
     *
     * @return int
     */
    public function count(): int
    {
        $stmt = $this->db->executeQuery('SELECT COUNT(*) FROM produk');
        return (int) $stmt->fetchColumn();
    }

    /**
     * Menghitung akumulasi seluruh unit stok produk untuk ringkasan Dashboard.
     *
     * @return int
     */
    public function getTotalStok(): int
    {
        $stmt = $this->db->executeQuery('SELECT COALESCE(SUM(stok), 0) FROM produk');
        return (int) $stmt->fetchColumn();
    }

    /**
     * Menghitung estimasi total nilai aset (SUM(harga * stok)) untuk ringkasan Dashboard.
     *
     * @return int
     */
    public function getTotalNilaiAset(): int
    {
        $stmt = $this->db->executeQuery('SELECT COALESCE(SUM(CAST(harga AS SIGNED) * CAST(stok AS SIGNED)), 0) FROM produk');
        return (int) $stmt->fetchColumn();
    }
}
