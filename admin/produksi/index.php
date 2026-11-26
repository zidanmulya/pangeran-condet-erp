<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Produksi Barang Jadi';

// --- helper: cari BOM dari kode_produk SKU (RNG001-ORI-M -> RNG001 + ORI) ---
function cari_bom(PDO $pdo, string $kodeProdukSku): ?array
{
    $parts = explode('-', $kodeProdukSku);
    $s = $pdo->prepare("SELECT * FROM bom WHERE kode_produk=? AND kode_rasa=?");
    $s->execute([$parts[0], $parts[1] ?? 'ORI']);
    return $s->fetch() ?: null;
}

// --- helper: mapping ukuran kemasan ke kode bahan baku ---
function kode_pouch(string $ukuran): ?string
{
    $u = strtoupper(substr(trim($ukuran), 0, 1));
    return ['S' => 'PK001', 'M' => 'PK002', 'L' => 'PK003'][$u] ?? null;
}

$produkList = $pdo->query("SELECT * FROM produk WHERE status='aktif' ORDER BY kode_produk")->fetchAll();
$bahanAll = $pdo->query("SELECT * FROM bahan_baku")->fetchAll();
$bahanById = [];
foreach ($bahanAll as $b) $bahanById[$b['id']] = $b;

$produkId = (int)($_GET['id'] ?? 0);
$qty = max(1, (int)($_GET['qty'] ?? 1));
$potongKemasan = ($_GET['kemasan'] ?? '1') === '1';

$produk = null;
$bom = null;
$kebutuhan = [];   // bahan_baku_id => ['bahan'=>..,'jumlah_satuan_beli'=>..]
$totalHpp = 0;

