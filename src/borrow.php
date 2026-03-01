<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ยืมอุปกรณ์กีฬา | Sports Borrow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Kanit', sans-serif; } </style>
</head>
<body class="bg-slate-900 text-slate-200 min-h-screen p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-white"><i class="fas fa-hand-holding-heart mr-3 text-emerald-500"></i> ยืมอุปกรณ์กีฬา</h1>
            <a href="dashboard.php" class="bg-slate-700 hover:bg-slate-600 px-4 py-2 rounded-xl text-sm transition flex items-center">
                <i class="fas fa-home mr-2"></i> หน้าแรก
            </a>
        </div>

        <div id="itemContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            </div>
    </div>

    <script>
        $(document).ready(function() {
            loadItems();
        });

        function loadItems() {
            $.get('api/borrow_action.php?action=fetch_available', function(res) {
                if (res.status === 'success') {
                    let html = '';
                    if (res.data.length === 0) {
                        html = `<div class="col-span-full text-center py-20 text-slate-500">ขณะนี้ไม่มีอุปกรณ์ที่ว่างให้ยืม</div>`;
                    } else {
                        res.data.forEach(item => {
                            html += `
                                <div class="bg-slate-800 border border-slate-700 p-6 rounded-2xl shadow-xl hover:border-emerald-500 transition-all group">
                                    <div class="flex justify-between items-start mb-4">
                                        <span class="text-xs font-mono bg-emerald-500/10 text-emerald-400 px-2 py-1 rounded border border-emerald-500/20">${item.code}</span>
                                        <i class="fas fa-volleyball-ball text-slate-600 group-hover:text-emerald-500 transition"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-white mb-1">${item.name}</h3>
                                    <p class="text-slate-400 text-sm mb-6 capitalize">หมวดหมู่: ${item.category}</p>
                                    <button onclick="confirmBorrow(${item.id}, '${item.name}')" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-emerald-900/20">
                                        ยืนยันการยืม
                                    </button>
                                </div>
                            `;
                        });
                    }
                    $('#itemContainer').html(html);
                }
            });
        }

        function confirmBorrow(id, name) {
            $.confirm({
                title: 'ยืนยันการยืม?',
                content: `คุณต้องการยืม <b>${name}</b> ใช่หรือไม่?`,
                type: 'green',
                theme: 'modern',
                buttons: {
                    confirm: {
                        text: 'ยืนยัน',
                        btnClass: 'btn-green',
                        action: function () {
                            $.post('api/borrow_action.php?action=borrow', { equipment_id: id }, function(res) {
                                if (res.status === 'success') {
                                    $.alert({
                                        title: 'สำเร็จ!',
                                        content: res.message,
                                        type: 'green',
                                        theme: 'modern'
                                    });
                                    loadItems(); // โหลดรายการที่เหลือใหม่
                                } else {
                                    $.alert({
                                        title: 'ผิดพลาด!',
                                        content: res.message,
                                        type: 'red',
                                        theme: 'modern'
                                    });
                                }
                            });
                        }
                    },
                    cancel: { text: 'ยกเลิก' }
                }
            });
        }
    </script>
</body>
</html>