<?php
include "db_connect.php";

// ตรวจสอบและสร้างโฟลเดอร์ uploads หากยังไม่มี
if (!is_dir("uploads")) {
    mkdir("uploads", 0777, true);
}

$image = null;
if (!empty($_FILES['image']['name'])) {
    // แก้ไข: เพิ่ม "cat_" นำหน้าเพื่อให้รูปแบบชื่อไฟล์เหมือนกับข้อมูลเดิมในระบบ
    // และใช้ time() เพื่อป้องกันการอัปโหลดไฟล์ชื่อซ้ำกัน
    $image = "cat_" . time() . "_" . basename($_FILES['image']['name']);
    
    // ย้ายไฟล์จาก temp ไปยังโฟลเดอร์ uploads
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
}

// ใช้ Prepared Statement เพื่อความปลอดภัย
$stmt = $conn->prepare("INSERT INTO CatBreeds (name_th, name_en, description, characteristics, care_instructions, image_url, is_visible) VALUES (?, ?, ?, ?, ?, ?, ?)");

// ผูกตัวแปรเข้ากับ Query (s = string, i = integer)
$stmt->bind_param("ssssssi", 
    $_POST['name_th'], 
    $_POST['name_en'], 
    $_POST['description'], 
    $_POST['characteristics'], 
    $_POST['care_instructions'], 
    $image, 
    $_POST['is_visible']
);

$stmt->execute();
$stmt->close();

// กลับไปหน้าจัดการ
header("Location: admin_index.php"); 
exit;
?>