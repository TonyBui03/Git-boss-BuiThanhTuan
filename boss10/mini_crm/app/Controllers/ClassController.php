<?php
require_once __DIR__ . '/../Models/ClassRoom.php';
require_once __DIR__ . '/../Models/Course.php';

class ClassController {
    private $classModel;
    private $courseModel;

    public function __construct() {
        $this->classModel = new ClassRoom();
        $this->courseModel = new Course();
    }

    // READ: Danh sách lớp học
    public function index() {
        Auth::requireLogin();
        $classes = $this->classModel->all();
        require __DIR__ . '/../Views/classes/index.php';
    }

    // CREATE: Form thêm lớp mới (cần danh sách khóa học để chọn)
    public function create() {
        Auth::requireAdmin();
        $courses = $this->courseModel->all();
        require __DIR__ . '/../Views/classes/create.php';
    }

    // CREATE: Lưu lớp mới
    public function store() {
        Auth::requireAdmin();
        $course_id = (int)($_POST['course_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $start_date = trim($_POST['start_date'] ?? '');
        $end_date = trim($_POST['end_date'] ?? '');
        $max_students = (int)($_POST['max_students'] ?? 30);
        $status = $_POST['status'] ?? 'open';

        if ($name === '' || $course_id <= 0) {
            die("Lỗi: Vui lòng nhập tên lớp và chọn khóa học hợp lệ.");
        }
        $today = date('Y-m-d');

        // 1. Không cho phép ngày bắt đầu trong quá khứ (chỉ kiểm tra nếu có nhập)
        if ($start_date !== '' && $start_date < $today) {
            die("Lỗi: Ngày bắt đầu không được nhỏ hơn ngày hôm nay ($today).");
        }

        // 2. Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu
        if ($start_date !== '' && $end_date !== '' && $end_date < $start_date) {
            die("Lỗi: Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.");
        }

        $this->classModel->create([
            'course_id' => $course_id,
            'name' => $name,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'max_students' => $max_students,
            'status' => $status
        ]);

        header('Location: /classes');
        exit;
    }

    // UPDATE: Form sửa lớp học
    public function edit() {
        Auth::requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $class = $this->classModel->find($id);

        if (!$class) {
            die("Lỗi: Lớp học không tồn tại.");
        }

        $courses = $this->courseModel->all();
        require __DIR__ . '/../Views/classes/edit.php';
    }

    // UPDATE: Xử lý cập nhật lớp học
    public function update() {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $course_id = (int)($_POST['course_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $start_date = trim($_POST['start_date'] ?? '');
        $end_date = trim($_POST['end_date'] ?? '');

        if ($name === '' || $course_id <= 0) {
            die("Lỗi: Vui lòng nhập tên lớp và chọn khóa học hợp lệ.");
        }

        if ($start_date !== '' && $end_date !== '' && $end_date < $start_date) {
            die("Lỗi: Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.");
        }

        $this->classModel->update($id, [
            'course_id' => $course_id,
            'name' => $name,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'max_students' => (int)($_POST['max_students'] ?? 30),
            'status' => $_POST['status'] ?? 'open'
        ]);

        header('Location: /classes');
        exit;
    }

    // DELETE: Xóa lớp học
    public function delete() {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $this->classModel->delete($id);

        header('Location: /classes');
        exit;
    }
}