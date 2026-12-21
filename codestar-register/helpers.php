<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

const DATA_DIR = __DIR__ . '/data';
const UPLOAD_DIR = __DIR__ . '/uploads';
const USERS_FILE = DATA_DIR . '/users.json';
const REGISTRATIONS_FILE = DATA_DIR . '/registrations.json';

// Khởi tạo thư mục và dữ liệu mẫu nếu chưa có
function initStorage(): void
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
        // Chặn thực thi script trong thư mục upload (Apache)
        file_put_contents(UPLOAD_DIR . '/.htaccess', "php_flag engine off\nOptions -Indexes\n");
    }

    if (!file_exists(USERS_FILE)) {
        $defaultUsers = [
            [
                'id' => 'u_admin',
                'username' => 'admin',
                'name' => 'Quản trị viên Codestar',
                'email' => 'admin@codestar.vn',
                'role' => 'admin',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            ],
            [
                'id' => 'u_sv1',
                'username' => 'hocvien1',
                'name' => 'Nguyễn Văn A',
                'email' => 'hocvien1@gmail.com',
                'role' => 'student',
                'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
            ],
        ];
        writeJsonLocked(USERS_FILE, $defaultUsers);
    }

    if (!file_exists(REGISTRATIONS_FILE)) {
        writeJsonLocked(REGISTRATIONS_FILE, []);
    }
}

// 1. Chống XSS: Bọc htmlspecialchars cho mọi dữ liệu in ra HTML
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// 2. Chống CSRF: Tạo và kiểm tra token
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// 3. Flash Message
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// 4. Đọc / Ghi JSON an toàn có khoá file bằng flock
function readJsonLocked(string $filePath): array
{
    if (!file_exists($filePath)) {
        return [];
    }

    $fp = fopen($filePath, 'r');
    if ($fp === false) {
        return [];
    }

    $data = [];
    if (flock($fp, LOCK_SH)) { // Khoá đọc dùng chung
        $content = stream_get_contents($fp);
        if ($content !== false && trim($content) !== '') {
            $decoded = json_decode($content, true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }
        flock($fp, LOCK_UN);
    }
    fclose($fp);

    return $data;
}

function writeJsonLocked(string $filePath, array $data): bool
{
    $fp = fopen($filePath, 'c+'); // Mở để đọc/ghi, tạo mới nếu chưa có
    if ($fp === false) {
        return false;
    }

    $success = false;
    if (flock($fp, LOCK_EX)) { // Khoá độc quyền khi ghi để tránh race condition
        ftruncate($fp, 0);
        rewind($fp);
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json !== false && fwrite($fp, $json) !== false) {
            fflush($fp);
            $success = true;
        }
        flock($fp, LOCK_UN);
    }
    fclose($fp);

    return $success;
}

// Thêm 1 bản ghi mới vào JSON an toàn tuyệt đối (đọc + sửa + ghi trong cùng 1 LOCK_EX)
function appendRegistrationLocked(array $newRecord): bool
{
    $fp = fopen(REGISTRATIONS_FILE, 'c+');
    if ($fp === false) {
        return false;
    }

    $success = false;
    if (flock($fp, LOCK_EX)) {
        $content = stream_get_contents($fp);
        $records = [];
        if ($content !== false && trim($content) !== '') {
            $decoded = json_decode($content, true);
            if (is_array($decoded)) {
                $records = $decoded;
            }
        }
        $records[] = $newRecord;

        ftruncate($fp, 0);
        rewind($fp);
        $json = json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json !== false && fwrite($fp, $json) !== false) {
            fflush($fp);
            $success = true;
        }
        flock($fp, LOCK_UN);
    }
    fclose($fp);

    return $success;
}

// 5. Quản lý Auth / Session
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireLogin(): array
{
    $user = currentUser();
    if ($user === null) {
        setFlash('error', 'Vui lòng đăng nhập để tiếp tục.');
        header('Location: login.php');
        exit;
    }
    return $user;
}

// 6. Xử lý Upload ảnh an toàn (CCCD / Thẻ sinh viên)
function handleSafeImageUpload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Vui lòng tải lên ảnh CCCD hoặc thẻ sinh viên hợp lệ.'];
    }

    // Giới hạn dung lượng tối đa 2MB
    $maxBytes = 2 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        return ['ok' => false, 'error' => 'Dung lượng ảnh không được vượt quá 2MB.'];
    }

    // Kiểm tra MIME type thực tế bằng finfo (không tin $_FILES['type'])
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'error' => 'Chỉ chấp nhận định dạng ảnh JPG, PNG hoặc WEBP.'];
    }

    // Đổi tên file ngẫu nhiên để tránh Path Traversal & ghi đè
    $ext = $allowedMimes[$mime];
    $newFileName = bin2hex(random_bytes(16)) . '.' . $ext;
    $destination = UPLOAD_DIR . '/' . $newFileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['ok' => false, 'error' => 'Không thể lưu file ảnh. Vui lòng thử lại.'];
    }

    return ['ok' => true, 'filename' => $newFileName];
}

// Khởi chạy storage
initStorage();