

<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<style>
body { font-family: Arial; background:#f2f2f2; }
.login-box {
    width:300px; margin:100px auto; padding:20px;
    background:white; border-radius:10px; text-align:center;
}
input { width:90%; padding:8px; margin:8px; }
button { background:#4CAF50; color:white; padding:10px; width:95%; border:none; }
</style>
</head>
<body>

<div class="login-box">
    <h2>نظام إدارة المكتبة</h2>

    <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>
        <button type="submit" name="login">دخول</button>
    </form>
</div>

</body>
</html>

