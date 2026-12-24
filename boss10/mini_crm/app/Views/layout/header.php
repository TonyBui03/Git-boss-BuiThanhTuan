<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini CRM Lớp học</title>
    <!-- Nạp file CSS riêng từ thư mục public/css/ -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <nav>
        <a href="/courses">Khóa học</a>
        <a href="/classes">Lớp học</a>
        <a href="/students">Học viên</a>
        <a href="/enrollments">Đăng ký lớp</a>
        <?php if (Auth::check() && Auth::user()['role'] === 'admin'): ?>
            <a href="/reports">Báo cáo</a>
        <?php endif; ?>
        <?php if (Auth::check()): ?>
            <span style="float: right;">
                Xin chào, <strong><?= htmlspecialchars(Auth::user()['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                (<?= htmlspecialchars(Auth::user()['role'], ENT_QUOTES, 'UTF-8') ?>)
                <form action="/logout" method="POST" style="display:inline; margin-left: 8px;">
                    <?= Csrf::field() ?>
                    <button type="submit" class="btn btn-danger" style="padding: 4px 10px; font-size: 12px;">Đăng xuất</button>
                </form>
            </span>
        <?php endif; ?>
    </nav>