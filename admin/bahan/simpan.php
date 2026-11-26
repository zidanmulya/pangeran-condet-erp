<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/bahan/index.php'));
verify_csrf();
$id = (int)($_POST['id'] ?? 0);
$kode = strtoupper(trim($_POST['kode']));
$nama = trim($_POST['nama']);
$jenis = $_POST['jenis'] === 'kemasan' ? 'kemasan' : 'bahan';
$satuanBeli = trim($_POST['satuan_beli']);
$hargaBeli = max(0, (float)$_POST['harga_beli']);
$isiPerSatuan = max(0.01, (float)$_POST['isi_per_satuan']);
$unitDasar = trim($_POST['unit_dasar']);
$stokMin = max(0, (float)$_POST['stok_minimum']);
$ket = trim($_POST['keterangan']) ?: null;
try {
    if ($id) {
        $pdo->prepare("UPDATE bahan_baku SET kode=?, nama=?, jenis=?, satuan_beli=?, harga_beli=?, isi_per_satuan=?, unit_dasar=?, stok_minimum=?, keterangan=? WHERE id=?")
            ->execute([$kode, $nama, $jenis, $satuanBeli, $hargaBeli, $isiPerSatuan, $unitDasar, $stokMin, $ket, $id]);
        flash('success', 'Bahan berhasil diperbarui.');
    } else {
        $stokAwal = max(0, (float)$_POST['stok']);
        $pdo->beginTransaction();
        $pdo->prepare("INSERT INTO bahan_baku (kode, nama, jenis, satuan_beli, harga_beli, isi_per_satuan, unit_dasar, stok, stok_minimum, keterangan) VALUES (?,?,?,?,?,?,?,?,?,?)")
            ->execute([$kode, $nama, $jenis, $satuanBeli, $hargaBeli, $isiPerSatuan, $unitDasar, $stokAwal, $stokMin, $ket]);
        if ($stokAwal > 0) {
            $newId = (int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO mutasi_bahan (bahan_baku_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id) VALUES (?,?,?,?,?,?,?,?)")
                ->execute([$newId, 'restock', $stokAwal, 0, $stokAwal, 'INIT-' . date('YmdHis'), 'Stok awal bahan', current_user()['id']]);
        }
        $pdo->commit();
        flash('success', 'Bahan baru berhasil ditambahkan.');
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Gagal menyimpan: kode bahan sudah dipakai.');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Gagal: ' . $e->getMessage());
}
redirect(url('admin/bahan/index.php'));
