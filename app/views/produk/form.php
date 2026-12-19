<?php
/**
 * View Form Tambah / Edit Produk — SIMASET (FR-P.2, FR-P.3, FR-C.3).
 *
 * Dilengkapi Breadcrumb, Focusable Error Summary, penghitung karakter,
 * serta kalkulasi pratinjau nilai persediaan (harga × stok) secara real-time.
 */

$isEdit      = ($mode ?? 'create') === 'edit';
$formAction  = $isEdit ? 'update_produk.php?id=' . e($formData['id_produk'] ?? '') : 'create_produk.php';
$submitLabel = $isEdit ? 'Simpan Perubahan' : 'Simpan Produk';
$namaLen     = mb_strlen((string) ($formData['nama_produk'] ?? ''), 'UTF-8');
?>

<nav aria-label="Breadcrumb" class="simaset-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="produk.php">Manajemen Produk</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk' ?></li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-6">
        <div class="simaset-card">
            <div class="simaset-card-header flex-nowrap">
                <div class="min-w-0">
                    <h2 class="simaset-card-title"><?= $isEdit ? 'Edit Data Produk' : 'Tambah Produk Baru' ?></h2>
                    <span class="small text-secondary d-block">Harga dan stok harus bilangan bulat non-negatif (&ge; 0)</span>
                </div>
                <a href="produk.php" class="btn btn-outline-secondary btn-sm flex-shrink-0">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Daftar
                </a>
            </div>

            <div class="p-4">
                <?php if (!empty($errors)): ?>
                    <div class="error-summary js-error-summary" role="alert" tabindex="-1" aria-labelledby="produk-error-title">
                        <div id="produk-error-title" class="error-summary-title">
                            <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Periksa kembali isian formulir berikut:
                        </div>
                        <ul>
                            <?php foreach ($errors as $field => $errMsg): ?>
                                <li>
                                    <?php if (in_array($field, ['nama_produk', 'harga', 'stok'], true)): ?>
                                        <a href="#<?= e($field) ?>"><?= e($errMsg) ?></a>
                                    <?php else: ?>
                                        <span><?= e($errMsg) ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= $formAction ?>" method="POST" class="js-simaset-form needs-validation">
                    <?= Csrf::inputField() ?>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="nama_produk" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <span class="char-counter font-mono-num" data-counter-for="nama_produk"><?= e($namaLen) ?>/100</span>
                        </div>
                        <input type="text"
                               id="nama_produk"
                               name="nama_produk"
                               maxlength="100"
                               required
                               value="<?= e($formData['nama_produk'] ?? '') ?>"
                               class="form-control js-char-input <?= isset($errors['nama_produk']) ? 'is-invalid' : '' ?>"
                               placeholder="Contoh: Macbook Pro 1 Tb">
                        <?php if (isset($errors['nama_produk'])): ?>
                            <div class="invalid-feedback"><?= e($errors['nama_produk']) ?></div>
                        <?php else: ?>
                            <div class="invalid-feedback">Nama produk wajib diisi.</div>
                            <div class="form-text">Tuliskan nama produk beserta tipe atau spesifikasi singkat.</div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-7">
                            <label for="harga" class="form-label">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                            <input type="text"
                                   inputmode="numeric"
                                   id="harga"
                                   name="harga"
                                   required
                                   value="<?= e($formData['harga'] ?? '') ?>"
                                   class="form-control font-mono-num <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                                   placeholder="Contoh: 10000000">
                            <?php if (isset($errors['harga'])): ?>
                                <div class="invalid-feedback"><?= e($errors['harga']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">Harga wajib diisi dengan angka.</div>
                                <div class="form-text">Angka bulat tanpa titik atau koma (&ge; 0).</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 col-sm-5">
                            <label for="stok" class="form-label">Jumlah Stok (Unit) <span class="text-danger">*</span></label>
                            <input type="text"
                                   inputmode="numeric"
                                   id="stok"
                                   name="stok"
                                   required
                                   value="<?= e($formData['stok'] ?? '') ?>"
                                   class="form-control font-mono-num <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                                   placeholder="Contoh: 5">
                            <?php if (isset($errors['stok'])): ?>
                                <div class="invalid-feedback"><?= e($errors['stok']) ?></div>
                            <?php else: ?>
                                <div class="invalid-feedback">Stok wajib diisi dengan angka.</div>
                                <div class="form-text">Bilangan bulat (&ge; 0).</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Pratinjau Nilai Persediaan Progresif -->
                    <div class="live-preview-box mb-4" id="js-produk-preview" aria-live="polite">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small text-secondary fw-medium">Pratinjau Nilai Persediaan</div>
                                <div class="small text-secondary" id="js-preview-formula">Masukkan harga dan stok valid untuk melihat estimasi</div>
                            </div>
                            <div class="font-mono-num fw-bold fs-6 text-primary" id="js-preview-total">Rp 0</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-end gap-2 pt-3 border-top">
                        <a href="index.php" class="btn btn-outline-secondary px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 js-submit-btn" data-loading-text="Menyimpan...">
                            <i class="bi bi-check-lg me-1" aria-hidden="true"></i><?= e($submitLabel) ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
