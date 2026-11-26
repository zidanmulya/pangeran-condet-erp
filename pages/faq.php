<?php require_once __DIR__ . '/../includes/auth.php';
$pageTitle = 'FAQ';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php'; ?><main class="page">
    <div class="page-hero small"><span class="eyebrow">FAQ</span>
        <h1>YOU ASK.<br>WE CRUNCH.</h1>
    </div>
    <div class="faq-list"><?php $faqs = [['Bagaimana cara memesan?', 'Pilih produk, tambahkan ke keranjang, isi alamat, pilih metode pembayaran, lalu konfirmasi checkout.'], ['Apakah tersedia COD?', 'Ya. Pada tahap demo ERP ini tersedia pilihan COD dan transfer bank.'], ['Berapa lama pengiriman?', 'Estimasi mengikuti kurir yang dipilih. Nomor resi akan tampil setelah admin mengisi data pengiriman.'], ['Bagaimana jika produk rusak?', 'Hubungi kontak Pangeran Condet dengan nomor pesanan dan foto kondisi paket untuk proses pemeriksaan.'], ['Apakah stok otomatis berkurang?', 'Ya. Sistem mengurangi stok ketika transaksi memenuhi aturan fulfillment; mutasi stok juga dicatat untuk audit ERP.']];
                            foreach ($faqs as $f): ?><details>
                <summary><?= e($f[0]) ?><span>+</span></summary>
                <p><?= e($f[1]) ?></p>
            </details><?php endforeach; ?></div>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>