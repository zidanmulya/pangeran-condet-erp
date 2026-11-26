<?php require_once __DIR__ . '/../_guard.php';
if (!hash_equals($_SESSION['_csrf'] ?? '', $_GET['token'] ?? '')) exit('Token tidak valid.');
$id = (int)$_GET['id'];
try {
    $st = $pdo->prepare("DELETE FROM produk WHERE id=?");
    $st->execute([$id]);
    flash('success', 'Produk dihapus.');
} catch (Throwable $e) {
    flash('error', 'Produk tidak dapat dihapus karena sudah dipakai transaksi. Nonaktifkan saja.');
}
redirect(url('admin/produk/index.php'));
