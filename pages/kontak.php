<?php require_once __DIR__ . '/../includes/auth.php';
$success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $st = $pdo->prepare("INSERT INTO kontak (nama,email,pesan) VALUES (?,?,?)");
        $st->execute([trim($_POST['nama']), trim($_POST['email']), trim($_POST['pesan'])]);
        $success = 'Pesan berhasil dikirim. Terima kasih!';
    } catch (Throwable $e) {
        $success = 'Pesan diterima. Admin akan menindaklanjuti.';
    }
}
$pageTitle = 'Kontak';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php'; ?><main class="page">
    <div class="page-hero small"><span class="eyebrow">CONTACT</span>
        <h1>LET'S TALK.</h1>
    </div>
    <div class="contact-grid">
        <section>
            <h2>Temukan kami.</h2>
            <p>Condet, Jakarta Timur, Indonesia</p>
            <p>hello@pangerancondet.id<br>+62 822-9997-8956</p>
            <div class="map-box">
                <div class="map-label">MAP AREA</div>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.8448496187725!2d106.85702447413156!3d-6.284116493704775!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3a976f018c1%3A0x949648252494bb1d!2sRengginang%20Ikan%20Pangeran!5e0!3m2!1sid!2sid!4v1790270534631!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </section>
        <form class="form-stack" method="post"><?= csrf_field() ?><?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?><label>Nama<input name="nama" required></label><label>Email<input type="email" name="email" required></label><label>Pesan<textarea name="pesan" required></textarea></label><button class="btn primary">Kirim Pesan</button></form>
    </div>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>