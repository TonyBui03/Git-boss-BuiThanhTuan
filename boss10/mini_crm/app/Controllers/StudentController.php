<?php
require_once __DIR__ . '/../Models/Student.php';

class StudentController {
    private $studentModel;

    public function __construct() {
        $this->studentModel = new Student();
    }

    // READ: Danh sách học viên
    public function index() {
        Auth::requireLogin();
        $students = $this->studentModel->all();
        require __DIR__ . '/../Views/students/index.php';
    }

    // CREATE: Form thêm học viên mới
    public function create() {
        Auth::requireAdmin();
        require __DIR__ . '/../Views/students/create.php';
    }

    // CREATE: Lưu học viên mới
    public function store() {
        Auth::requireAdmin();
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $birth_year = trim($_POST['birth_year'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($full_name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Lỗi: Vui lòng nhập họ tên và địa chỉ email hợp lệ.");
        }

        try {
            $this->studentModel->create([
                'full_name' => $full_name,
                'email' => $email,
                'phone' => $phone,
                'birth_year' => $birth_year,
                'gender' => $gender,
                'address' => $address
            ]);
        } catch (PDOException $e) {
            // Mã lỗi 23000 là vi phạm ràng buộc UNIQUE (trùng email)
            if ($e->getCode() == 23000) {
                die("Lỗi: Email này đã tồn tại trong hệ thống.");
            }
            die("Lỗi CSDL: " . $e->getMessage());
        }

        header('Location: /students');
        exit;
    }

    // UPDATE: Form sửa học viên
    public function edit() {
        Auth::requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $student = $this->studentModel->find($id);

        if (!$student) {
            die("Lỗi: Học viên không tồn tại.");
        }

        require __DIR__ . '/../Views/students/edit.php';
    }

    // UPDATE: Xử lý cập nhật học viên
    public function update() {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $birth_year = trim($_POST['birth_year'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($full_name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Lỗi: Vui lòng nhập họ tên và địa chỉ email hợp lệ.");
        }

        try {
            $this->studentModel->update($id, [
                'full_name' => $full_name,
                'email' => $email,
                'phone' => $phone,
                'birth_year' => $birth_year,
                'gender' => $gender,
                'address' => $address
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                die("Lỗi: Email này đã được sử dụng bởi học viên khác.");
            }
            die("Lỗi CSDL: " . $e->getMessage());
        }

        header('Location: /students');
        exit;
    }

    // DELETE: Xóa học viên
    public function delete() {
        Auth::requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        $this->studentModel->delete($id);

        header('Location: /students');
        exit;
    }
}