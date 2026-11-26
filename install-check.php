<?php
require_once __DIR__.'/includes/auth.php';
$checks=[
'PHP >= 8.0'=>version_compare(PHP_VERSION,'8.0.0','>='),
'PDO MySQL'=>extension_loaded('pdo_mysql'),
'Database'=>isset($pdo),
'Users table'=>(bool)$pdo->query("SHOW TABLES LIKE 'pengguna'")->fetchColumn(),
'Products table'=>(bool)$pdo->query("SHOW TABLES LIKE 'produk'")->fetchColumn(),
'ERP extension'=> (bool)$pdo->query("SHOW TABLES LIKE 'notifikasi'")->fetchColumn(),
];
?><!doctype html><html><head><meta charset="utf-8"><title>Install Check</title><link rel="stylesheet" href="<?= url('assets/css/style.css') ?>"></head><body><main class="page"><div class="page-hero small"><h1>INSTALL CHECK.</h1></div><div style="padding:40px 55px"><?php foreach($checks as $k=>$v): ?><p><?= $v?'✅':'❌' ?> <?= e($k) ?></p><?php endforeach; ?></div></main></body></html>