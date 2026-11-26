<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/bom/index.php'));
verify_csrf();
$id = (int)$_POST['id'];
try {
    $pdo->prepare("DELETE FROM bom WHERE id=?")->execute([$id]);
    flash('success', 'Resep beserta komposisinya berhasil dihapus.');
} catch (Throwable $e) {
    flash('error', 'Gagal: ' . $e->getMessage());
}
redirect(url('admin/bom/index.php'));
