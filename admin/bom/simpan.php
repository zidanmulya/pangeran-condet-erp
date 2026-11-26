<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/bom/index.php'));
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$kodeProduk = strtoupper(trim($_POST['kode_produk']));
$kodeRasa = strtoupper(trim($_POST['kode_rasa']));
$namaResep = trim($_POST['nama_resep']);
$rasa = trim($_POST['rasa']);
$basis = max(1, (int)$_POST['basis_gram']);
$catatan = trim($_POST['catatan']) ?: null;
try {
    if ($id) {
        $pdo->prepare("UPDATE bom SET kode_produk=?, kode_rasa=?, nama_resep=?, rasa=?, basis_gram=?, catatan=? WHERE id=?")
            ->execute([$kodeProduk, $kodeRasa, $namaResep, $rasa, $basis, $catatan, $id]);
        flash('success', 'Resep berhasil diperbarui.');
        redirect(url('admin/bom/form.php?id=' . $id));
    }
    $pdo->prepare("INSERT INTO bom (kode_produk, kode_rasa, nama_resep, rasa, basis_gram, catatan) VALUES (?,?,?,?,?,?)")
        ->execute([$kodeProduk, $kodeRasa, $namaResep, $rasa, $basis, $catatan]);
    $newId = (int)$pdo->lastInsertId();
    flash('success', 'Resep berhasil dibuat. Sekarang tambahkan komposisi bahannya.');
    redirect(url('admin/bom/form.php?id=' . $newId));
} catch (PDOException $e) {
    flash('error', 'Gagal menyimpan: kombinasi kode produk + kode rasa sudah dipakai resep lain.');
    redirect(url('admin/bom/form.php' . ($id ? '?id=' . $id : '')));
} catch (Throwable $e) {
    flash('error', 'Gagal: ' . $e->getMessage());
    redirect(url('admin/bom/index.php'));
}
