<?php
Auth::requireRole("admin");

$db = new Database();
$users = $db->getAllUsers();
?>
<h2>Halaman Kelola Admin</h2>
<div class="alert-success">Akses diberikan: Anda masuk dengan hak akses <strong>admin</strong>.</div>

<h3>Daftar Pengguna Terdaftar</h3>
<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $i => $row): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= (int)$row["id"] ?></td>
            <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
            <td><strong><?= htmlspecialchars($row["role"], ENT_QUOTES, "UTF-8") ?></strong></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
