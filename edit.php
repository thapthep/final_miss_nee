<?php 
include 'db.php'; 
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM menu_items WHERE id=$id");
$item = $result->fetch_assoc();

if (isset($_POST['update_menu'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $cat = $_POST['category'];
    $image_query = "";

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $image_query = ", image='$image'";
        // (Optional) ลบรูปเก่าทิ้งที่นี่ได้
    }

    $conn->query("UPDATE menu_items SET name='$name', description='$desc', price='$price', category='$cat' $image_query WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขเมนู</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-header bg-warning">แก้ไขเมนู: <?php echo $item['name']; ?></div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>รูปปัจจุบัน:</label><br>
                    <img src="uploads/<?php echo $item['image']; ?>" width="150" class="mb-2 rounded">
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="mb-3">
                    <label>ชื่ออาหาร</label>
                    <input type="text" name="name" class="form-content form-control" value="<?php echo $item['name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>ราคา</label>
                    <input type="number" name="price" class="form-control" value="<?php echo $item['price']; ?>" step="0.01">
                </div>
                <button type="submit" name="update_menu" class="btn btn-primary">บันทึกการเปลี่ยนแปลง</button>
                <a href="index.php" class="btn btn-secondary">กลับ</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>