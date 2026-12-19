<?php

/**
 * Proses hapus data pengguna atau produk (Delete).
 *
 * Hanya menerima POST dari tombol Hapus, sehingga data tidak bisa
 * terhapus hanya karena seseorang membuka sebuah tautan.
 */

require __DIR__ . '/includes/init.php';

// Daftar tabel yang boleh dihapus datanya. Nama lain otomatis ditolak.
$modelTersedia = [
    'pengguna' => $pengguna,
    'produk'   => $produk,
];

$namaTabel = bersihkanTeks($_POST['table'] ?? '');
$id = ambilId($_POST['id'] ?? null);

if (!isset($modelTersedia[$namaTabel]) || $id === 0) {
    kembaliDenganPesan('error', 'Permintaan tidak valid', 'Gunakan tombol Hapus pada tabel untuk menghapus data.');
}

periksaToken();

if (!$modelTersedia[$namaTabel]->hapus($id)) {
    kembaliDenganPesan('error', 'Data tidak ditemukan', 'Data mungkin sudah dihapus sebelumnya.');
}

kembaliDenganPesan('success', 'Berhasil', "Data $namaTabel berhasil dihapus.");
