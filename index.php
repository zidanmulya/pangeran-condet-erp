<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/promo.php';

$top = $pdo->query("SELECT p.*, k.nama_kategori, COALESCE(SUM(d.kuantitas),0) sold FROM produk p JOIN kategori k ON k.id=p.kategori_id LEFT JOIN detail_pesanan d ON d.produk_id=p.id LEFT JOIN pesanan o ON o.id=d.pesanan_id AND o.status_pesanan<>'dibatalkan' WHERE p.status='aktif' GROUP BY p.id ORDER BY sold DESC, p.id ASC LIMIT 6")->fetchAll();
$bundle = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON k.id=p.kategori_id WHERE p.status='aktif' ORDER BY p.harga_jual DESC LIMIT 3")->fetchAll();
$promoProduct = $pdo->query("
    SELECT id, nama_produk
    FROM produk
    WHERE nama_produk LIKE '%Rengginang Original%'
    AND (
        nama_produk LIKE '%360%'
        OR nama_produk LIKE '%M%'
    )
    AND status = 'aktif'
    ORDER BY id ASC
    LIMIT 1
")->fetch();

$uniqueProduct = $pdo->query("
    SELECT id, nama_produk
    FROM produk
    WHERE nama_produk LIKE '%Rengginang Cumi%'
    AND status = 'aktif'
    ORDER BY id ASC
    LIMIT 1
")->fetch();

try {
  $latestArticles = $pdo->query("SELECT id, judul, slug, kategori_artikel, ringkasan, isi, gambar_cover, tanggal_terbit FROM artikel WHERE status = 'terbit' ORDER BY tanggal_terbit DESC, id DESC LIMIT 2")->fetchAll();
} catch (Throwable $e) {
  $latestArticles = [];
}

try {
    $weekendPromo = promo_slide($pdo);
} catch (Throwable $e) {
    $weekendPromo = null;
}

try {
    $homePromos = promo_active_rows($pdo);
} catch (Throwable $e) {
    $homePromos = [];
}
$featuredPromo = $weekendPromo ?: ($homePromos[0] ?? null);
$otherPromos = array_slice(array_values(array_filter(
    $homePromos,
    fn($p) => !$featuredPromo || (int)$p['id'] !== (int)$featuredPromo['id']
)), 0, 3);

$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
include __DIR__ . '/includes/flash.php';
?>
<main>
  <section class="hero-carousel">

    <!-- SLIDE 1 -->
    <div class="hero-slide active">

      <div class="hero-copy">
        <span class="eyebrow">SNACK TRADISIONAL • CONDET</span>

        <h1>
          YOUR LOCAL<br>
          CRUNCHY FIX.
        </h1>

        <p>
          Renyahnya resep tradisional, dikemas untuk ritme hidup hari ini.
          Sekali buka, susah berhenti.
        </p>

        <div class="hero-actions">
          <a class="btn light" href="<?= url('produk/index.php') ?>">
            Jelajahi Produk ↗
          </a>

          <a class="text-btn" href="<?= url('pages/tentang.php') ?>">
            Tentang Kami
          </a>
        </div>
      </div>

      <!-- VISUAL SLIDE 1 -->
      <div class="hero-visual">

        <!-- Tumpukan rengginang -->
        <img
          class="hero-snack snack-stacked"
          src="<?= url('image/banner/slide1/stacked-rng-1.png') ?>"
          alt="">

        <!-- Wedang jahe -->
        <img
          class="hero-drink"
          src="<?= url('image/banner/slide1/cup-1.png') ?>"
          alt="Wedang jahe">

        <!-- Visual layout lama -->
        <img
          class="hero-layout"
          src="<?= url('image/banner/slide1/layout1.png') ?>"
          alt="">

        <!-- Badge -->
        <div class="stamp">
          CRUNCH<br>
          LOCAL<br>
          LOVE
        </div>

      </div>

    </div>

    <!-- SLIDE 2 -->
    <div class="hero-slide hero-slide-promo">

      <div class="promo-copy">
        <span class="eyebrow">WEEKEND CRUNCH</span>

        <h1>
          <?= e($weekendPromo ? promo_value_label($weekendPromo) : '20%') ?><br>
          OFF.
        </h1>

        <p>
          <?php if ($weekendPromo): ?>
            Pakai kode <span class="promo-code"><?= e($weekendPromo['kode']) ?></span> saat checkout.
            <?= e($weekendPromo['deskripsi'] ?: 'Berlaku ' . promo_day_label($weekendPromo) . '.') ?>
          <?php else: ?>
            Saatnya stok camilan favoritmu.
            Nikmati potongan 20% untuk pilihan produk Pangeran Condet.
          <?php endif; ?>
        </p>

        <div class="hero-actions">
          <a
            class="btn light"
            href="<?= $promoProduct ? url('produk/detail.php?id=' . $promoProduct['id']) : url('produk/index.php') ?>">
            Belanja Sekarang ↗
          </a>

          <a class="text-btn" href="<?= url('pages/promo.php') ?>">
            Lihat Semua Promo
          </a>
        </div>
      </div>

      <div class="promo-visual">

        <?php if ($promoProduct): ?>

          <a
            href="<?= url('produk/detail.php?id=' . $promoProduct['id']) ?>"
            class="promo-image-link">
            <img
              class="promo-main-image"
              src="<?= url('image/banner/slide2/weekend-2.png') ?>"
              alt="<?= e($promoProduct['nama_produk']) ?>">
          </a>

        <?php endif; ?>

      </div>

    </div>

    <!-- SLIDE 3 — UNIQUE CRUNCH -->
    <div class="hero-slide hero-slide-unique">

      <div class="unique-copy">

        <span class="eyebrow">
          NOT YOUR USUAL CRUNCH
        </span>

        <h1>
          RENGGINANG<br>
          <span>CUMI.</span>
        </h1>

        <p class="unique-hook">
          Yes, it's squid.
        </p>

        <p>
          Gurihnya cumi, renyahnya rengginang.
          Berani coba rasa yang nggak biasa?
        </p>

        <div class="hero-actions">

          <a
            class="btn light"
            href="<?= $uniqueProduct ? url('produk/detail.php?id=' . $uniqueProduct['id']) : url('produk/index.php') ?>">
            Coba Sekarang ↗
          </a>

          <a
            class="text-btn unique-text-btn"
            href="<?= $uniqueProduct ? url('produk/detail.php?id=' . $uniqueProduct['id']) : url('produk/index.php') ?>">
            Lihat Produk
          </a>

        </div>

      </div>

      <div class="unique-visual">

        <?php if ($uniqueProduct): ?>

          <a
            href="<?= url('produk/detail.php?id=' . $uniqueProduct['id']) ?>"
            class="unique-image-link">
            <img
              src="<?= url('image/banner/slide3/unique-3.png') ?>"
              alt="<?= e($uniqueProduct['nama_produk']) ?>"
              class="unique-main-image">
          </a>

        <?php else: ?>

          <img
            src="<?= url('image/banner/slide3/unique-3.png') ?>"
            alt="Rengginang Cumi"
            class="unique-main-image">

        <?php endif; ?>

      </div>

    </div>

    <div class="hero-slide hero-slide-identity">

      <div class="identity-copy">
        <span class="eyebrow">PROUDLY INDONESIAN</span>

        <h1>
          INDONESIAN SNACK.<br>
          UNAPOLOGETIC.
        </h1>

        <p>
          Dibuat dekat, dinikmati di mana saja.
          Rasa lokal yang tetap relevan.
        </p>

        <div class="hero-actions">
          <a class="btn light" href="<?= url('produk/index.php') ?>">
            Jelajahi Produk ↗
          </a>
          <a class="text-btn" href="<?= url('pages/tentang.php') ?>">
            Tentang Kami
          </a>
        </div>
      </div>

      <div class="identity-visual">
        <img
          class="identity-main-image"
          src="<?= url('image/banner/slide4/identity-4.png') ?>"
          alt="Proudly Indonesian Snack">
      </div>

    </div>

    <!-- CAROUSEL NAVIGATION -->
    <div class="hero-dots">
      <button class="hero-dot active" data-slide="0" aria-label="Slide 1"></button>
      <button class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
      <button class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
      <button class="hero-dot" data-slide="3" aria-label="Slide 4"></button>
    </div>
  </section>

  <?php
  $whyUs = [
    ['tone' => 'red',    'title' => 'Garing Sampai Suapan Terakhir', 'desc' => 'Digoreng matang merata, dikemas rapat supaya renyahnya tetap terjaga.'],
    ['tone' => 'green',  'title' => 'Bahan Pilihan',                 'desc' => 'Ketan, udang, dan cumi dipilih teliti. Rasa gurihnya terasa jujur.'],
    ['tone' => 'orange', 'title' => 'Rasa Nggak Biasa',             'desc' => 'Dari rengginang cumi sampai rempeyek udang rebon. Ada yang baru buat dicoba.'],
    ['tone' => 'ink',    'title' => 'Ukuran Pas',                    'desc' => 'Kecil buat dicoba sendiri, besar buat dibagi bareng.'],
    ['tone' => 'red2',   'title' => 'Bayar Fleksibel',               'desc' => 'COD atau transfer. Ambil sendiri atau kami antar ke rumah.'],
    ['tone' => 'green',  'title' => 'Eceran atau Partai',            'desc' => 'Beli satuan buat ngemil, atau ambil partai untuk warung dan reseller.'],
  ];
  ?>
  <section class="why-section">
    <div class="section-head">
      <div>
        <span class="eyebrow">WHY CHOOSE US</span>
        <h2>SIX REASONS<br>TO KEEP CRUNCHING.</h2>
      </div>
      <p class="why-intro">Camilan tradisional dari Condet, dibuat supaya kamu nggak perlu mikir dua kali.</p>
    </div>
    <div class="why-grid">
      <?php foreach ($whyUs as $i => $w): $n = $i + 1; ?>
        <article class="why-card why-tone-<?= $w['tone'] ?>">
          <span class="why-ph">Foto <?= $n ?> · 600×1200</span>
          <img src="<?= url('image/why/why-' . $n . '.jpg') ?>" alt="" loading="lazy" onerror="this.remove()">
          <div class="why-text">
            <h3><?= e($w['title']) ?></h3>
            <p><?= e($w['desc']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="section">
    <div class="section-head">
      <div><span class="eyebrow">BEST SELLERS</span>
        <h2>WHERE EVERY CRUNCH<br>HITS DIFFERENT.</h2>
      </div><a class="text-btn" href="<?= url('produk/index.php') ?>">Lihat semua →</a>
    </div>
    <div class="product-grid six">
      <?php foreach ($top as $p): ?><article class="product-card">
          <a href="<?= url('produk/detail.php?id=' . $p['id']) ?>" class="product-image"><img src="<?= product_image($p['gambar']) ?>" alt="<?= e($p['nama_produk']) ?>" onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'"></a>
          <div class="product-info">
            <a class="product-text-link" href="<?= url('produk/detail.php?id=' . $p['id']) ?>">
              <span class="category"><?= e($p['nama_kategori']) ?></span>
              <h3><?= e($p['nama_produk']) ?></h3>
              <strong><?= rupiah($p['harga_jual']) ?></strong>
              <p><?= e(mb_strimwidth($p['deskripsi'] ?? '', 0, 95, '…')) ?></p>
            </a>
            <a class="mini-btn" href="<?= url('produk/detail.php?id=' . $p['id']) ?>">Detail</a>
          </div>
        </article><?php endforeach; ?>
    </div>
  </section>

  <?php if ($featuredPromo): ?>
    <section class="promo-strip">
      <div class="promo-strip-inner">
        <div class="promo-strip-main">
          <span class="eyebrow">PROMO AKTIF</span>
          <h2><?= e(promo_value_label($featuredPromo)) ?> <span>OFF</span></h2>
          <p class="promo-strip-name"><?= e($featuredPromo['nama_promo']) ?></p>
          <?php if (!empty($featuredPromo['deskripsi'])): ?><p class="promo-strip-desc"><?= e($featuredPromo['deskripsi']) ?></p><?php endif; ?>
          <div class="promo-strip-meta">
            <span class="promo-code"><?= e($featuredPromo['kode']) ?></span>
            <span class="promo-status <?= promo_day_ok($featuredPromo) ? 'on' : 'wait' ?>"><?= promo_day_ok($featuredPromo) ? 'Aktif hari ini' : 'Berlaku akhir pekan' ?></span>
          </div>
          <a class="btn lime" href="<?= url('pages/promo.php') ?>">Lihat Semua Promo ↗</a>
        </div>
        <?php if ($otherPromos): ?>
          <div class="promo-strip-list">
            <?php foreach ($otherPromos as $op): ?>
              <a class="promo-strip-item" href="<?= url('pages/promo.php') ?>">
                <b><?= e(promo_value_label($op)) ?></b>
                <span><?= e($op['nama_promo']) ?></span>
                <code><?= e($op['kode']) ?></code>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>

    <?php if ($latestArticles): ?>
    <section class="journal-home">
      <div class="section-head">
        <div><span class="eyebrow">CRUNCH JOURNAL</span>
          <h2>DARI JURNAL KAMI.</h2>
        </div><a class="text-btn" href="<?= url('blog/index.php') ?>">Lihat semua →</a>
      </div>
      <div class="blog-grid two">
        <?php foreach ($latestArticles as $i => $card): ?>
          <?php include __DIR__ . '/includes/blog_card.php'; ?>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
  <section class="split-banner">
    <div class="feature-photo"><img src="<?= url('image/banner/layout2.jpg') ?>" alt=""></div>
    <div class="feature-copy"><span class="eyebrow">MORE THAN A SNACK</span>
      <h2>CRUNCH IT.<br>SHARE IT.</h2>
      <p>Teman nonton, teman ngopi, teman ngobrol. Pilih rasa favoritmu dan kirimkan satu pouch buat orang tersayang.</p><a class="btn dark" href="<?= url('produk/index.php') ?>">Lihat Menu</a>
    </div>
  </section>
  <section class="cta-orange"><span class="eyebrow">READY WHEN YOU ARE</span>
    <h2>ORDER ONLINE OR<br>COME CRUNCH WITH US.</h2><a class="btn lime" href="<?= url('produk/index.php') ?>">Get Started</a>
  </section>
  <section class="section compact">
    <div class="section-head">
      <div><span class="eyebrow">TRY THE TRIO</span>
        <h2>3 PICKS. 1 HAPPY TABLE.</h2>
      </div>
    </div>
    <div class="product-grid three">
      <?php foreach ($bundle as $p): ?>
        <article class="mini-product">
          <a href="<?= url('produk/detail.php?id=' . $p['id']) ?>">
            <img src="<?= product_image($p['gambar']) ?>"
              onerror="this.src='<?= url('image/produk/placeholder.svg') ?>'"
              alt="<?= e($p['nama_produk']) ?>">

            <div>
              <span><?= e($p['nama_kategori']) ?></span>
              <h3><?= e($p['nama_produk']) ?></h3>
              <b><?= rupiah($p['harga_jual']) ?></b>
            </div>
          </a>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>