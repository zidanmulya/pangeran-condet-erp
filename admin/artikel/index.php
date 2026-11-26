<?php
require_once __DIR__ . '/../_guard.php';
$active = 'artikel';
$pageTitle = 'Artikel Blog';

$articles = $pdo->query("
    SELECT a.*, u.nama_lengkap AS penulis, p.nama_produk
    FROM artikel a
    LEFT JOIN pengguna u ON u.id = a.penulis_id
    LEFT JOIN produk p ON p.id = a.produk_id
    ORDER BY a.tanggal_terbit DESC, a.id DESC
")->fetchAll();

include __DIR__ . '/../_header.php';
?>
<div class="panel">
    <div class="panel-head">
        <h2>Daftar Artikel</h2>
        <a class="btn primary small-btn" href="<?= url('admin/artikel/form.php') ?>">+ Tulis Artikel</a>
    </div>
    <?php if ($m = flash('success')): ?><div class="toast success"><?= e($m) ?></div><?php endif; ?>
    <?php if ($m = flash('error')): ?><div class="toast danger"><?= e($m) ?></div><?php endif; ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal Terbit</th>
                    <th>Penulis</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$articles): ?>
                    <tr>
                        <td colspan="6" class="muted">Belum ada artikel. Mulai tulis yang pertama.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($articles as $a): ?>
                    <tr>
                        <td>
                            <div class="table-product">
                                <?php if (!empty($a['gambar_cover'])): ?>
                                    <img src="<?= e(url($a['gambar_cover'])) ?>" alt="" onerror="this.style.display='none'">
                                <?php endif; ?>
                                <div>
                                    <b><?= e($a['judul']) ?></b>
                                    <small class="muted"><?= e($a['slug']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?= e($a['kategori_artikel']) ?></td>
                        <td>
                            <span class="badge <?= $a['status'] === 'terbit' ? 'success' : 'muted' ?>">
                                <?= e($a['status']) ?>
                            </span>
                        </td>
                        <td><?= $a['tanggal_terbit'] ? e(blog_date($a['tanggal_terbit'])) : '—' ?></td>
                        <td><?= e($a['penulis'] ?? '—') ?></td>
                        <td>
                            <a href="<?= url('admin/artikel/form.php?id=' . $a['id']) ?>">Edit</a>
                            ·
                            <a href="<?= url('blog/detail.php?slug=' . urlencode($a['slug'])) ?>" target="_blank" rel="noopener">Lihat</a>
                            ·
                            <a class="danger-text"
                                onclick="return confirm('Hapus artikel ini? Tindakan tidak bisa dibatalkan.')"
                                href="<?= url('admin/artikel/delete.php?id=' . $a['id'] . '&token=' . csrf_token()) ?>">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../_footer.php'; ?>