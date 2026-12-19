<?php
/**
 * Formulir produk, dipakai oleh halaman tambah dan ubah.
 * Membutuhkan variabel $judulHalaman, $data, dan $errorForm.
 */
require __DIR__ . '/header.php';
?>
<div class="lembar lembar-form">
    <h1 class="h3 mb-4"><?= e($judulHalaman) ?></h1>

    <?php // novalidate: semua error validasi ditampilkan seragam lewat SweetAlert2. ?>
    <form method="post" novalidate>
        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">

        <div class="mb-3">
            <label for="nama_produk" class="form-label">Nama produk</label>
            <input type="text" id="nama_produk" name="nama_produk" maxlength="100" required
                   class="form-control <?= isset($errorForm['nama_produk']) ? 'is-invalid' : '' ?>"
                   value="<?= e($data['nama_produk']) ?>">
            <div class="invalid-feedback"><?= e($errorForm['nama_produk'] ?? '') ?></div>
        </div>

        <div class="row">
            <div class="col-sm-7 mb-3">
                <label for="harga" class="form-label">Harga (Rp)</label>
                <input type="text" inputmode="numeric" id="harga" name="harga" required
                       class="form-control <?= isset($errorForm['harga']) ? 'is-invalid' : '' ?>"
                       value="<?= e($data['harga']) ?>">
                <div class="invalid-feedback"><?= e($errorForm['harga'] ?? '') ?></div>
            </div>

            <div class="col-sm-5 mb-4">
                <label for="stok" class="form-label">Stok</label>
                <input type="text" inputmode="numeric" id="stok" name="stok" required
                       class="form-control <?= isset($errorForm['stok']) ? 'is-invalid' : '' ?>"
                       value="<?= e($data['stok']) ?>">
                <div class="invalid-feedback"><?= e($errorForm['stok'] ?? '') ?></div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-utama">Simpan</button>
            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
