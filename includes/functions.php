<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect(string $url): never
{
    header("Location: {$url}");
    exit;
}
function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}
function rupiah(float|int $value): string
{
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
    return trim((string)$text, '-');
}
function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}
function verify_csrf(): void
{
    if (!hash_equals($_SESSION['_csrf'] ?? '', $_POST['_csrf'] ?? '')) {
        http_response_code(419);
        exit('Token keamanan tidak valid. Silakan ulangi.');
    }
}
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}
function is_logged_in(): bool
{
    return current_user() !== null;
}
function role(): ?string
{
    return current_user()['peran'] ?? null;
}
function is_admin(): bool
{
    return role() === 'superadmin';
}
function require_login(): void
{
    if (!is_logged_in()) redirect(url('login.php'));
}
function require_admin(): void
{
    if (!is_admin()) {
        flash('error', 'Akses hanya untuk administrator.');
        redirect(url('index.php'));
    }
}
function product_image(string $path): string
{
    $path = trim($path);
    if ($path === '') return url('image/produk/placeholder.svg');
    if (str_starts_with($path, 'http')) return $path;
    if (str_starts_with($path, '/')) return $path;
    return url($path);
}
function cart(): array
{
    return $_SESSION['cart'] ?? [];
}
function cart_count(): int
{
    return array_sum(array_map('intval', cart()));
}
function cart_total(PDO $pdo): float
{
    $ids = array_keys(cart());
    if (!$ids) return 0;
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = $pdo->prepare("SELECT id, harga_jual FROM produk WHERE id IN ($in)");
    $st->execute($ids);
    $prices = [];
    foreach ($st as $row) $prices[(int)$row['id']] = (float)$row['harga_jual'];
    $total = 0;
    foreach (cart() as $id => $qty) $total += ($prices[(int)$id] ?? 0) * (int)$qty;
    return $total;
}
function cart_items(PDO $pdo): array
{
    $ids = array_keys(cart());
    if (!$ids) return [];
    $in = implode(',', array_fill(0, count($ids), '?'));
    $st = $pdo->prepare("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON k.id=p.kategori_id WHERE p.id IN ($in) AND p.status='aktif'");
    $st->execute($ids);
    $rows = $st->fetchAll();
    $items = [];
    foreach ($rows as $row) {
        $id = (int)$row['id'];
        $row['qty'] = (int)(cart()[$id] ?? 0);
        $row['subtotal'] = $row['qty'] * (float)$row['harga_jual'];
        $items[] = $row;
    }
    return $items;
}
function order_number(PDO $pdo): string
{
    do {
        $no = 'ORD-' . date('Ymd') . '-' . random_int(100, 999);
        $st = $pdo->prepare("SELECT COUNT(*) FROM pesanan WHERE no_pesanan=?");
        $st->execute([$no]);
    } while ((int)$st->fetchColumn() > 0);
    return $no;
}
function notify(PDO $pdo, int $userId, string $title, string $message, ?string $link = null): void
{
    try {
        $st = $pdo->prepare("INSERT INTO notifikasi (pengguna_id, judul, pesan, tautan) VALUES (?,?,?,?)");
        $st->execute([$userId, $title, $message, $link]);
    } catch (Throwable $e) {
        // Extension table may not yet exist; core transaction remains usable.
    }
}
function unread_notification_count(PDO $pdo): int
{
    if (!is_logged_in()) {
        return 0;
    }
    try {
        $st = $pdo->prepare("SELECT COUNT(*) FROM notifikasi WHERE pengguna_id = ? AND dibaca = 0");
        $st->execute([current_user()['id']]);
        return (int)$st->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}
function badge_class(string $status): string
{
    return match ($status) {
        'selesai', 'lunas', 'aktif', 'dikirim' => 'success',
        'diproses' => 'info',
        'menunggu_pembayaran', 'belum_lunas', 'menunggu' => 'warning',
        'dibatalkan', 'nonaktif' => 'danger',
        default => 'muted',
    };
}
function process_order_payment_lunas(PDO $pdo, array $order): void
{
    $id = (int)$order['id'];
    $no = (string)$order['no_pesanan'];

    // 1) Inventory: potong stok + mutasi (anti-dobel)
    $details = $pdo->prepare("SELECT d.*, p.stok, p.nama_produk FROM detail_pesanan d JOIN produk p ON p.id = d.produk_id WHERE d.pesanan_id = ?");
    $details->execute([$id]);
    foreach ($details as $d) {
        $hasMutation = $pdo->prepare("SELECT COUNT(*) FROM mutasi_stok WHERE nomor_referensi = ? AND produk_id = ? AND jenis_mutasi = 'keluar_penjualan'");
        $hasMutation->execute([$no, $d['produk_id']]);
        if ((int)$hasMutation->fetchColumn() > 0) {
            continue;
        }

        $before = (int)$d['stok'];
        $after = $before - (int)$d['kuantitas'];
        if ($after < 0) {
            throw new RuntimeException('Stok ' . $d['nama_produk'] . ' tidak mencukupi untuk memproses pembayaran.');
        }

        $pdo->prepare("UPDATE produk SET stok = ? WHERE id = ?")->execute([$after, $d['produk_id']]);
        $pdo->prepare("INSERT INTO mutasi_stok (produk_id, jenis_mutasi, jumlah, stok_sebelum, stok_sesudah, nomor_referensi, keterangan, pengguna_id) VALUES (?,?,?,?,?,?,?,?)")
            ->execute([
                $d['produk_id'],
                'keluar_penjualan',
                -(int)$d['kuantitas'],
                $before,
                $after,
                $no,
                'Stok dikurangi setelah pembayaran terverifikasi',
                current_user()['id'] ?? null,
            ]);
    }

    // 2) Finance: jurnal pendapatan + HPP (anti-dobel)
    $j = $pdo->prepare("SELECT COUNT(*) FROM jurnal_keuangan WHERE referensi_transaksi = ?");
    $j->execute([$no]);
    if ((int)$j->fetchColumn() === 0) {
        $details = $pdo->prepare("SELECT * FROM detail_pesanan WHERE pesanan_id = ?");
        $details->execute([$id]);
        $hpp = 0.0;
        foreach ($details as $d) {
            $hpp += (float)$d['hpp_satuan'] * (int)$d['kuantitas'];
        }

        $prefix = 'JRN-' . date('Ymd') . '-' . $id;
        $ins = $pdo->prepare("INSERT INTO jurnal_keuangan (no_jurnal, tanggal, kode_akun, debit, kredit, keterangan, referensi_transaksi, pengguna_id) VALUES (?,?,?,?,?,?,?,?)");
        $ins->execute([$prefix, date('Y-m-d'), '102', (float)$order['total_belanja'] - (float)($order['diskon'] ?? 0), 0, 'Penerimaan pembayaran ' . $no, $no, current_user()['id'] ?? null]);
        $ins->execute([$prefix, date('Y-m-d'), '401', 0, (float)$order['total_belanja'] - (float)($order['diskon'] ?? 0), 'Pendapatan penjualan ' . $no, $no, current_user()['id'] ?? null]);
        if ($hpp > 0) {
            $ins->execute([$prefix . '-HPP', date('Y-m-d'), '501', $hpp, 0, 'Pengakuan HPP ' . $no, $no, current_user()['id'] ?? null]);
            $ins->execute([$prefix . '-HPP', date('Y-m-d'), '104', 0, $hpp, 'Pengurangan persediaan ' . $no, $no, current_user()['id'] ?? null]);
        }
    }

    // 3) Status operasional
    $pdo->prepare("UPDATE pesanan SET status_pesanan = 'diproses' WHERE id = ? AND status_pesanan = 'menunggu_pembayaran'")
        ->execute([$id]);

    // 4) Notifikasi customer
    notify(
        $pdo,
        (int)$order['pengguna_id'],
        'Pembayaran terverifikasi',
        'Pembayaran untuk ' . $no . ' telah diverifikasi dan pesanan masuk proses.',
        url('user/tracking.php?no=' . urlencode($no))
    );
}

function blog_categories(): array
{
    return ['Panduan Pemula', 'Tips & Resep', 'Cerita Condet', 'Kabar Kami', 'UMKM & Industri'];
}

function blog_reading_minutes(string $html): int
{
    $words = preg_match_all('/\p{L}+/u', strip_tags($html));
    return max(1, (int)ceil($words / 200));
}

function blog_date(?string $datetime): string
{
    if (!$datetime) return '';
    $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($datetime);
    return date('j', $t) . ' ' . $months[(int)date('n', $t)] . ' ' . date('Y', $t);
}
