<?php
class ClassRoom {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // READ: Lấy danh sách lớp học KÈM tên khóa học (dùng INNER JOIN)
    public function all() {
        $sql = "SELECT classes.*, courses.title AS course_title 
                FROM classes 
                INNER JOIN courses ON classes.course_id = courses.id 
                ORDER BY classes.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // READ: Tìm 1 lớp học theo ID
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM classes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // CREATE: Thêm lớp học mới
    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO classes (course_id, name, start_date, end_date, max_students, status) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['course_id'],
            $data['name'],
            $data['start_date'] ?: null,
            $data['end_date'] ?: null,
            $data['max_students'],
            $data['status']
        ]);
    }

    // UPDATE: Cập nhật thông tin lớp học
    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE classes 
             SET course_id = ?, name = ?, start_date = ?, end_date = ?, max_students = ?, status = ? 
             WHERE id = ?"
        );
        return $stmt->execute([
            $data['course_id'],
            $data['name'],
            $data['start_date'] ?: null,
            $data['end_date'] ?: null,
            $data['max_students'],
            $data['status'],
            $id
        ]);
    }

    // DELETE: Xóa lớp học
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM classes WHERE id = ?");
        return $stmt->execute([$id]);
    }
}