<?php
require_once __DIR__ . '/../_guard.php';
$active = 'artikel';

$id = (int)($_GET['id'] ?? 0);
$a = [
    'judul' => '',
    'slug' => '',
    'kategori_artikel' => 'Panduan Pemula',
    'ringkasan' => '',
    'isi' => '',
    'gambar_cover' => '',
    'produk_id' => null,
    'status' => 'draft',
    'tanggal_terbit' => null,
];

if ($id) {
    $st = $pdo->prepare('SELECT * FROM artikel WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if ($row) {
        $a = $row;
    } else {
        flash('error', 'Artikel tidak ditemukan.');
        redirect(url('admin/artikel/index.php'));
    }
}

$categories = blog_categories();
$products = $pdo->query("SELECT id, nama_produk FROM produk WHERE status = 'aktif' ORDER BY nama_produk")->fetchAll();

/**
 * Upload cover gambar ke folder image/blog/
 * Return path relatif (misal image/blog/nama.jpg) atau null jika tidak ada upload.
 */
function upload_artikel_cover(array $file): ?string
{
    if (empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Gagal mengunggah file (kode error: ' . $file['error'] . ').');
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $maxSize = 3 * 1024 * 1024; // 3MB

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        throw new RuntimeException('Format gambar tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowedMime, true)) {
        throw new RuntimeException('Tipe file tidak valid.');
    }

    if ($file['size'] > $maxSize) {
        throw new RuntimeException('Ukuran gambar maksimal 3MB.');
    }

    $uploadDir = __DIR__ . '/../../image/blog/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = 'artikel_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Gagal menyimpan file ke server.');
    }

    return 'image/blog/' . $filename;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $judul = trim($_POST['judul'] ?? '');
    $slugInput = trim($_POST['slug'] ?? '');
    $slug = $slugInput !== '' ? slugify($slugInput) : slugify($judul);
    $kategori = trim($_POST['kategori_artikel'] ?? '');
    $ringkasan = trim($_POST['ringkasan'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $gambarManual = trim($_POST['gambar_cover'] ?? '');
    $produkId = (int)($_POST['produk_id'] ?? 0) ?: null;
    $status = ($_POST['status'] ?? 'draft') === 'terbit' ? 'terbit' : 'draft';
    $tanggalInput = trim($_POST['tanggal_terbit'] ?? '');

    $errorMsg = null;
    $gambar = $a['gambar_cover'] ?? ''; // default: gambar lama

    try {
        // Prioritas: file upload > path manual > gambar lama
        $uploaded = upload_artikel_cover($_FILES['gambar_file'] ?? []);
        if ($uploaded) {
            $gambar = $uploaded;
        } elseif ($gambarManual !== '') {
            $gambar = $gambarManual;
        }
    } catch (Throwable $e) {
        $errorMsg = $e->getMessage();
    }

    if ($errorMsg) {
        flash('error', $errorMsg);
    } elseif ($judul === '' || $ringkasan === '' || $isi === '') {
        flash('error', 'Judul, ringkasan, dan isi wajib diisi.');
    } elseif (!in_array($kategori, $categories, true)) {
        flash('error', 'Kategori tidak valid.');
    } else {
        // Pastikan slug unik
        $check = $pdo->prepare('SELECT id FROM artikel WHERE slug = ? AND id != ?');
        $check->execute([$slug, $id]);
        if ($check->fetch()) {
            $slug .= '-' . ($id ?: time());
        }

        $tanggalTerbit = null;
        if ($tanggalInput !== '') {
            $ts = strtotime($tanggalInput);
            $tanggalTerbit = $ts ? date('Y-m-d H:i:s', $ts) : null;
        }
        if ($status === 'terbit' && !$tanggalTerbit) {
            $tanggalTerbit = date('Y-m-d H:i:s');
        }
        if ($status === 'draft' && $tanggalInput === '' && !empty($a['tanggal_terbit'])) {
            $tanggalTerbit = $a['tanggal_terbit'];
        }

        $penulisId = current_user()['id'] ?? null;

        try {
            if ($id) {
                $st = $pdo->prepare("
                    UPDATE artikel SET
                        judul = ?, slug = ?, kategori_artikel = ?, ringkasan = ?, isi = ?,
                        gambar_cover = ?, produk_id = ?, status = ?, tanggal_terbit = ?,
                        penulis_id = COALESCE(penulis_id, ?)
                    WHERE id = ?
                ");
                $st->execute([
                    $judul,
                    $slug,
                    $kategori,
                    $ringkasan,
                    $isi,
                    $gambar ?: null,
                    $produkId,
                    $status,
                    $tanggalTerbit,
                    $penulisId,
                    $id
                ]);
            } else {
                $st = $pdo->prepare("
                    INSERT INTO artikel
                        (judul, slug, kategori_artikel, ringkasan, isi, gambar_cover, produk_id, penulis_id, status, tanggal_terbit)
                    VALUES (?,?,?,?,?,?,?,?,?,?)
                ");
                $st->execute([
                    $judul,
                    $slug,
                    $kategori,
                    $ringkasan,
                    $isi,
                    $gambar ?: null,
                    $produkId,
                    $penulisId,
                    $status,
                    $tanggalTerbit
                ]);
            }
            flash('success', 'Artikel berhasil disimpan.');
            redirect(url('admin/artikel/index.php'));
        } catch (Throwable $e) {
            flash('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    // Refill form kalau error
    $a = array_merge($a, [
        'judul' => $judul,
        'slug' => $slug,
        'kategori_artikel' => $kategori,
        'ringkasan' => $ringkasan,
        'isi' => $isi,
        'gambar_cover' => $gambar,
        'produk_id' => $produkId,
        'status' => $status,
        'tanggal_terbit' => $tanggalTerbit ?? ($a['tanggal_terbit'] ?? null),
    ]);
}

$pageTitle = $id ? 'Edit Artikel' : 'Tulis Artikel';
include __DIR__ . '/../_header.php';
?>
<div class="panel narrow-panel">
    <?php if ($m = flash('error')): ?><div class="toast danger"><?= e($m) ?></div><?php endif; ?>

    <form method="post" class="form-stack" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <label>Judul
            <input name="judul" value="<?= e($a['judul']) ?>" required maxlength="180"
                placeholder="Judul artikel yang menarik">
        </label>

        <label>Slug (URL)
            <input name="slug" value="<?= e($a['slug']) ?>" maxlength="200"
                placeholder="otomatis dari judul jika dikosongkan">
            <small class="muted">Contoh: panduan-memilih-rasa-pertama-kali</small>
        </label>

        <div class="form-grid">
            <label>Kategori
                <select name="kategori_artikel" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c) ?>" <?= ($a['kategori_artikel'] ?? '') === $c ? 'selected' : '' ?>>
                            <?= e($c) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Status
                <select name="status">
                    <option value="draft" <?= ($a['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="terbit" <?= ($a['status'] ?? '') === 'terbit' ? 'selected' : '' ?>>Terbit</option>
                </select>
            </label>
        </div>

        <label>Ringkasan (maks. 300 karakter)
            <textarea name="ringkasan" rows="3" required maxlength="300"
                placeholder="Teks singkat untuk kartu artikel di halaman blog"><?= e($a['ringkasan']) ?></textarea>
        </label>

        <label>Isi Artikel (HTML sederhana: p, h2, ul, li, strong)
            <textarea name="isi" rows="14" required
                placeholder="<p>Paragraf pembuka...</p>&#10;<h2>Judul bagian</h2>&#10;<ul><li>Poin 1</li></ul>"><?= e($a['isi']) ?></textarea>
        </label>

        <label>Upload Gambar Cover
            <input type="file" name="gambar_file" accept="image/jpeg,image/png,image/webp,image/gif">
            <small class="muted">JPG / PNG / WEBP / GIF, maks. 3MB. Disimpan ke folder image/blog/</small>
        </label>

        <?php if (!empty($a['gambar_cover'])): ?>
            <div class="artikel-cover-preview">
                <small class="muted">Cover saat ini:</small>
                <img src="<?= e(url($a['gambar_cover'])) ?>" alt="Cover"
                    onerror="this.parentElement.style.display='none'">
            </div>
        <?php endif; ?>

        <label>Atau isi path manual (opsional)
            <input name="gambar_cover" value="<?= e($a['gambar_cover'] ?? '') ?>"
                placeholder="image/blog/nama-file.jpg">
            <small class="muted">Kalau upload file di atas, path manual diabaikan</small>
        </label>

        <div class="form-grid">
            <label>Tanggal Terbit
                <input type="datetime-local" name="tanggal_terbit"
                    value="<?= !empty($a['tanggal_terbit']) ? date('Y-m-d\TH:i', strtotime($a['tanggal_terbit'])) : '' ?>">
                <small class="muted">Kosongkan + status Terbit = waktu sekarang</small>
            </label>
            <label>Produk terkait (opsional)
                <select name="produk_id">
                    <option value="">— Tidak terkait produk —</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" <?= (int)($a['produk_id'] ?? 0) === (int)$p['id'] ? 'selected' : '' ?>>
                            <?= e($p['nama_produk']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div>
            <button class="btn primary" type="submit">Simpan Artikel</button>
            <a class="btn outline" href="<?= url('admin/artikel/index.php') ?>">Batal</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/../_footer.php'; ?>