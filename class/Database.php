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

    // --- USERS (Praktikum 10) ---
    public function getAllUsers()
    {
        $res = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        $defaultHash = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
        $role = "user";
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $defaultHash, $role);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- AUTENTIKASI USERS (Praktikum 11) ---
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // --- ARTIKEL (Praktikum 10) ---
    public function getAllArtikel()
    {
        $res = $this->conn->query("SELECT * FROM artikel ORDER BY id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $tanggal, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, status, tag, tanggal, isi) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $judul, $kategori, $status, $tag, $tanggal, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori, $status, $tag, $tanggal, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul=?, kategori=?, status=?, tag=?, tanggal=?, isi=? WHERE id=?");
        $stmt->bind_param("ssssssi", $judul, $kategori, $status, $tag, $tanggal, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- KATEGORI (Praktikum 10 Pengayaan) ---
    public function getAllKategori()
    {
        $res = $this->conn->query("SELECT * FROM kategori ORDER BY id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getKategoriById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertKategori($nama, $deskripsi)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $deskripsi);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama, $deskripsi)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori=?, deskripsi=? WHERE id=?");
        $stmt->bind_param("ssi", $nama, $deskripsi, $id);
        return $stmt->execute();
    }

    public function deleteKategori($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
