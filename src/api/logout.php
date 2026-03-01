<?php
session_start();
session_destroy(); // ล้าง Session ทั้งหมด
header("Location: ../index.php"); // เด้งกลับหน้า Login
exit();
?>