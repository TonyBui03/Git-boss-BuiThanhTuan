<?php
class Database {
    // Biến static lưu trữ kết nối duy nhất (Singleton Pattern)
    private static $instance = null;
    private $pdo;

    // Hàm khởi tạo private để không ai có thể dùng từ khóa "new Database()" ở bên ngoài
    private function __construct() {
        $config = require __DIR__ . '/../config/database.php';
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
        
        try {
            $this->pdo = new PDO($dsn, $config['username'], $config['password'], [
                // 1. Báo lỗi dạng Exception khi SQL sai (dễ debug)
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                // 2. Mặc định trả dữ liệu về dạng mảng kết hợp (tên cột => giá trị)
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // 3. Tắt chế độ giả lập Prepared Statement để MySQL tự xử lý (chống SQL Injection chuẩn nhất)
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die("Lỗi kết nối CSDL: " . $e->getMessage());
        }
    }

    // Phương thức công khai duy nhất để lấy kết nối PDO
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->pdo;
    }
}