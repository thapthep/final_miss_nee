<?php
include 'db.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // ลบรูปภาพออกจากเครื่องก่อน
    $res = $conn->query("SELECT image FROM menu_items WHERE id=$id");
    $data = $res->fetch_assoc();
    if($data['image'] != 'default.jpg' && file_exists("uploads/".$data['image'])) {
        unlink("uploads/".$data['image']);
    }

    $conn->query("DELETE FROM menu_items WHERE id=$id");
}
header("Location: index.php");
?>