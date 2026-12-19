<?php
/**
 * View Daftar Produk (produk.php) — SIMASET (FR-P.1).
 *
 * Dilengkapi filter status stok progresif (Semua / Tersedia / Menipis / Habis),
 * pencarian cepat, dan pengurutan kolom.
 */
?>

<nav aria-label="Breadcrumb" class="simaset-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Manajemen Produk</li>
    </ol>
</nav>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div class="segmented-control" role="group" aria-label="Filter status stok produk">
        <button type="button" class="segmented-btn active js-status-filter" data-target="#produk-tbody" data-status="all">Semua</button>
        <button type="button" class="segmented-btn js-status-filter" data-target="#produk-tbody" data-status="tersedia">Tersedia</button>
        <button type="button" class="segmented-btn js-status-filter" data-target="#produk-tbody" data-status="menipis">Menipis</button>
        <button type="button" class="segmented-btn js-status-filter" data-target="#produk-tbody" data-status="habis">Habis</button>
    </div>
</div>

<div class="simaset-card">
    <div class="simaset-card-header">
        <div>
            <h2 class="simaset-card-title">
                <span>Data Produk</span>
                <span class="count-pill font-mono-num js-result-count" data-for="#produk-tbody"><?= e(count($produkList)) ?></span>
            </h2>
            <span class="small text-secondary">Kelola katalog produk, harga satuan, dan jumlah stok persediaan</span>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search search-icon" aria-hidden="true"></i>
                <input type="search" class="form-control js-table-search" data-target="#produk-tbody" placeholder="Cari produk..." aria-label="Cari produk">
                <span class="search-kbd d-none d-sm-inline">/</span>
            </div>
            <a href="create_produk.php" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 px-3 py-2">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Produk</span>
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table simaset-table js-sortable-table">
            <thead>
                <tr>
                    <th class="sortable" data-sort-col="0" data-sort-type="number" style="width: 84px;">
                        ID <i class="bi bi-chevron-expand sort-indicator" aria-hidden="true"></i>
                    </th>
                    <th class="sortable" data-sort-col="1" data-sort-type="text">
                        Nama Produk <i class="bi bi-chevron-expand sort-indicator" aria-hidden="true"></i>
                    </th>
                    <th class="sortable" data-sort-col="2" data-sort-type="number">
                        Harga <i class="bi bi-chevron-expand sort-indicator" aria-hidden="true"></i>
                    </th>
                    <th class="sortable" data-sort-col="3" data-sort-type="number">
                        Stok <i class="bi bi-chevron-expand sort-indicator" aria-hidden="true"></i>
                    </th>
                    <th>Status</th>
                    <th class="text-end" style="width: 230px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="produk-tbody">
                <?php if (empty($produkList)): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                                <p class="fw-semibold text-dark mb-1">Tidak ada data produk...</p>
                                <p class="small mb-3">Belum ada produk yang tersimpan. Klik tombol di bawah untuk menambahkan produk baru.</p>
                                <a href="create_produk.php" class="btn btn-primary btn-sm px-3">Tambah Produk</a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($produkList as $item): ?>
                        <?php $badge = getStokBadge((int) $item['stok']); ?>
                        <tr data-search-row data-status="<?= e($badge['key']) ?>">
                            <td class="font-mono-num text-secondary" data-sort-value="<?= e($item['id_produk']) ?>">#<?= e($item['id_produk']) ?></td>
                            <td class="fw-semibold text-dark" data-sort-value="<?= e(mb_strtolower($item['nama_produk'], 'UTF-8')) ?>"><?= e($item['nama_produk']) ?></td>
                            <td class="font-mono-num" data-sort-value="<?= e($item['harga']) ?>"><?= e(formatRupiah((int) $item['harga'])) ?></td>
                            <td class="font-mono-num" data-sort-value="<?= e($item['stok']) ?>">
                                <div class="d-flex align-items-center gap-2">
                                    <span><?= e($item['stok']) ?> unit</span>
                                    <span class="stock-meter d-none d-md-inline-block" aria-hidden="true">
                                        <span class="stock-meter-fill d-block" style="width: <?= e($badge['percent']) ?>%; background-color: <?= e($badge['color']) ?>;"></span>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="status-pill <?= e($badge['class']) ?>">
                                    <span class="status-pill-dot" aria-hidden="true"></span>
                                    <span><?= e($badge['label']) ?></span>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="action-group">
                                    <a href="detail_produk.php?id=<?= e($item['id_produk']) ?>" class="btn btn-outline-secondary btn-action" aria-label="Detail produk <?= e($item['nama_produk']) ?>">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                        <span class="d-none d-xl-inline">Detail</span>
                                    </a>
                                    <a href="update_produk.php?id=<?= e($item['id_produk']) ?>" class="btn btn-outline-primary btn-action" aria-label="Edit produk <?= e($item['nama_produk']) ?>">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                        <span class="d-none d-xl-inline">Edit</span>
                                    </a>
                                    <form action="delete.php" method="POST" class="d-inline js-delete-form"
                                          data-item-type="produk"
                                          data-item-name="<?= e($item['nama_produk']) ?>">
                                        <?= Csrf::inputField() ?>
                                        <input type="hidden" name="table" value="produk">
                                        <input type="hidden" name="id" value="<?= e($item['id_produk']) ?>">
                                        <input type="hidden" name="return_to" value="produk.php">
                                        <button type="submit" class="btn btn-outline-danger btn-action" aria-label="Hapus produk <?= e($item['nama_produk']) ?>">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                            <span class="d-none d-xl-inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="js-no-search-match" style="display: none;">
                        <td colspan="6" class="text-center py-4 text-secondary">
                            <p class="mb-2">Tidak ada data produk yang cocok dengan filter atau pencarian.</p>
                            <button type="button" class="btn btn-outline-secondary btn-sm js-reset-search" data-target="#produk-tbody">Reset Filter</button>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
