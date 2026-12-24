<?php
require_once __DIR__ . '/../Models/Course.php';

class CourseController {
    private $courseModel;

    public function __construct() {
        $this->courseModel = new Course();
    }

    // 1. READ: Hiển thị danh sách khóa học
    public function index() {
        Auth::requireLogin();
        $courses = $this->courseModel->all();
        require __DIR__ . '/../Views/courses/index.php';
    }

    // 2. CREATE: Hiển thị form thêm mới
    public function create() {
        Auth::requireAdmin();
        require __DIR__ . '/../Views/courses/create.php';
    }

    // 3. CREATE: Nhận dữ liệu từ form và lưu vào DB
    public function store() {
        Auth::requireAdmin();
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $tuition_fee = (float)($_POST['tuition_fee'] ?? 0);

        if ($title === '') {
            die("Lỗi: Tên khóa học không được để trống.");
        }

        $this->courseModel->create([
            'title' => $title,
            'description' => $description,
            'tuition_fee' => $tuition_fee
        ]);

        header('Location: /courses');
        exit;
    }

    // 4. UPDATE: Hiển thị form sửa với dữ liệu cũ
    public function edit() {
        Auth::requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $course = $this->courseModel->find($id);

        if (!$course) {
            die("Lỗi: Khóa học không tồn tại.");
        }

        require __DIR__ . '/../Views/courses/edit.php';
    }

    // 5. UPDATE: Nhận dữ liệu sửa từ form và cập nhật DB
    public function update() {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $tuition_fee = (float)($_POST['tuition_fee'] ?? 0);

        if ($title === '') {
            die("Lỗi: Tên khóa học không được để trống.");
        }

        $this->courseModel->update($id, [
            'title' => $title,
            'description' => $description,
            'tuition_fee' => $tuition_fee
        ]);

        header('Location: /courses');
        exit;
    }

    // 6. DELETE: Xóa khóa học
    public function delete() {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $this->courseModel->delete($id);

        header('Location: /courses');
        exit;
    }
}