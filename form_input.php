<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Kirim Data");
$form->addField("nama", "Nama Lengkap", "text", [], "", true);
$form->addField("email", "Email", "text", [], "", true);
$form->addField("pass", "Password", "password", [], "", true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], "2006-01-01", true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], "L", true);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], "Islam", true);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Gaming" => "Gaming"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], "Bekasi, Jawa Barat", true);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 2 - Form Dinamis</title></head>
<body>
    <h2>Latihan 2: Form Input Lengkap</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <hr>
        <h3>Hasil Data POST (Escaped):</h3>
        <ul>
            <li>Nama: <?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
            <li>Email: <?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
            <li>Tanggal Lahir: <?= htmlspecialchars($_POST['tgl_lahir'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
            <li>Jenis Kelamin: <?= htmlspecialchars($_POST['jenis_kelamin'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
            <li>Agama: <?= htmlspecialchars($_POST['agama'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
            <li>Hobi: <?= htmlspecialchars(implode(", ", $_POST['hobi'] ?? []), ENT_QUOTES, 'UTF-8') ?></li>
            <li>Alamat: <?= nl2br(htmlspecialchars($_POST['alamat'] ?? '', ENT_QUOTES, 'UTF-8')) ?></li>
        </ul>
    <?php endif; ?>
</body>
</html>