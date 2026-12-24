<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Danh sách Khóa học</h2>
<a href="/courses/create" class="btn">+ Thêm khóa học mới</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên khóa học</th>
            <th>Mô tả</th>
            <th>Học phí</th>
            <th style="width: 150px;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($courses)): ?>
            <tr>
                <td colspan="5" style="text-align: center;">Chưa có khóa học nào.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($courses as $c): ?>
            <tr>
                <td><?= (int)$c['id'] ?></td>
                <td><?= htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($c['description'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format($c['tuition_fee'], 0, ',', '.') ?> đ</td>
                <td>
                    <a href="/courses/edit?id=<?= (int)$c['id'] ?>" class="btn btn-secondary">Sửa</a>
                    
                    <form action="/courses/delete" method="POST" style="display:inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa khóa học này?');">              
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                        <button type="submit" class="btn btn-danger">Xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>