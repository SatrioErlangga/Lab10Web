-- Jalankan file ini di phpMyAdmin (database latihan_oop) jika tabel users sudah ada dari Praktikum 11
-- dan Anda hanya ingin menambahkan data uji artikel (15 baris) untuk pengujian Pagination AJAX Praktikum 13.

USE latihan_oop;

INSERT IGNORE INTO kategori (nama_kategori, deskripsi) VALUES
('API', 'Integrasi REST API, JSON, dan Fetch/AJAX'),
('Testing', 'Pengujian fungsional, debugging, performa, dan usability');

INSERT INTO artikel (judul, kategori, status, tag, tanggal, isi) VALUES
('Keamanan Prepared Statement', 'Pemrograman', 'Publish', 'MySQL, Security', CURDATE(), 'Mencegah serangan SQL Injection menggunakan prepared statement MySQLi pada seluruh query input.'),
('Autentikasi dan Password Hash', 'Web Dev', 'Publish', 'Auth, Security', CURDATE(), 'Menyimpan kata sandi secara aman menggunakan password_hash() dan memverifikasinya dengan password_verify().'),
('Manajemen Sesi dan Cookie PHP', 'Web Dev', 'Publish', 'Session, Auth', CURDATE(), 'Mengelola sesi pengguna dengan session_start(), session_regenerate_id(true), dan logout bersih.'),
('Role-Based Access Control', 'Web Dev', 'Publish', 'RBAC, Auth', CURDATE(), 'Membatasi akses halaman admin di sisi server menggunakan Auth::requireRole() dengan status 403 Forbidden.'),
('Dasar REST API dan JSON', 'API', 'Publish', 'REST, JSON', CURDATE(), 'Merancang endpoint API berbasis resource dengan format pertukaran data JSON dan status HTTP standar.'),
('Fetch API dan AJAX Modern', 'API', 'Publish', 'Fetch, JavaScript', CURDATE(), 'Mengambil dan mengirim data asynchronous ke server tanpa memuat ulang seluruh halaman web.'),
('Penanganan Error HTTP pada API', 'API', 'Publish', 'HTTP, Debugging', CURDATE(), 'Membedakan kode status 200, 201, 400, 401, 403, 404, 405, dan 500 pada respons JSON.'),
('Menyusun Test Case Fungsional', 'Testing', 'Publish', 'QA, Testing', CURDATE(), 'Merancang skenario pengujian TC-01 hingga TC-10 lengkap dengan hasil yang diharapkan dan hasil aktual.'),
('Debugging dengan Chrome DevTools', 'Testing', 'Publish', 'DevTools, Debug', CURDATE(), 'Memeriksa tab Console dan Network untuk menelusuri kesalahan JavaScript, status HTTP, dan payload JSON.'),
('Audit Performa Web dengan Lighthouse', 'Testing', 'Publish', 'Performance, Audit', CURDATE(), 'Mengukur jumlah request, ukuran transfer, waktu muat, dan skor Performance menggunakan Lighthouse.'),
('Evaluasi Usability Berbasis Skenario', 'Testing', 'Publish', 'Usability, UX', CURDATE(), 'Mengamati efektivitas, efisiensi waktu, dan umpan balik responden saat menyelesaikan tugas utama aplikasi.'),
('Pagination SQL dengan LIMIT dan OFFSET', 'Web Dev', 'Publish', 'SQL, Pagination', CURDATE(), 'Membatasi jumlah record per halaman di sisi server untuk mengurangi beban transfer data dan mempercepat render.'),
('Pencarian Real-Time dengan Debounce', 'API', 'Publish', 'AJAX, Debounce', CURDATE(), 'Menunda request pencarian 350ms saat pengguna mengetik agar tidak membanjiri server dengan request berlebihan.');
