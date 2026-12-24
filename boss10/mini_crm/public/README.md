# Mini CRM Lớp học (PHP PDO + MySQL + Custom MVC)

Hệ thống quản lý **Khóa học, Lớp học, Học viên, Đăng ký lớp và Báo cáo doanh thu** được xây dựng bằng **PHP thuần (PDO)** và **MySQL** theo kiến trúc **Custom MVC**, đảm bảo các tiêu chuẩn bảo mật web, kiểm soát đồng thời bằng Database Transaction và giao diện Responsive cho cả máy tính lẫn điện thoại.

---

## 1. Tính năng chính

* **Xác thực & Phân quyền (`Auth`):**
  * Đăng nhập / Đăng xuất với mật khẩu mã hóa chuẩn bcrypt (`password_hash` / `password_verify`).
  * Phân quyền phía Server giữa **`admin`** và **`student`**: tài khoản `student` bị chặn **`403 Forbidden`** khi truy cập các route thêm/sửa/xóa hoặc xem báo cáo.
* **Quản lý Khóa học (`courses`):** Xem danh sách, thêm, sửa, xóa khóa học.
* **Quản lý Lớp học (`classes`):** Liên kết với khóa học, giới hạn sĩ số (`max_students`), trạng thái lớp (`open` / `closed`), kiểm tra hợp lệ ngày bắt đầu/kết thúc.
* **Quản lý Học viên (`students`):** Lưu trữ đầy đủ thông tin cá nhân (họ tên, email `UNIQUE`, số điện thoại, năm sinh, giới tính, địa chỉ), bắt lỗi trùng email thân thiện.
* **Đăng ký lớp (`enrollments`):**
  * Đăng ký học viên vào lớp, báo nghỉ (`dropped`) hoặc xóa lượt đăng ký.
  * Sử dụng **Database Transaction (`beginTransaction`, `commit`, `rollBack`)** kết hợp khóa dòng **`SELECT ... FOR UPDATE`** để chống đăng ký vượt sĩ số khi có nhiều yêu cầu đồng thời và chặn đăng ký trùng.
* **Báo cáo Sĩ số & Doanh thu (`reports`):**
  * Thẻ KPI tổng quan (Khóa học, Lớp học, Học viên, Lượt đang học, Tổng doanh thu).
  * Bảng thống kê chi tiết từng lớp (đang học / tối đa, đã nghỉ, tỉ lệ lấp đầy %, doanh thu thực thu) bằng `LEFT JOIN`, `GROUP BY`, `COUNT()`, `SUM()` và `COALESCE()`.
* **Giao diện Responsive:** Xây dựng bằng Flexbox & CSS Grid (`public/css/style.css`), bảng tự động cuộn ngang mượt mà trên màn hình điện thoại (`< 768px`).

---

## 2. Cơ chế Bảo mật đã triển khai

| Rủi ro | Giải pháp trong dự án |
| :--- | :--- |
| **SQL Injection** | Dùng **Prepared Statements** của PDO cho mọi truy vấn có tham số. |
| **XSS (Cross-Site Scripting)** | Escape toàn bộ dữ liệu xuất ra HTML bằng `htmlspecialchars($str, ENT_QUOTES, 'UTF-8')`. |
| **CSRF (Cross-Site Request Forgery)** | Sinh token ngẫu nhiên bằng `bin2hex(random_bytes(32))`, kiểm tra tự động mọi request `POST` tại `public/index.php` bằng `hash_equals()`. |
| **Password Leak** | Hash mật khẩu bằng `password_hash(..., PASSWORD_DEFAULT)` và xác thực bằng `password_verify()`. |
| **Session Fixation** | Gọi `session_regenerate_id(true)` ngay sau khi đăng nhập thành công. |
| **Broken Access Control** | Kiểm tra quyền phía Server bằng `Auth::requireLogin()` và `Auth::requireAdmin()` (trả về HTTP `403 Forbidden`). |
| **Race Condition (Vượt sĩ số)** | Dùng InnoDB Transaction + `SELECT ... FOR UPDATE` khi đăng ký lớp. |

