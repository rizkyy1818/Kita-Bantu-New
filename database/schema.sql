-- ========================
-- RESET DATABASE
-- ========================
DROP DATABASE IF EXISTS donasi_app;
CREATE DATABASE donasi_app;
USE donasi_app;

-- ========================
-- TABEL USER
-- ========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(200) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(250) NOT NULL,
    tanggal_lahir DATE,
    bio TEXT,
    file_foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========================
-- TABEL KATEGORI
-- ========================
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(200) NOT NULL,
    icon VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========================
-- TABEL POST
-- ========================
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(250) NOT NULL,
    nominal DECIMAL(15,2),
    deskripsi TEXT,
    foto VARCHAR(255),
    tanggal DATE,
    status ENUM('aktif','nonaktif','pending') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ========================
-- TABEL DONASI
-- ========================
CREATE TABLE donasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_donatur VARCHAR(150) NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    tanggal_donasi DATETIME NOT NULL,
    doa TEXT,
    no_wa VARCHAR(20),
    email VARCHAR(150),
    metode_pembayaran VARCHAR(50),
    status ENUM('pending','success','failed') DEFAULT 'pending',
    id_order VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by INT NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
