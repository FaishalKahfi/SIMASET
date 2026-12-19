<?php
/**
 * Controller Produk (OOP) — SIMASET.
 *
 * Mengoordinasikan alur bisnis CRUD Produk antara Request/View,
 * Validator, Csrf, dan Model Produk, termasuk validasi numerik non-negatif.
 */

declare(strict_types=1);

class ProdukController
{
    private Produk $model;

    /**
     * @param Produk $model Instance model Produk
     */
    public function __construct(Produk $model)
    {
        $this->model = $model;
    }

    /**
     * Mengambil seluruh data produk untuk ditampilkan di tabel.
     *
     * @return array<int, array<string, mixed>>
     */
    public function index(): array
    {
        return $this->model->getAll();
    }

    /**
     * Mengambil detail produk berdasarkan ID mentah dari parameter URL.
     *
     * @param mixed $rawId Parameter ID mentah
     * @return array{found: bool, data: array<string, mixed>|null, message: string}
     */
    public function detail(mixed $rawId): array
    {
        $id = Validator::validatePositiveId($rawId);
        if ($id === null) {
            return [
                'found'   => false,
                'data'    => null,
                'message' => 'Parameter ID produk tidak valid.',
            ];
        }

        $record = $this->model->getById($id);
        if ($record === null) {
            return [
                'found'   => false,
                'data'    => null,
                'message' => 'Data produk tidak ditemukan.',
            ];
        }

        return [
            'found'   => true,
            'data'    => $record,
            'message' => '',
        ];
    }

    /**
     * Memproses pembuatan produk baru (POST) dengan verifikasi CSRF dan validasi penuh.
     *
     * @param array<string, mixed> $postData Data dari $_POST
     * @return array{success: bool, id: int|null, data: array<string, mixed>, errors: array<string, string>, message: string}
     */
    public function handleCreate(array $postData): array
    {
        $validation = Validator::validateProduk($postData);

        if (!Csrf::verifyToken(isset($postData['csrf_token']) ? (string) $postData['csrf_token'] : null)) {
            return [
                'success' => false,
                'id'      => null,
                'data'    => $validation['data'],
                'errors'  => ['csrf' => 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.'],
                'message' => 'Token keamanan (CSRF) tidak valid.',
            ];
        }

        if (!$validation['valid']) {
            return [
                'success' => false,
                'id'      => null,
                'data'    => $validation['data'],
                'errors'  => $validation['errors'],
                'message' => 'Periksa kembali input formulir produk yang belum valid.',
            ];
        }

        try {
            $newId = $this->model->create(
                (string) $validation['data']['nama_produk'],
                (int) $validation['data']['harga'],
                (int) $validation['data']['stok']
            );

            return [
                'success' => true,
                'id'      => $newId,
                'data'    => $validation['data'],
                'errors'  => [],
                'message' => 'Data produk berhasil ditambahkan.',
            ];
        } catch (PDOException $e) {
            error_log('[SIMASET CREATE PRODUK ERROR] ' . $e->getMessage());
            return [
                'success' => false,
                'id'      => null,
                'data'    => $validation['data'],
                'errors'  => ['general' => 'Terjadi kesalahan saat menyimpan data produk.'],
                'message' => 'Terjadi kesalahan saat menyimpan data produk.',
            ];
        }
    }

    /**
     * Mengambil data produk untuk halaman edit.
     *
     * @param mixed $rawId Parameter ID mentah
     * @return array{found: bool, data: array<string, mixed>|null, message: string}
     */
    public function getForEdit(mixed $rawId): array
    {
        return $this->detail($rawId);
    }

    /**
     * Memproses pembaruan data produk (POST) dengan verifikasi CSRF dan validasi penuh.
     *
     * @param mixed                $rawId    Parameter ID mentah
     * @param array<string, mixed> $postData Data dari $_POST
     * @return array{success: bool, found: bool, data: array<string, mixed>, errors: array<string, string>, message: string}
     */
    public function handleUpdate(mixed $rawId, array $postData): array
    {
        $existing = $this->detail($rawId);
        if (!$existing['found'] || $existing['data'] === null) {
            return [
                'success' => false,
                'found'   => false,
                'data'    => [],
                'errors'  => [],
                'message' => $existing['message'],
            ];
        }

        $id         = (int) $existing['data']['id_produk'];
        $validation = Validator::validateProduk($postData);

        if (!Csrf::verifyToken(isset($postData['csrf_token']) ? (string) $postData['csrf_token'] : null)) {
            return [
                'success' => false,
                'found'   => true,
                'data'    => array_merge($existing['data'], $validation['data']),
                'errors'  => ['csrf' => 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.'],
                'message' => 'Token keamanan (CSRF) tidak valid.',
            ];
        }

        if (!$validation['valid']) {
            return [
                'success' => false,
                'found'   => true,
                'data'    => array_merge($existing['data'], $validation['data']),
                'errors'  => $validation['errors'],
                'message' => 'Periksa kembali input formulir produk yang belum valid.',
            ];
        }

        try {
            $this->model->update(
                $id,
                (string) $validation['data']['nama_produk'],
                (int) $validation['data']['harga'],
                (int) $validation['data']['stok']
            );

            return [
                'success' => true,
                'found'   => true,
                'data'    => array_merge($existing['data'], $validation['data']),
                'errors'  => [],
                'message' => 'Data produk berhasil diperbarui.',
            ];
        } catch (PDOException $e) {
            error_log('[SIMASET UPDATE PRODUK ERROR] ' . $e->getMessage());
            return [
                'success' => false,
                'found'   => true,
                'data'    => array_merge($existing['data'], $validation['data']),
                'errors'  => ['general' => 'Terjadi kesalahan saat memperbarui data produk.'],
                'message' => 'Terjadi kesalahan saat memperbarui data produk.',
            ];
        }
    }

    /**
     * Memproses penghapusan data produk dengan verifikasi CSRF dan validasi ID.
     *
     * @param mixed       $rawId     Parameter ID mentah
     * @param string|null $csrfToken Token CSRF dari POST
     * @return array{success: bool, message: string}
     */
    public function handleDelete(mixed $rawId, ?string $csrfToken): array
    {
        if (!Csrf::verifyToken($csrfToken)) {
            return [
                'success' => false,
                'message' => 'Permintaan hapus ditolak: token keamanan (CSRF) tidak valid.',
            ];
        }

        $id = Validator::validatePositiveId($rawId);
        if ($id === null) {
            return [
                'success' => false,
                'message' => 'Parameter ID produk tidak valid.',
            ];
        }

        try {
            $deleted = $this->model->delete($id);
            if (!$deleted) {
                return [
                    'success' => false,
                    'message' => 'Data produk tidak ditemukan atau sudah dihapus.',
                ];
            }

            return [
                'success' => true,
                'message' => 'Data produk berhasil dihapus.',
            ];
        } catch (PDOException $e) {
            error_log('[SIMASET DELETE PRODUK ERROR] ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data produk.',
            ];
        }
    }
}