---

## 3. Cấu trúc thư mục (Custom MVC)

```text
mini_crm/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── ClassController.php
│   │   ├── CourseController.php
│   │   ├── EnrollmentController.php
│   │   ├── ReportController.php
│   │   └── StudentController.php
│   ├── Models/
│   │   ├── ClassRoom.php
│   │   ├── Course.php
│   │   ├── Enrollment.php
│   │   ├── Report.php
│   │   ├── Student.php
│   │   └── User.php
│   └── Views/
│       ├── auth/           # login.php
│       ├── classes/        # index.php, create.php, edit.php
│       ├── courses/        # index.php, create.php, edit.php
│       ├── enrollments/    # index.php, create.php
│       ├── layout/         # header.php, footer.php
│       ├── reports/        # index.php
│       └── students/       # index.php, create.php, edit.php
├── config/
│   └── database.php        # Cấu hình kết nối MySQL
├── core/
│   ├── Auth.php            # Xác thực & phân quyền
│   ├── Csrf.php            # Sinh & kiểm tra CSRF token
│   ├── Database.php        # Singleton PDO connection
│   └── Router.php          # Bộ định tuyến GET / POST
├── database/
│   └── schema.sql          # Lược đồ database InnoDB
├── public/
│   ├── css/
│   │   └── style.css       # Giao diện Responsive
│   └── index.php           # Front Controller (điểm vào duy nhất)
├── Dockerfile
├── docker-compose.yml
└── README.md
```

---

## 4. Sơ đồ Thực thể Liên kết (ERD)

```mermaid
erDiagram
    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password
        enum role "admin | student"
        timestamp created_at
    }

    COURSES {
        int id PK
        varchar title
        text description
        decimal price
        timestamp created_at
    }

    CLASSES {
        int id PK
        int course_id FK
        varchar name
        date start_date
        date end_date
        int max_students
        enum status "open | closed"
        timestamp created_at
    }

    STUDENTS {
        int id PK
        varchar full_name
        varchar email UK
        varchar phone
        year birth_year
        enum gender "male | female | other"
        varchar address
        timestamp created_at
    }

    ENROLLMENTS {
        int id PK
        int student_id FK
        int class_id FK
        decimal amount_paid
        enum status "active | dropped"
        timestamp enrolled_at
    }

    COURSES ||--o{ CLASSES : "có nhiều"
    CLASSES ||--o{ ENROLLMENTS : "chứa"
    STUDENTS ||--o{ ENROLLMENTS : "đăng ký"
```

---

## 5. Danh sách Routes chính

| Method | Đường dẫn | Quyền | Chức năng |
| :--- | :--- | :--- | :--- |
| `GET` | `/login` | Public | Hiển thị trang đăng nhập |
| `POST` | `/login` | Public (+ CSRF) | Xử lý đăng nhập |
| `POST` | `/logout` | Đã đăng nhập (+ CSRF) | Đăng xuất |
| `GET` | `/courses`, `/classes`, `/students`, `/enrollments` | `admin`, `student` | Xem danh sách |
| `GET/POST` | `/*/create`, `/*/store`, `/*/edit`, `/*/update`, `/*/delete` | `admin` (+ CSRF với POST) | Thêm, sửa, xóa dữ liệu |
| `GET` | `/reports` | `admin` | Xem báo cáo KPI, sĩ số & doanh thu |

---

## 6. Hướng dẫn chạy bằng Docker

### Bước 1: Chuẩn bị `Dockerfile` và `docker-compose.yml`

Đặt hai file sau ở thư mục gốc của dự án (nếu chưa có):

**`Dockerfile`**
```dockerfile
FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql
RUN a2enmod rewrite

ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}/!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html
```

