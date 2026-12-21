<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

$user = requireLogin();
$regId = (string) ($_GET['id'] ?? '');
$records = readJsonLocked(REGISTRATIONS_FILE);

$target = null;
foreach ($records as $r) {
    if ($r['id'] === $regId) {
        $target = $r;
        break;
    }
}

if ($target === null) {
    http_response_code(404);
    exit('Không tìm thấy đơn đăng ký.');
}

// Kiểm tra quyền: chỉ Admin hoặc chủ đơn mới được xem ảnh
$isOwner = ($target['user_id'] ?? null) === $user['id']
    || strtolower($target['email'] ?? '') === strtolower($user['email']);

if ($user['role'] !== 'admin' && !$isOwner) {
    http_response_code(403);
    exit('Bạn không có quyền xem tài liệu này.');
}

$safeFile = basename($target['id_card']);
$fullPath = UPLOAD_DIR . '/' . $safeFile;
if (!file_exists($fullPath)) {
    http_response_code(404);
    exit('File ảnh không tồn tại.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
header('Content-Type: ' . $finfo->file($fullPath));
header('Content-Length: ' . filesize($fullPath));
readfile($fullPath);