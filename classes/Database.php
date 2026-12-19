<?php

/**
 * Membungkus koneksi PDO dan menjalankan semua query aplikasi.
 *
 * Seluruh query melewati method jalankan(), sehingga prepared statement
 * selalu dipakai (NFR-I.6) dan waktu eksekusinya selalu tercatat (NFR-I.9).
 */
class Database
{
    private PDO $koneksi;

    /** Total waktu eksekusi query pada satu kali muat halaman, dalam milidetik. */
    private float $waktuQuery = 0.0;

    /**
     * Membuka koneksi ke MySQL/MariaDB.
     */
    public function __construct(array $konfigurasi)
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $konfigurasi['host'],
            $konfigurasi['port'],
            $konfigurasi['database']
        );

        $this->koneksi = new PDO($dsn, $konfigurasi['username'], $konfigurasi['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    /**
     * Menjalankan query dengan prepared statement.
     *
     * Nilai dari pengguna dikirim lewat $parameter, terpisah dari teks SQL,
     * sehingga tidak bisa mengubah perintah SQL.
     */
    public function jalankan(string $sql, array $parameter = []): PDOStatement
    {
        $mulai = microtime(true);

        $pernyataan = $this->koneksi->prepare($sql);
        $pernyataan->execute($parameter);

        $this->waktuQuery += (microtime(true) - $mulai) * 1000;

        return $pernyataan;
    }

    /**
     * Mengambil total waktu eksekusi query dalam milidetik.
     */
    public function ambilWaktuQuery(): float
    {
        return $this->waktuQuery;
    }
}
