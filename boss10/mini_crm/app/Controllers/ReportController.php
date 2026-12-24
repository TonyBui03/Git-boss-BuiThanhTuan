<?php
require_once __DIR__ . '/../Models/Report.php';

class ReportController {
    private $reportModel;

    public function __construct() {
        $this->reportModel = new Report();
    }

    public function index() {
        // Chỉ Admin mới được xem báo cáo doanh thu
        Auth::requireAdmin();

        $summary = $this->reportModel->summary();
        $classStats = $this->reportModel->classStats();

        require __DIR__ . '/../Views/reports/index.php';
    }
}