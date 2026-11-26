<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Form Bahan Baku';
$id = (int)($_GET['id'] ?? 0);
$b = null;
if ($id) {
    $s = $pdo->prepare("SELECT * FROM bahan_baku WHERE id=?");
    $s->execute([$id]);
    $b = $s->fetch();
    if (!$b) redirect(url('admin/bahan/index.php'));
}
$active = 'bahan';
include __DIR__ . '/../_header.php'; ?>
<section class="panel narrow-panel">
    <div class="panel-head">
        <h2><?= $b ? 'Edit Bahan' : 'Tambah Bahan' ?></h2>
        <a href="<?= url('admin/bahan/index.php') ?>">← Kembali ke Daftar Bahan</a>
    </div>
    <form method="post" action="<?= url('admin/bahan/simpan.php') ?>" class="form-stack"><?= csrf_field() ?>
        <?php if ($b): ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><?php endif; ?>
        <div class="form-grid">
            <label>Kode Bahan<input type="text" name="kode" maxlength="20" required placeholder="misal: RM017 / PK005" value="<?= e($b['kode'] ?? '') ?>"></label>
            <label>Jenis
                <select name="jenis">
                    <option value="bahan" <?= ($b['jenis'] ?? '') === 'bahan' ? 'selected' : '' ?>>Bahan</option>
                    <option value="kemasan" <?= ($b['jenis'] ?? '') === 'kemasan' ? 'selected' : '' ?>>Kemasan</option>
                </select>
            </label>
        </div>
        <label>Nama Bahan<input type="text" name="nama" maxlength="120" required placeholder="misal: Gula Pasir" value="<?= e($b['nama'] ?? '') ?>"></label>
        <div class="form-grid">
            <label>Satuan Beli
                <select name="satuan_beli">
                    <?php foreach (['kg', 'liter', 'pcs'] as $sat): ?>
                        <option value="<?= $sat ?>" <?= ($b['satuan_beli'] ?? '') === $sat ? 'selected' : '' ?>><?= $sat ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Harga Beli / Satuan Beli (Rp)<input type="number" name="harga_beli" min="0" step="100" required value="<?= (int)($b['harga_beli'] ?? 0) ?>"></label>
        </div>
        <div class="form-grid">
            <label>Isi per Satuan Beli<input type="number" name="isi_per_satuan" min="0.01" step="0.01" required value="<?= (float)($b['isi_per_satuan'] ?? 1) ?>" placeholder="1 kg = 1000 (gram)"></label>
            <label>Unit Dasar (untuk BOM)
                <select name="unit_dasar">
                    <?php foreach (['gram', 'ml', 'pcs'] as $u): ?>
                        <option value="<?= $u ?>" <?= ($b['unit_dasar'] ?? '') === $u ? 'selected' : '' ?>><?= $u ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <div class="form-grid">
            <label>Stok Awal (satuan beli)<input type="number" name="stok" min="0" step="0.01" value="<?= (float)($b['stok'] ?? 0) ?>" <?= $b ? 'disabled' : '' ?>></label>
            <label>Stok Minimum (peringatan)<input type="number" name="stok_minimum" min="0" step="0.01" required value="<?= (float)($b['stok_minimum'] ?? 0) ?>"></label>
        </div>
        <label>Keterangan<input type="text" name="keterangan" maxlength="200" placeholder="Opsional" value="<?= e($b['keterangan'] ?? '') ?>"></label>
        <button class="btn primary"><?= $b ? 'Simpan Perubahan' : 'Simpan Bahan' ?></button>
    </form>
    <?php if ($b): ?>
        <form method="post" action="<?= url('admin/bahan/hapus.php') ?>" class="inline-form" style="margin-top:15px" onsubmit="return confirm('Hapus bahan <?= e($b['nama']) ?>? Bahan yang dipakai di BOM tidak bisa dihapus.')"><?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
            <button class="link-btn danger-text">Hapus bahan ini</button>
        </form>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../_footer.php'; ?>