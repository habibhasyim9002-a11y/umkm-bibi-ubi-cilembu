-- Database: db_umkm_ubi_cilembu
-- UMKM UBI CILEMBU - Pusat Oleh-Oleh dan Produk Olahan Ubi Cilembu

CREATE DATABASE IF NOT EXISTS `db_umkm_ubi_cilembu`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_umkm_ubi_cilembu`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `detail_pesanan`;
DROP TABLE IF EXISTS `pesanan`;
DROP TABLE IF EXISTS `pelanggan`;
DROP TABLE IF EXISTS `produk`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- 1. Tabel Users (Admin)
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Kategori
CREATE TABLE `kategori` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Produk
CREATE TABLE `produk` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `kategori_id` INT NOT NULL,
  `nama_produk` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `stok` INT NOT NULL DEFAULT 0,
  `gambar` VARCHAR(255) NOT NULL DEFAULT 'ubi-panggang.jpg',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_produk_kategori` (`kategori_id`),
  KEY `idx_produk_nama` (`nama_produk`),
  CONSTRAINT `fk_produk_kategori`
    FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Pelanggan (mendukung akun user login & pemesan tamu)
CREATE TABLE `pelanggan` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(120) NOT NULL,
  `username` VARCHAR(50) NULL,
  `whatsapp` VARCHAR(25) NOT NULL,
  `alamat` TEXT NOT NULL,
  `password` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_pelanggan_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Pesanan
CREATE TABLE `pesanan` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `pelanggan_id` INT NOT NULL,
  `tanggal_pesanan` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_harga` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('Pending','Diproses','Selesai') NOT NULL DEFAULT 'Pending',
  `catatan` TEXT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pesanan_pelanggan` (`pelanggan_id`),
  KEY `idx_pesanan_status` (`status`),
  CONSTRAINT `fk_pesanan_pelanggan`
    FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Detail Pesanan
