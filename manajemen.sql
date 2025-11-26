-- DROP existing (use with caution)
DROP DATABASE IF EXISTS manajemen_pisang;
CREATE DATABASE manajemen_pisang CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE manajemen_pisang;

DROP TABLE IF EXISTS users;


-- pedagang table with soft delete and unique email
CREATE TABLE pedagang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(255) NOT NULL,
  no_hp VARCHAR(50) DEFAULT NULL,
  email VARCHAR(255) DEFAULT NULL,
  alamat TEXT DEFAULT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  deleted_at DATETIME DEFAULT NULL,
  UNIQUE KEY ux_pedagang_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- lapak table (existing, but ensure it exists for FK)
CREATE TABLE lapak (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pedagang INT DEFAULT NULL,
  kode_lapak VARCHAR(100) DEFAULT NULL,
  lokasi VARCHAR(255) DEFAULT NULL,
  biaya_sewa DECIMAL(10,2) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- produk table (existing)
CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(255) NOT NULL,
  jenis VARCHAR(100) DEFAULT NULL,
  harga DECIMAL(12,2) DEFAULT 0,
  stok INT DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- transaksi and detail_transaksi simplified (existing)
CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pedagang INT DEFAULT NULL,
  id_lapak INT DEFAULT NULL,
  total DECIMAL(12,2) DEFAULT 0,
  keterangan TEXT DEFAULT NULL,
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE detail_transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_transaksi INT NOT NULL,
  id_produk INT NOT NULL,
  jumlah INT DEFAULT 0,
  harga DECIMAL(12,2) DEFAULT 0,
  subtotal DECIMAL(12,2) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Foreign keys
ALTER TABLE lapak
  ADD CONSTRAINT fk_lapak_pedagang FOREIGN KEY (id_pedagang) REFERENCES pedagang(id) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE transaksi
  ADD CONSTRAINT fk_transaksi_pedagang FOREIGN KEY (id_pedagang) REFERENCES pedagang(id) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT fk_transaksi_lapak FOREIGN KEY (id_lapak) REFERENCES lapak(id) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE detail_transaksi
  ADD CONSTRAINT fk_dt_transaksi FOREIGN KEY (id_transaksi) REFERENCES transaksi(id) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT fk_dt_produk FOREIGN KEY (id_produk) REFERENCES produk(id) ON DELETE RESTRICT ON UPDATE CASCADE;

-- Seed pedagang (10 rows) - includes some emails unique
INSERT INTO pedagang (nama, no_hp, email, alamat) VALUES
('Arman','081234567001','arman@example.com','Jl. Pisang 1'),
('Budi','081234567002','budi@example.com','Jl. Pisang 2'),
('Cici','081234567003','cici@example.com','Jl. Pisang 3'),
('Dedi','081234567004','dedi@example.com','Jl. Pisang 4'),
('Eka','081234567005','eka@example.com','Jl. Pisang 5'),
('Fajar','081234567006','fajar@example.com','Jl. Pisang 6'),
('Gina','081234567007','gina@example.com','Jl. Pisang 7'),
('Hadi','081234567008','hadi@example.com','Jl. Pisang 8'),
('Intan','081234567009','intan@example.com','Jl. Pisang 9'),
('Joko','081234567010','joko@example.com','Jl. Pisang 10');

-- Seed lapak (create 5 lapak, some with id_pedagang null)
INSERT INTO lapak (id_pedagang, kode_lapak, lokasi, biaya_sewa) VALUES
(1,'LKP-001','Blok A1',100000),
(2,'LKP-002','Blok A2',120000),
(3,'LKP-003','Blok B1',90000),
(NULL,'LKP-004','Blok C1',80000),
(4,'LKP-005','Blok D1',110000);

-- Seed produk
INSERT INTO produk (nama, jenis, harga, stok) VALUES
('Pisang Raja','Buah',5000,100),
('Pisang Ambon','Buah',6000,80),
('Keripik Pisang','Olahan',15000,50);

-- Seed transaksi (small)
INSERT INTO transaksi (id_pedagang, id_lapak, total, keterangan) VALUES
(1,1,0,'Transaksi A'),
(2,2,0,'Transaksi B');

show tables;