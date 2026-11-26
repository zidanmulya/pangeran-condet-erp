<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'SDM & Kurir';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $st = $pdo->prepare("INSERT INTO karyawan (nama,no_telp,jabatan,status) VALUES (?,?,?,?)");
    $st->execute([trim($_POST['nama']), trim($_POST['no_telp']), trim($_POST['jabatan']), $_POST['status'] ?? 'aktif']);
    flash('success', 'Data karyawan ditambahkan.');
    redirect(url('admin/sdm/index.php'));
}
$rows = $pdo->query("SELECT * FROM karyawan ORDER BY id DESC")->fetchAll();
include __DIR__ . '/../_header.php'; ?>
<div class="admin-two">
    <section class="panel">
        <h2>Tambah Karyawan / Kurir</h2>
        <form method="post" class="form-stack"><?= csrf_field() ?><label>Nama<input name="nama" required></label><label>No. Telepon<input name="no_telp"></label><label>Jabatan<select name="jabatan">
                    <option>Karyawan</option>
                    <option>Kurir</option>
                    <option>Gudang</option>
                    <option>Kasir</option>
                </select></label><label>Status<select name="status">
                    <option>aktif</option>
                    <option>nonaktif</option>
                </select></label><button class="btn primary">Tambah</button></form>
    </section>
    <section class="panel">
        <h2>Daftar SDM</h2><?php foreach ($rows as $r): ?><div class="stock-row">
                <div><b><?= e($r['nama']) ?></b><small><?= e($r['jabatan']) ?> • <?= e($r['no_telp']) ?></small></div><span class="badge <?= badge_class($r['status']) ?>"><?= e($r['status']) ?></span>
            </div><?php endforeach; ?>
    </section>
</div><?php include __DIR__ . '/../_footer.php'; ?>