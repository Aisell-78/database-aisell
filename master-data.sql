-- SQL Data Script for Practice
-- This script sets up the database and populates it with sample data

-- Create and Use Database
DROP DATABASE IF EXISTS toko_buku_db;
CREATE DATABASE toko_buku_db;
USE toko_buku_db;

-- Create Tables
CREATE TABLE penulis (
    id_penulis INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    asal_negara VARCHAR(50)
);

CREATE TABLE buku (
    id_buku INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(150) NOT NULL,
    harga INT,
    stok INT DEFAULT 0,
    id_penulis INT,
    FOREIGN KEY (id_penulis) REFERENCES penulis(id_penulis)
);

-- 3. Membuat Tabel Anggota
CREATE TABLE anggota (
    id_anggota INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    tanggal_daftar DATE,
    status ENUM('Aktif', 'Non-Aktif') DEFAULT 'Aktif'
);

-- 4. Membuat Tabel Peminjaman (Relasi Many-to-Many)
CREATE TABLE peminjaman (
    id_pinjam INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT,
    id_buku INT,
    tanggal_pinjam DATE,
    tanggal_kembali DATE,
    status ENUM('Dipinjam', 'Kembali') DEFAULT 'Dipinjam',
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota),
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku)
);

-- Insert Sample Data for Penulis
INSERT INTO penulis (nama, asal_negara) VALUES
('Tere Liye', 'Indonesia'),
('Dee Lestari', 'Indonesia'),
('J.K. Rowling', 'Inggris'),
('Andrea Hirata', 'Indonesia'),
('Raditya Dika', 'Indonesia'),
('Fiersa Besari', 'Indonesia');

-- Insert Sample Data for Buku
-- Data is designed to test search, filtering, and sorting queries
INSERT INTO buku (judul, harga, stok, id_penulis) VALUES
('Hujan', 85000, 10, 1),
('Pulang', 75000, 5, 1),
('Bumi', 95000, 15, 1),
('Perahu Kertas', 95000, 12, 2),
('Filosofi Kopi', 80000, 0, 2),
('Harry Potter and the Philosopher\'s Stone', 150000, 8, 3),
('Harry Potter and the Chamber of Secrets', 155000, 0, 3),
('Harry Potter and the Prisoner of Azkaban', 160000, 10, 3),
('Laskar Pelangi', 89000, 20, 4),
('Sang Pemimpi', 87000, 15, 4),
('Koala Kumal', 65000, 3, 5),
('Kambing Jantan', 60000, 0, 5),
('Garis Waktu', 78000, 25, 6),
('Konspirasi Alam Semesta', 82000, 7, 6);

-- Insert Sample Data for Anggota
INSERT INTO anggota (nama, email, tanggal_daftar, status) VALUES
('Andi Pratama', 'andi@gmail.com', '2023-01-15', 'Aktif'),
('Siti Aminah', 'siti@yahoo.com', '2023-02-20', 'Aktif'),
('Budi Cahyono', 'budi.c@gmail.com', '2023-03-05', 'Non-Aktif'),
('Dewi Lestari', 'dewi.l@gmail.com', '2023-04-10', 'Aktif'),
('Eko Prasetyo', 'eko.p@gmail.com', '2023-05-25', 'Aktif');

-- Insert Sample Data for Peminjaman
INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) VALUES
(1, 1, '2023-06-01', '2023-06-08', 'Kembali'),
(1, 6, '2023-06-15', NULL, 'Dipinjam'),
(2, 4, '2023-06-10', '2023-06-17', 'Kembali'),
(4, 9, '2023-06-20', NULL, 'Dipinjam'),
(5, 13, '2023-06-22', NULL, 'Dipinjam');
