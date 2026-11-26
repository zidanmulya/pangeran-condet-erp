<header class="site-nav">
  <a class="brand" href="<?= url('index.php') ?>">
    <img src="<?= url('image/banner/logo.png') ?>" alt="Pangeran Condet">
    <span>PANGERAN<br>CONDET</span>
  </a>

  <?php
  $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

  $isHome = preg_match('#/pangeran-condet-erp/(index\.php)?$#', $currentPath);
  $isProduk = strpos($currentPath, '/produk/') !== false;
  $isPromo = strpos($currentPath, '/pages/promo.php') !== false;
  $isTentang = strpos($currentPath, '/pages/tentang.php') !== false;
  $isBlog = strpos($currentPath, '/blog/') !== false;
  $isFaq = strpos($currentPath, '/pages/faq.php') !== false;
  $isKontak = strpos($currentPath, '/pages/kontak.php') !== false;

  $notifCount = is_logged_in() ? unread_notification_count($pdo) : 0;
  ?>

  <nav class="main-nav">
    <a href="<?= url('index.php') ?>" class="<?= $isHome ? 'active' : '' ?>">
      Home
    </a>

    <a href="<?= url('produk/index.php') ?>" class="<?= $isProduk ? 'active' : '' ?>">
      Produk
    </a>

    <a href="<?= url('pages/promo.php') ?>" class="<?= $isPromo ? 'active' : '' ?>">
      Promo
    </a>

    <a href="<?= url('pages/tentang.php') ?>" class="<?= $isTentang ? 'active' : '' ?>">
      About Us
    </a>

    <a href="<?= url('blog/index.php') ?>" class="<?= $isBlog ? 'active' : '' ?>">
      Blog
    </a>

    <a href="<?= url('pages/faq.php') ?>" class="<?= $isFaq ? 'active' : '' ?>">
      FAQ
    </a>

    <a href="<?= url('pages/kontak.php') ?>" class="<?= $isKontak ? 'active' : '' ?>">
      Kontak
    </a>
  </nav>

  <form class="nav-search" action="<?= url('produk/index.php') ?>" method="get">
    <input name="q" placeholder="Cari snack..." value="<?= e($_GET['q'] ?? '') ?>">
    <button aria-label="Cari">🔎︎</button>
  </form>

  <div class="nav-actions">
    <a href="<?= url('cart/index.php') ?>" class="icon-link" title="Keranjang">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 1.9-1.4L21 8H7" />
        <circle cx="10" cy="20" r="1.3" />
        <circle cx="18" cy="20" r="1.3" />
      </svg>
      <span class="count"><?= cart_count() ?></span>
    </a>

    <?php if (is_logged_in()): ?>
      <?php
      $notifCount = function_exists('unread_notification_count') ? unread_notification_count($pdo) : 0;
      $displayName = current_user()['nama_lengkap'] ?? 'Akun';
      $initials = mb_strtoupper(mb_substr($displayName, 0, 1));
      ?>
      <a href="<?= url('user/notifikasi.php') ?>" class="icon-link" title="Notifikasi">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
          <path d="M10 21h4" />
        </svg>
        <?php if ($notifCount > 0): ?>
          <span class="count"><?= $notifCount > 99 ? '99+' : $notifCount ?></span>
        <?php endif; ?>
      </a>

      <div class="account-menu">
        <button type="button" class="account-link account-toggle" id="accountToggle" aria-expanded="false">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="8" r="4" />
            <path d="M4 21c.8-4 3.5-6 8-6s7.2 2 8 6" />
          </svg>
          <span><?= e($displayName) ?></span>
        </button>

        <div class="account-dropdown" id="accountDropdown" hidden>
          <div class="account-dropdown-head">
            <span class="account-dropdown-avatar"><?= e($initials) ?></span>
            <div>
              <b><?= e($displayName) ?></b>
              <small><?= e(current_user()['email'] ?? '') ?></small>
            </div>
          </div>

          <nav class="account-dropdown-nav">
            <?php if (is_admin()): ?>
              <a href="<?= url('admin/dashboard.php') ?>">Dashboard Admin</a>
            <?php endif; ?>
            <a href="<?= url('user/account.php') ?>">Profil</a>
            <a href="<?= url('user/pesanan.php') ?>">Pesanan</a>
            <a href="<?= url('user/tracking.php') ?>">Lacak Pesanan</a>
            <a href="<?= url('user/wishlist.php') ?>">Wishlist</a>
            <a href="<?= url('user/notifikasi.php') ?>">
              Notifikasi
              <?php if ($notifCount > 0): ?>
                <em><?= $notifCount ?></em>
              <?php endif; ?>
            </a>
            <a href="<?= url('logout.php') ?>" class="danger">Logout</a>
          </nav>
        </div>
      </div>
    <?php else: ?>
      <a href="<?= url('login.php') ?>" class="pill small">Login</a>
    <?php endif; ?>
  </div>
</header>