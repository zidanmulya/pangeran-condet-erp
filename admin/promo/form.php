<?php
require_once __DIR__ . '/../_guard.php';
$active = 'promo';

$id = (int)($_GET['id'] ?? 0);
$p = [
    'nama_promo'   => '',
    'deskripsi'    => '',
    'kode'         => '',
    'tipe'         => 'persen',
    'nilai'        => '',
    'min_belanja'  => '0',
    'hari_berlaku' => 'semua',
    'mulai'        => date('Y-m-d'),
    'selesai'      => date('Y-m-d', strtotime('+30 days')),
    'status'       => 'aktif',
];
$selectedProduk = [];

if ($id) {
    $st = $pdo->prepare('SELECT * FROM promo WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) {
        flash('error', 'Promo tidak ditemukan.');
        redirect(url('admin/promo/index.php'));
    }
    $p = $row;

    $st2 = $pdo->prepare('SELECT produk_id FROM promo_produk WHERE promo_id = ?');
    $st2->execute([$id]);
    $selectedProduk = $st2->fetchAll(PDO::FETCH_COLUMN);
}

$allProduk = $pdo->query("SELECT id, kode_produk, nama_produk FROM produk WHERE status = 'aktif' ORDER BY nama_produk")->fetchAll();

// --- Simpan ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nama        = trim($_POST['nama_promo'] ?? '');
    $deskripsi   = trim($_POST['deskripsi'] ?? '');
    $kode        = strtoupper(trim($_POST['kode'] ?? ''));
    $tipe        = $_POST['tipe'] === 'nominal' ? 'nominal' : 'persen';
    $nilai       = (float)($_POST['nilai'] ?? 0);
    $minBelanja  = (float)($_POST['min_belanja'] ?? 0);
    $hariBerlaku = $_POST['hari_berlaku'] === 'weekend' ? 'weekend' : 'semua';
    $mulai       = $_POST['mulai'] ?? '';
    $selesai     = $_POST['selesai'] ?? '';
    $status      = $_POST['status'] === 'nonaktif' ? 'nonaktif' : 'aktif';
    $produkIds   = array_map('intval', $_POST['produk_ids'] ?? []);

    $errors = [];
    if ($nama === '') $errors[] = 'Nama promo wajib diisi.';
    if ($nilai <= 0) $errors[] = 'Nilai diskon harus lebih dari 0.';
    if ($tipe === 'persen' && $nilai > 100) $errors[] = 'Diskon persen tidak boleh lebih dari 100.';
    if ($mulai === '' || $selesai === '') $errors[] = 'Tanggal mulai dan selesai wajib diisi.';
    if ($mulai && $selesai && $selesai < $mulai) $errors[] = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';

    if ($errors) {
        flash('error', implode(' ', $errors));
        $p = array_merge($p, [
            'nama_promo' => $nama, 'deskripsi' => $deskripsi, 'kode' => $kode,
            'tipe' => $tipe, 'nilai' => $nilai, 'min_belanja' => $minBelanja,
            'hari_berlaku' => $hariBerlaku, 'mulai' => $mulai, 'selesai' => $selesai, 'status' => $status,
        ]);
        $selectedProduk = $produkIds;
    } else {
        try {
            $pdo->beginTransaction();

            if ($id) {
                $st = $pdo->prepare("
                    UPDATE promo SET
                        nama_promo=?, deskripsi=?, kode=?, tipe=?, nilai=?,
                        min_belanja=?, hari_berlaku=?, mulai=?, selesai=?, status=?
                    WHERE id=?
                ");
                $st->execute([$nama, $deskripsi ?: null, $kode ?: null, $tipe, $nilai, $minBelanja, $hariBerlaku, $mulai, $selesai, $status, $id]);
            } else {
                $st = $pdo->prepare("
                    INSERT INTO promo (nama_promo, deskripsi, kode, tipe, nilai, min_belanja, hari_berlaku, mulai, selesai, status)
                    VALUES (?,?,?,?,?,?,?,?,?,?)
                ");
                $st->execute([$nama, $deskripsi ?: null, $kode ?: null, $tipe, $nilai, $minBelanja, $hariBerlaku, $mulai, $selesai, $status]);
                $id = (int)$pdo->lastInsertId();
            }

            // Sync produk
            $pdo->prepare('DELETE FROM promo_produk WHERE promo_id = ?')->execute([$id]);
            if ($produkIds) {
                $ins = $pdo->prepare('INSERT INTO promo_produk (promo_id, produk_id) VALUES (?, ?)');
                foreach ($produkIds as $pid) {
                    if ($pid > 0) $ins->execute([$id, $pid]);
                }
            }

            $pdo->commit();
            flash('success', isset($_GET['id']) ? 'Promo berhasil diperbarui.' : 'Promo berhasil dibuat.');
            redirect(url('admin/promo/index.php'));
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }
}

$pageTitle = $id ? 'Edit Promo' : 'Tambah Promo';
include __DIR__ . '/../_header.php';
?>
<section class="panel narrow-panel">
    <div class="panel-head">
        <h2><?= $id ? 'Edit Promo' : 'Tambah Promo' ?></h2>
        <a href="<?= url('admin/promo/index.php') ?>">← Kembali ke Daftar</a>
    </div>

    <form method="post" class="form-stack">
        <?= csrf_field() ?>

        <label>Nama Promo
            <input type="text" name="nama_promo" value="<?= e($p['nama_promo']) ?>" required maxlength="150" placeholder="Contoh: Weekend Crunch 20% Off">
        </label>

        <label>Deskripsi singkat (tampil di halaman Promo)
            <textarea name="deskripsi" rows="2" maxlength="255" placeholder="Penjelasan singkat untuk pelanggan"><?= e($p['deskripsi'] ?? '') ?></textarea>
        </label>

        <div class="form-grid">
            <label>Kode Promo
                <input type="text" name="kode" value="<?= e($p['kode'] ?? '') ?>" maxlength="50" placeholder="WEEKEND20" style="text-transform:uppercase">
            </label>
            <label>Status
                <select name="status">
                    <option value="aktif" <?= ($p['status'] ?? '') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="nonaktif" <?= ($p['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </label>
        </div>

        <div class="form-grid">
            <label>Tipe Diskon
                <select name="tipe">
                    <option value="persen" <?= ($p['tipe'] ?? '') === 'persen' ? 'selected' : '' ?>>Persen (%)</option>
                    <option value="nominal" <?= ($p['tipe'] ?? '') === 'nominal' ? 'selected' : '' ?>>Nominal (Rp)</option>
                </select>
            </label>
            <label>Nilai
                <input type="number" name="nilai" value="<?= e((string)$p['nilai']) ?>" min="0" step="0.01" required>
            </label>
        </div>

        <div class="form-grid">
            <label>Minimal Belanja (Rp)
                <input type="number" name="min_belanja" value="<?= e((string)$p['min_belanja']) ?>" min="0" step="1000">
                <small class="muted">Isi 0 jika tidak ada minimal</small>
            </label>
            <label>Hari Berlaku
                <select name="hari_berlaku">
                    <option value="semua" <?= ($p['hari_berlaku'] ?? '') === 'semua' ? 'selected' : '' ?>>Setiap hari</option>
                    <option value="weekend" <?= ($p['hari_berlaku'] ?? '') === 'weekend' ? 'selected' : '' ?>>Hanya Sabtu & Minggu</option>
                </select>
            </label>
        </div>

        <div class="form-grid">
            <label>Tanggal Mulai
                <input type="date" name="mulai" value="<?= e($p['mulai']) ?>" required>
            </label>
            <label>Tanggal Selesai
                <input type="date" name="selesai" value="<?= e($p['selesai']) ?>" required>
            </label>
        </div>

        <label>Produk yang ikut promo
            <small class="muted" style="display:block;margin-bottom:6px;">
                Kosongkan = berlaku untuk <b>semua produk</b>. Centang spesifik jika hanya produk tertentu.
            </small>
            <div style="max-height:220px;overflow-y:auto;border:1px solid #e4dfd4;border-radius:8px;padding:10px;background:#faf9f7;">
                <?php foreach ($allProduk as $prod): ?>
                    <label style="display:flex;align-items:center;gap:8px;padding:4px 0;font-weight:400;">
                        <input type="checkbox" name="produk_ids[]" value="<?= (int)$prod['id'] ?>"
                            <?= in_array((int)$prod['id'], array_map('intval', $selectedProduk), true) ? 'checked' : '' ?>>
                        <span>[<?= e($prod['kode_produk']) ?>] <?= e($prod['nama_produk']) ?></span>
                    </label>
                <?php endforeach; ?>
                <?php if (!$allProduk): ?>
                    <p class="muted">Belum ada produk aktif.</p>
                <?php endif; ?>
            </div>
        </label>

        <div style="display:flex;gap:10px;margin-top:10px;">
            <button type="submit" class="btn primary"><?= $id ? 'Simpan Perubahan' : 'Buat Promo' ?></button>
            <a href="<?= url('admin/promo/index.php') ?>" class="btn">Batal</a>
        </div>
    </form>
</section>
<?php include __DIR__ . '/../_footer.php'; ?>