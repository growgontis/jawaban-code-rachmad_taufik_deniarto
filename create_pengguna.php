<?php

/**
 * Halaman tambah pengguna (Create).
 */

require __DIR__ . '/includes/init.php';

$data = ['nama' => '', 'email' => ''];
$errorForm = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    periksaToken();

    $data = $pengguna->bersihkan($_POST);
    $errorForm = $pengguna->validasi($data);

    if ($errorForm === []) {
        $pengguna->tambah($data);
        kembaliDenganPesan('success', 'Berhasil', 'Data pengguna berhasil ditambahkan.');
    }
}

$judulHalaman = 'Tambah pengguna';
require __DIR__ . '/includes/form_pengguna.php';
