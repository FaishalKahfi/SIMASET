-- ============================================================================
-- SIMASET — Sistem Manajemen Multi-Tabel Sederhana
-- Database Schema (DDL) sesuai SRS Bab 5 & TPD MUK Pemrogram Muda
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `simaset`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `simaset`;

-- ----------------------------------------------------------------------------
-- Tabel 1: pengguna (FR-U.5)
-- Atribut: id_pengguna (PK, AI), nama (VARCHAR 100), email (VARCHAR 100, UNIQUE)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pengguna` (
    `id_pengguna` INT NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_pengguna`),
    UNIQUE KEY `uq_pengguna_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel 2: produk (FR-P.5 / SRS: FR-U.5)
-- Atribut: id_produk (PK, AI), nama_produk (VARCHAR 100), harga (INT >= 0), stok (INT >= 0)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `produk` (
    `id_produk` INT NOT NULL AUTO_INCREMENT,
    `nama_produk` VARCHAR(100) NOT NULL,
    `harga` INT NOT NULL,
    `stok` INT NOT NULL,
    PRIMARY KEY (`id_produk`),
    CONSTRAINT `chk_produk_harga` CHECK (`harga` >= 0),
    CONSTRAINT `chk_produk_stok` CHECK (`stok` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
