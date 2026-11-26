<?php
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Syarat & Ketentuan';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="page">
    <div class="page-hero small">
        <span class="eyebrow">LEGAL</span>
        <h1>SYARAT & KETENTUAN.</h1>
    </div>

    <section class="legal">
        <p class="legal-intro">
            Selamat datang di website Pangeran Condet. Dengan mengakses dan menggunakan situs ini,
            Anda dianggap memahami serta menyetujui syarat dan ketentuan berikut.
        </p>

        <h2>1. Umum</h2>
        <p>
            Website ini dikelola oleh Pangeran Condet sebagai platform penjualan camilan tradisional
            seperti rengginang, emping, dan rempeyek. Konten, tampilan, serta fitur pada website
            dapat diperbarui sewaktu-waktu tanpa pemberitahuan terpisah.
        </p>

        <h2>2. Akun Pengguna</h2>
        <p>
            Untuk melakukan pemesanan, pengguna disarankan membuat akun dengan data yang benar dan aktif.
            Pengguna bertanggung jawab menjaga kerahasiaan akun serta seluruh aktivitas yang terjadi
            melalui akun tersebut. Pangeran Condet berhak menonaktifkan akun jika ditemukan penyalahgunaan.
        </p>

        <h2>3. Produk, Harga, dan Stok</h2>
        <p>
            Informasi produk, foto, harga, dan stok ditampilkan sebaik mungkin sesuai data sistem.
            Harga dan ketersediaan dapat berubah mengikuti kondisi operasional. Foto produk bersifat
            ilustrasi kemasan dan dapat sedikit berbeda karena proses produksi manual.
        </p>

        <h2>4. Pemesanan</h2>
        <p>
            Pesanan dianggap masuk ke sistem setelah checkout berhasil. Status awal pesanan adalah
            menunggu pembayaran atau diproses, tergantung metode yang dipilih. Pengguna wajib memastikan
            alamat, nomor telepon, dan detail pesanan sudah benar sebelum menyelesaikan checkout.
        </p>

        <h2>5. Pembayaran</h2>
        <p>
            Website menyediakan pembayaran transfer bank dan COD.
            Untuk transfer bank, pesanan diproses setelah bukti transfer diunggah dan diverifikasi admin.
            Untuk COD, pembayaran dilakukan saat barang diterima sesuai ketentuan area pengiriman.
            Pangeran Condet berhak menunda atau membatalkan pesanan jika pembayaran tidak valid.
        </p>

        <h2>6. Pengiriman</h2>
        <p>
            Pengiriman dilakukan melalui jasa kurir yang dipilih pada saat checkout.
            Estimasi waktu pengiriman bergantung pada lokasi tujuan dan kinerja kurir.
            Setelah paket diserahkan ke kurir, nomor resi dapat dipantau melalui halaman lacak pesanan.
        </p>

        <h2>7. Penerimaan Pesanan</h2>
        <p>
            Pengguna dapat mengonfirmasi pesanan telah diterima melalui halaman tracking
            ketika status pesanan sudah dikirim. Admin juga dapat menandai pesanan selesai
            berdasarkan status pengiriman atau laporan operasional.
        </p>

        <h2>8. Pembatalan dan Pengembalian</h2>
        <p>
            Karena produk berupa makanan, pengembalian hanya dapat diajukan untuk kasus terbatas,
            misalnya barang rusak saat pengiriman, salah kirim, atau tidak sesuai pesanan.
            Pengajuan wajib disertai bukti yang jelas dan diajukan dalam waktu yang wajar
            setelah barang diterima.
        </p>

        <h2>9. Batasan Tanggung Jawab</h2>
        <p>
            Pangeran Condet tidak bertanggung jawab atas keterlambatan atau kendala yang disebabkan
            oleh pihak kurir, gangguan jaringan, atau keadaan di luar kendali operasional.
            Risiko kerusakan akibat kesalahan penulisan alamat oleh pengguna menjadi tanggung jawab pengguna.
        </p>

        <h2>10. Perubahan Ketentuan</h2>
        <p>
            Syarat dan ketentuan ini dapat diperbarui sesuai kebutuhan operasional dan pengembangan sistem.
            Versi terbaru selalu ditampilkan pada halaman ini.
        </p>

        <p class="legal-note">
            Pertanyaan terkait syarat ini dapat disampaikan melalui halaman Kontak.
            Untuk pengelolaan data pribadi, silakan lihat
            <a href="<?= url('pages/privasi.php') ?>">Kebijakan Privasi</a>.
        </p>
    </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>