<?php
include "db_connect.php";

// รับค่าจากฟอร์ม
$id = $_POST['id'];
$name_th = $_POST['name_th'];
$name_en = $_POST['name_en'];
$description = $_POST['description'];
$characteristics = $_POST['characteristics'];
$care_instructions = $_POST['care_instructions'];
$is_visible = $_POST['is_visible'];

// เตรียมพารามิเตอร์พื้นฐาน (ตามลำดับใน SQL SET)
$params = [$name_th, $name_en, $description, $characteristics, $care_instructions, $is_visible];
$types = "sssssi"; // s=string, i=integer
$image_sql = "";

// ตรวจสอบว่ามีการอัปโหลดรูปใหม่หรือไม่
if (!empty($_FILES['image']['name'])) {
    $new_name = "cat_" . time() . "_" . basename($_FILES['image']['name']);
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $new_name)) {
        // 1. ลบรูปเก่าออกจากโฟลเดอร์ uploads
        $stmt_old = $conn->prepare("SELECT image_url FROM CatBreeds WHERE id = ?");
        $stmt_old->bind_param("i", $id);
        $stmt_old->execute();
        $old_res = $stmt_old->get_result()->fetch_assoc();
        
        if ($old_res && !empty($old_res['image_url'])) {
            $old_file = "uploads/" . basename($old_res['image_url']);
            if (file_exists($old_file)) {
                unlink($old_file);
            }
        }

        // 2. เพิ่ม SQL สำหรับอัปเดตชื่อรูปภาพ
        $image_sql = ", image_url = ?";
        $params[] = $new_name; // เพิ่มชื่อไฟล์ต่อท้ายพารามิเตอร์
        $types .= "s";
    }
}

// เพิ่ม ID ต่อท้ายสุดสำหรับ WHERE id = ?
$params[] = $id;
$types .= "i";

// 3. สร้าง SQL Update
$sql = "UPDATE CatBreeds SET 
            name_th = ?, 
            name_en = ?, 
            description = ?, 
            characteristics = ?, 
            care_instructions = ?, 
            is_visible = ? 
            $image_sql 
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    // อัปเดตสำเร็จ กลับไปหน้าหลัก
    header("Location: admin_index.php");
} else {
    echo "Error updating record: " . $conn->error;
}

$stmt->close();
$conn->close();
?>