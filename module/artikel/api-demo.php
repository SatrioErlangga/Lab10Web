<h2>Demo REST API &amp; Fetch/AJAX (Praktikum 12)</h2>
<p style="color: #475569; margin-top: -6px;">
    Halaman ini mengambil dan mengirim data ke endpoint
    <code><a href="/lab10_php_oop/api/artikel.php" target="_blank">/lab10_php_oop/api/artikel.php</a></code>
    menggunakan JavaScript <strong>Fetch API</strong> tanpa memuat ulang halaman.
</p>

<?php if (!Auth::check()): ?>
    <div class="alert-error">
        Anda belum login. Request <strong>GET</strong> tetap dapat berjalan, tetapi request <strong>POST / PUT / DELETE</strong> akan ditolak server dengan status <strong>401 Unauthorized (JSON)</strong>.
        <a href="/lab10_php_oop/auth/login" style="font-weight: 600;">Login di sini</a>.
    </div>
<?php endif; ?>

<div class="api-panel">
    <h3>Kirim / Perbarui Artikel via Fetch</h3>
    <form id="form-artikel" class="auth-form" style="max-width: 620px;" novalidate>
        <input type="hidden" id="artikel-id" value="">
        <div class="form-group">
            <label for="judul">Judul Artikel</label>
            <input type="text" id="judul" placeholder="Masukkan judul artikel...">
        </div>
        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" value="API" placeholder="Contoh: API, Web Dev, Pemrograman">
        </div>
        <div class="form-group">
            <label for="isi">Isi Artikel</label>
            <textarea id="isi" rows="4" placeholder="Masukkan isi artikel..." style="width:100%; padding:9px 11px; border:1px solid #cbd5e1; border-radius:5px; font-size:14px;"></textarea>
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            <button type="submit" id="btn-submit-api" class="btn-primary">Simpan Artikel (POST)</button>
            <button type="button" id="btn-cancel-edit" class="btn-warn" style="display:none; border:none; padding:9px 14px; cursor:pointer; font-size:14px;">Batal Edit</button>
        </div>
    </form>
    <p id="pesan-api" class="api-status" aria-live="polite"></p>
</div>

<hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 22px 0;">

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
    <h3 style="margin: 0;">Daftar Artikel dari API (GET)</h3>
    <button type="button" id="btn-refresh-api" class="btn-primary" style="background:#475569;">Muat Ulang Data</button>
</div>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
