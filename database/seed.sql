-- ============================================================================
-- SIMASET — Database Seeder (Data Contoh Awal)
-- Gunakan INSERT IGNORE agar aman dijalankan ulang tanpa error duplikasi email
-- ============================================================================

USE `simaset`;

-- Data contoh Pengguna
INSERT IGNORE INTO `pengguna` (`nama`, `email`) VALUES
('Andi Pratama', 'andi.pratama@ipwija.ac.id'),
('Siti Rahmawati', 'siti.rahmawati@ipwija.ac.id'),
('Budi Hartono', 'budi.hartono@ipwija.ac.id'),
('Dewi Lestari', 'dewi.lestari@ipwija.ac.id'),
('Rizky Maulana', 'rizky.maulana@ipwija.ac.id');

-- Data contoh Produk (hanya sisipkan jika tabel produk masih kosong)
INSERT INTO `produk` (`nama_produk`, `harga`, `stok`)
SELECT * FROM (
    SELECT 'Laptop Lenovo ThinkPad X1' AS nama_produk, 14500000 AS harga, 8 AS stok
    UNION ALL SELECT 'Monitor Dell UltraSharp 24 Inch', 3250000, 15
    UNION ALL SELECT 'Keyboard Mekanikal Keychron K2', 1150000, 22
    UNION ALL SELECT 'Mouse Wireless Logitech MX Master 3S', 1490000, 12
    UNION ALL SELECT 'Proyektor Epson EB-X500', 6800000, 4
) AS seed_data
WHERE NOT EXISTS (SELECT 1 FROM `produk` LIMIT 1);
