<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
$st = $pdo->prepare("SELECT * FROM pesanan WHERE pengguna_id=? ORDER BY tanggal_pesanan DESC");
$st->execute([current_user()['id']]);
$orders = $st->fetchAll();
$pageTitle = 'Pesanan Saya';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="page">
    <div class="page-hero small"><span class="eyebrow">MY ORDERS</span>
        <h1>ORDER HISTORY.</h1>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pesanan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody><?php foreach ($orders as $o): ?><tr>
                        <td><b><?= e($o['no_pesanan']) ?></b></td>
                        <td><?= date('d M Y H:i', strtotime($o['tanggal_pesanan'])) ?></td>
                        <td><?= rupiah($o['total_bayar']) ?></td>
                        <td><span class="badge <?= badge_class($o['status_pembayaran']) ?>"><?= e($o['status_pembayaran']) ?></span></td>
                        <td><span class="badge <?= badge_class($o['status_pesanan']) ?>"><?= e(str_replace('_', ' ', $o['status_pesanan'])) ?></span></td>
                        <td><a href="<?= url('user/tracking.php?no=' . urlencode($o['no_pesanan'])) ?>">Detail →</a></td>
                    </tr><?php endforeach; ?></tbody>
        </table>
    </div>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>