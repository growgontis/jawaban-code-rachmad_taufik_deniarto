<?php
/**
 * Bagian atas setiap halaman. Membutuhkan variabel $judulHalaman.
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judulHalaman) ?> - SIMASET</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha256-PI8n5gCcz9cQqQXm3PEtDuPG8qx9oFsFctPg0S5zb8g=" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="kepala">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2 py-3">
        <a class="merek" href="index.php">SIMASET</a>
        <nav class="d-flex gap-1" aria-label="Menu utama">
            <a class="tautan-menu" href="index.php#pengguna">Pengguna</a>
            <a class="tautan-menu" href="index.php#produk">Produk</a>
        </nav>
    </div>
</header>
<main class="container py-4">
