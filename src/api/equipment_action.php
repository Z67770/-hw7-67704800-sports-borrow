<?php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json');

// ตรวจสอบสิทธิ์: ต้อง Login และเป็น Admin เท่านั้น
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['status' => 'error', 'message' => 'Access Denied: สิทธิ์ไม่เพียงพอ']);
    exit();
}

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'fetch':
            // ดึงข้อมูลอุปกรณ์ทั้งหมด
            $stmt = $conn->query("SELECT * FROM equipments ORDER BY id DESC");
            $data = $stmt->fetchAll();
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;

        case 'get_single':
            // ดึงข้อมูลอุปกรณ์รายชิ้นเพื่อนำไปใส่ใน Form แก้ไข
            $id = $_GET['id'] ?? 0;
            $stmt = $conn->prepare("SELECT * FROM equipments WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();
            echo json_encode(['status' => 'success', 'data' => $item]);
            break;

        case 'save':
            // รองรับทั้งการเพิ่ม (Insert) และการแก้ไข (Update)
            $id = $_POST['id'] ?? '';
            $code = $_POST['code'] ?? '';
            $name = $_POST['name'] ?? '';
            $category = $_POST['category'] ?? '';

            if ($id) {
                // กรณีมี ID = แก้ไขข้อมูล
                $stmt = $conn->prepare("UPDATE equipments SET code = ?, name = ?, category = ? WHERE id = ?");
                $stmt->execute([$code, $name, $category, $id]);
                $message = "อัปเดตข้อมูลสำเร็จ";
            } else {
                // กรณีไม่มี ID = เพิ่มข้อมูลใหม่
                $stmt = $conn->prepare("INSERT INTO equipments (code, name, category, status) VALUES (?, ?, ?, 'available')");
                $stmt->execute([$code, $name, $category]);
                $message = "เพิ่มอุปกรณ์ใหม่เรียบร้อย";
            }
            echo json_encode(['status' => 'success', 'message' => $message]);
            break;

        case 'delete':
            // ลบข้อมูลอุปกรณ์
            $id = $_POST['id'] ?? 0;
            $stmt = $conn->prepare("DELETE FROM equipments WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['status' => 'success', 'message' => 'ลบข้อมูลสำเร็จ']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid Action']);
            break;
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}