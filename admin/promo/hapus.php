<?php
require_once __DIR__ . '/../_guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(url('admin/promo/index.php'));
}

verify_csrf();

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    flash('error', 'ID promo tidak valid.');
    redirect(url('admin/promo/index.php'));
}

try {
    $pdo->beginTransaction();
    $pdo->prepare('DELETE FROM promo_produk WHERE promo_id = ?')->execute([$id]);
    $st = $pdo->prepare('DELETE FROM promo WHERE id = ?');
    $st->execute([$id]);

    if ($st->rowCount() > 0) {
        $pdo->commit();
        flash('success', 'Promo berhasil dihapus.');
    } else {
        $pdo->rollBack();
        flash('error', 'Promo tidak ditemukan.');
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Gagal menghapus promo: ' . $e->getMessage());
}

redirect(url('admin/promo/index.php'));