<?php
/**
 * Kelas Database (Singleton PDO Wrapper) — SIMASET.
 *
 * Bertanggung jawab mengelola koneksi tunggal PDO ke MySQL/MariaDB,
 * mengeksekusi seluruh query menggunakan Prepared Statements asli
 * (ATTR_EMULATE_PREPARES => false) untuk mencegah SQL Injection (NFR-I.6),
 * serta mengukur waktu eksekusi query terakhir untuk verifikasi kinerja (NFR-I.9).
 */

declare(strict_types=1);

class Database
{
    /** @var Database|null Instance tunggal Database (Singleton) */
    private static ?Database $instance = null;

    /** @var PDO Objek koneksi PDO aktif */
    private PDO $connection;

    /** @var float Waktu eksekusi query terakhir dalam milidetik */
    private float $lastQueryTimeMs = 0.0;

    /**
     * Konstruktor privat untuk membangun koneksi PDO dengan konfigurasi aman.
     *
     * @param array<string, mixed> $config Konfigurasi host, port, database, username, password, charset
     * @throws RuntimeException Jika koneksi database gagal (tanpa membocorkan kredensial)
     */
    private function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            (string) ($config['host'] ?? 'localhost'),
            (int) ($config['port'] ?? 3306),
            (string) ($config['database'] ?? 'simaset'),
            (string) ($config['charset'] ?? 'utf8mb4')
        );

        try {
            $this->connection = new PDO(
                $dsn,
                (string) ($config['username'] ?? 'root'),
                (string) ($config['password'] ?? ''),
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            error_log('[SIMASET DB ERROR] Gagal menghubungkan ke database: ' . $e->getMessage());
            throw new RuntimeException('Koneksi ke database gagal. Pastikan layanan MySQL aktif dan konfigurasi sudah benar.');
        }
    }

    /**
     * Mengambil atau membuat instance tunggal Database.
     *
     * @param array<string, mixed> $config Konfigurasi database
     * @return Database
     */
    public static function getInstance(array $config): Database
    {
        if (self::$instance === null) {
            self::$instance = new self($config);
        }

        return self::$instance;
    }

    /**
     * Mereset instance Singleton (berguna saat pengujian unit).
     */
    public static function resetInstance(): void
    {
        self::$instance = null;
    }

    /**
     * Mengembalikan objek PDO mentah jika diperlukan (misal untuk lastInsertId).
     *
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Mengeksekusi query SQL menggunakan Prepared Statement dan mencatat durasinya.
     *
     * @param string              $sql    Statement SQL berparameter (? atau :named)
     * @param array<int|string, mixed> $params Nilai parameter yang di-bind
     * @return PDOStatement
     */
    public function executeQuery(string $sql, array $params = []): PDOStatement
    {
        $start = microtime(true);
        $stmt  = $this->connection->prepare($sql);
        $stmt->execute($params);
        $this->lastQueryTimeMs = round((microtime(true) - $start) * 1000, 3);

        return $stmt;
    }

    /**
     * Mengambil durasi eksekusi query terakhir dalam milidetik.
     *
     * @return float
     */
    public function getLastQueryTimeMs(): float
    {
        return $this->lastQueryTimeMs;
    }
}
