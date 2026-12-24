<?php
class Enrollment {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // READ: Lấy danh sách đăng ký kèm Tên học viên, Tên lớp, Tên khóa học
    public function all() {
        $sql = "SELECT e.*, 
                       s.full_name AS student_name, 
                       s.email AS student_email,
                       c.name AS class_name, 
                       co.title AS course_title
                FROM enrollments e
                INNER JOIN students s ON e.student_id = s.id
                INNER JOIN classes c ON e.class_id = c.id
                INNER JOIN courses co ON c.course_id = co.id
                ORDER BY e.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // CREATE: Đăng ký lớp có sử dụng TRANSACTION
    public function enroll($student_id, $class_id, $amount_paid) {
        try {
            // Bắt đầu Transaction
            $this->db->beginTransaction();

            // 1. Khóa dòng lớp học này để kiểm tra sĩ số (tránh race condition khi 2 người đăng ký cùng lúc)
            $stmtClass = $this->db->prepare(
                "SELECT max_students, status FROM classes WHERE id = ? FOR UPDATE"
            );
            $stmtClass->execute([$class_id]);
            $class = $stmtClass->fetch();

            if (!$class) {
                throw new Exception("Lớp học không tồn tại.");
            }
            if ($class['status'] !== 'open') {
                throw new Exception("Lớp học này hiện không còn mở đăng ký.");
            }

            // 2. Đếm số học viên đang học (status = 'active') của lớp
            $stmtCount = $this->db->prepare(
                "SELECT COUNT(*) FROM enrollments WHERE class_id = ? AND status = 'active'"
            );
            $stmtCount->execute([$class_id]);
            $currentStudents = (int)$stmtCount->fetchColumn();

            if ($currentStudents >= (int)$class['max_students']) {
                throw new Exception("Lớp học đã đủ sĩ số tối đa ({$class['max_students']} học viên).");
            }

            // 3. Thêm bản ghi đăng ký
            $stmtInsert = $this->db->prepare(
                "INSERT INTO enrollments (student_id, class_id, amount_paid, status) 
                 VALUES (?, ?, ?, 'active')"
            );
            $stmtInsert->execute([$student_id, $class_id, $amount_paid]);

            // Xác nhận toàn bộ thao tác thành công
            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            $this->db->rollBack();
            // Lỗi 23000: Học viên đã đăng ký lớp này rồi (vi phạm UNIQUE KEY)
            if ($e->getCode() == 23000) {
                throw new Exception("Học viên này đã đăng ký lớp học này rồi!");
            }
            throw new Exception("Lỗi CSDL: " . $e->getMessage());
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // UPDATE: Cập nhật trạng thái đăng ký (active / dropped)
    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE enrollments SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    // DELETE: Hủy/Xóa bản ghi đăng ký
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM enrollments WHERE id = ?");
        return $stmt->execute([$id]);
    }
}