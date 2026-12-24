<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Thêm Lớp học mới</h2>

<form action="/classes/store" method="POST">
    <?= Csrf::field() ?>
    <div class="form-group">
        <label for="course_id">Thuộc Khóa học:</label>
        <select id="course_id" name="course_id" required>
            <option value="">-- Chọn khóa học --</option>
            <?php foreach ($courses as $c): ?>
                <option value="<?= (int)$c['id'] ?>">
                    <?= htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="name">Tên lớp học:</label>
        <input type="text" id="name" name="name" required placeholder="VD: PHP-K02">
    </div>

    <div class="form-group">
        <label for="start_date">Ngày bắt đầu:</label>
        <input type="date" id="start_date" name="start_date" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($class['start_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
        <label for="end_date">Ngày kết thúc:</label>
        <input type="date" id="end_date" name="end_date" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($class['end_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
        <label for="status">Trạng thái:</label>
        <select id="status" name="status">
            <option value="open">open (Đang mở)</option>
            <option value="closed">closed (Đã đóng)</option>
            <option value="completed">completed (Đã hoàn thành)</option>
        </select>
    </div>

    <button type="submit" class="btn">Lưu lớp học</button>
    <a href="/classes" class="btn btn-secondary">Hủy</a>
</form>
<script>
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    function syncEndDateMin() {
        if (startDateInput.value) {
            endDateInput.min = startDateInput.value;
            if (endDateInput.value && endDateInput.value < startDateInput.value) {
                endDateInput.value = startDateInput.value;
            }
        }
    }

    // Chạy ngay khi mở trang edit
    syncEndDateMin();

    // Chạy mỗi khi thay đổi ngày bắt đầu
    startDateInput.addEventListener('change', syncEndDateMin);
</script>
<?php require __DIR__ . '/../layout/footer.php'; ?>