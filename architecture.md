# 🏛️ System Architecture

## 📂 Folder Structure
- `src/` : โค้ดโปรแกรมทั้งหมด
  - `config/` : ไฟล์เชื่อมต่อฐานข้อมูล
  - `api/` : ไฟล์ Backend สำหรับจัดการ AJAX Request (JSON)
  - `assets/` : เก็บไฟล์ CSS/JS (ถ้ามีแยก)
- `docker/` : ไฟล์ตั้งค่า Docker (Dockerfile, Compose)

## 🗄️ Database Schema
ระบบเริ่มต้นประกอบด้วย 2 ตารางหลัก: `users` และ `equipments`

### SQL Startup Script
```sql
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS equipments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    status ENUM('available', 'borrowed', 'damaged') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ข้อมูลทดสอบ (Password: 1234)
INSERT INTO users (username, password, fullname, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');