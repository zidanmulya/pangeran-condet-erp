<?php
require_once __DIR__ . '/../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON k.id = p.kategori_id WHERE p.id = ? AND p.status = 'aktif'");
$st->execute([$id]);
$p = $st->fetch();

if (!$p) {
    http_response_code(404);
    exit('Produk tidak ditemukan.');
}

$rec = $pdo->prepare("SELECT * FROM produk WHERE kategori_id = ? AND id <> ? AND status = 'aktif' ORDER BY RAND() LIMIT 3");
$rec->execute([(int)$p['kategori_id'], (int)$p['id']]);
$recommended = $rec->fetchAll();

$reviews = [];
$ratingAvg = 0.0;
$ratingCount = 0;
try {
    $rs = $pdo->prepare("
        SELECT u.*, pg.nama_lengkap
        FROM ulasan_produk u
        JOIN pengguna pg ON pg.id = u.pengguna_id
        WHERE u.produk_id = ? AND u.status = 'tampil'
        ORDER BY u.dibuat_pada DESC
        LIMIT 20
    ");
    $rs->execute([(int)$p['id']]);
    $reviews = $rs->fetchAll();

    $ag = $pdo->prepare("SELECT ROUND(AVG(rating),1) AS avg_rating, COUNT(*) AS total FROM ulasan_produk WHERE produk_id = ? AND status = 'tampil'");
    $ag->execute([(int)$p['id']]);
    $agg = $ag->fetch() ?: ['avg_rating' => 0, 'total' => 0];
    $ratingAvg = (float)($agg['avg_rating'] ?? 0);
    $ratingCount = (int)($agg['total'] ?? 0);
} catch (Throwable $e) {
    $reviews = [];
}

$inWishlist = false;
if (is_logged_in()) {
    try {
        $ws = $pdo->prepare("SELECT id FROM wishlist WHERE pengguna_id = ? AND produk_id = ?");
        $ws->execute([(int)current_user()['id'], (int)$p['id']]);
        $inWishlist = (bool)$ws->fetch();
    } catch (Throwable $e) {
        $inWishlist = false;
    }
}

$pageTitle = $p['nama_produk'];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/flash.php';
?>
<main class="page">
    <div class="breadcrumbs">
        <a href="<?= url('produk/index.php') ?>">Produk</a> / <?= e($p['nama_produk']) ?>
    </div>

    <section class="detail-grid">
        <div class="detail-image">
            <img
                src="<?= product_image($p['gambar']) ?>"
                onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'"
                alt="<?= e($p['nama_produk']) ?>">
        </div>

        <div class="detail-copy">
            <span class="eyebrow"><?= e($p['nama_kategori']) ?></span>
            <h1><?= e($p['nama_produk']) ?></h1>
            <div class="price-lg"><?= rupiah((float)$p['harga_jual']) ?></div>

            <?php if ($ratingCount > 0): ?>
                <div class="product-rating-summary">
                    <span class="rating-score"><?= number_format($ratingAvg, 1) ?></span>
                    <span class="rating-meta">/ 5 · <?= $ratingCount ?> ulasan</span>
                </div>
            <?php endif; ?>

            <p><?= nl2br(e($p['deskripsi'] ?? '')) ?></p>

            <div class="specs">
                <div><b>Ukuran</b><span><?= e($p['ukuran']) ?></span></div>
                <div><b>Berat</b><span><?= (int)$p['berat_gram'] ?> gram</span></div>
                <div><b>Stok</b><span><?= (int)$p['stok'] ?> tersedia</span></div>
            </div>

            <div class="buy-row">
                <form class="buy-box" action="<?= url('cart/tambah.php') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="produk_id" value="<?= (int)$p['id'] ?>">
                    <label>
                        Jumlah
                        <input type="number" name="qty" min="1" max="<?= max(1, (int)$p['stok']) ?>" value="1">
                    </label>
                    <button class="btn primary" <?= (int)$p['stok'] < 1 ? 'disabled' : '' ?>>
                        Tambah ke Keranjang
                    </button>
                </form>

                <?php if (is_logged_in()): ?>
                    <form class="wishlist-form" action="<?= url('user/wishlist-toggle.php') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="produk_id" value="<?= (int)$p['id'] ?>">
                        <input type="hidden" name="redirect" value="<?= e(url('produk/detail.php?id=' . (int)$p['id'])) ?>">
                        <button
                            type="submit"
                            class="wishlist-btn <?= $inWishlist ? 'is-active' : '' ?>"
                            title="<?= $inWishlist ? 'Hapus dari wishlist' : 'Tambah ke wishlist' ?>"
                            aria-label="<?= $inWishlist ? 'Hapus dari wishlist' : 'Tambah ke wishlist' ?>">
                            <?php if ($inWishlist): ?>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20.8 4.6c-1.6-1.5-4.1-1.5-5.7 0L12 7.6l-3.1-3c-1.6-1.5-4.1-1.5-5.7 0-1.7 1.7-1.7 4.4 0 6.1l8.8 8.5 8.8-8.5c1.7-1.7 1.7-4.4 0-6.1z" fill="currentColor" />
                                </svg>
                            <?php else: ?>
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20.8 4.6c-1.6-1.5-4.1-1.5-5.7 0L12 7.6l-3.1-3c-1.6-1.5-4.1-1.5-5.7 0-1.7 1.7-1.7 4.4 0 6.1l8.8 8.5 8.8-8.5c1.7-1.7 1.7-4.4 0-6.1z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                                </svg>
                            <?php endif; ?>
                        </button>
                    </form>
                <?php else: ?>
                    <a class="wishlist-btn" href="<?= url('login.php') ?>" title="Login untuk simpan wishlist" aria-label="Login untuk simpan wishlist">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.8 4.6c-1.6-1.5-4.1-1.5-5.7 0L12 7.6l-3.1-3c-1.6-1.5-4.1-1.5-5.7 0-1.7 1.7-1.7 4.4 0 6.1l8.8 8.5 8.8-8.5c1.7-1.7 1.7-4.4 0-6.1z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                        </svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if (!empty($p['deskripsi_lengkap'])): ?>
        <section class="product-block">
            <div class="product-block-head">
                <h2>DESKRIPSI PRODUK</h2>
            </div>

            <div class="desc-wrap is-collapsed" id="descWrap">
                <div class="product-long-desc">
                    <?= nl2br(e($p['deskripsi_lengkap'])) ?>
                </div>
                <div class="desc-fade"></div>
            </div>

            <button type="button" class="desc-toggle" id="descToggle">Baca selengkapnya</button>
        </section>
    <?php endif; ?>

    <section class="product-block">
        <div class="product-block-head">
            <h2>REVIEW</h2>
            <?php if ($ratingCount > 0): ?>
                <div class="review-summary-chip">
                    <b><?= number_format($ratingAvg, 1) ?></b>
                    <span>/ 5 · <?= $ratingCount ?> ulasan</span>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($reviews): ?>
            <div class="review-list">
                <?php foreach ($reviews as $rev): ?>
                    <article class="review-item">
                        <div class="review-top">
                            <div class="review-user">
                                <span class="review-avatar"><?= e(mb_strtoupper(mb_substr($rev['nama_lengkap'], 0, 1))) ?></span>
                                <div>
                                    <b><?= e($rev['nama_lengkap']) ?></b>
                                    <small><?= date('d M Y', strtotime($rev['dibuat_pada'])) ?></small>
                                </div>
                            </div>
                            <span class="review-stars" aria-label="<?= (int)$rev['rating'] ?> dari 5">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="<?= $i <= (int)$rev['rating'] ? 'on' : '' ?>">★</i>
                                <?php endfor; ?>
                            </span>
                        </div>
                        <?php if (!empty($rev['komentar'])): ?>
                            <p><?= e($rev['komentar']) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="review-empty">
                <b>Belum ada ulasan untuk produk ini</b>
                <span>Beli dan selesaikan pesanan untuk memberi ulasan.</span>
            </div>
        <?php endif; ?>
    </section>

    <section class="section compact has-soft-bottom">
        <div class="section-head">
            <h2>YOU MAY ALSO CRUNCH.</h2>
        </div>
        <div class="product-grid three">
            <?php foreach ($recommended as $r): ?>
                <article class="mini-product">
                    <a href="<?= url('produk/detail.php?id=' . (int)$r['id']) ?>">
                        <img
                            src="<?= product_image($r['gambar']) ?>"
                            onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'"
                            alt="<?= e($r['nama_produk']) ?>">
                        <div>
                            <h3><?= e($r['nama_produk']) ?></h3>
                            <b><?= rupiah((float)$r['harga_jual']) ?></b>
                        </div>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<script>
    (function() {
        const wrap = document.getElementById('descWrap');
        const btn = document.getElementById('descToggle');
        if (!wrap || !btn) return;

        btn.addEventListener('click', function() {
            const open = wrap.classList.toggle('is-expanded');
            wrap.classList.toggle('is-collapsed', !open);
            btn.textContent = open ? 'Tampilkan lebih sedikit' : 'Baca selengkapnya';
        });
    })();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>