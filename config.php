<?php
// ملف الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";      // اسم المستخدم الافتراضي
$password = "";          // كلمة السر الافتراضية
$dbname = "finance_db";  // اسم قاعدة البيانات

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>