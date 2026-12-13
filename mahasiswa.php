<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<hr>";
    }
}

$mhs1 = new Mahasiswa("312510006", "Satrio Erlangga", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510007", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510008", "Siti Aminah", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs2->ubahProgramStudi("Teknik Informatika");
echo "<h3>Setelah Budi Pindah Prodi (Object Lain Tidak Berubah)</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
