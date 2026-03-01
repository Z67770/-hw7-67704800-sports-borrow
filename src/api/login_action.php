<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
        exit;
    }

    try {
        // ใช้ PDO Prepared Statement เพื่อป้องกัน SQL Injection
        $stmt = $conn->prepare("SELECT id, username, password, fullname, role FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // ตรวจสอบรหัสผ่าน (ใน Workshop นี้ใช้การเทียบตรงๆ ตาม SQL Mockup)
        if ($user && $password === $user['password']) {
            // สร้าง Session สำหรับเก็บข้อมูลผู้ใช้
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            echo json_encode([
                'status' => 'success', 
                'message' => 'เข้าสู่ระบบสำเร็จ! ยินดีต้อนรับคุณ ' . $user['fullname']
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาดทางเทคนิค: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
}