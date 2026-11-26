<?php
$tone = isset($i) ? ((int)$i % 3) : ((int)($card['id'] ?? 0) % 3);
?>
<a class="blog-card" href="<?= url('blog/detail.php?slug=' . urlencode($card['slug'])) ?>">
    <div class="blog-cover tone-<?= $tone ?>">
        <span class="blog-cover-ph">CRUNCH JOURNAL</span>
        <?php if (!empty($card['gambar_cover'])): ?>
            <img src="<?= e(url($card['gambar_cover'])) ?>" alt="<?= e($card['judul']) ?>" onerror="this.remove()">
        <?php endif; ?>
    </div>
    <div>
        <span class="blog-tag"><?= e($card['kategori_artikel']) ?></span>
        <h3><?= e($card['judul']) ?></h3>
        <p><?= e($card['ringkasan']) ?></p>
        <div class="blog-meta">
            <?= e(blog_date($card['tanggal_terbit'] ?? null)) ?>
            · <?= blog_reading_minutes($card['isi'] ?? '') ?> menit baca
        </div>
    </div>
</a>