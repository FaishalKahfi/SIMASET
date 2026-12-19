<?php
/**
 * View Daftar Pengguna (pengguna.php) — SIMASET (FR-U.1).
 */
?>

<nav aria-label="Breadcrumb" class="simaset-breadcrumb">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Manajemen Pengguna</li>
    </ol>
</nav>

<div class="simaset-card">
    <div class="simaset-card-header">
        <div>
            <h2 class="simaset-card-title">
                <span>Data Pengguna</span>
                <span class="count-pill font-mono-num js-result-count" data-for="#pengguna-tbody"><?= e(count($penggunaList)) ?></span>
            </h2>
            <span class="small text-secondary">Daftar seluruh pengguna terdaftar beserta alamat email unik</span>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="search-box">
                <i class="bi bi-search search-icon" aria-hidden="true"></i>
                <input type="search" class="form-control js-table-search" data-target="#pengguna-tbody" placeholder="Cari nama atau email..." aria-label="Cari nama atau email pengguna">
                <span class="search-kbd d-none d-sm-inline">/</span>
            </div>
            <a href="create_pengguna.php" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 px-3 py-2">
                <i class="bi bi-person-plus" aria-hidden="true"></i>
                <span>Tambah Pengguna</span>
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
                        Nama Pengguna <i class="bi bi-chevron-expand sort-indicator" aria-hidden="true"></i>
                    </th>
                    <th class="sortable" data-sort-col="2" data-sort-type="text">
                        Email <i class="bi bi-chevron-expand sort-indicator" aria-hidden="true"></i>
                    </th>
                    <th class="text-end" style="width: 230px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="pengguna-tbody">
                <?php if (empty($penggunaList)): ?>
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                                <p class="fw-semibold text-dark mb-1">Tidak ada data pengguna...</p>
                                <p class="small mb-3">Belum ada pengguna yang tersimpan. Klik tombol di bawah untuk menambahkan pengguna baru.</p>
                                <a href="create_pengguna.php" class="btn btn-primary btn-sm px-3">Tambah Pengguna</a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($penggunaList as $user): ?>
                        <tr data-search-row>
                            <td class="font-mono-num text-secondary" data-sort-value="<?= e($user['id_pengguna']) ?>">#<?= e($user['id_pengguna']) ?></td>
                            <td data-sort-value="<?= e(mb_strtolower($user['nama'], 'UTF-8')) ?>">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="entity-avatar" aria-hidden="true"><?= e(getInitials($user['nama'])) ?></span>
                                    <span class="fw-semibold text-dark"><?= e($user['nama']) ?></span>
                                </div>
                            </td>
                            <td class="text-secondary" data-sort-value="<?= e(mb_strtolower($user['email'], 'UTF-8')) ?>"><?= e($user['email']) ?></td>
                            <td class="text-end text-nowrap">
                                <div class="action-group">
                                    <a href="detail_pengguna.php?id=<?= e($user['id_pengguna']) ?>" class="btn btn-outline-secondary btn-action" aria-label="Detail pengguna <?= e($user['nama']) ?>">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                        <span class="d-none d-xl-inline">Detail</span>
                                    </a>
                                    <a href="update_pengguna.php?id=<?= e($user['id_pengguna']) ?>" class="btn btn-outline-primary btn-action" aria-label="Edit pengguna <?= e($user['nama']) ?>">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                        <span class="d-none d-xl-inline">Edit</span>
                                    </a>
                                    <form action="delete.php" method="POST" class="d-inline js-delete-form"
                                          data-item-type="pengguna"
                                          data-item-name="<?= e($user['nama']) ?>">
                                        <?= Csrf::inputField() ?>
                                        <input type="hidden" name="table" value="pengguna">
                                        <input type="hidden" name="id" value="<?= e($user['id_pengguna']) ?>">
                                        <input type="hidden" name="return_to" value="pengguna.php">
                                        <button type="submit" class="btn btn-outline-danger btn-action" aria-label="Hapus pengguna <?= e($user['nama']) ?>">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                            <span class="d-none d-xl-inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="js-no-search-match" style="display: none;">
                        <td colspan="4" class="text-center py-4 text-secondary">
                            <p class="mb-2">Tidak ada data pengguna yang cocok dengan pencarian.</p>
                            <button type="button" class="btn btn-outline-secondary btn-sm js-reset-search" data-target="#pengguna-tbody">Reset Pencarian</button>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
