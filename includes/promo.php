<?php
// Helper promo / kode diskon - Pangeran Condet ERP
//
// Aturan promo:
//  - status harus 'aktif' dan hari ini ada di antara mulai dan selesai
//  - hari_berlaku 'weekend' = hanya Sabtu dan Minggu (zona waktu Asia/Jakarta)
//  - promo yang punya baris di promo_produk hanya berlaku untuk produk itu,
//    promo tanpa baris berlaku untuk semua produk
//  - min_belanja dihitung dari subtotal produk yang ikut promo
//  - diskon persen = persen dari subtotal produk yang ikut promo,
//    diskon nominal = potongan tetap (tidak melebihi subtotal produk yang ikut)

function promo_date(?string $date): string
{
    if (!$date) return '';
    $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($date);
    return date('j', $t) . ' ' . $months[(int)date('n', $t)] . ' ' . date('Y', $t);
}

/** Label nilai promo: "20%" atau "Rp 5.000". */
function promo_value_label(array $p): string
{
    if ($p['tipe'] === 'persen') {
        return rtrim(rtrim(number_format((float)$p['nilai'], 2, ',', '.'), '0'), ',') . '%';
    }
    return rupiah((float)$p['nilai']);
}

/** Apakah hari ini Sabtu/Minggu? (isoDay 6 = Sabtu, 7 = Minggu) */
function promo_weekend_now(?int $isoDay = null): bool
{
    return ($isoDay ?? (int)date('N')) >= 6;
}

function promo_day_label(array $p): string
{
    return ($p['hari_berlaku'] ?? 'semua') === 'weekend' ? 'Sabtu & Minggu' : 'Setiap hari';
}

function promo_day_ok(array $p, ?int $isoDay = null): bool
{
    return ($p['hari_berlaku'] ?? 'semua') !== 'weekend' || promo_weekend_now($isoDay);
}

/** Promo aktif yang periodenya mencakup hari ini (belum cek hari Sabtu/Minggu). */
function promo_active_rows(PDO $pdo): array
{
    $today = date('Y-m-d');
    $st = $pdo->prepare("SELECT * FROM promo WHERE status = 'aktif' AND mulai <= ? AND selesai >= ? ORDER BY id DESC");
    $st->execute([$today, $today]);
    return $st->fetchAll();
}

/** Promo weekend aktif untuk slide carousel di beranda (atau null). */
function promo_slide(PDO $pdo): ?array
{
    $today = date('Y-m-d');
    $st = $pdo->prepare("SELECT * FROM promo WHERE status = 'aktif' AND hari_berlaku = 'weekend' AND mulai <= ? AND selesai >= ? ORDER BY id DESC LIMIT 1");
    $st->execute([$today, $today]);
    return $st->fetch() ?: null;
}

/** Produk yang ikut tiap promo: [promo_id => [baris produk, ...]]. */
function promo_products_map(PDO $pdo, array $promoIds): array
{
    if (!$promoIds) return [];
    $in = implode(',', array_fill(0, count($promoIds), '?'));
    $st = $pdo->prepare("SELECT pp.promo_id, p.id, p.nama_produk, p.kode_produk, p.status
        FROM promo_produk pp JOIN produk p ON p.id = pp.produk_id
        WHERE pp.promo_id IN ($in) ORDER BY p.kode_produk");
    $st->execute(array_values($promoIds));
    $map = [];
    foreach ($st as $r) {
        $map[(int)$r['promo_id']][] = $r;
    }
    return $map;
}

function promo_find(PDO $pdo, string $kode): ?array
{
    $st = $pdo->prepare("SELECT * FROM promo WHERE kode = ? LIMIT 1");
    $st->execute([strtoupper(trim($kode))]);
    return $st->fetch() ?: null;
}

/**
 * Validasi kode promo terhadap isi keranjang dan hitung diskonnya.
 * $items = hasil cart_items() (butuh kolom id dan subtotal).
 * Hasil: ['ok', 'message', 'promo', 'diskon', 'eligible']
 */
function promo_apply(PDO $pdo, string $kode, array $items): array
{
    $fail = function (string $msg, ?array $promo = null): array {
        return ['ok' => false, 'message' => $msg, 'promo' => $promo, 'diskon' => 0.0, 'eligible' => 0.0];
    };

    $kode = strtoupper(trim($kode));
    if ($kode === '') {
        return $fail('Masukkan kode promo terlebih dahulu.');
    }
    $promo = promo_find($pdo, $kode);
    if (!$promo) {
        return $fail('Kode promo tidak ditemukan.');
    }

    $today = date('Y-m-d');
    if ($promo['status'] !== 'aktif') {
        return $fail('Promo ini sedang tidak aktif.', $promo);
    }
    if ($today < $promo['mulai']) {
        return $fail('Promo ini baru mulai ' . promo_date($promo['mulai']) . '.', $promo);
    }
    if ($today > $promo['selesai']) {
        return $fail('Promo ini sudah berakhir.', $promo);
    }
    if (!promo_day_ok($promo)) {
        return $fail('Promo ini hanya berlaku hari Sabtu dan Minggu.', $promo);
    }

    $st = $pdo->prepare("SELECT produk_id FROM promo_produk WHERE promo_id = ?");
    $st->execute([(int)$promo['id']]);
    $scope = array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));

    $eligible = 0.0;
    foreach ($items as $i) {
        if (!$scope || in_array((int)$i['id'], $scope, true)) {
            $eligible += (float)$i['subtotal'];
        }
    }
    if ($eligible <= 0) {
        return $fail('Promo ini hanya untuk produk tertentu, dan belum ada produknya di keranjangmu.', $promo);
    }

    $min = (float)$promo['min_belanja'];
    if ($eligible < $min) {
        return $fail('Belanja minimal ' . rupiah($min) . ($scope ? ' dari produk yang ikut promo' : '') . ' untuk memakai promo ini.', $promo);
    }

    $diskon = $promo['tipe'] === 'persen'
        ? round($eligible * (float)$promo['nilai'] / 100)
        : min((float)$promo['nilai'], $eligible);
    $diskon = (float)max(0.0, min($diskon, $eligible));

    return ['ok' => true, 'message' => 'Kode ' . $promo['kode'] . ' dipasang.', 'promo' => $promo, 'diskon' => $diskon, 'eligible' => $eligible];
}

/** Hitung ulang promo yang tersimpan di session terhadap keranjang saat ini. */
function promo_session_apply(PDO $pdo, array $items): array
{
    $kode = (string)($_SESSION['promo_kode'] ?? '');
    if ($kode === '') {
        return ['ok' => false, 'message' => '', 'promo' => null, 'diskon' => 0.0, 'eligible' => 0.0, 'kode' => ''];
    }
    $r = promo_apply($pdo, $kode, $items);
    $r['kode'] = $kode;
    return $r;
}