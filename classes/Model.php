<?php

/**
 * Kelas induk untuk semua tabel.
 *
 * Berisi operasi yang sama persis di setiap tabel (lihat, cari, hapus),
 * sedangkan aturan yang berbeda wajib ditulis oleh kelas turunannya.
 */
abstract class Model
{
    protected Database $database;

    /** Nama tabel di database, diisi oleh kelas turunan. */
    protected string $tabel;

    /** Nama kolom primary key, diisi oleh kelas turunan. */
    protected string $kolomId;

    /** Menerima koneksi dari luar, sehingga semua model memakai satu koneksi yang sama. */
    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    /**
     * Membersihkan input formulir sebelum divalidasi.
     */
    abstract public function bersihkan(array $input): array;

    /**
     * Memeriksa data dan mengembalikan daftar pesan error per kolom.
     * Array kosong berarti data valid.
     */
    abstract public function validasi(array $data, int $idDiabaikan = 0): array;

    /**
     * Menyimpan data baru.
     */
    abstract public function tambah(array $data): void;

    /**
     * Memperbarui data berdasarkan ID.
     */
    abstract public function ubah(int $id, array $data): void;

    /**
     * Mengambil semua data, yang terbaru di urutan teratas.
     */
    public function semua(): array
    {
        return $this->database
            ->jalankan("SELECT * FROM {$this->tabel} ORDER BY {$this->kolomId} DESC")
            ->fetchAll();
    }

    /**
     * Mencari satu data berdasarkan ID. Mengembalikan null jika tidak ada.
     */
    public function cari(int $id): ?array
    {
        $baris = $this->database
            ->jalankan("SELECT * FROM {$this->tabel} WHERE {$this->kolomId} = ?", [$id])
            ->fetch();

        return $baris ?: null;
    }

    /**
     * Menghapus satu data. Mengembalikan false jika ID tidak ditemukan.
     */
    public function hapus(int $id): bool
    {
        return $this->database
            ->jalankan("DELETE FROM {$this->tabel} WHERE {$this->kolomId} = ?", [$id])
            ->rowCount() > 0;
    }
}
