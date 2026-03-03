<?php
include "db_connect.php";

// 1. รับ ID และเช็คว่าเป็นตัวเลขหรือไม่เพื่อความปลอดภัย
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // 2. ดึงชื่อไฟล์รูปภาพออกมาก่อนลบข้อมูลใน DB
    $stmt_img = $conn->prepare("SELECT image_url FROM CatBreeds WHERE id = ?");
    $stmt_img->bind_param("i", $id);
    $stmt_img->execute();
    $result = $stmt_img->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        // 3. ลบไฟล์จริงออกจากโฟลเดอร์ uploads
        $file_path = "uploads/" . basename($row['image_url']);
        if (!empty($row['image_url']) && file_exists($file_path)) {
            unlink($file_path); // สั่งลบไฟล์จริง
        }

        // 4. ลบข้อมูลออกจากฐานข้อมูล
        $stmt_del = $conn->prepare("DELETE FROM CatBreeds WHERE id = ?");
        $stmt_del->bind_param("i", $id);
        $stmt_del->execute();
    }
}

// 5. ดีดกลับไปหน้า Admin
header("Location: admin_index.php");
exit;
?>