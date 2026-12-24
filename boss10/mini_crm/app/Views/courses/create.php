<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Thêm Khóa học mới</h2>

<form action="/courses/store" method="POST">
    <?= Csrf::field() ?>
    <div class="form-group">
        <label for="title">Tên khóa học:</label>
        <input type="text" id="title" name="title" required placeholder="VD: PHP & MySQL Thực Chiến">
    </div>

    <div class="form-group">
        <label for="description">Mô tả:</label>
        <textarea id="description" name="description" rows="4" placeholder="Nhập mô tả ngắn về khóa học..."></textarea>
    </div>

    <div class="form-group">
        <label for="tuition_fee">Học phí (VNĐ):</label>
        <input type="number" id="tuition_fee" name="tuition_fee" min="0" step="1000" required value="0">
    </div>

    <button type="submit" class="btn">Lưu khóa học</button>
    <a href="/courses" class="btn btn-secondary">Hủy</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>