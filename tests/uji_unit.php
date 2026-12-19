<?php

/**
 * Pengujian unit untuk class Pengguna, Produk, dan fungsi bantu.
 *
 * Cara menjalankan: php tests/uji_unit.php
 * Pengujian memakai tabel sementara (TEMPORARY), jadi data asli tidak berubah.
 */

// Hanya boleh dijalankan dari terminal, bukan dibuka lewat browser.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../includes/functions.php';

foreach (['Database', 'Model', 'Pengguna', 'Produk'] as $class) {
    require __DIR__ . "/../classes/$class.php";
}

$database = new Database(require __DIR__ . '/../config/database.php');

// Membuat tabel sementara dengan struktur yang sama persis dengan tabel asli.
foreach (['pengguna', 'produk'] as $tabel) {
    $struktur = $database->jalankan("SHOW CREATE TABLE $tabel")->fetch()['Create Table'];
    $database->jalankan(str_replace('CREATE TABLE', 'CREATE TEMPORARY TABLE', $struktur));
}

$pengguna = new Pengguna($database);
$produk = new Produk($database);
$jumlahGagal = 0;

/**
 * Mencetak hasil satu pengujian dan menghitung yang gagal.
 */
function periksa(string $nama, bool $berhasil): void
{
    global $jumlahGagal;

    echo ($berhasil ? '[LULUS] ' : '[GAGAL] ') . $nama . PHP_EOL;
    $jumlahGagal += $berhasil ? 0 : 1;
}

// Validasi pengguna
periksa('Nama kosong ditolak', isset($pengguna->validasi(['nama' => '', 'email' => 'a@b.id'])['nama']));
periksa('Nama 101 karakter ditolak', isset($pengguna->validasi(['nama' => str_repeat('a', 101), 'email' => 'a@b.id'])['nama']));
periksa('Email tanpa domain lengkap ditolak', isset($pengguna->validasi(['nama' => 'Wawan', 'email' => 'Wawan@ipwija'])['email']));
periksa('Data pengguna benar diterima', $pengguna->validasi(['nama' => 'Wawan', 'email' => 'Wawan@Ipwija.ac.id']) === []);

// CRUD pengguna
$pengguna->tambah(['nama' => 'Wawan', 'email' => 'Wawan@Ipwija.ac.id']);
$idPengguna = $pengguna->semua()[0]['id_pengguna'];
periksa('Pengguna baru tersimpan', $pengguna->cari($idPengguna)['nama'] === 'Wawan');
periksa('Email ganda ditolak', isset($pengguna->validasi(['nama' => 'Lain', 'email' => 'wawan@ipwija.ac.id'])['email']));
periksa('Email milik sendiri boleh saat ubah', $pengguna->validasi(['nama' => 'Budi', 'email' => 'Wawan@Ipwija.ac.id'], $idPengguna) === []);
$pengguna->ubah($idPengguna, ['nama' => 'Budi Santoso', 'email' => 'Wawan@Ipwija.ac.id']);
periksa('Nama pengguna berubah', $pengguna->cari($idPengguna)['nama'] === 'Budi Santoso');

// SQL Injection
$stringBerbahaya = "' OR '1'='1 -- ";
$pengguna->tambah(['nama' => $stringBerbahaya, 'email' => 'uji@ipwija.ac.id']);
periksa('String SQL Injection disimpan sebagai teks biasa', $pengguna->semua()[0]['nama'] === $stringBerbahaya);
periksa('Data lain tidak terpengaruh', $pengguna->cari($idPengguna)['nama'] === 'Budi Santoso');

periksa('Pengguna terhapus', $pengguna->hapus($idPengguna) && $pengguna->cari($idPengguna) === null);
periksa('Hapus ID yang tidak ada mengembalikan false', $pengguna->hapus(99999) === false);

// Validasi dan CRUD produk
$dataProduk = ['nama_produk' => 'Macbook Pro 1 Tb', 'harga' => '10000000', 'stok' => '5'];
periksa('Data produk benar diterima', $produk->validasi($dataProduk) === []);
periksa('Harga berupa teks ditolak', isset($produk->validasi(['harga' => 'Sepuluh Ribu'] + $dataProduk)['harga']));
periksa('Harga negatif ditolak', isset($produk->validasi(['harga' => '-1'] + $dataProduk)['harga']));
periksa('Harga melebihi batas INT ditolak', isset($produk->validasi(['harga' => '2147483648'] + $dataProduk)['harga']));
periksa('Stok -1 ditolak', isset($produk->validasi(['stok' => '-1'] + $dataProduk)['stok']));
periksa('Stok 0 diterima', $produk->validasi(['stok' => '0'] + $dataProduk) === []);
$produk->tambah($dataProduk);
periksa('Produk baru tersimpan', $produk->semua()[0]['harga'] === 10000000);

// Fungsi bantu
periksa('Spasi di ujung teks dibuang', bersihkanTeks("  Wawan \0") === 'Wawan');
periksa('Tag HTML diamankan saat tampil', e('<script>') === '&lt;script&gt;');
periksa('ID bukan angka menjadi 0', ambilId('abc') === 0 && ambilId('-5') === 0 && ambilId(null) === 0);

echo PHP_EOL . ($jumlahGagal === 0 ? 'Semua pengujian lulus.' : "$jumlahGagal pengujian gagal.") . PHP_EOL;
exit($jumlahGagal === 0 ? 0 : 1);
