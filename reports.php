<?php
include "db.php";
$result = mysqli_query($conn, "SELECT SUM(total_price) AS total FROM sales");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>تقرير المبيعات</title>
<style>
body { font-family: Arial; background:#fff3e0; text-align:center; }
.box { background:white; width:300px; margin:100px auto; padding:20px; border-radius:10px; }
</style>
</head>
<body>

<div class="box">
    <h2>تقرير المبيعات</h2>
    <p>إجمالي المبيعات:</p>
    <h1><?php echo $data['total']; ?> $</h1>
    <a href="dashboard.php">رجوع</a>
</div>

</body>
</html>
