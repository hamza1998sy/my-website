<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>مرحباً <?php echo $_SESSION['username']; ?> 👋</h2>
<p>أهلاً بك في موقعك المالي التجريبي!</p>
<a href="logout.php">تسجيل الخروج</a>
</div>
</body>
</html>