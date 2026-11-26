<?php
require_once __DIR__ . '/../_guard.php';
$active = 'promo';
$pageTitle = 'Promo & Diskon';

$rows = $pdo->query("
    SELECT p.*,
           (SELECT COUNT(*) FROM promo_produk pp WHERE pp.promo_id = p.id) AS jml_produk
    FROM promo p
    ORDER BY p.id DESC
")->fetchAll();

include __DIR__ . '/../_header.php';
?>
<div class="panel">
    <div class="panel-head">
        <h2>Daftar Promo</h2>
        <a class="btn primary small-btn" href="<?= url('admin/promo/form.php') ?>">+ Tambah Promo</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama / Kode</th>
                    <th>Diskon</th>
                    <th>Syarat</th>
                    <th>Periode</th>
                    <th>Produk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <?php
                    $now = date('Y-m-d');
                    $isExpired = $r['selesai'] < $now;
                    $isUpcoming = $r['mulai'] > $now;
                    ?>
                    <tr>
                        <td>
                            <b><?= e($r['nama_promo']) ?></b><br>
                            <small class="muted"><?= e($r['kode'] ?: '—') ?></small>
                            <?php if ($r['deskripsi']): ?>
                                <br><small style="color:#888;"><?= e(mb_strimwidth($r['deskripsi'], 0, 60, '…')) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($r['tipe'] === 'persen'): ?>
                                <b><?= number_format((float)$r['nilai'], 0) ?>%</b>
                            <?php else: ?>
                                <b><?= rupiah((float)$r['nilai']) ?></b>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ((float)$r['min_belanja'] > 0): ?>
                                Min. <?= rupiah((float)$r['min_belanja']) ?><br>
                            <?php endif; ?>
                            <small><?= $r['hari_berlaku'] === 'weekend' ? 'Sabtu–Minggu' : 'Setiap hari' ?></small>
                        </td>
                        <td>
                            <small>
                                <?= date('d M Y', strtotime($r['mulai'])) ?><br>
                                s/d <?= date('d M Y', strtotime($r['selesai'])) ?>
                            </small>
                            <?php if ($isExpired): ?>
                                <br><span class="badge danger">Kadaluarsa</span>
                            <?php elseif ($isUpcoming): ?>
                                <br><span class="badge info">Akan datang</span>
                            <?php endif; ?>
                        </td>
                        <td class="num">
                            <?= (int)$r['jml_produk'] > 0 ? (int)$r['jml_produk'] . ' produk' : '<span class="muted">Semua</span>' ?>
                        </td>
                        <td>
                            <span class="badge <?= badge_class($r['status']) ?>"><?= e($r['status']) ?></span>
                        </td>
                        <td>
                            <a href="<?= url('admin/promo/form.php?id=' . $r['id']) ?>">Edit</a>
                            <form method="post" action="<?= url('admin/promo/hapus.php') ?>" class="inline-form" onsubmit="return confirm('Hapus promo <?= e(addslashes($r['nama_promo'])) ?>?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                <button type="submit" class="link-btn danger-text">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$rows): ?>
                    <tr>
                        <td colspan="7" class="center muted">Belum ada promo. Klik "+ Tambah Promo" untuk membuat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../_footer.php'; ?>