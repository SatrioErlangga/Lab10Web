<?php
$user = Auth::user();
?>
<h2>Profil Pengguna</h2>
<p>Informasi akun yang tersimpan pada sesi aktif saat ini:</p>

<table class="data-table" style="max-width: 520px;">
    <tr>
        <th style="width: 160px;">ID Pengguna</th>
        <td><?= (int)$user["id"] ?></td>
    </tr>
    <tr>
        <th>Nama Lengkap</th>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Role</th>
        <td><strong><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></strong></td>
    </tr>
</table>

<p style="margin-top: 16px;">
    <a href="/lab10_php_oop/dashboard/index" class="btn-primary">Kembali ke Dashboard</a>
</p>
