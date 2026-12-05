# Lab10Web — Praktikum 10: PHP OOP dan Framework Modular

| Identitas | Keterangan |
| :--- | :--- |
| **Nama** | Satrio Erlangga |
| **NIM** | 312510006 |
| **Kelas** | *[Isi Kelas Anda, misal: TI.25.A.1]* |
| **Program Studi** | Teknik Informatika |
| **Mata Kuliah** | Pemrograman Web |
| **Dosen Pengampu** | *[Isi Nama Dosen Pengampu]* |

---

Repository ini berisi hasil praktikum Pemrograman Web **Praktikum 10: PHP OOP dan Framework Modular**, yang mencakup penerapan konsep dasar Object-Oriented Programming (Class, Object, Property, Method, Constructor, Visibility), pembuatan Class Library (`Form` dan `Database` berbasis Prepared Statement), serta integrasi aplikasi CRUD Artikel ke dalam struktur framework modular dengan Front Controller, Whitelist Routing, Template, dan URL Rewrite (`.htaccess`).

## 1. Deskripsi Project

Project ini dibangun untuk menerapkan arsitektur modular berbasis OOP pada PHP. Aplikasi memisahkan tanggung jawab setiap komponen secara jelas:

* **Class Library (`class/`)**: Menyediakan class `Form` dinamis (mendukung `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, `date`, atribut `required`, dan *default value*) serta class `Database` yang menggunakan MySQLi *prepared statement* untuk mencegah SQL Injection.
* **Front Controller & Router (`index.php`)**: Menjadi gerbang utama aplikasi yang memproses URL menggunakan *whitelist routing* dan menampilkan halaman **404** untuk route yang tidak terdaftar.
* **Template (`template/`)**: Menyediakan komponen layout bersama (`header.php`, `sidebar.php`, `footer.php`).
* **Modul Fitur (`module/artikel/`)**: Mengelola operasi CRUD (Create, Read, Update, Delete) data artikel.

## 2. Kebutuhan Perangkat

* **Web Server & PHP**: XAMPP / Laragon (PHP 8.x & Apache dengan `mod_rewrite` aktif)
* **Database**: MySQL / MariaDB
* **Code Editor**: Visual Studio Code
* **Browser**: Google Chrome / Microsoft Edge / Firefox

## 3. Instalasi

1. Clone atau salin repository ini ke dalam folder docroot web server (misalnya `C:\xampp\htdocs\lab10_php_oop`).
2. Pastikan modul `mod_rewrite` pada Apache aktif dan `AllowOverride All` diizinkan agar file `.htaccess` dapat berjalan.
3. Jalankan service **Apache** dan **MySQL** melalui XAMPP Control Panel.
4. Import atau jalankan query SQL untuk membuat database dan tabel (lihat bagian **Konfigurasi Database**).
5. Buka browser dan akses `http://localhost/lab10_php_oop/artikel/index`.

## 4. Konfigurasi Database

### A. Membuat Database dan Tabel

Buka **phpMyAdmin**, lalu jalankan query berikut:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

-- Tabel untuk Latihan 3
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Tabel untuk Tugas Integrasi CRUD Modular
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATE NOT NULL
);

INSERT INTO artikel (judul, kategori, isi, tanggal) VALUES
('Pengenalan PHP OOP', 'Pemrograman', 'Belajar konsep class, object, dan visibility pada PHP.', CURDATE()),
('Framework Modular', 'Web Dev', 'Membangun routing whitelist dan template terpisah.', CURDATE());
```

### B. Pengaturan Koneksi (`config.php`)

Sesuaikan kredensial database lokal pada file `config.php`:

```php
<?php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

## 5. Struktur Folder

```text
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── mobil.php                  # Praktik 2.2 (Class Mobil)
├── mahasiswa.php              # Latihan 1 (Class Mahasiswa)
├── class/
│   ├── Database.php           # Class Database (MySQLi + Prepared Statement)
│   └── Form.php               # Class Form Dinamis
├── module/
│   └── artikel/
│       ├── index.php          # Daftar Artikel (Read)
│       ├── tambah.php         # Tambah Artikel (Create)
│       ├── ubah.php           # Ubah Artikel (Update)
│       └── hapus.php          # Hapus Artikel (Delete)
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
└── screenshots/               # Dokumentasi hasil pengujian
```

## 6. Daftar Route

Seluruh request diarahkan melalui `.htaccess` ke `index.php` dan divalidasi menggunakan *whitelist route*:

