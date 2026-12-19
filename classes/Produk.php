<?php

/**
 * Mengelola data pada tabel produk.
 */
class Produk extends Model
{
    /** Nilai terbesar yang dapat disimpan kolom INT di MySQL. */
    private const ANGKA_MAKSIMAL = 2147483647;

    protected string $tabel = 'produk';
    protected string $kolomId = 'id_produk';

    /**
     * Mengambil dan membersihkan kolom milik produk dari input formulir.
     */
    public function bersihkan(array $input): array
    {
        return [
            'nama_produk' => bersihkanTeks($input['nama_produk'] ?? ''),
            'harga'       => bersihkanTeks($input['harga'] ?? ''),
            'stok'        => bersihkanTeks($input['stok'] ?? ''),
        ];
    }

    /**
     * Memeriksa nama produk, harga, dan stok.
     *
     * $idDiabaikan tidak dipakai karena nama produk boleh sama.
     */
    public function validasi(array $data, int $idDiabaikan = 0): array
    {
        $error = [];

        if ($data['nama_produk'] === '') {
            $error['nama_produk'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($data['nama_produk']) > 100) {
            $error['nama_produk'] = 'Nama produk maksimal 100 karakter.';
        }

        $errorHarga = $this->periksaAngka('Harga', $data['harga']);
        if ($errorHarga !== null) {
            $error['harga'] = $errorHarga;
        }

        $errorStok = $this->periksaAngka('Stok', $data['stok']);
        if ($errorStok !== null) {
            $error['stok'] = $errorStok;
        }

        return $error;
    }

    /**
     * Menyimpan produk baru.
     */
    public function tambah(array $data): void
    {
        $this->database->jalankan(
            'INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)',
            [$data['nama_produk'], (int) $data['harga'], (int) $data['stok']]
        );
    }

    /**
     * Memperbarui nama, harga, dan stok produk.
     */
    public function ubah(int $id, array $data): void
    {
        $this->database->jalankan(
            'UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?',
            [$data['nama_produk'], (int) $data['harga'], (int) $data['stok'], $id]
        );
    }

    /**
     * Memeriksa angka bulat 0 atau lebih. Mengembalikan null jika benar.
     */
    private function periksaAngka(string $label, string $nilai): ?string
    {
        if ($nilai === '') {
            return "$label wajib diisi.";
        }

        if (!preg_match('/^-?[0-9]+$/', $nilai)) {
            return "$label harus berupa angka bulat, tanpa titik atau huruf.";
        }

        if ((int) $nilai < 0) {
            return "$label tidak boleh negatif.";
        }

        if ((int) $nilai > self::ANGKA_MAKSIMAL) {
            return "$label terlalu besar.";
        }

        return null;
    }
}
