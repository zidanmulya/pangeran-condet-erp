<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Keuangan & Jurnal';
$income = (float)$pdo->query("SELECT COALESCE(SUM(kredit),0) FROM jurnal_keuangan WHERE kode_akun='401'")->fetchColumn();
$cogs = (float)$pdo->query("SELECT COALESCE(SUM(debit),0) FROM jurnal_keuangan WHERE kode_akun='501'")->fetchColumn();
$opex = (float)$pdo->query("SELECT COALESCE(SUM(debit),0) FROM jurnal_keuangan WHERE kode_akun IN ('601','602','603')")->fetchColumn();
$profit = $income - $cogs - $opex;
$journal = $pdo->query("SELECT j.*,a.nama_akun FROM jurnal_keuangan j JOIN akun_rekening a ON a.kode_akun=j.kode_akun ORDER BY j.tanggal DESC,j.id DESC LIMIT 50")->fetchAll();
include __DIR__ . '/../_header.php'; ?>
<div class="kpi-grid three">
    <div class="kpi"><span>Pendapatan</span><strong><?= rupiah($income) ?></strong></div>
    <div class="kpi"><span>HPP</span><strong><?= rupiah($cogs) ?></strong></div>
    <div class="kpi"><span>Laba Sederhana</span><strong><?= rupiah($profit) ?></strong></div>
</div>
<section class="panel">
    <div class="panel-head">
        <h2>Jurnal Umum</h2><span class="muted">Double-entry</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No Jurnal</th>
                    <th>Tanggal</th>
                    <th>Akun</th>
                    <th>Debit</th>
                    <th>Kredit</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody><?php foreach ($journal as $j): ?><tr>
                        <td><?= e($j['no_jurnal']) ?></td>
                        <td><?= e($j['tanggal']) ?></td>
                        <td><?= e($j['kode_akun'] . ' — ' . $j['nama_akun']) ?></td>
                        <td><?= rupiah($j['debit']) ?></td>
                        <td><?= rupiah($j['kredit']) ?></td>
                        <td><?= e($j['keterangan']) ?></td>
                    </tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section><?php include __DIR__ . '/../_footer.php'; ?>