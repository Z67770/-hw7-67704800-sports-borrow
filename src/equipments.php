<?php
session_start();
// ป้องกันการเข้าถึงหน้าตรงๆ โดยไม่ Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการอุปกรณ์ | Sports Borrow System</title>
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
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-white flex items-center">
                    <i class="fas fa-boxes-stacked mr-3 text-cyan-500"></i> คลังอุปกรณ์กีฬา
                </h1>
                <p class="text-slate-400 mt-1">จัดการ เพิ่ม แก้ไข และตรวจสอบสถานะอุปกรณ์ทั้งหมดในระบบ</p>
            </div>
            <div class="flex gap-2">
                <a href="dashboard.php" class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-2.5 rounded-xl transition flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> กลับ Dashboard
                </a>
                <button onclick="openModal()" class="bg-cyan-600 hover:bg-cyan-500 text-white px-5 py-2.5 rounded-xl transition shadow-lg shadow-cyan-900/20 flex items-center">
                    <i class="fas fa-plus mr-2"></i> เพิ่มอุปกรณ์ใหม่
                </button>
            </div>
        </div>

        <div class="bg-slate-800 rounded-3xl border border-slate-700 shadow-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-700/50 text-slate-300">
                        <tr>
                            <th class="px-6 py-4 font-semibold uppercase text-xs">รหัส</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs">ชื่ออุปกรณ์</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs">หมวดหมู่</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs text-center">สถานะ</th>
                            <th class="px-6 py-4 font-semibold uppercase text-xs text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody id="equipmentTableBody" class="divide-y divide-slate-700">
                        </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            loadTable();
        });

        // 1. ฟังก์ชันดึงข้อมูลมาแสดงในตาราง
        function loadTable() {
            $.get('api/equipment_action.php?action=fetch', function(res) {
                if (res.status === 'success') {
                    let html = '';
                    if (res.data.length === 0) {
                        html = `<tr><td colspan="5" class="px-6 py-10 text-center text-slate-500 italic">ไม่พบข้อมูลอุปกรณ์ในระบบ</td></tr>`;
                    } else {
                        res.data.forEach(item => {
                            let statusClass = item.status === 'available' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border-amber-500/20';
                            html += `
                                <tr class="hover:bg-slate-700/30 transition-colors group">
                                    <td class="px-6 py-4 font-mono text-cyan-500 font-medium">${item.code}</td>
                                    <td class="px-6 py-4 text-white font-medium">${item.name}</td>
                                    <td class="px-6 py-4 text-slate-400">${item.category}</td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs border ${statusClass}">${item.status}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center space-x-1">
                                        <button onclick="openModal(${item.id})" class="p-2 text-amber-400 hover:bg-amber-400/10 rounded-lg transition" title="แก้ไข">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button onclick="confirmDelete(${item.id})" class="p-2 text-red-400 hover:bg-red-400/10 rounded-lg transition" title="ลบ">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });
                    }
                    $('#equipmentTableBody').html(html);
                }
            });
        }

        // 2. ฟังก์ชันเปิด Modal (ทั้งเพิ่มและแก้ไข)
        function openModal(id = null) {
            let modalTitle = id ? 'แก้ไขข้อมูลอุปกรณ์' : 'เพิ่มอุปกรณ์เข้าคลัง';
            
            $.confirm({
                title: `<span class="text-slate-800">${modalTitle}</span>`,
                theme: 'modern',
                type: id ? 'orange' : 'blue',
                content: `
                    <div class="mt-4">
                        <input type="hidden" id="modal_id" value="${id || ''}">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 mb-1">รหัสอุปกรณ์</label>
                            <input type="text" id="modal_code" placeholder="เช่น BB-001" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 mb-1">ชื่ออุปกรณ์</label>
                            <input type="text" id="modal_name" placeholder="ชื่ออุปกรณ์กีฬา" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-slate-700 mb-1">หมวดหมู่</label>
                            <input type="text" id="modal_cat" placeholder="เช่น บาสเกตบอล, แบดมินตัน" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                    </div>
                `,
                onContentReady: function () {
                    if (id) {
                        // ถ้าเป็นแก้ไข ให้ดึงข้อมูลเก่ามาพรีวิว
                        $.get(`api/equipment_action.php?action=get_single&id=${id}`, function(res) {
                            if(res.status === 'success') {
                                $('#modal_code').val(res.data.code);
                                $('#modal_name').val(res.data.name);
                                $('#modal_cat').val(res.data.category);
                            }
                        });
                    }
                },
                buttons: {
                    confirm: {
                        text: 'บันทึกข้อมูล',
                        btnClass: id ? 'btn-warning' : 'btn-blue',
                        action: function () {
                            let data = {
                                id: $('#modal_id').val(),
                                code: $('#modal_code').val(),
                                name: $('#modal_name').val(),
                                category: $('#modal_cat').val()
                            };

                            if (!data.code || !data.name) {
                                $.alert('กรุณากรอกรหัสและชื่ออุปกรณ์ให้ครบถ้วน');
                                return false;
                            }

                            $.post('api/equipment_action.php?action=save', data, function(res) {
                                if (res.status === 'success') {
                                    loadTable();
                                    $.alert({ title: 'สำเร็จ!', content: res.message, type: 'green' });
                                } else {
                                    $.alert({ title: 'ผิดพลาด!', content: res.message, type: 'red' });
                                }
                            });
                        }
                    },
                    cancel: { text: 'ยกเลิก' }
                }
            });
        }

        // 3. ฟังก์ชันยืนยันการลบ
        function confirmDelete(id) {
            $.confirm({
                title: 'ยืนยันการลบ!',
                content: 'คุณแน่ใจหรือไม่ว่าต้องการลบอุปกรณ์นี้ออกจากระบบ? ข้อมูลนี้ไม่สามารถกู้คืนได้',
                type: 'red',
                theme: 'modern',
                buttons: {
                    delete: {
                        text: 'ยืนยันการลบ',
                        btnClass: 'btn-red',
                        action: function () {
                            $.post('api/equipment_action.php?action=delete', { id: id }, function(res) {
                                if (res.status === 'success') {
                                    loadTable();
                                    $.alert({ title: 'เรียบร้อย!', content: res.message, type: 'green' });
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