<?php
/**
 * Bagian bawah setiap halaman: waktu query, library JavaScript, dan notifikasi.
 *
 * $errorForm (opsional) berisi error validasi dari halaman formulir.
 */

$pesan = ambilPesan();

if (!empty($errorForm)) {
    $pesan = [
        'icon'  => 'error',
        'title' => 'Data belum tersimpan',
        'text'  => implode(' ', $errorForm),
    ];
}
?>
</main>
<footer class="container pb-4 small text-secondary">
    Waktu query halaman ini: <?= number_format($database->ambilWaktuQuery(), 2, ',', '.') ?> ms
</footer>

<div id="pesan" data-pesan="<?= e(json_encode($pesan)) ?>" hidden></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha256-CDOy6cOibCWEdsRiZuaHf8dSGGJRYuBGC+mjoJimHGw=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"
        integrity="sha256-1m4qVbsdcSU19tulVTbeQReg0BjZiW6yGffnlr/NJu4=" crossorigin="anonymous"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
