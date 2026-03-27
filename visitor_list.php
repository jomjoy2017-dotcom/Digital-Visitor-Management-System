<?php
require_once 'config.php';
checkAuth(['admin', 'security']);
$stmt = $pdo->query("SELECT a.id, v.full_name, v.id_card_no, v.company_name, a.purpose_of_visit, a.checkin_time, a.status FROM appointments a JOIN visitors v ON a.visitor_id = v.id ORDER BY a.checkin_time DESC");
$visits = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head><meta charset="UTF-8"><title>รายการผู้ติดต่อ - Digital VMS</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50 p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">รายการผู้มาติดต่อ (เฉพาะเจ้าหน้าที่)</h1>
        <a href="dashboard.php" class="bg-gray-200 px-4 py-2 rounded">กลับหน้าหลัก</a>
    </div>
    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-200"><tr>
            <th class="p-3 text-left">ชื่อผู้ติดต่อ</th>
            <th class="p-3 text-left">เลขบัตร (Decrypted)</th>
            <th class="p-3 text-left">บริษัท</th>
            <th class="p-3 text-left">เหตุผล</th>
            <th class="p-3 text-left">เวลาเข้า</th>
            <th class="p-3 text-left">สถานะ</th>
        </tr></thead>
        <tbody>
            <?php foreach ($visits as $row): ?>
            <tr class="border-b">
                <td class="p-3"><?php echo h($row['full_name']); ?></td>
                <td class="p-3"><?php echo h(decryptData($row['id_card_no'])); ?></td>
                <td class="p-3"><?php echo h($row['company_name']); ?></td>
                <td class="p-3"><?php echo h($row['purpose_of_visit']); ?></td>
                <td class="p-3"><?php echo h($row['checkin_time']); ?></td>
                <td class="p-3"><span class="px-2 py-1 rounded text-xs <?php echo $row['status'] == 'checked_in' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'; ?>"><?php echo h($row['status']); ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>