| URL Path | Route Key | File Tujuan | Fungsi |
| :--- | :--- | :--- | :--- |
| `/lab10_php_oop/artikel/index` | `artikel/index` | `module/artikel/index.php` | Menampilkan daftar artikel (Read) |
| `/lab10_php_oop/artikel/tambah` | `artikel/tambah` | `module/artikel/tambah.php` | Menampilkan & memproses form tambah artikel (Create) |
| `/lab10_php_oop/artikel/ubah?id={id}` | `artikel/ubah` | `module/artikel/ubah.php` | Menampilkan & memproses form ubah artikel (Update) |
| `/lab10_php_oop/artikel/hapus?id={id}` | `artikel/hapus` | `module/artikel/hapus.php` | Menghapus artikel berdasarkan ID (Delete) |
| `/lab10_php_oop/admin/rahasia` | *(tidak terdaftar)* | *HTTP 404* | Pengujian keamanan whitelist routing |

## 7. Langkah Pengujian

1. **Pengujian OOP Dasar**:
   * Buka `http://localhost/lab10_php_oop/mobil.php` untuk memastikan method `gantiWarna()` hanya mengubah object `$mobilA`.
   * Buka `http://localhost/lab10_php_oop/mahasiswa.php` untuk memastikan 3 object `Mahasiswa` bersifat independen.
2. **Pengujian Routing & Template**:
   * Buka `http://localhost/lab10_php_oop/artikel/index` dan pastikan layout header, sidebar, konten, dan footer tampil rapi tanpa menuliskan `index.php` di URL.
   * Buka `http://localhost/lab10_php_oop/admin/rahasia` dan pastikan muncul pesan **404 - Modul atau halaman tidak ditemukan**.
3. **Pengujian CRUD Artikel**:
   * **Create**: Klik menu **Tambah Artikel**, isi seluruh field pada form OOP, lalu klik **Simpan Artikel**.
   * **Read**: Kembali ke **Daftar Artikel** dan pastikan data baru tampil di tabel.
   * **Update**: Klik tombol **Ubah** pada salah satu baris, ubah isi data, lalu klik **Update Artikel**.
   * **Delete**: Klik tombol **Hapus**, konfirmasi dialog, dan pastikan data terhapus dari tabel.

## 8. Dokumentasi Screenshot

### 1. Praktik Class Mobil & Latihan 1 (Class Mahasiswa)
![Class Mobil](screenshots/01_class_mobil.png)
![Latihan 1 Mahasiswa](screenshots/02_latihan1_mahasiswa.png)

### 2. Class Form & Penggunaannya
![Class Form](screenshots/03_class_form.png)
![Penggunaan Form](screenshots/04_penggunaan_form.png)

### 3. Koneksi Database & Struktur Direktori
![Koneksi Database](screenshots/05_koneksi_database.png)
![Struktur Direktori](screenshots/06_struktur_direktori.png)

### 4. Template Layout & Routing 404
![Template Layout](screenshots/07_template_layout.png)
![Routing 404](screenshots/08_routing_404.png)

### 5. Hasil Pengujian CRUD Artikel
* **Read (Daftar Artikel)**
  ![CRUD Read](screenshots/09_crud_read.png)

* **Create (Tambah Artikel)**
  ![CRUD Create](screenshots/10_crud_create.png)

* **Update (Ubah Artikel)**
  ![CRUD Update](screenshots/11_crud_update.png)

* **Delete (Hapus Artikel)**
  ![CRUD Delete](screenshots/12_crud_delete.png)

## 9. Kendala dan Solusi

| No | Kendala yang Dihadapi | Solusi yang Dilakukan |
| :---: | :--- | :--- |
| 1 | URL tanpa `index.php` (seperti `/artikel/index`) menghasilkan error *404 Not Found* dari Apache. | Memastikan `RewriteBase /lab10_php_oop/` pada `.htaccess` sudah sesuai dengan nama folder di `htdocs`, serta memastikan `mod_rewrite` aktif pada konfigurasi Apache. |
| 2 | Error *Cannot modify header information - headers already sent* saat melakukan redirect setelah proses hapus data. | Menjalankan route `artikel/hapus` pada `index.php` sebelum `template/header.php` dimuat agar `header("Location: ...")` dapat dieksekusi sebelum ada output HTML. |
| 3 | Nilai lama pada form **Ubah Artikel** tidak otomatis terisi pada input `select` dan `textarea`. | Menambahkan parameter `$value` pada method `addField()` di `class/Form.php` agar atribut `selected` dan isi `textarea` terisi otomatis sesuai data dari database. |
