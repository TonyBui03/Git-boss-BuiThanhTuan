<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Danh sách Đăng ký lớp</h2>
<a href="/enrollments/create" class="btn">+ Đăng ký lớp cho học viên</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Học viên</th>
            <th>Lớp học (Khóa học)</th>
            <th>Học phí đã đóng</th>
            <th>Ngày đăng ký</th>
            <th>Trạng thái</th>
            <th style="width: 190px;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($enrollments)): ?>
            <tr>
                <td colspan="7" style="text-align: center;">Chưa có lượt đăng ký nào.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($enrollments as $e): ?>
            <tr>
                <td><?= (int)$e['id'] ?></td>
                <td>
                    <strong><?= htmlspecialchars($e['student_name'], ENT_QUOTES, 'UTF-8') ?></strong><br>
                    <small><?= htmlspecialchars($e['student_email'], ENT_QUOTES, 'UTF-8') ?></small>
                </td>
                <td>
                    <?= htmlspecialchars($e['class_name'], ENT_QUOTES, 'UTF-8') ?><br>
                    <small><?= htmlspecialchars($e['course_title'], ENT_QUOTES, 'UTF-8') ?></small>
                </td>
                <td><?= number_format($e['amount_paid'], 0, ',', '.') ?> đ</td>
                <td><?= htmlspecialchars($e['enrolled_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $e['status'] === 'active' ? 'Đang học' : 'Đã nghỉ' ?></td>
                <td>
                    <form action="/enrollments/toggle" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
                        <input type="hidden" name="status" value="<?= htmlspecialchars($e['status'], ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit" class="btn btn-secondary">
                            <?= $e['status'] === 'active' ? 'Báo nghỉ' : 'Học lại' ?>
                        </button>
                    </form>
                    <form action="/enrollments/delete" method="POST" style="display:inline;" onsubmit="return confirm('Xóa lượt đăng ký này?');">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
                        <button type="submit" class="btn btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>