**`docker-compose.yml`**
```yaml
services:
  app:
    build: .
    container_name: mini_crm_app
    ports:
      - "8000:80"
    volumes:
      - .:/var/www/html
    depends_on:
      - db

  db:
    image: mysql:8.0
    container_name: mini_crm_db
    restart: always
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: mini_crm
    ports:
      - "3306:3306"
    volumes:
      - ./database/schema.sql:/docker-entrypoint-initdb.d/schema.sql
      - db_data:/var/lib/mysql

  phpmyadmin:
    image: phpmyadmin/phpmyadmin
    container_name: mini_crm_pma
    restart: always
    environment:
      PMA_HOST: db
      MYSQL_ROOT_PASSWORD: root
    ports:
      - "8080:80"
    depends_on:
      - db

volumes:
  db_data:
```

### Bước 2: Chỉnh cấu hình kết nối DB (`config/database.php`)
* `host`: `'db'` (tên service MySQL trong Docker Compose)
* `dbname`: `'mini_crm'`
* `user`: `'root'`
* `password`: `'root'`

### Bước 3: Khởi chạy container
```bash
docker compose up -d --build
```

Sau khi chạy xong:
* **Ứng dụng Mini CRM:** `http://localhost:8000/login`
* **phpMyAdmin:** `http://localhost:8080`

### Bước 4: Các lệnh Docker thường dùng
```bash
# Xem log ứng dụng
docker compose logs -f app

# Dừng hệ thống
docker compose down

# Dừng và xóa volume DB (để khởi tạo lại từ schema.sql)
docker compose down -v

# Tạo mã hash mật khẩu chuẩn bằng PHP trong container
docker exec -it mini_crm_app php -r "echo password_hash('123456', PASSWORD_DEFAULT) . PHP_EOL;"
```

---

## 7. Hướng dẫn chạy nhanh Local (không dùng Docker)

```bash
# 1. Tạo database mini_crm và import file database/schema.sql
# 2. Cập nhật thông tin kết nối MySQL trong config/database.php
# 3. Khởi động PHP built-in server:
php -S localhost:8000 -t public
```

---

## 8. Tài khoản mẫu (Seed Data)

| Vai trò | Email | Mật khẩu |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `123456` *(hoặc `password` tùy bản seed)* |
| **Student** | `student@gmail.com` | `123456` *(hoặc `password` tùy bản seed)* |

> **Lưu ý:** Nếu tự thêm tài khoản mới trong phpMyAdmin, **không** nhập mật khẩu dạng chữ thường. Hãy tạo chuỗi hash bằng `password_hash('123456', PASSWORD_DEFAULT)` rồi mới lưu vào cột `password`.

---

## 9. Tóm tắt kiến thức chính khi báo cáo / vấn đáp

1. **Vì sao phải chặn quyền ở Server (`Auth::requireAdmin()`) thay vì chỉ ẩn nút trên HTML?**
   Ẩn nút chỉ mang tính trải nghiệm giao diện; người dùng vẫn có thể gõ thẳng URL (ví dụ `/courses/create`, `/reports`) hoặc gửi request `POST` giả mạo để thao tác. Kiểm tra tại Server và trả về `403 Forbidden` mới đảm bảo an toàn.
2. **Vì sao dùng `hash_equals()` khi kiểm tra CSRF token?**
   Để tránh tấn công phân tích thời gian (*Timing Attack*) khi so sánh hai chuỗi bí mật.
3. **Vì sao dùng `LEFT JOIN` trong báo cáo lớp học?**
   Để vẫn hiển thị đầy đủ các lớp chưa có học viên đăng ký (`current_students = 0`, `revenue = 0`) thay vì bị mất dòng như `INNER JOIN`.
4. **Vì sao dùng `Transaction` + `FOR UPDATE` khi đăng ký lớp?**
   Để khóa dòng lớp học trong lúc kiểm tra sĩ số và thêm bản ghi `enrollments`, đảm bảo 2 request gửi lên cùng lúc không làm lớp bị vượt `max_students`.