<?php

$servername = "localhost"; // اسم الخادم (عادةً يكون localhost في XAMPP)
$username = "root";      // اسم المستخدم الافتراضي لـ MySQL في XAMPP (بدون كلمة مرور)
$password = "";          // كلمة المرور الافتراضية لـ MySQL في XAMPP (فارغة)
$dbname = "engly_db";    // اسم قاعدة البيانات التي أنشأتها

// إنشاء اتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من نجاح الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// تعيين ترميز الأحرف إلى utf8mb4 لدعم اللغة العربية بشكل صحيح
$conn->set_charset("utf8mb4");

// يمكنك إضافة رسالة نجاح هنا إذا أردت للتأكد، لكنها ليست ضرورية في الإنتاج
// echo "تم الاتصال بقاعدة البيانات بنجاح!";

?>