<?php
// login.php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

if (currentUser() !== null) {
    header('Location: dashboard.php');
    exit;
}

$flash = getFlash();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Lỗi xác thực CSRF.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $users = readJsonLocked(USERS_FILE);
        $found = null;
        foreach ($users as $u) {
            if ($u['username'] === $username && password_verify($password, $u['password_hash'])) {
                $found = $u;
                break;
            }
        }

        if ($found !== null) {
            session_regenerate_id(true);
            unset($found['password_hash']);
            $_SESSION['user'] = $found;
            setFlash('success', 'Đăng nhập thành công!');
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Sai tên đăng nhập hoặc mật khẩu.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Codestar</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; display: flex; justify-content: center; padding-top: 60px; }
        .card { width: 380px; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.06); }
        input { width: 100%; padding: 10px; margin: 6px 0 14px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 11px; background: #4f46e5; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .alert-error { background: #fef2f2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 12px; font-size: 14px; }
        .hint { font-size: 12px; color: #6b7280; margin-top: 14px; background: #f9fafb; padding: 10px; border-radius: 8px; }
    </style>
</head>
<body>
<div class="card">
    <h2 style="margin-top:0;">Đăng nhập</h2>
    <?php if ($flash): ?><div class="alert-error"><?= e($flash['message']) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert-error"><?= e($error) ?></div><?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Tên đăng nhập</label>
        <input type="text" name="username" required>
        <label>Mật khẩu</label>
        <input type="password" name="password" required>
        <button type="submit">Đăng nhập</button>
    </form>

    <div class="hint">
        <strong>Tài khoản mẫu:</strong><br>
        Admin: <code>admin</code> / <code>admin123</code><br>
        Học viên: <code>hocvien1</code> / <code>123456</code>
    </div>
    <p style="text-align:center; font-size:13px;"><a href="index.php">← Quay lại form đăng ký</a></p>
</div>
</body>
</html>