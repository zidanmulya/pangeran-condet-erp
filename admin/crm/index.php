<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'CRM Pelanggan';
$rows = $pdo->query("SELECT u.id,u.nama_lengkap,u.email,u.no_telp,COUNT(o.id) jumlah_order,COALESCE(SUM(o.total_belanja - o.diskon),0) total_belanja FROM pengguna u LEFT JOIN pesanan o ON o.pengguna_id=u.id WHERE u.peran='pelanggan' GROUP BY u.id ORDER BY total_belanja DESC")->fetchAll();
include __DIR__ . '/../_header.php'; ?><section class="panel">
    <div class="panel-head">
        <h2>Ringkasan Pelanggan</h2><span class="muted">Customer Relationship Management</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Order</th>
                    <th>Total Belanja</th>
                </tr>
            </thead>
            <tbody><?php foreach ($rows as $r): ?><tr>
                        <td><?= e($r['nama_lengkap']) ?></td>
                        <td><?= e($r['email']) ?></td>
                        <td><?= e($r['no_telp']) ?></td>
                        <td><?= $r['jumlah_order'] ?></td>
                        <td><?= rupiah($r['total_belanja']) ?></td>
                    </tr><?php endforeach; ?></tbody>
        </table>
    </div>
</section><?php include __DIR__ . '/../_footer.php'; ?>