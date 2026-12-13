<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = (int)$harga;
        $this->stok  = (int)$stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = (int)$hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += (int)$jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama Produk: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . " unit<hr>";
    }
}

$p1 = new Produk("PRD-001", "Fan Cooler Clip", 150000, 10);
$p2 = new Produk("PRD-002", "TWS Earbuds NC", 320000, 5);

echo "<h3>Data Awal Produk</h3>";
$p1->tampilkanInfo();
$p2->tampilkanInfo();

$p1->ubahHarga(135000);
$p1->tambahStok(5);
echo "<h3>Setelah Update Harga & Tambah Stok Produk 1</h3>";
$p1->tampilkanInfo();
