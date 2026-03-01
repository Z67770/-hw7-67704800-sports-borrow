# 📋 Project Checklist: Sports Borrowing System

## 🟢 Phase 1: Environment & Documentation (Completed)
- [x] ออกแบบโครงสร้างโฟลเดอร์แบบ Enterprise
- [x] ตั้งค่า Docker (Dockerfile & docker-compose.yml)
- [x] จัดทำเอกสารโปรเจกต์ (readme.md, architecture.md, CONTRIBUTING.md)
- [x] สร้างฐานข้อมูล `sports_borrow_db` และตารางพื้นฐาน

## 🟡 Phase 2: Security & Authentication (Completed)
- [x] สร้างไฟล์เชื่อมต่อฐานข้อมูล `src/config/db.php` ด้วย PDO
- [x] พัฒนาหน้า Login UI ด้วย Tailwind CSS
- [x] ระบบ Login Backend ด้วย AJAX + Session
- [x] หน้า Dashboard พร้อมระบบตรวจสอบสิทธิ์ (Session Check)

## 🔵 Phase 3: Equipment Management - CRUD (Current)
- [x] สร้างหน้ารายการอุปกรณ์กีฬา `src/equipments.php`
- [x] ดึงข้อมูลจากฐานข้อมูลมาแสดงในตารางด้วย PHP PDO + AJAX
- [x] ระบบเพิ่มอุปกรณ์ใหม่ (Insert) ผ่าน AJAX
- [x] ระบบแก้ไขข้อมูลอุปกรณ์ (Update) แบบ Modal
- [x] ระบบลบอุปกรณ์ (Delete) พร้อมการยืนยันด้วย jQuery Confirm
- [x] ระบบแจ้งเตือนทุกแอคชันโดยไม่รีเฟรชหน้าเว็บ

## ⚪ Phase 4: Borrowing System (Next Step)
- [ ] สร้างหน้าสำหรับยืมอุปกรณ์ `src/borrow.php`
- [ ] ระบบตรวจสอบสถานะอุปกรณ์ (เฉพาะที่ว่าง)
- [ ] บันทึกการยืมลงฐานข้อมูลตาราง `borrowings`
- [ ] อัปเดตสถานะอุปกรณ์อัตโนมัติเมื่อมีการยืม

## ⚪ Phase 5: Finalization & Deployment
- [ ] ตรวจสอบความถูกต้องของโค้ดตาม CONTRIBUTING.md
- [ ] อัปเดต readme.md ฉบับสมบูรณ์
- [ ] Push Source Code ทั้งหมดขึ้น GitHub