<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) redirect(is_admin() ? url('admin/dashboard.php') : url('index.php'));
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $st = $pdo->prepare("SELECT * FROM pengguna WHERE email=? AND status_aktif=1 LIMIT 1");
  $st->execute([$email]);
  $user = $st->fetch();

  if ($user && password_verify($password, $user['kata_sandi'])) {
    session_regenerate_id(true);
    unset($user['kata_sandi']);
    $_SESSION['user'] = $user;
    flash('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
    redirect($user['peran'] === 'superadmin' ? url('admin/dashboard.php') : url('index.php'));
  }
  $error = 'Email atau password tidak sesuai.';
}

$pageTitle = 'Login';
$bodyClass = 'auth-page';
include __DIR__ . '/includes/header.php';
?>
<main class="auth-shell">
  <section class="auth-visual">
    <div class="auth-copy"><span class="eyebrow">PANGERAN CONDET</span>
      <h1>YOUR DAILY<br>DOSE OF CRUNCH.</h1>
      <p>Snack tradisional yang dibuat untuk menemani cerita hari ini.</p>
    </div>
    <img src="<?= url('image/banner/layout3.png') ?>" alt="Rengginang">
  </section>
  <section class="auth-card">
    <a class="back-link" href="<?= url('index.php') ?>">◀  Kembali ke toko</a>
    <img class="login-logo" src="<?= url('image/banner/logo.png') ?>" alt="Pangeran Condet">
    <h2>Welcome back.</h2>
    <p class="muted">Masuk untuk belanja atau mengelola toko.</p>
    <?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>
    <?php include __DIR__ . '/includes/flash.php'; ?>
    <form method="post" class="form-stack">
      <?= csrf_field() ?>
      <label>Email<input type="email" name="email" required autocomplete="email"></label>
      <label>Password<input type="password" name="password" required minlength="6" autocomplete="current-password"></label>
      <button class="btn primary full" type="submit">Masuk</button>
    </form>
    <p class="center muted">Belum punya akun? <a href="<?= url('register.php') ?>">Daftar sekarang</a></p>
  </section>
</main>
</body>

</html>