-- File: database.sql
-- Membuat database
CREATE DATABASE IF NOT EXISTS db_menu_makanan;
USE db_menu_makanan;

-- Membuat tabel menu
CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_makanan VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    kategori ENUM('Makanan Utama', 'Minuman', 'Snack', 'Dessert') DEFAULT 'Makanan Utama',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Menambahkan data contoh
INSERT INTO menu (nama_makanan, harga, kategori) VALUES
('Nasi Goreng Spesial', 25000, 'Makanan Utama'),
('Mie Goreng Jawa', 23000, 'Makanan Utama'),
('Ayam Bakar Madu', 30000, 'Makanan Utama'),
('Soto Ayam', 18000, 'Makanan Utama'),
('Es Teh Manis', 5000, 'Minuman'),
('Es Jeruk Peras', 12000, 'Minuman'),
('Jus Alpukat', 15000, 'Minuman'),
('Air Mineral', 4000, 'Minuman'),
('Pisang Goreng Crispy', 10000, 'Snack'),
('Kentang Goreng', 15000, 'Snack'),
('Tahu Crispy', 8000, 'Snack'),
('Es Campur', 18000, 'Dessert'),
('Puding Coklat', 12000, 'Dessert'),
('Es Krim Vanilla', 10000, 'Dessert');
