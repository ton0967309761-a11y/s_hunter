<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/storage.php';

$store = new DataStore(__DIR__ . '/data/items.json');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = $_GET['action'] ?? '';

function jsonResponse(array $data, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function handleFileUpload(): array
{
    if (empty($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
        return ['file_name' => '', 'file_path' => ''];
    }

    $file = $_FILES['file'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        jsonResponse(['error' => 'อัปโหลดไฟล์ไม่สำเร็จ (Error code: ' . $file['error'] . ')'], 400);
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $originalName = basename($file['name']);
    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
    $safeName = uniqid('file_', true) . ($ext ? '.' . preg_replace('/[^a-zA-Z0-9]/', '', $ext) : '');
    $destPath = $uploadDir . '/' . $safeName;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        jsonResponse(['error' => 'ไม่สามารถบันทึกไฟล์ที่อัปโหลดได้'], 500);
    }

    return [
        'file_name' => $originalName,
        'file_path' => 'uploads/' . $safeName,
    ];
}

if ($method === 'GET') {
    $items = $store->getAll();
    $stats = [
        'total' => count($items),
        'exam' => count(array_filter($items, fn($i) => ($i['category'] ?? '') === 'exam')),
        'game' => count(array_filter($items, fn($i) => ($i['category'] ?? '') === 'game')),
        'other' => count(array_filter($items, fn($i) => ($i['category'] ?? '') === 'other')),
        'favorite' => count(array_filter($items, fn($i) => !empty($i['favorite']))),
    ];
    jsonResponse(['items' => $items, 'stats' => $stats]);
}

if ($method === 'POST') {
    if ($action === 'verify_pass') {
        $payload = json_decode(file_get_contents('php://input') ?: '{}', true);
        $code = trim((string)($payload['code'] ?? ''));
        $passFile = __DIR__ . '/past.tex';
        $codes = [];
        if (file_exists($passFile)) {
            $decoded = json_decode(file_get_contents($passFile) ?: '[]', true);
            if (is_array($decoded)) {
                $codes = array_map(fn($c) => trim((string)$c), $decoded);
            }
        }
        if ($code !== '' && in_array($code, $codes, true)) {
            jsonResponse(['valid' => true]);
        }
        jsonResponse(['valid' => false, 'error' => 'รหัสผ่านไม่ถูกต้อง'], 403);
    }

    if ($action === 'toggle_favorite') {
        $payload = json_decode(file_get_contents('php://input') ?: '{}', true);
        $id = (string)($payload['id'] ?? '');
        $updated = $store->toggleFavorite($id);
        if (!$updated) {
            jsonResponse(['error' => 'ไม่พบข้อมูล'], 404);
        }
        jsonResponse(['item' => $updated]);
    }

    if ($action === 'delete') {
        $payload = json_decode(file_get_contents('php://input') ?: '{}', true);
        $id = (string)($payload['id'] ?? '');
        if (!$store->delete($id)) {
            jsonResponse(['error' => 'ไม่พบข้อมูล'], 404);
        }
        jsonResponse(['deleted' => true]);
    }

    $id = trim((string)($_POST['id'] ?? ''));
    $title = trim((string)($_POST['title'] ?? ''));
    if ($title === '') {
        jsonResponse(['error' => 'กรุณากรอกชื่อรายการ'], 400);
    }

    $uploaded = handleFileUpload();
    $input = [
        'title' => $title,
        'category' => $_POST['category'] ?? 'other',
        'tag' => $_POST['tag'] ?? '',
        'description' => $_POST['description'] ?? '',
        'url' => $_POST['url'] ?? '',
        'favorite' => !empty($_POST['favorite']) && $_POST['favorite'] !== '0' && $_POST['favorite'] !== 'false',
    ];
    if ($uploaded['file_path'] !== '') {
        $input['file_name'] = $uploaded['file_name'];
        $input['file_path'] = $uploaded['file_path'];
    }

    if ($id !== '') {
        $updated = $store->update($id, $input);
        if (!$updated) {
            jsonResponse(['error' => 'ไม่พบข้อมูลที่ต้องการแก้ไข'], 404);
        }
        jsonResponse(['item' => $updated]);
    }

    $created = $store->create($input);
    jsonResponse(['item' => $created], 201);
}

jsonResponse(['error' => 'Method not allowed'], 405);
