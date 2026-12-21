<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

$user = currentUser();
$flash = getFlash();
$errors = [];

$old = [
    'fullname' => $user['name'] ?? '',
    'email'    => $user['email'] ?? '',
    'phone'    => '',
    'course'   => 'FE',
    'note'     => '',
];

$courses = [
    'FE'        => 'Frontend Developer (FE)',
    'BE'        => 'Backend Developer (BE)',
    'FULLSTACK' => 'Fullstack Developer',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Kiểm tra CSRF
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Phiên làm việc không hợp lệ (lỗi CSRF). Vui lòng tải lại trang.';
    } else {
        $old['fullname'] = trim((string) ($_POST['fullname'] ?? ''));
        $old['email']    = trim((string) ($_POST['email'] ?? ''));
        $old['phone']    = trim((string) ($_POST['phone'] ?? ''));
        $old['course']   = trim((string) ($_POST['course'] ?? ''));
        $old['note']     = trim((string) ($_POST['note'] ?? ''));

        // 2. Validate bằng Regex
        if (!preg_match('/^[\p{L}\s]{2,60}$/u', $old['fullname'])) {
            $errors[] = 'Họ tên chỉ chứa chữ cái và khoảng trắng (2 - 60 ký tự).';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không đúng định dạng.';
        }
        if (!preg_match('/^0[3|5|7|8|9]\d{8}$/', $old['phone'])) {
            $errors[] = 'Số điện thoại Việt Nam phải gồm 10 số (VD: 0912345678).';
        }
        if (!array_key_exists($old['course'], $courses)) {
            $errors[] = 'Khoá học đã chọn không hợp lệ.';
        }

        // 3. Validate & lưu ảnh upload an toàn
        $uploadedFileName = null;
        if (empty($errors)) {
            $uploadResult = handleSafeImageUpload($_FILES['id_card'] ?? []);
            if (!$uploadResult['ok']) {
                $errors[] = $uploadResult['error'];
            } else {
                $uploadedFileName = $uploadResult['filename'];
            }
        }

        // 4. Lưu vào JSON bằng khoá flock
        if (empty($errors) && $uploadedFileName !== null) {
            $record = [
                'id'         => 'REG-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8)),
                'user_id'    => $user['id'] ?? null,
                'fullname'   => $old['fullname'],
                'email'      => $old['email'],
                'phone'      => $old['phone'],
                'course'     => $old['course'],
                'note'       => $old['note'],
                'id_card'    => $uploadedFileName,
                'created_at' => date('Y-m-d H:i:s'),
            ];

            if (appendRegistrationLocked($record)) {
                setFlash('success', "Đăng ký thành công! Mã đơn của bạn là: {$record['id']}");
                header('Location: ' . ($user ? 'dashboard.php' : 'index.php'));
                exit;
            } else {
                $errors[] = 'Lỗi hệ thống khi lưu dữ liệu.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cổng đăng ký học Codestar</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; padding: 24px; color: #1f2937; }
        .nav { max-width: 720px; margin: 0 auto 16px; display: flex; justify-content: space-between; align-items: center; }
        .nav a { text-decoration: none; color: #4f46e5; font-weight: 600; margin-left: 12px; }
        .card { max-width: 720px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.06); }
        .group { margin-bottom: 14px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        button { background: #4f46e5; color: #fff; border: none; padding: 12px 18px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; }
        button:hover { background: #4338ca; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    </style>
</head>
<body>
<div class="nav">
    <strong>CODESTAR PORTAL</strong>
    <div>
        <?php if ($user): ?>
            <span>Xin chào, <?= e($user['name']) ?></span>
            <a href="dashboard.php">Quản lý đơn</a>
            <a href="logout.php">Đăng xuất</a>
        <?php else: ?>
            <a href="login.php">Đăng nhập</a>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <h2 style="margin-top:0;">Cổng đăng ký học Codestar</h2>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="group">
            <label for="fullname">Họ và tên *</label>
            <input type="text" id="fullname" name="fullname" value="<?= e($old['fullname']) ?>" required>
        </div>

        <div class="group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required>
        </div>

        <div class="group">
            <label for="phone">Số điện thoại (10 số VN) *</label>
            <input type="text" id="phone" name="phone" placeholder="0912345678" value="<?= e($old['phone']) ?>" required>
        </div>

        <div class="group">
            <label for="course">Khoá học *</label>
            <select id="course" name="course">
                <?php foreach ($courses as $code => $label): ?>
                    <option value="<?= e($code) ?>" <?= $old['course'] === $code ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="group">
            <label for="id_card">Ảnh CCCD / Thẻ sinh viên (JPG, PNG, WEBP, tối đa 2MB) *</label>
            <input type="file" id="id_card" name="id_card" accept=".jpg,.jpeg,.png,.webp" required>
        </div>

        <div class="group">
            <label for="note">Ghi chú thêm</label>
            <textarea id="note" name="note" rows="3"><?= e($old['note']) ?></textarea>
        </div>

        <button type="submit">Gửi đơn đăng ký</button>
    </form>
</div>
</body>
</html>