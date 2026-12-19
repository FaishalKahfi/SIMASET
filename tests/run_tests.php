<?php
/**
 * Suite Pengujian Otomatis SIMASET (CLI) — Unit Kompetensi J.620100.033.02.
 *
 * Menguji seluruh skenario Black Box SRS:
 * A. Pengujian Fungsional CRUD (Pengguna & Produk)
 * B. Pengujian Validasi Input (kosong, format email, duplikat, non-angka, negatif)
 * C. Pengujian Keamanan (SQL Injection, CSRF, ID tidak valid, XSS escaping)
 * D. Pengujian Kinerja (waktu eksekusi query CRUD < 1 detik sesuai NFR-I.9)
 *
 * Seluruh data uji sementara dibersihkan otomatis di akhir skrip agar database tetap rapi.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/app.php';

// Simulasi array $_SESSION pada mode CLI untuk pengujian Csrf & Flash
if (!isset($_SESSION)) {
    $_SESSION = [];
}

$passed = 0;
$failed = 0;
$results = [];

/**
 * Mencatat hasil satu kasus uji (PASS/FAIL).
 */
function assertTest(string $id, string $category, string $description, bool $condition, string $actualDetail): void
{
    global $passed, $failed, $results;

    if ($condition) {
        $passed++;
        $status = 'PASS';
    } else {
        $failed++;
        $status = 'FAIL';
    }

    $results[] = [
        'id'       => $id,
        'category' => $category,
        'desc'     => $description,
        'actual'   => $actualDetail,
        'status'   => $status,
    ];

    echo sprintf("[%s] %-7s | %-12s | %s -> %s\n", $status, $id, $category, $description, $actualDetail);
}

$app  = bootstrapApp();
$db   = $app['db'];
$uCtl = $app['penggunaController'];
$pCtl = $app['produkController'];
$uMod = $app['penggunaModel'];
$pMod = $app['produkModel'];

$csrfToken = Csrf::generateToken();
$createdUserIds = [];
$createdProdIds = [];
$perfMetrics    = [];

echo "===========================================================================\n";
echo "  SIMASET — AUTOMATED UNIT, INTEGRATION, SECURITY & PERFORMANCE TEST SUITE \n";
echo "===========================================================================\n\n";

