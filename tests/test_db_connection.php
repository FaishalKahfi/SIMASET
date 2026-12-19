<?php
/**
 * Pengujian Koneksi Database SIMASET (Tanpa Membocorkan Kredensial).
 *
 * Memverifikasi koneksi PDO MySQL, keberadaan database `simaset`,
 * struktur tabel `pengguna` dan `produk`, serta constraint integritas data.
 */

declare(strict_types=1);

$localConfig = __DIR__ . '/../app/config/database.local.php';
$exampleConfig = __DIR__ . '/../app/config/database.example.php';
$config = file_exists($localConfig) ? require $localConfig : require $exampleConfig;

echo "=== VERIFIKASI KONEKSI DATABASE SIMASET ===\n";
echo "Host     : {$config['host']}:{$config['port']}\n";
echo "Database : {$config['database']}\n";
echo "Username : {$config['username']}\n";
echo "Password : [TERSEMBUNYI]\n\n";

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );

    $start = microtime(true);
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $elapsedMs = round((microtime(true) - $start) * 1000, 2);

    echo "[PASS] Koneksi PDO MySQL berhasil ({$elapsedMs} ms)\n";
    echo "[INFO] Versi MySQL Server: " . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . "\n";

    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo "[INFO] Tabel ditemukan: " . implode(', ', $tables) . "\n";

    foreach (['pengguna', 'produk'] as $table) {
        if (!in_array($table, $tables, true)) {
            echo "[FAIL] Tabel `{$table}` tidak ditemukan!\n";
            exit(1);
        }
        $count = (int) $pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
        echo "[PASS] Tabel `{$table}` tersedia ({$count} baris data)\n";
    }

    // Verifikasi struktur kolom
    $penggunaCols = $pdo->query('DESCRIBE `pengguna`')->fetchAll();
    $produkCols   = $pdo->query('DESCRIBE `produk`')->fetchAll();

    echo "\nStruktur tabel `pengguna`:\n";
    foreach ($penggunaCols as $col) {
        echo "  - {$col['Field']} ({$col['Type']}) Null={$col['Null']} Key={$col['Key']} Extra={$col['Extra']}\n";
    }

    echo "\nStruktur tabel `produk`:\n";
    foreach ($produkCols as $col) {
        echo "  - {$col['Field']} ({$col['Type']}) Null={$col['Null']} Key={$col['Key']} Extra={$col['Extra']}\n";
    }

    // Verifikasi constraint CHECK di level database
    echo "\nVerifikasi Constraint Integritas Database:\n";
    try {
        $stmt = $pdo->prepare('INSERT INTO `produk` (`nama_produk`, `harga`, `stok`) VALUES (?, ?, ?)');
        $stmt->execute(['__test_negatif__', -100, 1]);
        // Jika tidak error (misal MySQL lama tanpa enforcement CHECK), hapus baris tes
        $pdo->prepare('DELETE FROM `produk` WHERE `nama_produk` = ?')->execute(['__test_negatif__']);
        echo "[WARN] MySQL tidak menegakkan CHECK constraint (validasi dijaga penuh di lapisan PHP).\n";
    } catch (PDOException $e) {
        echo "[PASS] CHECK constraint `harga >= 0` ditegakkan langsung oleh MySQL.\n";
    }

    echo "\n=== SEMUA VERIFIKASI DATABASE SELESAI ===\n";
} catch (Throwable $e) {
    echo "[FAIL] Koneksi database gagal: " . $e->getMessage() . "\n";
    exit(1);
}
