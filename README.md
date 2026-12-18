# Praktikum 12: Integrasi API dan Web Dinamis (REST API, JSON, Fetch/AJAX)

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
Project ini melanjutkan base project **Praktikum 10 (PHP OOP & Framework Modular)** dan **Praktikum 11 (Autentikasi & Manajemen Sesi)** dengan menambahkan integrasi **REST API JSON** dan **Fetch API (AJAX)** untuk mengambil (`GET`), menambah (`POST`), memperbarui (`PUT`/`PATCH`), serta menghapus (`DELETE`) data artikel secara dinamis tanpa memuat ulang seluruh halaman.

---

## 2. Struktur Direktori
```text
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php                     [DIPERBARUI: route artikel/api-demo]
├── README.md
├── api/                          [BARU - Praktikum 12]
│   └── artikel.php               (Endpoint REST API JSON: GET, POST, PUT/PATCH, DELETE)
├── assets/                       [BARU - Praktikum 12]
│   └── js/
│       └── artikel-api.js        (Fetch API: loading, empty, error, POST, PUT, DELETE)
├── class/
│   ├── Auth.php                  [PRAKTIKUM 11]
│   ├── Database.php              [DIPERLUAS: method publik API + prepared statement]
│   └── Form.php                  [PRAKTIKUM 10]
├── module/
│   ├── admin/                    [PRAKTIKUM 11]
│   ├── artikel/                  [PRAKTIKUM 10 + api-demo.php PRAKTIKUM 12]
│   │   ├── api-demo.php          [BARU - Praktikum 12]
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/                     [PRAKTIKUM 11]
│   ├── dashboard/                [PRAKTIKUM 11]
│   ├── kategori/                 [PRAKTIKUM 10]
│   └── profil/                   [PRAKTIKUM 11]
├── screenshots/
└── template/
    ├── footer.php
    ├── header.php
    └── sidebar.php               [DIPERBARUI: menu Demo API (Fetch/AJAX)]
```

---

## 3. Spesifikasi Endpoint REST API

- **Base Endpoint:** `http://localhost/lab10_php_oop/api/artikel.php`
- **Halaman Demo Frontend:** `http://localhost/lab10_php_oop/artikel/api-demo`
- **Content-Type:** `application/json; charset=utf-8`
- **Autentikasi:** Menggunakan session cookie PHP (`$_SESSION['user']`) dari Praktikum 11. Endpoint `GET` bersifat publik, sedangkan `POST`, `PUT`, `PATCH`, dan `DELETE` wajib login (mengembalikan `401 Unauthorized` dalam format JSON jika belum login).

| Method | URL | Auth | Request Body (JSON) | Status Sukses |
|---|---|---|---|---|
| `GET` | `/api/artikel.php` | Publik | — | `200 OK` |
| `GET` | `/api/artikel.php?id=1` | Publik | — | `200 OK` |
| `POST` | `/api/artikel.php` | Login | `{"judul": "...", "kategori": "API", "isi": "..."}` | `201 Created` |
| `PUT` | `/api/artikel.php?id=1` | Login | `{"judul": "...", "kategori": "API", "isi": "..."}` | `200 OK` |
| `PATCH` | `/api/artikel.php?id=1` | Login | `{"judul": "..."}` *(sebagian field)* | `200 OK` |
| `DELETE` | `/api/artikel.php?id=1` | Login | — | `200 OK` |

### Contoh Format Response JSON
**Sukses GET (`200 OK`):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "judul": "Pengenalan PHP OOP",
      "kategori": "Pemrograman",
      "status": "Publish",
      "tag": "PHP, OOP",
      "tanggal": "2026-12-18",
      "isi": "Belajar konsep class, object, dan visibility pada PHP."
    }
  ]
}
```
**Gagal Tanpa Login (`401 Unauthorized`):**
```json
{
  "success": false,
  "message": "Silakan login terlebih dahulu"
}
```
**Validasi Input Kosong (`400 Bad Request`):**
```json
{
  "success": false,
  "message": "Judul dan isi wajib diisi"
}
```

---

## 4. Langkah Menjalankan Aplikasi
1. Ekstrak folder `lab10_php_oop` ke `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Pastikan database `latihan_oop` sudah tersedia (impor `database.sql` jika belum).
4. Uji endpoint JSON langsung di `http://localhost/lab10_php_oop/api/artikel.php`.
5. Buka `http://localhost/lab10_php_oop/artikel/api-demo` untuk menguji Fetch GET, POST (tanpa login vs sudah login), validasi, PUT, dan DELETE.

---

## 5. Dokumentasi Screenshot Pengujian Praktikum 12
1. **Struktur Direktori Praktikum 12**
   ![Struktur Direktori](screenshots/p12_01_struktur_direktori.png)
