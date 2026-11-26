<?php
require_once __DIR__ . '/../includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('produk/index.php'));
verify_csrf();
$id = (int)($_POST['produk_id'] ?? 0);
$qty = max(1, (int)($_POST['qty'] ?? 1));
$st = $pdo->prepare("SELECT id,stok,nama_produk FROM produk WHERE id=? AND status='aktif'");
$st->execute([$id]);
$p = $st->fetch();
if (!$p) {
    flash('error', 'Produk tidak ditemukan.');
    redirect(url('produk/index.php'));
}
$current = (int)(cart()[$id] ?? 0);
$new = min($current + $qty, (int)$p['stok']);
$_SESSION['cart'][$id] = $new;
flash('success', $p['nama_produk'] . ' ditambahkan ke keranjang.');
redirect($_SERVER['HTTP_REFERER'] ?? url('cart/index.php'));
