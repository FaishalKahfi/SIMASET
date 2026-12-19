# SIMASET — Sistem Manajemen Multi-Tabel Sederhana

Aplikasi web manajemen data multi-tabel (**Pengguna** dan **Produk**) berbasis **PHP Native** dan **MySQL/MariaDB** dengan antarmuka responsif **Bootstrap 5** serta notifikasi dan konfirmasi interaktif **SweetAlert2**.

Proyek ini dikembangkan untuk memenuhi Tugas Praktik Demonstrasi **Sertifikasi BNSP Skema Pemrogram Muda** (`003/Dok.SKM-03/UNIP-2025`, TUK Universitas IPWIJA) berdasarkan `Dokumen Kebutuhan Perangkat Lunak.pdf` (SRS) dan `TPD_MUK Pemrogram Muda.pdf`.

---

## Fitur Utama

1. **Dashboard Ringkas (`index.php`)**:
   - Menampilkan KPI total pengguna, total produk, total unit stok, dan estimasi nilai aset.
   - Menampilkan tabel Pengguna dan Produk dengan pencarian cepat, tombol aksi, serta *Empty State*.
2. **Manajemen Pengguna (`pengguna.php`)**:
   - CRUD lengkap (Lihat daftar, Tambah, Lihat detail, Edit, Hapus).
   - Validasi kolom wajib, format email, dan pencegahan email duplikat (case-insensitive & constraint `UNIQUE`).
3. **Manajemen Produk (`produk.php`)**:
   - CRUD lengkap (Lihat daftar, Tambah, Lihat detail, Edit, Hapus).
   - Validasi nama produk, harga angka bulat non-negatif (`>= 0`), dan stok angka bulat non-negatif (`>= 0`), dilengkapi format Rupiah dan badge status stok (*Tersedia*, *Menipis*, *Habis*).
4. **Keamanan & Interaksi**:
   - 100% query DML CRUD menggunakan **PDO Prepared Statements** (`ATTR_EMULATE_PREPARES => false`) untuk mencegah SQL Injection.
   - Perlindungan **CSRF Token** pada seluruh operasi Create, Update, dan Delete.
   - Sanitasi output dengan `htmlspecialchars()` untuk mencegah XSS.
   - Proteksi akses langsung `delete.php` dan penanganan parameter ID tidak valid / data tidak ditemukan.
   - Seluruh notifikasi sukses/gagal dan konfirmasi penghapusan menggunakan **SweetAlert2** (tanpa `alert()`/`confirm()` bawaan).

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.x Native (Pemrograman Berorientasi Objek & Pemrograman Terstruktur)
- **Database:** MySQL / MariaDB (via ekstensi PHP `PDO` & `pdo_mysql`)
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla), **Bootstrap 5.3**, **Bootstrap Icons**
- **Notifikasi:** **SweetAlert2 v11**

---

## Persyaratan Instalasi

- PHP 8.1 atau lebih baru (dengan ekstensi `pdo_mysql`, `mbstring`, `json` aktif)
- MySQL 8.0+ atau MariaDB 10.4+ (disarankan menggunakan **Laragon**)
- Browser modern (Chrome, Edge, atau Firefox)

---

## Cara Membuat Database

1. Jalankan layanan **MySQL** melalui Laragon (atau server MySQL lokal Anda).
2. Buka **phpMyAdmin** / HeidiSQL / terminal MySQL, lalu impor file skema berikut secara berurutan:
   - `database/simaset.sql` (membuat database `simaset`, tabel `pengguna`, dan tabel `produk` beserta constraint `PRIMARY KEY`, `UNIQUE`, dan `CHECK`)
   - `database/seed.sql` (mengisi 5 data contoh pengguna dan 5 data contoh produk)

---

## Cara Konfigurasi Koneksi Database

1. Salin file template `app/config/database.example.php` menjadi `app/config/database.local.php`.
2. Sesuaikan nilai `host`, `port`, `database`, `username`, dan `password` pada `app/config/database.local.php` sesuai konfigurasi MySQL lokal Anda.
3. File `app/config/database.local.php` sudah terdaftar di `.gitignore` sehingga kredensial lokal tidak masuk ke Git.
4. Uji koneksi tanpa membocorkan password melalui terminal:
   ```powershell
   php tests/test_db_connection.php
   ```

---

## Cara Menjalankan Aplikasi

### Opsi 1 — Menggunakan Laragon (Disarankan saat Demonstrasi)
1. Salin atau tempatkan folder `SIMASET` ke direktori `C:\laragon\www\SIMASET` (atau arahkan Virtual Host Laragon ke folder `SIMASET/public`).
2. Pastikan service **Apache/Nginx** dan **MySQL** pada Laragon dalam keadaan aktif (*Started*).
3. Akses melalui browser:
   - Jika memakai folder default Laragon: `http://localhost/SIMASET/public/index.php`
   - Jika memakai Virtual Host dengan root `public/`: `http://simaset.test/`

