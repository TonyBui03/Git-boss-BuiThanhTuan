<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Chỉnh sửa Lớp học</h2>

<form action="/classes/update" method="POST">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="<?= (int)$class['id'] ?>">

    <div class="form-group">
        <label for="course_id">Thuộc Khóa học:</label>
        <select id="course_id" name="course_id" required>
            <?php foreach ($courses as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= ($c['id'] == $class['course_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="name">Tên lớp học:</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($class['name'], ENT_QUOTES, 'UTF-8') ?>" required>
    </div>

    <div class="form-group">
        <label for="start_date">Ngày bắt đầu:</label>
        <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($class['start_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
        <label for="end_date">Ngày kết thúc:</label>
        <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($class['end_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>" min="<?= htmlspecialchars($class['start_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
        <label for="max_students">Sĩ số tối đa:</label>
        <input type="number" id="max_students" name="max_students" min="1" value="<?= (int)$class['max_students'] ?>" required>
    </div>

    <div class="form-group">
        <label for="status">Trạng thái:</label>
        <select id="status" name="status">
            <option value="open" <?= $class['status'] === 'open' ? 'selected' : '' ?>>open (Đang mở)</option>
            <option value="closed" <?= $class['status'] === 'closed' ? 'selected' : '' ?>>closed (Đã đóng)</option>
            <option value="completed" <?= $class['status'] === 'completed' ? 'selected' : '' ?>>completed (Đã hoàn thành)</option>
        </select>
    </div>

    <button type="submit" class="btn">Cập nhật</button>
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