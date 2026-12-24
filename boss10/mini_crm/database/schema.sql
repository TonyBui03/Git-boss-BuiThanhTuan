CREATE DATABASE IF NOT EXISTS mini_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mini_crm;

CREATE TABLE
    users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

CREATE TABLE
    courses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        description TEXT,
        tuition_fee DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

CREATE TABLE
    classes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        course_id INT NOT NULL,
        name VARCHAR(100) NOT NULL,
        start_date DATE,
        end_date DATE,
        max_students INT DEFAULT 30,
        status ENUM('open', 'closed', 'completed') DEFAULT 'open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (course_id) REFERENCES courses (id) ON DELETE CASCADE
    );

CREATE TABLE
    students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
    );

CREATE TABLE
    enrollments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id INT NOT NULL,
        class_id INT NOT NULL,
        enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        amount_paid DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
        status ENUM('active', 'dropped') DEFAULT 'active',
        UNIQUE KEY unique_enrollment (student_id, class_id),
        FOREIGN KEY (student_id) REFERENCES students (id) ON DELETE CASCADE,
        FOREIGN KEY (class_id) REFERENCES classes (id) ON DELETE CASCADE
    );

INSERT INTO
    courses (title, description, tuition_fee)
VALUES
    (
        'PHP & MySQL Thực Chiến',
        'Xây dựng ứng dụng web theo kiến trúc MVC thuần',
        3500000
    ),
    (
        'Laravel Core & API',
        'Phát triển backend chuyên nghiệp với Laravel',
        4500000
    );

INSERT INTO
    classes (course_id, name, start_date, max_students)
VALUES
    (1, 'PHP-K01', '2026-01-10', 25),
    (2, 'LV-K01', '2026-02-01', 20);

ALTER TABLE students
ADD COLUMN birth_year YEAR NULL AFTER phone,
ADD COLUMN gender ENUM('male', 'female', 'other') NULL AFTER birth_year,
ADD COLUMN address VARCHAR(255) NULL AFTER gender;