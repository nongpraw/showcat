<?php
include "db_connect.php";

$name_th = $_POST['name_th'];
$name_en = $_POST['name_en'];
$description = $_POST['description'];
$characteristics = $_POST['characteristics'];
$care = $_POST['care_instructions'];
$is_visible = $_POST['is_visible'];

// ===== อัปโหลดรูป =====
$image_name = null;

if (!empty($_FILES['image']['name'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $image_name = time() . "_" . rand(1000,9999) . "." . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
}

// ===== บันทึก =====
$sql = "INSERT INTO CatBreeds
(name_th, name_en, description, characteristics, care_instructions, image_url, is_visible)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssssi",
    $name_th,
    $name_en,
    $description,
    $characteristics,
    $care,
    $image_name,
    $is_visible
);
$stmt->execute();

header("Location: index.php");
exit;
