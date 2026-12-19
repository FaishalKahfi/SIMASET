# SIMASET — Sistem Manajemen Multi-Tabel Sederhana

Aplikasi web manajemen data multi-tabel (**Pengguna** dan **Produk/Aset**) berbasis **PHP 8 Native** (OOP & Pemrograman Terstruktur) dan **MySQL/MariaDB** dengan antarmuka responsif **Bootstrap 5.3** serta notifikasi dan konfirmasi interaktif **SweetAlert2 v11**.

Dikembangkan untuk Tugas Praktik Demonstrasi **Sertifikasi BNSP Skema Pemrogram Muda** (`003/Dok.SKM-03/UNIP-2025`, TUK Universitas IPWIJA).

---

## Ringkasan Fitur

| Modul | Route Utama | Kemampuan Utama |
| :--- | :--- | :--- |
| **Dashboard** | `public/index.php` | 4 kartu KPI *real-time* (Total Pengguna, Total Produk, Total Unit Stok, Estimasi Nilai Aset), tab filter data, pencarian cepat, dan *Empty State*. |
| **Manajemen Pengguna** | `public/pengguna.php` | CRUD penuh (Daftar, Tambah, Detail, Edit, Hapus), avatar inisial, pengurutan kolom (*sorting*), validasi format email & pencegahan email duplikat (*case-insensitive* + `UNIQUE`). |
| **Manajemen Produk** | `public/produk.php` | CRUD penuh (Daftar, Tambah, Detail, Edit, Hapus), format mata uang Rupiah, kalkulasi Total Nilai Persediaan (`harga × stok`), filter & badge status stok (*Tersedia*, *Menipis*, *Habis*), validasi numerik bulat `>= 0`. |
| **Hapus Terpusat & Keamanan** | `public/delete.php` | Hanya menerima `POST` + **CSRF Token** + *whitelist* tabel & tujuan redirect, dengan konfirmasi **SweetAlert2** (tanpa `alert()`/`confirm()` bawaan). |

### Lapisan Keamanan & Kualitas
- **Anti SQL Injection:** 100% query DML menggunakan **PDO Prepared Statements** (`PDO::ATTR_EMULATE_PREPARES => false`).
- **Anti CSRF:** Token acak 64-heksadesimal (`random_bytes(32)`) diverifikasi dengan `hash_equals()` di setiap form Create, Update, dan Delete.
- **Anti XSS:** Seluruh output teks pada view disanitasi melalui helper `e()` (`htmlspecialchars` UTF-8).
- **Validasi Berlapis:** Validasi *client-side* (HTML5 & Bootstrap 5), *server-side* (`Validator`), hingga constraint MySQL (`PRIMARY KEY`, `NOT NULL`, `UNIQUE`, `CHECK >= 0`).
- **Responsif & Cepat:** Teruji 0 *horizontal overflow* di Desktop (`1440×900`), Tablet (`768×1024`), dan Smartphone (`375×812`) dengan waktu eksekusi query CRUD `< 1 detik` (rata-rata ~1,5 ms).

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.1+ Native (OOP + Pemrograman Terstruktur, `strict_types=1`)
- **Database:** MySQL 8.0+ / MariaDB 10.4+ (`PDO` & `pdo_mysql`, engine `InnoDB`, charset `utf8mb4`)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript, **Bootstrap 5.3**, **Bootstrap Icons**, **SweetAlert2 v11**

---

## Prasyarat

- **PHP 8.1+** dengan ekstensi `pdo_mysql`, `mbstring`, dan `json` aktif
- **MySQL 8.0+** atau **MariaDB 10.4+** (disarankan menggunakan **Laragon**)
- Browser modern (Chrome, Edge, atau Firefox)

---

## Panduan Instalasi & Menjalankan Aplikasi

### 1. Clone Repositori
```powershell
git clone https://github.com/FaishalKahfi/SIMASET.git
cd SIMASET
```

### 2. Buat & Isi Database MySQL
1. Aktifkan layanan **MySQL** (misalnya melalui Laragon).
2. Impor file SQL berikut secara berurutan lewat **phpMyAdmin**, **HeidiSQL**, atau terminal MySQL:
   - `database/simaset.sql` — membuat database `simaset` beserta tabel `pengguna` & `produk` lengkap dengan constraint (`PK`, `UNIQUE`, `CHECK >= 0`).
   - `database/seed.sql` — mengisi 5 data contoh pengguna dan 5 data contoh produk.

### 3. Konfigurasi Koneksi Database
1. Salin `app/config/database.example.php` menjadi `app/config/database.local.php`:
   ```powershell
   Copy-Item app/config/database.example.php app/config/database.local.php
   ```
2. Sesuaikan `host`, `port`, `database`, `username`, dan `password` di `app/config/database.local.php` sesuai MySQL lokal Anda. *(File ini terdaftar di `.gitignore` sehingga tidak ikut ter-commit).*
3. Pastikan koneksi berhasil:
   ```powershell
   php tests/test_db_connection.php
   ```

### 4. Jalankan Aplikasi

**Opsi A — PHP Built-in Server (Tercepat):**
```powershell
php -S 127.0.0.1:8088 -t public
```
Buka browser ke `http://127.0.0.1:8088/index.php`.

