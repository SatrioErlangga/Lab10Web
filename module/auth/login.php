<?php
if (Auth::check()) {
    header("Location: /lab10_php_oop/dashboard/index");
    exit;
}

$pesan = "";
$oldEmail = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $oldEmail = $email;

    try {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id"    => (int)$user["id"],
                "nama"  => $user["nama"],
                "email" => $user["email"],
                "role"  => $user["role"]
            ];
            header("Location: /lab10_php_oop/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan): ?>
    <div class="alert-error"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<form method="post" class="auth-form">
    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($oldEmail, ENT_QUOTES, "UTF-8") ?>" required>
    </div>
    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>
    <button type="submit" class="btn-primary">Login</button>
</form>

<p style="margin-top: 16px;">Belum punya akun? <a href="/lab10_php_oop/auth/register">Registrasi di sini</a></p>
