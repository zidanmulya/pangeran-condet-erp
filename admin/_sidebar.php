<?php
// Deteksi menu aktif dari URL saat ini
$uri = $_SERVER['REQUEST_URI'] ?? '';
$path = parse_url($uri, PHP_URL_PATH) ?: '';

function sidebar_active(string $keyword): string {
    global $path;
    return (strpos($path, $keyword) !== false) ? 'active' : '';
}
?>
<aside class="admin-sidebar">
    <div class="admin-brand">
        <img src="<?= url('image/banner/logo.png') ?>" alt="Pangeran Condet" style="width:38px;height:38px;object-fit:contain;border-radius:9px;background:#fff;padding:2px;">
        <div>
            <b>PANGERAN CONDET</b>
            <small>ERP CONTROL</small>
        </div>
    </div>
    <nav>
        <a href="<?= url('admin/dashboard.php') ?>" class="<?= sidebar_active('/admin/dashboard') ?>">⌂ Dashboard</a>

        <h5>PENJUALAN</h5>
        <a href="<?= url('admin/pesanan/index.php') ?>" class="<?= sidebar_active('/admin/pesanan') ?>">▣ Pesanan Masuk</a>
        <a href="<?= url('admin/pembayaran/index.php') ?>" class="<?= sidebar_active('/admin/pembayaran') ?>">▤ Pembayaran</a>
        <a href="<?= url('admin/pengiriman/index.php') ?>" class="<?= sidebar_active('/admin/pengiriman') ?>">⇢ Pengiriman</a>
        <a href="<?= url('admin/retur/index.php') ?>" class="<?= sidebar_active('/admin/retur') ?>">↩ Retur & Penukaran</a>

        <h5>PRODUK & INVENTORY</h5>
        <a href="<?= url('admin/produk/index.php') ?>" class="<?= sidebar_active('/admin/produk') ?>">◈ Master Produk</a>
        <a href="<?= url('admin/kategori/index.php') ?>" class="<?= sidebar_active('/admin/kategori') ?>">◇ Kategori</a>
        <a href="<?= url('admin/bom/index.php') ?>" class="<?= sidebar_active('/admin/bom') ?>">▦ Bill of Materials</a>
        <a href="<?= url('admin/bahan/index.php') ?>" class="<?= sidebar_active('/admin/bahan') ?>">▨ Bahan Baku</a>
        <a href="<?= url('admin/produksi/index.php') ?>" class="<?= sidebar_active('/admin/produksi') ?>">▩ Produksi</a>
        <a href="<?= url('admin/inventory/index.php') ?>" class="<?= sidebar_active('/admin/inventory') ?>">▤ Inventory</a>

        <h5>KONTEN</h5>
        <a href="<?= url('admin/artikel/index.php') ?>" class="<?= sidebar_active('/admin/artikel') ?>">✎ Artikel Blog</a>

        <h5>PEOPLE</h5>
        <a href="<?= url('admin/sdm/index.php') ?>" class="<?= sidebar_active('/admin/sdm') ?>">♙ SDM & Kurir</a>
        <a href="<?= url('admin/pengguna/index.php') ?>" class="<?= sidebar_active('/admin/pengguna') ?>">◎ Pengguna</a>
        <a href="<?= url('admin/crm/index.php') ?>" class="<?= sidebar_active('/admin/crm') ?>">◉ CRM Pelanggan</a>

        <h5>FINANCE & REPORT</h5>
        <a href="<?= url('admin/keuangan/index.php') ?>" class="<?= sidebar_active('/admin/keuangan') ?>">◫ Keuangan</a>
        <a href="<?= url('admin/laporan/index.php') ?>" class="<?= sidebar_active('/admin/laporan') ?>">▥ Laporan</a>
        <a href="<?= url('admin/promo/index.php') ?>" class="<?= sidebar_active('/admin/promo') ?>">% Promo & Diskon</a>

        <h5>SYSTEM</h5>
        <a href="<?= url('admin/settings/index.php') ?>" class="<?= sidebar_active('/admin/settings') ?>">⚙ Pengaturan</a>
        <a href="<?= url('index.php') ?>">↗ Lihat Toko</a>
        <a href="<?= url('logout.php') ?>">⇥ Logout</a>
    </nav>
</aside>