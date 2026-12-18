<?php
$user = Auth::user();
$db   = new Database();
$totalArtikel  = count($db->getAllArtikel());
$totalKategori = count($db->getAllKategori());
$totalUsers    = count($db->getAllUsers());
?>
<h2>Dashboard</h2>
<p>Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>

<ul class="info-list">
    <li><strong>Email:</strong> <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></li>
    <li><strong>Role:</strong> <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></li>
</ul>

<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-label">Total Artikel</div>
        <div class="stat-value"><?= $totalArtikel ?></div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Kategori</div>
        <div class="stat-value"><?= $totalKategori ?></div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Pengguna</div>
        <div class="stat-value"><?= $totalUsers ?></div>
    </div>
</div>

<p>
    <a href="/lab10_php_oop/artikel/api-demo" class="btn-primary">Demo REST API (Fetch)</a>
    <a href="/lab10_php_oop/artikel/tambah" class="btn-primary" style="background:#0f766e;">+ Tambah Artikel</a>
    <a href="/lab10_php_oop/profil/index" class="btn-warn" style="padding: 9px 14px; font-size: 14px;">Lihat Profil</a>
    <a href="/lab10_php_oop/auth/logout" class="btn-danger" style="padding: 9px 14px; font-size: 14px;">Logout</a>
</p>
