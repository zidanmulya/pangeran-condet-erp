<?php
require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Manajemen Pembayaran';
$orders = $pdo->query("SELECT o.*, u.nama_lengkap FROM pesanan o JOIN pengguna u ON u.id = o.pengguna_id ORDER BY o.tanggal_pesanan DESC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)$_POST['id'];
    $newStatus = $_POST['status_pembayaran'] === 'lunas' ? 'lunas' : 'belum_lunas';

    try {
        $pdo->beginTransaction();

        $s = $pdo->prepare("SELECT * FROM pesanan WHERE id = ? FOR UPDATE");
        $s->execute([$id]);
        $order = $s->fetch();
        if (!$order) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        $oldStatus = $order['status_pembayaran'];
        $pdo->prepare("UPDATE pesanan SET status_pembayaran = ? WHERE id = ?")->execute([$newStatus, $id]);

        if ($newStatus === 'lunas' && $oldStatus !== 'lunas') {
            $order['status_pembayaran'] = 'lunas';
            process_order_payment_lunas($pdo, $order);
        }

        $pdo->commit();
        flash(
            'success',
            'Status pembayaran diperbarui' . ($newStatus === 'lunas' && $oldStatus !== 'lunas' ? ' dan integrasi inventory/finance diproses.' : '.')
        );
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        flash('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
    }
    redirect(url('admin/pembayaran/index.php'));
}

include __DIR__ . '/../_header.php';
?>
<section class="panel">
    <div class="panel-head">
        <h2>Verifikasi Pembayaran</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Pelanggan</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Bukti Transfer</th>
                    <th>Status</th>
                    <th>Aksi</th>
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
                        <td><?= e(str_replace('_', ' ', $o['metode_pembayaran'])) ?></td>
                        <td><?= rupiah((float)$o['total_bayar']) ?></td>
                        <td>
                            <?php if (!empty($o['bukti_transfer'])): ?>
                                <a href="<?= url($o['bukti_transfer']) ?>" target="_blank" rel="noopener">Lihat bukti</a>
                            <?php elseif ($o['metode_pembayaran'] === 'transfer_bank'): ?>
                                <span class="muted">Belum upload</span>
                            <?php else: ?>
                                <span class="muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <select name="status_pembayaran">
                                <option value="belum_lunas" <?= $o['status_pembayaran'] === 'belum_lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                                <option value="lunas" <?= $o['status_pembayaran'] === 'lunas' ? 'selected' : '' ?>>Lunas</option>
                            </select>
                        </td>
                        <td><button class="mini-btn" type="submit">Update</button></td>
                    </form>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../_footer.php'; ?>