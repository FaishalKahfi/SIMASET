<?php
/**
 * View Detail Pengguna (detail_pengguna.php) — SIMASET (FR-U.3).
 */
?>

<nav aria-label="Breadcrumb" class="simaset-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="pengguna.php">Manajemen Pengguna</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail #<?= e($pengguna['id_pengguna']) ?></li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-6">
        <div class="simaset-card">
            <div class="detail-hero">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <span class="entity-avatar entity-avatar-lg" aria-hidden="true"><?= e(getInitials($pengguna['nama'])) ?></span>
                        <div class="min-w-0">
                            <span class="badge bg-primary-subtle text-primary rounded-pill mb-1 font-mono-num">ID #<?= e($pengguna['id_pengguna']) ?></span>
                            <h2 class="h5 fw-bold mb-0 text-truncate"><?= e($pengguna['nama']) ?></h2>
                            <div class="small text-secondary text-truncate"><?= e($pengguna['email']) ?></div>
                        </div>
                    </div>
                    <a href="pengguna.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Daftar
                    </a>
                </div>
            </div>

            <div class="p-4">
                <div class="detail-row row">
                    <div class="col-sm-4 detail-label">ID Pengguna</div>
                    <div class="col-sm-8 detail-value font-mono-num">#<?= e($pengguna['id_pengguna']) ?></div>
                </div>
                <div class="detail-row row">
                    <div class="col-sm-4 detail-label">Nama Lengkap</div>
                    <div class="col-sm-8 detail-value"><?= e($pengguna['nama']) ?></div>
                </div>
                <div class="detail-row row">
                    <div class="col-sm-4 detail-label">Alamat Email</div>
                    <div class="col-sm-8 detail-value"><?= e($pengguna['email']) ?></div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
                    <div class="d-flex gap-2">
                        <a href="update_pengguna.php?id=<?= e($pengguna['id_pengguna']) ?>" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit Pengguna
                        </a>
                        <form action="delete.php" method="POST" class="d-inline js-delete-form"
                              data-item-type="pengguna"
                              data-item-name="<?= e($pengguna['nama']) ?>">
                            <?= Csrf::inputField() ?>
                            <input type="hidden" name="table" value="pengguna">
                            <input type="hidden" name="id" value="<?= e($pengguna['id_pengguna']) ?>">
                            <input type="hidden" name="return_to" value="pengguna.php">
                            <button type="submit" class="btn btn-outline-danger btn-sm px-3">
                                <i class="bi bi-trash me-1" aria-hidden="true"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
