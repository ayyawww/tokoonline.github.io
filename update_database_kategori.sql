-- 1. Membuat tabel baru untuk kategori
CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Menambahkan beberapa contoh kategori (opsional, bisa Anda hapus atau ubah)
INSERT INTO `kategori` (`nama_kategori`) VALUES
('Pakaian'),
('Makanan'),
('Aksesoris'),
('Lain-lain');

-- 3. Mengubah tabel produk untuk menambahkan kolom id_kategori
ALTER TABLE `produk`
ADD COLUMN `id_kategori` INT(11) NULL DEFAULT NULL AFTER `harga`;

-- 4. Menambahkan foreign key constraint untuk menghubungkan produk dengan kategori
ALTER TABLE `produk`
ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori`(`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE;
