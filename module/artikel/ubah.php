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
$old = [
    "judul"    => $artikel["judul"],
    "kategori" => $artikel["kategori"],
    "status"   => $artikel["status"],
    "tag"      => array_filter(array_map("trim", explode(",", $artikel["tag"]))),
    "tanggal"  => $artikel["tanggal"],
    "isi"      => $artikel["isi"]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["judul"]    = trim($_POST["judul"] ?? "");
    $old["kategori"] = trim($_POST["kategori"] ?? "");
    $old["status"]   = trim($_POST["status"] ?? "Draft");
    $old["tag"]      = $_POST["tag"] ?? [];
    $old["tanggal"]  = trim($_POST["tanggal"] ?? $artikel["tanggal"]);
    $old["isi"]      = trim($_POST["isi"] ?? "");

    if ($old["judul"] === "" || $old["isi"] === "") {
        $pesan = "Validasi gagal: Judul dan Isi wajib diisi!";
        $statusClass = "alert-error";
    } else {
        $tagStr = implode(", ", array_map("trim", $old["tag"]));
        if ($db->updateArtikel($id, $old["judul"], $old["kategori"], $old["status"], $tagStr, $old["tanggal"], $old["isi"])) {
            $pesan = "Artikel berhasil diperbarui.";
            $statusClass = "alert-success";
        } else {
            $pesan = "Gagal memperbarui artikel.";
            $statusClass = "alert-error";
        }
    }
}

$opsiKategori = [];
foreach ($db->getAllKategori() as $k) {
    $opsiKategori[$k["nama_kategori"]] = $k["nama_kategori"];
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], $old["judul"]);
$form->addField("kategori", "Kategori", "select", $opsiKategori, $old["kategori"]);
$form->addField("status", "Status", "radio", ["Draft" => "Draft", "Publish" => "Publish"], $old["status"]);
$form->addField("tag", "Tag", "checkbox", ["PHP" => "PHP", "OOP" => "OOP", "Routing" => "Routing", "MySQL" => "MySQL"], $old["tag"]);
$form->addField("tanggal", "Tanggal", "date", [], $old["tanggal"]);
$form->addField("isi", "Isi Artikel", "textarea", [], $old["isi"]);
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan): ?>
    <div class="<?= $statusClass ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
