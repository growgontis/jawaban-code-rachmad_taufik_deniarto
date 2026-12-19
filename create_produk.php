<?php

/**
 * Halaman tambah produk (Create).
 */

require __DIR__ . '/includes/init.php';

$data = ['nama_produk' => '', 'harga' => '', 'stok' => ''];
$errorForm = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    periksaToken();

    $data = $produk->bersihkan($_POST);
    $errorForm = $produk->validasi($data);

    if ($errorForm === []) {
        $produk->tambah($data);
        kembaliDenganPesan('success', 'Berhasil', 'Data produk berhasil ditambahkan.');
    }
}

$judulHalaman = 'Tambah produk';
require __DIR__ . '/includes/form_produk.php';
