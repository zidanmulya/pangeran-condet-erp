<?php
require_once __DIR__ . '/../includes/auth.php';

$slug = trim((string)($_GET['slug'] ?? ''));

$st = $pdo->prepare("
    SELECT a.*, pg.nama_lengkap AS penulis
    FROM artikel a
    LEFT JOIN pengguna pg ON pg.id = a.penulis_id
    WHERE a.slug = ? AND a.status = 'terbit'
    LIMIT 1
");
$st->execute([$slug]);
$a = $st->fetch();

if (!$a) {
    http_response_code(404);
    exit('Artikel tidak ditemukan.');
}

// Produk terkait (opsional, hanya jika masih aktif)
$product = null;
if (!empty($a['produk_id'])) {
    $ps = $pdo->prepare("SELECT id, nama_produk, deskripsi, harga_jual, gambar FROM produk WHERE id = ? AND status = 'aktif'");
    $ps->execute([(int)$a['produk_id']]);
    $product = $ps->fetch() ?: null;
}

// "Baca juga": 2 artikel lain, utamakan kategori yang sama
$more = $pdo->prepare("
    SELECT id, judul, slug, kategori_artikel, ringkasan, isi, gambar_cover, tanggal_terbit
    FROM artikel
    WHERE status = 'terbit' AND id <> ?
    ORDER BY (kategori_artikel = ?) DESC, tanggal_terbit DESC, id DESC
    LIMIT 2
");
$more->execute([(int)$a['id'], $a['kategori_artikel']]);
$moreArticles = $more->fetchAll();

// Isi artikel hanya diisi admin; tetap dibatasi ke tag HTML yang aman
$body = strip_tags($a['isi'], '<p><h2><h3><ul><ol><li><strong><em><br><blockquote>');

$pageTitle = $a['judul'];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="page blog-page">
    <div class="breadcrumbs">
        <a href="<?= url('index.php') ?>">Home</a> /
        <a href="<?= url('blog/index.php') ?>">Blog</a> /
        <?= e($a['judul']) ?>
    </div>

    <article class="blog-article">
        <header class="blog-article-head">
            <a class="blog-tag" href="<?= url('blog/index.php?kategori=' . urlencode($a['kategori_artikel'])) ?>"><?= e($a['kategori_artikel']) ?></a>
            <h1><?= e($a['judul']) ?></h1>
            <div class="blog-meta">
                <?= e(blog_date($a['tanggal_terbit'])) ?> ·
                <?= blog_reading_minutes($a['isi']) ?> menit baca ·
                Oleh <?= e($a['penulis'] ?: 'Tim Pangeran Condet') ?>
            </div>
        </header>

        <div class="blog-cover tone-<?= (int)$a['id'] % 3 ?>">
            <span class="blog-cover-ph">CRUNCH JOURNAL</span>
            <?php if (!empty($a['gambar_cover'])): ?>
                <img src="<?= e(url($a['gambar_cover'])) ?>" alt="<?= e($a['judul']) ?>" onerror="this.remove()">
            <?php endif; ?>
        </div>

        <div class="blog-body"><?= $body ?></div>
    </article>

    <?php if ($product): ?>
        <section class="blog-product">
            <div class="blog-product-card">
                <a href="<?= url('produk/detail.php?id=' . (int)$product['id']) ?>">
                    <img src="<?= product_image($product['gambar'] ?? '') ?>" alt="<?= e($product['nama_produk']) ?>"
                        onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'">
                </a>
                <div>
                    <span class="blog-tag">Produk di artikel ini</span>
                    <h3><?= e($product['nama_produk']) ?></h3>
                    <p><?= e(mb_strimwidth($product['deskripsi'] ?? '', 0, 120, '…')) ?></p>
                    <b><?= rupiah((float)$product['harga_jual']) ?></b>
                    <a class="btn primary small-btn" href="<?= url('produk/detail.php?id=' . (int)$product['id']) ?>">Lihat Produk</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="blog-help">
        <span>Masih ada yang ingin ditanyakan?</span>
        <div>
            <a href="<?= url('pages/faq.php') ?>">Buka FAQ</a>
            <a href="<?= url('pages/kontak.php') ?>">Hubungi Kami</a>
        </div>
    </section>

    <?php if ($moreArticles): ?>
        <section class="blog-more">
            <div class="section-head">
                <div>
                    <span class="eyebrow">BACA JUGA</span>
                    <h2>MASIH PENASARAN?</h2>
                </div>
                <a class="text-btn" href="<?= url('blog/index.php') ?>">Semua artikel →</a>
            </div>
            <div class="blog-grid two">
                <?php foreach ($moreArticles as $i => $card): ?>
                    <?php include __DIR__ . '/../includes/blog_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="cta-orange">
        <span class="eyebrow">SIAP COBA?</span>
        <h2>PILIH RASA<br>FAVORITMU SEKARANG.</h2>
        <a class="btn lime" href="<?= url('produk/index.php') ?>">Jelajahi Produk</a>
    </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>