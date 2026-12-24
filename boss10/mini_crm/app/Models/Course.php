<?php
class Course {
    private $db;

    public function __construct() {
        // Lấy kết nối PDO duy nhất từ Singleton Database
        $this->db = Database::getInstance();
    }

    // READ: Lấy toàn bộ danh sách khóa học
    public function all() {
        $stmt = $this->db->query("SELECT * FROM courses ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // READ: Tìm 1 khóa học theo ID (dùng Prepared Statement)
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // CREATE: Thêm khóa học mới
    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO courses (title, description, tuition_fee) VALUES (?, ?, ?)"
        );
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['tuition_fee']
        ]);
    }

    // UPDATE: Cập nhật khóa học theo ID
    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE courses SET title = ?, description = ?, tuition_fee = ? WHERE id = ?"
        );
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['tuition_fee'],
            $id
        ]);
    }

    // DELETE: Xóa khóa học theo ID
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM courses WHERE id = ?");
        return $stmt->execute([$id]);
    }
}