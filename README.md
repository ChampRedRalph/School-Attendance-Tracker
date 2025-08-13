# School Attendance Tracker (Mock)

A simple, **public-safe mock** of a class attendance system built with **PHP + MySQL**.
It matches the style of the Document Tracking System (Mock): Bootstrap UI, basic login, clean CRUD-like flows — all with **dummy data**.

## ✨ Features
- Teacher login (demo account)
- View student list
- Mark attendance (Present/Absent) for any date
- View per-student attendance history

## 🔑 Demo Login
- **Username:** `teacher`
- **Password:** `1234`

## 🧱 Tech
- PHP (procedural), MySQL/MariaDB
- Bootstrap 5 (via CDN)

## ⚙️ Setup
1. Copy the folder to your web root (e.g., `htdocs/school-attendance-tracker-mock`).
2. Import `database.sql` into MySQL (creates `attendance_mock`).
3. Adjust DB creds in `db.php` if needed (defaults: root / empty password).
4. Visit `http://localhost/school-attendance-tracker-mock/login.php` and log in.

## 📂 Database
- Database name: `attendance_mock`
- Tables: `users`, `students`, `attendance`

## ✅ Notes
- Passwords are plaintext for demo simplicity — **not for production**.
- All data is mock-only and safe for public sharing.
