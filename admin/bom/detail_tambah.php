<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/bom/index.php'));
verify_csrf();
$bomId = (int)$_POST['bom_id'];
$bahanId = (int)$_POST['bahan_baku_id'];
$kebutuhan = (float)$_POST['kebutuhan'];
try {
    if ($kebutuhan <= 0) throw new RuntimeException('Kebutuhan harus lebih dari nol.');
    $cek = $pdo->prepare("SELECT id FROM bom WHERE id=?");
    $cek->execute([$bomId]);
    if (!$cek->fetch()) throw new RuntimeException('Resep tidak ditemukan.');
    $pdo->prepare("INSERT INTO bom_detail (bom_id, bahan_baku_id, kebutuhan) VALUES (?,?,?)")
        ->execute([$bomId, $bahanId, $kebutuhan]);
    flash('success', 'Bahan ditambahkan ke resep.');
} catch (PDOException $e) {
    flash('error', 'Gagal: bahan ini sudah ada di resep (gunakan Edit untuk mengubah).');
} catch (Throwable $e) {
    flash('error', 'Gagal: ' . $e->getMessage());
}
redirect(url('admin/bom/form.php?id=' . $bomId));
