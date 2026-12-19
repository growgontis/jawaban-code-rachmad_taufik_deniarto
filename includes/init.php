<?php

/**
 * Persiapan awal yang dipanggil oleh semua halaman:
 * session, class, koneksi database, dan penanganan error.
 */

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    // ID session buatan orang lain ditolak (mencegah session fixation).
    'use_strict_mode' => true,
]);

// Header keamanan: skrip dan gaya hanya boleh berasal dari aplikasi ini dan
// cdn.jsdelivr.net ('unsafe-inline' pada style diperlukan SweetAlert2), dan
// halaman tidak boleh dibungkus iframe milik situs lain.
header(
    "Content-Security-Policy: default-src 'self'; "
    . "script-src 'self' https://cdn.jsdelivr.net; "
    . "style-src 'self' https://cdn.jsdelivr.net 'unsafe-inline'; "
    . "img-src 'self' data:; "
    . "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'"
);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header_remove('X-Powered-By');

// Token acak per pengunjung, dicocokkan oleh periksaToken().
$_SESSION['token'] ??= bin2hex(random_bytes(32));

require_once __DIR__ . '/functions.php';

// Memuat file class secara otomatis saat class tersebut dipakai.
spl_autoload_register(function (string $namaClass): void {
    $file = __DIR__ . '/../classes/' . $namaClass . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

// Error yang tidak terduga dicatat di log, pengguna hanya melihat pesan yang ramah.
set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    http_response_code(500);
    require __DIR__ . '/error.php';
});

$database = new Database(require __DIR__ . '/../config/database.php');
$pengguna = new Pengguna($database);
$produk = new Produk($database);
