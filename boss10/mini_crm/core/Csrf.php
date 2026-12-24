<?php
class Csrf {
    // 1. Lấy hoặc sinh mới CSRF token lưu vào Session
    public static function token() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // 2. Tạo nhanh thẻ input ẩn để nhúng vào các thẻ <form>
    public static function field() {
        $token = self::token();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    // 3. Kiểm tra CSRF token gửi lên từ POST
    public static function verify() {
        $sentToken = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        // Dùng hash_equals để chống tấn công timing attack
        if ($sessionToken === '' || !hash_equals($sessionToken, $sentToken)) {
            http_response_code(403);
            die("403 Forbidden - Yêu cầu không hợp lệ (CSRF Token sai hoặc bị thiếu).");
        }
    }
}