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

    // --- USERS (Praktikum 10 & 11) ---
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

    // --- ARTIKEL (Praktikum 10, 12, dan 13) ---
    public function getAllArtikel()
    {
        $res = $this->conn->query("SELECT id, judul, kategori, status, tag, tanggal, isi FROM artikel ORDER BY id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, kategori, status, tag, tanggal, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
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

    // --- PAGINATION & PENCARIAN AJAX (Praktikum 13 + Tantangan Pengembangan) ---
    public function getArtikelPaginated($keyword = "", $page = 1, $perPage = 10, $sort = "terbaru")
    {
        // Validasi whitelist jumlah data per halaman dan pengurutan di sisi server
        $allowedPerPage = [5, 10, 20];
        if (!in_array((int)$perPage, $allowedPerPage, true)) {
            $perPage = 10;
        } else {
            $perPage = (int)$perPage;
        }

        $sortWhitelist = [
            "terbaru" => "id DESC",
            "terlama" => "id ASC",
            "judul_asc" => "judul ASC",
            "judul_desc" => "judul DESC"
        ];
        $orderBy = $sortWhitelist[$sort] ?? "id DESC";

        $page = ((int)$page > 0) ? (int)$page : 1;
        $offset = ($page - 1) * $perPage;
        $like = '%' . $keyword . '%';

        // 1. Hitung total data cocok (pencarian pada judul dan isi)
        $countSql = "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? OR isi LIKE ?";
        $countStmt = $this->conn->prepare($countSql);
        $countStmt->bind_param("ss", $like, $like);
        $countStmt->execute();
        $total = (int)$countStmt->get_result()->fetch_assoc()['total'];
        $countStmt->close();

        // 2. Ambil data sesuai halaman (LIMIT & OFFSET via prepared statement)
        $dataSql = "SELECT id, judul, kategori, status, tag, tanggal, isi
                    FROM artikel
                    WHERE judul LIKE ? OR isi LIKE ?
                    ORDER BY {$orderBy}
                    LIMIT ? OFFSET ?";
        $dataStmt = $this->conn->prepare($dataSql);
        $dataStmt->bind_param("ssii", $like, $like, $perPage, $offset);
        $dataStmt->execute();
        $items = $dataStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $dataStmt->close();

        $totalPages = $total > 0 ? (int)ceil($total / $perPage) : 0;

        return [
            "items" => $items,
            "pagination" => [
                "current_page" => $page,
                "per_page"     => $perPage,
                "total"        => $total,
                "total_pages"  => $totalPages,
                "sort"         => array_key_exists($sort, $sortWhitelist) ? $sort : "terbaru",
                "keyword"      => $keyword
            ]
        ];
    }

    // --- METHOD PUBLIK REST API (Praktikum 12) ---
    public function insertArtikelApi($judul, $isi, $kategori = "API", $status = "Publish", $tag = "REST, JSON")
    {
        $tanggal = date("Y-m-d");
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, tag, tanggal, isi) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssss", $judul, $kategori, $status, $tag, $tanggal, $isi);
        if ($stmt->execute()) {
            return (int)$stmt->insert_id;
        }
        return false;
    }

    public function updateArtikelApi($id, $judul, $isi, $kategori = null)
    {
        if ($kategori !== null && $kategori !== "") {
            $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ?, kategori = ? WHERE id = ?");
            $stmt->bind_param("sssi", $judul, $isi, $kategori, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
            $stmt->bind_param("ssi", $judul, $isi, $id);
        }
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->affected_rows;
    }

    public function deleteArtikelApi($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) {
            return false;
        }
        return $stmt->affected_rows;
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