if ($produkId) {
    foreach ($produkList as $p) if ($p['id'] == $produkId) $produk = $p;
    if ($produk) {
        $bom = cari_bom($pdo, $produk['kode_produk']);
        if ($bom) {
            $faktor = ($qty * (int)$produk['berat_gram']) / (int)$bom['basis_gram'];
            $s = $pdo->prepare("SELECT d.*, bb.kode, bb.nama, bb.jenis, bb.satuan_beli, bb.harga_beli, bb.isi_per_satuan, bb.unit_dasar, bb.stok
                                FROM bom_detail d JOIN bahan_baku bb ON bb.id = d.bahan_baku_id WHERE d.bom_id=?");
            $s->execute([$bom['id']]);
            foreach ($s->fetchAll() as $d) {
                $butuhUnit = $d['kebutuhan'] * $faktor;                       // unit dasar
                $butuhBeli = ceil(($butuhUnit / $d['isi_per_satuan']) * 100) / 100; // ceil 0,01 satuan beli
                $kebutuhan[$d['bahan_baku_id']] = [
                    'kode' => $d['kode'],
                    'nama' => $d['nama'],
                    'jenis' => $d['jenis'],
                    'satuan_beli' => $d['satuan_beli'],
                    'stok' => (float)$d['stok'],
                    'jumlah' => $butuhBeli,
                    'harga' => $butuhUnit * ($d['harga_beli'] / $d['isi_per_satuan']),
                ];
                $totalHpp += $butuhUnit * ($d['harga_beli'] / $d['isi_per_satuan']);
            }
            if ($potongKemasan) {
                foreach ([kode_pouch($produk['ukuran']), 'PK004'] as $kodeKemasan) {
                    if (!$kodeKemasan) continue;
                    foreach ($bahanAll as $b) {
                        if ($b['kode'] === $kodeKemasan) {
                            $kebutuhan[$b['id']] = [
                                'kode' => $b['kode'],
                                'nama' => $b['nama'] . ' (kemasan)',
                                'jenis' => 'kemasan',
                                'satuan_beli' => $b['satuan_beli'],
                                'stok' => (float)$b['stok'],
                                'jumlah' => (float)$qty,
                                'harga' => $qty * (float)$b['harga_beli'],
                            ];
                            $totalHpp += $qty * (float)$b['harga_beli'];
                        }
                    }
                }
            }
        }
    }
}

$kurang = false;
foreach ($kebutuhan as $k) if ($k['jumlah'] > $k['stok']) $kurang = true;

$riwayat = $pdo->query(
    "SELECT m.*, p.nama_produk, p.kode_produk FROM mutasi_stok m
     JOIN produk p ON p.id = m.produk_id
     WHERE m.jenis_mutasi='masuk_restock' AND m.nomor_referensi LIKE 'PROD-%'
     ORDER BY m.tanggal DESC LIMIT 20"
)->fetchAll();

$active = 'produksi';
include __DIR__ . '/../_header.php'; ?>
<div class="admin-two">
    <section class="panel">
        <div class="panel-head">
            <h2>Form Produksi</h2>
        </div>
        <form method="get" action="<?= url('admin/produksi/index.php') ?>" class="form-stack">
            <label>Produk (yang punya BOM)
                <select name="id" onchange="this.form.submit()">
                    <option value="">— pilih produk —</option>
                    <?php foreach ($produkList as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $p['id'] == $produkId ? 'selected' : '' ?>>
                            [<?= e($p['kode_produk']) ?>] <?= e($p['nama_produk']) ?> — stok <?= (int)$p['stok'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Jumlah Kemasan Diproduksi<input type="number" name="qty" min="1" value="<?= $qty ?>"></label>
            <label style="display:flex;align-items:center;gap:8px;font-weight:800">
                <input type="checkbox" name="kemasan" value="1" <?= $potongKemasan ? 'checked' : '' ?> style="width:auto;margin:0"> Potong kemasan & label otomatis
            </label>
            <button class="btn outline">Cek Kebutuhan Bahan</button>
        </form>
    </section>
    <section class="panel">
        <h2>Preview Kebutuhan</h2>
        <?php if (!$produk): ?>
            <p class="muted center">Pilih produk dulu untuk lihat kebutuhan bahan.</p>
        <?php elseif (!$bom): ?>
            <p class="center danger-text"><b><?= e($produk['nama_produk']) ?></b> belum punya BOM.<br><a href="<?= url('admin/bom/form.php') ?>">+ Buat resep dulu</a></p>
        <?php else: ?>
            <div class="stock-row">
                <div><b><?= e($produk['nama_produk']) ?></b>
                    <small>Resep: <?= e($bom['nama_resep']) ?> (<?= e($bom['kode_produk'] . '-' . $bom['kode_rasa']) ?>) • basis <?= (int)$bom['basis_gram'] ?>g</small>
                </div>
                <strong><?= $qty ?> <small>pouch</small></strong>
            </div>
            <?php foreach ($kebutuhan as $k): $ok = $k['jumlah'] <= $k['stok']; ?>
                <div class="stock-row">
                    <div><b><?= e($k['nama']) ?></b>
                        <small><?= e($k['kode']) ?> • stok <?= number_format($k['stok'], 2, ',', '.') ?> <?= e($k['satuan_beli']) ?></small>
                    </div>
                    <strong class="<?= $ok ? '' : 'stock-critical' ?>">−<?= number_format($k['jumlah'], 2, ',', '.') ?> <small><?= e($k['satuan_beli']) ?></small></strong>
                </div>
            <?php endforeach; ?>
            <div class="audit-row">
                <div><b>Estimasi HPP per kemasan</b><small>biaya bahan BOM + kemasan (<?= $potongKemasan ? 'termasuk' : 'belum termasuk' ?> pouch & label)</small></div>
                <strong>Rp <?= number_format($qty ? $totalHpp / $qty : 0, 0, ',', '.') ?></strong>
            </div>
            <?php if ($kurang): ?>
                <div class="alert danger">Stok bahan/kemasan tidak cukup — produksi diblokir. Restock dulu lewat menu Bahan Baku.</div>
            <?php else: ?>
                <form method="post" action="<?= url('admin/produksi/eksekusi.php') ?>" class="form-stack" style="margin-top:15px"><?= csrf_field() ?>
                    <input type="hidden" name="produk_id" value="<?= $produk['id'] ?>">
                    <input type="hidden" name="qty" value="<?= $qty ?>">
                    <input type="hidden" name="potong_kemasan" value="<?= $potongKemasan ? 1 : 0 ?>">
                    <button class="btn primary full">Eksekusi Produksi (<?= $qty ?> kemasan)</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>
<section class="panel">
    <h2>Riwayat Produksi</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Referensi</th>
                    <th>Produk</th>
                    <th class="num">Qty Jadi</th>
                    <th class="num">Stok Sebelum</th>
                    <th class="num">Stok Sesudah</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($riwayat as $r): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($r['tanggal'])) ?></td>
                        <td><b><?= e($r['nomor_referensi']) ?></b></td>
                        <td><?= e($r['nama_produk']) ?></td>
                        <td class="num">+<?= (int)$r['jumlah'] ?></td>
                        <td class="num"><?= (int)$r['stok_sebelum'] ?></td>
                        <td class="num"><?= (int)$r['stok_sesudah'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$riwayat): ?>
                    <tr>
                        <td colspan="6" class="center muted">Belum ada produksi tercatat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include __DIR__ . '/../_footer.php'; ?>