<?php
/**
 * View Dashboard Utama (index.php) — SIMASET.
 *
 * Menampilkan Swiss Precision Metric Strip, segmented switcher progresif
 * (Semua Data / Pengguna / Produk), serta kedua tabel Pengguna & Produk
 * secara langsung sesuai SRS Bab 8.B.1.
 */

$totalProduk  = count($produkList);
$produkSehat  = 0;
$produkMenipis = 0;
$produkHabis  = 0;

foreach ($produkList as $p) {
    $st = (int) $p['stok'];
    if ($st === 0) {
        $produkHabis++;
    } elseif ($st <= 5) {
        $produkMenipis++;
    } else {
        $produkSehat++;
    }
}
$persenSehat = $totalProduk > 0 ? (int) round(($produkSehat / $totalProduk) * 100) : 0;

// Siapkan dataset real untuk 4 mini chart KPI (diurutkan kronologis berdasarkan ID naik)
$usersAsc = array_reverse($penggunaList);
$chartPengguna = [];
foreach ($usersAsc as $idx => $u) {
    $chartPengguna[] = [
        'label' => '#' . (int) $u['id_pengguna'] . ' ' . (string) $u['nama'],
        'value' => $idx + 1,
    ];
}

$prodsAsc = array_reverse($produkList);
$chartStok  = [];
$chartNilai = [];
foreach ($prodsAsc as $p) {
    $stokInt  = (int) $p['stok'];
    $hargaInt = (int) $p['harga'];
    $badge    = getStokBadge($stokInt);
    $chartStok[] = [
        'label'  => (string) $p['nama_produk'],
        'value'  => $stokInt,
        'status' => $badge['label'],
        'color'  => $badge['color'],
    ];
    $chartNilai[] = [
        'label' => (string) $p['nama_produk'],
        'value' => $hargaInt * $stokInt,
    ];
}

$kpiChartPayload = [
    'pengguna' => $chartPengguna,
    'produkStatus' => [
        ['label' => 'Tersedia', 'value' => $produkSehat,   'color' => '#059669'],
        ['label' => 'Menipis',  'value' => $produkMenipis, 'color' => '#D97706'],
        ['label' => 'Habis',    'value' => $produkHabis,   'color' => '#DC2626'],
    ],
    'stok'  => $chartStok,
    'nilai' => $chartNilai,
];
?>

