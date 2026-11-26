<?php
require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Pesanan Masuk';
$orders = $pdo->query("SELECT o.*, u.nama_lengkap FROM pesanan o JOIN pengguna u ON u.id = o.pengguna_id ORDER BY o.tanggal_pesanan DESC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)$_POST['id'];
    $status = $_POST['status_pesanan'];
    $pay = $_POST['status_pembayaran'] === 'lunas' ? 'lunas' : 'belum_lunas';
    $resi = trim($_POST['nomor_resi'] ?? '');

    try {
        $pdo->beginTransaction();

        $s = $pdo->prepare("SELECT * FROM pesanan WHERE id = ? FOR UPDATE");
        $s->execute([$id]);
        $order = $s->fetch();
        if (!$order) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $oldPay = $order['status_pembayaran'];

        $st = $pdo->prepare("UPDATE pesanan SET status_pesanan = ?, status_pembayaran = ?, nomor_resi = ? WHERE id = ?");
        $st->execute([$status, $pay, $resi !== '' ? $resi : null, $id]);

        if ($pay === 'lunas' && $oldPay !== 'lunas') {
            $order['status_pembayaran'] = 'lunas';
            process_order_payment_lunas($pdo, $order);
            // Hormati status operasional yang dipilih admin di form
            $pdo->prepare("UPDATE pesanan SET status_pesanan = ? WHERE id = ?")->execute([$status, $id]);
        } else {
            notify(
                $pdo,
                (int)$order['pengguna_id'],
                'Update pesanan ' . $order['no_pesanan'],
                'Status pesanan diperbarui menjadi ' . str_replace('_', ' ', $status),
                url('user/tracking.php?no=' . urlencode($order['no_pesanan']))
            );
        }

        $pdo->commit();
        flash(
            'success',
            'Pesanan diperbarui' . ($pay === 'lunas' && $oldPay !== 'lunas' ? ' dan integrasi inventory/finance diproses.' : '.')
        );
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('error', 'Gagal memperbarui pesanan: ' . $e->getMessage());
    }
    redirect(url('admin/pesanan/index.php'));
}

include __DIR__ . '/../_header.php';
?>
<div class="panel">
    <div class="panel-head">
        <h2>Semua Pesanan</h2>
        <span class="muted"><?= count($orders) ?> transaksi</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Resi</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                        <td>
                            <b><?= e($o['no_pesanan']) ?></b>
                            <small><?= date('d/m/Y H:i', strtotime($o['tanggal_pesanan'])) ?></small>
                        </td>
                        <td><?= e($o['nama_lengkap']) ?></td>
                        <td><?= rupiah((float)$o['total_bayar']) ?></td>
                        <td>
                            <select name="status_pembayaran">
                                <option value="belum_lunas" <?= $o['status_pembayaran'] === 'belum_lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                                <option value="lunas" <?= $o['status_pembayaran'] === 'lunas' ? 'selected' : '' ?>>Lunas</option>
                            </select>
                        </td>
                        <td>
                            <select name="status_pesanan">
                                <option value="menunggu_pembayaran" <?= $o['status_pesanan'] === 'menunggu_pembayaran' ? 'selected' : '' ?>>Menunggu</option>
                                <option value="diproses" <?= $o['status_pesanan'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                <option value="dikirim" <?= $o['status_pesanan'] === 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                <option value="selesai" <?= $o['status_pesanan'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                <option value="dibatalkan" <?= $o['status_pesanan'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                            </select>
                        </td>
                        <td>
                            <input class="table-input" name="nomor_resi" value="<?= e($o['nomor_resi'] ?? '') ?>" placeholder="Resi">
                        </td>
                        <td><button class="mini-btn" type="submit">Simpan</button></td>
                    </form>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../_footer.php'; ?>