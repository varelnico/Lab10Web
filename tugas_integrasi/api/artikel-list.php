<?php
// Endpoint JSON untuk pagination dan pencarian AJAX Praktikum 13.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function listResponse(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header('Allow: GET');
        listResponse(405, [
            'success' => false,
            'message' => 'Method tidak diizinkan.'
        ]);
    }

    // Validasi parameter dilakukan di server, bukan mempercayai nilai browser.
    $pageRaw = $_GET['page'] ?? '1';
    $page = filter_var($pageRaw, FILTER_VALIDATE_INT);
    if ($page === false || $page < 1) {
        listResponse(422, [
            'success' => false,
            'message' => 'Nomor halaman harus berupa bilangan bulat positif.'
        ]);
    }

    $perPageRaw = $_GET['per_page'] ?? '10';
    $perPage = filter_var($perPageRaw, FILTER_VALIDATE_INT);
    if ($perPage === false || !in_array($perPage, [5, 10, 20], true)) {
        listResponse(422, [
            'success' => false,
            'message' => 'Jumlah data per halaman hanya boleh 5, 10, atau 20.'
        ]);
    }

    $keyword = trim((string)($_GET['q'] ?? ''));
    if (mb_strlen($keyword) > 100) {
        listResponse(422, [
            'success' => false,
            'message' => 'Kata kunci maksimal 100 karakter.'
        ]);
    }

    // Escape karakter wildcard agar %, _ dan backslash dicari sebagai teks biasa.
    $escapedKeyword = addcslashes($keyword, "\\%_");
    $like = '%' . $escapedKeyword . '%';

    $db = new Database();
    if ($keyword === '') {
        $totalRow = $db->one('SELECT COUNT(*) AS total FROM artikel');
    } else {
        $totalRow = $db->one(
            'SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? OR isi LIKE ?',
            'ss',
            [$like, $like]
        );
    }
    $total = (int)($totalRow['total'] ?? 0);
    $totalPages = (int)ceil($total / $perPage);

    // Halaman di luar rentang diarahkan ke halaman terakhir yang tersedia.
    $currentPage = $totalPages > 0 ? min($page, $totalPages) : 1;
    $offset = ($currentPage - 1) * $perPage;

    if ($keyword === '') {
        $items = $db->all(
            'SELECT id, judul, isi, status, tag, created_at
             FROM artikel
             ORDER BY id DESC
             LIMIT ? OFFSET ?',
            'ii',
            [$perPage, $offset]
        );
    } else {
        $items = $db->all(
            'SELECT id, judul, isi, status, tag, created_at
             FROM artikel
             WHERE judul LIKE ? OR isi LIKE ?
             ORDER BY id DESC
             LIMIT ? OFFSET ?',
            'ssii',
            [$like, $like, $perPage, $offset]
        );
    }

    listResponse(200, [
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $currentPage,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ],
        'keyword' => $keyword
    ]);
} catch (Throwable $e) {
    error_log('[API artikel-list] ' . $e->getMessage());
    listResponse(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}
