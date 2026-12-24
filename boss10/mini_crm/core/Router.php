<?php
class Router {
    // Mảng lưu danh sách tất cả các đường dẫn (routes) hợp lệ
    private $routes = [];

    // Hàm đăng ký 1 route mới
    public function add($method, $path, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method), // GET hoặc POST
            'path' => $path,                 // Ví dụ: /courses
            'controller' => $controller,     // Ví dụ: CourseController
            'action' => $action              // Ví dụ: index
        ];
    }

    // Hàm tìm và chạy Controller tương ứng với URL người dùng đang truy cập
    public function dispatch($uri, $method) {
        // Chỉ lấy phần đường dẫn, bỏ qua các tham số phía sau dấu ? (ví dụ ?id=1)
        $path = parse_url($uri, PHP_URL_PATH);
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $path) {
                $controllerName = $route['controller'];
                $action = $route['action'];
                
                $controllerFile = __DIR__ . "/../app/Controllers/{$controllerName}.php";
                if (file_exists($controllerFile)) {
                    require_once $controllerFile;
                    $controller = new $controllerName();
                    return $controller->$action();
                }
            }
        }

        // Nếu không khớp với bất kỳ route nào đã đăng ký
        http_response_code(404);
        echo "404 - Không tìm thấy trang";
    }
}