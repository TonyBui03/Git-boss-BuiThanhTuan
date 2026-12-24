<?php
class Student {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // READ: Lấy toàn bộ danh sách học viên
    public function all() {
        $stmt = $this->db->query("SELECT * FROM students ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // READ: Tìm 1 học viên theo ID
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // CREATE: Thêm học viên mới
    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO students (full_name, email, phone) VALUES (?, ?, ?)"
        );
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'] ?: null,
            $data['birth_year'] ?: null,
            $data['gender'] ?: null,
            $data['address'] ?: null
        ]);
    }

    // UPDATE: Cập nhật thông tin học viên
    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE students SET full_name = ?, email = ?, phone = ?, birth_year = ?, gender = ?, address = ? WHERE id = ?"
        );
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'] ?: null,
            $data['birth_year'] ?: null,
            $data['gender'] ?: null,
            $data['address'] ?: null,
            $id
        ]);
    }

    // DELETE: Xóa học viên
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = ?");
        return $stmt->execute([$id]);
    }
}