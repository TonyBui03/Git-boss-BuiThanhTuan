<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Danh sách Học viên</h2>
<a href="/students/create" class="btn">+ Thêm học viên mới</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Họ và tên</th>
            <th>Email</th>
            <th>Số điện thoại</th>
            <th>Năm sinh</th>
            <th>Giới tính</th>
            <th>Địa chỉ</th>
            <th style="width: 150px;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($students)): ?>
            <tr>
                <td colspan="5" style="text-align: center;">Chưa có học viên nào.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($students as $st): ?>
            <tr>
                <td><?= (int)$st['id'] ?></td>
                <td><?= htmlspecialchars($st['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($st['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($st['phone'] ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($st['birth_year'] ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($st['gender'] ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($st['address'] ?? 'Chưa cập nhật', ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="/students/edit?id=<?= (int)$st['id'] ?>" class="btn btn-secondary">Sửa</a>
                    <form action="/students/delete" method="POST" style="display:inline;" onsubmit="return confirm('Xóa học viên này?');">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$st['id'] ?>">
                        <button type="submit" class="btn btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>