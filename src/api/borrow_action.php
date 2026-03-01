<?php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json');

// ตรวจสอบการ Login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบก่อนทำรายการ']);
    exit();
}

$action = $_GET['action'] ?? '';

try {
    if ($action === 'fetch_available') {
        // ดึงเฉพาะอุปกรณ์ที่มีสถานะ 'available' (ว่าง)
        $stmt = $conn->query("SELECT * FROM equipments WHERE status = 'available' ORDER BY code ASC");
        $data = $stmt->fetchAll();
        echo json_encode(['status' => 'success', 'data' => $data]);

    } elseif ($action === 'borrow') {
        $equipment_id = $_POST['equipment_id'] ?? 0;
        $user_id = $_SESSION['user_id'];

        // เริ่มต้น Database Transaction
        $conn->beginTransaction();

        // 1. ตรวจสอบสถานะอุปกรณ์ล่าสุด (ป้องกันการกดพร้อมกัน)
        $checkStmt = $conn->prepare("SELECT status FROM equipments WHERE id = ? FOR UPDATE");
        $checkStmt->execute([$equipment_id]);
        $item = $checkStmt->fetch();

        if ($item && $item['status'] === 'available') {
            // 2. บันทึกลงตาราง borrowings
            $stmt1 = $conn->prepare("INSERT INTO borrowings (user_id, equipment_id, status) VALUES (?, ?, 'pending')");
            $stmt1->execute([$user_id, $equipment_id]);

            // 3. อัปเดตสถานะอุปกรณ์เป็น 'borrowed' (ถูกยืมแล้ว)
            $stmt2 = $conn->prepare("UPDATE equipments SET status = 'borrowed' WHERE id = ?");
            $stmt2->execute([$equipment_id]);

            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'ทำรายการยืมสำเร็จ! โปรดรอเจ้าหน้าที่อนุมัติ']);
        } else {
            $conn->rollBack();
            echo json_encode(['status' => 'error', 'message' => 'ขออภัย อุปกรณ์นี้ถูกคนอื่นยืมไปก่อนหน้าแล้ว']);
        }
    }
} catch (Exception $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
}