<?php require_once __DIR__ . '/../_guard.php';
$active = 'produk';
$pageTitle = 'Master Produk';
$products = $pdo->query("SELECT p.*,k.nama_kategori FROM produk p JOIN kategori k ON k.id=p.kategori_id ORDER BY p.id DESC")->fetchAll();
include __DIR__ . '/../_header.php'; ?>
<div class="panel">
    <div class="panel-head">
        <h2>Daftar Produk</h2><a class="btn primary small-btn" href="<?= url('admin/produk/form.php') ?>">+ Tambah Produk</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>SKU</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody><?php foreach ($products as $p): ?><tr>
                        <td>
                            <div class="table-product"><img src="<?= product_image($p['gambar']) ?>" onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'"><b><?= e($p['nama_produk']) ?></b></div>
                        </td>
                        <td><?= e($p['kode_produk']) ?></td>
                        <td><?= e($p['nama_kategori']) ?></td>
                        <td><?= rupiah($p['harga_jual']) ?></td>
                        <td><?= (int)$p['stok'] ?></td>
                        <td><span class="badge <?= badge_class($p['status']) ?>"><?= e($p['status']) ?></span></td>
                        <td><a href="<?= url('admin/produk/form.php?id=' . $p['id']) ?>">Edit</a> · <a class="danger-text" onclick="return confirm('Hapus produk?')" href="<?= url('admin/produk/delete.php?id=' . $p['id'] . '&token=' . csrf_token()) ?>">Hapus</a></td>
                    </tr><?php endforeach; ?></tbody>
        </table>
    </div>
</div><?php include __DIR__ . '/../_footer.php'; ?>