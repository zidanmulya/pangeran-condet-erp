<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Inventory & Warehouse';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)$_POST['produk_id'];
    $qty = (int)$_POST['jumlah'];
    $type = $_POST['jenis_mutasi'];
    $st = $pdo->prepare("SELECT stok,nama_produk FROM produk WHERE id=? FOR UPDATE");
    $pdo->execute([$id]);
}
$products = $pdo->query("SELECT * FROM produk ORDER BY stok ASC")->fetchAll();
$mutasi = $pdo->query("SELECT m.*,p.nama_produk FROM mutasi_stok m JOIN produk p ON p.id=m.produk_id ORDER BY m.tanggal DESC LIMIT 30")->fetchAll();
include __DIR__ . '/../_header.php'; ?>
<div class="admin-two">
    <section class="panel">
        <div class="panel-head">
            <h2>Restock / Penyesuaian</h2>
        </div>
        <form method="post" action="<?= url('admin/inventory/mutasi.php') ?>" class="form-stack"><?= csrf_field() ?><label>Produk<select name="produk_id"><?php foreach ($products as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['nama_produk']) ?> — stok <?= $p['stok'] ?></option><?php endforeach; ?></select></label><label>Jenis<select name="jenis_mutasi">
                    <option value="masuk_restock">Restock Masuk</option>
                    <option value="penyesuaian_opname">Penyesuaian Opname</option>
                </select></label><label>Jumlah<input type="number" name="jumlah" min="1" required></label><button class="btn primary">Simpan Mutasi</button></form>
    </section>
    <section class="panel">
        <h2>Stok Saat Ini</h2><?php foreach ($products as $p): ?><div class="stock-row">
                <div><b><?= e($p['nama_produk']) ?></b><small><?= e($p['kode_produk']) ?></small></div><strong class="<?= $p['stok'] <= $p['stok_minimum'] ? 'stock-critical' : '' ?>"><?= (int)$p['stok'] ?></strong>
            </div><?php endforeach; ?>
    </section>
</div>
<section class="panel">
    <h2>Kartu Mutasi Stok</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Produk</th>
                    <th>Jenis</th>
                    <th>Qty</th>
                    <th>Sebelum</th>
                    <th>Sesudah</th>
                    <th>Referensi</th>
                </tr>
            </thead>
            <tbody><?php foreach ($mutasi as $m): ?><tr>
                        <td><?= date('d/m H:i', strtotime($m['tanggal'])) ?></td>
                        <td><?= e($m['nama_produk']) ?></td>
                        <td><?= e($m['jenis_mutasi']) ?></td>
                        <td><?= (int)$m['jumlah'] ?></td>
                        <td><?= (int)$m['stok_sebelum'] ?></td>
                        <td><?= (int)$m['stok_sesudah'] ?></td>
                        <td><?= e($m['nomor_referensi'] ?? '-') ?></td>
                    </tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section><?php include __DIR__ . '/../_footer.php'; ?>