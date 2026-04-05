<?php 
include 'db.php'; 

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $cat = $_POST['category'];
    
    
    $image = $_FILES['image']['name'];
    if ($image) {
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    } else {
        $image = "default.jpg";
    }

    $sql = "INSERT INTO menu_items (name, description, price, category, image) VALUES ('$name', '$desc', '$price', '$cat', '$image')";
    
    if ($conn->query($sql)) {
        header("Location: index.php"); 
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มเมนูอาหารอินเดีย</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width: 600px;">
        <div class="card-header bg-success text-white"><h4>เพิ่มรายการอาหารใหม่</h4></div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">ชื่ออาหาร</label>
                    <input type="text" name="name" class="form-control" required placeholder="เช่น Paneer Butter Masala">
                </div>
                <div class="mb-3">
                    <label class="form-label">ประเภท</label>
                    <select name="category" class="form-select">
                        <option value="Appetizer">Appetizer (ของว่าง)</option>
                        <option value="Main Course" selected>Main Course (จานหลัก)</option>
                        <option value="Dessert">Dessert (ของหวาน)</option>
                        <option value="Drink">Drink (เครื่องดื่ม)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">ราคา (บาท)</label>
                    <input type="number" name="price" class="form-control" step="0.01" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">คำอธิบายอาหาร</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">รูปภาพอาหาร</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <hr>
                <button type="submit" name="submit" class="btn btn-success w-100">บันทึกข้อมูล</button>
                <a href="index.php" class="btn btn-link w-100 text-secondary mt-2">ยกเลิกและกลับหน้าหลัก</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>