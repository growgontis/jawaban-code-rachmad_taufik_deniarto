<?php

/**
 * Halaman utama: menampilkan tabel pengguna dan tabel produk (Read).
 */

require __DIR__ . '/includes/init.php';

$daftarPengguna = $pengguna->semua();
$daftarProduk = $produk->semua();

$judulHalaman = 'Data Pengguna dan Produk';
require __DIR__ . '/includes/header.php';
?>
<h1 class="h3 mb-4"><?= e($judulHalaman) ?></h1>

<section id="pengguna" class="lembar mb-4">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 mb-0">Pengguna <span class="jumlah"><?= count($daftarPengguna) ?> data</span></h2>
        <a href="create_pengguna.php" class="btn btn-utama">Tambah pengguna</a>
    </div>

    <table class="table tabel-data align-middle mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th class="text-md-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($daftarPengguna === []): ?>
                <tr><td colspan="4" class="kosong">Tidak ada data pengguna.</td></tr>
            <?php endif; ?>

            <?php foreach ($daftarPengguna as $baris): ?>
                <tr>
                    <td data-label="ID"><?= e($baris['id_pengguna']) ?></td>
                    <td data-label="Nama"><?= e($baris['nama']) ?></td>
                    <td data-label="Email"><?= e($baris['email']) ?></td>
                    <td class="aksi">
                        <a href="update_pengguna.php?id=<?= e($baris['id_pengguna']) ?>"
                           class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="post" action="delete.php" class="form-hapus"
                              data-nama="<?= e($baris['nama']) ?>">
                            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                            <input type="hidden" name="table" value="pengguna">
                            <input type="hidden" name="id" value="<?= e($baris['id_pengguna']) ?>">
                            <button type="submit" class="btn btn-sm btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section id="produk" class="lembar">
    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 mb-0">Produk <span class="jumlah"><?= count($daftarProduk) ?> data</span></h2>
        <a href="create_produk.php" class="btn btn-utama">Tambah produk</a>
    </div>

    <table class="table tabel-data align-middle mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama produk</th>
                <th class="text-md-end">Harga</th>
                <th class="text-md-end">Stok</th>
                <th class="text-md-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($daftarProduk === []): ?>
                <tr><td colspan="5" class="kosong">Tidak ada data produk.</td></tr>
            <?php endif; ?>

            <?php foreach ($daftarProduk as $baris): ?>
                <tr>
                    <td data-label="ID"><?= e($baris['id_produk']) ?></td>
                    <td data-label="Nama produk"><?= e($baris['nama_produk']) ?></td>
                    <td data-label="Harga" class="text-md-end"><?= e(rupiah($baris['harga'])) ?></td>
                    <td data-label="Stok" class="text-md-end">
                        <?php if ($baris['stok'] === 0): ?>
                            <span class="stok-habis">Habis</span>
                        <?php else: ?>
                            <?= e($baris['stok']) ?>
                        <?php endif; ?>
                    </td>
                    <td class="aksi">
                        <a href="update_produk.php?id=<?= e($baris['id_produk']) ?>"
                           class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form method="post" action="delete.php" class="form-hapus"
                              data-nama="<?= e($baris['nama_produk']) ?>">
                            <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
                            <input type="hidden" name="table" value="produk">
                            <input type="hidden" name="id" value="<?= e($baris['id_produk']) ?>">
                            <button type="submit" class="btn btn-sm btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
