<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan. Gunakan GET.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $db = new Database();

    $keyword = trim($_GET['q'] ?? '');
    $page    = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $perPage = filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
    $sort    = trim($_GET['sort'] ?? 'terbaru');

    $page    = ($page && $page > 0) ? $page : 1;
    $perPage = ($perPage && in_array($perPage, [5, 10, 20], true)) ? $perPage : 10;

    $result = $db->getArtikelPaginated($keyword, $page, $perPage, $sort);

    echo json_encode([
        'success'    => true,
        'data'       => $result['items'],
        'pagination' => $result['pagination']
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ], JSON_UNESCAPED_UNICODE);
}
