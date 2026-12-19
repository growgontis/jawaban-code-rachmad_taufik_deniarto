<?php

/**
 * Mengelola data pada tabel pengguna.
 */
class Pengguna extends Model
{
    protected string $tabel = 'pengguna';
    protected string $kolomId = 'id_pengguna';

    /**
     * Mengambil dan membersihkan kolom milik pengguna dari input formulir.
     */
    public function bersihkan(array $input): array
    {
        return [
            'nama'  => bersihkanTeks($input['nama'] ?? ''),
            'email' => bersihkanTeks($input['email'] ?? ''),
        ];
    }

    /**
     * Memeriksa nama dan email.
     *
     * $idDiabaikan dipakai saat mengubah data, agar email milik pengguna
     * itu sendiri tidak dianggap sebagai email ganda.
     */
    public function validasi(array $data, int $idDiabaikan = 0): array
    {
        $error = [];

        if ($data['nama'] === '') {
            $error['nama'] = 'Nama wajib diisi.';
        } elseif (mb_strlen($data['nama']) > 100) {
            $error['nama'] = 'Nama maksimal 100 karakter.';
        }

        if ($data['email'] === '') {
            $error['email'] = 'Email wajib diisi.';
        } elseif (mb_strlen($data['email']) > 100) {
            $error['email'] = 'Email maksimal 100 karakter.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $error['email'] = 'Format email salah. Contoh: nama@ipwija.ac.id';
        } elseif ($this->emailSudahDipakai($data['email'], $idDiabaikan)) {
            $error['email'] = 'Email sudah dipakai pengguna lain.';
        }

        return $error;
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function tambah(array $data): void
    {
        $this->database->jalankan(
            'INSERT INTO pengguna (nama, email) VALUES (?, ?)',
            [$data['nama'], $data['email']]
        );
    }

    /**
     * Memperbarui nama dan email pengguna.
     */
    public function ubah(int $id, array $data): void
    {
        $this->database->jalankan(
            'UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?',
            [$data['nama'], $data['email'], $id]
        );
    }

    /**
     * Memeriksa apakah email sudah dipakai pengguna lain.
     */
    private function emailSudahDipakai(string $email, int $idDiabaikan): bool
    {
        $baris = $this->database
            ->jalankan(
                'SELECT id_pengguna FROM pengguna WHERE email = ? AND id_pengguna <> ?',
                [$email, $idDiabaikan]
            )
            ->fetch();

        return $baris !== false;
    }
}