### Opsi 2 — Menggunakan PHP Built-in Server (Cepat di Direktori Workspace)
Jalankan perintah berikut dari dalam folder `SIMASET`:
```powershell
php -S 127.0.0.1:8088 -t public
```
Lalu buka browser ke `http://127.0.0.1:8088/index.php`.

> **Catatan Akses Aplikasi:** Sesuai ruang lingkup SRS (hanya tabel `pengguna` dan `produk`), aplikasi berjalan langsung dalam mode kerja **Admin lokal** tanpa halaman login terpisah.

---

## Struktur Folder

```text
SIMASET/
├── app/
│   ├── config/
│   │   ├── app.php                  # Bootstrap aplikasi, session, security headers
│   │   ├── database.example.php     # Template konfigurasi database (aman untuk Git)
│   │   └── database.local.php       # Kredensial lokal (masuk .gitignore)
│   ├── core/
│   │   ├── Csrf.php                 # Generator & validator CSRF token (OOP)
│   │   ├── Database.php             # Singleton PDO Prepared Statements + timer query (OOP)
│   │   ├── Flash.php                # Session flash message untuk SweetAlert2 (OOP)
│   │   ├── Validator.php            # Validasi & sanitasi input server-side (OOP)
│   │   └── helpers.php              # Fungsi utilitas terstruktur (e, formatRupiah, renderView, dll.)
│   ├── models/
│   │   ├── Pengguna.php             # Model CRUD tabel pengguna (OOP)
│   │   └── Produk.php               # Model CRUD tabel produk (OOP)
│   ├── controllers/
│   │   ├── PenggunaController.php   # Controller alur CRUD Pengguna (OOP)
│   │   └── ProdukController.php     # Controller alur CRUD Produk (OOP)
│   └── views/
│       ├── layouts/                 # header.php (Sidebar + Topbar) & footer.php (SweetAlert2)
│       ├── dashboard/               # index.php (KPI + tabel Pengguna & Produk)
│       ├── pengguna/                # index.php, form.php, detail.php
│       └── produk/                  # index.php, form.php, detail.php
├── public/
│   ├── assets/
│   │   ├── css/style.css            # Design system tokens (Bootstrap 5 companion)
│   │   ├── js/app.js                # SweetAlert2, loading state, validasi, search tabel
│   │   └── images/logo-ipwija.jpg  # Logo vektor SIMASET
│   ├── index.php                    # Halaman utama (Dashboard)
│   ├── pengguna.php                 # Daftar pengguna
│   ├── create_pengguna.php          # Form tambah pengguna
│   ├── detail_pengguna.php          # Detail pengguna
│   ├── update_pengguna.php          # Form edit pengguna
│   ├── produk.php                   # Daftar produk
│   ├── create_produk.php            # Form tambah produk
│   ├── detail_produk.php            # Detail produk
│   ├── update_produk.php            # Form edit produk
│   └── delete.php                   # Endpoint hapus terpusat (POST + CSRF)
├── database/
│   ├── simaset.sql                  # Skema DDL database & tabel
│   └── seed.sql                     # Data contoh awal
├── documentation/
│   ├── requirements/                # analisis-kebutuhan.md
│   ├── flowchart/                   # flowchart-sistem.drawio, flowchart-crud-pengguna.drawio, flowchart-crud-produk.drawio
│   ├── uml/                         # use-case-diagram.drawio, activity-diagram-*.drawio, class-diagram.drawio
│   ├── erd/                         # erd-simaset.drawio
│   ├── lrs/                         # lrs-simaset.drawio
│   └── testing/                     # laporan-pengujian.md
├── paper/
│   ├── DOKUMEN FLOWCHART DAN UML.docx
│   ├── DOKUMEN SPESIFIKASI ERD DAN LRS.docx
│   ├── DOKUMEN SKEMA PENGUJIAN.docx
│   └── DOKUMEN HASIL PENGUJIAN PROGRAM.docx
├── tests/
│   ├── test_db_connection.php       # Uji koneksi & integritas database
│   └── run_tests.php                # Suite 24 pengujian otomatis (CRUD, Validasi, Keamanan, Kinerja)
├── .gitignore
├── README.md
└── FINAL_REPORT.md
```

---

## Cara Menjalankan Pengujian

1. **Verifikasi Koneksi & Struktur Database:**
   ```powershell
   php tests/test_db_connection.php
   ```
2. **Jalankan Suite Pengujian Otomatis (CRUD, Validasi, SQLi, CSRF, XSS, Empty State, Kinerja):**
   ```powershell
   php tests/run_tests.php
   ```
   Seluruh data sementara yang dibuat selama pengujian akan dibersihkan otomatis di akhir eksekusi.
3. Lihat hasil pengujian lengkap (termasuk pengujian browser aktual pada Desktop, Tablet, dan Smartphone) pada `documentation/testing/laporan-pengujian.md`.
