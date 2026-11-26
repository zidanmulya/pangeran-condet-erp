<?php
require_once __DIR__ . '/../includes/auth.php';
if (!hash_equals($_SESSION['_csrf'] ?? '', $_GET['token'] ?? '')) {
    http_response_code(419);
    exit('Token tidak valid.');
}
$id = (int)($_GET['id'] ?? 0);
unset($_SESSION['cart'][$id]);
flash('success', 'Produk dihapus dari keranjang.');
redirect(url('cart/index.php'));
