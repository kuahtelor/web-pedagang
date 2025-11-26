USE manajemen_pisang;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    role ENUM('Admin', 'pedagang', 'pelanggan') NOT NULL, -- Sesuaikan role
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh akun awal:
INSERT INTO users (username, password, nama_lengkap, role)
VALUES
('adminn1', '$2y$10$eImiTXuWVxfM37uY4JANjQ==', 'Administrator', 'Admin'), -- Password: admin123
('manager1', '$2y$10$eImiTXuWVxfM37uY4JANjQ==', 'Manager User', 'pedagang'), -- Password: manager123
('staff1', '$2y$10$eImiTXuWVxfM37uY4JANjQ==', 'Staff User', 'pelanggan'); -- Password: staff123

