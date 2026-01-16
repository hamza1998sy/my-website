<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "حدث خطأ أثناء التسجيل: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل حساب جديد</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>تسجيل حساب جديد</h2>
<form method="post">
    <input type="text" name="username" placeholder="اسم المستخدم" required><br>
    <input type="email" name="email" placeholder="البريد الإلكتروني" required><br>
    <input type="password" name="password" placeholder="كلمة المرور" required><br>
    <button type="submit">تسجيل</button>
</form>
<a href="index.php">تسجيل الدخول</a>
</div>
</body>
</html>