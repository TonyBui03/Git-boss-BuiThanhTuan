<?php
class Report {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Tổng quan nhanh (KPI cards)
    public function summary() {
        $sql = "SELECT
                    (SELECT COUNT(*) FROM courses) AS total_courses,
                    (SELECT COUNT(*) FROM classes) AS total_classes,
                    (SELECT COUNT(*) FROM students) AS total_students,
                    (SELECT COUNT(*) FROM enrollments WHERE status = 'active') AS active_enrollments,
                    (SELECT COALESCE(SUM(amount_paid), 0) FROM enrollments) AS total_revenue";
        return $this->db->query($sql)->fetch();
    }

    // Báo cáo chi tiết từng lớp: Sĩ số & Doanh thu (dùng LEFT JOIN + GROUP BY)
    public function classStats() {
        $sql = "SELECT
                    c.id,
                    c.name AS class_name,
                    co.title AS course_title,
                    c.max_students,
                    c.status,
                    COUNT(CASE WHEN e.status = 'active' THEN 1 END) AS current_students,
                    COUNT(CASE WHEN e.status = 'dropped' THEN 1 END) AS dropped_students,
                    COALESCE(SUM(e.amount_paid), 0) AS revenue
                FROM classes c
                INNER JOIN courses co ON c.course_id = co.id
                LEFT JOIN enrollments e ON c.id = e.class_id
                GROUP BY c.id, c.name, co.title, c.max_students, c.status
                ORDER BY revenue DESC, c.id DESC";
        return $this->db->query($sql)->fetchAll();
    }
}