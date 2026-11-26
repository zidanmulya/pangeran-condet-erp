<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/promo.php';
require_login();
$items = cart_items($pdo);
if (!$items) redirect(url('cart/index.php'));
$user = current_user();
$subtotal = array_sum(array_column($items, 'subtotal'));
$ongkir = 10000;

// Promo yang sedang dipasang: dihitung ulang tiap halaman dibuka (keranjang bisa berubah)
$promo = promo_session_apply($pdo, $items);
if ($promo['kode'] !== '' && !$promo['ok']) {
    unset($_SESSION['promo_kode']);
    flash('error', 'Kode ' . $promo['kode'] . ' dilepas: ' . $promo['message']);
    $promo = promo_session_apply($pdo, $items);
}
$diskon = $promo['ok'] ? $promo['diskon'] : 0.0;
$total = max(0.0, $subtotal - $diskon + $ongkir);

$pageTitle = 'Checkout';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
include __DIR__ . '/../includes/flash.php';
?>
<main class="page">
    <div class="page-hero small"><span class="eyebrow">CHECKOUT</span>
        <h1>ONE LAST STEP.</h1>
        <p>Pastikan alamat dan pembayaranmu benar.</p>
    </div>
    <form id="checkout-form" action="<?= url('checkout/proses.php') ?>" method="post" class="checkout-grid"><?= csrf_field() ?><section class="checkout-card">
            <h2>Alamat Pengiriman</h2>
            <div class="form-grid"><label>Nama Penerima<input name="nama_penerima" value="<?= e($user['nama_lengkap']) ?>" required></label><label>No. Telepon<input name="no_telp_penerima" value="<?= e($user['no_telp']) ?>" required></label></div><label>Alamat Lengkap<textarea name="alamat_pengiriman" required><?= e($user['alamat']) ?></textarea></label><label>Catatan<textarea name="catatan" placeholder="Contoh: jangan ditumpuk"></textarea></label>
            <h2>Metode Pembayaran</h2>
            <div class="pay-options"><label><input type="radio" name="metode_pembayaran" value="transfer_bank" checked> Transfer Bank <small>BCA/Mandiri/BRI/BNI</small></label><label><input type="radio" name="metode_pembayaran" value="cod"> COD <small>Bayar saat barang tiba</small></label></div>
            <h2>Kurir</h2><select name="kurir">
                <option>JNE Regular</option>
                <option>J&T Express</option>
                <option>SiCepat</option>
            </select>
        </section>
        <aside class="summary">
            <h3>Pesanan</h3><?php foreach ($items as $i): ?><div class="summary-item"><span><?= $i['qty'] ?>× <?= e($i['nama_produk']) ?></span><b><?= rupiah($i['subtotal']) ?></b></div><?php endforeach; ?>
            <hr>

            <div class="promo-box">
                <?php if ($promo['ok']): ?>
                    <div class="promo-applied">
                        <span>Kode <b><?= e($promo['promo']['kode']) ?></b> dipakai</span>
                        <button type="submit" form="promo-form" name="aksi" value="lepas" class="link-btn">Lepas</button>
                    </div>
                <?php else: ?>
                    <label class="promo-label" for="kode-promo">Kode Promo</label>
                    <div class="promo-row">
                        <input id="kode-promo" form="promo-form" name="kode" placeholder="Contoh: WEEKEND20" autocomplete="off" maxlength="50">
                        <button type="submit" form="promo-form" name="aksi" value="pasang" class="btn outline small-btn">Terapkan</button>
                    </div>
                <?php endif; ?>
            </div>

            <div><span>Subtotal</span><b><?= rupiah($subtotal) ?></b></div>
            <?php if ($promo['ok']): ?>
                <div class="discount"><span>Diskon (<?= e($promo['promo']['kode']) ?>)</span><b>− <?= rupiah($diskon) ?></b></div>
            <?php endif; ?>
            <div><span>Ongkir</span><b><?= rupiah($ongkir) ?></b></div>
            <div class="total"><span>Total</span><b><?= rupiah($total) ?></b></div><button class="btn primary full">Buat Pesanan</button>
        </aside>
    </form>

    <!-- Form kode promo dipisah dari form checkout (HTML tidak boleh form di dalam form).
         Input dan tombol promo di atas terhubung ke form ini lewat atribut form="promo-form". -->
    <form id="promo-form" action="<?= url('checkout/promo.php') ?>" method="post"><?= csrf_field() ?></form>
</main>

<script>
    // Simpan isian form sementara di browser, supaya alamat/catatan tidak hilang
    // saat halaman dimuat ulang setelah kode promo dipasang atau dilepas.
    (function() {
        var f = document.getElementById('checkout-form');
        if (!f) return;
        var key = 'checkoutDraft';

        function save() {
            var d = {};
            Array.prototype.forEach.call(f.elements, function(el) {
                if (!el.name || el.name === '_csrf') return;
                if (el.type === 'radio') {
                    if (el.checked) d[el.name] = el.value;
                } else {
                    d[el.name] = el.value;
                }
            });
            try { sessionStorage.setItem(key, JSON.stringify(d)); } catch (e) {}
        }
        try {
            var d = JSON.parse(sessionStorage.getItem(key) || '{}');
            Object.keys(d).forEach(function(n) {
                var el = f.elements[n];
                if (!el) return;
                if (el.length && el[0] && el[0].type === 'radio') {
                    for (var i = 0; i < el.length; i++) el[i].checked = (el[i].value === d[n]);
                } else {
                    el.value = d[n];
                }
            });
        } catch (e) {}
        f.addEventListener('input', save);
        f.addEventListener('change', save);
        f.addEventListener('submit', function() {
            try { sessionStorage.removeItem(key); } catch (e) {}
        });
    })();
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>