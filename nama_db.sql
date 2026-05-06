CREATE DATABASE perpustakaan_db;
USE perpustakaan_db;
 
CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Judul VARCHAR(150) NOT NULL,
    Pengarang VARCHAR(100) NOT NULL,
    Penerbit VARCHAR(100) NOT NULL,
    Tahun_terbit YEAR NOT NULL,
    Stok INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);