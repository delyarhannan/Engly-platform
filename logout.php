<?php
session_start(); // ابدأ الجلسة (للوصول إلى معلومات الجلسة)

// إزالة جميع متغيرات الجلسة
session_unset();

// تدمير الجلسة
session_destroy();

// إعادة توجيه المستخدم إلى الصفحة الرئيسية
header("Location: index.php");
exit();
?>