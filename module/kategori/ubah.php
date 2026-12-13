<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$kat = $db->getKategoriById($id);

if (!$kat) {
    echo '<div class="alert-error">Kategori tidak ditemukan.</div>';
    return;
}

$pesan = "";
$statusClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
        $statusClass = "alert-error";
    } elseif ($db->updateKategori($id, $nama, $deskripsi)) {
        $pesan = "Kategori berhasil diperbarui.";
        $statusClass = "alert-success";
        $kat = $db->getKategoriById($id);
    } else {
        $pesan = "Gagal memperbarui kategori.";
        $statusClass = "alert-error";
    }
}

$form = new Form("", "Update Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], $kat["nama_kategori"], true);
$form->addField("deskripsi", "Deskripsi", "textarea", [], $kat["deskripsi"]);
?>
<h2>Ubah Kategori</h2>
<?php if ($pesan): ?><div class="<?= $statusClass ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
