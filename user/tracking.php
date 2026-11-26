<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$userId = (int)current_user()['id'];
$no = trim($_GET['no'] ?? '');

// Aksi: customer konfirmasi pesanan diterima
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_received'])) {
    verify_csrf();
    $orderNo = trim($_POST['no_pesanan'] ?? '');

    try {
        $pdo->beginTransaction();

        $s = $pdo->prepare("SELECT * FROM pesanan WHERE pengguna_id = ? AND no_pesanan = ? FOR UPDATE");
        $s->execute([$userId, $orderNo]);
        $orderRow = $s->fetch();

        if (!$orderRow) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }
        if ($orderRow['status_pesanan'] !== 'dikirim') {
            throw new RuntimeException('Pesanan hanya bisa dikonfirmasi saat status dikirim.');
        }

        $pdo->prepare("UPDATE pesanan SET status_pesanan = 'selesai' WHERE id = ? AND status_pesanan = 'dikirim'")
            ->execute([(int)$orderRow['id']]);

        // Notifikasi ke semua admin (opsional, aman kalau tabel/role beda)
        try {
            $admins = $pdo->query("SELECT id FROM pengguna WHERE peran = 'superadmin'")->fetchAll();
            foreach ($admins as $admin) {
                notify(
                    $pdo,
                    (int)$admin['id'],
                    'Pesanan diterima customer',
                    'Pesanan ' . $orderRow['no_pesanan'] . ' telah dikonfirmasi diterima oleh pelanggan.',
                    url('admin/pesanan/index.php')
                );
            }
        } catch (Throwable $e) {
            // abaikan jika notifikasi admin gagal
        }

        $pdo->commit();
        flash('success', 'Terima kasih! Pesanan ditandai selesai.');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('error', $e->getMessage());
    }

    redirect(url('user/tracking.php?no=' . urlencode($orderNo)));
}

// Ambil data pesanan
$orders = $pdo->prepare("SELECT * FROM pesanan WHERE pengguna_id = ? ORDER BY tanggal_pesanan DESC");
$orders->execute([$userId]);
$all = $orders->fetchAll();

$order = null;
if ($no !== '') {
    $s = $pdo->prepare("SELECT * FROM pesanan WHERE pengguna_id = ? AND no_pesanan = ?");
    $s->execute([$userId, $no]);
    $order = $s->fetch();
} elseif ($all) {
    $order = $all[0];
}

function label_status_track(string $value): string
{
    return ucwords(str_replace('_', ' ', $value));
}

$pageTitle = 'Lacak Pesanan';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/flash.php';
?>
<main class="page tracking-page">
    <div class="page-hero small">
        <span class="eyebrow">TRACKING</span>
        <h1>WHERE'S MY CRUNCH?</h1>
        <p>Pantau status pesananmu di sini.</p>
    </div>

    <form class="track-search" method="get">
        <input name="no" placeholder="Masukkan nomor pesanan" value="<?= e($no) ?>">
        <button class="btn dark" type="submit">Lacak</button>
    </form>

    <?php if ($order): ?>
        <section class="tracking-card">
            <div class="track-head">
                <div>
                    <span class="eyebrow"><?= e($order['no_pesanan']) ?></span>
                    <h2><?= rupiah((float)$order['total_bayar']) ?></h2>
                </div>
                <span class="badge <?= badge_class($order['status_pesanan']) ?>">
                    <?= e(label_status_track($order['status_pesanan'])) ?>
                </span>
            </div>

            <div class="timeline">
                <?php
                $steps = [
                    'menunggu_pembayaran' => 'Pesanan dibuat',
                    'diproses' => 'Diproses',
                    'dikirim' => 'Dikirim',
                    'selesai' => 'Selesai',
                ];
                $keys = array_keys($steps);
                $idx = array_search($order['status_pesanan'], $keys, true);
                if ($idx === false) {
                    $idx = 0;
                }
                foreach ($steps as $key => $label):
                    $stepIndex = array_search($key, $keys, true);
                    $done = $stepIndex !== false && $stepIndex <= $idx;
                ?>
                    <div class="timeline-step <?= $done ? 'done' : '' ?>">
                        <span class="dot"></span>
                        <b><?= e($label) ?></b>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="shipping-info">
                <div>
                    <b>Kurir</b>
                    <span><?= e($order['kurir']) ?></span>
                </div>
                <div>
                    <b>Resi</b>
                    <span><?= e($order['nomor_resi'] ?: 'Belum tersedia') ?></span>
                </div>
                <div>
                    <b>Alamat</b>
                    <span><?= nl2br(e($order['alamat_pengiriman'])) ?></span>
                </div>
                <div>
                    <b>Pembayaran</b>
                    <span><?= e(label_status_track($order['status_pembayaran'])) ?> · <?= e(label_status_track($order['metode_pembayaran'])) ?></span>
                </div>
                <?php if ((float)($order['diskon'] ?? 0) > 0): ?>
                    <div>
                        <b>Promo</b>
                        <span><?= e($order['kode_promo']) ?> · hemat <?= rupiah((float)$order['diskon']) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($order['metode_pembayaran'] === 'transfer_bank' && $order['status_pembayaran'] === 'belum_lunas'): ?>
                <div class="track-pay-action">
                    <?php if (empty($order['bukti_transfer'])): ?>
                        <p>Belum ada bukti transfer.</p>
                        <a href="<?= url('checkout/bayar.php?no=' . urlencode($order['no_pesanan'])) ?>" class="btn primary small-btn">
                            Upload Bukti Transfer
                        </a>
                    <?php else: ?>
                        <p class="success-text">Bukti transfer sudah kami terima. Pembayaran sedang diverifikasi.</p>
                        <a href="<?= url($order['bukti_transfer']) ?>" target="_blank" class="btn outline small-btn">
                            Lihat Bukti
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($order['status_pesanan'] === 'dikirim'): ?>
                <div class="track-receive-action">
                    <p>Barang sudah sampai? Konfirmasi untuk menyelesaikan pesanan.</p>
                    <form method="post" onsubmit="return confirm('Konfirmasi pesanan sudah diterima?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="no_pesanan" value="<?= e($order['no_pesanan']) ?>">
                        <button type="submit" name="confirm_received" value="1" class="btn primary">
                            Pesanan Diterima
                        </button>
                    </form>
                </div>
            <?php elseif ($order['status_pesanan'] === 'selesai'): ?>
                <div class="track-receive-action">
                    <p class="success-text">Pesanan ini sudah selesai. Terima kasih sudah berbelanja di Pangeran Condet.</p>
                </div>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <div class="empty">
            <h2>Belum ada pesanan.</h2>
            <p>Masukkan nomor pesanan di atas, atau mulai belanja dulu.</p>
            <a href="<?= url('produk/index.php') ?>" class="btn primary">Lihat Produk</a>
        </div>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>