<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(url('produk/index.php'));
}

verify_csrf();

$produkId = (int)($_POST['produk_id'] ?? 0);
$redirectTo = trim($_POST['redirect'] ?? '');
$userId = (int)current_user()['id'];

if ($produkId < 1) {
    flash('error', 'Produk tidak valid.');
    redirect($redirectTo !== '' ? $redirectTo : url('produk/index.php'));
}

// Pastikan produk ada & aktif
$st = $pdo->prepare("SELECT id FROM produk WHERE id = ? AND status = 'aktif'");
$st->execute([$produkId]);
if (!$st->fetch()) {
    flash('error', 'Produk tidak ditemukan.');
    redirect($redirectTo !== '' ? $redirectTo : url('produk/index.php'));
}

// Cek apakah sudah ada di wishlist
$cek = $pdo->prepare("SELECT id FROM wishlist WHERE pengguna_id = ? AND produk_id = ?");
$cek->execute([$userId, $produkId]);
$exist = $cek->fetch();

if ($exist) {
    $del = $pdo->prepare("DELETE FROM wishlist WHERE id = ? AND pengguna_id = ?");
    $del->execute([(int)$exist['id'], $userId]);
    flash('success', 'Produk dihapus dari wishlist.');
} else {
    $ins = $pdo->prepare("INSERT INTO wishlist (pengguna_id, produk_id) VALUES (?, ?)");
    $ins->execute([$userId, $produkId]);
    flash('success', 'Produk ditambahkan ke wishlist.');
}

redirect($redirectTo !== '' ? $redirectTo : url('produk/detail.php?id=' . $produkId));
