<?php $pageTitle = $pageTitle ?? 'Admin ERP'; ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($pageTitle) ?> — Pangeran Condet ERP</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Anton&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>

<body class="admin-body">
    <div class="admin-layout"><?php include __DIR__ . '/../admin/_sidebar.php'; ?><main class="admin-main">
            <header class="admin-top">
                <div><span class="muted">Dashboard Utama ERP</span>
                    <h1><?= e($pageTitle) ?></h1>
                </div>
                <div class="admin-user">◉ <?= e(current_user()['nama_lengkap']) ?></div>
            </header>