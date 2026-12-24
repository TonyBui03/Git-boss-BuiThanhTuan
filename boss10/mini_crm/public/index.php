<?php
session_start(); // Bắt buộc để lưu trạng thái đăng nhập của người dùng

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';

$router = new Router();
$auth = new Auth();

// Khai báo các đường dẫn cho module Khóa học (Courses)
$router->add('GET', '/', 'CourseController', 'index');
$router->add('GET', '/courses', 'CourseController', 'index');
$router->add('GET', '/courses/create', 'CourseController', 'create');
$router->add('POST', '/courses/store', 'CourseController', 'store');
$router->add('GET', '/courses/edit', 'CourseController', 'edit');
$router->add('POST', '/courses/update', 'CourseController', 'update');
$router->add('POST', '/courses/delete', 'CourseController', 'delete');

// Khai báo các đường dẫn cho module Lớp học (Classes)
$router->add('GET', '/classes', 'ClassController', 'index');
$router->add('GET', '/classes/create', 'ClassController', 'create');
$router->add('POST', '/classes/store', 'ClassController', 'store');
$router->add('GET', '/classes/edit', 'ClassController', 'edit');
$router->add('POST', '/classes/update', 'ClassController', 'update');
$router->add('POST', '/classes/delete', 'ClassController', 'delete');

// Khai báo các đường dẫn cho module Học viên (Students)
$router->add('GET', '/students', 'StudentController', 'index');
$router->add('GET', '/students/create', 'StudentController', 'create');
$router->add('POST', '/students/store', 'StudentController', 'store');
$router->add('GET', '/students/edit', 'StudentController', 'edit');
$router->add('POST', '/students/update', 'StudentController', 'update');
$router->add('POST', '/students/delete', 'StudentController', 'delete');

// Khai báo các đường dẫn cho module Đăng ký lớp (Enrollments)
$router->add('GET', '/enrollments', 'EnrollmentController', 'index');
$router->add('GET', '/enrollments/create', 'EnrollmentController', 'create');
$router->add('POST', '/enrollments/store', 'EnrollmentController', 'store');
$router->add('POST', '/enrollments/toggle', 'EnrollmentController', 'toggleStatus');
$router->add('POST', '/enrollments/delete', 'EnrollmentController', 'delete');

// Routes Auth
$router->add('GET', '/login', 'AuthController', 'showLogin');
$router->add('POST', '/login', 'AuthController', 'login');
$router->add('POST', '/logout', 'AuthController', 'logout');

// Route Báo cáo (Admin only)
$router->add('GET', '/reports', 'ReportController', 'index');

// Tự động kiểm tra CSRF Token cho TẤT CẢ các request POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Csrf::verify();
}

// Giao toàn bộ request hiện tại cho Router xử lý
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);