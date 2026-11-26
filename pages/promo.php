<?php require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/promo.php';

$rows = promo_active_rows($pdo);
$map = promo_products_map($pdo, array_map(fn($r) => (int)$r['id'], $rows));

$pageTitle = 'Promo';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php'; ?>
<main class="page promo-page">
    <div class="page-hero small"><span class="eyebrow">PROMO</span>
        <h1>MORE CRUNCH.<br>MORE JOY.</h1>
        <p>Pakai kode promo saat checkout dan nikmati potongan harganya.</p>
    </div>

    <?php if ($rows): ?>
        <div class="promo-grid">
            <?php foreach ($rows as $r):
                $all = $map[(int)$r['id']] ?? [];
                $specific = !empty($all);
                // Kelompokkan per nama produk (tanpa ukuran) supaya chip tidak berulang
                $groups = [];
                foreach ($all as $p) {
                    if ($p['status'] !== 'aktif') continue;
                    $name = trim(preg_replace('/\s+\d+\s*gram$/i', '', $p['nama_produk']));
                    if (!isset($groups[$name])) $groups[$name] = (int)$p['id'];
                }
                $dayOk = promo_day_ok($r);
            ?>
                <article class="promo-card">
                    <div class="promo-card-top">
                        <div class="promo-card-value"><?= e(promo_value_label($r)) ?> <small>OFF</small></div>
                        <span class="promo-status <?= $dayOk ? 'on' : 'wait' ?>"><?= $dayOk ? 'Aktif hari ini' : 'Berlaku akhir pekan' ?></span>
                    </div>
                    <div class="promo-card-body">
                        <h2><?= e($r['nama_promo']) ?></h2>
                        <?php if (!empty($r['deskripsi'])): ?><p><?= e($r['deskripsi']) ?></p><?php endif; ?>

                        <ul class="promo-meta">
                            <li><span>Periode</span><b><?= e(promo_date($r['mulai'])) ?> – <?= e(promo_date($r['selesai'])) ?></b></li>
                            <li><span>Berlaku</span><b><?= e(promo_day_label($r)) ?></b></li>
                            <li><span>Min. belanja</span><b><?= (float)$r['min_belanja'] > 0 ? e(rupiah((float)$r['min_belanja'])) : 'Tanpa minimum' ?></b></li>
                            <li><span>Produk</span><b><?= $specific ? 'Produk pilihan' : 'Semua produk' ?></b></li>
                        </ul>

                        <?php if ($groups): ?>
                            <div class="promo-chips">
                                <?php $n = 0;
                                foreach ($groups as $name => $pid): if ($n++ >= 4) break; ?>
                                    <a href="<?= url('produk/detail.php?id=' . $pid) ?>"><?= e($name) ?></a>
                                <?php endforeach; ?>
                                <?php if (count($groups) > 4): ?><span>+<?= count($groups) - 4 ?> lainnya</span><?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="promo-code-row">
                            <code><?= e($r['kode']) ?></code>
                            <button type="button" class="btn outline small-btn" data-copy="<?= e($r['kode']) ?>">Salin Kode</button>
                        </div>
                        <a class="btn primary full" href="<?= url('produk/index.php') ?>">Belanja Sekarang</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <section class="promo-how">
            <h2>CARA PAKAI KODE PROMO</h2>
            <div class="promo-steps">
                <div><b>1</b><span>Pilih produk dan masukkan ke keranjang.</span></div>
                <div><b>2</b><span>Buka checkout, isi kode promo, lalu klik Terapkan.</span></div>
                <div><b>3</b><span>Potongan harga langsung terlihat di total belanjamu.</span></div>
            </div>
        </section>
    <?php else: ?>
        <div class="empty">
            <p>Belum ada promo aktif. Pantau terus halaman ini ya!</p>
            <a href="<?= url('produk/index.php') ?>">Lihat Produk</a>
        </div>
    <?php endif; ?>
</main>

<script>
    // Tombol "Salin Kode"
    document.querySelectorAll('[data-copy]').forEach(function(b) {
        b.addEventListener('click', function() {
            var code = b.getAttribute('data-copy'),
                old = b.textContent;
            var done = function() {
                b.textContent = 'Tersalin ✓';
                setTimeout(function() { b.textContent = old; }, 1800);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(code).then(done);
            } else {
                var t = document.createElement('textarea');
                t.value = code;
                document.body.appendChild(t);
                t.select();
                try { document.execCommand('copy'); } catch (e) {}
                document.body.removeChild(t);
                done();
            }
        });
    });
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>