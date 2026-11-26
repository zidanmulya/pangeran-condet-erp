<?php
require_once __DIR__ . '/../includes/auth.php';
$q = trim($_GET['q'] ?? '');
$cat = (int)($_GET['kategori'] ?? 0);
$where = ["p.status='aktif'"];
$params = [];
if ($q !== '') {
    $where[] = "(p.nama_produk LIKE ? OR p.kode_produk LIKE ? OR p.deskripsi LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($cat) {
    $where[] = "p.kategori_id=?";
    $params[] = $cat;
}
$sql = "SELECT p.*,k.nama_kategori FROM produk p JOIN kategori k ON k.id=p.kategori_id WHERE " . implode(' AND ', $where) . " ORDER BY p.id DESC";
$st = $pdo->prepare($sql);
$st->execute($params);
$products = $st->fetchAll();
$categories = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$pageTitle = 'Produk';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="page">
    <div class="page-hero"><span class="eyebrow">PANGERAN CONDET MENU</span>
        <h1>CRUNCH COLLECTION.</h1>
        <p>Semua rasa favorit, satu tempat.</p>
    </div>
    <div class="filter-row"><a class="<?= !$cat ? 'active' : '' ?>" href="<?= url('produk/index.php') ?>">Semua</a><?php foreach ($categories as $c): ?><a class="<?= $cat === $c['id'] ? 'active' : '' ?>" href="<?= url('produk/index.php?kategori=' . $c['id']) ?>"><?= e($c['nama_kategori']) ?></a><?php endforeach; ?></div>
    <div class="product-grid four"><?php foreach ($products as $p): ?><article class="product-card"><a class="product-image" href="<?= url('produk/detail.php?id=' . $p['id']) ?>"><img src="<?= product_image($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>" onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'"></a>
                <div class="product-info">

                    <a class="product-text-link" href="<?= url('produk/detail.php?id=' . $p['id']) ?>">
                        <span class="category"><?= e($p['nama_kategori']) ?></span>

                        <h3><?= e($p['nama_produk']) ?></h3>

                        <strong><?= rupiah($p['harga_jual']) ?></strong>

                        <p>Stok <?= (int)$p['stok'] ?> • <?= e($p['ukuran']) ?></p>
                    </a>

                    <a class="mini-btn" href="<?= url('produk/detail.php?id=' . $p['id']) ?>">
                        Lihat Detail
                    </a>

                </div>
            </article><?php endforeach; ?></div>
    <?php if (!$products): ?><div class="empty">
            <h3>Belum menemukan snack yang cocok.</h3><a href="<?= url('produk/index.php') ?>">Reset pencarian</a>
        </div><?php endif; ?>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>