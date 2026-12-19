/**
 * Interaksi SweetAlert2: notifikasi hasil proses dan konfirmasi hapus.
 */

const WARNA_UTAMA = '#17494d';
const WARNA_HAPUS = '#b42318';

/**
 * Menampilkan pesan sukses atau gagal yang dikirim PHP lewat atribut data-pesan.
 */
function tampilkanPesan() {
    const pesan = JSON.parse(document.getElementById('pesan').dataset.pesan);

    if (pesan) {
        Swal.fire({ ...pesan, confirmButtonColor: WARNA_UTAMA });
    }
}

/**
 * Menahan pengiriman form hapus sampai admin menekan "Ya, Hapus!".
 */
async function konfirmasiHapus(event) {
    event.preventDefault();
    const form = event.currentTarget;

    const jawaban = await Swal.fire({
        icon: 'warning',
        title: 'Hapus data ini?',
        text: `"${form.dataset.nama}" akan dihapus permanen.`,
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        confirmButtonColor: WARNA_HAPUS,
        reverseButtons: true,
    });

    if (jawaban.isConfirmed) {
        form.submit();
    }
}

tampilkanPesan();

document.querySelectorAll('.form-hapus').forEach((form) => {
    form.addEventListener('submit', konfirmasiHapus);
});
