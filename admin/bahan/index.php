<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Bahan Baku & Kemasan';
$bahan = $pdo->query("SELECT * FROM bahan_baku ORDER BY jenis DESC, nama")->fetchAll();
$mutasi = $pdo->query(
    "SELECT m.*, b.kode, b.nama, b.satuan_beli FROM mutasi_bahan m
     JOIN bahan_baku b ON b.id = m.bahan_baku_id
     ORDER BY m.tanggal DESC LIMIT 30"
)->fetchAll();
$active = 'bahan';
include __DIR__ . '/../_header.php'; ?>
<div class="admin-two">
    <section class="panel">
        <div class="panel-head">
            <h2>Restock / Penyesuaian</h2>
            <a href="<?= url('admin/bahan/form.php') ?>" class="btn primary small-btn">+ Tambah Bahan</a>
        </div>
        <form method="post" action="<?= url('admin/bahan/mutasi.php') ?>" class="form-stack"><?= csrf_field() ?>
            <label>Bahan / Kemasan
                <select name="bahan_baku_id">
                    <?php foreach ($bahan as $b): ?>
                        <option value="<?= $b['id'] ?>">[<?= e($b['kode']) ?>] <?= e($b['nama']) ?> — stok <?= number_format($b['stok'], 2, ',', '.') ?> <?= e($b['satuan_beli']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Jenis
                <select name="jenis_mutasi">
                    <option value="restock">Restock Masuk</option>
                    <option value="penyesuaian">Penyesuaian Opname (set stok)</option>
                </select>
            </label>
            <label>Jumlah (satuan beli: kg / liter / pcs)<input type="number" name="jumlah" min="0.01" step="0.01" required></label>
            <label>Keterangan<input type="text" name="keterangan" maxlength="255" placeholder="Opsional, misal: pembelian dari pasar"></label>
            <button class="btn primary">Simpan Mutasi</button>
        </form>
    </section>
    <section class="panel">
        <h2>Stok Bahan Saat Ini</h2>
        <?php foreach ($bahan as $b):
            $menipis = $b['stok'] <= $b['stok_minimum']; ?>
            <div class="stock-row">
                <div><b><?= e($b['nama']) ?></b> <span class="badge <?= $b['jenis'] === 'kemasan' ? 'info' : 'muted' ?>"><?= e($b['jenis']) ?></span>
                    <small><?= e($b['kode']) ?> • min. <?= number_format($b['stok_minimum'], 2, ',', '.') ?> <?= e($b['satuan_beli']) ?> • Rp <?= number_format($b['harga_beli'], 0, ',', '.') ?>/<?= e($b['satuan_beli']) ?></small>
                </div>
                <strong class="<?= $menipis ? 'stock-critical' : '' ?>"><?= number_format($b['stok'], 1, ',', '.') ?> <small><?= e($b['satuan_beli']) ?></small></strong>
            </div>
        <?php endforeach; ?>
        <?php if (!$bahan): ?><p class="muted center">Belum ada bahan. Klik "+ Tambah Bahan".</p><?php endif; ?>
    </section>
</div>
<section class="panel">
    <h2>Kartu Mutasi Bahan Baku</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Bahan</th>
                    <th>Jenis</th>
                    <th class="num">Qty</th>
                    <th class="num">Sebelum</th>
                    <th class="num">Sesudah</th>
                    <th>Referensi</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mutasi as $m): ?>
                    <tr>
                        <td><?= date('d/m H:i', strtotime($m['tanggal'])) ?></td>
                        <td><?= e($m['nama']) ?></td>
                        <td><span class="badge <?= $m['jenis_mutasi'] === 'restock' ? 'success' : ($m['jenis_mutasi'] === 'produksi' ? 'info' : 'warning') ?>"><?= e($m['jenis_mutasi']) ?></span></td>
                        <td class="num"><?= $m['jumlah'] > 0 ? '+' : '' ?><?= number_format($m['jumlah'], 2, ',', '.') ?></td>
                        <td class="num"><?= number_format($m['stok_sebelum'], 2, ',', '.') ?></td>
                        <td class="num"><?= number_format($m['stok_sesudah'], 2, ',', '.') ?></td>
                        <td><?= e($m['nomor_referensi'] ?? '-') ?></td>
                        <td><?= e($m['keterangan'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$mutasi): ?>
                    <tr>
                        <td colspan="8" class="center muted">Belum ada mutasi bahan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../_footer.php'; ?>