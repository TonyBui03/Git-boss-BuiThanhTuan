<?php
declare(strict_types=1);

// Hàm escape dữ liệu để chống XSS (bắt buộc cho mọi dữ liệu in ra)
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Hàm định dạng tiền tệ VND
function formatVnd(int $amount): string
{
    return number_format($amount, 0, ',', '.') . ' đ';
}

// Hàm lấy thông tin khoá học bằng biểu thức match
function getCourseInfo(string $courseCode): ?array
{
    return match ($courseCode) {
        'FE' => [
            'name' => 'Frontend Developer (FE)',
            'price' => 6_000_000,
        ],
        'BE' => [
            'name' => 'Backend Developer (BE)',
            'price' => 7_500_000,
        ],
        'FULLSTACK' => [
            'name' => 'Fullstack Developer',
            'price' => 12_000_000,
        ],
        default => null,
    };
}

// Hàm tính tiền giảm giá (giả định một số mã giảm giá mẫu)
function calculateDiscount(int $basePrice, string $coupon): ?array
{
    $normalized = strtoupper(trim($coupon));

    if ($normalized === '') {
        return ['amount' => 0, 'label' => 'Không áp dụng'];
    }

    return match ($normalized) {
        'CODESTAR10' => [
            'amount' => (int) round($basePrice * 0.10),
            'label' => 'Giảm 10%',
        ],
        'VIP20' => [
            'amount' => (int) round($basePrice * 0.20),
            'label' => 'Giảm 20%',
        ],
        'SAVE500K' => [
            'amount' => min(500_000, $basePrice),
            'label' => 'Giảm 500.000 đ',
        ],
        default => null, // Mã không hợp lệ
    };
}

// Hàm tạo lịch thanh toán chi tiết từng tháng
function buildPaymentSchedule(int $finalPrice, bool $isInstallment): array
{
    if (!$isInstallment) {
        return [
            [
                'month' => 1,
                'title' => 'Thanh toán toàn bộ',
                'amount' => $finalPrice,
                'remaining' => 0,
            ],
        ];
    }

    $months = 3;
    $monthlyAmount = intdiv($finalPrice, $months);
    $remainder = $finalPrice % $months;
    $schedule = [];
    $remaining = $finalPrice;

    for ($i = 1; $i <= $months; $i++) {
        // Cộng phần dư vào tháng cuối để tổng khớp chính xác
        $pay = ($i === $months) ? $monthlyAmount + $remainder : $monthlyAmount;
        $remaining -= $pay;

        $schedule[] = [
            'month' => $i,
            'title' => "Kỳ trả góp tháng {$i}",
            'amount' => $pay,
            'remaining' => max(0, $remaining),
        ];
    }

    return $schedule;
}

// Khởi tạo biến trạng thái
$course = '';
$coupon = '';
$paymentType = 'installment'; // Mặc định chọn trả góp 3 tháng
$errors = [];
$result = null;

