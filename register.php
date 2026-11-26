<?php
require_once __DIR__ . '/includes/auth.php';
if (is_logged_in()) redirect(url('index.php'));
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['nama_lengkap'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['no_telp'] ?? '');
    $password = $_POST['password'] ?? '';
    $address = trim($_POST['alamat'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Lengkapi data dengan benar. Password minimal 6 karakter.';
    } else {
        try {
            $st = $pdo->prepare("INSERT INTO pengguna (nama_lengkap,email,kata_sandi,no_telp,alamat,peran) VALUES (?,?,?,?,?,'pelanggan')");
            $st->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT), $phone, $address]);
            flash('success', 'Registrasi berhasil. Silakan login.');
            redirect(url('login.php'));
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000' ? 'Email sudah terdaftar.' : 'Registrasi gagal.';
        }
    }
}
$pageTitle = 'Daftar';
$bodyClass = 'auth-page';
include __DIR__ . '/includes/header.php';
?>
<main class="auth-shell">
    <section class="auth-visual register-visual">
        <div class="auth-copy"><span class="eyebrow">JOIN THE CRUNCH</span>
            <h1>BUAT AKUN.<br>BELANJA ENAK.</h1>
            <p>Daftar sekali, checkout lebih cepat, dan lacak pesananmu.</p>
        </div><img src="<?= url('image/banner/register.png') ?>" alt="Camilan Pangeran Condet">
    </section>
    <section class="auth-card"><a class="back-link" href="<?= url('index.php') ?>">← Kembali ke toko</a><img class="login-logo" src="<?= url('image/banner/logo.png') ?>" alt="Pangeran Condet">
        <h2>Bikin akun.</h2>
        <?php if ($error): ?><div class="alert danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="form-stack"><?= csrf_field() ?>
            <label>Nama Lengkap<input name="nama_lengkap" required></label>
            <label>Email<input type="email" name="email" required></label>
            <label>No. Telepon<input name="no_telp"></label>
            <label>Alamat<input name="alamat"></label>
            <label>Password<input type="password" name="password" minlength="6" required></label>
            <button class="btn primary full">Daftar</button>
        </form>
        <p class="center muted">Sudah punya akun? <a href="<?= url('login.php') ?>">Login</a></p>
    </section>
</main>
</body>

</html>