try {
    // -------------------------------------------------------------------------
    // A. PENGUJIAN FUNGSIONAL & VALIDASI PENGGUNA
    // -------------------------------------------------------------------------

    // TC-C01: Create Pengguna valid (SRS 8.A.1)
    $resCreateUser = $uCtl->handleCreate([
        'csrf_token' => $csrfToken,
        'nama'       => 'Wawan',
        'email'      => 'Wawan@Ipwija.ac.id',
    ]);
    $perfMetrics['INSERT pengguna'] = $db->getLastQueryTimeMs();
    if ($resCreateUser['id'] !== null) {
        $createdUserIds[] = $resCreateUser['id'];
    }
    assertTest(
        'TC-C01',
        'Pengguna',
        'Create pengguna valid (Wawan / Wawan@Ipwija.ac.id)',
        $resCreateUser['success'] === true && $resCreateUser['id'] > 0,
        $resCreateUser['success'] ? "Tersimpan ID #{$resCreateUser['id']} ({$perfMetrics['INSERT pengguna']} ms)" : $resCreateUser['message']
    );

    // TC-C02: Create Pengguna nama kosong (SRS 8.A.2)
    $resEmptyNama = $uCtl->handleCreate([
        'csrf_token' => $csrfToken,
        'nama'       => '   ',
        'email'      => 'kosong@ipwija.ac.id',
    ]);
    assertTest(
        'TC-C02',
        'Validasi',
        'Create pengguna dengan Nama kosong ditolak',
        $resEmptyNama['success'] === false && isset($resEmptyNama['errors']['nama']),
        $resEmptyNama['errors']['nama'] ?? 'Tidak ada pesan error'
    );

    // TC-C03: Create Pengguna email kosong
    $resEmptyEmail = $uCtl->handleCreate([
        'csrf_token' => $csrfToken,
        'nama'       => 'Test Kosong',
        'email'      => '',
    ]);
    assertTest(
        'TC-C03',
        'Validasi',
        'Create pengguna dengan Email kosong ditolak',
        $resEmptyEmail['success'] === false && isset($resEmptyEmail['errors']['email']),
        $resEmptyEmail['errors']['email'] ?? 'Tidak ada pesan error'
    );

    // TC-C04: Create Pengguna format email salah (SRS 8.A.3)
    $resBadEmail = $uCtl->handleCreate([
        'csrf_token' => $csrfToken,
        'nama'       => 'Wawan',
        'email'      => 'Wawan@ipwija',
    ]);
    assertTest(
        'TC-C04',
        'Validasi',
        'Create pengguna dengan format email salah (Wawan@ipwija) ditolak',
        $resBadEmail['success'] === false && isset($resBadEmail['errors']['email']),
        $resBadEmail['errors']['email'] ?? 'Tidak ada pesan error'
    );

    // TC-C05: Create Pengguna email duplikat
    $resDupEmail = $uCtl->handleCreate([
        'csrf_token' => $csrfToken,
        'nama'       => 'Wawan Duplikat',
        'email'      => 'wawan@ipwija.ac.id',
    ]);
    assertTest(
        'TC-C05',
        'Validasi',
        'Create pengguna dengan email duplikat (case-insensitive) ditolak',
        $resDupEmail['success'] === false && isset($resDupEmail['errors']['email']),
        $resDupEmail['errors']['email'] ?? 'Tidak ada pesan error'
    );

    // TC-R01: Read Pengguna
    $allUsers = $uCtl->index();
    $perfMetrics['SELECT pengguna'] = $db->getLastQueryTimeMs();
    assertTest(
        'TC-R01',
        'Pengguna',
        'Read seluruh daftar pengguna',
        count($allUsers) >= 1,
        'Ditemukan ' . count($allUsers) . " baris ({$perfMetrics['SELECT pengguna']} ms)"
    );

    // TC-U01: Update Pengguna (SRS 8.C.1)
    $wawanId = (int) $resCreateUser['id'];
    $resUpdUser = $uCtl->handleUpdate($wawanId, [
        'csrf_token' => $csrfToken,
        'nama'       => 'Budi Santoso',
        'email'      => 'Wawan@Ipwija.ac.id',
    ]);
    $perfMetrics['UPDATE pengguna'] = $db->getLastQueryTimeMs();
    $afterUpdUser = $uMod->getById($wawanId);
    assertTest(
        'TC-U01',
        'Pengguna',
        'Update nama pengguna menjadi Budi Santoso',
        $resUpdUser['success'] === true && ($afterUpdUser['nama'] ?? '') === 'Budi Santoso',
        'Nama terbaru: ' . ($afterUpdUser['nama'] ?? 'NULL') . " ({$perfMetrics['UPDATE pengguna']} ms)"
    );

    // TC-D01: Delete Pengguna
    $resDelUser = $uCtl->handleDelete($wawanId, $csrfToken);
    $perfMetrics['DELETE pengguna'] = $db->getLastQueryTimeMs();
    $afterDelUser = $uMod->getById($wawanId);
    assertTest(
        'TC-D01',
        'Pengguna',
        'Delete pengguna berdasarkan ID valid',
        $resDelUser['success'] === true && $afterDelUser === null,
        "Data ID #{$wawanId} terhapus ({$perfMetrics['DELETE pengguna']} ms)"
    );

    // -------------------------------------------------------------------------
    // B. PENGUJIAN FUNGSIONAL & VALIDASI PRODUK
    // -------------------------------------------------------------------------

    // TC-C06: Create Produk valid (SRS 8.A.4)
    $resCreateProd = $pCtl->handleCreate([
        'csrf_token'  => $csrfToken,
        'nama_produk' => 'Macbook Pro 1 Tb',
        'harga'       => '10000000',
        'stok'        => '5',
    ]);
    $perfMetrics['INSERT produk'] = $db->getLastQueryTimeMs();
    if ($resCreateProd['id'] !== null) {
        $createdProdIds[] = $resCreateProd['id'];
    }
    assertTest(
        'TC-C06',
        'Produk',
        'Create produk valid (Macbook Pro 1 Tb, 10000000, 5)',
        $resCreateProd['success'] === true && $resCreateProd['id'] > 0,
        $resCreateProd['success'] ? "Tersimpan ID #{$resCreateProd['id']} ({$perfMetrics['INSERT produk']} ms)" : $resCreateProd['message']
    );

    // TC-C07: Create Produk harga teks/non-angka (SRS 8.A.5)
    $resBadPrice = $pCtl->handleCreate([
        'csrf_token'  => $csrfToken,
        'nama_produk' => 'Produk Tes',
        'harga'       => 'Sepuluh Ribu',
        'stok'        => '5',
    ]);
    assertTest(
        'TC-C07',
        'Validasi',
        'Create produk dengan Harga non-angka (Sepuluh Ribu) ditolak',
        $resBadPrice['success'] === false && isset($resBadPrice['errors']['harga']),
        $resBadPrice['errors']['harga'] ?? 'Tidak ada pesan error'
    );

    // TC-C08: Create Produk harga negatif
    $resNegPrice = $pCtl->handleCreate([
        'csrf_token'  => $csrfToken,
        'nama_produk' => 'Produk Negatif',
        'harga'       => '-5000',
        'stok'        => '5',
    ]);
    assertTest(
        'TC-C08',
        'Validasi',
        'Create produk dengan Harga negatif (-5000) ditolak',
        $resNegPrice['success'] === false && isset($resNegPrice['errors']['harga']),
        $resNegPrice['errors']['harga'] ?? 'Tidak ada pesan error'
    );

    // TC-C09: Create Produk stok teks/non-angka
    $resBadStock = $pCtl->handleCreate([
        'csrf_token'  => $csrfToken,
        'nama_produk' => 'Produk Stok Teks',
        'harga'       => '50000',
        'stok'        => 'lima',
    ]);
    assertTest(
        'TC-C09',
        'Validasi',
        'Create produk dengan Stok non-angka (lima) ditolak',
        $resBadStock['success'] === false && isset($resBadStock['errors']['stok']),
        $resBadStock['errors']['stok'] ?? 'Tidak ada pesan error'
    );

    // TC-R02: Read Produk
    $allProds = $pCtl->index();
    $perfMetrics['SELECT produk'] = $db->getLastQueryTimeMs();
    assertTest(
        'TC-R02',
        'Produk',
        'Read seluruh daftar produk',
        count($allProds) >= 1,
        'Ditemukan ' . count($allProds) . " baris ({$perfMetrics['SELECT produk']} ms)"
    );

    // TC-U02: Update Produk dengan stok negatif (-1) ditolak (SRS 8.C.2)
    $prodId = (int) $resCreateProd['id'];
    $resNegStockUpd = $pCtl->handleUpdate($prodId, [
        'csrf_token'  => $csrfToken,
        'nama_produk' => 'Macbook Pro 1 Tb',
        'harga'       => '10000000',
        'stok'        => '-1',
    ]);
    assertTest(
        'TC-U02',
        'Validasi',
        'Update produk dengan Stok negatif (-1) ditolak',
        $resNegStockUpd['success'] === false && isset($resNegStockUpd['errors']['stok']),
        $resNegStockUpd['errors']['stok'] ?? 'Tidak ada pesan error'
    );

    // TC-U03: Update Produk valid
    $resUpdProd = $pCtl->handleUpdate($prodId, [
        'csrf_token'  => $csrfToken,
        'nama_produk' => 'Macbook Pro M3 1 Tb',
        'harga'       => '12500000',
        'stok'        => '10',
    ]);
    $perfMetrics['UPDATE produk'] = $db->getLastQueryTimeMs();
    $afterUpdProd = $pMod->getById($prodId);
    assertTest(
        'TC-U03',
        'Produk',
        'Update produk dengan data valid berhasil',
        $resUpdProd['success'] === true && (int) ($afterUpdProd['stok'] ?? -1) === 10,
        "Stok terbaru: {$afterUpdProd['stok']} ({$perfMetrics['UPDATE produk']} ms)"
    );

    // TC-D02: Delete Produk
    $resDelProd = $pCtl->handleDelete($prodId, $csrfToken);
    $perfMetrics['DELETE produk'] = $db->getLastQueryTimeMs();
    $afterDelProd = $pMod->getById($prodId);
    assertTest(
        'TC-D02',
        'Produk',
        'Delete produk berdasarkan ID valid',
        $resDelProd['success'] === true && $afterDelProd === null,
        "Data ID #{$prodId} terhapus ({$perfMetrics['DELETE produk']} ms)"
    );

    // -------------------------------------------------------------------------
    // C. PENGUJIAN KEAMANAN (SQL INJECTION, CSRF, ID INVALID, XSS)
    // -------------------------------------------------------------------------

    // TC-S01: SQL Injection pada field Nama (SRS 8.E.1)
    $countBeforeSqli = $uMod->count();
    $sqliPayload     = "' OR '1'='1 -- ";
    $resSqli = $uCtl->handleCreate([
        'csrf_token' => $csrfToken,
        'nama'       => $sqliPayload,
        'email'      => 'sqli.test@ipwija.ac.id',
    ]);
    if ($resSqli['id'] !== null) {
        $createdUserIds[] = $resSqli['id'];
    }
    $savedSqliRow   = $resSqli['id'] !== null ? $uMod->getById($resSqli['id']) : null;
    $countAfterSqli = $uMod->count();
    assertTest(
        'TC-S01',
        'Keamanan',
        "SQL Injection (\"' OR '1'='1 -- \") ditangani sebagai teks literal (NFR-I.6)",
        $resSqli['success'] === true
            && ($savedSqliRow['nama'] ?? '') === trim($sqliPayload)
            && $countAfterSqli === ($countBeforeSqli + 1),
        'Disimpan sebagai teks literal tanpa memengaruhi baris lain (count ' . $countBeforeSqli . ' -> ' . $countAfterSqli . ')'
    );

    // TC-S01b: SQL Injection pada field Nama Produk (SRS 8.E.1 - Pengguna/Produk)
    $prodCountBefore = $pMod->count();
    $resProdSqli = $pCtl->handleCreate([
        'csrf_token'  => $csrfToken,
        'nama_produk' => "' OR '1'='1",
        'harga'       => '10000',
        'stok'        => '1',
    ]);
    if ($resProdSqli['id'] !== null) {
        $createdProdIds[] = $resProdSqli['id'];
    }
    $savedProdSqli  = $resProdSqli['id'] !== null ? $pMod->getById($resProdSqli['id']) : null;
    $prodCountAfter = $pMod->count();
    assertTest(
        'TC-S01b',
        'Keamanan',
        "SQL Injection (\"' OR '1'='1\") pada Nama Produk ditangani sebagai teks literal",
        $resProdSqli['success'] === true
            && ($savedProdSqli['nama_produk'] ?? '') === "' OR '1'='1"
            && $prodCountAfter === ($prodCountBefore + 1),
        'Disimpan sebagai literal aman (count produk ' . $prodCountBefore . ' -> ' . $prodCountAfter . ')'
    );

    // TC-UI05: Verifikasi render Empty State (SRS 8.B.2) tanpa mengubah isi DB
    ob_start();
    $penggunaList = [];
    $produkList   = [];
    $stats        = ['total_pengguna' => 0, 'total_produk' => 0, 'total_stok' => 0, 'total_nilai' => 0];
    require APP_ROOT . '/app/views/dashboard/index.php';
    $emptyHtml = (string) ob_get_clean();
    assertTest(
        'TC-UI05',
        'UI/UX',
        'Empty State tampil saat tabel kosong ("Tidak ada data...")',
        str_contains($emptyHtml, 'Tidak ada data pengguna...') && str_contains($emptyHtml, 'Tidak ada data produk...'),
        'Pesan "Tidak ada data pengguna..." dan "Tidak ada data produk..." terender bersih'
    );

    // TC-S02: Penolakan CSRF token tidak valid
    $resBadCsrf = $uCtl->handleCreate([
        'csrf_token' => 'token_palsu_123',
        'nama'       => 'Attacker',
        'email'      => 'attacker@example.com',
    ]);
    assertTest(
        'TC-S02',
        'Keamanan',
        'Permintaan POST dengan CSRF token tidak valid ditolak',
        $resBadCsrf['success'] === false && isset($resBadCsrf['errors']['csrf']),
        $resBadCsrf['message']
    );

    // TC-S03: Akses detail/update dengan ID tidak ditemukan (99999 - SRS 8.E.3)
    $resNotFound = $uCtl->getForEdit('99999');
    assertTest(
        'TC-S03',
        'Keamanan',
        'Akses update_pengguna dengan ID tidak ada (99999) ditangani aman',
        $resNotFound['found'] === false,
        $resNotFound['message']
    );

    // TC-S04: Parameter ID tidak valid (non-numerik / SQLi di URL)
    $resBadId = $pCtl->detail("1 OR 1=1");
    assertTest(
        'TC-S04',
        'Keamanan',
        'Parameter ID tidak valid ("1 OR 1=1") ditolak oleh validator ID',
        $resBadId['found'] === false,
        $resBadId['message']
    );

    // TC-S05: XSS Output Escaping
    $xssRaw = '<script>alert("xss")</script>';
    $xssEsc = e($xssRaw);
    assertTest(
        'TC-S05',
        'Keamanan',
        'Sanitasi output e() menetralkan tag <script> XSS',
        strpos($xssEsc, '<script>') === false && strpos($xssEsc, '&lt;script&gt;') !== false,
        "Output aman: {$xssEsc}"
    );

    // -------------------------------------------------------------------------
    // D. PENGUJIAN KINERJA (NFR-I.9: Query CRUD < 1 detik / 1000 ms)
    // -------------------------------------------------------------------------
    $maxMs = max($perfMetrics);
    assertTest(
        'TC-P01',
        'Kinerja',
        'Seluruh waktu eksekusi query CRUD < 1000 ms (1 detik)',
        $maxMs < 1000.0,
        sprintf('Maksimum %.3f ms (rata-rata %.3f ms)', $maxMs, array_sum($perfMetrics) / count($perfMetrics))
    );
} finally {
    // Bersihkan seluruh data uji sementara agar database kembali ke kondisi awal
    foreach ($createdUserIds as $uid) {
        $uMod->delete((int) $uid);
    }
    foreach ($createdProdIds as $pid) {
        $pMod->delete((int) $pid);
    }
}

echo "\n===========================================================================\n";
echo sprintf("  RINGKASAN: %d PASS, %d FAIL (Total %d kasus uji)\n", $passed, $failed, $passed + $failed);
echo "===========================================================================\n";

exit($failed > 0 ? 1 : 0);
