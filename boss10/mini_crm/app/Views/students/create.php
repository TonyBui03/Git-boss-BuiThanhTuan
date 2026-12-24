<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Thêm Học viên mới</h2>

<form action="/students/store" method="POST">
    <div class="form-group">
        <label for="full_name">Họ và tên:</label>
        <input type="text" id="full_name" name="full_name" required placeholder="VD: Nguyễn Văn A">
    </div>

    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required placeholder="VD: nguyenvana@gmail.com">
    </div>

    <div class="form-group">
        <label for="phone">Số điện thoại:</label>
        <input type="text" id="phone" name="phone" placeholder="VD: 0912345678">
    </div>

    <div class="form-group">
        <label for="birth_year">Năm sinh:</label>
        <input type="number" id="birth_year" name="birth_year" min="1900" max="<?= date('Y') ?>" placeholder="VD: 1990">
    </div>

    <div class="form-group">
        <label for="gender">Giới tính:</label>
        <select id="gender" name="gender">
            <option value="">Chọn giới tính</option>
            <option value="male">Nam</option>
            <option value="female">Nữ</option>
            <option value="other">Khác</option>
        </select>
    </div>

    <div class="form-group">
        <label for="address">Địa chỉ:</label>
        <input type="text" id="address" name="address" placeholder="VD: 123 Đường ABC, Quận XYZ">
    </div>
    <?= Csrf::field() ?>
    <button type="submit" class="btn">Lưu học viên</button>
    <a href="/students" class="btn btn-secondary">Hủy</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>
