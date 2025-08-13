
CREATE DATABASE IF NOT EXISTS school_attendance;
USE school_attendance;

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(50) NOT NULL
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present', 'Absent') NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id)
);

INSERT INTO teachers (username, password) VALUES ('teacher', '1234');

INSERT INTO students (name, class) VALUES
('John Doe', 'Grade 5'),
('Jane Smith', 'Grade 5'),
('Mark Lee', 'Grade 5');

INSERT INTO attendance (student_id, date, status) VALUES
(1, '2025-08-10', 'Present'),
(2, '2025-08-10', 'Absent'),
(3, '2025-08-10', 'Present');
