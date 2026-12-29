-- JUJUR MART – skema & data awal (MySQL / MariaDB)
-- Impor lewat HeidiSQL/phpMyAdmin (Laragon) atau: mysql -u root < database/schema.sql
CREATE DATABASE IF NOT EXISTS jujurmart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jujurmart;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(60) NOT NULL,
  role ENUM('admin','manager') NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL,
  category ENUM('Makanan','Minuman') NOT NULL,
  price INT UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  customer VARCHAR(60) NOT NULL,
  total INT UNSIGNED NOT NULL,
  status ENUM('Menunggu','Lunas') NOT NULL DEFAULT 'Menunggu',
  created_at DATETIME NOT NULL,
  paid_at DATETIME NULL,
  KEY idx_status (status),
  KEY idx_created (created_at)
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  name VARCHAR(60) NOT NULL,
  qty INT UNSIGNED NOT NULL,
  price INT UNSIGNED NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  attempted_at DATETIME NOT NULL,
  KEY idx_ip (ip, attempted_at)
);

-- Akun awal: admin / admin123 dan manager / manager123 (ganti lewat menu Pengaturan)
INSERT INTO users (username, name, role, password_hash) VALUES
  ('admin', 'Administrator', 'admin', '$2y$10$P3X8hcCDQqpM0VrM0/Zj7eJIhkd6SaigM4CbPiaWv7fb50rjOmuYy'),
  ('manager', 'Manager', 'manager', '$2y$10$QChiJbAH.wDWLCWcOwyhouGLMGb.ef/1BBTpyXpiwsLq/0ddSIhLq');

INSERT INTO products (name, category, price, stock) VALUES
  ('Nasi Goreng','Makanan',12000,25),
  ('Nasi Ayam Geprek','Makanan',14000,20),
  ('Nasi Telur','Makanan',9000,18),
  ('Nasi Kuning','Makanan',8000,15),
  ('Mie Goreng','Makanan',8000,30),
  ('Mie Rebus','Makanan',8000,30),
  ('Bakso','Makanan',10000,22),
  ('Mie Ayam','Makanan',11000,20),
  ('Soto Ayam','Makanan',11000,16),
  ('Roti Bakar','Makanan',7000,20),
  ('Sandwich Telur','Makanan',8000,12),
  ('Sosis Bakar','Makanan',5000,40),
  ('Kentang Goreng','Makanan',8000,25),
  ('Risol','Makanan',2500,50),
  ('Gorengan','Makanan',1500,80),
  ('Siomay','Makanan',10000,18),
  ('Air Mineral','Minuman',4000,60),
  ('Es Teh Manis','Minuman',4000,50),
  ('Teh Hangat','Minuman',3000,40),
  ('Es Jeruk','Minuman',5000,35),
  ('Jeruk Hangat','Minuman',4500,30),
  ('Es Kopi Susu','Minuman',8000,28),
  ('Kopi Hitam','Minuman',4000,30),
  ('Susu Cokelat','Minuman',6000,24),
  ('Teh Tarik','Minuman',6000,22),
  ('Pop Ice Cokelat','Minuman',5000,30),
  ('Pop Ice Stroberi','Minuman',5000,3),
  ('Jus Alpukat','Minuman',10000,14);
