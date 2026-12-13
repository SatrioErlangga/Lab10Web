-- =================================================================
-- SQL Setup & Migrasi Database Praktikum 10 & 11
-- Database: latihan_oop
-- =================================================================

CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

-- 1. Tabel users (Praktikum 10 + Kolom password_hash & role Praktikum 11)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

-- Jika tabel users sudah ada dari Praktikum 10 (dan belum ada kolom password_hash & role),
-- kosongkan dulu jika perlu lalu jalankan perintah ALTER TABLE di bawah ini:
-- ALTER TABLE users
--     ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--     ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2. Tabel kategori (Praktikum 10 Pengayaan)
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    deskripsi TEXT
);

INSERT IGNORE INTO kategori (nama_kategori, deskripsi) VALUES
('Pemrograman', 'Artikel seputar bahasa pemrograman dan OOP'),
('Web Dev', 'Pengembangan aplikasi web dan framework'),
('Jaringan', 'Konfigurasi jaringan dan server');

-- 3. Tabel artikel (Praktikum 10 Integrasi & Pengayaan)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Draft',
    tag VARCHAR(200) DEFAULT '',
    tanggal DATE NOT NULL,
    isi TEXT NOT NULL
);

INSERT INTO artikel (judul, kategori, status, tag, tanggal, isi) VALUES
('Pengenalan PHP OOP', 'Pemrograman', 'Publish', 'PHP, OOP', CURDATE(), 'Belajar konsep class, object, dan visibility pada PHP.'),
('Framework Modular', 'Web Dev', 'Publish', 'PHP, Routing', CURDATE(), 'Membangun routing whitelist dan template terpisah.');

-- =================================================================
-- 4. Cara Mengubah Role Akun Uji Menjadi Admin (Pengayaan 12.2)
-- Daftarkan akun melalui /lab10_php_oop/auth/register terlebih dahulu
-- (misalnya dengan email admin@example.com), lalu jalankan query ini:
-- =================================================================
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
