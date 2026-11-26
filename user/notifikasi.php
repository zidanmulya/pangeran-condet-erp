<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$userId = (int)current_user()['id'];

try {
    // Ambil notifikasi terbaru
    $st = $pdo->prepare("SELECT * FROM notifikasi WHERE pengguna_id = ? ORDER BY dibuat_pada DESC");
    $st->execute([$userId]);
    $notes = $st->fetchAll();

    // Tandai semua sebagai sudah dibaca saat halaman dibuka
    $pdo->prepare("UPDATE notifikasi SET dibaca = 1 WHERE pengguna_id = ? AND dibaca = 0")
        ->execute([$userId]);
} catch (Throwable $e) {
    $notes = [];
}

$pageTitle = 'Notifikasi';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="page">
    <div class="page-hero small">
        <span class="eyebrow">NOTIFICATIONS</span>
        <h1>STAY IN THE LOOP.</h1>
    </div>

    <div class="notice-list">
        <?php if ($notes): ?>
            <?php foreach ($notes as $n): ?>
                <?php
                $link = trim((string)($n['tautan'] ?? ''));
                $isUnread = empty($n['dibaca']); // data lama sebelum di-update di atas
                ?>
                <article class="notice-item <?= $isUnread ? 'is-unread' : '' ?>">
                    <span class="notice-dot"></span>
                    <div>
                        <?php if ($link !== ''): ?>
                            <h3>
                                <a href="<?= e($link) ?>" class="notice-link">
                                    <?= e($n['judul']) ?>
                                </a>
                            </h3>
                            <p>
                                <a href="<?= e($link) ?>" class="notice-link muted-link">
                                    <?= e($n['pesan']) ?>
                                </a>
                            </p>
                        <?php else: ?>
                            <h3><?= e($n['judul']) ?></h3>
                            <p><?= e($n['pesan']) ?></p>
                        <?php endif; ?>
                        <small><?= date('d M Y H:i', strtotime($n['dibuat_pada'])) ?></small>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty">
                <p>Belum ada notifikasi baru.</p>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>