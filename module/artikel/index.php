<?php
$db = new Database();
$articles = $db->getAllArtikel();
?>

<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah" class="btn-primary">+ Tambah Artikel</a>

<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($articles)): ?>
            <tr><td colspan="7">Belum ada data artikel.</td></tr>
        <?php else: ?>
            <?php foreach ($articles as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['tag'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['tanggal'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="/lab10_php_oop/artikel/ubah?id=<?= $row['id'] ?>" class="btn-warn">Ubah</a>
                    <a href="/lab10_php_oop/artikel/hapus?id=<?= $row['id'] ?>" class="btn-danger" onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>