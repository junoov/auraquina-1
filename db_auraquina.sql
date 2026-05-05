-- ============================================================
-- DATABASE: db_auraquina
-- E-Commerce Fashion (Dress, Gamis, Abaya, Tunik)
-- ============================================================

-- Buat database dan gunakan
CREATE DATABASE IF NOT EXISTS `db_auraquina`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_auraquina`;

-- ============================================================
-- TABEL 1: pelanggan (Registrasi & Login)
-- ============================================================
CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pelanggan_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABEL 2: products (Data Produk)
-- ============================================================
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(200) NOT NULL,
  `kategori` VARCHAR(50) DEFAULT NULL,
  `price` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `stock` INT(11) NOT NULL DEFAULT 0,
  `description` TEXT DEFAULT NULL,
  `image_url` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- TABEL 3: product_images (Galeri Gambar Produk)
-- ============================================================
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `product_id` INT(11) NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_product_images_product_id` (`product_id`),
  CONSTRAINT `fk_product_images_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABEL 4: orders (Data Pesanan)
-- ============================================================
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `customer_id` INT(11) DEFAULT NULL,
  `nama_penerima` VARCHAR(100) NOT NULL,
  `total_bayar` DECIMAL(12,2) NOT NULL DEFAULT 0,
  `detail_produk` TEXT DEFAULT NULL,
  `status_order` VARCHAR(20) NOT NULL DEFAULT 'Pending',
  `tanggal_order` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_orders_customer_id` (`customer_id`),
  CONSTRAINT `fk_orders_pelanggan`
    FOREIGN KEY (`customer_id`) REFERENCES `pelanggan` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- VIEW: customers (Alias untuk tabel pelanggan)
-- Digunakan oleh admin_dashboard.php: SELECT COUNT(*) FROM customers
-- ============================================================
CREATE OR REPLACE VIEW `customers` AS
  SELECT 
    `id`,
    `nama` AS `name`,
    `email`,
    `created_at`
  FROM `pelanggan`;

-- ============================================================
-- DATA CONTOH: Produk
-- ============================================================
INSERT INTO `products` (`name`, `kategori`, `price`, `stock`, `description`, `image_url`) VALUES
('Bryna Dress', 'Dress', 350000, 25, 'Dress elegan dengan potongan A-line yang memukau. Bahan premium crinkle airflow yang ringan dan nyaman dipakai seharian. Cocok untuk acara formal maupun casual.', 'bryna1.jpg'),
('Zahra Gamis', 'Gamis', 420000, 20, 'Gamis modern dengan detail renda yang halus di bagian manset dan bawah. Bahan wolfis premium grade A yang jatuh dengan sempurna. Dilengkapi tali pinggang untuk siluet yang lebih feminin.', 'dress1.jpg'),
('Alya Abaya', 'Abaya', 550000, 15, 'Abaya premium dengan bordir tangan khas Timur Tengah. Bahan jetblack yang mewah dengan sentuhan mutiara di bagian depan. Tampil anggun dalam setiap langkah.', 'bryna2.jpg'),
('Kirana Tunik', 'Tunik', 280000, 30, 'Tunik casual dengan motif floral yang cantik. Bahan rayon premium yang adem dan tidak mudah kusut. Bisa dipadukan dengan celana atau rok untuk tampilan yang versatile.', 'dress2.jpg'),
('Saffira Dress', 'Dress', 480000, 18, 'Dress pesta mewah dengan detail payet halus di bagian dada. Bahan satin silk premium yang berkilau elegan. Pilihan sempurna untuk momen-momen istimewa.', 'bryna3.jpg'),
('Nabila Gamis', 'Gamis', 390000, 22, 'Gamis daily wear yang simpel namun tetap syari. Bahan crinkle airflow yang tidak perlu disetrika. Tersedia dalam berbagai warna pastel yang lembut.', 'dress3.jpg'),
('Rania Abaya', 'Abaya', 620000, 12, 'Abaya eksklusif dengan detail sulam benang emas. Bahan nidha imported yang ringan dan tidak menerawang. Cocok untuk acara pengajian, arisan, atau walimah.', 'bryna4.jpg'),
('Dara Tunik', 'Tunik', 310000, 28, 'Tunik modern dengan cutting asymmetric yang unik. Bahan cotton combed 30s yang lembut di kulit. Tampil stylish dan tetap nyaman beraktivitas.', 'bryna5.jpg');

-- ============================================================
-- DATA CONTOH: Galeri Gambar Produk
-- ============================================================
INSERT INTO `product_images` (`product_id`, `image_url`) VALUES
(1, 'bryna1.jpg'),
(1, 'bryna6.jpg'),
(1, 'bryna7.jpg'),
(2, 'dress1.jpg'),
(2, 'dress2.jpg'),
(3, 'bryna2.jpg'),
(3, 'bryna8.jpg'),
(4, 'dress2.jpg'),
(5, 'bryna3.jpg'),
(5, 'bryna9.jpg'),
(6, 'dress3.jpg'),
(7, 'bryna4.jpg'),
(7, 'bryna10.jpg'),
(8, 'bryna5.jpg');

-- ============================================================
-- DATA CONTOH: Pelanggan (Password: "password123")
-- ============================================================
INSERT INTO `pelanggan` (`nama`, `email`, `password`) VALUES
('Aisyah Putri', 'aisyah@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================================
-- SELESAI!
-- Untuk mengimpor, jalankan di phpMyAdmin atau terminal:
--   mysql -u root -p < db_auraquina.sql
-- ============================================================
