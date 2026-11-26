<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Form BOM / Resep';
$id = (int)($_GET['id'] ?? 0);
$bom = null;
$details = [];
if ($id) {
    $s = $pdo->prepare("SELECT * FROM bom WHERE id=?");
    $s->execute([$id]);
    $bom = $s->fetch();
    if (!$bom) redirect(url('admin/bom/index.php'));
    $details = $pdo->prepare(
        "SELECT d.*, bb.kode, bb.nama, bb.jenis, bb.unit_dasar, bb.harga_beli, bb.isi_per_satuan
            FROM bom_detail d JOIN bahan_baku bb ON bb.id = d.bahan_baku_id
            WHERE d.bom_id=? ORDER BY bb.jenis DESC, bb.nama"
    );
    $details->execute([$id]);
    $details = $details->fetchAll();
}
$bahan = $pdo->query("SELECT * FROM bahan_baku ORDER BY jenis DESC, nama")->fetchAll();
$total_hpp = 0;
foreach ($details as $d) {
    $total_hpp += $d['kebutuhan'] * ($d['harga_beli'] / $d['isi_per_satuan']);
}
$active = 'bom';
include __DIR__ . '/../_header.php'; ?>
<section class="panel narrow-panel">
    <div class="panel-head">
        <h2><?= $bom ? 'Edit Resep' : 'Tambah Resep' ?></h2>
        <a href="<?= url('admin/bom/index.php') ?>">← Kembali ke Daftar BOM</a>
    </div>
    <form method="post" action="<?= url('admin/bom/simpan.php') ?>" class="form-stack"><?= csrf_field() ?>
        <?php if ($bom): ?><input type="hidden" name="id" value="<?= (int)$bom['id'] ?>"><?php endif; ?>
        <div class="form-grid">
            <label>Kode Produk (awalan SKU)<input type="text" name="kode_produk" maxlength="20" required placeholder="misal: RNG001" value="<?= e($bom['kode_produk'] ?? '') ?>"></label>
            <label>Kode Rasa<input type="text" name="kode_rasa" maxlength="10" required placeholder="misal: ORI / PDS" value="<?= e($bom['kode_rasa'] ?? '') ?>"></label>
        </div>
        <label>Nama Resep<input type="text" name="nama_resep" maxlength="150" required placeholder="misal: Rengginang Original" value="<?= e($bom['nama_resep'] ?? '') ?>"></label>
        <div class="form-grid">
            <label>Rasa<input type="text" name="rasa" maxlength="30" required placeholder="misal: Original" value="<?= e($bom['rasa'] ?? '') ?>"></label>
            <label>Basis Resep (gram barang jadi)<input type="number" name="basis_gram" min="1" required value="<?= (int)($bom['basis_gram'] ?? 100) ?>"></label>
        </div>
        <label>Catatan<textarea name="catatan" placeholder="Opsional"><?= e($bom['catatan'] ?? '') ?></textarea></label>
        <button class="btn primary"><?= $bom ? 'Simpan Perubahan' : 'Simpan Resep' ?></button>
    </form>
</section>
<?php if ($bom): ?>
    <section class="panel">
        <div class="panel-head">
            <h2>Komposisi Bahan</h2>
            <strong>Estimasi HPP per <?= (int)$bom['basis_gram'] ?> gram: Rp <?= number_format($total_hpp, 0, ',', '.') ?></strong>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Bahan</th>
                        <th>Jenis</th>
                        <th class="num">Kebutuhan / <?= (int)$bom['basis_gram'] ?>g</th>
                        <th class="num">Harga / Unit Dasar</th>
                        <th class="num">Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $d):
                        $harga_unit = $d['harga_beli'] / $d['isi_per_satuan'];
                        $subtotal = $d['kebutuhan'] * $harga_unit; ?>
                        <tr>
                            <td><?= e($d['kode']) ?></td>
                            <td><?= e($d['nama']) ?></td>
                            <td><span class="badge <?= $d['jenis'] === 'kemasan' ? 'info' : 'muted' ?>"><?= e($d['jenis']) ?></span></td>
                            <td class="num"><?= number_format($d['kebutuhan'], 2, ',', '.') ?> <?= e($d['unit_dasar']) ?></td>
                            <td class="num">Rp <?= number_format($harga_unit, 2, ',', '.') ?></td>
                            <td class="num">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                            <td>
                                <form method="post" action="<?= url('admin/bom/detail_hapus.php') ?>" class="inline-form" onsubmit="return confirm('Hapus bahan <?= e($d['nama']) ?> dari resep ini?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $d['id'] ?>"><input type="hidden" name="bom_id" value="<?= $bom['id'] ?>"><button class="link-btn danger-text">Hapus</button></form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$details): ?>
                        <tr><td colspan="7" class="center muted">Belum ada bahan. Tambahkan lewat form di bawah.</td></tr>
                    <?php endif; ?>
                </tbody>
                <?php if ($details): ?>
                    <tfoot>
                        <tr>
                            <td colspan="5"><b>Total Estimasi HPP</b></td>
                            <td class="num"><b>Rp <?= number_format($total_hpp, 0, ',', '.') ?></b></td>
                            <td></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </section>
    <section class="panel">
        <h2>Tambah Bahan ke Resep</h2>
        <form method="post" action="<?= url('admin/bom/detail_tambah.php') ?>" class="form-stack"><?= csrf_field() ?>
            <input type="hidden" name="bom_id" value="<?= $bom['id'] ?>">
            <label>Bahan / Kemasan
                <select name="bahan_baku_id">
                    <?php foreach ($bahan as $bb): ?>
                        <option value="<?= $bb['id'] ?>">[<?= e($bb['kode']) ?>] <?= e($bb['nama']) ?> — <?= e($bb['unit_dasar']) ?> (Rp <?= number_format($bb['harga_beli'] / $bb['isi_per_satuan'], 2, ',', '.') ?>/<?= e($bb['unit_dasar']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Kebutuhan (unit dasar per <?= (int)$bom['basis_gram'] ?> gram barang jadi)<input type="number" name="kebutuhan" min="0.01" step="0.01" required placeholder="misal: 95 untuk 95 gram"></label>
            <button class="btn primary">Tambah ke Resep</button>
        </form>
    </section>
<?php endif; ?>
<?php include __DIR__ . '/../_footer.php'; ?>