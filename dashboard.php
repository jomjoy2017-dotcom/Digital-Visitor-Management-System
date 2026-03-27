<?php
require_once 'config.php';
checkAuth();
$stmt = $pdo->query("SELECT count(*) as total FROM visitors");
$visitor_count = $stmt->fetch()['total'];
$stmt = $pdo->query("SELECT count(*) as total FROM appointments WHERE status = 'checked_in'");
$active_visits = $stmt->fetch()['total'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8"><title>Dashboard - Digital VMS</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50">
    <nav class="bg-blue-800 text-white p-4 flex justify-between">
        <div class="font-bold">VMS System (Logged in as: <?php echo h($_SESSION['username']); ?>)</div>
        <div class="space-x-4">
            <a href="visitor_reg.php" class="hover:underline">ลงทะเบียนผู้มาติดต่อ</a>
            <a href="visitor_list.php" class="hover:underline">รายการผู้มาติดต่อ</a>
            <?php if (isAdmin()): ?><a href="manage_users.php" class="hover:underline font-bold text-yellow-300">จัดการผู้ใช้</a><?php endif; ?>
            <a href="logout.php" class="bg-red-500 px-3 py-1 rounded">ออกจากระบบ</a>
        </div>
    </nav>
    <div class="p-8">
        <h1 class="text-3xl font-bold mb-6">Dashboard สรุปผลวันนี้</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                <h3 class="text-gray-500">ผู้มาติดต่อทั้งหมด</h3>
                <p class="text-4xl font-bold"><?php echo (int)$visitor_count; ?></p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                <h3 class="text-gray-500">กำลังอยู่ในพื้นที่</h3>
                <p class="text-4xl font-bold"><?php echo (int)$active_visits; ?></p>
            </div>
        </div>
    </div>
</body>
</html>