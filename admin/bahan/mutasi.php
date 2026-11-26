<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/bahan/index.php'));
verify_csrf();
$id = (int)$_POST['bahan_baku_id'];
$qty = (float)$_POST['jumlah'];
$jenis = $_POST['jenis_mutasi'] === 'penyesuaian' ? 'penyesuaian' : 'restock';
$ket = trim($_POST['keterangan']) ?: 'Mutasi manual admin';
try {
    if ($qty <= 0) throw new RuntimeException('Jumlah harus lebih dari nol.');
    $pdo->beginTransaction();
    $s = $pdo->prepare("SELECT stok, satuan_beli FROM bahan_baku WHERE id=? FOR UPDATE");
    $s->execute([$id]);
    $b = $s->fetch();
    if (!$b) throw new RuntimeException('Bahan tidak ditemukan.');
    $before = (float)$b['stok'];
    $after = $jenis === 'restock' ? $before + $qty : $qty;
    $jumlah = $after - $before;
    $pdo->prepare("UPDATE bahan_baku SET stok=? WHERE id=?")->execute([$after, $id]);
    $ref = ($jenis === 'restock' ? 'RESTOCK-' : 'OPNAME-') . date('YmdHis');
    $pdo->prepare("INSERT INTO mutasi_bahan (bahan_baku_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([$id, $jenis, $jumlah, $before, $after, $ref, $ket, current_user()['id']]);
    $pdo->commit();
    flash('success', 'Mutasi stok bahan berhasil.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Gagal: ' . $e->getMessage());
}
redirect(url('admin/bahan/index.php'));
