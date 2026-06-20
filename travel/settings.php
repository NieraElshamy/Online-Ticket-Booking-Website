<?php
$server = "localhost"; // اسم السيرفر
$user_Name = "root"; // اسم المستخدم (عادة يكون root في بيئة التطوير المحلية)
$password = ""; // كلمة المرور (عادة تكون فارغة في بيئة التطوير المحلية)
$dbName = "book_db"; // اسم قاعدة البيانات

// إنشاء الاتصال
$conn = new mysqli($server, $user_Name, $password, $dbName);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// إعداد الترميز للتعامل مع النصوص العربية
$conn->set_charset("utf8");

?>