<?php

/**
 * Halaman ubah produk (Update). Contoh alamat: update_produk.php?id=1
 */

require __DIR__ . '/includes/init.php';

$id = ambilId($_GET['id'] ?? null);
$data = $produk->cari($id);
$errorForm = [];

if ($data === null) {
    kembaliDenganPesan('error', 'Data tidak ditemukan', 'Produk yang ingin diubah tidak ada.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    periksaToken();

    $data = $produk->bersihkan($_POST);
    $errorForm = $produk->validasi($data, $id);

    if ($errorForm === []) {
        $produk->ubah($id, $data);
        kembaliDenganPesan('success', 'Berhasil', 'Data produk berhasil diperbarui.');
    }
}

$judulHalaman = 'Ubah produk';
require __DIR__ . '/includes/form_produk.php';
