<?php
$pesan = "";
$statusClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul    = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $tanggal  = trim($_POST["tanggal"] ?? date("Y-m-d"));
    $isi      = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
        $statusClass = "alert-error";
    } else {
        $db = new Database();
        if ($db->insertArtikel($judul, $kategori, $isi, $tanggal)) {
            $pesan = "Artikel berhasil ditambahkan.";
            $statusClass = "alert-success";
        } else {
            $pesan = "Gagal menambahkan artikel.";
            $statusClass = "alert-error";
        }
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], "", true);
$form->addField("kategori", "Kategori", "select", [
    "Pemrograman" => "Pemrograman",
    "Web Dev"     => "Web Dev",
    "Jaringan"    => "Jaringan",
    "Umum"        => "Umum"
], "Pemrograman", true);
$form->addField("tanggal", "Tanggal", "date", [], date("Y-m-d"), true);
$form->addField("isi", "Isi Artikel", "textarea", [], "", true);
?>

<h2>Tambah Artikel</h2>
<?php if ($pesan): ?>
    <div class="<?= $statusClass ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>