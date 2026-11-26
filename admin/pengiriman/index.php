<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Manajemen Pengiriman';
$orders = $pdo->query("SELECT o.*,u.nama_lengkap FROM pesanan o JOIN pengguna u ON u.id=o.pengguna_id WHERE o.status_pesanan IN ('diproses','dikirim','selesai') ORDER BY o.tanggal_pesanan DESC")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)$_POST['id'];
    $st = $pdo->prepare("UPDATE pesanan SET status_pesanan=?,kurir=?,nomor_resi=? WHERE id=?");
    $st->execute([$_POST['status'], trim($_POST['kurir']), trim($_POST['resi']) ?: null, $id]);
    flash('success', 'Pengiriman diperbarui.');
    redirect(url('admin/pengiriman/index.php'));
}
include __DIR__ . '/../_header.php'; ?><section class="panel">
    <div class="panel-head">
        <h2>Pengiriman</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Penerima</th>
                    <th>Kurir</th>
                    <th>Resi</th>
                    <th>Status</th>
                    <th>Simpan</th>
                </tr>
            </thead>
            <tbody><?php foreach ($orders as $o): ?><tr>
                        <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $o['id'] ?>">
                            <td><?= e($o['no_pesanan']) ?></td>
                            <td><?= e($o['nama_penerima']) ?></td>
                            <td><select name="kurir">
                                    <option <?= $o['kurir'] === 'JNE Regular' ? 'selected' : '' ?>>JNE Regular</option>
                                    <option <?= $o['kurir'] === 'J&T Express' ? 'selected' : '' ?>>J&T Express</option>
                                    <option <?= $o['kurir'] === 'SiCepat' ? 'selected' : '' ?>>SiCepat</option>
                                </select></td>
                            <td><input class="table-input" name="resi" value="<?= e($o['nomor_resi'] ?? '') ?>"></td>
                            <td><select name="status">
                                    <option value="diproses" <?= $o['status_pesanan'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                    <option value="dikirim" <?= $o['status_pesanan'] === 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                    <option value="selesai" <?= $o['status_pesanan'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                </select></td>
                            <td><button class="mini-btn">Simpan</button></td>
                        </form>
                    </tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section><?php include __DIR__ . '/../_footer.php'; ?>