CREATE TABLE `detail_pesanan` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT NOT NULL,
  `produk_id` INT NOT NULL,
  `jumlah` INT NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL,
  `subtotal` DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_detail_pesanan` (`pesanan_id`),
  KEY `idx_detail_produk` (`produk_id`),
  CONSTRAINT `fk_detail_pesanan`
    FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `fk_detail_produk`
    FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- DATA CONTOH (SEED DATA)
-- ==========================================

-- Akun Demo Admin (username: admin, password: admin123)
INSERT INTO `users` (`id`, `nama`, `username`, `password`) VALUES
(1, 'Admin UMKM Cilembu', 'admin', '$2y$10$yOoWrbGpYocC6TIOMyfy.u50RNkuVAi40yKOJEjNn5a4uDAGxX6gy');

-- Kategori Produk
INSERT INTO `kategori` (`id`, `nama_kategori`, `deskripsi`) VALUES
(1, 'Ubi Cilembu Mentah', 'Ubi Cilembu segar pilihan langsung dari petani Desa Cilembu, Sumedang, siap panggang di rumah.'),
(2, 'Ubi Cilembu Panggang', 'Ubi Cilembu panggang oven hangat dengan lelehan madu karamel alami yang legit dan harum.'),
(3, 'Keripik Ubi Cilembu', 'Keripik renyah berbahan ubi Cilembu asli tanpa pemanis buatan, cocok untuk oleh-oleh keluarga.'),
(4, 'Stik Ubi', 'Stik ubi gurih-manis dengan tekstur renyah yang pas untuk camilan sehari-hari.'),
(5, 'Produk Olahan Ubi Lainnya', 'Aneka kue, brownies, dan olahan kreatif berbahan dasar Ubi Cilembu berkualitas tinggi.');

-- Produk Unggulan & Katalog
INSERT INTO `produk` (`id`, `kategori_id`, `nama_produk`, `deskripsi`, `harga`, `stok`, `gambar`) VALUES
(1, 2, 'Ubi Cilembu Panggang Madu Spesial (1 Kg)', 'Ubi Cilembu pilihan yang dipanggang perlahan selama 90 menit hingga mengeluarkan cairan madu karamel alami. Tekstur pulen, lembut, dan wangi khas.', 32000.00, 45, 'ubi-panggang.jpg'),
(2, 1, 'Ubi Cilembu Mentah Grade A (2 Kg)', 'Ubi Cilembu segar hasil panen terbaik dari lereng Cilembu Sumedang. Sudah melalui proses penyimpanan (curing) sehingga siap dipanggang dan berkaramel.', 38000.00, 60, 'ubi-mentah.jpg'),
(3, 3, 'Keripik Ubi Cilembu Madu Renyah (250g)', 'Irisan tipis ubi Cilembu yang digoreng higienis dengan teknik vakum agar warna cerah, super renyah, dan manis alami tetap terjaga.', 22000.00, 50, 'keripik-ubi.jpg'),
(4, 4, 'Stik Ubi Cilembu Original (200g)', 'Camilan stik ubi renyah dengan perpaduan rasa manis alami ubi dan gurih ringan. Dikemas dalam pouch kedap udara yang praktis dibawa bepergian.', 18000.00, 55, 'stik-ubi.jpg'),
(5, 5, 'Brownies Panggang Ubi Cilembu', 'Brownies lembut dengan campuran pasta Ubi Cilembu panggang dan cokelat premium. Menghasilkan tekstur fudgy dengan aroma ubi yang unik.', 45000.00, 20, 'olahan-ubi.jpg'),
(6, 2, 'Paket Oleh-Oleh Ubi Panggang Besek (1,5 Kg)', 'Kemasan besek bambu tradisional berisi ubi Cilembu panggang hangat pilihan, cocok sebagai buah tangan khas Sumedang untuk keluarga dan kerabat.', 48000.00, 30, 'ubi-panggang.jpg'),
(7, 1, 'Ubi Cilembu Mentah Ukuran Jumbo (3 Kg)', 'Ubi Cilembu mentah ukuran besar pilihan untuk kebutuhan rumah tangga, kafe, atau usaha kuliner. Manis alami dan tidak berserat.', 54000.00, 35, 'ubi-mentah.jpg'),
(8, 3, 'Keripik Ubi Cilembu Balado Manis (250g)', 'Perpaduan unik manisnya Ubi Cilembu dengan bumbu balado pedas-manis khas Nusantara. Renyah, gurih, dan bikin ketagihan.', 24000.00, 40, 'keripik-ubi.jpg');

-- Contoh Pelanggan (Akun Demo User: username: rina, password: user123)
INSERT INTO `pelanggan` (`id`, `nama`, `username`, `whatsapp`, `alamat`, `password`) VALUES
(1, 'Rina Kusuma', 'rina', '081234567890', 'Jl. Soekarno Hatta No. 124, Bandung, Jawa Barat', '$2y$10$TCKTSjBGVKx8tiR3PBwGz.R.NcKM..6XyZzx2ByvJROL0zdJ952WS'),
(2, 'Budi Santoso', NULL, '085678901234', 'Perumahan Griya Asri Blok C4 No. 8, Sumedang', NULL),
(3, 'Siti Aminah', NULL, '082198765432', 'Jl. Margonda Raya No. 45, Depok, Jawa Barat', NULL);

-- Contoh Pesanan
INSERT INTO `pesanan` (`id`, `pelanggan_id`, `tanggal_pesanan`, `total_harga`, `status`, `catatan`) VALUES
(1, 1, DATE_SUB(NOW(), INTERVAL 2 DAY), 86000.00, 'Selesai', 'Tolong pilih ubi yang ukuran sedang dan manis.'),
(2, 2, DATE_SUB(NOW(), INTERVAL 1 DAY), 60000.00, 'Diproses', 'Kirim sore sekitar pukul 16.00 WIB.'),
(3, 3, NOW(), 83000.00, 'Pending', 'Packing rapi pakai dus untuk oleh-oleh.');

-- Contoh Detail Pesanan
INSERT INTO `detail_pesanan` (`id`, `pesanan_id`, `produk_id`, `jumlah`, `harga`, `subtotal`) VALUES
(1, 1, 1, 2, 32000.00, 64000.00),
(2, 1, 3, 1, 22000.00, 22000.00),
(3, 2, 4, 2, 18000.00, 36000.00),
(4, 2, 8, 1, 24000.00, 24000.00),
(5, 3, 2, 1, 38000.00, 38000.00),
(6, 3, 5, 1, 45000.00, 45000.00);
