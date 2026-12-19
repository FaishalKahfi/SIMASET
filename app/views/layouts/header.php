<?php
/**
 * Layout Header — SIMASET (Swiss Minimalist Light Rail + Frosted Topbar + Offcanvas).
 *
 * Variabel opsional dari pemanggil:
 * - string $pageTitle    Judul halaman
 * - string $pageSubtitle Subjudul singkat di topbar
 * - string $activeMenu   Menu aktif: 'dashboard' | 'pengguna' | 'produk'
 */

$pageTitle    = $pageTitle ?? 'Dashboard';
$pageSubtitle = $pageSubtitle ?? APP_SUBTITLE;
$activeMenu   = $activeMenu ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- SIMASET Design System Companion -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="app-shell">
    <!-- Sidebar Desktop (Light Architectural Rail) -->
    <aside class="app-sidebar" aria-label="Navigasi Utama">
        <div class="sidebar-brand-row">
            <a href="index.php" class="sidebar-brand">
                <img src="assets/images/logo-ipwija.jpg" alt="Logo SIMASET" width="34" height="34">
                <div class="sidebar-brand-text min-w-0">
                    <div class="sidebar-brand-title">SIMASET</div>
                    <div class="sidebar-brand-sub">Manajemen Aset</div>
                </div>
            </a>
            <button type="button" class="sidebar-collapse-btn" id="js-sidebar-toggle" title="Ciutkan / Perluas Sidebar" aria-label="Ciutkan atau perluas sidebar">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Navigasi</div>
            <a href="index.php" class="sidebar-link <?= activeNav($activeMenu, 'dashboard') ?>" title="Dashboard">
                <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
            <a href="pengguna.php" class="sidebar-link <?= activeNav($activeMenu, 'pengguna') ?>" title="Manajemen Pengguna">
                <i class="bi bi-people" aria-hidden="true"></i>
                <span>Manajemen Pengguna</span>
            </a>
            <a href="produk.php" class="sidebar-link <?= activeNav($activeMenu, 'produk') ?>" title="Manajemen Produk">
                <i class="bi bi-box-seam" aria-hidden="true"></i>
                <span>Manajemen Produk</span>
            </a>

            <div class="sidebar-section-label mt-3">Input Cepat</div>
            <a href="create_pengguna.php" class="sidebar-link" title="Tambah Pengguna">
                <i class="bi bi-person-plus" aria-hidden="true"></i>
                <span>Tambah Pengguna</span>
            </a>
            <a href="create_produk.php" class="sidebar-link" title="Tambah Produk">
                <i class="bi bi-plus-square" aria-hidden="true"></i>
                <span>Tambah Produk</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-status-card">
                <span class="status-dot" aria-hidden="true"></span>
                <div class="sidebar-status-text min-w-0">
                    <div class="fw-semibold text-dark text-truncate">MySQL Terhubung</div>
                    <div class="text-truncate">BNSP Pemrogram Muda</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Offcanvas Sidebar untuk Tablet & Mobile -->
    <div class="offcanvas offcanvas-start offcanvas-simaset" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom">
            <div class="d-flex align-items-center gap-2" id="mobileSidebarLabel">
                <img src="assets/images/logo-ipwija.jpg" alt="Logo SIMASET" width="32" height="32">
                <div>
                    <div class="fw-bold text-dark lh-1">SIMASET</div>
                    <small class="text-secondary">Manajemen Multi-Tabel</small>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3">
            <div class="sidebar-section-label">Navigasi</div>
            <a href="index.php" class="sidebar-link <?= activeNav($activeMenu, 'dashboard') ?>">
                <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
            <a href="pengguna.php" class="sidebar-link <?= activeNav($activeMenu, 'pengguna') ?>">
                <i class="bi bi-people" aria-hidden="true"></i>
                <span>Manajemen Pengguna</span>
            </a>
            <a href="produk.php" class="sidebar-link <?= activeNav($activeMenu, 'produk') ?>">
                <i class="bi bi-box-seam" aria-hidden="true"></i>
                <span>Manajemen Produk</span>
            </a>
            <div class="sidebar-section-label mt-3">Input Cepat</div>
            <a href="create_pengguna.php" class="sidebar-link">
                <i class="bi bi-person-plus" aria-hidden="true"></i>
                <span>Tambah Pengguna</span>
            </a>
            <a href="create_produk.php" class="sidebar-link">
                <i class="bi bi-plus-square" aria-hidden="true"></i>
                <span>Tambah Produk</span>
            </a>
        </div>
    </div>

    <!-- Main Workspace -->
    <div class="app-main">
        <!-- Frosted Topbar -->
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button class="btn btn-outline-secondary btn-sm d-lg-none px-2 py-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Buka menu navigasi">
                    <i class="bi bi-list fs-5" aria-hidden="true"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="topbar-title text-truncate"><?= e($pageTitle) ?></h1>
                    <p class="topbar-subtitle text-truncate d-none d-sm-block"><?= e($pageSubtitle) ?></p>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <div class="dropdown d-none d-md-block">
                    <button class="btn btn-primary btn-sm dropdown-toggle d-inline-flex align-items-center gap-1 px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        <span>Tambah Baru</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="create_pengguna.php">
                                <i class="bi bi-person-plus text-primary" aria-hidden="true"></i>
                                <span>Pengguna Baru</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="create_produk.php">
                                <i class="bi bi-box-seam text-primary" aria-hidden="true"></i>
                                <span>Produk Baru</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <span class="admin-chip">
                    <span class="admin-avatar" aria-hidden="true">AD</span>
                    <span class="d-none d-sm-inline">Admin</span>
                </span>
            </div>
        </header>

        <!-- Konten Halaman -->
        <main class="app-content">
