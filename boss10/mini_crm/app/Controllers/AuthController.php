<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // Hiển thị form đăng nhập
    public function showLogin() {
        if (Auth::check()) {
            header('Location: /courses');
            exit;
        }
        require __DIR__ . '/../Views/auth/login.php';
    }

    // Xử lý đăng nhập
    public function login() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByEmail($email);

        // Dùng password_verify để so sánh mật khẩu nhập vào với mật khẩu đã hash trong DB
        if (!$user || !password_verify($password, $user['password'])) {
            $error = "Email hoặc mật khẩu không đúng.";
            require __DIR__ . '/../Views/auth/login.php';
            return;
        }

        // Chống Session Fixation: tạo lại session ID mới sau khi đăng nhập thành công
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        header('Location: /courses');
        exit;
    }

    // Đăng xuất
    public function logout() {
        session_unset();
        session_destroy();
        header('Location: /login');
        exit;
    }
}