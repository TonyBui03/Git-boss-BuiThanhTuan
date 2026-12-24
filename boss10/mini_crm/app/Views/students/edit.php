<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Chỉnh sửa Học viên</h2>

<form action="/students/update" method="POST">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">

    <div class="form-group">
        <label for="full_name">Họ và tên:</label>
        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="form-group">
        <label for="phone">Số điện thoại:</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($student['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
        <label for="birth_year">Năm sinh:</label>
        <input type="number" id="birth_year" name="birth_year" min="1900" max="<?= date('Y') ?>" value="<?= htmlspecialchars($student['birth_year'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
        <label for="gender">Giới tính:</label>
        <select id="gender" name="gender">
            <option value="">Chọn giới tính</option>
            <option value="male" <?= isset($student['gender']) && $student['gender'] === 'male' ? 'selected' : '' ?>>Nam</option>
            <option value="female" <?= isset($student['gender']) && $student['gender'] === 'female' ? 'selected' : '' ?>>Nữ</option>
            <option value="other" <?= isset($student['gender']) && $student['gender'] === 'other' ? 'selected' : '' ?>>Khác</option>
        </select>
    </div>

    <div class="form-group">
        <label for="address">Địa chỉ:</label>
        <input type="text" id="address" name="address" value="<?= htmlspecialchars($student['address'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <button type="submit" class="btn">Cập nhật</button>
    <a href="/students" class="btn btn-secondary">Hủy</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>