<!-- Unified Architectural KPI Metric Strip + Real-Time Micro Charts -->
<section aria-label="Ringkasan Data" class="mb-4">
    <div class="metric-strip">
        <div class="row g-0">
            <div class="col-12 col-sm-6 col-xl-3 metric-cell-col">
                <div class="metric-cell d-flex flex-column">
                    <div class="metric-header">
                        <span class="metric-label">Total Pengguna</span>
                        <span class="metric-icon metric-icon-primary" aria-hidden="true">
                            <i class="bi bi-people"></i>
                        </span>
                    </div>
                    <div class="metric-value font-mono-num"><?= e($stats['total_pengguna']) ?></div>
                    <div class="metric-foot">
                        <span>Akun aktif terdaftar</span>
                        <a href="pengguna.php" class="metric-link">Lihat <i class="bi bi-arrow-right-short" aria-hidden="true"></i></a>
                    </div>
                    <div class="kpi-chart-wrap mt-auto pt-3" id="kpi-chart-pengguna" aria-label="Grafik tren kumulatif pengguna terdaftar"></div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3 metric-cell-col">
                <div class="metric-cell d-flex flex-column">
                    <div class="metric-header">
                        <span class="metric-label">Total Produk</span>
                        <span class="metric-icon metric-icon-dark" aria-hidden="true">
                            <i class="bi bi-box-seam"></i>
                        </span>
                    </div>
                    <div class="metric-value font-mono-num"><?= e($stats['total_produk']) ?></div>
                    <div class="metric-foot">
                        <span><?= e($produkSehat) ?>/<?= e($totalProduk) ?> stok aman</span>
                        <a href="produk.php" class="metric-link">Lihat <i class="bi bi-arrow-right-short" aria-hidden="true"></i></a>
                    </div>
                    <div class="kpi-chart-wrap mt-auto pt-3" id="kpi-chart-produk" aria-label="Grafik komposisi status stok produk"></div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3 metric-cell-col">
                <div class="metric-cell d-flex flex-column">
                    <div class="metric-header">
                        <span class="metric-label">Total Unit Stok</span>
                        <span class="metric-icon metric-icon-warning" aria-hidden="true">
                            <i class="bi bi-layers"></i>
                        </span>
                    </div>
                    <div class="metric-value font-mono-num"><?= e(number_format($stats['total_stok'], 0, ',', '.')) ?></div>
                    <div class="metric-foot">
                        <span>Ketersediaan sehat <?= e($persenSehat) ?>%</span>
                    </div>
                    <div class="kpi-chart-wrap mt-auto pt-3" id="kpi-chart-stok" aria-label="Grafik perbandingan jumlah stok per produk"></div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3 metric-cell-col">
                <div class="metric-cell d-flex flex-column">
                    <div class="metric-header">
                        <span class="metric-label">Estimasi Nilai Aset</span>
                        <span class="metric-icon metric-icon-success" aria-hidden="true">
                            <i class="bi bi-wallet2"></i>
                        </span>
                    </div>
                    <div class="metric-value font-mono-num fs-4 pt-1"><?= e(formatRupiah($stats['total_nilai'])) ?></div>
                    <div class="metric-foot">
                        <span>Akumulasi harga &times; stok</span>
                    </div>
                    <div class="kpi-chart-wrap mt-auto pt-3" id="kpi-chart-nilai" aria-label="Grafik distribusi nilai aset per produk"></div>
                </div>
            </div>
        </div>
    </div>
    <script type="application/json" id="simaset-kpi-charts-data"><?= json_encode($kpiChartPayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</section>

<!-- Progressive Workspace Switcher Bar -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div class="segmented-control" role="tablist" aria-label="Filter tampilan tabel dashboard">
        <button type="button" class="segmented-btn active js-view-switch" data-view="all" role="tab" aria-selected="true">
            <span>Semua Data</span>
        </button>
        <button type="button" class="segmented-btn js-view-switch" data-view="pengguna" role="tab" aria-selected="false">
            <span>Pengguna</span>
            <span class="segmented-count font-mono-num"><?= e(count($penggunaList)) ?></span>
        </button>
        <button type="button" class="segmented-btn js-view-switch" data-view="produk" role="tab" aria-selected="false">
            <span>Produk</span>
            <span class="segmented-count font-mono-num"><?= e(count($produkList)) ?></span>
        </button>
    </div>

    <div class="d-flex d-md-none gap-2">
        <a href="create_pengguna.php" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-person-plus me-1" aria-hidden="true"></i>Pengguna
        </a>
        <a href="create_produk.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Produk
        </a>
    </div>
</div>

<!-- Tabel Data Pengguna -->
<section aria-label="Daftar Pengguna" class="mb-4 js-dashboard-section" data-section="pengguna">
    <div class="simaset-card">
        <div class="simaset-card-header">
            <div>
                <h2 class="simaset-card-title">
                    <span>Daftar Pengguna</span>
                    <span class="count-pill font-mono-num js-result-count" data-for="#dashboard-pengguna-tbody"><?= e(count($penggunaList)) ?></span>
                </h2>
                <span class="small text-secondary">Kelola entitas pengguna beserta validasi alamat email unik</span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="search-box">
                    <i class="bi bi-search search-icon" aria-hidden="true"></i>
                    <input type="search" class="form-control js-table-search" data-target="#dashboard-pengguna-tbody" placeholder="Cari pengguna..." aria-label="Cari pengguna">
                    <span class="search-kbd d-none d-sm-inline">/</span>
                </div>
                <a href="create_pengguna.php" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 px-3 py-2">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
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
                        <th class="text-end" style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dashboard-pengguna-tbody">
                    <?php if (empty($penggunaList)): ?>
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                                    <p class="fw-semibold text-dark mb-1">Tidak ada data pengguna...</p>
                                    <p class="small mb-3">Tambahkan data pengguna baru untuk mulai mengelola daftar pengguna.</p>
                                    <a href="create_pengguna.php" class="btn btn-primary btn-sm px-3">Tambah Pengguna Pertama</a>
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
                                            <input type="hidden" name="return_to" value="index.php">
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
                                <p class="mb-2">Tidak ada data pengguna yang cocok dengan kata kunci pencarian.</p>
                                <button type="button" class="btn btn-outline-secondary btn-sm js-reset-search" data-target="#dashboard-pengguna-tbody">Reset Pencarian</button>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Tabel Data Produk -->
<section aria-label="Daftar Produk" class="js-dashboard-section" data-section="produk">
    <div class="simaset-card">
        <div class="simaset-card-header">
            <div>
                <h2 class="simaset-card-title">
                    <span>Daftar Produk</span>
                    <span class="count-pill font-mono-num js-result-count" data-for="#dashboard-produk-tbody"><?= e(count($produkList)) ?></span>
                </h2>
                <span class="small text-secondary">Pantau harga satuan, jumlah stok, dan status ketersediaan aset</span>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="search-box">
                    <i class="bi bi-search search-icon" aria-hidden="true"></i>
                    <input type="search" class="form-control js-table-search" data-target="#dashboard-produk-tbody" placeholder="Cari produk..." aria-label="Cari produk">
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
                        <th class="text-end" style="width: 220px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dashboard-produk-tbody">
                    <?php if (empty($produkList)): ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                                    <p class="fw-semibold text-dark mb-1">Tidak ada data produk...</p>
                                    <p class="small mb-3">Tambahkan produk baru untuk mulai mencatat persediaan aset.</p>
                                    <a href="create_produk.php" class="btn btn-primary btn-sm px-3">Tambah Produk Pertama</a>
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
                                            <input type="hidden" name="return_to" value="index.php">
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
                                <p class="mb-2">Tidak ada data produk yang cocok dengan kata kunci pencarian.</p>
                                <button type="button" class="btn btn-outline-secondary btn-sm js-reset-search" data-target="#dashboard-produk-tbody">Reset Pencarian</button>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
