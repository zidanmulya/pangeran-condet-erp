<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/bom/index.php'));
verify_csrf();
$id = (int)$_POST['id'];
$bomId = (int)$_POST['bom_id'];
try {
    $pdo->prepare("DELETE FROM bom_detail WHERE id=? AND bom_id=?")->execute([$id, $bomId]);
    flash('success', 'Bahan dihapus dari resep.');
} catch (Throwable $e) {
    flash('error', 'Gagal: ' . $e->getMessage());
}
redirect(url('admin/bom/form.php?id=' . $bomId));
