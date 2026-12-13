# Praktikum 11: Autentikasi dan Manajemen Sesi PHP (Integrasi Base Project Praktikum 10)

| Identitas | Keterangan |
|---|---|
| **Nama** | Satrio Erlangga |
| **NIM** | 312510006 |
| **Kelas** | TI.25.C / I253E |
| **Mata Kuliah** | Pemrograman Web |
| **Program Studi** | S1 Teknik Informatika — Universitas Pelita Bangsa |
| **Dosen Pengampu** | Agung Nugroho, S.Kom., M.Kom. |

---

## 1. Deskripsi Project
Project ini melanjutkan base project **Praktikum 10 (PHP OOP & Framework Modular)** dengan menambahkan fitur **Autentikasi, Manajemen Sesi, dan Hak Akses (Role-Based Access Control)** meliputi registrasi pengguna dengan `password_hash()`, login dengan `password_verify()` dan `session_regenerate_id(true)`, logout yang membersihkan sesi & cookie, proteksi route terpusat melalui `class/Auth.php`, halaman dashboard, halaman profil, serta halaman kelola khusus role `admin`.

---

## 2. Struktur Direktori
```text
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── README.md
├── class/
│   ├── Auth.php           [BARU - Praktikum 11]
│   ├── Database.php       [DIPERLUAS - Praktikum 11]
│   └── Form.php
├── module/
│   ├── admin/             [PENGAYAAN 12.2 & 13.5]
│   │   └── kelola.php
│   ├── artikel/           [DARI PRAKTIKUM 10]
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/              [BARU - Praktikum 11]
│   │   ├── login.php
│   │   ├── logout.php
│   │   └── register.php
│   ├── dashboard/         [BARU - Praktikum 11]
│   │   └── index.php
│   ├── kategori/          [DARI PRAKTIKUM 10]
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   └── profil/            [PENGEMBANGAN 13.4]
│       └── index.php
├── screenshots/
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php        [DIPERBARUI - Praktikum 11]
```

---

## 3. Konfigurasi Database & Perubahan Skema `users`
Konfigurasi koneksi diatur pada `config.php`:
- **Host:** `localhost`
- **Username:** `root`
- **Password:** *(kosong)*
- **Database:** `latihan_oop`

Perubahan skema tabel `users` dari Praktikum 10 ke Praktikum 11:
```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```
Atau impor langsung file `database.sql` melalui phpMyAdmin.

---

## 4. Daftar Route Aplikasi
| Route | Akses | Keterangan |
|---|---|---|
| `/lab10_php_oop/artikel/index` | Publik | Daftar artikel |
| `/lab10_php_oop/artikel/tambah` | Login | Tambah artikel (terproteksi) |
| `/lab10_php_oop/artikel/ubah` | Login | Ubah artikel (terproteksi) |
| `/lab10_php_oop/artikel/hapus` | Login | Hapus artikel (terproteksi) |
| `/lab10_php_oop/kategori/index` | Publik | Daftar kategori |
| `/lab10_php_oop/kategori/tambah` | Login | Tambah kategori (terproteksi) |
| `/lab10_php_oop/kategori/ubah` | Login | Ubah kategori (terproteksi) |
| `/lab10_php_oop/kategori/hapus` | Login | Hapus kategori (terproteksi) |
| `/lab10_php_oop/auth/register` | Publik | Form registrasi akun baru (default role `user`) |
| `/lab10_php_oop/auth/login` | Publik | Form login & pembuatan sesi |
| `/lab10_php_oop/auth/logout` | Login | Menghapus session & cookie, redirect ke login |
| `/lab10_php_oop/dashboard/index` | Login | Halaman dashboard terproteksi |
| `/lab10_php_oop/profil/index` | Login | Menampilkan profil pengguna dari session |
| `/lab10_php_oop/admin/kelola` | Role `admin` | Halaman kelola khusus admin (403 untuk role `user`) |

---

## 5. Akun Uji (Tanpa Password Asli)
| Email | Role | Keterangan |
|---|---|---|
| `user@example.com` | `user` | Akun hasil registrasi publik (`/auth/register`), ditolak 403 saat mengakses `/admin/kelola` |
| `admin@example.com` | `admin` | Akun yang role-nya diubah melalui SQL `UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';` |

---

## 6. Langkah Menjalankan Aplikasi
1. Ekstrak folder `lab10_php_oop` ke `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, buat database `latihan_oop`, lalu impor `database.sql`.
4. Akses `http://localhost/lab10_php_oop/auth/register` untuk mendaftarkan akun uji.
5. Ubah salah satu akun menjadi `admin` melalui tab SQL phpMyAdmin untuk pengujian role.

---

## 7. Dokumentasi Screenshot Pengujian Praktikum 11
1. **Struktur Direktori Praktikum 11**
   ![Struktur Direktori](screenshots/p11_01_struktur_direktori.png)
2. **Halaman Registrasi & Validasi**
   ![Registrasi](screenshots/p11_02_registrasi.png)
