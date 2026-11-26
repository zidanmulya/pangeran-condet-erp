<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Pengaturan Website';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($_POST['setting'] ?? [] as $k => $v) {
        $st = $pdo->prepare("INSERT INTO pengaturan(kunci,nilai) VALUES(?,?) ON DUPLICATE KEY UPDATE nilai=VALUES(nilai)");
        $st->execute([$k, trim($v)]);
    }
    flash('success', 'Pengaturan disimpan.');
    redirect(url('admin/settings/index.php'));
}
$rows = $pdo->query("SELECT * FROM pengaturan ORDER BY kunci")->fetchAll();
include __DIR__ . '/../_header.php'; ?><section class="panel narrow-panel">
    <h2>Identitas Toko</h2>
    <form method="post" class="form-stack"><?= csrf_field() ?><?php foreach ($rows as $r): ?><label><?= e(ucwords(str_replace('_', ' ', $r['kunci']))) ?><input name="setting[<?= e($r['kunci']) ?>]" value="<?= e($r['nilai']) ?>"></label><?php endforeach; ?><button class="btn primary">Simpan Pengaturan</button></form>
</section><?php include __DIR__ . '/../_footer.php'; ?>