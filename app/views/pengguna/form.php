<?php
/**
 * View Form Tambah / Edit Pengguna — SIMASET (FR-U.2, FR-U.3, FR-C.3).
 *
 * Dilengkapi Breadcrumb, Focusable Error Summary (aksesibilitas WCAG),
 * penghitung karakter progresif, dan loading state saat penyimpanan.
 */

$isEdit      = ($mode ?? 'create') === 'edit';
$formAction  = $isEdit ? 'update_pengguna.php?id=' . e($formData['id_pengguna'] ?? '') : 'create_pengguna.php';
$submitLabel = $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna';
$namaLen     = mb_strlen((string) ($formData['nama'] ?? ''), 'UTF-8');
?>

<nav aria-label="Breadcrumb" class="simaset-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="pengguna.php">Manajemen Pengguna</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' ?></li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-6">
        <div class="simaset-card">
            <div class="simaset-card-header flex-nowrap">
                <div class="min-w-0">
                    <h2 class="simaset-card-title"><?= $isEdit ? 'Edit Data Pengguna' : 'Tambah Pengguna Baru' ?></h2>
                    <span class="small text-secondary d-block">Lengkapi kolom wajib (*) untuk menyimpan data pengguna</span>
                </div>
                <a href="pengguna.php" class="btn btn-outline-secondary btn-sm flex-shrink-0">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Daftar
                </a>
            </div>

            <div class="p-4">
                <?php if (!empty($errors)): ?>
                    <div class="error-summary js-error-summary" role="alert" tabindex="-1" aria-labelledby="pengguna-error-title">
                        <div id="pengguna-error-title" class="error-summary-title">
                            <i class="bi bi-exclamation-circle me-1" aria-hidden="true"></i>Periksa kembali isian formulir berikut:
                        </div>
                        <ul>
                            <?php foreach ($errors as $field => $errMsg): ?>
                                <li>
                                    <?php if (in_array($field, ['nama', 'email'], true)): ?>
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
                            <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <span class="char-counter font-mono-num" data-counter-for="nama"><?= e($namaLen) ?>/100</span>
                        </div>
                        <input type="text"
                               id="nama"
                               name="nama"
                               maxlength="100"
                               required
                               value="<?= e($formData['nama'] ?? '') ?>"
                               class="form-control js-char-input <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                               placeholder="Contoh: Wawan Setiawan">
                        <?php if (isset($errors['nama'])): ?>
                            <div class="invalid-feedback"><?= e($errors['nama']) ?></div>
                        <?php else: ?>
                            <div class="invalid-feedback">Nama pengguna wajib diisi.</div>
                            <div class="form-text">Gunakan nama lengkap sesuai identitas pengguna.</div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               maxlength="100"
                               required
                               value="<?= e($formData['email'] ?? '') ?>"
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                               placeholder="Contoh: wawan@ipwija.ac.id">
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= e($errors['email']) ?></div>
                        <?php else: ?>
                            <div class="invalid-feedback">Masukkan alamat email yang valid.</div>
                            <div class="form-text">Alamat email harus unik dan memiliki domain valid (misal: nama@domain.ac.id).</div>
                        <?php endif; ?>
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
