<?php
require_once 'config.php';
checkAuth();
$success = false;
$error = '';
$csrf_token = generateCsrfToken();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die('CSRF validation failed');
    }
    $fullName = $_POST['full_name'];
    $idCard = encryptData($_POST['id_card_no']);
    $phone = $_POST['phone'];
    $company = $_POST['company'];
    $purpose = $_POST['purpose'];
    $photoPath = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png'];
        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($fileInfo, $_FILES['photo']['tmp_name']);
        if (in_array($mimeType, $allowedTypes)) {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $fileName = uniqid('vis_', true) . '.' . $ext;
            if (!is_dir('uploads')) mkdir('uploads');
            move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $fileName);
            $photoPath = 'uploads/' . $fileName;
        } else {
            $error = 'Invalid photo format. Only JPG/PNG allowed.';
        }
    }
    if (!$error) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO visitors (full_name, id_card_no, phone_number, company_name, photo_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$fullName, $idCard, $phone, $company, $photoPath]);
            $visitorId = $pdo->lastInsertId();
            $stmt = $pdo->prepare("INSERT INTO appointments (visitor_id, host_id, purpose_of_visit, status, checkin_time) VALUES (?, ?, ?, 'checked_in', NOW())");
            $stmt->execute([$visitorId, $_SESSION['user_id'], $purpose]);
            $pdo->commit();
            $success = true;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head><meta charset="UTF-8"><title>Visitor Registration - Digital VMS</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100">
    <div class="max-w-2xl mx-auto mt-10 p-6 bg-white shadow-lg rounded-xl">
        <h1 class="text-2xl font-bold mb-6">แบบฟอร์มบันทึกผู้มาติดต่อ</h1>
        <?php if ($success): ?><div class="bg-green-100 text-green-700 p-4 mb-4 rounded">บันทึกเรียบร้อย! <a href="dashboard.php" class="underline">กลับหน้าหลัก</a></div><?php endif; ?>
        <?php if ($error): ?><div class="bg-red-100 text-red-700 p-4 mb-4 rounded"><?php echo h($error); ?></div><?php endif; ?>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <div><label>ชื่อ-นามสกุล</label><input type="text" name="full_name" class="w-full border p-2 rounded" required></div>
            <div><label>เลขบัตรประชาชน</label><input type="text" name="id_card_no" class="w-full border p-2 rounded" required></div>
            <div><label>เบอร์โทรศัพท์</label><input type="text" name="phone" class="w-full border p-2 rounded" required></div>
            <div><label>บริษัท / สังกัด</label><input type="text" name="company" class="w-full border p-2 rounded"></div>
            <div><label>วัตถุประสงค์</label><textarea name="purpose" class="w-full border p-2 rounded" rows="3"></textarea></div>
            <div><label>รูปถ่าย</label><input type="file" name="photo" class="w-full"></div>
            <button type="submit" class="w-full bg-blue-700 text-white p-3 rounded-lg font-bold">ยืนยันการเช็คอิน</button>
            <a href="dashboard.php" class="block text-center text-gray-500 mt-4">ยกเลิก</a>
        </form>
    </div>
</body>
</html>