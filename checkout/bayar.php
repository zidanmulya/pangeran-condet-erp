<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$no = trim($_GET['no'] ?? '');
if ($no === '') {
    redirect(url('user/pesanan.php'));
}

$st = $pdo->prepare("SELECT * FROM pesanan WHERE no_pesanan = ? AND pengguna_id = ?");
$st->execute([$no, current_user()['id']]);
$order = $st->fetch();

if (!$order) {
    flash('error', 'Pesanan tidak ditemukan.');
    redirect(url('user/pesanan.php'));
}

if ($order['metode_pembayaran'] !== 'transfer_bank') {
    redirect(url('checkout/success.php?no=' . urlencode($no)));
}

$rekening = [
    ['bank' => 'BCA', 'nomor' => '1234567890', 'nama' => 'Pangeran Condet'],
    ['bank' => 'Mandiri', 'nomor' => '9876543210', 'nama' => 'Pangeran Condet'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (empty($_FILES['bukti_transfer']['name'])) {
        flash('error', 'Silakan pilih file bukti transfer terlebih dahulu.');
        redirect(url('checkout/bayar.php?no=' . urlencode($no)));
    }

    $file = $_FILES['bukti_transfer'];
    $allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'application/pdf'];
    $maxSize = 3 * 1024 * 1024;

    if (!in_array($file['type'], $allowed, true)) {
        flash('error', 'Format file tidak didukung. Gunakan JPG, PNG, WEBP, atau PDF.');
        redirect(url('checkout/bayar.php?no=' . urlencode($no)));
    }

    if ($file['size'] > $maxSize) {
        flash('error', 'Ukuran file maksimal 3MB.');
        redirect(url('checkout/bayar.php?no=' . urlencode($no)));
    }

    $uploadDir = __DIR__ . '/../uploads/bukti/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'bukti_' . $order['no_pesanan'] . '_' . time() . '.' . $ext;
    $target = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        flash('error', 'Gagal mengunggah file. Coba lagi.');
        redirect(url('checkout/bayar.php?no=' . urlencode($no)));
    }

    $relativePath = 'uploads/bukti/' . $filename;
    $upd = $pdo->prepare("UPDATE pesanan SET bukti_transfer = ? WHERE id = ?");
    $upd->execute([$relativePath, $order['id']]);

    flash('success', 'Bukti transfer berhasil diunggah. Pesanan menunggu verifikasi admin.');
    redirect(url('checkout/success.php?no=' . urlencode($no)));
}

$pageTitle = 'Pembayaran';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/flash.php';
?>
<main class="page">
    <div class="page-hero small">
        <span class="eyebrow">PEMBAYARAN</span>
        <h1>SELESAIKAN PEMBAYARAN</h1>
        <p>Transfer sesuai nominal, lalu unggah bukti transfer.</p>
    </div>

    <div class="checkout-grid">
        <!-- KIRI: Instruksi + Upload -->
        <section class="checkout-card">
            <h2>Detail Pesanan</h2>
            <div class="pay-meta-row">
                <div>
                    <span class="pay-label">Nomor Pesanan</span>
                    <strong><?= e($order['no_pesanan']) ?></strong>
                </div>
                <div>
                    <span class="pay-label">Status</span>
                    <span class="badge warning">Menunggu Pembayaran</span>
                </div>
            </div>
            <div class="pay-meta-row">
                <div>
                    <span class="pay-label">Metode</span>
                    <span>Transfer Bank</span>
                </div>
                <div>
                    <span class="pay-label">Kurir</span>
                    <span><?= e($order['kurir']) ?></span>
                </div>
            </div>

            <h2>Transfer ke Rekening Berikut</h2>
            <p class="pay-hint">Pastikan nominal transfer <b>persis</b> sesuai total pembayaran.</p>

            <div class="rekening-list">
                <?php foreach ($rekening as $rek): ?>
                    <div class="rekening-item">
                        <div class="rek-bank"><?= e($rek['bank']) ?></div>
                        <div class="rek-number" data-copy="<?= e($rek['nomor']) ?>">
                            <span><?= e($rek['nomor']) ?></span>
                            <button type="button" class="copy-btn" onclick="copyRekening(this)">Salin</button>
                        </div>
                        <div class="rek-name">a.n. <?= e($rek['nama']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <h2>Unggah Bukti Transfer</h2>
            <p class="pay-hint">Format: JPG, PNG, WEBP, atau PDF. Maksimal 3MB.</p>

            <?php if (!empty($order['bukti_transfer'])): ?>
                <div class="bukti-sudah">
                    <p>✓ Bukti transfer sudah diunggah.</p>
                    <a href="<?= url($order['bukti_transfer']) ?>" target="_blank" class="btn outline small-btn">Lihat Bukti</a>
                </div>
            <?php else: ?>
                <form method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <label class="file-drop">
                        <input type="file" name="bukti_transfer" accept="image/jpeg,image/png,image/webp,application/pdf" required>
                        <span>Klik atau tarik file ke sini</span>
                    </label>
                    <button type="submit" class="btn primary full">Saya Sudah Transfer — Kirim Bukti</button>
                </form>
            <?php endif; ?>
        </section>

        <!-- KANAN: Summary total -->
        <aside class="summary">
            <h3>Ringkasan</h3>
            <div>
                <span>Nomor Pesanan</span>
                <b><?= e($order['no_pesanan']) ?></b>
            </div>
            <div>
                <span>Subtotal</span>
                <b><?= rupiah((float)$order['total_belanja']) ?></b>
            </div>
            <?php if ((float)($order['diskon'] ?? 0) > 0): ?>
                <div class="discount">
                        <span>Diskon (<?= e($order['kode_promo']) ?>)</span>
                        <b>− <?= rupiah((float)$order['diskon']) ?></b>
                </div>
            <?php endif; ?>
            <div>
                <span>Ongkir</span>
                <b><?= rupiah((float)$order['ongkir']) ?></b>
            </div>
            <hr>
            <div class="total">
                <span>Total Bayar</span>
                <b><?= rupiah((float)$order['total_bayar']) ?></b>
            </div>

            <a href="<?= url('user/tracking.php?no=' . urlencode($order['no_pesanan'])) ?>" class="btn outline full">Lacak Pesanan</a>
            <a href="<?= url('produk/index.php') ?>" class="btn dark full" style="margin-top:10px;">Belanja Lagi</a>
        </aside>
    </div>
</main>

<script>
    function copyRekening(btn) {
        const number = btn.closest('.rek-number').dataset.copy;
        navigator.clipboard.writeText(number).then(() => {
            const original = btn.textContent;
            btn.textContent = 'Tersalin!';
            setTimeout(() => btn.textContent = original, 1500);
        });
    }

    document.querySelector('.file-drop input')?.addEventListener('change', function() {
        const span = this.closest('.file-drop').querySelector('span');
        if (this.files.length) {
            span.textContent = this.files[0].name;
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>