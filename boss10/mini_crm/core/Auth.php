<?php
class Auth {

    public static function check() {
        return isset($_SESSION['user']);
    }

    public static function user() {
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin() {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    // Bắt buộc phải là Admin (chặn quyền phía server - trả về 403 Forbidden)
    public static function requireAdmin() {
        self::requireLogin();
        $role = $_SESSION['user']['role'] ?? '';
        if ($role !== 'admin') {
            http_response_code(403);
            die("Lỗi 403 Forbidden: Bạn không có quyền truy cập trang này.");
        }
    }
}
