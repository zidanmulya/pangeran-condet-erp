<?php
require_once __DIR__ . '/../_guard.php';

if (!hash_equals($_SESSION['_csrf'] ?? '', $_GET['token'] ?? '')) {
    exit('Token tidak valid.');
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    flash('error', 'ID artikel tidak valid.');
    redirect(url('admin/artikel/index.php'));
}

try {
    $st = $pdo->prepare('DELETE FROM artikel WHERE id = ?');
    $st->execute([$id]);
    if ($st->rowCount() > 0) {
        flash('success', 'Artikel berhasil dihapus.');
    } else {
        flash('error', 'Artikel tidak ditemukan.');
    }
} catch (Throwable $e) {
    flash('error', 'Gagal menghapus artikel: ' . $e->getMessage());
}

redirect(url('admin/artikel/index.php'));
