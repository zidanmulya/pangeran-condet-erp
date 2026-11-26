<?php
require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'Kebijakan Privasi';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="page">
  <div class="page-hero small">
    <span class="eyebrow">LEGAL</span>
    <h1>KEBIJAKAN PRIVASI.</h1>
  </div>

  <section class="legal">
    <p class="legal-intro">
      Kebijakan Privasi ini menjelaskan bagaimana Pangeran Condet mengumpulkan, menggunakan,
      dan melindungi data pribadi pengguna yang berinteraksi dengan website kami.
    </p>

    <h2>1. Data yang Kami Kumpulkan</h2>
    <p>Data yang dapat kami kumpulkan meliputi:</p>
    <ul>
      <li>Data akun: nama lengkap, email, nomor telepon, dan alamat</li>
      <li>Data transaksi: detail pesanan, metode pembayaran, status pembayaran, dan riwayat pesanan</li>
      <li>Data pendukung: bukti transfer, nomor resi, serta catatan pengiriman</li>
      <li>Data teknis terbatas yang diperlukan agar website berjalan dengan baik</li>
    </ul>

    <h2>2. Cara Pengumpulan Data</h2>
    <p>
      Data diperoleh saat Anda mendaftar, memperbarui profil, melakukan checkout,
      mengunggah bukti pembayaran, mengisi formulir kontak, atau menggunakan fitur
      pelacakan pesanan dan notifikasi.
    </p>

    <h2>3. Tujuan Penggunaan Data</h2>
    <p>Data digunakan untuk:</p>
    <ul>
      <li>Autentikasi akun dan pengelolaan profil</li>
      <li>Memproses pesanan, pembayaran, dan pengiriman</li>
      <li>Mengirim notifikasi status pesanan</li>
      <li>Menjawab pertanyaan melalui formulir kontak</li>
      <li>Keperluan operasional internal dan laporan ERP sederhana</li>
      <li>Meningkatkan keamanan serta kualitas layanan</li>
    </ul>

    <h2>4. Berbagi Data kepada Pihak Lain</h2>
    <p>
      Kami tidak menjual data pribadi pengguna.
      Data hanya dibagikan sebatas yang diperlukan, misalnya kepada jasa kurir untuk keperluan pengiriman,
      atau kepada pihak lain jika diwajibkan oleh ketentuan hukum yang berlaku.
    </p>

    <h2>5. Penyimpanan dan Keamanan</h2>
    <p>
      Data disimpan pada sistem internal website dan hanya dapat diakses oleh pihak yang berwenang.
      Kami menerapkan langkah wajar seperti pembatasan akses, proteksi formulir, serta praktik
      keamanan dasar pada sistem. Namun, tidak ada transmisi data di internet yang sepenuhnya bebas risiko.
    </p>

    <h2>6. Cookie dan Sesi</h2>
    <p>
      Website menggunakan sesi login dan data keranjang untuk menjaga pengalaman belanja.
      Informasi ini diperlukan agar fitur akun, keranjang, dan checkout dapat berfungsi.
    </p>

    <h2>7. Hak Pengguna</h2>
    <p>
      Pengguna dapat memperbarui data profil melalui halaman akun.
      Jika membutuhkan bantuan terkait data pribadi, pengguna dapat menghubungi kami
      melalui halaman Kontak.
    </p>

    <h2>8. Perubahan Kebijakan</h2>
    <p>
      Kebijakan privasi ini dapat diperbarui mengikuti perkembangan layanan dan sistem.
      Perubahan terbaru akan ditampilkan pada halaman ini.
    </p>

    <h2>9. Kontak</h2>
    <p>
      Untuk pertanyaan mengenai privasi data, hubungi Pangeran Condet melalui
      <a href="<?= url('pages/kontak.php') ?>">halaman Kontak</a>
      atau email hello@pangerancondet.id.
    </p>

    <p class="legal-note">
      Dengan menggunakan website ini, Anda memahami kebijakan privasi yang berlaku.
      Untuk aturan penggunaan layanan, lihat
      <a href="<?= url('pages/terms.php') ?>">Syarat & Ketentuan</a>.
    </p>
  </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>