<?php require __DIR__ . '/../layout/header.php'; ?>

<h2>Báo cáo Sĩ số & Doanh thu</h2>

<!-- Các thẻ tổng quan (KPI) -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Tổng Khóa học</div>
        <div class="kpi-value"><?= (int)$summary['total_courses'] ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Tổng Lớp học</div>
        <div class="kpi-value"><?= (int)$summary['total_classes'] ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Tổng Học viên</div>
        <div class="kpi-value"><?= (int)$summary['total_students'] ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Lượt đang học</div>
        <div class="kpi-value"><?= (int)$summary['active_enrollments'] ?></div>
    </div>
    <div class="kpi-card kpi-highlight">
        <div class="kpi-label">Tổng Doanh thu</div>
        <div class="kpi-value"><?= number_format((float)$summary['total_revenue'], 0, ',', '.') ?> đ</div>
    </div>
</div>

<!-- Bảng thống kê chi tiết theo lớp -->
<h3>Chi tiết theo từng lớp học</h3>
<table>
    <thead>
        <tr>
            <th>Lớp học</th>
            <th>Khóa học</th>
            <th>Trạng thái</th>
            <th>Sĩ số (Đang học / Tối đa)</th>
            <th>Đã nghỉ</th>
            <th>Tỉ lệ lấp đầy</th>
            <th>Doanh thu</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($classStats)): ?>
            <tr>
                <td colspan="7" class="text-center">Chưa có dữ liệu lớp học.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($classStats as $row): ?>
                <?php
                    $max = max(1, (int)$row['max_students']);
                    $current = (int)$row['current_students'];
                    $percent = round(($current / $max) * 100);
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['class_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= htmlspecialchars($row['course_title'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $current ?> / <?= (int)$row['max_students'] ?></td>
                    <td><?= (int)$row['dropped_students'] ?></td>
                    <td><?= $percent ?>%</td>
                    <td><strong><?= number_format((float)$row['revenue'], 0, ',', '.') ?> đ</strong></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/../layout/footer.php'; ?>