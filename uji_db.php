<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";
try {
    $db = new Database();
    $koneksiStatus = "Koneksi database berhasil.";

    if (isset($_GET['hapus'])) {
        $pesan = $db->deleteUser((int)$_GET['hapus']) ? "User berhasil dihapus." : "Gagal menghapus user.";
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nama  = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");
        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = "Nama wajib diisi dan email harus valid.";
        } else {
            $pesan = $db->insertUser($nama, $email) ? "Data user berhasil disimpan." : "Gagal menyimpan (email mungkin sudah ada).";
        }
    }
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    $koneksiStatus = "Error: " . $e->getMessage();
    $users = [];
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], "", true);
$form->addField("email", "Email", "text", [], "", true);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Uji Database</title></head>
<body>
    <h2>Latihan 3: Uji Koneksi & CRUD Users (OOP)</h2>
    <p><strong>Status:</strong> <?= htmlspecialchars($koneksiStatus, ENT_QUOTES, 'UTF-8') ?></p>
    <?php if ($pesan): ?><p><em><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></em></p><?php endif; ?>

    <?php $form->displayForm(); ?>

    <h3>Daftar Users</h3>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><a href="?hapus=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini?')">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>