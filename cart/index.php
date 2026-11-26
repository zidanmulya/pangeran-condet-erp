<?php
require_once __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($_POST['qty'] ?? [] as $id => $qty) {
        $id = (int)$id;
        $qty = max(0, (int)$qty);
        if ($qty === 0) unset($_SESSION['cart'][$id]);
        else $_SESSION['cart'][$id] = $qty;
    }
    flash('success', 'Keranjang diperbarui.');
    redirect(url('cart/index.php'));
}
$items = cart_items($pdo);
$subtotal = array_sum(array_column($items, 'subtotal'));
$ongkir = $items ? 10000 : 0;
$total = $subtotal + $ongkir;
$pageTitle = 'Keranjang';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/flash.php';
?>
<main class="page">
    <div class="page-hero small"><span class="eyebrow">YOUR BAG</span>
        <h1>CRUNCH CART.</h1>
    </div>
    <?php if (!$items): ?><div class="empty">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.4L21 8H7" />
                    <circle cx="10" cy="20" r="1.3" />
                    <circle cx="18" cy="20" r="1.3" />
                </svg>
            </div>
            <h2>Keranjang masih kosong.</h2>
            <p>Isi dengan sesuatu yang renyah.</p><a class="btn primary" href="<?= url('produk/index.php') ?>">Belanja Sekarang</a>
        </div>
    <?php else: ?><form method="post"><?= csrf_field() ?><div class="cart-layout">
                <div class="cart-list"><?php foreach ($items as $i): ?><article class="cart-row"><img src="<?= product_image($i['gambar']) ?>" onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'" alt="">
                            <div class="cart-main"><span><?= e($i['nama_kategori']) ?></span>
                                <h3><?= e($i['nama_produk']) ?></h3>
                                <p><?= rupiah($i['harga_jual']) ?></p>
                            </div><input class="qty" type="number" min="0" max="<?= (int)$i['stok'] ?>" name="qty[<?= $i['id'] ?>]" value="<?= $i['qty'] ?>"><strong><?= rupiah($i['subtotal']) ?></strong><a class="remove" href="<?= url('cart/hapus.php?id=' . $i['id'] . '&token=' . csrf_token()) ?>">×</a>
                        </article><?php endforeach; ?><button class="btn outline">Update Keranjang</button></div>
                <aside class="summary">
                    <h3>Order Summary</h3>
                    <div><span>Subtotal</span><b><?= rupiah($subtotal) ?></b></div>
                    <div><span>Pengiriman</span><b><?= rupiah($ongkir) ?></b></div>
                    <hr>
                    <div class="total"><span>Total</span><b><?= rupiah($total) ?></b></div><a class="btn primary full" href="<?= url('checkout/index.php') ?>">Checkout →</a>
                    <p class="muted" style="margin-top:10px;font-size:12px">Punya kode promo? Masukkan di halaman checkout.</p>
                </aside>
            </div>
        </form><?php endif; ?>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>