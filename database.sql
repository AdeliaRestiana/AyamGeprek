-- Skema Database ayam_geprek

CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `role` varchar(20) DEFAULT 'admin',
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admin` (`username`, `password`, `nama_lengkap`) VALUES
('admin', '21232f297a57a5a743894a0e4a801fc3', 'Administrator'); -- password: admin

CREATE TABLE IF NOT EXISTS `customer` (
  `id_customer` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `alamat` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_customer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(50) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `kategori` (`nama_kategori`) VALUES
('Ayam Geprek'),
('Nasi Ayam Goreng'),
('Nasi Ayam Bakar'),
('Nasi Lele Goreng'),
('Snack'),
('Dimsum'),
('Minuman');

CREATE TABLE IF NOT EXISTS `produk` (
  `id_produk` int(11) NOT NULL AUTO_INCREMENT,
  `id_kategori` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int(11) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT 0.0,
  PRIMARY KEY (`id_produk`),
  KEY `id_kategori` (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `produk` (`id_kategori`, `nama_produk`, `deskripsi`, `harga`, `gambar`) VALUES
(1, 'Paket Geprek Maseko', 'Nasi putih + Ayam Geprek Crispy dengan pilihan level sambal + Es Teh.', 20000, 'default.jpg'),
(7, 'Es Teh Manis', 'Teh manis dingin menyegarkan.', 5000, 'default.jpg');

CREATE TABLE IF NOT EXISTS `topping` (
  `id_topping` int(11) NOT NULL AUTO_INCREMENT,
  `nama_topping` varchar(50) NOT NULL,
  `harga_topping` int(11) NOT NULL,
  PRIMARY KEY (`id_topping`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `topping` (`nama_topping`, `harga_topping`) VALUES
('Keju', 4000),
('Mozarella', 6000),
('Telur', 4000),
('Sosis', 4000),
('Sambal Ekstra', 3000),
('Saus Mentai', 5000);

CREATE TABLE IF NOT EXISTS `keranjang` (
  `id_keranjang` int(11) NOT NULL AUTO_INCREMENT,
  `id_customer` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `level_sambal` int(11) DEFAULT NULL,
  `id_topping` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_keranjang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan` int(11) NOT NULL AUTO_INCREMENT,
  `id_customer` int(11) NOT NULL,
  `tgl_pesan` datetime NOT NULL,
  `total_harga` int(11) NOT NULL,
  `status_pesanan` varchar(50) NOT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `catatan` text DEFAULT NULL,
  `alamat_pengiriman` text NOT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `jarak` decimal(10,2) DEFAULT NULL,
  `estimasi_waktu` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `detail_pesanan` (
  `id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `level_sambal` int(11) DEFAULT NULL,
  `id_topping` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `id_pesanan` (`id_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `jumlah_bayar` int(11) NOT NULL,
  `tgl_bayar` datetime NOT NULL,
  `bukti_transfer` varchar(255) NOT NULL,
  `status_pembayaran` varchar(50) NOT NULL,
  PRIMARY KEY (`id_pembayaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tracking_pesanan` (
  `id_tracking` int(11) NOT NULL AUTO_INCREMENT,
  `id_pesanan` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `tgl_update` datetime NOT NULL,
  `keterangan` text DEFAULT NULL,
  PRIMARY KEY (`id_tracking`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `catering` (
  `id_catering` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pemesan` varchar(100) NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `tgl_acara` date NOT NULL,
  `jenis_acara` varchar(50) NOT NULL,
  `jumlah_porsi` int(11) NOT NULL,
  `catatan_tambahan` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Menunggu Konfirmasi',
  PRIMARY KEY (`id_catering`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `inventori` (
  `id_inventori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_bahan` varchar(100) NOT NULL,
  `stok_tersedia` int(11) NOT NULL,
  `stok_masuk` int(11) DEFAULT 0,
  `stok_keluar` int(11) DEFAULT 0,
  `status_stok` varchar(20) NOT NULL,
  `tgl_update` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_inventori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `inventori` (`nama_bahan`, `stok_tersedia`, `status_stok`) VALUES
('Ayam Potong', 100, 'Aman'),
('Beras', 50, 'Aman'),
('Cabai Rawit', 5, 'Kritis');

CREATE TABLE IF NOT EXISTS `promo` (
  `id_promo` int(11) NOT NULL AUTO_INCREMENT,
  `judul_promo` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `jenis_promo` varchar(50) NOT NULL,
  `diskon` int(11) NOT NULL,
  `warna_banner` varchar(20) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` varchar(20) DEFAULT 'Aktif',
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id_promo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE IF NOT EXISTS `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_favorit` (`customer_id`, `product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  `updated_at` timestamp DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_review` (`order_id`, `product_id`, `customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE tracking_pesanan ADD COLUMN IF NOT EXISTS is_read TINYINT(1) DEFAULT 0 AFTER keterangan;
