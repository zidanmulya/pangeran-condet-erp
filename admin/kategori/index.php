<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Kategori Produk';
$cats = $pdo->query("SELECT k.*,COUNT(p.id) jumlah FROM kategori k LEFT JOIN produk p ON p.kategori_id=k.id GROUP BY k.id ORDER BY k.id")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['nama_kategori']);
    $slug = slugify($name);
    $desc = trim($_POST['deskripsi']);
    if ($id) {
        $st = $pdo->prepare("UPDATE kategori SET nama_kategori=?,slug=?,deskripsi=? WHERE id=?");
        $st->execute([$name, $slug, $desc, $id]);
    } else {
        $st = $pdo->prepare("INSERT INTO kategori (nama_kategori,slug,deskripsi) VALUES (?,?,?)");
        $st->execute([$name, $slug, $desc]);
    }
    flash('success', 'Kategori disimpan.');
    redirect(url('admin/kategori/index.php'));
}
$edit = null;
if (isset($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM kategori WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}
include __DIR__ . '/../_header.php'; ?>
<div class="admin-two">
    <section class="panel">
        <div class="panel-head">
            <h2>Kategori</h2>
        </div><?php foreach ($cats as $c): ?><div class="audit-row">
                <div><b><?= e($c['nama_kategori']) ?></b><small><?= (int)$c['jumlah'] ?> produk</small></div><a href="?edit=<?= $c['id'] ?>">Edit</a>
            </div><?php endforeach; ?>
    </section>
    <section class="panel">
        <h2><?= $edit ? 'Edit' : 'Tambah' ?> Kategori</h2>
        <form class="form-stack" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>"><label>Nama<input name="nama_kategori" value="<?= e($edit['nama_kategori'] ?? '') ?>" required></label><label>Deskripsi<textarea name="deskripsi"><?= e($edit['deskripsi'] ?? '') ?></textarea></label><button class="btn primary">Simpan</button></form>
    </section>
</div><?php include __DIR__ . '/../_footer.php'; ?>