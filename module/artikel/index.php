<section class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
        <h2 style="margin:0;">Daftar Artikel</h2>
        <div>
            <?php if (Auth::check()): ?>
                <a href="/lab10_php_oop/artikel/tambah" class="btn-primary">+ Tambah Artikel</a>
                <a href="/lab10_php_oop/artikel/api-demo" class="btn-primary" style="background:#0f766e; margin-left:6px;">Demo API (Fetch)</a>
            <?php else: ?>
                <a href="/lab10_php_oop/auth/login" class="btn-primary">Login untuk Kelola Artikel</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="search-toolbar">
        <div class="search-field">
            <label for="keyword">Cari artikel (judul / isi)</label>
            <input
                type="search"
                id="keyword"
                placeholder="Ketik kata kunci judul atau isi artikel..."
                autocomplete="off"
            >
        </div>
        <div class="filter-field">
            <label for="per-page">Tampilkan</label>
            <select id="per-page">
                <option value="5">5 / halaman</option>
                <option value="10" selected>10 / halaman</option>
                <option value="20">20 / halaman</option>
            </select>
        </div>
        <div class="filter-field">
            <label for="sort-order">Urutkan</label>
            <select id="sort-order">
                <option value="terbaru" selected>Terbaru</option>
                <option value="terlama">Terlama</option>
                <option value="judul_asc">Judul (A–Z)</option>
                <option value="judul_desc">Judul (Z–A)</option>
            </select>
        </div>
    </div>

    <p id="status" class="ajax-status" aria-live="polite">Menyiapkan data...</p>
    <div id="article-list" data-logged-in="<?= Auth::check() ? '1' : '0' ?>"></div>
    <nav id="pagination" class="pagination-nav" aria-label="Navigasi halaman"></nav>
</section>

<script src="/lab10_php_oop/assets/js/artikel-list.js" defer></script>
