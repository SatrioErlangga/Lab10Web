<?php
$pesan = "";
$statusClass = "";
$nama = "";
$deskripsi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
        $statusClass = "alert-error";
    } else {
        $db = new Database();
        if ($db->insertKategori($nama, $deskripsi)) {
            $pesan = "Kategori berhasil ditambahkan.";
            $statusClass = "alert-success";
            $nama = ""; $deskripsi = "";
        } else {
            $pesan = "Gagal menambah kategori (mungkin nama sudah ada).";
            $statusClass = "alert-error";
        }
    }
}

$form = new Form("", "Simpan Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], $nama, true);
$form->addField("deskripsi", "Deskripsi", "textarea", [], $deskripsi);
?>
<h2>Tambah Kategori</h2>
<?php if ($pesan): ?><div class="<?= $statusClass ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<?php $form->displayForm(); ?>
