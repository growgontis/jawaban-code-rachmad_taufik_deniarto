<?php

/**
 * Konfigurasi koneksi database.
 *
 * Nilai bawaan cocok untuk Laragon/XAMPP (user root tanpa password).
 * Jika komputer memakai pengaturan lain, buat file database.local.php
 * di folder ini yang mengembalikan array berisi nilai yang berbeda saja.
 */

$konfigurasi = [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'database' => 'simaset',
    'username' => 'root',
    'password' => '',
];

$fileLokal = __DIR__ . '/database.local.php';

if (is_file($fileLokal)) {
    $konfigurasi = array_merge($konfigurasi, require $fileLokal);
}

return $konfigurasi;
