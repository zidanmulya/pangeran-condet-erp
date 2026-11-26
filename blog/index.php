<?php
require_once __DIR__ . '/../includes/auth.php';

// Kategori yang dipilih (divalidasi dari daftar resmi)
$cat = $_GET['kategori'] ?? '';
if (!in_array($cat, blog_categories(), true)) {
    $cat = '';
}

// Chip kategori: hanya kategori yang punya artikel terbit
$usedCats = $pdo->query("SELECT DISTINCT kategori_artikel FROM artikel WHERE status = 'terbit'")->fetchAll(PDO::FETCH_COLUMN);
$chips = array_values(array_filter(blog_categories(), fn($c) => in_array($c, $usedCats, true)));

// Daftar artikel (terbaru di atas)
$sql = "SELECT id, judul, slug, kategori_artikel, ringkasan, isi, gambar_cover, tanggal_terbit
        FROM artikel
        WHERE status = 'terbit'";
$params = [];
if ($cat !== '') {
    $sql .= " AND kategori_artikel = ?";
    $params[] = $cat;
}
$sql .= " ORDER BY tanggal_terbit DESC, id DESC";
$st = $pdo->prepare($sql);
$st->execute($params);
$articles = $st->fetchAll();

// Artikel unggulan hanya tampil saat tidak ada filter kategori
$featured = ($cat === '' && $articles) ? array_shift($articles) : null;

$pageTitle = 'Blog';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="page blog-page">
    <div class="page-hero small">
        <span class="eyebrow">CRUNCH JOURNAL</span>
        <h1>CERITA RENYAH<br>DARI CONDET.</h1>
        <p>Panduan memilih camilan, tips perawatan, dan kabar dari dapur Pangeran Condet.</p>
    </div>

    <div class="filter-row">
        <a class="<?= $cat === '' ? 'active' : '' ?>" href="<?= url('blog/index.php') ?>">Semua</a>
        <?php foreach ($chips as $c): ?>
            <a class="<?= $cat === $c ? 'active' : '' ?>" href="<?= url('blog/index.php?kategori=' . urlencode($c)) ?>"><?= e($c) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if ($featured): ?>
        <a class="blog-featured" href="<?= url('blog/detail.php?slug=' . urlencode($featured['slug'])) ?>">
            <div class="blog-cover tone-0">
                <span class="blog-cover-ph">CRUNCH JOURNAL</span>
                <?php if (!empty($featured['gambar_cover'])): ?>
                    <img src="<?= e(url($featured['gambar_cover'])) ?>" alt="" onerror="this.remove()">
                <?php endif; ?>
            </div>
            <div class="blog-featured-copy">
                <span class="blog-tag"><?= e($featured['kategori_artikel']) ?></span>
                <h2><?= e($featured['judul']) ?></h2>
                <p><?= e($featured['ringkasan']) ?></p>
                <div class="blog-meta">
                    <?= e(blog_date($featured['tanggal_terbit'])) ?> · <?= blog_reading_minutes($featured['isi']) ?> menit baca
                </div>
                <span class="blog-readmore">Baca artikel →</span>
            </div>
        </a>
    <?php endif; ?>

    <?php if ($articles): ?>
        <div class="blog-grid">
            <?php foreach ($articles as $i => $card): ?>
                <?php include __DIR__ . '/../includes/blog_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!$featured && !$articles): ?>
        <div class="empty">
            <h3>Belum ada artikel di kategori ini.</h3>
            <a href="<?= url('blog/index.php') ?>">Lihat semua artikel</a>
        </div>
    <?php endif; ?>

    <section class="cta-orange">
        <span class="eyebrow">SIAP COBA?</span>
        <h2>PILIH RASA<br>FAVORITMU SEKARANG.</h2>
        <a class="btn lime" href="<?= url('produk/index.php') ?>">Jelajahi Produk</a>
    </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>