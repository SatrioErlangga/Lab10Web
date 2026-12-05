<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo '<div class="alert-error">Data artikel tidak ditemukan.</div>';
    return;
}

$pesan = "";
$statusClass = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul    = trim($_POST["judul"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $tanggal  = trim($_POST["tanggal"] ?? $artikel["tanggal"]);
    $isi      = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
        $statusClass = "alert-error";
    } else {
        if ($db->updateArtikel($id, $judul, $kategori, $isi, $tanggal)) {
            $pesan = "Artikel berhasil diperbarui.";
            $statusClass = "alert-success";
            $artikel = $db->getArtikelById($id); // Refresh data form
        } else {
            $pesan = "Gagal memperbarui artikel.";
            $statusClass = "alert-error";
        }
    }
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], $artikel["judul"], true);
$form->addField("kategori", "Kategori", "select", [
    "Pemrograman" => "Pemrograman",
    "Web Dev"     => "Web Dev",
    "Jaringan"    => "Jaringan",
    "Umum"        => "Umum"
], $artikel["kategori"], true);
$form->addField("tanggal", "Tanggal", "date", [], $artikel["tanggal"], true);
$form->addField("isi", "Isi Artikel", "textarea", [], $artikel["isi"], true);
?>

<h2>Ubah Artikel</h2>
<?php if ($pesan): ?>
    <div class="<?= $statusClass ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>