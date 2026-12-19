<?php

/**
 * Halaman ubah pengguna (Update). Contoh alamat: update_pengguna.php?id=1
 */

require __DIR__ . '/includes/init.php';

$id = ambilId($_GET['id'] ?? null);
$data = $pengguna->cari($id);
$errorForm = [];

if ($data === null) {
    kembaliDenganPesan('error', 'Data tidak ditemukan', 'Pengguna yang ingin diubah tidak ada.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    periksaToken();

    $data = $pengguna->bersihkan($_POST);
    $errorForm = $pengguna->validasi($data, $id);

    if ($errorForm === []) {
        $pengguna->ubah($id, $data);
        kembaliDenganPesan('success', 'Berhasil', 'Data pengguna berhasil diperbarui.');
    }
}

$judulHalaman = 'Ubah pengguna';
require __DIR__ . '/includes/form_pengguna.php';
