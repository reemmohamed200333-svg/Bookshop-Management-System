<?php
include "db.php";

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    mysqli_query($conn,
        "INSERT INTO books (title, author, price, stock)
         VALUES ('$title','$author','$price','$stock')");

    $msg = "تمت إضافة الكتاب بنجاح";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>إضافة كتاب</title>
<style>
body { font-family: Arial; background:#f1f8e9; }
.box { background:white; width:350px; margin:80px auto; padding:20px; border-radius:10px; text-align:center; }
input { width:90%; padding:8px; margin:6px; }
button { background:#4CAF50; color:white; padding:10px; width:95%; border:none; }
</style>
</head>
<body>

<div class="box">
    <h2>إضافة كتاب جديد</h2>

    <?php if (isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>

    <form method="POST">
        <input type="text" name="title" placeholder="عنوان الكتاب" required>
        <input type="text" name="author" placeholder="المؤلف" required>
        <input type="number" name="price" placeholder="السعر" required>
        <input type="number" name="stock" placeholder="الكمية" required>
        <button type="submit" name="add">حفظ</button>
    </form>
</div>

</body>
</html>
