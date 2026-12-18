<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

function sendJson($statusCode, $payload)
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function requireApiAuth()
{
    if (!isset($_SESSION['user'])) {
        sendJson(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
    }
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $db = new Database();

    // 1. GET: Ambil semua artikel atau 1 artikel berdasarkan ?id=
    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                sendJson(400, [
                    'success' => false,
                    'message' => 'ID tidak valid'
                ]);
            }
            $artikel = $db->getArtikelById($id);
            if (!$artikel) {
                sendJson(404, [
                    'success' => false,
                    'message' => 'Artikel tidak ditemukan'
                ]);
            }
            sendJson(200, [
                'success' => true,
                'data'    => $artikel
            ]);
        }

        $data = $db->getAllArtikel();
        sendJson(200, [
            'success' => true,
            'data'    => $data
        ]);
    }

    // 2. POST: Tambah artikel baru (Wajib Login)
    if ($method === 'POST') {
        requireApiAuth();

        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            sendJson(400, [
                'success' => false,
                'message' => 'Format body harus berupa JSON yang valid'
            ]);
        }

        $judul    = trim($input['judul'] ?? '');
        $isi      = trim($input['isi'] ?? '');
        $kategori = trim($input['kategori'] ?? 'API');

        if ($judul === '' || $isi === '') {
            sendJson(400, [
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
        }

        if ($kategori === '') {
            $kategori = 'API';
        }

        $newId = $db->insertArtikelApi($judul, $isi, $kategori);
        if ($newId !== false) {
            sendJson(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id'      => $newId
            ]);
        }

        sendJson(500, [
            'success' => false,
            'message' => 'Gagal menyimpan artikel'
        ]);
    }

    // 3. PUT / PATCH: Perbarui artikel berdasarkan ?id= (Wajib Login - Pengayaan)
    if ($method === 'PUT' || $method === 'PATCH') {
        requireApiAuth();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            sendJson(400, [
                'success' => false,
                'message' => 'ID tidak valid'
            ]);
        }

        $existing = $db->getArtikelById($id);
        if (!$existing) {
            sendJson(404, [
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);
        }

        $input = json_decode(file_get_contents('php://input'), true);
        if (!is_array($input)) {
            sendJson(400, [
                'success' => false,
                'message' => 'Format body harus berupa JSON yang valid'
            ]);
        }

        if ($method === 'PUT') {
            $judul    = trim($input['judul'] ?? '');
            $isi      = trim($input['isi'] ?? '');
            $kategori = trim($input['kategori'] ?? $existing['kategori']);
            if ($judul === '' || $isi === '') {
                sendJson(400, [
                    'success' => false,
                    'message' => 'Judul dan isi wajib diisi untuk PUT'
                ]);
            }
        } else {
            // PATCH: boleh ubah sebagian field
            $judul    = array_key_exists('judul', $input) ? trim($input['judul']) : $existing['judul'];
            $isi      = array_key_exists('isi', $input) ? trim($input['isi']) : $existing['isi'];
            $kategori = array_key_exists('kategori', $input) ? trim($input['kategori']) : $existing['kategori'];
            if ($judul === '' || $isi === '') {
                sendJson(400, [
                    'success' => false,
                    'message' => 'Judul dan isi tidak boleh kosong'
                ]);
            }
        }

        $affected = $db->updateArtikelApi($id, $judul, $isi, $kategori);
        if ($affected === false) {
            sendJson(500, [
                'success' => false,
                'message' => 'Gagal memperbarui artikel'
            ]);
        }

        sendJson(200, [
            'success'       => true,
            'message'       => 'Artikel berhasil diperbarui',
            'id'            => $id,
            'affected_rows' => $affected
        ]);
    }

    // 4. DELETE: Hapus artikel berdasarkan ?id= (Wajib Login - Pengayaan)
    if ($method === 'DELETE') {
        requireApiAuth();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            sendJson(400, [
                'success' => false,
                'message' => 'ID tidak valid'
            ]);
        }

        $affected = $db->deleteArtikelApi($id);
        if ($affected === false) {
            sendJson(500, [
                'success' => false,
                'message' => 'Gagal menghapus artikel'
            ]);
        }

        if ($affected === 0) {
            sendJson(404, [
                'success' => false,
                'message' => 'Artikel tidak ditemukan'
            ]);
        }

        sendJson(200, [
            'success'       => true,
            'message'       => 'Artikel berhasil dihapus',
            'id'            => $id,
            'affected_rows' => $affected
        ]);
    }

    // Method tidak didukung
    sendJson(405, [
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    sendJson(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
