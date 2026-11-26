<?php require_once __DIR__ . '/../_guard.php';
$pageTitle = 'Manajemen Pengguna';
$users = $pdo->query("SELECT id,nama_lengkap,email,no_telp,peran,status_aktif,dibuat_pada FROM pengguna ORDER BY id DESC")->fetchAll();
include __DIR__ . '/../_header.php'; ?><div class="panel">
    <div class="panel-head">
        <h2>Pengguna & Hak Akses</h2><span class="muted"><?= count($users) ?> akun</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                </tr>
            </thead>
            <tbody><?php foreach ($users as $u): ?><tr>
                        <td><?= e($u['nama_lengkap']) ?></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['no_telp']) ?></td>
                        <td><span class="badge info"><?= e($u['peran']) ?></span></td>
                        <td><?= $u['status_aktif'] ? 'Aktif' : 'Nonaktif' ?></td>
                        <td><?= date('d M Y', strtotime($u['dibuat_pada'])) ?></td>
                    </tr><?php endforeach; ?></tbody>
        </table>
    </div>
</div><?php include __DIR__ . '/../_footer.php'; ?>