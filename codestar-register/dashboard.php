<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

$user = requireLogin();
$flash = getFlash();
$allRegistrations = readJsonLocked(REGISTRATIONS_FILE);

if ($user['role'] === 'admin') {
    $visibleRegistrations = $allRegistrations;
} else {
    // Học viên chỉ xem được đơn có user_id hoặc email trùng với tài khoản
    $visibleRegistrations = array_filter($allRegistrations, function (array $item) use ($user): bool {
        return ($item['user_id'] ?? null) === $user['id']
            || strtolower($item['email'] ?? '') === strtolower($user['email']);
    });
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn đăng ký - Codestar</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; padding: 24px; color: #1f2937; }
        .container { max-width: 960px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.06); }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .top a { text-decoration: none; color: #4f46e5; font-weight: 600; margin-left: 12px; }
        .alert-success { background: #ecfdf5; color: #065f46; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; }
        th { background: #eef2ff; }
    </style>
</head>
<body>
<div class="container">
    <div class="top">
        <div>
            <h2 style="margin:0;">Danh sách đơn đăng ký</h2>
            <small>Vai trò: <strong><?= e($user['role'] === 'admin' ? 'Quản trị viên (xem tất cả)' : 'Học viên (chỉ xem đơn của bạn)') ?></strong></small>
        </div>
        <div>
            <a href="index.php">+ Đăng ký mới</a>
            <a href="logout.php">Đăng xuất</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert-success"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if (empty($visibleRegistrations)): ?>
        <p>Chưa có đơn đăng ký nào.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Họ tên</th>
                    <th>Email / SĐT</th>
                    <th>Khoá học</th>
                    <th>Ảnh CCCD/Thẻ SV</th>
                    <th>Ngày gửi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($visibleRegistrations as $reg): ?>
                    <tr>
                        <td><strong><?= e($reg['id']) ?></strong></td>
                        <td><?= e($reg['fullname']) ?></td>
                        <td><?= e($reg['email']) ?><br><?= e($reg['phone']) ?></td>
                        <td><?= e($reg['course']) ?></td>
                        <td>
                            <a href="view_file.php?id=<?= e($reg['id']) ?>" target="_blank">Xem ảnh</a>
                        </td>
                        <td><?= e($reg['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>