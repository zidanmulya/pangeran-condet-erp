<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/promo.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('checkout/index.php'));
verify_csrf();

$items = cart_items($pdo);
if (!$items) redirect(url('cart/index.php'));

if (($_POST['aksi'] ?? '') === 'lepas') {
    unset($_SESSION['promo_kode']);
    flash('success', 'Kode promo dilepas.');
} else {
    $res = promo_apply($pdo, (string)($_POST['kode'] ?? ''), $items);
    if ($res['ok']) {
        $_SESSION['promo_kode'] = $res['promo']['kode'];
        flash('success', 'Kode ' . $res['promo']['kode'] . ' dipasang. Kamu hemat ' . rupiah($res['diskon']) . '.');
    } else {
        flash('error', $res['message']);
    }
}

redirect(url('checkout/index.php'));