2. **Respons JSON Endpoint GET (`/api/artikel.php`)**
   ![JSON Endpoint](screenshots/p12_02_json_endpoint_get.png)
3. **Halaman Demo Fetch GET (`/artikel/api-demo`)**
   ![Fetch GET](screenshots/p12_03_halaman_fetch_get.png)
4. **Pengujian POST Tanpa Login (`401 Unauthorized` JSON + Network Tab)**
   ![POST 401](screenshots/p12_04_post_tanpa_login_401.png)
5. **Pengujian Validasi Input Kosong (`400 Bad Request` + Network Tab)**
   ![POST 400](screenshots/p12_05_post_validasi_400.png)
6. **Pengujian POST Valid Setelah Login (`201 Created` + Network Tab)**
   ![POST 201](screenshots/p12_06_post_berhasil_201.png)
7. **Bukti Data Tersimpan di phpMyAdmin (`artikel`)**
   ![Bukti DB](screenshots/p12_07_bukti_database.png)
8. **Pengujian Pengayaan PUT (Update) & DELETE via Fetch (Network Tab)**
   ![PUT DELETE](screenshots/p12_08_pengayaan_put_delete.png)

---

## 6. Kendala dan Debugging
1. **Kendala: Properti `$conn` pada `class/Database.php` bersifat `protected` sehingga tidak bisa diakses langsung dari `api/artikel.php`.**
   - **Solusi:** Menjaga enkapsulasi OOP dengan menambahkan method publik khusus API (`insertArtikelApi()`, `updateArtikelApi()`, `deleteArtikelApi()`) pada `class/Database.php` menggunakan prepared statement.
2. **Kendala: Kolom `kategori` dan `tanggal` pada tabel `artikel` bersifat `NOT NULL` sehingga request POST JSON sederhana (`judul` & `isi`) berisiko gagal.**
   - **Solusi:** Memberikan nilai default aman (`kategori = 'API'`, `tanggal = date('Y-m-d')`) di dalam method `insertArtikelApi()` pada sisi server.

---

## 7. Jawaban Pertanyaan Pemahaman
1. **Perbedaan API dan REST API:** API (*Application Programming Interface*) adalah antarmuka umum agar dua perangkat lunak dapat berkomunikasi. REST API adalah gaya arsitektur perancangan API berbasis HTTP yang memanfaatkan resource (URL), HTTP method (`GET`, `POST`, `PUT`, `PATCH`, `DELETE`), dan sifat *stateless*.
2. **Fungsi endpoint:** Alamat URL spesifik yang mewakili suatu resource pada server untuk menerima request dan mengembalikan response (misalnya `/api/artikel.php`).
3. **Perbedaan GET, POST, PUT/PATCH, dan DELETE:** `GET` membaca data; `POST` membuat resource baru; `PUT` mengganti seluruh data resource; `PATCH` memperbarui sebagian field resource; `DELETE` menghapus resource.
4. **Mengapa API sering menggunakan JSON:** Karena JSON ringan, mudah dibaca manusia maupun mesin, didukung secara native oleh JavaScript dan hampir semua bahasa pemrograman modern, serta efisien untuk pertukaran data web.
5. **Perbedaan request body JSON dengan `form-urlencoded`:** `application/json` mengirim struktur data terstruktur (termasuk objek bersarang dan array) dalam format teks JSON, sedangkan `application/x-www-form-urlencoded` mengirim pasangan `key=value` datar yang di-encode seperti query string URL.
6. **Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch:** Karena `fetch()` tidak otomatis melempar error (*reject*) pada status HTTP 4xx atau 5xx (seperti 400, 401, 404, 500); pemeriksaan `response.ok` memastikan respons gagal ditangani di blok `catch`.
7. **Fungsi `JSON.stringify()` dan `response.json()`:** `JSON.stringify()` mengubah objek JavaScript menjadi string JSON untuk dikirim di body request, sedangkan `response.json()` membaca dan mengurai body respons JSON dari server menjadi objek JavaScript.
8. **Mengapa POST harus divalidasi di server:** Karena validasi di frontend (HTML/JavaScript) mudah dilewati menggunakan DevTools, cURL, atau Postman; validasi server menjamin integritas dan keamanan data di database.
9. **Mengapa API berbasis session cookie perlu mempertimbangkan CSRF:** Karena browser secara otomatis mengirimkan cookie sesi pada setiap request ke domain asal, termasuk request yang dipicu oleh situs pihak ketiga berbahaya (*Cross-Site Request Forgery*).
10. **Perbedaan status 401, 403, 404, dan 500:** `401 Unauthorized` berarti pengguna belum terautentikasi (belum login); `403 Forbidden` berarti sudah login tetapi tidak memiliki hak akses/role; `404 Not Found` berarti endpoint atau resource tidak ditemukan; `500 Internal Server Error` berarti terjadi kesalahan tak terduga pada sisi server.
