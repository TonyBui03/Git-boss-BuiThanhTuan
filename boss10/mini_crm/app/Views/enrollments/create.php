<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Đăng ký lớp cho Học viên</h2>

<form action="/enrollments/store" method="POST">
    <?= Csrf::field() ?>
    <div class="form-group">
        <label for="student_id">Chọn Học viên:</label>
        <select id="student_id" name="student_id" required>
            <option value="">-- Chọn học viên --</option>
            <?php foreach ($students as $st): ?>
                <option value="<?= (int)$st['id'] ?>">
                    <?= htmlspecialchars($st['full_name'] . ' (' . $st['email'] . ')', ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="class_id">Chọn Lớp học:</label>
        <select id="class_id" name="class_id" required>
            <option value="">-- Chọn lớp học --</option>
            <?php foreach ($classes as $cl): ?>
                <option value="<?= (int)$cl['id'] ?>">
                    <?= htmlspecialchars($cl['name'] . ' - ' . $cl['course_title'] . ' [' . $cl['status'] . ']', ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="amount_paid">Số tiền đã đóng (VNĐ):</label>
        <input type="number" id="amount_paid" name="amount_paid" min="0" step="1000" value="0" required>
    </div>

    <button type="submit" class="btn">Xác nhận đăng ký</button>
    <a href="/enrollments" class="btn btn-secondary">Hủy</a>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>