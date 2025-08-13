-- Create database and tables
CREATE DATABASE IF NOT EXISTS attendance_mock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance_mock;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (username, password, full_name) VALUES
('teacher', '1234', 'Demo Teacher');

DROP TABLE IF EXISTS students;
CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO students (name) VALUES
('John Doe'),
('Jane Smith'),
('Alice Johnson'),
('Bob Brown'),
('Carlos Reyes'),
('Mia Santos');

DROP TABLE IF EXISTS attendance;
CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  date DATE NOT NULL,
  status VARCHAR(20) NOT NULL,
  CONSTRAINT fk_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample attendance records
INSERT INTO attendance (student_id, date, status) VALUES
(1, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Present'),
(2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Absent'),
(3, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Present'),
(1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Absent'),
(2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Present'),
(3, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Present');
