<?php
/**
 * View Detail Produk (detail_produk.php) — SIMASET (FR-P.3).
 */

$badge    = getStokBadge((int) $produk['stok']);
$subtotal = (int) $produk['harga'] * (int) $produk['stok'];
?>

<nav aria-label="Breadcrumb" class="simaset-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="produk.php">Manajemen Produk</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail #<?= e($produk['id_produk']) ?></li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="simaset-card">
            <div class="detail-hero">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="min-w-0">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-primary-subtle text-primary rounded-pill font-mono-num">ID #<?= e($produk['id_produk']) ?></span>
                            <span class="status-pill <?= e($badge['class']) ?>">
                                <span class="status-pill-dot" aria-hidden="true"></span>
                                <span><?= e($badge['label']) ?></span>
                            </span>
                        </div>
                        <h2 class="h5 fw-bold mb-0"><?= e($produk['nama_produk']) ?></h2>
                    </div>
                    <a href="produk.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Daftar
                    </a>
                </div>
            </div>

            <div class="p-4">
                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-4">
                        <div class="detail-stat-tile">
                            <div class="small text-secondary mb-1">Harga Satuan</div>
                            <div class="font-mono-num fw-bold text-dark"><?= e(formatRupiah((int) $produk['harga'])) ?></div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="detail-stat-tile">
                            <div class="small text-secondary mb-1">Jumlah Stok</div>
                            <div class="font-mono-num fw-bold text-dark"><?= e($produk['stok']) ?> unit</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="detail-stat-tile">
                            <div class="small text-secondary mb-1">Total Nilai Persediaan</div>
                            <div class="font-mono-num fw-bold text-primary"><?= e(formatRupiah($subtotal)) ?></div>
                        </div>
                    </div>
                </div>

                <div class="detail-row row">
                    <div class="col-sm-4 detail-label">ID Produk</div>
                    <div class="col-sm-8 detail-value font-mono-num">#<?= e($produk['id_produk']) ?></div>
                </div>
                <div class="detail-row row">
                    <div class="col-sm-4 detail-label">Nama Produk</div>
                    <div class="col-sm-8 detail-value"><?= e($produk['nama_produk']) ?></div>
                </div>
                <div class="detail-row row">
                    <div class="col-sm-4 detail-label">Status Ketersediaan</div>
                    <div class="col-sm-8 detail-value d-flex align-items-center gap-2">
                        <span class="status-pill <?= e($badge['class']) ?>">
                            <span class="status-pill-dot" aria-hidden="true"></span>
                            <span><?= e($badge['label']) ?></span>
                        </span>
                        <span class="small text-secondary fw-normal">(<?= e($produk['stok']) ?> unit tersedia)</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 pt-3 border-top">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
                    <div class="d-flex gap-2">
                        <a href="update_produk.php?id=<?= e($produk['id_produk']) ?>" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit Produk
                        </a>
                        <form action="delete.php" method="POST" class="d-inline js-delete-form"
                              data-item-type="produk"
                              data-item-name="<?= e($produk['nama_produk']) ?>">
                            <?= Csrf::inputField() ?>
                            <input type="hidden" name="table" value="produk">
                            <input type="hidden" name="id" value="<?= e($produk['id_produk']) ?>">
                            <input type="hidden" name="return_to" value="produk.php">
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
