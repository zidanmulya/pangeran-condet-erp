<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/bahan/index.php'));
verify_csrf();
$id = (int)$_POST['id'];
try {
    $pdo->prepare("DELETE FROM bahan_baku WHERE id=?")->execute([$id]);
    flash('success', 'Bahan berhasil dihapus.');
} catch (PDOException $e) {
    flash('error', 'Gagal: bahan masih dipakai di BOM, hapus dari resep dulu.');
} catch (Throwable $e) {
    flash('error', 'Gagal: ' . $e->getMessage());
}
redirect(url('admin/bahan/index.php'));
