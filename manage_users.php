<?php
require_once 'config.php';
checkAuth(['admin']);
$csrf_token = generateCsrfToken();
if (isset($_GET['delete']) && isset($_GET['token'])) {
    if (!verifyCsrfToken($_GET['token'])) {
        die('CSRF validation failed');
    }
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND username != 'admin'");
    $stmt->execute([$_GET['delete']]);
    header('Location: manage_users.php');
    exit();
}
$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head><meta charset="UTF-8"><title>User Management - Digital VMS</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-50 p-8">
    <h1 class="text-2xl font-bold mb-4">จัดการรายชื่อพนักงาน</h1>
    <div class="mb-4"><a href="dashboard.php" class="text-blue-600 underline">กลับไป Dashboard</a></div>
    <table class="w-full bg-white border">
        <thead class="bg-gray-100"><tr>
            <th class="p-2 border">ชื่อผู้ใช้</th><th class="p-2 border">ชื่อ-นามสกุล</th><th class="p-2 border">บทบาท</th><th class="p-2 border">การจัดการ</th>
        </tr></thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td class="p-2 border text-center"><?php echo h($u['username']); ?></td>
                <td class="p-2 border"><?php echo h($u['full_name']); ?></td>
                <td class="p-2 border text-center"><?php echo h($u['role']); ?></td>
                <td class="p-2 border text-center">
                    <?php if($u['username'] !== 'admin'): ?>
                        <a href="?delete=<?php echo $u['id']; ?>&token=<?php echo $csrf_token; ?>" class="text-red-600" onclick="return confirm('ยืนยันลบ?')">ลบ</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>