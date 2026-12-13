<?php
$pesan = "";
$statusClass = "";
$oldNama = "";
$oldEmail = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = trim($_POST["nama"] ?? "");
    $email      = trim($_POST["email"] ?? "");
    $password   = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    $oldNama  = $nama;
    $oldEmail = $email;

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
        $statusClass = "alert-error";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
        $statusClass = "alert-error";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
        $statusClass = "alert-error";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
                $statusClass = "alert-error";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    $pesan = "Registrasi berhasil. Silakan login.";
                    $statusClass = "alert-success";
                    $oldNama = "";
                    $oldEmail = "";
                } else {
                    $pesan = "Registrasi gagal.";
                    $statusClass = "alert-error";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
            $statusClass = "alert-error";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan): ?>
    <div class="<?= $statusClass ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<form method="post" class="auth-form">
    <div class="form-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($oldNama, ENT_QUOTES, "UTF-8") ?>" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($oldEmail, ENT_QUOTES, "UTF-8") ?>" required>
    </div>
    <div class="form-group">
        <label>Password (minimal 8 karakter)</label>
        <input type="password" name="password" minlength="8" required>
    </div>
    <div class="form-group">
        <label>Konfirmasi Password</label>
        <input type="password" name="konfirmasi" minlength="8" required>
    </div>
    <button type="submit" class="btn-primary">Daftar</button>
</form>

<p style="margin-top: 16px;">Sudah punya akun? <a href="/lab10_php_oop/auth/login">Login di sini</a></p>
