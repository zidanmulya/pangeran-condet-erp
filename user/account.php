<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$userId = (int)current_user()['id'];
$tab = $_GET['tab'] ?? 'profil'; // profil | password

// --- Update Profil ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'profil') {
    verify_csrf();
    $name = trim($_POST['nama_lengkap'] ?? '');
    $phone = trim($_POST['no_telp'] ?? '');
    $address = trim($_POST['alamat'] ?? '');

    if ($name === '') {
        flash('error', 'Nama lengkap wajib diisi.');
    } else {
        $st = $pdo->prepare("UPDATE pengguna SET nama_lengkap=?, no_telp=?, alamat=? WHERE id=?");
        $st->execute([$name, $phone, $address, $userId]);
        $_SESSION['user']['nama_lengkap'] = $name;
        $_SESSION['user']['no_telp'] = $phone;
        $_SESSION['user']['alamat'] = $address;
        flash('success', 'Profil berhasil diperbarui.');
    }
    redirect(url('user/account.php'));
}

// --- Ganti Password ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'password') {
    verify_csrf();
    $current = $_POST['password_lama'] ?? '';
    $new     = $_POST['password_baru'] ?? '';
    $confirm = $_POST['password_konfirmasi'] ?? '';

    $st = $pdo->prepare("SELECT kata_sandi FROM pengguna WHERE id = ?");
    $st->execute([$userId]);
    $row = $st->fetch();

    if (!$row || !password_verify($current, $row['kata_sandi'])) {
        flash('error', 'Password lama tidak sesuai.');
        redirect(url('user/account.php?tab=password'));
    }

    if (strlen($new) < 6) {
        flash('error', 'Password baru minimal 6 karakter.');
        redirect(url('user/account.php?tab=password'));
    }

    if ($new !== $confirm) {
        flash('error', 'Konfirmasi password baru tidak cocok.');
        redirect(url('user/account.php?tab=password'));
    }

    if (password_verify($new, $row['kata_sandi'])) {
        flash('error', 'Password baru tidak boleh sama dengan password lama.');
        redirect(url('user/account.php?tab=password'));
    }

    $hash = password_hash($new, PASSWORD_BCRYPT);
    $pdo->prepare("UPDATE pengguna SET kata_sandi = ? WHERE id = ?")->execute([$hash, $userId]);
    flash('success', 'Password berhasil diganti. Silakan gunakan password baru saat login berikutnya.');
    redirect(url('user/account.php?tab=password'));
}

$pageTitle = 'Akun Saya';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/flash.php';
?>
<main class="page account-layout">
    <aside class="account-side">
        <div class="avatar">PC</div>
        <h3><?= e(current_user()['nama_lengkap']) ?></h3>
        <span><?= e(current_user()['email']) ?></span>
        <nav>
            <a class="<?= $tab === 'profil' ? 'active' : '' ?>" href="<?= url('user/account.php') ?>">Profil</a>
            <a class="<?= $tab === 'password' ? 'active' : '' ?>" href="<?= url('user/account.php?tab=password') ?>">Ganti Password</a>
            <a href="<?= url('user/pesanan.php') ?>">Pesanan</a>
            <a href="<?= url('user/tracking.php') ?>">Lacak Pesanan</a>
            <a href="<?= url('user/wishlist.php') ?>">Wishlist</a>
            <a href="<?= url('user/notifikasi.php') ?>">Notifikasi</a>
            <a href="<?= url('logout.php') ?>">Logout</a>
        </nav>
    </aside>

    <section class="account-content">
        <?php if ($tab === 'password'): ?>
            <span class="eyebrow">SECURITY</span>
            <h1>GANTI PASSWORD.</h1>
            <p class="muted" style="margin-bottom:20px;">Pastikan password baru kuat dan hanya kamu yang tahu.</p>

            <form class="form-stack narrow" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="password">

                <label>Password Lama
                    <input type="password" name="password_lama" required autocomplete="current-password">
                </label>

                <label>Password Baru
                    <input type="password" name="password_baru" minlength="6" required autocomplete="new-password">
                    <small class="muted">Minimal 6 karakter</small>
                </label>

                <label>Konfirmasi Password Baru
                    <input type="password" name="password_konfirmasi" minlength="6" required autocomplete="new-password">
                </label>

                <button class="btn primary">Simpan Password Baru</button>
            </form>

        <?php else: ?>
            <span class="eyebrow">MY ACCOUNT</span>
            <h1>PROFILE.</h1>

            <form class="form-stack narrow" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="profil">

                <label>Nama Lengkap
                    <input name="nama_lengkap" value="<?= e(current_user()['nama_lengkap']) ?>" required>
                </label>

                <label>Email
                    <input value="<?= e(current_user()['email']) ?>" disabled>
                </label>

                <label>No. Telepon
                    <input name="no_telp" value="<?= e(current_user()['no_telp'] ?? '') ?>">
                </label>

                <label>Alamat
                    <textarea name="alamat"><?= e(current_user()['alamat'] ?? '') ?></textarea>
                </label>

                <button class="btn primary">Simpan Profil</button>
            </form>
        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>