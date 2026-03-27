<?php
require_once 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ - Digital VMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">VMS Login</h2>
        <p class="text-xs text-gray-500 mb-4 text-center">Credentials: admin / admin1234</p>
        <?php if ($error): ?><div class="bg-red-100 text-red-700 p-2 mb-4 rounded text-sm"><?php echo h($error); ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-700">ชื่อผู้ใช้</label>
                <input type="text" name="username" class="w-full border p-2 rounded mt-1" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700">รหัสผ่าน</label>
                <input type="password" name="password" class="w-full border p-2 rounded mt-1" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">เข้าสู่ระบบ</button>
            <div class="mt-4 text-center"><a href="register.php" class="text-sm text-blue-500">ลงทะเบียนพนักงานใหม่</a></div>
        </form>
    </div>
</body>
</html>