**Opsi B — Laragon (Apache / Nginx):**
1. Tempatkan folder `SIMASET` di `C:\laragon\www\SIMASET` dan jalankan layanan Apache/Nginx + MySQL.
2. Akses `http://localhost/SIMASET/public/index.php` (atau `http://simaset.test/` jika memakai Virtual Host dengan document root ke folder `public/`).

> **Catatan:** Sesuai ruang lingkup aplikasi (2 tabel: `pengguna` dan `produk`), sistem berjalan langsung pada mode kerja **Admin lokal** tanpa halaman login terpisah.

---

## Struktur Folder Aplikasi

```text
SIMASET/
├── app/                                 # Inti aplikasi (tidak dapat diakses langsung via HTTP)
│   ├── .htaccess                        # Memblokir akses HTTP langsung ke folder app/
│   ├── config/
│   │   ├── app.php                      # Bootstrap aplikasi, session, autoload, security headers
│   │   ├── database.example.php         # Template konfigurasi koneksi database (aman untuk Git)
│   │   └── database.local.php           # Kredensial lokal (dibuat manual, diabaikan .gitignore)
│   ├── core/
│   │   ├── Csrf.php                     # Generator & verifikator token CSRF (OOP)
│   │   ├── Database.php                 # Singleton PDO Prepared Statements + timer query (OOP)
│   │   ├── Flash.php                    # Session flash message untuk popup SweetAlert2 (OOP)
│   │   ├── Validator.php                # Sanitasi & validasi input server-side (OOP)
│   │   └── helpers.php                  # Fungsi utilitas terstruktur (e, formatRupiah, renderView, dll.)
│   ├── models/
│   │   ├── Pengguna.php                 # Model CRUD & cek email unik tabel pengguna (OOP)
│   │   └── Produk.php                   # Model CRUD & agregasi stok/aset tabel produk (OOP)
│   ├── controllers/
│   │   ├── PenggunaController.php       # Logika bisnis & error handling CRUD Pengguna (OOP)
│   │   └── ProdukController.php         # Logika bisnis & error handling CRUD Produk (OOP)
│   └── views/
│       ├── layouts/
│       │   ├── header.php               # Layout utama: Sidebar responsif, Topbar, Bootstrap 5
│       │   └── footer.php               # Footer & integrasi script SweetAlert2
│       ├── dashboard/
│       │   └── index.php                # Tampilan Dashboard (KPI + ringkasan tabel)
│       ├── pengguna/
│       │   ├── index.php                # Daftar pengguna & Empty State
│       │   ├── form.php                 # Form tambah/edit pengguna + pesan validasi
│       │   └── detail.php               # Rincian data pengguna
│       └── produk/
│           ├── index.php                # Daftar produk, filter status stok & Empty State
│           ├── form.php                 # Form tambah/edit produk + pratinjau nilai persediaan
│           └── detail.php               # Rincian data produk & total nilai persediaan
├── database/
│   ├── .htaccess                        # Memblokir akses HTTP langsung ke file .sql
│   ├── simaset.sql                      # Skema DDL database `simaset` (tabel & constraint)
│   └── seed.sql                         # 5 data contoh Pengguna & 5 data contoh Produk
├── public/                              # Document root (entry point yang diakses browser)
│   ├── assets/
│   │   ├── css/style.css                # Styling antarmuka & token desain Bootstrap 5
│   │   ├── js/app.js                    # Konfirmasi SweetAlert2, search, sorting, filter stok
│   │   └── images/
│   │       ├── logo-ipwija.jpg          # Logo instansi
│   │       └── logo-simaset.svg         # Logo vektor aplikasi SIMASET
│   ├── index.php                        # Halaman utama (Dashboard)
│   ├── pengguna.php                     # Daftar pengguna
│   ├── create_pengguna.php              # Tambah pengguna
│   ├── detail_pengguna.php              # Detail pengguna
│   ├── update_pengguna.php              # Edit pengguna
│   ├── produk.php                       # Daftar produk
│   ├── create_produk.php                # Tambah produk
│   ├── detail_produk.php                # Detail produk
│   ├── update_produk.php                # Edit produk
│   └── delete.php                       # Endpoint hapus terpusat (POST + CSRF)
├── tests/
│   ├── test_db_connection.php           # Verifikasi koneksi PDO, struktur tabel & CHECK constraint
│   └── run_tests.php                    # 24 kasus uji otomatis (CRUD, Validasi, Keamanan, Kinerja)
├── .gitignore                           # Pengecualian kredensial lokal & file sementara
└── README.md                            # Panduan instalasi & struktur proyek
```

---

## Menjalankan Pengujian Otomatis

1. **Verifikasi Koneksi & Struktur Database:**
   ```powershell
   php tests/test_db_connection.php
   ```
2. **Jalankan Suite Pengujian Lengkap (24 Kasus Uji):**
   ```powershell
   php tests/run_tests.php
   ```
   Mencakup pengujian CRUD Pengguna & Produk, validasi input (kosong, format email, duplikat, non-angka, negatif), keamanan (SQL Injection, CSRF, ID tidak valid, XSS escaping), *Empty State*, serta pengukuran kinerja query (`< 1000 ms`). Seluruh data uji sementara otomatis dibersihkan di akhir eksekusi.
