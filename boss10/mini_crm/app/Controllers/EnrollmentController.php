<?php
require_once __DIR__ . '/../Models/Enrollment.php';
require_once __DIR__ . '/../Models/Student.php';
require_once __DIR__ . '/../Models/ClassRoom.php';

class EnrollmentController {
    private $enrollmentModel;
    private $studentModel;
    private $classModel;

    public function __construct() {
        $this->enrollmentModel = new Enrollment();
        $this->studentModel = new Student();
        $this->classModel = new ClassRoom();
    }

    // READ: Danh sách đăng ký lớp
    public function index() {
        Auth::requireLogin();
        $enrollments = $this->enrollmentModel->all();
        require __DIR__ . '/../Views/enrollments/index.php';
    }

    // CREATE: Hiển thị form đăng ký lớp
    public function create() {
        Auth::requireAdmin();
        $students = $this->studentModel->all();
        $classes = $this->classModel->all();
        require __DIR__ . '/../Views/enrollments/create.php';
    }

    // CREATE: Xử lý lưu đăng ký (có bắt lỗi từ Transaction)
    public function store() {
        Auth::requireAdmin();
        $student_id = (int)($_POST['student_id'] ?? 0);
        $class_id = (int)($_POST['class_id'] ?? 0);
        $amount_paid = (float)($_POST['amount_paid'] ?? 0);

        if ($student_id <= 0 || $class_id <= 0) {
            die("Lỗi: Vui lòng chọn học viên và lớp học hợp lệ.");
        }

        try {
            $this->enrollmentModel->enroll($student_id, $class_id, $amount_paid);
        } catch (Exception $e) {
            die("Không thể đăng ký: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
        }

        header('Location: /enrollments');
        exit;
    }

    // UPDATE: Đổi trạng thái (active <-> dropped)
    public function toggleStatus() {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $newStatus = ($_POST['status'] ?? 'active') === 'active' ? 'dropped' : 'active';
        $this->enrollmentModel->updateStatus($id, $newStatus);

        header('Location: /enrollments');
        exit;
    }

    // DELETE: Xóa lượt đăng ký
    public function delete() {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $this->enrollmentModel->delete($id);

        header('Location: /enrollments');
        exit;
    }
}