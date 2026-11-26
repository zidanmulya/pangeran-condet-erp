<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/promo.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(url('checkout/index.php'));
verify_csrf();

$items = cart_items($pdo);
if (!$items) redirect(url('cart/index.php'));

foreach ($items as $i) {
    if ($i['qty'] > $i['stok']) {
        flash('error', 'Stok ' . $i['nama_produk'] . ' tidak mencukupi.');
        redirect(url('cart/index.php'));
    }
}

$subtotal = array_sum(array_column($items, 'subtotal'));
$ongkir = 10000;

// Promo: dicek ulang di server saat pesanan dibuat (hari/periode/keranjang bisa berubah)
$kodePromo = null;
$diskon = 0.0;
if (($_SESSION['promo_kode'] ?? '') !== '') {
    $promoRes = promo_session_apply($pdo, $items);
    if (!$promoRes['ok']) {
        unset($_SESSION['promo_kode']);
        flash('error', 'Kode promo tidak bisa dipakai: ' . $promoRes['message']);
        redirect(url('checkout/index.php'));
    }
    $kodePromo = $promoRes['promo']['kode'];
    $diskon = $promoRes['diskon'];
}
$total = max(0.0, $subtotal - $diskon + $ongkir);
$payment = $_POST['metode_pembayaran'] === 'cod' ? 'cod' : 'transfer_bank';

try {
    $pdo->beginTransaction();

    $no = order_number($pdo);
    $st = $pdo->prepare("INSERT INTO pesanan (no_pesanan,pengguna_id,total_belanja,ongkir,kode_promo,diskon,total_bayar,status_pesanan,status_pembayaran,metode_pembayaran,kurir,nama_penerima,no_telp_penerima,alamat_pengiriman,catatan) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $st->execute([
        $no,
        current_user()['id'],
        $subtotal,
        $ongkir,
        $kodePromo,
        $diskon,
        $total,
        'menunggu_pembayaran',
        'belum_lunas',
        $payment,
        $_POST['kurir'] ?? 'JNE Regular',
        trim($_POST['nama_penerima']),
        trim($_POST['no_telp_penerima']),
        trim($_POST['alamat_pengiriman']),
        trim($_POST['catatan'] ?? '')
    ]);

    $orderId = (int) $pdo->lastInsertId();

    $d = $pdo->prepare("INSERT INTO detail_pesanan (pesanan_id,produk_id,ukuran_dipilih,kuantitas,harga_satuan,hpp_satuan,subtotal) VALUES (?,?,?,?,?,?,?)");
    foreach ($items as $i) {
        $d->execute([$orderId, $i['id'], $i['ukuran'], $i['qty'], $i['harga_jual'], $i['harga_beli'], $i['subtotal']]);
    }

    // COD langsung kurangi stok + ubah status
    if ($payment === 'cod') {
        foreach ($items as $i) {
            $up = $pdo->prepare("SELECT stok FROM produk WHERE id=? FOR UPDATE");
            $up->execute([$i['id']]);
            $before = (int) $up->fetchColumn();
            $after = $before - $i['qty'];
            if ($after < 0) throw new RuntimeException('Stok tidak mencukupi.');

            $pdo->prepare("UPDATE produk SET stok=? WHERE id=?")->execute([$after, $i['id']]);
            $pdo->prepare("INSERT INTO mutasi_stok (produk_id,jenis_mutasi,jumlah,stok_sebelum,stok_sesudah,nomor_referensi,keterangan,pengguna_id) VALUES (?,?,?,?,?,?,?,?)")
                ->execute([$i['id'], 'keluar_penjualan', -$i['qty'], $before, $after, $no, 'Pengurangan stok pesanan COD', current_user()['id']]);
        }
        $pdo->prepare("UPDATE pesanan SET status_pesanan='diproses' WHERE id=?")->execute([$orderId]);
    }

    $pdo->commit();
    $_SESSION['cart'] = [];
    unset($_SESSION['promo_kode']);

    // Transfer bank → ke halaman bayar (upload bukti)
    // COD → ke halaman sukses
    if ($payment === 'transfer_bank') {
        redirect(url('checkout/bayar.php?no=' . urlencode($no)));
    }

    flash('success', 'Pesanan berhasil dibuat: ' . $no);
    redirect(url('checkout/success.php?no=' . urlencode($no)));

} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Checkout gagal: ' . $e->getMessage());
    redirect(url('checkout/index.php'));
}