3. **Verifikasi Hash Password di phpMyAdmin (`users`)**
   ![Hash Password](screenshots/p11_03_hash_password_db.png)
4. **Halaman Login (Berhasil & Gagal)**
   ![Login](screenshots/p11_04_login.png)
5. **Halaman Dashboard Terproteksi**
   ![Dashboard](screenshots/p11_05_dashboard.png)
6. **Halaman Profil Pengguna**
   ![Profil](screenshots/p11_06_profil.png)
7. **Pengujian Akses Tanpa Login (Redirect ke Login)**
   ![Akses Tanpa Login](screenshots/p11_07_akses_tanpa_login.png)
8. **Pengujian Logout (Session Berakhir)**
   ![Logout](screenshots/p11_08_logout.png)
9. **Pengujian Role `user` ke `/admin/kelola` (HTTP 403)**
   ![Role 403](screenshots/p11_09_role_403.png)
10. **Pengujian Role `admin` ke `/admin/kelola` (Akses Diterima)**
    ![Role Admin](screenshots/p11_10_role_admin.png)

---

## 8. Kendala dan Solusi
1. **Kendala: Error `Cannot modify header information - headers already sent` saat redirect login/logout.**
   - **Solusi:** Memindahkan `session_start()` ke baris paling awal `index.php`, menambahkan `ob_start()` sebelum pemanggilan `template/header.php`, serta memproses route `auth/logout` sebelum output HTML dirender.
2. **Kendala: Migrasi kolom `password_hash` pada tabel `users` yang sudah berisi data dari Praktikum 10.**
   - **Solusi:** Membuat ulang tabel `users` melalui `database.sql` (atau menambahkan kolom sebagai nullable terlebih dahulu sebelum diubah menjadi `NOT NULL`) dan memastikan indeks `UNIQUE` aktif pada kolom `email`.

---

## 9. Jawaban Pertanyaan Pemahaman
1. **Perbedaan autentikasi dan otorisasi:** Autentikasi adalah proses memverifikasi identitas pengguna (misalnya mencocokkan email dan password), sedangkan otorisasi adalah proses menentukan hak akses pengguna yang sudah terautentikasi terhadap fitur/route tertentu (misalnya role `admin` vs `user`).
2. **Mengapa password tidak boleh disimpan sebagai teks biasa:** Jika database bocor atau diakses pihak tidak berwenang, seluruh akun pengguna langsung terekspos dan berisiko disalahgunakan (termasuk pada layanan lain jika pengguna memakai password yang sama).
3. **Perbedaan `password_hash()` dan `password_verify()`:** `password_hash()` menghasilkan hash satu arah yang aman (sudah dilengkapi *salt* acak) saat registrasi, sedangkan `password_verify()` membandingkan password input saat login dengan hash yang tersimpan di database.
4. **Fungsi `session_start()` dan mengapa dipanggil sebelum output:** `session_start()` memulai atau melanjutkan sesi PHP dan mengirimkan header cookie `PHPSESSID` ke browser. Header HTTP harus dikirim sebelum ada output HTML/spasi apa pun agar tidak terjadi error `headers already sent`.
5. **Mengapa `session_regenerate_id(true)` dipanggil setelah login:** Untuk mencegah serangan *session fixation* dengan mengganti session ID lama menjadi ID baru yang acak segera setelah autentikasi berhasil, sekaligus menghapus file sesi lama.
6. **Data yang layak disimpan ke session:** Data identitas non-sensitif yang sering dibutuhkan antar halaman, seperti `id`, `nama`, `email`, dan `role`. Jangan pernah menyimpan password asli atau `password_hash` di dalam session.
7. **Mengapa route dashboard harus diperiksa di sisi server:** Karena pengguna dapat langsung mengetik URL `/dashboard/index` di browser tanpa melewati menu navigasi; pemeriksaan di sisi server (`Auth::requireLogin()`) menjamin akses tetap ditolak jika sesi tidak valid.
8. **Perbedaan menyembunyikan menu dan membatasi akses route:** Menyembunyikan menu di `sidebar.php` hanya mengatur tampilan UI (kosmetik), sedangkan membatasi akses route di router/server adalah pengamanan nyata yang mencegah eksekusi halaman meskipun URL diakses langsung.
9. **Mengapa role tidak boleh dipilih bebas saat registrasi publik:** Agar pengguna sembarangan tidak bisa mendaftarkan dirinya sendiri sebagai `admin` dan mengambil alih hak akses pengelolaan sistem (*privilege escalation*).
10. **Alur login hingga dashboard ditampilkan:** Browser mengirim POST email & password ke `/auth/login` → server mencari user dengan `findUserByEmail()` (prepared statement) → memverifikasi password dengan `password_verify()` → jika cocok, panggil `session_regenerate_id(true)` dan simpan data user ke `$_SESSION["user"]` → redirect ke `/dashboard/index` → `index.php` memeriksa `Auth::requireLogin()` → lolos dan merender `template/header.php`, `module/dashboard/index.php`, serta `template/footer.php`.
