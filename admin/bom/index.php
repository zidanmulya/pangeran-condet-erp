<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Bill of Materials (BOM)';
$boms = $pdo->query(
    "SELECT b.*,
            COUNT(d.id) AS jml_bahan,
            COALESCE(SUM(d.kebutuhan * bb.harga_beli / bb.isi_per_satuan), 0) AS hpp_per_basis
            FROM bom b
            LEFT JOIN bom_detail d ON d.bom_id = b.id
            LEFT JOIN bahan_baku bb ON bb.id = d.bahan_baku_id
            GROUP BY b.id
            ORDER BY b.kode_produk, b.kode_rasa"
)->fetchAll();
$active = 'bom';
include __DIR__ . '/../_header.php'; ?>
<div class="admin-two">
    <section class="panel">
        <div class="panel-head">
            <h2>Daftar Resep (BOM)</h2>
            <a href="<?= url('admin/bom/form.php') ?>" class="btn primary small-btn">+ Tambah Resep</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Resep</th>
                        <th>Nama Resep</th>
                        <th>Rasa</th>
                        <th class="num">Basis (gram)</th>
                        <th class="num">Komposisi</th>
                        <th class="num">Estimasi HPP / Basis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($boms as $b): ?>
                        <tr class="<?= $b['jml_bahan'] == 0 ? 'row-warn' : '' ?>">
                            <td><b><?= e($b['kode_produk'] . '-' . $b['kode_rasa']) ?></b></td>
                            <td><?= e($b['nama_resep']) ?></td>
                            <td><?= e($b['rasa']) ?></td>
                            <td class="num"><?= (int)$b['basis_gram'] ?></td>
                            <td class="num"><?= (int)$b['jml_bahan'] ?> bahan</td>
                            <td class="num"><b>Rp <?= number_format($b['hpp_per_basis'], 0, ',', '.') ?></b></td>
                            <td>
                                <a href="<?= url('admin/bom/form.php?id=' . $b['id']) ?>">Edit</a>
                                <form method="post" action="<?= url('admin/bom/hapus.php') ?>" class="inline-form" onsubmit="return confirm('Hapus resep <?= e($b['nama_resep']) ?> beserta seluruh komposisinya?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="link-btn danger-text">Hapus</button></form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$boms): ?>
                        <tr>
                            <td colspan="7" class="center muted">Belum ada resep. Klik "+ Tambah Resep" untuk mulai.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <section class="panel">
        <h2>Info</h2>
        <div class="audit-row">
            <div><b>Estimasi HPP</b><small>dihitung dari harga beli bahan ÷ isi per satuan beli, dikali kebutuhan per basis gram.</small></div>
        </div>
        <div class="audit-row">
            <div><b>Kode Resep</b><small>unik per kombinasi kode produk + kode rasa (contoh: RNG001-ORI).</small></div>
        </div>
        <div class="audit-row">
            <div><b>Komposisi kosong</b><small>resep tanpa bahan ditandai warna kuning, lengkapi lewat menu Edit.</small></div>
        </div>
        <div class="audit-row">
            <div><b>Satuan dasar</b><small>kebutuhan diisi dalam unit dasar bahan (gram / ml / pcs), bukan satuan beli.</small></div>
        </div>
    </section>
</div>
<?php include __DIR__ . '/../_footer.php'; ?>