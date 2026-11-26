-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2026 at 03:35 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pangerancondet_erp`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun_rekening`
--

CREATE TABLE `akun_rekening` (
  `kode_akun` varchar(20) NOT NULL COMMENT 'Kode unik akun (misal: 101, 401, 501)',
  `nama_akun` varchar(100) NOT NULL COMMENT 'Nama akun akuntansi',
  `kelompok_akun` enum('Aset','Kewajiban','Ekuitas','Pendapatan','Beban_Pokok','Beban_Operasional') NOT NULL COMMENT 'Klasifikasi laporan keuangan',
  `posisi_normal` enum('Debit','Kredit') NOT NULL COMMENT 'Saldo normal akun',
  `saldo_awal` decimal(14,2) NOT NULL DEFAULT 0.00 COMMENT 'Saldo awal periode',
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Bagan Akun Keuangan (Chart of Accounts)';

--
-- Dumping data for table `akun_rekening`
--

INSERT INTO `akun_rekening` (`kode_akun`, `nama_akun`, `kelompok_akun`, `posisi_normal`, `saldo_awal`, `dibuat_pada`) VALUES
('101', 'Kas di Tangan / Kas Toko', 'Aset', 'Debit', 3000000.00, '2026-09-23 22:19:27'),
('102', 'Kas di Bank (Rekening Utama)', 'Aset', 'Debit', 8000000.00, '2026-09-23 22:19:27'),
('103', 'Piutang Usaha (COD / Marketplace)', 'Aset', 'Debit', 0.00, '2026-09-23 22:19:27'),
('104', 'Persediaan Barang Dagang (Snack)', 'Aset', 'Debit', 4363000.00, '2026-09-23 22:19:27'),
('201', 'Utang Usaha (Pemasok Bahan Baku)', 'Kewajiban', 'Kredit', 0.00, '2026-09-23 22:19:27'),
('301', 'Modal Pemilik', 'Ekuitas', 'Kredit', 15363000.00, '2026-09-23 22:19:27'),
('401', 'Pendapatan Penjualan Snack', 'Pendapatan', 'Kredit', 0.00, '2026-09-23 22:19:27'),
('501', 'Beban Pokok Penjualan (HPP)', 'Beban_Pokok', 'Debit', 0.00, '2026-09-23 22:19:27'),
('601', 'Beban Operasional & Pengiriman', 'Beban_Operasional', 'Debit', 0.00, '2026-09-23 22:19:27'),
('602', 'Beban Listrik, Internet & Utilitas', 'Beban_Operasional', 'Debit', 0.00, '2026-09-23 22:19:27'),
('603', 'Beban Promosi & Iklan Digital', 'Beban_Operasional', 'Debit', 0.00, '2026-09-23 22:19:27');

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `judul` varchar(180) NOT NULL COMMENT 'Judul artikel',
  `slug` varchar(200) NOT NULL COMMENT 'Slug untuk URL detail artikel',
  `kategori_artikel` varchar(40) NOT NULL COMMENT 'Panduan Pemula / Tips & Resep / Cerita Condet / Kabar Kami / UMKM & Industri',
  `ringkasan` varchar(300) NOT NULL COMMENT 'Teks singkat untuk kartu artikel',
  `isi` mediumtext NOT NULL COMMENT 'Isi artikel dalam format HTML sederhana (h2, p, ul, li, strong)',
  `gambar_cover` varchar(255) DEFAULT NULL COMMENT 'Path foto cover, misal image/blog/nama-file.jpg',
  `produk_id` int(11) DEFAULT NULL COMMENT 'Produk terkait (boleh kosong untuk artikel umum)',
  `penulis_id` int(11) DEFAULT NULL COMMENT 'Admin penulis, relasi ke pengguna',
  `status` enum('draft','terbit') NOT NULL DEFAULT 'draft' COMMENT 'Hanya status terbit yang tampil di website',
  `tanggal_terbit` datetime DEFAULT NULL COMMENT 'Waktu artikel diterbitkan',
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `diperbarui_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Artikel blog / berita (Crunch Journal)';

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id`, `judul`, `slug`, `kategori_artikel`, `ringkasan`, `isi`, `gambar_cover`, `produk_id`, `penulis_id`, `status`, `tanggal_terbit`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'Pertama Kali Coba? Panduan Memilih Rasa & Ukuran Pangeran Condet', 'panduan-memilih-rasa-dan-ukuran-pertama-kali', 'Panduan Pemula', 'Bingung mulai dari mana? Jawab dua pertanyaan sederhana, lalu temukan rasa dan ukuran camilan yang paling pas buat kamu.', '<p>Baru pertama kali kenal Pangeran Condet dan bingung mau mulai dari mana? Pilihan kami memang cukup banyak, tapi gampang disaring. Cukup jawab tiga hal: mau jenis camilan yang mana, suka rasa apa, dan mau dinikmati sendiri atau dibagi.</p>\r\n\r\n<h2>Langkah 1: Pilih Jenis Camilan</h2>\r\n<ul>\r\n<li><strong>Rengginang</strong> - camilan berbasis beras ketan yang gurih dan renyah. Pilihan rasanya paling lengkap: original, udang, cumi, bawang, dan ikan mix.</li>\r\n<li><strong>Emping Singkong</strong> - tipis dan ringan, tersedia dalam rasa original dan pedas.</li>\r\n<li><strong>Rempeyek</strong> - digoreng tipis hingga renyah, tersedia dalam rasa kacang dan udang rebon.</li>\r\n</ul>\r\n\r\n<h2>Langkah 2: Pilih Rasa</h2>\r\n<p>Kalau belum tahu selera, mulai dari tebakan paling aman berikut:</p>\r\n<ul>\r\n<li><strong>Suka rasa klasik?</strong> Coba Rengginang Original atau Rengginang Bawang.</li>\r\n<li><strong>Suka aroma laut?</strong> Coba Rengginang Udang, Rengginang Cumi, atau Rempeyek Udang Rebon.</li>\r\n<li><strong>Suka pedas?</strong> Coba Emping Singkong Pedas atau Rengginang Ikan Mix Pedas.</li>\r\n<li><strong>Suka gurihnya kacang?</strong> Coba Rempeyek Kacang.</li>\r\n</ul>\r\n\r\n<h2>Langkah 3: Pilih Ukuran</h2>\r\n<ul>\r\n<li><strong>Ukuran S (100 gram)</strong> - pas untuk dicoba atau dibawa sebagai bekal.</li>\r\n<li><strong>Ukuran M (360 gram)</strong> - ukuran tengah, tersedia di beberapa varian rengginang.</li>\r\n<li><strong>Ukuran L (500 gram)</strong> - pas untuk dibagi bersama keluarga atau teman.</li>\r\n</ul>\r\n<p>Tips untuk pembeli baru: kalau masih penasaran dengan beberapa rasa, ambil beberapa kemasan kecil daripada satu kemasan besar. Dengan begitu kamu bisa membandingkan dan menemukan favoritmu dulu. Perlu diingat, tidak semua rasa tersedia di semua ukuran, jadi cek halaman produk untuk pilihan yang ada.</p>\r\n\r\n<h2>Langkah 4: Pesan</h2>\r\n<p>Pilih produk di katalog, masukkan ke keranjang, lalu lanjut ke checkout. Pilihan pembayaran dan pengiriman akan muncul saat checkout. Kalau masih ada yang bingung soal cara belanja, jawabannya ada di halaman FAQ.</p>', 'image/blog/panduan-pemula.jpg', 11, 1, 'terbit', '2026-11-18 09:00:00', '2026-11-19 23:13:10', '2026-11-19 23:13:10'),
(2, 'Kenapa Camilan Tradisional Masih Dicari di Era Snack Modern?', 'camilan-tradisional-masih-dicari-di-era-snack-modern', 'UMKM & Industri', 'Rak minimarket penuh snack kemasan baru, tapi rengginang, emping, dan rempeyek tetap punya tempat. Ini lima alasannya.', '<p>Rak minimarket sekarang penuh dengan snack kemasan dari berbagai merek dan rasa baru. Meski begitu, rengginang, emping, dan rempeyek tidak pernah benar-benar hilang dari meja kita. Kenapa camilan tradisional tetap dicari?</p>\r\n\r\n<h2>1. Rasanya Terasa Akrab</h2>\r\n<p>Bagi banyak orang, camilan tradisional adalah bagian dari kenangan: toples di ruang tamu saat hari raya, oleh-oleh dari kampung, atau teman ngeteh sore bersama keluarga. Rasa yang akrab itu sulit digantikan oleh rasa baru.</p>\r\n\r\n<h2>2. Tekstur yang Khas</h2>\r\n<p>Garingnya rengginang, tipisnya emping, dan renyahnya rempeyek punya karakter sendiri. Teksturnya berbeda dari keripik atau snack ekstrusi, dan banyak orang justru mencarinya karena itu.</p>\r\n\r\n<h2>3. Bahan dan Resep Lokal</h2>\r\n<p>Camilan seperti ini dibuat dari bahan yang sudah lama dikenal di dapur Indonesia, misalnya beras ketan, singkong, dan tepung beras. Resepnya diwariskan dan dijaga, sehingga rasanya terasa jujur dan tidak berlebihan.</p>\r\n\r\n<h2>4. Cocok untuk Dibagi</h2>\r\n<p>Camilan tradisional biasanya dinikmati ramai-ramai. Satu kemasan bisa menemani nonton, ngobrol, atau kumpul keluarga. Karena itu pilihan ukuran kecil untuk dicoba dan ukuran besar untuk dibagi jadi hal yang berguna.</p>\r\n\r\n<h2>5. UMKM Memberi Wajah Baru</h2>\r\n<p>Pelaku UMKM kini membawa camilan tradisional ke tampilan yang lebih rapi: kemasan yang menarik, pilihan ukuran yang jelas, dan toko online yang mudah diakses. Rasanya tetap dijaga, hanya cara menyajikannya yang menyesuaikan zaman. Pangeran Condet, dari Condet, Jakarta Timur, mencoba melangkah di jalur yang sama.</p>\r\n\r\n<p>Pada akhirnya, camilan tradisional bertahan bukan karena menolak perubahan, tetapi karena rasanya selalu punya tempat. Tugas kita adalah memastikan camilan itu tetap mudah ditemukan oleh generasi yang baru.</p>', 'image/blog/camilan-tradisional.jpg', NULL, 1, 'terbit', '2026-11-17 09:00:00', '2026-11-19 23:13:10', '2026-11-19 23:13:10');

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL COMMENT 'Kode bahan, misal RM001 (bahan) / PK001 (kemasan)',
  `nama` varchar(120) NOT NULL,
  `jenis` enum('bahan','kemasan') NOT NULL DEFAULT 'bahan',
  `satuan_beli` varchar(20) NOT NULL COMMENT 'Satuan saat membeli: kg, liter, pcs',
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga per satuan beli',
  `isi_per_satuan` decimal(12,2) NOT NULL DEFAULT 1.00 COMMENT 'Jumlah unit dasar dalam 1 satuan beli (1 kg = 1000 gram)',
  `unit_dasar` varchar(20) NOT NULL COMMENT 'Unit pemakaian di BOM: gram, ml, pcs',
  `stok` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Stok dalam satuan beli',
  `stok_minimum` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Batas peringatan restock (satuan beli)',
  `keterangan` varchar(200) DEFAULT NULL,
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `diperbarui_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Master bahan baku dan kemasan';

--
-- Dumping data for table `bahan_baku`
--

INSERT INTO `bahan_baku` (`id`, `kode`, `nama`, `jenis`, `satuan_beli`, `harga_beli`, `isi_per_satuan`, `unit_dasar`, `stok`, `stok_minimum`, `keterangan`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'RM001', 'Beras Ketan', 'bahan', 'kg', 22000.00, 1000.00, 'gram', 25.00, 5.00, 'Bahan utama rengginang', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(2, 'RM002', 'Udang (kupas/segar)', 'bahan', 'kg', 85000.00, 1000.00, 'gram', 5.00, 1.00, 'Rasa udang', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(3, 'RM003', 'Cumi', 'bahan', 'kg', 75000.00, 1000.00, 'gram', 5.00, 1.00, 'Rasa cumi', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(4, 'RM004', 'Ikan Mix (tongkol/tenggiri)', 'bahan', 'kg', 45000.00, 1000.00, 'gram', 5.00, 1.00, 'Rasa ikan mix', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(5, 'RM005', 'Singkong', 'bahan', 'kg', 8000.00, 1000.00, 'gram', 40.00, 10.00, 'Bahan emping singkong', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(6, 'RM006', 'Tepung Tapioka', 'bahan', 'kg', 12000.00, 1000.00, 'gram', 10.00, 2.00, 'Pengikat/tekstur', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(7, 'RM007', 'Tepung Beras', 'bahan', 'kg', 15000.00, 1000.00, 'gram', 10.00, 2.00, 'Bahan dasar rempeyek', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(8, 'RM008', 'Kacang Tanah', 'bahan', 'kg', 32000.00, 1000.00, 'gram', 8.00, 2.00, 'Rempeyek kacang', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(9, 'RM009', 'Udang Rebon', 'bahan', 'kg', 95000.00, 1000.00, 'gram', 3.00, 0.50, 'Rempeyek rebon', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(10, 'RM011', 'Bawang Putih', 'bahan', 'kg', 40000.00, 1000.00, 'gram', 3.00, 0.50, 'Bumbu', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(11, 'RM012', 'Garam', 'bahan', 'kg', 8000.00, 1000.00, 'gram', 3.00, 0.50, 'Bumbu', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(12, 'RM013', 'Penyedap Rasa', 'bahan', 'kg', 35000.00, 1000.00, 'gram', 2.00, 0.30, 'Bumbu', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(13, 'RM014', 'Cabai Bubuk', 'bahan', 'kg', 55000.00, 1000.00, 'gram', 2.00, 0.30, 'Varian pedas', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(14, 'RM015', 'Minyak Goreng', 'bahan', 'liter', 18000.00, 1000.00, 'ml', 20.00, 5.00, 'Penggorengan', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(15, 'RM016', 'Santan', 'bahan', 'liter', 25000.00, 1000.00, 'ml', 5.00, 1.00, 'Adonan rempeyek', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(16, 'PK001', 'Pouch Small (100g)', 'kemasan', 'pcs', 800.00, 1.00, 'pcs', 400.00, 50.00, 'Kemasan ukuran S', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(17, 'PK002', 'Pouch Medium (360g)', 'kemasan', 'pcs', 1200.00, 1.00, 'pcs', 250.00, 40.00, 'Kemasan ukuran M', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(18, 'PK003', 'Pouch Large (500g)', 'kemasan', 'pcs', 1500.00, 1.00, 'pcs', 200.00, 30.00, 'Kemasan ukuran L', '2026-11-20 10:50:36', '2026-11-20 10:50:36'),
(19, 'PK004', 'Label Pangeran Condet', 'kemasan', 'pcs', 200.00, 1.00, 'pcs', 800.00, 100.00, 'Stiker/label produk', '2026-11-20 10:50:36', '2026-11-20 10:50:36');

-- --------------------------------------------------------

--
-- Table structure for table `bom`
--

CREATE TABLE `bom` (
  `id` int(11) NOT NULL,
  `kode_produk` varchar(20) NOT NULL COMMENT 'Bagian pertama kode SKU, misal RNG001',
  `kode_rasa` varchar(10) NOT NULL COMMENT 'Bagian kedua kode SKU: ORI / PDS',
  `nama_resep` varchar(150) NOT NULL,
  `rasa` varchar(30) NOT NULL DEFAULT 'Original',
  `basis_gram` int(11) NOT NULL DEFAULT 100 COMMENT 'Resep dihitung per berapa gram barang jadi',
  `catatan` varchar(255) DEFAULT NULL,
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `diperbarui_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='BOM header: satu resep per produk + rasa';

