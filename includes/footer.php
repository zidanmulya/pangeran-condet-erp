<footer class="site-footer">
  <div>
    <h4>Shop</h4>
    <a href="<?= url('produk/index.php') ?>">All Products</a>
    <a href="<?= url('pages/promo.php') ?>">Promo</a>
    <a href="<?= url('produk/index.php?kategori=1') ?>">Rengginang</a>
    <a href="<?= url('produk/index.php?kategori=2') ?>">Emping Singkong</a>
    <a href="<?= url('cart/index.php') ?>">Keranjang</a>
  </div>
  <div>
    <h4>About Us</h4>
    <a href="<?= url('pages/tentang.php') ?>">Cerita Kami</a>
    <a href="<?= url('blog/index.php') ?>">Blog</a>
    <a href="<?= url('pages/faq.php') ?>">FAQ</a>
    <a href="<?= url('pages/kontak.php') ?>">Kontak</a>
  </div>
  <div>
    <h4>Help</h4>
    <a href="<?= url('pages/faq.php') ?>">Cara Belanja</a>
    <a href="<?= url('user/tracking.php') ?>">Lacak Pesanan</a>
    <a href="<?= url('pages/terms.php') ?>">Syarat & Ketentuan</a>
    <a href="<?= url('pages/privasi.php') ?>">Kebijakan Privasi</a>
  </div>
  <div>
    <h4>Contact</h4>
    <p>Condet, Jakarta Timur</p>
    <p>hello@pangerancondet.id</p>
    <p>+62 812-3456-7890</p>
  </div>
  <div class="footer-bottom"><span>© <?= date('Y') ?> Pangeran Condet</span><span>Crunch local. Share the joy.</span></div>
</footer>
<script src="<?= url('assets/js/main.js') ?>"></script>
</body>

</html>