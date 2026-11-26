<?php
require_once __DIR__ . '/../_guard.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('admin/produksi/index.php'));
verify_csrf();

$produkId = (int)$_POST['produk_id'];
$qty = max(1, (int)$_POST['qty']);
$potongKemasan = !empty($_POST['potong_kemasan']);

function cari_bom_p(PDO $pdo, string $kodeProdukSku): ?array
{
    $parts = explode('-', $kodeProdukSku);
    $s = $pdo->prepare("SELECT * FROM bom WHERE kode_produk=? AND kode_rasa=?");
    $s->execute([$parts[0], $parts[1] ?? 'ORI']);
    return $s->fetch() ?: null;
}

try {
    $pdo->beginTransaction();

    // --- kunci produk jadi ---
    $s = $pdo->prepare("SELECT * FROM produk WHERE id=? FOR UPDATE");
    $s->execute([$produkId]);
    $produk = $s->fetch();
    if (!$produk) throw new RuntimeException('Produk tidak ditemukan.');
    if ($produk['status'] !== 'aktif') throw new RuntimeException('Produk nonaktif tidak bisa diproduksi.');

    $bom = cari_bom_p($pdo, $produk['kode_produk']);
    if (!$bom) throw new RuntimeException('Produk ini belum punya BOM. Buat resep dulu di menu Bill of Materials.');

    // --- hitung kebutuhan (sama persis dengan preview) ---
    $faktor = ($qty * (int)$produk['berat_gram']) / (int)$bom['basis_gram'];
    $s = $pdo->prepare("SELECT d.bahan_baku_id, d.kebutuhan, bb.kode, bb.isi_per_satuan
                        FROM bom_detail d JOIN bahan_baku bb ON bb.id = d.bahan_baku_id WHERE d.bom_id=?");
    $s->execute([$bom['id']]);
    $kebutuhan = [];
    foreach ($s->fetchAll() as $d) {
        $kebutuhan[$d['bahan_baku_id']] = ceil((($d['kebutuhan'] * $faktor) / $d['isi_per_satuan']) * 100) / 100;
    }
    if ($potongKemasan) {
        $u = strtoupper(substr(trim($produk['ukuran']), 0, 1));
        $kodePouch = ['S' => 'PK001', 'M' => 'PK002', 'L' => 'PK003'][$u] ?? null;
        foreach ([$kodePouch, 'PK004'] as $kodeK) {
            if (!$kodeK) continue;
            $sk = $pdo->prepare("SELECT id FROM bahan_baku WHERE kode=?");
            $sk->execute([$kodeK]);
            $bk = $sk->fetch();
            if ($bk) $kebutuhan[$bk['id']] = (float)$qty;
        }
    }
    if (!$kebutuhan) throw new RuntimeException('Resep ini belum punya komposisi bahan.');

    // --- nomor referensi PROD-YYYYMMDD-XXX ---
    $ymd = date('Ymd');
    $c = $pdo->query("SELECT COUNT(DISTINCT nomor_referensi) AS c FROM mutasi_stok WHERE nomor_referensi LIKE 'PROD-$ymd-%'")->fetch();
    $ref = 'PROD-' . $ymd . '-' . str_pad((int)$c['c'] + 1, 3, '0', STR_PAD_LEFT);

    // --- kunci & cek stok tiap bahan, lalu potong ---
    $userId = current_user()['id'];
    $tidakCukup = [];
    $potong = [];
    foreach ($kebutuhan as $bahanId => $jumlah) {
        $sb = $pdo->prepare("SELECT id, nama, satuan_beli, stok FROM bahan_baku WHERE id=? FOR UPDATE");
        $sb->execute([$bahanId]);
        $b = $sb->fetch();
        if (!$b) throw new RuntimeException('Bahan tidak ditemukan (kemungkinan dihapus).');
        if ((float)$b['stok'] < $jumlah) {
            $tidakCukup[] = $b['nama'] . ' kurang ' . number_format($jumlah - (float)$b['stok'], 2, ',', '.') . ' ' . $b['satuan_beli'];
            continue;
        }
        $potong[] = [$bahanId, (float)$b['stok'], $jumlah];
    }
    if ($tidakCukup) throw new RuntimeException('Stok tidak cukup: ' . implode('; ', $tidakCukup));

    foreach ($potong as [$bahanId, $stokLama, $jumlah]) {
        $stokBaru = $stokLama - $jumlah;
        $pdo->prepare("UPDATE bahan_baku SET stok=? WHERE id=?")->execute([$stokBaru, $bahanId]);
        $pdo->prepare("INSERT INTO mutasi_bahan (bahan_baku_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id) VALUES (?,?,?,?,?,?,?,?)")
            ->execute([$bahanId, 'produksi', -$jumlah, $stokLama, $stokBaru, $ref, 'Produksi ' . $qty . ' pcs ' . $produk['kode_produk'], $userId]);
    }

    // --- tambah stok produk jadi ---
    $stokProdukLama = (int)$produk['stok'];
    $stokProdukBaru = $stokProdukLama + $qty;
    $pdo->prepare("UPDATE produk SET stok=? WHERE id=?")->execute([$stokProdukBaru, $produkId]);
    $pdo->prepare("INSERT INTO mutasi_stok (produk_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id) VALUES (?,?,?,?,?,?,?,?)")
        ->execute([$produkId, 'masuk_restock', $qty, $stokProdukLama, $stokProdukBaru, $ref, 'Hasil produksi: ' . e($bom['nama_resep']), $userId]);

    $pdo->commit();
    flash('success', "Produksi $qty kemasan {$produk['nama_produk']} berhasil (ref $ref).");
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Produksi dibatalkan: ' . $e->getMessage());
}
redirect(url('admin/produksi/index.php'));
