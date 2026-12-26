# Praktikum 13: Testing, Debugging, Evaluasi Performa, Usability & Pagination AJAX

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
Project ini melanjutkan base project **Lab10Web (`lab10_php_oop`)** dari Praktikum 10–12 dengan melaksanakan **Pengujian Fungsional (TC-01 s.d. TC-10)**, **Debugging & Perbaikan Kode**, **Audit Performa (Network & Lighthouse)**, **Evaluasi Usability (3 Responden, U-01 s.d. U-05)**, serta implementasi **Materi Tambahan: Pagination dan Pencarian Data Berbasis AJAX (AJ-01 s.d. AJ-08)** lengkap dengan tantangan pengembangan (`per_page` 5/10/20, pencarian judul & isi, pagination bernomor, dan pengurutan dengan whitelist).

---

## 2. Struktur File Baru & Diperbarui (Praktikum 13)
```text
lab10_php_oop/
├── .htaccess                     [DIPERBARUI: Cache-Control aset statis (optimasi performa)]
├── config.php                    [DIPERBARUI: Konfigurasi log_errors aman]
├── database.sql                  [DIPERBARUI: 15 artikel uji untuk pagination]
├── seed_artikel_p13.sql          [BARU: Tambah data uji artikel tanpa menghapus tabel users]
├── index.php                     [DIPERBARUI: Header no-store pada protectedRoutes (fix TC-04)]
├── api/
│   ├── artikel.php               [PRAKTIKUM 12]
│   └── artikel-list.php          [BARU - Praktikum 13: Endpoint Pagination & Search JSON]
├── assets/js/
│   ├── artikel-api.js            [PRAKTIKUM 12]
│   └── artikel-list.js           [BARU - Praktikum 13: Fetch, Debounce 350ms, Numbered Pagination]
├── class/
│   └── Database.php              [DIPERLUAS: getArtikelPaginated() dengan LIMIT, OFFSET & whitelist]
├── module/artikel/
│   └── index.php                 [DIPERBARUI: Search real-time, per_page, sort, & pagination AJAX]
└── template/
    └── header.php                [DIPERBARUI: Styling toolbar pencarian, pagination, & kontras aksesibilitas]
```

---

## 3. Cara Kerja Pagination (`LIMIT`/`OFFSET`), Fetch API, dan Debounce
1. **LIMIT & OFFSET:** Endpoint `api/artikel-list.php` memvalidasi `page` dan `per_page` (`5`, `10`, atau `20`) di sisi server, lalu menghitung `$offset = ($page - 1) * $perPage`. Query dijalankan lewat prepared statement (`LIMIT ? OFFSET ?`) sehingga hanya record untuk halaman aktif yang dikirim ke browser.
2. **Fetch API:** `assets/js/artikel-list.js` mengirim query string `q`, `page`, `per_page`, dan `sort` ke `/lab10_php_oop/api/artikel-list.php`, lalu merender hasil JSON ke DOM menggunakan `textContent` agar aman dari XSS tanpa memuat ulang halaman.
3. **Debounce (350 ms):** Setiap input pada kotak pencarian membersihkan timer sebelumnya (`clearTimeout`) dan menunggu jeda 350 ms sebelum memanggil `loadArticles(1)`. Nomor halaman otomatis kembali ke `1` ketika kata kunci berubah.

---

## 4. Perbaikan Kode & Optimasi yang Diterapkan
1. **Perbaikan Keamanan Sesi (TC-04 — Tombol Back setelah Logout):** Menambahkan header `Cache-Control: no-store, no-cache, must-revalidate` pada `protectedRoutes` di `index.php` dan `module/auth/logout.php` sehingga menekan tombol Back setelah logout tidak menampilkan halaman terproteksi dari cache browser.
2. **Optimasi Performa (Praktik D):**
   - Menerapkan server-side pagination (`LIMIT`/`OFFSET`) pada `/artikel/index` sehingga ukuran transfer JSON lebih kecil dan waktu render lebih cepat.
   - Menambahkan aturan browser caching (`mod_expires` & `Cache-Control`) di `.htaccess` untuk file statis JS/CSS/gambar.

