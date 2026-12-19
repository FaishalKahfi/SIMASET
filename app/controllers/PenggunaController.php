<?php
/**
 * Controller Pengguna (OOP) — SIMASET.
 *
 * Mengoordinasikan alur bisnis CRUD Pengguna antara Request/View,
 * Validator, Csrf, dan Model Pengguna, termasuk penanganan error yang aman.
 */

declare(strict_types=1);

class PenggunaController
{
    private Pengguna $model;

    /**
     * @param Pengguna $model Instance model Pengguna
     */
    public function __construct(Pengguna $model)
    {
        $this->model = $model;
    }

    /**
     * Mengambil seluruh data pengguna untuk ditampilkan di tabel.
     *
     * @return array<int, array<string, mixed>>
     */
    public function index(): array
    {
        return $this->model->getAll();
    }

    /**
     * Mengambil detail pengguna berdasarkan ID mentah dari parameter URL.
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
                'message' => 'Parameter ID pengguna tidak valid.',
            ];
        }

        $record = $this->model->getById($id);
        if ($record === null) {
            return [
                'found'   => false,
                'data'    => null,
                'message' => 'Data pengguna tidak ditemukan.',
            ];
        }

        return [
            'found'   => true,
            'data'    => $record,
            'message' => '',
        ];
    }

    /**
     * Memproses pembuatan pengguna baru (POST) dengan verifikasi CSRF dan validasi penuh.
     *
     * @param array<string, mixed> $postData Data dari $_POST
     * @return array{success: bool, id: int|null, data: array<string, mixed>, errors: array<string, string>, message: string}
     */
    public function handleCreate(array $postData): array
    {
        $validation = Validator::validatePengguna($postData);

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
                'message' => 'Periksa kembali input formulir pengguna yang belum valid.',
            ];
        }

        if ($this->model->emailExists($validation['data']['email'])) {
            $errors          = ['email' => 'Email sudah terdaftar. Gunakan alamat email lain.'];
            return [
                'success' => false,
                'id'      => null,
                'data'    => $validation['data'],
                'errors'  => $errors,
                'message' => 'Email tersebut sudah terdaftar pada pengguna lain.',
            ];
        }

        try {
            $newId = $this->model->create($validation['data']['nama'], $validation['data']['email']);
            return [
                'success' => true,
                'id'      => $newId,
                'data'    => $validation['data'],
                'errors'  => [],
                'message' => 'Data pengguna berhasil ditambahkan.',
            ];
        } catch (PDOException $e) {
            error_log('[SIMASET CREATE PENGGUNA ERROR] ' . $e->getMessage());
            $msg = ((string) $e->getCode() === '23000')
                ? 'Email sudah terdaftar. Gunakan alamat email lain.'
                : 'Terjadi kesalahan saat menyimpan data pengguna.';
            return [
                'success' => false,
                'id'      => null,
                'data'    => $validation['data'],
                'errors'  => ['general' => $msg],
                'message' => $msg,
            ];
        }
    }

    /**
     * Mengambil data pengguna untuk halaman edit (identik dengan pemeriksaan detail).
     *
     * @param mixed $rawId Parameter ID mentah
     * @return array{found: bool, data: array<string, mixed>|null, message: string}
     */
    public function getForEdit(mixed $rawId): array
    {
        return $this->detail($rawId);
    }

    /**
     * Memproses pembaruan data pengguna (POST) dengan verifikasi CSRF dan validasi penuh.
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

        $id         = (int) $existing['data']['id_pengguna'];
        $validation = Validator::validatePengguna($postData);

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
                'message' => 'Periksa kembali input formulir pengguna yang belum valid.',
            ];
        }

        if ($this->model->emailExists($validation['data']['email'], $id)) {
            return [
                'success' => false,
                'found'   => true,
                'data'    => array_merge($existing['data'], $validation['data']),
                'errors'  => ['email' => 'Email sudah digunakan oleh pengguna lain.'],
                'message' => 'Email tersebut sudah terdaftar pada pengguna lain.',
            ];
        }

        try {
            $this->model->update($id, $validation['data']['nama'], $validation['data']['email']);
            return [
                'success' => true,
                'found'   => true,
                'data'    => array_merge($existing['data'], $validation['data']),
                'errors'  => [],
                'message' => 'Data pengguna berhasil diperbarui.',
            ];
        } catch (PDOException $e) {
            error_log('[SIMASET UPDATE PENGGUNA ERROR] ' . $e->getMessage());
            $msg = ((string) $e->getCode() === '23000')
                ? 'Email sudah digunakan oleh pengguna lain.'
                : 'Terjadi kesalahan saat memperbarui data pengguna.';
            return [
                'success' => false,
                'found'   => true,
                'data'    => array_merge($existing['data'], $validation['data']),
                'errors'  => ['general' => $msg],
                'message' => $msg,
            ];
        }
    }

    /**
     * Memproses penghapusan data pengguna dengan verifikasi CSRF dan validasi ID.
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
                'message' => 'Parameter ID pengguna tidak valid.',
            ];
        }

        try {
            $deleted = $this->model->delete($id);
            if (!$deleted) {
                return [
                    'success' => false,
                    'message' => 'Data pengguna tidak ditemukan atau sudah dihapus.',
                ];
            }

            return [
                'success' => true,
                'message' => 'Data pengguna berhasil dihapus.',
            ];
        } catch (PDOException $e) {
            error_log('[SIMASET DELETE PENGGUNA ERROR] ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data pengguna.',
            ];
        }
    }
}
