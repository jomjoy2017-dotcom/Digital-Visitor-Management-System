<?php
require_once 'config.php';
$msg = '';
$csrf_token = generateCsrfToken();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die('CSRF validation failed');
    }
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $role = $_POST['role'];
    $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$username, $password, $full_name, $role]);
        $msg = 'ลงทะเบียนสำเร็จ';
    } catch (PDOException $e) {
        $msg = 'เกิดข้อผิดพลาด: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8"><title>ลงทะเบียน - Digital VMS</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">ลงทะเบียนผู้ใช้งาน</h2>
        <?php if ($msg): ?><div class="mb-4 p-2 bg-blue-100 text-blue-700"><?php echo h($msg); ?></div><?php endif; ?>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <div><label>ชื่อผู้ใช้</label><input type="text" name="username" class="w-full border p-2 rounded" required></div>
            <div><label>รหัสผ่าน</label><input type="password" name="password" class="w-full border p-2 rounded" required></div>
            <div><label>ชื่อ-นามสกุล</label><input type="text" name="full_name" class="w-full border p-2 rounded" required></div>
            <div>
                <label>ตำแหน่ง/บทบาท</label>
                <select name="role" class="w-full border p-2 rounded">
                    <option value="host">Host (พนักงานทั่วไป)</option>
                    <option value="security">Security (รปภ.)</option>
                    <option value="admin">Admin (ผู้ดูแลระบบ)</option>
                </select>
            </div>
            <button class="w-full bg-green-600 text-white p-2 rounded">ยืนยันลงทะเบียน</button>
            <a href="login.php" class="block text-center text-sm text-gray-600">กลับไปหน้าเข้าสู่ระบบ</a>
        </form>
    </div>
</body>
</html>