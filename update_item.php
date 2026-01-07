<?php
// اتصال به دیتابیس
$db = mysqli_connect('localhost','damaacaf_hosein27','hosein5627');

// بررسی اینکه داده‌ها به صورت POST ارسال شده‌اند
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $rate = $_POST['rate'];

    // بررسی اینکه مقادیر خالی نباشند
    if (empty($id) || empty($name) || empty($rate)) {
        echo json_encode(['success' => false, 'message' => 'لطفاً همه فیلدها را پر کنید.']);
        exit;
    }

    // انجام آپدیت اطلاعات در دیتابیس
    $sql = "UPDATE `menu` SET `name` = ?, `rate` = ? WHERE `id` = ? AND `del` = '0'";

    // آماده‌سازی کوئری
    if ($stmt = $db->prepare($sql)) {
        $stmt->bind_param("ssi", $name, $rate, $id);
        
        // اجرای کوئری
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'آیتم با موفقیت ویرایش شد!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'خطا در ویرایش آیتم!']);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'خطا در آماده‌سازی کوئری.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'درخواست معتبر نیست.']);
}
?>
