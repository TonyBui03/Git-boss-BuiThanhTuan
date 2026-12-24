<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Chỉnh sửa Khóa học</h2>

<form action="/courses/update" method="POST">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int)$course['id'] ?>">

    <div class="form-group">
        <label for="title">Tên khóa học:</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="form-group">
        <label for="description">Mô tả:</label>
        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($course['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="form-group">
        <label for="tuition_fee">Học phí (VNĐ):</label>
        <input type="number" id="tuition_fee" name="tuition_fee" value="<?= htmlspecialchars($course['tuition_fee'], ENT_QUOTES, 'UTF-8') ?>" min="0" step="1000" required>
    </div>

    <button type="submit" class="btn">Cập nhật</button>
    <a href="/courses" class="btn btn-secondary">Hủy</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>