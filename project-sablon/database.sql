CREATE DATABASE IF NOT EXISTS db_sablon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_sablon;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  nama_produk VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  harga DECIMAL(12,2) NOT NULL DEFAULT 0,
  gambar VARCHAR(255) NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_produk_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

INSERT IGNORE INTO kategori (id, nama_kategori) VALUES
(1, 'Jersey'), (2, 'Kaos');

INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 2, 'Kaos Custom Cahaya Akbar', 'Kaos hitam custom dengan desain Cahaya Akbar pada bagian belakang dan detail logo di bagian depan.', 85000, 'kaos-cahaya-akbar.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Kaos Custom Cahaya Akbar');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 2, 'Kaos Custom Sabar Seperti Ibu', 'Kaos hitam custom dengan desain tulisan Sabar Seperti Ibu dan Kuat Seperti Ayah.', 85000, 'kaos-sabar-seperti-ibu.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Kaos Custom Sabar Seperti Ibu');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 2, 'Kaos Custom For Life Photo', 'Kaos hitam custom dengan desain tipografi For Life dan tema fotografi.', 85000, 'kaos-for-life-photo.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Kaos Custom For Life Photo');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 2, 'Kaos Custom Flores', 'Kaos putih custom dengan desain Flores berwarna oranye dan kuning.', 85000, 'kaos-flores.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Kaos Custom Flores');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 2, 'Kaos Custom Lowotina', 'Kaos putih custom dengan desain tulisan khas Lowotina.', 85000, 'kaos-lowotina.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Kaos Custom Lowotina');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 2, 'Kaos Custom Timur Kental', 'Kaos hitam custom dengan ilustrasi dan tulisan Timur Kental.', 85000, 'kaos-timur-kental.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Kaos Custom Timur Kental');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 1, 'Jersey Custom RT 16 Multicolor', 'Jersey olahraga custom warna-warni dengan nomor dan identitas tim.', 125000, 'jersey-rt16-multicolor.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Jersey Custom RT 16 Multicolor');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 1, 'Jersey Custom RT 16 Biru', 'Jersey olahraga custom dominan biru dan kuning lengkap dengan celana.', 125000, 'jersey-rt16-biru.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Jersey Custom RT 16 Biru');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 1, 'Jersey Custom RT 06 Ungu Pink', 'Jersey olahraga custom dengan kombinasi warna ungu dan pink.', 125000, 'jersey-rt06-ungu-pink.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Jersey Custom RT 06 Ungu Pink');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 1, 'Jersey Custom RT 06 Pink', 'Jersey olahraga custom dominan pink dengan celana senada.', 125000, 'jersey-rt06-pink.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Jersey Custom RT 06 Pink');
INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, gambar) SELECT 1, 'Jersey Custom RT 06 Ungu', 'Jersey olahraga custom dominan hitam dan ungu dengan celana hitam.', 125000, 'jersey-rt06-ungu.webp' WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama_produk = 'Jersey Custom RT 06 Ungu');
