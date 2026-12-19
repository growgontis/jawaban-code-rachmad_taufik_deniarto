<?php
/**
 * Formulir pengguna, dipakai oleh halaman tambah dan ubah.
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
            <label for="nama" class="form-label">Nama</label>
            <input type="text" id="nama" name="nama" maxlength="100" required
                   class="form-control <?= isset($errorForm['nama']) ? 'is-invalid' : '' ?>"
                   value="<?= e($data['nama']) ?>">
            <div class="invalid-feedback"><?= e($errorForm['nama'] ?? '') ?></div>
        </div>

        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" maxlength="100" required
                   class="form-control <?= isset($errorForm['email']) ? 'is-invalid' : '' ?>"
                   value="<?= e($data['email']) ?>">
            <div class="invalid-feedback"><?= e($errorForm['email'] ?? '') ?></div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-utama">Simpan</button>
            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