// Xử lý khi submit form bằng POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = trim((string) ($_POST['course'] ?? ''));
    $coupon = trim((string) ($_POST['coupon'] ?? ''));
    $paymentType = trim((string) ($_POST['payment_type'] ?? ''));

    // 1. Kiểm tra khoá học
    $courseInfo = null;
    if ($course === '') {
        $errors[] = 'Vui lòng chọn một khoá học.';
    } else {
        $courseInfo = getCourseInfo($course);
        if ($courseInfo === null) {
            $errors[] = 'Khoá học đã chọn không hợp lệ.';
        }
    }

    // 2. Kiểm tra hình thức thanh toán
    if (!in_array($paymentType, ['full', 'installment'], true)) {
        $errors[] = 'Vui lòng chọn hình thức thanh toán hợp lệ.';
    }

    // 3. Kiểm tra mã giảm giá (nếu có nhập)
    $discountInfo = null;
    if ($courseInfo !== null) {
        $discountInfo = calculateDiscount($courseInfo['price'], $coupon);
        if ($discountInfo === null) {
            $errors[] = "Mã giảm giá \"{$coupon}\" không hợp lệ.";
        }
    }

    // 4. Tính toán kết quả khi không có lỗi
    if (empty($errors) && $courseInfo !== null && $discountInfo !== null) {
        $basePrice = $courseInfo['price'];
        $discountAmount = $discountInfo['amount'];
        $finalPrice = max(0, $basePrice - $discountAmount);
        $isInstallment = ($paymentType === 'installment');

        $result = [
            'course_name' => $courseInfo['name'],
            'base_price' => $basePrice,
            'coupon' => $coupon !== '' ? strtoupper($coupon) : 'Không có',
            'discount_label' => $discountInfo['label'],
            'discount_amount' => $discountAmount,
            'final_price' => $finalPrice,
            'payment_label' => $isInstallment ? 'Trả góp 3 tháng (0% lãi suất)' : 'Thanh toán 1 lần',
            'schedule' => buildPaymentSchedule($finalPrice, $isInstallment),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Máy tính học phí Codestar</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { background: #f3f4f6; color: #1f2937; margin: 0; padding: 32px 16px; }
        .container { max-width: 680px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 14px; box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
        h1 { margin-top: 0; font-size: 24px; color: #312e81; }
        .subtitle { color: #6b7280; margin-top: -6px; margin-bottom: 24px; font-size: 14px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
        select, input[type="text"] { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; }
        .radio-group { display: flex; gap: 20px; margin-top: 6px; }
        .radio-group label { font-weight: 400; display: flex; align-items: center; gap: 6px; cursor: pointer; }
        button { width: 100%; padding: 12px; background: #4f46e5; color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
        button:hover { background: #4338ca; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-error ul { margin: 0; padding-left: 18px; }
        .result-box { margin-top: 24px; padding-top: 20px; border-top: 1px solid #e5e7eb; }
        .summary-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; background: #f9fafb; padding: 14px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: left; }
        th { background: #eef2ff; color: #312e81; }
        .text-right { text-align: right; }
        .hint { font-size: 12px; color: #6b7280; margin-top: 4px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Máy tính học phí Codestar</h1>
    <p class="subtitle">Chọn khoá học, nhập mã giảm giá và xem chi tiết lịch thanh toán.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="course">Khoá học</label>
            <select name="course" id="course">
                <option value="">-- Chọn khoá học --</option>
                <option value="FE" <?= $course === 'FE' ? 'selected' : '' ?>>Frontend Developer (FE) - 6.000.000 đ</option>
                <option value="BE" <?= $course === 'BE' ? 'selected' : '' ?>>Backend Developer (BE) - 7.500.000 đ</option>
                <option value="FULLSTACK" <?= $course === 'FULLSTACK' ? 'selected' : '' ?>>Fullstack Developer - 12.000.000 đ</option>
            </select>
        </div>

        <div class="form-group">
            <label for="coupon">Mã giảm giá (không bắt buộc)</label>
            <input type="text" name="coupon" id="coupon" placeholder="Ví dụ: CODESTAR10" value="<?= e($coupon) ?>">
            <div class="hint">Mã thử nghiệm: CODESTAR10 (10%), VIP20 (20%), SAVE500K (500.000 đ)</div>
        </div>

        <div class="form-group">
            <label>Hình thức thanh toán</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="payment_type" value="installment" <?= $paymentType === 'installment' ? 'checked' : '' ?>>
                    Trả góp 3 tháng
                </label>
                <label>
                    <input type="radio" name="payment_type" value="full" <?= $paymentType === 'full' ? 'checked' : '' ?>>
                    Trả thẳng 1 lần
                </label>
            </div>
        </div>

        <button type="submit">Tính học phí</button>
    </form>

    <?php if ($result !== null): ?>
        <div class="result-box">
            <h3>Kết quả tính học phí</h3>
            <div class="summary-grid">
                <div><strong>Khoá học:</strong> <?= e($result['course_name']) ?></div>
                <div><strong>Hình thức:</strong> <?= e($result['payment_label']) ?></div>
                <div><strong>Học phí gốc:</strong> <?= e(formatVnd($result['base_price'])) ?></div>
                <div><strong>Mã giảm giá:</strong> <?= e($result['coupon']) ?> (<?= e($result['discount_label']) ?>)</div>
                <div><strong>Số tiền giảm:</strong> -<?= e(formatVnd($result['discount_amount'])) ?></div>
                <div><strong>Thực đóng:</strong> <strong><?= e(formatVnd($result['final_price'])) ?></strong></div>
            </div>

            <h4>Bảng chi tiết từng tháng</h4>
            <table>
                <thead>
                    <tr>
                        <th>Tháng</th>
                        <th>Nội dung</th>
                        <th class="text-right">Số tiền đóng</th>
                        <th class="text-right">Còn lại</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result['schedule'] as $row): ?>
                        <tr>
                            <td>Tháng <?= e((string) $row['month']) ?></td>
                            <td><?= e($row['title']) ?></td>
                            <td class="text-right"><?= e(formatVnd($row['amount'])) ?></td>
                            <td class="text-right"><?= e(formatVnd($row['remaining'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>