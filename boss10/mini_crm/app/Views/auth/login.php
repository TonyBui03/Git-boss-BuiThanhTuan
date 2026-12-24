<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Mini CRM</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="login-body">
    <h2>Đăng nhập Mini CRM</h2>

    <?php if (!empty($error)): ?>
        <p class="error-text">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="/login" method="POST">
        <?= Csrf::field() ?>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required placeholder="admin@gmail.com">
        </div>

        <div class="form-group">
            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" required placeholder="password">
        </div>

        <button type="submit" class="btn">Đăng nhập</button>
    </form>

    <div class="seed-box">
        <strong>Tài khoản seed:</strong><br>
        Admin: <code>admin@gmail.com</code> / <code>123456</code><br>
        Học viên: <code>student@gmail.com</code> / <code>123456</code>
    </div>
</body>
</html>