<?php
include 'db_connect.php';

// استلام البيانات من النموذج
$email = $_POST['email'];
$password = $_POST['password'];

// استعلام لجلب بيانات المستخدم
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // إذا تم العثور على المستخدم
    $user = $result->fetch_assoc();
    // التحقق من كلمة المرور المشفرة
    if (password_verify($password, $user['password'])) {
        // بدء جلسة وتخزين بيانات المستخدم
        session_start();
        $_SESSION['user'] = $user;

        // إعادة توجيه إلى index.php
        header("Location: index.php");
        exit();
    } else {
        // إذا كانت كلمة المرور غير صحيحة
        echo "كلمة المرور غير صحيحة!";
    }
} else {
    // إذا كانت بيانات الدخول غير صحيحة
    echo "بيانات الدخول غير صحيحة!";
}

$stmt->close();
$conn->close();
