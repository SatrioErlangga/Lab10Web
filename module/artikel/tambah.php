<?php
$db = new Database();
$pesan = "";
$statusClass = "";

// Nilai default / sticky input
$old = [
    "judul"    => "",
    "kategori" => "Pemrograman",
    "status"   => "Draft",
    "tag"      => [],
    "tanggal"  => date("Y-m-d"),
    "isi"      => ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $old["judul"]    = trim($_POST["judul"] ?? "");
    $old["kategori"] = trim($_POST["kategori"] ?? "");
    $old["status"]   = trim($_POST["status"] ?? "Draft");
    $old["tag"]      = $_POST["tag"] ?? [];
    $old["tanggal"]  = trim($_POST["tanggal"] ?? date("Y-m-d"));
    $old["isi"]      = trim($_POST["isi"] ?? "");

    if ($old["judul"] === "" || $old["isi"] === "") {
        $pesan = "Validasi gagal: Judul dan Isi artikel wajib diisi!";
        $statusClass = "alert-error";
    } else {
        $tagStr = implode(", ", array_map("trim", $old["tag"]));
        if ($db->insertArtikel($old["judul"], $old["kategori"], $old["status"], $tagStr, $old["tanggal"], $old["isi"])) {
            $pesan = "Artikel berhasil ditambahkan.";
            $statusClass = "alert-success";
            $old = ["judul" => "", "kategori" => "Pemrograman", "status" => "Draft", "tag" => [], "tanggal" => date("Y-m-d"), "isi" => ""];
        } else {
            $pesan = "Gagal menyimpan artikel.";
            $statusClass = "alert-error";
        }
    }
}

$opsiKategori = [];
foreach ($db->getAllKategori() as $k) {
    $opsiKategori[$k["nama_kategori"]] = $k["nama_kategori"];
}
if (empty($opsiKategori)) {
    $opsiKategori = ["Pemrograman" => "Pemrograman", "Web Dev" => "Web Dev"];
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], $old["judul"]);
$form->addField("kategori", "Kategori", "select", $opsiKategori, $old["kategori"]);
$form->addField("status", "Status", "radio", ["Draft" => "Draft", "Publish" => "Publish"], $old["status"]);
$form->addField("tag", "Tag", "checkbox", ["PHP" => "PHP", "OOP" => "OOP", "Routing" => "Routing", "MySQL" => "MySQL"], $old["tag"]);
$form->addField("tanggal", "Tanggal", "date", [], $old["tanggal"]);
$form->addField("isi", "Isi Artikel", "textarea", [], $old["isi"]);
?>

<h2>Tambah Artikel</h2>
<?php if ($pesan): ?>
    <div class="<?= $statusClass ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>