---

## 5. Dokumentasi Screenshot Pengujian Praktikum 13
1. **Pengujian Fungsional Login, Proteksi Sesi & CRUD (TC-01 s.d. TC-08)**
   ![Testing Fungsional](screenshots/p13_01_testing_fungsional.png)
2. **Pengujian API Valid & Error + Debugging DevTools Console/Network (TC-09 & TC-10)**
   ![Debugging Network](screenshots/p13_02_debugging_network.png)
3. **Audit Performa Halaman 1 & Halaman 2 (Network Tab & Lighthouse)**
   ![Audit Performa](screenshots/p13_03_audit_performa_lighthouse.png)
4. **AJAX Pagination — Halaman Pertama (AJ-01)**
   ![AJAX Halaman 1](screenshots/p13_04_ajax_halaman_1.png)
5. **AJAX Pagination — Halaman Berikutnya (AJ-02 & AJ-03)**
   ![AJAX Halaman 2](screenshots/p13_05_ajax_halaman_2.png)
6. **AJAX Pencarian Cocok (AJ-04 & AJ-06)**
   ![AJAX Cari Cocok](screenshots/p13_06_ajax_cari_cocok.png)
7. **AJAX Pencarian Tidak Ditemukan (AJ-05)**
   ![AJAX Cari Kosong](screenshots/p13_07_ajax_cari_kosong.png)
8. **DevTools Network Tab — Request `artikel-list.php` & Respons JSON (Debounce & Pagination)**
   ![AJAX Network JSON](screenshots/p13_08_ajax_network_json.png)

---

## 6. Jawaban 7 Pertanyaan Refleksi
1. **Perbedaan pengujian fungsional dan nonfungsional:** Pengujian fungsional memeriksa apakah fitur bekerja sesuai spesifikasi (contoh: login, logout, CRUD artikel, validasi form, respons API JSON), sedangkan pengujian nonfungsional memeriksa aspek kualitas operasional seperti performa (waktu muat, ukuran transfer, skor Lighthouse), keamanan dasar, dan usability (kemudahan navigasi oleh responden).
2. **Mengapa test case perlu hasil yang diharapkan dan hasil aktual:** Agar ada tolok ukur objektif untuk menentukan status `PASS` atau `FAIL`, mencegah penilaian subjektif, serta memudahkan pelacakan penyimpangan saat debugging.
3. **Cara membedakan masalah frontend, backend, database, dan API:** Periksa tab **Console** untuk error JavaScript/DOM (frontend); periksa tab **Network** untuk status HTTP, request payload, dan response mentah (API/routing); periksa **log error PHP** untuk kesalahan logika/syntax (backend); dan uji langsung query pada **phpMyAdmin** untuk memastikan struktur tabel/skema (database).
4. **Mengapa error detail tidak boleh tampil di produksi:** Karena pesan error detail (stack trace, path file server, nama tabel/kolom SQL) dapat dimanfaatkan penyerang untuk memetakan celah keamanan aplikasi.
5. **Indikator performa paling relevan:** Jumlah request, *transferred size*, durasi *waiting/TTFB* pada endpoint API, serta skor *Performance* dan *Largest Contentful Paint (LCP)* pada Lighthouse karena langsung menentukan seberapa cepat daftar artikel tampil di browser pengguna.
6. **Temuan usability yang paling menghambat & perbaikan:** Ketidaksadaran pengguna terhadap status pencarian/halaman aktif atau kesulitan mencari artikel saat data bertambah banyak; diperbaiki dengan indikator status `aria-live`, kotak pencarian real-time dengan debounce, filter jumlah data per halaman, serta tombol pagination bernomor yang jelas.
7. **Mengapa pengujian ulang (regression testing) diperlukan setelah perbaikan kode:** Untuk memastikan masalah awal benar-benar teratasi sekaligus memverifikasi bahwa perubahan kode tidak merusak fitur lain yang sebelumnya sudah berjalan baik.
