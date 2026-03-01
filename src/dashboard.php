<?php
session_start();

// 🚨 เช็ค Session: ถ้าไม่มีการ Login หรือไม่มี user_id ให้เด้งกลับไปหน้า Login ทันที
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// ดึงข้อมูลจาก Session มาแสดงผล
$fullname = $_SESSION['fullname'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Kanit', sans-serif; } </style>
</head>
<body class="bg-slate-900 min-h-screen text-slate-200">

    <nav class="bg-slate-800 border-b border-slate-700 p-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="bg-cyan-600 p-2 rounded-lg">
                    <i class="fas fa-volleyball-ball text-white text-xl"></i>
                </div>
                <span class="text-xl font-bold tracking-tight text-white">SPORTS <span class="text-cyan-500">BORROW</span></span>
            </div>
            
            <div class="flex items-center space-x-6">
                <div class="hidden md:block text-right">
                    <p class="text-sm font-medium text-white"><?php echo htmlspecialchars($fullname); ?></p>
                    <p class="text-xs text-slate-400 capitalize">สถานะ: <?php echo $role; ?></p>
                </div>
                <a href="api/logout.php" class="bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white px-4 py-2 rounded-lg transition-all text-sm font-medium border border-red-500/20">
                    <i class="fas fa-sign-out-alt mr-2"></i> ออกจากระบบ
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6 md:p-8">
        
        <header class="mb-10">
            <h2 class="text-3xl font-bold text-white mb-2">ยินดีต้อนรับกลับมา, 🎉</h2>
            <p class="text-slate-400">เลือกเมนูที่ต้องการจัดการระบบยืม-คืนอุปกรณ์กีฬาของคุณ</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <?php if($role == 'admin'): ?>
            <a href="equipments.php" class="group bg-slate-800 p-6 rounded-2xl border border-slate-700 hover:border-cyan-500 transition-all shadow-lg">
                <div class="bg-cyan-500/10 group-hover:bg-cyan-500 w-14 h-14 rounded-xl flex items-center justify-center mb-4 transition-colors">
                    <i class="fas fa-tools text-cyan-500 group-hover:text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">จัดการอุปกรณ์กีฬา</h3>
                <p class="text-slate-400 text-sm">เพิ่ม แก้ไข หรือลบรายการอุปกรณ์กีฬาในระบบ</p>
            </a>
            <?php endif; ?>

            <a href="borrow.php" class="group bg-slate-800 p-6 rounded-2xl border border-slate-700 hover:border-emerald-500 transition-all shadow-lg">
                <div class="bg-emerald-500/10 group-hover:bg-emerald-500 w-14 h-14 rounded-xl flex items-center justify-center mb-4 transition-colors">
                    <i class="fas fa-hand-holding-heart text-emerald-500 group-hover:text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">ยืมอุปกรณ์กีฬา</h3>
                <p class="text-slate-400 text-sm">ตรวจสอบของว่างและทำรายการยืมอุปกรณ์</p>
            </a>

            <a href="history.php" class="group bg-slate-800 p-6 rounded-2xl border border-slate-700 hover:border-amber-500 transition-all shadow-lg">
                <div class="bg-amber-500/10 group-hover:bg-amber-500 w-14 h-14 rounded-xl flex items-center justify-center mb-4 transition-colors">
                    <i class="fas fa-history text-amber-500 group-hover:text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">ประวัติการใช้งาน</h3>
                <p class="text-slate-400 text-sm">ดูรายการที่เคยยืมและสถานะการคืนทั้งหมด</p>
            </a>

        </div>
    </main>

</body>
</html>