--
-- Dumping data for table `bom`
--

INSERT INTO `bom` (`id`, `kode_produk`, `kode_rasa`, `nama_resep`, `rasa`, `basis_gram`, `catatan`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'RNG001', 'ORI', 'Rengginang Original', 'Original', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37'),
(2, 'RNG002', 'ORI', 'Rengginang Udang', 'Original', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37'),
(3, 'RNG003', 'ORI', 'Rengginang Cumi', 'Original', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37'),
(4, 'RNG004', 'ORI', 'Rengginang Bawang', 'Original', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37'),
(5, 'RNG005', 'ORI', 'Rengginang Ikan Mix', 'Original', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37'),
(6, 'EPG001', 'ORI', 'Emping Singkong', 'Original', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37'),
(7, 'EPG001', 'PDS', 'Emping Singkong', 'Pedas', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37'),
(8, 'RMY001', 'ORI', 'Rempeyek Kacang', 'Original', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37'),
(9, 'RMY002', 'ORI', 'Rempeyek Udang Rebon', 'Original', 100, NULL, '2026-11-20 10:50:37', '2026-11-20 10:50:37');

-- --------------------------------------------------------

--
-- Table structure for table `bom_detail`
--

CREATE TABLE `bom_detail` (
  `id` int(11) NOT NULL,
  `bom_id` int(11) NOT NULL,
  `bahan_baku_id` int(11) NOT NULL,
  `kebutuhan` decimal(10,2) NOT NULL COMMENT 'Jumlah unit dasar per basis_gram barang jadi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='BOM detail: bahan yang dipakai per resep';

--
-- Dumping data for table `bom_detail`
--

INSERT INTO `bom_detail` (`id`, `bom_id`, `bahan_baku_id`, `kebutuhan`) VALUES
(1, 6, 14, 18.00),
(2, 6, 12, 1.00),
(3, 6, 11, 3.00),
(4, 6, 5, 92.00),
(5, 7, 14, 18.00),
(6, 7, 13, 3.00),
(7, 7, 12, 1.00),
(8, 7, 11, 2.00),
(9, 7, 5, 90.00),
(10, 8, 14, 20.00),
(11, 8, 11, 2.00),
(12, 8, 10, 3.00),
(13, 8, 15, 12.00),
(14, 8, 8, 25.00),
(15, 8, 6, 10.00),
(16, 8, 7, 55.00),
(17, 9, 14, 20.00),
(18, 9, 11, 2.00),
(19, 9, 10, 3.00),
(20, 9, 15, 12.00),
(21, 9, 9, 20.00),
(22, 9, 6, 10.00),
(23, 9, 7, 55.00),
(24, 1, 14, 15.00),
(25, 1, 12, 1.00),
(26, 1, 11, 2.00),
(27, 1, 10, 3.00),
(28, 1, 1, 95.00),
(29, 2, 14, 15.00),
(30, 2, 12, 1.00),
(31, 2, 11, 2.00),
(32, 2, 10, 3.00),
(33, 2, 2, 8.00),
(34, 2, 1, 90.00),
(35, 3, 14, 15.00),
(36, 3, 12, 1.00),
(37, 3, 11, 2.00),
(38, 3, 10, 3.00),
(39, 3, 3, 8.00),
(40, 3, 1, 90.00),
(41, 4, 14, 15.00),
(42, 4, 12, 1.00),
(43, 4, 11, 2.00),
(44, 4, 10, 6.00),
(45, 4, 1, 93.00),
(46, 5, 14, 15.00),
(47, 5, 12, 1.00),
(48, 5, 11, 2.00),
(49, 5, 10, 3.00),
(50, 5, 4, 8.00),
(51, 5, 1, 90.00);

-- --------------------------------------------------------

--
-- Table structure for table `bundle`
--

CREATE TABLE `bundle` (
  `id` int(11) NOT NULL,
  `nama_bundle` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bundle`
--

INSERT INTO `bundle` (`id`, `nama_bundle`, `deskripsi`, `harga`, `gambar`, `status`, `dibuat_pada`) VALUES
(1, 'Trio Crunch Bundle', 'Tiga pilihan snack Pangeran Condet untuk sharing.', 65000.00, 'image/banner/layout1.png', 'aktif', '2026-09-23 22:21:06');

-- --------------------------------------------------------

--
-- Table structure for table `bundle_detail`
--

CREATE TABLE `bundle_detail` (
  `id` int(11) NOT NULL,
  `bundle_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `kuantitas` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bundle_detail`
--

INSERT INTO `bundle_detail` (`id`, `bundle_id`, `produk_id`, `kuantitas`) VALUES
(1, 1, 1, 1),
(2, 1, 3, 1),
(3, 1, 9, 1);

-- --------------------------------------------------------

--
-- Table structure for table `crm_interaksi`
--

CREATE TABLE `crm_interaksi` (
  `id` int(11) NOT NULL,
  `pengguna_id` int(11) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `catatan` text NOT NULL,
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL COMMENT 'Relasi ke tabel pesanan',
  `produk_id` int(11) NOT NULL COMMENT 'Relasi ke tabel produk',
  `ukuran_dipilih` varchar(20) NOT NULL DEFAULT 'M (360 gram)' COMMENT 'Ukuran kemasan yang dipilih pembeli',
  `kuantitas` int(11) NOT NULL DEFAULT 1 COMMENT 'Jumlah pouch/kemasan yang dibeli',
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga jual satuan saat transaksi',
  `hpp_satuan` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga Pokok Pembelian satuan saat transaksi (untuk Laba/Rugi)',
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'kuantitas * harga_satuan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Detail Item Produk per Pesanan';

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `produk_id`, `ukuran_dipilih`, `kuantitas`, `harga_satuan`, `hpp_satuan`, `subtotal`) VALUES
(1, 1, 1, 'M (360 gram)', 2, 25000.00, 15000.00, 50000.00),
(2, 1, 8, 'S (100 gram)', 1, 10000.00, 6000.00, 10000.00),
(3, 2, 5, 'M (360 gram)', 1, 30000.00, 18000.00, 30000.00),
(4, 2, 7, 'M (360 gram)', 1, 30000.00, 18500.00, 30000.00),
(5, 3, 3, 'M (360 gram)', 1, 32000.00, 19000.00, 32000.00),
(6, 4, 2, 'M (360 gram)', 1, 30000.00, 18000.00, 30000.00),
(7, 5, 23, 'L (500 gram)', 1, 38000.00, 23000.00, 38000.00),
(8, 6, 24, 'S (100 gram)', 1, 12000.00, 7000.00, 12000.00),
(9, 7, 22, 'S (100 gram)', 1, 10000.00, 6000.00, 10000.00);

-- --------------------------------------------------------

--
-- Table structure for table `jurnal_keuangan`
--

CREATE TABLE `jurnal_keuangan` (
  `id` int(11) NOT NULL,
  `no_jurnal` varchar(40) NOT NULL COMMENT 'Nomor referensi voucher jurnal (misal: JRN-202609-001)',
  `tanggal` date NOT NULL COMMENT 'Tanggal transaksi akuntansi',
  `kode_akun` varchar(20) NOT NULL COMMENT 'Relasi ke tabel akun_rekening',
  `debit` decimal(14,2) NOT NULL DEFAULT 0.00 COMMENT 'Nilai mutasi di sisi Debit',
  `kredit` decimal(14,2) NOT NULL DEFAULT 0.00 COMMENT 'Nilai mutasi di sisi Kredit',
  `keterangan` varchar(255) NOT NULL COMMENT 'Uraian keterangan transaksi',
  `referensi_transaksi` varchar(50) DEFAULT NULL COMMENT 'No Pesanan atau No Faktur Beban',
  `pengguna_id` int(11) DEFAULT NULL COMMENT 'Staf yang membukukan transaksi',
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabel Jurnal Umum Keuangan Double-Entry';

--
-- Dumping data for table `jurnal_keuangan`
--

INSERT INTO `jurnal_keuangan` (`id`, `no_jurnal`, `tanggal`, `kode_akun`, `debit`, `kredit`, `keterangan`, `referensi_transaksi`, `pengguna_id`, `dibuat_pada`) VALUES
(1, 'JRN-20260905-001', '2026-09-05', '102', 60000.00, 0.00, 'Penerimaan Kas Penjualan Snack ORD-20260905-001', 'ORD-20260905-001', 1, '2026-09-23 22:19:28'),
(2, 'JRN-20260905-001', '2026-09-05', '401', 0.00, 60000.00, 'Pendapatan Penjualan Snack ORD-20260905-001', 'ORD-20260905-001', 1, '2026-09-23 22:19:28'),
(3, 'JRN-20260905-002', '2026-09-05', '501', 36000.00, 0.00, 'Pengakuan HPP Beban Pokok Penjualan ORD-20260905-001', 'ORD-20260905-001', 1, '2026-09-23 22:19:28'),
(4, 'JRN-20260905-002', '2026-09-05', '104', 0.00, 36000.00, 'Pengurangan Nilai Persediaan Barang Dagang ORD-20260905-001', 'ORD-20260905-001', 1, '2026-09-23 22:19:28'),
(5, 'JRN-20260910-001', '2026-09-10', '102', 60000.00, 0.00, 'Penerimaan Kas Penjualan Snack ORD-20260910-002', 'ORD-20260910-002', 1, '2026-09-23 22:19:28'),
(6, 'JRN-20260910-001', '2026-09-10', '401', 0.00, 60000.00, 'Pendapatan Penjualan Snack ORD-20260910-002', 'ORD-20260910-002', 1, '2026-09-23 22:19:28'),
(7, 'JRN-20260910-002', '2026-09-10', '501', 36500.00, 0.00, 'Pengakuan HPP Beban Pokok Penjualan ORD-20260910-002', 'ORD-20260910-002', 1, '2026-09-23 22:19:28'),
(8, 'JRN-20260910-002', '2026-09-10', '104', 0.00, 36500.00, 'Pengurangan Nilai Persediaan Barang Dagang ORD-20260910-002', 'ORD-20260910-002', 1, '2026-09-23 22:19:28'),
(9, 'JRN-20260908-001', '2026-09-08', '602', 350000.00, 0.00, 'Pembayaran Tagihan Listrik & Internet Dapur Produksi Bulan September', 'BBN-OPR-001', 1, '2026-09-23 22:19:28'),
(10, 'JRN-20260908-001', '2026-09-08', '101', 0.00, 350000.00, 'Kas Toko Keluar untuk Listrik & Internet', 'BBN-OPR-001', 1, '2026-09-23 22:19:28'),
(11, 'JRN-20261111-6', '2026-11-11', '102', 12000.00, 0.00, 'Penerimaan pembayaran ORD-20261107-181', 'ORD-20261107-181', 1, '2026-11-11 12:20:48'),
(12, 'JRN-20261111-6', '2026-11-11', '401', 0.00, 12000.00, 'Pendapatan penjualan ORD-20261107-181', 'ORD-20261107-181', 1, '2026-11-11 12:20:49'),
(13, 'JRN-20261111-6-HPP', '2026-11-11', '501', 7000.00, 0.00, 'Pengakuan HPP ORD-20261107-181', 'ORD-20261107-181', 1, '2026-11-11 12:20:49'),
(14, 'JRN-20261111-6-HPP', '2026-11-11', '104', 0.00, 7000.00, 'Pengurangan persediaan ORD-20261107-181', 'ORD-20261107-181', 1, '2026-11-11 12:20:49');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_telp` varchar(20) DEFAULT NULL,
  `jabatan` enum('Karyawan','Kurir','Gudang','Kasir') NOT NULL DEFAULT 'Karyawan',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL COMMENT 'Nama kategori snack (misal: Rengginang, Emping Singkong)',
  `slug` varchar(120) NOT NULL COMMENT 'Slug ramah URL',
  `deskripsi` text DEFAULT NULL COMMENT 'Penjelasan singkat kategori',
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Master Kategori Snack Tradisional';

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `slug`, `deskripsi`, `dibuat_pada`) VALUES
(1, 'Rengginang', 'rengginang', 'Camilan berbasis beras ketan dengan aneka rasa, gurih dan renyah.', '2026-09-23 22:19:27'),
(2, 'Emping Singkong', 'emping-singkong', 'Camilan tradisional berbasis singkong, tersedia rasa original dan pedas.', '2026-09-23 22:19:27'),
(3, 'Rempeyek', 'rempeyek', 'Camilan tradisional berbahan tepung beras yang tipis dan renyah, tersedia rasa kacang dan udang rebon.', '2026-10-17 17:18:01');

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('baru','dibaca','selesai') NOT NULL DEFAULT 'baru',
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mutasi_bahan`
--

CREATE TABLE `mutasi_bahan` (
  `id` int(11) NOT NULL,
  `bahan_baku_id` int(11) NOT NULL,
  `jenis_mutasi` enum('restock','produksi','penyesuaian') NOT NULL,
  `jumlah` decimal(12,2) NOT NULL COMMENT 'Positif = masuk, negatif = keluar (satuan beli)',
  `stok_sebelum` decimal(12,2) NOT NULL,
  `stok_sesudah` decimal(12,2) NOT NULL,
  `nomor_referensi` varchar(50) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `pengguna_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Log mutasi stok bahan baku';

-- --------------------------------------------------------

--
-- Table structure for table `mutasi_stok`
--

CREATE TABLE `mutasi_stok` (
  `id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL COMMENT 'ID produk yang termutasi',
  `jenis_mutasi` enum('masuk_restock','keluar_penjualan','penyesuaian_opname','retur_masuk') NOT NULL COMMENT 'Jenis perubahan stok',
  `jumlah` int(11) NOT NULL COMMENT 'Banyaknya barang yang bertambah (+) atau berkurang (-)',
  `stok_sebelum` int(11) NOT NULL COMMENT 'Jumlah stok sebelum aksi dilakukan',
  `stok_sesudah` int(11) NOT NULL COMMENT 'Jumlah stok setelah aksi dilakukan',
  `nomor_referensi` varchar(50) DEFAULT NULL COMMENT 'Nomor Pesanan atau No Bukti Produksi',
  `keterangan` text DEFAULT NULL COMMENT 'Catatan alasan mutasi',
  `tanggal` datetime DEFAULT current_timestamp(),
  `pengguna_id` int(11) DEFAULT NULL COMMENT 'Staf yang melakukan eksekusi mutasi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Log Kartu Mutasi Stok Fisik';

--
-- Dumping data for table `mutasi_stok`
--

INSERT INTO `mutasi_stok` (`id`, `produk_id`, `jenis_mutasi`, `jumlah`, `stok_sebelum`, `stok_sesudah`, `nomor_referensi`, `keterangan`, `tanggal`, `pengguna_id`) VALUES
(1, 1, 'masuk_restock', 42, 0, 42, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Rengginang Original', '2026-08-28 08:00:00', 1),
(2, 1, 'keluar_penjualan', -2, 42, 40, 'ORD-20260905-001', 'Pengurangan stok untuk pesanan Siti Aminah', '2026-09-05 10:35:00', 1),
(3, 2, 'masuk_restock', 35, 0, 35, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Rengginang Udang', '2026-08-28 08:00:00', 1),
(4, 3, 'masuk_restock', 31, 0, 31, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Rengginang Cumi', '2026-08-28 08:00:00', 1),
(5, 3, 'keluar_penjualan', -1, 31, 30, 'ORD-20260915-003', 'Pengurangan stok untuk pesanan Siti Aminah (menunggu pembayaran)', '2026-09-15 09:05:00', 1),
(6, 4, 'masuk_restock', 32, 0, 32, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Rengginang Bawang', '2026-08-28 08:00:00', 1),
(7, 5, 'masuk_restock', 29, 0, 29, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Rengginang Ikan Mix Original', '2026-08-28 08:00:00', 1),
(8, 5, 'keluar_penjualan', -1, 29, 28, 'ORD-20260910-002', 'Pengurangan stok untuk pesanan Siti Aminah', '2026-09-10 14:20:00', 1),
(9, 6, 'masuk_restock', 20, 0, 20, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Rengginang Ikan Mix Original 500g', '2026-08-28 08:00:00', 1),
(10, 7, 'masuk_restock', 26, 0, 26, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Rengginang Ikan Mix Pedas', '2026-08-28 08:00:00', 1),
(11, 7, 'keluar_penjualan', -1, 26, 25, 'ORD-20260910-002', 'Pengurangan stok untuk pesanan Siti Aminah', '2026-09-10 14:20:00', 1),
(12, 8, 'masuk_restock', 46, 0, 46, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Emping Singkong Original', '2026-08-28 08:00:00', 1),
(13, 8, 'keluar_penjualan', -1, 46, 45, 'ORD-20260905-001', 'Pengurangan stok untuk pesanan Siti Aminah', '2026-09-05 10:35:00', 1),
(14, 9, 'masuk_restock', 38, 0, 38, 'PO-INIT-2026-09', 'Penerimaan stok produksi awal Emping Singkong Pedas', '2026-08-28 08:00:00', 1),
(15, 10, 'masuk_restock', 45, 0, 45, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Original 500 gram', '2026-10-17 17:19:58', 1),
(16, 11, 'masuk_restock', 45, 0, 45, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Original 100 gram', '2026-10-17 17:19:58', 1),
(17, 12, 'masuk_restock', 45, 0, 45, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Udang 500 gram', '2026-10-17 17:19:58', 1),
(18, 13, 'masuk_restock', 45, 0, 45, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Udang 100 gram', '2026-10-17 17:19:58', 1),
(19, 14, 'masuk_restock', 45, 0, 45, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Cumi 500 gram', '2026-10-17 17:19:58', 1),
(20, 15, 'masuk_restock', 40, 0, 40, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Cumi 100 gram', '2026-10-17 17:19:58', 1),
(21, 16, 'masuk_restock', 35, 0, 35, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Bawang 500 gram', '2026-10-17 17:19:58', 1),
(22, 17, 'masuk_restock', 33, 0, 33, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Bawang 100 gram', '2026-10-17 17:19:58', 1),
(23, 18, 'masuk_restock', 25, 0, 25, 'PO-INIT-2026-10', 'Penerimaan stok awal Rengginang Ikan Mix Original 100 gram', '2026-10-17 17:19:58', 1),
(24, 19, 'masuk_restock', 45, 0, 45, 'PO-INIT-2026-10', 'Penerimaan stok awal Emping Singkong Original 500 gram', '2026-10-17 17:19:58', 1),
(25, 20, 'masuk_restock', 17, 0, 17, 'PO-INIT-2026-10', 'Penerimaan stok awal Emping Singkong Pedas 500 gram', '2026-10-17 17:19:58', 1),
(26, 21, 'masuk_restock', 20, 0, 20, 'PO-INIT-2026-10', 'Penerimaan stok awal Rempeyek Kacang 500 gram', '2026-10-17 17:19:58', 1),
(27, 22, 'masuk_restock', 45, 0, 45, 'PO-INIT-2026-10', 'Penerimaan stok awal Rempeyek Kacang 100 gram', '2026-10-17 17:19:58', 1),
(28, 23, 'masuk_restock', 30, 0, 30, 'PO-INIT-2026-10', 'Penerimaan stok awal Rempeyek Udang Rebon 500 gram', '2026-10-17 17:19:58', 1),
(29, 24, 'masuk_restock', 37, 0, 37, 'PO-INIT-2026-10', 'Penerimaan stok awal Rempeyek Udang Rebon 100 gram', '2026-10-17 17:19:58', 1),
(30, 24, 'keluar_penjualan', -1, 37, 36, 'ORD-20261107-181', 'Stok dikurangi setelah pembayaran terverifikasi', '2026-11-11 12:20:48', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` int(11) NOT NULL,
  `pengguna_id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `tautan` varchar(255) DEFAULT NULL,
  `dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id`, `pengguna_id`, `judul`, `pesan`, `tautan`, `dibaca`, `dibuat_pada`) VALUES
(1, 2, 'Pembayaran terverifikasi', 'Pembayaran untuk ORD-20261107-181 telah diverifikasi dan pesanan masuk proses.', 'http://localhost/pangeran-condet-erp/user/tracking.php?no=ORD-20261107-181', 1, '2026-11-11 12:20:49'),
(2, 1, 'Pesanan diterima customer', 'Pesanan ORD-20261107-181 telah dikonfirmasi diterima oleh pelanggan.', 'http://localhost/pangeran-condet-erp/admin/pesanan/index.php', 1, '2026-11-12 11:18:55');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `kunci` varchar(100) NOT NULL,
  `nilai` text DEFAULT NULL,
  `diperbarui_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `kunci`, `nilai`, `diperbarui_pada`) VALUES
(1, 'nama_toko', 'Pangeran Condet', '2026-09-23 22:21:08'),
(2, 'email_toko', 'hello@pangerancondet.id', '2026-09-23 22:21:08'),
(3, 'telepon_toko', '+62 812-3456-7890', '2026-09-23 22:21:08'),
(4, 'alamat_toko', 'Condet, Jakarta Timur, Indonesia', '2026-09-23 22:21:08');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL COMMENT 'Nama lengkap pemilik akun',
  `email` varchar(100) NOT NULL COMMENT 'Email aktif untuk login',
  `kata_sandi` varchar(255) NOT NULL COMMENT 'Password yang dienkripsi dengan password_hash()',
  `no_telp` varchar(20) DEFAULT NULL COMMENT 'Nomor kontak WhatsApp / HP',
  `alamat` text DEFAULT NULL COMMENT 'Alamat lengkap pengiriman atau tempat tinggal',
  `peran` enum('superadmin','gudang','kasir','pelanggan') NOT NULL DEFAULT 'pelanggan' COMMENT 'Hak akses dalam sistem',
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Aktif, 0 = Diblokir/Nonaktif',
  `dibuat_pada` datetime DEFAULT current_timestamp() COMMENT 'Waktu pendaftaran akun',
  `diperbarui_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabel data pengguna dan hak akses ERP';

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `nama_lengkap`, `email`, `kata_sandi`, `no_telp`, `alamat`, `peran`, `status_aktif`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'Admin Pangeran Condet', 'admin@pangerancondet.id', '$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq', '082299978956', 'Jl. Batu Ampar 2 No. 4, Kramat Jati, Jakarta Timur', 'superadmin', 1, '2026-09-23 22:19:27', '2026-09-25 00:43:40'),
(2, 'Zidan Mulya Pratama', 'Mulya.Zidan@gmail.com', '$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq', '081361344749', 'Jl. Kerja Bakti I No. 10, Makasar, Makasar, Jakarta Timur', 'pelanggan', 1, '2026-09-23 22:19:27', '2026-09-24 09:41:17'),
(3, 'Muhammad Raihan Setiawan', 'Setiawan.Raihan@gmail.com', '$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq', '081291469793', 'Jl. Garuda No. 67, Balekembang, Kramat Jati, Jakarta Timur', 'pelanggan', 1, '2026-09-24 09:28:20', '2026-09-24 09:28:20'),
(4, 'Ramlyhot Marholong Sarumpaet', 'Marholong.Ramly@gmail.com', '$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq', '082363199469', 'Jl. Merpati No 16, Halim Perdana Kusuma, Kebon Pala, Jakarta Timur', 'pelanggan', 1, '2026-09-24 09:33:18', '2026-09-24 09:33:57'),
(5, 'Shella Putri Novianti', 'Novianti.Shella@gmail.com', '$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq', '082211880749', 'Jl. H. Icang No. 8A, Lenteng Agung, Jagakarsa, Jakarta Selatan', 'pelanggan', 1, '2026-09-24 09:37:59', '2026-09-24 09:38:27'),
(6, 'Aisyah Putri Salsabilah', 'Salsabilah.Aisyah@gmail.com', '$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq', '088225682353', 'Jl. Raya Melati Blok S No. 12, Jatirahayu, Pondok Melati, Kota Bekasi', 'pelanggan', 1, '2026-09-24 10:56:29', '2026-09-24 10:56:29'),
(7, 'Halisa Amalia', 'Amalia.Halisa@gmail.com', '$2y$10$h6wYCDRN.TkSvdHDKb.lJ.mAJVXewX4wisVkDbWbgI0Lr.3Gj8/Gq', '081282531677', 'Jl. Berlian Raya No. 9, Bekasi Jaya, Kec. Bekasi Timur, Kota Bekasi, Jawa Barat 17112', 'pelanggan', 1, '2026-11-24 12:17:27', '2026-11-24 12:17:27');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `no_pesanan` varchar(40) NOT NULL COMMENT 'Nomor unik transaksi (contoh: ORD-20260912-001)',
  `pengguna_id` int(11) NOT NULL COMMENT 'ID pelanggan yang berbelanja',
  `tanggal_pesanan` datetime DEFAULT current_timestamp() COMMENT 'Waktu checkout dilakukan',
  `total_belanja` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Subtotal harga produk',
  `ongkir` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Biaya pengiriman kurir',
  `kode_promo` varchar(50) DEFAULT NULL COMMENT 'Kode promo yang dipakai saat checkout',
  `diskon` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Potongan harga dari promo',
  `total_bayar` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Total belanja + ongkir',
  `status_pesanan` enum('menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran' COMMENT 'Status alur pesanan',
  `status_pembayaran` enum('belum_lunas','lunas') NOT NULL DEFAULT 'belum_lunas' COMMENT 'Status finansial pesanan',
  `metode_pembayaran` enum('transfer_bank','cod') NOT NULL DEFAULT 'transfer_bank' COMMENT 'Metode pembayaran yang dipilih',
  `kurir` varchar(50) NOT NULL DEFAULT 'JNE Regular' COMMENT 'Ekspedisi pengiriman (JNE, J&T, SiCepat, dll)',
  `nomor_resi` varchar(50) DEFAULT NULL COMMENT 'Nomor resi paket dari ekspedisi',
  `nama_penerima` varchar(100) NOT NULL COMMENT 'Nama tujuan kirim',
  `no_telp_penerima` varchar(20) NOT NULL COMMENT 'Nomor telepon tujuan',
  `alamat_pengiriman` text NOT NULL COMMENT 'Alamat tujuan lengkap',
  `catatan` text DEFAULT NULL COMMENT 'Catatan tambahan dari pembeli',
  `bukti_transfer` varchar(255) DEFAULT NULL COMMENT 'File upload bukti transfer bank',
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `diperbarui_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Header Transaksi Pesanan Penjualan';

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `no_pesanan`, `pengguna_id`, `tanggal_pesanan`, `total_belanja`, `ongkir`, `kode_promo`, `diskon`, `total_bayar`, `status_pesanan`, `status_pembayaran`, `metode_pembayaran`, `kurir`, `nomor_resi`, `nama_penerima`, `no_telp_penerima`, `alamat_pengiriman`, `catatan`, `bukti_transfer`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 'ORD-20260905-001', 2, '2026-09-05 10:30:00', 60000.00, 10000.00, NULL, 0.00, 70000.00, 'selesai', 'lunas', 'transfer_bank', 'JNE Regular', 'JNE1122334455', 'Siti Aminah', '081234500001', 'Jl. Raya Condet No. 10,\nBalekambang, Kramat Jati, Jakarta Timur', 'Tolong packing rapat agar tidak remuk', NULL, '2026-09-23 22:19:28', '2026-09-23 22:19:28'),
(2, 'ORD-20260910-002', 2, '2026-09-10 14:15:00', 60000.00, 12000.00, NULL, 0.00, 72000.00, 'diproses', 'lunas', 'transfer_bank', 'J&T Express', NULL, 'Siti Aminah', '081234500001', 'Jl. Raya Condet No. 10,\nBalekambang, Kramat Jati, Jakarta Timur', 'Campur rasa original dan pedas', NULL, '2026-09-23 22:19:28', '2026-09-23 22:19:28'),
(3, 'ORD-20260915-003', 2, '2026-09-15 09:00:00', 32000.00, 10000.00, NULL, 0.00, 42000.00, 'menunggu_pembayaran', 'belum_lunas', 'transfer_bank', 'SiCepat', NULL, 'Siti Aminah', '081234500001', 'Jl. Raya Condet No. 10,\nBalekambang, Kramat Jati, Jakarta Timur', 'Segera kirim setelah pembayaran diterima', NULL, '2026-09-23 22:19:28', '2026-09-23 22:19:28'),
(4, 'ORD-20261107-514', 2, '2026-11-07 11:32:36', 30000.00, 10000.00, NULL, 0.00, 40000.00, 'menunggu_pembayaran', 'belum_lunas', 'transfer_bank', 'JNE Regular', NULL, 'Zidan Mulya Pratama', '081361344749', 'Jl. Kerja Bakti I No. 10, Makasar, Makasar, Jakarta Timur', '', NULL, '2026-11-07 11:32:36', '2026-11-07 11:32:36'),
(5, 'ORD-20261107-182', 2, '2026-11-07 11:51:49', 38000.00, 10000.00, NULL, 0.00, 48000.00, 'menunggu_pembayaran', 'belum_lunas', 'transfer_bank', 'J&T Express', NULL, 'Zidan Mulya Pratama', '081361344749', 'Jl. Kerja Bakti I No. 10, Makasar, Makasar, Jakarta Timur', '', NULL, '2026-11-07 11:51:49', '2026-11-07 11:51:49'),
(6, 'ORD-20261107-181', 2, '2026-11-07 12:48:48', 12000.00, 10000.00, NULL, 0.00, 22000.00, 'selesai', 'lunas', 'transfer_bank', 'J&T Express', 'JNT9182753895', 'Zidan Mulya Pratama', '081361344749', 'Jl. Kerja Bakti I No. 10, Makasar, Makasar, Jakarta Timur', '', 'uploads/bukti/bukti_ORD-20261107-181_1794031313.jpg', '2026-11-07 12:48:48', '2026-11-12 11:18:54'),
(7, 'ORD-20261126-478', 1, '2026-11-26 12:58:22', 10000.00, 10000.00, NULL, 0.00, 20000.00, 'menunggu_pembayaran', 'belum_lunas', 'transfer_bank', 'JNE Regular', NULL, 'Admin Pangeran Condet', '082299978956', 'Jl. Batu Ampar 2 No. 4, Kramat Jati, Jakarta Timur', '', NULL, '2026-11-26 12:58:22', '2026-11-26 12:58:22');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL COMMENT 'Relasi ke tabel kategori',
  `kode_produk` varchar(30) NOT NULL COMMENT 'SKU unik produk (sinkron dengan Master_SKU Excel, misal: RNG001-ORI-M)',
  `nama_produk` varchar(150) NOT NULL COMMENT 'Nama komersial snack termasuk rasa & ukuran',
  `slug` varchar(180) NOT NULL COMMENT 'Slug untuk URL detail produk',
  `deskripsi` text DEFAULT NULL COMMENT 'Deskripsi detail produk dan rasa',
  `deskripsi_lengkap` text DEFAULT NULL COMMENT 'Deskripsi lengkap produk (bahan, rasa, cara simpan, dll)',
  `ukuran` varchar(50) NOT NULL DEFAULT 'M (360 gram)' COMMENT 'Label ukuran kemasan SKU ini (S/M/L beserta berat gram)',
  `harga_beli` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'HPP (Harga Pokok Pembelian) satuan -- dummy sederhana, sesuaikan dgn HPP riil',
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga jual retail ke konsumen (bukan harga tier grosir)',
  `stok` int(11) NOT NULL DEFAULT 0 COMMENT 'Jumlah stok fisik saat ini',
  `stok_minimum` int(11) NOT NULL DEFAULT 5 COMMENT 'Batas peringatan stok menipis pada dashboard ERP',
  `berat_gram` int(11) NOT NULL DEFAULT 100 COMMENT 'Berat produk dalam gram untuk hitung ongkir',
  `gambar` varchar(255) DEFAULT 'default_snack.jpg' COMMENT 'Path file foto produk',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif' COMMENT 'Status tayang di katalog',
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `diperbarui_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Master Data Produk dan Persediaan Snack';

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `kategori_id`, `kode_produk`, `nama_produk`, `slug`, `deskripsi`, `deskripsi_lengkap`, `ukuran`, `harga_beli`, `harga_jual`, `stok`, `stok_minimum`, `berat_gram`, `gambar`, `status`, `dibuat_pada`, `diperbarui_pada`) VALUES
(1, 1, 'RNG001-ORI-M', 'Rengginang Original 360 gram', 'rengginang-original-360-gram', 'Rengginang dengan bumbu gurih original, kemasan ukuran M.', 'Rengginang Original 360 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Varian original mengandalkan bumbu gurih klasik yang stabil di setiap kepingan, cocok untuk camilan harian maupun stok di rumah.\n\n• Rasa original gurih klasik\n• Tekstur garing dan renyah\n• Beras ketan pilihan\n• Kemasan 360 gram, pas untuk stok rumah\n• Cocok temani teh, kopi, atau ngemil bareng keluarga\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 360g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'M (360 gram)', 15000.00, 25000.00, 40, 5, 360, 'image/produk/rng/rng-ori-m.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(2, 1, 'RNG002-ORI-M', 'Rengginang Udang 360 gram', 'rengginang-udang-360-gram', 'Rengginang dengan campuran udang, kemasan ukuran M.', 'Rengginang Udang 360 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Varian udang membawa aroma seafood tradisional yang lebih terasa, tanpa menghilangkan karakter rengginang yang renyah.\n\n• Rasa udang gurih khas\n• Aroma seafood tradisional\n• Tekstur garing konsisten\n• Kemasan 360 gram\n• Cocok untuk pencinta camilan laut\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 360g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'M (360 gram)', 18000.00, 30000.00, 35, 5, 360, 'image/produk/rng/rng-udg-m.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(3, 1, 'RNG003-ORI-M', 'Rengginang Cumi 360 gram', 'rengginang-cumi-360-gram', 'Rengginang dengan campuran cumi, kemasan ukuran M.', 'Rengginang Cumi 360 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Varian cumi menghadirkan karakter rasa laut yang berbeda dari rengginang biasa, cocok untuk yang ingin rasa lebih berani.\n\n• Rasa cumi khas dan gurih\n• Karakter rasa lebih berani\n• Tekstur garing tidak mudah lembek\n• Kemasan 360 gram\n• Cocok untuk camilan, oleh-oleh, atau temani teh/kopi\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 360g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'M (360 gram)', 19000.00, 32000.00, 30, 5, 360, 'image/produk/rng/rng-cumi-m.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(4, 1, 'RNG004-ORI-M', 'Rengginang Bawang 360 gram', 'rengginang-bawang-360-gram', 'Rengginang dengan rasa bawang gurih, kemasan ukuran M.', 'Rengginang Bawang 360 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Varian bawang terasa hangat dan akrab, dengan aroma harum serta rasa gurih lembut yang aman untuk semua umur.\n\n• Rasa bawang harum dan lembut\n• Gurih tidak berlebihan\n• Tekstur renyah ringan\n• Kemasan 360 gram\n• Cocok jadi camilan harian keluarga\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 360g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'M (360 gram)', 14000.00, 24000.00, 32, 5, 360, 'image/produk/rng/rng-bwg-m.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(5, 1, 'RNG005-ORI-M', 'Rengginang Ikan Mix Original 360 gram', 'rengginang-ikan-mix-original-360-gram', 'Rengginang dengan campuran ikan, rasa original, kemasan ukuran M.', 'Rengginang Ikan Mix Original 360 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Campuran ikan memberi lapisan gurih lebih dalam pada setiap kepingan, cocok untuk stok camilan mingguan.\n\n• Rasa ikan mix gurih mendalam\n• Tekstur garing khas rengginang\n• Beras ketan pilihan\n• Kemasan 360 gram\n• Cocok untuk stok rumah atau camilan sore\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 360g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'M (360 gram)', 18000.00, 30000.00, 28, 5, 360, 'image/produk/rng/rng-mix-m.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(6, 1, 'RNG005-ORI-L', 'Rengginang Ikan Mix Original 500 gram', 'rengginang-ikan-mix-original-500-gram', 'Rengginang dengan campuran ikan, rasa original, kemasan ukuran L.', 'Rengginang Ikan Mix Original 500 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Isi lebih besar dengan rasa ikan mix original yang sama gurih dan renyah, praktis untuk keluarga atau kebutuhan stok lebih banyak.\n\n• Rasa ikan mix gurih mendalam\n• Tekstur garing konsisten\n• Kemasan hemat 500 gram\n• Pas untuk keluarga atau bingkisan\n• Cocok untuk stok lebih lama\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 27000.00, 45000.00, 20, 5, 500, 'image/produk/rng/rng-ikn-l.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(7, 1, 'RNG005-PDS-M', 'Rengginang Ikan Mix Pedas 360 gram', 'rengginang-ikan-mix-pedas-360-gram', 'Rengginang dengan campuran ikan, rasa pedas, kemasan ukuran M.', 'Rengginang Ikan Mix Pedas 360 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Perpaduan gurih ikan mix dan sentuhan pedas yang pas membuat camilan ini lebih berani tanpa menghilangkan kerenyahannya.\n\n• Rasa ikan mix gurih\n• Sentuhan pedas yang pas\n• Tekstur garing renyah\n• Kemasan 360 gram\n• Cocok untuk pencinta camilan pedas\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 360g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'M (360 gram)', 18500.00, 30000.00, 25, 5, 360, 'image/produk/rng/rng-ikn-pds-m.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(8, 2, 'EPG001-ORI-S', 'Emping Singkong Original 100 gram', 'emping-singkong-original-100-gram', 'Emping tradisional berbasis singkong, rasa original, kemasan ukuran S.', 'Emping Singkong Original 100 gram\n\nDari dapur Condet, emping singkong ini dibuat tipis dan ringan supaya enak dinikmati kapan saja tanpa terasa berat. Varian original menghadirkan rasa netral-gurih yang mudah diterima, cocok untuk dicoba satuan maupun pelengkap lauk.\n\n• Tipis, ringan, dan renyah\n• Rasa original gurih netral\n• Bahan dasar singkong pilihan\n• Kemasan 100 gram, ideal untuk dicoba\n• Cocok untuk camilan harian atau pelengkap lauk\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 6000.00, 10000.00, 45, 5, 100, 'image/produk/epg/epg-ori-s.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(9, 2, 'EPG001-PDS-S', 'Emping Singkong Pedas 100 gram', 'emping-singkong-pedas-100-gram', 'Emping tradisional berbasis singkong, rasa pedas, kemasan ukuran S.', 'Emping Singkong Pedas 100 gram\n\nDari dapur Condet, emping singkong ini dibuat tipis dan ringan supaya enak dinikmati kapan saja tanpa terasa berat. Varian pedasnya memberi sensasi menggigit yang pas, tetap gurih, dan tidak menutupi karakter emping tradisional.\n\n• Tipis, ringan, dan renyah\n• Pedas pas tidak berlebihan\n• Bahan dasar singkong pilihan\n• Kemasan 100 gram, ideal untuk dicoba\n• Cocok untuk pencinta camilan pedas\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 6500.00, 11000.00, 38, 5, 100, 'image/produk/epg/epg-pds-s.jpg', 'aktif', '2026-09-23 22:19:27', '2026-11-13 11:27:47'),
(10, 1, 'RNG001-ORI-L', 'Rengginang Original 500 gram', 'rengginang-original-500-gram', 'Rengginang beras ketan dengan bumbu original yang gurih dan renyah di setiap gigitan. Kemasan ukuran besar (500 gram), pas untuk dibagi bersama.', 'Rengginang Original 500 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Varian original dalam kemasan lebih besar, praktis untuk keluarga yang ingin stok camilan lebih banyak.\n\n• Rasa original gurih klasik\n• Tekstur garing dan renyah\n• Kemasan hemat 500 gram\n• Pas untuk keluarga atau dibagi bersama\n• Cocok temani teh, kopi, atau ngemil harian\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 24000.00, 40000.00, 45, 5, 500, 'image/produk/rng/rng-ori-l.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-18 09:43:10'),
(11, 1, 'RNG001-ORI-S', 'Rengginang Original 100 gram', 'rengginang-original-100-gram', 'Rengginang beras ketan dengan bumbu original yang gurih dan renyah di setiap gigitan. Kemasan ukuran kecil (100 gram), pas untuk dicoba atau bekal.', 'Rengginang Original 100 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Kemasan kecil ini pas untuk dicoba dulu atau dibawa sebagai bekal camilan.\n\n• Rasa original gurih klasik\n• Tekstur garing dan renyah\n• Kemasan 100 gram, praktis dicoba\n• Ringan dibawa bekal\n• Cocok temani teh atau kopi\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 6000.00, 10000.00, 45, 5, 100, 'image/produk/rng/rng-ori-s.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-18 09:44:12'),
(12, 1, 'RNG002-ORI-L', 'Rengginang Udang 500 gram', 'rengginang-udang-500-gram', 'Rengginang beras ketan dengan campuran udang yang gurih dan harum, renyah sampai gigitan terakhir. Kemasan ukuran besar (500 gram), pas untuk dibagi bersama.', 'Rengginang Udang 500 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Varian udang dalam kemasan besar, cocok untuk keluarga atau stok camilan seafood tradisional.\n\n• Rasa udang gurih khas\n• Aroma seafood tradisional\n• Kemasan hemat 500 gram\n• Pas untuk dibagi bersama\n• Cocok untuk pencinta camilan laut\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 27000.00, 45000.00, 45, 5, 500, 'image/produk/rng/rng-udg-l.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(13, 1, 'RNG002-ORI-S', 'Rengginang Udang 100 gram', 'rengginang-udang-100-gram', 'Rengginang beras ketan dengan campuran udang yang gurih dan harum, renyah sampai gigitan terakhir. Kemasan ukuran kecil (100 gram), pas untuk dicoba atau bekal.', 'Rengginang Udang 100 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Kemasan kecil dengan rasa udang yang terasa, ideal untuk dicoba sebelum ambil ukuran lebih besar.\n\n• Rasa udang gurih khas\n• Aroma seafood tradisional\n• Kemasan 100 gram, praktis dicoba\n• Ringan dibawa bekal\n• Cocok untuk pencinta camilan laut\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 7000.00, 12000.00, 45, 5, 100, 'image/produk/rng/rng-udg-s.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(14, 1, 'RNG003-ORI-L', 'Rengginang Cumi 500 gram', 'rengginang-cumi-500-gram', 'Rengginang beras ketan dengan campuran cumi yang gurih khas laut, renyah dan bikin nagih. Kemasan ukuran besar (500 gram), pas untuk dibagi bersama.', 'Rengginang Cumi 500 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Varian cumi kemasan besar untuk yang sudah yakin dengan rasa beraninya dan ingin stok lebih banyak.\n\n• Rasa cumi khas dan gurih\n• Karakter rasa lebih berani\n• Kemasan hemat 500 gram\n• Pas untuk keluarga atau oleh-oleh\n• Cocok temani teh/kopi atau ngemil santai\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 29000.00, 48000.00, 45, 5, 500, 'image/produk/rng/rng-cumi-l.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(15, 1, 'RNG003-ORI-S', 'Rengginang Cumi 100 gram', 'rengginang-cumi-100-gram', 'Rengginang beras ketan dengan campuran cumi yang gurih khas laut, renyah dan bikin nagih. Kemasan ukuran kecil (100 gram), pas untuk dicoba atau bekal.', 'Rengginang Cumi 100 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Kemasan kecil ini pas untuk mencoba karakter rasa cumi sebelum ambil ukuran lebih besar.\n\n• Rasa cumi khas dan gurih\n• Karakter rasa lebih berani\n• Kemasan 100 gram, praktis dicoba\n• Ringan dibawa bekal\n• Cocok untuk camilan atau oleh-oleh kecil\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 8000.00, 13000.00, 40, 5, 100, 'image/produk/rng/rng-cumi-s.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(16, 1, 'RNG004-ORI-L', 'Rengginang Bawang 500 gram', 'rengginang-bawang-500-gram', 'Rengginang beras ketan dengan rasa bawang yang gurih dan harum, renyah dan ringan. Kemasan ukuran besar (500 gram), pas untuk dibagi bersama.', 'Rengginang Bawang 500 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Varian bawang kemasan besar dengan aroma harum yang akrab, cocok untuk stok keluarga.\n\n• Rasa bawang harum dan lembut\n• Gurih tidak berlebihan\n• Kemasan hemat 500 gram\n• Pas untuk keluarga\n• Cocok jadi camilan harian\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 23000.00, 38000.00, 35, 5, 500, 'image/produk/rng/rng-bwg-l.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(17, 1, 'RNG004-ORI-S', 'Rengginang Bawang 100 gram', 'rengginang-bawang-100-gram', 'Rengginang beras ketan dengan rasa bawang yang gurih dan harum, renyah dan ringan. Kemasan ukuran kecil (100 gram), pas untuk dicoba atau bekal.', 'Rengginang Bawang 100 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Kemasan kecil dengan rasa bawang yang harum, aman dicoba semua umur.\n\n• Rasa bawang harum dan lembut\n• Gurih tidak berlebihan\n• Kemasan 100 gram, praktis dicoba\n• Ringan dibawa bekal\n• Cocok jadi camilan harian\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 6000.00, 10000.00, 33, 5, 100, 'image/produk/rng/rng-bwg-s.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(18, 1, 'RNG005-ORI-S', 'Rengginang Ikan Mix Original 100 gram', 'rengginang-ikan-mix-original-100-gram', 'Rengginang beras ketan dengan campuran ikan, rasa original yang gurih dan renyah. Kemasan ukuran kecil (100 gram), pas untuk dicoba atau bekal.', 'Rengginang Ikan Mix Original 100 gram\n\nDari dapur Condet, rengginang ini hadir dengan rasa yang langsung terasa sejak gigitan pertama — gurih, garing, dan khas camilan tradisional yang dibuat lebih rapi. Kemasan kecil dengan rasa ikan mix yang gurih, pas untuk dicoba dulu.\n\n• Rasa ikan mix gurih mendalam\n• Tekstur garing khas rengginang\n• Kemasan 100 gram, praktis dicoba\n• Ringan dibawa bekal\n• Cocok untuk camilan sore\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 9000.00, 15000.00, 25, 5, 100, 'image/produk/rng/rng-mix-s.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(19, 2, 'EPG001-ORI-L', 'Emping Singkong Original 500 gram', 'emping-singkong-original-500-gram', 'Emping tradisional berbasis singkong, rasa original yang gurih dan renyah. Kemasan ukuran besar (500 gram), pas untuk dibagi bersama.', 'Emping Singkong Original 500 gram\n\nDari dapur Condet, emping singkong ini dibuat tipis dan ringan supaya enak dinikmati kapan saja tanpa terasa berat. Kemasan besar varian original, praktis untuk keluarga atau stok camilan ringan di rumah.\n\n• Tipis, ringan, dan renyah\n• Rasa original gurih netral\n• Kemasan hemat 500 gram\n• Pas untuk dibagi bersama\n• Cocok untuk camilan harian atau pelengkap lauk\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 23000.00, 38000.00, 45, 5, 500, 'image/produk/epg/epg-ori-l.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(20, 2, 'EPG001-PDS-L', 'Emping Singkong Pedas 500 gram', 'emping-singkong-pedas-500-gram', 'Emping tradisional berbasis singkong dengan rasa pedas yang menggigit, tetap gurih dan renyah. Kemasan ukuran besar (500 gram), pas untuk dibagi bersama.', 'Emping Singkong Pedas 500 gram\n\nDari dapur Condet, emping singkong ini dibuat tipis dan ringan supaya enak dinikmati kapan saja tanpa terasa berat. Kemasan besar varian pedas untuk yang sudah suka sensasi pedas ringan khas emping Condet.\n\n• Tipis, ringan, dan renyah\n• Pedas pas tidak berlebihan\n• Kemasan hemat 500 gram\n• Pas untuk dibagi bersama\n• Cocok untuk pencinta camilan pedas\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 24000.00, 40000.00, 17, 5, 500, 'image/produk/epg/epg-pds-l.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(21, 3, 'RMY001-ORI-L', 'Rempeyek Kacang 500 gram', 'rempeyek-kacang-500-gram', 'Rempeyek tipis yang renyah dengan taburan kacang tanah yang gurih. Kemasan ukuran besar (500 gram), pas untuk dibagi bersama.', 'Rempeyek Kacang 500 gram\n\nDari dapur Condet, rempeyek ini digoreng tipis hingga renyah, dengan taburan yang harum dan rasa yang mengisi di setiap kepingan. Varian kacang dalam kemasan besar, cocok untuk keluarga atau stok camilan gurih di rumah.\n\n• Tipis dan garing\n• Taburan kacang tanah yang gurih\n• Kemasan hemat 500 gram\n• Pas untuk dibagi bersama\n• Cocok untuk ngemil harian\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 17000.00, 28000.00, 20, 5, 500, 'image/produk/rmy/rmy-kcg-l.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(22, 3, 'RMY001-ORI-S', 'Rempeyek Kacang 100 gram', 'rempeyek-kacang-100-gram', 'Rempeyek tipis yang renyah dengan taburan kacang tanah yang gurih. Kemasan ukuran kecil (100 gram), pas untuk dicoba atau bekal.', 'Rempeyek Kacang 100 gram\n\nDari dapur Condet, rempeyek ini digoreng tipis hingga renyah, dengan taburan yang harum dan rasa yang mengisi di setiap kepingan. Kemasan kecil varian kacang, praktis untuk dicoba atau dibawa bekal.\n\n• Tipis dan garing\n• Taburan kacang tanah yang gurih\n• Kemasan 100 gram, praktis dicoba\n• Ringan dibawa bekal\n• Cocok untuk ngemil sendiri maupun dibagi\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 6000.00, 10000.00, 45, 5, 100, 'image/produk/rmy/rmy-kcg-s.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(23, 3, 'RMY002-ORI-L', 'Rempeyek Udang Rebon 500 gram', 'rempeyek-udang-rebon-500-gram', 'Rempeyek tipis yang renyah dengan udang rebon yang gurih dan harum. Kemasan ukuran besar (500 gram), pas untuk dibagi bersama.', 'Rempeyek Udang Rebon 500 gram\n\nDari dapur Condet, rempeyek ini digoreng tipis hingga renyah, dengan taburan yang harum dan rasa yang mengisi di setiap kepingan. Varian udang rebon kemasan besar dengan aroma gurih khas yang langsung terasa.\n\n• Tipis dan garing\n• Aroma udang rebon yang harum\n• Gurih mengisi di setiap gigitan\n• Kemasan hemat 500 gram\n• Cocok untuk keluarga atau stok rumah\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 500g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'L (500 gram)', 23000.00, 38000.00, 30, 5, 500, 'image/produk/rmy/rmy-udg-l.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47'),
(24, 3, 'RMY002-ORI-S', 'Rempeyek Udang Rebon 100 gram', 'rempeyek-udang-rebon-100-gram', 'Rempeyek tipis yang renyah dengan udang rebon yang gurih dan harum. Kemasan ukuran kecil (100 gram), pas untuk dicoba atau bekal.', 'Rempeyek Udang Rebon 100 gram\n\nDari dapur Condet, rempeyek ini digoreng tipis hingga renyah, dengan taburan yang harum dan rasa yang mengisi di setiap kepingan. Kemasan kecil dengan rasa udang rebon yang gurih, ideal untuk dicoba atau dibawa.\n\n• Tipis dan garing\n• Aroma udang rebon yang harum\n• Gurih mengisi di setiap gigitan\n• Kemasan 100 gram, praktis dicoba\n• Cocok untuk ngemil sendiri maupun dibagi\n\nCamilan siap temani waktu santai, bekal, maupun stok di rumah. Tutup rapat setelah dibuka agar tetap garing maksimal.\n\nNetto : 100g\nKemasan : Pouch\nSaran simpan : Wadah kedap udara, hindari tempat lembap', 'S (100 gram)', 7000.00, 12000.00, 36, 5, 100, 'image/produk/rmy/rmy-udg-s.jpg', 'aktif', '2026-10-17 17:19:28', '2026-11-13 11:27:47');

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE `promo` (
  `id` int(11) NOT NULL,
  `nama_promo` varchar(150) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL COMMENT 'Penjelasan singkat promo untuk halaman Promo',
  `kode` varchar(50) DEFAULT NULL,
  `tipe` enum('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai` decimal(12,2) NOT NULL DEFAULT 0.00,
  `min_belanja` decimal(12,2) NOT NULL DEFAULT 0.00 COMMENT 'Minimal belanja agar promo berlaku',
  `hari_berlaku` enum('semua','weekend') NOT NULL DEFAULT 'semua' COMMENT 'semua = setiap hari, weekend = hanya Sabtu dan Minggu',
  `mulai` date NOT NULL,
  `selesai` date NOT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promo`
--

INSERT INTO `promo` (`id`, `nama_promo`, `deskripsi`, `kode`, `tipe`, `nilai`, `min_belanja`, `hari_berlaku`, `mulai`, `selesai`, `status`) VALUES
(1, 'Crunch Weekend', NULL, 'CRUNCH10', 'persen', 10.00, 0.00, 'semua', '2026-09-23', '2026-10-23', 'nonaktif'),
(2, 'Welcome Crunch', 'Diskon 15% untuk belanja minimal Rp50.000.', 'WELCOME15', 'persen', 15.00, 50000.00, 'semua', '2026-11-20', '2027-01-04', 'aktif'),
(3, 'Hemat Rempeyek', 'Potongan Rp5.000 untuk Rempeyek Kacang ukuran L (500 gram).', 'REMPEYEK5K', 'nominal', 5000.00, 0.00, 'semua', '2026-11-20', '2027-01-04', 'aktif'),
(4, 'Weekend Crunch 20% Off', 'Diskon 20% untuk Rengginang Original, Udang, dan Cumi (semua ukuran), berlaku Sabtu dan Minggu.', 'WEEKEND20', 'persen', 20.00, 0.00, 'weekend', '2026-11-20', '2027-01-19', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `promo_produk`
--

CREATE TABLE `promo_produk` (
  `promo_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Produk yang ikut dalam suatu promo';

--
-- Dumping data for table `promo_produk`
--

INSERT INTO `promo_produk` (`promo_id`, `produk_id`) VALUES
(3, 21),
(4, 1),
(4, 2),
(4, 3),
(4, 10),
(4, 11),
(4, 12),
(4, 13),
(4, 14),
(4, 15);

-- --------------------------------------------------------

--
-- Table structure for table `retur_pesanan`
--

CREATE TABLE `retur_pesanan` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `pengguna_id` int(11) NOT NULL,
  `alasan` text NOT NULL,
  `status` enum('diajukan','diproses','disetujui','ditolak','selesai') NOT NULL DEFAULT 'diajukan',
  `dibuat_pada` datetime DEFAULT current_timestamp(),
  `diperbarui_pada` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tracking_pesanan`
--

CREATE TABLE `tracking_pesanan` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ulasan_produk`
--

CREATE TABLE `ulasan_produk` (
  `id` int(11) NOT NULL,
  `pesanan_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `pengguna_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL COMMENT '1-5',
  `komentar` text DEFAULT NULL,
  `status` enum('tampil','sembunyi') NOT NULL DEFAULT 'tampil',
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `pengguna_id` int(11) NOT NULL,
  `produk_id` int(11) NOT NULL,
  `dibuat_pada` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `pengguna_id`, `produk_id`, `dibuat_pada`) VALUES
(4, 2, 24, '2026-11-13 23:08:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun_rekening`
--
ALTER TABLE `akun_rekening`
  ADD PRIMARY KEY (`kode_akun`);

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_artikel_produk` (`produk_id`),
  ADD KEY `fk_artikel_penulis` (`penulis_id`),
  ADD KEY `idx_artikel_status_tanggal` (`status`,`tanggal_terbit`);

--
-- Indexes for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `bom`
--
ALTER TABLE `bom`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bom_resep` (`kode_produk`,`kode_rasa`);

--
-- Indexes for table `bom_detail`
--
ALTER TABLE `bom_detail`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bom_bahan` (`bom_id`,`bahan_baku_id`),
  ADD KEY `fk_bomdetail_bahan` (`bahan_baku_id`);

--
-- Indexes for table `bundle`
--
ALTER TABLE `bundle`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bundle_detail`
--
ALTER TABLE `bundle_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bundle_id` (`bundle_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `crm_interaksi`
--
ALTER TABLE `crm_interaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengguna_id` (`pengguna_id`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_pesanan` (`pesanan_id`),
  ADD KEY `fk_detail_produk` (`produk_id`);

--
-- Indexes for table `jurnal_keuangan`
--
ALTER TABLE `jurnal_keuangan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_jurnal_akun` (`kode_akun`),
  ADD KEY `fk_jurnal_pengguna` (`pengguna_id`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mutasi_bahan`
--
ALTER TABLE `mutasi_bahan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mutbahan_bahan` (`bahan_baku_id`),
  ADD KEY `fk_mutbahan_user` (`pengguna_id`);

--
-- Indexes for table `mutasi_stok`
--
ALTER TABLE `mutasi_stok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mutasi_produk` (`produk_id`),
  ADD KEY `fk_mutasi_pengguna` (`pengguna_id`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notif_user` (`pengguna_id`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kunci` (`kunci`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_pesanan` (`no_pesanan`),
  ADD KEY `fk_pesanan_pengguna` (`pengguna_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_produk` (`kode_produk`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_produk_kategori` (`kategori_id`);

--
-- Indexes for table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `promo_produk`
--
ALTER TABLE `promo_produk`
  ADD PRIMARY KEY (`promo_id`,`produk_id`),
  ADD KEY `fk_promoproduk_produk` (`produk_id`);

--
-- Indexes for table `retur_pesanan`
--
ALTER TABLE `retur_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `pengguna_id` (`pengguna_id`);

--
-- Indexes for table `tracking_pesanan`
--
ALTER TABLE `tracking_pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`);

--
-- Indexes for table `ulasan_produk`
--
ALTER TABLE `ulasan_produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ulasan_order_produk` (`pesanan_id`,`produk_id`),
  ADD KEY `fk_ulasan_produk` (`produk_id`),
  ADD KEY `fk_ulasan_pengguna` (`pengguna_id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wishlist` (`pengguna_id`,`produk_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `bom`
--
ALTER TABLE `bom`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `bom_detail`
--
ALTER TABLE `bom_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `bundle`
--
ALTER TABLE `bundle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bundle_detail`
--
ALTER TABLE `bundle_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `crm_interaksi`
--
ALTER TABLE `crm_interaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `jurnal_keuangan`
--
ALTER TABLE `jurnal_keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mutasi_bahan`
--
ALTER TABLE `mutasi_bahan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mutasi_stok`
--
ALTER TABLE `mutasi_stok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `promo`
--
ALTER TABLE `promo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `retur_pesanan`
--
ALTER TABLE `retur_pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tracking_pesanan`
--
ALTER TABLE `tracking_pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ulasan_produk`
--
ALTER TABLE `ulasan_produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artikel`
--
ALTER TABLE `artikel`
  ADD CONSTRAINT `fk_artikel_penulis` FOREIGN KEY (`penulis_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_artikel_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `bom_detail`
--
ALTER TABLE `bom_detail`
  ADD CONSTRAINT `fk_bomdetail_bahan` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bomdetail_bom` FOREIGN KEY (`bom_id`) REFERENCES `bom` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bundle_detail`
--
ALTER TABLE `bundle_detail`
  ADD CONSTRAINT `bundle_detail_ibfk_1` FOREIGN KEY (`bundle_id`) REFERENCES `bundle` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bundle_detail_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`);

--
-- Constraints for table `crm_interaksi`
--
ALTER TABLE `crm_interaksi`
  ADD CONSTRAINT `crm_interaksi_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `fk_detail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `jurnal_keuangan`
--
ALTER TABLE `jurnal_keuangan`
  ADD CONSTRAINT `fk_jurnal_akun` FOREIGN KEY (`kode_akun`) REFERENCES `akun_rekening` (`kode_akun`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_jurnal_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `mutasi_bahan`
--
ALTER TABLE `mutasi_bahan`
  ADD CONSTRAINT `fk_mutbahan_bahan` FOREIGN KEY (`bahan_baku_id`) REFERENCES `bahan_baku` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mutbahan_user` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `mutasi_stok`
--
ALTER TABLE `mutasi_stok`
  ADD CONSTRAINT `fk_mutasi_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mutasi_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `fk_pesanan_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `promo_produk`
--
ALTER TABLE `promo_produk`
  ADD CONSTRAINT `fk_promoproduk_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_promoproduk_promo` FOREIGN KEY (`promo_id`) REFERENCES `promo` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `retur_pesanan`
--
ALTER TABLE `retur_pesanan`
  ADD CONSTRAINT `retur_pesanan_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `retur_pesanan_ibfk_2` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tracking_pesanan`
--
ALTER TABLE `tracking_pesanan`
  ADD CONSTRAINT `tracking_pesanan_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ulasan_produk`
--
ALTER TABLE `ulasan_produk`
  ADD CONSTRAINT `fk_ulasan_pengguna` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`),
  ADD CONSTRAINT `fk_ulasan_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`),
  ADD CONSTRAINT `fk_ulasan_produk` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`);

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
