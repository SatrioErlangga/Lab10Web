<?php
session_start();
ob_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path     = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist route aplikasi (Praktikum 10 + 11 + 12 + 13)
$routes = [
    // Modul Artikel (Praktikum 10, 12, 13)
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",

    // Modul Kategori (Praktikum 10 Pengayaan)
    "kategori/index"   => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah"  => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"    => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"   => __DIR__ . "/module/kategori/hapus.php",

    // Modul Autentikasi & Sesi (Praktikum 11)
    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",

    // Modul Dashboard, Profil & Admin (Praktikum 11)
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "profil/index"     => __DIR__ . "/module/profil/index.php",
    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php",
];

// Daftar route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "kategori/tambah",
    "kategori/ubah",
    "kategori/hapus",
    "admin/kelola",
];

// Daftar route khusus role admin
$adminRoutes = [
    "admin/kelola",
];

if (in_array($routeKey, $protectedRoutes, true)) {
    // Cegah browser menampilkan halaman terproteksi dari cache saat tombol Back ditekan setelah logout (TC-04)
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: 0");
    Auth::requireLogin();
}

if (in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole("admin");
}

// Route aksi tanpa output HTML
if (in_array($routeKey, ["auth/logout", "artikel/hapus", "kategori/hapus"], true)) {
    require $routes[$routeKey];
    exit;
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<div class="alert-error"><h2>404 - Modul atau halaman tidak ditemukan</h2><p>Route <code>' . htmlspecialchars($routeKey, ENT_QUOTES, "UTF-8") . '</code> tidak terdaftar pada whitelist.</p></div>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
