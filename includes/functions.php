<?php

/**
 * Kumpulan fungsi bantu yang dipakai di banyak halaman.
 */

/**
 * Membersihkan teks input: membuang karakter kontrol dan spasi di ujung.
 */
function bersihkanTeks(mixed $nilai): string
{
    if (!is_string($nilai)) {
        return '';
    }

    return trim(preg_replace('/[\x00-\x1F\x7F]/u', '', $nilai) ?? '');
}

/**
 * Mengamankan teks sebelum ditampilkan di HTML untuk mencegah XSS.
 */
function e(mixed $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

/**
 * Mengubah angka menjadi format rupiah, misalnya Rp 10.000.000.
 */
function rupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Mengubah input menjadi ID yang valid. Mengembalikan 0 jika tidak valid.
 */
function ambilId(mixed $nilai): int
{
    $id = filter_var($nilai, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $id === false ? 0 : $id;
}

/**
 * Menyimpan pesan untuk SweetAlert2, lalu kembali ke halaman utama.
 */
function kembaliDenganPesan(string $ikon, string $judul, string $teks): never
{
    $_SESSION['pesan'] = ['icon' => $ikon, 'title' => $judul, 'text' => $teks];

    header('Location: index.php');
    exit;
}

/**
 * Mengambil pesan dari session, lalu menghapusnya agar tampil satu kali saja.
 */
function ambilPesan(): ?array
{
    $pesan = $_SESSION['pesan'] ?? null;
    unset($_SESSION['pesan']);

    return $pesan;
}

/**
 * Menolak kiriman formulir yang tidak berasal dari aplikasi ini (CSRF).
 */
function periksaToken(): void
{
    $token = $_POST['token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        kembaliDenganPesan('error', 'Sesi berakhir', 'Muat ulang halaman, lalu coba lagi.');
    }
}
