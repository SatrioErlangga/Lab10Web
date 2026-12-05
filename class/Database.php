<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    // --- OPERASI ARTIKEL (CRUD MODULAR) ---
    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT id, judul, kategori, isi, tanggal FROM artikel ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, kategori, isi, tanggal FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori, $isi, $tanggal)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, isi, tanggal) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $kategori, $isi, $tanggal);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori, $isi, $tanggal)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, kategori = ?, isi = ?, tanggal = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $judul, $kategori, $isi, $tanggal, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}