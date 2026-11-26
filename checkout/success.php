<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$no = $_GET['no'] ?? '';
$st = $pdo->prepare("SELECT * FROM pesanan WHERE no_pesanan = ? AND pengguna_id = ?");
$st->execute([$no, current_user()['id']]);
$order = $st->fetch();
if (!$order) {
    redirect(url('user/pesanan.php'));
}

$hasBukti = !empty($order['bukti_transfer']);
$isTransfer = $order['metode_pembayaran'] === 'transfer_bank';

$pageTitle = 'Pesanan Berhasil';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/flash.php';
?>
<main class="page">
    <div class="success-screen">
        <div class="success-mark">✓</div>
        <span class="eyebrow">ORDER RECEIVED</span>
        <h1>CRUNCH ON THE WAY.</h1>

        <p>
            Pesanan <b><?= e($order['no_pesanan']) ?></b> berhasil dibuat.
        </p>

        <?php if ($isTransfer && $hasBukti): ?>
            <p class="success-note">
                Bukti transfer sudah kami terima.<br>
                Tim kami akan memverifikasi pembayaranmu segera.
            </p>
            <p class="success-sub">
                Status saat ini: <b>Menunggu verifikasi</b>
            </p>
        <?php elseif ($isTransfer && !$hasBukti): ?>
            <div class="success-alert">
                <p>Kamu belum mengunggah bukti transfer.</p>
                <a class="btn primary" href="<?= url('checkout/bayar.php?no=' . urlencode($order['no_pesanan'])) ?>">
                    Upload Bukti Transfer
                </a>
            </div>
        <?php else: ?>
            <p class="success-sub">
                Status: <b><?= e(ucwords(str_replace('_', ' ', $order['status_pesanan']))) ?></b>
            </p>
        <?php endif; ?>

        <div class="success-actions">
            <a class="btn primary" href="<?= url('user/tracking.php?no=' . urlencode($order['no_pesanan'])) ?>">
                Lacak Pesanan
            </a>
            <a class="btn outline" href="<?= url('produk/index.php') ?>">
                Belanja Lagi
            </a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>