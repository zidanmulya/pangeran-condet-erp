<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$userId = (int)current_user()['id'];

$st = $pdo->prepare("
    SELECT w.id AS wishlist_id, p.*
    FROM wishlist w
    JOIN produk p ON p.id = w.produk_id
    WHERE w.pengguna_id = ? AND p.status = 'aktif'
    ORDER BY w.dibuat_pada DESC
");
$st->execute([$userId]);
$items = $st->fetchAll();

$pageTitle = 'Wishlist';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/flash.php';
?>
<main class="page account-layout">
    <aside class="account-side">
        <div class="avatar"><?= e(mb_strtoupper(mb_substr(current_user()['nama_lengkap'], 0, 1))) ?></div>
        <h3><?= e(current_user()['nama_lengkap']) ?></h3>
        <span><?= e(current_user()['email']) ?></span>
        <nav>
            <a href="<?= url('user/account.php') ?>">Profil</a>
            <a href="<?= url('user/pesanan.php') ?>">Pesanan</a>
            <a href="<?= url('user/tracking.php') ?>">Lacak Pesanan</a>
            <a class="active" href="<?= url('user/wishlist.php') ?>">Wishlist</a>
            <a href="<?= url('user/notifikasi.php') ?>">Notifikasi</a>
            <a href="<?= url('logout.php') ?>">Logout</a>
        </nav>
    </aside>

    <section class="account-content">
        <span class="eyebrow">SAVED</span>
        <h1>WISHLIST.</h1>

        <?php if (!$items): ?>
            <div class="empty" style="padding:40px 20px;">
                <h2>Belum ada produk di wishlist</h2>
                <p>Jelajahi produk lalu tekan ikon love untuk menyimpan.</p>
                <a class="btn primary" href="<?= url('produk/index.php') ?>">Lihat Produk</a>
            </div>
        <?php else: ?>
            <div class="wishlist-grid">
                <?php foreach ($items as $item): ?>
                    <article class="wishlist-card">
                        <a class="wishlist-thumb" href="<?= url('produk/detail.php?id=' . (int)$item['id']) ?>">
                            <img
                                src="<?= product_image($item['gambar']) ?>"
                                alt="<?= e($item['nama_produk']) ?>"
                                onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'">
                        </a>
                        <div class="wishlist-info">
                            <h3>
                                <a href="<?= url('produk/detail.php?id=' . (int)$item['id']) ?>">
                                    <?= e($item['nama_produk']) ?>
                                </a>
                            </h3>
                            <b><?= rupiah((float)$item['harga_jual']) ?></b>
                            <span class="muted"><?= (int)$item['stok'] ?> tersedia</span>

                            <div class="wishlist-actions">
                                <form action="<?= url('cart/tambah.php') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="produk_id" value="<?= (int)$item['id'] ?>">
                                    <input type="hidden" name="qty" value="1">
                                    <button class="btn primary small-btn" type="submit" <?= (int)$item['stok'] < 1 ? 'disabled' : '' ?>>
                                        Tambah ke Keranjang
                                    </button>
                                </form>

                                <form action="<?= url('user/wishlist-toggle.php') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="produk_id" value="<?= (int)$item['id'] ?>">
                                    <input type="hidden" name="redirect" value="<?= e(url('user/wishlist.php')) ?>">
                                    <button class="btn outline small-btn" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>