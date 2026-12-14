<?php
// Endpoint JSON Praktikum 12. File ini diakses langsung, tanpa template HTML.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function jsonResponse($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function requestData()
{
    $raw = file_get_contents('php://input');
    if ($raw === '' || $raw === false) return [];
    $data = json_decode($raw, true);
    if (!is_array($data)) jsonResponse(400, ['success' => false, 'message' => 'Format JSON tidak valid.']);
    return $data;
}

function validCategory($db, $value)
{
    if ($value === null || $value === '') return null;
    $id = filter_var($value, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) jsonResponse(422, ['success' => false, 'message' => 'kategori_id harus berupa ID kategori yang valid.']);
    if (!$db->one('SELECT id FROM kategori WHERE id = ?', 'i', [$id])) {
        jsonResponse(422, ['success' => false, 'message' => 'Kategori tidak ditemukan.']);
    }
    return $id;
}

try {
    $db = new Database();
    $method = $_SERVER['REQUEST_METHOD'];

    // GET bersifat publik agar endpoint dapat diuji tanpa login.
    if ($method === 'GET') {
        $id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;
        if (isset($_GET['id']) && (!$id || $id < 1)) {
            jsonResponse(422, ['success' => false, 'message' => 'Parameter id tidak valid.']);
        }
        if ($id) {
            $article = $db->one(
                'SELECT a.id, a.judul, a.isi, a.status, a.tag, a.kategori_id, k.nama AS kategori, a.created_at FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id WHERE a.id = ?',
                'i', [$id]
            );
            if (!$article) jsonResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan.']);
            jsonResponse(200, ['success' => true, 'data' => $article]);
        }
        $articles = $db->all(
            'SELECT a.id, a.judul, a.isi, a.status, a.tag, a.kategori_id, k.nama AS kategori, a.created_at FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id ORDER BY a.id DESC'
        );
        jsonResponse(200, ['success' => true, 'count' => count($articles), 'data' => $articles]);
    }

    // Semua operasi yang mengubah data wajib memakai session login.
    if (!Auth::check()) {
        jsonResponse(401, ['success' => false, 'message' => 'Silakan login untuk melakukan operasi ini.']);
    }

    if ($method === 'POST') {
        $data = requestData();
        $judul = trim((string)($data['judul'] ?? ''));
        $isi = trim((string)($data['isi'] ?? ''));
        $status = (string)($data['status'] ?? 'draft');
        $tag = trim((string)($data['tag'] ?? ''));
        $kategoriId = validCategory($db, $data['kategori_id'] ?? null);

        if ($judul === '' || $isi === '') jsonResponse(422, ['success' => false, 'message' => 'Judul dan isi artikel wajib diisi.']);
        if (mb_strlen($judul) > 180) jsonResponse(422, ['success' => false, 'message' => 'Judul maksimal 180 karakter.']);
        if (!in_array($status, ['draft', 'publikasi'], true)) jsonResponse(422, ['success' => false, 'message' => 'Status harus draft atau publikasi.']);

        $db->execute(
            'INSERT INTO artikel (kategori_id, judul, isi, status, tag) VALUES (?, ?, ?, ?, ?)',
            'issss', [$kategoriId, $judul, $isi, $status, $tag]
        );
        $newId = $db->lastInsertId();
        $created = $db->one('SELECT id, judul, isi, status, tag, kategori_id, created_at FROM artikel WHERE id = ?', 'i', [$newId]);
        jsonResponse(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan.', 'data' => $created]);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $data = requestData();
        $id = filter_var($data['id'] ?? $_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) jsonResponse(422, ['success' => false, 'message' => 'ID artikel wajib berupa angka positif.']);
        $current = $db->one('SELECT * FROM artikel WHERE id = ?', 'i', [$id]);
        if (!$current) jsonResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan.']);

        $judul = trim((string)($data['judul'] ?? $current['judul']));
        $isi = trim((string)($data['isi'] ?? $current['isi']));
        $status = (string)($data['status'] ?? $current['status']);
        $tag = trim((string)($data['tag'] ?? $current['tag']));
        $kategoriInput = array_key_exists('kategori_id', $data) ? $data['kategori_id'] : $current['kategori_id'];
        $kategoriId = validCategory($db, $kategoriInput);

        if ($judul === '' || $isi === '') jsonResponse(422, ['success' => false, 'message' => 'Judul dan isi artikel wajib diisi.']);
        if (mb_strlen($judul) > 180) jsonResponse(422, ['success' => false, 'message' => 'Judul maksimal 180 karakter.']);
        if (!in_array($status, ['draft', 'publikasi'], true)) jsonResponse(422, ['success' => false, 'message' => 'Status harus draft atau publikasi.']);

        $db->execute(
            'UPDATE artikel SET kategori_id = ?, judul = ?, isi = ?, status = ?, tag = ? WHERE id = ?',
            'issssi', [$kategoriId, $judul, $isi, $status, $tag, $id]
        );
        $updated = $db->one('SELECT id, judul, isi, status, tag, kategori_id, created_at FROM artikel WHERE id = ?', 'i', [$id]);
        jsonResponse(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui.', 'data' => $updated]);
    }

    if ($method === 'DELETE') {
        $data = requestData();
        $id = filter_var($_GET['id'] ?? $data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) jsonResponse(422, ['success' => false, 'message' => 'ID artikel wajib berupa angka positif.']);
        $current = $db->one('SELECT id FROM artikel WHERE id = ?', 'i', [$id]);
        if (!$current) jsonResponse(404, ['success' => false, 'message' => 'Artikel tidak ditemukan.']);
        $db->execute('DELETE FROM artikel WHERE id = ?', 'i', [$id]);
        jsonResponse(200, ['success' => true, 'message' => 'Artikel berhasil dihapus.', 'data' => ['id' => $id]]);
    }

    header('Allow: GET, POST, PUT, PATCH, DELETE');
    jsonResponse(405, ['success' => false, 'message' => 'Method tidak diizinkan.']);
} catch (Throwable $e) {
    // Detail error disimpan di log server; tidak dibocorkan ke client.
    error_log('[API artikel] ' . $e->getMessage());
    jsonResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server. Periksa log PHP.']);
}
