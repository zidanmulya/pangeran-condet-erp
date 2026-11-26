<?php
require_once __DIR__ . '/_guard.php';
$active = 'dashboard';
$pageTitle = 'Dashboard ERP';

$month = date('Y-m');
$st = $pdo->prepare("SELECT COALESCE(SUM(total_belanja - diskon),0) FROM pesanan WHERE status_pembayaran='lunas' AND DATE_FORMAT(tanggal_pesanan,'%Y-%m')=?");
$st->execute([$month]);
$omset = (float)$st->fetchColumn();

$inventory = (float)$pdo->query("SELECT COALESCE(SUM(stok*harga_beli),0) FROM produk")->fetchColumn();
$pending = (int)$pdo->query("SELECT COUNT(*) FROM pesanan WHERE status_pesanan IN ('menunggu_pembayaran','diproses')")->fetchColumn();

// Stok kritis produk jadi
$critical = (int)$pdo->query("SELECT COUNT(*) FROM produk WHERE status='aktif' AND stok<=stok_minimum")->fetchColumn();
$criticalRows = $pdo->query("SELECT * FROM produk WHERE status='aktif' AND stok<=stok_minimum ORDER BY stok ASC")->fetchAll();

// Stok kritis bahan baku & kemasan
$criticalBahan = (int)$pdo->query("SELECT COUNT(*) FROM bahan_baku WHERE stok<=stok_minimum")->fetchColumn();
$criticalBahanRows = $pdo->query("SELECT * FROM bahan_baku WHERE stok<=stok_minimum ORDER BY stok ASC")->fetchAll();

$orders = $pdo->query("SELECT o.*,u.nama_lengkap FROM pesanan o JOIN pengguna u ON u.id=o.pengguna_id ORDER BY o.tanggal_pesanan DESC LIMIT 6")->fetchAll();
$mutasi = $pdo->query("SELECT m.*,p.nama_produk FROM mutasi_stok m JOIN produk p ON p.id=m.produk_id ORDER BY m.tanggal DESC LIMIT 6")->fetchAll();

include __DIR__ . '/_header.php';
?>
<div class="kpi-grid">
    <div class="kpi">
        <span>Total Omset Bulan Ini</span>
        <strong><?= rupiah($omset) ?></strong>
        <small>Pesanan terverifikasi</small>
    </div>
    <div class="kpi">
        <span>Nilai Persediaan</span>
        <strong><?= rupiah($inventory) ?></strong>
        <small>Estimasi HPP stok</small>
    </div>
    <div class="kpi">
        <span>Pesanan Menunggu</span>
        <strong><?= $pending ?></strong>
        <small>Perlu tindakan</small>
    </div>

    <?php if ($critical + $criticalBahan > 0): ?>
        <a href="#peringatan-stok" class="kpi danger-kpi" style="text-decoration:none;color:inherit;display:block;cursor:pointer;">
            <span>Stok Kritis</span>
            <strong><?= $critical + $criticalBahan ?></strong>
            <small>
                <?= $critical ?> produk · <?= $criticalBahan ?> bahan · Perlu restock
                <br><span style="color:#c45c26;font-weight:600;">Klik untuk lihat detail ↓</span>
            </small>
        </a>
    <?php else: ?>
        <div class="kpi danger-kpi">
            <span>Stok Kritis</span>
            <strong>0</strong>
            <small>Aman</small>
        </div>
    <?php endif; ?>
</div>

<?php if ($criticalRows || $criticalBahanRows): ?>
    <section class="admin-alert" id="peringatan-stok">
        <b>⚠ Peringatan Stok</b>

        <?php if ($criticalRows): ?>
            <p style="margin-top:12px;margin-bottom:4px;"><strong>Produk Jadi</strong> — mencapai / di bawah stok minimum</p>
            <?php foreach ($criticalRows as $p): ?>
                <a href="<?= url('admin/produk/form.php?id=' . $p['id']) ?>" style="text-decoration:none;color:inherit;display:block;">
                    <div style="cursor:pointer;">
                        <span><?= e($p['nama_produk']) ?></span>
                        <b><?= (int)$p['stok'] ?> tersisa</b>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($criticalBahanRows): ?>
            <p style="margin-top:14px;margin-bottom:4px;"><strong>Bahan Baku & Kemasan</strong> — mencapai / di bawah stok minimum</p>
            <?php foreach ($criticalBahanRows as $b): ?>
                <a href="<?= url('admin/bahan/form.php?id=' . $b['id']) ?>" style="text-decoration:none;color:inherit;display:block;">
                    <div style="cursor:pointer;">
                        <span>
                            <?= e($b['nama']) ?>
                            <small style="color:#999;margin-left:6px;">[<?= e($b['kode']) ?>] · <?= e($b['jenis']) ?></small>
                        </span>
                        <b class="stock-critical">
                            <?= number_format((float)$b['stok'], 2, ',', '.') ?> <?= e($b['satuan_beli']) ?>
                            <small style="font-weight:400;color:#999;"> / min <?= number_format((float)$b['stok_minimum'], 2, ',', '.') ?></small>
                        </b>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
<?php endif; ?>

<div class="admin-two">
    <section class="panel">
        <div class="panel-head">
            <h2>Pesanan Terbaru</h2>
            <a href="<?= url('admin/pesanan/index.php') ?>">Lihat semua →</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><?= e($o['no_pesanan']) ?></td>
                            <td><?= e($o['nama_lengkap']) ?></td>
                            <td><?= rupiah($o['total_bayar']) ?></td>
                            <td>
                                <span class="badge <?= badge_class($o['status_pesanan']) ?>">
                                    <?= e(str_replace('_', ' ', $o['status_pesanan'])) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Audit Mutasi Stok</h2>
            <a href="<?= url('admin/inventory/index.php') ?>">Detail →</a>
        </div>
        <?php foreach ($mutasi as $m): ?>
            <div class="audit-row">
                <div>
                    <b><?= e($m['nama_produk']) ?></b>
                    <small><?= e($m['jenis_mutasi']) ?> • <?= e($m['nomor_referensi'] ?? '-') ?></small>
                </div>
                <strong class="<?= $m['jumlah'] < 0 ? 'negative' : 'positive' ?>">
                    <?= $m['jumlah'] > 0 ? '+' : '' ?><?= (int)$m['jumlah'] ?>
                </strong>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<?php include __DIR__ . '/_footer.php'; ?>