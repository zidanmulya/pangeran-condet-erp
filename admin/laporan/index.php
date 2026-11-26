<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Laporan & Analitik';
$daily = $pdo->query("SELECT DATE(tanggal_pesanan) t,SUM(total_belanja - diskon) total,COUNT(*) jumlah FROM pesanan WHERE status_pembayaran='lunas' GROUP BY DATE(tanggal_pesanan) ORDER BY t DESC LIMIT 14")->fetchAll();
$best = $pdo->query("SELECT p.nama_produk,SUM(d.kuantitas) qty,SUM(d.subtotal) revenue FROM detail_pesanan d JOIN produk p ON p.id=d.produk_id JOIN pesanan o ON o.id=d.pesanan_id WHERE o.status_pesanan<>'dibatalkan' GROUP BY p.id ORDER BY qty DESC LIMIT 10")->fetchAll();
include __DIR__ . '/../_header.php'; ?>
<div class="admin-two">
    <section class="panel">
        <h2>Penjualan Harian</h2>
        <div class="report-bars"><?php $max = max(1, ...array_map(fn($r) => (float)$r['total'], $daily));
                                    foreach (array_reverse($daily) as $r): ?><div class="bar-row"><span><?= date('d/m', strtotime($r['t'])) ?></span>
                    <div><i style="width:<?= (($r['total'] / $max) * 100) ?>%"></i></div><b><?= rupiah($r['total']) ?></b>
                </div><?php endforeach; ?></div>
    </section>
    <section class="panel">
        <h2>Produk Terlaris</h2><?php foreach ($best as $i => $b): ?><div class="rank-row"><b>#<?= $i + 1 ?></b><span><?= e($b['nama_produk']) ?></span><strong><?= (int)$b['qty'] ?> pcs</strong></div><?php endforeach; ?>
    </section>
</div><?php include __DIR__ . '/../_footer.php'; ?>