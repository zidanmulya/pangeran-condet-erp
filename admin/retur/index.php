<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Retur & Penukaran';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)$_POST['id'];
    $st = $pdo->prepare("UPDATE retur_pesanan SET status=? WHERE id=?");
    $st->execute([$_POST['status'], $id]);
    flash('success', 'Status retur diperbarui.');
    redirect(url('admin/retur/index.php'));
}
$rows = $pdo->query("SELECT r.*,o.no_pesanan,u.nama_lengkap FROM retur_pesanan r JOIN pesanan o ON o.id=r.pesanan_id JOIN pengguna u ON u.id=r.pengguna_id ORDER BY r.dibuat_pada DESC")->fetchAll();
include __DIR__ . '/../_header.php'; ?><section class="panel">
    <div class="panel-head">
        <h2>Pengajuan Retur / Penukaran</h2>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Pelanggan</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody><?php foreach ($rows as $r): ?><tr>
                        <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <td><?= e($r['no_pesanan']) ?></td>
                            <td><?= e($r['nama_lengkap']) ?></td>
                            <td><?= e($r['alasan']) ?></td>
                            <td><select name="status"><?php foreach (['diajukan', 'diproses', 'disetujui', 'ditolak', 'selesai'] as $st): ?><option <?= $r['status'] === $st ? 'selected' : '' ?>><?= $st ?></option><?php endforeach; ?></select></td>
                            <td><button class="mini-btn">Simpan</button></td>
                        </form>
                    </tr><?php endforeach; ?></tbody>
        </table>
    </div><?php if (!$rows): ?><div class="empty">
            <p>Belum ada pengajuan retur.</p>
        </div><?php endif; ?>
</section><?php include __DIR__ . '/../_footer.php'; ?>