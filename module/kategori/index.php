<?php
$db = new Database();
$list = $db->getAllKategori();
?>

<h2>Daftar Kategori</h2>
<a href="/lab10_php_oop/kategori/tambah" class="btn-primary">+ Tambah Kategori</a>

<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($list as $i => $row): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($row['deskripsi'], ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="/lab10_php_oop/kategori/ubah?id=<?= $row['id'] ?>" class="btn-warn">Ubah</a>
                <a href="/lab10_php_oop/kategori/hapus?id=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>