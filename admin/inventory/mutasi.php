<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/inventory/index.php'));
verify_csrf();
$id = (int)$_POST['produk_id'];
$qty = max(1, (int)$_POST['jumlah']);
$type = $_POST['jenis_mutasi'] === 'penyesuaian_opname' ? 'penyesuaian_opname' : 'masuk_restock';
try {
    $pdo->beginTransaction();
    $s = $pdo->prepare("SELECT stok,nama_produk FROM produk WHERE id=? FOR UPDATE");
    $s->execute([$id]);
    $p = $s->fetch();
    if (!$p) throw new RuntimeException('Produk tidak ditemukan.');
    $before = (int)$p['stok'];
    $after = $type === 'masuk_restock' ? $before + $qty : $qty;
    $jumlah = $after - $before;
    $pdo->prepare("UPDATE produk SET stok=? WHERE id=?")->execute([$after, $id]);
    $pdo->prepare("INSERT INTO mutasi_stok (produk_id,jenis_mutasi,jumlah,stok_sebelum,stok_sesudah,nomor_referensi,keterangan,pengguna_id) VALUES (?,?,?,?,?,?,?,?)")->execute([$id, $type, $jumlah, $before, $after, 'OPNAME-' . date('YmdHis'), 'Mutasi manual admin', current_user()['id']]);
    $pdo->commit();
    flash('success', 'Mutasi stok berhasil.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Gagal: ' . $e->getMessage());
}
redirect(url('admin/inventory/index.php'));
