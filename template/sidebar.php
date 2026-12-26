<nav>
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/dashboard/index">Dashboard</a>
    <a href="/lab10_php_oop/profil/index">Profil Saya</a>
    <hr class="nav-divider">
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel (AJAX)</a>
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
    <a href="/lab10_php_oop/artikel/api-demo">Demo API (Fetch/AJAX)</a>
    <hr class="nav-divider">
    <a href="/lab10_php_oop/kategori/index">Daftar Kategori</a>
    <a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <hr class="nav-divider">
        <a href="/lab10_php_oop/admin/kelola">Kelola Admin</a>
    <?php endif; ?>
    <hr class="nav-divider">
    <a href="/lab10_php_oop/auth/logout" class="logout-link" onclick="return confirm('Yakin ingin logout?')">Logout</a>
<?php else: ?>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel (AJAX)</a>
    <a href="/lab10_php_oop/artikel/api-demo">Demo API (Fetch/AJAX)</a>
    <a href="/lab10_php_oop/kategori/index">Daftar Kategori</a>
    <hr class="nav-divider">
    <a href="/lab10_php_oop/auth/login">Login</a>
    <a href="/lab10_php_oop/auth/register">Registrasi</a>
<?php endif; ?>
</nav>
