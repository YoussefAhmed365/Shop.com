<?php
include 'db_connect.php';

// استلام البيانات من النموذج
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$password = $_POST['password'];

// التحقق من أن البريد الإلكتروني غير مستخدم مسبقًا
$sql_check = "SELECT * FROM users WHERE email = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    // إذا كان البريد الإلكتروني موجودًا بالفعل
    echo "البريد الإلكتروني مستخدم مسبقًا!";
} else {
    // تشفير كلمة المرور
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // إدخال بيانات المستخدم الجديد إلى قاعدة البيانات
    $sql = "INSERT INTO users (firstname, lastname, email, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashed_password);

    if ($stmt->execute() === TRUE) {
        // إذا تم التسجيل بنجاح، التوجيه إلى صفحة تسجيل الدخول
        header("Location: login.php");
        exit();
    } else {
        // إذا حدث خطأ أثناء الإدخال
        echo "حدث خطأ أثناء التسجيل: " . $conn->error;
    }
    $stmt->close();
}

$stmt_check->close();
$conn->close();
