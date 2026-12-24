<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Danh sách Lớp học</h2>
<a href="/classes/create" class="btn">+ Thêm lớp học mới</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên lớp</th>
            <th>Khóa học</th>
            <th>Ngày khai giảng</th>
            <th>Sĩ số tối đa</th>
            <th>Trạng thái</th>
            <th style="width: 150px;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($classes)): ?>
            <tr>
                <td colspan="7" style="text-align: center;">Chưa có lớp học nào.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($classes as $cl): ?>
            <tr>
                <td><?= (int)$cl['id'] ?></td>
                <td><?= htmlspecialchars($cl['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($cl['course_title'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($cl['start_date'] ?? 'Chưa xác định', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= (int)$cl['max_students'] ?></td>
                <td><?= htmlspecialchars($cl['status'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="/classes/edit?id=<?= (int)$cl['id'] ?>" class="btn btn-secondary">Sửa</a>
                    <form action="/classes/delete" method="POST" style="display:inline;" onsubmit="return confirm('Xóa lớp học này?');">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$cl['id'] ?>">
                        <button type="submit" class="btn btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>