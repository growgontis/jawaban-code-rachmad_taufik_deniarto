# SIMASET

Sistem Manajemen Multi-Tabel Sederhana: aplikasi web untuk melihat, menambah, mengubah, dan menghapus data **pengguna** dan **produk**.

Dibuat dengan PHP (OOP dan PDO), MySQL/MariaDB, Bootstrap 5, dan SweetAlert2.

## Kebutuhan

- PHP 8.1 atau lebih baru, dengan ekstensi `pdo_mysql` dan `mbstring`
- MySQL 5.7+ atau MariaDB 10.4+
- Koneksi internet, karena Bootstrap dan SweetAlert2 dimuat dari CDN

## Cara menjalankan (Laragon atau XAMPP)

1. Salin folder ini ke `laragon/www/simaset` atau `xampp/htdocs/simaset`.
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin, pilih **Import**, lalu pilih `database/simaset.sql`. Database `simaset` dibuat otomatis.
4. Buka `http://localhost/simaset`.

Tanpa Apache juga bisa: nyalakan MySQL/MariaDB, impor `database/simaset.sql`, lalu jalankan `php -S localhost:8000` dari folder ini dan buka `http://localhost:8000`. Cara ini hanya untuk komputer sendiri, karena `.htaccess` tidak dibaca.

Pengaturan bawaan: host `127.0.0.1`, port `3306`, user `root`, tanpa password. Jika berbeda, buat `config/database.local.php` berisi nilai yang berbeda saja:

```php
<?php

return ['port' => 3307, 'password' => 'isi-password'];
```

File itu khusus untuk satu komputer dan tidak ikut ke Git. Kalau folder disalin dari komputer lain dan file itu ikut terbawa, hapus dulu.

## Struktur folder

| Lokasi | Isi |
| --- | --- |
| `index.php` | Tabel pengguna dan produk (Read) |
| `create_*.php` | Tambah data (Create) |
| `update_*.php` | Ubah data (Update) |
| `delete.php` | Hapus data (Delete) |
| `config/` | Pengaturan koneksi database |
| `classes/` | `Database` (koneksi PDO), `Model` (kelas induk), `Pengguna`, `Produk` |
| `includes/` | Persiapan awal, fungsi bantu, header, footer, dan formulir |
| `assets/` | CSS dan JavaScript |
| `database/` | Struktur database |
| `tests/` | Uji unit |

## Keamanan

- **SQL Injection**: semua query memakai prepared statement PDO.
- **XSS**: semua data ditampilkan lewat `htmlspecialchars()`.
- **CSRF**: setiap formulir membawa token yang dicocokkan di server.
- **Validasi**: input selalu diperiksa di server, dan `delete.php` hanya menerima POST.
- **Session**: cookie HttpOnly + SameSite=Lax, dan ID session asing ditolak (`use_strict_mode`).
- **Header**: Content-Security-Policy, X-Frame-Options, X-Content-Type-Options, Referrer-Policy.
- **File CDN**: diperiksa dengan `integrity` (Subresource Integrity).
- **Folder internal**: di Apache, `.htaccess` menutup akses langsung ke `config/`, `classes/`, `includes/`, `database/`, dan `tests/`.

## Uji unit

```bash
php tests/uji_unit.php
```

Pengujian memakai tabel sementara, jadi data asli tidak berubah. Database harus sudah diimpor, dan user database perlu hak `CREATE TEMPORARY TABLES` (user `root` sudah punya). Uji unit hanya bisa dijalankan dari terminal, tidak lewat browser.
# jawaban-code-rachmad_taufik_deniarto
