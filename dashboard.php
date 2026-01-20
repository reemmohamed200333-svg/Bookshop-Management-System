<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>لوحة التحكم</title>
<style>
body { font-family: Arial; background:#e3f2fd; text-align:center; }
.box { background:white; width:400px; margin:100px auto; padding:20px; border-radius:10px; }
a { display:block; margin:10px; padding:10px; background:#2196F3; color:white; text-decoration:none; }
</style>
</head>
<body>

<div class="box">
    <h2>مرحبًا بك في نظام إدارة المكتبة</h2>
    <p>الدور: <?php echo $role; ?></p>

    <?php if ($role == "Staff") { ?>
        <a href="add_book.php">إضافة كتاب</a>
    <?php } ?>

    <?php if ($role == "Manager") { ?>
        <a href="reports.php">عرض تقرير المبيعات</a>
    <?php } ?>

    <a href="logout.php" style="background:#f44336">تسجيل الخروج</a>
</div>

</body>
</html>
