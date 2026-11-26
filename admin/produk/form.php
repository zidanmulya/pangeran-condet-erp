<?php require_once __DIR__ . '/../_guard.php';
$id = (int)($_GET['id'] ?? 0);
$p = ['kategori_id' => '', 'kode_produk' => '', 'nama_produk' => '', 'slug' => '', 'deskripsi' => '', 'ukuran' => 'M (360 gram)', 'harga_beli' => '', 'harga_jual' => '', 'stok' => 0, 'stok_minimum' => 5, 'berat_gram' => 100, 'gambar' => 'image/produk/placeholder.svg', 'status' => 'aktif'];
if ($id) {
    $s = $pdo->prepare("SELECT * FROM produk WHERE id=?");
    $s->execute([$id]);
    $p = $s->fetch() ?: $p;
}
$cats = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data = [(int)$_POST['kategori_id'], trim($_POST['kode_produk']), trim($_POST['nama_produk']), slugify($_POST['nama_produk']), trim($_POST['deskripsi']), trim($_POST['ukuran']), floatval($_POST['harga_beli']), floatval($_POST['harga_jual']), max(0, (int)$_POST['stok']), max(0, (int)$_POST['stok_minimum']), max(1, (int)$_POST['berat_gram']), trim($_POST['gambar']) ?: 'image/produk/placeholder.svg', $_POST['status'] ?? 'aktif'];
    try {
        if ($id) {
            $st = $pdo->prepare("UPDATE produk SET kategori_id=?,kode_produk=?,nama_produk=?,slug=?,deskripsi=?,ukuran=?,harga_beli=?,harga_jual=?,stok=?,stok_minimum=?,berat_gram=?,gambar=?,status=? WHERE id=?");
            $st->execute([...$data, $id]);
        } else {
            $st = $pdo->prepare("INSERT INTO produk (kategori_id,kode_produk,nama_produk,slug,deskripsi,ukuran,harga_beli,harga_jual,stok,stok_minimum,berat_gram,gambar,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $st->execute($data);
        }
        flash('success', 'Produk berhasil disimpan.');
        redirect(url('admin/produk/index.php'));
    } catch (Throwable $e) {
        flash('error', 'Gagal menyimpan: ' . $e->getMessage());
    }
}
$pageTitle = $id ? 'Edit Produk' : 'Tambah Produk';
include __DIR__ . '/../_header.php'; ?>
<div class="panel narrow-panel">
    <form method="post" class="form-stack"><?= csrf_field() ?><div class="form-grid"><label>Kategori<select name="kategori_id" required><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= $p['kategori_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nama_kategori']) ?></option><?php endforeach; ?></select></label><label>SKU<input name="kode_produk" value="<?= e($p['kode_produk']) ?>" required></label></div><label>Nama Produk<input name="nama_produk" value="<?= e($p['nama_produk']) ?>" required></label><label>Deskripsi<textarea name="deskripsi"><?= e($p['deskripsi']) ?></textarea></label>
        <div class="form-grid"><label>Ukuran<input name="ukuran" value="<?= e($p['ukuran']) ?>"></label><label>Berat (gram)<input type="number" name="berat_gram" value="<?= $p['berat_gram'] ?>"></label></div>
        <div class="form-grid"><label>Harga Beli<input type="number" name="harga_beli" value="<?= $p['harga_beli'] ?>" min="0"></label><label>Harga Jual<input type="number" name="harga_jual" value="<?= $p['harga_jual'] ?>" min="0"></label></div>
        <div class="form-grid"><label>Stok<input type="number" name="stok" value="<?= $p['stok'] ?>" min="0"></label><label>Stok Minimum<input type="number" name="stok_minimum" value="<?= $p['stok_minimum'] ?>" min="0"></label></div><label>Path Gambar<input name="gambar" value="<?= e($p['gambar']) ?>" placeholder="image/produk/rng/rng-ori-m.jpg"></label><label>Status<select name="status">
                <option value="aktif" <?= $p['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $p['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select></label>
        <div><button class="btn primary">Simpan</button> <a class="btn outline" href="<?= url('admin/produk/index.php') ?>">Batal</a></div>
    </form>
</div><?php include __DIR__ . '/../_footer.php'; ?>